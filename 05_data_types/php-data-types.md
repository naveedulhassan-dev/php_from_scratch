# Data Types in PHP

## Total Data Types

**10 data types**, divided into 3 categories:

- **Scalar (4):** String, Integer, Float, Boolean
- **Compound (2):** Array, Object
- **Special (4):** NULL, Resource, Callable, Iterable

(Some sources count only 8 by leaving out Callable and Iterable.)

## Names and Examples

| Type | Example |
|---|---|
| **String** | `$name = "Naveed";` |
| **Integer** | `$age = 25;` |
| **Float** | `$price = 99.99;` |
| **Boolean** | `$isActive = true;` |
| **Array** | `$colors = ["red", "green", "blue"];` |
| **Object** | `class Car {}  $car = new Car();` |
| **NULL** | `$x = null;` |
| **Resource** | `$file = fopen("test.txt", "r");` |
| **Callable** | `$fn = fn($a) => $a * 2;` |
| **Iterable** | `function show(iterable $items) {}` |

Check a type with `var_dump($x);` or `gettype($x);`

## Interview Questions

**1. How many data types are in PHP?**
10 (4 scalar, 2 compound, 4 special).

**2. Is PHP statically or dynamically typed?**
Loosely (dynamically) typed. You don't declare a type; PHP decides it at runtime based on the value.

**3. Difference between `var_dump()` and `gettype()`?**
`var_dump()` shows the type and value. `gettype()` returns only the type name as a string.

**4. Difference between `NULL` and `0` or empty string?**
`NULL` means no value at all. `0` is an integer and `""` is an empty string, so both are actual values.

**5. What are the types of arrays in PHP?**
- Indexed (numeric keys)
- Associative (named keys)
- Multidimensional (arrays inside arrays)

**6. What is type casting?**
Converting one type to another: `(int)"5"`, `(string)10`, `(bool)1`.

**7. Difference between `==` and `===`?**
`==` compares values only (`"5" == 5` is true). `===` compares value and type (`"5" === 5` is false).

**8. What is a Resource?**
A special variable holding a reference to an external resource, such as a file handle or database connection.

**9. What does `declare(strict_types=1);` do?**
It enforces strict type checking for function arguments and return values instead of automatic conversion.

**10. What is `isset()` vs `empty()`?**
`isset()` returns true if the variable exists and is not NULL. `empty()` returns true if the value is falsy (`0`, `""`, `null`, `false`, `[]`).

**11. What is type juggling?**
PHP's automatic conversion of types, e.g. `"5" + 3` gives `8`.

**12. Which values are considered `false` in PHP?**
`false`, `0`, `0.0`, `""`, `"0"`, `[]`, `null`.
