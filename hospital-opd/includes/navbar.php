<!-- Sidebar Navigation -->
<aside class="w-64 bg-white border-r border-gray-200 hidden md:flex flex-col flex-shrink-0 transition-all duration-300">
    <div class="px-6 py-8 flex flex-col items-center border-b border-gray-100">
        <div class="w-12 h-12 bg-blue-600 rounded-xl flex items-center justify-center mb-3 shadow-lg shadow-blue-200">
            <i class="bi bi-hospital text-2xl text-white"></i>
        </div>
        <h1 class="text-xl font-bold text-gray-800 tracking-tight">Care Point</h1>
        <p class="text-xs text-gray-500 font-medium">Hospital Management</p>
    </div>

    <nav class="flex-1 px-4 py-6 space-y-1 overflow-y-auto">
        <?php
        $current_page = basename($_SERVER['PHP_SELF']);
        $current_dir = basename(dirname($_SERVER['PHP_SELF']));
        ?>
        
        <a href="<?php echo $base_url; ?>/dashboard.php" 
           class="flex items-center px-4 py-3 text-sm font-medium rounded-xl transition-all duration-200 <?php echo $current_page == 'dashboard.php' ? 'bg-blue-600 text-white shadow-md shadow-blue-100' : 'text-gray-600 hover:bg-blue-50 hover:text-blue-600'; ?>">
            <i class="bi bi-grid-fill mr-3 text-lg"></i>
            Dashboard
        </a>

        <div class="pt-4 pb-2 px-4">
            <span class="text-[10px] font-bold text-gray-400 uppercase tracking-widest leading-none">Management</span>
        </div>

        <a href="<?php echo $base_url; ?>/modules/patients/index.php" 
           class="flex items-center px-4 py-3 text-sm font-medium rounded-xl transition-all duration-200 <?php echo $current_dir == 'patients' ? 'bg-blue-600 text-white shadow-md shadow-blue-100' : 'text-gray-600 hover:bg-blue-50 hover:text-blue-600'; ?>">
            <i class="bi bi-people-fill mr-3 text-lg"></i>
            Patients
        </a>

        <a href="<?php echo $base_url; ?>/modules/doctors/index.php" 
           class="flex items-center px-4 py-3 text-sm font-medium rounded-xl transition-all duration-200 <?php echo $current_dir == 'doctors' ? 'bg-blue-600 text-white shadow-md shadow-blue-100' : 'text-gray-600 hover:bg-blue-50 hover:text-blue-600'; ?>">
            <i class="bi bi-person-badge-fill mr-3 text-lg"></i>
            Doctors
        </a>

        <a href="<?php echo $base_url; ?>/modules/appointments/index.php" 
           class="flex items-center px-4 py-3 text-sm font-medium rounded-xl transition-all duration-200 <?php echo $current_dir == 'appointments' ? 'bg-blue-600 text-white shadow-md shadow-blue-100' : 'text-gray-600 hover:bg-blue-50 hover:text-blue-600'; ?>">
            <i class="bi bi-calendar-event-fill mr-3 text-lg"></i>
            Appointments
        </a>

        <a href="<?php echo $base_url; ?>/modules/prescriptions/index.php" 
           class="flex items-center px-4 py-3 text-sm font-medium rounded-xl transition-all duration-200 <?php echo $current_dir == 'prescriptions' ? 'bg-blue-600 text-white shadow-md shadow-blue-100' : 'text-gray-600 hover:bg-blue-50 hover:text-blue-600'; ?>">
            <i class="bi bi-file-earmark-medical-fill mr-3 text-lg"></i>
            Prescriptions
        </a>
    </nav>

    <div class="p-4 border-t border-gray-100">
        <div class="flex items-center px-4 py-3 bg-gray-50 rounded-xl">
            <div class="w-8 h-8 rounded-full bg-blue-100 flex items-center justify-center text-blue-600 font-bold text-xs mr-3">
                JD
            </div>
            <div class="flex-1 overflow-hidden">
                <p class="text-xs font-bold text-gray-800 truncate">John Doe</p>
                <p class="text-[10px] text-gray-500 truncate">Administrator</p>
            </div>
            <a href="#" class="text-gray-400 hover:text-red-500 transition-colors">
                <i class="bi bi-box-arrow-right"></i>
            </a>
        </div>
    </div>
</aside>

<!-- Main Content Area -->
<main class="flex-1 flex flex-col min-w-0 overflow-hidden bg-gray-50">
    <!-- Top Header -->
    <header class="h-16 bg-white border-b border-gray-200 flex items-center justify-between px-8 flex-shrink-0 z-10">
        <div class="flex items-center">
            <button class="md:hidden mr-4 text-gray-600 text-xl">
                <i class="bi bi-list"></i>
            </button>
            <h2 class="text-lg font-semibold text-gray-800">
                <?php 
                if ($current_page == 'dashboard.php') echo 'Dashboard Overview';
                elseif ($current_dir == 'patients') echo 'Patients Management';
                elseif ($current_dir == 'doctors') echo 'Doctors Management';
                elseif ($current_dir == 'appointments') echo 'Appointments Management';
                elseif ($current_dir == 'prescriptions') echo 'Prescriptions Management';
                else echo 'Hospital Management';
                ?>
            </h2>
        </div>
        <div class="flex items-center space-x-4">
            <div class="relative">
                <button class="p-2 text-gray-400 hover:text-blue-600 transition-colors">
                    <i class="bi bi-bell text-xl"></i>
                    <span class="absolute top-2 right-2 w-2 h-2 bg-red-500 rounded-full border-2 border-white"></span>
                </button>
            </div>
            <div class="h-8 w-px bg-gray-200"></div>
            <div class="flex items-center space-x-2">
                <span class="text-sm font-medium text-gray-600 hidden sm:inline-block">Welcome, <span class="text-blue-600">Admin</span></span>
            </div>
        </div>
    </header>

    <!-- Page Content Container -->
    <div class="flex-1 overflow-y-auto p-4 md:p-8">
