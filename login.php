/*
    CampusFinders
    File: login.php
    Branch: authentication

    PURPOSE:
    Allows registered users to sign into their accounts.

    FORM FIELDS:
    - Email address
    - Password

    REQUIREMENTS:
    1. Start or resume a PHP session.
    2. Display a login form using HTML.
    3. Submit the form using the POST method.
    4. Connect to the database using db.php.
    5. Check that both fields are completed.
    6. Find the user by their email address.
    7. Verify the password using password_verify().
    8. Regenerate the session ID after successful login.
    9. Store the user's information in the session.
    10. Redirect the user to index.php after successful login.

    SESSION VARIABLES:
    $_SESSION["user_id"]
    $_SESSION["user_name"]

    IMPORTANT:
    - Use PDO prepared statements.
    - Never store the user's password in the session.
    - Display an error if the email or password is incorrect.
    - Use header.php and footer.php.
    - Use the shared style.css file.
    - Include a link to register.php for new users.
    - Start sessions and perform redirects before HTML output.
*/

<?php

require_once "session.php";
require "db.php";

if (isLoggedIn()) {
    redirect("index.php");
}

$pageTitle = "Log in";

$error = "";
$email = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    verifyToken();

    $email = strtolower(field($_POST, "email"));
    $password = $_POST["password"] ?? "";

    if (
        $email === ""
        || !is_string($password)
        || $password === ""
    ) {

        $error = "Please enter your email and password.";

    } else {

        try {

            $stmt = $pdo->prepare(
                "SELECT id, name, password
                 FROM users
                 WHERE email = ?"
            );

            $stmt->execute([$email]);

            $user = $stmt->fetch();

            if (
                $user
                && password_verify($password, $user["password"])
            ) {

                session_regenerate_id(true);

                $_SESSION["user_id"] = $user["id"];
                $_SESSION["user_name"] = $user["name"];

                $_SESSION["csrf_token"] = bin2hex(random_bytes(32));

                setMessage("Welcome back, " . $user["name"] . "!");

                redirect("index.php");

            } else {

                $error = "Invalid email or password.";

            }

        } catch (PDOException $e) {

            error_log($e->getMessage());

            $error = "Unable to log in. Please try again.";

        }

    }

}

include "header.php";

?>

<main class="container py-5">

    <div class="auth-card">

        <span class="eyebrow">CAMPUSFINDERS</span>

        <h1>Welcome back.</h1>

        <p class="text-secondary">
            Log in to report items and manage your posts.
        </p>

        <?php if ($error !== ""): ?>

            <div class="alert alert-danger" role="alert">
                <?= escape($error) ?>
            </div>

        <?php endif; ?>

        <form method="POST" action="login.php">

            <input type="hidden"
                   name="csrf_token"
                   value="<?= escape($_SESSION["csrf_token"]) ?>">

            <div class="mb-3">

                <label for="email" class="form-label">
                    Email address
                </label>

                <input type="email"
                       id="email"
                       name="email"
                       class="form-control"
                       autocomplete="email"
                       maxlength="255"
                       value="<?= escape($email) ?>"
                       required>

            </div>

            <div class="mb-4">

                <label for="password" class="form-label">
                    Password
                </label>

                <input type="password"
                       id="password"
                       name="password"
                       class="form-control"
                       autocomplete="current-password"
                       required>

            </div>

            <button class="btn btn-primary w-100"
                    type="submit">

                Log in

            </button>

        </form>

        <p class="text-center mt-4 mb-0">

            Don't have an account?

            <a href="register.php">Create an account</a>

        </p>

    </div>

</main>

<?php include "footer.php"; ?>