<?php
include("../Assets/Connection/Connection.php");
include("Header.php");

$districtid = "";
$districtname = "";

// Insert / Update
if (isset($_POST['btn_submit'])) {
    $district = $_POST['txt_District'];
    $hid = $_POST['hidden'];

    if ($hid == "") {
        $insQry = "INSERT INTO tbl_district(district_name) VALUES('$district')";
        if ($Con->query($insQry)) {
            echo "<script>alert('District Inserted'); window.location='District.php';</script>";
        }
    } else {
        $upQry = "UPDATE tbl_district SET district_name='$district' WHERE district_id='$hid'";
        if ($Con->query($upQry)) {
            echo "<script>alert('District Updated'); window.location='District.php';</script>";
        }
    }
}

// Delete
if (isset($_GET['did'])) {
    $delQry = "DELETE FROM tbl_district WHERE district_id='" . $_GET['did'] . "'";
    if ($Con->query($delQry)) {
        echo "<script>alert('District Deleted'); window.location='District.php';</script>";
    }
}

// Edit
if (isset($_GET['eid'])) {
    $selQry = "SELECT * FROM tbl_district WHERE district_id='" . $_GET['eid'] . "'";
    $row = $Con->query($selQry);
    if ($row && $row->num_rows > 0) {
        $data = $row->fetch_assoc();
        $districtid = $data['district_id'];
        $districtname = $data['district_name'];
    }
}
?>

<div class="container-fluid pt-4 px-4">
    <div class="row g-4">
        <!-- Form -->
        <div class="col-sm-12 col-xl-6">
            <div class="bg-light rounded h-100 p-4">
                <h5 class="mb-4">Manage District</h5>
                <form method="post" action="">
                    <input type="hidden" name="hidden" value="<?php echo $districtid; ?>" />

                    <div class="mb-3">
                        <label for="txt_District" class="form-label">District Name</label>
                        <input type="text" class="form-control" id="txt_District" name="txt_District"
                               value="<?php echo $districtname; ?>" required />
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

        <!-- Table -->
        <div class="col-sm-12 col-xl-12">
            <div class="bg-light rounded h-100 p-4 mt-4">
                <h5 class="mb-4">District List</h5>
                <div class="table-responsive">
                    <table class="table table-bordered table-hover text-center">
                        <thead class="table-dark">
                            <tr>
                                <th>SI No</th>
                                <th>District</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php
                        $i = 0;
                        $selQry = "SELECT * FROM tbl_district";
                        $result = $Con->query($selQry);
                        if ($result && $result->num_rows > 0) {
                            while ($row = $result->fetch_assoc()) {
                                $i++;
                                ?>
                                <tr>
                                    <td><?php echo $i; ?></td>
                                    <td><?php echo $row['district_name']; ?></td>
                                    <td>
                                        <a href="District.php?eid=<?php echo $row['district_id']; ?>" 
                                           class="btn btn-sm btn-warning">
                                           <i class="fa fa-edit"></i> Edit
                                        </a>
                                        <a href="District.php?did=<?php echo $row['district_id']; ?>" 
                                           class="btn btn-sm btn-danger" 
                                           onclick="return confirm('Are you sure you want to delete this district?');">
                                           <i class="fa fa-trash"></i> Delete
                                        </a>
                                    </td>
                                </tr>
                                <?php
                            }
                        } else {
                            echo "<tr><td colspan='3'>No Districts Found</td></tr>";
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
