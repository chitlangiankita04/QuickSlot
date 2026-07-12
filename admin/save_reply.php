<?php
// 1. Database connection include karein (Jo aapne view_messages.php mein kiya tha)
include "../dp.php"; 

// Agar dp.php mein connection variable ka naam $conn hai toh thik hai, 
// warna check kar lena ki aapne kya rakha hai.

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Timezone set karein taaki Indian time save ho
date_default_timezone_set('Asia/Kolkata');

// 2. Data check karein jo JavaScript ne POST method se bheja hai
if (isset($_POST['email']) && isset($_POST['msg'])) {
    
    // SQL Injection se bachne ke liye string escape karein
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $message = mysqli_real_escape_string($conn, $_POST['msg']);
    $date = date("Y-m-d H:i:s");

    // 3. Database mein save karne ki query
    // Table name: admin_replies
    $sql = "INSERT INTO admin_replies (user_email, reply_message, sent_at) 
            VALUES ('$email', '$message', '$date')";

    if (mysqli_query($conn, $sql)) {
        // JavaScript ko success response bhejein
        echo "Success";
    } else {
        // Agar error aaye toh alert mein dikhega
        echo "Error: " . mysqli_error($conn);
    }
} else {
    echo "Invalid Request: Data missing.";
}

mysqli_close($conn);
?>