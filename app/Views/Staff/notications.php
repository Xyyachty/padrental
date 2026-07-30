<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Notifications - Pad Rental Management</title>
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
            --sidebar-hover: rgba(0, 58, 107, 0.1);
            --card-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
            --transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            --email-bg: #ffffff;
            --email-hover: #f8f9fa;
            --email-read: #f8f9fa;
            --email-selected: #e8f0fe;
            
            /* Custom colors for the new modal */
            --steel-blue: #4A5568;
            --bright-snow: #FFFFFF;
            --ash-grey: #A0AEC0;
            --aqua: #38B2AC;
            --frozen-lake: #E6FFFA;
            --pear: #F0FFF4;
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
        
        .container {
            padding: 0;
            flex: 1;
            width: 100%;
            display: flex;
            flex-direction: column;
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
        
        /* Email-like Container */
        .email-container {
            background-color: white;
            border-radius: 16px;
            box-shadow: var(--card-shadow);
            overflow: hidden;
            margin: 1.5rem;
            flex: 1;
            display: flex;
            flex-direction: column;
        }
        
        .email-toolbar {
            display: flex;
            align-items: center;
            padding: 1rem 1.5rem;
            border-bottom: 1px solid #e2e8f0;
            background-color: #f8f9fa;
        }
        
        .email-actions {
            display: flex;
            gap: 10px;
            margin-right: auto;
        }
        
        .email-action-btn {
            background: none;
            border: none;
            color: #64748b;
            font-size: 1rem;
            cursor: pointer;
            padding: 8px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: var(--transition);
            width: 36px;
            height: 36px;
        }
        
        .email-action-btn:hover {
            background-color: #e2e8f0;
            color: var(--primary);
        }
        
        .email-search {
            position: relative;
            margin-left: auto;
            width: 300px;
        }
        
        .email-search input {
            width: 100%;
            padding: 8px 15px 8px 40px;
            border: 1px solid #e2e8f0;
            border-radius: 20px;
            font-size: 0.9rem;
            transition: var(--transition);
        }
        
        .email-search input:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(0, 58, 107, 0.1);
        }
        
        .email-search i {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #64748b;
        }
        
        /* Email Tabs */
        .email-tabs {
            display: flex;
            border-bottom: 1px solid #e2e8f0;
            background-color: #f8f9fa;
        }
        
        .email-tab {
            padding: 12px 20px;
            background: none;
            border: none;
            color: #64748b;
            cursor: pointer;
            font-size: 0.95rem;
            font-weight: 500;
            position: relative;
            transition: var(--transition);
            display: flex;
            align-items: center;
            gap: 8px;
        }
        
        .email-tab:hover {
            color: var(--primary);
            background-color: rgba(0, 58, 107, 0.05);
        }
        
        .email-tab.active {
            color: var(--primary);
        }
        
        .email-tab.active::after {
            content: '';
            position: absolute;
            bottom: -1px;
            left: 0;
            width: 100%;
            height: 3px;
            background: var(--primary);
        }
        
        .email-tab-count {
            background-color: #e2e8f0;
            color: #475569;
            padding: 2px 8px;
            border-radius: 12px;
            font-size: 0.8rem;
            font-weight: 600;
        }
        
        .email-tab.active .email-tab-count {
            background-color: var(--primary);
            color: white;
        }
        
        /* Email List */
        .email-list {
            flex: 1;
            overflow-y: auto;
        }
        
        .email-item {
            display: flex;
            align-items: center;
            padding: 12px 16px;
            border-bottom: 1px solid #f1f5f9;
            cursor: pointer;
            transition: var(--transition);
            position: relative;
        }
        
        .email-item:hover {
            background-color: var(--email-hover);
        }
        
        .email-item.selected {
            background-color: var(--email-selected);
        }
        
        .email-item.unread {
            background-color: white;
            font-weight: 600;
        }
        
        .email-item.unread .email-from,
        .email-item.unread .email-subject {
            font-weight: 600;
        }
        
        .email-checkbox {
            margin-right: 12px;
        }
        
        .email-star {
            margin-right: 12px;
            color: #e2e8f0;
            font-size: 1.1rem;
            cursor: pointer;
            transition: var(--transition);
        }
        
        .email-star.starred {
            color: #fbbf24;
        }
        
        .email-star:hover {
            color: #fbbf24;
        }
        
        .email-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: bold;
            margin-right: 16px;
            flex-shrink: 0;
        }
        
        .email-content {
            flex: 1;
            min-width: 0;
            overflow: hidden;
        }
        
        .email-header {
            display: flex;
            justify-content: space-between;
            margin-bottom: 4px;
        }
        
        .email-from {
            color: #334155;
            font-size: 0.95rem;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        
        .email-date {
            color: #64748b;
            font-size: 0.85rem;
            white-space: nowrap;
            margin-left: 10px;
        }
        
        .email-subject {
            color: #334155;
            font-size: 0.95rem;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            margin-bottom: 4px;
        }
        
        .email-preview {
            color: #64748b;
            font-size: 0.85rem;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        
        .email-type {
            margin-left: 12px;
            padding: 4px 8px;
            border-radius: 12px;
            font-size: 0.75rem;
            font-weight: 600;
            text-transform: uppercase;
            white-space: nowrap;
            flex-shrink: 0;
        }
        
        .email-type.noise {
            background-color: rgba(0, 58, 107, 0.1);
            color: var(--primary);
        }
        
        .email-type.maintenance {
            background-color: rgba(239, 68, 68, 0.1);
            color: var(--danger);
        }
        
        .email-type.other {
            background-color: rgba(100, 116, 139, 0.1);
            color: #64748b;
        }
        
        .email-status {
            margin-left: 12px;
            padding: 4px 8px;
            border-radius: 12px;
            font-size: 0.75rem;
            font-weight: 600;
            text-transform: uppercase;
            white-space: nowrap;
            flex-shrink: 0;
        }
        
        .email-status.pending {
            background-color: rgba(245, 158, 11, 0.1);
            color: var(--warning);
        }
        
        .email-status.resolved {
            background-color: rgba(16, 185, 129, 0.1);
            color: var(--success);
        }
        
        /* New Modal Styles */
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
            background-color: var(--bright-snow);
            border-radius: 0.75rem;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
            max-width: 48rem;
            width: 100%;
            margin: 1rem;
            max-height: 90vh;
            overflow-y: auto;
        }
        
        .modal-header {
            background-color: var(--steel-blue);
            color: var(--bright-snow);
            padding: 1rem 1.5rem;
            border-radius: 0.75rem 0.75rem 0 0;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .modal-title {
            font-size: 1.25rem;
            font-weight: 700;
        }
        
        .close-modal {
            background: none;
            border: none;
            color: var(--bright-snow);
            font-size: 1.25rem;
            cursor: pointer;
            transition: var(--transition);
            padding: 0.25rem;
            border-radius: 0.25rem;
        }
        
        .close-modal:hover {
            color: var(--aqua);
        }
        
        .modal-body {
            padding: 1.5rem;
        }
        
        .modal-section {
            margin-bottom: 1.5rem;
            padding-bottom: 1.5rem;
            border-bottom: 1px solid #e2e8f0;
        }
        
        .modal-section:last-child {
            margin-bottom: 0;
            padding-bottom: 0;
            border-bottom: none;
        }
        
        .modal-section-title {
            font-weight: 600;
            margin-bottom: 0.75rem;
            color: var(--steel-blue);
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        
        .tenant-info {
            display: flex;
            align-items: center;
            gap: 1rem;
        }
        
        .tenant-avatar {
            width: 4rem;
            height: 4rem;
            border-radius: 50%;
            object-fit: cover;
        }
        
        .tenant-details {
            flex: 1;
        }
        
        .tenant-name {
            font-size: 1.25rem;
            font-weight: 700;
            color: var(--steel-blue);
            margin-bottom: 0.25rem;
        }
        
        .tenant-id {
            color: var(--ash-grey);
            margin-bottom: 0.25rem;
        }
        
        .tenant-apartment {
            font-size: 0.875rem;
            color: var(--steel-blue);
        }
        
        .concern-id {
            text-align: right;
        }
        
        .concern-id-label {
            font-size: 0.875rem;
            color: var(--ash-grey);
            margin-bottom: 0.25rem;
        }
        
        .concern-id-value {
            font-weight: 600;
            color: var(--steel-blue);
        }
        
        .message-box {
            background-color: #f9fafb;
            border-radius: 0.5rem;
            padding: 1rem;
            color: #374151;
            line-height: 1.625;
            white-space: pre-wrap;
        }
        
        .info-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1.5rem;
        }
        
        .info-box {
            background-color: var(--frozen-lake);
            border-radius: 0.5rem;
            padding: 1rem;
        }
        
        .info-box.pear {
            background-color: var(--pear);
        }
        
        .info-item {
            margin-bottom: 0.5rem;
            font-size: 0.875rem;
        }
        
        .info-item:last-child {
            margin-bottom: 0;
        }
        
        .info-label {
            font-weight: 500;
            margin-right: 0.5rem;
        }
        
        .actions-list {
            display: flex;
            flex-direction: column;
            gap: 0.5rem;
        }
        
        .action-item {
            display: flex;
            align-items: flex-start;
            gap: 0.5rem;
            padding: 0.5rem;
            border-radius: 0.25rem;
            background-color: rgba(0, 58, 107, 0.05);
        }
        
        .action-date {
            font-weight: 500;
            color: var(--steel-blue);
            white-space: nowrap;
            font-size: 0.875rem;
        }
        
        .action-text {
            flex: 1;
            color: #4b5563;
            font-size: 0.875rem;
        }
        
        .form-group {
            margin-bottom: 1rem;
        }
        
        .form-label {
            display: block;
            font-size: 0.875rem;
            font-weight: 500;
            color: #374151;
            margin-bottom: 0.25rem;
        }
        
        .form-control {
            display: block;
            width: 100%;
            padding: 0.5rem 0.75rem;
            border: 1px solid var(--ash-grey);
            border-radius: 0.5rem;
            font-size: 1rem;
            transition: var(--transition);
        }
        
        .form-control:focus {
            outline: none;
            border-color: var(--aqua);
            box-shadow: 0 0 0 3px rgba(56, 178, 172, 0.1);
        }
        
        .form-control.textarea {
            resize: vertical;
            min-height: 6rem;
        }
        
        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 0.5rem 1rem;
            border-radius: 0.5rem;
            font-weight: 500;
            font-size: 0.875rem;
            cursor: pointer;
            transition: var(--transition);
            border: none;
        }
        
        .btn-primary {
            background-color: var(--steel-blue);
            color: var(--bright-snow);
        }
        
        .btn-primary:hover {
            background-color: rgba(74, 85, 104, 0.9);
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
            
            .email-search {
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
            
            .email-toolbar {
                flex-wrap: wrap;
                gap: 10px;
            }
            
            .email-search {
                width: 100%;
                order: 3;
                margin-top: 10px;
            }
            
            .email-type, .email-status {
                display: none;
            }
            
            .email-content {
                min-width: 0;
            }
            
            .tenant-info {
                flex-direction: column;
                text-align: center;
            }
            
            .info-grid {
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
            
            .email-container {
                margin: 1rem;
                border-radius: 12px;
            }
            
            .modal-content {
                margin: 0.5rem;
                max-height: 95vh;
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
                    <div class="header-title">Tenant Concerns</div>
                    <div class="header-actions">
                        <button class="header-btn"><i class="fas fa-search"></i></button>
                        <button class="header-btn"><i class="fas fa-bell"></i></button>
                        <button class="header-btn"><i class="fas fa-cog"></i></button>
                    </div>
                </div>
            </header>
            
            <div class="container">
                <div class="email-container">
                    <div class="email-toolbar">
                        <div class="email-actions">
                            <button class="email-action-btn" title="Select All" onclick="toggleSelectAll()">
                                <i class="fas fa-check-square"></i>
                            </button>
                            <button class="email-action-btn" title="Mark as Read" onclick="markAsRead()">
                                <i class="fas fa-envelope-open"></i>
                            </button>
                            <button class="email-action-btn" title="Archive" onclick="archiveSelected()">
                                <i class="fas fa-archive"></i>
                            </button>
                            <button class="email-action-btn" title="Delete" onclick="deleteSelected()">
                                <i class="fas fa-trash"></i>
                            </button>
                            <button class="email-action-btn" title="Refresh" onclick="refreshEmails()">
                                <i class="fas fa-sync-alt"></i>
                            </button>
                        </div>
                        
                        <div class="email-search">
                            <i class="fas fa-search"></i>
                            <input type="text" placeholder="Search concerns..." id="search-input">
                        </div>
                    </div>
                    
                    <div class="email-tabs">
                        <button class="email-tab active" onclick="showTab('all')">
                            <i class="fas fa-inbox"></i>
                            <span>All</span>
                            <span class="email-tab-count" id="all-count">0</span>
                        </button>
                        <button class="email-tab" onclick="showTab('unread')">
                            <i class="fas fa-envelope"></i>
                            <span>Unread</span>
                            <span class="email-tab-count" id="unread-count">0</span>
                        </button>
                    </div>
                    
                    <div class="email-list" id="email-list">
                        <!-- Email items will be loaded here -->
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Concern Modal -->
    <div id="concernModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h3 class="modal-title">Concern Details</h3>
                <button id="closeModal" class="close-modal">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            
            <div class="modal-body">
                <!-- Tenant and Concern Info -->
                <div class="modal-section">
                    <div class="tenant-info">
                        <img id="modalTenantImage" src="https://picsum.photos/seed/tenant1/100/100.jpg" alt="Tenant" class="tenant-avatar">
                        <div class="tenant-details">
                            <h4 id="modalTenantName" class="tenant-name"></h4>
                            <p id="modalTenantId" class="tenant-id"></p>
                            <p id="modalTenantApartment" class="tenant-apartment"></p>
                        </div>
                        <div class="concern-id">
                            <p class="concern-id-label">Concern ID</p>
                            <p id="modalConcernId" class="concern-id-value"></p>
                        </div>
                    </div>
                </div>

                <!-- Full Message -->
                <div class="modal-section">
                    <h5 class="modal-section-title">
                        <i class="fas fa-comment-alt"></i>Full Message
                    </h5>
                    <div id="modalFullMessage" class="message-box"></div>
                </div>

                <!-- Contact and Concern Information -->
                <div class="modal-section">
                    <div class="info-grid">
                        <div class="info-box">
                            <h5 class="modal-section-title">
                                <i class="fas fa-user"></i>Contact Information
                            </h5>
                            <div class="info-item">
                                <span class="info-label">Email:</span>
                                <span id="modalEmail"></span>
                            </div>
                            <div class="info-item">
                                <span class="info-label">Phone:</span>
                                <span id="modalPhone"></span>
                            </div>
                            <div class="info-item">
                                <span class="info-label">Preferred Contact:</span>
                                <span id="modalPreferredContact"></span>
                            </div>
                        </div>

                        <div class="info-box pear">
                            <h5 class="modal-section-title">
                                <i class="fas fa-info-circle"></i>Concern Information
                            </h5>
                            <div class="info-item">
                                <span class="info-label">Date Submitted:</span>
                                <span id="modalDateSubmitted"></span>
                            </div>
                            <div class="info-item">
                                <span class="info-label">Status:</span>
                                <span id="modalStatus"></span>
                            </div>
                            <div class="info-item">
                                <span class="info-label">Last Updated:</span>
                                <span id="modalLastUpdated"></span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Actions Taken -->
                <div class="modal-section">
                    <h5 class="modal-section-title">
                        <i class="fas fa-tasks"></i>Actions Taken
                    </h5>
                    <div class="actions-list" id="modalActions">
                        <!-- Actions will be populated here -->
                    </div>
                </div>

                <!-- Reply Section -->
                <div class="modal-section">
                    <h5 class="modal-section-title">Send Reply</h5>
                    <div>
                        <div class="form-group">
                            <label for="updateStatus" class="form-label">Status Update</label>
                            <select id="updateStatus" class="form-control">
                                <option value="pending">Pending</option>
                                <option value="in-progress">In Progress</option>
                                <option value="resolved">Resolved</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="replyMessage" class="form-label">Reply Message</label>
                            <textarea id="replyMessage" rows="4" class="form-control textarea" placeholder="Type your reply..."></textarea>
                        </div>
                        <button id="sendReplyBtn" class="btn btn-primary">
                            <i class="fas fa-paper-plane mr-2"></i>Send Reply
                        </button>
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
        // Sample data for concerns
        const concernsData = [
            {
                id: 'C-2024-002',
                tenantName: 'Sarah Smith',
                tenantId: 'T-1002',
                tenantPad: 'B1 - Penthouse Elite',
                concernType: 'noise',
                concernTypeText: 'Noise Issue',
                priority: 'high',
                priorityText: 'High',
                status: 'resolved',
                statusText: 'Resolved',
                date: 'December 4, 2024',
                lastUpdated: 'December 5, 2024',
                message: 'B2 resident has been playing loud music after 11 PM for the past week. I have tried to communicate directly with them but the issue persists. This is affecting my sleep and work performance. Please address this matter urgently.',
                contact: 'sarah.smith@example.com',
                phone: '+1 (555) 123-4567',
                preferredContact: 'Email',
                unread: false,
                starred: false,
                actions: [
                    { date: 'December 4, 2024', text: 'Concern received and logged in system.' },
                    { date: 'December 5, 2024', text: 'Contacted B2 resident about noise issue.' },
                    { date: 'December 5, 2024', text: 'B2 resident agreed to keep music volume down after 10 PM.' }
                ]
            },
            {
                id: 'C-2024-001',
                tenantName: 'John Doe',
                tenantId: 'T-1001',
                tenantPad: 'A3 - Standard',
                concernType: 'maintenance',
                concernTypeText: 'Maintenance Issue',
                priority: 'medium',
                priorityText: 'Medium',
                status: 'pending',
                statusText: 'Pending',
                date: 'December 2, 2024',
                lastUpdated: 'December 2, 2024',
                message: 'The air conditioning unit in my apartment has stopped working. It has been three days since I reported this issue. The temperature is getting uncomfortable especially during the night.',
                contact: 'john.doe@example.com',
                phone: '+1 (555) 234-5678',
                preferredContact: 'Phone',
                unread: true,
                starred: true,
                actions: [
                    { date: 'December 2, 2024', text: 'Concern received and logged in system.' },
                    { date: 'December 3, 2024', text: 'Maintenance request created and assigned to HVAC technician.' }
                ]
            },
            {
                id: 'C-2023-015',
                tenantName: 'Emily Davis',
                tenantId: 'T-1015',
                tenantPad: 'C2 - Deluxe',
                concernType: 'other',
                concernTypeText: 'Other Issue',
                priority: 'low',
                priorityText: 'Low',
                status: 'pending',
                statusText: 'Pending',
                date: 'November 28, 2024',
                lastUpdated: 'November 28, 2024',
                message: 'The parking spot assigned to my apartment is frequently occupied by another resident. I have to park far away from the building which is inconvenient especially during bad weather.',
                contact: 'emily.davis@example.com',
                phone: '+1 (555) 345-6789',
                preferredContact: 'Email',
                unread: true,
                starred: false,
                actions: [
                    { date: 'November 28, 2024', text: 'Concern received and logged in system.' }
                ]
            },
            {
                id: 'C-2023-014',
                tenantName: 'Robert Johnson',
                tenantId: 'T-1014',
                tenantPad: 'A5 - Standard',
                concernType: 'noise',
                concernTypeText: 'Noise Issue',
                priority: 'medium',
                priorityText: 'Medium',
                status: 'resolved',
                statusText: 'Resolved',
                date: 'November 25, 2024',
                lastUpdated: 'November 26, 2024',
                message: 'The hallway lights on my floor have been flickering for the past two weeks. This is creating a safety concern especially at night.',
                contact: 'robert.johnson@example.com',
                phone: '+1 (555) 456-7890',
                preferredContact: 'Phone',
                unread: false,
                starred: false,
                actions: [
                    { date: 'November 25, 2024', text: 'Concern received and logged in system.' },
                    { date: 'November 26, 2024', text: 'Maintenance team replaced flickering lights.' }
                ]
            },
            {
                id: 'C-2023-013',
                tenantName: 'Michael Wilson',
                tenantId: 'T-1013',
                tenantPad: 'B2 - Penthouse Elite',
                concernType: 'maintenance',
                concernTypeText: 'Maintenance Issue',
                priority: 'high',
                priorityText: 'High',
                status: 'pending',
                statusText: 'Pending',
                date: 'November 22, 2024',
                lastUpdated: 'November 23, 2024',
                message: 'There is a water leak in the ceiling of my bathroom. I noticed it yesterday morning and it seems to be getting worse. I am concerned about potential water damage.',
                contact: 'michael.wilson@example.com',
                phone: '+1 (555) 567-8901',
                preferredContact: 'Phone',
                unread: true,
                starred: true,
                actions: [
                    { date: 'November 22, 2024', text: 'Concern received and logged in system.' },
                    { date: 'November 23, 2024', text: 'Emergency maintenance request created. Plumber scheduled for next day.' }
                ]
            }
        ];
        
        let currentTab = 'all';
        let selectedEmails = new Set();
        
        // Function to render emails
        function renderEmails(tab = 'all', searchTerm = '') {
            const emailList = document.getElementById('email-list');
            emailList.innerHTML = '';
            
            let filteredConcerns = concernsData;
            
            // Filter by tab
            if (tab === 'unread') {
                filteredConcerns = filteredConcerns.filter(concern => concern.unread);
            }
            
            // Filter by search term
            if (searchTerm) {
                filteredConcerns = filteredConcerns.filter(concern => {
                    return (
                        concern.tenantName.toLowerCase().includes(searchTerm.toLowerCase()) ||
                        concern.tenantPad.toLowerCase().includes(searchTerm.toLowerCase()) ||
                        concern.concernTypeText.toLowerCase().includes(searchTerm.toLowerCase()) ||
                        concern.message.toLowerCase().includes(searchTerm.toLowerCase()) ||
                        concern.id.toLowerCase().includes(searchTerm.toLowerCase())
                    );
                });
            }
            
            if (filteredConcerns.length === 0) {
                emailList.innerHTML = '<div style="text-align: center; padding: 2rem; color: #64748b;">No concerns found.</div>';
                return;
            }
            
            filteredConcerns.forEach(concern => {
                const emailItem = document.createElement('div');
                emailItem.className = `email-item ${concern.unread ? 'unread' : ''}`;
                emailItem.dataset.id = concern.id;
                
                emailItem.innerHTML = `
                    <input type="checkbox" class="email-checkbox" onchange="toggleEmailSelection('${concern.id}')">
                    <i class="far fa-star email-star ${concern.starred ? 'starred' : ''}" onclick="toggleStar('${concern.id}')"></i>
                    <div class="email-avatar">${concern.tenantName.charAt(0)}</div>
                    <div class="email-content">
                        <div class="email-header">
                            <div class="email-from">${concern.tenantName}</div>
                            <div class="email-date">${concern.date}</div>
                        </div>
                        <div class="email-subject">${concern.concernTypeText}: ${concern.priorityText} Priority</div>
                        <div class="email-preview">${concern.message.substring(0, 100)}${concern.message.length > 100 ? '...' : ''}</div>
                    </div>
                    <div class="email-type ${concern.concernType}">${concern.concernTypeText}</div>
                    <div class="email-status ${concern.status}">${concern.statusText}</div>
                `;
                
                emailItem.addEventListener('click', function(e) {
                    // Don't open the modal if clicking on checkbox, star, or type/status badges
                    if (!e.target.classList.contains('email-checkbox') && 
                        !e.target.classList.contains('email-star') &&
                        !e.target.classList.contains('email-type') &&
                        !e.target.classList.contains('email-status')) {
                        viewConcernDetails(concern.id);
                    }
                });
                
                emailList.appendChild(emailItem);
            });
            
            updateCounts();
        }
        
        // Function to update counts
        function updateCounts() {
            const allCount = concernsData.length;
            const unreadCount = concernsData.filter(concern => concern.unread).length;
            
            document.getElementById('all-count').textContent = allCount;
            document.getElementById('unread-count').textContent = unreadCount;
        }
        
        // Function to show tab
        function showTab(tab) {
            currentTab = tab;
            
            // Update active tab
            document.querySelectorAll('.email-tab').forEach(tabBtn => {
                tabBtn.classList.remove('active');
            });
            event.target.closest('.email-tab').classList.add('active');
            
            // Render emails for the selected tab
            renderEmails(tab);
        }
        
        // Function to toggle email selection
        function toggleEmailSelection(id) {
            if (selectedEmails.has(id)) {
                selectedEmails.delete(id);
            } else {
                selectedEmails.add(id);
            }
            
            // Update visual selection
            const emailItem = document.querySelector(`.email-item[data-id="${id}"]`);
            if (emailItem) {
                emailItem.classList.toggle('selected', selectedEmails.has(id));
            }
        }
        
        // Function to toggle select all
        function toggleSelectAll() {
            const checkboxes = document.querySelectorAll('.email-checkbox');
            const allSelected = selectedEmails.size === checkboxes.length;
            
            if (allSelected) {
                // Deselect all
                selectedEmails.clear();
                checkboxes.forEach(checkbox => {
                    checkbox.checked = false;
                    const emailItem = checkbox.closest('.email-item');
                    if (emailItem) emailItem.classList.remove('selected');
                });
            } else {
                // Select all
                checkboxes.forEach(checkbox => {
                    const id = checkbox.closest('.email-item').dataset.id;
                    selectedEmails.add(id);
                    checkbox.checked = true;
                    const emailItem = checkbox.closest('.email-item');
                    if (emailItem) emailItem.classList.add('selected');
                });
            }
        }
        
        // Function to toggle star
        function toggleStar(id) {
            const concern = concernsData.find(c => c.id === id);
            if (concern) {
                concern.starred = !concern.starred;
                
                // Update visual star
                const star = document.querySelector(`.email-item[data-id="${id}"] .email-star`);
                if (star) {
                    star.classList.toggle('starred', concern.starred);
                }
                
                event.stopPropagation();
            }
        }
        
        // Function to mark as read
        function markAsRead() {
            if (selectedEmails.size === 0) {
                showNotification('No Selection', 'Please select at least one concern to mark as read.');
                return;
            }
            
            selectedEmails.forEach(id => {
                const concern = concernsData.find(c => c.id === id);
                if (concern) {
                    concern.unread = false;
                }
            });
            
            // Clear selection and re-render
            selectedEmails.clear();
            renderEmails(currentTab);
            showNotification('Success', 'Selected concerns have been marked as read.');
        }
        
        // Function to archive selected
        function archiveSelected() {
            if (selectedEmails.size === 0) {
                showNotification('No Selection', 'Please select at least one concern to archive.');
                return;
            }
            
            // In a real application, this would archive the concerns
            showNotification('Success', `${selectedEmails.size} concern(s) have been archived.`);
            
            // Clear selection and re-render
            selectedEmails.clear();
            renderEmails(currentTab);
        }
        
        // Function to delete selected
        function deleteSelected() {
            if (selectedEmails.size === 0) {
                showNotification('No Selection', 'Please select at least one concern to delete.');
                return;
            }
            
            if (confirm(`Are you sure you want to delete ${selectedEmails.size} concern(s)?`)) {
                // Remove concerns from data
                selectedEmails.forEach(id => {
                    const index = concernsData.findIndex(c => c.id === id);
                    if (index > -1) {
                        concernsData.splice(index, 1);
                    }
                });
                
                // Clear selection and re-render
                selectedEmails.clear();
                renderEmails(currentTab);
                showNotification('Success', 'Selected concerns have been deleted.');
            }
        }
        
        // Function to refresh emails
        function refreshEmails() {
            // In a real application, this would fetch new data from the server
            showNotification('Refresh', 'Concerns list has been refreshed.');
            renderEmails(currentTab);
        }
        
        // Function to view concern details
        function viewConcernDetails(concernId) {
            const concern = concernsData.find(c => c.id === concernId);
            
            if (concern) {
                // Mark as read if it was unread
                if (concern.unread) {
                    concern.unread = false;
                    renderEmails(currentTab);
                }
                
                // Populate modal with tenant info
                document.getElementById('modalTenantImage').src = `https://picsum.photos/seed/${concern.tenantName.replace(' ', '')}/100/100.jpg`;
                document.getElementById('modalTenantName').textContent = concern.tenantName;
                document.getElementById('modalTenantId').textContent = `Tenant ID: ${concern.tenantId}`;
                document.getElementById('modalTenantApartment').textContent = concern.tenantPad;
                document.getElementById('modalConcernId').textContent = concern.id;
                
                // Populate full message
                document.getElementById('modalFullMessage').textContent = concern.message;
                
                // Populate contact information
                document.getElementById('modalEmail').textContent = concern.contact;
                document.getElementById('modalPhone').textContent = concern.phone;
                document.getElementById('modalPreferredContact').textContent = concern.preferredContact;
                
                // Populate concern information
                document.getElementById('modalDateSubmitted').textContent = concern.date;
                document.getElementById('modalStatus').textContent = concern.statusText;
                document.getElementById('modalLastUpdated').textContent = concern.lastUpdated;
                
                // Set status dropdown
                document.getElementById('updateStatus').value = concern.status;
                
                // Populate actions taken
                const actionsContainer = document.getElementById('modalActions');
                actionsContainer.innerHTML = '';
                
                if (concern.actions && concern.actions.length > 0) {
                    concern.actions.forEach(action => {
                        const actionItem = document.createElement('div');
                        actionItem.className = 'action-item';
                        actionItem.innerHTML = `
                            <span class="action-date">${action.date}:</span>
                            <span class="action-text">${action.text}</span>
                        `;
                        actionsContainer.appendChild(actionItem);
                    });
                } else {
                    actionsContainer.innerHTML = '<p class="text-gray-500">No actions taken yet.</p>';
                }
                
                // Show modal
                document.getElementById('concernModal').style.display = 'flex';
            }
        }
        
        // Function to close modal
        function closeConcernModal() {
            document.getElementById('concernModal').style.display = 'none';
            document.getElementById('replyMessage').value = '';
        }   
        
        // Function to send reply
        function sendReply() {
            const replyMessage = document.getElementById('replyMessage').value;
            const statusUpdate = document.getElementById('updateStatus').value;
            
            if (replyMessage.trim() === '') {
                showNotification('Error', 'Please enter a reply message.');
                return;
            }
            
            // In a real application, this would send the reply to the tenant
            showNotification('Success', 'Your reply has been sent to the tenant.');
            closeConcernModal();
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
        
        // Function to handle search
        document.getElementById('search-input').addEventListener('input', function(e) {
            const searchTerm = e.target.value;
            renderEmails(currentTab, searchTerm);
        });
        
        // Event listeners for modal
        document.getElementById('closeModal').addEventListener('click', closeConcernModal);
        document.getElementById('sendReplyBtn').addEventListener('click', sendReply);
        
        // Close modal when clicking outside
        window.addEventListener('click', function(e) {
            if (e.target === document.getElementById('concernModal')) {
                closeConcernModal();
            }
        });
        
        // Initialize the page
        document.addEventListener('DOMContentLoaded', function() {
            renderEmails('all');
        });
    </script>
</body>
</html>