<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $filename = $_FILES['file']['name'];

    // chỉ chặn .php
    if (strtolower(substr($filename, -4)) === '.php') {
        die("No PHP!");
    }

    move_uploaded_file($_FILES['file']['tmp_name'], "uploads/alt_extension/" . $filename);

    echo "Uploaded: <a href='uploads/$filename'>$filename</a>";
}
?>

<form method="POST" enctype="multipart/form-data">
    <input type="file" name="file">
    <button>Upload</button>
</form>
