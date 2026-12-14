<?php
session_start();
$_SESSION['page'] = basename($_SERVER['SCRIPT_NAME']);
include('includes/function.php');

if (!isset($_SESSION['userId'])) {
    header('Location: index.php');
    exit();
}

$err = "";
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
        if (addQuestion($_SESSION['userId'], $question)) {
            header('Location: questions.php');
            exit();
        } else {
            $err = "質問の登録に失敗しました。";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>アイデア倉庫｜質問入力</title>

    <!-- CSS読み込み -->
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/questionInput.css">
</head>

<body>

    <!-- 共通ヘッダー -->
    <?php include('includes/header.php'); ?>

    <h2 class="title">質問を投稿する</h2>

    <!-- エラーメッセージ -->
    <?php if ($err !== ""): ?>
        <p class="error-message">
            <?php echo nl2br(htmlspecialchars($err, ENT_QUOTES, 'UTF-8')); ?>
        </p>
    <?php endif; ?>

    <!-- 質問入力フォーム -->
    <form class="question-form" action="questionInput.php" method="POST">

        <textarea
            class="question-textarea"
            name="question"
            rows="8"
            cols="50"
            maxlength="256"
            placeholder="質問を入力してください"
            required
        ><?php echo nl2br(htmlspecialchars($question, ENT_QUOTES, 'UTF-8')); ?></textarea>

        <br><br>

        <button class="question-button" type="submit">
            登録
        </button>

    </form>

    <!-- 質問一覧に戻る -->
    <form class="question-form" action="questions.php" method="GET">
        <button class="question-button back-button" type="submit">
            戻る
        </button>
    </form>

</body>
</html>

