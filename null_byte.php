<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $filename = $_FILES['file']['name'];

    // kiểm tra .jpg
    if (substr($filename, -4) !== ".jpg") {
        die("Only JPG");
    }

    $path = "uploads/" . $filename;
    move_uploaded_file($_FILES['file']['tmp_name'], $path);

    echo "Uploaded: $path";
}
?>

<form method="POST" enctype="multipart/form-data">
    <input type="file" name="file">
    <button>Upload</button>
</form>
