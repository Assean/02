<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FunTech</title>
</head>
<body>
    <div id="admin">
       <?php include_once "inc/header.php"; ?> 
       <button class="btn btn-info" onclick="location.href='admin.php'">基本設定</button>
       <button class="btn btn-info" onclick="location.href='admin_result.php'">問卷回應</button>
       <button class="btn btn-info" onclick="location.href='admin_imgtable.php'">統計圖表</button>
       <h1>統計圖表</h1>
       
       <?php 
           // 取得 "好" 的數量
           $good_row = $pdo->query("SELECT COUNT(id) AS good FROM form WHERE good_or_nono = '好'")->fetch();
           $good = $good_row['good'];
       ?>
       <?php 
           // 取得 "不好" 的數量
           $nono_row = $pdo->query("SELECT COUNT(id) AS nono FROM form WHERE good_or_nono = '不好'")->fetch();
           $nono = $nono_row['nono'];
           
           $to = $good + $nono;
           
           // 修正邏輯：處理除以零的問題，且不中斷網頁渲染
           if($to == 0){
               $good_p = 0;
               $nono_p = 0;
           } else {
               $good_p = ($good / $to) * 100;
               $nono_p = ($nono / $to) * 100;
           }
       ?>
       
       <div class="row h-100">
            <div class="good w-75 col-4">
                <div>資料筆數:<?=$good?></div>
                <div style="height: <?=$good_p?>%;" class="bg-info"></div>
                <div>好</div>
            </div>
    
            <div  class="nono w-75 col-4">
                <div>資料筆數:<?=$nono?></div>
                <div style="height: <?=$nono_p?>%;" class="bg-info"></div>
                <div>不好</div>
            </div>
        </div>

    </div>
</body>
</html>