 <?php
include 'db_connect.php';
session_start();

// Security: Only Admin
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit();
}

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);

    // Attempt to delete
    $sql = "DELETE FROM pet WHERE id = $id";

    if (mysqli_query($conn, $sql)) {
        // SUCCESS: Redirect back to the MANAGEMENT table, not the dashboard
        header("Location: manage_pets.php?msg=deleted");
        exit();
    } else {
        // ERROR: This happens if the pet is ADOPTED (Foreign Key Constraint)
        echo "<div style='background:#121212; color:white; height:100vh; padding:50px; font-family:sans-serif;'>
                <h2 style='color:#ef4444;'>Cannot Delete Pet</h2>
                <p>Reason: This pet has an adoption record. You cannot delete it due to <b>Referential Integrity</b>.</p>
                <br>
                <a href='manage_pets.php' style='color:#ff9f43; text-decoration:none;'>← Back to Pet Management</a>
              </div>";
    }
} else {
    header("Location: manage_pets.php");
}
?>