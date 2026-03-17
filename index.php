<!DOCTYPE html>

<html lang="en">
  <head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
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
        transition: background-color 0.3s ease, color 0.3s ease;
      }
      /* Dark mode styles */
      body.dark {
        background-color: #0f1419;
        color: #e0e3e5;
      }
      body.dark .liquid-bg {
        background:
          radial-gradient(
            circle at 10% 20%,
            rgba(183, 196, 255, 0.08) 0%,
            transparent 40%
          ),
          radial-gradient(
            circle at 90% 80%,
            rgba(150, 165, 255, 0.12) 0%,
            transparent 40%
          ),
          radial-gradient(
            circle at 50% 50%,
            rgba(46, 68, 148, 0.15) 0%,
            transparent 60%
          );
      }
      body.dark .glass-pane {
        background: rgba(25, 28, 30, 0.8);
        border: 1px solid rgba(183, 196, 255, 0.15);
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.3);
      }
      body.dark .floating-label-group input {
        background: rgba(45, 49, 51, 0.6);
        border-color: rgba(183, 196, 255, 0.2);
        color: #e0e3e5;
      }
      body.dark .floating-label-group input:focus {
        border-color: #b7c4ff;
        background: rgba(45, 49, 51, 0.8);
        box-shadow: 0 8px 32px rgba(183, 196, 255, 0.2);
      }
      body.dark .floating-label-group label {
        color: rgba(197, 197, 211, 0.7);
      }
      body.dark .floating-label-group input:focus + label,
      body.dark .floating-label-group input:not(:placeholder-shown) + label {
        color: #ffffff;
        background: #0f1419;
      }
      body.dark .text-on-surface {
        color: #e0e3e5;
      }
      body.dark .text-on-surface-variant {
        color: #c5c5d3;
      }
      body.dark .text-outline {
        color: #9a9aa8;
      }
      body.dark .text-primary {
        color: #b7c4ff;
      }
      body.dark a.text-primary {
        color: #b7c4ff;
      }
      body.dark .bg-surface-container-lowest {
        background-color: #1a1d1f;
      }
      body.dark .border-outline-variant\/20 {
        border-color: rgba(183, 196, 255, 0.2);
      }
      body.dark .material-symbols-outlined {
        color: #c5c5d3;
      }
      .liquid-bg {
        background:
          radial-gradient(
            circle at 10% 20%,
            rgba(18, 44, 124, 0.05) 0%,
            transparent 40%
          ),
          radial-gradient(
            circle at 90% 80%,
            rgba(72, 88, 171, 0.08) 0%,
            transparent 40%
          ),
          radial-gradient(
            circle at 50% 50%,
            rgba(222, 224, 255, 0.1) 0%,
            transparent 60%
          );
        transition: background 0.3s ease;
      }
      .glass-pane {
        background: rgba(255, 255, 255, 0.7);
        backdrop-filter: blur(24px);
        -webkit-backdrop-filter: blur(24px);
        border: 1px solid rgba(197, 197, 211, 0.15);
        box-shadow: 0 20px 40px rgba(25, 28, 30, 0.06);
        transition: all 0.3s ease;
      }
      .primary-gradient {
        background: linear-gradient(135deg, #122c7c 0%, #2e4494 100%);
      }
      /* Theme toggle button */
      .theme-toggle {
        position: fixed;
        top: 2rem;
        left: 2rem;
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
      /* Floating Label Styles */
      .floating-label-group {
        position: relative;
      }
      .floating-label-group input {
        background: rgba(255, 255, 255, 0.4);
        backdrop-filter: blur(20px);
        -webkit-backdrop-filter: blur(20px);
        border: 2px solid rgba(197, 197, 211, 0.3);
        outline: none;
        padding: 1rem 1.5rem;
        transition: all 0.3s ease;
        border-radius: 1.25rem;
      }
      .floating-label-group input:focus {
        border-color: #122c7c;
        background: rgba(255, 255, 255, 0.6);
        box-shadow: 0 8px 32px rgba(18, 44, 124, 0.1);
      }
      .floating-label-group label {
        position: absolute;
        left: 1.5rem;
        top: 50%;
        transform: translateY(-50%);
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        pointer-events: none;
        font-size: 0.875rem;
        color: rgba(117, 118, 130, 0.7);
        font-weight: 500;
        background: transparent;
        padding: 0 0.25rem;
      }
      .floating-label-group input:focus + label,
      .floating-label-group input:not(:placeholder-shown) + label {
        top: 0;
        transform: translateY(-50%);
        font-size: 0.75rem;
        font-weight: 700;
        color: #122c7c;
        background: #f7f9fb;
        padding: 0 0.5rem;
      }
      .floating-label-group.with-icon input {
        padding-left: 3rem;
      }
      .floating-label-group.with-icon label {
        left: 3rem;
      }
      .floating-label-group.with-icon input:focus + label,
      .floating-label-group.with-icon input:not(:placeholder-shown) + label {
        left: 1.5rem;
      }
    </style>
  </head>
  <body
    class="bg-surface text-on-surface min-h-screen flex flex-col relative overflow-hidden"
  >
    <!-- Theme Toggle Button -->
    <button class="theme-toggle" id="themeToggle" aria-label="Toggle theme">
      <span class="material-symbols-outlined dark-icon">dark_mode</span>
      <span class="material-symbols-outlined light-icon">light_mode</span>
    </button>
    <!-- Organic Background Elements -->
    <div
      class="absolute top-[-10%] left-[-10%] w-[40rem] h-[40rem] rounded-full bg-primary-fixed opacity-10 blur-[100px] pointer-events-none"
    ></div>
    <div
      class="absolute bottom-[-5%] right-[-5%] w-[30rem] h-[30rem] rounded-full bg-secondary-fixed-dim opacity-20 blur-[80px] pointer-events-none"
    ></div>
    <main class="flex-grow flex items-center justify-center p-6 liquid-bg">
      <!-- Main Login Card: The Glass Pane -->
      <div
        class="w-full max-w-xl glass-pane rounded-lg p-10 md:p-16 flex flex-col items-center"
      >
        <!-- Branding Header -->
        <div class="flex flex-col items-center mb-12 text-center">
          <div class="w-20 h-20 mb-6 relative">
            <div
              class="absolute inset-0 bg-primary opacity-10 rounded-full blur-xl"
            ></div>
            <img
              alt="Institution Logo"
              class="w-full h-full object-cover rounded-xl relative z-10"
              data-alt="Abstract minimalist geometric university crest logo"
              src="https://lh3.googleusercontent.com/aida-public/AB6AXuAIuXi0mSmIqBCUaPfv9jtHHIBYgpy4ARTk5PHv4OUm-HpiU6WGMqOtJFCM0d6LqxJgSgR0lRFZ1kB9XbCf0RF0LU-mrdBY-tcBVIbDFCmVbmWu-v7SdorIVJDPDWcjy5TEBNLKjXAtZvXZhTO1EpbClEeqzbdJz5RvCklk3hn8inQ5xc8AXCfczab77ho53hdmGCz-u1by2_T1-YDWHG1qYZikTDnAU5P4dunMB-oxXcZ9qKac78nFNcmEzI_aT2iA0pMg07l96tA"
            />
          </div>
          <h1
            class="text-on-surface font-headline text-4xl font-extrabold tracking-tight mb-2"
          >
            Academic Portal
          </h1>
          <p
            class="text-on-surface-variant font-body text-lg font-medium opacity-80"
          >
            University System Access
          </p>
        </div>
        <!-- Login Form -->
        <form class="w-full space-y-5" id="loginForm">
          <!-- Email Field -->
          <div class="floating-label-group with-icon">
            <span
              class="material-symbols-outlined absolute left-4 top-1/2 -translate-y-1/2 text-outline/60 text-lg z-10 pointer-events-none"
              >mail</span
            >
            <input
              class="w-full transition-all text-on-surface"
              placeholder=" "
              type="email"
              id="email"
              name="email"
              required
            />
            <label for="email">Institutional Email</label>
          </div>
          <!-- Password Field -->
          <div class="space-y-2">
            <div class="floating-label-group with-icon">
              <span
                class="material-symbols-outlined absolute left-4 top-1/2 -translate-y-1/2 text-outline/60 text-lg z-10 pointer-events-none"
                >lock</span
              >
              <input
                class="w-full transition-all text-on-surface"
                placeholder=" "
                type="password"
                id="password"
                name="password"
                required
              />
              <label for="password">Password</label>
            </div>
            <div class="flex justify-end">
              <a
                class="text-primary font-label text-xs font-bold uppercase tracking-widest hover:underline"
                href="#"
              >
                Forgot Password? 
              </a>
            </div>
          </div>
          <!-- Actions -->
          <div class="pt-4 flex flex-col gap-6">
            <button
              class="w-full py-5 primary-gradient text-on-primary font-label text-sm font-bold uppercase tracking-widest rounded-full shadow-lg shadow-primary/20 hover:scale-[1.02] transition-transform active:scale-[0.98] relative overflow-hidden"
              type="submit"
              id="submitBtn"
            >
              <span class="relative z-10" id="btnText">Sign into Dashboard</span>
              <div
                class="absolute inset-0 bg-white/10 opacity-0 hover:opacity-100 transition-opacity pointer-events-none"
              ></div>
            </button>
            <div class="flex items-center justify-center gap-2">
              <span
                class="h-[1px] flex-grow bg-outline-variant opacity-20"
              ></span>
          
              <span
                class="h-[1px] flex-grow bg-outline-variant opacity-20"
              ></span>
            </div>
       
            <p class="text-center text-sm text-on-surface-variant">
              Don’t have an account?
              <a
                href="signup.php"
                class="text-primary font-semibold hover:underline"
                >Sign up</a
              >
            </p>
          </div>
        </form>
      </div>
    </main>
    <!-- Shared Footer Navigation (Custom Placement for Login) -->
    <footer
      class="p-8 flex flex-col md:flex-row items-center justify-between gap-6 relative z-10"
    >
      <div class="flex items-center gap-6">
        <a
          class="font-label text-xs font-bold uppercase tracking-widest text-on-surface-variant hover:text-primary transition-colors"
          href="#"
          >Privacy Policy</a
        >
        <a
          class="font-label text-xs font-bold uppercase tracking-widest text-on-surface-variant hover:text-primary transition-colors"
          href="#"
          >Terms of Service</a
        >
        <a
          class="font-label text-xs font-bold uppercase tracking-widest text-on-surface-variant hover:text-primary transition-colors"
          href="#"
          >Accessibility</a
        >
      </div>
      <div class="text-on-surface-variant font-body text-xs opacity-60">
        © <span id="currentYear"></span> Academic Dashboard. Created by Roach Solutions.
      </div>
      <div class="flex items-center gap-4">
        <button
          class="flex items-center gap-2 px-5 py-2 glass-pane border border-outline-variant/20 rounded-full hover:bg-surface-container-highest transition-all"
        >
          <span
            class="material-symbols-outlined text-on-surface"
            style="font-size: 18px"
            >help</span
          >
          <span class="font-label text-xs font-bold uppercase tracking-widest"
            >Help</span
          >
        </button>
      </div>
    </footer>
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

      // Login form submission
      const loginForm = document.getElementById('loginForm');
      const submitBtn = document.getElementById('submitBtn');
      const btnText = document.getElementById('btnText');

      loginForm.addEventListener('submit', async (e) => {
        e.preventDefault();

        // Disable button and show loading state
        submitBtn.disabled = true;
        btnText.textContent = 'Signing in...';

        const formData = new FormData(loginForm);

        try {
          const response = await fetch('Controllers/loginController.php', {
            method: 'POST',
            body: formData
          });

          const data = await response.json();

          if (data.success) {
            Swal.fire({
              icon: 'success',
              title: 'Welcome Back!',
              text: data.message,
              showConfirmButton: false,
              timer: 2000,
              timerProgressBar: true,
              backdrop: true,
              allowOutsideClick: false,
              customClass: {
                popup: 'rounded-lg',
                title: 'text-2xl font-bold',
                htmlContainer: 'text-base'
              }
            }).then(() => {
              window.location.href = 'dashboard.php';
            });
          } else {
            Swal.fire({
              icon: 'error',
              title: 'Login Failed',
              html: data.message,
              confirmButtonText: 'Try Again',
              confirmButtonColor: '#122c7c',
              backdrop: true,
              customClass: {
                popup: 'rounded-lg',
                title: 'text-2xl font-bold',
                htmlContainer: 'text-base',
                confirmButton: 'rounded-full px-8 py-3'
              }
            });
            
            // Re-enable button
            submitBtn.disabled = false;
            btnText.textContent = 'Sign into Dashboard';
          }
        } catch (error) {
          Swal.fire({
            icon: 'error',
            title: 'Connection Error',
            text: 'Unable to connect to the server. Please check your connection and try again.',
            confirmButtonText: 'Retry',
            confirmButtonColor: '#122c7c',
            backdrop: true,
            customClass: {
              popup: 'rounded-lg',
              title: 'text-2xl font-bold',
              htmlContainer: 'text-base',
              confirmButton: 'rounded-full px-8 py-3'
            }
          });
          
          // Re-enable button
          submitBtn.disabled = false;
          btnText.textContent = 'Sign into Dashboard';
        }
      });
    </script>
  </body>
</html>
