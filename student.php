<?php
$data = json_decode(file_get_contents('data.json'), true);

// Get filter values from the URL
$selected_class = $_GET['class'] ?? '';
$selected_section = $_GET['section'] ?? '';

$filtered_students = [];

if ($selected_class && $selected_section) {
    // 1. Filter students by Class and Section
    foreach ($data['students'] as $s) {
        if ($s['class'] === $selected_class && $s['section'] === $selected_section) {
            // 2. Calculate Combined Overall Score (weighted average or simple sum)
            $s['overall_score'] = ($s['activity']['attending'] + $s['academics']['score']) / 2;
            $filtered_students[] = $s;
        }
    }

    // 3. Sort by Overall Score descending
    usort($filtered_students, function($a, $b) {
        return $b['overall_score'] <=> $a['overall_score'];
    });
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <title>Filtered Leaderboard</title>
</head>
<body class="bg-slate-50 p-6 md:p-10 font-['Inter']">
    <div class="max-w-5xl mx-auto">
        
        <div class="mb-10 text-center">
            <h1 class="text-4xl font-bold text-slate-800 mb-4">Class Leaderboard</h1>
            <p class="text-slate-500">Select class and section to view performance rankings.</p>
        </div>

        <form method="GET" class="bg-white p-6 rounded-2xl shadow-sm border border-slate-200 flex flex-wrap gap-6 items-end justify-center mb-8">
            <div class="flex flex-col">
                <label class="text-xs font-bold text-slate-400 uppercase mb-2 ml-1">Grade</label>
                <select name="class" required class="bg-slate-50 border border-slate-200 rounded-xl px-4 py-3 outline-none focus:ring-2 focus:ring-blue-500 transition">
                    <option value="">Select Grade</option>
                    <?php for($i=5; $i<=10; $i++) echo "<option value='$i' ".($selected_class == $i ? 'selected' : '').">Class $i</option>"; ?>
                </select>
            </div>

            <div class="flex flex-col">
                <label class="text-xs font-bold text-slate-400 uppercase mb-2 ml-1">Section</label>
                <select name="section" required class="bg-slate-50 border border-slate-200 rounded-xl px-4 py-3 outline-none focus:ring-2 focus:ring-blue-500 transition">
                    <option value="">Select Section</option>
                    <option value="A" <?php echo $selected_section == 'A' ? 'selected' : ''; ?>>Section A</option>
                    <option value="B" <?php echo $selected_section == 'B' ? 'selected' : ''; ?>>Section B</option>
                </select>
            </div>

            <button type="submit" class="bg-blue-600 text-white px-8 py-3 rounded-xl font-bold hover:bg-blue-700 hover:shadow-lg hover:shadow-blue-200 transition-all">
                Generate Rank
            </button>
        </form>

        <?php if ($selected_class && $selected_section): ?>
            <?php if (count($filtered_students) > 0): ?>
                <div class="bg-white rounded-3xl shadow-sm overflow-hidden border border-slate-100">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-slate-50/50 border-b border-slate-100">
                                <th class="p-5 text-xs font-bold text-slate-400 uppercase">Rank</th>
                                <th class="p-5 text-xs font-bold text-slate-400 uppercase">Student Name</th>
                                <th class="p-5 text-xs font-bold text-slate-400 uppercase text-center">Attentiveness</th>
                                <th class="p-5 text-xs font-bold text-slate-400 uppercase text-center">Academics</th>
                                <th class="p-5 text-xs font-bold text-slate-400 uppercase text-right">Overall Score</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($filtered_students as $index => $s): ?>
                            <tr class="border-b border-slate-50 hover:bg-blue-50/30 transition-colors group">
                                <td class="p-5">
                                    <?php 
                                        $rank = $index + 1;
                                        $color = $rank == 1 ? 'bg-amber-100 text-amber-700' : ($rank == 2 ? 'bg-slate-200 text-slate-700' : ($rank == 3 ? 'bg-orange-100 text-orange-700' : 'text-blue-600'));
                                    ?>
                                    <span class="font-bold px-3 py-1 rounded-lg <?php echo $color; ?>">
                                        #<?php echo $rank; ?>
                                    </span>
                                </td>
                                <td class="p-5 font-semibold text-slate-700"><?php echo $s['name']; ?></td>
                                <td class="p-5 text-center text-slate-600"><?php echo $s['activity']['attending']; ?>%</td>
                                <td class="p-5 text-center text-slate-600"><?php echo $s['academics']['score']; ?>%</td>
                                <td class="p-5 text-right font-bold text-blue-600 text-lg">
                                    <?php echo number_format($s['overall_score'], 1); ?>%
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

                <div class="mt-8 p-6 bg-amber-50 border border-amber-100 rounded-2xl flex items-center gap-4">
                    <div class="bg-amber-400 p-2 rounded-lg text-white">🏆</div>
                    <p class="text-amber-900 text-sm">
                        <strong>Insight:</strong> In Class <?php echo $selected_class . $selected_section; ?>, the top student has an attentiveness score of 
                        <strong><?php echo $filtered_students[0]['activity']['attending']; ?>%</strong>.
                    </p>
                </div>
            <?php else: ?>
                <div class="text-center py-20 bg-white rounded-3xl border border-dashed border-slate-300">
                    <p class="text-slate-400 italic">No students found for the selected Class and Section.</p>
                </div>
            <?php endif; ?>
        <?php else: ?>
            <div class="text-center py-20 bg-white rounded-3xl border border-dashed border-slate-300">
                <p class="text-slate-400">Please select a class and section to view the leaderboard.</p>
            </div>
        <?php endif; ?>

    </div>
</body>
</html>