<?php
// Database username - default for database root
$db_username = "root";
// Database password - default with XAMPP installation is empty password
$db_password = "";
// Database server name - will be localhost
$db_servername = "localhost";
// Database name - name of schema created
$db_databasename = "finalprojectcsc356";
// port - by default it should be 3306
$db_port = "3306";

// Set up of database connection
$db_conn = mysqli_connect($db_servername, $db_username, $db_password, $db_databasename, $db_port);

// checks to see if connection worked
if(!$db_conn){
    echo "db connection problem";
}
else {
    // echo "db connection worked";
}

// possible errors
// No connection could be makde because the target machine actievly refused it in
// Database is not running - start using XAMPP
// mysqli - navigate to the php.ini file in the php folder and remove ; in front of extension=mysqli
?>