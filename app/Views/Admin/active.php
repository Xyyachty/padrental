<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tenants - Pad Rental Management (Admin)</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
            
        :root {
            --primary: #003A6B;
            --primary-dark: #1B5886;
            --secondary: #3776A1;
            --accent: #5293BB;
            --success: #10b981;
            --warning: #f59e0b;
            --danger: #ef4444;
            --dark: #1e293b;
            --light: #f8fafc;
            --sidebar-bg: #003A6B;
            --sidebar-hover: rgba(55, 118, 161, 0.1);
            --card-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
            --transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }
        
        body {
            background: linear-gradient(135deg, #f8fafc 0%, #E8F4F8 100%);
            color: #334155;
            line-height: 1.6;
            min-height: 100vh;
            width: 100%;
            overflow-x: hidden;
        }
        
        /* Full-width container */
        .page-wrapper {
            width: 100%;
            display: flex;
            min-height: 100vh;
        }
        
                /* Sidebar Styles */
        .sidebar-item {
            display: flex;
            align-items: center;
            padding: 13px 18px;
            color: rgba(255,255,255,0.72);
            text-decoration: none;
            transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
            gap: 13px;
            font-size: 0.9rem;
            border-radius: 10px;
            margin: 2px 10px;
            position: relative;
            overflow: hidden;
        }
        .sidebar-item::before {
            content: '';
            position: absolute;
            inset: 0;
            border-radius: 10px;
            background: rgba(255,255,255,0.09);
            opacity: 0;
            transition: opacity 0.25s;
            pointer-events: none;
        }
        .sidebar-item:hover {
            color: white;
        }
        .sidebar-item:hover::before {
            opacity: 1;
        }
        .sidebar-item.active {
            background: rgba(255,255,255,0.16);
            color: white;
            font-weight: 600;
            box-shadow: 0 2px 10px rgba(0,0,0,0.12), inset 0 0 0 1px rgba(255,255,255,0.1);
        }
        .sidebar-item.active::before {
            opacity: 0 !important;
        }
        .sidebar-item.active::after {
            content: '';
            position: absolute;
            right: 0;
            top: 18%;
            width: 3px;
            height: 64%;
            background: rgba(255,255,255,0.75);
            border-radius: 3px 0 0 3px;
        }
                /* Main Content Styles */
        .main-content {
            flex: 1;
            display: flex;
            flex-direction: column;
            background-color: transparent;
            min-width: 0;
        }
        
        header {
            background-color: white;
            padding: 1.5rem 2rem;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
            position: sticky;
            top: 0;
            z-index: 100;
        }
        
        .header-content {
            display: flex;
            justify-content: space-between;
            align-items: center;
            max-width: 100%;
        }
        
        .header-title {
            font-size: 1.8rem;
            font-weight: 700;
            background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        
        .header-actions {
            display: flex;
            gap: 10px;
        }
        
        .header-btn {
            width: 42px;
            height: 42px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            background-color: #f1f5f9;
            color: #64748b;
            border: none;
            cursor: pointer;
            transition: var(--transition);
        }
        
        .header-btn:hover {
            background-color: #e2e8f0;
            color: var(--primary);
        }

        .dropdown-menu {
            display: none;
            position: absolute;
            right: 0;
            top: 100%;
            margin-top: 0.5rem;
            min-width: 210px;
            z-index: 1000;
            background: #fff;
            border-radius: 0.5rem;
            border: 1px solid #f1f5f9;
            box-shadow: 0 12px 28px rgba(15, 23, 42, 0.12);
        }

        .dropdown-menu.show {
            display: block;
        }
        
        .container {
            padding: 2rem;
            flex: 1;
            width: 100%;
        }
        
        .action-btn {
            padding: 10px 18px;
            background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
            color: white;
            border: none;
            border-radius: 10px;
            cursor: pointer;
            font-size: 0.95rem;
            font-weight: 600;
            transition: var(--transition);
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }
        
        .action-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0, 58, 107, 0.3);
        }
        
        .action-btn.success {
            background: linear-gradient(135deg, var(--success) 0%, #059669 100%);
        }
        
        .action-btn.success:hover {
            box-shadow: 0 5px 15px rgba(16, 185, 129, 0.3);
        }
        
        .action-btn.secondary {
            background: linear-gradient(135deg, #64748b 0%, #475569 100%);
        }
        
        .action-btn.secondary:hover {
            box-shadow: 0 5px 15px rgba(100, 116, 139, 0.3);
        }
        
        .action-btn.small {
            padding: 6px 12px;
            font-size: 0.85rem;
        }
        
        .action-btn-view {
            position: relative;
            z-index: 10;
            pointer-events: auto;
            cursor: pointer !important;
        }
        
        .action-btn-info {
            position: relative;
            z-index: 10;
            pointer-events: auto;
            cursor: pointer !important;
        }
        
        /* Tab Styles */
        .tab-navigation {
            display: flex;
            gap: 10px;
            margin-bottom: 1.5rem;
            border-bottom: 1px solid #e2e8f0;
            padding-bottom: 0;
        }
        
        .tab-btn {
            padding: 12px 20px;
            background: none;
            color: #64748b;
            border: none;
            border-radius: 10px 10px 0 0;
            cursor: pointer;
            font-size: 0.95rem;
            font-weight: 500;
            transition: var(--transition);
            position: relative;
        }
        
        .tab-btn::after {
            content: '';
            position: absolute;
            bottom: -1px;
            left: 0;
            width: 100%;
            height: 3px;
            background: var(--primary);
            transform: scaleX(0);
            transition: transform 0.3s;
        }
        
        .tab-btn.active {
            color: var(--primary);
            background-color: rgba(0, 58, 107, 0.05);
        }
        
        .tab-btn.active::after {
            transform: scaleX(1);
        }
        
        .tab-content {
            display: none;
        }
        
        .tab-content.active {
            display: block;
            animation: fadeIn 0.3s ease-out;
        }
        
        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }
        
        /* Table Styles */
        .table-container {
            background: white;
            border-radius: 16px;
            box-shadow: var(--card-shadow);
            overflow: hidden;
            margin-top: 1.5rem;
        }
        
        .table-header {
            padding: 1.5rem 2rem;
            border-bottom: 1px solid #f1f5f9;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .table-title {
            font-size: 1.2rem;
            font-weight: 700;
            color: #1e293b;
        }
        
        .table-actions {
            display: flex;
            gap: 10px;
            align-items: center;
        }
        
        .btn-refresh {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 8px 16px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            border-radius: 10px;
            cursor: pointer;
            font-size: 0.9rem;
            font-weight: 600;
            transition: all 0.3s ease;
            box-shadow: 0 2px 8px rgba(102, 126, 234, 0.3);
        }
        
        .btn-refresh:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(102, 126, 234, 0.4);
        }
        
        .btn-refresh:active {
            transform: translateY(0);
        }
        
        .btn-refresh:disabled {
            opacity: 0.6;
            cursor: not-allowed;
            transform: none;
        }
        
        .btn-refresh i {
            font-size: 1rem;
        }
        
        /* Auto-refresh toggle switch */
        .auto-refresh-toggle {
            display: flex;
            align-items: center;
            gap: 8px;
            cursor: pointer;
            user-select: none;
        }
        
        .auto-refresh-toggle input[type="checkbox"] {
            display: none;
        }
        
        .toggle-slider {
            position: relative;
            width: 44px;
            height: 24px;
            background: #cbd5e1;
            border-radius: 24px;
            transition: all 0.3s ease;
        }
        
        .toggle-slider::before {
            content: '';
            position: absolute;
            width: 18px;
            height: 18px;
            border-radius: 50%;
            background: white;
            top: 3px;
            left: 3px;
            transition: all 0.3s ease;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.2);
        }
        
        .auto-refresh-toggle input:checked + .toggle-slider {
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
        }
        
        .auto-refresh-toggle input:checked + .toggle-slider::before {
            transform: translateX(20px);
        }
        
        .toggle-label {
            font-size: 0.9rem;
            font-weight: 600;
            color: #475569;
        }
        
        /* Pulse animation for auto-refresh indicator */
        @keyframes pulse {
            0%, 100% {
                opacity: 1;
            }
            50% {
                opacity: 0.5;
            }
        }
        
        .search-box {
            position: relative;
        }
        
        .search-box input {
            padding: 8px 15px 8px 40px;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            width: 250px;
            font-size: 0.9rem;
            transition: var(--transition);
        }
        
        .search-box input:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(0, 58, 107, 0.1);
        }
        
        .search-box i {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #64748b;
        }
        
        .data-table {
            width: 100%;
            border-collapse: collapse;
        }
        
        .data-table th {
            padding: 1rem 1.5rem;
            text-align: left;
            font-weight: 600;
            color: #475569;
            background-color: #f8fafc;
            border-bottom: 1px solid #e2e8f0;
        }
        
        .data-table td {
            padding: 1rem 1.5rem;
            border-bottom: 1px solid #f1f5f9;
            color: #334155;
        }
        
        .data-table tr:last-child td {
            border-bottom: none;
        }
        
        .data-table tr:hover td {
            background-color: #f8fafc;
        }
        
        .status {
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 500;
            display: inline-block;
        }
        
        .status.active {
            background-color: rgba(16, 185, 129, 0.1);
            color: var(--success);
        }
        
        .status.inactive {
            background-color: rgba(239, 68, 68, 0.1);
            color: var(--danger);
        }
        
        .status.pending {
            background-color: rgba(245, 158, 11, 0.1);
            color: var(--warning);
        }
        
        .action-buttons {
            display: flex;
            gap: 8px;
        }
        
        /* Pagination Styles */
        .pagination {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 1rem 1.5rem;
            border-top: 1px solid #e2e8f0;
        }
        
        .pagination-info {
            color: #64748b;
            font-size: 0.9rem;
        }
        
        .pagination-controls {
            display: flex;
            gap: 0.5rem;
        }
        
        .pagination-btn {
            padding: 0.5rem 0.75rem;
            background-color: white;
            border: 1px solid #e2e8f0;
            border-radius: 6px;
            color: #64748b;
            cursor: pointer;
            transition: var(--transition);
            font-size: 0.9rem;
        }
        
        .pagination-btn:hover:not(:disabled) {
            background-color: #f1f5f9;
            color: var(--primary);
        }
        
        .pagination-btn.active {
            background-color: var(--primary);
            color: white;
            border-color: var(--primary);
        }
        
        .pagination-btn:disabled {
            opacity: 0.5;
            cursor: not-allowed;
        }
        
        .items-per-page {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            color: #64748b;
            font-size: 0.9rem;
        }
        
        .items-per-page select {
            padding: 0.25rem 0.5rem;
            border: 1px solid #e2e8f0;
            border-radius: 4px;
            background-color: white;
        }
        
        /* Modal Styles */
        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0,0,0,0.5);
            backdrop-filter: blur(5px);
            z-index: 1000;
            justify-content: center;
            align-items: center;
            pointer-events: none;
        }
        
        .modal.show {
            display: flex !important;
            pointer-events: none;
        }
        
        .modal-content {
            background-color: white;
            border-radius: 16px;
            width: 90%;
            max-width: 800px;
            max-height: 90vh;
            overflow-y: auto;
            box-shadow: 0 20px 50px rgba(0,0,0,0.2);
            animation: modalSlideIn 0.3s ease-out;
            position: relative;
            z-index: 10000;
            pointer-events: all !important;
        }
        
        @keyframes modalSlideIn {
            from {
                transform: translateY(-50px);
                opacity: 0;
            }
            to {
                transform: translateY(0);
                opacity: 1;
            }
        }
        
        .modal-header {
            padding: 1.5rem 2rem;
            border-bottom: 1px solid #f1f5f9;
            display: flex;
            justify-content: space-between;
            align-items: center;
            background-color: #f8fafc;
            border-radius: 16px 16px 0 0;
            position: relative;
            z-index: 1002;
        }
        
        .modal-title {
            font-size: 1.3rem;
            font-weight: 700;
            color: #1e293b;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .close-modal {
            background: none;
            border: none;
            font-size: 1.5rem;
            cursor: pointer !important;
            color: #64748b;
            width: 36px;
            height: 36px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: var(--transition);
            position: relative;
            z-index: 1003;
            pointer-events: auto !important;
        }
        
        .close-modal:hover {
            background-color: #f1f5f9;
            color: var(--danger);
        }
        
        .modal-body {
            padding: 2rem;
            position: relative;
            z-index: 1002;
            pointer-events: auto;
        }
        
        .details-table {
            width: 100%;
            border-collapse: collapse;
        }
        
        .details-table th {
            padding: 1rem 1.5rem;
            text-align: left;
            font-weight: 600;
            color: #475569;
            background-color: #f8fafc;
            border-bottom: 1px solid #e2e8f0;
            width: 25%;
        }
        
        .details-table td {
            padding: 1rem 1.5rem;
            border-bottom: 1px solid #f1f5f9;
            color: #334155;
            width: 25%;
        }
        
        .details-table tr:last-child td {
            border-bottom: none;
        }
        
        .form-group {
            margin-bottom: 1.5rem;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #374151;
            font-size: 0.95rem;
        }
        
        .form-group input, .form-group select {
            width: 100%;
            padding: 10px 15px;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            font-size: 1rem;
            transition: var(--transition);
        }
        
        .form-group input:focus, .form-group select:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(0, 58, 107, 0.1);
        }
        
        .form-row {
            display: flex;
            gap: 1.5rem;
        }
        
        .form-row .form-group {
            flex: 1;
        }
        
        .modal-footer {
            padding: 1.5rem 2rem;
            border-top: 1px solid #f1f5f9;
            display: flex;
            justify-content: flex-end;
            gap: 10px;
        }

        .tenant-landscape-modal {
            --tenant-palette-1: #0f3c69;
            --tenant-palette-2: #2b77b5;
            --tenant-palette-3: #d9e5f2;
            --tenant-palette-4: #ffffff;
            width: min(1120px, 95vw);
            max-width: 1120px;
            overflow: hidden;
        }

        .tenant-landscape-modal .modal-body {
            padding: 0;
        }

        .tenant-landscape-shell {
            display: grid;
            grid-template-columns: 320px minmax(0, 1fr);
            min-height: 560px;
        }

        .tenant-summary-panel {
            background: linear-gradient(165deg, var(--tenant-palette-1) 0%, var(--tenant-palette-2) 100%);
            color: var(--tenant-palette-3);
            padding: 1.8rem 1.5rem;
            display: flex;
            flex-direction: column;
            gap: 1.25rem;
        }

        .tenant-avatar {
            width: 62px;
            height: 62px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.14);
            border: 1px solid rgba(255, 255, 255, 0.22);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
        }

        .tenant-summary-name {
            margin: 0;
            color: var(--tenant-palette-4);
            font-size: 1.45rem;
            line-height: 1.25;
            font-weight: 700;
            word-break: break-word;
        }

        .tenant-summary-id {
            font-size: 0.88rem;
            color: var(--tenant-palette-3);
        }

        .tenant-summary-card {
            background: rgba(255, 255, 255, 0.11);
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 12px;
            padding: 0.9rem;
        }

        .tenant-summary-card h5 {
            margin: 0 0 0.65rem;
            font-size: 0.78rem;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            color: var(--tenant-palette-3);
            font-weight: 700;
        }

        .tenant-summary-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 0.7rem;
            margin-bottom: 0.45rem;
            font-size: 0.9rem;
        }

        .tenant-summary-row:last-child {
            margin-bottom: 0;
        }

        .tenant-summary-value {
            font-weight: 600;
            color: var(--tenant-palette-4);
            text-align: right;
        }

        .tenant-content-panel {
            padding: 1.5rem;
            overflow-y: auto;
            max-height: calc(90vh - 86px);
            display: grid;
            gap: 1rem;
            align-content: start;
            background: var(--tenant-palette-3);
        }

        .tenant-section-card {
            background: var(--tenant-palette-4);
            border: 1px solid var(--tenant-palette-3);
            border-radius: 12px;
            padding: 1rem 1.1rem;
        }

        .tenant-section-title {
            margin: 0 0 0.8rem;
            color: var(--tenant-palette-1);
            font-size: 0.98rem;
            font-weight: 700;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .tenant-field-grid {
            display: grid;
            grid-template-columns: 130px minmax(0, 1fr);
            gap: 0.6rem 0.85rem;
            font-size: 0.92rem;
        }

        .tenant-field-grid .label {
            color: var(--tenant-palette-2);
        }

        .tenant-field-grid .value {
            color: var(--tenant-palette-1);
            font-weight: 600;
            word-break: break-word;
        }

        .tenant-status-chip {
            display: inline-flex;
            align-items: center;
            border-radius: 999px;
            padding: 0.22rem 0.7rem;
            color: var(--tenant-palette-4);
            background: var(--tenant-palette-2);
            font-size: 0.79rem;
            font-weight: 700;
            line-height: 1.2;
        }

        .tenant-status-chip.status-active {
            background: var(--tenant-palette-2);
        }

        .tenant-status-chip.status-pending {
            background: var(--tenant-palette-1);
            border: 1px dashed rgba(255, 255, 255, 0.7);
        }

        .tenant-status-chip.status-inactive {
            background: var(--tenant-palette-1);
            opacity: 0.9;
        }

        .tenant-fingerprint-meta {
            display: flex;
            flex-wrap: wrap;
            gap: 0.55rem;
            align-items: center;
            margin-bottom: 0.75rem;
        }

        .tenant-chip {
            border-radius: 999px;
            padding: 0.22rem 0.62rem;
            font-size: 0.78rem;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            gap: 0.34rem;
            line-height: 1.2;
            background: var(--tenant-palette-3);
            color: var(--tenant-palette-1);
        }

        .tenant-chip.success {
            background: var(--tenant-palette-2);
            color: var(--tenant-palette-4);
        }

        .tenant-chip.neutral {
            background: var(--tenant-palette-3);
            color: var(--tenant-palette-1);
        }

        .tenant-chip.warning {
            background: var(--tenant-palette-1);
            color: var(--tenant-palette-4);
        }

        .tenant-meta-text {
            font-size: 0.79rem;
            color: var(--tenant-palette-2);
        }

        .tenant-meta-text.is-alert {
            color: var(--tenant-palette-1);
            font-weight: 700;
        }

        .tenant-fingerprint-id {
            padding: 0.72rem 0.85rem;
            border: 1px solid var(--tenant-palette-3);
            border-radius: 8px;
            background: var(--tenant-palette-4);
            display: flex;
            align-items: center;
            gap: 0.55rem;
            color: var(--tenant-palette-1);
            margin-bottom: 0.78rem;
            font-size: 0.88rem;
        }

        .tenant-meta-icon {
            color: var(--tenant-palette-2);
        }

        .tenant-strong-value {
            color: var(--tenant-palette-1);
        }

        .tenant-action-row {
            display: flex;
            flex-wrap: wrap;
            gap: 0.55rem;
        }

        .tenant-action-row button {
            border: none;
            border-radius: 8px;
            color: var(--tenant-palette-4);
            padding: 0.62rem 0.9rem;
            font-size: 0.85rem;
            font-weight: 600;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.45rem;
            transition: var(--transition);
            min-height: 38px;
        }

        .tenant-action-row button:disabled {
            opacity: 0.55;
            cursor: not-allowed;
        }

        .tenant-btn-primary {
            background: var(--tenant-palette-2);
            flex: 1 1 170px;
        }

        .tenant-btn-warning {
            background: var(--tenant-palette-1);
            border: 1px solid var(--tenant-palette-2);
            flex: 1 1 170px;
        }

        .tenant-btn-success {
            background: var(--tenant-palette-2);
            box-shadow: inset 0 0 0 1px rgba(255, 255, 255, 0.25);
            flex: 1 1 190px;
        }

        .tenant-btn-danger {
            background: var(--tenant-palette-1);
            box-shadow: inset 0 0 0 1px rgba(255, 255, 255, 0.2);
            flex: 0 0 42px;
            padding: 0.62rem;
        }

        .tenant-btn-muted {
            background: var(--tenant-palette-1);
            opacity: 0.9;
            flex: 1 1 190px;
        }
        
        .notification {
            position: fixed;
            top: 20px;
            right: 20px;
            padding: 16px 22px;
            background-color: white;
            color: #334155;
            border-radius: 12px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.15);
            transform: translateX(150%);
            transition: transform 0.3s ease-out;
            z-index: 1000;
            display: flex;
            align-items: center;
            gap: 12px;
        }
        
        .notification-icon {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background-color: rgba(16, 185, 129, 0.1);
            color: var(--success);
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .notification.show {
            transform: translateX(0);
        }
        
        /* Responsive Design */
        @media (max-width: 1024px) {
            .sidebar {
                width: 240px;
            }
            
            .search-box input {
                width: 200px;
            }
        }
        
        @media (max-width: 768px) {
            .page-wrapper {
                flex-direction: column;
            }

            .tenant-landscape-shell {
                grid-template-columns: 1fr;
            }

            .tenant-summary-panel {
                border-radius: 0;
            }

            .tenant-content-panel {
                max-height: none;
            }

            .tenant-field-grid {
                grid-template-columns: 110px minmax(0, 1fr);
            }
            
            .sidebar {
                width: 100%;
                height: auto;
                position: relative;
            }
            
            .data-table th, .data-table td {
                padding: 0.8rem 1rem;
            }
            
            .details-table th, .details-table td {
                padding: 0.8rem 1rem;
            }
            
            .form-row {
                flex-direction: column;
            }
            
            .search-box input {
                width: 150px;
            }
            
            .table-actions {
                flex-direction: column;
            }
            
            .action-buttons {
                flex-direction: column;
            }
            
            .pagination {
                flex-direction: column;
                gap: 1rem;
            }
            
            .pagination-controls {
                flex-wrap: wrap;
                justify-content: center;
            }
        }
        
        @media (max-width: 480px) {
            header {
                padding: 1rem 1.5rem;
            }
            
            .header-title {
                font-size: 1.5rem;
            }
            
            .action-btn {
                padding: 8px 14px;
                font-size: 0.9rem;
            }
            
            .data-table th, .data-table td {
                padding: 0.6rem 0.8rem;
                font-size: 0.9rem;
            }
            
            .details-table th, .details-table td {
                padding: 0.6rem 0.8rem;
                font-size: 0.9rem;
            }
            
            .tab-btn {
                padding: 10px 15px;
                font-size: 0.85rem;
            }
            
            .modal-content {
                width: 95%;
                margin: 1rem;
            }
        }
    </style>
</head>
<body>
    <div class="page-wrapper">
        <!-- Sidebar -->
        <aside style="width:260px;display:flex;flex-direction:column;flex-shrink:0;overflow-y:auto;box-shadow:4px 0 20px rgba(0,0,0,0.15);background:linear-gradient(160deg,#002b50 0%,#003A6B 50%,#1B5886 100%);color:white;position:sticky;top:0;height:100vh;">
            <div style="padding:22px 20px 18px;border-bottom:1px solid rgba(255,255,255,0.1);margin-bottom:6px;">
                <div style="display:flex;align-items:center;gap:12px;">
                    <div style="width:42px;height:42px;border-radius:12px;overflow:hidden;background:rgba(255,255,255,0.12);flex-shrink:0;">
                        <img src="<?= base_url('Images/LOGO_PAD_RENTAL.jpg') ?>" alt="Logo" style="width:100%;height:100%;object-fit:contain;">
                    </div>
                    <div>
                        <div style="font-size:1.05rem;font-weight:700;line-height:1.2;color:white;">Pad Admin</div>
                        <div style="font-size:0.7rem;color:rgba(255,255,255,0.5);">Management System</div>
                    </div>
                </div>
            </div>
            <nav style="flex:1;padding:8px 0;">
                <a href="<?= base_url('admin/dashboard') ?>" class="sidebar-item">
                    <i class="fas fa-tachometer-alt"></i><span>Dashboard</span>
                </a>
                <a href="<?= base_url('admin/apartmentmanagement') ?>" class="sidebar-item">
                    <i class="fas fa-th-large"></i><span>Pad Management</span>
                </a>
                <a href="<?= base_url('admin/caretakers') ?>" class="sidebar-item">
                    <i class="fas fa-user-tie"></i><span>Manage Caretaker</span>
                </a>
                <a href="<?= base_url('admin/active') ?>" class="sidebar-item active">
                    <i class="fas fa-users"></i><span>Tenants</span>
                </a>
                <a href="<?= base_url('admin/bookings') ?>" class="sidebar-item">
                    <i class="fas fa-calendar-check"></i><span>Bookings</span>
                    <?php $bookingModel = new \App\Models\BookingModel(); $pendingCount = $bookingModel->getPendingCount(); if ($pendingCount > 0): ?>
                        <span style="margin-left:auto;background:#ef4444;color:white;font-size:0.7rem;border-radius:9999px;padding:2px 7px;font-weight:700;"><?= $pendingCount ?></span>
                    <?php endif; ?>
                </a>
                <a href="<?= base_url('admin/rentals') ?>" class="sidebar-item">
                    <i class="fas fa-file-contract"></i><span>Rentals</span>
                </a>
                <a href="<?= base_url('admin/reports') ?>" class="sidebar-item">
                    <i class="fas fa-chart-bar"></i><span>Reports</span>
                </a>
            </nav>
            <div style="padding:14px;border-top:1px solid rgba(255,255,255,0.1);">
                <div style="display:flex;align-items:center;gap:10px;padding:10px 12px;background:rgba(255,255,255,0.07);border-radius:10px;">
                    <div style="width:36px;height:36px;background:rgba(255,255,255,0.15);border-radius:50%;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                        <i class="fas fa-user-shield" style="font-size:0.9rem;"></i>
                    </div>
                    <div style="flex:1;min-width:0;">
                        <div style="font-size:0.85rem;font-weight:600;color:white;">Admin User</div>
                        <div style="font-size:0.7rem;color:rgba(255,255,255,0.5);">Administrator</div>
                    </div>
                    <a href="<?= base_url('auth/logout') ?>" style="color:rgba(255,255,255,0.55);font-size:0.9rem;transition:color 0.2s;" title="Logout" onmouseover="this.style.color='#fca5a5'" onmouseout="this.style.color='rgba(255,255,255,0.55)'" >
                        <i class="fas fa-sign-out-alt"></i>
                    </a>
                </div>
            </div>
        </aside>

        <!-- Main Content -->
        <div class="main-content">
            <header style="background:white;border-bottom:1px solid #e8edf2;padding:14px 28px;display:flex;align-items:center;justify-content:space-between;position:sticky;top:0;z-index:100;box-shadow:0 1px 8px rgba(0,0,0,0.05);">
                <div>
                    <div style="font-size:1.45rem;font-weight:700;color:#003A6B;line-height:1.2;">Tenants</div>
                </div>
                <div style="display:flex;align-items:center;gap:12px;">
                    <div style="background:#eaf4fb;border:1px solid rgba(82,147,187,0.18);border-radius:12px;padding:10px 16px;display:flex;align-items:center;gap:10px;box-shadow:0 4px 14px rgba(82,147,187,0.10);">
                        <div style="width:34px;height:34px;border-radius:10px;background:#d6eaf7;display:flex;align-items:center;justify-content:center;color:#1B5886;flex-shrink:0;">
                            <i class="fas fa-clock" style="font-size:0.88rem;"></i>
                        </div>
                        <div style="display:flex;align-items:center;gap:10px;white-space:nowrap;">
                            <div style="font-size:1.05rem;font-weight:800;color:#003A6B;line-height:1;" id="ph-time">00:00</div>
                            <span style="color:#7aa6c4;font-weight:700;font-size:0.95rem;">|</span>
                            <div style="font-size:0.88rem;color:#3776A1;font-weight:500;line-height:1;" id="ph-date">Loading...</div>
                        </div>
                    </div>
                    <?= view('Admin/partials/notification_bell') ?>
                    <div style="position:relative;">
                        <button id="profileBtn" style="display:flex;align-items:center;gap:8px;background:#EBF4FB;border:none;border-radius:10px;padding:7px 14px 7px 8px;cursor:pointer;transition:background 0.2s;" onmouseover="this.style.background='#d4eaf7'" onmouseout="this.style.background='#EBF4FB'">
                            <div style="width:30px;height:30px;border-radius:8px;background:linear-gradient(135deg,#003A6B,#3776A1);display:flex;align-items:center;justify-content:center;">
                                <i class="fas fa-user" style="color:white;font-size:0.8rem;"></i>
                            </div>
                            <span style="font-size:0.85rem;font-weight:600;color:#003A6B;"><?= esc(session()->get('user_first_name') ?? 'Admin') ?></span>
                            <i class="fas fa-chevron-down" style="font-size:0.65rem;color:#5293BB;"></i>
                        </button>
                        <div id="profileDropdown" class="dropdown-menu">
                            <div style="padding:12px;border-bottom:1px solid #f1f5f9;">
                                <p style="font-weight:600;color:#003A6B;font-size:0.9rem;"><?= esc(session()->get('user_first_name') ?? 'Admin') ?> User</p>
                                <p style="font-size:0.75rem;color:#64748b;">Administrator</p>
                            </div>
                            <a href="javascript:void(0)" style="display:flex;align-items:center;gap:10px;padding:12px 14px;color:#1d4ed8;text-decoration:none;font-size:0.85rem;" onmouseover="this.style.background='#eff6ff'" onmouseout="this.style.background='transparent'">
                                <i class="fas fa-user-circle"></i>
                                <span>Profile</span>
                            </a>
                            <a href="<?= base_url('auth/logout') ?>" style="display:flex;align-items:center;gap:10px;padding:12px 14px;color:#ef4444;text-decoration:none;font-size:0.85rem;" onmouseover="this.style.background='#fef2f2'" onmouseout="this.style.background='transparent'">
                                <i class="fas fa-sign-out-alt"></i>
                                <span>Logout</span>
                            </a>
                        </div>
                    </div>
            </header>
            
            <div class="container">
                <!-- Tab Navigation -->
                <div class="tab-navigation">
                    <button class="tab-btn active" onclick="showTab('tenants')">Tenants List</button>
                </div>
                
                <!-- Tenants List Tab -->
                <div id="tenants-tab" class="tab-content active">
                    <div class="table-container">
                        <div class="table-header">
                            <div class="table-title">All Tenants</div>
                            <div class="table-actions">
                                <div class="search-box">
                                    <i class="fas fa-search"></i>
                                    <input type="text" placeholder="Search tenants..." id="search-input">
                                </div>
                            </div>
                        </div>
                        
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th>Pad</th>
                                    <th>Name</th>
                                    <th>Contact</th>
                                    <th>Start Rent</th>
                                    <th>Rent Ends</th>
                                    <th>Assigned Caretaker</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody id="tenants-table">
                                <?php if (isset($tenants) && !empty($tenants)): ?>
                                    <?php foreach ($tenants as $tenant): ?>
                                        <tr>
                                            <td style="font-weight: 600;">Pad <?= esc($tenant['pad_id']) ?></td>
                                            <td><?= esc($tenant['tenant_name']) ?></td>
                                            <td><?= esc($tenant['tenant_phone']) ?></td>
                                            <td><?= isset($tenant['rent_start_date']) ? date('M d, Y', strtotime($tenant['rent_start_date'])) : '-' ?></td>
                                            <td><?= isset($tenant['rent_end_date']) ? date('M d, Y', strtotime($tenant['rent_end_date'])) : '-' ?></td>
                                            <td><?= esc($tenant['assigned_caretaker'] ?? 'Not assigned') ?></td>
                                            <td class="action-buttons">
                                                <button type="button" class="action-btn action-btn-view" 
                                                    onclick="viewTenantDetails('<?= $tenant['id'] ?>')" 
                                                    title="View Details" style="cursor: pointer;">
                                                    <i class="fas fa-eye"></i> View Details
                                                </button>
                                                <button type="button" class="action-btn action-btn-info" 
                                                    onclick="openAccessLogsModal('<?= $tenant['id'] ?>', '<?= esc($tenant['tenant_name']) ?>', '<?= esc($tenant['pad_id']) ?>')" 
                                                    title="View Access Logs" style="cursor: pointer; background-color: #3b82f6;">
                                                    <i class="fas fa-fingerprint"></i> Access Logs
                                                </button>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="7" style="text-align: center; padding: 3rem; color: #64748b;">
                                            <i class="fas fa-users" style="font-size: 3rem; display: block; margin-bottom: 1rem; color: #cbd5e1;"></i>
                                            <strong>No Active Tenants</strong>
                                            <p style="font-size: 0.875rem; margin-top: 0.5rem;">Tenants with confirmed payments will appear here</p>
                                        </td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                        
                        <!-- Pagination -->
                        <div class="pagination">
                            <div class="items-per-page">
                                <label for="items-per-page">Items per page:</label>
                                <select id="items-per-page" onchange="changeItemsPerPage()">
                                    <option value="5">5</option>
                                    <option value="10" selected>10</option>
                                    <option value="20">20</option>
                                    <option value="50">50</option>  
                                </select>
                            </div>
                            <div class="pagination-info">
                                Showing <span id="start-item">1</span> to <span id="end-item">10</span> of <span id="total-items">0</span> entries
                            </div>
                            <div class="pagination-controls" id="pagination-controls">
                                <!-- Pagination buttons will be generated here -->
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Add Tenant Modal -->
    <div id="add-tenant-modal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h2 class="modal-title">Add New Tenant</h2>
                <button class="close-modal" onclick="closeAddTenantModal()">&times;</button>
            </div>
            <div class="modal-body">
                <form id="add-tenant-form">
                    <div class="form-group">
                        <label for="tenant-name">Full Name</label>
                        <input type="text" id="tenant-name" required>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label for="tenant-contact">Contact Number</label>
                            <input type="tel" id="tenant-contact" required>
                        </div>
                        <div class="form-group">
                            <label for="tenant-email">Email Address</label>
                            <input type="email" id="tenant-email" required>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="tenant-address">Address</label>
                        <input type="text" id="tenant-address" required>
                    </div>
                    <div class="form-group">
                        <label for="tenant-pad">Assign Pad</label>
                        <select id="tenant-pad" required>
                            <option value="">Select Pad</option>
                        </select>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label for="tenant-status">Rental Status</label>
                            <select id="tenant-status" required>
                                <option value="Active">Active</option>
                                <option value="Pending">Pending</option>
                                <option value="Inactive">Inactive</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="tenant-movein">Move-in Date</label>
                            <input type="date" id="tenant-movein" required>
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label for="tenant-deposit">Deposit/Advance Payment</label>
                            <input type="number" id="tenant-deposit" placeholder="Enter amount" step="0.01" min="0" required>
                        </div>
                        <div class="form-group">
                            <label for="tenant-next-payment">Next Payment Month</label>
                            <input type="month" id="tenant-next-payment" required>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="action-btn secondary" onclick="closeAddTenantModal()">Cancel</button>
                <button type="submit" form="add-tenant-form" class="action-btn success">Add Tenant</button>
            </div>
        </div>
    </div>
    
    <!-- Tenant Details Modal -->
    <div id="tenant-details-modal" class="modal">
        <div class="modal-content tenant-landscape-modal">
            <div class="modal-header">
                <h3 class="modal-title">
                    <i class="fas fa-user-circle"></i> Tenant Details
                </h3>
                <button class="close-modal" onclick="closeTenantDetailsModal()">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div class="modal-body">
                <div class="tenant-landscape-shell">
                    <aside class="tenant-summary-panel">
                        <div class="tenant-avatar">
                            <i class="fas fa-user"></i>
                        </div>
                        <div>
                            <h2 class="tenant-summary-name" id="detail-name">-</h2>
                            <p class="tenant-summary-id">Tenant ID: <span id="detail-id">-</span></p>
                        </div>
                        <div class="tenant-summary-card">
                            <h5>Rental</h5>
                            <div class="tenant-summary-row">
                                <span>Pad</span>
                                <span class="tenant-summary-value" id="detail-pad">-</span>
                            </div>
                            <div class="tenant-summary-row">
                                <span>Status</span>
                                <span id="detail-status" class="tenant-status-chip status-active">Active</span>
                            </div>
                            <div class="tenant-summary-row">
                                <span>Move-in</span>
                                <span class="tenant-summary-value" id="detail-movein">-</span>
                            </div>
                            <div class="tenant-summary-row" id="detail-renewed-row" style="display: none;">
                                <span>Renewed Until Date</span>
                                <span class="tenant-summary-value" id="detail-renewed-until">-</span>
                            </div>
                        </div>
                        <div class="tenant-summary-card">
                            <h5>Payment</h5>
                            <div class="tenant-summary-row">
                                <span>Monthly Rate</span>
                                <span class="tenant-summary-value" id="detail-rate">-</span>
                            </div>
                            <div class="tenant-summary-row">
                                <span>Deposit</span>
                                <span class="tenant-summary-value" id="detail-deposit">-</span>
                            </div>
                            <div class="tenant-summary-row">
                                <span>Next Payment</span>
                                <span class="tenant-summary-value" id="detail-next-payment">-</span>
                            </div>
                        </div>
                    </aside>

                    <section class="tenant-content-panel">
                        <div class="tenant-section-card">
                            <h4 class="tenant-section-title"><i class="fas fa-address-book"></i> Contact Information</h4>
                            <div class="tenant-field-grid">
                                <span class="label">Phone</span>
                                <span class="value" id="detail-contact">-</span>
                                <span class="label">Email</span>
                                <span class="value" id="detail-email">-</span>
                                <span class="label">Assigned Caretaker</span>
                                <span class="value" id="detail-caretaker">Not assigned</span>
                            </div>
                        </div>

                        <div class="tenant-section-card">
                            <h4 class="tenant-section-title"><i class="fas fa-key"></i> PIN Code Management</h4>
                            <p id="pin-status-text" class="tenant-meta-text" style="margin-bottom: 0.7rem;">
                                Send a system-generated default PIN to this tenant.
                            </p>
                            <div class="tenant-action-row">
                                <button id="set-pin-btn" class="tenant-btn-primary">
                                    <i class="fas fa-paper-plane"></i> Send Default PIN
                                </button>
                                <button id="change-pin-btn" class="tenant-btn-warning" style="display: none;">
                                    <i class="fas fa-redo"></i> Resend Default PIN
                                </button>
                            </div>
                        </div>

                        <div class="tenant-section-card">
                            <h4 class="tenant-section-title"><i class="fas fa-fingerprint"></i> Fingerprint Management</h4>
                            <div class="tenant-fingerprint-meta">
                                <span id="fingerprint-enrolled-badge" class="tenant-chip success" style="display: none;">
                                    <i class="fas fa-check"></i> Fingerprint Registered
                                </span>
                                <span id="fingerprint-not-enrolled-badge" class="tenant-chip neutral">
                                    Fingerprint Not Registered
                                </span>
                                <span id="fingerprint-disabled-badge" class="tenant-chip warning" style="display: none;">
                                    <i class="fas fa-ban"></i> Fingerprint Access Disabled
                                </span>
                                <span id="fingerprint-capacity-text" class="tenant-meta-text"></span>
                            </div>
                            <p id="fingerprint-status-text" class="tenant-meta-text" style="margin-bottom: 0.75rem;">
                                Register Finger for biometric access
                            </p>
                            <div class="tenant-fingerprint-id">
                                <i class="fas fa-fingerprint tenant-meta-icon"></i>
                                <span id="fingerprint-id-display">Fingerprint ID: <strong id="fingerprint-id-value" class="tenant-strong-value">Not assigned</strong></span>
                            </div>
                            <div class="tenant-fingerprint-id">
                                <i class="fas fa-hand-pointer tenant-meta-icon"></i>
                                <span id="fingerprint-label-display">Finger Type: <strong id="fingerprint-label-value" class="tenant-strong-value">Not assigned</strong></span>
                            </div>
                            <div class="tenant-action-row">
                                <button id="enroll-fingerprint-btn" class="tenant-btn-success">
                                    <i class="fas fa-fingerprint"></i> Register Finger
                                </button>
                                <button id="re-enroll-fingerprint-btn" class="tenant-btn-warning" style="display: none;">
                                    <i class="fas fa-redo"></i> Re-register Finger
                                </button>
                                <button id="household-fingerprint-btn" class="tenant-btn-primary" style="display: none;">
                                    <i class="fas fa-user-check"></i> Register Household Finger
                                </button>
                                <button id="toggle-fingerprint-access-btn" class="tenant-btn-muted" style="display: none;">
                                    <i class="fas fa-ban"></i> Disable Fingerprint Access
                                </button>
                                <button id="delete-fingerprint-btn" class="tenant-btn-danger" style="display: none;">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </div>
                        </div>
                    </section>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Access Logs Modal -->
    <div id="access-logs-modal" class="modal" style="display: none;">
        <div class="modal-content" style="max-width: 1000px;">
            <div class="modal-header">
                <h3 class="modal-title">
                    <i class="fas fa-fingerprint"></i> Biometric Access Logs - <span id="logs-tenant-name">Tenant</span> (Pad <span id="logs-pad-id">-</span>)
                </h3>
                <button class="close-modal" onclick="closeAccessLogsModal()">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div class="modal-body">
                <div class="table-container">
                    <div class="table-header">
                        <div class="table-actions" style="width: 100%; justify-content: space-between;">
                            <div style="display: flex; gap: 10px; align-items: center;">
                                <label class="auto-refresh-toggle" title="Auto-refresh every 5 seconds">
                                    <input type="checkbox" id="modal-auto-refresh-checkbox" onchange="toggleModalAutoRefresh()">
                                    <span class="toggle-slider"></span>
                                    <span class="toggle-label">Auto-Refresh</span>
                                </label>
                                <button class="btn-refresh" onclick="refreshModalAccessLogs()" title="Refresh logs">
                                    <i class="fas fa-sync-alt"></i> Refresh
                                </button>
                            </div>
                            <div class="search-box" style="display:none">                                
                                <input type="text" placeholder="Search logs..." id="modal-access-search-input">
                            </div>
                            <button onclick="exportAccessLogsPDF()" style="display:flex;align-items:center;gap:8px;background:#dc2626;color:#fff;border:none;padding:8px 18px;border-radius:8px;font-weight:600;font-size:0.85rem;cursor:pointer;transition:background 0.2s;" onmouseover="this.style.background='#b91c1c'" onmouseout="this.style.background='#dc2626'">
                                <i class="fas fa-file-pdf"></i> Export PDF
                            </button>
                        </div>
                    </div>
                    
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Log ID</th>
                                <th>Date</th>
                                <th>Time</th>
                                <th>Location</th>
                                <th>Access Type</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody id="modal-access-logs-table">
                            <tr>
                                <td colspan="6" style="text-align: center; padding: 2rem;">
                                    <i class="fas fa-spinner fa-spin" style="font-size: 2rem; color: #cbd5e1;"></i>
                                    <p style="color: #64748b; margin-top: 0.5rem;">Loading access logs...</p>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                    
                    <!-- Pagination -->
                    <div class="pagination">
                        <div class="items-per-page">
                            <label for="modal-logs-items-per-page">Items per page:</label>
                            <select id="modal-logs-items-per-page" onchange="changeModalLogsItemsPerPage()">
                                <option value="5">5</option>
                                <option value="10" selected>10</option>
                                <option value="20">20</option>
                                <option value="50">50</option>
                            </select>
                        </div>
                        <div class="pagination-info">
                            Showing <span id="modal-logs-start-item">0</span> to <span id="modal-logs-end-item">0</span> of <span id="modal-logs-total-items">0</span> entries
                        </div>
                        <div class="pagination-controls" id="modal-logs-pagination-controls">
                            <!-- Pagination buttons will be generated here -->
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div id="notification" class="notification">
        <div class="notification-icon"><i class="fas fa-check"></i></div>
        <div>Action completed successfully!</div>
    </div>
    
    <script>
        // Test that JavaScript is working
        console.log('Staff tenants page JavaScript loaded');
        
        <?php
        $tenantRowsForJs = [];
        if (isset($tenants) && !empty($tenants)) {
            foreach (array_values($tenants) as $tenant) {
                $lastPaymentDate = $tenant['last_payment_date'] ?? null;
                if ($lastPaymentDate) {
                    $nextPaymentTimestamp = strtotime('+1 month', strtotime($lastPaymentDate));
                    $nextPayment = date('Y-m', $nextPaymentTimestamp);
                } else {
                    $nextPayment = date('Y-m');
                }

                $tenantFingerprintId = $tenant['fingerprint_id'] ?? null;
                $isRenewedTenant = !empty($tenant['is_renewed']);

                $tenantRowsForJs[] = [
                    'id' => (string) ($tenant['id'] ?? ''),
                    'name' => (string) ($tenant['tenant_name'] ?? ''),
                    'contact' => (string) ($tenant['tenant_phone'] ?? ''),
                    'email' => (string) ($tenant['tenant_email'] ?? ''),
                    'padId' => (string) ($tenant['pad_id'] ?? ''),
                    'padName' => 'Pad ' . (string) ($tenant['pad_id'] ?? ''),
                    'status' => 'Active',
                    'address' => '-',
                    'moveInDate' => !empty($tenant['rent_start_date']) ? date('Y-m-d', strtotime($tenant['rent_start_date'])) : '-',
                    'rentEndDate' => !empty($tenant['rent_end_date']) ? date('Y-m-d', strtotime($tenant['rent_end_date'])) : '-',
                    'assignedCaretaker' => (string) ($tenant['assigned_caretaker'] ?? 'Not assigned'),
                    'renewedUntilDate' => $isRenewedTenant && !empty($tenant['rent_end_date']) ? date('Y-m-d', strtotime($tenant['rent_end_date'])) : '-',
                    'isRenewed' => $isRenewedTenant,
                    'rate' => (float) ($tenant['monthly_rent'] ?? 0),
                    'emergency' => '-',
                    'deposit' => (float) ($tenant['deposit_amount'] ?? 0),
                    'nextPayment' => $nextPayment,
                    'fingerprintId' => ($tenantFingerprintId !== null && $tenantFingerprintId !== '') ? (int) $tenantFingerprintId : null,
                    'fingerprintLabel' => (string) ($tenant['finger_label'] ?? ''),
                    'fingerprintAccessEnabled' => !empty($tenant['fingerprint_access_enabled']),
                    'fingerprintCapacityLimit' => (int) ($tenant['fingerprint_capacity_limit'] ?? 0),
                    'fingerprintRegisteredCount' => (int) ($tenant['fingerprint_registered_count'] ?? 0),
                    'fingerprintIsFull' => !empty($tenant['fingerprint_is_full']),
                ];
            }
        }
        ?>

        // Sample data for tenants - MUST BE DEFINED FIRST
        const tenantsData = <?= json_encode($tenantRowsForJs, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;
        
        console.log('tenantsData loaded:', tenantsData);
        console.log('Number of tenants:', tenantsData.length);
        
        // Store current tenant ID for PIN registration
        let currentTenantId = null;

        function getTenantById(tenantId) {
            return tenantsData.find((tenant) => String(tenant.id) === String(tenantId));
        }

        function renderTenantFingerprintState(tenant) {
            const resolvedTenant = tenant || {};
            const fingerprintIdValue = document.getElementById('fingerprint-id-value');
            const fingerprintLabelValue = document.getElementById('fingerprint-label-value');
            const enrolledBadge = document.getElementById('fingerprint-enrolled-badge');
            const notEnrolledBadge = document.getElementById('fingerprint-not-enrolled-badge');
            const disabledBadge = document.getElementById('fingerprint-disabled-badge');
            const fingerprintStatusText = document.getElementById('fingerprint-status-text');
            const enrollBtn = document.getElementById('enroll-fingerprint-btn');
            const reEnrollBtn = document.getElementById('re-enroll-fingerprint-btn');
            const householdBtn = document.getElementById('household-fingerprint-btn');
            const deleteBtn = document.getElementById('delete-fingerprint-btn');
            const toggleAccessBtn = document.getElementById('toggle-fingerprint-access-btn');
            const capacityText = document.getElementById('fingerprint-capacity-text');

            const fingerprintId = Number(resolvedTenant.fingerprintId || 0);
            const hasFingerprint = fingerprintId > 0;
            const accessEnabled = hasFingerprint ? resolvedTenant.fingerprintAccessEnabled !== false : true;
            const capacityLimit = Number(resolvedTenant.fingerprintCapacityLimit || 0);
            const registeredCount = Number(resolvedTenant.fingerprintRegisteredCount || (hasFingerprint ? 1 : 0));
            const isPadFull = Boolean(resolvedTenant.fingerprintIsFull);
            const rawFingerprintLabel = String(resolvedTenant.fingerprintLabel || '').trim();
            const formattedFingerprintLabel = rawFingerprintLabel
                ? `${rawFingerprintLabel.charAt(0).toUpperCase()}${rawFingerprintLabel.slice(1)}`
                : 'Not specified';

            if (capacityText) {
                capacityText.classList.remove('is-alert');
                if (capacityLimit > 0) {
                    capacityText.textContent = `Slots used: ${registeredCount}/${capacityLimit}${isPadFull ? ' (Full)' : ''}`;
                    if (isPadFull) {
                        capacityText.classList.add('is-alert');
                    }
                } else {
                    capacityText.textContent = '';
                }
            }

            if (fingerprintIdValue) {
                fingerprintIdValue.textContent = hasFingerprint ? `ID #${fingerprintId}` : 'Not assigned';
            }

            if (fingerprintLabelValue) {
                fingerprintLabelValue.textContent = hasFingerprint ? formattedFingerprintLabel : 'Not assigned';
            }

            if (fingerprintStatusText) {
                if (!hasFingerprint) {
                    fingerprintStatusText.textContent = 'Register Finger for biometric access';
                } else if (accessEnabled) {
                    fingerprintStatusText.textContent = 'Fingerprint access is enabled for this tenant.';
                } else {
                    fingerprintStatusText.textContent = 'Fingerprint access is disabled. Saved fingerprints cannot open the door until re-enabled.';
                }
            }

            if (enrolledBadge) {
                enrolledBadge.style.display = hasFingerprint ? 'inline' : 'none';
            }

            if (notEnrolledBadge) {
                notEnrolledBadge.style.display = hasFingerprint ? 'none' : 'inline';
            }

            if (disabledBadge) {
                disabledBadge.style.display = hasFingerprint && !accessEnabled ? 'inline' : 'none';
            }

            if (enrollBtn) {
                enrollBtn.style.display = hasFingerprint ? 'none' : 'block';
            }

            if (reEnrollBtn) {
                reEnrollBtn.style.display = hasFingerprint && accessEnabled ? 'block' : 'none';
            }

            if (householdBtn) {
                householdBtn.style.display = hasFingerprint && accessEnabled ? 'inline-flex' : 'none';
                householdBtn.disabled = isPadFull;
                householdBtn.title = isPadFull ? 'Pad fingerprint capacity is full.' : '';
            }

            if (deleteBtn) {
                deleteBtn.style.display = hasFingerprint ? 'block' : 'none';
            }

            if (toggleAccessBtn) {
                if (hasFingerprint) {
                    toggleAccessBtn.style.display = 'inline-flex';
                    if (accessEnabled) {
                        toggleAccessBtn.classList.remove('tenant-btn-success');
                        toggleAccessBtn.classList.add('tenant-btn-muted');
                        toggleAccessBtn.innerHTML = '<i class="fas fa-ban"></i> Disable Fingerprint Access';
                    } else {
                        toggleAccessBtn.classList.remove('tenant-btn-muted');
                        toggleAccessBtn.classList.add('tenant-btn-success');
                        toggleAccessBtn.innerHTML = '<i class="fas fa-check-circle"></i> Enable Fingerprint Access';
                    }
                } else {
                    toggleAccessBtn.style.display = 'none';
                    toggleAccessBtn.classList.remove('tenant-btn-success');
                    toggleAccessBtn.classList.add('tenant-btn-muted');
                    toggleAccessBtn.innerHTML = '<i class="fas fa-ban"></i> Disable Fingerprint Access';
                }
            }
        }

        function ensureRenewedUntilField() {
            const existing = document.getElementById('detail-renewed-until');
            if (existing) {
                const existingRow = existing.closest('.tenant-summary-row');
                if (existingRow && !existingRow.id) {
                    existingRow.id = 'detail-renewed-row';
                }

                return existing;
            }

            const moveInValue = document.getElementById('detail-movein');
            if (!moveInValue) {
                return null;
            }

            const moveInRow = moveInValue.closest('.tenant-summary-row');
            if (!moveInRow) {
                return null;
            }

            const renewedRow = document.createElement('div');
            renewedRow.className = 'tenant-summary-row';
            renewedRow.id = 'detail-renewed-row';
            renewedRow.style.display = 'none';
            renewedRow.innerHTML = '<span>Renewed Until Date</span><span class="tenant-summary-value" id="detail-renewed-until">-</span>';
            moveInRow.insertAdjacentElement('afterend', renewedRow);

            return document.getElementById('detail-renewed-until');
        }
        
        // Show tenant details in modal
        window.viewTenantDetails = function(tenantId) {
            console.log('Viewing tenant:', tenantId);
            
            // Store tenant ID for PIN registration
            currentTenantId = tenantId;
            
            // Reset PIN button states (default: show Set PIN)
            const setPinBtn = document.getElementById('set-pin-btn');
            const changePinBtn = document.getElementById('change-pin-btn');
            const pinStatusText = document.getElementById('pin-status-text');
            
            if (setPinBtn) setPinBtn.style.display = 'block';
            if (changePinBtn) changePinBtn.style.display = 'none';
            if (pinStatusText) pinStatusText.textContent = 'Send a system-generated default PIN to this tenant.';
            
            // Find tenant data
            const tenant = tenantsData.find(t => String(t.id) === String(tenantId));
            
            if (!tenant) {
                alert('Tenant not found');
                return;
            }
            
            // Populate modal with tenant data
            document.getElementById('detail-name').textContent = tenant.name || '-';
            document.getElementById('detail-id').textContent = tenant.id || '-';
            document.getElementById('detail-contact').textContent = tenant.contact || '-';
            document.getElementById('detail-email').textContent = tenant.email || '-';
            document.getElementById('detail-caretaker').textContent = tenant.assignedCaretaker || 'Not assigned';
            document.getElementById('detail-pad').textContent = tenant.padName || '-';
            document.getElementById('detail-status').textContent = tenant.status || 'Active';
            
            // Format currency
            const formattedRate = '₱' + (tenant.rate ? tenant.rate.toLocaleString() : '0');
            const formattedDeposit = '₱' + (tenant.deposit ? tenant.deposit.toLocaleString() : '0');
            
            document.getElementById('detail-rate').textContent = formattedRate;
            document.getElementById('detail-deposit').textContent = formattedDeposit;
            
            // Format next payment date
            if (tenant.nextPayment && tenant.nextPayment !== '-') {
                const [year, month] = tenant.nextPayment.split('-');
                const months = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
                document.getElementById('detail-next-payment').textContent = months[parseInt(month) - 1] + ' ' + year;
            } else {
                document.getElementById('detail-next-payment').textContent = '-';
            }
            
            // Format move-in date
            if (tenant.moveInDate && tenant.moveInDate !== '-') {
                document.getElementById('detail-movein').textContent = formatDateSafe(tenant.moveInDate);
            } else {
                document.getElementById('detail-movein').textContent = '-';
            }

            // Show renewed-until date only for tenants with approved renewal records.
            const renewedUntilElement = ensureRenewedUntilField();
            const renewedUntilRow = renewedUntilElement
                ? renewedUntilElement.closest('.tenant-summary-row')
                : document.getElementById('detail-renewed-row');
            const renewedUntilSource = tenant.renewedUntilDate || tenant.rentEndDate || '-';
            const shouldShowRenewedUntil = Boolean(tenant.isRenewed) && renewedUntilSource && renewedUntilSource !== '-';

            if (renewedUntilElement && shouldShowRenewedUntil) {
                renewedUntilElement.textContent = formatDateSafe(renewedUntilSource);
            } else if (renewedUntilElement) {
                renewedUntilElement.textContent = '-';
            }

            if (renewedUntilRow) {
                renewedUntilRow.style.display = shouldShowRenewedUntil ? 'flex' : 'none';
            }
            
            renderTenantFingerprintState(tenant);
            
            // Update status badge class using the tenant modal palette
            const statusBadge = document.getElementById('detail-status');
            if (statusBadge) {
                const normalizedStatus = String(tenant.status || '').toLowerCase();
                statusBadge.classList.remove('status-active', 'status-pending', 'status-inactive');

                if (normalizedStatus === 'active') {
                    statusBadge.classList.add('status-active');
                } else if (normalizedStatus === 'pending') {
                    statusBadge.classList.add('status-pending');
                } else {
                    statusBadge.classList.add('status-inactive');
                }
            }
            
            // Show modal
            console.log('Opening modal for tenant:', tenantId);
            const modal = document.getElementById('tenant-details-modal');
            modal.style.display = 'flex';
            modal.classList.add('show');
            document.body.style.overflow = 'hidden';
            
            // Verify buttons are accessible after modal opens
            setTimeout(() => {
                const btn = document.getElementById('set-pin-btn');
                if (btn) {
                    console.log('=== BUTTON CHECK AFTER MODAL OPEN ===');
                    console.log('Button exists:', !!btn);
                    console.log('Button visible:', btn.offsetParent !== null);
                    console.log('Button style display:', window.getComputedStyle(btn).display);
                    console.log('Button pointer-events:', window.getComputedStyle(btn).pointerEvents);
                    console.log('Button z-index:', window.getComputedStyle(btn).zIndex);
                    console.log('Button disabled:', btn.disabled);
                    
                    // Get element at button's position
                    const rect = btn.getBoundingClientRect();
                    const centerX = rect.left + rect.width / 2;
                    const centerY = rect.top + rect.height / 2;
                    const elementAtPoint = document.elementFromPoint(centerX, centerY);
                    console.log('Element at button center:', elementAtPoint, 'Is button?', elementAtPoint === btn);
                }
            }, 200);
        };
        
        // Close tenant details modal
        window.closeTenantDetailsModal = function() {
            console.log('closeTenantDetailsModal called');
            const modal = document.getElementById('tenant-details-modal');
            console.log('Modal element:', modal);
            if (modal) {
                modal.style.display = 'none';
                modal.classList.remove('show');
                document.body.style.overflow = '';
                console.log('Modal closed successfully');
            }
        };
        
        // Show notification
        function showNotification(message) {
            const notification = document.getElementById('notification');
            const messageDiv = notification.querySelector('div:last-child');
            messageDiv.textContent = message;
            notification.style.display = 'flex';
            
            setTimeout(() => {
                notification.style.display = 'none';
            }, 3000);
        }
        
        // PIN Registration Function - Connected to Arduino
        window.registerPIN = function(button) {
            console.log('registerPIN called with button:', button);
            
            // Check if we have a tenant ID
            if (!currentTenantId) {
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'No tenant selected',
                    confirmButtonColor: '#3b82f6'
                });
                return;
            }
            
            // Get tenant details
            const tenant = tenantsData.find(t => String(t.id) === String(currentTenantId));
            if (!tenant) {
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'Tenant not found',
                    confirmButtonColor: '#3b82f6'
                });
                return;
            }
            
            // Disable button and show loading state
            const setButton = button;
            const originalText = setButton.innerHTML;
            setButton.disabled = true;
            setButton.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Sending default PIN...';
            
            // Send PIN to Arduino
            fetch('<?= base_url('admin/register-pin') ?>', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({
                    tenant_id: currentTenantId,
                    tenant_name: tenant.name,
                    pad_id: tenant.padId
                })
            })
            .then(response => response.json())
            .then(data => {
                setButton.disabled = false;
                setButton.innerHTML = originalText;
                
                if (data.success) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Default PIN Sent!',
                        html: `
                            <div style="text-align: left; padding: 1rem;">
                                <p style="margin: 0.5rem 0;"><strong>Tenant:</strong> ${tenant.name}</p>
                                <p style="margin: 0.5rem 0;"><strong>Pad:</strong> ${tenant.padName}</p>
                                <p style="margin: 0.5rem 0;"><strong>Default PIN:</strong> <span style="font-size: 1.1rem; font-weight: 700; color: #2563eb;">${data.default_pin || 'N/A'}</span></p>
                                <p style="margin: 0.5rem 0;"><strong>Tenant Notification:</strong> Sent</p>
                                <p style="margin: 0.5rem 0;"><strong>Arduino:</strong> ${data.arduino_offline ? 'Offline (PIN saved locally)' : 'Connected and PIN sent'}</p>
                            </div>
                        `,
                        confirmButtonColor: '#3b82f6',
                        confirmButtonText: 'Great!'
                    });
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Send Failed',
                        text: data.message || 'Unknown error',
                        confirmButtonColor: '#3b82f6'
                    });
                }
            })
            .catch(error => {
                setButton.disabled = false;
                setButton.innerHTML = originalText;
                console.error('Error:', error);
                Swal.fire({
                    icon: 'error',
                    title: 'Connection Error',
                    text: 'Error sending PIN to Arduino: ' + error.message + '. Please check your Arduino connection.',
                    confirmButtonColor: '#3b82f6'
                });
            });
        };
        
        // tenantsData already defined at the top of the script
        
        // Pagination variables for tenants
        let currentPage = 1;
        let itemsPerPage = 10;
        let filteredTenants = [...tenantsData];
        
        // Toggle Profile Dropdown (legacy - element removed with sidebar redesign)
        function toggleProfileDropdown() {
            const dropdownMenu = document.getElementById('profile-dropdown-menu');
            const dropdownArrow = document.getElementById('dropdown-arrow');
            if (dropdownMenu) dropdownMenu.classList.toggle('show');
            if (dropdownArrow) dropdownArrow.classList.toggle('open');
        }
        
        // Close dropdown when clicking outside
        document.addEventListener('click', function(event) {
            const profileDropdown = document.querySelector('.profile-dropdown');
            const dropdownMenu = document.getElementById('profile-dropdown-menu');
            const dropdownArrow = document.getElementById('dropdown-arrow');
            
            if (profileDropdown && !profileDropdown.contains(event.target)) {
                if (dropdownMenu) dropdownMenu.classList.remove('show');
                if (dropdownArrow) dropdownArrow.classList.remove('open');
            }
        });

        // Unified top header clock and profile menu
        function updatePhilippineTime() {
            const now = new Date();
            const timeString = now.toLocaleTimeString('en-US', {
                timeZone: 'Asia/Manila',
                hour: 'numeric',
                minute: '2-digit',
                hour12: true
            });
            const dateString = now.toLocaleDateString('en-US', {
                timeZone: 'Asia/Manila',
                month: 'short',
                day: 'numeric',
                year: 'numeric'
            });
            const timeEl = document.getElementById('ph-time');
            const dateEl = document.getElementById('ph-date');
            if (timeEl) timeEl.textContent = timeString;
            if (dateEl) dateEl.textContent = dateString;
        }

        updatePhilippineTime();
        setInterval(updatePhilippineTime, 1000);

        const topProfileBtn = document.getElementById('profileBtn');
        const topProfileDropdown = document.getElementById('profileDropdown');
        if (topProfileBtn && topProfileDropdown) {
            topProfileBtn.addEventListener('click', (event) => {
                event.stopPropagation();
                topProfileDropdown.classList.toggle('show');
            });
            topProfileDropdown.addEventListener('click', (event) => {
                event.stopPropagation();
            });
            document.addEventListener('click', () => {
                topProfileDropdown.classList.remove('show');
            });
        }
        
        // Logout function
        function handleLogout() {
            // In a real application, this would call a logout endpoint
            window.location.href = 'login.html';
        }
        
        // Show tab content
        function showTab(tabName) {
            // Hide all tab contents
            const tabContents = document.querySelectorAll('.tab-content');
            tabContents.forEach(tab => {
                tab.classList.remove('active');
            });
            
            // Remove active class from all tab buttons
            const tabButtons = document.querySelectorAll('.tab-btn');
            tabButtons.forEach(btn => {
                btn.classList.remove('active');
            });
            
            // Show selected tab content
            document.getElementById(`${tabName}-tab`).classList.add('active');
            
            // Add active class to clicked tab button
            event.target.classList.add('active');
        }

        function parseDateSafe(value) {
            const raw = String(value || '').trim();
            if (raw === '' || raw === '-') {
                return null;
            }

            const normalized = raw.includes(' ') ? raw.replace(' ', 'T') : raw;
            const parsed = new Date(normalized);
            return Number.isNaN(parsed.getTime()) ? null : parsed;
        }

        function formatDateSafe(value, options = { year: 'numeric', month: 'short', day: 'numeric' }, fallback = '-') {
            const parsed = parseDateSafe(value);
            return parsed ? parsed.toLocaleDateString('en-US', options) : fallback;
        }
        
        // Render tenants table with pagination
        function renderTenantsTable() {
            const tableBody = document.getElementById('tenants-table');
            if (!tableBody) return; // Exit if table doesn't exist
            
            tableBody.innerHTML = '';
            
            // Calculate pagination
            const startIndex = (currentPage - 1) * itemsPerPage;
            const endIndex = Math.min(startIndex + itemsPerPage, filteredTenants.length);
            const pageTenants = filteredTenants.slice(startIndex, endIndex);
            
            // Render table rows with NEW column structure
            pageTenants.forEach(tenant => {
                const row = document.createElement('tr');
                
                // Format dates
                const startDate = formatDateSafe(tenant.moveInDate);
                const endDate = formatDateSafe(tenant.rentEndDate);
                
                row.innerHTML = `
                    <td style="font-weight: 600;">${tenant.padName}</td>
                    <td>${tenant.name}</td>
                    <td>${tenant.contact}</td>
                    <td>${startDate}</td>
                    <td>${endDate}</td>
                    <td>${tenant.assignedCaretaker || 'Not assigned'}</td>
                    <td class="action-buttons">
                        <button type="button" class="action-btn action-btn-view" onclick="viewTenantDetails('${tenant.id}');" title="View Details" style="cursor: pointer;">
                            <i class="fas fa-eye"></i> View Details
                        </button>
                        <button type="button" class="action-btn action-btn-info" 
                            onclick="openAccessLogsModal('${tenant.id}', '${tenant.name}', '${tenant.padId}')" 
                            title="View Access Logs" style="cursor: pointer; background-color: #3b82f6;">
                            <i class="fas fa-fingerprint"></i> Access Logs
                        </button>
                    </td>
                `;
                
                tableBody.appendChild(row);
            });
            
            // Update pagination info
            document.getElementById('start-item').textContent = filteredTenants.length > 0 ? startIndex + 1 : 0;
            document.getElementById('end-item').textContent = endIndex;
            document.getElementById('total-items').textContent = filteredTenants.length;
            
            // Render pagination controls
            renderPaginationControls();
        }
        
        // Render pagination controls
        function renderPaginationControls() {
            const paginationControls = document.getElementById('pagination-controls');
            paginationControls.innerHTML = '';
            
            const totalPages = Math.ceil(filteredTenants.length / itemsPerPage);
            
            // Previous button
            const prevBtn = document.createElement('button');
            prevBtn.className = 'pagination-btn';
            prevBtn.innerHTML = '<i class="fas fa-chevron-left"></i>';
            prevBtn.disabled = currentPage === 1;
            prevBtn.onclick = () => {
                if (currentPage > 1) {
                    currentPage--;
                    renderTenantsTable();
                }
            };
            paginationControls.appendChild(prevBtn);
            
            // Page number buttons
            const maxVisiblePages = 5;
            let startPage = Math.max(1, currentPage - Math.floor(maxVisiblePages / 2));
            let endPage = Math.min(totalPages, startPage + maxVisiblePages - 1);
            
            if (endPage - startPage + 1 < maxVisiblePages) {
                startPage = Math.max(1, endPage - maxVisiblePages + 1);
            }
            
            if (startPage > 1) {
                const firstPageBtn = document.createElement('button');
                firstPageBtn.className = 'pagination-btn';
                firstPageBtn.textContent = '1';
                firstPageBtn.onclick = () => {
                    currentPage = 1;
                    renderTenantsTable();
                };
                paginationControls.appendChild(firstPageBtn);
                
                if (startPage > 2) {
                    const ellipsis = document.createElement('span');
                    ellipsis.textContent = '...';
                    ellipsis.style.padding = '0 0.5rem';
                    paginationControls.appendChild(ellipsis);
                }
            }
            
            for (let i = startPage; i <= endPage; i++) {
                const pageBtn = document.createElement('button');
                pageBtn.className = 'pagination-btn';
                if (i === currentPage) {
                    pageBtn.classList.add('active');
                }
                pageBtn.textContent = i;
                pageBtn.onclick = () => {
                    currentPage = i;
                    renderTenantsTable();
                };
                paginationControls.appendChild(pageBtn);
            }
            
            if (endPage < totalPages) {
                if (endPage < totalPages - 1) {
                    const ellipsis = document.createElement('span');
                    ellipsis.textContent = '...';
                    ellipsis.style.padding = '0 0.5rem';
                    paginationControls.appendChild(ellipsis);
                }
                
                const lastPageBtn = document.createElement('button');
                lastPageBtn.className = 'pagination-btn';
                lastPageBtn.textContent = totalPages;
                lastPageBtn.onclick = () => {
                    currentPage = totalPages;
                    renderTenantsTable();
                };
                paginationControls.appendChild(lastPageBtn);
            }
            
            // Next button
            const nextBtn = document.createElement('button');
            nextBtn.className = 'pagination-btn';
            nextBtn.innerHTML = '<i class="fas fa-chevron-right"></i>';
            nextBtn.disabled = currentPage === totalPages || totalPages === 0;
            nextBtn.onclick = () => {
                if (currentPage < totalPages) {
                    currentPage++;
                    renderTenantsTable();
                }
            };
            paginationControls.appendChild(nextBtn);
        }
        
        // Change items per page
        function changeItemsPerPage() {
            itemsPerPage = parseInt(document.getElementById('items-per-page').value);
            currentPage = 1;
            renderTenantsTable();
        }
        
        // Search functionality for tenants
        document.getElementById('search-input').addEventListener('input', function(e) {
            const searchTerm = e.target.value.toLowerCase();
            
            if (searchTerm === '') {
                filteredTenants = [...tenantsData];
            } else {
                filteredTenants = tenantsData.filter(tenant => {
                    return (
                        String(tenant.id).toLowerCase().includes(searchTerm) ||
                        tenant.name.toLowerCase().includes(searchTerm) ||
                        tenant.contact.toLowerCase().includes(searchTerm) ||
                        tenant.email.toLowerCase().includes(searchTerm) ||
                        tenant.padName.toLowerCase().includes(searchTerm) ||
                        String(tenant.assignedCaretaker || '').toLowerCase().includes(searchTerm) ||
                        tenant.status.toLowerCase().includes(searchTerm)
                    );
                });
            }
            
            currentPage = 1;
            renderTenantsTable();
        });
        
        // Close tenant details modal
        function closeTenantDetailsModal() {
            document.getElementById('tenant-details-modal').style.display = 'none';
        }
        
        // Show notification
        function showNotification(message) {
            const notification = document.getElementById('notification');
            notification.querySelector('div:last-child').textContent = message;
            notification.style.display = 'flex';
            
            setTimeout(() => {
                notification.style.display = 'none';
            }, 3000);
        }
        
        // Format date
        function formatDate(dateString) {
            return formatDateSafe(dateString, { year: 'numeric', month: 'long', day: 'numeric' }, '-');
        }
        
        // Format next payment month
        function formatNextPaymentMonth(monthString) {
            if (monthString === '-') return '-';
            const [year, month] = monthString.split('-');
            const date = new Date(year, month - 1);
            return Number.isNaN(date.getTime())
                ? '-'
                : date.toLocaleDateString('en-US', { year: 'numeric', month: 'long' });
        }
        
        async function loadTenantPadOptions() {
            const padSelect = document.getElementById('tenant-pad');
            const submitBtn = document.querySelector('button[form="add-tenant-form"]');

            if (!padSelect) return;

            padSelect.innerHTML = '<option value="">Loading pads...</option>';
            padSelect.disabled = true;
            if (submitBtn) submitBtn.disabled = true;

            try {
                const response = await fetch('<?= base_url('admin/api/pads/with-caretaker') ?>', {
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                });
                const data = await response.json();

                if (!data.success || !Array.isArray(data.data)) {
                    throw new Error(data.message || 'Failed to load pads');
                }

                const assignablePads = data.data.filter((pad) => {
                    const padStatus = String(pad.status || '').toLowerCase();
                    return padStatus !== 'occupied';
                });

                if (assignablePads.length === 0) {
                    padSelect.innerHTML = '<option value="">No pads with assigned caretaker available</option>';
                    padSelect.disabled = true;
                    if (submitBtn) submitBtn.disabled = true;
                    return;
                }

                padSelect.innerHTML = '<option value="">Select Pad</option>';
                assignablePads.forEach(pad => {
                    const option = document.createElement('option');
                    option.value = pad.pad_code || pad.id;
                    option.textContent = `${pad.pad_code} - ${pad.pad_name}`;
                    padSelect.appendChild(option);
                });

                padSelect.disabled = false;
                if (submitBtn) submitBtn.disabled = false;
            } catch (error) {
                console.error('Failed loading tenant pad options:', error);
                padSelect.innerHTML = '<option value="">Failed to load pads</option>';
                padSelect.disabled = true;
                if (submitBtn) submitBtn.disabled = true;
            }
        }

        // Open Add Tenant Modal
        function openAddTenantModal() {
            document.getElementById('add-tenant-modal').style.display = 'flex';
            loadTenantPadOptions();
        }
        
        // Close Add Tenant Modal
        function closeAddTenantModal() {
            document.getElementById('add-tenant-modal').style.display = 'none';
            document.getElementById('add-tenant-form').reset();
        }
        
        // Show notification
        function showNotification(message) {
            const notification = document.getElementById('notification');
            notification.querySelector('div:last-child').textContent = message;
            notification.classList.add('show');
            
            setTimeout(() => {
                notification.classList.remove('show');
            }, 3000);
        }
        
        // Handle Add Tenant Form Submit
        document.getElementById('add-tenant-form').addEventListener('submit', function(e) {
            e.preventDefault();

            const submitBtn = document.querySelector('button[form="add-tenant-form"]');
            const originalSubmitText = submitBtn ? submitBtn.innerHTML : '';

            const payload = {
                tenant_name: document.getElementById('tenant-name').value.trim(),
                tenant_phone: document.getElementById('tenant-contact').value.trim(),
                tenant_email: document.getElementById('tenant-email').value.trim(),
                pad_id: document.getElementById('tenant-pad').value,
                rental_status: document.getElementById('tenant-status').value,
                move_in_date: document.getElementById('tenant-movein').value,
                deposit_amount: document.getElementById('tenant-deposit').value,
                next_payment_month: document.getElementById('tenant-next-payment').value
            };

            if (submitBtn) {
                submitBtn.disabled = true;
                submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Registering...';
            }

            fetch('<?= base_url('admin/register-tenant') ?>', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify(payload)
            })
            .then((response) => response.json())
            .then((data) => {
                if (!data.success) {
                    throw new Error(data.message || 'Unable to register tenant.');
                }

                closeAddTenantModal();

                if (data.display_in_active_list !== false && data.tenant) {
                    tenantsData.unshift(data.tenant);
                    filteredTenants = [...tenantsData];
                    currentPage = 1;
                    renderTenantsTable();
                }

                showNotification(data.message || 'Tenant registered successfully.');

                if (data.tenant && data.tenant.id && data.display_in_active_list !== false) {
                    Swal.fire({
                        icon: 'question',
                        title: 'Send Default PIN Now?',
                        text: `Do you want to send a default PIN to ${data.tenant.name}?`,
                        showCancelButton: true,
                        confirmButtonColor: '#3b82f6',
                        cancelButtonColor: '#6b7280',
                        confirmButtonText: 'Yes, Send PIN',
                        cancelButtonText: 'Not now'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            sendDefaultPinToTenant(data.tenant);
                        }
                    });
                }
            })
            .catch((error) => {
                Swal.fire({
                    icon: 'error',
                    title: 'Registration Failed',
                    text: error.message || 'Failed to register tenant.',
                    confirmButtonColor: '#3b82f6'
                });
            })
            .finally(() => {
                if (submitBtn) {
                    submitBtn.disabled = false;
                    submitBtn.innerHTML = originalSubmitText;
                }
            });
        });

        function sendDefaultPinToTenant(tenant) {
            if (!tenant || !tenant.id) {
                return;
            }

            fetch('<?= base_url('admin/register-pin') ?>', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({
                    tenant_id: tenant.id,
                    tenant_name: tenant.name,
                    pad_id: tenant.padId
                })
            })
            .then((response) => response.json())
            .then((data) => {
                if (!data.success) {
                    throw new Error(data.message || 'Unable to send default PIN.');
                }

                Swal.fire({
                    icon: 'success',
                    title: 'Default PIN Sent',
                    html: `
                        <div style="text-align: left; padding: 1rem;">
                            <p style="margin: 0.5rem 0;"><strong>Tenant:</strong> ${tenant.name}</p>
                            <p style="margin: 0.5rem 0;"><strong>Pad:</strong> ${tenant.padName}</p>
                            <p style="margin: 0.5rem 0;"><strong>Default PIN:</strong> <span style="font-size: 1.1rem; font-weight: 700; color: #2563eb;">${data.default_pin || 'N/A'}</span></p>
                        </div>
                    `,
                    confirmButtonColor: '#3b82f6'
                });
            })
            .catch((error) => {
                Swal.fire({
                    icon: 'error',
                    title: 'PIN Send Failed',
                    text: error.message || 'Unable to send default PIN right now.',
                    confirmButtonColor: '#3b82f6'
                });
            });
        }
        
        // Load tenants
        function loadTenants() {
            renderTenantsTable();
        }
        
        // Load data when page loads
        document.addEventListener('DOMContentLoaded', function() {
            console.log('DOM Content Loaded');
            console.log('Modal element exists:', !!document.getElementById('tenant-details-modal'));
            console.log('Total tenants in data:', tenantsData.length);
            
            // Attach event listeners to modal buttons immediately
            const setPinBtn = document.getElementById('set-pin-btn');
            const changePinBtn = document.getElementById('change-pin-btn');
            const testClickBtn = document.getElementById('test-click-btn');
            const modal = document.getElementById('tenant-details-modal');
            const modalContent = modal ? modal.querySelector('.modal-content') : null;
            const closeButtons = document.querySelectorAll('.close-modal');
            
            console.log('=== ELEMENT DETECTION ===');
            console.log('Set PIN button found:', !!setPinBtn, setPinBtn);
            console.log('Change PIN button found:', !!changePinBtn, changePinBtn);
            console.log('Test button found:', !!testClickBtn, testClickBtn);
            console.log('Close buttons found:', closeButtons.length);
            console.log('Modal content found:', !!modalContent);
            
            // Add test button event listener
            if (testClickBtn) {
                console.log('Adding event listener to TEST button...');
                testClickBtn.addEventListener('click', function(e) {
                    console.log('🎉🎉🎉 TEST BUTTON CLICKED! 🎉🎉🎉');
                    alert('TEST BUTTON WORKS! JavaScript and events are functioning correctly.');
                }, true);
                console.log('✓ Event listener attached to TEST button');
            }
            
            // Add click detection on the entire modal content to see if clicks reach it
            if (modalContent) {
                modalContent.addEventListener('click', function(e) {
                    console.log('🎯 MODAL-CONTENT CLICKED!', e.target.tagName, e.target.id || e.target.className);
                }, true);
            }
            
            if (setPinBtn) {
                console.log('Adding event listener to SET PIN button...');
                console.log('Button computed style:', window.getComputedStyle(setPinBtn).pointerEvents);
                console.log('Button disabled:', setPinBtn.disabled);
                
                // Remove onclick attribute and use only event listener
                setPinBtn.removeAttribute('onclick');
                setPinBtn.addEventListener('click', function(e) {
                    console.log('=== SET PIN BUTTON CLICKED ===');
                    e.preventDefault();
                    e.stopPropagation();
                    
                    // Check if we have a tenant ID
                    if (!currentTenantId) {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: 'No tenant selected',
                            confirmButtonColor: '#3b82f6'
                        });
                        return;
                    }
                    
                    // Get tenant details
                    const tenant = tenantsData.find(t => String(t.id) === String(currentTenantId));
                    if (!tenant) {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: 'Tenant not found',
                            confirmButtonColor: '#3b82f6'
                        });
                        return;
                    }
                    
                    // Disable button and show loading state
                    const originalText = this.innerHTML;
                    this.disabled = true;
                    this.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Sending default PIN...';
                    
                    // Send PIN to Arduino
                    fetch('<?= base_url('admin/register-pin') ?>', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                        },
                        body: JSON.stringify({
                            tenant_id: currentTenantId,
                            tenant_name: tenant.name,
                            pad_id: tenant.padId
                        })
                    })
                    .then(response => response.json())
                    .then(data => {
                        this.disabled = false;
                        this.innerHTML = originalText;
                        
                        if (data.success) {
                            Swal.fire({
                                icon: 'success',
                                title: 'Default PIN Sent!',
                                html: `
                                    <div style="text-align: left; padding: 1rem;">
                                        <p style="margin: 0.5rem 0;"><strong>Tenant:</strong> ${tenant.name}</p>
                                        <p style="margin: 0.5rem 0;"><strong>Pad:</strong> ${tenant.padName}</p>
                                        <p style="margin: 0.5rem 0;"><strong>Default PIN:</strong> <span style="font-size: 1.1rem; font-weight: 700; color: #2563eb;">${data.default_pin || 'N/A'}</span></p>
                                        <p style="margin: 0.5rem 0;"><strong>Tenant Notification:</strong> Sent</p>
                                        <p style="margin: 0.5rem 0;"><strong>Arduino:</strong> ${data.arduino_offline ? 'Offline (PIN saved locally)' : 'Connected and PIN sent'}</p>
                                    </div>
                                `,
                                confirmButtonColor: '#3b82f6',
                                confirmButtonText: 'Great!'
                            });
                            
                            // Hide Set PIN button, show Change PIN button
                            setPinBtn.style.display = 'none';
                            changePinBtn.style.display = 'block';
                            document.getElementById('pin-status-text').textContent = 'Default PIN already sent. You can resend a new default PIN anytime.';
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: 'Send Failed',
                                text: data.message || 'Unknown error',
                                confirmButtonColor: '#3b82f6'
                            });
                        }
                    })
                    .catch(error => {
                        this.disabled = false;
                        this.innerHTML = originalText;
                        console.error('Error:', error);
                        Swal.fire({
                            icon: 'error',
                            title: 'Connection Error',
                            text: 'Error sending PIN to Arduino: ' + error.message,
                            confirmButtonColor: '#3b82f6'
                        });
                    });
                }, true);
                console.log('✓ Event listener attached to SET PIN button');
                
                // Test click detection directly on button
                setPinBtn.addEventListener('mousedown', function(e) {
                    console.log('🖱️ SET PIN BUTTON MOUSEDOWN DETECTED');
                }, true);
                setPinBtn.addEventListener('mouseup', function(e) {
                    console.log('🖱️ SET PIN BUTTON MOUSEUP DETECTED');
                }, true);
            }
            
            // Change PIN button event listener
            if (changePinBtn) {
                console.log('Adding event listener to CHANGE PIN button...');
                changePinBtn.addEventListener('click', function(e) {
                    console.log('=== CHANGE PIN BUTTON CLICKED ===');
                    e.preventDefault();
                    e.stopPropagation();
                    
                    // Check if we have a tenant ID
                    if (!currentTenantId) {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: 'No tenant selected',
                            confirmButtonColor: '#3b82f6'
                        });
                        return;
                    }
                    
                    // Get tenant details
                    const tenant = tenantsData.find(t => String(t.id) === String(currentTenantId));
                    if (!tenant) {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: 'Tenant not found',
                            confirmButtonColor: '#3b82f6'
                        });
                        return;
                    }
                    
                    // Confirm before changing PIN
                    Swal.fire({
                        icon: 'warning',
                        title: 'Resend Default PIN?',
                        html: `
                            <div style="text-align: left; padding: 1rem;">
                                <p style="margin: 0.5rem 0;"><strong>Tenant:</strong> ${tenant.name}</p>
                                <p style="margin: 0.5rem 0;"><strong>Pad:</strong> ${tenant.padName}</p>
                                <p style="margin: 1rem 0 0 0; color: #ef4444;">This will replace the previous PIN with a new default PIN.</p>
                            </div>
                        `,
                        showCancelButton: true,
                        confirmButtonColor: '#f59e0b',
                        cancelButtonColor: '#6b7280',
                        confirmButtonText: 'Yes, Resend',
                        cancelButtonText: 'Cancel'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            // Disable button and show loading state
                            const originalText = changePinBtn.innerHTML;
                            changePinBtn.disabled = true;
                            changePinBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Resending...';
                            
                            // Send change PIN request to Arduino
                            fetch('<?= base_url('admin/change-pin') ?>', {
                                method: 'POST',
                                headers: {
                                    'Content-Type': 'application/json',
                                },
                                body: JSON.stringify({
                                    tenant_id: currentTenantId,
                                    tenant_name: tenant.name,
                                    pad_id: tenant.padId
                                })
                            })
                            .then(response => response.json())
                            .then(data => {
                                changePinBtn.disabled = false;
                                changePinBtn.innerHTML = originalText;
                                
                                if (data.success) {
                                    Swal.fire({
                                        icon: 'success',
                                        title: 'Default PIN Resent!',
                                        html: `
                                            <div style="text-align: left; padding: 1rem;">
                                                <p style="margin: 0.5rem 0;"><strong>Tenant:</strong> ${tenant.name}</p>
                                                <p style="margin: 0.5rem 0;"><strong>Pad:</strong> ${tenant.padName}</p>
                                                <p style="margin: 0.5rem 0;"><strong>New Default PIN:</strong> <span style="font-size: 1.1rem; font-weight: 700; color: #d97706;">${data.default_pin || 'N/A'}</span></p>
                                                <p style="margin: 0.5rem 0;"><strong>Tenant Notification:</strong> Sent</p>
                                            </div>
                                        `,
                                        confirmButtonColor: '#3b82f6',
                                        confirmButtonText: 'Great!'
                                    });
                                    document.getElementById('pin-status-text').textContent = 'Default PIN already sent. You can resend a new default PIN anytime.';
                                } else {
                                    Swal.fire({
                                        icon: 'error',
                                        title: 'Resend Failed',
                                        text: data.message || 'Unknown error',
                                        confirmButtonColor: '#3b82f6'
                                    });
                                }
                            })
                            .catch(error => {
                                changePinBtn.disabled = false;
                                changePinBtn.innerHTML = originalText;
                                console.error('Error:', error);
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Connection Error',
                                    text: 'Error changing PIN: ' + error.message,
                                    confirmButtonColor: '#3b82f6'
                                });
                            });
                        }
                    });
                }, true);
                console.log('✓ Event listener attached to CHANGE PIN button');
            }
            
            // Fingerprint Management Button Handlers
            const enrollFingerprintBtn = document.getElementById('enroll-fingerprint-btn');
            const reEnrollFingerprintBtn = document.getElementById('re-enroll-fingerprint-btn');
            const householdFingerprintBtn = document.getElementById('household-fingerprint-btn');
            const toggleFingerprintAccessBtn = document.getElementById('toggle-fingerprint-access-btn');
            const deleteFingerprintBtn = document.getElementById('delete-fingerprint-btn');
            
            console.log('Fingerprint buttons found:', {
                enroll: !!enrollFingerprintBtn,
                reEnroll: !!reEnrollFingerprintBtn,
                toggle: !!toggleFingerprintAccessBtn,
                delete: !!deleteFingerprintBtn
            });
            
            if (enrollFingerprintBtn) {
                enrollFingerprintBtn.addEventListener('click', function(e) {
                    console.log('=== REGISTER FINGER BUTTON CLICKED ===');
                    e.preventDefault();
                    e.stopPropagation();

                    startFingerprintEnrollment('primary');
                }, true);
            }
            
            if (reEnrollFingerprintBtn) {
                reEnrollFingerprintBtn.addEventListener('click', function(e) {
                    console.log('=== RE-REGISTER FINGER BUTTON CLICKED ===');
                    e.preventDefault();
                    e.stopPropagation();

                    startFingerprintEnrollment('primary');
                }, true);
            }

            if (householdFingerprintBtn) {
                householdFingerprintBtn.addEventListener('click', function(e) {
                    console.log('=== REGISTER HOUSEHOLD FINGER BUTTON CLICKED ===');
                    e.preventDefault();
                    e.stopPropagation();

                    startFingerprintEnrollment('household');
                }, true);
            }

            if (toggleFingerprintAccessBtn) {
                toggleFingerprintAccessBtn.addEventListener('click', function(e) {
                    console.log('=== TOGGLE FINGERPRINT ACCESS BUTTON CLICKED ===');
                    e.preventDefault();
                    e.stopPropagation();
                    toggleFingerprintAccessState();
                }, true);
            }
            
            if (deleteFingerprintBtn) {
                deleteFingerprintBtn.addEventListener('click', function(e) {
                    console.log('=== DELETE FINGERPRINT BUTTON CLICKED ===');
                    e.preventDefault();
                    e.stopPropagation();
                    
                    const tenant = tenantsData.find(t => String(t.id) === String(currentTenantId));
                    if (!tenant) {
                        Swal.fire({ icon: 'error', title: 'Error', text: 'Tenant not found' });
                        return;
                    }
                    
                    window.deleteFingerprintForTenant(tenant);
                }, true);
            }
            
            closeButtons.forEach((btn, idx) => {
                console.log(`Adding event listener to close button ${idx}...`);
                // Check if this button belongs to the Access Logs modal
                const accessLogsModal = document.getElementById('access-logs-modal');
                const isAccessLogsButton = accessLogsModal && accessLogsModal.contains(btn);
                
                if (!isAccessLogsButton) {
                    // Only remove onclick for non-Access Logs modal buttons
                    btn.removeAttribute('onclick');
                    btn.addEventListener('click', function(e) {
                        console.log('=== CLOSE BUTTON CLICKED ===');
                        e.preventDefault();
                        e.stopPropagation();
                        closeTenantDetailsModal();
                    }, true);
                    console.log(`✓ Event listener attached to close button ${idx}`);
                } else {
                    console.log(`✓ Access Logs close button ${idx} kept onclick handler`);
                }
            });
            
            // Click on modal backdrop to close
            if (modal) {
                modal.addEventListener('click', function(e) {
                    if (e.target === modal) {
                        console.log('=== MODAL BACKDROP CLICKED ===');
                        closeTenantDetailsModal();
                    }
                });
            }
            
            // Test if ANY clicks are registering
            document.addEventListener('click', function(e) {
                console.log('📍 GLOBAL CLICK:', e.target.tagName, e.target.id || e.target.className);
            }, true);
            
            // Test if we can find the buttons
            const buttons = document.querySelectorAll('.action-btn-view');
            console.log('Found View Details buttons:', buttons.length);
            buttons.forEach((btn, idx) => {
                console.log(`Button ${idx}:`, btn.onclick, btn.getAttribute('onclick'));
            });
            
            // Don't call loadTenants() because it overwrites the PHP-generated table
            // The PHP table is already correctly rendered with the right columns
            // loadTenants();
        });
        
        // Test function to show modal directly
        window.testShowModal = function() {
            console.log('Testing modal display...');
            const modal = document.getElementById('tenant-details-modal');
            if (modal) {
                console.log('Modal found, adding show class');
                modal.classList.add('show');
                console.log('Modal classes:', modal.className);
                console.log('Modal computed display:', window.getComputedStyle(modal).display);
            } else {
                console.error('Modal not found!');
            }
        };

        // ==================== ACCESS LOGS MODAL FUNCTIONS ====================
        let accessLogsTenantId = null;
        let accessLogsTenantName = null;
        let accessLogsPadId = null;
        let modalAccessLogsData = [];
        let modalLogsCurrentPage = 1;
        let modalLogsItemsPerPage = 10;
        let modalAutoRefreshInterval = null;

        window.openAccessLogsModal = function(tenantId, tenantName, padId) {
            accessLogsTenantId = tenantId;
            accessLogsTenantName = tenantName;
            accessLogsPadId = padId;
            
            document.getElementById('logs-tenant-name').textContent = tenantName;
            document.getElementById('logs-pad-id').textContent = padId;
            document.getElementById('access-logs-modal').style.display = 'flex';
            document.body.style.overflow = 'hidden';
            
            loadAccessLogsForTenant(tenantId);
        }

        window.closeAccessLogsModal = function() {
            document.getElementById('access-logs-modal').style.display = 'none';
            document.body.style.overflow = 'auto';
            
            // Stop auto-refresh if enabled
            if (modalAutoRefreshInterval) {
                clearInterval(modalAutoRefreshInterval);
                modalAutoRefreshInterval = null;
                document.getElementById('modal-auto-refresh-checkbox').checked = false;
            }
            
            accessLogsTenantId = null;
            accessLogsTenantName = null;
            accessLogsPadId = null;
            modalAccessLogsData = [];
        }

        function loadAccessLogsForTenant(tenantId) {
            fetch(`<?php echo site_url('admin/get-access-logs'); ?>`)
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        // Filter logs for the specific tenant
                        modalAccessLogsData = data.logs.filter(log => log.tenant_id == tenantId);
                        console.log(`Loaded ${modalAccessLogsData.length} logs for tenant ${tenantId}`);
                        renderModalAccessLogs();
                    } else {
                        console.error('Failed to load access logs:', data.message);
                        document.getElementById('modal-access-logs-table').innerHTML = `
                            <tr>
                                <td colspan="6" style="text-align: center; padding: 2rem; color: #ef4444;">
                                    <i class="fas fa-exclamation-circle" style="font-size: 2rem;"></i>
                                    <p style="margin-top: 0.5rem;">Failed to load access logs</p>
                                </td>
                            </tr>
                        `;
                    }
                })
                .catch(error => {
                    console.error('Error loading access logs:', error);
                    document.getElementById('modal-access-logs-table').innerHTML = `
                        <tr>
                            <td colspan="6" style="text-align: center; padding: 2rem; color: #ef4444;">
                                <i class="fas fa-exclamation-circle" style="font-size: 2rem;"></i>
                                <p style="margin-top: 0.5rem;">Error loading access logs</p>
                            </td>
                        </tr>
                    `;
                });
        }

        function parseAccessLogDateTime(log) {
            if (!log || typeof log !== 'object') {
                return null;
            }

            const accessDate = String(log.access_date || '').trim();
            const accessTime = String(log.access_time || '').trim();

            if (accessDate !== '') {
                const combined = accessTime !== '' ? `${accessDate}T${accessTime}` : `${accessDate}T00:00:00`;
                const parsedCombined = new Date(combined);
                if (!isNaN(parsedCombined.getTime())) {
                    return parsedCombined;
                }
            }

            const createdAt = String(log.created_at || log.timestamp || '').trim();
            if (createdAt !== '') {
                const normalized = createdAt.includes(' ') ? createdAt.replace(' ', 'T') : createdAt;
                const parsedCreatedAt = new Date(normalized);
                if (!isNaN(parsedCreatedAt.getTime())) {
                    return parsedCreatedAt;
                }
            }

            return null;
        }

        function formatAccessLogDate(log) {
            const parsedDate = parseAccessLogDateTime(log);
            if (parsedDate) {
                return parsedDate.toLocaleDateString('en-US', {
                    month: 'short',
                    day: 'numeric',
                    year: 'numeric'
                });
            }

            const rawDate = String(log?.access_date || '').trim();
            return rawDate !== '' ? rawDate : 'N/A';
        }

        function formatAccessLogTime(log, includeSeconds = false) {
            const parsedDate = parseAccessLogDateTime(log);
            if (parsedDate) {
                return parsedDate.toLocaleTimeString('en-US', includeSeconds
                    ? { hour: '2-digit', minute: '2-digit', second: '2-digit' }
                    : { hour: '2-digit', minute: '2-digit' });
            }

            const rawTime = String(log?.access_time || '').trim();
            return rawTime !== '' ? rawTime : 'N/A';
        }

        function renderModalAccessLogs() {
            const tableBody = document.getElementById('modal-access-logs-table');
            const searchTerm = '';
            
            // Filter by search term
            let filteredLogs = modalAccessLogsData;
            if (searchTerm) {
                filteredLogs = modalAccessLogsData.filter(log => {
                    return (log.id && log.id.toString().includes(searchTerm)) ||
                           (log.access_type && log.access_type.toLowerCase().includes(searchTerm)) ||
                           (log.status && log.status.toLowerCase().includes(searchTerm)) ||
                           (log.pad_id && log.pad_id.toLowerCase().includes(searchTerm));
                });
            }
            
            if (filteredLogs.length === 0) {
                tableBody.innerHTML = `
                    <tr>
                        <td colspan="6" style="text-align: center; padding: 2rem; color: #64748b;">
                            <i class="fas fa-info-circle" style="font-size: 2rem; color: #cbd5e1;"></i>
                            <p style="margin-top: 0.5rem;">No access logs found for this tenant</p>
                        </td>
                    </tr>
                `;
                updateModalLogsPagination(0);
                return;
            }
            
            // Pagination
            const start = (modalLogsCurrentPage - 1) * modalLogsItemsPerPage;
            const end = start + modalLogsItemsPerPage;
            const paginatedLogs = filteredLogs.slice(start, end);
            
            tableBody.innerHTML = paginatedLogs.map(log => {
                const statusClass = log.status === 'success' || log.status === 'granted' ? 
                    'bg-green-100 text-green-700' : 'bg-red-100 text-red-700';
                const statusText = log.status === 'success' || log.status === 'granted' ? 
                    'Granted' : 'Denied';
                const displayDate = formatAccessLogDate(log);
                const displayTime = formatAccessLogTime(log);
                
                // Format pad name
                let padName = log.pad_id || 'Unknown';
                if (padName && padName !== 'Unknown' && !padName.toLowerCase().startsWith('pad')) {
                    padName = 'Pad ' + padName;
                }
                
                // Format access type with icon
                let accessTypeDisplay = '';
                const accessType = (log.access_type || 'keypad').toLowerCase();
                if (accessType === 'fingerprint') {
                    accessTypeDisplay = '<span style="color: #059669;"><i class="fas fa-fingerprint"></i> Fingerprint</span>';
                } else {
                    accessTypeDisplay = '<span style="color: #3b82f6;"><i class="fas fa-keyboard"></i> PIN</span>';
                }
                
                return `
                    <tr>
                        <td style="font-weight: 600;">#${log.id}</td>
                        <td>${displayDate}</td>
                        <td>${displayTime}</td>
                        <td>${padName}</td>
                        <td>${accessTypeDisplay}</td>
                        <td><span class="${statusClass}" style="padding: 0.25rem 0.75rem; border-radius: 4px; font-size: 0.875rem; font-weight: 600;">${statusText}</span></td>
                    </tr>
                `;
            }).join('');
            
            updateModalLogsPagination(filteredLogs.length);
        }

        function updateModalLogsPagination(totalItems) {
            const totalPages = Math.ceil(totalItems / modalLogsItemsPerPage);
            const start = totalItems === 0 ? 0 : (modalLogsCurrentPage - 1) * modalLogsItemsPerPage + 1;
            const end = Math.min(modalLogsCurrentPage * modalLogsItemsPerPage, totalItems);
            
            document.getElementById('modal-logs-start-item').textContent = start;
            document.getElementById('modal-logs-end-item').textContent = end;
            document.getElementById('modal-logs-total-items').textContent = totalItems;
            
            const paginationControls = document.getElementById('modal-logs-pagination-controls');
            paginationControls.innerHTML = '';
            
            if (totalPages <= 1) return;
            
            for (let i = 1; i <= totalPages; i++) {
                const button = document.createElement('button');
                button.textContent = i;
                button.className = 'pagination-btn' + (i === modalLogsCurrentPage ? ' active' : '');
                button.onclick = () => {
                    modalLogsCurrentPage = i;
                    renderModalAccessLogs();
                };
                paginationControls.appendChild(button);
            }
        }

        window.changeModalLogsItemsPerPage = function() {
            modalLogsItemsPerPage = parseInt(document.getElementById('modal-logs-items-per-page').value);
            modalLogsCurrentPage = 1;
            renderModalAccessLogs();
        }

        window.refreshModalAccessLogs = function() {
            if (accessLogsTenantId) {
                loadAccessLogsForTenant(accessLogsTenantId);
            }
        }

        window.toggleModalAutoRefresh = function() {
            const checkbox = document.getElementById('modal-auto-refresh-checkbox');
            if (checkbox.checked) {
                modalAutoRefreshInterval = setInterval(window.refreshModalAccessLogs, 5000);
            } else {
                if (modalAutoRefreshInterval) {
                    clearInterval(modalAutoRefreshInterval);
                    modalAutoRefreshInterval = null;
                }
            }
        }

        // Search input for modal (disabled — replaced by Export PDF)
        // The search box is hidden; export PDF is used instead.
        function exportAccessLogsPDF() {
            if (!modalAccessLogsData || modalAccessLogsData.length === 0) {
                alert('No access logs to export.');
                return;
            }
            const tenantName = document.getElementById('modal-tenant-name') ?
                document.getElementById('modal-tenant-name').textContent.trim() :
                (currentModalTenant ? (currentModalTenant.name || 'Tenant') : 'Tenant');
            const padId = currentModalTenant ? (currentModalTenant.pad_id || currentModalTenant.padId || '') : '';
            const printDate = new Date().toLocaleDateString('en-US', {year:'numeric',month:'long',day:'numeric'});
            let rows = modalAccessLogsData.map(log => {
                const date = formatAccessLogDate(log);
                const time = formatAccessLogTime(log, true);
                const loc  = log.pad_id ? 'Pad ' + log.pad_id : (log.location || 'N/A');
                const type = log.access_type || 'N/A';
                const stat = log.status || 'N/A';
                return `<tr><td>${log.id||''}</td><td>${date}</td><td>${time}</td><td>${loc}</td><td>${type}</td><td>${stat}</td></tr>`;
            }).join('');
            const html = `<!DOCTYPE html><html><head><title>Access Logs - ${tenantName}</title>
            <style>body{font-family:Arial,sans-serif;margin:30px;color:#1e3a5f}h2{color:#1e3a5f}table{width:100%;border-collapse:collapse;margin-top:16px}th{background:#1e3a5f;color:#fff;padding:8px 10px;text-align:left;font-size:12px}td{padding:7px 10px;border-bottom:1px solid #e2e8f0;font-size:12px}tr:nth-child(even)td{background:#f8fafc}.footer{margin-top:20px;font-size:11px;color:#64748b;text-align:right}</style>
            </head><body>
            <h2><span style="font-size:18px;">&#128272;</span> Biometric Access Logs</h2>
            <p style="margin:4px 0;"><strong>Tenant:</strong> ${tenantName} &nbsp;&nbsp; <strong>Pad:</strong> ${padId ? 'Pad '+padId : 'N/A'}</p>
            <p style="margin:4px 0 12px;"><strong>Exported:</strong> ${printDate}</p>
            <table><thead><tr><th>Log ID</th><th>Date</th><th>Time</th><th>Location</th><th>Access Type</th><th>Status</th></tr></thead><tbody>${rows}</tbody></table>
            <div class="footer">Total: ${modalAccessLogsData.length} record(s)</div>
            </body></html>`;
            const win = window.open('', '_blank');
            win.document.write(html);
            win.document.close();
            win.focus();
            setTimeout(() => { win.print(); }, 400);
        }

        // ==================== FINGERPRINT MANAGEMENT FUNCTIONS ====================
        function toggleFingerprintAccessState() {
            if (!currentTenantId) {
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'No tenant selected',
                    confirmButtonColor: '#3b82f6'
                });
                return;
            }

            const tenant = getTenantById(currentTenantId);
            if (!tenant) {
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'Tenant not found',
                    confirmButtonColor: '#3b82f6'
                });
                return;
            }

            if (!tenant.fingerprintId) {
                Swal.fire({
                    icon: 'warning',
                    title: 'No Fingerprint Registered',
                    text: 'Register a fingerprint first before toggling access.',
                    confirmButtonColor: '#3b82f6'
                });
                return;
            }

            const currentlyEnabled = tenant.fingerprintAccessEnabled !== false;
            const targetEnabled = !currentlyEnabled;

            Swal.fire({
                icon: targetEnabled ? 'question' : 'warning',
                title: targetEnabled ? 'Enable Fingerprint Access?' : 'Disable Fingerprint Access?',
                html: `
                    <div style="text-align: left; padding: 1rem;">
                        <p style="margin: 0.5rem 0;"><strong>Tenant:</strong> ${tenant.name}</p>
                        <p style="margin: 0.5rem 0;"><strong>Pad:</strong> ${tenant.padName}</p>
                        <p style="margin: 0.5rem 0;"><strong>Fingerprint ID:</strong> ${tenant.fingerprintId}</p>
                        <p style="margin: 1rem 0 0 0; color: ${targetEnabled ? '#065f46' : '#92400e'};">
                            ${targetEnabled
                                ? 'Saved fingerprints will work again immediately after enabling.'
                                : 'Saved fingerprints will be blocked from door access until re-enabled.'}
                        </p>
                    </div>
                `,
                showCancelButton: true,
                confirmButtonColor: targetEnabled ? '#059669' : '#d97706',
                cancelButtonColor: '#6b7280',
                confirmButtonText: targetEnabled ? 'Yes, Enable' : 'Yes, Disable',
                cancelButtonText: 'Cancel'
            }).then((result) => {
                if (!result.isConfirmed) {
                    return;
                }

                const toggleBtn = document.getElementById('toggle-fingerprint-access-btn');
                const originalButtonHtml = toggleBtn ? toggleBtn.innerHTML : '';
                if (toggleBtn) {
                    toggleBtn.disabled = true;
                    toggleBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Updating...';
                }

                fetch('<?= site_url('admin/toggle-fingerprint-access') ?>', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify({
                        tenant_id: tenant.id,
                        enabled: targetEnabled
                    })
                })
                .then((response) => response.json())
                .then((data) => {
                    if (toggleBtn) {
                        toggleBtn.disabled = false;
                        toggleBtn.innerHTML = originalButtonHtml;
                    }

                    if (!data.success) {
                        Swal.fire({
                            icon: 'error',
                            title: 'Update Failed',
                            text: data.message || 'Unable to update fingerprint access state.',
                            confirmButtonColor: '#3b82f6'
                        });
                        return;
                    }

                    tenant.fingerprintAccessEnabled = targetEnabled;
                    renderTenantFingerprintState(tenant);

                    Swal.fire({
                        icon: data.device_synced === false ? 'warning' : 'success',
                        title: targetEnabled ? 'Fingerprint Access Enabled' : 'Fingerprint Access Disabled',
                        text: data.message || 'Fingerprint access state updated.',
                        confirmButtonColor: '#3b82f6'
                    });
                })
                .catch((error) => {
                    if (toggleBtn) {
                        toggleBtn.disabled = false;
                        toggleBtn.innerHTML = originalButtonHtml;
                    }

                    Swal.fire({
                        icon: 'error',
                        title: 'Connection Error',
                        text: 'Error updating fingerprint access: ' + error.message,
                        confirmButtonColor: '#3b82f6'
                    });
                });
            });
        }

        function startFingerprintEnrollment(registrationType = 'primary') {
            if (!currentTenantId) {
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'No tenant selected',
                    confirmButtonColor: '#3b82f6'
                });
                return;
            }

            const tenant = tenantsData.find(t => String(t.id) === String(currentTenantId));
            if (!tenant) {
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'Tenant not found',
                    confirmButtonColor: '#3b82f6'
                });
                return;
            }

            const isHouseholdRegistration = registrationType === 'household';
            const titleText = isHouseholdRegistration ? 'Register Household Fingerprint' : 'Register Fingerprint';
            const actionText = isHouseholdRegistration ? 'Start Household Register' : 'Start Fingerprint Register';
            const registrantInput = isHouseholdRegistration
                ? `
                    <div style="margin-top: 1rem;">
                        <label for="household-member-name-input" style="display: block; margin-bottom: 0.45rem; font-size: 0.88rem; font-weight: 700; color: #1e293b;">Name of person to register</label>
                        <input id="household-member-name-input" type="text" placeholder="Enter full name" style="width: 100%; padding: 0.62rem 0.72rem; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 0.92rem;" />
                    </div>
                `
                : '';
            const fingerTypeInput = `
                    <div style="margin-top: 1rem;">
                        <label for="finger-type-select" style="display: block; margin-bottom: 0.45rem; font-size: 0.88rem; font-weight: 700; color: #1e293b;">Finger Type</label>
                        <select id="finger-type-select" style="width: 100%; padding: 0.62rem 0.72rem; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 0.92rem; background: #fff;">
                            <option value="">Select finger type</option>
                            <option value="thumb">Thumb</option>
                            <option value="index">Index</option>
                            <option value="middle">Middle</option>
                            <option value="ring">Ring</option>
                            <option value="pinky">Pinky</option>
                        </select>
                    </div>
                `;
            const approvalReminder = isHouseholdRegistration
                ? `
                    <p style="margin: 1rem 0 0 0; padding: 0.75rem; background: #eef2ff; border-left: 4px solid #4f46e5; border-radius: 4px; font-size: 0.9rem; color: #3730a3;">
                        <i class="fas fa-user-check"></i>
                        Customer must tap <strong>Allow</strong> in notifications before this can proceed.
                    </p>
                `
                : '';

            Swal.fire({
                icon: 'info',
                title: titleText,
                html: `
                    <div style="text-align: left; padding: 1rem;">
                        <p style="margin: 0.5rem 0;"><strong>Tenant:</strong> ${tenant.name}</p>
                        <p style="margin: 0.5rem 0;"><strong>Pad:</strong> ${tenant.padName}</p>
                        <hr style="margin: 1rem 0; border: none; border-top: 1px solid #e2e8f0;">
                        <p style="margin: 1rem 0 0.5rem 0; font-weight: 600; color: #1e293b;">Instructions:</p>
                        <ol style="margin: 0.5rem 0 0.5rem 1.5rem; color: #64748b; font-size: 0.95rem;">
                            <li>Click "Start Fingerprint Register" to begin</li>
                            <li>Place finger on sensor when prompted</li>
                            <li>Hold finger steady for 5 seconds</li>
                            <li>Wait for confirmation message</li>
                        </ol>
                        <p style="margin: 1rem 0 0 0; padding: 0.75rem; background: #fef3c7; border-left: 4px solid #f59e0b; border-radius: 4px; font-size: 0.9rem;">
                            <i class="fas fa-exclamation-triangle" style="color: #f59e0b;"></i>
                            Make sure the fingerprint sensor is connected and ready
                        </p>
                        ${fingerTypeInput}
                        ${registrantInput}
                        ${approvalReminder}
                    </div>
                `,
                showCancelButton: true,
                confirmButtonColor: '#10b981',
                cancelButtonColor: '#6b7280',
                confirmButtonText: `<i class="fas fa-fingerprint"></i> ${actionText}`,
                cancelButtonText: 'Cancel',
                preConfirm: () => {
                    const fingerTypeElement = document.getElementById('finger-type-select');
                    const fingerLabel = (fingerTypeElement ? fingerTypeElement.value : '').trim();
                    if (fingerLabel === '') {
                        Swal.showValidationMessage('Please select a finger type before continuing.');
                        return false;
                    }

                    if (!isHouseholdRegistration) {
                        return {
                            householdRegistrantName: '',
                            fingerLabel: fingerLabel,
                        };
                    }

                    const inputElement = document.getElementById('household-member-name-input');
                    const registrantName = (inputElement ? inputElement.value : '').trim();
                    if (registrantName === '') {
                        Swal.showValidationMessage('Please enter the household registrant name before continuing.');
                        return false;
                    }

                    return {
                        householdRegistrantName: registrantName,
                        fingerLabel: fingerLabel,
                    };
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    const selectedValues = result.value && typeof result.value === 'object' ? result.value : {};
                    const householdRegistrantName = isHouseholdRegistration
                        ? String(selectedValues.householdRegistrantName || '').trim()
                        : '';
                    const fingerLabel = String(selectedValues.fingerLabel || '').trim();
                    window.enrollFingerprintForTenant(tenant, registrationType, householdRegistrantName, fingerLabel);
                }
            });
        }

        window.enrollFingerprintForTenant = function(tenant, registrationType = 'primary', householdRegistrantName = '', fingerLabel = '') {
            const isHouseholdRegistration = registrationType === 'household';
            console.log('Registering fingerprint for tenant:', tenant, registrationType, householdRegistrantName, fingerLabel);
            
            fetch('<?= base_url('admin/enroll-fingerprint') ?>', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({
                    tenant_id: tenant.id,
                    tenant_name: tenant.name,
                    pad_id: tenant.padId,
                    registration_type: registrationType,
                    household_member_name: householdRegistrantName,
                    finger_label: fingerLabel
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    const assignedFingerprintId = data.fingerprint_id;
                    console.log('✅ Backend assigned fingerprint ID:', assignedFingerprintId);
                    
                    Swal.fire({
                        icon: 'info',
                        title: isHouseholdRegistration ? 'Household Registration in Progress' : 'Fingerprint Registration in Progress',
                        html: `
                            <div style="text-align: center; padding: 1.5rem;">
                                <div style="margin: 1rem 0;">
                                    <i class="fas fa-fingerprint fa-4x" style="color: #3b82f6; animation: pulse 2s infinite;"></i>
                                </div>
                                <h3 style="color: #1e293b; margin: 1rem 0;">Go to the Device Now</h3>
                                <p style="color: #64748b; font-size: 1rem; margin: 0.5rem 0;">Tenant: <strong>${tenant.name}</strong></p>
                                ${isHouseholdRegistration ? `<p style="color: #64748b; font-size: 1rem; margin: 0.5rem 0;">Registrant: <strong>${householdRegistrantName}</strong></p>` : ''}
                                <p style="color: #64748b; font-size: 1rem; margin: 0.5rem 0;">Finger Type: <strong>${fingerLabel ? (fingerLabel.charAt(0).toUpperCase() + fingerLabel.slice(1)) : 'N/A'}</strong></p>
                                <p style="color: #64748b; font-size: 1rem; margin: 0.5rem 0;">Fingerprint ID: <strong>${assignedFingerprintId}</strong></p>
                                <div style="margin: 2rem 0; padding: 1.5rem; background: #eff6ff; border-radius: 12px; border-left: 4px solid #3b82f6;">
                                    <h4 style="color: #1e40af; margin: 0 0 1rem 0;">
                                        <i class="fas fa-info-circle"></i> Follow These Steps:
                                    </h4>
                                    <ol style="text-align: left; color: #475569; line-height: 1.8; padding-left: 1.5rem; margin: 0;">
                                        <li><strong>Step 1:</strong> Place finger on sensor</li>
                                        <li><strong>Step 2:</strong> Hold finger steady for <span style="color: #10b981; font-weight: bold;">5 SECONDS</span></li>
                                        <li><strong>Step 3:</strong> Wait for <span style="color: #10b981; font-weight: bold;">5 BEEPS</span></li>
                                    </ol>
                                </div>
                            </div>
                        `,
                        showConfirmButton: false,
                        showCancelButton: true,
                        cancelButtonText: '<i class="fas fa-times"></i> Cancel',
                        allowOutsideClick: false
                    });
                    
                    // Poll for fingerprint registration completion
                    let pollCount = 0;
                    const maxPolls = 30;
                    const enrollmentStatusUrl = '<?= esc(esp32_base_url('enrollment-status')) ?>';
                    const registerStatusUrl = '<?= esc(esp32_base_url('register-status')) ?>';
                    const preferredStatusEndpoint = data.status_endpoint || 'enrollment-status';
                    const statusUrls = preferredStatusEndpoint === 'register-status'
                        ? [registerStatusUrl, enrollmentStatusUrl]
                        : [enrollmentStatusUrl, registerStatusUrl];

                    function fetchFingerprintStatus(urlIndex = 0) {
                        return fetch(statusUrls[urlIndex]).then(response => {
                            // Firmware compatibility: some builds expose /register-status instead of /enrollment-status.
                            if (response.status === 404 && urlIndex + 1 < statusUrls.length) {
                                return fetchFingerprintStatus(urlIndex + 1);
                            }
                            return response;
                        });
                    }

                    let hasSeenEnrollmentProgress = false;

                    const pollInterval = setInterval(() => {
                        pollCount++;
                        fetchFingerprintStatus()
                            .then(response => response.json())
                            .then(statusData => {
                                const normalizedStatus = String(statusData.status || '').toLowerCase();

                                if (normalizedStatus === 'in_progress') {
                                    hasSeenEnrollmentProgress = true;
                                    return;
                                }

                                if (normalizedStatus === 'success') {
                                    const reportedFingerprintId = Number(statusData.fingerprint_id || 0);
                                    const hasConfirmedDeviceId = reportedFingerprintId > 0;

                                    if (!hasSeenEnrollmentProgress && !hasConfirmedDeviceId) {
                                        console.warn('Ignoring stale success status before enrollment starts:', statusData);
                                        return;
                                    }

                                    const fallbackFingerprintId = Number(assignedFingerprintId || 0);
                                    const resolvedFingerprintId = hasConfirmedDeviceId ? reportedFingerprintId : fallbackFingerprintId;

                                    if (resolvedFingerprintId <= 0) {
                                        console.warn('Ignoring success status with invalid fingerprint ID:', statusData);
                                        return;
                                    }

                                    clearInterval(pollInterval);
                                    // Arduino confirmed fingerprint registration, now save to database.
                                    fetch('<?= base_url('admin/save-fingerprint-to-db') ?>', {
                                        method: 'POST',
                                        headers: { 'Content-Type': 'application/json' },
                                        body: JSON.stringify({
                                            tenant_id: tenant.id,
                                            tenant_name: tenant.name,
                                            pad_id: tenant.padId,
                                            fingerprint_id: resolvedFingerprintId,
                                            registration_type: registrationType,
                                            approval_grant_id: data.approval_grant_id || 0,
                                            household_member_name: householdRegistrantName,
                                            finger_label: fingerLabel
                                        })
                                    })
                                    .then(r => r.json())
                                    .then(dbResult => {
                                        Swal.close();
                                        if (dbResult.success) {
                                            Swal.fire({
                                                icon: 'success',
                                                title: isHouseholdRegistration ? 'Household Fingerprint Registered!' : 'Fingerprint Registered!',
                                                html: `
                                                    <p style="margin:0;">${isHouseholdRegistration
                                                        ? `Successfully registered household fingerprint for ${householdRegistrantName}`
                                                        : `Successfully registered fingerprint for ${tenant.name}`}
                                                    </p>
                                                    <p style="margin:0.5rem 0 0 0; color:#64748b; font-size:0.92rem;">Finger Type: <strong>${fingerLabel ? (fingerLabel.charAt(0).toUpperCase() + fingerLabel.slice(1)) : 'N/A'}</strong></p>
                                                `,
                                                confirmButtonColor: '#10b981'
                                            }).then(() => { location.reload(); });
                                        } else {
                                            Swal.fire({
                                                icon: 'warning',
                                                title: 'Fingerprint registration OK but save failed',
                                                text: dbResult.message || 'Please refresh and check fingerprint status.'
                                            });
                                        }
                                    })
                                    .catch(() => {
                                        console.error('Failed to save fingerprint to database after device success.');
                                        Swal.close();
                                        Swal.fire({
                                            icon: 'error',
                                            title: 'Registered on Device, Save Failed',
                                            text: 'Fingerprint was captured but could not be saved to the database. Please retry and check connection.',
                                            confirmButtonColor: '#ef4444'
                                        });
                                    });
                                } else if (normalizedStatus === 'failed') {
                                    clearInterval(pollInterval);
                                    Swal.close();
                                    const failureMessage = statusData.message || 'Fingerprint scan failed.';
                                    const failureTips = /NO_SENSOR/i.test(failureMessage)
                                        ? 'Sensor not detected. Check wiring: 3.3V, GND, TX->D10, RX->D11, then restart Arduino and ESP32.'
                                        : 'Tips: Keep finger still, ensure sensor is clean, try again.';
                                    Swal.fire({
                                        icon: 'error',
                                        title: 'Fingerprint Registration Failed',
                                        html: `<p style="color:#64748b">${failureMessage}</p><p style="color:#64748b;font-size:0.9rem;margin-top:0.75rem;">${failureTips}</p>`,
                                        confirmButtonColor: '#ef4444',
                                        confirmButtonText: 'Try Again'
                                    });
                                } else if (pollCount >= maxPolls) {
                                    clearInterval(pollInterval);
                                    Swal.fire({
                                        icon: 'warning',
                                        title: 'Fingerprint Registration Timeout',
                                        text: 'Please try again'
                                    });
                                }
                            })
                            .catch(error => {
                                console.error('Poll error:', error);
                                if (pollCount >= maxPolls) {
                                    clearInterval(pollInterval);
                                }
                            });
                    }, 2000);
                } else {
                    if (data.requires_approval || data.waiting_for_approval) {
                        Swal.fire({
                            icon: 'info',
                            title: 'Waiting for Customer Allow',
                            text: data.message || 'Approval request sent to customer. Please wait for Allow before registering household fingerprint.',
                            confirmButtonColor: '#3b82f6'
                        });
                        return;
                    }

                    Swal.fire({
                        icon: 'error',
                        title: 'Fingerprint Registration Failed',
                        text: data.message || 'Failed to start fingerprint registration'
                    });
                }
            })
            .catch(error => {
                console.error('Fingerprint registration error:', error);
                Swal.fire({
                    icon: 'error',
                    title: 'Connection Error',
                    text: 'Failed to connect to server'
                });
            });
        };

        window.deleteFingerprintForTenant = function(tenant) {
            console.log('Deleting fingerprint for tenant:', tenant);
            
            Swal.fire({
                icon: 'warning',
                title: 'Delete Fingerprint?',
                html: `
                    <div style="text-align: left; padding: 1rem;">
                        <p style="margin: 0.5rem 0;"><strong>Tenant:</strong> ${tenant.name}</p>
                        <p style="margin: 0.5rem 0;"><strong>Pad:</strong> ${tenant.padName}</p>
                        <p style="margin: 1rem 0 0 0; color: #ef4444;">This will remove the fingerprint from the system.</p>
                    </div>
                `,
                showCancelButton: true,
                confirmButtonColor: '#ef4444',
                confirmButtonText: 'Yes, Delete',
                cancelButtonText: 'Cancel'
            }).then((result) => {
                if (result.isConfirmed) {
                    fetch('<?= site_url('admin/delete-fingerprint') ?>', {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json' },
                        body: JSON.stringify({
                            fingerprint_id: tenant.fingerprintId ?? null,
                            tenant_id: tenant.id,
                            tenant_name: tenant.name,
                            pad_id: tenant.padId
                        })
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            Swal.fire({
                                icon: 'success',
                                title: 'Fingerprint Deleted!',
                                text: `Successfully deleted fingerprint for ${tenant.name}`,
                                confirmButtonColor: '#10b981'
                            }).then(() => {
                                location.reload();
                            });
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: 'Delete Failed',
                                text: data.message || data.error || 'Failed to delete fingerprint'
                            });
                        }
                    })
                    .catch(error => {
                        console.error('Delete error:', error);
                        Swal.fire({
                            icon: 'error',
                            title: 'Connection Error',
                            text: 'Failed to connect to device'
                        });
                    });
                }
            });
        };

    </script>
    <script>
        // Smooth sidebar transitions
        document.addEventListener('DOMContentLoaded', function() {
            const pageContent = document.querySelector('main, .main-content');

            if (pageContent) {
                pageContent.style.opacity = '0';
                pageContent.style.transform = 'translateY(14px)';
                pageContent.style.transition = 'opacity 0.32s ease, transform 0.32s ease';

                requestAnimationFrame(() => {
                    requestAnimationFrame(() => {
                        pageContent.style.opacity = '1';
                        pageContent.style.transform = 'translateY(0)';
                    });
                });
            }

            document.querySelectorAll('.sidebar-item').forEach(link => {
                link.addEventListener('click', function(e) {
                    const href = this.getAttribute('href');

                    if (!href || href.startsWith('#') || this.target === '_blank' || e.ctrlKey || e.metaKey || e.shiftKey || e.altKey) {
                        return;
                    }

                    e.preventDefault();

                    if (pageContent) {
                        pageContent.style.transition = 'opacity 0.22s ease, transform 0.22s ease';
                        pageContent.style.opacity = '0';
                        pageContent.style.transform = 'translateY(12px)';
                    }

                    setTimeout(() => {
                        window.location.href = href;
                    }, 220);
                });
            });
        });
    </script>
</body>
</html>