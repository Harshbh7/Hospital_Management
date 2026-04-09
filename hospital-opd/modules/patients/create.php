<?php
require_once '../../config/db.php';

$errors = [];
$success = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_patient'])) {
    $name = trim($_POST['name']);
    $age = (int)$_POST['age'];
    $gender = $_POST['gender'];
    $phone = trim($_POST['phone']);
    $email = trim($_POST['email']);
    $blood_group = $_POST['blood_group'];
    $address = trim($_POST['address']);

    // PHP Validation
    if (empty($name)) $errors[] = "Name is required.";
    if ($age <= 0) $errors[] = "Invalid age.";
    if (empty($phone)) $errors[] = "Phone number is required.";
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "Invalid email format.";

    if (empty($errors)) {
        $sql = "INSERT INTO patients (name, age, gender, phone, email, blood_group, address) VALUES (?, ?, ?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sisssss", $name, $age, $gender, $phone, $email, $blood_group, $address);
        
        if ($stmt->execute()) {
            $success = "Patient registered successfully!";
            header("Location: index.php?msg=success&text=" . urlencode($success));
            exit();
        } else {
            $errors[] = "Database error: Could not register patient.";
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
        <a href="index.php" class="hover:text-blue-600">Patients</a>
        <span>/</span>
        <span class="text-blue-600">Register New</span>
    </div>

    <!-- Register Form Card -->
    <div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="p-8 border-b border-gray-50 flex items-center justify-between bg-gray-50/50">
            <div>
                <h3 class="text-xl font-bold text-gray-800">Register New Patient</h3>
                <p class="text-xs text-gray-500 mt-1">Fill in the clinical information below to create a new record.</p>
            </div>
            <div class="w-12 h-12 bg-blue-100 rounded-2xl flex items-center justify-center text-blue-600">
                <i class="bi bi-person-plus-fill text-xl"></i>
            </div>
        </div>

        <form action="create.php" method="POST" id="patientForm" class="p-8 space-y-8">
            <!-- Form Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <!-- Name -->
                <div class="space-y-2">
                    <label class="block text-sm font-bold text-gray-700 ml-1">Full Name <span class="text-red-500">*</span></label>
                    <div class="px-4 py-3 bg-gray-50 border border-gray-100 rounded-2xl focus-within:ring-2 focus-within:ring-blue-500 transition-all">
                        <input type="text" name="name" required placeholder="John Doe" 
                               class="w-full bg-transparent border-none focus:outline-none text-sm text-gray-800 placeholder:text-gray-400">
                    </div>
                </div>

                <!-- Age -->
                <div class="space-y-2">
                    <label class="block text-sm font-bold text-gray-700 ml-1">Age <span class="text-red-500">*</span></label>
                    <div class="px-4 py-3 bg-gray-50 border border-gray-100 rounded-2xl focus-within:ring-2 focus-within:ring-blue-500 transition-all">
                        <input type="number" name="age" required placeholder="e.g. 25" 
                               class="w-full bg-transparent border-none focus:outline-none text-sm text-gray-800 placeholder:text-gray-400">
                    </div>
                </div>

                <!-- Gender -->
                <div class="space-y-2">
                    <label class="block text-sm font-bold text-gray-700 ml-1">Gender <span class="text-red-500">*</span></label>
                    <select name="gender" required 
                            class="w-full px-4 py-3 bg-gray-50 border border-gray-100 rounded-2xl focus:ring-2 focus:ring-blue-500 focus:outline-none text-sm text-gray-800 appearance-none transition-all">
                        <option value="Male">Male</option>
                        <option value="Female">Female</option>
                        <option value="Other">Other</option>
                    </select>
                </div>

                <!-- Blood Group -->
                <div class="space-y-2">
                    <label class="block text-sm font-bold text-gray-700 ml-1">Blood Group</label>
                    <select name="blood_group" 
                            class="w-full px-4 py-3 bg-gray-50 border border-gray-100 rounded-2xl focus:ring-2 focus:ring-blue-500 focus:outline-none text-sm text-gray-800 appearance-none transition-all">
                        <option value="">Select Blood Group</option>
                        <option value="A+">A+</option>
                        <option value="A-">A-</option>
                        <option value="B+">B+</option>
                        <option value="B-">B-</option>
                        <option value="O+">O+</option>
                        <option value="O-">O-</option>
                        <option value="AB+">AB+</option>
                        <option value="AB-">AB-</option>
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
                        <input type="email" name="email" placeholder="john@example.com" 
                               class="w-full bg-transparent border-none focus:outline-none text-sm text-gray-800 placeholder:text-gray-400">
                    </div>
                </div>
            </div>

            <!-- Full Width Address -->
            <div class="space-y-2">
                <label class="block text-sm font-bold text-gray-700 ml-1">Full Address</label>
                <div class="px-4 py-3 bg-gray-50 border border-gray-100 rounded-2xl focus-within:ring-2 focus-within:ring-blue-500 transition-all">
                    <textarea name="address" rows="3" placeholder="Enter complete home or work address..." 
                              class="w-full bg-transparent border-none focus:outline-none text-sm text-gray-800 placeholder:text-gray-400 resize-none"></textarea>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="flex items-center justify-end space-x-4 pt-4">
                <a href="index.php" class="px-8 py-3 bg-gray-100 text-gray-600 rounded-2xl text-sm font-bold hover:bg-gray-200 transition-all">Cancel</a>
                <button type="submit" name="add_patient" class="px-8 py-3 bg-blue-600 text-white rounded-2xl text-sm font-bold hover:bg-blue-700 transition-all shadow-lg shadow-blue-100">
                    Register Patient
                </button>
            </div>
        </form>
    </div>
</div>

<?php 
// Show success message from URL if redirected
if (isset($_GET['msg']) && $_GET['msg'] == 'success') {
    echo "<script>$(document).ready(function() { showToast('" . htmlspecialchars($_GET['text']) . "'); });</script>";
}

// Show validation errors if any
if (!empty($errors)) {
    $err_list = implode('\n', $errors);
    echo "<script>Swal.fire('Validation Error', '$err_list', 'error');</script>";
}
?>

<?php include '../../includes/footer.php'; ?>
