// Tab switching
function showTab(tabName) {
    // Hide all tabs
    document.querySelectorAll('.tab-content').forEach(tab => {
        tab.classList.add('hidden');
    });
    
    // Remove active class from all buttons
    document.querySelectorAll('.tab-button').forEach(btn => {
        btn.classList.remove('active', 'from-primary', 'to-primary-container', 'text-white', 'bg-gradient-to-br');
        btn.classList.add('bg-surface-container-low');
    });
    
    // Show selected tab
    document.getElementById(`${tabName}-tab`).classList.remove('hidden');
    
    // Add active class to clicked button
    const activeBtn = event.target;
    activeBtn.classList.add('active');
    activeBtn.classList.remove('bg-surface-container-low');
    
    // Load data for the tab
    if (tabName === 'departments') {
        loadDepartments();
    } else if (tabName === 'semesters') {
        loadSemesters();
        loadDepartmentsForSelect();
    } else if (tabName === 'courses') {
        loadCourses();
        loadSemestersForSelect();
    }
}

// Load departments
async function loadDepartments() {
    try {
        const response = await fetch('Controllers/curriculumController.php?action=getDepartments');
        const data = await response.json();
        
        if (data.success) {
            displayDepartments(data.departments);
        }
    } catch (error) {
        console.error('Error loading departments:', error);
    }
}

function displayDepartments(departments) {
    const content = document.getElementById('departmentsContent');
    if (departments.length === 0) {
        content.innerHTML = '<p class="text-on-surface-variant">No departments found.</p>';
        return;
    }
    
    let html = '<div class="grid gap-4">';
    departments.forEach(dept => {
        html += `
            <div class="border-2 border-outline-variant/20 rounded-lg p-4 hover:border-primary transition-all">
                <div class="flex justify-between items-start">
                    <div>
                        <h3 class="font-bold text-lg">${dept.name}</h3>
                        <p class="text-sm text-on-surface-variant">Code: ${dept.code}</p>
                        ${dept.description ? `<p class="text-sm mt-2">${dept.description}</p>` : ''}
                    </div>
                    <button onclick="deleteDepartment(${dept.id})" class="text-red-500 hover:text-red-700">
                        <span class="material-symbols-outlined">delete</span>
                    </button>
                </div>
            </div>
        `;
    });
    html += '</div>';
    content.innerHTML = html;
}

// Load semesters
async function loadSemesters() {
    try {
        const response = await fetch('Controllers/curriculumController.php?action=getSemesters');
        const data = await response.json();
        
        if (data.success) {
            displaySemesters(data.semesters);
        }
    } catch (error) {
        console.error('Error loading semesters:', error);
    }
}

function displaySemesters(semesters) {
    const content = document.getElementById('semestersContent');
    if (semesters.length === 0) {
        content.innerHTML = '<p class="text-on-surface-variant">No semesters found.</p>';
        return;
    }
    
    let html = '<div class="grid gap-4">';
    semesters.forEach(sem => {
        html += `
            <div class="border-2 border-outline-variant/20 rounded-lg p-4 hover:border-primary transition-all">
                <div class="flex justify-between items-start">
                    <div>
                        <h3 class="font-bold text-lg">${sem.name}</h3>
                        <p class="text-sm text-on-surface-variant">Department: ${sem.department_name} | Semester ${sem.semester_number}</p>
                    </div>
                    <button onclick="deleteSemester(${sem.id})" class="text-red-500 hover:text-red-700">
                        <span class="material-symbols-outlined">delete</span>
                    </button>
                </div>
            </div>
        `;
    });
    html += '</div>';
    content.innerHTML = html;
}

// Load courses
async function loadCourses() {
    try {
        const response = await fetch('Controllers/curriculumController.php?action=getCourses');
        const data = await response.json();
        
        if (data.success) {
            displayCourses(data.courses);
        }
    } catch (error) {
        console.error('Error loading courses:', error);
    }
}

function displayCourses(courses) {
    const content = document.getElementById('coursesContent');
    if (courses.length === 0) {
        content.innerHTML = '<p class="text-on-surface-variant">No courses found.</p>';
        return;
    }
    
    let html = '<div class="grid gap-4">';
    courses.forEach(course => {
        html += `
            <div class="border-2 border-outline-variant/20 rounded-lg p-4 hover:border-primary transition-all">
                <div class="flex justify-between items-start">
                    <div class="flex gap-4 flex-1">
                        <div class="w-2 h-16 rounded-full" style="background-color: ${course.color}"></div>
                        <div class="flex-1">
                            <h3 class="font-bold text-lg">${course.course_name}</h3>
                            <p class="text-sm text-on-surface-variant">Code: ${course.course_code} | ${course.duration_weeks} weeks</p>
                            <p class="text-sm text-on-surface-variant">Semester: ${course.semester_name}</p>
                            <span class="inline-block mt-2 px-3 py-1 rounded-full text-xs font-bold ${
                                course.status === 'active' ? 'bg-green-100 text-green-800' :
                                course.status === 'completed' ? 'bg-gray-100 text-gray-800' :
                                'bg-blue-100 text-blue-800'
                            }">${course.status}</span>
                        </div>
                    </div>
                    <button onclick="deleteCourse(${course.id})" class="text-red-500 hover:text-red-700">
                        <span class="material-symbols-outlined">delete</span>
                    </button>
                </div>
            </div>
        `;
    });
    html += '</div>';
    content.innerHTML = html;
}

