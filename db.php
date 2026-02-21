<?php 
$host="localhost";
$user="root";
$password="";
$database="school";
$conn = mysqli_connect($host,$user,$password,$database);
uf(!$conn){
    die("connection failed:".mysqli_connect_error());

}
?>