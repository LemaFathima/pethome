<?php
session_start();
include 'db_connect.php';

if ($_SESSION['role'] != 'admin') {
    // Only admins can approve
    header("Location: dashboard.php");
    exit();
}

if (isset($_POST['adoption_id'])) {
    $adoption_id = $_POST['adoption_id'];

    // Step 1: Update adoption status to Approved
    $stmt = $conn->prepare("UPDATE Adoptions SET status='Approved' WHERE id=?");
    $stmt->bind_param("i", $adoption_id);
    $stmt->execute();
    $stmt->close();

    // Step 2: Update pet status to Adopted
    $update = $conn->prepare("UPDATE Pet 
                              SET status='Adopted' 
                              WHERE id=(SELECT pet_id FROM Adoptions WHERE id=?)");
    $update->bind_param("i", $adoption_id);
    $update->execute();
    $update->close();

    // Step 3: Redirect back to admin dashboard
    header("Location: admin_dashboard.php");
    exit();
}
?>