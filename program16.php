<html>
<head>
<title>Database Connection</title>
</head>
<body>

<?php

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "testdb";
$conn = new mysqli($servername, $username, $password, $dbname); if ($conn->connect_error) {
die("Connection failed: " . $conn->connect_error);
}

if (isset($_POST['submit'])) {
$name = $_POST['name'];
$email = $_POST['email'];
$sql = "INSERT INTO users (name, email) VALUES ('$name', '$email')"; if ($conn->query($sql) === TRUE) {
echo "<p>New record created successfully.</p>";
} else {
 
echo "Error: " . $sql . "<br>" . $conn->error;
}
}

$sql_select = "SELECT * FROM users";
$result = $conn->query($sql_select);

if ($result->num_rows > 0) { echo "<h2>Users:</h2>"; echo "<ul>";
while ($row = $result->fetch_assoc()) {
echo "<li> Name: " . $row["name"] . ", Email: " . $row["email"] . "</li>";
}
echo "</ul>";
} else {
echo "<p>No records found.</p>";
}

$conn->close();
?>

<form method="post" action="">
<label for="name">Name:</label>
<input type="text" name="name" required>
<br>
<label for="email">Email:</label>
<input type="email" name="email" required>
<br>
<input type="submit" name="submit" value="Insert">
</form>

</body>
</html>
