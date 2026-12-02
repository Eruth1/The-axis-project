<?php
require_once "functions.php";
require_login();   /* the session check: anyone not logged in is sent to login.php */

$statuses = ["New", "Current", "Final"];
$sorts = [
    "EOInumber"  => ["EOI number",     "EOInumber ASC"],
    "job_ref"    => ["Job reference",  "job_ref ASC, last_name ASC"],
    "last_name"  => ["Last name",      "last_name ASC, first_name ASC"],
    "first_name" => ["First name",     "first_name ASC, last_name ASC"],
    "dob"        => ["Date of birth",  "dob ASC"],
    "status"     => ["Status",         "status ASC, EOInumber ASC"],
];

/* Read the search filters from GET (or from the "return" string after a POST). */
function read_filters(array $src, array $sorts)
{
    $get = function ($key) use ($src) {
        return isset($src[$key]) && is_string($src[$key]) ? mb_substr(trim($src[$key]), 0, 40) : "";
    };
    $sort = $get("sort");
    return [
        "jobref"    => $get("jobref"),
        "firstname" => $get("firstname"),
        "lastname"  => $get("lastname"),
        "sort"      => isset($sorts[$sort]) ? $sort : "EOInumber",
    ];
}

/* ---------- Actions: delete by job ref, change status (POST, then redirect) ---------- */
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $back = [];
    parse_str(is_string($_POST["return"] ?? null) ? $_POST["return"] : "", $back);
    $back  = read_filters($back, $sorts);
    $flash = ["error", "Something went wrong. Nothing was changed."];

    if (!csrf_ok($_POST["csrf"] ?? "")) {
        $flash = ["error", "Your form expired. Please try again."];
    } else {
        $conn   = db_connect();
        $action = is_string($_POST["action"] ?? null) ? $_POST["action"] : "";

        if (!$conn) {
            $flash = ["error", "Could not connect to the database."];

        } elseif ($action === "delete_jobref") {
            $ref = is_string($_POST["jobref"] ?? null) ? trim($_POST["jobref"]) : "";
            if (!preg_match("/^[A-Za-z0-9]{5}$/", $ref)) {
                $flash = ["error", "Choose a job reference to delete."];
            } elseif (empty($_POST["confirm"])) {
                $flash = ["error", "Tick the box to confirm before deleting."];
            } else {
                $stmt = mysqli_prepare($conn, "DELETE FROM eoi WHERE job_ref = ?");
                mysqli_stmt_bind_param($stmt, "s", $ref);
                if (mysqli_stmt_execute($stmt)) {
                    $n = mysqli_stmt_affected_rows($stmt);
                    $flash = $n > 0
                        ? ["ok", "Deleted $n application" . ($n === 1 ? "" : "s") . " for $ref."]
                        : ["error", "No applications were found for $ref."];
                }
                mysqli_stmt_close($stmt);
            }

        } elseif ($action === "set_status") {
            $id     = filter_var($_POST["eoi_number"] ?? "", FILTER_VALIDATE_INT);
            $status = is_string($_POST["status"] ?? null) ? $_POST["status"] : "";
            if ($id === false || !in_array($status, $statuses, true)) {
                $flash = ["error", "Invalid EOI number or status."];
            } else {
                $stmt = mysqli_prepare($conn, "UPDATE eoi SET status = ? WHERE EOInumber = ?");
                mysqli_stmt_bind_param($stmt, "si", $status, $id);
                if (mysqli_stmt_execute($stmt)) {
                    $flash = ["ok", "EOI #$id is now marked $status."];
                }
                mysqli_stmt_close($stmt);
            }
        }
        if ($conn) {
            mysqli_close($conn);
        }
    }
    $_SESSION["flash"] = $flash;
    $query = http_build_query(array_filter($back, function ($v) { return $v !== ""; }));
    header("Location: manage.php" . ($query !== "" ? "?" . $query : ""));
    exit();
}

/* One-time message from the last action. */
$flash = $_SESSION["flash"] ?? null;
unset($_SESSION["flash"]);

/* ---------- Queries: list all, filter by job ref, filter by name, sorted ---------- */
$filters  = read_filters($_GET, $sorts);
$rows     = [];
$jobs     = [];
$total    = 0;
$db_error = false;

