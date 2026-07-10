<?php
include("../database/db.php");
if(isset($_POST['log'])){
    $email = $_POST['mail'];
    $password = $_POST['pass'];
    $data = "INSERT INTO login
    (email,password)
    VALUES('$email','$password')";
    $final = mysqli_query($connect,$data);
    if($final){
        echo "You Have Successfull Login Your Face Book Account";
    }
    else{
        echo "Please Login First";
    }
    
}



?>