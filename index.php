<?php
include 'config.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>News</title>
    <link rel="stylesheet" href="css/style.css">
    <style>
        body {
            font-family: Arial, sans-serif;
            margin:0;
            padding:0;
            background:#f4f4f4;
            color:#333;
        }
        .container {
            width: 90%;
            margin: 50px auto;
        }
        h2 {
            text-align:center;
            margin-bottom:40px;
            font-size:32px;
            color:#333;
        }
        .news-item {
            background:#fff;
            padding:20px;
            margin-bottom:20px;
            border-radius:12px;
            box-shadow:0 0 15px rgba(0,0,0,0.1);
            transition:transform 0.3s;
        }
        .news-item:hover {
            transform:translateY(-5px);
        }
        .news-item h3 {
            margin:0 0 10px 0;
            color:#333;
        }
        .news-item small {
            color:#777;
        }
        .news-item p {
            line-height:1.6;
            margin-top:10px;
        }
        footer {
            background:#333;
            color:#fff;
            text-align:center;
            padding:15px 0;
            margin-top:50px;
        }
    </style>
</head>
<body>

<?php include 'header.php'; ?>

<div class="container">
    <h2>Latest News</h2>
    <?php
    $sql = "SELECT * FROM news ORDER BY date DESC";
    $result = $conn->query($sql);
    if($result->num_rows > 0){
        while($row = $result->fetch_assoc()){
            echo "<div class='news-item'>";
            echo "<h3>".$row['title']."</h3>";
            echo "<small>Author: ".$row['author']." | ".$row['date']."</small>";
            echo "<p>".$row['content']."</p>";
            echo "</div>";
        }
    } else {
        echo "<p>No news available.</p>";
    }
    ?>
</div>

<?php include 'footer.php'; ?>
</body>
</html>