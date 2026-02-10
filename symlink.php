<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $filename = $_FILES['file']['name'];
    $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));

    if ($ext !== "txt") {
        die("Only txt allowed");
    }

    $path = "uploads/" . $filename;
    move_uploaded_file($_FILES['file']['tmp_name'], $path);

    echo "<pre>";
    echo file_get_contents($path);
    echo "</pre>";
}
?>

<form method="POST" enctype="multipart/form-data">
    <input type="file" name="file">
    <button>Upload</button>
</form>
