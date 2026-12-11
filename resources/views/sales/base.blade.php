@extends(auth()->user()->role === 'admin' ? 'layouts.admin' : 'layouts.kasir')
@push('styles')<link rel="stylesheet" href="{{ asset('assets/css/sales.css') }}">@endpush
@section('content')
<div class="sales-page">
@if(session('success'))<p class="sale-message">{{ session('success') }}</p>@endif
@if($errors->any())<div class="sale-error">@foreach($errors->all() as $error)<p>{{ $error }}</p>@endforeach</div>@endif
@yield('sales')
</div>
@endsection
