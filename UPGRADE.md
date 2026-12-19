# Upgrade Guide

## 0.2.0

### Dependency family

This release requires `ui-awesome/html` `^0.7.2` and `ui-awesome/html-core` `^0.9.2`; `0.1.0` required `^0.6` and
`^0.8`. Update your own constraints for those packages together with this one.

```bash
composer require ui-awesome/html-field:^0.2 --with-all-dependencies
```

### Explicit `null` value

`value(null)` no longer falls back to the form model. It now renders the control without the model value and clears the
selection or content of the control. Remove the call to keep reading the model.

```php
// Before: renders the model value.
Field::tag()->formModel($form)->property('email')->value(null);

// After: renders the model value.
Field::tag()->formModel($form)->property('email');
```
