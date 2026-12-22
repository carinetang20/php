<?php
session_start();

include '../db.php';
include '../includes/auth.php';
requireLogin();

include '../includes/theme.php';
include '../includes/header.php';

$user_id = (int) $_SESSION['user_id'];
$theme = getTheme($conn, $user_id);
$jsVersion = (string) (@filemtime(__DIR__ . '/../includes/signbridge.js') ?: time());
$cssVersion = (string) (@filemtime(__DIR__ . '/../includes/signbridge.css') ?: time());
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>SignBridge | Community Connect</title>
<link href="https://fonts.googleapis.com/css2?family=Outfit:wght@500;600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="../includes/signbridge.css?v=<?= htmlspecialchars($cssVersion) ?>">
</head>
<body class="<?= htmlspecialchars(bodyTheme($theme)) ?> app-bg">
<?php include 'user_sidebar.php'; ?>
<div class="main-content">
<div class="sb-page">

    <section class="sb-hero">
        <span class="sb-badge"><i class="bi bi-hand-index"></i> Accessibility · BIM-inspired</span>
        <h1>SignBridge</h1>
        <p>
            A two-way communication assistant for Deaf and hearing users.
            Sign into the camera to speak a message, or type and talk to see a signer reply.
        </p>
        <div class="sb-stats">
            <div class="sb-stat"><strong>30+</strong><span>Community signs</span></div>
            <div class="sb-stat"><strong>2-way</strong><span>Sign ↔ speech</span></div>
            <div class="sb-stat"><strong>Live</strong><span>Confidence + clarify</span></div>
        </div>
    </section>

    <div class="sb-note">
        <i class="bi bi-info-circle"></i>
        <div>
            Hold each sign still for about a second. The assistant builds a sentence, then reads it aloud.
            If it is unsure, pick the correct word so it can adapt to your signing style.
        </div>
    </div>

    <div class="sb-tabs" role="tablist">
        <button type="button" class="sb-tab active" data-tab="sign" role="tab" aria-selected="true">
            <i class="bi bi-camera-video"></i> Sign → Speech
        </button>
        <button type="button" class="sb-tab" data-tab="speech" role="tab" aria-selected="false">
            <i class="bi bi-mic"></i> Speech → Sign
        </button>
        <button type="button" class="sb-tab" data-tab="calibrate" role="tab" aria-selected="false">
            <i class="bi bi-person-check"></i> Calibrate
        </button>
        <button type="button" class="sb-tab" data-tab="guide" role="tab" aria-selected="false">
            <i class="bi bi-journal-text"></i> Sign guide
        </button>
    </div>

    <section class="sb-panel active" id="panel-sign" data-panel="sign">
        <div class="sb-grid">
            <div class="sb-card">
                <div class="sb-card-head">
                    <h2><i class="bi bi-camera-video"></i> Camera</h2>
                    <span class="sb-live-chip" id="liveChip">Live</span>
                </div>
                <div class="sb-stage" id="cameraStage">
                    <video id="sbVideo" playsinline muted></video>
                    <canvas id="sbOverlay"></canvas>
                    <div class="sb-idle-note" id="cameraIdle">
                        <i class="bi bi-hand-index"></i>
                        <p>Start the camera, then sign facing the webcam. A skeleton overlay appears when a hand is detected.</p>
                    </div>
                </div>
                <div class="sb-actions">
                    <button type="button" class="sb-btn primary" id="btnStartCam"><i class="bi bi-play-fill"></i> Start camera</button>
                    <button type="button" class="sb-btn ghost" id="btnStopCam" disabled><i class="bi bi-stop-fill"></i> Stop</button>
                    <button type="button" class="sb-btn ghost" id="btnMuteTts"><i class="bi bi-volume-up"></i> Voice on</button>
                </div>
            </div>

            <div class="sb-card">
                <div class="sb-card-head">
                    <h2><i class="bi bi-translate"></i> Interpretation</h2>
                </div>
                <div class="sb-status">
                    <div class="sb-guess" id="liveGuess">—</div>
                    <div class="sb-guess-sub" id="liveGuessMeta">Waiting for a hand…</div>
                    <div class="sb-meter" aria-hidden="true"><span id="confBar"></span></div>
                    <p class="sb-sentence" id="sentenceBox" style="margin-top:14px">Your sentence will appear here.</p>
                    <div class="sb-clarify" id="clarifyBox">
                        <p>I’m not completely sure. Did you mean:</p>
                        <div class="sb-chips" id="clarifyChips"></div>
                    </div>
                </div>
                <div class="sb-actions">
                    <button type="button" class="sb-btn primary" id="btnSpeak"><i class="bi bi-megaphone"></i> Speak sentence</button>
                    <button type="button" class="sb-btn ghost" id="btnClearSign"><i class="bi bi-eraser"></i> Clear</button>
                </div>
                <div class="sb-log" id="signLog" aria-live="polite"></div>
            </div>
        </div>
    </section>

    <section class="sb-panel" id="panel-speech" data-panel="speech">
        <div class="sb-grid">
            <div class="sb-card">
                <div class="sb-card-head">
                    <h2><i class="bi bi-person-video"></i> Signer avatar</h2>
                </div>
                <div class="sb-stage sb-avatar-stage" id="avatarStage">
                    <canvas id="sbAvatar"></canvas>
                </div>
                <div class="sb-now-signing" id="nowSigning">Ready to sign a reply.</div>
            </div>

            <div class="sb-card">
                <div class="sb-card-head">
                    <h2><i class="bi bi-chat-quote"></i> Hearing person</h2>
                </div>
                <div class="sb-input-row">
                    <input type="text" id="speechText" placeholder="Type a message, e.g. The library is on the second floor" autocomplete="off">
                </div>
                <div class="sb-actions">
                    <button type="button" class="sb-btn primary" id="btnSignText"><i class="bi bi-play-fill"></i> Sign it</button>
                    <button type="button" class="sb-btn ghost" id="btnListen"><i class="bi bi-mic"></i> Listen</button>
                    <button type="button" class="sb-btn ghost" id="btnStopSign"><i class="bi bi-pause-fill"></i> Stop</button>
                </div>
                <div class="sb-phrases" id="quickPhrases"></div>
                <div class="sb-log" id="speechLog"></div>
            </div>
        </div>
    </section>

    <section class="sb-panel" id="panel-calibrate" data-panel="calibrate">
        <div class="sb-grid">
            <div class="sb-card">
                <div class="sb-card-head">
                    <h2><i class="bi bi-camera-video"></i> Calibration camera</h2>
                </div>
                <div class="sb-stage" id="calStage">
                    <video id="sbCalVideo" playsinline muted></video>
                    <canvas id="sbCalOverlay"></canvas>
                    <div class="sb-idle-note" id="calIdle">
                        <i class="bi bi-person-check"></i>
                        <p>Calibration stores your signing style so recognition can adapt to you.</p>
                    </div>
                </div>
                <div class="sb-actions">
                    <button type="button" class="sb-btn primary" id="btnCalStart"><i class="bi bi-play-fill"></i> Start camera</button>
                    <button type="button" class="sb-btn ghost" id="btnCalCapture" disabled><i class="bi bi-record-circle"></i> Capture this sign</button>
                    <button type="button" class="sb-btn ghost" id="btnCalReset"><i class="bi bi-arrow-counterclockwise"></i> Reset profile</button>
                </div>
            </div>
            <div class="sb-card">
                <div class="sb-card-head">
                    <h2><i class="bi bi-sliders"></i> Personalised signer profile</h2>
                </div>
                <div class="sb-status">
                    <div class="sb-guess" id="calSignName">HELLO</div>
                    <div class="sb-guess-sub" id="calHint">Hold the sign shown, then capture several frames.</div>
                </div>
                <div class="sb-cal-progress"><span id="calBar"></span></div>
                <div class="sb-actions">
                    <button type="button" class="sb-btn ghost" id="btnCalPrev"><i class="bi bi-chevron-left"></i> Previous</button>
                    <button type="button" class="sb-btn ghost" id="btnCalNext">Next <i class="bi bi-chevron-right"></i></button>
                </div>
                <div class="sb-status">
                    <p class="sb-guess-sub" id="calSummary">No personalised signs saved yet.</p>
                </div>
            </div>
        </div>
    </section>

    <section class="sb-panel" id="panel-guide" data-panel="guide">
        <div class="sb-guide-grid" id="guideGrid"></div>
    </section>

</div>
<?php include '../includes/footer.php'; ?>
</div>

<div class="sb-toast" id="sbToast" role="status"></div>

<script>
window.CC_SIGNBRIDGE = <?= json_encode(['userId' => $user_id], JSON_UNESCAPED_UNICODE) ?>;
</script>
<script src="https://cdn.jsdelivr.net/npm/@mediapipe/hands@0.4.1675469240/hands.js" crossorigin="anonymous"></script>
<script src="../includes/signbridge.js?v=<?= htmlspecialchars($jsVersion) ?>"></script>
</body>
</html>