$conn = db_connect();
if (!$conn) {
    $db_error = true;
} else {
    $where  = [];
    $types  = "";
    $params = [];
    if ($filters["jobref"] !== "") {
        $where[] = "job_ref = ?";
        $types  .= "s";
        $params[] = $filters["jobref"];
    }
    if ($filters["firstname"] !== "") {
        $where[] = "first_name LIKE ?";
        $types  .= "s";
        $params[] = "%" . addcslashes($filters["firstname"], "%_\\") . "%";
    }
    if ($filters["lastname"] !== "") {
        $where[] = "last_name LIKE ?";
        $types  .= "s";
        $params[] = "%" . addcslashes($filters["lastname"], "%_\\") . "%";
    }
    /* ORDER BY comes from the fixed $sorts list above, never straight from the user. */
    $sql = "SELECT * FROM eoi"
         . ($where ? " WHERE " . implode(" AND ", $where) : "")
         . " ORDER BY " . $sorts[$filters["sort"]][1];

    $stmt = mysqli_prepare($conn, $sql);
    if ($stmt) {
        if ($params) {
            mysqli_stmt_bind_param($stmt, $types, ...$params);
        }
        if (mysqli_stmt_execute($stmt)) {
            $rows = mysqli_fetch_all(mysqli_stmt_get_result($stmt), MYSQLI_ASSOC);
        } else {
            $db_error = true;
        }
        mysqli_stmt_close($stmt);
    } else {
        $db_error = true;
    }

    $res = mysqli_query($conn, "SELECT job_ref, COUNT(*) AS n FROM eoi GROUP BY job_ref ORDER BY job_ref");
    if ($res) {
        $jobs = mysqli_fetch_all($res, MYSQLI_ASSOC);
    }
    $res = mysqli_query($conn, "SELECT COUNT(*) FROM eoi");
    if ($res) {
        $total = (int)mysqli_fetch_row($res)[0];
    }
    mysqli_close($conn);
}

$return = http_build_query($filters);

