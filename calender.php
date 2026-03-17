<?php
require_once 'include/dbconnect.php';

// Fetch all batches with colors
$query = "SELECT b.*, d.name as department_name, s.name as semester_name,
          CASE 
            WHEN b.id % 8 = 0 THEN '#122c7c'
            WHEN b.id % 8 = 1 THEN '#4858ab'
            WHEN b.id % 8 = 2 THEN '#2e4494'
            WHEN b.id % 8 = 3 THEN '#ba1a1a'
            WHEN b.id % 8 = 4 THEN '#30343d'
            WHEN b.id % 8 = 5 THEN '#757682'
            WHEN b.id % 8 = 6 THEN '#27378a'
            ELSE '#474a54'
          END as color
          FROM batches b 
          JOIN departments d ON b.department_id = d.id 
          JOIN semesters s ON b.semester_id = s.id 
          ORDER BY b.start_date DESC";
$result = $conn->query($query);
$batches = [];
while ($row = $result->fetch_assoc()) {
    $batches[] = $row;
}

$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>Calendar - Academic Dashboard</title>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet" />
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
      body.dark {
        background-color: #0f1419;
        color: #e0e3e5;
      }
      body.dark .liquid-glass {
        background: rgba(25, 28, 30, 0.8);
        border: 1px solid rgba(183, 196, 255, 0.15);
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.3);
      }
      body.dark .bg-surface-container-lowest {
        background-color: #1a1d1f !important;
      }
      body.dark .bg-surface-container-low {
        background-color: #1f2326 !important;
      }
      body.dark .bg-surface-container {
        background-color: #252a2e !important;
      }
      body.dark .border-outline-variant\/10 {
        border-color: rgba(183, 196, 255, 0.1) !important;
      }
      body.dark .border-outline-variant\/30 {
        border-color: rgba(183, 196, 255, 0.3) !important;
      }
      body.dark .hover\:bg-surface-container:hover {
        background-color: #252a2e !important;
      }
      body.dark .hover\:bg-primary\/10:hover {
        background-color: rgba(183, 196, 255, 0.1) !important;
      }
      body.dark .hover\:bg-red-100:hover {
        background-color: rgba(239, 68, 68, 0.1) !important;
      }
      body.dark .organic-blob {
        opacity: 0.08;
      }
      body.dark .text-on-surface {
        color: #e0e3e5 !important;
      }
      body.dark .text-on-surface-variant {
        color: #c5c5d3 !important;
      }
      body.dark .text-primary {
        color: #b7c4ff !important;
      }
      body.dark input,
      body.dark textarea,
      body.dark select {
        background-color: #1f2326 !important;
        color: #e0e3e5 !important;
        border-color: rgba(183, 196, 255, 0.2) !important;
      }
      body.dark input:focus,
      body.dark textarea:focus,
      body.dark select:focus {
        background-color: #252a2e !important;
        border-color: #b7c4ff !important;
      }
      body.dark input::placeholder,
      body.dark textarea::placeholder {
        color: #757682 !important;
      }
      body.dark label {
        color: #e0e3e5 !important;
      }
      body.dark h1, body.dark h2, body.dark h3, body.dark h4, body.dark h5, body.dark h6 {
        color: #e0e3e5 !important;
      }
      body.dark p {
        color: #c5c5d3 !important;
      }
      body.dark button {
        color: inherit !important;
      }
      body.dark table {
        color: #e0e3e5;
      }
      body.dark table th {
        color: #c5c5d3 !important;
      }
      body.dark table td {
        border-color: rgba(183, 196, 255, 0.15) !important;
      }
      body.dark table tbody tr:hover td {
        background-color: rgba(183, 196, 255, 0.05) !important;
      }
      .calendar-table {
        background: rgba(255, 255, 255, 0.7);
        backdrop-filter: blur(16px);
        border: 1px solid rgba(197, 197, 211, 0.15);
      }
      body.dark .calendar-table {
        background: rgba(25, 28, 30, 0.8);
        border: 1px solid rgba(183, 196, 255, 0.15);
      }
      .calendar-cell {
        position: relative;
        background: rgba(255, 255, 255, 0.5);
        transition: all 0.2s ease;
      }
      .calendar-cell:hover {
        background: rgba(255, 255, 255, 0.7);
      }
      body.dark .calendar-cell {
        background: rgba(45, 49, 51, 0.5);
      }
      body.dark .calendar-cell:hover {
        background: rgba(45, 49, 51, 0.8);
      }
      .course-block {
        display: inline-block;
        width: 100%;
        padding: 0.4rem 0.5rem;
        border-radius: 0.4rem;
        font-size: 0.7rem;
        font-weight: 600;
        color: white;
        text-align: center;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
        cursor: pointer;
        transition: all 0.2s ease;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
      }
      .course-block:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
      }
      .calendar-container {
        margin-top: 1.5rem;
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
    <div class="organic-blob bg-primary-fixed w-[600px] h-[600px] -top-48 -left-24"></div>
    <div class="organic-blob bg-secondary-fixed-dim w-[500px] h-[500px] bottom-0 right-0"></div>

    <div class="flex min-h-screen">
      <!-- SideNavBar -->
      <aside class="w-72 liquid-glass h-screen sticky top-0 flex flex-col z-50">
        <div class="p-8">
          <div class="flex items-center gap-3 mb-12">
            <div class="w-10 h-10 rounded-lg bg-primary flex items-center justify-center">
              <span class="material-symbols-outlined text-white" style="font-variation-settings: 'FILL' 1">school</span>
            </div>
            <div>
              <h2 class="text-on-surface font-headline font-bold text-lg leading-none">Academic Portal</h2>
              <p class="text-on-surface-variant text-xs mt-1">University System</p>
            </div>
          </div>
          <nav class="space-y-2">
            <a class="flex items-center gap-4 px-4 py-3 rounded-full text-on-surface-variant hover:bg-surface-container-high transition-all" href="dashboard.php">
              <span class="material-symbols-outlined">dashboard</span>
              <span class="font-label text-sm font-bold uppercase tracking-wider">Dashboard</span>
            </a>
            <a class="flex items-center gap-4 px-4 py-3 rounded-full bg-primary-fixed text-primary transition-all" href="calender.php">
              <span class="material-symbols-outlined" style="font-variation-settings: 'FILL' 1">calendar_month</span>
              <span class="font-label text-sm font-bold uppercase tracking-wider">Calendar</span>
            </a>
            <a class="flex items-center gap-4 px-4 py-3 rounded-full text-on-surface-variant hover:bg-surface-container-high transition-all" href="schedule.php">
              <span class="material-symbols-outlined">event_note</span>
              <span class="font-label text-sm font-bold uppercase tracking-wider">Schedule</span>
            </a>
            <a class="flex items-center gap-4 px-4 py-3 rounded-full text-on-surface-variant hover:bg-surface-container-high transition-all" href="focus.php">
              <span class="material-symbols-outlined">center_focus_strong</span>
              <span class="font-label text-sm font-bold uppercase tracking-wider">Focus</span>
            </a>
          </nav>
        </div>
        <div class="mt-auto p-8 border-t border-outline-variant/10">
          <div class="space-y-2">
            <a class="flex items-center gap-4 px-4 py-2 text-on-surface-variant hover:text-primary transition-all" href="#">
              <span class="material-symbols-outlined">help</span>
              <span class="font-label text-xs font-bold uppercase tracking-wider">Help</span>
            </a>
            <a class="flex items-center gap-4 px-4 py-2 text-on-surface-variant hover:text-error transition-all" href="index.php">
              <span class="material-symbols-outlined text-error">logout</span>
              <span class="font-label text-xs font-bold uppercase tracking-wider">Logout</span>
            </a>
          </div>
        </div>
      </aside>

      <!-- Main Content -->
      <main class="flex-1 px-12 py-8 overflow-y-auto">
        <!-- Header -->
        <header class="flex items-center justify-between mb-16">
          <div class="flex items-center gap-8 flex-1">
            <h1 class="text-on-surface font-headline font-extrabold text-2xl">Academic Dashboard</h1>
            <div class="relative flex-1 max-w-md">
              <span class="material-symbols-outlined absolute left-4 top-1/2 -translate-y-1/2 text-outline">search</span>
              <input class="w-full bg-surface-container-low border-none rounded-full py-3 pl-12 pr-6 text-sm focus:ring-2 focus:ring-primary/5 transition-all outline-none" placeholder="Search resources..." type="text" />
            </div>
          </div>
          <div class="flex items-center gap-6">
            <button class="text-on-surface-variant hover:text-primary transition-all">
              <span class="material-symbols-outlined">notifications</span>
            </button>
            <button class="text-on-surface-variant hover:text-primary transition-all">
              <span class="material-symbols-outlined">settings</span>
            </button>
            <div class="w-10 h-10 rounded-full overflow-hidden bg-surface-container-highest">
              <img class="w-full h-full object-cover" src="https://lh3.googleusercontent.com/aida-public/AB6AXuCUYvEqgtG6tB-LQJBY-iqPLNGfP0HIqNw0_hhSVC8yCtPKpFdMbJCwFzBIsu_m1oWbKqkybH3JvWmEIKsGAHnc3eyRg09Ub-he2xjok6og3I0gPLTKAn8wrwb2UL6vd38pl4xBL4NmPLWtFCVYXGh66RIzFGAmCrewF73pQl4ZuvUZ9UaNhERRCkZOE8jLTCQ7sdGYrZVFFIg7wouqlzQ9-8qCudm4ldruphbzOV-mkSAGobnrwpuoKEodYPoRNKG7waKNXJGDRsM" />
            </div>
          </div>
        </header>

        <!-- Editorial Header -->
        <section class="mb-12">
          <div class="grid grid-cols-12 gap-8 items-end">
            <div class="col-span-12 lg:col-span-8">
              <p class="text-primary font-bold uppercase tracking-widest text-xs mb-4">Batch Management</p>
              <h2 class="text-4xl font-headline font-extrabold text-on-surface mb-6">Course Batch Calendar</h2>
              <p class="text-on-surface-variant text-lg max-w-2xl leading-relaxed">Create and manage course batches with automatic schedule generation. View course timelines and track batch progress.</p>
            </div>
            <div class="col-span-12 lg:col-span-4 flex justify-end gap-4 pb-2">
              <button onclick="openAddBatchModal()" class="flex items-center gap-2 px-6 py-3 rounded-full btn-primary-gradient text-white font-bold text-xs uppercase tracking-widest transition-all hover:scale-105">
                <span class="material-symbols-outlined text-sm">add</span>
                Add Batch
              </button>
            </div>
          </div>
        </section>

        <!-- Unified Calendar View -->
        <div class="space-y-6">
          <?php if (empty($batches)): ?>
            <div class="liquid-glass rounded-lg p-12 text-center">
              <span class="material-symbols-outlined text-6xl opacity-20">calendar_month</span>
              <p class="text-lg text-on-surface-variant mt-4">No batches created yet. <button onclick="openAddBatchModal()" class="text-primary font-bold hover:underline">Create your first batch</button></p>
            </div>
          <?php else: ?>
            <!-- Calendar Navigation -->
            <div class="liquid-glass rounded-lg p-6">
              <div class="flex items-center justify-between mb-6">
                <button onclick="previousMonth()" class="p-3 rounded-full hover:bg-surface-container text-on-surface transition-all">
                  <span class="material-symbols-outlined">chevron_left</span>
                </button>
                <h2 id="currentMonthYear" class="text-2xl font-bold text-on-surface"></h2>
                <button onclick="nextMonth()" class="p-3 rounded-full hover:bg-surface-container text-on-surface transition-all">
                  <span class="material-symbols-outlined">chevron_right</span>
                </button>
              </div>
              
              <!-- Calendar Grid -->
              <div id="unifiedCalendar" class="calendar-table rounded-lg overflow-hidden">
                <!-- Calendar will be generated here -->
              </div>
            </div>
            
            <!-- Batch Legend -->
            <div class="liquid-glass rounded-lg p-6">
              <h3 class="text-lg font-bold text-on-surface mb-4">Active Batches</h3>
              <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                <?php foreach ($batches as $batch): ?>
                  <div class="flex items-center gap-3 p-3 rounded-lg bg-surface-container-low/30">
                    <div class="w-4 h-4 rounded" style="background-color: <?php echo $batch['color'] ?? '#122c7c'; ?>"></div>
                    <div class="flex-1">
                      <p class="font-bold text-sm text-on-surface"><?php echo htmlspecialchars($batch['batch_name']); ?></p>
                      <p class="text-xs text-on-surface-variant"><?php echo htmlspecialchars($batch['department_name']); ?> - <?php echo htmlspecialchars($batch['semester_name']); ?></p>
                    </div>
                    <button onclick="deleteBatch(<?php echo $batch['id']; ?>)" class="p-1 rounded-full hover:bg-red-100 text-red-500 transition-all" title="Delete Batch">
                      <span class="material-symbols-outlined text-sm">delete</span>
                    </button>
                  </div>
                <?php endforeach; ?>
              </div>
            </div>
          <?php endif; ?>
        </div>

        <!-- Footer -->
        <footer class="mt-auto py-12 border-t border-outline-variant/10 flex flex-col md:flex-row items-center justify-between gap-8">
          <div class="flex flex-col items-center md:items-start gap-1">
            <p class="text-on-surface-variant text-sm">© <span id="currentYear"></span> Academic Dashboard. Created by Roach Solutions.</p>
          </div>
          <div class="flex items-center gap-8">
            <a class="text-xs font-bold uppercase tracking-widest text-on-surface-variant hover:text-primary transition-all" href="#">Privacy Policy</a>
            <a class="text-xs font-bold uppercase tracking-widest text-on-surface-variant hover:text-primary transition-all" href="#">Terms of Service</a>
            <a class="text-xs font-bold uppercase tracking-widest text-on-surface-variant hover:text-primary transition-all" href="#">Accessibility</a>
          </div>
        </footer>
      </main>
    </div>

    <!-- Add Batch Modal -->
    <div id="addBatchModal" class="fixed inset-0 bg-black/50 backdrop-blur-sm z-50 hidden items-center justify-center p-4">
      <div class="bg-surface-container-lowest rounded-lg max-w-2xl w-full max-h-[90vh] overflow-hidden shadow-2xl liquid-glass">
        <div class="flex items-center justify-between p-6 border-b border-outline-variant/10">
          <h2 class="text-2xl font-bold text-on-surface">Add New Batch</h2>
          <button onclick="closeAddBatchModal()" class="p-2 hover:bg-surface-container rounded-full transition-all">
            <span class="material-symbols-outlined">close</span>
          </button>
        </div>

        <div class="overflow-y-auto max-h-[calc(90vh-80px)] p-6">
          <form id="addBatchForm" class="grid grid-cols-2 gap-4">
            <div>
              <label class="block text-sm font-bold mb-2">Batch Name</label>
              <input type="text" name="batch_name" required class="w-full px-4 py-3 rounded-lg border-2 border-outline-variant/30 focus:border-primary outline-none" placeholder="e.g., Batch A - 2024">
            </div>
            <div>
              <label class="block text-sm font-bold mb-2">Department</label>
              <select name="department_id" required class="w-full px-4 py-3 rounded-lg border-2 border-outline-variant/30 focus:border-primary outline-none" id="batchDepartmentSelect">
                <option value="">Select Department</option>
              </select>
            </div>
            <div>
              <label class="block text-sm font-bold mb-2">Semester</label>
              <select name="semester_id" required class="w-full px-4 py-3 rounded-lg border-2 border-outline-variant/30 focus:border-primary outline-none" id="batchSemesterSelect">
                <option value="">Select Semester</option>
              </select>
            </div>
            <div>
              <label class="block text-sm font-bold mb-2">Batch Type</label>
              <select name="batch_type" class="w-full px-4 py-3 rounded-lg border-2 border-outline-variant/30 focus:border-primary outline-none">
                <option value="weekdays">Weekdays (Mon-Fri)</option>
                <option value="weekends">Weekends (Sat-Sun)</option>
              </select>
            </div>
            <div>
              <label class="block text-sm font-bold mb-2">Start Date</label>
              <input type="date" name="start_date" required class="w-full px-4 py-3 rounded-lg border-2 border-outline-variant/30 focus:border-primary outline-none">
            </div>
            <div>
              <label class="block text-sm font-bold mb-2">Start Time</label>
              <input type="time" name="start_time" required class="w-full px-4 py-3 rounded-lg border-2 border-outline-variant/30 focus:border-primary outline-none">
            </div>
            <div>
              <label class="block text-sm font-bold mb-2">Duration (Hours)</label>
              <input type="number" name="duration_hours" required min="1" class="w-full px-4 py-3 rounded-lg border-2 border-outline-variant/30 focus:border-primary outline-none" placeholder="e.g., 2">
            </div>
            <div>
              <label class="block text-sm font-bold mb-2">Weekdays</label>
              <input type="text" name="weekdays" class="w-full px-4 py-3 rounded-lg border-2 border-outline-variant/30 focus:border-primary outline-none" placeholder="e.g., Mon, Wed, Fri">
            </div>
            <div class="col-span-2">
              <button type="submit" class="w-full px-8 py-3 bg-gradient-to-br from-primary to-primary-container text-white rounded-full font-bold">Create Batch</button>
            </div>
          </form>
        </div>
      </div>
    </div>

    <script src="js/batch-calendar.js"></script>
    <script>
      document.getElementById('currentYear').textContent = new Date().getFullYear();
      
      // Theme toggle
      const themeToggle = document.getElementById('themeToggle');
      const body = document.body;
      
      const currentTheme = localStorage.getItem('theme') || 'light';
      if (currentTheme === 'dark') {
        body.classList.add('dark');
      }
      
      themeToggle.addEventListener('click', () => {
        body.classList.toggle('dark');
        const theme = body.classList.contains('dark') ? 'dark' : 'light';
        localStorage.setItem('theme', theme);
      });
      
      // Load all batch calendars on page load
      document.addEventListener('DOMContentLoaded', loadAllBatchCalendars);
    </script>
</body>
</html>
