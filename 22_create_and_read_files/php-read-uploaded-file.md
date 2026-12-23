# Reading an Uploaded File in PHP

In PHP, you can use an HTML form to select a file from your system and PHP's `$_FILES` superglobal to read the uploaded file.

There are two main steps:

1. **HTML form:** Select a file from your computer.
2. **PHP:** Receive and read the file contents.

## 1. HTML Form (`index.html`)

```html
<!DOCTYPE html>
<html>
<head>
    <title>Read File</title>
</head>
<body>

    <form action="read_file.php" method="POST" enctype="multipart/form-data">

        <input type="file" name="myfile">

        <button type="submit">Read File</button>

    </form>

</body>
</html>
```

**Important attributes:**

- `action`: PHP file that will process the uploaded file.
- `method="POST"`: Sends file data using POST.
- `enctype="multipart/form-data"`: Required for file uploads.
- `type="file"`: Allows users to select a file.

## 2. PHP File (`read_file.php`)

```php
<?php

if (isset($_FILES['myfile'])) {

    $filename = $_FILES['myfile']['name'];
    $tmpname = $_FILES['myfile']['tmp_name'];

    echo "File Name: " . htmlspecialchars($filename);

    echo "<br><br>";

    $content = file_get_contents($tmpname);

    echo "File Content: <br>";

    echo nl2br(htmlspecialchars($content));

}
?>
```

## 3. Understanding `$_FILES`

When you upload a file, PHP provides these properties:

| Property   | Purpose                             |
|------------|-------------------------------------|
| `name`     | Original file name                  |
| `type`     | MIME type of file                   |
| `tmp_name` | Temporary location of uploaded file |
| `error`    | Upload error code                   |
| `size`     | File size in bytes                  |

## 4. Understanding `file_get_contents()`

```php
$content = file_get_contents($tmpname);
```

- `file_get_contents()` reads the complete file.
- `$tmpname` contains the temporary location of the uploaded file.
- `$content` stores the contents of that file.

**Example:** Suppose you select a file named `hello.txt` containing:

```text
Hello World!
Learning PHP File Handling.
```

PHP will display:

```text
File Name: hello.txt

File Content:
Hello World!
Learning PHP File Handling.
```

## 5. Important: Temporary File vs Permanent File

You don't need `move_uploaded_file()` if you only want to read the uploaded file.

- `$_FILES['myfile']['tmp_name']` → Temporary uploaded file.
- `file_get_contents()` → Reads its contents.
- `move_uploaded_file()` → Moves the uploaded file to a permanent directory.

> **Note:** This example is suitable for text files. For PDFs, images, and other binary files, you need appropriate handling.
