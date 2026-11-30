<?php

/*
    CampusFinders
    File: my-posts.php
    Branch: reports

    PURPOSE:
    Displays and manages reports created by the logged-in user.

    REQUIREMENTS:
    1. Start or resume a PHP session.
    2. Check if the user is logged in.
    3. Redirect visitors to login.php if necessary.
    4. Connect to the database using db.php.
    5. Retrieve reports belonging to the current user only.
    6. Display each report's information.
    7. Provide an Edit option for each report.
    8. Provide a Delete option for each report.
    9. Provide a Mark as Resolved option for open reports.
    10. Provide a link to create a new report.
    11. Display a message if the user has no reports.

    INFORMATION TO DISPLAY:
    - Item name
    - Report type
    - Category
    - Location
    - Date lost or found
    - Report status

    RELATED FILES:
    - report.php
    - details.php?id=ITEM_ID
    - edit.php?id=ITEM_ID
    - delete.php
    - resolve.php

    IMPORTANT:
    - Retrieve the user ID from $_SESSION["user_id"].
    - Do not display reports belonging to other users.
    - Use POST forms for deleting and resolving reports.
    - Include the item ID and security token in those forms.
    - Ask for confirmation before deleting a report.
    - Use header.php and footer.php.
    - Use the shared style.css file.
*/