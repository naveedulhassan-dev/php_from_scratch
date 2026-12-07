# How PHP Works

## 1. Why is this topic important?

- It is the foundation of PHP. Every other topic builds on it.
- It explains why PHP is called a **server-side** language.
- It helps you debug problems (blank page, errors, code showing as text).
- It shows why PHP needs a server (XAMPP, WAMP, Apache) and not just a browser.
- Interviewers often start with it.

## 2. Understand the flow of PHP code

1. The user types a URL or submits a form in the **browser**.
2. The browser sends an **HTTP request** to the **web server** (Apache or Nginx).
3. The server sees a `.php` file and passes it to the **PHP interpreter**.
4. PHP runs the code. It may talk to a **database** (MySQL) if needed.
5. PHP produces **plain HTML** as output.
6. The server sends this HTML back as an **HTTP response**.
7. The browser displays the HTML.

```
Browser → Request → Web Server → PHP Engine → Database (optional)
Browser ← Response (HTML) ← Web Server ← PHP Engine
```

## 3. Why can't we see PHP code in the browser?

- PHP runs on the **server**, before anything is sent to the browser.
- The server executes the code and sends only the **output** (HTML).
- The browser never receives the PHP source code, so "View Source" shows only HTML.
- This keeps sensitive things like database passwords and logic hidden and secure.

**Example:**

```php
<?php echo "Hello " . "World"; ?>
```

The browser only receives: `Hello World`

## 4. Interview Questions

**1. Is PHP client-side or server-side?**
Server-side. It runs on the web server.

**2. What is the role of a web server in PHP?**
It receives requests, hands PHP files to the PHP interpreter, and sends the result back to the browser.

**3. Why do we need XAMPP/WAMP?**
They provide Apache (web server), PHP, and MySQL on your computer so you can run PHP locally.

**4. Why does my PHP file show as plain text or download instead of running?**
The file is opened directly (`file://`) or the server is not running or not configured for PHP. Run it through `localhost`.

**5. Can a browser run PHP directly?**
No. Browsers only understand HTML, CSS, and JavaScript.

**6. What does the browser receive from a PHP page?**
Only the HTML output, never the PHP code.

**7. What is the PHP interpreter?**
The program (Zend Engine) that reads and executes PHP code.

**8. What is the Zend Engine?**
The core engine of PHP that compiles PHP code into opcodes and executes them.

**9. What is the difference between PHP and JavaScript execution?**
PHP runs on the server before the page is sent. JavaScript runs in the browser after the page loads.

**10. What is the default file extension for PHP files?**
`.php`

**11. What are the PHP opening and closing tags?**
`<?php` to open and `?>` to close.

**12. What is HTTP?**
The protocol browsers and servers use to exchange requests and responses.
