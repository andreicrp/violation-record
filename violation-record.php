<?php
// violation-record.php - With Status Modal Implementation
include 'header.php';
include 'sidebar.php';

// Hardcoded violation records
$violations = [
    [
        'id' => 1,
        'student_name' => 'Student Number One',
        'student_id' => '00-0000-001',
        'grade' => 'Grade 7 - Love',
        'school_year' => '2025-2026',
        'violation' => 'Harassment of students/staff',
        'date_reported' => 'Nov 22, 2025 02:54 AM',
        'type' => 'Major',
        'status' => 'Escalated',
        'avatar' => ''
    ],
    [
        'id' => 2,
        'student_name' => 'Student Number One',
        'student_id' => '00-0000-001',
        'grade' => 'Grade 7 - Love',
        'school_year' => '2025-2026',
        'violation' => 'Rude behavior to visitors or parents',
        'date_reported' => 'Nov 22, 2025 02:54 AM',
        'type' => 'Serious',
        'status' => 'Pending',
        'avatar' => ''
    ],
    [
        'id' => 3,
        'student_name' => 'Student Number One',
        'student_id' => '00-0000-001',
        'grade' => 'Grade 7 - Love',
        'school_year' => '2025-2026',
        'violation' => 'Leaving classroom messy',
        'date_reported' => 'Nov 22, 2025 02:54 AM',
        'type' => 'Minor',
        'status' => 'Resolved',
        'avatar' => ''
    ],
    [
        'id' => 4,
        'student_name' => 'Student Number One',
        'student_id' => '00-0000-001',
        'grade' => 'Grade 7 - Love',
        'school_year' => '2025-2026',
        'violation' => 'Borrowing or lending money',
        'date_reported' => 'Nov 22, 2025 02:54 AM',
        'type' => 'Minor',
        'status' => 'Resolved',
        'avatar' => ''
    ],
    [
        'id' => 5,
        'student_name' => 'Student Number One',
        'student_id' => '00-0000-001',
        'grade' => 'Grade 7 - Love',
        'school_year' => '2025-2026',
        'violation' => 'Extortion or blackmail',
        'date_reported' => 'Nov 22, 2025 02:50 AM',
        'type' => 'Major',
        'status' => 'Resolved',
        'avatar' => ''
    ],
    [
        'id' => 6,
        'student_name' => 'Student Number Two',
        'student_id' => '00-0000-002',
        'grade' => 'Grade 8 - Hope',
        'school_year' => '2025-2026',
        'violation' => 'Use of vulgar language',
        'date_reported' => 'Nov 21, 2025 10:30 AM',
        'type' => 'Serious',
        'status' => 'Resolved',
        'avatar' => ''
    ]
];

$totalViolations = count($violations);
?>

<!-- Include CSS -->
<link rel="stylesheet" href="css/violation-record.css">
<link rel="stylesheet" href="css/status-modal.css">
<link rel="stylesheet" href="css/resolution-modal.css">

