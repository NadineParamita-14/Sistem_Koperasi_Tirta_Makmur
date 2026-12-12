@php
  // SEMENTARA: deteksi admin dari URL /admin/*
  // (karena auth belum jalan, auth()->user() belum ada)
  $isAdmin = request()->is('admin*');
@endphp

@if($isAdmin)
  @include('partials.sidebar-admin')
@else
  @include('partials.sidebar-user')
@endif
