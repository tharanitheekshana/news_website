<?php
include '../config.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>News - Admin Dashboard</title>
    <link rel="stylesheet" href="../css/style.css">
    <style>
        body { font-family: Arial,sans-serif; background:#f4f4f4; margin:0; padding:0; color:#333;}
        .dashboard-container {width:90%; margin:50px auto;}
        h1 {text-align:center; margin-bottom:40px; font-size:32px; color:#333;}
        .dashboard-cards {display:flex; justify-content:space-around; flex-wrap:wrap; margin-bottom:40px;}
        .card {background:#fff; width:250px; margin:10px; padding:20px; text-align:center; border-radius:12px; box-shadow:0 0 15px rgba(0,0,0,0.1); transition: transform 0.3s, box-shadow 0.3s;}
        .card:hover {transform:translateY(-5px); box-shadow:0 5px 20px rgba(0,0,0,0.2);}
        .card a {display:inline-block; margin-top:15px; padding:10px 20px; background:#333; color:#fff; text-decoration:none; border-radius:6px; transition: background 0.3s;}
        .card a:hover {background:#555;}
        table {width:100%; border-collapse:collapse; background:#fff; border-radius:12px; overflow:hidden; box-shadow:0 0 15px rgba(0,0,0,0.1);}
        th, td {padding:12px 15px; text-align:left;}
        th {background:#333; color:#fff;}
        tr:nth-child(even){background:#f9f9f9;}
        tr:hover{background:#ececec;}
        .action-btn{padding:6px 12px; background:#333; color:#fff; text-decoration:none; border-radius:4px; margin-right:5px; transition:background 0.3s;}
        .action-btn:hover{background:#555;}
    </style>
</head>
<body>

<?php include '../header.php'; ?>

<div class="dashboard-container">
    <h1>News - Admin Dashboard</h1>

    <div class="dashboard-cards">
        <div class="card"><h3>Add News</h3><a href="add_news.php">Go</a></div>
        <div class="card"><h3>Edit News</h3><a href="edit_news.php">Go</a></div>
        <div class="card"><h3>Delete News</h3><a href="delete_news.php">Go</a></div>
        <div class="card"><h3>View Website</h3><a href="../index.php">Go</a></div>
    </div>

    <h2>All News</h2>
    <table>
        <tr><th>ID</th><th>Title</th><th>Author</th><th>Date</th><th>Actions</th></tr>
        <?php
        $sql = "SELECT * FROM news ORDER BY date DESC";
        $result = $conn->query($sql);
        if($result->num_rows>0){
            while($row=$result->fetch_assoc()){
                echo "<tr>
                <td>".$row['id']."</td>
                <td>".$row['title']."</td>
                <td>".$row['author']."</td>
                <td>".$row['date']."</td>
                <td>
                    <a class='action-btn' href='edit_news.php?id=".$row['id']."'>Edit</a>
                    <a class='action-btn' href='delete_news.php?id=".$row['id']."' onclick=\"return confirm('Are you sure?');\">Delete</a>
                </td>
                </tr>";
            }
        } else {
            echo "<tr><td colspan='5' style='text-align:center;'>No news available</td></tr>";
        }
        ?>
    </table>
</div>

<?php include '../footer.php'; ?>
</body>
</html>