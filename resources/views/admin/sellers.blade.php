@extends('layouts.app')
@section('title','Sellers')
@section('content')
<h2>Sellers List</h2>
<table class="table table-bordered">
<tr><th>ID</th><th>Name</th><th>Email</th><th>Mobile</th></tr>
@foreach($sellers as $s)
<tr>
<td>{{ $s->id }}</td>
<td>{{ $s->name }}</td>
<td>{{ $s->email }}</td>
<td>{{ $s->mobile }}</td>
</tr>
@endforeach
</table>
@endsection
