@props(['validation' => true])

<div id="flash-data"
     data-status="{{ session('status') }}"
     data-error="{{ session('error') }}"
     data-validation="{{ $validation && $errors->any() ? $errors->first() : '' }}"
     hidden></div>
