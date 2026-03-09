<!DOCTYPE html>
<html lang="bn">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>ডাক্তার অ্যাপয়েন্টমেন্ট</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Hind+Siliguri:wght@400;500;600;700&family=Noto+Serif+Bengali:wght@400;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="./style/style.css">
<style>

</style>
</head>
<body>

<?php
// ── Pull doctor info from DB ──────────────────────────────────────────────────
require_once __DIR__ . '/config/database.php';

$doctor_id = 1;
$doctor = null;

try {
    $db  = getDB();
    $stmt = $db->prepare("SELECT * FROM doctors WHERE id = ? AND active = 1 LIMIT 1");
    $stmt->bind_param('i', $doctor_id);
    $stmt->execute();
    $doctor = $stmt->get_result()->fetch_assoc();
    $db->close();
} catch (Exception $e) {
    // fallback to defaults below
}

// ── Default values (edit these OR update in DB) ───────────────────────────────
$dr_name      = $doctor['name']      ?? 'ডাঃ মোহাম্মদ হাসান';
$dr_specialty = $doctor['specialty'] ?? 'মেডিসিন বিশেষজ্ঞ';
$dr_degree    = $doctor['degree']    ?? 'MBBS, MD (Medicine)';
$dr_chamber   = $doctor['chamber']   ?? 'সকাল ১০টা – দুপুর ২টা';
$dr_phone     = $doctor['call_number'] ?? '+1 (531) 213 0155';
$dr_location  = $doctor['location']  ?? 'ঢাকা';
$dr_photo     = $doctor['photo']     ?? '';
?>

<!-- HEADER -->
<header class="site-header">
    <div class="brand">
        <div class="logo-icon">
            <img src="https://chattogram.evercare-assets.com/uploads/images/consultants/1743858029-76370457.jpg" alt="Doctor Photo">
        </div>
        <div>
            <h1><?= htmlspecialchars($dr_name) ?></h1>
            <div class="tagline"><?= htmlspecialchars($dr_specialty) ?></div>
        </div>
    </div>
    <div class="header-serial-pill" id="headerSerial">
        সিরিয়াল: লোড হচ্ছে...
    </div>
</header>

<!-- HERO -->
<section class="hero">
    <div class="doctor-avatar">
        <?php if ($dr_photo): ?>
            <img src="https://chattogram.evercare-assets.com/uploads/images/consultants/1743858029-76370457.jpg" alt="Doctor Photo">
            <!-- <img src="<?= htmlspecialchars($dr_photo) ?>" alt="Doctor Photo"> -->
        <?php else: ?>
            <img src="https://chattogram.evercare-assets.com/uploads/images/consultants/1743858029-76370457.jpg" alt="Doctor Photo">
        <?php endif; ?>
    </div>
    <h2><?= htmlspecialchars($dr_name) ?></h2>
    <div class="degree"><?= htmlspecialchars($dr_degree) ?></div>
    <span class="specialty-tag">🩺 <?= htmlspecialchars($dr_specialty) ?></span>
</section>

<!-- INFO CARDS -->
<div class="info-strip">
    <div class="info-card">
        <div class="icon icon-green">🕐</div>
        <div>
            <div class="ic-label">চেম্বার সময়</div>
            <div class="ic-value"><?= htmlspecialchars($dr_chamber) ?></div>
        </div>
    </div>
    <div class="info-card">
        <div class="icon icon-blue">📍</div>
        <div>
            <div class="ic-label">অবস্থান</div>
            <div class="ic-value"><?= htmlspecialchars($dr_location) ?></div>
        </div>
    </div>
    <div class="info-card">
        <div class="icon icon-orange">✅</div>
        <div>
            <div class="ic-label">সেবার ধরন</div>
            <div class="ic-value">ফোনে অ্যাপয়েন্টমেন্ট</div>
        </div>
    </div>
</div>