<main class="main-content">
    <!-- Violation Record Card -->
    <div class="violation-record-card">
        <div class="violation-card-header">
            <div class="violation-title-section">
                <h3>Violation Record List</h3>
                <p class="subtitle"><?php echo $totalViolations; ?> violation record(s)</p>
            </div>
            <div class="violation-header-actions">
                <div class="export-group">
                    <span class="export-label">Export</span>
                    <input type="date" class="date-input" id="exportDate" value="<?php echo date('Y-m-d'); ?>">
                    <button class="btn-export" onclick="exportRecords()">
                        <i class="fas fa-file-pdf"></i> Export
                    </button>
                </div>
                <button class="btn-add-record" onclick="openAddRecordModal()">
                    <i class="fas fa-plus"></i> Add new record
                </button>
                <button class="btn-resolve-selected" id="resolveSelectedBtn" onclick="resolveSelected()" style="display: none;">
                    <i class="fas fa-check"></i> Resolve Selected
                </button>
                <button class="btn-delete-selected" id="deleteSelectedBtn" onclick="deleteSelected()" style="display: none;">
                    <i class="fas fa-trash"></i> Delete Selected
                </button>
            </div>
        </div>

        <!-- Table Controls -->
        <div class="table-controls">
            <div class="entries-control">
                <select id="entriesPerPage" class="entries-select">
                    <option value="10">10</option>
                    <option value="25">25</option>
                    <option value="50">50</option>
                    <option value="100">100</option>
                </select>
                <span>entries per page</span>
            </div>
            <div class="search-control">
                <label>Search:</label>
                <input type="text" id="searchInput" class="search-input" placeholder="">
            </div>
        </div>

        <!-- Violation Table -->
        <div class="table-container">
            <table class="violation-table">
                <thead>
                    <tr>
                        <th class="checkbox-col">
                            <input type="checkbox" id="selectAll">
                        </th>
                        <th>STUDENT</th>
                        <th>YEAR</th>
                        <th>VIOLATION</th>
                        <th>DATE REPORTED</th>
                        <th>TYPE</th>
                        <th>STATUS</th>
                        <th>ACTIONS</th>
                    </tr>
                </thead>
                <tbody id="violationTableBody">
                    <?php foreach ($violations as $violation): ?>
                    <tr data-violation-id="<?php echo $violation['id']; ?>" data-student-name="<?php echo htmlspecialchars($violation['student_name']); ?>" data-student-id="<?php echo $violation['student_id']; ?>" data-grade="<?php echo $violation['grade']; ?>" data-violation="<?php echo htmlspecialchars($violation['violation']); ?>" data-type="<?php echo $violation['type']; ?>" data-status="<?php echo $violation['status']; ?>" data-date="<?php echo $violation['date_reported']; ?>">
                        <td class="checkbox-col">
                            <input type="checkbox" class="violation-checkbox" value="<?php echo $violation['id']; ?>">
                        </td>
                        <td>
                            <div class="student-cell">
                                <img src="<?php echo $violation['avatar'] ?: 'https://ui-avatars.com/api/?name=' . urlencode($violation['student_name']) . '&background=e5e7eb&color=6b7280&size=36'; ?>" alt="<?php echo $violation['student_name']; ?>" class="student-cell-avatar">
                                <div class="student-cell-info">
                                    <span class="student-cell-name"><?php echo $violation['student_name']; ?></span>
                                    <span class="student-cell-id">ID: <?php echo $violation['student_id']; ?></span>
                                </div>
                            </div>
                        </td>
                        <td>
                            <div class="year-cell">
                                <span class="year-grade"><?php echo $violation['grade']; ?></span>
                                <span class="year-school"><?php echo $violation['school_year']; ?></span>
                            </div>
                        </td>
                        <td><?php echo $violation['violation']; ?></td>
                        <td><?php echo $violation['date_reported']; ?></td>
                        <td>
                            <span class="type-badge <?php echo strtolower($violation['type']); ?>">
                                <?php echo $violation['type']; ?>
                            </span>
                        </td>
                        <td>
                            <span class="status-badge <?php echo strtolower($violation['status']); ?>">
                                <?php echo $violation['status']; ?>
                            </span>
                        </td>
                        <td>
                            <div class="action-buttons">
                                <button class="btn-status" onclick="openStatusModal(<?php echo $violation['id']; ?>)">
                                    <i class="fas fa-flag"></i> Status
                                </button>
                                <?php if ($violation['status'] === 'Resolved'): ?>
                                <button class="btn-doc-proof" onclick="viewResolutionLetter(<?php echo $violation['id']; ?>)">
                                    <i class="fas fa-file-alt"></i> Doc Proof
                                </button>
                                <?php endif; ?>
                                <button class="btn-delete" onclick="deleteViolation(<?php echo $violation['id']; ?>)">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <!-- Table Footer -->
        <div class="table-footer">
            <span class="showing-text">Showing 1 to <?php echo $totalViolations; ?> of <?php echo $totalViolations; ?> entries</span>
            <div class="pagination">
                <button class="page-btn" disabled>«</button>
                <button class="page-btn" disabled>‹</button>
                <button class="page-btn active">1</button>
                <button class="page-btn" disabled>›</button>
                <button class="page-btn" disabled>»</button>
            </div>
        </div>
    </div>
