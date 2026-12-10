# Loops in PHP

## Why do we need loops?

A loop runs the same block of code repeatedly, so you don't have to write it again and again. Without loops, printing numbers 1 to 100 would take 100 lines of code. With a loop, it takes 3.

Loops make code shorter, easier to maintain, and able to handle data whose size you don't know in advance (like rows from a database).

## Where are loops used?

- Displaying database results (products, users, blog posts) as HTML cards or table rows
- Going through form data or arrays (`$_POST`, `$_FILES`)
- Generating HTML like dropdown options, menus, or pagination links
- Processing files line by line
- Calculations such as totals, averages, or searching for a value
- Retrying a task until it succeeds

---

## 1. `for` loop

Use it when you **know how many times** to repeat.

```php
for ($i = 1; $i <= 5; $i++) {
    echo "Number: $i <br>";
}
```

Syntax: `for (initialization; condition; update)`

- `$i = 1` runs once at the start
- `$i <= 5` is checked before every round
- `$i++` runs after every round

**Real use:** generating pagination links (page 1 to 10).

---

## 2. `while` loop

Use it when you **don't know how many times**, and you want to keep going while a condition is true. The condition is checked **before** each round, so it may run zero times.

```php
$i = 1;
while ($i <= 5) {
    echo "Number: $i <br>";
    $i++;
}
```

**Real use:** reading database rows.

```php
while ($row = mysqli_fetch_assoc($result)) {
    echo $row['name'] . "<br>";
}
```

Be careful: if you forget `$i++`, the loop never ends (an infinite loop).

---

## 3. `do...while` loop

Like `while`, but the condition is checked **after** the code runs, so it always runs **at least once**.

```php
$i = 1;
do {
    echo "Number: $i <br>";
    $i++;
} while ($i <= 5);
```

Difference from `while`:

```php
$i = 10;

while ($i < 5) { echo "while runs"; }          // prints nothing
do { echo "do-while runs"; } while ($i < 5);   // prints once
```

**Real use:** showing a menu at least once, or retrying an action at least once.

---

## 4. `foreach` loop

Made specifically for **arrays and objects**. It's the most used loop in PHP.

**Values only:**

```php
$fruits = ["Apple", "Banana", "Mango"];

foreach ($fruits as $fruit) {
    echo $fruit . "<br>";
}
```

**Keys and values:**

```php
$student = ["name" => "Ali", "age" => 22, "city" => "Okara"];

foreach ($student as $key => $value) {
    echo "$key: $value <br>";
}
```

**Real use:** looping through products to build HTML.

```php
foreach ($products as $product) {
    echo "<div class='card'>{$product['title']}</div>";
}
```

**Modify values by reference** (note the `&`):

```php
$numbers = [1, 2, 3];
foreach ($numbers as &$n) {
    $n = $n * 2;
}
unset($n); // always unset the reference afterward
// $numbers is now [2, 4, 6]
```

---

## Loop control statements

**`break`** stops the loop completely.

```php
for ($i = 1; $i <= 10; $i++) {
    if ($i == 5) break;
    echo $i; // prints 1234
}
```

**`continue`** skips the current round and moves to the next.

```php
for ($i = 1; $i <= 5; $i++) {
    if ($i == 3) continue;
    echo $i; // prints 1245
}
```

---

## Nested loops

A loop inside another loop. Useful for tables and grids.

```php
for ($row = 1; $row <= 3; $row++) {
    for ($col = 1; $col <= 3; $col++) {
        echo $row * $col . " ";
    }
    echo "<br>";
}
```

---

## Alternative syntax (good for HTML templates)

PHP has a cleaner syntax when mixing loops with HTML:

```php
<ul>
<?php foreach ($users as $user): ?>
    <li><?= $user['name'] ?></li>
<?php endforeach; ?>
</ul>
```

The same works with `for: ... endfor;` and `while: ... endwhile;`.

---

## Quick comparison

| Loop | Best when | Runs at least once? |
|---|---|---|
| `for` | Number of repetitions is known | No |
| `while` | Repetitions unknown, condition-based | No |
| `do...while` | Must run once before checking | Yes |
| `foreach` | Working with arrays/objects | No (if array is empty) |

**Rule of thumb:** use `foreach` for arrays, `for` for counting, `while` for "keep going until something changes", and `do...while` when the first run is guaranteed.
