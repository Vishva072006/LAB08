<?php
// Database connection
$conn = new mysqli("localhost", "root", "", "your_database");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get all primary keys
$sql = "SELECT * FROM client_info";   // change table + primary key if needed
$result = $conn->query($sql);
?>

<h2>Primary Keys</h2>

<table border="1" cellpadding="8">
    <tr>
        <th>ID (Primary Key)</th>
    </tr>

<?php
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        echo "<tr><td>" . $row['id'] . "</td></tr>";
    }
}
?>

</table>

<?php $conn->close(); ?>
