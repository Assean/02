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
       <h1>問卷回應</h1>
       <table>
            <tr>
                <td>姓名</td>
                <td>電子郵件</td>
                <td>遊戲</td>
                <td>評價</td>
                <td>寶貴意見</td>
                <td>操作</td>
            </tr>
            <?php
            $results = $pdo->query("SELECT * FROM `form`")->fetchAll();
                foreach($results as $result){
            ?>
            <tr>
                <td><?=$result['name']?></td>
                <td><?=$result['email']?></td>
                <td><?=$result['games']?></td>
                <td><?=$result['good_or_nono']?></td>
                <td><?=$result['good_text']?></td>
                <td><button onclick="location.href='./api/del.php?id=<?=$result['id']?>'">刪除</button></td>
            </tr>
            <?php } ?>
       </table>
    </div>
</body>
</html>