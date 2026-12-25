
<?php

session_start();

include 'auth_check.php';

if ($_SESSION['role'] != 'admin') {

    header("Location: student.php");
    exit();

}

// Keep your existing mysqli connection
$conn = mysqli_connect(
    "localhost",
    "root",
    "",
    "school_db"
);

// Keep your existing add / list / delete logic here.

?>