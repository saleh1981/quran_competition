<?php include('db_config.php'); session_start(); ?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>تسجيل الدخول - مركز عبدالله بن مسعود</title>
    <style>
        body { background: #1a2a20; font-family: 'Amiri', serif; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        .login-box { background: rgba(255,255,255,0.05); backdrop-filter: blur(15px); padding: 40px; border-radius: 20px; border: 1px solid rgba(212,175,55,0.3); text-align: center; color: white; width: 350px; }
        .login-box h2 { color: #d4af37; margin-bottom: 30px; }
        input { width: 100%; padding: 12px; margin: 10px 0; border-radius: 8px; border: none; outline: none; box-sizing: border-box; }
        button { width: 100%; padding: 12px; background: #d4af37; border: none; color: #1a2a20; font-weight: bold; border-radius: 8px; cursor: pointer; transition: 0.3s; }
        button:hover { background: #fff; }
    </style>
</head>
<body>
    <div class="login-box">
        <h2>بوابة المحكمين</h2>
        <form action="contestants.php" method="POST">
            <input type="text" placeholder="اسم المستخدم" required>
            <input type="password" placeholder="كلمة المرور" required>
            <button type="submit">دخول آمن</button>
        </form>
    </div>
</body>
</html>