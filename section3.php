<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="./css/section3.css">

</head>

<body>

    <section class="repair-status-section">
        <div class="section-header">
            <h2>สถานะการแจ้งซ่อมของคุณ</h2>
            <span class="sub-text">อัปเดตอัตโนมัติ</span>
        </div>

        <div class="section-body">
            <table class="repair-table">
                <thead>
                    <tr>
                        <th>อุปกรณ์</th>
                        <th>สถานะ</th>
                        <th>อัปเดตล่าสุด</th>
                    </tr>
                </thead>
                <tbody id="repairStatusData">
                    <tr>
                        <td colspan="3" class="loading">กำลังโหลดข้อมูล...</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </section>


</body>
<script>
    function loadRepairStatus() {
        fetch('get_user_reports.php')
            .then(res => res.json())
            .then(data => {
                const tbody = document.getElementById('repairStatusData');
                tbody.innerHTML = '';

                if (data.length === 0) {
                    tbody.innerHTML = `
                    <tr>
                        <td colspan="3" class="loading">
                            ยังไม่มีรายการแจ้งซ่อม
                        </td>
                    </tr>`;
                    return;
                }

                data.forEach(item => {
                    tbody.innerHTML += `
                    <tr>
                        <td>${item.hardware}</td>
                        <td>
                            <span class="status-badge status-${item.status}">
                                ${item.status}
                            </span>
                        </td>
                        <td>${item.created_at}</td>
                    </tr>
                `;
                });
            });
    }

    // โหลดครั้งแรก
    loadRepairStatus();

    // โหลดซ้ำทุก 5 วินาที (เรียลไทม์)
    setInterval(loadRepairStatus, 5000);
</script>

</html>