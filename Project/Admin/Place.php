<?php
include("../Assets/Connection/Connection.php");
include("Header.php");

// Insert
if (isset($_POST['btn_submit2'])) {
    $district = $_POST['sell_district'];
    $place = $_POST['txt_place'];
    $insQry = "INSERT INTO tbl_place(district_id, place_name) VALUES('$district', '$place')";
    if ($Con->query($insQry)) {
        echo "<script>alert('Place Inserted'); window.location='Place.php';</script>";
    }
}

// Delete
if (isset($_GET['did'])) {
    $delQry = "DELETE FROM tbl_place WHERE place_id='" . $_GET['did'] . "'";
    if ($Con->query($delQry)) {
        echo "<script>alert('Place Deleted'); window.location='Place.php';</script>";
    }
}
?>

<div class="container-fluid pt-4 px-4">
    <div class="row g-4">
        <!-- Form -->
        <div class="col-sm-12 col-xl-6">
            <div class="bg-light rounded h-100 p-4">
                <h5 class="mb-4">Add Place</h5>
                <form method="post" action="">
                    <div class="mb-3">
                        <label for="sell_district" class="form-label">Select District</label>
                        <select class="form-control" name="sell_district" id="sell_district" required>
                            <option value="">-- Select District --</option>
                            <?php
                            $selQry = "SELECT * FROM tbl_district";
                            $result = $Con->query($selQry);
                            while ($row = $result->fetch_assoc()) {
                                echo "<option value='" . $row['district_id'] . "'>" . $row['district_name'] . "</option>";
                            }
                            ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="txt_place" class="form-label">Place Name</label>
                        <input type="text" class="form-control" id="txt_place" name="txt_place" required />
                    </div>

                    <button type="submit" name="btn_submit2" class="btn btn-primary">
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
                <h5 class="mb-4">Place List</h5>
                <div class="table-responsive">
                    <table class="table table-bordered table-hover text-center">
                        <thead class="table-dark">
                            <tr>
                                <th>SI No</th>
                                <th>District</th>
                                <th>Place</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php
                        $i = 0;
                        $selQry = "SELECT * FROM tbl_place p
                                   INNER JOIN tbl_district d ON p.district_id=d.district_id";
                        $result = $Con->query($selQry);
                        if ($result && $result->num_rows > 0) {
                            while ($row = $result->fetch_assoc()) {
                                $i++;
                                ?>
                                <tr>
                                    <td><?php echo $i; ?></td>
                                    <td><?php echo $row['district_name']; ?></td>
                                    <td><?php echo $row['place_name']; ?></td>
                                    <td>
                                        <a href="Place.php?did=<?php echo $row['place_id']; ?>" 
                                           class="btn btn-sm btn-danger" 
                                           onclick="return confirm('Are you sure you want to delete this place?');">
                                           <i class="fa fa-trash"></i> Delete
                                        </a>
                                    </td>
                                </tr>
                                <?php
                            }
                        } else {
                            echo "<tr><td colspan='4'>No Places Found</td></tr>";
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
