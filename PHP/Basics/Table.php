<?php 


// $name = "Abc";
// $age= 20;
// $price = 100.5;
// $ismale = true;
// $isnull = null;


//Index Array
 $users = [
    ["Abc","Abc@gmail.com","Abc123","Saddar"],
    ["Ahmed","Ahmed@gmail.com","Ahmed123","DHA"]
 ]

//echo $users[3];

//Associative Array

// $users = ["name" => "Abc","email" => "abc@gmail.com","pass" => "abc123","address"=> "saddar","phone"=>3032259008];

//foreach
// echo $users['email'];



// foreach($users as $value){
//     echo $value;
// }

// var_dump($users);
?>

<table border="1">
    <tr>
        <th>Name</th>
        <th>Email</th>
        <th>Password</th>
        <th>Address</th>
    </tr>
    <?php
                foreach($users as $value){
                        ?>
        <tr>
        
                        <td><?php echo $value[0] ?></td>
                         <td><?php echo $value[1] ?></td>
                         <td><?php echo $value[2] ?></td>
                         <td><?php echo $value[3] ?></td>
                        
        </tr>
        <?php 
            } 
        ?>
</table>