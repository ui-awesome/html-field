# Testing

This package provides [Composer](https://getcomposer.org/) scripts for local validation.

Tool references:

- [actionlint](https://github.com/rhysd/actionlint) for GitHub Actions workflows.
- [Codecov](https://codecov.io/github/ui-awesome/html-field) for coverage reports.
- [codespell](https://github.com/codespell-project/codespell) for spelling checks.
- [Composer Require Checker](https://github.com/maglnet/ComposerRequireChecker) for dependency definition checks.
- [Easy Coding Standard (ECS)](https://github.com/easy-coding-standard/easy-coding-standard) for coding standards.
- [EditorConfig Checker](https://github.com/editorconfig-checker/editorconfig-checker) for EditorConfig compliance.
- [Gitleaks](https://github.com/gitleaks/gitleaks) for secret scanning.
- [Infection](https://infection.github.io/) for mutation testing.
- [markdownlint-cli2](https://github.com/DavidAnson/markdownlint-cli2) for Markdown linting.
- [OpenSSF Scorecard](https://github.com/ossf/scorecard) for repository security checks.
- [PHPStan](https://phpstan.org/) for static analysis.
- [PHPUnit](https://phpunit.de/) for unit tests.
- [PHPBench](https://github.com/phpbench/phpbench) for the wall time of a rendered form.
- [Prettier](https://prettier.io/) for Markdown and YAML formatting.
- [Rector](https://github.com/rectorphp/rector) for automated refactoring.
- [ShellCheck](https://www.shellcheck.net/) for shell scripts in workflows.
- [Stryker Dashboard](https://dashboard.stryker-mutator.io/reports/github.com/ui-awesome/html-field/main) for mutation
  reports.
- [yamllint](https://github.com/adrienverge/yamllint) for YAML linting.
- [zizmor](https://github.com/zizmorcore/zizmor) for GitHub Actions security audits.

## Benchmarks (PHPBench)

Measure the wall time of a form with twenty fields and of one text field. Times change with the machine, so compare two
runs of the same one.

```bash
composer phpbench
```

## Automated refactoring (Rector)

Run Rector to apply automated code refactoring. This command modifies files.

```bash
composer rector
```

Preview the refactoring without modifying files.

```bash
composer rector-check
```

## Coding standards (ECS)

ECS uses PER Coding Style and the PHP 8.4 rules from `php-forge/coding-standard`. StyleCI uses the shared `.styleci.yml`
from the same package.

Check coding standards without modifying files.

```bash
composer ecs-check
```

Apply coding standard fixes. Review the changes before keeping them.

```bash
composer ecs
```

## Dependency definition check

Verify that runtime dependencies are correctly declared in `composer.json`.

CI installs Composer Require Checker as a separate tool. Install it once to run the check locally.

```bash
composer global require maglnet/composer-require-checker
composer check-dependencies
```

## Mutation testing (Infection)

Run mutation testing.

```bash
composer mutation
```

Run mutation testing with static analysis enabled.

```bash
composer mutation-static
```

## Repository quality checks

CI runs actionlint, codespell, EditorConfig Checker, markdownlint-cli2, Prettier and yamllint through the shared
[yii2-framework/actions](https://github.com/yii2-framework/actions) quality workflow, at the version pinned in
`.github/workflows/quality.yml`. Each tool uses the default configuration stored beside its action in that repository.

`.editorconfig` covers charset, line endings, indentation and trailing whitespace only. Prettier takes the remaining
rules from the shared
[`actions/prettier/quality.json`](https://github.com/yii2-framework/actions/blob/main/actions/prettier/quality.json):
Markdown wraps prose at 120 columns (`proseWrap: always`), and `CHANGELOG.md` keeps its line breaks. To check formatting
before pushing, pass a copy of that file to Prettier.

```bash
prettier --check --config /path/to/quality.json '**/*.md' '**/*.{yml,yaml}'
```

Make actionlint and ShellCheck available on `PATH` to lint workflows locally.

```bash
composer actionlint
```

## Static analysis (PHPStan)

Run static analysis.

```bash
composer static
```

## Unit tests (PHPUnit)

Run the full test suite.

```bash
composer tests
```

## Workflow security checks

The [shared security workflow](https://github.com/yii2-framework/actions/blob/v2.0.11/.github/workflows/security.yml)
runs zizmor in pedantic mode. Gitleaks uses its default rules and runs in CI only when `GITLEAKS_LICENSE` is available.

Make zizmor available on `PATH` to audit the workflows locally with the same persona.

```bash
composer zizmor
composer zizmor -- --offline
```

The separate [Scorecard workflow](../.github/workflows/scorecard.yml) requests publication on pushes to `main`, branch
protection rule events and the weekly schedule. Local checks cannot confirm publication.

Report hosted CI execution and its PHP/OS matrix separately from local checks. Keep generated maintainer reports in
ignored `internal/`.

## Passing extra arguments

Composer scripts support forwarding additional arguments using `--`.

Run PHPUnit with code coverage report generation.

```bash
composer tests -- --coverage-html code_coverage
```

Run PHPStan with a different memory limit.

```bash
composer static -- --memory-limit=512M
```

[Back to documentation](../README.md#documentation)
