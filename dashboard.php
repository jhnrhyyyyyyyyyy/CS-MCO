<?php
session_start();
require 'db.php';

if(!isset($_SESSION['user_id'])){
    header('Location: index.php');
    exit;
}

$user_id = $_SESSION['user_id'];
$role = $_SESSION['role'];

// get user info
$stmt = $pdo->prepare('SELECT id,name,email,role FROM users WHERE id = ?');
$stmt->execute([$user_id]);
$user = $stmt->fetch();

// faculty list for booking form
$faculties = $pdo->query("SELECT id,name FROM users WHERE role='faculty'")->fetchAll();

// student list for faculty charts
$students = $pdo->query("SELECT id,name FROM users WHERE role='student'")->fetchAll();

// bookings for this user
if($role === 'student'){
    $stmt = $pdo->prepare('SELECT b.*, u.name AS faculty_name FROM bookings b JOIN users u ON b.faculty_id = u.id WHERE b.student_id = ? ORDER BY b.start_datetime DESC');
    $stmt->execute([$user_id]);
    $bookings = $stmt->fetchAll();
}else{
    $stmt = $pdo->prepare('SELECT b.*, u.name AS student_name FROM bookings b JOIN users u ON b.student_id = u.id WHERE b.faculty_id = ? ORDER BY b.start_datetime DESC');
    $stmt->execute([$user_id]);
    $bookings = $stmt->fetchAll();

    // get faculty availability
    $availability = $pdo->prepare('SELECT * FROM faculty_availability WHERE faculty_id=? ORDER BY day_of_week, start_time');
    $availability->execute([$user_id]);
    $availabilities = $availability->fetchAll();
}

// --- Prepare chart data ---

// Booking status
$statusCounts = ['pending'=>0,'approved'=>0,'cancelled'=>0];
foreach($bookings as $b){ $statusCounts[$b['status']]++; }

// Bookings per faculty (for student)
$bookingsPerFaculty = [];
foreach($faculties as $f){ $bookingsPerFaculty[$f['name']] = 0; }
if($role==='student'){
    foreach($bookings as $b){ $bookingsPerFaculty[$b['faculty_name']]++; }
}

// Bookings per student (for faculty)
$bookingsPerStudent = [];
foreach($students as $s){ $bookingsPerStudent[$s['name']] = 0; }
if($role==='faculty'){
    foreach($bookings as $b){ $bookingsPerStudent[$b['student_name']]++; }
}

// Consultations per day (1=Mon ... 7=Sun)
$days = ['Monday','Tuesday','Wednesday','Thursday','Friday','Saturday','Sunday'];
$consultPerDay = array_fill_keys($days,0);
foreach($bookings as $b){
    $dow = date('N', strtotime($b['start_datetime']));
    $consultPerDay[$days[$dow-1]]++;
}

