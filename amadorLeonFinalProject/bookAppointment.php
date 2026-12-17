<?php
// Handles the booking sent by jQuery
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Makes sure every field is filled in
    foreach (['firstName', 'lastName', 'email', 'phoneNumber', 'bookingService', 'bookingDate', 'bookingTime'] as $field) {
        if (empty($_POST[$field])) exit('Please fill in every field.');
    }
    if (!filter_var($_POST['email'], FILTER_VALIDATE_EMAIL)) exit('Please enter a valid email.');
    try {
      require __DIR__ . '/bookAppointmentdbConnections.php';
        // The ? placeholders protect against SQL injection (did research on this)
        $stmt = $db_conn->prepare('INSERT INTO bookings (firstName, lastName, email, phoneNumber, BookingService, BookingDate, bookingTime) VALUES (?, ?, ?, ?, ?, ?, ?)');
        $stmt->bind_param('sssssss', $_POST['firstName'], $_POST['lastName'], $_POST['email'],
            $_POST['phoneNumber'], $_POST['bookingService'], $_POST['bookingDate'], $_POST['bookingTime']);
        $stmt->execute();
        exit('success');
    } catch (mysqli_sql_exception $e) {
        // 1062 means that date and time are already in the table (research on this)
        if ($e->getCode() === 1062) exit('That time is taken. Please pick another.');
        exit('Sorry, your booking could not be saved.');
    }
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
     <script src="bookAppointmentjQuery.js"></script>
</head>
<body>
    <header>
        <?php include "amadorGraniteMenu.php"; ?>
        <!-- calls the header -->
        <?php showNav(); ?>
    </header>
    <main class="booking">
      <h1>Book an Appointment</h1>
      <p id="intro">Fill in your details and pick a weekday and time.</p>
    
      <form id="bookingForm">
        <input name="firstName" placeholder="First name" aria-label="First name" required>
        <input name="lastName" placeholder="Last name" aria-label="Last name" required>
        <input name="email" type="email" placeholder="Email" aria-label="Email" required>
        <input name="phoneNumber" type="tel" placeholder="Phone number" aria-label="Phone number" required>
        <select name="bookingService" aria-label="Service" required>
          <option value="">Service</option>
          <option>Consultation</option>
          <option>Installation</option>
          <option>Repair</option>
        </select>
        <input name="bookingDate" id="date" type="date" min="<?= date('Y-m-d', strtotime('+1 day')) ?>" aria-label="Date" required>
    
        <!-- Time slots -->
        <p class="times">
          <?php foreach (['9:00 AM', '10:00 AM', '11:00 AM', '12:00 PM','1:00 PM', '2:00 PM','3:00 PM', '4:00 PM'] as $time): ?>
            <label><input type="radio" name="bookingTime" value="<?= $time ?>" required><?= $time ?></label>
          <?php endforeach; ?>
        </p>
    
        <button type="submit">Book appointment</button>
      </form>
    
      <p id="message" role="status"></p>
    </main>
    <footer>
        <!-- calls the footer -->
        <?php showFooter(); ?>
    </footer>
</body>
</html>