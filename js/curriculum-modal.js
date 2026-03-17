// Modal functions
function openCurriculumModal() {
    document.getElementById('curriculumModal').classList.remove('hidden');
    document.getElementById('curriculumModal').classList.add('flex');
    loadModalDepartments();
}

function closeCurriculumModal() {
    document.getElementById('curriculumModal').classList.add('hidden');
    document.getElementById('curriculumModal').classList.remove('flex');
    
    // Reset all forms to add mode
    const courseForm = document.getElementById('modalCourseForm');
    courseForm.reset();
    delete courseForm.dataset.editId;
    courseForm.querySelector('button[type="submit"]').textContent = 'Add Course';
    
    // Reload the page to show updated courses
    location.reload();
}

// Tab switching for modal
function showModalTab(tabName) {
    // Hide all tabs
    document.querySelectorAll('.modal-tab-content').forEach(tab => {
        tab.classList.add('hidden');
    });
    
    // Remove active class from all buttons
    document.querySelectorAll('.modal-tab-button').forEach(btn => {
        btn.classList.remove('active');
    });
    
    // Show selected tab
    document.getElementById(`modal-${tabName}-tab`).classList.remove('hidden');
    
    // Add active class to the corresponding button
    const buttons = document.querySelectorAll('.modal-tab-button');
    buttons.forEach((btn, index) => {
        if (tabName === 'departments' && index === 0) {
            btn.classList.add('active');
        } else if (tabName === 'semesters' && index === 1) {
            btn.classList.add('active');
        } else if (tabName === 'courses' && index === 2) {
            btn.classList.add('active');
        }
    });
    
    // Load data for the tab
    if (tabName === 'departments') {
        loadModalDepartments();
    } else if (tabName === 'semesters') {
        loadModalSemesters();
        loadModalDepartmentsForSelect();
    } else if (tabName === 'courses') {
        loadModalCourses();
        loadModalSemestersForSelect();
        // Reset form to add mode if not in edit mode
        const form = document.getElementById('modalCourseForm');
        if (!form.dataset.editId) {
            form.reset();
            form.querySelector('button[type="submit"]').textContent = 'Add Course';
        }
    }
}

// Load departments
async function loadModalDepartments() {
    try {
        const response = await fetch('Controllers/curriculumController.php?action=getDepartments');
        const data = await response.json();
        
        if (data.success) {
            displayModalDepartments(data.departments);
        }
    } catch (error) {
        console.error('Error loading departments:', error);
    }
}

function displayModalDepartments(departments) {
    const content = document.getElementById('modalDepartmentsContent');
    if (departments.length === 0) {
        content.innerHTML = '<p class="text-on-surface-variant">No departments found.</p>';
        return;
    }
    
    let html = '<div class="grid gap-3">';
    departments.forEach(dept => {
        html += `
            <div class="border-2 border-outline-variant/20 rounded-lg p-3 hover:border-primary transition-all">
                <div class="flex justify-between items-start">
                    <div>
                        <h4 class="font-bold">${dept.name}</h4>
                        <p class="text-sm text-on-surface-variant">Code: ${dept.code}</p>
                        ${dept.description ? `<p class="text-sm mt-1">${dept.description}</p>` : ''}
                    </div>
                    <button onclick="deleteModalDepartment(${dept.id})" class="text-red-500 hover:text-red-700">
                        <span class="material-symbols-outlined text-sm">delete</span>
                    </button>
                </div>
            </div>
        `;
    });
    html += '</div>';
    content.innerHTML = html;
}

// Load semesters
async function loadModalSemesters() {
    try {
        const response = await fetch('Controllers/curriculumController.php?action=getSemesters');
        const data = await response.json();
        
        if (data.success) {
            displayModalSemesters(data.semesters);
        }
    } catch (error) {
        console.error('Error loading semesters:', error);
    }
}

