<?php
include("../Assets/Connection/Connection.php");
include("Header.php");

$uid = $_SESSION["uid"];

// Cancel request
if (isset($_GET['rid'])) {
    $swapId = $_GET['rid'];

    $upQry = "UPDATE tbl_swap SET swap_status = 2 WHERE swap_id = '$swapId'";
    if ($Con->query($upQry)) {
        $selSwap = $Con->query("SELECT swap_productOne_id, swap_productTwo_id FROM tbl_swap WHERE swap_id='$swapId'");
        if ($selSwap && $selSwap->num_rows > 0) {
            $swapRow = $selSwap->fetch_assoc();
            $productOne = $swapRow['swap_productOne_id'];
            $productTwo = $swapRow['swap_productTwo_id'];

            if ($productOne > 0) {
                $Con->query("UPDATE tbl_product SET product_status=0 WHERE product_id='$productOne'");
            }
            if ($productTwo > 0) {
                $Con->query("UPDATE tbl_product SET product_status=0 WHERE product_id='$productTwo'");
            }
        }
        echo "<script>alert('Request Cancelled'); window.location = 'ViewMyRequest.php';</script>";
    }
}
?>

<div class="container mt-5">
    <div class="card shadow">
        <div class="card-header bg-primary text-white">
            <h4><i class="fa fa-paper-plane"></i> My Sent Swap Requests</h4>
        </div>
        <div class="card-body">
            <table class="table table-bordered table-hover text-center">
                <thead class="table-dark">
                    <tr>
                        <th>#</th>
                        <th>Receiver Details</th>
                        <th>Product Details</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
<?php
$i = 0;
$selQry = "SELECT 
    s.*, 
    u.user_id AS receiver_id,
    u.user_name AS receiver_name,
    u.user_email AS receiver_email,
    u.user_address AS receiver_address,
    u.user_contact AS receiver_contact,

    p1.product_name AS my_product_name,
    p1.product_details AS my_product_details,
    p1.product_price AS my_product_price,
    c1.category_name AS my_category_name,

    p2.product_name AS their_product_name,
    p2.product_details AS their_product_details,
    p2.product_price AS their_product_price,
    c2.category_name AS their_category_name

FROM tbl_swap s
LEFT JOIN tbl_user u ON s.swap_secondUser_id = u.user_id
LEFT JOIN tbl_product p1 ON s.swap_productOne_id = p1.product_id
LEFT JOIN tbl_product p2 ON s.swap_productTwo_id = p2.product_id
LEFT JOIN tbl_category c1 ON p1.category_id = c1.category_id
LEFT JOIN tbl_category c2 ON p2.category_id = c2.category_id
WHERE s.swap_firstUser_id = '$uid'
ORDER BY s.swap_date DESC";

$result = $Con->query($selQry);
if ($result && $result->num_rows > 0) {
    while ($selRow = $result->fetch_assoc()) {
        $i++;
        $statusText = "<span class='badge bg-warning'>Pending</span>";
        if ($selRow['swap_status'] == 1) $statusText = "<span class='badge bg-success'>Accepted</span>";
        if ($selRow['swap_status'] == 2) $statusText = "<span class='badge bg-danger'>Rejected</span>";
?>
                    <tr>
                        <td><?php echo $i; ?></td>
                        <td>
                            <b><?php echo $selRow['receiver_name'] ?></b><br>
                            <?php echo $selRow['receiver_email'] ?><br>
                            <?php echo $selRow['receiver_address'] ?><br>
                            <small><?php echo $selRow['receiver_contact'] ?></small>
                        </td>
                        <td class="text-start">
                            <b>My Product:</b><br>
                            <?php echo $selRow['my_product_name'] ?> (<?php echo $selRow['my_category_name'] ?>)<br>
                            <small><?php echo $selRow['my_product_details'] ?></small><br>
                            <b>₹<?php echo $selRow['my_product_price'] ?></b>
                            <hr>
                            <b>Their Product:</b><br>
                            <?php echo $selRow['their_product_name'] ?> (<?php echo $selRow['their_category_name'] ?>)<br>
                            <small><?php echo $selRow['their_product_details'] ?></small><br>
                            <b>₹<?php echo $selRow['their_product_price'] ?></b>
                        </td>
                        <td><?php echo $statusText; ?></td>
                        <td>
                        <?php if ($selRow['swap_status'] == 0) { ?>
                            <a href="ViewMyRequest.php?rid=<?php echo $selRow['swap_id'] ?>" 
                               class="btn btn-sm btn-danger" 
                               onclick="return confirm('Cancel this request?');">
                               <i class="fa fa-times"></i> Cancel
                            </a>
                            <a href="Chat.php?uid=<?php echo $selRow['receiver_id'] ?>" class="btn btn-sm btn-primary">
                               <i class="fa fa-comments"></i> Chat
                            </a>
                        <?php } elseif ($selRow['swap_status'] == 1) { ?>
                            <a href="Chat.php?uid=<?php echo $selRow['receiver_id'] ?>" class="btn btn-sm btn-success">
                               <i class="fa fa-comments"></i> Chat
                            </a>
                        <?php } else { ?>
                            <span class="text-muted">No Action</span>
                        <?php } ?>
                        </td>
                    </tr>
<?php
    }
} else {
    echo "<tr><td colspan='5' class='text-center text-muted'>No sent requests found</td></tr>";
}
?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include("Footer.php"); ?>
