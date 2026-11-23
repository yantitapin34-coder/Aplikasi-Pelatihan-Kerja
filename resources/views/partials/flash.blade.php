@if(session('success'))
    <div class="flash-masuk bg-green-50 border-l-4 border-green-500 p-4 mb-6 rounded-lg flex items-center gap-2 text-green-700">
        <i class="fas fa-check-circle"></i><span>{{ session('success') }}</span>
    </div>
@endif

@if(session('error'))
    <div class="flash-masuk bg-red-50 border-l-4 border-red-500 p-4 mb-6 rounded-lg flex items-center gap-2 text-red-700">
        <i class="fas fa-exclamation-circle"></i><span>{{ session('error') }}</span>
    </div>
@endif

@if(session('warning'))
    <div class="flash-masuk bg-yellow-50 border-l-4 border-yellow-400 p-4 mb-6 rounded-lg flex items-center gap-2 text-yellow-700">
        <i class="fas fa-exclamation-triangle"></i><span>{{ session('warning') }}</span>
    </div>
@endif
