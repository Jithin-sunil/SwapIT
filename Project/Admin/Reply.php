<?php
include("../Assets/Connection/Connection.php");
include("Header.php");

// Handle Reply
if (isset($_POST['btn_submit'])) {
    $reply = $_POST['txt_reply'];
    $cid   = $_GET['Cid'];

    $upQry = "UPDATE tbl_complaint 
              SET complaint_reply='" . $reply . "', complaint_status='1' 
              WHERE complaint_id='" . $cid . "'";
    if ($Con->query($upQry)) {
        echo "<script>alert('Reply Sent'); window.location='ViewComplaint.php';</script>";
    }
}
?>

<div class="container-fluid pt-4 px-4">
    <div class="row g-4">
        <div class="col-sm-12 col-xl-6">
            <div class="bg-light rounded h-100 p-4">
                <h5 class="mb-4">Reply to Complaint</h5>
                <form method="post" action="">
                    <div class="mb-3">
                        <label for="txt_reply" class="form-label">Your Reply</label>
                        <textarea class="form-control" id="txt_reply" name="txt_reply" rows="4" required></textarea>
                    </div>
                    <button type="submit" name="btn_submit" class="btn btn-primary">
                        <i class="fa fa-paper-plane"></i> Send Reply
                    </button>
                    <a href="ViewComplaint.php" class="btn btn-secondary">
                        <i class="fa fa-arrow-left"></i> Back
                    </a>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include("Footer.php"); ?>
