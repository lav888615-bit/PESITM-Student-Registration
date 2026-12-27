<?php
declare(strict_types=1);

// Start session safely for CSRF token protection (no database required)
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (empty($_SESSION['csrf_token'])) {
    try {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    } catch (Exception $ex) {
        $_SESSION['csrf_token'] = hash('sha256', uniqid((string) mt_rand(), true));
    }
}

$csrfToken = $_SESSION['csrf_token'];

// Shared option lists — official PESITM departments & tracks
$departments = [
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

$semesters = [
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

$courses = [
    'Full-Stack Web Engineering & Cloud Systems',
    'Artificial Intelligence & Applied Machine Learning',
    'Data Engineering & Business Analytics',
    'Cybersecurity & Network Defense',
    'Embedded Systems & IoT Architecture',
    'Enterprise Java & Distributed Microservices',
    'UI/UX Product Design & Frontend Engineering',
    'Honors Research & Postgraduate Track'
];

$careerTracks = [
    'Software Engineering',
    'Data Science & AI',
    'Cloud & DevOps',
    'Cybersecurity',
    'Product & UI/UX',
    'Embedded / Core Engineering',
    'Research & Higher Studies',
    'Technology Consulting'
];

$suggestedSkills = [
    'Python', 'Java', 'C++', 'JavaScript', 'PHP', 'SQL',
    'HTML/CSS', 'React', 'Machine Learning', 'Cloud Computing',
    'Data Structures', 'Git & GitHub'
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="PES Institute of Technology and Management (PESITM), Shivamogga, Karnataka — Student Online Registration and Application Portal.">
  <title>Student Admissions Portal | PESITM &mdash; PES Institute of Technology and Management</title>

  <!-- Google Fonts: Plus Jakarta Sans & Inter -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">

  <!-- Main Stylesheet -->
  <link rel="stylesheet" href="style.css">
</head>
<body>

  <!-- =====================================================================
       A. TOP NAVIGATION
       ===================================================================== -->
  <header class="site-header" id="siteHeader">
    <div class="container nav-inner">
      <a href="#home" class="brand" aria-label="PES Institute of Technology and Management (PESITM) Home">
        <span class="brand-mark">
          <img src="assets/pesitm-logo.jpg" alt="PESITM Logo">
        </span>
        <span class="brand-text">
          <span class="brand-name">PESITM</span>
          <span class="brand-sub">Shivamogga &bull; Autonomous under VTU</span>
        </span>
      </a>

      <nav class="nav-links" aria-label="Primary Navigation">
        <a href="#home" class="nav-link active">Home</a>
        <a href="#about" class="nav-link">About</a>
        <a href="#registration" class="nav-link">Registration</a>
        <a href="#contact" class="nav-link">Contact</a>
      </nav>

      <div class="nav-actions">
        <button type="button" class="btn btn-ghost" id="openLoginBtn">
          <i data-lucide="log-in"></i>
          <span>Login</span>
        </button>
        <a href="#registration" class="btn btn-primary">
          <span>Apply Now</span>
          <i data-lucide="arrow-right"></i>
        </a>
      </div>

      <button type="button" class="nav-toggle" id="navToggle" aria-label="Toggle navigation menu" aria-expanded="false" aria-controls="mobileMenu">
        <i data-lucide="menu"></i>
      </button>
    </div>
  </header>

  <!-- Mobile Navigation Drawer -->
  <div class="mobile-menu" id="mobileMenu" aria-hidden="true">
    <nav aria-label="Mobile Navigation">
      <a href="#home" class="nav-link">Home</a>
      <a href="#about" class="nav-link">About</a>
      <a href="#registration" class="nav-link">Registration</a>
      <a href="#contact" class="nav-link">Contact</a>
    </nav>
    <div class="mobile-menu-actions">
      <button type="button" class="btn btn-outline btn-block" id="openLoginBtnMobile">Login</button>
      <a href="#registration" class="btn btn-primary btn-block mobile-apply-link">Apply Now</a>
    </div>
  </div>

  <main>
    <!-- =====================================================================
         B. HERO SECTION
         ===================================================================== -->
    <section class="hero" id="home">
      <div class="container">
        <div class="hero-grid">
          <div class="hero-copy">
            <div class="hero-eyebrow">
              <span class="hero-eyebrow-dot" aria-hidden="true"></span>
              <span>PESITM, Shivamogga &bull; Academic Year 2026&ndash;27</span>
            </div>

            <h1 class="hero-title">Start Your Academic Journey With Us</h1>

            <p class="hero-subtitle">
              Apply to <strong>PES Institute of Technology and Management (PESITM)</strong>, an Autonomous Institute under VTU, Belagavi, managed by Prerana Educational &amp; Social Trust. Complete our guided 4-step registration form and receive an instant application reference number.
            </p>

            <div class="hero-actions">
              <a href="#registration" class="btn btn-primary btn-lg">
                <span>Apply Now</span>
                <i data-lucide="arrow-right"></i>
              </a>
              <a href="#about" class="btn btn-outline btn-lg">
                <i data-lucide="compass"></i>
                <span>Admission Process</span>
              </a>
            </div>

            <div class="hero-meta-list">
              <span class="hero-meta-item">
                <i data-lucide="check-circle-2"></i>
                <span>Paperless online submission</span>
              </span>
              <span class="hero-meta-item">
                <i data-lucide="shield-check"></i>
                <span>Verified server-side validation</span>
              </span>
              <span class="hero-meta-item">
                <i data-lucide="printer"></i>
                <span>Printable acknowledgement slip</span>
              </span>
            </div>
          </div>

          <div class="hero-media">
            <div class="hero-image-card">
              <img src="assets/campus-hero.jpg" alt="University students walking on campus courtyard at PES Institute of Technology and Management portal" loading="eager">
            </div>

            <div class="hero-float-card">
              <div class="hero-float-icon">
                <i data-lucide="award"></i>
              </div>
              <div>
                <div class="hero-float-title">CET: E150 &bull; COMEDK: E090</div>
                <div class="hero-float-desc">PGCET Codes: MBA B-239 &bull; MCA C-538</div>
              </div>
            </div>
          </div>
        </div>

        <!-- Trust & Admission Information Strip (Verified Official PESITM Credentials) -->
        <div class="trust-bar" aria-label="PESITM institutional highlights">
          <div class="trust-item">
            <div class="trust-icon"><i data-lucide="shield"></i></div>
            <div>
              <div class="trust-value">NAAC 'A'</div>
              <div class="trust-label">Accredited (2023&ndash;2028)</div>
            </div>
          </div>
          <div class="trust-item">
            <div class="trust-icon"><i data-lucide="award"></i></div>
            <div>
              <div class="trust-value">NBA (6 UG)</div>
              <div class="trust-label">CSE, ISE, ECE, CV, ME, EEE</div>
            </div>
          </div>
          <div class="trust-item">
            <div class="trust-icon"><i data-lucide="landmark"></i></div>
            <div>
              <div class="trust-value">Est. 2007</div>
              <div class="trust-label">49-Acre Shivamogga Campus</div>
            </div>
          </div>
          <div class="trust-item">
            <div class="trust-icon"><i data-lucide="check-circle-2"></i></div>
            <div>
              <div class="trust-value">VTU &amp; AICTE</div>
              <div class="trust-label">Autonomous under VTU</div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- =====================================================================
         ABOUT & PROCESS OVERVIEW SECTION
         ===================================================================== -->
    <section class="section" id="about">
      <div class="container">
        <div class="section-header">
          <span class="section-kicker">About PESITM</span>
          <h2 class="section-title">PES Institute of Technology and Management</h2>
          <p class="section-subtitle">
            Established in 2007 under the Prerana Educational &amp; Social Trust on Sagar Road, Shivamogga, PESITM is approved by AICTE, New Delhi, recognized by the Government of Karnataka, and affiliated to Visvesvaraya Technological University (VTU), Belagavi.
          </p>
        </div>

        <div class="about-grid">
          <article class="feature-card">
            <div class="feature-icon"><i data-lucide="clipboard-check"></i></div>
            <h3>Smart Multi-Step Validation</h3>
            <p>Each section validates personal identity, Indian mobile formatting, CGPA range, and photo compliance in real time before advancing.</p>
          </article>

          <article class="feature-card">
            <div class="feature-icon"><i data-lucide="lock"></i></div>
            <h3>Secure Server Processing</h3>
            <p>All submitted fields and uploaded photographs are re-verified on the PHP server with strict sanitization and CSRF token protection.</p>
          </article>

          <article class="feature-card">
            <div class="feature-icon"><i data-lucide="file-badge"></i></div>
            <h3>Official Reference Slip</h3>
            <p>Upon submission, the portal generates a unique reference ID and an organized, print-ready acknowledgement summary for your records.</p>
          </article>
        </div>

        <div class="checklist-panel" aria-label="Before you begin checklist">
          <div class="checklist-title">
            <i data-lucide="info"></i>
            <span>Keep ready before starting:</span>
          </div>
          <div class="checklist-items">
            <span class="checklist-item"><i data-lucide="check"></i> University Seat Number (USN)</span>
            <span class="checklist-item"><i data-lucide="check"></i> Current CGPA score</span>
            <span class="checklist-item"><i data-lucide="check"></i> Passport photo (JPG/PNG/WEBP, max 2 MB)</span>
            <span class="checklist-item"><i data-lucide="check"></i> Technical skills &amp; certifications</span>
          </div>
        </div>
      </div>
    </section>

    <!-- =====================================================================
         C. MULTI-STEP REGISTRATION SECTION
         ===================================================================== -->
    <section class="section section-white" id="registration">
      <div class="container">
        <div class="section-header">
          <span class="section-kicker">Online Application</span>
          <h2 class="section-title">Student Registration Portal</h2>
          <p class="section-subtitle">
            Complete all four steps below to register your profile for the 2026&ndash;27 academic intake. Fields marked with <span class="required-star">*</span> are required.
          </p>
        </div>

        <div class="portal-shell" id="portalShell">
          <!-- Top accent progress hairline -->
          <div class="portal-top-accent">
            <div class="portal-top-progress" id="topProgressLine"></div>
          </div>

          <!-- Progress Header -->
          <div class="portal-header">
            <div class="portal-header-row">
              <div>
                <h3 class="portal-heading">New Student Application Form</h3>
                <p class="portal-subheading">All details are validated securely prior to final submission.</p>
              </div>
              <span class="step-badge" id="stepCounterBadge">Step 1 of 4</span>
            </div>

            <!-- Interactive 4-Step Progress Indicator -->
            <div class="stepper" role="tablist" aria-label="Registration Steps">
              <button type="button" class="stepper-item is-active" data-step="1" role="tab" aria-selected="true">
                <span class="stepper-circle">1</span>
                <span class="stepper-meta">
                  <span class="stepper-label">Step 1</span>
                  <span class="stepper-title">Personal Info</span>
                </span>
              </button>

              <button type="button" class="stepper-item" data-step="2" role="tab" aria-selected="false">
                <span class="stepper-circle">2</span>
                <span class="stepper-meta">
                  <span class="stepper-label">Step 2</span>
                  <span class="stepper-title">Academic Info</span>
                </span>
              </button>

              <button type="button" class="stepper-item" data-step="3" role="tab" aria-selected="false">
                <span class="stepper-circle">3</span>
                <span class="stepper-meta">
                  <span class="stepper-label">Step 3</span>
                  <span class="stepper-title">Additional Info</span>
                </span>
              </button>

              <button type="button" class="stepper-item" data-step="4" role="tab" aria-selected="false">
                <span class="stepper-circle">4</span>
                <span class="stepper-meta">
                  <span class="stepper-label">Step 4</span>
                  <span class="stepper-title">Review &amp; Submit</span>
                </span>
              </button>
            </div>

            <!-- Linear Progress Bar -->
            <div class="progress-track-wrap" aria-hidden="true">
              <div class="progress-track">
                <div class="progress-fill" id="progressFill"></div>
              </div>
              <span class="progress-percent" id="progressPercent">25%</span>
            </div>
          </div>

          <!-- Registration Form -->
          <form id="registrationForm" action="process.php" method="POST" enctype="multipart/form-data" novalidate>
            <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8'); ?>">

            <div class="portal-body">
              <!-- Global inline step alert -->
              <div class="form-alert" id="stepAlert" role="alert" aria-live="polite">
                <i data-lucide="alert-circle"></i>
                <span id="stepAlertText">Please review and correct the highlighted fields before continuing.</span>
              </div>

              <!-- ===========================================================
                   STEP 1: PERSONAL INFORMATION
                   =========================================================== -->
              <div class="form-step active" data-step="1" id="step-1">
                <div class="step-intro">
                  <div>
                    <h3>Personal Information</h3>
                    <p>Enter your legal name, contact details, residential address, and a clear passport-style photograph.</p>
                  </div>
                  <span class="required-note"><span class="required-star">*</span> Required field</span>
                </div>

                <div class="form-grid">
                  <!-- Full Name -->
                  <div class="form-group">
                    <label class="form-label" for="full_name">Full Name <span class="required-star">*</span></label>
                    <div class="input-wrap">
                      <i data-lucide="user" class="input-icon"></i>
                      <input type="text" class="form-control has-icon" id="full_name" name="full_name" placeholder="e.g., Aarav Sharma" autocomplete="name" maxlength="80" required>
                    </div>
                    <span class="field-error" id="err_full_name"></span>
                  </div>

                  <!-- Date of Birth -->
                  <div class="form-group">
                    <label class="form-label" for="dob">Date of Birth <span class="required-star">*</span></label>
                    <div class="input-wrap">
                      <i data-lucide="calendar" class="input-icon"></i>
                      <input type="date" class="form-control has-icon" id="dob" name="dob" max="<?php echo date('Y-m-d', strtotime('-15 years')); ?>" min="<?php echo date('Y-m-d', strtotime('-70 years')); ?>" required>
                    </div>
                    <span class="field-error" id="err_dob"></span>
                  </div>

                  <!-- Gender -->
                  <div class="form-group">
                    <label class="form-label" for="gender">Gender <span class="required-star">*</span></label>
                    <div class="input-wrap">
                      <i data-lucide="users" class="input-icon"></i>
                      <select class="form-control has-icon" id="gender" name="gender" required>
                        <option value="">Select gender</option>
                        <option value="Male">Male</option>
                        <option value="Female">Female</option>
                        <option value="Non-Binary">Non-Binary</option>
                        <option value="Prefer not to say">Prefer not to say</option>
                      </select>
                    </div>
                    <span class="field-error" id="err_gender"></span>
                  </div>

                  <!-- Email -->
                  <div class="form-group">
                    <label class="form-label" for="email">Email Address <span class="required-star">*</span></label>
                    <div class="input-wrap">
                      <i data-lucide="mail" class="input-icon"></i>
                      <input type="email" class="form-control has-icon" id="email" name="email" placeholder="e.g., aarav.sharma@example.com" autocomplete="email" maxlength="120" required>
                    </div>
                    <span class="field-error" id="err_email"></span>
                  </div>

                  <!-- Mobile Number (Indian) -->
                  <div class="form-group full-width">
                    <label class="form-label" for="mobile">Mobile Number <span class="required-star">*</span> <span class="label-hint">(10-digit Indian number)</span></label>
                    <div class="input-wrap">
                      <span class="input-prefix">+91</span>
                      <input type="tel" class="form-control has-prefix tabular-nums" id="mobile" name="mobile" placeholder="98765 43210" inputmode="numeric" maxlength="14" autocomplete="tel" required>
                    </div>
                    <span class="field-help">Enter an active 10-digit mobile number starting with 6, 7, 8, or 9.</span>
                    <span class="field-error" id="err_mobile"></span>
                  </div>

                  <!-- Residential Address -->
                  <div class="form-group full-width">
                    <label class="form-label" for="address">Residential Address <span class="required-star">*</span></label>
                    <textarea class="form-control" id="address" name="address" placeholder="Door No., Street / Area, City, State, PIN Code" maxlength="350" required></textarea>
                    <span class="field-error" id="err_address"></span>
                  </div>

                  <!-- Profile Photo Upload -->
                  <div class="form-group full-width">
                    <label class="form-label" for="profile_photo">Profile Photo <span class="required-star">*</span> <span class="label-hint">(JPG, PNG or WEBP &bull; Max 2 MB)</span></label>

                    <div class="upload-dropzone" id="photoDropzone" role="button" tabindex="0" aria-label="Upload profile photo">
                      <div class="upload-preview" id="photoPreview">
                        <i data-lucide="camera"></i>
                      </div>

                      <div class="upload-info">
                        <div class="upload-title" id="uploadTitle">Click to upload or drag &amp; drop your photo</div>
                        <div class="upload-meta" id="uploadMeta">Accepted formats: JPG, JPEG, PNG, WEBP. Maximum file size: 2 MB.</div>
                        <div class="upload-file-status" id="uploadFileStatus">
                          <i data-lucide="check-circle-2"></i>
                          <span id="uploadFileName"></span>
                        </div>
                      </div>

                      <div class="upload-actions">
                        <button type="button" class="btn btn-outline btn-sm" id="choosePhotoBtn">
                          <i data-lucide="upload"></i>
                          <span>Choose File</span>
                        </button>
                        <button type="button" class="btn btn-ghost btn-sm" id="removePhotoBtn" style="display:none;">
                          Remove
                        </button>
                      </div>
                    </div>

                    <input type="file" class="upload-input" id="profile_photo" name="profile_photo" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp" required>
                    <span class="field-error" id="err_profile_photo"></span>
                  </div>
                </div>
              </div>

              <!-- ===========================================================
                   STEP 2: ACADEMIC INFORMATION
                   =========================================================== -->
              <div class="form-step" data-step="2" id="step-2">
                <div class="step-intro">
                  <div>
                    <h3>Academic Information</h3>
                    <p>Provide accurate details matching your latest university marks card or bonafide record.</p>
                  </div>
                  <span class="required-note"><span class="required-star">*</span> Required field</span>
                </div>

                <div class="form-grid">
                  <!-- College Name -->
                  <div class="form-group full-width">
                    <label class="form-label" for="college_name">College Name <span class="required-star">*</span></label>
                    <div class="input-wrap">
                      <i data-lucide="building-2" class="input-icon"></i>
                      <input type="text" class="form-control has-icon" id="college_name" name="college_name" value="PES Institute of Technology and Management (PESITM)" placeholder="e.g., PES Institute of Technology and Management (PESITM)" maxlength="140" required>
                    </div>
                    <span class="field-error" id="err_college_name"></span>
                  </div>

                  <!-- University -->
                  <div class="form-group">
                    <label class="form-label" for="university">University / Affiliation <span class="required-star">*</span></label>
                    <div class="input-wrap">
                      <i data-lucide="landmark" class="input-icon"></i>
                      <input type="text" class="form-control has-icon" id="university" name="university" value="Visvesvaraya Technological University (VTU), Belagavi" placeholder="e.g., Visvesvaraya Technological University (VTU)" maxlength="140" required>
                    </div>
                    <span class="field-error" id="err_university"></span>
                  </div>

                  <!-- USN -->
                  <div class="form-group">
                    <label class="form-label" for="usn">University Seat Number (USN) <span class="required-star">*</span></label>
                    <div class="input-wrap">
                      <i data-lucide="hash" class="input-icon"></i>
                      <input type="text" class="form-control has-icon tabular-nums" id="usn" name="usn" placeholder="e.g., 4PM23CS045" maxlength="16" style="text-transform:uppercase;" required>
                    </div>
                    <span class="field-help">Alphanumeric, 6&ndash;16 characters (auto-formatted uppercase).</span>
                    <span class="field-error" id="err_usn"></span>
                  </div>

                  <!-- Department -->
                  <div class="form-group">
                    <label class="form-label" for="department">Department <span class="required-star">*</span></label>
                    <div class="input-wrap">
                      <i data-lucide="book-open" class="input-icon"></i>
                      <select class="form-control has-icon" id="department" name="department" required>
                        <option value="">Select department</option>
                        <?php foreach ($departments as $dept): ?>
                          <option value="<?php echo htmlspecialchars($dept, ENT_QUOTES, 'UTF-8'); ?>"><?php echo htmlspecialchars($dept, ENT_QUOTES, 'UTF-8'); ?></option>
                        <?php endforeach; ?>
                      </select>
                    </div>
                    <span class="field-error" id="err_department"></span>
                  </div>

                  <!-- Current Semester -->
                  <div class="form-group">
                    <label class="form-label" for="semester">Current Semester <span class="required-star">*</span></label>
                    <div class="input-wrap">
                      <i data-lucide="graduation-cap" class="input-icon"></i>
                      <select class="form-control has-icon" id="semester" name="semester" required>
                        <option value="">Select semester</option>
                        <?php foreach ($semesters as $sem): ?>
                          <option value="<?php echo htmlspecialchars($sem, ENT_QUOTES, 'UTF-8'); ?>"><?php echo htmlspecialchars($sem, ENT_QUOTES, 'UTF-8'); ?></option>
                        <?php endforeach; ?>
                      </select>
                    </div>
                    <span class="field-error" id="err_semester"></span>
                  </div>

                  <!-- CGPA -->
                  <div class="form-group">
                    <div class="label-row">
                      <label class="form-label" for="cgpa">CGPA <span class="required-star">*</span> <span class="label-hint">(Scale: 0.00&ndash;10.00)</span></label>
                      <span class="cgpa-badge" id="cgpaBadge"></span>
                    </div>
                    <div class="input-wrap">
                      <i data-lucide="bar-chart-3" class="input-icon"></i>
                      <input type="number" class="form-control has-icon tabular-nums" id="cgpa" name="cgpa" placeholder="e.g., 8.65" min="0" max="10" step="0.01" required>
                    </div>
                    <span class="field-error" id="err_cgpa"></span>
                  </div>

                  <!-- Passing Year -->
                  <div class="form-group">
                    <label class="form-label" for="passing_year">Expected / Passing Year <span class="required-star">*</span></label>
                    <div class="input-wrap">
                      <i data-lucide="calendar-check" class="input-icon"></i>
                      <select class="form-control has-icon tabular-nums" id="passing_year" name="passing_year" required>
                        <option value="">Select passing year</option>
                        <?php for ($yr = 2020; $yr <= 2032; $yr++): ?>
                          <option value="<?php echo $yr; ?>"><?php echo $yr; ?></option>
                        <?php endfor; ?>
                      </select>
                    </div>
                    <span class="field-error" id="err_passing_year"></span>
                  </div>
                </div>
              </div>

              <!-- ===========================================================
                   STEP 3: ADDITIONAL INFORMATION
                   =========================================================== -->
              <div class="form-step" data-step="3" id="step-3">
                <div class="step-intro">
                  <div>
                    <h3>Additional Information</h3>
                    <p>Highlight your technical capabilities, target program, certifications, and career direction.</p>
                  </div>
                  <span class="required-note"><span class="required-star">*</span> Required field</span>
                </div>

                <div class="form-grid">
                  <!-- Technical Skills (Interactive Tag Builder) -->
                  <div class="form-group full-width">
                    <label class="form-label" for="skillInput">Technical Skills <span class="required-star">*</span> <span class="label-hint">(Type &amp; press Enter, or click suggestions)</span></label>
                    <div class="skills-box" id="skillsBox">
                      <div id="skillChips" style="display:contents;"></div>
                      <input type="text" class="skill-input" id="skillInput" placeholder="Add a skill (e.g., Python, SQL, PHP)..." autocomplete="off">
                    </div>
                    <input type="hidden" id="skills" name="skills" value="">

                    <div class="skill-suggestions" aria-label="Quick add technical skills">
                      <span class="skill-suggest-label">Quick add:</span>
                      <?php foreach ($suggestedSkills as $skill): ?>
                        <button type="button" class="skill-suggest-btn" data-skill="<?php echo htmlspecialchars($skill, ENT_QUOTES, 'UTF-8'); ?>">+ <?php echo htmlspecialchars($skill, ENT_QUOTES, 'UTF-8'); ?></button>
                      <?php endforeach; ?>
                    </div>
                    <span class="field-error" id="err_skills"></span>
                  </div>

                  <!-- Course Interested In -->
                  <div class="form-group full-width">
                    <label class="form-label" for="course_interested">Course / Track Interested In <span class="required-star">*</span></label>
                    <div class="input-wrap">
                      <i data-lucide="compass" class="input-icon"></i>
                      <select class="form-control has-icon" id="course_interested" name="course_interested" required>
                        <option value="">Select preferred course or specialization</option>
                        <?php foreach ($courses as $course): ?>
                          <option value="<?php echo htmlspecialchars($course, ENT_QUOTES, 'UTF-8'); ?>"><?php echo htmlspecialchars($course, ENT_QUOTES, 'UTF-8'); ?></option>
                        <?php endforeach; ?>
                      </select>
                    </div>
                    <span class="field-error" id="err_course_interested"></span>
                  </div>

                  <!-- Previous Certifications -->
                  <div class="form-group full-width">
                    <label class="form-label" for="certifications">Previous Certifications <span class="label-hint">(Optional)</span></label>
                    <textarea class="form-control" id="certifications" name="certifications" placeholder="e.g., AWS Certified Cloud Practitioner, NPTEL Database Management, Google UX Design Certificate" maxlength="400"></textarea>
                    <span class="field-help">Separate multiple certifications with commas or new lines.</span>
                    <span class="field-error" id="err_certifications"></span>
                  </div>

                  <!-- Career Interests -->
                  <div class="form-group full-width">
                    <label class="form-label">Career Interests <span class="required-star">*</span> <span class="label-hint">(Select one or more)</span></label>
                    <div class="choice-pills" id="careerPills">
                      <?php foreach ($careerTracks as $index => $track): $pillId = 'career_' . $index; ?>
                        <div class="choice-pill">
                          <input type="checkbox" id="<?php echo $pillId; ?>" name="career_interests[]" value="<?php echo htmlspecialchars($track, ENT_QUOTES, 'UTF-8'); ?>">
                          <label for="<?php echo $pillId; ?>"><?php echo htmlspecialchars($track, ENT_QUOTES, 'UTF-8'); ?></label>
                        </div>
                      <?php endforeach; ?>
                    </div>
                    <span class="field-error" id="err_career_interests"></span>
                  </div>
                </div>
              </div>

              <!-- ===========================================================
                   STEP 4: REVIEW AND SUBMIT
                   =========================================================== -->
              <div class="form-step" data-step="4" id="step-4">
                <div class="step-intro">
                  <div>
                    <h3>Review and Submit Application</h3>
                    <p>Verify every detail carefully before submitting. Click <strong>Edit</strong> on any section to make changes.</p>
                  </div>
                  <span class="step-badge" style="background:var(--color-success-bg);color:var(--color-success);">Ready to review</span>
                </div>

                <div class="review-stack">
                  <!-- Review Card 1: Personal -->
                  <div class="review-card">
                    <div class="review-card-header">
                      <span class="review-card-title"><i data-lucide="user"></i> Personal Information</span>
                      <button type="button" class="review-edit-btn" data-goto-step="1">
                        <i data-lucide="pencil"></i> Edit
                      </button>
                    </div>
                    <div class="review-card-body">
                      <div class="review-profile-layout">
                        <div class="review-photo-box" id="rev_photo_box">
                          <i data-lucide="user"></i>
                        </div>
                        <div class="review-grid">
                          <div class="review-item">
                            <div class="review-key">Full Name</div>
                            <div class="review-val" id="rev_full_name">&mdash;</div>
                          </div>
                          <div class="review-item">
                            <div class="review-key">Date of Birth</div>
                            <div class="review-val tabular-nums" id="rev_dob">&mdash;</div>
                          </div>
                          <div class="review-item">
                            <div class="review-key">Gender</div>
                            <div class="review-val" id="rev_gender">&mdash;</div>
                          </div>
                          <div class="review-item">
                            <div class="review-key">Mobile Number</div>
                            <div class="review-val tabular-nums" id="rev_mobile">&mdash;</div>
                          </div>
                          <div class="review-item full-width">
                            <div class="review-key">Email Address</div>
                            <div class="review-val" id="rev_email">&mdash;</div>
                          </div>
                          <div class="review-item full-width">
                            <div class="review-key">Residential Address</div>
                            <div class="review-val" id="rev_address">&mdash;</div>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>

                  <!-- Review Card 2: Academic -->
                  <div class="review-card">
                    <div class="review-card-header">
                      <span class="review-card-title"><i data-lucide="graduation-cap"></i> Academic Information</span>
                      <button type="button" class="review-edit-btn" data-goto-step="2">
                        <i data-lucide="pencil"></i> Edit
                      </button>
                    </div>
                    <div class="review-card-body">
                      <div class="review-grid">
                        <div class="review-item full-width">
                          <div class="review-key">College Name</div>
                          <div class="review-val" id="rev_college_name">&mdash;</div>
                        </div>
                        <div class="review-item">
                          <div class="review-key">University / Affiliation</div>
                          <div class="review-val" id="rev_university">&mdash;</div>
                        </div>
                        <div class="review-item">
                          <div class="review-key">USN</div>
                          <div class="review-val tabular-nums" id="rev_usn">&mdash;</div>
                        </div>
                        <div class="review-item">
                          <div class="review-key">Department</div>
                          <div class="review-val" id="rev_department">&mdash;</div>
                        </div>
                        <div class="review-item">
                          <div class="review-key">Current Semester</div>
                          <div class="review-val" id="rev_semester">&mdash;</div>
                        </div>
                        <div class="review-item">
                          <div class="review-key">CGPA</div>
                          <div class="review-val tabular-nums" id="rev_cgpa">&mdash;</div>
                        </div>
                        <div class="review-item">
                          <div class="review-key">Passing Year</div>
                          <div class="review-val tabular-nums" id="rev_passing_year">&mdash;</div>
                        </div>
                      </div>
                    </div>
                  </div>

                  <!-- Review Card 3: Additional -->
                  <div class="review-card">
                    <div class="review-card-header">
                      <span class="review-card-title"><i data-lucide="sparkles"></i> Additional Information</span>
                      <button type="button" class="review-edit-btn" data-goto-step="3">
                        <i data-lucide="pencil"></i> Edit
                      </button>
                    </div>
                    <div class="review-card-body">
                      <div class="review-grid">
                        <div class="review-item full-width">
                          <div class="review-key">Course / Track Interested In</div>
                          <div class="review-val" id="rev_course_interested">&mdash;</div>
                        </div>
                        <div class="review-item full-width">
                          <div class="review-key">Technical Skills</div>
                          <div class="review-pills" id="rev_skills">&mdash;</div>
                        </div>
                        <div class="review-item full-width">
                          <div class="review-key">Career Interests</div>
                          <div class="review-pills" id="rev_career_interests">&mdash;</div>
                        </div>
                        <div class="review-item full-width">
                          <div class="review-key">Previous Certifications</div>
                          <div class="review-val" id="rev_certifications">&mdash;</div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>

                <!-- Declaration Checkbox -->
                <div class="declaration-box" id="declarationBox">
                  <label class="checkbox-label" for="declaration">
                    <input type="checkbox" id="declaration" name="declaration" value="1" required>
                    <span>
                      <strong>Applicant Declaration:</strong> I hereby declare that all personal, academic, and supporting details provided in this application are true, complete, and accurate to the best of my knowledge. I understand that any false information may result in disqualification of my registration.
                    </span>
                  </label>
                  <span class="field-error" id="err_declaration" style="margin-top:8px;display:none;"></span>
                </div>
              </div>
            </div>

            <!-- Form Footer Navigation Buttons -->
            <div class="portal-footer">
              <div class="portal-footer-note">
                <i data-lucide="shield-check"></i>
                <span>Secure PHP validation &bull; No third-party sharing</span>
              </div>

              <div class="portal-footer-actions">
                <button type="button" class="btn btn-outline" id="prevBtn" style="display:none;">
                  <i data-lucide="arrow-left"></i>
                  <span>Previous</span>
                </button>
                <button type="button" class="btn btn-primary" id="nextBtn">
                  <span>Next Step</span>
                  <i data-lucide="arrow-right"></i>
                </button>
                <button type="submit" class="btn btn-success" id="submitBtn" style="display:none;">
                  <i data-lucide="send"></i>
                  <span>Submit Application</span>
                </button>
              </div>
            </div>
          </form>
        </div>
      </div>
    </section>

    <!-- =====================================================================
         CONTACT SECTION
         ===================================================================== -->
    <section class="section" id="contact">
      <div class="container">
        <div class="section-header">
          <span class="section-kicker">Admissions Helpdesk</span>
          <h2 class="section-title">Need Assistance With Your Application?</h2>
          <p class="section-subtitle">
            Our admissions support team is available throughout the application cycle to help with eligibility and technical queries.
          </p>
        </div>

        <div class="contact-grid">
          <div class="contact-card">
            <div class="contact-icon"><i data-lucide="map-pin"></i></div>
            <div>
              <h3>Campus Address</h3>
              <p>PES Institute of Technology and Management (PESITM)<br>NH 206, Sagar Road, Guddada Arakere<br>Kotegangoor Post, Shivamogga &ndash; 577204, Karnataka</p>
            </div>
          </div>

          <div class="contact-card">
            <div class="contact-icon"><i data-lucide="phone"></i></div>
            <div>
              <h3>Phone Enquiries</h3>
              <p>
                <strong>Admissions:</strong> <a href="tel:+918296317636">+91-8296317636</a> / <a href="tel:+919886664050">+91-9886664050</a><br>
                <strong>Office:</strong> <a href="tel:+918147053063">+91-8147053063</a> / <a href="tel:+918147053064">+91-8147053064</a>
              </p>
            </div>
          </div>

          <div class="contact-card">
            <div class="contact-icon"><i data-lucide="mail"></i></div>
            <div>
              <h3>Email &amp; Official Website</h3>
              <p>
                <a href="mailto:pesitmoffice@pestrust.edu.in">pesitmoffice@pestrust.edu.in</a><br>
                <a href="https://pestrust.edu.in/pesitm/" target="_blank" rel="noopener noreferrer">pestrust.edu.in/pesitm</a><br>
                Include your Reference ID for enquiries.
              </p>
            </div>
          </div>
        </div>
      </div>
    </section>
  </main>

  <!-- =====================================================================
       FOOTER
       ===================================================================== -->
  <footer class="site-footer">
    <div class="container">
      <div class="footer-grid">
        <div class="footer-brand">
          <a href="#home" class="brand">
            <span class="brand-mark">
              <img src="assets/pesitm-logo.jpg" alt="PESITM Logo">
            </span>
            <span class="brand-text">
              <span class="brand-name">PESITM</span>
              <span class="brand-sub">Shivamogga, Karnataka</span>
            </span>
          </a>
          <p class="footer-desc">
            PES Institute of Technology and Management (PESITM), Shivamogga, Karnataka, India. Established in 2007 under the Prerana Educational &amp; Social Trust. Autonomous Institute under VTU, Belagavi.
          </p>
          <div class="footer-socials" aria-label="PESITM Official Social Media Links">
            <a href="https://www.linkedin.com/in/pes-institute-of-technology-and-management-b119522b5/" target="_blank" rel="noopener noreferrer" class="social-btn" aria-label="LinkedIn"><i data-lucide="linkedin"></i></a>
            <a href="https://twitter.com/pessmg" target="_blank" rel="noopener noreferrer" class="social-btn" aria-label="X / Twitter"><i data-lucide="twitter"></i></a>
            <a href="https://www.instagram.com/pesitm_smg" target="_blank" rel="noopener noreferrer" class="social-btn" aria-label="Instagram"><i data-lucide="instagram"></i></a>
            <a href="https://www.facebook.com/pesitmsmg" target="_blank" rel="noopener noreferrer" class="social-btn" aria-label="Facebook"><i data-lucide="facebook"></i></a>
            <a href="https://www.youtube.com/@pesitm" target="_blank" rel="noopener noreferrer" class="social-btn" aria-label="YouTube"><i data-lucide="youtube"></i></a>
          </div>
        </div>

        <div class="footer-col">
          <h4>Quick Links</h4>
          <ul class="footer-links">
            <li><a href="#home">Home</a></li>
            <li><a href="#about">About Admissions</a></li>
            <li><a href="#registration">Online Registration</a></li>
            <li><a href="#contact">Helpdesk &amp; Contact</a></li>
          </ul>
        </div>

        <div class="footer-col">
          <h4>Admissions</h4>
          <ul class="footer-links">
            <li><a href="#registration">Start New Application</a></li>
            <li><a href="#about">Document Checklist</a></li>
            <li><a href="#contact">Academic Calendar</a></li>
            <li><button type="button" id="footerLoginBtn" style="background:none;border:none;padding:0;color:#94A3B8;font-size:13.5px;">Applicant Login</button></li>
          </ul>
        </div>

        <div class="footer-col">
          <h4>Contact Details</h4>
          <ul class="footer-contact-list">
            <li><i data-lucide="map-pin"></i><span>NH 206, Sagar Road, Shivamogga &ndash; 577204, Karnataka, India</span></li>
            <li><i data-lucide="phone"></i><span>+91-8296317636 / +91-8147053063</span></li>
            <li><i data-lucide="mail"></i><span>pesitmoffice@pestrust.edu.in</span></li>
          </ul>
        </div>
      </div>

      <div class="footer-bottom">
        <span>&copy; <?php echo date('Y'); ?> PES Institute of Technology and Management (PESITM), Shivamogga, Karnataka. All rights reserved.</span>
        <span>Student Online Registration Portal &bull; Academic Year 2026&ndash;27</span>
      </div>
    </div>
  </footer>

  <!-- =====================================================================
       APPLICANT LOGIN MODAL (UI Demo — No Database Required)
       ===================================================================== -->
  <div class="modal-backdrop" id="loginModal" role="dialog" aria-modal="true" aria-labelledby="loginModalTitle" aria-hidden="true">
    <div class="modal-card">
      <div class="modal-header">
        <div>
          <h3 id="loginModalTitle">Applicant Portal Login</h3>
          <p>Check your existing application status using your Reference ID.</p>
        </div>
        <button type="button" class="modal-close" id="closeLoginModal" aria-label="Close login dialog">
          <i data-lucide="x"></i>
        </button>
      </div>

      <form id="loginForm" novalidate>
        <div class="modal-body">
          <div class="modal-notice" id="loginNotice"></div>

          <div class="form-group">
            <label class="form-label" for="login_ref">Email or Reference ID <span class="required-star">*</span></label>
            <div class="input-wrap">
              <i data-lucide="user-check" class="input-icon"></i>
              <input type="text" class="form-control has-icon" id="login_ref" placeholder="e.g., PESITM-2026-8A4K2P" required>
            </div>
            <span class="field-error" id="err_login_ref"></span>
          </div>

          <div class="form-group">
            <label class="form-label" for="login_pass">Date of Birth / Password <span class="required-star">*</span></label>
            <div class="input-wrap">
              <i data-lucide="lock" class="input-icon"></i>
              <input type="password" class="form-control has-icon" id="login_pass" placeholder="Enter your password" required>
            </div>
            <span class="field-error" id="err_login_pass"></span>
          </div>

          <button type="submit" class="btn btn-primary btn-block">
            <i data-lucide="log-in"></i>
            <span>Sign In to Portal</span>
          </button>
        </div>
      </form>

      <div class="modal-footer">
        New applicant? <a href="#registration" id="modalStartApp">Start a new registration</a>
      </div>
    </div>
  </div>

  <!-- Toast Notification -->
  <div class="toast" id="toast" role="status" aria-live="polite">
    <i data-lucide="check-circle-2"></i>
    <span id="toastText"></span>
  </div>

  <!-- Vendor Scripts: jQuery & Lucide Icons -->
  <script src="https://code.jquery.com/jquery-3.7.1.min.js" integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>
  <script src="https://unpkg.com/lucide@0.460.0/dist/umd/lucide.min.js"></script>

  <!-- Portal JavaScript -->
  <script src="script.js"></script>
</body>
</html>
