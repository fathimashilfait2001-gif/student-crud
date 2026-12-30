<x-layout title="Students">
    <div class="d-flex flex-column flex-sm-row justify-content-between align-items-stretch align-items-sm-center gap-2 mb-3">
        <h1>Students</h1>
        <a href="{{ route('students.create') }}" class="btn btn-primary btn-mobile-full">Add student</a>
    </div>

    <div class="panel">
        <form method="GET" action="{{ route('students.index') }}" class="d-flex flex-column flex-sm-row gap-2 mb-3">
            <input
                type="text"
                name="search"
                value="{{ $search }}"
                class="form-control"
                placeholder="Search by name or course"
                aria-label="Search by name or course"
            >
            <div class="search-actions d-flex gap-2 flex-shrink-0">
                <button type="submit" class="btn btn-primary flex-fill">Search</button>
                <a href="{{ route('students.index') }}" class="btn btn-outline-secondary flex-fill">Clear</a>
            </div>
        </form>

        <div class="table-responsive">
            <table class="table table-bordered align-middle students-table mb-3">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>E-mail</th>
                        <th>Phone</th>
                        <th>Course</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($students as $student)
                        <tr>
                            <td data-label="Name">{{ $student->name }}</td>
                            <td data-label="E-mail">{{ $student->email }}</td>
                            <td data-label="Phone">{{ $student->phone }}</td>
                            <td data-label="Course">{{ $student->course }}</td>
                            <td data-label="Actions" class="actions-cell text-nowrap">
                                <div class="action-group">
                                    <a href="{{ route('students.show', $student) }}" class="btn btn-sm btn-outline-secondary">View</a>
                                    <a href="{{ route('students.edit', $student) }}" class="btn btn-sm btn-warning">Edit</a>
                                    <form
                                        action="{{ route('students.destroy', $student) }}"
                                        method="POST"
                                        class="d-inline"
                                        onsubmit="return confirm('Are you sure you want to delete this student?')"
                                    >
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center empty-state">No students found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-2">
            {{ $students->links() }}
        </div>
    </div>
</x-layout>
