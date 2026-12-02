/*
    CampusFinders
    File: my-posts.php
    Branch: reports

    PURPOSE:
    Displays and manages reports created by the logged-in user.

    REQUIREMENTS:
    1. Start or resume a PHP session.
    2. Check if the user is logged in.
    3. Redirect visitors to login.php if necessary.
    4. Connect to the database using db.php.
    5. Retrieve reports belonging to the current user only.
    6. Display each report's information.
    7. Provide an Edit option for each report.
    8. Provide a Delete option for each report.
    9. Provide a Mark as Resolved option for open reports.
    10. Provide a link to create a new report.
    11. Display a message if the user has no reports.

    INFORMATION TO DISPLAY:
    - Item name
    - Report type
    - Category
    - Location
    - Date lost or found
    - Report status

    RELATED FILES:
    - report.php
    - details.php?id=ITEM_ID
    - edit.php?id=ITEM_ID
    - delete.php
    - resolve.php

    IMPORTANT:
    - Retrieve the user ID from $_SESSION["user_id"].
    - Do not display reports belonging to other users.
    - Use POST forms for deleting and resolving reports.
    - Include the item ID and security token in those forms.
    - Ask for confirmation before deleting a report.
    - Use header.php and footer.php.
    - Use the shared style.css file.
*/

<?php

require_once "session.php";

requireLogin();

require "db.php";

$pageTitle = "My Posts";

$stmt = $pdo->prepare(
    "SELECT * FROM items
     WHERE user_id = ?
     ORDER BY created_at DESC, id DESC"
);

$stmt->execute([$_SESSION["user_id"]]);

$items = $stmt->fetchAll();

include "header.php";

?>

<main class="container py-5">

    <div class="d-flex justify-content-between
                align-items-start flex-wrap gap-3 mb-4">

        <div>

            <span class="eyebrow">YOUR ACTIVITY</span>

            <h1>My Posts</h1>

            <p class="text-secondary mb-0">
                Manage your lost and found reports.
            </p>

        </div>

        <a href="report.php" class="btn btn-primary">
            + New report
        </a>

    </div>

    <?php if (empty($items)): ?>

        <div class="empty-state">

            <h2>You haven't created any reports yet.</h2>

            <p>
                Submit a lost or found item to get started.
            </p>

            <a href="report.php" class="btn btn-primary">
                Create your first report
            </a>

        </div>

    <?php else: ?>

        <div class="row g-4">

            <?php foreach ($items as $item): ?>

                <div class="col-md-6 col-lg-4">

                    <article class="item-card">

                        <div class="d-flex
                                    justify-content-between
                                    align-items-center mb-3">

                            <span class="report-label <?= escape($item["type"]) ?>">
                                <?= ucfirst(escape($item["type"])) ?>
                            </span>

                            <span class="status-label <?= escape($item["status"]) ?>">
                                <?= ucfirst(escape($item["status"])) ?>
                            </span>

                        </div>

                        <h2 class="item-title">

                            <a href="details.php?id=<?= (int) $item["id"] ?>">
                                <?= escape($item["name"]) ?>
                            </a>

                        </h2>

                        <p class="text-secondary">
                            <?= escape($item["category"]) ?>
                        </p>

                        <p class="item-description">
                            <?= escape($item["description"]) ?>
                        </p>

                        <div class="item-meta">

                            <p>
                                Location:
                                <?= escape($item["location"]) ?>
                            </p>

                            <p>
                                Date:
                                <?= escape($item["item_date"]) ?>
                            </p>

                        </div>

                        <div class="card-actions">

                            <a href="edit.php?id=<?= (int) $item["id"] ?>"
                               class="btn btn-outline-secondary btn-sm">

                                Edit

                            </a>

                            <?php if ($item["status"] === "open"): ?>

                                <form method="POST"
                                      action="resolve.php">

                                    <input type="hidden"
                                           name="id"
                                           value="<?= (int) $item["id"] ?>">

                                    <input type="hidden"
                                           name="csrf_token"
                                           value="<?= escape($_SESSION["csrf_token"]) ?>">

                                    <button type="submit"
                                            class="btn btn-outline-success btn-sm">

                                        Mark resolved

                                    </button>

                                </form>

                            <?php endif; ?>

                            <form method="POST"
                                  action="delete.php"
                                  class="delete-form">

                                <input type="hidden"
                                       name="id"
                                       value="<?= (int) $item["id"] ?>">

                                <input type="hidden"
                                       name="csrf_token"
                                       value="<?= escape($_SESSION["csrf_token"]) ?>">

                                <button type="submit"
                                        class="btn btn-outline-danger btn-sm">

                                    Delete

                                </button>

                            </form>

                        </div>

                    </article>

                </div>

            <?php endforeach; ?>

        </div>

    <?php endif; ?>

</main>

<?php include "footer.php"; ?>