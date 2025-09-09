<?php
include '../../layout/employeeLayout.php';


// Sample data (replace with DB queries)
$totalTasks = 12;
$completedTasks = 7;
$pendingTasks = 5;

$myTasks = [
    ['name' => 'Training 1', 'progress' => 80],
    ['name' => 'Training 2', 'progress' => 50],
    ['name' => 'Training 3', 'progress' => 20],
    ['name' => 'Training 4', 'progress' => 100],
];

// Prepare chart data
$taskNames = json_encode(array_column($myTasks, 'name'));
$taskProgress = json_encode(array_column($myTasks, 'progress'));

$children = '
<div class="p-4 mt-14 space-y-10">

    <!-- Breadcrumb -->
    <div class="flex mb-5" aria-label="Breadcrumb">
        <ol class="inline-flex items-center space-x-1 md:space-x-3">
            <li class="inline-flex items-center">
                <a href="employee_dashboard.php" class="inline-flex items-center text-sm font-medium text-gray-800 hover:text-[#4B7794]">
                    <i class="bx bx-home-alt mr-2 text-lg"></i>
                    Dashboard
                </a>
            </li>
        </ol>
    </div>

    <!-- Summary Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-6">
        <div class="bg-gradient-to-r from-blue-500 to-blue-700 text-white rounded-xl shadow-lg p-6 flex flex-col justify-between hover:scale-105 transition transform duration-300">
            <div class="flex items-center gap-4">
                <i class="bx bx-task text-4xl"></i>
                <div>
                    <p class="text-lg font-semibold">Total Tasks</p>
                    <p class="text-4xl font-bold">'.$totalTasks.'</p>
                </div>
            </div>
        </div>

        <div class="bg-gradient-to-r from-green-400 to-green-600 text-white rounded-xl shadow-lg p-6 flex flex-col justify-between hover:scale-105 transition transform duration-300">
            <div class="flex items-center gap-4">
                <i class="bx bx-check-circle text-4xl"></i>
                <div>
                    <p class="text-lg font-semibold">Completed Tasks</p>
                    <p class="text-4xl font-bold">'.$completedTasks.'</p>
                </div>
            </div>
        </div>

       <div class="bg-gradient-to-r from-purple-500 to-purple-700 text-white rounded-xl shadow-lg p-6 flex flex-col justify-between hover:scale-105 transition transform duration-300">
    <div class="flex items-center gap-4">
        <i class="bx bx-time text-4xl"></i>
        <div>
            <p class="text-lg font-semibold">Pending Tasks</p>
            <p class="text-4xl font-bold">'.$pendingTasks.'</p>
        </div>
    </div>
</div>

    </div>

    <!-- Tasks Progress Chart -->
    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg p-6 mt-6">
        <h2 class="text-xl font-semibold text-gray-800 dark:text-white mb-4">Task Completion Analytics</h2>
        <div class="relative w-full h-80"> <!-- fixed height container -->
            <canvas id="taskProgressChart" class="w-full h-full"></canvas>
        </div>
    </div>

    <!-- Individual Tasks Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-6 mt-6">
';



$children .= '
    </div>
</div>

<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
const ctx = document.getElementById("taskProgressChart").getContext("2d");
new Chart(ctx, {
    type: "bar",
    data: {
        labels: '.$taskNames.',
        datasets: [{
            label: "Completion (%)",
            data: '.$taskProgress.',
            backgroundColor: [
                "rgba(75, 119, 148, 0.8)",
                "rgba(75, 192, 192, 0.8)",
                "rgba(153, 102, 255, 0.8)",
                "rgba(255, 206, 86, 0.8)"
            ],
            borderColor: [
                "rgba(75, 119, 148, 1)",
                "rgba(75, 192, 192, 1)",
                "rgba(153, 102, 255, 1)",
                "rgba(255, 206, 86, 1)"
            ],
            borderWidth: 1
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false, // fits container height
        scales: {
            y: { beginAtZero: true, max: 100, ticks: { stepSize: 10 } }
        },
        plugins: {
            legend: { display: false }
        }
    }
});
</script>
';

employeeLayout($children);
?>
