PHP-boilerplate
===============
![Build](https://github.com/vdebes/php-boilerplate/actions/workflows/build.yml/badge.svg)

A minimal starting point for a coding dojo or a small personal project: no framework, just PHP in Docker,
a SQLite database for integration tests, [Mago](https://mago.carthage.software/) as the toolchain and
[PHPUnit](https://phpunit.de/) for tests.

Stack
-----
* PHP 8.6 (official `php:8.6-cli` image) with Composer
* SQLite through `pdo_sqlite`, no database server to run
* Mago 1.66: formatter, linter and static analyzer in a single binary
* PHPUnit 13

Getting started
---------------
Click **Use this template** on GitHub, or clone the repository, then:

```sh
docker compose build
docker compose run --rm php composer install
```

`composer install` also installs a Git pre-commit hook that runs the full check.

Make it yours
-------------
Rename the package (`name`), the `vdebes\phpboilerplate` namespace and the author in `composer.json`,
then in `src/`, `tests/` and `index.php`, and run `composer dump-autoload`.

Commands
--------
All commands run inside the container: `docker compose run --rm php composer run <command>`.

| Command   | What it does                                       |
|-----------|----------------------------------------------------|
| `test`    | Runs the unit and integration test suites          |
| `fmt`     | Formats the code with Mago                         |
| `lint`    | Lints the code with Mago                           |
| `analyze` | Runs Mago's static analysis                        |
| `check`   | Format check, lint, analysis and tests (CI, hook)  |

Database
--------
Tests use an in-memory SQLite database (`sqlite::memory:`), so each test starts from an empty database.
The application itself gets `DATABASE_DSN=sqlite:/app/var/app.sqlite` from `compose.yaml`; the `var/` folder is not versioned.
