<?php
session_start();
// Uncomment this when you want to protect the page
// if (!isset($_SESSION['logged_in']) || !$_SESSION['logged_in']) {
//     header('Location: index.php');
//     exit;
// }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>Manage Curriculum | Academic Portal</title>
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
              primary: "#122c7c",
              "primary-container": "#2e4494",
              "on-primary": "#ffffff",
              "on-surface": "#191c1e",
              "on-surface-variant": "#444651",
              surface: "#f7f9fb",
              "surface-container-low": "#f2f4f6",
              "surface-container-lowest": "#ffffff",
              outline: "#757682",
              "outline-variant": "#c5c5d3",
            },
            fontFamily: {
              headline: ["Manrope"],
              body: ["Manrope"],
            },
            borderRadius: {
              DEFAULT: "1rem",
              lg: "2rem",
              full: "9999px",
            },
          },
        },
      };
    </script>
    <style>
      body {
        font-family: "Manrope", sans-serif;
        transition: background-color 0.3s ease;
      }
      body.dark {
        background-color: #0f1419;
        color: #e0e3e5;
      }
      body.dark .bg-surface-container-lowest {
        background-color: #1a1d1f;
      }
      body.dark .text-on-surface {
        color: #e0e3e5;
      }
      body.dark .text-on-surface-variant {
        color: #c5c5d3;
      }
      .tab-button.active {
        background: linear-gradient(135deg, #122c7c 0%, #2e4494 100%);
        color: white;
      }
    </style>
</head>
<body class="bg-surface text-on-surface min-h-screen p-8">
    <div class="max-w-7xl mx-auto">
        <div class="mb-8">
            <h1 class="text-4xl font-bold mb-2">Curriculum Management</h1>
            <p class="text-on-surface-variant">Manage departments, semesters, and courses</p>
        </div>

        <!-- Tabs -->
        <div class="flex gap-4 mb-8">
            <button class="tab-button active px-6 py-3 rounded-full font-bold transition-all" onclick="showTab('departments')">
                Departments
            </button>
            <button class="tab-button px-6 py-3 rounded-full font-bold transition-all bg-surface-container-low" onclick="showTab('semesters')">
                Semesters
            </button>
            <button class="tab-button px-6 py-3 rounded-full font-bold transition-all bg-surface-container-low" onclick="showTab('courses')">
                Courses
            </button>
        </div>

        <!-- Departments Tab -->
        <div id="departments-tab" class="tab-content">
            <div class="bg-surface-container-lowest rounded-lg p-8 mb-6">
                <h2 class="text-2xl font-bold mb-6">Add Department</h2>
                <form id="departmentForm" class="grid grid-cols-2 gap-4">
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
                        <textarea name="description" rows="3" class="w-full px-4 py-3 rounded-lg border-2 border-outline-variant/30 focus:border-primary outline-none" placeholder="Department description"></textarea>
                    </div>
                    <div class="col-span-2">
                        <button type="submit" class="px-8 py-3 bg-gradient-to-br from-primary to-primary-container text-white rounded-full font-bold">
                            Add Department
                        </button>
                    </div>
                </form>
            </div>
            <div id="departmentsList" class="bg-surface-container-lowest rounded-lg p-8">
                <h2 class="text-2xl font-bold mb-6">Departments List</h2>
                <div id="departmentsContent">Loading...</div>
            </div>
        </div>

        <!-- Semesters Tab -->
        <div id="semesters-tab" class="tab-content hidden">
            <div class="bg-surface-container-lowest rounded-lg p-8 mb-6">
                <h2 class="text-2xl font-bold mb-6">Add Semester</h2>
                <form id="semesterForm" class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-bold mb-2">Department</label>
                        <select name="department_id" required class="w-full px-4 py-3 rounded-lg border-2 border-outline-variant/30 focus:border-primary outline-none" id="departmentSelect">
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
            <div id="semestersList" class="bg-surface-container-lowest rounded-lg p-8">
                <h2 class="text-2xl font-bold mb-6">Semesters List</h2>
                <div id="semestersContent">Loading...</div>
            </div>
        </div>

        <!-- Courses Tab -->
        <div id="courses-tab" class="tab-content hidden">
            <div class="bg-surface-container-lowest rounded-lg p-8 mb-6">
                <h2 class="text-2xl font-bold mb-6">Add Course</h2>
                <form id="courseForm" class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-bold mb-2">Semester</label>
                        <select name="semester_id" required class="w-full px-4 py-3 rounded-lg border-2 border-outline-variant/30 focus:border-primary outline-none" id="semesterSelect">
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
                        <textarea name="description" rows="3" class="w-full px-4 py-3 rounded-lg border-2 border-outline-variant/30 focus:border-primary outline-none" placeholder="Course description"></textarea>
                    </div>
                    <div class="col-span-2">
                        <button type="submit" class="px-8 py-3 bg-gradient-to-br from-primary to-primary-container text-white rounded-full font-bold">
                            Add Course
                        </button>
                    </div>
                </form>
            </div>
            <div id="coursesList" class="bg-surface-container-lowest rounded-lg p-8">
                <h2 class="text-2xl font-bold mb-6">Courses List</h2>
                <div id="coursesContent">Loading...</div>
            </div>
        </div>
    </div>

    <script src="js/curriculum.js"></script>
</body>
</html>
