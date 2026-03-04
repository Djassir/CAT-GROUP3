<?php

// created by moussa djassir fadoul reg 25/30699 UI/UX DESIGNER


require_once "db.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $client = $_POST['client'];
    $service = $_POST['service'];
    $quantity = (int) $_POST['quantity'];
    $price = (float) $_POST['price'];
    $total = $quantity * $price;

    $stmt = $conn->prepare(
        "INSERT INTO records (client, service, quantity, price, total) 
         VALUES (?, ?, ?, ?, ?)"
    );

    $stmt->bind_param("ssidd", $client, $service, $quantity, $price, $total);

    if ($stmt->execute()) {
        header("Location: index.php?success=1");
        exit();
    } else {
        echo "Error: " . $stmt->error;
    }

    $stmt->close();
}

$conn->close();
?>