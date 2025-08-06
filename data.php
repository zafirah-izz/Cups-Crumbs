
<?php
    $servername = "localhost";
    $username = "root";
    $password = "";
    $database = "cups_crumbs";

    $conn = new mysqli($servername, $username, $password, $database);

    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    $quantity = $_POST['quantity'];
    $pickupDeliveryDate = $_POST['pickupDeliveryDate'];
    $time = $_POST['time'];
    $additionalNotes = $_POST['additionalNotes'];
    $name = $_POST['name'];
    $phoneNumber = $_POST['phoneNumber'];
    $address = $_POST['address'];


    // Insert data into database
     $sql = "INSERT INTO `order` (quantity, pickupDeliveryDate, time, additionalNotes, name, phoneNumber, address)
    VALUES ('$number', '$quantity', '$pickupDeliveryDate', '$time', '$additionalNotes', '$name', '$phoneNumber', '$address')";

    if ($conn->query($sql) === TRUE) {

        echo "<script>alert('Checkout complete');</script>";

        echo "<script>window.setTimeout(function(){ window.location.href = 'index.html'; }, 1000);</script>";
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
?>
