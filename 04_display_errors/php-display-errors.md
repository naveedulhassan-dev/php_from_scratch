# Display Errors in PHP

Add this at the top of your PHP file:

```php
<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
```

Or set it permanently in `php.ini`:

```ini
display_errors = On
error_reporting = E_ALL
```

Restart your server after editing `php.ini`.

**Note:** Turn this off in production and log errors instead (`log_errors = On`).
