<?php
    // Any page where it is needed to work with the session must have this code
    session_start();

    // If user_name session variable is empty/DNE it will redirected to the login page
    if(!isset($_SESSION["user_name"])){
        header("Location: mars_login.php");
    }

    // open connection to database
    require_once "db_connection.php";

    try{
        $pdo = new PDO("mysql:host=$db_servername;dbname=$db_databasename;charset=utf8mb4;port=$db_port;" , $db_username, $db_password);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    }
    // if there is an error, "catch" it and show the user a message
    catch (PDOException $e){
        echo "An error occured";
    }

    // query the database for some spaceport
    $sqlStmt = $pdo->query("SELECT spaceportName, location, trackFeature, portCapacity FROM tblspaceports ORDER BY spaceportName;");
    // get an array of the spaceports
    $spaceports = $sqlStmt->fetchAll(PDO::FETCH_ASSOC);

    // query the database for spacecraft
    $sqlStmt = $pdo->query("SELECT spacecraftName, yearBuilt, spacecraftCapacity, status, topSpeed FROM tblspacecraft ORDER BY spacecraftName;");
    // get an array of the spacecrafts
    $spacecrafts = $sqlStmt->fetchAll(PDO::FETCH_ASSOC);

    // query the database for tours
    $sqlStmt = $pdo->query("SELECT tourName, departureDate, durationHours, priceUSD, peopleScheduled FROM tbltours ORDER BY tourName;");
    // get an array of the tours
    $tours = $sqlStmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Employee Portal</title>
    <!-- link to css file -->
    <link rel="stylesheet" href="mars.css">
</head>
<body>
    <header>
        <h1>Red Frontier Expeditions Employee Portal</h1>
        <?php include "mars_menu.php"; ?>
</header>
<main>
    <table>
        <tr>
            <th>Name</th>
            <th>Location</th>
            <th>Track Feature</th>
            <th>Port Capacity</th>
        </tr>
        <?php foreach($spaceports as $row): ?>
            <tr>
                <td><?php echo htmlspecialchars($row["spaceportName"]) ?></td>
                <td><?php echo htmlspecialchars($row["location"]) ?></td>
                <td><?php echo htmlspecialchars($row["trackFeature"]) ?></td>
                <td><?php echo htmlspecialchars($row["portCapacity"]) ?></td>
            </tr>
            <?php endforeach; ?>
    </table>
        <table>
        <tr>
            <th>Name</th>
            <th>Year Built</th>
            <th>Spacecraft Capacity</th>
            <th>Status</th>
            <th>Top Speed</th>
        </tr>
        <?php foreach($spacecrafts as $row): ?>
            <tr>
                <td><?php echo htmlspecialchars($row["spacecraftName"]) ?></td>
                <td><?php echo htmlspecialchars($row["yearBuilt"]) ?></td>
                <td><?php echo htmlspecialchars($row["spacecraftCapacity"]) ?></td>
                <td><?php echo htmlspecialchars($row["status"]) ?></td>
                <td><?php echo htmlspecialchars($row["topSpeed"]) ?></td>
            </tr>
            <?php endforeach; ?>
    </table>
    </table>
        <table>
        <tr>
            <th>Name</th>
            <th>Depature Date</th>
            <th>Duration of Tour</th>
            <th>Price</th>
            <th>People Scheduled</th>
        </tr>
        <?php foreach($tours as $row): ?>
            <tr>
                <td><?php echo htmlspecialchars($row["tourName"]) ?></td>
                <td><?php echo htmlspecialchars($row["departureDate"]) ?></td>
                <td><?php echo htmlspecialchars($row["durationHours"]) ?></td>
                <td><?php echo htmlspecialchars($row["priceUSD"]) ?></td>
                <td><?php echo htmlspecialchars($row["peopleScheduled"]) ?></td>
            </tr>
            <?php endforeach; ?>
    </table>
</main>
</body>
</html>