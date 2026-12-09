# PHP Operators

## 1. What are Operators?

Operators are symbols that perform operations on variables and values. The values they work on are called **operands**.

```php
$sum = 10 + 5; // + is the operator; 10 and 5 are operands
```

## 2. Example of Operators

```php
<?php
$a = 10;
$b = 3;

echo $a + $b;   // 13 (Addition)
echo $a % $b;   // 1  (Modulus)
echo $a > $b;   // 1  (true)
echo ($a > 5 && $b < 5); // 1 (Logical AND)
?>
```

## 3. Types of Operators

### 1. Arithmetic
Math operations.

| Operator | Name | Example |
|---|---|---|
| `+` | Addition | `$a + $b` |
| `-` | Subtraction | `$a - $b` |
| `*` | Multiplication | `$a * $b` |
| `/` | Division | `$a / $b` |
| `%` | Modulus (remainder) | `$a % $b` |
| `**` | Exponentiation | `$a ** $b` |

### 2. Assignment
Assign values to variables: `=`, `+=`, `-=`, `*=`, `/=`, `%=`, `.=`

```php
$x = 5;
$x += 3; // $x = 8
```

### 3. Comparison
Compare two values (returns true/false).

| Operator | Meaning |
|---|---|
| `==` | Equal (value only) |
| `===` | Identical (value and type) |
| `!=` or `<>` | Not equal |
| `!==` | Not identical |
| `>`, `<`, `>=`, `<=` | Greater/less comparisons |
| `<=>` | Spaceship (returns -1, 0, or 1) |

### 4. Increment / Decrement
Increase or decrease by 1.

| Operator | Name |
|---|---|
| `++$x` | Pre-increment |
| `$x++` | Post-increment |
| `--$x` | Pre-decrement |
| `$x--` | Post-decrement |

### 5. Logical
Combine conditions.

| Operator | Meaning |
|---|---|
| `&&` or `and` | True if both are true |
| `\|\|` or `or` | True if at least one is true |
| `!` | NOT (reverses result) |
| `xor` | True if only one is true |

### 6. String
Work with strings.

- `.` concatenation: `"Hello" . " World"`
- `.=` concatenation assignment: `$s .= "text"`

### 7. Array
Work with arrays.

| Operator | Meaning |
|---|---|
| `+` | Union |
| `==` | Same key/value pairs |
| `===` | Same pairs, order, and types |
| `!=`, `!==` | Not equal / not identical |

### 8. Conditional (Ternary and Null Coalescing)

```php
$result = ($age >= 18) ? "Adult" : "Minor"; // Ternary
$name = $_GET['name'] ?? "Guest";           // Null coalescing
```

## 4. Interview Questions

**Q1. What is the difference between `==` and `===`?**
`==` compares only values (type juggling happens). `===` compares both value and type.
`5 == "5"` is true; `5 === "5"` is false.

**Q2. What is the difference between `&&` and `and`?**
Both do logical AND, but `&&` has higher precedence than `and`.

**Q3. What is the difference between `++$x` and `$x++`?**
`++$x` increments first, then returns the value. `$x++` returns the value first, then increments.

**Q4. What is the spaceship operator `<=>`?**
It compares two values and returns `-1` (less), `0` (equal), or `1` (greater).

**Q5. What is the null coalescing operator `??`?**
It returns the left value if it exists and is not null; otherwise it returns the right value.

**Q6. What is the difference between `.` and `+`?**
`.` concatenates strings. `+` adds numbers (or merges arrays).

**Q7. What does `%` do?**
It returns the remainder of a division: `10 % 3 = 1`.

**Q8. What is the difference between `||` and `or`?**
Same function, but `||` has higher precedence than `or`.

**Q9. What is the difference between `!=` and `!==`?**
`!=` checks if values differ. `!==` checks if value or type differs.

**Q10. What is operator precedence?**
It decides which operator runs first in an expression. For example, `*` runs before `+`, so `2 + 3 * 4 = 14`. Use parentheses `()` to control order.

**Q11. What is the difference between ternary `?:` and `??`?**
`?:` checks whether a condition is truthy. `??` checks whether a value is set and not null.

**Q12. What is the `xor` operator?**
It returns true only if exactly one of the two conditions is true.
