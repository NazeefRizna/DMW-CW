<?php
$server = "localhost";
$user = "root";
$password = "";
$database = "hotelmanagement";
$port = 3307;

//getting connection
$conn = new mysqli($server,$user,$password,$database,$port);

if($conn->connect_error)
{
    die("Connection failed".$conn->connect_error);
}

$sql = "SELECT * from complaints";
$result = $conn->query($sql);

?>
<!DOCTYPE html>
<html>
<head>
    
    <title>Complaints</title>
    <link href="ReceptionistView.css" rel ="stylesheet">
    <link href="header.css" rel ="stylesheet">
</head>
<body>
  <header>

      <img src="logo.png" height="100px" width="150px">

        
        <h1 class="head-title">OkinReach Hotel and Banquets</h1>
        
        <br>
        
            <ul>
                <li><a href="receptionistHome.html" class="links">Home</a></li>
                
                <li><a href="ViewCustomer.php" class="links">Customers</a></li>
                <li><a href="BookingView.php" class="links">Bookings</a></li>
                <li><a href="MessageView.php" class="links">Messages</a></li>
                <li><a href="ComplaintView.php" class="links">Complaints</a></li>
                <li><a href="FeedbackView.php" class="links">Feedbacks</a></li>
            </ul>
      
        
    </header>
    <br><br>
<h2>Complaints</h2>
<div>
<table cellpadding="10">
    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Email</th>
        <th>Complaint Type</th>
        <th>Complaint Details</th>
    </tr>

<?php
if ($result->num_rows > 0) {
    
    while($row = $result->fetch_assoc()) {
        echo "<tr>";
        echo "<td>".$row['complaint_id']."</td>";
        echo "<td>".$row['name']."</td>";
        echo "<td>".$row['email']."</td>";
        echo "<td>".$row['complaint_type']."</td>";
        echo "<td>".$row['complaint_details']."</td>";
        echo "</tr>";
    }
} else {
    echo "<tr><td colspan='5'>No data found</td></tr>";
}
$conn->close();
?>
</table>
</div>
</body>
</html>