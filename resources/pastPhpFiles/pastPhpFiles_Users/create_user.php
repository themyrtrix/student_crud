<?php
include '../db_config/dbconn.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Get POST data
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    // Validate input
    if (empty($name) || empty($email) || empty($password) ) {
        header('Location: usermanagement.php?error=' . urlencode('Please fill in all fields with valid data'));
        exit;
    }

    
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);
    

    // Prepare and execute insert query
    $sql = "INSERT INTO users (name, email, password) VALUES (?, ?, ?)";


    $stmt = mysqli_prepare($connection, $sql);

    if ($stmt) {
        mysqli_stmt_bind_param($stmt, "sss", $name, $email, $hashed_password);

        if (mysqli_stmt_execute($stmt)) {
            mysqli_stmt_close($stmt);
            mysqli_close($connection);
            header('Location: usermanagement.php?success=' . urlencode('User created successfully!'));
            exit;
        } else {
            mysqli_stmt_close($stmt);
            mysqli_close($connection);
            header('Location: usermanagement.php?error=' . urlencode('Error creating user: ' . mysqli_error($connection)));
            exit;
        } 
    } else {
        mysqli_close($connection);
        header('Location: usermanagement.php?error=' . urlencode('Error preparing statement: ' . mysqli_error($connection)));
        exit;
    }
} else {
    header('Location: usermanagement.php?error=' . urlencode('Invalid request method'));
    exit;
}
?>