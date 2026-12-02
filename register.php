/*
    CampusFinders
    File: register.php
    Branch: authentication

    PURPOSE:
    Allows new users to create an account.

    FORM FIELDS:
    - Full name
    - Email address
    - Password
    - Confirm password

    REQUIREMENTS:
    1. Display a registration form using HTML.
    2. Submit the form using the POST method.
    3. Connect to the database using db.php.
    4. Check that all required fields are completed.
    5. Validate the email address.
    6. Check that both passwords match.
    7. Check if the email address is already registered.
    8. Hash the password using password_hash().
    9. Insert the new user into the users table.
    10. Redirect the user to login.php after registration.

    IMPORTANT:
    - Use PDO prepared statements.
    - Never store plain-text passwords.
    - Display understandable validation and error messages.
    - Use header.php and footer.php.
    - Use the shared style.css file.
    - Include a link to login.php for existing users.
*/

<?php

require_once "session.php";
require "db.php";

if (isLoggedIn()) {
    redirect("index.php");
}

$pageTitle = "Create an account";

$error = "";
$name = "";
$email = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    verifyToken();

    $name = field($_POST, "name");
    $email = strtolower(field($_POST, "email"));

    $password = $_POST["password"] ?? "";
    $confirmPassword = $_POST["confirm_password"] ?? "";

    if (
        $name === ""
        || $email === ""
        || !is_string($password)
        || !is_string($confirmPassword)
        || $password === ""
        || $confirmPassword === ""
    ) {

        $error = "Please complete all fields.";

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $error = "Please enter a valid email address.";

    } elseif (strlen($name) > 100 || strlen($email) > 255) {

        $error = "Your name or email address is too long.";

    } elseif (strlen($password) < 8) {

        $error = "Password must contain at least 8 characters.";

    } elseif (
        strlen($password) > 72
        || strpos($password, "\0") !== false
    ) {

        $error = "Please choose a valid password of up to 72 bytes.";

    } elseif ($password !== $confirmPassword) {

        $error = "Passwords do not match.";

    } else {

        try {

            $stmt = $pdo->prepare(
                "SELECT id FROM users WHERE email = ?"
            );

            $stmt->execute([$email]);

            if ($stmt->fetch()) {

                $error = "An account with this email already exists.";

            } else {

                $hashedPassword = password_hash(
                    $password,
                    PASSWORD_DEFAULT
                );

                $stmt = $pdo->prepare(
                    "INSERT INTO users (name, email, password)
                     VALUES (?, ?, ?)"
                );

                $stmt->execute([
                    $name,
                    $email,
                    $hashedPassword
                ]);

                setMessage(
                    "Account created successfully. You can now log in."
                );

                redirect("login.php");

            }

        } catch (PDOException $e) {

            error_log($e->getMessage());

            if ($e->getCode() === "23000") {

                $error = "An account with this email already exists.";

            } else {

                $error = "Unable to create your account. Please try again.";

            }

        }

    }

}

include "header.php";

?>

<main class="container py-5">

    <div class="auth-card">

        <span class="eyebrow">JOIN OUR COMMUNITY</span>

        <h1>Create an account</h1>

        <p class="text-secondary">
            Help yourself and other students recover missing belongings.
        </p>

        <?php if ($error !== ""): ?>

            <div class="alert alert-danger" role="alert">
                <?= escape($error) ?>
            </div>

        <?php endif; ?>

        <form method="POST" action="register.php">

            <input type="hidden"
                   name="csrf_token"
                   value="<?= escape($_SESSION["csrf_token"]) ?>">

            <div class="mb-3">

                <label for="name" class="form-label">
                    Full name
                </label>

                <input type="text"
                       class="form-control"
                       id="name"
                       name="name"
                       maxlength="100"
                       autocomplete="name"
                       value="<?= escape($name) ?>"
                       required>

            </div>

            <div class="mb-3">

                <label for="email" class="form-label">
                    Email address
                </label>

                <input type="email"
                       class="form-control"
                       id="email"
                       name="email"
                       maxlength="255"
                       autocomplete="email"
                       value="<?= escape($email) ?>"
                       required>

            </div>

            <div class="mb-3">

                <label for="password" class="form-label">
                    Password
                </label>

                <input type="password"
                       class="form-control"
                       id="password"
                       name="password"
                       minlength="8"
                       maxlength="72"
                       autocomplete="new-password"
                       required>

                <div class="form-text">
                    Use at least 8 characters.
                </div>

            </div>

            <div class="mb-4">

                <label for="confirm_password" class="form-label">
                    Confirm password
                </label>

                <input type="password"
                       class="form-control"
                       id="confirm_password"
                       name="confirm_password"
                       maxlength="72"
                       autocomplete="new-password"
                       required>

            </div>

            <button type="submit"
                    class="btn btn-primary w-100">

                Create account

            </button>

        </form>

        <p class="text-center mt-4 mb-0">

            Already have an account?

            <a href="login.php">Log in</a>

        </p>

    </div>

</main>

<?php include "footer.php"; ?>