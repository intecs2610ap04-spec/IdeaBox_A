<?php
$err  = '';
$page = $_POST['page'] ?? '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $viewName = $_POST['viewName'] ?? '';
    $userId   = $_POST['userId'] ?? '';
    $UserPw   = $_POST['pass'] ?? '';

    if ($viewName === '' || $userId === '' || $UserPw === '') {
    //値と型の一致
        $err = '表示名・ユーザーID・パスワードをすべて入力してください。';
    } else {
     //エラー処理（addUser関数を使用）
        try {
            $db = new PDO($viewName, $userId, $UserPw, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            ]);

            if (addUser($viewName, $userId, $UserPw)) {
                header('Location: questions.php');
                exit;
            } else {
                $err = '登録に失敗しました。ユーザーIDとパスワードの組み合わせが既に登録されている可能性があります。';
            }
        } catch (PDOException $e) {
            $err = '接続エラーが発生しました。';
        }
    }
}

?>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>利用者登録画面</title>
    <link rel="stylesheet" href="./css/style.css">
    <link rel="stylesheet" href="各cssファイルパス">
</head>

<body>
    <?php include('./includes/header.php'); ?>

    <!--登録者入力画面-->
    <h1>利用者登録</h1>
    <form action="userAdd.php" method="POST">
        <div class="form-row">
            <label for="viewName">表示名</label>
            <input type="text" id="viewName" name="viewName" value="<?= htmlspecialchars($viewName ?? '', ENT_QUOTES, 'UTF-8') ?>">
        </div>

        <div class="form-row">
            <label for="userId">ユーザーID</label>
            <input type="text" id="userId" name="userId" value="<?= htmlspecialchars($userId ?? '', ENT_QUOTES, 'UTF-8') ?>">
        </div>

        <div class="form-row">
            <label for="pass">パスワード</label>
            <input type="password" id="pass" name="pass" value="">
        </div>

        <input type="hidden" name="page" value="<?= htmlspecialchars($page, ENT_QUOTES, 'UTF-8') ?>">

        <div class="btn-area">
            <div class="btn-row">
                <input type="submit" value="登録">

                <?php if ($err !== ''): ?>
                    <class="error-msg"><?= htmlspecialchars($err, ENT_QUOTES, 'UTF-8') ?>
                    <?php endif; ?>
            </div>
        </div>
    </form>

     <!--戻る操作-->
     <form action="index.php" method="GET">
        <input type="hidden" name="page" value="<?= htmlspecialchars($page, ENT_QUOTES, 'UTF-8') ?>">
        <div class="btn-area">
            <div class="btn-row">
                <input type="submit" value="戻る">
            </div>
        </div>
        </form>
      </div>
</body>

</html>
</body>