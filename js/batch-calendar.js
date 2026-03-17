// Modal functions
function openAddBatchModal() {
    document.getElementById('addBatchModal').classList.remove('hidden');
    document.getElementById('addBatchModal').classList.add('flex');
    loadDepartmentsForBatch();
}

function closeAddBatchModal() {
    document.getElementById('addBatchModal').classList.add('hidden');
    document.getElementById('addBatchModal').classList.remove('flex');
    document.getElementById('addBatchForm').reset();
}

// Global variables for calendar navigation
let currentDate = new Date();
let allBatchSchedules = [];

// Initialize calendar to current month
function initializeCalendar() {
    const now = new Date();
    currentDate = new Date(now.getFullYear(), now.getMonth(), 1); // Set to first day of current month
}

// Load all batch calendars on page load
async function loadAllBatchCalendars() {
    try {
        // Initialize calendar date
        initializeCalendar();
        
        const response = await fetch('Controllers/batchController.php?action=getBatches');
        const data = await response.json();
        
        if (data.success && data.batches.length > 0) {
            // Load schedules for all batches
            allBatchSchedules = [];
            for (const batch of data.batches) {
                const scheduleResponse = await fetch(`Controllers/batchController.php?action=getBatchSchedule&batch_id=${batch.id}`);
                const scheduleData = await scheduleResponse.json();
                
                if (scheduleData.success && scheduleData.schedules.length > 0) {
                    // Add batch info to each schedule
                    scheduleData.schedules.forEach(schedule => {
                        schedule.batch_name = batch.batch_name;
                        schedule.batch_color = batch.color;
                        schedule.batch_id = batch.id;
                    });
                    allBatchSchedules.push(...scheduleData.schedules);
                }
            }
            
            // Generate unified calendar
            generateUnifiedCalendar();
        } else {
            // No batches, still show empty calendar
            generateUnifiedCalendar();
        }
    } catch (error) {
        console.error('Error loading batch calendars:', error);
        // Show empty calendar on error
        generateUnifiedCalendar();
    }
}

// Navigation functions
function previousMonth() {
    currentDate.setMonth(currentDate.getMonth() - 1);
    generateUnifiedCalendar();
}

function nextMonth() {
    currentDate.setMonth(currentDate.getMonth() + 1);
    generateUnifiedCalendar();
}

// Jump to specific month (for testing)
function jumpToMonth(year, month) {
    currentDate = new Date(year, month, 1);
    generateUnifiedCalendar();
}

// Generate unified calendar for current month
function generateUnifiedCalendar() {
    const year = currentDate.getFullYear();
    const month = currentDate.getMonth();
    
    // Update month/year display
    const monthName = new Date(year, month).toLocaleDateString('en-US', { month: 'long', year: 'numeric' });
    document.getElementById('currentMonthYear').textContent = monthName;
    
    // Create date map for current month (weekdays only)
    const dateMap = {};
    allBatchSchedules.forEach(schedule => {
        const start = new Date(schedule.start_date);
        const end = new Date(schedule.end_date);
        
        for (let d = new Date(start); d <= end; d.setDate(d.getDate() + 1)) {
            const dayOfWeek = d.getDay(); // 0 = Sunday, 1 = Monday, ..., 6 = Saturday
            
            // Only include weekdays (Monday = 1 to Friday = 5)
            if (dayOfWeek >= 1 && dayOfWeek <= 5) {
                const dateStr = d.toISOString().split('T')[0];
                const scheduleDate = new Date(d);
                
                // Only include dates in current month view
                if (scheduleDate.getMonth() === month && scheduleDate.getFullYear() === year) {
                    if (!dateMap[dateStr]) {
                        dateMap[dateStr] = [];
                    }
                    dateMap[dateStr].push(schedule);
                }
            }
        }
    });
    
    // Generate calendar HTML
    const firstDay = new Date(year, month, 1);
    const lastDay = new Date(year, month + 1, 0);
    const startDate = new Date(firstDay);
    startDate.setDate(startDate.getDate() - firstDay.getDay());
    
    let html = `
        <table class="w-full border-collapse">
            <thead>
                <tr class="bg-surface-container-low">
                    <th class="p-4 text-center text-sm font-bold text-on-surface-variant">Sun</th>
                    <th class="p-4 text-center text-sm font-bold text-on-surface-variant">Mon</th>
                    <th class="p-4 text-center text-sm font-bold text-on-surface-variant">Tue</th>
                    <th class="p-4 text-center text-sm font-bold text-on-surface-variant">Wed</th>
                    <th class="p-4 text-center text-sm font-bold text-on-surface-variant">Thu</th>
                    <th class="p-4 text-center text-sm font-bold text-on-surface-variant">Fri</th>
                    <th class="p-4 text-center text-sm font-bold text-on-surface-variant">Sat</th>
                </tr>
            </thead>
            <tbody>
    `;
    
    let currentCalendarDate = new Date(startDate);
    let weeksGenerated = 0;
    
    while (weeksGenerated < 6) { // Generate exactly 6 weeks for consistent calendar
        if (currentCalendarDate.getDay() === 0) {
            html += '<tr>';
        }
        
        const dateStr = currentCalendarDate.toISOString().split('T')[0];
        const isCurrentMonth = currentCalendarDate.getMonth() === month;
        const courses = dateMap[dateStr] || [];
        const isToday = currentCalendarDate.toDateString() === new Date().toDateString();
        
        html += `
            <td class="calendar-cell p-3 border border-outline-variant/20 h-32 align-top ${!isCurrentMonth ? 'opacity-40' : ''} ${isToday ? 'bg-primary/10' : ''}">
                <div class="text-xs font-bold text-on-surface-variant mb-2 ${isToday ? 'text-primary' : ''}">${currentCalendarDate.getDate()}</div>
                <div class="space-y-1">
        `;
        
        courses.forEach(course => {
            html += `
                <div class="course-block text-xs px-2 py-1 rounded text-white font-bold truncate cursor-pointer" 
                     style="background-color: ${course.batch_color || course.color}; opacity: 0.95;" 
                     title="${course.course_name} - ${course.batch_name}"
                     onclick="showCourseDetails('${course.course_code}', '${course.course_name}', '${course.batch_name}', '${course.start_date}', '${course.end_date}')">
                    ${course.course_code}
                </div>
            `;
        });
        
        html += `
                </div>
            </td>
        `;
        
        if (currentCalendarDate.getDay() === 6) {
            html += '</tr>';
            weeksGenerated++;
        }
        
        currentCalendarDate.setDate(currentCalendarDate.getDate() + 1);
    }
    
    html += `
            </tbody>
        </table>
    `;
    
    document.getElementById('unifiedCalendar').innerHTML = html;
}

