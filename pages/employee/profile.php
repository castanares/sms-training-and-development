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
                    <span class="ml-1 text-sm font-medium text-gray-800 md:ml-2">Profile</span>
                </div>
            </li>
        </ol>
    </div>

    <!-- Profile Card -->
    <div id="profileCard" class="bg-white dark:bg-gray-800 rounded-xl shadow-lg p-6 flex flex-col md:flex-row items-center md:items-start gap-6">
        <div class="flex-shrink-0">
            <img id="employeeAvatar" src="../../images/user.png" alt="Avatar" class="w-32 h-32 rounded-full object-cover border-4 border-blue-500">
        </div>
        <div class="flex-1 space-y-3">
            <h2 id="employeeName" class="text-2xl font-bold text-gray-800 dark:text-white">Loading...</h2>
            <p id="employeePosition" class="text-sm text-gray-500 dark:text-gray-300">Position: ...</p>
            <p id="employeeDepartment" class="text-sm text-gray-500 dark:text-gray-300">Department: ...</p>
            <p id="employeeEmail" class="text-sm text-gray-500 dark:text-gray-300">Email: ...</p>
            <p id="employeePhone" class="text-sm text-gray-500 dark:text-gray-300">Phone: ...</p>
            <div class="mt-4">
                <button onclick="openModal()" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg transition">Edit Profile</button>
            </div>
        </div>
    </div>
</div>

<!-- Modal -->
<div id="profileModal" class="fixed inset-0 bg-black/30 flex items-center justify-center hidden z-50">
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow-lg p-6 w-full max-w-md relative">
        <h2 class="text-xl font-semibold text-gray-800 dark:text-white mb-4">Update Profile</h2>
        <form id="updateProfileForm" enctype="multipart/form-data">
            <div class="mb-3">
                <label class="block text-sm font-medium">First Name</label>
                <input type="text" name="first_name" class="w-full px-3 py-2 border rounded-lg dark:bg-gray-700 dark:text-white" required>
            </div>
            <div class="mb-3">
                <label class="block text-sm font-medium">Last Name</label>
                <input type="text" name="last_name" class="w-full px-3 py-2 border rounded-lg dark:bg-gray-700 dark:text-white" required>
            </div>
            <div class="mb-3">
                <label class="block text-sm font-medium">Position</label>
                <input type="text" name="position" class="w-full px-3 py-2 border rounded-lg dark:bg-gray-700 dark:text-white">
            </div>
            <div class="mb-3">
                <label class="block text-sm font-medium">Department</label>
                <input type="text" name="department" class="w-full px-3 py-2 border rounded-lg dark:bg-gray-700 dark:text-white">
            </div>
            <div class="mb-3">
                <label class="block text-sm font-medium">Email</label>
                <input type="email" name="email" class="w-full px-3 py-2 border rounded-lg dark:bg-gray-700 dark:text-white" required>
            </div>
            <div class="mb-3">
                <label class="block text-sm font-medium">Phone</label>
                <input type="text" name="phone" class="w-full px-3 py-2 border rounded-lg dark:bg-gray-700 dark:text-white">
            </div>
            <div class="mb-3">
                <label class="block text-sm font-medium">Avatar</label>
                <input type="file" name="avatar" accept="image/*" class="w-full px-3 py-2 border rounded-lg dark:bg-gray-700 dark:text-white" onchange="previewAvatar(event)">
            </div>
            <div class="flex justify-end gap-2 mt-4">
                <button type="button" onclick="closeModal()" class="px-4 py-2 bg-gray-300 hover:bg-gray-400 rounded-lg">Cancel</button>
                <button type="submit" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg">Update</button>
            </div>
        </form>
        <button onclick="closeModal()" class="absolute top-3 right-3 text-gray-500 hover:text-gray-700">&times;</button>
    </div>
</div>

<script>
function openModal() {
    document.getElementById("profileModal").classList.remove("hidden");
}
function closeModal() {
    document.getElementById("profileModal").classList.add("hidden");
}

// ✅ Avatar preview
function previewAvatar(event) {
    const file = event.target.files[0];
    if (file) {
        document.getElementById("employeeAvatar").src = URL.createObjectURL(file);
    }
}

// ✅ Fetch employee profile
async function fetchProfile() {
    try {
        let res = await fetch("http://localhost/sms-training-and-development/api/profile.php", {
            method: "GET",
            credentials: "include"
        });
        let data = await res.json();
        if (res.ok) {
            document.getElementById("employeeName").textContent = data.first_name + " " + data.last_name;
            document.getElementById("employeePosition").textContent = "Position: " + data.position;
            document.getElementById("employeeDepartment").textContent = "Department: " + data.department;
            document.getElementById("employeeEmail").textContent = "Email: " + data.email;
            document.getElementById("employeePhone").textContent = "Phone: " + data.phone;
            document.getElementById("employeeAvatar").src = data.avatar;

            // Fill modal form
            document.querySelector("input[name=first_name]").value = data.first_name;
            document.querySelector("input[name=last_name]").value = data.last_name;
            document.querySelector("input[name=position]").value = data.position;
            document.querySelector("input[name=department]").value = data.department;
            document.querySelector("input[name=email]").value = data.email;
            document.querySelector("input[name=phone]").value = data.phone;
        }
    } catch (err) {
        console.error("Failed to fetch profile", err);
    }
}

// ✅ Update employee profile
document.getElementById("updateProfileForm").addEventListener("submit", async function(e) {
    e.preventDefault();
    const formData = new FormData(this);

    try {
        let res = await fetch("http://localhost/sms-training-and-development/api/profile.php", {
            method: "POST",
            body: formData,
            credentials: "include"
        });
        let data = await res.json();
        if (res.ok) {
            alert(data.message);
            closeModal();
            fetchProfile();
        } else {
            alert(data.message || "Update failed.");
        }
    } catch (err) {
        alert("Network error.");
    }
});

fetchProfile();
</script>
';

employeeLayout($children);
?>
