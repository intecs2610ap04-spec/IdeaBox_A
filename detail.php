<?php
include './includes/function.php';
session_start();
$_SESSION['userId']=1;
// $questionId = $_GET['questionId'];
$questionId = 1; // テスト用
$questionInfo = getQuestionById($questionId);
$answerInfo = getAnswersByQuestionId($questionId);
// echo '<pre>';
// var_dump($questionInfo);
// var_dump($answerInfo);
// echo '</pre>';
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
                <input type="hidden">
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
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
    
</body>
</html>