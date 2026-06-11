<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "im102_week1";
 
$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("<b>Connection failed:</b> " . $conn->connect_error);
}
 
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name   = $_POST['name'];
    $course = $_POST['course'];
    $year   = $_POST['year'];
 
    $sql = "INSERT INTO students (name, course, year) VALUES ('$name', '$course', '$year')";
    if (!$conn->query($sql)) {
        die("<b>Insert failed:</b> " . $conn->error);
    }
}
 
$sql    = "SELECT * FROM students ORDER BY id ASC";
$result = $conn->query($sql);
if (!$result) {
    die("<b>Query failed:</b> " . $conn->error . "<br>Make sure the <b>im102_week1</b> database and <b>students</b> table exist.");
}
?>