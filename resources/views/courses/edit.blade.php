@extends('layouts.layout.master')

@section('title', 'Edit Course')
@section('page-title', 'Edit Course')

@section('breadcrumb')
<li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
<li class="breadcrumb-item"><a href="{{ route('courses.index') }}">Courses</a></li>
<li class="breadcrumb-item active">Edit: {{ $course->name }}</li>
@endsection

@section('styles')
<style>
    .form-wizard{background:#fff;border-radius:20px;box-shadow:0 10px 30px rgba(0,0,0,.1);overflow:hidden;border:none;padding-bottom:10px}
    .form-header{background:linear-gradient(135deg,#667eea,#764ba2);color:#fff;padding:30px;text-align:center}
    .form-container{padding:40px 25px;background:#f8f9ff}
    .form-group{margin-bottom:25px}
    .form-label{font-weight:600;color:#2c3e50;margin-bottom:10px;display:flex;align-items:center;font-size:1.05rem}
    .form-label i{margin-right:8px;color:#667eea}
    .form-control,.form-select{border:2px solid #e9ecef;border-radius:12px;padding:16px 18px;font-size:16px;transition:.3s;background:#fff;width:100%}
    .form-control:focus,.form-select:focus{border-color:#667eea;box-shadow:0 0 0 .2rem rgba(102,126,234,.15)}
    .btn-submit{background:linear-gradient(135deg,#00b894,#00cec9);border:none;border-radius:25px;padding:12px 32px;color:#fff;font-weight:600;box-shadow:0 6px 20px rgba(0,184,148,.3)}
    .btn-cancel{background:#6c757d;border:none;border-radius:25px;padding:12px 32px;color:#fff;font-weight:600;margin-right:10px}
</style>
@endsection

@section('content')
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-lg-7 col-md-9">
            <div class="form-wizard">
                <div class="form-header">
                    <i class="bi bi-pencil-square" style="font-size:3rem;margin-bottom:10px;"></i>
                    <h2 class="mb-2">Edit Course</h2>
                    <p class="mb-0">Update the course details below</p>
                </div>

                <div class="form-container">
                    <form action="{{ route('courses.update', $course->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        {{-- Course Name --}}
                        <div class="form-group">
                            <label class="form-label"><i class="bi bi-book"></i> Course Name <span class="text-danger">*</span></label>
                            <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                                   value="{{ old('name', $course->name) }}" placeholder="e.g. Algorithms 101">
                            @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        {{-- Price --}}
                        <div class="form-group">
                            <label class="form-label"><i class="bi bi-currency-dollar"></i> Price (EGP) <span class="text-danger">*</span></label>
                            <input type="number" step="0.01" min="0" name="price" class="form-control @error('price') is-invalid @enderror"
                                   value="{{ old('price', $course->price) }}" placeholder="0.00">
                            @error('price') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        {{-- Doctor --}}
                        <div class="form-group">
                            <label class="form-label"><i class="bi bi-person-badge"></i> Doctor (optional)</label>
                            <select name="doctor_id" class="form-select @error('doctor_id') is-invalid @enderror">
                                <option value="">— Select Doctor —</option>
                                @foreach($doctors as $doc)
                                    <option value="{{ $doc->id }}" {{ old('doctor_id', $course->doctor_id) == $doc->id ? 'selected' : '' }}>
                                        {{ $doc->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('doctor_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="text-center mt-2">
                            <a href="{{ route('courses.index') }}" class="btn btn-cancel">
                                <i class="bi bi-arrow-left me-2"></i>Cancel
                            </a>
                            <button type="submit" class="btn btn-submit">
                                <i class="bi bi-check-circle me-2"></i>Update Course
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
