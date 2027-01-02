<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Thiết kế BST: {{ $collection->name }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&amp;family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet" />
    <style>
        *, *::before, *::after { box-sizing: border-box; }
        html, body {
            margin: 0; padding: 0; height: 100%; overflow: hidden;
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
            background: #141416; color: #f4f4f5;
            -webkit-font-smoothing: antialiased;
        }
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 20;
            font-size: 18px; line-height: 1; display: inline-block; vertical-align: middle;
        }

        /* Topbar */
        .topbar {
            height: 52px; background: #18181b; border-bottom: 1px solid #27272a;
            display: flex; align-items: center; justify-content: space-between;
            padding: 0 16px; font-size: 13px; gap: 12px;
        }
        .topbar-group { display: flex; align-items: center; gap: 8px; }
        .topbar-divider { width: 1px; height: 20px; background: #2e2e33; margin: 0 2px; }
        .topbar-title { display: flex; align-items: center; gap: 8px; color: #a1a1aa; font-size: 13px; }
        .topbar-title strong { color: #fafafa; font-weight: 600; }

        .btn {
            border: 1px solid #323238; background: #222226; color: #e4e4e7;
            padding: 7px 12px; border-radius: 8px; font-size: 12px; font-weight: 500;
            cursor: pointer; text-decoration: none; display: inline-flex; align-items: center; justify-content: center; gap: 6px;
            transition: background 0.15s ease, border-color 0.15s ease, color 0.15s ease;
            white-space: nowrap;
        }
        .btn:hover { background: #2c2c32; border-color: #46464e; color: #fff; }
        .btn-primary { background: #ffffff; color: #09090b; border-color: #ffffff; font-weight: 600; }
        .btn-primary:hover { background: #e4e4e7; border-color: #e4e4e7; color: #09090b; }
        .btn-danger { border-color: rgba(239, 68, 68, 0.35); background: rgba(239, 68, 68, 0.08); color: #fca5a5; }
        .btn-danger:hover { background: #dc2626; border-color: #dc2626; color: #fff; }
        .btn-active { background: #2563eb; border-color: #3b82f6; color: #fff; }
        .btn-active:hover { background: #1d4ed8; border-color: #3b82f6; }

        /* 3-Column Workspace */
        .workspace { display: flex; height: calc(100vh - 52px); width: 100%; overflow: hidden; }
        .sidebar-left {
            width: 264px; flex-shrink: 0; background: #1c1c20; border-right: 1px solid #27272a;
            display: flex; flex-direction: column; overflow-y: auto; padding: 14px; gap: 18px;
        }
        .sidebar-right {
            width: 292px; flex-shrink: 0; background: #1c1c20; border-left: 1px solid #27272a;
            overflow-y: auto; padding: 14px; display: flex; flex-direction: column; gap: 12px;
        }
        .sidebar-left::-webkit-scrollbar,
        .sidebar-right::-webkit-scrollbar { width: 5px; }
        .sidebar-left::-webkit-scrollbar-thumb,
        .sidebar-right::-webkit-scrollbar-thumb { background: #33333a; border-radius: 9999px; }

        /* Full-Screen: Thanh thêm & thuộc tính nổi bên phải (đè lên canvas, không làm co màn hình) */
        .workspace.is-full-canvas .sidebar-left,
        .workspace.is-full-canvas .sidebar-right {
            display: none;
            position: fixed;
            top: 64px;
            right: 16px;
            bottom: 76px;
            width: 300px;
            z-index: 60;
            border: 1px solid #303038;
            border-radius: 12px;
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.65);
        }
        .workspace.is-full-canvas.show-add-drawer .sidebar-left {
            display: flex;
        }
        .workspace.is-full-canvas.show-prop-drawer .sidebar-right {
            display: flex;
        }

        /* Menu nổi dưới đáy khi Full màn */
        .full-dock {
            display: none;
            position: fixed;
            bottom: 16px;
            left: 50%;
            transform: translateX(-50%);
            z-index: 70;
            background: rgba(24, 24, 27, 0.94);
            backdrop-filter: blur(8px);
            border: 1px solid #3f3f46;
            border-radius: 9999px;
            padding: 6px 8px;
            gap: 6px;
            box-shadow: 0 12px 32px rgba(0, 0, 0, 0.55);
        }
        .workspace.is-full-canvas ~ .full-dock {
            display: flex;
            align-items: center;
        }
        .full-dock .btn {
            border-radius: 9999px;
            padding: 7px 14px;
        }

        .panel-title {
            font-size: 11px; font-weight: 600; text-transform: uppercase;
            letter-spacing: 0.07em; color: #8c8c96; margin: 0 0 10px;
            display: flex; align-items: center; justify-content: space-between;
        }
        .panel-hint { font-size: 11px; color: #71717a; margin: -4px 0 10px; line-height: 1.4; }
        .count-badge {
            background: #27272c; color: #d4d4d8; padding: 2px 7px;
            border-radius: 9999px; font-size: 10px; font-weight: 600;
        }

        .tool-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 8px; }
        .tool-btn {
            background: #24242a; border: 1px solid #303038; color: #e4e4e7;
            border-radius: 10px; padding: 12px 8px; font-size: 12px; font-weight: 500;
            cursor: pointer; display: flex; flex-direction: column; align-items: center; gap: 6px;
            transition: border-color 0.15s, background 0.15s, transform 0.1s;
        }
        .tool-btn .material-symbols-outlined { font-size: 20px; color: #a1a1aa; }
        .tool-btn:hover { background: #2c2c34; border-color: #3b82f6; color: #fff; }
        .tool-btn:hover .material-symbols-outlined { color: #60a5fa; }
        .tool-btn:active { transform: scale(0.97); }

        .product-list { display: flex; flex-direction: column; gap: 8px; }
        .product-item {
            display: flex; align-items: center; gap: 10px; padding: 8px;
            background: #24242a; border: 1px solid #303038; border-radius: 10px;
            cursor: pointer; transition: border-color 0.15s, background 0.15s;
        }
        .product-item:hover { background: #2c2c34; border-color: #3b82f6; }
        .product-item img {
            width: 38px; height: 48px; object-fit: cover; border-radius: 6px;
            background: #141416; flex-shrink: 0; border: 1px solid #34343c;
        }
        .product-item-name { font-size: 12px; font-weight: 500; color: #f4f4f5; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
        .product-item-price { font-size: 11px; color: #9ca3af; margin-top: 2px; }
        .product-item-add { color: #71717a; font-size: 18px; flex-shrink: 0; }
        .product-item:hover .product-item-add { color: #60a5fa; }

        /* Full-Screen Canvas Viewport */
        .canvas-viewport {
            flex: 1; min-width: 0; height: 100%; overflow: hidden;
            background: #121215;
            padding: 0;
            position: relative;
            display: flex; flex-direction: column;
        }
        .artboard-meta {
            position: absolute; bottom: 10px; left: 12px; z-index: 40;
            display: flex; align-items: center; gap: 8px;
            font-size: 11px; color: #d4d4d8;
            background: rgba(24, 24, 27, 0.85); border: 1px solid #3f3f46;
            padding: 4px 10px; border-radius: 9999px; pointer-events: none;
        }
        .artboard-meta .material-symbols-outlined { font-size: 14px; color: #3b82f6; }
        .target-indicator { color: #60a5fa; font-weight: 500; }

        .artboard {
            position: relative; width: 100%; height: 100%;
            background: #ffffff; color: #111111; border-radius: 0;
            overflow: hidden; user-select: none;
        }
        .artboard.show-grid {
            background-image:
                linear-gradient(to right, rgba(59, 130, 246, 0.07) 1px, transparent 1px),
                linear-gradient(to bottom, rgba(59, 130, 246, 0.07) 1px, transparent 1px);
            background-size: 24px 24px;
        }

        /* Nodes */
        .f-node { box-sizing: border-box; }
        .f-node.is-free { position: absolute; cursor: move; }
        .f-node.is-flow { position: relative; cursor: pointer; min-width: 0; min-height: 0; }
        .f-node.is-locked { cursor: default; }
        .f-node:hover { outline: 1px solid rgba(59, 130, 246, 0.65); }
        .f-node.is-selected { outline: 2px solid #3b82f6; }
        .f-node.is-drop-target { outline: 2px dashed #10b981 !important; outline-offset: -2px; }

        .f-node-badge {
            position: absolute; top: -21px; left: -1px; font-size: 10px; line-height: 1; font-weight: 500;
            background: #2563eb; color: #fff; padding: 4px 7px; border-radius: 4px 4px 0 0;
            white-space: nowrap; display: none; pointer-events: none; z-index: 30;
        }
        .f-node.is-selected > .f-node-badge { display: block; }
        .f-node-leaf { width: 100%; height: 100%; overflow: hidden; pointer-events: none; }

        /* Resize Handles */
        .f-handle {
            position: absolute; width: 10px; height: 10px;
            background: #ffffff; border: 2px solid #2563eb; border-radius: 2px;
            display: none; z-index: 25; box-shadow: 0 1px 4px rgba(0, 0, 0, 0.35);
        }
        .f-node.is-selected.is-free:not(.is-locked) > .f-handle,
        .f-node.is-selected.is-flow > .f-handle[data-dir="s"] { display: block; }
        .f-handle[data-dir="nw"] { top: -5px; left: -5px; cursor: nwse-resize; }
        .f-handle[data-dir="n"]  { top: -5px; left: 50%; margin-left: -5px; cursor: ns-resize; }
        .f-handle[data-dir="ne"] { top: -5px; right: -5px; cursor: nesw-resize; }
        .f-handle[data-dir="e"]  { top: 50%; right: -5px; margin-top: -5px; cursor: ew-resize; }
        .f-handle[data-dir="se"] { bottom: -5px; right: -5px; cursor: nwse-resize; }
        .f-handle[data-dir="s"]  { bottom: -5px; left: 50%; margin-left: -5px; cursor: ns-resize; }
        .f-handle[data-dir="sw"] { bottom: -5px; left: -5px; cursor: nesw-resize; }
        .f-handle[data-dir="w"]  { top: 50%; left: -5px; margin-top: -5px; cursor: ew-resize; }

        /* Right Inspector */
        .prop-section { border-bottom: 1px solid #2a2a31; padding-bottom: 13px; margin-bottom: 13px; }
        .prop-section:last-child { border-bottom: none; margin-bottom: 0; }
        .prop-section-title {
            font-size: 11px; font-weight: 600; color: #8c8c96; margin: 0 0 8px;
            display: flex; align-items: center; gap: 6px;
        }
        .prop-section-title .material-symbols-outlined { font-size: 14px; }
        .prop-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 8px; }
        .prop-label { display: block; font-size: 11px; color: #a1a1aa; margin-bottom: 4px; }
        .prop-input, .prop-select, .prop-textarea {
            width: 100%; background: #141416; border: 1px solid #303038;
            color: #f4f4f5; border-radius: 6px; padding: 6px 8px; font-size: 12px; outline: none;
            font-family: inherit;
        }
        .prop-input:focus, .prop-select:focus, .prop-textarea:focus { border-color: #3b82f6; }
        .prop-row { margin-bottom: 9px; }
        .prop-color { width: 100%; height: 32px; border: 1px solid #303038; border-radius: 6px; background: #141416; padding: 2px; cursor: pointer; }

        .tab-group { display: grid; grid-template-columns: repeat(3, 1fr); gap: 4px; background: #141416; padding: 3px; border-radius: 8px; border: 1px solid #2a2a31; margin-bottom: 10px; }
        .tab-btn {
            border: none; background: transparent; color: #a1a1aa;
            font-size: 11px; font-weight: 500; padding: 6px 4px; border-radius: 6px;
            cursor: pointer; transition: all 0.15s;
        }
        .tab-btn:hover { color: #fff; }
        .tab-btn.is-active { background: #2563eb; color: #fff; }

        .empty-state {
            background: #222227; border: 1px dashed #34343c; border-radius: 10px;
            padding: 20px 14px; text-align: center; color: #8c8c96; font-size: 12px; line-height: 1.55;
        }
        .empty-state .material-symbols-outlined { font-size: 28px; color: #52525b; margin-bottom: 8px; display: block; }

        /* Toast & Modal */
        .toast {
            position: fixed; bottom: 72px; left: 50%; transform: translateX(-50%) translateY(20px);
            background: #18181b; color: #fff; border: 1px solid #3f3f46;
            padding: 10px 16px; border-radius: 10px; font-size: 13px;
            display: flex; align-items: center; gap: 8px;
            box-shadow: 0 12px 30px rgba(0, 0, 0, 0.45);
            opacity: 0; pointer-events: none; transition: opacity 0.2s, transform 0.2s; z-index: 99999;
        }
        .toast.is-show { opacity: 1; transform: translateX(-50%) translateY(0); }
        .toast .material-symbols-outlined { color: #34d399; }

        .modal-backdrop {
            display: none; position: fixed; inset: 0; z-index: 9999;
            background: rgba(0, 0, 0, 0.7); backdrop-filter: blur(4px);
            align-items: center; justify-content: center; padding: 16px;
        }
        .modal-card {
            background: #1c1c20; color: #f4f4f5; width: 100%; max-width: 520px;
            border: 1px solid #303038; border-radius: 14px; overflow: hidden;
            box-shadow: 0 24px 60px rgba(0, 0, 0, 0.55);
        }
        .modal-head {
            padding: 14px 18px; border-bottom: 1px solid #2a2a31;
            display: flex; justify-content: space-between; align-items: center;
        }
        .modal-head strong { display: flex; align-items: center; gap: 8px; font-size: 14px; }
        .modal-close { background: none; border: none; color: #a1a1aa; cursor: pointer; padding: 4px; border-radius: 6px; display: flex; }
        .modal-close:hover { background: #2c2c34; color: #fff; }
        .modal-search-wrap { padding: 12px 18px; border-bottom: 1px solid #2a2a31; position: relative; }
        .modal-search-wrap .material-symbols-outlined { position: absolute; left: 28px; top: 50%; transform: translateY(-50%); color: #71717a; font-size: 18px; pointer-events: none; }
        .modal-search {
            width: 100%; padding: 9px 12px 9px 36px; background: #141416;
            border: 1px solid #303038; color: #fff; border-radius: 8px; font-size: 13px; outline: none;
        }
        .modal-body { max-height: 360px; overflow-y: auto; padding: 8px 18px; }
    </style>
</head>
<body>
    <header class="topbar">
        <div class="topbar-group">
            <a href="{{ route('admin.collections.index') }}" class="btn">
                <span class="material-symbols-outlined">arrow_back</span>
                <span>Quay lại</span>
            </a>
            <div class="topbar-divider"></div>
            <div class="topbar-title">
                <span class="material-symbols-outlined" style="color:#60a5fa;">design_services</span>
                <span>Bộ sưu tập: <strong>{{ $collection->name }}</strong></span>
            </div>
        </div>

        <div class="topbar-group">
            <button type="button" id="btn-toggle-grid" class="btn btn-active">
                <span class="material-symbols-outlined">grid_4x4</span>
                <span>Lưới</span>
            </button>
            <button type="button" id="btn-toggle-full" class="btn">
                <span class="material-symbols-outlined">fullscreen</span>
                <span>Full màn</span>
            </button>
            <button type="button" id="btn-open-add-product" class="btn">
                <span class="material-symbols-outlined">add_box</span>
                <span>Thêm SP vào BST</span>
            </button>
            <a href="{{ route('collections.show', $collection->slug) }}" target="_blank" class="btn">
                <span class="material-symbols-outlined">open_in_new</span>
                <span>Xem trang thật</span>
            </a>
            <button type="button" id="btn-save" class="btn btn-primary">
                <span class="material-symbols-outlined">save</span>
                <span>Lưu giao diện</span>
            </button>
        </div>
    </header>

    <div class="workspace">
        <!-- LEFT PANEL (Nổi bên phải khi bấm "Thêm bố cục" ở chế độ Full màn) -->
        <aside class="sidebar-left">
            <div>
                <p class="panel-title"><span>Khối cơ bản</span></p>
                <p class="panel-hint" id="add-target-hint">Thêm vào: Root canvas</p>
                <div class="tool-grid">
                    <button type="button" class="tool-btn" id="add-heading">
                        <span class="material-symbols-outlined">title</span>
                        <span>Tiêu đề</span>
                    </button>
                    <button type="button" class="tool-btn" id="add-text">
                        <span class="material-symbols-outlined">notes</span>
                        <span>Văn bản</span>
                    </button>
                    <button type="button" class="tool-btn" id="add-box">
                        <span class="material-symbols-outlined">rectangle</span>
                        <span>Khung / Nền</span>
                    </button>
                    <button type="button" class="tool-btn" id="add-image">
                        <span class="material-symbols-outlined">add_photo_alternate</span>
                        <span>Hình ảnh</span>
                    </button>
                </div>
                <input type="file" id="upload-image-input" accept="image/*" style="display:none;">
            </div>

            <div style="flex:1;min-height:0;">
                <p class="panel-title">
                    <span>Sản phẩm trong BST</span>
                    <span class="count-badge" id="bst-count">{{ $products->count() }}</span>
                </p>
                <p class="panel-hint">Bấm để thả vào khung đang chọn hoặc canvas.</p>
                <div id="bst-product-list" class="product-list"></div>
            </div>
        </aside>

        <!-- CENTER FULL-SCREEN ARTBOARD -->
        <main class="canvas-viewport">
            <div class="artboard-meta">
                <span class="material-symbols-outlined">desktop_windows</span>
                <span id="artboard-size-label">Khung 1 màn hình</span>
                <span id="artboard-target-label" class="target-indicator"></span>
            </div>
            <div class="artboard show-grid" id="artboard"></div>
        </main>

        <!-- RIGHT INSPECTOR (Tự hiện bên phải khi chọn box ở chế độ Full màn) -->
        <aside class="sidebar-right">
            <p class="panel-title"><span>Thuộc tính</span></p>
            <div id="inspector-content"></div>
        </aside>
    </div>

    <!-- Menu nổi dưới đáy khi bật Full màn -->
    <div class="full-dock" id="full-dock">
        <button type="button" id="dock-btn-add" class="btn">
            <span class="material-symbols-outlined">add_circle</span>
            <span>Thêm bố cục</span>
        </button>
        <button type="button" id="dock-btn-prop" class="btn">
            <span class="material-symbols-outlined">tune</span>
            <span>Thuộc tính</span>
        </button>
        <button type="button" id="dock-btn-exit" class="btn">
            <span class="material-symbols-outlined">fullscreen_exit</span>
            <span>Thoát Full</span>
        </button>
    </div>

    <!-- Modal thêm sản phẩm vào BST -->
    <div id="add-product-modal" class="modal-backdrop">
        <div class="modal-card">
            <div class="modal-head">
                <strong>
                    <span class="material-symbols-outlined" style="color:#60a5fa;">inventory_2</span>
                    Thêm sản phẩm vào bộ sưu tập
                </strong>
                <button type="button" id="btn-close-add-product" class="modal-close" aria-label="Đóng">
                    <span class="material-symbols-outlined">close</span>
                </button>
            </div>
            <div class="modal-search-wrap">
                <span class="material-symbols-outlined">search</span>
                <input type="text" id="modal-product-search" class="modal-search" placeholder="Tìm tên sản phẩm...">
            </div>
            <div id="modal-product-list" class="modal-body"></div>
        </div>
    </div>

    <div id="luxu-toast" class="toast">
        <span class="material-symbols-outlined">check_circle</span>
        <span id="luxu-toast-text">Đã lưu!</span>
    </div>

    <script>
        const products = @json($products);
        const allProducts = @json($allProducts);
        const savedProjectRaw = @json($collection->builder_project);
        const csrfToken = document.querySelector('meta[name="csrf-token"]').content;
        const uploadUrl = "{{ route('admin.builder.upload') }}";
        const attachUrl = "{{ route('admin.collections.builder.attach-product', $collection) }}";
        const saveUrl = "{{ route('admin.collections.builder.save', $collection) }}";

        const workspaceEl = document.querySelector('.workspace');
        const artboard = document.getElementById('artboard');
        const sizeLabel = document.getElementById('artboard-size-label');
        const targetLabel = document.getElementById('artboard-target-label');
        const addTargetHint = document.getElementById('add-target-hint');
        const inspector = document.getElementById('inspector-content');
        const bstList = document.getElementById('bst-product-list');
        const bstCount = document.getElementById('bst-count');
        const toastEl = document.getElementById('luxu-toast');
        const toastText = document.getElementById('luxu-toast-text');
        const btnToggleFull = document.getElementById('btn-toggle-full');

        let nodes = [];
        let selectedId = null;
        let zCounter = 1;
        let toastTimer = null;

        // ============================================================
        // 1. TREE HELPERS (Đệ quy + tương thích ngược)
        // ============================================================
        function normalizeNode(n) {
            if (!n) return n;
            if (n.type === 'box' || n.type === 'container') {
                n.type = 'container';
                n.children = Array.isArray(n.children) ? n.children.map(normalizeNode) : [];
                n.layout = n.layout || 'free';
                n.padding = n.padding ?? 0;
                n.gap = n.gap ?? 12;
                n.opacity = n.opacity ?? 100;
                n.borderWidth = n.borderWidth ?? 0;
                n.borderColor = n.borderColor || '#d4d4d8';
                n.shadow = n.shadow || 'none';
                n.locked = Boolean(n.locked);
                n.flexDirection = n.flexDirection || 'row';
                n.justifyContent = n.justifyContent || 'flex-start';
                n.alignItems = n.alignItems || 'stretch';
                n.flexWrap = n.flexWrap || 'nowrap';
                n.gridCols = Math.max(1, Math.min(6, Number(n.gridCols) || 3));
            }
            if (n.colSpan === undefined) n.colSpan = 1;
            return n;
        }

        function findNodeById(tree, id) {
            for (const node of tree) {
                if (node.id === id) return node;
                if (Array.isArray(node.children)) {
                    const found = findNodeById(node.children, id);
                    if (found) return found;
                }
            }
            return null;
        }

        function findParentOfNode(tree, id, parent = null) {
            for (const node of tree) {
                if (node.id === id) return parent;
                if (Array.isArray(node.children)) {
                    const found = findParentOfNode(node.children, id, node);
                    if (found !== undefined) return found;
                }
            }
            return undefined;
        }

        function removeNodeById(tree, id) {
            for (let i = 0; i < tree.length; i++) {
                if (tree[i].id === id) {
                    return tree.splice(i, 1)[0];
                }
                if (Array.isArray(tree[i].children)) {
                    const removed = removeNodeById(tree[i].children, id);
                    if (removed) return removed;
                }
            }
            return null;
        }

        function insertNodeIntoParent(tree, parentId, node) {
            if (!parentId) {
                tree.push(node);
                return true;
            }
            const parent = findNodeById(tree, parentId);
            if (parent && parent.type === 'container') {
                parent.children = Array.isArray(parent.children) ? parent.children : [];
                parent.children.push(node);
                return true;
            }
            tree.push(node);
            return false;
        }

        function isDescendant(rootNode, targetId) {
            if (!rootNode || !Array.isArray(rootNode.children)) return false;
            for (const ch of rootNode.children) {
                if (ch.id === targetId || isDescendant(ch, targetId)) return true;
            }
            return false;
        }

        function cloneNodeWithNewIds(n) {
            const copy = JSON.parse(JSON.stringify(n));
            const remap = (item) => {
                item.id = uid();
                if (Array.isArray(item.children)) item.children.forEach(remap);
            };
            remap(copy);
            return copy;
        }

        // ============================================================
        // 2. UTILITIES, DOCK STATE & BOUNDARY CLAMPING
        // ============================================================
        function showToast(msg) {
            toastText.textContent = msg;
            toastEl.classList.add('is-show');
            clearTimeout(toastTimer);
            toastTimer = setTimeout(() => toastEl.classList.remove('is-show'), 2600);
        }

        function syncDockState() {
            document.getElementById('dock-btn-add')?.classList.toggle('btn-active', workspaceEl.classList.contains('show-add-drawer'));
            document.getElementById('dock-btn-prop')?.classList.toggle('btn-active', workspaceEl.classList.contains('show-prop-drawer'));
        }

        function uid() {
            return 'n_' + Date.now().toString(36) + '_' + Math.random().toString(36).slice(2, 6);
        }

        function escapeHtml(str) {
            return String(str ?? '')
                .replace(/&/g, '&amp;').replace(/</g, '&lt;')
                .replace(/>/g, '&gt;').replace(/"/g, '&quot;');
        }

        function getBoardSize() {
            return {
                w: Math.max(320, artboard.clientWidth || 1000),
                h: Math.max(240, artboard.clientHeight || 600),
            };
        }

        function getBoundsForNode(node) {
            const parent = findParentOfNode(nodes, node.id);
            if (parent && parent.layout === 'free') {
                return {
                    maxW: Math.max(40, Number(parent.w) || getBoardSize().w),
                    maxH: Math.max(28, Number(parent.h) || getBoardSize().h),
                };
            }
            const { w, h } = getBoardSize();
            return { maxW: w, maxH: h };
        }

        function clampFreeNode(node) {
            const { maxW, maxH } = getBoundsForNode(node);
            const minW = 40, minH = 28;

            const w = Math.max(minW, Math.min(Number(node.w) || 200, maxW));
            const h = Math.max(minH, Math.min(Number(node.h) || 120, maxH));
            const x = Math.max(0, Math.min(Number(node.x) || 0, maxW - w));
            const y = Math.max(0, Math.min(Number(node.y) || 0, maxH - h));

            node.w = Math.round(w);
            node.h = Math.round(h);
            node.x = Math.round(x);
            node.y = Math.round(y);
        }

        function formatDim(val, fallback = 'auto') {
            if (val === undefined || val === null || val === '') return fallback;
            const s = String(val).trim();
            if (s === 'auto' || s.endsWith('%') || s.endsWith('px')) return s;
            const num = Number(s);
            return Number.isFinite(num) ? `${num}px` : fallback;
        }

        function shadowValue(s) {
            if (s === 'sm') return '0 4px 12px rgba(0,0,0,0.1)';
            if (s === 'lg') return '0 16px 36px rgba(0,0,0,0.22)';
            return 'none';
        }

        function getProduct(id) {
            return products.find(p => String(p.id) === String(id)) || allProducts.find(p => String(p.id) === String(id)) || null;
        }

        function getActiveContainer() {
            const sel = selectedId ? findNodeById(nodes, selectedId) : null;
            if (sel && sel.type === 'container') return sel;
            return null;
        }

        function updateTargetHint() {
            const { w, h } = getBoardSize();
            sizeLabel.textContent = `Khung 1 màn hình · ${w} × ${h} px`;
            const target = getActiveContainer();
            if (target) {
                addTargetHint.textContent = `Thêm vào: Khung (${target.layout})`;
                targetLabel.textContent = `• Đang chọn Khung (${target.layout})`;
            } else {
                addTargetHint.textContent = 'Thêm vào: Root canvas';
                targetLabel.textContent = '';
            }
        }

        function addNewNode(node) {
            const target = getActiveContainer();
            if (target) {
                if (target.layout === 'free') {
                    node.x = 16; node.y = 16;
                } else {
                    node.w = node.type === 'container' ? '100%' : 'auto';
                    node.h = node.type === 'product' ? '280px' : 'auto';
                }
                insertNodeIntoParent(nodes, target.id, node);
                if (target.layout === 'free') clampFreeNode(node);
            } else {
                insertNodeIntoParent(nodes, null, node);
                clampFreeNode(node);
            }
            selectedId = node.id;
            renderArtboard();
            renderInspector();
        }

        // ============================================================
        // 3. RECURSIVE CANVAS RENDER
        // ============================================================
        function buildContainerInnerStyle(node) {
            const parts = [
                `background:${escapeHtml(node.bg || '#f4f4f5')}`,
                `border-radius:${Number(node.radius || 0)}px`,
                `padding:${Number(node.padding || 0)}px`,
                `opacity:${Math.max(0, Math.min(100, Number(node.opacity ?? 100))) / 100}`,
                `box-shadow:${shadowValue(node.shadow)}`,
            ];
            const bw = Number(node.borderWidth || 0);
            if (bw > 0) parts.push(`border:${bw}px solid ${escapeHtml(node.borderColor || '#d4d4d8')}`);

            if (node.layout === 'flex') {
                parts.push(
                    'display:flex',
                    `flex-direction:${node.flexDirection || 'row'}`,
                    `justify-content:${node.justifyContent || 'flex-start'}`,
                    `align-items:${node.alignItems || 'stretch'}`,
                    `flex-wrap:${node.flexWrap || 'nowrap'}`,
                    `gap:${Number(node.gap || 0)}px`
                );
            } else if (node.layout === 'grid') {
                parts.push(
                    'display:grid',
                    `grid-template-columns:repeat(${Math.max(1, Math.min(6, Number(node.gridCols) || 3))}, minmax(0, 1fr))`,
                    `align-items:${node.alignItems || 'start'}`,
                    'align-content:start',
                    `gap:${Number(node.gap || 0)}px`
                );
            }
            return parts.join(';');
        }

        function renderNode(node, parent = null) {
            const isFlow = parent && (parent.layout === 'flex' || parent.layout === 'grid');
            const el = document.createElement('div');
            el.className = 'f-node ' + (isFlow ? 'is-flow' : 'is-free') + (node.id === selectedId ? ' is-selected' : '') + (node.locked ? ' is-locked' : '');
            el.dataset.id = node.id;
            el.dataset.type = node.type;

            if (isFlow) {
                el.style.width = formatDim(node.w, 'auto');
                el.style.height = formatDim(node.h, 'auto');
                if (parent.layout === 'grid' && Number(node.colSpan) > 1) {
                    el.style.gridColumn = `span ${Math.max(1, Math.min(6, Number(node.colSpan)))}`;
                }
            } else {
                const nw = Number(node.w) || 200;
                const nh = Number(node.h) || 120;
                el.style.left = (Number(node.x) || 0) + 'px';
                el.style.top = (Number(node.y) || 0) + 'px';
                el.style.width = nw + 'px';
                el.style.height = nh + 'px';
                el.style.zIndex = node.z || 1;
            }

            const labelMap = {
                container: `Khung (${node.layout})${node.locked ? ' 🔒' : ''}`,
                product: 'Sản phẩm',
                heading: 'Tiêu đề',
                image: 'Ảnh',
                text: 'Văn bản',
            };
            const badge = document.createElement('div');
            badge.className = 'f-node-badge';
            badge.textContent = labelMap[node.type] || 'Box';
            el.appendChild(badge);

            if (node.type === 'container') {
                el.style.cssText += ';' + buildContainerInnerStyle(node);
                if (!Array.isArray(node.children) || node.children.length === 0) {
                    const emptyHint = document.createElement('div');
                    emptyHint.style.cssText = 'width:100%;height:100%;min-height:48px;display:flex;align-items:center;justify-content:center;font-size:11px;color:#71717a;pointer-events:none;border:1px dashed rgba(113,113,122,0.35);border-radius:4px;';
                    emptyHint.textContent = `Khung trống (${node.layout})`;
                    el.appendChild(emptyHint);
                } else {
                    node.children.forEach(child => el.appendChild(renderNode(child, node)));
                }
            } else {
                const leaf = document.createElement('div');
                leaf.className = 'f-node-leaf';
                if (node.type === 'product') {
                    const p = getProduct(node.productId);
                    leaf.innerHTML = p ? `
                        <div style="width:100%;height:100%;display:flex;flex-direction:column;background:#fff;border-radius:${Number(node.radius || 0)}px;overflow:hidden;border:1px solid #e4e4e7;">
                            <div style="flex:1;min-height:0;overflow:hidden;background:#f4f4f5;">
                                <img src="${escapeHtml(p.image)}" alt="${escapeHtml(p.name)}" style="width:100%;height:100%;object-fit:cover;display:block;" />
                            </div>
                            <div style="padding:8px 10px;background:#fff;">
                                <div style="font-size:12px;font-weight:500;color:#111;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">${escapeHtml(p.name)}</div>
                                <div style="font-size:11px;color:#71717a;margin-top:2px;">${escapeHtml(p.price)}</div>
                            </div>
                        </div>` : `<div style="padding:12px;border:1px dashed #a1a1aa;font-size:12px;color:#52525b;">SP #${escapeHtml(node.productId)}</div>`;
                } else if (node.type === 'image') {
                    leaf.innerHTML = `<img src="${escapeHtml(node.src)}" alt="" style="width:100%;height:100%;object-fit:cover;display:block;border-radius:${Number(node.radius || 0)}px;" />`;
                } else {
                    leaf.innerHTML = `<div style="width:100%;height:100%;display:flex;align-items:center;font-size:${Number(node.fontSize || 16)}px;font-weight:${node.fontWeight || 400};color:${escapeHtml(node.color || '#111111')};text-align:${node.textAlign || 'left'};line-height:1.35;white-space:pre-wrap;padding:4px;">${escapeHtml(node.text || '')}</div>`;
                }
                el.appendChild(leaf);
            }

            if (!isFlow) {
                ['nw', 'n', 'ne', 'e', 'se', 's', 'sw', 'w'].forEach((dir) => {
                    const h = document.createElement('div');
                    h.className = 'f-handle';
                    h.dataset.dir = dir;
                    h.dataset.id = node.id;
                    el.appendChild(h);
                });
            } else {
                const h = document.createElement('div');
                h.className = 'f-handle';
                h.dataset.dir = 's';
                h.dataset.id = node.id;
                el.appendChild(h);
            }

            return el;
        }

        function renderArtboard() {
            updateTargetHint();
            artboard.innerHTML = '';
            nodes.forEach(node => artboard.appendChild(renderNode(node, null)));
        }

        function selectNode(id) {
            selectedId = id;
            artboard.querySelectorAll('.f-node').forEach(el => {
                el.classList.toggle('is-selected', el.dataset.id === id);
            });
            if (workspaceEl.classList.contains('is-full-canvas')) {
                if (id) {
                    workspaceEl.classList.add('show-prop-drawer');
                    workspaceEl.classList.remove('show-add-drawer');
                } else {
                    workspaceEl.classList.remove('show-prop-drawer');
                }
                syncDockState();
            }
            updateTargetHint();
            renderInspector();
        }

        // ============================================================
        // 4. INSPECTOR
        // ============================================================
        function renderInspector() {
            const node = selectedId ? findNodeById(nodes, selectedId) : null;
            if (!node) {
                inspector.innerHTML = `
                    <div class="empty-state">
                        <span class="material-symbols-outlined">touch_app</span>
                        Chọn một khung trên màn hình để kéo di chuyển, lồng vào khung cha, hoặc chỉnh bố cục Flex / Grid tại đây.
                    </div>
                `;
                return;
            }

            const parent = findParentOfNode(nodes, node.id);
            const isFlow = parent && (parent.layout === 'flex' || parent.layout === 'grid');

            let layoutHtml = '';
            if (node.type === 'container') {
                let subLayout = '';
                if (node.layout === 'flex') {
                    subLayout = `
                        <div class="prop-grid">
                            <div>
                                <label class="prop-label">Hướng</label>
                                <select class="prop-select" id="prop-flexDirection">
                                    <option value="row" ${node.flexDirection === 'row' ? 'selected' : ''}>Ngang (Row)</option>
                                    <option value="column" ${node.flexDirection === 'column' ? 'selected' : ''}>Dọc (Column)</option>
                                </select>
                            </div>
                            <div>
                                <label class="prop-label">Xuống dòng</label>
                                <select class="prop-select" id="prop-flexWrap">
                                    <option value="nowrap" ${node.flexWrap === 'nowrap' ? 'selected' : ''}>Không</option>
                                    <option value="wrap" ${node.flexWrap === 'wrap' ? 'selected' : ''}>Có (Wrap)</option>
                                </select>
                            </div>
                            <div>
                                <label class="prop-label">Căn ngang</label>
                                <select class="prop-select" id="prop-justifyContent">
                                    <option value="flex-start" ${node.justifyContent === 'flex-start' ? 'selected' : ''}>Đầu</option>
                                    <option value="center" ${node.justifyContent === 'center' ? 'selected' : ''}>Giữa</option>
                                    <option value="flex-end" ${node.justifyContent === 'flex-end' ? 'selected' : ''}>Cuối</option>
                                    <option value="space-between" ${node.justifyContent === 'space-between' ? 'selected' : ''}>Cách đều</option>
                                </select>
                            </div>
                            <div>
                                <label class="prop-label">Căn dọc</label>
                                <select class="prop-select" id="prop-alignItems">
                                    <option value="stretch" ${node.alignItems === 'stretch' ? 'selected' : ''}>Căng đều</option>
                                    <option value="flex-start" ${node.alignItems === 'flex-start' ? 'selected' : ''}>Trên</option>
                                    <option value="center" ${node.alignItems === 'center' ? 'selected' : ''}>Giữa</option>
                                    <option value="flex-end" ${node.alignItems === 'flex-end' ? 'selected' : ''}>Dưới</option>
                                </select>
                            </div>
                            <div>
                                <label class="prop-label">Gap (px)</label>
                                <input class="prop-input" type="number" id="prop-gap" min="0" max="120" value="${Number(node.gap || 0)}">
                            </div>
                            <div>
                                <label class="prop-label">Padding (px)</label>
                                <input class="prop-input" type="number" id="prop-padding" min="0" max="120" value="${Number(node.padding || 0)}">
                            </div>
                        </div>
                    `;
                } else if (node.layout === 'grid') {
                    subLayout = `
                        <div class="prop-grid">
                            <div>
                                <label class="prop-label">Số cột (1–6)</label>
                                <input class="prop-input" type="number" id="prop-gridCols" min="1" max="6" value="${Number(node.gridCols || 3)}">
                            </div>
                            <div>
                                <label class="prop-label">Căn dọc</label>
                                <select class="prop-select" id="prop-alignItems">
                                    <option value="stretch" ${node.alignItems === 'stretch' ? 'selected' : ''}>Căng đều</option>
                                    <option value="flex-start" ${node.alignItems === 'flex-start' ? 'selected' : ''}>Trên</option>
                                    <option value="center" ${node.alignItems === 'center' ? 'selected' : ''}>Giữa</option>
                                    <option value="flex-end" ${node.alignItems === 'flex-end' ? 'selected' : ''}>Dưới</option>
                                </select>
                            </div>
                            <div>
                                <label class="prop-label">Gap (px)</label>
                                <input class="prop-input" type="number" id="prop-gap" min="0" max="120" value="${Number(node.gap || 0)}">
                            </div>
                            <div>
                                <label class="prop-label">Padding (px)</label>
                                <input class="prop-input" type="number" id="prop-padding" min="0" max="120" value="${Number(node.padding || 0)}">
                            </div>
                        </div>
                    `;
                }

                layoutHtml = `
                    <div class="prop-section">
                        <p class="prop-section-title"><span class="material-symbols-outlined">view_quilt</span>Bố cục (Layout)</p>
                        <div class="tab-group">
                            <button type="button" class="tab-btn ${node.layout === 'free' ? 'is-active' : ''}" data-set-layout="free">Tự do</button>
                            <button type="button" class="tab-btn ${node.layout === 'flex' ? 'is-active' : ''}" data-set-layout="flex">Flex</button>
                            <button type="button" class="tab-btn ${node.layout === 'grid' ? 'is-active' : ''}" data-set-layout="grid">Grid</button>
                        </div>
                        ${subLayout}
                    </div>
                `;
            }

            let specificHtml = '';
            if (node.type === 'heading' || node.type === 'text') {
                specificHtml = `
                    <div class="prop-section">
                        <p class="prop-section-title"><span class="material-symbols-outlined">text_fields</span>Văn bản</p>
                        <div class="prop-row">
                            <label class="prop-label">Nội dung</label>
                            <textarea class="prop-textarea" rows="3" id="prop-text">${escapeHtml(node.text || '')}</textarea>
                        </div>
                        <div class="prop-grid">
                            <div><label class="prop-label">Cỡ chữ (px)</label><input class="prop-input" type="number" id="prop-fontSize" value="${Number(node.fontSize || 16)}" min="10" max="120"></div>
                            <div><label class="prop-label">Màu chữ</label><input class="prop-color" type="color" id="prop-color" value="${escapeHtml(node.color || '#111111')}"></div>
                            <div>
                                <label class="prop-label">Độ đậm</label>
                                <select class="prop-select" id="prop-fontWeight">
                                    <option value="400" ${String(node.fontWeight) === '400' ? 'selected' : ''}>Thường</option>
                                    <option value="500" ${String(node.fontWeight) === '500' ? 'selected' : ''}>Vừa</option>
                                    <option value="700" ${String(node.fontWeight) === '700' ? 'selected' : ''}>Đậm</option>
                                </select>
                            </div>
                            <div>
                                <label class="prop-label">Căn lề</label>
                                <select class="prop-select" id="prop-textAlign">
                                    <option value="left" ${node.textAlign === 'left' ? 'selected' : ''}>Trái</option>
                                    <option value="center" ${node.textAlign === 'center' ? 'selected' : ''}>Giữa</option>
                                    <option value="right" ${node.textAlign === 'right' ? 'selected' : ''}>Phải</option>
                                </select>
                            </div>
                        </div>
                    </div>
                `;
            } else if (node.type === 'container') {
                specificHtml = `
                    <div class="prop-section">
                        <p class="prop-section-title"><span class="material-symbols-outlined">palette</span>Giao diện</p>
                        <div class="prop-grid">
                            <div><label class="prop-label">Màu nền</label><input class="prop-color" type="color" id="prop-bg" value="${escapeHtml(node.bg || '#f4f4f5')}"></div>
                            <div><label class="prop-label">Bo góc (px)</label><input class="prop-input" type="number" id="prop-radius" value="${Number(node.radius || 0)}" min="0" max="200"></div>
                            <div><label class="prop-label">Độ mờ (0–100%)</label><input class="prop-input" type="number" id="prop-opacity" value="${Number(node.opacity ?? 100)}" min="0" max="100"></div>
                            <div>
                                <label class="prop-label">Đổ bóng</label>
                                <select class="prop-select" id="prop-shadow">
                                    <option value="none" ${node.shadow === 'none' ? 'selected' : ''}>Không</option>
                                    <option value="sm" ${node.shadow === 'sm' ? 'selected' : ''}>Nhẹ</option>
                                    <option value="lg" ${node.shadow === 'lg' ? 'selected' : ''}>Đậm</option>
                                </select>
                            </div>
                            <div><label class="prop-label">Viền (px)</label><input class="prop-input" type="number" id="prop-borderWidth" value="${Number(node.borderWidth || 0)}" min="0" max="20"></div>
                            <div><label class="prop-label">Màu viền</label><input class="prop-color" type="color" id="prop-borderColor" value="${escapeHtml(node.borderColor || '#d4d4d8')}"></div>
                        </div>
                        <button type="button" id="prop-toggle-lock" class="btn ${node.locked ? 'btn-active' : ''}" style="width:100%;margin-top:8px;">
                            <span class="material-symbols-outlined">${node.locked ? 'lock' : 'lock_open'}</span>
                            <span>${node.locked ? 'Đang khoá (Bấm để mở)' : 'Khoá lớp (Lock)'}</span>
                        </button>
                    </div>
                `;
            } else {
                specificHtml = `
                    <div class="prop-section">
                        <p class="prop-section-title"><span class="material-symbols-outlined">tune</span>Tuỳ chỉnh</p>
                        <div class="prop-row"><label class="prop-label">Bo góc (px)</label><input class="prop-input" type="number" id="prop-radius" value="${Number(node.radius || 0)}" min="0" max="200"></div>
                        ${node.type === 'product' ? `
                            <div class="prop-row" style="margin-bottom:0;">
                                <label class="prop-label">Sản phẩm</label>
                                <select class="prop-select" id="prop-productId">
                                    ${products.map(p => `<option value="${p.id}" ${String(p.id) === String(node.productId) ? 'selected' : ''}>${escapeHtml(p.name)}</option>`).join('')}
                                </select>
                            </div>` : ''}
                    </div>
                `;
            }

            inspector.innerHTML = `
                <div class="prop-section">
                    <p class="prop-section-title"><span class="material-symbols-outlined">straighten</span>Vị trí &amp; Kích thước</p>
                    <div class="prop-grid">
                        ${isFlow ? `
                            <div><label class="prop-label">W (Rộng: px/%/auto)</label><input class="prop-input" type="text" id="prop-w-str" value="${escapeHtml(node.w ?? 'auto')}"></div>
                            <div><label class="prop-label">H (Cao: px/%/auto)</label><input class="prop-input" type="text" id="prop-h-str" value="${escapeHtml(node.h ?? 'auto')}"></div>
                            ${parent.layout === 'grid' ? `<div style="grid-column:span 2;"><label class="prop-label">Gộp cột (Span 1–6)</label><input class="prop-input" type="number" id="prop-colSpan" min="1" max="6" value="${Number(node.colSpan || 1)}"></div>` : ''}
                        ` : `
                            <div><label class="prop-label">X (Trái)</label><input class="prop-input" type="number" id="prop-x" value="${Math.round(Number(node.x) || 0)}"></div>
                            <div><label class="prop-label">Y (Trên)</label><input class="prop-input" type="number" id="prop-y" value="${Math.round(Number(node.y) || 0)}"></div>
                            <div><label class="prop-label">W (Rộng)</label><input class="prop-input" type="number" id="prop-w" value="${Math.round(Number(node.w) || 120)}" min="40"></div>
                            <div><label class="prop-label">H (Cao)</label><input class="prop-input" type="number" id="prop-h" value="${Math.round(Number(node.h) || 60)}" min="28"></div>
                        `}
                    </div>
                </div>
                ${layoutHtml}
                ${specificHtml}
                <div class="prop-section">
                    <p class="prop-section-title"><span class="material-symbols-outlined">layers</span>Thao tác lớp</p>
                    <div class="prop-grid">
                        <button type="button" class="btn" id="prop-prev"><span class="material-symbols-outlined">${isFlow ? 'arrow_back' : 'flip_to_front'}</span>${isFlow ? 'Đẩy trước' : 'Lên trên'}</button>
                        <button type="button" class="btn" id="prop-next"><span class="material-symbols-outlined">${isFlow ? 'arrow_forward' : 'flip_to_back'}</span>${isFlow ? 'Đẩy sau' : 'Xuống dưới'}</button>
                        <button type="button" class="btn" id="prop-dup"><span class="material-symbols-outlined">content_copy</span>Nhân đôi</button>
                        <button type="button" class="btn btn-danger" id="prop-del"><span class="material-symbols-outlined">delete</span>Xoá box</button>
                    </div>
                    ${parent ? `<button type="button" class="btn" id="prop-detach" style="width:100%;margin-top:8px;"><span class="material-symbols-outlined">logout</span>Tách ra ngoài</button>` : ''}
                </div>
            `;

            // Layout tab switch
            inspector.querySelectorAll('[data-set-layout]').forEach((btn) => {
                btn.addEventListener('click', () => {
                    node.layout = btn.dataset.setLayout;
                    if (node.layout !== 'free') {
                        (node.children || []).forEach(ch => {
                            if (typeof ch.w === 'number') ch.w = ch.type === 'container' ? '100%' : 'auto';
                            if (typeof ch.h === 'number') ch.h = ch.type === 'product' ? '260px' : 'auto';
                        });
                    }
                    renderArtboard();
                    renderInspector();
                });
            });

            const bindNum = (id, key) => {
                document.getElementById(id)?.addEventListener('input', (e) => {
                    node[key] = Number(e.target.value) || 0;
                    if (!isFlow && ['x', 'y', 'w', 'h'].includes(key)) {
                        clampFreeNode(node);
                        e.target.value = node[key];
                    }
                    renderArtboard();
                });
            };
            ['x', 'y', 'w', 'h', 'radius', 'fontSize', 'gap', 'padding', 'opacity', 'borderWidth', 'gridCols', 'colSpan'].forEach(k => bindNum(`prop-${k}`, k));

            document.getElementById('prop-w-str')?.addEventListener('input', (e) => { node.w = e.target.value.trim() || 'auto'; renderArtboard(); });
            document.getElementById('prop-h-str')?.addEventListener('input', (e) => { node.h = e.target.value.trim() || 'auto'; renderArtboard(); });

            ['text', 'color', 'fontWeight', 'textAlign', 'bg', 'borderColor', 'shadow', 'flexDirection', 'justifyContent', 'alignItems', 'flexWrap', 'productId'].forEach((k) => {
                document.getElementById(`prop-${k}`)?.addEventListener('input', (e) => {
                    node[k] = e.target.value;
                    renderArtboard();
                });
            });

            document.getElementById('prop-toggle-lock')?.addEventListener('click', () => {
                node.locked = !node.locked;
                renderArtboard();
                renderInspector();
            });

            document.getElementById('prop-prev')?.addEventListener('click', () => {
                if (isFlow) {
                    const arr = parent.children;
                    const idx = arr.findIndex(c => c.id === node.id);
                    if (idx > 0) { [arr[idx - 1], arr[idx]] = [arr[idx], arr[idx - 1]]; }
                } else {
                    node.z = ++zCounter;
                }
                renderArtboard();
            });

            document.getElementById('prop-next')?.addEventListener('click', () => {
                if (isFlow) {
                    const arr = parent.children;
                    const idx = arr.findIndex(c => c.id === node.id);
                    if (idx >= 0 && idx < arr.length - 1) { [arr[idx + 1], arr[idx]] = [arr[idx], arr[idx + 1]]; }
                } else {
                    node.z = Math.max(1, (node.z || 1) - 1);
                }
                renderArtboard();
            });

            document.getElementById('prop-dup')?.addEventListener('click', () => {
                const copy = cloneNodeWithNewIds(node);
                if (!isFlow) {
                    copy.x = (Number(node.x) || 0) + 20;
                    copy.y = (Number(node.y) || 0) + 20;
                    copy.z = ++zCounter;
                }
                const targetList = parent ? parent.children : nodes;
                targetList.push(copy);
                if (!isFlow) clampFreeNode(copy);
                selectedId = copy.id;
                renderArtboard();
                renderInspector();
            });

            document.getElementById('prop-del')?.addEventListener('click', () => {
                removeNodeById(nodes, node.id);
                selectNode(null);
                renderArtboard();
            });

            document.getElementById('prop-detach')?.addEventListener('click', () => {
                const detached = removeNodeById(nodes, node.id);
                if (!detached) return;
                detached.x = 40; detached.y = 40;
                if (typeof detached.w !== 'number') detached.w = 240;
                if (typeof detached.h !== 'number') detached.h = detached.type === 'product' ? 300 : 120;
                detached.z = ++zCounter;
                nodes.push(detached);
                clampFreeNode(detached);
                selectedId = detached.id;
                renderArtboard();
                renderInspector();
                showToast('Đã tách phần tử ra ngoài canvas');
            });
        }

        // ============================================================
        // 5. DRAG, RESIZE (CLAMPED + FLOW HEIGHT) & NESTING DROP
        // ============================================================
        let action = null;

        artboard.addEventListener('mousedown', (e) => {
            const handle = e.target.closest('.f-handle');
            const nodeEl = e.target.closest('.f-node');

            if (handle) {
                e.stopPropagation();
                const node = findNodeById(nodes, handle.dataset.id);
                if (!node || node.locked) return;
                selectNode(node.id);
                const parent = findParentOfNode(nodes, node.id);
                const isFlow = parent && (parent.layout === 'flex' || parent.layout === 'grid');
                action = {
                    mode: isFlow ? 'resize-flow' : 'resize',
                    dir: handle.dataset.dir, node, el: nodeEl,
                    startX: e.clientX, startY: e.clientY,
                    origX: Number(node.x) || 0, origY: Number(node.y) || 0,
                    origW: Number(node.w) || nodeEl.offsetWidth || 200,
                    origH: nodeEl.offsetHeight || 120,
                };
                return;
            }

            if (nodeEl) {
                e.stopPropagation();
                const node = findNodeById(nodes, nodeEl.dataset.id);
                if (!node) return;
                selectNode(node.id);

                const parent = findParentOfNode(nodes, node.id);
                const isFlow = parent && (parent.layout === 'flex' || parent.layout === 'grid');
                if (isFlow || node.locked) return;

                action = {
                    mode: 'drag', node, el: nodeEl,
                    startX: e.clientX, startY: e.clientY,
                    origX: Number(node.x) || 0, origY: Number(node.y) || 0,
                };
                return;
            }

            selectNode(null);
        });

        function findDropContainer(draggedNode, draggedEl) {
            const rect = draggedEl.getBoundingClientRect();
            const cx = rect.left + rect.width / 2;
            const cy = rect.top + rect.height / 2;

            const containers = Array.from(artboard.querySelectorAll('.f-node[data-type="container"]'))
                .reverse();

            for (const cEl of containers) {
                const cId = cEl.dataset.id;
                if (cId === draggedNode.id) continue;
                const cNode = findNodeById(nodes, cId);
                if (!cNode || isDescendant(draggedNode, cId)) continue;
                const cr = cEl.getBoundingClientRect();
                if (cx >= cr.left && cx <= cr.right && cy >= cr.top && cy <= cr.bottom) {
                    return { node: cNode, el: cEl, rect: cr };
                }
            }
            return null;
        }

        window.addEventListener('mousemove', (e) => {
            if (!action) return;
            const dx = e.clientX - action.startX;
            const dy = e.clientY - action.startY;
            const { node, el } = action;
            const { maxW, maxH } = getBoundsForNode(node);

            if (action.mode === 'drag') {
                node.x = Math.round(Math.max(0, Math.min(action.origX + dx, maxW - (Number(node.w) || 0))));
                node.y = Math.round(Math.max(0, Math.min(action.origY + dy, maxH - (Number(node.h) || 0))));
                el.style.left = node.x + 'px';
                el.style.top = node.y + 'px';

                artboard.querySelectorAll('.is-drop-target').forEach(x => x.classList.remove('is-drop-target'));
                const drop = findDropContainer(node, el);
                if (drop) drop.el.classList.add('is-drop-target');
            } else if (action.mode === 'resize-flow') {
                const newH = Math.max(40, Math.round(action.origH + dy));
                node.h = newH + 'px';
                el.style.height = node.h;
            } else {
                const d = action.dir;
                let x = action.origX, y = action.origY, w = action.origW, h = action.origH;

                if (d.includes('e')) w = Math.max(40, Math.min(action.origW + dx, maxW - x));
                if (d.includes('s')) h = Math.max(28, Math.min(action.origH + dy, maxH - y));
                if (d.includes('w')) {
                    const newX = Math.max(0, Math.min(action.origX + dx, action.origX + action.origW - 40));
                    w = action.origW + (action.origX - newX);
                    x = newX;
                }
                if (d.includes('n')) {
                    const newY = Math.max(0, Math.min(action.origY + dy, action.origY + action.origH - 28));
                    h = action.origH + (action.origY - newY);
                    y = newY;
                }

                node.x = Math.round(x); node.y = Math.round(y);
                node.w = Math.round(w); node.h = Math.round(h);
                el.style.left = node.x + 'px';
                el.style.top = node.y + 'px';
                el.style.width = node.w + 'px';
                el.style.height = node.h + 'px';
            }
        });

        window.addEventListener('mouseup', () => {
            if (!action) return;
            const { mode, node, el } = action;
            action = null;

            artboard.querySelectorAll('.is-drop-target').forEach(x => x.classList.remove('is-drop-target'));

            if (mode === 'drag') {
                const currentParent = findParentOfNode(nodes, node.id);
                const drop = findDropContainer(node, el);
                if (drop && (!currentParent || currentParent.id !== drop.node.id)) {
                    const elRect = el.getBoundingClientRect();
                    removeNodeById(nodes, node.id);
                    if (drop.node.layout === 'free') {
                        node.x = Math.max(0, Math.round(elRect.left - drop.rect.left));
                        node.y = Math.max(0, Math.round(elRect.top - drop.rect.top));
                    } else {
                        node.w = node.type === 'container' ? '100%' : 'auto';
                        node.h = node.type === 'product' ? '260px' : 'auto';
                    }
                    drop.node.children.push(node);
                    if (drop.node.layout === 'free') clampFreeNode(node);
                    selectedId = node.id;
                    showToast(`Đã lồng vào Khung (${drop.node.layout})`);
                }
            }

            renderArtboard();
            renderInspector();
        });

        window.addEventListener('keydown', (e) => {
            if (!selectedId) return;
            if (['INPUT', 'TEXTAREA', 'SELECT'].includes(document.activeElement?.tagName)) return;
            if (e.key === 'Delete' || e.key === 'Backspace') {
                removeNodeById(nodes, selectedId);
                selectNode(null);
                renderArtboard();
            }
        });

        window.addEventListener('resize', renderArtboard);

        // ============================================================
        // 6. LEFT PANEL, TOPBAR & FULL-SCREEN DOCK ACTIONS
        // ============================================================
        function renderBstProducts() {
            bstCount.textContent = products.length;
            bstList.innerHTML = '';
            if (products.length === 0) {
                bstList.innerHTML = '<div class="empty-state" style="padding:14px 10px;"><span class="material-symbols-outlined">inventory_2</span>Chưa có sản phẩm trong BST.</div>';
                return;
            }
            products.forEach((p) => {
                const row = document.createElement('div');
                row.className = 'product-item';
                row.innerHTML = `
                    <img src="${escapeHtml(p.image)}" alt="${escapeHtml(p.name)}" />
                    <div style="min-width:0;flex:1;">
                        <div class="product-item-name">${escapeHtml(p.name)}</div>
                        <div class="product-item-price">${escapeHtml(p.price)}</div>
                    </div>
                    <span class="material-symbols-outlined product-item-add">add_circle</span>
                `;
                row.addEventListener('click', () => {
                    addNewNode({ id: uid(), type: 'product', productId: String(p.id), x: 40, y: 40, w: 220, h: 300, radius: 6, z: ++zCounter, colSpan: 1 });
                });
                bstList.appendChild(row);
            });
        }

        document.getElementById('add-heading').addEventListener('click', () => {
            addNewNode({ id: uid(), type: 'heading', text: 'Tiêu Đề Bộ Sưu Tập', fontSize: 36, fontWeight: '700', color: '#111111', textAlign: 'left', x: 40, y: 30, w: 460, h: 64, z: ++zCounter, colSpan: 1 });
        });
        document.getElementById('add-text').addEventListener('click', () => {
            addNewNode({ id: uid(), type: 'text', text: 'Nhập mô tả ngắn cho bộ sưu tập tại đây...', fontSize: 15, fontWeight: '400', color: '#52525b', textAlign: 'left', x: 40, y: 105, w: 380, h: 70, z: ++zCounter, colSpan: 1 });
        });
        document.getElementById('add-box').addEventListener('click', () => {
            addNewNode(normalizeNode({ id: uid(), type: 'container', layout: 'free', bg: '#f4f4f5', radius: 8, padding: 12, gap: 12, opacity: 100, borderWidth: 0, borderColor: '#d4d4d8', shadow: 'none', locked: false, children: [], x: 40, y: 40, w: 420, h: 280, z: ++zCounter }));
        });

        const imgInput = document.getElementById('upload-image-input');
        document.getElementById('add-image').addEventListener('click', () => imgInput.click());
        imgInput.addEventListener('change', async () => {
            const file = imgInput.files?.[0];
            if (!file) return;
            const fd = new FormData();
            fd.append('files[]', file);
            const res = await fetch(uploadUrl, {
                method: 'POST',
                headers: { 'X-CSRF-TOKEN': csrfToken, 'Accept': 'application/json' },
                body: fd
            });
            const data = await res.json();
            const url = data?.data?.[0];
            if (url) {
                addNewNode({ id: uid(), type: 'image', src: url, radius: 6, x: 40, y: 40, w: 320, h: 240, z: ++zCounter, colSpan: 1 });
            } else {
                showToast('Không tải được ảnh lên.');
            }
            imgInput.value = '';
        });

        document.getElementById('btn-toggle-grid').addEventListener('click', (e) => {
            artboard.classList.toggle('show-grid');
            e.currentTarget.classList.toggle('btn-active');
        });

        function toggleFullCanvas() {
            const isFull = workspaceEl.classList.toggle('is-full-canvas');
            if (!isFull) {
                workspaceEl.classList.remove('show-add-drawer', 'show-prop-drawer');
            }
            btnToggleFull.classList.toggle('btn-active', isFull);
            btnToggleFull.querySelector('span:last-child').textContent = isFull ? 'Hiện thanh công cụ' : 'Full màn';
            syncDockState();
            renderArtboard();
        }

        btnToggleFull.addEventListener('click', toggleFullCanvas);
        document.getElementById('dock-btn-exit').addEventListener('click', toggleFullCanvas);

        document.getElementById('dock-btn-add').addEventListener('click', () => {
            const open = workspaceEl.classList.toggle('show-add-drawer');
            if (open) workspaceEl.classList.remove('show-prop-drawer');
            syncDockState();
        });

        document.getElementById('dock-btn-prop').addEventListener('click', () => {
            const open = workspaceEl.classList.toggle('show-prop-drawer');
            if (open) workspaceEl.classList.remove('show-add-drawer');
            syncDockState();
        });

        // ============================================================
        // 7. RECURSIVE EXPORT HTML + RESPONSIVE CSS (FULL WIDTH)
        // ============================================================
        function exportNodeHtml(node, parent = null) {
            const { w: bw, h: bh } = getBoardSize();
            const pct = (val, total) => ((val / total) * 100).toFixed(3) + '%';
            const isFlow = parent && (parent.layout === 'flex' || parent.layout === 'grid');

            let posStyle = '';
            if (isFlow) {
                posStyle = `position:relative;width:${formatDim(node.w, 'auto')};height:${formatDim(node.h, 'auto')};min-width:0;min-height:0;`;
                if (parent.layout === 'grid' && Number(node.colSpan) > 1) {
                    posStyle += `grid-column:span ${Math.max(1, Math.min(6, Number(node.colSpan)))};`;
                }
            } else if (!parent) {
                posStyle = `position:absolute;left:${pct(Number(node.x) || 0, bw)};top:${pct(Number(node.y) || 0, bh)};width:${pct(Number(node.w) || 200, bw)};height:${pct(Number(node.h) || 120, bh)};z-index:${node.z || 1};`;
            } else {
                posStyle = `position:absolute;left:${Number(node.x) || 0}px;top:${Number(node.y) || 0}px;width:${Number(node.w) || 200}px;height:${Number(node.h) || 120}px;z-index:${node.z || 1};`;
            }

            if (node.type === 'container') {
                const cls = node.layout === 'grid' ? 'luxe-grid' : (node.layout === 'flex' ? 'luxe-flex' : 'luxe-free');
                const innerHtml = (node.children || []).map(ch => exportNodeHtml(ch, node)).join('\n');
                return `<div class="${cls}" style="${posStyle}${buildContainerInnerStyle(node)}">${innerHtml}</div>`;
            }
            if (node.type === 'product') {
                return `<div class="luxe-product-slot" style="${posStyle}"><div data-luxe-product="${escapeHtml(node.productId)}"></div></div>`;
            }
            if (node.type === 'image') {
                return `<div style="${posStyle}overflow:hidden;border-radius:${Number(node.radius || 0)}px;"><img src="${escapeHtml(node.src)}" alt="" style="width:100%;height:100%;object-fit:cover;display:block;" /></div>`;
            }
            const tag = node.type === 'heading' ? 'h2' : 'p';
            return `<${tag} style="${posStyle}margin:0;display:flex;align-items:center;font-size:${Number(node.fontSize || 16)}px;font-weight:${node.fontWeight || 400};color:${escapeHtml(node.color || '#111111')};text-align:${node.textAlign || 'left'};line-height:1.35;white-space:pre-wrap;">${escapeHtml(node.text || '')}</${tag}>`;
        }

        function exportHtml() {
            const { w: bw, h: bh } = getBoardSize();
            const inner = nodes
                .slice()
                .sort((a, b) => (a.z || 1) - (b.z || 1))
                .map(n => exportNodeHtml(n, null))
                .join('\n');

            return `<div class="luxe-canvas-wrap" style="position:relative;width:100%;aspect-ratio:${bw}/${bh};overflow:hidden;background:#fff;">\n${inner}\n</div>`;
        }

        function exportCss() {
            return `.luxe-product-slot > * { width: 100%; height: 100%; }
@media (max-width: 768px) {
  .luxe-grid { grid-template-columns: 1fr !important; }
  .luxe-flex { flex-wrap: wrap !important; }
}`;
        }

        document.getElementById('btn-save').addEventListener('click', async (e) => {
            const btn = e.currentTarget;
            const orig = btn.innerHTML;
            btn.disabled = true;
            btn.innerHTML = '<span class="material-symbols-outlined">hourglass_top</span><span>Đang lưu...</span>';

            try {
                const res = await fetch(saveUrl, {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken, 'Accept': 'application/json' },
                    body: JSON.stringify({
                        html: exportHtml(),
                        css: exportCss(),
                        project: JSON.stringify({ format: 'luxe-figma-v2', nodes })
                    })
                });
                const data = await res.json();
                showToast(res.ok ? (data.message || 'Đã lưu giao diện!') : (data.message || 'Lỗi khi lưu giao diện!'));
            } catch (err) {
                showToast('Lỗi kết nối khi lưu!');
            } finally {
                btn.disabled = false;
                btn.innerHTML = orig;
            }
        });

        // Attach Product Modal
        const addModal = document.getElementById('add-product-modal');
        const modalList = document.getElementById('modal-product-list');
        const modalSearch = document.getElementById('modal-product-search');

        function renderModalProducts(keyword = '') {
            const q = keyword.trim().toLowerCase();
            const existingIds = new Set(products.map(p => String(p.id)));
            const filtered = allProducts.filter(p => p.name.toLowerCase().includes(q));
            modalList.innerHTML = '';

            if (filtered.length === 0) {
                modalList.innerHTML = '<p style="text-align:center;color:#71717a;font-size:13px;padding:24px 0;">Không tìm thấy sản phẩm phù hợp.</p>';
                return;
            }

            filtered.forEach((p) => {
                const isAdded = existingIds.has(String(p.id));
                const row = document.createElement('div');
                row.style.cssText = 'display:flex;align-items:center;justify-content:space-between;gap:10px;padding:9px 0;border-bottom:1px solid #27272c;';
                row.innerHTML = `
                    <div style="display:flex;align-items:center;gap:10px;min-width:0;">
                        <img src="${escapeHtml(p.image)}" style="width:38px;height:46px;object-fit:cover;border-radius:6px;flex-shrink:0;border:1px solid #303038;" />
                        <div style="min-width:0;">
                            <div style="font-size:13px;font-weight:500;color:#f4f4f5;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">${escapeHtml(p.name)}</div>
                            <div style="font-size:11px;color:#9ca3af;">${escapeHtml(p.price)}</div>
                        </div>
                    </div>
                `;
                const btn = document.createElement('button');
                btn.type = 'button';
                btn.disabled = isAdded;
                btn.className = isAdded ? 'btn' : 'btn btn-primary';
                btn.innerHTML = isAdded
                    ? '<span class="material-symbols-outlined">check</span><span>Đã có</span>'
                    : '<span class="material-symbols-outlined">add</span><span>Thêm</span>';

                if (!isAdded) {
                    btn.addEventListener('click', async () => {
                        btn.disabled = true;
                        btn.innerHTML = '<span>Đang thêm...</span>';
                        const res = await fetch(attachUrl, {
                            method: 'POST',
                            headers: { 'X-CSRF-TOKEN': csrfToken, 'Accept': 'application/json' },
                            body: JSON.stringify({ product_id: Number(p.id) })
                        });
                        const data = await res.json();
                        if (res.ok && data.product) {
                            products.push(data.product);
                            renderBstProducts();
                            btn.className = 'btn';
                            btn.innerHTML = '<span class="material-symbols-outlined">check</span><span>Đã có</span>';
                            showToast(`Đã thêm "${data.product.name}" vào BST`);
                        } else {
                            btn.disabled = false;
                            btn.innerHTML = '<span class="material-symbols-outlined">add</span><span>Thêm</span>';
                        }
                    });
                }
                row.appendChild(btn);
                modalList.appendChild(row);
            });
        }

        document.getElementById('btn-open-add-product').addEventListener('click', () => {
            modalSearch.value = '';
            renderModalProducts();
            addModal.style.display = 'flex';
        });
        document.getElementById('btn-close-add-product').addEventListener('click', () => addModal.style.display = 'none');
        addModal.addEventListener('click', (e) => { if (e.target === addModal) addModal.style.display = 'none'; });
        modalSearch.addEventListener('input', () => renderModalProducts(modalSearch.value));

        // Load saved project (hỗ trợ cả v1 và v2)
        if (savedProjectRaw) {
            try {
                const parsed = JSON.parse(savedProjectRaw);
                if (parsed && (parsed.format === 'luxe-figma-v1' || parsed.format === 'luxe-figma-v2') && Array.isArray(parsed.nodes)) {
                    nodes = parsed.nodes.map(normalizeNode);
                    zCounter = nodes.reduce((m, n) => Math.max(m, Number(n.z || 1)), 1);
                }
            } catch (e) {}
        }

        renderBstProducts();
        renderArtboard();
        renderInspector();
    </script>
</body>
</html>
