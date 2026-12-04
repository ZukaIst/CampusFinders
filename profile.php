<?php

require_once "session.php";

requireLogin();

require_once "db.php";


$pageTitle = "My Account";

$error = "";

$userId = $_SESSION["user_id"];


// Retrieve the authenticated user's account

try {

    $stmt = $pdo->prepare(

        "SELECT id, name, email, password, created_at
         FROM users
         WHERE id = ?"

    );

    $stmt->execute([$userId]);

    $user = $stmt->fetch();

} catch (PDOException $e) {

    error_log($e->getMessage());

    http_response_code(500);

    exit("Unable to load your account.");

}


// Handle unavailable accounts

if (!$user) {

    $_SESSION = [];

    session_regenerate_id(true);

    redirect("login.php");

}


$name = $user["name"];


// Process submitted account forms

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    verifyToken();

    $action = field($_POST, "action");


    // Update the user's name

    if ($action === "update_name") {

        $name = field($_POST, "name");

        if ($name === "") {

            $error = "Please enter your name.";

        } elseif (strlen($name) > 100) {

            $error = "Your name is too long.";

        } else {

            try {

                $stmt = $pdo->prepare(

                    "UPDATE users
                     SET name = ?
                     WHERE id = ?"

                );

                $stmt->execute([$name, $userId]);


                // Update the current session

                $_SESSION["user_name"] = $name;

                setMessage("Your name has been updated.");

                redirect("profile.php");

            } catch (PDOException $e) {

                error_log($e->getMessage());

                $error = "Unable to update your name.";

            }

        }

    }


    // Change the user's password

    elseif ($action === "change_password") {

        $currentPassword =
            $_POST["current_password"] ?? "";

        $newPassword =
            $_POST["new_password"] ?? "";

        $confirmation =
            $_POST["confirm_password"] ?? "";


        // Verify the current password

        if (

            !is_string($currentPassword)

            || $currentPassword === ""

            || strlen($currentPassword) > 72

            || strpos($currentPassword, "\0") !== false

        ) {

            $error = "Please enter your current password.";

        } elseif (

            !password_verify(
                $currentPassword,
                $user["password"]
            )

        ) {

            $error = "Your current password is incorrect.";

        } else {

            $error = validatePassword(

                $newPassword,

                $confirmation

            );

        }


        // Save the new password

        if ($error === "") {

            if (password_verify($newPassword, $user["password"])) {

                $error = "Please choose a different password.";

            } else {

                try {

                    $hashedPassword = password_hash(

                        $newPassword,

                        PASSWORD_DEFAULT

                    );


                    // Change the password and invalidate old sessions

                    $stmt = $pdo->prepare(

                        "UPDATE users
                         SET password = ?,
                             reset_token = NULL,
                             reset_expires = NULL,
                             session_version = session_version + 1
                         WHERE id = ?
                         AND password = ?"

                    );

                    $stmt->execute([

                        $hashedPassword,

                        $userId,

                        $user["password"]

                    ]);


                    if ($stmt->rowCount() === 1) {

                        // Keep the current session authenticated

                        $_SESSION["session_version"]++;

                        session_regenerate_id(true);

                        $_SESSION["csrf_token"] =
                            bin2hex(random_bytes(32));

                        setMessage(

                            "Your password has been changed successfully."

                        );

                        redirect("profile.php");

                    } else {

                        // Account changed during the request

                        $_SESSION = [];

                        session_regenerate_id(true);

                        setMessage(

                            "Your account has changed. Please log in again.",

                            "danger"

                        );

                        redirect("login.php");

                    }

                } catch (PDOException $e) {

                    error_log($e->getMessage());

                    $error = "Unable to change your password.";

                }

            }

        }

    } else {

        $error = "Invalid account action.";

    }

}

include "header.php";

?>

