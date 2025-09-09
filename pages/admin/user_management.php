<?php
include '../../layout/adminLayout.php'; // only admins should access this page

$children = '
<div class="p-4 mt-14 space-y-6">

    <!-- Breadcrumb -->
    <div class="flex mb-5" aria-label="Breadcrumb">
        <ol class="inline-flex items-center space-x-1 md:space-x-3">
            <li class="inline-flex items-center">
                <a href="admin_dashboard.php" class="inline-flex items-center text-sm font-medium text-gray-800 hover:text-[#4B7794]">
                    <i class="bx bx-home-alt mr-2 text-lg"></i>
                    Dashboard
                </a>
            </li>
            <li>
                <div class="flex items-center">
                    <i class="bx bx-chevron-right text-gray-500 mx-1"></i>
                    <span class="ml-1 text-sm font-medium text-gray-800 md:ml-2">User Management</span>
                </div>
            </li>
        </ol>
    </div>

    <!-- Create User Button -->
    <div class="flex justify-end mb-4">
        <button onclick="openUserModal()" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg shadow transition">
            <i class="bx bx-plus mr-1"></i> Add User
        </button>
    </div>

    <!-- Users Table -->
    <div class="overflow-x-auto bg-white dark:bg-gray-800 rounded-xl shadow-lg p-4">
        <table class="w-full table-auto border-collapse">
            <thead>
                <tr class="bg-gray-200 dark:bg-gray-700 text-gray-800 dark:text-white">
                    <th class="p-2 text-left">ID</th>
                    <th class="p-2 text-left">First Name</th>
                    <th class="p-2 text-left">Last Name</th>
                    <th class="p-2 text-left">Email</th>
                    <th class="p-2 text-left">Role</th>
                    <th class="p-2 text-left">Actions</th>
                </tr>
            </thead>
            <tbody id="usersTableBody">
                <!-- Filled by JS -->
            </tbody>
        </table>
    </div>
</div>

<!-- Modal -->
<div id="userModal" class="fixed inset-0 bg-black/30 flex items-center justify-center hidden z-50">
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow-lg p-6 w-full max-w-md relative">
        <h2 class="text-xl font-semibold text-gray-800 dark:text-white mb-4" id="modalTitle">Add User</h2>
        <form id="userForm">
            <input type="hidden" name="id" id="userId">

            <div class="mb-3">
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-200 mb-1">First Name</label>
                <input type="text" name="first_name" id="firstName" class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring focus:ring-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white" required>
            </div>

            <div class="mb-3">
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-200 mb-1">Last Name</label>
                <input type="text" name="last_name" id="lastName" class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring focus:ring-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white" required>
            </div>

            <div class="mb-3">
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-200 mb-1">Email</label>
                <input type="email" name="email" id="userEmail" class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring focus:ring-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white" required>
            </div>

            <div class="mb-3" id="passwordField">
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-200 mb-1">Password</label>
                <input type="password" name="password" id="userPassword"
                    class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring focus:ring-blue-500 
                    dark:bg-gray-700 dark:border-gray-600 dark:text-white">
            </div>

            <div class="mb-3">
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-200 mb-1">Role</label>
                <select name="role" id="userRole" class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring focus:ring-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white" required>
                    <option value="">Select Role</option>
                    <option value="Admin">Admin</option>
                    <option value="Employee">Employee</option>
                </select>
            </div>

            <div class="flex justify-end gap-2 mt-4">
                <button type="button" onclick="closeUserModal()" class="px-4 py-2 bg-gray-300 hover:bg-gray-400 rounded-lg">Cancel</button>
                <button type="submit" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg">Save</button>
            </div>
        </form>
        <button onclick="closeUserModal()" class="absolute top-3 right-3 text-gray-500 hover:text-gray-700 dark:hover:text-gray-300 text-lg">&times;</button>
    </div>
</div>
';

adminLayout($children);
?>

<script>
const apiUrl = "http://localhost/sms-training-and-development/api/user_management.php";

async function loadUsers() {
    const res = await fetch(apiUrl);
    const users = await res.json();
    const tbody = document.getElementById("usersTableBody");
    tbody.innerHTML = "";
    users.forEach(user => {
        tbody.innerHTML += `
        <tr class="border-b border-gray-200 dark:border-gray-700">
            <td class="p-2 text-white">${user.id}</td>
            <td class="p-2 text-white">${user.first_name}</td>
            <td class="p-2 text-white">${user.last_name}</td>
            <td class="p-2 text-white">${user.email}</td>
            <td class="p-2 text-white">${user.role}</td>
            <td class="p-2 flex gap-2">
                <button onclick="openUserModal(${user.id}, '${user.first_name}', '${user.last_name}', '${user.email}', '${user.role}')" class="text-blue-600 hover:text-blue-800">
                    <i class="bx bx-edit"></i> Edit
                </button>
                <button onclick="deleteUser(${user.id})" class="text-red-600 hover:text-red-800">
                    <i class="bx bx-trash"></i> Delete
                </button>
            </td>
        </tr>`;
    });
}

function openUserModal(id = null, firstName = "", lastName = "", email = "", role = "") {
    document.getElementById("userModal").classList.remove("hidden");
    document.getElementById("modalTitle").innerText = id ? "Edit User" : "Add User";
    document.getElementById("userId").value = id || "";
    document.getElementById("firstName").value = firstName;
    document.getElementById("lastName").value = lastName;
    document.getElementById("userEmail").value = email;
    document.getElementById("userRole").value = role;

    // Show password field only when adding new user
    document.getElementById("passwordField").style.display = id ? "none" : "block";
}

function closeUserModal() {
    document.getElementById("userModal").classList.add("hidden");
}

document.getElementById("userForm").addEventListener("submit", async function(e) {
    e.preventDefault();
    const id = document.getElementById("userId").value;
    const payload = {
        id,
        first_name: document.getElementById("firstName").value,
        last_name: document.getElementById("lastName").value,
        email: document.getElementById("userEmail").value,
        role: document.getElementById("userRole").value
    };

    if (!id) {
        payload.password = document.getElementById("userPassword").value;
    }

    const method = id ? "PUT" : "POST";
    const res = await fetch(apiUrl, {
        method,
        headers: {"Content-Type": "application/json"},
        body: JSON.stringify(payload)
    });
    const result = await res.json();
    alert(result.message);
    closeUserModal();
    loadUsers();
});

async function deleteUser(id) {
    if (!confirm("Are you sure?")) return;
    const res = await fetch(apiUrl, {
        method: "DELETE",
        headers: {"Content-Type": "application/json"},
        body: JSON.stringify({id})
    });
    const result = await res.json();
    alert(result.message);
    loadUsers();
}

window.onload = loadUsers;
</script>
