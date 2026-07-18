<?php 
// 1. 確保此檔案最上方沒有任何 HTML 結構或空白字元
include_once "inc/header.php"; 

// include_once "inc/header.php"; 

            $action = $_GET['action'] ?? '';

            // 如果是這兩種下載動作之一，才執行以下邏輯
            if ($action === 'json' || $action === 'csv') {
                ob_end_clean();
                $data = $pdo->query("SELECT * FROM `form`")->fetchAll(PDO::FETCH_ASSOC);
                
                // 加強
                header("Content-Disposition: attachment; filename=\"問卷回應.{$action}\"");
                // header("Content-Disposition: attachment; filename=\"問卷回應 . {$action}\"");
                if ($action === 'json') {
                    header('Content-Type: application/json; charset=utf-8');
                    echo json_encode($data);
                    
                } elseif ($action === 'csv') {
                    
                    header('Content-Type: text/csv; charset=utf-8');
                    $out = fopen('php://output', 'w');
                    fputcsv($out, ['id', '姓名', '電子郵件', '評價', '寶貴意見']); 
                    foreach ($data as $row) {
                        fputcsv($out, $row); 
                    }
                    fclose($out);
                }
                
                exit; // 結束腳本，避免輸出到後面的 HTML
            }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FunTech</title>
</head>
<body>
    <div id="admin">
        <button class="btn btn-info" onclick="location.href='admin.php'">基本設定</button>
        <button class="btn btn-info" onclick="location.href='admin_result.php'">問卷回應</button>
        <button class="btn btn-info" onclick="location.href='admin_imgtable.php'">統計圖表</button>
        <button class="btn btn-success" onclick="location.href='?action=csv'">下載 CSV</button>
        <button class="btn btn-warning text-white" onclick="location.href='?action=json'">下載 JSON</button>
        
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
            // 由於上方已 include 過 header.php，此處可正常使用 $pdo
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