<?php
require_once '../../config/db.php';

// Fetch data for dropdowns
$appointments = $conn->query("SELECT a.id, p.name as p_name, d.name as d_name, a.appointment_date 
                             FROM appointments a 
                             JOIN patients p ON a.patient_id = p.id 
                             JOIN doctors d ON a.doctor_id = d.id 
                             ORDER BY a.appointment_date DESC");

$patients = $conn->query("SELECT id, name FROM patients ORDER BY name ASC");
$doctors = $conn->query("SELECT id, name, specialization FROM doctors ORDER BY name ASC");

$errors = [];
$success = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_prescription'])) {
    $appointment_id = (int)$_POST['appointment_id'];
    $patient_id = (int)$_POST['patient_id'];
    $doctor_id = (int)$_POST['doctor_id'];
    $medicines = trim($_POST['medicines']);
    $diagnosis = trim($_POST['diagnosis']);
    $instructions = trim($_POST['instructions']);
    $date = $_POST['date'];

    // PHP Validation
    if ($appointment_id <= 0) $errors[] = "Please select an appointment.";
    if ($patient_id <= 0) $errors[] = "Please select a patient.";
    if ($doctor_id <= 0) $errors[] = "Please select a doctor.";
    if (empty($medicines)) $errors[] = "Medicines details are required.";
    if (empty($diagnosis)) $errors[] = "Diagnosis is required.";
    if (empty($date)) $errors[] = "Prescription date is required.";

    if (empty($errors)) {
        $sql = "INSERT INTO prescriptions (appointment_id, patient_id, doctor_id, medicines, diagnosis, instructions, prescribed_date) VALUES (?, ?, ?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("iiissss", $appointment_id, $patient_id, $doctor_id, $medicines, $diagnosis, $instructions, $date);
        
        if ($stmt->execute()) {
            $success = "Prescription added successfully!";
            header("Location: index.php?msg=success&text=" . urlencode($success));
            exit();
        } else {
            $errors[] = "Database error: Could not add prescription.";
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
        <a href="index.php" class="hover:text-blue-600">Prescriptions</a>
        <span>/</span>
        <span class="text-blue-600">Add New</span>
    </div>

    <!-- Prescription Form Card -->
    <div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="p-8 border-b border-gray-50 flex items-center justify-between bg-gray-50/50">
            <div>
                <h3 class="text-xl font-bold text-gray-800">Add New Prescription</h3>
                <p class="text-xs text-gray-500 mt-1">Generate a medical prescription for a patient consultation.</p>
            </div>
            <div class="w-12 h-12 bg-blue-100 rounded-2xl flex items-center justify-center text-blue-600">
                <i class="bi bi-file-earmark-medical-fill text-xl"></i>
            </div>
        </div>

        <form action="create.php" method="POST" id="prescriptionForm" class="p-8 space-y-8">
            <!-- Reference Section -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <!-- Appointment Selection -->
                <div class="space-y-2">
                    <label class="block text-sm font-bold text-gray-700 ml-1">Select Appointment <span class="text-red-500">*</span></label>
                    <select name="appointment_id" required 
                            class="w-full px-4 py-3 bg-gray-50 border border-gray-100 rounded-2xl focus:ring-2 focus:ring-blue-500 focus:outline-none text-sm text-gray-800 appearance-none transition-all">
                        <option value="">Choose Appointment</option>
                        <?php while($row = $appointments->fetch_assoc()): ?>
                            <option value="<?php echo $row['id']; ?>">ID: #<?php echo $row['id']; ?> - <?php echo $row['p_name']; ?> (<?php echo $row['appointment_date']; ?>)</option>
                        <?php endwhile; ?>
                    </select>
                </div>

                <!-- Date -->
                <div class="space-y-2">
                    <label class="block text-sm font-bold text-gray-700 ml-1">Prescription Date <span class="text-red-500">*</span></label>
                    <div class="px-4 py-3 bg-gray-50 border border-gray-100 rounded-2xl focus-within:ring-2 focus-within:ring-blue-500 transition-all">
                        <input type="date" name="date" value="<?php echo date('Y-m-d'); ?>" required 
                               class="w-full bg-transparent border-none focus:outline-none text-sm text-gray-800">
                    </div>
                </div>

                <!-- Patient Selection -->
                <div class="space-y-2">
                    <label class="block text-sm font-bold text-gray-700 ml-1">Select Patient <span class="text-red-500">*</span></label>
                    <select name="patient_id" required 
                            class="w-full px-4 py-3 bg-gray-50 border border-gray-100 rounded-2xl focus:ring-2 focus:ring-blue-500 focus:outline-none text-sm text-gray-800 appearance-none transition-all">
                        <option value="">Choose Patient</option>
                        <?php 
                        $patients->data_seek(0);
                        while($row = $patients->fetch_assoc()): 
                        ?>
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
                        <?php 
                        $doctors->data_seek(0);
                        while($row = $doctors->fetch_assoc()): 
                        ?>
                            <option value="<?php echo $row['id']; ?>"><?php echo htmlspecialchars($row['name']); ?> (<?php echo $row['specialization']; ?>)</option>
                        <?php endwhile; ?>
                    </select>
                </div>
            </div>

            <!-- Clinical Section -->
            <div class="space-y-8">
                <!-- Diagnosis -->
                <div class="space-y-2">
                    <label class="block text-sm font-bold text-gray-700 ml-1">Diagnosis / Assessment <span class="text-red-500">*</span></label>
                    <div class="px-4 py-3 bg-gray-50 border border-gray-100 rounded-2xl focus-within:ring-2 focus-within:ring-blue-500 transition-all">
                        <textarea name="diagnosis" rows="2" placeholder="Describe the medical diagnosis..." 
                                  class="w-full bg-transparent border-none focus:outline-none text-sm text-gray-800 placeholder:text-gray-400 resize-none font-medium"></textarea>
                    </div>
                </div>

                <!-- Medicines -->
                <div class="space-y-2">
                    <label class="block text-sm font-bold text-gray-700 ml-1">Medicines & Dosage <span class="text-red-500">*</span></label>
                    <div class="px-4 py-3 bg-gray-50 border border-gray-100 rounded-2xl focus-within:ring-2 focus-within:ring-blue-500 transition-all">
                        <textarea name="medicines" rows="4" placeholder="List medicines with dosage instructions (e.g. Paracetamol 500mg 1-0-1)..." 
                                  class="w-full bg-transparent border-none focus:outline-none text-sm text-gray-800 placeholder:text-gray-400 resize-none"></textarea>
                    </div>
                </div>

                <!-- Instructions -->
                <div class="space-y-2">
                    <label class="block text-sm font-bold text-gray-700 ml-1">Additional Instructions</label>
                    <div class="px-4 py-3 bg-gray-50 border border-gray-100 rounded-2xl focus-within:ring-2 focus-within:ring-blue-500 transition-all">
                        <textarea name="instructions" rows="2" placeholder="Any diet restrictions or follow-up instructions..." 
                                  class="w-full bg-transparent border-none focus:outline-none text-sm text-gray-800 placeholder:text-gray-400 resize-none"></textarea>
                    </div>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="flex items-center justify-end space-x-4 pt-4">
                <a href="index.php" class="px-8 py-3 bg-gray-100 text-gray-600 rounded-2xl text-sm font-bold hover:bg-gray-200 transition-all">Cancel</a>
                <button type="submit" name="add_prescription" class="px-8 py-3 bg-blue-600 text-white rounded-2xl text-sm font-bold hover:bg-blue-700 transition-all shadow-lg shadow-blue-100">
                    Save Prescription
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
