<?php
include("../Assets/Connection/Connection.php");
include("Header.php");
?>

<div class="container-fluid pt-4 px-4">
    <div class="row g-4">
        <div class="col-sm-12">
            <div class="bg-light rounded h-100 p-4">
                <h5 class="mb-4">User Complaints</h5>
                <div class="table-responsive">
                    <table class="table table-bordered table-hover text-center">
                        <thead class="table-dark">
                            <tr>
                                <th>SI.No</th>
                                <th>Title</th>
                                <th>Content</th>
                                <th>User Details</th>
                                <th>Date</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php
                        $i = 0;
                        $selQry = "SELECT * FROM tbl_complaint c 
                                   INNER JOIN tbl_user u ON u.user_id=c.user_id
                                   ORDER BY complaint_date DESC";
                        $result = $Con->query($selQry);
                        if ($result && $result->num_rows > 0) {
                            while ($row = $result->fetch_assoc()) {
                                $i++;
                                ?>
                                <tr>
                                    <td><?php echo $i; ?></td>
                                    <td><?php echo $row['complaint_title']; ?></td>
                                    <td><?php echo $row['complaint_content']; ?></td>
                                    <td>
                                        <b><?php echo $row['user_name']; ?></b><br>
                                        <?php echo $row['user_email']; ?><br>
                                        <?php echo $row['user_address']; ?>
                                    </td>
                                    <td><?php echo $row['complaint_date']; ?></td>
                                    <td>
                                        <?php if ($row['complaint_status'] == 0) { ?>
                                            <a href="Reply.php?Cid=<?php echo $row['complaint_id']; ?>" 
                                               class="btn btn-sm btn-primary">
                                               <i class="fa fa-reply"></i> Reply
                                            </a>
                                        <?php } else { ?>
                                            <span class="badge bg-success">Replied</span>
                                        <?php } ?>
                                    </td>
                                </tr>
                                <?php
                            }
                        } else {
                            echo "<tr><td colspan='6' align='center'>No complaints found</td></tr>";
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
