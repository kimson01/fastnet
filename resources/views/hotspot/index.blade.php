<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>

        FastNet WiFi

    </title>

    @vite([
        'resources/css/app.css',
        'resources/js/app.js'
    ])
<link
    href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
    rel="stylesheet">
    <style>

        body {

            background: #000;

            color: white;

            font-family: Arial, sans-serif;
        }

        .hero {

            min-height: 300px;

            display: flex;

            justify-content: center;

            align-items: center;

            flex-direction: column;

            text-align: center;

            padding: 60px 20px;
        }

        .hero h1 {

            font-size: 60px;

            font-weight: bold;
        }

        .hero p {

            color: #ccc;

            font-size: 18px;
        }

        .package-card {

            background: white;

            color: black;

            border-radius: 20px;

            padding: 30px;

            transition: 0.3s;

            height: 100%;
        }

        .package-card:hover {

            transform: translateY(-5px);

            box-shadow:
                0 20px 40px rgba(0,255,100,0.2);
        }

        .price {

            color: green;

            font-size: 40px;

            font-weight: bold;
        }

        .buy-btn {

            background: green;

            border: none;

            width: 100%;

            padding: 12px;

            border-radius: 10px;

            color: white;

            font-weight: bold;
        }

        .buy-btn:hover {

            background: #00aa44;
        }

    </style>

</head>

<body>

<!-- HERO -->

<section class="hero">

    <h1>

        FastNet WiFi

    </h1>

    <p>

        Fast • Secure • Unlimited Internet

    </p>

</section>

<!-- PACKAGES -->

<div class="container pb-5">

    <div class="row g-4">

        @foreach($packages as $package)

        <div class="col-md-4">

            <div class="package-card">

                <!-- NAME -->

                <h3 class="mb-3">

                    {{ $package->name }}

                </h3>

                <!-- SPEED -->

                <p>

                    Speed:
                    <strong>

                        {{ $package->speed }}

                    </strong>

                </p>

                <!-- DURATION -->

                <p>

                    Duration:
                    <strong>

                        {{ $package->duration_hours }}
                        Hours

                    </strong>

                </p>

                <!-- PRICE -->

                <div class="price mb-4">

                    KES {{ $package->price }}

                </div>

                <!-- BUTTON -->

                <button class="buy-btn"

        data-bs-toggle="modal"

        data-bs-target="#paymentModal"

        data-package-id="{{ $package->id }}"

        data-package-name="{{ $package->name }}"

        data-package-price="{{ $package->price }}">

    Buy Package

</button>

            </div>

        </div>

        @endforeach

    </div>

    <div class="d-flex justify-content-center mt-4">

        {{ $packages->links() }}

    </div>

</div>
<!-- PAYMENT MODAL -->

<div class="modal fade"

     id="paymentModal"

     tabindex="-1">

    <div class="modal-dialog modal-dialog-centered">

        <div class="modal-content border-0 rounded-4">

            <div class="modal-header border-0">

                <h5 class="modal-title">

                    Complete Payment

                </h5>

                <button type="button"

                        class="btn-close"

                        data-bs-dismiss="modal">

                </button>

            </div>

            <div class="modal-body">

                <!-- PACKAGE -->

                <div class="mb-3">

                    <label class="form-label">

                        Selected Package

                    </label>

                    <input type="text"

                           id="packageName"

                           class="form-control"

                           readonly>

                </div>

                <!-- PRICE -->

                <div class="mb-3">

                    <label class="form-label">

                        Amount

                    </label>

                    <input type="text"

                           id="packagePrice"

                           class="form-control"

                           readonly>

                </div>

                <!-- PHONE -->

                <div class="mb-4">

                    <label class="form-label">

                        M-Pesa Number

                    </label>

                    <input type="text"

                           id="phone"

                           class="form-control"

                           placeholder="2547XXXXXXXX">

                </div>

                <!-- BUTTON -->

                <button class="btn btn-success w-100"

                        id="payButton">

                    Pay & Connect

                </button>

            </div>

        </div>

    </div>

</div>

<!-- SUCCESS MODAL -->

