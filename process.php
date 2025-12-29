<?php
$conn = mysqli_connect("localhost", "root", "", "crispdm_db");
if (!$conn) { die("DB connection failed: " . mysqli_connect_error()); }

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = mysqli_real_escape_string($conn, $_POST["name"] ?? "");
    $email = mysqli_real_escape_string($conn, $_POST["email"] ?? "");
    $message = mysqli_real_escape_string($conn, $_POST["message"] ?? "");

    if ($name === "" || $email === "" || $message === "") {
        mysqli_close($conn);
        die("Please fill in all fields.");
    }

    $sql = "INSERT INTO feedback (name, email, message) VALUES ('$name', '$email', '$message')";
    if (mysqli_query($conn, $sql)) {
        mysqli_close($conn);
        header("Location: view_feedback.php"); // lepas submit terus pergi list
        exit;
    } else {
        mysqli_close($conn);
        die("Insert failed: " . mysqli_error($conn));
    }
}

mysqli_close($conn);
die("Invalid request.");
?>
