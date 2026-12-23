<?php
require "connect.php";
$error = "";

if (isset($_POST["name"])) {
    if ($_POST["name"] == "") {
        $error = "Name is required";
    } else {
        $stmt = $pdo->prepare("INSERT INTO exam_books (tiles, pages) VALUES (?, ?, ?)");
        $stmt->execute([$_POST["titles"], $_POST["pages"]]);
        header("Location: index.php");
        exit;
    }
}
?>
<!DOCTYPE html>
$conn = new mysqli($servername, $username, $password, $dbname);
// Check connection
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}
$sql = "INSERT INTO exam_books (bookID, title, pages) VALUES (?, ?, ?)";

// Prepare the SQL query template
if($stmt = $conn->prepare($sql)) {
  // Bind parameters
  $stmt->bind_param("sss", $title, $pages);

  // Set parameters and execute
  $title = "Freshers";
  $pages = "190";
  $stmt->execute();

$sql = "SELECT bookID, title, pages FROM exam_books";
// Execute the SQL query
$result = $conn->query($sql);

// Process the result set
if ($result->num_rows > 0) {
  // Output data of each row
  while($row = $result->fetch_assoc()) {
    echo "id: " . $row["bookID"]. " - Name: " . $row["title"]. " " . $row["pages"]. "<br>";
  }
} else {
  echo "0 results";
}
<head>
<title><h1>TITLe</h1 class="under"></title>
<link rel="stylesheet" href="style.css">
</head>
<body>
	<div class="card">
    <p><?= $error ?></p>
    <form method="post">
        <label>Titles</label> <input type="text" name="titles">
        <label>Pages</label> <input type="pages" name="pages">
        <select name="books">
            <option>Freshers</option>
            <option>ALone </option>
        </select>
        <button>Save</button>
    </form>
</div>
<table>
    <tr><th>titles</th><th>pages</th>
    <?php foreach ($pdo->query("SELECT * FROM exam_books") as $s): ?>
    <tr>
        <td><?= htmlspecialchars($s["titles"]) ?></td>
        <td><?= htmlspecialchars($s["pages"]) ?></td>
        <td>
            </form>
        </td>
    </tr>
    
    <?php endforeach; ?>