<?php

require_once "session.php";
require_once "db.php";


if (isLoggedIn()) {

    redirect("index.php");

}


$pageTitle = "Log in";

$error = "";
$email = "";


// Process submitted credentials

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    verifyToken();

    $email = strtolower(field($_POST, "email"));

    $password = $_POST["password"] ?? "";


    // Validate the submitted fields

    if (

        $email === ""

        || !is_string($password)

        || $password === ""

    ) {

        $error = "Please enter your email and password.";

    } elseif (

        strlen($email) > 255

        || strlen($password) > 72

        || strpos($password, "\0") !== false

    ) {

        $error = "Invalid email or password.";

    } else {

        try {

            // Retrieve the user's account

            $stmt = $pdo->prepare(

                "SELECT id, name, password, session_version
                 FROM users
                 WHERE email = ?"

            );

            $stmt->execute([$email]);

            $user = $stmt->fetch();


            // Verify the submitted password

            if (

                $user

                && password_verify($password, $user["password"])

            ) {

                // Establish an authenticated session

                session_regenerate_id(true);

                $_SESSION["user_id"] = $user["id"];

                $_SESSION["user_name"] = $user["name"];

                $_SESSION["session_version"] =
                    (int) $user["session_version"];

                $_SESSION["csrf_token"] =
                    bin2hex(random_bytes(32));


                setMessage(

                    "Welcome back, " . $user["name"] . "!"

                );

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
            Log in to connect with fellow Spartans.
        </p>


        <?php if ($error !== ""): ?>

            <div class="alert alert-danger" role="alert">
                <?= escape($error) ?>
            </div>

        <?php endif; ?>


        <!-- Login form -->

        <form method="POST" action="login.php">

            <input type="hidden"
                   name="csrf_token"
                   value="<?= escape($_SESSION["csrf_token"]) ?>">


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


            <!-- Password and recovery link -->

            <div class="mb-4">

                <div class="d-flex justify-content-between
                            align-items-center">

                    <label for="password" class="form-label">
                        Password
                    </label>

                    <a href="forgot-password.php" class="small">
                        Forgot password?
                    </a>

                </div>

                <div class="input-group">

                    <input type="password"
                           id="password"
                           name="password"
                           class="form-control"
                           autocomplete="current-password"
                           placeholder="Enter your password"
                           required>

                    <button type="button"
                            class="btn btn-outline-secondary password-toggle"
                            data-target="password"
                            aria-controls="password"
                            aria-pressed="false">

                        Show

                    </button>

                </div>

            </div>


            <button class="btn btn-primary w-100"
                    type="submit">

                Log in

            </button>

        </form>


        <p class="text-center mt-4 mb-0">

            New to CampusFinders?

            <a href="register.php">Sign up</a>

        </p>

    </div>

</main>

<?php include "footer.php"; ?>