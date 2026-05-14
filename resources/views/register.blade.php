<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bug Tracker - Register</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap');
        * { font-family: 'Plus Jakarta Sans', sans-serif; }
        body { background: linear-gradient(135deg, #e0f2fe 0%, #c7d2fe 100%); min-height: 100vh; }
        .card { border: none; border-radius: 1.25rem; box-shadow: 0 20px 60px rgba(0,0,0,0.12); animation: slideUp 0.5s ease forwards; }
        @keyframes slideUp { from { opacity: 0; transform: translateY(24px); } to { opacity: 1; transform: translateY(0); } }
        .form-control, .form-select { border-left: none; padding-left: 0; transition: border-color 0.2s, box-shadow 0.2s; }
        .form-control:focus, .form-select:focus { box-shadow: 0 0 0 3px rgba(99,102,241,.15); border-color: #6366f1; }
        .input-group-text { border-right: none; background: #fff; }
        .input-group:focus-within .input-group-text { border-color: #6366f1; }
        .btn-primary { background: linear-gradient(135deg, #6366f1, #4f46e5); border: none; border-radius: 0.6rem; font-weight: 600; letter-spacing: 0.02em; transition: transform 0.15s, box-shadow 0.15s; }
        .btn-primary:hover { transform: translateY(-1px); box-shadow: 0 6px 20px rgba(99,102,241,0.4); }
        .password-toggle { border-left: none; background: #fff; cursor: pointer; border-color: #dee2e6; transition: color 0.2s; }
        .password-toggle:hover { color: #6366f1 !important; }
        .strength-bar { height: 4px; border-radius: 2px; background: #e2e8f0; margin-top: 6px; overflow: hidden; }
        .strength-fill { height: 100%; border-radius: 2px; width: 0%; transition: width 0.3s, background 0.3s; }
        .gender-option input { display: none; }
        .gender-option label { display: flex; align-items: center; gap: 0.4rem; padding: 0.45rem 1rem; border: 1.5px solid #dee2e6; border-radius: 0.5rem; cursor: pointer; font-size: 0.875rem; font-weight: 500; color: #6b7280; transition: all 0.2s; }
        .gender-option input:checked + label { border-color: #6366f1; background: #eef2ff; color: #4f46e5; }
        .logo-icon { background: linear-gradient(135deg, #6366f1, #4f46e5); border-radius: 0.75rem; padding: 0.75rem; }
    </style>
</head>
<body>
<div class="min-vh-100 d-flex align-items-center justify-content-center py-4">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6 col-lg-5">
                <div class="card">
                    <div class="card-body p-4 p-md-5">

                        <!-- Logo -->
                        <div class="text-center mb-4">
                            <div class="d-inline-flex align-items-center gap-3">
                                <div class="logo-icon">
                                    <i class="bi bi-bug-fill text-white fs-2"></i>
                                </div>
                                <div class="text-start">
                                    <h1 class="h3 mb-0 fw-bold">Bug Tracker</h1>
                                    <p class="text-muted mb-0 small">Issue Management System</p>
                                </div>
                            </div>
                        </div>

                        <!-- Heading -->
                        <div class="text-center mb-4">
                            <h2 class="h4 fw-semibold mb-1">Create Account</h2>
                            <p class="text-muted small">Fill in your details to get started</p>
                        </div>

                        {{-- ✅ FIX 1: Show Laravel validation errors --}}
                        @if ($errors->any())
                            <div class="alert alert-danger alert-dismissible fade show rounded-3 py-2" role="alert">
                                <i class="bi bi-exclamation-circle-fill me-2"></i>
                                <ul class="mb-0 ps-3" style="font-size:0.85rem">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        @endif

                        <form id="registerForm" action="{{ route('register') }}" method="POST" novalidate>
                            @csrf

                            <!-- Full Name -->
                            <div class="mb-3">
                                <label class="form-label fw-medium small">Full Name</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-person text-muted"></i></span>
                                    <input type="text" class="form-control @error('full_name') is-invalid @enderror"
                                           name="full_name" value="{{ old('full_name') }}"
                                           placeholder="John Doe" required>
                                </div>
                                @error('full_name')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Username -->
                            <div class="mb-3">
                                <label class="form-label fw-medium small">Username</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-at text-muted"></i></span>
                                    <input type="text" class="form-control @error('username') is-invalid @enderror"
                                           name="username" value="{{ old('username') }}"
                                           placeholder="johndoe" required>
                                </div>
                                @error('username')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Email -->
                            <div class="mb-3">
                                <label class="form-label fw-medium small">Email Address</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-envelope text-muted"></i></span>
                                    <input type="email" class="form-control @error('email') is-invalid @enderror"
                                           name="email" value="{{ old('email') }}"
                                           placeholder="john@example.com" required>
                                </div>
                                @error('email')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Phone -->
                            <div class="mb-3">
                                <label class="form-label fw-medium small">
                                    Phone Number <span class="text-muted fw-normal">(optional)</span>
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-telephone text-muted"></i></span>
                                    <input type="tel" class="form-control"
                                           name="phone" value="{{ old('phone') }}"
                                           placeholder="+855 xx xxx xxxx">
                                </div>
                            </div>

                            <!-- Gender -->
                            <div class="mb-3">
                                <label class="form-label fw-medium small">Gender</label>
                                <div class="d-flex gap-2">
                                    <div class="gender-option">
                                        <input type="radio" name="gender" id="male" value="male"
                                               {{ old('gender', 'male') === 'male' ? 'checked' : '' }}>
                                        <label for="male"><i class="bi bi-gender-male"></i> Male</label>
                                    </div>
                                    <div class="gender-option">
                                        <input type="radio" name="gender" id="female" value="female"
                                               {{ old('gender') === 'female' ? 'checked' : '' }}>
                                        <label for="female"><i class="bi bi-gender-female"></i> Female</label>
                                    </div>
                                    <div class="gender-option">
                                        <input type="radio" name="gender" id="other" value="other"
                                               {{ old('gender') === 'other' ? 'checked' : '' }}>
                                        <label for="other"><i class="bi bi-three-dots"></i> Other</label>
                                    </div>
                                </div>
                            </div>

                            <!-- Password -->
                            <div class="mb-3">
                                <label class="form-label fw-medium small">Password</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-lock-fill text-muted"></i></span>
                                    <input type="password" class="form-control @error('password') is-invalid @enderror"
                                           name="password" id="password" placeholder="Min. 8 characters" required
                                           oninput="checkStrength(this.value)">
                                    <button class="btn btn-outline-secondary password-toggle" type="button"
                                            onclick="togglePassword('password', this)">
                                        <i class="bi bi-eye text-muted"></i>
                                    </button>
                                </div>
                                <div class="strength-bar mt-1">
                                    <div class="strength-fill" id="strengthFill"></div>
                                </div>
                                <span class="text-muted" style="font-size:0.7rem" id="strengthLabel"></span>
                                @error('password')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Confirm Password -->
                            <div class="mb-4">
                                <label class="form-label fw-medium small">Confirm Password</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-shield-lock text-muted"></i></span>
                                    <input type="password" class="form-control"
                                           name="password_confirmation" id="password_confirmation"
                                           placeholder="Repeat your password" required>
                                    <button class="btn btn-outline-secondary password-toggle" type="button"
                                            onclick="togglePassword('password_confirmation', this)">
                                        <i class="bi bi-eye text-muted"></i>
                                    </button>
                                </div>
                                <div class="text-danger small mt-1 d-none" id="matchError">Passwords do not match.</div>
                            </div>

                            <button type="submit" class="btn btn-primary w-100 py-2" id="submitBtn">
                                <i class="bi bi-person-plus-fill me-2"></i>Create Account
                            </button>
                        </form>

                        <div class="text-center mt-4">
                            <p class="small text-muted mb-0">
                                Already have an account?
                                <a href="{{ route('login') }}" class="text-primary text-decoration-none fw-semibold">Sign In</a>
                            </p>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="{{ asset('js/main.js') }}"></script>
<script>
    function togglePassword(id, btn) {
        const input = document.getElementById(id);
        const icon  = btn.querySelector('i');
        if (input.type === 'password') {
            input.type = 'text';
            icon.className = 'bi bi-eye-slash text-primary';
        } else {
            input.type = 'password';
            icon.className = 'bi bi-eye text-muted';
        }
    }

    function checkStrength(val) {
        const fill  = document.getElementById('strengthFill');
        const label = document.getElementById('strengthLabel');
        let score = 0;
        if (val.length >= 8)          score++;
        if (/[A-Z]/.test(val))        score++;
        if (/[0-9]/.test(val))        score++;
        if (/[^A-Za-z0-9]/.test(val)) score++;

        const levels = [
            { pct: '0%',   bg: 'transparent', txt: '' },
            { pct: '25%',  bg: '#ef4444',     txt: 'Weak' },
            { pct: '50%',  bg: '#f97316',     txt: 'Fair' },
            { pct: '75%',  bg: '#eab308',     txt: 'Good' },
            { pct: '100%', bg: '#22c55e',     txt: 'Strong' },
        ];
        fill.style.width      = levels[score].pct;
        fill.style.background = levels[score].bg;
        label.textContent     = val.length ? levels[score].txt : '';
        label.style.color     = levels[score].bg;
    }

    document.getElementById('registerForm').addEventListener('submit', function(e) {
        const pw  = document.getElementById('password').value;
        const cpw = document.getElementById('password_confirmation').value;
        const err = document.getElementById('matchError');

        if (pw !== cpw) {
            e.preventDefault(); 
            err.classList.remove('d-none');
            document.getElementById('password_confirmation').classList.add('is-invalid');
            return;
        }

        err.classList.add('d-none');
        document.getElementById('submitBtn').innerHTML =
            '<span class="spinner-border spinner-border-sm me-2"></span>Creating account...';
        document.getElementById('submitBtn').disabled = true;
    });
</script>
</body>
</html>