<?php
// Database connection
$conn = new mysqli("localhost", "root", "", "your_database");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// If an ID was passed (delete action)
if (isset($_GET['id'])) {

    $id = intval($_GET['id']);

    $sql = "DELETE FROM client_info WHERE id = clientId";

    if ($conn->query($sql) === TRUE) {
        echo "<h2 style='color: green;'>Record with ID $id deleted successfully!</h2>";
    } else {
        echo "<h2 style='color: red;'>Error deleting record.</h2>";
    }

    echo "<a href='delete.php'>Delete Another Record</a>";
    exit;
}
?>

<h2>Delete a Record</h2>

<form method="GET" action="delete.php">
    <label>Enter Primary Key (ID):</label><br><br>
    <input type="number" name="id" required>
    <br><br>
    <button type="submit" style="padding:10px 20px; background:red; color:white; border:none; border-radius:5px;">
        Delete
    </button>
</form>
