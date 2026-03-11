<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>News - About</title>
    <link rel="stylesheet" href="css/style.css">
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f4f4;
            margin: 0;
            padding: 0;
            color: #333;
        }

        header {
            background: #333;
            color: #fff;
            padding: 20px 0;
        }

        header .container {
            width: 80%;
            margin: auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        header h1 {
            margin: 0;
        }

        nav a {
            color: #fff;
            text-decoration: none;
            margin-left: 20px;
            font-weight: bold;
            transition: color 0.3s;
        }

        nav a:hover {
            color: #ffcc00;
        }

        .container {
            width: 80%;
            margin: 50px auto;
            background: #fff;
            padding: 40px;
            border-radius: 12px;
            box-shadow: 0 0 20px rgba(0,0,0,0.1);
        }

        h2 {
            color: #333;
            margin-bottom: 20px;
            font-size: 28px;
            border-bottom: 2px solid #333;
            display: inline-block;
            padding-bottom: 5px;
        }

        p {
            line-height: 1.7;
            font-size: 16px;
            margin-bottom: 15px;
        }

        .back-home {
            display: inline-block;
            margin-top: 20px;
            padding: 10px 20px;
            background: #333;
            color: #fff;
            text-decoration: none;
            border-radius: 6px;
            transition: background 0.3s;
        }

        .back-home:hover {
            background: #555;
        }

        footer {
            background: #333;
            color: #fff;
            text-align: center;
            padding: 15px 0;
            margin-top: 50px;
        }
    </style>
</head>
<body>

<?php include 'header.php'; ?>

<div class="container">
    <h2>About News</h2>
    <p>
        Welcome to <strong>News</strong> – your trusted source for accurate and timely updates from around the world. 
        We aim to provide readers with breaking news, trending stories, and in-depth articles across multiple categories such as technology, health, environment, sports, and more.
    </p>
    <p>
        Our dedicated team of journalists and editors work around the clock to ensure you stay informed with reliable and high-quality content. 
        With a focus on credibility and transparency, <strong>News</strong> brings stories that matter to you, every day.
    </p>
    <p>
        Thank you for visiting our platform. Stay connected, stay informed, and explore the world of news with us.
    </p>

    <a class="back-home" href="index.php">Back to Home</a>
</div>

<?php include 'footer.php'; ?>

</body>
</html>