</main>

<!-- Resolution Letter Modal -->
<div class="resolution-modal-overlay" id="resolutionModal">
    <div class="resolution-modal">
        <div class="resolution-modal-header">
            <h2>Violation Resolution Letter</h2>
            <div class="resolution-header-actions">
                <button class="btn-print" onclick="printLetter()">
                    <i class="fas fa-print"></i> Print
                </button>
                <button class="btn-pdf" onclick="downloadPDF()">
                    <i class="fas fa-file-pdf"></i> PDF
                </button>
                <button class="resolution-modal-close" onclick="closeResolutionModal()">
                    <i class="fas fa-times"></i>
                </button>
            </div>
        </div>
        <div class="resolution-modal-body">
            <div class="letter-content" id="letterContent">
                <!-- School Header -->
                <div class="school-header">
                    <div class="school-header-content">
                        <img src="images/phcm-logo.png" alt="School Logo" class="school-logo">
                        <div class="school-header-text">
                            <p class="school-country">Republic of the Philippines</p>
                            <h2 class="school-name">PERPETUAL HELP COLLEGE OF MANILA</h2>
                            <p class="school-motto">CHARACTER BUILDING IS NATION BUILDING</p>
                        </div>
                    </div>
                    <div class="school-header-line"></div>
                </div>
                
                <h1 class="letter-title">VIOLATION RESOLUTION LETTER</h1>
                
                <div class="letter-info">
                    <p><strong>Date:</strong> <span id="letterDate">November 21, 2025</span></p>
                    <p><strong>Student Name:</strong> <span id="letterStudentName">Student Number One</span></p>
                    <p><strong>Student ID:</strong> <span id="letterStudentId">00-0000-001</span></p>
                    <p><strong>Grade/Section:</strong> <span id="letterGrade">Grade 7 - Love</span></p>
                </div>
                
                <div class="letter-body">
                    <p>To whom it may concern,</p>
                    
                    <p>This letter serves to inform you that the following violation(s) committed by <strong id="letterStudentNameBody">Student Number One</strong> have been officially resolved:</p>
                    
                    <table class="letter-table">
                        <thead>
                            <tr>
                                <th>Violation</th>
                                <th>Type</th>
                                <th>Date Committed</th>
                                <th>Resolved Date</th>
                            </tr>
                        </thead>
                        <tbody id="letterViolationsTable">
                            <!-- Violations will be inserted here -->
                        </tbody>
                    </table>
                    
                    <p>The student has complied with the required corrective actions, and the matter(s) have now been closed in accordance with the school's disciplinary procedures.</p>
                    
                    <p>We encourage the student to continue demonstrating positive behavior and adhering to all school rules moving forward.</p>
                    
                    <p>If further clarification is needed, please contact the school administration.</p>
                    
                    <p>Respectfully,</p>
                </div>
                
                <div class="letter-signature">
                    <div class="signature-line"></div>
                    <p>Sheryl B. Gamboa</p>
                    <p>Prefect of Discipline</p>
                    <p>Perpetual Help College of Manila</p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Include Status Change Modal -->
<?php include 'status-modal.php'; ?>

<!-- Include Add Record Modal (if exists) -->
<?php 
if (file_exists('addrecord-modal.php')) {
    include 'addrecord-modal.php'; 
}
?>

<script>
// Ensure openStatusModal is available globally (will be overridden by status-modal.php)
if (typeof openStatusModal === 'undefined') {
    console.error('openStatusModal function not found!');
    window.openStatusModal = function(id) {
        alert('Status modal function not loaded properly. Please refresh the page.');
    };
}

