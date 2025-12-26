<?php
$host ="localhost";
$username = "root";
$password = "";
$database_name = "testdatabase";

$connection = new mysqli($host,$username,$password,$database_name);

if(isset($_POST ["login"])){
        $username = $_POST ["username"];
        $password = $_POST ["password"];

        $Statements = $connection->Prepare ("SELECT * FROM users WHERE username = ? AND password = ?");
        
        $Statements->bind_param("ss", $username,$password );

        $Statements->execute();

        $result = $Statements->get_result();

        if($result->num_rows>=1){
            echo "login data true";
        }else {
            echo "login data false";
        }
    $Statements->close();
}

