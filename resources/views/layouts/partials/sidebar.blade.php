<!-- Sidebar -->
<aside class="sidebar glass-card" id="sidebar"
    style="width: var(--sidebar-width); position: fixed; height: 100vh; z-index: 1000;">
    <!-- Logo -->
    <div class="sidebar-header d-flex align-items-center justify-content-between p-4">
        <a href="{{ url('/') }}" class="d-flex align-items-center text-decoration-none">
            <div class="logo-icon bg-gradient-primary rounded-circle d-flex align-items-center justify-content-center"
                style="width: 40px; height: 40px;">
                <i class="fas fa-chart-line text-white"></i>
            </div>
            <div class="logo-text ms-3">
                <h4 class="fw-bold mb-0" style="color: var(--primary);">Fajar<span
                        style="color: var(--primary-dark);">Praksul</span></h4>
                <small class="text-muted" style="font-size: 11px;">Admin Dashboard</small>
            </div>
        </a>
        <button class="btn btn-link text-dark p-0" id="sidebarToggle">
            <i class="fas fa-bars"></i>
        </button>
    </div>

    <!-- User Profile -->
    <div class="user-profile px-4 py-3 border-top border-bottom">
        <div class="d-flex align-items-center">
            <div class="avatar me-3">
                <img src="https://ui-avatars.com/api/?name=Admin+Fajar&background=4361ee&color=fff&size=40&rounded=true"
                    alt="Admin" class="rounded-circle" width="40">
            </div>
            <div class="user-info">
                <h6 class="mb-0 fw-bold">Admin Fajar</h6>
                <small class="text-muted">Super Administrator</small>
            </div>
            <div class="status-indicator ms-auto">
                <span class="badge bg-success rounded-circle p-1" title="Online"></span>
            </div>
        </div>
    </div>

    <!-- Sidebar Menu -->
    <div class="sidebar-menu p-3" style="height: calc(100vh - 180px); overflow-y: auto;">
        <ul class="nav flex-column">
            <!-- Dashboard -->
            <li class="nav-item mb-2 @if (Request::is('/') || Request::is('dashboard')) active @endif">
                <a href="{{ url('/dashboard') }}" class="nav-link d-flex align-items-center py-3 px-3 rounded-3">
                    <div class="nav-icon">
                        <i class="fas fa-tachometer-alt"></i>
                    </div>
                    <span class="nav-text ms-3 fw-medium">Dashboard</span>
                </a>
            </li>

            <!-- Management Section -->
            <li class="nav-item mb-2 @if (Request::is('pelanggan*')) active @endif">
                <a href="{{ route('pelanggan.index') }}" class="nav-link d-flex align-items-center py-3 px-3 rounded-3">
                    <div class="nav-icon">
                        <i class="fas fa-users"></i>
                    </div>
                    <span class="nav-text ms-3 fw-medium">Pelanggan</span>
                </a>
            </li>
            <li class="nav-item mb-2 @if (Request::is('produk*')) active @endif">
                <a href="{{ route('produk.index') }}" class="nav-link d-flex align-items-center py-3 px-3 rounded-3">
                    <div class="nav-icon">
                        <i class="fas fa-box"></i>
                    </div>
                    <span class="nav-text ms-3 fw-medium">Produk</span>
                </a>
            </li>
            <li class="nav-item mb-2">
                <a class="nav-link d-flex align-items-center py-3 px-3 rounded-3" data-bs-toggle="collapse"
                    href="#managementMenu">
                    <div class="nav-icon">
                        <i class="fas fa-users-cog"></i>
                    </div>
                    <span class="nav-text ms-3 fw-medium">Management</span>
                    <i class="fas fa-chevron-down ms-auto"></i>
                </a>
                <div class="collapse @if (Request::is('users*') || Request::is('roles*')) show @endif" id="managementMenu">
                    <ul class="nav flex-column ms-4 mt-2">
                        <li class="nav-item mb-1 @if (Request::is('users*')) active @endif">
                            <a href="#" class="nav-link d-flex align-items-center py-2 px-3 rounded-3">
                                <i class="fas fa-user-friends me-2" style="font-size: 14px;"></i>
                                <span>Users</span>
                                <span class="badge bg-primary ms-auto">25</span>
                            </a>
                        </li>
                        <li class="nav-item mb-1">
                            <a href="#" class="nav-link d-flex align-items-center py-2 px-3 rounded-3">
                                <i class="fas fa-user-tag me-2" style="font-size: 14px;"></i>
                                <span>Roles</span>
                            </a>
                        </li>
                        <li class="nav-item mb-1">
                            <a href="#" class="nav-link d-flex align-items-center py-2 px-3 rounded-3">
                                <i class="fas fa-shield-alt me-2" style="font-size: 14px;"></i>
                                <span>Permissions</span>
                            </a>
                        </li>
                    </ul>
                </div>
            </li>

            <!-- Products -->
            <li class="nav-item mb-2 @if (Request::is('products*')) active @endif">
                <a href="#" class="nav-link d-flex align-items-center py-3 px-3 rounded-3">
                    <div class="nav-icon">
                        <i class="fas fa-boxes"></i>
                    </div>
                    <span class="nav-text ms-3 fw-medium">Products</span>
                    <span class="badge bg-warning ms-auto">15</span>
                </a>
            </li>

            <!-- Orders -->
            <li class="nav-item mb-2 @if (Request::is('orders*')) active @endif">
                <a href="#" class="nav-link d-flex align-items-center py-3 px-3 rounded-3">
                    <div class="nav-icon">
                        <i class="fas fa-shopping-cart"></i>
                    </div>
                    <span class="nav-text ms-3 fw-medium">Orders</span>
                    <span class="badge bg-success ms-auto">48</span>
                </a>
            </li>

            <!-- Analytics -->
            <li class="nav-item mb-2 @if (Request::is('analytics*')) active @endif">
                <a href="#" class="nav-link d-flex align-items-center py-3 px-3 rounded-3">
                    <div class="nav-icon">
                        <i class="fas fa-chart-bar"></i>
                    </div>
                    <span class="nav-text ms-3 fw-medium">Analytics</span>
                </a>
            </li>

            <!-- Reports -->
            <li class="nav-item mb-2 @if (Request::is('reports*')) active @endif">
                <a href="#" class="nav-link d-flex align-items-center py-3 px-3 rounded-3">
                    <div class="nav-icon">
                        <i class="fas fa-file-alt"></i>
                    </div>
                    <span class="nav-text ms-3 fw-medium">Reports</span>
                </a>
            </li>

            <!-- Settings -->
            <li class="nav-item mb-2 @if (Request::is('settings*')) active @endif">
                <a href="#" class="nav-link d-flex align-items-center py-3 px-3 rounded-3">
                    <div class="nav-icon">
                        <i class="fas fa-cog"></i>
                    </div>
                    <span class="nav-text ms-3 fw-medium">Settings</span>
                </a>
            </li>

            <!-- Divider -->
            <li class="nav-item my-4">
                <hr class="border opacity-50">
            </li>

            <!-- Quick Links -->
            <li class="nav-item mb-2">
                <a href="#" class="nav-link d-flex align-items-center py-2 px-3 rounded-3">
                    <div class="nav-icon">
                        <i class="fas fa-question-circle"></i>
                    </div>
                    <span class="nav-text ms-3 fw-medium">Help Center</span>
                </a>
            </li>

            <li class="nav-item">
                <a href="#" class="nav-link d-flex align-items-center py-2 px-3 rounded-3">
                    <div class="nav-icon">
                        <i class="fas fa-sign-out-alt"></i>
                    </div>
                    <span class="nav-text ms-3 fw-medium">Logout</span>
                </a>
            </li>
        </ul>
    </div>

    <!-- Sidebar Footer -->
    <div class="sidebar-footer p-3 border-top">
        <div class="d-flex align-items-center">
            <div class="form-check form-switch">
                <input class="form-check-input" type="checkbox" id="darkModeToggle">
                <label class="form-check-label" for="darkModeToggle">
                    <small><i class="fas fa-moon me-1"></i> Dark Mode</small>
                </label>
            </div>
            <small class="ms-auto text-muted">v1.0.0</small>
        </div>
    </div>
</aside>
