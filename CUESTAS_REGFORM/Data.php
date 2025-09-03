<?php
session_start();

// Initialize variables to avoid undefined variable notices
$fname = $mname = $lname = $suffix = $mobile = $section = $technology = $batch = $schoolid = "";

// Initialize students array in session if not set
if (!isset($_SESSION['students'])) {
    $_SESSION['students'] = [];
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $fname = htmlspecialchars($_POST['fname']);
    $mname = htmlspecialchars($_POST['mname']);
    $lname = htmlspecialchars($_POST['lname']);
    $suffix = htmlspecialchars($_POST['suffix']);
    $mobile = htmlspecialchars($_POST['mobile']);
    $section = htmlspecialchars($_POST['section']);
    $technology = htmlspecialchars($_POST['technology']);
    $batch = htmlspecialchars($_POST['batch']);
    $schoolid = htmlspecialchars($_POST['schoolid']);

    $student = [
        'fname' => $fname,
        'mname' => $mname,
        'lname' => $lname,
        'suffix' => $suffix,
        'mobile' => $mobile,
        'section' => $section,
        'technology' => $technology,
        'batch' => $batch,
        'schoolid' => $schoolid,
    ];

    // Store up to 10 students
    if (count($_SESSION['students']) < 10) {
        $_SESSION['students'][] = $student;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration Data</title>
    <link rel="stylesheet" href="/assets/css/styles.css">
</head>
<body>
    <!-- <div class="container">
        <div class="title">Registration Data</div>
        <div class="user-details-data">
            <label>First name</label>
            <span><?php echo $fname; ?></span><br>
            <label>Middle name</label>
            <span><?php echo $mname; ?></span><br>
            <label>Family name</label>
            <span><?php echo $lname; ?></span><br>
            <label>Suffix</label>
            <span><?php echo $suffix; ?></span><br>
            <label>Mobile</label>
            <span><?php echo $mobile; ?></span><br>
            <label>Section</label>
            <span><?php echo $section; ?></span><br>
            <label>Technology</label>
            <span><?php echo $technology; ?></span><br>
            <label>Batch</label>
            <span><?php echo $batch; ?></span><br>
            <label>School ID</label>
            <span><?php echo $schoolid; ?></span><br>
        </div>
    </div> -->

    <div class="student-data">
        <div class="title">All Students</div>
        <div class="user-details-data">
            <?php if (!empty($_SESSION['students'])): ?>
                <ul>
                <?php foreach ($_SESSION['students'] as $s): ?>
                    <li>
                        <?php echo $s['fname'] . ' ' . $s['mname'] . ' ' . $s['lname']; ?> (<?php echo $s['schoolid']; ?>)
                        <ul>
                            <li>Suffix: <?php echo $s['suffix']; ?></li>
                            <li>Mobile: <?php echo $s['mobile']; ?></li>
                            <li>Section: <?php echo $s['section']; ?></li>
                            <li>Technology: <?php echo $s['technology']; ?></li>
                            <li>Batch: <?php echo $s['batch']; ?></li>
                        </ul>
                    </li>
                <?php endforeach; ?>
                </ul>
            <?php else: ?>
                <p>No students registered yet.</p>
            <?php endif; ?>
        </div>
    </div>
    <script src="/assets/js/script.js"></script>
</body>
</html>