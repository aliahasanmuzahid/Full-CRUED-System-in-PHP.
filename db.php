<?php 

    $connection = new mysqli("localhost", "root", "", "class19");
    $connection->query("SET @count := 0");
    $connection->query("UPDATE sign_login SET Id=(@count := @count+1)");
    $connection->query("ALTER TABLE sign_login AUTO_INCREMENT=1");

    // $connection->query("CREATE TABLE sign_login(

    //     Id INT AUTO_INCREMENT PRIMARY KEY,
    //     Name VARCHAR(150) NOT NULL,
    //     Username VARCHAR(150) NOT NULL, 
    //     Email VARCHAR(150) NOT NULL, 
    //     Phone INT(30) NOT NULL,
    //     Age INT(30) NOT NULL,
    //     Location VARCHAR(100) NOT NULL,
    //     Password VARCHAR(200) NOT NULL,
    //     Image VARCHAR(255) NOT NULL
     
    //  )");
?>