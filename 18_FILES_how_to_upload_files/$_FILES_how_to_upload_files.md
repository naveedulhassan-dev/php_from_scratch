# `$_FILES` **and How to Upload Files in PHP**

## **1\. What is** `$_FILES`**?**

`$_FILES` is a **PHP superglobal associative array** used to handle files uploaded through an HTML form.

It stores information about uploaded files, such as:

-File name

-File type

-Temporary file location

-File size

-Upload error code

**Syntax:**

```php
$_FILES['input_name']['property'];
```

## **2\. Properties of** `$_FILES`

| Property | Description |
| --- | --- |
| `name` | Original name of the uploaded file. |
| `type` | MIME type of the uploaded file. |
| `tmp_name` | Temporary location where PHP stores the uploaded file. |
| `error` | Error code associated with the upload. |
| `size` | Size of the uploaded file in bytes. |

**Example:**

```php
echo $_FILES['myfile']['name'];
echo $_FILES['myfile']['type'];
echo $_FILES['myfile']['tmp_name'];
echo $_FILES['myfile']['error'];
echo $_FILES['myfile']['size'];
```

## **3\. How to Upload Files in PHP**

File uploading requires two things:

1.HTML form with `method="POST"` and `enctype="multipart/form-data"`.

2.PHP code to receive and store the uploaded file.

### **Step 1: Create an HTML Form**

```xml
<form action="upload.php" method="POST" enctype="multipart/form-data">

    <input type="file" name="myfile">

    <button type="submit" name="upload">Upload File</button>

</form>
```

**Important attributes:**

-`method="POST"` – Sends file data using POST.

-`enctype="multipart/form-data"` – Required for uploading files.

-`type="file"` – Allows the user to select a file.

### **Step 2: Create PHP File (**`upload.php`**)**

```php
<?php

if (isset($_POST['upload'])) {

    $fileName = $_FILES['myfile']['name'];

    $tempName = $_FILES['myfile']['tmp_name'];

    $folder = "uploads/" . $fileName;

    if (move_uploaded_file($tempName, $folder)) {
        echo "File uploaded successfully!";
    } else {
        echo "File upload failed!";
    }

}

?>
```

### **Step 3: Create an Uploads Folder**

Your project structure should look like this:

```plaintext
project/
│
├── index.php
├── upload.php
│
└── uploads/
```

The uploaded file will be stored inside the `uploads` folder.

## **4\.** `move_uploaded_file()` **Function**

`move_uploaded_file()` is a built-in PHP function used to move an uploaded file from its temporary location to a permanent destination.

**Syntax:**

```php
move_uploaded_file(source, destination);
```

| Parameter | Description |
| --- | --- |
| `source` | Temporary location of the uploaded file. |
| `destination` | Location where you want to save the file. |

**Example:**

```php
move_uploaded_file(
    $_FILES['myfile']['tmp_name'],
    "uploads/" . $_FILES['myfile']['name']
);
```

It returns:

`true` – If the file is successfully moved.

`false` – If the file cannot be moved.

## **5\. Complete Example with Error Handling**

```php
<?php

if (isset($_POST['upload'])) {

    if ($_FILES['myfile']['error'] === UPLOAD_ERR_OK) {

        $fileName = basename($_FILES['myfile']['name']);

        $tempName = $_FILES['myfile']['tmp_name'];

        $folder = "uploads/" . $fileName;

        if (move_uploaded_file($tempName, $folder)) {
            echo "File uploaded successfully!";
        } else {
            echo "File upload failed!";
        }

    } else {
        echo "An error occurred during upload!";
    }

}

?>
```

**Note:** For real applications, also validate file extensions, MIME types and file sizes, generate unique filenames, and prevent executable files from being served from the upload directory. Never trust the uploaded filename or `$_FILES['type']` alone.

## **6\. Important PHP File Upload Constants**

| Constant | Description |
| --- | --- |
| `UPLOAD_ERR_OK` | No error occurred. |
| `UPLOAD_ERR_INI_SIZE` | File exceeds the PHP upload limit. |
| `UPLOAD_ERR_FORM_SIZE` | File exceeds the form's specified limit. |
| `UPLOAD_ERR_PARTIAL` | File was only partially uploaded. |
| `UPLOAD_ERR_NO_FILE` | No file was uploaded. |
| `UPLOAD_ERR_NO_TMP_DIR` | Temporary folder is missing. |
| `UPLOAD_ERR_CANT_WRITE` | Failed to write file to disk. |

## **7\. Important Interview Questions**

**Q1. What is** `$_FILES` **in PHP?**

It is a superglobal associative array used to access information about uploaded files.

**Q2. Why do we use** `enctype="multipart/form-data"`**?**

It allows HTML forms to send files to the server.

**Q3. What is** `tmp_name`**?**

It contains the temporary location of an uploaded file.

**Q4. What is the purpose of** `move_uploaded_file()`**?**

It moves an uploaded file from its temporary location to a permanent location.

**Q5. Which HTTP method is used for file uploading?**

POST method.

**Q6. What does** `$_FILES['myfile']['size']` **return?**

It returns the uploaded file size in bytes.

**Q7. Can we upload multiple files using** `$_FILES`**?**

Yes. Use the `multiple` attribute in HTML and configure the input name as an array, such as `name="myfiles[]"`.

## **8\. Important Points to Remember**

-`$_FILES` is a PHP superglobal variable.

-It handles uploaded file information.

-`multipart/form-data` is required in the HTML form.

-POST method is commonly used for uploading files.

-`tmp_name` stores the temporary file path.

-`move_uploaded_file()` moves files to the destination folder.

-Always validate uploaded files for security.