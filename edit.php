<?php

/*
    CampusFinders
    File: edit.php
    Branch: reports

    PURPOSE:
    Allows users to edit their own existing item reports.

    EXPECTED URL:
    edit.php?id=ITEM_ID

    REQUIREMENTS:
    1. Start or resume a PHP session.
    2. Check if the user is logged in.
    3. Retrieve and validate the item ID from the URL.
    4. Connect to the database using db.php.
    5. Retrieve the selected report.
    6. Verify that the report belongs to the current user.
    7. Display a form containing the existing report information.
    8. Allow the user to update the information.
    9. Submit the updated information using POST.
    10. Validate the submitted fields and security token.
    11. Update the corresponding database record.
    12. Redirect the user to my-posts.php.

    EDITABLE FIELDS:
    - Item name
    - Description
    - Report type
    - Category
    - Location
    - Date lost or found
    - Contact information

    IMPORTANT:
    - Users must only be able to edit their own reports.
    - Check report ownership when displaying AND updating it.
    - Use PDO prepared statements.
    - Do not allow the user to change the report owner.
    - Handle missing or invalid report IDs.
    - Provide a Cancel option.
    - Use header.php and footer.php.
    - Use the shared style.css file.
*/