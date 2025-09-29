<?php
$server = "localhost";
$user = "root";
$psswd = "";
$database = "hotelmanagement";
$port = 3307;

//Getting Connection
$conn = new mysqli($server,$user,$psswd,$database,$port);
if($conn->connect_error){
    die("Connection Failed".$conn->connect_error);
}else
{
    echo "Connected Successfully <br>";
}

$name = $_POST['name'];
$email = $_POST['email'];
$comType = $_POST['complaintType'];
$complaint = $_POST['complaint'];

$sql = "insert into complaints (name, email, complaint_type, complaint_details) values ('$name','$email','$comType','$complaint')";

if($conn->query($sql)===TRUE)
{
        echo "<script type='text/javascript'>
            alert('Success! Your Complaint has been submitted.');
            window.location.href = 'complaint.html';
          </script>";
    exit();
}
else
{
          echo "<script type='text/javascript'>
            alert('Unsuccess! Your complaint Failed.');
            window.location.href = 'complaint.html';
          </script>";
    exit();

}
?>