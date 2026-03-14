<?php
require_once __DIR__ . '/config/session.php';
require_once __DIR__ . '/config/db.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: /RIDERSAFE_Project/login.php'); exit();
}
if ($_SESSION['account_type'] !== 'rider') {
    header('Location: /RIDERSAFE_Project/contact_home.php'); exit();
}

$user_id = (int)$_SESSION['user_id'];

$stmt = $conn->prepare('SELECT fullname FROM users WHERE id = ?');
$stmt->bind_param('i', $user_id); $stmt->execute();
$user = $stmt->get_result()->fetch_assoc();
$firstname = explode(' ', $user['fullname'])[0];

$rs = $conn->prepare('SELECT system_active, last_ping_time, ping_interval FROM rider_settings WHERE rider_id = ?');
$rs->bind_param('i', $user_id); $rs->execute();
$settings      = $rs->get_result()->fetch_assoc();
$trip_active   = $settings ? (int)$settings['system_active']  : 0;
$ping_interval = $settings ? (int)$settings['ping_interval']  : 30;
$last_ping     = ($settings && $settings['last_ping_time']) ? date('M d, Y – g:i A', strtotime($settings['last_ping_time'])) : 'No ping yet';

// Calculate seconds remaining until next check-in
$seconds_remaining = $ping_interval * 60; // default: full interval
if ($trip_active && $settings['last_ping_time']) {
    $interval_secs = $ping_interval * 60;
    $elapsed       = time() - strtotime($settings['last_ping_time']);
    $seconds_remaining = max(0, $interval_secs - ($elapsed % $interval_secs));
}

$ps = $conn->prepare('SELECT status FROM pings WHERE rider_id = ? ORDER BY created_at DESC LIMIT 1');
$ps->bind_param('i', $user_id); $ps->execute();
$lpr = $ps->get_result()->fetch_assoc();
$ping_status = $lpr ? ucfirst($lpr['status']) : 'None';

$tc = $conn->prepare('SELECT u.fullname, u.email FROM contact_links cl JOIN users u ON u.id = cl.contact_id WHERE cl.rider_id = ? AND cl.status = \'accepted\' LIMIT 5');
$tc->bind_param('i', $user_id); $tc->execute();
$contacts = $tc->get_result()->fetch_all(MYSQLI_ASSOC);

$nq = $conn->prepare('SELECT type, message, is_read, created_at FROM notifications WHERE user_id = ? ORDER BY created_at DESC LIMIT 5');
$nq->bind_param('i', $user_id); $nq->execute();
$notifications = $nq->get_result()->fetch_all(MYSQLI_ASSOC);
?>
<?php require_once __DIR__ . '/includes/header.php'; ?>
<?php require_once __DIR__ . '/includes/navbar.php'; ?>

