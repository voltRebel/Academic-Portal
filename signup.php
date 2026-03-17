<!DOCTYPE html>

<html lang="en">
  <head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>Sign Up | Academic Portal</title>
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
        transition: background-color 0.3s ease, color 0.3s ease;
      }
      /* Dark mode styles */
      body.dark {
        background-color: #0f1419;
        color: #e0e3e5;
      }
      body.dark .liquid-gradient {
        background: linear-gradient(
          135deg,
          #0a1a3a 0%,
          #1a2d5a 50%,
          #2e4494 100%
        );
      }
      body.dark .glass-panel {
        background: rgba(25, 28, 30, 0.8);
        border: 1px solid rgba(183, 196, 255, 0.15);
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
      body.dark .text-primary {
        color: #b7c4ff;
      }
      body.dark a.text-primary {
        color: #b7c4ff;
      }
      body.dark .bg-surface {
        background-color: #0f1419;
      }
      body.dark .organic-blob-1 {
        background: #2e4494;
        opacity: 0.1;
      }
      body.dark .organic-blob-2 {
        background: #4858ab;
        opacity: 0.08;
      }
      body.dark .material-symbols-outlined {
        color: #c5c5d3;
      }
      .liquid-gradient {
        background: linear-gradient(
          135deg,
          #122c7c 0%,
          #4858ab 50%,
          #96a5ff 100%
        );
        transition: background 0.3s ease;
      }
      .glass-panel {
        background: rgba(255, 255, 255, 0.7);
        backdrop-filter: blur(20px);
        -webkit-backdrop-filter: blur(20px);
        border: 1px solid rgba(197, 197, 211, 0.15);
        transition: all 0.3s ease;
      }
      .organic-blob-1 {
        width: 400px;
        height: 400px;
        background: #bac3ff;
        filter: blur(80px);
        opacity: 0.15;
        position: absolute;
        top: -100px;
        right: -100px;
        border-radius: 50%;
        transition: all 0.3s ease;
      }
      .organic-blob-2 {
        width: 300px;
        height: 300px;
        background: #dde1ff;
        filter: blur(60px);
        opacity: 0.1;
        position: absolute;
        bottom: -50px;
        left: -50px;
        border-radius: 50%;
        transition: all 0.3s ease;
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
  <body class="bg-surface overflow-hidden">
    <!-- Theme Toggle Button -->
    <button class="theme-toggle" id="themeToggle" aria-label="Toggle theme">
      <span class="material-symbols-outlined dark-icon">dark_mode</span>
      <span class="material-symbols-outlined light-icon">light_mode</span>
    </button>
    <!-- Exclusion Protocol Applied: BottomNavBar and SideNavBar are hidden for linear process -->
    <main class="min-h-screen flex flex-col md:flex-row relative">
      <!-- Liquid Gradient Side (Visual Anchor) -->
      <section
        class="hidden md:flex md:w-5/12 liquid-gradient relative overflow-hidden items-center justify-center p-16"
      >
        <div
          class="absolute inset-0 opacity-20"
          style="
            background-image: url(&quot;https://lh3.googleusercontent.com/aida-public/AB6AXuCMgvt2ZW-dy_Jj2UuG3AN5Qf3j3F03KEqz0pOF2zUoRwloO827kCpWKcAD8bN2850qrYyjtxMTkSZx3aaMpXdJeUXHciAVBPztItIjCb03dC1TCW_O09uJT7oOdnGFTmoqjMLqSYdzzl4QWz58q-7DcwynGarmkEk3OyVB9XJ33KXeLHOv6kwVgVGyVBZK7FIF_RHh1GxKB35oKyG79Wf4-Frh_-GG6ZpCoO6-InPK6MrRckmy451qxk_U2Amuld7TYO84Z5BhG9M&quot;);
          "
        ></div>
        <div class="relative z-10 text-on-primary">
          <div class="flex items-center gap-4 mb-12">
            <div
              class="w-12 h-12 bg-surface-container-lowest rounded-lg flex items-center justify-center"
            >
              <span
                class="material-symbols-outlined text-primary"
                data-icon="school"
                style="font-variation-settings: &quot;FILL&quot; 1"
                >school</span
              >
            </div>
            <div>
              <h2 class="font-headline font-extrabold text-2xl tracking-tight">
                Academic Portal
              </h2>
              <p
                class="font-label text-xs opacity-80 uppercase tracking-widest"
              >
                University System
              </p>
            </div>
          </div>
          <h1
            class="font-headline font-extrabold text-5xl lg:text-6xl mb-8 leading-[1.1] tracking-tight"
          >
            Curating the future of
            <span class="text-secondary-fixed">research.</span>
          </h1>
          <p
            class="text-lg opacity-90 max-w-md font-body leading-relaxed mb-12"
          >
            Join an elite community of scholars and researchers. Experience the
            Liquid Glass workspace designed for deep focus and academic
            excellence.
          </p>
          <div class="space-y-6">
            <div class="flex items-start gap-4">
              <span
                class="material-symbols-outlined text-secondary-fixed mt-1"
                data-icon="auto_awesome"
                >auto_awesome</span
              >
              <div>
                <p class="font-headline font-semibold text-lg">
                  Intuitive Grants Management
                </p>
                <p class="text-sm opacity-70">
                  Streamlined workflows for your academic funding needs.
                </p>
              </div>
            </div>
            <div class="flex items-start gap-4">
              <span
                class="material-symbols-outlined text-secondary-fixed mt-1"
                data-icon="account_balance"
                >account_balance</span
              >
              <div>
                <p class="font-headline font-semibold text-lg">
                  Digital Library Access
                </p>
                <p class="text-sm opacity-70">
                  Over 2M+ journals and publications at your fingertips.
                </p>
              </div>
            </div>
          </div>
        </div>
        <!-- Floating Decoration -->
       
      </section>
      <!-- Sign Up Form Side (Creative Canvas) -->
      <section
        class="flex-1 flex items-center justify-center p-6 md:p-12 lg:p-24 relative bg-surface"
      >
        <div class="organic-blob-1"></div>
        <div class="organic-blob-2"></div>
        <div class="w-full max-w-md relative z-10">
          <div class="mb-10 text-center md:text-left">
            <h3
              class="font-headline font-extrabold text-3xl text-on-surface mb-2 tracking-tight"
            >
              Create your account
            </h3>
            <p class="text-on-surface-variant font-body">
              Begin your journey with Academic Dashboard.
            </p>
          </div>
          <form class="space-y-5" id="signupForm">
            <div class="grid grid-cols-2 gap-4">
              <div class="floating-label-group">
                <input
                  class="w-full transition-all text-on-surface"
                  placeholder=" "
                  type="text"
                  id="firstName"
                  name="first_name"
                  required
                />
                <label for="firstName">First Name</label>
              </div>
              <div class="floating-label-group">
                <input
                  class="w-full transition-all text-on-surface"
                  placeholder=" "
                  type="text"
                  id="lastName"
                  name="last_name"
                  required
                />
                <label for="lastName">Last Name</label>
              </div>
            </div>
            <div class="floating-label-group with-icon">
              <span
                class="material-symbols-outlined absolute left-4 top-1/2 -translate-y-1/2 text-outline/60 text-lg z-10 pointer-events-none"
                data-icon="alternate_email"
                >alternate_email</span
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
            <div class="floating-label-group with-icon">
              <span
                class="material-symbols-outlined absolute left-4 top-1/2 -translate-y-1/2 text-outline/60 text-lg z-10 pointer-events-none"
                data-icon="lock"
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
            <div class="flex items-center gap-3 py-2">
              <input
                class="w-5 h-5 rounded border-outline-variant text-primary focus:ring-primary/20 bg-surface-container-lowest transition-all"
                id="terms"
                type="checkbox"
                required
              />
              <label
                class="text-sm text-on-surface-variant font-body"
                for="terms"
              >
                I agree to the
                <a class="text-primary font-semibold hover:underline" href="#"
                  >Terms of Service</a
                >
                and
                <a class="text-primary font-semibold hover:underline" href="#"
                  >Privacy Policy</a
                >.
              </label>
            </div>
            <button
              class="w-full py-5 bg-gradient-to-br from-primary to-primary-container text-on-primary font-headline font-bold rounded-full shadow-lg shadow-primary/20 hover:shadow-xl hover:shadow-primary/30 active:scale-[0.98] transition-all flex items-center justify-center gap-2 group"
              type="submit"
              id="submitBtn"
            >
              <span id="btnText">Sign up</span>
              <span
                class="material-symbols-outlined group-hover:translate-x-1 transition-transform"
                data-icon="arrow_forward"
                id="btnIcon"
                >arrow_forward</span
              >
            </button>
          </form>

          <p class="mt-12 text-center text-on-surface-variant font-body">
            Already have an account?
            <a class="text-primary font-bold hover:underline" href="index.php"
              >Log in</a
            >
          </p>
        </div>
        <!-- Decorative Elements -->
        <div class="absolute top-12 right-12 hidden md:block">
          <div
            class="glass-panel px-4 py-2 rounded-full border border-outline-variant/20 flex items-center gap-2"
          >
            <span
              class="w-2 h-2 bg-green-500 rounded-full animate-pulse"
            ></span>
            <span
              class="text-[10px] font-label font-bold text-on-surface-variant uppercase tracking-tighter"
              >System Online</span
            >
          </div>
        </div>
      </section>
    </main>
    <!-- Footer Component Integration (Minimal version for signup) -->
    <footer
      class="absolute bottom-6 left-0 right-0 w-full px-12 z-20 pointer-events-none"
    >
      <div
        class="max-w-7xl mx-auto flex flex-col md:flex-row justify-between items-center opacity-40 pointer-events-auto"
      >
        <p class="font-label text-[10px] text-on-surface-variant">
          © <span id="currentYear"></span> Academic Dashboard. Created by Roach Solutions.
        </p>
        <div class="flex gap-6 mt-4 md:mt-0">
          <a
            class="font-label text-[10px] text-on-surface-variant hover:text-primary transition-colors"
            href="#"
            >Privacy Policy</a
          >
          <a
            class="font-label text-[10px] text-on-surface-variant hover:text-primary transition-colors"
            href="#"
            >Terms of Service</a
          >
          <a
            class="font-label text-[10px] text-on-surface-variant hover:text-primary transition-colors"
            href="#"
            >Accessibility</a
          >
        </div>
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

      // Signup form submission
      const signupForm = document.getElementById('signupForm');
      const submitBtn = document.getElementById('submitBtn');
      const btnText = document.getElementById('btnText');
      const btnIcon = document.getElementById('btnIcon');

      signupForm.addEventListener('submit', async (e) => {
        e.preventDefault();

        // Disable button and show loading state
        submitBtn.disabled = true;
        btnText.textContent = 'Creating account...';
        btnIcon.textContent = 'hourglass_empty';

        const formData = new FormData(signupForm);

        try {
          const response = await fetch('Controllers/signupController.php', {
            method: 'POST',
            body: formData
          });

          const data = await response.json();

          if (data.success) {
            Swal.fire({
              icon: 'success',
              title: 'Account Created Successfully',
              text: 'Redirecting to login page...',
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
              window.location.href = 'index.php';
            });
          } else {
            Swal.fire({
              icon: 'error',
              title: 'Registration Failed',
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
            btnText.textContent = 'Sign up';
            btnIcon.textContent = 'arrow_forward';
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
          btnText.textContent = 'Sign up';
          btnIcon.textContent = 'arrow_forward';
        }
      });
    </script>
  </body>
</html>
