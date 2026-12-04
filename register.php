<?php

require_once "session.php";
require_once "db.php";


// Redirect users who are already logged in

if (isLoggedIn()) {

    redirect("index.php");

}


$pageTitle = "Sign up";

$error = "";
$name = "";
$email = "";


// Process the registration form

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    verifyToken();


    // Retrieve submitted information

    $name = field($_POST, "name");

    $email = strtolower(field($_POST, "email"));

    $password = $_POST["password"] ?? "";

    $confirmation = $_POST["confirm_password"] ?? "";


    // Validate submitted information

    if ($name === "" || $email === "") {

        $error = "Please complete all required fields.";

    } elseif (strlen($name) > 100 || strlen($email) > 255) {

        $error = "Your name or email address is too long.";

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $error = "Please enter a valid email address.";

    } else {

        $error = validatePassword($password, $confirmation);

    }


    // Create the account if validation succeeds

    if ($error === "") {

        try {

            // Check whether the email is already registered

            $stmt = $pdo->prepare(

                "SELECT id FROM users WHERE email = ?"

            );

            $stmt->execute([$email]);


            if ($stmt->fetch()) {

                $error = "An account with this email already exists.";

            } else {

                // Securely hash the password

                $hashedPassword = password_hash(

                    $password,

                    PASSWORD_DEFAULT

                );


                // Insert the account into MySQL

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

                    "Your account has been created! You can now log in."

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

        <span class="eyebrow">
            SPARTANS HELPING SPARTANS
        </span>

        <h1>Join the community.</h1>

        <p class="text-secondary">

            Create an account to find your missing belongings
            and help fellow Spartans.

        </p>


        <!-- Display validation errors -->

        <?php if ($error !== ""): ?>

            <div class="alert alert-danger" role="alert">
                <?= escape($error) ?>
            </div>

        <?php endif; ?>


        <!-- Registration form -->

        <form method="POST" action="register.php">

            <input type="hidden"
                   name="csrf_token"
                   value="<?= escape($_SESSION["csrf_token"]) ?>">


            <!-- Full name -->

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
                       placeholder="Enter your full name"
                       value="<?= escape($name) ?>"
                       required>

            </div>


            <!-- Email address -->

            <div class="mb-3">

                <label for="email" class="form-label">
                    Email address
                </label>

                <input type="email"
                       id="email"
                       name="email"
                       class="form-control"
                       maxlength="255"
                       autocomplete="email"
                       placeholder="Enter your email"
                       value="<?= escape($email) ?>"
                       required>

            </div>


            <!-- Password -->

            <div class="mb-3">

                <label for="password" class="form-label">
                    Password
                </label>

                <div class="input-group">

                    <input type="password"
                           id="password"
                           name="password"
                           class="form-control"
                           minlength="8"
                           maxlength="72"
                           autocomplete="new-password"
                           placeholder="Create a password"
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


            <!-- Password confirmation -->

            <div class="mb-4">

                <label for="confirm_password" class="form-label">
                    Confirm password
                </label>

                <div class="input-group">

                    <input type="password"
                           id="confirm_password"
                           name="confirm_password"
                           class="form-control"
                           maxlength="72"
                           autocomplete="new-password"
                           placeholder="Re-enter your password"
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

                Sign up

            </button>

        </form>


        <p class="text-center mt-4 mb-0">

            Already have an account?

            <a href="login.php">Log in</a>

        </p>

    </div>

</main>

<?php include "footer.php"; ?>