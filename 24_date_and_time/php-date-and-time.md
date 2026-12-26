# Date and Time in PHP

In PHP, you can use the built-in `date()` function to get the current date and time, or to format a specific date and time.

## 1. `date()` Function

**Syntax:**

```php
date(format, timestamp);
```

- `format`: Specifies the format of the date and time.
- `timestamp`: Optional. Specifies a particular Unix timestamp. If omitted, the current date and time are used.

**Example:**

```php
<?php

echo date("d-m-Y");

?>
```

**Output (example):**

```
26-12-2026
```

## 2. Date Format Characters

| Character | Description | Example |
|---|---|---|
| `d` | Day (01–31) | 26 |
| `D` | Short day name | Sat |
| `l` | Full day name | Saturday |
| `m` | Month (01–12) | 12 |
| `M` | Short month name | Dec |
| `F` | Full month name | December |
| `Y` | Four-digit year | 2026 |
| `y` | Two-digit year | 26 |

**Example:**

```php
<?php

echo date("d/m/Y");
echo "<br>";

echo date("l");
echo "<br>";

echo date("F");

?>
```

## 3. Get Current Time

| Character | Description | Example |
|---|---|---|
| `h` | 12-hour format (01–12) | 11 |
| `H` | 24-hour format (00–23) | 23 |
| `i` | Minutes | 37 |
| `s` | Seconds | 45 |
| `a` | Lowercase am/pm | pm |
| `A` | Uppercase AM/PM | PM |

**Example:**

```php
<?php

echo date("h:i:s A");

?>
```

**Output:**

```
11:37:45 PM
```

## 4. Display Date and Time Together

```php
<?php

echo date("d-m-Y h:i:s A");

?>
```

**Output:**

```
26-12-2026 11:37:45 PM
```

## 5. Set Timezone in PHP

PHP uses a default timezone. You can change it using `date_default_timezone_set()`.

**Syntax:**

```php
date_default_timezone_set("Asia/Karachi");
```

**Example:**

```php
<?php

date_default_timezone_set("Asia/Karachi");

echo date("d-m-Y");
echo "<br>";

echo date("h:i:s A");

?>
```

This sets the timezone to Pakistan Standard Time (PKT).

## 6. `time()` Function

The `time()` function returns the current Unix timestamp: the number of seconds elapsed since January 1, 1970 (UTC).

```php
<?php

echo time();

?>
```

**Example output:**

```
1798310265
```

You can also use it with `date()`:

```php
<?php

echo date("d-m-Y", time());

?>
```

## 7. `strtotime()` Function

The `strtotime()` function converts an English textual date/time description into a Unix timestamp.

```php
<?php

echo date("d-m-Y", strtotime("tomorrow"));
echo "<br>";

echo date("d-m-Y", strtotime("next Sunday"));
echo "<br>";

echo date("d-m-Y", strtotime("+7 days"));

?>
```

## 8. `DateTime` Class

PHP also provides the `DateTime` class for working with dates and times.

```php
<?php

$date = new DateTime();

echo $date->format("d-m-Y");
echo "<br>";

echo $date->format("h:i:s A");

?>
```

**Modifying dates:**

```php
<?php

$date = new DateTime();

$date->modify("+7 days");

echo $date->format("d-m-Y");

?>
```

## Important PHP Date and Time Functions

| Function | Purpose |
|---|---|
| `date()` | Formats date and time |
| `time()` | Returns current Unix timestamp |
| `strtotime()` | Converts textual date into timestamp |
| `date_default_timezone_set()` | Sets default timezone |
| `date_default_timezone_get()` | Gets default timezone |
| `getdate()` | Returns date/time information as an array |
| `checkdate()` | Validates a date |
| `mktime()` | Creates a Unix timestamp |

## Recommendation

Learn `date()`, `time()`, `strtotime()`, and `date_default_timezone_set()` first. These are particularly useful when developing PHP applications.
