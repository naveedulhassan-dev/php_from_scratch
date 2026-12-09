# PHP Conditional Statements

## What is a Conditional Statement?
A conditional statement lets a program make decisions. It runs a block of code only if a given condition is true (or false), so the program can behave differently in different situations.

## Types of Conditional Statements in PHP
1. **if** – runs code if the condition is true
2. **if...else** – runs one block if true, another if false
3. **if...elseif...else** – checks multiple conditions in order
4. **switch** – selects one block from many fixed values
5. **match** (PHP 8+) – a stricter, expression-based alternative to switch
6. **Ternary operator (`?:`)** – a short form of if...else
7. **Null coalescing operator (`??`)** – gives a default value if a variable is null or not set

## What is the `if` condition?
The `if` statement is the simplest conditional statement. It executes a block of code only when the given condition evaluates to `true`. If the condition is `false`, PHP skips the block.

## Syntax of `if`
```php
if (condition) {
    // code to execute if condition is true
}
```

## Example
```php
<?php
$age = 20;

if ($age >= 18) {
    echo "You are eligible to vote.";
}
?>
```
**Output:** `You are eligible to vote.`

**if...else example:**
```php
<?php
$marks = 40;

if ($marks >= 50) {
    echo "Pass";
} else {
    echo "Fail";
}
?>
```
**Output:** `Fail`

## Interview Questions

**1. What is the difference between `if` and `if...else`?**
`if` runs code only when the condition is true. `if...else` also provides an alternative block that runs when the condition is false.

**2. What is the difference between `==` and `===`?**
`==` compares values only (with type conversion). `===` compares both value and data type.
Example: `5 == "5"` is true, `5 === "5"` is false.

**3. When should you use `switch` instead of `if...elseif`?**
Use `switch` when comparing one variable against many fixed values. It is cleaner and more readable.

**4. What is the ternary operator?**
A shorthand for if...else:
```php
$result = ($age >= 18) ? "Adult" : "Minor";
```

**5. Can we use multiple conditions in one `if`?**
Yes, using logical operators: `&&` (AND), `||` (OR), `!` (NOT).
```php
if ($age >= 18 && $age <= 60) { ... }
```

**6. What is `elseif` vs `else if`?**
Both work in PHP when using curly braces. With the colon syntax, only `elseif` is allowed.

**7. What values are treated as `false` in PHP?**
`false`, `0`, `0.0`, `""` (empty string), `"0"`, `null`, `[]` (empty array).

**8. What is the difference between `switch` and `match`?**
`match` uses strict comparison (`===`), returns a value, and throws an error if no case matches. `switch` uses loose comparison (`==`) and needs `break`.

**9. What is a nested `if`?**
An `if` statement placed inside another `if` statement.

**10. What does `??` do?**
It returns the left value if it exists and is not null; otherwise it returns the right value.
```php
$name = $_GET['name'] ?? "Guest";
```
