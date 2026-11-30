<?php

/*
    CampusFinders
    File: report.php
    Branch: reports

    PURPOSE:
    Allows registered users to submit a lost or found item report.

    FORM FIELDS:
    - Item name
    - Description
    - Report type (Lost or Found)
    - Category
    - Location
    - Date lost or found
    - Contact information

    REQUIREMENTS:
    1. Start or resume a PHP session.
    2. Check if the user is logged in.
    3. Redirect visitors to login.php if they are not logged in.
    4. Display the item report form.
    5. Submit the form using the POST method.
    6. Connect to the database using db.php.
    7. Validate all required form fields and the security token.
    8. Retrieve the user's ID from the session.
    9. Insert the report into the items table.
    10. Set the report status to open.
    11. Redirect the user to my-posts.php after successful submission.

    IMPORTANT:
    - Use $_SESSION["user_id"] as the report owner.
    - Do not ask users to enter their user ID.
    - Use PDO prepared statements.
    - Valid report types are lost and found.
    - Use the categories agreed upon by the team.
    - Explain that submitted contact information will be visible
      to other visitors under the current project design.
    - Use header.php and footer.php.
    - Use the shared style.css file.
    - Image uploads are not required for the initial version.
*/