<?php
require_once 'connection.php';
$id = $_GET['id'];
$conn->query("DELETE FROM students WHERE id='$id'");
header("Location: student.php");
exit;
