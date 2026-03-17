<?php
require_once 'include/dbconnect.php';

// Fetch all courses with their semester and department info
$query = "SELECT c.*, s.name as semester_name, s.semester_number, d.name as department_name 
          FROM courses c 
          JOIN semesters s ON c.semester_id = s.id 
          JOIN departments d ON s.department_id = d.id 
          ORDER BY s.semester_number, c.id";
$result = $conn->query($query);
$courses = [];
while ($row = $result->fetch_assoc()) {
    $courses[] = $row;
}

// Calculate total weeks
$totalWeeks = 0;
foreach ($courses as $course) {
    $totalWeeks += $course['duration_weeks'];
}

$conn->close();
?>
<!DOCTYPE html>

<html lang="en">
  <head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>Course Schedule Planner</title>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link
      href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&amp;display=swap"
      rel="stylesheet"
    />
    <link
      href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap"
      rel="stylesheet"
    />
    <link
      href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap"
      rel="stylesheet"
    />
    <script id="tailwind-config">
      tailwind.config = {
        darkMode: "class",
        theme: {
          extend: {
            colors: {
              "primary-fixed-dim": "#b7c4ff",
              "secondary-container": "#96a5ff",
              "on-secondary-fixed-variant": "#2f3f92",
              "surface-container-low": "#f2f4f6",
              "surface-container": "#eceef0",
              outline: "#757682",
              "on-secondary-container": "#27378a",
              "surface-container-lowest": "#ffffff",
              secondary: "#4858ab",
              "surface-bright": "#f7f9fb",
              "inverse-primary": "#b7c4ff",
              "on-primary": "#ffffff",
              "on-primary-fixed": "#001452",
              "surface-container-highest": "#e0e3e5",
              "on-secondary": "#ffffff",
              "secondary-fixed": "#dee0ff",
              "primary-container": "#2e4494",
              "tertiary-container": "#474a54",
              "secondary-fixed-dim": "#bac3ff",
              surface: "#f7f9fb",
              "primary-fixed": "#dde1ff",
              "on-error": "#ffffff",
              "on-surface-variant": "#444651",
              "on-secondary-fixed": "#00105b",
              tertiary: "#30343d",
              error: "#ba1a1a",
              "tertiary-fixed-dim": "#c4c6d2",
              "on-background": "#191c1e",
              primary: "#122c7c",
              "on-surface": "#191c1e",
              "error-container": "#ffdad6",
              "surface-variant": "#e0e3e5",
              "outline-variant": "#c5c5d3",
              "tertiary-fixed": "#e0e2ee",
              "surface-tint": "#4459aa",
              "on-tertiary-fixed": "#181b24",
              "inverse-surface": "#2d3133",
              "inverse-on-surface": "#eff1f3",
              "surface-dim": "#d8dadc",
              background: "#f7f9fb",
              "on-tertiary-fixed-variant": "#434750",
              "on-tertiary": "#ffffff",
              "on-error-container": "#93000a",
              "on-primary-container": "#a6b6ff",
              "surface-container-high": "#e6e8ea",
              "on-tertiary-container": "#b7bac5",
              "on-primary-fixed-variant": "#2a4090",
            },
            fontFamily: {
              headline: ["Manrope"],
              body: ["Manrope"],
              label: ["Manrope"],
            },
            borderRadius: {
              DEFAULT: "1rem",
              lg: "2rem",
              xl: "3rem",
              full: "9999px",
            },
          },
        },
      };
    </script>
    <style>
      body {
        font-family: "Manrope", sans-serif;
        background-color: #f7f9fb;
        color: #191c1e;
        overflow-x: hidden;
        transition: background-color 0.3s ease, color 0.3s ease;
      }
      /* Dark mode styles */
      body.dark {
        background-color: #0f1419;
        color: #e0e3e5;
      }
      body.dark .liquid-glass {
        background: rgba(25, 28, 30, 0.8);
        border: 1px solid rgba(183, 196, 255, 0.15);
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.3);
      }
      body.dark .organic-blob {
        opacity: 0.08;
      }
      body.dark .bg-surface-container-lowest {
        background-color: #1a1d1f;
      }
      body.dark .bg-surface-container-low {
        background-color: #1f2326;
      }
      body.dark .bg-surface-container {
        background-color: #252a2e;
      }
      body.dark .bg-surface-container-high {
        background-color: #2d3236;
      }
      body.dark .bg-primary-fixed {
        background-color: #2a4090;
      }
      body.dark .text-on-surface {
        color: #e0e3e5;
      }
      body.dark .text-on-surface-variant {
        color: #c5c5d3;
      }
      body.dark .text-primary {
        color: #b7c4ff;
      }
      body.dark .text-on-primary-fixed {
        color: #e0e3e5;
      }
      body.dark .text-on-primary-fixed-variant {
        color: #b7c4ff;
      }
      body.dark .border-outline-variant\/10 {
        border-color: rgba(183, 196, 255, 0.1);
      }
      .liquid-glass {
        background: rgba(255, 255, 255, 0.7);
        backdrop-filter: blur(16px);
        border: 1px solid rgba(197, 197, 211, 0.15);
        box-shadow: 0 20px 40px rgba(25, 28, 30, 0.06);
        transition: all 0.3s ease;
      }
      .organic-blob {
        position: fixed;
        z-index: -1;
        filter: blur(80px);
        opacity: 0.12;
        border-radius: 50%;
        transition: opacity 0.3s ease;
      }
      .btn-primary-gradient {
        background: linear-gradient(135deg, #122c7c 0%, #2e4494 100%);
        box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.2);
      }
      .text-editorial-lg {
        font-size: 3.5rem;
        line-height: 1.1;
        letter-spacing: -0.02em;
      }
      /* Theme toggle button */
      .theme-toggle {
        position: fixed;
        bottom: 2rem;
        right: 2rem;
        z-index: 9999;
        width: 3.5rem;
        height: 3.5rem;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.7);
        backdrop-filter: blur(20px);
        border: 2px solid rgba(197, 197, 211, 0.3);
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: all 0.3s ease;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
      }
      .theme-toggle:hover {
        transform: scale(1.1);
        box-shadow: 0 6px 20px rgba(0, 0, 0, 0.15);
      }
      body.dark .theme-toggle {
        background: rgba(45, 49, 51, 0.8);
        border-color: rgba(183, 196, 255, 0.3);
      }
      .theme-toggle .material-symbols-outlined {
        font-size: 24px;
        transition: all 0.3s ease;
      }
      .theme-toggle .light-icon {
        display: none;
      }
      body.dark .theme-toggle .dark-icon {
        display: none;
      }
      body.dark .theme-toggle .light-icon {
        display: block;
        color: #b7c4ff;
      }
    </style>
  </head>
  <body class="bg-surface font-body min-h-screen">
    <!-- Theme Toggle Button -->
    <button class="theme-toggle" id="themeToggle" aria-label="Toggle theme">
      <span class="material-symbols-outlined dark-icon">dark_mode</span>
      <span class="material-symbols-outlined light-icon">light_mode</span>
    </button>
    <!-- Background Elements -->
    <div
      class="organic-blob bg-primary-fixed w-[600px] h-[600px] -top-48 -left-24"
    ></div>
    <div
      class="organic-blob bg-secondary-fixed-dim w-[500px] h-[500px] bottom-0 right-0"
    ></div>
    <div class="flex min-h-screen">
      <!-- SideNavBar -->
      <aside class="w-72 liquid-glass h-screen sticky top-0 flex flex-col z-50">
        <div class="p-8">
          <div class="flex items-center gap-3 mb-12">
            <div
              class="w-10 h-10 rounded-lg bg-primary flex items-center justify-center"
            >
              <span
                class="material-symbols-outlined text-white"
                style="font-variation-settings: &quot;FILL&quot; 1"
                >school</span
              >
            </div>
            <div>
              <h2
                class="text-on-surface font-headline font-bold text-lg leading-none"
              >
                Academic Portal
              </h2>
              <p class="text-on-surface-variant text-xs mt-1">
                University System
              </p>
            </div>
          </div>
          <nav class="space-y-2">
            <a
              class="flex items-center gap-4 px-4 py-3 rounded-full text-on-surface-variant hover:bg-surface-container-high transition-all"
              href="dashboard.php"
            >
              <span class="material-symbols-outlined">dashboard</span>
              <span
                class="font-label text-sm font-bold uppercase tracking-wider"
                >Dashboard</span
              >
            </a>
            <a
              class="flex items-center gap-4 px-4 py-3 rounded-full text-on-surface-variant hover:bg-surface-container-high transition-all"
              href="calender.php"
            >
              <span class="material-symbols-outlined">calendar_month</span>
              <span
                class="font-label text-sm font-bold uppercase tracking-wider"
                >Calendar</span
              >
            </a>
            <a
              class="flex items-center gap-4 px-4 py-3 rounded-full bg-primary-fixed text-primary transition-all"
              href="schedule.php"
            >
              <span
                class="material-symbols-outlined"
                style="font-variation-settings: &quot;FILL&quot; 1"
                >event_note</span
              >
              <span
                class="font-label text-sm font-bold uppercase tracking-wider"
                >Schedule</span
              >
            </a>
            <a
              class="flex items-center gap-4 px-4 py-3 rounded-full text-on-surface-variant hover:bg-surface-container-high transition-all"
              href="focus.php"
            >
              <span class="material-symbols-outlined">center_focus_strong</span>
              <span
                class="font-label text-sm font-bold uppercase tracking-wider"
                >Focus</span
              >
            </a>
          </nav>
        </div>
        <div class="mt-auto p-8 border-t border-outline-variant/10">
          <div class="space-y-2">
            <a
              class="flex items-center gap-4 px-4 py-2 text-on-surface-variant hover:text-primary transition-all"
              href="#"
            >
              <span class="material-symbols-outlined">help</span>
              <span
                class="font-label text-xs font-bold uppercase tracking-wider"
                >Help</span
              >
            </a>
            <a
              class="flex items-center gap-4 px-4 py-2 text-on-surface-variant hover:text-error transition-all"
              href="index.php"
            >
              <span class="material-symbols-outlined text-error">logout</span>
              <span
                class="font-label text-xs font-bold uppercase tracking-wider"
                >Logout</span
              >
            </a>
          </div>
        </div>
      </aside>
      <!-- Main Content -->
      <main class="flex-1 px-12 py-8 overflow-y-auto">
        <!-- TopNavBar -->
        <header class="flex items-center justify-between mb-16">
          <div class="flex items-center gap-8 flex-1">
            <h1 class="text-on-surface font-headline font-extrabold text-2xl">
              Academic Dashboard
            </h1>
            <div class="relative flex-1 max-w-md">
              <span
                class="material-symbols-outlined absolute left-4 top-1/2 -translate-y-1/2 text-outline"
                >search</span
              >
              <input
                class="w-full bg-surface-container-low border-none rounded-full py-3 pl-12 pr-6 text-sm focus:ring-2 focus:ring-primary/5 transition-all outline-none"
                placeholder="Search resources..."
                type="text"
              />
            </div>
          </div>
          <div class="flex items-center gap-6">
            <nav class="hidden xl:flex items-center gap-8 mr-8">
              <a
                class="font-label text-xs font-bold uppercase tracking-widest text-on-surface-variant hover:text-primary"
                href="#"
                >Research</a
              >
              <a
                class="font-label text-xs font-bold uppercase tracking-widest text-on-surface-variant hover:text-primary"
                href="#"
                >Grants</a
              >
              <a
                class="font-label text-xs font-bold uppercase tracking-widest text-on-surface-variant hover:text-primary"
                href="#"
                >Library</a
              >
            </nav>
            <button
              class="text-on-surface-variant hover:text-primary transition-all"
            >
              <span class="material-symbols-outlined">notifications</span>
            </button>
            <button
              class="text-on-surface-variant hover:text-primary transition-all"
            >
              <span class="material-symbols-outlined">settings</span>
            </button>
            <div
              class="w-10 h-10 rounded-full overflow-hidden bg-surface-container-highest"
            >
              <img
                class="w-full h-full object-cover"
                data-alt="User Profile Avatar"
                src="https://lh3.googleusercontent.com/aida-public/AB6AXuCUYvEqgtG6tB-LQJBY-iqPLNGfP0HIqNw0_hhSVC8yCtPKpFdMbJCwFzBIsu_m1oWbKqkybH3JvWmEIKsGAHnc3eyRg09Ub-he2xjok6og3I0gPLTKAn8wrwb2UL6vd38pl4xBL4NmPLWtFCVYXGh66RIzFGAmCrewF73pQl4ZuvUZ9UaNhERRCkZOE8jLTCQ7sdGYrZVFFIg7wouqlzQ9-8qCudm4ldruphbzOV-mkSAGobnrwpuoKEodYPoRNKG7waKNXJGDRsM"
              />
            </div>
          </div>
        </header>
        <!-- Editorial Header -->
        <section class="mb-12">
          <div class="grid grid-cols-12 gap-8 items-end">
            <div class="col-span-12 lg:col-span-8">
              <p
                class="text-primary font-bold uppercase tracking-widest text-xs mb-4"
              >
                Curriculum View
              </p>
              <h2
                class="text-editorial-lg font-headline font-extrabold text-on-surface mb-6"
              >
                Course Schedule Planner
              </h2>
              <p
                class="text-on-surface-variant text-lg max-w-2xl leading-relaxed"
              >
                A high-fidelity overview of your academic journey. Manage
                timelines, track duration, and export institutional schedules
                with precision.
              </p>
            </div>
            <div class="col-span-12 lg:col-span-4 flex justify-end gap-4 pb-2">
              <button
                onclick="openCurriculumModal()"
                class="flex items-center gap-2 px-6 py-3 rounded-full btn-primary-gradient text-white font-bold text-xs uppercase tracking-widest transition-all hover:scale-105"
              >
                <span class="material-symbols-outlined text-sm">add</span>
                Manage Curriculum
              </button>
              <button
                class="flex items-center gap-2 px-6 py-3 rounded-full bg-white border border-outline-variant/20 font-bold text-xs uppercase tracking-widest hover:bg-surface-container-low transition-all"
              >
                <span class="material-symbols-outlined text-sm">download</span>
                Excel
              </button>
              <button
                class="flex items-center gap-2 px-6 py-3 rounded-full bg-white border border-outline-variant/20 font-bold text-xs uppercase tracking-widest hover:bg-surface-container-low transition-all"
              >
                <span class="material-symbols-outlined text-sm"
                  >picture_as_pdf</span
                >
                PDF Export
              </button>
            </div>
          </div>
        </section>
        <!-- Course Table Container -->
        <div class="liquid-glass rounded-lg p-1">
          <div class="overflow-x-auto">
            <table
              class="w-full text-left border-separate border-spacing-y-4 px-8"
            >
              <thead>
                <tr
                  class="text-on-surface-variant font-label text-[10px] uppercase tracking-[0.2em]"
                >
                  <th class="pb-4 pl-6 font-bold">Course Name</th>
                  <th class="pb-4 font-bold">Duration (Weeks)</th>
                  <th class="pb-4 font-bold">Semester</th>
                  <th class="pb-4 font-bold">Semester Number</th>
                  <th class="pb-4 font-bold">Status</th>
                  <th class="pb-4 text-right pr-6 font-bold">Actions</th>
                </tr>
              </thead>
              <tbody class="space-y-4">
                <?php if (empty($courses)): ?>
                <tr>
                  <td colspan="6" class="text-center py-12 text-on-surface-variant">
                    <div class="flex flex-col items-center gap-4">
                      <span class="material-symbols-outlined text-6xl opacity-20">school</span>
                      <p class="text-lg">No courses found. <a href="manage_curriculum.php" class="text-primary font-bold hover:underline">Add your first course</a></p>
                    </div>
                  </td>
                </tr>
                <?php else: ?>
                  <?php foreach ($courses as $course): ?>
                <tr class="group hover:scale-[1.005] transition-transform cursor-pointer">
                  <td class="bg-surface-container-lowest rounded-l-lg py-6 pl-6">
                    <div class="flex items-center gap-4">
                      <div class="w-2 h-12 rounded-full" style="background-color: <?php echo htmlspecialchars($course['color']); ?>"></div>
                      <div>
                        <div class="font-headline font-semibold text-on-surface">
                          <?php echo htmlspecialchars($course['course_code']); ?>
                        </div>
                        <div class="text-xs text-on-surface-variant">
                          <?php echo htmlspecialchars($course['course_name']); ?>
                        </div>
                      </div>
                    </div>
                  </td>
                  <td class="bg-surface-container-lowest py-6">
                    <span class="px-3 py-1 rounded-full bg-surface-container text-xs font-bold text-on-surface">
                      <?php echo $course['duration_weeks']; ?> wk<?php echo $course['duration_weeks'] > 1 ? 's' : ''; ?>
                    </span>
                  </td>
                  <td class="bg-surface-container-lowest py-6 text-sm text-on-surface-variant">
                    <?php echo htmlspecialchars($course['semester_name']); ?>
                  </td>
                  <td class="bg-surface-container-lowest py-6 text-sm text-on-surface-variant">
                    Semester <?php echo $course['semester_number']; ?>
                  </td>
                  <td class="bg-surface-container-lowest py-6">
                    <?php if ($course['status'] === 'active'): ?>
                    <span class="flex items-center gap-1.5 text-xs font-bold text-primary">
                      <span class="w-1.5 h-1.5 rounded-full bg-primary animate-pulse"></span>
                      Active
                    </span>
                    <?php elseif ($course['status'] === 'completed'): ?>
                    <span class="text-xs font-bold text-on-surface-variant">Completed</span>
                    <?php else: ?>
                    <span class="text-xs font-bold text-on-surface-variant">Upcoming</span>
                    <?php endif; ?>
                  </td>
                  <td class="bg-surface-container-lowest rounded-r-lg py-6 text-right pr-6">
                    <div class="flex items-center justify-end gap-2">
                      <button onclick="viewCourse(<?php echo $course['id']; ?>)" class="p-2 rounded-full hover:bg-primary/10 text-primary transition-all" title="View Details">
                        <span class="material-symbols-outlined text-sm">visibility</span>
                      </button>
                      <button onclick="editCourse(<?php echo $course['id']; ?>)" class="p-2 rounded-full hover:bg-secondary/10 text-secondary transition-all" title="Edit Course">
                        <span class="material-symbols-outlined text-sm">edit</span>
                      </button>
                      <button onclick="deleteCourseFromTable(<?php echo $course['id']; ?>)" class="p-2 rounded-full hover:bg-red-100 text-red-500 transition-all" title="Delete Course">
                        <span class="material-symbols-outlined text-sm">delete</span>
                      </button>
                    </div>
                  </td>
                </tr>
                  <?php endforeach; ?>
                <?php endif; ?>
              </tbody>
            </table>
          </div>
        </div>
        <!-- Bento Stats Grid (Asymmetric) -->
        <section class="mt-16 grid grid-cols-12 gap-8 mb-20">
          <div
            class="col-span-12 lg:col-span-4 bg-primary-fixed rounded-lg p-8 flex flex-col justify-between min-h-[240px]"
          >
            <div>
              <span class="material-symbols-outlined text-primary text-4xl mb-4"
                >analytics</span
              >
              <h3 class="text-primary font-headline font-bold text-xl">
                Total Program Duration
              </h3>
            </div>
            <div class="flex items-baseline gap-2">
              <span
                class="text-5xl font-extrabold text-on-primary-fixed tracking-tighter"
                ><?php echo $totalWeeks; ?></span
              >
              <span class="text-on-primary-fixed-variant font-bold text-xl"
                >Weeks</span
              >
            </div>
          </div>
          <div
            class="col-span-12 lg:col-span-8 liquid-glass rounded-lg p-8 grid grid-cols-2 gap-8"
          >
            <div class="space-y-4">
              <h4
                class="text-xs font-bold uppercase tracking-widest text-on-surface-variant"
              >
                Next Milestone
              </h4>
              <div
                class="bg-surface-container-lowest p-6 rounded-lg flex items-center gap-6"
              >
                <div
                  class="w-14 h-14 rounded-full bg-secondary-container/20 flex items-center justify-center"
                >
                  <span
                    class="material-symbols-outlined text-secondary text-3xl"
                    >flag</span
                  >
                </div>
                <div>
                  <p class="text-sm font-bold text-on-surface">HTML/CSS Exam</p>
                  <p class="text-xs text-on-surface-variant">
                    October 24th, 2024
                  </p>
                </div>
              </div>
            </div>
            <div class="space-y-4">
              <h4
                class="text-xs font-bold uppercase tracking-widest text-on-surface-variant"
              >
                Completion Rate
              </h4>
              <div class="relative pt-4">
                <div class="flex items-center justify-between mb-2">
                  <span class="text-2xl font-extrabold text-on-surface"
                    >24%</span
                  >
                  <span class="text-xs text-on-surface-variant font-bold"
                    >4 / 17 Weeks</span
                  >
                </div>
                <div
                  class="w-full bg-surface-container-highest rounded-full h-3"
                >
                  <div
                    class="bg-primary h-full rounded-full transition-all"
                    style="width: 24%"
                  ></div>
                </div>
              </div>
            </div>
          </div>
        </section>
        <!-- Footer -->
        <footer
          class="mt-auto py-12 border-t border-outline-variant/10 flex flex-col md:flex-row items-center justify-between gap-8"
        >
          <div class="flex flex-col items-center md:items-start gap-1">
            <p class="text-on-surface-variant text-sm">
              © <span id="currentYear"></span> Academic Dashboard. Created by Roach Solutions.
            </p>
          </div>
          <div class="flex items-center gap-8">
            <a
              class="text-xs font-bold uppercase tracking-widest text-on-surface-variant hover:text-primary transition-all"
              href="#"
              >Privacy Policy</a
            >
            <a
              class="text-xs font-bold uppercase tracking-widest text-on-surface-variant hover:text-primary transition-all"
              href="#"
              >Terms of Service</a
            >
            <a
              class="text-xs font-bold uppercase tracking-widest text-on-surface-variant hover:text-primary transition-all"
              href="#"
              >Accessibility</a
            >
          </div>
        </footer>
      </main>
    </div>
    <script>
      document.getElementById('currentYear').textContent = new Date().getFullYear();
      
      // Theme toggle functionality
      const themeToggle = document.getElementById('themeToggle');
      const body = document.body;
      
      // Check for saved theme preference or default to light mode
      const currentTheme = localStorage.getItem('theme') || 'light';
      if (currentTheme === 'dark') {
        body.classList.add('dark');
      }
      
      themeToggle.addEventListener('click', () => {
        body.classList.toggle('dark');
        
        // Save theme preference
        const theme = body.classList.contains('dark') ? 'dark' : 'light';
        localStorage.setItem('theme', theme);
      });

      // Action menu toggle
      function toggleActionMenu(courseId) {
        const menu = document.getElementById(`action-menu-${courseId}`);
        // Close all other menus
        document.querySelectorAll('[id^="action-menu-"]').forEach(m => {
          if (m.id !== `action-menu-${courseId}`) {
            m.classList.add('hidden');
          }
        });
        menu.classList.toggle('hidden');
      }

      // Close menus when clicking outside
      document.addEventListener('click', function(e) {
        if (!e.target.closest('[id^="action-menu-"]') && !e.target.closest('button')) {
          document.querySelectorAll('[id^="action-menu-"]').forEach(m => {
            m.classList.add('hidden');
          });
        }
      });

      // View course details
      async function viewCourse(courseId) {
        try {
          const response = await fetch(`Controllers/curriculumController.php?action=getCourse&id=${courseId}`);
          const data = await response.json();
          
          if (data.success && data.course) {
            const course = data.course;
            Swal.fire({
              title: '',
              html: `
                <div class="course-details-modal">
                  <div class="course-header" style="background: linear-gradient(135deg, ${course.color}, ${course.color}dd)">
                    <div class="course-header-content">
                      <h2 class="course-modal-title">${course.course_name}</h2>
                      <p class="course-modal-code">${course.course_code}</p>
                    </div>
                    <span class="course-modal-badge">${course.status.charAt(0).toUpperCase() + course.status.slice(1)}</span>
                  </div>
                  
                  <table class="course-details-table">
                    <tbody>
                      <tr>
                        <td class="table-label">Duration</td>
                        <td class="table-value">${course.duration_weeks} week${course.duration_weeks > 1 ? 's' : ''}</td>
                      </tr>
                      <tr>
                        <td class="table-label">Semester</td>
                        <td class="table-value">${course.semester_name}</td>
                      </tr>
                      <tr>
                        <td class="table-label">Semester Number</td>
                        <td class="table-value">Semester ${course.semester_number}</td>
                      </tr>
                      <tr>
                        <td class="table-label">Department</td>
                        <td class="table-value">${course.department_name}</td>
                      </tr>
                      ${course.description ? `
                      <tr>
                        <td class="table-label">Description</td>
                        <td class="table-value">${course.description}</td>
                      </tr>
                      ` : ''}
                    </tbody>
                  </table>
                </div>`,
              confirmButtonText: 'Close',
              confirmButtonColor: '#122c7c',
              allowOutsideClick: true,
              allowEscapeKey: true,
              width: 'auto',
              padding: '0',
              customClass: {
                popup: 'course-modal-popup'
              }
            });
          }
        } catch (error) {
          Swal.fire({
            icon: 'error',
            title: 'Error',
            text: 'Failed to load course details'
          });
        }
      }

      // Edit course
      async function editCourse(courseId) {
        console.log('Editing course ID:', courseId);
        try {
          const url = `Controllers/curriculumController.php?action=getCourse&id=${courseId}`;
          console.log('Fetching from:', url);
          
          const response = await fetch(url);
          console.log('Response status:', response.status);
          
          const text = await response.text();
          console.log('Response text:', text);
          
          const data = JSON.parse(text);
          console.log('Parsed data:', data);
          
          if (data.success && data.course) {
            const course = data.course;
            console.log('Course loaded:', course);
            
            // Open modal and switch to courses tab
            openCurriculumModal();
            showModalTab('courses');
            
            // Wait for the semester dropdown to be populated
            setTimeout(async () => {
              // Load semesters first
              await new Promise(resolve => {
                const checkInterval = setInterval(() => {
                  const select = document.getElementById('modalSemesterSelect');
                  if (select && select.options.length > 1) {
                    clearInterval(checkInterval);
                    resolve();
                  }
                }, 100);
                
                // Timeout after 5 seconds
                setTimeout(() => {
                  clearInterval(checkInterval);
                  resolve();
                }, 5000);
              });
              
              // Now populate the form
              const form = document.getElementById('modalCourseForm');
              if (!form) {
                console.error('Form not found');
                return;
              }
              
              form.querySelector('[name="course_code"]').value = course.course_code;
              form.querySelector('[name="course_name"]').value = course.course_name;
              form.querySelector('[name="duration_weeks"]').value = course.duration_weeks;
              form.querySelector('[name="status"]').value = course.status;
              form.querySelector('[name="color"]').value = course.color;
              form.querySelector('[name="description"]').value = course.description || '';
              
              // Set semester after options are loaded
              const semesterSelect = form.querySelector('[name="semester_id"]');
              semesterSelect.value = course.semester_id;
              
              // Change form to update mode
              form.dataset.editId = courseId;
              form.querySelector('button[type="submit"]').textContent = 'Update Course';
              
              console.log('Form populated successfully');
            }, 300);
          } else {
            console.error('Error response:', data);
            Swal.fire({
              icon: 'error',
              title: 'Error',
              text: data.message || 'Failed to load course data'
            });
          }
        } catch (error) {
          console.error('Edit course error:', error);
          Swal.fire({
            icon: 'error',
            title: 'Error',
            text: 'Failed to load course data: ' + error.message
          });
        }
      }

      // Delete course from table
      async function deleteCourseFromTable(courseId) {
        const result = await Swal.fire({
          title: 'Are you sure?',
          text: "You won't be able to revert this!",
          icon: 'warning',
          showCancelButton: true,
          confirmButtonColor: '#122c7c',
          cancelButtonColor: '#d33',
          confirmButtonText: 'Yes, delete it!'
        });
        
        if (result.isConfirmed) {
          const formData = new FormData();
          formData.append('action', 'deleteCourse');
          formData.append('id', courseId);
          
          try {
            const response = await fetch('Controllers/curriculumController.php', {
              method: 'POST',
              body: formData
            });
            const data = await response.json();
            
            if (data.success) {
              Swal.fire({
                icon: 'success',
                title: 'Deleted!',
                text: data.message,
                showConfirmButton: false,
                timer: 1500
              }).then(() => {
                location.reload();
              });
            } else {
              Swal.fire({
                icon: 'error',
                title: 'Error',
                text: data.message
              });
            }
          } catch (error) {
            Swal.fire({
              icon: 'error',
              title: 'Error',
              text: 'Failed to delete course'
            });
          }
        }
      }
    </script>

    <!-- Curriculum Management Modal -->
    <div id="curriculumModal" class="fixed inset-0 bg-black/50 backdrop-blur-sm z-50 hidden items-center justify-center p-4">
      <div class="bg-surface-container-lowest rounded-lg max-w-6xl w-full max-h-[90vh] overflow-hidden shadow-2xl">
        <!-- Modal Header -->
        <div class="flex items-center justify-between p-6 border-b border-outline-variant/10">
          <h2 class="text-2xl font-bold text-on-surface">Curriculum Management</h2>
          <button onclick="closeCurriculumModal()" class="p-2 hover:bg-surface-container rounded-full transition-all">
            <span class="material-symbols-outlined">close</span>
          </button>
        </div>

        <!-- Modal Content -->
        <div class="overflow-y-auto max-h-[calc(90vh-80px)]">
          <!-- Tabs -->
          <div class="flex gap-2 p-6 pb-0 border-b border-outline-variant/10">
            <button class="modal-tab-button active px-6 py-3 rounded-t-lg font-bold transition-all" onclick="showModalTab('departments')">
              Departments
            </button>
            <button class="modal-tab-button px-6 py-3 rounded-t-lg font-bold transition-all" onclick="showModalTab('semesters')">
              Semesters
            </button>
            <button class="modal-tab-button px-6 py-3 rounded-t-lg font-bold transition-all" onclick="showModalTab('courses')">
              Courses
            </button>
          </div>

          <div class="p-6">
            <!-- Departments Tab -->
            <div id="modal-departments-tab" class="modal-tab-content">
              <div class="bg-surface-container rounded-lg p-6 mb-6">
                <h3 class="text-xl font-bold mb-4">Add Department</h3>
                <form id="modalDepartmentForm" class="grid grid-cols-2 gap-4">
                  <div>
                    <label class="block text-sm font-bold mb-2">Department Name</label>
                    <input type="text" name="name" required class="w-full px-4 py-3 rounded-lg border-2 border-outline-variant/30 focus:border-primary outline-none" placeholder="e.g., Computer Science">
                  </div>
                  <div>
                    <label class="block text-sm font-bold mb-2">Department Code</label>
                    <input type="text" name="code" required class="w-full px-4 py-3 rounded-lg border-2 border-outline-variant/30 focus:border-primary outline-none" placeholder="e.g., CS">
                  </div>
                  <div class="col-span-2">
                    <label class="block text-sm font-bold mb-2">Description</label>
                    <textarea name="description" rows="2" class="w-full px-4 py-3 rounded-lg border-2 border-outline-variant/30 focus:border-primary outline-none" placeholder="Department description"></textarea>
                  </div>
                  <div class="col-span-2">
                    <button type="submit" class="px-8 py-3 bg-gradient-to-br from-primary to-primary-container text-white rounded-full font-bold">
                      Add Department
                    </button>
                  </div>
                </form>
              </div>
              <div class="bg-surface-container rounded-lg p-6">
                <h3 class="text-xl font-bold mb-4">Departments List</h3>
                <div id="modalDepartmentsContent">Loading...</div>
              </div>
            </div>

            <!-- Semesters Tab -->
            <div id="modal-semesters-tab" class="modal-tab-content hidden">
              <div class="bg-surface-container rounded-lg p-6 mb-6">
                <h3 class="text-xl font-bold mb-4">Add Semester</h3>
                <form id="modalSemesterForm" class="grid grid-cols-2 gap-4">
                  <div>
                    <label class="block text-sm font-bold mb-2">Department</label>
                    <select name="department_id" required class="w-full px-4 py-3 rounded-lg border-2 border-outline-variant/30 focus:border-primary outline-none" id="modalDepartmentSelect">
                      <option value="">Select Department</option>
                    </select>
                  </div>
                  <div>
                    <label class="block text-sm font-bold mb-2">Semester Number</label>
                    <input type="number" name="semester_number" required min="1" class="w-full px-4 py-3 rounded-lg border-2 border-outline-variant/30 focus:border-primary outline-none" placeholder="e.g., 1">
                  </div>
                  <div class="col-span-2">
                    <label class="block text-sm font-bold mb-2">Semester Name</label>
                    <input type="text" name="name" required class="w-full px-4 py-3 rounded-lg border-2 border-outline-variant/30 focus:border-primary outline-none" placeholder="e.g., First Semester">
                  </div>
                  <div class="col-span-2">
                    <button type="submit" class="px-8 py-3 bg-gradient-to-br from-primary to-primary-container text-white rounded-full font-bold">
                      Add Semester
                    </button>
                  </div>
                </form>
              </div>
              <div class="bg-surface-container rounded-lg p-6">
                <h3 class="text-xl font-bold mb-4">Semesters List</h3>
                <div id="modalSemestersContent">Loading...</div>
              </div>
            </div>

            <!-- Courses Tab -->
            <div id="modal-courses-tab" class="modal-tab-content hidden">
              <div class="bg-surface-container rounded-lg p-6 mb-6">
                <h3 class="text-xl font-bold mb-4">Add Course</h3>
                <form id="modalCourseForm" class="grid grid-cols-2 gap-4">
                  <div>
                    <label class="block text-sm font-bold mb-2">Semester</label>
                    <select name="semester_id" required class="w-full px-4 py-3 rounded-lg border-2 border-outline-variant/30 focus:border-primary outline-none" id="modalSemesterSelect">
                      <option value="">Select Semester</option>
                    </select>
                  </div>
                  <div>
                    <label class="block text-sm font-bold mb-2">Course Code</label>
                    <input type="text" name="course_code" required class="w-full px-4 py-3 rounded-lg border-2 border-outline-variant/30 focus:border-primary outline-none" placeholder="e.g., CS101">
                  </div>
                  <div>
                    <label class="block text-sm font-bold mb-2">Course Name</label>
                    <input type="text" name="course_name" required class="w-full px-4 py-3 rounded-lg border-2 border-outline-variant/30 focus:border-primary outline-none" placeholder="e.g., Introduction to Programming">
                  </div>
                  <div>
                    <label class="block text-sm font-bold mb-2">Duration (Weeks)</label>
                    <input type="number" name="duration_weeks" required min="1" class="w-full px-4 py-3 rounded-lg border-2 border-outline-variant/30 focus:border-primary outline-none" placeholder="e.g., 12">
                  </div>
                  <div>
                    <label class="block text-sm font-bold mb-2">Status</label>
                    <select name="status" class="w-full px-4 py-3 rounded-lg border-2 border-outline-variant/30 focus:border-primary outline-none">
                      <option value="upcoming">Upcoming</option>
                      <option value="active">Active</option>
                      <option value="completed">Completed</option>
                    </select>
                  </div>
                  <div>
                    <label class="block text-sm font-bold mb-2">Color</label>
                    <input type="color" name="color" value="#122c7c" class="w-full h-12 rounded-lg border-2 border-outline-variant/30 focus:border-primary outline-none">
                  </div>
                  <div class="col-span-2">
                    <label class="block text-sm font-bold mb-2">Description</label>
                    <textarea name="description" rows="2" class="w-full px-4 py-3 rounded-lg border-2 border-outline-variant/30 focus:border-primary outline-none" placeholder="Course description"></textarea>
                  </div>
                  <div class="col-span-2">
                    <button type="submit" class="px-8 py-3 bg-gradient-to-br from-primary to-primary-container text-white rounded-full font-bold">
                      Add Course
                    </button>
                  </div>
                </form>
              </div>
              <div class="bg-surface-container rounded-lg p-6">
                <h3 class="text-xl font-bold mb-4">Courses List</h3>
                <div id="modalCoursesContent">Loading...</div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <style>
      .modal-tab-button.active {
        background: linear-gradient(135deg, #122c7c 0%, #2e4494 100%);
        color: white;
      }
      .modal-tab-button:not(.active) {
        background: transparent;
        color: #444651;
      }
      .modal-tab-button:not(.active):hover {
        background: #f2f4f6;
      }
      body.dark .modal-tab-button:not(.active) {
        color: #c5c5d3;
      }
      body.dark .modal-tab-button:not(.active):hover {
        background: #1f2326;
      }
      body.dark #curriculumModal .bg-surface-container-lowest {
        background-color: #1a1d1f;
      }
      body.dark #curriculumModal .bg-surface-container {
        background-color: #252a2e;
      }
      body.dark #curriculumModal .text-on-surface {
        color: #e0e3e5 !important;
      }
      body.dark #curriculumModal .text-on-surface-variant {
        color: #c5c5d3 !important;
      }
      body.dark #curriculumModal input,
      body.dark #curriculumModal textarea,
      body.dark #curriculumModal select {
        background-color: #1f2326;
        color: #e0e3e5;
        border-color: rgba(183, 196, 255, 0.2);
      }
      body.dark #curriculumModal input:focus,
      body.dark #curriculumModal textarea:focus,
      body.dark #curriculumModal select:focus {
        background-color: #252a2e;
        border-color: #b7c4ff;
      }
      body.dark #curriculumModal input::placeholder,
      body.dark #curriculumModal textarea::placeholder {
        color: #757682;
      }
      body.dark #curriculumModal label {
        color: #e0e3e5 !important;
      }
      body.dark #curriculumModal h2,
      body.dark #curriculumModal h3,
      body.dark #curriculumModal h4 {
        color: #e0e3e5 !important;
      }
      body.dark #curriculumModal p {
        color: #c5c5d3;
      }
      body.dark #curriculumModal .border-outline-variant\/20 {
        border-color: rgba(183, 196, 255, 0.2);
      }
      body.dark #curriculumModal .border-outline-variant\/10 {
        border-color: rgba(183, 196, 255, 0.1);
      }

      /* Course Details Modal Styles */
      .course-modal-popup {
        padding: 0 !important;
        border-radius: 1rem !important;
        overflow: hidden !important;
        background: transparent !important;
        box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3) !important;
      }
      
      .course-details-modal {
        text-align: left;
        padding: 0;
        overflow: hidden;
        border-radius: 1rem;
        background: rgba(255, 255, 255, 0.7);
        backdrop-filter: blur(16px);
        border: 1px solid rgba(197, 197, 211, 0.15);
      }
      
      .course-header {
        padding: 1.5rem;
        color: white;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 1.5rem;
      }
      
      .course-header-content {
        flex: 1;
      }
      
      .course-modal-title {
        font-size: 1.25rem;
        font-weight: 800;
        margin: 0 0 0.25rem 0;
        color: white;
      }
      
      .course-modal-code {
        font-size: 0.8rem;
        margin: 0;
        opacity: 0.9;
        font-weight: 500;
      }
      
      .course-modal-badge {
        display: inline-block;
        padding: 0.4rem 0.8rem;
        background: rgba(255, 255, 255, 0.25);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(255, 255, 255, 0.3);
        border-radius: 999px;
        font-size: 0.7rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        white-space: nowrap;
      }
      
      .course-details-table {
        width: 100%;
        border-collapse: collapse;
        background: rgba(100, 110, 140, 0.6);
      }
      
      .course-details-table tbody tr {
        border-bottom: 1px solid rgba(255, 255, 255, 0.1);
      }
      
      .course-details-table tbody tr:last-child {
        border-bottom: none;
      }
      
      .course-details-table tbody tr:hover {
        background: rgba(255, 255, 255, 0.05);
      }
      
      .table-label {
        padding: 0.875rem 1.25rem;
        font-weight: 600;
        color: rgba(255, 255, 255, 0.8);
        font-size: 0.8rem;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        width: 35%;
        background: rgba(0, 0, 0, 0.1);
      }
      
      .table-value {
        padding: 0.875rem 1.25rem;
        color: white;
        font-weight: 500;
        font-size: 0.95rem;
      }
      
      /* Dark mode styles */
      body.dark .course-details-modal {
        background: rgba(25, 28, 30, 0.9);
        border: 1px solid rgba(183, 196, 255, 0.15);
      }
      
      body.dark .course-details-table {
        background: rgba(45, 55, 85, 0.7);
      }
      
      body.dark .table-label {
        color: rgba(183, 196, 255, 0.8);
        background: rgba(0, 0, 0, 0.2);
      }
      
      body.dark .table-value {
        color: #e0e3e5;
      }
      
      body.dark .details-table {
        border-color: rgba(183, 196, 255, 0.2);
      }
      
      body.dark .details-table tbody tr:not(:last-child) {
        border-bottom-color: rgba(183, 196, 255, 0.1);
      }
      
      body.dark .label-cell {
        background-color: #1a1d1f;
        color: #c5c5d3;
      }
      
      body.dark .value-cell {
        background-color: #0f1419;
        color: #e0e3e5;
      }
      
      body.dark .course-details-title {
        color: #b7c4ff !important;
      }
      
      body.dark .status-active {
        background-color: rgba(16, 185, 129, 0.2);
        color: #6ee7b7;
      }
      
      body.dark .status-upcoming {
        background-color: rgba(59, 130, 246, 0.2);
        color: #93c5fd;
      }
      
      body.dark .status-completed {
        background-color: rgba(156, 163, 175, 0.2);
        color: #d1d5db;
      }
    </style>

    <script src="js/curriculum-modal.js"></script>
  </body>
</html>
