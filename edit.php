<?php

require_once "session.php";

requireLogin();

require_once "db.php";


$pageTitle = "Edit post";

$buttonText = "Save changes";

$error = "";


// Retrieve and validate the item ID

$id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);


if (!$id || $id < 1) {

    setMessage("Invalid post ID.", "danger");

    redirect("my-posts.php");

}


// Retrieve the post and verify ownership

try {

    $stmt = $pdo->prepare(

        "SELECT * FROM items
         WHERE id = ?
         AND user_id = ?"

    );

    $stmt->execute([

        $id,

        $_SESSION["user_id"]

    ]);

    $item = $stmt->fetch();

} catch (PDOException $e) {

    error_log($e->getMessage());

    setMessage("Unable to load your post.", "danger");

    redirect("my-posts.php");

}


if (!$item) {

    setMessage(

        "Post not found or you do not have permission to edit it.",

        "danger"

    );

    redirect("my-posts.php");

}


// Process submitted changes

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    verifyToken();


    // List the fields that can be edited

    $fields = [

        "name",

        "description",

        "type",

        "category",

        "location",

        "item_date",

        "contact_info"

    ];

    $updatedItem = [];


    foreach ($fields as $key) {

        $updatedItem[$key] = field($_POST, $key);

    }


    // Validate the updated values

    $error = validatePost($updatedItem);

    $item = array_merge($item, $updatedItem);


    if ($error === "") {

        try {

            // Update the item only if the current user owns it

            $stmt = $pdo->prepare(

                "UPDATE items SET
                    name = ?,
                    description = ?,
                    type = ?,
                    category = ?,
                    location = ?,
                    item_date = ?,
                    contact_info = ?
                 WHERE id = ?
                 AND user_id = ?"

            );

            $stmt->execute([

                $item["name"],

                $item["description"],

                $item["type"],

                $item["category"],

                $item["location"],

                $item["item_date"],

                $item["contact_info"],

                $id,

                $_SESSION["user_id"]

            ]);


            // Verify that the post still exists
            // Zero affected rows may mean no values changed

            if ($stmt->rowCount() === 0) {

                $check = $pdo->prepare(

                    "SELECT id FROM items
                     WHERE id = ? AND user_id = ?"

                );

                $check->execute([

                    $id,

                    $_SESSION["user_id"]

                ]);

                if (!$check->fetch()) {

                    setMessage(

                        "This post is no longer available.",

                        "danger"

                    );

                    redirect("my-posts.php");

                }

            }


            setMessage("Your changes have been saved.");

            redirect("my-posts.php");

        } catch (PDOException $e) {

            error_log($e->getMessage());

            $error = "Unable to save your changes. Please try again.";

        }

    }

}

include "header.php";

?>

<main class="container py-5">

    <div class="form-page">

        <div class="page-heading">

            <span class="eyebrow">MY POSTS</span>

            <h1>Edit post</h1>

            <p class="text-secondary">
                Update your item's information.
            </p>

        </div>


        <?php if ($error !== ""): ?>

            <div class="alert alert-danger" role="alert">
                <?= escape($error) ?>
            </div>

        <?php endif; ?>


        <!-- Reuse the form with existing item information -->

        <?php include "post-form.php"; ?>

    </div>

</main>

<?php include "footer.php"; ?>