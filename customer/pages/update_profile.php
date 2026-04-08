<?php
session_start();
require_once __DIR__ . "/../../config/db.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $full_name = $_POST['full_name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'] ?? '';
    $address = $_POST['address'] ?? '';

    // Handle profile photo upload
    $profile_photo_path = null;
    if (!empty($_FILES['profile_photo']['name'])) {
        $upload_dir = '../uploads/profile_photos/';
        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0755, true);
        }

        $file_name = time() . '_' . basename($_FILES['profile_photo']['name']);
        $target_file = $upload_dir . $file_name;

        if (move_uploaded_file($_FILES['profile_photo']['tmp_name'], $target_file)) {
            $profile_photo_path = 'uploads/profile_photos/' . $file_name;
        }
    }

    try {
        // Update users table
        $sql_user = "UPDATE users SET email = :email WHERE id = :user_id";
        $stmt = $conn->prepare($sql_user);
        $stmt->execute([':email' => $email, ':user_id' => $user_id]);

        // Update customers table
        if ($profile_photo_path) {
            $sql_customer = "UPDATE customers 
                             SET full_name = :full_name, phone = :phone, address = :address, profile_photo = :profile_photo 
                             WHERE user_id = :user_id";
            $stmt = $conn->prepare($sql_customer);
            $stmt->execute([
                ':full_name' => $full_name,
                ':phone' => $phone,
                ':address' => $address,
                ':profile_photo' => $profile_photo_path,
                ':user_id' => $user_id
            ]);
        } else {
            $sql_customer = "UPDATE customers 
                             SET full_name = :full_name, phone = :phone, address = :address 
                             WHERE user_id = :user_id";
            $stmt = $conn->prepare($sql_customer);
            $stmt->execute([
                ':full_name' => $full_name,
                ':phone' => $phone,
                ':address' => $address,
                ':user_id' => $user_id
            ]);
        }

        header("Location: profile.php");
        exit;

    } catch (PDOException $e) {
        echo "Error: " . $e->getMessage();
    }
}
