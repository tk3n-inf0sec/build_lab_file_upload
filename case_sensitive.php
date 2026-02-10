<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $filename = $_FILES['file']['name'];

    // chặn đúng ".php"
    if (substr($filename, -4) === ".php") {
        die("PHP not allowed");
    }

    move_uploaded_file($_FILES['file']['tmp_name'], "uploads/" . $filename);

    echo "Uploaded: <a href='uploads/$filename'>$filename</a>";
}
?>

<form method="POST" enctype="multipart/form-data">
    <input type="file" name="file">
    <button>Upload</button>
</form>
