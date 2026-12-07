# Constants in PHP

## What are constants?
A constant is a named value that **cannot be changed or removed** once defined. It has no `$` sign and is global in scope.

## Constants vs Variables

| | Constant | Variable |
|---|---|---|
| Symbol | No `$` | Starts with `$` |
| Change value | Not allowed | Allowed |
| Scope | Global everywhere | Depends on where declared |
| Naming | Usually UPPERCASE | Usually camelCase |
| Define with | `define()` / `const` | `$x = 5;` |

## Two ways to define

```php
// 1. define()
define('SITE_NAME', 'MySite');

// 2. const keyword
const MAX_USERS = 100;
```

| `define()` | `const` |
|---|---|
| Runs at runtime | Compile time |
| Can be used inside `if`/functions | Only top-level (or inside a class) |
| Name can be dynamic (expression) | Name must be a plain identifier |

## Examples

```php
<?php
define('PI', 3.14);
const APP_ENV = 'development';

echo PI;          // 3.14
echo APP_ENV;     // development

// Array constant
const COLORS = ['red', 'green'];
echo COLORS[0];   // red

// Check & read dynamically
if (defined('PI')) {
    echo constant('PI');
}

// Class constant
class Config {
    const VERSION = '1.0';
}
echo Config::VERSION;

// Magic/predefined constants
echo __LINE__;
echo __FILE__;
echo PHP_VERSION;
```

## Interview Questions

1. **What is a constant in PHP?**
   A fixed named value that can't be changed after definition.

2. **Difference between `define()` and `const`?**
   `define()` works at runtime (even inside conditions); `const` is compile-time and only at top level or in a class.

3. **Can you change a constant's value?**
   No. Redefining gives a warning and keeps the old value.

4. **Are constants case-sensitive?**
   Yes (since PHP 8, always).

5. **Do constants need a `$`?**
   No.

6. **How do you check if a constant exists?**
   `defined('NAME')`.

7. **Can constants store arrays?**
   Yes (`const` since PHP 5.6, `define()` since PHP 7).

8. **How do you access a class constant?**
   `ClassName::CONSTANT` or `self::CONSTANT` inside the class.

9. **What are magic constants?**
   Constants whose value changes by location, e.g. `__LINE__`, `__FILE__`, `__DIR__`, `__FUNCTION__`, `__CLASS__`.

10. **Constant vs variable: when to use which?**
    Use constants for fixed config values (DB name, app name); variables for data that changes.

11. **Can constants be used inside functions without `global`?**
    Yes, they're automatically global.
