# The `<=>` Operator in PHP (Spaceship Operator)

The `<=>` operator is called the **spaceship operator** (PHP 7+). It compares two values and returns an integer:

- `-1` if the left side is **less than** the right
- `0` if both are **equal**
- `1` if the left side is **greater than** the right

```php
echo 5 <=> 10;   // -1
echo 10 <=> 10;  // 0
echo 15 <=> 10;  // 1
```

It works with strings and arrays too:

```php
echo "apple" <=> "banana";  // -1 (alphabetical comparison)
echo "b" <=> "a";           // 1
echo [1, 2, 3] <=> [1, 2, 4];  // -1
```

## Main use: sorting with `usort()`

Before PHP 7, custom sort functions needed several lines of if/else. Now it's one line:

```php
$numbers = [5, 2, 8, 1];

usort($numbers, fn($a, $b) => $a <=> $b);
print_r($numbers);  // [1, 2, 5, 8] ascending

usort($numbers, fn($a, $b) => $b <=> $a);
print_r($numbers);  // [8, 5, 2, 1] descending
```

## Sorting an array of records by a field

```php
$users = [
    ['name' => 'Ali', 'age' => 30],
    ['name' => 'Sara', 'age' => 22],
    ['name' => 'Naveed', 'age' => 25],
];

usort($users, fn($a, $b) => $a['age'] <=> $b['age']);
// Sorted by age: Sara (22), Naveed (25), Ali (30)
```

## Sorting by multiple fields

Compare arrays directly:

```php
usort($users, fn($a, $b) => [$a['age'], $a['name']] <=> [$b['age'], $b['name']]);
```

## Note

It uses the same loose comparison rules as `==`, so `"10" <=> "9"` compares numerically (`1`) because both are numeric strings.
