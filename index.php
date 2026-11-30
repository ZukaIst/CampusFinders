<?php

/*
    CampusFinders
    File: index.php
    Branch: interface

    PURPOSE:
    Serves as the main homepage of CampusFinders and allows
    users to browse, search, and filter lost and found reports.

    REQUIRED SECTIONS:
    - Website header and navigation
    - Welcome section
    - Search bar
    - Filters
    - Item listings
    - Website footer

    SEARCH AND FILTER OPTIONS:
    - Keyword
    - Report type
    - Category
    - Location
    - Status

    REQUIREMENTS:
    1. Start or resume a PHP session.
    2. Connect to the database using db.php.
    3. Retrieve item reports from the items table.
    4. Display reports in a clean and organized layout.
    5. Allow users to search using keywords.
    6. Allow users to filter reports.
    7. Use the GET method for search and filtering.
    8. Display the newest reports first by default.
    9. Provide a link to view each report's details.
    10. Display a message when no matching reports are found.
    11. Provide a link to report a lost or found item.

    INFORMATION TO DISPLAY FOR EACH ITEM:
    - Item name
    - Report type
    - Category
    - Location
    - Date lost or found
    - Report status

    EXPECTED DETAILS LINK:
    details.php?id=ITEM_ID

    IMPORTANT:
    - Visitors do not need an account to browse or search.
    - Use PDO prepared statements for database searches.
    - Allow multiple filters to work together.
    - Use htmlspecialchars() when displaying user-submitted text.
    - Use header.php and footer.php.
    - Use the shared style.css file.
    - Make the layout usable on desktop and mobile devices.
*/