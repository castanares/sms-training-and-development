<?php
include '../../layout/adminLayout.php';

$children = '
<div class="p-4 mt-14 space-y-6">

    <!-- Breadcrumb -->
    <div class="flex mb-5" aria-label="Breadcrumb">
        <ol class="inline-flex items-center space-x-1 md:space-x-3">
            <li class="inline-flex items-center">
                <a href="dashboard.php" class="inline-flex items-center text-sm font-medium text-gray-800 hover:text-[#4B7794]">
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

    <!-- Profile Card (will be filled by JS) -->
    <div id="profileCard" class="bg-white dark:bg-gray-800 rounded-xl shadow-lg p-6 flex flex-col md:flex-row items-center md:items-start gap-6">
        <p class="text-gray-500">Loading profile...</p>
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
async function loadProfile() {
    try {
        let res = await fetch("http://localhost/sms-training-and-development/api/profile.php", {
            credentials: "include" // ✅ keeps session cookie
        });
        let data = await res.json();

        if (res.ok) {
            document.getElementById("profileCard").innerHTML = `
                <div class="flex-shrink-0">
                    <img id="profileAvatar" src="${data.avatar}" alt="Avatar" class="w-32 h-32 rounded-full object-cover border-4 border-blue-500">
                </div>
                <div class="flex-1 space-y-3">
                    <h2 class="text-2xl font-bold text-gray-800 dark:text-white">${data.first_name} ${data.last_name}</h2>
                    <p class="text-sm text-gray-500 dark:text-gray-300">Position: ${data.position}</p>
                    <p class="text-sm text-gray-500 dark:text-gray-300">Department: ${data.department}</p>
                    <p class="text-sm text-gray-500 dark:text-gray-300">Email: ${data.email}</p>
                    <p class="text-sm text-gray-500 dark:text-gray-300">Phone: ${data.phone}</p>
                    <div class="mt-4">
                        <button onclick="openModal()" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg transition">Edit Profile</button>
                    </div>
                </div>
            `;

            // Prefill modal form
            document.querySelector("[name=first_name]").value = data.first_name;
            document.querySelector("[name=last_name]").value = data.last_name;
            document.querySelector("[name=position]").value = data.position;
            document.querySelector("[name=department]").value = data.department;
            document.querySelector("[name=email]").value = data.email;
            document.querySelector("[name=phone]").value = data.phone;
        } else {
            document.getElementById("profileCard").innerHTML = `<p class="text-red-500">${data.message || "Failed to load profile."}</p>`;
        }
    } catch (err) {
        document.getElementById("profileCard").innerHTML = `<p class="text-red-500">Network error.</p>`;
    }
}

// ✅ Avatar preview
function previewAvatar(event) {
    const file = event.target.files[0];
    if (file) {
        document.getElementById("profileAvatar").src = URL.createObjectURL(file);
    }
}

// ✅ Modal controls
function openModal() {
    document.getElementById("profileModal").classList.remove("hidden");
}
function closeModal() {
    document.getElementById("profileModal").classList.add("hidden");
}

// ✅ Update profile via API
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
            loadProfile();
        } else {
            alert(data.message || "Update failed.");
        }
    } catch (err) {
        alert("Network error.");
    }
});

// Load profile on page load
document.addEventListener("DOMContentLoaded", loadProfile);
</script>
';

adminLayout($children);
?>
