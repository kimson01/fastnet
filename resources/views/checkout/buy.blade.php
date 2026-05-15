<!DOCTYPE html>
<html>
<head>
    <title>Checkout</title>
</head>
<body>

<h1>Checkout</h1>

<hr>

<h2>{{ $package->name }}</h2>

<p>Price: KES {{ $package->price }}</p>

<p>Speed: {{ $package->speed }}</p>

<p>Duration: {{ $package->duration_hours }} Hours</p>

<hr>

<a href="/voucher/generate/{{ $package->id }}">

    <button>
        Pay & Generate Voucher
    </button>

</a>

</body>
</html>