<?php
include("../Connection/Connection.php");
session_start();


$uid = $_SESSION["uid"];
$fid = isset($_GET["fid"]) ? $_GET["fid"] : "";

$selQry = "SELECT c.*, 
                  uf.user_name AS from_user_name, 
                  uf.user_photo AS from_user_photo,
                  ut.user_name AS to_user_name,
                  ut.user_photo AS to_user_photo
                 
           FROM tbl_chat c 
           INNER JOIN tbl_user uf ON uf.user_id = c.from_uid
           INNER JOIN tbl_user ut ON ut.user_id = c.to_uid
           WHERE (c.from_uid = '" . $_SESSION["uid"] . "' OR c.to_uid = '" . $_SESSION["uid"] . "') 
           AND (c.from_uid = '" . $_GET["fid"] . "' OR c.to_uid = '" . $_GET["fid"] . "') 
           ORDER BY c.chat_datetime";	
$result = $Con->query($selQry);
$currentDate = '';

while ($data = $result->fetch_assoc()) {
    $messageDate = date('Y-m-d', strtotime($data["chat_datetime"]));
    if ($messageDate != $currentDate) {
        $currentDate = $messageDate;
        echo "<div class='date-divider'>" . date('M d, Y', strtotime($currentDate)) . "</div>";
    }

    $isSent = $data["from_uid"] == $uid;
    $messageClass = $isSent ? "sent" : "received";
?>
    <div class="message <?php echo $messageClass ?>" data-chat-id="<?php echo $data['chat_id'] ?>">
        <?php if (!empty($data["chat_file"])) { ?>
            <div class="file-preview">
                <?php if (preg_match('/\.(jpg|jpeg|png|gif)$/i', $data["chat_file"])) { ?>
                    <img src="../Assets/Files/Chat/<?php echo $data["chat_file"] ?>" alt="Attachment">
                <?php } else { ?>
                    <a href="../Assets/Files/Chat/<?php echo $data["chat_file"] ?>" target="_blank">Download File</a>
                <?php } ?>
            </div>
        <?php } ?>
        <div class="message-content"><?php echo $data["chat_content"] ?></div>
        <div class="message-time"><?php echo date('h:i A', strtotime($data["chat_datetime"])) ?></div>
        <?php if ($isSent) { ?>
            <span class="delete-btn" onclick="deleteMessage(<?php echo $data['chat_id'] ?>)">
                <i class="fas fa-trash"></i>
            </span>
        <?php } ?>
    </div>
<?php
}
?>