@extends('layouts.app')
@section('content')
    <h2>Manajemen Inventaris Buku</h2>
    @include('books.alert')
    <button class="btn btn-primary mb-3" data-bs-toggle="modal" data-bs-target="#createModal">
        Tambah Buku
    </button>
    @include('books.filter')
    @include('books.table')
    <div class="mt-3">
        {{ $books->links() }}
    </div>
@endsection
{{-- modal --}}
@include('books.modal.create')
@include('books.modal.detail')
@include('books.modal.edit')
{{-- javascript --}}
@include('books.script')
