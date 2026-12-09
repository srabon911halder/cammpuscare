<!DOCTYPE html>
<html lang="en" data-theme="light">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>CampusCare — Smart Campus Complaint Management System</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"/>
  <link rel="stylesheet" href="{{ asset('public\css\stylesheet.css') }}" />
</head>
<body class="cc-body">
  <!-- Top Navigation -->
  <header class="cc-public-nav">
    <div class="cc-public-nav-inner">
      <a href="{{ url('/') }}" class="cc-brand-mark" style="color: var(--cc-text-primary);">
        <span class="cc-brand-badge">CC</span>
        <span>
          CampusCare
          <span class="cc-brand-sub" style="color: var(--cc-royal);">Smart Campus Portal</span>
        </span>
      </a>

      <nav class="cc-public-links" aria-label="Primary Navigation">
        <a href="#workflow" class="cc-public-link">How It Works</a>
        <a href="#categories" class="cc-public-link">Categories</a>
        <a href="#roles" class="cc-public-link">Portals</a>
        <a href="#faq" class="cc-public-link">FAQ</a>
        @if (Route::has('preview.dashboard'))
          <a href="{{ route('preview.dashboard') }}" class="cc-public-link">Live Demo</a>
        @endif
      </nav>

      <div class="d-flex align-items-center gap-2">
        @auth
          <a href="{{ url('/dashboard') }}" class="cc-btn cc-btn-primary cc-btn-sm">
            My Dashboard
          </a>
        @else
          @if (Route::has('login'))
            <a href="{{ route('login') }}" class="cc-btn cc-btn-outline cc-btn-sm">
              Log In
            </a>
          @endif
          @if (Route::has('register'))
            <a href="{{ route('register') }}" class="cc-btn cc-btn-primary cc-btn-sm">
              Register
            </a>
          @endif
        @endauth

        <button
          type="button"
          class="cc-icon-btn cc-mobile-toggle"
          id="mobileNavToggle"
          aria-label="Toggle Menu"
          aria-expanded="false"
        >
          ☰
        </button>
      </div>
    </div>

    <!-- Mobile Navigation Drawer -->
    <div class="cc-mobile-drawer" id="mobileNavDrawer">
      <a href="#workflow" class="cc-public-link mobile-nav-item">How It Works</a>
      <a href="#categories" class="cc-public-link mobile-nav-item">Maintenance Categories</a>
      <a href="#roles" class="cc-public-link mobile-nav-item">User Portals</a>
      <a href="#faq" class="cc-public-link mobile-nav-item">Frequently Asked Questions</a>
      @if (Route::has('preview.dashboard'))
        <a href="{{ route('preview.dashboard') }}" class="cc-public-link mobile-nav-item">Live Dashboard Preview</a>
      @endif
    </div>
  </header>

  <!-- Hero Section -->
  <section class="cc-hero">
    <div class="cc-hero-inner">
      <div class="row align-items-center g-4">
        <div class="col-lg-7">
          <span class="cc-hero-pill">
            🏛️ University Maintenance &amp; Facility Operations
          </span>
          <h1 class="cc-hero-title">
            Report Campus Issues. Track Every Repair in Real Time.
          </h1>
          <p class="cc-hero-subtitle">
            CampusCare connects students, estate administrators, and maintenance technicians on one transparent platform—from classroom projectors and electrical faults to hall plumbing.
          </p>

          <div class="d-flex flex-wrap gap-2">
            @auth
              <a href="{{ url('/dashboard') }}" class="cc-btn cc-btn-primary px-4 py-2">
                Open My Dashboard
              </a>
            @else
              @if (Route::has('register'))
                <a href="{{ route('register') }}" class="cc-btn cc-btn-primary px-4 py-2">
                  Submit a Complaint
                </a>
              @endif
              @if (Route::has('preview.dashboard'))
                <a
                  href="{{ route('preview.dashboard') }}"
                  class="cc-btn px-4 py-2"
                  style="background: rgba(255,255,255,0.14); color: #ffffff; border: 1px solid rgba(255,255,255,0.28);"
                >
                  Explore Live Dashboard
                </a>
              @endif
            @endauth
          </div>

          <div class="cc-hero-metrics">
            <div>
              <div class="cc-hero-metric-value">6 Stages</div>
              <div class="cc-hero-metric-label">Audit trail from Pending to Closed</div>
            </div>
            <div>
              <div class="cc-hero-metric-value">3 Portals</div>
              <div class="cc-hero-metric-label">Student, Admin &amp; Maintenance Staff</div>
            </div>
            <div>
              <div class="cc-hero-metric-value">Photo Proof</div>
              <div class="cc-hero-metric-label">Before &amp; after repair verification</div>
            </div>
          </div>
        </div>

        <!-- Interactive Tracking Preview Card -->
        <div class="col-lg-5">
          <div class="cc-hero-preview">
            <div class="d-flex align-items-center justify-content-between mb-2">
              <div>
                <div class="fw-bold" style="font-size: 1.02rem;">Quick Complaint Tracker</div>
                <small style="color: var(--cc-text-muted);">Click a sample code or enter your own</small>
              </div>
              <span class="cc-badge cc-badge-in_progress" id="heroTrackBadge">In Progress</span>
            </div>

            <!-- One-click Sample Code Chips -->
            <div class="cc-code-chips" id="sampleCodeChips">
              <button type="button" class="cc-code-chip" data-sample-code="CMP-2026-1001">CMP-2026-1001</button>
              <button type="button" class="cc-code-chip" data-sample-code="CMP-2026-1002">CMP-2026-1002</button>
              <button type="button" class="cc-code-chip active" data-sample-code="CMP-2026-1003">CMP-2026-1003</button>
              <button type="button" class="cc-code-chip" data-sample-code="CMP-2026-1004">CMP-2026-1004</button>
            </div>

            <form id="heroTrackerForm" class="d-flex gap-2 mb-3">
              <input
                type="text"
                id="heroTrackInput"
                class="cc-form-control"
                value="CMP-2026-1003"
                placeholder="Enter tracking code..."
                aria-label="Complaint Tracking Code"
              />
              <button type="submit" class="cc-btn cc-btn-primary">
                Track
              </button>
            </form>

            <div class="p-3 rounded-3 mb-3" style="background: var(--cc-surface-alt); border: 1px solid var(--cc-border);">
              <div class="fw-semibold" id="heroTrackTitle">
                Water tap leakage in 2nd-floor east washroom
              </div>
              <small style="color: var(--cc-text-secondary);" id="heroTrackLocation">
                Central Library &amp; Academic Annex · Assigned to Md. Rafiqul Islam
              </small>
            </div>

            <ul class="cc-timeline mb-0" id="heroTrackTimeline">
              <li class="cc-timeline-item">
                <span class="cc-timeline-dot"></span>
                <div class="fw-semibold" style="font-size: 0.88rem;">In Progress</div>
                <small style="color: var(--cc-text-muted);">Replacement washer procured; valve inspection underway.</small>
              </li>
              <li class="cc-timeline-item">
                <span class="cc-timeline-dot"></span>
                <div class="fw-semibold" style="font-size: 0.88rem;">Assigned by Admin</div>
                <small style="color: var(--cc-text-muted);">Dispatched to Electrical &amp; Plumbing Maintenance.</small>
              </li>
            </ul>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Workflow Section -->
  <section class="cc-section" id="workflow">
    <div class="cc-section-header">
      <span class="cc-section-eyebrow">Transparent Lifecycle</span>
      <h2 class="cc-section-title">How CampusCare Resolves Maintenance Issues</h2>
      <p class="cc-section-desc">
        Every complaint follows a clear, timestamped workflow so students always know who is handling their request.
      </p>
    </div>

    <div class="row g-4">
      <div class="col-md-6 col-lg-3">
        <div class="cc-card h-100">
          <div class="cc-card-body">
            <span class="cc-step-num">01</span>
            <h3 class="h6 fw-bold">Submit with Photo</h3>
            <p class="mb-0" style="font-size: 0.88rem; color: var(--cc-text-secondary);">
              Pick a category, enter building and room details, upload supporting images, and get an instant tracking code.
            </p>
          </div>
        </div>
      </div>

      <div class="col-md-6 col-lg-3">
        <div class="cc-card h-100">
          <div class="cc-card-body">
            <span class="cc-step-num">02</span>
            <h3 class="h6 fw-bold">Admin Review &amp; Assign</h3>
            <p class="mb-0" style="font-size: 0.88rem; color: var(--cc-text-secondary);">
              Administrators verify the issue, assign priority, and dispatch the right campus technician.
            </p>
          </div>
        </div>
      </div>

      <div class="col-md-6 col-lg-3">
        <div class="cc-card h-100">
          <div class="cc-card-body">
            <span class="cc-step-num">03</span>
            <h3 class="h6 fw-bold">Repair &amp; Completion Proof</h3>
            <p class="mb-0" style="font-size: 0.88rem; color: var(--cc-text-secondary);">
              Technicians post live status remarks and upload completion photos once the repair is finished.
            </p>
          </div>
        </div>
      </div>

      <div class="col-md-6 col-lg-3">
        <div class="cc-card h-100">
          <div class="cc-card-body">
            <span class="cc-step-num">04</span>
            <h3 class="h6 fw-bold">Student Feedback &amp; Close</h3>
            <p class="mb-0" style="font-size: 0.88rem; color: var(--cc-text-secondary);">
              Students confirm the fix, submit a 1–5 star rating, and close the ticket cleanly.
            </p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Interactive Maintenance Categories -->
  <section class="cc-section pt-0" id="categories">
    <div class="cc-section-header">
      <span class="cc-section-eyebrow">Interactive Explorer</span>
      <h2 class="cc-section-title">Click a Category to View Response Details</h2>
      <p class="cc-section-desc">
        Select any campus maintenance area below to inspect typical response targets and common issues covered.
      </p>
    </div>

    <div class="row g-3" id="categoryCardsGrid">
      <div class="col-md-6 col-lg-4">
        <div class="cc-card cc-category-card active h-100" data-cat-key="electrical">
          <div class="cc-card-body d-flex align-items-start gap-3">
            <div class="cc-stat-icon" style="background: var(--cc-red-bg); color: var(--cc-red);">⚡</div>
            <div>
              <h3 class="h6 fw-bold mb-1">Electrical</h3>
              <p class="mb-0" style="font-size: 0.86rem; color: var(--cc-text-secondary);">
                Ceiling fans, tube lights, power outlets, circuit breakers, and backup lines.
              </p>
            </div>
          </div>
        </div>
      </div>

      <div class="col-md-6 col-lg-4">
        <div class="cc-card cc-category-card h-100" data-cat-key="plumbing">
          <div class="cc-card-body d-flex align-items-start gap-3">
            <div class="cc-stat-icon" style="background: var(--cc-blue-bg); color: var(--cc-blue);">🚰</div>
            <div>
              <h3 class="h6 fw-bold mb-1">Plumbing &amp; Water Supply</h3>
              <p class="mb-0" style="font-size: 0.86rem; color: var(--cc-text-secondary);">
                Leaking taps, washroom drainage, water coolers, and overhead tank supply.
              </p>
            </div>
          </div>
        </div>
      </div>

      <div class="col-md-6 col-lg-4">
        <div class="cc-card cc-category-card h-100" data-cat-key="lab">
          <div class="cc-card-body d-flex align-items-start gap-3">
            <div class="cc-stat-icon" style="background: var(--cc-royal-soft); color: var(--cc-royal);">💻</div>
            <div>
              <h3 class="h6 fw-bold mb-1">Computer Lab &amp; Projector</h3>
              <p class="mb-0" style="font-size: 0.86rem; color: var(--cc-text-secondary);">
                Lab PCs, network switches, Wi-Fi access points, and classroom projectors.
              </p>
            </div>
          </div>
        </div>
      </div>

      <div class="col-md-6 col-lg-4">
        <div class="cc-card cc-category-card h-100" data-cat-key="furniture">
          <div class="cc-card-body d-flex align-items-start gap-3">
            <div class="cc-stat-icon" style="background: var(--cc-orange-bg); color: var(--cc-orange);">🪑</div>
            <div>
              <h3 class="h6 fw-bold mb-1">Classroom &amp; Furniture</h3>
              <p class="mb-0" style="font-size: 0.86rem; color: var(--cc-text-secondary);">
                Lecture desks, chairs, whiteboards, door locks, and window latches.
              </p>
            </div>
          </div>
        </div>
      </div>

      <div class="col-md-6 col-lg-4">
        <div class="cc-card cc-category-card h-100" data-cat-key="hall">
          <div class="cc-card-body d-flex align-items-start gap-3">
            <div class="cc-stat-icon" style="background: var(--cc-green-bg); color: var(--cc-green);">🏢</div>
            <div>
              <h3 class="h6 fw-bold mb-1">Residential Hall &amp; Sanitation</h3>
              <p class="mb-0" style="font-size: 0.86rem; color: var(--cc-text-secondary);">
                Dormitory lighting, corridor cleanliness, common rooms, and sanitation.
              </p>
            </div>
          </div>
        </div>
      </div>

      <div class="col-md-6 col-lg-4">
        <div class="cc-card cc-category-card h-100" data-cat-key="safety">
          <div class="cc-card-body d-flex align-items-start gap-3">
            <div class="cc-stat-icon" style="background: var(--cc-blue-bg); color: var(--cc-blue);">🛡️</div>
            <div>
              <h3 class="h6 fw-bold mb-1">Campus Safety &amp; Civil</h3>
              <p class="mb-0" style="font-size: 0.86rem; color: var(--cc-text-secondary);">
                Walkway lighting, railings, roof seepage, and urgent safety hazards.
              </p>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Dynamic Category Info Panel -->
    <div class="cc-category-detail-panel" id="categoryDetailPanel">
      <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
        <div>
          <div class="d-flex align-items-center gap-2 mb-1">
            <strong id="catPanelTitle" style="font-size: 1.05rem;">Electrical Maintenance</strong>
            <span class="cc-badge cc-badge-high" id="catPanelPriority">Default Priority: High</span>
          </div>
          <p class="mb-0" style="font-size: 0.9rem; color: var(--cc-text-secondary);" id="catPanelDesc">
            Handled by Electrical &amp; Power Technicians · Target response within 4–12 campus hours. Covers faulty fans, flickering lights, tripped breakers, and damaged classroom sockets.
          </p>
        </div>
        @if (Route::has('register'))
          <a href="{{ route('register') }}" class="cc-btn cc-btn-primary cc-btn-sm">
            Report This Issue
          </a>
        @endif
      </div>
    </div>
  </section>

  <!-- Interactive Role Portals Switcher -->
  <section class="cc-section pt-0" id="roles">
    <div class="cc-section-header">
      <span class="cc-section-eyebrow">Role-Based Workspaces</span>
      <h2 class="cc-section-title">Tailored Tools for Every Campus User</h2>
      <p class="cc-section-desc mb-3">
        Switch between roles below to see what each user can do inside CampusCare.
      </p>

      <div class="cc-role-tabs" role="tablist" aria-label="CampusCare Portals">
        <button type="button" class="cc-role-tab active" data-portal-tab="student">🎓 Student Portal</button>
        <button type="button" class="cc-role-tab" data-portal-tab="admin">🛡️ Administrator Portal</button>
        <button type="button" class="cc-role-tab" data-portal-tab="staff">🛠️ Maintenance Staff</button>
      </div>
    </div>

    <div class="cc-card mb-5">
      <div class="cc-card-body p-4">
        <div class="row align-items-center g-4">
          <div class="col-lg-7">
            <span class="cc-badge cc-badge-assigned mb-2" id="portalBadge">Student Experience</span>
            <h3 class="h4 fw-bold mb-2" id="portalHeading">Report Issues in Under 60 Seconds</h3>
            <p style="color: var(--cc-text-secondary);" id="portalSummary">
              Students can submit maintenance requests from any phone or laptop, attach clear photos, and monitor every step from admin review to technician resolution.
            </p>
            <ul class="mb-0 ps-3" style="color: var(--cc-text-primary); line-height: 1.85;" id="portalBullets">
              <li>Submit complaints with building, floor, room number, and supporting photos</li>
              <li>Track real-time status changes and read administrative or technician remarks</li>
              <li>Receive instant notifications when repairs are assigned or resolved</li>
              <li>Submit a 1–5 star rating and feedback once work is completed</li>
            </ul>
          </div>
          <div class="col-lg-5">
            <div class="p-4 rounded-3" style="background: var(--cc-surface-alt); border: 1px solid var(--cc-border);">
              <div class="fw-bold mb-1" id="portalCardTitle">Sample Student Action</div>
              <small class="d-block mb-3" style="color: var(--cc-text-muted);" id="portalCardMeta">
                Tracking Code: CMP-2026-1001 · Academic Building 1
              </small>
              <div class="p-3 rounded-2 bg-white border mb-3" style="font-size: 0.88rem;" id="portalCardNote">
                "Projector HDMI port not displaying in Software Lab 2 — uploaded 2 photos for technician reference."
              </div>
              @if (Route::has('preview.dashboard'))
                <a href="{{ route('preview.dashboard') }}" class="cc-btn cc-btn-primary w-100">
                  Preview This Workflow in Live Demo
                </a>
              @endif
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- FAQ Section -->
    <div id="faq" class="mb-5">
      <div class="cc-section-header">
        <span class="cc-section-eyebrow">Quick Answers</span>
        <h2 class="cc-section-title">Frequently Asked Questions</h2>
      </div>

      <div class="mx-auto" style="max-width: 820px;">
        <div class="cc-faq-item open">
          <button type="button" class="cc-faq-btn">
            <span>How do I track a complaint after submitting it?</span>
            <span>+</span>
          </button>
          <div class="cc-faq-body">
            Every submitted complaint generates a unique tracking code (such as <code>CMP-2026-1001</code>) and appears immediately on your Student Dashboard with a timestamped status timeline.
          </div>
        </div>

        <div class="cc-faq-item">
          <button type="button" class="cc-faq-btn">
            <span>Can I upload photos of the broken equipment or room issue?</span>
            <span>+</span>
          </button>
          <div class="cc-faq-body">
            Yes. Students can attach supporting images when creating a complaint, and maintenance staff upload completion photos once the repair is finished.
          </div>
        </div>

        <div class="cc-faq-item">
          <button type="button" class="cc-faq-btn">
            <span>What happens after a technician marks my complaint as Resolved?</span>
            <span>+</span>
          </button>
          <div class="cc-faq-body">
            You receive a notification prompting you to inspect the fix and submit a 1–5 star satisfaction rating with optional remarks, which closes the ticket.
          </div>
        </div>
      </div>
    </div>

    <!-- Bottom CTA -->
    <div class="cc-cta-banner">
      <div>
        <h2 class="h4 fw-bold mb-1">Ready to Keep Your Campus Running Smoothly?</h2>
        <p class="mb-0" style="color: #dbeafe;">
          Sign in with your university account or explore the interactive dashboard preview.
        </p>
      </div>
      <div class="d-flex flex-wrap gap-2">
        @if (Route::has('login'))
          <a href="{{ route('login') }}" class="cc-btn bg-white text-dark px-4 py-2">
            Sign In Now
          </a>
        @endif
        @if (Route::has('preview.dashboard'))
          <a href="{{ route('preview.dashboard') }}" class="cc-btn cc-btn-primary px-4 py-2">
            Open Live Dashboard
          </a>
        @endif
      </div>
    </div>
  </section>

  <!-- Footer -->
  <footer class="cc-footer">
    <span>© {{ date('Y') }} CampusCare — Smart Campus Complaint Management System</span>
    <span>Estate &amp; Campus Maintenance Office</span>
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="{{ asset('js/campuscare.js') }}"></script>
  <script>
    (function () {
      // 1. Mobile Navigation Drawer
      const mobileToggle = document.getElementById("mobileNavToggle");
      const mobileDrawer = document.getElementById("mobileNavDrawer");

      if (mobileToggle && mobileDrawer) {
        mobileToggle.addEventListener("click", () => {
          const isOpen = mobileDrawer.classList.toggle("show");
          mobileToggle.setAttribute("aria-expanded", String(isOpen));
        });

        mobileDrawer.querySelectorAll(".mobile-nav-item").forEach((link) => {
          link.addEventListener("click", () => {
            mobileDrawer.classList.remove("show");
            mobileToggle.setAttribute("aria-expanded", "false");
          });
        });
      }

      // 2. Interactive Sample Complaint Tracker
      const sampleRecords = {
        "CMP-2026-1001": {
          badge: "Pending",
          badgeClass: "cc-badge cc-badge-pending",
          title: "Projector HDMI port not displaying in Software Lab 2",
          location: "Academic Building 1 · Awaiting Admin Review",
          steps: [
            { status: "Pending", note: "Submitted by Nusrat Jahan with lab room details." }
          ]
        },
        "CMP-2026-1002": {
          badge: "Assigned",
          badgeClass: "cc-badge cc-badge-assigned",
          title: "Two ceiling fans running slowly in Lecture Hall 402",
          location: "Dr. M. A. Wazed Miah Academic Building · Assigned to Md. Rafiqul Islam",
          steps: [
            { status: "Assigned", note: "Technician scheduled to check fan capacitors." },
            { status: "Pending", note: "Submitted by Tanvir Ahmed." }
          ]
        },
        "CMP-2026-1003": {
          badge: "In Progress",
          badgeClass: "cc-badge cc-badge-in_progress",
          title: "Water tap leakage in 2nd-floor east washroom",
          location: "Central Library & Academic Annex · Assigned to Md. Rafiqul Islam",
          steps: [
            { status: "In Progress", note: "Replacement washer procured; valve inspection underway." },
            { status: "Assigned by Admin", note: "Dispatched to Electrical & Plumbing Maintenance." }
          ]
        },
        "CMP-2026-1004": {
          badge: "Resolved",
          badgeClass: "cc-badge cc-badge-resolved",
          title: "Network switch port down on Row B in Digital Lab",
          location: "Engineering Block · Resolved by Kamrul Hasan",
          steps: [
            { status: "Resolved", note: "Faulty patch cable replaced and connectivity verified." },
            { status: "In Progress", note: "Tested switch ports and patch panel." }
          ]
        }
      };

      const form = document.getElementById("heroTrackerForm");
      const input = document.getElementById("heroTrackInput");
      const badge = document.getElementById("heroTrackBadge");
      const title = document.getElementById("heroTrackTitle");
      const location = document.getElementById("heroTrackLocation");
      const timeline = document.getElementById("heroTrackTimeline");
      const chips = document.querySelectorAll("[data-sample-code]");

      function renderTrackingCode(rawCode, notify = false) {
        const code = rawCode.trim().toUpperCase();
        const record = sampleRecords[code];

        if (!record) {
          window.CampusCare.toast("Try sample codes: CMP-2026-1001 to CMP-2026-1004", "warning");
          return;
        }

        input.value = code;
        chips.forEach((chip) => {
          chip.classList.toggle("active", chip.getAttribute("data-sample-code") === code);
        });

        badge.className = record.badgeClass;
        badge.textContent = record.badge;
        title.textContent = record.title;
        location.textContent = record.location;

        timeline.innerHTML = record.steps
          .map(
            (step) => `
            <li class="cc-timeline-item">
              <span class="cc-timeline-dot"></span>
              <div class="fw-semibold" style="font-size: 0.88rem;">${step.status}</div>
              <small style="color: var(--cc-text-muted);">${step.note}</small>
            </li>`
          )
          .join("");

        if (notify) {
          window.CampusCare.toast(`Loaded live status for ${code}`, "success", 2200);
        }
      }

      chips.forEach((chip) => {
        chip.addEventListener("click", () => {
          renderTrackingCode(chip.getAttribute("data-sample-code"), true);
        });
      });

      if (form) {
        form.addEventListener("submit", (event) => {
          event.preventDefault();
          renderTrackingCode(input.value, true);
        });
      }

      // 3. Interactive Category Explorer
      const categoryDetails = {
        electrical: {
          title: "Electrical Maintenance",
          priority: "Default Priority: High",
          badgeClass: "cc-badge cc-badge-high",
          desc: "Handled by Electrical & Power Technicians · Target response within 4–12 campus hours. Covers faulty fans, flickering lights, tripped breakers, and damaged classroom sockets."
        },
        plumbing: {
          title: "Plumbing & Water Supply",
          priority: "Default Priority: High",
          badgeClass: "cc-badge cc-badge-high",
          desc: "Handled by Estate Plumbing Team · Target response within 4–12 campus hours. Covers leaking taps, blocked washroom drains, drinking water coolers, and pump lines."
        },
        lab: {
          title: "Computer Lab & Projector",
          priority: "Default Priority: Medium",
          badgeClass: "cc-badge cc-badge-medium",
          desc: "Handled by ICT & Classroom Facilities · Target response within 6–24 campus hours. Covers projector HDMI/VGA faults, lab PCs, LAN ports, and Wi-Fi drops."
        },
        furniture: {
          title: "Classroom & Furniture",
          priority: "Default Priority: Low",
          badgeClass: "cc-badge cc-badge-low",
          desc: "Handled by Carpentry & General Maintenance · Target response within 24–48 campus hours. Covers broken chairs, lecture benches, whiteboards, doors, and window locks."
        },
        hall: {
          title: "Residential Hall & Sanitation",
          priority: "Default Priority: Medium",
          badgeClass: "cc-badge cc-badge-medium",
          desc: "Handled by Hall Maintenance Unit · Target response within 12–24 campus hours. Covers dormitory lighting, common room fixtures, corridor sanitation, and waste clearance."
        },
        safety: {
          title: "Campus Safety & Civil",
          priority: "Default Priority: Urgent",
          badgeClass: "cc-badge cc-badge-urgent",
          desc: "Handled by Civil & Campus Security Operations · Immediate triage for broken railings, dark walkways, water seepage, and structural hazards."
        }
      };

      const catCards = document.querySelectorAll("[data-cat-key]");
      const catPanelTitle = document.getElementById("catPanelTitle");
      const catPanelPriority = document.getElementById("catPanelPriority");
      const catPanelDesc = document.getElementById("catPanelDesc");

      catCards.forEach((card) => {
        card.addEventListener("click", () => {
          const key = card.getAttribute("data-cat-key");
          const info = categoryDetails[key];
          if (!info) return;

          catCards.forEach((c) => c.classList.remove("active"));
          card.classList.add("active");

          catPanelTitle.textContent = info.title;
          catPanelPriority.textContent = info.priority;
          catPanelPriority.className = info.badgeClass;
          catPanelDesc.textContent = info.desc;
        });
      });

      // 4. Interactive Portal Switcher Tabs
      const portalData = {
        student: {
          badge: "Student Experience",
          badgeClass: "cc-badge cc-badge-assigned",
          heading: "Report Issues in Under 60 Seconds",
          summary: "Students can submit maintenance requests from any phone or laptop, attach clear photos, and monitor every step from admin review to technician resolution.",
          bullets: [
            "Submit complaints with building, floor, room number, and supporting photos",
            "Track real-time status changes and read administrative or technician remarks",
            "Receive instant notifications when repairs are assigned or resolved",
            "Submit a 1–5 star rating and feedback once work is completed"
          ],
          cardTitle: "Sample Student Action",
          cardMeta: "Tracking Code: CMP-2026-1001 · Academic Building 1",
          cardNote: "\"Projector HDMI port not displaying in Software Lab 2 — uploaded 2 photos for technician reference.\""
        },
        admin: {
          badge: "Administrator Control",
          badgeClass: "cc-badge cc-badge-pending",
          heading: "Centralized Triage, Assignment & Analytics",
          summary: "Estate administrators view campus-wide statistics, filter complaints by building or priority, assign staff, and monitor resolution speed.",
          bullets: [
            "Filter and search all student complaints by category, status, or building",
            "Assign tasks to specialized maintenance staff or reject invalid reports with reasons",
            "Manage active maintenance categories, student accounts, and staff rosters",
            "Inspect resolution reports and student satisfaction ratings"
          ],
          cardTitle: "Sample Admin Action",
          cardMeta: "Tracking Code: CMP-2026-1002 · Lecture Hall 402",
          cardNote: "\"Assigned to Md. Rafiqul Islam (Electrical) — Note: Check fan capacitors and regulator switches.\""
        },
        staff: {
          badge: "Maintenance Technician",
          badgeClass: "cc-badge cc-badge-resolved",
          heading: "Clear Task Queue & Completion Proof",
          summary: "Maintenance staff see only their assigned jobs, review student-uploaded photos before arriving on site, and document completed repairs.",
          bullets: [
            "View assigned complaints with exact campus building, floor, and room details",
            "Update task status from Assigned to In Progress and Resolved",
            "Add technical progress remarks visible in the complaint history",
            "Upload completion photographs to verify finished maintenance work"
          ],
          cardTitle: "Sample Staff Action",
          cardMeta: "Tracking Code: CMP-2026-1004 · Digital Systems Lab",
          cardNote: "\"Replaced faulty Row B patch cable, tested switch ports, and uploaded completion photo.\""
        }
      };

      const portalTabs = document.querySelectorAll("[data-portal-tab]");
      portalTabs.forEach((tab) => {
        tab.addEventListener("click", () => {
          const role = tab.getAttribute("data-portal-tab");
          const data = portalData[role];
          if (!data) return;

          portalTabs.forEach((t) => t.classList.remove("active"));
          tab.classList.add("active");

          document.getElementById("portalBadge").textContent = data.badge;
          document.getElementById("portalBadge").className = `${data.badgeClass} mb-2`;
          document.getElementById("portalHeading").textContent = data.heading;
          document.getElementById("portalSummary").textContent = data.summary;
          document.getElementById("portalBullets").innerHTML = data.bullets
            .map((item) => `<li>${item}</li>`)
            .join("");
          document.getElementById("portalCardTitle").textContent = data.cardTitle;
          document.getElementById("portalCardMeta").textContent = data.cardMeta;
          document.getElementById("portalCardNote").textContent = data.cardNote;
        });
      });

      // 5. FAQ Accordion
      document.querySelectorAll(".cc-faq-btn").forEach((btn) => {
        btn.addEventListener("click", () => {
          const item = btn.closest(".cc-faq-item");
          const isOpen = item.classList.toggle("open");
          btn.querySelector("span:last-child").textContent = isOpen ? "−" : "+";
        });
      });
    })();
  </script>
  <script src="{{ asset('public/js/stylesheet.js') }}"></script>
</body>
</html>