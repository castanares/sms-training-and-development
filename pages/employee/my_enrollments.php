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
                    <span class="ml-1 text-sm font-medium text-gray-800 md:ml-2">My Enrollments</span>
                </div>
            </li>
        </ol>
    </div>

    <h2 class="text-xl font-semibold text-gray-800 dark:text-white mb-4">My Enrollments</h2>

    <!-- Enrolled Trainings -->
    <div id="enrollmentList" class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-6"></div>
</div>

<script>
const apiEnrollments = "http://localhost/sms-training-and-development/api/enrolled.php";
const enrollmentList = document.getElementById("enrollmentList");

async function loadEnrollments() {
    try {
        const res = await fetch(apiEnrollments);
        let enrollments = await res.json();
        enrollments = Array.isArray(enrollments) ? enrollments : [];

        enrollmentList.innerHTML = "";
        if (!enrollments.length) {
            enrollmentList.innerHTML = `<p class="text-gray-600">No enrollments yet.</p>`;
            return;
        }

        enrollments.forEach(e => {
            const progress = e.progress ?? 0;
            let colorClass = "bg-yellow-500";
            if (progress >= 80) colorClass = "bg-blue-600";
            else if (progress >= 50) colorClass = "bg-green-500";

            enrollmentList.innerHTML += `
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg p-6 flex flex-col justify-between hover:scale-105 transition transform duration-300">
                <h3 class="text-lg font-semibold text-gray-800 dark:text-white mb-2">${e.name}</h3>
                <p class="text-sm text-gray-600 dark:text-gray-300 mb-1">Start: ${e.start_date}</p>
                <p class="text-sm text-gray-600 dark:text-gray-300 mb-1">End: ${e.end_date}</p>
                <div class="w-full bg-gray-200 dark:bg-gray-700 rounded-full h-3 mb-2 mt-2">
                    <div class="${colorClass} h-3 rounded-full" style="width: ${progress}%"></div>
                </div>
                <p class="text-sm text-gray-700 dark:text-gray-200 mb-3">${progress}% completed</p>
                <a href="lesson.php?training_id=${e.id}" class="inline-block text-center w-full bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg shadow transition">
                    Continue
                </a>
            </div>`;
        });

    } catch(err) {
        enrollmentList.innerHTML = `<p class="text-red-600">Error loading enrollments: ${err}</p>`;
    }
}

loadEnrollments();
</script>
';

employeeLayout($children);
?>
