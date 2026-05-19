<!DOCTYPE html>

<html>

<head>

    <title>

        FastNet Packages

    </title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css"
          rel="stylesheet">

</head>

<body class="bg-dark text-white">

<div class="container py-5">

    <h1 class="mb-5">

        Choose Internet Package

    </h1>

    <div class="row">

        @foreach($packages as $package)

        <div class="col-md-4 mb-4">

            <div class="card bg-secondary border-0 shadow h-100">

                <div class="card-body">

                    <h3 class="text-white">

                        {{ $package->name }}

                    </h3>

                    <p class="text-light">

                        Price:
                        KES {{ $package->price }}

                    </p>

                    <p class="text-light">

                        Speed:
                        {{ $package->speed }}

                    </p>

                    <p class="text-light">

                        Duration:
                        {{ $package->duration_hours }} Hours

                    </p>

                    <!-- FORM -->

                    <form method="GET"
                          action="/voucher/generate/{{ $package->id }}">

                        <!-- CUSTOMER -->

                        <div class="mb-3">

                            <label class="form-label text-white">

                                Select Customer

                            </label>

                            <select name="customer_id"
                                    class="form-control">

                                <option value="">

                                    Walk-in Customer

                                </option>

                                @foreach($customers as $customer)

                                <option value="{{ $customer->id }}">

                                    {{ $customer->name }}
                                    -
                                    {{ $customer->phone }}

                                </option>

                                @endforeach

                            </select>

                        </div>

                        <!-- BUTTON -->

                        <button class="btn btn-success w-100">

                            Select Package

                        </button>

                    </form>

                </div>

            </div>

        </div>

        @endforeach

    </div>

    @if(method_exists($packages, 'links'))

        <div class="d-flex justify-content-center mt-4">

            {{ $packages->links() }}

        </div>

    @endif

</div>

</body>

</html>
