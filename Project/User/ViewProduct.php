<?php
include("../Assets/Connection/Connection.php");
include('Header.php');

if (isset($_GET['Pid'])) {
    $insQry = "INSERT INTO tbl_swap 
        (swap_date, swap_productOne_id, swap_firstUser_id) 
        VALUES (CURDATE(), '" . $_GET['Pid'] . "',  '" . $_SESSION['uid'] . "')";
    if ($Con->query($insQry)) {
        echo "<script>alert('Swap Request Sent'); window.location='ViewProduct.php';</script>";
    }
}
?>

<div class="container mt-5">
    <div class="card shadow">
        <div class="card-header bg-primary text-white">
            <h4><i class="fa fa-store"></i> Browse Products</h4>
        </div>
        <div class="card-body">
            <!-- Filter Section -->
            <form method="post">
                <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="form-label"><b>District</b></label>
                        <select name="sel_district" id="sel_district" class="form-control" onChange="getPlace(this.value)">
                            <option value="">--- Select District ---</option>
                            <?php
                            $selQry="SELECT * FROM tbl_district";
                            $result =$Con->query($selQry);
                            while($row = $result->fetch_assoc()) {
                                echo "<option value='".$row['district_id']."'>".$row['district_name']."</option>";
                            }
                            ?>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label"><b>Place</b></label>
                        <select name="sel_place" id="sel_place" class="form-control" onChange="getproducts(this.value)">
                            <option value="">--- Select Place ---</option>
                        </select>
                    </div>
                </div>
            </form>

            <!-- Products Table -->
            <div class="table-responsive">
                <table class="table table-bordered table-striped text-center" id="result">
                    <thead class="table-dark">
                        <tr>
                            <th>#</th>
                            <th>Photo</th>
                            <th>Name</th>
                            <th>Details</th>
                            <th>Category</th>
                            <th>Price</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php
                    $i = 0;
                    $selQry = "SELECT * FROM tbl_product p
                               INNER JOIN tbl_category d ON p.category_id=d.category_id 
                               WHERE p.user_id != ".$_SESSION['uid']." 
                               AND p.product_status = 0"; 
                    $result = $Con->query($selQry);
                    if ($result && $result->num_rows > 0) {
                        while ($row = $result->fetch_assoc()) {
                            $i++;
                    ?>
                        <tr>
                            <td><?php echo $i; ?></td>
                            <td><img src="../Assets/Files/User/Photo/<?php echo $row['product_photo']?>" width="120" height="120" class="rounded"></td>
                            <td><?php echo $row['product_name']?></td>
                            <td><?php echo $row['product_details']?></td>
                            <td><?php echo $row['category_name']?></td>
                            <td><b>₹<?php echo $row['product_price']?></b></td>
                            <td>
                                <a href="ViewProduct.php?Pid=<?php echo $row['product_id']?>" 
                                   class="btn btn-sm btn-success" 
                                   onclick="return confirm('Send swap request for this product?');">
                                   <i class="fa fa-exchange-alt"></i> Swap
                                </a>
                            </td>
                        </tr>
                    <?php
                        }
                    } else {
                        echo "<tr><td colspan='7' class='text-center text-muted'>No products available</td></tr>";
                    }
                    ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script src="../User/jQuery.js"></script> 
<script>
function getPlace(did) {
  $.ajax({
    url:"../Assets/Ajaxpages/AjaxPlace.php?did="+did,
    success: function(html){
        $("#sel_place").html(html);
    }
  });
}
function getproducts(pid) {
  $.ajax({
    url:"../Assets/Ajaxpages/AjaxSearch.php?did="+pid,
    success: function(html){
        $("#result").html(html);
    }
  });
}
</script>

<?php include('Footer.php'); ?>
