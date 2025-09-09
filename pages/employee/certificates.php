<?php
include '../../layout/employeeLayout.php';

// Sample data (replace with DB queries)
$myCertificates = [
    ['training' => 'Leadership', 'date_completed' => '2025-09-12', 'certificate_file' => 'leadership_certificate.pdf'],
    ['training' => 'Communication', 'date_completed' => '2025-09-17', 'certificate_file' => 'communication_certificate.pdf'],
    ['training' => 'Technical Skills', 'date_completed' => '2025-09-22', 'certificate_file' => 'technical_skills_certificate.pdf'],
];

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
                    <span class="ml-1 text-sm font-medium text-gray-800 md:ml-2">My Certificates</span>
                </div>
            </li>
        </ol>
    </div>

    <!-- Certificates Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
';

foreach ($myCertificates as $cert) {
    $children .= '
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-md p-5 flex flex-col justify-between hover:scale-105 transition transform duration-300">
            <h3 class="text-lg font-semibold text-gray-800 dark:text-white mb-2">'.$cert['training'].'</h3>
            <p class="text-sm text-gray-500 dark:text-gray-300 mb-3">Completed: '.$cert['date_completed'].'</p>
            <a href="../../certificates/'.$cert['certificate_file'].'" target="_blank" class="mt-auto inline-block px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg text-sm text-center transition">
                View Certificate
            </a>
        </div>
    ';
}

$children .= '
    </div>
</div>
';

employeeLayout($children);
?>
