# Changelog

## [1.3.1](https://github.com/roadrunner-php/symfony-lock-driver/compare/1.3.0...1.3.1) (2026-12-16)


### Bug Fixes

* throw Symfony Lock exceptions when an RPC call fails ([#31](https://github.com/roadrunner-php/symfony-lock-driver/issues/31)) ([a091a10](https://github.com/roadrunner-php/symfony-lock-driver/commit/a091a10c02a926af0bab5ee8ac4c9b23e64f38ee))


### Documentation

* open the Codecov report of the 1.x branch from the badge ([#27](https://github.com/roadrunner-php/symfony-lock-driver/issues/27)) ([6ce0c05](https://github.com/roadrunner-php/symfony-lock-driver/commit/6ce0c056d8438be406d96a2727716f06ca0a4a43))


### Dependencies

* remove symfony/polyfill-php83 and the outdated audit exception ([#25](https://github.com/roadrunner-php/symfony-lock-driver/issues/25)) ([7825171](https://github.com/roadrunner-php/symfony-lock-driver/commit/782517155806de151f343cf7d3ca4fa5119b187a))


### Code Refactoring

* move Psalm to vendor-bin and upgrade to Psalm 7 ([#21](https://github.com/roadrunner-php/symfony-lock-driver/issues/21)) ([08efb58](https://github.com/roadrunner-php/symfony-lock-driver/commit/08efb58de80e790fed0b03660dd8fdd0ba7fad75))

## [1.3.0](https://github.com/roadrunner-php/symfony-lock-driver/compare/1.2.0...1.3.0) (2026-10-10)


### Features

* rename the package to roadrunner/symfony-lock-driver ([34aab28](https://github.com/roadrunner-php/symfony-lock-driver/commit/34aab28065ef35324627b9b31ea67ebd1830afb5))
* support RoadRunner v3 ([#8](https://github.com/roadrunner-php/symfony-lock-driver/issues/8)) ([34aab28](https://github.com/roadrunner-php/symfony-lock-driver/commit/34aab28065ef35324627b9b31ea67ebd1830afb5))

## [1.2.0](https://github.com/roadrunner-php/symfony-lock-driver/compare/1.1.2...1.2.0) (2026-10-09)


### Features

* migrate tests to Testo, require PHP 8.2 ([#15](https://github.com/roadrunner-php/symfony-lock-driver/issues/15)) ([e925892](https://github.com/roadrunner-php/symfony-lock-driver/commit/e925892566903c8a46acc1107684a82b9c19f900))


### Bug Fixes

* allow acquiring a lock again after a conflict or release ([#19](https://github.com/roadrunner-php/symfony-lock-driver/issues/19)) ([851ae96](https://github.com/roadrunner-php/symfony-lock-driver/commit/851ae9605027f739373aef1743540739833afd7b))


### Documentation

* restructure README ([#12](https://github.com/roadrunner-php/symfony-lock-driver/issues/12)) ([8fcb247](https://github.com/roadrunner-php/symfony-lock-driver/commit/8fcb247adfb6d961c89731ac1959004b422c787c))