<!-- CALL CTA -->
<div class="cta-section">
    <div class="call-label">
        📞 অ্যাপয়েন্টমেন্ট নিতে কল করুন
    </div>
    <a href="tel:<?= preg_replace('/[^0-9+]/', '', $dr_phone) ?>" class="call-number">
        <span class="phone-icon">📞</span>
        <?= htmlspecialchars($dr_phone) ?>
    </a>
    <div class="cta-note">
        কল করুন → নাম ও নম্বর বলুন → সিরিয়াল পান<br>
        AI অ্যাসিস্ট্যান্ট আপনার সিরিয়াল নিবন্ধন করবে
    </div>
</div>

<!-- SERIAL BOARD -->
<div class="serial-section">
    <div class="section-header">
        <div class="section-title">
            📋 আজকের সিরিয়াল বোর্ড
            <div class="live-chip"><div class="live-dot"></div> LIVE</div>
        </div>
        <div class="date-badge" id="dateDisplay">—</div>
    </div>

    <!-- Stats -->
    <div class="stats-row">
        <div class="stat-box">
            <div class="snum snum-green" id="totalCount">—</div>
            <div class="slabel">মোট সিরিয়াল আজ</div>
        </div>
        <div class="stat-box">
            <div class="snum snum-orange" id="nextSerial">—</div>
            <div class="slabel">পরবর্তী সিরিয়াল নম্বর</div>
        </div>
    </div>

    <!-- List -->
    <div class="serial-list" id="serialList">
        <div class="empty-state">
            <div class="emoji">⏳</div>
            <p>সিরিয়াল তালিকা লোড হচ্ছে...</p>
        </div>
    </div>
</div>

<!-- FOOTER -->
<footer>
    <strong><?= htmlspecialchars($dr_name) ?></strong><br>
    <?= htmlspecialchars($dr_specialty) ?> · <?= htmlspecialchars($dr_location) ?><br>
    <span style="font-size:11px;opacity:0.5">সিরিয়াল তালিকা প্রতি ৩০ সেকেন্ডে আপডেট হয়</span>
</footer>

<div class="refresh-bar" id="refreshBar"></div>

<script>
const DOCTOR_ID  = <?= $doctor_id ?>;
const API_URL    = 'api/serials.php';
const REFRESH_MS = 30000;

function esc(str) {
    const d = document.createElement('div');
    d.textContent = str;
    return d.innerHTML;
}

function renderSerials(data) {
    // Header pill
    document.getElementById('headerSerial').textContent =
        'পরবর্তী সিরিয়াল: ' + (data.next_serial || '—');

    // Date
    document.getElementById('dateDisplay').textContent =
        (data.day || '') + ', ' + (data.date || '');

    // Stats
    document.getElementById('totalCount').textContent = data.total ?? 0;
    document.getElementById('nextSerial').textContent = data.next_serial ?? 1;

    const list = document.getElementById('serialList');

    if (!data.serials || data.serials.length === 0) {
        list.innerHTML = `
            <div class="empty-state">
                <div class="emoji">📭</div>
                <p>আজ এখনো কোনো সিরিয়াল নেই।<br>অ্যাপয়েন্টমেন্ট নিতে ফোন করুন!</p>
            </div>`;
        return;
    }

    list.innerHTML = data.serials.map(item => `
        <div class="serial-item">
            <div class="serial-badge">${item.serial}</div>
            <div class="serial-info">
                <div class="s-name">${esc(item.name)}</div>
                <div class="s-time">🕐 ${item.time} তে নিবন্ধিত</div>
            </div>
            <div class="serial-status">বুকড ✓</div>
        </div>
    `).join('');
}

function startRefreshBar() {
    const bar = document.getElementById('refreshBar');
    bar.style.transition = 'none';
    bar.style.transform  = 'scaleX(1)';
    setTimeout(() => {
        bar.style.transition = `transform ${REFRESH_MS}ms linear`;
        bar.style.transform  = 'scaleX(0)';
    }, 50);
}

async function fetchSerials() {
    try {
        const res  = await fetch(`${API_URL}?doctor_id=${DOCTOR_ID}&_=${Date.now()}`);
        const data = await res.json();
        if (data.success) renderSerials(data);
    } catch (e) {
        console.error('Fetch error:', e);
    }
    startRefreshBar();
}

// Boot
fetchSerials();
setInterval(fetchSerials, REFRESH_MS);
</script>

</body>
</html>
