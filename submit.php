<?php
// Redirect back if accessed directly without submitting the form
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: /index.html");
    exit();
}

// Sanitize inputs to prevent XSS
function clean($value) {
    return htmlspecialchars(trim($value ?? ''), ENT_QUOTES, 'UTF-8');
}

$fullName     = clean($_POST['fullName']);
$email        = clean($_POST['email']);
$phone        = clean($_POST['phone']);
$dob          = clean($_POST['dob']);
$gender       = clean($_POST['gender']);
$guardianName = clean($_POST['guardianName']);
$usn          = strtoupper(clean($_POST['usn']));
$program      = clean($_POST['program']);
$semester     = clean($_POST['semester']);
$cgpa         = clean($_POST['cgpa']);
$mode         = clean($_POST['mode'] ?? 'Not specified');
$portfolio    = clean($_POST['portfolio']);
$city         = clean($_POST['city']);
$state        = clean($_POST['state']);
$address      = nl2br(clean($_POST['address']));
$skills       = isset($_POST['skills']) && is_array($_POST['skills'])
                ? array_map('clean', $_POST['skills'])
                : [];

$formattedDob = $dob ? date("F j, Y", strtotime($dob)) : "Not provided";
$appId        = "APP-" . date("Y") . "-" . strtoupper(substr(md5(uniqid()), 0, 6));
$submittedAt  = date("F j, Y, g:i A");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Application Submitted - <?php echo $appId; ?></title>
    <link rel="stylesheet" href="/style.css">
</head>
<body>
    <div class="bg-orb orb-1"></div>
    <div class="bg-orb orb-2"></div>

    <div class="container">
        <div class="form-header success">
            <span class="header-badge">Registration Confirmed</span>
            <h1>Application Submitted Successfully</h1>
            <p>Reference ID: <strong><?php echo $appId; ?></strong></p>
        </div>

        <div class="summary-body">
            <h2 class="section-title">1. Personal Information</h2>
            <table class="data-table">
                <tr><th>Full Name</th><td><?php echo $fullName; ?></td></tr>
                <tr><th>Email Address</th><td><?php echo $email; ?></td></tr>
                <tr><th>Phone Number</th><td><?php echo $phone; ?></td></tr>
                <tr><th>Date of Birth</th><td><?php echo $formattedDob; ?></td></tr>
                <tr><th>Gender</th><td><?php echo $gender; ?></td></tr>
                <tr><th>Parent / Guardian</th><td><?php echo $guardianName; ?></td></tr>
            </table>

            <h2 class="section-title">2. Academic Details</h2>
            <table class="data-table">
                <tr><th>USN / Roll Number</th><td><strong><?php echo $usn; ?></strong></td></tr>
                <tr><th>Program / Track</th><td><?php echo $program; ?></td></tr>
                <tr><th>Semester</th><td><?php echo $semester; ?></td></tr>
                <tr><th>Previous CGPA / %</th><td><?php echo $cgpa; ?></td></tr>
            </table>

            <h2 class="section-title">3. Technical Profile</h2>
            <table class="data-table">
                <tr>
                    <th>Skills</th>
                    <td>
                        <?php
                        if (!empty($skills)) {
                            foreach ($skills as $skill) {
                                echo "<span class='badge'>{$skill}</span>";
                            }
                        } else {
                            echo "None selected";
                        }
                        ?>
                    </td>
                </tr>
                <tr><th>Preferred Mode</th><td><?php echo $mode; ?></td></tr>
                <tr>
                    <th>GitHub / LinkedIn</th>
                    <td>
                        <?php if (!empty($portfolio)): ?>
                            <a href="<?php echo $portfolio; ?>" target="_blank" rel="noopener noreferrer"><?php echo $portfolio; ?></a>
                        <?php else: ?>
                            Not provided
                        <?php endif; ?>
                    </td>
                </tr>
            </table>

            <h2 class="section-title">4. Address & Status</h2>
            <table class="data-table">
                <tr><th>City & State</th><td><?php echo $city . ", " . $state; ?></td></tr>
                <tr><th>Permanent Address</th><td><?php echo $address; ?></td></tr>
                <tr><th>Submitted On</th><td><?php echo $submittedAt; ?></td></tr>
                <tr><th>Status</th><td><span class="status-chip">Verified &amp; Received</span></td></tr>
            </table>

            <div class="form-actions">
                <button onclick="window.print()" class="btn btn-primary">Print Confirmation</button>
                <a href="/index.html" class="btn btn-secondary">Submit Another</a>
            </div>
        </div>
    </div>
</body>
</html>
