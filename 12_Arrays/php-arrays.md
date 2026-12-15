# PHP Arrays: Topic-wise Explanation

## 1. What is an Array in PHP?

An **array** is a special variable that can store **multiple values** under a single name. Instead of creating separate variables for each value, you group them together.

```php
// Without array (repetitive)
$fruit1 = "Apple";
$fruit2 = "Banana";
$fruit3 = "Mango";

// With array (clean)
$fruits = ["Apple", "Banana", "Mango"];
```

Each value in an array is called an **element**, and each element is identified by a **key** (also called an index).

PHP arrays are very flexible. They can hold different data types together (strings, numbers, booleans, even other arrays), and they grow or shrink automatically.

```php
$mixed = ["Naveed", 24, true, 5.5];
```

---

## 2. Use of Arrays in PHP

Arrays are used whenever you need to work with a **collection of related data**.

**Common uses:**

- **Storing lists**: names, products, cities, etc.
- **Handling form data**: PHP's `$_POST`, `$_GET`, and `$_FILES` are all arrays.
- **Database results**: rows fetched from MySQL come back as arrays.
- **Configuration settings**: storing app settings as key-value pairs.
- **Looping over data**: easily process many items with one loop.
- **Returning multiple values** from a function.

**Example: storing and accessing data**

```php
$students = ["Ali", "Sara", "Ahmed"];

echo $students[0];       // Ali
echo count($students);   // 3 (total elements)
```

**Useful built-in array functions:**

| Function | Purpose |
|---|---|
| `count($arr)` | Number of elements |
| `array_push($arr, $val)` | Add element at end |
| `array_pop($arr)` | Remove last element |
| `array_merge($a, $b)` | Combine arrays |
| `in_array($val, $arr)` | Check if value exists |
| `sort($arr)` | Sort in ascending order |
| `array_keys($arr)` | Get all keys |

---

## 3. Types of Arrays in PHP

PHP has **three types** of arrays.

### a) Indexed Array
Keys are **numbers**, starting from 0 automatically.

```php
$colors = ["Red", "Green", "Blue"];

echo $colors[0]; // Red
echo $colors[2]; // Blue
```

### b) Associative Array
Keys are **names (strings)** that you define. Useful when each value has a meaningful label.

```php
$person = [
    "name" => "Naveed",
    "age" => 24,
    "city" => "Okara"
];

echo $person["name"]; // Naveed
```

### c) Multidimensional Array
An array that contains **one or more arrays inside it**. Think of it like a table with rows and columns.

```php
$students = [
    ["Ali", 20, "BSIT"],
    ["Sara", 22, "BSCS"],
    ["Ahmed", 21, "BSSE"]
];

echo $students[1][0]; // Sara
echo $students[2][2]; // BSSE
```

You can also combine this with associative keys:

```php
$users = [
    ["name" => "Ali", "age" => 20],
    ["name" => "Sara", "age" => 22]
];

echo $users[0]["name"]; // Ali
```

---

## 4. `foreach` Loop in PHP

The `foreach` loop is designed **specifically for arrays**. It automatically goes through each element one by one, so you don't need to manage a counter or know the array's length.

### Syntax 1: Values only

```php
foreach ($array as $value) {
    // code using $value
}
```

```php
$fruits = ["Apple", "Banana", "Mango"];

foreach ($fruits as $fruit) {
    echo $fruit . "<br>";
}
```

**Output:**

```
Apple
Banana
Mango
```

### Syntax 2: Keys and values

```php
foreach ($array as $key => $value) {
    // code using $key and $value
}
```

```php
$person = ["name" => "Naveed", "age" => 24, "city" => "Okara"];

foreach ($person as $key => $value) {
    echo "$key: $value <br>";
}
```

**Output:**

```
name: Naveed
age: 24
city: Okara
```

### Looping a multidimensional array

```php
$users = [
    ["name" => "Ali", "age" => 20],
    ["name" => "Sara", "age" => 22]
];

foreach ($users as $user) {
    echo $user["name"] . " is " . $user["age"] . " years old.<br>";
}
```

### Why use `foreach`?

- Simpler and cleaner than `for` loops with arrays.
- Works with both indexed and associative arrays.
- No risk of going out of bounds.

> **Tip:** To modify array values inside the loop, use a reference with `&`:
>
> ```php
> foreach ($numbers as &$n) {
>     $n = $n * 2;
> }
> unset($n); // good practice after reference loops
> ```

---

## Quick Summary

| Topic | Key Point |
|---|---|
| **Array** | One variable holding multiple values |
| **Use** | Lists, form data, database results, configs |
| **Types** | Indexed, Associative, Multidimensional |
| **foreach** | Easiest loop to iterate over arrays |
