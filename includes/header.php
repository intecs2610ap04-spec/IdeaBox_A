<?php
    // if(isset($_POST['logout'])) {
    //     // ログアウトボタンクリック時
    //     unset($_SESSION['userId']);
    // }
    // header('Location: login.php');
?>
<nav>
    <a href="../questions.php"><h1>アイデア倉庫</h1></a>
    <div>
        <?php if (basename($_SERVER['SCRIPT_NAME']) === 'questions.php'): ?>
            <form action="../questionInput.php" method="get">
                <input type="hidden" value="questionInput.php">
                <input type="submit" value="質問">
            </form>
        <?php endif; ?>
        <?php if (isset($_SESSION['userId'])): ?>
            <form action="../index.php" method="post">
                <input type="submit" name="logout" value="ログアウト">
            </form>
        <?php endif; ?>
    </div>
</nav>