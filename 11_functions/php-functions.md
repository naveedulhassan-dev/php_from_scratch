# Functions in PHP

## What are Functions?

A function is a named, reusable block of code that performs a specific task. You write it once and call it as many times as you need, instead of repeating the same code everywhere.

PHP has thousands of built-in functions (like `strlen()`, `count()`, `date()`), and you can also create your own, called **user-defined functions**.

## Uses of Functions

- **Reusability**: write once, call many times.
- **Readability**: large programs break into small, named pieces.
- **Maintainability**: fix a bug in one place and it's fixed everywhere.
- **Modularity**: different parts of the code can be developed and tested separately.
- **Abstraction**: the caller only needs to know what a function does, not how.

## Basic Syntax

```php
function functionName($param1, $param2) {
    // code to execute
    return $result; // optional
}

// calling the function
functionName($a, $b);
```

**Rules for function names:** they must start with a letter or underscore, can contain letters, numbers and underscores, and are not case-sensitive (but keep consistent casing anyway).

```php
function greet($name) {
    return "Hello, $name!";
}

echo greet("Naveed"); // Hello, Naveed!
```

## Types of Functions

### 1. Built-in (Predefined) Functions
Already provided by PHP.

```php
echo strlen("Hello");        // 5
echo strtoupper("php");      // PHP
echo date("Y-m-d");          // current date
print_r(array_merge([1,2], [3,4]));
```

### 2. User-defined Functions
Created by you.

```php
function add($a, $b) {
    return $a + $b;
}
echo add(5, 3); // 8
```

### 3. Functions with Parameters / Arguments

**Default parameter values:**
```php
function welcome($name = "Guest") {
    echo "Welcome, $name";
}
welcome();        // Welcome, Guest
welcome("Ali");   // Welcome, Ali
```

**Pass by value vs. pass by reference:**
```php
function addOne($num) { $num++; }        // by value: original unchanged
function addOneRef(&$num) { $num++; }    // by reference: original changed

$x = 5;
addOne($x);      echo $x; // 5
addOneRef($x);   echo $x; // 6
```

**Type declarations (PHP 7+):**
```php
function multiply(int $a, int $b): int {
    return $a * $b;
}
```

**Variable-length arguments (variadic):**
```php
function sum(...$numbers) {
    return array_sum($numbers);
}
echo sum(1, 2, 3, 4); // 10
```

**Named arguments (PHP 8+):**
```php
function createUser($name, $age, $city) { /* ... */ }
createUser(age: 22, name: "Naveed", city: "Okara");
```

### 4. Functions with Return Values
```php
function square($n) {
    return $n * $n;
}
$result = square(4); // 16
```
A function with no `return` returns `null`.

### 5. Anonymous Functions (Closures)
Functions without a name, often stored in a variable or passed as a callback.

```php
$greet = function($name) {
    return "Hi, $name";
};
echo $greet("Sara");

// using outer variables with `use`
$prefix = "Mr. ";
$full = function($name) use ($prefix) {
    return $prefix . $name;
};
```

### 6. Arrow Functions (PHP 7.4+)
Short syntax for single-expression closures; they automatically capture outer variables.

```php
$factor = 3;
$triple = fn($n) => $n * $factor;
echo $triple(5); // 15
```

### 7. Recursive Functions
A function that calls itself.

```php
function factorial($n) {
    if ($n <= 1) return 1;
    return $n * factorial($n - 1);
}
echo factorial(5); // 120
```

### 8. Variable Functions
The function name is stored in a variable.

```php
function sayHi() { echo "Hi!"; }
$fn = "sayHi";
$fn(); // Hi!
```

### 9. Callback Functions
Functions passed as arguments to other functions.

```php
$nums = [1, 2, 3, 4];
$doubled = array_map(fn($n) => $n * 2, $nums);
print_r($doubled); // [2, 4, 6, 8]
```

## Variable Scope in Functions

```php
$x = 10; // global

function test() {
    // echo $x;        // Error: not accessible
    global $x;         // access global variable
    echo $x;
}

function counter() {
    static $count = 0; // keeps value between calls
    $count++;
    echo $count;
}
counter(); counter(); counter(); // 123
```

## Interview Questions

**1. What is a function in PHP?**
A reusable block of code that performs a specific task and can be called multiple times.

**2. What is the difference between built-in and user-defined functions?**
Built-in functions come with PHP (`strlen`, `count`); user-defined functions are written by the developer with the `function` keyword.

**3. What is the difference between parameters and arguments?**
Parameters are the variables listed in the function definition; arguments are the actual values passed when calling it.

**4. Difference between pass by value and pass by reference?**
By value passes a copy, so the original is unchanged. By reference (`&$var`) passes the variable itself, so changes affect the original.

**5. What is the difference between `return` and `echo`?**
`echo` outputs a value to the screen. `return` sends a value back to the caller and ends the function, so the value can be stored or reused.

**6. What are default arguments?**
Parameters with a preset value used when no argument is passed: `function f($x = 10)`.

**7. What is a variadic function?**
A function that accepts any number of arguments using `...$args`.

**8. What is the difference between `include` and a function?**
`include` loads and runs another file; a function is a block of code inside a file that runs only when called.

**9. What is a closure / anonymous function?**
A function with no name, which can capture outer variables using `use`.

**10. What is the difference between an anonymous function and an arrow function?**
Arrow functions (`fn`) are shorter, limited to a single expression, and capture outer variables automatically by value. Anonymous functions need `use` to access outer variables and can have multiple statements.

**11. What is recursion?**
When a function calls itself, needing a base case to stop. Example: factorial, Fibonacci.

**12. What is the `static` keyword inside a function?**
It keeps a variable's value between function calls instead of resetting it.

**13. What is the difference between `global` keyword and `$GLOBALS`?**
`global $x` imports a global variable into the function's scope. `$GLOBALS['x']` is a superglobal array that accesses it directly from anywhere.

**14. What are type declarations and return types?**
Ways to enforce data types: `function f(int $a): string`. With `declare(strict_types=1);` PHP won't silently convert types.

**15. Can PHP functions return multiple values?**
Not directly, but you can return an array or object:
```php
function getUser() {
    return ["name" => "Ali", "age" => 22];
}
```

**16. Are PHP function names case-sensitive?**
No, function names are case-insensitive, but variable names are case-sensitive.

**17. What is a callback function?**
A function passed as an argument to another function, such as in `array_map()` or `usort()`.

**18. What does `function_exists()` do?**
Checks whether a function is defined before calling it.
