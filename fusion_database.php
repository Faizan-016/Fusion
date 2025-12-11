<?php

echo "faizan";

$_Servername = "localhost";
$username = "root";
$password = "";
$database = "fusion_database";

// connection object

$conn = mysqli_connect($_Servername, $username, $password, $database);

if(!$conn){
    die("The db not created." . mysqli_error());
    

}
else{
    echo "The db created.";
}

$sql = "CREATE DATABASE fusion_database";
$result = mysqli_query($conn, $sql);

echo "The result is: ";
echo var_dump($result);
echo "<br>";

if($result){
    echo "The db created.";

}
else{
    echo "The db not created." . mysqli_error($conn);
}


?>