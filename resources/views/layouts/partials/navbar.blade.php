<!-- Navbar -->
<nav class="navbar navbar-expand-lg glass-card fixed-top" id="navbar"
     style="height: var(--navbar-height); margin-left: var(--sidebar-width); width: calc(100% - var(--sidebar-width)); z-index: 999; transition: all 0.3s ease;">
    <div class="container-fluid px-4">
        <!-- Left: Search & Menu Toggle -->
        <div class="d-flex align-items-center">
            <!-- Mobile Toggle -->
            <button class="btn btn-link text-dark d-lg-none me-3" id="mobileSidebarToggle">
                <i class="fas fa-bars fa-lg"></i>
            </button>

            <!-- Search -->
            <div class="search-box position-relative">
                <i class="fas fa-search position-absolute" style="left: 15px; top: 50%; transform: translateY(-50%); color: var(--gray);"></i>
                <input type="text" class="form-control ps-4" placeholder="Search..."
                       style="border-radius: 20px; border: 1px solid #e0e0e0; width: 300px; padding-left: 40px;">
            </div>
        </div>

        <!-- Right: Navbar Items -->
        <div class="d-flex align-items-center">
            <!-- Notifications -->
            <div class="dropdown me-3">
                <a href="#" class="nav-link dropdown-toggle" id="notificationsDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                    <i class="fas fa-bell fa-lg"></i>
                    <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" style="font-size: 10px;">
                        5
                    </span>
                </a>
                <div class="dropdown-menu dropdown-menu-end shadow-lg border-0" style="min-width: 320px;">
                    <div class="dropdown-header d-flex justify-content-between align-items-center">
                        <h6 class="mb-0">Notifications</h6>
                        <a href="#" class="text-primary small">Mark all read</a>
                    </div>
                    <div class="dropdown-divider"></div>
                    <div class="notification-list" style="max-height: 300px; overflow-y: auto;">
                        <!-- Notification Items -->
                        <a href="#" class="dropdown-item d-flex py-3">
                            <div class="notification-icon bg-primary rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px;">
                                <i class="fas fa-user-plus text-white"></i>
                            </div>
                            <div class="flex-grow-1">
                                <h6 class="mb-1">New User Registered</h6>
                                <p class="mb-0 text-muted small">John Doe joined the system</p>
                                <small class="text-muted">5 minutes ago</small>
                            </div>
                        </a>
                        <a href="#" class="dropdown-item d-flex py-3">
                            <div class="notification-icon bg-success rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px;">
                                <i class="fas fa-shopping-cart text-white"></i>
                            </div>
                            <div class="flex-grow-1">
                                <h6 class="mb-1">New Order Received</h6>
                                <p class="mb-0 text-muted small">Order #ORD-2023-0012</p>
                                <small class="text-muted">1 hour ago</small>
                            </div>
                        </a>
                        <a href="#" class="dropdown-item d-flex py-3">
                            <div class="notification-icon bg-warning rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px;">
                                <i class="fas fa-exclamation-triangle text-white"></i>
                            </div>
                            <div class="flex-grow-1">
                                <h6 class="mb-1">System Alert</h6>
                                <p class="mb-0 text-muted small">Server load is high</p>
                                <small class="text-muted">3 hours ago</small>
                            </div>
                        </a>
                    </div>
                    <div class="dropdown-divider"></div>
                    <a href="#" class="dropdown-item text-center text-primary">
                        <i class="fas fa-eye me-1"></i> View All Notifications
                    </a>
                </div>
            </div>

            <!-- Messages -->
            <div class="dropdown me-3">
                <a href="#" class="nav-link dropdown-toggle" id="messagesDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                    <i class="fas fa-envelope fa-lg"></i>
                    <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-primary" style="font-size: 10px;">
                        3
                    </span>
                </a>
                <div class="dropdown-menu dropdown-menu-end shadow-lg border-0" style="min-width: 300px;">
                    <div class="dropdown-header">
                        <h6 class="mb-0">Messages</h6>
                    </div>
                    <div class="dropdown-divider"></div>
                    <!-- Message Items -->
                    <a href="#" class="dropdown-item d-flex py-3">
                        <img src="https://ui-avatars.com/api/?name=Sarah+Smith&background=ff6b6b&color=fff&size=32"
                             alt="User" class="rounded-circle me-3" width="32">
                        <div class="flex-grow-1">
                            <h6 class="mb-1">Sarah Smith</h6>
                            <p class="mb-0 text-muted small">Can we schedule a meeting?</p>
                            <small class="text-muted">10:30 AM</small>
                        </div>
                    </a>
                    <a href="#" class="dropdown-item text-center text-primary">
                        <i class="fas fa-comments me-1"></i> View All Messages
                    </a>
                </div>
            </div>

            <!-- User Profile Dropdown -->
            <div class="dropdown">
                <a href="#" class="d-flex align-items-center text-decoration-none dropdown-toggle" id="userDropdown"
                   data-bs-toggle="dropdown" aria-expanded="false">
                    <img src="https://ui-avatars.com/api/?name=Admin+Fajar&background=4361ee&color=fff&size=32"
                         alt="User" class="rounded-circle me-2" width="32">
                    <div class="d-none d-md-block">
                        <h6 class="mb-0 fw-medium" style="font-size: 14px;">Admin Fajar</h6>
                        <small class="text-muted" style="font-size: 12px;">Super Admin</small>
                    </div>
                    <i class="fas fa-chevron-down ms-2"></i>
                </a>
                <div class="dropdown-menu dropdown-menu-end shadow-lg border-0" style="min-width: 220px;">
                    <div class="dropdown-header">
                        <h6 class="mb-0">Admin Fajar</h6>
                        <small class="text-muted">admin@fajarpraksul.com</small>
                    </div>
                    <div class="dropdown-divider"></div>
                    <a href="#" class="dropdown-item">
                        <i class="fas fa-user me-2"></i> My Profile
                    </a>
                    <a href="#" class="dropdown-item">
                        <i class="fas fa-cog me-2"></i> Settings
                    </a>
                    <a href="#" class="dropdown-item">
                        <i class="fas fa-question-circle me-2"></i> Help
                    </a>
                    <div class="dropdown-divider"></div>
                    <a href="#" class="dropdown-item text-danger">
                        <i class="fas fa-sign-out-alt me-2"></i> Logout
                    </a>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="dropdown ms-3">
                <button class="btn btn-primary rounded-circle d-flex align-items-center justify-content-center"
                        style="width: 40px; height: 40px;" data-bs-toggle="dropdown" aria-expanded="false">
                    <i class="fas fa-plus"></i>
                </button>
                <div class="dropdown-menu dropdown-menu-end shadow-lg border-0">
                    <a href="#" class="dropdown-item">
                        <i class="fas fa-user-plus me-2"></i> Add User
                    </a>
                    <a href="#" class="dropdown-item">
                        <i class="fas fa-box me-2"></i> Add Product
                    </a>
                    <a href="#" class="dropdown-item">
                        <i class="fas fa-file-invoice me-2"></i> Create Invoice
                    </a>
                    <a href="#" class="dropdown-item">
                        <i class="fas fa-chart-line me-2"></i> Generate Report
                    </a>
                </div>
            </div>
        </div>
    </div>
</nav>
