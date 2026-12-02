<?php

// Shared form for creating and editing reports.
// The parent page supplies $item and $buttonText.

?>

<form method="POST" class="content-card">

    <input type="hidden"
           name="csrf_token"
           value="<?= escape($_SESSION["csrf_token"]) ?>">

    <div class="mb-4">

        <fieldset>

            <legend class="form-label">
                Report type
            </legend>

            <div class="d-flex gap-4">

                <div class="form-check">

                    <input type="radio"
                           class="form-check-input"
                           id="lost"
                           name="type"
                           value="lost"
                           <?= $item["type"] === "lost" ? "checked" : "" ?>
                           required>

                    <label class="form-check-label" for="lost">
                        I lost something
                    </label>

                </div>

                <div class="form-check">

                    <input type="radio"
                           class="form-check-input"
                           id="found"
                           name="type"
                           value="found"
                           <?= $item["type"] === "found" ? "checked" : "" ?>>

                    <label class="form-check-label" for="found">
                        I found something
                    </label>

                </div>

            </div>

        </fieldset>

    </div>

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

                    <option
                        value="<?= escape($category) ?>"
                        <?= $item["category"] === $category
                            ? "selected" : "" ?>>

                        <?= escape($category) ?>

                    </option>

                <?php endforeach; ?>

            </select>

        </div>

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

    <div class="mb-3">

        <label for="location" class="form-label">
            Location
        </label>

        <input type="text"
               id="location"
               name="location"
               class="form-control"
               maxlength="150"
               placeholder="e.g. Library entrance"
               value="<?= escape($item["location"]) ?>"
               required>

    </div>

    <div class="mb-3">

        <label for="description" class="form-label">
            Description
        </label>

        <textarea id="description"
                  name="description"
                  class="form-control"
                  rows="5"
                  maxlength="5000"
                  placeholder="Describe the item..."
                  required><?= escape($item["description"]) ?></textarea>

    </div>

    <div class="mb-4">

        <label for="contact_info" class="form-label">
            Contact information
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

            This information will be publicly visible.
            Only provide contact details you are comfortable sharing.

        </div>

    </div>

    <div class="d-flex gap-2">

        <button type="submit" class="btn btn-primary">
            <?= escape($buttonText) ?>
        </button>

        <a href="my-posts.php"
           class="btn btn-outline-secondary">
            Cancel
        </a>

    </div>

</form>