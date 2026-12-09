# Logical Operators in PHP

| Operator | Name | Example | True when |
|---|---|---|---|
| `&&` | And | `$a && $b` | both are true |
| `and` | And (low precedence) | `$a and $b` | both are true |
| `\|\|` | Or | `$a \|\| $b` | at least one is true |
| `or` | Or (low precedence) | `$a or $b` | at least one is true |
| `xor` | Exclusive or | `$a xor $b` | exactly one is true |
| `!` | Not | `!$a` | `$a` is false |

## Basic Example

```php
$age = 20;
$hasId = true;

if ($age >= 18 && $hasId) {
    echo "Entry allowed";
}

if ($age < 13 || $age > 65) {
    echo "Discount applies";
}

if (!$hasId) {
    echo "ID required";
}

var_dump(true xor false); // bool(true)
var_dump(true xor true);  // bool(false)
```

## `&&` vs `and` (Precedence Gotcha)

`and` and `or` have lower precedence than `=`, so they behave differently in assignments:

```php
$x = true && false;  // $x = (true && false) -> false
$y = true and false; // ($y = true) and false -> $y is true
```

In general, use `&&` and `||` in conditions to avoid surprises. The `or` keyword is mostly seen in older patterns like `mysqli_connect(...) or die(...)`.

## Short-Circuit Evaluation

PHP stops evaluating as soon as the result is known:

```php
if (isset($user) && $user->isAdmin()) {
    // $user->isAdmin() never runs if $user isn't set
}
```

## Related: Null Coalescing

Not a logical operator, but often used alongside them:

```php
$name = $_GET['name'] ?? 'Guest';
```
