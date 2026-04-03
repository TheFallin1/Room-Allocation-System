<?php
require_once __DIR__ . '/../includes/api.php';
require_once __DIR__ . '/../config/config.php';
requireLogin();

$student = $_SESSION['student_data'] ?? null;
if (!$student) { header("Location: /auth/logout.php"); exit; }

$successMsg = isset($_GET['success']) ? "Your room was booked successfully!" : "";

// Fetch allocation
$allocRes = supabase_request("allocations?student_id=eq.{$student['id']}&select=id,date_allocated,rooms(*)");
$allocation = isset($allocRes['data'][0]) ? $allocRes['data'][0] : null;

include __DIR__ . '/../includes/header.php';
?>

<?php if ($successMsg): ?>
    <div class="alert alert-success"><?= htmlspecialchars($successMsg) ?></div>
<?php endif; ?>

<div class="page-grid">
    <?php if ($allocation): ?>
        <?php $room = $allocation['rooms']; ?>
        <div class="card" style="grid-column: span 2; border-top: 4px solid var(--accent-color);">
            <div style="display: flex; justify-content: space-between; align-items: flex-start; flex-wrap: wrap; gap: 20px;">
                <div>
                    <h2 class="card-title" style="margin-bottom: 8px;">Allocation Boarding Pass</h2>
                    <p style="color: var(--text-muted);">Please present this confirmation to the hostel porter upon arrival.</p>
                </div>
                <div class="badge badge-green" style="font-size: 14px; padding: 8px 16px;">
                    <i class="ph ph-check-circle" style="margin-right: 6px;"></i> Active Allocation
                </div>
            </div>
            
            <hr style="border: none; border-top: 1px dashed var(--border-color); margin: 32px 0;">
            
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 32px;">
                <div>
                    <p style="font-size: 13px; color: var(--text-muted); text-transform: uppercase; letter-spacing: 0.05em;">Student</p>
                    <p style="font-size: 18px; font-weight: 600; color: var(--text-dark); margin-top: 4px;"><?= htmlspecialchars($student['name']) ?></p>
                    <p style="font-size: 14px; color: var(--text-muted); margin-top: 2px;"><?= htmlspecialchars($student['matric_number']) ?></p>
                </div>
                
                <div>
                    <p style="font-size: 13px; color: var(--text-muted); text-transform: uppercase; letter-spacing: 0.05em;">Room Number</p>
                    <p style="font-size: 32px; font-weight: 700; color: var(--accent-color); margin-top: 2px;"><?= htmlspecialchars($room['room_number']) ?></p>
                </div>
                
                <div>
                    <p style="font-size: 13px; color: var(--text-muted); text-transform: uppercase; letter-spacing: 0.05em;">Booking Date</p>
                    <p style="font-size: 16px; font-weight: 500; color: var(--text-dark); margin-top: 4px;"><?= date('F j, Y, g:i a', strtotime($allocation['date_allocated'])) ?></p>
                </div>
                
                <div>
                    <p style="font-size: 13px; color: var(--text-muted); text-transform: uppercase; letter-spacing: 0.05em;">Room Type</p>
                    <p style="font-size: 16px; font-weight: 500; color: var(--text-dark); margin-top: 4px;"><?= htmlspecialchars($room['gender']) ?> Wing</p>
                </div>
            </div>
            
            <div style="margin-top: 40px; text-align: right;">
                <button onclick="window.print()" class="btn" style="border: 1px solid var(--border-color); color: var(--text-dark);"><i class="ph ph-printer"></i> Print Receipt</button>
            </div>
        </div>
    <?php else: ?>
        <div class="card" style="grid-column: span 2; text-align: center; padding: 60px;">
            <i class="ph-fill ph-file-dashed" style="font-size: 64px; color: var(--border-color); margin-bottom: 20px;"></i>
            <h2>No Allocation Found</h2>
            <p style="color: var(--text-muted); margin-top: 10px; margin-bottom: 24px;">You have not been assigned to a room yet.</p>
            <a href="/pages/rooms.php" class="btn btn-primary">Browse & Apply <i class="ph ph-arrow-right"></i></a>
        </div>
    <?php endif; ?>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
