<?php
include 'includes/function.php';
session_start();  //セッション開始
$err = "";
if (empty($_SESSION['page'])) {
    $_SESSION['page'] = "questions.php";
}
if (!empty($_GET['page'])) {
    $_SESSION['page'] = $_GET['page'];
}

// POST送信された時の処理
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['userId'], $_POST['userPw'])) {
        // ログイン時
        $userId = $_POST['userId'];
        $userPw = $_POST['userPw'];

        if (isUser($userId, $userPw)) {
            $user = getUser($userId, $userPw);
            $_SESSION['userId'] = $user['id'];
            $page = $_SESSION['page'];
            unset($_SESSION['page']);
            header('Location: ' . $page);
            exit();
        } else {
            $err = "ユーザーIDまたはパスワードが違います。";
        }
    }
    
    if (isset($_POST['logout'])) {
        // ログアウトボタンクリック時
        unset($_SESSION['userId']);
        header('Location: index.php');
        exit();
    }
}


?>
<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ログイン画面</title>
    <link rel="stylesheet" href="./css/style.css">
    <!-- <link rel="stylesheet" href="./css/index.css"> -->
</head>

<body>
    <?php include('includes/header.php'); ?>
    <div>
        <?php if (!empty($err)): ?>
            <!-- エラーメッセージの中身がある場合 -->
            <p><?php echo $err; ?></p>
        <?php endif ?>
        <form action="index.php" method="post">
            <label for="name">ユーザーID</label>
            <input type="text" id="name" name="userId">
            <label for="password">パスワード</label>
            <input type="password" id="password" name="userPw">
            <input type="submit" value="ログイン">
        </form>
        <form action="userAdd.php" method="get">
            <input type="hidden" name="page" value="<?php echo htmlspecialchars($_SESSION['page'], ENT_QUOTES, 'UTF-8'); ?>">
            <input type="submit" value="新規登録">
        </form>
    </div>
</body>

</html>