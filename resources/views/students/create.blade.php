<x-layout title="Add student">
    <div class="panel panel-narrow mx-auto">
        <h1 class="mb-3">Add student</h1>

        <form action="{{ route('students.store') }}" method="POST" novalidate>
            @csrf
            @include('students.partials.form', ['student' => null])
            <div class="d-flex flex-column flex-sm-row gap-2 pt-1">
                <button type="submit" class="btn btn-primary btn-mobile-full">Save student</button>
                <a href="{{ route('students.index') }}" class="btn btn-outline-secondary btn-mobile-full">Cancel</a>
            </div>
        </form>
    </div>
</x-layout>
