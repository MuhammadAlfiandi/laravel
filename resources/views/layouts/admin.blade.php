@extends('layouts.app')

@section('navbar')
  @include('partials.admin-navbar')
@endsection

@section('footer')
  <footer class="bg-light-surface border-t border-light-outline-variant py-6">
    <div class="max-w-7xl mx-auto px-gutter-md md:px-gutter-xl flex flex-col sm:flex-row items-center justify-between gap-3">
      <p class="font-body text-body-md text-light-on-surface-variant" data-design-text-token="body-md">
        &copy; {{ date('Y') }} STIKES Nusantara Medika &middot; Portal Admin
      </p>
      <a href="{{ route('home') }}" class="font-label text-label-lg text-light-primary hover:underline" data-design-text-token="label-lg">Kembali ke Beranda</a>
    </div>
  </footer>
@endsection
