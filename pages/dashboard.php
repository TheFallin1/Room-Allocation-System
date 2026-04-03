<?php
require_once __DIR__ . '/../includes/api.php';
require_once __DIR__ . '/../config/config.php';
requireLogin();

$student = $_SESSION['student_data'] ?? null;
if (!$student) { header("Location: /auth/logout.php"); exit; }

// Check allocation status
$allocRes = supabase_request("allocations?student_id=eq.{$student['id']}&select=*,rooms(room_number)");
$allocation = isset($allocRes['data'][0]) ? $allocRes['data'][0] : null;

include __DIR__ . '/../includes/header.php';
?>

<div class="page-grid">
    <div class="card" style="grid-column: span 2;">
        <div style="display: flex; align-items: center; gap: 20px; margin-bottom: 24px;">
            <div class="avatar" style="width: 64px; height: 64px; font-size: 24px; background: var(--primary-color);">
                <?= strtoupper(substr($student['name'], 0, 1)) ?>
            </div>
            <div>
                <h2 style="font-size: 24px; color: var(--text-dark); margin-bottom: 4px;">Welcome back, <?= htmlspecialchars($student['name']) ?>!</h2>
                <p style="color: var(--text-muted);"><?= htmlspecialchars($student['matric_number']) ?> &bull; <?= htmlspecialchars($student['level']) ?> &bull; <?= htmlspecialchars($student['gender']) ?></p>
            </div>
        </div>
    </div>
</div>

<div class="stats-grid">
    <div class="stat-card" style="background: <?= $allocation ? 'var(--success-light)' : '#FEF3C7' ?>; border: 1px solid <?= $allocation ? '#A7F3D0' : '#FDE68A' ?>;">
        <div class="stat-icon" style="background: <?= $allocation ? 'var(--success-color)' : '#F59E0B' ?>; color: white;">
            <i class="ph-fill <?= $allocation ? 'ph-check-circle' : 'ph-clock' ?>"></i>
        </div>
        <div class="stat-details">
            <h3 style="color: var(--text-dark);">Hostel Status</h3>
            <p style="color: var(--text-dark); font-size: 20px;">
                <?= $allocation ? 'Allocated Successfully' : 'Pending Application' ?>
            </p>
        </div>
    </div>
    
    <?php if ($allocation): ?>
    <div class="stat-card">
        <div class="stat-icon bg-blue">
            <i class="ph-fill ph-door"></i>
        </div>
        <div class="stat-details">
            <h3>Your Room</h3>
            <p><?= htmlspecialchars($allocation['rooms']['room_number'] ?? 'N/A') ?></p>
        </div>
    </div>
    <?php endif; ?>
</div>

<div class="card">
    <h2 class="card-title">Next Steps</h2>
    <?php if ($allocation): ?>
        <p style="color: var(--text-muted); margin-bottom: 16px;">You have successfully secured a room. You can view your full allocation details and print your boarding pass from the "My Allocation" tab.</p>
        <a href="/pages/my_room.php" class="btn btn-primary">View Allocation Details <i class="ph ph-arrow-right"></i></a>
    <?php else: ?>
        <p style="color: var(--text-muted); margin-bottom: 16px;">You do not have a room allocated yet. Please browse the available rooms and apply to secure your space before they fill up.</p>
        <a href="/pages/rooms.php" class="btn btn-primary">Browse Available Rooms <i class="ph ph-arrow-right"></i></a>
    <?php endif; ?>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
