<?php

/*
    CampusFinders
    File: header.php
    Branch: interface

    PURPOSE:
    Provides the shared HTML header and navigation bar
    used throughout the website.

    REQUIRED ELEMENTS:
    - HTML document opening tags
    - Character encoding
    - Responsive viewport setting
    - Website page title
    - Link to style.css
    - CampusFinders logo or website name
    - Navigation bar

    NAVIGATION FOR VISITORS:
    - Home
    - Report an Item
    - Login
    - Register

    NAVIGATION FOR LOGGED-IN USERS:
    - Home
    - Report an Item
    - My Posts
    - User's name
    - Logout

    REQUIREMENTS:
    1. Provide a consistent header for all pages.
    2. Check the session to determine login status.
    3. Display navigation based on login status.
    4. Link each navigation element to the correct PHP file.
    5. Display the logged-in user's name when available.
    6. Use a POST form for logout.

    RELATED FILES:
    - index.php
    - report.php
    - my-posts.php
    - login.php
    - register.php
    - logout.php
    - style.css

    IMPORTANT:
    - Pages should start sessions and process forms before
      including header.php.
    - Do not duplicate the navigation in other PHP files.
    - Escape the user's name using htmlspecialchars().
    - Include the shared security token in the logout form.
    - Keep navigation simple and responsive.
    - Do not close the body or HTML tags in this file.


    - Load the Bootstrap stylesheet before style.css.
    - Use Bootstrap components where appropriate.
*/