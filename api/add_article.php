<?php
    include_once "db.php";
    $title = $_POST['title'];
    $content = $_POST['content'];
    $pdo->exec("INSERT INTO `articles` (`title`, `content`, `date`, `WP`) VALUES ('$title', '$content', '2026/07/14', '{$_SESSION['user']}')");
    $fetch = $pdo->query("SELECT * FROM `articles` WHERE `id` ORDER BY `id` DESC")->fetch()[0];
    header("location:../article.php?id=$fetch");