@props([
    'name' => '',
    'label' => '',
    'type' => 'text',
    'required' => false,
    'placeholder' => '',
    'value' => null,
    'options' => [], // For select inputs
])

@php
$inputClasses = 'form-control bg-dark text-white border-secondary';
$labelClasses = 'form-label text-white';
$requiredMarkup = $required ? '<span class="text-danger">*</span>' : '';
@endphp

<div class="mb-4">

    @if($label)
    <label class="{{ $labelClasses }}">
        {{ $label }} {!! $requiredMarkup !!}
    </label>
    @endif

    @if($type === 'textarea')

    <textarea name="{{ $name }}"
              class="{{ $inputClasses }}"
              rows="3"
              {{ $required ? 'required' : '' }}
              {{ $placeholder ? 'placeholder="'.$placeholder.'"' : '' }}>{{ old($name, $value) ?? '' }}</textarea>

    @elseif($type === 'select')

    <select name="{{ $name }}"
            class="{{ $inputClasses }}"
            {{ $required ? 'required' : '' }}>

        @if(empty($options))
        <option value="">Select {{ $label }}</option>
        @endif

        @foreach($options as $value => $label)
        <option value="{{ $value }}"
                {{ old($name, $value) === $value ? 'selected' : '' }}>
            {{ $label }}
        </option>
        @endforeach

    </select>

    @else

    <input type="{{ $type }}"
           name="{{ $name }}"
           class="{{ $inputClasses }}"
           value="{{ old($name, $value) ?? '' }}"
           {{ $required ? 'required' : '' }}
           {{ $placeholder ? 'placeholder="'.$placeholder.'"' : '' }}>

    @endif

    @error($name)
    <div class="invalid-feedback d-block">
        {{ $message }}
    </div>
    @enderror

</div>