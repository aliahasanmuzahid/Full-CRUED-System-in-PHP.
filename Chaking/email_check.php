<?php 

include "../db.php";
 
$email = $_POST['email'];
$select = $connection->query("SELECT * FROM sign_login WHERE Email='$email'");

if($select->num_rows>0){
    echo "<span>$email</span>". "<span class='text-danger'> This Email Is Alrady Teken</span>";
}
else{
    echo "<span>$email</span>". "<span class='text-success'> This Email Is Valid</span>";
    
}

?>