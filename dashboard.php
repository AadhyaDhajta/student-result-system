<?php
session_start();
include("db.php");

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
}

$username = $_SESSION['username'];
$sql = "SELECT * FROM students WHERE username='$username'";
$result = $conn->query($sql);
$row = $result->fetch_assoc();
?>

<h2>Welcome <?php echo $row['name']; ?></h2>

<table border="1">
<tr>
    <th>Subject 1</th>
    <th>Subject 2</th>
    <th>Subject 3</th>
    <th>Subject 4</th>
    <th>Subject 5</th>
</tr>

<tr>
    <td><?php echo $row['subject1']; ?></td>
    <td><?php echo $row['subject2']; ?></td>
    <td><?php echo $row['subject3']; ?></td>
    <td><?php echo $row['subject4']; ?></td>
    <td><?php echo $row['subject5']; ?></td>
</tr>
</table>

<a href="logout.php">Logout</a>