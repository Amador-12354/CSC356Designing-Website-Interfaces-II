<?php function showNav()
{
    ?>
<!-- THis is the code for the menu -->
<nav>
    <ul>
        <li></li><img src="./assets/Black Granite.png" alt="Amador Granite logo" width="70" height="70"></a></li>
        <li><a href="homePage.php">Home</a></li>
        <li><a href="servicesPage.php">Services</a></li>
        <li><a href="projectGalleryPage.php">Project Gallery</a></li>
        <li><a href="aboutPage.php">About Us</a></li>
        <a href="employeeLogin.php" class="headerButton">Employee Login</a>
        <a href="bookAppointment.php" class="headerButton">Book an Appointment</a>
    </ul>
</nav>
<?php
}
function showFooter()
{
    ?>
<!-- This is code for footer since it will be used for most of the pages -->
 <div class=footerMain>
            <!-- This is the HTML code for the 1st section which is the contact of compnay -->
            <section class="footerContact">
                <h2>Contact Us:</h2>
                <p>
                    <!-- Info are placeholders -->
                    <a href="tel:1112223333">(111) 222-3333</a><br>
                    <a href="mailto:company@email.com">companyemail@email.com</a>
                </p>
                <h2>Address:</h2>
                <address>
                    123 Main Street, City <br> State Provice, Country
                </address>
            </section>
            <section class="footerHours">
                <h2>Business Hours</h2>
                <p>
                    Mon - Fri: <br> 9AM - 5PM <br> Sat - Sun: <br>Closed
                </p>
            </section>
        </div>
        <div class="footerBottom">
            <!-- Placeholders for socials -->
            <div class=footerSocials>
                <a href="#" aria-label="Instagram">@</a>
                <a href="#" aria-label="Facebook">f</a>
            </div>
            <!-- copyright info -->
            <p class="copyright">@ 2026 Your Website. All rights reserved.</p>
            <!-- These are the privacy policy and terms of service links will lead to nowhere -->

            <div>
                <a href="#">Privacy Policy</a>
                <a href="#">Terms of Service</a>
            </div>
        </div>
<?php
}
?>