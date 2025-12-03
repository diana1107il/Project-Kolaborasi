<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8" />
<meta name="viewport" content="width=device-width,initial-scale=1" />
<title>Login</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">

<style>
  *, *::before, *::after { box-sizing: border-box; }

  body {
    margin: 0;
    min-height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
    font-family: "Poppins", sans-serif;
    background: linear-gradient(135deg,#d8eaff,#c4dcff);
  }

  .login-box {
    width: 380px;
    background: rgba(255,255,255,0.78);
    padding: 34px 26px;
    border-radius: 18px;
    box-shadow: 0 12px 36px rgba(15,90,255,0.14);
    text-align: center;
  }

  .title {
    font-size: 26px;
    font-weight: 600;
    color: #1d5fd6;
    margin-bottom: 22px;
  }

  .field {
    width: 85%;
    margin: 0 auto 14px auto;
    display: flex;
    align-items: center;
    gap: 12px;
  }

  .icon {
    flex: 0 0 34px;
    height: 34px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 8px;
    background: rgba(71,130,255,0.08);
    color: #2b6ef6;
    font-size: 16px;
  }

  .field input {
    flex: 1;
    padding: 10px 12px;
    border-radius: 10px;
    border: 1px solid #cfe1ff;
    background: #f7fbff;
    font-size: 14px;
    color: #16376f;
    outline: none;
  }

  .field input:focus {
    border-color: #3b82f6;
    box-shadow: 0 0 8px rgba(59,130,246,0.22);
  }

  .btn {
    width: 85%;
    margin: 10px auto 0 auto;
    padding: 11px;
    border-radius: 12px;
    border: none;
    background: linear-gradient(90deg,#4b9eff,#1d6dff);
    color: #fff;
    font-weight: 600;
    cursor: pointer;
    box-shadow: 0 8px 18px rgba(32,118,255,0.25);
    transition: .18s ease;
  }

  .btn:hover {
    transform: translateY(-3px);
    box-shadow: 0 12px 26px rgba(32,118,255,0.32);
  }

  .register {
    font-size: 13px;
    margin-top: 14px;
    color: #1e4da9;
  }

  .register a {
    color: #1d6dff;
    font-weight: 600;
    text-decoration: none;
  }

  .register a:hover {
    text-decoration: underline;
  }

  @media (max-width: 420px) {
    .login-box { width: 92%; padding: 28px 18px; }
    .field, .btn { width: 100%; }
  }
</style>
</head>
<body>

  <div class="login-box">
    <div class="title">Login</div>

    <form method="POST" action="<?php echo e(route('login.process')); ?>">
      <?php echo csrf_field(); ?>

      <div class="field">
        <div class="icon">👤</div>
        <input type="text" name="username" placeholder="Masukkan username" required autocomplete="username">
      </div>

      <div class="field">
        <div class="icon">🔒</div>
        <input type="password" name="password" placeholder="Masukkan password" required autocomplete="current-password">
      </div>

      <button class="btn" type="submit">Masuk</button>

      <div class="register">
        Belum punya akun?
        <a href="<?php echo e(route('register.form')); ?>">Daftar di sini</a>
      </div>
    </form>
  </div>

</body>
</html>
<?php /**PATH C:\xampp\htdocs\kecantikan\kolaborasi\resources\views/auth/login.blade.php ENDPATH**/ ?>