<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Portal Berita SMA Cakrawala Nusantara')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg: #f7f8ff;
            --surface: #ffffff;
            --surface-soft: #f3f5ff;
            --line: #d7ddf7;
            --primary: #1737a3;
            --primary-dark: #0d2575;
            --text: #111827;
            --muted: #667085;
            --danger: #d92d20;
            --success: #12b76a;
            --shadow: 0 24px 48px rgba(15, 23, 42, 0.06);
            --radius-xl: 28px;
            --radius-lg: 22px;
            --radius-md: 16px;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: "Plus Jakarta Sans", "Segoe UI", sans-serif;
            color: var(--text);
            background:
                radial-gradient(circle at top left, rgba(76, 115, 245, 0.08), transparent 26%),
                linear-gradient(180deg, #fbfbff 0%, #f4f6ff 100%);
        }

        a {
            color: inherit;
            text-decoration: none;
        }

        img {
            max-width: 100%;
            display: block;
        }

        .admin-header {
            position: sticky;
            top: 0;
            z-index: 40;
            background: rgba(251, 251, 255, 0.92);
            backdrop-filter: blur(14px);
            border-bottom: 1px solid rgba(215, 221, 247, 0.95);
        }

        .admin-header__inner,
        .admin-footer__inner {
            width: min(1440px, calc(100% - 48px));
            margin: 0 auto;
        }

        .admin-header__inner {
            min-height: 100px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 22px;
        }

        .admin-brand {
            display: flex;
            align-items: center;
            gap: 16px;
            color: var(--primary);
            font-weight: 800;
            letter-spacing: -0.03em;
        }

        .admin-brand__name {
            font-size: 19px;
        }

        .admin-brand__title {
            font-size: 14px;
            color: var(--muted);
            margin-bottom: 4px;
        }

        .admin-header__nav {
            display: flex;
            align-items: center;
            gap: 30px;
            font-weight: 600;
            color: #344054;
        }

        .admin-header__nav a {
            position: relative;
            padding: 10px 0;
        }

        .admin-header__nav a.is-active::after,
        .admin-header__nav a:hover::after {
            content: "";
            position: absolute;
            left: 0;
            right: 0;
            bottom: -2px;
            height: 3px;
            border-radius: 999px;
            background: var(--primary);
        }

        .admin-avatar {
            width: 48px;
            height: 48px;
            border-radius: 18px;
            overflow: hidden;
            border: 2px solid rgba(23, 55, 163, 0.1);
            box-shadow: 0 12px 24px rgba(23, 55, 163, 0.12);
        }

        .admin-user {
            display: flex;
            align-items: center;
            gap: 14px;
            margin-left: auto;
        }

        .admin-user__meta {
            text-align: right;
        }

        .admin-user__meta strong {
            display: block;
            font-size: 15px;
        }

        .admin-user__meta span {
            display: block;
            margin-top: 4px;
            font-size: 13px;
            color: var(--muted);
        }

        .admin-shell {
            width: min(1440px, 100%);
            margin: 0 auto;
            min-height: calc(100vh - 101px);
            display: grid;
            grid-template-columns: 320px minmax(0, 1fr);
        }

        .admin-sidebar {
            border-right: 1px solid rgba(215, 221, 247, 0.95);
            background: rgba(243, 245, 255, 0.55);
            padding: 42px 22px;
        }

        .sidebar-title {
            margin: 0 0 30px;
            font-size: 22px;
            letter-spacing: -0.03em;
        }

        .sidebar-menu {
            display: grid;
            gap: 12px;
        }

        .sidebar-link {
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 18px 20px;
            border-radius: 18px;
            color: #27334e;
            font-weight: 600;
        }

        .sidebar-link.is-active {
            color: #ffffff;
            background: linear-gradient(135deg, #2948bb 0%, #1737a3 100%);
            box-shadow: 0 18px 30px rgba(23, 55, 163, 0.28);
        }

        .sidebar-link svg {
            flex: 0 0 auto;
        }

        .admin-main {
            padding: 42px 40px 56px;
        }

        .page-head {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 18px;
            margin-bottom: 28px;
        }

        .page-head h1 {
            margin: 0;
            font-size: clamp(34px, 4vw, 48px);
            letter-spacing: -0.05em;
        }

        .page-head p {
            margin: 10px 0 0;
            color: var(--muted);
            font-size: 18px;
        }

        .action-button,
        .button-primary,
        .button-secondary,
        .button-danger {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            border-radius: 14px;
            border: 1px solid transparent;
            padding: 14px 20px;
            font-family: inherit;
            font-size: 16px;
            font-weight: 700;
            cursor: pointer;
            transition: transform 0.2s ease, box-shadow 0.2s ease, background 0.2s ease;
        }

        .action-button,
        .button-primary {
            background: linear-gradient(135deg, #2343b5 0%, #14359f 100%);
            color: #ffffff;
            box-shadow: 0 18px 34px rgba(20, 53, 159, 0.22);
        }

        .button-secondary {
            background: #ffffff;
            border-color: var(--line);
            color: #304264;
        }

        .button-danger {
            background: rgba(217, 45, 32, 0.08);
            border-color: rgba(217, 45, 32, 0.16);
            color: var(--danger);
        }

        .action-button:hover,
        .button-primary:hover,
        .button-secondary:hover,
        .button-danger:hover {
            transform: translateY(-1px);
        }

        .panel {
            background: rgba(255, 255, 255, 0.95);
            border: 1px solid rgba(215, 221, 247, 0.95);
            border-radius: var(--radius-xl);
            box-shadow: var(--shadow);
        }

        .search-panel {
            padding: 20px;
            margin-bottom: 22px;
        }

        .search-row {
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 18px 20px;
            border-radius: 18px;
            border: 1px solid rgba(195, 204, 239, 0.9);
            background: #ffffff;
        }

        .search-row input,
        .field-input,
        .field-textarea,
        .field-file,
        .field-date {
            width: 100%;
            border: none;
            outline: none;
            background: transparent;
            font: inherit;
            color: var(--text);
        }

        .table-panel {
            overflow: hidden;
        }

        .admin-table {
            width: 100%;
            border-collapse: collapse;
        }

        .admin-table th,
        .admin-table td {
            padding: 22px 24px;
            border-bottom: 1px solid rgba(215, 221, 247, 0.95);
            vertical-align: middle;
            text-align: left;
        }

        .admin-table th {
            font-size: 14px;
            letter-spacing: 0.02em;
            background: rgba(243, 245, 255, 0.86);
            color: #344054;
        }

        .table-title {
            font-size: 17px;
            font-weight: 700;
            letter-spacing: -0.02em;
        }

        .table-subtitle {
            margin-top: 8px;
            color: var(--muted);
            font-size: 14px;
            line-height: 1.6;
        }

        .thumb {
            width: 90px;
            height: 72px;
            border-radius: 16px;
            object-fit: cover;
            background: linear-gradient(135deg, #e0e7ff, #f8fbff);
            border: 1px solid rgba(215, 221, 247, 0.9);
        }

        .badge {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 8px 14px;
            border-radius: 999px;
            font-size: 13px;
            font-weight: 700;
            white-space: nowrap;
        }

        .badge-primary {
            color: var(--primary);
            background: rgba(99, 120, 255, 0.16);
        }

        .badge-warm {
            color: #ad6400;
            background: rgba(255, 190, 92, 0.24);
        }

        .table-actions {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
        }

        .mini-button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 10px 12px;
            border-radius: 12px;
            border: 1px solid rgba(215, 221, 247, 0.9);
            background: #ffffff;
            color: #314566;
            cursor: pointer;
            font: inherit;
            font-weight: 700;
        }

        .mini-button.mini-danger {
            color: var(--danger);
            background: rgba(217, 45, 32, 0.06);
            border-color: rgba(217, 45, 32, 0.18);
        }

        .table-footer {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 18px;
            padding: 22px 24px;
            color: var(--muted);
        }

        .pager {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .alert {
            padding: 16px 18px;
            border-radius: 16px;
            margin-bottom: 18px;
            font-weight: 600;
        }

        .alert-success {
            color: #0f5132;
            background: rgba(18, 183, 106, 0.12);
            border: 1px solid rgba(18, 183, 106, 0.22);
        }

        .alert-danger {
            color: #7a271a;
            background: rgba(217, 45, 32, 0.1);
            border: 1px solid rgba(217, 45, 32, 0.18);
        }

        .form-panel {
            padding: 28px;
        }

        .form-grid {
            display: grid;
            grid-template-columns: 0.85fr 1.4fr;
            gap: 28px;
        }

        .field-group {
            margin-bottom: 24px;
        }

        .field-group label,
        .section-label {
            display: block;
            margin-bottom: 12px;
            font-size: 14px;
            font-weight: 700;
            letter-spacing: 0.02em;
            color: #24324c;
        }

        .field-box {
            border: 1px solid rgba(195, 204, 239, 0.95);
            border-radius: 16px;
            background: #ffffff;
            padding: 18px 20px;
        }

        .field-box.is-textarea {
            padding: 0;
            overflow: hidden;
        }

        .textarea-toolbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            padding: 16px 18px;
            background: rgba(243, 245, 255, 0.86);
            border-bottom: 1px solid rgba(215, 221, 247, 0.95);
            font-weight: 700;
            color: #263550;
        }

        .toolbar-icons {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .toolbar-button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 40px;
            height: 40px;
            border-radius: 12px;
            border: 1px solid rgba(215, 221, 247, 0.95);
            background: rgba(255, 255, 255, 0.92);
            color: #263550;
            cursor: pointer;
            font: inherit;
            font-weight: 700;
            transition: transform 0.2s ease, border-color 0.2s ease, background 0.2s ease;
        }

        .toolbar-button:hover {
            transform: translateY(-1px);
            border-color: rgba(23, 55, 163, 0.42);
            background: rgba(232, 238, 255, 0.92);
        }

        .field-textarea {
            min-height: 420px;
            resize: vertical;
            padding: 20px;
            line-height: 1.7;
        }

        .field-editor {
            min-height: 420px;
            padding: 20px;
            line-height: 1.7;
            color: var(--text);
            outline: none;
        }

        .field-editor:empty::before {
            content: attr(data-placeholder);
            color: #98a2b3;
        }

        .field-editor ul,
        .field-editor ol {
            padding-left: 22px;
        }

        .field-editor a {
            color: #2563eb;
            text-decoration: underline;
        }

        .upload-card {
            position: relative;
            min-height: 338px;
            border: 2px dashed rgba(153, 166, 214, 0.7);
            border-radius: 22px;
            overflow: hidden;
            background:
                linear-gradient(180deg, rgba(255, 255, 255, 0.7), rgba(237, 241, 255, 0.92)),
                radial-gradient(circle at top, rgba(90, 113, 255, 0.18), transparent 38%);
        }

        .upload-card input[type=file] {
            position: absolute;
            inset: 0;
            opacity: 0;
            cursor: pointer;
        }

        .upload-card__content {
            position: absolute;
            inset: 0;
            padding: 20px;
            display: grid;
            place-items: center;
            text-align: center;
            color: var(--primary);
            background:
                linear-gradient(180deg, rgba(255, 255, 255, 0.52), rgba(237, 241, 255, 0.84));
            z-index: 1;
        }

        .upload-preview {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
            z-index: 0;
        }

        .image-gallery {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(74px, 1fr));
            gap: 10px;
            margin-top: 14px;
        }

        .gallery-thumb {
            width: 100%;
            height: 74px;
            object-fit: cover;
            border-radius: 14px;
            border: 1px solid rgba(215, 221, 247, 0.95);
            background: #eef2ff;
        }

        .muted-note,
        .error-text {
            color: var(--muted);
            font-size: 14px;
            line-height: 1.6;
        }

        .error-text {
            color: var(--danger);
            margin-top: 8px;
        }

        .form-actions {
            margin-top: 30px;
            padding-top: 24px;
            border-top: 1px solid rgba(215, 221, 247, 0.95);
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
        }

        .editor-note {
            margin-top: 30px;
            padding: 28px;
        }

        .editor-note strong {
            display: block;
            margin-bottom: 10px;
            font-size: 17px;
        }

        .admin-footer {
            border-top: 1px solid rgba(215, 221, 247, 0.95);
            background: rgba(243, 245, 255, 0.68);
        }

        .admin-footer__inner {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 18px;
            padding: 26px 0 34px;
            color: #475467;
        }

        @media (max-width: 1180px) {
            .admin-shell {
                grid-template-columns: 1fr;
            }

            .admin-sidebar {
                border-right: none;
                border-bottom: 1px solid rgba(215, 221, 247, 0.95);
                padding-bottom: 24px;
            }

            .sidebar-menu {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .form-grid {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 820px) {
            .admin-header__inner,
            .admin-footer__inner {
                width: min(100% - 28px, 1440px);
            }

            .admin-header__inner,
            .page-head,
            .table-footer,
            .form-actions,
            .admin-footer__inner {
                flex-direction: column;
                align-items: flex-start;
            }

            .admin-header__nav {
                gap: 20px;
                overflow-x: auto;
                width: 100%;
            }

            .admin-main {
                padding: 28px 16px 42px;
            }

            .admin-table {
                min-width: 860px;
            }

            .table-panel {
                overflow-x: auto;
            }

            .sidebar-menu {
                grid-template-columns: 1fr;
            }
        }
    </style>
    @stack('styles')
</head>
<body>
    <header class="admin-header">
        <div class="admin-header__inner">
            <a href="{{ route('berita.index') }}" class="admin-brand">
                <span class="brand__mark" style="width:42px;height:42px;border-radius:14px;background:linear-gradient(135deg, rgba(23,55,163,0.16), rgba(23,55,163,0.03));display:grid;place-items:center;">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                        <path d="M3 8.5L12 3l9 5.5-9 5.5L3 8.5Z" stroke="#1737A3" stroke-width="1.8" stroke-linejoin="round"/>
                        <path d="M6 10.5V16l6 3.5 6-3.5v-5.5" stroke="#1737A3" stroke-width="1.8" stroke-linejoin="round"/>
                    </svg>
                </span>
                <span>
                    <div class="admin-brand__title">Portal Admin Resmi</div>
                    <div class="admin-brand__name">SMA Cakrawala Nusantara</div>
                </span>
            </a>

        </div>
    </header>

    <div class="admin-shell">
        <aside class="admin-sidebar">
            <h2 class="sidebar-title">Menu Admin</h2>
            <nav class="sidebar-menu">
                <a class="sidebar-link {{ request()->routeIs('berita.index') ? 'is-active' : '' }}" href="{{ route('berita.index') }}">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                        <path d="M4 5h16v14H4V5Z" stroke="currentColor" stroke-width="1.8" rx="2"/>
                        <path d="M4 9h16" stroke="currentColor" stroke-width="1.8"/>
                        <path d="M8 13h3M8 16h8" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
                    </svg>
                    <span>Kelola Berita</span>
                </a>
                <a class="sidebar-link {{ request()->routeIs('berita.create') || request()->routeIs('berita.edit') ? 'is-active' : '' }}" href="{{ route('berita.create') }}">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                        <path d="M12 4v16M4 12h16" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
                    </svg>
                    <span>Tulis Berita</span>
                </a>
                <a class="sidebar-link" href="{{ route('home') }}">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                        <path d="M4 10.5L12 4l8 6.5V20H4v-9.5Z" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/>
                        <path d="M9 20v-6h6v6" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/>
                    </svg>
                    <span>Lihat Website</span>
                </a>
                <form method="POST" action="{{ route('admin.logout') }}">
                    @csrf
                    <button type="submit" class="sidebar-link" style="width:100%;border:none;background:#fff;cursor:pointer;font:inherit;">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                            <path d="M10 17l-5-5m0 0 5-5m-5 5h12" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                            <path d="M14 5h3a2 2 0 0 1 2 2v10a2 2 0 0 1-2 2h-3" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
                        </svg>
                        <span>Keluar</span>
                    </button>
                </form>
            </nav>
        </aside>

        <main class="admin-main">
            @yield('content')
        </main>
    </div>

    <footer class="admin-footer">
        <div class="admin-footer__inner">
            <div>
                <strong>SMA Cakrawala Nusantara</strong><br>
                &copy; {{ date('Y') }} SMA Cakrawala Nusantara. Seluruh hak cipta dilindungi.
            </div>
            <div>Kebijakan Privasi &nbsp;&nbsp; Ketentuan Layanan &nbsp;&nbsp; Dukungan</div>
        </div>
    </footer>

    <script>
        document.querySelectorAll('[data-image-input]').forEach(function (input) {
            input.addEventListener('change', function (event) {
                var files = Array.from(event.target.files || []);
                var file = files[0];
                var previewTarget = document.querySelector(event.target.dataset.previewTarget);

                if (!previewTarget || !file) {
                    return;
                }

                var uploadCard = event.target.closest('.upload-card');
                var placeholder = uploadCard.querySelector('#upload-placeholder');
                var galleryTarget = document.querySelector(event.target.dataset.galleryTarget);
                var shouldAppendGallery = event.target.dataset.appendGallery === 'true';

                if (previewTarget.hidden) {
                    var reader = new FileReader();
                    reader.onload = function (loadEvent) {
                        previewTarget.src = loadEvent.target.result;
                        previewTarget.hidden = false;

                        if (placeholder) {
                            placeholder.hidden = true;
                        }
                    };

                    reader.readAsDataURL(file);
                } else if (placeholder) {
                    placeholder.hidden = true;
                }

                if (galleryTarget) {
                    if (!shouldAppendGallery) {
                        galleryTarget.innerHTML = '';
                    }

                    files.forEach(function (galleryFile, index) {
                        var galleryReader = new FileReader();

                        galleryReader.onload = function (galleryEvent) {
                            var thumb = document.createElement('img');
                            thumb.src = galleryEvent.target.result;
                            thumb.alt = (galleryTarget.children.length === 0 && index === 0) ? 'Gambar utama berita' : 'Gambar tambahan berita';
                            thumb.className = 'gallery-thumb';
                            galleryTarget.appendChild(thumb);
                        };

                        galleryReader.readAsDataURL(galleryFile);
                    });
                }
            });
        });

        document.querySelectorAll('.toolbar-button').forEach(function (button) {
            button.addEventListener('click', function () {
                var target = document.querySelector(button.dataset.target);

                if (!target) {
                    return;
                }

                target.focus();

                switch (button.dataset.format) {
                    case 'bold':
                        document.execCommand('bold');
                        break;
                    case 'italic':
                        document.execCommand('italic');
                        break;
                    case 'bullet':
                        document.execCommand('insertUnorderedList');
                        break;
                    case 'link':
                        var url = window.prompt('Masukkan tautan:', 'https://');

                        if (!url) {
                            target.focus();
                            return;
                        }

                        document.execCommand('createLink', false, url);
                        break;
                }
            });
        });

        document.querySelectorAll('form').forEach(function (form) {
            var editor = form.querySelector('.field-editor');
            var textarea = form.querySelector('textarea[name="informasi"]');

            if (!editor || !textarea) {
                return;
            }

            function syncEditorValue() {
                textarea.value = editor.innerHTML.trim();
            }

            editor.addEventListener('input', syncEditorValue);
            editor.addEventListener('blur', syncEditorValue);
            syncEditorValue();

            form.addEventListener('submit', function (event) {
                syncEditorValue();

                var plainText = editor.textContent.trim();

                if (!plainText) {
                    event.preventDefault();
                    editor.focus();
                    window.alert('Konten berita belum diisi.');
                }
            });
        });
    </script>
</body>
</html>
