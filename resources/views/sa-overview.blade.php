<style>
    .arrow {
        position: absolute;
        top: calc(50% - 15px);
        right: 60px;
        transform: rotate(-90deg);
        cursor: pointer;
    }
    
    .arrow span {
        display: block;
        width: 1.5vw;
        height: 1.5vw;
        border-bottom: 5px solid gray;
        border-right: 5px solid gray;
        transform: rotate(45deg);
        margin: -10px;
        animation: animate 2s infinite;
    }
    
    .arrow span:nth-child(2) {
        animation-delay: -0.2s;
    }
    
    .arrow span:nth-child(3) {
        animation-delay: -0.4s;
    }
    
    @keyframes animate {
        0% {
            opacity: 0;
            transform: rotate(45deg) translate(-20px, -20px);
        }
        50% {
            opacity: 1;
        }
        100% {
            opacity: 0;
            transform: rotate(45deg) translate(20px, 20px);
        }
    }
</style>

<div class="container mt-4">
    <!-- Welcome Section -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card shadow-sm border-0">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <h4 class="fw-bold">Welcome, {{ auth()->user()->name }}!</h4>
                        <p class="text-muted mb-0">Here's an overview of the LMS.</p>
                    </div>
                    <i class="fas fa-user-shield fa-3x text-secondary"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Stats Overview -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card shadow-sm border-0">
                <div class="card-body d-flex align-items-center">
                    <i class="fas fa-users fa-3x text-primary me-3"></i>
                    <div>
                        <h5 class="fw-bold">{{ $totalUsers }}</h5>
                        <p class="mb-0 text-muted">Total Users</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card shadow-sm border-0">
                <div class="card-body d-flex align-items-center">
                    <i class="fas fa-user-graduate fa-3x text-success me-3"></i>
                    <div>
                        <h5 class="fw-bold">{{ $totalStudents }}</h5>
                        <p class="mb-0 text-muted">Total Students</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card shadow-sm border-0">
                <div class="card-body d-flex align-items-center">
                    <i class="fas fa-chalkboard-teacher fa-3x text-warning me-3"></i>
                    <div>
                        <h5 class="fw-bold">{{ $totalMasters }}</h5>
                        <p class="mb-0 text-muted">Total Masters</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card shadow-sm border-0">
                <div class="card-body d-flex align-items-center">
                    <i class="fas fa-clock fa-3x text-danger me-3"></i>
                    <div>
                        <h5 class="fw-bold">{{ $pendingApprovals }}</h5>
                        <p class="mb-0 text-muted">Pending Approvals</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Management Sections -->
    <div class="row">
        <!-- Manage Users -->
        <div class="col-md-6 mb-4 position-relative">
            <div class="card shadow-sm border-0 fade-out">
                <div class="card-body">
                    <h5 class="fw-bold mt-3">User Management</h5>
                    <p class="text-muted">Manage all system users.</p>
                </div>
                <!-- Animated Arrow -->
                <div class="arrow">
                    <span></span>
                    <span></span>
                    <span></span>
                </div>
            </div>
        </div>

        <div class="col-md-6 mb-4">
            <a href="{{ route('users', ['list']) }}" class="btn btn-primary w-100 h-100 d-flex justify-content-center align-items-center shadow-sm" style="min-height: 100px;">
                <h5 class="mb-0">View All Users</h5>
            </a>
        </div>

        <!-- Pending Approvals -->
        <div class="col-md-6 mb-4 position-relative">
            <div class="card shadow-sm border-0 fade-out">
                <div class="card-body">
                    <h5 class="fw-bold mt-3">Pending Approvals</h5>
                    <p class="text-muted">Approve or reject pending class admissions.</p>
                </div>
                <!-- Animated Arrow -->
                <div class="arrow">
                    <span></span>
                    <span></span>
                    <span></span>
                </div>
            </div>
        </div>

        <div class="col-md-6 mb-4">
            <a href="{{ route('classes', ['admissions']) }}" class="btn btn-warning w-100 h-100 d-flex justify-content-center align-items-center shadow-sm" style="min-height: 100px;">
                <h5 class="mb-0">Manage Approvals</h5>
            </a>
        </div>
    </div>
</div>