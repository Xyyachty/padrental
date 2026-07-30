<script src="https://cdn.tailwindcss.com"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
<script>
    tailwind.config = {
        theme: {
            extend: {
                colors: {
                    'bright-snow': '#FFFFFF',
                    'ash-grey': '#B2BEB5',
                    'pear': '#D1E7DD',
                    'aqua': '#00FFFF',
                    'frozen-lake': '#E0F7FA',
                    'steel-blue': '#4682B4',
                    'accent-hover': '#5a9fd4',
                    'ateneo-blue': '#003A6B',
                    'blue-sapphire': '#1B5886',
                    'queen-blue': '#3776A1',
                    'silver-lake': '#5293BB',
                    'iceberg': '#6EB1D6',
                    'baby-blue': '#89CFF1'
                }
            }
        }
    }
</script>
<style>
    body {
        font-family: 'Poppins', sans-serif;
    }
    .sidebar-item {
        transition: all 0.3s ease;
    }
    .sidebar-item:hover {
        background: linear-gradient(90deg, rgba(137,207,241,0.2), transparent);
        border-left: 4px solid #89CFF1;
    }
    .sidebar-item.active {
        background: linear-gradient(90deg, rgba(55,118,161,0.2), transparent);
        border-left: 4px solid #3776A1;
    }
    .gradient-bg {
        background: linear-gradient(135deg, #003A6B, #5293BB);
    }
    /* Modal Transitions */
    .modal-enter {
        opacity: 0;
        transform: scale(0.95);
    }
    .modal-enter-active {
        opacity: 1;
        transform: scale(1);
        transition: opacity 300ms ease-out, transform 300ms ease-out;
    }
    .modal-exit {
        opacity: 1;
        transform: scale(1);
    }
    .modal-exit-active {
        opacity: 0;
        transform: scale(0.95);
        transition: opacity 200ms ease-in, transform 200ms ease-in;
    }
    /* Loading Spinner */
    .loader {
        border: 3px solid #f3f3f3;
        border-radius: 50%;
        border-top: 3px solid #3498db;
        width: 20px;
        height: 20px;
        -webkit-animation: spin 1s linear infinite;
        animation: spin 1s linear infinite;
    }
    @keyframes spin {
        0% { transform: rotate(0deg); }
        100% { transform: rotate(360deg); }
    }
    /* Profile Dropdown */
    .dropdown-menu {
        display: none;
        position: absolute;
        bottom: 100%;
        left: 0;
        right: 0;
        margin-bottom: 0.5rem;
        min-width: 240px;
        z-index: 1000;
    }
    .dropdown-menu.show {
        display: block;
        animation: slideUp 0.3s ease;
    }
    @keyframes slideUp {
        from {
            opacity: 0;
            transform: translateY(10px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
    .profile-btn {
        transition: all 0.3s ease;
    }
    .profile-btn:hover {
        transform: scale(1.05);
    }
</style>
