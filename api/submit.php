<?php
    include_once "db.php";
    $name = $_POST['name'];
    $email = $_POST['email'];
    $games = $_POST['games'];
    $good_or_nono = $_POST['good_or_nono'];
    $good_text = $_POST['good_text'];
    $pdo->exec("INSERT INTO `form` (`name`, `email`, `games`, `good_or_nono`, `good_text`) 
    VALUES ('$name', '$email', '$games', '$good_or_nono', '$good_text');");
    header("location:../form.php");