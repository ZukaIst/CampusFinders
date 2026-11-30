<?php

/*
    CampusFinders
    File: resolve.php
    Branch: reports

    PURPOSE:
    Allows users to mark their own item reports as resolved
    when an item has been recovered or returned.

    REQUIREMENTS:
    1. Start or resume a PHP session.
    2. Check if the user is logged in.
    3. Accept the item ID through a POST request.
    4. Validate the item ID and security token.
    5. Connect to the database using db.php.
    6. Verify that the report belongs to the current user.
    7. Update the report status from open to resolved.
    8. Redirect the user to my-posts.php.
    9. Stop further PHP execution using exit.

    IMPORTANT:
    - Only accept POST requests.
    - Users must only resolve their own reports.
    - Use both the item ID and user ID in the UPDATE query.
    - Use PDO prepared statements.
    - Do not delete the report when it is resolved.
    - Resolved reports should remain in the database.
    - This file does not need a visual interface.
*/