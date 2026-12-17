# `$_REQUEST` in PHP

## 1. What is `$_REQUEST`?

**Definition:** `$_REQUEST` is a PHP superglobal associative array used to collect data submitted through GET, POST, and COOKIE requests (depending on PHP configuration).

It allows PHP to access submitted form data without specifically using `$_GET` or `$_POST`.

---

## 2. Example of `$_REQUEST`

**HTML file (`index.html`):**

```html
<form action="request.php" method="GET">
    <input type="text" name="username" placeholder="Enter Username">
    <input type="submit" value="Submit">
</form>
```

**PHP file (`request.php`):**

```php
<?php

$username = $_REQUEST['username'] ?? '';

echo "Username is: " . $username;

?>
```

**Output:**

If the user enters `Bruce`:

```text
Username is: Bruce
```

---

## 3. Using `$_REQUEST` with POST

**HTML file:**

```html
<form action="request.php" method="POST">
    <input type="text" name="username" placeholder="Enter Username">
    <input type="submit" value="Submit">
</form>
```

**PHP file:**

```php
<?php

$username = $_REQUEST['username'] ?? '';

echo "Username is: " . $username;

?>
```

The same PHP code can receive the username from a POST request.

---

## 4. Difference Between `$_GET`, `$_POST`, and `$_REQUEST`

| `$_GET` | `$_POST` | `$_REQUEST` |
|---|---|---|
| Collects GET data. | Collects POST data. | Can collect GET, POST and COOKIE data. |
| Data comes through URL. | Data comes through request body. | Depends on request source. |
| Accesses `$_GET`. | Accesses `$_POST`. | Accesses `$_REQUEST`. |

---

## 5. Important Points

- `$_REQUEST` is a PHP superglobal variable.
- It is an associative array.
- It can access GET, POST, and COOKIE data, depending on PHP configuration.
- It can be used anywhere in a PHP script.
- If the same key exists in multiple sources, the result depends on the `request_order` and `variables_order` configuration.
- For better security and clarity, prefer `$_GET` or `$_POST` when you know the expected request method.

---

## 6. Interview Questions

**Q1. What is `$_REQUEST` in PHP?**

It is a superglobal associative array used to collect data from GET, POST, and COOKIE sources, depending on configuration.

**Q2. Is `$_REQUEST` a superglobal variable?**

Yes.

**Q3. Can `$_REQUEST` access both GET and POST data?**

Yes.

**Q4. What is the difference between `$_POST` and `$_REQUEST`?**

`$_POST` specifically accesses POST data, whereas `$_REQUEST` can access data from multiple configured sources.

**Q5. Is `$_REQUEST` an associative array?**

Yes.

---

## 7. Quick Revision

### GET

```php
$_GET['username'];
```

Accesses GET request data.

### POST

```php
$_POST['username'];
```

Accesses POST request data.

### REQUEST

```php
$_REQUEST['username'];
```

Accesses configured GET, POST and COOKIE data.

**Remember:** `$_REQUEST` combines multiple request sources, while `$_GET` and `$_POST` access specific request methods.
