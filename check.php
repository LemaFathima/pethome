 <?php
include 'db_connect.php';

echo "<h2>System Check</h2>";

// Check 1: Is the connection variable alive?
if (isset($conn)) {
    echo "✅ Connection variable is defined.<br>";
}

// Check 2: Can we see the tables?
$result = mysqli_query($conn, "SHOW TABLES");
if ($result) {
    echo "✅ I can see your tables:<br>";
    while($row = mysqli_fetch_array($result)) {
        echo "- " . $row[0] . "<br>";
    }
} else {
    echo "❌ I connected, but I can't find any tables. Error: " . mysqli_error($conn);
}
?>