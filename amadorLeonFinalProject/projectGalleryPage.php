<?php
// Load your menu file (provides showNav and showFooter)
include "amadorGraniteMenu.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Project Gallery</title>
    <link rel="stylesheet" href="amadorGranite.css">
</head>
<body>
    <header>
        <?php showNav(); ?>
    </header>
 
    <main class="gallery">
        <h1>Our Works</h1>
        <p>Take a look at some of our recent projects.</p>
 
        <!-- ROW 1: three photos -->
        <div class="row">
            <figure class="photo">
                <img src="./assets/galleryImageFour.jpg" alt="Bathroom countertop">
            </figure>
            <figure class="photo">
                <img src="./assets/recentKitchen.jpg" alt="kitchen with white quartz">
            </figure>
            <figure class="photo">
               <img src="./assets/cabinets.jpg" alt="installation of new cabinets">
            </figure>
        </div>
 
        <!-- ROW 2: two photos -->
        <div class="row">
            <figure class="photo">
                <img src="./assets/kitchenHomePage.jpg" alt="Kitchen counterop that is made of quartz">
            </figure>
            <figure class="photo">
                <img src="./assets/sideImageTwo.jpg" alt="Fireplace with some backsplash and black mantel">
            </figure>
        </div>
    </main>
 
    <footer>
        <?php showFooter(); ?>
    </footer>
</body>
</html>
 