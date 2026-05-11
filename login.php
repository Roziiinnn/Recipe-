<?php include('config.php');
if(isset($_POST['login'])){
    $user = $_POST['username'];
    $pass = $_POST['password'];
    $res = mysqli_query($conn, "SELECT * FROM users WHERE username='$user'");
    $row = mysqli_fetch_assoc($res);
    if($row && password_verify($pass, $row['password'])){
        $_SESSION['user_id'] = $row['id'];
        header("location: index.php");
    } else { echo "<div class='alert alert-danger'>زانیارییەکان هەڵەیە!</div>"; }
} ?>
<!DOCTYPE html>
<html dir="rtl">
<head>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="bg-light">
<form method="post" class="card p-4 shadow mx-auto mt-5" style="max-width:400px;">
    <h2 class="text-center">چوونەژوورەوە</h2>
    <input type="text" name="username" placeholder="ناوی بەکارهێنەر" required class="form-control mb-3">
    <input type="password" name="password" placeholder="وشەی نهێنی" required class="form-control mb-3">
    <button name="login" class="btn btn-success w-100">چوونەژوورەوە</button>
</form>
</body>
</html>