<?php
include '../config.php';
$message = '';
if(isset($_POST['submit'])){
    $title = $_POST['title'];
    $content = $_POST['content'];
    $author = $_POST['author'];
    $sql = "INSERT INTO news(title, content, author) VALUES('$title','$content','$author')";
    if($conn->query($sql)){
        $message = "News Added Successfully!";
    } else {
        $message = "Error adding news!";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>News - Add News</title>
<link rel="stylesheet" href="../css/style.css">
<style>
body {font-family:Arial,sans-serif; background:#f4f4f4; margin:0; padding:0; color:#333;}
.container {width:500px; margin:50px auto; background:#fff; padding:40px; border-radius:12px; box-shadow:0 0 20px rgba(0,0,0,0.1);}
h2 {text-align:center; margin-bottom:30px; color:#333;}
input[type=text], textarea {width:100%; padding:12px; margin-bottom:20px; border:1px solid #ccc; border-radius:6px; font-size:16px;}
button {width:100%; padding:12px; background:#333; color:#fff; border:none; border-radius:6px; font-size:16px; cursor:pointer; transition:background 0.3s;}
button:hover {background:#555;}
.message {text-align:center; font-weight:bold; color:green; margin-bottom:15px;}
.back-home {display:block; text-align:center; margin-top:20px; text-decoration:none; color:#333; font-weight:bold;}
.back-home:hover {color:#ffcc00;}
</style>
</head>
<body>

<?php include '../header.php'; ?>

<div class="container">
    <h2>Add News</h2>
    <?php if($message != '') echo "<p class='message'>$message</p>"; ?>
    <form method="post">
        <input type="text" name="title" placeholder="Title" required>
        <textarea name="content" placeholder="Content" rows="6" required></textarea>
        <input type="text" name="author" placeholder="Author" required>
        <button name="submit">Add News</button>
    </form>
    <a class="back-home" href="dashboard.php">Back to Dashboard</a>
</div>

<?php include '../footer.php'; ?>
</body>
</html>