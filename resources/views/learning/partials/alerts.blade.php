@if (session('status'))
    <div class="mb-6">
        <x-ui.alert variant="success">{{ session('status') }}</x-ui.alert>
    </div>
@endif

@if ($errors->any())
    <div class="mb-6">
        <x-ui.alert variant="danger">{{ $errors->first() }}</x-ui.alert>
    </div>
@endif
