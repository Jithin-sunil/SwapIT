<?php
include("../Assets/Connection/Connection.php");
include("Header.php");

// Deactivate user
if (isset($_GET['delid'])) {
    $uid = $_GET['delid'];
    $Con->query("UPDATE tbl_user SET user_status = 0 WHERE user_id='$uid'");
    echo "<script>alert('User deactivated successfully'); window.location='UserList.php';</script>";
}
?>

<div class="container-fluid pt-4 px-4">
    <div class="row g-4">
        <div class="col-sm-12">
            <div class="bg-light rounded h-100 p-4">
                <h5 class="mb-4">Manage Users</h5>
                <div class="table-responsive">
                    <table class="table table-bordered table-hover text-center">
                        <thead class="table-dark">
                            <tr>
                                <th>Sl.No</th>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Contact</th>
                                <th>Address</th>
                                <th>Place</th>
                                <th>District</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php
                        $i = 0;
                        $selQry = "SELECT u.*, p.place_name, d.district_name
                                   FROM tbl_user u
                                   INNER JOIN tbl_place p ON u.place_id = p.place_id
                                   INNER JOIN tbl_district d ON p.district_id = d.district_id
                                   ORDER BY u.user_id DESC";
                        $res = $Con->query($selQry);

                        if ($res && $res->num_rows > 0) {
                            while ($row = $res->fetch_assoc()) {
                                $i++;
                                $statusText = ($row['user_status'] == 1) 
                                    ? "<span class='badge bg-success'>Active</span>" 
                                    : "<span class='badge bg-secondary'>Inactive</span>";
                                ?>
                                <tr>
                                    <td><?php echo $i; ?></td>
                                    <td><?php echo $row['user_name']; ?></td>
                                    <td><?php echo $row['user_email']; ?></td>
                                    <td><?php echo $row['user_contact']; ?></td>
                                    <td><?php echo $row['user_address']; ?></td>
                                    <td><?php echo $row['place_name']; ?></td>
                                    <td><?php echo $row['district_name']; ?></td>
                                    <td><?php echo $statusText; ?></td>
                                    <td>
                                        <?php if ($row['user_status'] == 1) { ?>
                                            <a href="UserList.php?delid=<?php echo $row['user_id']; ?>" 
                                               class="btn btn-sm btn-danger"
                                               onclick="return confirm('Deactivate this user?');">
                                               <i class="fa fa-user-slash"></i> Deactivate
                                            </a>
                                        <?php } else { ?>
                                            <span class="text-muted">Already Inactive</span>
                                        <?php } ?>
                                    </td>
                                </tr>
                                <?php
                            }
                        } else {
                            echo "<tr><td colspan='9' align='center'>No users found</td></tr>";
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
