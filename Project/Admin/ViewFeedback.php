<?php
include("../Assets/Connection/Connection.php");
include("Header.php");
?>

<div class="container-fluid pt-4 px-4">
    <div class="row g-4">
        <div class="col-sm-12">
            <div class="bg-light rounded h-100 p-4">
                <h5 class="mb-4">User Feedbacks</h5>
                <div class="table-responsive">
                    <table class="table table-bordered table-hover text-center align-middle">
                        <thead class="table-dark">
                            <tr>
                                <th>SI.No</th>
                                <th>Feedback</th>
                                <th>User Details</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php
                        $i = 0;
                        $selQry = "SELECT * FROM tbl_feedback f 
                                   INNER JOIN tbl_user u ON u.user_id=f.user_id 
                                   ORDER BY f.feedback_id DESC";
                        $result = $Con->query($selQry);
                        if ($result && $result->num_rows > 0) {
                            while ($row = $result->fetch_assoc()) {
                                $i++;
                                ?>
                                <tr>
                                    <td><?php echo $i; ?></td>
                                    <td>
                                        <i class="fa fa-comment text-primary"></i>
                                        <?php echo $row['feedback_content']; ?>
                                    </td>
                                    <td>
                                        <b><?php echo $row['user_name']; ?></b><br>
                                        <i class="fa fa-envelope text-success"></i> <?php echo $row['user_email']; ?><br>
                                        <i class="fa fa-home text-info"></i> <?php echo $row['user_address']; ?>
                                    </td>
                                </tr>
                                <?php
                            }
                        } else {
                            echo "<tr><td colspan='3' align='center'>No feedbacks found</td></tr>";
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
