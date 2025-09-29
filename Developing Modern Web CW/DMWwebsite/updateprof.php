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

$username = $_POST['username'];
$phone = $_POST['phone'];
$email = $_POST['email'];


$sql = "update customer set phone = '$phone' , email = '$email' where username = '$username' ";

if($conn->query($sql)===TRUE)
{
        echo "<script type='text/javascript'>
            alert('Success! Your phone number and email has been updated.');
            window.location.href = 'update prof html.html';
          </script>";
    exit();
}
else
{
          echo "<script type='text/javascript'>
            alert('Unsucess! Update Unsucess.');
            window.location.href = 'update prof html.html';
          </script>";
    exit();

}
?>
