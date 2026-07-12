<?php
session_start();
include "../dp.php"; // Database connection path check kar lena

if(!isset($_SESSION['admin_logged_in'])){
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>QuickSlot | Customer Inquiries</title>
    <link rel="stylesheet" href="assets/vendors/mdi/css/materialdesignicons.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="shortcut icon" href="assets/images/anki.jpeg" />
</head>
<body>
    <div class="container-scroller">
      <?php include "navbar.php"; ?>
      
      <div class="container-fluid page-body-wrapper">
        <?php include "sidebar.php"; ?>

        <div class="main-panel">
          <div class="content-wrapper">
            
            <div class="page-header" style="justify-content: center; display: flex; width: 100%;">
              <h3 class="page-title" style="color:white; text-align:center; width:100%; margin-bottom: 20px;">
                Customer Inquiries & Messages
              </h3>
            </div>

            <div class="row">
              <div class="col-12 grid-margin">
                <div class="card" style="background-color: #a5b37c; border: 1px solid #a5b37c;">
                  <div class="card-body">
                    <h4 class="card-title" style="color: white;">Recent Messages</h4>
                    <div class="table-responsive">
                      <table class="table" style="color: white;">
                        <thead>
                          <tr style="color: #a5b37c;">
                            <th> Client Name </th>
                            <th> Email </th>
                            <th> Subject </th>
                            <th> Message </th>
                            <th> Date </th>
                            <th style="text-align: center;"> Action </th>
                          </tr>
                        </thead>
                        <tbody>
                          <?php
                          $res = mysqli_query($conn, "SELECT * FROM inquiries ORDER BY id DESC");
                          if(mysqli_num_rows($res) > 0) {
                            while($row = mysqli_fetch_assoc($res)) {
                          ?>
                          <tr>
                            <td> <b><?php echo $row['name']; ?></b> </td>
                            <td> <?php echo $row['email']; ?> </td>
                            <td> <?php echo $row['subject']; ?> </td>
                            <td style="max-width: 250px; white-space: normal;"> <?php echo $row['message']; ?> </td>
                            <td> <?php echo date('d M Y', strtotime($row['created_at'])); ?> </td>
                            <td style="text-align: center;">
                              <button type="button" class="btn btn-sm" 
                                      style="background-color: #a5b37c; color: white; font-weight: bold;"
                                      onclick="openReplyModal('<?php echo $row['email']; ?>', '<?php echo addslashes($row['subject']); ?>')">
                                <i class="mdi mdi-reply me-1"></i> Reply
                              </button>
                            </td>
                          </tr>
                          <?php 
                            }
                          } else {
                            echo "<tr><td colspan='6' style='text-align:center; color:white;'>No inquiries found.</td></tr>";
                          }
                          ?>
                        </tbody>
                      </table>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <div id="replyModal" style="display:none; position:fixed; z-index:9999; left:0; top:0; width:100%; height:100%; background: rgba(0,0,0,0.8);">
        <div style="background: #a5b37c; margin: 10% auto; padding: 30px; border: 2px solid #a5b37c; width: 45%; border-radius: 12px; color: white; box-shadow: 0px 0px 20px rgba(0,0,0,0.5);">
            
            <p><strong>To:</strong> <span id="modal_email" style="color: #d8f3dc;"></span></p>
            <p><strong>Subject:</strong> <span id="modal_subject" style="color: #d8f3dc;"></span></p>
            
           <div class="form-group" style="margin-top: 20px; position: relative; width: 100%;">
                <textarea id="reply_msg" class="form-control" rows="6" placeholder="Type your reply here..." 
                    style="background: white; color: #a5b37c; border-radius: 8px; padding: 10px 10px 45px 10px; width: 100%; border: 1px solid #ddd; resize: none;">
                </textarea>
                
                <button type="button" id="send_reply_btn" 
                    style="position: absolute; bottom: 10px; right: 15px; background: #a5b37c; color: white; border: none; width: 35px; height: 35px; border-radius: 50%; cursor: pointer; display: flex; align-items: center; justify-content: center; box-shadow: 0 2px 5px rgba(0,0,0,0.1);">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16">
                        <path d="M15.854.146a.5.5 0 0 1 .11.54l-5.819 14.547a.75.75 0 0 1-1.329.124l-3.178-4.995L.643 7.184a.75.75 0 0 1 .124-1.33L15.314.037a.5.5 0 0 1 .54.11ZM6.636 10.07l2.761 4.338L14.13 2.576 6.636 10.07Zm6.787-8.201L1.591 6.602l4.339 2.76 7.494-7.493Z"/>
                    </svg>
                </button>
            </div>
            
            <div style="text-align: right; margin-top: 20px;">
                <button class="btn btn-secondary" onclick="closeModal()" style="margin-right: 10px; background-color: #606845; color: white; border:none;">Close</button>
                <button class="btn" style="background: #606845; color: white; font-weight: bold;" onclick="sendToGmail()">Open in Gmail</button>
            </div>
        </div>
    </div>

    <script src="assets/vendors/js/vendor.bundle.base.js"></script>
    <script src="assets/js/off-canvas.js"></script>
    <script src="assets/js/misc.js"></script>

    <script>
    function openReplyModal(email, subject) {
        document.getElementById('modal_email').innerText = email;
        document.getElementById('modal_subject').innerText = "Reply: " + subject;
        document.getElementById('reply_msg').value = ""; // Clear previous text
        document.getElementById('replyModal').style.display = "block";
    }

    function closeModal() {
        document.getElementById('replyModal').style.display = "none";
    }

    // --- QUICK SEND LOGIC (AJAX) ---
    document.getElementById('send_reply_btn').addEventListener('click', function() {
        var email = document.getElementById('modal_email').innerText;
        var msg = document.getElementById('reply_msg').value;

        if(msg.trim() === "") {
            alert("Please type a message first!");
            return;
        }

        // Send icon animation/loading state
        var btn = this;
        btn.disabled = true;
        btn.style.opacity = "0.5";

        var xhr = new XMLHttpRequest();
        xhr.open("POST", "save_reply.php", true);
        xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
        
        xhr.onreadystatechange = function() {
            if (xhr.readyState === 4 && xhr.status === 200) {
                alert("Reply saved successfully to database!");
                btn.disabled = false;
                btn.style.opacity = "1";
                closeModal();
            }
        };
        xhr.send("email=" + encodeURIComponent(email) + "&msg=" + encodeURIComponent(msg));
    });

    function sendToGmail() {
        var email = document.getElementById('modal_email').innerText;
        var subject = document.getElementById('modal_subject').innerText;
        var body = document.getElementById('reply_msg').value;
        
        var gmailLink = "https://mail.google.com/mail/?view=cm&fs=1&to=" + email + "&su=" + encodeURIComponent(subject) + "&body=" + encodeURIComponent(body);
        window.open(gmailLink, '_blank');
        closeModal();
    }

    window.onclick = function(event) {
        var modal = document.getElementById('replyModal');
        if (event.target == modal) {
            closeModal();
        }
    }
    </script>
</body>
</html>