<div class="page-body">
<div class="dashboard">

    <div class="welcome-banner rider-banner" data-emoji="🏍️">
        <div>
            <p class="welcome-label">🏍️ Rider Dashboard</p>
            <h1>Hey, <?php echo htmlspecialchars($firstname); ?>! 👋</h1>
            <p>Stay safe out there. Your contacts are watching over you.</p>
        </div>
        <div class="trip-badge <?php echo $trip_active ? 'active' : ''; ?>">
            <?php echo $trip_active ? '🟢 Trip Active' : '⚪ No Active Trip'; ?>
        </div>
    </div>

    <?php if ($trip_active): ?>
    <!-- ── Live Countdown Card ── -->
    <div class="countdown-card" id="countdownCard">
        <div class="cd-card-left">
            <span class="cd-card-icon">⏱️</span>
            <div>
                <p class="cd-card-label" id="cdCardLabel">Next Check-in</p>
                <p class="cd-card-sub">Every <?php echo $ping_interval; ?> mins · trip active</p>
            </div>
        </div>
        <div class="cd-card-right">
            <span class="cd-card-time" id="dashCdTime"><?php
                $m = str_pad(floor($seconds_remaining / 60), 2, '0', STR_PAD_LEFT);
                $s = str_pad($seconds_remaining % 60,        2, '0', STR_PAD_LEFT);
                echo $m . ':' . $s;
            ?></span>
        </div>
    </div>
    <?php endif; ?>

    <p style="font-family:'Syne',sans-serif;font-size:17px;font-weight:800;margin-bottom:14px;">Quick Actions</p>
    <div class="actions-grid">
        <a href="/RIDERSAFE_Project/rider_page.php"  class="action-card a-orange"><span class="a-icon">🏍️</span>Rider Console</a>
        <a href="/RIDERSAFE_Project/button_page.php" class="action-card a-green"><span class="a-icon">✅</span>Safety Button</a>
        <a href="/RIDERSAFE_Project/rider_page.php"  class="action-card a-red"><span class="a-icon">🚨</span>SOS Alert</a>
        <a href="/RIDERSAFE_Project/profile.php"     class="action-card a-blue"><span class="a-icon">⚙️</span>My Profile</a>
    </div>

    <div class="bottom-grid">
        <div class="card">
            <div class="card-header"><span class="card-title">Safety Status</span><span style="font-size:20px;">🛡️</span></div>
            <div class="status-row">
                <span class="status-key">Status</span>
                <span class="badge <?php echo $ping_status==='Confirmed'?'badge-safe':($ping_status==='Missed'?'badge-missed':'badge-none'); ?>">
                    <?php echo $ping_status === 'None' ? 'No Data' : htmlspecialchars($ping_status); ?>
                </span>
            </div>
            <div class="status-row"><span class="status-key">Last Ping</span><span class="status-val"><?php echo htmlspecialchars($last_ping); ?></span></div>
            <div class="status-row">
                <span class="status-key">Trip</span>
                <span class="badge <?php echo $trip_active ? 'badge-active' : 'badge-none'; ?>"><?php echo $trip_active ? 'Active' : 'Inactive'; ?></span>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <span class="card-title">Trusted Contacts</span>
                <?php if (count($contacts) > 0): ?><a href="/RIDERSAFE_Project/rider_page.php" class="card-link">Manage →</a><?php endif; ?>
            </div>
            <?php if (count($contacts) > 0): ?>
                <?php foreach ($contacts as $c): ?>
                <div class="contact-item">
                    <div class="contact-avatar"><?php echo strtoupper(substr($c['fullname'], 0, 1)); ?></div>
                    <div><div class="contact-name"><?php echo htmlspecialchars($c['fullname']); ?></div><div class="contact-email"><?php echo htmlspecialchars($c['email']); ?></div></div>
                    <span class="contact-linked">✓ Linked</span>
                </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="empty-state"><span>👥</span>No trusted contacts yet.<br><a href="/RIDERSAFE_Project/rider_page.php" style="color:var(--orange);font-weight:700;">Add one now →</a></div>
            <?php endif; ?>
        </div>

        <div class="card">
            <div class="card-header"><span class="card-title">Recent Activity</span><span style="font-size:18px;">🔔</span></div>
            <?php if (count($notifications) > 0): ?>
                <?php foreach ($notifications as $n): ?>
                <div class="notif-item">
                    <div class="notif-dot <?php echo $n['is_read'] ? 'read' : ''; ?>"></div>
                    <div><div class="notif-msg"><?php echo htmlspecialchars($n['message']); ?></div><div class="notif-time"><?php echo date('M d, g:i A', strtotime($n['created_at'])); ?></div></div>
                </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="empty-state"><span>🔔</span>No recent activity yet.</div>
            <?php endif; ?>
        </div>
    </div>

</div>
</div>


