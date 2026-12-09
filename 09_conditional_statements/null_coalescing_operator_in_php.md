# Null Coalescing Operator (`??`) in PHP

## 1. What is the Null Coalescing Operator?

The null coalescing operator (`??`) returns the left operand if it
exists and is not `null`; otherwise, it returns the right operand.

## 2. Example

``` php
<?php

$name = null;

$result = $name ?? "Guest";

echo $result; // Guest

?>
```

**Explanation:** - If `$name` contains a value other than `null`, it
returns `$name`. - If `$name` is `null` or not set, it returns
`"Guest"`.

## 3. More Examples

``` php
<?php

$name = "Naveed";
echo $name ?? "Guest"; // Naveed

$age = null;
echo $age ?? 20; // 20

?>
```

## 4. Difference Between `??` and Ternary (`?:`)

  -----------------------------------------------------------------------
  `??`                                `?:`
  ----------------------------------- -----------------------------------
  Checks whether a variable exists    Checks whether a value is truthy.
  and is not null.                    

  Returns the left value if not null. Returns the left value if truthy.

  Does not treat `0` or `""` as null. Treats `0` and `""` as false.
  -----------------------------------------------------------------------

Example:

``` php
<?php

$value = 0;

echo $value ?? 10; // 0
echo $value ?: 10; // 10

?>
```

## 5. Interview Questions

**Q1. What is the null coalescing operator in PHP?**

It provides a default value when a variable is not set or is null.

**Q2. Which symbol is used for null coalescing?**

`??`

**Q3. What happens if the variable is null?**

It returns the right-hand value.

**Q4. Does `??` generate an error if a variable is not defined?**

No, it safely handles undefined variables.

**Q5. What is the difference between `??` and `?:`?**

`??` checks for null or undefined values, whereas `?:` checks whether
the value is truthy.

**Important:** The null coalescing operator was introduced in **PHP
7.0**.
