<?php
require_once 'connection.php';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'] ?? '';
    $email = $_POST['email'] ?? '';
    $number = $_POST['number'] ?? '';
    $subject = $_POST['subject'] ?? '';
    $role = $_POST['role'] ?? 'student';
    $status = $_POST['status'] ?? 'active';

    if ($name && $email && $number && $subject && $role && $status) {
        $stmt = $conn->prepare("INSERT INTO students (name, email, number, subject, role, status) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("ssssss", $name, $email, $number, $subject, $role, $status);
        $stmt->execute();
        header("Location: student.php");
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Student Enrollment</title>
    <style>
        body {
            font-family: Arial;
            margin: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        table,
        th,
        td {
            border: 1px solid #ddd;
        }

        th,
        td {
            padding: 10px;
            text-align: left;
        }

        th {
            background: #343a40;
            color: white;
        }

        .btn {
            padding: 8px 12px;
            background: #2563eb;
            color: white;
            text-decoration: none;
            border-radius: 4px;
        }

        .btn-edit {
            background: #f59e0b;
        }

        .btn-delete {
            background: #dc2626;
        }

        form {
            margin-bottom: 20px;
        }

        input,
        select {
            padding: 8px;
            margin: 5px;
            width: 200px;
        }
    </style>
</head>

<body>

    <h2>Student Enrollment</h2>

    <form method="POST">
        <input type="text" name="name" placeholder="Student Name" required>
        <input type="email" name="email" placeholder="Email" required>
        <input type="text" name="number" placeholder="Phone Number" required>
        <input type="text" name="subject" placeholder="Subject" required>
        <input type="text" name="role" placeholder="Role (e.g., Student)" required>
        <select name="status" required>
            <option value="active">Active</option>
            <option value="inactive">Inactive</option>
        </select>
        <button type="submit" class="btn">Add Student</button>
    </form>

    <table>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>Number</th>
            <th>Subject</th>
            <th>Role</th>
            <th>Status</th>
            <th>Actions</th>
        </tr>

        <?php
        $students = $conn->query("SELECT * FROM students");
        while ($row = $students->fetch_assoc()):
        ?>
            <tr>
                <td><?= $row['id'] ?></td>
                <td><?= $row['name'] ?></td>
                <td><?= $row['email'] ?></td>
                <td><?= $row['number'] ?></td>
                <td><?= $row['subject'] ?></td>
                <td><?= $row['role'] ?></td>
                <td><?= $row['status'] ?></td>
                <td>
                    <a class="btn btn-edit" href="edit_student.php?id=<?= $row['id'] ?>">Edit</a>
                    <a class="btn btn-delete" href="delete_student.php?id=<?= $row['id'] ?>"
                        onclick="return confirm('Delete this student?')">Delete</a>
                </td>
            </tr>
        <?php endwhile; ?>
    </table>

</body>

</html>