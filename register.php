<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FunTech</title>
</head>
<body>
    <div id="register">
       <?php include_once "inc/header.php"; ?> 
       <form action="./api/register.php" method="post" class="register-form m-5">
            <div class="username m-2">
                <label for="username">帳號</label>
                <input type="username" name="username" class="username-input form-control w-25">
            </div>
            <div class="email m-2">
                <label for="email">電子郵件</label>
                <input type="email" name="email" class="email-input form-control w-25">
            </div>
            <div class="password m-2">
                <label for="password">密碼</label>
                <input type="password" name="password" class="password-input form-control w-25">
            </div>
            <div class="password m-2">
                <label for="password-confirm">確認密碼</label>
                <input type="password" name="password_confirm" class="password-confirm-input form-control w-25">
            </div>
            <button class="register-submit-button w-25 btn btn-info m-2">送出</button>
       </form>
    </div>
</body>
</html>