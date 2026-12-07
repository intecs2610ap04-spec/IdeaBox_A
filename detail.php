<?php
include './includes/function.php';
session_start();
$_SESSION['userId']=1;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>質問詳細画面</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/detail.css">
</head>
<body>
    <?php include 'includes/header.php'; ?>
    <div class="container detail-container">
        <h2>質問</h2>
    </div>
    
</body>
</html>