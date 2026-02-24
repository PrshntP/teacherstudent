<?php
$raw_data = file_get_contents('data.json');
$data = json_decode($raw_data, true);

// Get Filter Values from URL - DO NOT set defaults here, keep them empty initially
$selected_class = $_GET['class'] ?? ''; 
$selected_section = $_GET['section'] ?? ''; 
$selected_student_name = $_GET['student'] ?? '';
$time_range = $_GET['range'] ?? '7d';
$view = $_GET['view'] ?? 'activity';

// Find the specific student data ONLY if a student is selected
$student = null;
if (!empty($selected_student_name)) {
    foreach ($data['students'] as $s) {
        if ($s['name'] == $selected_student_name) {
            $student = $s;
            break;
        }
    }
}

// Chart Logic for Percentages
$chart_labels = "[]";
$chart_data = "[]";

if ($student) {
    if ($time_range == '24h') {
        $chart_labels = "['9am', '10am', '11am', '12pm', '1pm', '2pm', '3pm', '4pm']";
        $chart_data = json_encode($student['history_24h'] ?? []);
    } elseif ($time_range == '30d') {
        $chart_labels = json_encode(range(1, 30));
        $chart_data = json_encode($student['history_30d'] ?? []);
    } else {
        $chart_labels = "['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun']";
        $chart_data = json_encode($student['history_7d'] ?? []);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link rel="stylesheet" href="style.css">
    <title>Teacher Panel | EduTrack</title>
</head>
<body class="bg-slate-50 text-slate-900">

    <div class="flex min-h-screen">
        <aside class="w-64 bg-white border-r border-slate-200 p-6 flex flex-col fixed h-full">
            <div class="text-blue-600 font-bold text-2xl mb-10 tracking-tight">Student Report</div>
            
            <nav class="space-y-2 flex-1">
                <a href="?view=activity&student=<?php echo urlencode($selected_student_name); ?>&class=<?php echo $selected_class; ?>&section=<?php echo $selected_section; ?>" 
                   class="block p-3 rounded-xl <?php echo $view == 'activity' ? 'bg-blue-50 text-blue-600 font-semibold' : 'text-slate-400'; ?>">
                   Student Activity
                </a>
                <a href="?view=academics&student=<?php echo urlencode($selected_student_name); ?>&class=<?php echo $selected_class; ?>&section=<?php echo $selected_section; ?>" 
                   class="block p-3 rounded-xl <?php echo $view == 'academics' ? 'bg-blue-50 text-blue-600 font-semibold' : 'text-slate-400'; ?>">
                   Academic Records
                </a>
            </nav>
            
            <a href="index.php" class="text-slate-400 text-sm hover:text-red-500 transition">Sign Out</a>
        </aside>

        <main class="flex-1 ml-64 p-10">
            
            <form method="GET" id="filterForm" class="bg-white p-5 rounded-2xl shadow-sm border border-slate-100 flex items-center gap-6 mb-10">
                <input type="hidden" name="view" value="<?php echo $view; ?>">
                
                <div class="flex flex-col">
                    <span class="text-[10px] uppercase font-bold text-slate-400 ml-1">Grade</span>
                    <div class="flex flex-col">
    <span class="text-[10px] uppercase font-bold text-slate-400 ml-1">Grade</span>
    <select name="class" id="classSelect" onchange="updateStudentDropdown()" class="bg-transparent font-semibold outline-none cursor-pointer">
        <option value="" disabled <?php echo ($selected_class == '') ? 'selected' : ''; ?>>Select Grade</option>
        <?php for($i=5; $i<=10; $i++): ?>
            <option value="<?php echo $i; ?>" <?php echo ($selected_class == $i) ? 'selected' : ''; ?>>
                Class <?php echo $i; ?>
            </option>
        <?php endfor; ?>
    </select>
</div>
                </div>

                <div class="h-8 w-[1px] bg-slate-100"></div>

                <div class="flex flex-col">
                    <span class="text-[10px] uppercase font-bold text-slate-400 ml-1">Section</span>
                    <select name="section" id="sectionSelect" onchange="updateStudentDropdown()" class="bg-transparent font-semibold outline-none cursor-pointer">
                        <option value="" disabled <?php echo ($selected_section == '') ? 'selected' : ''; ?>>Select Section</option>
                        <option value="A" <?php echo ($selected_section == 'A') ? 'selected' : ''; ?>>Section A</option>
                        <option value="B" <?php echo ($selected_section == 'B') ? 'selected' : ''; ?>>Section B</option>
                    </select>
                </div>

                <div class="h-8 w-[1px] bg-slate-100"></div>

                <div class="flex flex-col">
                    <span class="text-[10px] uppercase font-bold text-slate-400 ml-1">Student</span>
                    <select name="student" id="studentSelect" class="bg-transparent font-semibold text-blue-600 outline-none cursor-pointer">
                        <option value="">Select Student</option>
                        <?php foreach($data['students'] as $s): ?>
                            <option 
                                value="<?php echo $s['name']; ?>" 
                                data-grade="<?php echo $s['class']; ?>" 
                                data-section="<?php echo $s['section']; ?>"
                                <?php if($selected_student_name == $s['name']) echo 'selected'; ?>
                            >
                                <?php echo $s['name']; ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <button type="submit" class="ml-auto bg-blue-600 hover:bg-blue-700 text-white px-8 py-2.5 rounded-xl font-medium transition-all shadow-lg shadow-blue-100">
                    Analyze
                </button>
            </form>

            <?php if (empty($selected_student_name) || $student === null): ?>
                <div class="h-[60vh] flex flex-col items-center justify-center text-center">
                    <div class="w-24 h-24 bg-blue-50 rounded-full flex items-center justify-center mb-6 text-blue-400">
                        <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                        </svg>
                    </div>
                    <h2 class="text-2xl font-bold text-slate-800">No Student Selected</h2>
                    <p class="text-slate-400 max-w-sm mx-auto mt-2 text-lg">Use the filters above to pick a class and student, then click <b>Analyze</b>.</p>
                </div>
            <?php else: ?>
                <?php if ($view == 'activity'): ?>
                    <div class="flex justify-between items-end mb-8">
                        <div>
                            <h2 class="text-3xl font-bold text-slate-900 tracking-tight"><?php echo $selected_student_name; ?></h2>
                            <p class="text-slate-500">Activity Report • Percentage-based Analytics</p>
                        </div>
                        <div class="bg-white border border-slate-200 rounded-xl p-1.5 flex gap-1 shadow-sm">
                            <a href="?view=activity&range=24h&student=<?php echo urlencode($selected_student_name); ?>&class=<?php echo $selected_class; ?>&section=<?php echo $selected_section; ?>" class="px-4 py-1.5 text-xs font-semibold rounded-lg transition <?php echo $time_range == '24h' ? 'bg-blue-600 text-white shadow-md' : 'text-slate-500 hover:bg-slate-50'; ?>">24H</a>
                            <a href="?view=activity&range=7d&student=<?php echo urlencode($selected_student_name); ?>&class=<?php echo $selected_class; ?>&section=<?php echo $selected_section; ?>" class="px-4 py-1.5 text-xs font-semibold rounded-lg transition <?php echo $time_range == '7d' ? 'bg-blue-600 text-white shadow-md' : 'text-slate-500 hover:bg-slate-50'; ?>">7D</a>
                            <a href="?view=activity&range=30d&student=<?php echo urlencode($selected_student_name); ?>&class=<?php echo $selected_class; ?>&section=<?php echo $selected_section; ?>" class="px-4 py-1.5 text-xs font-semibold rounded-lg transition <?php echo $time_range == '30d' ? 'bg-blue-600 text-white shadow-md' : 'text-slate-500 hover:bg-slate-50'; ?>">30D</a>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                        <div class="lg:col-span-2 bg-white p-8 rounded-[32px] border border-slate-100 shadow-sm">
                            <h3 class="font-bold text-slate-800 mb-6">Attention Consistency (%)</h3>
                            <canvas id="trendChart" height="140"></canvas>
                        </div>
                        <div class="bg-white p-8 rounded-[32px] border border-slate-100 shadow-sm flex flex-col items-center">
                            <h3 class="font-bold text-slate-800 mb-6 w-full text-center">Current Status Breakdown</h3>
                            <canvas id="activityPie"></canvas>
                        </div>
                    </div>

                <?php else: ?>
                    <div class="mb-8">
                        <h2 class="text-3xl font-bold text-slate-900 tracking-tight"><?php echo $selected_student_name; ?>'s Records</h2>
                        <p class="text-slate-500">Detailed Grade & Attendance History</p>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-10">
                        <div class="bg-white p-6 rounded-3xl border border-slate-100 shadow-sm">
                            <p class="text-xs font-bold text-slate-400 uppercase tracking-widest mb-1">Attendance</p>
                            <h3 class="text-3xl font-bold text-blue-600"><?php echo $student['academics']['attendance']; ?>%</h3>
                        </div>
                        </div>
                    <div class="bg-white p-8 rounded-[32px] border border-slate-100 shadow-sm">
                        <h3 class="font-bold text-slate-800 mb-6 text-lg">Academic Performance Trend (%)</h3>
                        <canvas id="academicChart" height="100"></canvas>
                    </div>
                <?php endif; ?>
            <?php endif; ?>
        </main>
    </div>

    <script>
        function updateStudentDropdown() {
            const selectedGrade = document.getElementById('classSelect').value;
            const selectedSection = document.getElementById('sectionSelect').value;
            const studentSelect = document.getElementById('studentSelect');
            const options = studentSelect.options;

            // Show all if nothing is selected, or filter based on choice
            for (let i = 0; i < options.length; i++) {
                const opt = options[i];
                if (opt.value === "") continue;

                const optGrade = opt.getAttribute('data-grade');
                const optSection = opt.getAttribute('data-section');

                // If both Class and Section are selected, filter strictly
                if (selectedGrade && selectedSection) {
                    if (optGrade === selectedGrade && optSection === selectedSection) {
                        opt.style.display = "block";
                    } else {
                        opt.style.display = "none";
                    }
                } else {
                    // Hide all students until both Class and Section are picked
                    opt.style.display = "none";
                }
            }

            // Reset student selection if hidden
            if (studentSelect.selectedIndex !== -1 && options[studentSelect.selectedIndex].style.display === "none") {
                studentSelect.value = "";
            }
        }

        window.onload = function() {
            updateStudentDropdown();
        };

        // Chart.js Scripts (Existing)
        const blueGradient = '#3b82f6';
        <?php if($student): ?>
        if(document.getElementById('trendChart')) {
            new Chart(document.getElementById('trendChart'), {
                type: 'line',
                data: {
                    labels: <?php echo $chart_labels; ?>,
                    datasets: [{
                        data: <?php echo $chart_data; ?>,
                        borderColor: blueGradient,
                        tension: 0.4,
                        borderWidth: 4,
                        fill: true,
                        backgroundColor: 'rgba(59, 130, 246, 0.05)'
                    }]
                },
                options: {
                    scales: { y: { beginAtZero: true, max: 100, ticks: { callback: v => v + '%' } } }
                }
            });
        }
        
        if(document.getElementById('activityPie')) {
            new Chart(document.getElementById('activityPie'), {
                type: 'doughnut',
                data: {
                    labels: ['Attending', 'Sleeping', 'Mobile', 'Talking'],
                    datasets: [{
                        data: [<?php echo $student['activity']['attending']; ?>, <?php echo $student['activity']['sleeping']; ?>, <?php echo $student['activity']['mobile']; ?>, <?php echo $student['activity']['talking']; ?>],
                        backgroundColor: ['#3b82f6', '#cbd5e1', '#f43f5e', '#fbbf24']
                    }]
                }
            });
        }

        if(document.getElementById('academicChart')) {
            new Chart(document.getElementById('academicChart'), {
                type: 'bar',
                data: {
                    labels: ['Test 1', 'Test 2', 'Final Exam'],
                    datasets: [{
                        label: 'Score %',
                        data: <?php echo json_encode($student['academics']['prev_scores'] ?? []); ?>,
                        backgroundColor: '#3b82f6',
                        borderRadius: 12
                    }]
                },
                options: { scales: { y: { beginAtZero: true, max: 100 } } }
            });
        }
        <?php endif; ?>
    </script>
</body>
</html>