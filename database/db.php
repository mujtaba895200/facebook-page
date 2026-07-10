<?php
$host = "localhost";
$username = "root";
$password = "";
$database = "facebook";
echo "Data base connect";
$connect = new mysqli($host,$username,$password,$database);
if($connect->connect_error){
    die("not connected to database".$connect_error);
}
else{
    echo "Connect Successfully";
}

?>