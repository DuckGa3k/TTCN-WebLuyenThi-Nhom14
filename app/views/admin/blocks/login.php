<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Đăng nhập — EduMaster Admin</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@300;400;500;600;700&family=Playfair+Display:wght@700&display=swap" rel="stylesheet">
<style>
*, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

:root {
    --navy:       #0f1b35;
    --navy-mid:   #1a2d56;
    --gold:       #c9a84c;
    --gold-light: #e8c97a;
    --font:       'Be Vietnam Pro', sans-serif;
}

body {
    font-family: var(--font);
    min-height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
    background: linear-gradient(135deg, var(--navy) 0%, var(--navy-mid) 60%, #162040 100%);
    position: relative;
    overflow: hidden;
}

/* Hiệu ứng nền */
body::before {
    content: '';
    position: fixed; inset: 0;
    background-image:
        radial-gradient(circle at 20% 80%, rgba(201,168,76,0.08) 0%, transparent 50%),
        radial-gradient(circle at 80% 20%, rgba(201,168,76,0.06) 0%, transparent 50%);
    pointer-events: none;
}
body::after {
    content: '';
    position: fixed; inset: 0;
    background-image: radial-gradient(circle, rgba(255,255,255,0.04) 1px, transparent 1px);
    background-size: 32px 32px;
    pointer-events: none;
}

.card {
    background: rgba(255,255,255,0.04);
    border: 1px solid rgba(201,168,76,0.2);
    border-radius: 20px;
    padding: 2.5rem;
    width: 100%;
    max-width: 420px;
    backdrop-filter: blur(20px);
    position: relative;
    z-index: 1;
}

/* Logo */
.brand { display: flex; align-items: center; gap: 12px; margin-bottom: 2rem; }
.logo-icon {
    width: 48px; height: 48px;
    background: linear-gradient(135deg, var(--gold), var(--gold-light));
    border-radius: 12px;
    display: flex; align-items: center; justify-content: center;
    font-size: 22px;
}
.brand-name {
    font-family: 'Playfair Display', serif;
    font-size: 20px;
    color: var(--gold-light);
    line-height: 1;
}
.brand-sub {
    font-size: 11px;
    color: rgba(255,255,255,0.5);
    font-weight: 300;
    letter-spacing: 0.08em;
    text-transform: uppercase;
    margin-top: 3px;
}

.login-title { font-size: 15px; font-weight: 500; color: rgba(255,255,255,0.9); }
.login-sub   { font-size: 13px; color: rgba(255,255,255,0.4); margin: 0.25rem 0 1.5rem; }
.divider     { width: 40px; height: 2px; background: var(--gold); margin-bottom: 1.75rem; border-radius: 2px; }

/* Fields */
.field       { margin-bottom: 1.1rem; }
.field label {
    display: block;
    font-size: 12px; font-weight: 500;
    color: rgba(255,255,255,0.6);
    margin-bottom: 6px;
    letter-spacing: 0.04em;
    text-transform: uppercase;
}
.field input,
.field select {
    width: 100%;
    background: rgba(255,255,255,0.06);
    border: 1px solid rgba(255,255,255,0.12);
    border-radius: 8px;
    padding: 10px 14px;
    font-size: 14px;
    color: white;
    font-family: var(--font);
    outline: none;
    transition: border-color 0.2s, background 0.2s;
    appearance: none;
}
.field input::placeholder { color: rgba(255,255,255,0.25); }
.field input:focus,
.field select:focus {
    border-color: rgba(201,168,76,0.6);
    background: rgba(255,255,255,0.09);
}
.field select option { background: #1a2d56; color: white; }

/* Error */
.alert-error {
    background: rgba(220,38,38,0.15);
    border: 1px solid rgba(220,38,38,0.3);
    border-radius: 8px;
    padding: 10px 14px;
    font-size: 13px;
    color: #fca5a5;
    margin-bottom: 1rem;
}

/* Button */
.btn-login {
    width: 100%;
    background: linear-gradient(135deg, var(--gold) 0%, var(--gold-light) 100%);
    color: var(--navy);
    border: none;
    border-radius: 8px;
    padding: 12px;
    font-size: 14px; font-weight: 700;
    font-family: var(--font);
    cursor: pointer;
    letter-spacing: 0.04em;
    transition: opacity 0.2s, transform 0.1s;
}
.btn-login:hover  { opacity: 0.92; }
.btn-login:active { transform: scale(0.99); }

.hint {
    text-align: center;
    margin-top: 1.25rem;
    font-size: 12px;
    color: rgba(255,255,255,0.25);
}
.hint span { color: rgba(201,168,76,0.7); font-weight: 500; }
</style>
</head>
<body>

<div class="card">
    <div class="brand">
        <div class="logo-icon">📚</div>
        <div>
            <div class="brand-name">EduMaster</div>
            <div class="brand-sub">Hệ thống luyện thi trực tuyến</div>
        </div>
    </div>

    <p class="login-title">Đăng nhập quản trị</p>
    <p class="login-sub">Dành cho ban quản trị hệ thống</p>
    <div class="divider"></div>

    <?php if (!empty($error)): ?>
        <div class="alert-error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="POST" action="<?= _WEB_ROOT ?>/admin/login/auth">
        <div class="field">
            <label for="username">Tên đăng nhập</label>
            <input
                type="text"
                id="username"
                name="username"
                placeholder="admin@edumaster.vn"
                value="<?= htmlspecialchars($_POST['username'] ?? '') ?>"
                required
                autocomplete="username"
            >
        </div>

        <div class="field">
            <label for="password">Mật khẩu</label>
            <input
                type="password"
                id="password"
                name="password"
                placeholder="••••••••"
                required
                autocomplete="current-password"
            >
        </div>

        <div class="field">
            <label for="role">Vai trò</label>
            <select id="role" name="role" required>
                <option value="admin"   <?= (($_POST['role'] ?? '') === 'admin')   ? 'selected' : '' ?>>Quản trị viên hệ thống</option>
                <option value="teacher" <?= (($_POST['role'] ?? '') === 'teacher') ? 'selected' : '' ?>>Giáo viên / Biên soạn đề</option>
                <option value="monitor" <?= (($_POST['role'] ?? '') === 'monitor') ? 'selected' : '' ?>>Giám sát thi</option>
            </select>
        </div>

        <button type="submit" class="btn-login">ĐĂNG NHẬP →</button>
    </form>

    <p class="hint">Demo: nhập <span>admin / 123456</span> và chọn Quản trị viên</p>
</div>

</body>
</html>
