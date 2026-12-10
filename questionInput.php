<?php 
SESSION_Start();
include ('includes/function.php');   
$_SESSION['page'] = basename($_SERVER['SCRIPT_NAME']);
include('includes/function.php');
if (!isset($_SESSION['userId'])) {
header('Location: index.php') ;   
}  
$err = "";
$message = "";
$question = "";

// 登録ボタンが押された場合
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // 質問内容を取得
    $question = trim($_POST["question"] ?? "");

    // 空欄チェック
    if ($question === "") {
        $err = "質問を入力してください。";
    }

    // 文字数チェック
    elseif (mb_strlen($question) > 256) {
        $err = "質問は256文字以内で入力してください。";
    }

    // 入力チェック成功
    else {
        $message = "入力チェックが成功しました。";
    }
}
?>

<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>アイデア倉庫</title>

    <!-- CSS読み込み -->
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/questionInput.css">
</head>

<body>

    <!-- 共通ヘッダー -->
    <?php include('includes/header.php'); ?>

    <h2>質問を投稿する</h2>

    <!-- エラーメッセージ -->
    <?php if ($err !== ""): ?>
        <p style="color:red;">
            <?php echo htmlspecialchars($err, ENT_QUOTES, 'UTF-8'); ?>
        </p>
    <?php endif; ?>

    <!-- 成功メッセージ -->
    <?php if ($message !== ""): ?>
        <p style="color:green;">
            <?php echo htmlspecialchars($message, ENT_QUOTES, 'UTF-8'); ?>
        </p>
    <?php endif; ?>

    <!-- 質問入力フォーム -->
    <form action="questionInput.php" method="POST">

        <textarea
            name="question"
            rows="8"
            cols="50"
            maxlength="256"
            placeholder="質問を入力してください"
            required
        ><?php echo htmlspecialchars($question, ENT_QUOTES, 'UTF-8'); ?></textarea>

        <br><br>

        <button type="submit">登録</button>

    </form>

    <!-- 質問一覧に戻る -->
    <form action="questions.php" method="GET">
        <button type="submit">戻る</button>
    </form>

</body>
</html>
