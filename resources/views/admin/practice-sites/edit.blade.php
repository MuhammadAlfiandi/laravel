@extends('layouts.admin')

@section('title', 'Edit Lahan Praktik')
@section('meta_description', 'Edit data lahan praktik STIKES Nusantara Medika.')

@section('content')
<section class="bg-light-surface-container-low border-b border-light-outline-variant py-8 md:py-10">
  <div class="max-w-7xl mx-auto px-gutter-md md:px-gutter-xl">
    <p class="font-label text-label-sm text-light-primary tracking-wide uppercase mb-2" data-design-text-token="label-sm">Portal Admin</p>
    <h1 class="font-headline text-headline-lg-mobile md:text-headline-lg text-light-on-surface" data-design-text-token="headline-lg">Edit Lahan Praktik</h1>
    <p class="font-body text-body-lg text-light-on-surface-variant mt-2" data-design-text-token="body-lg">Perbarui data lahan praktik <span class="font-semibold text-light-on-surface">{{ $practiceSite->name }}</span>.</p>
  </div>
</section>

<section class="py-8 md:py-10">
  <div class="max-w-3xl mx-auto px-gutter-md md:px-gutter-xl">
    <div class="bg-light-surface border border-light-outline-variant rounded-xl shadow-sm p-gutter-lg md:p-8">
      <form method="POST" action="{{ route('admin.practice-sites.update', $practiceSite) }}" class="flex flex-col gap-gutter-md">
        @csrf
        @method('PUT')
        @include('admin.practice-sites._form', ['practiceSite' => $practiceSite, 'submitLabel' => 'Simpan Perubahan'])
      </form>
    </div>
  </div>
</section>
@endsection
