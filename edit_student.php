<?php
require_once 'connection.php';
$id = $_GET['id'];
$student = $conn->query("SELECT * FROM students WHERE id='$id'")->fetch_assoc();
?>

<!DOCTYPE html>
<html>

<body>
    <h2>Edit Student</h2>
    <form action="update_student.php" method="POST">
        <input type="hidden" name="id" value="<?= $student['id'] ?>">
        <input type="text" name="name" value="<?= $student['name'] ?>" required>
        <input type="email" name="email" value="<?= $student['email'] ?>" required>
        <input type="text" name="number" value="<?= $student['number'] ?>" required>
        <input type="text" name="subject" value="<?= $student['subject'] ?>" required>
        <input type="text" name="role" value="<?= $student['role'] ?>" required>
        <select name="status" required>
            <option value="active" <?= $student['status'] == 'active' ? 'selected' : '' ?>>Active</option>
            <option value="inactive" <?= $student['status'] == 'inactive' ? 'selected' : '' ?>>Inactive</option>
        </select>
        <button class="btn">Update</button>
    </form>
</body>

</html>