<?php
session_start();
$errors = [];
$courses = [
    "B.E. Computer Science & Engineering",
    "B.E. Information Science & Engineering",
    "B.E. Electronics & Communication",
    "B.E. Mechanical Engineering",
    "B.E. Civil Engineering"
];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = trim($_POST["full_name"] ?? "");
    $dob = trim($_POST["dob"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $mobile = trim($_POST["mobile"] ?? "");
    $gender = trim($_POST["gender"] ?? "");
    $course = trim($_POST["course"] ?? "");
    $qualification = trim($_POST["qualification"] ?? "");
    $institution = trim($_POST["institution"] ?? "");
    $address = trim($_POST["address"] ?? "");

    if ($name === "") $errors[] = "Enter your full name.";
    if ($dob === "") $errors[] = "Select your date of birth.";
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "Enter a valid email address.";
    if (!preg_match('/^[0-9]{10}$/', $mobile)) $errors[] = "Enter a valid 10-digit mobile number.";
    if (!in_array($gender, ["Male", "Female", "Other"], true)) $errors[] = "Select your gender.";
    if ($course === "") $errors[] = "Select a course.";
    if ($qualification === "") $errors[] = "Enter your highest qualification.";
    if ($institution === "") $errors[] = "Enter your school or college name.";
    if ($address === "") $errors[] = "Enter your residential address.";
    if (empty($_POST["declaration"])) $errors[] = "Please accept the declaration.";

    $docName = "";
    $docFile = "";
    $upload = $_FILES["document"] ?? null;
    if ($upload && $upload["error"] !== UPLOAD_ERR_NO_FILE) {
        $allowed = ["application/pdf" => "pdf", "image/jpeg" => "jpg", "image/png" => "png"];
        if ($upload["error"] !== UPLOAD_ERR_OK) {
            $errors[] = "File upload failed. Please try again.";
        } elseif ($upload["size"] > 2 * 1024 * 1024) {
            $errors[] = "Document must be 2 MB or smaller.";
        } elseif (!is_uploaded_file($upload["tmp_name"])) {
            $errors[] = "Invalid file upload.";
        } else {
            $mime = (new finfo(FILEINFO_MIME_TYPE))->file($upload["tmp_name"]);
            if (!isset($allowed[$mime])) {
                $errors[] = "Only PDF, JPG, or PNG files are allowed.";
            } elseif (empty($errors)) {
                $dir = __DIR__ . "/uploads";
                if (!is_dir($dir)) mkdir($dir, 0755, true);
                $docFile = bin2hex(random_bytes(8)) . "." . $allowed[$mime];
                if (move_uploaded_file($upload["tmp_name"], "$dir/$docFile")) {
                    $docName = basename($upload["name"]);
                } else {
                    $errors[] = "Could not save uploaded document.";
                }
            }
        }
    }

    if (empty($errors)) {
        $_SESSION["registration"] = [
            "app_id" => "REG-" . date("Y") . "-" . rand(1000, 9999),
            "submitted_at" => date("d M Y, h:i A"),
            "full_name" => $name,
            "dob" => $dob,
            "email" => $email,
            "mobile" => $mobile,
            "gender" => $gender,
            "course" => $course,
            "qualification" => $qualification,
            "institution" => $institution,
            "address" => $address,
            "doc_name" => $docName,
            "doc_file" => $docFile
        ];
        header("Location: confirmation.php");
        exit;
    }
}

function old($key) {
    return htmlspecialchars($_POST[$key] ?? "", ENT_QUOTES, "UTF-8");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ScholarDesk | Student Application Form</title>
    <link rel="stylesheet" href="css/style.css">
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script defer src="js/script.js"></script>
</head>
<body>
    <div class="shell">
        <aside class="sidebar">
            <span class="badge">ADMISSIONS 2026</span>
            <h1>ScholarDesk</h1>
            <p class="lead">Student Admission &amp; Course Registration Dossier.</p>
            <div class="preview-box">
                <small>LIVE APPLICANT CARD</small>
                <strong id="preview-name">Applicant Name</strong>
                <span id="preview-course">Select your preferred program</span>
            </div>
            <ul class="steps">
                <li><strong>01</strong> Personal Identity</li>
                <li><strong>02</strong> Academic Background</li>
                <li><strong>03</strong> Document &amp; Receipt</li>
            </ul>
            <p class="side-note">ScholarDesk Portal &middot; <span id="year">2026</span></p>
        </aside>

        <main class="sheet">
            <div class="sheet-head">
                <p class="eyebrow">ONLINE APPLICATION</p>
                <h2>Student Registration Form</h2>
                <p class="muted">Complete all compulsory fields marked with * to generate your formatted dossier.</p>
            </div>

            <?php if (!empty($errors)): ?>
                <div class="alert">
                    <?php foreach ($errors as $error): ?>
                        <p><?= htmlspecialchars($error, ENT_QUOTES, "UTF-8") ?></p>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="index.php" enctype="multipart/form-data" id="regForm">
                <h3 class="sec-title">01 / Personal Identity</h3>
                <div class="grid">
                    <div class="field full">
                        <label for="full_name">Full Name *</label>
                        <input type="text" id="full_name" name="full_name" value="<?= old('full_name') ?>" placeholder="Enter your full name" required>
                    </div>
                    <div class="field">
                        <label for="dob">Date of Birth *</label>
                        <input type="date" id="dob" name="dob" value="<?= old('dob') ?>" required>
                    </div>
                    <div class="field">
                        <label for="gender">Gender *</label>
                        <select id="gender" name="gender" required>
                            <option value="">Select Gender</option>
                            <?php foreach (["Male", "Female", "Other"] as $g): ?>
                                <option value="<?= $g ?>" <?= (($_POST["gender"] ?? "") === $g) ? "selected" : "" ?>><?= $g ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="field">
                        <label for="email">Email Address *</label>
                        <input type="email" id="email" name="email" value="<?= old('email') ?>" placeholder="name@example.com" required>
                    </div>
                    <div class="field">
                        <label for="mobile">Mobile Number *</label>
                        <input type="tel" id="mobile" name="mobile" maxlength="10" value="<?= old('mobile') ?>" placeholder="10-digit number" required>
                    </div>
                </div>

                <h3 class="sec-title">02 / Academic Background</h3>
                <div class="grid">
                    <div class="field">
                        <label for="course">Course Applying For *</label>
                        <select id="course" name="course" required>
                            <option value="">Select Course</option>
                            <?php foreach ($courses as $c): ?>
                                <option value="<?= htmlspecialchars($c, ENT_QUOTES, 'UTF-8') ?>" <?= (($_POST["course"] ?? "") === $c) ? "selected" : "" ?>>
                                    <?= htmlspecialchars($c, ENT_QUOTES, "UTF-8") ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="field">
                        <label for="qualification">Highest Qualification *</label>
                        <input type="text" id="qualification" name="qualification" value="<?= old('qualification') ?>" placeholder="e.g. PUC / 12th Standard" required>
                    </div>
                    <div class="field full">
                        <label for="institution">School / College Name *</label>
                        <input type="text" id="institution" name="institution" value="<?= old('institution') ?>" placeholder="Enter current or last institution" required>
                    </div>
                    <div class="field full">
                        <label for="address">Residential Address *</label>
                        <textarea id="address" name="address" rows="2" placeholder="Complete postal address" required><?= old('address') ?></textarea>
                    </div>
                    <div class="field full">
                        <label for="document">Supporting Document (Optional &mdash; PDF, JPG, PNG max 2 MB)</label>
                        <input type="file" id="document" name="document" accept=".pdf,.jpg,.jpeg,.png">
                        <small id="file-status" class="help">No file selected.</small>
                    </div>
                </div>

                <label class="check">
                    <input type="checkbox" name="declaration" value="yes" required>
                    <span>I hereby declare that all submitted details are true and accurate.</span>
                </label>

                <div class="actions">
                    <button type="reset" class="btn ghost">Clear Form</button>
                    <button type="submit" class="btn primary">Submit Application &rarr;</button>
                </div>
            </form>
        </main>
    </div>
</body>
</html>
