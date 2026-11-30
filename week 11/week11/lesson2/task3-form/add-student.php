<?php
session_start();

function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, "UTF-8");
}
function field(string $key): string
{
    $value = $_POST[$key] ?? "";
    return is_string($value) ? trim($value) : "";
}

$allowedSections = ["3-A", "3-B"];
$errors = [];
$old = ["name" => "", "score" => "", "section" => ""];

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // === THE GUARD (4 lines). Set $demoBefore to true to see the misleading "before" behaviour. ===
    $demoBefore = false;   // true = guard off, to see the misleading "before" behaviour
    if (!$demoBefore && empty($_POST) && empty($_FILES) && (int) ($_SERVER["CONTENT_LENGTH"] ?? 0) > 0) {
        $errors["form"] = "Your submission was too large (" . round((int) $_SERVER["CONTENT_LENGTH"] / 1048576, 1)
            . " MB). The server limit is " . ini_get("post_max_size") . ". Please send less data.";
    }
    // ===========================================================================================

    if (!isset($errors["form"])) {
        $old["name"]    = field("name");
        $old["score"]   = field("score");
        $old["section"] = field("section");

        if ($old["name"] === "") { $errors["name"] = "Name is required."; }
        elseif (mb_strlen($old["name"]) > 60) { $errors["name"] = "Name must be 60 characters or fewer."; }

        if ($old["score"] === "") { $errors["score"] = "Score is required."; }
        elseif (filter_var($old["score"], FILTER_VALIDATE_INT) === false) { $errors["score"] = "Score must be a whole number."; }
        elseif ((int) $old["score"] < 0 || (int) $old["score"] > 100) { $errors["score"] = "Score must be between 0 and 100."; }

        if (!in_array($old["section"], $allowedSections, true)) { $errors["section"] = "Please choose section 3-A or 3-B."; }

        if (count($errors) === 0) {
            $_SESSION["students"][] = ["name" => $old["name"], "score" => (int) $old["score"], "section" => $old["section"]];
            header("Location: add-student.php?saved=1");
            exit;
        }
    }
}

$pageTitle = "Add Student";
require __DIR__ . '/header.php';
?>
<h1>Add Student</h1>
<?php if (isset($_GET["saved"])): ?><p class="saved">Saved.</p><?php endif; ?>
<?php if (isset($errors["form"])): ?><p class="error" role="alert"><?= e($errors["form"]) ?></p><?php endif; ?>

<form method="post" action="add-student.php">
    <div class="field">
        <label for="name">Name</label>
        <input type="text" id="name" name="name" value="<?= e($old["name"]) ?>">
        <span class="error"><?= e($errors["name"] ?? "") ?></span>
    </div>
    <div class="field">
        <label for="score">Score (0-100)</label>
        <input type="number" id="score" name="score" min="0" max="100" value="<?= e($old["score"]) ?>">
        <span class="error"><?= e($errors["score"] ?? "") ?></span>
    </div>
    <div class="field">
        <label for="section">Section</label>
        <select id="section" name="section">
            <option value="">-- choose --</option>
            <?php foreach ($allowedSections as $s): ?>
                <option value="<?= e($s) ?>" <?= $old["section"] === $s ? "selected" : "" ?>><?= e($s) ?></option>
            <?php endforeach; ?>
        </select>
        <span class="error"><?= e($errors["section"] ?? "") ?></span>
    </div>
    <button type="submit">Save</button>
</form>
<?php require __DIR__ . '/footer.php'; ?>
