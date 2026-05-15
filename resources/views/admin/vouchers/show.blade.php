<!DOCTYPE html>
<html>
<head>
    <title>Voucher Details</title>
</head>
<body>

<h1>Voucher Details</h1>

<hr>

<p>
    Voucher:
    <strong>{{ $voucher->code }}</strong>
</p>

<p>
    Package:
    {{ $voucher->package->name }}
</p>

<p>
    Status:
    {{ $voucher->status }}
</p>

<p>
    Created:
    {{ $voucher->created_at }}
</p>

</body>
</html>