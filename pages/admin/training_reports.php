<?php
include '../../layout/adminLayout.php';

// Sample training report data (replace with DB queries)
$trainingReports = [
    ['id' => 1, 'name' => 'Leadership', 'participants' => 30, 'completed' => 25, 'upcoming' => 5],
    ['id' => 2, 'name' => 'Communication', 'participants' => 25, 'completed' => 20, 'upcoming' => 5],
    ['id' => 3, 'name' => 'Technical Skills', 'participants' => 40, 'completed' => 35, 'upcoming' => 5],
];

$children = '
<div class="p-4 mt-14 space-y-6">
    <!-- Breadcrumb -->
    <div class="flex mb-5" aria-label="Breadcrumb">
        <ol class="inline-flex items-center space-x-1 md:space-x-3">
            <li class="inline-flex items-center">
                <a href="training_dashboard.php" class="inline-flex items-center text-sm font-medium text-gray-800 hover:text-[#4B7794]">
                    <i class="bx bx-book mr-2 text-lg"></i>
                    Training Dashboard
                </a>
            </li>
            <li>
                <div class="flex items-center">
                    <i class="bx bx-chevron-right text-gray-500 mx-1"></i>
                    <span class="ml-1 text-sm font-medium text-gray-800 md:ml-2">Training Reports</span>
                </div>
            </li>
        </ol>
    </div>

    <!-- Page Header -->
    <div class="flex justify-between items-center mb-4">
        <h2 class="text-xl font-semibold text-gray-800 dark:text-white">Training Reports</h2>
    </div>

    <!-- Report Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
';

foreach ($trainingReports as $report) {
    $children .= '
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg p-6 hover:scale-105 transition transform duration-300 flex flex-col justify-between">
            <h3 class="text-lg font-semibold text-gray-800 dark:text-white mb-3">'.$report['name'].'</h3>
            <p class="text-sm text-gray-600 dark:text-gray-300 mb-1">Total Participants: '.$report['participants'].'</p>
            <p class="text-sm text-gray-600 dark:text-gray-300 mb-1">Completed: '.$report['completed'].'</p>
            <p class="text-sm text-gray-600 dark:text-gray-300 mb-3">Upcoming: '.$report['upcoming'].'</p>
            <div class="mt-auto flex justify-end">
                <a href="view_report.php?id='.$report['id'].'" class="px-3 py-1 bg-blue-600 hover:bg-blue-700 text-white rounded-lg text-sm">
                    <i class="bx bx-show mr-1"></i> View Report
                </a>
            </div>
        </div>
    ';
}

$children .= '
    </div>
</div>
';

adminLayout($children);
?>
