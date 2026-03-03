<?php
session_start();
include 'db.php';

if(!isset($_SESSION['admin'])){
    header("Location: login.php");
}
?>

<h1>Admin Dashboard</h1>
<a href="logout.php">Logout</a>

<h2>Total Votes</h2>

<?php
$total = $conn->query("SELECT SUM(votes) as total FROM artists");
$row = $total->fetch_assoc();
echo "<h3>".$row['total']."</h3>";

$artists = $conn->query("SELECT * FROM artists");

while($artist = $artists->fetch_assoc()){
    echo "<p>".$artist['name']." - ".$artist['votes']." votes</p>";
}
?>