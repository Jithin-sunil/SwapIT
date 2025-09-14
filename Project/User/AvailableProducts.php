<?php
include("../Assets/Connection/Connection.php");
include("Header.php");

if (isset($_GET['pid'])) {
    $sid = $_GET['sid'];
    $pid2 = $_GET['pid']; 
    $uid2 = $_SESSION['uid']; // session from Header.php

    // Get Product One ID from Swap
    $selSwap = $Con->query("SELECT swap_productOne_id FROM tbl_swap WHERE swap_id='$sid'");
    $swapRow = $selSwap->fetch_assoc();
    $pid1 = $swapRow['swap_productOne_id'];

    // Update Swap
    $upQry = "UPDATE tbl_swap SET 
                swap_productTwo_id='$pid2',
                swap_secondUser_id='$uid2',
                swap_status=1
              WHERE swap_id='$sid'";
    if ($Con->query($upQry)) {
        // Update both products status = 1 (Swapped)
        $Con->query("UPDATE tbl_product SET product_status=1 WHERE product_id IN ('$pid1','$pid2')");
        echo "<script>alert('Swap Completed'); window.location='ViewRequest.php';</script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<title>SwapIt :: Available Products</title>
</head>
<body>
<div class="container mt-5">
    <div class="card shadow">
        <div class="card-header bg-primary text-white text-center">
            <h4>Available Products for Swap</h4>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover text-center align-middle">
                    <thead class="table-dark">
                        <tr>
                            <th>SI.No</th>
                            <th>Name</th>
                            <th>Details</th>
                            <th>Category</th>
                            <th>Photo</th>
                            <th>Price</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $i = 0;
                        $selQry = "SELECT * FROM tbl_swap WHERE swap_id='" . $_GET['sid'] . "'";
                        $result = $Con->query($selQry);
                        $data = $result->fetch_assoc();

                        $selQrySwap = "SELECT * FROM tbl_product p 
                                       INNER JOIN tbl_category c ON p.category_id=c.category_id 
                                       WHERE p.user_id='" . $data['swap_firstUser_id'] . "' 
                                       AND p.product_status=0
                                       AND p.product_price <= '" . $_GET['amt'] . "'";

                        $res = $Con->query($selQrySwap);
                        if ($res && $res->num_rows > 0) {
                            while ($row = $res->fetch_assoc()) {
                                $i++;
                        ?>
                        <tr>
                            <td><?php echo $i; ?></td>
                            <td><?php echo $row['product_name']; ?></td>
                            <td><?php echo $row['product_details']; ?></td>
                            <td><?php echo $row['category_name']; ?></td>
                            <td><img src="../Assets/Files/User/Photo/<?php echo $row['product_photo']; ?>" class="img-thumbnail" width="120" height="120" /></td>
                            <td>₹<?php echo $row['product_price']; ?></td>
                            <td>
                                <a href="AvailableProducts.php?pid=<?php echo $row['product_id']; ?>&sid=<?php echo $_GET['sid']; ?>&amt=<?php echo $_GET['amt']; ?>" 
                                   class="btn btn-success btn-sm">
                                    <i class="fa fa-check"></i> Choose
                                </a>
                            </td>
                        </tr>
                        <?php 
                            }
                        } else {
                            echo "<tr><td colspan='7' class='text-danger'>No Products Available</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
</body>
</html>

<?php include("Footer.php"); ?>
