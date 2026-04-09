<?php
require_once 'config/db.php';

// Fetch stats from DB
$total_patients = $conn->query("SELECT COUNT(*) as count FROM patients")->fetch_assoc()['count'];
$total_doctors = $conn->query("SELECT COUNT(*) as count FROM doctors")->fetch_assoc()['count'];
$today = date('Y-m-d');
$today_appointments = $conn->query("SELECT COUNT(*) as count FROM appointments WHERE appointment_date = '$today'")->fetch_assoc()['count'];
$total_prescriptions = $conn->query("SELECT COUNT(*) as count FROM prescriptions")->fetch_assoc()['count'];

// Fetch recent appointments for a table view
$recent_appointments = $conn->query("
    SELECT a.*, p.name as patient_name, d.name as doctor_name 
    FROM appointments a
    JOIN patients p ON a.patient_id = p.id
    JOIN doctors d ON a.doctor_id = d.id
    ORDER BY a.created_at DESC LIMIT 5
");

include 'includes/header.php';
include 'includes/navbar.php';
?>

<!-- Dashboard Stats -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    <!-- Total Patients -->
    <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 flex items-center transition-transform hover:scale-[1.02] duration-200">
        <div class="w-12 h-12 bg-blue-100 rounded-xl flex items-center justify-center text-blue-600 mr-4">
            <i class="bi bi-people text-2xl"></i>
        </div>
        <div>
            <p class="text-sm font-medium text-gray-500">Total Patients</p>
            <h3 class="text-2xl font-bold text-gray-800"><?php echo $total_patients; ?></h3>
        </div>
    </div>

    <!-- Total Doctors -->
    <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 flex items-center transition-transform hover:scale-[1.02] duration-200">
        <div class="w-12 h-12 bg-green-100 rounded-xl flex items-center justify-center text-green-600 mr-4">
            <i class="bi bi-person-badge text-2xl"></i>
        </div>
        <div>
            <p class="text-sm font-medium text-gray-500">Total Doctors</p>
            <h3 class="text-2xl font-bold text-gray-800"><?php echo $total_doctors; ?></h3>
        </div>
    </div>

    <!-- Today's Appointments -->
    <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 flex items-center transition-transform hover:scale-[1.02] duration-200">
        <div class="w-12 h-12 bg-purple-100 rounded-xl flex items-center justify-center text-purple-600 mr-4">
            <i class="bi bi-calendar-check text-2xl"></i>
        </div>
        <div>
            <p class="text-sm font-medium text-gray-500">Today's Appointments</p>
            <h3 class="text-2xl font-bold text-gray-800"><?php echo $today_appointments; ?></h3>
        </div>
    </div>

    <!-- Total Prescriptions -->
    <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 flex items-center transition-transform hover:scale-[1.02] duration-200">
        <div class="w-12 h-12 bg-orange-100 rounded-xl flex items-center justify-center text-orange-600 mr-4">
            <i class="bi bi-file-earmark-medical text-2xl"></i>
        </div>
        <div>
            <p class="text-sm font-medium text-gray-500">Total Prescriptions</p>
            <h3 class="text-2xl font-bold text-gray-800"><?php echo $total_prescriptions; ?></h3>
        </div>
    </div>
</div>

<!-- Main Section: Recent Appointments & Activity -->
<div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
    <div class="lg:col-span-2 space-y-8">
        <!-- Recent Appointments Table -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="p-6 border-b border-gray-100 flex justify-between items-center">
                <h3 class="font-bold text-gray-800">Recent Appointments</h3>
                <a href="<?php echo $base_url; ?>/modules/appointments/index.php" class="text-xs font-semibold text-blue-600 hover:text-blue-700">View All <i class="bi bi-arrow-right ml-1"></i></a>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead>
                        <tr class="bg-gray-50 text-gray-500 text-[10px] uppercase font-bold tracking-wider">
                            <th class="px-6 py-4">Patient</th>
                            <th class="px-6 py-4">Doctor</th>
                            <th class="px-6 py-4">Date & Time</th>
                            <th class="px-6 py-4 text-center">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        <?php while($row = $recent_appointments->fetch_assoc()): ?>
                        <tr class="hover:bg-gray-50 transition-colors">
                            <td class="px-6 py-4">
                                <span class="text-sm font-semibold text-gray-800"><?php echo htmlspecialchars($row['patient_name']); ?></span>
                            </td>
                            <td class="px-6 py-4">
                                <span class="text-sm text-gray-600"><?php echo htmlspecialchars($row['doctor_name']); ?></span>
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex flex-col">
                                    <span class="text-sm font-medium text-gray-800"><?php echo date('d M, Y', strtotime($row['appointment_date'])); ?></span>
                                    <span class="text-xs text-gray-400"><?php echo date('h:i A', strtotime($row['appointment_time'])); ?></span>
                                </div>
                            </td>
                            <td class="px-6 py-4 text-center">
                                <?php
                                $status_color = 'bg-yellow-100 text-yellow-600';
                                if ($row['status'] == 'Completed') $status_color = 'bg-green-100 text-green-600';
                                if ($row['status'] == 'Cancelled') $status_color = 'bg-red-100 text-red-600';
                                ?>
                                <span class="px-3 py-1 rounded-full text-[10px] font-bold uppercase <?php echo $status_color; ?>">
                                    <?php echo $row['status']; ?>
                                </span>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Quick Actions & Stats -->
    <div class="space-y-8">
        <div class="bg-blue-600 rounded-2xl p-6 text-white shadow-xl shadow-blue-200">
            <h3 class="font-bold mb-4">Quick Actions</h3>
            <div class="space-y-3">
                <a href="<?php echo $base_url; ?>/modules/appointments/create.php" class="flex items-center p-3 bg-white/10 hover:bg-white/20 rounded-xl transition-all border border-white/10">
                    <i class="bi bi-plus-circle-fill mr-3"></i>
                    <span class="text-sm font-medium">Book New Appointment</span>
                </a>
                <a href="<?php echo $base_url; ?>/modules/patients/create.php" class="flex items-center p-3 bg-white/10 hover:bg-white/20 rounded-xl transition-all border border-white/10">
                    <i class="bi bi-person-plus-fill mr-3"></i>
                    <span class="text-sm font-medium">Register New Patient</span>
                </a>
                <a href="<?php echo $base_url; ?>/modules/prescriptions/create.php" class="flex items-center p-3 bg-white/10 hover:bg-white/20 rounded-xl transition-all border border-white/10">
                    <i class="bi bi-file-earmark-plus-fill mr-3"></i>
                    <span class="text-sm font-medium">Add New Prescription</span>
                </a>
            </div>
        </div>

        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
            <h3 class="font-bold text-gray-800 mb-4">Today's Schedule</h3>
            <div class="space-y-4">
                <div class="flex items-start">
                    <div class="w-10 h-10 rounded-full bg-gray-100 flex items-center justify-center text-gray-400 mr-3 flex-shrink-0">
                        <i class="bi bi-clock-history"></i>
                    </div>
                    <div>
                        <p class="text-sm font-semibold text-gray-800">System Checklist</p>
                        <p class="text-xs text-gray-500">Ensure all reports are backed up daily by 11:59 PM.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
