<?php
include './includes/function.php';
session_start();
// $_SESSION['userId']=1;
$questionId = $_GET['questionId'];
// $questionId = 1; // テスト用
$questionInfo = getQuestionById($questionId);
$answerInfo = getAnswersByQuestionId($questionId);

// POST送信時
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $answerId = $_POST['answerId'];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>質問詳細画面</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/detail.css">
</head>
<body>
    <?php include 'includes/header.php'; ?>
    <div class="container detail-container">
        <h2>質問</h2>
        <div class="question">
            <h3><?php echo $questionInfo['name']; ?></h3>
            <p><?php echo $questionInfo['question']; ?></p>
            <p><?php echo $questionInfo['date']; ?></p>
            <form action="answer.php" method="get">
                <input type="hidden" name="questionId" value="<?php $questionInfo['id']; ?>">
                <input type="hidden" name="page" value="answer.php">
                <input type="submit" name="answer" value="回答">
            </form>
            <form action="questionEdit.php" method="get">
                <input type="hidden" name="questionId" value="<?php $questionInfo['id']; ?>">
                <?php if (!$answerInfo): ?>
                <input type="submit" name="edit" value="編集">
                <?php endif; ?>
            </form>
        </div>
        <div class="answers">
            <h2>回答</h2>
            <?php if (!empty($answerInfo)): ?>
                <?php foreach($answerInfo as $index): ?>
                    <div class="answer">
                        <h3><?php echo $index['name']; ?></h3>
                        <p><?php echo $index['answer']; ?></p>
                        <p><?php echo $index['date']; ?></p>
                        <form action="detail.php" method="post">
                            <input type="hidden" name="answerId" value="<?php $index['id'] ?>">
                            <?php if ($_SESSION['userId'] === $index['userId']): ?>
                            <input type="submit" name="delete" value="削除">
                            <?php endif; ?>
                        </form>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
    
    <?php
    echo '<pre>';
    echo 'Session[userId] = '.$_SESSION['userId'].'<br>';
    var_dump($questionInfo);
    var_dump($answerInfo);
    echo '</pre>';
    ?>
</body>
</html>