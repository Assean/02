<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FunTech</title>
</head>
<body>
    <div id="friends-page">
       <?php include_once "inc/header.php"; ?> 
       <!-- 搜尋 -->
       <div class="friend-search-section m-5">
            <!-- 表單(搜尋使用者) -->
            <form action="./api/friend_search.php" method="post" class="friend-search-form">
                <input type="text" class="search-input form-control w-25" name="key">
                <button class="search-result-list m-2 btn btn-info">搜尋</button>
            </form>
            <!-- 回傳foreach -->
            <div class="search-result-list">
                <?php
                    $results = $_SESSION['key'] ?? '';
                    if($results == ''){
                        echo "尚未搜尋";
                        // $result = '';
                    }else{
                    foreach($results as $result){
                ?>
                <div class="search-result-item border m-3 p-3">
                    <div class="result-username"><?=$result['username']?></div>
                    <a href="./friend-page.php?username=<?=$result['username']?>" class="view-profile-link">前往個人頁面</a>
                </div>
                <?php }} ?>
            </div>
       </div>

       <!-- 好友 -->
       <div class="friend-list-section m-5">
            <div class="section-title h1 d-flex justify-content-center">好友列表</div>
            <?php
                $friends = $pdo->query("SELECT * FROM `friends` WHERE (`send_user` = '{$_SESSION['user']}' OR `you_user` = '{$_SESSION['user']}') AND `status` = 'friend'")->fetchAll();
                foreach($friends as $friend){
                if($friend['send_user'] == $_SESSION['user']){
                    $you_user = $friend['you_user'];
                }else{
                    $you_user = $friend['send_user'];
                }
                $friend_img = $pdo->query("SELECT * FROM `users` WHERE `username` = '$you_user'")->fetch();
            ?>

            <div class="friend-item">
                <img src="./assets/img/profile/<?=$friend_img['img']?>" width="100" height="110" class="friend-avatar">
                <div class="friend-name">
                    <a href="./friend-page.php?username=<?=$you_user?>"><?=$you_user?></a>
                </div>
            </div>
            <?php } ?>
       </div>

       <!-- 我收到 -->
       <div class="incoming-requests-section m-5">
            <div class="section-title" class="title h1 d-flex justify-content-center">收到的好友申請</div>
            <?php
                $requests = $pdo->query("SELECT * FROM `friends` WHERE `you_user` = '{$_SESSION['user']}' AND `status` = 'pending'")->fetchAll();
                foreach($requests as $request){
                $requests_img = $pdo->query("SELECT * FROM `users` WHERE `username` = '{$request['send_user']}'")->fetch();
            ?>
            <div class="request-item">
                <img src="./assets/img/profile/<?=$requests_img['img']?>" width="100" height="110" class="request-avatar">
                <div class="request-username">
                    <a href="./friend-page.php?username=<?=$request['send_user']?>"><?=$request['send_user']?></a>
                </div>
                <button class="accept-request-button btn btn-success" onclick="location.href='./api/friend_yes.php?send_user=<?=$request['send_user']?>&you_user=<?=$request['you_user']?>&status=<?=$request['status']?>'">接受</button>
                <button class="reject-request-button btn btn-danger" onclick="location.href='./api/friend_no.php?send_user=<?=$request['send_user']?>&you_user=<?=$request['you_user']?>&status=<?=$request['status']?>'">拒絕</button>
            </div>
            <?php } ?>
       </div>

       <!-- 我發送 -->
       <div class="sent-requests-section m-5">
            <div class="sent-requests-section">
                <div class="section-title" class="title h1 d-flex justify-content-center">發送的好友申請</div>
                <?php
                    $requests_2 = $pdo->query("SELECT * FROM `friends` WHERE `send_user` = '{$_SESSION['user']}' AND `status` = 'pending'")->fetchAll();
                    foreach($requests_2 as $request_2){
                    $requests_img_2 = $pdo->query("SELECT * FROM `users` WHERE `username` = '{$request_2['you_user']}'")->fetch();
                ?>
                <div class="requests-item">
                    <img src="./assets/img/profile/<?=$requests_img_2['img']?>" width="100" height="110" class="requests-avatar">
                    <div class="requests-username">
                        <a href="./friend-page.php?username=<?=$request_2['you_user']?>"><?=$request_2['you_user']?></a>
                    </div>
                    <button class="cancel-request-button btn btn-danger" onclick="location.href='./api/friend_not.php?send_user=<?=$request_2['send_user']?>&you_user=<?=$request_2['you_user']?>&status=<?=$request_2['status']?>'">取消</button>
                </div>
                <?php } ?>
            </div>
       </div>

    </div>
</body>
</html>