<?php
include("../Assets/Connection/Connection.php");
include("Header.php");

// Fetch logged-in user details
$selUser = "SELECT * FROM tbl_user WHERE user_id='" . $_SESSION['uid'] . "'";
$selResult = $Con->query($selUser);
$selRow = $selResult->fetch_assoc();

// Update profile
if (isset($_POST['btn_submit'])) {
    $name = $_POST['txt_name'];
    $email = $_POST['txt_email'];
    $address = $_POST['txt_address'];
    $contact = $_POST['txt_contact'];

    $upQry = "UPDATE tbl_user 
              SET user_name='" . $name . "', 
                  user_email='" . $email . "', 
                  user_address='" . $address . "', 
                  user_contact='" . $contact . "' 
              WHERE user_id='" . $_SESSION['uid'] . "'";
    if ($Con->query($upQry)) {
        echo "<script>alert('Profile Updated Successfully'); window.location='MyProfile.php';</script>";
    }
}
?>

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow">
                <div class="card-header bg-primary text-white">
                    <h4><i class="fa fa-user-edit"></i> Edit Profile</h4>
                </div>
                <div class="card-body">
                    <form method="post">
                        <div class="mb-3">
                            <label class="form-label">Name</label>
                            <input type="text" name="txt_name" class="form-control" 
                                value="<?php echo $selRow['user_name']; ?>" 
                                required pattern="^[A-Z]+[a-zA-Z ]*$"
                                title="Name allows only alphabets, spaces, and must start with a capital letter">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" name="txt_email" class="form-control" 
                                value="<?php echo $selRow['user_email']; ?>" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Address</label>
                            <textarea name="txt_address" class="form-control" rows="3" required><?php echo trim($selRow['user_address']); ?></textarea>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Contact</label>
                            <input type="text" name="txt_contact" class="form-control" 
                                value="<?php echo $selRow['user_contact']; ?>" 
                                required pattern="[7-9]{1}[0-9]{9}" 
                                title="Phone number must start with 7-9 and contain 10 digits">
                        </div>

                        <div class="text-center">
                            <button type="submit" name="btn_submit" class="btn btn-success px-4">
                                <i class="fa fa-save"></i> Update Profile
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include("Footer.php"); ?>
