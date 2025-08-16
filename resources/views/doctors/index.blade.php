@extends('layouts.layout.master')

@section('title', 'Doctors Management')
@section('page-title', 'Doctors Management')

@section('breadcrumb')
<li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
<li class="breadcrumb-item active">Doctors</li>
@endsection

@section('styles')
<style>
    .doctor-card {
        transition: all 0.3s ease;
        border-radius: 15px;
        overflow: hidden;
        border: none;
        background: white;
        box-shadow: 0 2px 10px rgba(0,0,0,0.08);
    }
    
    .doctor-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 25px rgba(0,0,0,0.15);
    }
    
    .doctor-avatar {
        width: 80px;
        height: 80px;
        border-radius: 50%;
        background: linear-gradient(135deg, #667eea, #764ba2);
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 1.8rem;
        font-weight: bold;
        border: 4px solid white;
        box-shadow: 0 4px 12px rgba(0,0,0,0.15);
    }
    
    .stats-card {
        background: linear-gradient(135deg, #667eea, #764ba2);
        color: white;
        border-radius: 15px;
        border: none;
    }
    
    .action-btn {
        border-radius: 25px;
        padding: 8px 16px;
        font-weight: 500;
        transition: all 0.3s ease;
        border: none;
        margin: 0 2px;
    }
    
    .btn-edit {
        background: linear-gradient(135deg, #ffeaa7, #fab1a0);
        color: #2d3436;
    }
    
    .btn-edit:hover {
        background: linear-gradient(135deg, #fdcb6e, #e84393);
        color: white;
        transform: scale(1.05);
    }
    
    .btn-delete {
        background: linear-gradient(135deg, #fd79a8, #fdcb6e);
        color: white;
    }
    
    .btn-delete:hover {
        background: linear-gradient(135deg, #e84393, #d63031);
        transform: scale(1.05);
    }
    
    .btn-view {
        background: linear-gradient(135deg, #74b9ff, #0984e3);
        color: white;
    }
    
    .btn-view:hover {
        background: linear-gradient(135deg, #0984e3, #2d3436);
        transform: scale(1.05);
    }
    
    .salary-badge {
        background: linear-gradient(135deg, #00b894, #00cec9);
        color: white;
        padding: 8px 16px;
        border-radius: 20px;
        font-weight: 600;
        font-size: 0.9rem;
    }
    
    .gender-badge {
        padding: 6px 12px;
        border-radius: 15px;
        font-size: 0.8rem;
        font-weight: 500;
    }
    
    .gender-male { 
        background: #e3f2fd; 
        color: #1976d2; 
        border: 1px solid #bbdefb;
    }
    
    .gender-female { 
        background: #fce4ec; 
        color: #c2185b; 
        border: 1px solid #f8bbd9;
    }
    
    .search-box {
        border-radius: 25px;
        border: 2px solid #e9ecef;
        padding: 12px 20px;
        transition: all 0.3s ease;
    }
    
    .search-box:focus {
        border-color: #667eea;
        box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
    }
    
    .add-doctor-btn {
        background: linear-gradient(135deg, #00b894, #00cec9);
        border: none;
        border-radius: 25px;
        padding: 12px 30px;
        color: white;
        font-weight: 600;
        transition: all 0.3s ease;
        box-shadow: 0 4px 15px rgba(0, 184, 148, 0.3);
    }
    
    .add-doctor-btn:hover {
        background: linear-gradient(135deg, #00a085, #00b894);
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(0, 184, 148, 0.4);
        color: white;
    }
    
    .table-modern {
        border-radius: 15px;
        overflow: hidden;
        box-shadow: 0 4px 20px rgba(0,0,0,0.08);
        border: none;
    }
    
    .table-modern thead th {
        background: linear-gradient(135deg, #667eea, #764ba2);
        color: white;
        font-weight: 600;
        border: none;
        padding: 15px;
        text-align: center;
    }
    
    .table-modern tbody td {
        padding: 15px;
        vertical-align: middle;
        border-color: #f8f9fa;
        text-align: center;
    }
    
    .table-modern tbody tr:hover {
        background-color: #f8f9fa;
    }
    
    .empty-state {
        text-align: center;
        padding: 60px 20px;
        color: #6c757d;
    }
    
    .empty-state img {
        max-width: 200px;
        opacity: 0.5;
        margin-bottom: 20px;
    }
    
    .view-toggle {
        background: white;
        border-radius: 10px;
        padding: 5px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    }
    
    .view-toggle .btn {
        border: none;
        border-radius: 8px;
        padding: 8px 16px;
        margin: 0 2px;
        transition: all 0.3s ease;
    }
    
    .view-toggle .btn.active {
        background: linear-gradient(135deg, #667eea, #764ba2);
        color: white;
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
    <!-- Header Section -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card stats-card shadow-lg border-0 animate-fade-in">
                <div class="card-body p-4">
                    <div class="row align-items-center">
                        <div class="col-md-8">
                            <h2 class="text-white mb-2">
                                <i class="bi bi-person-badge me-2"></i>Doctors Management
                            </h2>
                            <p class="text-white-50 mb-0">
                                Manage all doctors in your college system efficiently.
                            </p>
                        </div>
                        <div class="col-md-4 text-end">
                            <div class="text-white">
                                <h3 class="mb-0">{{ $doctors->count() }}</h3>
                                <small>Total Doctors</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Controls Section -->
    <div class="row mb-4">
        <div class="col-md-6">
            <a href="{{ route('doctors.create') }}" class="add-doctor-btn">
                <i class="bi bi-plus-circle me-2"></i>Add New Doctor
            </a>
        </div>
        <div class="col-md-6">
            <div class="d-flex justify-content-end align-items-center">
                <!-- Search Box -->
                <div class="me-3 flex-grow-1" style="max-width: 300px;">
                    <input type="text" class="form-control search-box" placeholder="Search doctors..." id="searchInput">
                </div>
                
                <!-- View Toggle -->
                <div class="view-toggle">
                    <button class="btn active" id="tableView" onclick="toggleView('table')">
                        <i class="bi bi-table"></i>
                    </button>
                    <button class="btn" id="cardView" onclick="toggleView('card')">
                        <i class="bi bi-grid-3x3-gap"></i>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Table View -->
    <div id="tableViewContainer" class="animate-fade-in" style="animation-delay: 0.3s;">
        @if($doctors->count() > 0)
        <div class="card border-0 shadow-sm">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-modern mb-0" id="doctorsTable">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Doctor Info</th>
                                <th>Contact</th>
                                <th>Age</th>
                                <th>Gender</th>
                                <th>Salary</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                        @foreach($doctors as $index => $doctor)
                            <tr>
                                <td>
                                    <span class="fw-bold text-primary">#{{ $doctor->id }}</span>
                                </td>
                                <td>
                                    <div class="d-flex align-items-center justify-content-center">
                                        <div class="doctor-avatar me-3" style="width: 50px; height: 50px; font-size: 1.2rem;">
                                            {{ strtoupper(substr($doctor->name, 0, 2)) }}
                                        </div>
                                        <div class="text-start">
                                            <h6 class="mb-0">{{ $doctor->name }}</h6>
                                            <small class="text-muted">Doctor</small>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div class="text-center">
                                        <div class="fw-semibold">{{ $doctor->email }}</div>
                                        <small class="text-muted">
                                            <i class="bi bi-envelope me-1"></i>Email
                                        </small>
                                    </div>
                                </td>
                                <td>
                                    <span class="badge bg-light text-dark border">
                                        {{ $doctor->age }} years
                                    </span>
                                </td>
                                <td>
                                    <span class="gender-badge {{ $doctor->gender == 'Male' ? 'gender-male' : 'gender-female' }}">
                                        <i class="bi bi-{{ $doctor->gender == 'Male' ? 'person' : 'person-dress' }} me-1"></i>
                                        {{ $doctor->gender }}
                                    </span>
                                </td>
                                <td>
                                    <span class="salary-badge">
                                        {{ number_format($doctor->salary) }} EGP
                                    </span>
                                </td>
                                <td>
                                    <div class="btn-group" role="group">
                                       
                                        </button>
                                        <a href="{{ route('doctors.edit', $doctor->id) }}" 
                                           class="action-btn btn-edit btn-sm" title="Edit Doctor">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <form action="{{ route('doctors.destroy', $doctor->id) }}" 
                                              method="POST" 
                                              style="display:inline;" 
                                              onsubmit="return confirmDelete('{{ $doctor->name }}');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="action-btn btn-delete btn-sm" title="Delete Doctor">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        @else
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <div class="empty-state">
                    <i class="bi bi-person-plus" style="font-size: 4rem; color: #dee2e6;"></i>
                    <h4 class="mt-3">No Doctors Found</h4>
                    <p class="text-muted mb-4">
                        Start building your college by adding the first doctor to the system.
                    </p>
                    <a href="{{ route('doctors.create') }}" class="add-doctor-btn">
                        <i class="bi bi-plus-circle me-2"></i>Add First Doctor
                    </a>
                </div>
            </div>
        </div>
        @endif
    </div>

    <!-- Card View (Hidden by default) -->
    <div id="cardViewContainer" style="display: none;" class="animate-fade-in">
        <div class="row">
            @foreach($doctors as $doctor)
            <div class="col-lg-4 col-md-6 mb-4">
                <div class="doctor-card card h-100">
                    <div class="card-body text-center">
                        <div class="doctor-avatar mx-auto mb-3">
                            {{ strtoupper(substr($doctor->name, 0, 2)) }}
                        </div>
                        <h5 class="card-title">{{ $doctor->name }}</h5>
                        <p class="text-muted">{{ $doctor->email }}</p>
                        
                        <div class="row text-center mb-3">
                            <div class="col-6">
                                <small class="text-muted">Age</small>
                                <div class="fw-bold">{{ $doctor->age }}</div>
                            </div>
                            <div class="col-6">
                                <small class="text-muted">Gender</small>
                                <div class="fw-bold">{{ $doctor->gender }}</div>
                            </div>
                        </div>
                        
                        <div class="salary-badge mb-3">
                            {{ number_format($doctor->salary) }} EGP
                        </div>
                        
                        <div class="d-flex justify-content-center gap-2">
                            
                            </button>
                            <a href="{{ route('doctors.edit', $doctor->id) }}" 
                               class="action-btn btn-edit btn-sm">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <form action="{{ route('doctors.destroy', $doctor->id) }}" 
                                  method="POST" 
                                  style="display:inline;" 
                                  onsubmit="return confirmDelete('{{ $doctor->name }}');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="action-btn btn-delete btn-sm">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    // View Toggle Functionality
    function toggleView(view) {
        const tableView = document.getElementById('tableViewContainer');
        const cardView = document.getElementById('cardViewContainer');
        const tableBtn = document.getElementById('tableView');
        const cardBtn = document.getElementById('cardView');
        
        if (view === 'table') {
            tableView.style.display = 'block';
            cardView.style.display = 'none';
            tableBtn.classList.add('active');
            cardBtn.classList.remove('active');
        } else {
            tableView.style.display = 'none';
            cardView.style.display = 'block';
            cardBtn.classList.add('active');
            tableBtn.classList.remove('active');
        }
        
        // Save preference
        localStorage.setItem('doctorsViewPreference', view);
    }
    
    // Search Functionality
    document.getElementById('searchInput').addEventListener('keyup', function() {
        const searchTerm = this.value.toLowerCase();
        const tableRows = document.querySelectorAll('#doctorsTable tbody tr');
        
        tableRows.forEach(row => {
            const text = row.textContent.toLowerCase();
            row.style.display = text.includes(searchTerm) ? '' : 'none';
        });
    });
    
    // Enhanced Delete Confirmation
    function confirmDelete(doctorName) {
        return Swal.fire({
            title: 'Are you sure?',
            text: `You are about to delete Dr. ${doctorName}. This action cannot be undone!`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Yes, delete it!',
            cancelButtonText: 'Cancel'
        }).then((result) => {
            return result.isConfirmed;
        });
    }
    
    // Load saved view preference
    document.addEventListener('DOMContentLoaded', function() {
        const savedView = localStorage.getItem('doctorsViewPreference');
        if (savedView) {
            toggleView(savedView);
        }
        
        // Add loading animation to action buttons
        document.querySelectorAll('.action-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                if (this.type !== 'submit') return;
                
                const icon = this.querySelector('i');
                const originalClass = icon.className;
                icon.className = 'bi bi-arrow-repeat spin';
                
                setTimeout(() => {
                    icon.className = originalClass;
                }, 1000);
            });
        });
    });
</script>

<!-- SweetAlert2 for better alerts -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<style>
    .spin {
        animation: spin 1s linear infinite;
    }
    
    @keyframes spin {
        0% { transform: rotate(0deg); }
        100% { transform: rotate(360deg); }
    }
</style>
@endsection