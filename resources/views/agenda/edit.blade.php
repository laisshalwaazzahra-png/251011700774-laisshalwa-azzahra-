@extends('layouts.app')
@section('title','Edit Agenda')
@section('content')
<div class="card border-0 shadow-sm"><div class="card-body"><h4 class="mb-3">Edit Agenda Kegiatan ({{ $agenda->kode }})</h4>
<form method="POST" action="{{ route('agenda.update',$agenda) }}" enctype="multipart/form-data">@csrf @method('PUT') @include('agenda._form')</form></div></div>
@endsection
