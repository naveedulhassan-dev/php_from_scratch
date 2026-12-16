# Include and Load File Functions in PHP

PHP provides four main functions to include or load external files into another PHP file:

1. `include`
2. `require`
3. `include_once`
4. `require_once`

## 1. `include()`

- Includes and executes the specified file.
- If the file is missing, PHP generates a **warning**, but the remaining script continues executing.

**Example:**

`header.php`

```php
<h1>Welcome to PHP</h1>
```

`index.php`

```php
include "header.php";

echo "This is the main page.";
```

**Output:**

```text
Welcome to PHP
This is the main page.
```

## 2. `require()`

- Includes and executes the specified file.
- If the file is missing, PHP generates an **error** and stops script execution.

**Example:**

```php
require "header.php";

echo "This is the main page.";
```

If `header.php` does not exist, the second statement will not execute.

## 3. `include_once()`

- Works like `include`.
- Includes the file only once, even if you call it multiple times.
- Prevents duplicate declarations and repeated execution.

**Example:**

```php
include_once "header.php";
include_once "header.php";
```

The file executes only once.

## 4. `require_once()`

- Works like `require`.
- Includes the file only once.
- If the file is missing, script execution stops with an error.

**Example:**

```php
require_once "header.php";
require_once "header.php";
```

The file executes only once.

---

## Difference Between `include` and `require`

| Function | Missing file | Script continues? |
|---|---|---|
| `include` | Warning | Yes |
| `require` | Error | No |
| `include_once` | Warning | Yes |
| `require_once` | Error | No |

## Difference Between `include` and `include_once`

```php
include "test.php";
include "test.php";
```

The file executes twice.

```php
include_once "test.php";
include_once "test.php";
```

The file executes only once.

## Real-World Example

Suppose your website has multiple pages with the same header and footer.

**Project structure:**

```text
project/
│
├── index.php
├── about.php
│
├── header.php
└── footer.php
```

**`header.php`**

```php
<h1>My Website</h1>
<nav>Home | About | Contact</nav>
```

**`footer.php`**

```php
<footer>
    Copyright 2026
</footer>
```

**`index.php`**

```php
<?php

include "header.php";

echo "<h2>Home Page</h2>";

include "footer.php";

?>
```

This allows you to reuse the same header and footer across multiple pages without writing the same code repeatedly.

---

## Interview Questions

**1. What is the purpose of `include()` in PHP?**

To include and execute another PHP file.

**2. What is the difference between `include()` and `require()`?**

`include()` generates a warning if the file is missing, while `require()` generates an error and stops execution.

**3. What is the purpose of `include_once()`?**

To ensure that a file is included only once.

**4. What is the difference between `require()` and `require_once()`?**

`require()` can include the same file multiple times, while `require_once()` includes it only once.

**5. Can we include an HTML file using `include()`?**

Yes. PHP can include HTML files as well as PHP files.

## Quick Revision

| Function | Purpose |
|---|---|
| `include()` | Include a file |
| `require()` | Include a required file |
| `include_once()` | Include a file once |
| `require_once()` | Require a file once |

**Recommendation:** Use `require_once()` for essential configuration files and files containing function or class declarations. Use `include()` for optional components such as headers and footers.
