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

<?php

require_once "session.php";

if (!isset($pageTitle)) {
    $pageTitle = "CampusFinders";
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1">

    <title>
        <?= escape($pageTitle) ?> | CampusFinders
    </title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet">

    <link rel="stylesheet" href="style.css">

</head>

<body>

<header class="site-header">

    <nav class="navbar navbar-expand-lg">

        <div class="container">

            <a class="navbar-brand" href="index.php">

                <span class="brand-icon">CF</span>
                CampusFinders

            </a>

            <button class="navbar-toggler"
                    type="button"
                    data-bs-toggle="collapse"
                    data-bs-target="#navigation"
                    aria-controls="navigation"
                    aria-expanded="false"
                    aria-label="Toggle navigation">

                <span class="navbar-toggler-icon"></span>

            </button>

            <div class="collapse navbar-collapse"
                 id="navigation">

                <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-3">

                    <li class="nav-item">
                        <a class="nav-link" href="index.php">
                            Browse Items
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="report.php">
                            Report an Item
                        </a>
                    </li>

                    <?php if (isLoggedIn()): ?>

                        <li class="nav-item">
                            <a class="nav-link" href="my-posts.php">
                                My Posts
                            </a>
                        </li>

                        <li class="nav-item">
                            <span class="nav-link">
                                Hi, <?= escape($_SESSION["user_name"]) ?>
                            </span>
                        </li>

                        <li class="nav-item">

                            <form method="POST"
                                  action="logout.php">

                                <input type="hidden"
                                       name="csrf_token"
                                       value="<?= escape($_SESSION["csrf_token"]) ?>">

                                <button class="btn btn-outline-secondary"
                                        type="submit">
                                    Log out
                                </button>

                            </form>

                        </li>

                    <?php else: ?>

                        <li class="nav-item">
                            <a class="nav-link" href="login.php">
                                Log in
                            </a>
                        </li>

                        <li class="nav-item">
                            <a class="btn btn-primary"
                               href="register.php">
                                Create account
                            </a>
                        </li>

                    <?php endif; ?>

                </ul>

            </div>

        </div>

    </nav>

</header>


<?php if (isset($_SESSION["message"])): ?>

    <div class="container mt-4">

        <div class="alert alert-<?= escape($_SESSION["message_type"]) ?>
                    alert-dismissible fade show"
             role="alert">

            <?= escape($_SESSION["message"]) ?>

            <button type="button"
                    class="btn-close"
                    data-bs-dismiss="alert"
                    aria-label="Close">
            </button>

        </div>

    </div>

    <?php

    unset($_SESSION["message"]);
    unset($_SESSION["message_type"]);

    ?>

<?php endif; ?>