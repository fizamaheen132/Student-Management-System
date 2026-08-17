<?php

include("config/db.php");

// Student add karna
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = $_POST["name"];
    $email = $_POST["email"];
    $phone = $_POST["phone"];
    $course = $_POST["course"];

    $sql = "INSERT INTO students (name, email, phone, course)
            VALUES ('$name', '$email', '$phone', '$course')";

    if ($conn->query($sql) === TRUE) {

        // Insert ke baad redirect
        header("Location: students.php");
        exit();

    } else {

        echo "Error: " . $conn->error;

    }
}

// Students database se lana
$result = $conn->query("SELECT * FROM students");

?>

<!DOCTYPE html>
<html>

<head>

    <title>Students List</title>

    <link rel="stylesheet" href="assets/css/style.css">

</head>

<body>

    <h1>Student Management System</h1>

    <h2>All Students</h2>

    <table border="1" cellpadding="10">

        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>Phone</th>
            <th>Course</th>
            <th>Action</th>
        </tr>

        <?php while ($row = $result->fetch_assoc()) { ?>

            <tr>

                <td><?php echo $row["id"]; ?></td>

                <td><?php echo $row["name"]; ?></td>

                <td><?php echo $row["email"]; ?></td>

                <td><?php echo $row["phone"]; ?></td>

                <td><?php echo $row["course"]; ?></td>

                <td>

                    <a href="edit.php?id=<?php echo $row["id"]; ?>">
                        Edit
                    </a>

                    |

                    <a href="delete.php?id=<?php echo $row["id"]; ?>">
                        Delete
                    </a>

                </td>

            </tr>

        <?php } ?>

    </table>

    <br>

    <a href="index.php">Add New Student</a>

</body>

</html>