<?php

require_once "session.php";
require_once "db.php";


$pageTitle = "Campus Lost & Found";


// Retrieve search and filter values

$keyword = field($_GET, "keyword");

$category = field($_GET, "category");

$type = field($_GET, "type");

$location = field($_GET, "location");

$status = isset($_GET["status"])
    ? field($_GET, "status")
    : "open";


// Validate filter options

if (!in_array($status, ["open", "resolved", "all"], true)) {

    $status = "open";

}

if (!in_array($type, ["lost", "found"], true)) {

    $type = "";

}

if (!in_array($category, $categories, true)) {

    $category = "";

}


// Establish the base SQL query
// JOIN connects each item to its author's account

$sql = "SELECT
            items.id,
            items.name,
            items.description,
            items.type,
            items.category,
            items.location,
            items.item_date,
            items.status,
            items.created_at,
            users.name AS author
        FROM items
        JOIN users ON items.user_id = users.id
        WHERE 1 = 1";


// Store prepared statement parameters

$params = [];


// Search by keyword

if ($keyword !== "") {

    $sql .= " AND (
        items.name LIKE ?
        OR items.description LIKE ?
        OR items.location LIKE ?
    )";

    $search = "%" . $keyword . "%";

    $params[] = $search;

    $params[] = $search;

    $params[] = $search;

}


// Filter by category

if ($category !== "") {

    $sql .= " AND items.category = ?";

    $params[] = $category;

}


// Filter by lost or found

if ($type !== "") {

    $sql .= " AND items.type = ?";

    $params[] = $type;

}


// Filter by location

if ($location !== "") {

    $sql .= " AND items.location LIKE ?";

    $params[] = "%" . $location . "%";

}


// Filter by status

if ($status !== "all") {

    $sql .= " AND items.status = ?";

    $params[] = $status;

}


// Sort newest posts first

$sql .= " ORDER BY items.created_at DESC, items.id DESC";


// Retrieve matching items from the database

$items = [];

$loadError = "";


try {

    $stmt = $pdo->prepare($sql);

    $stmt->execute($params);

    $items = $stmt->fetchAll();

} catch (PDOException $e) {

    error_log($e->getMessage());

    $loadError = "Unable to load items. Please try again.";

    http_response_code(500);

}

include "header.php";

?>

