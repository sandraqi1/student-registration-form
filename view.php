<?php
include 'db.php';
?>

<!DOCTYPE html>
<html>
<head>
    <title>View Students</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <h2>Registered Students</h2>

    <table border="1" width="100%">
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>Age</th>
            <th>Date</th>
        </tr>
<?php
$result=mysqli_query($conn, "SELECT*FROM students");
while($row=mysqli_fetch_assoc($result)){
    echo"<tr>";
    echo"<td>".$row['id']."</td>";
    echo"<td>".$row['name']."</td>";
    echo"<td>".$row['email']."</td>";
    echo"<td>".$row['age']."</td>";
    echo"<td>".$row['created_at']."</td>";
    echo"</tr>";
}
?>
  </table>

    <br>
    <a href="index.php">Back to Registration</a>
</div>

</body>
</html>