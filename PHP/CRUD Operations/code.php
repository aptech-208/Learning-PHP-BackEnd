<?php 

include "connection.php";
//Get Data From URL

if(isset($_GET['deleteid'])){
   $id = $_GET['deleteid'];

    $query = mysqli_query($con,"DELETE FROM registers WHERE id = '$id'");
    header('location:index.php');

    }



// register process

if(isset($_POST['register'])){
    // var_dump($_POST);

    $name =  $_POST['user_name'];
    $email = $_POST['user_email'];
    $password = $_POST['user_password'];
    $role = "user";


    if($_POST['user_password'] == $_POST['user_retype_password']){
        
        //Now insert into tables
        
        mysqli_query($con,"INSERT INTO registers(name,email,password,role)VALUES('$name','$email','$password','$role')");

        ?>
        <script>
            alert('Account Created Successfully')
            location.assign("register.php")
        </script>
        <?php
    }else{
        ?>

        <script>
            alert('Password And Retypepassword Not Match')
            location.assign("register.php")
        </script>
        <?php
    }
}


//Update User Logic


if(isset($_POST['updateuser'])){

     $id =  $_POST['id'];
     $name =  $_POST['user_name'];
    $email = $_POST['user_email'];
    $password = $_POST['user_password'];
    $role = $_POST['user_role'];



    //query

    $query = mysqli_query($con,"UPDATE registers SET name = '$name',email = '$email' , password= '$password', role= '$role' WHERE id = '$id'");



    ?>

        <script>
            alert('Profile Data Updated Successfully')
            location.assign("index.php")
        </script>
        <?php

    }

?>
