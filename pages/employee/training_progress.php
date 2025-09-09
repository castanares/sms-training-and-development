<?php
include '../../layout/employeeLayout.php';

$children = '
<div class="p-4 mt-14 space-y-6">

    <!-- Breadcrumb -->
    <div class="flex mb-5" aria-label="Breadcrumb">
        <ol class="inline-flex items-center space-x-1 md:space-x-3">
            <li class="inline-flex items-center">
                <a href="employee_dashboard.php" class="inline-flex items-center text-sm font-medium text-gray-800 hover:text-[#4B7794]">
                    <i class="bx bx-home-alt mr-2 text-lg"></i>
                    Dashboard
                </a>
            </li>
            <li>
                <div class="flex items-center">
                    <i class="bx bx-chevron-right text-gray-500 mx-1"></i>
                    <span class="ml-1 text-sm font-medium text-gray-800 md:ml-2">My Training Progress</span>
                </div>
            </li>
        </ol>
    </div>

    <!-- Training Progress Cards -->
    <div id="progressList" class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6"></div>
</div>

<script>
const apiEnrollments = "http://localhost/sms-training-and-development/api/enrolled.php";
const progressList = document.getElementById("progressList");

async function loadProgress() {
    try {
        const res = await fetch(apiEnrollments);
        let trainings = await res.json();
        trainings = Array.isArray(trainings) ? trainings : [];

        progressList.innerHTML = "";
        if (!trainings.length) {
            progressList.innerHTML = `<p class="text-gray-600">No trainings enrolled yet.</p>`;
            return;
        }

        trainings.forEach(t => {
            const progress = t.progress ?? 0;
            let colorClass = "bg-yellow-500";
            if (progress >= 80) colorClass = "bg-blue-600";
            else if (progress >= 50) colorClass = "bg-green-500";

            progressList.innerHTML += `
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-md p-5 hover:scale-105 transition transform duration-300">
                <h3 class="text-lg font-semibold text-gray-800 dark:text-white mb-2">${t.name}</h3>
                <p class="text-sm text-gray-500 dark:text-gray-300 mb-1">Start: ${t.start_date}</p>
                <p class="text-sm text-gray-500 dark:text-gray-300 mb-3">End: ${t.end_date}</p>

                <div class="w-full bg-gray-200 dark:bg-gray-700 rounded-full h-4 mb-2">
                    <div class="${colorClass} h-4 rounded-full" style="width: ${progress}%"></div>
                </div>
                <p class="text-sm text-gray-700 dark:text-gray-200">${progress}% Completed</p>
            </div>`;
        });

    } catch(err) {
        progressList.innerHTML = `<p class="text-red-600">Error loading training progress: ${err}</p>`;
    }
}

loadProgress();
</script>
';

employeeLayout($children);
?>
