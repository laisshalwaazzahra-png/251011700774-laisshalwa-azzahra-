@extends('layouts.app')
@section('title','Tambah Agenda')
@section('content')
<div class="card border-0 shadow-sm"><div class="card-body"><h4 class="mb-3">Tambah Agenda Kegiatan</h4>
<form method="POST" action="{{ route('agenda.store') }}" enctype="multipart/form-data">@csrf @include('agenda._form')</form></div></div>
@endsection
