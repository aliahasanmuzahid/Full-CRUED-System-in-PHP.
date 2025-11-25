<?php 

include "../db.php";
$username = $_POST['username'];
$select = $connection->query("SELECT * FROM sign_login WHERE Username='$username'");

if($select->num_rows>0){
    echo "<span>$username</span>" . " <span class='text-danger'>This Username is Alrady Teken</span>";
}
else{
    echo "<span>$username</span>" . " <span class='text-success'>This Username is Valid</span>";

}



?>