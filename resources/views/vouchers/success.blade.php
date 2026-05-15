<!DOCTYPE html>
<html>
<head>
    <title>Voucher Generated</title>
</head>
<body>

<h1>Voucher Generated Successfully</h1>

<hr>

<h2>
    {{ $voucher->code }}
</h2>

<p>
    Package:
    {{ $voucher->package->name }}
</p>

<p>
    Status:
    {{ $voucher->status }}
</p>

<hr>

<p>
    Use this voucher on the hotspot login page.
</p>

</body>
</html>