<?php
require_once __DIR__ . '/../includes/api.php';
require_once __DIR__ . '/../config/config.php';
requireLogin();

$student = $_SESSION['student_data'] ?? null;
if (!$student) { header("Location: /auth/logout.php"); exit; }

$message = ''; $err_type = 'success';

// Handle booking logic
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'book') {
    $roomId = $_POST['room_id'];
    
    // Double check if student has allocation
    $chk = supabase_request("allocations?student_id=eq.{$student['id']}");
    if (!empty($chk['data'])) {
        $message = "You already have a room allocated.";
        $err_type = "error";
    } else {
        // Fetch room to verify space
        $roomRes = supabase_request("rooms?id=eq.{$roomId}&select=*");
        if (isset($roomRes['data'][0])) {
            $room = $roomRes['data'][0];
            if ((int)$room['occupied_space'] < (int)$room['capacity']) {
                if ($room['gender'] === 'Any' || strtolower($room['gender']) === strtolower($student['gender'])) {
                    $allocData = [
                        'student_id' => $student['id'],
                        'room_id' => $room['id']
                    ];
                    $res = supabase_request('allocations', 'POST', $allocData);
                    if ($res['status'] >= 200 && $res['status'] < 300) {
                        // Update Room
                        $newOcc = (int)$room['occupied_space'] + 1;
                        supabase_request("rooms?id=eq.{$room['id']}", 'PATCH', ['occupied_space' => $newOcc]);
                        $message = "Room booked successfully!";
                        // Redirect to prevent resubmission
                        header("Location: /pages/my_room.php?success=1");
                        exit();
                    } else {
                        $message = "Error booking room.";
                        $err_type = "error";
                    }
                } else {
                    $message = "Gender restriction mismatch.";
                    $err_type = "error";
                }
            } else {
                $message = "This room is already full.";
                $err_type = "error";
            }
        }
    }
}

// Fetch all rooms
$roomsRes = supabase_request("rooms?order=room_number.asc");
$rooms = (isset($roomsRes['data']) && is_array($roomsRes['data'])) ? $roomsRes['data'] : [];

// Check if already allocated
$allocRes = supabase_request("allocations?student_id=eq.{$student['id']}");
$hasAllocation = !empty($allocRes['data']);

include __DIR__ . '/../includes/header.php';
?>

<?php if ($message): ?>
    <div class="alert alert-<?= $err_type ?>"><?= htmlspecialchars($message) ?></div>
<?php endif; ?>

<?php if ($hasAllocation): ?>
    <div class="card" style="text-align: center; padding: 60px;">
        <i class="ph-fill ph-check-circle" style="font-size: 64px; color: var(--success-color); margin-bottom: 20px;"></i>
        <h2>You are already allocated!</h2>
        <p style="color: var(--text-muted); margin-top: 10px; margin-bottom: 24px;">You cannot book multiple rooms. Please check your allocation details.</p>
        <a href="/pages/my_room.php" class="btn btn-primary">View My Room Details</a>
    </div>
<?php else: ?>
    <!-- Rooms List Table -->
    <div class="table-container">
        <div class="table-header">
            <div class="table-header-title">
                <h2>Browse Available Rooms</h2>
                <span class="badge badge-blue">Matching criteria</span>
            </div>
            <div class="search-wrapper">
                <i class="ph ph-magnifying-glass"></i>
                <input type="text" id="roomSearch" class="search-input" placeholder="Search rooms...">
            </div>
        </div>
        <div style="overflow-x: auto;">
            <table>
                <thead>
                    <tr>
                        <th>Room No</th>
                        <th>Type</th>
                        <th>Occupancy</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody id="roomsTableBody">
                    <?php 
                        $availableCount = 0;
                        if (count($rooms) > 0): 
                            foreach($rooms as $room): 
                                // Filter by gender
                                if ($room['gender'] !== 'Any' && strtolower($room['gender']) !== strtolower($student['gender'])) {
                                    continue;
                                }
                                $availableCount++;
                                $cap = (int)$room['capacity'];
                                $occ = (int)$room['occupied_space'];
                                $pct = $cap > 0 ? ($occ / $cap) * 100 : 0;
                                
                                $isFull = $pct >= 100;
                    ?>
                            <tr>
                                <td><strong><?= htmlspecialchars($room['room_number']) ?></strong></td>
                                <td><?= htmlspecialchars($room['gender']) ?> Room</td>
                                <td>
                                    <?= $occ ?> / <?= $cap ?> spaces filled
                                    <div class="progress-container">
                                        <div class="progress-bar" style="width: <?= $pct ?>%; background-color: <?= $isFull ? 'var(--danger-color)' : 'var(--accent-color)' ?>;"></div>
                                    </div>
                                </td>
                                <td>
                                    <?php if ($isFull): ?>
                                        <button class="btn" disabled style="background:#F1F5F9; color:var(--text-muted); cursor:not-allowed;">Full</button>
                                    <?php else: ?>
                                        <form method="POST" action="rooms.php" onsubmit="return confirm('Are you sure you want to book Room <?= htmlspecialchars($room['room_number']) ?>? You cannot change this later.');">
                                            <input type="hidden" name="action" value="book">
                                            <input type="hidden" name="room_id" value="<?= htmlspecialchars($room['id']) ?>">
                                            <button type="submit" class="btn btn-primary" style="padding: 8px 16px; font-size: 12px;">Book Room</button>
                                        </form>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                    
                    <?php if ($availableCount === 0): ?>
                        <tr><td colspan="4" style="text-align:center; padding: 40px;">No available rooms match your profile right now.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
<?php endif; ?>

<?php include __DIR__ . '/../includes/footer.php'; ?>
