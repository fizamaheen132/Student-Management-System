<?php

include("config/db.php");

if (isset($_GET["id"])) {

    $id = $_GET["id"];

    $sql = "DELETE FROM students WHERE id = $id";

    if ($conn->query($sql) === TRUE) {

        header("Location: students.php");
        exit();

    } else {

        echo "Error deleting student: " . $conn->error;

    }

} else {

    echo "Student ID not found.";

}

?>