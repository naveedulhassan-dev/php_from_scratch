# HTML Form Handling in PHP

HTML form handling in PHP means collecting data from an HTML form and processing that data using PHP on the server.

For example, when a user enters their name, email, and password and clicks the **Submit** button, PHP receives and processes that information.

## 1. Creating an HTML Form

We use the HTML `<form>` tag to create a form.

**Example: `index.html`**

```html
<!DOCTYPE html>
<html>
<head>
    <title>PHP Form Handling</title>
</head>
<body>

    <form action="process.php" method="POST">

        <label>Name:</label>
        <input type="text" name="user_name">

        <br><br>

        <label>Email:</label>
        <input type="email" name="user_email">

        <br><br>

        <label>Password:</label>
        <input type="password" name="user_password">

        <br><br>

        <input type="submit" name="submit" value="Submit">

    </form>

</body>
</html>
```

## 2. Processing Form Data Using PHP

PHP provides two main superglobal variables to handle HTML form data:

- `$_GET`
- `$_POST`

**Example: `process.php`**

```php
<?php

$name = $_POST['user_name'];
$email = $_POST['user_email'];
$password = $_POST['user_password'];

echo "User Name: " . $name . "<br>";
echo "Email: " . $email . "<br>";
echo "Password: " . $password;

?>
```

When the user submits the form, PHP receives the values and displays them.

## 3. GET Method vs POST Method

| GET | POST |
|---|---|
| Sends data through URL parameters. | Sends data in the request body. |
| Data is visible in the URL. | Data is not displayed in the URL. |
| Has practical URL-length limitations. | Supports larger request bodies. |
| Useful for search forms. | Useful for registration and login forms. |
| Can be bookmarked with parameters. | Form submissions are not normally bookmarked with their data. |

**GET example:**

```html
<form action="process.php" method="GET">
    <input type="text" name="username">
    <input type="submit" value="Submit">
</form>
```

**PHP:**

```php
<?php
echo $_GET['username'];
?>
```

## 4. Using `isset()` to Check Form Submission

The `isset()` function checks whether a variable is declared and is not `null`.

It is useful to check whether a form has been submitted.

```php
<?php

if (isset($_POST['submit'])) {

    $name = $_POST['user_name'];

    echo "Welcome " . htmlspecialchars($name);

}

?>
```

This prevents PHP from trying to access form data before submission.

## 5. Complete Example (HTML + PHP in One File)

You can also write HTML and PHP in the same file.

**Example: `index.php`**

```php
<!DOCTYPE html>
<html>
<head>
    <title>Form Handling</title>
</head>
<body>

    <form method="POST">

        <input type="text" name="username"
               placeholder="Enter your name">

        <br><br>

        <input type="email" name="email"
               placeholder="Enter your email">

        <br><br>

        <input type="submit" name="submit" value="Submit">

    </form>

    <?php

    if (isset($_POST['submit'])) {

        $name = $_POST['username'];
        $email = $_POST['email'];

        echo "<h3>Form Data:</h3>";

        echo "Name: " . htmlspecialchars($name) . "<br>";
        echo "Email: " . htmlspecialchars($email);

    }

    ?>

</body>
</html>
```

## 6. Important Things to Remember

| Element / Function | Purpose |
|---|---|
| `<form>` | Creates an HTML form. |
| `action` | Specifies where form data is sent. |
| `method` | Specifies GET or POST. |
| `name` | Identifies the input field in PHP. |
| `submit` | Submits the form. |
| `$_GET` | Receives GET data. |
| `$_POST` | Receives POST data. |
| `isset()` | Checks whether a variable exists and is not `null`. |
| `empty()` | Checks whether a value is empty. |
| `htmlspecialchars()` | Helps prevent HTML injection when displaying user input. |

## How HTML Form Handling Works

1. **HTML Form:** The user enters information.
2. **Submit Button:** Sends the form data using GET or POST.
3. **PHP:** Receives the data using `$_GET` or `$_POST`.
4. **Output:** Displays or stores the processed data.

> **Important security note:** Never store or display passwords in plain text in a real application. Use `password_hash()` to store passwords and `password_verify()` to verify them. Also validate user input on the server.

## Practice Task

Create a PHP registration form with the following fields:

1. Full Name
2. Email
3. Password
4. Gender (Male/Female)
5. Submit button

After submitting, display all the entered information **except the password**.

Use the `POST` method and `isset()`.
