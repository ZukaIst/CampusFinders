<?php

require_once "session.php";


// Verify the logout request

verifyToken();


// Remove all authenticated session information

$_SESSION = [];


// Replace the old session ID

session_regenerate_id(true);


// Generate a new anonymous session token

$_SESSION["csrf_token"] =
    bin2hex(random_bytes(32));


// Display a logout confirmation

setMessage("You have been logged out successfully.");


// Redirect to the homepage

redirect("index.php");