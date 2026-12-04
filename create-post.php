<?php

require_once "session.php";

requireLogin();

require_once "db.php";


$pageTitle = "Post an item";

$buttonText = "Publish post";

$error = "";


// Establish default form values

$item = [

    "name" => "",

    "description" => "",

    "type" => "lost",

    "category" => "",

    "location" => "",

    "item_date" => date("Y-m-d"),

    "contact_info" => ""

];


// Process the submitted post

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    verifyToken();


    // Retrieve all required form values

    foreach ($item as $key => $value) {

        $item[$key] = field($_POST, $key);

    }


    // Validate the submitted information

    $error = validatePost($item);


    if ($error === "") {

        try {

            // Insert the new item into MySQL

            $stmt = $pdo->prepare(

                "INSERT INTO items (
                    user_id,
                    name,
                    description,
                    type,
                    category,
                    location,
                    item_date,
                    contact_info
                )
                VALUES (?, ?, ?, ?, ?, ?, ?, ?)"

            );

            $stmt->execute([

                $_SESSION["user_id"],

                $item["name"],

                $item["description"],

                $item["type"],

                $item["category"],

                $item["location"],

                $item["item_date"],

                $item["contact_info"]

            ]);


            setMessage("Your post has been published!");

            redirect("my-posts.php");

        } catch (PDOException $e) {

            error_log($e->getMessage());

            $error = "Unable to publish your post. Please try again.";

        }

    }

}

include "header.php";

?>

<main class="container py-5">

    <div class="form-page">

        <div class="page-heading">

            <span class="eyebrow">
                SPARTANS HELPING SPARTANS
            </span>

            <h1>Post an item</h1>

            <p class="text-secondary">

                Lost or found something on campus?
                Let the community know.

            </p>

        </div>


        <!-- Display validation errors -->

        <?php if ($error !== ""): ?>

            <div class="alert alert-danger" role="alert">
                <?= escape($error) ?>
            </div>

        <?php endif; ?>


        <!-- Display the shared post form -->

        <?php include "post-form.php"; ?>

    </div>

</main>

<?php include "footer.php"; ?>