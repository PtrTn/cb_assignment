# Introduction
This is a codebase based on a [Coolblue assignment](docs/assignment.md). 
The goal of this codebase is to show understanding of coding and project best practices.

# Testing
Unit tests can be run with PHPunit:
```
bin/phpunit
```
Integration tests are run via Behat:
```
vendor/bin/behat
```

# Steps for improvement
While this assignment contains some refactoring, more improvements could be made.

## Usage of value objects
Currently the Item entity contains constants regarding its type. 
It would be nice to refactoring these types away to a separate value object, which is responsible for validating its validity.
The same could be done for a `Quantity` and `Price` value objects, as these can encapsulate logic regarding their validity as well.   

## Introduce ports and adapters
The infrastructure layer currently contains a repository implementation for MYSQL. 
This implementation could be rewritten according to the [Ports & adapters](https://matthiasnoback.nl/2017/08/layers-ports-and-adapters-part-3-ports-and-adapters/) architecture.
Doing so makes testing external dependencies even easier, as well as improving the ability to swap out adapters.

## Test coverage
The test coverage has been improved by adding an integration test and a few unit tests. 
This could be improved by adding more unit test coverage, as this is the cheapest way of making sure all scenarios are tested.

## Quality assurance
Currently quality has been improved, but there's more to work on. For example:
- Code style is not checked, this can be done by introducing [PHPMD](https://github.com/phpmd/phpmd) or [PHPCS](https://github.com/squizlabs/PHP_CodeSniffer).
- No static analysis is done just yet, think of tooling like [PSALM](https://github.com/vimeo/psalm) or  [PHPStan](https://github.com/phpstan/phpstan) for doing so.
- Integration tests not run via actual browsers. Looking like [Browserstack](https://www.browserstack.com/) or [ChromeDriver](https://chromedriver.chromium.org/) allow for testing the actual weg page.
- No security checks are done currently. Tooling like the [Sensiolabs Security Checker](https://github.com/sensiolabs/security-checker) could automatically scan for security vulnerabilities.
- No CI environment has been setup, which means faulty code could be pushed to master. [Gitlab CI](https://docs.gitlab.com/ee/ci/) could be introduced to facilitate this.
- The violations in the layered architecture could be automatically detected using [Deptrac](https://github.com/sensiolabs-de/deptrac).

## Credentials
The `.env` file currently contains database credentials. This should be moved to a `.env.local` file instead.
That `.env.local` file should not be included in Git as it contains sensitive data.
