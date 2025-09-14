<?php
include("../Assets/Connection/Connection.php");
include("Header.php");

$adminid = "";
$adminname = "";
$adminemail = "";
$adminpassword = "";

// Insert / Update
if (isset($_POST['btn_submit'])) {
    $name = $_POST['txt_name'];
    $email = $_POST['txt_email'];
    $password = $_POST['txt_password'];
    $hid = $_POST['txt_hidden'];

    if ($hid == "") {
        // Insert
        $insQry = "INSERT INTO tbl_admin(admin_name, admin_email, admin_password) 
                   VALUES('$name','$email','$password')";
        if ($Con->query($insQry)) {
            echo "<script>alert('Admin Inserted'); window.location='AdminRegistration.php';</script>";
        }
    } else {
        // Update
        $upQry = "UPDATE tbl_admin 
                  SET admin_name='$name', admin_email='$email', admin_password='$password' 
                  WHERE admin_id='$hid'";
        if ($Con->query($upQry)) {
            echo "<script>alert('Admin Updated'); window.location='AdminRegistration.php';</script>";
        }
    }
}

// Delete
if (isset($_GET['did'])) {
    $delQry = "DELETE FROM tbl_admin WHERE admin_id='" . $_GET['did'] . "'";
    if ($Con->query($delQry)) {
        echo "<script>alert('Admin Deleted'); window.location='AdminRegistration.php';</script>";
    }
}

// Edit
if (isset($_GET['eid'])) {
    $selQry = "SELECT * FROM tbl_admin WHERE admin_id='" . $_GET['eid'] . "'";
    $row = $Con->query($selQry);
    if ($row && $row->num_rows > 0) {
        $data = $row->fetch_assoc();
        $adminid = $data['admin_id'];
        $adminname = $data['admin_name'];
        $adminemail = $data['admin_email'];
        $adminpassword = $data['admin_password'];
    }
}
?>

<div class="container-fluid pt-4 px-4">
    <div class="row g-4">
        <div class="col-sm-12 col-xl-6">
            <div class="bg-light rounded h-100 p-4">
                <h5 class="mb-4">Admin Registration</h5>
                <form method="post" action="">
                    <input type="hidden" name="txt_hidden" value="<?php echo $adminid; ?>" />

                    <div class="mb-3">
                        <label for="txt_name" class="form-label">Name</label>
                        <input type="text" class="form-control" id="txt_name" name="txt_name"
                            value="<?php echo $adminname; ?>"
                            required pattern="^[A-Z][a-zA-Z ]*$"
                            title="Name allows only alphabets, spaces and must start with a capital letter">
                    </div>

                    <div class="mb-3">
                        <label for="txt_email" class="form-label">Email</label>
                        <input type="email" class="form-control" id="txt_email" name="txt_email"
                            value="<?php echo $adminemail; ?>" required>
                    </div>

                    <div class="mb-3">
                        <label for="txt_password" class="form-label">Password</label>
                        <input type="text" class="form-control" id="txt_password" name="txt_password"
                            value="<?php echo $adminpassword; ?>"
                            required pattern="(?=.*\d)(?=.*[a-z])(?=.*[A-Z]).{8,}"
                            title="Must contain at least one number, one uppercase and lowercase letter, and at least 8 or more characters">
                    </div>

                    <button type="submit" name="btn_submit" class="btn btn-primary">
                        <i class="fa fa-save"></i> Submit
                    </button>
                    <button type="reset" class="btn btn-secondary">
                        <i class="fa fa-times"></i> Cancel
                    </button>
                </form>
            </div>
        </div>

        <div class="col-sm-12 col-xl-12">
            <div class="bg-light rounded h-100 p-4 mt-4">
                <h5 class="mb-4">Admin List</h5>
                <div class="table-responsive">
                    <table class="table table-bordered table-hover text-center">
                        <thead class="table-dark">
                            <tr>
                                <th>SI No</th>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Password</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $i = 0;
                            $selQry = "SELECT * FROM tbl_admin";
                            $result = $Con->query($selQry);
                            if ($result && $result->num_rows > 0) {
                                while ($row = $result->fetch_assoc()) {
                                    $i++;
                                    ?>
                                    <tr>
                                        <td><?php echo $i; ?></td>
                                        <td><?php echo $row['admin_name']; ?></td>
                                        <td><?php echo $row['admin_email']; ?></td>
                                        <td><?php echo $row['admin_password']; ?></td>
                                        <td>
                                            <a href="AdminRegistration.php?eid=<?php echo $row['admin_id']; ?>"
                                               class="btn btn-sm btn-warning">
                                                <i class="fa fa-edit"></i> Edit
                                            </a>
                                            <a href="AdminRegistration.php?did=<?php echo $row['admin_id']; ?>"
                                               class="btn btn-sm btn-danger"
                                               onclick="return confirm('Are you sure you want to delete this admin?');">
                                                <i class="fa fa-trash"></i> Delete
                                            </a>
                                        </td>
                                    </tr>
                                    <?php
                                }
                            } else {
                                echo "<tr><td colspan='5'>No Admins Found</td></tr>";
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include("Footer.php"); ?>
