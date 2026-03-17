<?php
  // Optional config and captcha logic
  if (file_exists(__DIR__ . '/config/config.php')) {
      include_once __DIR__ . '/config/config.php';
  }
  if (session_status() === PHP_SESSION_NONE) {
      session_start();
  }

  if (empty($_SESSION['captcha_code'])) {
      $_SESSION['captcha_code'] = strval(mt_rand(100000, 999999));
  }
  $currentCaptchaCode = $_SESSION['captcha_code'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    
    <title>Study with ICN. Experience Europe. | ICN Europe</title>
    <link rel="icon" type="image/png" href="../ac_favicon.png">
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/slim-select/2.8.0/slimselect.min.css" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <script>
      tailwind.config = {
        theme: {
          extend: {
            fontFamily: {
              sans: ['Inter', 'system-ui', '-apple-system', 'BlinkMacSystemFont', 'Segoe UI', 'Roboto', 'sans-serif'],
            },
            colors: {
              primary: {
                50: '#111111',
                100: '#1f1f1f',
                600: '#000000', // black background
                700: '#000000',
              },
              accent: {
                500: '#ec4899', // pink accent
              },
              brandGray: '#ffffff' // main text color
            }
          }
        }
      }
    </script>    
    <style>
      .custom-footer {
        background: #000000; /* primary-600 */
        color: #fff;
        text-align: center;
        padding: 18px 24px 10px 24px;
        font-size: 12px;
        font-family: "Inter", Arial, sans-serif;
        font-weight: 500;
        letter-spacing: 0.1px;
        line-height: 1.6;
        width: 100%;
        border: none;
      }
      .custom-footer .privacy-link {
        color: #ec4899; /* accent-500 */
        text-decoration: none;
        font-size: 12px;
        margin-left: 8px;
      }
      @media (max-width: 1024px) {
        #registration-form {
          margin: 0 auto;
        }
      }
    </style>
