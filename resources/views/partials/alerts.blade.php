@if(session('success'))
    <div class="print:hidden mb-5 rounded-md bg-emerald-950/60 border border-emerald-800/80 px-4 py-3 text-sm text-emerald-200 flex items-center gap-2.5">
        <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 shrink-0"></span>
        <span>{{ session('success') }}</span>
    </div>
@endif

@if(session('error'))
    <div class="print:hidden mb-5 rounded-md bg-red-950/60 border border-red-800/80 px-4 py-3 text-sm text-red-200 flex items-center gap-2.5">
        <span class="w-1.5 h-1.5 rounded-full bg-red-400 shrink-0"></span>
        <span>{{ session('error') }}</span>
    </div>
@endif

@if($errors->any())
    <div class="print:hidden mb-5 rounded-md bg-red-950/60 border border-red-800/80 px-4 py-3 text-sm text-red-200">
        <p class="font-medium text-red-100 mb-1">Terjadi kesalahan:</p>
        <ul class="list-disc list-inside space-y-0.5 text-xs text-red-200/90">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif