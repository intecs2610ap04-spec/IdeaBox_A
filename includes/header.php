<nav>
    <a href="../questions.php">アイデア倉庫</a>
    <div>
        <?php if (basename($_SERVER['SCRIPT_NAME']) === 'questionInput.php'): ?>
            <form action="../questionInput.php" method="get">
                <input type="hidden" value="questionInput.php">
                <input type="submit" value="質問">
            </form>
        <?php endif; ?>
        <?php if (isset($_SESSION['id'])): ?>
            <form action="../index.php" method="post">
                <input type="submit" name="logout" value="ログアウト">
            </form>
        <?php endif; ?>
    </div>
</nav>