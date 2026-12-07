# Variables in PHP topics:
• What are Variables?
• Use of Variables?
• Examples of Variables.
• Why Php variables are smarter than some other languages.

## What are Variables?

- A variable is a **named container** that stores data (text, numbers, arrays, etc.).
- Starts with a `$` sign, followed by the name: `$name`
- Value can change while the script runs.

### Naming Rules

- Must start with a letter or underscore (`_`), not a number
- Can contain letters, numbers, and underscores
- **Case sensitive**: `$age` ≠ `$Age`
- No spaces or special characters

## Use of Variables

- Store data to use later
- Reuse values without retyping them
- Hold user input from forms
- Perform calculations
- Make code dynamic and easy to update (change in one place)
- Store results from databases or functions

## Examples of Variables

```php
$name = "Naveed";        // String
$age = 22;               // Integer
$price = 99.99;          // Float
$isStudent = true;       // Boolean
$skills = ["HTML", "CSS", "PHP"];   // Array
$nothing = null;         // Null
```

### Using Them

```php
echo "My name is $name";
echo $age + 5;           // 27
```

## Why PHP Variables Are Smarter Than Some Other Languages

- **No type declaration needed**: no `int`, `string`, etc. (unlike C, Java)

  ```php
  $x = 10;       // PHP knows it's an integer
  ```

- **Dynamic typing**: the same variable can change type

  ```php
  $x = 10;
  $x = "Ten";    // Works fine
  ```

- **Automatic type conversion** (type juggling)

  ```php
  echo "5" + 3;  // 8
  ```

- **Easy to learn**: less code, less setup
- **Variables are parsed inside double quotes**: `"Hello $name"`
- **Variable variables** are possible: `$$name`
- **Flexible with arrays**: one array can hold mixed data types

> **Note:** This flexibility is convenient but can cause bugs, so you can use `declare(strict_types=1);` and type hints when you want stricter code.
