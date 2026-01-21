<?php
session_start();
include 'db_config.php';

if(!isset($_SESSION['user_id'])){
    header("Location: index.php");
    exit();
}

$query = "SELECT * FROM notices ORDER BY id DESC";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Student Notice Board</title>
    <link rel="stylesheet" href="style.css?v=1.7">
</head>
<body>
    <div class="nav">
        <span>Student Notice Board</span>
        <a href="logout.php" style="color:white; text-decoration:none;">Logout</a>
    </div>

    <div class="container" style="justify-content: center;"> 
        <div class="main-content" style="max-width: 900px; width: 100%;">
            <h3 style="border-bottom: 2px solid #eee; padding-bottom: 15px; margin-bottom: 20px;">Recent Notices</h3>
            
            <table class="notice-table">
                <thead>
                    <tr>
                        <th>Title</th>
                        <th>Description</th>
                        <th>Posted Date</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($row = mysqli_fetch_assoc($result)){ ?>
                    <tr>
                        <td><strong><?php echo $row['title']; ?></strong></td>
                        <td><?php echo isset($row['description']) ? substr($row['description'], 0, 80) : "N/A"; ?>...</td>
                        <td><?php echo $row['created_at']; ?></td>
                        <td>
                            <a href="view_notice.php?id=<?php echo $row['id']; ?>" class="menu-btn" style="padding: 5px 15px; text-decoration:none; font-size: 13px;">Read More</a>
                        </td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>