@extends('layouts.app')

@section('title', 'Student List')
@section('content')
<div class="container mt-4">
    <h2 class="mb-4 text-white">Student List</h2>
    <a href="{{ route('students.create') }}" class="btn btn-outline-info mb-3">Add Student</a>
    @session('success')
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <strong>success!</strong> {{ $value }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endsession
<table class="table table-bordered table-dark table-striped">
    <thead>
        <tr>
            <th>#</th>
            <th>Name</th>
            <th>Email</th>
            <th>Phone</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>

        @forelse ($students as $student)



        <tr>
            <td>{{ $student->id }}</td>
            <td>{{ $student->name }}</td>
            <td>{{ $student->email }}</td>
            <td>{{ $student->phone }}</td>
            <td>
                <a href="{{ route('students.show', $student->id) }}" class="btn btn-outline-warning">View</a>
                <a href="{{ route('students.edit', $student->id) }}" class="btn btn-outline-info">Edit</a>
                <form action="{{ route('students.destroy', $student->id) }}" method="POST" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-outline-danger"
                        onclick="return confirm('are you sure??')"
                    >Delete</button>
                </form>

                {{-- <button type="button" class="btn btn-outline-danger"
                    data-bs-toggle="modal"
                    data-bs-target="#deleteStudentModal"
                    data-id="{{ $student->id }}"
                >Delete</button> --}}
                {{-- <button type="button" class="btn btn-outline-danger"
                    data-bs-toggle="modal"
                    data-bs-target="#deleteStudentModal"
                   data-route="{{ route('students.destroy', $student->id) }}"
                >Delete</button> --}}
            </td>
        </tr>

        @empty
        <tr>
            <td colspan="5" class="text-center">No students found.</td>
        </tr>

        @endforelse

        </tbody>
    </table>


    qqq 
    {{-- Pagination --}}
    <div class="d-flex justify-content-end mt-4">
        {{ $students->links('vendor.pagination.bootstrap-5')}}
    </div>
</div>

<div class="modal fade" id="deleteStudentModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content bg-dark text-white">
            <div class="modal-header border border-0">
                <h5 class="modal-title">Confirm Deletion</h5>
                <button 
                type="button" class="btn-close btn-close-white"
                 data-bs-dismiss="modal"
                  aria-label="Close"
                  ></button>
            </div>
            <div class="modal-body">
                <p>Are you sure you want to delete this student?</p>
                <p>this action cannot be undone.</p>
            </div>
            <div class="modal-footer border border-0">
                <button type="button"
                 class="btn btn-outline-light"
                  data-bs-dismiss="modal"
                  >
                  Cancel
                </button>
                <form id="deleteForm" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">
                        Delete
                    </button>
                </form>
            </div>
        </div>
    </div>
    
</div>

@endsection
@section('scripts')

{{-- <script>
    document.addEventListener('DOMContentLoaded', function () {
        const deleteButtons = document.querySelectorAll('.delete-btn');
        const deleteForm = document.getElementById('deleteForm');

        deleteButtons.forEach(button =>{
            button.addEventListener('click', function(){
                const studentId = this.dataset.id;
                deleteForm.action = `/students/${studentId}`;
            });
        });
    });
</script> --}}
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const deleteButtons = document.querySelectorAll('.delete-btn');
        const deleteForm = document.getElementById('deleteForm');

        deleteButtons.forEach(button =>{
            button.addEventListener('click', function(){
                const deleteUrl = this.dataset.route;
                deleteForm.action = deleteUrl;
            });
        });
    });
</script>

@endsection