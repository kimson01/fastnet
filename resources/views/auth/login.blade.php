
@extends('layouts.guest')

@section('content')

<div class="min-vh-100 d-flex align-items-center justify-content-center"
     style="
        background:
        linear-gradient(
            135deg,
            #050505,
            #0b0b0b,
            #101010
        );
     ">

    <div class="card border-0 shadow-lg"
         style="
            width: 420px;
            border-radius: 28px;
            background: rgba(20,20,20,0.94);
            border: 1px solid rgba(255,255,255,0.05);
            backdrop-filter: blur(20px);
         ">

        <div class="card-body p-5">

            <!-- LOGO AREA -->

            <div class="text-center mb-4">

                <!-- FULL LOGO -->

                <img src="{{ asset('images/logofastnet.png') }}"
                     alt="FastNet Logo"
                     class="img-fluid mb-3"
                     style="
                        width: 140px;
                        object-fit: contain;
                        filter:
                            drop-shadow(
                                0 0 25px rgba(34,197,94,0.18)
                            );
                     ">

                <!-- TITLE -->

                <h2 class="fw-bold text-white mb-2"
                    style="
                        letter-spacing: 0.5px;
                    ">

                    FastNet

                </h2>

                <!-- SUBTITLE -->

                <p style="
                    color:#9ca3af;
                    font-size:14px;
                    letter-spacing:0.5px;
                ">

                    ISP Billing & Network Control

                </p>

            </div>

            <!-- SUCCESS -->

            @if(session('status'))

                <div class="alert alert-success border-0 rounded-4">

                    {{ session('status') }}

                </div>

            @endif

            <!-- LOGIN FORM -->

            <form method="POST"
                  action="{{ route('login') }}">

                @csrf

                <!-- EMAIL -->

                <div class="mb-3">

                    <label class="text-light mb-2">

                        Email Address

                    </label>

                    <input type="email"
                           name="email"
                           class="form-control"
                           required
                           style="
                                background:#111;
                                border:1px solid #222;
                                color:white;
                                height:52px;
                                border-radius:14px;
                           ">

                </div>

                <!-- PASSWORD -->

                <div class="mb-4">

                    <label class="text-light mb-2">

                        Password

                    </label>

                    <input type="password"
                           name="password"
                           class="form-control"
                           required
                           style="
                                background:#111;
                                border:1px solid #222;
                                color:white;
                                height:52px;
                                border-radius:14px;
                           ">

                </div>

                <!-- BUTTON -->

                <div class="d-grid">

                    <button type="submit"
                            class="btn btn-lg fw-bold"
                            style="
                                background:
                                    linear-gradient(
                                        135deg,
                                        #16a34a,
                                        #22c55e
                                    );

                                border:none;

                                color:white;

                                height:52px;

                                border-radius:14px;

                                transition:0.3s ease;
                            ">

                        LOGIN

                    </button>

                </div>

            </form>

        </div>

    </div>

</div>

@endsection

