/*
    CampusFinders
    File: edit.php
    Branch: reports

    PURPOSE:
    Allows users to edit their own existing item reports.

    EXPECTED URL:
    edit.php?id=ITEM_ID

    REQUIREMENTS:
    1. Start or resume a PHP session.
    2. Check if the user is logged in.
    3. Retrieve and validate the item ID from the URL.
    4. Connect to the database using db.php.
    5. Retrieve the selected report.
    6. Verify that the report belongs to the current user.
    7. Display a form containing the existing report information.
    8. Allow the user to update the information.
    9. Submit the updated information using POST.
    10. Validate the submitted fields and security token.
    11. Update the corresponding database record.
    12. Redirect the user to my-posts.php.

    EDITABLE FIELDS:
    - Item name
    - Description
    - Report type
    - Category
    - Location
    - Date lost or found
    - Contact information

    IMPORTANT:
    - Users must only be able to edit their own reports.
    - Check report ownership when displaying AND updating it.
    - Use PDO prepared statements.
    - Do not allow the user to change the report owner.
    - Handle missing or invalid report IDs.
    - Provide a Cancel option.
    - Use header.php and footer.php.
    - Use the shared style.css file.
*/

<?php

require_once "session.php";

requireLogin();

require "db.php";

$pageTitle = "Edit report";
$buttonText = "Save changes";

$error = "";

$id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);

if (!$id || $id < 1) {

    setMessage("Invalid report ID.", "danger");

    redirect("my-posts.php");

}

$stmt = $pdo->prepare(
    "SELECT * FROM items
     WHERE id = ? AND user_id = ?"
);

$stmt->execute([
    $id,
    $_SESSION["user_id"]
]);

$item = $stmt->fetch();

if (!$item) {

    setMessage(
        "Report not found or you do not have permission to edit it.",
        "danger"
    );

    redirect("my-posts.php");

}

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    verifyToken();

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

    $error = validateReport($updatedItem);

    $item = array_merge($item, $updatedItem);

    if ($error === "") {

        try {

            $stmt = $pdo->prepare(
                "UPDATE items SET
                    name = ?,
                    description = ?,
                    type = ?,
                    category = ?,
                    location = ?,
                    item_date = ?,
                    contact_info = ?
                 WHERE id = ? AND user_id = ?"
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

            setMessage("Your report was updated successfully.");

            redirect("my-posts.php");

        } catch (PDOException $e) {

            error_log($e->getMessage());

            $error = "Unable to update your report. Please try again.";

        }

    }

}

include "header.php";

?>

<main class="container py-5">

    <div class="form-page">

        <div class="page-heading">

            <span class="eyebrow">MANAGE YOUR REPORT</span>

            <h1>Edit report</h1>

            <p class="text-secondary">
                Update the information associated with your item.
            </p>

        </div>

        <?php if ($error !== ""): ?>

            <div class="alert alert-danger" role="alert">
                <?= escape($error) ?>
            </div>

        <?php endif; ?>

        <?php include "item-form.php"; ?>

    </div>

</main>

<?php include "footer.php"; ?>