<?php

// Prevent direct access to this shared component

if (!isset($item, $buttonText, $categories)) {

    http_response_code(404);

    exit("Page not found.");

}

?>

<form method="POST" class="content-card">

    <input type="hidden"
           name="csrf_token"
           value="<?= escape($_SESSION["csrf_token"]) ?>">


    <!-- Lost or found selection -->

    <fieldset class="mb-4">

        <legend class="form-label">
            Did you lose or find something?
        </legend>

        <div class="type-options">

            <label class="type-option">

                <input type="radio"
                       name="type"
                       value="lost"
                       <?= $item["type"] === "lost" ? "checked" : "" ?>
                       required>

                <span>

                    <strong>I lost something</strong>

                    <small>I'm looking for my belongings.</small>

                </span>

            </label>

            <label class="type-option">

                <input type="radio"
                       name="type"
                       value="found"
                       <?= $item["type"] === "found" ? "checked" : "" ?>
                       required>

                <span>

                    <strong>I found something</strong>

                    <small>I want to help find its owner.</small>

                </span>

            </label>

        </div>

    </fieldset>


    <!-- Item name -->

    <div class="mb-3">

        <label for="name" class="form-label">
            Item name
        </label>

        <input type="text"
               id="name"
               name="name"
               class="form-control"
               maxlength="100"
               placeholder="e.g. Black backpack"
               value="<?= escape($item["name"]) ?>"
               required>

    </div>


    <div class="row">

        <!-- Category selection -->

        <div class="col-md-6 mb-3">

            <label for="category" class="form-label">
                Category
            </label>

            <select id="category"
                    name="category"
                    class="form-select"
                    required>

                <option value="">Select a category</option>

                <?php foreach ($categories as $category): ?>

                    <option value="<?= escape($category) ?>"
                        <?= $item["category"] === $category
                            ? "selected" : "" ?>>

                        <?= escape($category) ?>

                    </option>

                <?php endforeach; ?>

            </select>

        </div>


        <!-- Date selection -->

        <div class="col-md-6 mb-3">

            <label for="item_date" class="form-label">
                Date lost or found
            </label>

            <input type="date"
                   id="item_date"
                   name="item_date"
                   class="form-control"
                   max="<?= date("Y-m-d") ?>"
                   value="<?= escape($item["item_date"]) ?>"
                   required>

        </div>

    </div>


    <!-- Location -->

    <div class="mb-3">

        <label for="location" class="form-label">
            Location
        </label>

        <input type="text"
               id="location"
               name="location"
               class="form-control"
               maxlength="150"
               placeholder="e.g. King Library, second floor"
               value="<?= escape($item["location"]) ?>"
               required>

    </div>


    <!-- Description -->

    <div class="mb-3">

        <label for="description" class="form-label">
            Tell us about the item
        </label>

        <textarea id="description"
                  name="description"
                  class="form-control"
                  rows="5"
                  maxlength="5000"
                  placeholder="Describe the item and any helpful details..."
                  required><?= escape($item["description"]) ?></textarea>

    </div>


    <!-- Public contact information -->

    <div class="mb-4">

        <label for="contact_info" class="form-label">
            How can someone contact you?
        </label>

        <input type="text"
               id="contact_info"
               name="contact_info"
               class="form-control"
               maxlength="255"
               placeholder="Email or preferred contact method"
               value="<?= escape($item["contact_info"]) ?>"
               required>

        <div class="form-text">

            Your contact information will be publicly visible
            while this post is active. Only share information
            you are comfortable making public.

        </div>

    </div>


    <!-- Form actions -->

    <div class="d-flex flex-wrap gap-2">

        <button type="submit" class="btn btn-primary">
            <?= escape($buttonText) ?>
        </button>

        <a href="my-posts.php"
           class="btn btn-outline-secondary">

            Cancel

        </a>

    </div>

</form>