/**
 * SignBridge — webcam sign recognition + speech-to-sign avatar.
 */
(function () {
    'use strict';

    var boot = window.CC_SIGNBRIDGE || {};
    var profileKey = 'cc-signbridge-profile-' + String(boot.userId || 'guest');

    var HAND_EDGES = [
        [0, 1], [1, 2], [2, 3], [3, 4],
        [0, 5], [5, 6], [6, 7], [7, 8],
        [0, 9], [9, 10], [10, 11], [11, 12],
        [0, 13], [13, 14], [14, 15], [15, 16],
        [0, 17], [17, 18], [18, 19], [19, 20],
        [5, 9], [9, 13], [13, 17]
    ];

    var VOCAB = [
        { id: 'HELLO', label: 'HELLO', speak: 'Hello', how: 'Open palm facing the camera, small side-to-side wave.', fingers: [1, 1, 1, 1, 1], motion: 'wave', holdOk: true },
        { id: 'GOODBYE', label: 'GOODBYE', speak: 'Goodbye', how: 'Open palm with a larger wave, as if waving someone off.', fingers: [1, 1, 1, 1, 1], motion: 'wave', holdOk: false },
        { id: 'YES', label: 'YES', speak: 'Yes', how: 'Make a fist and nod it up and down.', fingers: [0, 0, 0, 0, 0], motion: 'nod', holdOk: true },
        { id: 'NO', label: 'NO', speak: 'No', how: 'Point with the index finger and wag it side to side.', fingers: [0, 1, 0, 0, 0], motion: 'wave' },
        { id: 'THANK_YOU', label: 'THANK YOU', speak: 'Thank you', how: 'Flat open hand starts near the chin, then moves forward.', fingers: [1, 1, 1, 1, 1], motion: 'thrust', holdOk: false, high: true },
        { id: 'PLEASE', label: 'PLEASE', speak: 'Please', how: 'Open palm circles on the chest.', fingers: [1, 1, 1, 1, 1], motion: 'circle' },
        { id: 'GOOD', label: 'GOOD', speak: 'Good', how: 'Thumbs up.', fingers: [1, 0, 0, 0, 0], thumb: 'up' },
        { id: 'BAD', label: 'BAD', speak: 'Bad', how: 'Thumbs down.', fingers: [1, 0, 0, 0, 0], thumb: 'down' },
        { id: 'YOU', label: 'YOU', speak: 'You', how: 'Index finger points toward the other person / camera.', fingers: [0, 1, 0, 0, 0], motion: 'hold' },
        { id: 'I', label: 'I / ME', speak: 'I', how: 'Pinky finger extended (ASL letter I).', fingers: [0, 0, 0, 0, 1] },
        { id: 'WANT', label: 'WANT', speak: 'want', how: 'Clawed hand (fingers bent) pulling slightly toward you.', fingers: [0, 0, 0, 0, 0], claw: true, motion: 'pull' },
        { id: 'WHERE', label: 'WHERE', speak: 'Where', how: 'Index finger pointing, small side-to-side shake.', fingers: [0, 1, 0, 0, 0], motion: 'wave' },
        { id: 'WHAT', label: 'WHAT', speak: 'What', how: 'Open hands with a small shake, palms slightly up.', fingers: [1, 1, 1, 1, 1], motion: 'wave', palmUp: true },
        { id: 'HELP', label: 'HELP', speak: 'Help', how: 'Fist of one hand rests on the open palm of the other.', twoHands: 'fist-on-palm' },
        { id: 'WATER', label: 'WATER', speak: 'water', how: 'Three fingers up (W) near the chin.', fingers: [0, 1, 1, 1, 0], high: true },
        { id: 'FOOD', label: 'FOOD', speak: 'food', how: 'Pinch thumb and fingertips together near the mouth.', pinch: true, high: true },
        { id: 'LIBRARY', label: 'LIBRARY', speak: 'library', how: 'L-shape: thumb and index at right angles.', fingers: [1, 1, 0, 0, 0], shape: 'L' },
        { id: 'BATHROOM', label: 'BATHROOM', speak: 'bathroom', how: 'Fist shaken side to side.', fingers: [0, 0, 0, 0, 0], motion: 'wave' },
        { id: 'STOP', label: 'STOP', speak: 'Stop', how: 'Flat palm facing the camera, held still.', fingers: [1, 1, 1, 1, 1], motion: 'hold' },
        { id: 'OK', label: 'OK', speak: 'OK', how: 'Thumb and index form a circle, other fingers up.', pinch: true, fingers: [1, 1, 1, 1, 1], ok: true },
        { id: 'LOVE', label: 'LOVE', speak: 'I love you', how: 'Thumb, index and pinky extended (ILY).', fingers: [1, 1, 0, 0, 1] },
        { id: 'PHONE', label: 'PHONE', speak: 'phone', how: 'Thumb and pinky extended, like a handset.', fingers: [1, 0, 0, 0, 1] },
        { id: 'SORRY', label: 'SORRY', speak: 'Sorry', how: 'Fist circles on the chest.', fingers: [0, 0, 0, 0, 0], motion: 'circle' },
        { id: 'REPEAT', label: 'REPEAT', speak: 'repeat', how: 'Index finger draws a small circle.', fingers: [0, 1, 0, 0, 0], motion: 'circle' },
        { id: 'UNDERSTAND', label: 'UNDERSTAND', speak: 'understand', how: 'Index finger flicks upward near the temple.', fingers: [0, 1, 0, 0, 0], motion: 'up', high: true },
        { id: 'NAME', label: 'NAME', speak: 'name', how: 'Index and middle fingers together, tapping.', fingers: [0, 1, 1, 0, 0], together: true },
        { id: 'COMMUNITY', label: 'COMMUNITY', speak: 'community', how: 'C-shape with thumb and fingers curved.', fingers: [1, 1, 0, 0, 0], shape: 'C' },
        { id: 'EMERGENCY', label: 'EMERGENCY', speak: 'Emergency', how: 'Both open hands waving quickly.', twoHands: 'both-open-wave', fingers: [1, 1, 1, 1, 1], motion: 'wave' },
        { id: 'TIME', label: 'TIME', speak: 'time', how: 'Tap the wrist of one hand with the index of the other.', twoHands: 'tap-wrist' }
    ];

    var PHRASES = [
        { keys: ['WHERE', 'LIBRARY'], text: 'Where is the library?' },
        { keys: ['WHERE', 'BATHROOM'], text: 'Where is the bathroom?' },
        { keys: ['WHERE', 'FOOD'], text: 'Where is the food?' },
        { keys: ['I', 'WANT', 'WATER'], text: 'I want water.' },
        { keys: ['I', 'WANT', 'FOOD'], text: 'I want food.' },
        { keys: ['I', 'WANT', 'HELP'], text: 'I want help.' },
        { keys: ['THANK_YOU', 'YOU'], text: 'Thank you.' },
        { keys: ['PLEASE', 'HELP'], text: 'Please help me.' },
        { keys: ['PLEASE', 'REPEAT'], text: 'Please repeat.' },
        { keys: ['HELP', 'I'], text: 'Help me.' },
        { keys: ['I', 'UNDERSTAND'], text: 'I understand.' },
        { keys: ['WHAT', 'TIME'], text: 'What time is it?' },
        { keys: ['WHAT', 'YOU'], text: 'What did you say?' }
    ];

    var STOPWORDS = {
        the: 1, a: 1, an: 1, is: 1, are: 1, am: 1, to: 1, of: 1, for: 1, on: 1, at: 1, in: 1, and: 1, or: 1, it: 1, this: 1, that: 1, with: 1
    };

    var WORD_MAP = {
        hello: 'HELLO', hi: 'HELLO', hey: 'HELLO',
        goodbye: 'GOODBYE', bye: 'GOODBYE',
        yes: 'YES', yeah: 'YES', yep: 'YES',
        no: 'NO', nope: 'NO',
        thank: 'THANK_YOU', thanks: 'THANK_YOU',
        please: 'PLEASE',
        good: 'GOOD', great: 'GOOD',
        bad: 'BAD',
        you: 'YOU', your: 'YOU',
        i: 'I', me: 'I', my: 'I',
        want: 'WANT', need: 'WANT',
        where: 'WHERE',
        what: 'WHAT',
        help: 'HELP',
        water: 'WATER', drink: 'WATER',
        food: 'FOOD', eat: 'FOOD', hungry: 'FOOD',
        library: 'LIBRARY',
        bathroom: 'BATHROOM', toilet: 'BATHROOM', restroom: 'BATHROOM',
        stop: 'STOP',
        ok: 'OK', okay: 'OK',
        love: 'LOVE',
        phone: 'PHONE', call: 'PHONE',
        sorry: 'SORRY',
        repeat: 'REPEAT', again: 'REPEAT',
        understand: 'UNDERSTAND',
        name: 'NAME',
        community: 'COMMUNITY', campus: 'COMMUNITY',
        emergency: 'EMERGENCY',
        time: 'TIME'
    };

    var QUICK_PHRASES = [
        'Hello',
        'Thank you',
        'Where is the library?',
        'The library is on the second floor.',
        'I want water',
        'Please help me',
        'Please repeat',
        'Goodbye'
    ];

    var CAL_SIGNS = ['HELLO', 'YES', 'NO', 'THANK_YOU', 'GOOD', 'YOU', 'I', 'WATER', 'LIBRARY', 'LOVE'];

    var state = {
        hands: null,
        stream: null,
        raf: 0,
        running: false,
        ttsOn: true,
        history: [],
        committed: [],
        pending: null,
        pendingCount: 0,
        lastCommitAt: 0,
        lastHandAt: 0,
        spokenFor: '',
        profile: loadProfile(),
        calIndex: 0,
        calBuffer: [],
        avatarAnim: null,
        listenRec: null,
        listening: false
    };

    function $(id) { return document.getElementById(id); }

    function dist(a, b) {
        var dx = a.x - b.x;
        var dy = a.y - b.y;
        var dz = (a.z || 0) - (b.z || 0);
        return Math.sqrt(dx * dx + dy * dy + dz * dz);
    }

    function clamp(n, a, b) { return Math.max(a, Math.min(b, n)); }

    function now() { return Date.now(); }

    function toast(msg) {
        var el = $('sbToast');
        if (!el) return;
        el.textContent = msg;
        el.classList.add('show');
        clearTimeout(toast._t);
        toast._t = setTimeout(function () { el.classList.remove('show'); }, 2200);
    }

    function loadProfile() {
        try {
            var raw = localStorage.getItem(profileKey);
            if (!raw) return { templates: {} };
            var parsed = JSON.parse(raw);
            return parsed && parsed.templates ? parsed : { templates: {} };
        } catch (e) {
            return { templates: {} };
        }
    }

    function saveProfile() {
        localStorage.setItem(profileKey, JSON.stringify({
            version: 1,
            templates: state.profile.templates,
            updatedAt: new Date().toISOString()
        }));
        updateCalSummary();
    }

    function vocabById(id) {
        for (var i = 0; i < VOCAB.length; i++) {
            if (VOCAB[i].id === id) return VOCAB[i];
        }
        return null;
    }

    function fingerExtended(lm, tip, pip, mcp) {
        return dist(lm[tip], lm[0]) > dist(lm[pip], lm[0]) * 1.12;
    }

    function fingerCurl(lm, tip, pip, mcp) {
        var straight = dist(lm[mcp], lm[tip]);
        var via = dist(lm[mcp], lm[pip]) + dist(lm[pip], lm[tip]);
        if (via < 0.0001) return 0;
        return clamp(1 - (straight / via), 0, 1);
    }

    function extractFeatures(lm) {
        var ext = [
            dist(lm[4], lm[0]) > dist(lm[2], lm[0]) * 1.08 ? 1 : 0,
            fingerExtended(lm, 8, 6, 5) ? 1 : 0,
            fingerExtended(lm, 12, 10, 9) ? 1 : 0,
            fingerExtended(lm, 16, 14, 13) ? 1 : 0,
            fingerExtended(lm, 20, 18, 17) ? 1 : 0
        ];
        var curls = [
            fingerCurl(lm, 4, 3, 2),
            fingerCurl(lm, 8, 6, 5),
            fingerCurl(lm, 12, 10, 9),
            fingerCurl(lm, 16, 14, 13),
            fingerCurl(lm, 20, 18, 17)
        ];
        var pinch = dist(lm[4], lm[8]) < 0.055;
        var avgCurl = (curls[1] + curls[2] + curls[3] + curls[4]) / 4;
        var thumbUp = lm[4].y < lm[2].y - 0.05 && ext[0] && !ext[1];
        var thumbDown = lm[4].y > lm[2].y + 0.05 && ext[0] && !ext[1];
        var together = dist(lm[8], lm[12]) < 0.045;
        var vector = ext.concat([
            pinch ? 1 : 0,
            thumbUp ? 1 : 0,
            thumbDown ? 1 : 0,
            lm[0].x, lm[0].y, lm[0].z || 0,
            avgCurl
        ]);
        return {
            extended: ext,
            curls: curls,
            pinch: pinch,
            avgCurl: avgCurl,
            thumbDir: thumbUp ? 'up' : (thumbDown ? 'down' : 'side'),
            together: together,
            high: lm[0].y < 0.42,
            wrist: { x: lm[0].x, y: lm[0].y, z: lm[0].z || 0 },
            vector: vector,
            palmUp: (lm[9].y > lm[0].y)
        };
    }

    function motionFromHistory(samples) {
        if (samples.length < 6) return 'hold';
        var xs = samples.map(function (s) { return s.x; });
        var ys = samples.map(function (s) { return s.y; });
        var zs = samples.map(function (s) { return s.z; });
        var ampX = Math.max.apply(null, xs) - Math.min.apply(null, xs);
        var ampY = Math.max.apply(null, ys) - Math.min.apply(null, ys);
        var netX = xs[xs.length - 1] - xs[0];
        var netY = ys[ys.length - 1] - ys[0];
        var netZ = zs[zs.length - 1] - zs[0];
        var zx = 0;
        var zy = 0;
        for (var i = 2; i < xs.length; i++) {
            if ((xs[i] - xs[i - 1]) * (xs[i - 1] - xs[i - 2]) < 0) zx++;
            if ((ys[i] - ys[i - 1]) * (ys[i - 1] - ys[i - 2]) < 0) zy++;
        }
        if (ampX > 0.045 && zx >= 2 && ampX > ampY * 0.8) return 'wave';
        if (ampY > 0.04 && zy >= 2 && ampY > ampX) return 'nod';
        if (ampX > 0.03 && ampY > 0.03 && zx >= 1 && zy >= 1) return 'circle';
        if (netY < -0.06) return 'up';
        if (netZ < -0.04 || netY < -0.04) return 'thrust';
        if (netZ > 0.035) return 'pull';
        if (Math.abs(netX) < 0.02 && Math.abs(netY) < 0.02) return 'hold';
        return 'hold';
    }

    function cosine(a, b) {
        var dot = 0, na = 0, nb = 0, i;
        var n = Math.min(a.length, b.length);
        for (i = 0; i < n; i++) {
            dot += a[i] * b[i];
            na += a[i] * a[i];
            nb += b[i] * b[i];
        }
        if (na < 0.0001 || nb < 0.0001) return 0;
        return dot / (Math.sqrt(na) * Math.sqrt(nb));
    }

    function fingerScore(expected, actual) {
        if (!expected) return 0.5;
        var hits = 0, total = 0;
        for (var i = 0; i < 5; i++) {
            if (expected[i] === null || expected[i] === undefined) continue;
            total++;
            if (expected[i] === actual[i]) hits++;
        }
        return total ? hits / total : 0.5;
    }

    function classify(hands, motion) {
        if (!hands || !hands.length) return [];

        var feats = hands.map(function (h) { return extractFeatures(h); });
        var primary = feats[0];
        var two = feats.length > 1 ? feats[1] : null;
        var scores = [];

        for (var i = 0; i < VOCAB.length; i++) {
            var item = VOCAB[i];
            var s = 0.15;

            if (item.twoHands === 'fist-on-palm' && two) {
                var aFist = primary.extended.reduce(function (n, v) { return n + v; }, 0) <= 1;
                var bOpen = two.extended.reduce(function (n, v) { return n + v; }, 0) >= 3;
                var bFist = two.extended.reduce(function (n, v) { return n + v; }, 0) <= 1;
                var aOpen = primary.extended.reduce(function (n, v) { return n + v; }, 0) >= 3;
                s = ((aFist && bOpen) || (bFist && aOpen)) ? 0.92 : 0.1;
            } else if (item.twoHands === 'both-open-wave' && two && motion === 'wave') {
                var openA = primary.extended.reduce(function (n, v) { return n + v; }, 0) >= 4;
                var openB = two.extended.reduce(function (n, v) { return n + v; }, 0) >= 4;
                s = openA && openB ? 0.9 : 0.2;
            } else if (item.twoHands === 'tap-wrist' && two) {
                s = dist(hands[0][8], hands[1][0]) < 0.12 ? 0.88 : 0.15;
            } else {
                s = fingerScore(item.fingers, primary.extended);

                if (item.pinch) s = s * 0.45 + (primary.pinch ? 0.55 : 0.05);
                if (item.ok) s = primary.pinch && primary.extended[2] && primary.extended[3] ? 0.9 : s * 0.4;
                if (item.claw) s = (!primary.pinch && primary.avgCurl > 0.28 && primary.avgCurl < 0.7) ? 0.82 : s * 0.35;
                if (item.together) s = primary.together ? Math.max(s, 0.8) : s * 0.6;
                if (item.thumb === 'up') s = primary.thumbDir === 'up' ? 0.93 : 0.08;
                if (item.thumb === 'down') s = primary.thumbDir === 'down' ? 0.93 : 0.08;
                if (item.shape === 'L') {
                    s = primary.extended[0] && primary.extended[1] && !primary.extended[2] ? 0.88 : s * 0.4;
                }
                if (item.shape === 'C') {
                    s = primary.extended[0] && primary.extended[1] && primary.curls[1] > 0.18 ? 0.8 : s * 0.45;
                }
                if (item.high) s += primary.high ? 0.08 : -0.05;
                if (item.palmUp) s += primary.palmUp ? 0.06 : 0;

                if (item.motion) {
                    if (motion === item.motion) s += 0.18;
                    else if (motion === 'hold' && (item.holdOk || item.motion === 'hold')) s += 0.06;
                    else if (item.motion !== 'hold') s -= 0.08;
                }
            }

            var tpl = state.profile.templates[item.id];
            if (tpl && tpl.vector) {
                var sim = cosine(primary.vector, tpl.vector);
                s = s * 0.55 + ((sim + 1) / 2) * 0.45;
            }

            scores.push({ id: item.id, label: item.label, speak: item.speak, score: clamp(s, 0, 1) });
        }

        scores.sort(function (a, b) { return b.score - a.score; });

        if (scores[0] && scores[1]) {
            if (scores[0].id === 'HELLO' && scores[1].id === 'GOODBYE' && motion === 'wave') {
                scores[0] = scores.find(function (x) { return x.id === 'GOODBYE'; }) || scores[0];
            }
            if (scores[0].id === 'YOU' && motion === 'wave') {
                var where = scores.find(function (x) { return x.id === 'WHERE'; });
                var noh = scores.find(function (x) { return x.id === 'NO'; });
                if (where) scores[0] = where;
                else if (noh) scores[0] = noh;
            }
            if (scores[0].id === 'YES' && motion === 'wave') {
                var bath = scores.find(function (x) { return x.id === 'BATHROOM'; });
                if (bath) scores[0] = bath;
            }
        }

        scores.sort(function (a, b) { return b.score - a.score; });
        return scores;
    }

    function expandSentence(ids) {
        if (!ids.length) return '';
        var best = null;
        var bestLen = 0;
        for (var p = 0; p < PHRASES.length; p++) {
            var keys = PHRASES[p].keys;
            if (keys.length > ids.length) continue;
            var ok = true;
            for (var k = 0; k < keys.length; k++) {
                if (ids[k] !== keys[k]) { ok = false; break; }
            }
            if (ok && keys.length > bestLen) {
                best = PHRASES[p].text;
                bestLen = keys.length;
            }
        }
        if (best && bestLen === ids.length) return best;

        var words = ids.map(function (id) {
            var v = vocabById(id);
            return v ? v.speak : id;
        });
        var joined = words.join(' ');
        return joined.charAt(0).toUpperCase() + joined.slice(1) + (joined.indexOf('?') >= 0 ? '' : '.');
    }

    function speak(text) {
        if (!state.ttsOn || !text || !window.speechSynthesis) return;
        window.speechSynthesis.cancel();
        var u = new SpeechSynthesisUtterance(text);
        u.rate = 0.95;
        u.lang = 'en-MY';
        window.speechSynthesis.speak(u);
    }

    function setGuess(label, meta, conf) {
        $('liveGuess').textContent = label;
        $('liveGuessMeta').textContent = meta;
        $('confBar').style.width = Math.round(clamp(conf, 0, 1) * 100) + '%';
    }

    function renderSentence() {
        var text = expandSentence(state.committed);
        $('sentenceBox').textContent = text || 'Your sentence will appear here.';
        return text;
    }

    function pushLog(containerId, title, body) {
        var box = $(containerId);
        if (!box) return;
        var item = document.createElement('div');
        item.className = 'sb-log-item';
        item.innerHTML = '<strong>' + title + '</strong>' + escapeHtml(body);
        box.prepend(item);
        while (box.children.length > 8) box.removeChild(box.lastChild);
    }

    function escapeHtml(s) {
        return String(s).replace(/[&<>"']/g, function (c) {
            return ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' })[c];
        });
    }

    function showClarify(top) {
        var box = $('clarifyBox');
        var chips = $('clarifyChips');
        chips.innerHTML = '';
        var options = top.slice(0, 3);
        options.forEach(function (opt) {
            var btn = document.createElement('button');
            btn.type = 'button';
            btn.className = 'sb-chip';
            btn.textContent = opt.label + ' · ' + Math.round(opt.score * 100) + '%';
            btn.addEventListener('click', function () {
                commitSign(opt.id, 1, true);
                hideClarify();
            });
            chips.appendChild(btn);
        });
        box.classList.add('show');
        state.pendingClarify = top;
    }

    function hideClarify() {
        $('clarifyBox').classList.remove('show');
        state.pendingClarify = null;
    }

    function commitSign(id, conf, fromClarify) {
        var last = state.committed[state.committed.length - 1];
        if (last === id && now() - state.lastCommitAt < 900) return;
        state.committed.push(id);
        state.lastCommitAt = now();
        state.pending = null;
        state.pendingCount = 0;
        var item = vocabById(id);
        var label = item ? item.label : id;
        pushLog('signLog', fromClarify ? 'Corrected' : 'Recognised', label + ' (' + Math.round(conf * 100) + '%)');
        var sentence = renderSentence();
        if (state.profile.templates[id]) {
            /* already adapted */
        }
        if (sentence && sentence !== state.spokenFor && state.committed.length >= 1) {
            /* wait for pause to speak full sentence */
        }
        setGuess(label, 'Locked into sentence', conf);
    }

    function maybeFinaliseSentence() {
        if (!state.committed.length) return;
        if (now() - state.lastCommitAt < 1400) return;
        if (now() - state.lastHandAt < 600) return;
        var text = renderSentence();
        if (text && text !== state.spokenFor) {
            state.spokenFor = text;
            speak(text);
            pushLog('signLog', 'Sentence', text);
        }
    }

    function onHands(landmarksList) {
        var overlay = $('sbOverlay');
        var video = $('sbVideo');
        if (!overlay || !video) return;
        var ctx = overlay.getContext('2d');
        overlay.width = overlay.clientWidth;
        overlay.height = overlay.clientHeight;
        ctx.clearRect(0, 0, overlay.width, overlay.height);

        if (!landmarksList || !landmarksList.length) {
            setGuess('—', 'No hand in view', 0);
            maybeFinaliseSentence();
            return;
        }

        state.lastHandAt = now();
        landmarksList.forEach(function (lm) { drawHand(ctx, overlay, lm); });

        var wrist = landmarksList[0][0];
        state.history.push({ x: wrist.x, y: wrist.y, z: wrist.z || 0, t: now() });
        if (state.history.length > 14) state.history.shift();
        var motion = motionFromHistory(state.history);

        var ranked = classify(landmarksList, motion);
        if (!ranked.length) return;
        var best = ranked[0];
        var second = ranked[1] || { score: 0 };
        var unsure = best.score < 0.62 || (best.score - second.score) < 0.1;

        setGuess(best.label, (unsure ? 'Uncertain · ' : '') + motion + ' · ' + Math.round(best.score * 100) + '%', best.score);

        if (unsure && best.score > 0.42) {
            if (state.pending === best.id) state.pendingCount++;
            else { state.pending = best.id; state.pendingCount = 1; }
            if (state.pendingCount === 10) showClarify(ranked);
            return;
        }

        hideClarify();
        if (state.pending === best.id) state.pendingCount++;
        else { state.pending = best.id; state.pendingCount = 1; }

        if (state.pendingCount >= 9 && best.score >= 0.62) {
            commitSign(best.id, best.score, false);
        }
    }

    function drawHand(ctx, canvas, lm) {
        ctx.lineWidth = 3;
        ctx.strokeStyle = 'rgba(34,197,94,0.9)';
        ctx.fillStyle = '#4ade80';
        HAND_EDGES.forEach(function (edge) {
            var a = lm[edge[0]];
            var b = lm[edge[1]];
            ctx.beginPath();
            ctx.moveTo((1 - a.x) * canvas.width, a.y * canvas.height);
            ctx.lineTo((1 - b.x) * canvas.width, b.y * canvas.height);
            ctx.stroke();
        });
        lm.forEach(function (p) {
            ctx.beginPath();
            ctx.arc((1 - p.x) * canvas.width, p.y * canvas.height, 4, 0, Math.PI * 2);
            ctx.fill();
        });
    }

    async function createHands() {
        if (state.hands) return state.hands;
        if (typeof Hands === 'undefined') {
            throw new Error('Hand tracking library failed to load.');
        }
        var hands = new Hands({
            locateFile: function (file) {
                return 'https://cdn.jsdelivr.net/npm/@mediapipe/hands@0.4.1675469240/' + file;
            }
        });
        hands.setOptions({
            maxNumHands: 2,
            modelComplexity: 1,
            minDetectionConfidence: 0.65,
            minTrackingConfidence: 0.55
        });
        if (typeof hands.initialize === 'function') {
            await hands.initialize();
        }
        state.hands = hands;
        return hands;
    }

    async function startCamera(videoEl, overlayEl, idleEl, liveEl, onLandmarks) {
        stopCamera();
        var hands = await createHands();
        var stream = await navigator.mediaDevices.getUserMedia({
            video: { facingMode: 'user', width: { ideal: 640 }, height: { ideal: 480 } },
            audio: false
        });
        state.stream = stream;
        videoEl.srcObject = stream;
        await videoEl.play();
        if (idleEl) idleEl.classList.add('hidden');
        if (liveEl) liveEl.classList.add('on');

        hands.onResults(function (results) {
            onLandmarks(results.multiHandLandmarks || []);
        });

        state.running = true;
        var loop = async function () {
            if (!state.running) return;
            if (videoEl.readyState >= 2) {
                try { await hands.send({ image: videoEl }); } catch (e) { /* ignore frame errors */ }
            }
            state.raf = requestAnimationFrame(loop);
        };
        loop();
    }

    function stopCamera() {
        state.running = false;
        cancelAnimationFrame(state.raf);
        if (state.stream) {
            state.stream.getTracks().forEach(function (t) { t.stop(); });
            state.stream = null;
        }
        ['sbVideo', 'sbCalVideo'].forEach(function (id) {
            var v = $(id);
            if (v) v.srcObject = null;
        });
        var live = $('liveChip');
        if (live) live.classList.remove('on');
        var idle = $('cameraIdle');
        if (idle) idle.classList.remove('hidden');
        var calIdle = $('calIdle');
        if (calIdle) calIdle.classList.remove('hidden');
    }

    /* ── Avatar ── */

    function handShapeFingers(shape) {
        var map = {
            open: [1, 1, 1, 1, 1],
            fist: [0, 0, 0, 0, 0],
            point: [0, 1, 0, 0, 0],
            thumb_up: [1, 0, 0, 0, 0],
            thumb_down: [1, 0, 0, 0, 0],
            v: [0, 1, 1, 0, 0],
            w: [0, 1, 1, 1, 0],
            l: [1, 1, 0, 0, 0],
            c: [1, 1, 0, 0, 0],
            ily: [1, 1, 0, 0, 1],
            y: [1, 0, 0, 0, 1],
            pinch: [1, 1, 0, 0, 0],
            pinky: [0, 0, 0, 0, 1]
        };
        return map[shape] || map.open;
    }

    var SIGN_ANIM = {
        HELLO: { ms: 1400, frames: [
            { t: 0, rh: { x: 0.70, y: 0.30, shape: 'open' } },
            { t: 0.35, rh: { x: 0.80, y: 0.26, shape: 'open' } },
            { t: 0.7, rh: { x: 0.68, y: 0.30, shape: 'open' } },
            { t: 1, rh: { x: 0.76, y: 0.28, shape: 'open' } }
        ]},
        GOODBYE: { ms: 1500, frames: [
            { t: 0, rh: { x: 0.66, y: 0.32, shape: 'open' } },
            { t: 0.5, rh: { x: 0.84, y: 0.24, shape: 'open' } },
            { t: 1, rh: { x: 0.64, y: 0.34, shape: 'open' } }
        ]},
        YES: { ms: 1100, frames: [
            { t: 0, rh: { x: 0.72, y: 0.36, shape: 'fist' } },
            { t: 0.45, rh: { x: 0.72, y: 0.46, shape: 'fist' } },
            { t: 1, rh: { x: 0.72, y: 0.34, shape: 'fist' } }
        ]},
        NO: { ms: 1100, frames: [
            { t: 0, rh: { x: 0.64, y: 0.34, shape: 'point' } },
            { t: 0.5, rh: { x: 0.80, y: 0.34, shape: 'point' } },
            { t: 1, rh: { x: 0.66, y: 0.34, shape: 'point' } }
        ]},
        THANK_YOU: { ms: 1300, frames: [
            { t: 0, rh: { x: 0.56, y: 0.28, shape: 'open' } },
            { t: 1, rh: { x: 0.78, y: 0.36, shape: 'open' } }
        ]},
        PLEASE: { ms: 1400, frames: [
            { t: 0, rh: { x: 0.58, y: 0.42, shape: 'open' } },
            { t: 0.33, rh: { x: 0.66, y: 0.36, shape: 'open' } },
            { t: 0.66, rh: { x: 0.58, y: 0.48, shape: 'open' } },
            { t: 1, rh: { x: 0.58, y: 0.42, shape: 'open' } }
        ]},
        GOOD: { ms: 900, frames: [{ t: 0, rh: { x: 0.74, y: 0.32, shape: 'thumb_up' } }, { t: 1, rh: { x: 0.74, y: 0.30, shape: 'thumb_up' } }] },
        BAD: { ms: 900, frames: [{ t: 0, rh: { x: 0.74, y: 0.46, shape: 'thumb_down' } }, { t: 1, rh: { x: 0.74, y: 0.50, shape: 'thumb_down' } }] },
        YOU: { ms: 900, frames: [{ t: 0, rh: { x: 0.78, y: 0.38, shape: 'point' } }, { t: 1, rh: { x: 0.82, y: 0.38, shape: 'point' } }] },
        I: { ms: 900, frames: [{ t: 0, rh: { x: 0.54, y: 0.40, shape: 'pinky' } }, { t: 1, rh: { x: 0.52, y: 0.42, shape: 'pinky' } }] },
        WANT: { ms: 1100, frames: [
            { t: 0, rh: { x: 0.76, y: 0.42, shape: 'pinch' } },
            { t: 1, rh: { x: 0.58, y: 0.44, shape: 'pinch' } }
        ]},
        WHERE: { ms: 1100, frames: [
            { t: 0, rh: { x: 0.66, y: 0.30, shape: 'point' } },
            { t: 0.5, rh: { x: 0.78, y: 0.30, shape: 'point' } },
            { t: 1, rh: { x: 0.66, y: 0.30, shape: 'point' } }
        ]},
        WHAT: { ms: 1000, frames: [
            { t: 0, rh: { x: 0.70, y: 0.40, shape: 'open' } },
            { t: 0.5, rh: { x: 0.78, y: 0.42, shape: 'open' } },
            { t: 1, rh: { x: 0.70, y: 0.40, shape: 'open' } }
        ]},
        HELP: { ms: 1200, frames: [
            { t: 0, lh: { x: 0.38, y: 0.50, shape: 'open' }, rh: { x: 0.42, y: 0.40, shape: 'fist' } },
            { t: 1, lh: { x: 0.38, y: 0.50, shape: 'open' }, rh: { x: 0.42, y: 0.34, shape: 'fist' } }
        ]},
        WATER: { ms: 1000, frames: [{ t: 0, rh: { x: 0.58, y: 0.26, shape: 'w' } }, { t: 1, rh: { x: 0.58, y: 0.24, shape: 'w' } }] },
        FOOD: { ms: 1000, frames: [
            { t: 0, rh: { x: 0.56, y: 0.30, shape: 'pinch' } },
            { t: 1, rh: { x: 0.54, y: 0.26, shape: 'pinch' } }
        ]},
        LIBRARY: { ms: 1000, frames: [{ t: 0, rh: { x: 0.72, y: 0.32, shape: 'l' } }, { t: 1, rh: { x: 0.74, y: 0.30, shape: 'l' } }] },
        BATHROOM: { ms: 1100, frames: [
            { t: 0, rh: { x: 0.66, y: 0.38, shape: 'fist' } },
            { t: 0.5, rh: { x: 0.78, y: 0.38, shape: 'fist' } },
            { t: 1, rh: { x: 0.66, y: 0.38, shape: 'fist' } }
        ]},
        STOP: { ms: 900, frames: [{ t: 0, rh: { x: 0.74, y: 0.36, shape: 'open' } }, { t: 1, rh: { x: 0.74, y: 0.36, shape: 'open' } }] },
        OK: { ms: 900, frames: [{ t: 0, rh: { x: 0.74, y: 0.34, shape: 'pinch' } }, { t: 1, rh: { x: 0.74, y: 0.32, shape: 'pinch' } }] },
        LOVE: { ms: 1100, frames: [{ t: 0, rh: { x: 0.72, y: 0.32, shape: 'ily' } }, { t: 1, rh: { x: 0.72, y: 0.28, shape: 'ily' } }] },
        PHONE: { ms: 1100, frames: [{ t: 0, rh: { x: 0.62, y: 0.24, shape: 'y' } }, { t: 1, rh: { x: 0.60, y: 0.22, shape: 'y' } }] },
        SORRY: { ms: 1300, frames: [
            { t: 0, rh: { x: 0.54, y: 0.42, shape: 'fist' } },
            { t: 0.5, rh: { x: 0.62, y: 0.38, shape: 'fist' } },
            { t: 1, rh: { x: 0.54, y: 0.46, shape: 'fist' } }
        ]},
        REPEAT: { ms: 1200, frames: [
            { t: 0, rh: { x: 0.70, y: 0.32, shape: 'point' } },
            { t: 0.5, rh: { x: 0.78, y: 0.38, shape: 'point' } },
            { t: 1, rh: { x: 0.70, y: 0.32, shape: 'point' } }
        ]},
        UNDERSTAND: { ms: 1000, frames: [
            { t: 0, rh: { x: 0.60, y: 0.22, shape: 'point' } },
            { t: 1, rh: { x: 0.62, y: 0.16, shape: 'point' } }
        ]},
        NAME: { ms: 1000, frames: [{ t: 0, rh: { x: 0.70, y: 0.36, shape: 'v' } }, { t: 1, rh: { x: 0.74, y: 0.36, shape: 'v' } }] },
        COMMUNITY: { ms: 1000, frames: [{ t: 0, rh: { x: 0.72, y: 0.34, shape: 'c' } }, { t: 1, rh: { x: 0.72, y: 0.32, shape: 'c' } }] },
        EMERGENCY: { ms: 1300, frames: [
            { t: 0, lh: { x: 0.28, y: 0.30, shape: 'open' }, rh: { x: 0.72, y: 0.30, shape: 'open' } },
            { t: 0.5, lh: { x: 0.22, y: 0.24, shape: 'open' }, rh: { x: 0.78, y: 0.24, shape: 'open' } },
            { t: 1, lh: { x: 0.28, y: 0.32, shape: 'open' }, rh: { x: 0.72, y: 0.32, shape: 'open' } }
        ]},
        TIME: { ms: 1100, frames: [
            { t: 0, lh: { x: 0.40, y: 0.46, shape: 'fist' }, rh: { x: 0.48, y: 0.40, shape: 'point' } },
            { t: 1, lh: { x: 0.40, y: 0.46, shape: 'fist' }, rh: { x: 0.42, y: 0.44, shape: 'point' } }
        ]}
    };

    var LETTER_SHAPE = {
        A: 'fist', B: 'open', C: 'c', D: 'point', E: 'fist', F: 'pinch', G: 'l', H: 'v',
        I: 'pinky', K: 'v', L: 'l', M: 'fist', N: 'fist', O: 'pinch', P: 'v', Q: 'l',
        R: 'v', S: 'fist', T: 'fist', U: 'v', V: 'v', W: 'w', X: 'point', Y: 'y', Z: 'point'
    };

    function restPose() {
        return {
            lh: { x: 0.32, y: 0.62, shape: 'open' },
            rh: { x: 0.68, y: 0.62, shape: 'open' }
        };
    }

    function lerp(a, b, t) { return a + (b - a) * t; }

    function interpHand(a, b, t) {
        a = a || restPose().rh;
        b = b || a;
        return {
            x: lerp(a.x, b.x, t),
            y: lerp(a.y, b.y, t),
            shape: t < 0.5 ? a.shape : b.shape
        };
    }

    function poseAt(anim, t) {
        var frames = anim.frames;
        if (t <= 0) return { lh: frames[0].lh || restPose().lh, rh: frames[0].rh || restPose().rh };
        if (t >= 1) {
            var last = frames[frames.length - 1];
            return { lh: last.lh || restPose().lh, rh: last.rh || restPose().rh };
        }
        for (var i = 0; i < frames.length - 1; i++) {
            if (t >= frames[i].t && t <= frames[i + 1].t) {
                var u = (t - frames[i].t) / (frames[i + 1].t - frames[i].t || 1);
                return {
                    lh: interpHand(frames[i].lh || restPose().lh, frames[i + 1].lh || restPose().lh, u),
                    rh: interpHand(frames[i].rh, frames[i + 1].rh, u)
                };
            }
        }
        var f = frames[frames.length - 1];
        return { lh: f.lh || restPose().lh, rh: f.rh || restPose().rh };
    }

    function drawSigner(ctx, w, h, pose) {
        ctx.clearRect(0, 0, w, h);
        var g = ctx.createLinearGradient(0, 0, 0, h);
        g.addColorStop(0, '#143047');
        g.addColorStop(1, '#0b1220');
        ctx.fillStyle = g;
        ctx.fillRect(0, 0, w, h);

        ctx.fillStyle = 'rgba(34,197,94,0.12)';
        ctx.beginPath();
        ctx.ellipse(w * 0.5, h * 0.88, w * 0.28, h * 0.05, 0, 0, Math.PI * 2);
        ctx.fill();

        var cx = w * 0.5;
        var headY = h * 0.20;
        var headR = Math.min(w, h) * 0.09;

        ctx.fillStyle = '#0f172a';
        ctx.beginPath();
        ctx.ellipse(cx, headY - 6, headR + 10, headR + 16, 0, Math.PI, 0);
        ctx.fill();

        ctx.fillStyle = '#f2c7a4';
        ctx.beginPath();
        ctx.arc(cx, headY, headR, 0, Math.PI * 2);
        ctx.fill();

        ctx.fillStyle = '#1e293b';
        ctx.beginPath();
        ctx.arc(cx - 10, headY - 2, 3.2, 0, Math.PI * 2);
        ctx.arc(cx + 10, headY - 2, 3.2, 0, Math.PI * 2);
        ctx.fill();
        ctx.strokeStyle = '#b45309';
        ctx.lineWidth = 2;
        ctx.beginPath();
        ctx.arc(cx, headY + 8, 8, 0.15 * Math.PI, 0.85 * Math.PI);
        ctx.stroke();

        ctx.fillStyle = '#14b8a6';
        roundRect(ctx, cx - w * 0.12, h * 0.30, w * 0.24, h * 0.34, 28);
        ctx.fill();

        var ls = { x: cx - w * 0.12, y: h * 0.34 };
        var rs = { x: cx + w * 0.12, y: h * 0.34 };
        var lh = { x: pose.lh.x * w, y: pose.lh.y * h };
        var rh = { x: pose.rh.x * w, y: pose.rh.y * h };

        drawArm(ctx, ls, lh);
        drawArm(ctx, rs, rh);
        drawCartoonHand(ctx, lh.x, lh.y, pose.lh.shape, -1);
        drawCartoonHand(ctx, rh.x, rh.y, pose.rh.shape, 1);
    }

    function roundRect(ctx, x, y, w, h, r) {
        ctx.beginPath();
        ctx.moveTo(x + r, y);
        ctx.arcTo(x + w, y, x + w, y + h, r);
        ctx.arcTo(x + w, y + h, x, y + h, r);
        ctx.arcTo(x, y + h, x, y, r);
        ctx.arcTo(x, y, x + w, y, r);
        ctx.closePath();
    }

    function drawArm(ctx, shoulder, hand) {
        var mx = (shoulder.x + hand.x) / 2 + (shoulder.x < hand.x ? -18 : 18);
        var my = (shoulder.y + hand.y) / 2 + 16;
        ctx.strokeStyle = '#f2c7a4';
        ctx.lineCap = 'round';
        ctx.lineWidth = 16;
        ctx.beginPath();
        ctx.moveTo(shoulder.x, shoulder.y);
        ctx.quadraticCurveTo(mx, my, hand.x, hand.y);
        ctx.stroke();
    }

    function drawCartoonHand(ctx, x, y, shape, dir) {
        var fingers = handShapeFingers(shape);
        ctx.fillStyle = '#f2c7a4';
        ctx.beginPath();
        ctx.ellipse(x, y, 16, 14, 0, 0, Math.PI * 2);
        ctx.fill();
        var bases = [-18, -8, 0, 8, 16];
        for (var i = 0; i < 5; i++) {
            var len = fingers[i] ? 22 : 9;
            if (shape === 'thumb_down' && i === 0) {
                ctx.strokeStyle = '#f2c7a4';
                ctx.lineWidth = 6;
                ctx.beginPath();
                ctx.moveTo(x + dir * 10, y);
                ctx.lineTo(x + dir * 10, y + 20);
                ctx.stroke();
                continue;
            }
            ctx.strokeStyle = '#f2c7a4';
            ctx.lineWidth = 6;
            ctx.lineCap = 'round';
            ctx.beginPath();
            ctx.moveTo(x + dir * (i === 0 ? -12 : 4), y - 4);
            ctx.lineTo(x + dir * (i === 0 ? -18 : 4) + bases[i] * 0.15, y - 4 - len);
            ctx.stroke();
        }
    }

    function startAvatarLoop() {
        var canvas = $('sbAvatar');
        if (!canvas || startAvatarLoop.started) return;
        startAvatarLoop.started = true;
        var idle = restPose();
        var tick = function (ts) {
            var ctx = canvas.getContext('2d');
            var w = canvas.width = canvas.clientWidth || 400;
            var h = canvas.height = canvas.clientHeight || 500;
            var pose = idle;
            if (state.avatarAnim) {
                var a = state.avatarAnim;
                var t = (ts - a.start) / a.ms;
                if (t >= 1) {
                    if (a.queue && a.queue.length) {
                        playNextInQueue(a.queue, ts);
                        a = state.avatarAnim;
                        t = 0;
                    } else {
                        state.avatarAnim = null;
                        $('nowSigning').textContent = 'Ready to sign a reply.';
                    }
                }
                if (state.avatarAnim) {
                    pose = poseAt(state.avatarAnim.def, clamp(t, 0, 1));
                }
            }
            drawSigner(ctx, w, h, pose);
            requestAnimationFrame(tick);
        };
        requestAnimationFrame(tick);
    }

    function playNextInQueue(queue, ts) {
        var next = queue.shift();
        state.avatarAnim = {
            def: next.def,
            ms: next.ms,
            start: ts || performance.now(),
            queue: queue,
            label: next.label
        };
        $('nowSigning').textContent = 'Signing: ' + next.label;
    }

    function tokeniseToSigns(text) {
        var cleaned = text.toLowerCase().replace(/[^a-z0-9\s']/g, ' ');
        cleaned = cleaned.replace(/thank you/g, 'thank').replace(/i love you/g, 'love');
        var words = cleaned.split(/\s+/).filter(Boolean);
        var tokens = [];
        words.forEach(function (w) {
            if (STOPWORDS[w]) return;
            if (Object.prototype.hasOwnProperty.call(WORD_MAP, w)) {
                if (WORD_MAP[w]) {
                    var mapped = vocabById(WORD_MAP[w]);
                    tokens.push({ type: 'sign', id: WORD_MAP[w], label: mapped ? mapped.label : WORD_MAP[w] });
                }
                return;
            }
            w.replace(/[^a-z]/g, '').split('').forEach(function (ch) {
                tokens.push({ type: 'letter', id: ch.toUpperCase(), label: ch.toUpperCase() });
            });
        });
        return tokens;
    }

    function animationForToken(token) {
        if (token.type === 'sign' && SIGN_ANIM[token.id]) {
            return { def: SIGN_ANIM[token.id], ms: SIGN_ANIM[token.id].ms, label: token.label };
        }
        var shape = LETTER_SHAPE[token.id] || 'open';
        return {
            def: { ms: 420, frames: [
                { t: 0, rh: { x: 0.72, y: 0.34, shape: shape } },
                { t: 1, rh: { x: 0.74, y: 0.32, shape: shape } }
            ]},
            ms: 420,
            label: token.label
        };
    }

    function playText(text) {
        var tokens = tokeniseToSigns(text);
        if (!tokens.length) {
            toast('Nothing to sign — try a community phrase.');
            return;
        }
        var queue = tokens.map(animationForToken);
        playNextInQueue(queue, performance.now());
        pushLog('speechLog', 'To sign', text);
        switchTab('speech');
        startAvatarLoop();
    }

    function switchTab(name) {
        document.querySelectorAll('.sb-tab').forEach(function (btn) {
            var on = btn.getAttribute('data-tab') === name;
            btn.classList.toggle('active', on);
            btn.setAttribute('aria-selected', on ? 'true' : 'false');
        });
        document.querySelectorAll('.sb-panel').forEach(function (panel) {
            panel.classList.toggle('active', panel.getAttribute('data-panel') === name);
        });
        if (name === 'speech') startAvatarLoop();
    }

    function updateCalSummary() {
        var n = Object.keys(state.profile.templates).length;
        var el = $('calSummary');
        if (el) el.textContent = n ? n + ' personalised sign' + (n === 1 ? '' : 's') + ' saved on this device.' : 'No personalised signs saved yet.';
        var bar = $('calBar');
        if (bar) bar.style.width = Math.round((state.calIndex / CAL_SIGNS.length) * 100) + '%';
        var item = vocabById(CAL_SIGNS[state.calIndex]);
        if ($('calSignName')) $('calSignName').textContent = item ? item.label : '';
        if ($('calHint')) $('calHint').textContent = item ? item.how + ' Then press Capture.' : '';
    }

    function renderGuide() {
        var grid = $('guideGrid');
        if (!grid) return;
        grid.innerHTML = '';
        VOCAB.forEach(function (item) {
            var btn = document.createElement('button');
            btn.type = 'button';
            btn.className = 'sb-guide-card';
            btn.innerHTML = '<h3>' + escapeHtml(item.label) + '</h3><p>' + escapeHtml(item.how) + '</p>';
            btn.addEventListener('click', function () {
                playText(item.speak);
            });
            grid.appendChild(btn);
        });
    }

    function renderQuickPhrases() {
        var box = $('quickPhrases');
        if (!box) return;
        QUICK_PHRASES.forEach(function (p) {
            var btn = document.createElement('button');
            btn.type = 'button';
            btn.className = 'sb-chip';
            btn.textContent = p;
            btn.addEventListener('click', function () {
                $('speechText').value = p;
                playText(p);
            });
            box.appendChild(btn);
        });
    }

    function startListen() {
        var SR = window.SpeechRecognition || window.webkitSpeechRecognition;
        if (!SR) {
            toast('Speech recognition is not available in this browser. Type instead.');
            return;
        }
        if (state.listening) {
            if (state.listenRec) state.listenRec.stop();
            state.listening = false;
            $('btnListen').innerHTML = '<i class="bi bi-mic"></i> Listen';
            return;
        }
        var rec = new SR();
        rec.lang = 'en-US';
        rec.interimResults = true;
        rec.continuous = false;
        rec.onresult = function (ev) {
            var text = '';
            for (var i = 0; i < ev.results.length; i++) text += ev.results[i][0].transcript;
            $('speechText').value = text;
            if (ev.results[ev.results.length - 1].isFinal) playText(text);
        };
        rec.onend = function () {
            state.listening = false;
            $('btnListen').innerHTML = '<i class="bi bi-mic"></i> Listen';
        };
        rec.onerror = function () {
            toast('Microphone not available. You can still type a message.');
        };
        state.listenRec = rec;
        state.listening = true;
        $('btnListen').innerHTML = '<i class="bi bi-mic-mute"></i> Listening…';
        rec.start();
    }

    function wireUi() {
        document.querySelectorAll('.sb-tab').forEach(function (btn) {
            btn.addEventListener('click', function () {
                switchTab(btn.getAttribute('data-tab'));
            });
        });

        $('btnStartCam').addEventListener('click', async function () {
            try {
                await startCamera($('sbVideo'), $('sbOverlay'), $('cameraIdle'), $('liveChip'), onHands);
                $('btnStartCam').disabled = true;
                $('btnStopCam').disabled = false;
            } catch (err) {
                toast(err.message || 'Could not start the camera.');
            }
        });
        $('btnStopCam').addEventListener('click', function () {
            stopCamera();
            $('btnStartCam').disabled = false;
            $('btnStopCam').disabled = true;
        });
        $('btnMuteTts').addEventListener('click', function () {
            state.ttsOn = !state.ttsOn;
            $('btnMuteTts').innerHTML = state.ttsOn
                ? '<i class="bi bi-volume-up"></i> Voice on'
                : '<i class="bi bi-volume-mute"></i> Voice off';
        });
        $('btnSpeak').addEventListener('click', function () {
            speak(expandSentence(state.committed));
        });
        $('btnClearSign').addEventListener('click', function () {
            state.committed = [];
            state.spokenFor = '';
            hideClarify();
            renderSentence();
            setGuess('—', 'Cleared', 0);
        });

        $('btnSignText').addEventListener('click', function () {
            playText($('speechText').value.trim());
        });
        $('speechText').addEventListener('keydown', function (e) {
            if (e.key === 'Enter') {
                e.preventDefault();
                playText($('speechText').value.trim());
            }
        });
        $('btnListen').addEventListener('click', startListen);
        $('btnStopSign').addEventListener('click', function () {
            state.avatarAnim = null;
            $('nowSigning').textContent = 'Stopped.';
        });

        $('btnCalStart').addEventListener('click', async function () {
            try {
                await startCamera($('sbCalVideo'), $('sbCalOverlay'), $('calIdle'), null, function (lms) {
                    var overlay = $('sbCalOverlay');
                    var ctx = overlay.getContext('2d');
                    overlay.width = overlay.clientWidth;
                    overlay.height = overlay.clientHeight;
                    ctx.clearRect(0, 0, overlay.width, overlay.height);
                    if (!lms.length) return;
                    lms.forEach(function (lm) { drawHand(ctx, overlay, lm); });
                    state.calLast = extractFeatures(lms[0]);
                });
                $('btnCalCapture').disabled = false;
            } catch (err) {
                toast(err.message || 'Could not start the camera.');
            }
        });
        $('btnCalCapture').addEventListener('click', function () {
            if (!state.calLast) {
                toast('Show the sign in the camera first.');
                return;
            }
            var id = CAL_SIGNS[state.calIndex];
            state.profile.templates[id] = { vector: state.calLast.vector.slice(), savedAt: Date.now() };
            saveProfile();
            toast('Saved ' + (vocabById(id) || {}).label);
            if (state.calIndex < CAL_SIGNS.length - 1) {
                state.calIndex++;
                updateCalSummary();
            }
        });
        $('btnCalPrev').addEventListener('click', function () {
            state.calIndex = Math.max(0, state.calIndex - 1);
            updateCalSummary();
        });
        $('btnCalNext').addEventListener('click', function () {
            state.calIndex = Math.min(CAL_SIGNS.length - 1, state.calIndex + 1);
            updateCalSummary();
        });
        $('btnCalReset').addEventListener('click', function () {
            state.profile = { templates: {} };
            saveProfile();
            toast('Calibration profile cleared.');
        });

        renderGuide();
        renderQuickPhrases();
        updateCalSummary();
        startAvatarLoop();
        window.addEventListener('beforeunload', stopCamera);
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', wireUi);
    } else {
        wireUi();
    }
})();
