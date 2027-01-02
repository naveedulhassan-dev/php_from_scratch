# HTML Form Handling in PHP

HTML form handling in PHP means collecting data from an HTML form and processing that data using PHP.

PHP provides two main methods to handle form data:

1. **GET** method
2. **POST** method

---

## 1. HTML Form (`index.html`)

First, create an HTML form that takes user input.

```html
<!DOCTYPE html>
<html>
<head>
    <title>PHP Form Handling</title>
</head>
<body>

    <h2>Registration Form</h2>

    <form action="process.php" method="POST">

        <label>Enter Your Name:</label>
        <input type="text" name="username" required>
        <br><br>

        <label>Enter Your Email:</label>
        <input type="email" name="email" required>
        <br><br>

        <label>Enter Your Password:</label>
        <input type="password" name="password" required>
        <br><br>

        <input type="submit" value="Submit">

    </form>

</body>
</html>
```

## 2. PHP File (`process.php`)

Create another PHP file to receive and process the form data.

```php
<?php

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = $_POST['username'];
    $email = $_POST['email'];
    $password = $_POST['password'];

    echo "Registration Successful!";
    echo "<br><br>";

    echo "Name: " . htmlspecialchars($name);
    echo "<br>";

    echo "Email: " . htmlspecialchars($email);
    echo "<br>";

    echo "Password: " . htmlspecialchars($password);

}

?>
```

## 3. Output

A demonstration of the form's appearance:

```text
Registration Form

Enter Your Name:     [______________]

Enter Your Email:    [______________]

Enter Your Password: [______________]

[ Submit ]
```

## 4. Important PHP Form Handling Concepts

| PHP code             | Purpose                                          |
|----------------------|--------------------------------------------------|
| `$_GET`              | Collects data using GET                          |
| `$_POST`             | Collects data using POST                         |
| `$_REQUEST`          | Collects GET, POST and COOKIE data               |
| `$_SERVER`           | Provides server information                      |
| `isset()`            | Checks whether a variable is set (and not null)  |
| `empty()`            | Checks whether a variable is empty               |
| `htmlspecialchars()` | Converts special HTML characters to safe entities |

## 5. Difference Between GET and POST

| GET                        | POST                                  |
|----------------------------|---------------------------------------|
| Data is sent through URL   | Data is sent in request body          |
| Data is visible in URL     | Data is not displayed in URL          |
| Suitable for searching     | Suitable for submitting forms         |
| Limited URL length         | Supports larger data                  |
| Not suitable for passwords | Better for password submission (with HTTPS) |

## 6. Understanding the Form

- `action="process.php"` specifies the PHP file that receives the form data.
- `method="POST"` specifies how the data is submitted.
- `name="username"` identifies the input field in PHP.
- `$_POST['username']` retrieves the submitted username.
- `$_SERVER["REQUEST_METHOD"]` checks which HTTP method was used.

> **Important:** Never display passwords like this in a real application. Passwords should be hashed using PHP's `password_hash()` function before storing them.

## Practice

Try creating a student registration form with **Name, Age, Email, Gender** and **Course** fields, then display the submitted data using PHP.
