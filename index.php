<?php
include 'includes/function.php';
session_start();
$err = "";

// ログイン後の遷移先の初期値を設定
if (empty($_SESSION['page'])) {
    $_SESSION['page'] = "questions.php";
}

// GETで受け取った遷移先をセッションに保存
if (!empty($_GET['page'])) {
    $_SESSION['page'] = $_GET['page'];
}

// POST送信時の処理
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // ログイン処理
    if (isset($_POST['userId'], $_POST['userPw'])) {
        $userId = $_POST['userId'];
        $userPw = $_POST['userPw'];

        if (isUser($userId, $userPw)) {
            // 認証成功：ユーザー情報を取得し、主キーをセッションに保存
            $user = getUser($userId, $userPw);
            $_SESSION['userId'] = $user['id'];

            // 遷移先を取得し、不要になったセッション情報を削除
            $page = $_SESSION['page'];
            unset($_SESSION['page']);

            // ログイン後の画面へ遷移
            header('Location: ' . $page);
            exit();
        } else {
            // 認証失敗：エラーメッセージを設定
            $err = "ユーザーIDまたはパスワードが違います。";
        }
    }

    // ログアウト処理：ログイン情報を削除し、ログイン画面へ遷移
    if (isset($_POST['logout'])) {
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
        <!-- エラーがある場合のみメッセージを表示 -->
        <?php if (!empty($err)): ?>
            <p><?php echo $err; ?></p>
        <?php endif ?>

        <!-- ログインフォーム：入力情報をPOST送信 -->
        <form action="index.php" method="post">
            <label for="name">ユーザーID</label>
            <input type="text" id="name" name="userId">
            <label for="password">パスワード</label>
            <input type="password" id="password" name="userPw">
            <input type="submit" value="ログイン">
        </form>

        <!-- 新規登録フォーム：ログイン後の遷移先をGETで引き継ぐ -->
        <form action="userAdd.php" method="get">
            <input type="hidden" name="page" value="<?php echo htmlspecialchars($_SESSION['page'], ENT_QUOTES, 'UTF-8'); ?>">
            <input type="submit" value="新規登録">
        </form>
    </div>
    <?php
    echo '<pre>';
    var_dump(getUser('kita0000', '56ijkl'));
    $sessionUserId = $_SESSION['userId']??'未登録';
    echo 'Session[userId] = '.$sessionUserId;
    echo '</pre>';
    ?>
</body>

</html>