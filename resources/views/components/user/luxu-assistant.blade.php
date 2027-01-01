{{-- Trợ lý mua hàng AI "Luxu" --}}
<style>
    @keyframes luxu-glow-pulse {
        0%, 100% {
            box-shadow: 0 0 18px rgba(56, 189, 248, 0.55), 0 0 34px rgba(168, 85, 247, 0.45), 0 10px 25px rgba(0, 0, 0, 0.25);
        }
        50% {
            box-shadow: 0 0 26px rgba(56, 189, 248, 0.8), 0 0 48px rgba(236, 72, 153, 0.6), 0 12px 30px rgba(0, 0, 0, 0.3);
        }
    }

    @keyframes luxu-ring-spin {
        from { transform: rotate(0deg); }
        to { transform: rotate(360deg); }
    }

    @keyframes luxu-wave {
        0%, 100% { transform: scale(1); opacity: 0.9; }
        50% { transform: scale(1.18); opacity: 0.45; }
    }

    @keyframes luxu-bounce {
        0%, 100% { transform: translateY(0); }
        50% { transform: translateY(-6px); }
    }

    @keyframes luxu-bubble-float {
        0%, 100% { transform: translateY(0); }
        50% { transform: translateY(-4px); }
    }

    .luxu-fab {
        position: fixed;
        right: 16px;
        bottom: 16px;
        z-index: 9999;
        width: 100px;
        height: 100px;
        border-radius: 50%;
        overflow: hidden;
        isolation: isolate;
        background: transparent;
        cursor: pointer;
        transition: transform 0.25s ease, filter 0.25s ease;
    }

    .luxu-fab:hover {
        transform: scale(1.08);
    }

    .luxu-mascot-frame {
        position: absolute;
        left: -95px;
        top: -28px;
        width: 1200px;
        height: 750px;
        transform-origin: top left;
        transform: scale(0.14);
        border: none;
        pointer-events: none !important;
        z-index: 1;
        display: block;
    }

    .luxu-mascot-hit {
        position: absolute;
        inset: 0;
        z-index: 10;
        background: transparent;
        cursor: pointer;
    }

    /* Bong bóng chào khi chưa mở khung chat */
    .luxu-greeting-bubble {
        position: fixed;
        right: 22px;
        bottom: 124px;
        z-index: 9998;
        max-width: 230px;
        padding: 10px 30px 10px 14px;
        border-radius: 16px 16px 4px 16px;
        background: #09090b;
        color: #ffffff;
        font-size: 12.5px;
        line-height: 1.4;
        box-shadow: 0 12px 30px rgba(0, 0, 0, 0.25);
        cursor: pointer;
        animation: luxu-bubble-float 3s ease-in-out infinite;
        transition: opacity 0.25s ease, transform 0.25s ease;
    }

    .luxu-greeting-bubble::after {
        content: '';
        position: absolute;
        right: 22px;
        bottom: -6px;
        width: 12px;
        height: 12px;
        background: #09090b;
        transform: rotate(45deg);
    }

    .luxu-greeting-close {
        position: absolute;
        top: 6px;
        right: 8px;
        width: 18px;
        height: 18px;
        border: none;
        background: transparent;
        color: #a1a1aa;
        font-size: 13px;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .luxu-greeting-close:hover {
        color: #ffffff;
    }

    .luxu-greeting-bubble.is-hidden {
        opacity: 0;
        pointer-events: none;
        transform: translateY(8px);
    }

    /* Hiệu ứng linh vật đồng bộ trạng thái */
    #luxu-root.is-listening .luxu-fab {
        filter: drop-shadow(0 0 14px rgba(59, 130, 246, 0.9));
        transform: scale(1.06);
    }

    #luxu-root.is-processing .luxu-fab {
        filter: drop-shadow(0 0 14px rgba(168, 85, 247, 0.9));
    }

    #luxu-root.is-speaking .luxu-fab {
        filter: drop-shadow(0 0 16px rgba(16, 185, 129, 0.9));
        animation: luxu-bounce 0.9s ease-in-out infinite;
    }

    .luxu-panel {
        position: fixed;
        right: 20px;
        bottom: 124px;
        z-index: 9999;
        width: 370px;
        max-width: calc(100vw - 24px);
        height: 520px;
        max-height: calc(100vh - 140px);
        background: #ffffff;
        border: 1px solid #e4e4e7;
        border-radius: 20px;
        box-shadow: 0 24px 60px rgba(0, 0, 0, 0.2);
        display: flex;
        flex-direction: column;
        overflow: hidden;
        opacity: 0;
        transform: translateY(14px) scale(0.96);
        pointer-events: none;
        transition: opacity 0.22s ease, transform 0.22s ease;
    }

    .luxu-panel.is-open {
        opacity: 1;
        transform: translateY(0) scale(1);
        pointer-events: auto;
    }

    .luxu-header {
        background: #09090b;
        color: #fff;
        padding: 14px 16px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
    }

    .luxu-orb {
        width: 34px;
        height: 34px;
        border-radius: 9999px;
        background: conic-gradient(from 0deg, #38bdf8, #a855f7, #ec4899, #38bdf8);
        padding: 2px;
        flex-shrink: 0;
        position: relative;
    }

    .luxu-orb-core {
        width: 100%;
        height: 100%;
        border-radius: 9999px;
        background: #09090b;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 13px;
    }

    /* 3 trạng thái hiệu ứng */
    #luxu-root.is-listening .luxu-orb,
    #luxu-root.is-listening #luxu-btn {
        box-shadow: 0 0 0 4px rgba(239, 68, 68, 0.25);
        animation: luxu-wave 1.2s ease-in-out infinite;
    }

    #luxu-root.is-listening #luxu-btn {
        background: #dc2626;
        color: #fff;
        border-color: #dc2626;
    }

    #luxu-root.is-processing .luxu-orb {
        animation: luxu-ring-spin 1s linear infinite;
    }

    #luxu-root.is-speaking .luxu-orb {
        animation: luxu-glow-pulse 1s ease-in-out infinite;
    }

    #luxu-root.is-speaking #luxu-status {
        color: #7c3aed;
    }

    #luxu-root.is-listening #luxu-status {
        color: #dc2626;
    }

    #luxu-root.is-processing #luxu-status {
        color: #0284c7;
    }

    .luxu-messages {
        flex: 1;
        overflow-y: auto;
        padding: 14px;
        display: flex;
        flex-direction: column;
        gap: 10px;
        background: #fafafa;
    }

    .luxu-msg {
        max-width: 85%;
        padding: 10px 13px;
        border-radius: 14px;
        font-size: 13px;
        line-height: 1.5;
        white-space: pre-wrap;
        word-break: break-word;
    }

    .luxu-msg-user {
        align-self: flex-end;
        background: #18181b;
        color: #ffffff;
        border-bottom-right-radius: 4px;
    }

    .luxu-msg-ai {
        align-self: flex-start;
        background: #ffffff;
        color: #18181b;
        border: 1px solid #e4e4e7;
        border-bottom-left-radius: 4px;
    }

    .luxu-products {
        display: flex;
        flex-direction: column;
        gap: 8px;
        margin-top: 4px;
        max-width: 92%;
        align-self: flex-start;
    }

    .luxu-product-card {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 8px;
        border-radius: 12px;
        background: #fff;
        border: 1px solid #e4e4e7;
        text-decoration: none;
        color: #18181b;
        font-size: 12px;
        transition: border-color 0.15s ease;
    }

    .luxu-product-card:hover {
        border-color: #18181b;
    }

    .luxu-product-card img {
        width: 44px;
        height: 52px;
        object-fit: cover;
        border-radius: 8px;
        background: #f4f4f5;
        flex-shrink: 0;
    }

    .luxu-status-bar {
        padding: 6px 14px;
        font-size: 11px;
        color: #71717a;
        background: #ffffff;
        border-top: 1px solid #f4f4f5;
        min-height: 26px;
        display: flex;
        align-items: center;
    }

    .luxu-input-bar {
        padding: 10px 12px;
        background: #ffffff;
        border-top: 1px solid #e4e4e7;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .luxu-input {
        flex: 1;
        min-width: 0;
        border: 1px solid #e4e4e7;
        border-radius: 9999px;
        padding: 8px 14px;
        font-size: 13px;
        outline: none;
        background: #f4f4f5;
        color: #18181b;
    }

    .luxu-input:focus {
        background: #ffffff;
        border-color: #18181b;
    }

    .luxu-icon-btn {
        width: 36px;
        height: 36px;
        border-radius: 9999px;
        border: 1px solid #e4e4e7;
        background: #ffffff;
        color: #18181b;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        flex-shrink: 0;
        transition: all 0.15s ease;
    }

    .luxu-icon-btn:hover {
        background: #f4f4f5;
    }

    .luxu-send-btn {
        background: #18181b;
        color: #ffffff;
        border-color: #18181b;
    }

    .luxu-send-btn:hover {
        background: #27272a;
    }

    /* Siri wave overlay khi đang nghe / xử lý / trả lời */
    @keyframes luxu-wave-flow-1 {
        0%, 100% { transform: scaleY(0.55) translateX(0px); }
        50% { transform: scaleY(1.25) translateX(6px); }
    }
    @keyframes luxu-wave-flow-2 {
        0%, 100% { transform: scaleY(1.15) translateX(0px); }
        50% { transform: scaleY(0.5) translateX(-8px); }
    }
    @keyframes luxu-wave-flow-3 {
        0%, 100% { transform: scaleY(0.8) translateX(0px); }
        50% { transform: scaleY(1.35) translateX(5px); }
    }

    .luxu-siri-overlay {
        position: fixed;
        left: 50%;
        bottom: 24px;
        transform: translateX(-50%) translateY(24px) scale(0.92);
        z-index: 9999;
        width: min(440px, calc(100vw - 32px));
        padding: 12px 18px 10px;
        border-radius: 9999px;
        background: rgba(9, 9, 15, 0.88);
        backdrop-filter: blur(18px);
        -webkit-backdrop-filter: blur(18px);
        border: 1px solid rgba(255, 255, 255, 0.12);
        box-shadow: 0 20px 50px rgba(0, 0, 0, 0.45), 0 0 32px rgba(56, 189, 248, 0.25), 0 0 42px rgba(236, 72, 153, 0.2);
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 2px;
        opacity: 0;
        pointer-events: none;
        transition: opacity 0.28s ease, transform 0.28s ease;
    }

    #luxu-root.is-listening .luxu-siri-overlay,
    #luxu-root.is-processing .luxu-siri-overlay,
    #luxu-root.is-speaking .luxu-siri-overlay {
        opacity: 1;
        transform: translateX(-50%) translateY(0) scale(1);
    }

    .luxu-siri-svg {
        width: 100%;
        height: 46px;
        overflow: visible;
    }

    .luxu-siri-wave {
        transform-origin: center;
        mix-blend-mode: screen;
    }

    .luxu-siri-wave-cyan {
        animation: luxu-wave-flow-1 1.4s ease-in-out infinite;
    }
    .luxu-siri-wave-pink {
        animation: luxu-wave-flow-2 1.15s ease-in-out infinite;
    }
    .luxu-siri-wave-blue {
        animation: luxu-wave-flow-3 1.3s ease-in-out infinite;
    }
    .luxu-siri-wave-white {
        animation: luxu-wave-flow-1 0.95s ease-in-out infinite reverse;
    }

    #luxu-root.is-processing .luxu-siri-wave {
        animation-duration: 0.7s;
    }

    #luxu-root.is-speaking .luxu-siri-wave {
        animation-duration: 0.85s;
    }

    .luxu-siri-label {
        font-size: 11px;
        letter-spacing: 0.04em;
        color: rgba(255, 255, 255, 0.78);
        font-weight: 500;
    }

    @media (max-width: 480px) {
        .luxu-fab {
            right: 12px;
            bottom: 12px;
            width: 78px;
            height: 78px;
        }
        .luxu-greeting-bubble {
            right: 14px;
            bottom: 98px;
            max-width: 200px;
            font-size: 12px;
        }
        .luxu-panel {
            right: 12px;
            bottom: 98px;
            width: calc(100vw - 24px);
            height: 68vh;
        }
    }
