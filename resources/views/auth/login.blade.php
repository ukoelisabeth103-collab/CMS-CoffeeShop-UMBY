@extends('layouts.guest')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-5 col-lg-4">
            
            <div class="text-center mb-4 text-white">
                <h1 class="fw-bold"><i class="fa-solid fa-mug-hot me-2"></i>Coffee Shop</h1>
                <p class="text-muted text-light-50">Management System</p>
            </div>

            <div class="card shadow-lg">
                <div class="card-header text-white text-center py-3">
                    <h5 class="mb-0 fw-semibold"><i class="fa-solid fa-lock me-2"></i>Login Admin</h5>
                </div>
                
                <div class="card-body p-4">
                    
                    @if ($errors->any())
                        <div class="alert alert-danger py-2 px-3 mb-3" role="alert">
                            <ul class="mb-0 ps-3 small">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('login') }}">
                        @csrf

                        <div class="mb-3">
                            <label for="email" class="form-label text-secondary small fw-medium">Alamat Email</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0"><i class="fa-solid fa-envelope text-muted"></i></span>
                                <input type="email" 
                                       name="email" 
                                       id="email" 
                                       class="form-control bg-light border-start-0 ps-0" 
                                       placeholder="admin@kopi.com" 
                                       value="{{ old('email') }}" 
                                       required 
                                       autofocus>
                            </div>
                        </div>

                        <div class="mb-4">
                            <div class="d-flex justify-content-between align-items-center">
                                <label for="password" class="form-label text-secondary small fw-medium mb-1">Password</label>
                            </div>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0"><i class="fa-solid fa-key text-muted"></i></span>
                                <input type="password" 
                                       name="password" 
                                       id="password" 
                                       class="form-control bg-light border-start-0 ps-0" 
                                       placeholder="••••••••" 
                                       required>
                            </div>
                        </div>

                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-coffee py-2 fw-semibold">
                                Masuk <i class="fa-solid fa-arrow-right-to-bracket ms-2"></i>
                            </button>
                        </div>
                    </form>

                </div>
            </div>
            
            <div class="text-center mt-3">
                <a href="{{ route('home') }}" class="text-decoration-none text-muted small"><i class="fa-solid fa-arrow-left me-1"></i> Kembali ke Beranda</a>
            </div>

        </div>
    </div>
</div>
@endsection