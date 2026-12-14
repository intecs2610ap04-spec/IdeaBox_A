<?php
session_start();

// 直接アクセスされた場合は質問一覧画面へ遷移
if (!isset($_GET['questionId']) && !isset($_POST['questionId'])) {
  header('Location: questions.php');
  exit();
}

$_SESSION['page'] = basename($_SERVER['SCRIPT_NAME']) . '?questionId=' . ($_GET["questionId"] ?? $_POST["questionId"] ?? "");

include('includes/function.php');

if (!isset($_SESSION['userId'])) {
    header('Location: index.php');
    exit();
}

$err = "";
$questionText = "";

// 質問IDを取得
$questionId = $_POST["questionId"] ?? $_GET["questionId"] ?? "";

// 初回表示時に質問内容を取得
if ($_SERVER["REQUEST_METHOD"] !== "POST" && $questionId !== "") {

    $questionData = getQuestionById($questionId);

    if ($questionData) {
        $questionText = $questionData['question'];
    } else {
        $err = "質問が見つかりません。";
    }
}

// 編集ボタンが押された場合
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // 質問内容を取得
    $questionText = trim($_POST["questionText"] ?? "");

    // 質問IDチェック
    if ($questionId === "" || !ctype_digit((string)$questionId)) {
        $err = "質問IDが取得できません。";
    }

    // 空欄チェック
    elseif ($questionText === "") {
        $err = "質問を入力してください。";
    }

    // 文字数チェック
    elseif (mb_strlen($questionText) > 256) {
        $err = "質問は256文字以内で入力してください。";
    }

    // 入力チェック成功
    else {

        if (updateQuestion((int)$questionId, htmlspecialchars($questionText, ENT_QUOTES, 'UTF-8'))) {

            header('Location: detail.php?questionId=' . $questionId);
            exit();

        } else {
            $err = "質問の編集に失敗しました。";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>アイデア倉庫｜質問編集</title>

    <!-- CSS読み込み -->
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/questionEdit.css">
</head>

<body>

    <!-- 共通ヘッダー -->
    <?php include('includes/header.php'); ?>

    <h2 class="title">質問を編集する</h2>

    <!-- エラーメッセージ -->
    <?php if ($err !== ""): ?>
        <p class="error-message">
            <?php echo htmlspecialchars($err, ENT_QUOTES, 'UTF-8'); ?>
        </p>
    <?php endif; ?>

    <!-- 質問編集フォーム -->
    <form class="question-form" action="questionEdit.php" method="POST">

        <input
            type="hidden"
            name="questionId"
            value="<?php echo htmlspecialchars($questionId, ENT_QUOTES, 'UTF-8'); ?>"
        >

        <textarea
            class="question-textarea"
            name="questionText"
            rows="8"
            cols="50"
            maxlength="256"
            placeholder="質問を入力してください"
            required
        ><?php echo htmlspecialchars($questionText, ENT_QUOTES, 'UTF-8'); ?></textarea>

        <br><br>

        <button class="question-button" type="submit">
            編集
        </button>

    </form>

    <!-- 詳細画面に戻る -->
    <form class="question-form" action="detail.php" method="GET">

        <input
            type="hidden"
            name="questionId"
            value="<?php echo nl2br(htmlspecialchars($questionId, ENT_QUOTES, 'UTF-8')); ?>"
        >

        <button class="question-button back-button" type="submit">
            戻る
        </button>

    </form>

</body>
</html>
