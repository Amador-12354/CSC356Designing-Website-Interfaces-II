<?php
    // Any page where it is needed to work with the session must have this code
    session_start();

    // If user_name session variable is empty/DNE it will redirected to the login page
    if(!isset($_SESSION["user_name"])){
        header("Location: employeeLogin.php");
    }

    // open connection to database
    require_once "employeeDbConnection.php";

    try{
        $pdo = new PDO("mysql:host=$db_servername;dbname=$db_databasename;charset=utf8mb4;port=$db_port;" , $db_username, $db_password);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    }
    // if there is an error, "catch" it and show the user a message
    catch (PDOException $e){
        echo "An error occured";
    }

    // query the database for some spaceport
    $sqlStmt = $pdo->query("SELECT firstName, lastName, email, phoneNumber, bookingService, bookingDate, bookingTime FROM bookings ORDER BY firstName;");
    // get an array of the spaceports
    $bookings = $sqlStmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Employee Portal</title>
    <!-- link to css file -->
    <link rel="stylesheet" href="amadorGranite.css">
</head>
<body>
    <header>
        <h1> Employee Portal</h1>
        <?php include "amadorGraniteMenu.php"; ?>
</header>
<main>
    <table>
        <tr>
            <th>First Name</th>
            <th>Last Name</th>
            <th>Email</th>
            <th>Phone Number</th>
            <th>Service</th>
            <th>Appointment Date</th>
            <th>Appointment Time</th>

        </tr>
        <?php foreach($bookings as $row): ?>
            <tr>
                <td><?php echo htmlspecialchars($row["firstName"]) ?></td>
                <td><?php echo htmlspecialchars($row["lastName"]) ?></td>
                <td><?php echo htmlspecialchars($row["email"]) ?></td>
                <td><?php echo htmlspecialchars($row["phoneNumber"]) ?></td>
                <td><?php echo htmlspecialchars($row["bookingService"]) ?></td>
                <td><?php echo htmlspecialchars($row["bookingDate"]) ?></td>
                <td><?php echo htmlspecialchars($row["bookingTime"]) ?></td>
            </tr>
            <?php endforeach; ?>
    </table>
</main>
<footer>
    <?php showFooter(); ?>
</footer>
</body>
</html>