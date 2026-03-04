<?php
// CREATED BY ISMAEL HASSANE KARA REG 25/27810 ROLE BACKEND PHP MVC ENGENIERING
require_once "db.php";


$conn = new mysqli("localhost", "root", "", "service_desk");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $client = $_POST['client'];
    $service = $_POST['service'];
    $quantity = $_POST['quantity'];
    $price = $_POST['price'];
    $total = $quantity * $price;

    $stmt = $conn->prepare("INSERT INTO records (client, service, quantity, price, total) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("ssidd", $client, $service, $quantity, $price, $total);
    $stmt->execute();
}
?>

<!-- CREATED BY IRAHOZA DORCAS REG 25/30919 ROLE HTML STRUCTURE ENGENIERING -->



<!DOCTYPE html>
<html>
<head>
    <title>Musanzе Digital Service Desk</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="card">
    <h2>Musanzе Digital Service Desk</h2>

    <form method="POST">
        <input type="text" name="client" placeholder="Client Name" required>

        <select name="service" id="service">
            <option value="Event Ticket">Event Ticket</option>
            <option value="Booking">Booking</option>
            <option value="Order">Order</option>
        </select>

        <input type="number" id="quantity" name="quantity" placeholder="Quantity" required>
        <input type="number" id="price" name="price" placeholder="Price" required>

        <p>Total: <span id="total">0</span> RWF</p>

        <button type="submit">Save Record</button>
    </form>

    <h3>Saved Records</h3>
    <table>
        <tr>
            <th>Client</th>
            <th>Service</th>
            <th>Total</th>
            <th>Date</th>
        </tr>

        <?php
        $result = $conn->query("SELECT * FROM records ORDER BY created_at DESC");
        while ($row = $result->fetch_assoc()) {
            echo "<tr>
                    <td>{$row['client']}</td>
                    <td>{$row['service']}</td>
                    <td>{$row['total']}</td>
                    <td>{$row['created_at']}</td>
                  </tr>";
        }
        ?>
    </table>
</div>

<script src="app.js"></script>
</body>
</html>