$page_title = "Manage applications | Reel House";
$page_desc  = "Review and manage expressions of interest.";
$cta_label  = "Book a free call";
$page_css   = <<<'CSS'
  .notice{padding:.75em 1em;border-radius:8px;background:#e2f4ea;color:#12372a;margin:0 0 1em}
  .notice.error{background:#fde8e8;color:#7a1212}
  .filter-form{display:flex;flex-wrap:wrap;gap:1em;align-items:flex-end;margin:1em 0}
  .filter-form p{margin:0}
  .filter-form label{display:block;font-weight:600;margin-bottom:.25em}
  .status-form{display:flex;gap:.4em;align-items:center;background:none;border:0;border-radius:0;box-shadow:none;padding:0}
  .status-form .btn{padding:.3em .8em;font-size:.85rem}
  .who-bar{display:flex;flex-wrap:wrap;gap:1em;align-items:center;justify-content:space-between}
  .danger{margin-top:1em;padding:1em;border:2px solid #c0392b;border-radius:8px}
  .manage-table td,.manage-table th{white-space:nowrap}
  .manage-table td.wrap-text{white-space:normal;min-width:12em}
CSS;
include "header.inc";
?>
<header>
  <div class="wrap">
    <?php include "nav.inc"; ?>
    <div class="about1">
      <h1>Manage applications.</h1>
      <div class="who-bar">
        <p>Signed in as <strong><?= e($_SESSION["username"] ?? "") ?></strong>.</p>
        <a class="btn" href="logout.php">Log out</a>
      </div>
    </div>
  </div>
</header>

<main>
  <section id="applications">
    <div class="wrap">
      <h2>Expressions of interest</h2>
<?php if ($flash) { ?>
      <p class="notice<?= $flash[0] === "error" ? " error" : "" ?>" role="status"><?= e($flash[1]) ?></p>
<?php } ?>
<?php if ($db_error) { ?>
      <p class="notice error" role="alert">The applications could not be loaded. Check that MySQL is running and the database is imported.</p>
<?php } else { ?>
      <p class="lead">Showing <?= count($rows) ?> of <?= $total ?> application<?= $total === 1 ? "" : "s" ?>. Leave every box empty to list them all.</p>

      <form class="filter-form" method="get" action="manage.php">
        <p>
          <label for="f-jobref">Job reference</label>
          <input type="text" id="f-jobref" name="jobref" value="<?= e($filters["jobref"]) ?>" maxlength="5" placeholder="e.g. VID24">
        </p>
        <p>
          <label for="f-first">First name</label>
          <input type="text" id="f-first" name="firstname" value="<?= e($filters["firstname"]) ?>" maxlength="20">
        </p>
        <p>
          <label for="f-last">Last name</label>
          <input type="text" id="f-last" name="lastname" value="<?= e($filters["lastname"]) ?>" maxlength="20">
        </p>
        <p>
          <label for="f-sort">Sort by</label>
          <select id="f-sort" name="sort">
<?php foreach ($sorts as $key => $info) { ?>
            <option value="<?= e($key) ?>"<?= $filters["sort"] === $key ? " selected" : "" ?>><?= e($info[0]) ?></option>
<?php } ?>
          </select>
        </p>
        <p>
          <input class="btn" type="submit" value="Search">
          <a class="text" href="manage.php">Clear</a>
        </p>
      </form>

<?php if (!$rows) { ?>
      <p>No applications match your search.</p>
<?php } else { ?>
      <div class="table-wrap">
        <table class="interests manage-table">
          <caption>Applications (<?= count($rows) ?>)</caption>
          <thead>
            <tr>
              <th scope="col">EOI</th>
              <th scope="col">Job</th>
              <th scope="col">Name</th>
              <th scope="col">Date of birth</th>
              <th scope="col">Gender</th>
              <th scope="col">Address</th>
              <th scope="col">Email</th>
              <th scope="col">Phone</th>
              <th scope="col">Skills</th>
              <th scope="col">Other skills</th>
              <th scope="col">Status</th>
            </tr>
          </thead>
          <tbody>
<?php foreach ($rows as $r) {
    $skills = [];
    if ($r["skill_html"]) { $skills[] = "HTML"; }
    if ($r["skill_css"])  { $skills[] = "CSS"; }
    if ($r["skill_js"])   { $skills[] = "JavaScript"; }
    if ($r["skill_sql"])  { $skills[] = "SQL"; }
    $id = (int)$r["EOInumber"];
?>
            <tr>
              <th scope="row"><?= $id ?></th>
              <td><?= e($r["job_ref"]) ?></td>
              <td><?= e($r["first_name"] . " " . $r["last_name"]) ?></td>
              <td><?= e(date("d/m/Y", strtotime($r["dob"]))) ?></td>
              <td><?= e(ucfirst($r["gender"])) ?></td>
              <td class="wrap-text"><?= e($r["street"] . ", " . $r["suburb"] . " " . $r["state"] . " " . $r["postcode"]) ?></td>
              <td><?= e($r["email"]) ?></td>
              <td><?= e($r["phone"]) ?></td>
              <td><?= e($skills ? implode(", ", $skills) : "None") ?></td>
              <td class="wrap-text"><?= e($r["other_skills"] !== null && $r["other_skills"] !== "" ? $r["other_skills"] : "None") ?></td>
              <td>
                <form class="status-form" method="post" action="manage.php">
                  <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
                  <input type="hidden" name="action" value="set_status">
                  <input type="hidden" name="eoi_number" value="<?= $id ?>">
                  <input type="hidden" name="return" value="<?= e($return) ?>">
                  <label class="sr" for="status-<?= $id ?>">Status for EOI <?= $id ?></label>
                  <select id="status-<?= $id ?>" name="status">
<?php foreach ($statuses as $s) { ?>
                    <option value="<?= e($s) ?>"<?= $r["status"] === $s ? " selected" : "" ?>><?= e($s) ?></option>
<?php } ?>
                  </select>
                  <button class="btn" type="submit">Save</button>
                </form>
              </td>
            </tr>
<?php } ?>
          </tbody>
        </table>
      </div>
<?php } ?>
    </div>
  </section>

  <section id="delete">
    <div class="wrap">
      <h2>Delete applications by job</h2>
      <p class="lead">This removes every application for one job reference and cannot be undone.</p>
<?php if (!$jobs) { ?>
      <p>There are no applications to delete.</p>
<?php } else { ?>
      <form class="danger" method="post" action="manage.php">
        <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
        <input type="hidden" name="action" value="delete_jobref">
        <input type="hidden" name="return" value="<?= e($return) ?>">
        <p>
          <label for="del-ref">Job reference</label>
          <select id="del-ref" name="jobref" required>
            <option value="">Please select</option>
<?php foreach ($jobs as $j) { ?>
            <option value="<?= e($j["job_ref"]) ?>"><?= e($j["job_ref"]) ?> (<?= (int)$j["n"] ?> application<?= (int)$j["n"] === 1 ? "" : "s" ?>)</option>
<?php } ?>
          </select>
        </p>
        <p>
          <input type="checkbox" id="del-confirm" name="confirm" value="1">
          <label for="del-confirm">Yes, delete all applications for this job</label>
        </p>
        <p><input class="btn" type="submit" value="Delete applications"></p>
      </form>
<?php } ?>
<?php } ?>
    </div>
  </section>
</main>

<?php include "footer.inc"; ?>
