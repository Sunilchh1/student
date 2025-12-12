<?php
require_once 'connection.php';

$id = $_POST['id'];
$name = $_POST['name'];
$email = $_POST['email'];
$number = $_POST['number'];
$subject = $_POST['subject'];
$role = $_POST['role'];
$status = $_POST['status'];

$stmt = $conn->prepare("UPDATE students SET name=?, email=?, number=?, subject=?, role=?, status=? WHERE id=?");
$stmt->bind_param("ssssssi", $name, $email, $number, $subject, $role, $status, $id);
$stmt->execute();

header("Location: student.php");
exit;
