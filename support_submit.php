<?php
include "dp.php";

$name = $_POST['name'];
$email = $_POST['email'];
$subject = $_POST['subject'];
$message = $_POST['message'];

$sql = "INSERT INTO inquiries (name, email, subject, message)
        VALUES ('$name', '$email', '$subject', '$message')";

if(mysqli_query($conn, $sql)){
    echo "<script>
            alert('Inquiry Submitted Successfully');
            window.location.href='index.php';
          </script>";
}else{
    echo "Error: " . mysqli_error($conn);
}
?>