<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pads - Pad Rental Management</title>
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
            border: 1px solid #e2e8f0;
        }
        
        .table-header {
            padding: 1.5rem 2rem;
            border-bottom: 1px solid #f1f5f9;
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: linear-gradient(180deg, #ffffff 0%, #fbfdff 100%);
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

        .table-scroll {
            overflow-x: auto;
            -ms-overflow-style: thin;
            scrollbar-width: thin;
            scrollbar-color: #bfd5e6 transparent;
        }

        .table-scroll::-webkit-scrollbar {
            height: 8px;
        }

        .table-scroll::-webkit-scrollbar-track {
            background: transparent;
        }

        .table-scroll::-webkit-scrollbar-thumb {
            background: #bfd5e6;
            border-radius: 999px;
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
            min-width: 980px;
        }
        
        .data-table th {
            padding: 0.95rem 1.1rem;
            text-align: left;
            font-weight: 600;
            color: #475569;
            background-color: #f8fafc;
            border-bottom: 1px solid #e2e8f0;
            font-size: 0.78rem;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            white-space: nowrap;
        }
        
        .data-table td {
            padding: 0.95rem 1.1rem;
            border-bottom: 1px solid #f1f5f9;
            color: #334155;
            vertical-align: middle;
        }

        .data-table tbody tr {
            transition: background-color 0.2s ease;
        }

        .data-table tbody tr:nth-child(even) td {
            background: #fcfdff;
        }
        
        .data-table tr:last-child td {
            border-bottom: none;
        }
        
        .data-table tr:hover td {
            background-color: #f0f7fd;
        }

        .col-image {
            width: 110px;
        }

        .col-action {
            width: 110px;
            text-align: center;
        }

        .pad-thumb {
            width: 64px;
            height: 48px;
            object-fit: cover;
            border-radius: 10px;
            border: 1px solid #dbe5ef;
            box-shadow: 0 4px 10px rgba(15, 23, 42, 0.08);
            background: #f8fafc;
            display: block;
        }

        .pad-name-cell {
            min-width: 160px;
        }

        .pad-name-cell strong {
            display: block;
            color: #0f172a;
            font-size: 0.95rem;
        }

        .pad-code {
            display: inline-block;
            margin-top: 2px;
            color: #64748b;
            font-size: 0.75rem;
            font-weight: 600;
        }

        .metric-cell {
            text-align: center;
            font-weight: 600;
            color: #1f3556;
            white-space: nowrap;
        }

        .capacity-cell {
            color: #334155;
            font-size: 0.9rem;
        }

        .rate-cell {
            font-weight: 700;
            color: #0b3058;
            white-space: nowrap;
        }
        
        .status {
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 0.82rem;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            border: 1px solid transparent;
            letter-spacing: 0.01em;
        }

        .status::before {
            content: '';
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: currentColor;
            opacity: 0.95;
        }
        
        .status.available {
            background-color: rgba(16, 185, 129, 0.12);
            color: #059669;
            border-color: rgba(5, 150, 105, 0.24);
        }
        
        .status.occupied {
            background-color: rgba(239, 68, 68, 0.12);
            color: #dc2626;
            border-color: rgba(220, 38, 38, 0.24);
        }
        
        .status.maintenance {
            background-color: rgba(245, 158, 11, 0.12);
            color: #d97706;
            border-color: rgba(217, 119, 6, 0.22);
        }
        
        .action-buttons {
            display: flex;
            gap: 8px;
            justify-content: center;
        }

        .action-btn.small {
            min-width: 68px;
            padding: 7px 14px;
            font-size: 0.8rem;
            border-radius: 999px;
            box-shadow: 0 4px 10px rgba(0, 58, 107, 0.2);
        }

        .table-empty-row {
            padding: 1.25rem !important;
            text-align: center;
            color: #64748b;
            font-weight: 500;
            background: #ffffff !important;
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
            max-width: 900px;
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
        
        /* Pad Details Modal - Redesigned landscape layout */
        .pad-details-modal-content {
            width: min(1180px, 96vw);
            max-width: 1180px;
            border: 1px solid #dbe5f1;
            background: linear-gradient(180deg, #ffffff 0%, #f8fbff 100%);
        }

        .pad-details-modal-header {
            padding: 1rem 1.5rem;
            background: linear-gradient(135deg, #f8fbff 0%, #eef6fd 100%);
            border-bottom: 1px solid #dbe5f1;
        }

        .pad-details-modal-subtitle {
            font-size: 0.82rem;
            color: #64748b;
            margin-top: 0.2rem;
            font-weight: 500;
        }

        .pad-details-modal-body {
            padding: 1.1rem 1.3rem 1.25rem;
        }

        .pad-details-layout {
            display: grid;
            grid-template-columns: minmax(360px, 42%) minmax(0, 1fr);
            gap: 1rem;
            align-items: start;
        }

        .pad-details-left,
        .pad-details-right {
            display: flex;
            flex-direction: column;
            gap: 0.9rem;
            min-width: 0;
        }

        .pad-details-image-wrap {
            border-radius: 14px;
            overflow: hidden;
            border: 1px solid #dbe5f1;
            background: #e2e8f0;
            box-shadow: 0 10px 25px rgba(15, 23, 42, 0.12);
        }

        .pad-details-image {
            width: 100%;
            height: 320px;
            object-fit: cover;
            display: block;
        }

        .pad-details-card {
            background: #ffffff;
            border: 1px solid #dbe5f1;
            border-radius: 14px;
            padding: 0.9rem 1rem;
            box-shadow: 0 6px 18px rgba(15, 23, 42, 0.06);
        }

        .pad-details-summary-card {
            background: linear-gradient(135deg, #ffffff 0%, #f1f7fd 100%);
        }

        .pad-details-name {
            font-size: 1.55rem;
            line-height: 1.15;
            color: #0f172a;
            margin-bottom: 0.35rem;
        }

        .pad-details-location {
            font-size: 0.92rem;
            color: #475569;
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 0.75rem;
        }

        .pad-details-rate {
            font-size: 1.4rem;
            font-weight: 700;
            color: var(--primary);
            margin-bottom: 0.75rem;
        }

        .pad-details-status-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 0.75rem;
            padding-top: 0.6rem;
            border-top: 1px dashed #cbd5e1;
        }

        .pad-details-status-label {
            font-size: 0.82rem;
            font-weight: 700;
            letter-spacing: 0.04em;
            text-transform: uppercase;
            color: #64748b;
        }

        .pad-details-status-row .status {
            font-size: 0.78rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            padding: 6px 12px;
        }

        .pad-details-card-title {
            font-size: 0.98rem;
            font-weight: 700;
            color: #0f172a;
            margin-bottom: 0.7rem;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .pad-details-metrics {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 0.65rem;
        }

        .pad-details-metric {
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            padding: 0.65rem 0.7rem;
            background: #f8fafc;
        }

        .pad-details-metric-label {
            display: block;
            font-size: 0.74rem;
            color: #64748b;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            font-weight: 700;
            margin-bottom: 0.2rem;
        }

        .pad-details-metric-value {
            font-size: 1rem;
            color: #0f172a;
            font-weight: 700;
        }

        .pad-details-feature-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 0.55rem 0.75rem;
        }

        .pad-details-feature-item {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 0.5rem;
            border-bottom: 1px dashed #e2e8f0;
            padding-bottom: 0.45rem;
        }

        .pad-details-feature-item:last-child,
        .pad-details-feature-item:nth-last-child(2) {
            border-bottom: none;
            padding-bottom: 0;
        }

        .pad-details-feature-label {
            font-size: 0.84rem;
            color: #475569;
            font-weight: 600;
        }

        .pad-details-feature-value {
            font-size: 0.9rem;
            color: #0f172a;
            font-weight: 700;
            text-align: right;
        }

        .pad-details-description-text {
            font-size: 0.92rem;
            color: #475569;
            line-height: 1.6;
            min-height: 88px;
        }

        .pad-history-card #detail-price-history-container {
            min-height: 100px;
        }
        
        /* Responsive Design */
        @media (max-width: 1024px) {
            .sidebar {
                width: 240px;
            }
            
            .search-box input {
                width: 200px;
            }

            .pad-details-layout {
                grid-template-columns: 1fr;
            }

            .pad-details-right {
                display: grid;
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .pad-details-summary-card,
            .pad-history-card {
                grid-column: 1 / -1;
            }

            .pad-details-image {
                height: 270px;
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
            
            .data-table th, .data-table td {
                padding: 0.8rem 1rem;
            }

            .table-header {
                padding: 1rem;
                align-items: flex-start;
                flex-direction: column;
                gap: 0.75rem;
            }
            
            .form-row {
                flex-direction: column;
            }
            
            .search-box input {
                width: 100%;
            }
            
            .table-actions {
                flex-direction: column;
                width: 100%;
            }
            
            .action-buttons {
                flex-direction: column;
            }

            .table-scroll {
                width: calc(100vw - 2rem);
            }

            .pad-details-modal-content {
                width: 96vw;
                max-height: 92vh;
            }

            .pad-details-modal-header {
                padding: 0.95rem 1rem;
            }

            .pad-details-modal-body {
                padding: 0.9rem;
            }

            .pad-details-right {
                display: flex;
                flex-direction: column;
            }

            .pad-details-image {
                height: 220px;
            }

            .pad-details-feature-grid {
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
            
            .data-table th, .data-table td {
                padding: 0.6rem 0.8rem;
                font-size: 0.9rem;
            }

            .pad-details-name {
                font-size: 1.3rem;
            }

            .pad-details-rate {
                font-size: 1.15rem;
            }

            .pad-details-metrics {
                grid-template-columns: 1fr;
            }

            .pad-details-status-row {
                flex-direction: column;
                align-items: flex-start;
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
                    <a href="<?= base_url('staff/pads') ?>" class="active">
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
                    <div>
                        <div class="header-title">Pads Management</div>
                        <div class="header-subtitle">Manage unit inventory, availability, and pad details</div>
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
                        <div style="font-size: 0.85rem; margin-top: 0.25rem; opacity: 0.9;">Contact admin to assign pads to your caretaker account.</div>
                    <?php else: ?>
                        <strong><i class="fas fa-circle-info" style="margin-right: 6px;"></i>Showing assigned pads only.</strong>
                        <div style="font-size: 0.85rem; margin-top: 0.25rem; opacity: 0.9;">You can view and manage <?= (int)$assignedPadCount ?> assigned pad<?= (int)$assignedPadCount !== 1 ? 's' : '' ?> on this page.</div>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
            
            <div class="container">
                <div class="table-container">
                    <div class="table-header">
                        <div class="table-title">All Pads</div>
                        <div class="table-actions">
                            <div class="search-box">
                                <i class="fas fa-search"></i>
                                <input type="text" placeholder="Search pads..." id="search-input">
                            </div>
                        </div>
                    </div>

                    <div class="table-scroll">
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th>Pad Image</th>
                                    <th>Pad Name</th>
                                    <th>Pad Size</th>
                                    <th>Bathroom</th>
                                    <th>Bedrooms</th>
                                    <th>Capacity</th>
                                    <th>Rate (₱/month)</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody id="pads-table">
                                <!-- Pads will be loaded here -->
                            </tbody>
                        </table>
                    </div>
                    
                    <!-- Pagination -->
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-top: 1.5rem; padding: 0 2rem 1.5rem;">
                        <div style="font-size: 0.9rem; color: #64748b;">
                            Showing <span id="startRecord">1</span> to <span id="endRecord">5</span> of <span id="totalRecords">0</span> results
                        </div>
                        <div style="display: flex; gap: 0.5rem;">
                            <button id="prevBtn" class="page-btn" style="padding: 0.5rem 1rem; border: 1px solid #e2e8f0; border-radius: 8px; background: white; color: var(--primary); cursor: pointer; transition: var(--transition);">
                                <i class="fas fa-chevron-left"></i> Previous
                            </button>
                            <div id="pageNumbers" style="display: flex; gap: 0.25rem;">
                                <!-- Page numbers will be populated by JavaScript -->
                            </div>
                            <button id="nextBtn" class="page-btn" style="padding: 0.5rem 1rem; border: 1px solid #e2e8f0; border-radius: 8px; background: white; color: var(--primary); cursor: pointer; transition: var(--transition);">
                                Next <i class="fas fa-chevron-right"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Pad Details Modal -->
    <div id="tenant-details-modal" class="modal">
        <div class="modal-content pad-details-modal-content">
            <div class="modal-header pad-details-modal-header">
                <div>
                    <h2 class="modal-title">Pad Details</h2>
                    <p class="pad-details-modal-subtitle">Landscape view of unit specs, features, and price history</p>
                </div>
                <button class="close-modal" onclick="closeTenantDetailsModal()">&times;</button>
            </div>
            <div class="modal-body pad-details-modal-body">
                <div class="pad-details-layout">
                    <div class="pad-details-left">
                        <div class="pad-details-image-wrap">
                            <img id="detail-pad-image" src="" alt="Pad Image" class="pad-details-image">
                        </div>

                        <div class="pad-details-card">
                            <h3 class="pad-details-card-title">
                                <i class="fas fa-align-left"></i>Description
                            </h3>
                            <p id="detail-description" class="pad-details-description-text"></p>
                        </div>
                    </div>

                    <div class="pad-details-right">
                        <div class="pad-details-card pad-details-summary-card">
                            <h2 id="detail-pad-name" class="pad-details-name"></h2>
                            <p id="detail-pad-location" class="pad-details-location">
                                <i class="fas fa-map-marker-alt"></i>
                                <span></span>
                            </p>

                            <p id="detail-pad-rate" class="pad-details-rate"></p>

                            <div class="pad-details-status-row">
                                <span class="pad-details-status-label">Current Status</span>
                                <span id="detail-pad-status" class="status"></span>
                            </div>
                        </div>

                        <div class="pad-details-card">
                            <h3 class="pad-details-card-title">
                                <i class="fas fa-ruler-combined"></i>Quick Specs
                            </h3>
                            <div class="pad-details-metrics">
                                <div class="pad-details-metric">
                                    <span class="pad-details-metric-label">Pad Size</span>
                                    <span id="detail-pad-size" class="pad-details-metric-value"></span>
                                </div>
                                <div class="pad-details-metric">
                                    <span class="pad-details-metric-label">Bathroom</span>
                                    <span id="detail-bathroom" class="pad-details-metric-value"></span>
                                </div>
                                <div class="pad-details-metric">
                                    <span class="pad-details-metric-label">Bedrooms</span>
                                    <span id="detail-bedrooms" class="pad-details-metric-value"></span>
                                </div>
                                <div class="pad-details-metric">
                                    <span class="pad-details-metric-label">Capacity</span>
                                    <span id="detail-capacity" class="pad-details-metric-value"></span>
                                </div>
                            </div>
                        </div>

                        <div class="pad-details-card">
                            <h3 class="pad-details-card-title">
                                <i class="fas fa-house"></i>Pad Features
                            </h3>
                            <div class="pad-details-feature-grid">
                                <div class="pad-details-feature-item">
                                    <span class="pad-details-feature-label">Floor</span>
                                    <span id="detail-floor" class="pad-details-feature-value"></span>
                                </div>
                                <div class="pad-details-feature-item">
                                    <span class="pad-details-feature-label">Furnishing</span>
                                    <span id="detail-furnishing" class="pad-details-feature-value"></span>
                                </div>
                                <div class="pad-details-feature-item">
                                    <span class="pad-details-feature-label">Kitchen</span>
                                    <span id="detail-kitchen" class="pad-details-feature-value"></span>
                                </div>
                                <div class="pad-details-feature-item">
                                    <span class="pad-details-feature-label">Balcony</span>
                                    <span id="detail-balcony" class="pad-details-feature-value"></span>
                                </div>
                            </div>
                        </div>

                        <div class="pad-details-card pad-history-card">
                            <h3 class="pad-details-card-title">
                                <i class="fas fa-clock-rotate-left"></i>Price History
                            </h3>
                            <div id="detail-price-history-container">
                                <p style="font-size: 0.9rem; color: #64748b;">No price changes yet.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Update Pad Modal -->
    <div id="update-pad-modal" class="modal">
        <div class="modal-content" style="max-width: 900px;">
            <div class="modal-header">
                <h2 class="modal-title">Update Pad Information</h2>
                <button class="close-modal" onclick="closeUpdatePadModal()">&times;</button>
            </div>
            <div class="modal-body">
                <form id="updatePadForm" style="display: flex; flex-direction: column; gap: 1.5rem;">
                    <input type="hidden" id="updatePadId" name="padId">
                    <input type="hidden" id="updateCurrentImage" name="currentImage">
                    
                    <!-- Image Section (Full Width) -->
                    <div style="padding: 1rem; background: #f8fafc; border-radius: 10px; border: 1px solid #e2e8f0;">
                        <label style="display: block; font-weight: 600; margin-bottom: 0.75rem; color: #1e293b;">
                            <i class="fas fa-image" style="margin-right: 8px;"></i>Pad Image
                        </label>
                        <div style="display: flex; gap: 1rem; align-items: start;">
                            <div style="flex-shrink: 0;">
                                <img id="updateImagePreview" src="" alt="Pad Preview" style="width: 200px; height: 150px; object-fit: cover; border-radius: 10px; border: 2px solid #cbd5e1;" onerror="this.src='<?= base_url('Images/ROOM1.jpg') ?>'; this.onerror=null;">
                            </div>
                            <div style="flex: 1;">
                                <label style="display: block; font-size: 0.9rem; color: #64748b; margin-bottom: 0.5rem;">Change Image (optional)</label>
                                <div id="updateDropZone" style="border: 2px dashed #cbd5e1; border-radius: 10px; padding: 2rem; text-align: center; cursor: pointer; transition: all 0.3s;" onclick="document.getElementById('updateImageFile').click()">
                                    <input type="file" id="updateImageFile" name="imageFile" accept="image/png,image/jpeg,image/jpg" style="display: none;" onchange="handleFileSelect(this)">
                                    <div style="display: flex; flex-direction: column; align-items: center; gap: 0.5rem;">
                                        <svg style="width: 48px; height: 48px; color: #94a3b8; margin-bottom: 0.5rem;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"></path>
                                        </svg>
                                        <p style="font-size: 0.9rem; font-weight: 500; color: #1e293b; margin: 0;">Click to upload or drag and drop</p>
                                        <p style="font-size: 0.8rem; color: #94a3b8; margin: 0;">PNG, JPG up to 10MB</p>
                                    </div>
                                </div>
                                <p id="updateFileName" style="font-size: 0.8rem; color: #64748b; margin-top: 0.5rem; display: none;"></p>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Form Fields Grid -->
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem;">
                        <!-- Left Column -->
                        <div style="display: flex; flex-direction: column; gap: 1rem;">
                            <div>
                                <label style="display: block; font-weight: 600; margin-bottom: 0.5rem; color: #1e293b;">Pad Code</label>
                                <input type="text" id="updatePadCode" name="padCode" style="width: 100%; padding: 0.75rem; border: 1px solid #e2e8f0; border-radius: 8px; font-size: 0.95rem;" readonly>
                            </div>
                        
                        <div>
                            <label style="display: block; font-weight: 600; margin-bottom: 0.5rem; color: #1e293b;">Pad Name *</label>
                            <input type="text" id="updatePadName" name="padName" style="width: 100%; padding: 0.75rem; border: 1px solid #e2e8f0; border-radius: 8px; font-size: 0.95rem;" required>
                        </div>
                        
                        <div>
                            <label style="display: block; font-weight: 600; margin-bottom: 0.5rem; color: #1e293b;">Pad Size (sqm) *</label>
                            <input type="number" id="updatePadSize" name="padSize" style="width: 100%; padding: 0.75rem; border: 1px solid #e2e8f0; border-radius: 8px; font-size: 0.95rem;" required>
                        </div>
                        
                        <div>
                            <label style="display: block; font-weight: 600; margin-bottom: 0.5rem; color: #1e293b;">Bathroom Size (sqm) *</label>
                            <input type="number" id="updateBathroomSize" name="bathroomSize" style="width: 100%; padding: 0.75rem; border: 1px solid #e2e8f0; border-radius: 8px; font-size: 0.95rem;" required>
                        </div>
                    </div>
                    
                    <!-- Right Column -->
                    <div style="display: flex; flex-direction: column; gap: 1rem;">
                        <div>
                            <label style="display: block; font-weight: 600; margin-bottom: 0.5rem; color: #1e293b;">Bedrooms *</label>
                            <input type="number" id="updateBedrooms" name="bedrooms" style="width: 100%; padding: 0.75rem; border: 1px solid #e2e8f0; border-radius: 8px; font-size: 0.95rem;" required>
                        </div>
                        
                        <div>
                            <label style="display: block; font-weight: 600; margin-bottom: 0.5rem; color: #1e293b;">Capacity *</label>
                            <input type="text" id="updateCapacity" name="capacity" style="width: 100%; padding: 0.75rem; border: 1px solid #e2e8f0; border-radius: 8px; font-size: 0.95rem;" required>
                        </div>
                        
                        <div>
                            <label style="display: block; font-weight: 600; margin-bottom: 0.5rem; color: #1e293b;">Monthly Rate (₱) *</label>
                            <input type="number" id="updateRate" name="rate" style="width: 100%; padding: 0.75rem; border: 1px solid #e2e8f0; border-radius: 8px; font-size: 0.95rem;" required>
                        </div>
                        
                        <div>
                            <label style="display: block; font-weight: 600; margin-bottom: 0.5rem; color: #1e293b;">Status *</label>
                            <select id="updateStatusField" name="status" style="width: 100%; padding: 0.75rem; border: 1px solid #e2e8f0; border-radius: 8px; font-size: 0.95rem;" required>
                                <option value="Available">Available</option>
                                <option value="Occupied">Occupied</option>
                                <option value="Maintenance">Maintenance</option>
                            </select>
                        </div>
                        
                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                            <label style="display: flex; align-items: center; gap: 0.5rem; cursor: pointer;">
                                <input type="checkbox" id="updateKitchen" name="kitchen" style="width: 18px; height: 18px; cursor: pointer;">
                                <span style="font-weight: 600; color: #1e293b; font-size: 0.9rem;">Has Kitchen</span>
                            </label>
                            <label style="display: flex; align-items: center; gap: 0.5rem; cursor: pointer;">
                                <input type="checkbox" id="updateBalcony" name="balcony" style="width: 18px; height: 18px; cursor: pointer;">
                                <span style="font-weight: 600; color: #1e293b; font-size: 0.9rem;">Has Balcony</span>
                            </label>
                        </div>
                    </div>
                    </div>
                    
                    <!-- Full Width Description -->
                    <div>
                        <label style="display: block; font-weight: 600; margin-bottom: 0.5rem; color: #1e293b;">Description *</label>
                        <textarea id="updateDescription" name="description" rows="4" style="width: 100%; padding: 0.75rem; border: 1px solid #e2e8f0; border-radius: 8px; font-size: 0.95rem; resize: vertical;" required></textarea>
                    </div>
                    
                    <!-- Buttons -->
                    <div style="display: flex; justify-content: flex-end; gap: 1rem; padding-top: 1rem; border-top: 1px solid #e2e8f0;">
                        <button type="button" class="action-btn secondary" onclick="closeUpdatePadModal()">Cancel</button>
                        <button type="submit" class="action-btn success">
                            <i class="fas fa-save" style="margin-right: 8px;"></i>Save Changes
                        </button>
                    </div>
                </form>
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
        
        // Logout function
        function handleLogout() {
            // In a real application, this would call a logout endpoint
            window.location.href = 'login.html';
        }
        
        // Pagination variables
        let currentPage = 1;
        const itemsPerPage = 5;
        let allPads = [];
        
        // Get occupied pads from PHP
        const occupiedPads = <?= json_encode($occupiedPads ?? []) ?>;
        const bookingsData = <?= json_encode($bookings ?? []) ?>;
        const padsFromDB = <?= json_encode($pads ?? []) ?>;
        
        // Create a map of pad_id to booking details
        const padBookingMap = {};
        bookingsData.forEach(booking => {
            padBookingMap[booking.pad_id] = booking;
        });

        function escapeHtml(value) {
            return String(value ?? '')
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;')
                .replace(/'/g, '&#039;');
        }

        function formatMoney(amount) {
            return '₱' + Number(amount || 0).toLocaleString(undefined, {
                minimumFractionDigits: 2,
                maximumFractionDigits: 2,
            });
        }

        function formatHistoryDateTime(value) {
            const rawValue = String(value || '').trim();
            if (rawValue === '') {
                return '-';
            }

            const normalized = rawValue.replace(' ', 'T');
            const parsedDate = new Date(normalized);
            if (Number.isNaN(parsedDate.getTime())) {
                return rawValue;
            }

            return parsedDate.toLocaleString('en-PH', {
                year: 'numeric',
                month: 'short',
                day: '2-digit',
                hour: '2-digit',
                minute: '2-digit',
                second: '2-digit',
                hour12: true,
            });
        }

        function normalizePadStatus(rawStatus) {
            const normalized = String(rawStatus || '').trim().toLowerCase();

            if (normalized === 'occupied') {
                return { label: 'Occupied', className: 'occupied' };
            }

            if (normalized === 'maintenance') {
                return { label: 'Maintenance', className: 'maintenance' };
            }

            return { label: 'Available', className: 'available' };
        }

        function buildPriceHistoryTableHtml(history, errorMessage = '') {
            if (errorMessage) {
                return `<p style="font-size: 0.9rem; color: #b91c1c;">${escapeHtml(errorMessage)}</p>`;
            }

            if (!Array.isArray(history) || history.length === 0) {
                return '<p style="font-size: 0.9rem; color: #64748b;">No price changes yet.</p>';
            }

            const rowsHtml = history.map((item) => {
                return `
                    <tr>
                        <td style="padding: 0.7rem 0.6rem; border-bottom: 1px solid #e5e7eb; color: #1f2937;">${formatMoney(item.old_price)}</td>
                        <td style="padding: 0.7rem 0.6rem; border-bottom: 1px solid #e5e7eb; color: #1f2937; font-weight: 600;">${formatMoney(item.new_price)}</td>
                        <td style="padding: 0.7rem 0.6rem; border-bottom: 1px solid #e5e7eb; color: #475569;">
                            ${escapeHtml(formatHistoryDateTime(item.created_at || '-'))}
                        </td>
                    </tr>
                `;
            }).join('');

            return `
                <div style="overflow: auto; border: 1px solid #e5e7eb; border-radius: 10px;">
                    <table style="width: 100%; border-collapse: collapse; min-width: 560px; background: #ffffff;">
                        <thead>
                            <tr style="background: #f8fafc;">
                                <th style="padding: 0.65rem 0.6rem; border-bottom: 1px solid #dbe3ed; text-align: left; color: #334155; font-size: 0.82rem;">Last Rate</th>
                                <th style="padding: 0.65rem 0.6rem; border-bottom: 1px solid #dbe3ed; text-align: left; color: #334155; font-size: 0.82rem;">Updated Rate</th>
                                <th style="padding: 0.65rem 0.6rem; border-bottom: 1px solid #dbe3ed; text-align: left; color: #334155; font-size: 0.82rem;">Updated Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            ${rowsHtml}
                        </tbody>
                    </table>
                </div>
            `;
        }

        function loadPadPriceHistoryForDetails(padReference) {
            return fetch(`<?= base_url('staff/api/pads/') ?>${encodeURIComponent(padReference)}/price-history`, {
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
                .then((response) => response.json())
                .then((data) => {
                    if (!data.success) {
                        throw new Error(data.message || 'Failed to load price history.');
                    }

                    return Array.isArray(data.data) ? data.data : [];
                });
        }
        
        // Load pads
        function loadPads() {
            const tableBody = document.getElementById('pads-table');
            
            // Show loading
            tableBody.innerHTML = '<tr><td colspan="9" class="table-empty-row"><i class="fas fa-spinner fa-spin" style="margin-right: 8px;"></i>Loading pads...</td></tr>';
            
            // Build pads array with real data from database
            setTimeout(() => {
                allPads = padsFromDB.map(padData => {
                    const isOccupied = occupiedPads.includes(padData.pad_code);
                    const booking = padBookingMap[padData.pad_code];
                    const statusMeta = normalizePadStatus(isOccupied ? 'occupied' : (padData.status || 'available'));
                    
                    // Construct image URL from filename
                    let imageUrl = '<?= base_url('Images/ROOM1.jpg') ?>';
                    if (padData.pad_image) {
                        // Check if it's already a full URL or just a filename
                        if (padData.pad_image.startsWith('http')) {
                            imageUrl = padData.pad_image;
                        } else {
                            imageUrl = '<?= base_url('uploads/pads/') ?>' + padData.pad_image;
                        }
                    }
                    
                    const pad = {
                        id: padData.pad_code,
                        name: padData.pad_name,
                        image: imageUrl,
                        location: padData.location || 'Vista Living Residences',
                        padSize: parseInt(padData.pad_size) || 0,
                        bathroomSize: parseInt(padData.bathroom_size) || 0,
                        bedroomCount: parseInt(padData.bedroom_count) || 0,
                        capacity: padData.capacity || padData.suitable_for || 'N/A',
                        rate: parseFloat(padData.monthly_rent) || 0,
                        floorNumber: parseInt(padData.floor_number) || 0,
                        hasBalcony: padData.has_balcony == 1,
                        hasKitchen: padData.has_kitchen == 1,
                        furnishing: padData.furnishing || 'Semi-Furnished',
                        status: statusMeta.label,
                        statusClass: statusMeta.className,
                        tenant: null
                    };
                    
                    // Add tenant details if occupied
                    if (isOccupied && booking) {
                        pad.tenant = {
                            id: booking.id,
                            name: booking.tenant_name,
                            contact: booking.tenant_phone,
                            email: booking.tenant_email,
                            startDate: booking.move_in_date || booking.rent_start_date,
                            payment: booking.last_payment_date ? 'Paid' : 'Pending',
                            contract: `Valid until ${booking.rent_end_date || 'TBD'}`,
                            monthlyRent: booking.monthly_rent,
                            depositAmount: booking.deposit_amount
                        };
                    }
                    
                    return pad;
                });
                
                renderTable();
            }, 500);
        }

        function getPadRowHtml(pad) {
            const statusMeta = normalizePadStatus(pad.status);
            const statusClass = pad.statusClass || statusMeta.className;
            const statusLabel = statusMeta.label;
            const padSize = Number(pad.padSize || pad.size || 0);
            const bathroomSize = Number(pad.bathroomSize || 0);
            const bedroomCount = Number(pad.bedroomCount || 0);
            const bedroomLabel = bedroomCount === 0 ? 'Studio' : bedroomCount + ' BR';
            const capacity = pad.capacity || pad.goodFor || 'N/A';

            return `
                <td class="col-image"><img class="pad-thumb" src="${pad.image}" alt="${pad.name}" onerror="this.src='<?= base_url('Images/ROOM1.jpg') ?>'; this.onerror=null;"></td>
                <td class="pad-name-cell"><strong>${pad.name}</strong><span class="pad-code">Code ${pad.id}</span></td>
                <td class="metric-cell">${padSize} sqm</td>
                <td class="metric-cell">${bathroomSize} sqm</td>
                <td class="metric-cell">${bedroomLabel}</td>
                <td class="capacity-cell">${capacity}</td>
                <td class="rate-cell">₱${pad.rate.toLocaleString()}</td>
                <td><span class="status ${statusClass}">${statusLabel}</span></td>
                <td class="col-action">
                    <div class="action-buttons">
                        <button class="action-btn small" onclick="openTenantDetailsModal('${pad.id}')">View</button>
                    </div>
                </td>
            `;
        }

        function renderEmptyTableMessage(message) {
            const tableBody = document.getElementById('pads-table');
            tableBody.innerHTML = `<tr><td colspan="9" class="table-empty-row">${message}</td></tr>`;
        }
        
        // Function to render table with pagination
        function renderTable() {
            const tableBody = document.getElementById('pads-table');
            tableBody.innerHTML = '';
            
            const totalPages = Math.ceil(allPads.length / itemsPerPage);
            const startIndex = (currentPage - 1) * itemsPerPage;
            const endIndex = startIndex + itemsPerPage;
            const paginatedPads = allPads.slice(startIndex, endIndex);

            if (paginatedPads.length === 0) {
                renderEmptyTableMessage('No pads found.');
            }
            
            paginatedPads.forEach(pad => {
                const row = document.createElement('tr');
                row.innerHTML = getPadRowHtml(pad);
                
                tableBody.appendChild(row);
            });
            
            updatePaginationInfo();
            updatePaginationButtons();
        }
        
        // Function to update pagination info
        function updatePaginationInfo() {
            const startRecord = (currentPage - 1) * itemsPerPage + 1;
            const endRecord = Math.min(currentPage * itemsPerPage, allPads.length);
            
            document.getElementById('startRecord').textContent = allPads.length > 0 ? startRecord : 0;
            document.getElementById('endRecord').textContent = endRecord;
            document.getElementById('totalRecords').textContent = allPads.length;
        }
        
        // Function to update pagination buttons
        function updatePaginationButtons() {
            const totalPages = Math.ceil(allPads.length / itemsPerPage);
            const pageNumbers = document.getElementById('pageNumbers');
            pageNumbers.innerHTML = '';
            
            for (let i = 1; i <= totalPages; i++) {
                const button = document.createElement('button');
                button.className = 'page-btn' + (i === currentPage ? ' active' : '');
                button.style.cssText = 'padding: 0.5rem 0.75rem; border: 1px solid #e2e8f0; border-radius: 8px; background: white; color: var(--primary); cursor: pointer; transition: var(--transition); min-width: 2.5rem;';
                button.textContent = i;
                button.onclick = () => goToPage(i);
                pageNumbers.appendChild(button);
            }
            
            document.getElementById('prevBtn').disabled = currentPage === 1;
            document.getElementById('nextBtn').disabled = currentPage === totalPages || totalPages === 0;
        }
        
        // Function to go to specific page
        function goToPage(page) {
            currentPage = page;
            renderTable();
        }
        
        // Previous button handler
        document.addEventListener('DOMContentLoaded', function() {
            document.getElementById('prevBtn').addEventListener('click', () => {
                if (currentPage > 1) {
                    currentPage--;
                    renderTable();
                }
            });
            
            // Next button handler
            document.getElementById('nextBtn').addEventListener('click', () => {
                const totalPages = Math.ceil(allPads.length / itemsPerPage);
                if (currentPage < totalPages) {
                    currentPage++;
                    renderTable();
                }
            });
        });
        
        // Search functionality
        document.getElementById('search-input').addEventListener('input', function(e) {
            const searchTerm = e.target.value.toLowerCase();
            
            if (searchTerm === '') {
                currentPage = 1;
                renderTable();
                return;
            }
            
            const tableBody = document.getElementById('pads-table');
            tableBody.innerHTML = '';
            
            const filteredPads = allPads.filter(pad => {
                const tenantName = pad.tenant ? pad.tenant.name.toLowerCase() : '';
                return pad.name.toLowerCase().includes(searchTerm) ||
                       pad.status.toLowerCase().includes(searchTerm) ||
                       pad.location.toLowerCase().includes(searchTerm) ||
                       pad.capacity.toLowerCase().includes(searchTerm) ||
                       tenantName.includes(searchTerm);
            });

            if (filteredPads.length === 0) {
                renderEmptyTableMessage('No pads matched your search.');
            }
            
            filteredPads.forEach(pad => {
                const row = document.createElement('tr');
                row.innerHTML = getPadRowHtml(pad);
                
                tableBody.appendChild(row);
            });
            
            // Hide pagination when searching
            document.getElementById('startRecord').textContent = filteredPads.length > 0 ? 1 : 0;
            document.getElementById('endRecord').textContent = filteredPads.length;
            document.getElementById('totalRecords').textContent = filteredPads.length;
            document.getElementById('pageNumbers').innerHTML = '';
            document.getElementById('prevBtn').disabled = true;
            document.getElementById('nextBtn').disabled = true;
        });
        
        // Open Pad Details Modal
        function openTenantDetailsModal(padId) {
            // Find the pad with the given ID from our real data
            const pad = allPads.find(p => p.id === padId);
            
            if (pad) {
                // Set pad image
                const padImage = document.getElementById('detail-pad-image');
                if (padImage) {
                    padImage.src = pad.image || '<?= base_url('Images/ROOM1.jpg') ?>';
                }
                
                // Update header section
                document.getElementById('detail-pad-name').textContent = pad.name;
                document.querySelector('#detail-pad-location span').textContent = pad.location || 'Vista Living Residences';
                document.getElementById('detail-pad-rate').textContent = '₱' + pad.rate.toLocaleString() + ' per month';
                
                // Update pad size details
                document.getElementById('detail-pad-size').textContent = (pad.padSize || 0) + ' sqm';
                document.getElementById('detail-bathroom').textContent = (pad.bathroomSize || 0) + ' sqm';
                document.getElementById('detail-bedrooms').textContent = pad.bedroomCount === 0 ? 'Studio' : pad.bedroomCount + ' BR';
                document.getElementById('detail-capacity').textContent = pad.capacity || 'N/A';
                
                // Update pad features
                document.getElementById('detail-floor').textContent = (pad.floorNumber || 0) + 'th Floor';
                document.getElementById('detail-furnishing').textContent = pad.furnishing || 'Semi-Furnished';
                document.getElementById('detail-kitchen').textContent = pad.hasKitchen ? 'Yes' : 'No';
                document.getElementById('detail-balcony').textContent = pad.hasBalcony ? 'Yes' : 'No';
                
                // Update status
                const statusElement = document.getElementById('detail-pad-status');
                const detailStatusMeta = normalizePadStatus(pad.status);
                statusElement.textContent = detailStatusMeta.label;
                statusElement.className = 'status ' + detailStatusMeta.className;
                
                // Update description
                const padFromDB = padsFromDB.find(p => p.pad_code === padId);
                document.getElementById('detail-description').textContent = padFromDB ? padFromDB.description : 'Modern pad with quality amenities';

                const priceHistoryContainer = document.getElementById('detail-price-history-container');
                if (priceHistoryContainer) {
                    priceHistoryContainer.innerHTML = '<p style="font-size: 0.9rem; color: #64748b;">Loading price history...</p>';

                    loadPadPriceHistoryForDetails(pad.id)
                        .then((historyRows) => {
                            priceHistoryContainer.innerHTML = buildPriceHistoryTableHtml(historyRows);
                        })
                        .catch((error) => {
                            priceHistoryContainer.innerHTML = buildPriceHistoryTableHtml([], error.message || 'Unable to load price history.');
                        });
                }
                
                // Show modal
                document.getElementById('tenant-details-modal').style.display = 'flex';
            }
        }
        
        // Close Pad Details Modal
        function closeTenantDetailsModal() {
            document.getElementById('tenant-details-modal').style.display = 'none';
        }
        
        // Handle Update Pad
        function handleUpdate(padId) {
            // Find the pad with the given ID
            const pad = allPads.find(p => p.id === padId);
            
            if (pad) {
                // Populate update modal with pad data
                document.getElementById('updatePadId').value = pad.id;
                document.getElementById('updatePadCode').value = pad.id;
                document.getElementById('updatePadName').value = pad.name;
                document.getElementById('updatePadSize').value = pad.padSize;
                document.getElementById('updateBathroomSize').value = pad.bathroomSize;
                document.getElementById('updateBedrooms').value = pad.bedroomCount;
                document.getElementById('updateCapacity').value = pad.capacity;
                document.getElementById('updateRate').value = pad.rate;
                document.getElementById('updateStatusField').value = pad.status;
                document.getElementById('updateKitchen').checked = pad.hasKitchen;
                document.getElementById('updateBalcony').checked = pad.hasBalcony;
                
                // Get description from padsFromDB
                const padFromDB = padsFromDB.find(p => p.pad_code === padId);
                document.getElementById('updateDescription').value = padFromDB ? padFromDB.description : 'Modern pad with quality amenities';
                
                // Set image preview and current image
                const padImage = pad.image || '<?= base_url('Images/ROOM1.jpg') ?>';
                document.getElementById('updateImagePreview').src = padImage;
                document.getElementById('updateCurrentImage').value = padImage;
                document.getElementById('updateImageFile').value = '';
                const fileNameEl = document.getElementById('updateFileName');
                fileNameEl.style.display = 'none';
                fileNameEl.textContent = '';
                
                // Show update modal
                document.getElementById('update-pad-modal').style.display = 'flex';
            }
        }
        
        // Close Update Pad Modal
        function closeUpdatePadModal() {
            document.getElementById('update-pad-modal').style.display = 'none';
        }
        
        // Handle update form submission
        document.addEventListener('DOMContentLoaded', function() {
            const updateForm = document.getElementById('updatePadForm');
            if (updateForm) {
                updateForm.addEventListener('submit', function(e) {
                    e.preventDefault();
                    
                    const formData = new FormData(updateForm);
                    const padId = formData.get('padId');
                    
                    // Show loading state
                    const submitBtn = updateForm.querySelector('button[type="submit"]');
                    const originalBtnText = submitBtn.textContent;
                    submitBtn.disabled = true;
                    submitBtn.textContent = 'Updating...';
                    
                    // Send update to server via AJAX
                    fetch('<?= base_url('staff/updatePad') ?>', {
                        method: 'POST',
                        body: formData,
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest'
                        }
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            // Update the pad in the local array
                            const padIndex = allPads.findIndex(p => p.id === padId);
                            if (padIndex !== -1) {
                                allPads[padIndex].name = formData.get('padName');
                                allPads[padIndex].padSize = parseInt(formData.get('padSize'));
                                allPads[padIndex].bathroomSize = parseInt(formData.get('bathroomSize'));
                                allPads[padIndex].bedroomCount = parseInt(formData.get('bedrooms'));
                                allPads[padIndex].capacity = formData.get('capacity');
                                allPads[padIndex].rate = parseFloat(formData.get('rate'));
                                allPads[padIndex].status = formData.get('status');
                                
                                // Update image if new one was uploaded
                                if (data.data.pad_image) {
                                    allPads[padIndex].image = data.data.pad_image;
                                }
                                
                                // Update description in padsFromDB
                                const padFromDBIndex = padsFromDB.findIndex(p => p.pad_code === padId);
                                if (padFromDBIndex !== -1) {
                                    padsFromDB[padFromDBIndex].description = formData.get('description');
                                    if (data.data.pad_image) {
                                        padsFromDB[padFromDBIndex].pad_image = data.data.pad_image;
                                    }
                                }
                                
                                // Reset to first page and re-render
                                currentPage = 1;
                                renderTable();
                            }
                            
                            // Close modal
                            closeUpdatePadModal();
                            
                            // Show success notification
                            Swal.fire({
                                icon: 'success',
                                title: 'Success!',
                                text: 'Pad information updated successfully!',
                                confirmButtonColor: '#003A6B'
                            });
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: 'Update Failed',
                                text: data.message || 'Error updating pad',
                                confirmButtonColor: '#003A6B'
                            });
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: 'Error updating pad. Please try again.',
                            confirmButtonColor: '#003A6B'
                        });
                    })
                    .finally(() => {
                        // Restore button state
                        submitBtn.disabled = false;
                        submitBtn.textContent = originalBtnText;
                    });
                });
            }
        });
        
        // File upload handling functions
        function handleFileSelect(input) {
            const file = input.files[0];
            if (file) {
                // Validate file type
                const validTypes = ['image/png', 'image/jpeg', 'image/jpg'];
                if (!validTypes.includes(file.type)) {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Invalid File Type',
                        text: 'Please select a valid image file (PNG or JPG)',
                        confirmButtonColor: '#003A6B'
                    });
                    input.value = '';
                    return;
                }
                
                // Validate file size (10MB)
                const maxSize = 10 * 1024 * 1024; // 10MB in bytes
                if (file.size > maxSize) {
                    Swal.fire({
                        icon: 'warning',
                        title: 'File Too Large',
                        text: 'File size must be less than 10MB',
                        confirmButtonColor: '#003A6B'
                    });
                    input.value = '';
                    return;
                }
                
                // Show file name
                const fileNameEl = document.getElementById('updateFileName');
                fileNameEl.textContent = `Selected: ${file.name} (${(file.size / 1024 / 1024).toFixed(2)} MB)`;
                fileNameEl.style.display = 'block';
                
                // Preview image
                const reader = new FileReader();
                reader.onload = function(e) {
                    document.getElementById('updateImagePreview').src = e.target.result;
                };
                reader.readAsDataURL(file);
            }
        }
        
        // Drag and drop functionality
        const dropZone = document.getElementById('updateDropZone');
        
        ['dragenter', 'dragover', 'dragleave', 'drop'].forEach(eventName => {
            dropZone.addEventListener(eventName, preventDefaults, false);
        });
        
        function preventDefaults(e) {
            e.preventDefault();
            e.stopPropagation();
        }
        
        ['dragenter', 'dragover'].forEach(eventName => {
            dropZone.addEventListener(eventName, () => {
                dropZone.style.borderColor = 'var(--primary)';
                dropZone.style.backgroundColor = 'rgba(0, 58, 107, 0.05)';
            }, false);
        });
        
        ['dragleave', 'drop'].forEach(eventName => {
            dropZone.addEventListener(eventName, () => {
                dropZone.style.borderColor = '#cbd5e1';
                dropZone.style.backgroundColor = 'transparent';
            }, false);
        });
        
        dropZone.addEventListener('drop', function(e) {
            const dt = e.dataTransfer;
            const files = dt.files;
            
            if (files.length > 0) {
                document.getElementById('updateImageFile').files = files;
                handleFileSelect(document.getElementById('updateImageFile'));
            }
        }, false);
        
        // Function to preview image when URL changes (kept for backwards compatibility)
        function previewUpdateImage(imageUrl) {
            if (imageUrl && imageUrl.trim() !== '') {
                document.getElementById('updateImagePreview').src = imageUrl;
            } else {
                // Revert to current image if empty
                document.getElementById('updateImagePreview').src = document.getElementById('updateCurrentImage').value;
            }
        }
        
        // View Contract - Removed as not needed for pad details only
        function viewContract() {
            // This function is no longer needed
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
        
        // Load data when page loads
        document.addEventListener('DOMContentLoaded', function() {
            updatePhilippineTime();
            setInterval(updatePhilippineTime, 1000);
            loadPads();
        });
    </script>
</body>
</html>