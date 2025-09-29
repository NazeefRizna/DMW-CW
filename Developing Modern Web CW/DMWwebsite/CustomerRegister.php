<?php
$server = "localhost";
$user = "root";
$pass = "";
$dbName = "hotelmanagement";
$port = 3307; 
//getting Connection
$conn = new mysqli($server,$user,$pass,$dbName,$port);

//Check connection
if($conn->connect_error){
    die("Connection Failed: " .$conn->connect_error);
}


$name = $_POST['name'];
$phone = $_POST['phone'];
$email = $_POST['email'];
$username = $_POST['username'];
$passwd = $_POST['passwd'];

//Inserting 
$sql ="Insert  into Customer(name,phone,email,username,password) values ('$name','$phone','$email','$username','$passwd')";

if($conn->query($sql)===TRUE){
    header("Location: login.html");
    exit();
}
else
{
    echo "Error Inserting: ".$conn->error;
}

?>