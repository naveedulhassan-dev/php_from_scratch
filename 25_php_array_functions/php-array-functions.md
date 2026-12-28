# Important Array Functions in PHP

PHP provides many built-in array functions that help you add, remove, search, sort, merge, filter and manipulate arrays. Here are the most important ones, with examples.

## Contents

1. [Adding Elements](#1-adding-elements-to-an-array)
2. [Removing Elements](#2-removing-elements-from-an-array)
3. [Searching](#3-searching-in-an-array)
4. [Sorting](#4-sorting-arrays)
5. [Array Information](#5-array-information-functions)
6. [Merging and Combining](#6-merging-and-combining-arrays)
7. [Transformation](#7-array-transformation-functions)
8. [Other Useful Functions](#8-other-useful-array-functions)
9. [Functions to Remember](#9-most-important-functions-to-remember)
10. [Practice Exercises](#10-practice-exercises)

---

## 1. Adding Elements to an Array

### `array_push()`

Adds one or more elements at the **end** of an array.

```php
$fruits = ["Apple", "Banana"];

array_push($fruits, "Mango", "Orange");

print_r($fruits);
```

Output:

```text
Array
(
    [0] => Apple
    [1] => Banana
    [2] => Mango
    [3] => Orange
)
```

### `array_unshift()`

Adds one or more elements at the **beginning** of an array.

```php
$fruits = ["Apple", "Banana"];

array_unshift($fruits, "Mango");

print_r($fruits);
```

### Adding directly

You can also add elements without using a function.

```php
$fruits[] = "Orange";
```

---

## 2. Removing Elements from an Array

### `array_pop()`

Removes the **last** element.

```php
$fruits = ["Apple", "Banana", "Mango"];

array_pop($fruits);

print_r($fruits);
```

Output:

```text
Array
(
    [0] => Apple
    [1] => Banana
)
```

### `array_shift()`

Removes the **first** element.

```php
array_shift($fruits);
```

### `unset()`

Removes an element using its index or key.

```php
$fruits = ["Apple", "Banana", "Mango"];

unset($fruits[1]);

print_r($fruits);
```

---

## 3. Searching in an Array

### `in_array()`

Checks whether a value exists in an array.

```php
$fruits = ["Apple", "Banana", "Mango"];

if (in_array("Apple", $fruits)) {
    echo "Fruit found";
}
```

Output:

```text
Fruit found
```

### `array_search()`

Searches for a value and returns its key/index.

```php
$fruits = ["Apple", "Banana", "Mango"];

echo array_search("Banana", $fruits);
```

Output:

```text
1
```

### `array_key_exists()`

Checks whether a specific key exists.

```php
$user = [
    "name" => "Naveed",
    "age" => 23
];

var_dump(array_key_exists("name", $user));
```

Output:

```text
bool(true)
```

---

## 4. Sorting Arrays

### `sort()`

Sorts an array in ascending order and resets its keys.

```php
$numbers = [40, 10, 30, 20];

sort($numbers);

print_r($numbers);
```

Output (shortened):

```text
[10, 20, 30, 40]
```

### `rsort()`

Sorts an array in descending order.

```php
rsort($numbers);
```

### `asort()`

Sorts an associative array by **values** in ascending order while preserving keys.

```php
$marks = [
    "Ali" => 80,
    "John" => 60,
    "Naveed" => 90
];

asort($marks);

print_r($marks);
```

### `arsort()`

Sorts an associative array by **values** in descending order.

```php
arsort($marks);
```

### `ksort()`

Sorts an associative array by **keys** in ascending order.

```php
ksort($marks);
```

### `krsort()`

Sorts an associative array by **keys** in descending order.

```php
krsort($marks);
```

---

## 5. Array Information Functions

### `count()`

Returns the total number of elements.

```php
$numbers = [10, 20, 30, 40];

echo count($numbers); // 4
```

### `sizeof()`

An alias of `count()`.

```php
echo sizeof($numbers);
```

### `array_sum()`

Returns the sum of array values.

```php
$numbers = [10, 20, 30];

echo array_sum($numbers); // 60
```

### `array_product()`

Returns the product of array values.

```php
$numbers = [2, 3, 4];

echo array_product($numbers); // 24
```

### `array_keys()`

Returns all keys of an array.

```php
$user = [
    "name" => "Naveed",
    "age" => 23
];

print_r(array_keys($user));
```

Output:

```text
Array
(
    [0] => name
    [1] => age
)
```

### `array_values()`

Returns all values of an array.

```php
print_r(array_values($user));
```

Output:

```text
Array
(
    [0] => Naveed
    [1] => 23
)
```

---

## 6. Merging and Combining Arrays

### `array_merge()`

Combines two or more arrays.

```php
$arr1 = ["Apple", "Banana"];
$arr2 = ["Mango", "Orange"];

$result = array_merge($arr1, $arr2);

print_r($result);
```

### `array_combine()`

Creates an associative array using one array as keys and another as values.

```php
$keys = ["name", "age", "city"];
$values = ["Naveed", 23, "Lahore"];

$result = array_combine($keys, $values);

print_r($result);
```

Output:

```text
Array
(
    [name] => Naveed
    [age] => 23
    [city] => Lahore
)
```

### `array_slice()`

Extracts a portion of an array **without modifying** the original array.

```php
$numbers = [10, 20, 30, 40, 50];

$result = array_slice($numbers, 1, 3);

print_r($result);
```

Output (shortened):

```text
[20, 30, 40]
```

### `array_splice()`

Removes or replaces a portion of an array and **modifies** the original array.

```php
$numbers = [10, 20, 30, 40, 50];

array_splice($numbers, 1, 2);

print_r($numbers);
```

Output (shortened):

```text
[10, 40, 50]
```

---

## 7. Array Transformation Functions

### `array_map()`

Applies a function to every element of an array.

```php
$numbers = [1, 2, 3, 4];

$result = array_map(function($num) {
    return $num * 2;
}, $numbers);

print_r($result);
```

Output (shortened):

```text
[2, 4, 6, 8]
```

### `array_filter()`

Filters array elements based on a condition. Original keys are preserved.

```php
$numbers = [10, 15, 20, 25, 30];

$result = array_filter($numbers, function($num) {
    return $num > 20;
});

print_r($result);
```

Output:

```text
Array
(
    [3] => 25
    [4] => 30
)
```

### `array_reduce()`

Reduces an array to a single value.

```php
$numbers = [10, 20, 30, 40];

$result = array_reduce($numbers, function($carry, $num) {
    return $carry + $num;
}, 0);

echo $result; // 100
```

---

## 8. Other Useful Array Functions

| Function | Purpose |
|---|---|
| `array_reverse()` | Reverses array elements |
| `array_unique()` | Removes duplicate values |
| `array_flip()` | Exchanges keys and values |
| `array_fill()` | Fills an array with values |
| `array_rand()` | Returns random key(s) |
| `array_chunk()` | Splits an array into smaller arrays |
| `range()` | Creates an array of a range of values |
| `shuffle()` | Randomly shuffles array elements |
| `array_diff()` | Finds values present in the first array but not others |
| `array_intersect()` | Finds common values between arrays |
| `array_walk()` | Applies a callback to every element |

### Quick examples

```php
// Reverse
array_reverse([1, 2, 3]);

// Remove duplicates
array_unique([1, 2, 2, 3]);

// Generate numbers
range(1, 5);

// Shuffle
shuffle($numbers);

// Split into chunks
array_chunk([1, 2, 3, 4, 5, 6], 2);
```

---

## 9. Most Important Functions to Remember

These are especially useful when developing PHP applications.

| Function | Remember |
|---|---|
| `count()` | Count elements |
| `array_push()` | Add at end |
| `array_pop()` | Remove from end |
| `array_shift()` | Remove from beginning |
| `array_unshift()` | Add at beginning |
| `in_array()` | Search value |
| `array_search()` | Find index/key |
| `array_keys()` | Get keys |
| `array_values()` | Get values |
| `array_merge()` | Merge arrays |
| `sort()` | Ascending sort |
| `array_map()` | Transform elements |
| `array_filter()` | Filter elements |
| `array_reduce()` | Calculate one result |

---

## 10. Practice Exercises

Try solving these yourself without watching a tutorial.

- [ ] Create an array of 5 numbers and find its total using `array_sum()`.
- [ ] Add two new fruits using `array_push()`.
- [ ] Remove the first element using `array_shift()`.
- [ ] Check whether 50 exists using `in_array()`.
- [ ] Sort an array in descending order using `rsort()`.
- [ ] Extract the first three elements using `array_slice()`.
- [ ] Use `array_map()` to multiply every number by 5.
- [ ] Use `array_filter()` to get only even numbers.
- [ ] Remove duplicate values using `array_unique()`.
- [ ] Merge two associative arrays using `array_merge()`.

---

> **Recommendation:** Focus especially on `array_map()`, `array_filter()` and `array_reduce()`. These three functions are very important for modern PHP development.

Official documentation: [PHP Array Functions](https://www.php.net/manual/en/ref.array.php)
