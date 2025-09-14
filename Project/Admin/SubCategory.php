<?php
include("../Assets/Connection/Connection.php");
include("Header.php");

// Insert
if (isset($_POST['btn_submit'])) {
    $category = $_POST['sell_category'];
    $subcat   = $_POST['txt_subcat'];

    $insQry = "INSERT INTO tbl_subcat(category_id, subcat_name) VALUES('$category', '$subcat')";
    if ($Con->query($insQry)) {
        echo "<script>alert('Sub Category Inserted'); window.location='SubCategory.php';</script>";
    }
}

// Delete
if (isset($_GET['did'])) {
    $delQry = "DELETE FROM tbl_subcat WHERE subcat_id='" . $_GET['did'] . "'";
    if ($Con->query($delQry)) {
        echo "<script>alert('Sub Category Deleted'); window.location='SubCategory.php';</script>";
    }
}
?>

<div class="container-fluid pt-4 px-4">
    <div class="row g-4">
        <!-- Form -->
        <div class="col-sm-12 col-xl-6">
            <div class="bg-light rounded h-100 p-4">
                <h5 class="mb-4">Add Sub Category</h5>
                <form method="post" action="">
                    <div class="mb-3">
                        <label for="sell_category" class="form-label">Select Category</label>
                        <select class="form-control" name="sell_category" id="sell_category" required>
                            <option value="">-- Select Category --</option>
                            <?php
                            $selQry = "SELECT * FROM tbl_category";
                            $result = $Con->query($selQry);
                            while ($row = $result->fetch_assoc()) {
                                echo "<option value='" . $row['category_id'] . "'>" . $row['category_name'] . "</option>";
                            }
                            ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="txt_subcat" class="form-label">Sub Category Name</label>
                        <input type="text" class="form-control" id="txt_subcat" name="txt_subcat" required />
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
                <h5 class="mb-4">Sub Category List</h5>
                <div class="table-responsive">
                    <table class="table table-bordered table-hover text-center">
                        <thead class="table-dark">
                            <tr>
                                <th>SI No</th>
                                <th>Category</th>
                                <th>Sub Category</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php
                        $i = 0;
                        $selQry = "SELECT * FROM tbl_subcat s 
                                   INNER JOIN tbl_category c ON s.category_id=c.category_id";
                        $result = $Con->query($selQry);
                        if ($result && $result->num_rows > 0) {
                            while ($row = $result->fetch_assoc()) {
                                $i++;
                                ?>
                                <tr>
                                    <td><?php echo $i; ?></td>
                                    <td><?php echo $row['category_name']; ?></td>
                                    <td><?php echo $row['subcat_name']; ?></td>
                                    <td>
                                        <a href="SubCategory.php?did=<?php echo $row['subcat_id']; ?>" 
                                           class="btn btn-sm btn-danger" 
                                           onclick="return confirm('Are you sure you want to delete this sub category?');">
                                           <i class="fa fa-trash"></i> Delete
                                        </a>
                                    </td>
                                </tr>
                                <?php
                            }
                        } else {
                            echo "<tr><td colspan='4'>No Sub Categories Found</td></tr>";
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
