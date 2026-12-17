# **Superglobal Variables in PHP**

## **1\. What are Superglobal Variables?**

Superglobal variables are **built-in PHP variables** that are accessible from anywhere in a PHP script.

-   You can access them inside functions, classes, and other scopes.

-   You don't need to use the `global` keyword to access them.

-   They are associative arrays (except `$GLOBALS`, which is also an associative array containing global variables).

## **2\. Types of Superglobal Variables**

PHP provides **9 superglobal variables**.

| Superglobal | Description |
| --- | --- |
| `$GLOBALS` | Access global variables from anywhere in a PHP script. |
| `$_SERVER` | Contains information about the server and execution environment. |
| `$_GET` | Collects data sent through URL parameters. |
| `$_POST` | Collects data sent through HTTP POST requests. |
| `$_REQUEST` | Contains data from GET, POST, and COOKIE (depending on configuration). |
| `$_FILES` | Contains information about uploaded files. |
| `$_ENV` | Contains environment variables. |
| `$_COOKIE` | Stores and retrieves cookie data. |
| `$_SESSION` | Stores user information across multiple pages. |

## **3\. Examples**

### **1\. $GLOBALS**

Used to access global variables inside functions.

```php
$a = 10;
$b = 20;

function sum() {
    echo $GLOBALS['a'] + $GLOBALS['b'];
}

sum(); // 30
```

### **2\. $\_SERVER**

Provides information about the server and current request.

```php
echo $_SERVER['PHP_SELF'];
echo $_SERVER['SERVER_NAME'];
echo $_SERVER['REQUEST_METHOD'];
```

### **3\. $\_GET**

Used to collect data sent through URL parameters.

```php
// URL: example.com/index.php?name=Bruce

echo $_GET['name']; // Bruce
```

### **4\. $\_POST**

Used to collect data submitted through an HTML form using the POST method.

```php
echo $_POST['username'];
```

### **5\. $\_REQUEST**

Used to collect data from GET, POST, and COOKIE (depending on PHP configuration).

```php
echo $_REQUEST['username'];
```

### **6\. $\_FILES**

Used to collect information about uploaded files.

```php
echo $_FILES['file']['name'];
```

### **7\. $\_ENV**

Used to access environment variables.

```php
echo $_ENV['PATH'];
```

### **8\. $\_COOKIE**

Used to create and retrieve cookie values.

```php
setcookie("user", "Bruce", time() + 3600);

echo $_COOKIE['user'];
```

*Note: The cookie will generally be available in* `*$_COOKIE*` *on the next request.*

### **9\. $\_SESSION**

Used to store user information across multiple pages.

```php
session_start();

$_SESSION['username'] = "Bruce";

echo $_SESSION['username'];
```

## **4\. Interview Questions**

**Q1. What are superglobal variables in PHP?**

Built-in variables that can be accessed from anywhere in a PHP script.

**Q2. How many superglobal variables are available in PHP?**

There are 9 superglobal variables.

**Q3. What is the difference between $****\_****GET and $****\_****POST?**

-   `$_GET`: Sends data through URL parameters.

-   `$_POST`: Sends data through the HTTP request body.

**Q4. What is the purpose of $GLOBALS?**

It accesses global variables from inside functions and other scopes.

**Q5. What is the difference between $****\_****SESSION and $****\_****COOKIE?**

-   `$_SESSION`: Stores data on the server.

-   `$_COOKIE`: Stores data in the user's browser.

**Q6. Do we need the global keyword to access superglobals?**

No, superglobals are accessible everywhere without using the `global` keyword.

**Important:** Remember all 9 superglobals, especially `$GLOBALS`, `$_GET`, `$_POST`, `$_REQUEST`, `$_SERVER`, and `$_SESSION`, as they are commonly used in PHP development.