<?php
// ===== submit.php : receives the form data and displays it =====

// If someone opens this page directly, send them back to the form
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: index.html");
    exit;
}

// Clean input to prevent HTML/script injection
function clean($data) {
    return htmlspecialchars(trim($data ?? ""), ENT_QUOTES, "UTF-8");
}

$fname    = clean($_POST["fname"] ?? "");
$lname    = clean($_POST["lname"] ?? "");
$email    = clean($_POST["email"] ?? "");
$phone    = clean($_POST["phone"] ?? "");
$dob      = clean($_POST["dob"] ?? "");
$gender   = clean($_POST["gender"] ?? "");
$course   = clean($_POST["course"] ?? "");
$semester = clean($_POST["semester"] ?? "");
$address  = clean($_POST["address"] ?? "");
$skills   = isset($_POST["skills"]) && is_array($_POST["skills"])
            ? array_map("clean", $_POST["skills"]) : [];

// ----- Server-side validation (in case JavaScript is turned off) -----
$errors = [];
if ($fname === "" || $lname === "")                    $errors[] = "First and last name are required.";
if (!filter_var(htmlspecialchars_decode($email), FILTER_VALIDATE_EMAIL)) $errors[] = "Email address is not valid.";
if (!preg_match("/^[6-9][0-9]{9}$/", $phone))           $errors[] = "Phone number must be 10 digits.";
if ($dob === "")                                       $errors[] = "Date of birth is required.";
if ($gender === "")                                    $errors[] = "Gender is required.";
if ($course === "" || $semester === "")                $errors[] = "Course and semester are required.";
if (strlen($address) < 10)                             $errors[] = "Address is too short.";

// Calculate age from DOB
$age = "";
if ($dob !== "") {
    $age = date_diff(date_create($dob), date_create("today"))->y;
    $dobFormatted = date("d-m-Y", strtotime($dob));
}
$submittedAt = date("d M Y, h:i A");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Registration Details</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <div class="result-box">

  <?php if (!empty($errors)): ?>
    <h1>Submission Failed</h1>
    <div class="error-box">
      <ul>
        <?php foreach ($errors as $e) echo "<li>$e</li>"; ?>
      </ul>
    </div>
    <p class="center"><a href="index.html" class="btn">Go Back</a></p>

  <?php else: ?>
    <h1>Registration Successful</h1>
    <p class="sub">Submitted on <?= $submittedAt ?></p>
    <div class="success">✅ Thank you, <?= $fname ?>! Your details have been recorded.</div>

    <table>
      <tr><th colspan="2">Personal Details</th></tr>
      <tr><td>Full Name</td><td><?= "$fname $lname" ?></td></tr>
      <tr><td>Email</td><td><?= $email ?></td></tr>
      <tr><td>Phone</td><td><?= $phone ?></td></tr>
      <tr><td>Date of Birth</td><td><?= $dobFormatted ?> (Age: <?= $age ?>)</td></tr>
      <tr><td>Gender</td><td><?= $gender ?></td></tr>
      <tr><td>Address</td><td><?= nl2br($address) ?></td></tr>

      <tr><th colspan="2">Academic Details</th></tr>
      <tr><td>Course</td><td><?= $course ?></td></tr>
      <tr><td>Semester</td><td><?= $semester ?></td></tr>
      <tr><td>Skills</td><td>
        <?php
          if (empty($skills)) echo "None selected";
          else foreach ($skills as $s) echo "<span class='tag'>$s</span>";
        ?>
      </td></tr>
    </table>

    <p class="center">
      <a href="index.html" class="btn">Register Another</a>
      <a href="#" class="btn btn-reset" onclick="window.print(); return false;">Print</a>
    </p>
  <?php endif; ?>

  </div>
</body>
</html>
