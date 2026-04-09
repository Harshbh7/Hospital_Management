<?php
require_once '../../config/db.php';

// Pagination logic
$limit = 10;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$start = ($page - 1) * $limit;

// Fetch patients with pagination
$sql = "SELECT * FROM patients ORDER BY created_at DESC LIMIT ?, ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ii", $start, $limit);
$stmt->execute();
$patients = $stmt->get_result();

// Get total count for pagination
$total_rows = $conn->query("SELECT COUNT(*) as count FROM patients")->fetch_assoc()['count'];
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
            <input type="text" id="liveSearch" placeholder="Search patients by name, phone or email..." 
                   class="w-full pl-10 pr-4 py-2 border border-gray-100 rounded-xl focus:ring-2 focus:ring-blue-500 focus:outline-none bg-gray-50 text-sm transition-all duration-200">
        </div>
        <a href="create.php" class="w-full md:w-auto px-6 py-2.5 bg-blue-600 text-white rounded-xl text-sm font-semibold flex items-center justify-center hover:bg-blue-700 transition-all shadow-lg shadow-blue-100">
            <i class="bi bi-plus-lg mr-2 font-bold"></i>
            Add New Patient
        </a>
    </div>

    <!-- Patients Table -->
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="overflow-x-auto">
            <table id="dataTable" class="w-full text-left">
                <thead>
                    <tr class="bg-gray-50 text-gray-500 text-[10px] uppercase font-bold tracking-wider">
                        <th class="px-6 py-4">ID</th>
                        <th class="px-6 py-4">Patient Name</th>
                        <th class="px-6 py-4">Age/Gender</th>
                        <th class="px-6 py-4">Contact Detail</th>
                        <th class="px-6 py-4">Blood Group</th>
                        <th class="px-6 py-4 text-center">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    <?php if ($patients->num_rows > 0): ?>
                        <?php while($row = $patients->fetch_assoc()): ?>
                        <tr class="hover:bg-gray-50 transition-colors">
                            <td class="px-6 py-4 text-xs font-bold text-gray-400">#<?php echo $row['id']; ?></td>
                            <td class="px-6 py-4">
                                <div class="flex items-center">
                                    <div class="w-10 h-10 rounded-full bg-blue-50 flex items-center justify-center text-blue-600 font-bold mr-3">
                                        <?php echo strtoupper(substr($row['name'], 0, 1)); ?>
                                    </div>
                                    <span class="text-sm font-semibold text-gray-800"><?php echo htmlspecialchars($row['name']); ?></span>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex flex-col">
                                    <span class="text-sm text-gray-700 font-medium"><?php echo $row['age']; ?> Years</span>
                                    <span class="text-xs text-gray-400"><?php echo $row['gender']; ?></span>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex flex-col text-xs">
                                    <span class="text-gray-700 font-medium mb-1"><i class="bi bi-telephone-fill mr-1 text-blue-500"></i> <?php echo $row['phone']; ?></span>
                                    <span class="text-gray-400"><i class="bi bi-envelope-fill mr-1 text-gray-300"></i> <?php echo htmlspecialchars($row['email']); ?></span>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <span class="px-3 py-1 rounded-full bg-red-50 text-red-600 text-[10px] font-bold border border-red-100">
                                    <?php echo $row['blood_group']; ?>
                                </span>
                            </td>
                            <td class="px-6 py-4 text-center">
                                <div class="flex items-center justify-center space-x-2">
                                    <a href="edit.php?id=<?php echo $row['id']; ?>" class="p-2 bg-yellow-50 text-yellow-600 rounded-lg hover:bg-yellow-100 transition-colors" title="Edit">
                                        <i class="bi bi-pencil-square"></i>
                                    </a>
                                    <button onclick="deleteRecord(<?php echo $row['id']; ?>, 'patients')" class="p-2 bg-red-50 text-red-600 rounded-lg hover:bg-red-100 transition-colors" title="Delete">
                                        <i class="bi bi-trash-fill"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6" class="px-6 py-12 text-center text-gray-400">
                                <i class="bi bi-people text-4xl mb-4 block"></i>
                                <span class="text-sm">No patients found. Click "Add New Patient" to register one.</span>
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
