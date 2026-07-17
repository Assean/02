<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FunTech</title>
</head>
<body>
    <div id="game-play">
       <?php include_once "inc/header.php"; ?> 
       <div class="current-game-title">
            <?php
                $id = $_GET['id'];
                if($id == 1){
                    echo "數字挑戰";
                }elseif($id == 2){
                    echo "記憶挑戰";
                }elseif($id == 3){
                    echo "反應力測試";
                }elseif($id == 4){
                    echo "打地鼠";    
                }else{
                    echo "滑動拼圖";
                }
            ?>
       </div>
       <section class="game-area">
            <?php if($id == 1){ ?>
                <iframe src="./assets/games/1/" width="500" height="500" frameborder="0" class="game-frame"></iframe>               
            <?php }elseif($id == 2){ ?>
                <iframe src="./assets/games/2/" width="500" height="500" frameborder="0" class="game-frame"></iframe>                   
            <?php }elseif($id == 3){ ?>
                <iframe src="./assets/games/3/" width="500" height="500" frameborder="0" class="game-frame"></iframe>
            <?php }elseif($id == 4){ ?>
                <iframe src="./assets/games/4/" width="500" height="500" frameborder="0" class="game-frame"></iframe>
            <?php }else{ ?>
                <iframe src="./assets/games/5/" width="500" height="500" frameborder="0" class="game-frame"></iframe>    
            <?php } ?>
       </section>
       <aside class="game-leaderboard">
            <div class="leaderboard-title"></div>
            <?php if($id == 1){ 
                    $api_url = "http://localhost/competition/56J17_N/web02_20260714/assets/games/$id/api/pull_score.php";
            ?>
            <div class="leaderboard-item">
                <div class="player-rank">
                    
                </div>
            </div>         
            <?php }elseif($id == 2){ 
                    $api_url = "http://localhost/competition/56J17_N/web02_20260714/assets/games/$id/api/pull_score.php";
            ?>
            <div class="leaderboard-item">
                <div class="player-rank">
                    
                </div>
            </div>
            <?php }elseif($id == 3){
                    $api_url = "http://localhost/competition/56J17_N/web02_20260714/assets/games/$id/api/pull_score.php";
            ?>
            <div class="leaderboard-item">
                <div class="player-rank">
                    
                </div>
            </div>    
            <?php }elseif($id == 4){ 
                    $api_url = "http://localhost/competition/56J17_N/web02_20260714/assets/games/$id/api/pull_score.php";
            ?>
            <div class="leaderboard-item">
                <div class="player-rank">
                    
                </div>
            </div>
            <?php }else{ 
                    $api_url = "http://localhost/competition/56J17_N/web02_20260714/assets/games/$id/api/pull_score.php";
            ?>
            <div class="leaderboard-item">
                <div class="player-rank">
                    
                </div>
            </div>
            <?php } ?>
       </aside>
    </div>
</body>
</html>