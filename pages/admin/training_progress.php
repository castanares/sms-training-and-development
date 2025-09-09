<?php
include '../../layout/adminLayout.php';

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
                    <span class="ml-1 text-sm font-medium text-gray-800 md:ml-2">Training Progress</span>
                </div>
            </li>
        </ol>
    </div>

    <h2 class="text-xl font-semibold text-gray-800 dark:text-white mb-4">Training Progress</h2>

    <div id="progressList" class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6"></div>
</div>

<script>
const apiProgress = "http://localhost/sms-training-and-development/api/training_progress.php";
const progressList = document.getElementById("progressList");

async function loadProgress() {
    try {
        const res = await fetch(apiProgress);
        const data = await res.json();
        const progresses = Array.isArray(data) ? data : [];

        progressList.innerHTML = "";
        if (!progresses.length) {
            progressList.innerHTML = `<p class="text-gray-600">No training progress found.</p>`;
            return;
        }

        progresses.forEach(tp => {
            const progressColor = tp.progress >= 100 ? "bg-green-500" : "bg-blue-500";
            progressList.innerHTML += `
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg p-6 flex flex-col justify-between hover:scale-105 transition transform duration-300">
                <h3 class="text-lg font-semibold text-gray-800 dark:text-white mb-2">${tp.employee_name}</h3>
                <p class="text-sm text-gray-600 dark:text-gray-300 mb-2">Program: ${tp.program}</p>
                <div class="w-full bg-gray-200 dark:bg-gray-700 rounded-full h-4 mb-2">
                    <div class="${progressColor} h-4 rounded-full" style="width: ${tp.progress}%;"></div>
                </div>
                <p class="text-sm text-gray-700 dark:text-gray-200 font-medium mb-3">${tp.progress}% Completed</p>
                <div class="mt-auto flex justify-end">
                    <a href="view_progress.php?id=${tp.id}" class="text-blue-600 hover:text-blue-800 flex items-center gap-1">
                        <i class="bx bx-show"></i> View
                    </a>
                </div>
            </div>`;
        });

    } catch(err) {
        progressList.innerHTML = `<p class="text-red-600">Error loading progress: ${err}</p>`;
    }
}

loadProgress();
</script>
';

adminLayout($children);
?>
