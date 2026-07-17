<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FunTech</title>
</head>
<body>
    <div id="profile-page">
       <?php 
            include_once "inc/header.php";
            $user = $pdo->query("SELECT * FROM `users` WHERE `username` = '{$_SESSION['user']}'")->fetch();
            if($_SERVER['REQUEST_METHOD'] === "POST"){
                if($_FILES['header']['tmp_name']){
                    $ext = ['image/jpeg'=>'.jpg','image/png'=>'.png','image/gif'=>'.gif']
                    [(new finfo(FILEINFO_MIME_TYPE))->file($_FILES['header']['tmp_name'])] ?? '.jpg';
                    $filename = $_SESSION['user'] . "_1" . $ext;
                    $ok = move_uploaded_file($_FILES['header']['tmp_name'],"./assets/img/profile/$filename");
                    if($ok){
                        $pdo->exec("UPDATE `users` SET `img` = '$filename' WHERE `username`= '{$_SESSION['user']}'");
                        echo "<script>location='profile.php'</script>";
                        exit();
                    } else {
                        echo "<script>alert('頭像上傳處理失敗');</script>";
                    }
                    // echo $filename;
                    // 尚未完成頭像實作
                }
                if(isset($_POST['bio'])){
                    $bio = $_POST['bio'];
                    $pdo->query("UPDATE `users` SET `bio` = '$bio'  WHERE `users`.`username` = '{$_SESSION['user']}'");
                    echo "<script>location.href='./profile.php'</script>";
                }else{
                    echo "<script>alert('簡介更新失敗');</script>";
                }
            }
            // print_r($_SERVER);
       ?> 
       <section class="profile-header m-5">
        <form method="post" enctype="multipart/form-data">
            <label for="file">
                <input type="file" name="header" id="file" class="d-none" onchange="this.form.submit()">
                <img src="./assets/img/profile/<?=$user['img']?>" width="100" height="120" class="profile-avatar">
            </label>
        </form>    
            <div class="profile-username"><?= $_SESSION['user'] ?></div>
            <div class="profile-bio">
                <form method="post" enctype="multipart/form-data">
                    <textarea name="bio" id="bio" cols="30" rows="10" class="profile-bio-input form-control w-25" readonly><?=$user['bio']?></textarea>
                </form>
            </div>
       </section>
        <a href="./add_article.php" class="new-post-link m-5 btn btn-info">發表文章</a>
        <section class="profile-articles">
            <?php
            $articles = $pdo->query("SELECT * FROM `articles` WHERE `WP` = '{$_SESSION['user']}'")->fetchAll();
            if(count($articles) < 1){ ?>
                <div class="empty-articles-message">目前尚無文章</div>
            <?php }else{
            foreach($articles as $article){
            ?>
            <div class="article-item border m-3 p-3">
                <div class="article-title">文章標題:<?=$article['title']?></div>
                <time class="article-date">發布日期:<?=$article['date']?></time>
                <a href="./article.php?id=<?=$article['id']?>" class="article-readmore">閱讀更多</a>
            </div>
            <?php }} ?>
        </section>
    </div>
    <script>
        const $bio = $('#bio');
        $bio.on('click',()=>$bio.prop('readonly',false));
        $bio.on('keydown',(e)=>{
            if(e.key === 'Enter') e.preventDefault();
            e.key === 'Enter' ? $bio.closest('form').submit() : null;
        });
    </script>
</body>
</html>