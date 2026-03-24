<!DOCTYPE html>
<html>
<head>
    <title>Login - Solar Management</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Animate CSS -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>

<style>
    body {
        height: 100vh;
        background: linear-gradient(rgba(0,0,0,0.75), rgba(0,0,0,0.75)),
                    url('https://images.pexels.com/photos/356036/pexels-photo-356036.jpeg');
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
    }

    .form-group {
        position: relative;
        margin-bottom: 25px;
    }

    .form-control {
        background: transparent !important;
        border: none;
        border-bottom: 2px solid white;
        border-radius: 0;
        color: white !important;
    }

    .form-control::placeholder {
        color: transparent;
    }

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

    .toggle-password {
        position: absolute;
        right: 10px;
        top: 8px;
        cursor: pointer;
        font-size: 20px;
        color: #ffc107;
        transition: 0.3s;
    }

    .toggle-password:hover {
        color: #ff9800;
    }

    .btn-custom {
        background: #ffc107;
        border: none;
        color: black;
        font-weight: bold;
        transition: 0.3s;
    }

    .btn-custom:hover {
        transform: scale(1.05);
        background: #ff9800;
    }

    a {
        color: #ffc107;
        text-decoration: none;
    }

    a:hover {
        text-decoration: underline;
    }

    .error-text {
        color: #ff6b6b;
        font-size: 13px;
    }

    .success-text {
        color: #4caf50;
        font-size: 14px;
        text-align: center;
        margin-bottom: 15px;
    }

    @media (max-width: 500px) {
        .glass-card {
            width: 90%;
            padding: 30px;
        }
    }

</style>
</head>

<body>

<div class="sun-glow"></div>

<div class="glass-card animate__animated animate__zoomIn">
    <h3 class="text-center mb-4">☀ Login  Here</h3>
    
    <?php if(session('success')): ?>
        <div class="success-text">
            <?php echo e(session('success')); ?>

        </div>
    <?php endif; ?>

    <form method="POST" action="<?php echo e(route('login')); ?>">
        <?php echo csrf_field(); ?>

        <!-- Email -->
        <div class="form-group">
            <input type="email" name="email" class="form-control" placeholder=" " value="<?php echo e(old('email')); ?>" required>
            <label>Email Address</label>
            <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                <div class="error-text"><?php echo e($message); ?></div>
            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
        </div>

        <!-- Password -->
        <div class="form-group position-relative">
            <input type="password" name="password" id="password" class="form-control pe-5" placeholder=" " required>
            <label>Password</label>
            <i class="bi bi-eye toggle-password" onclick="togglePassword('password', this)"></i>
            <?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                <div class="error-text"><?php echo e($message); ?></div>
            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
        </div>

        <button type="submit" class="btn btn-custom w-100 mt-3">
            Login
        </button>

        <div class="text-center mt-3">
            Don't have an account?
            <a href="<?php echo e(route('register')); ?>">Register</a>
        </div>
    </form>
</div>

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
</script>

</body>
</html>
<?php /**PATH C:\xampp\htdocs\solar_management\resources\views/auth/login.blade.php ENDPATH**/ ?>