<x-guest-layout>

    <style>

        body {

            background:
                linear-gradient(
                    135deg,
                    #000000,
                    #071a07
                );

            min-height: 100vh;
        }

        .fastnet-card {

            background:
                rgba(255,255,255,0.08);

            backdrop-filter: blur(12px);

            border:
                1px solid rgba(255,255,255,0.1);

            border-radius: 24px;

            padding: 40px;

            box-shadow:
                0 20px 50px rgba(0,0,0,0.5);
        }

        .fastnet-title {

            font-size: 42px;

            font-weight: bold;

            color: white;
        }

        .fastnet-subtitle {

            color: #bbb;

            font-size: 15px;
        }

        .fastnet-input {

            background:
                rgba(255,255,255,0.08) !important;

            border:
                1px solid rgba(255,255,255,0.15) !important;

            color: white !important;

            border-radius: 14px !important;

            padding: 14px !important;
        }

        .fastnet-input:focus {

            border-color:
                #00c853 !important;

            box-shadow:
                0 0 0 3px rgba(0,200,83,0.2) !important;
        }

        .fastnet-btn {

            background:
                #00c853;

            border: none;

            color: white;

            padding: 14px;

            border-radius: 14px;

            width: 100%;

            font-weight: bold;

            transition: 0.3s;
        }

        .fastnet-btn:hover {

            background:
                #00a844;
        }

        .fastnet-link {

            color:
                #00e676;
        }

        .fastnet-link:hover {

            color:
                white;
        }

        label {

            color: white !important;
        }

    </style>

    <div class="min-h-screen flex items-center justify-center px-4">

        <div class="w-full max-w-md">

            <!-- BRAND -->

            <div class="text-center mb-8">

                <h1 class="fastnet-title">

                    FastNet

                </h1>

                <p class="fastnet-subtitle">

                    ISP Administration Portal

                </p>

            </div>

            <!-- CARD -->

            <div class="fastnet-card">

                <!-- Session Status -->

                <x-auth-session-status
                    class="mb-4 text-green-400"
                    :status="session('status')" />

                <form method="POST"
                      action="{{ route('login') }}">

                    @csrf

                    <!-- EMAIL -->

                    <div>

                        <x-input-label
                            for="email"
                            :value="__('Email')" />

                        <x-text-input

                            id="email"

                            class="block mt-2 w-full fastnet-input"

                            type="email"

                            name="email"

                            :value="old('email')"

                            required

                            autofocus

                            autocomplete="username" />

                        <x-input-error

                            :messages="$errors->get('email')"

                            class="mt-2 text-red-400" />

                    </div>

                    <!-- PASSWORD -->

                    <div class="mt-5">

                        <x-input-label

                            for="password"

                            :value="__('Password')" />

                        <x-text-input

                            id="password"

                            class="block mt-2 w-full fastnet-input"

                            type="password"

                            name="password"

                            required

                            autocomplete="current-password" />

                        <x-input-error

                            :messages="$errors->get('password')"

                            class="mt-2 text-red-400" />

                    </div>

                    <!-- REMEMBER -->

                    <div class="block mt-5">

                        <label for="remember_me"

                               class="inline-flex items-center">

                            <input

                                id="remember_me"

                                type="checkbox"

                                class="rounded border-gray-300 text-green-600 shadow-sm focus:ring-green-500"

                                name="remember">

                            <span class="ms-2 text-sm text-gray-300">

                                {{ __('Remember me') }}

                            </span>

                        </label>

                    </div>

                    <!-- ACTIONS -->

                    <div class="mt-6">

                        <button class="fastnet-btn">

                            {{ __('Log in') }}

                        </button>

                    </div>

                    <!-- FORGOT -->

                    @if (Route::has('password.request'))

                        <div class="text-center mt-5">

                            <a class="text-sm fastnet-link"

                               href="{{ route('password.request') }}">

                                {{ __('Forgot your password?') }}

                            </a>

                        </div>

                    @endif

                </form>

            </div>

        </div>

    </div>

</x-guest-layout>