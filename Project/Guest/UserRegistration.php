<?php
include("../Assets/Connection/Connection.php");
if(isset($_POST['btn_submit']))
{
    $name=$_POST['txt_name'];
    $email=$_POST['txt_email'];
    $address=$_POST['txt_address'];
    $contact=$_POST['txt_contact'];
    $place=$_POST['sel_place'];
    $password=$_POST['txt_password'];
    
    $photo=$_FILES['txt_photo']['name'];
    $photopath=$_FILES['txt_photo']['tmp_name'];
    move_uploaded_file($photopath,"../Assets/Files/User/Photo/".$photo);
    
    $proof=$_FILES['txt_proof']['name'];
    $proofpath=$_FILES['txt_proof']['tmp_name'];
    move_uploaded_file($proofpath,"../Assets/Files/User/Proof/".$proof);
    
    $insQry="INSERT INTO tbl_user(user_name,user_email,user_address,user_contact,user_password,user_photo,user_proof,place_id)
             VALUES('$name','$email','$address','$contact','$password','$photo','$proof','$place')";
    if($Con->query($insQry))
    {
        echo "<script>alert('Registration Successful'); window.location='Login.php';</script>";
    }  
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>SwapIt :: User Registration</title>

<!-- Bootstrap -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<!-- Font Awesome -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<!-- Lottie -->
<script src="https://unpkg.com/@lottiefiles/lottie-player@latest/dist/lottie-player.js"></script>

<style>
body {
    background: linear-gradient(135deg, #ff4b2b, #ff416c);
    min-height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
}
.reg-card {
    border-radius: 20px;
    overflow: hidden;
    box-shadow: 0 10px 30px rgba(0,0,0,0.3);
}
.reg-left {
    background: #fff;
    padding: 30px 40px;
}
.reg-right {
    background: #f8f9fa;
    display: flex;
    align-items: center;
    justify-content: center;
}
.reg-title {
    font-weight: 700;
    color: #ff416c;
}
.btn-register {
    background: #ff416c;
    color: #fff;
    border-radius: 30px;
    transition: 0.3s;
}
.btn-register:hover {
    background: #ff4b2b;
}
a { text-decoration: none; }
</style>
</head>
<body>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="row reg-card">
                
                <!-- Left (Form) -->
                <div class="col-md-7 reg-left">
                    <h2 class="reg-title mb-4 text-center"><i class="fa fa-user-plus"></i> User Registration</h2>
                    <form method="post" enctype="multipart/form-data">
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label">Full Name</label>
                                <input type="text" name="txt_name" class="form-control" 
                                       required pattern="^[A-Z]+[a-zA-Z ]*$" 
                                       title="Name allows only alphabets, spaces and must start with a capital letter">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Email</label>
                                <input type="email" name="txt_email" class="form-control" required>
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Address</label>
                            <textarea name="txt_address" class="form-control" rows="3" required></textarea>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label">Contact</label>
                                <input type="text" name="txt_contact" class="form-control" required 
                                       pattern="[7-9]{1}[0-9]{9}" 
                                       title="Phone number must start with 7,8,9 and contain 10 digits">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">District</label>
                                <select name="sel_district" id="sel_district" class="form-select" onChange="getPlace(this.value)">
                                    <option value="">--- Select District ---</option>
                                    <?php
                                    $selQry="SELECT * FROM tbl_district";
                                    $result =$Con->query($selQry);
                                    while($row = $result->fetch_assoc()) {
                                        echo "<option value='".$row['district_id']."'>".$row['district_name']."</option>";
                                    }
                                    ?>
                                </select>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Place</label>
                            <select name="sel_place" id="sel_place" class="form-select">
                                <option value="">--- Select Place ---</option>
                            </select>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label">Photo</label>
                                <input type="file" name="txt_photo" class="form-control" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Proof</label>
                                <input type="file" name="txt_proof" class="form-control" required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Password</label>
                            <input type="password" name="txt_password" class="form-control" required 
                                   pattern="(?=.*\d)(?=.*[a-z])(?=.*[A-Z]).{8,}" 
                                   title="Must contain at least one number, one uppercase, one lowercase letter, and at least 8 characters">
                        </div>

                        <div class="d-grid mb-3">
                            <button type="submit" name="btn_submit" class="btn btn-register btn-lg">Register</button>
                        </div>
                        <p class="text-center">Already have an account? <a href="Login.php" class="fw-bold text-primary">Login here</a></p>
                    </form>
                </div>

                <!-- Right (Lottie Animation) -->
<div class="col-md-5 reg-right">
    <lottie-player 
        src="https://assets9.lottiefiles.com/packages/lf20_jcikwtux.json"  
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

<!-- jQuery for AJAX -->
<script src="../User/jQuery.js"></script> 
<script>
function getPlace(did) {
    $.ajax({
        url:"../Assets/Ajaxpages/AjaxPlace.php?did="+did,
        success: function(html){
            $("#sel_place").html(html);
        }
    });
}
</script>

</body>
</html>
