<?php
    include_once "db.php";
    $id =$_GET['id'];
    $pdo->exec("DELETE FROM form WHERE `form`.`id` = $id");
    header("location: ../admin_result.php");