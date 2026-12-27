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

    const commandUrl = root.dataset.commandUrl;
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content || '';

    const STORAGE_HISTORY = 'luxu_chat_history_v1';
    const STORAGE_MIC = 'luxu_mic_enabled_v1';
    const STORAGE_OPEN = 'luxu_panel_open_v1';

    const WAKE_PATTERNS = [
        /\b(?:hello|helo|hê\s*lô|hêlô|alo|a\s*lô|xin\s*chào|chào|ơi|hey|hi)\s*(?:lu\s*[xsuùú]|lúc\s*[xsuùú]|lưu\s*xu|lục\s*xu|lô\s*xu|luxu|luxe|lux)\b/i,
        /\b(?:luxu|luxe|lu\s*xu|lu\s*xù|lu\s*su|lúc\s*xu|lúc\s*xù|lưu\s*xu|lục\s*xu|lô\s*xu|lú\s*xù)\b/i,
    ];

    let history = [];
    let micEnabled = false;
    let isRecognizing = false;
    let isSpeaking = false;
    let isProcessing = false;
    let isAwake = false;
    let commandBuffer = '';
    let silenceTimer = null;
    let recognition = null;
    const SILENCE_DELAY_MS = 2200;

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
        history.push({ role, text });
        saveHistory();
    }

    function renderInitialHistory() {
        messagesEl.innerHTML = '';
        if (history.length === 0) {
            appendMessageNode('ai', 'Xin chào! Mình là Luxu — trợ lý mua sắm của bạn. Bạn muốn tìm sản phẩm gì hôm nay?');
        } else {
            history.forEach((item) => appendMessageNode(item.role, item.text));
        }
    }

    function openPanel() {
        panel.classList.add('is-open');
        panel.setAttribute('aria-hidden', 'false');
        localStorage.setItem(STORAGE_OPEN, '1');
        scrollBottom();
    }

    function closePanel() {
        panel.classList.remove('is-open');
        panel.setAttribute('aria-hidden', 'true');
        localStorage.setItem(STORAGE_OPEN, '0');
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
                setState('is-listening', 'Đang nghe... Hãy nói "Hello Luxu"');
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
                body: JSON.stringify({ message: text }),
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

    function extractAfterWakeWord(transcript) {
        for (const pattern of WAKE_PATTERNS) {
            const match = transcript.match(pattern);
            if (match) {
                const after = transcript.slice(match.index + match[0].length).replace(/^[,\s.:-]+/, '').trim();
                return { matched: true, command: after };
            }
        }
        return { matched: false, command: '' };
    }

    function initRecognition() {
        const SpeechRecognition = window.SpeechRecognition || window.webkitSpeechRecognition;
        if (!SpeechRecognition) {
            micBtn.title = 'Trình duyệt không hỗ trợ nhận diện giọng nói';
            micBtn.disabled = true;
            return null;
        }

        const rec = new SpeechRecognition();
        rec.lang = 'vi-VN';
        rec.continuous = true;
        rec.interimResults = true;

        rec.onstart = () => {
            isRecognizing = true;
            if (!isAwake && !isSpeaking && !isProcessing) {
                setState('is-listening', 'Đang nghe... Hãy nói "Hello Luxu"');
            }
        };

        function scheduleSendBuffer() {
            clearTimeout(silenceTimer);
            silenceTimer = setTimeout(() => {
                const cmd = commandBuffer.trim();
                commandBuffer = '';
                isAwake = false;
                if (cmd) {
                    sendCommand(cmd);
                } else {
                    setState('', 'Đang chờ "Hello Luxu"...');
                }
            }, SILENCE_DELAY_MS);
        }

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
                    setState('is-listening', command ? `Đang nghe: "${command}"` : 'Luxu đang nghe bạn...');
                    scheduleSendBuffer();
                }
            } else {
                commandBuffer = fullTranscript;
                setState('is-listening', `Đang nghe: "${commandBuffer}"`);
                scheduleSendBuffer();
            }
        };

        rec.onend = () => {
            isRecognizing = false;
            if (micEnabled && !isSpeaking) {
                setTimeout(() => startRecognition(), 300);
            }
        };

        rec.onerror = (event) => {
            const err = event?.error || 'unknown';
            console.warn('[Luxu] Speech error:', err);
            if (err === 'not-allowed' || err === 'service-not-allowed') {
                micEnabled = false;
                localStorage.setItem(STORAGE_MIC, '0');
                setState('', 'Trình duyệt chặn micro. Hãy cho phép quyền micro rồi bấm nút mic.');
            } else if (err === 'no-speech') {
                if (micEnabled && !isSpeaking && !isAwake) {
                    setState('', 'Đang chờ "Hello Luxu"...');
                }
            } else if (err === 'audio-capture') {
                setState('', 'Không tìm thấy micro trên thiết bị.');
            } else if (err === 'network') {
                setState('', 'Lỗi mạng khi nhận diện giọng nói.');
            }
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
        if (!recognition) return;
        isRecognizing = false;
        try {
            recognition.stop();
        } catch (e) {}
    }

    // Event bindings
    fab?.addEventListener('click', () => {
        if (panel.classList.contains('is-open')) {
            closePanel();
        } else {
            openPanel();
        }
    });

    closeBtn?.addEventListener('click', closePanel);

    clearBtn?.addEventListener('click', () => {
        history = [];
        saveHistory();
        renderInitialHistory();
    });

    form?.addEventListener('submit', (e) => {
        e.preventDefault();
        sendCommand(input.value);
    });

    micBtn?.addEventListener('click', async () => {
        if (!recognition) {
            recognition = initRecognition();
            if (!recognition) return;
        }
        micEnabled = !micEnabled;
        localStorage.setItem(STORAGE_MIC, micEnabled ? '1' : '0');

        if (micEnabled) {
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
            setState('is-listening', 'Đang nghe... Hãy nói "Hello Luxu"');
            startRecognition();
        } else {
            stopRecognition();
            if ('speechSynthesis' in window) window.speechSynthesis.cancel();
            setState('', 'Đã tắt micro.');
        }
    });

    // Init
    loadHistory();
    renderInitialHistory();

    if (localStorage.getItem(STORAGE_OPEN) === '1') {
        openPanel();
    }

    recognition = initRecognition();
    const savedMic = localStorage.getItem(STORAGE_MIC);
    if (savedMic !== '0' && recognition) {
        micEnabled = true;
        startRecognition();

        // Trình duyệt yêu cầu 1 thao tác chạm đầu tiên mới cho dùng mic tự động
        const unlockMic = () => {
            if (micEnabled && !isSpeaking) startRecognition();
            document.removeEventListener('click', unlockMic);
            document.removeEventListener('touchstart', unlockMic);
        };
        document.addEventListener('click', unlockMic, { once: true });
        document.addEventListener('touchstart', unlockMic, { once: true });
    } else {
        micEnabled = false;
    }
})();
