 <?php
 include("../Connection/Connection.php");
 session_start();
 ?>
 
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
                               inner join tbl_user u on p.user_id=u.user_id
	inner join tbl_place pl on u.place_id=pl.place_id

                               WHERE p.user_id != ".$_SESSION['uid']."  AND  u.place_id='".$_GET['did']."'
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