<?php
$page = basename($_SERVER['SCRIPT_NAME']);
if (isset($_GET['questionId'])) {
    // 現在のURL＋questionIdを格納
    $page .= '?questionId=' . rawurlencode($_GET['questionId']);
}
?>
<nav>
    <a href="questions.php"><h1>アイデア倉庫</h1></a>
    <div>
        <?php if (isset($_SESSION['userId'])): ?>
            <span>
                <?php
                // echo $_SESSION['userId'];
                echo $_SESSION['name'].' さん';
                ?>
            </span>
        <?php else: ?>
            <!-- <span>ゲスト さん</span> -->
        <?php endif; ?>
        <?php if (basename($_SERVER['SCRIPT_NAME']) === 'questions.php'): ?>
            <form action="questionInput.php" method="get">
                <input type="hidden" value="questionInput.php">
                <input type="submit" value="質問">
            </form>
        <?php endif; ?>
        <?php if (isset($_SESSION['userId'])): ?>
            <?php if (basename($_SERVER['SCRIPT_NAME']) !== 'userUpdate.php'): ?>
                <form action="userUpdate.php">
                    <input type="hidden" name="page" value="<?= $page ?>">
                    <input type="submit" value="利用者情報更新">
                </form>
            <?php endif; ?>
            <form action="logout.php" method="post" onsubmit="return confirm('ログアウトしますか？');">
                <input type="submit" name="logout" value="ログアウト">
            </form>
        <?php else: ?>
            <?php if (basename($_SERVER['SCRIPT_NAME']) !== 'index.php'): ?>
                <form action="index.php" method="get">
                    <input type="hidden" name="page" value="<?= $page ?>">
                    <input type="submit" value="ログイン">
                </form>
            <?php endif; ?>
        <?php endif; ?>
    </div>
</nav>