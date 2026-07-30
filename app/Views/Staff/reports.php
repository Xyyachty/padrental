<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reports - Pad Rental Management</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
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
            transform: none;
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
        
        .action-btn.warning {
            background: linear-gradient(135deg, var(--warning) 0%, #d97706 100%);
        }
        
        .action-btn.warning:hover {
            box-shadow: 0 5px 15px rgba(245, 158, 11, 0.3);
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
        
        /* Pagination Styles */
        .page-btn {
            transition: all 0.2s ease;
            padding: 0.5rem 1rem;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            background: white;
            color: var(--primary);
            cursor: pointer;
        }
        
        .page-btn:hover:not(:disabled) {
            background-color: rgba(55, 118, 161, 0.1) !important;
            transform: translateY(-1px);
        }
        
        .page-btn.active {
            background-color: var(--primary) !important;
            color: white !important;
            border-color: var(--primary) !important;
        }
        
        .page-btn:disabled {
            opacity: 0.5;
            cursor: not-allowed;
        }

        .report-pagination {
            display: none;
            justify-content: space-between;
            align-items: center;
            gap: 0.75rem;
            flex-wrap: wrap;
            padding: 0.9rem 1.5rem;
            border-top: 1px solid #f1f5f9;
        }

        .report-pagination.show {
            display: flex;
        }

        .report-pagination-info {
            font-size: 0.82rem;
            color: #64748b;
        }

        .report-pagination-controls {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 0.4rem;
        }
        
        /* Reports Grid */
        .reports-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }
        
        .report-card {
            background: white;
            border-radius: 16px;
            box-shadow: var(--card-shadow);
            overflow: hidden;
            transition: var(--transition);
            cursor: pointer;
            position: relative;
        }
        
        .report-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
        }
        
        .report-header {
            padding: 1.5rem;
            display: flex;
            align-items: center;
            gap: 1rem;
        }
        
        .report-icon {
            width: 60px;
            height: 60px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            flex-shrink: 0;
        }
        
        .report-icon.blue {
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
            color: white;
        }
        
        .report-icon.green {
            background: linear-gradient(135deg, var(--success) 0%, #059669 100%);
            color: white;
        }
        
        .report-icon.orange {
            background: linear-gradient(135deg, var(--warning) 0%, #d97706 100%);
            color: white;
        }
        
        .report-icon.purple {
            background: linear-gradient(135deg, var(--secondary) 0%, #7c3aed 100%);
            color: white;
        }
        
        .report-title {
            font-size: 1.1rem;
            font-weight: 600;
            color: #1e293b;
        }
        
        .report-desc {
            padding: 0 1.5rem 1.5rem;
            color: #64748b;
            font-size: 0.9rem;
        }
        
        /* Table Styles */
        .table-container {
            background: white;
            border-radius: 16px;
            box-shadow: var(--card-shadow);
            overflow: hidden;
            margin-top: 1.5rem;
            display: none;
        }
        
        .table-container.show {
            display: block;
            animation: fadeIn 0.3s ease-out;
        }
        
        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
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
        
        .status.occupied {
            background-color: rgba(16, 185, 129, 0.1);
            color: var(--success);
        }
        
        .status.available {
            background-color: rgba(0, 58, 107, 0.1);
            color: var(--primary);
        }
        
        .status.maintenance {
            background-color: rgba(245, 158, 11, 0.1);
            color: var(--warning);
        }
        
        .status.paid {
            background-color: rgba(16, 185, 129, 0.1);
            color: var(--success);
        }
        
        .status.unpaid {
            background-color: rgba(239, 68, 68, 0.1);
            color: var(--danger);
        }
        
        .status.granted {
            background-color: rgba(16, 185, 129, 0.1);
            color: var(--success);
        }
        
        .status.denied {
            background-color: rgba(239, 68, 68, 0.1);
            color: var(--danger);
        }

        .status.rejected {
            background-color: rgba(239, 68, 68, 0.1);
            color: var(--danger);
        }
        
        .status.completed {
            background-color: rgba(16, 185, 129, 0.1);
            color: var(--success);
        }
        
        .status.scheduled {
            background-color: rgba(0, 58, 107, 0.1);
            color: var(--primary);
        }
        
        .action-buttons {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
        }

        .inline-detail-btn {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 6px 10px;
            border-radius: 8px;
            border: 1px solid #c7d2fe;
            background: #eef2ff;
            color: #3730a3;
            font-size: 0.75rem;
            font-weight: 700;
            cursor: pointer;
            transition: var(--transition);
        }

        .inline-detail-btn:hover {
            background: #e0e7ff;
        }

        .payment-info-modal {
            position: fixed;
            inset: 0;
            background: rgba(15, 23, 42, 0.56);
            backdrop-filter: blur(2px);
            -webkit-backdrop-filter: blur(2px);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            overflow-y: auto;
            z-index: 1600;
            opacity: 0;
            visibility: hidden;
            pointer-events: none;
            transition: opacity 0.2s ease;
        }

        .payment-info-modal.show {
            opacity: 1;
            visibility: visible;
            pointer-events: auto;
        }

        .payment-info-card {
            width: min(760px, calc(100vw - 28px));
            max-height: min(88vh, 820px);
            margin: 0;
            background: #ffffff;
            border: 1px solid rgba(15, 23, 42, 0.08);
            border-radius: 18px;
            box-shadow: 0 26px 70px rgba(15, 23, 42, 0.34);
            display: flex;
            flex-direction: column;
            overflow: hidden;
            transform: translateY(14px) scale(0.98);
            opacity: 0;
            transition: transform 0.22s ease, opacity 0.22s ease;
        }

        .payment-info-modal.show .payment-info-card {
            transform: translateY(0) scale(1);
            opacity: 1;
        }

        .payment-info-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 16px 18px;
            border-bottom: 1px solid #e5e7eb;
            background: linear-gradient(135deg, #f8fbff 0%, #eef4ff 100%);
        }

        .payment-info-title {
            font-size: 1.06rem;
            font-weight: 700;
            color: #0f2f5a;
            letter-spacing: 0.01em;
        }

        .payment-info-close {
            width: 30px;
            height: 30px;
            border: 1px solid #dbe4f1;
            border-radius: 999px;
            background: #ffffff;
            color: #475569;
            font-size: 1.1rem;
            cursor: pointer;
            line-height: 1;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            transition: var(--transition);
        }

        .payment-info-close:hover {
            color: #b91c1c;
            border-color: #fecaca;
            background: #fff1f2;
        }

        .payment-info-content {
            padding: 18px;
            overflow-y: auto;
            background: linear-gradient(180deg, #fcfdff 0%, #f8fafc 100%);
        }

        .payment-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(230px, 1fr));
            gap: 10px;
        }

        .payment-field {
            border: 1px solid #dbe4f1;
            border-radius: 12px;
            background: #ffffff;
            padding: 10px 11px;
            box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.7);
        }

        .payment-field-label {
            font-size: 0.68rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.06em;
            color: #64748b;
        }

        .payment-field-value {
            margin-top: 4px;
            font-size: 0.93rem;
            font-weight: 600;
            color: #1e293b;
            word-break: break-word;
        }

        .payment-section {
            margin-top: 10px;
            border: 1px solid #dbe4f1;
            border-radius: 12px;
            background: #ffffff;
            padding: 11px 12px;
        }

        .payment-section-title {
            font-size: 0.68rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.06em;
            color: #64748b;
        }

        .payment-section-body {
            margin-top: 6px;
            font-size: 0.9rem;
            color: #334155;
            line-height: 1.4;
        }

        .payment-status-pill {
            display: inline-flex;
            align-items: center;
            border-radius: 999px;
            padding: 6px 10px;
            font-size: 0.78rem;
            font-weight: 700;
            letter-spacing: 0.01em;
            border: 1px solid #cbd5e1;
            color: #334155;
            background: #f1f5f9;
        }

        .payment-status-pill.paid {
            border-color: #bbf7d0;
            background: #ecfdf5;
            color: #047857;
        }

        .payment-empty-state {
            border: 1px dashed #cbd5e1;
            border-radius: 12px;
            padding: 14px;
            font-size: 0.88rem;
            color: #64748b;
            background: #f8fafc;
            text-align: center;
        }

        .payment-info-footer {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
            padding: 12px 16px;
            border-top: 1px solid #e5e7eb;
            background: #f8fafc;
        }

        .payment-info-close-btn {
            padding: 8px 14px;
            border-radius: 8px;
            border: none;
            background: linear-gradient(135deg, #334155 0%, #1f2937 100%);
            color: #ffffff;
            font-weight: 700;
            cursor: pointer;
            transition: var(--transition);
        }

        .payment-info-close-btn:hover {
            filter: brightness(1.08);
        }

        .payment-receipt-link {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 8px 12px;
            border-radius: 8px;
            border: 1px solid #c7d2fe;
            background: #eef2ff;
            color: #3730a3;
            text-decoration: none;
            font-size: 0.8rem;
            font-weight: 700;
            transition: var(--transition);
        }

        .payment-receipt-link:hover {
            background: #e0e7ff;
        }

        @media (max-width: 640px) {
            .payment-info-modal {
                padding: 12px;
            }

            .payment-info-card {
                width: calc(100vw - 16px);
                max-height: 92vh;
            }

            .payment-info-title {
                font-size: 0.96rem;
            }

            .payment-info-content {
                padding: 12px;
            }

            .payment-grid {
                grid-template-columns: 1fr;
            }
        }
        
        /* Notification */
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
            
            .reports-grid {
                grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            }
        }
        
        @media (max-width: 768px) {
            .page-wrapper {
                flex-direction: column;
            }
            
            .sidebar {
                width: 100%;
                height: auto;
                position: relative;
            }
            
            .table-actions {
                flex-direction: column;
            }
            
            .action-buttons {
                flex-direction: column;
            }
            
            .reports-grid {
                grid-template-columns: 1fr;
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
                    <a href="<?= base_url('staff/tenants') ?>">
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
                    <a href="<?= base_url('staff/reports') ?>" class="active">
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
                        <div class="header-title">Reports</div>
                        <div class="header-subtitle">Track occupancy, revenue, and rental performance insights</div>
                    </div>
                    <div class="header-actions">
                        <div class="time-widget">
                            <i class="far fa-clock"></i>
                            <div class="time-info">
                                <span class="time-val" id="header-time">00:00:00</span>
                                <span class="date-val" id="header-date">Loading...</span>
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
                        <div style="font-size: 0.85rem; margin-top: 0.25rem; opacity: 0.9;">Report values will remain empty until pads are assigned to your account.</div>
                    <?php else: ?>
                        <strong><i class="fas fa-circle-info" style="margin-right: 6px;"></i>Scoped reports view enabled.</strong>
                        <div style="font-size: 0.85rem; margin-top: 0.25rem; opacity: 0.9;">Report data only includes your <?= (int)$assignedPadCount ?> assigned pad<?= (int)$assignedPadCount !== 1 ? 's' : '' ?>.</div>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
            
            <div class="container">
                <div style="background:#fff;border:1px solid #e2e8f0;border-radius:16px;padding:1.25rem;margin-bottom:1.25rem;box-shadow:var(--card-shadow);">
                    <h3 style="font-size:1.25rem;font-weight:700;color:#003A6B;">Reports At A Glance</h3>
                    <p style="font-size:0.9rem;color:#64748b;margin-top:0.2rem;">Quick summary first, then open any detailed report below.</p>

                    <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(220px,1fr));gap:0.85rem;margin-top:1rem;">
                        <div style="padding:0.9rem;border-radius:12px;background:#eff6ff;border:1px solid #bfdbfe;">
                            <p style="font-size:0.72rem;font-weight:700;text-transform:uppercase;color:#1d4ed8;letter-spacing:0.08em;">Active Occupancy</p>
                            <p id="kpi-occupied" style="font-size:1.75rem;font-weight:700;color:#003A6B;">--</p>
                            <p style="font-size:0.75rem;color:#64748b;">Approved active rentals</p>
                        </div>
                        <div style="padding:0.9rem;border-radius:12px;background:#ecfdf5;border:1px solid #bbf7d0;">
                            <p style="font-size:0.72rem;font-weight:700;text-transform:uppercase;color:#047857;letter-spacing:0.08em;">Total Revenue</p>
                            <p id="kpi-revenue" style="font-size:1.75rem;font-weight:700;color:#047857;">--</p>
                            <p style="font-size:0.75rem;color:#64748b;">Recorded payments total</p>
                        </div>
                        <div style="padding:0.9rem;border-radius:12px;background:#eef2ff;border:1px solid #c7d2fe;">
                            <p style="font-size:0.72rem;font-weight:700;text-transform:uppercase;color:#4338ca;letter-spacing:0.08em;">Payment Compliance</p>
                            <p id="kpi-compliance" style="font-size:1.75rem;font-weight:700;color:#4338ca;">--</p>
                            <p style="font-size:0.75rem;color:#64748b;">Paid tenants vs total</p>
                        </div>
                        <div style="padding:0.9rem;border-radius:12px;background:#fffbeb;border:1px solid #fde68a;">
                            <p style="font-size:0.72rem;font-weight:700;text-transform:uppercase;color:#b45309;letter-spacing:0.08em;">Access Attempts</p>
                            <p id="kpi-access" style="font-size:1.75rem;font-weight:700;color:#b45309;">--</p>
                            <p style="font-size:0.75rem;color:#64748b;">Latest access log entries</p>
                        </div>
                    </div>

                    <div style="margin-top:0.9rem;border:1px solid #e5e7eb;border-radius:12px;background:#f8fafc;padding:0.85rem;">
                        <p style="font-size:0.82rem;font-weight:700;color:#334155;"><i class="fas fa-lightbulb" style="color:#f59e0b;margin-right:6px;"></i>Insight</p>
                        <p id="reportInsight" style="font-size:0.88rem;color:#64748b;margin-top:0.2rem;">Loading report insight...</p>
                    </div>
                </div>

                <div style="background:#fff;border:1px solid #e2e8f0;border-radius:16px;padding:1.25rem;box-shadow:var(--card-shadow);">
                    <div style="display:flex;flex-wrap:wrap;gap:0.6rem;">
                        <button class="action-btn small" onclick="generateReport('occupancy')"><i class="fas fa-home"></i> Occupancy</button>
                        <button class="action-btn small success" onclick="generateReport('paid-by-period')"><i class="fas fa-calendar-check"></i> Paid By Period</button>
                        <button class="action-btn small success" onclick="generateReport('revenue')"><i class="fas fa-chart-line"></i> Revenue</button>
                        <button class="action-btn small" style="background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);" onclick="generateReport('rejected-bookings')"><i class="fas fa-ban"></i> Rejected Bookings</button>
                        <button class="action-btn small" style="background: linear-gradient(135deg, #f97316 0%, #ea580c 100%);" onclick="generateReport('early-end-contract')"><i class="fas fa-user-slash"></i> Early End Contract</button>
                        <button class="action-btn small warning" onclick="generateReport('access-logs')"><i class="fas fa-fingerprint"></i> Access Logs</button>
                        <button class="action-btn small" style="background: linear-gradient(135deg, #0891b2 0%, #0e7490 100%);" onclick="generateReport('completed-rent')"><i class="fas fa-flag-checkered"></i> Completed Rent</button>
                        <button class="action-btn small" style="background: linear-gradient(135deg, #0ea5e9 0%, #0284c7 100%);" onclick="generateReport('completed-visit')"><i class="fas fa-clipboard-check"></i> Completed Visit</button>
                    </div>

                    <div style="margin-top:0.8rem;display:grid;grid-template-columns:repeat(auto-fit,minmax(190px,1fr));gap:0.6rem;align-items:end;">
                        <div>
                            <label for="staff-paid-period-filter" style="display:block;font-size:0.72rem;font-weight:700;text-transform:uppercase;letter-spacing:0.08em;color:#64748b;margin-bottom:0.25rem;">Paid Filter</label>
                            <select id="staff-paid-period-filter" style="width:100%;padding:0.5rem 0.65rem;border:1px solid #cbd5e1;border-radius:10px;background:#fff;color:#0f172a;font-size:0.86rem;outline:none;">
                                <option value="this_month">This Month</option>
                                <option value="last_month">Last Month</option>
                                <option value="this_year">This Year</option>
                                <option value="month_1">January</option>
                                <option value="month_2">February</option>
                                <option value="month_3">March</option>
                                <option value="month_4">April</option>
                                <option value="month_5">May</option>
                                <option value="month_6">June</option>
                                <option value="month_7">July</option>
                                <option value="month_8">August</option>
                                <option value="month_9">September</option>
                                <option value="month_10">October</option>
                                <option value="month_11">November</option>
                                <option value="month_12">December</option>
                                <option value="custom_year">Custom Year</option>
                            </select>
                        </div>
                        <div id="staff-paid-year-wrap" style="display:none;">
                            <label for="staff-paid-year-filter" style="display:block;font-size:0.72rem;font-weight:700;text-transform:uppercase;letter-spacing:0.08em;color:#64748b;margin-bottom:0.25rem;">Year</label>
                            <select id="staff-paid-year-filter" style="width:100%;padding:0.5rem 0.65rem;border:1px solid #cbd5e1;border-radius:10px;background:#fff;color:#0f172a;font-size:0.86rem;outline:none;"></select>
                        </div>
                        <div>
                            <button id="staff-apply-paid-filter" type="button" class="action-btn small" style="background:linear-gradient(135deg,#334155 0%,#1e293b 100%);width:100%;justify-content:center;">
                                <i class="fas fa-filter"></i> Apply Filter
                            </button>
                        </div>
                    </div>

                    <div id="table-container" class="table-container" style="margin-top:1rem;">
                        <div class="table-header">
                            <div class="table-title" id="report-title">Report Title</div>
                            <div class="table-actions">
                                <button class="action-btn small secondary" onclick="closeReport()">
                                    <i class="fas fa-times"></i> Close
                                </button>
                            </div>
                        </div>

                        <table class="data-table">
                            <thead id="report-thead"></thead>
                            <tbody id="report-tbody"></tbody>
                        </table>
                        <div id="report-pagination" class="report-pagination"></div>
                    </div>

                    <div id="staff-payment-info-modal" class="payment-info-modal">
                        <div class="payment-info-card">
                            <div class="payment-info-header">
                                <h5 class="payment-info-title"><i class="fas fa-receipt" style="margin-right:8px;"></i>Payment Information</h5>
                                <button id="staff-payment-info-close" type="button" class="payment-info-close">&times;</button>
                            </div>
                            <div id="staff-payment-info-content" class="payment-info-content"></div>
                            <div class="payment-info-footer">
                                <button id="staff-payment-info-close-footer" type="button" class="payment-info-close-btn">Close</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Notification -->
    <div id="notification" class="notification">
        <div class="notification-icon">
            <i class="fas fa-check"></i>
        </div>
        <div class="notification-message">
            <strong id="notification-title">Success!</strong>
            <p id="notification-text">Action completed successfully.</p>
        </div>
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

        function mountStaffPaymentModalToBody() {
            const modal = document.getElementById('staff-payment-info-modal');
            if (!modal) return null;

            if (modal.parentElement !== document.body) {
                document.body.appendChild(modal);
            }

            return modal;
        }

        let staffReportCache = {
            occupancy: [],
            completedRents: [],
            completedVisits: [],
            payments: [],
            revenue: null,
            rejectedBookings: [],
            earlyEndedContracts: [],
            accessLogs: [],
        };
        const STAFF_REPORT_ITEMS_PER_PAGE = 10;
        let staffReportPageState = {};
        let staffReportTableState = {};

        function toggleProfileDropdown() {
            const dropdownMenu = document.getElementById('profile-dropdown-menu');
            const dropdownArrow = document.getElementById('dropdown-arrow');
            dropdownMenu.classList.toggle('show');
            dropdownArrow.classList.toggle('open');
        }

        document.addEventListener('click', function(event) {
            const profileDropdown = document.querySelector('.profile-dropdown');
            const dropdownMenu = document.getElementById('profile-dropdown-menu');
            const dropdownArrow = document.getElementById('dropdown-arrow');

            if (profileDropdown && !profileDropdown.contains(event.target)) {
                dropdownMenu.classList.remove('show');
                dropdownArrow.classList.remove('open');
            }
        });

        function currency(value) {
            return '₱' + Number(value || 0).toLocaleString();
        }

        function escapeHtml(value) {
            return String(value ?? '')
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;')
                .replace(/'/g, '&#39;');
        }

        function formatPaymentMethod(value) {
            const raw = String(value || '').trim();
            if (!raw) return '—';

            const key = raw.toLowerCase();
            const labels = {
                cash: 'Cash',
                'pay-arrival': 'Cash',
                gcash: 'GCash',
                paymaya: 'PayMaya',
                renewal: 'Contract Renewal',
            };

            if (labels[key]) return labels[key];
            return raw.charAt(0).toUpperCase() + raw.slice(1);
        }

        function getStaffPaidCoverageLabel(item) {
            const monthNumber = Number(item.paid_month_number || 0);
            const dueDate = item.paid_due_date || null;

            if (monthNumber > 0) {
                if (dueDate) {
                    const parsedDue = parsePaymentDate(dueDate);
                    if (parsedDue) {
                        const monthYear = parsedDue.toLocaleDateString('en-US', {
                            month: 'long',
                            year: 'numeric',
                        });
                        return monthYear + ' (Month ' + monthNumber + ')';
                    }
                }
                return 'Month ' + monthNumber;
            }

            if (dueDate) {
                return safeDate(dueDate);
            }

            return '—';
        }

        function openStaffPaymentInfoModalFromEncoded(encodedPayload) {
            try {
                const item = JSON.parse(decodeURIComponent(String(encodedPayload || '')));
                openStaffPaymentInfoModal(item);
            } catch (error) {
                openStaffPaymentInfoModal(null);
            }
        }

        function openStaffPaymentInfoModal(item) {
            const modal = mountStaffPaymentModalToBody() || document.getElementById('staff-payment-info-modal');
            const content = document.getElementById('staff-payment-info-content');
            if (!modal || !content) return;

            modal.style.alignItems = 'center';
            modal.style.justifyContent = 'center';
            content.scrollTop = 0;
            modal.scrollTop = 0;
            document.body.style.overflow = 'hidden';

            if (!item || typeof item !== 'object') {
                content.innerHTML = '<div class="payment-empty-state">Payment details are unavailable for this record.</div>';
            } else {
                const tenantName = escapeHtml(item.tenant_name || 'N/A');
                const padId = escapeHtml(item.pad_id || 'N/A');
                const monthlyRent = currency(item.monthly_rent || 0);
                const amountPaid = currency(item.amount_paid || 0);
                const paymentDate = safeDate(item.last_payment_date || null);
                const paymentMethod = escapeHtml(formatPaymentMethod(item.payment_method || ''));
                const paymentReference = escapeHtml(item.payment_reference || '—');
                const paymentCoverage = escapeHtml(getStaffPaidCoverageLabel(item));
                const paymentStatus = escapeHtml(item.status || 'N/A');
                const paymentNotes = escapeHtml(item.payment_notes || 'No additional notes');
                const receiptUrl = String(item.payment_receipt_url || '').trim();
                const normalizedStatus = String(item.status || '').trim().toLowerCase();
                const statusClass = normalizedStatus === 'paid' ? 'payment-status-pill paid' : 'payment-status-pill';

                const receiptHtml = receiptUrl !== ''
                    ? '<a href="' + escapeHtml(receiptUrl) + '" target="_blank" class="payment-receipt-link"><i class="fas fa-image"></i>View Uploaded Receipt</a>'
                    : '<span style="font-size:0.8rem;color:#64748b;">No receipt uploaded</span>';

                content.innerHTML =
                    '<div class="payment-grid">' +
                        '<div class="payment-field"><p class="payment-field-label">Tenant</p><p class="payment-field-value">' + tenantName + '</p></div>' +
                        '<div class="payment-field"><p class="payment-field-label">Pad</p><p class="payment-field-value">' + padId + '</p></div>' +
                        '<div class="payment-field"><p class="payment-field-label">Monthly Rent</p><p class="payment-field-value">' + monthlyRent + '</p></div>' +
                        '<div class="payment-field"><p class="payment-field-label">Amount Paid</p><p class="payment-field-value">' + amountPaid + '</p></div>' +
                        '<div class="payment-field"><p class="payment-field-label">Payment Date</p><p class="payment-field-value">' + escapeHtml(paymentDate) + '</p></div>' +
                        '<div class="payment-field"><p class="payment-field-label">Payment Method</p><p class="payment-field-value">' + paymentMethod + '</p></div>' +
                        '<div class="payment-field"><p class="payment-field-label">Reference No.</p><p class="payment-field-value">' + paymentReference + '</p></div>' +
                        '<div class="payment-field"><p class="payment-field-label">Coverage</p><p class="payment-field-value">' + paymentCoverage + '</p></div>' +
                    '</div>' +
                    '<div class="payment-section">' +
                        '<p class="payment-section-title">Status</p>' +
                        '<div class="payment-section-body"><span class="' + statusClass + '">' + paymentStatus + '</span></div>' +
                    '</div>' +
                    '<div class="payment-section">' +
                        '<p class="payment-section-title">Notes</p>' +
                        '<p class="payment-section-body">' + paymentNotes + '</p>' +
                    '</div>' +
                    '<div class="payment-section">' +
                        '<p class="payment-section-title" style="margin-bottom:6px;">Receipt</p>' +
                        '<div class="payment-section-body" style="margin-top:0;">' + receiptHtml + '</div>' +
                    '</div>';
            }

            modal.classList.add('show');
        }

        function closeStaffPaymentInfoModal() {
            const modal = document.getElementById('staff-payment-info-modal');
            if (!modal) return;
            modal.classList.remove('show');
            document.body.style.overflow = '';
        }

        function safeDate(value) {
            if (!value || value === 'No payment yet') return '—';

            const raw = String(value).trim();

            // Handle date-only values (YYYY-MM-DD) without timezone shifting.
            const dateOnlyMatch = raw.match(/^(\d{4})-(\d{2})-(\d{2})$/);
            if (dateOnlyMatch) {
                const year = Number(dateOnlyMatch[1]);
                const month = Number(dateOnlyMatch[2]);
                const day = Number(dateOnlyMatch[3]);
                const dateObj = new Date(year, month - 1, day);
                if (!Number.isNaN(dateObj.getTime())) {
                    return dateObj.toLocaleDateString('en-US', {
                        month: 'long',
                        day: 'numeric',
                        year: 'numeric',
                    });
                }
            }

            // Handle datetime values like YYYY-MM-DD HH:mm:ss.
            const normalized = raw.includes(' ') ? raw.replace(' ', 'T') : raw;
            const parsed = new Date(normalized);
            if (!Number.isNaN(parsed.getTime())) {
                return parsed.toLocaleDateString('en-US', {
                    month: 'long',
                    day: 'numeric',
                    year: 'numeric',
                });
            }

            return raw;
        }

        function isPaidThisMonth(lastPaymentDate) {
            if (!lastPaymentDate || lastPaymentDate === 'No payment yet') return false;
            const now = new Date();
            const currentYm = now.getFullYear() + '-' + String(now.getMonth() + 1).padStart(2, '0');
            return String(lastPaymentDate).startsWith(currentYm);
        }

        function parsePaymentDate(value) {
            if (!value || value === 'No payment yet') return null;
            const parsed = new Date(value);
            return Number.isNaN(parsed.getTime()) ? null : parsed;
        }

        function toggleStaffPaidFilterFields() {
            const periodSelect = document.getElementById('staff-paid-period-filter');
            const yearWrap = document.getElementById('staff-paid-year-wrap');
            if (!periodSelect || !yearWrap) return;

            const period = periodSelect.value;
            const isNamedMonth = period.indexOf('month_') === 0;
            const needsYear = isNamedMonth || period === 'custom_year';
            yearWrap.style.display = needsYear ? 'block' : 'none';
        }

        function populateStaffPaidYearFilterOptions() {
            const yearSelect = document.getElementById('staff-paid-year-filter');
            if (!yearSelect) return;

            const years = new Set();
            const currentYear = new Date().getFullYear();
            years.add(currentYear);
            years.add(currentYear - 1);

            staffReportCache.payments.forEach((item) => {
                const date = parsePaymentDate(item.last_payment_date);
                if (date) years.add(date.getFullYear());
            });

            const sortedYears = Array.from(years).sort((a, b) => b - a);
            yearSelect.innerHTML = sortedYears
                .map((year) => '<option value="' + year + '">' + year + '</option>')
                .join('');
            yearSelect.value = String(currentYear);
        }

        function getStaffPaidFilterLabel(period, month, year) {
            const monthNames = ['January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December'];
            if (period === 'this_month') return 'This Month';
            if (period === 'last_month') return 'Last Month';
            if (period === 'this_year') return 'This Year';
            if (period.indexOf('month_') === 0) return (monthNames[Math.max(1, month) - 1] || 'Selected Month') + ' ' + year;
            if (period === 'custom_year') return String(year);
            return 'Selected Period';
        }

        function isStaffPaidInSelectedPeriod(lastPaymentDate, period, month, year) {
            const date = parsePaymentDate(lastPaymentDate);
            if (!date) return false;

            const now = new Date();
            const paidYear = date.getFullYear();
            const paidMonth = date.getMonth() + 1;

            if (period === 'this_month') {
                return paidYear === now.getFullYear() && paidMonth === (now.getMonth() + 1);
            }

            if (period === 'last_month') {
                let targetYear = now.getFullYear();
                let targetMonth = now.getMonth();
                if (targetMonth === 0) {
                    targetMonth = 12;
                    targetYear -= 1;
                }
                return paidYear === targetYear && paidMonth === targetMonth;
            }

            if (period === 'this_year') {
                return paidYear === now.getFullYear();
            }

            if (period.indexOf('month_') === 0) {
                return paidYear === Number(year) && paidMonth === Number(month);
            }

            if (period === 'custom_year') {
                return paidYear === Number(year);
            }

            return true;
        }

        function tableShell(headers, rows) {
            if (!rows.length) {
                return '<tr><td colspan="' + headers.length + '" style="text-align:center;">No records found for this report.</td></tr>';
            }

            return rows.map((row) => '<tr>' + row.map((cell) => '<td>' + cell + '</td>').join('') + '</tr>').join('');
        }

        function getStaffPaginationTokens(currentPage, totalPages) {
            if (totalPages <= 7) {
                return Array.from({ length: totalPages }, (_, idx) => idx + 1);
            }

            const tokens = [1];
            const start = Math.max(2, currentPage - 1);
            const end = Math.min(totalPages - 1, currentPage + 1);

            if (start > 2) {
                tokens.push('ellipsis-left');
            }

            for (let page = start; page <= end; page++) {
                tokens.push(page);
            }

            if (end < totalPages - 1) {
                tokens.push('ellipsis-right');
            }

            tokens.push(totalPages);
            return tokens;
        }

        function renderPaginatedStaffTable(reportKey, headers, rows) {
            const reportTbody = document.getElementById('report-tbody');
            const paginationContainer = document.getElementById('report-pagination');

            if (!reportTbody || !paginationContainer) {
                return;
            }

            staffReportTableState[reportKey] = { headers, rows };

            if (!rows.length) {
                staffReportPageState[reportKey] = 1;
                reportTbody.innerHTML = tableShell(headers, rows);
                paginationContainer.innerHTML = '';
                paginationContainer.classList.remove('show');
                return;
            }

            const totalItems = rows.length;
            const totalPages = Math.max(1, Math.ceil(totalItems / STAFF_REPORT_ITEMS_PER_PAGE));
            const currentPage = Math.min(
                Math.max(Number(staffReportPageState[reportKey] || 1), 1),
                totalPages
            );

            staffReportPageState[reportKey] = currentPage;

            const startIndex = (currentPage - 1) * STAFF_REPORT_ITEMS_PER_PAGE;
            const endIndex = Math.min(startIndex + STAFF_REPORT_ITEMS_PER_PAGE, totalItems);
            const paginatedRows = rows.slice(startIndex, endIndex);
            const tokens = getStaffPaginationTokens(currentPage, totalPages);

            reportTbody.innerHTML = tableShell(headers, paginatedRows);

            let controls = '';
            controls += '<button type="button" class="page-btn" ' + (currentPage === 1 ? 'disabled' : '') + ' onclick="changeStaffReportPage(\'' + reportKey + '\',' + (currentPage - 1) + ')">Prev</button>';

            tokens.forEach((token) => {
                if (typeof token !== 'number') {
                    controls += '<span style="padding:0 0.35rem;color:#94a3b8;font-weight:700;">...</span>';
                    return;
                }

                const activeClass = token === currentPage ? ' active' : '';
                controls += '<button type="button" class="page-btn' + activeClass + '" onclick="changeStaffReportPage(\'' + reportKey + '\',' + token + ')">' + token + '</button>';
            });

            controls += '<button type="button" class="page-btn" ' + (currentPage === totalPages ? 'disabled' : '') + ' onclick="changeStaffReportPage(\'' + reportKey + '\',' + (currentPage + 1) + ')">Next</button>';

            paginationContainer.innerHTML =
                '<div class="report-pagination-info">Showing ' + (startIndex + 1) + '-' + endIndex + ' of ' + totalItems + ' record(s)</div>' +
                '<div class="report-pagination-controls">' + controls + '</div>';
            paginationContainer.classList.add('show');
        }

        function changeStaffReportPage(reportKey, page) {
            const reportState = staffReportTableState[reportKey];
            if (!reportState) {
                return;
            }

            staffReportPageState[reportKey] = Math.max(1, Number(page) || 1);
            renderPaginatedStaffTable(reportKey, reportState.headers, reportState.rows);
        }

        function renderOverview() {
            const occupancyCount = staffReportCache.occupancy.length;
            const revenue = staffReportCache.revenue || { total_revenue: 0 };
            const payments = staffReportCache.payments;
            const paidCount = payments.filter((p) => p.status === 'Paid').length;
            const compliance = payments.length > 0 ? Math.round((paidCount / payments.length) * 100) : 0;
            const accessCount = staffReportCache.accessLogs.length;

            document.getElementById('kpi-occupied').textContent = occupancyCount.toString();
            document.getElementById('kpi-revenue').textContent = currency(revenue.total_revenue);
            document.getElementById('kpi-compliance').textContent = compliance + '%';
            document.getElementById('kpi-access').textContent = accessCount.toString();

            const insight = document.getElementById('reportInsight');
            if (accessCount > 0) {
                const denied = staffReportCache.accessLogs.filter((x) => String(x.status).toLowerCase() === 'denied').length;
                insight.textContent = 'There are ' + denied + ' denied access attempt(s) in recent logs. Review denied events and verify tenant credentials together with payment follow-up.';
            } else {
                insight.textContent = 'No access logs available yet. Focus on occupancy and payment status reports for current operations.';
            }
        }

        async function generateReport(reportType) {
            const tableContainer = document.getElementById('table-container');
            const reportTitle = document.getElementById('report-title');
            const reportThead = document.getElementById('report-thead');
            const reportTbody = document.getElementById('report-tbody');

            if (!tableContainer || !reportTitle || !reportThead || !reportTbody) {
                return;
            }

            tableContainer.classList.add('show');

            if (reportType === 'occupancy') {
                reportTitle.textContent = 'Occupancy Details';
                reportThead.innerHTML = '<tr><th>Pad</th><th>Tenant</th><th>Monthly Rent</th><th>Start Date</th><th>End Date</th><th>Status</th></tr>';
                const headers = ['Pad', 'Tenant', 'Monthly Rent', 'Start Date', 'End Date', 'Status'];
                const rows = staffReportCache.occupancy.map((item) => [
                    item.pad_id,
                    item.tenant_name,
                    currency(item.monthly_rent),
                    safeDate(item.rent_start_date),
                    safeDate(item.rent_end_date),
                    '<span class="status occupied">Occupied</span>',
                ]);
                renderPaginatedStaffTable('occupancy', headers, rows);
                return;
            }

            if (reportType === 'completed-rent') {
                reportTitle.textContent = 'Completed Rent Details';
                reportThead.innerHTML = '<tr><th>Pad</th><th>Tenant</th><th>Monthly Rent</th><th>Start Date</th><th>End Date</th><th>Deposit Rule</th><th>Returned Deposit</th><th>Note Reason</th><th>Status</th></tr>';
                const headers = ['Pad', 'Tenant', 'Monthly Rent', 'Start Date', 'End Date', 'Deposit Rule', 'Returned Deposit', 'Note Reason', 'Status'];
                const rows = staffReportCache.completedRents.map((item) => [
                    item.pad_id || 'N/A',
                    item.tenant_name || 'N/A',
                    currency(item.monthly_rent),
                    safeDate(item.rent_start_date),
                    safeDate(item.rent_end_date),
                    escapeHtml(item.deposit_rule || 'Not Returned'),
                    currency(item.returned_deposit_amount || 0),
                    escapeHtml(item.deposit_reason || 'Deposit is still held.'),
                    '<span class="status completed">Completed</span>',
                ]);
                renderPaginatedStaffTable('completed-rent', headers, rows);
                return;
            }

            if (reportType === 'completed-visit') {
                reportTitle.textContent = 'Completed Visit Details';
                reportThead.innerHTML = '<tr><th>Pad</th><th>Tenant</th><th>Email</th><th>Phone</th><th>Visit Date</th><th>Visit Time</th><th>Completed On</th><th>Status</th></tr>';
                const headers = ['Pad', 'Tenant', 'Email', 'Phone', 'Visit Date', 'Visit Time', 'Completed On', 'Status'];
                const rows = staffReportCache.completedVisits.map((item) => [
                    item.pad_id || 'N/A',
                    item.tenant_name || 'N/A',
                    item.tenant_email || 'N/A',
                    item.tenant_phone || 'N/A',
                    safeDate(item.visit_date),
                    item.visit_time || 'N/A',
                    safeDate(item.completed_at),
                    '<span class="status completed">Completed</span>',
                ]);
                renderPaginatedStaffTable('completed-visit', headers, rows);
                return;
            }

            if (reportType === 'paid-this-month' || reportType === 'paid-by-period') {
                const periodSelect = document.getElementById('staff-paid-period-filter');
                const yearSelect = document.getElementById('staff-paid-year-filter');

                const selectedPeriod = periodSelect ? periodSelect.value : 'this_month';
                const selectedMonth = selectedPeriod.indexOf('month_') === 0
                    ? Number(String(selectedPeriod).split('_')[1] || 1)
                    : 1;
                const selectedYear = yearSelect ? Number(yearSelect.value || new Date().getFullYear()) : new Date().getFullYear();
                const periodLabel = getStaffPaidFilterLabel(selectedPeriod, selectedMonth, selectedYear);

                reportTitle.textContent = 'Paid - ' + periodLabel;
                reportThead.innerHTML = '<tr><th>Tenant</th><th>Pad</th><th>Monthly Rent</th><th>Payment Date</th><th>Amount Paid</th><th>Status</th><th>Action</th></tr>';
                const headers = ['Tenant', 'Pad', 'Monthly Rent', 'Payment Date', 'Amount Paid', 'Status', 'Action'];
                const rows = staffReportCache.payments
                    .filter((item) => item.status === 'Paid' && isStaffPaidInSelectedPeriod(item.last_payment_date, selectedPeriod, selectedMonth, selectedYear))
                    .map((item) => {
                        const encodedItem = encodeURIComponent(JSON.stringify(item));
                        const actionButton = '<button type="button" class="inline-detail-btn" onclick="openStaffPaymentInfoModalFromEncoded(\'' + encodedItem + '\')"><i class="fas fa-eye"></i>View Details</button>';

                        return [
                            item.tenant_name,
                            item.pad_id,
                            currency(item.monthly_rent),
                            safeDate(item.last_payment_date),
                            currency(item.amount_paid),
                            '<span class="status paid">Paid</span>',
                            actionButton,
                        ];
                    });
                const paidReportKey = 'paid-by-period-' + selectedPeriod + '-' + selectedMonth + '-' + selectedYear;
                renderPaginatedStaffTable(paidReportKey, headers, rows);
                return;
            }

            if (reportType === 'rejected-bookings') {
                reportTitle.textContent = 'Rejected Bookings';
                reportThead.innerHTML = '<tr><th>Ref #</th><th>Tenant</th><th>Pad</th><th>Payment Method</th><th>Rejected At</th><th>Reason</th><th>Status</th></tr>';
                const headers = ['Ref #', 'Tenant', 'Pad', 'Payment Method', 'Rejected At', 'Reason', 'Status'];
                const rows = staffReportCache.rejectedBookings.map((item) => [
                    '#' + String(item.booking_id || ''),
                    item.tenant_name || 'N/A',
                    item.pad_id || 'N/A',
                    escapeHtml(formatPaymentMethod(item.payment_method || '')),
                    safeDate(item.rejected_at),
                    item.reason || 'No reason provided',
                    '<span class="status rejected">Rejected</span>',
                ]);
                renderPaginatedStaffTable('rejected-bookings', headers, rows);
                return;
            }

            if (reportType === 'early-end-contract') {
                reportTitle.textContent = 'Early Ended Contracts';
                reportThead.innerHTML = '<tr><th>Ref #</th><th>Tenant</th><th>Pad</th><th>Ended At</th><th>Reason</th><th>Deposit Rule</th><th>Status</th></tr>';
                const headers = ['Ref #', 'Tenant', 'Pad', 'Ended At', 'Reason', 'Deposit Rule', 'Status'];
                const rows = staffReportCache.earlyEndedContracts.map((item) => [
                    '#' + String(item.booking_id || ''),
                    item.tenant_name || 'N/A',
                    item.pad_id || 'N/A',
                    safeDate(item.ended_at),
                    item.reason || 'No reason provided',
                    item.deposit_return || 'Forfeited',
                    '<span class="status rejected">Early Ended</span>',
                ]);
                renderPaginatedStaffTable('early-end-contract', headers, rows);
                return;
            }

            if (reportType === 'access-logs') {
                reportTitle.textContent = 'Door Access Logs';
                reportThead.innerHTML = '<tr><th>Date</th><th>Time</th><th>Tenant</th><th>Pad</th><th>Access Type</th><th>Status</th></tr>';
                const headers = ['Date', 'Time', 'Tenant', 'Pad', 'Access Type', 'Status'];

                const sortedLogs = [...staffReportCache.accessLogs].sort((a, b) => {
                    const dateA = new Date(String(a.access_date || '') + 'T' + String(a.access_time || '00:00:00'));
                    const dateB = new Date(String(b.access_date || '') + 'T' + String(b.access_time || '00:00:00'));
                    return dateB - dateA;
                });

                const rows = sortedLogs.map((log) => {
                    const statusLower = String(log.status || '').toLowerCase();
                    const statusClass = statusLower === 'granted' ? 'granted' : 'denied';
                    const accessType = String(log.access_type || '').toLowerCase() === 'fingerprint' ? 'Fingerprint' : 'Keypad';
                    return [
                        safeDate(log.access_date),
                        safeDate(log.access_time),
                        log.tenant_name || 'Unknown',
                        log.pad_id || 'N/A',
                        accessType,
                        '<span class="status ' + statusClass + '">' + (log.status || 'N/A') + '</span>',
                    ];
                });

                renderPaginatedStaffTable('access-logs', headers, rows);
                return;
            }

            reportTitle.textContent = 'Revenue Summary';
            reportThead.innerHTML = '<tr><th>Metric</th><th>Value</th></tr>';
            const headers = ['Metric', 'Value'];
            const revenue = staffReportCache.revenue || { total_revenue: 0, total_payments: 0, average_payment: 0, active_tenants: 0 };
            renderPaginatedStaffTable('revenue-summary', headers, [
                ['Total Revenue', currency(revenue.total_revenue)],
                ['Total Payments', Number(revenue.total_payments || 0).toLocaleString()],
                ['Average Payment', currency(revenue.average_payment)],
                ['Active Tenants', Number(revenue.active_tenants || 0).toLocaleString()],
            ]);
        }

        function closeReport() {
            const tableContainer = document.getElementById('table-container');
            if (tableContainer) {
                tableContainer.classList.remove('show');
            }
        }

        async function initializeReports() {
            try {
                const [occupancyRes, completedRentRes, completedVisitRes, paymentsRes, revenueRes, rejectedBookingsRes, earlyEndedContractsRes, accessRes] = await Promise.all([
                    fetch('<?= base_url('staff/getOccupancyReport') ?>'),
                    fetch('<?= base_url('staff/getCompletedRentReport') ?>'),
                    fetch('<?= base_url('staff/getCompletedVisitReport') ?>'),
                    fetch('<?= base_url('staff/getPaymentStatusReport') ?>'),
                    fetch('<?= base_url('staff/getRevenueReport') ?>'),
                    fetch('<?= base_url('staff/getRejectedBookingsReport') ?>'),
                    fetch('<?= base_url('staff/getEarlyEndedContractsReport') ?>'),
                    fetch('<?= base_url('staff/get-access-logs') ?>'),
                ]);

                const occupancyJson = await occupancyRes.json();
                const completedRentJson = await completedRentRes.json();
                const completedVisitJson = await completedVisitRes.json();
                const paymentsJson = await paymentsRes.json();
                const revenueJson = await revenueRes.json();
                const rejectedBookingsJson = await rejectedBookingsRes.json();
                const earlyEndedContractsJson = await earlyEndedContractsRes.json();
                const accessJson = await accessRes.json();

                staffReportCache.occupancy = occupancyJson.success ? (occupancyJson.data || []) : [];
                staffReportCache.completedRents = completedRentJson.success ? (completedRentJson.data || []) : [];
                staffReportCache.completedVisits = completedVisitJson.success ? (completedVisitJson.data || []) : [];
                staffReportCache.payments = paymentsJson.success ? (paymentsJson.data || []) : [];
                staffReportCache.revenue = revenueJson.success ? (revenueJson.data || null) : null;
                staffReportCache.rejectedBookings = rejectedBookingsJson.success ? (rejectedBookingsJson.data || []) : [];
                staffReportCache.earlyEndedContracts = earlyEndedContractsJson.success ? (earlyEndedContractsJson.data || []) : [];
                staffReportCache.accessLogs = accessJson.success ? (accessJson.logs || []) : [];

                populateStaffPaidYearFilterOptions();
                toggleStaffPaidFilterFields();

                renderOverview();
                generateReport('occupancy');

                const reportFromQuery = String(new URLSearchParams(window.location.search).get('report') || '').toLowerCase();
                if (reportFromQuery && ['occupancy', 'paid-by-period', 'revenue', 'rejected-bookings', 'early-end-contract', 'access-logs', 'completed-rent', 'completed-visit'].includes(reportFromQuery)) {
                    generateReport(reportFromQuery);
                }
            } catch (err) {
                const insight = document.getElementById('reportInsight');
                if (insight) {
                    insight.textContent = 'Unable to load reports right now. Please refresh this page.';
                }
            }
        }

        function updateHeaderLocalTime() {
            const now = new Date();

            const timeTarget = document.getElementById('header-time');
            const dateTarget = document.getElementById('header-date');

            if (!timeTarget || !dateTarget) {
                return;
            }

            timeTarget.textContent = now.toLocaleTimeString(undefined, {
                hour: '2-digit',
                minute: '2-digit',
                second: '2-digit',
                hour12: true,
            });

            dateTarget.textContent = now.toLocaleDateString(undefined, {
                month: 'short',
                day: 'numeric',
                year: 'numeric',
            });
        }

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

        document.addEventListener('DOMContentLoaded', function() {
            updateHeaderLocalTime();
            setInterval(updateHeaderLocalTime, 1000);
            initializeReports();

            const paymentInfoModal = mountStaffPaymentModalToBody() || document.getElementById('staff-payment-info-modal');
            const paymentInfoClose = document.getElementById('staff-payment-info-close');
            const paymentInfoCloseFooter = document.getElementById('staff-payment-info-close-footer');

            if (paymentInfoClose) {
                paymentInfoClose.addEventListener('click', closeStaffPaymentInfoModal);
            }

            if (paymentInfoCloseFooter) {
                paymentInfoCloseFooter.addEventListener('click', closeStaffPaymentInfoModal);
            }

            if (paymentInfoModal) {
                paymentInfoModal.addEventListener('click', function(event) {
                    if (event.target === paymentInfoModal) {
                        closeStaffPaymentInfoModal();
                    }
                });
            }

            document.addEventListener('keydown', function(event) {
                if (event.key === 'Escape') {
                    closeStaffPaymentInfoModal();
                }
            });

            const staffPeriodSelect = document.getElementById('staff-paid-period-filter');
            const staffApplyFilterButton = document.getElementById('staff-apply-paid-filter');

            if (staffPeriodSelect) {
                staffPeriodSelect.addEventListener('change', toggleStaffPaidFilterFields);
            }

            if (staffApplyFilterButton) {
                staffApplyFilterButton.addEventListener('click', function() {
                    generateReport('paid-by-period');
                });
            }
        });
    </script>
</body>
</html>