function displayModalSemesters(semesters) {
    const content = document.getElementById('modalSemestersContent');
    if (semesters.length === 0) {
        content.innerHTML = '<p class="text-on-surface-variant">No semesters found.</p>';
        return;
    }
    
    let html = '<div class="grid gap-3">';
    semesters.forEach(sem => {
        html += `
            <div class="border-2 border-outline-variant/20 rounded-lg p-3 hover:border-primary transition-all">
                <div class="flex justify-between items-start">
                    <div>
                        <h4 class="font-bold">${sem.name}</h4>
                        <p class="text-sm text-on-surface-variant">Department: ${sem.department_name} | Semester ${sem.semester_number}</p>
                    </div>
                    <button onclick="deleteModalSemester(${sem.id})" class="text-red-500 hover:text-red-700">
                        <span class="material-symbols-outlined text-sm">delete</span>
                    </button>
                </div>
            </div>
        `;
    });
    html += '</div>';
    content.innerHTML = html;
}

// Load courses
async function loadModalCourses() {
    try {
        const response = await fetch('Controllers/curriculumController.php?action=getCourses');
        const data = await response.json();
        
        if (data.success) {
            displayModalCourses(data.courses);
        }
    } catch (error) {
        console.error('Error loading courses:', error);
    }
}

function displayModalCourses(courses) {
    const content = document.getElementById('modalCoursesContent');
    if (courses.length === 0) {
        content.innerHTML = '<p class="text-on-surface-variant">No courses found.</p>';
        return;
    }
    
    let html = '<div class="grid gap-3">';
    courses.forEach(course => {
        html += `
            <div class="border-2 border-outline-variant/20 rounded-lg p-3 hover:border-primary transition-all">
                <div class="flex justify-between items-start">
                    <div class="flex gap-3 flex-1">
                        <div class="w-2 h-12 rounded-full" style="background-color: ${course.color}"></div>
                        <div class="flex-1">
                            <h4 class="font-bold">${course.course_name}</h4>
                            <p class="text-sm text-on-surface-variant">Code: ${course.course_code} | ${course.duration_weeks} weeks</p>
                            <p class="text-sm text-on-surface-variant">Semester: ${course.semester_name}</p>
                            <span class="inline-block mt-1 px-2 py-1 rounded-full text-xs font-bold ${
                                course.status === 'active' ? 'bg-green-100 text-green-800' :
                                course.status === 'completed' ? 'bg-gray-100 text-gray-800' :
                                'bg-blue-100 text-blue-800'
                            }">${course.status}</span>
                        </div>
                    </div>
                    <button onclick="deleteModalCourse(${course.id})" class="text-red-500 hover:text-red-700">
                        <span class="material-symbols-outlined text-sm">delete</span>
                    </button>
                </div>
            </div>
        `;
    });
    html += '</div>';
    content.innerHTML = html;
}

// Load departments for select dropdown
async function loadModalDepartmentsForSelect() {
    try {
        const response = await fetch('Controllers/curriculumController.php?action=getDepartments');
        const data = await response.json();
        
        if (data.success) {
            const select = document.getElementById('modalDepartmentSelect');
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
async function loadModalSemestersForSelect() {
    try {
        const response = await fetch('Controllers/curriculumController.php?action=getSemesters');
        const data = await response.json();
        
        if (data.success) {
            const select = document.getElementById('modalSemesterSelect');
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
document.getElementById('modalDepartmentForm').addEventListener('submit', async (e) => {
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
                timer: 1500
            });
            e.target.reset();
            loadModalDepartments();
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

document.getElementById('modalSemesterForm').addEventListener('submit', async (e) => {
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
                timer: 1500
            });
            e.target.reset();
            loadModalSemesters();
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

document.getElementById('modalCourseForm').addEventListener('submit', async (e) => {
    e.preventDefault();
    const formData = new FormData(e.target);
    const editId = e.target.dataset.editId;
    
    if (editId) {
        formData.append('action', 'updateCourse');
        formData.append('id', editId);
    } else {
        formData.append('action', 'addCourse');
    }
    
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
                timer: 1500
            });
            e.target.reset();
            delete e.target.dataset.editId;
            e.target.querySelector('button[type="submit"]').textContent = 'Add Course';
            loadModalCourses();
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
            text: editId ? 'Failed to update course' : 'Failed to add course'
        });
    }
});

// Delete functions
async function deleteModalDepartment(id) {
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
            loadModalDepartments();
        }
    }
}

async function deleteModalSemester(id) {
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
            loadModalSemesters();
        }
    }
}

async function deleteModalCourse(id) {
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
            loadModalCourses();
        }
    }
}

// Close modal when clicking outside
document.getElementById('curriculumModal').addEventListener('click', function(e) {
    if (e.target === this) {
        closeCurriculumModal();
    }
});
