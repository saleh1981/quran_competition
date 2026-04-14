<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>قائمة المتسابقين</title>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js"></script>
    <style>
        body { font-family: 'Amiri', serif; background: #f4f4f4; margin: 0; padding: 20px; }
        .header-nav { display: flex; justify-content: space-between; background: #1e3d2b; padding: 20px; border-radius: 10px; color: white; align-items: center; margin-bottom: 30px; }
        .grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(220px, 1fr)); gap: 25px; }
        .card { background: white; padding: 20px; border-radius: 15px; text-align: center; box-shadow: 0 5px 15px rgba(0,0,0,0.1); transition: 0.4s; cursor: pointer; border-bottom: 5px solid transparent; }
        .card:hover { transform: translateY(-10px); border-color: #d4af37; cursor: hand; cursor: pointer; }
        .card img { width: 110px; height: 110px; border-radius: 50%; object-fit: cover; background: #eee; border: 3px solid #d4af37; }
        #loading { display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(255,255,255,0.9); z-index:9999; justify-content:center; align-items:center; flex-direction:column; }
    </style>
</head>
<body>

<div id="loading"><h3>جاري الانتقال لصفحة الاختبار...</h3></div>

<div class="header-nav">
    <h2>قائمة المتسابقين المعتمدين</h2>
    <div>
        <input type="file" id="excel_file" style="display:none" onchange="importExcel(event)">
        <button onclick="document.getElementById('excel_file').click()" style="padding:10px; background:#d4af37; border:none; cursor:pointer; font-weight:bold; border-radius:5px;">📥 استيراد من Excel / Google Drive</button>
    </div>
</div>

<div class="grid" id="contestantGrid">
    <div class="card" onclick="startTest('صالح سامي', '2026001')">
        <img src="https://api.dicebear.com/7.x/avataaars/svg?seed=Saleh" alt="user">
        <h3>صالح سامي</h3>
        <p>الرقم: 2026001</p>
    </div>
</div>

<script>
    function startTest(name, id) {
        document.getElementById('loading').style.display = 'flex';
        setTimeout(() => {
            window.location.href = `test_page.php?name=${encodeURIComponent(name)}&id=${id}`;
        }, 1200);
    }

    function importExcel(event) {
        const file = event.target.files[0];
        const reader = new FileReader();
        reader.onload = (e) => {
            const data = new Uint8Array(e.target.result);
            const workbook = XLSX.read(data, {type: 'array'});
            const sheet = workbook.Sheets[workbook.SheetNames[0]];
            const json = XLSX.utils.sheet_to_json(sheet);
            updateGrid(json);
        };
        reader.readAsArrayBuffer(file);
    }

    function updateGrid(data) {
        const grid = document.getElementById('contestantGrid');
        grid.innerHTML = data.map(c => `
            <div class="card" onclick="startTest('${c.Name}', '${c.ID}')">
                <img src="https://api.dicebear.com/7.x/avataaars/svg?seed=${c.Name}" alt="user">
                <h3>${c.Name}</h3>
                <p>الرقم: ${c.ID}</p>
            </div>
        `).join('');
    }
</script>
</body>
</html>