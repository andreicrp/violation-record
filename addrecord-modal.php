<!-- addrecord-modal.php -->
<link rel="stylesheet" href="css/addrecord-modal.css">

<!-- Add Record Modal -->
<div class="addrecord-modal-overlay" id="addRecordModal">
    <div class="addrecord-modal">
        <div class="addrecord-modal-header">
            <h2>Add Record</h2>
            <button class="addrecord-modal-close" onclick="closeAddRecordModal()">
                <i class="fas fa-times"></i>
            </button>
        </div>
        
        <div class="addrecord-modal-body">
            <form class="addrecord-form" id="addRecordForm">
                <!-- Student Selection -->
                <div class="addrecord-form-group">
                    <label class="addrecord-form-label">
                        Student <span class="addrecord-required">*</span>
                    </label>
                    <div class="student-multiselect">
                        <div class="student-select-display" id="studentSelectDisplay" onclick="toggleStudentDropdown()">
                            <span class="student-placeholder">Select students...</span>
                        </div>
                        <div class="student-dropdown" id="studentDropdown">
                            <div class="student-dropdown-search">
                                <input type="text" id="studentSearchInput" placeholder="Search students..." onclick="event.stopPropagation()">
                            </div>
                            <div class="student-options" id="studentOptions">
                                <!-- Student options will be populated here -->
                            </div>
                            <div class="student-dropdown-footer">
                                <span class="selected-count" id="selectedCount">Nothing selected</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Minor Offenses -->
                <div class="addrecord-form-group">
                    <label class="addrecord-form-label" style="color: #10b981; font-weight: 600;">
                        Minor Offenses
                    </label>
                    <select class="addrecord-form-select" id="minorOffenses" name="minor_offenses">
                        <option value="">Nothing selected</option>
                        <option value="Late Arrival">Late Arrival</option>
                        <option value="Improper Uniform">Improper Uniform</option>
                        <option value="Leaving classroom messy">Leaving classroom messy</option>
                        <option value="Borrowing or lending money">Borrowing or lending money</option>
                        <option value="Eating in class">Eating in class</option>
                        <option value="Running in hallways">Running in hallways</option>
                    </select>
                </div>

                <!-- Serious Offenses -->
                <div class="addrecord-form-group">
                    <label class="addrecord-form-label" style="color: #f59e0b; font-weight: 600;">
                        Serious Offenses
                    </label>
                    <select class="addrecord-form-select" id="seriousOffenses" name="serious_offenses">
                        <option value="">Nothing selected</option>
                        <option value="Use of vulgar language">Use of vulgar language</option>
                        <option value="Rude behavior to visitors or parents">Rude behavior to visitors or parents</option>
                        <option value="Use of Gadget in Class">Use of Gadget in Class</option>
                        <option value="Sleeping in Class">Sleeping in Class</option>
                        <option value="Cheating on exam">Cheating on exam</option>
                        <option value="Vandalism">Vandalism</option>
                    </select>
                </div>

                <!-- Major Offenses -->
                <div class="addrecord-form-group">
                    <label class="addrecord-form-label" style="color: #ef4444; font-weight: 600;">
                        Major Offenses
                    </label>
                    <select class="addrecord-form-select" id="majorOffenses" name="major_offenses">
                        <option value="">Nothing selected</option>
                        <option value="Harassment of students/staff">Harassment of students/staff</option>
                        <option value="Extortion or blackmail">Extortion or blackmail</option>
                        <option value="Stealing school or class funds">Stealing school or class funds</option>
                        <option value="Physical assault">Physical assault</option>
                        <option value="Fighting">Fighting</option>
                        <option value="Possession of weapons">Possession of weapons</option>
                    </select>
                </div>
            </form>
        </div>
        
        <div class="addrecord-modal-footer">
            <button class="addrecord-modal-btn btn-add-record" id="addRecordBtn" onclick="submitAddRecord()" disabled>
                Add
            </button>
            <button class="addrecord-modal-btn btn-cancel-add-record" onclick="closeAddRecordModal()">
                Close
            </button>
        </div>
    </div>
</div>

<script>
// Sample student data
const studentsData = [
    { id: '22-0962-208', name: 'Carpio Sagun', fullName: 'Carpio Sagun (22-0962-208)', grade: 'Grade 10', section: 'Hope', avatar: '' },
    { id: '22-0000-000', name: 'Raymond Paderon', fullName: 'Raymond Paderon (22-0000-000)', grade: 'Grade 10', section: 'Joy', avatar: '' },
    { id: '00-0000-001', name: 'Student One', fullName: 'Student One (00-0000-001)', grade: 'Grade 7', section: 'Love', avatar: '' },
    { id: '22-1000-100', name: 'Christian Feliciano', fullName: 'Christian Feliciano (22-1000-100)', grade: 'Grade 7', section: 'Hope', avatar: '' }
];

