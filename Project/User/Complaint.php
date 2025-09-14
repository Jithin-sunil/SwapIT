<?php
include("../Assets/Connection/Connection.php");
include("Header.php"); // session included here

// Insert Complaint
if (isset($_POST['btn_submit'])) {
    $title = $_POST['txt_title'];
    $content = $_POST['txt_content'];

    $insQry = "INSERT INTO tbl_complaint(complaint_title, complaint_content, complaint_date, user_id) 
               VALUES('" . $title . "','" . $content . "', CURDATE(), '" . $_SESSION['uid'] . "')";
    if ($Con->query($insQry)) {
        echo "<script>alert('Complaint Submitted'); window.location='Complaint.php';</script>";
    }
}

// Delete Complaint
if (isset($_GET['did'])) {
    $delQry = "DELETE FROM tbl_complaint WHERE complaint_id='" . $_GET['did'] . "' AND user_id='" . $_SESSION['uid'] . "'";
    if ($Con->query($delQry)) {
        echo "<script>alert('Complaint Deleted'); window.location='Complaint.php';</script>";
    }
}
?>

<div class="container mt-5">
    <div class="card shadow">
        <div class="card-header bg-primary text-white">
            <h4>Register a Complaint</h4>
        </div>
        <div class="card-body">
            <form method="post">
                <div class="form-group mb-3">
                    <label for="txt_title">Title</label>
                    <input type="text" name="txt_title" id="txt_title" class="form-control" required />
                </div>
                <div class="form-group mb-3">
                    <label for="txt_content">Content</label>
                    <textarea name="txt_content" id="txt_content" rows="4" class="form-control" required></textarea>
                </div>
                <div class="text-center">
                    <input type="submit" name="btn_submit" value="Submit Complaint" class="btn btn-primary" />
                </div>
            </form>
        </div>
    </div>

    <!-- Complaint List -->
    <div class="card shadow mt-4">
        <div class="card-header bg-dark text-white">
            <h4>My Complaints</h4>
        </div>
        <div class="card-body table-responsive">
            <table class="table table-bordered table-hover text-center align-middle">
                <thead class="table-secondary">
                    <tr>
                        <th>SI.No</th>
                        <th>Title</th>
                        <th>Content</th>
                        <th>Date</th>
                        <th>Reply</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                <?php
                $i = 0;
                $selQry = "SELECT * FROM tbl_complaint WHERE user_id='" . $_SESSION['uid'] . "' ORDER BY complaint_id DESC";
                $result = $Con->query($selQry);
                if ($result && $result->num_rows > 0) {
                    while ($row = $result->fetch_assoc()) {
                        $i++;
                        ?>
                        <tr>
                            <td><?php echo $i; ?></td>
                            <td><?php echo $row['complaint_title']; ?></td>
                            <td><?php echo $row['complaint_content']; ?></td>
                            <td><?php echo $row['complaint_date']; ?></td>
                            <td>
                                <?php
                                if ($row['complaint_status'] == 1) {
                                    echo "<span class='text-success'>" . $row['complaint_reply'] . "</span>";
                                } else {
                                    echo "<span class='text-danger'>Not yet Replied</span>";
                                }
                                ?>
                            </td>
                            <td>
                                <a href="Complaint.php?did=<?php echo $row['complaint_id']; ?>" 
                                   class="btn btn-danger btn-sm" 
                                   onclick="return confirm('Are you sure you want to delete this complaint?');">
                                   <i class="fa fa-trash"></i> Delete
                                </a>
                            </td>
                        </tr>
                        <?php
                    }
                } else {
                    echo "<tr><td colspan='6' class='text-danger'>No Complaints Found</td></tr>";
                }
                ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include("Footer.php"); ?>
