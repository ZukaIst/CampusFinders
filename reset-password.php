<?php

require_once "session.php";
require_once "db.php";


$pageTitle = "Reset password";

header("Referrer-Policy: no-referrer");

header("Cache-Control: no-store");

$error = "";


// Receive the token from the email link

if (

    $_SERVER["REQUEST_METHOD"] === "GET"

    && isset($_GET["token"])

) {

    $_SESSION["password_reset_token"] =
        field($_GET, "token");


    // Remove the token from the browser URL

    redirect("reset-password.php");

}


// Retrieve the reset token

$token = $_SESSION["password_reset_token"] ?? "";

$user = false;


// Verify the token format and expiration

if (

    is_string($token)

    && strlen($token) === 64

    && ctype_xdigit($token)

) {

    $hashedToken = hash("sha256", $token);

    try {

        $stmt = $pdo->prepare(

            "SELECT id
             FROM users
             WHERE reset_token = ?
             AND reset_expires > UTC_TIMESTAMP()"

        );

        $stmt->execute([$hashedToken]);

        $user = $stmt->fetch();

    } catch (PDOException $e) {

        error_log($e->getMessage());

        http_response_code(500);

        exit("Unable to verify the reset link.");

    }

}


// Process the new password

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    verifyToken();

    if ($user) {

        $password = $_POST["password"] ?? "";

        $confirmation = $_POST["confirm_password"] ?? "";

        $error = validatePassword(

            $password,

            $confirmation

        );


        if ($error === "") {

            try {

                // Hash the new password

                $hashedPassword = password_hash(

                    $password,

                    PASSWORD_DEFAULT

                );


                // Save the new password and invalidate the token

                $stmt = $pdo->prepare(

                    "UPDATE users
                     SET password = ?,
                         reset_token = NULL,
                         reset_expires = NULL,
                         session_version = session_version + 1
                     WHERE id = ?
                     AND reset_token = ?
                     AND reset_expires > UTC_TIMESTAMP()"

                );

                $stmt->execute([

                    $hashedPassword,

                    $user["id"],

                    $hashedToken

                ]);


                if ($stmt->rowCount() === 1) {

                    // End the current authenticated session

                    $_SESSION = [];

                    session_regenerate_id(true);

                    $_SESSION["csrf_token"] =
                        bin2hex(random_bytes(32));

                    setMessage(

                        "Your password has been reset. "
                        . "You can now log in."

                    );

                    redirect("login.php");

                } else {

                    $user = false;

                }

            } catch (PDOException $e) {

                error_log($e->getMessage());

                $error = "Unable to reset your password.";

            }

        }

    }

}


// Remove invalid tokens from the session

if (!$user) {

    unset($_SESSION["password_reset_token"]);

}

include "header.php";

?>

<main class="container py-5">

    <div class="auth-card">

        <span class="eyebrow">ACCOUNT RECOVERY</span>


        <?php if (!$user): ?>

            <!-- Invalid or expired reset link -->

            <h1>Invalid or expired link</h1>

            <p class="text-secondary">

                This password reset link is no longer valid.
                Please request a new one.

            </p>

            <a href="forgot-password.php"
               class="btn btn-primary w-100">

                Request a new link

            </a>


        <?php else: ?>

            <h1>Create a new password</h1>

            <p class="text-secondary">
                Choose a new password for your account.
            </p>


            <?php if ($error !== ""): ?>

                <div class="alert alert-danger" role="alert">
                    <?= escape($error) ?>
                </div>

            <?php endif; ?>


            <!-- New password form -->

            <form method="POST" action="reset-password.php">

                <input type="hidden"
                       name="csrf_token"
                       value="<?= escape($_SESSION["csrf_token"]) ?>">

                <div class="mb-3">

                    <label for="password" class="form-label">
                        New password
                    </label>

                    <div class="input-group">

                        <input type="password"
                               id="password"
                               name="password"
                               class="form-control"
                               minlength="8"
                               maxlength="72"
                               autocomplete="new-password"
                               required>

                        <button type="button"
                                class="btn btn-outline-secondary password-toggle"
                                data-target="password"
                                aria-controls="password"
                                aria-pressed="false">

                            Show

                        </button>

                    </div>

                    <div class="form-text">
                        Use at least 8 characters.
                    </div>

                </div>


                <div class="mb-4">

                    <label for="confirm_password"
                           class="form-label">

                        Confirm password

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


                <button type="submit"
                        class="btn btn-primary w-100">

                    Reset password

                </button>

            </form>

        <?php endif; ?>


        <p class="text-center mt-4 mb-0">

            <a href="login.php">Back to login</a>

        </p>

    </div>

</main>

<?php include "footer.php"; ?>