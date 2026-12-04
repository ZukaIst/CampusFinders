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


// Change the item's status

try {

    $stmt = $pdo->prepare(

        "UPDATE items
         SET status = 'resolved'
         WHERE id = ?
         AND user_id = ?
         AND status = 'open'"

    );

    $stmt->execute([

        $id,

        $_SESSION["user_id"]

    ]);


    // Check whether the status was changed

    if ($stmt->rowCount() > 0) {

        setMessage(

            "Great news! Your item has been marked as returned."

        );

    } else {

        setMessage(

            "This item is unavailable, already returned, or not yours.",

            "danger"

        );

    }

} catch (PDOException $e) {

    error_log($e->getMessage());

    setMessage(

        "Unable to update the item status.",

        "danger"

    );

}


// Return to the user's posts

redirect("my-posts.php");