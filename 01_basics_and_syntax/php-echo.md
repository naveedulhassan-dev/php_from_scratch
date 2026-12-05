# PHP `echo`

`echo` in PHP is a language construct (not a function) used to output one or more strings to the browser.

## Basic Usage

```php
echo "Hello, World!";
echo "Hello", " ", "World";   // multiple arguments (comma-separated)
```

## Key Points

- **No parentheses needed**: `echo "Hi";` works, though `echo("Hi");` is also valid.
- **No return value**: it returns nothing, so you can't use it in expressions.
- **Slightly faster than `print`**, which returns `1` and takes only one argument.
- **Outputs HTML too**: `echo "<h1>Title</h1>";`
- **Variables in double quotes are parsed**:

  ```php
  $name = "Naveed";
  echo "Hello $name";    // Hello Naveed
  echo 'Hello $name';    // Hello $name (single quotes don't parse variables)
  ```

- **Concatenation** uses a dot: `echo "Hello " . $name;`
- **Short tag**: `<?= $name ?>` is shorthand for `<?php echo $name; ?>`, handy in templates.

## echo vs print

| | echo | print |
|---|---|---|
| Arguments | Multiple | One |
| Return value | None | 1 |
| Speed | Slightly faster | Slightly slower |

## Tip

To display arrays or debug variables, use `print_r()` or `var_dump()` instead, since `echo $array` only prints "Array".
