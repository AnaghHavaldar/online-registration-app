<?php
session_start();
if (empty($_SESSION["registration"])) {
    header("Location: index.php");
    exit;
}
$data = $_SESSION["registration"];
function h($val) {
    return htmlspecialchars((string)$val, ENT_QUOTES, "UTF-8");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ScholarDesk | Application Confirmed</title>
    <link rel="stylesheet" href="css/style.css">
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script defer src="js/script.js"></script>
</head>
<body>
    <div class="receipt-wrap">
        <div class="receipt-card">
            <div class="receipt-banner">
                <div>
                    <span class="status-pill">&#10003; Registration Confirmed</span>
                    <h1>Admission Application Slip</h1>
                    <p class="muted">Generated on <?= h($data["submitted_at"]) ?></p>
                </div>
                <div class="app-id">
                    <small>APPLICATION ID</small>
                    <strong><?= h($data["app_id"]) ?></strong>
                </div>
            </div>

            <h3 class="sec-title">01 / Applicant Details</h3>
            <div class="summary">
                <div><span>Full Name</span><strong><?= h($data["full_name"]) ?></strong></div>
                <div><span>Date of Birth</span><strong><?= h($data["dob"]) ?></strong></div>
                <div><span>Email Address</span><strong><?= h($data["email"]) ?></strong></div>
                <div><span>Mobile Number</span><strong><?= h($data["mobile"]) ?></strong></div>
                <div><span>Gender</span><strong><?= h($data["gender"]) ?></strong></div>
            </div>

            <h3 class="sec-title">02 / Academic &amp; Contact Summary</h3>
            <div class="summary">
                <div><span>Applied Course</span><strong><?= h($data["course"]) ?></strong></div>
                <div><span>Qualification</span><strong><?= h($data["qualification"]) ?></strong></div>
                <div class="full"><span>Institution</span><strong><?= h($data["institution"]) ?></strong></div>
                <div class="full"><span>Address</span><strong><?= nl2br(h($data["address"])) ?></strong></div>
                <div class="full">
                    <span>Supporting Document</span>
                    <strong>
                        <?php if (!empty($data["doc_file"])): ?>
                            <?= h($data["doc_name"]) ?> &mdash;
                            <a class="doc-link" href="uploads/<?= rawurlencode($data["doc_file"]) ?>" target="_blank" rel="noopener">Open File</a>
                        <?php else: ?>
                            Not provided
                        <?php endif; ?>
                    </strong>
                </div>
            </div>

            <div class="actions no-print">
                <a href="index.php" class="btn ghost">&larr; New Registration</a>
                <button type="button" onclick="window.print()" class="btn primary">Print Confirmation</button>
            </div>
        </div>
    </div>
</body>
</html>
