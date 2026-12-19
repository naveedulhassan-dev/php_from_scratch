# Cookies in PHP

## 1. What are Cookies?

Cookies are small pieces of data stored in the user's web browser by a website. They are used to remember information about users between different page visits.

**Examples:**

- Remember username
- Store user preferences
- Remember language selection
- Maintain user login information (when implemented securely)
- Track user activity

---

## 2. Cookie Syntax in PHP

PHP provides the `setcookie()` function to create cookies.

```php
setcookie(name, value, expire, path, domain, secure, httponly);
```

**Example:**

```php
<?php
setcookie("username", "Naveed", time() + 3600, "/");
?>
```

This creates a cookie named `username` with the value `Naveed`, which expires after one hour.

---

## 3. Parameters of `setcookie()`

| Parameter  | Description                                          |
|------------|------------------------------------------------------|
| `name`     | Name of the cookie.                                  |
| `value`    | Value stored in the cookie.                          |
| `expire`   | Expiration time (Unix timestamp).                    |
| `path`     | Path where the cookie is available.                  |
| `domain`   | Domain where the cookie is available.                |
| `secure`   | Sends cookie only over HTTPS when `true`.            |
| `httponly` | Prevents JavaScript from accessing the cookie when `true`. |

> **Note:** Only `name` is required. Other parameters are optional.

---

## 4. How to Read Cookies in PHP

PHP uses the `$_COOKIE` superglobal array to access cookies.

**Syntax:**

```php
$_COOKIE["cookie_name"];
```

**Example:**

```php
<?php
setcookie("username", "Naveed", time() + 3600, "/");

echo $_COOKIE["username"];
?>
```

> **Important:** A cookie set using `setcookie()` generally becomes available through `$_COOKIE` on the **next HTTP request**, not immediately in the same request. To read it, refresh the page after creating it.

---

## 5. How to Delete Cookies in PHP

To delete a cookie, set its expiration time to a past timestamp.

**Example:**

```php
<?php
setcookie("username", "", time() - 3600, "/");
?>
```

This tells the browser to delete the cookie.

> **Important:** Use the same `path` and `domain` that were used when creating the cookie.

---

## 6. Complete Example

**index.php**

```php
<?php

// Create Cookie
setcookie("username", "Naveed", time() + 3600, "/");

// Read Cookie
if (isset($_COOKIE["username"])) {
    echo "Welcome " . $_COOKIE["username"];
} else {
    echo "Cookie is not set";
}

// Delete Cookie
// setcookie("username", "", time() - 3600, "/");

?>
```

---

## 7. Important Points

1. Cookies are stored in the user's browser.
2. Cookies have an expiration time.
3. PHP uses `setcookie()` to create cookies.
4. PHP uses `$_COOKIE` to read cookies.
5. Cookies must be set **before** sending HTML output because they use HTTP headers.
6. Cookies can be modified or deleted by the user.
7. Never store passwords or sensitive information directly in cookies.

---

## 8. Cookies vs Sessions

| Cookies                          | Sessions                                           |
|----------------------------------|----------------------------------------------------|
| Stored in the browser.           | Data is stored on the server.                      |
| Can have an expiration time.     | Usually managed until expiration or session destruction. |
| Accessed using `$_COOKIE`.       | Accessed using `$_SESSION`.                        |
| Can be modified by users.        | Session data is not directly accessible to users.  |
| Can store small amounts of data. | Can store more application data.                   |

---

## 9. Interview Questions

**Q1. What is a cookie in PHP?**
A cookie is a small piece of data stored in the user's browser.

**Q2. Which function is used to create cookies?**
`setcookie()`

**Q3. Which superglobal is used to access cookies?**
`$_COOKIE`

**Q4. How can you delete a cookie?**
By setting its expiration time to a past timestamp.

**Q5. Can cookies store multiple values?**
Yes, multiple cookies can be created with different names.

**Q6. Can PHP read a cookie immediately after creating it?**
No. Normally, it becomes available on the next HTTP request.

**Q7. What is the default cookie expiration time?**
If expiration is omitted or set to `0`, the cookie is generally a session cookie and expires when the browser session ends.

---

## Remember These Three Things

- **Create:** `setcookie()`
- **Read:** `$_COOKIE`
- **Delete:** `setcookie("name", "", time() - 3600, "/")`
