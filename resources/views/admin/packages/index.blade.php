@extends('admin.layouts.app')

@section('content')

<h1>Package Management</h1>

<hr>

<a href="/admin/packages/create">
    Create Package
</a>

<br><br>

<table border="1" cellpadding="10">

    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Price</th>
        <th>Speed</th>
        <th>Duration</th>
        <th>MikroTik Profile</th>
    </tr>

    @foreach($packages as $package)

    <tr>

        <td>{{ $package->id }}</td>

        <td>{{ $package->name }}</td>

        <td>KES {{ $package->price }}</td>

        <td>{{ $package->speed }}</td>

        <td>{{ $package->duration_hours }} Hours</td>

        <td>{{ $package->mikrotik_profile }}</td>

    </tr>

    @endforeach

</table>

@endsection