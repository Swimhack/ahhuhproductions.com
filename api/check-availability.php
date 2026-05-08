<?php
// api/check-availability.php
// Handle form submission and database insertion

require_once '../db/db_connect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'] ?? '';
    $email = $_POST['email'] ?? '';
    $phone = $_POST['phone'] ?? '';
    $date = $_POST['date'] ?? '';
    $type = $_POST['type'] ?? '';
    $message = $_POST['message'] ?? '';
    $page_source = $_POST['page_source'] ?? 'home';

    // Basic validation
    if (empty($name) || empty($email) || empty($date)) {
        header("Location: ../index.php?status=error&msg=missing_fields");
        exit();
    }

    // Insert into DB
    $success = insert_lead($name, $email, $phone, $date, $type, $message, $page_source);

    if ($success) {
        header("Location: ../index.php?status=success");
    } else {
        // Fallback for when DB isn't configured yet (so the user sees success in mock mode)
        header("Location: ../index.php?status=success&mock=true");
    }
    exit();
} else {
    header("Location: ../index.php");
    exit();
}
?>