<div class="modal fade"

     id="successModal"

     tabindex="-1">

    <div class="modal-dialog modal-dialog-centered">

        <div class="modal-content border-0 rounded-4 text-center p-4">

            <h2 class="text-success mb-3">

                Payment Successful

            </h2>

            <p>

                Connecting your internet...

            </p>

            <button class="btn btn-success"

                    data-bs-dismiss="modal">

                Continue

            </button>

        </div>

    </div>

</div>

<!-- FAILED MODAL -->

<div class="modal fade"

     id="failedModal"

     tabindex="-1">

    <div class="modal-dialog modal-dialog-centered">

        <div class="modal-content border-0 rounded-4 text-center p-4">

            <h2 class="text-danger mb-3">

                Payment Failed

            </h2>

            <p>

                Please retry payment.

            </p>

            <button class="btn btn-danger"

                    data-bs-dismiss="modal">

                Retry

            </button>

        </div>

    </div>

</div>
<script>

    let selectedPackageId = null;

    /**
     * PACKAGE BUTTONS
     */

    document.querySelectorAll('.buy-btn')

        .forEach(button => {

            button.addEventListener(

                'click',

                function () {

                    selectedPackageId =

                        this.dataset.packageId;

                    document.getElementById(

                        'packageName'

                    ).value =

                        this.dataset.packageName;

                    document.getElementById(

                        'packagePrice'

                    ).value =

                        'KES ' +

                        this.dataset.packagePrice;
                }
            );
        });

    /**
     * REAL PAYMENT FLOW
     */

    document.getElementById('payButton')

        .addEventListener(

            'click',

            function () {

                let phone =

                    document.getElementById(
                        'phone'
                    ).value;

                if(phone.length < 10)
                {
                    alert(
                        'Enter valid phone number'
                    );

                    return;
                }

                /**
                 * BUTTON STATE
                 */

                this.innerHTML =
                    'Processing Payment...';

                this.disabled = true;

                /**
                 * AJAX REQUEST
                 */

                fetch('/hotspot/pay', {

                    method: 'POST',

                    headers: {

                        'Content-Type':
                            'application/json',

                        'X-CSRF-TOKEN':
                            '{{ csrf_token() }}'
                    },

                    body: JSON.stringify({

                        package_id:
                            selectedPackageId,

                        phone:
                            phone
                    })
                })

                .then(response => response.json())

                .then(data => {

                    bootstrap.Modal.getInstance(

                        document.getElementById(
                            'paymentModal'
                        )

                    ).hide();

                    /**
                     * SUCCESS
                     */

                    if(data.success)
                    {
                        new bootstrap.Modal(

                            document.getElementById(
                                'successModal'
                            )

                        ).show();

                        /**
                         * AUTO LOGIN
                         */

                        setTimeout(() => {

                            let form =
                                document.createElement(
                                    'form'
                                );

                            form.method = 'POST';

                            form.action =
                                'http://192.168.56.2/login';

                            /**
                             * USERNAME
                             */

                            let username =
                                document.createElement(
                                    'input'
                                );

                            username.name =
                                'username';

                            username.value =
                                data.username;

                            form.appendChild(
                                username
                            );

                            /**
                             * PASSWORD
                             */

                            let password =
                                document.createElement(
                                    'input'
                                );

                            password.name =
                                'password';

                            password.value =
                                data.password;

                            form.appendChild(
                                password
                            );

                            document.body.appendChild(
                                form
                            );

                            form.submit();

                        }, 2000);
                    }
                    else
                    {
                        new bootstrap.Modal(

                            document.getElementById(
                                'failedModal'
                            )

                        ).show();
                    }

                    /**
                     * RESET BUTTON
                     */

                    document.getElementById(

                        'payButton'

                    ).innerHTML =
                        'Pay & Connect';

                    document.getElementById(

                        'payButton'

                    ).disabled = false;
                })

                .catch(error => {

                    console.error(error);

                    new bootstrap.Modal(

                        document.getElementById(
                            'failedModal'
                        )

                    ).show();

                    document.getElementById(

                        'payButton'

                    ).innerHTML =
                        'Pay & Connect';

                    document.getElementById(

                        'payButton'

                    ).disabled = false;
                });
            }
        );

</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
