<?php 
include "connection.php";
?>

<!doctype html>
<html lang="en">
  <head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">

    <title>Hello, world!</title>
  </head>
  <body>
  
 <div class="container m-5 shadow">
  <div class="row">
   <div class="col-12">
      <h1 class="bg-warning p-3 text-center">CRUD OPERATION</h1>
    </div>

    <div class="col-12">
       <a class="btn btn-primary" href="register.php">Add User</a>
    </div>


    <div class="row">
       <table class="table m-3">
        <tr>
            <th>Name</th>
            <th>Email</th>
            <th>Password</th>
            <th>Role</th>
            <th>Action</th>
        </tr>
    <?php
    $GetAllUsersRecord = mysqli_query($con,"SELECT * FROM registers");

    // var_dump($GetAllUsersRecord);
    foreach($GetAllUsersRecord as $value){
        ?>
          <tr>
              <td><?php echo $value['name'] ?></td>
              <td><?php echo $value['email'] ?></td>
              <td><?php echo $value['password'] ?></td>
              <td><?php echo $value['role'] ?></td>

              <td>
                  <a class="btn btn-danger" href="code.php?deleteid=<?php echo $value['id'] ?>">Delete</a>
                  <a class="btn btn-success"  href="edituser.php?editid=<?php echo $value['id'] ?>">Edit</a>
                  <!-- <a class="btn btn-success"  href="edituser.php?editid=<?php echo $value['id'] ?>name=<?php echo $value['name'] ?>">Edit</a> -->

              </td>
          </tr>
        <?php
    }
    ?>
  </table>
    </div>
  </div>
 </div>
 
    <!-- Optional JavaScript; choose one of the two! -->

    <!-- Option 1: Bootstrap Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
  </body>
</html>