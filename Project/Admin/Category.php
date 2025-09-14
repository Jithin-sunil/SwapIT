<?php
include("../Assets/Connection/Connection.php");
include("Header.php");

$cat_id = "";
$cat_name = "";

// Insert / Update
if (isset($_POST['btn_submit'])) {
    $Category = $_POST['txt_category'];
    $hid = $_POST['txt_hidden'];

    if ($hid == "") {
        $insQry = "INSERT INTO tbl_category(category_name) VALUES('$Category')";
        if ($Con->query($insQry)) {
            echo "<script>alert('Category Inserted'); window.location='Category.php';</script>";
        }
    } else {
        $upQry = "UPDATE tbl_category SET category_name='$Category' WHERE category_id='$hid'";
        if ($Con->query($upQry)) {
            echo "<script>alert('Category Updated'); window.location='Category.php';</script>";
        }
    }
}

// Delete
if (isset($_GET['did'])) {
    $delQry = "DELETE FROM tbl_category WHERE category_id='" . $_GET['did'] . "'";
    if ($Con->query($delQry)) {
        echo "<script>alert('Category Deleted'); window.location='Category.php';</script>";
    }
}

// Edit
if (isset($_GET['eid'])) {
    $selQry = "SELECT * FROM tbl_category WHERE category_id='" . $_GET['eid'] . "'";
    $row = $Con->query($selQry);
    if ($row && $row->num_rows > 0) {
        $data = $row->fetch_assoc();
        $cat_id = $data['category_id'];
        $cat_name = $data['category_name'];
    }
}
?>

<div class="container-fluid pt-4 px-4">
    <div class="row g-4">
        <div class="col-sm-12 col-xl-6">
            <div class="bg-light rounded h-100 p-4">
                <h5 class="mb-4">Manage Category</h5>
                <form method="post" action="">
                    <input type="hidden" name="txt_hidden" value="<?php echo $cat_id; ?>" />

                    <div class="mb-3">
                        <label for="txt_category" class="form-label">Category</label>
                        <input type="text" class="form-control" id="txt_category" name="txt_category"
                               value="<?php echo $cat_name; ?>" required>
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
                <h5 class="mb-4">Category List</h5>
                <div class="table-responsive">
                    <table class="table table-bordered table-hover text-center">
                        <thead class="table-dark">
                            <tr>
                                <th>SI No</th>
                                <th>Category Name</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php
                        $i = 0;
                        $selQry = "SELECT * FROM tbl_category";
                        $result = $Con->query($selQry);
                        if ($result && $result->num_rows > 0) {
                            while ($row = $result->fetch_assoc()) {
                                $i++;
                                ?>
                                <tr>
                                    <td><?php echo $i; ?></td>
                                    <td><?php echo $row['category_name']; ?></td>
                                    <td>
                                        <a href="Category.php?eid=<?php echo $row['category_id']; ?>"
                                           class="btn btn-sm btn-warning">
                                           <i class="fa fa-edit"></i> Edit
                                        </a>
                                        <a href="Category.php?did=<?php echo $row['category_id']; ?>"
                                           class="btn btn-sm btn-danger"
                                           onclick="return confirm('Are you sure you want to delete this category?');">
                                           <i class="fa fa-trash"></i> Delete
                                        </a>
                                    </td>
                                </tr>
                                <?php
                            }
                        } else {
                            echo "<tr><td colspan='3'>No Categories Found</td></tr>";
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
