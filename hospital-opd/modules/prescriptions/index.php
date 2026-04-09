<?php
require_once '../../config/db.php';

// Pagination logic
$limit = 10;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$start = ($page - 1) * $limit;

// Fetch prescriptions with joint details
$sql = "SELECT pr.*, p.name as patient_name, d.name as doctor_name 
        FROM prescriptions pr
        JOIN patients p ON pr.patient_id = p.id
        JOIN doctors d ON pr.doctor_id = d.id
        ORDER BY pr.prescribed_date DESC, pr.created_at DESC 
        LIMIT ?, ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ii", $start, $limit);
$stmt->execute();
$prescriptions = $stmt->get_result();

// Get total count for pagination
$total_rows = $conn->query("SELECT COUNT(*) as count FROM prescriptions")->fetch_assoc()['count'];
$total_pages = ceil($total_rows / $limit);

include '../../includes/header.php';
include '../../includes/navbar.php';
?>

<div class="flex flex-col space-y-6">
    <!-- Page Actions -->
    <div class="flex flex-col md:flex-row justify-between items-center bg-white p-6 rounded-2xl shadow-sm border border-gray-100 gap-4">
        <div class="relative w-full md:w-96">
            <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-gray-400">
                <i class="bi bi-search"></i>
            </span>
            <input type="text" id="liveSearch" placeholder="Search prescriptions by patient or doctor..." 
                   class="w-full pl-10 pr-4 py-2 border border-gray-100 rounded-xl focus:ring-2 focus:ring-blue-500 focus:outline-none bg-gray-50 text-sm transition-all duration-200">
        </div>
        <a href="create.php" class="w-full md:w-auto px-6 py-2.5 bg-blue-600 text-white rounded-xl text-sm font-semibold flex items-center justify-center hover:bg-blue-700 transition-all shadow-lg shadow-blue-100">
            <i class="bi bi-file-earmark-plus mr-2 font-bold"></i>
            Add Prescription
        </a>
    </div>

    <!-- Prescriptions Table -->
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="overflow-x-auto">
            <table id="dataTable" class="w-full text-left">
                <thead>
                    <tr class="bg-gray-50 text-gray-500 text-[10px] uppercase font-bold tracking-wider">
                        <th class="px-6 py-4">ID</th>
                        <th class="px-6 py-4">Patient</th>
                        <th class="px-6 py-4">Doctor</th>
                        <th class="px-6 py-4">Diagnosis</th>
                        <th class="px-6 py-4">Date</th>
                        <th class="px-6 py-4 text-center">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    <?php if ($prescriptions->num_rows > 0): ?>
                        <?php while($row = $prescriptions->fetch_assoc()): ?>
                        <tr class="hover:bg-gray-50 transition-colors">
                            <td class="px-6 py-4 text-xs font-bold text-gray-400">#<?php echo $row['id']; ?></td>
                            <td class="px-6 py-4">
                                <span class="text-sm font-semibold text-gray-800"><?php echo htmlspecialchars($row['patient_name']); ?></span>
                            </td>
                            <td class="px-6 py-4">
                                <span class="text-sm font-medium text-blue-600"><?php echo htmlspecialchars($row['doctor_name']); ?></span>
                            </td>
                            <td class="px-6 py-4">
                                <p class="text-xs text-gray-600 font-medium truncate max-w-xs"><?php echo htmlspecialchars($row['diagnosis']); ?></p>
                            </td>
                            <td class="px-6 py-4">
                                <span class="text-sm font-bold text-gray-700"><?php echo date('d M, Y', strtotime($row['prescribed_date'])); ?></span>
                            </td>
                            <td class="px-6 py-4 text-center">
                                <div class="flex items-center justify-center space-x-2">
                                    <a href="edit.php?id=<?php echo $row['id']; ?>" class="p-2 bg-yellow-50 text-yellow-600 rounded-lg hover:bg-yellow-100 transition-colors" title="Edit">
                                        <i class="bi bi-pencil-square"></i>
                                    </a>
                                    <button onclick="deleteRecord(<?php echo $row['id']; ?>, 'prescriptions')" class="p-2 bg-red-50 text-red-600 rounded-lg hover:bg-red-100 transition-colors" title="Delete">
                                        <i class="bi bi-trash-fill"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6" class="px-6 py-12 text-center text-gray-400">
                                <i class="bi bi-file-earmark-medical text-4xl mb-4 block"></i>
                                <span class="text-sm">No prescriptions found. Add one for an appointment.</span>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <?php if ($total_pages > 1): ?>
        <div class="px-6 py-4 bg-gray-50 border-t border-gray-100 flex items-center justify-between">
            <span class="text-xs font-semibold text-gray-500">
                Page <?php echo $page; ?> of <?php echo $total_pages; ?>
            </span>
            <div class="flex space-x-2">
                <a href="<?php echo ($page > 1) ? '?page='.($page-1) : '#'; ?>" 
                   class="<?php echo ($page <= 1) ? 'opacity-50 pointer-events-none' : ''; ?> px-3 py-1 bg-white border border-gray-200 rounded-lg text-xs font-bold text-gray-600 hover:bg-gray-100 transition-all">Previous</a>
                
                <a href="<?php echo ($page < $total_pages) ? '?page='.($page+1) : '#'; ?>" 
                   class="<?php echo ($page >= $total_pages) ? 'opacity-50 pointer-events-none' : ''; ?> px-3 py-1 bg-blue-600 text-white rounded-lg text-xs font-bold hover:bg-blue-700 transition-all">Next</a>
            </div>
        </div>
        <?php endif; ?>
    </div>
</div>

<?php include '../../includes/footer.php'; ?>
