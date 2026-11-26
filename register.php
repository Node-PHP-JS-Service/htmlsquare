<?php
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = $_POST["name"];
    $password = $_POST["password"];
}
?>
<!DOCTYPE html>
<html>
    <head>
        <meta charset="utf-8">
        <title>アカウント登録</title>
    </head>
    <body>
        <h1>アカウント登録</h1>
        <form method="post">
            <label>ユーザーネーム：<input type="text" name="name"></label>
            <label>パスワード：<input type="password" name="password"></label>
            <button type="submit">登録</button>
        </form>
    </body>
</html>