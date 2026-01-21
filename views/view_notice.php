<?php 
include 'db_config.php';
session_start();
if(!isset($_SESSION['user_id'])){
    header("Location: index.php");
    exit();
}

$id = $_GET['id'];
$res = mysqli_query($conn, "SELECT * FROM notices WHERE id=$id");
$notice = mysqli_fetch_assoc($res);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>View Notice</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .notice-container {
            width: 70%;
            margin: 50px auto;
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 0 15px rgba(0,0,0,0.1);
            text-align: left;
        }
        .notice-img {
            max-width: 100%;
            height: auto;
            border: 1px solid #ddd;
            margin-top: 20px;
            border-radius: 5px;
        }
    </style>
</head>
<body>
    <div class="notice-container">
        <h2 style="color:#2c3e50; margin-bottom:10px;"><?php echo $notice['title']; ?></h2>
        <p style="color: #7f8c8d;">
            <b>Category:</b> <?php echo $notice['category']; ?> | 
            <b>Posted on:</b> <?php echo date('F d, Y - h:i A', strtotime($notice['created_at'])); ?>
        </p>
        <hr>
        
        <div style="margin-top:20px; font-size:18px; line-height:1.6; color: #333;">
            <?php echo nl2br($notice['description']); ?>
        </div>

        <?php if(!empty($notice['file_path'])){ ?>
            <img src="<?php echo $notice['file_path']; ?>" class="notice-img" alt="Notice Image">
        <?php } ?>

        <br><br>
        <a href="dashboard.php" style="background:#333; color:white; padding:10px 20px; text-decoration:none; border-radius:5px; display:inline-block;">Back to Dashboard</a>
    </div>
</body>
</html>