@extends('layouts.app')

@section('title', 'Login Inventaris')

@section('content')

<div class="row justify-content-center">

    <div class="col-md-5 col-lg-4">

        <div class="card shadow-sm">

            <div class="card-body p-4">

                <h3 class="text-center fw-bold mb-2">
                    Login Inventaris
                </h3>

                <p class="text-center text-secondary mb-4">
                    Sistem Informasi Inventaris Laboratorium Komputer
                </p>

                @if ($errors->any())
                    <div class="alert alert-danger">
                        {{ $errors->first() }}
                    </div>
                @endif

                <form action="{{ route('login.process') }}" method="POST">

                    @csrf

                    <div class="mb-3">

                        <label class="form-label">
                            Email
                        </label>

                        <input
                            type="email"
                            name="email"
                            class="form-control"
                            value="{{ old('email') }}"
                            placeholder="Masukkan email"
                            required
                        >

                    </div>

                    <div class="mb-3">

                        <label class="form-label">
                            Password
                        </label>

                        <input
                            type="password"
                            name="password"
                            class="form-control"
                            placeholder="Masukkan password"
                            required
                        >

                    </div>

                    <button class="btn btn-primary w-100">
                        Login
                    </button>

                </form>

            </div>

        </div>

    </div>

</div>

@endsection