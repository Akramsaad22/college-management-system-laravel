@extends('layouts.layout.master')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@section('breadcrumb')
<li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
<li class="breadcrumb-item active">Dashboard</li>
@endsection

@section('styles')
<style>
    .stats-card {
        transition: all 0.3s ease;
        border-radius: 15px;
        overflow: hidden;
    }
    
    .stats-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 25px rgba(0,0,0,0.15) !important;
    }
    
    .welcome-card {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border-radius: 20px;
        overflow: hidden;
    }
    
    .quick-action-card {
        transition: all 0.3s ease;
        border-radius: 15px;
        cursor: pointer;
    }
    
    .quick-action-card:hover {
        transform: scale(1.02);
        box-shadow: 0 8px 20px rgba(0,0,0,0.12);
    }
    
    .icon-wrapper {
        width: 60px;
        height: 60px;
        border-radius: 15px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 15px;
    }
    
    .recent-activity {
        max-height: 400px;
        overflow-y: auto;
    }
    
    .activity-item {
        padding: 12px;
        border-left: 3px solid #007bff;
        margin-bottom: 10px;
        background: #f8f9fa;
        border-radius: 0 8px 8px 0;
    }
    
    .chart-container {
        position: relative;
        height: 300px;
    }
    
    .gradient-bg-1 { background: linear-gradient(135deg, #667eea, #764ba2); }
    .gradient-bg-2 { background: linear-gradient(135deg, #f093fb, #f5576c); }
    .gradient-bg-3 { background: linear-gradient(135deg, #4facfe, #00f2fe); }
    .gradient-bg-4 { background: linear-gradient(135deg, #43e97b, #38f9d7); }
    
    .number-counter {
        font-size: 2.5rem;
        font-weight: bold;
        text-shadow: 0 2px 4px rgba(0,0,0,0.1);
    }
    
    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(30px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
    
    .animate-fade-in {
        animation: fadeInUp 0.6s ease-out;
    }
</style>
@endsection

@section('content')
<div class="container-fluid">
    <!-- Welcome Section -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card welcome-card shadow-lg border-0 animate-fade-in">
                <div class="card-body p-4">
                    <div class="row align-items-center">
                        <div class="col-md-8">
                            <h2 class="text-white mb-2">
                                <i class="bi bi-sun me-2"></i>
                                Welcome back, 
                                @auth
                                    {{ Auth::user()->name }}!
                                @else
                                    Administrator!
                                @endauth
                            </h2>
                            <p class="text-white-50 mb-0 fs-5">
                                Here's what's happening with your college management system today.
                            </p>
                        </div>
                        <div class="col-md-4 text-end">
                            <div class="position-relative">
                                <img src="https://cdn-icons-png.flaticon.com/512/3135/3135715.png" 
                                     alt="Dashboard" 
                                     class="img-fluid"
                                     style="height: 100px; filter: drop-shadow(0 4px 8px rgba(0,0,0,0.2));">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="row mb-4">
        <!-- Doctors Stats -->
        <div class="col-lg-3 col-md-6 mb-4">
            <div class="card stats-card gradient-bg-1 text-white border-0 shadow-sm animate-fade-in" 
                 style="animation-delay: 0.1s;">
                <div class="card-body text-center p-4">
                    <div class="icon-wrapper bg-white bg-opacity-20 mx-auto">
                        
                    <img src="https://cdn-icons-png.flaticon.com/512/387/387561.png" alt="Doctors" width="85" class="mx-auto mb-2">
                    </div>
                    <h5 class="card-title mb-2">Doctors</h5>
                    <div class="number-counter">{{ $doctorCount ?? 8 }}</div>
                    <small class="text-white-50">Active Doctors</small>
                    <div class="mt-3">
                        <a href="{{ route('doctors.index') }}" class="btn btn-light btn-sm">
                            View All <i class="bi bi-arrow-right"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Students Stats -->
        <div class="col-lg-3 col-md-6 mb-4">
            <div class="card stats-card gradient-bg-2 text-white border-0 shadow-sm animate-fade-in" 
                 style="animation-delay: 0.2s;">
                <div class="card-body text-center p-4">
                    <div class="icon-wrapper bg-white bg-opacity-20 mx-auto">
                        <img src="https://cdn-icons-png.flaticon.com/512/3135/3135755.png" alt="Doctors" width="85" class="mx-auto mb-2">
                    </div>
                    <h5 class="card-title mb-2">Students</h5>
                    <div class="number-counter">{{ $studentCount ?? 5 }}</div>
                    <small class="text-white-50">Enrolled Students</small>
                    <div class="mt-3">
                         <a href="{{ route('students.index') }}" class="btn btn-light btn-sm">
                            View All <i class="bi bi-arrow-right"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Staff Stats -->
        <div class="col-lg-3 col-md-6 mb-4">
            <div class="card stats-card gradient-bg-3 text-white border-0 shadow-sm animate-fade-in" 
                 style="animation-delay: 0.3s;">
                <div class="card-body text-center p-4">
                    <div class="icon-wrapper bg-white bg-opacity-20 mx-auto">
                    <img src="https://cdn-icons-png.flaticon.com/512/1995/1995574.png

" alt="Doctors" width="85" class="mx-auto mb-2">

                    </div>
                    <h5 class="card-title mb-2">Staff</h5>
                    <div class="number-counter">{{ $staffCount ?? 38 }}</div>
                    <small class="text-white-50">Staff Members</small>
                    <div class="mt-3">
                        <a href="{{ route('doctors.index') }}" class="btn btn-light btn-sm">
                            View All <i class="bi bi-arrow-right"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Courses Stats -->
        <div class="col-lg-3 col-md-6 mb-4">
            <div class="card stats-card gradient-bg-4 text-white border-0 shadow-sm animate-fade-in" 
                 style="animation-delay: 0.4s;">
                <div class="card-body text-center p-4">
                    <div class="icon-wrapper bg-white bg-opacity-20 mx-auto">
                        <img src="https://cdn-icons-png.flaticon.com/512/2942/2942789.png

" alt="Doctors" width="85" class="mx-auto mb-2">
                    </div>
                    <h5 class="card-title mb-2">Courses</h5>
                    <div class="number-counter">{{ $courseCount ?? 4 }}</div>
                    <small class="text-white-50">Available Courses</small>
                    <div class="mt-3">
                     <a href="{{ route('students.index') }}" class="btn btn-light btn-sm">
                            View All <i class="bi bi-arrow-right"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Actions & Recent Activity -->
    <div class="row mb-4">
        <!-- Quick Actions -->
        <div class="col-lg-6 mb-4">
            <div class="card border-0 shadow-sm animate-fade-in" style="animation-delay: 0.5s;">
                <div class="card-header bg-white border-0 pb-0">
                    <h5 class="card-title mb-0">
                        <i class="bi bi-lightning text-warning me-2"></i>Quick Actions
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <a href="{{ route('doctors.create') }}" class="text-decoration-none">
                                <div class="quick-action-card bg-primary bg-opacity-10 p-3 text-center">
                                    <i class="bi bi-person-plus text-primary fs-2 mb-2"></i>
                                    <h6 class="text-primary">Add New Doctor</h6>
                                    <small class="text-muted">Register a new doctor</small>
                                </div>
                            </a>
                        </div>
                        <div class="col-md-6">
                            <div class="quick-action-card bg-success bg-opacity-10 p-3 text-center" 
                                 style="opacity: 0.6;">
                                <i class="bi bi-person-plus text-success fs-2 mb-2"></i>
                                <h6 class="text-success">Add New Student</h6>
                                <small class="text-muted">Coming Soon</small>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="quick-action-card bg-warning bg-opacity-10 p-3 text-center" 
                                 style="opacity: 0.6;">
                                <i class="bi bi-person-plus text-warning fs-2 mb-2"></i>
                                <h6 class="text-warning">Add New Staff</h6>
                                <small class="text-muted">Coming Soon</small>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="quick-action-card bg-info bg-opacity-10 p-3 text-center" 
                                 style="opacity: 0.6;">
                                <i class="bi bi-book-plus text-info fs-2 mb-2"></i>
                                <h6 class="text-info">Add New Course</h6>
                                <small class="text-muted">Coming Soon</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Recent Activity -->
        <div class="col-lg-6 mb-4">
            <div class="card border-0 shadow-sm animate-fade-in" style="animation-delay: 0.6s;">
                <div class="card-header bg-white border-0 pb-0">
                    <h5 class="card-title mb-0">
                        <i class="bi bi-clock-history text-info me-2"></i>Recent Activity
                    </h5>
                </div>
                <div class="card-body">
                    <div class="recent-activity">
                        <div class="activity-item">
                            <div class="d-flex align-items-center">
                                <div class="flex-shrink-0">
                                    <i class="bi bi-person-plus text-primary"></i>
                                </div>
                                <div class="flex-grow-1 ms-3">
                                    <h6 class="mb-1">New Doctor Added</h6>
                                    <small class="text-muted">Dr. Ahmed Mohamed was added to the system</small>
                                    <div class="text-muted small">2 hours ago</div>
                                </div>
                            </div>
                        </div>

                        <div class="activity-item">
                            <div class="d-flex align-items-center">
                                <div class="flex-shrink-0">
                                    <i class="bi bi-pencil-square text-warning"></i>
                                </div>
                                <div class="flex-grow-1 ms-3">
                                    <h6 class="mb-1">Doctor Info Updated</h6>
                                    <small class="text-muted">Dr. Sarah Ali's information was updated</small>
                                    <div class="text-muted small">5 hours ago</div>
                                </div>
                            </div>
                        </div>

                        <div class="activity-item">
                            <div class="d-flex align-items-center">
                                <div class="flex-shrink-0">
                                    <i class="bi bi-gear text-success"></i>
                                </div>
                                <div class="flex-grow-1 ms-3">
                                    <h6 class="mb-1">System Update</h6>
                                    <small class="text-muted">College management system was updated</small>
                                    <div class="text-muted small">1 day ago</div>
                                </div>
                            </div>
                        </div>

                        <div class="activity-item">
                            <div class="d-flex align-items-center">
                                <div class="flex-shrink-0">
                                    <i class="bi bi-shield-check text-info"></i>
                                </div>
                                <div class="flex-grow-1 ms-3">
                                    <h6 class="mb-1">Security Check</h6>
                                    <small class="text-muted">Regular security maintenance completed</small>
                                    <div class="text-muted small">2 days ago</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- System Status -->
    <div class="row">
        <div class="col-12">
            <div class="card border-0 shadow-sm animate-fade-in" style="animation-delay: 0.7s;">
                <div class="card-header bg-white border-0 pb-0">
                    <h5 class="card-title mb-0">
                        <i class="bi bi-speedometer2 text-success me-2"></i>System Status
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row text-center">
                        <div class="col-md-3">
                            <div class="d-flex flex-column align-items-center">
                                <div class="bg-success bg-opacity-10 rounded-circle p-3 mb-2">
                                    <i class="bi bi-database text-success fs-4"></i>
                                </div>
                                <h6 class="text-success">Database</h6>
                                <small class="text-muted">Operational</small>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="d-flex flex-column align-items-center">
                                <div class="bg-success bg-opacity-10 rounded-circle p-3 mb-2">
                                    <i class="bi bi-server text-success fs-4"></i>
                                </div>
                                <h6 class="text-success">Server</h6>
                                <small class="text-muted">Online</small>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="d-flex flex-column align-items-center">
                                <div class="bg-warning bg-opacity-10 rounded-circle p-3 mb-2">
                                    <i class="bi bi-people text-warning fs-4"></i>
                                </div>
                                <h6 class="text-warning">Students Module</h6>
                                <small class="text-muted">In Development</small>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="d-flex flex-column align-items-center">
                                <div class="bg-warning bg-opacity-10 rounded-circle p-3 mb-2">
                                    <i class="bi bi-book text-warning fs-4"></i>
                                </div>
                                <h6 class="text-warning">Courses Module</h6>
                                <small class="text-muted">In Development</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Counter Animation
        const counters = document.querySelectorAll('.number-counter');
        
        const animateCounter = (counter) => {
            const target = parseInt(counter.textContent);
            const duration = 2000;
            const step = target / (duration / 16);
            let current = 0;
            
            const timer = setInterval(() => {
                current += step;
                if (current >= target) {
                    counter.textContent = target;
                    clearInterval(timer);
                } else {
                    counter.textContent = Math.floor(current);
                }
            }, 16);
        };

        // Start animation when page loads
        setTimeout(() => {
            counters.forEach(counter => {
                animateCounter(counter);
            });
        }, 500);

        // Smooth scroll for quick actions
        document.querySelectorAll('.quick-action-card').forEach(card => {
            card.addEventListener('click', function(e) {
                if (this.style.opacity !== '0.6') {
                    this.style.transform = 'scale(0.95)';
                    setTimeout(() => {
                        this.style.transform = 'scale(1.02)';
                    }, 100);
                }
            });
        });
    });
</script>
@endsection