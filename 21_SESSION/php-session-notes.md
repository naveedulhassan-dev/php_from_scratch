# `$_SESSION` in PHP

## 1. What is `$_SESSION`?

`$_SESSION` is a PHP superglobal associative array used to store user information across multiple pages of a website.

- It stores data on the server.
- It keeps data available across multiple pages.
- Data remains available until the session is destroyed or expires.
- Each user gets a unique session ID.

**Example:** When you log in to a website, PHP sessions can remember that you are logged in while you navigate between pages.

---

## 2. Session Syntax

Before using `$_SESSION`, you must start a session using `session_start()`.

```php
<?php

session_start();

$_SESSION['username'] = "Naveed";
$_SESSION['email'] = "naveed@gmail.com";

?>
```

> **Important:** `session_start()` must be called before any HTML output or other content is sent to the browser.

---

## 3. How to Access Session Variables

You can access session variables on another PHP page.

**Page 1: `index.php`**

```php
<?php

session_start();

$_SESSION['username'] = "Naveed";

?>
```

**Page 2: `profile.php`**

```php
<?php

session_start();

echo $_SESSION['username'];

?>
```

**Output:**

```
Naveed
```

Both pages share the same session because the browser sends the same session ID.

---

## 4. How to Check Session Variables

Use `isset()` to check whether a session variable exists.

```php
<?php

session_start();

if (isset($_SESSION['username'])) {
    echo "Welcome " . $_SESSION['username'];
} else {
    echo "Session does not exist";
}

?>
```

---

## 5. How to Remove Session Variables

Use `unset()` to remove a specific session variable.

```php
<?php

session_start();

unset($_SESSION['username']);

?>
```

This removes only the `username` variable, not the entire session.

---

## 6. How to Destroy a Session

Use `session_destroy()` to destroy the current session.

```php
<?php

session_start();

session_destroy();

?>
```

> **Important:** `session_destroy()` destroys session data on the server, but does **not** automatically clear the `$_SESSION` array in the current PHP script or remove the session cookie.

**For a complete logout:**

```php
<?php

session_start();

$_SESSION = [];

session_destroy();

?>
```

---

## 7. Difference Between `$_SESSION` and `$_COOKIE`

| `$_SESSION` | `$_COOKIE` |
|---|---|
| Stores data on the server | Stores data in the browser |
| More suitable for sensitive server-side state | Should not store sensitive information |
| Uses a session ID to identify users | Sent with HTTP requests |
| Usually expires when the session expires | Can have a specified expiration time |

---

## 8. Practical Example: Login Session

```php
<?php

session_start();

// Login
$_SESSION['user'] = "Naveed";

// Check login
if (isset($_SESSION['user'])) {
    echo "Welcome " . $_SESSION['user'];
} else {
    echo "Please Login";
}

// Logout
// unset($_SESSION['user']);

?>
```

---

## 9. Important Session Functions

| Function | Purpose |
|---|---|
| `session_start()` | Starts or resumes a session |
| `session_destroy()` | Destroys the current session |
| `session_unset()` | Frees all session variables |
| `session_id()` | Gets or sets the session ID |
| `session_status()` | Checks the current session status |
| `isset($_SESSION['key'])` | Checks whether a session variable exists |
| `unset($_SESSION['key'])` | Removes a specific session variable |

---

## 10. Interview Questions

**Q1. What is `$_SESSION` in PHP?**
A: It is a superglobal associative array used to store user information across multiple pages.

**Q2. Why do we use `session_start()`?**
A: To start a new session or resume an existing session.

**Q3. Where is session data stored?**
A: On the server.

**Q4. What is the difference between `unset()` and `session_destroy()`?**
A: `unset()` removes a specific variable, whereas `session_destroy()` destroys the current session data.

**Q5. Can we access session variables on different pages?**
A: Yes, provided `session_start()` is called and the same session ID is maintained.

---

## Remember These Three Things

1. `session_start()` → Start session.
2. `$_SESSION['key']` → Store and access session data.
3. `session_destroy()` → Destroy session.
