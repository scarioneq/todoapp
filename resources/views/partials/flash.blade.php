@if(session('success') || session('status'))
    <div class="mb-4 rounded-lg px-4 py-3 text-sm accent-soft-bg accent-text">
        {{ session('success') ?? session('status') }}
    </div>
@endif

@if($errors->any())
    <div class="mb-4 rounded-lg px-4 py-3 text-sm" style="background: #fee2e2; color: #991b1b">
        <ul class="space-y-0.5 list-disc list-inside">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
