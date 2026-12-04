<?php

require_once "session.php";
require_once "db.php";


$pageTitle = "Forgot password";

$error = "";
$success = "";
$email = "";


// Process password reset requests

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    verifyToken();

    $email = strtolower(field($_POST, "email"));


    // Validate the email address

    if (

        !filter_var($email, FILTER_VALIDATE_EMAIL)

        || strlen($email) > 255

    ) {

        $error = "Please enter a valid email address.";

    } else {

        // Use the same response for known and unknown emails

        $success = "If an account exists with this email, "
                 . "you will receive a password reset link.";


        // Limit repeated requests from the current session

        $lastRequest = $_SESSION["last_reset_request"] ?? 0;

        if (time() - $lastRequest >= 60) {

            $_SESSION["last_reset_request"] = time();

            try {

                // Find the account

                $stmt = $pdo->prepare(

                    "SELECT id, email
                     FROM users
                     WHERE email = ?"

                );

                $stmt->execute([$email]);

                $user = $stmt->fetch();


                if ($user) {

                    // Create a secure reset token

                    $token = bin2hex(random_bytes(32));

                    $hashedToken = hash("sha256", $token);


                    // Store the hash and expiration date
                    // Limit repeated requests for the same account

                    $stmt = $pdo->prepare(

                        "UPDATE users
                         SET reset_token = ?,
                             reset_expires = DATE_ADD(
                                 UTC_TIMESTAMP(),
                                 INTERVAL 30 MINUTE
                             )
                         WHERE id = ?
                         AND (
                             reset_expires IS NULL
                             OR reset_expires <= DATE_ADD(
                                 UTC_TIMESTAMP(),
                                 INTERVAL 29 MINUTE
                             )
                         )"

                    );

                    $stmt->execute([

                        $hashedToken,

                        $user["id"]

                    ]);


                    if ($stmt->rowCount() === 1) {

                        // Build the private reset link

                        $resetLink = rtrim($baseUrl, "/")
                                   . "/reset-password.php?token="
                                   . urlencode($token);


                        // Prepare the email

                        $subject =
                            "Reset your CampusFinders password";

                        $message = "Hello,\n\n"

                            . "A password reset was requested for "
                            . "your CampusFinders account.\n\n"

                            . "Use the following link to reset "
                            . "your password:\n\n"

                            . $resetLink . "\n\n"

                            . "This link expires in 30 minutes.\n\n"

                            . "If you did not request this reset, "
                            . "you can ignore this email.\n\n"

                            . "CampusFinders\n"

                            . "Spartans helping Spartans.";


                        $sent = false;


                        // Attempt to send the email

                        if (

                            filter_var(
                                $senderEmail,
                                FILTER_VALIDATE_EMAIL
                            )

                            && strpos($senderEmail, "\r") === false

                            && strpos($senderEmail, "\n") === false

                            && function_exists("mail")

                        ) {

                            $headers = "From: " . $senderEmail;

                            $sent = mail(

                                $user["email"],

                                $subject,

                                $message,

                                $headers

                            );

                        }


                        // Invalidate tokens for failed email requests

                        if (!$sent) {

                            error_log(

                                "CampusFinders password reset email failed."

                            );

                            $stmt = $pdo->prepare(

                                "UPDATE users
                                 SET reset_token = NULL
                                 WHERE id = ?
                                 AND reset_token = ?"

                            );

                            $stmt->execute([

                                $user["id"],

                                $hashedToken

                            ]);

                        }

                    }

                }

            } catch (Throwable $e) {

                error_log($e->getMessage());

            }

        }

    }

}

include "header.php";

?>

<main class="container py-5">

    <div class="auth-card">

        <span class="eyebrow">ACCOUNT RECOVERY</span>

        <h1>Forgot your password?</h1>

        <p class="text-secondary">

            Enter the email address associated with your
            CampusFinders account. We'll send you a link
            to reset your password.

        </p>


        <?php if ($error !== ""): ?>

            <div class="alert alert-danger" role="alert">
                <?= escape($error) ?>
            </div>

        <?php endif; ?>


        <?php if ($success !== ""): ?>

            <!-- Display confirmation -->

            <div class="alert alert-success" role="status">
                <?= escape($success) ?>
            </div>

            <p class="small text-secondary">

                Check your inbox and spam folder.
                The reset link expires after 30 minutes.

            </p>

            <p class="small text-secondary">

                If you don't receive an email, check your
                address and try again later.

            </p>


        <?php else: ?>

            <!-- Password recovery request form -->

            <form method="POST" action="forgot-password.php">

                <input type="hidden"
                       name="csrf_token"
                       value="<?= escape($_SESSION["csrf_token"]) ?>">

                <div class="mb-4">

                    <label for="email" class="form-label">
                        Email address
                    </label>

                    <input type="email"
                           id="email"
                           name="email"
                           class="form-control"
                           maxlength="255"
                           autocomplete="email"
                           placeholder="Enter your registered email"
                           value="<?= escape($email) ?>"
                           required>

                </div>

                <button type="submit"
                        class="btn btn-primary w-100">

                    Send reset link

                </button>

            </form>

        <?php endif; ?>


        <p class="text-center mt-4 mb-0">

            <a href="login.php">Back to login</a>

        </p>

    </div>

</main>

<?php include "footer.php"; ?>