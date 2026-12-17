<!-- PHP code for site -->
 <?php
// Handle the booking sent by jQuery (keep this above your header)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Make sure every field was filled in
    foreach (['first', 'last', 'email', 'phone', 'service', 'date', 'time'] as $field) {
        if (empty($_POST[$field])) exit('Please fill in every field.');
    }
    if (!filter_var($_POST['email'], FILTER_VALIDATE_EMAIL)) exit('Please enter a valid email.');
 
    // Save the booking. The first line keeps visitors from reading the file.
    $file = 'bookings.php';
    if (!file_exists($file)) file_put_contents($file, "<?php __halt_compiler();\n");
    $saved = file_put_contents($file, json_encode($_POST) . "\n", FILE_APPEND | LOCK_EX);
    exit($saved ? 'success' : 'Sorry, your booking could not be saved.');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book Your Appointment</title>
    <!-- link to css file -->
    <link rel="stylesheet" href="amadorGranite.css">
    <!-- Loads jQuery lib before running code -->
     <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
</head>
<body>
    <header>
        <?php include "amadorGraniteMenu.php"; ?>
        <!-- calls the header -->
        <?php showNav(); ?>
    </header>
    <main class="appointment">
        <main class="booking">
  <h1>Book an Appointment</h1>
  <p>Fill in your details and pick a weekday and time.</p>
 
  <form id="bookingForm">
    <input name="first" placeholder="First name" aria-label="First name" required>
    <input name="last" placeholder="Last name" aria-label="Last name" required>
    <input name="email" type="email" placeholder="Email" aria-label="Email" required>
    <input name="phone" type="tel" placeholder="Phone number" aria-label="Phone number" required>
    <select name="service" aria-label="Service" required>
      <option value="">Service</option>
      <option>Consultation</option>
      <option>Installation</option>
      <option>Repair</option>
    </select>
    <input name="date" id="date" type="date" min="<?= date('Y-m-d', strtotime('+1 day')) ?>" aria-label="Date" required>
 
    <!-- Time slots -->
    <p class="times">
      <?php foreach (['9:00 AM', '10:00 AM', '11:00 AM', '12:00 PM','1:00 PM', '2:00 PM','3:00 PM', '4:00 PM'] as $time): ?>
        <label><input type="radio" name="time" value="<?= $time ?>" required><?= $time ?></label>
      <?php endforeach; ?>
    </p>
 
    <button type="submit">Book appointment</button>
  </form>
 
  <p id="message" role="status"></p>
</main>
    </main>
    <footer>
        <!-- calls the footer -->
        <?php showFooter(); ?>
    </footer>
</body>
</html>