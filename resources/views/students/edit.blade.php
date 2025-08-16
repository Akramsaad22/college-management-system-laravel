@extends('layouts.layout.master')

@section('title', 'Edit Student')
@section('page-title', 'Edit Student')

@section('breadcrumb')
<li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
<li class="breadcrumb-item"><a href="{{ route('students.index') }}">Students</a></li>
<li class="breadcrumb-item active">Edit: {{ $student->name }}</li>
@endsection

@section('styles')
<style>
    :root {
        --primary-gradient: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        --success-gradient: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
        --shadow-medium: 0 8px 25px rgba(0,0,0,0.15);
        --border-radius: 16px;
        --transition: all 0.3s ease;
    }
    .edit-wizard { background: white; border-radius: var(--border-radius); box-shadow: var(--shadow-medium); }
    .edit-header { background: var(--primary-gradient); color: white; padding: 30px; text-align: center; }
    .form-container { padding: 40px; background: #f8f9ff; }
    .form-group { margin-bottom: 20px; }
    .form-label { font-weight: 600; color: #2c3e50; margin-bottom: 8px; display: flex; align-items: center; }
    .form-label i { margin-right: 8px; color: #667eea; }
    .form-control, .form-select { border: 2px solid #e9ecef; border-radius: 12px; padding: 12px 18px; font-size: 16px; transition: var(--transition); }
    .form-control:focus, .form-select:focus { border-color: #667eea; box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.15); }
    .btn-update { background: var(--success-gradient); border: none; border-radius: 25px; padding: 14px 30px; color: white; font-weight: 600; width: 100%; }
    .btn-cancel { background: #6c757d; border: none; border-radius: 25px; padding: 14px 30px; color: white; font-weight: 600; width: 100%; margin-top: 10px; }
</style>
@endsection

@section('content')
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-lg-6 col-md-8">
            <div class="edit-wizard animate-fade-in">
                <!-- Edit Header -->
                <div class="edit-header">
                    <i class="bi bi-pencil-square" style="font-size: 3rem; margin-bottom: 10px;"></i>
                    <h2 class="mb-2">Edit Student Information</h2>
                    <p class="mb-0">Update the student's details below</p>
                </div>

                <!-- Form Container -->
                <div class="form-container">
                    <form action="{{ route('students.update', $student->id) }}" method="POST" id="editForm">
                        @csrf
                        @method('PUT')

                        <!-- Name -->
                        <div class="form-group">
                            <label class="form-label"><i class="bi bi-person"></i> Full Name <span class="text-danger">*</span></label>
                            <input type="text" name="name" class="form-control" value="{{ $student->name }}">
                        </div>

                        <!-- Age -->
                        <div class="form-group">
                            <label class="form-label"><i class="bi bi-calendar"></i> Age <span class="text-danger">*</span></label>
                            <input type="number" name="age" class="form-control" value="{{ $student->age }}">
                        </div>

                        <!-- Gender -->
                        <div class="form-group">
                            <label class="form-label"><i class="bi bi-gender-ambiguous"></i> Gender <span class="text-danger">*</span></label>
                            <select name="gender" class="form-select">
                                <option value="Male" {{ $student->gender == 'Male' ? 'selected' : '' }}>Male</option>
                                <option value="Female" {{ $student->gender == 'Female' ? 'selected' : '' }}>Female</option>
                            </select>
                        </div>

                        <!-- Email -->
                        <div class="form-group">
                            <label class="form-label"><i class="bi bi-envelope"></i> Email <span class="text-danger">*</span></label>
                            <input type="email" name="email" class="form-control" value="{{ $student->email }}">
                        </div>

                        <!-- Phone -->
                        <div class="form-group">
                            <label class="form-label"><i class="bi bi-telephone"></i> Phone <span class="text-danger">*</span></label>
                            <input type="text" name="phone" class="form-control" value="{{ $student->phone }}">
                        </div>

                        <!-- Birthday -->
                        <div class="form-group">
                            <label class="form-label"><i class="bi bi-gift"></i> Birthday</label>
                            <input type="date" name="birthday" class="form-control" value="{{ $student->birthday }}">
                        </div>

                        <!-- Doctor -->
                        <div class="form-group">
                            <label class="form-label"><i class="bi bi-person-badge"></i> Assigned Doctor</label>
                            <select name="doctor_id" class="form-select">
                                <option value="">-- Select Doctor --</option>
                                @foreach($doctors as $doctor)
                                    <option value="{{ $doctor->id }}" {{ $student->doctor_id == $doctor->id ? 'selected' : '' }}>
                                        {{ $doctor->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <button type="submit" class="btn btn-update"><i class="bi bi-check-circle me-2"></i>Update Student</button>
                        <a href="{{ route('students.index') }}" class="btn btn-cancel"><i class="bi bi-arrow-left me-2"></i>Cancel</a>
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
        text: 'Are you sure you want to update this student\'s information?',
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#4facfe',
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
