<?php
include 'db.php';

$name = $_POST['client_name'];
$position = $_POST['client_position'];
$company = $_POST['client_company'];
$text = $_POST['testimonial_text'];
$rating = $_POST['rating'];

$sql = "INSERT INTO testimonials 
(client_name, client_position, client_company, testimonial_text, rating) 
VALUES (?, ?, ?, ?, ?)";

$stmt = $conn->prepare($sql);
$stmt->bind_param("ssssi", $name, $position, $company, $text, $rating);

if ($stmt->execute()) {
    header("Location: index.php?status=success");
} else {
    header("Location: index.php?status=error");
}
?>