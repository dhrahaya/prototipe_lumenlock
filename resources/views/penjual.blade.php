@extends('layout')
@section('body')
<x-shell />
<main class="flex-1 p-4 sm:p-6 lg:p-8 space-y-6 overflow-x-hidden">
@include('pages.gallery')
@include('pages.detail')
@include('pages.upload')
@include('pages.manage')
@include('pages.leak')
@include('pages.benchmark')
@include('pages.crypto')
</main>
</div>
<script>window.BOOT = @json($boot);</script>
@foreach (['core','api','penjual','bind'] as $f)<script src="/js/{{ $f }}.js"></script>
@endforeach
@endsection