<main>

    <!-- Homepage introduction -->

    <section class="hero">

        <div class="container">

            <div class="hero-content">

                <span class="eyebrow">

                    SPARTANS HELPING SPARTANS

                </span>

                <h1>

                    Lost something?<br>

                    <span>Let's find it.</span>

                </h1>

                <p class="hero-description">

                    A space for SJSU students to help each other
                    find and recover missing belongings.

                </p>

                <div class="d-flex flex-wrap gap-3">

                    <a href="create-post.php"
                       class="btn btn-gold">

                        + Post an item

                    </a>

                    <a href="#browse"
                       class="btn btn-outline-light">

                        Browse items

                    </a>

                </div>

            </div>

        </div>

    </section>


    <!-- Item directory -->

    <section id="browse" class="container py-5">

        <div class="section-heading">

            <span class="eyebrow">

                OUR CAMPUS COMMUNITY

            </span>

            <h2>Campus lost &amp; found</h2>

            <p class="text-secondary">

                Find something you've lost, or help someone
                else find what they're missing.

            </p>

        </div>


        <!-- Search and filter form -->

        <form method="GET"
              action="index.php#browse"
              class="search-panel">

            <!-- Keyword search -->

            <div class="mb-3">

                <label for="keyword" class="form-label">

                    What are you looking for?

                </label>

                <input type="search"
                       id="keyword"
                       name="keyword"
                       class="form-control"
                       placeholder="Search for an item..."
                       value="<?= escape($keyword) ?>">

            </div>


            <div class="row g-3">

                <!-- Lost and found filter -->

                <div class="col-sm-6 col-lg-3">

                    <label for="type" class="form-label">
                        Lost or found
                    </label>

                    <select id="type"
                            name="type"
                            class="form-select">

                        <option value="">All items</option>

                        <option value="lost"
                            <?= $type === "lost"
                                ? "selected" : "" ?>>

                            Lost

                        </option>

                        <option value="found"
                            <?= $type === "found"
                                ? "selected" : "" ?>>

                            Found

                        </option>

                    </select>

                </div>


                <!-- Category filter -->

                <div class="col-sm-6 col-lg-3">

                    <label for="category" class="form-label">
                        Category
                    </label>

                    <select id="category"
                            name="category"
                            class="form-select">

                        <option value="">All categories</option>

                        <?php foreach ($categories as $option): ?>

                            <option value="<?= escape($option) ?>"
                                <?= $category === $option
                                    ? "selected" : "" ?>>

                                <?= escape($option) ?>

                            </option>

                        <?php endforeach; ?>

                    </select>

                </div>


                <!-- Location filter -->

                <div class="col-sm-6 col-lg-3">

                    <label for="location" class="form-label">
                        Location
                    </label>

                    <input type="text"
                           id="location"
                           name="location"
                           class="form-control"
                           placeholder="Any campus location"
                           value="<?= escape($location) ?>">

                </div>


                <!-- Item status filter -->

                <div class="col-sm-6 col-lg-3">

                    <label for="status" class="form-label">
                        Status
                    </label>

                    <select id="status"
                            name="status"
                            class="form-select">

                        <option value="open"
                            <?= $status === "open"
                                ? "selected" : "" ?>>

                            Active

                        </option>

                        <option value="resolved"
                            <?= $status === "resolved"
                                ? "selected" : "" ?>>

                            Returned

                        </option>

                        <option value="all"
                            <?= $status === "all"
                                ? "selected" : "" ?>>

                            All statuses

                        </option>

                    </select>

                </div>

            </div>


            <!-- Search actions -->

            <div class="d-flex flex-wrap gap-2 mt-4">

                <button type="submit" class="btn btn-primary">

                    Search items

                </button>

                <a href="index.php#browse"
                   class="btn btn-outline-secondary">

                    Clear filters

                </a>

            </div>

        </form>


        <?php if ($loadError !== ""): ?>

            <!-- Database loading error -->

            <div class="alert alert-danger mt-4" role="alert">

                <?= escape($loadError) ?>

            </div>


        <?php else: ?>

            <!-- Number of matching items -->

            <div class="d-flex justify-content-between
                        align-items-center mb-4 mt-4">

                <h2 class="h4 mb-0">

                    Recent posts

                </h2>

                <span class="text-secondary">

                    <?= count($items) ?>
                    item<?= count($items) === 1 ? "" : "s" ?>

                </span>

            </div>


            <?php if (empty($items)): ?>

                <!-- No matching items -->

                <div class="empty-state">

                    <h2>No matching items</h2>

                    <p>

                        Try searching for something else
                        or clearing your filters.

                    </p>

                    <a href="index.php#browse"
                       class="btn btn-outline-secondary">

                        Clear filters

                    </a>

                </div>


            <?php else: ?>

                <!-- Display the matching items -->

                <div class="row g-4">

                    <?php foreach ($items as $item): ?>

                        <div class="col-sm-6 col-lg-4">

                            <article class="item-card">

                                <!-- Item labels -->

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


                                <!-- Author and details link -->

                                <div class="card-bottom">

                                    <span class="small text-secondary">

                                        Posted by
                                        <?= escape($item["author"]) ?>

                                    </span>

                                    <a href="details.php?id=<?= (int) $item["id"] ?>"
                                       class="details-link">

                                        View details &rarr;

                                    </a>

                                </div>

                            </article>

                        </div>

                    <?php endforeach; ?>

                </div>

            <?php endif; ?>

        <?php endif; ?>

    </section>

</main>

<?php include "footer.php"; ?>