<?php
// Database connection file ka path check kar lena
include "../dp.php"; 
session_start();



// 1. Session Check (Agar login nahi hai toh access na mile)
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: admin_login.php");
    exit();
}

// 2. Fetch Admin Data (Jo login hai uski ID se)
// Dhyan rakhna agar table ka naam 'admin' hai ya 'admins'
$admin_id = $_SESSION['admin_id'];
$query = "SELECT * FROM admin WHERE id = '$admin_id'"; 
$result = mysqli_query($conn, $query);
$admin = mysqli_fetch_assoc($result);

// 3. Fallback Data (Agar database mein columns khali hain toh ye dikhega)
$contact = $admin['contact'] ?? '9382053868';
$blood_group = $admin['blood_group'] ?? 'O+';
$dob = $admin['dob'] ?? '01-01-2000';
$qualification = $admin['qualification'] ?? 'Lead Photographer & Studio Manager';
?>

<div style="background: #ffffff; padding: 40px; border-radius: 20px; box-shadow: 0 10px 25px rgba(0,0,0,0.1); font-family: 'Segoe UI', sans-serif; display: flex; gap: 40px; align-items: center; border-top: 6px solid #a5b37c; margin-bottom: 30px;">
    
    
    <div style="text-align: center;">
    <?php 
        // Database se image ka naam nikal rahe hain
        $db_image = trim($admin['image']); 
        // Agar database khali hai toh ankita.jpeg ko default rakha hai
        $final_img = (!empty($db_image)) ? $db_image : "ankita.jpeg";
    ?>
    <img src="assets/images/faces/<?php echo $final_img; ?>" alt="Admin Profile" style="width: 160px; height: 160px; border-radius: 50%; border: 4px solid #d2dcb6; object-fit: cover;">
    
    <h2 style="margin-top: 15px; color: #5b6344; font-weight: bold;"><?php echo $admin['username']; ?></h2>
    <span style="font-size: 11px; color: #a5b37c; background: #f0f3e8; padding: 3px 10px; border-radius: 50px; font-weight: bold; text-transform: uppercase; letter-spacing: 1px;">Studio Administrator</span>
</div>

    <div style="flex: 1; display: grid; grid-template-columns: 1fr 1fr; gap: 20px; border-left: 2px solid #f0f3e8; padding-left: 40px;">
        
        <div class="info-group">
            <label style="color: #a5b37c; font-size: 11px; font-weight: bold; text-transform: uppercase;">Contact Number</label>
            <p style="margin: 5px 0; color: #5b6344; font-size: 15px; font-weight: 500;"><?php echo $contact; ?></p>
        </div>

        <div class="info-group">
            <label style="color: #a5b37c; font-size: 11px; font-weight: bold; text-transform: uppercase;">Date of Birth</label>
            <p style="margin: 5px 0; color: #5b6344; font-size: 15px; font-weight: 500;"><?php echo $dob; ?></p>
        </div>

        <div class="info-group">
            <label style="color: #a5b37c; font-size: 11px; font-weight: bold; text-transform: uppercase;">Blood Group</label>
            <p style="margin: 5px 0; color: #ff6b6b; font-size: 15px; font-weight: bold;"><?php echo $blood_group; ?></p>
        </div>

        <div class="info-group">
            <label style="color: #a5b37c; font-size: 11px; font-weight: bold; text-transform: uppercase;">Qualification</label>
            <p style="margin: 5px 0; color: #5b6344; font-size: 15px; font-weight: 500;"><?php echo $qualification; ?></p>
        </div>

        <div class="info-group" style="grid-column: span 2; margin-top: 10px;">
            <label style="color: #a5b37c; font-size: 11px; font-weight: bold; text-transform: uppercase;">Role & Expertise</label>
            <p style="margin: 5px 0; color: #5b6344; font-size: 14px; opacity: 0.9; line-height: 1.5;">Managing studio operations, lead photographer for high-profile shoots, and client relations. Specialized in wedding and destination photography.</p>
        </div>
        <div class="info-group">
    <label style="color: #a5b37c; font-size: 11px; font-weight: bold; text-transform: uppercase;">Joining Date</label>
    <p style="margin: 5px 0; color: #5b6344; font-size: 15px;">12th June 2023</p>
</div>

<div class="info-group">
    <label style="color: #a5b37c; font-size: 11px; font-weight: bold; text-transform: uppercase;">Primary Camera</label>
    <p style="margin: 5px 0; color: #5b6344; font-size: 15px;">Sony A7 Mark III</p>
</div>


    </div>
</div>

<a href="dashboard.php" style="background: #a5b37c; color: white; padding: 8px 15px; text-decoration: none; border-radius: 5px; font-size: 13px;">← Back to Dashboard</a>