<?php
require_once '../../config/db.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id <= 0) {
    header('Location: index.php');
    exit();
}

// Fetch existing data
$sql = "SELECT * FROM patients WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();
$patient = $stmt->get_result()->fetch_assoc();

if (!$patient) {
    header('Location: index.php');
    exit();
}

$errors = [];
$success = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_patient'])) {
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
        $sql = "UPDATE patients SET name = ?, age = ?, gender = ?, phone = ?, email = ?, blood_group = ?, address = ? WHERE id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sisssssi", $name, $age, $gender, $phone, $email, $blood_group, $address, $id);
        
        if ($stmt->execute()) {
            $success = "Patient updated successfully!";
            header("Location: index.php?msg=success&text=" . urlencode($success));
            exit();
        } else {
            $errors[] = "Database error: Could not update patient.";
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
        <span class="text-blue-600">Edit Profile</span>
    </div>

    <!-- Edit Form Card -->
    <div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="p-8 border-b border-gray-50 flex items-center justify-between bg-gray-50/50">
            <div>
                <h3 class="text-xl font-bold text-gray-800">Edit Patient Details</h3>
                <p class="text-xs text-gray-500 mt-1">Modify the information below to update the clinical record.</p>
            </div>
            <div class="w-12 h-12 bg-yellow-100 rounded-2xl flex items-center justify-center text-yellow-600">
                <i class="bi bi-pencil-square text-xl"></i>
            </div>
        </div>

        <form action="edit.php?id=<?php echo $id; ?>" method="POST" id="editForm" class="p-8 space-y-8">
            <!-- Form Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <!-- Name -->
                <div class="space-y-2">
                    <label class="block text-sm font-bold text-gray-700 ml-1">Full Name <span class="text-red-500">*</span></label>
                    <div class="px-4 py-3 bg-gray-50 border border-gray-100 rounded-2xl focus-within:ring-2 focus-within:ring-blue-500 transition-all">
                        <input type="text" name="name" value="<?php echo htmlspecialchars($patient['name']); ?>" required placeholder="John Doe" 
                               class="w-full bg-transparent border-none focus:outline-none text-sm text-gray-800 placeholder:text-gray-400">
                    </div>
                </div>

                <!-- Age -->
                <div class="space-y-2">
                    <label class="block text-sm font-bold text-gray-700 ml-1">Age <span class="text-red-500">*</span></label>
                    <div class="px-4 py-3 bg-gray-50 border border-gray-100 rounded-2xl focus-within:ring-2 focus-within:ring-blue-500 transition-all">
                        <input type="number" name="age" value="<?php echo $patient['age']; ?>" required placeholder="e.g. 25" 
                               class="w-full bg-transparent border-none focus:outline-none text-sm text-gray-800 placeholder:text-gray-400">
                    </div>
                </div>

                <!-- Gender -->
                <div class="space-y-2">
                    <label class="block text-sm font-bold text-gray-700 ml-1">Gender <span class="text-red-500">*</span></label>
                    <select name="gender" required 
                            class="w-full px-4 py-3 bg-gray-50 border border-gray-100 rounded-2xl focus:ring-2 focus:ring-blue-500 focus:outline-none text-sm text-gray-800 appearance-none transition-all">
                        <option value="Male" <?php if($patient['gender'] == 'Male') echo 'selected'; ?>>Male</option>
                        <option value="Female" <?php if($patient['gender'] == 'Female') echo 'selected'; ?>>Female</option>
                        <option value="Other" <?php if($patient['gender'] == 'Other') echo 'selected'; ?>>Other</option>
                    </select>
                </div>

                <!-- Blood Group -->
                <div class="space-y-2">
                    <label class="block text-sm font-bold text-gray-700 ml-1">Blood Group</label>
                    <select name="blood_group" 
                            class="w-full px-4 py-3 bg-gray-50 border border-gray-100 rounded-2xl focus:ring-2 focus:ring-blue-500 focus:outline-none text-sm text-gray-800 appearance-none transition-all">
                        <option value="">Select Blood Group</option>
                        <?php 
                        $bgs = ['A+', 'A-', 'B+', 'B-', 'O+', 'O-', 'AB+', 'AB-'];
                        foreach ($bgs as $bg) {
                            $selected = ($patient['blood_group'] == $bg) ? 'selected' : '';
                            echo "<option value='$bg' $selected>$bg</option>";
                        }
                        ?>
                    </select>
                </div>

                <!-- Phone -->
                <div class="space-y-2">
                    <label class="block text-sm font-bold text-gray-700 ml-1">Phone Number <span class="text-red-500">*</span></label>
                    <div class="px-4 py-3 bg-gray-50 border border-gray-100 rounded-2xl focus-within:ring-2 focus-within:ring-blue-500 transition-all">
                        <input type="tel" name="phone" value="<?php echo $patient['phone']; ?>" required placeholder="e.g. 9876543210" 
                               class="w-full bg-transparent border-none focus:outline-none text-sm text-gray-800 placeholder:text-gray-400">
                    </div>
                </div>

                <!-- Email -->
                <div class="space-y-2">
                    <label class="block text-sm font-bold text-gray-700 ml-1">Email Address</label>
                    <div class="px-4 py-3 bg-gray-50 border border-gray-100 rounded-2xl focus-within:ring-2 focus-within:ring-blue-500 transition-all">
                        <input type="email" name="email" value="<?php echo htmlspecialchars($patient['email']); ?>" placeholder="john@example.com" 
                               class="w-full bg-transparent border-none focus:outline-none text-sm text-gray-800 placeholder:text-gray-400">
                    </div>
                </div>
            </div>

            <!-- Full Width Address -->
            <div class="space-y-2">
                <label class="block text-sm font-bold text-gray-700 ml-1">Full Address</label>
                <div class="px-4 py-3 bg-gray-50 border border-gray-100 rounded-2xl focus-within:ring-2 focus-within:ring-blue-500 transition-all">
                    <textarea name="address" rows="3" placeholder="Enter complete home or work address..." 
                              class="w-full bg-transparent border-none focus:outline-none text-sm text-gray-800 placeholder:text-gray-400 resize-none"><?php echo htmlspecialchars($patient['address']); ?></textarea>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="flex items-center justify-end space-x-4 pt-4">
                <a href="index.php" class="px-8 py-3 bg-gray-100 text-gray-600 rounded-2xl text-sm font-bold hover:bg-gray-200 transition-all">Cancel</a>
                <button type="submit" name="update_patient" class="px-8 py-3 bg-yellow-500 text-white rounded-2xl text-sm font-bold hover:bg-yellow-600 transition-all shadow-lg shadow-yellow-100">
                    Update Details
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
