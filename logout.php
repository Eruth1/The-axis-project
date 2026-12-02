<?php
require_once "functions.php";
start_session();

/* Empty the session, delete its cookie, then destroy it on the server. */
$_SESSION = [];
if (ini_get("session.use_cookies")) {
    $p = session_get_cookie_params();
    setcookie(session_name(), "", time() - 3600, $p["path"], $p["domain"], $p["secure"], $p["httponly"]);
}
session_destroy();

header("Location: login.php?loggedout=1");
exit();
