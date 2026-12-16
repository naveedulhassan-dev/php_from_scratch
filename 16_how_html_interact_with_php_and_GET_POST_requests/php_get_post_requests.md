# GET and POST Requests in PHP

## 1. What are GET and POST Requests?

GET and POST are HTTP request methods used to send data from an HTML form to a PHP script.

PHP uses these methods to receive and process data submitted by users.

There are two main methods:

1. GET Request
2. POST Request

---

## 2. GET Request in PHP

**Definition:** The GET method is used to send data through the URL (query string).

- Data is visible in the URL.
- Data can be bookmarked.
- Suitable for searching and filtering.
- Not suitable for sensitive information like passwords.
- Has practical URL length limitations.

**Example:**

HTML file (`index.html`):

```html
<form action="get.php" method="GET">
    <input type="text" name="username">
    <input type="submit" value="Submit">
</form>
```

PHP file (`get.php`):

```php
<?php

$username = $_GET['username'];

echo "Username is: " . $username;

?>
```

**Output:**

If the user enters `Bruce`, the URL will look like:

```text
localhost/get.php?username=Bruce
```

Output:

```text
Username is: Bruce
```

### How does GET work?

1. User enters data in the form.
2. User clicks Submit.
3. Browser sends data through the URL.
4. PHP receives the data using `$_GET`.
5. PHP processes and displays the data.

---

## 3. POST Request in PHP

**Definition:** The POST method is used to send data through the HTTP request body instead of the URL.

- Data is not displayed in the URL.
- Suitable for submitting larger amounts of data.
- Commonly used for login and registration forms.
- Data can be sent without URL query parameters.
- More appropriate for sensitive form submissions, but HTTPS is still required for security.

**Example:**

HTML file (`index.html`):

```html
<form action="post.php" method="POST">
    <input type="text" name="username">
    <input type="password" name="password">
    <input type="submit" value="Submit">
</form>
```

PHP file (`post.php`):

```php
<?php

$username = $_POST['username'];
$password = $_POST['password'];

echo "Username is: " . $username;
echo "<br>";
echo "Password is: " . $password;

?>
```

**Output:**

```text
Username is: Bruce
Password is: 12345
```

### How does POST work?

1. User enters data in the form.
2. User clicks Submit.
3. Browser sends data in the HTTP request body.
4. PHP receives data using `$_POST`.
5. PHP processes and displays the data.

---

## 4. Difference Between GET and POST

| GET | POST |
|---|---|
| Sends data through URL. | Sends data through request body. |
| Data is visible in URL. | Data is not visible in URL. |
| Uses `$_GET`. | Uses `$_POST`. |
| Can be bookmarked with parameters. | Cannot normally be bookmarked with submitted form data. |
| Suitable for searching. | Suitable for submitting forms. |
| Has URL length limitations. | Supports larger request bodies. |
| Not suitable for passwords. | More suitable for passwords (with HTTPS). |

---

## 5. PHP Superglobal Variables

PHP provides two superglobal arrays to access form data.

| Superglobal | Purpose |
|---|---|
| `$_GET` | Accesses data sent through GET requests. |
| `$_POST` | Accesses data sent through POST requests. |

Both are associative arrays.

**Example:**

```php
$_GET['username'];

$_POST['username'];
```

---

## 6. Important: Avoid Undefined Array Key Warning

If someone opens your PHP file directly without submitting the form, PHP may show:

```text
Warning: Undefined array key "username"
```

To avoid this, use the null coalescing operator (`??`).

For GET:

```php
<?php

$username = $_GET['username'] ?? '';

echo $username;

?>
```

For POST:

```php
<?php

$username = $_POST['username'] ?? '';

echo $username;

?>
```

---

## 7. Interview Questions

**Q1. What is the difference between GET and POST?**

GET sends data through the URL, while POST sends data through the HTTP request body.

**Q2. Which superglobal is used for GET requests?**

`$_GET`

**Q3. Which superglobal is used for POST requests?**

`$_POST`

**Q4. Which method is better for login forms?**

POST, preferably over HTTPS.

**Q5. Can GET requests be bookmarked?**

Yes, because their parameters are included in the URL.

**Q6. Is POST data encrypted automatically?**

No. HTTPS encrypts the communication between the browser and server.

**Q7. Can we use GET and POST in the same PHP file?**

Yes.

```php
<?php

$name = $_GET['name'] ?? $_POST['name'] ?? '';

echo $name;

?>
```

---

## 8. Quick Revision

### GET

- HTML: `method="GET"`
- PHP: `$_GET['name']`
- Data location: URL

### POST

- HTML: `method="POST"`
- PHP: `$_POST['name']`
- Data location: HTTP request body

**Remember:** Both GET and POST are HTTP methods, and `$_GET` and `$_POST` are PHP superglobal arrays.
