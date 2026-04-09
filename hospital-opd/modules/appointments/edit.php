<?php
require_once '../../config/db.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id <= 0) {
    header('Location: index.php');
    exit();
}

// Fetch existing data
$sql = "SELECT a.*, p.name as patient_name, d.name as doctor_name 
        FROM appointments a
        JOIN patients p ON a.patient_id = p.id
        JOIN doctors d ON a.doctor_id = d.id
        WHERE a.id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();
$appointment = $stmt->get_result()->fetch_assoc();

if (!$appointment) {
    header('Location: index.php');
    exit();
}

// Fetch patients and doctors for dropdowns
$patients = $conn->query("SELECT id, name FROM patients ORDER BY name ASC");
$doctors = $conn->query("SELECT id, name, specialization FROM doctors ORDER BY name ASC");

$errors = [];
$success = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_appointment'])) {
    $patient_id = (int)$_POST['patient_id'];
    $doctor_id = (int)$_POST['doctor_id'];
    $date = $_POST['date'];
    $time = $_POST['time'];
    $status = $_POST['status'];
    $notes = trim($_POST['notes']);

    // PHP Validation
    if ($patient_id <= 0) $errors[] = "Please select a patient.";
    if ($doctor_id <= 0) $errors[] = "Please select a doctor.";
    if (empty($date)) $errors[] = "Appointment date is required.";
    if (empty($time)) $errors[] = "Appointment time is required.";

    if (empty($errors)) {
        $sql = "UPDATE appointments SET patient_id = ?, doctor_id = ?, appointment_date = ?, appointment_time = ?, status = ?, notes = ? WHERE id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("iissssi", $patient_id, $doctor_id, $date, $time, $status, $notes, $id);
        
        if ($stmt->execute()) {
            $success = "Appointment updated successfully!";
            header("Location: index.php?msg=success&text=" . urlencode($success));
            exit();
        } else {
            $errors[] = "Database error: Could not update appointment.";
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
        <span class="text-blue-600">Edit Details</span>
    </div>

    <!-- Edit Form Card -->
    <div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="p-8 border-b border-gray-50 flex items-center justify-between bg-gray-50/50">
            <div>
                <h3 class="text-xl font-bold text-gray-800">Edit Appointment</h3>
                <p class="text-xs text-gray-500 mt-1">Update consultation details or status.</p>
            </div>
            <div class="w-12 h-12 bg-yellow-100 rounded-2xl flex items-center justify-center text-yellow-600">
                <i class="bi bi-pencil-square text-xl"></i>
            </div>
        </div>

        <form action="edit.php?id=<?php echo $id; ?>" method="POST" id="editForm" class="p-8 space-y-8">
            <!-- Form Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <!-- Patient Selection -->
                <div class="space-y-2">
                    <label class="block text-sm font-bold text-gray-700 ml-1">Select Patient <span class="text-red-500">*</span></label>
                    <select name="patient_id" required 
                            class="w-full px-4 py-3 bg-gray-50 border border-gray-100 rounded-2xl focus:ring-2 focus:ring-blue-500 focus:outline-none text-sm text-gray-800 appearance-none transition-all">
                        <?php while($row = $patients->fetch_assoc()): ?>
                            <option value="<?php echo $row['id']; ?>" <?php if($appointment['patient_id'] == $row['id']) echo 'selected'; ?>><?php echo htmlspecialchars($row['name']); ?></option>
                        <?php endwhile; ?>
                    </select>
                </div>

                <!-- Doctor Selection -->
                <div class="space-y-2">
                    <label class="block text-sm font-bold text-gray-700 ml-1">Select Doctor <span class="text-red-500">*</span></label>
                    <select name="doctor_id" required 
                            class="w-full px-4 py-3 bg-gray-50 border border-gray-100 rounded-2xl focus:ring-2 focus:ring-blue-500 focus:outline-none text-sm text-gray-800 appearance-none transition-all">
                        <?php while($row = $doctors->fetch_assoc()): ?>
                            <option value="<?php echo $row['id']; ?>" <?php if($appointment['doctor_id'] == $row['id']) echo 'selected'; ?>><?php echo htmlspecialchars($row['name']); ?> (<?php echo $row['specialization']; ?>)</option>
                        <?php endwhile; ?>
                    </select>
                </div>

                <!-- Date -->
                <div class="space-y-2">
                    <label class="block text-sm font-bold text-gray-700 ml-1">Appointment Date <span class="text-red-500">*</span></label>
                    <div class="px-4 py-3 bg-gray-50 border border-gray-100 rounded-2xl focus-within:ring-2 focus-within:ring-blue-500 transition-all">
                        <input type="date" name="date" value="<?php echo $appointment['appointment_date']; ?>" required 
                               class="w-full bg-transparent border-none focus:outline-none text-sm text-gray-800">
                    </div>
                </div>

                <!-- Time -->
                <div class="space-y-2">
                    <label class="block text-sm font-bold text-gray-700 ml-1">Appointment Time <span class="text-red-500">*</span></label>
                    <div class="px-4 py-3 bg-gray-50 border border-gray-100 rounded-2xl focus-within:ring-2 focus-within:ring-blue-500 transition-all">
                        <input type="time" name="time" value="<?php echo $appointment['appointment_time']; ?>" required 
                               class="w-full bg-transparent border-none focus:outline-none text-sm text-gray-800">
                    </div>
                </div>

                <!-- Status -->
                <div class="space-y-2">
                    <label class="block text-sm font-bold text-gray-700 ml-1">Appointment Status <span class="text-red-500">*</span></label>
                    <select name="status" required 
                            class="w-full px-4 py-3 bg-gray-50 border border-gray-100 rounded-2xl focus:ring-2 focus:ring-blue-500 focus:outline-none text-sm text-gray-800 appearance-none transition-all">
                        <option value="Pending" <?php if($appointment['status'] == 'Pending') echo 'selected'; ?>>Pending</option>
                        <option value="Completed" <?php if($appointment['status'] == 'Completed') echo 'selected'; ?>>Completed</option>
                        <option value="Cancelled" <?php if($appointment['status'] == 'Cancelled') echo 'selected'; ?>>Cancelled</option>
                    </select>
                </div>
            </div>

            <!-- Notes -->
            <div class="space-y-2">
                <label class="block text-sm font-bold text-gray-700 ml-1">Additional Notes</label>
                <div class="px-4 py-3 bg-gray-50 border border-gray-100 rounded-2xl focus-within:ring-2 focus-within:ring-blue-500 transition-all">
                    <textarea name="notes" rows="3" placeholder="Enter symptoms or reason for visit..." 
                              class="w-full bg-transparent border-none focus:outline-none text-sm text-gray-800 placeholder:text-gray-400 resize-none"><?php echo htmlspecialchars($appointment['notes']); ?></textarea>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="flex items-center justify-end space-x-4 pt-4">
                <a href="index.php" class="px-8 py-3 bg-gray-100 text-gray-600 rounded-2xl text-sm font-bold hover:bg-gray-200 transition-all">Cancel</a>
                <button type="submit" name="update_appointment" class="px-8 py-3 bg-yellow-500 text-white rounded-2xl text-sm font-bold hover:bg-yellow-600 transition-all shadow-lg shadow-yellow-100">
                    Update Details
                </button>
            </div>
        </form>
    </div>
</div>

<?php include '../../includes/footer.php'; ?>