let selectedStudents = [];

// Initialize
document.addEventListener('DOMContentLoaded', function() {
    if (document.getElementById('studentOptions')) {
        populateStudentOptions();
        setupEventListeners();
    }
});

// Populate student options
function populateStudentOptions() {
    const studentOptions = document.getElementById('studentOptions');
    if (!studentOptions) return;
    
    studentOptions.innerHTML = studentsData.map((student, index) => `
        <div class="student-option" data-index="${index}" onclick="toggleStudentSelection(${index}, event)">
            <input type="checkbox" class="student-option-checkbox" id="student-${index}" data-index="${index}" onclick="toggleStudentSelection(${index}, event)">
            <label for="student-${index}" class="student-option-label">${student.fullName}</label>
            <i class="fas fa-check student-check-icon"></i>
        </div>
    `).join('');
}

// Toggle dropdown
function toggleStudentDropdown() {
    const dropdown = document.getElementById('studentDropdown');
    const display = document.getElementById('studentSelectDisplay');
    
    if (dropdown.classList.contains('show')) {
        dropdown.classList.remove('show');
        display.classList.remove('active');
    } else {
        dropdown.classList.add('show');
        display.classList.add('active');
    }
}

// Close dropdown when clicking outside
document.addEventListener('click', function(e) {
    const dropdown = document.getElementById('studentDropdown');
    const display = document.getElementById('studentSelectDisplay');
    
    if (dropdown && display && !dropdown.contains(e.target) && !display.contains(e.target)) {
        dropdown.classList.remove('show');
        display.classList.remove('active');
    }
});

// Toggle student selection
function toggleStudentSelection(index, event) {
    event.stopPropagation();
    
    const checkbox = document.getElementById(`student-${index}`);
    const option = document.querySelector(`.student-option[data-index="${index}"]`);
    
    checkbox.checked = !checkbox.checked;
    
    if (checkbox.checked) {
        option.classList.add('selected');
        if (!selectedStudents.find(s => s.index === index)) {
            selectedStudents.push({ ...studentsData[index], index: index });
        }
    } else {
        option.classList.remove('selected');
        selectedStudents = selectedStudents.filter(s => s.index !== index);
    }
    
    updateSelectedDisplay();
    checkFormValidity();
}

// Update selected display
function updateSelectedDisplay() {
    const display = document.getElementById('studentSelectDisplay');
    const count = selectedStudents.length;
    
    if (count === 0) {
        document.getElementById('selectedCount').textContent = 'Nothing selected';
        display.innerHTML = '<span class="student-placeholder">Select students...</span>';
    } else {
        document.getElementById('selectedCount').textContent = `${count} selected`;
        
        const displayText = selectedStudents.map(s => s.fullName).join(', ');
        display.innerHTML = `<span class="student-selected-text">${displayText}</span>`;
    }
}

// Setup event listeners
function setupEventListeners() {
    const searchInput = document.getElementById('studentSearchInput');
    if (searchInput) {
        searchInput.addEventListener('input', function(e) {
            e.stopPropagation();
            const searchTerm = e.target.value.toLowerCase();
            const options = document.querySelectorAll('.student-option');
            
            options.forEach(option => {
                const text = option.textContent.toLowerCase();
                option.style.display = text.includes(searchTerm) ? 'flex' : 'none';
            });
        });
    }

    // Offense dropdowns
    const minorSelect = document.getElementById('minorOffenses');
    const seriousSelect = document.getElementById('seriousOffenses');
    const majorSelect = document.getElementById('majorOffenses');
    
    if (minorSelect) minorSelect.addEventListener('change', checkFormValidity);
    if (seriousSelect) seriousSelect.addEventListener('change', checkFormValidity);
    if (majorSelect) majorSelect.addEventListener('change', checkFormValidity);
}

// Check form validity
function checkFormValidity() {
    const hasStudents = selectedStudents.length > 0;
    const minorSelected = document.getElementById('minorOffenses')?.value !== '';
    const seriousSelected = document.getElementById('seriousOffenses')?.value !== '';
    const majorSelected = document.getElementById('majorOffenses')?.value !== '';
    
    const hasViolation = minorSelected || seriousSelected || majorSelected;
    const isValid = hasStudents && hasViolation;
    
    const addBtn = document.getElementById('addRecordBtn');
    if (addBtn) addBtn.disabled = !isValid;
}

