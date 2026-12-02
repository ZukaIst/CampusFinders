/*
    CampusFinders
    File: logout.php
    Branch: authentication

    PURPOSE:
    Signs the current user out of their account.

    REQUIREMENTS:
    1. Accept a POST request from the logout form.
    2. Start or resume the current PHP session.
    3. Validate the form's security token.
    4. Remove all session variables.
    5. Remove the session cookie, if one exists.
    6. Destroy the current session.
    7. Redirect the user to index.php.
    8. Stop further PHP execution using exit.

    IMPORTANT:
    - This file does not need a visual interface.
    - Do not delete the user's account or database records.
    - Do not produce HTML before redirecting the user.
    - The user must no longer have access to protected pages
      after logging out.
*/

<?php

require_once "session.php";

verifyToken();

// Remove all session variables

$_SESSION = [];

// Remove the session cookie

if (ini_get("session.use_cookies")) {

    $params = session_get_cookie_params();

    setcookie(
        session_name(),
        "",
        time() - 3600,
        $params["path"],
        $params["domain"],
        $params["secure"],
        $params["httponly"]
    );

}

// Destroy the authenticated session

session_destroy();

// Start a new anonymous session for the message

session_id("");
session_start();
session_regenerate_id(true);

$_SESSION["csrf_token"] = bin2hex(random_bytes(32));

setMessage("You have been logged out successfully.");

redirect("index.php");