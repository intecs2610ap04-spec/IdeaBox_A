<?php
include './includes/function.php';
session_start();

// 直接アクセスされた場合は質問一覧画面へ遷移
if (!isset($_GET['questionId']) && !isset($_POST['questionId'])) {
    header('Location: questions.php');
    exit();
}

$userId = $_SESSION['userId'] ?? 0;
$questionId = $_GET['questionId'];
$questionInfo = getQuestionById($questionId);
$answerInfo = getAnswers($questionId);

// POST送信時
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $answerId = $_POST['answerId'];
    if (deleteAnswer($answerId)) {
        // リダイレクト
        header('Location: detail.php?questionId=' . $questionId);
        exit();
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>アイデア倉庫|質問詳細</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/detail.css">
</head>

<body>
    <?php include 'includes/header.php'; ?>
    <div class="container detail-container">
        <h2>質問</h2>
        <div class="question-area">
            <h3><?= nl2br(htmlspecialchars($questionInfo['name'], ENT_QUOTES, 'UTF-8')) ?></h3>
            <p><?= nl2br(htmlspecialchars($questionInfo['question'], ENT_QUOTES, 'UTF-8')) ?></p>
            <p><?= $questionInfo['date'] ?></p>
            <div class="submit-area">
                <form action="answer.php" method="get">
                    <input type="hidden" name="questionId" value="<?= $questionInfo['id'] ?>">
                    <input type="hidden" name="page" value="answer.php">
                    <input type="submit" name="answer" value="回答">
                </form>
                <form action="questionEdit.php" method="get">
                    <input type="hidden" name="questionId" value="<?= $questionInfo['id'] ?>">
                    <?php if (!$answerInfo && $userId === $questionInfo['userId']): ?>
                        <input type="submit" name="edit" value="編集">
                    <?php endif; ?>
                </form>
            </div>
        </div>
        <?php if (!empty($answerInfo)): ?>
            <div class="answers-area">
                <h2>回答</h2>
                <?php foreach ($answerInfo as $index): ?>
                    <div class="answer-area">
                        <h3><?= nl2br(htmlspecialchars($index['name'], ENT_QUOTES, 'UTF-8')) ?></h3>
                        <p><?= nl2br(htmlspecialchars($index['answer'], ENT_QUOTES, 'UTF-8')) ?></p>
                        <p><?= $index['date'] ?></p>
                        <form action="<?= 'detail.php?questionId=' . $questionId ?>" method="post">
                            <input type="hidden" name="answerId" value="<?= $index['id'] ?>">
                            <?php if ($userId === $index['userId']): ?>
                                <input type="submit" name="delete" value="削除">
                            <?php endif; ?>
                        </form>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
        <form action="questions.php" method="get">
            <input type="submit" value="戻る">
        </form>
    </div>

    <?php
    // echo '<pre>';
    // echo 'Session[userId] = ' . $userId . '<br>';
    // echo '<br>';
    // var_dump($questionInfo);
    // echo '<br>';
    // var_dump($answerInfo);
    // echo '</pre>';
    ?>
</body>

</html>