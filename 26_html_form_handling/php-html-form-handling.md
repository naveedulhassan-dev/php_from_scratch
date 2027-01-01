# HTML Form Handling in PHP

HTML form handling in PHP means collecting data from an HTML form and processing that data using PHP on the server side.

For example, when a user enters their name, email, and password and clicks the **Submit** button, PHP receives and processes that information.

## 1. Why Do We Use HTML Form Handling?

HTML form handling is used for:

1. **User Registration:** Collect name, email, password, etc.
2. **Login Systems:** Verify username and password.
3. **Contact Forms:** Receive messages from website visitors.
4. **File Uploading:** Upload images, documents, and other files.
5. **Search Forms:** Search for products or information.
6. **Data Storage:** Save form data into a database.
7. **Feedback Forms:** Collect user reviews and suggestions.

## 2. How Does HTML Form Handling Work?

```text
HTML Form
    ↓
User enters information
    ↓
Submit Button
    ↓
Form sends data to PHP
    ↓
PHP Processing
    ↓
PHP receives and processes data
    ↓
Output
    ↓
Displays the result to the user
```

## 3. Important Attributes of HTML Forms

| Attribute | Purpose |
|-----------|---------|
| `action`  | Specifies the PHP file that processes the form. |
| `method`  | Specifies how data is sent (GET or POST). |
| `name`    | Identifies form fields in PHP. |
| `type`    | Specifies the input type. |
| `value`   | Specifies the input's value. |

## 4. GET Method

The GET method sends form data through the URL.

**HTML file (`index.html`)**

```html
<form action="process.php" method="GET">

    <input type="text" name="username"
           placeholder="Enter your name">

    <input type="submit" value="Submit">

</form>
```

**PHP file (`process.php`)**

```php
<?php

$username = $_GET['username'];

echo "Welcome " . $username;

?>
```

**Output:** If the user enters `Bruce`, the output will be:

```text
Welcome Bruce
```

The URL will look something like:

```text
process.php?username=Bruce
```

## 5. POST Method

The POST method sends data inside the HTTP request body instead of displaying it in the URL.

**HTML file (`index.html`)**

```html
<form action="process.php" method="POST">

    <input type="text" name="username"
           placeholder="Enter your name">

    <input type="email" name="email"
           placeholder="Enter your email">

    <input type="submit" value="Submit">

</form>
```

**PHP file (`process.php`)**

```php
<?php

$username = $_POST['username'];
$email = $_POST['email'];

echo "Username: " . $username;
echo "<br>";
echo "Email: " . $email;

?>
```

## 6. Difference Between GET and POST

| GET | POST |
|-----|------|
| Data is sent through URL parameters. | Data is sent in the request body. |
| Data is visible in the URL. | Data is not displayed in the URL. |
| Suitable for search forms. | Suitable for registration and login forms. |
| Can be bookmarked with parameters. | Request data is not bookmarked in the same way. |
| Limited by URL length. | Supports larger request bodies. |

> **Important:** POST does not automatically encrypt data. Use HTTPS to protect sensitive information.

## 7. Using `isset()` to Handle Form Data

If a user opens the PHP file directly without submitting the form, accessing `$_POST` or `$_GET` keys directly can generate warnings.

We can use `isset()` to check whether the data exists.

```php
<?php

if (isset($_POST['submit'])) {

    $username = $_POST['username'];

    echo "Welcome " . $username;

}

?>
```

**HTML:**

```html
<form action="" method="POST">

    <input type="text" name="username">

    <input type="submit" name="submit" value="Submit">

</form>
```

## 8. Important PHP Superglobal Variables

| Superglobal | Use |
|-------------|-----|
| `$_GET`     | Collects GET form data. |
| `$_POST`    | Collects POST form data. |
| `$_REQUEST` | Can collect GET, POST, and COOKIE data. |
| `$_FILES`   | Handles uploaded files. |
| `$_SERVER`  | Provides server and request information. |

## 9. Practical Example: Complete Registration Form

```php
<!DOCTYPE html>
<html>
<head>
    <title>Registration Form</title>
</head>
<body>

<form method="POST" action="">

    <input type="text" name="username"
           placeholder="Enter Name" required>

    <br><br>

    <input type="email" name="email"
           placeholder="Enter Email" required>

    <br><br>

    <input type="password" name="password"
           placeholder="Enter Password" required>

    <br><br>

    <button type="submit" name="register">
        Register
    </button>

</form>

<?php

if (isset($_POST['register'])) {

    $username = htmlspecialchars($_POST['username']);
    $email = htmlspecialchars($_POST['email']);

    echo "Registration Successful!";
    echo "<br>";
    echo "Name: " . $username;
    echo "<br>";
    echo "Email: " . $email;

}

?>

</body>
</html>
```

> **Note:** This example only displays submitted information. A real registration system should validate input on the server, hash passwords using `password_hash()`, and store data securely.

## 10. Practice Tasks

Try creating these forms yourself:

1. Create a form that takes two numbers and displays their sum.
2. Create a login form that accepts username and password.
3. Create a student registration form with name, email, age, and gender.
4. Create a form that accepts a number and displays its multiplication table.

> **Suggestion:** Start with task 1. It will help you understand how HTML forms communicate with PHP and how to use `$_POST` to process user input.
