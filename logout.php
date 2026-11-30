<?php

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