<?php
session_start();
include './includes/function.php'; //関数の読み込み

$err  = '';
$page = $_GET['page'] ?? '';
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
    } else if (isUser($userId, $UserPw)) {
        $err = '登録に失敗しました。ユーザーIDとパスワードの組み合わせが既に登録されている可能性があります。'; //エラーメッセージ
    } else if (addUser($viewName, $userId, $UserPw)) {
        header('Location: index.php');
        exit;
    } else {
        $err = '接続エラーが発生しました。'; //エラーメッセージ
    }
}



?>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>アイデア倉庫|利用者登録</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/userAdd_style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>

<body>
    <?php include 'includes/header.php'; ?>

    <!--登録者入力画面-->
    <form action="" method="POST">
        <div class="container">
            <h1>利用者登録</h1>
            <div class="hyouzi-form">
                <label for="viewName">表示名</label>
                <input type="text" id="viewName" name="viewName" value="">
            </div>
        </div>

        <div class="container">
            <label for="userId">ユーザーID</label>
            <input type="text" id="userId" name="userId" value="">
        </div>

        <div class="container">
            <div class="pass-form">
                <label for="pass">パスワード</label>
                <input type="password" id="pass" name="pass" value="">
                <span id="view">
                    <!--目のアイコン-->
                    <i class="far fa-eye-slash"></i>
                </span>
            </div>
        </div>
        <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
        <script>
            $(function() {
                let viewicon = document.getElementById('view');
                let inputtype = document.getElementById('pass');
                $('#view').on('click', function() {
                    if (inputtype.type === 'password') {
                        inputtype.type = 'text';
                        viewicon.innerHTML = '<i class="far fa-eye"></i>';

                    } else {
                        inputtype.type = 'password';
                        viewicon.innerHTML = '<i class="far fa-eye-slash"></i>';
                    }
                });
            });
        </script>

        <div class="container">
            <input type="submit" value="登録">
            <span class='err_msg'> <?php if ($err !== '') {
                                        echo $err;
                                    } ?></span>
        </div>
    </form>



    <!--戻る操作-->
    <form action="index.php" method="GET">
        <div class="container">
            <input type="submit" value="戻る">
        </div>
    </form>
</body>

</html>