<?php
include 'database.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    $courses = isset($_POST['courses']) ? implode(',', $_POST['courses']) : '';
    $user_type = $_POST['user_type'];
    $degree = $_POST['degree'];

    $errors = [];

    // Validation
    if (empty($name)) $errors[] = "Name is required";
    if (empty($username)) $errors[] = "Username is required";
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "Invalid email format";
    if (strlen($password) <= 8) $errors[] = "Password must be at least 8 characters";
    if ($password !== $confirm_password) $errors[] = "Passwords do not match";
    if (empty($courses)) $errors[] = "At least one course must be selected";
    if (!in_array($user_type, ['student', 'teacher'])) $errors[] = "Invalid user type";
    if (!in_array($degree, ['mtech', 'btech', 'degree', 'intermediate'])) $errors[] = "Invalid degree";

    if (empty($errors)) {
        try {
            $pdo = getDbConnection();
            
            // Check for duplicate username
            $stmt = $pdo->prepare("SELECT COUNT(*) FROM users WHERE username = ?");
            $stmt->execute([$username]);
            if ($stmt->fetchColumn() > 0) {
                $errors[] = "Username already exists";
            }

            if (empty($errors)) {
                $hashed_password = password_hash($password, PASSWORD_DEFAULT);
                $stmt = $pdo->prepare(
                    "INSERT INTO users (name, username, email, password, courses, user_type, degree) 
                    VALUES (?, ?, ?, ?, ?, ?, ?)"
                );
                $stmt->execute([$name, $username, $email, $hashed_password, $courses, $user_type, $degree]);

                // Redirect based on user type
                $redirect = $user_type === 'student' ? 'student_dashboard.php' : 'teacher_dashboard.php';
                header("Location: $redirect");
                exit;
            }
        } catch (PDOException $e) {
            $errors[] = "Database error: " . $e->getMessage();
        }
    }

    // Redirect back with errors
    if (!empty($errors)) {
        $error_message = implode('. ', $errors);
        header("Location: index.php?error=" . urlencode($error_message));
        exit;
    }
}
?>