<?php
include '../../layout/employeeLayout.php';

$userId = $_SESSION["user_id"] ?? 0;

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
                    <span class="ml-1 text-sm font-medium text-gray-800 md:ml-2">Available Trainings</span>
                </div>
            </li>
        </ol>
    </div>

    <h2 class="text-xl font-semibold text-gray-800 dark:text-white mb-4">Available Trainings</h2>

    <div id="trainingList" class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-6"></div>
</div>

<script>
const apiTrainings = "http://localhost/sms-training-and-development/api/create_training.php";
const apiEnrollments = "http://localhost/sms-training-and-development/api/my_enrollments.php";
const trainingList = document.getElementById("trainingList");

async function loadTrainings() {
    try {
        // 1. Fetch all trainings
        const resTrainings = await fetch(apiTrainings);
        const trainings = await resTrainings.json();

        // 2. Fetch current user enrollments
        const resEnroll = await fetch(apiEnrollments);
        let enrollments = await resEnroll.json();

        // Make sure enrollments is always an array
        enrollments = Array.isArray(enrollments) ? enrollments : [];
        const enrolledIds = enrollments.map(e => parseInt(e.training_id));

        // 3. Render trainings
        trainingList.innerHTML = "";
        if (!trainings.length) {
            trainingList.innerHTML = `<p class="text-gray-600">No trainings available at the moment.</p>`;
            return;
        }

        trainings.forEach(t => {
            const isEnrolled = enrolledIds.includes(parseInt(t.id));
            const btnText = isEnrolled ? "Enrolled" : "Enroll";
            const btnClass = isEnrolled ? "bg-green-600 hover:bg-green-700" : "bg-blue-600 hover:bg-blue-700";
            const disabledAttr = isEnrolled ? "disabled" : "";

            trainingList.innerHTML += `
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg p-6 hover:scale-105 transition transform duration-300 flex flex-col justify-between">
                <h3 class="text-lg font-semibold text-gray-800 dark:text-white mb-2">${t.name}</h3>
                <p class="text-sm text-gray-600 dark:text-gray-300 mb-1">Start: ${t.start_date}</p>
                <p class="text-sm text-gray-600 dark:text-gray-300 mb-1">End: ${t.end_date}</p>
                <p class="text-sm text-gray-600 dark:text-gray-300 mb-3">Capacity: ${t.capacity}</p>
                <div class="mt-auto">
                    <button class="w-full text-white px-4 py-2 rounded-lg shadow transition enrollBtn ${btnClass}" data-id="${t.id}" ${disabledAttr}>${btnText}</button>
                </div>
            </div>`;
        });

        // 4. Handle enroll button clicks
        document.querySelectorAll(".enrollBtn:not([disabled])").forEach(btn => {
            btn.addEventListener("click", async (e) => {
                const trainingId = parseInt(e.target.dataset.id);
                const button = e.target;

                try {
                    const res = await fetch(apiEnrollments, {
                        method: "POST",
                        headers: {"Content-Type": "application/json"},
                        body: JSON.stringify({training_id: trainingId}) // user_id handled by session
                    });
                    const result = await res.json();

                    if (result.success) {
                        button.textContent = "Enrolled";
                        button.classList.remove("bg-blue-600","hover:bg-blue-700");
                        button.classList.add("bg-green-600","hover:bg-green-700");
                        button.disabled = true;
                    } else {
                        alert("Error: " + (result.error ?? "Unknown error"));
                    }
                } catch(err) {
                    alert("Error enrolling: " + err);
                }
            });
        });

    } catch(err) {
        trainingList.innerHTML = `<p class="text-red-600">Error loading trainings: ${err}</p>`;
    }
}

// Load trainings on page load
loadTrainings();
</script>
';

employeeLayout($children);
?>
