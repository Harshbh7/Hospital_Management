<?php
require_once '../../config/db.php';

$errors = [];
$success = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_doctor'])) {
    $name = trim($_POST['name']);
    $specialization = trim($_POST['specialization']);
    $phone = trim($_POST['phone']);
    $email = trim($_POST['email']);
    $available_days = isset($_POST['days']) ? implode(", ", $_POST['days']) : "";

    // PHP Validation
    if (empty($name)) $errors[] = "Doctor Name is required.";
    if (empty($specialization)) $errors[] = "Specialization is required.";
    if (empty($phone)) $errors[] = "Phone number is required.";
    if (!empty($email) && !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "Invalid email format.";

    if (empty($errors)) {
        $sql = "INSERT INTO doctors (name, specialization, phone, email, available_days) VALUES (?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sssss", $name, $specialization, $phone, $email, $available_days);
        
        if ($stmt->execute()) {
            $success = "Doctor registered successfully!";
            header("Location: index.php?msg=success&text=" . urlencode($success));
            exit();
        } else {
            $errors[] = "Database error: Could not register doctor.";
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
        <a href="index.php" class="hover:text-blue-600">Doctors</a>
        <span>/</span>
        <span class="text-blue-600">Add New Doctor</span>
    </div>

    <!-- Register Form Card -->
    <div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="p-8 border-b border-gray-50 flex items-center justify-between bg-gray-50/50">
            <div>
                <h3 class="text-xl font-bold text-gray-800">Add New Doctor</h3>
                <p class="text-xs text-gray-500 mt-1">Register a new specialist to the hospital staff.</p>
            </div>
            <div class="w-12 h-12 bg-green-100 rounded-2xl flex items-center justify-center text-green-600">
                <i class="bi bi-person-plus-fill text-xl"></i>
            </div>
        </div>

        <form action="create.php" method="POST" id="doctorForm" class="p-8 space-y-8">
            <!-- Form Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <!-- Name -->
                <div class="space-y-2">
                    <label class="block text-sm font-bold text-gray-700 ml-1">Doctor Full Name <span class="text-red-500">*</span></label>
                    <div class="px-4 py-3 bg-gray-50 border border-gray-100 rounded-2xl focus-within:ring-2 focus-within:ring-blue-500 transition-all">
                        <input type="text" name="name" required placeholder="Dr. Alok Mehta" 
                               class="w-full bg-transparent border-none focus:outline-none text-sm text-gray-800 placeholder:text-gray-400">
                    </div>
                </div>

                <!-- Specialization -->
                <div class="space-y-2">
                    <label class="block text-sm font-bold text-gray-700 ml-1">Specialization <span class="text-red-500">*</span></label>
                    <select name="specialization" required 
                            class="w-full px-4 py-3 bg-gray-50 border border-gray-100 rounded-2xl focus:ring-2 focus:ring-blue-500 focus:outline-none text-sm text-gray-800 appearance-none transition-all">
                        <option value="">Select Specialization</option>
                        <option value="Cardiology">Cardiology</option>
                        <option value="Pediatrics">Pediatrics</option>
                        <option value="Orthopedics">Orthopedics</option>
                        <option value="Neurology">Neurology</option>
                        <option value="Dermatology">Dermatology</option>
                        <option value="General Physician">General Physician</option>
                        <option value="Gastroenterology">Gastroenterology</option>
                        <option value="Gynecology">Gynecology</option>
                    </select>
                </div>

                <!-- Phone -->
                <div class="space-y-2">
                    <label class="block text-sm font-bold text-gray-700 ml-1">Phone Number <span class="text-red-500">*</span></label>
                    <div class="px-4 py-3 bg-gray-50 border border-gray-100 rounded-2xl focus-within:ring-2 focus-within:ring-blue-500 transition-all">
                        <input type="tel" name="phone" required placeholder="e.g. 9876543210" 
                               class="w-full bg-transparent border-none focus:outline-none text-sm text-gray-800 placeholder:text-gray-400">
                    </div>
                </div>

                <!-- Email -->
                <div class="space-y-2">
                    <label class="block text-sm font-bold text-gray-700 ml-1">Email Address</label>
                    <div class="px-4 py-3 bg-gray-50 border border-gray-100 rounded-2xl focus-within:ring-2 focus-within:ring-blue-500 transition-all">
                        <input type="email" name="email" placeholder="alok@hospital.com" 
                               class="w-full bg-transparent border-none focus:outline-none text-sm text-gray-800 placeholder:text-gray-400">
                    </div>
                </div>
            </div>

            <!-- Available Days Checkboxes -->
            <div class="space-y-4">
                <label class="block text-sm font-bold text-gray-700 ml-1">Available Days</label>
                <div class="flex flex-wrap gap-3">
                    <?php 
                    $days = ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'];
                    foreach ($days as $day): 
                    ?>
                    <label class="flex items-center px-4 py-2 bg-gray-50 border border-gray-100 rounded-xl cursor-pointer hover:bg-blue-50 hover:border-blue-200 transition-all">
                        <input type="checkbox" name="days[]" value="<?php echo $day; ?>" class="w-4 h-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500 mr-2">
                        <span class="text-sm font-medium text-gray-600"><?php echo $day; ?></span>
                    </label>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="flex items-center justify-end space-x-4 pt-4">
                <a href="index.php" class="px-8 py-3 bg-gray-100 text-gray-600 rounded-2xl text-sm font-bold hover:bg-gray-200 transition-all">Cancel</a>
                <button type="submit" name="add_doctor" class="px-8 py-3 bg-blue-600 text-white rounded-2xl text-sm font-bold hover:bg-blue-700 transition-all shadow-lg shadow-blue-100">
                    Register Doctor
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
