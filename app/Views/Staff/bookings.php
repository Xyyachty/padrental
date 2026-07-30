<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Bookings - Staff Panel</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <!-- Font matching the Dashboard -->
    <link href="https://fonts.googleapis.com/css2?family=Segoe+UI:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        /* --- RESET & VARIABLES (From Dashboard Code) --- */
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
        
        /* --- LAYOUT STRUCTURE (From Dashboard Code) --- */
        .page-wrapper {
            width: 100%;
            display: flex;
            min-height: 100vh;
        }
        
        /* --- SIDEBAR STYLES (From Dashboard Code) --- */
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
        
        /* --- PROFILE DROPDOWN (From Dashboard Code) --- */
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
        
        /* --- MAIN CONTENT STYLES (From Dashboard Code) --- */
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
            position: relative;
            text-decoration: none;
        }
        
        .header-btn:hover {
            background-color: #e2e8f0;
            color: var(--primary);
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

        /* --- BOOKING SPECIFIC STYLES (Adapted to Dashboard look) --- */
        .content-card {
            background: white;
            border-radius: 16px;
            padding: 2rem;
            box-shadow: var(--card-shadow);
            animation: fadeIn 0.4s ease-out;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* Alerts */
        .alert-box {
            padding: 1rem 1.5rem;
            border-radius: 10px;
            margin-bottom: 1.5rem;
            display: flex;
            align-items: center;
            gap: 12px;
            font-size: 0.95rem;
        }
        .alert-success {
            background-color: #ecfdf5;
            color: #065f46;
            border-left: 4px solid var(--success);
        }
        .alert-error {
            background-color: #fef2f2;
            color: #991b1b;
            border-left: 4px solid var(--danger);
        }

        /* Table Styles matching Dashboard */
        .table-container {
            width: 100%;
            overflow-x: auto;
            border-radius: 12px;
            border: 1px solid #f1f5f9;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 900px;
        }
        
        thead {
            background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
            color: white;
        }
        
        th {
            padding: 16px 20px;
            text-align: left;
            font-size: 0.85rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        td {
            padding: 16px 20px;
            border-bottom: 1px solid #f1f5f9;
            color: #334155;
            font-size: 0.95rem;
            vertical-align: middle;
        }
        
        tr:last-child td {
            border-bottom: none;
        }
        
        tr:hover td {
            background-color: #f8fafc;
        }

        .pad-img {
            width: 50px;
            height: 36px;
            border-radius: 6px;
            object-fit: cover;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }

        /* Status Badges */
        .status-badge {
            display: inline-flex;
            align-items: center;
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 600;
            text-transform: capitalize;
        }
        
        .status-pending {
            background-color: rgba(245, 158, 11, 0.1);
            color: var(--warning);
        }
        
        .status-approved {
            background-color: rgba(16, 185, 129, 0.1);
            color: var(--success);
        }

        .status-in-progress {
            background-color: rgba(59, 130, 246, 0.12);
            color: #1d4ed8;
        }
        
        .status-rejected {
            background-color: rgba(239, 68, 68, 0.1);
            color: var(--danger);
        }

        .status-completed {
            background-color: rgba(37, 99, 235, 0.12);
            color: #1e40af;
        }

        /* Buttons */
        .btn-action {
            background-color: var(--primary);
            color: white;
            border: none;
            padding: 8px 14px;
            border-radius: 8px;
            font-size: 0.85rem;
            cursor: pointer;
            transition: var(--transition);
            font-weight: 500;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }
        
        .btn-action:hover {
            background-color: var(--secondary);
            transform: translateY(-1px);
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }

        /* Empty State */
        .empty-state {
            text-align: center;
            padding: 4rem 2rem;
            color: #94a3b8;
        }
        .empty-state i {
            font-size: 4rem;
            margin-bottom: 1rem;
            color: #cbd5e1;
        }
        .empty-state h3 {
            color: var(--primary);
            margin-bottom: 0.5rem;
        }

        /* --- MODAL STYLES (Modern & Nice Design) --- */
        .modal-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(15, 23, 42, 0.6); /* Modern dark overlay */
            backdrop-filter: blur(8px);
            z-index: 2000;
            display: none;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }

        .modal-overlay.show {
            display: flex;
            animation: fadeInOverlay 0.3s ease-out forwards;
        }

        /* Keep SweetAlert above custom modals */
        .swal2-container {
            z-index: 3000 !important;
        }

        @keyframes fadeInOverlay {
            from { opacity: 0; backdrop-filter: blur(0px); }
            to { opacity: 1; backdrop-filter: blur(8px); }
        }

        .modal-box {
            background: #ffffff;
            width: 100%;
            max-width: 700px;
            border-radius: 20px;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.3);
            overflow: hidden;
            position: relative;
            transform: scale(0.95) translateY(10px);
            opacity: 0;
            transition: all 0.4s cubic-bezier(0.16, 1, 0.3, 1);
            display: flex;
            flex-direction: column;
            max-height: 90vh; /* Prevent modal from being taller than screen */
        }

        .modal-overlay.show .modal-box {
            transform: scale(1) translateY(0);
            opacity: 1;
        }

        .modal-header {
            background: linear-gradient(135deg, var(--primary) 0%, #3b82f6 100%);
            padding: 1.75rem 2rem;
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            color: white;
            flex-shrink: 0;
        }

        .modal-title h3 { 
            font-size: 1.5rem; 
            font-weight: 800; 
            letter-spacing: -0.025em; 
            margin-bottom: 4px;
        }
        .modal-title p { 
            font-size: 0.9rem; 
            color: rgba(255, 255, 255, 0.85); 
            margin: 0;
        }

        .btn-close-modal {
            background: rgba(255,255,255,0.2);
            border: none;
            color: white;
            width: 36px;
            height: 36px;
            border-radius: 50%;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.2s ease;
        }
        .btn-close-modal:hover { 
            background: rgba(255,255,255,0.3); 
            transform: rotate(90deg);
        }

        .modal-body {
            padding: 2rem;
            overflow-y: auto;
            flex-grow: 1;
        }

        /* Customize scrollbar for modal body */
        .modal-body::-webkit-scrollbar { width: 6px; }
        .modal-body::-webkit-scrollbar-track { background: transparent; }
        .modal-body::-webkit-scrollbar-thumb { background-color: #cbd5e1; border-radius: 10px; }

        .info-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 1.25rem;
            margin-bottom: 2rem;
        }

        .info-card {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            padding: 1.25rem;
            border-radius: 16px;
            display: flex;
            align-items: flex-start;
            gap: 1.25rem;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }
        .info-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.05);
            border-color: #cbd5e1;
            background: #ffffff;
        }

        .info-icon {
            width: 48px;
            height: 48px;
            background: #eff6ff;
            border-radius: 12px;
            color: var(--primary);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.25rem;
            flex-shrink: 0;
        }

        .info-label { 
            font-size: 0.75rem; 
            text-transform: uppercase; 
            color: #64748b; 
            font-weight: 700; 
            letter-spacing: 0.5px; 
            margin-bottom: 4px;
        }
        .info-value { 
            font-size: 1.05rem; 
            color: #0f172a; 
            font-weight: 600; 
            line-height: 1.4;
        }

        .receipt-preview {
            margin-top: 1.5rem;
            border: 2px dashed #94a3b8;
            border-radius: 16px;
            padding: 1.5rem;
            text-align: center;
            background: #f8fafc;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 10px;
        }
        .receipt-preview:hover { 
            border-color: var(--primary); 
            background: #eff6ff; 
        }
        .receipt-preview img { 
            max-width: 100%; 
            max-height: 280px; 
            border-radius: 12px; 
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
            object-fit: contain;
        }

        .info-section {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 16px;
            padding: 1.5rem;
            margin-bottom: 1.5rem;
        }
        .info-section-title {
            font-size: 0.9rem;
            font-weight: 700;
            color: #334155;
            margin-bottom: 1rem;
            display: flex;
            align-items: center;
            gap: 8px;
            border-bottom: 1px solid #f1f5f9;
            padding-bottom: 0.75rem;
        }

        .modal-footer, .modal-actions {
            background: #f8fafc;
            padding: 1.25rem 2rem;
            border-top: 1px solid #e2e8f0;
            display: flex;
            justify-content: flex-end;
            align-items: center;
            gap: 12px;
            flex-shrink: 0;
        }

        .btn-modal {
            padding: 12px 24px;
            border-radius: 10px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s;
            font-size: 0.95rem;
            border: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .btn-cancel { 
            background: #ffffff; 
            border: 1px solid #cbd5e1; 
            color: #475569; 
        }
        .btn-cancel:hover { 
            background: #f1f5f9; 
            color: #0f172a; 
        }

        .btn-reject { 
            background: #fef2f2; 
            border: 1px solid #fecaca; 
            color: #dc2626; 
        }
        .btn-reject:hover { 
            background: #fee2e2; 
        }

        .btn-approve { 
            background: #10b981; 
            color: white; 
            box-shadow: 0 4px 6px -1px rgba(16, 185, 129, 0.2);
        }
        .btn-approve:hover {
            background: #059669;
            box-shadow: 0 6px 8px -1px rgba(16, 185, 129, 0.3);
            transform: translateY(-1px);
        }

        /* --- TAB STYLES --- */
        .tabs-nav {
            display: flex;
            gap: 0.5rem;
            margin-bottom: 1.5rem;
            border-bottom: 2px solid #e2e8f0;
            padding-bottom: 0;
        }

        .tab-btn {
            padding: 0.875rem 1.5rem;
            background: transparent;
            border: none;
            border-bottom: 3px solid transparent;
            color: #64748b;
            font-weight: 600;
            font-size: 0.95rem;
            cursor: pointer;
            transition: var(--transition);
            display: flex;
            align-items: center;
            gap: 0.5rem;
            position: relative;
            margin-bottom: -2px;
        }

        .tab-btn:hover {
            color: var(--primary);
            background: rgba(0, 58, 107, 0.05);
        }

        .tab-btn.active {
            color: var(--primary);
            border-bottom-color: var(--primary);
            background: rgba(0, 58, 107, 0.05);
        }

        .tab-badge {
            margin-left: 0.35rem;
            min-width: 1.35rem;
            height: 1.35rem;
            padding: 0 0.35rem;
            border-radius: 999px;
            font-size: 0.72rem;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: #e2e8f0;
            color: #334155;
            line-height: 1;
        }

        .tab-badge.is-alert {
            background: #fee2e2;
            color: #b91c1c;
        }

        .tab-content-section {
            animation: fadeIn 0.3s ease-in-out;
        }

        .tab-content-section.hidden {
            display: none;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        /* --- END TAB STYLES --- */
        .btn-reject:hover { background: #fef2f2; }

        .btn-approve { background: var(--success); color: white; box-shadow: 0 4px 6px rgba(16, 185, 129, 0.2); }
        .btn-approve:hover { background: #059669; transform: translateY(-1px); }

        /* Loading Spinner */
        .loader {
            border: 2px solid #f3f3f3;
            border-top: 2px solid currentColor;
            border-radius: 50%;
            width: 16px;
            height: 16px;
            animation: spin 1s linear infinite;
        }
        @keyframes spin { 0% { transform: rotate(0deg); } 100% { transform: rotate(360deg); } }

        /* Responsive */
        @media (max-width: 768px) {
            .sidebar { width: 100%; height: auto; position: relative; }
            .header-content { flex-direction: column; align-items: flex-start; gap: 15px; }
            .header-actions { width: 100%; justify-content: space-between; }
            .time-widget { display: none; } /* Hide time on very small screens if needed */
            th, td { padding: 12px; }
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
                    <a href="<?= base_url('staff/bookings') ?>" class="active">
                        <span class="sidebar-menu-icon"><i class="fas fa-calendar-check"></i></span>
                        <span>Bookings</span>
                        <?php if ($pendingCount > 0): ?>
                            <span class="badge" style="background: var(--danger); color: white; padding: 2px 6px; border-radius: 4px; font-size: 0.65rem; margin-left: auto;"><?= $pendingCount ?></span>
                        <?php endif; ?>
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
                    <a href="#" class="dropdown-item">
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
                        <div class="header-title">Bookings Management</div>
                        <div class="header-subtitle">Manage tenant booking requests and visit schedules</div>
                    </div>
                    <div class="header-actions">
                        <!-- Philippine Time Widget -->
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
                        <div style="font-size: 0.85rem; margin-top: 0.25rem; opacity: 0.9;">Bookings and visit schedules are empty until admin assigns pads to your account.</div>
                    <?php else: ?>
                        <strong><i class="fas fa-circle-info" style="margin-right: 6px;"></i>Scoped bookings view.</strong>
                        <div style="font-size: 0.85rem; margin-top: 0.25rem; opacity: 0.9;">Only bookings and visits from your <?= (int)$assignedPadCount ?> assigned pad<?= (int)$assignedPadCount !== 1 ? 's' : '' ?> are shown here.</div>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
            
            <div class="container">
                <div class="content-card">
                    <?php if (session()->getFlashdata('success')): ?>
                        <div class="alert-box alert-success">
                            <i class="fas fa-check-circle"></i>
                            <div>
                                <p class="font-bold">Success!</p>
                                <p><?= session()->getFlashdata('success') ?></p>
                            </div>
                        </div>
                    <?php endif; ?>

                    <?php if (session()->getFlashdata('error')): ?>
                        <div class="alert-box alert-error">
                            <i class="fas fa-exclamation-circle"></i>
                            <div>
                                <p class="font-bold">Error</p>
                                <p><?= session()->getFlashdata('error') ?></p>
                            </div>
                        </div>
                    <?php endif; ?>

                    <!-- Tabs Navigation -->
                    <div class="tabs-nav">
                        <?php
                            $bookingsBadgeCount = (int) ($pendingCount ?? 0);
                            $visitsBadgeCount = (int) ($pendingVisitsCount ?? 0);
                        ?>
                        <button class="tab-btn active" data-tab-btn="bookings" onclick="switchStaffTab('bookings')">
                            <i class="fas fa-calendar-check"></i> Bookings
                            <span class="tab-badge <?= $bookingsBadgeCount > 0 ? 'is-alert' : '' ?>"><?= $bookingsBadgeCount ?></span>
                        </button>
                        <button class="tab-btn" data-tab-btn="visits" onclick="switchStaffTab('visits')">
                            <i class="fas fa-calendar-alt"></i> Visit Schedules
                            <span class="tab-badge <?= $visitsBadgeCount > 0 ? 'is-alert' : '' ?>"><?= $visitsBadgeCount ?></span>
                        </button>
                    </div>

                    <!-- Bookings Tab Content -->
                    <div id="bookingsTab" class="tab-content-section">

                    <?php if (empty($bookings)): ?>
                        <!-- Show empty state when no data -->
                        <div class="empty-state">
                            <i class="fas fa-calendar-times"></i>
                            <h3>No Bookings Yet</h3>
                            <p>There are no booking requests at this time.</p>
                        </div>
                    <?php else: ?>
                        <div class="table-container">
                            <table>
                                <thead>
                                    <tr>
                                        <th>Image</th>
                                        <th>Pad Info</th>
                                        <th>Tenant</th>
                                        <th>Rent Duration</th>
                                        <th>Booking Submitted</th>
                                        <th>Status</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($bookings as $booking): ?>
                                        <tr>
                                            <td>
                                                <img src="https://picsum.photos/seed/pad<?= strtolower($booking['pad_id']) ?>/80/60" alt="Pad <?= esc($booking['pad_id']) ?>" class="pad-img">
                                            </td>
                                            <td>
                                                <div style="font-weight: 600; color: var(--dark);">Pad <?= esc($booking['pad_id']) ?></div>
                                            </td>
                                            <td>
                                                <?= esc($booking['tenant_name']) ?>
                                            </td>
                                            <td>
                                                <div style="font-size: 0.85rem; color: #64748b;">
                                                    <?= date('M d', strtotime($booking['rent_start_date'])) ?> - <?= date('M d', strtotime($booking['rent_end_date'])) ?>
                                                </div>
                                            </td>
                                            <td>
                                                <div style="font-size: 0.85rem;"><?= date('M d, Y', strtotime($booking['created_at'])) ?></div>
                                            </td>
                                            <td>
                                                <?php
                                                $statusClass = 'status-pending';
                                                $statusIcon = 'fas fa-clock';
                                                $bookingPaymentMethod = strtolower(trim((string) ($booking['payment_method'] ?? '')));
                                                if ($booking['status'] == 'approved') {
                                                    $statusClass = 'status-approved';
                                                    $statusIcon = 'fas fa-check-circle';
                                                } elseif ($booking['status'] == 'rejected') {
                                                    $statusClass = 'status-rejected';
                                                    $statusIcon = 'fas fa-times-circle';
                                                }
                                                ?>
                                                <span class="status-badge <?= $statusClass ?>">
                                                    <i class="<?= $statusIcon ?>" style="margin-right: 4px;"></i>
                                                    <?= ucfirst($booking['status']) ?>
                                                </span>
                                                <?php if ($booking['status'] === 'approved' && in_array($bookingPaymentMethod, ['cash', 'pay-arrival'], true)): ?>
                                                <span class="status-badge" style="background:#fff7ed;color:#c2410c;margin-top:3px;display:inline-flex;align-items:center;">
                                                    <i class="fas fa-money-bill-wave" style="margin-right:4px;"></i> Awaiting Cash
                                                </span>
                                                <?php endif; ?>
                                                <?php if ($bookingPaymentMethod === 'renewal'): ?>
                                                <span class="status-badge" style="background:#f3e8ff;color:#7c3aed;margin-top:3px;display:inline-flex;align-items:center;">
                                                    <i class="fas fa-redo" style="margin-right:4px;"></i> Renewal
                                                </span>
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <button onclick="viewBookingDetails(<?= $booking['id'] ?>, '<?= esc($booking['tenant_email']) ?>', '<?= esc($booking['tenant_phone']) ?>', '<?= esc($booking['tenant_name']) ?>', 'Pad <?= esc($booking['pad_id']) ?>', '<?= $booking['rent_start_date'] ?>', '<?= $booking['rent_end_date'] ?>', '<?= esc($booking['payment_method'] ?? 'N/A') ?>', '<?= $booking['monthly_rent'] ?? 0 ?>', '<?= $booking['deposit_amount'] ?? 0 ?>', '<?= esc($booking['payment_receipt'] ?? '') ?>', '<?= esc($booking['status']) ?>', '<?= $booking['amount_paid'] ?? 0 ?>')" 
                                                        class="btn-action">
                                                    <i class="fas fa-cog"></i> Manage
                                                </button>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php endif; ?>
                    </div>
                    <!-- End Bookings Tab -->

                    <!-- Visit Schedules Tab Content -->
                    <div id="visitsTab" class="tab-content-section hidden">
                        <?php if (empty($visits)): ?>
                            <!-- Show empty state when no data -->
                            <div class="empty-state">
                                <i class="fas fa-calendar-times"></i>
                                <h3>No Active Visit Schedules Yet</h3>
                                <p>Completed visit schedules are moved to the Completed Visits tab.</p>
                            </div>
                        <?php else: ?>
                            <div class="table-container">
                                <table>
                                    <thead>
                                        <tr>
                                            <th>Tenant</th>
                                            <th>Property</th>
                                            <th>Visit Date</th>
                                            <th>Visit Time</th>
                                            <th>Requested</th>
                                            <th>Status</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($visits as $visit): ?>
                                            <tr>
                                                <td>
                                                    <div class="tenant-info">
                                                        <strong><?= esc($visit['tenant_name']) ?></strong>
                                                        <span><?= esc($visit['tenant_email']) ?></span>
                                                        <span><?= esc($visit['tenant_phone']) ?></span>
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="pad-info">
                                                        <strong>Pad <?= esc($visit['pad_id']) ?></strong>
                                                    </div>
                                                </td>
                                                <td><?= date('M d, Y', strtotime($visit['visit_date'])) ?></td>
                                                <td><?= esc($visit['visit_time']) ?></td>
                                                <td><?= date('M d, Y', strtotime($visit['created_at'])) ?></td>
                                                <td>
                                                    <?php 
                                                        $rawStatus = strtolower(trim((string) ($visit['status'] ?? '')));
                                                        $validStatuses = ['pending', 'approved', 'in_progress', 'rejected', 'completed'];
                                                        $normalizedStatus = in_array($rawStatus, $validStatuses, true) ? $rawStatus : 'pending';
                                                        $statusClass = '';
                                                        $statusText = '';
                                                        switch($normalizedStatus) {
                                                            case 'pending':
                                                                $statusClass = 'status-pending';
                                                                $statusText = 'Pending';
                                                                break;
                                                            case 'in_progress':
                                                                $statusClass = 'status-in-progress';
                                                                $statusText = 'In Progress';
                                                                break;
                                                            case 'approved':
                                                                $statusClass = 'status-approved';
                                                                $statusText = 'Approved';
                                                                break;
                                                            case 'rejected':
                                                                $statusClass = 'status-rejected';
                                                                $statusText = 'Rejected';
                                                                break;
                                                            case 'completed':
                                                                $statusClass = 'status-completed';
                                                                $statusText = 'Completed';
                                                                break;
                                                            default:
                                                                $statusClass = 'status-pending';
                                                                $statusText = 'Pending';
                                                        }
                                                    ?>
                                                    <span class="status-badge <?= $statusClass ?>">
                                                        <?= $statusText ?>
                                                    </span>
                                                </td>
                                                <td>
                                                    <div class="action-buttons">
                                                        <button class="btn-action btn-view" 
                                                                type="button"
                                                                onclick="viewVisitDetails(<?= $visit['id'] ?>, '<?= esc($visit['tenant_name'], 'js') ?>', '<?= esc($visit['tenant_email'], 'js') ?>', '<?= esc($visit['tenant_phone'], 'js') ?>', '<?= esc($visit['pad_id'], 'js') ?>', '<?= date('M d, Y', strtotime($visit['visit_date'])) ?>', '<?= esc($visit['visit_time'], 'js') ?>', '<?= esc($visit['message'] ?? '', 'js') ?>', '<?= esc($normalizedStatus, 'js') ?>')"
                                                                title="View Details">
                                                            <i class="fas fa-eye"></i>
                                                        </button>
                                                    </div>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php endif; ?>
                    </div>
                    <!-- End Visit Schedules Tab -->
                </div>
            </div>
        </div>
    </div>

    <!-- ACTION CENTER MODAL (Styled like Dashboard) -->
    <div id="viewModal" class="modal-overlay">
        <div class="modal-box">
            
            <!-- Modal Header -->
            <div class="modal-header">
                <div class="modal-title">
                    <h3>Booking Management</h3>
                    <p>Review details and update status</p>
                </div>
                <button onclick="closeViewModal()" class="btn-close-modal">
                    <i class="fas fa-times"></i>
                </button>
            </div>

            <!-- Modal Body -->
            <div class="modal-body">
                
                <!-- Info Grid -->
                <div class="info-grid">
                    <!-- Tenant Info -->
                    <div class="info-card">
                        <div class="info-icon">
                            <i class="fas fa-user"></i>
                        </div>
                        <div>
                            <div class="info-label">Tenant Information</div>
                            <div class="info-value" id="modal-tenant-name">Loading...</div>
                            <div style="font-size: 0.85rem; color: #64748b; margin-top: 4px;" id="modal-email">...</div>
                            <div style="font-size: 0.85rem; color: #64748b;" id="modal-phone">...</div>
                        </div>
                    </div>

                    <!-- Property Info -->
                    <div class="info-card">
                        <div class="info-icon">
                            <i class="fas fa-home"></i>
                        </div>
                        <div>
                            <div class="info-label">Reserved Unit</div>
                            <div class="info-value" id="modal-pad">Loading...</div>
                            <div style="font-size: 0.85rem; color: #64748b; margin-top: 4px;">
                                <i class="far fa-calendar-alt"></i> <span id="modal-rent-start">...</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Financials -->
                <div class="info-card" style="margin-bottom: 1.5rem; background: linear-gradient(to right, #f8fafc, #fff);">
                    <div class="info-icon" style="background: var(--primary); color: white;">
                        <i class="fas fa-file-invoice-dollar"></i>
                    </div>
                    <div style="flex: 1;">
                        <div style="margin-bottom: 1rem;">
                            <div class="info-label">Payment Method</div>
                            <div class="info-value" id="modal-payment-method">...</div>
                        </div>
                        <!-- E-wallet Payment Details -->
                        <div id="ewalletPaymentDetails" style="border-top: 1px solid #e2e8f0; padding-top: 0.75rem; display: grid; gap: 0.5rem;">
                            <div style="display: flex; justify-content: space-between;">
                                <span style="color: #64748b; font-size: 0.875rem;">Monthly Rent</span>
                                <span style="font-weight: 600; color: var(--dark);" id="modal-amount">₱0.00</span>
                            </div>
                            <div style="display: flex; justify-content: space-between;">
                                <span style="color: #64748b; font-size: 0.875rem;">Security Deposit</span>
                                <span style="font-weight: 600; color: #3b82f6;" id="modal-deposit">₱0.00</span>
                            </div>
                            <div style="display: flex; justify-content: space-between; border-top: 1px solid #cbd5e1; padding-top: 0.5rem; margin-top: 0.25rem;">
                                <span style="font-weight: 700; color: var(--dark);">Total Amount Due</span>
                                <span style="font-size: 1.25rem; font-weight: 700; color: var(--primary);" id="modal-total">₱0.00</span>
                            </div>
                            <!-- Amount Paid -->
                            <div style="display: flex; justify-content: space-between; background-color: #f0fdf4; padding: 0.5rem; border-radius: 0.375rem; margin-top: 0.75rem;">
                                <span style="font-weight: 600; color: #374151; font-size: 0.875rem;">Amount Paid</span>
                                <span style="font-weight: 700; color: #16a34a; font-size: 1.125rem;" id="modal-amount-paid">₱0.00</span>
                            </div>
                            <!-- Remaining Balance -->
                            <div id="remainingBalanceSection" style="display: none; justify-content: space-between; background-color: #fff7ed; padding: 0.5rem; border-radius: 0.375rem; margin-top: 0.5rem;">
                                <span style="font-weight: 600; color: #374151; font-size: 0.875rem;">Remaining Balance</span>
                                <span style="font-weight: 700; color: #ea580c; font-size: 1.125rem;" id="modal-remaining-balance">₱0.00</span>
                            </div>
                        </div>
                        <!-- Cash Payment Details -->
                        <div id="payArrivalPaymentDetails" style="border-top: 1px solid #e2e8f0; padding-top: 0.75rem; display: none; gap: 0.5rem;">
                            <div style="display: flex; justify-content: space-between;">
                                <span style="color: #64748b; font-size: 0.875rem;">Pad Rate</span>
                                <span style="font-weight: 600; color: var(--dark);" id="modal-cash-pad-rate">₱0.00</span>
                            </div>
                            <div style="display: flex; justify-content: space-between;">
                                <span style="color: #64748b; font-size: 0.875rem;">Security Deposit</span>
                                <span style="font-weight: 600; color: #3b82f6;" id="modal-cash-deposit">₱0.00</span>
                            </div>
                            <div style="display: flex; justify-content: space-between; border-top: 1px solid #cbd5e1; padding-top: 0.5rem; margin-top: 0.25rem;">
                                <span style="font-weight: 700; color: var(--dark);">Amount to Pay</span>
                                <span style="font-size: 1.5rem; font-weight: 700; color: var(--primary);" id="modal-amount-to-pay">₱0.00</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Cash Payment Notice -->
                <div id="payOnArrivalNotice" style="display: none; background: #fef2f2; border-left: 4px solid #ef4444; padding: 1rem; border-radius: 8px; margin-bottom: 1.5rem;">
                    <div style="display: flex; align-items: start; gap: 0.75rem;">
                        <i class="fas fa-exclamation-circle" style="color: #dc2626; margin-top: 2px; font-size: 1.125rem;"></i>
                        <div>
                            <h5 style="font-weight: 600; color: #991b1b; margin-bottom: 0.5rem;">Cash Payment Required</h5>
                            <p style="font-size: 0.875rem; color: #b91c1c; margin-bottom: 0.5rem;">Pay on Arrival bookings are <strong>automatically approved on submission</strong>. The tenant must pay cash on the exact move-in date, otherwise the booking is <strong>automatically rejected</strong>.</p>
                            <p style="font-size: 0.75rem; color: #dc2626;"><i class="fas fa-clock" style="margin-right: 4px;"></i> Use the Mark as Paid action below once the tenant has paid cash.</p>
                        </div>
                    </div>
                </div>

                <!-- Receipt Section -->
                <div id="receiptSection" class="receipt-preview">
                    <h5 style="font-weight: 600; margin-bottom: 10px; color: var(--primary);"><i class="fas fa-paperclip"></i> Proof of Payment</h5>
                    <img id="modalReceipt" src="" alt="Payment Receipt" />
                    <div style="margin-top: 8px; font-size: 0.8rem; color: #64748b;">Click to view full size</div>
                </div>
            </div>

            <!-- Modal Footer -->
            <div class="modal-footer">
                <button onclick="closeViewModal()" class="btn-modal btn-cancel">
                    Close
                </button>
                
                <div class="flex gap-3" id="actionButtons">
                    <button id="btnReject" onclick="confirmReject()" class="btn-modal btn-reject">
                        <i class="fas fa-times"></i> Reject
                    </button>
                    <button id="btnApprove" onclick="confirmApprove()" class="btn-modal btn-approve">
                        <i class="fas fa-check"></i> Approve Booking
                    </button>
                    <button id="btnMarkPaid" onclick="confirmMarkPaid()" class="btn-modal btn-approve" style="display: none; background: #16a34a;">
                        <i class="fas fa-money-bill-wave"></i> Mark as Paid
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- VISIT DETAILS MODAL -->
    <div id="viewVisitModal" class="modal-overlay">
        <div class="modal-box">
            
            <!-- Modal Header -->
            <div class="modal-header">
                <div class="modal-title">
                    <h3>Visit Schedule Details</h3>
                    <p>Property viewing request information</p>
                </div>
                <button onclick="closeViewVisitModal()" class="btn-close-modal">
                    <i class="fas fa-times"></i>
                </button>
            </div>

            <!-- Modal Body -->
            <div class="modal-body">
                <!-- Status Badge -->
                <div style="text-align: center; margin-bottom: 20px;">
                    <span id="visit-status-badge" class="status-badge status-pending">Pending</span>
                </div>

                <div class="info-grid">
                    <!-- Tenant Info -->
                    <div class="info-card">
                        <div class="info-icon">
                            <i class="fas fa-user"></i>
                        </div>
                        <div>
                            <div class="info-label">Tenant Information</div>
                            <div class="info-value" id="visit-tenant-name">Loading...</div>
                            <div style="font-size: 0.85rem; color: #64748b; margin-top: 4px;" id="visit-email">...</div>
                            <div style="font-size: 0.85rem; color: #64748b;" id="visit-phone">...</div>
                        </div>
                    </div>

                    <!-- Property Info -->
                    <div class="info-card">
                        <div class="info-icon">
                            <i class="fas fa-home"></i>
                        </div>
                        <div>
                            <div class="info-label">Property</div>
                            <div class="info-value" id="visit-pad">Loading...</div>
                        </div>
                    </div>

                    <!-- Visit Date -->
                    <div class="info-card">
                        <div class="info-icon">
                            <i class="fas fa-calendar"></i>
                        </div>
                        <div>
                            <div class="info-label">Visit Date</div>
                            <div class="info-value" id="visit-date">Loading...</div>
                        </div>
                    </div>

                    <!-- Visit Time -->
                    <div class="info-card">
                        <div class="info-icon">
                            <i class="fas fa-clock"></i>
                        </div>
                        <div>
                            <div class="info-label">Visit Time</div>
                            <div class="info-value" id="visit-time">Loading...</div>
                        </div>
                    </div>
                </div>

                <!-- Message Section -->
                <div class="info-section">
                    <div class="info-section-title">
                        <i class="fas fa-comment"></i> Additional Message
                    </div>
                    <p id="visit-message" style="color: #64748b; line-height: 1.6;">Loading...</p>
                </div>

                <!-- Action Buttons -->
                <div class="modal-actions">
                    <button id="approveVisitBtn" onclick="updateVisitStatus('approved')" class="btn-modal btn-approve">
                        <i class="fas fa-check"></i> Approve
                    </button>
                    <button id="rejectVisitBtn" onclick="updateVisitStatus('rejected')" class="btn-modal btn-reject">
                        <i class="fas fa-times"></i> Reject
                    </button>
                    <button id="progressVisitBtn" onclick="updateVisitStatus('in_progress')" class="btn-modal btn-approve" style="display:none;">
                        <i class="fas fa-spinner"></i> Set In Progress
                    </button>
                    <button id="completeVisitBtn" onclick="completeVisit()" class="btn-modal btn-approve" style="display:none;">
                        <i class="fas fa-check-double"></i> Mark Completed
                    </button>
                </div>
            </div>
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

        // --- PROFILE DROPDOWN LOGIC (From Dashboard) ---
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
        
        function handleLogout() {
            window.location.href = 'login.html';
        }

        // --- PHILIPPINE TIME LOGIC ---
        function updatePhilippineTime() {
            const now = new Date();
            const phTime = new Date(now.toLocaleString('en-US', { timeZone: 'Asia/Manila' }));

            const timeString = phTime.toLocaleTimeString('en-US', {
                hour: '2-digit',
                minute: '2-digit',
                second: '2-digit',
                hour12: true,
            });

            const dateString = phTime.toLocaleDateString('en-US', {
                month: 'short',
                day: 'numeric',
                year: 'numeric',
            });

            document.getElementById('ph-time').textContent = timeString;
            document.getElementById('ph-date').textContent = dateString;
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

        // --- TAB SWITCHING LOGIC ---
        function switchStaffTab(tabName) {
            const tabMap = {
                bookings: 'bookingsTab',
                visits: 'visitsTab',
            };

            const selectedTab = tabMap[tabName] ? tabName : 'bookings';

            Object.values(tabMap).forEach((tabId) => {
                const tabElement = document.getElementById(tabId);
                if (tabElement) {
                    tabElement.classList.add('hidden');
                }
            });

            document.querySelectorAll('.tab-btn').forEach((btn) => {
                btn.classList.remove('active');
            });

            const selectedTabElement = document.getElementById(tabMap[selectedTab]);
            if (selectedTabElement) {
                selectedTabElement.classList.remove('hidden');
            }

            const selectedButton = document.querySelector(`.tab-btn[data-tab-btn="${selectedTab}"]`);
            if (selectedButton) {
                selectedButton.classList.add('active');
            }
        }

        const initialStaffTab = new URLSearchParams(window.location.search).get('tab');
        if (initialStaffTab && ['bookings', 'visits'].includes(initialStaffTab)) {
            switchStaffTab(initialStaffTab);
        }

        // --- BOOKING MANAGEMENT LOGIC ---
        let currentBookingId = null;
        let currentBookingStatus = null;
        let currentBookingTenantName = '';

        // Format date function for consistent date display
        const formatDate = (dateStr) => {
            const date = new Date(dateStr);
            return date.toLocaleDateString('en-US', { year: 'numeric', month: 'short', day: '2-digit' });
        };

        function viewBookingDetails(id, email, phone, tenantName, pad, rentStart, rentEnd, paymentMethod, monthlyRent, deposit, receipt, status, amountPaid) {
            currentBookingId = id;
            currentBookingStatus = status;
            currentBookingTenantName = tenantName;

            // Populate Text Fields
            document.getElementById('modal-tenant-name').textContent = tenantName;
            document.getElementById('modal-email').textContent = email;
            document.getElementById('modal-phone').textContent = phone;
            document.getElementById('modal-pad').textContent = pad;
            document.getElementById('modal-rent-start').textContent = formatDate(rentStart) + ' to ' + formatDate(rentEnd);

            // Format Payment Method
            let displayPaymentMethod = 'N/A';
            if (paymentMethod) {
                const pm = paymentMethod.toLowerCase();
                if (pm.includes('gcash')) {
                    displayPaymentMethod = 'GCash';
                } else if (pm.includes('paymaya')) {
                    displayPaymentMethod = 'PayMaya';
                } else if (pm.includes('arrival') || pm === 'cash') {
                    displayPaymentMethod = 'Cash';
                } else {
                    displayPaymentMethod = paymentMethod.charAt(0).toUpperCase() + paymentMethod.slice(1);
                }
            }
            document.getElementById('modal-payment-method').textContent = displayPaymentMethod;

            // Check if cash payment
            const paymentMethodValue = paymentMethod ? paymentMethod.toLowerCase() : '';
            const isPayOnArrival = paymentMethodValue.includes('arrival') || paymentMethodValue === 'cash';
            const isRenewalPayment = paymentMethodValue.includes('renewal');
            const ewalletDetails = document.getElementById('ewalletPaymentDetails');
            const payArrivalDetails = document.getElementById('payArrivalPaymentDetails');
            const payOnArrivalNotice = document.getElementById('payOnArrivalNotice');
            
            if (isPayOnArrival) {
                // For cash payment: Show only Amount to Pay
                ewalletDetails.style.display = 'none';
                payArrivalDetails.style.display = 'block';
                payOnArrivalNotice.style.display = 'block';
                
                // Calculate total (monthly rent + deposit) for Amount to Pay
                const rentValue = parseFloat(monthlyRent) || 0;
                const depositValue = parseFloat(deposit) || 0;
                const totalToPay = rentValue + depositValue;
                document.getElementById('modal-cash-pad-rate').textContent = '₱' + rentValue.toFixed(2);
                document.getElementById('modal-cash-deposit').textContent = '₱' + depositValue.toFixed(2);
                document.getElementById('modal-amount-to-pay').textContent = '₱' + totalToPay.toFixed(2);
            } else {
                // For E-wallet: Show breakdown
                ewalletDetails.style.display = 'grid';
                payArrivalDetails.style.display = 'none';
                payOnArrivalNotice.style.display = 'none';
                
                // Parse and format amounts
                const rentValue = parseFloat(monthlyRent) || 0;
                const depositValue = parseFloat(deposit) || 0;
                let rentDueNow = rentValue;
                let depositDueNow = depositValue;

                if (isRenewalPayment) {
                    const renewalStart = new Date(rentStart + 'T00:00:00');
                    const today = new Date();
                    today.setHours(0, 0, 0, 0);

                    // Renewal request is a contract extension; no upfront charge before start date.
                    if (!Number.isNaN(renewalStart.getTime()) && renewalStart > today) {
                        rentDueNow = 0;
                        depositDueNow = 0;
                    }
                }

                const totalValue = rentDueNow + depositDueNow;
                
                document.getElementById('modal-amount').textContent = '₱' + rentDueNow.toFixed(2);
                document.getElementById('modal-deposit').textContent = '₱' + depositDueNow.toFixed(2);
                document.getElementById('modal-total').textContent = '₱' + totalValue.toFixed(2);
                
                // Calculate and display amount paid and remaining balance
                const paidValue = parseFloat(amountPaid) || 0;
                const remainingValue = Math.max(0, totalValue - paidValue);
                
                document.getElementById('modal-amount-paid').textContent = '₱' + paidValue.toFixed(2);
                document.getElementById('modal-remaining-balance').textContent = '₱' + remainingValue.toFixed(2);
                
                // Show/hide remaining balance section
                const remainingBalanceSection = document.getElementById('remainingBalanceSection');
                if (remainingValue > 0) {
                    remainingBalanceSection.style.display = 'flex';
                } else {
                    remainingBalanceSection.style.display = 'none';
                }
            }
            
            // Handle Receipt Image
            const receiptSection = document.getElementById('receiptSection');
            const receiptImg = document.getElementById('modalReceipt');
            
            if (receipt && receipt !== '' && receipt !== 'N/A') {
                const parts = String(receipt).split(/[\\/]/);
                const filename = parts[parts.length - 1];
                receiptImg.src = '<?= base_url('staff/receipts/') ?>' + encodeURIComponent(filename);
                receiptSection.style.display = 'block';
            } else {
                receiptSection.style.display = 'none';
            }

            // Handle Status Logic (Hide/show actions based on booking and payment state)
            const actionButtons = document.getElementById('actionButtons');
            const approveButton = document.getElementById('btnApprove');
            const rejectButton = document.getElementById('btnReject');
            const markPaidButton = document.getElementById('btnMarkPaid');
            const isEWallet = paymentMethodValue.includes('gcash') || paymentMethodValue.includes('paymaya');
            const isRenewal = paymentMethodValue.includes('renewal');
            const isAdminOnly = isEWallet || isRenewal;

            const upsertStaffNotice = (noticeHtml) => {
                let existingNotice = document.getElementById('staffNotice');
                if (!existingNotice) {
                    const modalBody = document.querySelector('#viewModal .modal-body');
                    const noticeDiv = document.createElement('div');
                    noticeDiv.id = 'staffNotice';
                    noticeDiv.innerHTML = noticeHtml;
                    modalBody.appendChild(noticeDiv);
                    return;
                }

                existingNotice.innerHTML = noticeHtml;
            };

            const removeStaffNotice = () => {
                const existingNotice = document.getElementById('staffNotice');
                if (existingNotice) {
                    existingNotice.remove();
                }
            };

            if (status === 'approved') {
                if (isPayOnArrival) {
                    actionButtons.style.display = 'flex';
                    approveButton.style.display = 'none';
                    rejectButton.style.display = 'none';
                    markPaidButton.style.display = 'inline-flex';

                    upsertStaffNotice(`
                        <div style="background: #ecfdf5; border: 1px solid #10b981; border-radius: 8px; padding: 12px; margin-top: 1rem;">
                            <div style="display: flex; align-items: start; gap: 8px;">
                                <i class="fas fa-info-circle" style="color: #059669; margin-top: 2px;"></i>
                                <div style="font-size: 0.875rem; color: #065f46;">
                                    <strong>Awaiting Cash Collection</strong><br>
                                    This Pay on Arrival booking is already approved. Click <strong>Mark as Paid</strong> once cash is received.
                                </div>
                            </div>
                        </div>
                    `);
                } else {
                    actionButtons.style.display = 'none';
                    approveButton.style.display = 'inline-flex';
                    rejectButton.style.display = 'inline-flex';
                    markPaidButton.style.display = 'none';
                    removeStaffNotice();
                }
            } else if (status === 'rejected') {
                actionButtons.style.display = 'none';
                approveButton.style.display = 'inline-flex';
                rejectButton.style.display = 'inline-flex';
                markPaidButton.style.display = 'none';
                removeStaffNotice();
            } else if (isPayOnArrival) {
                actionButtons.style.display = 'none';
                approveButton.style.display = 'inline-flex';
                rejectButton.style.display = 'inline-flex';
                markPaidButton.style.display = 'none';

                upsertStaffNotice(`
                    <div style="background: #ecfdf5; border: 1px solid #10b981; border-radius: 8px; padding: 12px; margin-top: 1rem;">
                        <div style="display: flex; align-items: start; gap: 8px;">
                            <i class="fas fa-info-circle" style="color: #059669; margin-top: 2px;"></i>
                            <div style="font-size: 0.875rem; color: #065f46;">
                                <strong>Auto-Approved Pay on Arrival</strong><br>
                                No manual approval is needed. Wait for cash collection on move-in date.
                            </div>
                        </div>
                    </div>
                `);
            } else if (isAdminOnly) {
                actionButtons.style.display = 'none';
                approveButton.style.display = 'inline-flex';
                rejectButton.style.display = 'inline-flex';
                markPaidButton.style.display = 'none';

                const requestType = isRenewal ? 'Renewal requests' : 'E-wallet payments (GCash/PayMaya)';
                upsertStaffNotice(`
                    <div style="background: #fef3c7; border: 1px solid #fbbf24; border-radius: 8px; padding: 12px; margin-top: 1rem;">
                        <div style="display: flex; align-items: start; gap: 8px;">
                            <i class="fas fa-info-circle" style="color: #f59e0b; margin-top: 2px;"></i>
                            <div style="font-size: 0.875rem; color: #92400e;">
                                <strong>Admin Approval Required</strong><br>
                                ${requestType} can only be approved or rejected by Admin.
                            </div>
                        </div>
                    </div>
                `);
            } else {
                actionButtons.style.display = 'flex';
                approveButton.style.display = 'inline-flex';
                rejectButton.style.display = 'inline-flex';
                markPaidButton.style.display = 'none';
                removeStaffNotice();
            }
            
            // Show Modal
            const modal = document.getElementById('viewModal');
            modal.classList.add('show');
        }

        function closeViewModal() {
            const modal = document.getElementById('viewModal');
            modal.classList.remove('show');
            
            // Clean up staff notice if it exists
            const existingNotice = document.getElementById('staffNotice');
            if (existingNotice) {
                existingNotice.remove();
            }
        }

        // APPROVE LOGIC
        function confirmApprove() {
            if (typeof Swal === 'undefined') {
                console.error('SweetAlert2 is required for booking actions.');
                return;
            }

            Swal.fire({
                title: 'Approve this booking?',
                text: 'This will confirm the rental.',
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#16a34a',
                cancelButtonColor: '#6b7280',
                confirmButtonText: 'Yes, approve',
                cancelButtonText: 'Cancel',
                reverseButtons: true,
            }).then((result) => {
                if (!result.isConfirmed) {
                    return;
                }

                processBookingAction('approved');
            });
        }

        async function confirmMarkPaid() {
            if (!currentBookingId) {
                if (typeof Swal !== 'undefined') {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Missing booking ID',
                        text: 'Please refresh the page and try again.',
                        confirmButtonColor: '#2563eb'
                    });
                }
                return;
            }

            if (typeof Swal === 'undefined') {
                console.error('SweetAlert2 is required for marking booking payments.');
                return;
            }

            const confirmResult = await Swal.fire({
                title: 'Mark cash payment as received?',
                text: `This records that ${currentBookingTenantName || 'the tenant'} already paid cash for move-in.`,
                icon: 'question',
                input: 'textarea',
                inputLabel: 'Notes (optional)',
                inputPlaceholder: 'e.g., Cash received at gate, exact amount verified',
                showCancelButton: true,
                confirmButtonText: 'Yes, mark paid',
                cancelButtonText: 'Cancel',
                confirmButtonColor: '#16a34a',
                cancelButtonColor: '#6b7280',
                reverseButtons: true,
            });

            if (!confirmResult.isConfirmed) {
                return;
            }

            const noteValue = (confirmResult.value || '').trim();
            const today = new Date();
            const localDate = new Date(today.getTime() - (today.getTimezoneOffset() * 60000)).toISOString().slice(0, 10);
            const payload = {
                booking_id: currentBookingId,
                payment_date: localDate,
                physical_payment_method: 'cash',
                payment_notes: noteValue !== ''
                    ? noteValue
                    : 'Marked as paid from Booking Management (Pay on Arrival).',
                advance_months: 1,
            };

            Swal.fire({
                title: 'Recording payment...',
                allowOutsideClick: false,
                allowEscapeKey: false,
                didOpen: () => {
                    Swal.showLoading();
                }
            });

            try {
                const response = await fetch('<?= base_url('staff/markPaymentPaid') ?>', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify(payload),
                });

                let result = null;
                try {
                    result = await response.json();
                } catch (parseError) {
                    result = null;
                }

                Swal.close();

                if (!response.ok || !result || result.success !== true) {
                    throw new Error(result && result.message ? result.message : 'Unable to record payment right now.');
                }

                await Swal.fire({
                    icon: 'success',
                    title: 'Payment recorded',
                    text: result.message || 'Cash payment has been recorded successfully.',
                    confirmButtonColor: '#16a34a',
                });

                window.location.href = '<?= base_url('staff/bookings') ?>';
            } catch (error) {
                Swal.close();
                await Swal.fire({
                    icon: 'error',
                    title: 'Unable to mark paid',
                    text: error && error.message ? error.message : 'Please try again.',
                    confirmButtonColor: '#2563eb',
                });
            }
        }

        // REJECT LOGIC
        function confirmReject() {
            processBookingAction('rejected');
        }

        // MAIN ACTION PROCESSOR
        function processBookingAction(status) {
            if (!currentBookingId) {
                if (typeof Swal !== 'undefined') {
                    Swal.fire({
                        title: 'Missing booking ID',
                        text: 'Please refresh the page and try again.',
                        icon: 'error',
                        confirmButtonColor: '#2563eb',
                    });
                }
                return;
            }

            const btnId = status === 'approved' ? 'btnApprove' : 'btnReject';
            const otherBtnId = status === 'approved' ? 'btnReject' : 'btnApprove';

            // UI Feedback: Disable buttons and show loading
            const activeBtn = document.getElementById(btnId);
            const inactiveBtn = document.getElementById(otherBtnId);
            const originalContent = activeBtn.innerHTML;

            activeBtn.disabled = true;
            activeBtn.innerHTML = `<span class="loader" style="margin-right:8px;"></span> Processing...`;
            activeBtn.style.opacity = '0.7';
            inactiveBtn.style.display = 'none'; // Hide the other button for cleaner look

            const restoreButtons = () => {
                activeBtn.disabled = false;
                activeBtn.innerHTML = originalContent;
                activeBtn.style.opacity = '1';
                inactiveBtn.style.display = '';
            };

            if (status === 'approved') {
                window.location.href = '<?= site_url('staff/booking/approve/') ?>' + currentBookingId;
                return;
            }

            const submitRejectForm = (rejectionReason) => {
                const form = document.createElement('form');
                form.method = 'POST';
                form.action = '<?= site_url('staff/booking/reject/') ?>' + currentBookingId;

                const csrfInput = document.createElement('input');
                csrfInput.type = 'hidden';
                csrfInput.name = '<?= csrf_token() ?>';
                csrfInput.value = '<?= csrf_hash() ?>';
                form.appendChild(csrfInput);

                const notesInput = document.createElement('input');
                notesInput.type = 'hidden';
                notesInput.name = 'admin_notes';
                notesInput.value = rejectionReason;
                form.appendChild(notesInput);

                document.body.appendChild(form);
                form.submit();
            };

            if (typeof Swal === 'undefined') {
                console.error('SweetAlert2 is required for booking rejection.');
                restoreButtons();
                return;
            }

            Swal.fire({
                title: 'Reject this booking?',
                text: 'This action cannot be undone.',
                icon: 'warning',
                input: 'textarea',
                inputLabel: 'Rejection reason (optional)',
                inputPlaceholder: 'Type rejection reason here...',
                inputAttributes: {
                    'aria-label': 'Rejection reason',
                },
                showCancelButton: true,
                confirmButtonColor: '#dc2626',
                cancelButtonColor: '#6b7280',
                confirmButtonText: 'Yes, reject',
                cancelButtonText: 'Cancel',
                reverseButtons: true,
            }).then((result) => {
                if (!result.isConfirmed) {
                    restoreButtons();
                    return;
                }

                const rejectionReason = (result.value || '').trim();
                submitRejectForm(rejectionReason);
            });
        }

        // Close modal when clicking outside
        document.getElementById('viewModal').addEventListener('click', function(e) {
            if (e.target === this) {
                closeViewModal();
            }
        });

        // --- VISIT SCHEDULE MANAGEMENT LOGIC ---
        let currentVisitId = null;
        let currentVisitStatus = null;

        function viewVisitDetails(id, name, email, phone, pad, visitDate, visitTime, message, status) {
            currentVisitId = id;
            currentVisitStatus = status;

            // Populate modal fields
            document.getElementById('visit-tenant-name').textContent = name;
            document.getElementById('visit-email').textContent = email;
            document.getElementById('visit-phone').textContent = phone;
            document.getElementById('visit-pad').textContent = 'Pad ' + pad;
            document.getElementById('visit-date').textContent = visitDate;
            document.getElementById('visit-time').textContent = visitTime;
            document.getElementById('visit-message').textContent = message || 'No additional message';

            // Update status badge
            const statusBadge = document.getElementById('visit-status-badge');
            statusBadge.className = 'status-badge';
            
            if (status === 'pending') {
                statusBadge.classList.add('status-pending');
                statusBadge.textContent = 'Pending';
            } else if (status === 'in_progress') {
                statusBadge.classList.add('status-in-progress');
                statusBadge.textContent = 'In Progress';
            } else if (status === 'approved') {
                statusBadge.classList.add('status-approved');
                statusBadge.textContent = 'Approved';
            } else if (status === 'rejected') {
                statusBadge.classList.add('status-rejected');
                statusBadge.textContent = 'Rejected';
            } else if (status === 'completed') {
                statusBadge.classList.add('status-completed');
                statusBadge.textContent = 'Completed';
            }

            // Show/hide action buttons based on status
            const approveBtn = document.getElementById('approveVisitBtn');
            const rejectBtn = document.getElementById('rejectVisitBtn');
            const progressBtn = document.getElementById('progressVisitBtn');
            const completeBtn = document.getElementById('completeVisitBtn');
            
            if (status === 'pending') {
                approveBtn.style.display = 'inline-flex';
                rejectBtn.style.display = 'inline-flex';
                progressBtn.style.display = 'none';
                completeBtn.style.display = 'none';
            } else if (status === 'approved') {
                approveBtn.style.display = 'none';
                rejectBtn.style.display = 'none';
                progressBtn.style.display = 'inline-flex';
                completeBtn.style.display = 'none';
            } else if (status === 'in_progress') {
                approveBtn.style.display = 'none';
                rejectBtn.style.display = 'none';
                progressBtn.style.display = 'none';
                completeBtn.style.display = 'inline-flex';
            } else {
                approveBtn.style.display = 'none';
                rejectBtn.style.display = 'none';
                progressBtn.style.display = 'none';
                completeBtn.style.display = 'none';
            }

            // Show modal
            const visitModal = document.getElementById('viewVisitModal');
            if (visitModal) {
                visitModal.classList.add('show');
                visitModal.style.display = 'flex';
            }
        }

        function closeViewVisitModal() {
            const visitModal = document.getElementById('viewVisitModal');
            if (visitModal) {
                visitModal.classList.remove('show');
                visitModal.style.display = 'none';
            }
        }

        async function updateVisitStatus(status) {
            if (!currentVisitId) return;

            const isDecisionAction = status === 'approved' || status === 'rejected';
            const isProgressAction = status === 'in_progress';

            if (isDecisionAction && currentVisitStatus !== 'pending') {
                Swal.fire({
                    icon: 'warning',
                    title: 'Action Not Allowed',
                    text: 'Only pending visit schedules can be approved or rejected.',
                    confirmButtonColor: '#003A6B'
                });
                return;
            }

            if (isProgressAction && currentVisitStatus !== 'approved') {
                Swal.fire({
                    icon: 'warning',
                    title: 'Action Not Allowed',
                    text: 'Only approved visit schedules can be set to in progress.',
                    confirmButtonColor: '#003A6B'
                });
                return;
            }

            let notes = '';
            if (status === 'rejected') {
                const reasonResult = await Swal.fire({
                    title: 'Rejection Reason',
                    input: 'textarea',
                    inputLabel: 'Please provide a reason for rejection',
                    inputPlaceholder: 'Type the rejection reason here...',
                    inputAttributes: {
                        'aria-label': 'Rejection reason'
                    },
                    showCancelButton: true,
                    confirmButtonText: 'Continue',
                    cancelButtonText: 'Cancel',
                    confirmButtonColor: '#003A6B',
                    cancelButtonColor: '#64748b',
                    inputValidator: (value) => {
                        if (!value || !value.trim()) {
                            return 'Rejection reason is required.';
                        }
                        return null;
                    }
                });

                if (!reasonResult.isConfirmed) {
                    return;
                }

                notes = reasonResult.value.trim();
            }

            let actionText = 'update this visit request';
            let confirmButtonText = 'Yes, continue';
            let confirmButtonColor = '#10b981';

            if (status === 'approved') {
                actionText = 'approve this visit request';
                confirmButtonText = 'Yes, approve';
                confirmButtonColor = '#10b981';
            } else if (status === 'in_progress') {
                actionText = 'set this visit as in progress';
                confirmButtonText = 'Yes, set in progress';
                confirmButtonColor = '#2563eb';
            } else if (status === 'rejected') {
                actionText = 'reject this visit request';
                confirmButtonText = 'Yes, reject';
                confirmButtonColor = '#ef4444';
            }

            const confirmResult = await Swal.fire({
                icon: 'question',
                title: 'Confirm Action',
                text: `Are you sure you want to ${actionText}?`,
                showCancelButton: true,
                confirmButtonText: confirmButtonText,
                cancelButtonText: 'Cancel',
                confirmButtonColor: confirmButtonColor,
                cancelButtonColor: '#64748b'
            });

            if (!confirmResult.isConfirmed) {
                return;
            }

            // Submit form to update status
            const form = document.createElement('form');
            form.method = 'POST';
            form.action = '<?= base_url('staff/visits/update-status/') ?>' + currentVisitId;
            
            const statusInput = document.createElement('input');
            statusInput.type = 'hidden';
            statusInput.name = 'status';
            statusInput.value = status;
            form.appendChild(statusInput);
            
            if (notes) {
                const notesInput = document.createElement('input');
                notesInput.type = 'hidden';
                notesInput.name = 'notes';
                notesInput.value = notes;
                form.appendChild(notesInput);
            }
            
            document.body.appendChild(form);
            form.submit();
        }

        async function completeVisit() {
            if (!currentVisitId) return;

            if (currentVisitStatus !== 'in_progress') {
                Swal.fire({
                    icon: 'warning',
                    title: 'Action Not Allowed',
                    text: 'Only in-progress visit schedules can be marked as completed.',
                    confirmButtonColor: '#003A6B'
                });
                return;
            }

            const confirmResult = await Swal.fire({
                icon: 'question',
                title: 'Mark Visit as Completed',
                text: 'Are you sure you want to mark this visit schedule as completed?',
                showCancelButton: true,
                confirmButtonText: 'Yes, mark completed',
                cancelButtonText: 'Cancel',
                confirmButtonColor: '#10b981',
                cancelButtonColor: '#64748b'
            });

            if (!confirmResult.isConfirmed) {
                return;
            }

            const form = document.createElement('form');
            form.method = 'POST';
            form.action = '<?= base_url('staff/visits/complete/') ?>' + currentVisitId;

            document.body.appendChild(form);
            form.submit();
        }

        // Close visit modal when clicking outside
        const viewVisitModal = document.getElementById('viewVisitModal');
        if (viewVisitModal) {
            viewVisitModal.addEventListener('click', function(e) {
                if (e.target === this) {
                    closeViewVisitModal();
                }
            });
        }
    </script>
</body>
</html>