document.addEventListener('DOMContentLoaded', function() {
    const selectAllCheckbox = document.getElementById('selectAll');
    const violationCheckboxes = document.querySelectorAll('.violation-checkbox');
    const resolveSelectedBtn = document.getElementById('resolveSelectedBtn');
    const deleteSelectedBtn = document.getElementById('deleteSelectedBtn');

    function updateActionButtons() {
        const checkedBoxes = document.querySelectorAll('.violation-checkbox:checked');
        const count = checkedBoxes.length;
        
        resolveSelectedBtn.style.display = count > 0 ? 'inline-flex' : 'none';
        deleteSelectedBtn.style.display = count > 0 ? 'inline-flex' : 'none';
    }

    // Select All functionality
    selectAllCheckbox.addEventListener('change', function() {
        violationCheckboxes.forEach(checkbox => {
            checkbox.checked = this.checked;
        });
        updateActionButtons();
    });

    // Individual checkbox change
    violationCheckboxes.forEach(checkbox => {
        checkbox.addEventListener('change', function() {
            const allChecked = document.querySelectorAll('.violation-checkbox:checked').length === violationCheckboxes.length;
            const someChecked = document.querySelectorAll('.violation-checkbox:checked').length > 0;
            selectAllCheckbox.checked = allChecked;
            selectAllCheckbox.indeterminate = someChecked && !allChecked;
            updateActionButtons();
        });
    });

    // Search functionality
    document.getElementById('searchInput').addEventListener('input', function() {
        const searchTerm = this.value.toLowerCase();
        const rows = document.querySelectorAll('#violationTableBody tr');
        
        rows.forEach(row => {
            const text = row.textContent.toLowerCase();
            row.style.display = text.includes(searchTerm) ? '' : 'none';
        });
        updateShowingText();
    });
});

function updateShowingText() {
    const visibleRows = document.querySelectorAll('#violationTableBody tr:not([style*="display: none"])').length;
    document.querySelector('.showing-text').textContent = `Showing 1 to ${visibleRows} of ${visibleRows} entries`;
}

// Export Records
function exportRecords() {
    const date = document.getElementById('exportDate').value;
    const dateObj = new Date(date);
    const formattedDate = dateObj.toLocaleDateString('en-US', { year: 'numeric', month: 'long', day: 'numeric' });
    
    if (!date) {
        alert('Please select a date to export records.');
        return;
    }
    
    const rows = document.querySelectorAll('#violationTableBody tr');
    let csvContent = "data:text/csv;charset=utf-8,";
    csvContent += "Student Name,Student ID,Grade,Violation,Date Reported,Type,Status\n";
    
    let exportCount = 0;
    rows.forEach(row => {
        if (row.style.display === 'none') return;
        
        const studentName = row.dataset.studentName;
        const studentId = row.dataset.studentId;
        const grade = row.dataset.grade;
        const violation = row.dataset.violation;
        const dateReported = row.dataset.date;
        const type = row.dataset.type;
        const status = row.dataset.status;
        
        csvContent += `"${studentName}","${studentId}","${grade}","${violation}","${dateReported}","${type}","${status}"\n`;
        exportCount++;
    });
    
    if (exportCount === 0) {
        alert('No records to export.');
        return;
    }
    
    const link = document.createElement('a');
    link.setAttribute('href', encodeURI(csvContent));
    link.setAttribute('download', `violation_records_${date}.csv`);
    document.body.appendChild(link);
    link.click();
    link.remove();
    
    alert(`Successfully exported ${exportCount} violation record(s) for ${formattedDate}!`);
}

// Open Add Record Modal placeholder
function openAddRecordModal() {
    alert('Add Record Modal - To be implemented');
}

