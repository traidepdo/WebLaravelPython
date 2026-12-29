(() => {
    const root = document.getElementById('luxu-root');
    if (!root) return;

    const fab = document.getElementById('luxu-fab');
    const panel = document.getElementById('luxu-panel');
    const closeBtn = document.getElementById('luxu-close');
    const clearBtn = document.getElementById('luxu-clear');
    const messagesEl = document.getElementById('luxu-messages');
    const statusEl = document.getElementById('luxu-status');
    const form = document.getElementById('luxu-form');
    const input = document.getElementById('luxu-input');
    const micBtn = document.getElementById('luxu-btn');
    const greetingBubble = document.getElementById('luxu-greeting');
    const greetingCloseBtn = document.getElementById('luxu-greeting-close');

    const commandUrl = root.dataset.commandUrl;
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content || '';

    const STORAGE_HISTORY = 'luxu_chat_history_v1';
    const STORAGE_MIC = 'luxu_mic_enabled_v1';
    const STORAGE_OPEN = 'luxu_panel_open_v1';
    const GREETING_TEXT = 'Xin chào! Mình là Luxu — trợ lý mua sắm của bạn. Bạn muốn tìm sản phẩm gì hôm nay?';

    let history = [];
    let micEnabled = false;
    let isRecognizing = false;
    let isSpeaking = false;
    let isProcessing = false;
    let isAwake = false;
    let hasGreeted = false;
    let greetingDismissed = false;
    let commandBuffer = '';
    let silenceTimer = null;
    let recognition = null;
    const SILENCE_DELAY_MS = 2200;
    const NO_SPEECH_TIMEOUT_MS = 5000;

    const siriLabelEl = root.querySelector('.luxu-siri-label');

    function setState(state, text) {
        root.classList.remove('is-listening', 'is-processing', 'is-speaking');
        if (state) {
            root.classList.add(state);
        }
        if (statusEl && text !== undefined) {
            statusEl.textContent = text;
        }
        if (siriLabelEl && text !== undefined) {
            siriLabelEl.textContent = text;
        }
    }

    function syncGreetingBubble() {
        if (!greetingBubble) return;
        const isOpen = panel.classList.contains('is-open');
        greetingBubble.classList.toggle('is-hidden', isOpen || greetingDismissed);
    }

    function saveHistory() {
        try {
            localStorage.setItem(STORAGE_HISTORY, JSON.stringify(history.slice(-40)));
        } catch (e) {}
    }

    function loadHistory() {
        try {
            const raw = localStorage.getItem(STORAGE_HISTORY);
            history = raw ? JSON.parse(raw) : [];
            if (!Array.isArray(history)) history = [];
        } catch (e) {
            history = [];
        }
    }

    function scrollBottom() {
        if (messagesEl) {
            messagesEl.scrollTop = messagesEl.scrollHeight;
        }
    }

    function getPageContext() {
        const params = new URLSearchParams(window.location.search);
        const productEl = document.querySelector('[data-product-id]');

        return {
            path: window.location.pathname,
            query: window.location.search,
            title: document.title,
            search_keyword: params.get('name') || params.get('q') || null,
            product_id: root.dataset.productId || productEl?.dataset.productId || null,
            product_name:
                root.dataset.productName ||
                productEl?.dataset.productName ||
                document.querySelector('h1')?.textContent?.trim() ||
                null,
        };
    }

    function appendMessageNode(role, text, products = [], actions = [], pendingOrder = null) {
        const bubble = document.createElement('div');
        bubble.className = role === 'user' ? 'luxu-msg luxu-msg-user' : 'luxu-msg luxu-msg-ai';
        bubble.textContent = String(text ?? '');
        messagesEl.appendChild(bubble);

        if (Array.isArray(products) && products.length > 0) {
            const wrap = document.createElement('div');
            wrap.className = 'luxu-products';

            products.forEach((p, idx) => {
                const link = document.createElement('a');
                link.className = 'luxu-product-card';
                link.href = p.url || '#';

                if (p.image) {
                    const img = document.createElement('img');
                    img.src = p.image;
                    img.alt = String(p.name ?? '');
                    link.appendChild(img);
                }

                const info = document.createElement('div');
                const title = document.createElement('div');
                title.style.fontWeight = '600';
                title.textContent = `${idx + 1}. ${p.name ?? ''}`;

                const price = document.createElement('div');
                price.style.color = '#71717a';
                price.style.marginTop = '2px';
                price.textContent = `${Number(p.price || 0).toLocaleString('vi-VN')} VND`;

                info.appendChild(title);
                info.appendChild(price);
                link.appendChild(info);
                wrap.appendChild(link);
            });

            messagesEl.appendChild(wrap);
        }

        if (pendingOrder) {
            const box = document.createElement('div');
            box.className = 'luxu-products';
            const btnRow = document.createElement('div');
            btnRow.style.display = 'flex';
            btnRow.style.gap = '8px';

            const confirmBtn = document.createElement('button');
            confirmBtn.type = 'button';
            confirmBtn.textContent = 'Xác nhận đặt hàng (COD)';
            confirmBtn.style.cssText = 'padding:7px 12px;border-radius:9999px;border:none;background:#18181b;color:#fff;font-size:12px;cursor:pointer;';
            confirmBtn.addEventListener('click', () => sendCommand('xác nhận đặt hàng'));

            const cancelBtn = document.createElement('button');
            cancelBtn.type = 'button';
            cancelBtn.textContent = 'Huỷ';
            cancelBtn.style.cssText = 'padding:7px 12px;border-radius:9999px;border:1px solid #d4d4d8;background:#fff;color:#18181b;font-size:12px;cursor:pointer;';
            cancelBtn.addEventListener('click', () => sendCommand('huỷ đặt hàng'));

            btnRow.appendChild(confirmBtn);
            btnRow.appendChild(cancelBtn);
            box.appendChild(btnRow);
            messagesEl.appendChild(box);
        }

        if (Array.isArray(actions) && actions.length > 0) {
            const row = document.createElement('div');
            row.style.cssText = 'display:flex;flex-wrap:wrap;gap:6px;align-self:flex-start;';
            actions.forEach((act) => {
                if (act.type === 'link' && act.url) {
                    const a = document.createElement('a');
                    a.href = act.url;
                    a.textContent = String(act.label ?? 'Xem');
                    a.style.cssText = 'padding:5px 11px;border-radius:9999px;border:1px solid #18181b;background:#fff;color:#18181b;font-size:11px;text-decoration:none;font-weight:500;';
                    row.appendChild(a);
                }
            });
            messagesEl.appendChild(row);
        }

        scrollBottom();
    }

    function addMessage(role, text, products = [], actions = [], pendingOrder = null) {
        appendMessageNode(role, text, products, actions, pendingOrder);
        history.push({
            role,
            text,
            products: Array.isArray(products) ? products : [],
            actions: Array.isArray(actions) ? actions : [],
        });
        saveHistory();
    }

    function renderInitialHistory() {
        messagesEl.innerHTML = '';
        if (history.length === 0) {
            appendMessageNode('ai', GREETING_TEXT);
        } else {
            history.forEach((item) => {
                appendMessageNode(item.role, item.text, item.products || [], item.actions || []);
            });
        }
    }

    function openPanel() {
        panel.classList.add('is-open');
        panel.setAttribute('aria-hidden', 'false');
        localStorage.setItem(STORAGE_OPEN, '1');
        syncGreetingBubble();
        scrollBottom();
    }

    function closePanel() {
        panel.classList.remove('is-open');
        panel.setAttribute('aria-hidden', 'true');
        localStorage.setItem(STORAGE_OPEN, '0');
        syncGreetingBubble();
    }

    function speakText(text) {
        if (!('speechSynthesis' in window) || !text) return;

        window.speechSynthesis.cancel();
        isSpeaking = true;
        if (recognition && micEnabled) {
            try { recognition.stop(); } catch (e) {}
        }
        setState('is-speaking', 'Luxu đang trả lời...');

        const utter = new SpeechSynthesisUtterance(String(text));
        utter.lang = 'vi-VN';
        utter.rate = 1.05;

        const finish = () => {
            isSpeaking = false;
            if (micEnabled) {
                setState('', 'Đang chờ "Xin chào bot"...');
                startRecognition();
            } else {
                setState('', 'Sẵn sàng hỗ trợ bạn.');
            }
        };

        utter.onend = finish;
        utter.onerror = finish;
        window.speechSynthesis.speak(utter);
    }

    async function sendCommand(rawText) {
        const text = String(rawText ?? '').trim();
        if (!text || isProcessing) return;

        openPanel();
        addMessage('user', text);
        input.value = '';

        isProcessing = true;
        setState('is-processing', 'Luxu đang xử lý...');

        try {
            const response = await fetch(commandUrl, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                },
                body: JSON.stringify({
                    message: text,
                    context: getPageContext(),
                }),
            });

            const data = await response.json();
            const reply = data?.reply || 'Mình chưa thể trả lời lúc này.';

            addMessage('ai', reply, data?.products || [], data?.actions || [], data?.pending_order || null);

            if (typeof data?.cart_count === 'number') {
                const badge = document.getElementById('cart-count');
                if (badge) badge.textContent = data.cart_count;
            }

            isProcessing = false;
            if (data?.redirect_url) {
                localStorage.setItem(STORAGE_OPEN, '0');
                setState('is-speaking', reply);
                setTimeout(() => {
                    window.location.href = data.redirect_url;
                }, 900);
                return;
            }

            if (micEnabled) {
                speakText(reply);
            } else {
                setState('', 'Sẵn sàng hỗ trợ bạn.');
            }
        } catch (err) {
            isProcessing = false;
            addMessage('ai', 'Lỗi kết nối tới server. Bạn thử lại sau nhé.');
            setState('', 'Không thể kết nối.');
        }
    }

    function normalizeWord(str) {
        return String(str || '')
            .toLowerCase()
            .normalize('NFD')
            .replace(/[\u0300-\u036f]/g, '')
            .replace(/đ/g, 'd')
            .replace(/[^a-z0-9]/g, '');
    }

    function extractAfterWakeWord(transcript) {
        const tokens = transcript.trim().split(/\s+/);
        const norm = tokens.map(normalizeWord);

        const firstPart = new Set(['xin', 'sinh', 'tin']);
        const secondPart = new Set(['chao', 'trao']);
        const thirdPart = new Set(['bot', 'post', 'boss', 'box', 'bop']);

        for (let i = 0; i < norm.length; i++) {
            if (
                i + 2 < norm.length &&
                firstPart.has(norm[i]) &&
                secondPart.has(norm[i + 1]) &&
                thirdPart.has(norm[i + 2])
            ) {
                const command = tokens.slice(i + 3).join(' ').replace(/^[,\s.:-]+/, '').trim();
                return { matched: true, command };
            }
            if (i + 1 < norm.length && norm[i] === 'xinchao' && thirdPart.has(norm[i + 1])) {
                const command = tokens.slice(i + 2).join(' ').replace(/^[,\s.:-]+/, '').trim();
                return { matched: true, command };
            }
        }

        return { matched: false, command: '' };
    }

    function turnOffMic(statusText = 'Đã tắt micro.') {
        clearTimeout(silenceTimer);
        micEnabled = false;
        isAwake = false;
        commandBuffer = '';
        localStorage.setItem(STORAGE_MIC, '0');
        stopRecognition();
        if ('speechSynthesis' in window) {
            window.speechSynthesis.cancel();
            isSpeaking = false;
        }
        setState('', statusText);
    }

    function scheduleSendBuffer() {
        clearTimeout(silenceTimer);
        const hasSpeech = commandBuffer.trim().length > 0;
        const delay = hasSpeech ? SILENCE_DELAY_MS : NO_SPEECH_TIMEOUT_MS;

        silenceTimer = setTimeout(() => {
            const cmd = commandBuffer.trim();
            commandBuffer = '';
            isAwake = false;
            if (cmd) {
                sendCommand(cmd);
            } else {
                turnOffMic('Không có giọng nói trong 5 giây, đã tắt micro.');
            }
        }, delay);
    }

    function initRecognition() {
        const SpeechRecognition = window.SpeechRecognition || window.webkitSpeechRecognition;
        if (!SpeechRecognition) {
            if (micBtn) {
                micBtn.title = 'Trình duyệt không hỗ trợ nhận diện giọng nói';
                micBtn.disabled = true;
            }
            return null;
        }

        const rec = new SpeechRecognition();
        rec.lang = 'vi-VN';
        rec.continuous = true;
        rec.interimResults = true;

        rec.onstart = () => {
            isRecognizing = true;
            if (!isAwake && !isSpeaking && !isProcessing) {
                setState('', 'Đang chờ "Xin chào bot"...');
            }
        };

        rec.onresult = (event) => {
            if (isSpeaking || isProcessing) return;

            let fullTranscript = '';
            for (let i = event.resultIndex; i < event.results.length; i++) {
                fullTranscript += ' ' + (event.results[i][0]?.transcript || '');
            }
            fullTranscript = fullTranscript.trim();
            if (!fullTranscript) return;

            if (!isAwake) {
                const { matched, command } = extractAfterWakeWord(fullTranscript);
                if (matched) {
                    isAwake = true;
                    commandBuffer = command;
                    openPanel();
                    setState('is-listening', command ? `Đang nghe: "${command}"` : 'Luxu đang nghe bạn...');
                    scheduleSendBuffer();
                }
            } else {
                const { matched, command } = extractAfterWakeWord(fullTranscript);
                commandBuffer = matched ? command : fullTranscript;
                if (commandBuffer) {
                    setState('is-listening', `Đang nghe: "${commandBuffer}"`);
                }
                scheduleSendBuffer();
            }
        };

        rec.onend = () => {
            isRecognizing = false;
            if (micEnabled && !isSpeaking) {
                setTimeout(() => startRecognition(), 500);
            }
        };

        rec.onerror = (event) => {
            const err = event?.error || 'unknown';

            if (err === 'no-speech' || err === 'aborted') {
                if (err === 'no-speech' && micEnabled && !isSpeaking && !isAwake) {
                    setState('', 'Đang chờ "Xin chào bot"...');
                }
                return;
            }

            if (err === 'not-allowed' || err === 'service-not-allowed') {
                micEnabled = false;
                localStorage.setItem(STORAGE_MIC, '0');
                setState('', 'Trình duyệt chặn micro. Hãy cho phép quyền micro rồi bấm nút mic.');
                return;
            }

            if (err === 'audio-capture') {
                setState('', 'Không tìm thấy micro trên thiết bị.');
                return;
            }

            if (err === 'network') {
                setState('', 'Lỗi mạng khi nhận diện giọng nói.');
                return;
            }

            console.warn('[Luxu] Speech error:', err);
        };

        return rec;
    }

    function startRecognition() {
        if (!recognition || isSpeaking || isRecognizing) return;
        try {
            recognition.start();
        } catch (e) {}
    }

    function stopRecognition() {
        clearTimeout(silenceTimer);
        isAwake = false;
        commandBuffer = '';
        if (!recognition) return;
        isRecognizing = false;
        try {
            recognition.abort();
        } catch (e) {}
    }

    // Event bindings
    fab?.addEventListener('click', () => {
        if (panel.classList.contains('is-open')) {
            closePanel();
        } else {
            openPanel();
            if (!hasGreeted && history.length === 0) {
                hasGreeted = true;
                speakText(GREETING_TEXT);
            }
        }
    });

    greetingBubble?.addEventListener('click', (e) => {
        if (e.target === greetingCloseBtn) return;
        openPanel();
        if (!hasGreeted && history.length === 0) {
            hasGreeted = true;
            speakText(GREETING_TEXT);
        }
    });

    greetingCloseBtn?.addEventListener('click', (e) => {
        e.stopPropagation();
        greetingDismissed = true;
        syncGreetingBubble();
    });

    closeBtn?.addEventListener('click', closePanel);

    clearBtn?.addEventListener('click', () => {
        history = [];
        hasGreeted = false;
        saveHistory();
        renderInitialHistory();
    });

    form?.addEventListener('submit', (e) => {
        e.preventDefault();
        sendCommand(input.value);
    });

    // Bấm nút mic: nói lệnh trực tiếp ngay; bấm lại khi đang nghe -> tắt hẳn micro
    micBtn?.addEventListener('click', async () => {
        if (!recognition) {
            recognition = initRecognition();
            if (!recognition) return;
        }

        if (isAwake) {
            turnOffMic('Đã tắt micro.');
            return;
        }

        if (!micEnabled) {
            if (navigator.mediaDevices?.getUserMedia) {
                try {
                    const stream = await navigator.mediaDevices.getUserMedia({ audio: true });
                    stream.getTracks().forEach((t) => t.stop());
                } catch (err) {
                    micEnabled = false;
                    localStorage.setItem(STORAGE_MIC, '0');
                    setState('', 'Chưa cấp quyền micro. Vui lòng bấm Allow ở thanh địa chỉ trình duyệt.');
                    return;
                }
            }
            micEnabled = true;
            localStorage.setItem(STORAGE_MIC, '1');
        }

        if ('speechSynthesis' in window) {
            window.speechSynthesis.cancel();
            isSpeaking = false;
        }

        openPanel();
        isAwake = true;
        commandBuffer = '';
        setState('is-listening', 'Luxu đang nghe bạn nói...');
        startRecognition();
        scheduleSendBuffer();
    });

    // Init
    loadHistory();
    renderInitialHistory();

    if (localStorage.getItem(STORAGE_OPEN) === '1') {
        openPanel();
    } else {
        syncGreetingBubble();
    }

    recognition = initRecognition();
    const savedMic = localStorage.getItem(STORAGE_MIC);
    if (savedMic !== '0' && recognition) {
        micEnabled = true;
        startRecognition();

        const unlockMic = () => {
            if (micEnabled && !isSpeaking) startRecognition();
            document.removeEventListener('click', unlockMic);
            document.removeEventListener('touchstart', unlockMic);
            document.removeEventListener('keydown', unlockMic);
        };
        document.addEventListener('click', unlockMic, { once: true });
        document.addEventListener('touchstart', unlockMic, { once: true });
        document.addEventListener('keydown', unlockMic, { once: true });
    } else {
        micEnabled = false;
    }
})();
