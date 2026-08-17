<?php

include("config/db.php");

if (!isset($_GET["id"])) {
    die("Student ID not found.");
}

$id = $_GET["id"];

// Update student
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = $_POST["name"];
    $email = $_POST["email"];
    $phone = $_POST["phone"];
    $course = $_POST["course"];

    $sql = "UPDATE students 
            SET name='$name', email='$email', phone='$phone', course='$course'
            WHERE id=$id";

    if ($conn->query($sql) === TRUE) {
        header("Location: students.php");
        exit();
    } else {
        echo "Error updating student: " . $conn->error;
    }
}

// Student ka current data lana
$sql = "SELECT * FROM students WHERE id=$id";
$result = $conn->query($sql);

if ($result->num_rows == 0) {
    die("Student not found.");
}

$student = $result->fetch_assoc();

?>

<!DOCTYPE html>
<html>

<head>
    <title>Edit Student</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>

    <h1>Edit Student</h1>

    <form method="POST">

        <label>Name:</label>
        <input type="text" name="name"
               value="<?php echo $student['name']; ?>" required>

        <br><br>

        <label>Email:</label>
        <input type="email" name="email"
               value="<?php echo $student['email']; ?>" required>

        <br><br>

        <label>Phone:</label>
        <input type="text" name="phone"
               value="<?php echo $student['phone']; ?>" required>

        <br><br>

        <label>Course:</label>
        <input type="text" name="course"
               value="<?php echo $student['course']; ?>" required>

        <br><br>

        <button type="submit">Update Student</button>

    </form>

    <br>

    <a href="students.php">Back to Students</a>

</body>

</html>