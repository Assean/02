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
       <?php $good_row=$pdo->query("SELECT COUNT(id) AS good FROM form WHERE good_or_nono = '好'")->fetch();
                $good=$good_row['good'];
                ?>
       <?php $nono_row=$pdo->query("SELECT COUNT(id) AS nono FROM form WHERE good_or_nono = '不好'")->fetch();
                $nono=$nono_row['nono'];
                $to = $good + $nono;
                $good_p = ($good / $to) *100;
                $nono_p = ($nono / $to) *100;
       ?>
       <div></div>
       <div></div>
       <div></div>
       <div></div>
       <div></div>
       <div></div>
    </div>
</body>
</html>