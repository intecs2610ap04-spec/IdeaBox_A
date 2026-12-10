<?php
session_start();
$_SESSION['page'] = basename($_SERVER['SCRIPT_NAME']);
if (!isset($_SESSION['userId'])) {
    header('Location: index.php');
    exit();
}
include './includes/function.php'; //関数の読み込み

$err  = '';
$page = $_POST['page'] ?? '';
$userId    = '';
$viewNameN = '';
$userIdN   = '';

//配列データの受け取り
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $userId    = $_POST['userId'] ?? '';
    $UserPw    = $_POST['pass'] ?? '';
    $viewNameN = $_POST['viewNameN'] ?? '';
    $userIdN   = $_POST['userIdN'] ?? '';
    $UserPwN   = $_POST['passN'] ?? '';

    //必須項目チェック
    if ($userId === '' || $UserPw === '') {
        $err = 'ユーザーID・パスワードは入力してください。'; //エラーメッセージ
        //エラー処理
    } else {
        $user = getUser($userId, $UserPw);
        // 現在の入力値があっているかチェック
        if ($user['id'] === $_SESSION['userId']) {
            // 入力値があっていた場合、更新処理を継続する
            //userテーブルのキー項目をセット
            $Id = $user['id'];
            // 入力の無かった更新情報は現在の情報を受け渡す
            if ($viewNameN === '') {
                $viewNameN = $user['name'];
            }
            if ($userIdN === '') {
                $userIdN = $userId;
            } else {
                $userId = $userIdN;
            }
            if ($UserPwN === '') {
                $UserPwN = $UserPw;
            } else {
                $UserPw = $UserPwN;
            }
            // 更新予定のユーザーidとパスワードが存在しているかチェック
            if (isUser($userId, $UserPw)) {
                $err = '利用者情報更新に失敗しました。同一のユーザーとパスワードが存在しています'; //存在していた場合のエラーメッセージ
            } else if (updateUser($Id, $viewNameN, $userIdN, $UserPwN)) {
                $err = '利用者情報更新に成功しました。'; //正常時メッセージ
            } else {
                $err = '利用者情報更新に失敗しました。'; //エラーメッセージ
            }
        } else {
            $err = '現在のユーザーとパスワードが間違っています'; //存在していた場合のエラーメッセージ  
        }
    }
}



?>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>利用者情報更新</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/userAdd_style.css">
</head>

<body>
    <?php include 'includes/header.php'; ?>

    <!--登録者情報入力画面-->
    <form action="" method="POST">
        <div class="container">
            <h1>利用者情報更新</h1>
            <h2>現在の利用者情報入力（全項目入力してください）</h2>
            <label for="userId">ユーザーID</label>
            <input type="text" id="userId" name="userId" value="">
        </div>

        <div class="container">
            <label for="pass">パスワード</label>
            <input type="password" id="pass" name="pass" value="">
        </div>
        <br>
        <div class="container">
            <h2>利用者更新情報入力（更新したい項目のみ入力）</h2>
            <label for="viewName">表示名</label>
            <input type="text" id="viewNameN" name="viewNameN" value="">
        </div>

        <div class="container">
            <label for="userId">ユーザーID</label>
            <input type="text" id="userIdN" name="userIdN" value="">
        </div>

        <div class="container">
            <label for="pass">パスワード</label>
            <input type="password" id="passN" name="passN" value="">
        </div>

        <input type="hidden" name="page" value="<?= htmlspecialchars($page, ENT_QUOTES, 'UTF-8') ?>">

        <div class="container">
            <input type="submit" value="更新">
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