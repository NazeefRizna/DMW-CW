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


$username = $_POST['username'];
$pwd = $_POST['pwd'];

$sql = "select * from Customer where username = '$username' ";
$result = $conn->query($sql);
if($result -> num_rows == 1)
{
    $row = $result->fetch_assoc();

    if($pwd == $row['password'])
    {
         echo "<script type='text/javascript'>
            alert('Login Successful');
            window.location.href = 'MyHOMEPAGE.html';
          </script>";
            exit();
    }
    
    else
    {
        echo "<script type='text/javascript'>
            alert('Please Check Username and Password');
            window.location.href = 'login.html';
          </script>";
          exit();
    }
}

?>