<?php

require_once "session.php";

requireLogin();

require_once "db.php";


$pageTitle = "My Posts";

$items = [];

$loadError = "";


// Retrieve only the authenticated user's posts

try {

    $stmt = $pdo->prepare(

        "SELECT * FROM items
         WHERE user_id = ?
         ORDER BY created_at DESC, id DESC"

    );

    $stmt->execute([$_SESSION["user_id"]]);

    $items = $stmt->fetchAll();

} catch (PDOException $e) {

    error_log($e->getMessage());

    $loadError = "Unable to load your posts. Please try again.";

    http_response_code(500);

}

include "header.php";

?>

<main class="container py-5">

    <!-- Page heading -->

    <div class="d-flex justify-content-between
                align-items-start flex-wrap gap-3 mb-4">

        <div>

            <span class="eyebrow">YOUR ACTIVITY</span>

            <h1>My Posts</h1>

            <p class="text-secondary mb-0">
                Keep track of the items you've lost or found.
            </p>

        </div>

        <a href="create-post.php" class="btn btn-primary">
            + New post
        </a>

    </div>


    <?php if ($loadError !== ""): ?>

        <div class="alert alert-danger" role="alert">
            <?= escape($loadError) ?>
        </div>


    <?php elseif (empty($items)): ?>

        <!-- Empty state -->

        <div class="empty-state">

            <h2>No posts yet</h2>

            <p>

                Lost or found something?
                Share your first post with the community.

            </p>

            <a href="create-post.php" class="btn btn-primary">
                Create a post
            </a>

        </div>


    <?php else: ?>

        <!-- Personal item listings -->

        <div class="row g-4">

            <?php foreach ($items as $item): ?>

                <div class="col-md-6 col-lg-4">

                    <article class="item-card">

                        <!-- Type and status labels -->

                        <div class="d-flex justify-content-between
                                    align-items-center mb-3">

                            <span class="item-type <?= escape($item["type"]) ?>">

                                <?= ucfirst(escape($item["type"])) ?>

                            </span>

                            <span class="status-label <?= escape($item["status"]) ?>">

                                <?= escape(statusLabel($item["status"])) ?>

                            </span>

                        </div>


                        <!-- Item information -->

                        <span class="item-category">
                            <?= escape($item["category"]) ?>
                        </span>

                        <h2 class="item-title">

                            <a href="details.php?id=<?= (int) $item["id"] ?>">
                                <?= escape($item["name"]) ?>
                            </a>

                        </h2>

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


                        <!-- Management actions -->

                        <div class="card-actions">

                            <a href="edit.php?id=<?= (int) $item["id"] ?>"
                               class="btn btn-outline-secondary btn-sm">

                                Edit

                            </a>


                            <!-- Mark active items as returned -->

                            <?php if ($item["status"] === "open"): ?>

                                <form method="POST" action="resolve.php">

                                    <input type="hidden"
                                           name="id"
                                           value="<?= (int) $item["id"] ?>">

                                    <input type="hidden"
                                           name="csrf_token"
                                           value="<?= escape($_SESSION["csrf_token"]) ?>">

                                    <button type="submit"
                                            class="btn btn-outline-success btn-sm">

                                        Mark as returned

                                    </button>

                                </form>

                            <?php endif; ?>


                            <!-- Delete a post -->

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