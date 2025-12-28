<?php
require 'db.php';

$message = "";

if (isset($_POST['register'])) {
    $student_id = $_POST['student_id'];
    $full_name = $_POST['name'];
    $password = $_POST['password'];

    //  Check if student_id already exists
    $checkSql = "SELECT student_id FROM students WHERE student_id = ?";
    $checkStmt = $pdo->prepare($checkSql);
    $checkStmt->execute([$student_id]);

    if ($checkStmt->rowCount() > 0) {
        $message = "Student ID already exists. Please use a different ID.";
    } else {
        // Hash password
        $hash = password_hash($password, PASSWORD_BCRYPT);

        // Insert new student
        $sql = "INSERT INTO students (student_id, full_name, password_hash)
                VALUES (?, ?, ?)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$student_id, $full_name, $hash]);

        header("Location: login.php");
        exit();
    }
}
?>

<!-- Simple message display -->
<?php if ($message != "") echo "<p style='color:red;'>$message</p>"; ?>

<form method="post">
    Student ID: <input type="text" name="student_id" required><br><br>
    Name: <input type="text" name="name" required><br><br>
    Password: <input type="password" name="password" required><br><br>
    <button name="register">Register</button>
</form>
