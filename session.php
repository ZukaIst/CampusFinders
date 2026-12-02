<?php

// CampusFinders
// Shared sessions and security functions

ini_set("session.use_strict_mode", "1");

session_set_cookie_params([
    "httponly" => true,
    "secure" => !empty($_SERVER["HTTPS"])
        && $_SERVER["HTTPS"] !== "off",
    "samesite" => "Lax"
]);

session_start();


// Create a security token for forms

if (empty($_SESSION["csrf_token"])) {
    $_SESSION["csrf_token"] = bin2hex(random_bytes(32));
}


// Safely display user-submitted text

function escape($value) {
    return htmlspecialchars(
        (string) $value,
        ENT_QUOTES,
        "UTF-8"
    );
}


// Retrieve a text value from a form or URL

function field($source, $name) {

    if (isset($source[$name])
        && is_string($source[$name])) {

        return trim($source[$name]);

    }

    return "";
}


// Check whether the user is logged in

function isLoggedIn() {
    return isset($_SESSION["user_id"]);
}


// Redirect to another page

function redirect($page) {
    header("Location: " . $page);
    exit;
}


// Require a logged-in user

function requireLogin() {

    if (!isLoggedIn()) {

        setMessage(
            "Please log in to continue.",
            "danger"
        );

        redirect("login.php");

    }
}


// Verify the form security token

function verifyToken() {

    if (
        $_SERVER["REQUEST_METHOD"] !== "POST"
        || empty($_POST["csrf_token"])
        || !is_string($_POST["csrf_token"])
        || empty($_SESSION["csrf_token"])
        || !hash_equals(
            $_SESSION["csrf_token"],
            $_POST["csrf_token"]
        )
    ) {

        http_response_code(403);
        exit("Invalid form request.");

    }
}


// Display temporary success or error messages

function setMessage($message, $type = "success") {

    $_SESSION["message"] = $message;
    $_SESSION["message_type"] = $type;

}


// Shared report categories

$categories = [
    "Electronics",
    "Clothing",
    "Bags",
    "Keys",
    "Cards and IDs",
    "Books and Supplies",
    "Accessories",
    "Other"
];


// Validate report data

function validateReport($item) {

    global $categories;

    foreach ($item as $value) {

        if ($value === "") {
            return "Please complete all required fields.";
        }

    }

    if (!in_array($item["type"], ["lost", "found"], true)) {
        return "Please select a valid report type.";
    }

    if (!in_array($item["category"], $categories, true)) {
        return "Please select a valid category.";
    }

    if (
        strlen($item["name"]) > 100
        || strlen($item["location"]) > 150
        || strlen($item["contact_info"]) > 255
        || strlen($item["description"]) > 5000
    ) {
        return "One or more fields are too long.";
    }

    $date = DateTime::createFromFormat(
        "!Y-m-d",
        $item["item_date"]
    );

    if (
        !$date
        || $date->format("Y-m-d") !== $item["item_date"]
        || $item["item_date"] > date("Y-m-d")
        || $item["item_date"] < "1000-01-01"
    ) {
        return "Please enter a valid date.";
    }

    return "";
}