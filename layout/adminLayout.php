<?php
function adminLayout($children) {
    $currentPage = basename($_SERVER['PHP_SELF']);


session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'Admin') {
    header("Location: ../.././index.php");
    exit;
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@3.3.3/dist/tailwind.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/flowbite@3.1.2/dist/flowbite.min.css" rel="stylesheet" />
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <title>Dashboard</title>
</head>
<body>
    <!-- nav bar -->
    <nav class="fixed bg-[#4B7794] top-0 z-50 w-full">
        <div class="px-3 py-3 lg:px-5 lg:pl-3">
            <div class="flex items-center justify-between">
                <div class="flex items-center justify-start rtl:justify-end">
                    <button data-drawer-target="logo-sidebar" data-drawer-toggle="logo-sidebar" aria-controls="logo-sidebar" type="button" class="inline-flex items-center p-2 text-sm text-gray-500 rounded-lg sm:hidden hover:bg-gray-100 focus:outline-none focus:ring-2 focus:ring-gray-200 dark:text-gray-400 dark:hover:bg-gray-700 dark:focus:ring-gray-600">
                        <span class="sr-only">Open sidebar</span>
                        <svg class="w-6 h-6" aria-hidden="true" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                            <path clip-rule="evenodd" fill-rule="evenodd" d="M2 4.75A.75.75 0 012.75 4h14.5a.75.75 0 010 1.5H2.75A.75.75 0 012 4.75zm0 10.5a.75.75 0 01.75-.75h7.5a.75.75 0 010 1.5h-7.5a.75.75 0 01-.75-.75zM2 10a.75.75 0 01.75-.75h14.5a.75.75 0 010 1.5H2.75A.75.75 0 012 10z"></path>
                        </svg>
                    </button>
                    <a href="" class="flex ms-2 md:me-24">
                        <span class="self-center text-xl font-semibold sm:text-2xl whitespace-nowrap dark:text-white">CORE 1</span>
                    </a>
                </div>
                <div class="flex items-center">
                    <div class="hidden md:flex items-center text-white mr-4">
                        <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd"></path>
                        </svg>
                        <span id="philippineTime" class="font-medium"></span>
                    </div>
                    <button type="button" class="relative mr-4 p-1 text-white rounded-full hover:bg-[#3A5E77] focus:ring-2 focus:ring-[#6B9BB8]" data-modal-target="notificationModal" data-modal-toggle="notificationModal">
                        <span class="sr-only">View notifications</span>
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path>
                        </svg>
                        <div class="absolute inline-flex items-center justify-center w-5 h-5 text-xs font-bold text-white bg-red-500 rounded-full -top-1 -right-1">5</div>
                    </button>
                    <div class="flex items-center ms-3">
                        <div>
                            <button type="button" class="flex text-sm bg-gray-800 rounded-full focus:ring-4 focus:ring-gray-300 dark:focus:ring-gray-600" aria-expanded="false" data-dropdown-toggle="dropdown-user">
                                <span class="sr-only">Open user menu</span>
                                <img class="w-8 h-8 rounded-full" src="../../images/user.png" alt="user photo">
                            </button>
                        </div>
                        <div class="z-50 hidden my-4 text-base list-none divide-y divide-gray-100 rounded-sm shadow-sm bg-[#4B7794]" id="dropdown-user">
                            <div class="flex justify-center items-center p-2">
                                <img class="w-20 h-20 rounded-full shadow-lg" src="../../images/user.png" alt="User Profile">
                            </div>
                            <div class="px-4 py-3" role="none">
                                <div class="flex gap-1">
                                    <p class="text-sm text-gray-900 dark:text-white" role="none">John</p>
                                    <p class="text-sm text-gray-900 dark:text-white">Doe</p>
                                </div>
                                <p class="text-sm font-medium text-gray-900 truncate dark:text-gray-300" role="none">johndoe@example.com</p>
                            </div>
                            <ul class="py-1" role="none">
                                <li>
                                    <a href="profile.php" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 dark:text-gray-300 dark:hover:bg-gray-600 dark:hover:text-white" role="menuitem">Profile</a>
                                </li>
                                
                                <li>
                                    <a href="../.././logout.php" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 dark:text-gray-300 dark:hover:bg-gray-600 dark:hover:text-white" role="menuitem">Sign out</a>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </nav>
    <!-- nav bar -->

    <!-- Notification Modal -->
    <div id="notificationModal" tabindex="-1" aria-hidden="true" class="fixed top-0 left-0 right-0 z-50 hidden w-full p-4 overflow-x-hidden overflow-y-auto md:inset-0 h-[calc(100%-1rem)] max-h-full">
        <div class="relative w-full max-w-md max-h-full">
            <div class="relative bg-white rounded-lg shadow dark:bg-gray-700">
                <div class="flex items-center justify-between p-4 md:p-5 border-b rounded-t dark:border-gray-600 bg-[#4B7794] text-white">
                    <h3 class="text-xl font-medium">Notifications</h3>
                    <button type="button" class="text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm w-8 h-8 ms-auto inline-flex justify-center items-center dark:hover:bg-gray-600 dark:hover:text-white" data-modal-hide="notificationModal">
                        <svg class="w-3 h-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 14 14">
                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 1 6 6m0 0 6 6M7 7l6-6M7 7l-6 6"/>
                        </svg>
                        <span class="sr-only">Close modal</span>
                    </button>
                </div>
                <div class="p-4 md:p-5 max-h-[70vh] overflow-y-auto">
                    <div class="mb-4 p-4 border-l-4 border-blue-500 bg-blue-100 rounded-r-lg shadow">
                        <div class="flex items-start">
                            <div class="flex-shrink-0">
                                <svg class="w-5 h-5 text-blue-700" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"></path>
                                </svg>
                            </div>
                            <div class="ml-3">
                                <h4 class="text-sm font-semibold text-gray-900">System Update</h4>
                                <div class="mt-1 text-sm text-gray-600">System maintenance scheduled for tomorrow at 2:00 PM.</div>
                                <div class="mt-2 text-xs text-gray-500">10 minutes ago</div>
                            </div>
                            <button type="button" class="ml-auto -mr-1 text-gray-400 hover:text-gray-900">
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                                    <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"></path>
                                </svg>
                            </button>
                        </div>
                    </div>
                    <div class="mb-4 p-4 border-l-4 border-green-500 bg-green-100 rounded-r-lg shadow">
                        <div class="flex items-start">
                            <div class="flex-shrink-0">
                                <svg class="w-5 h-5 text-green-700" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                                </svg>
                            </div>
                            <div class="ml-3">
                                <h4 class="text-sm font-semibold text-gray-900">New User Registration</h4>
                                <div class="mt-1 text-sm text-gray-600">A new user has registered to the system.</div>
                                <div class="mt-2 text-xs text-gray-500">1 hour ago</div>
                            </div>
                            <button type="button" class="ml-auto -mr-1 text-gray-400 hover:text-gray-900">
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                                    <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"></path>
                                </svg>
                            </button>
                        </div>
                    </div>
                    <div class="mb-4 p-4 border-l-4 border-yellow-500 bg-yellow-100 rounded-r-lg shadow">
                        <div class="flex items-start">
                            <div class="flex-shrink-0">
                                <svg class="w-5 h-5 text-yellow-700" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                                    <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path>
                                </svg>
                            </div>
                            <div class="ml-3">
                                <h4 class="text-sm font-semibold text-gray-900">Server Warning</h4>
                                <div class="mt-1 text-sm text-gray-600">High CPU usage detected on main server.</div>
                                <div class="mt-2 text-xs text-gray-500">3 hours ago</div>
                            </div>
                            <button type="button" class="ml-auto -mr-1 text-gray-400 hover:text-gray-900">
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                                    <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"></path>
                                </svg>
                            </button>
                        </div>
                    </div>
                    <div class="mb-4 p-4 border-l-4 border-red-500 bg-red-100 rounded-r-lg shadow">
                        <div class="flex items-start">
                            <div class="flex-shrink-0">
                                <svg class="w-5 h-5 text-red-700" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"></path>
                                </svg>
                            </div>
                            <div class="ml-3">
                                <h4 class="text-sm font-semibold text-gray-900">Connection Error</h4>
                                <div class="mt-1 text-sm text-gray-600">Failed to connect to database server.</div>
                                <div class="mt-2 text-xs text-gray-500">5 hours ago</div>
                            </div>
                            <button type="button" class="ml-auto -mr-1 text-gray-400 hover:text-gray-900">
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                                    <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"></path>
                                </svg>
                            </button>
                        </div>
                    </div>
                    <div class="mb-4 p-4 border-l-4 border-gray-300 bg-gray-50 rounded-r-lg shadow">
                        <div class="flex items-start">
                            <div class="flex-shrink-0">
                                <svg class="w-5 h-5 text-gray-500" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                                </svg>
                            </div>
                            <div class="ml-3">
                                <h4 class="text-sm font-semibold text-gray-700">Task Completed</h4>
                                <div class="mt-1 text-sm text-gray-500">Weekly report generation completed successfully.</div>
                                <div class="mt-2 text-xs text-gray-400">Yesterday</div>
                            </div>
                            <button type="button" class="ml-auto -mr-1 text-gray-400 hover:text-gray-700">
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                                    <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"></path>
                                </svg>
                            </button>
                        </div>
                    </div>
                </div>
                <div class="flex items-center justify-between p-4 md:p-5 border-t border-gray-200 rounded-b dark:border-gray-600">
                    <button type="button" class="text-white bg-[#4B7794] hover:bg-[#3A5E77] focus:ring-4 focus:outline-none focus:ring-[#6B9BB8] font-medium rounded-lg text-sm px-5 py-2.5 text-center">Mark all as read</button>
                    <button type="button" class="ms-3 text-gray-500 bg-white hover:bg-gray-100 focus:ring-4 focus:outline-none focus:ring-gray-200 rounded-lg border border-gray-200 text-sm font-medium px-5 py-2.5 hover:text-gray-900 focus:z-10 dark:bg-gray-700 dark:text-gray-300 dark:border-gray-500 dark:hover:text-white dark:hover:bg-gray-600" data-modal-hide="notificationModal">Close</button>
                </div>
            </div>
        </div>
    </div>
    <!-- sidebar -->
    <aside id="logo-sidebar" class="fixed top-0 left-0 z-40 w-64 h-screen pt-20 transition-transform -translate-x-full sm:translate-x-0 bg-[#4B7794]" aria-label="Sidebar">
        <div class="h-full px-3 pb-4 overflow-y-auto bg-[#4B7794]">
            <div class="flex justify-center items-center mb-5">
                <img class="rounded-md shadow-lg w-36 h-36" src="../../images/logo.png" alt="">
            </div>


<ul class="space-y-2 font-medium">
    <!-- Dashboard Link -->
    <li>
        <a href="dashboard.php" class="flex items-center p-2 rounded-lg <?php echo $currentPage == 'dashboard.php' ? 'bg-gray-100 dark:bg-gray-700 text-blue-600 dark:text-white' : 'text-gray-900 dark:text-white hover:bg-gray-100 dark:hover:bg-gray-700'; ?>">
            <i class='bx bxs-dashboard w-6 h-6'></i>
            <span class="ms-3">Dashboard</span>
        </a>
    </li>

    <!-- Training Program Management -->
    <li>
        <button type="button" class="flex items-center w-full p-2 text-base rounded-lg <?php echo in_array($currentPage, ['create_training.php','manage_training.php','training_reports.php']) ? 'bg-gray-100 dark:bg-gray-700 text-blue-600 dark:text-white' : 'text-gray-900 dark:text-white hover:bg-gray-100 dark:hover:bg-gray-700'; ?>" 
            aria-controls="training-dropdown" data-collapse-toggle="training-dropdown">
            <i class='bx bx-book w-6 h-6'></i>
            <span class="flex-1 ms-3 text-left rtl:text-right whitespace-nowrap">Training Programs</span>
            <i class='bx bx-chevron-down w-3 h-3'></i>
        </button>
        <ul id="training-dropdown" class="hidden py-2 space-y-2">
            <li>
                <a href="create_training.php" class="flex items-center w-full p-2 pl-11 rounded-lg <?php echo $currentPage == 'create_training.php' ? 'bg-gray-100 dark:bg-gray-700 text-blue-600 dark:text-white' : 'text-gray-900 dark:text-white hover:bg-gray-100 dark:hover:bg-gray-700'; ?>">Create Training Program</a>
            </li>

            <li>
                <a href="training_reports.php" class="flex items-center w-full p-2 pl-11 rounded-lg <?php echo $currentPage == 'training_reports.php' ? 'bg-gray-100 dark:bg-gray-700 text-blue-600 dark:text-white' : 'text-gray-900 dark:text-white hover:bg-gray-100 dark:hover:bg-gray-700'; ?>">Reports</a>
            </li>
        </ul>
    </li>

    <!-- Employee Enrollments -->
    <li>
        <a href="employee_enrollments.php" class="flex items-center p-2 rounded-lg <?php echo $currentPage == 'employee_enrollments.php' ? 'bg-gray-100 dark:bg-gray-700 text-blue-600 dark:text-white' : 'text-gray-900 dark:text-white hover:bg-gray-100 dark:hover:bg-gray-700'; ?>">
            <i class='bx bx-user-check w-6 h-6'></i>
            <span class="ms-3">Employee Enrollments</span>
        </a>
    </li>

    <!-- Attendance and Scores -->
    <li>
        <a href="training_progress.php" class="flex items-center p-2 rounded-lg <?php echo $currentPage == 'training_progress.php' ? 'bg-gray-100 dark:bg-gray-700 text-blue-600 dark:text-white' : 'text-gray-900 dark:text-white hover:bg-gray-100 dark:hover:bg-gray-700'; ?>">
            <i class='bx bx-line-chart w-6 h-6'></i>
            <span class="ms-3">Training Progress</span>
        </a>
    </li>

    
    <li>
    <a href="user_management.php" class="flex items-center p-2 rounded-lg <?php echo $currentPage == 'user_management.php' ? 'bg-gray-100 dark:bg-gray-700 text-blue-600 dark:text-white' : 'text-gray-900 dark:text-white hover:bg-gray-100 dark:hover:bg-gray-700'; ?>">
        <i class='bx bx-user w-6 h-6'></i>
        <span class="ms-3">User Management</span>
    </a>
</li>

</ul>


        </div>
    </aside>
    <!-- content -->
    <div class="p-4 sm:ml-64">
        <?php echo $children; ?>
    </div>
    <!-- Fixed Footer -->
    <footer class="bg-[#4B7794] text-white fixed bottom-0 w-full p-3 shadow-lg sm:ml-64 flex justify-center items-center">
        <div class="flex gap-5 items-center justify-center">
            <img class="rounded-full w-10 h-10" src="../../images/logo.png" alt="">
            <p class="text-sm text-gray-300">© 2025 HireUps. All rights reserved.</p>
        </div>
    </footer>
    <script src="https://cdn.jsdelivr.net/npm/flowbite@3.1.2/dist/flowbite.min.js"></script>
    <script>
        function displayPhilippineTime() {
            const options = {
                timeZone: 'Asia/Manila',
                weekday: 'long',
                year: 'numeric',
                month: 'long',
                day: 'numeric',
                hour: '2-digit',
                minute: '2-digit',
                second: '2-digit',
                hour12: true
            };
            const philippineDateTime = new Date().toLocaleString('en-PH', options);
            const timeElement = document.getElementById('philippineTime');
            if (timeElement) {
                timeElement.textContent = philippineDateTime;
            }
        }
        displayPhilippineTime();
        setInterval(displayPhilippineTime, 1000);
        document.addEventListener('DOMContentLoaded', function() {
            displayPhilippineTime();
        });
    </script>
</body>
</html>

<script>
// Toggle profile dropdown
const profileBtn = document.querySelector('[data-dropdown-toggle="dropdown-user"]');
const dropdownUser = document.getElementById('dropdown-user');

profileBtn.addEventListener('click', (e) => {
    e.stopPropagation(); // prevent closing immediately
    dropdownUser.classList.toggle('hidden');
});

// Close dropdown when clicking outside
document.addEventListener('click', (e) => {
    if (!dropdownUser.contains(e.target) && !profileBtn.contains(e.target)) {
        dropdownUser.classList.add('hidden');
    }
});

// Fetch user profile from API
async function loadProfile() {
    try {
        const res = await fetch('http://localhost/sms-training-and-development/api/profile.php');
        if (!res.ok) throw new Error('Failed to fetch profile');

        const data = await res.json();

        // Small avatar (top right)
        profileBtn.querySelector('img').src = data.avatar;

        // Large avatar in dropdown
        const largeAvatar = dropdownUser.querySelector('img');
        if (largeAvatar) largeAvatar.src = data.avatar;

        // Name
        const nameEls = dropdownUser.querySelectorAll('.flex.gap-1 p');
        if (nameEls.length >= 2) {
            nameEls[0].textContent = data.first_name;
            nameEls[1].textContent = data.last_name;
        }

        // Email
        const emailEl = dropdownUser.querySelector('.px-4.py-3 p.font-medium');
        if (emailEl) emailEl.textContent = data.email;

        // Optional: add date_of_birth or registration date if exists
        if(data.date_of_birth){
            let dobElem = document.createElement('p');
            dobElem.className = "text-sm font-medium text-gray-900 dark:text-gray-300 mt-1";
            dobElem.textContent = "DOB: " + data.date_of_birth;
            dropdownUser.querySelector('.px-4.py-3').appendChild(dobElem);
        }

    } catch(err) {
        console.error('Error loading profile:', err);
    }
}

loadProfile();

// // Philippine time display
// function updatePhilippineTime() {
//     const options = { timeZone: 'Asia/Manila', hour12: true, hour: '2-digit', minute: '2-digit', second: '2-digit', day: '2-digit', month: 'short', year: 'numeric' };
//     const now = new Date().toLocaleString('en-US', options);
//     document.getElementById('philippineTime').textContent = now;
// }
setInterval(updatePhilippineTime, 1000);
updatePhilippineTime();
</script>


<?php
}
?>