<main class="container py-5">

    <div class="profile-page">

        <div class="page-heading">

            <span class="eyebrow">YOUR ACCOUNT</span>

            <h1>My Account</h1>

            <p class="text-secondary">
                Manage your personal information and security.
            </p>

        </div>


        <?php if ($error !== ""): ?>

            <div class="alert alert-danger" role="alert">
                <?= escape($error) ?>
            </div>

        <?php endif; ?>


        <!-- Account summary -->

        <section class="profile-card mb-4">

            <div class="profile-summary">

                <div class="profile-avatar" aria-hidden="true">

                    <svg width="32" height="32"
                         viewBox="0 0 24 24"
                         fill="none"
                         stroke="currentColor"
                         stroke-width="1.7">

                        <circle cx="12" cy="8" r="4"/>

                        <path d="M4 21v-2a8 8 0 0 1 16 0v2"/>

                    </svg>

                </div>

                <div>

                    <h2><?= escape($user["name"]) ?></h2>

                    <p class="mb-1">
                        <?= escape($user["email"]) ?>
                    </p>

                    <small class="text-secondary">

                        Member since

                        <?= escape(date(
                            "F Y",
                            strtotime($user["created_at"])
                        )) ?>

                    </small>

                </div>

            </div>

        </section>


        <!-- Personal information -->

        <section class="profile-card mb-4">

            <h2>Personal information</h2>

            <p class="text-secondary">
                View and update your account details.
            </p>

            <form method="POST" action="profile.php">

                <input type="hidden"
                       name="action"
                       value="update_name">

                <input type="hidden"
                       name="csrf_token"
                       value="<?= escape($_SESSION["csrf_token"]) ?>">

                <div class="mb-3">

                    <label for="name" class="form-label">
                        Full name
                    </label>

                    <input type="text"
                           id="name"
                           name="name"
                           class="form-control"
                           maxlength="100"
                           autocomplete="name"
                           value="<?= escape($name) ?>"
                           required>

                </div>


                <!-- Email is displayed but cannot be changed -->

                <div class="mb-4">

                    <label for="email" class="form-label">
                        Email address
                    </label>

                    <input type="email"
                           id="email"
                           class="form-control"
                           value="<?= escape($user["email"]) ?>"
                           readonly>

                    <div class="form-text">
                        This is the email address you use to log in.
                    </div>

                </div>

                <button type="submit" class="btn btn-primary">
                    Save changes
                </button>

            </form>

        </section>


        <!-- Password and security settings -->

        <section class="profile-card mb-4">

            <h2>Password and security</h2>

            <p class="text-secondary">
                Keep your CampusFinders account secure.
            </p>

            <div class="password-notice">

                <strong>Account password</strong>

                <p class="mb-0">

                    Your password is securely hashed and cannot
                    be viewed. You can change it below.

                </p>

            </div>

            <form method="POST" action="profile.php">

                <input type="hidden"
                       name="action"
                       value="change_password">

                <input type="hidden"
                       name="csrf_token"
                       value="<?= escape($_SESSION["csrf_token"]) ?>">


                <!-- Current password -->

                <div class="mb-3">

                    <label for="current_password"
                           class="form-label">

                        Current password

                    </label>

                    <div class="input-group">

                        <input type="password"
                               id="current_password"
                               name="current_password"
                               class="form-control"
                               autocomplete="current-password"
                               required>

                        <button type="button"
                                class="btn btn-outline-secondary password-toggle"
                                data-target="current_password"
                                aria-controls="current_password"
                                aria-pressed="false">

                            Show

                        </button>

                    </div>

                </div>


                <!-- New password -->

                <div class="mb-3">

                    <label for="new_password" class="form-label">
                        New password
                    </label>

                    <div class="input-group">

                        <input type="password"
                               id="new_password"
                               name="new_password"
                               class="form-control"
                               minlength="8"
                               maxlength="72"
                               autocomplete="new-password"
                               required>

                        <button type="button"
                                class="btn btn-outline-secondary password-toggle"
                                data-target="new_password"
                                aria-controls="new_password"
                                aria-pressed="false">

                            Show

                        </button>

                    </div>

                    <div class="form-text">
                        Use at least 8 characters.
                    </div>

                </div>


                <!-- Confirm new password -->

                <div class="mb-4">

                    <label for="confirm_password"
                           class="form-label">

                        Confirm new password

                    </label>

                    <div class="input-group">

                        <input type="password"
                               id="confirm_password"
                               name="confirm_password"
                               class="form-control"
                               maxlength="72"
                               autocomplete="new-password"
                               required>

                        <button type="button"
                                class="btn btn-outline-secondary password-toggle"
                                data-target="confirm_password"
                                aria-controls="confirm_password"
                                aria-pressed="false">

                            Show

                        </button>

                    </div>

                </div>


                <button type="submit" class="btn btn-primary">
                    Change password
                </button>

            </form>


            <p class="mt-4 mb-0">

                Can't remember your current password?

                <a href="forgot-password.php">
                    Reset your password
                </a>

            </p>

        </section>


        <!-- Account activity -->

        <section class="profile-card">

            <h2>Your activity</h2>

            <p class="text-secondary">
                View and manage the items you have posted.
            </p>

            <a href="my-posts.php"
               class="btn btn-outline-secondary">

                View my posts

            </a>

        </section>

    </div>

</main>

<?php include "footer.php"; ?>