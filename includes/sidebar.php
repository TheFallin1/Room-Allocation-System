<?php
$currentPage = basename($_SERVER['PHP_SELF']);
?>
<aside class="sidebar">
    <div class="sidebar-brand">
        <i class="ph-fill ph-buildings"></i>
        <span>Room Allocation Portal</span>
    </div>
    
    <nav class="sidebar-nav">
        <ul>
            <li>
                <a href="/pages/dashboard.php" class="<?= $currentPage === 'dashboard.php' ? 'active' : '' ?>">
                    <i class="ph ph-squares-four"></i>
                    <span>My Dashboard</span>
                </a>
            </li>
            <li>
                <a href="/pages/rooms.php" class="<?= $currentPage === 'rooms.php' ? 'active' : '' ?>">
                    <i class="ph ph-door-open"></i>
                    <span>Available Rooms</span>
                </a>
            </li>
            <li>
                <a href="/pages/my_room.php" class="<?= $currentPage === 'my_room.php' ? 'active' : '' ?>">
                    <i class="ph ph-bed"></i>
                    <span>My Allocation</span>
                </a>
            </li>
        </ul>
    </nav>
    
    <div class="sidebar-footer">
        <a href="/auth/logout.php" class="logout-btn">
            <i class="ph ph-sign-out"></i>
            <span>Log Out</span>
        </a>
    </div>
</aside>
