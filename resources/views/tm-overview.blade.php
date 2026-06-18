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

    .card-body i {
        font-size: 3rem;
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
                        <p class="text-muted mb-0">Here's your dashboard overview.</p>
                    </div>
                    <i class="fas fa-user-tie fa-3x text-secondary"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Stats Overview -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card shadow-sm border-0">
                <div class="card-body d-flex align-items-center">
                    <i class="fas fa-chalkboard-teacher fa-3x text-primary me-3"></i>
                    <div>
                        <h5 class="fw-bold">{{ $classes->count() }}</h5>
                        <p class="mb-0 text-muted">Total Classes</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card shadow-sm border-0">
                <div class="card-body d-flex align-items-center">
                    <i class="fas fa-users fa-3x text-success me-3"></i>
                    <div>
                        <h5 class="fw-bold">{{ $upcomingClasses->count() }}</h5>
                        <p class="mb-0 text-muted">Upcoming Classes</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card shadow-sm border-0">
                <div class="card-body d-flex align-items-center">
                    <i class="fas fa-clock fa-3x text-warning me-3"></i>
                    <div>
                        <h5 class="fw-bold">{{ $pendingAdmissions->count() }}</h5>
                        <p class="mb-0 text-muted">Pending Admissions</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card shadow-sm border-0">
                <div class="card-body d-flex align-items-center">
                    <i class="fas fa-users-cog fa-3x text-danger me-3"></i>
                    <div>
                        <h5 class="fw-bold">{{ $classes->sum('students_count') }}</h5>
                        <p class="mb-0 text-muted">Total Students Enrolled</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Upcoming Classes -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <h5 class="fw-bold mb-3">Upcoming Classes</h5>
                    @if($upcomingClasses->isEmpty())
                        <p class="text-muted mb-0">No upcoming classes for today.</p>
                    @else
                        <ul class="list-group">
                            @foreach($upcomingClasses as $class)
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    <span class="d-flex align-items-center">
                                        <i class="fas fa-clock text-info me-3"></i>
                                        {{ $class->subject }} ({{ \Carbon\Carbon::parse($class->start_time)->format('h:i A') }})
                                    </span>
                                    <span class="badge bg-success text-light">{{ $class->students->count() }} Students</span>
                                </li>
                            @endforeach
                        </ul>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Pending Admissions -->
    <div class="row">
        <div class="col-md-6 mb-4 position-relative">
            <div class="card shadow-sm border-0 fade-out">
                <div class="card-body">
                    <h5 class="fw-bold mt-3">Pending Admissions</h5>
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
                <h5 class="mb-0">Manage Admissions</h5>
            </a>
        </div>
    </div>

    <!-- Management Sections -->
    <div class="row">
        <div class="col-md-6 mb-4 position-relative">
            <div class="card shadow-sm border-0 fade-out">
                <div class="card-body">
                    <h5 class="fw-bold mt-3">Classes Management</h5>
                    <p class="text-muted">Manage all classes.</p>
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
            <a href="{{ route('classes', ['list']) }}" class="btn btn-primary w-100 h-100 d-flex justify-content-center align-items-center shadow-sm" style="min-height: 100px;">
                <h5 class="mb-0">View All Classes</h5>
            </a>
        </div>
    </div>
</div>