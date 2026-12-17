<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Amador Granite</title>
    <!-- link to css file -->
    <link rel="stylesheet" href="amadorGranite.css">
    <!-- All images are owned by me and family (obtained permission from parents to use for project) -->
</head>
<body>
    <header>
        <?php include "amadorGraniteMenu.php"; ?>
        <!-- calls the header -->
        <?php showNav(); ?>
    </header>
    <main>
        <!-- Section for basic about -->
        <section class="basicAbout">
            <div class="basicAboutContent">
                <!-- In sitemap it like an about section going to replace to background image with info -->
                <h2>Granite, Marble, & Quartz Counters</h2>
                <p>Quality you can trust, free estimates you deserve</p>
                <a href="bookAppointment.php"></a>
            </div>
        </section>
        <div class="aboutRow">
            <!-- section for services -->
            <section class="services">
                <h2>Our Services</h2>
                <img src="./assets/cabinets.jpg" alt="Cabinets being worked on" class="aboutImage">
                <p>
                    <ul>
                        <li>Wide range of services to enhance your interior design</li>
                        <li>High-quality kitchen countertops available in various colors and styles</li>
                        <li>Elegant vanity countertops to add a touch of sophistication to your bathroom</li>
                        <li>Functional and stylish sinks for your home needs</li>
                        <li>Trust us to provide you with the best products services for your home</li>
                    </ul>
                    <a href="servicesPage.php" class="aboutButton">Learn More</a>
                </p>
            </section>
            <!-- section for latest project -->
            <section class="lastestProjectGallery">
                <h2>Latest Project</h2>
                <img src="./assets/recentKitchen.jpg" alt="kitchen countertop of the lastest project" class="aboutImage">
                <p>Take a look at our latest project, from the initial idea to the finished result. Click below to explore the full project gallery.</p>
                <a href="projectGalleryPage.php" class="aboutButton">View More</a>
            </section>
        </div>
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
        <!-- calls the footer -->
        <?php showFooter(); ?>
    </footer>
</body>
</html>