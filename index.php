<?php
include("config/db.php");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Student Management System</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>

    <h1>Student Management System</h1>

    <h2>Add Student</h2>

    <form action="students.php" method="POST">

        <label>Name:</label>
        <input type="text" name="name" required>

        <br><br>

        <label>Email:</label>
        <input type="email" name="email" required>

        <br><br>

        <label>Phone:</label>
        <input type="text" name="phone" required>

        <br><br>

        <label>Course:</label>
        <input type="text" name="course" required>

        <br><br>

        <button type="submit">Add Student</button>

    </form>
    <script src="assets/js/script.js"></script>

</body>
</html>