// Resolve Selected
function resolveSelected() {
    const checkedBoxes = document.querySelectorAll('.violation-checkbox:checked');
    if (checkedBoxes.length === 0) {
        alert('Please select at least one violation to resolve.');
        return;
    }
    
    if (confirm(`Are you sure you want to resolve ${checkedBoxes.length} selected violation(s)?`)) {
        checkedBoxes.forEach(checkbox => {
            const row = checkbox.closest('tr');
            const statusBadge = row.querySelector('.status-badge');
            statusBadge.textContent = 'Resolved';
            statusBadge.className = 'status-badge resolved';
            row.dataset.status = 'Resolved';
            checkbox.checked = false;
            
            // Add Doc Proof button if not exists
            const actionButtons = row.querySelector('.action-buttons');
            if (!actionButtons.querySelector('.btn-doc-proof')) {
                const violationId = row.dataset.violationId;
                const docBtn = document.createElement('button');
                docBtn.className = 'btn-doc-proof';
                docBtn.innerHTML = '<i class="fas fa-file-alt"></i> Doc Proof';
                docBtn.onclick = function() { 
                    viewResolutionLetter(violationId); 
                };
                actionButtons.insertBefore(docBtn, actionButtons.querySelector('.btn-delete'));
            }
        });
        document.getElementById('selectAll').checked = false;
        document.getElementById('resolveSelectedBtn').style.display = 'none';
        document.getElementById('deleteSelectedBtn').style.display = 'none';
        alert('Selected violations have been resolved!');
    }
}

// Delete Selected
function deleteSelected() {
    const checkedBoxes = document.querySelectorAll('.violation-checkbox:checked');
    if (checkedBoxes.length === 0) {
        alert('Please select at least one violation to delete.');
        return;
    }
    
    if (confirm(`Are you sure you want to delete ${checkedBoxes.length} selected violation(s)?`)) {
        checkedBoxes.forEach(checkbox => {
            checkbox.closest('tr').remove();
        });
        document.getElementById('selectAll').checked = false;
        document.getElementById('resolveSelectedBtn').style.display = 'none';
        document.getElementById('deleteSelectedBtn').style.display = 'none';
        updateShowingText();
        alert('Selected violations have been deleted!');
    }
}

// Delete Violation
function deleteViolation(id) {
    if (confirm('Are you sure you want to delete this violation record?')) {
        const row = document.querySelector(`tr[data-violation-id="${id}"]`);
        row.remove();
        updateShowingText();
        alert('Violation record deleted successfully.');
    }
}

// View Resolution Letter
function viewResolutionLetter(id) {
    console.log('Opening letter for violation ID:', id);
    
    const row = document.querySelector(`tr[data-violation-id="${id}"]`);
    if (!row) {
        alert('Error: Could not find violation record.');
        return;
    }
    
    const studentName = row.dataset.studentName;
    const studentId = row.dataset.studentId;
    const grade = row.dataset.grade;
    const violation = row.dataset.violation;
    const type = row.dataset.type;
    const date = row.dataset.date;
    
    // Get all resolved violations for this student
    const allStudentRows = document.querySelectorAll(`tr[data-student-id="${studentId}"]`);
    const studentRows = Array.from(allStudentRows).filter(r => r.dataset.status === 'Resolved');
    
    console.log('Found resolved violations:', studentRows.length);
    
    // Populate letter
    document.getElementById('letterDate').textContent = new Date().toLocaleDateString('en-US', { year: 'numeric', month: 'long', day: 'numeric' });
    document.getElementById('letterStudentName').textContent = studentName;
    document.getElementById('letterStudentId').textContent = studentId;
    document.getElementById('letterGrade').textContent = grade;
    document.getElementById('letterStudentNameBody').textContent = studentName;
    
    // Build violations table
    let tableHTML = '';
    studentRows.forEach(r => {
        const vType = r.dataset.type;
        const typeClass = vType.toLowerCase() === 'minor' ? 'type-minor' : (vType.toLowerCase() === 'serious' ? 'type-serious' : 'type-major');
        tableHTML += `
            <tr>
                <td>${r.dataset.violation}</td>
                <td class="${typeClass}">${vType}</td>
                <td>${r.dataset.date.split(' ')[0]} ${r.dataset.date.split(' ')[1]} ${r.dataset.date.split(' ')[2]}</td>
                <td>${new Date().toLocaleDateString('en-US', { year: 'numeric', month: 'long', day: 'numeric' })}</td>
            </tr>
        `;
    });
    document.getElementById('letterViolationsTable').innerHTML = tableHTML;
    
    // Show modal
    const modal = document.getElementById('resolutionModal');
    modal.classList.add('show');
    document.body.style.overflow = 'hidden';
    
    console.log('Modal should now be visible');
}

