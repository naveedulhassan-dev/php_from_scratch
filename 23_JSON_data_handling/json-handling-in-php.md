# JSON and Handling JSON Data in PHP

## 1. What is JSON?

**JSON (JavaScript Object Notation)** is a lightweight data format used to store and exchange data between applications.

It is commonly used when:

- Sending data between frontend and backend.
- Working with APIs.
- Storing structured data.
- Exchanging data between JavaScript and PHP.

Example of JSON data:

```json
{
    "name": "Bruce",
    "age": 30,
    "email": "bruce@example.com",
    "skills": ["PHP", "JavaScript", "HTML"]
}
```

JSON looks similar to a JavaScript object, but it is a **string-based data format**.

## 2. JSON vs PHP Array

PHP uses arrays to store multiple values, whereas JSON uses a specific text format.

**PHP associative array:**

```php
$user = [
    "name" => "Bruce",
    "age" => 30,
    "email" => "bruce@example.com"
];
```

**JSON format:**

```json
{
    "name": "Bruce",
    "age": 30,
    "email": "bruce@example.com"
}
```

## 3. PHP JSON Functions

PHP provides two important functions for handling JSON data:

| Function | Purpose |
|---|---|
| `json_encode()` | Converts PHP data into JSON |
| `json_decode()` | Converts JSON into PHP data |

### A. `json_encode()`

Converts a PHP array or object into a JSON string.

```php
<?php

$user = [
    "name" => "Bruce",
    "age" => 30,
    "email" => "bruce@example.com"
];

$json = json_encode($user);

echo $json;

?>
```

Output:

```json
{"name":"Bruce","age":30,"email":"bruce@example.com"}
```

You can also format JSON with `JSON_PRETTY_PRINT`:

```php
echo json_encode($user, JSON_PRETTY_PRINT);
```

Output:

```json
{
    "name": "Bruce",
    "age": 30,
    "email": "bruce@example.com"
}
```

### B. `json_decode()`

Converts a JSON string into a PHP object or associative array.

```php
<?php

$json = '{"name":"Bruce","age":30,"email":"bruce@example.com"}';

$user = json_decode($json);

echo $user->name;
echo "<br>";
echo $user->age;
echo "<br>";
echo $user->email;

?>
```

Output:

```text
Bruce
30
bruce@example.com
```

Notice:

- `json_decode($json)` returns a PHP **object** by default.
- We access object properties using `->`.

**Convert JSON into an associative array:**

```php
$user = json_decode($json, true);

echo $user["name"];
echo "<br>";
echo $user["age"];
```

Here, `true` tells PHP to return an associative array instead of an object.

## 4. Read JSON Data from a File

Suppose you have a file named `users.json`:

```json
{
    "name": "Tony",
    "age": 35,
    "email": "tony@example.com"
}
```

PHP code:

```php
<?php

$json = file_get_contents("users.json");

$user = json_decode($json, true);

echo $user["name"];
echo "<br>";
echo $user["age"];
echo "<br>";
echo $user["email"];

?>
```

Output:

```text
Tony
35
tony@example.com
```

Explanation:

1. `file_get_contents()` reads the JSON file.
2. `json_decode()` converts JSON into a PHP associative array.
3. We access values using array keys.

## 5. Write JSON Data into a File

You can also create a JSON file using PHP.

```php
<?php

$user = [
    "name" => "Bruce",
    "age" => 30,
    "email" => "bruce@example.com"
];

$json = json_encode($user, JSON_PRETTY_PRINT);

file_put_contents("users.json", $json);

echo "JSON file created successfully";

?>
```

Explanation:

- `json_encode()` converts the PHP array into JSON.
- `file_put_contents()` writes JSON data into a file.
- If the file does not exist, PHP creates it (provided the directory is writable).

## 6. Add Multiple Users to JSON

```php
<?php

$users = [
    [
        "name" => "Bruce",
        "age" => 30
    ],
    [
        "name" => "Tony",
        "age" => 35
    ],
    [
        "name" => "Bucky",
        "age" => 32
    ]
];

$json = json_encode($users, JSON_PRETTY_PRINT);

file_put_contents("users.json", $json);

?>
```

`users.json` output:

```json
[
    {
        "name": "Bruce",
        "age": 30
    },
    {
        "name": "Tony",
        "age": 35
    },
    {
        "name": "Bucky",
        "age": 32
    }
]
```

**Read and display multiple users:**

```php
<?php

$json = file_get_contents("users.json");

$users = json_decode($json, true);

foreach ($users as $user) {
    echo "Name: " . $user["name"];
    echo "<br>";

    echo "Age: " . $user["age"];
    echo "<br><br>";
}

?>
```

## 7. Handling JSON Errors

Sometimes JSON data may be invalid. PHP provides `json_last_error_msg()` to get an error message.

```php
<?php

$json = '{"name":"Bruce", "age":}';

$user = json_decode($json);

if (json_last_error() === JSON_ERROR_NONE) {
    print_r($user);
} else {
    echo "JSON Error: " . json_last_error_msg();
}

?>
```

Output:

```text
JSON Error: Syntax error
```

## 8. Important PHP JSON Functions Summary

| Function | Description |
|---|---|
| `json_encode()` | PHP array/object to JSON |
| `json_decode()` | JSON to PHP object/array |
| `json_last_error()` | Returns the last JSON error code |
| `json_last_error_msg()` | Returns the last JSON error message |
| `file_get_contents()` | Reads data from a file |
| `file_put_contents()` | Writes data into a file |

## 9. Practice Tasks

Try these exercises yourself:

1. Create an associative array containing your name, age, email and skills.
2. Convert that array into JSON using `json_encode()`.
3. Save the JSON data into `student.json`.
4. Read `student.json` using `file_get_contents()`.
5. Convert JSON into an associative array using `json_decode()`.
6. Display all student information using `foreach`.
7. Create a JSON file containing five students and display their names.

## Important Concept to Remember

**PHP to JSON** with `json_encode()`:

```text
PHP Array → JSON String
```

**JSON to PHP** with `json_decode()`:

```text
JSON String → PHP Object / Array
```

## Recommendation

After understanding these functions, practice creating a small **PHP CRUD application** that stores, reads, updates and deletes student records using a JSON file instead of a database. This will help you understand both PHP file handling and JSON together.
