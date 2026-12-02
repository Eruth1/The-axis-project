<?php
/*
 * functions.php - shared helpers for login.php, logout.php and manage.php.
 * Functions used by those pages: start_session(), e(), db_connect(),
 * csrf_token(), csrf_ok(), require_login().
 */

const SESSION_IDLE_LIMIT = 1800; /* 30 minutes of inactivity */

function start_session()
{
    if (session_status() === PHP_SESSION_NONE) {
        $https = !empty($_SERVER["HTTPS"]) && $_SERVER["HTTPS"] !== "off";
        session_set_cookie_params([
            "lifetime" => 0,
            "path"     => "/",
            "secure"   => $https,
            "httponly" => true,    /* JavaScript cannot read the session cookie */
            "samesite" => "Lax",   /* cookie is not sent on cross-site POSTs */
        ]);
        session_start();
    }
}

function e($text)
{
    return htmlspecialchars((string)$text, ENT_QUOTES, "UTF-8");
}

/* Returns a mysqli connection, or false if MySQL is down or the database is missing. */
function db_connect()
{
    require "settings.php";            /* $host, $user, $pwd, $sql_db stay local to this function */
    mysqli_report(MYSQLI_REPORT_OFF);  /* PHP 8.1+ throws by default; we check return values instead */
    $conn = @mysqli_connect($host, $user, $pwd, $sql_db);
    if ($conn) {
        mysqli_set_charset($conn, "utf8mb4");
    }
    return $conn;
}

function csrf_token()
{
    start_session();
    if (empty($_SESSION["csrf"])) {
        $_SESSION["csrf"] = bin2hex(random_bytes(32));
    }
    return $_SESSION["csrf"];
}

function csrf_ok($token)
{
    start_session();
    return is_string($token)
        && !empty($_SESSION["csrf"])
        && hash_equals($_SESSION["csrf"], $token);
}

/* The session check: not logged in, or idle too long, means back to login.php. */
function require_login()
{
    start_session();

    if (empty($_SESSION["user_id"])) {
        header("Location: login.php?need=1");
        exit();
    }
    if (isset($_SESSION["last_active"]) && time() - $_SESSION["last_active"] > SESSION_IDLE_LIMIT) {
        $_SESSION = [];
        session_destroy();
        header("Location: login.php?timeout=1");
        exit();
    }
    $_SESSION["last_active"] = time();
}
