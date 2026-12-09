<?php
include 'includes/function.php';
session_start();
$page = "questions.php";
$err = "";



if (isset($_SESSION['userId'])) {
//     // header("Location:" . $_GET['page']);
//     //確認

    $page = "questions.php";
    $page = $_GET['page'];
    $_SESSION['page'] = $_GET['page'];
    header("Location:".$_SESSION['page']);
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['userId'], $_POST['userPw'])) {
    $userId = $_POST['userId'];
    $userPw = $_POST['userPw'];
    if (isUser($userId, $userPw)) {
        $user = getUser($userId, $userPw);
        //確認
        $_SESSION['userId'] = $user['id'];
        // $userPw = $_SESSION['$uerPw'] ?? ''; 
        header("Location:questions.php");
        exit();
    } else {
        $err = "ユーザーIDまたはパスワードが違います。";

    }
}

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ログイン画面</title>
    <link rel="stylesheet" href="./css/style.css">
    <link rel="stylesheet" href="./css/index.css">
</head>
<body>
    <?php include('includes/header.php'); ?>
    <main role="main" class="container" style="padding:60px 15px 0">
        <div>
            <?php
                if ($err) {
                    echo '<p class="error-message">' . $err . '</p>';
                }
            ?>  
            <form action="index.php" method="post">
                <div class="form-row">
                    <label for="name">ユーザーID</label>
                    <input type="text" id="name" name="userId" class="form-control">
                </div>
                <div class="form-row">
                    <label for="password">パスワード</label>
                    <input type="password" id="password" name="userPw" class="form-control">
                    <div class="button-area">
                        <input type="submit" class="btn btn-primary" value="ログイン">
                    </div>
                </div>
            </form>
            <form action="userAdd.php" method="GET">
                <input type="submit" name="page" value="新規登録">
                <!-- <a href="userAdd.php?page=<php
                // echo $page;
                ?>" class="btn btn-primary"></a> -->
            </form>
        </div>
    </main>
</body>
</html>