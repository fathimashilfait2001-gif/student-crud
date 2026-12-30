<x-layout title="Student details">
    <div class="panel panel-narrow mx-auto">
        <h1 class="mb-3">Student details</h1>

        <table class="table detail-table mb-3">
            <tr>
                <th>Name</th>
                <td>{{ $student->name }}</td>
            </tr>
            <tr>
                <th>E-mail</th>
                <td>{{ $student->email }}</td>
            </tr>
            <tr>
                <th>Phone</th>
                <td>{{ $student->phone }}</td>
            </tr>
            <tr>
                <th>Course</th>
                <td>{{ $student->course }}</td>
            </tr>
        </table>

        <div class="d-flex flex-column flex-sm-row gap-2">
            <a href="{{ route('students.edit', $student) }}" class="btn btn-primary btn-mobile-full">Edit</a>
            <a href="{{ route('students.index') }}" class="btn btn-outline-secondary btn-mobile-full">Back</a>
        </div>
    </div>
</x-layout>
