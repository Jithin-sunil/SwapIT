<?php
include("../Assets/Connection/Connection.php");
session_start();

if (isset($_POST['btn_submit'])) {
    $password = $_POST['txt_password'];
    $email = $_POST['txt_email'];

    $selQry = "SELECT * FROM tbl_user WHERE user_email='" . $email . "' AND user_password='" . $password . "'";
    $result = $Con->query($selQry);

    $selQry2 = "SELECT * FROM tbl_admin WHERE admin_email='" . $email . "' AND admin_password='" . $password . "'";
    $result2 = $Con->query($selQry2);

    if ($data = $result->fetch_assoc()) {
        if ($data['user_status'] == 0) {
            echo "<script>alert('Your account is deactivated. Please contact admin.'); window.location='Login.php';</script>";
        } else {
            $_SESSION['uid'] = $data['user_id'];
            $_SESSION['uname'] = $data['user_name'];
            header("location:../User/HomePage.php");
        }
    } elseif ($data2 = $result2->fetch_assoc()) {
        $_SESSION['aid'] = $data2['admin_id'];
        $_SESSION['aname'] = $data2['admin_name'];
        header("location:../Admin/HomePage.php");
    } else {
        echo "<script>alert('Invalid Login'); window.location='Login.php';</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8" />
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>SwapIt :: Login</title>

<!-- Bootstrap -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<!-- Font Awesome -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<!-- Lottie -->
<script src="https://unpkg.com/@lottiefiles/lottie-player@latest/dist/lottie-player.js"></script>

<style>
body {
    background: linear-gradient(135deg, #ff4b2b, #ff416c);
    height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
}
.login-card {
    border-radius: 20px;
    overflow: hidden;
    box-shadow: 0 10px 30px rgba(0,0,0,0.3);
}
.login-left {
    background: #fff;
    padding: 40px;
}
.login-right {
    background: #f8f9fa;
    display: flex;
    align-items: center;
    justify-content: center;
}
.login-title {
    font-weight: 700;
    color: #ff416c;
}
.btn-login {
    background: #ff416c;
    color: #fff;
    border-radius: 30px;
    transition: 0.3s;
}
.btn-login:hover {
    background: #ff4b2b;
}
a {
    text-decoration: none;
}
</style>
</head>
<body>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="row login-card">
                <!-- Left Section -->
                <div class="col-md-6 login-left">
                    <h2 class="login-title mb-4 text-center"><i class="fa fa-exchange-alt"></i> SwapIt Login</h2>
                    <form method="post">
                        <div class="mb-3">
                            <label for="txt_email" class="form-label">Email Address</label>
                            <input type="email" name="txt_email" id="txt_email" class="form-control form-control-lg" placeholder="Enter Email" required>
                        </div>
                        <div class="mb-3">
                            <label for="txt_password" class="form-label">Password</label>
                            <input type="password" name="txt_password" id="txt_password" class="form-control form-control-lg" placeholder="Enter Password" required>
                        </div>
                        <div class="d-grid mb-3">
                            <button type="submit" name="btn_submit" class="btn btn-login btn-lg">Login</button>
                        </div>
                        <p class="text-center">New User? <a href="UserRegistration.php" class="fw-bold text-primary">Register here</a></p>
                    </form>
                </div>
                <!-- Right Section (Lottie) -->
                <div class="col-md-6 login-right">
                    <lottie-player 
                        src="https://assets2.lottiefiles.com/packages/lf20_jcikwtux.json"  
                        background="transparent"  
                        speed="1"  
                        style="width: 100%; height: 100%;"  
                        loop autoplay>
                    </lottie-player>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>
