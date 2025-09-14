<?php
include("../Assets/Connection/Connection.php");
include("Header.php"); // session included here

$uid = $_SESSION['uid']; // logged-in user
?>

<div class="container mt-5">
    <div class="card shadow">
        <div class="card-header bg-primary text-white">
            <h4><i class="fa fa-exchange-alt"></i> My Completed Swaps</h4>
        </div>
        <div class="card-body table-responsive">
            <table class="table table-bordered table-hover align-middle text-center">
                <thead class="table-dark">
                    <tr>
                        <th>Sl.No</th>
                        <th>Other User</th>
                        <th>My Product</th>
                        <th>My Product Details</th>
                        <th>My Photo</th>
                        <th>Their Product</th>
                        <th>Their Product Details</th>
                        <th>Their Photo</th>
                        <th>Swap Date</th>
                    </tr>
                </thead>
                <tbody>
                <?php
                $i = 0;
                $selQry = "SELECT 
                    s.swap_date,
                    u1.user_id AS first_user_id, u1.user_name AS first_user,
                    u2.user_id AS second_user_id, u2.user_name AS second_user,
                    p1.product_id AS product1_id, p1.product_name AS product1_name, p1.product_details AS product1_details, c1.category_name AS category1, p1.product_photo AS product1_photo,
                    p2.product_id AS product2_id, p2.product_name AS product2_name, p2.product_details AS product2_details, c2.category_name AS category2, p2.product_photo AS product2_photo
                    FROM tbl_swap s
                    INNER JOIN tbl_user u1 ON u1.user_id = s.swap_firstUser_id
                    INNER JOIN tbl_user u2 ON u2.user_id = s.swap_secondUser_id
                    INNER JOIN tbl_product p1 ON p1.product_id = s.swap_productOne_id
                    INNER JOIN tbl_product p2 ON p2.product_id = s.swap_productTwo_id
                    INNER JOIN tbl_category c1 ON c1.category_id = p1.category_id
                    INNER JOIN tbl_category c2 ON c2.category_id = p2.category_id
                    WHERE s.swap_status = 1
                    AND ('$uid' IN (s.swap_firstUser_id, s.swap_secondUser_id))
                    ORDER BY s.swap_date DESC";

                $selData = $Con->query($selQry);
                if ($selData && $selData->num_rows > 0) {
                    while ($selRow = $selData->fetch_assoc()) {
                        $i++;

                        // who is me and who is other
                        if ($selRow['first_user_id'] == $uid) {
                            $myProductName = $selRow['product1_name'];
                            $myProductDetails = $selRow['product1_details'];
                            $myCategory = $selRow['category1'];
                            $myPhoto = $selRow['product1_photo'];

                            $otherUser = $selRow['second_user'];
                            $theirProductName = $selRow['product2_name'];
                            $theirProductDetails = $selRow['product2_details'];
                            $theirCategory = $selRow['category2'];
                            $theirPhoto = $selRow['product2_photo'];
                        } else {
                            $myProductName = $selRow['product2_name'];
                            $myProductDetails = $selRow['product2_details'];
                            $myCategory = $selRow['category2'];
                            $myPhoto = $selRow['product2_photo'];

                            $otherUser = $selRow['first_user'];
                            $theirProductName = $selRow['product1_name'];
                            $theirProductDetails = $selRow['product1_details'];
                            $theirCategory = $selRow['category1'];
                            $theirPhoto = $selRow['product1_photo'];
                        }
                        ?>
                        <tr>
                            <td><?php echo $i; ?></td>
                            <td><b><?php echo $otherUser; ?></b></td>

                            <td><?php echo $myProductName; ?></td>
                            <td>
                                <?php echo $myProductDetails; ?><br>
                                <span class="badge bg-info">Category: <?php echo $myCategory; ?></span>
                            </td>
                            <td><img src="../Assets/Files/User/Photo/<?php echo $myPhoto; ?>" class="img-thumbnail" width="120" height="120"/></td>

                            <td><?php echo $theirProductName; ?></td>
                            <td>
                                <?php echo $theirProductDetails; ?><br>
                                <span class="badge bg-secondary">Category: <?php echo $theirCategory; ?></span>
                            </td>
                            <td><img src="../Assets/Files/User/Photo/<?php echo $theirPhoto; ?>" class="img-thumbnail" width="120" height="120"/></td>

                            <td><span class="text-muted"><?php echo $selRow['swap_date']; ?></span></td>
                        </tr>
                        <?php
                    }
                } else {
                    echo "<tr><td colspan='9' class='text-danger'>No completed swaps found</td></tr>";
                }
                ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include("Footer.php"); ?>
