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
            $username = $_GET['username'];
            $user = $pdo->query("SELECT * FROM `users` WHERE `username` = '$username'")->fetch();
        ?> 
        <div class="profile-header">
            <div class="profile-username">使用者名稱:<?=$user['username']?></div>
            <img src="./assets/img/profile/<?=$user['img']?>" alt="" class="profile-avatar">
            <div class="profile-bio">簡介:<?=$user['bio']?></div>
        </div>
    </div>
    <div class="profile-content">
    <section class="articles m-5">
        <?php
        $articles = $pdo->query("SELECT * FROM `articles` WHERE `WP` = '$username'")->fetchAll();
        if(count($articles) < 1){ ?>
            <div class="empty-articles-message">目前尚無文章</div>
        <?php }else{
        foreach($articles as $article){
        ?>
        <article class="article-item border p-2 m-4">
            <div class="article-title m-1">文章標題:<?=$article['title']?></div>
            <time class="article-date m-1">發布日期:<?=$article['date']?></time>
            <div class="article-excerpt m-1">文章摘要:<?=mb_substr($article['content'],0,10)?></div>
            <a href="./article.php?id=<?=$article['id']?>" class="article-readmore m-1 d-flex justify-content-end">閱讀更多</a>
        </article>
        <?php }} ?>
    </section>

    <div class="profile-friend-actions">
        <?php
            $friend_table = $pdo->query("SELECT * FROM `friends` WHERE 
            ((`send_user` = '{$_SESSION['user']}' AND `you_user` = '$username')
            OR
            (`send_user` = '$username' AND `you_user` = '{$_SESSION['user']}'))
            AND
            `status` = 'friend'
            ")->fetch();
            $not_add_friend = $pdo->query("SELECT * FROM ``")->fetch();
            if($friend_table > 1){ ?>
                    <button class="reject-request-button btn btn-danger" onclick="location.href='./api/friend_del.php?send_user=>&you_user=&status='">移除好友</button>
                <?php }elseif(){ ?>
                <?php }else{ ?>
                    <button class="reject-request-button btn btn-info" onclick="location.href='./api/friend_add.php?send_user=<?=$_SESSION['user']?>&you_user=<?=$username?>'">申請好友</button>
                <?php } ?>
            </div>

    </div>

</body>
</html>