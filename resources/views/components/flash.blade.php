@if (session('status'))
    <div class="flash flash--ok" role="status">{{ session('status') }}</div>
@endif
{{-- Auf Fehlerseiten ohne Sitzung gibt es kein $errors. --}}
@if (isset($errors) && $errors->any())
    <div class="flash flash--error" role="alert">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
