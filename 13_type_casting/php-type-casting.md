# Type Casting in PHP

Type casting converts a value from one data type to another. PHP supports both **implicit** (automatic) and **explicit** (manual) casting.

## Explicit Casting

Put the target type in parentheses before the value:

```php
$x = "123abc";

$int    = (int) $x;       // 123
$float  = (float) "3.14"; // 3.14
$string = (string) 42;    // "42"
$bool   = (bool) "hello"; // true
$array  = (array) "text"; // ["text"]
$object = (object) ['a' => 1]; // stdClass object with ->a = 1
```

### Available cast types

| Cast | Alias | Result |
|---|---|---|
| `(int)` | `(integer)` | Integer |
| `(float)` | `(double)`, `(real)*` | Float |
| `(string)` | | String |
| `(bool)` | `(boolean)` | Boolean |
| `(array)` | | Array |
| `(object)` | | Object |
| `(unset)`* | | NULL |

\* `(real)` and `(unset)` were both removed in PHP 8.0.

## Function-style Alternatives

```php
intval("42abc");          // 42
floatval("1.5e3");        // 1500.0
strval(99);               // "99"
boolval(0);               // false
settype($var, "integer"); // changes $var in place
```

`intval()` also accepts a base: `intval("ff", 16); // 255`

## Implicit Casting (Type Juggling)

PHP converts types automatically depending on context:

```php
$sum = "5" + 10;      // 15 (string -> int)
$str = "Total: " . 5; // "Total: 5" (int -> string)
```

## Important Conversion Rules

**To boolean**: these are `false`, everything else is `true`:

- `false`, `0`, `0.0`, `""`, `"0"`, `[]` (empty array), `null`

**To integer:**

```php
(int) "42abc"; // 42 (reads leading digits)
(int) "abc";   // 0
(int) 3.99;    // 3 (truncates, doesn't round)
(int) true;    // 1
(int) null;    // 0
```

**To string:**

```php
(string) true;  // "1"
(string) false; // "" (empty string)
(string) null;  // ""
```

## Strict Types (PHP 7+)

To prevent silent coercion in function calls, enable strict typing at the top of a file:

```php
<?php
declare(strict_types=1);

function add(int $a, int $b): int {
    return $a + $b;
}

add(5, "10"); // TypeError in strict mode
```

Without `strict_types`, `"10"` would be quietly converted to `10`.

## Common Pitfalls

1. **Float precision:** `(int) ((0.1 + 0.7) * 10)` gives `7`, not `8`, because of floating-point imprecision.
2. **Loose comparison:** `"abc" == 0` was `true` before PHP 8; in PHP 8+ it's `false`. Prefer `===` for strict comparison.
3. **Non-numeric strings in math:** In PHP 8, `"abc" * 2` throws a `TypeError`, and `"5 apples" + 1` gives `6` with a warning.

## Practical Example: Form Input

```php
$age   = (int) ($_POST['age'] ?? 0);
$price = (float) ($_POST['price'] ?? 0);

if ($age > 0) {
    echo "Age: $age";
}
```

Casting user input like this is a quick way to coerce numeric values, but for real validation use `filter_var()`:

```php
$age = filter_var($_POST['age'], FILTER_VALIDATE_INT);
```
