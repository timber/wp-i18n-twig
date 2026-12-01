# Changelog

## [2.0.0](https://github.com/timber/wp-i18n-twig/compare/v1.1.1...v2.0.0) (2026-12-01)


### ⚠ BREAKING CHANGES

* requires wp-cli/i18n-command ^3.0, so WP-CLI 3. Stay on 1.x for WP-CLI 2.

### Features

* Support WP-CLI 3 ([a0affe1](https://github.com/timber/wp-i18n-twig/commit/a0affe1542f5e0f57e79bafd5264ff20215bb2e3))


### Bug Fixes

* Attach Twig translator comments the way gettext does for PHP ([a217be8](https://github.com/timber/wp-i18n-twig/commit/a217be884a37c6054aec74a0be89d89d77aed83f))
* Require wp-cli/i18n-command 3.1 ([9c2ee1f](https://github.com/timber/wp-i18n-twig/commit/9c2ee1f757a27e6384b26dd6ece1d0c878593a41))


### Miscellaneous Chores

* Declare funding in composer.json ([f10f43d](https://github.com/timber/wp-i18n-twig/commit/f10f43d1516844e24b07fcd3e57414cdcced98dd))

## [1.1.1](https://github.com/timber/wp-i18n-twig/compare/v1.1.0...v1.1.1) (2026-09-22)


### Bug Fixes

* Keep trailing dashes and tildes in translator comments ([8fe1292](https://github.com/timber/wp-i18n-twig/commit/8fe12924e73aa3d9724ba4820b6733ea60c6f06e))
* Support Twig 3.29 lexComment() signature ([e3f5036](https://github.com/timber/wp-i18n-twig/commit/e3f5036d896dc06d66236eb639241dfa43b0d52d)), closes [#10](https://github.com/timber/wp-i18n-twig/issues/10)


### Miscellaneous Chores

* Declare PHP 8.1 minimum and fix license key ([e495aaa](https://github.com/timber/wp-i18n-twig/commit/e495aaadca16b8594875989ac9a1dd53951c711f))

## [1.1.0](https://github.com/timber/wp-i18n-twig/compare/v1.0.0...v1.1.0) (2025-11-28)


### Features

* Update `StubbedEnvironment` ([71d5f19](https://github.com/timber/wp-i18n-twig/commit/71d5f19ef4a5ffc7c3948681dcd29748b8ae080b))


### Miscellaneous Chores

* Add phpstan config ([1079601](https://github.com/timber/wp-i18n-twig/commit/1079601694d236d6959bae1330a0a33bcec42b77))
* Fix duplicate feature name ([df25bcf](https://github.com/timber/wp-i18n-twig/commit/df25bcfa45bc1e99dbec6ce7a0621de682d19e3f))
* Fix PHPStan issues ([88a2f07](https://github.com/timber/wp-i18n-twig/commit/88a2f07bb26f970bff5962a6d5c1bc67668103d6))
* Normalize `composer.json` ([6e161d1](https://github.com/timber/wp-i18n-twig/commit/6e161d1402d964accd1a86b5cfa1eb3f909cf349))
* Update `wp-cli/wp-cli-tests` ([05f1ddc](https://github.com/timber/wp-i18n-twig/commit/05f1ddcc1259ddc809f92b531a7ac35d59e7317a))

## [1.0.0](https://github.com/timber/wp-i18n-twig/compare/0.1.0...v1.0.0) (2024-04-25)


### ⚠ BREAKING CHANGES

* Add contributing

### Features

* handle more Twig tokens ([c4bc4fd](https://github.com/timber/wp-i18n-twig/commit/c4bc4fdfb3a87f7fe8cd3e491e64ea7b679e87c0))


### Miscellaneous Chores

* Add composer package type ([ae0cb36](https://github.com/timber/wp-i18n-twig/commit/ae0cb364b6657b2bfe12e3f6a58a1f478dd14b3e))
* Add contributing ([6a011df](https://github.com/timber/wp-i18n-twig/commit/6a011df80e18af5709ed20a7df8f1d806a48c146))
* add funding ([0458cd2](https://github.com/timber/wp-i18n-twig/commit/0458cd2e66d68467c0cbeac1aec99beb4ccf7e2e))
* add licence ([6bec800](https://github.com/timber/wp-i18n-twig/commit/6bec800c29f4b1a85c0a131d1087e1435ea9374c))
* add licence and description to composer.json ([635f10d](https://github.com/timber/wp-i18n-twig/commit/635f10d265303fc7809a5bb37bbdf73cbb6cddd9))
* add testing badge ([b125a44](https://github.com/timber/wp-i18n-twig/commit/b125a44295f33d91534a9c8f6e2dbbe499b2180e))