<style>
/* ── Live Countdown Card ─────────────────────────────── */
.countdown-card {
    display: flex;
    align-items: center;
    justify-content: space-between;
    background: rgba(59,158,255,0.08);
    border: 1px solid rgba(59,158,255,0.25);
    border-radius: 16px;
    padding: 16px 22px;
    margin-bottom: 22px;
    gap: 16px;
    transition: border-color 0.4s, background 0.4s;
}
.countdown-card.urgent   { background: rgba(245,166,35,0.09);  border-color: rgba(245,166,35,0.35); }
.countdown-card.critical { background: rgba(224,82,82,0.1);    border-color: rgba(224,82,82,0.4);  }
.countdown-card.due      { background: rgba(224,82,82,0.15);   border-color: rgba(224,82,82,0.55); animation: cardPulse 1s ease infinite; }
@keyframes cardPulse {
    0%,100% { box-shadow: none; }
    50%     { box-shadow: 0 0 0 4px rgba(224,82,82,0.15); }
}
.cd-card-left  { display: flex; align-items: center; gap: 14px; }
.cd-card-icon  { font-size: 28px; flex-shrink: 0; }
.cd-card-label {
    font-family: 'Syne', sans-serif;
    font-size: 14px; font-weight: 800;
    color: #fff; margin: 0 0 3px;
}
.cd-card-sub {
    font-family: 'Plus Jakarta Sans', sans-serif;
    font-size: 12px; font-weight: 600;
    color: rgba(255,255,255,0.35); margin: 0;
}
.cd-card-right  { flex-shrink: 0; }
.cd-card-time {
    font-family: 'Syne', sans-serif;
    font-size: 32px; font-weight: 900;
    color: #3b9eff; letter-spacing: 0.04em;
    transition: color 0.4s;
}
.cd-card-time.urgent   { color: #f5a623; }
.cd-card-time.critical { color: #e05252; }
.cd-card-time.due      { color: #e05252; animation: timePulse 0.8s ease infinite; }
@keyframes timePulse {
    0%,100% { opacity: 1; }
    50%      { opacity: 0.3; }
}

/* ── Home interval compact control ───────────────────── */
.home-interval-controls {
    display: flex; align-items: center; gap: 0;
    background: rgba(255,255,255,0.05);
    border: 1px solid rgba(46,204,138,0.3);
    border-radius: 50px; overflow: hidden;
}
.home-arrow-btn {
    width: 30px; height: 30px; border: none; background: transparent;
    color: rgba(255,255,255,0.5); font-size: 13px; cursor: pointer;
    display: flex; align-items: center; justify-content: center;
    transition: background 0.15s, color 0.15s; flex-shrink: 0;
}
.home-arrow-btn:hover  { background: rgba(46,204,138,0.15); color: var(--teal-light,#2ecc8a); }
.home-arrow-btn:active { background: rgba(46,204,138,0.25); }
.home-interval-display {
    display: flex; align-items: baseline; gap: 3px;
    padding: 0 10px;
    border-left: 1px solid rgba(255,255,255,0.08);
    border-right: 1px solid rgba(255,255,255,0.08);
    min-width: 56px; justify-content: center;
}
.interval-val-sm {
    font-family: 'Syne', sans-serif; font-size: 14px; font-weight: 900;
    color: var(--teal-light,#2ecc8a); display: inline-block;
    min-width: 20px; text-align: center; line-height: 30px;
}
.interval-val-sm.tick-sm  { animation: drumUpSm  0.2s ease forwards; }
.interval-val-sm.tick-sm2 { animation: drumDnSm  0.2s ease forwards; }
@keyframes drumUpSm {
    0%  { transform:translateY(0);    opacity:1; }
    40% { transform:translateY(-7px); opacity:0; }
    41% { transform:translateY(7px);  opacity:0; }
    100%{ transform:translateY(0);    opacity:1; }
}
@keyframes drumDnSm {
    0%  { transform:translateY(0);   opacity:1; }
    40% { transform:translateY(7px); opacity:0; }
    41% { transform:translateY(-7px);opacity:0; }
    100%{ transform:translateY(0);   opacity:1; }
}
.home-interval-unit { font-size:10px; font-weight:700; color:rgba(255,255,255,0.3); }
.home-save-btn {
    width:30px; height:30px; border:none;
    border-left:1px solid rgba(255,255,255,0.08);
    background:transparent; color:var(--teal-light,#2ecc8a);
    font-size:13px; cursor:pointer;
    display:flex; align-items:center; justify-content:center;
    transition:background 0.15s; flex-shrink:0;
}
.home-save-btn:hover  { background:rgba(46,204,138,0.15); }
.home-save-btn:active { background:rgba(46,204,138,0.25); }
.home-save-btn.saved  { color:rgba(46,204,138,0.4); cursor:default; }
.interval-home-toast {
    font-family:'Plus Jakarta Sans',sans-serif; font-size:11px; font-weight:700;
    color:var(--teal-light,#2ecc8a); min-height:14px;
    margin-top:4px; opacity:0; transition:opacity 0.3s;
}
.interval-home-toast.show { opacity:1; }
</style>

<script>
// ── Live countdown ─────────────────────────────────────
const DASH_INTERVAL  = <?php echo (int)$ping_interval; ?>;
const SERVER_SECONDS = <?php echo (int)$seconds_remaining; ?>;

<?php if ($trip_active): ?>
const dashTimeEl  = document.getElementById('dashCdTime');
const dashCard    = document.getElementById('countdownCard');
const cdCardLabel = document.getElementById('cdCardLabel');
const intervalMs  = DASH_INTERVAL * 60 * 1000;

// Use localStorage to survive page navigation.
// Key includes user_id + interval so it auto-resets when interval changes.
const TIMER_KEY = 'rs_timer_<?php echo $user_id; ?>_' + DASH_INTERVAL;
const stored    = parseInt(localStorage.getItem(TIMER_KEY) || '0');
const now       = Date.now();

// Accept stored value only if it's still in the future and within one full interval
let endTime;
if (stored > now && stored <= now + intervalMs) {
    endTime = stored; // valid — keep counting from where we left off
} else {
    // No valid stored time — use PHP's server-calculated remaining seconds
    endTime = now + (SERVER_SECONDS * 1000);
    localStorage.setItem(TIMER_KEY, endTime);
}

function dashFormat(s) {
    return String(Math.floor(s/60)).padStart(2,'0') + ':' + String(s%60).padStart(2,'0');
}

function updateDashCard() {
    const secs = Math.max(0, Math.round((endTime - Date.now()) / 1000));
    const pct  = secs / (DASH_INTERVAL * 60);

    if (secs <= 0) {
        dashTimeEl.textContent  = '00:00';
        dashTimeEl.className    = 'cd-card-time due';
        dashCard.className      = 'countdown-card due';
        cdCardLabel.textContent = '🔔 Check-in Due!';
        // Reset for next cycle
        endTime = Date.now() + intervalMs;
        localStorage.setItem(TIMER_KEY, endTime);
        return;
    }

    dashTimeEl.textContent  = dashFormat(secs);
    cdCardLabel.textContent = 'Next Check-in';

    if (pct <= 0.1)       { dashTimeEl.className = 'cd-card-time critical'; dashCard.className = 'countdown-card critical'; }
    else if (pct <= 0.25) { dashTimeEl.className = 'cd-card-time urgent';   dashCard.className = 'countdown-card urgent'; }
    else                  { dashTimeEl.className = 'cd-card-time';          dashCard.className = 'countdown-card'; }
}

updateDashCard();
setInterval(updateDashCard, 1000);
<?php endif; ?>
</script>


<?php require_once __DIR__ . '/includes/footer.php'; ?>
