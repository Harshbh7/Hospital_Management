<?php
require_once '../../config/db.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id <= 0) {
    header('Location: index.php');
    exit();
}

// Fetch existing data
$sql = "SELECT * FROM doctors WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();
$doctor = $stmt->get_result()->fetch_assoc();

if (!$doctor) {
    header('Location: index.php');
    exit();
}

$errors = [];
$success = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_doctor'])) {
    $name = trim($_POST['name']);
    $specialization = trim($_POST['specialization']);
    $phone = trim($_POST['phone']);
    $email = trim($_POST['email']);
    $available_days = isset($_POST['days']) ? implode(", ", $_POST['days']) : "";

    // PHP Validation
    if (empty($name)) $errors[] = "Doctor Name is required.";
    if (empty($specialization)) $errors[] = "Specialization is required.";
    if (empty($phone)) $errors[] = "Phone number is required.";

    if (empty($errors)) {
        $sql = "UPDATE doctors SET name = ?, specialization = ?, phone = ?, email = ?, available_days = ? WHERE id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sssssi", $name, $specialization, $phone, $email, $available_days, $id);
        
        if ($stmt->execute()) {
            $success = "Doctor updated successfully!";
            header("Location: index.php?msg=success&text=" . urlencode($success));
            exit();
        } else {
            $errors[] = "Database error: Could not update doctor.";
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
        <span class="text-blue-600">Edit Profile</span>
    </div>

    <!-- Edit Form Card -->
    <div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="p-8 border-b border-gray-50 flex items-center justify-between bg-gray-50/50">
            <div>
                <h3 class="text-xl font-bold text-gray-800">Edit Doctor Details</h3>
                <p class="text-xs text-gray-500 mt-1">Modify the specialist profile information below.</p>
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
                    <label class="block text-sm font-bold text-gray-700 ml-1">Doctor Full Name <span class="text-red-500">*</span></label>
                    <div class="px-4 py-3 bg-gray-50 border border-gray-100 rounded-2xl focus-within:ring-2 focus-within:ring-blue-500 transition-all">
                        <input type="text" name="name" value="<?php echo htmlspecialchars($doctor['name']); ?>" required placeholder="Dr. Alok Mehta" 
                               class="w-full bg-transparent border-none focus:outline-none text-sm text-gray-800 placeholder:text-gray-400">
                    </div>
                </div>

                <!-- Specialization -->
                <div class="space-y-2">
                    <label class="block text-sm font-bold text-gray-700 ml-1">Specialization <span class="text-red-500">*</span></label>
                    <select name="specialization" required 
                            class="w-full px-4 py-3 bg-gray-50 border border-gray-100 rounded-2xl focus:ring-2 focus:ring-blue-500 focus:outline-none text-sm text-gray-800 appearance-none transition-all">
                        <option value="">Select Specialization</option>
                        <?php 
                        $specs = ['Cardiology', 'Pediatrics', 'Orthopedics', 'Neurology', 'Dermatology', 'General Physician', 'Gastroenterology', 'Gynecology'];
                        foreach ($specs as $spec) {
                            $selected = ($doctor['specialization'] == $spec) ? 'selected' : '';
                            echo "<option value='$spec' $selected>$spec</option>";
                        }
                        ?>
                    </select>
                </div>

                <!-- Phone -->
                <div class="space-y-2">
                    <label class="block text-sm font-bold text-gray-700 ml-1">Phone Number <span class="text-red-500">*</span></label>
                    <div class="px-4 py-3 bg-gray-50 border border-gray-100 rounded-2xl focus-within:ring-2 focus-within:ring-blue-500 transition-all">
                        <input type="tel" name="phone" value="<?php echo htmlspecialchars($doctor['phone']); ?>" required placeholder="e.g. 9876543210" 
                               class="w-full bg-transparent border-none focus:outline-none text-sm text-gray-800 placeholder:text-gray-400">
                    </div>
                </div>

                <!-- Email -->
                <div class="space-y-2">
                    <label class="block text-sm font-bold text-gray-700 ml-1">Email Address</label>
                    <div class="px-4 py-3 bg-gray-50 border border-gray-100 rounded-2xl focus-within:ring-2 focus-within:ring-blue-500 transition-all">
                        <input type="email" name="email" value="<?php echo htmlspecialchars($doctor['email']); ?>" placeholder="alok@hospital.com" 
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
                    $selected_days = explode(", ", $doctor['available_days']);
                    foreach ($days as $day): 
                    ?>
                    <label class="flex items-center px-4 py-2 bg-gray-50 border border-gray-100 rounded-xl cursor-pointer hover:bg-blue-50 hover:border-blue-200 transition-all">
                        <input type="checkbox" name="days[]" value="<?php echo $day; ?>" <?php if(in_array($day, $selected_days)) echo 'checked'; ?> class="w-4 h-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500 mr-2">
                        <span class="text-sm font-medium text-gray-600"><?php echo $day; ?></span>
                    </label>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="flex items-center justify-end space-x-4 pt-4">
                <a href="index.php" class="px-8 py-3 bg-gray-100 text-gray-600 rounded-2xl text-sm font-bold hover:bg-gray-200 transition-all">Cancel</a>
                <button type="submit" name="update_doctor" class="px-8 py-3 bg-yellow-500 text-white rounded-2xl text-sm font-bold hover:bg-yellow-600 transition-all shadow-lg shadow-yellow-100">
                    Update Details
                </button>
            </div>
        </form>
    </div>
</div>

<?php include '../../includes/footer.php'; ?>
