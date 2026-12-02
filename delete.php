/*
    CampusFinders
    File: delete.php
    Branch: reports

    PURPOSE:
    Allows users to permanently delete their own reports.

    REQUIREMENTS:
    1. Start or resume a PHP session.
    2. Check if the user is logged in.
    3. Accept the item ID through a POST request.
    4. Validate the item ID and security token.
    5. Connect to the database using db.php.
    6. Check if the report belongs to the current user.
    7. Delete the selected report from the items table.
    8. Redirect the user to my-posts.php.
    9. Stop further PHP execution using exit.

    IMPORTANT:
    - Only accept POST requests.
    - Never delete reports using a GET request or URL alone.
    - Users must never delete another user's report.
    - Use both the item ID and user ID in the DELETE query.
    - Use PDO prepared statements.
    - A confirmation message should appear before deletion
      on the My Posts page.
    - This file does not need a visual interface.
*/

<?php

require_once "session.php";

requireLogin();

verifyToken();

require "db.php";

$id = filter_input(INPUT_POST, "id", FILTER_VALIDATE_INT);

if (!$id || $id < 1) {

    setMessage("Invalid report ID.", "danger");

    redirect("my-posts.php");

}

try {

    $stmt = $pdo->prepare(
        "DELETE FROM items
         WHERE id = ? AND user_id = ?"
    );

    $stmt->execute([
        $id,
        $_SESSION["user_id"]
    ]);

    if ($stmt->rowCount() > 0) {

        setMessage("Your report was deleted successfully.");

    } else {

        setMessage(
            "Report not found or you do not have permission to delete it.",
            "danger"
        );

    }

} catch (PDOException $e) {

    error_log($e->getMessage());

    setMessage("Unable to delete the report.", "danger");

}

redirect("my-posts.php");