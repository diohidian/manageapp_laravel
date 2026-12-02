<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#f5f7fb">
    <title>@yield('title', 'Toko Online') - Toko Online</title>
    <style>
        :root {
            color-scheme: light;
            --color-primary: #0d6efd;
            --color-primary-dark: #0a58ca;
            --color-text: #1f2937;
            --color-muted: #64748b;
            --color-border: #e2e8f0;
            --color-surface: #ffffff;
            --color-background: #f5f7fb;
            --color-danger: #dc3545;
            font-family: Inter, ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
        }

        * {
            box-sizing: border-box;
        }

        body {
            min-width: 320px;
            min-height: 100vh;
            margin: 0;
            color: var(--color-text);
            background: var(--color-background);
            font-size: 15px;
            line-height: 1.6;
        }

        a {
            color: var(--color-primary);
            text-decoration: none;
        }

        a:hover {
            color: var(--color-primary-dark);
        }

        .site-header {
            background: var(--color-surface);
            border-bottom: 1px solid var(--color-border);
        }

        .nav-content,
        .page-shell,
        .footer-content {
            width: min(1120px, calc(100% - 40px));
            margin: 0 auto;
        }

        .nav-content {
            display: flex;
            min-height: 68px;
            align-items: center;
            justify-content: space-between;
        }

        .brand {
            display: inline-flex;
            align-items: center;
            gap: 11px;
            color: var(--color-text);
            font-size: 16px;
            font-weight: 750;
            letter-spacing: -0.02em;
        }

        .brand-mark {
            display: grid;
            width: 36px;
            height: 36px;
            place-items: center;
            border-radius: 11px;
            color: #fff;
            background: var(--color-primary);
            font-size: 17px;
        }

        .nav-link {
            color: var(--color-muted);
            font-weight: 600;
        }

        .nav-link:hover {
            color: var(--color-primary);
        }

        .nav-links {
            display: flex;
            align-items: center;
            gap: 24px;
        }

        .page-shell {
            min-height: calc(100vh - 128px);
            padding: 44px 0 64px;
        }

        .page-heading {
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            gap: 24px;
            margin-bottom: 28px;
        }

        .eyebrow {
            margin: 0 0 6px;
            color: var(--color-primary);
            font-size: 12px;
            font-weight: 750;
            letter-spacing: 0.1em;
            text-transform: uppercase;
        }

        h1,
        h2,
        p {
            margin-top: 0;
        }

        h1 {
            margin-bottom: 7px;
            font-size: clamp(26px, 4vw, 34px);
            letter-spacing: -0.04em;
            line-height: 1.2;
        }

        h2 {
            margin-bottom: 4px;
            font-size: 18px;
            letter-spacing: -0.02em;
        }

        .muted,
        .page-description {
            color: var(--color-muted);
        }

        .page-description {
            margin-bottom: 0;
        }

        .panel {
            overflow: hidden;
            border: 1px solid var(--color-border);
            border-radius: 16px;
            background: var(--color-surface);
            box-shadow: 0 8px 24px rgba(15, 23, 42, 0.04);
        }

        .panel + .panel {
            margin-top: 20px;
        }

        .panel-heading {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            padding: 21px 24px;
            border-bottom: 1px solid var(--color-border);
        }

        .store-details {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 20px;
            padding: 20px 24px;
        }

        .store-details span,
        .detail-label {
            display: block;
            margin-bottom: 4px;
            color: var(--color-muted);
            font-size: 12px;
            font-weight: 650;
            letter-spacing: 0.04em;
            text-transform: uppercase;
        }

        .store-details strong {
            font-size: 14px;
            font-weight: 650;
        }

        .button {
            display: inline-flex;
            min-height: 40px;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 9px 15px;
            border: 1px solid transparent;
            border-radius: 9px;
            color: #fff;
            background: var(--color-primary);
            cursor: pointer;
            font: inherit;
            font-size: 14px;
            font-weight: 650;
            transition: background-color 140ms ease, border-color 140ms ease, transform 140ms ease;
        }

        .button:hover {
            color: #fff;
            background: var(--color-primary-dark);
        }

        .button:active {
            transform: translateY(1px);
        }

        .button-secondary {
            border-color: var(--color-border);
            color: var(--color-text);
            background: #fff;
        }

        .button-secondary:hover {
            border-color: #cbd5e1;
            color: var(--color-text);
            background: #f8fafc;
        }

        .button-danger {
            color: var(--color-danger);
            background: #fff;
            border-color: #f1c5cb;
        }

        .button-danger:hover {
            color: #fff;
            background: var(--color-danger);
            border-color: var(--color-danger);
        }

        .button-small {
            min-height: 34px;
            padding: 6px 10px;
            font-size: 13px;
        }

        .table-wrap {
            overflow-x: auto;
        }

        .product-table {
            width: 100%;
            border-collapse: collapse;
            text-align: left;
        }

        .product-table th,
        .product-table td {
            padding: 15px 20px;
            border-bottom: 1px solid #edf1f6;
            vertical-align: middle;
        }

        .product-table th {
            color: var(--color-muted);
            background: #f8fafc;
            font-size: 11px;
            font-weight: 750;
            letter-spacing: 0.07em;
            text-transform: uppercase;
            white-space: nowrap;
        }

        .product-table tbody tr:last-child td {
            border-bottom: 0;
        }

        .product-name {
            color: var(--color-text);
            font-weight: 700;
        }

        .product-description {
            max-width: 310px;
            color: var(--color-muted);
        }

        .price {
            font-weight: 700;
            white-space: nowrap;
        }

        .actions {
            display: flex;
            align-items: center;
            gap: 7px;
            white-space: nowrap;
        }

        .inline-form {
            display: inline;
            margin: 0;
        }

        .empty-state {
            padding: 42px 24px;
            color: var(--color-muted);
            text-align: center;
        }

        .empty-state strong {
            display: block;
            margin-bottom: 5px;
            color: var(--color-text);
            font-size: 16px;
        }

        .form-panel {
            max-width: 700px;
            margin: 0 auto;
        }

        .form-body {
            padding: 24px;
        }

        .form-group {
            margin-bottom: 19px;
        }

        .form-label {
            display: block;
            margin-bottom: 7px;
            font-size: 14px;
            font-weight: 650;
        }

        .form-control {
            display: block;
            width: 100%;
            min-height: 44px;
            padding: 10px 12px;
            border: 1px solid #cbd5e1;
            border-radius: 9px;
            outline: none;
            color: var(--color-text);
            background: #fff;
            font: inherit;
            transition: border-color 140ms ease, box-shadow 140ms ease;
        }

        textarea.form-control {
            min-height: 120px;
            resize: vertical;
        }

        .form-control:focus {
            border-color: var(--color-primary);
            box-shadow: 0 0 0 3px rgba(13, 110, 253, 0.13);
        }

        .form-control.is-invalid {
            border-color: var(--color-danger);
        }

        .form-error {
            margin: 6px 0 0;
            color: var(--color-danger);
            font-size: 13px;
        }

        .form-actions {
            display: flex;
            align-items: center;
            gap: 10px;
            padding-top: 4px;
        }

        .product-toolbar {
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            gap: 12px;
            padding: 18px 24px;
            border-bottom: 1px solid var(--color-border);
            background: #fbfcfe;
        }

        .search-form {
            width: min(520px, 100%);
        }

        .search-label {
            display: block;
            margin-bottom: 7px;
            color: var(--color-text);
            font-size: 13px;
            font-weight: 700;
        }

        .search-control {
            display: flex;
            align-items: center;
            min-height: 44px;
            overflow: hidden;
            border: 1px solid #cbd5e1;
            border-radius: 10px;
            background: #fff;
            transition: border-color 140ms ease, box-shadow 140ms ease;
        }

        .search-control:focus-within {
            border-color: var(--color-primary);
            box-shadow: 0 0 0 3px rgba(13, 110, 253, 0.13);
        }

        .search-icon {
            display: grid;
            margin-left: 13px;
            color: #94a3b8;
            place-items: center;
        }

        .search-input {
            min-width: 0;
            flex: 1;
            height: 42px;
            padding: 8px 10px;
            border: 0;
            outline: 0;
            color: var(--color-text);
            background: transparent;
            font: inherit;
        }

        .search-input::placeholder {
            color: #94a3b8;
        }

        .search-button {
            align-self: stretch;
            min-width: 78px;
            margin: 4px;
            border: 0;
            border-radius: 7px;
            color: #fff;
            background: var(--color-primary);
            cursor: pointer;
            font: inherit;
            font-size: 14px;
            font-weight: 700;
            transition: background-color 140ms ease;
        }

        .search-button:hover {
            background: var(--color-primary-dark);
        }

        .search-reset {
            display: inline-flex;
            min-height: 44px;
            align-items: center;
            padding: 8px 13px;
            border: 1px solid var(--color-border);
            border-radius: 9px;
            color: var(--color-muted);
            background: #fff;
            font-size: 14px;
            font-weight: 700;
        }

        .search-reset:hover {
            border-color: #cbd5e1;
            color: var(--color-text);
            background: #f8fafc;
        }

        .alert {
            margin-bottom: 20px;
            padding: 13px 16px;
            border: 1px solid #badbcc;
            border-radius: 10px;
            color: #0f5132;
            background: #d1e7dd;
        }

        .detail-content {
            display: grid;
            gap: 22px;
            padding: 24px;
        }

        .detail-value {
            margin-bottom: 0;
            overflow-wrap: anywhere;
            font-size: 16px;
        }

        .detail-price {
            color: var(--color-primary-dark);
            font-size: 23px;
            font-weight: 750;
        }

        .site-footer {
            border-top: 1px solid var(--color-border);
            color: var(--color-muted);
            background: var(--color-surface);
            font-size: 13px;
        }

        .footer-content {
            padding: 17px 0;
        }

        :focus-visible {
            outline: 3px solid rgba(13, 110, 253, 0.35);
            outline-offset: 2px;
        }

        @media (max-width: 700px) {
            .nav-content,
            .page-shell,
            .footer-content {
                width: min(100% - 28px, 1120px);
            }

            .page-shell {
                padding-top: 30px;
            }

            .page-heading {
                align-items: flex-start;
                flex-direction: column;
            }

            .store-details {
                grid-template-columns: 1fr;
                gap: 14px;
                padding: 18px;
            }

            .panel-heading {
                align-items: flex-start;
                padding: 18px;
            }

            .product-toolbar {
                align-items: stretch;
                flex-direction: column;
                padding: 16px 18px;
            }

            .search-form {
                width: 100%;
            }

            .search-reset {
                align-self: flex-start;
            }

            .product-table th,
            .product-table td {
                padding: 12px 14px;
            }

            .form-body,
            .detail-content {
                padding: 19px;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            *,
            *::before,
            *::after {
                scroll-behavior: auto !important;
                transition-duration: 0.01ms !important;
            }
        }
    </style>
</head>

<body>
    <header class="site-header">
        <div class="nav-content">
            <a class="brand" href="/">
                <span class="brand-mark" aria-hidden="true">T</span>
                <span>Toko Online</span>
            </a>
            <nav class="nav-links" aria-label="Navigasi utama">
                <a class="nav-link" href="/kategori">Kategori</a>
                <a class="nav-link" href="/">Daftar Produk</a>
            </nav>
        </div>
    </header>

    <main class="page-shell">
        @yield('content')
    </main>

    <footer class="site-footer">
        <div class="footer-content">Toko Online</div>
    </footer>
</body>

</html>
