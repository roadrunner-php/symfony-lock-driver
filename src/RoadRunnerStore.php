<?php

declare(strict_types=1);

namespace Spiral\RoadRunner\Symfony\Lock;

use RoadRunner\Lock as RR;
use Spiral\Goridge\Exception\GoridgeException;
use Symfony\Component\Lock\BlockingStoreInterface;
use Symfony\Component\Lock\Exception\LockAcquiringException;
use Symfony\Component\Lock\Exception\LockConflictedException;
use Symfony\Component\Lock\Exception\LockReleasingException;
use Symfony\Component\Lock\Exception\LockStorageException;
use Symfony\Component\Lock\Key;
use Symfony\Component\Lock\SharedLockStoreInterface;
use Symfony\Component\Lock\Store\ExpiringStoreTrait;

final class RoadRunnerStore implements SharedLockStoreInterface, BlockingStoreInterface
{
    use ExpiringStoreTrait;

    private const RPC_ERROR = 'RoadRunner. RPC call error';

    /**
     * @param float $initialTtl Default lock time-to-live, in seconds. Defaults to 300. When it elapses the lock is
     *                          released automatically; 0 means the lock never expires on its own.
     * @param float $initialWaitTtl Default time to wait for the lock to become free before giving up, in seconds.
     *                              Defaults to 0, which is effectively non-blocking: the RoadRunner server caps a 0
     *                              wait at 1ms, so acquiring an already-held lock fails (throws LockConflictedException)
     *                              almost immediately. A positive value blocks for up to that duration.
     */
    public function __construct(
        private readonly RR\LockInterface $lock,
        private readonly TokenGeneratorInterface $tokens = new RandomTokenGenerator(),
        private readonly float $initialTtl = 300.0,
        private readonly float $initialWaitTtl = 0,
    ) {
        \assert($this->initialTtl >= 0);
        \assert($this->initialWaitTtl >= 0);
    }

    /**
     * Clone the current instance with different ttl / waitTtl values.
     *
     * @param float $ttl Lock time-to-live, in seconds. 0 means the lock never expires on its own.
     * @param float|null $waitTtl Time to wait for the lock to become free, in seconds. Null keeps the current
     *                            instance's waitTtl. See the constructor for the meaning of 0 (non-blocking).
     */
    public function withTtl(float $ttl, ?float $waitTtl = null): self
    {
        $waitTtl ??= $this->initialWaitTtl;
        return new self($this->lock, $this->tokens, $ttl, $waitTtl);
    }

    #[\Override]
    public function save(Key $key): void
    {
        try {
            $lockId = $this->getUniqueToken($key);

            /** @var non-empty-string $resource */
            $resource = (string) $key;

            $status = $this->lock->lock($resource, $lockId, $this->initialTtl, $this->initialWaitTtl);

            if ($status === false) {
                throw new LockConflictedException('RoadRunner. Failed to make lock');
            }

            $key->setState(__CLASS__, $lockId);
        } catch (GoridgeException $e) {
            throw new LockAcquiringException(message: self::RPC_ERROR, previous: $e);
        }
    }

    #[\Override]
    public function saveRead(Key $key): void
    {
        $lockId = $this->getUniqueToken($key);

        /** @var non-empty-string $resource */
        $resource = (string) $key;

        try {
            $status = $this->lock->lockRead($resource, $lockId, $this->initialTtl, $this->initialWaitTtl);
        } catch (GoridgeException $e) {
            throw new LockAcquiringException(message: self::RPC_ERROR, previous: $e);
        }

        if ($status === false) {
            throw new LockConflictedException('RoadRunner. Failed to make read lock');
        }

        $key->setState(__CLASS__, $lockId);
    }

    #[\Override]
    public function exists(Key $key): bool
    {
        $lockId = $this->getUniqueToken($key);

        /** @var non-empty-string $resource */
        $resource = (string) $key;

        try {
            return $this->lock->exists($resource, $lockId);
        } catch (GoridgeException $e) {
            throw new LockStorageException(message: self::RPC_ERROR, previous: $e);
        }
    }

    #[\Override]
    public function putOffExpiration(Key $key, float $ttl): void
    {
        \assert($ttl > 0);

        $lockId = $this->getUniqueToken($key);

        /** @var non-empty-string $resource */
        $resource = (string) $key;

        try {
            $status = $this->lock->updateTTL($resource, $lockId, $ttl);
        } catch (GoridgeException $e) {
            throw new LockStorageException(message: self::RPC_ERROR, previous: $e);
        }

        if ($status === false) {
            throw new LockConflictedException('RoadRunner. Failed to update lock ttl');
        }
    }

    #[\Override]
    public function delete(Key $key): void
    {
        $lockId = $this->getUniqueToken($key);

        /** @var non-empty-string $resource */
        $resource = (string) $key;

        try {
            $this->lock->release($resource, $lockId);
        } catch (GoridgeException $e) {
            throw new LockReleasingException(message: self::RPC_ERROR, previous: $e);
        }
    }

    #[\Override]
    public function waitAndSave(Key $key): void
    {
        $lockId = $this->getUniqueToken($key);

        /** @var non-empty-string $resource */
        $resource = (string) $key;

        try {
            $status = $this->lock->lock($resource, $lockId, $this->initialTtl, $this->initialWaitTtl);
        } catch (GoridgeException $e) {
            throw new LockAcquiringException(message: self::RPC_ERROR, previous: $e);
        }

        $key->setState(__CLASS__, $lockId);
        if ($status === false) {
            throw new LockConflictedException('RoadRunner. Failed to make lock');
        }

        $this->checkNotExpired($key);
    }

    /**
     * @return non-empty-string
     */
    private function getUniqueToken(Key $key): string
    {
        if (!$key->hasState(__CLASS__)) {
            $token = $this->tokens->generate();
            $key->setState(__CLASS__, $token);
        }

        /** @var non-empty-string $state */
        $state = $key->getState(__CLASS__);

        return $state;
    }
}
