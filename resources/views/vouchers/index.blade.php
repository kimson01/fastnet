<!DOCTYPE html>
<html>
<head>
    <title>FastNet Packages</title>
</head>
<body>

<h1>Choose Internet Package</h1>

@foreach($packages as $package)

<div style="border:1px solid #ccc; padding:20px; margin-bottom:20px;">

    <h2>{{ $package->name }}</h2>

    <p>Price: KES {{ $package->price }}</p>

    <p>Speed: {{ $package->speed }}</p>

    <p>Duration: {{ $package->duration_hours }} Hours</p>

    <a href="/checkout/{{ $package->id }}">

        <button>
            Select Package
        </button>

    </a>

</div>

@endforeach

</body>
</html>