<!DOCTYPE html>
<html>
<head>

    <title>
        Invoice {{ $invoice->invoice_number }}
    </title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

</head>
<body class="bg-white">

<div class="container py-5">

    <div class="card border-0 shadow-lg rounded-4">

        <div class="card-body p-5">

            <div class="d-flex justify-content-between align-items-center mb-5">

                <div>

                    <img src="{{ asset('assets/logofastnet.png') }}"
                         style="width:120px;">

                    <h2 class="fw-bold mt-3">

                        FastNet ISP

                    </h2>

                </div>

                <div class="text-end">

                    <h3 class="fw-bold">

                        INVOICE

                    </h3>

                    <p>

                        {{ $invoice->invoice_number }}

                    </p>

                </div>

            </div>

            <div class="row mb-5">

                <div class="col-md-6">

                    <h6 class="text-secondary">
                        Customer
                    </h6>

                    <h4>

                        {{ $invoice->customer->full_name ?? 'Walk-in Customer' }}

                    </h4>

                    <p>

                        {{ $invoice->customer->phone ?? '' }}

                    </p>

                </div>

</html>