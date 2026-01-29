<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sports POS - @yield('title')</title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>
        :root {
            --pos-bg: #fdfdfd;
            --pos-sidebar: #ffffff;
            --pos-accent: #1e293b; /* Dark Slate Gray */
            --pos-border: #f1f5f9;
            --pos-text: #334155;
            --glass-bg: rgba(255, 255, 255, 0.98);
        }

        body {
            font-family: 'Outfit', sans-serif;
            background-color: var(--pos-bg);
            min-height: 100vh;
            color: var(--pos-text);
        }

        .pos-container {
            display: flex;
            height: 100vh;
        }

        .pos-sidebar {
            width: 80px;
            background: var(--pos-sidebar);
            display: flex;
            flex-direction: column;
            align-items: center;
            padding-top: 20px;
            border-right: 1px solid var(--pos-border);
        }

        .sidebar-link {
            width: 50px;
            height: 50px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #94a3b8;
            border-radius: 14px;
            margin-bottom: 20px;
            text-decoration: none;
            transition: all 0.2s;
            cursor: pointer;
        }

        .sidebar-link:hover {
            color: var(--pos-accent);
            background: #f8fafc;
        }

        .sidebar-link.active {
            background: #f1f5f9;
            color: var(--pos-accent);
            border: 1px solid #e2e8f0;
        }

        .product-section {
            flex: 1;
            padding: 30px;
            overflow-y: auto;
            position: relative;
        }

        .no-scrollbar::-webkit-scrollbar {
            display: none;
        }

        .bg-success-soft { background-color: #f8fafc; color: #475569; border: 1px solid #f1f5f9; }
        .bg-danger-soft { background-color: #fffdfd; color: #991b1b; border: 1px solid #fee2e2; }
        .bg-primary-soft { background-color: #f8fafc; color: #475569; border: 1px solid #f1f5f9; }
        .text-accent { color: var(--pos-accent); }

        .cart-section {
            width: 400px;
            background: white;
            border-left: 1px solid var(--pos-border);
            display: flex;
            flex-direction: column;
            height: 100%;
        }

        @media (max-width: 991.98px) {
            body { overflow: auto; }
            .pos-container { flex-direction: column; height: auto; }
            .cart-section { width: 100%; border-left: none; border-top: 1px solid var(--pos-border); height: 600px; }
            .product-section { height: auto; min-height: 50vh; }
        }

        .category-pill {
            padding: 10px 20px;
            border-radius: 12px;
            background: white;
            color: #64748b;
            text-decoration: none;
            margin-right: 10px;
            font-weight: 500;
            transition: all 0.2s;
            border: 1px solid var(--pos-border);
            white-space: nowrap;
        }

        .category-pill.active, .category-pill:hover {
            background: var(--pos-accent);
            color: white;
            border-color: var(--pos-accent);
        }

        .product-card {
            background: white;
            border-radius: 14px;
            border: 1px solid var(--pos-border);
            transition: all 0.2s;
            cursor: pointer;
            overflow: hidden;
        }

        .product-card:hover {
            border-color: #cbd5e1;
            box-shadow: 0 4px 12px rgba(0,0,0,0.03);
        }

        .cart-header {
            padding: 25px;
            border-bottom: 1px solid var(--pos-border);
        }

        .cart-items {
            flex: 1;
            padding: 20px;
            overflow-y: auto;
        }

        .cart-footer {
            padding: 25px;
            background: #fafafa;
            border-top: 1px solid var(--pos-border);
        }

        .btn-checkout {
            background: var(--pos-accent);
            color: white;
            width: 100%;
            padding: 14px;
            border-radius: 10px;
            font-weight: 600;
            border: none;
            font-size: 1rem;
            transition: opacity 0.2s;
        }

        .btn-checkout:hover {
            opacity: 0.9;
        }

        .cart-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 12px;
            padding: 12px;
            background: #ffffff;
            border: 1px solid #f1f5f9;
            border-radius: 10px;
        }

        /* Print Styles */
        @media print {
            body * { visibility: hidden; }
            #receiptModal, #receiptModal * { visibility: visible; }
            #receiptModal { position: absolute; left: 0; top: 0; width: 100%; }
            .modal-content { border: none !important; box-shadow: none !important; }
            .modal-footer, .btn-close { display: none !important; }
        }
    </style>
    </style>
</head>
<body>
    @yield('content')
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    @yield('scripts')
</body>
</html>
