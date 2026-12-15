# Local vs Global Variables in PHP

In PHP, **scope** decides where a variable can be accessed.

## Local variables

A variable declared inside a function is local. It exists only while the function runs and can't be seen outside it.

```php
function greet() {
    $name = "Naveed";   // local
    echo $name;         // works
}

greet();
echo $name;             // Warning: Undefined variable $name
```

## Global variables

A variable declared outside any function is global. Unlike many languages, PHP functions **cannot** see global variables automatically.

```php
$count = 10;            // global

function show() {
    echo $count;        // Warning: Undefined variable $count
}
```

## Accessing globals inside a function

**1. `global` keyword**

```php
$count = 10;

function increment() {
    global $count;
    $count++;
}

increment();
echo $count;  // 11
```

**2. `$GLOBALS` array**

```php
$count = 10;

function increment() {
    $GLOBALS['count']++;
}

increment();
echo $count;  // 11
```

**3. Pass as a parameter (best practice)**

```php
function increment($count) {
    return $count + 1;
}

$count = increment($count);
```

## Static variables

A local variable normally resets on every call. `static` keeps its value between calls while still staying local to the function.

```php
function counter() {
    static $n = 0;
    $n++;
    echo $n;
}

counter(); // 1
counter(); // 2
counter(); // 3
```

## Quick comparison

| | Local | Global |
|---|---|---|
| Declared | Inside a function | Outside functions |
| Accessible | Only inside that function | Everywhere outside functions; inside only via `global` or `$GLOBALS` |
| Lifetime | Ends when function ends | Lasts for the whole script |

> **Tip:** Prefer passing values as parameters and returning results. Relying on `global` makes code harder to test and debug.
