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
                <iframe src="./assets/games/<?=$id?>/" width="500" height="500" frameborder="0" class="game-frame"></iframe>               
       </section>
       <aside class="game-leaderboard">
            <div class="leaderboard-title"></div>
            <?php  
                $api_url = "http://localhost/competition/56J17_N/web02_20260714/assets/games/$id/api/pull_score.php";
                $scores = json_decode(@file_get_contents($api_url),true);
                if(!$scores){
            ?>
            <div class="h1 null-soc">目前尚無分數</div>
            <?php }else{ ?>
            <table border>
            <div class="leaderboard-item">
                <div class="player-rank">
                        <tr>
                            <td>名次</td>
                            <td>玩家</td>
                            <td>分數</td>
                        </tr>
                    </div>
                </div>


                <?php $num = 1;foreach($scores as $score){ ?>
                <div class="leaderboard-item">
                    <div class="player-rank">
                        <tr>
                            <td><?=$num++   ?></td>
                            <td><?=$score['玩家名稱']?></td>
                            <td><?=$score['分數']?></td>
                        </tr>
                    </div>
                </div>
                <?php } ?>

            </table>
            <?php } ?>
       </aside>
    </div>
</body>
</html>