<?php
include '../db_config/dbconn.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Get POST data
    $id = intval($_POST['id']);
    $name= trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    // Validate input
    if (empty($name) || empty($email) || $id <= 0) {
        header('Location: pages/edit_user.php?id=' . $id . '&error=' . urlencode('Please fill in all fields with valid data'));
        exit;
    }

    // Check if student exists
    
    $check_sql = "SELECT id FROM users WHERE id = ?";
    $check_stmt = mysqli_prepare($connection, $check_sql);

    if ($check_stmt) {
        mysqli_stmt_bind_param($check_stmt, "i", $id);
        mysqli_stmt_execute($check_stmt);
        $check_result = mysqli_stmt_get_result($check_stmt);

        if (!mysqli_fetch_assoc($check_result)) {
            mysqli_stmt_close($check_stmt);
            mysqli_close($connection);
            header('Location: ./usermanagement.php?error=' . urlencode('Student not found'));
            exit;
        }
        mysqli_stmt_close($check_stmt);
    }

    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

    // Prepare and execute update query
    $sql = "UPDATE users SET name = ?, email = ?, password = ? WHERE id = ?";
    $stmt = mysqli_prepare($connection, $sql);

    if ($stmt) {
  

        if (!empty($password)) {

        // If password is provided → update everything
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        $sql = "UPDATE users SET name = ?, email = ?, password = ? WHERE id = ?";
        $stmt = mysqli_prepare($connection, $sql);

        if ($stmt) {
            mysqli_stmt_bind_param($stmt, "sssi", $name, $email, $hashedPassword, $id);
        }

    	} else {

        // If password is empty → DO NOT update password
        $sql = "UPDATE users SET name = ?, email = ? WHERE id = ?";
        $stmt = mysqli_prepare($connection, $sql);

        if ($stmt) {
            mysqli_stmt_bind_param($stmt, "ssi", $name, $email, $id);
        }
    }
        	
        if (mysqli_stmt_execute($stmt)) {
            mysqli_stmt_close($stmt);
            mysqli_close($connection);
            header('Location: ./usermanagement.php?success=' . urlencode('Student updated successfully!'));
            exit;
        } else {
            mysqli_stmt_close($stmt);
            mysqli_close($connection);
            header('Location: pages/edit_user.php?id=' . $id . '&error=' . urlencode('Error updating student'));
            exit;
        }
    } else {
        mysqli_close($connection);
        header('Location: pages/edit_user.php?id=' . $id . '&error=' . urlencode('Error preparing statement'));
        exit;
    }
    
    
} else {
    header('Location: ./usermanagement.php?error=' . urlencode('Invalid request method'));
    exit;
}
?>