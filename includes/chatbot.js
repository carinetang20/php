(function () {
    'use strict';

    const MAX_HISTORY = 20;
    const root = document.getElementById('cc-chatbot-root');

    if (!root) {
        return;
    }

    const boot = window.CC_CHAT_BOOT || {};
    const apiUrl = boot.apiUrl || '/phpassignment/user/chat_api.php';
    const userId = String(boot.userId || '0');
    const pageLinks = boot.pageLinks || {};
    const storageKey = 'cc_chatbot_history_' + userId;
    const panel = document.getElementById('cc-chat-panel');
    const launcher = document.getElementById('cc-chat-launcher');
    const messagesEl = document.getElementById('cc-chat-messages');
    const promptsEl = document.getElementById('cc-chat-prompts');
    const form = document.getElementById('cc-chat-form');
    const input = document.getElementById('cc-chat-input');
    const sendBtn = document.getElementById('cc-chat-send');
    const clearBtn = document.getElementById('cc-chat-clear');
    const closeBtn = document.getElementById('cc-chat-close');
    const scrollBtn = document.getElementById('cc-chat-scroll-btn');
    const subtitleEl = document.getElementById('cc-chat-subtitle');

    let isOpen = false;
    let isLoading = false;
    let initialized = false;
    let userHasSentMessage = false;

    function readLocalHistory() {
        try {
            const raw = localStorage.getItem(storageKey);
            const parsed = raw ? JSON.parse(raw) : [];
            return Array.isArray(parsed) ? parsed : [];
        } catch (error) {
            return [];
        }
    }

    function writeLocalHistory(history) {
        if (!Array.isArray(history) || history.length === 0) {
            return;
        }

        try {
            localStorage.setItem(storageKey, JSON.stringify(history.slice(-MAX_HISTORY)));
        } catch (error) {
            // Ignore storage quota errors.
        }
    }

    function clearLocalHistory() {
        try {
            localStorage.removeItem(storageKey);
        } catch (error) {
            // Ignore storage errors.
        }
    }

    function normalizeHistory(history) {
        if (!Array.isArray(history)) {
            return [];
        }

        return history
            .map(function (entry) {
                const role = entry && entry.role === 'user' ? 'user' : 'assistant';
                const content = String((entry && entry.content) || '').trim();
                return content === '' ? null : { role: role, content: content };
            })
            .filter(Boolean);
    }

    function longestHistory() {
        const serverHistory = normalizeHistory(boot.history || []);
        const localHistory = readLocalHistory();
        return localHistory.length > serverHistory.length ? localHistory : serverHistory;
    }

    function appendLocalMessage(role, content) {
        const text = String(content || '').trim();
        if (text === '') {
            return;
        }

        const history = readLocalHistory();
        history.push({ role: role === 'user' ? 'user' : 'assistant', content: text });
        writeLocalHistory(history);
    }

    function escapeHtml(text) {
        return String(text)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;');
    }

    function formatReply(text, links) {
        let html = escapeHtml(text);

        html = html.replace(/^• (.+)$/gm, '<li>$1</li>');
        if (html.indexOf('<li>') !== -1) {
            html = html.replace(/(<li>[\s\S]*?<\/li>)+/g, function (match) {
                return '<ul>' + match + '</ul>';
            });
        }

        html = html.replace(/\n/g, '<br>');

        if (Array.isArray(links)) {
            links.forEach(function (link) {
                if (link.label && link.url) {
                    html += '<br><a class="cc-chat-link" href="' + escapeHtml(link.url) + '">' + escapeHtml(link.label) + '</a>';
                }
            });
        }

        html = html.replace(/→\s*([^<\n]+)/g, function (_match, label) {
            const trimmed = label.trim();
            const url = pageLinks[trimmed];
            if (url) {
                return '<a class="cc-chat-link" href="' + escapeHtml(url) + '">' + escapeHtml(trimmed) + '</a>';
            }
            return '→ ' + escapeHtml(trimmed);
        });

        return html;
    }

    function isNearBottom() {
        const threshold = 48;
        return messagesEl.scrollHeight - messagesEl.scrollTop - messagesEl.clientHeight < threshold;
    }

    function updateScrollButton() {
        if (!scrollBtn) {
            return;
        }
        scrollBtn.classList.toggle('is-visible', !isNearBottom() && messagesEl.scrollHeight > messagesEl.clientHeight);
    }

    function scrollToBottom(force) {
        requestAnimationFrame(function () {
            if (force || isNearBottom()) {
                messagesEl.scrollTop = messagesEl.scrollHeight;
            }
            updateScrollButton();
        });
    }

    function addBubble(content, type, links) {
        const bubble = document.createElement('div');
        bubble.className = 'cc-chat-bubble ' + type;
        bubble.innerHTML = type === 'bot' ? formatReply(content, links) : formatReply(content);
        messagesEl.appendChild(bubble);
        scrollToBottom(type === 'user' || isNearBottom());
        return bubble;
    }

    function showTyping() {
        const bubble = document.createElement('div');
        bubble.className = 'cc-chat-bubble bot typing';
        bubble.id = 'cc-chat-typing';
        bubble.innerHTML = '<span></span><span></span><span></span>';
        messagesEl.appendChild(bubble);
        scrollToBottom(true);
    }

    function hideTyping() {
        const typing = document.getElementById('cc-chat-typing');
        if (typing) {
            typing.remove();
        }
    }

    function setLoading(state) {
        isLoading = state;
        sendBtn.disabled = state;
        input.disabled = state;
    }

    function renderPrompts(prompts) {
        if (userHasSentMessage) {
            promptsEl.style.display = 'none';
            return;
        }

        promptsEl.style.display = 'flex';
        promptsEl.innerHTML = '';
        (prompts || []).forEach(function (prompt) {
            const btn = document.createElement('button');
            btn.type = 'button';
            btn.className = 'cc-chat-prompt-btn';
            btn.textContent = prompt;
            btn.addEventListener('click', function () {
                input.value = prompt;
                form.requestSubmit();
            });
            promptsEl.appendChild(btn);
        });
    }

    async function postChat(params) {
        const body = new URLSearchParams(params);
        const response = await fetch(apiUrl, {
            method: 'POST',
            credentials: 'same-origin',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: body.toString(),
        });
        return response.json();
    }

    function renderHistory(history) {
        const normalized = normalizeHistory(history);
        if (normalized.length === 0) {
            return false;
        }

        messagesEl.innerHTML = '';

        normalized.forEach(function (entry) {
            addBubble(entry.content, entry.role === 'user' ? 'user' : 'bot');
        });

        userHasSentMessage = true;
        writeLocalHistory(normalized);
        return true;
    }

    async function syncHistoryToServer(history) {
        const normalized = normalizeHistory(history);
        if (normalized.length === 0) {
            return normalized;
        }

        try {
            const data = await postChat({
                action: 'sync',
                history: JSON.stringify(normalized),
            });

            if (data.ok && Array.isArray(data.history)) {
                return normalizeHistory(data.history);
            }
        } catch (error) {
            // Keep local history if sync fails.
        }

        return normalized;
    }

    async function initChat() {
        if (initialized) {
            scrollToBottom(true);
            return;
        }

        initialized = true;

        const restored = renderHistory(longestHistory());

        if (!restored) {
            addBubble(boot.greeting || 'Hello! Ask me anything about Community Connect.', 'bot');
            renderPrompts(boot.prompts || []);
        } else {
            renderPrompts([]);
        }

        if (subtitleEl) {
            subtitleEl.textContent = boot.provider
                ? 'Powered by ' + boot.provider
                : 'Community Connect Assistant';
        }

        const localHistory = readLocalHistory();
        const serverHistory = normalizeHistory(boot.history || []);

        if (localHistory.length > serverHistory.length) {
            syncHistoryToServer(localHistory);
        }

        scrollToBottom(true);
    }

    async function sendMessage(message) {
        if (!message.trim() || isLoading) {
            return;
        }

        const trimmed = message.trim();
        userHasSentMessage = true;
        renderPrompts([]);

        addBubble(trimmed, 'user');
        appendLocalMessage('user', trimmed);

        input.value = '';
        input.style.height = 'auto';
        setLoading(true);
        showTyping();

        try {
            const data = await postChat({ message: trimmed });

            hideTyping();

            const reply = data.ok
                ? data.reply
                : (data.reply || 'Something went wrong. Please try again.');

            addBubble(reply, 'bot', data.links || []);
            appendLocalMessage('assistant', reply);
        } catch (error) {
            hideTyping();
            const errorReply = 'Could not reach the assistant. Please check your connection and try again.';
            addBubble(errorReply, 'bot');
            appendLocalMessage('assistant', errorReply);
        } finally {
            setLoading(false);
            input.focus();
            scrollToBottom(true);
        }
    }

    async function clearChat() {
        if (isLoading) {
            return;
        }

        setLoading(true);
        userHasSentMessage = false;
        clearLocalHistory();
        boot.history = [];

        try {
            const data = await postChat({ action: 'clear' });

            messagesEl.innerHTML = '';
            const greeting = data.greeting || data.reply;
            if (data.ok && greeting) {
                addBubble(greeting, 'bot');
                renderPrompts(data.prompts || boot.prompts || []);
            }
        } catch (error) {
            messagesEl.innerHTML = '';
            addBubble('Chat cleared. How can I help you?', 'bot');
        } finally {
            setLoading(false);
            scrollToBottom(true);
        }
    }

    function togglePanel(open) {
        isOpen = typeof open === 'boolean' ? open : !isOpen;
        panel.classList.toggle('is-open', isOpen);
        launcher.classList.toggle('is-open', isOpen);
        launcher.innerHTML = isOpen
            ? '<i class="bi bi-chevron-down"></i>'
            : '<i class="bi bi-chat-dots-fill"></i>';

        if (isOpen) {
            initChat();
            setTimeout(function () {
                input.focus();
                scrollToBottom(true);
            }, 200);
        }
    }

    launcher.addEventListener('click', function () {
        togglePanel();
    });

    closeBtn.addEventListener('click', function () {
        togglePanel(false);
    });

    clearBtn.addEventListener('click', clearChat);

    if (scrollBtn) {
        scrollBtn.addEventListener('click', function () {
            messagesEl.scrollTo({ top: messagesEl.scrollHeight, behavior: 'smooth' });
        });
    }

    messagesEl.addEventListener('scroll', updateScrollButton);

    form.addEventListener('submit', function (event) {
        event.preventDefault();
        sendMessage(input.value);
    });

    input.addEventListener('input', function () {
        input.style.height = 'auto';
        input.style.height = Math.min(input.scrollHeight, 110) + 'px';
    });

    input.addEventListener('keydown', function (event) {
        if (event.key === 'Enter' && !event.shiftKey) {
            event.preventDefault();
            form.requestSubmit();
        }
    });

    window.addEventListener('pageshow', function () {
        if (!initialized) {
            return;
        }

        renderHistory(longestHistory());
        scrollToBottom(true);
    });
})();
