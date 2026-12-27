<?php
declare(strict_types=1);

// Set consistent IST timezone for official timestamps
date_default_timezone_set('Asia/Kolkata');

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/**
 * Safe HTML escaping helper to prevent XSS
 */
function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/**
 * Multibyte-safe string length helper (compatible even without mbstring)
 */
function str_len(string $value): int
{
    return function_exists('mb_strlen') ? mb_strlen($value, 'UTF-8') : strlen($value);
}

/**
 * Trim string input safely
 */
function post_str(string $key): string
{
    if (!isset($_POST[$key]) || !is_string($_POST[$key])) {
        return '';
    }
    return trim($_POST[$key]);
}

/**
 * Generate a unique application reference number (e.g., PESITM-2026-8F4K2P)
 */
function generateReferenceNumber(): string
{
    $alphabet = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';
    $suffix = '';
    $len = strlen($alphabet);
    for ($i = 0; $i < 6; $i++) {
        try {
            $idx = random_int(0, $len - 1);
        } catch (Exception $ex) {
            $idx = mt_rand(0, $len - 1);
        }
        $suffix .= $alphabet[$idx];
    }
    return 'PESITM-' . date('Y') . '-' . $suffix;
}

/**
 * Classify CGPA for display badge
 */
function classifyCgpa(float $cgpa): array
{
    if ($cgpa >= 7.5) {
        return ['label' => 'Distinction', 'class' => 'distinction'];
    }
    if ($cgpa >= 6.0) {
        return ['label' => 'First Class', 'class' => 'first-class'];
    }
    return ['label' => 'Pass Class', 'class' => 'standard'];
}

// Allowed whitelists matching index.php
$allowedGenders = ['Male', 'Female', 'Non-Binary', 'Prefer not to say'];

$allowedDepartments = [
    'Computer Science and Engineering (CSE)',
    'Information Science and Engineering (ISE)',
    'Artificial Intelligence and Machine Learning (AI & ML)',
    'Computer Engineering (CE)',
    'Computer Science and Engineering (Data Science)',
    'Computer Science and Design (CS&D)',
    'Electronics and Communication Engineering (ECE)',
    'Electrical and Electronics Engineering (EEE)',
    'Mechanical Engineering (ME)',
    'Civil Engineering',
    'Master of Computer Applications (MCA)',
    'Master of Business Administration (MBA)'
];

$allowedSemesters = [
    '1st Semester',
    '2nd Semester',
    '3rd Semester',
    '4th Semester',
    '5th Semester',
    '6th Semester',
    '7th Semester',
    '8th Semester',
    'Graduated / Alumni'
];

$allowedCourses = [
    'Full-Stack Web Engineering & Cloud Systems',
    'Artificial Intelligence & Applied Machine Learning',
    'Data Engineering & Business Analytics',
    'Cybersecurity & Network Defense',
    'Embedded Systems & IoT Architecture',
    'Enterprise Java & Distributed Microservices',
    'UI/UX Product Design & Frontend Engineering',
    'Honors Research & Postgraduate Track'
];

$allowedCareers = [
    'Software Engineering',
    'Data Science & AI',
    'Cloud & DevOps',
    'Cybersecurity',
    'Product & UI/UX',
    'Embedded / Core Engineering',
    'Research & Higher Studies',
    'Technology Consulting'
];

$errors = [];
$data = [];
$photoDataUri = '';
$photoFileName = '';
$isPostRequest = ($_SERVER['REQUEST_METHOD'] === 'POST');
$referenceNumber = '';
$submittedAt = date('d M Y, h:i A') . ' IST';

