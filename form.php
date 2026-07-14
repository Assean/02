<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>form</title>
</head>
<body>
    <form action="./api/submit.php" method="post">
        <label for="">姓名</label>
        <input type="text" name="name" required>
        <label for="">信箱</label>
        <input type="text" name="email" required>
        <label for="">遊戲</label>
        <select name="games" id="" required>
            <option value="數字挑戰">數字挑戰</option>
            <option value="記憶挑戰">記憶挑戰</option>
            <option value="反應力測試">反應力測試</option>
            <option value="打地鼠">打地鼠</option>
            <option value="滑動拼圖">滑動拼圖</option>
        </select>
        <label for="">評價</label>
        <select name="good_or_nono" id="" required>
            <option value="好">好</option>
            <option value="不好">不好</option>
        </select>
        <label for="">寶貴意見</label>
        <textarea name="good_text" id="" cols="30" rows="10"></textarea>
        <button>送出</button>
    </form>
</body>
</html>