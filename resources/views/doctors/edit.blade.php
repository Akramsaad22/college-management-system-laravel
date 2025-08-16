@extends('layouts.layout.master')

@section('title', 'Edit Doctor')
@section('page-title', 'Edit Doctor')

@section('breadcrumb')
<li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
<li class="breadcrumb-item"><a href="{{ route('doctors.index') }}">Doctors</a></li>
<li class="breadcrumb-item active">Edit: {{ $doctor->name }}</li>
@endsection

@section('styles')
<style>
    :root {
        --primary-gradient: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        --secondary-gradient: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
        --success-gradient: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
        --danger-gradient: linear-gradient(135deg, #fa709a 0%, #fee140 100%);
        --shadow-light: 0 4px 15px rgba(0,0,0,0.08);
        --shadow-medium: 0 8px 25px rgba(0,0,0,0.15);
        --border-radius: 16px;
        --transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }

    .edit-wizard { 
        background: white; 
        border-radius: var(--border-radius); 
        box-shadow: var(--shadow-medium); 
        overflow: hidden; 
        border: none;
        backdrop-filter: blur(10px);
    }
    
    .edit-header { 
        background: var(--primary-gradient); 
        color: white; 
        padding: 40px; 
        text-align: center; 
        position: relative; 
        overflow: hidden; 
    }
    
    .edit-header::before { 
        content: ''; 
        position: absolute; 
        top: -50%; 
        left: -50%; 
        width: 200%; 
        height: 200%; 
        background: linear-gradient(45deg, transparent, rgba(255,255,255,0.1), transparent); 
        transform: rotate(45deg); 
        animation: shimmer 3s infinite; 
    }
    
    @keyframes shimmer { 
        0% { transform: translateX(-100%) rotate(45deg); } 
        100% { transform: translateX(100%) rotate(45deg); } 
    }
    
    .doctor-info-card { 
        background: linear-gradient(135deg, rgba(102, 126, 234, 0.05), rgba(118, 75, 162, 0.05)); 
        border-radius: var(--border-radius); 
        padding: 30px; 
        margin-bottom: 30px; 
        border: 1px solid rgba(102, 126, 234, 0.1); 
        position: relative;
        overflow: hidden;
    }
    
    .doctor-info-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 4px;
        background: var(--primary-gradient);
    }
    
    .current-avatar { 
        width: 120px; 
        height: 120px; 
        border-radius: 50%; 
        background: var(--primary-gradient); 
        display: flex; 
        align-items: center; 
        justify-content: center; 
        color: white; 
        font-size: 2.5rem; 
        font-weight: bold; 
        margin: 0 auto 20px; 
        border: 4px solid white; 
        box-shadow: var(--shadow-medium); 
        transition: var(--transition); 
        position: relative;
        overflow: hidden;
    }
    
    .current-avatar::before {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
        transition: var(--transition);
    }
    
    .current-avatar:hover { 
        transform: scale(1.1) rotate(5deg); 
        box-shadow: 0 15px 40px rgba(102, 126, 234, 0.4); 
    }
    
    .current-avatar:hover::before {
        left: 100%;
    }
    
    .form-container { 
        padding: 40px; 
        background: linear-gradient(135deg, #f8f9ff 0%, #fff 100%); 
    }
    
    .form-group { 
        margin-bottom: 28px; 
        position: relative; 
    }
    
    .form-label { 
        font-weight: 600; 
        color: #2c3e50; 
        margin-bottom: 12px; 
        display: flex; 
        align-items: center; 
        font-size: 14px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }
    
    .form-label i { 
        margin-right: 8px; 
        color: #667eea; 
        font-size: 16px;
    }
    
    .form-control, .form-select { 
        border: 2px solid #e9ecef; 
        border-radius: 12px; 
        padding: 16px 20px; 
        font-size: 16px; 
        transition: var(--transition); 
        background: white; 
        box-shadow: var(--shadow-light);
        position: relative;
    }
    
    .form-control:focus, .form-select:focus { 
        border-color: #667eea; 
        box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.15); 
        transform: translateY(-2px); 
        outline: none;
    }
    
    .form-control.is-invalid { 
        border-color: #e74c3c; 
        animation: shake 0.5s ease-in-out; 
    }
    
    @keyframes shake { 
        0%, 20%, 40%, 60%, 80% { transform: translateX(-3px); } 
        10%, 30%, 50%, 70%, 90% { transform: translateX(3px); } 
    }
    
    .invalid-feedback { 
        display: block; 
        color: #e74c3c; 
        font-size: 13px; 
        margin-top: 8px; 
        padding: 8px 16px;
        background: rgba(231, 76, 60, 0.1);
        border-radius: 8px;
        border-left: 3px solid #e74c3c;
    }
    
    .btn-update { 
        background: var(--success-gradient); 
        border: none; 
        border-radius: 25px; 
        padding: 16px 32px; 
        color: white; 
        font-weight: 600; 
        font-size: 16px; 
        transition: var(--transition); 
        box-shadow: 0 6px 20px rgba(79, 172, 254, 0.3); 
        position: relative; 
        overflow: hidden; 
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }
    
    .btn-update:hover:not(:disabled) { 
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); 
        transform: translateY(-3px); 
        box-shadow: 0 10px 30px rgba(102, 126, 234, 0.4); 
        color: white; 
    }
    
    .btn-update:disabled {
        background: #6c757d;
        cursor: not-allowed;
        transform: none;
        box-shadow: none;
    }
    
    .btn-cancel { 
        background: linear-gradient(135deg, #95a5a6 0%, #7f8c8d 100%); 
        border: none; 
        border-radius: 25px; 
        padding: 16px 32px; 
        color: white; 
        font-weight: 600; 
        font-size: 16px; 
        transition: var(--transition); 
        margin-right: 15px; 
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }
    
    .btn-cancel:hover { 
        background: linear-gradient(135deg, #7f8c8d 0%, #95a5a6 100%); 
        transform: translateY(-2px); 
        color: white; 
    }
    
    .btn-delete { 
        background: var(--danger-gradient); 
        border: none; 
        border-radius: 25px; 
        padding: 16px 32px; 
        color: white; 
        font-weight: 600; 
        font-size: 16px; 
        transition: var(--transition); 
        margin-left: 15px; 
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }
    
    .btn-delete:hover { 
        background: linear-gradient(135deg, #e74c3c 0%, #c0392b 100%); 
        transform: translateY(-2px); 
        color: white; 
        box-shadow: 0 8px 25px rgba(231, 76, 60, 0.4);
    }
    
    .input-group-text { 
        background: var(--primary-gradient); 
        color: white; 
        border: none; 
        border-radius: 12px 0 0 12px; 
        padding: 16px 20px; 
        font-weight: 600;
    }
    
    .changes-indicator { 
        background: var(--success-gradient); 
        color: white; 
        padding: 15px 25px; 
        border-radius: 12px; 
        margin-bottom: 25px; 
        font-size: 14px; 
        opacity: 0; 
        transform: translateY(-10px); 
        transition: var(--transition); 
        box-shadow: var(--shadow-light);
    }
    
    .changes-indicator.show { 
        opacity: 1; 
        transform: translateY(0); 
    }
    
    .comparison-card { 
        background: #fff; 
        border-radius: var(--border-radius); 
        padding: 25px; 
        box-shadow: var(--shadow-light); 
        margin-bottom: 25px; 
        border-left: 4px solid #667eea; 
        position: relative;
    }
    
    .comparison-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 2px;
        background: var(--primary-gradient);
        opacity: 0.3;
    }
    
    .original-value { 
        color: #95a5a6; 
        text-decoration: line-through; 
        font-size: 14px; 
    }
    
    .new-value { 
        color: #667eea; 
        font-weight: 600; 
        font-size: 16px; 
    }
    
    .required-indicator { 
        color: #e74c3c; 
        font-size: 14px; 
        margin-left: 3px; 
    }
    
    .input-icon { 
        position: absolute; 
        right: 15px; 
        top: 50%; 
        transform: translateY(-50%); 
        color: #667eea; 
        pointer-events: none; 
        transition: var(--transition);
    }
    
    .form-control:focus + .input-icon {
        color: #764ba2;
        transform: translateY(-50%) scale(1.1);
    }
    
    .last-updated { 
        background: linear-gradient(135deg, #e3f2fd 0%, #fff 100%); 
        color: #1976d2; 
        padding: 10px 20px; 
        border-radius: 20px; 
        font-size: 12px; 
        display: inline-block; 
        margin-top: 15px; 
        border: 1px solid rgba(25, 118, 210, 0.2);
    }
    
    .animate-fade-in { 
        animation: fadeInUp 0.8s cubic-bezier(0.4, 0, 0.2, 1); 
    }
    
    @keyframes fadeInUp { 
        from { opacity: 0; transform: translateY(40px); } 
        to { opacity: 1; transform: translateY(0); } 
    }
    
    .spin { 
        animation: spin 1s linear infinite; 
    }
    
    @keyframes spin { 
        0% { transform: rotate(0deg); } 
        100% { transform: rotate(360deg); } 
    }

    .info-stat {
        background: white;
        border-radius: 12px;
        padding: 20px;
        box-shadow: var(--shadow-light);
        transition: var(--transition);
        border: 1px solid rgba(102, 126, 234, 0.1);
    }

    .info-stat:hover {
        transform: translateY(-5px);
        box-shadow: var(--shadow-medium);
    }

    .info-stat h6 {
        color: #7f8c8d;
        font-size: 12px;
        text-transform: uppercase;
        letter-spacing: 1px;
        margin-bottom: 8px;
    }

    .info-stat p {
        color: #2c3e50;
        font-size: 18px;
        font-weight: 600;
        margin: 0;
    }

    /* Loading states */
    .form-control.loading {
        background-image: url("data:image/svg+xml,%3csvg width='100' height='100' xmlns='http://www.w3.org/2000/svg'%3e%3cdefs%3e%3canimateTransform attributeName='transform' attributeType='XML' values='0 50 50;360 50 50' dur='1s' repeatCount='indefinite'/%3e%3c/defs%3e%3c/svg%3e");
        background-position: right 15px center;
        background-repeat: no-repeat;
        background-size: 20px;
    }

    /* Responsive improvements */
    @media (max-width: 768px) {
        .form-container {
            padding: 20px;
        }
        
        .current-avatar {
            width: 100px;
            height: 100px;
            font-size: 2rem;
        }
        
        .btn-update, .btn-cancel, .btn-delete {
            padding: 12px 24px;
            font-size: 14px;
            margin: 5px;
            width: 100%;
        }
        
        .d-flex.justify-content-between {
            flex-direction: column;
        }
    }

    /* Dark mode support */
    @media (prefers-color-scheme: dark) {
        .edit-wizard {
            background: #2c3e50;
            color: white;
        }
        
        .form-container {
            background: linear-gradient(135deg, #34495e 0%, #2c3e50 100%);
        }
        
        .form-control, .form-select {
            background: #34495e;
            border-color: #4a5f7a;
            color: white;
        }
        
        .info-stat {
            background: #34495e;
            border-color: #4a5f7a;
        }
    }
</style>
@endsection

@section('content')
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-lg-8 col-md-10">
            <div class="edit-wizard animate-fade-in">
                <!-- Edit Header -->
                <div class="edit-header">
                    <i class="bi bi-pencil-square" style="font-size: 3rem; margin-bottom: 10px;"></i>
                    <h2 class="mb-2">Edit Doctor Information</h2>
                    <p class="mb-0">Update the doctor's details below</p>
                </div>

                <!-- Form Container -->
                <div class="form-container">
             

                    <form action="{{ route('doctors.update', $doctor->id) }}" method="POST" id="editForm">
                        @csrf
                        @method('PUT')
                        
                        <div class="row">
                            <!-- Name Field -->
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label"><i class="bi bi-person"></i> Full Name <span class="required-indicator">*</span></label>
                                    <input type="text" name="name" class="form-control" value="{{ $doctor->name }}" placeholder="Enter doctor's full name">
                                </div>
                            </div>

                            <!-- Email Field -->
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label"><i class="bi bi-envelope"></i> Email Address <span class="required-indicator">*</span></label>
                                    <input type="email" name="email" class="form-control" value="{{ $doctor->email }}" placeholder="doctor@example.com">
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <!-- Age Field -->
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label class="form-label"><i class="bi bi-calendar"></i> Age <span class="required-indicator">*</span></label>
                                    <input type="number" name="age" class="form-control" value="{{ $doctor->age }}" min="25" max="70">
                                </div>
                            </div>

                            <!-- Gender Field -->
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label class="form-label"><i class="bi bi-gender-ambiguous"></i> Gender <span class="required-indicator">*</span></label>
                                    <select name="gender" class="form-select">
                                        <option value="Male" {{ $doctor->gender == 'Male' ? 'selected' : '' }}>Male</option>
                                        <option value="Female" {{ $doctor->gender == 'Female' ? 'selected' : '' }}>Female</option>
                                    </select>
                                </div>
                            </div>

                            <!-- Salary Field -->
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label class="form-label"><i class="bi bi-currency-dollar"></i> Salary (EGP) <span class="required-indicator">*</span></label>
                                    <input type="number" name="salary" class="form-control" value="{{ $doctor->salary }}" step="0.01" min="0">
                                </div>
                            </div>
                        </div>

                        <div class="d-flex justify-content-between mt-4">
                            <a href="{{ route('doctors.index') }}" class="btn btn-cancel"><i class="bi bi-arrow-left me-2"></i>Cancel</a>
                            <button type="submit" class="btn btn-update" id="updateBtn"><i class="bi bi-check-circle me-2"></i>Update Doctor</button>
                        </div>
                    </form>

                    <form id="deleteForm" action="{{ route('doctors.destroy', $doctor->id) }}" method="POST" style="display: none;">
                        @csrf
                        @method('DELETE')
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
document.getElementById('editForm').addEventListener('submit', function(e) {
    e.preventDefault();
    Swal.fire({
        title: 'Confirm Update',
        text: 'Are you sure you want to update this doctor\'s information?',
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#f093fb',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Yes, update it!'
    }).then((result) => {
        if (result.isConfirmed) {
            this.submit();
        }
    });
});
</script>
@endsection