if (!$isPostRequest) {
    $errors[] = 'No application submission data was detected. Please complete the registration form first.';
} else {
    // 1. CSRF verification (friendly message if session expired)
    $postedToken = post_str('csrf_token');
    if (empty($_SESSION['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $postedToken)) {
        $errors[] = 'Your session expired or the request could not be verified. Please return to the registration form and try again.';
    }

    // 2. Step 1 — Personal Information
    $fullName = post_str('full_name');
    if ($fullName === '' || str_len($fullName) < 3 || str_len($fullName) > 80) {
        $errors[] = 'Full Name is required and must be between 3 and 80 characters.';
    } elseif (!preg_match("/^[A-Za-z][A-Za-z\s.'\-]{1,78}[A-Za-z.]$/", $fullName)) {
        $errors[] = 'Full Name may only contain letters, spaces, dots, hyphens, and apostrophes.';
    }

    $dobRaw = post_str('dob');
    $dobFormatted = '';
    if ($dobRaw === '') {
        $errors[] = 'Date of Birth is required.';
    } else {
        $dobObj = DateTime::createFromFormat('Y-m-d', $dobRaw);
        $dobCheck = $dobObj && $dobObj->format('Y-m-d') === $dobRaw;
        if (!$dobCheck) {
            $errors[] = 'Date of Birth must be a valid calendar date.';
        } else {
            $today = new DateTime('today');
            if ($dobObj > $today) {
                $errors[] = 'Date of Birth cannot be in the future.';
            } else {
                $age = $dobObj->diff($today)->y;
                if ($age < 15 || $age > 70) {
                    $errors[] = 'Applicant age must be between 15 and 70 years.';
                } else {
                    $dobFormatted = $dobObj->format('d M Y');
                }
            }
        }
    }

    $gender = post_str('gender');
    if (!in_array($gender, $allowedGenders, true)) {
        $errors[] = 'Please select a valid gender option.';
    }

    $email = post_str('email');
    if ($email === '' || strlen($email) > 120 || filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
        $errors[] = 'Please enter a valid email address.';
    }

    $mobileRaw = post_str('mobile');
    $mobileClean = preg_replace('/[\s\-()]+/', '', $mobileRaw) ?? '';
    if (strpos($mobileClean, '+91') === 0) {
        $mobileClean = substr($mobileClean, 3);
    } elseif (strlen($mobileClean) === 12 && strpos($mobileClean, '91') === 0) {
        $mobileClean = substr($mobileClean, 2);
    }
    if (!preg_match('/^[6-9]\d{9}$/', $mobileClean)) {
        $errors[] = 'Please provide a valid 10-digit Indian mobile number starting with 6, 7, 8, or 9.';
    }

    $address = post_str('address');
    if ($address === '' || str_len($address) < 10 || str_len($address) > 350) {
        $errors[] = 'Residential Address is required and must be between 10 and 350 characters.';
    }

    // Profile Photo validation (no disk write — rendered cleanly via verified base64 data URI)
    if (!isset($_FILES['profile_photo']) || !is_array($_FILES['profile_photo'])) {
        $errors[] = 'Profile Photo is required.';
    } else {
        $file = $_FILES['profile_photo'];
        $uploadErr = (int) ($file['error'] ?? UPLOAD_ERR_NO_FILE);

        if ($uploadErr !== UPLOAD_ERR_OK) {
            if ($uploadErr === UPLOAD_ERR_INI_SIZE || $uploadErr === UPLOAD_ERR_FORM_SIZE) {
                $errors[] = 'Profile Photo exceeds the maximum allowed upload size of 2 MB.';
            } elseif ($uploadErr === UPLOAD_ERR_NO_FILE) {
                $errors[] = 'Profile Photo is required. Please upload a JPG, PNG, or WEBP image.';
            } else {
                $errors[] = 'Profile Photo upload failed. Please try selecting the image again.';
            }
        } else {
            $tmpPath = (string) $file['tmp_name'];
            $fileSize = (int) $file['size'];
            $originalName = basename((string) $file['name']);
            $ext = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));
            $allowedExtensions = ['jpg', 'jpeg', 'png', 'webp'];
            $allowedMimes = ['image/jpeg', 'image/png', 'image/webp'];

            if ($fileSize <= 0 || $fileSize > 2 * 1024 * 1024) {
                $errors[] = 'Profile Photo must be smaller than 2 MB.';
            } elseif (!in_array($ext, $allowedExtensions, true)) {
                $errors[] = 'Profile Photo must be a JPG, JPEG, PNG, or WEBP file.';
            } elseif (!is_uploaded_file($tmpPath)) {
                $errors[] = 'Uploaded profile photo could not be verified.';
            } else {
                $imgInfo = @getimagesize($tmpPath);
                $detectedMime = is_array($imgInfo) && isset($imgInfo['mime']) ? (string) $imgInfo['mime'] : '';

                // Cross-check with finfo if available on the PHP host
                if (function_exists('finfo_open')) {
                    $finfo = @finfo_open(FILEINFO_MIME_TYPE);
                    if ($finfo !== false) {
                        $finfoMime = (string) @finfo_file($finfo, $tmpPath);
                        @finfo_close($finfo);
                        if ($finfoMime !== '') {
                            $detectedMime = $finfoMime;
                        }
                    }
                }

                if (!in_array($detectedMime, $allowedMimes, true) || !$imgInfo || $imgInfo[0] < 1 || $imgInfo[1] < 1) {
                    $errors[] = 'Uploaded file is not a valid JPG, PNG, or WEBP image.';
                } else {
                    $rawBytes = @file_get_contents($tmpPath);
                    if ($rawBytes !== false) {
                        $photoDataUri = 'data:' . $detectedMime . ';base64,' . base64_encode($rawBytes);
                        $photoFileName = $originalName;
                    } else {
                        $errors[] = 'Unable to read the uploaded profile photo.';
                    }
                }
            }
        }
    }

    // 3. Step 2 — Academic Information
    $collegeName = post_str('college_name');
    if ($collegeName === '' || str_len($collegeName) < 3 || str_len($collegeName) > 140) {
        $errors[] = 'College Name is required (3 to 140 characters).';
    }

    $university = post_str('university');
    if ($university === '' || str_len($university) < 2 || str_len($university) > 140) {
        $errors[] = 'University / Affiliation is required (2 to 140 characters).';
    }

    $usn = strtoupper(post_str('usn'));
    if (!preg_match('/^[A-Z0-9]{6,16}$/', $usn)) {
        $errors[] = 'USN must be 6 to 16 uppercase alphanumeric characters.';
    }

    $department = post_str('department');
    if (!in_array($department, $allowedDepartments, true)) {
        $errors[] = 'Please select a valid department.';
    }

    $semester = post_str('semester');
    if (!in_array($semester, $allowedSemesters, true)) {
        $errors[] = 'Please select a valid current semester.';
    }

    $cgpaRaw = post_str('cgpa');
    $cgpaFloat = null;
    if ($cgpaRaw === '' || !is_numeric($cgpaRaw)) {
        $errors[] = 'CGPA is required and must be a valid decimal number.';
    } else {
        $cgpaFloat = (float) $cgpaRaw;
        if ($cgpaFloat < 0.0 || $cgpaFloat > 10.0) {
            $errors[] = 'CGPA must be between 0.00 and 10.00.';
        }
    }

    $passingYearRaw = post_str('passing_year');
    $passingYearInt = filter_var($passingYearRaw, FILTER_VALIDATE_INT, [
        'options' => ['min_range' => 2020, 'max_range' => 2032]
    ]);
    if ($passingYearInt === false) {
        $errors[] = 'Please select a valid passing year (2020–2032).';
    }

    // 4. Step 3 — Additional Information
    $skillsRaw = post_str('skills');
    $skillsList = [];
    if ($skillsRaw !== '') {
        foreach (explode(',', $skillsRaw) as $item) {
            $trimmed = trim($item);
            if ($trimmed !== '' && str_len($trimmed) <= 45) {
                $skillsList[] = $trimmed;
            }
        }
    }
    $skillsList = array_slice(array_unique($skillsList), 0, 20);
    if (empty($skillsList)) {
        $errors[] = 'Please specify at least one technical skill.';
    }

    $courseInterested = post_str('course_interested');
    if (!in_array($courseInterested, $allowedCourses, true)) {
        $errors[] = 'Please select a valid course or specialization track.';
    }

    $certifications = post_str('certifications');
    if (str_len($certifications) > 400) {
        $errors[] = 'Previous Certifications cannot exceed 400 characters.';
    }

    $careerPosted = isset($_POST['career_interests']) && is_array($_POST['career_interests'])
        ? $_POST['career_interests']
        : [];
    $careerList = [];
    foreach ($careerPosted as $careerItem) {
        if (is_string($careerItem) && in_array($careerItem, $allowedCareers, true)) {
            $careerList[] = $careerItem;
        }
    }
    $careerList = array_values(array_unique($careerList));
    if (empty($careerList)) {
        $errors[] = 'Please select at least one career interest.';
    }

    // 5. Step 4 — Declaration
    if (post_str('declaration') !== '1') {
        $errors[] = 'You must accept the applicant declaration checkbox before submitting.';
    }

    // Package validated fields when no errors exist
    if (empty($errors)) {
        $referenceNumber = generateReferenceNumber();
        $cgpaMeta = classifyCgpa((float) $cgpaFloat);

        $data = [
            'full_name'         => $fullName,
            'dob'               => $dobFormatted,
            'gender'            => $gender,
            'email'             => $email,
            'mobile'            => '+91 ' . $mobileClean,
            'address'           => $address,
            'college_name'      => $collegeName,
            'university'        => $university,
            'usn'               => $usn,
            'department'        => $department,
            'semester'          => $semester,
            'cgpa'              => number_format((float) $cgpaFloat, 2) . ' / 10.00',
            'cgpa_badge_label'  => $cgpaMeta['label'],
            'cgpa_badge_class'  => $cgpaMeta['class'],
            'passing_year'      => (string) $passingYearInt,
            'skills'            => $skillsList,
            'course_interested' => $courseInterested,
            'certifications'    => $certifications !== '' ? $certifications : 'None listed',
            'career_interests'  => $careerList,
            'photo_file_name'   => $photoFileName
        ];

        // Regenerate CSRF token to discourage accidental duplicate re-submissions
        try {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        } catch (Exception $ex) {
            $_SESSION['csrf_token'] = hash('sha256', uniqid((string) mt_rand(), true));
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?php echo empty($errors) ? 'Application Submitted | ' . e($referenceNumber) : 'Submission Incomplete'; ?> &mdash; PESITM</title>

  <!-- Google Fonts: Plus Jakarta Sans & Inter -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">

  <!-- Main Stylesheet -->
  <link rel="stylesheet" href="style.css">
</head>
<body>

  <!-- Top Navigation -->
  <header class="site-header" id="siteHeader">
    <div class="container nav-inner">
      <a href="index.php" class="brand" aria-label="PES Institute of Technology and Management (PESITM) Home">
        <span class="brand-mark">
          <img src="assets/pesitm-logo.jpg" alt="PESITM Logo">
        </span>
        <span class="brand-text">
          <span class="brand-name">PESITM</span>
          <span class="brand-sub">Shivamogga &bull; Autonomous under VTU</span>
        </span>
      </a>

      <nav class="nav-links" aria-label="Primary Navigation">
        <a href="index.php#home" class="nav-link">Home</a>
        <a href="index.php#about" class="nav-link">About</a>
        <a href="index.php#registration" class="nav-link">Registration</a>
        <a href="index.php#contact" class="nav-link">Contact</a>
      </nav>

      <div class="nav-actions">
        <a href="index.php" class="btn btn-outline">
          <i data-lucide="home"></i>
          <span>Return to Home</span>
        </a>
      </div>
    </div>
  </header>

  <main>
    <section class="confirmation-section">
      <div class="container">
        <?php if (!empty($errors)): ?>
          <!-- ===============================================================
               SERVER-SIDE VALIDATION ERROR STATE
               =============================================================== -->
          <div class="error-shell">
            <div class="error-icon-wrap">
              <i data-lucide="alert-triangle"></i>
            </div>
            <h1>Unable to Process Application</h1>
            <p style="color:var(--color-text-secondary);margin-top:8px;">
              Our server detected the following issue(s) with your submission. Please return to the registration form, correct them, and submit again.
            </p>

            <ul class="error-list" role="alert">
              <?php foreach ($errors as $err): ?>
                <li>
                  <i data-lucide="x-circle"></i>
                  <span><?php echo e($err); ?></span>
                </li>
              <?php endforeach; ?>
            </ul>

            <div style="display:flex;flex-wrap:wrap;gap:12px;">
              <a href="index.php#registration" class="btn btn-primary">
                <i data-lucide="arrow-left"></i>
                <span>Back to Registration Form</span>
              </a>
              <a href="index.php" class="btn btn-outline">
                <i data-lucide="home"></i>
                <span>Return to Home</span>
              </a>
            </div>
          </div>

        <?php else: ?>
          <!-- ===============================================================
               5. APPLICATION CONFIRMATION / SUCCESS PAGE
               =============================================================== -->
          <div class="confirmation-shell">
            <!-- Print-only Official Letterhead -->
            <div class="print-letterhead">
              <div class="print-letterhead-brand">
                <h2>PES Institute of Technology and Management (PESITM)</h2>
                <p>NH 206, Sagar Road, Shivamogga &ndash; 577204, Karnataka &bull; Autonomous under VTU &bull; NAAC 'A' Grade &bull; pesitmoffice@pestrust.edu.in</p>
              </div>
              <div class="print-letterhead-tag">
                Application Acknowledgement Slip<br>
                <span style="color:#10233F;font-size:13px;"><?php echo e($referenceNumber); ?></span>
              </div>
            </div>

            <!-- Success Banner -->
            <div class="success-banner">
              <div class="success-icon-wrap">
                <i data-lucide="check"></i>
              </div>
              <h1>Application Submitted Successfully!</h1>
              <p>
                Thank you, <strong><?php echo e($data['full_name']); ?></strong>. Your student registration for Academic Year 2026&ndash;27 has been validated and recorded. Please save your reference number below for future correspondence.
              </p>

              <div class="ref-box">
                <div class="ref-meta">
                  <span class="ref-label">Application Reference Number</span>
                  <span class="ref-number" id="referenceNumberText"><?php echo e($referenceNumber); ?></span>
                </div>
                <button type="button" class="btn btn-outline btn-sm no-print" onclick="copyReferenceId('<?php echo e($referenceNumber); ?>', this)">
                  <i data-lucide="copy"></i>
                  <span>Copy ID</span>
                </button>
              </div>

              <div class="status-meta-row">
                <span class="status-pill">
                  <i data-lucide="check-circle-2" style="width:14px;height:14px;"></i>
                  <span>Status: Received &amp; Pending Review</span>
                </span>
                <span>Submitted on <?php echo e($submittedAt); ?></span>
              </div>
            </div>

            <!-- Applicant Profile Header Card -->
            <div class="summary-hero-card">
              <div class="summary-avatar">
                <?php if ($photoDataUri !== ''): ?>
                  <img src="<?php echo $photoDataUri; ?>" alt="Applicant photo of <?php echo e($data['full_name']); ?>">
                <?php else: ?>
                  <i data-lucide="user"></i>
                <?php endif; ?>
              </div>

              <div class="summary-hero-info">
                <div class="summary-student-name"><?php echo e($data['full_name']); ?></div>
                <div class="summary-student-sub">
                  <?php echo e($data['usn']); ?> &bull; <?php echo e($data['department']); ?>
                </div>
                <div class="summary-contact-chips">
                  <span><i data-lucide="mail"></i> <?php echo e($data['email']); ?></span>
                  <span class="tabular-nums"><i data-lucide="phone"></i> <?php echo e($data['mobile']); ?></span>
                  <span><i data-lucide="compass"></i> <?php echo e($data['course_interested']); ?></span>
                </div>
              </div>
            </div>

            <!-- Organized Information Summary Cards -->
            <div class="summary-grid">
              <!-- Personal Information Card -->
              <div class="info-card">
                <div class="info-card-header">
                  <i data-lucide="user"></i>
                  <h2>Personal Information</h2>
                </div>
                <div class="info-card-body">
                  <div class="detail-list">
                    <div class="detail-item">
                      <div class="detail-label">Full Name</div>
                      <div class="detail-value"><?php echo e($data['full_name']); ?></div>
                    </div>
                    <div class="detail-item">
                      <div class="detail-label">Date of Birth</div>
                      <div class="detail-value tabular-nums"><?php echo e($data['dob']); ?></div>
                    </div>
                    <div class="detail-item">
                      <div class="detail-label">Gender</div>
                      <div class="detail-value"><?php echo e($data['gender']); ?></div>
                    </div>
                    <div class="detail-item">
                      <div class="detail-label">Mobile Number</div>
                      <div class="detail-value tabular-nums"><?php echo e($data['mobile']); ?></div>
                    </div>
                    <div class="detail-item full-width">
                      <div class="detail-label">Email Address</div>
                      <div class="detail-value"><?php echo e($data['email']); ?></div>
                    </div>
                    <div class="detail-item full-width">
                      <div class="detail-label">Residential Address</div>
                      <div class="detail-value"><?php echo nl2br(e($data['address'])); ?></div>
                    </div>
                  </div>
                </div>
              </div>

              <!-- Academic Information Card -->
              <div class="info-card">
                <div class="info-card-header">
                  <i data-lucide="graduation-cap"></i>
                  <h2>Academic Information</h2>
                </div>
                <div class="info-card-body">
                  <div class="detail-list">
                    <div class="detail-item full-width">
                      <div class="detail-label">College Name</div>
                      <div class="detail-value"><?php echo e($data['college_name']); ?></div>
                    </div>
                    <div class="detail-item full-width">
                      <div class="detail-label">University / Affiliation</div>
                      <div class="detail-value"><?php echo e($data['university']); ?></div>
                    </div>
                    <div class="detail-item">
                      <div class="detail-label">USN</div>
                      <div class="detail-value tabular-nums"><?php echo e($data['usn']); ?></div>
                    </div>
                    <div class="detail-item">
                      <div class="detail-label">Passing Year</div>
                      <div class="detail-value tabular-nums"><?php echo e($data['passing_year']); ?></div>
                    </div>
                    <div class="detail-item">
                      <div class="detail-label">Current Semester</div>
                      <div class="detail-value"><?php echo e($data['semester']); ?></div>
                    </div>
                    <div class="detail-item">
                      <div class="detail-label">CGPA</div>
                      <div class="detail-value tabular-nums" style="display:flex;align-items:center;gap:8px;flex-wrap:wrap;">
                        <span><?php echo e($data['cgpa']); ?></span>
                        <span class="cgpa-badge show <?php echo e($data['cgpa_badge_class']); ?>" style="margin-left:0;">
                          <?php echo e($data['cgpa_badge_label']); ?>
                        </span>
                      </div>
                    </div>
                  </div>
                </div>
              </div>

              <!-- Skills, Course & Career Card -->
              <div class="info-card full-width">
                <div class="info-card-header">
                  <i data-lucide="sparkles"></i>
                  <h2>Additional Profile &amp; Track Preferences</h2>
                </div>
                <div class="info-card-body">
                  <div class="detail-list">
                    <div class="detail-item full-width">
                      <div class="detail-label">Course / Specialization Interested In</div>
                      <div class="detail-value"><?php echo e($data['course_interested']); ?></div>
                    </div>
                    <div class="detail-item">
                      <div class="detail-label">Technical Skills</div>
                      <div class="review-pills" style="margin-top:6px;">
                        <?php foreach ($data['skills'] as $skill): ?>
                          <span class="tag-pill tag-pill-blue"><?php echo e($skill); ?></span>
                        <?php endforeach; ?>
                      </div>
                    </div>
                    <div class="detail-item">
                      <div class="detail-label">Career Interests</div>
                      <div class="review-pills" style="margin-top:6px;">
                        <?php foreach ($data['career_interests'] as $career): ?>
                          <span class="tag-pill"><?php echo e($career); ?></span>
                        <?php endforeach; ?>
                      </div>
                    </div>
                    <div class="detail-item full-width">
                      <div class="detail-label">Previous Certifications</div>
                      <div class="detail-value"><?php echo nl2br(e($data['certifications'])); ?></div>
                    </div>
                  </div>
                </div>
              </div>

              <!-- Next Steps Card -->
              <div class="info-card full-width">
                <div class="info-card-header">
                  <i data-lucide="route"></i>
                  <h2>Admission Review Timeline</h2>
                </div>
                <div class="info-card-body">
                  <div class="timeline-row">
                    <div class="timeline-step done">
                      <div class="timeline-num">Stage 1 &bull; Completed</div>
                      <h3>Application Logged</h3>
                      <p>Your registration details have been validated and assigned reference ID <strong><?php echo e($referenceNumber); ?></strong>.</p>
                    </div>
                    <div class="timeline-step">
                      <div class="timeline-num">Stage 2 &bull; Upcoming</div>
                      <h3>Academic Screening</h3>
                      <p>Admissions reviewers verify your USN, semester record, and CGPA eligibility details.</p>
                    </div>
                    <div class="timeline-step">
                      <div class="timeline-num">Stage 3 &bull; Final</div>
                      <h3>Confirmation &amp; Notice</h3>
                      <p>Shortlisted applicants receive next instructions directly via email at <strong><?php echo e($data['email']); ?></strong>.</p>
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <!-- Print / Download & Return Buttons -->
            <div class="confirmation-actions no-print">
              <button type="button" class="btn btn-navy btn-lg" onclick="window.print()">
                <i data-lucide="printer"></i>
                <span>Download / Print Application</span>
              </button>
              <a href="index.php" class="btn btn-outline btn-lg">
                <i data-lucide="home"></i>
                <span>Return to Home</span>
              </a>
            </div>

            <p class="no-print" style="text-align:center;font-size:12.5px;color:var(--color-muted);margin-top:16px;">
              Tip: Click <strong>Download / Print Application</strong> and choose <em>&ldquo;Save as PDF&rdquo;</em> to keep a digital copy of your official acknowledgement slip.
            </p>
          </div>
        <?php endif; ?>
      </div>
    </section>
  </main>

  <!-- Footer -->
  <footer class="site-footer">
    <div class="container">
      <div class="footer-bottom" style="padding-top:0;border-top:none;">
        <span>&copy; <?php echo date('Y'); ?> PES Institute of Technology and Management (PESITM), Shivamogga, Karnataka. All rights reserved.</span>
        <span>pesitmoffice@pestrust.edu.in &bull; +91-8296317636 / +91-8147053063</span>
      </div>
    </div>
  </footer>

  <!-- Toast Notification -->
  <div class="toast" id="toast" role="status" aria-live="polite">
    <i data-lucide="check-circle-2"></i>
    <span id="toastText"></span>
  </div>

  <!-- Vendor Scripts -->
  <script src="https://code.jquery.com/jquery-3.7.1.min.js" integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>
  <script src="https://unpkg.com/lucide@0.460.0/dist/umd/lucide.min.js"></script>
  <script src="script.js"></script>
</body>
</html>
