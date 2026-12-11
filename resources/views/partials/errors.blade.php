@if ($errors->any())
    <div class="alert alert-error" role="alert">
        <strong>Please fix these items:</strong>
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif