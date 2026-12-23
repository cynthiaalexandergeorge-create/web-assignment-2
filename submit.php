<?php
date_default_timezone_set("Asia/Kolkata");
// Only accept POST requests coming from the form
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: index.php");
    exit();
}

// Read a field safely (missing fields become empty strings)
function field($key) {
    return isset($_POST[$key]) ? trim($_POST[$key]) : "";
}

$fullname = field("fullname");
$email    = field("email");
$phone    = field("phone");
$dob      = field("dob");
$gender   = field("gender");
$college  = field("college");
$workshop = field("workshop");
$comments = field("comments");
$slots    = (isset($_POST["slot"]) && is_array($_POST["slot"])) ? $_POST["slot"] : [];

// Server-side validation (JavaScript can be switched off, so PHP checks again)
$errors = [];
if ($fullname === "")                                  $errors[] = "Full name is required.";
if (!filter_var($email, FILTER_VALIDATE_EMAIL))        $errors[] = "A valid email is required.";
if (!preg_match('/^[0-9]{10}$/', $phone))              $errors[] = "Phone number must be 10 digits.";
if ($dob === "" || strtotime($dob) === false)          $errors[] = "Date of birth is required.";
if (!in_array($gender, ["Male", "Female", "Other"]))   $errors[] = "Please select a gender.";
if ($college === "")                                   $errors[] = "College / organisation is required.";
$workshops = ["Web Development", "Cloud Computing", "Cyber Security", "Machine Learning"];
if (!in_array($workshop, $workshops))                  $errors[] = "Please select a workshop.";
$slots = array_intersect($slots, ["Morning", "Afternoon", "Evening"]);
if (count($slots) === 0)                               $errors[] = "Select at least one slot.";

// Escape output to prevent HTML/script injection
function e($text) {
    return htmlspecialchars($text, ENT_QUOTES, "UTF-8");
}

$regId = "WS-" . date("Ymd") . "-" . strtoupper(substr(md5(uniqid()), 0, 5));
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $errors ? "Registration Failed" : "Registration Confirmed"; ?></title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="card">
<?php if ($errors): ?>
    <h1 class="fail">Please fix the following</h1>
    <ul class="error-list">
        <?php foreach ($errors as $err): ?>
            <li><?php echo e($err); ?></li>
        <?php endforeach; ?>
    </ul>
    <div class="buttons">
        <button onclick="history.back()">Go Back</button>
    </div>
<?php else: ?>
    <div class="tick">&#10004;</div>
    <h1 class="success">Registration Successful!</h1>
    <p class="subtitle">Thank you, <?php echo e($fullname); ?>. Your seat is reserved.</p>

    <table class="details">
        <tr><th>Registration ID</th><td><strong><?php echo $regId; ?></strong></td></tr>
        <tr><th>Full Name</th><td><?php echo e($fullname); ?></td></tr>
        <tr><th>Email</th><td><?php echo e($email); ?></td></tr>
        <tr><th>Phone</th><td><?php echo e($phone); ?></td></tr>
        <tr><th>Date of Birth</th><td><?php echo e(date("d M Y", strtotime($dob))); ?></td></tr>
        <tr><th>Gender</th><td><?php echo e($gender); ?></td></tr>
        <tr><th>College / Org</th><td><?php echo e($college); ?></td></tr>
        <tr><th>Workshop</th><td><span class="badge"><?php echo e($workshop); ?></span></td></tr>
        <tr><th>Slot(s)</th><td><?php echo e(implode(", ", $slots)); ?></td></tr>
        <tr><th>Comments</th><td><?php echo $comments === "" ? "<em>None</em>" : nl2br(e($comments)); ?></td></tr>
        <tr><th>Submitted On</th><td><?php echo date("d M Y, h:i A"); ?></td></tr>
    </table>

    <div class="buttons">
        <button onclick="window.print()">Print</button>
        <button class="secondary" onclick="window.location.href='index.php'">New Registration</button>
    </div>
<?php endif; ?>
</div>

</body>
</html>
