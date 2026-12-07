@if (session('success'))
    <div class="alert alert-success"><i class="fas fa-check-circle mr-2"></i>{{ session('success') }}</div>
@endif
@if (session('error'))
    <div class="alert alert-danger"><i class="fas fa-exclamation-circle mr-2"></i>{{ session('error') }}</div>
@endif
@if (session('warning'))
    <div class="alert alert-warning"><i class="fas fa-exclamation-triangle mr-2"></i>{{ session('warning') }}</div>
@endif
@if ($errors->any())
    <div class="alert alert-danger">
        <i class="fas fa-exclamation-circle mr-2"></i>{{ $errors->first() }}
    </div>
@endif