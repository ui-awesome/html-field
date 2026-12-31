# Installation guide

## System requirements

- [`PHP`](https://www.php.net/downloads) 8.4 or higher.
- [`Composer`](https://getcomposer.org/download/) for dependency management.

## Installation

### Method 1: Using [Composer](https://getcomposer.org/download/) (recommended)

Install the package.

```bash
composer require ui-awesome/html-field:^0.3
```

Composer also installs `ui-awesome/html`, which has the controls, `ui-awesome/model`, which gives the data of the
fields, and `ui-awesome/theme`.

### Method 2: Manual installation

Add to your `composer.json`.

```json
{
  "require": {
    "ui-awesome/html-field": "^0.3"
  }
}
```

Then run.

```bash
composer update
```

## Next steps

- ⚙️ [Configuration reference](configuration.md)
- 💡 [Usage examples](examples.md)
- 🧪 [Testing guide](testing.md)