// Close Resolution Modal
function closeResolutionModal() {
    document.getElementById('resolutionModal').classList.remove('show');
    document.body.style.overflow = '';
}

// Print Letter
function printLetter() {
    const content = document.getElementById('letterContent').innerHTML;
    const printWindow = window.open('', '_blank', 'width=800,height=600');
    printWindow.document.write(`
        <!DOCTYPE html>
        <html>
        <head>
            <title>Violation Resolution Letter</title>
            <style>
                @page {
                    size: letter;
                    margin: 0.75in;
                }
                
                @media print {
                    html, body {
                        width: 100%;
                        height: 100%;
                    }
                    
                    body {
                        margin: 0;
                        padding: 0;
                    }
                }
                
                * {
                    -webkit-print-color-adjust: exact !important;
                    print-color-adjust: exact !important;
                    box-sizing: border-box;
                }
                
                body { 
                    font-family: 'Times New Roman', Times, serif; 
                    padding: 0;
                    margin: 0;
                    line-height: 1.5;
                    background: white;
                    font-size: 12px;
                }
                
                /* School Header Styles */
                .school-header {
                    margin-bottom: 20px;
                }
                
                .school-header-content {
                    display: flex;
                    align-items: center;
                    gap: 12px;
                    margin-bottom: 8px;
                }
                
                .school-logo {
                    width: 50px;
                    height: 50px;
                    object-fit: contain;
                }
                
                .school-header-text {
                    flex: 1;
                }
                
                .school-country {
                    font-size: 10px;
                    margin: 0;
                    color: #333;
                }
                
                .school-name {
                    font-size: 14px;
                    font-weight: bold;
                    margin: 2px 0;
                    color: #000;
                }
                
                .school-motto {
                    font-size: 9px;
                    margin: 0;
                    color: #333;
                }
                
                .school-header-line {
                    border-top: 2px solid #000;
                    margin-top: 8px;
                }
                
                .letter-title { 
                    text-align: center; 
                    font-size: 16px; 
                    font-weight: bold; 
                    margin: 20px 0; 
                    text-transform: uppercase; 
                }
                
                .letter-info p { 
                    margin: 6px 0; 
                    font-size: 12px; 
                }
                
                .letter-body p { 
                    margin: 10px 0; 
                    font-size: 12px; 
                    text-align: justify;
                    line-height: 1.5;
                }
                
                .letter-table { 
                    width: 100%; 
                    border-collapse: collapse; 
                    margin: 15px 0; 
                }
                
                .letter-table th, .letter-table td { 
                    border: 1px solid #333; 
                    padding: 6px; 
                    text-align: left; 
                    font-size: 11px; 
                }
                
                .letter-table th { 
                    background: #f0f0f0; 
                }
                
                .type-minor { 
                    color: #07df00ff; 
                }
                
                .type-serious { 
                    color: #f59e0b; 
                }
                
                .type-major { 
                    color: #ef4444; 
                }
                
                .signature-line { 
                    width: 200px; 
                    border-top: 1px solid #000; 
                    margin-top: 30px; 
                    margin-bottom: 4px; 
                }
                
                .letter-signature p { 
                    margin: 3px 0; 
                    font-size: 12px; 
                }
            </style>
        </head>
        <body onload="window.print(); window.onafterprint = function(){ window.close(); }">${content}</body>
        </html>
    `);
    printWindow.document.close();
}

// Download PDF
function downloadPDF() {
    alert('PDF generation feature requires a PDF library (e.g., jsPDF).\n\nFor now, please use the Print button and save as PDF from your browser\'s print dialog.');
}

// Close resolution modal on overlay click
document.getElementById('resolutionModal').addEventListener('click', function(e) {
    if (e.target === this) {
        closeResolutionModal();
    }
});

// Close resolution modal with Escape key
document.addEventListener('keydown', function(e) {
    const resolutionModal = document.getElementById('resolutionModal');
    if (e.key === 'Escape' && resolutionModal?.classList.contains('show')) {
        closeResolutionModal();
    }
});
</script>

<?php include 'footer.php'; ?>