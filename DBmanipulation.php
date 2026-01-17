<?php
include("DB.php");

$sql = "INSERT INTO Students (StudentName, StudentRole)
        VALUES ('Jaime', 'Kingsguard')";

mysqli_query($conn, $sql);

mysqli_close($conn);
?>