// Show course details
function showCourseDetails(courseCode, courseName, batchName, startDate, endDate) {
    const start = new Date(startDate).toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' });
    const end = new Date(endDate).toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' });
    
    Swal.fire({
        title: courseName,
        html: `
            <div class="text-left">
                <p><strong>Course Code:</strong> ${courseCode}</p>
                <p><strong>Batch:</strong> ${batchName}</p>
                <p><strong>Duration:</strong> ${start} - ${end}</p>
            </div>
        `,
        confirmButtonText: 'Close',
        confirmButtonColor: '#122c7c'
    });
}

// Load departments for batch form
async function loadDepartmentsForBatch() {
    try {
        const response = await fetch('Controllers/curriculumController.php?action=getDepartments');
        const data = await response.json();
        
        if (data.success) {
            const select = document.getElementById('batchDepartmentSelect');
            select.innerHTML = '<option value="">Select Department</option>';
            data.departments.forEach(dept => {
                select.innerHTML += `<option value="${dept.id}">${dept.name}</option>`;
            });
            
            // Add change listener to load semesters
            select.addEventListener('change', loadSemestersForBatch);
        }
    } catch (error) {
        console.error('Error loading departments:', error);
    }
}

// Load semesters for batch form
async function loadSemestersForBatch() {
    const departmentId = document.getElementById('batchDepartmentSelect').value;
    
    if (!departmentId) {
        document.getElementById('batchSemesterSelect').innerHTML = '<option value="">Select Semester</option>';
        return;
    }
    
    try {
        const response = await fetch('Controllers/curriculumController.php?action=getSemesters');
        const data = await response.json();
        
        if (data.success) {
            const select = document.getElementById('batchSemesterSelect');
            select.innerHTML = '<option value="">Select Semester</option>';
            
            data.semesters.forEach(sem => {
                if (sem.department_id == departmentId) {
                    select.innerHTML += `<option value="${sem.id}">${sem.name}</option>`;
                }
            });
        }
    } catch (error) {
        console.error('Error loading semesters:', error);
    }
}

// Form submission
document.getElementById('addBatchForm').addEventListener('submit', async (e) => {
    e.preventDefault();
    const formData = new FormData(e.target);
    formData.append('action', 'addBatch');
    
    try {
        const response = await fetch('Controllers/batchController.php', {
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
            text: 'Failed to create batch'
        });
    }
});

// Delete batch
async function deleteBatch(batchId) {
    const result = await Swal.fire({
        title: 'Are you sure?',
        text: "This will delete the batch and all its schedules!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#122c7c',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Yes, delete it!'
    });
    
    if (result.isConfirmed) {
        const formData = new FormData();
        formData.append('action', 'deleteBatch');
        formData.append('batch_id', batchId);
        
        try {
            const response = await fetch('Controllers/batchController.php', {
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
            }
        } catch (error) {
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: 'Failed to delete batch'
            });
        }
    }
}

// Helper function to convert hex to RGB
function hexToRgb(hex) {
    const result = /^#?([a-f\d]{2})([a-f\d]{2})([a-f\d]{2})$/i.exec(hex);
    return result ? `${parseInt(result[1], 16)}, ${parseInt(result[2], 16)}, ${parseInt(result[3], 16)}` : '0, 0, 0';
}

// Close modal when clicking outside
document.getElementById('addBatchModal').addEventListener('click', function(e) {
    if (e.target === this) {
        closeAddBatchModal();
    }
});
