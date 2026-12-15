# Accessing a Parent Function's Variable in PHP

In PHP, a nested function does **not automatically inherit the local variables** of its parent function.

There are two useful ways to access `$a` inside another function.

## Solution 1: Pass `$a` as an Argument

You can pass the parent function's local variable to the nested function as an argument.

```php
function n(){
    $a = 1;
    echo $a;

    function m($a){
        echo $a;
    }

    m($a);
}

n();
```

**Output:**

```text
11
```

## Solution 2: Use a Closure with `use`

If you want a function to access a variable from its surrounding scope, you can use a closure with the `use` keyword.

```php
function n(){
    $a = 1;
    echo $a;

    $m = function() use ($a) {
        echo $a;
    };

    $m();
}

n();
```

**Output:**

```text
11
```

## Important Difference

| Method | Purpose |
|---|---|
| `global` | Accesses global variables |
| Function parameter | Passes values to a function |
| `use ($a)` | Captures a variable from the surrounding scope in a closure |

> **Remember:** A nested named function does not automatically access its parent's local variables. Use a parameter to pass the value, or use a closure with `use ($a)` to capture it.
