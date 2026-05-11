<?php include('config.php');
if(isset($_POST['register'])){
    $user = $_POST['username'];
    $pass = password_hash($_POST['password'], PASSWORD_DEFAULT);
    mysqli_query($conn, "INSERT INTO users (username, password) VALUES ('$user', '$pass')");
    header("location: login.php");
} ?>
<!DOCTYPE html>
<html dir="rtl">
<head>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="bg-light">
<form method="post" class="card p-4 shadow mx-auto mt-5" style="max-width:400px;">
    <h2 class="text-center">خۆتۆمارکردن</h2>
    <input type="text" name="username" placeholder="ناوی بەکارهێنەر" required class="form-control mb-3">
    <input type="password" name="password" placeholder="وشەی نهێنی" required class="form-control mb-3">
    <button name="register" class="btn btn-primary w-100">تۆمارکردن</button>
    <p class="mt-3 text-center">هەژمارت هەیە؟ <a href="login.php">بچۆ ژوورەوە</a></p>
</form>
</body>
</html>