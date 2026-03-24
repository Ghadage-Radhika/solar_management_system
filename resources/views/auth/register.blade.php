<!DOCTYPE html>
<html>
<head>
    <title>Register - Solar Management</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons (For Eye Icon) -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Animate CSS -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>

<style>
    body {
        height: 100vh;
        background: linear-gradient(rgba(0,0,0,0.75), rgba(0,0,0,0.75)),
                    url('https://images.unsplash.com/photo-1508514177221-188b1cf16e9d');
        background-size: cover;
        background-position: center;
        display: flex;
        justify-content: center;
        align-items: center;
        font-family: 'Segoe UI', sans-serif;
        overflow: hidden;
    }

    .sun-glow {
        position: absolute;
        top: 8%;
        right: 12%;
        width: 130px;
        height: 130px;
        background: radial-gradient(circle, #ffc107 0%, #ff9800 60%, transparent 70%);
        border-radius: 50%;
        animation: floatSun 4s ease-in-out infinite alternate;
        opacity: 0.8;
    }

    @keyframes floatSun {
        from { transform: translateY(0px); }
        to { transform: translateY(25px); }
    }

    .glass-card {
        background: rgba(255,255,255,0.12);
        backdrop-filter: blur(20px);
        border-radius: 20px;
        padding: 40px;
        width: 450px;
        box-shadow: 0 15px 50px rgba(0,0,0,0.5);
        color: white;
        z-index: 10;
        position: relative;
    }

    .form-group { position: relative; margin-bottom: 25px; }

    .form-control {
        background: transparent !important;
        border: none;
        border-bottom: 2px solid white;
        border-radius: 0;
        color: white !important;
    }

    .form-control::placeholder { color: transparent; }

    .form-control:focus {
        background: transparent !important;
        box-shadow: none;
        border-bottom: 2px solid #ffc107;
        color: white !important;
    }

    input:-webkit-autofill,
    input:-webkit-autofill:focus {
        -webkit-text-fill-color: white !important;
        transition: background-color 5000s ease-in-out 0s;
    }

    .form-group label {
        position: absolute;
        top: 10px;
        left: 0;
        font-size: 14px;
        color: #ccc;
        transition: 0.3s;
    }

    .form-control:focus + label,
    .form-control:not(:placeholder-shown) + label {
        top: -12px;
        font-size: 12px;
        color: #ffc107;
    }

    .form-select {
        background-color: rgba(255, 255, 255, 0.1) !important;
        border: 2px solid rgba(255, 193, 7, 0.7);
        color: white !important;
        border-radius: 10px;
        padding: 10px;
    }

    .form-select:focus {
        background-color: rgba(255, 255, 255, 0.2) !important;
        border-color: #ffc107;
        box-shadow: 0 0 10px rgba(255, 193, 7, 0.7);
        color: white !important;
    }

    .form-select option { background-color: #1a1a1a; color: #ffc107; }

    .toggle-password {
        position: absolute;
        right: 10px;
        top: 8px;
        cursor: pointer;
        font-size: 20px;
        color: #ffc107;
        transition: 0.3s;
    }

    .toggle-password:hover { color: #ff9800; }

    .btn-custom {
        background: #ffc107;
        border: none;
        color: black;
        font-weight: bold;
        transition: 0.3s;
        position: relative;
        overflow: hidden;
    }

    .btn-custom:hover { transform: scale(1.05); background: #ff9800; }

    a { color: #ffc107; text-decoration: none; }
    a:hover { text-decoration: underline; }

    .error-text { color: #ff6b6b; font-size: 13px; }

    /* Toast styling */
    .toast-container { position: fixed; top: 20px; right: 20px; z-index: 9999; }
</style>
</head>

<body>

<div class="sun-glow"></div>

<div class="glass-card animate__animated animate__zoomIn">
    <h3 class="text-center mb-4">☀ Create Account</h3>

    <form method="POST" action="{{ route('register') }}">
        @csrf

        <!-- Name -->
        <div class="form-group">
            <input type="text" name="name" class="form-control" placeholder=" " value="{{ old('name') }}" required>
            <label>Full Name</label>
            @error('name')
                <div class="error-text">{{ $message }}</div>
            @enderror
        </div>

        <!-- Email -->
        <div class="form-group">
            <input type="email" name="email" class="form-control" placeholder=" " value="{{ old('email') }}" required>
            <label>Email Address</label>
            @error('email')
                <div class="error-text">{{ $message }}</div>
            @enderror
        </div>

        <!-- Role -->
        <div class="form-group">
            <select name="role" class="form-select" required>
                <option value="" disabled selected>Select Role</option>
                <option value="admin">Admin</option>
                <option value="accountant">Accountant</option>
                <option value="user">User</option>
            </select>
            @error('role')
                <div class="error-text">{{ $message }}</div>
            @enderror
        </div>

        <!-- Password -->
        <div class="form-group position-relative">
            <input type="password" name="password" id="password" class="form-control pe-5" placeholder=" " required>
            <label>Password</label>
            <i class="bi bi-eye toggle-password" onclick="togglePassword('password', this)"></i>
            @error('password')
                <div class="error-text">{{ $message }}</div>
            @enderror
        </div>

        <!-- Confirm Password -->
        <div class="form-group position-relative">
            <input type="password" name="password_confirmation" id="confirmPassword" class="form-control pe-5" placeholder=" " required>
            <label>Confirm Password</label>
            <i class="bi bi-eye toggle-password" onclick="togglePassword('confirmPassword', this)"></i>
        </div>

        <button type="submit" class="btn btn-custom w-100 mt-3">
            Register
        </button>

        <div class="text-center mt-3">
            Already have an account? <a href="{{ route('login') }}">Login</a>
        </div>
    </form>
</div>

<!-- ================== SUCCESS TOAST ================== -->
<div class="toast-container">
    @if(session('success'))
    <div class="toast align-items-center text-bg-success border-0 show" role="alert" aria-live="assertive" aria-atomic="true">
        <div class="d-flex">
            <div class="toast-body">
                {{ session('success') }}
            </div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
        </div>
    </div>
    @endif
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<script>
function togglePassword(fieldId, icon) {
    const input = document.getElementById(fieldId);
    if (input.type === "password") {
        input.type = "text";
        icon.classList.remove("bi-eye");
        icon.classList.add("bi-eye-slash");
    } else {
        input.type = "password";
        icon.classList.remove("bi-eye-slash");
        icon.classList.add("bi-eye");
    }
}

// Auto-hide the toast after 3 seconds
const toastElList = [].slice.call(document.querySelectorAll('.toast'));
toastElList.forEach(function(toastEl) {
    const toast = new bootstrap.Toast(toastEl, { delay: 3000 });
    toast.show();
});
</script>

</body>
</html>
