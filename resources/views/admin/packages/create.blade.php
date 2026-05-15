@extends('admin.layouts.app')

@section('content')

<h1>Create Package</h1>

<hr>

<form method="POST" action="/admin/packages/store">

    @csrf

    <p>
        Name
    </p>

    <input type="text" name="name">

    <p>
        Price
    </p>

    <input type="text" name="price">

    <p>
        Speed
    </p>

    <input type="text" name="speed">

    <p>
        Duration Hours
    </p>

    <input type="text" name="duration_hours">

    <p>
        MikroTik Profile
    </p>

    <input type="text" name="mikrotik_profile">

    <br><br>

    <button type="submit">
        Create Package
    </button>

</form>

@endsection