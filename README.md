# PES Institute of Technology and Management (PESITM) — Student Online Registration & Application Portal

An enterprise-grade, responsive **Student Online Registration and Application Portal** built with **HTML5**, **CSS3**, **Vanilla JavaScript**, **jQuery**, and **PHP**. Designed with a clean modern SaaS university aesthetic, multi-step guided validation, server-side verification, printable acknowledgement slips, and zero database dependency — ready for immediate upload to **InfinityFree** `htdocs/`.

---

## Features Overview

- **Modern University SaaS UI**
  - Deep Navy (`#10233F`), Royal Blue (`#2457D6`), Soft White (`#F7F9FC`), and Pure White cards with thin borders, subtle shadows, and rounded corners (14px–20px).
  - Typography powered by **Plus Jakarta Sans** & **Inter** with crisp **Lucide** icons.
  - Fully responsive layouts across desktop, tablet, and mobile devices.
- **Complete Portal Sections**
  - Sticky top navigation bar with custom crest logo, smooth section links, mobile menu drawer, Login modal, and Apply Now button.
  - Hero section with campus photography, institutional status indicator, and admission trust metrics bar.
  - About & Admission Process section with document readiness checklist.
  - 4-Step Interactive Registration Portal with clickable progress stepper and live completion percentage bar.
  - Admissions Helpdesk contact section and Deep Navy institutional footer.
- **4-Step Multi-Stage Registration Form**
  - **Step 1 — Personal Information:** Full Name, Date of Birth (age check 15–70), Gender, Email, Indian Mobile Number (`+91` / 10-digit starting with 6–9), Residential Address, and **Profile Photo upload** with drag-and-drop, format/size validation, and live thumbnail preview.
  - **Step 2 — Academic Information:** College Name, University / Affiliation, auto-uppercase USN validation, Department, Current Semester, CGPA (`0.00–10.00` with live classification badge: *Distinction* / *First Class* / *Pass Class*), and Passing Year.
  - **Step 3 — Additional Information:** Interactive **Technical Skills tag/chip builder** with quick-add suggestions, Course / Track Interested In, Previous Certifications (optional), and multi-select Career Interest pills.
  - **Step 4 — Review & Submit:** Organized summary cards displaying every entered value and photo preview, one-click **Edit** buttons jumping straight back to each step, Applicant Declaration checkbox, and final Submit button with loading indicator.
- **Dual-Layer Validation & Security**
  - Real-time client-side validation using **jQuery & Vanilla JavaScript** with inline error messages, focus recovery, and automatic step blocking.
  - Complete **PHP server-side re-validation** of all fields, whitelists, regex rules, dates, numeric bounds, CSRF session token, and uploaded image integrity (`getimagesize()` + `finfo` cross-check when available).
  - All output safely escaped via `htmlspecialchars()` to prevent XSS.
- **No Database Needed & Print-Ready Confirmation Page**
  - Generates a unique reference number (e.g., `PESITM-2026-8F4K2P`) with IST timestamp.
  - Verified uploaded photos are rendered safely as base64 data URIs without leaving files on disk.
  - Includes one-click **Copy Reference ID**, organized summary cards, admission review timeline, and an official A4 **`@media print` letterhead acknowledgement slip** via **Download / Print Application**.

---

## Project Structure

```text
registr_form/
├── index.php              # Main portal landing page + 4-step registration form
├── process.php            # Server-side PHP validation + confirmation/success page
├── style.css              # Complete design system, responsive layout & print styles
├── script.js              # jQuery + Vanilla JS multi-step logic, tags, preview & validation
├── assets/
│   ├── campus-hero.jpg    # High-resolution campus courtyard photograph
│   └── pesitm-logo.jpg    # Official PESITM emblem logo
└── README.md              # Documentation & InfinityFree deployment guide
```

---

## Local Testing (XAMPP / WAMP / Built-in PHP Server)

> **Requirements:** PHP 7.4, 8.0, 8.1, 8.2, or 8.3 (standard extensions only; no Composer or database required).

### Option A: PHP Built-in Server
1. Open a terminal inside the `registr_form` folder.
2. Run:
   ```bash
   php -S localhost:8000
   ```
3. Open `http://localhost:8000` in your browser.

### Option B: XAMPP
1. Copy the entire `registr_form` folder into `C:\xampp\htdocs\`.
2. Start **Apache** in the XAMPP Control Panel.
3. Visit `http://localhost/registr_form/`.

---

## Deploying to InfinityFree Hosting

1. Log in to your **InfinityFree** account and open the **File Manager** (or connect via FTP using FileZilla).
2. Navigate inside your domain's **`htdocs/`** folder.
3. Upload all project files **preserving the folder structure**:
   - `index.php`
   - `process.php`
   - `style.css`
   - `script.js`
   - `assets/campus-hero.jpg`
   - `assets/pesitm-logo.jpg`
4. Ensure file permissions are standard (`644` for files, `755` for `assets/`).
5. Open your InfinityFree domain URL — the portal works immediately with **zero database setup**, **zero config edits**, and **all relative paths**.

### InfinityFree Compatibility Notes
- **No Database:** Uses PHP `$_POST`, `$_FILES`, and `$_SESSION` only.
- **Zero Disk Upload Permissions Issues:** Validated profile images are converted to in-memory `data:` URIs on `process.php` rather than written to a writable folder, avoiding permission errors and leftover user uploads on free hosting.
- **PHP `fileinfo` Safe:** Uses `getimagesize()` as primary image verification and checks `function_exists('finfo_open')` before using `fileinfo`.
- **No `localhost` URLs:** Every internal link and asset reference is strictly relative.

---

## Verified College Information Used
- **College:** PES Institute of Technology and Management (**PESITM**), Shivamogga, Karnataka, India (Est. 2007, Prerana Educational & Social Trust)
- **Status:** Autonomous Institute under Visvesvaraya Technological University (VTU), Belagavi; AICTE approved; NAAC 'A' Grade (2023–2028); NBA accredited (6 UG programs)
- **Contact:** NH 206, Sagar Road, Guddada Arakere, Kotegangoor Post, Shivamogga – 577204 | Admissions: `+91-8296317636` / `+91-9886664050` | Office: `+91-8147053063` / `+91-8147053064` | Email: `pesitmoffice@pestrust.edu.in`
- **Website:** `https://pestrust.edu.in/pesitm/`
- **Campus Photo Note:** `assets/campus-hero.jpg` is a clean, high-resolution campus photograph. Replace it anytime with your preferred high-resolution PESITM campus building photograph using the same filename.
- The **Applicant Login** modal validates input and displays a friendly demo notice explaining that no persistent database is attached in this build.
- Printing/saving to PDF from the confirmation page automatically switches to a clean A4 official acknowledgement slip letterhead.
