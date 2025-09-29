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

$arrival = $_POST['arrival'];
$leaving = $_POST['leaving'];
$roomType = $_POST['roomType'];
$noofpeople = $_POST['noOfRoom'];
$swimmingPool = $_POST['option1'] ?? 'no';
$food = $_POST['option2'] ?? 'no';
$wifi = $_POST['option3'] ?? 'no';
$gym = $_POST['option4'] ?? 'no';
//sql query 
$sql = "insert into bookings (arrival_date, leaving_date, room_type, no_of_rooms,swimmingpool, food, wifi, gym ) values ('$arrival','$leaving','$roomType','$noofpeople','$swimmingPool','$food','$wifi','$gym')";

if($conn->query($sql)===TRUE)
{
        echo "<script type='text/javascript'>
            alert('Success! Your Booking has been submitted.');
            window.location.href = 'BookingPage.html';
          </script>";
    exit();
}
else
{
          echo "<script type='text/javascript'>
            alert('Success! Your Booking Failed.');
            window.location.href = 'BookingPage.html';
          </script>";
    exit();

}
?>