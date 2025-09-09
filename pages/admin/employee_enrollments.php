<?php
include '../../layout/adminLayout.php';

$children = '
<div class="p-4 mt-14 space-y-6">

    <!-- Breadcrumb -->
    <div class="flex mb-5" aria-label="Breadcrumb">
        <ol class="inline-flex items-center space-x-1 md:space-x-3">
            <li class="inline-flex items-center">
                <a href="training_dashboard.php" class="inline-flex items-center text-sm font-medium text-gray-800 hover:text-[#4B7794]">
                    <i class="bx bx-book mr-2 text-lg"></i> Training Dashboard
                </a>
            </li>
            <li>
                <div class="flex items-center">
                    <i class="bx bx-chevron-right text-gray-500 mx-1"></i>
                    <span class="ml-1 text-sm font-medium text-gray-800 md:ml-2">Employee Enrollments</span>
                </div>
            </li>
        </ol>
    </div>

    <h2 class="text-xl font-semibold text-gray-800 dark:text-white mb-4">Employee Enrollments</h2>

    <div id="enrollmentList" class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6"></div>
</div>

<script>
const apiEnrollments = "http://localhost/sms-training-and-development/api/employee_enrollments.php";
const enrollmentList = document.getElementById("enrollmentList");

// Load enrollments
async function loadEnrollments() {
    try {
        const res = await fetch(apiEnrollments);
        const data = await res.json(); // read body only once
        const enrollments = Array.isArray(data) ? data : [];

        enrollmentList.innerHTML = "";
        if (!enrollments.length) {
            enrollmentList.innerHTML = `<p class="text-gray-600">No enrollments yet.</p>`;
            return;
        }

        enrollments.forEach(e => {
            const progress = e.progress ?? 0;
            const colorClass = progress >= 80 ? "bg-blue-600" :
                               progress >= 50 ? "bg-green-500" : "bg-yellow-500";
            const statusColor = e.status === "Completed" ? "bg-green-500" : "bg-yellow-500";

            enrollmentList.innerHTML += `
            <div id="enrollment-${e.id}" class="bg-white dark:bg-gray-800 rounded-xl shadow-lg p-6 flex flex-col justify-between hover:scale-105 transition transform duration-300">
                <h3 class="text-lg font-semibold text-gray-800 dark:text-white mb-2">${e.employee_name}</h3>
                <p class="text-sm text-gray-600 dark:text-gray-300 mb-1">Program: ${e.program}</p>
                
                <div class="w-full bg-gray-200 dark:bg-gray-700 rounded-full h-3 mb-2 mt-2">
                    <div class="${colorClass} h-3 rounded-full" style="width: ${progress}%"></div>
                </div>
                <p class="text-sm text-gray-700 dark:text-gray-200">${progress}% completed</p>

                <span class="inline-block text-xs font-medium text-white px-2 py-1 rounded ${statusColor} mb-3">${e.status}</span>

                <div class="mt-auto flex justify-end gap-2">
                    <a href="view_enrollment.php?id=${e.id}" class="text-blue-600 hover:text-blue-800 flex items-center gap-1">
                        <i class="bx bx-show"></i> View
                    </a>
                    <button onclick="deleteEnrollment(${e.id})" class="text-red-600 hover:text-red-800 flex items-center gap-1">
                        <i class="bx bx-trash"></i> Remove
                    </button>
                </div>
            </div>`;
        });

    } catch(err) {
        enrollmentList.innerHTML = `<p class="text-red-600">Error loading enrollments: ${err}</p>`;
    }
}


// Delete enrollment
async function deleteEnrollment(id) {
    if (!confirm("Are you sure you want to delete this enrollment?")) return;

    try {
        const res = await fetch(apiEnrollments, {
            method: "DELETE",
            headers: { "Content-Type": "application/x-www-form-urlencoded" },
            body: `id=${id}`
        });
        const data = await res.json();

        if (data.success) {
            document.getElementById(`enrollment-${id}`).remove();
            alert("Enrollment deleted successfully.");
        } else {
            alert("Error: " + (data.error || "Could not delete enrollment."));
        }
    } catch(err) {
        alert("Error: " + err);
    }
}

// Initial load
loadEnrollments();
</script>
';

adminLayout($children);
?>
