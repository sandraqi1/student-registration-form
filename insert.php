<?php
include 'db.php';
if($_SERVER["REQUEST_METHOD"]=="POST"){
    $name=$_POST['name'];
    $email=$_POST['email'];
    $age=$_POST['age'];
    $sql ="INSERT INTO students(name,email,age) VALUES('$name','$email,'$age')";
    if (mysqli_query($conn,$sql)){
        echo"Student Registered Successfully!";
        echo"<br><a href='index.php'>Go back</a>";
    }
    else{
        echo "Error:".mysqli_error($conn);
    }
}
?>