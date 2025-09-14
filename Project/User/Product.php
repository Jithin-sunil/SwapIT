<?php
include("../Assets/Connection/Connection.php");
include("Header.php");

if (isset($_POST['btn_submit'])) {
    $name = $_POST['txt_name'];
    $details = $_POST['txt_details'];
    $category = $_POST['sel_category'];
    $price = $_POST['txt_price'];
    $photo = $_FILES['txt_photo']['name'];
    $photopath = $_FILES['txt_photo']['tmp_name'];
    move_uploaded_file($photopath, "../Assets/Files/User/Photo/" . $photo);

    $insQry = "INSERT INTO tbl_product(product_name,product_details,product_photo,product_price,category_id,user_id) 
               VALUES ('" . $name . "','" . $details . "','" . $photo . "','" . $price . "','" . $category . "','" . $_SESSION['uid'] . "')";
    if ($Con->query($insQry)) {
        echo "<script>alert('Product Added'); window.location='Product.php';</script>";
    }
}

if (isset($_GET['delid'])) {
    $delQry = "DELETE FROM tbl_product WHERE product_id='" . $_GET['delid'] . "' AND product_status=0";
    if ($Con->query($delQry)) {
        echo "<script>alert('Product Deleted'); window.location='Product.php';</script>";
    }
}
?>

<div class="container mt-5">
    <div class="row">
        <!-- Add Product Form -->
        <div class="col-md-6">
            <div class="card shadow">
                <div class="card-header bg-primary text-white">
                    <h4><i class="fa fa-plus-circle"></i> Add New Product</h4>
                </div>
                <div class="card-body">
                    <form action="" method="post" enctype="multipart/form-data">
                        <div class="mb-3">
                            <label class="form-label">Product Name</label>
                            <input type="text" name="txt_name" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Details</label>
                            <textarea name="txt_details" class="form-control" required></textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Category</label>
                            <select name="sel_category" class="form-control" required>
                                <option value="">--- Select Category ---</option>
                                <?php
                                $selQry = "SELECT * FROM tbl_category";
                                $result = $Con->query($selQry);
                                while ($row = $result->fetch_assoc()) {
                                    echo "<option value='{$row['category_id']}'>{$row['category_name']}</option>";
                                }
                                ?>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Price</label>
                            <input type="number" name="txt_price" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Photo</label>
                            <input type="file" name="txt_photo" class="form-control" required>
                        </div>
                        <div class="text-center">
                            <input type="submit" name="btn_submit" value="Add Product" class="btn btn-success">
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- My Products Table -->
        <div class="col-md-6">
            <div class="card shadow">
                <div class="card-header bg-dark text-white">
                    <h4><i class="fa fa-box"></i> My Products</h4>
                </div>
                <div class="card-body">
                    <table class="table table-bordered table-striped text-center">
                        <thead class="table-secondary">
                            <tr>
                                <th>#</th>
                                <th>Photo</th>
                                <th>Name</th>
                                <th>Price</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php
                        $i = 0;
                        $selQry = "SELECT p.*, c.category_name 
                                   FROM tbl_product p 
                                   INNER JOIN tbl_category c ON p.category_id = c.category_id 
                                   WHERE p.user_id='" . $_SESSION['uid'] . "'";
                        $result = $Con->query($selQry);

                        if ($result && $result->num_rows > 0) {
                            while ($row = $result->fetch_assoc()) {
                                $i++;
                                $status = ($row['product_status'] == 1) 
                                    ? "<span class='badge bg-danger'>Swapped</span>" 
                                    : "<span class='badge bg-success'>Not Swapped</span>";
                        ?>
                            <tr>
                                <td><?php echo $i; ?></td>
                                <td><img src="../Assets/Files/User/Photo/<?php echo $row['product_photo']; ?>" width="70" height="70" class="rounded"></td>
                                <td><?php echo $row['product_name']; ?></td>
                                <td>₹<?php echo $row['product_price']; ?></td>
                                <td><?php echo $status; ?></td>
                                <td>
                                    <?php if ($row['product_status'] == 0) { ?>
                                        <a href="Product.php?delid=<?php echo $row['product_id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete this product?');">
                                            <i class="fa fa-trash"></i> Delete
                                        </a>
                                    <?php } else { ?>
                                        <span class="text-muted">Locked</span>
                                    <?php } ?>
                                </td>
                            </tr>
                        <?php
                            }
                        } else {
                            echo "<tr><td colspan='6' class='text-center text-muted'>No products added yet</td></tr>";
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
