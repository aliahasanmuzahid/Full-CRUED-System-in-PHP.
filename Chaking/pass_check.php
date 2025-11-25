<?php

    $create_pass = $_POST['create_pass'];

    if($create_pass < 4){
        echo "<span class='text-danger'>Please Use Storng Password</span>";
    }
    else if($create_pass < 8){
        echo "<span class='text-info'>Week Password</span>";

    }
    else{
        echo "<span class='text-success'>Storng Password</span>";

    }


?>