</head>
<body class="min-h-screen bg-primary-600 text-brandGray font-sans">
    <!-- Header -->
    <header class="sticky top-0 z-30 bg-primary-600/95 shadow-sm border-b border-primary-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16">
                <!-- Left: Logo / Brand -->
                <div class="flex items-center gap-3">
                    <div class="h-10 w-10 sm:h-12 sm:w-12 flex items-center justify-center rounded-md bg-accent-500">
                        <span class="text-black font-extrabold text-lg leading-none">ICN</span>
                    </div>
                    <div>
                        <p class="text-sm sm:text-base font-bold tracking-tight text-brandGray">
                            ICN
                        </p>
                    </div>
                </div>
                <!-- Right: Nav -->
                <nav class="hidden md:flex items-center gap-6 text-sm font-medium">
                    <a href="#about" class="text-brandGray hover:text-accent-500 transition">Why choose ICN?</a>
                    <a href="#programmes" class="text-brandGray hover:text-accent-500 transition">Bachelor’s &amp; Master’s</a>
                    <a href="#campuses" class="text-brandGray hover:text-accent-500 transition">Campuses</a>
                    <a href="#how-to-join" class="text-brandGray hover:text-accent-500 transition">How to join</a>
                    <a
                        href="#registration-form"
                        class="rounded-full bg-accent-500 px-4 py-1.5 text-xs font-semibold text-black shadow-sm hover:bg-pink-500/90 transition">
                        Enquire Now
                    </a>
                </nav>
            </div>
        </div>
    </header>

    <!-- Popup Lead Form Wrapper -->
    <div id="popupFormWrapper" style="display:none; position:fixed; top:0; left:0; width:100%; height:100%; background-color:rgba(0,0,0,0.7); z-index:99999; justify-content:center; align-items:center;">
      <div id="popupContainer" style="background:#fff; padding:24px 20px; border-radius:14px; width:90%; max-width:480px; position:relative;">
        <button id="closePopup" type="button" aria-label="Close popup"
                style="position:absolute; top:10px; right:14px; font-size:22px; cursor:pointer; border:none; background:transparent;">
          &times;
        </button>
        <!-- The registration form wrapper (#fWrapper) will be moved here by js/newbase.js -->
      </div>
    </div>

    <!-- Hero + Form Section -->
    <section id="study" class="relative overflow-hidden bg-gradient-to-br from-primary-600 via-primary-600 to-primary-600">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-12 lg:py-20">
            <div class="flex flex-col lg:grid lg:grid-cols-2 gap-6 sm:gap-8 lg:gap-10">
                <!-- Registration Form - Mobile first (visible on top) -->
                <div class="order-1 lg:order-2 w-full lg:flex lg:justify-end">
                    <div class="w-full max-w-md mx-auto lg:mx-0 bg-neutral-900 rounded-2xl shadow-xl border border-neutral-700 p-5 sm:p-6 space-y-4" id="registration-form">
                        <div id="staticFormContainer">
                            <div id="fWrapper">
                                <div class="text-md font-semibold text-brandGray text-center leading-snug mb-1" id="formHeading">
                                    <b><span class="text-accent-500">Enquire Now – ICN</span></b>
                                </div>
                                <p class="text-xs text-gray-300 text-center mb-4">
                                    Take the next step towards studying in Europe. Share your details and an ICN advisor will contact you soon.
                                </p>

                                <form id="brochureForm" name="brochure" class="space-y-4">
                                    <input class="hidden" type="hidden" name="source" id="source"
                                           value="<?php if(isset($_GET['utm_source'])){ echo $source = $_GET['utm_source']; } ?>" />
                                    <input class="hidden" type="hidden" name="transaction_id" id="transaction_id"
                                           value="<?php if(isset($_GET['utm_transaction_id'])){ echo $transaction_id = $_GET['utm_transaction_id']; } ?>" />
                                    <input type="hidden" id="exam_id" value="">
                                    <input type="hidden" id="college_id" value="">
                                    <input type="hidden" id="from_source" value="3">

                                    <div>
                                        <label for="name" class="block text-xs font-medium text-white mb-1">Name <span class="text-red-500">*</span></label>
                                        <input type="text" id="name" name="name" required
                                               class="w-full rounded-md border border-gray-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-600 focus:border-blue-600"
                                               placeholder="Enter your full name">
                                    </div>
                                    <div>
    <label class="block text-xs font-medium text-white mb-1">
        Age <span class="text-red-500">*</span>
        <span class="text-gray-300">
    </label>

    <input type="number"
           name="prospect_age"
           min="1"
           max="22"
           required
           class="w-full rounded-md border border-gray-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-600 focus:border-blue-600"
           placeholder="Enter age">
</div>

                                    <div>
                                        <label for="emailAddr" class="block text-xs font-medium text-white mb-1">Email <span class="text-red-500">*</span></label>
                                        <input type="email" id="emailAddr" name="email" required
                                               class="w-full rounded-md border border-gray-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-600 focus:border-blue-600"
                                               placeholder="Enter valid email">
                                    </div>

                                    <div>
                                        <label for="mobile" class="block text-xs font-medium text-white mb-1">Mobile <span class="text-red-500">*</span></label>
                                        <input type="text" id="mobile" name="phone" maxlength="10" required
                                               class="w-full rounded-md border border-gray-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-600 focus:border-blue-600"
                                               placeholder="10‑digit mobile number">
                                    </div>

                                    <!-- <div>
                                        <label for="city" class="block text-xs font-medium text-white mb-1">Current City <span class="text-red-500">*</span></label>
                                        <select id="city" data-widget="city" name="city" required style="z-index: 99999999;"
                                                class="w-full rounded-md border border-gray-300 px-3 py-2 text-sm bg-white text-black focus:outline-none focus:ring-2 focus:ring-blue-600 focus:border-blue-600">
                                            <option value="">Select City</option>
                                            <option value="">India</option>

                                        </select>
                                    </div> -->
                                    <div>
    <label class="block text-xs font-medium text-white mb-1">
        Highest academic qualification and score? <span class="text-red-500">*</span>
    </label>

    <div class="grid grid-cols-2 gap-4">

        <!-- Qualification Dropdown -->
        <div>
            <select name="highest_qualification" required
                class="w-full rounded-md border border-gray-300 px-3 py-2 text-sm bg-white text-black focus:outline-none focus:ring-2 focus:ring-blue-600 focus:border-blue-600">

                <option value="">Select Qualification</option>
                <option value="12th Pass/A level">12th Pass/A level</option>
                <option value="Diploma/Independent courses">Diploma/Independent courses</option>
                <option value="Undergraduate/Bachelor">Undergraduate/Bachelor</option>
                <option value="Master's Degree">Master's Degree</option>
                <option value="PhD">PhD</option>
            </select>
        </div>

        <!-- Score Input -->
        <div>
            <input type="text"
                name="qualification_score"
                required
                class="w-full rounded-md border border-gray-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-600 focus:border-blue-600"
                placeholder="Score / Percentage / CGPA">
        </div>

    </div>
</div>

                                    <div>
                                        <label for="program" class="block text-xs font-medium text-white mb-1">Preferred Programme<span class="text-red-500">*</span></label>
                                        <select id="program" name="program" required style="z-index: 99999999;"
                                                class="w-full rounded-md border border-gray-300 px-3 py-2 text-sm bg-white text-black focus:outline-none focus:ring-2 focus:ring-blue-600 focus:border-blue-600">
                                            <option selected="selected" disabled value="">Select Programme &amp; Level</option>
                                            <optgroup label="Bachelors">
                                                 <option value="Bachelors in Management - Entry Year 2">Bachelors in Management - Entry Year 2</option>
                                                    <option value="Bachelor in Management - Year 3- Banque & Finance">Bachelor in Management - Year 3- Banque & Finance</option>
                                                    <option value="International Bachelor in Business Administration - Entry Year 1">International Bachelor in Business Administration - Entry Year 1</option>
                                                    <option value="Bachelor in Management - Year 3- Communication & Evenementiel">Bachelor in Management - Year 3- Communication & Evenementiel</option>
                                                    <option value="Bachelor in Management - Year 3- Luxury Goods">Bachelor in Management - Year 3- Luxury Goods</option>
                                                    <option value="Bachelor in Management - Year 3- International Business">Bachelor in Management - Year 3- International Business</option>
                                                    <option value="Bachelor in Management - Year 3- Digital Marketing">Bachelor in Management - Year 3- Digital Marketing</option>
                                                    <option value="Bachelor in Management - Year 3- Banque & Assurance">Bachelor in Management - Year 3- Banque & Assurance</option>
                                                    <option value="Bachelor in Management - Year 3- Management de I’innovation">Bachelor in Management - Year 3- Management de I’innovation</option>
                                                </optgroup>
                                                <optgroup label="Masters">
                                                    <option value="Mastere of Science en Marketing Digital et Stratégies d’Influence - Entry Year 2">Mastere of Science en Marketing Digital et Stratégies d’Influence - Entry Year 2</option>
                                                    <option value="Mastere of Science en Performance Commerciale et Relation Client Entry year 2">Mastere of Science en Performance Commerciale et Relation Client Entry year 2</option>
                                                    <option value="Master of Science Finance, Risk & Markets - Entry Year 1">Master of Science Finance, Risk & Markets - Entry Year 1</option>
                                                    <option value="Master of Science in Luxe et Design Management - Entry Year 2">Master of Science in Luxe et Design Management - Entry Year 2</option>
                                                    <option value="Master of Science in Luxe et Design Management - Entry Year 1">Master of Science in Luxe et Design Management - Entry Year 1</option>
                                                    <option value="Master of Science in Smart & Sustainable Supply Chain Management - Entry Year 1">Master of Science in Smart & Sustainable Supply Chain Management - Entry Year 1</option>
                                                    <option value="Mastere of Science en Marketing Digital et Stratégies d’Influence - Entry Year 1">Mastere of Science en Marketing Digital et Stratégies d’Influence - Entry Year 1</option>
                                                    <option value="Mastere of Science en Banque et Gestion de Patrimoine - Entry Year 2">Mastere of Science en Banque et Gestion de Patrimoine - Entry Year 2</option>
                                                    <option value="Mastere of Science en Banque et Gestion de Patrimoine - Entry Year 1">Mastere of Science en Banque et Gestion de Patrimoine - Entry Year 1</option>
                                                    <option value="Master of Science Innovative Business Models & Greentech Startup - Entry Year 1">Master of Science Innovative Business Models & Greentech Startup - Entry Year 1</option>
                                                    <option value="Mastere of Science en Finance, Risque et Marchés - Entry Year 1">Mastere of Science en Finance, Risque et Marchés - Entry Year 1</option>
                                                    <option value="Master of Science in Luxury & Design Management - Entry Year 2">Master of Science in Luxury & Design Management - Entry Year 2</option>
                                                    <option value="Mastere of Science en Performance Commerciale et Relation Client Entry Year 1">Mastere of Science en Performance Commerciale et Relation Client Entry Year 1</option>
                                                    <option value="Master of Science in Luxury & Design Management - Entry Year 1">Master of Science in Luxury & Design Management - Entry Year 1</option>
                                                    <option value="Master of Science Finance, Risk & Markets - Entry Year 2">Master of Science Finance, Risk & Markets - Entry Year 2</option>
                                                    <option value="Mastere of Science en Performance Commerciale et Relation Client - Entry Year 2">Mastere of Science en Performance Commerciale et Relation Client - Entry Year 2</option>
                                                    <option value="Master of Science Brand & Marketing Management - Entry Year 2">Master of Science Brand & Marketing Management - Entry Year 2</option>
                                                    <option value="Master of Science in Smart & Sustainable Supply Chain Management - Entry Year 2">Master of Science in Smart & Sustainable Supply Chain Management - Entry Year 2</option>
                                                    <option value="Master of Science Brand & Marketing Management - Entry Year 1">Master of Science Brand & Marketing Management - Entry Year 1</option>
                                                    <option value="Mastere of Science en Performance Commerciale et Relation Client - Entry Year 1">Mastere of Science en Performance Commerciale et Relation Client - Entry Year 1</option>
                                                    <option value="Mastere of Science en Finance, Risque et Marchés - Entry Year 2">Mastere of Science en Finance, Risque et Marchés - Entry Year 2</option>
                                                    <option value="Master of Science Innovative Business Models & Greentech Startup - Entry Year 2">Master of Science Innovative Business Models & Greentech Startup - Entry Year 2</option>
                                                </optgroup>
                                            
                                        </select>
                                    </div>
                                    <div>
                                        <label for="city" class="block text-xs font-medium text-white mb-1">Destination Place <span class="text-red-500">*</span></label>
                                        <select id="city" data-widget="city" name="city" required style="z-index: 99999999;"
                                                class="w-full rounded-md border border-gray-300 px-3 py-2 text-sm bg-white text-black focus:outline-none focus:ring-2 focus:ring-blue-600 focus:border-blue-600">
                                            <option value="">Select Destination</option>
                                            <option value="">Paris</option>
                                            <option value="">Berlin</option>
                                            <option value="">Nancy</option>

                                        </select>
                                    </div>
                                    <div>
    <label class="block text-xs font-medium text-white mb-2">
        Please specify any English proficiency test and its score? <span class="text-red-500">*</span>
    </label>

    <div class="grid grid-cols-2 gap-4">

        <!-- IELTS -->
        <div>
            <label class="block text-xs text-white mb-1">IELTS</label>
            <input type="text" name="ielts_score"
                   class="w-full rounded-md border border-gray-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-600 focus:border-blue-600"
                   placeholder="IELTS Score (0 - 9)">
        </div>

        <!-- TOEFL -->
        <div>
            <label class="block text-xs text-white mb-1">TOEFL</label>
            <input type="text" name="toefl_score"
                   class="w-full rounded-md border border-gray-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-600 focus:border-blue-600"
                   placeholder="TOEFL Score (0 - 120)">
        </div>

        <!-- PTE -->
        <div>
            <label class="block text-xs text-white mb-1">PTE</label>
            <input type="text" name="pte_score"
                   class="w-full rounded-md border border-gray-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-600 focus:border-blue-600"
                   placeholder="PTE Score (10 - 90)">
        </div>

        <!-- Duolingo -->
        <div>
            <label class="block text-xs text-white mb-1">Duolingo</label>
            <input type="text" name="duolingo_score"
                   class="w-full rounded-md border border-gray-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-600 focus:border-blue-600"
                   placeholder="Duolingo Score (10 - 160)">
        </div>

    </div>
</div>
                                    <div>
                                        <label for="intake" class="block text-xs font-medium text-white mb-1">Study Timeline<span class="text-red-500">*</span></label>
                                        <select id="intake" name="intake" required style="z-index: 99999999;"
                                                class="w-full rounded-md border border-gray-300 px-3 py-2 text-sm bg-white text-black focus:outline-none focus:ring-2 focus:ring-blue-600 focus:border-blue-600">
                                            <option selected="selected" disabled value="">When would you like to start?</option>
                                            <option value="Next possible intake">Next possible intake</option>
                                            <option value="Within 6 months">Within 6 months</option>
                                            <option value="Within 1–2 years">Within 1–2 years</option>
                                            <option value="More than 2 years">More than 2 years</option>
                                            <option value="Just exploring options">Just exploring options</option>
                                        </select>
                                    </div>





                                    <!-- CAPTCHA -->
                                    <!-- <div>
                                        <label for="captcha_code" class="block text-xs font-medium text-gray-700 mb-1">Security Code</label>
                                        <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2">
                                            <div class="relative flex items-center justify-between bg-white border border-gray-300 px-2 sm:px-3 py-2 rounded-md select-none min-w-[140px] flex-shrink-0">

                                                <div class="absolute left-2 top-1/2 -translate-y-1/2 flex items-center gap-1">
                                                    <div class="w-5 h-5 sm:w-6 sm:h-6 rounded-full bg-green-300/60"></div>
                                                    <div class="w-5 h-5 sm:w-6 sm:h-6 rounded-full bg-blue-300/60 -ml-2"></div>
                                                    <div class="w-5 h-5 sm:w-6 sm:h-6 rounded-full bg-pink-300/60 -ml-2"></div>
                                                </div>

                                                <span id="captchaDisplay" class="relative z-10 font-mono text-sm sm:text-base font-semibold tracking-widest text-black ml-7 sm:ml-8">
                                                    <?php echo htmlspecialchars($currentCaptchaCode, ENT_QUOTES, 'UTF-8'); ?>
                                                </span>

                                                <button type="button" onclick="refreshCaptcha()"
                                                        class="relative z-10 h-5 w-5 flex items-center justify-center text-gray-600 hover:text-gray-800 transition-colors ml-2">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                                                    </svg>
                                                </button>
                                            </div>
                                            <input type="text" id="captcha_code" name="captcha_code"
                                                   class="flex-1 rounded-md border border-gray-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-600 focus:border-blue-600"
                                                   placeholder="Enter code">
                                        </div>
                                    </div> -->

                                    <button type="submit" id="formsubmit"
                                            class="w-full inline-flex justify-center items-center rounded-md bg-accent-500 px-4 py-2.5 text-sm font-semibold text-black shadow-sm hover:bg-pink-500/90 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-offset-2 focus-visible:ring-accent-500 transition-colors">
                                        Submit Enquiry
                                    </button>

                                    <p class="text-[10px] text-center text-gray-400 leading-snug">
                                        By submitting this form you agree to our terms and conditions and ICN'S privacy policy.
                                    </p>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Hero copy -->
<div class="text-brandGray space-y-4 sm:space-y-6 order-2 lg:order-1 w-full">
    <div>
        <p class="inline-flex items-center gap-2 rounded-full bg-accent-500/20 px-3 sm:px-4 py-1.5 sm:py-2 text-xs font-semibold tracking-wide uppercase text-accent-500 mb-4">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M13 10V3L4 14h7v7l9-11h-7z"></path>
            </svg>
          
        </p>
        <h1 class="text-2xl sm:text-3xl lg:text-4xl xl:text-5xl font-bold leading-tight mb-3">
            Earn your <span class="text-accent-500">Bachelor’s or Master’s</span> with ICN in <span class="text-accent-500">France and Germany</span>
        </h1>
        <p class="text-sm sm:text-base lg:text-lg text-gray-200 mb-4">
            Join a triple-accredited French business school and study future-focused Bachelor’s and Master’s programmes designed for global careers.
        </p>
        <h1 class="text-base sm:text-lg font-semibold text-brandGray">
            September 2026 intake open – apply early and save up to ₹1.5 lakh with scholarship.*
        </h1>
    </div>

    <!-- Highlight Stats -->
    <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 sm:gap-4 mt-4">
        <div class="bg-neutral-900 rounded-xl p-3 sm:p-4 text-left border border-neutral-700 shadow-sm">
            <p class="text-[10px] uppercase tracking-wide text-gray-400 font-semibold">Up to</p>
            <p class="text-xl sm:text-2xl font-extrabold text-accent-500">₹50 lakh</p>
            <p class="text-[11px] sm:text-xs text-gray-300">average gross salary per year*</p>
        </div>
        <div class="bg-neutral-900 rounded-xl p-3 sm:p-4 text-left border border-neutral-700 shadow-sm">
            <p class="text-xl sm:text-2xl font-extrabold text-accent-500">91.1%</p>
            <p class="text-[11px] sm:text-xs text-gray-300">graduates employed within 4 months*</p>
        </div>
        <div class="bg-neutral-900 rounded-xl p-3 sm:p-4 text-left border border-neutral-700 shadow-sm">
            <p class="text-xl sm:text-2xl font-extrabold text-accent-500">3</p>
            <p class="text-[11px] sm:text-xs text-gray-300">campuses: Paris, Nancy &amp; Berlin</p>
        </div>
        <div class="bg-neutral-900 rounded-xl p-3 sm:p-4 text-left border border-neutral-700 shadow-sm">
            <p class="text-xl sm:text-2xl font-extrabold text-accent-500">1%</p>
            <p class="text-[11px] sm:text-xs text-gray-300">of business schools with triple accreditation</p>
        </div>
    </div>
</div>
</div>
</div>
</div>
</section>

<!-- Programme Details Modal -->
<div id="programmeDetailsModal" class="fixed inset-0 z-[100000] hidden items-center justify-center bg-black/60">
  <div class="bg-white max-w-lg w-[90%] sm:w-[480px] rounded-2xl shadow-2xl p-5 sm:p-6 relative">
    <button type="button" id="closeProgrammeDetails" aria-label="Close details"
            class="absolute top-3 right-3 text-gray-500 hover:text-gray-700 text-xl leading-none">
      &times;
    </button>
    <h3 id="programmeDetailsTitle" class="text-lg sm:text-xl font-bold text-gray-900 mb-3"></h3>
    <div id="programmeDetailsBody" class="text-sm text-gray-700 space-y-3 max-h-[60vh] overflow-y-auto"></div>
  </div>
</div>

<!-- Hidden templates for programme details -->
<script type="text/template" id="programme-bachelors-details">
  <p>
    ICN’s Bachelor-level pathways help you build a strong foundation in management, business, and international perspectives,
    preparing you for global careers or further Master’s study.
  </p>
  <p class="font-semibold text-gray-900 text-sm">Sample Bachelor’s pathways include:</p>
  <ul class="list-disc list-inside text-sm space-y-1">
    <li>Bachelor in Management – International Business</li>
    <li>Bachelor in Management – Digital Marketing</li>
    <li>Bachelor in Management – Luxury Goods and Services</li>
    <li>Bachelor in Management – Communication &amp; Events</li>
    <li>International Bachelor in Business Administration</li>
  </ul>
</script>

<script type="text/template" id="programme-masters-details">
  <p>
    ICN’s MSc programmes (Bac+5) are recognised by the French government and accredited by the Conférence des Grandes Écoles (CGE),
    giving you advanced expertise and international recognition.
  </p>
  <p class="font-semibold text-gray-900 text-sm">Sample Master’s specialisations include:</p>
  <ul class="list-disc list-inside text-sm space-y-1">
    <li>MSc in Management</li>
    <li>MSc in International Business Management</li>
    <li>MSc Brand and Marketing Management</li>
    <li>MSc Finance, Risk and Markets</li>
    <li>MSc Smart and Sustainable Supply Chain Management</li>
    <li>MSc Luxury and Design Management</li>
    <li>MSc Innovative Business Models and Greentech Startup</li>
  </ul>
</script>


















<!-- About Section -->
<section id="about" class="bg-primary-600 py-12 lg:py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <h2 class="text-2xl sm:text-3xl font-bold text-brandGray mb-4">
                Why choose ICN for your Bachelor’s or Master’s?
            </h2>
            <p class="text-base text-gray-200 max-w-3xl mx-auto">
                Study at a triple-accredited French business school with campuses in Paris, Nancy and Berlin, and gain a degree that is
                valued by employers and universities worldwide.
            </p>
        </div>

        <div class="grid md:grid-cols-2 gap-10 items-start">
            <!-- Left Column -->
            <div class="space-y-6">
                <h3 class="text-xl sm:text-2xl font-bold text-brandGray">
                    A master’s path with global opportunities
                </h3>

                <div class="space-y-4">
                    <div class="bg-neutral-900 rounded-lg p-6">
                        <h4 class="font-semibold text-brandGray mb-2">
                            Triple-accredited quality:
                        </h4>
                        <ul class="list-disc list-inside text-sm text-gray-300 space-y-1">
                            <li>AACSB, AMBA and EQUIS accreditations – held by only about 1% of business schools worldwide.</li>
                            <li>Sign of strong teaching standards, learner success and international recognition.</li>
                        </ul>
                    </div>

                    <div class="bg-neutral-900 rounded-lg p-6">
                        <h4 class="font-semibold text-brandGray mb-2">
                            Career-focused Bachelor’s and Master’s:
                        </h4>
                        <ul class="list-disc list-inside text-sm text-gray-300 space-y-1">
                            <li>Pathways in management, international business, finance, marketing, supply chain and luxury.</li>
                            <li>Curriculum aligned with global industry needs, from BCom/BBA/engineering backgrounds and beyond.</li>
                        </ul>
                    </div>

                    <div class="bg-neutral-900 rounded-lg p-6">
                        <h4 class="font-semibold text-brandGray mb-2">
                            Individualised support:
                        </h4>
                        <ul class="list-disc list-inside text-sm text-gray-300 space-y-1">
                            <li>Personal tutor model – approximately 1 professor for every 3 students.</li>
                            <li>Guidance through internships, apprenticeships (for French-speaking students) and career planning.</li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- Right Column -->
            <div class="space-y-6">
                <h3 class="text-xl sm:text-2xl font-bold text-brandGray">
                    What makes ICN the right choice for you?
                </h3>

                <p class="text-base text-gray-200">
                    ICN combines academic excellence, strong corporate partnerships and international exposure so you can build a career across Europe and beyond.
                </p>

                <div class="space-y-4">
                    <!-- Globally focused learning -->
                    <div class="flex items-start gap-4">
                        <div class="flex-shrink-0 w-12 h-12 bg-neutral-800 rounded-lg flex items-center justify-center">
                            <svg class="w-6 h-6 text-accent-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                            </svg>
                        </div>
                        <div class="flex-1">
                            <h4 class="font-semibold text-brandGray mb-1">
                                Globally recognised education
                            </h4>
                            <ul class="list-disc list-inside text-sm text-gray-300">
                                <li>Degrees recognised in many countries including the US, Canada, most of Europe, Australia and more.</li>
                                <li>Accreditations that signal quality to employers and institutions worldwide.</li>
                            </ul>
                        </div>
                    </div>

                    <!-- International student community -->
                    <div class="flex items-start gap-4">
                        <div class="flex-shrink-0 w-12 h-12 bg-neutral-800 rounded-lg flex items-center justify-center">
                            <svg class="w-6 h-6 text-accent-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                            </svg>
                        </div>
                        <div class="flex-1">
                            <h4 class="font-semibold text-brandGray mb-1">
                                International learning environment
                            </h4>
                            <ul class="list-disc list-inside text-sm text-gray-300 space-y-1">
                                <li>Campuses in Paris – La Défense, Nancy and Berlin with strong local and international networks.</li>
                                <li>Exposure to diverse cultures, languages and professional ecosystems.</li>
                            </ul>
                        </div>
                    </div>

                    <!-- Career and life in Germany -->
                    <div class="flex items-start gap-4">
                        <div class="flex-shrink-0 w-12 h-12 bg-neutral-800 rounded-lg flex items-center justify-center">
                            <svg class="w-6 h-6 text-accent-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                            </svg>
                        </div>
                        <div class="flex-1">
                            <h4 class="font-semibold text-brandGray mb-1">
                                Strong career outcomes
                            </h4>
                            <ul class="list-disc list-inside text-sm text-gray-300 space-y-1">
                                <li>Graduates placed in consulting, finance, luxury, marketing and more across Europe.</li>
                                <li>Career services to support internships, job search and networking with 150+ partner companies.</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>






    
<section id="programmes" class="bg-primary-600 py-10 sm:py-12 lg:py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-8 sm:mb-10">
            <h2 class="text-2xl sm:text-3xl font-bold text-brandGray mb-3 sm:mb-4">
                Bachelor’s and Master’s programmes
            </h2>
            <p class="text-sm sm:text-base text-gray-200 max-w-3xl mx-auto">
                Whether you are just completing school or already a graduate, ICN offers Bachelor’s and Master’s paths that match your
                academic background and career goals.
            </p>
        </div>

        <!-- Responsive Grid: split by level -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 lg:gap-8">

            <!-- Bachelor’s Programmes Card -->
            <div class="bg-neutral-900 rounded-xl shadow-sm border border-neutral-700 p-6 sm:p-8 flex flex-col h-full">
                <h3 class="text-lg sm:text-xl font-bold text-brandGray mb-3">
                    Bachelor’s programmes
                </h3>

                <div class="programme-teaser mb-3">
                    <p class="text-sm text-gray-300 mb-3">
                        Start your journey with Bachelor-level programmes that combine management fundamentals with international exposure,
                        preparing you for further study or entry into the job market.
                    </p>

                    <p class="text-xs font-semibold text-gray-400 mb-2">
                        Example areas of study:
                    </p>
                    <ul class="text-sm text-gray-300 space-y-1">
                        <li>• International business and management</li>
                        <li>• Marketing and digital communication</li>
                        <li>• Luxury goods and brand experience</li>
                        <li>• Communication, events and media</li>
                    </ul>
                </div>

                <button
                    type="button"
                    class="open-programme-details always-visible text-xs font-semibold text-accent-500 hover:underline self-start mb-3"
                    data-programme="bachelors">
                    View sample Bachelor’s specialisations
                </button>

                <button
                    type="button"
                    class="open-popup-form mt-auto w-full sm:w-auto inline-flex justify-center items-center rounded-md bg-accent-500 px-6 py-3 text-sm font-semibold text-black shadow-sm hover:bg-pink-500/90 transition-colors">
                    Enquire for Bachelor’s
                </button>
            </div>

            <!-- Master’s Programmes Card -->
            <div class="bg-neutral-900 rounded-xl shadow-sm border border-neutral-700 p-6 sm:p-8 flex flex-col h-full">
                <h3 class="text-lg sm:text-xl font-bold text-brandGray mb-3">
                    Master’s (MSc) programmes
                </h3>

                <div class="programme-teaser mb-3">
                    <p class="text-sm text-gray-300 mb-3">
                        Deepen your expertise with ICN’s MSc programmes (Bac+5) that blend advanced theory with real-world projects,
                        internships and strong industry connections.
                    </p>

                    <p class="text-xs font-semibold text-gray-400 mb-2">
                        Example areas of study:
                    </p>
                    <ul class="text-sm text-gray-300 space-y-1">
                        <li>• Finance, risk and markets</li>
                        <li>• Brand and marketing management</li>
                        <li>• Smart and sustainable supply chain management</li>
                        <li>• Luxury and design management</li>
                        <li>• International business and innovative business models</li>
                    </ul>
                </div>

                <button
                    type="button"
                    class="open-programme-details always-visible text-xs font-semibold text-accent-500 hover:underline self-start mb-3"
                    data-programme="masters">
                    View sample Master’s specialisations
                </button>

                <button
                    type="button"
                    class="open-popup-form mt-auto w-full sm:w-auto inline-flex justify-center items-center rounded-md bg-accent-500 px-6 py-3 text-sm font-semibold text-black shadow-sm hover:bg-pink-500/90 transition-colors">
                    Enquire for Master’s
                </button>
            </div>

        </div>
    </div>
</section>


<!-- Campuses Section -->
<section id="campuses" class="bg-primary-600 py-12 lg:py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid md:grid-cols-2 gap-10 lg:gap-16 items-center">
            
            <!-- Left: ICN campuses -->
            <div class="space-y-6">
                <h2 class="text-2xl sm:text-3xl lg:text-4xl font-bold text-brandGray">
                    Study across ICN campuses in France and Germany
                </h2>

                <div class="space-y-4">
                    <div class="border-l-4 border-accent-500 pl-4">
                        <p class="text-base text-gray-200">
                            Paris – La Défense: Europe’s largest business district, connecting you with major companies, events and internship opportunities.
                        </p>
                    </div>

                    <div class="border-l-4 border-accent-500 pl-4">
                        <p class="text-base text-gray-200">
                            Nancy – Artem campus: a leading student city offering a vibrant academic community and interdisciplinary learning.
                        </p>
                    </div>

                    <div class="border-l-4 border-accent-500 pl-4">
                        <p class="text-base text-gray-200">
                            Berlin – Innovation Hub: a centrally located campus giving you access to Berlin’s start-up ecosystem and international work environment.
                        </p>
                    </div>
                </div>

                <div class="pt-4 border-t border-neutral-700">
                    <h3 class="text-lg font-semibold text-brandGray mb-3">
                        Where can an ICN Bachelor’s or Master’s take you?
                    </h3>
                    <div class="flex items-start gap-3">
                        <svg class="w-6 h-6 text-accent-500 flex-shrink-0 mt-0.5" fill="none"
                            stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M5 13l4 4L19 7"></path>
                        </svg>
                        <div>
                            <p class="text-base text-gray-200">
                                ICN graduates work in luxury, consulting, finance, marketing and more, at companies across Europe and beyond,
                                benefiting from strong academic preparation and an active alumni network.
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right: Image -->
            <div class="relative">
                <div class="rounded-lg overflow-hidden shadow-lg border border-neutral-700">
                    <img src="student_pic.jpg"
                        alt="Students at ICN campuses in Europe"
                        class="w-full h-auto object-cover">
                </div>
                <div class="absolute bottom-4 left-4 right-4 bg-black/70 backdrop-blur-sm rounded-lg p-3">
                    <p class="text-xs text-gray-200 italic">
                        Experience a vibrant, international learning environment across Paris, Nancy and Berlin.
                    </p>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- How to join Section -->
<section id="how-to-join" class="bg-primary-600 py-12 lg:py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-10">
            <h2 class="text-2xl sm:text-3xl font-bold text-brandGray mb-3">
                How to join the ICN family
            </h2>
            <p class="text-sm sm:text-base text-gray-200 max-w-3xl mx-auto">
                Follow these steps to begin your Bachelor’s or Master’s journey with ICN. Our team will guide you through each stage,
                from enquiry to visa.
            </p>
        </div>

        <div class="grid md:grid-cols-4 gap-6 lg:gap-8">
            <div class="bg-neutral-900 rounded-xl shadow-sm border border-neutral-700 p-5 flex flex-col">
                <h3 class="text-sm font-semibold text-brandGray mb-2">1. Enquire &amp; submit your application</h3>
                <p class="text-xs text-gray-300 flex-1">
                    Share your details through the enquiry form on this page. An ICN advisor will help you choose the right Bachelor’s or Master’s path.
                </p>
            </div>
            <div class="bg-neutral-900 rounded-xl shadow-sm border border-neutral-700 p-5 flex flex-col">
                <h3 class="text-sm font-semibold text-brandGray mb-2">2. Complete formalities</h3>
                <p class="text-xs text-gray-300 flex-1">
                    For France, complete the Campus France process where required, and submit any supporting documents and video interview.
                </p>
            </div>
            <div class="bg-neutral-900 rounded-xl shadow-sm border border-neutral-700 p-5 flex flex-col">
                <h3 class="text-sm font-semibold text-brandGray mb-2">3. Receive your offer &amp; confirm</h3>
                <p class="text-xs text-gray-300 flex-1">
                    Once admitted, pay the initial deposit to confirm your seat and receive your final offer letter from ICN.
                </p>
            </div>
            <div class="bg-neutral-900 rounded-xl shadow-sm border border-neutral-700 p-5 flex flex-col">
                <h3 class="text-sm font-semibold text-brandGray mb-2">4. Start your visa &amp; travel planning</h3>
                <p class="text-xs text-gray-300 flex-1">
                    Begin your visa process, prepare for travel to Paris, Nancy or Berlin, and get ready to start your ICN journey.
                </p>
            </div>
        </div>

        <p class="text-[11px] text-gray-400 text-center mt-6">
            *Scholarships and outcomes mentioned are indicative and subject to specific conditions as per ICN and partner guidelines.
        </p>
    </div>
</section>


<script src="js/jquery.js"></script>
<script src="js/owl.carousel.min.js"></script>
<script src="js/jquery.easing.min.js"></script>

<script type="text/javascript">
  var otp = '<?php echo "OTP"; ?>';
  var app_key = '<?php echo API_KEY; ?>';
</script>
<script type="text/javascript" src="js/newbase.js"></script>
<script type="text/javascript" src="js/base.js"> </script>

<script src="../city-widget.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/slim-select/2.8.0/slimselect.min.js" integrity="sha512-mG8eLOuzKowvifd2czChe3LabGrcIU8naD1b9FUVe4+gzvtyzSy+5AafrHR57rHB+msrHlWsFaEYtumxkC90rg==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>

<script>
// Programme details modal behaviour
document.addEventListener("DOMContentLoaded", function () {
    var modal = document.getElementById("programmeDetailsModal");
    var titleEl = document.getElementById("programmeDetailsTitle");
    var bodyEl = document.getElementById("programmeDetailsBody");
    var closeBtn = document.getElementById("closeProgrammeDetails");

    function openProgrammeDetails(key, heading) {
        var template = document.getElementById("programme-" + key + "-details");
        if (!template || !modal || !titleEl || !bodyEl) return;
        titleEl.textContent = heading;
        bodyEl.innerHTML = template.innerHTML;
        modal.classList.remove("hidden");
        modal.classList.add("flex");
    }

    function closeProgrammeDetails() {
        if (!modal) return;
        modal.classList.add("hidden");
        modal.classList.remove("flex");
    }

    document.querySelectorAll(".open-programme-details").forEach(function (btn) {
        btn.addEventListener("click", function () {
            var key = btn.getAttribute("data-programme");
            var heading = btn.closest("div")?.querySelector("h3")?.textContent?.trim() || "Programme details";
            openProgrammeDetails(key, heading);
        });
    });

    if (closeBtn) {
        closeBtn.addEventListener("click", closeProgrammeDetails);
    }

    if (modal) {
        modal.addEventListener("click", function (e) {
            if (e.target === modal) {
                closeProgrammeDetails();
            }
        });
    }

    // Show "See more…" only when teaser content overflows a threshold (unless always-visible)
    var maxTeaserHeight = 220; // pixels
    document.querySelectorAll(".programme-teaser").forEach(function (teaser) {
        var card = teaser.closest(".bg-gradient-to-br");
        if (!card) return;
        var btn = card.querySelector(".open-programme-details");
        if (!btn) return;

        // Reset any previous restrictions
        teaser.style.maxHeight = "";
        teaser.style.overflow = "";

        var alwaysVisible = btn.classList.contains("always-visible");

        // Measure and apply clamping if needed
        if (teaser.scrollHeight > maxTeaserHeight) {
            teaser.style.maxHeight = maxTeaserHeight + "px";
            teaser.style.overflow = "hidden";
            btn.classList.remove("hidden");
        } else if (alwaysVisible) {
            btn.classList.remove("hidden");
        } else {
            btn.classList.add("hidden");
        }
    });
});

// Wait for city widget to populate the city select, then initialize SlimSelect
document.addEventListener("DOMContentLoaded", function() {
    // Initialize SlimSelect for program select
    new SlimSelect({
        select: "#program"
    });
    
    // Initialize SlimSelect for city select after it's populated
    setTimeout(function() {
        var citySelect = document.getElementById("city");
        if (citySelect && citySelect.options.length > 1) {
            console.log("City widget loaded successfully with " + citySelect.options.length + " cities");
            new SlimSelect({
                select: "#city"
            });
            // Also initialize popup city select
            new SlimSelect({
                select: "#popup_city"
            });
        } else {
            console.log("City widget may not have loaded properly - attempting fallback");
            // Fallback: manually populate with some major cities
            var fallbackCities = [
                "Mumbai", "Delhi", "Bangalore", "Hyderabad", "Chennai", 
                "Kolkata", "Pune", "Ahmedabad", "Jaipur", "Surat"
            ];
            citySelect.innerHTML = '<option value="">Select City</option>';
            fallbackCities.forEach(function(city) {
                var option = document.createElement("option");
                option.value = city;
                option.textContent = city;
                citySelect.appendChild(option);
            });
            new SlimSelect({
                select: "#city"
            });
        }
    }, 200);
});
</script>

<footer class="custom-footer">
  <div>ICN – Triple-accredited French business school</div>
  <div>
    © 2026 ICN / Global Education Group. All rights reserved.
    <a href="https://gedu.global/landing_page/icn-master-of-science/" class="privacy-link" target="_blank" rel="noopener noreferrer">Privacy Policy</a>
    <span>·</span>
    <a href="https://gedu.global/landing_page/icn-master-of-science/" class="privacy-link" target="_blank" rel="noopener noreferrer">Legal Disclosure</a>
  </div>
</footer>
</body>
</html>
