<?php

require_once __DIR__ . "/session.php";


// Set a default page title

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

    <title><?= escape($pageTitle) ?> | CampusFinders</title>

    <!-- Bootstrap stylesheet -->

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet">

    <!-- Custom stylesheet -->

    <link rel="stylesheet" href="style.css">

</head>

<body>

<header class="site-header">

    <nav class="navbar navbar-expand-lg">

        <div class="container">

            <!-- Website branding -->

            <a class="navbar-brand" href="index.php">

                <img src="images/sjsu-logo.svg"
                     alt="San José State University"
                     class="university-logo">

                <span class="brand-name">

                    CampusFinders

                    <small>Student Lost &amp; Found</small>

                </span>

            </a>


            <!-- Mobile navigation -->

            <button class="navbar-toggler"
                    type="button"
                    data-bs-toggle="collapse"
                    data-bs-target="#navigation"
                    aria-controls="navigation"
                    aria-expanded="false"
                    aria-label="Toggle navigation">

                <span class="navbar-toggler-icon"></span>

            </button>


            <!-- Main navigation -->

            <div class="collapse navbar-collapse"
                 id="navigation">

                <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-3">

                    <li class="nav-item">

                        <a class="nav-link"
                           href="index.php#browse">

                            Browse Items

                        </a>

                    </li>

                    <li class="nav-item">

                        <a class="nav-link"
                           href="create-post.php">

                            Post an Item

                        </a>

                    </li>


                    <!-- Navigation for authenticated users -->

                    <?php if (isLoggedIn()): ?>

                        <li class="nav-item">

                            <a class="nav-link"
                               href="my-posts.php">

                                My Posts

                            </a>

                        </li>


                        <!-- Account dropdown -->

                        <li class="nav-item dropdown">

                            <button class="btn account-button dropdown-toggle"
                                    type="button"
                                    data-bs-toggle="dropdown"
                                    aria-expanded="false">

                                <span class="nav-avatar"
                                      aria-hidden="true">

                                    <svg width="18" height="18"
                                         viewBox="0 0 24 24"
                                         fill="none"
                                         stroke="currentColor"
                                         stroke-width="1.7">

                                        <circle cx="12" cy="8" r="4"/>

                                        <path d="M4 21v-2a8 8 0 0 1 16 0v2"/>

                                    </svg>

                                </span>

                                <span class="account-name">

                                    <?= escape($_SESSION["user_name"]) ?>

                                </span>

                            </button>


                            <ul class="dropdown-menu dropdown-menu-end">

                                <li>

                                    <a class="dropdown-item"
                                       href="profile.php">

                                        My Account

                                    </a>

                                </li>

                                <li>

                                    <a class="dropdown-item"
                                       href="my-posts.php">

                                        My Posts

                                    </a>

                                </li>

                                <li>
                                    <hr class="dropdown-divider">
                                </li>

                                <li>

                                    <form method="POST"
                                          action="logout.php">

                                        <input type="hidden"
                                               name="csrf_token"
                                               value="<?= escape($_SESSION["csrf_token"]) ?>">

                                        <button type="submit"
                                                class="dropdown-item text-danger">

                                            Log out

                                        </button>

                                    </form>

                                </li>

                            </ul>

                        </li>


                    <!-- Navigation for visitors -->

                    <?php else: ?>

                        <li class="nav-item">

                            <a class="nav-link" href="login.php">

                                Log in

                            </a>

                        </li>

                        <li class="nav-item">

                            <a class="btn btn-primary"
                               href="register.php">

                                Sign up

                            </a>

                        </li>

                    <?php endif; ?>

                </ul>

            </div>

        </div>

    </nav>

</header>


<!-- Display temporary success and error messages -->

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

    // Remove the message after displaying it once

    unset($_SESSION["message"]);

    unset($_SESSION["message_type"]);

    ?>

<?php endif; ?>