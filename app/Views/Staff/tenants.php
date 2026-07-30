<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tenants - Pad Rental Management</title>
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
        .sidebar {
            width: 256px;
            background: linear-gradient(135deg, #003A6B, #5293BB);
            color: white;
            padding: 0;
            position: sticky;
            top: 0;
            height: 100vh;
            overflow-y: auto;
            box-shadow: 4px 0 15px rgba(0,0,0,0.1);
            z-index: 1000;
            display: flex;
            flex-direction: column;
            flex-shrink: 0;
        }
        
        .sidebar-header {
            padding: 24px 24px 16px;
            border-bottom: none;
            margin-bottom: 8px;
        }
        
        .sidebar-logo {
            font-size: 1.25rem;
            font-weight: 700;
            display: flex;
            align-items: center;
            gap: 12px;
            color: white;
        }
        
        .sidebar-logo-icon {
            width: 48px;
            height: 48px;
            background: rgba(255, 255, 255, 0.2);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            box-shadow: none;
        }
        
        .sidebar-menu {
            list-style: none;
            flex: 1;
            padding: 0 24px 12px;
        }
        
        .sidebar-menu li {
            margin-bottom: 8px;
        }
        
        .sidebar-menu a {
            display: flex;
            align-items: center;
            padding: 13px 16px;
            color: rgba(255,255,255,0.88);
            text-decoration: none;
            transition: var(--transition);
            gap: 12px;
            font-size: 0.93rem;
            border-left: 4px solid transparent;
            border-radius: 12px;
        }
        
        .sidebar-menu a:hover {
            background: linear-gradient(90deg, rgba(137,207,241,0.2), transparent);
            border-left-color: #89CFF1;
            color: white;
        }
        
        .sidebar-menu a.active {
            background: linear-gradient(90deg, rgba(55, 118, 161, 0.2), transparent);
            color: white;
            border-left: 4px solid #3776A1;
        }
        
        .sidebar-menu-icon {
            width: 20px;
            height: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 1;
        }
        
        /* Profile Dropdown */
        .profile-dropdown {
            position: relative;
            margin-top: auto;
            padding: 20px;
            border-top: 1px solid rgba(255,255,255,0.16);
        }
        
        .profile-trigger {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px;
            background: rgba(255,255,255,0.05);
            border-radius: 12px;
            cursor: pointer;
            transition: var(--transition);
        }
        
        .profile-trigger:hover {
            background: rgba(255,255,255,0.1);
        }
        
        .profile-avatar {
            width: 42px;
            height: 42px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            box-shadow: 0 4px 10px rgba(0, 58, 107, 0.3);
        }
        
        .profile-info {
            flex: 1;
        }
        
        .profile-name {
            font-weight: 600;
            font-size: 0.92rem;
        }
        
        .profile-role {
            font-size: 0.8rem;
            opacity: 0.7;
        }
        
        .dropdown-arrow {
            transition: transform 0.3s;
            font-size: 0.8rem;
        }
        
        .dropdown-arrow.open {
            transform: rotate(180deg);
        }
        
        .dropdown-menu {
            position: absolute;
            bottom: 100%;
            left: 20px;
            right: 20px;
            background-color: white;
            border-radius: 12px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.15);
            overflow: hidden;
            opacity: 0;
            visibility: hidden;
            transform: translateY(10px);
            transition: var(--transition);
            z-index: 1001;
        }
        
        .dropdown-menu.show {
            opacity: 1;
            visibility: visible;
            transform: translateY(0);
        }
        
        .dropdown-item {
            display: flex;
            align-items: center;
            padding: 14px 16px;
            color: #334155;
            text-decoration: none;
            transition: background-color 0.3s;
            gap: 12px;
            font-size: 0.9rem;
        }
        
        .dropdown-item:hover {
            background-color: #f1f5f9;
        }
        
        .dropdown-item:first-child {
            border-bottom: 1px solid #e2e8f0;
        }
        
        .dropdown-icon {
            width: 18px;
            height: 18px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #64748b;
        }
        
        /* Main Content Styles */
        .main-content {
            flex: 1;
            display: flex;
            flex-direction: column;
            background-color: transparent;
            min-width: 0;
            opacity: 0;
            transform: translateY(10px);
            transition: opacity 0.24s ease, transform 0.24s ease;
            will-change: opacity, transform;
        }

        .main-content.page-ready {
            opacity: 1;
            transform: translateY(0);
        }

        .main-content.page-leaving {
            opacity: 0;
            transform: translateY(8px);
            pointer-events: none;
        }

        @media (prefers-reduced-motion: reduce) {
            .main-content,
            .main-content.page-ready,
            .main-content.page-leaving {
                opacity: 1 !important;
                transform: none !important;
                transition: none !important;
            }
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

        .header-subtitle {
            font-size: 0.92rem;
            color: #64748b;
            margin-top: 0.2rem;
            font-weight: 500;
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

        .time-widget {
            display: flex;
            align-items: center;
            gap: 0.55rem;
            padding: 0.48rem 0.8rem;
            border-radius: 10px;
            background: #eaf4fb;
            border: 1px solid rgba(82, 147, 187, 0.22);
            color: #1e3a8a;
        }

        .time-info {
            display: flex;
            flex-direction: column;
            line-height: 1.1;
        }

        .time-val {
            font-size: 0.84rem;
            font-weight: 700;
            color: #003A6B;
        }

        .date-val {
            font-size: 0.72rem;
            color: #3776A1;
        }

        .header-btn .badge {
            position: absolute;
            top: 6px;
            right: 6px;
            min-width: 16px;
            height: 16px;
            line-height: 16px;
            text-align: center;
            border-radius: 999px;
            background: #ef4444;
            color: #fff;
            font-size: 10px;
            font-weight: 700;
            padding: 0 4px;
        }

        .notification-menu {
            position: relative;
        }

        .notification-dropdown {
            display: none;
            position: absolute;
            top: calc(100% + 8px);
            right: 0;
            min-width: 300px;
            background: #ffffff;
            border: 1px solid #e5e7eb;
            border-radius: 12px;
            box-shadow: 0 12px 28px rgba(0, 0, 0, 0.12);
            padding: 8px;
            z-index: 130;
        }

        .notification-dropdown.show {
            display: block;
        }

        .notification-dropdown-item {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 10px 12px;
            border-radius: 8px;
            color: #0f172a;
            text-decoration: none;
            font-size: 0.88rem;
            font-weight: 600;
        }

        .notification-dropdown-item:hover {
            background: #f1f5f9;
        }

        .header-profile-btn {
            height: 42px;
            border-radius: 999px;
            border: 1px solid #cde3f2;
            background: #eaf4fb;
            color: #1e3a8a;
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 0 10px 0 8px;
            cursor: pointer;
            transition: var(--transition);
        }

        .header-profile-btn:hover {
            background: #dbeef9;
        }

        .header-profile-avatar {
            width: 28px;
            height: 28px;
            border-radius: 999px;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.75rem;
        }

        .header-profile-dropdown {
            display: none;
            position: absolute;
            right: 0;
            top: 100%;
            margin-top: 0.5rem;
            min-width: 180px;
            border-radius: 12px;
            background: #fff;
            box-shadow: 0 12px 28px rgba(0, 0, 0, 0.12);
            border: 1px solid #e5e7eb;
            z-index: 120;
            overflow: hidden;
        }

        .header-profile-dropdown.show {
            display: block;
        }

        .header-profile-item {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 10px 12px;
            color: #ef4444;
            text-decoration: none;
            font-size: 0.88rem;
        }

        .header-profile-item:hover {
            background: #fef2f2;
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
        }
        
        .modal.show {
            display: flex !important;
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
            cursor: pointer;
            color: #64748b;
            width: 36px;
            height: 36px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: var(--transition);
        }
        
        .close-modal:hover {
            background-color: #f1f5f9;
            color: var(--danger);
        }
        
        .modal-body {
            padding: 2rem;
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

        .tenant-btn-danger-wide {
            background: #b91c1c;
            box-shadow: inset 0 0 0 1px rgba(255, 255, 255, 0.2);
            flex: 1 1 220px;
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
        <div class="sidebar">
            <div class="sidebar-header">
                <div class="sidebar-logo">
                    <div class="sidebar-logo-icon">
                        <i class="fas fa-home"></i>
                    </div>
                    <span>Pad Staff</span>
                </div>
            </div>
            
            <ul class="sidebar-menu">
                <li>
                    <a href="<?= base_url('staff/dashboard') ?>">
                        <span class="sidebar-menu-icon"><i class="fas fa-tachometer-alt"></i></span>
                        <span>Dashboard</span>
                    </a>
                </li>
                <li>
                    <a href="<?= base_url('staff/pads') ?>">
                        <span class="sidebar-menu-icon"><i class="fas fa-home"></i></span>
                        <span>Pads</span>
                    </a>
                </li>
                <li>
                    <a href="<?= base_url('staff/tenants') ?>" class="active">
                        <span class="sidebar-menu-icon"><i class="fas fa-users"></i></span>
                        <span>Tenants</span>
                    </a>
                </li>
                <li>
                    <a href="<?= base_url('staff/bookings') ?>">
                        <span class="sidebar-menu-icon"><i class="fas fa-calendar-check"></i></span>
                        <span>Bookings</span>
                    </a>
                </li>
                <li>
                    <a href="<?= base_url('staff/rentals') ?>">
                        <span class="sidebar-menu-icon"><i class="fas fa-file-contract"></i></span>
                        <span>Rentals</span>
                    </a>
                </li>
                <li>
                    <a href="<?= base_url('staff/reports') ?>">
                        <span class="sidebar-menu-icon"><i class="fas fa-chart-bar"></i></span>
                        <span>Reports</span>
                    </a>
                </li>
            </ul>
            
            <!-- Profile Dropdown -->
            <div class="profile-dropdown">
                <div class="profile-trigger" onclick="toggleProfileDropdown()">
                    <div class="profile-avatar">S</div>
                    <div class="profile-info">
                        <div class="profile-name">Staff User</div>
                        <div class="profile-role">Staff</div>
                    </div>
                    <div class="dropdown-arrow" id="dropdown-arrow">▼</div>
                </div>
                
                <div class="dropdown-menu" id="profile-dropdown-menu">
                    <a href="profile.html" class="dropdown-item">
                        <span class="dropdown-icon"><i class="fas fa-user"></i></span>
                        <span>Profile</span>
                    </a>
                    <a href="<?= base_url('auth/logout') ?>" class="dropdown-item">
                        <span class="dropdown-icon"><i class="fas fa-sign-out-alt"></i></span>
                        <span>Logout</span>
                    </a>
                </div>
            </div>
        </div>
        
        <!-- Main Content -->
        <div class="main-content">
            <header>
                <div class="header-content">
                    <div>
                        <div class="header-title">Tenants Management</div>
                        <div class="header-subtitle">Manage tenant accounts, occupancy, and resident details</div>
                    </div>
                    <div class="header-actions">
                        <div class="time-widget">
                            <i class="far fa-clock"></i>
                            <div class="time-info">
                                <span class="time-val" id="ph-time">00:00:00</span>
                                <span class="date-val" id="ph-date">Loading...</span>
                            </div>
                        </div>
                        <div class="notification-menu">
                            <button type="button" class="header-btn notification-bell-btn" aria-label="Notifications menu">
                                <i class="fas fa-bell"></i>
                                <span id="staff-notification-badge" class="badge" style="<?= !empty($notificationCount) ? '' : 'display:none;' ?>"><?= esc((string) min((int) ($notificationCount ?? 0), 99)) ?></span>
                            </button>
                            <div class="notification-dropdown">
                                <div style="padding: 10px 12px; border-bottom: 1px solid #e5e7eb; font-size: 1rem; font-weight: 700; color: #2563eb;">Notifications</div>
                                <div style="max-height: 320px; overflow-y: auto;">
                                    <?php if (!empty($recentNotifications)): ?>
                                        <?php foreach ($recentNotifications as $index => $notice): ?>
                                            <?php
                                                $noticeType = strtolower((string) ($notice['type'] ?? 'info'));
                                                $titleColor = '#2563eb';
                                                if ($noticeType === 'success') {
                                                    $titleColor = '#16a34a';
                                                } elseif ($noticeType === 'warning') {
                                                    $titleColor = '#ea580c';
                                                } elseif ($noticeType === 'danger' || $noticeType === 'error') {
                                                    $titleColor = '#dc2626';
                                                }

                                                $noticeDate = !empty($notice['date'])
                                                    ? date('M j, Y g:i A', strtotime((string) $notice['date']))
                                                    : 'Just now';
                                                $isLastNotice = $index === (count($recentNotifications) - 1);
                                            ?>
                                            <div data-notification-id="notif-<?= esc((string) ($notice['id'] ?? ($index + 1))) ?>" data-open-url="<?= esc((string) ($notice['open_url'] ?? base_url('staff/notifications'))) ?>" style="padding: 12px;<?= $isLastNotice ? '' : ' border-bottom: 1px solid #e5e7eb;' ?>">
                                                <p style="font-size: 1rem; font-weight: 700; color: <?= esc($titleColor) ?>;"><?= esc((string) ($notice['title'] ?? 'Notification')) ?></p>
                                                <p style="font-size: 0.92rem; color: #4b5563; margin-top: 4px; line-height: 1.35;"><?= esc((string) ($notice['message'] ?? '')) ?></p>
                                                <p style="font-size: 0.95rem; color: #06b6d4; margin-top: 6px; font-weight: 600;"><?= esc($noticeDate) ?></p>
                                            </div>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <div style="padding: 12px;">
                                            <p style="font-size: 0.92rem; color: #64748b; line-height: 1.35;">No notifications yet.</p>
                                        </div>
                                    <?php endif; ?>
                                </div>
                                <a href="<?= base_url('staff/notifications') ?>" class="notification-dropdown-item" style="justify-content: center; border-top: 1px solid #e5e7eb; color: #06b6d4;">
                                    <span>View all notifications</span>
                                </a>
                            </div>
                        </div>
                        <div style="position: relative;">
                            <button id="headerProfileBtn" class="header-profile-btn" type="button">
                                <span class="header-profile-avatar"><i class="fas fa-user"></i></span>
                                <i class="fas fa-chevron-down" style="font-size: 0.72rem;"></i>
                            </button>
                            <div id="headerProfileDropdown" class="header-profile-dropdown">
                                <a href="<?= base_url('auth/logout') ?>" class="header-profile-item">
                                    <i class="fas fa-sign-out-alt"></i>
                                    <span>Logout</span>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </header>

            <?php if (!empty($isCaretakerScoped)): ?>
                <div style="margin: 1rem 2rem 0; padding: 0.9rem 1rem; border-radius: 12px; border: 1px solid <?= ((int)($assignedPadCount ?? 0) === 0) ? '#fecaca' : '#bfdbfe' ?>; background: <?= ((int)($assignedPadCount ?? 0) === 0) ? '#fef2f2' : '#eff6ff' ?>; color: <?= ((int)($assignedPadCount ?? 0) === 0) ? '#991b1b' : '#1e40af' ?>;">
                    <?php if ((int)($assignedPadCount ?? 0) === 0): ?>
                        <strong><i class="fas fa-triangle-exclamation" style="margin-right: 6px;"></i>No assigned pads found.</strong>
                        <div style="font-size: 0.85rem; margin-top: 0.25rem; opacity: 0.9;">No tenants will appear until admin assigns pads to your account.</div>
                    <?php else: ?>
                        <strong><i class="fas fa-circle-info" style="margin-right: 6px;"></i>Showing tenants from assigned pads only.</strong>
                        <div style="font-size: 0.85rem; margin-top: 0.25rem; opacity: 0.9;">Tenant list is scoped to your <?= (int)$assignedPadCount ?> assigned pad<?= (int)$assignedPadCount !== 1 ? 's' : '' ?>.</div>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
            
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
                                        <td colspan="6" style="text-align: center; padding: 3rem; color: #64748b;">
                                            <i class="fas fa-users" style="font-size: 3rem; display: block; margin-bottom: 1rem; color: #cbd5e1;"></i>
                                            <strong>No Active Tenants</strong>
                                            <p style="font-size: 0.875rem; margin-top: 0.5rem;">Approved tenants for your assigned pads will appear here</p>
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
                            <option value="PAD001">Sunset View A</option>
                            <option value="PAD002">Sunset View B</option>
                            <option value="PAD003">Mountain View A</option>
                            <option value="PAD004">Mountain View B</option>
                            <option value="PAD005">Garden View A</option>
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
                            </div>
                        </div>

                        <div class="tenant-section-card">
                            <h4 class="tenant-section-title"><i class="fas fa-file-signature"></i> Contract Management</h4>
                            <p class="tenant-meta-text" style="margin-bottom: 0.75rem;">
                                End this tenant contract when they do not fulfill the agreed rental months.
                            </p>
                            <div class="tenant-action-row">
                                <button id="end-contract-btn" class="tenant-btn-danger-wide">
                                    <i class="fas fa-user-slash"></i> End Contract
                                </button>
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
        function setupPageContentTransition() {
            const mainContent = document.querySelector('.main-content');
            if (!mainContent) {
                return;
            }

            const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
            const revealContent = () => mainContent.classList.add('page-ready');

            if (reduceMotion) {
                revealContent();
            } else if (document.readyState === 'loading') {
                document.addEventListener('DOMContentLoaded', revealContent, { once: true });
            } else {
                requestAnimationFrame(() => {
                    requestAnimationFrame(revealContent);
                });
            }

            const sidebarLinks = document.querySelectorAll('.sidebar-menu a[href]');
            sidebarLinks.forEach((link) => {
                link.addEventListener('click', function(event) {
                    const href = this.getAttribute('href');
                    if (!href || href.startsWith('#') || this.target === '_blank' || event.metaKey || event.ctrlKey || event.shiftKey || event.altKey) {
                        return;
                    }

                    const targetUrl = new URL(href, window.location.href);
                    if (targetUrl.origin !== window.location.origin) {
                        return;
                    }

                    if (targetUrl.pathname === window.location.pathname && targetUrl.search === window.location.search) {
                        return;
                    }

                    event.preventDefault();
                    mainContent.classList.remove('page-ready');
                    mainContent.classList.add('page-leaving');

                    window.setTimeout(() => {
                        window.location.href = this.href;
                    }, 180);
                });
            });
        }

        setupPageContentTransition();

        // Test that JavaScript is working
        console.log('=== Staff tenants page JavaScript loaded ===');
        console.log('PHP tenants available:', <?= isset($tenants) && !empty($tenants) ? 'true' : 'false' ?>);
        console.log('PHP tenants count:', <?= isset($tenants) ? count($tenants) : 0 ?>);
        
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
        
        // Make tenantsData globally accessible
        window.tenantsData = tenantsData;
        
        console.log('=== tenantsData loaded ===');
        console.log('tenantsData:', tenantsData);
        console.log('Number of tenants:', tenantsData.length);
        if (tenantsData.length > 0) {
            console.log('First tenant:', tenantsData[0]);
        } else {
            console.warn('WARNING: No tenant data available!');
        }
        
        // Store current tenant ID for PIN registration (make it global)
        window.currentTenantId = null;
        let currentTenantId = null;

        function getTenantById(tenantId) {
            return tenantsData.find((tenant) => String(tenant.id) === String(tenantId));
        }

        function updateTenantFingerprintState(tenantId, updates = {}) {
            const tenant = getTenantById(tenantId);
            if (!tenant) {
                return null;
            }

            Object.assign(tenant, updates);
            return tenant;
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
            console.log('tenantsData available:', tenantsData);
            
            // Reset PIN button states (default: show Set PIN)
            const setPinBtn = document.getElementById('set-pin-btn');
            const changePinBtn = document.getElementById('change-pin-btn');
            const pinStatusText = document.getElementById('pin-status-text');
            
            if (setPinBtn) setPinBtn.style.display = 'block';
            if (changePinBtn) changePinBtn.style.display = 'none';
            if (pinStatusText) pinStatusText.textContent = 'Send a system-generated default PIN to this tenant.';
            
            // Store tenant ID for PIN registration
            window.currentTenantId = tenantId;
            currentTenantId = tenantId;
            console.log('currentTenantId SET TO:', currentTenantId);
            console.log('window.currentTenantId:', window.currentTenantId);
            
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
                const date = new Date(tenant.moveInDate);
                const formatted = date.toLocaleDateString('en-US', { year: 'numeric', month: 'short', day: 'numeric' });
                document.getElementById('detail-movein').textContent = formatted;
            } else {
                document.getElementById('detail-movein').textContent = '-';
            }

            // Format renewed-until/rent-end date
            const renewedUntilElement = ensureRenewedUntilField();
            const renewedUntilRow = renewedUntilElement
                ? renewedUntilElement.closest('.tenant-summary-row')
                : document.getElementById('detail-renewed-row');
            const renewedUntilSource = tenant.renewedUntilDate || tenant.rentEndDate || '-';
            const shouldShowRenewedUntil = Boolean(tenant.isRenewed) && renewedUntilSource && renewedUntilSource !== '-';

            if (renewedUntilElement && shouldShowRenewedUntil) {
                const renewedDate = new Date(renewedUntilSource);
                const renewedFormatted = renewedDate.toLocaleDateString('en-US', { year: 'numeric', month: 'short', day: 'numeric' });
                renewedUntilElement.textContent = renewedFormatted;
            } else if (renewedUntilElement) {
                renewedUntilElement.textContent = '-';
            }

            if (renewedUntilRow) {
                renewedUntilRow.style.display = shouldShowRenewedUntil ? 'flex' : 'none';
            }
            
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
            
            renderTenantFingerprintState(tenant);
            
            // Show modal
            const modal = document.getElementById('tenant-details-modal');
            modal.style.display = 'flex';
            modal.classList.add('show');
            document.body.style.overflow = 'hidden';
        };
        
        // Close tenant details modal
        window.closeTenantDetailsModal = function() {
            const modal = document.getElementById('tenant-details-modal');
            if (modal) {
                modal.style.display = 'none';
                modal.classList.remove('show');
                document.body.style.overflow = '';
            }
        };
        
        // Show notification
        function showNotification(message) {
            const notification = document.getElementById('notification');
            if (!notification) {
                return;
            }

            const messageDiv = notification.querySelector('div:last-child');
            if (messageDiv) {
                messageDiv.textContent = message;
            }

            notification.classList.add('show');
            
            setTimeout(() => {
                notification.classList.remove('show');
            }, 3000);
        }

        function endTenantContract() {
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

            const formattedRentEnd = tenant.rentEndDate && tenant.rentEndDate !== '-'
                ? new Date(tenant.rentEndDate).toLocaleDateString('en-US', { year: 'numeric', month: 'short', day: 'numeric' })
                : 'Not set';

            Swal.fire({
                icon: 'warning',
                title: 'End Contract for this Tenant?',
                html: `
                    <div style="text-align: left; padding: 1rem;">
                        <p style="margin: 0.45rem 0;"><strong>Tenant:</strong> ${tenant.name}</p>
                        <p style="margin: 0.45rem 0;"><strong>Pad:</strong> ${tenant.padName}</p>
                        <p style="margin: 0.45rem 0;"><strong>Current Rent End:</strong> ${formattedRentEnd}</p>
                        <p style="margin: 0.9rem 0 0 0; color: #991b1b;">
                            This will end the tenant contract immediately, cancel unpaid future schedules, and release the pad if no other active booking exists.
                        </p>
                    </div>
                `,
                input: 'textarea',
                inputLabel: 'Reason for ending contract',
                inputPlaceholder: 'Example: Tenant did not fulfill remaining contract months.',
                inputAttributes: {
                    'aria-label': 'Reason for ending contract'
                },
                showCancelButton: true,
                confirmButtonColor: '#b91c1c',
                cancelButtonColor: '#6b7280',
                confirmButtonText: 'Yes, End Contract',
                cancelButtonText: 'Cancel',
                inputValidator: (value) => {
                    if (!value || !value.trim()) {
                        return 'Reason is required.';
                    }
                    return null;
                }
            }).then((result) => {
                if (!result.isConfirmed) {
                    return;
                }

                const reason = String(result.value || '').trim();
                const endContractBtn = document.getElementById('end-contract-btn');
                const originalButtonHtml = endContractBtn ? endContractBtn.innerHTML : '';

                if (endContractBtn) {
                    endContractBtn.disabled = true;
                    endContractBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Ending...';
                }

                fetch('<?= base_url('staff/tenant/end-contract') ?>/' + encodeURIComponent(String(tenant.id)), {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify({
                        reason: reason,
                    })
                })
                .then((response) => response.json())
                .then((data) => {
                    if (endContractBtn) {
                        endContractBtn.disabled = false;
                        endContractBtn.innerHTML = originalButtonHtml;
                    }

                    if (!data.success) {
                        Swal.fire({
                            icon: 'error',
                            title: 'End Contract Failed',
                            text: data.message || 'Unable to end tenant contract.',
                            confirmButtonColor: '#3b82f6'
                        });
                        return;
                    }

                    Swal.fire({
                        icon: data.device_synced === false ? 'warning' : 'success',
                        title: 'Contract Ended',
                        text: data.message || 'Tenant contract ended successfully.',
                        confirmButtonColor: '#3b82f6'
                    }).then(() => {
                        window.location.reload();
                    });
                })
                .catch((error) => {
                    if (endContractBtn) {
                        endContractBtn.disabled = false;
                        endContractBtn.innerHTML = originalButtonHtml;
                    }

                    Swal.fire({
                        icon: 'error',
                        title: 'Connection Error',
                        text: 'Error ending contract: ' + error.message,
                        confirmButtonColor: '#3b82f6'
                    });
                });
            });
        }
        
        // tenantsData already defined at the top of the script
        
        // Pagination variables for tenants
        let currentPage = 1;
        let itemsPerPage = 10;
        let filteredTenants = [...tenantsData];
        
        // Toggle Profile Dropdown
        function toggleProfileDropdown() {
            const dropdownMenu = document.getElementById('profile-dropdown-menu');
            const dropdownArrow = document.getElementById('dropdown-arrow');
            
            dropdownMenu.classList.toggle('show');
            dropdownArrow.classList.toggle('open');
        }
        
        // Close dropdown when clicking outside
        document.addEventListener('click', function(event) {
            const profileDropdown = document.querySelector('.profile-dropdown');
            const dropdownMenu = document.getElementById('profile-dropdown-menu');
            const dropdownArrow = document.getElementById('dropdown-arrow');
            
            if (!profileDropdown.contains(event.target)) {
                dropdownMenu.classList.remove('show');
                dropdownArrow.classList.remove('open');
            }
        });
        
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
        
        // Render tenants table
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
                const startDate = tenant.moveInDate && tenant.moveInDate !== '-' 
                    ? new Date(tenant.moveInDate).toLocaleDateString('en-US', { year: 'numeric', month: 'short', day: 'numeric' })
                    : '-';
                
                const endDate = tenant.rentEndDate && tenant.rentEndDate !== '-'
                    ? new Date(tenant.rentEndDate).toLocaleDateString('en-US', { year: 'numeric', month: 'short', day: 'numeric' })
                    : '-';
                
                row.innerHTML = `
                    <td style="font-weight: 600;">${tenant.padName}</td>
                    <td>${tenant.name}</td>
                    <td>${tenant.contact}</td>
                    <td>${startDate}</td>
                    <td>${endDate}</td>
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
                        tenant.status.toLowerCase().includes(searchTerm)
                    );
                });
            }
            
            currentPage = 1;
            renderTenantsTable();
        });
        
        // Format date
        function formatDate(dateString) {
            const date = new Date(dateString);
            return date.toLocaleDateString('en-US', { year: 'numeric', month: 'long', day: 'numeric' });
        }
        
        // Format next payment month
        function formatNextPaymentMonth(monthString) {
            if (monthString === '-') return '-';
            const [year, month] = monthString.split('-');
            const date = new Date(year, month - 1);
            return date.toLocaleDateString('en-US', { year: 'numeric', month: 'long' });
        }
        
        // Open Add Tenant Modal
        function openAddTenantModal() {
            document.getElementById('add-tenant-modal').style.display = 'flex';
        }
        
        // Close Add Tenant Modal
        function closeAddTenantModal() {
            document.getElementById('add-tenant-modal').style.display = 'none';
            document.getElementById('add-tenant-form').reset();
        }
        
        // Handle Add Tenant Form Submit
        document.getElementById('add-tenant-form').addEventListener('submit', function(e) {
            e.preventDefault();
            
            // In a real application, this would send data to the server
            closeAddTenantModal();
            showNotification('Tenant added successfully!');
            loadTenants();
        });
        
        // Load tenants
        function loadTenants() {
            renderTenantsTable();
        }
        
        // Close modals when clicking outside
        window.addEventListener('click', function(e) {
            if (e.target === document.getElementById('add-tenant-modal')) {
                closeAddTenantModal();
            }
            if (e.target === document.getElementById('tenant-details-modal')) {
                closeTenantDetailsModal();
            }
        });
        
        // Load data when page loads
        document.addEventListener('DOMContentLoaded', function() {
            console.log('DOM Content Loaded');
            console.log('Modal element exists:', !!document.getElementById('tenant-details-modal'));
            console.log('Total tenants in data:', tenantsData.length);
            
            // Attach event listeners to modal buttons
            const setPinBtn = document.getElementById('set-pin-btn');
            const changePinBtn = document.getElementById('change-pin-btn');
            
            console.log('Set PIN button found:', !!setPinBtn);
            console.log('Change PIN button found:', !!changePinBtn);
            
            // Set PIN button event listener
            if (setPinBtn) {
                setPinBtn.addEventListener('click', function(e) {
                    e.preventDefault();
                    e.stopPropagation();
                    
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
                    
                    const originalText = setPinBtn.innerHTML;
                    setPinBtn.disabled = true;
                    setPinBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Sending default PIN...';
                    
                    fetch('<?= base_url('staff/register-pin') ?>', {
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
                        setPinBtn.disabled = false;
                        setPinBtn.innerHTML = originalText;
                        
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
                                    </div>
                                `,
                                confirmButtonColor: '#3b82f6',
                                confirmButtonText: 'Great!'
                            });
                            
                            // Hide send button, show resend button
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
                        setPinBtn.disabled = false;
                        setPinBtn.innerHTML = originalText;
                        Swal.fire({
                            icon: 'error',
                            title: 'Connection Error',
                            text: 'Error sending PIN: ' + error.message,
                            confirmButtonColor: '#3b82f6'
                        });
                    });
                }, true);
            }
            
            // Change PIN button event listener
            if (changePinBtn) {
                changePinBtn.addEventListener('click', function(e) {
                    e.preventDefault();
                    e.stopPropagation();
                    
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
                            const originalText = changePinBtn.innerHTML;
                            changePinBtn.disabled = true;
                            changePinBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Resending...';
                            
                            fetch('<?= base_url('staff/change-pin') ?>', {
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
            }
            
            // Fingerprint Registration Button Event Listener
            const enrollFingerprintBtn = document.getElementById('enroll-fingerprint-btn');
            const reEnrollFingerprintBtn = document.getElementById('re-enroll-fingerprint-btn');
            const householdFingerprintBtn = document.getElementById('household-fingerprint-btn');
            const toggleFingerprintAccessBtn = document.getElementById('toggle-fingerprint-access-btn');
            const deleteFingerprintBtn = document.getElementById('delete-fingerprint-btn');
            const endContractBtn = document.getElementById('end-contract-btn');
            
            if (enrollFingerprintBtn) {
                enrollFingerprintBtn.addEventListener('click', function(e) {
                    e.preventDefault();
                    e.stopPropagation();
                    startFingerprintEnrollment('primary');
                }, true);
            }
            
            if (reEnrollFingerprintBtn) {
                reEnrollFingerprintBtn.addEventListener('click', function(e) {
                    e.preventDefault();
                    e.stopPropagation();
                    startFingerprintEnrollment('primary');
                }, true);
            }

            if (householdFingerprintBtn) {
                householdFingerprintBtn.addEventListener('click', function(e) {
                    e.preventDefault();
                    e.stopPropagation();
                    startFingerprintEnrollment('household');
                }, true);
            }

            if (toggleFingerprintAccessBtn) {
                toggleFingerprintAccessBtn.addEventListener('click', function(e) {
                    e.preventDefault();
                    e.stopPropagation();
                    toggleFingerprintAccessState();
                }, true);
            }
            
            if (deleteFingerprintBtn) {
                deleteFingerprintBtn.addEventListener('click', function(e) {
                    e.preventDefault();
                    e.stopPropagation();
                    deleteFingerprintEnrollment();
                }, true);
            }

            if (endContractBtn) {
                endContractBtn.addEventListener('click', function(e) {
                    e.preventDefault();
                    e.stopPropagation();
                    endTenantContract();
                }, true);
            }
            
            // SUPER SIMPLE TEST: Click anywhere to show modal
            document.body.addEventListener('click', function(e) {
                console.log('BODY CLICKED!', e.target);
            });
            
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
        
        // Fingerprint Registration Functions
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
            
            // Show confirmation dialog with instructions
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
                    // Start enrollment process
                    enrollFingerprint(tenant, registrationType, householdRegistrantName, fingerLabel);
                }
            });
        }
        
        function enrollFingerprint(tenant, registrationType = 'primary', householdRegistrantName = '', fingerLabel = '') {
            const isHouseholdRegistration = registrationType === 'household';
            
            // Show loading state while contacting ESP32
            Swal.fire({
                title: 'Starting Fingerprint Registration...',
                html: `
                    <div style="text-align: center; padding: 2rem;">
                        <i class="fas fa-spinner fa-spin fa-3x" style="color: #3b82f6;"></i>
                        <p style="margin: 1.5rem 0 0.5rem 0; font-size: 1.1rem; font-weight: 600;">Connecting to device...</p>
                        <p style="margin: 0.5rem 0; color: #64748b;">Please wait</p>
                    </div>
                `,
                showConfirmButton: false,
                allowOutsideClick: false,
                allowEscapeKey: false
            });
            
            // Send fingerprint registration request to BACKEND first (not directly to ESP32)
            // Backend will assign next available fingerprint ID and forward to ESP32
            fetch('<?= base_url('staff/enroll-fingerprint') ?>', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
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
                    
                    // Show registration instructions - device is registering now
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
                                <p style="color: #64748b; font-size: 1rem; margin: 0.5rem 0;">Fingerprint ID: <strong>${data.fingerprint_id}</strong></p>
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
                                <div style="padding: 1rem; background: #dbeafe; border-radius: 8px; border-left: 4px solid #3b82f6; margin-top: 1rem;">
                                    <div style="display: flex; align-items: center; justify-content: center; gap: 8px;">
                                        <i class="fas fa-spinner fa-spin" style="color: #3b82f6;"></i>
                                        <strong style="color: #1e40af;">Waiting for fingerprint registration to complete...</strong>
                                    </div>
                                    <p style="color: #1e40af; margin: 0.5rem 0 0 0; font-size: 0.9rem;">This will close automatically when done</p>
                                </div>
                            </div>
                        `,
                        showConfirmButton: false,
                        showCancelButton: true,
                        cancelButtonColor: '#6b7280',
                        cancelButtonText: '<i class="fas fa-times"></i> Cancel',
                        allowOutsideClick: false,
                        allowEscapeKey: false,
                        didOpen: () => {
                            // Start polling ESP32 for real fingerprint registration status (every 2 seconds for 60 seconds max)
                            let pollCount = 0;
                            const maxPolls = 30; // 60 seconds total (2 seconds * 30)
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
                                
                                console.log(`Polling fingerprint registration status... (${pollCount}/${maxPolls})`);
                                
                                // Check ESP32 fingerprint registration status
                                fetchFingerprintStatus()
                                    .then(response => response.json())
                                    .then(statusData => {
                                        console.log('Fingerprint registration status:', statusData);
                                        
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

                                            const fallbackFingerprintId = Number(data.fingerprint_id || 0);
                                            const resolvedFingerprintId = hasConfirmedDeviceId ? reportedFingerprintId : fallbackFingerprintId;

                                            if (resolvedFingerprintId <= 0) {
                                                console.warn('Ignoring success status with invalid fingerprint ID:', statusData);
                                                return;
                                            }

                                            // Fingerprint registration successful!
                                            clearInterval(pollInterval);
                                            
                                            console.log('FINGERPRINT REGISTRATION SUCCESS!');
                                            console.log('Tenant data:', tenant);
                                            console.log('Status data:', statusData);
                                            console.log('Data:', data);
                                            
                                            // Prepare database save data
                                            const saveData = {
                                                tenant_id: tenant.id,
                                                tenant_name: tenant.name,
                                                pad_id: tenant.padId,
                                                fingerprint_id: resolvedFingerprintId,
                                                registration_type: registrationType,
                                                approval_grant_id: data.approval_grant_id || 0,
                                                household_member_name: householdRegistrantName,
                                                finger_label: fingerLabel
                                            };
                                            
                                            console.log('📤 Sending to database:', saveData);
                                            console.log('📍 URL:', '<?= base_url('staff/save-fingerprint-to-db') ?>');
                                            
                                            // Save to database
                                            fetch('<?= base_url('staff/save-fingerprint-to-db') ?>', {
                                                method: 'POST',
                                                headers: {
                                                    'Content-Type': 'application/json',
                                                },
                                                body: JSON.stringify(saveData)
                                            })
                                            .then(response => {
                                                console.log('📥 Response received:', response);
                                                return response.json();
                                            })
                                            .then(dbResult => {
                                                console.log('✅ Database save result:', dbResult);
                                                if (!dbResult.success) {
                                                    throw new Error(dbResult.message || 'Failed to save fingerprint registration to the database.');
                                                }
                                                console.log('✅✅✅ Fingerprint saved to database!');
                                                console.log('Saved data:', dbResult.data);

                                                const currentRegisteredCount = Number(tenant.fingerprintRegisteredCount || 0);
                                                const updatedRegisteredCount = isHouseholdRegistration
                                                    ? currentRegisteredCount + 1
                                                    : Math.max(currentRegisteredCount, 1);
                                                const capacityLimit = Number(tenant.fingerprintCapacityLimit || 0);
                                                const updatedIsFull = capacityLimit > 0
                                                    ? updatedRegisteredCount >= capacityLimit
                                                    : Boolean(tenant.fingerprintIsFull);

                                                const updatedTenant = updateTenantFingerprintState(tenant.id, {
                                                    fingerprintId: resolvedFingerprintId,
                                                    fingerprintLabel: fingerLabel,
                                                    fingerprintAccessEnabled: true,
                                                    fingerprintRegisteredCount: updatedRegisteredCount,
                                                    fingerprintIsFull: updatedIsFull
                                                });

                                                if (updatedTenant) {
                                                    renderTenantFingerprintState(updatedTenant);
                                                }

                                                Swal.close();
                                                Swal.fire({
                                                    icon: 'success',
                                                    title: 'Fingerprint Registered Successfully!',
                                                    html: `
                                                        <div style="text-align: left; padding: 1rem;">
                                                            <p style="margin: 0.5rem 0;"><strong>Tenant:</strong> ${tenant.name}</p>
                                                            ${isHouseholdRegistration ? `<p style="margin: 0.5rem 0;"><strong>Registrant:</strong> ${householdRegistrantName}</p>` : ''}
                                                            <p style="margin: 0.5rem 0;"><strong>Finger Type:</strong> ${fingerLabel ? (fingerLabel.charAt(0).toUpperCase() + fingerLabel.slice(1)) : 'N/A'}</p>
                                                            <p style="margin: 0.5rem 0;"><strong>Pad:</strong> ${tenant.padName}</p>
                                                            <p style="margin: 0.5rem 0;"><strong>Fingerprint ID:</strong> ${resolvedFingerprintId}</p>
                                                            <p style="margin: 1rem 0 0 0; padding: 0.75rem; background: #d1fae5; border-left: 4px solid #10b981; border-radius: 4px;">
                                                                <i class="fas fa-check-circle" style="color: #10b981;"></i> 
                                                                Tenant can now access the pad using fingerprint
                                                            </p>
                                                        </div>
                                                    `,
                                                    confirmButtonColor: '#10b981',
                                                    confirmButtonText: 'Great!',
                                                    timer: 5000,
                                                    timerProgressBar: true
                                                });
                                            })
                                            .catch(error => {
                                                console.error('❌❌❌ Database save error:', error);
                                                Swal.close();
                                                Swal.fire({
                                                    icon: 'error',
                                                    title: 'Registered on Device, Save Failed',
                                                    text: error.message || 'Fingerprint was captured but could not be saved to the database.',
                                                    confirmButtonColor: '#ef4444'
                                                });
                                            });
                                        }
                                        else if (normalizedStatus === 'failed') {
                                            // Fingerprint registration failed
                                            clearInterval(pollInterval);
                                            Swal.close();
                                            const failureMessage = statusData.message || 'Fingerprint scan failed.';
                                            const noSensorDetected = /NO_SENSOR/i.test(failureMessage);
                                            const failureDetails = noSensorDetected
                                                ? `
                                                    <div style="margin: 1rem 0; padding: 1rem; background: #fef2f2; border-left: 4px solid #ef4444; border-radius: 4px;">
                                                        <p style="color: #991b1b; margin: 0; font-size: 0.95rem;">
                                                            <strong>Sensor Not Detected:</strong><br>
                                                            • Check sensor power (3.3V and GND)<br>
                                                            • Verify wires: TX to D10, RX to D11<br>
                                                            • Restart Arduino and ESP32 after rewiring
                                                        </p>
                                                    </div>
                                                `
                                                : `
                                                    <div style="margin: 1rem 0; padding: 1rem; background: #fef2f2; border-left: 4px solid #ef4444; border-radius: 4px;">
                                                        <p style="color: #991b1b; margin: 0; font-size: 0.95rem;">
                                                            <strong>Common Issues:</strong><br>
                                                            • Finger not placed properly<br>
                                                            • Finger too wet or dry<br>
                                                            • Insufficient pressure<br>
                                                            • Dirty sensor glass<br>
                                                            • Finger moved during scan
                                                        </p>
                                                    </div>
                                                `;
                                            const failureFooter = noSensorDetected
                                                ? 'After fixing wiring, try register again.'
                                                : 'Please try again with clean, dry fingers.';
                                            
                                            Swal.fire({
                                                icon: 'error',
                                                title: 'Fingerprint Registration Failed',
                                                html: `
                                                    <div style="text-align: left; padding: 1rem;">
                                                        <p style="margin: 0.5rem 0;"><strong>Error:</strong> ${failureMessage}</p>
                                                        ${failureDetails}
                                                        <p style="color: #64748b; font-size: 0.9rem; margin: 1rem 0 0 0;">${failureFooter}</p>
                                                    </div>
                                                `,
                                                confirmButtonColor: '#ef4444',
                                                confirmButtonText: 'Try Again'
                                            });
                                        }
                                    })
                                    .catch(error => {
                                        console.error('Error checking status:', error);
                                    });
                                
                                // Stop polling if cancelled
                                if (!Swal.isVisible()) {
                                    clearInterval(pollInterval);
                                    return;
                                }
                                
                                // Timeout after max polls
                                if (pollCount >= maxPolls) {
                                    clearInterval(pollInterval);
                                    Swal.close();
                                    Swal.fire({
                                        icon: 'warning',
                                        title: 'Fingerprint Registration Timeout',
                                        text: 'Fingerprint registration took too long. Please check if fingerprint was registered on device.',
                                        confirmButtonColor: '#f59e0b'
                                    });
                                }
                            }, 2000); // Poll every 2 seconds
                        }
                    });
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
                        text: data.message || 'Failed to start fingerprint registration. Please try again.',
                        confirmButtonColor: '#3b82f6'
                    });
                }
            })
            .catch(error => {
                Swal.fire({
                    icon: 'error',
                    title: 'Connection Error',
                    text: 'Error connecting to device: ' + error.message,
                    confirmButtonColor: '#3b82f6'
                });
            });
        }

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

                fetch('<?= site_url('staff/toggle-fingerprint-access') ?>', {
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

                    const updatedTenant = updateTenantFingerprintState(tenant.id, {
                        fingerprintAccessEnabled: targetEnabled
                    });

                    if (updatedTenant) {
                        renderTenantFingerprintState(updatedTenant);
                    }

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
        
        function deleteFingerprintEnrollment() {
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
            
            Swal.fire({
                icon: 'warning',
                title: 'Delete Fingerprint?',
                html: `
                    <div style="text-align: left; padding: 1rem;">
                        <p style="margin: 0.5rem 0;"><strong>Tenant:</strong> ${tenant.name}</p>
                        <p style="margin: 0.5rem 0;"><strong>Pad:</strong> ${tenant.padName}</p>
                        <p style="margin: 1rem 0 0 0; color: #ef4444;">This will remove the fingerprint from the system. The tenant will need to re-register to use fingerprint access.</p>
                    </div>
                `,
                showCancelButton: true,
                confirmButtonColor: '#ef4444',
                cancelButtonColor: '#6b7280',
                confirmButtonText: 'Yes, Delete',
                cancelButtonText: 'Cancel'
            }).then((result) => {
                if (result.isConfirmed) {
                    // Send delete request to backend so DB/JSON and ESP32 stay in sync
                    fetch('<?= site_url('staff/delete-fingerprint') ?>', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                        },
                        body: JSON.stringify({
                            fingerprint_id: tenant.fingerprintId,  // Use actual fingerprint_id, not tenant.id
                            tenant_id: tenant.id,
                            tenant_name: tenant.name,
                            pad_id: tenant.padId
                        })
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            const updatedTenant = updateTenantFingerprintState(tenant.id, {
                                fingerprintId: null,
                                fingerprintLabel: '',
                                fingerprintAccessEnabled: true,
                                fingerprintRegisteredCount: 0,
                                fingerprintIsFull: false
                            });

                            if (updatedTenant) {
                                renderTenantFingerprintState(updatedTenant);
                            }
                            
                            Swal.fire({
                                icon: 'success',
                                title: 'Fingerprint Deleted',
                                text: 'The fingerprint has been removed from the system.',
                                confirmButtonColor: '#10b981'
                            });
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: 'Delete Failed',
                                text: data.message || 'Failed to delete fingerprint.',
                                confirmButtonColor: '#3b82f6'
                            });
                        }
                    })
                    .catch(error => {
                        Swal.fire({
                            icon: 'error',
                            title: 'Connection Error',
                            text: 'Error connecting to server: ' + error.message,
                            confirmButtonColor: '#3b82f6'
                        });
                    });
                }
            });
        }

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

        function closeAccessLogsModal() {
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
            fetch(`<?php echo site_url('staff/get-access-logs'); ?>`)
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
                
                // Fix: Combine access_date and access_time with 'T' separator (ISO 8601)
                const date = new Date(log.access_date + 'T' + log.access_time);
                
                // Debug logging (remove after testing)
                if (isNaN(date.getTime())) {
                    console.error('Invalid date for log:', log.id, 'date:', log.access_date, 'time:', log.access_time);
                }
                
                // Format date and time with fallback
                const displayDate = !isNaN(date.getTime()) ? 
                    date.toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' }) : 
                    (log.access_date || 'Invalid Date');
                    
                const displayTime = !isNaN(date.getTime()) ? 
                    date.toLocaleTimeString('en-US', { hour: '2-digit', minute: '2-digit' }) : 
                    (log.access_time || 'Invalid Date');
                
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

        function changeModalLogsItemsPerPage() {
            modalLogsItemsPerPage = parseInt(document.getElementById('modal-logs-items-per-page').value);
            modalLogsCurrentPage = 1;
            renderModalAccessLogs();
        }

        function refreshModalAccessLogs() {
            if (accessLogsTenantId) {
                loadAccessLogsForTenant(accessLogsTenantId);
            }
        }

        function toggleModalAutoRefresh() {
            const checkbox = document.getElementById('modal-auto-refresh-checkbox');
            if (checkbox.checked) {
                modalAutoRefreshInterval = setInterval(refreshModalAccessLogs, 5000);
            } else {
                if (modalAutoRefreshInterval) {
                    clearInterval(modalAutoRefreshInterval);
                    modalAutoRefreshInterval = null;
                }
            }
        }

        // Search input for modal (disabled — replaced by Export PDF)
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
                const d = log.created_at || log.timestamp || '';
                const date = d ? new Date(d).toLocaleDateString('en-US',{year:'numeric',month:'short',day:'numeric'}) : 'N/A';
                const time = d ? new Date(d).toLocaleTimeString('en-US',{hour:'2-digit',minute:'2-digit',second:'2-digit'}) : 'N/A';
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

        function updatePhilippineTime() {
            const now = new Date();
            const manilaTime = new Date(now.toLocaleString('en-US', { timeZone: 'Asia/Manila' }));

            const timeTarget = document.getElementById('ph-time');
            const dateTarget = document.getElementById('ph-date');

            if (!timeTarget || !dateTarget) {
                return;
            }

            timeTarget.textContent = manilaTime.toLocaleTimeString('en-US', {
                hour: '2-digit',
                minute: '2-digit',
                second: '2-digit',
                hour12: true,
            });

            dateTarget.textContent = manilaTime.toLocaleDateString('en-US', {
                month: 'short',
                day: 'numeric',
                year: 'numeric',
            });
        }

        updatePhilippineTime();
        setInterval(updatePhilippineTime, 1000);

        const notificationMenu = document.querySelector('.notification-menu');
        const notificationBellBtn = document.querySelector('.notification-bell-btn');
        const notificationDropdown = document.querySelector('.notification-dropdown');

        if (notificationMenu && notificationBellBtn && notificationDropdown) {
            notificationBellBtn.addEventListener('click', function(event) {
                event.stopPropagation();
                notificationDropdown.classList.toggle('show');
            });

            document.addEventListener('click', function(event) {
                if (!notificationMenu.contains(event.target)) {
                    notificationDropdown.classList.remove('show');
                }
            });

            const storageKey = 'staffBellReadItems';
            const previewRows = Array.from(notificationDropdown.querySelectorAll('div[style*="padding: 12px"]'));
            const dropdownHeader = notificationDropdown.querySelector('div[style*="padding: 10px 12px"]');
            let markAllBtn = null;

            if (dropdownHeader) {
                const headerLabel = dropdownHeader.textContent.trim() || 'Notifications';
                dropdownHeader.innerHTML = '';
                dropdownHeader.style.display = 'flex';
                dropdownHeader.style.justifyContent = 'space-between';
                dropdownHeader.style.alignItems = 'center';
                dropdownHeader.style.gap = '8px';

                const headerTitle = document.createElement('span');
                headerTitle.textContent = headerLabel;
                headerTitle.style.fontSize = '1rem';
                headerTitle.style.fontWeight = '700';
                headerTitle.style.color = '#2563eb';

                markAllBtn = document.createElement('button');
                markAllBtn.type = 'button';
                markAllBtn.style.fontSize = '0.75rem';
                markAllBtn.style.fontWeight = '700';
                markAllBtn.style.color = '#0891b2';
                markAllBtn.style.background = 'transparent';
                markAllBtn.style.border = 'none';
                markAllBtn.style.cursor = 'pointer';
                markAllBtn.style.padding = '0';

                dropdownHeader.appendChild(headerTitle);
                dropdownHeader.appendChild(markAllBtn);
            }

            function getReadItems() {
                try {
                    const raw = localStorage.getItem(storageKey) || '[]';
                    const parsed = JSON.parse(raw);
                    return Array.isArray(parsed) ? parsed : [];
                } catch (error) {
                    return [];
                }
            }

            function setReadItems(items) {
                localStorage.setItem(storageKey, JSON.stringify(items));
            }

            function getBadgeElement() {
                return notificationBellBtn.querySelector('.badge') || document.getElementById('staff-notification-badge');
            }

            function markItemAsRead(itemId) {
                const readItems = new Set(getReadItems());
                readItems.add(itemId);
                setReadItems(Array.from(readItems));
                applyReadState();
            }

            function applyReadState() {
                const readItems = new Set(getReadItems());
                let unreadCount = 0;

                previewRows.forEach((row, index) => {
                    const itemId = row.dataset.notificationId || `notif-${index + 1}`;
                    row.dataset.notificationId = itemId;

                    const isRead = readItems.has(itemId);
                    row.style.cursor = 'pointer';
                    row.style.padding = '14px';
                    row.style.opacity = isRead ? '0.68' : '1';
                    row.style.backgroundColor = isRead ? '#f8fafc' : '#ffffff';

                    const markBtn = row.querySelector('.notification-mark-read-btn');
                    if (markBtn) {
                        markBtn.textContent = isRead ? 'Read' : 'Mark as read';
                        markBtn.disabled = isRead;
                        markBtn.style.color = isRead ? '#94a3b8' : '#0891b2';
                        markBtn.style.cursor = isRead ? 'default' : 'pointer';
                    }

                    if (!isRead) {
                        unreadCount++;
                    }
                });

                const badge = getBadgeElement();
                if (badge) {
                    if (unreadCount > 0) {
                        badge.style.display = '';
                        badge.textContent = String(Math.min(unreadCount, 99));
                    } else {
                        badge.style.display = 'none';
                    }
                }

                if (markAllBtn) {
                    markAllBtn.textContent = unreadCount > 0 ? 'Mark all as read' : 'All read';
                    markAllBtn.disabled = unreadCount === 0;
                    markAllBtn.style.opacity = unreadCount === 0 ? '0.6' : '1';
                }
            }

            previewRows.forEach((row, index) => {
                const itemId = row.dataset.notificationId || `notif-${index + 1}`;
                row.dataset.notificationId = itemId;

                let markBtn = row.querySelector('.notification-mark-read-btn');
                if (!markBtn) {
                    markBtn = document.createElement('button');
                    markBtn.type = 'button';
                    markBtn.className = 'notification-mark-read-btn';
                    markBtn.style.marginTop = '8px';
                    markBtn.style.padding = '0';
                    markBtn.style.border = 'none';
                    markBtn.style.background = 'transparent';
                    markBtn.style.fontSize = '0.76rem';
                    markBtn.style.fontWeight = '700';
                    row.appendChild(markBtn);
                }

                markBtn.addEventListener('click', function(event) {
                    event.stopPropagation();
                    markItemAsRead(itemId);
                });

                row.addEventListener('click', function() {
                    markItemAsRead(itemId);

                    const openUrl = row.dataset.openUrl || '';
                    if (openUrl !== '') {
                        window.location.href = openUrl;
                        return;
                    }

                    const rowText = (row.textContent || '').toLowerCase();

                    if (rowText.includes('booking') && (rowText.includes('submitted') || rowText.includes('pending') || rowText.includes('waiting'))) {
                        window.location.href = '<?= base_url('staff/bookings') ?>';
                        return;
                    }

                    if (rowText.includes('booking') && rowText.includes('approved')) {
                        window.location.href = '<?= base_url('staff/tenants') ?>';
                        return;
                    }

                    if (rowText.includes('assigned pad') || rowText.includes('pad assigned') || rowText.includes('admin assigned')) {
                        window.location.href = '<?= base_url('staff/pads') ?>';
                        return;
                    }

                    window.location.href = '<?= base_url('staff/notifications') ?>';
                });
            });

            if (markAllBtn) {
                markAllBtn.addEventListener('click', function(event) {
                    event.stopPropagation();
                    const allIds = previewRows.map((row, index) => row.dataset.notificationId || `notif-${index + 1}`);
                    setReadItems(allIds);
                    applyReadState();
                });
            }

            applyReadState();
        }

        const headerProfileBtn = document.getElementById('headerProfileBtn');
        const headerProfileDropdown = document.getElementById('headerProfileDropdown');

        if (headerProfileBtn && headerProfileDropdown) {
            headerProfileBtn.addEventListener('click', function(event) {
                event.stopPropagation();
                headerProfileDropdown.classList.toggle('show');
            });

            document.addEventListener('click', function(event) {
                if (!headerProfileBtn.contains(event.target) && !headerProfileDropdown.contains(event.target)) {
                    headerProfileDropdown.classList.remove('show');
                }
            });
        }

    </script>
</body>
</html>