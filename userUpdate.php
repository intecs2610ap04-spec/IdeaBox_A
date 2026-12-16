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
$viewNameN = '';

// 配列データの受け取り
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isset($_SESSION['userId'])) {
        header('Location: login.php');
        exit();
    }

    $viewNameN = trim($_POST['viewNameN'] ?? '');
    $UserPwN   = $_POST['passN'] ?? '';

    // 必須項目チェック
    if ($viewNameN === '' && $UserPwN === '') {
        $err = '更新する項目を１つは入力してください。';
    } else {
        $Id = $_SESSION['userId'];
        $users = getUserById($Id);
        if ($users) {
            $nextId   = $users['loginId'];
            // 更新後の値を決定（未入力の項目は現在の値をそのまま使う）
            $nextName = ($viewNameN !== '') ? $viewNameN : $users['name'];
            $nextPw   = ($UserPwN !== '')   ? $UserPwN   : $_SESSION['pass'];

            // 重複チェックの判定
            // PWの変更が無い場合（＝利用者名のみ変更）はチェック不要
            $isIdOrPwChanged = ($nextPw !== $_SESSION['pass']);

            if ($isIdOrPwChanged && isUser($nextId, $nextPw)) {
                $err = '更新予定の利用者情報はすでに存在しています。';
            } else {
                // 利用者情報更新
                if (updateUser($Id, $nextName, $nextId, $nextPw)) {
                    $err = '利用者情報更新に成功しました。ログインしなおしてください。';
                    $isUpdated = true;
                } else {
                    $err = '利用者情報更新に失敗しました。';
                }
            }
        }
    }
}
?>


<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php if (!empty($isUpdated)): ?>
        <meta http-equiv="refresh" content="5;url=logout.php">
    <?php endif; ?>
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
            <h2>利用者更新情報入力（更新したい項目を入力してください）</h2>
            <label for="viewName">表示名</label>
            <input type="text" id="viewNameN" name="viewNameN" value="">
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
    <br>
    <div class="container">
        <h2>利用者情報の更新が成功すると、5秒後に自動的にログアウトします</h2>
    </div>
</body>

</html>