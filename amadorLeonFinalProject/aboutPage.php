<?php
// Load your menu file (provides showNav and showFooter)
include "amadorGraniteMenu.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us</title>
    <link rel="stylesheet" href="amadorGranite.css">
</head>
<body>
    <header>
        <?php showNav(); ?>
    </header>
 
    <main class="about">
        <h1>About Us</h1>
        <figure class="banner">
            <img src="./assets/familyPic.jpg" alt="Image of the Amador Family">
        </figure>
 
        <p>Established in 2017, we’re a family-owned company dedicated to quality craftsmanship and dependable service. Every project is cut by hand and completed with care. We provide kitchen countertop services, bathroom work, cabinet installation, and sink installation for both residential and commercial spaces.</p>
 
        <section class="customerReviews">
            <h2>Customer Reviews</h2>
            <ul>
                <li>The whole process was smooth, and the final result exceeded my expectations. <br> - Jordan Lee</li>
                <li>Great communication, thoughtful attention to detail, and a result I’m proud to show off. <br> - Taylor Morgan</li>
                <li>They understood what I was looking for and brought the idea together beautifully.<br> - Casey Rivera</li>
            </ul>
         </section>
    </main>
 
    <footer>
        <?php showFooter(); ?>
    </footer>
</body>
</html>