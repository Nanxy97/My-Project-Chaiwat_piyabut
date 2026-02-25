<?php
session_start();
require_once __DIR__ . "/config/db-report.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: signin.php");
    exit;
}

try {
    $stmt = $conn->query("
        SELECT status, COUNT(*) as total
        FROM reports
        GROUP BY status
    ");

    $summary = [
        'pending' => 0,
        'in_progress' => 0,
        'completed' => 0
    ];

    $total = 0;

    foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) as $row) {
        $summary[$row['status']] = $row['total'];
        $total += $row['total'];
    }
    $stmt = $conn->prepare("
        SELECT 
            MONTH(created_at) AS month,
            COUNT(*) AS total,
            SUM(status = 'completed') AS completed
        FROM reports
        WHERE YEAR(created_at) = YEAR(CURDATE())
        GROUP BY MONTH(created_at)
        ORDER BY MONTH(created_at)
    ");
    $stmt->execute();

    $months = array_fill(1, 12, [
        'total' => 0,
        'completed' => 0
    ]);

    foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) as $row) {
        $months[(int) $row['month']] = [
            'total' => $row['total'],
            'completed' => $row['completed']
        ];
    }

    $totalData = [];
    $completedData = [];

    for ($i = 1; $i <= 12; $i++) {
        $totalData[] = $months[$i]['total'];
        $completedData[] = $months[$i]['completed'];
    }

} catch (PDOException $e) {
    die("Database error: " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="th">

<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Mitr:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="./css/Dashboard_admin.css">
    <style>
        .export-section {
            margin-top: 20px;
        }

        .btn-export {
            background: linear-gradient(135deg, #4e2a2a, #860008);
            color: #fff;
            border: none;
            padding: 10px 22px;
            font-size: 14px;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 500;
            transition: all 0.25s ease;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.12);
        }

        .btn-export:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 14px rgba(0, 0, 0, 0.18);
        }

        .btn-export:active {
            transform: translateY(0);
        }
    </style>
</head>

<body class="dot-bg">
    <?php include 'navbar-admin.php'; ?>
    <div class="dashboard">
        <div class="cards">
            <div class="card" onclick="openModal('all')">
                <p>การแจ้งทั้งหมด 🔔</p>
                <h2><?= $total ?></h2>
            </div>
            <div class="card orange" onclick="openModal('pending')">
                <p>รอดำเนินการ 🦺</p>
                <h2><?= $summary['pending'] ?></h2>
            </div>
            <div class="card blue" onclick="openModal('in_progress')">
                <p>กำลังดำเนินการ 🛠️</p>
                <h2><?= $summary['in_progress'] ?></h2>
            </div>
            <div class="card green" onclick="openModal('completed')">
                <p>เสร็จสิ้น ✅</p>
                <h2><?= $summary['completed'] ?></h2>
            </div>
        </div>
        <div class="box">
            <h3>ภาพรวมสถานะงาน 📊</h3>
            <hr>
            <canvas id="statusChart" height="100"></canvas>

            <hr>
            <h3>สถิติการแจ้งซ่อมรายเดือน</h3>
            <canvas id="monthlyChart" height="120"></canvas>

            <div class="export-section">
                <button id="exportMonthly" class="btn-export">
                    📄 Export รายเดือน (PDF)
                </button>
            </div>
        </div>
    </div>
    <div id="modal" class="modal">
        <div class="modal-content">
            <span class="close" onclick="closeModal()">&times;</span>
            <h3 id="modalTitle"></h3>
            <div id="modalBody"></div>
        </div>
    </div>
    <?php include 'footer.php'; ?>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        document.addEventListener("DOMContentLoaded", function () {
            new Chart(document.getElementById('statusChart'), {
                type: 'bar',
                data: {
                    labels: ['รอดำเนินการ', 'กำลังดำเนินการ', 'เสร็จสิ้น'],
                    datasets: [{
                        data: [
                            <?= $summary['pending'] ?>,
                            <?= $summary['in_progress'] ?>,
                            <?= $summary['completed'] ?>
                        ]
                    }]
                },
                options: {
                    plugins: { legend: { display: false } }
                }
            });
            new Chart(document.getElementById('monthlyChart'), {
                type: 'bar',
                data: {
                        labels: ['ม.ค.', 'ก.พ.', 'มี.ค.', 'เม.ย.', 'พ.ค.', 'มิ.ย.',
                            'ก.ค.', 'ส.ค.', 'ก.ย.', 'ต.ค.', 'พ.ย.', 'ธ.ค.'],
                        datasets: [
                            { label: 'ทั้งหมด', data: <?= json_encode($totalData) ?> },
                            { label: 'เสร็จสิ้น', data: <?= json_encode($completedData) ?> }
                        ]
                    }
                });
            document.getElementById("exportMonthly")
                .addEventListener("click", () => exportChart("monthlyChart"));
        });
        async function exportChart(chartId) {
            const chart = Chart.getChart(chartId);
            if (!chart) {
                alert("กราฟยังโหลดไม่เสร็จ");
                return;
            }
            const image = chart.toBase64Image();
            const formData = new FormData();
            formData.append("chartImage", image);
            const res = await fetch("export_pdf.php", {
                method: "POST",
                body: formData
            });
            if (!res.ok) {
                alert("สร้าง PDF ไม่สำเร็จ");
                return;
            }
            const blob = await res.blob();
            const url = window.URL.createObjectURL(blob);
            const a = document.createElement("a");
            const year = new Date().getFullYear() + 543;
            a.href = url;
            a.download = "รายงานสถิติการแจ้งซ่อมประจำปี " + year + ".pdf";
            a.click();
        }

        function openModal(status) {
            const titleMap = {
                all: "การแจ้งทั้งหมด",
                pending: "งานรอดำเนินการ",
                in_progress: "งานกำลังดำเนินการ",
                completed: "งานเสร็จสิ้น"
            };
            document.getElementById("modalTitle").innerText = titleMap[status];
            document.getElementById("modal").style.display = "block";
            fetch("load_report.php?status=" + status)
                .then(res => res.text())
                .then(data => document.getElementById("modalBody").innerHTML = data);
        }
        function closeModal() {
            document.getElementById("modal").style.display = "none";
        }
    </script>

</body>

</html>