// Load departments for select dropdown
async function loadDepartmentsForSelect() {
    try {
        const response = await fetch('Controllers/curriculumController.php?action=getDepartments');
        const data = await response.json();
        
        if (data.success) {
            const select = document.getElementById('departmentSelect');
            select.innerHTML = '<option value="">Select Department</option>';
            data.departments.forEach(dept => {
                select.innerHTML += `<option value="${dept.id}">${dept.name}</option>`;
            });
        }
    } catch (error) {
        console.error('Error loading departments:', error);
    }
}

// Load semesters for select dropdown
async function loadSemestersForSelect() {
    try {
        const response = await fetch('Controllers/curriculumController.php?action=getSemesters');
        const data = await response.json();
        
        if (data.success) {
            const select = document.getElementById('semesterSelect');
            select.innerHTML = '<option value="">Select Semester</option>';
            data.semesters.forEach(sem => {
                select.innerHTML += `<option value="${sem.id}">${sem.department_name} - ${sem.name}</option>`;
            });
        }
    } catch (error) {
        console.error('Error loading semesters:', error);
    }
}

// Form submissions
document.getElementById('departmentForm').addEventListener('submit', async (e) => {
    e.preventDefault();
    const formData = new FormData(e.target);
    formData.append('action', 'addDepartment');
    
    try {
        const response = await fetch('Controllers/curriculumController.php', {
            method: 'POST',
            body: formData
        });
        const data = await response.json();
        
        if (data.success) {
            Swal.fire({
                icon: 'success',
                title: 'Success',
                text: data.message,
                showConfirmButton: false,
                timer: 2000
            });
            e.target.reset();
            loadDepartments();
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
            text: 'Failed to add department'
        });
    }
});

document.getElementById('semesterForm').addEventListener('submit', async (e) => {
    e.preventDefault();
    const formData = new FormData(e.target);
    formData.append('action', 'addSemester');
    
    try {
        const response = await fetch('Controllers/curriculumController.php', {
            method: 'POST',
            body: formData
        });
        const data = await response.json();
        
        if (data.success) {
            Swal.fire({
                icon: 'success',
                title: 'Success',
                text: data.message,
                showConfirmButton: false,
                timer: 2000
            });
            e.target.reset();
            loadSemesters();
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
            text: 'Failed to add semester'
        });
    }
});

document.getElementById('courseForm').addEventListener('submit', async (e) => {
    e.preventDefault();
    const formData = new FormData(e.target);
    formData.append('action', 'addCourse');
    
    try {
        const response = await fetch('Controllers/curriculumController.php', {
            method: 'POST',
            body: formData
        });
        const data = await response.json();
        
        if (data.success) {
            Swal.fire({
                icon: 'success',
                title: 'Success',
                text: data.message,
                showConfirmButton: false,
                timer: 2000
            });
            e.target.reset();
            loadCourses();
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
            text: 'Failed to add course'
        });
    }
});

// Delete functions
async function deleteDepartment(id) {
    const result = await Swal.fire({
        title: 'Are you sure?',
        text: "This will delete all semesters and courses in this department!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#122c7c',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Yes, delete it!'
    });
    
    if (result.isConfirmed) {
        const formData = new FormData();
        formData.append('action', 'deleteDepartment');
        formData.append('id', id);
        
        const response = await fetch('Controllers/curriculumController.php', {
            method: 'POST',
            body: formData
        });
        const data = await response.json();
        
        if (data.success) {
            Swal.fire('Deleted!', data.message, 'success');
            loadDepartments();
        }
    }
}

async function deleteSemester(id) {
    const result = await Swal.fire({
        title: 'Are you sure?',
        text: "This will delete all courses in this semester!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#122c7c',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Yes, delete it!'
    });
    
    if (result.isConfirmed) {
        const formData = new FormData();
        formData.append('action', 'deleteSemester');
        formData.append('id', id);
        
        const response = await fetch('Controllers/curriculumController.php', {
            method: 'POST',
            body: formData
        });
        const data = await response.json();
        
        if (data.success) {
            Swal.fire('Deleted!', data.message, 'success');
            loadSemesters();
        }
    }
}

async function deleteCourse(id) {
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
        formData.append('id', id);
        
        const response = await fetch('Controllers/curriculumController.php', {
            method: 'POST',
            body: formData
        });
        const data = await response.json();
        
        if (data.success) {
            Swal.fire('Deleted!', data.message, 'success');
            loadCourses();
        }
    }
}

// Load initial data
loadDepartments();
