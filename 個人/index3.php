<?php
    include 'includes/function.php';
    session_start();  //セッション開始
    $page = "index.php";
    // $page = $_GET['page'];

    if(isset($_GET['page'])){
        $page = $_GET['page'];
    }
    $err = "";

    $userId = $_POST['userId'];
    $userPw = $_POST['userPw'];

    if(isUser($userId, $userPw)==true){
        $page = $_GET['page'];
        exit();
    }else{
        $err = "ユーザーIDまたはパスワードが違います。";
    }
?>

<!doctype html>
<html lang="ja">
<head>
    <title>アイデア倉庫</title>
    <link rel="stylesheet" HREF="https://stackpath.bootstrapcdn.com/bootstrap/4.5.0/css/bootstrap.min.css">
    <style type="text/css">
    form{
        width: 100%;
        max-width:600px;
        padding: 15px;
        margin-right: auto;
    }
    #name {
        margin-bottom: -1px;
        border-bottom-right-radius: 0;
        border-bottom-left-radius: 0;
    }
    #password {
        margin-bottom: -1px;
        border-top-right-radius: 0;
        border-top-left-radius: 0;
    }
    .form-row{
        display:flex;
            /* 横並びに表示 */
        align-items:flex-stgart;
        margin-bottom:10px;
    }
    .form-row label{
        width:80px; 
        margin-right:20px;
    }
    .form-row input.form-control{
        width:150px;;
    }

    .button-area{
        display:flex;
        flex-direction:column;
        margin-left:15px;
        margin-top:0;
    }
    .button-area .btn{
    width:100px;
    height:38px;
    margin-bottom:5px;
    }

</style>
</head>
<body>
    <?php include('includes/header.php'); ?>
    <main role="main" class="container" style="padding:60px 15px 0">
        <div>
            <form action="index.php" method="post">
                <div class="form-row">
                    <label for="name">ユーザーID</label>
                    <input type="text" id="name" name="userId" class="form-control">
                </div>
                <div class="form-row">
                    <label for="password">パスワード</label>
                    <input type="password" id="password" name="userPw" class="form-control">
                    <div class="button-area">
                        <input type="submit" class="btn btn-primary" value="ログイン">
                    </div>
                </div>
            </form>
            <form action="userAdd.php" method="GET">
                <input type="hidden" name="page" value="index.php">
                <a href="userAdd.php?page=<?php echo $page; ?>"class="btn btn-primary">新規登録</a>
            </form>
        </div>
    </main>
</body>