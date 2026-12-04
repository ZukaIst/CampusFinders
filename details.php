<?php

require_once "session.php";

require_once "db.php";


$pageTitle = "Item details";


// ========================================
// 1. Retrieve and validate the item ID
// ========================================

$id = filter_input(

    INPUT_GET,

    "id",

    FILTER_VALIDATE_INT

);

$item = false;

$loadError = "";


// ========================================
// 2. Retrieve the selected item
// ========================================

if ($id && $id > 0) {

    try {

        $stmt = $pdo->prepare(

            "SELECT items.*, users.name AS author
             FROM items
             JOIN users ON items.user_id = users.id
             WHERE items.id = ?"

        );

        $stmt->execute([$id]);

        $item = $stmt->fetch();

    } catch (PDOException $e) {

        error_log($e->getMessage());

        $loadError = "Unable to load this item. Please try again.";

        http_response_code(500);

    }

}


// ========================================
// 3. Set the page title and response status
// ========================================

if ($item) {

    $pageTitle = $item["name"];

} elseif ($loadError === "") {

    http_response_code(404);

}


include "header.php";

?>

<main class="container py-5">

    <div class="details-page">

        <a href="index.php#browse"
           class="details-link d-inline-block mb-4">

            &larr; Back to all items

        </a>


        <!-- Display database errors -->

        <?php if ($loadError !== ""): ?>

            <div class="alert alert-danger" role="alert">

                <?= escape($loadError) ?>

            </div>


        <!-- Display missing item message -->

        <?php elseif (!$item): ?>

            <div class="empty-state">

                <h1>Item not found</h1>

                <p>

                    This post may have been removed
                    or is no longer available.

                </p>

                <a href="index.php"
                   class="btn btn-primary">

                    Browse items

                </a>

            </div>


        <?php else: ?>


            <!-- Display item information -->

            <article class="content-card">


                <!-- Item type and status -->

                <div class="d-flex gap-2 mb-4">

                    <span class="item-type <?= escape($item["type"]) ?>">

                        <?= ucfirst(escape($item["type"])) ?>

                    </span>

                    <span class="status-label <?= escape($item["status"]) ?>">

                        <?= escape(statusLabel($item["status"])) ?>

                    </span>

                </div>


                <!-- Item title and author -->

                <h1>

                    <?= escape($item["name"]) ?>

                </h1>

                <p class="text-secondary">

                    Posted by <?= escape($item["author"]) ?>

                </p>

                <hr>


                <!-- Item information -->

                <div class="row g-4 my-3">

                    <div class="col-md-4">

                        <span class="detail-label">

                            Category

                        </span>

                        <p>

                            <?= escape($item["category"]) ?>

                        </p>

                    </div>


                    <div class="col-md-4">

                        <span class="detail-label">

                            Location

                        </span>

                        <p>

                            <?= escape($item["location"]) ?>

                        </p>

                    </div>


                    <div class="col-md-4">

                        <span class="detail-label">

                            Date lost or found

                        </span>

                        <p>

                            <?= escape($item["item_date"]) ?>

                        </p>

                    </div>

                </div>


                <!-- Item description -->

                <h2 class="h5">

                    About this item

                </h2>

                <p class="full-description">

                    <?= nl2br(escape($item["description"])) ?>

                </p>


                <!-- ========================================
                     Contact information
                     ======================================== -->

                <?php if ($item["status"] === "open"): ?>

                    <div class="contact-panel">

                        <h2 class="h5">

                            Get in touch

                        </h2>

                        <p>

                            <?php if ($item["type"] === "lost"): ?>

                                Found this item?
                                Contact the student to arrange its return.

                            <?php else: ?>

                                Think this item belongs to you?
                                Contact the student to get it back.

                            <?php endif; ?>

                        </p>


                        <!-- Create a clickable email link if valid -->

                        <?php if (

                            filter_var(

                                $item["contact_info"],

                                FILTER_VALIDATE_EMAIL

                            )

                        ): ?>

                            <a href="mailto:<?= escape(rawurlencode($item["contact_info"])) ?>">

                                <?= escape($item["contact_info"]) ?>

                            </a>

                        <?php else: ?>

                            <strong>

                                <?= escape($item["contact_info"]) ?>

                            </strong>

                        <?php endif; ?>

                    </div>


                <!-- Hide contact details when returned -->

                <?php else: ?>

                    <div class="alert alert-success">

                        Good news! This item has been returned.

                    </div>

                <?php endif; ?>


                <!-- Display Edit option to the owner only -->

                <?php if (

                    isLoggedIn()

                    && (int) $_SESSION["user_id"]
                        === (int) $item["user_id"]

                ): ?>

                    <div class="mt-4">

                        <a href="edit.php?id=<?= (int) $item["id"] ?>"
                           class="btn btn-outline-secondary">

                            Edit my post

                        </a>

                    </div>

                <?php endif; ?>

            </article>

        <?php endif; ?>

    </div>

</main>

<?php include "footer.php"; ?>