<!DOCTYPE html>

<html lang="en">
  <head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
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
              "on-primary-fixed": "#001452",
              "on-error": "#ffffff",
              "outline-variant": "#c5c5d3",
              "on-primary-fixed-variant": "#2a4090",
              "on-surface-variant": "#444651",
              secondary: "#4858ab",
              error: "#ba1a1a",
              "inverse-primary": "#b7c4ff",
              outline: "#757682",
              "on-surface": "#191c1e",
              "error-container": "#ffdad6",
              "surface-container": "#eceef0",
              "secondary-container": "#96a5ff",
              "on-secondary-container": "#27378a",
              "tertiary-fixed": "#e0e2ee",
              surface: "#f7f9fb",
              "surface-container-low": "#f2f4f6",
              "surface-container-highest": "#e0e3e5",
              background: "#f7f9fb",
              "on-tertiary-fixed-variant": "#434750",
              "surface-tint": "#4459aa",
              "on-tertiary-fixed": "#181b24",
              "tertiary-fixed-dim": "#c4c6d2",
              "on-secondary-fixed": "#00105b",
              "primary-container": "#2e4494",
              primary: "#122c7c",
              "on-tertiary": "#ffffff",
              "on-primary": "#ffffff",
              "primary-fixed": "#dde1ff",
              "on-background": "#191c1e",
              "on-secondary": "#ffffff",
              "on-primary-container": "#a6b6ff",
              "surface-variant": "#e0e3e5",
              "surface-bright": "#f7f9fb",
              "surface-container-lowest": "#ffffff",
              "secondary-fixed": "#dee0ff",
              tertiary: "#30343d",
              "primary-fixed-dim": "#b7c4ff",
              "on-error-container": "#93000a",
              "on-tertiary-container": "#b7bac5",
              "on-secondary-fixed-variant": "#2f3f92",
              "inverse-on-surface": "#eff1f3",
              "surface-dim": "#d8dadc",
              "tertiary-container": "#474a54",
              "secondary-fixed-dim": "#bac3ff",
              "surface-container-high": "#e6e8ea",
              "inverse-surface": "#2d3133",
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
      body.dark .text-on-surface {
        color: #e0e3e5;
      }
      body.dark .text-on-surface-variant {
        color: #c5c5d3;
      }
      body.dark .text-primary {
        color: #b7c4ff;
      }
      body.dark ::-webkit-scrollbar-thumb {
        background: #757682;
      }
      .liquid-glass {
        background: rgba(255, 255, 255, 0.65);
        backdrop-filter: blur(16px);
        -webkit-backdrop-filter: blur(16px);
        border: 1px solid rgba(197, 197, 211, 0.15);
        box-shadow: 0 20px 40px rgba(25, 28, 30, 0.06);
        transition: all 0.3s ease;
      }
      .organic-blob {
        position: absolute;
        z-index: -1;
        filter: blur(80px);
        border-radius: 9999px;
        opacity: 0.15;
        transition: opacity 0.3s ease;
      }
      .material-symbols-outlined {
        font-variation-settings:
          "FILL" 0,
          "wght" 400,
          "GRAD" 0,
          "opsz" 24;
      }
      .glass-inner-glow {
        box-shadow: inset 0 1px 1px rgba(255, 255, 255, 0.4);
      }
      ::-webkit-scrollbar {
        width: 6px;
      }
      ::-webkit-scrollbar-track {
        background: transparent;
      }
      ::-webkit-scrollbar-thumb {
        background: #c5c5d3;
        border-radius: 10px;
      }
      /* Theme toggle button */
      .theme-toggle {
        position: fixed;
        bottom: 2rem;
        right: 2rem;
        z-index: 50;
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
  <body class="text-on-surface font-body min-h-screen flex">
    <!-- Theme Toggle Button -->
    <button class="theme-toggle" id="themeToggle" aria-label="Toggle theme">
      <span class="material-symbols-outlined dark-icon">dark_mode</span>
      <span class="material-symbols-outlined light-icon">light_mode</span>
    </button>
    <!-- Background Decoration -->
    <div
      class="organic-blob bg-primary-fixed w-[500px] h-[500px] -top-20 -left-20"
    ></div>
    <div
      class="organic-blob bg-secondary-fixed-dim w-[400px] h-[400px] bottom-10 right-10"
    ></div>
    <!-- SideNavBar -->
    <aside class="w-72 h-screen sticky top-0 flex flex-col liquid-glass z-20">
      <div class="p-8 flex items-center gap-4">
        <div
          class="w-12 h-12 bg-primary rounded-lg flex items-center justify-center text-white"
        >
          <span class="material-symbols-outlined">school</span>
        </div>
        <div>
          <h2 class="text-on-surface font-headline font-bold text-sm">
            Academic Portal
          </h2>
          <p class="text-on-surface-variant text-xs">University System</p>
        </div>
      </div>
      <nav class="flex-1 px-4 py-4 space-y-2">
        <a
          class="flex items-center gap-4 px-4 py-3 rounded-full bg-primary text-white shadow-lg transition-all duration-300"
          href="dashboard.php"
        >
          <span class="material-symbols-outlined">dashboard</span>
          <span class="font-label text-sm">Dashboard</span>
        </a>
        <a
          class="flex items-center gap-4 px-4 py-3 rounded-full text-on-surface-variant hover:bg-surface-container transition-all duration-300"
          href="calender.php"
        >
          <span class="material-symbols-outlined">calendar_month</span>
          <span class="font-label text-sm">Calendar</span>
        </a>
        <a
          class="flex items-center gap-4 px-4 py-3 rounded-full text-on-surface-variant hover:bg-surface-container transition-all duration-300"
          href="schedule.php"
        >
          <span class="material-symbols-outlined">event_note</span>
          <span class="font-label text-sm">Schedule</span>
        </a>
        <a
          class="flex items-center gap-4 px-4 py-3 rounded-full text-on-surface-variant hover:bg-surface-container transition-all duration-300"
          href="focus.php"
        >
          <span class="material-symbols-outlined">center_focus_strong</span>
          <span class="font-label text-sm">Focus</span>
        </a>
      </nav>
      <div class="p-4 border-t border-outline-variant/10">
        <a
          class="flex items-center gap-4 px-4 py-3 rounded-full text-on-surface-variant hover:bg-surface-container transition-all duration-300"
          href="#"
        >
          <span class="material-symbols-outlined">help</span>
          <span class="font-label text-sm">Help</span>
        </a>
        <a
          class="flex items-center gap-4 px-4 py-3 rounded-full text-error hover:bg-error-container/20 transition-all duration-300"
          href="index.php"
        >
          <span class="material-symbols-outlined">logout</span>
          <span class="font-label text-sm">Logout</span>
        </a>
      </div>
    </aside>
    <main class="flex-1 flex flex-col min-w-0">
      <!-- TopNavBar -->
      <header
        class="h-20 flex items-center justify-between px-12 liquid-glass z-10 sticky top-0"
      >
        <div class="flex items-center gap-8 flex-1">
          <h1
            class="text-on-surface font-headline font-extrabold text-xl tracking-tight"
          >
            Academic Dashboard
          </h1>
          <div class="relative w-96">
            <span
              class="material-symbols-outlined absolute left-4 top-1/2 -translate-y-1/2 text-on-surface-variant"
              >search</span
            >
            <input
              class="w-full pl-12 pr-4 py-2 bg-surface-container-low border-none rounded-full focus:ring-2 focus:ring-primary/20 text-sm"
              placeholder="Search research, grants..."
              type="text"
            />
          </div>
        </div>
        <div class="flex items-center gap-6">
          <nav class="hidden xl:flex items-center gap-8 mr-8">
            <a
              class="text-sm font-bold text-on-surface-variant hover:text-primary transition-colors"
              href="#"
              >Research</a
            >
            <a
              class="text-sm font-bold text-on-surface-variant hover:text-primary transition-colors"
              href="#"
              >Grants</a
            >
            <a
              class="text-sm font-bold text-on-surface-variant hover:text-primary transition-colors"
              href="#"
              >Library</a
            >
          </nav>
          <button class="relative text-on-surface-variant hover:text-primary">
            <span class="material-symbols-outlined">notifications</span>
            <span
              class="absolute top-0 right-0 w-2 h-2 bg-error rounded-full"
            ></span>
          </button>
          <button class="text-on-surface-variant hover:text-primary">
            <span class="material-symbols-outlined">settings</span>
          </button>
          <div
            class="w-10 h-10 rounded-full overflow-hidden border-2 border-primary/20"
          >
            <img
              alt="User Profile Avatar"
              class="w-full h-full object-cover"
              data-alt="Close up of a professional portrait"
              src="https://lh3.googleusercontent.com/aida-public/AB6AXuACE9eg05SYVCw8X1hsmgO010pB35y59tJikD_GC4xVQqmi3SaaGGSWsn3CPBbkglkoiCAsUEzBu7-QnvwrMkwhWyfoHBg7pbM6Vyq8Xk-6QRh-S_cj1VDMES5XnZ6FHSAu1pK3sQM3-63OK9YuQyrdrzXZYfSjYUTWUesPpdn7fCQtlP81pJFLhm9ZQepx9j19-4q26M3x7JqxZTNls_uP37cIlZWE95ze5awYCzSRLFuVJhP1BAX7LpAFib6MD1BoSuQbs3kesMY"
            />
          </div>
        </div>
      </header>
      <div class="p-12 space-y-12">
        <!-- Hero / Planner Header -->
        <section class="grid grid-cols-1 lg:grid-cols-3 gap-8">
          <div class="lg:col-span-2 space-y-4">
            <h2
              class="text-5xl font-headline font-extrabold text-primary tracking-tighter"
            >
              Course Schedule Planner
            </h2>
            <p
              class="text-on-surface-variant text-lg max-w-2xl leading-relaxed"
            >
              Optimize your academic journey with our intelligent planner.
              Select your term start date to begin generating your curated
              schedule.
            </p>
          </div>
          <div
            class="liquid-glass p-8 rounded-lg flex flex-col justify-center space-y-6"
          >
            <div class="space-y-2">
              <label
                class="text-xs font-bold uppercase tracking-wider text-on-surface-variant"
                >Term Start Date</label
              >
              <div class="relative">
                <span
                  class="material-symbols-outlined absolute left-4 top-1/2 -translate-y-1/2 text-primary"
                  >calendar_today</span
                >
                <input
                  class="w-full pl-12 pr-4 py-4 bg-surface-container-lowest border-none rounded-lg focus:ring-2 focus:ring-primary/20 text-sm font-medium"
                  type="date"
                />
              </div>
            </div>
            <button
              class="w-full py-4 bg-gradient-to-br from-primary to-primary-container text-white rounded-full font-bold shadow-lg hover:scale-[1.02] active:scale-95 transition-all glass-inner-glow flex items-center justify-center gap-2"
            >
              <span class="material-symbols-outlined text-xl">auto_fix</span>
              Generate Optimal Schedule
            </button>
          </div>
        </section>
        <!-- Bento Layout Main Content -->
        <div class="grid grid-cols-12 gap-8">
          <!-- Calendar View -->
          <section class="col-span-12 xl:col-span-8 space-y-6">
            <div class="flex items-center justify-between">
              <h3 class="text-2xl font-headline font-bold text-on-surface">
                Weekly Overview
              </h3>
              <div class="flex gap-2">
                <button
                  class="p-2 rounded-full hover:bg-surface-container-high text-on-surface-variant transition-colors"
                >
                  <span class="material-symbols-outlined">chevron_left</span>
                </button>
                <button
                  class="p-2 rounded-full hover:bg-surface-container-high text-on-surface-variant transition-colors"
                >
                  <span class="material-symbols-outlined">chevron_right</span>
                </button>
              </div>
            </div>
            <div class="liquid-glass rounded-lg overflow-hidden">
              <!-- Calendar Header -->
              <div
                class="grid grid-cols-6 border-b border-outline-variant/10 bg-surface-container-low/50"
              >
                <div class="p-4 border-r border-outline-variant/10"></div>
                <div
                  class="p-4 text-center font-bold text-xs uppercase tracking-widest text-on-surface-variant"
                >
                  Mon
                </div>
                <div
                  class="p-4 text-center font-bold text-xs uppercase tracking-widest text-on-surface-variant"
                >
                  Tue
                </div>
                <div
                  class="p-4 text-center font-bold text-xs uppercase tracking-widest text-on-surface-variant"
                >
                  Wed
                </div>
                <div
                  class="p-4 text-center font-bold text-xs uppercase tracking-widest text-on-surface-variant"
                >
                  Thu
                </div>
                <div
                  class="p-4 text-center font-bold text-xs uppercase tracking-widest text-on-surface-variant"
                >
                  Fri
                </div>
              </div>
              <!-- Calendar Grid -->
              <div class="grid grid-cols-6 h-[600px] overflow-y-auto">
                <!-- Time Column -->
                <div
                  class="flex flex-col border-r border-outline-variant/10 bg-surface-container-low/30"
                >
                  <div
                    class="h-20 p-4 text-[10px] font-bold text-outline text-right"
                  >
                    08:00 AM
                  </div>
                  <div
                    class="h-20 p-4 text-[10px] font-bold text-outline text-right"
                  >
                    10:00 AM
                  </div>
                  <div
                    class="h-20 p-4 text-[10px] font-bold text-outline text-right"
                  >
                    12:00 PM
                  </div>
                  <div
                    class="h-20 p-4 text-[10px] font-bold text-outline text-right"
                  >
                    02:00 PM
                  </div>
                  <div
                    class="h-20 p-4 text-[10px] font-bold text-outline text-right"
                  >
                    04:00 PM
                  </div>
                  <div
                    class="h-20 p-4 text-[10px] font-bold text-outline text-right"
                  >
                    06:00 PM
                  </div>
                </div>
                <!-- Day Columns with Content -->
                <div class="relative border-r border-outline-variant/10">
                  <div
                    class="absolute top-[10%] left-2 right-2 p-3 rounded-lg bg-primary-fixed/50 border-l-4 border-primary shadow-sm"
                  >
                    <p class="text-[10px] font-bold text-primary uppercase">
                      CS-401
                    </p>
                    <p class="text-xs font-bold truncate">Neural Networks</p>
                  </div>
                  <div
                    class="absolute top-[60%] left-2 right-2 p-3 rounded-lg bg-secondary-fixed/50 border-l-4 border-secondary shadow-sm"
                  >
                    <p class="text-[10px] font-bold text-secondary uppercase">
                      MAT-302
                    </p>
                    <p class="text-xs font-bold truncate">Discrete Math</p>
                  </div>
                </div>
                <div class="relative border-r border-outline-variant/10">
                  <div
                    class="absolute top-[35%] left-2 right-2 p-3 rounded-lg bg-tertiary-fixed/50 border-l-4 border-tertiary shadow-sm"
                  >
                    <p class="text-[10px] font-bold text-tertiary uppercase">
                      ENG-101
                    </p>
                    <p class="text-xs font-bold truncate">Technical Writing</p>
                  </div>
                </div>
                <div
                  class="relative border-r border-outline-variant/10 bg-surface-container-low/20"
                >
                  <div
                    class="absolute top-[10%] left-2 right-2 p-3 rounded-lg bg-primary-fixed/50 border-l-4 border-primary shadow-sm"
                  >
                    <p class="text-[10px] font-bold text-primary uppercase">
                      CS-401
                    </p>
                    <p class="text-xs font-bold truncate">Neural Networks</p>
                  </div>
                  <div
                    class="absolute top-[60%] left-2 right-2 p-3 rounded-lg bg-secondary-fixed/50 border-l-4 border-secondary shadow-sm"
                  >
                    <p class="text-[10px] font-bold text-secondary uppercase">
                      MAT-302
                    </p>
                    <p class="text-xs font-bold truncate">Discrete Math</p>
                  </div>
                </div>
                <div class="relative border-r border-outline-variant/10">
                  <div
                    class="absolute top-[35%] left-2 right-2 p-3 rounded-lg bg-tertiary-fixed/50 border-l-4 border-tertiary shadow-sm"
                  >
                    <p class="text-[10px] font-bold text-tertiary uppercase">
                      ENG-101
                    </p>
                    <p class="text-xs font-bold truncate">Technical Writing</p>
                  </div>
                </div>
                <div class="relative"></div>
              </div>
            </div>
          </section>
          <!-- Schedule Table & Details -->
          <section class="col-span-12 xl:col-span-4 space-y-6">
            <h3 class="text-2xl font-headline font-bold text-on-surface">
              Course Details
            </h3>
            <div class="space-y-4">
              <!-- Course Card 1 -->
              <div
                class="liquid-glass p-6 rounded-lg border-l-8 border-primary hover:translate-x-2 transition-transform cursor-pointer group"
              >
                <div class="flex justify-between items-start mb-2">
                  <span
                    class="px-3 py-1 bg-primary-fixed text-primary text-[10px] font-bold rounded-full uppercase"
                    >Monday &amp; Wednesday</span
                  >
                  <span
                    class="material-symbols-outlined text-outline group-hover:text-primary transition-colors"
                    >more_vert</span
                  >
                </div>
                <h4 class="text-lg font-bold">Advanced Neural Networks</h4>
                <div
                  class="flex items-center gap-2 mt-2 text-on-surface-variant"
                >
                  <span class="material-symbols-outlined text-sm"
                    >location_on</span
                  >
                  <span class="text-xs font-medium"
                    >Science Wing - Lab 404</span
                  >
                </div>
                <div
                  class="flex items-center gap-2 mt-1 text-on-surface-variant"
                >
                  <span class="material-symbols-outlined text-sm">person</span>
                  <span class="text-xs font-medium">Prof. Elena Vance</span>
                </div>
              </div>
              <!-- Course Card 2 -->
              <div
                class="liquid-glass p-6 rounded-lg border-l-8 border-secondary hover:translate-x-2 transition-transform cursor-pointer group"
              >
                <div class="flex justify-between items-start mb-2">
                  <span
                    class="px-3 py-1 bg-secondary-fixed text-secondary text-[10px] font-bold rounded-full uppercase"
                    >Tuesday &amp; Thursday</span
                  >
                  <span
                    class="material-symbols-outlined text-outline group-hover:text-secondary transition-colors"
                    >more_vert</span
                  >
                </div>
                <h4 class="text-lg font-bold">Discrete Mathematics II</h4>
                <div
                  class="flex items-center gap-2 mt-2 text-on-surface-variant"
                >
                  <span class="material-symbols-outlined text-sm"
                    >location_on</span
                  >
                  <span class="text-xs font-medium">Main Hall - Room 102</span>
                </div>
                <div
                  class="flex items-center gap-2 mt-1 text-on-surface-variant"
                >
                  <span class="material-symbols-outlined text-sm">person</span>
                  <span class="text-xs font-medium">Dr. Arthur Morgan</span>
                </div>
              </div>
              <!-- Course Card 3 -->
              <div
                class="liquid-glass p-6 rounded-lg border-l-8 border-tertiary hover:translate-x-2 transition-transform cursor-pointer group"
              >
                <div class="flex justify-between items-start mb-2">
                  <span
                    class="px-3 py-1 bg-tertiary-fixed text-tertiary text-[10px] font-bold rounded-full uppercase"
                    >Tuesday &amp; Thursday</span
                  >
                  <span
                    class="material-symbols-outlined text-outline group-hover:text-tertiary transition-colors"
                    >more_vert</span
                  >
                </div>
                <h4 class="text-lg font-bold">Technical Communication</h4>
                <div
                  class="flex items-center gap-2 mt-2 text-on-surface-variant"
                >
                  <span class="material-symbols-outlined text-sm"
                    >location_on</span
                  >
                  <span class="text-xs font-medium"
                    >Arts Building - Seminar 3</span
                  >
                </div>
                <div
                  class="flex items-center gap-2 mt-1 text-on-surface-variant"
                >
                  <span class="material-symbols-outlined text-sm">person</span>
                  <span class="text-xs font-medium">Sarah Jenkins</span>
                </div>
              </div>
              <!-- Add Course CTA -->
              <button
                class="w-full p-6 border-2 border-dashed border-outline-variant/30 rounded-lg text-outline font-bold flex flex-col items-center justify-center gap-2 hover:border-primary hover:text-primary transition-all bg-surface-container-low/30"
              >
                <span class="material-symbols-outlined text-3xl"
                  >add_circle</span
                >
                <span>Add Course Segment</span>
              </button>
            </div>
          </section>
        </div>
      </div>
      <!-- Footer -->
      <footer
        class="mt-auto px-12 py-8 border-t border-outline-variant/10 liquid-glass flex items-center justify-between text-xs font-medium text-on-surface-variant"
      >
        <div class="flex gap-8">
          <span>© <span id="currentYear"></span> Academic Dashboard. Created by Roach Solutions.</span>
        </div>
        <div class="flex gap-8">
          <a class="hover:text-primary transition-colors" href="#"
            >Privacy Policy</a
          >
          <a class="hover:text-primary transition-colors" href="#"
            >Terms of Service</a
          >
          <a class="hover:text-primary transition-colors" href="#"
            >Accessibility</a
          >
        </div>
      </footer>
    </main>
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
    </script>
  </body>
</html>
