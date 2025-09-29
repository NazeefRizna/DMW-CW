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
$message = $_POST['message'];


$sql = "insert into contact_us (name, email, message) values ('$name','$email','$message')";

if($conn->query($sql)===TRUE)
{
        echo "<script type='text/javascript'>
            alert('Success! Your Message has been submitted.');
            window.location.href = 'contactus.html';
          </script>";
    exit();
}
else
{
          echo "<script type='text/javascript'>
            alert('Success! Your Message submission Failed.');
            window.location.href = 'contactus.html';
          </script>";
    exit();

}
?>
