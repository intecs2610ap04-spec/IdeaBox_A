<?php
    include '../includes/function.php';
    session_start();  //セッション開始
    $page = "index.php";
    if(isset($_POST['name']) && isset($_POST['password'])){
         $_SESSION['id'] = 1;
         header('Location: ../questions.php');
         exit();
     }elseif(isset($_SESSION['error'])){
         echo '<p style="color:red;">'
             . $_SESSION['error']. '</p>';
         unset($_SESSION['error']);
     }


    // if(isUser($name, $password)==true){
    //     // ユーザーが存在したときの処理　すぐに画面遷移
    //     // questions.php→questionInput.php
    //     // answer.php→detail.php
    //     $page = $_GET['page'];
    //     exit();
    // }else{
    //     // 　ユーザーが存在しないときの処理　ログイン画面（index.php）を表示
    //     header('Location: index.php');
    // exit();
    // }


?>

<!-- if(isUser()==true){
    // ユーザーが存在したときの処理
    
    header('Location: questionInput.php');
    exit();

}else{
    // 　ユーザーが存在しない処理　ユーザー登録
    echo "ユーザーIDまたはパスワードに誤りがあります。";
    

}

?>  -->


<!-- <!doctype html>
<html lang="ja">
    <head>
        

        <title>アイデア倉庫</title>
        <link rel="stylesheet" href="../css/style.css">
        <style type="text/css">
            form{
                width: 100%;
                max-width:200px;
                padding: 15px;
                margin: auto;
                text-align: center;
            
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

            .login-btn{
                margin-top: 25px;
            }
            .new{
                margin-top: 25px;
            } -->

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
    <?php include('../includes/header.php'); ?>
    <main role="main" class="container" style="padding:60px 15px 0">
    <div>
        <form action="index.php" method="post">
        <div class="form-row">
            <label for="name">ユーザーID</label>
            <input type="text" id="name" name="name" class="form-control">
        </div>
        <div class="form-row">
            <label for="password">パスワード</label>
            <input type="password" id="password" name="password" class="form-control">
            <div class="button-area">
                <input type="submit" class="btn btn-primary" value="ログイン">
                <a href="../userAdd.php?page=<?php echo $page; ?>"class="btn btn-primary">新規登録</a>
            </div>
        </div>
        </form>
    </div>
    </main>
</body>