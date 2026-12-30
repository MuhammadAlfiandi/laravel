@extends('layouts.app')

@section('title', 'Login Admin')
@section('meta_description', 'Halaman login admin STIKES Nusantara Medika.')

@section('content')
<section class="min-h-[calc(100vh-5rem)] bg-light-surface-container-low py-12 md:py-section flex items-center">
  <div class="max-w-7xl mx-auto px-gutter-md md:px-gutter-xl w-full">
    <div class="max-w-md mx-auto">
      <div class="bg-light-surface border border-light-outline-variant rounded-xl shadow-sm p-gutter-lg md:p-8">
        <div class="flex flex-col items-center text-center mb-8">
          <div class="w-14 h-14 rounded-md bg-light-primary text-light-on-primary flex items-center justify-center mb-4">
            <span class="material-symbols-outlined text-[28px]" aria-hidden="true">admin_panel_settings</span>
          </div>
          <p class="font-label text-label-sm text-light-primary tracking-wide uppercase mb-2" data-design-text-token="label-sm">Portal Admin</p>
          <h1 class="font-headline text-headline-lg-mobile md:text-headline-lg text-light-on-surface" data-design-text-token="headline-lg">Login Admin</h1>
          <p class="font-body text-body-md text-light-on-surface-variant mt-2" data-design-text-token="body-md">Masuk untuk mengelola data website STIKES Nusantara Medika.</p>
        </div>

        @if ($errors->any())
          <div class="mb-6 rounded-md border border-light-error/20 bg-light-error-container px-4 py-3 text-light-on-error-container" role="alert">
            <div class="flex items-start gap-3">
              <span class="material-symbols-outlined text-[20px] mt-0.5" aria-hidden="true">error</span>
              <div class="font-body text-body-md" data-design-text-token="body-md">
                {{ $errors->first() }}
              </div>
            </div>
          </div>
        @endif

        @if (session('status'))
          <div class="mb-6 rounded-md border border-light-outline-variant bg-light-primary-container px-4 py-3 text-light-on-primary-container">
            <p class="font-body text-body-md" data-design-text-token="body-md">{{ session('status') }}</p>
          </div>
        @endif

        <form method="POST" action="{{ route('login.attempt') }}" class="flex flex-col gap-5">
          @csrf

          <div>
            <label for="email" class="block font-label text-label-lg text-light-on-surface mb-2" data-design-text-token="label-lg">Email</label>
            <div class="relative">
              <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-light-on-surface-variant text-[20px]" aria-hidden="true">mail</span>
              <input
                id="email"
                name="email"
                type="email"
                value="{{ old('email') }}"
                required
                autofocus
                autocomplete="email"
                placeholder="admin@stikesnusantara.ac.id"
                class="w-full h-12 pl-11 pr-4 rounded-md border border-light-outline-variant bg-light-surface text-light-on-surface font-body text-body-md placeholder:text-light-outline focus:outline-none focus:ring-2 focus:ring-light-primary/20 focus:border-light-primary transition-colors duration-state-change ease-state-change"
                data-design-text-token="body-md"
              >
            </div>
          </div>

          <div>
            <label for="password" class="block font-label text-label-lg text-light-on-surface mb-2" data-design-text-token="label-lg">Password</label>
            <div class="relative">
              <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-light-on-surface-variant text-[20px]" aria-hidden="true">lock</span>
              <input
                id="password"
                name="password"
                type="password"
                required
                autocomplete="current-password"
                placeholder="Masukkan password"
                class="w-full h-12 pl-11 pr-4 rounded-md border border-light-outline-variant bg-light-surface text-light-on-surface font-body text-body-md placeholder:text-light-outline focus:outline-none focus:ring-2 focus:ring-light-primary/20 focus:border-light-primary transition-colors duration-state-change ease-state-change"
                data-design-text-token="body-md"
              >
            </div>
          </div>

          <div class="flex items-center justify-between gap-4">
            <label class="inline-flex items-center gap-2 cursor-pointer">
              <input type="checkbox" name="remember" value="1" class="w-4 h-4 rounded border-light-outline-variant text-light-primary focus:ring-light-primary/30" {{ old('remember') ? 'checked' : '' }}>
              <span class="font-body text-body-md text-light-on-surface-variant" data-design-text-token="body-md">Ingat saya</span>
            </label>
          </div>

          <button type="submit" class="inline-flex items-center justify-center gap-gutter-sm w-full h-12 px-gutter-lg rounded-md bg-light-primary text-light-on-primary font-label text-label-lg shadow-sm hover:opacity-95 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-light-primary transition-colors duration-state-change ease-state-change">
            <span class="material-symbols-outlined text-[20px]" aria-hidden="true">login</span>
            <span data-design-text-token="label-lg">Masuk</span>
          </button>
        </form>

        <div class="mt-6 pt-6 border-t border-light-outline-variant">
          <p class="font-body text-body-md text-light-on-surface-variant text-center" data-design-text-token="body-md">
            Kembali ke <a href="{{ route('home') }}" class="text-light-primary font-semibold hover:underline">Beranda</a>
          </p>
        </div>
      </div>

      <p class="mt-4 text-center font-body text-body-md text-light-on-surface-variant" data-design-text-token="body-md">
        Akun default: <span class="font-mono text-mono-sm text-light-on-surface">admin@stikesnusantara.ac.id</span> / <span class="font-mono text-mono-sm text-light-on-surface">password</span>
      </p>
    </div>
  </div>
</section>
@endsection
