<!DOCTYPE html>
<html>
<head>
    <title>Student Registration</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <h2>Register Student</h2>

    <form action="insert.php" method="POST">
        <input type="text" name="name" placeholder="Enter Name" required>
        <input type="email" name="email" placeholder="Enter Email" required>
        <input type="number" name="age" placeholder="Enter Age" required>
        <button type="submit">Register</button>
    </form>

    <a href="view.php">View Students</a>
</div>

</body>
</html>