<!DOCTYPE html>
<html lang="bn">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Doctor Appointment — Admin Dashboard</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', Arial, sans-serif; background: #f0f4f8; color: #333; }

        .header {
            background: linear-gradient(135deg, #1a73e8, #0d47a1);
            color: white;
            padding: 20px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 10px rgba(0,0,0,0.2);
        }
        .header h1 { font-size: 22px; }
        .header .subtitle { font-size: 13px; opacity: 0.8; margin-top: 4px; }

        .container { max-width: 1100px; margin: 30px auto; padding: 0 20px; }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 16px;
            margin-bottom: 28px;
        }
        .stat-card {
            background: white;
            border-radius: 12px;
            padding: 20px;
            text-align: center;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
        }
        .stat-card .number { font-size: 36px; font-weight: 700; color: #1a73e8; }
        .stat-card .label  { font-size: 13px; color: #666; margin-top: 4px; }

        .controls {
            background: white;
            border-radius: 12px;
            padding: 20px;
            margin-bottom: 20px;
            display: flex;
            gap: 16px;
            align-items: center;
            flex-wrap: wrap;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
        }
        .controls label { font-weight: 600; font-size: 14px; }
        .controls input[type="date"] {
            padding: 8px 14px;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            font-size: 14px;
            cursor: pointer;
        }
        .btn {
            padding: 9px 20px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 14px;
            font-weight: 600;
            transition: all 0.2s;
        }
        .btn-primary { background: #1a73e8; color: white; }
        .btn-primary:hover { background: #1557b0; }
        .btn-danger  { background: #dc3545; color: white; font-size: 12px; padding: 5px 12px; }
        .btn-danger:hover { background: #b02a37; }

        .table-wrap {
            background: white;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
        }
        table { width: 100%; border-collapse: collapse; }
        thead { background: #1a73e8; color: white; }
        thead th { padding: 14px 16px; text-align: left; font-size: 14px; }
        tbody tr { border-bottom: 1px solid #f0f0f0; transition: background 0.15s; }
        tbody tr:hover { background: #f8f9ff; }
        tbody td { padding: 13px 16px; font-size: 14px; }

        .badge {
            display: inline-block;
            padding: 3px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }
        .badge-booked    { background: #e8f5e9; color: #2e7d32; }
        .badge-cancelled { background: #ffeef0; color: #c62828; }
        .badge-completed { background: #e3f2fd; color: #1565c0; }

        .serial-badge {
            background: #1a73e8;
            color: white;
            width: 32px; height: 32px;
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            font-weight: 700;
            font-size: 14px;
        }

        .empty { text-align: center; padding: 50px; color: #999; font-size: 16px; }

        .live-dot {
            width: 10px; height: 10px;
            background: #4caf50;
            border-radius: 50%;
            display: inline-block;
            animation: pulse 1.5s infinite;
            margin-right: 6px;
        }
        @keyframes pulse {
            0%, 100% { opacity: 1; }
            50%       { opacity: 0.3; }
        }

        .refresh-info { font-size: 12px; color: #999; margin-top: 6px; }
    </style>
</head>
<body>

<div class="header">
    <div>
        <h1>🏥 Doctor Appointment System</h1>
        <div class="subtitle">Admin Dashboard — Patient Serial Management</div>
    </div>
    <div style="text-align:right">
        <span class="live-dot"></span>
        <span style="font-size:13px">Live</span>
        <div class="refresh-info" id="lastRefresh">Auto-refresh every 30s</div>
    </div>
</div>

<div class="container">

    <!-- Stats -->
    <div class="stats-grid">
        <div class="stat-card">
            <div class="number" id="stat-total">—</div>
            <div class="label">Total Today</div>
        </div>
        <div class="stat-card">
            <div class="number" id="stat-booked" style="color:#2e7d32">—</div>
            <div class="label">Booked</div>
        </div>
        <div class="stat-card">
            <div class="number" id="stat-cancelled" style="color:#c62828">—</div>
            <div class="label">Cancelled</div>
        </div>
        <div class="stat-card">
            <div class="number" id="stat-next" style="color:#e65100">—</div>
            <div class="label">Next Serial</div>
        </div>
    </div>

    <!-- Controls -->
    <div class="controls">
        <label>📅 Date:</label>
        <input type="date" id="dateFilter" value="<?= date('Y-m-d') ?>">
        <button class="btn btn-primary" onclick="loadAppointments()">🔍 Filter</button>
        <button class="btn btn-primary" onclick="loadAppointments()" style="background:#4caf50">🔄 Refresh</button>
    </div>

    <!-- Table -->
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Serial</th>
                    <th>Patient Name</th>
                    <th>Phone</th>
                    <th>Time</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody id="appointmentTable">
                <tr><td colspan="7" class="empty">Loading...</td></tr>
            </tbody>
        </table>
    </div>

</div>

<script>
function loadAppointments() {
    const date = document.getElementById('dateFilter').value;
    fetch(`../api/appointments.php?doctor_id=1&date=${date}`)
        .then(r => r.json())
        .then(data => {
            updateStats(data);
            renderTable(data.appointments);
            document.getElementById('lastRefresh').textContent =
                'Last refresh: ' + new Date().toLocaleTimeString();
        })
        .catch(() => {
            document.getElementById('appointmentTable').innerHTML =
                '<tr><td colspan="7" class="empty">❌ API error. Check server.</td></tr>';
        });
}

function updateStats(data) {
    const appts = data.appointments || [];
    const booked    = appts.filter(a => a.status === 'booked').length;
    const cancelled = appts.filter(a => a.status === 'cancelled').length;
    const nextSerial = booked + 1;

    document.getElementById('stat-total').textContent     = data.total || 0;
    document.getElementById('stat-booked').textContent    = booked;
    document.getElementById('stat-cancelled').textContent = cancelled;
    document.getElementById('stat-next').textContent      = nextSerial;
}

function renderTable(appts) {
    const tbody = document.getElementById('appointmentTable');
    if (!appts || appts.length === 0) {
        tbody.innerHTML = '<tr><td colspan="7" class="empty">📭 No appointments found for this date.</td></tr>';
        return;
    }

    tbody.innerHTML = appts.map((a, i) => `
        <tr>
            <td>${i + 1}</td>
            <td><div class="serial-badge">${a.serial_number}</div></td>
            <td><strong>${escHtml(a.patient_name)}</strong></td>
            <td>${escHtml(a.patient_phone)}</td>
            <td style="font-size:12px;color:#666">${new Date(a.created_at).toLocaleTimeString()}</td>
            <td><span class="badge badge-${a.status}">${a.status}</span></td>
            <td>
                ${a.status === 'booked'
                    ? `<button class="btn btn-danger" onclick="cancelAppt(${a.id})">Cancel</button>`
                    : '—'}
            </td>
        </tr>
    `).join('');
}

function cancelAppt(id) {
    if (!confirm('Cancel this appointment?')) return;
    fetch(`../api/appointments.php?action=cancel&id=${id}`)
        .then(() => loadAppointments());
}

function escHtml(str) {
    return String(str).replace(/[&<>"']/g, c =>
        ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));
}

// Initial load + auto-refresh every 30s
loadAppointments();
setInterval(loadAppointments, 30000);
</script>

</body>
</html>
