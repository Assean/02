<?php
    include_once "db.php";
    header("Content-Type: application/json;charset=UTF-8");
    
    $id = $_GET['id'] ?? '';
    
    if($id == ''){
        echo json_encode([
            "success" => false,
            "data" => "request query params not found"
        ]);    
        exit;
    }
    
    $user = $pdo->query("SELECT * FROM `users` WHERE `id` = '$id'")->fetch();

    if (!$user) {
        echo json_encode([
            "success" => false,
            "data" => "user not found"
        ]);    
        exit;
    }

    $user_id = $user['id'];
    $user_name = $user['username'];
    
    $data = [
        "requested" => [], 
        "padding"   => [], 
        "friend"    => []  
    ];
    
    $fetch_requested = $pdo->query("SELECT * FROM `friends` WHERE `send_user` = '$user_name' AND `status` = 'pending'")->fetchAll();
    foreach($fetch_requested as $row){
        $target_user = $pdo->query("SELECT * FROM `users` WHERE `username` = '{$row['you_user']}'")->fetch();
        if ($target_user) {
            $data["requested"][] = [
                "id" => (int)$target_user['id'],
                "username" => $target_user['username']
            ];
        }
    }

    $fetch_padding = $pdo->query("SELECT * FROM `friends` WHERE `you_user` = '$user_name' AND `status` = 'pending'")->fetchAll();
    foreach($fetch_padding as $row){
        $target_user = $pdo->query("SELECT * FROM `users` WHERE `username` = '{$row['send_user']}'")->fetch();
        if ($target_user) {
            $data["padding"][] = [
                "id" => (int)$target_user['id'],
                "username" => $target_user['username']
            ];
        }
    }

    $fetch_friends = $pdo->query("SELECT * FROM `friends` WHERE (`send_user` = '$user_name' OR `you_user` = '$user_name') AND `status` = 'friend'")->fetchAll();
    foreach($fetch_friends as $row){
        $target_username = ($row['send_user'] == $user_name) ? $row['you_user'] : $row['send_user'];
        
        $target_user = $pdo->query("SELECT * FROM `users` WHERE `username` = '$target_username'")->fetch();
        
        if ($target_user) {
            $data["friend"][] = [
                "id" => (int)$target_user['id'],
                "username" => $target_user['username']
            ];
        }
    }
    
    echo json_encode([
        "data" => $data
    ]);
?>