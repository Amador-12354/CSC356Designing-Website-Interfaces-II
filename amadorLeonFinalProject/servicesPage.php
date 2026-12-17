<?php
// Loads menu file 
include "amadorGraniteMenu.php";

// Each services along with what it offers
$services = [
    'Kitchen Countertops' => ['Wide variety of granite, quartz, and marble', 'Custom measurements', 'Professional installation'],
    'Vanity Countertops'  => ['Single or double sink', 'Many colors to choose from', 'Custom sizing'],
    'Sinks'               => ['Undermount or drop-in', 'Kitchen and bathroom styles', 'Clean, sealed fit'],
    'Cabinet Services'    => ['Cabinet installation', 'Hardware updates', 'Repairs and adjustments'],
    'Commercial'          => ['Offices and storefronts', 'Durable surfaces', 'Flexible scheduling'],
    'Residential'         => ['Kitchens and bathrooms', 'Remodels and new builds', 'Design guidance'],
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Our Services</title>
    <link rel="stylesheet" href="amadorGranite.css">
</head>
<body>
    <header>
        <?php showNav(); ?>
    </header>
    <div class="page">
        <img class="sideImage Left" src="./assets/sideImageOne.jpg" alt="kitchen with granite countertop">
        <img class="sideImage Right" src="./assets/sideImageTwo.jpg" alt="Fireplace with backsplash and granite mantel">
        <main class="services">
            <h1>Our Services</h1>
            <p>Choose a service and book your free estimate. <br> PRICES VARY FROM CUSTOMER TO CUSTOMER</p>
            <div class="cards">
                <!-- PHP builds one card for each service -->
                <?php foreach ($services as $name => $features): ?>
                    <section class="card">
                        <h2><?= $name ?></h2>
                        <ul>
                            <?php foreach ($features as $feature): ?>
                                <li><?= $feature ?></li>
                            <?php endforeach; ?>
                        </ul>
                        <!-- Sends the chosen service to the booking page -->
                        <a class="button" href="bookAppointment.php?service=<?= urlencode($name) ?>">Free estimate</a>
                    </section>
                <?php endforeach; ?>
            </div>
        </main>
    </div>

    <footer>
        <?php showFooter(); ?>
    </footer>
</body>
</html>