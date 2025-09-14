<?php
include("../Assets/Connection/Connection.php");
include("Header.php");

// Insert feedback
if (isset($_POST['btn_submit'])) {
    $feedback = $_POST['txt_feedback'];

    $insQry = "INSERT INTO tbl_feedback(feedback_content, user_id) 
               VALUES('" . $feedback . "', '" . $_SESSION['uid'] . "')";
    if ($Con->query($insQry)) {
        echo "<script>alert('Feedback submitted successfully'); window.location='Feedback.php';</script>";
    }
}

// Delete feedback
if (isset($_GET['did'])) {
    $delQry = "DELETE FROM tbl_feedback WHERE feedback_id='" . $_GET['did'] . "'";
    if ($Con->query($delQry)) {
        echo "<script>alert('Feedback deleted'); window.location='Feedback.php';</script>";
    }
}
?>

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow">
                <div class="card-header bg-primary text-white">
                    <h4><i class="fa fa-comment-dots"></i> Submit Feedback</h4>
                </div>
                <div class="card-body">
                    <form method="post">
                        <div class="mb-3">
                            <label for="txt_feedback" class="form-label">Your Feedback</label>
                            <textarea name="txt_feedback" id="txt_feedback" class="form-control" rows="3" required></textarea>
                        </div>
                        <div class="text-center">
                            <button type="submit" name="btn_submit" class="btn btn-success">
                                <i class="fa fa-paper-plane"></i> Submit
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Feedback List -->
            <div class="card shadow mt-4">
                <div class="card-header bg-dark text-white">
                    <h5><i class="fa fa-list"></i> My Feedback</h5>
                </div>
                <div class="card-body">
                    <table class="table table-bordered table-striped">
                        <tr class="table-secondary">
                            <th width="10%">#</th>
                            <th>Feedback</th>
                            <th width="15%">Action</th>
                        </tr>
                        <?php
                        $i = 0;
                        $selFeedback = "SELECT * FROM tbl_feedback WHERE user_id='" . $_SESSION['uid'] . "'";
                        $selData = $Con->query($selFeedback);
                        if ($selData && $selData->num_rows > 0) {
                            while ($selRow = $selData->fetch_assoc()) {
                                $i++;
                        ?>
                        <tr>
                            <td><?php echo $i; ?></td>
                            <td><?php echo $selRow['feedback_content']; ?></td>
                            <td>
                                <a href="Feedback.php?did=<?php echo $selRow['feedback_id']; ?>" 
                                   class="btn btn-sm btn-danger"
                                   onclick="return confirm('Are you sure you want to delete this feedback?');">
                                    <i class="fa fa-trash"></i> Delete
                                </a>
                            </td>
                        </tr>
                        <?php
                            }
                        } else {
                            echo "<tr><td colspan='3' class='text-center text-muted'>No feedback submitted yet</td></tr>";
                        }
                        ?>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include("Footer.php"); ?>
