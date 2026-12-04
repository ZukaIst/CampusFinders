<?php

// Configure session security

ini_set("session.use_strict_mode", "1");

session_set_cookie_params([

    "httponly" => true,

    "secure" => !empty($_SERVER["HTTPS"])
        && $_SERVER["HTTPS"] !== "off",

    "samesite" => "Lax"

]);


// Start or resume the session

session_start();


// Verify that an authenticated session is still valid

if (isset($_SESSION["user_id"])) {

    require_once __DIR__ . "/db.php";

    try {

        $stmt = $pdo->prepare(

            "SELECT name, session_version
             FROM users
             WHERE id = ?"

        );

        $stmt->execute([$_SESSION["user_id"]]);

        $account = $stmt->fetch();

    } catch (PDOException $e) {

        error_log($e->getMessage());

        http_response_code(500);

        exit("Unable to verify your account.");

    }


    // Compare the session version with the database

    if (

        !$account

        || !isset($_SESSION["session_version"])

        || (int) $_SESSION["session_version"]
            !== (int) $account["session_version"]

    ) {

        $_SESSION = [];

        session_regenerate_id(true);

        $_SESSION["message"] =
            "Please log in again.";

        $_SESSION["message_type"] = "danger";

    } else {

        // Keep the displayed name up to date

        $_SESSION["user_name"] = $account["name"];

    }

}


// Generate a CSRF security token

if (empty($_SESSION["csrf_token"])) {

    $_SESSION["csrf_token"] =
        bin2hex(random_bytes(32));

}


// Safely display user-submitted text

function escape($value) {

    return htmlspecialchars(

        (string) $value,

        ENT_QUOTES | ENT_SUBSTITUTE,

        "UTF-8"

    );

}


// Retrieve submitted text

function field($source, $name) {

    if (

        isset($source[$name])

        && is_string($source[$name])

    ) {

        return trim($source[$name]);

    }

    return "";

}


// Check login status

function isLoggedIn() {

    return isset($_SESSION["user_id"]);

}


// Redirect to another page

function redirect($page) {

    header("Location: " . $page);

    exit;

}


// Protect pages that require authentication

function requireLogin() {

    if (!isLoggedIn()) {

        setMessage(

            "Please log in to continue.",

            "danger"

        );

        redirect("login.php");

    }

}


// Verify the security token of a POST request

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

        exit("Invalid form request. Please return and try again.");

    }

}


// Store temporary notification messages

function setMessage($message, $type = "success") {

    $_SESSION["message"] = $message;

    $_SESSION["message_type"] = $type;

}


// Convert database statuses into user-friendly text

function statusLabel($status) {

    if ($status === "resolved") {

        return "Returned";

    }

    return "Active";

}


// Validate a new password and confirmation

function validatePassword($password, $confirmation) {

    if (

        !is_string($password)

        || !is_string($confirmation)

        || $password === ""

        || $confirmation === ""

    ) {

        return "Please complete all password fields.";

    }

    if (strlen($password) < 8) {

        return "Your password must contain at least 8 characters.";

    }

    if (

        strlen($password) > 72

        || strpos($password, "\0") !== false

    ) {

        return "Please choose a valid password of up to 72 bytes.";

    }

    if ($password !== $confirmation) {

        return "Passwords do not match.";

    }

    return "";

}


// Shared item categories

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


// Validate information submitted through a post form

function validatePost($item) {

    global $categories;


    // Check required fields

    foreach ($item as $value) {

        if ($value === "") {

            return "Please complete all required fields.";

        }

    }


    // Check the item type

    if (!in_array($item["type"], ["lost", "found"], true)) {

        return "Please select Lost or Found.";

    }


    // Check the selected category

    if (!in_array($item["category"], $categories, true)) {

        return "Please select a valid category.";

    }


    // Check field lengths

    if (

        strlen($item["name"]) > 100

        || strlen($item["location"]) > 150

        || strlen($item["contact_info"]) > 255

        || strlen($item["description"]) > 5000

    ) {

        return "One or more fields are too long.";

    }


    // Validate the date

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


    // An empty string means validation was successful

    return "";

}