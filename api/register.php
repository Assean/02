<?php
    include_once "db.php";
    $username = $_POST['username'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $password_confirm = $_POST['password_confirm'];
    $check_user = $pdo->query("SELECT * FROM `users` WHERE `username` = '$username'")->fetch();
    if($password == $password_confirm){
        if($check_user < 1){
            $pdo->exec("INSERT INTO `users` (`username`, `email`, `password`) VALUES ('$username', '$email', '$password')");
            echo "
                <script>
                    location.href='../login.php';
                </script>
                ";
        }else{
            echo "
                <script>
                    alert('帳號已存在');
                    location.href='../register.php';
                </script>
                ";
        }
    }else{
        echo "
        <script>
            alert('密碼不一致');
            </script>
            ";
            // location.href='../register.php';
        if($check_user < 1){
            echo "
                <script>
                    location.href='../register.php';
                </script>
                ";
        }else{
            echo "
                <script>
                    alert('帳號已存在');
                    location.href='../register.php';
                </script>
                ";
        }       
    }