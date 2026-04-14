<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>شاشة الاختبار - مركز عبدالله بن مسعود</title>
    <script src="https://html2canvas.hertzen.com/dist/html2canvas.min.js"></script>
    <style>
        :root { --main-green: #1e3d2b; --gold: #d4af37; }
        body { font-family: 'Amiri', serif; margin: 0; display: flex; height: 100vh; background: #fdfaf0; overflow: hidden; }
        
        .sidebar-left { width: 320px; background: var(--main-green); color: white; padding: 25px; display: flex; flex-direction: column; border-right: 6px solid var(--gold); }
        .digital-clock { font-size: 32px; background: #2c3e50; padding: 15px; border-radius: 10px; color: var(--gold); margin: 20px 0; text-align: center; border: 1px solid var(--gold); }
        
        .main-test-area { flex-grow: 1; padding: 20px; display: flex; flex-direction: column; }
        .header-inputs { display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 15px; margin-bottom: 20px; }
        .header-inputs input { padding: 12px; border: 1px solid #ddd; border-radius: 6px; font-family: 'Amiri'; font-size: 18px; }

        .quran-container { flex-grow: 1; background: white; border: 10px double var(--main-green); border-radius: 20px; padding: 40px; font-size: 30px; line-height: 2.2; text-align: center; overflow-y: auto; }
        .word { cursor: pointer; display: inline-block; padding: 0 4px; border-radius: 4px; }
        .word:hover { background: #eee; }
        .word-error { color: #e74c3c !important; font-weight: bold; text-decoration: underline; }

        .panel-eval { width: 350px; padding: 20px; display: flex; flex-direction: column; gap: 15px; background: #fff; border-left: 1px solid #ddd; }
        .score-display { background: var(--main-green); color: var(--gold); padding: 15px; border-radius: 15px; }
        .score-display h1 { font-size: 50px; margin: 0; color: white; }
        
        .btn-group button { padding: 12px; font-weight: bold; cursor: pointer; border: 1px solid #ddd; border-radius: 5px; }
        .btn-fine { background: #fff; transition: 0.2s; }
        .btn-fine:hover { background: #f8d7da; color: #721c24; }
    </style>
</head>
<body>

<div class="sidebar-left">
    <h3>مملكة البحرين</h3>
    <h4>مركز عبدالله بن مسعود لتعليم القرآن</h4>
    <p>قسم المسابقات القرآنية</p>
    <div class="digital-clock" id="clock">00:00:00</div>
    
    <div style="margin-top:auto; display:flex; flex-direction:column; gap:10px;">
        <button class="btn-group" onclick="location.href='contestants.php'">الصفحة السابقة</button>
        <button class="btn-group" onclick="location.href='index.php'">الخروج</button>
    </div>
</div>

<div class="main-test-area" id="printArea">
    <div class="header-inputs">
        <input type="text" value="<?php echo $_GET['name']; ?>" readonly>
        <input type="text" placeholder="اللجنة المنظمة">
        <input type="text" placeholder="عنوان المسابقة">
    </div>

    <div class="quran-container" id="quranText">
        جاري جلب النص القرآني العشوائي...
    </div>
</div>

<div class="panel-eval">
    <div class="score-display">
        الدرجة النهائية
        <h1 id="totalScore">100</h1>
    </div>

    <div class="box">
        <strong>الكلمة المختارة:</strong>
        <div id="wordSplit" style="font-size: 26px; color: var(--main-green); margin: 10px 0;">--</div>
    </div>

    <div class="box">
        <strong>رصد الأخطاء:</strong>
        <div style="display:grid; grid-template-columns: 1fr 1fr; gap:10px;">
            <button class="btn-fine" onclick="deduct(0.25)">0.25</button>
            <button class="btn-fine" onclick="deduct(0.50)">0.50</button>
            <button class="btn-fine" onclick="deduct(1.00)">1.00</button>
            <button class="btn-fine" onclick="deduct(2.00)">2.00</button>
        </div>
    </div>

    <div style="flex-grow:1; background:#f9f9f9; padding:10px; border-radius:10px; border:1px solid #eee; overflow-y:auto;">
        <strong>سجل الأخطاء:</strong>
        <ul id="errorList" style="font-size:14px; padding-right:20px;"></ul>
    </div>

    <button onclick="capture()" style="padding:10px; background:var(--main-green); color:white; border:none; border-radius:5px; cursor:pointer;">📸 تصوير النتيجة</button>
</div>

<script>
    let currentScore = 100;
    let selectedWordEl = null;

    // تشغيل الساعة
    setInterval(() => {
        document.getElementById('clock').innerText = new Date().toLocaleTimeString('ar-BH');
    }, 1000);

    // تحميل النص القرآني (مثال لـ 15 سطر)
    async function loadQuran() {
        const response = await fetch('https://api.alquran.cloud/v1/page/1/quran-uthmani');
        const data = await response.json();
        const words = data.data.ayahs.map(a => a.text).join(' ').split(' ').slice(0, 150); // محاكاة 15 سطر
        
        const container = document.getElementById('quranText');
        container.innerHTML = words.map(w => `<span class="word" onclick="selectWord(this)">${w}</span>`).join(' ');
    }

    function selectWord(el) {
        document.querySelectorAll('.word').forEach(w => w.style.background = 'none');
        el.style.background = '#d4af3755';
        selectedWordEl = el;
        document.getElementById('wordSplit').innerText = el.innerText;
    }

    function deduct(val) {
        if(!selectedWordEl) return alert("اختر كلمة أولاً!");
        selectedWordEl.classList.add('word-error');
        currentScore -= val;
        document.getElementById('totalScore').innerText = currentScore.toFixed(2);
        
        const li = document.createElement('li');
        li.innerText = `كلمة (${selectedWordEl.innerText}) - خصم: ${val}`;
        document.getElementById('errorList').prepend(li);
    }

    function capture() {
        html2canvas(document.getElementById('printArea')).then(canvas => {
            const link = document.createElement('a');
            link.download = 'result.png';
            link.href = canvas.toDataURL();
            link.click();
        });
    }

    window.onload = loadQuran;
</script>
</body>
</html>