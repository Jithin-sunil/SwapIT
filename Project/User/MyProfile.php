<?php
include("../Assets/Connection/Connection.php");
include("Header.php"); // ✅ better than session_start only

// Fetch logged-in user profile
$selQry = "SELECT * FROM tbl_user n 
           INNER JOIN tbl_place p ON n.place_id = p.place_id 
           INNER JOIN tbl_district d ON d.district_id = p.district_id 
           WHERE user_id='" . $_SESSION['uid'] . "'";
$result = $Con->query($selQry);
$row = $result->fetch_assoc();
?>

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow">
                <div class="card-header bg-primary text-white text-center">
                    <h4><i class="fa fa-user"></i> My Profile</h4>
                </div>
                <div class="card-body text-center">
                    <!-- Profile Photo -->
                    <img src="../Assets/Files/User/Photo/<?php echo $row['user_photo']; ?>" 
                         class="rounded-circle mb-3" 
                         width="150" height="150" alt="Profile Photo">

                    <!-- User Info -->
                    <table class="table table-bordered">
                        <tr>
                            <th>Name</th>
                            <td><?php echo $row['user_name']; ?></td>
                        </tr>
                        <tr>
                            <th>Email</th>
                            <td><?php echo $row['user_email']; ?></td>
                        </tr>
                        <tr>
                            <th>Address</th>
                            <td><?php echo $row['user_address']; ?></td>
                        </tr>
                        <tr>
                            <th>Contact</th>
                            <td><?php echo $row['user_contact']; ?></td>
                        </tr>
                        <tr>
                            <th>District</th>
                            <td><?php echo $row['district_name']; ?></td>
                        </tr>
                        <tr>
                            <th>Place</th>
                            <td><?php echo $row['place_name']; ?></td>
                        </tr>
                    </table>

                    <!-- Actions -->
                    <div class="d-flex justify-content-around mt-3">
                        <a href="EditProfile.php" class="btn btn-warning">
                            <i class="fa fa-edit"></i> Edit Profile
                        </a>
                        <a href="ChangePassword.php" class="btn btn-danger">
                            <i class="fa fa-lock"></i> Change Password
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include("Footer.php"); ?>
