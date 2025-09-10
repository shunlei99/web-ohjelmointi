<?php
//Checking whether the form has been submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    //Add the code below that receives the form data
    $username = $_POST["username"] ?? 0;
    $password = $_POST["password"] ?? 0;

    //Correct and complete the if statement below that checks the username and password
    if ($username === "admin" && $password === "cat123") {
        //Login successful
        echo "<h1>",  "Welcome admin!" , "</h1>";
        echo "<p>", "You will be redirected to the salary calculator in a few seconds...", "</p>";

        //The code below redirects the user to the salary calculator after 2 seconds
        echo '<meta http-equiv="refresh" content="2;url=salaryCalculator.php">';
        exit();

    } else {
        //Login failed
        echo "<p>","Incorrect username or password.","</p>";
    }
}
?>