<?php

/*
    CampusFinders
    File: login.php
    Branch: authentication

    PURPOSE:
    Allows registered users to sign into their accounts.

    FORM FIELDS:
    - Email address
    - Password

    REQUIREMENTS:
    1. Start or resume a PHP session.
    2. Display a login form using HTML.
    3. Submit the form using the POST method.
    4. Connect to the database using db.php.
    5. Check that both fields are completed.
    6. Find the user by their email address.
    7. Verify the password using password_verify().
    8. Regenerate the session ID after successful login.
    9. Store the user's information in the session.
    10. Redirect the user to index.php after successful login.

    SESSION VARIABLES:
    $_SESSION["user_id"]
    $_SESSION["user_name"]

    IMPORTANT:
    - Use PDO prepared statements.
    - Never store the user's password in the session.
    - Display an error if the email or password is incorrect.
    - Use header.php and footer.php.
    - Use the shared style.css file.
    - Include a link to register.php for new users.
    - Start sessions and perform redirects before HTML output.
*/