<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng nhập hệ thống — Proex</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@300;400;500;600;700&family=Playfair+Display:wght@700&display=swap" rel="stylesheet">
    <style>
        :root {
            --navy:       #0f1b35;
            --navy-mid:   #1a2d56;
            --gold:       #c9a84c;
            --gold-light: #e8c97a;
            --bg:         #f0f0eb;
            --text:       #1a1a2e;
            --muted:      #6b7280;
            --font:       'Be Vietnam Pro', sans-serif;
            --radius:     12px;
        }

        body {
            font-family: var(--font);
            background: var(--bg);
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            margin: 0;
            color: var(--text);
        }

        .login-card {
            background: white;
            width: 100%;
            max-width: 420px;
            padding: 2.5rem;
            border-radius: var(--radius);
            box-shadow: 0 10px 25px rgba(15, 27, 53, 0.08);
            border: 1px solid rgba(0, 0, 0, 0.05);
            position: relative;
            overflow: hidden;
        }

        .login-card::before {
            content: '';
            position: absolute;
            top: 0; left: 0; right: 0;
            height: 4px;
            background: linear-gradient(90deg, var(--navy), var(--gold));
        }

        .brand {
            text-align: center;
            margin-bottom: 2rem;
        }

        .logo-icon {
            width: 48px; height: 48px;
            background: linear-gradient(135deg, var(--gold), var(--gold-light));
            border-radius: 10px;
            display: flex; align-items: center; justify-content: center;
            font-size: 22px;
            margin: 0 auto 12px;
            box-shadow: 0 4px 10px rgba(201, 168, 76, 0.3);
        }

        .brand-name {
            font-family: 'Playfair Display', serif;
            font-size: 24px;
            color: var(--navy);
            letter-spacing: -0.5px;
        }

        .error-box {
            background: #fef2f2;
            border: 1px solid #fee2e2;
            color: #b91c1c;
            padding: 0.75rem;
            border-radius: 8px;
            font-size: 13px;
            margin-bottom: 1.5rem;
            text-align: center;
        }

        .form-group {
            margin-bottom: 1.25rem;
        }

        label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 6px;
            color: var(--muted);
            text-transform: uppercase;
            letter-spacing: 0.02em;
        }

        input, select {
            width: 100%;
            padding: 10px 14px;
            border: 1.5px solid #e5e7eb;
            border-radius: 8px;
            font-family: inherit;
            font-size: 15px;
            box-sizing: border-box;
            transition: all 0.2s;
        }

        input:focus, select:focus {
            outline: none;
            border-color: var(--gold);
            box-shadow: 0 0 0 3px rgba(201, 168, 76, 0.1);
        }

        .btn-login {
            width: 100%;
            background: var(--navy);
            color: white;
            border: none;
            padding: 12px;
            border-radius: 8px;
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s;
            margin-top: 1rem;
        }

        .btn-login:hover {
            background: var(--navy-mid);
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(15, 27, 53, 0.2);
        }

        .footer-text {
            text-align: center;
            font-size: 13px;
            color: var(--muted);
            margin-top: 2rem;
        }
    </style>
</head>
<body>
    <div class="login-card">
        <div class="brand">
            <div class="logo-icon">📚</div>
            <div class="brand-name">Proex</div>
        </div>

        <?php if (!empty($error)): ?>
            <div class="error-box"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <form action="<?= _WEB_ROOT ?>/login/auth" method="POST">
            <div class="form-group">
                <label for="email">Email đăng nhập</label>
                <input type="email" id="email" name="email" placeholder="admin@example.com" required autofocus>
            </div>

            <div class="form-group">
                <label for="password">Mật khẩu</label>
                <input type="password" id="password" name="password" placeholder="admin123" required>
            </div>

            <div class="form-group">
                <label for="role">Vai trò truy cập</label>
                <select id="role" name="role">
                    <option value="hocvien">Học viên / Sinh viên</option>
                    <option value="giaovien">Giáo viên</option>
                    <option value="admin">Quản trị viên</option>
                </select>
            </div>

            <button type="submit" class="btn-login">Đăng nhập vào hệ thống</button>
        </form>
    </div>
</body>
</html>