</style>

<div id="luxu-root"
     data-command-url="{{ route('agent.command') }}"
     data-login-url="{{ route('login') }}"
     data-cart-url="{{ route('user.view.cart') }}"
     data-orders-url="{{ route('user.orders.index') }}">

    {{-- Khung chat Luxu --}}
    <div id="luxu-panel" class="luxu-panel" aria-hidden="true">
        <div class="luxu-header">
            <div class="flex items-center gap-2.5">
                <div class="luxu-orb">
                    <div class="luxu-orb-core">
                        <i class="fa-solid fa-sparkles"></i>
                    </div>
                </div>
                <div>
                    <p class="text-sm font-semibold leading-tight">Luxu</p>
                    <p class="text-[11px] text-zinc-400">Trợ lý mua sắm AI</p>
                </div>
            </div>
            <div class="flex items-center gap-1">
                <button type="button" id="luxu-clear" title="Xoá lịch sử chat"
                        class="w-8 h-8 rounded-full hover:bg-zinc-800 flex items-center justify-center text-zinc-400 hover:text-white transition-colors">
                    <i class="fa-regular fa-trash-can text-xs"></i>
                </button>
                <button type="button" id="luxu-close" title="Đóng"
                        class="w-8 h-8 rounded-full hover:bg-zinc-800 flex items-center justify-center text-zinc-400 hover:text-white transition-colors">
                    <i class="fa-solid fa-xmark text-sm"></i>
                </button>
            </div>
        </div>

        <div id="luxu-messages" class="luxu-messages"></div>

        <div id="luxu-status" class="luxu-status-bar">Sẵn sàng hỗ trợ bạn.</div>

        <form id="luxu-form" class="luxu-input-bar" autocomplete="off">
            <button type="button" id="luxu-btn" class="luxu-icon-btn" title="Bật / tắt micro (Xin chào bot)">
                <i class="fa-solid fa-microphone text-sm"></i>
            </button>
            <input type="text" id="luxu-input" class="luxu-input" placeholder="Nhập câu hỏi hoặc nói 'Xin chào bot'...">
            <button type="submit" id="luxu-send" class="luxu-icon-btn luxu-send-btn" title="Gửi">
                <i class="fa-solid fa-paper-plane text-xs"></i>
            </button>
        </form>
    </div>

    {{-- Hiệu ứng sóng Siri khi Luxu đang nghe / xử lý / trả lời --}}
    <div class="luxu-siri-overlay" aria-hidden="true">
        <svg class="luxu-siri-svg" viewBox="0 0 400 60" fill="none" xmlns="http://www.w3.org/2000/svg">
            <defs>
                <filter id="luxu-glow" x="-20%" y="-40%" width="140%" height="180%">
                    <feGaussianBlur stdDeviation="2.5" result="blur"/>
                    <feMerge>
                        <feMergeNode in="blur"/>
                        <feMergeNode in="SourceGraphic"/>
                    </feMerge>
                </filter>
            </defs>
            <g filter="url(#luxu-glow)">
                <path class="luxu-siri-wave luxu-siri-wave-cyan"
                      d="M0 30 C70 30, 110 8, 165 30 C215 50, 260 6, 315 30 C350 42, 375 30, 400 30"
                      fill="rgba(34, 211, 238, 0.55)"/>
                <path class="luxu-siri-wave luxu-siri-wave-pink"
                      d="M0 30 C80 30, 125 52, 185 30 C235 12, 275 54, 330 30 C360 18, 380 30, 400 30"
                      fill="rgba(236, 72, 153, 0.55)"/>
                <path class="luxu-siri-wave luxu-siri-wave-blue"
                      d="M0 30 C95 30, 145 14, 200 30 C255 46, 295 10, 345 30 C370 38, 385 30, 400 30"
                      fill="rgba(59, 130, 246, 0.6)"/>
                <path class="luxu-siri-wave luxu-siri-wave-white"
                      d="M0 30 C110 30, 155 18, 200 30 C245 42, 285 18, 330 30 C360 36, 380 30, 400 30"
                      stroke="rgba(255, 255, 255, 0.9)" stroke-width="1.6" fill="rgba(255, 255, 255, 0.35)"/>
            </g>
        </svg>
        <span class="luxu-siri-label">Luxu đang lắng nghe...</span>
    </div>

    {{-- Bong bóng chào khi chưa mở khung chat --}}
    <div id="luxu-greeting" class="luxu-greeting-bubble">
        Xin chào! Cần Luxu tìm đồ giúp không? 👋
        <button type="button" id="luxu-greeting-close" class="luxu-greeting-close" title="Ẩn">&times;</button>
    </div>

    {{-- Linh vật AI dạng quả cầu kính iridescent (nhẹ, không dùng WebGL/Spline) --}}
    <style>
        @keyframes luxu-ring-rotate {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }
        @keyframes luxu-float {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-4px); }
        }
        #luxu-fab {
            border-radius: 9999px !important;
            overflow: visible !important;
            background: transparent !important;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .luxu-glass-btn {
            position: relative;
            width: 58px;
            height: 58px;
            border-radius: 9999px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            padding: 2.5px;
            animation: luxu-float 3.6s ease-in-out infinite;
            box-shadow:
                0 10px 28px rgba(0, 0, 0, 0.28),
                0 0 22px rgba(129, 140, 248, 0.35);
            transition: box-shadow 0.25s ease;
        }
        .luxu-glass-btn::before {
            content: '';
            position: absolute;
            inset: 0;
            border-radius: 9999px;
            background: conic-gradient(from 0deg, #38bdf8, #818cf8, #c084fc, #f472b6, #38bdf8);
            animation: luxu-ring-rotate 4s linear infinite;
            z-index: 0;
        }
        .luxu-glass-btn:hover {
            box-shadow:
                0 14px 32px rgba(0, 0, 0, 0.32),
                0 0 30px rgba(56, 189, 248, 0.55),
                0 0 42px rgba(236, 72, 153, 0.35);
        }
        .luxu-glass-btn:hover::before {
            animation-duration: 1.6s;
        }
        .luxu-glass-btn:active {
            transform: scale(0.94);
        }
        .luxu-glass-core {
            position: relative;
            z-index: 1;
            width: 100%;
            height: 100%;
            border-radius: 9999px;
            background: radial-gradient(circle at 32% 24%, #27272a 0%, #09090b 65%, #000000 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            box-shadow: inset 0 2px 6px rgba(255, 255, 255, 0.22), inset 0 -6px 12px rgba(129, 140, 248, 0.22);
        }
        .luxu-glass-core::before {
            content: '';
            position: absolute;
            top: 4px;
            left: 10px;
            width: 24px;
            height: 12px;
            border-radius: 9999px;
            background: linear-gradient(180deg, rgba(255, 255, 255, 0.45), rgba(255, 255, 255, 0));
            transform: rotate(-22deg);
            pointer-events: none;
        }
        .luxu-glass-svg {
            width: 26px;
            height: 26px;
            filter: drop-shadow(0 0 6px rgba(192, 132, 252, 0.65));
            transition: transform 0.25s ease;
        }
        .luxu-glass-btn:hover .luxu-glass-svg {
            transform: rotate(12deg) scale(1.08);
        }
        #luxu-root.is-listening .luxu-glass-btn {
            background: linear-gradient(135deg, #f87171, #ef4444, #fb7185);
            box-shadow: 0 0 0 5px rgba(239, 68, 68, 0.22), 0 0 28px rgba(239, 68, 68, 0.55);
        }
        #luxu-root.is-speaking .luxu-glass-btn {
            transform: scale(1.08);
            box-shadow: 0 0 0 4px rgba(168, 85, 247, 0.22), 0 0 32px rgba(168, 85, 247, 0.6);
        }
    </style>

    <div id="luxu-fab" class="luxu-fab" role="button" tabindex="0" title="Mở trợ lý Luxu" aria-label="Mở trợ lý AI Luxu">
        <div class="luxu-glass-btn" aria-hidden="true">
            <div class="luxu-glass-core">
                <svg class="luxu-glass-svg" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <defs>
                        <linearGradient id="luxuSparkGrad" x1="0" y1="0" x2="24" y2="24" gradientUnits="userSpaceOnUse">
                            <stop offset="0%" stop-color="#38bdf8"/>
                            <stop offset="50%" stop-color="#e879f9"/>
                            <stop offset="100%" stop-color="#f472b6"/>
                        </linearGradient>
                    </defs>
                    <path d="M12 2L14.4 8.6L21 11L14.4 13.4L12 20L9.6 13.4L3 11L9.6 8.6L12 2Z" fill="url(#luxuSparkGrad)"/>
                    <path d="M19 3L19.8 5.2L22 6L19.8 6.8L19 9L18.2 6.8L16 6L18.2 5.2L19 3Z" fill="#ffffff" opacity="0.9"/>
                </svg>
            </div>
        </div>
        <span class="luxu-mascot-hit"></span>
    </div>
</div>

<script src="{{ asset('js/voice-agent.js') }}" defer></script>
