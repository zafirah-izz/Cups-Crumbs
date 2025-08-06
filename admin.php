<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment Management</title>
    <link rel="stylesheet" href="admin.css">
</head>
<body>
    <h2>Payments</h2>
    <table>
        <tr>
            <th>No.</th>
            <th>Quantity</th>
            <th>Pickup/Delivery Date</th>
            <th>Time</th>
            <th>Additional Notes</th>
            <th>Name</th>
            <th>Phone Number</th>
            <th>Address</th>
        </tr>
        <?php
    // Connect to the database
    $servername = "localhost";
    $username = "root"; // Change to your MySQL username
    $password = ""; // Change to your MySQL password
    $dbname = "cups_crumbs";

    $conn = new mysqli($servername, $username, $password, $dbname);

    // Check connection
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    // Query order table
    $sql = "SELECT quantity, pickupDeliveryDate, time, additionalNotes, name, phoneNumber, address FROM `order`";
    $result = $conn->query($sql);

    // Check for errors
    if (!$result) {
        die("Query failed: " . $conn->error);
    }
    // Counter for serial numbers
    $serialNumber = 1;

    // Check if there are any rows returned
    if ($result->num_rows > 0) {
        // Output data of each row
        while($row = $result->fetch_assoc()) {
            echo "<tr>";
            echo "<td>".$serialNumber."</td>";
            echo "<td>".$row["quantity"]."</td>";
            echo "<td>".$row["pickupDeliveryDate"]."</td>";
            echo "<td>".$row["time"]."</td>";
            echo "<td>".$row["additionalNotes"]."</td>";
            echo "<td>".$row["name"]."</td>";
            echo "<td>".$row["phoneNumber"]."</td>";
            echo "<td>".$row["address"]."</td>";
            $serialNumber++; // Increment serial number for next row
        }
    } else {
        echo "<tr><td colspan='8'>No payments found</td></tr>";
    }
    $conn->close();
?>

    </table>
</body>
</html>