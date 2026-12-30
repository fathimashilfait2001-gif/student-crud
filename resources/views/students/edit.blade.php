<x-layout title="Edit student">
    <div class="panel panel-narrow mx-auto">
        <h1 class="mb-3">Edit student</h1>

        <form action="{{ route('students.update', $student) }}" method="POST" novalidate>
            @csrf
            @method('PUT')
            @include('students.partials.form', ['student' => $student])
            <div class="d-flex flex-column flex-sm-row gap-2 pt-1">
                <button type="submit" class="btn btn-primary btn-mobile-full">Update student</button>
                <a href="{{ route('students.index') }}" class="btn btn-outline-secondary btn-mobile-full">Cancel</a>
            </div>
        </form>
    </div>
</x-layout>
