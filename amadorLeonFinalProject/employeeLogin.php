<?php
include "amadorGraniteMenu.php";
// Let php know that we want to work with the session
session_start();

// Variable to store a message for user regarding the success of their login attempt
$message = "";
// Variable for time
$now = time();

// resets attempt count after 1 minute for the demo
if (
    !isset($_SESSION["login_window_start"]) ||
    $now - $_SESSION["login_window_start"] >= 60
) {
    $_SESSION["login_window_start"] = $now;
    $_SESSION["login_failures"] = 0;
    unset($_SESSION["login_locked_until"]);
}

// Resets the failed-attempt count after 1 minute lockout ends
if (
    isset($_SESSION["login_locked_until"]) &&
    $now >= $_SESSION["login_locked_until"]
) {
    $_SESSION["login_failures"] = 0;
    unset($_SESSION["login_locked_until"]);
}

// check to see if request method was post
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // this is the attempt and message that will show
    if (
        isset($_SESSION["login_locked_until"]) &&
        $now < $_SESSION["login_locked_until"]
    ) {
        $message = "Too many attempts! Try again later.";
    } else {
        // Open the connection to the database
        require_once "employeeDbConnection.php";
        // variables to hold the info that user entered
        $username = $_POST["user_name"];
        $password = $_POST["pwd"];
        $passwordLength = strlen(preg_replace("/\s/", "", $password));

        if ($passwordLength <= 8) {
            $message =
                "Password must be more than 8 characters excluding spaces.";
        } else {
            // Prepared statement keeps user input separate from SQL query
            $stmt = mysqli_prepare(
                $db_conn,
                "SELECT user_id FROM tbluser WHERE user_name = ? AND password = ?"
            );

            mysqli_stmt_bind_param($stmt, "ss", $username, $password);
            mysqli_stmt_execute($stmt);
            // Run the query
            $result = mysqli_stmt_get_result($stmt);
            // Convert the query result into an array
            $arrUser = mysqli_fetch_assoc($result);

            // Check to see if user logged in correctly/getting a record back
            if ($arrUser) {
                session_regenerate_id(true);
                // $message = "Login succeeded!";
                $_SESSION["user_name"] = $username;

                unset(
                    $_SESSION["login_window_start"],
                    $_SESSION["login_failures"],
                    $_SESSION["login_locked_until"]
                );

                // Redirect user to the employee portal
                header("Location: portal.php");
            }
            // login credentials not found
            else {
                $_SESSION["login_failures"] =
                    ($_SESSION["login_failures"] ?? 0) + 1;

                if ($_SESSION["login_failures"] >= 5) {
                    $_SESSION["login_locked_until"] = $now + 60;
                    $message = "Too many attempts! Try again later.";
                } else {
                    $message = "Invalid username or password.";
                }
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login to the Mars Employee Portal</title>
    <!-- link to css file -->
    <link rel="stylesheet" href="amadorGranite.css">
</head>
<body>
    <header>
        <?php showNav(); ?>     
    </header>

    <main>
        <h1>Employee Login</h1>   
        <?php echo $message; ?>
        <form name="login_form" id="login_form" method="post" action="employeeLogin.php" onsubmit=return validateLogin();>
            <div>
                <label for="user_name">User Name:</label>
                <input type="text" id="user_name" name="user_name" required>
            </div>
            <div>
                <label for="pwd">Password:</label>
                <input type="text" id="pwd" name="pwd" required>
            </div>

            <div>
                <button type="submit">Login</button>
            </div>
        </form>
    </main>
    <footer>
        <?php showFooter(); ?>
    </footer>
</body>
</html>