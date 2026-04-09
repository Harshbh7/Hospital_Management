<?php
require_once '../../config/db.php';

// Fetch patients and doctors for dropdowns
$patients = $conn->query("SELECT id, name FROM patients ORDER BY name ASC");
$doctors = $conn->query("SELECT id, name, specialization FROM doctors ORDER BY name ASC");

$errors = [];
$success = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['book_appointment'])) {
    $patient_id = (int)$_POST['patient_id'];
    $doctor_id = (int)$_POST['doctor_id'];
    $date = $_POST['date'];
    $time = $_POST['time'];
    $notes = trim($_POST['notes']);

    // PHP Validation
    if ($patient_id <= 0) $errors[] = "Please select a patient.";
    if ($doctor_id <= 0) $errors[] = "Please select a doctor.";
    if (empty($date)) $errors[] = "Appointment date is required.";
    if (empty($time)) $errors[] = "Appointment time is required.";

    if (empty($errors)) {
        $sql = "INSERT INTO appointments (patient_id, doctor_id, appointment_date, appointment_time, notes) VALUES (?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("iisss", $patient_id, $doctor_id, $date, $time, $notes);
        
        if ($stmt->execute()) {
            $success = "Appointment booked successfully!";
            header("Location: index.php?msg=success&text=" . urlencode($success));
            exit();
        } else {
            $errors[] = "Database error: Could not book appointment.";
        }
    }
}

include '../../includes/header.php';
include '../../includes/navbar.php';
?>

<div class="max-w-4xl mx-auto">
    <!-- Breadcrumbs -->
    <div class="flex items-center space-x-2 text-xs font-semibold text-gray-400 mb-6 px-1">
        <a href="../../dashboard.php" class="hover:text-blue-600">Dashboard</a>
        <span>/</span>
        <a href="index.php" class="hover:text-blue-600">Appointments</a>
        <span>/</span>
        <span class="text-blue-600">Book New</span>
    </div>

    <!-- Booking Form Card -->
    <div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="p-8 border-b border-gray-50 flex items-center justify-between bg-gray-50/50">
            <div>
                <h3 class="text-xl font-bold text-gray-800">Book New Appointment</h3>
                <p class="text-xs text-gray-500 mt-1">Schedule a consultation between a patient and a doctor.</p>
            </div>
            <div class="w-12 h-12 bg-blue-100 rounded-2xl flex items-center justify-center text-blue-600">
                <i class="bi bi-calendar-check-fill text-xl"></i>
            </div>
        </div>

        <form action="create.php" method="POST" id="appointmentForm" class="p-8 space-y-8">
            <!-- Form Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <!-- Patient Selection -->
                <div class="space-y-2">
                    <label class="block text-sm font-bold text-gray-700 ml-1">Select Patient <span class="text-red-500">*</span></label>
                    <select name="patient_id" required 
                            class="w-full px-4 py-3 bg-gray-50 border border-gray-100 rounded-2xl focus:ring-2 focus:ring-blue-500 focus:outline-none text-sm text-gray-800 appearance-none transition-all">
                        <option value="">Choose Patient</option>
                        <?php while($row = $patients->fetch_assoc()): ?>
                            <option value="<?php echo $row['id']; ?>"><?php echo htmlspecialchars($row['name']); ?></option>
                        <?php endwhile; ?>
                    </select>
                </div>

                <!-- Doctor Selection -->
                <div class="space-y-2">
                    <label class="block text-sm font-bold text-gray-700 ml-1">Select Doctor <span class="text-red-500">*</span></label>
                    <select name="doctor_id" required 
                            class="w-full px-4 py-3 bg-gray-50 border border-gray-100 rounded-2xl focus:ring-2 focus:ring-blue-500 focus:outline-none text-sm text-gray-800 appearance-none transition-all">
                        <option value="">Choose Doctor</option>
                        <?php while($row = $doctors->fetch_assoc()): ?>
                            <option value="<?php echo $row['id']; ?>"><?php echo htmlspecialchars($row['name']); ?> (<?php echo $row['specialization']; ?>)</option>
                        <?php endwhile; ?>
                    </select>
                </div>

                <!-- Date -->
                <div class="space-y-2">
                    <label class="block text-sm font-bold text-gray-700 ml-1">Appointment Date <span class="text-red-500">*</span></label>
                    <div class="px-4 py-3 bg-gray-50 border border-gray-100 rounded-2xl focus-within:ring-2 focus-within:ring-blue-500 transition-all">
                        <input type="date" name="date" required 
                               class="w-full bg-transparent border-none focus:outline-none text-sm text-gray-800">
                    </div>
                </div>

                <!-- Time -->
                <div class="space-y-2">
                    <label class="block text-sm font-bold text-gray-700 ml-1">Appointment Time <span class="text-red-500">*</span></label>
                    <div class="px-4 py-3 bg-gray-50 border border-gray-100 rounded-2xl focus-within:ring-2 focus-within:ring-blue-500 transition-all">
                        <input type="time" name="time" required 
                               class="w-full bg-transparent border-none focus:outline-none text-sm text-gray-800">
                    </div>
                </div>
            </div>

            <!-- Notes -->
            <div class="space-y-2">
                <label class="block text-sm font-bold text-gray-700 ml-1">Additional Notes</label>
                <div class="px-4 py-3 bg-gray-50 border border-gray-100 rounded-2xl focus-within:ring-2 focus-within:ring-blue-500 transition-all">
                    <textarea name="notes" rows="3" placeholder="Enter symptoms or reason for visit..." 
                              class="w-full bg-transparent border-none focus:outline-none text-sm text-gray-800 placeholder:text-gray-400 resize-none"></textarea>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="flex items-center justify-end space-x-4 pt-4">
                <a href="index.php" class="px-8 py-3 bg-gray-100 text-gray-600 rounded-2xl text-sm font-bold hover:bg-gray-200 transition-all">Cancel</a>
                <button type="submit" name="book_appointment" class="px-8 py-3 bg-blue-600 text-white rounded-2xl text-sm font-bold hover:bg-blue-700 transition-all shadow-lg shadow-blue-100">
                    Book Appointment
                </button>
            </div>
        </form>
    </div>
</div>

<?php 
// Show validation errors if any
if (!empty($errors)) {
    $err_list = implode('\n', $errors);
    echo "<script>Swal.fire('Validation Error', '$err_list', 'error');</script>";
}
?>

<?php include '../../includes/footer.php'; ?>
