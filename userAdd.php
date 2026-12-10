<?php
session_start();
include './includes/function.php'; //関数の読み込み

$err  = '';
$page = $_POST['page'] ?? '';
$viewName = '';
$userId   = '';

//配列データの受け取り
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $viewName = $_POST['viewName'] ?? '';
    $userId   = $_POST['userId'] ?? '';
    $UserPw   = $_POST['pass'] ?? '';

    //必須項目チェック
    if ($viewName === '' || $userId === '' || $UserPw === '') {
        $err = '表示名・ユーザーID・パスワードをすべて入力してください。'; //エラーメッセージ
        //エラー処理
     
    }else if  (addUser($viewName, $userId, $UserPw)) {
            header('Location: index.php');
            exit;
        } else if (getUser($userId, $UserPw)) {
            $err = '登録に失敗しました。ユーザーIDとパスワードの組み合わせが既に登録されている可能性があります。'; //エラーメッセージ
        } else {
            $err = '接続エラーが発生しました。'; //エラーメッセージ
        }
    }



?>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>利用者登録画面</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/userAdd_style.css">
</head>

<body>
    <?php include 'includes/header.php'; ?>

    <!--登録者入力画面-->
    <form action="" method="POST">
        <div class="container">
            <h1>利用者登録</h1>
            <label for="viewName">表示名</label>
            <input type="text" id="viewName" name="viewName" value="">
        </div>

        <div class="container">
            <label for="userId">ユーザーID</label>
            <input type="text" id="userId" name="userId" value="">
        </div>

        <div class="container">
            <label for="pass">パスワード</label>
            <input type="password" id="pass" name="pass" value="">
        </div>

        <input type="hidden" name="page" value="<?= htmlspecialchars($page, ENT_QUOTES, 'UTF-8') ?>">

        <div class="container">
            <input type="submit" value="登録">
            <span class='err_msg'> <?php if ($err !== '') {
                                        echo $err;
                                    } ?></span>
        </div>
    </form>

    <!--戻る操作-->
    <form action="index.php" method="GET">
        <input type="hidden" name="page" value="<?= htmlspecialchars($page, ENT_QUOTES, 'UTF-8') ?>">
        <div class="container">
            <input type="submit" value="戻る">
        </div>
    </form>
</body>

</html>