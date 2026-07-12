<?php
include "../dp.php";

$sql = "SELECT * FROM support ORDER BY id DESC";
$result = mysqli_query($conn, $sql);
?>

<h2>Support Messages</h2>

<table border="1" cellpadding="10">
<tr>
    <th>Name</th>
    <th>Email</th>
    <th>Subject</th>
    <th>Message</th>
    <th>Status</th>
</tr>

<?php while($row = mysqli_fetch_assoc($result)) { 
    mysqli_query($conn, "UPDATE support SET status='Read' WHERE id=".$row['id']);
    ?>
<tr>
    <td><?php echo $row['name']; ?></td>
    <td><?php echo $row['email']; ?></td>
    <td><?php echo $row['subject']; ?></td>
    <td><?php echo $row['message']; ?></td>
    <td><?php echo $row['status']; ?></td>
</tr>
<?php } ?>

</table>