<?php
include '../../layout/adminLayout.php';


// Sample data (replace with DB queries)
$totalPrograms = 12;
$activeEnrollments = 34;
$completedTrainings = 8;
$upcomingTrainings = 5;

// Sample chart data
$programNames = json_encode(['Leadership', 'Communication', 'Technical Skills', 'Safety']);
$completionRates = json_encode([75, 50, 90, 60]); // in %
$completionDistribution = json_encode([12, 34, 8, 5]); // for pie chart

$children = '
<div class="p-4 mt-14 space-y-10">
    <!-- Breadcrumb -->
    <div class="flex mb-5" aria-label="Breadcrumb">
        <ol class="inline-flex items-center space-x-1 md:space-x-3">
            <li class="inline-flex items-center">
                <a href="admin_dashboard.php" class="inline-flex items-center text-sm font-medium text-gray-800 hover:text-[#4B7794]">
                    <i class="bx bx-home-alt mr-2 text-lg"></i>
                    Home
                </a>
            </li>
            <li>
                <div class="flex items-center">
                    <i class="bx bx-chevron-right text-gray-500 mx-1"></i>
                    <span class="ml-1 text-sm font-medium text-gray-800 md:ml-2">Dashboard</span>
                </div>
            </li>
        </ol>
    </div>

    <!-- Dashboard Cards (4-column grid) -->
    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-6">
        <div class="bg-gradient-to-r from-blue-500 to-blue-700 text-white rounded-xl shadow-lg p-6 flex flex-col justify-between hover:scale-105 transition transform duration-300">
            <div class="flex items-center gap-4">
                <i class="bx bx-book text-4xl"></i>
                <div>
                    <p class="text-lg font-semibold">Total Programs</p>
                    <p class="text-4xl font-bold">'.$totalPrograms.'</p>
                </div>
            </div>
        </div>

        <div class="bg-gradient-to-r from-green-400 to-green-600 text-white rounded-xl shadow-lg p-6 flex flex-col justify-between hover:scale-105 transition transform duration-300">
            <div class="flex items-center gap-4">
                <i class="bx bx-user-check text-4xl"></i>
                <div>
                    <p class="text-lg font-semibold">Active Enrollments</p>
                    <p class="text-4xl font-bold">'.$activeEnrollments.'</p>
                </div>
            </div>
        </div>

        <div class="bg-gradient-to-r from-purple-500 to-purple-700 text-white rounded-xl shadow-lg p-6 flex flex-col justify-between hover:scale-105 transition transform duration-300">
            <div class="flex items-center gap-4">
                <i class="bx bx-check-circle text-4xl"></i>
                <div>
                    <p class="text-lg font-semibold">Completed Trainings</p>
                    <p class="text-4xl font-bold">'.$completedTrainings.'</p>
                </div>
            </div>
        </div>

        <div class="text-white rounded-xl shadow-lg p-6 flex flex-col justify-between hover:scale-105 transition transform duration-300"
             style="background: linear-gradient(to right, #facc15, #f59e0b);">
            <div class="flex items-center gap-4">
                <i class="bx bx-calendar text-4xl"></i>
                <div>
                    <p class="text-lg font-semibold">Upcoming Trainings</p>
                    <p class="text-4xl font-bold">'.$upcomingTrainings.'</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Charts Section (smaller, 2-column grid) -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <!-- Bar Chart -->
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg p-4 h-64 flex flex-col">
            <h2 class="text-lg font-semibold text-gray-800 dark:text-white mb-3">Training Program Completion Rates</h2>
            <canvas id="barChart" class="flex-1"></canvas>
        </div>

        <!-- Pie Chart -->
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg p-4 h-64 flex flex-col">
            <h2 class="text-lg font-semibold text-gray-800 dark:text-white mb-3">Enrollments Distribution</h2>
            <canvas id="pieChart" class="flex-1"></canvas>
        </div>
    </div>
</div>

<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
const barCtx = document.getElementById("barChart").getContext("2d");
new Chart(barCtx, {
    type: "bar",
    data: {
        labels: '.$programNames.',
        datasets: [{
            label: "Completion Rate (%)",
            data: '.$completionRates.',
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
        maintainAspectRatio: false,
        plugins: { legend: { display: false } },
        scales: {
            y: { beginAtZero: true, max: 100, ticks: { stepSize: 10 } }
        }
    }
});

const pieCtx = document.getElementById("pieChart").getContext("2d");
new Chart(pieCtx, {
    type: "pie",
    data: {
        labels: '.$programNames.',
        datasets: [{
            data: '.$completionDistribution.',
            backgroundColor: [
                "rgba(75, 119, 148, 0.8)",
                "rgba(75, 192, 192, 0.8)",
                "rgba(153, 102, 255, 0.8)",
                "rgba(255, 206, 86, 0.8)"
            ],
            borderColor: "rgba(255,255,255,1)",
            borderWidth: 2
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: { position: "bottom" }
        }
    }
});
</script>
';

adminLayout($children);
?>
