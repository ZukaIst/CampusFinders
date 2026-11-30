<?php

/*
    CampusFinders
    File: details.php
    Branch: interface

    PURPOSE:
    Displays the complete information for an individual
    lost or found item report.

    EXPECTED URL:
    details.php?id=ITEM_ID

    REQUIREMENTS:
    1. Start or resume a PHP session.
    2. Retrieve and validate the item ID from the URL.
    3. Connect to the database using db.php.
    4. Retrieve the selected report from the items table.
    5. Retrieve the report author's name from the users table.
    6. Display the complete report information.
    7. Display the contact information provided by the author.
    8. Clearly indicate whether the report is open or resolved.
    9. Provide a link back to the homepage.
    10. Display an error message if the report does not exist.

    INFORMATION TO DISPLAY:
    - Item name
    - Description
    - Report type
    - Category
    - Location
    - Date lost or found
    - Report status
    - Author's name
    - Author's provided contact information

    IMPORTANT:
    - Use PDO prepared statements.
    - Use htmlspecialchars() when displaying user-submitted text.
    - Never display passwords or private account information.
    - Only display contact information intentionally provided
      with the report.
    - Use header.php and footer.php.
    - Use the shared style.css file.
*/