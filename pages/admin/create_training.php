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
                    <span class="ml-1 text-sm font-medium text-gray-800 md:ml-2">Manage Training Programs</span>
                </div>
            </li>
        </ol>
    </div>

    <!-- Header + Create Button -->
    <div class="flex justify-between items-center mb-4">
        <h2 class="text-xl font-semibold text-gray-800 dark:text-white">Training Programs</h2>
        <button onclick="openModal()" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg shadow transition">
            <i class="bx bx-plus mr-1"></i> Create Training
        </button>
    </div>

    <!-- Training Cards -->
    <div id="trainingGrid" class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6"></div>
</div>

<!-- Modal -->
<div id="trainingModal" class="fixed inset-0 bg-black/30 backdrop-blur-sm flex items-center justify-center hidden z-50">
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow-xl p-6 w-full max-w-md relative">
        <h2 id="modalTitle" class="text-xl font-semibold text-gray-800 dark:text-white mb-4">Create New Training</h2>
        <form id="trainingForm">
            <input type="hidden" name="id">
            <div class="mb-3">
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-200 mb-1">Program Name</label>
                <input type="text" name="name" class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring focus:ring-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white" required>
            </div>
            <div class="mb-3">
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-200 mb-1">Start Date</label>
                <input type="date" name="start_date" class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring focus:ring-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white" required>
            </div>
            <div class="mb-3">
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-200 mb-1">End Date</label>
                <input type="date" name="end_date" class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring focus:ring-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white" required>
            </div>
            <div class="mb-3">
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-200 mb-1">Capacity</label>
                <input type="number" name="capacity" class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring focus:ring-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white" required>
            </div>
            <div class="flex justify-end gap-2 mt-4">
                <button type="button" onclick="closeModal()" class="px-4 py-2 bg-gray-300 hover:bg-gray-400 rounded-lg">Cancel</button>
                <button type="submit" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg">Save</button>
            </div>
        </form>
        <button onclick="closeModal()" class="absolute top-3 right-3 text-gray-500 hover:text-gray-700 dark:hover:text-gray-300 text-lg">&times;</button>
    </div>
</div>

<script>
const apiUrl = "http://localhost/sms-training-and-development/api/create_training.php";
const grid = document.getElementById("trainingGrid");

// Open Modal
function openModal(data=null) {
    document.getElementById("trainingModal").classList.remove("hidden");
    const form = document.getElementById("trainingForm");
    form.reset();

    if(data) {
        form.id.value = data.id;
        form.name.value = data.name;
        form.start_date.value = data.start_date;
        form.end_date.value = data.end_date;
        form.capacity.value = data.capacity;
        document.getElementById("modalTitle").textContent = "Edit Training";
    } else {
        form.id.value = "";
        document.getElementById("modalTitle").textContent = "Create Training";
    }
}

function closeModal() {
    document.getElementById("trainingModal").classList.add("hidden");
}

// Load all trainings
async function loadTrainings() {
    const res = await fetch(apiUrl);
    const data = await res.json();
    grid.innerHTML = "";
    data.forEach(d => {
        grid.innerHTML += `
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg p-6 hover:scale-105 transition transform duration-300 flex flex-col justify-between">
            <h3 class="text-lg font-semibold text-gray-800 dark:text-white mb-2">${d.name}</h3>
            <p class="text-sm text-gray-600 dark:text-gray-300 mb-1">Start: ${d.start_date}</p>
            <p class="text-sm text-gray-600 dark:text-gray-300 mb-1">End: ${d.end_date}</p>
            <p class="text-sm text-gray-600 dark:text-gray-300 mb-3">Capacity: ${d.capacity}</p>
            <div class="mt-auto flex justify-end gap-2">
                <button onclick="editTraining(${d.id})" class="text-blue-600 hover:text-blue-800"><i class="bx bx-edit-alt"></i> Edit</button>
                <button onclick="deleteTraining(${d.id})" class="text-red-600 hover:text-red-800"><i class="bx bx-trash"></i> Delete</button>
            </div>
        </div>`;
    });
}

// Edit
async function editTraining(id) {
    try {
        const res = await fetch(`${apiUrl}?id=${id}`);
        const data = await res.json();
        openModal(data);
    } catch (err) {
        alert("Error fetching training: " + err);
    }
}

// Submit form (Create or Update)
document.getElementById("trainingForm").addEventListener("submit", async e => {
    e.preventDefault();
    const formData = new FormData(e.target);

    const res = await fetch(apiUrl, { 
        method: "POST", 
        body: formData 
    });
    const r = await res.json();
    alert(r.success || r.error);
    if(r.success){ closeModal(); loadTrainings(); }
});

// Delete
async function deleteTraining(id) {
    if(confirm("Delete this training?")) {
        const res = await fetch(apiUrl, { 
            method: "DELETE", 
            headers: {"Content-Type": "application/x-www-form-urlencoded"}, 
            body: "id="+id 
        });
        const r = await res.json();
        alert(r.success || r.error);
        loadTrainings();
    }
}

// Initial load
loadTrainings();
</script>
';

adminLayout($children);
?>
