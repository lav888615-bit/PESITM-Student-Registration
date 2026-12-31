/**
 * PES Institute of Technology and Management (PESITM) — Student Registration Portal
 * GitHub Pages Static Edition (Client-side Validation, Summary View & Print)
 * Technologies: Vanilla JavaScript + jQuery
 * Note: Applications are validated and displayed in the browser only and are
 * NOT permanently stored on any server or database.
 */

(function ($) {
  'use strict';

  const TOTAL_STEPS = 4;
  const DEFAULT_TITLE = document.title;
  const DEFAULT_COLLEGE = 'PES Institute of Technology and Management (PESITM)';
  const DEFAULT_UNIVERSITY = 'Visvesvaraya Technological University (VTU), Belagavi';

  let currentStep = 1;
  let maxCompletedStep = 0;
  let selectedSkills = [];
  let photoDataUrl = '';
  let photoFileRef = null;
  let currentRefId = '';
  let toastTimer = null;

  // Initialize Lucide icons safely
  function refreshIcons() {
    if (window.lucide && typeof window.lucide.createIcons === 'function') {
      window.lucide.createIcons();
    }
  }

  // Toast helper
  function showToast(message) {
    const $toast = $('#toast');
    $('#toastText').text(message);
    $toast.addClass('show');
    clearTimeout(toastTimer);
    toastTimer = setTimeout(function () {
      $toast.removeClass('show');
    }, 3200);
  }

  // Escape HTML safely for dynamic chips
  function escapeHtml(str) {
    return String(str)
      .replace(/&/g, '&amp;')
      .replace(/</g, '&lt;')
      .replace(/>/g, '&gt;')
      .replace(/"/g, '&quot;')
      .replace(/'/g, '&#39;');
  }

  // Format bytes nicely
  function formatFileSize(bytes) {
    if (bytes < 1024) return bytes + ' B';
    if (bytes < 1024 * 1024) return (bytes / 1024).toFixed(1) + ' KB';
    return (bytes / (1024 * 1024)).toFixed(2) + ' MB';
  }

  // Clean Indian mobile digits (strip optional +91 prefix, spaces, hyphens)
  function cleanIndianMobile(raw) {
    let digits = String(raw || '').replace(/[\s\-()]/g, '');
    if (digits.startsWith('+91')) {
      digits = digits.slice(3);
    } else if (digits.length === 12 && digits.startsWith('91')) {
      digits = digits.slice(2);
    }
    return digits;
  }

  // Generate unique PESITM reference number (e.g., PESITM-2026-8F4K2P)
  function generateReferenceNumber() {
    const alphabet = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';
    let suffix = '';
    if (window.crypto && typeof window.crypto.getRandomValues === 'function') {
      const arr = new Uint32Array(6);
      window.crypto.getRandomValues(arr);
      for (let i = 0; i < 6; i++) {
        suffix += alphabet[arr[i] % alphabet.length];
      }
    } else {
      for (let i = 0; i < 6; i++) {
        suffix += alphabet[Math.floor(Math.random() * alphabet.length)];
      }
    }
    return 'PESITM-' + new Date().getFullYear() + '-' + suffix;
  }

  // Format IST submission timestamp
  function getFormattedIstTimestamp() {
    try {
      const formatted = new Intl.DateTimeFormat('en-IN', {
        timeZone: 'Asia/Kolkata',
        day: '2-digit',
        month: 'short',
        year: 'numeric',
        hour: '2-digit',
        minute: '2-digit',
        hour12: true
      }).format(new Date());
      return 'Generated on ' + formatted + ' IST';
    } catch (err) {
      return 'Generated on ' + new Date().toLocaleString() + ' IST';
    }
  }

  // Set dynamic min/max date bounds on DOB (applicant age 15–70)
  function applyDobBounds() {
    const now = new Date();
    const pad = function (n) { return String(n).padStart(2, '0'); };
    const maxDate = (now.getFullYear() - 15) + '-' + pad(now.getMonth() + 1) + '-' + pad(now.getDate());
    const minDate = (now.getFullYear() - 70) + '-' + pad(now.getMonth() + 1) + '-' + pad(now.getDate());
    $('#dob').attr('max', maxDate).attr('min', minDate);
  }

  // Field error display helpers
  function setFieldError(fieldId, message) {
    const $err = $('#err_' + fieldId);
    const $group = $err.closest('.form-group');
    if (message) {
      $err.text(message).css('display', 'inline-flex');
      $group.addClass('has-error').removeClass('has-success');
      const $input = $('#' + fieldId);
      if ($input.length) $input.attr('aria-invalid', 'true');
      return false;
    } else {
      $err.text('').hide();
      $group.removeClass('has-error');
      const $input = $('#' + fieldId);
      if ($input.length) {
        $input.attr('aria-invalid', 'false');
        const val = String($input.val() || '').trim();
        if (val.length > 0) {
          $group.addClass('has-success');
        }
      }
      return true;
    }
  }

  function showStepAlert(message) {
    const $alert = $('#stepAlert');
    $('#stepAlertText').text(message);
    $alert.addClass('show').hide().slideDown(180);
  }

  function hideStepAlert() {
    $('#stepAlert').removeClass('show').hide();
  }

  /* -------------------------------------------------------------------------
     Validation Rules (matching original PHP + JS portal rules)
     ------------------------------------------------------------------------- */
  function validateField(fieldId) {
    switch (fieldId) {
      case 'full_name': {
        const val = $('#full_name').val().trim();
        if (!val) return setFieldError(fieldId, 'Please enter your full name.');
        if (val.length < 3) return setFieldError(fieldId, 'Full name must be at least 3 characters.');
        if (!/^[A-Za-z][A-Za-z\s.'\-]{1,78}[A-Za-z.]$/.test(val)) {
          return setFieldError(fieldId, 'Name may only contain letters, spaces, dots, hyphens, and apostrophes.');
        }
        return setFieldError(fieldId, '');
      }

      case 'dob': {
        const val = $('#dob').val();
        if (!val) return setFieldError(fieldId, 'Please select your date of birth.');
        const dobDate = new Date(val + 'T00:00:00');
        if (isNaN(dobDate.getTime())) return setFieldError(fieldId, 'Enter a valid date of birth.');
        const today = new Date();
        let age = today.getFullYear() - dobDate.getFullYear();
        const mDiff = today.getMonth() - dobDate.getMonth();
        if (mDiff < 0 || (mDiff === 0 && today.getDate() < dobDate.getDate())) age--;
        if (dobDate > today) return setFieldError(fieldId, 'Date of birth cannot be in the future.');
        if (age < 15 || age > 70) return setFieldError(fieldId, 'Applicant age must be between 15 and 70 years.');
        return setFieldError(fieldId, '');
      }

      case 'gender': {
        return $('#gender').val()
          ? setFieldError(fieldId, '')
          : setFieldError(fieldId, 'Please select your gender.');
      }

      case 'email': {
        const val = $('#email').val().trim();
        if (!val) return setFieldError(fieldId, 'Please enter your email address.');
        const emailRegex = /^[A-Za-z0-9._%+\-]+@[A-Za-z0-9.\-]+\.[A-Za-z]{2,}$/;
        if (!emailRegex.test(val) || val.length > 120) {
          return setFieldError(fieldId, 'Please enter a valid email address (e.g., name@domain.com).');
        }
        return setFieldError(fieldId, '');
      }

      case 'mobile': {
        const cleaned = cleanIndianMobile($('#mobile').val());
        if (!cleaned) return setFieldError(fieldId, 'Please enter your 10-digit Indian mobile number.');
        if (!/^[6-9]\d{9}$/.test(cleaned)) {
          return setFieldError(fieldId, 'Enter a valid 10-digit Indian mobile number starting with 6, 7, 8, or 9.');
        }
        return setFieldError(fieldId, '');
      }

      case 'address': {
        const val = $('#address').val().trim();
        if (!val) return setFieldError(fieldId, 'Please enter your residential address.');
        if (val.length < 10) return setFieldError(fieldId, 'Please provide a complete address (at least 10 characters).');
        return setFieldError(fieldId, '');
      }

      case 'profile_photo': {
        const inputEl = document.getElementById('profile_photo');
        const file = (inputEl && inputEl.files && inputEl.files[0]) || photoFileRef;
        if (!file) {
          return setFieldError(fieldId, 'Please upload a passport-style profile photo.');
        }
        const allowedTypes = ['image/jpeg', 'image/png', 'image/webp'];
        const allowedExt = ['jpg', 'jpeg', 'png', 'webp'];
        const ext = (file.name.split('.').pop() || '').toLowerCase();
        if (allowedTypes.indexOf(file.type) === -1 && allowedExt.indexOf(ext) === -1) {
          return setFieldError(fieldId, 'Invalid file format. Please upload a JPG, JPEG, PNG, or WEBP image.');
        }
        if (file.size > 2 * 1024 * 1024) {
          return setFieldError(fieldId, 'File size exceeds 2 MB limit (' + formatFileSize(file.size) + ').');
        }
        return setFieldError(fieldId, '');
      }

      case 'college_name': {
        const val = $('#college_name').val().trim();
        if (!val) return setFieldError(fieldId, 'Please enter your college name.');
        if (val.length < 3) return setFieldError(fieldId, 'College name must be at least 3 characters.');
        return setFieldError(fieldId, '');
      }

      case 'university': {
        const val = $('#university').val().trim();
        if (!val) return setFieldError(fieldId, 'Please enter your university or affiliation.');
        if (val.length < 2) return setFieldError(fieldId, 'University name must be at least 2 characters.');
        return setFieldError(fieldId, '');
      }

      case 'usn': {
        const raw = $('#usn').val().trim().toUpperCase();
        $('#usn').val(raw);
        if (!raw) return setFieldError(fieldId, 'Please enter your University Seat Number (USN).');
        if (!/^[A-Z0-9]{6,16}$/.test(raw)) {
          return setFieldError(fieldId, 'USN must be 6 to 16 alphanumeric characters (no spaces or symbols).');
        }
        return setFieldError(fieldId, '');
      }

      case 'department': {
        return $('#department').val()
          ? setFieldError(fieldId, '')
          : setFieldError(fieldId, 'Please select your department.');
      }

      case 'semester': {
        return $('#semester').val()
          ? setFieldError(fieldId, '')
          : setFieldError(fieldId, 'Please select your current semester.');
      }

      case 'cgpa': {
        const raw = $('#cgpa').val().trim();
        if (!raw) {
          updateCgpaBadge(null);
          return setFieldError(fieldId, 'Please enter your CGPA.');
        }
        const num = Number(raw);
        if (isNaN(num) || num < 0 || num > 10) {
          updateCgpaBadge(null);
          return setFieldError(fieldId, 'CGPA must be a valid number between 0.00 and 10.00.');
        }
        if (!/^\d{1,2}(\.\d{1,2})?$/.test(raw)) {
          updateCgpaBadge(null);
          return setFieldError(fieldId, 'Use up to 2 decimal places (e.g., 8.65).');
        }
        updateCgpaBadge(num);
        return setFieldError(fieldId, '');
      }

      case 'passing_year': {
        return $('#passing_year').val()
          ? setFieldError(fieldId, '')
          : setFieldError(fieldId, 'Please select your expected or passing year.');
      }

      case 'skills': {
        if (selectedSkills.length === 0) {
          return setFieldError(fieldId, 'Please add at least one technical skill.');
        }
        return setFieldError(fieldId, '');
      }

      case 'course_interested': {
        return $('#course_interested').val()
          ? setFieldError(fieldId, '')
          : setFieldError(fieldId, 'Please select the course or track you are interested in.');
      }

      case 'certifications': {
        const val = $('#certifications').val();
        if (val.length > 400) {
          return setFieldError(fieldId, 'Certifications text cannot exceed 400 characters.');
        }
        return setFieldError(fieldId, '');
      }

      case 'career_interests': {
        const checkedCount = $('input[name="career_interests[]"]:checked').length;
        if (checkedCount === 0) {
          return setFieldError(fieldId, 'Please select at least one career interest.');
        }
        return setFieldError(fieldId, '');
      }

      case 'declaration': {
        const isChecked = $('#declaration').is(':checked');
        const $box = $('#declarationBox');
        const $err = $('#err_declaration');
        if (!isChecked) {
          $box.addClass('has-error').removeClass('checked');
          $err.text('Please confirm the applicant declaration to submit your application.').css('display', 'inline-flex');
          return false;
        }
        $box.removeClass('has-error').addClass('checked');
        $err.text('').hide();
        return true;
      }

      default:
        return true;
    }
  }

  function classifyCgpa(score) {
    if (score >= 7.5) return { label: 'Distinction', cls: 'distinction' };
    if (score >= 6.0) return { label: 'First Class', cls: 'first-class' };
    return { label: 'Pass Class', cls: 'standard' };
  }

  function updateCgpaBadge(score) {
    const $badge = $('#cgpaBadge');
    $badge.removeClass('show distinction first-class standard');
    if (score === null || isNaN(score)) return;
    const info = classifyCgpa(score);
    $badge.text(info.label).addClass('show ' + info.cls);
  }

  const STEP_FIELDS = {
    1: ['full_name', 'dob', 'gender', 'email', 'mobile', 'address', 'profile_photo'],
    2: ['college_name', 'university', 'usn', 'department', 'semester', 'cgpa', 'passing_year'],
    3: ['skills', 'course_interested', 'certifications', 'career_interests'],
    4: ['declaration']
  };

  function validateStep(stepNumber) {
    const fields = STEP_FIELDS[stepNumber] || [];
    let firstInvalid = null;
    let allValid = true;

    fields.forEach(function (fieldId) {
      const ok = validateField(fieldId);
      if (!ok) {
        allValid = false;
        if (!firstInvalid) firstInvalid = fieldId;
      }
    });

    if (!allValid && firstInvalid) {
      showStepAlert('Please review and complete the highlighted fields in this step before proceeding.');
      const $target = firstInvalid === 'profile_photo'
        ? $('#photoDropzone')
        : firstInvalid === 'skills'
          ? $('#skillInput')
          : firstInvalid === 'career_interests'
            ? $('#career_0')
            : $('#' + firstInvalid);

      if ($target.length) {
        $('html, body').animate({ scrollTop: Math.max($target.offset().top - 140, 0) }, 260);
        setTimeout(function () { $target.trigger('focus'); }, 280);
      }
    } else {
      hideStepAlert();
    }

    return allValid;
  }

  /* -------------------------------------------------------------------------
     Skills Chip / Tag Builder
     ------------------------------------------------------------------------- */
  function syncSkills() {
    $('#skills').val(selectedSkills.join(', '));
    const $container = $('#skillChips').empty();

    selectedSkills.forEach(function (skill, idx) {
      const $chip = $(
        '<span class="skill-chip">' +
          '<span>' + escapeHtml(skill) + '</span>' +
          '<button type="button" class="skill-chip-remove" data-index="' + idx + '" aria-label="Remove ' + escapeHtml(skill) + '">&times;</button>' +
        '</span>'
      );
      $container.append($chip);
    });

    $('.skill-suggest-btn').each(function () {
      const s = String($(this).data('skill')).toLowerCase();
      const exists = selectedSkills.some(function (item) {
        return item.toLowerCase() === s;
      });
      $(this).toggleClass('selected', exists);
    });

    if (selectedSkills.length > 0) {
      validateField('skills');
    }
  }

  function addSkill(raw) {
    const clean = String(raw || '').replace(/,/g, '').trim();
    if (!clean) return;
    if (selectedSkills.length >= 20) {
      showToast('Maximum 20 technical skills can be added.');
      return;
    }
    const exists = selectedSkills.some(function (s) {
      return s.toLowerCase() === clean.toLowerCase();
    });
    if (!exists) {
      selectedSkills.push(clean);
      syncSkills();
    }
  }

  /* -------------------------------------------------------------------------
     Profile Photo Upload & Live Preview
     ------------------------------------------------------------------------- */
  function resetPhotoUI() {
    photoDataUrl = '';
    photoFileRef = null;
    $('#profile_photo').val('');
    $('#photoPreview').html('<i data-lucide="camera"></i>');
    $('#uploadTitle').text('Click to upload or drag & drop your photo');
    $('#uploadMeta').text('Accepted formats: JPG, JPEG, PNG, WEBP. Maximum file size: 2 MB.');
    $('#uploadFileStatus').removeClass('show');
    $('#removePhotoBtn').hide();
    refreshIcons();
  }

  function handlePhotoSelected(file) {
    if (!file) return;

    const allowedTypes = ['image/jpeg', 'image/png', 'image/webp'];
    const allowedExt = ['jpg', 'jpeg', 'png', 'webp'];
    const ext = (file.name.split('.').pop() || '').toLowerCase();

    if (allowedTypes.indexOf(file.type) === -1 && allowedExt.indexOf(ext) === -1) {
      resetPhotoUI();
      setFieldError('profile_photo', 'Invalid file format. Please upload a JPG, JPEG, PNG, or WEBP image.');
      return;
    }

    if (file.size > 2 * 1024 * 1024) {
      resetPhotoUI();
      setFieldError('profile_photo', 'File exceeds the 2 MB limit (' + formatFileSize(file.size) + '). Please choose a smaller image.');
      return;
    }

    photoFileRef = file;
    const reader = new FileReader();
    reader.onload = function (ev) {
      photoDataUrl = ev.target.result;
      $('#photoPreview').html('<img src="' + photoDataUrl + '" alt="Selected applicant profile preview">');
      $('#uploadTitle').text('Profile photo ready');
      $('#uploadMeta').text('Click "Choose File" to replace this photo if needed.');
      $('#uploadFileName').text(file.name + ' (' + formatFileSize(file.size) + ')');
      $('#uploadFileStatus').addClass('show');
      $('#removePhotoBtn').show();
      setFieldError('profile_photo', '');
      refreshIcons();
    };
    reader.readAsDataURL(file);
  }

  /* -------------------------------------------------------------------------
     Format Date helper
     ------------------------------------------------------------------------- */
  function formatDobDisplay(dobVal) {
    if (!dobVal) return '—';
    const d = new Date(dobVal + 'T00:00:00');
    return isNaN(d.getTime())
      ? dobVal
      : d.toLocaleDateString('en-IN', { day: '2-digit', month: 'short', year: 'numeric' });
  }

  /* -------------------------------------------------------------------------
     Populate Step 4 Review Summary
     ------------------------------------------------------------------------- */
  function populateReviewSummary() {
    if (photoDataUrl) {
      $('#rev_photo_box').html('<img src="' + photoDataUrl + '" alt="Applicant profile photo preview">');
    } else {
      $('#rev_photo_box').html('<i data-lucide="user"></i>');
    }

    $('#rev_full_name').text($('#full_name').val().trim() || '—');
    $('#rev_dob').text(formatDobDisplay($('#dob').val()));
    $('#rev_gender').text($('#gender').val() || '—');
    const mobileClean = cleanIndianMobile($('#mobile').val());
    $('#rev_mobile').text(mobileClean ? '+91 ' + mobileClean : '—');
    $('#rev_email').text($('#email').val().trim() || '—');
    $('#rev_address').text($('#address').val().trim() || '—');

    $('#rev_college_name').text($('#college_name').val().trim() || '—');
    $('#rev_university').text($('#university').val().trim() || '—');
    $('#rev_usn').text($('#usn').val().trim().toUpperCase() || '—');
    $('#rev_department').text($('#department').val() || '—');
    $('#rev_semester').text($('#semester').val() || '—');
    const cgpaVal = $('#cgpa').val().trim();
    $('#rev_cgpa').text(cgpaVal ? Number(cgpaVal).toFixed(2) + ' / 10.00' : '—');
    $('#rev_passing_year').text($('#passing_year').val() || '—');

    $('#rev_course_interested').text($('#course_interested').val() || '—');

    const $revSkills = $('#rev_skills').empty();
    if (selectedSkills.length > 0) {
      selectedSkills.forEach(function (skill) {
        $revSkills.append($('<span class="tag-pill tag-pill-blue"></span>').text(skill));
      });
    } else {
      $revSkills.text('—');
    }

    const $revCareers = $('#rev_career_interests').empty();
    const careers = $('input[name="career_interests[]"]:checked').map(function () {
      return $(this).val();
    }).get();
    if (careers.length > 0) {
      careers.forEach(function (c) {
        $revCareers.append($('<span class="tag-pill"></span>').text(c));
      });
    } else {
      $revCareers.text('—');
    }

    const certs = $('#certifications').val().trim();
    $('#rev_certifications').text(certs || 'None listed');

    refreshIcons();
  }

  /* -------------------------------------------------------------------------
     Render Confirmation View (Client-side equivalent of process.php)
     ------------------------------------------------------------------------- */
  function showConfirmationView() {
    currentRefId = generateReferenceNumber();

    const fullName = $('#full_name').val().trim();
    const dobFormatted = formatDobDisplay($('#dob').val());
    const gender = $('#gender').val();
    const email = $('#email').val().trim();
    const mobile = '+91 ' + cleanIndianMobile($('#mobile').val());
    const address = $('#address').val().trim();
    const collegeName = $('#college_name').val().trim();
    const university = $('#university').val().trim();
    const usn = $('#usn').val().trim().toUpperCase();
    const department = $('#department').val();
    const semester = $('#semester').val();
    const cgpaNum = Number($('#cgpa').val().trim());
    const cgpaFormatted = cgpaNum.toFixed(2) + ' / 10.00';
    const cgpaMeta = classifyCgpa(cgpaNum);
    const passingYear = $('#passing_year').val();
    const course = $('#course_interested').val();
    const certifications = $('#certifications').val().trim() || 'None listed';
    const careers = $('input[name="career_interests[]"]:checked').map(function () {
      return $(this).val();
    }).get();

    // Populate banner & letterhead
    $('#referenceNumberText').text(currentRefId);
    $('#printRefNumber').text(currentRefId);
    $('#conf_timeline_ref').text(currentRefId);
    $('#conf_greeting_name').text(fullName);
    $('#conf_submitted_at').text(getFormattedIstTimestamp());

    // Populate profile header
    if (photoDataUrl) {
      const $img = $('<img>').attr('src', photoDataUrl).attr('alt', 'Applicant photo of ' + fullName);
      $('#conf_avatar').empty().append($img);
    } else {
      $('#conf_avatar').html('<i data-lucide="user"></i>');
    }
    $('#conf_hero_name').text(fullName);
    $('#conf_hero_sub').text(usn + ' • ' + department);
    $('#conf_hero_email').text(email);
    $('#conf_hero_mobile').text(mobile);
    $('#conf_hero_course').text(course);

    // Populate detail cards (strictly via .text() for XSS safety)
    $('#conf_full_name').text(fullName);
    $('#conf_dob').text(dobFormatted);
    $('#conf_gender').text(gender);
    $('#conf_mobile').text(mobile);
    $('#conf_email').text(email);
    $('#conf_address').text(address);

    $('#conf_college_name').text(collegeName);
    $('#conf_university').text(university);
    $('#conf_usn').text(usn);
    $('#conf_passing_year').text(passingYear);
    $('#conf_semester').text(semester);
    $('#conf_cgpa').text(cgpaFormatted);
    $('#conf_cgpa_badge')
      .removeClass('distinction first-class standard')
      .addClass('show ' + cgpaMeta.cls)
      .text(cgpaMeta.label);

    $('#conf_course_interested').text(course);
    $('#conf_certifications').text(certifications);

    const $confSkills = $('#conf_skills').empty();
    selectedSkills.forEach(function (skill) {
      $confSkills.append($('<span class="tag-pill tag-pill-blue"></span>').text(skill));
    });

    const $confCareers = $('#conf_career_interests').empty();
    careers.forEach(function (career) {
      $confCareers.append($('<span class="tag-pill"></span>').text(career));
    });

    // Switch views cleanly
    $('#landingView').addClass('is-hidden').hide();
    $('#confirmationView').addClass('is-visible').fadeIn(240);
    $('#navActionsLanding').hide();
    $('#navActionsConfirm').css('display', 'flex');
    document.title = 'Application Submitted | ' + currentRefId + ' — PESITM';

    refreshIcons();
    window.scrollTo({ top: 0, behavior: 'smooth' });

    // Re-enable submit button in case user returns to start a new form
    $('#submitBtn').prop('disabled', false).html('<i data-lucide="send"></i><span>Submit Application</span>');
    refreshIcons();
  }

  function showLandingView(scrollTarget) {
    $('#confirmationView').removeClass('is-visible').hide();
    $('#landingView').removeClass('is-hidden').show();
    $('#navActionsConfirm').hide();
    $('#navActionsLanding').css('display', 'flex');
    document.title = DEFAULT_TITLE;
    refreshIcons();

    if (scrollTarget) {
      const $el = $(scrollTarget);
      if ($el.length) {
        $('html, body').animate({ scrollTop: Math.max($el.offset().top - 80, 0) }, 260);
      }
    } else {
      window.scrollTo({ top: 0, behavior: 'smooth' });
    }
  }

  function resetPortalForm() {
    document.getElementById('registrationForm').reset();
    $('#college_name').val(DEFAULT_COLLEGE);
    $('#university').val(DEFAULT_UNIVERSITY);
    selectedSkills = [];
    syncSkills();
    resetPhotoUI();
    updateCgpaBadge(null);
    $('.form-group').removeClass('has-error has-success');
    $('.field-error').text('').hide();
    $('#declarationBox').removeClass('has-error checked');
    hideStepAlert();
    maxCompletedStep = 0;
    currentRefId = '';
    goToStep(1, false);
  }

  /* -------------------------------------------------------------------------
     Step Transition & Progress Bar Update
     ------------------------------------------------------------------------- */
  function goToStep(stepNumber, scrollToTop) {
    if (stepNumber < 1 || stepNumber > TOTAL_STEPS) return;
    currentStep = stepNumber;
    hideStepAlert();

    $('.form-step').removeClass('active').hide();
    const $targetStep = $('.form-step[data-step="' + currentStep + '"]');
    $targetStep.fadeIn(220).addClass('active');

    if (currentStep === 4) {
      populateReviewSummary();
    }

    $('.stepper-item').each(function () {
      const s = Number($(this).data('step'));
      const $circle = $(this).find('.stepper-circle');
      $(this).removeClass('is-active is-completed').attr('aria-selected', 'false');

      if (s === currentStep) {
        $(this).addClass('is-active').attr('aria-selected', 'true');
        $circle.text(s);
      } else if (s < currentStep || s <= maxCompletedStep) {
        $(this).addClass('is-completed');
        $circle.html('<i data-lucide="check"></i>');
      } else {
        $circle.text(s);
      }
    });

    const pct = Math.round((currentStep / TOTAL_STEPS) * 100);
    $('#progressFill').css('width', pct + '%').toggleClass('is-complete', currentStep === TOTAL_STEPS);
    $('#topProgressLine').css('width', pct + '%');
    $('#progressPercent').text(pct + '%');
    $('#stepCounterBadge').text('Step ' + currentStep + ' of ' + TOTAL_STEPS);

    $('#prevBtn').toggle(currentStep > 1);
    $('#nextBtn').toggle(currentStep < TOTAL_STEPS);
    $('#submitBtn').toggle(currentStep === TOTAL_STEPS);

    refreshIcons();

    if (scrollToTop !== false) {
      const topPos = $('#portalShell').offset().top - 92;
      $('html, body').animate({ scrollTop: Math.max(topPos, 0) }, 300);
    }
  }

  /* -------------------------------------------------------------------------
     Modal Controls (Applicant Login)
     ------------------------------------------------------------------------- */
  function openLoginModal() {
    $('#loginNotice').removeClass('show').text('');
    $('#loginModal').addClass('open').attr('aria-hidden', 'false');
    $('body').css('overflow', 'hidden');
    setTimeout(function () { $('#login_ref').trigger('focus'); }, 120);
  }

  function closeLoginModal() {
    $('#loginModal').removeClass('open').attr('aria-hidden', 'true');
    $('body').css('overflow', '');
  }

  /* -------------------------------------------------------------------------
     Clipboard Helper
     ------------------------------------------------------------------------- */
  function copyReferenceId(refId, btnEl) {
    if (!refId) return;
    const onCopied = function () {
      if (btnEl) {
        const orig = btnEl.innerHTML;
        btnEl.innerHTML = '<i data-lucide="check"></i><span>Copied!</span>';
        refreshIcons();
        setTimeout(function () {
          btnEl.innerHTML = orig;
          refreshIcons();
        }, 2000);
      }
      showToast('Reference ID ' + refId + ' copied to clipboard.');
    };

    if (navigator.clipboard && navigator.clipboard.writeText) {
      navigator.clipboard.writeText(refId).then(onCopied).catch(function () {
        fallbackCopy(refId, onCopied);
      });
    } else {
      fallbackCopy(refId, onCopied);
    }
  }

  function fallbackCopy(text, cb) {
    const temp = document.createElement('textarea');
    temp.value = text;
    temp.style.position = 'fixed';
    temp.style.opacity = '0';
    document.body.appendChild(temp);
    temp.select();
    try {
      document.execCommand('copy');
      cb();
    } catch (err) {
      showToast('Copy Reference ID manually: ' + text);
    }
    document.body.removeChild(temp);
  }

  /* -------------------------------------------------------------------------
     DOM Ready Initialization
     ------------------------------------------------------------------------- */
  $(function () {
    applyDobBounds();
    $('#footerYear').text(new Date().getFullYear());
    refreshIcons();

    // Navbar scroll elevation
    $(window).on('scroll', function () {
      $('#siteHeader').toggleClass('scrolled', $(this).scrollTop() > 14);
    });

    // Active nav link highlight on scroll (only while landing view is visible)
    const navSections = ['home', 'about', 'registration', 'contact'];
    $(window).on('scroll', function () {
      if ($('#landingView').hasClass('is-hidden')) return;
      const scrollPos = $(this).scrollTop() + 140;
      let activeId = 'home';
      navSections.forEach(function (id) {
        const $el = $('#' + id);
        if ($el.length && $el.offset().top <= scrollPos) {
          activeId = id;
        }
      });
      $('.nav-links .nav-link').removeClass('active');
      $('.nav-links .nav-link[href="#' + activeId + '"]').addClass('active');
    });

    // Navigation back from confirmation view to any landing section
    $(document).on('click', '.nav-to-landing', function (e) {
      const target = $(this).data('target') || $(this).attr('href');
      if ($('#confirmationView').hasClass('is-visible')) {
        e.preventDefault();
        showLandingView(target);
      }
    });

    $(document).on('click', '.js-return-home', function () {
      showLandingView('#home');
    });

    // Mobile menu toggle
    $('#navToggle').on('click', function () {
      const $menu = $('#mobileMenu');
      const isOpen = $menu.is(':visible');
      $menu.slideToggle(200).attr('aria-hidden', isOpen ? 'true' : 'false');
      $(this).attr('aria-expanded', isOpen ? 'false' : 'true');
    });

    $('#mobileMenu .nav-link, .mobile-apply-link').on('click', function () {
      $('#mobileMenu').slideUp(160).attr('aria-hidden', 'true');
      $('#navToggle').attr('aria-expanded', 'false');
    });

    // Login modal triggers
    $('#openLoginBtn, #openLoginBtnMobile, #footerLoginBtn').on('click', function () {
      $('#mobileMenu').slideUp(120);
      openLoginModal();
    });

    $('#closeLoginModal, #modalStartApp').on('click', closeLoginModal);

    $('#loginModal').on('click', function (e) {
      if (e.target === this) closeLoginModal();
    });

    $(document).on('keydown', function (e) {
      if (e.key === 'Escape' && $('#loginModal').hasClass('open')) {
        closeLoginModal();
      }
    });

    // Login form validation demo
    $('#loginForm').on('submit', function (e) {
      e.preventDefault();
      const ref = $('#login_ref').val().trim();
      const pass = $('#login_pass').val().trim();
      let valid = true;

      if (!ref) {
        $('#err_login_ref').text('Enter your registered email or reference ID.').css('display', 'inline-flex');
        $('#login_ref').closest('.form-group').addClass('has-error');
        valid = false;
      } else {
        $('#err_login_ref').hide();
        $('#login_ref').closest('.form-group').removeClass('has-error');
      }

      if (!pass) {
        $('#err_login_pass').text('Enter your portal password or date of birth.').css('display', 'inline-flex');
        $('#login_pass').closest('.form-group').addClass('has-error');
        valid = false;
      } else {
        $('#err_login_pass').hide();
        $('#login_pass').closest('.form-group').removeClass('has-error');
      }

      if (valid) {
        $('#loginNotice')
          .text('Demo Mode: This GitHub Pages static edition has no connected database or server storage. Submit the registration form to generate a printable browser summary.')
          .addClass('show');
      }
    });

    // Confirmation page buttons
    $('#copyRefBtn').on('click', function () {
      copyReferenceId(currentRefId, this);
    });

    $('#printAppBtn').on('click', function () {
      window.print();
    });

    $('#newAppBtn').on('click', function () {
      resetPortalForm();
      showLandingView('#registration');
    });

    // Next / Previous step buttons
    $('#nextBtn').on('click', function () {
      if (validateStep(currentStep)) {
        if (currentStep > maxCompletedStep) maxCompletedStep = currentStep;
        goToStep(currentStep + 1, true);
      }
    });

    $('#prevBtn').on('click', function () {
      goToStep(currentStep - 1, true);
    });

    // Clickable completed steps in progress bar
    $('.stepper-item').on('click', function () {
      const target = Number($(this).data('step'));
      if (target < currentStep || target <= maxCompletedStep) {
        goToStep(target, true);
      } else if (target === currentStep + 1 && validateStep(currentStep)) {
        if (currentStep > maxCompletedStep) maxCompletedStep = currentStep;
        goToStep(target, true);
      }
    });

    // Edit buttons on Step 4 Review cards
    $(document).on('click', '.review-edit-btn', function () {
      const targetStep = Number($(this).data('goto-step'));
      goToStep(targetStep, true);
    });

    // Real-time blur/change validation
    const liveFields = [
      'full_name', 'dob', 'gender', 'email', 'mobile', 'address',
      'college_name', 'university', 'usn', 'department', 'semester',
      'cgpa', 'passing_year', 'course_interested', 'certifications'
    ];
    liveFields.forEach(function (id) {
      $('#' + id).on('blur change', function () {
        validateField(id);
      });
    });

    // Clear error state immediately when user types
    $('#full_name, #email, #mobile, #address, #college_name, #university, #usn, #cgpa, #certifications').on('input', function () {
      const id = $(this).attr('id');
      if (id === 'cgpa') {
        const raw = $(this).val().trim();
        const num = Number(raw);
        if (raw && !isNaN(num) && num >= 0 && num <= 10) {
          updateCgpaBadge(num);
        } else {
          updateCgpaBadge(null);
        }
      }
      if ($(this).closest('.form-group').hasClass('has-error')) {
        validateField(id);
      }
    });

    $('input[name="career_interests[]"]').on('change', function () {
      validateField('career_interests');
    });

    $('#declaration').on('change', function () {
      validateField('declaration');
    });

    // Skills tag builder interactions
    $('#skillsBox').on('click', function (e) {
      if (e.target === this || e.target.id === 'skillChips') {
        $('#skillInput').trigger('focus');
      }
    });

    $('#skillInput').on('keydown', function (e) {
      if (e.key === 'Enter' || e.key === ',') {
        e.preventDefault();
        addSkill($(this).val());
        $(this).val('');
      } else if (e.key === 'Backspace' && $(this).val() === '' && selectedSkills.length > 0) {
        selectedSkills.pop();
        syncSkills();
      }
    });

    $('#skillInput').on('blur', function () {
      const pending = $(this).val().trim();
      if (pending) {
        addSkill(pending);
        $(this).val('');
      }
    });

    $(document).on('click', '.skill-chip-remove', function () {
      const idx = Number($(this).data('index'));
      selectedSkills.splice(idx, 1);
      syncSkills();
    });

    $('.skill-suggest-btn').on('click', function () {
      addSkill($(this).data('skill'));
    });

    // Profile photo upload interactions
    $('#choosePhotoBtn').on('click', function (e) {
      e.stopPropagation();
      $('#profile_photo').trigger('click');
    });

    $('#removePhotoBtn').on('click', function (e) {
      e.stopPropagation();
      resetPhotoUI();
      setFieldError('profile_photo', 'Please upload a passport-style profile photo.');
    });

    $('#photoDropzone').on('click', function () {
      $('#profile_photo').trigger('click');
    }).on('keydown', function (e) {
      if (e.key === 'Enter' || e.key === ' ') {
        e.preventDefault();
        $('#profile_photo').trigger('click');
      }
    });

    $('#photoDropzone').on('dragover dragenter', function (e) {
      e.preventDefault();
      e.stopPropagation();
      $(this).addClass('dragover');
    }).on('dragleave dragend drop', function (e) {
      e.preventDefault();
      e.stopPropagation();
      $(this).removeClass('dragover');
    }).on('drop', function (e) {
      const dt = e.originalEvent.dataTransfer;
      if (dt && dt.files && dt.files[0]) {
        const file = dt.files[0];
        try {
          const transfer = new DataTransfer();
          transfer.items.add(file);
          document.getElementById('profile_photo').files = transfer.files;
        } catch (err) {
          // Fallback if browser disallows DataTransfer mutation
        }
        handlePhotoSelected(file);
      }
    });

    $('#profile_photo').on('change', function () {
      if (this.files && this.files[0]) {
        handlePhotoSelected(this.files[0]);
      }
    });

    // Final form submission handler (client-side validation + confirmation view)
    $('#registrationForm').on('submit', function (e) {
      e.preventDefault();

      const leftoverSkill = $('#skillInput').val().trim();
      if (leftoverSkill) {
        addSkill(leftoverSkill);
        $('#skillInput').val('');
      }

      for (let step = 1; step <= TOTAL_STEPS; step++) {
        if (!validateStep(step)) {
          if (step !== currentStep) {
            goToStep(step, true);
            validateStep(step);
          }
          return false;
        }
      }

      const $btn = $('#submitBtn');
      $btn.prop('disabled', true).html('<span class="btn-spinner" aria-hidden="true"></span><span>Generating Summary...</span>');

      setTimeout(function () {
        showConfirmationView();
        showToast('Application validated! Use Download / Print to save a PDF copy.');
      }, 380);

      return false;
    });
  });

})(jQuery);
