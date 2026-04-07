 <?php
session_start();
include __DIR__ . '/db_connect.php';

if (!isset($_SESSION['username'])) {
    header("Location: login.html");
    exit();
}

$role = $_SESSION['role'];
?>

<!DOCTYPE html>
<html>
<head>
  <title>Dashboard</title>
  <style>
    body { font-family: Arial, sans-serif; background: #f4f4f9; padding: 20px; }
    .box { background: #fff; padding: 20px; margin-bottom: 20px; border-radius: 8px; box-shadow: 0px 4px 8px rgba(0,0,0,0.2); }
    h2 { color: #333; }
    .pet-card { background: #fafafa; padding: 15px; margin: 10px 0; border: 1px solid #ddd; border-radius: 6px; }
  </style>
</head>
<body>
  <h1>Welcome, <?php echo $_SESSION['username']; ?>!</h1>

  <?php if ($role == 'admin') { ?>
    <div class="box">
      <h2>Admin Dashboard</h2>
      <ul>
        <li><a href="manage_pets.php">Manage Pets</a></li>
        <li><a href="view_adoptions.php">View All Adoptions</a></li>
        <li><a href="manage_users.php">Manage Users</a></li>
        <li><a href="reports.php">Generate Reports</a></li>
        <li><a href="logout.php">Logout</a></li>
      </ul>
    </div>
  <?php } elseif ($role == 'staff') { ?>
    <div class="box">
      <h2>Staff Dashboard</h2>
      <ul>
        <li>Update Pet Status (Available, Pending, Adopted)</li>
        <li>Assist with Adoptions</li>
        <li>View Health Records</li>
      </ul>
    </div>
  <?php } else { ?>
    <div class="box">
      <h2>User Dashboard</h2>
      <h3>Available Pets</h3>
      <?php
      $sql = "SELECT * FROM Pet WHERE status='Available'";
      $result = $conn->query($sql);

      if ($result->num_rows > 0) {
          while($row = $result->fetch_assoc()) {
              echo "<div class='pet-card'>";
              echo "<h3>".$row['name']."</h3>";
              echo "<p>Breed: ".$row['breed']."</p>";
              echo "<p>Age: ".$row['age']."</p>";
              // Adopt button now passes pet_id via URL (?id=...)
              echo "<form method='POST' action='adopt.php?id=".$row['id']."'>
                      <button type='submit'>Adopt</button>
                    </form>";
              echo "</div>";
          }
      } else {
          echo "<p>No pets available right now.</p>";
      }
      ?>
    </div>
  <?php } ?>

</body>
</html>