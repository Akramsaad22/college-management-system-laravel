@extends('layouts.layout.master')

@section('title', 'Courses Management')
@section('page-title', 'Courses Management')

@section('breadcrumb')
<li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
<li class="breadcrumb-item active">Courses</li>
@endsection

@section('styles')
<style>
    /* نفس الستايل بتاع صفحة الطلاب */
    .doctor-card {
        transition: all 0.3s ease;
        border-radius: 15px;
        overflow: hidden;
        border: none;
        background: white;
        box-shadow: 0 2px 10px rgba(0,0,0,0.08);
    }
    .doctor-card:hover { transform: translateY(-5px); box-shadow: 0 8px 25px rgba(0,0,0,0.15); }
    .doctor-avatar {
        width: 80px; height: 80px; border-radius: 50%;
        background: linear-gradient(135deg, #667eea, #764ba2);
        display: flex; align-items: center; justify-content: center;
        color: white; font-size: 1.8rem; font-weight: bold;
        border: 4px solid white; box-shadow: 0 4px 12px rgba(0,0,0,0.15);
    }
    .stats-card { background: linear-gradient(135deg, #667eea, #764ba2); color: white; border-radius: 15px; border: none; }
    .action-btn { border-radius: 25px; padding: 8px 16px; font-weight: 500; transition: all 0.3s ease; border: none; margin: 0 2px; }
    .btn-edit { background: linear-gradient(135deg, #ffeaa7, #fab1a0); color: #2d3436; }
    .btn-edit:hover { background: linear-gradient(135deg, #fdcb6e, #e84393); color: white; transform: scale(1.05); }
    .btn-delete { background: linear-gradient(135deg, #fd79a8, #fdcb6e); color: white; }
    .btn-delete:hover { background: linear-gradient(135deg, #e84393, #d63031); transform: scale(1.05); }
    .add-doctor-btn { background: linear-gradient(135deg, #00b894, #00cec9); border: none; border-radius: 25px; padding: 12px 30px; color: white; font-weight: 600; transition: all 0.3s ease; box-shadow: 0 4px 15px rgba(0, 184, 148, 0.3); }
    .add-doctor-btn:hover { background: linear-gradient(135deg, #00a085, #00b894); transform: translateY(-2px); box-shadow: 0 6px 20px rgba(0, 184, 148, 0.4); color: white; }
    .table-modern { border-radius: 15px; overflow: hidden; box-shadow: 0 4px 20px rgba(0,0,0,0.08); border: none; }
    .table-modern thead th { background: linear-gradient(135deg, #667eea, #764ba2); color: white; font-weight: 600; border: none; padding: 15px; text-align: center; }
    .table-modern tbody td { padding: 15px; vertical-align: middle; border-color: #f8f9fa; text-align: center; }
    .table-modern tbody tr:hover { background-color: #f8f9fa; }
    .search-box { border-radius: 25px; border: 2px solid #e9ecef; padding: 12px 20px; transition: all 0.3s ease; }
    .search-box:focus { border-color: #667eea; box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25); }
    .view-toggle { background: white; border-radius: 10px; padding: 5px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
    .view-toggle .btn { border: none; border-radius: 8px; padding: 8px 16px; margin: 0 2px; transition: all 0.3s ease; }
    .view-toggle .btn.active { background: linear-gradient(135deg, #667eea, #764ba2); color: white; }
    @keyframes fadeInUp { from { opacity: 0; transform: translateY(30px); } to { opacity: 1; transform: translateY(0); } }
    .animate-fade-in { animation: fadeInUp 0.6s ease-out; }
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
                                <i class="bi bi-journal-bookmark me-2"></i>Courses Management
                            </h2>
                            <p class="text-white-50 mb-0">
                                Manage all courses in your system efficiently.
                            </p>
                        </div>
                        <div class="col-md-4 text-end">
                            <div class="text-white">
                                <h3 class="mb-0">{{ $courses->count() }}</h3>
                                <small>Total Courses</small>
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
            <a href="{{ route('courses.create') }}" class="add-doctor-btn">
                <i class="bi bi-plus-circle me-2"></i>Add New Course
            </a>
        </div>
        <div class="col-md-6">
            <div class="d-flex justify-content-end align-items-center">
                <div class="me-3 flex-grow-1" style="max-width: 300px;">
                    <input type="text" class="form-control search-box" placeholder="Search courses..." id="searchInput">
                </div>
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
        @if($courses->count() > 0)
        <div class="card border-0 shadow-sm">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-modern mb-0" id="coursesTable">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Course Name</th>
                                <th>Price</th>
                                <th>Doctor Responsible</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                        @foreach($courses as $course)
                            <tr>
                                <td><span class="fw-bold text-primary">#{{ $course->id }}</span></td>
                                <td>{{ $course->name }}</td>
                                <td><span class="salary-badge">{{ $course->price }} EGP</span></td>
                                <td>{{ $course->doctor->name ?? '—' }}</td>
                                <td>
                                    <div class="btn-group">
                                        <a href="{{ route('courses.edit', $course->id) }}" class="action-btn btn-edit btn-sm">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <form action="{{ route('courses.destroy', $course->id) }}" method="POST" style="display:inline;" onsubmit="return confirmDelete('{{ $course->name }}');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="action-btn btn-delete btn-sm">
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
                    <i class="bi bi-journal-bookmark" style="font-size: 4rem; color: #dee2e6;"></i>
                    <h4 class="mt-3">No Courses Found</h4>
                    <p class="text-muted mb-4">Add the first course to the system.</p>
                    <a href="{{ route('courses.create') }}" class="add-doctor-btn">
                        <i class="bi bi-plus-circle me-2"></i>Add First Course
                    </a>
                </div>
            </div>
        </div>
        @endif
    </div>

    <!-- Card View -->
    <div id="cardViewContainer" style="display: none;" class="animate-fade-in">
        <div class="row">
            @foreach($courses as $course)
            <div class="col-lg-4 col-md-6 mb-4">
                <div class="doctor-card card h-100">
                    <div class="card-body text-center">
                        <div class="doctor-avatar mx-auto mb-3">
                            {{ strtoupper(substr($course->name, 0, 2)) }}
                        </div>
                        <h5 class="card-title">{{ $course->name }}</h5>
                        <p class="salary-badge">{{ $course->price }} EGP</p>
                        <div class="mb-3"><small>Doctor</small><div class="fw-bold">{{ $course->doctor->name ?? '—' }}</div></div>
                        <div class="d-flex justify-content-center gap-2">
                            <a href="{{ route('courses.edit', $course->id) }}" class="action-btn btn-edit btn-sm"><i class="bi bi-pencil"></i></a>
                            <form action="{{ route('courses.destroy', $course->id) }}" method="POST" style="display:inline;" onsubmit="return confirmDelete('{{ $course->name }}');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="action-btn btn-delete btn-sm"><i class="bi bi-trash"></i></button>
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
    function toggleView(view) {
        document.getElementById('tableViewContainer').style.display = (view === 'table') ? 'block' : 'none';
        document.getElementById('cardViewContainer').style.display = (view === 'card') ? 'block' : 'none';
        document.getElementById('tableView').classList.toggle('active', view === 'table');
        document.getElementById('cardView').classList.toggle('active', view === 'card');
        localStorage.setItem('coursesViewPreference', view);
    }
    document.getElementById('searchInput').addEventListener('keyup', function() {
        const searchTerm = this.value.toLowerCase();
        document.querySelectorAll('#coursesTable tbody tr').forEach(row => {
            row.style.display = row.textContent.toLowerCase().includes(searchTerm) ? '' : 'none';
        });
    });
    function confirmDelete(name) {
        return confirm(`Are you sure you want to delete ${name}?`);
    }
    document.addEventListener('DOMContentLoaded', function() {
        const savedView = localStorage.getItem('coursesViewPreference');
        if (savedView) toggleView(savedView);
    });
</script>
@endsection