// Availability per day (for faculty)
$availPerDay = array_fill_keys($days,0);
if($role==='faculty'){
    foreach($availabilities as $a){
        $availPerDay[$days[$a['day_of_week']-1]]++;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>CSHub: Faculty and Student Consultation Scheduling System - Dashboard</title>
<link rel="stylesheet" href="assets/style.css">
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
<div class="top">
    <h3>CSHub: Faculty and Student Consultation Scheduling System</h3>
    <a href="logout.php" class="btn-logout">Logout</a>
</div>

<div class="dashboard-container">

<!-- Left column: Booking or Availability Management -->
<div class="box">
    <?php if($role === 'student'): ?>
        <h4>Book Consultation</h4>
        <form method="post" action="book_action.php" id="bookForm">
            <label>Faculty</label>
            <select name="faculty_id" id="facultySelect" required>
                <option value="">Select faculty</option>
                <?php foreach($faculties as $f): ?>
                    <option value="<?= $f['id'] ?>"><?= htmlspecialchars($f['name']) ?></option>
                <?php endforeach; ?>
            </select>

            <label>Available Slots</label>
            <select name="selected_slot" id="slotSelect" required>
                <option value="">Choose faculty first</option>
            </select>

            <label>Notes</label>
            <input name="notes" placeholder="Optional notes...">

            <input type="hidden" name="student_id" value="<?= $user_id ?>">
            <button type="submit">Request Booking</button>
        </form>

        <script>
        document.getElementById('facultySelect').addEventListener('change', function(){
            var facultyId = this.value;
            var slotSel = document.getElementById('slotSelect');
            slotSel.innerHTML = '<option>Loading...</option>';
            if(!facultyId){
                slotSel.innerHTML = '<option value="">Choose faculty first</option>';
                return;
            }
            fetch('get_slots.php?faculty_id=' + facultyId)
            .then(r => r.json())
            .then(data => {
                if(data.error || data.length === 0){
                    slotSel.innerHTML = '<option value="">No available slots</option>';
                    return;
                }
                slotSel.innerHTML = '';
                data.forEach(function(s){
                    var val = s.day_of_week + '|' + s.slot_start + '|' + s.slot_end + '|' + s.subject;
                    var text = s.day_name + ' ' + s.slot_start.substring(0,5) + ' - ' + s.slot_end.substring(0,5) + ' (' + s.subject + ')';
                    var opt = document.createElement('option');
                    opt.value = val;
                    opt.textContent = text;
                    slotSel.appendChild(opt);
                });
            })
            .catch(function(){
                slotSel.innerHTML = '<option value="">Error loading slots</option>';
            });
        });
        </script>
    <?php else: ?>
        <h4>Manage Availability</h4>
        <form method="post" action="availability_action.php">
            <?php
            $edit = $_SESSION['edit_availability'] ?? null;
            unset($_SESSION['edit_availability']);
            ?>
            <input type="hidden" name="id" value="<?= $edit['id'] ?? '' ?>">
            <input type="hidden" name="action" value="<?= $edit ? 'update' : 'add' ?>">

            <label>Subject</label>
            <input type="text" name="subject" required value="<?= $edit['subject'] ?? '' ?>" placeholder="Subject">

            <label>Day of Week</label>
            <select name="day_of_week" required>
                <?php foreach($days as $idx=>$name): ?>
                    <option value="<?= $idx+1 ?>" <?=($edit && $edit['day_of_week']==$idx+1)?'selected':''?>><?=$name?></option>
                <?php endforeach; ?>
            </select>

            <label>Slot Duration (minutes)</label>
            <input type="number" name="slot_duration" required min="5" max="180" value="<?= $edit['slot_duration'] ?? 30 ?>">

            <label>Start Time</label>
            <input type="time" name="start_time" required value="<?= $edit['start_time'] ?? '' ?>">

            <label>End Time</label>
            <input type="time" name="end_time" required value="<?= $edit['end_time'] ?? '' ?>">

            <button type="submit"><?= $edit ? 'Update Availability' : 'Add Availability' ?></button>
        </form>

        <table>
            <tr>
                <th>Subject</th>
                <th>Day</th>
                <th>Start</th>
                <th>End</th>
                <th>Duration</th>
                <th>Action</th>
            </tr>
            <?php foreach($availabilities as $a): ?>
            <tr>
                <td><?=htmlspecialchars($a['subject'])?></td>
                <td><?= $days[$a['day_of_week']-1] ?></td>
                <td><?= $a['start_time'] ?></td>
                <td><?= $a['end_time'] ?></td>
                <td><?= $a['slot_duration'] ?> min</td>
                <td>
                    <form method="post" action="availability_action.php" style="display:inline">
                        <input type="hidden" name="id" value="<?=$a['id']?>">
                        <button type="submit" name="action" value="edit">Edit</button>
                    </form>
                    <form method="post" action="availability_action.php" style="display:inline">
                        <input type="hidden" name="id" value="<?=$a['id']?>">
                        <button type="submit" name="action" value="delete" onclick="return confirm('Delete this slot?')">Delete</button>
                    </form>
                </td>
            </tr>
            <?php endforeach; ?>
        </table>
    <?php endif; ?>
</div>

<!-- Right column: Bookings -->
<div class="box">
    <h4>Your Bookings</h4>

    <!-- Download PDF button (placed here as requested) -->
    <button id="downloadPDF" class="btn-download" style="background:#1976d2;color:#fff;padding:8px 14px;border:none;border-radius:6px;font-weight:600;margin-bottom:12px;cursor:pointer;">
        Download PDF (Table + Charts)
    </button>

    <!-- Wrap bookings table in bookingsTableSection for PDF capture -->
    <div id="bookingsTableSection">
        <table>
            <tr>
                <?php if($role==='student'): ?><th>Faculty</th><?php else: ?><th>Student</th><?php endif; ?>
                <th>Start</th>
                <th>End</th>
                <th>Status</th>
                <th>Action</th>
            </tr>
            <?php foreach($bookings as $b): ?>
            <tr>
                <?php if($role==='student'): ?>
                    <td><?=htmlspecialchars($b['faculty_name'])?></td>
                <?php else: ?>
                    <td><?=htmlspecialchars($b['student_name'])?></td>
                <?php endif; ?>
                <td><?=htmlspecialchars($b['start_datetime'])?></td>
                <td><?=htmlspecialchars($b['end_datetime'])?></td>
                <td>
                    <span class="status-badge status-<?=htmlspecialchars($b['status'])?>">
                        <?=htmlspecialchars(ucfirst($b['status']))?>
                    </span>
                </td>
                <td>
                    <?php if($role==='student' && $b['status']==='pending'): ?>
                        <form method="post" action="cancel_action.php" style="display:inline">
                            <input type="hidden" name="id" value="<?=$b['id']?>">
                            <button type="submit">Cancel</button>
                        </form>
                    <?php elseif($role==='faculty' && $b['status']==='pending'): ?>
                        <form method="post" action="approve_action.php" style="display:inline">
                            <input type="hidden" name="id" value="<?=$b['id']?>">
                            <button name="action" value="approve" type="submit">Approve</button>
                            <button name="action" value="cancel" type="submit">Cancel</button>
                        </form>
                    <?php else: ?>
                        <span>—</span>
                    <?php endif; ?>
                </td>
            </tr>
            <?php endforeach; ?>
        </table>
    </div>
</div>

</div>

<!-- Analytics Section -->
<div style="padding:30px 50px;">
    <div class="box" style="max-width:1200px; margin:0 auto;" id="chartsSection">
        <h4 style="margin-bottom:30px; text-align:center;">Analytics</h4>

        <div style="display:flex; gap:40px; flex-wrap:wrap; justify-content:space-around;">
            <!-- Booking Status -->
            <div style="flex:1 1 360px; margin-bottom:30px; background:#fff; padding:20px; border-radius:12px; box-shadow:0 6px 15px rgba(0,0,0,0.1);">
                <h5 style="text-align:center; margin-bottom:15px;">Booking Status</h5>
                <canvas id="statusChart"></canvas>
            </div>

            <?php if($role==='student'): ?>
            <!-- Bookings per Faculty -->
            <div style="flex:1 1 360px; margin-bottom:30px; background:#fff; padding:20px; border-radius:12px; box-shadow:0 6px 15px rgba(0,0,0,0.1);">
                <h5 style="text-align:center; margin-bottom:15px;">Bookings per Faculty</h5>
                <canvas id="byFacultyChart"></canvas>
            </div>

            <!-- Consultations per Day -->
            <div style="flex:1 1 720px; margin-bottom:30px; background:#fff; padding:20px; border-radius:12px; box-shadow:0 6px 15px rgba(0,0,0,0.1);">
                <h5 style="text-align:center; margin-bottom:15px;">Consultations per Day of Week</h5>
                <canvas id="perDayChart"></canvas>
            </div>
            <?php else: ?>
            <!-- Bookings per Student -->
            <div style="flex:1 1 360px; margin-bottom:30px; background:#fff; padding:20px; border-radius:12px; box-shadow:0 6px 15px rgba(0,0,0,0.1);">
                <h5 style="text-align:center; margin-bottom:15px;">Bookings per Student</h5>
                <canvas id="byStudentChart"></canvas>
            </div>

            <!-- Availability per Day -->
            <div style="flex:1 1 720px; margin-bottom:30px; background:#fff; padding:20px; border-radius:12px; box-shadow:0 6px 15px rgba(0,0,0,0.1);">
                <h5 style="text-align:center; margin-bottom:15px;">Availability per Day</h5>
                <canvas id="availabilityChart"></canvas>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- html2canvas + jsPDF (UMD) -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>

<script>
// Booking Status Chart
const statusCtx = document.getElementById('statusChart').getContext('2d');
new Chart(statusCtx, {
    type:'pie',
    data:{
        labels:['Pending','Approved','Cancelled'],
        datasets:[{
            data:[<?=$statusCounts['pending']?>,<?=$statusCounts['approved']?>,<?=$statusCounts['cancelled']?>],
            backgroundColor:['#FFC107','#4CAF50','#F44336'],
            hoverOffset:10
        }]
    },
    options:{
        responsive:true,
        plugins:{
            legend:{position:'bottom'},
            tooltip:{enabled:true, callbacks:{
                label: function(context){
                    return context.label + ': ' + context.raw;
                }
            }}
        }
    }
});

// Student Charts
<?php if($role==='student'): ?>
function generateColors(arr, baseColor){
    return arr.map(val => `rgba(${baseColor},${0.3 + (Math.max(...arr)?0.7*(val/Math.max(...arr)):0)})`);
}

const facultyCtx = document.getElementById('byFacultyChart').getContext('2d');
const facultyData = <?= json_encode(array_values($bookingsPerFaculty)) ?>;
new Chart(facultyCtx,{
    type:'bar',
    data:{
        labels: <?= json_encode(array_keys($bookingsPerFaculty)) ?>,
        datasets:[{
            label:'Bookings',
            data: facultyData,
            backgroundColor: generateColors(facultyData, '25,118,210')
        }]
    },
    options:{
        responsive:true,
        plugins:{
            legend:{display:false},
            tooltip:{enabled:true, callbacks:{
                label: function(context){ return context.label + ': ' + context.raw; }
            }}
        },
        animation:{duration:1000}
    }
});

const dayCtx = document.getElementById('perDayChart').getContext('2d');
const dayData = <?= json_encode(array_values($consultPerDay)) ?>;
new Chart(dayCtx,{
    type:'bar',
    data:{
        labels: <?= json_encode(array_keys($consultPerDay)) ?>,
        datasets:[{
            label:'Bookings',
            data: dayData,
            backgroundColor: generateColors(dayData, '67,160,71')
        }]
    },
    options:{
        responsive:true,
        plugins:{
            legend:{display:false},
            tooltip:{enabled:true, callbacks:{
                label: function(context){ return context.label + ': ' + context.raw; }
            }}
        },
        animation:{duration:1000}
    }
});
<?php else: ?>
// Faculty Charts
function generateColors(arr, baseColor){
    return arr.map(val => `rgba(${baseColor},${0.3 + (Math.max(...arr)?0.7*(val/Math.max(...arr)):0)})`);
}

const studentCtx = document.getElementById('byStudentChart').getContext('2d');
const studentData = <?= json_encode(array_values($bookingsPerStudent)) ?>;
new Chart(studentCtx,{
    type:'bar',
    data:{
        labels: <?= json_encode(array_keys($bookingsPerStudent)) ?>,
        datasets:[{
            label:'Bookings',
            data: studentData,
            backgroundColor: generateColors(studentData, '25,118,210')
        }]
    },
    options:{
        responsive:true,
        plugins:{
            legend:{display:false},
            tooltip:{enabled:true, callbacks:{
                label: function(context){ return context.label + ': ' + context.raw; }
            }}
        },
        animation:{duration:1000}
    }
});

const availCtx = document.getElementById('availabilityChart').getContext('2d');
const availData = <?= json_encode(array_values($availPerDay)) ?>;
new Chart(availCtx,{
    type:'bar',
    data:{
        labels: <?= json_encode(array_keys($availPerDay)) ?>,
        datasets:[{
            label:'Availability Slots',
            data: availData,
            backgroundColor: generateColors(availData, '67,160,71')
        }]
    },
    options:{
        responsive:true,
        plugins:{
            legend:{display:false},
            tooltip:{enabled:true, callbacks:{
                label: function(context){ return context.label + ': ' + context.raw; }
            }}
        },
        animation:{duration:1000}
    }
});
<?php endif; ?>

/* ---------------------- PDF Export Logic ---------------------- */
/* Uses html2canvas + jsPDF (UMD). Exports: header, bookings table, then role-specific charts, footer. */

document.getElementById('downloadPDF').addEventListener('click', async function(){
    const { jsPDF } = window.jspdf;
    const pdf = new jsPDF('p', 'mm', 'a4');
    const marginLeft = 10;
    const pageWidth = 210;
    const usableWidth = pageWidth - marginLeft*2;
    let y = 15;

    // Prepare header info
    const username = <?= json_encode($user['name']) ?>;
    const userrole = <?= json_encode($user['role']) ?>;
    const timestamp = new Date().toLocaleString();

    // Header
    pdf.setFontSize(16);
    pdf.text("CSHub — Consultation Report", marginLeft, y);
    y += 7;
    pdf.setFontSize(11);
    pdf.text(`Name: ${username}`, marginLeft, y);
    y += 6;
    pdf.text(`Role: ${userrole}`, marginLeft, y);
    y += 6;
    pdf.text(`Generated: ${timestamp}`, marginLeft, y);
    y += 8;

    // Table title
    pdf.setFontSize(13);
    pdf.text("Your Bookings", marginLeft, y);
    y += 6;

    // Capture bookings table
    const tableEl = document.getElementById('bookingsTableSection');
    // temporarily increase scale for better resolution
    const tableCanvas = await html2canvas(tableEl, { scale: 2, useCORS: true, logging: false });
    const tableImg = tableCanvas.toDataURL('image/png');

    // compute image height in mm (fit width)
    const imgProps = tableCanvas;
    const imgWidthMM = usableWidth;
    const imgHeightMM = (imgProps.height * imgWidthMM) / imgProps.width;

    // if image overflows page, add pages as needed
    if (y + imgHeightMM > 285) {
        // split into pages: we'll draw the image scaled and add pages if needed
        // simple approach: add image on new page(s)
        pdf.addImage(tableImg, 'PNG', marginLeft, y, imgWidthMM, imgHeightMM);
        y = y + imgHeightMM + 8;
    } else {
        pdf.addImage(tableImg, 'PNG', marginLeft, y, imgWidthMM, imgHeightMM);
        y = y + imgHeightMM + 8;
    }

    // Charts title
    pdf.setFontSize(13);
    pdf.text("Charts", marginLeft, y);
    y += 8;

    // Determine chart IDs based on role
    let chartIds = [];
    if (userrole.toLowerCase() === 'student') {
        chartIds = ['statusChart', 'byFacultyChart', 'perDayChart'];
    } else {
        chartIds = ['statusChart', 'byStudentChart', 'availabilityChart'];
    }

    // For each chart, export image and add to pdf (one below another)
    for (let i = 0; i < chartIds.length; i++) {
        const cid = chartIds[i];
        const chartEl = document.getElementById(cid);
        if (!chartEl) continue;

        // get chart as image (canvas already rendered by Chart.js)
        const chartDataUrl = chartEl.toDataURL('image/png');
        // compute height to keep aspect ratio and fit width a bit smaller
        const chartImgWidth = usableWidth * 0.85; // leave margins
        const chartImgHeight = (chartEl.height * chartImgWidth) / chartEl.width;

        // if not enough space, add new page
        if (y + chartImgHeight > 285) {
            pdf.addPage();
            y = 15;
        }

        // center the chart horizontally
        const xPos = marginLeft + (usableWidth - chartImgWidth) / 2;
        pdf.addImage(chartDataUrl, 'PNG', xPos, y, chartImgWidth, chartImgHeight);
        y += chartImgHeight + 10;
    }

    // Footer branding
    pdf.setFontSize(9);
    pdf.text("Generated by CSHub Consultation System", marginLeft, 295);

    // Save using requested filename
    pdf.save('consultation_report.pdf');
});
</script>

</body>
</html>
