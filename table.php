<?php
$conn = mysqli_connect("localhost", "root", "", "notice_board");

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

$sql = "CREATE TABLE notice (
    notice_id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(100),
    notice_date DATE,
    category VARCHAR(50),
    description TEXT
)";

if (mysqli_query($conn, $sql)) {
    echo "Notice table created successfully!";
} else {
    echo "Error: " . mysqli_error($conn);
}

mysqli_close($conn);
?>
