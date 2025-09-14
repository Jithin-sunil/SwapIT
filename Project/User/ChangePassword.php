<?php
include("../Assets/Connection/Connection.php");
include("Header.php");

// Fetch current user details
$selUser = "SELECT * FROM tbl_user WHERE user_id='" . $_SESSION['uid'] . "'";
$selResult = $Con->query($selUser);
$selRow = $selResult->fetch_assoc();
$currentpass = $selRow['user_password'];

// Handle password update
if (isset($_POST['btn_submit'])) {
    $oldpass = $_POST['txt_oldpass'];
    $newpass = $_POST['txt_newpass'];
    $retypepass = $_POST['txt_retypepass'];

    if ($currentpass == $oldpass) {
        if ($newpass == $retypepass) {
            $upQry = "UPDATE tbl_user SET user_password='" . $newpass . "' WHERE user_id='" . $_SESSION['uid'] . "'";
            if ($Con->query($upQry)) {
                echo "<script>alert('Password Updated'); window.location='../Guest/Login.php';</script>";
            }
        } else {
            echo "<script>alert('Password Mismatch'); window.location='ChangePassword.php';</script>";
        }
    } else {
        echo "<script>alert('Invalid Current Password'); window.location='ChangePassword.php';</script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8" />
<title>SwapIt :: Change Password</title>
</head>
<body>
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow">
                <div class="card-header bg-primary text-white text-center">
                    <h4>Change Password</h4>
                </div>
                <div class="card-body">
                    <form method="post">
                        <div class="form-group mb-3">
                            <label for="txt_oldpass">Old Password</label>
                            <input type="password" class="form-control" name="txt_oldpass" id="txt_oldpass" required />
                        </div>
                        <div class="form-group mb-3">
                            <label for="txt_newpass">New Password</label>
                            <input type="password" class="form-control" name="txt_newpass" id="txt_newpass" required 
                                   title="Must contain at least one number, one uppercase and lowercase letter, and at least 8 or more characters" 
                                   pattern="(?=.*\d)(?=.*[a-z])(?=.*[A-Z]).{8,}" />
                        </div>
                        <div class="form-group mb-3">
                            <label for="txt_retypepass">Retype New Password</label>
                            <input type="password" class="form-control" name="txt_retypepass" id="txt_retypepass" required 
                                   title="Must contain at least one number, one uppercase and lowercase letter, and at least 8 or more characters" 
                                   pattern="(?=.*\d)(?=.*[a-z])(?=.*[A-Z]).{8,}" />
                        </div>
                        <div class="text-center">
                            <button type="submit" name="btn_submit" class="btn btn-success">Update Password</button>
                            <a href="HomePage.php" class="btn btn-secondary">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>

<?php include("Footer.php"); ?>
