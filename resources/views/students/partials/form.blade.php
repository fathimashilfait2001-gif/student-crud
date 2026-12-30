@php
    $fields = [
        'name' => ['label' => 'Name', 'type' => 'text'],
        'email' => ['label' => 'E-mail', 'type' => 'email'],
        'phone' => ['label' => 'Phone', 'type' => 'text'],
        'course' => ['label' => 'Course', 'type' => 'text'],
    ];
@endphp

@foreach ($fields as $field => $config)
    <div class="mb-3">
        <label class="form-label" for="{{ $field }}">{{ $config['label'] }}</label>
        <input
            type="{{ $config['type'] }}"
            id="{{ $field }}"
            name="{{ $field }}"
            value="{{ old($field, $student?->$field ?? '') }}"
            class="form-control @error($field) is-invalid @enderror"
        >
        @error($field)
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
@endforeach
