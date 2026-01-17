<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Form POST</title>
</head>
<body>

<h2>Đăng ký (POST)</h2>

<form method="post" action="">
    <input type="text" name="name" placeholder="Tên" required><br><br>
    <input type="password" name="password" placeholder="Mật khẩu" required><br><br>
    <button type="submit">Đăng ký</button>
</form>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    echo "<p>Đã nhận thông tin của <strong>$name</strong></p>";
}
?>

</body>
</html>
