<?php

/*
    CampusFinders
    File: register.php
    Branch: authentication

    PURPOSE:
    Allows new users to create an account.

    FORM FIELDS:
    - Full name
    - Email address
    - Password
    - Confirm password

    REQUIREMENTS:
    1. Display a registration form using HTML.
    2. Submit the form using the POST method.
    3. Connect to the database using db.php.
    4. Check that all required fields are completed.
    5. Validate the email address.
    6. Check that both passwords match.
    7. Check if the email address is already registered.
    8. Hash the password using password_hash().
    9. Insert the new user into the users table.
    10. Redirect the user to login.php after registration.

    IMPORTANT:
    - Use PDO prepared statements.
    - Never store plain-text passwords.
    - Display understandable validation and error messages.
    - Use header.php and footer.php.
    - Use the shared style.css file.
    - Include a link to login.php for existing users.
*/