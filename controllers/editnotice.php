<?php 
include 'db_config.php';
$id = $_GET['id'];
$res = mysqli_query($conn, "SELECT * FROM notices WHERE id=$id");
$data = mysqli_fetch_assoc($res);

if(isset($_POST['update_btn'])){
    $title = $_POST['title'];
    $cat = $_POST['cat'];
    $desc = $_POST['desc'];
    
    $sql = "UPDATE notices SET title='$title', category='$cat', description='$desc' WHERE id=$id";
    if(mysqli_query($conn, $sql)){
        echo "<script>alert('Notice Updated!'); window.location='admin.php';</script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Notice</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="box" style="width:500px;">
        <h2>Edit Notice</h2>
        <form method="POST">
            <input type="text" name="title" value="<?php echo $data['title']; ?>" required>
            <select name="cat">
                <option <?php if($data['category']=='Exam') echo 'selected'; ?>>Exam</option>
                <option <?php if($data['category']=='Events') echo 'selected'; ?>>Events</option>
                <option <?php if($data['category']=='General') echo 'selected'; ?>>General</option>
            </select>
            <textarea name="desc" rows="5"><?php echo $data['description']; ?></textarea>
            <button type="submit" name="update_btn">Update Notice</button>
            <br><br>
            <a href="admin.php">Cancel</a>
        </form>
    </div>
</body>
</html>