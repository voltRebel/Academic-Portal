<!DOCTYPE html>

<html lang="en">
  <head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>Academic Dashboard - Focus</title>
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
      }
      body.dark .organic-blob {
        opacity: 0.08;
      }
      body.dark .bg-surface-container-low {
        background-color: #1f2326;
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
      .liquid-glass {
        background: rgba(255, 255, 255, 0.65);
        backdrop-filter: blur(20px);
        -webkit-backdrop-filter: blur(20px);
        border: 1px solid rgba(197, 197, 211, 0.15);
        transition: all 0.3s ease;
      }
      .organic-blob {
        position: fixed;
        z-index: -1;
        filter: blur(80px);
        border-radius: 9999px;
        opacity: 0.12;
        transition: opacity 0.3s ease;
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
  <body class="bg-surface text-on-surface min-h-screen flex">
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
      class="organic-blob bg-secondary-fixed-dim w-[400px] h-[400px] bottom-20 right-0"
    ></div>
    <!-- SideNavBar -->
    <aside
      class="w-72 h-screen sticky top-0 bg-surface-container-low flex flex-col border-r border-outline-variant/10"
    >
      <div class="p-8">
        <div class="flex items-center gap-4 mb-12">
          <div
            class="w-10 h-10 bg-primary-container rounded-lg flex items-center justify-center"
          >
            <img
              alt="Institution Logo"
              class="w-6 h-6 object-contain"
              data-alt="University crest minimalist icon"
              src="https://lh3.googleusercontent.com/aida-public/AB6AXuAM2mrmA612HYQkJC8x2KGSAfMp_rabwE9KgHOeP0aJhLsGCJJOvz3QUWpxJsBx4XDniNgU7w1N6cK6VnfctsP9UX8i7PVAMB1OtVkHnq86BvToibPQT9K6ox21RwvnawrLVVJXk5sEsjfO3mwsCUG096_2gcj6cJBlPkfQ7tQpgvdOktpLcXXRAChD1BP6wvga7tAWlwAI-JcAjuDf3Az2RWWW4RrE5fUGPvrMyYJqT_y8pU4JVmGb-VLN4yS6mpZ_I51ggnAKnHs"
            />
          </div>
          <div>
            <h1 class="font-headline text-lg font-bold leading-tight">
              Academic Portal
            </h1>
            <p class="text-xs text-on-surface-variant font-medium">
              University System
            </p>
          </div>
        </div>
        <nav class="space-y-2">
          <a
            class="flex items-center gap-4 px-4 py-3 text-on-surface-variant hover:bg-surface-container-high transition-all duration-300 rounded-full group"
            href="dashboard.php"
          >
            <span
              class="material-symbols-outlined text-on-surface-variant group-hover:text-primary"
              data-icon="dashboard"
              >dashboard</span
            >
            <span class="font-label text-sm">Dashboard</span>
          </a>
          <a
            class="flex items-center gap-4 px-4 py-3 text-on-surface-variant hover:bg-surface-container-high transition-all duration-300 rounded-full group"
            href="calender.php"
          >
            <span
              class="material-symbols-outlined text-on-surface-variant group-hover:text-primary"
              data-icon="calendar_month"
              >calendar_month</span
            >
            <span class="font-label text-sm">Calendar</span>
          </a>
          <a
            class="flex items-center gap-4 px-4 py-3 text-on-surface-variant hover:bg-surface-container-high transition-all duration-300 rounded-full group"
            href="schedule.php"
          >
            <span
              class="material-symbols-outlined text-on-surface-variant group-hover:text-primary"
              data-icon="event_note"
              >event_note</span
            >
            <span class="font-label text-sm">Schedule</span>
          </a>
          <a
            class="flex items-center gap-4 px-4 py-3 bg-primary text-on-primary shadow-lg shadow-primary/20 rounded-full"
            href="focus.php"
          >
            <span
              class="material-symbols-outlined"
              data-icon="center_focus_strong"
              >center_focus_strong</span
            >
            <span class="font-label text-sm">Focus</span>
          </a>
        </nav>
      </div>
      <div class="mt-auto p-8 space-y-2">
        <a
          class="flex items-center gap-4 px-4 py-3 text-on-surface-variant hover:bg-surface-container-high transition-all duration-300 rounded-full"
          href="#"
        >
          <span class="material-symbols-outlined" data-icon="help">help</span>
          <span class="font-label text-sm">Help</span>
        </a>
        <a
          class="flex items-center gap-4 px-4 py-3 text-on-surface-variant hover:bg-surface-container-high transition-all duration-300 rounded-full"
          href="index.php"
        >
          <span class="material-symbols-outlined" data-icon="logout"
            >logout</span
          >
          <span class="font-label text-sm">Logout</span>
        </a>
      </div>
    </aside>
    <main class="flex-1 flex flex-col">
      <!-- TopNavBar -->
      <header
        class="h-20 flex items-center justify-between px-12 border-b border-outline-variant/10"
      >
        <div class="flex items-center gap-8 flex-1">
          <div class="relative max-w-md w-full">
            <span
              class="material-symbols-outlined absolute left-4 top-1/2 -translate-y-1/2 text-on-surface-variant text-xl"
              data-icon="search"
              >search</span
            >
            <input
              class="w-full bg-surface-container-low border-none rounded-full py-2.5 pl-12 pr-4 text-sm focus:ring-2 focus:ring-primary/10"
              placeholder="Search resources..."
              type="text"
            />
          </div>
          <div class="hidden md:flex items-center gap-8">
            <a
              class="text-sm font-label text-on-surface-variant hover:text-primary transition-colors"
              href="#"
              >Research</a
            >
            <a
              class="text-sm font-label text-on-surface-variant hover:text-primary transition-colors"
              href="#"
              >Grants</a
            >
            <a
              class="text-sm font-label text-on-surface-variant hover:text-primary transition-colors"
              href="#"
              >Library</a
            >
          </div>
        </div>
        <div class="flex items-center gap-6">
          <button
            class="relative p-2 text-on-surface-variant hover:bg-surface-container-high rounded-full transition-all"
          >
            <span class="material-symbols-outlined" data-icon="notifications"
              >notifications</span
            >
            <span
              class="absolute top-2 right-2 w-2 h-2 bg-error rounded-full border-2 border-surface"
            ></span>
          </button>
          <button
            class="p-2 text-on-surface-variant hover:bg-surface-container-high rounded-full transition-all"
          >
            <span class="material-symbols-outlined" data-icon="settings"
              >settings</span
            >
          </button>
          <div
            class="flex items-center gap-3 pl-4 border-l border-outline-variant/20"
          >
            <img
              alt="User Profile Avatar"
              class="w-10 h-10 rounded-full object-cover"
              data-alt="Close up professional portrait of a student"
              src="https://lh3.googleusercontent.com/aida-public/AB6AXuD-eo5yWlfJ9EwEkaxHxGp79-i0amtAWMr1x7iC7KMEtN6DsBhkNW5FAYOyR1TAGV589vt-56gd3RHglWPq54Sa6MDluoCSce4DLCtsOqJASni2AY8LCUydlAGP3AmpYaVBTElOwB33pXX7SRL3bJr70WHC3eSpdFpv8cZdAyy1ZAGhEWhgxLtYMLLrMHO6rZ-kejEFE5K4lR-CuN5ewgc2-G-UQQ8OS1NYOiO5pZTknx35Z5UsDzNFJAURg3VMFNAN7jCaEv5WQmg"
            />
          </div>
        </div>
      </header>
      <!-- Focus Canvas -->
      <div class="p-12 overflow-y-auto max-w-7xl mx-auto w-full">
        <div class="mb-12">
          <h2 class="font-headline text-4xl font-extrabold tracking-tight mb-2">
            Academic Dashboard
          </h2>
          <p class="text-on-surface-variant text-lg">
            Deep focus session in progress.
          </p>
        </div>
        <!-- Bento Grid Layout -->
        <div class="grid grid-cols-12 gap-8">
          <!-- Countdown Main Card (Large Glass) -->
          <div
            class="col-span-12 lg:col-span-8 liquid-glass rounded-xl p-12 flex flex-col items-center justify-center text-center shadow-xl"
          >
            <span
              class="text-primary-container font-label uppercase tracking-widest text-xs mb-6"
              >Current Focus Cycle</span
            >
            <div
              class="relative w-72 h-72 flex items-center justify-center mb-8"
            >
              <svg class="absolute inset-0 w-full h-full -rotate-90">
                <circle
                  class="text-outline-variant/10"
                  cx="144"
                  cy="144"
                  fill="transparent"
                  r="130"
                  stroke="currentColor"
                  stroke-width="8"
                ></circle>
                <circle
                  class="text-primary"
                  cx="144"
                  cy="144"
                  fill="transparent"
                  r="130"
                  stroke="currentColor"
                  stroke-dasharray="816"
                  stroke-dashoffset="204"
                  stroke-linecap="round"
                  stroke-width="8"
                ></circle>
              </svg>
              <div
                class="text-6xl font-headline font-extrabold text-on-surface tabular-nums"
              >
                42:15
              </div>
            </div>
            <div class="flex gap-4">
              <button
                class="bg-gradient-to-br from-primary to-primary-container text-on-primary px-8 py-4 rounded-full font-label flex items-center gap-3 shadow-lg hover:opacity-90 transition-all"
              >
                <span class="material-symbols-outlined" data-icon="pause"
                  >pause</span
                >
                Pause Session
              </button>
              <button
                class="liquid-glass border border-outline-variant/20 text-on-surface px-8 py-4 rounded-full font-label flex items-center gap-3 hover:bg-surface-container-lowest transition-all"
              >
                <span class="material-symbols-outlined" data-icon="skip_next"
                  >skip_next</span
                >
                Break Early
              </button>
            </div>
          </div>
          <!-- Active Topic & Stats (Side Column) -->
          <div class="col-span-12 lg:col-span-4 flex flex-col gap-8">
            <!-- Active Topic Card -->
            <div
              class="bg-primary p-8 rounded-xl text-on-primary relative overflow-hidden shadow-xl"
            >
              <div class="absolute top-0 right-0 p-8 opacity-20">
                <span
                  class="material-symbols-outlined text-6xl"
                  data-icon="auto_stories"
                  >auto_stories</span
                >
              </div>
              <p
                class="text-on-primary-container text-xs font-bold uppercase tracking-widest mb-4"
              >
                Focusing On
              </p>
              <h3 class="text-2xl font-headline font-bold mb-2">
                Neural Networks
              </h3>
              <p class="text-on-primary-container text-sm leading-relaxed mb-6">
                Unit 4: Backpropagation &amp; Optimization Algorithms
              </p>
              <div
                class="h-1.5 w-full bg-white/10 rounded-full overflow-hidden"
              >
                <div class="h-full bg-on-primary w-2/3"></div>
              </div>
              <div
                class="flex justify-between mt-3 text-[10px] font-bold uppercase tracking-tighter opacity-80"
              >
                <span>Chapter 4 of 6</span>
                <span>67% Complete</span>
              </div>
            </div>
            <!-- Progress Stats -->
            <div class="liquid-glass rounded-xl p-8 shadow-sm">
              <h4 class="font-headline font-bold text-lg mb-6">
                Today's Progress
              </h4>
              <div class="space-y-6">
                <div class="flex items-center gap-4">
                  <div
                    class="w-12 h-12 bg-secondary-container/20 text-secondary rounded-lg flex items-center justify-center"
                  >
                    <span class="material-symbols-outlined" data-icon="timer"
                      >timer</span
                    >
                  </div>
                  <div class="flex-1">
                    <p
                      class="text-xs font-bold text-on-surface-variant uppercase"
                    >
                      Time Focused
                    </p>
                    <p class="text-xl font-headline font-bold text-on-surface">
                      3h 45m
                    </p>
                  </div>
                </div>
                <div class="flex items-center gap-4">
                  <div
                    class="w-12 h-12 bg-primary-fixed text-primary rounded-lg flex items-center justify-center"
                  >
                    <span class="material-symbols-outlined" data-icon="task_alt"
                      >task_alt</span
                    >
                  </div>
                  <div class="flex-1">
                    <p
                      class="text-xs font-bold text-on-surface-variant uppercase"
                    >
                      Tasks Done
                    </p>
                    <p class="text-xl font-headline font-bold text-on-surface">
                      8 / 12
                    </p>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <!-- Upcoming Subjects (Lower Asymmetric Layout) -->
          <div class="col-span-12 mt-4">
            <div class="flex items-end justify-between mb-8">
              <div>
                <p
                  class="text-primary font-bold uppercase tracking-widest text-xs mb-2"
                >
                  Learning Queue
                </p>
                <h3 class="font-headline text-3xl font-extrabold">
                  Upcoming Subjects
                </h3>
              </div>
              <button
                class="text-primary font-label text-sm flex items-center gap-2 hover:underline"
              >
                View Full Schedule
                <span
                  class="material-symbols-outlined text-base"
                  data-icon="arrow_forward"
                  >arrow_forward</span
                >
              </button>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
              <!-- Subject Card 1 -->
              <div
                class="surface-container-low p-8 rounded-xl group hover:bg-surface-container-highest transition-all duration-300"
              >
                <div class="flex justify-between items-start mb-12">
                  <div
                    class="w-14 h-14 bg-surface-container-lowest rounded-lg flex items-center justify-center shadow-sm group-hover:scale-110 transition-transform"
                  >
                    <span
                      class="material-symbols-outlined text-primary text-3xl"
                      data-icon="biotech"
                      >biotech</span
                    >
                  </div>
                  <span
                    class="px-3 py-1 bg-outline-variant/20 rounded-full text-[10px] font-bold uppercase"
                    >14:00 - 15:30</span
                  >
                </div>
                <h5 class="text-xl font-headline font-bold mb-2">
                  Molecular Biology
                </h5>
                <p class="text-on-surface-variant text-sm mb-6 leading-relaxed">
                  Preparation for upcoming lab finals and report drafting.
                </p>
                <div class="flex -space-x-2">
                  <img
                    alt="Collaborator"
                    class="w-8 h-8 rounded-full border-2 border-surface"
                    data-alt="Small round profile photo of a research partner"
                    src="https://lh3.googleusercontent.com/aida-public/AB6AXuB0NZxO9j9v3D-5qJqCPoezF_Y3eSBClLwsYpO3fPLMkq7YmpdtpqRIMJmkkgdprk-K5HrUIn79mzfPMsKcyP2LlUd3KuhMYC3fTZWDsoG33Tqzhkk4VcmsEaWlknDeNG7ODqaCW0EgsOyHyhwUvJxUnUx3sFH1wAzVqrxLXPoupKwq9i67jfZVbCJhadmkNiEnD0y-oIV6awwhjgjM20KjTsRwxfd_m1krae44jR5cCbbsB2Kuf5ssg0Msn7miRdo2zzCLeycsL_s"
                  />
                  <img
                    alt="Collaborator"
                    class="w-8 h-8 rounded-full border-2 border-surface"
                    data-alt="Small round profile photo of a teaching assistant"
                    src="https://lh3.googleusercontent.com/aida-public/AB6AXuAykKBBoOVSx117pEZUGY_ieaECQYegu5bCwcu1rUh79-xOxWA2Fa3VPO88-Pgk6k-xzQuxIV2v9w5Zrb2xaMha99yYlt6zBfPMc97_GLeUrbO_n_Xa7Nbs-z7yW14uiy3J-5cj5gSiXA2HR-7aXEnQgI0mqJ1wle9ElK4chnISN8O55WKLIWj2EtVS-Ai-vsNLC8XEuntrCRZW0C1wGahm3XBlTTPQCd_ekCXkmo6Ccq0-mHO2nCuWePkakT382sxIdKlHgv8GpO4"
                  />
                  <div
                    class="w-8 h-8 rounded-full bg-primary-fixed flex items-center justify-center text-[10px] font-bold text-primary border-2 border-surface"
                  >
                    +2
                  </div>
                </div>
              </div>
              <!-- Subject Card 2 -->
              <div
                class="surface-container-low p-8 rounded-xl group hover:bg-surface-container-highest transition-all duration-300"
              >
                <div class="flex justify-between items-start mb-12">
                  <div
                    class="w-14 h-14 bg-surface-container-lowest rounded-lg flex items-center justify-center shadow-sm group-hover:scale-110 transition-transform"
                  >
                    <span
                      class="material-symbols-outlined text-secondary text-3xl"
                      data-icon="architecture"
                      >architecture</span
                    >
                  </div>
                  <span
                    class="px-3 py-1 bg-outline-variant/20 rounded-full text-[10px] font-bold uppercase"
                    >16:00 - 17:00</span
                  >
                </div>
                <h5 class="text-xl font-headline font-bold mb-2">
                  Systems Design
                </h5>
                <p class="text-on-surface-variant text-sm mb-6 leading-relaxed">
                  Reviewing microservices architecture and scalability patterns.
                </p>
                <div class="flex items-center gap-2">
                  <span class="w-2 h-2 rounded-full bg-error"></span>
                  <span
                    class="text-xs font-bold text-on-surface-variant uppercase"
                    >High Priority</span
                  >
                </div>
              </div>
              <!-- Subject Card 3 (Editorial Style) -->
              <div
                class="surface-container-low p-8 rounded-xl group hover:bg-surface-container-highest transition-all duration-300 border-2 border-dashed border-outline-variant/30 flex flex-col items-center justify-center text-center"
              >
                <span
                  class="material-symbols-outlined text-outline-variant text-4xl"
                  data-icon="add_circle"
                  >add_circle</span
                >
                <h5 class="font-headline font-bold mb-1">Add Session</h5>
                <p class="text-on-surface-variant text-xs">
                  Schedule extra study time
                </p>
              </div>
            </div>
          </div>
        </div>
      </div>
      <!-- Footer -->
      <footer
        class="mt-auto py-8 px-12 border-t border-outline-variant/10 flex flex-col md:flex-row justify-between items-center gap-4"
      >
        <p class="text-xs text-on-surface-variant">
          © <span id="currentYear"></span> Academic Dashboard. Created by Roach Solutions.
        </p>
        <div class="flex gap-8">
          <a
            class="text-xs text-on-surface-variant hover:text-primary transition-colors"
            href="#"
            >Privacy Policy</a
          >
          <a
            class="text-xs text-on-surface-variant hover:text-primary transition-colors"
            href="#"
            >Terms of Service</a
          >
          <a
            class="text-xs text-on-surface-variant hover:text-primary transition-colors"
            href="#"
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