// Open modal
function openAddRecordModal() {
    const modal = document.getElementById('addRecordModal');
    if (modal) {
        modal.classList.add('show');
        document.body.style.overflow = 'hidden';
    }
}

// Close modal
function closeAddRecordModal() {
    const modal = document.getElementById('addRecordModal');
    if (modal) {
        modal.classList.remove('show');
        document.body.style.overflow = '';
        resetAddRecordForm();
    }
}

// Reset form
function resetAddRecordForm() {
    const form = document.getElementById('addRecordForm');
    if (form) form.reset();
    
    selectedStudents = [];
    updateSelectedDisplay();
    
    // Uncheck all checkboxes
    document.querySelectorAll('.student-option-checkbox').forEach(cb => cb.checked = false);
    document.querySelectorAll('.student-option').forEach(opt => opt.classList.remove('selected'));
    
    checkFormValidity();
}

// Submit add record
function submitAddRecord() {
    if (selectedStudents.length === 0) {
        alert('Please select at least one student');
        return;
    }
    
    const minorOffense = document.getElementById('minorOffenses').value;
    const seriousOffense = document.getElementById('seriousOffenses').value;
    const majorOffense = document.getElementById('majorOffenses').value;
    
    let violation = '';
    let violationType = '';
    
    if (minorOffense) {
        violation = minorOffense;
        violationType = 'Minor';
    } else if (seriousOffense) {
        violation = seriousOffense;
        violationType = 'Serious';
    } else if (majorOffense) {
        violation = majorOffense;
        violationType = 'Major';
    }
    
    if (!violation) {
        alert('Please select at least one violation');
        return;
    }
    
    // Show loading
    const btn = document.getElementById('addRecordBtn');
    btn.disabled = true;
    btn.textContent = 'Adding...';
    
    // Simulate API call
    setTimeout(() => {
        selectedStudents.forEach(student => {
            addViolationToTable({
                student: student,
                violationType: violationType,
                violation: violation
            });
        });
        
        alert(`Successfully added ${selectedStudents.length} violation record(s)!`);
        closeAddRecordModal();
        location.reload();
    }, 1000);
}

// Add violation to table
function addViolationToTable(data) {
    const tbody = document.getElementById('violationTableBody');
    if (!tbody) return;
    
    const now = new Date();
    const dateStr = now.toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' }) + ' ' + 
                    now.toLocaleTimeString('en-US', { hour: 'numeric', minute: '2-digit', hour12: true });
    
    const newId = Date.now() + Math.random();
    
    const row = document.createElement('tr');
    row.dataset.violationId = newId;
    row.dataset.studentName = data.student.name;
    row.dataset.studentId = data.student.id;
    row.dataset.grade = `${data.student.grade} - ${data.student.section}`;
    row.dataset.violation = data.violation;
    row.dataset.type = data.violationType;
    row.dataset.status = 'Pending';
    row.dataset.date = dateStr;
    
    row.innerHTML = `
        <td class="checkbox-col">
            <input type="checkbox" class="violation-checkbox" value="${newId}">
        </td>
        <td>
            <div class="student-cell">
                <img src="${data.student.avatar || 'https://ui-avatars.com/api/?name=' + encodeURIComponent(data.student.name) + '&background=e5e7eb&color=6b7280&size=36'}" 
                     alt="${data.student.name}" 
                     class="student-cell-avatar">
                <div class="student-cell-info">
                    <span class="student-cell-name">${data.student.name}</span>
                    <span class="student-cell-id">ID: ${data.student.id}</span>
                </div>
            </div>
        </td>
        <td>
            <div class="year-cell">
                <span class="year-grade">${data.student.grade} - ${data.student.section}</span>
                <span class="year-school">2025-2026</span>
            </div>
        </td>
        <td>${data.violation}</td>
        <td>${dateStr}</td>
        <td>
            <span class="type-badge ${data.violationType.toLowerCase()}">
                ${data.violationType}
            </span>
        </td>
        <td>
            <span class="status-badge pending">
                Pending
            </span>
        </td>
        <td>
            <div class="action-buttons">
                <button class="btn-status" onclick="changeStatus(${newId})">
                    <i class="fas fa-flag"></i> Status
                </button>
                <button class="btn-delete" onclick="deleteViolation(${newId})">
                    <i class="fas fa-trash"></i>
                </button>
            </div>
        </td>
    `;
    
    tbody.insertBefore(row, tbody.firstChild);
}

// Close modal with Escape
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape' && document.getElementById('addRecordModal')?.classList.contains('show')) {
        closeAddRecordModal();
    }
});
</script>