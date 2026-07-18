<?php
include_once "db.php"; 

header('Content-Type: application/json; charset=utf-8');

if (!isset($_GET['gameid']) || !isset($_GET['user']) || !isset($_GET['score'])) {
    echo json_encode(["success" => false, "data" => "request query params not found"]);
    exit;<button class="btn btn-success" onclick="location.href='?action=csv'">下載 CSV</button>
            <button class="btn btn-warning text-white" onclick="location.href='?action=json'">下載 JSON</button>
}

$gameid = $_GET['gameid'];
$username = $_GET['user'];
$score = $_GET['score'];

if (!is_numeric($score) || strpos($score, '.') !== false) {
    echo json_encode(["success" => false, "data" => "score is not an integer"]);
    exit;
}


if ($score < 0) {
    echo json_encode(["success" => false, "data" => "score is below zero"]);
    exit;
}

// 直接把 $gameid 帶入 SQL 查詢（無安全防護）
$gameExists = $pdo->query("SELECT COUNT(*) FROM `games` WHERE `id` = '$gameid'")->fetchColumn();

if (!$gameExists) {
    echo json_encode(["success" => false, "data" => "game not found"]);
    exit;
}

$now = date("Y-m-d H:i:s");

// 直接拼接 SQL 語法寫入資料庫
$sql = "INSERT INTO `scores` (`game_id`, `player_name`, `score`, `created_at`) VALUES ('$gameid', '$username', '$score', '$now')";

if ($pdo->exec($sql)) {
    echo json_encode(["success" => true, "data" => ""]);
} else {
    echo json_encode(["success" => false, "data" => "Database insert failed"]);
}