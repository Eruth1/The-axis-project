<?php
require_once "functions.php";
start_session();

/* Already signed in? Go straight to the manager page. */
if (!empty($_SESSION["user_id"])) {
    header("Location: manage.php");
    exit();
}

const MAX_ATTEMPTS = 3;   /* wrong passwords before the account is locked */
const LOCK_MINUTES = 5;   /* how long the lock lasts */

$notice   = "";
$error    = "";
$username = "";

if (isset($_GET["need"]))         { $notice = "Please log in to open the manager page."; }
if (isset($_GET["timeout"]))      { $notice = "You were logged out after 30 minutes of inactivity. Please log in again."; }
if (isset($_GET["loggedout"]))    { $notice = "You have been logged out."; }

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = isset($_POST["username"]) && is_string($_POST["username"]) ? trim($_POST["username"]) : "";
    $password = isset($_POST["password"]) && is_string($_POST["password"]) ? $_POST["password"] : "";

    if (!csrf_ok($_POST["csrf"] ?? "")) {
        $error = "Your form expired. Please try again.";
    } elseif ($username === "" || $password === "") {
        $error = "Please enter your username and password.";
    } else {
        $conn = db_connect();
        if (!$conn) {
            $error = "The login service is not available right now. Please try again later.";
        } else {
            /* is_locked is worked out by MySQL so PHP and MySQL clocks never disagree. */
            $stmt = mysqli_prepare($conn,
                "SELECT user_id, username, password_hash,
                        (locked_until IS NOT NULL AND locked_until > NOW()) AS is_locked
                 FROM users WHERE username = ?");
            mysqli_stmt_bind_param($stmt, "s", $username);
            mysqli_stmt_execute($stmt);
            $user = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
            mysqli_stmt_close($stmt);

            if ($user && $user["is_locked"]) {
                $error = "Too many wrong passwords. This account is locked for " . LOCK_MINUTES . " minutes.";
            } else {
                /* Unknown usernames still run password_verify so timing does not give names away. */
                $hash = $user ? $user["password_hash"] : '$2y$12$abcdefghijklmnopqrstuuK1Gd0bM6Yg3pZ0wQ7xv3m8Jq9nq1H2e';
                $ok   = password_verify($password, $hash);

                if ($user && $ok) {
                    $up = mysqli_prepare($conn, "UPDATE users SET failed_attempts = 0, locked_until = NULL WHERE user_id = ?");
                    mysqli_stmt_bind_param($up, "i", $user["user_id"]);
                    mysqli_stmt_execute($up);
                    mysqli_stmt_close($up);
                    mysqli_close($conn);

                    session_regenerate_id(true);   /* new session id stops session fixation */
                    unset($_SESSION["csrf"]);
                    $_SESSION["user_id"]     = (int)$user["user_id"];
                    $_SESSION["username"]    = $user["username"];
                    $_SESSION["last_active"] = time();
                    header("Location: manage.php");
                    exit();
                }

                if ($user) {
                    /* locked_until is set before failed_attempts, so both use the old counter. */
                    $fail = mysqli_prepare($conn,
                        "UPDATE users SET
                            locked_until    = IF(failed_attempts + 1 >= ?, DATE_ADD(NOW(), INTERVAL ? MINUTE), locked_until),
                            failed_attempts = IF(failed_attempts + 1 >= ?, 0, failed_attempts + 1)
                         WHERE user_id = ?");
                    $max = MAX_ATTEMPTS;
                    $min = LOCK_MINUTES;
                    mysqli_stmt_bind_param($fail, "iiii", $max, $min, $max, $user["user_id"]);
                    mysqli_stmt_execute($fail);
                    mysqli_stmt_close($fail);
                }
                /* Same message whether the username or the password was wrong. */
                $error = "Incorrect username or password.";
            }
            mysqli_close($conn);
        }
    }
}

$page_title = "Manager login | Reel House";
$page_desc  = "Staff login for managing Reel House applications.";
$cta_label  = "Book a free call";
$page_css   = <<<'CSS'
  .notice{padding:.75em 1em;border-radius:8px;background:#fff;color:#12372a;margin-bottom:1em}
  .notice.error{background:#fde8e8;color:#7a1212}
CSS;
include "header.inc";
?>
<header>
  <div class="wrap">
    <?php include "nav.inc"; ?>
    <div class="about1">
      <h1>Manager login.</h1>
      <p>This area is for Reel House staff who review job applications.</p>
    </div>
  </div>
</header>

<main>
  <section class="contact" id="contact">
    <div class="wrap grid">
      <div>
        <h2>Log in</h2>
        <p class="lead" style="color:#e6f2ec">Enter the username and password you were given.</p>
      </div>
      <form action="login.php" method="post">
<?php if ($notice !== "") { ?>
        <p class="notice" role="status"><?= e($notice) ?></p>
<?php } ?>
<?php if ($error !== "") { ?>
        <p class="notice error" role="alert"><?= e($error) ?></p>
<?php } ?>
        <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
        <p>
          <label for="username">Username</label>
          <input type="text" id="username" name="username" value="<?= e($username) ?>" maxlength="30" autocomplete="username" required>
        </p>
        <p>
          <label for="password">Password</label>
          <input type="password" id="password" name="password" autocomplete="current-password" required>
        </p>
        <p class="actions">
          <input class="btn" type="submit" value="Log in">
        </p>
      </form>
    </div>
  </section>
</main>

<?php include "footer.inc"; ?>
