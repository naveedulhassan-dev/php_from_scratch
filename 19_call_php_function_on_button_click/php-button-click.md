# Calling a PHP Function on Button Click

In PHP, you can call a function when a button is clicked by using an HTML form with the `POST` method.

## 1. Using an HTML Form (Recommended)

**index.php**

```php
<?php
function sayHello() {
    echo "Hello! Button clicked.";
}
?>

<form method="POST">
    <button type="submit" name="myButton">Click Me</button>
</form>

<?php
if (isset($_POST['myButton'])) {
    sayHello();
}
?>
```

## 2. How Does It Work?

1. The user clicks the button.
2. The form submits a `POST` request to the same PHP file.
3. PHP checks whether the button was clicked using `isset($_POST['myButton'])`.
4. If the condition is true, the `sayHello()` function runs.

## 3. Passing a Value to a PHP Function

```php
<?php
function greet($name) {
    echo "Hello, " . htmlspecialchars($name);
}
?>

<form method="POST">
    <button type="submit" name="user" value="Naveed">Greet Me</button>
</form>

<?php
if (isset($_POST['user'])) {
    greet($_POST['user']);
}
?>
```

`htmlspecialchars()` prevents submitted input from being run as HTML or JavaScript (XSS).

## Important

- PHP runs on the server. An HTML button cannot directly execute a PHP function in the browser.
- Run the file through a server (for example `http://localhost/index.php`), not by double-clicking it.
- To call a PHP function without reloading the page, use JavaScript with the Fetch API (AJAX).
