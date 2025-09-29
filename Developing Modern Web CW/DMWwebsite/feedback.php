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
$feedback = $_POST['details'];


$sql = "insert into feedback (name, email, feedback) values ('$name','$email','$feedback')";

if($conn->query($sql)===TRUE)
{
        echo "<script type='text/javascript'>
            alert('Success! Your Feedback has been submitted.');
            window.location.href = 'feedback.html';
          </script>";
    exit();
}
else
{
          echo "<script type='text/javascript'>
            alert('Success! Your Feedback submission Failed.');
            window.location.href = 'feedback.html';
          </script>";
    exit();

}
?>
