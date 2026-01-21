<?php 
include 'db_config.php'; 
if(isset($_POST['post_btn'])){
    $title = $_POST['title']; $cat = $_POST['cat']; $desc = $_POST['desc'];
    $fname = $_FILES['file']['name'];
    $path = "uploads/".$fname;
    move_uploaded_file($_FILES['file']['tmp_name'], $path);
    $sql = "INSERT INTO notices (title, category, description, file_path) VALUES ('$title', '$cat', '$desc', '$path')";
    if(mysqli_query($conn, $sql)){ echo "<script>alert('Notice Posted!'); window.location='admin.php';</script>"; }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Add Notice</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="box" style="width: 500px;">
        <h2>Post New Notice</h2>
        <form method="POST" enctype="multipart/form-data">
            <input type="text" name="title" placeholder="Notice Title" required>
            <select name="cat">
                <option>Exam</option><option>Events</option><option>General</option>
            </select>
            <textarea name="desc" rows="4" placeholder="Notice Description"></textarea>
            <input type="file" name="file">
            <button type="submit" name="post_btn">Post Notice</button>
        </form>
    </div>
</body>
</html>