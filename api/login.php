<?php
    include_once "db.php";
    $username = $_POST['username'];
    $password = $_POST['password'];
    $check_user = $pdo->query("SELECT * FROM `users` WHERE `username` = '$username'")->fetch();
    $check_password = $pdo->query("SELECT * FROM `users` WHERE `password` = '$password'")->fetch();
    
        if($check_user > 1){
            if($check_password > 1){
                $_SESSION['user'] = $username;
                echo "
                <script>
                    location.href='../profile.php';
                </script>
                ";
            }else{
                echo "
                <script>
                    alert('帳號密碼錯誤');
                    location.href='../login.php';
                </script>
                ";
            }
        }else{
            echo "
                <script>
                    alert('帳號密碼錯誤');
                    location.href='../login.php';
                </script>
                ";
        }       
    