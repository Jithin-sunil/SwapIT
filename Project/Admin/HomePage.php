<?php
include("../Assets/Connection/Connection.php");
include('Header.php');

// ==================== Fetch Stats ==================== //

// Total users
$userQry = "SELECT COUNT(*) AS total_users FROM tbl_user WHERE user_status=1";
$userRes = $Con->query($userQry);
$totalUsers = ($userRes && $row = $userRes->fetch_assoc()) ? $row['total_users'] : 0;

// Total swaps completed
$swapQry = "SELECT COUNT(*) AS total_swaps FROM tbl_swap WHERE swap_status=1";
$swapRes = $Con->query($swapQry);
$totalSwaps = ($swapRes && $row = $swapRes->fetch_assoc()) ? $row['total_swaps'] : 0;

// Pending swap requests
$pendingQry = "SELECT COUNT(*) AS pending_swaps FROM tbl_swap WHERE swap_status=0";
$pendingRes = $Con->query($pendingQry);
$pendingSwaps = ($pendingRes && $row = $pendingRes->fetch_assoc()) ? $row['pending_swaps'] : 0;

// Total products
$productQry = "SELECT COUNT(*) AS total_products FROM tbl_product WHERE product_status=0";
$productRes = $Con->query($productQry);
$totalProducts = ($productRes && $row = $productRes->fetch_assoc()) ? $row['total_products'] : 0;

// Recent swaps
$recentQry = "
    SELECT s.swap_date, u1.user_name AS first_user, u2.user_name AS second_user,
           p1.product_name AS product_one, p2.product_name AS product_two
    FROM tbl_swap s
    INNER JOIN tbl_user u1 ON s.swap_firstUser_id=u1.user_id
    INNER JOIN tbl_user u2 ON s.swap_secondUser_id=u2.user_id
    INNER JOIN tbl_product p1 ON s.swap_productOne_id=p1.product_id
    INNER JOIN tbl_product p2 ON s.swap_productTwo_id=p2.product_id
    WHERE s.swap_status=1
    ORDER BY s.swap_date DESC LIMIT 5";
$recentRes = $Con->query($recentQry);

?>

<!-- ==================== Dashboard Cards ==================== -->
<div class="container-fluid pt-4 px-4">
    <div class="row g-4">
        <div class="col-sm-6 col-xl-3">
            <div class="bg-light rounded d-flex align-items-center justify-content-between p-4">
                <i class="fa fa-users fa-3x text-primary"></i>
                <div class="ms-3">
                    <p class="mb-2">Active Users</p>
                    <h6 class="mb-0"><?php echo $totalUsers; ?></h6>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="bg-light rounded d-flex align-items-center justify-content-between p-4">
                <i class="fa fa-exchange-alt fa-3x text-success"></i>
                <div class="ms-3">
                    <p class="mb-2">Completed Swaps</p>
                    <h6 class="mb-0"><?php echo $totalSwaps; ?></h6>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="bg-light rounded d-flex align-items-center justify-content-between p-4">
                <i class="fa fa-hourglass-half fa-3x text-warning"></i>
                <div class="ms-3">
                    <p class="mb-2">Pending Requests</p>
                    <h6 class="mb-0"><?php echo $pendingSwaps; ?></h6>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="bg-light rounded d-flex align-items-center justify-content-between p-4">
                <i class="fa fa-box fa-3x text-danger"></i>
                <div class="ms-3">
                    <p class="mb-2">Available Products</p>
                    <h6 class="mb-0"><?php echo $totalProducts; ?></h6>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- ==================== Recent Swaps ==================== -->
<div class="container-fluid pt-4 px-4">
    <div class="bg-light text-center rounded p-4">
        <div class="d-flex align-items-center justify-content-between mb-4">
            <h6 class="mb-0">Recent Completed Swaps</h6>
        </div>
        <div class="table-responsive">
            <table class="table text-start align-middle table-bordered table-hover mb-0">
                <thead>
                    <tr class="text-dark">
                        <th>Date</th>
                        <th>User 1</th>
                        <th>Product 1</th>
                        <th>User 2</th>
                        <th>Product 2</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    if ($recentRes && $recentRes->num_rows > 0) {
                        while ($row = $recentRes->fetch_assoc()) {
                            ?>
                            <tr>
                                <td><?php echo $row['swap_date']; ?></td>
                                <td><?php echo $row['first_user']; ?></td>
                                <td><?php echo $row['product_one']; ?></td>
                                <td><?php echo $row['second_user']; ?></td>
                                <td><?php echo $row['product_two']; ?></td>
                            </tr>
                            <?php
                        }
                    } else {
                        echo "<tr><td colspan='5' align='center'>No recent swaps</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include('Footer.php'); ?>
