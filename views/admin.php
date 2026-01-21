<?php
session_start();
include 'db_config.php';

if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin'){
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
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="style.css?v=<?php echo time(); ?>">
</head>
<body style="background-color: #f0f2f5; margin:0;">

    <div class="nav">
        <span>Admin Dashboard</span>
        <a href="logout.php" style="color:white; text-decoration:none;">Logout</a>
    </div>

    <div class="container"> <div class="sidebar">
            <a href="addnotice.php" class="menu-btn" style="display:block; margin-bottom:10px; text-decoration:none; text-align:center;">Add New Notice</a>
            <a href="admin.php" class="menu-btn" style="display:block; text-decoration:none; text-align:center;">Manage Notices</a>
        </div>

        <div class="main-content">
            <h3 style="margin-top:0;">Manage All Notices</h3>
            <table>
                <thead>
                    <tr>
                        <th>Title</th>
                        <th>Notice Body</th>
                        <th>Date</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($row = mysqli_fetch_assoc($result)){ ?>
                    <tr>
                        <td><strong><?php echo $row['title']; ?></strong></td>
                        <td><?php echo isset($row['description']) ? substr($row['description'], 0, 50) : "No description"; ?>...</td>
                        <td><?php echo $row['created_at']; ?></td>
                        <td>
                            <a href="editnotice.php?id=<?php echo $row['id']; ?>" style="color: #3498db; text-decoration:none;">Edit</a> | 
                            <a href="deletenotice.php?id=<?php echo $row['id']; ?>" style="color: #e74c3c; text-decoration:none;" onclick="return confirm('Are you sure?')">Delete</a>
                        </td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>