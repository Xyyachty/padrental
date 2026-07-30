<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment Notifications - Pad Rental Management</title>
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
            border-top: 1px solid rgba(255,255,255,0.08);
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
        
        /* CSS-only tab switching */
        /* Default: Show unpaid, hide paid and templates */
        #unpaid {
            display: block;
        }
        
        #paid {
            display: none;
        }
        
        #templates-tab {
            display: none;
        }
        
        /* When unpaid is targeted, show unpaid and hide paid & templates */
        #unpaid:target {
            display: block !important;
        }
        
        #unpaid:target ~ #paid,
        #unpaid:target ~ #templates-tab {
            display: none !important;
        }
        
        /* When paid is targeted, show paid and hide unpaid & templates */
        #paid:target {
            display: block !important;
        }
        
        body:has(#paid:target) #unpaid,
        body:has(#paid:target) #templates-tab {
            display: none !important;
        }
        
        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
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
        
        .payment-status {
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 500;
            display: inline-block;
        }
        
        .payment-status.paid {
            background-color: rgba(16, 185, 129, 0.1);
            color: var(--success);
        }
        
        .payment-status.pending {
            background-color: rgba(245, 158, 11, 0.1);
            color: var(--warning);
        }
        
        .payment-status.overdue {
            background-color: rgba(239, 68, 68, 0.1);
            color: var(--danger);
        }
        
        .action-buttons {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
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
        
        .modal-content {
            background-color: white;
            border-radius: 16px;
            width: 90%;
            max-width: 600px;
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
        }
        
        .modal-title {
            font-size: 1.3rem;
            font-weight: 700;
            color: #1e293b;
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
        
        .form-group input, .form-group select, .form-group textarea {
            width: 100%;
            padding: 10px 15px;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            font-size: 1rem;
            transition: var(--transition);
        }
        
        .form-group textarea {
            min-height: 120px;
            resize: vertical;
        }
        
        .form-group input:focus, .form-group select:focus, .form-group textarea:focus {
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
        
        /* Payment Details Modal */
        .payment-details-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1.5rem;
        }
        
        .payment-info {
            background: #f8fafc;
            border-radius: 12px;
            padding: 1.5rem;
        }
        
        .payment-info h3 {
            font-size: 1.1rem;
            font-weight: 600;
            margin-bottom: 1rem;
            color: var(--primary);
            display: flex;
            align-items: center;
            gap: 8px;
        }
        
        .info-row {
            display: flex;
            margin-bottom: 0.8rem;
        }
        
        .info-row:last-child {
            margin-bottom: 0;
        }
        
        .info-label {
            font-weight: 600;
            color: #475569;
            width: 120px;
            flex-shrink: 0;
        }
        
        .info-value {
            color: #334155;
            font-weight: 500;
        }
        
        .payment-history {
            grid-column: span 2;
            background: #f8fafc;
            border-radius: 12px;
            padding: 1.5rem;
        }
        
        .payment-history h3 {
            font-size: 1.1rem;
            font-weight: 600;
            margin-bottom: 1rem;
            color: var(--primary);
            display: flex;
            align-items: center;
            gap: 8px;
        }
        
        .history-table {
            width: 100%;
            border-collapse: collapse;
        }
        
        .history-table th {
            padding: 0.8rem;
            text-align: left;
            font-weight: 600;
            color: #475569;
            background-color: #e2e8f0;
            border-bottom: 1px solid #cbd5e1;
        }
        
        .history-table td {
            padding: 0.8rem;
            border-bottom: 1px solid #e2e8f0;
            color: #334155;
        }
        
        .history-table tr:last-child td {
            border-bottom: none;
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
            
            .sidebar {
                width: 100%;
                height: auto;
                position: relative;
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
            
            .payment-details-grid {
                grid-template-columns: 1fr;
            }
            
            .payment-history {
                grid-column: span 1;
            }
            
            .data-table {
                font-size: 0.85rem;
            }
            
            .data-table th, .data-table td {
                padding: 0.8rem 0.5rem;
            }
            
            .action-buttons {
                flex-direction: column;
                gap: 5px;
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
            
            .tab-btn {
                padding: 10px 15px;
                font-size: 0.85rem;
            }
            
            .data-table {
                display: block;
                overflow-x: auto;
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
                    <a href="<?= base_url('staff/rentals') ?>" class="active">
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
                        <div class="header-title">Payment Notifications Management</div>
                        <div class="header-subtitle">Monitor dues, reminders, and tenant payment activity</div>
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
                                <span class="badge">3</span>
                            </button>
                            <div class="notification-dropdown">
                                <div style="padding: 10px 12px; border-bottom: 1px solid #e5e7eb; font-size: 1rem; font-weight: 700; color: #2563eb;">Notifications</div>
                                <div style="max-height: 320px; overflow-y: auto;">
                                    <div style="padding: 12px; border-bottom: 1px solid #e5e7eb;">
                                        <p style="font-size: 1rem; font-weight: 700; color: #16a34a;">Booking approved</p>
                                        <p style="font-size: 0.92rem; color: #4b5563; margin-top: 4px; line-height: 1.35;">Your booking for Pad 4 has been approved by admin.</p>
                                        <p style="font-size: 0.95rem; color: #06b6d4; margin-top: 6px; font-weight: 600;">Mar 27, 2026 2:21 PM</p>
                                    </div>
                                    <div style="padding: 12px; border-bottom: 1px solid #e5e7eb;">
                                        <p style="font-size: 1rem; font-weight: 700; color: #ea580c;">Booking submitted</p>
                                        <p style="font-size: 0.92rem; color: #4b5563; margin-top: 4px; line-height: 1.35;">Your booking for Pad 4 was submitted and is waiting for admin approval.</p>
                                        <p style="font-size: 0.95rem; color: #06b6d4; margin-top: 6px; font-weight: 600;">Mar 27, 2026 3:07 AM</p>
                                    </div>
                                    <div style="padding: 12px;">
                                        <p style="font-size: 1rem; font-weight: 700; color: #16a34a;">Visit completed</p>
                                        <p style="font-size: 0.92rem; color: #4b5563; margin-top: 4px; line-height: 1.35;">Your visit for Pad 4 has been marked as completed. You can now proceed with booking.</p>
                                        <p style="font-size: 0.95rem; color: #06b6d4; margin-top: 6px; font-weight: 600;">Mar 27, 2026 1:48 AM</p>
                                    </div>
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
            
            <div class="container">
                <?php
                // Calculate unpaid and paid counts
                $unpaidCount = 0;
                $paidCount = 0;
                if (isset($rentals) && !empty($rentals)) {
                    foreach ($rentals as $rental) {
                        if (empty($rental['last_payment_date'])) {
                            $unpaidCount++;
                        } else {
                            $paidCount++;
                        }
                    }
                }
                ?>
                
                <!-- Tab Navigation -->
                <div class="tab-navigation">
                    <a href="#unpaid" class="tab-btn active" style="display: flex; align-items: center; gap: 0.5rem;">
                        Unpaid
                        <?php if ($unpaidCount > 0): ?>
                            <span style="padding: 0.125rem 0.5rem; font-size: 0.75rem; border-radius: 9999px; background: #f97316; color: white;"><?= $unpaidCount ?></span>
                        <?php endif; ?>
                    </a>
                    <a href="#paid" class="tab-btn" style="display: flex; align-items: center; gap: 0.5rem;">
                        Paid
                        <?php if ($paidCount > 0): ?>
                            <span style="padding: 0.125rem 0.5rem; font-size: 0.75rem; border-radius: 9999px; background: #10b981; color: white;"><?= $paidCount ?></span>
                        <?php endif; ?>
                    </a>
                </div>
                
                <!-- Unpaid Payments Tab -->
                <div id="unpaid" class="tab-content">
                    <!-- Info Banner -->
                    <div style="margin-bottom: 1.5rem; background: #eff6ff; border-left: 4px solid #3b82f6; padding: 1rem; border-radius: 0.5rem;">
                        <div style="display: flex; align-items: start; gap: 0.75rem;">
                            <i class="fas fa-info-circle" style="color: #3b82f6; margin-top: 0.125rem;"></i>
                            <div>
                                <p style="font-size: 0.875rem; color: #1e40af; font-weight: 500;">Tab Explanation</p>
                                <p style="font-size: 0.875rem; color: #1e3a8a; margin-top: 0.25rem;">
                                    <strong>Unpaid Tab:</strong> Shows rentals awaiting first payment (Cash bookings only).
                                    <br>
                                    <strong>Paid Tab:</strong> Shows rentals with confirmed first payment (GCash/PayMaya auto-marked, or Cash after manual confirmation). Next Payment shows the due date based on the rent start date.
                                </p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="table-container">
                        <div class="table-header">
                            <div class="table-title">Unpaid Payments</div>
                            <div class="table-actions">
                                <div class="search-box">
                                    <i class="fas fa-search"></i>
                                    <input type="text" placeholder="Search unpaid payments..." id="search-unpaid-input">
                                </div>
                            </div>
                        </div>
                        
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th>Ref. No.</th>
                                    <th>Tenant</th>
                                    <th>Pad</th>
                                    <th>Month</th>
                                    <th>Due Date</th>
                                    <th>Amount</th>
                                    <th>Status</th>
                                    <th>Payment Date</th>
                                    <th>Method</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody id="unpaid-table">
                                <?php if (isset($rentals) && !empty($rentals)): ?>
                                    <?php 
                                    // Filter to show only pending/overdue schedules
                                    $unpaidRentals = array_filter($rentals, function($rental) {
                                        return isset($rental['status']) && in_array($rental['status'], ['pending', 'overdue']);
                                    });
                                    ?>
                                    <?php if (!empty($unpaidRentals)): ?>
                                        <?php foreach ($unpaidRentals as $rental): ?>
                                            <?php
                                            // Get schedule amount
                                            $amount = $rental['amount'] ?? 0;
                                            $dueDate = $rental['due_date'] ?? '';
                                            $status = $rental['status'] ?? 'pending';
                                            $monthNumber = $rental['month_number'] ?? 1;
                                            
                                            // Format due date
                                            $dueDateFormatted = date('F d, Y', strtotime($dueDate));
                                            
                                            // Check if overdue
                                            $today = date('Y-m-d');
                                            $isPastDue = $dueDate < $today && $status === 'pending';
                                            if ($isPastDue) {
                                                $status = 'overdue';
                                            }
                                            
                                            // Get payment method from booking
                                            $paymentMethod = $rental['payment_method'] ?? '';
                                            $paymentMethodDisplay = '';
                                            if ($paymentMethod === 'gcash') {
                                                $paymentMethodDisplay = 'GCash';
                                            } elseif ($paymentMethod === 'paymaya') {
                                                $paymentMethodDisplay = 'PayMaya';
                                            } elseif ($paymentMethod === 'pay-arrival') {
                                                $paymentMethodDisplay = 'Cash';
                                            } else {
                                                $paymentMethodDisplay = ucfirst($paymentMethod);
                                            }
                                            
                                            // Status badge color
                                            $statusColor = $status === 'overdue' ? '#ef4444' : '#f59e0b';
                                            ?>
                                            <tr>
                                                <td>#<?= str_pad($rental['booking_id'], 6, '0', STR_PAD_LEFT) ?></td>
                                                <td><?= esc($rental['tenant_name']) ?></td>
                                                <td>Pad <?= esc($rental['pad_id']) ?></td>
                                                <td style="font-weight: 600; color: #4682B4;">Month <?= $monthNumber ?></td>
                                                <td style="font-weight: 600;"><?= $dueDateFormatted ?></td>
                                                <td style="font-weight: 600; color: #0F172A;">₱<?= number_format($amount, 2) ?></td>
                                                <td>
                                                    <span style="padding: 0.25rem 0.5rem; font-size: 0.75rem; border-radius: 0.375rem; background: <?= $status === 'overdue' ? '#fef2f2' : '#fef3c7' ?>; color: <?= $statusColor ?>; font-weight: 500;">
                                                        <?= ucfirst($status) ?>
                                                    </span>
                                                </td>
                                                <td style="color: #9ca3af;">Not paid yet</td>
                                                <td>
                                                    <?php if (in_array($paymentMethod, ['gcash', 'paymaya'])): ?>
                                                        <span style="padding: 0.25rem 0.5rem; font-size: 0.75rem; border-radius: 0.375rem; background: #dbeafe; color: #2563eb; font-weight: 500;">
                                                            <?= ucfirst($paymentMethod) ?>
                                                        </span>
                                                    <?php elseif (in_array($paymentMethod, ['pay-arrival', 'cash'], true)): ?>
                                                        <span style="padding: 0.25rem 0.5rem; font-size: 0.75rem; border-radius: 0.375rem; background: #dcfce7; color: #16a34a; font-weight: 500;">
                                                            Cash
                                                        </span>
                                                    <?php else: ?>
                                                        <?= $paymentMethodDisplay ?>
                                                    <?php endif; ?>
                                                </td>
                                                <td>
                                                    <button onclick="viewScheduleDetails(<?= $rental['id'] ?>, '<?= esc($rental['tenant_name']) ?>', 'Pad <?= esc($rental['pad_id']) ?>', <?= $monthNumber ?>, '<?= $dueDateFormatted ?>', <?= $amount ?>, '<?= ucfirst($status) ?>', '', '<?= $paymentMethodDisplay ?>')" 
                                                            style="padding: 0.5rem 1rem; background: #4682B4; color: white; border: none; border-radius: 0.5rem; cursor: pointer; transition: all 0.3s; font-size: 0.875rem;" 
                                                            onmouseover="this.style.background='#00FFFF'" 
                                                            onmouseout="this.style.background='#4682B4'">
                                                        <i class="fas fa-eye"></i> View
                                                    </button>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <tr>
                                            <td colspan="10" style="padding: 3rem; text-align: center;">
                                                <div style="display: flex; flex-direction: column; align-items: center;">
                                                    <i class="fas fa-check-circle" style="font-size: 4rem; color: #d1d5db; margin-bottom: 1rem;"></i>
                                                    <p style="color: #6b7280; font-size: 1.125rem; font-weight: 500;">All Rentals Are Paid!</p>
                                                    <p style="color: #9ca3af; font-size: 0.875rem; margin-top: 0.5rem;">No unpaid rentals at this time</p>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endif; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="10" style="padding: 3rem; text-align: center;">
                                            <div style="display: flex; flex-direction: column; align-items: center;">
                                                <i class="fas fa-inbox" style="font-size: 4rem; color: #d1d5db; margin-bottom: 1rem;"></i>
                                                <p style="color: #6b7280; font-size: 1.125rem; font-weight: 500;">No Approved Rentals Yet</p>
                                                <p style="color: #9ca3af; font-size: 0.875rem; margin-top: 0.5rem;">Approved bookings will appear here</p>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                        
                        <!-- Pagination -->
                        <div style="display: flex; justify-content: space-between; align-items: center; margin-top: 1.5rem; padding: 0 2rem 1.5rem;">
                            <div style="font-size: 0.9rem; color: #64748b;">
                                Showing <span id="unpaidStartRecord">1</span> to <span id="unpaidEndRecord">5</span> of <span id="unpaidTotalRecords">0</span> results
                            </div>
                            <div style="display: flex; gap: 0.5rem;">
                                <button id="unpaidPrevBtn" class="page-btn" style="padding: 0.5rem 1rem; border: 1px solid #e2e8f0; border-radius: 8px; background: white; color: var(--primary); cursor: pointer; transition: var(--transition);">
                                    <i class="fas fa-chevron-left"></i> Previous
                                </button>
                                <div id="unpaidPageNumbers" style="display: flex; gap: 0.25rem;">
                                    <!-- Page numbers will be populated by JavaScript -->
                                </div>
                                <button id="unpaidNextBtn" class="page-btn" style="padding: 0.5rem 1rem; border: 1px solid #e2e8f0; border-radius: 8px; background: white; color: var(--primary); cursor: pointer; transition: var(--transition);">
                                    Next <i class="fas fa-chevron-right"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Paid Payments Tab -->
                <div id="paid" class="tab-content">
                    <div class="table-container">
                        <div class="table-header">
                            <div class="table-title">Paid Payments</div>
                            <div class="table-actions">
                                <div class="search-box">
                                    <i class="fas fa-search"></i>
                                    <input type="text" placeholder="Search paid payments..." id="search-paid-input">
                                </div>
                            </div>
                        </div>
                        
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th>Ref. No.</th>
                                    <th>Tenant</th>
                                    <th>Pad</th>
                                    <th>Month</th>
                                    <th>Due Date</th>
                                    <th>Amount</th>
                                    <th>Status</th>
                                    <th>Payment Date</th>
                                    <th>Method</th>
                                </tr>
                            </thead>
                            <tbody id="paid-table">
                                <?php if (isset($rentals) && !empty($rentals)): ?>
                                    <?php 
                                    // Filter to show only paid schedules
                                    $paidRentals = array_filter($rentals, function($rental) {
                                        return isset($rental['status']) && $rental['status'] === 'paid';
                                    });
                                    ?>
                                    <?php if (!empty($paidRentals)): ?>
                                        <?php foreach ($paidRentals as $rental): ?>
                                            <?php
                                            // Get schedule data
                                            $amount = $rental['amount'] ?? 0;
                                            $dueDate = $rental['due_date'] ?? '';
                                            $monthNumber = $rental['month_number'] ?? 1;
                                            $paymentDate = $rental['payment_date'] ?? '';
                                            $schedulePaymentMethod = $rental['payment_method'] ?? ($rental['payment_method'] ?? '');
                                            
                                            // Format dates
                                            $dueDateFormatted = date('F d, Y', strtotime($dueDate));
                                            $paymentDateFormatted = $paymentDate ? date('F d, Y', strtotime($paymentDate)) : 'N/A';
                                            
                                            // Get payment method
                                            $paymentMethodDisplay = '';
                                            if (strtolower($schedulePaymentMethod) === 'gcash') {
                                                $paymentMethodDisplay = 'GCash';
                                            } elseif (strtolower($schedulePaymentMethod) === 'paymaya') {
                                                $paymentMethodDisplay = 'PayMaya';
                                            } elseif (strpos(strtolower($schedulePaymentMethod), 'arrival') !== false || strtolower($schedulePaymentMethod) === 'cash') {
                                                $paymentMethodDisplay = 'Cash';
                                            } else {
                                                $paymentMethodDisplay = ucfirst($schedulePaymentMethod);
                                            }
                                            ?>
                                            <tr>
                                                <td>#<?= str_pad($rental['booking_id'], 6, '0', STR_PAD_LEFT) ?></td>
                                                <td><?= esc($rental['tenant_name']) ?></td>
                                                <td>Pad <?= esc($rental['pad_id']) ?></td>
                                                <td style="font-weight: 600; color: #4682B4;">Month <?= $monthNumber ?></td>
                                                <td style="font-weight: 600;"><?= $dueDateFormatted ?></td>
                                                <td style="font-weight: 600; color: #0F172A;">₱<?= number_format($amount, 2) ?></td>
                                                <td>
                                                    <span style="padding: 0.25rem 0.5rem; font-size: 0.75rem; border-radius: 0.375rem; background: #dcfce7; color: #16a34a; font-weight: 500;">
                                                        <i class="fas fa-check-circle" style="margin-right: 0.25rem;"></i>Paid
                                                    </span>
                                                </td>
                                                <td style="font-weight: 600; color: #10b981;"><?= $paymentDateFormatted ?></td>
                                                <td>
                                                    <?php if (in_array(strtolower($schedulePaymentMethod), ['gcash', 'paymaya'])): ?>
                                                        <span style="padding: 0.25rem 0.5rem; font-size: 0.75rem; border-radius: 0.375rem; background: #dbeafe; color: #2563eb; font-weight: 500;">
                                                            <?= $paymentMethodDisplay ?>
                                                        </span>
                                                    <?php elseif (strpos(strtolower($schedulePaymentMethod), 'arrival') !== false || strtolower($schedulePaymentMethod) === 'cash'): ?>
                                                        <span style="padding: 0.25rem 0.5rem; font-size: 0.75rem; border-radius: 0.375rem; background: #dcfce7; color: #16a34a; font-weight: 500;">
                                                            Cash
                                                        </span>
                                                    <?php else: ?>
                                                        <?= $paymentMethodDisplay ?: 'N/A' ?>
                                                    <?php endif; ?>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <tr>
                                            <td colspan="9" style="padding: 3rem; text-align: center;">
                                                <div style="display: flex; flex-direction: column; align-items: center;">
                                                    <i class="fas fa-inbox" style="font-size: 4rem; color: #d1d5db; margin-bottom: 1rem;"></i>
                                                    <p style="color: #6b7280; font-size: 1.125rem; font-weight: 500;">No Paid Rentals Yet</p>
                                                    <p style="color: #9ca3af; font-size: 0.875rem; margin-top: 0.5rem;">Paid rentals will appear here</p>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endif; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="9" style="padding: 3rem; text-align: center;">
                                            <div style="display: flex; flex-direction: column; align-items: center;">
                                                <i class="fas fa-inbox" style="font-size: 4rem; color: #d1d5db; margin-bottom: 1rem;"></i>
                                                <p style="color: #6b7280; font-size: 1.125rem; font-weight: 500;">No Approved Rentals Yet</p>
                                                <p style="color: #9ca3af; font-size: 0.875rem; margin-top: 0.5rem;">Approved bookings will appear here</p>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                        
                        <!-- Pagination -->
                        <div style="display: flex; justify-content: space-between; align-items: center; margin-top: 1.5rem; padding: 0 2rem 1.5rem;">
                            <div style="font-size: 0.9rem; color: #64748b;">
                                Showing <span id="paidStartRecord">1</span> to <span id="paidEndRecord">5</span> of <span id="paidTotalRecords">0</span> results
                            </div>
                            <div style="display: flex; gap: 0.5rem;">
                                <button id="paidPrevBtn" class="page-btn" style="padding: 0.5rem 1rem; border: 1px solid #e2e8f0; border-radius: 8px; background: white; color: var(--primary); cursor: pointer; transition: var(--transition);">
                                    <i class="fas fa-chevron-left"></i> Previous
                                </button>
                                <div id="paidPageNumbers" style="display: flex; gap: 0.25rem;">
                                    <!-- Page numbers will be populated by JavaScript -->
                                </div>
                                <button id="paidNextBtn" class="page-btn" style="padding: 0.5rem 1rem; border: 1px solid #e2e8f0; border-radius: 8px; background: white; color: var(--primary); cursor: pointer; transition: var(--transition);">
                                    Next <i class="fas fa-chevron-right"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Reminder Templates Tab -->
                <div id="templates-tab" class="tab-content">
                    <div class="table-container">
                        <div class="table-header">
                            <div class="table-title">Payment Reminder Templates</div>
                            <div class="table-actions">
                                <div class="search-box">
                                    <i class="fas fa-search"></i>
                                    <input type="text" placeholder="Search templates..." id="search-templates-input">
                                </div>
                            </div>
                        </div>
                        
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th>Template ID</th>
                                    <th>Name</th>
                                    <th>Subject</th>
                                    <th>Message</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody id="templates-table">
                                <!-- Reminder templates will be loaded here -->
                            </tbody>
                        </table>
                        
                        <!-- Pagination -->
                        <div style="display: flex; justify-content: space-between; align-items: center; margin-top: 1.5rem; padding: 0 2rem 1.5rem;">
                            <div style="font-size: 0.9rem; color: #64748b;">
                                Showing <span id="templatesStartRecord">1</span> to <span id="templatesEndRecord">5</span> of <span id="templatesTotalRecords">0</span> results
                            </div>
                            <div style="display: flex; gap: 0.5rem;">
                                <button id="templatesPrevBtn" class="page-btn" style="padding: 0.5rem 1rem; border: 1px solid #e2e8f0; border-radius: 8px; background: white; color: var(--primary); cursor: pointer; transition: var(--transition);">
                                    <i class="fas fa-chevron-left"></i> Previous
                                </button>
                                <div id="templatesPageNumbers" style="display: flex; gap: 0.25rem;">
                                    <!-- Page numbers will be populated by JavaScript -->
                                </div>
                                <button id="templatesNextBtn" class="page-btn" style="padding: 0.5rem 1rem; border: 1px solid #e2e8f0; border-radius: 8px; background: white; color: var(--primary); cursor: pointer; transition: var(--transition);">
                                    Next <i class="fas fa-chevron-right"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- View Payment Details Modal -->
    <div id="view-payment-modal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h2 class="modal-title">Payment Details</h2>
                <button class="close-modal" onclick="closeViewPaymentModal()">&times;</button>
            </div>
            <div class="modal-body">
                <div class="payment-details-grid">
                    <div class="payment-info">
                        <h3><i class="fas fa-user"></i> Tenant Information</h3>
                        <div class="info-row">
                            <div class="info-label">Name:</div>
                            <div class="info-value" id="detail-tenant-name">-</div>
                        </div>
                        <div class="info-row">
                            <div class="info-label">Contact:</div>
                            <div class="info-value" id="detail-tenant-contact">-</div>
                        </div>
                        <div class="info-row">
                            <div class="info-label">Pad:</div>
                            <div class="info-value" id="detail-tenant-pad">-</div>
                        </div>
                    </div>
                    
                    <div class="payment-info">
                        <h3><i class="fas fa-credit-card"></i> Payment Information</h3>
                        <div class="info-row">
                            <div class="info-label">Amount:</div>
                            <div class="info-value" id="detail-payment-amount">-</div>
                        </div>
                        <div class="info-row">
                            <div class="info-label">Due Date:</div>
                            <div class="info-value" id="detail-payment-due-date">-</div>
                        </div>
                        <div class="info-row">
                            <div class="info-label">Status:</div>
                            <div class="info-value" id="detail-payment-status">-</div>
                        </div>
                        <div class="info-row">
                            <div class="info-label">Payment Date:</div>
                            <div class="info-value" id="detail-payment-date">-</div>
                        </div>
                        <div class="info-row">
                            <div class="info-label">Next Due Date:</div>
                            <div class="info-value" id="detail-next-due-date">-</div>
                        </div>
                    </div>
                    
                    <div class="payment-history">
                        <h3><i class="fas fa-history"></i> Payment History</h3>
                        <table class="history-table">
                            <thead>
                                <tr>
                                    <th>Date</th>
                                    <th>Amount</th>
                                    <th>Deposit</th>
                                    <th>Method</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody id="payment-history-table">
                                <!-- Payment history will be loaded here -->
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="action-btn secondary" onclick="closeViewPaymentModal()">Close</button>
                <button type="button" class="action-btn success" id="mark-paid-btn" onclick="markAsPaid()">Mark as Paid</button>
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
    
    <!-- Payment Confirmation Modal -->
    <div id="payment-modal" style="display: none; position: fixed; top: 0; left: 0; right: 0; bottom: 0; background: rgba(0,0,0,0.5); align-items: center; justify-content: center; z-index: 9999;">
        <div style="background: white; border-radius: 16px; box-shadow: 0 20px 60px rgba(0,0,0,0.3); width: 90%; max-width: 550px;">
            <div style="padding: 1.5rem; border-bottom: 1px solid #e2e8f0; display: flex; justify-content: space-between; align-items: center;">
                <h3 style="font-size: 1.25rem; font-weight: bold; color: #003A6B; margin: 0;">Payment Details</h3>
                <button onclick="closePaymentModal()" style="background: none; border: none; color: #9ca3af; font-size: 1.5rem; cursor: pointer; padding: 0; line-height: 1;">&times;</button>
            </div>
            
            <div style="padding: 1.5rem;">
                <input type="hidden" id="payment-booking-id">
                <input type="hidden" id="payment-month">
                
                <div style="margin-bottom: 1rem;">
                    <label style="display: block; font-size: 0.875rem; font-weight: 500; color: #374151; margin-bottom: 0.5rem;">Tenant Name</label>
                    <input type="text" id="payment-tenant-name" readonly style="width: 100%; padding: 0.75rem; border: 1px solid #d1d5db; border-radius: 8px; background: #f9fafb; font-size: 0.875rem;" />
                </div>
                
                <!-- Payment Breakdown -->
                <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; padding: 1rem; margin-bottom: 1rem;">
                    <h4 style="font-size: 0.875rem; font-weight: 600; color: #475569; margin: 0 0 0.75rem 0;">Payment Breakdown</h4>
                    
                    <div style="display: grid; gap: 0.5rem;">
                        <div style="display: flex; justify-content: space-between; padding: 0.5rem; background: white; border-radius: 6px;">
                            <span style="font-size: 0.875rem; color: #64748b;">Monthly Rent:</span>
                            <span style="font-size: 0.875rem; font-weight: 600; color: #0f172a;" id="payment-rent-amount">₱0.00</span>
                        </div>
                        <div style="display: flex; justify-content: space-between; padding: 0.5rem; background: white; border-radius: 6px;">
                            <span style="font-size: 0.875rem; color: #64748b;">Security Deposit:</span>
                            <span style="font-size: 0.875rem; font-weight: 600; color: #3b82f6;" id="payment-deposit-amount">₱0.00</span>
                        </div>
                        <div style="display: flex; justify-content: space-between; padding: 0.75rem 0.5rem; background: white; border-radius: 6px; border-top: 2px solid #e2e8f0;">
                            <span style="font-size: 0.875rem; font-weight: 600; color: #0f172a;">Total Amount Due:</span>
                            <span style="font-size: 1rem; font-weight: 700; color: #0f172a;" id="payment-total-due">₱0.00</span>
                        </div>
                    </div>
                </div>
                
                <!-- Payment Status -->
                <div style="background: #f0fdf4; border: 1px solid #bbf7d0; border-radius: 8px; padding: 1rem; margin-bottom: 1rem;">
                    <h4 style="font-size: 0.875rem; font-weight: 600; color: #166534; margin: 0 0 0.75rem 0;">Payment Status</h4>
                    
                    <div style="display: grid; gap: 0.5rem;">
                        <div style="display: flex; justify-content: space-between; padding: 0.5rem; background: white; border-radius: 6px;">
                            <span style="font-size: 0.875rem; color: #64748b;">Amount Paid:</span>
                            <span style="font-size: 0.875rem; font-weight: 600; color: #10b981;" id="payment-amount-paid">₱0.00</span>
                        </div>
                        <div style="display: flex; justify-content: space-between; padding: 0.5rem; background: white; border-radius: 6px;">
                            <span style="font-size: 0.875rem; color: #64748b;">Remaining Balance:</span>
                            <span style="font-size: 0.875rem; font-weight: 600; color: #f97316;" id="payment-remaining">₱0.00</span>
                        </div>
                    </div>
                </div>
                
                <div style="margin-bottom: 1rem; background: #eff6ff; border-left: 4px solid #3b82f6; padding: 0.75rem; border-radius: 4px;">
                    <p style="font-size: 0.875rem; color: #1e40af; margin: 0;">
                        <i class="fas fa-info-circle" style="margin-right: 0.5rem;"></i>
                        Payment details are calculated based on the booking information and partial payments received.
                    </p>
                </div>
            </div>
            
            <div style="padding: 1rem 1.5rem; background: #f9fafb; display: flex; justify-content: flex-end; gap: 0.75rem; border-radius: 0 0 16px 16px;">
                <button onclick="closePaymentModal()" style="padding: 0.5rem 1.5rem; border: 1px solid #d1d5db; border-radius: 8px; background: white; color: #374151; cursor: pointer; font-size: 0.875rem; transition: background 0.3s;">
                    Close
                </button>
            </div>
        </div>
    </div>
    
    <script>
        // Sample data for payments
        const paymentsData = [
            {
                id: 'P-2024-002',
                tenantName: 'Sarah Smith',
                tenantPad: 'B1 - Penthouse Elite',
                amount: '₱2,500',
                deposit: '₱5,000',
                dueDate: 'December 15, 2024',
                paymentDate: '-',
                status: 'overdue',
                statusText: 'Overdue',
                paymentMethod: '-',
                contact: 'sarah.smith@example.com',
                nextDueDate: 'January 15, 2025',
                nextPayment: 'February 2026',
                paymentHistory: [
                    { date: 'November 15, 2024', amount: '₱2,500', method: 'Credit Card', status: 'Paid' },
                    { date: 'October 15, 2024', amount: '₱2,500', method: 'Bank Transfer', status: 'Paid' },
                    { date: 'September 15, 2024', amount: '₱2,500', method: 'Credit Card', status: 'Paid' }
                ]
            },
            {
                id: 'P-2024-001',
                tenantName: 'John Doe',
                tenantPad: 'A3 - Standard',
                amount: '₱1,200',
                deposit: '₱2,400',
                dueDate: 'December 10, 2024',
                paymentDate: 'December 8, 2024',
                status: 'paid',
                statusText: 'Paid',
                paymentMethod: 'Credit Card',
                contact: 'john.doe@example.com',
                nextDueDate: 'January 10, 2025',
                nextPayment: 'February 2026',
                paymentHistory: [
                    { date: 'December 8, 2024', amount: '₱1,200', method: 'Credit Card', status: 'Paid' },
                    { date: 'November 10, 2024', amount: '₱1,200', method: 'Bank Transfer', status: 'Paid' },
                    { date: 'October 10, 2024', amount: '₱1,200', method: 'Credit Card', status: 'Paid' }
                ]
            },
            {
                id: 'P-2023-015',
                tenantName: 'Emily Davis',
                tenantPad: 'C2 - Deluxe',
                amount: '₱1,800',
                deposit: '₱3,600',
                dueDate: 'December 20, 2024',
                paymentDate: '-',
                status: 'pending',
                statusText: 'Pending',
                paymentMethod: '-',
                contact: 'emily.davis@example.com',
                nextDueDate: 'January 20, 2025',
                nextPayment: 'February 2026',
                paymentHistory: [
                    { date: 'November 20, 2024', amount: '₱1,800', method: 'Credit Card', status: 'Paid' },
                    { date: 'October 20, 2024', amount: '₱1,800', method: 'Credit Card', status: 'Paid' },
                    { date: 'September 20, 2024', amount: '₱1,800', method: 'Bank Transfer', status: 'Paid' }
                ]
            },
            {
                id: 'P-2023-014',
                tenantName: 'Robert Johnson',
                tenantPad: 'A5 - Standard',
                amount: '₱1,200',
                deposit: '₱2,400',
                dueDate: 'December 10, 2024',
                paymentDate: '-',
                status: 'pending',
                statusText: 'Pending',
                paymentMethod: '-',
                contact: 'robert.johnson@example.com',
                nextDueDate: 'January 10, 2025',
                nextPayment: 'February 2026',
                paymentHistory: [
                    { date: 'November 10, 2024', amount: '₱1,200', method: 'Credit Card', status: 'Paid' },
                    { date: 'October 10, 2024', amount: '₱1,200', method: 'Bank Transfer', status: 'Paid' },
                    { date: 'September 10, 2024', amount: '₱1,200', method: 'Credit Card', status: 'Paid' }
                ]
            },
            {
                id: 'P-2023-013',
                tenantName: 'Michael Wilson',
                tenantPad: 'B2 - Penthouse Elite',
                amount: '₱2,500',
                deposit: '₱5,000',
                dueDate: 'December 5, 2024',
                paymentDate: 'December 3, 2024',
                status: 'paid',
                statusText: 'Paid',
                paymentMethod: 'Bank Transfer',
                contact: 'michael.wilson@example.com',
                nextDueDate: 'January 5, 2025',
                nextPayment: 'February 2026',
                paymentHistory: [
                    { date: 'December 3, 2024', amount: '₱2,500', method: 'Bank Transfer', status: 'Paid' },
                    { date: 'November 5, 2024', amount: '₱2,500', method: 'Credit Card', status: 'Paid' },
                    { date: 'October 5, 2024', amount: '₱2,500', method: 'Bank Transfer', status: 'Paid' }
                ]
            },
            {
                id: 'P-2023-012',
                tenantName: 'Lisa Anderson',
                tenantPad: 'C1 - Deluxe',
                amount: '₱1,800',
                deposit: '₱3,600',
                dueDate: 'December 25, 2024',
                paymentDate: '-',
                status: 'pending',
                statusText: 'Pending',
                paymentMethod: '-',
                contact: 'lisa.anderson@example.com',
                nextDueDate: 'January 25, 2025',
                nextPayment: 'February 2026',
                paymentHistory: [
                    { date: 'November 25, 2024', amount: '₱1,800', method: 'Credit Card', status: 'Paid' },
                    { date: 'October 25, 2024', amount: '₱1,800', method: 'Bank Transfer', status: 'Paid' },
                    { date: 'September 25, 2024', amount: '₱1,800', method: 'Credit Card', status: 'Paid' }
                ]
            }
        ];
        
        // Sample data for reminder templates
        const templatesData = [
            {
                id: 'TPL-001',
                name: 'Payment Due Reminder',
                subject: 'Rent Payment Reminder - Due Soon',
                message: 'Dear {tenant_name}, this is a friendly reminder that your rent payment of {amount} for {month} is due on {due_date}. Please ensure payment is made on time to avoid late fees. Thank you for your cooperation.'
            },
            {
                id: 'TPL-002',
                name: 'Overdue Payment Notice',
                subject: 'Urgent: Overdue Rent Payment',
                message: 'Dear {tenant_name}, your rent payment of {amount} for {month} was due on {due_date} and is now overdue. Please make payment as soon as possible to avoid additional late fees. If you have already made the payment, please disregard this notice.'
            },
            {
                id: 'TPL-003',
                name: 'Payment Confirmation',
                subject: 'Payment Confirmation - Thank You',
                message: 'Dear {tenant_name}, we have received your rent payment of {amount} for {month}. Thank you for your timely payment. Your payment has been processed successfully.'
            }
        ];
        
        // Pagination variables
        let unpaidCurrentPage = 1;
        const unpaidItemsPerPage = 5;
        let paidCurrentPage = 1;
        const paidItemsPerPage = 5;
        let templatesCurrentPage = 1;
        const templatesItemsPerPage = 5;
        
        // Function to render unpaid payments
        function renderUnpaidPayments() {
            const table = document.getElementById('unpaid-table');
            const unpaidPayments = paymentsData.filter(payment => payment.status !== 'paid');
            
            const totalPages = Math.ceil(unpaidPayments.length / unpaidItemsPerPage);
            const startIndex = (unpaidCurrentPage - 1) * unpaidItemsPerPage;
            const endIndex = startIndex + unpaidItemsPerPage;
            const paginatedPayments = unpaidPayments.slice(startIndex, endIndex);
            
            table.innerHTML = '';
            
            if (paginatedPayments.length === 0) {
                table.innerHTML = '<tr><td colspan="9" style="text-align: center; padding: 2rem; color: #64748b;">No unpaid payments found.</td></tr>';
                updateUnpaidPagination(0, totalPages);
                return;
            }
            
            paginatedPayments.forEach(payment => {
                const row = document.createElement('tr');
                row.innerHTML = `
                    <td>${payment.id}</td>
                    <td>${payment.tenantName}</td>
                    <td>${payment.tenantPad}</td>
                    <td>${payment.amount}</td>
                    <td style="font-weight: 600; color: #3776A1;">${payment.deposit}</td>
                    <td>${payment.dueDate}</td>
                    <td style="font-weight: 600; color: #10b981;">${payment.nextPayment}</td>
                    <td><span class="payment-status ${payment.status}">${payment.statusText}</span></td>
                    <td>
                        <div class="action-buttons">
                            <button class="action-btn small" onclick="viewPaymentDetails('${payment.id}')">
                                <i class="fas fa-eye"></i> View
                            </button>
                            <button class="action-btn small warning" onclick="sendReminder('${payment.id}')">
                                <i class="fas fa-bell"></i> Reminder
                            </button>
                        </div>
                    </td>
                `;
                table.appendChild(row);
            });
            
            updateUnpaidPagination(unpaidPayments.length, totalPages);
        }
        
        // Function to update unpaid pagination
        function updateUnpaidPagination(totalItems, totalPages) {
            const startRecord = totalItems > 0 ? (unpaidCurrentPage - 1) * unpaidItemsPerPage + 1 : 0;
            const endRecord = Math.min(unpaidCurrentPage * unpaidItemsPerPage, totalItems);
            
            document.getElementById('unpaidStartRecord').textContent = startRecord;
            document.getElementById('unpaidEndRecord').textContent = endRecord;
            document.getElementById('unpaidTotalRecords').textContent = totalItems;
            
            const pageNumbers = document.getElementById('unpaidPageNumbers');
            pageNumbers.innerHTML = '';
            
            for (let i = 1; i <= totalPages; i++) {
                const button = document.createElement('button');
                button.className = 'page-btn' + (i === unpaidCurrentPage ? ' active' : '');
                button.style.cssText = 'padding: 0.5rem 0.75rem; border: 1px solid #e2e8f0; border-radius: 8px; background: white; color: var(--primary); cursor: pointer; transition: var(--transition); min-width: 2.5rem;';
                button.textContent = i;
                button.onclick = () => {
                    unpaidCurrentPage = i;
                    renderUnpaidPayments();
                };
                pageNumbers.appendChild(button);
            }
            
            document.getElementById('unpaidPrevBtn').disabled = unpaidCurrentPage === 1;
            document.getElementById('unpaidNextBtn').disabled = unpaidCurrentPage === totalPages || totalPages === 0;
        }
        
        // Function to render paid payments
        function renderPaidPayments() {
            const table = document.getElementById('paid-table');
            const paidPayments = paymentsData.filter(payment => payment.status === 'paid');
            
            const totalPages = Math.ceil(paidPayments.length / paidItemsPerPage);
            const startIndex = (paidCurrentPage - 1) * paidItemsPerPage;
            const endIndex = startIndex + paidItemsPerPage;
            const paginatedPayments = paidPayments.slice(startIndex, endIndex);
            
            table.innerHTML = '';
            
            if (paginatedPayments.length === 0) {
                table.innerHTML = '<tr><td colspan="9" style="text-align: center; padding: 2rem; color: #64748b;">No paid payments found.</td></tr>';
                updatePaidPagination(0, totalPages);
                return;
            }
            
            paginatedPayments.forEach(payment => {
                const row = document.createElement('tr');
                row.innerHTML = `
                    <td>${payment.id}</td>
                    <td>${payment.tenantName}</td>
                    <td>${payment.tenantPad}</td>
                    <td>${payment.amount}</td>
                    <td style="font-weight: 600; color: #3776A1;">${payment.deposit}</td>
                    <td>${payment.paymentDate}</td>
                    <td style="font-weight: 600; color: #10b981;">${payment.nextPayment}</td>
                    <td>${payment.paymentMethod}</td>
                    <td>
                        <div class="action-buttons">
                            <button class="action-btn small" onclick="viewPaymentDetails('${payment.id}')">
                                <i class="fas fa-eye"></i> View
                            </button>
                        </div>
                    </td>
                `;
                table.appendChild(row);
            });
            
            updatePaidPagination(paidPayments.length, totalPages);
        }
        
        // Function to update paid pagination
        function updatePaidPagination(totalItems, totalPages) {
            const startRecord = totalItems > 0 ? (paidCurrentPage - 1) * paidItemsPerPage + 1 : 0;
            const endRecord = Math.min(paidCurrentPage * paidItemsPerPage, totalItems);
            
            document.getElementById('paidStartRecord').textContent = startRecord;
            document.getElementById('paidEndRecord').textContent = endRecord;
            document.getElementById('paidTotalRecords').textContent = totalItems;
            
            const pageNumbers = document.getElementById('paidPageNumbers');
            pageNumbers.innerHTML = '';
            
            for (let i = 1; i <= totalPages; i++) {
                const button = document.createElement('button');
                button.className = 'page-btn' + (i === paidCurrentPage ? ' active' : '');
                button.style.cssText = 'padding: 0.5rem 0.75rem; border: 1px solid #e2e8f0; border-radius: 8px; background: white; color: var(--primary); cursor: pointer; transition: var(--transition); min-width: 2.5rem;';
                button.textContent = i;
                button.onclick = () => {
                    paidCurrentPage = i;
                    renderPaidPayments();
                };
                pageNumbers.appendChild(button);
            }
            
            document.getElementById('paidPrevBtn').disabled = paidCurrentPage === 1;
            document.getElementById('paidNextBtn').disabled = paidCurrentPage === totalPages || totalPages === 0;
        }
        
        // Function to render reminder templates
        function renderTemplates() {
            const table = document.getElementById('templates-table');
            
            const totalPages = Math.ceil(templatesData.length / templatesItemsPerPage);
            const startIndex = (templatesCurrentPage - 1) * templatesItemsPerPage;
            const endIndex = startIndex + templatesItemsPerPage;
            const paginatedTemplates = templatesData.slice(startIndex, endIndex);
            
            table.innerHTML = '';
            
            paginatedTemplates.forEach(template => {
                const row = document.createElement('tr');
                row.innerHTML = `
                    <td>${template.id}</td>
                    <td>${template.name}</td>
                    <td>${template.subject}</td>
                    <td>${template.message.substring(0, 100)}${template.message.length > 100 ? '...' : ''}</td>
                    <td>
                        <div class="action-buttons">
                            <button class="action-btn small" onclick="editTemplate('${template.id}')">
                                <i class="fas fa-edit"></i> Edit
                            </button>
                            <button class="action-btn small warning" onclick="deleteTemplate('${template.id}')">
                                <i class="fas fa-trash"></i> Delete
                            </button>
                        </div>
                    </td>
                `;
                table.appendChild(row);
            });
            
            updateTemplatesPagination();
        }
        
        // Function to update templates pagination
        function updateTemplatesPagination() {
            const totalPages = Math.ceil(templatesData.length / templatesItemsPerPage);
            const startRecord = templatesData.length > 0 ? (templatesCurrentPage - 1) * templatesItemsPerPage + 1 : 0;
            const endRecord = Math.min(templatesCurrentPage * templatesItemsPerPage, templatesData.length);
            
            document.getElementById('templatesStartRecord').textContent = startRecord;
            document.getElementById('templatesEndRecord').textContent = endRecord;
            document.getElementById('templatesTotalRecords').textContent = templatesData.length;
            
            const pageNumbers = document.getElementById('templatesPageNumbers');
            pageNumbers.innerHTML = '';
            
            for (let i = 1; i <= totalPages; i++) {
                const button = document.createElement('button');
                button.className = 'page-btn' + (i === templatesCurrentPage ? ' active' : '');
                button.style.cssText = 'padding: 0.5rem 0.75rem; border: 1px solid #e2e8f0; border-radius: 8px; background: white; color: var(--primary); cursor: pointer; transition: var(--transition); min-width: 2.5rem;';
                button.textContent = i;
                button.onclick = () => {
                    templatesCurrentPage = i;
                    renderTemplates();
                };
                pageNumbers.appendChild(button);
            }
            
            document.getElementById('templatesPrevBtn').disabled = templatesCurrentPage === 1;
            document.getElementById('templatesNextBtn').disabled = templatesCurrentPage === totalPages || totalPages === 0;
        }
        
        // Function to show tab content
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
        
        // Function to toggle profile dropdown
        function toggleProfileDropdown() {
            const dropdownMenu = document.getElementById('profile-dropdown-menu');
            const dropdownArrow = document.getElementById('dropdown-arrow');
            
            dropdownMenu.classList.toggle('show');
            dropdownArrow.classList.toggle('open');
        }
        
        // Function to handle logout
        function handleLogout() {
            // In a real application, this would handle the logout process
            showNotification('Logout', 'You have been successfully logged out.');
            setTimeout(() => {
                window.location.href = 'login.html';
            }, 1500);
        }
        
        // Function to open send notification modal
        function openSendNotificationModal() {
            document.getElementById('send-notification-modal').style.display = 'flex';
        }
        
        // Function to close send notification modal
        function closeSendNotificationModal() {
            document.getElementById('send-notification-modal').style.display = 'none';
        
        // Function to view payment details
        function viewPaymentDetails(paymentId) {
            const payment = paymentsData.find(p => p.id === paymentId);
            
            if (payment) {
                document.getElementById('detail-tenant-name').textContent = payment.tenantName;
                document.getElementById('detail-tenant-contact').textContent = payment.contact;
                document.getElementById('detail-tenant-pad').textContent = payment.tenantPad;
                document.getElementById('detail-payment-amount').textContent = payment.amount;
                document.getElementById('detail-payment-due-date').textContent = payment.dueDate;
                document.getElementById('detail-payment-status').innerHTML = `<span class="payment-status ${payment.status}">${payment.statusText}</span>`;
                document.getElementById('detail-payment-date').textContent = payment.paymentDate !== '-' ? payment.paymentDate : 'Not paid yet';
                document.getElementById('detail-next-due-date').textContent = payment.nextDueDate;
                
                // Populate payment history
                const historyTable = document.getElementById('payment-history-table');
                historyTable.innerHTML = '';
                
                payment.paymentHistory.forEach(record => {
                    const row = document.createElement('tr');
                    row.innerHTML = `
                        <td>${record.date}</td>
                        <td>${record.amount}</td>
                        <td style="color: #10b981; font-weight: 600;">${record.deposit || '-'}</td>
                        <td>${record.method}</td>
                        <td><span class="payment-status ${record.status === 'Paid' ? 'paid' : 'pending'}">${record.status}</span></td>
                    `;
                    historyTable.appendChild(row);
                });
                
                // Show/hide mark as paid button
                const markPaidBtn = document.getElementById('mark-paid-btn');
                if (payment.status === 'paid') {
                    markPaidBtn.style.display = 'none';
                } else {
                    markPaidBtn.style.display = 'block';
                    markPaidBtn.setAttribute('data-payment-id', paymentId);
                }
                
                document.getElementById('view-payment-modal').style.display = 'flex';
            }
        }
        
        // Function to close view payment modal
        function closeViewPaymentModal() {
            document.getElementById('view-payment-modal').style.display = 'none';
        }
        
        // Function to mark payment as paid
        function markAsPaid() {
            const paymentId = document.getElementById('mark-paid-btn').getAttribute('data-payment-id');
            
            if (paymentId) {
                // Find the payment in the data
                const payment = paymentsData.find(p => p.id === paymentId);
                
                if (payment) {
                    // Update payment status
                    payment.status = 'paid';
                    payment.statusText = 'Paid';
                    payment.paymentDate = new Date().toLocaleDateString('en-US', { year: 'numeric', month: 'long', day: 'numeric' });
                    payment.paymentMethod = 'Manual Entry';
                    
                    // Add to payment history
                    payment.paymentHistory.unshift({
                        date: payment.paymentDate,
                        amount: payment.amount,
                        method: payment.paymentMethod,
                        status: 'Paid'
                    });
                    
                    // Show notification
                    showNotification('Payment Updated', `Payment for ${payment.tenantName} has been marked as paid.`);
                    
                    // Close modal and re-render tables
                    closeViewPaymentModal();
                    renderUnpaidPayments();
                    renderPaidPayments();
                }
            }
        }
        
        // Function to send reminder
        function sendReminder(paymentId) {
            // Find the payment in the data
            const payment = paymentsData.find(p => p.id === paymentId);
            
            if (payment) {
                // Set recipient in the modal
                document.getElementById('notification-recipient').value = paymentId;
                
                // Set default template based on payment status
                let templateId = 'TPL-001'; // Default to payment due reminder
                if (payment.status === 'overdue') {
                    templateId = 'TPL-002'; // Use overdue template
                }
                
                document.getElementById('notification-template').value = templateId;
                updateTemplateFields();
                
                // Open the modal
                openSendNotificationModal();
            }
        }
        
        // Function to edit template
        function editTemplate(templateId) {
            // In a real application, this would open a modal to edit the template
            showNotification('Edit Template', `Editing template ${templateId}.`);
        }
        
        // Function to delete template
        function deleteTemplate(templateId) {
            // In a real application, this would show a confirmation dialog and delete the template
            if (confirm(`Are you sure you want to delete template ${templateId}?`)) {
                showNotification('Success', `Template ${templateId} has been deleted.`);
                
                // Remove the template from the data array
                const index = templatesData.findIndex(t => t.id === templateId);
                if (index > -1) {
                    templatesData.splice(index, 1);
                    renderTemplates();
                }
            }
        }
        
        // Function to show notification
        function showNotification(title, message) {
            document.getElementById('notification-title').textContent = title;
            document.getElementById('notification-text').textContent = message;
            
            const notification = document.getElementById('notification');
            notification.classList.add('show');
            
            setTimeout(() => {
                notification.classList.remove('show');
            }, 3000);
        }
        
        // Function to handle form submissions
        document.getElementById('send-notification-form').addEventListener('submit', function(e) {
            e.preventDefault();
            
            const recipient = document.getElementById('notification-recipient').value;
            const subject = document.getElementById('notification-subject').value;
            const message = document.getElementById('notification-message').value;
            
            // In a real application, this would send the notification
            showNotification('Success', `Payment reminder sent to ${recipient === 'all' ? 'all tenants with due payments' : recipient}.`);
            closeSendNotificationModal();
        });
        
        // Function to handle search for unpaid payments
        document.getElementById('search-unpaid-input').addEventListener('input', function(e) {
            const searchTerm = e.target.value.toLowerCase();
            
            if (searchTerm === '') {
                renderUnpaidPayments();
                return;
            }
            
            const filteredPayments = paymentsData.filter(payment => {
                return payment.status !== 'paid' && (
                    payment.tenantName.toLowerCase().includes(searchTerm) ||
                    payment.tenantPad.toLowerCase().includes(searchTerm) ||
                    payment.statusText.toLowerCase().includes(searchTerm) ||
                    payment.amount.toLowerCase().includes(searchTerm) ||
                    payment.id.toLowerCase().includes(searchTerm) ||
                    payment.dueDate.toLowerCase().includes(searchTerm) ||
                    payment.nextDueDate.toLowerCase().includes(searchTerm)
                );
            });
            
            const table = document.getElementById('unpaid-table');
            table.innerHTML = '';
            
            if (filteredPayments.length === 0) {
                table.innerHTML = '<tr><td colspan="8" style="text-align: center; padding: 2rem; color: #64748b;">No unpaid payments found matching your search.</td></tr>';
                return;
            }
            
            filteredPayments.forEach(payment => {
                const row = document.createElement('tr');
                row.innerHTML = `
                    <td>${payment.id}</td>
                    <td>${payment.tenantName}</td>
                    <td>${payment.tenantPad}</td>
                    <td>${payment.amount}</td>
                    <td>${payment.dueDate}</td>
                    <td>${payment.nextDueDate}</td>
                    <td><span class="payment-status ${payment.status}">${payment.statusText}</span></td>
                    <td>
                        <div class="action-buttons">
                            <button class="action-btn small" onclick="viewPaymentDetails('${payment.id}')">
                                <i class="fas fa-eye"></i> View
                            </button>
                            <button class="action-btn small warning" onclick="sendReminder('${payment.id}')">
                                <i class="fas fa-bell"></i> Reminder
                            </button>
                        </div>
                    </td>
                `;
                table.appendChild(row);
            });
        });
        
        // Function to handle search for paid payments
        document.getElementById('search-paid-input').addEventListener('input', function(e) {
            const searchTerm = e.target.value.toLowerCase();
            
            if (searchTerm === '') {
                renderPaidPayments();
                return;
            }
            
            const filteredPayments = paymentsData.filter(payment => {
                return payment.status === 'paid' && (
                    payment.tenantName.toLowerCase().includes(searchTerm) ||
                    payment.tenantPad.toLowerCase().includes(searchTerm) ||
                    payment.amount.toLowerCase().includes(searchTerm) ||
                    payment.id.toLowerCase().includes(searchTerm) ||
                    payment.paymentDate.toLowerCase().includes(searchTerm) ||
                    payment.nextDueDate.toLowerCase().includes(searchTerm) ||
                    payment.paymentMethod.toLowerCase().includes(searchTerm)
                );
            });
            
            const table = document.getElementById('paid-table');
            table.innerHTML = '';
            
            if (filteredPayments.length === 0) {
                table.innerHTML = '<tr><td colspan="8" style="text-align: center; padding: 2rem; color: #64748b;">No paid payments found matching your search.</td></tr>';
                return;
            }
            
            filteredPayments.forEach(payment => {
                const row = document.createElement('tr');
                row.innerHTML = `
                    <td>${payment.id}</td>
                    <td>${payment.tenantName}</td>
                    <td>${payment.tenantPad}</td>
                    <td>${payment.amount}</td>
                    <td>${payment.paymentDate}</td>
                    <td>${payment.nextDueDate}</td>
                    <td>${payment.paymentMethod}</td>
                    <td>
                        <div class="action-buttons">
                            <button class="action-btn small" onclick="viewPaymentDetails('${payment.id}')">
                                <i class="fas fa-eye"></i> View
                            </button>
                        </div>
                    </td>
                `;
                table.appendChild(row);
            });
        });
        
        // Function to handle search for templates
        document.getElementById('search-templates-input').addEventListener('input', function(e) {
            const searchTerm = e.target.value.toLowerCase();
            
            if (searchTerm === '') {
                renderTemplates();
                return;
            }
            
            const filteredTemplates = templatesData.filter(template => {
                return (
                    template.id.toLowerCase().includes(searchTerm) ||
                    template.name.toLowerCase().includes(searchTerm) ||
                    template.subject.toLowerCase().includes(searchTerm) ||
                    template.message.toLowerCase().includes(searchTerm)
                );
            });
            
            const table = document.getElementById('templates-table');
            table.innerHTML = '';
            
            if (filteredTemplates.length === 0) {
                table.innerHTML = '<tr><td colspan="5" style="text-align: center; padding: 2rem; color: #64748b;">No templates found matching your search.</td></tr>';
                return;
            }
            
            filteredTemplates.forEach(template => {
                const row = document.createElement('tr');
                row.innerHTML = `
                    <td>${template.id}</td>
                    <td>${template.name}</td>
                    <td>${template.subject}</td>
                    <td>${template.message.substring(0, 100)}${template.message.length > 100 ? '...' : ''}</td>
                    <td>
                        <div class="action-buttons">
                            <button class="action-btn small" onclick="editTemplate('${template.id}')">
                                <i class="fas fa-edit"></i> Edit
                            </button>
                            <button class="action-btn small warning" onclick="deleteTemplate('${template.id}')">
                                <i class="fas fa-trash"></i> Delete
                            </button>
                        </div>
                    </td>
                `;
                table.appendChild(row);
            });
        });
        
        // Close modals when clicking outside
        window.addEventListener('click', function(e) {
            if (e.target === document.getElementById('send-notification-modal')) {
                closeSendNotificationModal();
            }
            
            if (e.target === document.getElementById('view-payment-modal')) {
                closeViewPaymentModal();
            }
        });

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
        
        // Initialize the page
        document.addEventListener('DOMContentLoaded', function() {
            updatePhilippineTime();
            setInterval(updatePhilippineTime, 1000);
            renderUnpaidPayments();
            renderPaidPayments();
            renderTemplates();
            
            // Unpaid pagination buttons
            document.getElementById('unpaidPrevBtn').addEventListener('click', () => {
                if (unpaidCurrentPage > 1) {
                    unpaidCurrentPage--;
                    renderUnpaidPayments();
                }
            });
            
            document.getElementById('unpaidNextBtn').addEventListener('click', () => {
                const unpaidPayments = paymentsData.filter(payment => payment.status !== 'paid');
                const totalPages = Math.ceil(unpaidPayments.length / unpaidItemsPerPage);
                if (unpaidCurrentPage < totalPages) {
                    unpaidCurrentPage++;
                    renderUnpaidPayments();
                }
            });
            
            // Mark payment as paid function
            window.markAsPaid = function(bookingId, tenantName, paymentMonth) {
                if (confirm(`Mark ${tenantName}'s payment for ${paymentMonth} as paid?`)) {
                    // Send AJAX request to mark payment
                    fetch('<?= base_url('staff/markPaymentPaid') ?>', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                        },
                        body: JSON.stringify({
                            booking_id: bookingId,
                            payment_date: new Date().toISOString().split('T')[0]
                        })
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            alert('Payment marked as paid successfully!');
                            location.reload();
                        } else {
                            alert('Error: ' + (data.message || 'Failed to mark payment as paid'));
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        alert('An error occurred while marking payment as paid');
                    });
                }
            };
            
            // Paid pagination buttons
            document.getElementById('paidPrevBtn').addEventListener('click', () => {
                if (paidCurrentPage > 1) {
                    paidCurrentPage--;
                    renderPaidPayments();
                }
            });
            
            document.getElementById('paidNextBtn').addEventListener('click', () => {
                const paidPayments = paymentsData.filter(payment => payment.status === 'paid');
                const totalPages = Math.ceil(paidPayments.length / paidItemsPerPage);
                if (paidCurrentPage < totalPages) {
                    paidCurrentPage++;
                    renderPaidPayments();
                }
            });
        });
        
        // Payment Modal Functions
        function openPaymentModal(bookingId, tenantName, paymentMonth, rentAmount, depositAmount, totalDue, amountPaid, remaining) {
            // Set the hidden fields
            document.getElementById('payment-booking-id').value = bookingId;
            document.getElementById('payment-month').value = paymentMonth;
            
            // Set the visible fields
            document.getElementById('payment-tenant-name').value = tenantName;
            document.getElementById('payment-rent-amount').value = '₱' + parseFloat(rentAmount).toFixed(2);
            document.getElementById('payment-deposit-amount').value = '₱' + parseFloat(depositAmount).toFixed(2);
            document.getElementById('payment-total-due').value = '₱' + parseFloat(totalDue).toFixed(2);
            document.getElementById('payment-amount-paid').value = '₱' + parseFloat(amountPaid).toFixed(2);
            document.getElementById('payment-remaining').value = '₱' + parseFloat(remaining).toFixed(2);
            
            // Reset form
            document.getElementById('payment-method').value = 'cash';
            document.getElementById('payment-notes').value = '';
            document.getElementById('payment-confirm-checkbox').checked = false;
            
            // Show modal
            const modal = document.getElementById('payment-modal');
            modal.style.display = 'flex';
        }
        
        function closePaymentModal() {
            const modal = document.getElementById('payment-modal');
            modal.style.display = 'none';
        }
        
        // View Schedule Details Modal Function
        function viewScheduleDetails(scheduleId, tenantName, pad, monthNumber, dueDate, amount, status, paymentDate, paymentMethod) {
            alert(`Schedule Details:\n\nTenant: ${tenantName}\nPad: ${pad}\nMonth: ${monthNumber}\nDue Date: ${dueDate}\nAmount: ₱${amount}\nStatus: ${status}\nPayment Date: ${paymentDate || 'Not paid yet'}\nPayment Method: ${paymentMethod || 'N/A'}`);
        }
        
        // Close payment modal when clicking outside
        window.addEventListener('click', function(e) {
            if (e.target === document.getElementById('payment-modal')) {
                closePaymentModal();
            }
        });
    </script>
</body>
</html>