<?php

require_once "session.php";

requireLogin();

verifyToken();

require_once "db.php";


// Retrieve the submitted item ID

$id = filter_input(INPUT_POST, "id", FILTER_VALIDATE_INT);


if (!$id || $id < 1) {

    setMessage("Invalid post ID.", "danger");

    redirect("my-posts.php");

}


// Delete the item if the current user owns it

try {

    $stmt = $pdo->prepare(

        "DELETE FROM items
         WHERE id = ?
         AND user_id = ?"

    );

    $stmt->execute([

        $id,

        $_SESSION["user_id"]

    ]);


    // Check whether the item was deleted

    if ($stmt->rowCount() > 0) {

        setMessage("Your post has been deleted.");

    } else {

        setMessage(

            "Post not found or you do not have permission to delete it.",

            "danger"

        );

    }

} catch (PDOException $e) {

    error_log($e->getMessage());

    setMessage(

        "Unable to delete your post. Please try again.",

        "danger"

    );

}


// Return to the user's posts

redirect("my-posts.php");