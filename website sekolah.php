<!DOCTYPE html>
<html lang="id" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SMKN 1 Percut Sei Tuan - Portal Pendidikan Digital</title>
    <style>
        /* ==================== CSS VARIABLES & RESET ==================== */
        :root {
            --primary: #1a73e8;
            --primary-dark: #1557b0;
            --primary-light: #e8f0fe;
            --secondary: #34a853;
            --accent: #fbbc04;
            --danger: #ea4335;
            --bg: #ffffff;
            --bg-secondary: #f8f9fa;
            --bg-card: #ffffff;
            --text: #202124;
            --text-secondary: #5f6368;
            --text-muted: #9aa0a6;
            --border: #dadce0;
            --shadow: 0 1px 3px rgba(0,0,0,0.12), 0 1px 2px rgba(0,0,0,0.08);
            --shadow-lg: 0 10px 40px rgba(0,0,0,0.15);
            --shadow-xl: 0 20px 60px rgba(0,0,0,0.2);
            --radius: 12px;
            --radius-lg: 16px;
            --transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            --nav-height: 70px;
            --gradient: linear-gradient(135deg, #1a73e8 0%, #34a853 100%);
            --gradient-2: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }

        [data-theme="dark"] {
            --bg: #121212;
            --bg-secondary: #1e1e1e;
            --bg-card: #2d2d2d;
            --text: #e8eaed;
            --text-secondary: #bdc1c6;
            --text-muted: #9aa0a6;
            --border: #3c4043;
            --shadow: 0 1px 3px rgba(0,0,0,0.3);
            --shadow-lg: 0 10px 40px rgba(0,0,0,0.4);
            --primary-light: #1a3a5c;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
            scroll-padding-top: var(--nav-height);
        }

        body {
            font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
            background: var(--bg);
            color: var(--text);
            line-height: 1.6;
            overflow-x: hidden;
            transition: var(--transition);
        }

        /* ==================== LOADING SCREEN ==================== */
        .loading-screen {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: var(--gradient);
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            z-index: 99999;
            transition: opacity 0.5s, visibility 0.5s;
        }

        .loading-screen.hidden {
            opacity: 0;
            visibility: hidden;
        }

        .loader {
            width: 60px;
            height: 60px;
            border: 4px solid rgba(255,255,255,0.3);
            border-top-color: white;
            border-radius: 50%;
            animation: spin 0.8s linear infinite;
        }

        .loading-text {
            color: white;
            margin-top: 20px;
            font-size: 18px;
            font-weight: 500;
            letter-spacing: 1px;
        }

        @keyframes spin {
            to { transform: rotate(360deg); }
        }

        /* ==================== SCROLL PROGRESS ==================== */
        .scroll-progress {
            position: fixed;
            top: 0;
            left: 0;
            height: 3px;
            background: var(--gradient);
            z-index: 10001;
            transition: width 0.1s;
        }

        /* ==================== NAVBAR ==================== */
        .navbar {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: var(--nav-height);
            background: var(--bg);
            border-bottom: 1px solid var(--border);
            z-index: 10000;
            transition: var(--transition);
            backdrop-filter: blur(20px);
        }

        .navbar.scrolled {
            box-shadow: var(--shadow-lg);
        }

        .nav-container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 0 20px;
            height: 100%;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .nav-brand {
            display: flex;
            align-items: center;
            gap: 12px;
            text-decoration: none;
            color: var(--text);
        }

        .nav-logo {
            width: 45px;
            height: 45px;
            background: var(--gradient);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
            color: white;
            font-weight: 800;
        }

        .nav-brand-text h1 {
            font-size: 16px;
            font-weight: 700;
            line-height: 1.2;
        }

        .nav-brand-text span {
            font-size: 11px;
            color: var(--text-secondary);
        }

        .nav-menu {
            display: flex;
            align-items: center;
            gap: 4px;
            list-style: none;
        }

        .nav-menu a, .nav-dropdown-btn {
            padding: 8px 14px;
            text-decoration: none;
            color: var(--text-secondary);
            font-size: 13.5px;
            font-weight: 500;
            border-radius: 8px;
            transition: var(--transition);
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 4px;
            background: none;
            border: none;
            font-family: inherit;
            white-space: nowrap;
        }

        .nav-menu a:hover, .nav-dropdown-btn:hover,
        .nav-menu a.active {
            background: var(--primary-light);
            color: var(--primary);
        }

        .nav-dropdown {
            position: relative;
        }

        .nav-dropdown-content {
            position: absolute;
            top: 100%;
            left: 0;
            background: var(--bg-card);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            box-shadow: var(--shadow-lg);
            min-width: 200px;
            opacity: 0;
            visibility: hidden;
            transform: translateY(10px);
            transition: var(--transition);
            overflow: hidden;
            z-index: 100;
        }

        .nav-dropdown:hover .nav-dropdown-content {
            opacity: 1;
            visibility: visible;
            transform: translateY(0);
        }

        .nav-dropdown-content a {
            padding: 10px 16px;
            border-radius: 0;
            font-size: 13px;
            width: 100%;
        }

        .nav-dropdown-content a:hover {
            background: var(--primary-light);
        }

        .nav-actions {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .theme-toggle {
            width: 40px;
            height: 40px;
            border: none;
            background: var(--bg-secondary);
            border-radius: 10px;
            cursor: pointer;
            font-size: 18px;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: var(--transition);
            color: var(--text);
        }

        .theme-toggle:hover {
            background: var(--primary-light);
            color: var(--primary);
        }

        .notification-bell {
            position: relative;
            width: 40px;
            height: 40px;
            border: none;
            background: var(--bg-secondary);
            border-radius: 10px;
            cursor: pointer;
            font-size: 18px;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: var(--transition);
            color: var(--text);
        }

        .notification-badge {
            position: absolute;
            top: 4px;
            right: 4px;
            width: 18px;
            height: 18px;
            background: var(--danger);
            color: white;
            border-radius: 50%;
            font-size: 10px;
            font-weight: 700;
            display: flex;
            align-items: center;
            justify-content: center;
            animation: pulse 2s infinite;
        }

        @keyframes pulse {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.1); }
        }

        .btn-login-nav {
            padding: 8px 20px;
            background: var(--primary);
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            transition: var(--transition);
        }

        .btn-login-nav:hover {
            background: var(--primary-dark);
            transform: translateY(-1px);
        }

        .hamburger {
            display: none;
            width: 40px;
            height: 40px;
            background: none;
            border: none;
            cursor: pointer;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            gap: 5px;
        }

        .hamburger span {
            width: 24px;
            height: 2.5px;
            background: var(--text);
            border-radius: 2px;
            transition: var(--transition);
        }

        .hamburger.active span:nth-child(1) {
            transform: rotate(45deg) translate(5px, 5px);
        }

        .hamburger.active span:nth-child(2) {
            opacity: 0;
        }

        .hamburger.active span:nth-child(3) {
            transform: rotate(-45deg) translate(5px, -5px);
        }

        /* ==================== NOTIFICATION PANEL ==================== */
        .notification-panel {
            position: fixed;
            top: var(--nav-height);
            right: 20px;
            width: 380px;
            max-height: 500px;
            background: var(--bg-card);
            border: 1px solid var(--border);
            border-radius: var(--radius-lg);
            box-shadow: var(--shadow-xl);
            z-index: 9999;
            opacity: 0;
            visibility: hidden;
            transform: translateY(-10px);
            transition: var(--transition);
            overflow: hidden;
        }

        .notification-panel.show {
            opacity: 1;
            visibility: visible;
            transform: translateY(0);
        }

        .notification-header {
            padding: 16px 20px;
            border-bottom: 1px solid var(--border);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .notification-header h3 {
            font-size: 16px;
        }

        .notification-list {
            max-height: 400px;
            overflow-y: auto;
        }

        .notification-item {
            padding: 14px 20px;
            border-bottom: 1px solid var(--border);
            cursor: pointer;
            transition: var(--transition);
            display: flex;
            gap: 12px;
            align-items: flex-start;
        }

        .notification-item:hover {
            background: var(--bg-secondary);
        }

        .notification-item.unread {
            background: var(--primary-light);
        }

        .notif-icon {
            width: 40px;
            height: 40px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
            flex-shrink: 0;
        }

        .notif-icon.news { background: #e3f2fd; color: #1a73e8; }
        .notif-icon.announce { background: #fff3e0; color: #f57c00; }
        .notif-icon.info { background: #e8f5e9; color: #34a853; }

        .notif-content h4 {
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 2px;
        }

        .notif-content p {
            font-size: 12px;
            color: var(--text-secondary);
        }

        .notif-time {
            font-size: 11px;
            color: var(--text-muted);
        }

        /* ==================== HERO SECTION ==================== */
        .hero {
            margin-top: var(--nav-height);
            min-height: calc(100vh - var(--nav-height));
            background: linear-gradient(135deg, rgba(26,115,232,0.95) 0%, rgba(52,168,83,0.9) 100%), url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 320"><path fill="%23ffffff" fill-opacity="0.1" d="M0,96L48,112C96,128,192,160,288,186.7C384,213,480,235,576,213.3C672,192,768,128,864,128C960,128,1056,192,1152,208C1248,224,1344,192,1392,176L1440,160L1440,320L1392,320C1344,320,1248,320,1152,320C1056,320,960,320,864,320C768,320,672,320,576,320C480,320,384,320,288,320C192,320,96,320,48,320L0,320Z"/></svg>');
            background-size: cover;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            overflow: hidden;
        }

        .hero::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" width="100" height="100" viewBox="0 0 100 100"><circle cx="50" cy="50" r="1" fill="rgba(255,255,255,0.1)"/></svg>');
            animation: float 20s linear infinite;
        }

        @keyframes float {
            0% { transform: translateY(0); }
            100% { transform: translateY(-100px); }
        }

        .hero-particles {
            position: absolute;
            width: 100%;
            height: 100%;
            overflow: hidden;
        }

        .particle {
            position: absolute;
            width: 6px;
            height: 6px;
            background: rgba(255,255,255,0.3);
            border-radius: 50%;
            animation: particleFloat 15s infinite;
        }

        .particle:nth-child(1) { left: 10%; animation-delay: 0s; animation-duration: 12s; }
        .particle:nth-child(2) { left: 20%; animation-delay: 2s; animation-duration: 14s; }
        .particle:nth-child(3) { left: 30%; animation-delay: 4s; animation-duration: 16s; }
        .particle:nth-child(4) { left: 40%; animation-delay: 1s; animation-duration: 13s; }
        .particle:nth-child(5) { left: 50%; animation-delay: 3s; animation-duration: 15s; }
        .particle:nth-child(6) { left: 60%; animation-delay: 5s; animation-duration: 11s; }
        .particle:nth-child(7) { left: 70%; animation-delay: 2s; animation-duration: 17s; }
        .particle:nth-child(8) { left: 80%; animation-delay: 4s; animation-duration: 12s; }
        .particle:nth-child(9) { left: 90%; animation-delay: 1s; animation-duration: 14s; }

        @keyframes particleFloat {
            0% { transform: translateY(100vh) rotate(0deg); opacity: 0; }
            10% { opacity: 1; }
            90% { opacity: 1; }
            100% { transform: translateY(-100px) rotate(720deg); opacity: 0; }
        }

        .hero-content {
            text-align: center;
            color: white;
            z-index: 2;
            padding: 40px 20px;
            max-width: 800px;
        }

        .hero-badge {
            display: inline-block;
            padding: 6px 20px;
            background: rgba(255,255,255,0.2);
            backdrop-filter: blur(10px);
            border-radius: 50px;
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 20px;
            border: 1px solid rgba(255,255,255,0.3);
            animation: fadeInDown 0.8s ease;
        }

        .hero-title {
            font-size: clamp(2.5rem, 6vw, 4rem);
            font-weight: 800;
            line-height: 1.1;
            margin-bottom: 16px;
            animation: fadeInUp 0.8s ease;
            text-shadow: 2px 4px 8px rgba(0,0,0,0.2);
        }

        .hero-subtitle {
            font-size: clamp(1rem, 2.5vw, 1.25rem);
            opacity: 0.9;
            margin-bottom: 12px;
            font-weight: 400;
            animation: fadeInUp 0.8s ease 0.2s both;
        }

        .hero-motto {
            font-size: clamp(0.9rem, 2vw, 1.1rem);
            font-style: italic;
            opacity: 0.8;
            margin-bottom: 36px;
            animation: fadeInUp 0.8s ease 0.3s both;
        }

        .hero-buttons {
            display: flex;
            gap: 16px;
            justify-content: center;
            flex-wrap: wrap;
            animation: fadeInUp 0.8s ease 0.4s both;
        }

        .btn {
            padding: 14px 32px;
            border: none;
            border-radius: 12px;
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
            transition: var(--transition);
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .btn-primary {
            background: white;
            color: var(--primary);
            box-shadow: 0 4px 15px rgba(0,0,0,0.2);
        }

        .btn-primary:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.3);
        }

        .btn-outline {
            background: transparent;
            color: white;
            border: 2px solid rgba(255,255,255,0.5);
        }

        .btn-outline:hover {
            background: rgba(255,255,255,0.15);
            border-color: white;
            transform: translateY(-3px);
        }

        .btn-solid {
            background: var(--primary);
            color: white;
        }

        .btn-solid:hover {
            background: var(--primary-dark);
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(26,115,232,0.4);
        }

        .btn-success {
            background: var(--secondary);
            color: white;
        }

        .btn-success:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(52,168,83,0.4);
        }

        .btn-sm {
            padding: 8px 16px;
            font-size: 13px;
            border-radius: 8px;
        }

        .btn-danger {
            background: var(--danger);
            color: white;
        }

        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }

        @keyframes fadeInDown {
            from { opacity: 0; transform: translateY(-30px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .hero-scroll-indicator {
            position: absolute;
            bottom: 30px;
            left: 50%;
            transform: translateX(-50%);
            animation: bounce 2s infinite;
            color: white;
            font-size: 24px;
            opacity: 0.7;
        }

        @keyframes bounce {
            0%, 20%, 50%, 80%, 100% { transform: translateX(-50%) translateY(0); }
            40% { transform: translateX(-50%) translateY(-10px); }
            60% { transform: translateX(-50%) translateY(-5px); }
        }

        /* ==================== SECTIONS ==================== */
        .section {
            padding: 80px 20px;
        }

        .section-alt {
            background: var(--bg-secondary);
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
        }

        .section-header {
            text-align: center;
            margin-bottom: 50px;
        }

        .section-label {
            display: inline-block;
            padding: 4px 16px;
            background: var(--primary-light);
            color: var(--primary);
            border-radius: 50px;
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 12px;
        }

        .section-title {
            font-size: clamp(1.8rem, 4vw, 2.5rem);
            font-weight: 800;
            margin-bottom: 12px;
            line-height: 1.2;
        }

        .section-desc {
            color: var(--text-secondary);
            max-width: 600px;
            margin: 0 auto;
            font-size: 15px;
        }

        /* ==================== KEPALA SEKOLAH / PRINCIPAL ==================== */
        .principal-card {
            display: flex;
            gap: 40px;
            align-items: center;
            background: var(--bg-card);
            border-radius: var(--radius-lg);
            padding: 40px;
            box-shadow: var(--shadow);
            border: 1px solid var(--border);
            max-width: 900px;
            margin: 0 auto;
        }

        .principal-img {
            width: 200px;
            height: 250px;
            border-radius: var(--radius-lg);
            object-fit: cover;
            background: var(--gradient);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 80px;
            color: white;
            flex-shrink: 0;
        }

        .principal-info h3 {
            font-size: 24px;
            margin-bottom: 4px;
        }

        .principal-info .position {
            color: var(--primary);
            font-weight: 600;
            margin-bottom: 16px;
        }

        .principal-info .quote {
            font-style: italic;
            color: var(--text-secondary);
            border-left: 3px solid var(--primary);
            padding-left: 16px;
            margin: 16px 0;
            line-height: 1.8;
        }

        .principal-tabs {
            display: flex;
            gap: 8px;
            margin-bottom: 30px;
            justify-content: center;
            flex-wrap: wrap;
        }

        .principal-tab {
            padding: 8px 20px;
            border: 2px solid var(--border);
            background: var(--bg-card);
            border-radius: 50px;
            cursor: pointer;
            font-size: 13px;
            font-weight: 600;
            transition: var(--transition);
            color: var(--text);
        }

        .principal-tab.active {
            border-color: var(--primary);
            background: var(--primary);
            color: white;
        }

        /* ==================== STATS ==================== */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 24px;
        }

        .stat-card {
            background: var(--bg-card);
            border: 1px solid var(--border);
            border-radius: var(--radius-lg);
            padding: 30px;
            text-align: center;
            transition: var(--transition);
            position: relative;
            overflow: hidden;
        }

        .stat-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: var(--gradient);
        }

        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: var(--shadow-lg);
        }

        .stat-icon {
            width: 60px;
            height: 60px;
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 28px;
            margin: 0 auto 16px;
        }

        .stat-icon.blue { background: #e3f2fd; color: #1a73e8; }
        .stat-icon.green { background: #e8f5e9; color: #34a853; }
        .stat-icon.orange { background: #fff3e0; color: #f57c00; }
        .stat-icon.purple { background: #f3e5f5; color: #9c27b0; }

        .stat-number {
            font-size: 36px;
            font-weight: 800;
            color: var(--text);
            margin-bottom: 4px;
        }

        .stat-label {
            color: var(--text-secondary);
            font-size: 14px;
            font-weight: 500;
        }

        /* ==================== NEWS ==================== */
        .news-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(340px, 1fr));
            gap: 24px;
        }

        .news-card {
            background: var(--bg-card);
            border: 1px solid var(--border);
            border-radius: var(--radius-lg);
            overflow: hidden;
            transition: var(--transition);
            cursor: pointer;
        }

        .news-card:hover {
            transform: translateY(-5px);
            box-shadow: var(--shadow-lg);
        }

        .news-img {
            height: 200px;
            background: var(--gradient);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 48px;
            color: white;
            position: relative;
        }

        .news-category {
            position: absolute;
            top: 12px;
            left: 12px;
            padding: 4px 12px;
            background: rgba(0,0,0,0.5);
            backdrop-filter: blur(10px);
            color: white;
            border-radius: 50px;
            font-size: 11px;
            font-weight: 600;
        }

        .news-body {
            padding: 20px;
        }

        .news-date {
            font-size: 12px;
            color: var(--text-muted);
            margin-bottom: 8px;
        }

        .news-title {
            font-size: 18px;
            font-weight: 700;
            margin-bottom: 8px;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .news-excerpt {
            color: var(--text-secondary);
            font-size: 14px;
            display: -webkit-box;
            -webkit-line-clamp: 3;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .news-search {
            display: flex;
            gap: 12px;
            margin-bottom: 30px;
            max-width: 500px;
            margin-left: auto;
            margin-right: auto;
        }

        .search-input {
            flex: 1;
            padding: 12px 20px;
            border: 2px solid var(--border);
            border-radius: 12px;
            font-size: 14px;
            background: var(--bg-card);
            color: var(--text);
            transition: var(--transition);
            font-family: inherit;
        }

        .search-input:focus {
            outline: none;
            border-color: var(--primary);
        }

        /* ==================== ANNOUNCEMENTS ==================== */
        .announcement-list {
            max-width: 800px;
            margin: 0 auto;
            display: flex;
            flex-direction: column;
            gap: 16px;
        }

        .announcement-item {
            background: var(--bg-card);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            padding: 20px 24px;
            display: flex;
            gap: 16px;
            align-items: flex-start;
            transition: var(--transition);
            cursor: pointer;
        }

        .announcement-item:hover {
            border-color: var(--primary);
            box-shadow: var(--shadow);
        }

        .announcement-item.new {
            border-left: 4px solid var(--danger);
            animation: slideInLeft 0.5s ease;
        }

        @keyframes slideInLeft {
            from { opacity: 0; transform: translateX(-20px); }
            to { opacity: 1; transform: translateX(0); }
        }

        .announcement-icon {
            width: 44px;
            height: 44px;
            background: #fff3e0;
            color: #f57c00;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            flex-shrink: 0;
        }

        .announcement-content h4 {
            font-size: 15px;
            margin-bottom: 4px;
        }

        .announcement-content p {
            font-size: 13px;
            color: var(--text-secondary);
        }

        .announcement-meta {
            font-size: 12px;
            color: var(--text-muted);
            margin-top: 6px;
        }

        /* ==================== TEACHERS ==================== */
        .teachers-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            gap: 24px;
        }

        .teacher-card {
            background: var(--bg-card);
            border: 1px solid var(--border);
            border-radius: var(--radius-lg);
            padding: 30px;
            text-align: center;
            transition: var(--transition);
        }

        .teacher-card:hover {
            transform: translateY(-5px);
            box-shadow: var(--shadow-lg);
        }

        .teacher-avatar {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            margin: 0 auto 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 40px;
            color: white;
            font-weight: 700;
        }

        .teacher-name {
            font-size: 17px;
            font-weight: 700;
            margin-bottom: 4px;
        }

        .teacher-subject {
            color: var(--primary);
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 8px;
        }

        .teacher-contact {
            font-size: 12px;
            color: var(--text-muted);
        }

        /* ==================== EXTRACURRICULAR ==================== */
        .ekskul-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 24px;
        }

        .ekskul-card {
            background: var(--bg-card);
            border: 1px solid var(--border);
            border-radius: var(--radius-lg);
            overflow: hidden;
            transition: var(--transition);
        }

        .ekskul-card:hover {
            transform: translateY(-5px);
            box-shadow: var(--shadow-lg);
        }

        .ekskul-img {
            height: 180px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 60px;
            color: white;
        }

        .ekskul-body {
            padding: 20px;
        }

        .ekskul-name {
            font-size: 18px;
            font-weight: 700;
            margin-bottom: 8px;
        }

        .ekskul-desc {
            font-size: 13px;
            color: var(--text-secondary);
            line-height: 1.6;
        }

        .ekskul-schedule {
            margin-top: 12px;
            font-size: 12px;
            color: var(--primary);
            font-weight: 600;
        }

        /* ==================== GALLERY ==================== */
        .gallery-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 16px;
        }

        .gallery-item {
            height: 220px;
            border-radius: var(--radius-lg);
            overflow: hidden;
            cursor: pointer;
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 50px;
            color: white;
            transition: var(--transition);
        }

        .gallery-item:hover {
            transform: scale(1.03);
        }

        .gallery-item::after {
            content: attr(data-title);
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            padding: 30px 16px 16px;
            background: linear-gradient(transparent, rgba(0,0,0,0.8));
            color: white;
            font-size: 14px;
            font-weight: 600;
            transform: translateY(100%);
            transition: var(--transition);
        }

        .gallery-item:hover::after {
            transform: translateY(0);
        }

        /* ==================== LIGHTBOX ==================== */
        .lightbox {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.9);
            z-index: 99999;
            display: flex;
            align-items: center;
            justify-content: center;
            opacity: 0;
            visibility: hidden;
            transition: var(--transition);
        }

        .lightbox.show {
            opacity: 1;
            visibility: visible;
        }

        .lightbox-content {
            text-align: center;
            color: white;
            padding: 20px;
        }

        .lightbox-img {
            max-width: 90vw;
            max-height: 70vh;
            border-radius: 12px;
            background: var(--gradient);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 100px;
            min-width: 300px;
            min-height: 300px;
        }

        .lightbox-title {
            margin-top: 16px;
            font-size: 18px;
        }

        .lightbox-close {
            position: absolute;
            top: 20px;
            right: 20px;
            width: 44px;
            height: 44px;
            background: rgba(255,255,255,0.15);
            border: none;
            border-radius: 50%;
            color: white;
            font-size: 24px;
            cursor: pointer;
            transition: var(--transition);
        }

        .lightbox-close:hover {
            background: rgba(255,255,255,0.3);
        }

        /* ==================== VIDEO ==================== */
        .video-section {
            max-width: 800px;
            margin: 0 auto;
            border-radius: var(--radius-lg);
            overflow: hidden;
            box-shadow: var(--shadow-lg);
            position: relative;
        }

        .video-placeholder {
            width: 100%;
            height: 450px;
            background: linear-gradient(135deg, #0f0c29, #302b63, #24243e);
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            color: white;
            cursor: pointer;
            transition: var(--transition);
        }

        .video-placeholder:hover {
            transform: scale(1.01);
        }

        .play-btn {
            width: 80px;
            height: 80px;
            background: rgba(255,255,255,0.2);
            backdrop-filter: blur(10px);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 32px;
            margin-bottom: 16px;
            transition: var(--transition);
        }

        .video-placeholder:hover .play-btn {
            transform: scale(1.1);
            background: rgba(255,255,255,0.3);
        }

        /* ==================== PPDB ==================== */
        .ppdb-section {
            background: var(--gradient);
            padding: 80px 20px;
            text-align: center;
            color: white;
            position: relative;
            overflow: hidden;
        }

        .ppdb-content {
            position: relative;
            z-index: 2;
            max-width: 700px;
            margin: 0 auto;
        }

        .ppdb-title {
            font-size: clamp(2rem, 4vw, 2.5rem);
            font-weight: 800;
            margin-bottom: 16px;
        }

        .ppdb-desc {
            opacity: 0.9;
            margin-bottom: 30px;
            font-size: 16px;
        }

        .ppdb-form {
            background: rgba(255,255,255,0.15);
            backdrop-filter: blur(20px);
            border-radius: var(--radius-lg);
            padding: 30px;
            max-width: 500px;
            margin: 0 auto;
            border: 1px solid rgba(255,255,255,0.2);
        }

        .form-group {
            margin-bottom: 16px;
            text-align: left;
        }

        .form-group label {
            display: block;
            margin-bottom: 6px;
            font-size: 13px;
            font-weight: 600;
            color: rgba(255,255,255,0.9);
        }

        .form-control {
            width: 100%;
            padding: 12px 16px;
            border: 2px solid rgba(255,255,255,0.3);
            border-radius: 10px;
            background: rgba(255,255,255,0.1);
            color: white;
            font-size: 14px;
            transition: var(--transition);
            font-family: inherit;
        }

        .form-control::placeholder {
            color: rgba(255,255,255,0.5);
        }

        .form-control:focus {
            outline: none;
            border-color: white;
            background: rgba(255,255,255,0.2);
        }

        .form-control-dark {
            border: 2px solid var(--border);
            border-radius: 10px;
            padding: 12px 16px;
            background: var(--bg-card);
            color: var(--text);
            font-size: 14px;
            width: 100%;
            transition: var(--transition);
            font-family: inherit;
        }

        .form-control-dark:focus {
            outline: none;
            border-color: var(--primary);
        }

        select.form-control {
            appearance: none;
        }

        /* ==================== DOWNLOAD ==================== */
        .download-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 20px;
        }

        .download-card {
            background: var(--bg-card);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            padding: 20px;
            display: flex;
            align-items: center;
            gap: 16px;
            transition: var(--transition);
            cursor: pointer;
        }

        .download-card:hover {
            border-color: var(--primary);
            box-shadow: var(--shadow);
            transform: translateY(-2px);
        }

        .download-icon {
            width: 50px;
            height: 50px;
            background: #e3f2fd;
            color: #1a73e8;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            flex-shrink: 0;
        }

        .download-info h4 {
            font-size: 14px;
            margin-bottom: 4px;
        }

        .download-info span {
            font-size: 12px;
            color: var(--text-muted);
        }

        /* ==================== CONTACT ==================== */
        .contact-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 40px;
        }

        .contact-info-list {
            display: flex;
            flex-direction: column;
            gap: 20px;
        }

        .contact-info-item {
            display: flex;
            gap: 16px;
            align-items: flex-start;
        }

        .contact-icon {
            width: 48px;
            height: 48px;
            background: var(--primary-light);
            color: var(--primary);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            flex-shrink: 0;
        }

        .contact-detail h4 {
            font-size: 15px;
            margin-bottom: 4px;
        }

        .contact-detail p {
            font-size: 13px;
            color: var(--text-secondary);
        }

        .map-container {
            width: 100%;
            height: 250px;
            border-radius: var(--radius-lg);
            overflow: hidden;
            margin-top: 24px;
            background: var(--bg-secondary);
            border: 1px solid var(--border);
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--text-muted);
        }

        .contact-form {
            background: var(--bg-card);
            border: 1px solid var(--border);
            border-radius: var(--radius-lg);
            padding: 30px;
        }

        .contact-form h3 {
            margin-bottom: 20px;
            font-size: 20px;
        }

        .contact-form .form-group {
            margin-bottom: 16px;
        }

        .contact-form .form-group label {
            color: var(--text);
            font-size: 13px;
            font-weight: 600;
            display: block;
            margin-bottom: 6px;
        }

        textarea.form-control-dark {
            resize: vertical;
            min-height: 100px;
        }

        /* ==================== LOGIN MODAL ==================== */
        .modal-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.5);
            backdrop-filter: blur(8px);
            z-index: 99999;
            display: flex;
            align-items: center;
            justify-content: center;
            opacity: 0;
            visibility: hidden;
            transition: var(--transition);
            padding: 20px;
        }

        .modal-overlay.show {
            opacity: 1;
            visibility: visible;
        }

        .modal {
            background: var(--bg-card);
            border-radius: var(--radius-lg);
            padding: 36px;
            width: 100%;
            max-width: 440px;
            box-shadow: var(--shadow-xl);
            transform: scale(0.9);
            transition: var(--transition);
            max-height: 90vh;
            overflow-y: auto;
        }

        .modal-overlay.show .modal {
            transform: scale(1);
        }

        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 24px;
        }

        .modal-header h2 {
            font-size: 22px;
        }

        .modal-close {
            width: 36px;
            height: 36px;
            background: var(--bg-secondary);
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 18px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--text);
            transition: var(--transition);
        }

        .modal-close:hover {
            background: var(--danger);
            color: white;
        }

        .role-selector {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 10px;
            margin-bottom: 24px;
        }

        .role-btn {
            padding: 12px;
            border: 2px solid var(--border);
            background: var(--bg);
            border-radius: 10px;
            cursor: pointer;
            text-align: center;
            transition: var(--transition);
            color: var(--text);
            font-family: inherit;
        }

        .role-btn.active {
            border-color: var(--primary);
            background: var(--primary-light);
            color: var(--primary);
        }

        .role-btn span {
            font-size: 24px;
            display: block;
            margin-bottom: 4px;
        }

        .role-btn small {
            font-size: 12px;
            font-weight: 600;
        }

        .login-form .form-group {
            margin-bottom: 16px;
        }

        .login-form label {
            display: block;
            margin-bottom: 6px;
            font-size: 13px;
            font-weight: 600;
            color: var(--text);
        }

        /* ==================== DASHBOARD ==================== */
        .dashboard-container {
            display: none;
            margin-top: var(--nav-height);
            min-height: calc(100vh - var(--nav-height));
        }

        .dashboard-container.show {
            display: flex;
        }

        .dashboard-sidebar {
            width: 260px;
            background: var(--bg-card);
            border-right: 1px solid var(--border);
            padding: 24px 16px;
            min-height: calc(100vh - var(--nav-height));
            flex-shrink: 0;
        }

        .sidebar-profile {
            text-align: center;
            padding-bottom: 20px;
            border-bottom: 1px solid var(--border);
            margin-bottom: 20px;
        }

        .sidebar-avatar {
            width: 70px;
            height: 70px;
            border-radius: 50%;
            background: var(--gradient);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 28px;
            color: white;
            margin: 0 auto 10px;
        }

        .sidebar-name {
            font-weight: 700;
            font-size: 15px;
        }

        .sidebar-role {
            font-size: 12px;
            color: var(--primary);
            font-weight: 600;
        }

        .sidebar-menu {
            list-style: none;
            display: flex;
            flex-direction: column;
            gap: 4px;
        }

        .sidebar-menu a {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 10px 14px;
            text-decoration: none;
            color: var(--text-secondary);
            border-radius: 10px;
            font-size: 13.5px;
            font-weight: 500;
            transition: var(--transition);
        }

        .sidebar-menu a:hover, .sidebar-menu a.active {
            background: var(--primary-light);
            color: var(--primary);
        }

        .sidebar-menu a .menu-icon {
            font-size: 18px;
            width: 24px;
            text-align: center;
        }

        .dashboard-main {
            flex: 1;
            padding: 30px;
            overflow-y: auto;
        }

        .dashboard-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }

        .dashboard-header h2 {
            font-size: 24px;
        }

        .dashboard-cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .dash-card {
            background: var(--bg-card);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            padding: 24px;
            transition: var(--transition);
        }

        .dash-card:hover {
            box-shadow: var(--shadow);
        }

        .dash-card-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 12px;
        }

        .dash-card-icon {
            width: 44px;
            height: 44px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
        }

        .dash-card h3 {
            font-size: 28px;
            font-weight: 800;
        }

        .dash-card p {
            font-size: 13px;
            color: var(--text-secondary);
        }

        .dash-table {
            width: 100%;
            border-collapse: collapse;
            background: var(--bg-card);
            border-radius: var(--radius);
            overflow: hidden;
            border: 1px solid var(--border);
        }

        .dash-table th, .dash-table td {
            padding: 12px 16px;
            text-align: left;
            font-size: 13px;
            border-bottom: 1px solid var(--border);
        }

        .dash-table th {
            background: var(--bg-secondary);
            font-weight: 700;
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: var(--text-secondary);
        }

        .dash-table tr:hover td {
            background: var(--primary-light);
        }

        .badge {
            padding: 3px 10px;
            border-radius: 50px;
            font-size: 11px;
            font-weight: 600;
        }

        .badge-success { background: #e8f5e9; color: #2e7d32; }
        .badge-warning { background: #fff3e0; color: #e65100; }
        .badge-danger { background: #fce4ec; color: #c62828; }
        .badge-info { background: #e3f2fd; color: #1565c0; }

        /* ==================== ADMIN PANEL ==================== */
        .admin-form {
            background: var(--bg-card);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            padding: 24px;
            margin-bottom: 24px;
        }

        .admin-form h3 {
            font-size: 18px;
            margin-bottom: 20px;
            padding-bottom: 12px;
            border-bottom: 1px solid var(--border);
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 16px;
        }

        /* ==================== FOOTER ==================== */
        .footer {
            background: #1a1a2e;
            color: rgba(255,255,255,0.8);
            padding: 60px 20px 30px;
        }

        .footer-grid {
            display: grid;
            grid-template-columns: 2fr 1fr 1fr 1fr;
            gap: 40px;
            max-width: 1200px;
            margin: 0 auto;
        }

        .footer-brand h3 {
            color: white;
            font-size: 20px;
            margin-bottom: 12px;
        }

        .footer-brand p {
            font-size: 13px;
            line-height: 1.8;
        }

        .footer-col h4 {
            color: white;
            font-size: 15px;
            margin-bottom: 16px;
        }

        .footer-col ul {
            list-style: none;
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .footer-col ul a {
            color: rgba(255,255,255,0.6);
            text-decoration: none;
            font-size: 13px;
            transition: var(--transition);
        }

        .footer-col ul a:hover {
            color: white;
        }

        .footer-bottom {
            max-width: 1200px;
            margin: 40px auto 0;
            padding-top: 20px;
            border-top: 1px solid rgba(255,255,255,0.1);
            text-align: center;
            font-size: 13px;
            color: rgba(255,255,255,0.4);
        }

        .social-links {
            display: flex;
            gap: 10px;
            margin-top: 16px;
        }

        .social-link {
            width: 36px;
            height: 36px;
            background: rgba(255,255,255,0.1);
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            text-decoration: none;
            transition: var(--transition);
            font-size: 14px;
        }

        .social-link:hover {
            background: var(--primary);
        }

        /* ==================== TOAST NOTIFICATION ==================== */
        .toast-container {
            position: fixed;
            top: calc(var(--nav-height) + 10px);
            right: 20px;
            z-index: 99998;
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .toast {
            background: var(--bg-card);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            padding: 14px 20px;
            box-shadow: var(--shadow-lg);
            display: flex;
            align-items: center;
            gap: 12px;
            min-width: 300px;
            animation: slideInRight 0.3s ease;
        }

        @keyframes slideInRight {
            from { opacity: 0; transform: translateX(100px); }
            to { opacity: 1; transform: translateX(0); }
        }

        .toast.hiding {
            animation: slideOutRight 0.3s ease forwards;
        }

        @keyframes slideOutRight {
            to { opacity: 0; transform: translateX(100px); }
        }

        .toast-icon {
            font-size: 20px;
        }

        .toast-message {
            font-size: 13px;
            font-weight: 500;
        }

        /* ==================== SCROLL ANIMATIONS ==================== */
        .reveal {
            opacity: 0;
            transform: translateY(40px);
            transition: all 0.8s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .reveal.visible {
            opacity: 1;
            transform: translateY(0);
        }

        .reveal-left {
            opacity: 0;
            transform: translateX(-40px);
            transition: all 0.8s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .reveal-left.visible {
            opacity: 1;
            transform: translateX(0);
        }

        .reveal-right {
            opacity: 0;
            transform: translateX(40px);
            transition: all 0.8s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .reveal-right.visible {
            opacity: 1;
            transform: translateX(0);
        }

        /* ==================== SCROLL TO TOP ==================== */
        .scroll-top {
            position: fixed;
            bottom: 30px;
            right: 30px;
            width: 48px;
            height: 48px;
            background: var(--primary);
            color: white;
            border: none;
            border-radius: 50%;
            font-size: 20px;
            cursor: pointer;
            box-shadow: var(--shadow-lg);
            opacity: 0;
            visibility: hidden;
            transform: translateY(20px);
            transition: var(--transition);
            z-index: 9998;
        }

        .scroll-top.show {
            opacity: 1;
            visibility: visible;
            transform: translateY(0);
        }

        .scroll-top:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(26,115,232,0.4);
        }

        /* ==================== VISI MISI ==================== */
        .visi-misi-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 30px;
            max-width: 900px;
            margin: 0 auto;
        }

        .visi-card, .misi-card {
            background: var(--bg-card);
            border: 1px solid var(--border);
            border-radius: var(--radius-lg);
            padding: 30px;
        }

        .visi-card h3, .misi-card h3 {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 20px;
            margin-bottom: 16px;
            color: var(--primary);
        }

        .misi-card ul {
            list-style: none;
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .misi-card li {
            display: flex;
            gap: 10px;
            align-items: flex-start;
            font-size: 14px;
            color: var(--text-secondary);
            line-height: 1.6;
        }

        .misi-card li::before {
            content: '✓';
            color: var(--secondary);
            font-weight: 700;
            flex-shrink: 0;
        }

        /* ==================== DATA SISWA ==================== */
        .student-stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 16px;
            margin-bottom: 30px;
        }

        .student-stat-card {
            background: var(--bg-card);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            padding: 20px;
            text-align: center;
        }

        /* ==================== RESPONSIVE ==================== */
        @media (max-width: 1024px) {
            .nav-menu {
                display: none;
            }

            .hamburger {
                display: flex;
            }

            .nav-menu.mobile-show {
                display: flex;
                flex-direction: column;
                position: absolute;
                top: var(--nav-height);
                left: 0;
                right: 0;
                background: var(--bg);
                border-bottom: 1px solid var(--border);
                padding: 16px;
                box-shadow: var(--shadow-lg);
                max-height: 80vh;
                overflow-y: auto;
                z-index: 100;
            }

            .nav-menu.mobile-show a, .nav-menu.mobile-show .nav-dropdown-btn {
                padding: 12px 16px;
                width: 100%;
                justify-content: flex-start;
            }

            .nav-dropdown-content {
                position: static;
                opacity: 1;
                visibility: visible;
                transform: none;
                box-shadow: none;
                border: none;
                padding-left: 20px;
                display: none;
            }

            .nav-dropdown.mobile-open .nav-dropdown-content {
                display: flex;
                flex-direction: column;
            }

            .principal-card {
                flex-direction: column;
                text-align: center;
            }

            .principal-info .quote {
                border-left: none;
                padding-left: 0;
                border-top: 3px solid var(--primary);
                padding-top: 16px;
            }

            .contact-grid {
                grid-template-columns: 1fr;
            }

            .footer-grid {
                grid-template-columns: 1fr 1fr;
            }

            .visi-misi-grid {
                grid-template-columns: 1fr;
            }

            .dashboard-sidebar {
                display: none;
            }
        }

        @media (max-width: 640px) {
            .section {
                padding: 50px 16px;
            }

            .news-grid {
                grid-template-columns: 1fr;
            }

            .footer-grid {
                grid-template-columns: 1fr;
            }

            .form-row {
                grid-template-columns: 1fr;
            }

            .notification-panel {
                right: 10px;
                left: 10px;
                width: auto;
            }

            .hero-buttons {
                flex-direction: column;
                align-items: center;
            }

            .video-placeholder {
                height: 250px;
            }
        }
    </style>
</head>
<body>

<!-- Loading Screen -->
<div class="loading-screen" id="loadingScreen">
    <div class="loader"></div>
    <p class="loading-text">Memuat Portal Sekolah...</p>
</div>

<!-- Scroll Progress -->
<div class="scroll-progress" id="scrollProgress"></div>

<!-- Toast Container -->
<div class="toast-container" id="toastContainer"></div>

<!-- Navbar -->
<nav class="navbar" id="navbar">
    <div class="nav-container">
        <a href="#" class="nav-brand" onclick="showMainSite()">
            <div class="nav-logo">K1</div>
            <div class="nav-brand-text">
                <h1>SMKN 1 Percut Sei Tuan</h1>
                <span>Portal Pendidikan Digital</span>
            </div>
        </a>

        <ul class="nav-menu" id="navMenu">
            <li><a href="#beranda" class="active" onclick="showMainSite()">Beranda</a></li>
            <li class="nav-dropdown">
                <button class="nav-dropdown-btn" onclick="toggleMobileDropdown(this)">Profil ▾</button>
                <div class="nav-dropdown-content">
                    <a href="#profil" onclick="closeMobileMenu()">Profil Sekolah</a>
                    <a href="#visi-misi" onclick="closeMobileMenu()">Visi & Misi</a>
                    <a href="#kepala-sekolah" onclick="closeMobileMenu()">Kepala Sekolah</a>
                </div>
            </li>
            <li class="nav-dropdown">
                <button class="nav-dropdown-btn" onclick="toggleMobileDropdown(this)">Data ▾</button>
                <div class="nav-dropdown-content">
                    <a href="#guru" onclick="closeMobileMenu()">Data Guru</a>
                    <a href="#siswa" onclick="closeMobileMenu()">Data Siswa</a>
                </div>
            </li>
            <li><a href="#berita" onclick="closeMobileMenu()">Berita</a></li>
            <li><a href="#pengumuman" onclick="closeMobileMenu()">Pengumuman</a></li>
            <li><a href="#ekskul" onclick="closeMobileMenu()">Ekstrakurikuler</a></li>
            <li><a href="#galeri" onclick="closeMobileMenu()">Galeri</a></li>
            <li><a href="#ppdb" onclick="closeMobileMenu()">PPDB</a></li>
            <li><a href="#download" onclick="closeMobileMenu()">Download</a></li>
            <li><a href="#kontak" onclick="closeMobileMenu()">Kontak</a></li>
        </ul>

        <div class="nav-actions">
            <button class="theme-toggle" onclick="toggleTheme()" title="Toggle Dark Mode" id="themeToggle">🌙</button>
            <button class="notification-bell" onclick="toggleNotifications()" id="notifBell">
                🔔
                <span class="notification-badge" id="notifBadge">3</span>
            </button>
            <button class="btn-login-nav" onclick="openLoginModal()" id="loginBtn">Login</button>
            <button class="hamburger" id="hamburger" onclick="toggleMobileMenu()">
                <span></span>
                <span></span>
                <span></span>
            </button>
        </div>
    </div>
</nav>

<!-- Notification Panel -->
<div class="notification-panel" id="notifPanel">
    <div class="notification-header">
        <h3>🔔 Notifikasi</h3>
        <button class="btn btn-sm" style="background:var(--bg-secondary);color:var(--text);font-size:12px;padding:6px 12px;" onclick="clearNotifications()">Tandai Dibaca</button>
    </div>
    <div class="notification-list" id="notifList">
        <div class="notification-item unread">
            <div class="notif-icon announce">📢</div>
            <div class="notif-content">
                <h4>Pengumuman Ujian Semester</h4>
                <p>Ujian Akhir Semester akan dilaksanakan tanggal 15-22 Desember 2024</p>
                <div class="notif-time">5 menit yang lalu</div>
            </div>
        </div>
        <div class="notification-item unread">
            <div class="notif-icon news">📰</div>
            <div class="notif-content">
                <h4>Berita Baru: Juara Olimpiade Sains</h4>
                <p>Siswa SMK NEGERI 1 PERCUT SEI TUAN meraih medali emas di Olimpiade Sains Nasional</p>
                <div class="notif-time">1 jam yang lalu</div>
            </div>
        </div>
        <div class="notification-item unread">
            <div class="notif-icon info">ℹ️</div>
            <div class="notif-content">
                <h4>Pendaftaran PPDB Dibuka</h4>
                <p>Pendaftaran Peserta Didik Baru tahun ajaran 2025/2026 telah dibuka</p>
                <div class="notif-time">3 jam yang lalu</div>
            </div>
        </div>
    </div>
</div>

<!-- Login Modal -->
<div class="modal-overlay" id="loginModal">
    <div class="modal">
        <div class="modal-header">
            <h2>🔐 Masuk</h2>
            <button class="modal-close" onclick="closeLoginModal()">✕</button>
        </div>
        <div class="role-selector">
            <button class="role-btn active" onclick="selectRole(this, 'siswa')">
                <span>🎓</span>
                <small>Siswa</small>
            </button>
            <button class="role-btn" onclick="selectRole(this, 'guru')">
                <span>👨‍🏫</span>
                <small>Guru</small>
            </button>
            <button class="role-btn" onclick="selectRole(this, 'admin')">
                <span>⚙️</span>
                <small>Admin</small>
            </button>
        </div>
        <form class="login-form" onsubmit="handleLogin(event)">
            <div class="form-group">
                <label>Username / NIS / NIP</label>
                <input type="text" class="form-control-dark" id="loginUsername" placeholder="Masukkan username" required>
            </div>
            <div class="form-group">
                <label>Password</label>
                <input type="password" class="form-control-dark" id="loginPassword" placeholder="Masukkan password" required>
            </div>
            <button type="submit" class="btn btn-solid" style="width:100%;justify-content:center;margin-top:8px;">
                Masuk →
            </button>
        </form>
        <p style="text-align:center;margin-top:16px;font-size:12px;color:var(--text-muted);">
            Demo: username & password = <strong>siswa</strong>, <strong>guru</strong>, atau <strong>admin</strong>
        </p>
    </div>
</div>

<!-- Lightbox -->
<div class="lightbox" id="lightbox" onclick="closeLightbox()">
    <button class="lightbox-close">✕</button>
    <div class="lightbox-content">
        <div class="lightbox-img" id="lightboxImg">🖼️</div>
        <p class="lightbox-title" id="lightboxTitle"></p>
    </div>
</div>

<!-- ==================== MAIN SITE ==================== -->
<div id="mainSite">

    <!-- Hero Section -->
    <section class="hero" id="beranda">
        <div class="hero-particles">
            <div class="particle"></div>
            <div class="particle"></div>
            <div class="particle"></div>
            <div class="particle"></div>
            <div class="particle"></div>
            <div class="particle"></div>
            <div class="particle"></div>
            <div class="particle"></div>
            <div class="particle"></div>
        </div>
        <div class="hero-content">
            <div class="hero-badge">🏫 Terakreditasi A | Sekolah Unggulan SMKN</div>
            <h1 class="hero-title">SMKN 1<br>Percut Sei Tuan</h1>
            <p class="hero-subtitle">Mencetak Generasi Unggul, Berkarakter, dan Berprestasi</p>
            <p class="hero-motto">"SMK BISA - SMK Hebat"</p>
            <div class="hero-buttons">
                <a href="#ppdb" class="btn btn-primary">📝 Daftar PPDB</a>
                <a href="#profil" class="btn btn-outline">🏫 Lihat Profil</a>
            </div>
        </div>
        <div class="hero-scroll-indicator">↓</div>
    </section>

    <!-- Profil Sekolah -->
    <section class="section" id="profil">
        <div class="container">
            <div class="section-header reveal">
                <span class="section-label">Tentang Kami</span>
                <h2 class="section-title">Profil Sekolah</h2>
<p class="section-desc">Mengenal lebih dekat SMKN 1 Percut Sei Tuan sebagai institusi pendidikan unggulan</p>
            </div>
            <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(300px,1fr));gap:24px;" class="reveal">
                <div style="background:var(--bg-card);border:1px solid var(--border);border-radius:var(--radius-lg);padding:30px;">
                    <h3 style="font-size:18px;margin-bottom:12px;">🏫 Sejarah Sekolah</h3>
SMKN 1 Percut Sei Tuan didirikan pada tahun 1985 dengan visi menjadi sekolah terdepan dalam pendidikan berkualitas. Selama lebih dari 39 tahun, kami telah menghasilkan ribuan alumni yang berkontribusi di berbagai bidang, baik nasional maupun internasional.
                </div>
                <div style="background:var(--bg-card);border:1px solid var(--border);border-radius:var(--radius-lg);padding:30px;">
                    <h3 style="font-size:18px;margin-bottom:12px;">🎯 Keunggulan</h3>
                    <ul style="color:var(--text-secondary);font-size:14px;line-height:2;list-style:none;">
                        <li>✅ Akreditasi A dari BAN-SM</li>
                        <li>✅ Laboratorium lengkap (Fisika, Kimia, Biologi, Komputer)</li>
                        <li>✅ Perpustakaan digital modern</li>
                        <li>✅ Program bilingual (Bahasa Indonesia & Inggris)</li>
                        <li>✅ Fasilitas olahraga berstandar nasional</li>
                        <li>✅ E-Learning terintegrasi</li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <!-- Visi & Misi -->
    <section class="section section-alt" id="visi-misi">
        <div class="container">
            <div class="section-header reveal">
                <span class="section-label">Landasan</span>
                <h2 class="section-title">Visi & Misi</h2>
            </div>
            <div class="visi-misi-grid">
                <div class="visi-card reveal-left">
                    <h3>🎯 Visi</h3>
                    <p style="color:var(--text-secondary);font-size:15px;line-height:1.8;">
                        "Terwujudnya peserta didik yang <strong>unggul dalam prestasi</strong>, 
                        <strong>berkarakter mulia</strong>, <strong>berwawasan global</strong>, dan 
                        <strong>beriman kepada Tuhan Yang Maha Esa</strong>"
                    </p>
                </div>
                <div class="misi-card reveal-right">
                    <h3>🚀 Misi</h3>
                    <ul>
                        <li>Menyelenggarakan pendidikan berkualitas tinggi berbasis teknologi</li>
                        <li>Mengembangkan potensi akademik dan non-akademik peserta didik</li>
                        <li>Membentuk karakter religius, disiplin, dan bertanggung jawab</li>
                        <li>Membangun kerjasama dengan berbagai institusi dalam dan luar negeri</li>
                        <li>Menciptakan lingkungan belajar yang kondusif, aman, dan menyenangkan</li>
                        <li>Menghasilkan lulusan yang siap bersaing di era global</li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <!-- Kepala Sekolah -->
    <section class="section" id="kepala-sekolah">
        <div class="container">
            <div class="section-header reveal">
                <span class="section-label">Pimpinan</span>
                <h2 class="section-title">Kepala Sekolah</h2>
                <p class="section-desc">Profil pimpinan yang telah membawa SMK Negeri 1 Percut sei tuan menjadi sekolah unggulan</p>
            </div>

            <div class="principal-tabs reveal" id="principalTabs">
                <button class="principal-tab active" onclick="showPrincipal(0, this)">Saat Ini</button>
                <button class="principal-tab" onclick="showPrincipal(1, this)">2015-2020</button>
                <button class="principal-tab" onclick="showPrincipal(2, this)">2008-2015</button>
                <button class="principal-tab" onclick="showPrincipal(3, this)">2000-2008</button>
            </div>

            <div class="principal-card reveal" id="principalCard">
                <!-- Populated by JS -->
            </div>
        </div>
    </section>

    <!-- Statistics -->
    <section class="section section-alt" id="statistik">
        <div class="container">
            <div class="section-header reveal">
                <span class="section-label">Data Terkini</span>
                <h2 class="section-title">Statistik Sekolah</h2>
            </div>
            <div class="stats-grid reveal">
                <div class="stat-card">
                    <div class="stat-icon blue">🎓</div>
                    <div class="stat-number" data-target="1250">0</div>
                    <div class="stat-label">Total Siswa</div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon green">👨‍🏫</div>
                    <div class="stat-number" data-target="85">0</div>
                    <div class="stat-label">Tenaga Pengajar</div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon orange">🏛️</div>
                    <div class="stat-number" data-target="42">0</div>
                    <div class="stat-label">Ruang Kelas</div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon purple">��</div>
                    <div class="stat-number" data-target="156">0</div>
                    <div class="stat-label">Prestasi</div>
                </div>
            </div>
        </div>
    </section>

    <!-- Data Guru -->
    <section class="section" id="guru">
        <div class="container">
            <div class="section-header reveal">
                <span class="section-label">Tenaga Pengajar</span>
                <h2 class="section-title">Data Guru</h2>
                <p class="section-desc">Guru-guru profesional dan berpengalaman siap membimbing peserta didik</p>
            </div>
            <div class="teachers-grid reveal" id="teachersGrid">
                <!-- Populated by JS -->
            </div>
        </div>
    </section>

    <!-- Data Siswa -->
    <section class="section section-alt" id="siswa">
        <div class="container">
            <div class="section-header reveal">
                <span class="section-label">Peserta Didik</span>
                <h2 class="section-title">Data Siswa</h2>
            </div>
            <div class="student-stats reveal">
                <div class="student-stat-card">
                    <h3 style="font-size:28px;color:var(--primary);">420</h3>
                    <p style="font-size:13px;color:var(--text-secondary);">Kelas X</p>
                </div>
                <div class="student-stat-card">
                    <h3 style="font-size:28px;color:var(--secondary);">415</h3>
                    <p style="font-size:13px;color:var(--text-secondary);">Kelas XI</p>
                </div>
                <div class="student-stat-card">
                    <h3 style="font-size:28px;color:#f57c00;">415</h3>
                    <p style="font-size:13px;color:var(--text-secondary);">Kelas XII</p>
                </div>
                <div class="student-stat-card">
                    <h3 style="font-size:28px;color:#9c27b0;">1250</h3>
                    <p style="font-size:13px;color:var(--text-secondary);">Total Siswa</p>
                </div>
            </div>
            <div style="overflow-x:auto;" class="reveal">
                <table class="dash-table">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>NIS</th>
                            <th>Nama</th>
                            <th>Kelas</th>
                            <th>Jurusan</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody id="studentTable">
                        <!-- Populated by JS -->
                    </tbody>
                </table>
            </div>
        </div>
    </section>

    <!-- Berita Sekolah -->
    <section class="section" id="berita">
        <div class="container">
            <div class="section-header reveal">
                <span class="section-label">Informasi</span>
                <h2 class="section-title">Berita Sekolah</h2>
                <p class="section-desc">Berita terkini seputar kegiatan dan prestasi sekolah</p>
            </div>
            <div class="news-search reveal">
                <input type="text" class="search-input" placeholder="🔍 Cari berita..." oninput="searchNews(this.value)">
            </div>
            <div class="news-grid reveal" id="newsGrid">
                <!-- Populated by JS -->
            </div>
        </div>
    </section>

    <!-- Pengumuman -->
    <section class="section section-alt" id="pengumuman">
        <div class="container">
            <div class="section-header reveal">
                <span class="section-label">Info Penting</span>
                <h2 class="section-title">Pengumuman</h2>
            </div>
            <div class="news-search reveal">
                <input type="text" class="search-input" placeholder="🔍 Cari pengumuman..." oninput="searchAnnouncements(this.value)">
            </div>
            <div class="announcement-list reveal" id="announcementList">
                <!-- Populated by JS -->
            </div>
        </div>
    </section>

    <!-- Ekstrakurikuler -->
    <section class="section" id="ekskul">
        <div class="container">
            <div class="section-header reveal">
                <span class="section-label">Kegiatan</span>
                <h2 class="section-title">Ekstrakurikuler</h2>
                <p class="section-desc">Wadah pengembangan bakat dan minat peserta didik</p>
            </div>
            <div class="ekskul-grid reveal" id="ekskulGrid">
                <!-- Populated by JS -->
            </div>
        </div>
    </section>

    <!-- Galeri -->
    <section class="section section-alt" id="galeri">
        <div class="container">
            <div class="section-header reveal">
                <span class="section-label">Dokumentasi</span>
                <h2 class="section-title">Galeri Sekolah</h2>
            </div>
            <div class="gallery-grid reveal" id="galleryGrid">
                <!-- Populated by JS -->
            </div>
        </div>
    </section>

    <!-- Video Profil -->
    <section class="section" id="video">
        <div class="container">
            <div class="section-header reveal">
                <span class="section-label">Video</span>
                <h2 class="section-title">Video Profil Sekolah</h2>
            </div>
            <div class="video-section reveal">
                <div class="video-placeholder" onclick="playVideo()">
                    <div class="play-btn">▶</div>
                    <p style="font-size:18px;font-weight:600;">Video Profil SMA Negeri 1 Nusantara</p>
                    <p style="font-size:13px;opacity:0.7;margin-top:8px;">Klik untuk memutar video</p>
                </div>
            </div>
        </div>
    </section>

    <!-- PPDB -->
    <section class="ppdb-section" id="ppdb">
        <div class="ppdb-content reveal">
            <h2 class="ppdb-title">📝 Penerimaan Peserta Didik Baru</h2>
            <p class="ppdb-desc">SMKN 1 Percut Sei Tuan — Tahun Ajaran 2025/2026</p>
            <div class="ppdb-form">
                <form onsubmit="handlePPDB(event)">
                    <div class="form-group">
                        <label>Nama Lengkap</label>
                        <input type="text" class="form-control" placeholder="Nama lengkap calon siswa" required>
                    </div>
                    <div class="form-group">
                        <label>Asal Sekolah (SMP)</label>
                        <input type="text" class="form-control" placeholder="Nama SMP asal" required>
                    </div>
                    <div class="form-group">
                        <label>Nomor Telepon</label>
                        <input type="tel" class="form-control" placeholder="08xxxxxxxxxx" required>
                    </div>
                    <div class="form-group">
                        <label>Email</label>
                        <input type="email" class="form-control" placeholder="email@contoh.com" required>
                    </div>
                    <div class="form-group">
                        <label>Jurusan Pilihan</label>
                        <select class="form-control" required>
                            <option value="">-- Pilih Jurusan --</option>
                            <option>IPA (Ilmu Pengetahuan Alam)</option>
                            <option>IPS (Ilmu Pengetahuan Sosial)</option>
                            <option>Bahasa dan Sastra</option>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-primary" style="width:100%;justify-content:center;">
                        Daftar Sekarang 🚀
                    </button>
                </form>
            </div>
        </div>
    </section>

    <!-- Download -->
    <section class="section" id="download">
        <div class="container">
            <div class="section-header reveal">
                <span class="section-label">Unduhan</span>
                <h2 class="section-title">Download Dokumen</h2>
            </div>
            <div class="download-grid reveal">
                <div class="download-card" onclick="showToast('📥 Mengunduh Jadwal Pelajaran...')">
                    <div class="download-icon">📋</div>
                    <div class="download-info">
                        <h4>Jadwal Pelajaran Semester Ganjil</h4>
                        <span>PDF • 2.4 MB • Diperbarui 1 Jul 2024</span>
                    </div>
                </div>
                <div class="download-card" onclick="showToast('📥 Mengunduh Kalender Akademik...')">
                    <div class="download-icon">📅</div>
                    <div class="download-info">
                        <h4>Kalender Akademik 2024/2025</h4>
                        <span>PDF • 1.8 MB • Diperbarui 15 Jun 2024</span>
                    </div>
                </div>
                <div class="download-card" onclick="showToast('📥 Mengunduh Brosur PPDB...')">
                    <div class="download-icon">📄</div>
                    <div class="download-info">
                        <h4>Brosur PPDB 2025/2026</h4>
                        <span>PDF • 3.1 MB • Diperbarui 20 Nov 2024</span>
                    </div>
                </div>
                <div class="download-card" onclick="showToast('📥 Mengunduh Tata Tertib...')">
                    <div class="download-icon">📜</div>
                    <div class="download-info">
                        <h4>Tata Tertib Sekolah</h4>
                        <span>PDF • 0.8 MB • Diperbarui 1 Jul 2024</span>
                    </div>
                </div>
                <div class="download-card" onclick="showToast('📥 Mengunduh Silabus...')">
                    <div class="download-icon">📚</div>
                    <div class="download-info">
                        <h4>Silabus Kurikulum Merdeka</h4>
                        <span>PDF • 5.2 MB • Diperbarui 10 Jul 2024</span>
                    </div>
                </div>
                <div class="download-card" onclick="showToast('📥 Mengunduh Formulir...')">
                    <div class="download-icon">📝</div>
                    <div class="download-info">
                        <h4>Formulir Pendaftaran PPDB</h4>
                        <span>DOCX • 0.5 MB • Diperbarui 20 Nov 2024</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Kontak -->
    <section class="section section-alt" id="kontak">
        <div class="container">
            <div class="section-header reveal">
                <span class="section-label">Hubungi Kami</span>
                <h2 class="section-title">Kontak</h2>
            </div>
            <div class="contact-grid reveal">
                <div>
                    <div class="contact-info-list">
                        <div class="contact-info-item">
                            <div class="contact-icon">📍</div>
                            <div class="contact-detail">
                                <h4>Alamat</h4>
                                <p>jalan kolam no 03 medana estate</p>
                            </div>
                        </div>
                        <div class="contact-info-item">
                            <div class="contact-icon">📞</div>
                            <div class="contact-detail">
                                <h4>Telepon</h4>
                                <p>(022) 1234-5678</p>
                            </div>
                        </div>
                        <div class="contact-info-item">
                            <div class="contact-icon">📧</div>
                            <div class="contact-detail">
                                <h4>Email</h4>
                                <p>info@smakn1percutseituan.sch.id</p>
                            </div>
                        </div>
                        <div class="contact-info-item">
                            <div class="contact-icon">🕐</div>
                            <div class="contact-detail">
                                <h4>Jam Operasional</h4>
                                <p>Senin - Jumat: 07:00 - 16:00 WIB<br>Sabtu: 07:00 - 12:00 WIB</p>
                            </div>
                        </div>
                    </div>
                    <div class="map-container">
                        <iframe src="https://www.google.com/maps/dir/3.6503552,98.8020736/SMK+Negeri+1+Percut+Sei+Tuan,+Jl.+Kolam+No.3,+Kenangan+Baru,+Percut+Sei+Tuan,+Deli+Serdang+Regency,+North+Sumatra+20371/@3.6256341,98.6788256,12z/data=!4m10!4m9!1m1!4e1!1m5!1m1!1s0x303130f87eda05ef:0x36c82e54c5abdd9b!2m2!1d98.720729!2d3.6009172!3e0?entry=ttu&g_ep=EgoyMDI2MDMwNC4xIKXMDSoASAFQAw%3D%3D" width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
                    </div>
                </div>
                <div class="contact-form">
                    <h3>✉�� Kirim Pesan</h3>
                    <form onsubmit="handleContact(event)">
                        <div class="form-group">
                            <label>Nama Lengkap</label>
                            <input type="text" class="form-control-dark" placeholder="Nama Anda" required>
                        </div>
                        <div class="form-group">
                            <label>Email</label>
                            <input type="email" class="form-control-dark" placeholder="email@contoh.com" required>
                        </div>
                        <div class="form-group">
                            <label>Subjek</label>
                            <input type="text" class="form-control-dark" placeholder="Perihal pesan" required>
                        </div>
                        <div class="form-group">
                            <label>Pesan</label>
                            <textarea class="form-control-dark" placeholder="Tulis pesan Anda..." required></textarea>
                        </div>
                        <button type="submit" class="btn btn-solid" style="width:100%;justify-content:center;">
                            Kirim Pesan 📨
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="footer-grid">
            <div class="footer-brand">
<h3>🏫 SMKN 1 Percut Sei Tuan</h3>
                <p>Mencetak generasi unggul, berkarakter, dan berprestasi sejak 1985. Kami berkomitmen memberikan pendidikan terbaik untuk masa depan Indonesia.</p>
                <div class="social-links">
                    <a href="#" class="social-link">📘</a>
                    <a href="#" class="social-link">📷</a>
                    <a href="#" class="social-link">🐦</a>
                    <a href="#" class="social-link">▶️</a>
                </div>
            </div>
            <div class="footer-col">
                <h4>Link Cepat</h4>
                <ul>
                    <li><a href="#beranda">Beranda</a></li>
                    <li><a href="#profil">Profil Sekolah</a></li>
                    <li><a href="#berita">Berita</a></li>
                    <li><a href="#ppdb">PPDB Online</a></li>
                    <li><a href="#kontak">Kontak</a></li>
                </ul>
            </div>
            <div class="footer-col">
                <h4>Akademik</h4>
                <ul>
                    <li><a href="#guru">Data Guru</a></li>
                    <li><a href="#siswa">Data Siswa</a></li>
                    <li><a href="#ekskul">Ekstrakurikuler</a></li>
                    <li><a href="#download">Download</a></li>
                    <li><a href="#galeri">Galeri</a></li>
                </ul>
            </div>
            <div class="footer-col">
                <h4>Kontak</h4>
                <ul>
                    <li><a href="#">📍 Jl. Pendidikan No. 1</a></li>
                    <li><a href="tel:02212345678">📞 (022) 1234-5678</a></li>
                    <li><a href="mailto:info@sman1nusantara.sch.id">📧 info@smkn1percutseituan.sch.id</a></li>
                </ul>
            </div>
        </div>
        <div class="footer-bottom">
            <p>© 2024 SMk Negeri 1 Percut sei tuan. Seluruh hak dilindungi. | Dibuat dengan ❤️ untuk Pendidikan Indonesia</p>
        </div>
    </footer>
</div>

<!-- ==================== DASHBOARDS ==================== -->

<!-- Student Dashboard -->
<div class="dashboard-container" id="dashSiswa">
    <div class="dashboard-sidebar">
        <div class="sidebar-profile">
            <div class="sidebar-avatar">🎓</div>
            <div class="sidebar-name">Ahmad Fauzan</div>
            <div class="sidebar-role">Siswa • Kelas XI IPA 1</div>
        </div>
        <ul class="sidebar-menu">
            <li><a href="#" class="active" onclick="showDashTab('siswa','overview')"><span class="menu-icon">📊</span> Dashboard</a></li>
            <li><a href="#" onclick="showDashTab('siswa','nilai')"><span class="menu-icon">📝</span> Nilai</a></li>
            <li><a href="#" onclick="showDashTab('siswa','absensi')"><span class="menu-icon">📋</span> Absensi</a></li>
            <li><a href="#" onclick="showDashTab('siswa','jadwal')"><span class="menu-icon">📅</span> Jadwal Pelajaran</a></li>
            <li><a href="#" onclick="showDashTab('siswa','materi')"><span class="menu-icon">📚</span> Materi</a></li>
            <li><a href="#" onclick="handleLogout()" style="color:var(--danger)"><span class="menu-icon">🚪</span> Keluar</a></li>
        </ul>
    </div>
    <div class="dashboard-main" id="dashSiswaMain">
        <!-- Populated by JS -->
    </div>
</div>

<!-- Teacher Dashboard -->
<div class="dashboard-container" id="dashGuru">
    <div class="dashboard-sidebar">
        <div class="sidebar-profile">
            <div class="sidebar-avatar">👨‍🏫</div>
            <div class="sidebar-name">Dr. Siti Rahmawati</div>
            <div class="sidebar-role">Guru • Matematika</div>
        </div>
        <ul class="sidebar-menu">
            <li><a href="#" class="active" onclick="showDashTab('guru','overview')"><span class="menu-icon">📊</span> Dashboard</a></li>
            <li><a href="#" onclick="showDashTab('guru','nilai')"><span class="menu-icon">📝</span> Input Nilai</a></li>
            <li><a href="#" onclick="showDashTab('guru','materi')"><span class="menu-icon">📚</span> Upload Materi</a></li>
            <li><a href="#" onclick="showDashTab('guru','pengumuman')"><span class="menu-icon">📢</span> Buat Pengumuman</a></li>
            <li><a href="#" onclick="handleLogout()" style="color:var(--danger)"><span class="menu-icon">🚪</span> Keluar</a></li>
        </ul>
    </div>
    <div class="dashboard-main" id="dashGuruMain">
        <!-- Populated by JS -->
    </div>
</div>

<!-- Admin Dashboard -->
<div class="dashboard-container" id="dashAdmin">
    <div class="dashboard-sidebar">
        <div class="sidebar-profile">
            <div class="sidebar-avatar">⚙️</div>
            <div class="sidebar-name">Administrator</div>
            <div class="sidebar-role">Admin • Super User</div>
        </div>
        <ul class="sidebar-menu">
            <li><a href="#" class="active" onclick="showDashTab('admin','overview')"><span class="menu-icon">📊</span> Dashboard</a></li>
            <li><a href="#" onclick="showDashTab('admin','berita')"><span class="menu-icon">📰</span> Kelola Berita</a></li>
            <li><a href="#" onclick="showDashTab('admin','pengumuman')"><span class="menu-icon">📢</span> Pengumuman</a></li>
            <li><a href="#" onclick="showDashTab('admin','guru')"><span class="menu-icon">👨‍🏫</span> Data Guru</a></li>
            <li><a href="#" onclick="showDashTab('admin','siswa')"><span class="menu-icon">🎓</span> Data Siswa</a></li>
            <li><a href="#" onclick="showDashTab('admin','galeri')"><span class="menu-icon">🖼️</span> Galeri</a></li>
            <li><a href="#" onclick="handleLogout()" style="color:var(--danger)"><span class="menu-icon">🚪</span> Keluar</a></li>
        </ul>
    </div>
    <div class="dashboard-main" id="dashAdminMain">
        <!-- Populated by JS -->
    </div>
</div>

<!-- Scroll to Top -->
<button class="scroll-top" id="scrollTop" onclick="window.scrollTo({top:0,behavior:'smooth'})">↑</button>

<script>
    // ==================== DATA ====================
    const principals = [
        {
            name: "Daulat siregar, M.Pd. M.si",
            period: "2025 - Sekarang",
            emoji: "👨‍💼",
            quote: "Pendidikan bukan hanya tentang mengisi otak dengan ilmu, tetapi juga menyalakan api semangat dalam setiap jiwa peserta didik. Di era digital ini, kita harus mampu menghasilkan lulusan yang tidak hanya cerdas, tetapi juga berkarakter dan siap menghadapi tantangan global.",
            achievements: "Meraih predikat Sekolah Adiwiyata Nasional, meningkatkan rata-rata nilai UN menjadi 85.5, dan membuka program kerjasama internasional dengan 5 sekolah di Asia Tenggara."
        },
        {
            name: "Prof. Hj. Ani Suryani, M.Si.",
            period: "2015 - 2020",
            emoji: "👩‍💼",
            quote: "Setiap anak memiliki potensi luar biasa. Tugas kita sebagai pendidik adalah membantu mereka menemukan dan mengembangkan potensi tersebut. Dengan pendekatan humanis dan teknologi, kita dapat menciptakan generasi pemimpin masa depan.",
            achievements: "Meningkatkan akreditasi dari B ke A, membangun laboratorium komputer modern, dan meraih 50+ prestasi tingkat nasional selama masa kepemimpinan."
        },
        {
            name: "Drs. H. Ahmad Dahlan, M.M.",
            period: "2008 - 2015",
            emoji: "👨‍🎓",
            quote: "Kualitas pendidikan ditentukan oleh kualitas gurunya. Saya selalu mengutamakan pengembangan kompetensi guru sebagai fondasi utama kemajuan sekolah. Guru yang hebat akan menghasilkan siswa yang hebat.",
            achievements: "Membangun perpustakaan modern, merintis program unggulan IPA, dan mengirim siswa ke olimpiade internasional untuk pertama kalinya."
        },
        {
            name: "Dra. Hj. Kartini Mulyani",
            period: "2000 - 2008",
            emoji: "👩‍���",
            quote: "Sekolah harus menjadi rumah kedua bagi siswa. Lingkungan yang nyaman dan mendukung akan membuat proses belajar menjadi lebih efektif dan menyenangkan. Saya percaya pendidikan karakter sama pentingnya dengan pendidikan akademik.",
            achievements: "Merintis program ekstrakurikuler lengkap, membangun lapangan olahraga berstandar, dan menjalin kerjasama dengan 20+ universitas negeri."
        }
    ];

    const teachers = [
        { name: "Dr. Siti Rahmawati, M.Pd.", subject: "Matematika", contact: "siti.r@sman1.sch.id", bg: "linear-gradient(135deg, #667eea, #764ba2)" },
        { name: "Drs. Bambang Supriyadi", subject: "Fisika", contact: "bambang.s@sman1.sch.id", bg: "linear-gradient(135deg, #f093fb, #f5576c)" },
        { name: "Hj. Nur Aini, S.Pd.", subject: "Bahasa Indonesia", contact: "nur.a@sman1.sch.id", bg: "linear-gradient(135deg, #4facfe, #00f2fe)" },
        { name: "Ahmad Rizki, M.Sc.", subject: "Kimia", contact: "ahmad.r@sman1.sch.id", bg: "linear-gradient(135deg, #43e97b, #38f9d7)" },
        { name: "Dewi Lestari, S.Pd.", subject: "Bahasa Inggris", contact: "dewi.l@sman1.sch.id", bg: "linear-gradient(135deg, #fa709a, #fee140)" },
        { name: "Ir. Hendra Wijaya, M.T.", subject: "Informatika", contact: "hendra.w@sman1.sch.id", bg: "linear-gradient(135deg, #a18cd1, #fbc2eb)" },
        { name: "Dra. Ratna Sari, M.Pd.", subject: "Biologi", contact: "ratna.s@sman1.sch.id", bg: "linear-gradient(135deg, #ffecd2, #fcb69f)" },
        { name: "H. Usman Hakim, S.Ag.", subject: "Pendidikan Agama", contact: "usman.h@sman1.sch.id", bg: "linear-gradient(135deg, #89f7fe, #66a6ff)" }
    ];

    const students = [
        { nis: "20240001", name: "Ahmad Fauzan", kelas: "XI IPA 1", jurusan: "IPA", status: "Aktif" },
        { nis: "20240002", name: "Siti Nurhaliza", kelas: "XI IPA 2", jurusan: "IPA", status: "Aktif" },
        { nis: "20240003", name: "Budi Setiawan", kelas: "XI IPS 1", jurusan: "IPS", status: "Aktif" },
        { nis: "20240004", name: "Rina Marlina", kelas: "X IPA 1", jurusan: "IPA", status: "Aktif" },
        { nis: "20240005", name: "Dimas Prasetyo", kelas: "XII IPA 1", jurusan: "IPA", status: "Aktif" },
        { nis: "20240006", name: "Anisa Putri", kelas: "XII IPS 2", jurusan: "IPS", status: "Cuti" },
        { nis: "20240007", name: "Rizky Ramadhan", kelas: "X IPA 3", jurusan: "IPA", status: "Aktif" },
        { nis: "20240008", name: "Maya Sari", kelas: "XI Bahasa", jurusan: "Bahasa", status: "Aktif" }
    ];

    let newsData = [
        { id: 1, title: "Siswa Raih Medali Emas Olimpiade Sains Nasional", category: "Prestasi", date: "15 Nov 2024", emoji: "🏆", excerpt: "Tim Olimpiade Sains SMA Negeri 1 Nusantara berhasil meraih medali emas dalam ajang Olimpiade Sains Nasional 2024 yang diadakan di Jakarta." },
        { id: 2, title: "Workshop Kurikulum Merdeka untuk Seluruh Guru", category: "Akademik", date: "12 Nov 2024", emoji: "📖", excerpt: "Sekolah mengadakan workshop intensif implementasi Kurikulum Merdeka dengan menghadirkan narasumber dari Kemendikbudristek." },
        { id: 3, title: "Juara 1 Lomba Debat Bahasa Inggris Tingkat Provinsi", category: "Prestasi", date: "8 Nov 2024", emoji: "🎤", excerpt: "Tim debat bahasa Inggris berhasil menjuarai kompetisi tingkat provinsi dan berhak mewakili Jawa Barat di tingkat nasional." },
        { id: 4, title: "Peresmian Laboratorium Robotika Modern", category: "Fasilitas", date: "1 Nov 2024", emoji: "🤖", excerpt: "Gubernur Jawa Barat meresmikan laboratorium robotika berstandar internasional yang dilengkapi peralatan canggih." },
        { id: 5, title: "Program Pertukaran Pelajar ke Jepang", category: "Internasional", date: "25 Okt 2024", emoji: "✈️", excerpt: "10 siswa terpilih akan mengikuti program pertukaran pelajar selama 2 minggu di Jepang pada bulan Januari 2025." },
        { id: 6, title: "Festival Seni Budaya Nusantara 2024", category: "Kegiatan", date: "20 Okt 2024", emoji: "🎭", excerpt: "Festival seni budaya tahunan digelar dengan menampilkan berbagai pertunjukan seni dari seluruh siswa." }
    ];

    let announcementsData = [
        { id: 1, title: "Jadwal Ujian Akhir Semester Ganjil 2024", content: "UAS akan dilaksanakan tanggal 15-22 Desember 2024. Seluruh siswa wajib mempersiapkan diri dengan baik.", date: "20 Nov 2024", isNew: true },
        { id: 2, title: "Pendaftaran PPDB 2025/2026 Resmi Dibuka", content: "Pendaftaran peserta didik baru untuk tahun ajaran 2025/2026 telah dibuka secara online. Kuota terbatas!", date: "18 Nov 2024", isNew: true },
        { id: 3, title: "Libur Akhir Semester Ganjil", content: "Libur semester ganjil akan berlangsung dari tanggal 23 Desember 2024 hingga 5 Januari 2025.", date: "15 Nov 2024", isNew: false },
        { id: 4, title: "Rapat Orang Tua/Wali Murid", content: "Rapat pembagian rapor akan diadakan pada tanggal 22 Desember 2024 pukul 08:00 WIB.", date: "10 Nov 2024", isNew: false },
        { id: 5, title: "Vaksinasi COVID-19 Booster untuk Siswa", content: "Vaksinasi booster akan dilakukan di sekolah pada tanggal 5 Desember 2024. Harap membawa kartu vaksin.", date: "5 Nov 2024", isNew: false }
    ];

    const extracurriculars = [
        { name: "Pramuka", emoji: "⛺", bg: "linear-gradient(135deg, #11998e, #38ef7d)", desc: "Kegiatan kepanduan yang melatih kedisiplinan, kepemimpinan, dan kecintaan terhadap alam.", schedule: "Jumat, 14:00 - 16:00" },
        { name: "Basket", emoji: "🏀", bg: "linear-gradient(135deg, #fc5c7d, #6a82fb)", desc: "Tim basket sekolah yang telah menjuarai berbagai turnamen tingkat kota dan provinsi.", schedule: "Selasa & Kamis, 15:00 - 17:00" },
        { name: "Futsal", emoji: "⚽", bg: "linear-gradient(135deg, #00b09b, #96c93d)", desc: "Wadah pengembangan bakat futsal dengan pelatih profesional berlisensi nasional.", schedule: "Senin & Rabu, 15:00 - 17:00" },
        { name: "Paskibra", emoji: "🚩", bg: "linear-gradient(135deg, #eb3349, #f45c43)", desc: "Pasukan pengibar bendera yang melatih kedisiplinan dan jiwa patriotisme.", schedule: "Rabu, 14:00 - 16:30" },
        { name: "PMR", emoji: "🏥", bg: "linear-gradient(135deg, #c94b4b, #4b134f)", desc: "Palang Merah Remaja yang melatih keterampilan P3K dan kepedulian sosial.", schedule: "Sabtu, 08:00 - 10:00" },
        { name: "Robotika", emoji: "🤖", bg: "linear-gradient(135deg, #4776e6, #8e54e9)", desc: "Klub robotika yang mengembangkan kreativitas dan kemampuan teknologi siswa.", schedule: "Selasa, 14:00 - 16:00" },
        { name: "Paduan Suara", emoji: "🎵", bg: "linear-gradient(135deg, #f2994a, #f2c94c)", desc: "Kelompok paduan suara yang sering tampil di berbagai acara sekolah dan lomba.", schedule: "Kamis, 14:00 - 15:30" },
        { name: "English Club", emoji: "🇬🇧", bg: "linear-gradient(135deg, #2193b0, #6dd5ed)", desc: "Klub bahasa Inggris untuk meningkatkan kemampuan berbicara dan menulis.", schedule: "Jumat, 14:00 - 15:30" },
        { name: "Jurnalistik", emoji: "📰", bg: "linear-gradient(135deg, #834d9b, #d04ed6)", desc: "Majalah dan media sekolah yang melatih kemampuan menulis dan jurnalistik.", schedule: "Senin, 14:00 - 15:30" }
    ];

    const galleryItems = [
        { emoji: "🏫", title: "Gedung Utama Sekolah", bg: "linear-gradient(135deg, #667eea, #764ba2)" },
        { emoji: "🧪", title: "Laboratorium IPA", bg: "linear-gradient(135deg, #f093fb, #f5576c)" },
        { emoji: "📚", title: "Perpustakaan Digital", bg: "linear-gradient(135deg, #4facfe, #00f2fe)" },
        { emoji: "🏆", title: "Piala & Prestasi", bg: "linear-gradient(135deg, #43e97b, #38f9d7)" },
        { emoji: "🎭", title: "Pentas Seni 2024", bg: "linear-gradient(135deg, #fa709a, #fee140)" },
        { emoji: "⚽", title: "Turnamen Olahraga", bg: "linear-gradient(135deg, #a18cd1, #fbc2eb)" },
        { emoji: "🎓", title: "Wisuda Angkatan 2024", bg: "linear-gradient(135deg, #ffecd2, #fcb69f)" },
        { emoji: "💻", title: "Lab Komputer", bg: "linear-gradient(135deg, #89f7fe, #66a6ff)" },
        { emoji: "🌿", title: "Taman Sekolah", bg: "linear-gradient(135deg, #96fbc4, #f9f586)" }
    ];

    let currentRole = '';

    // ==================== INITIALIZATION ====================
    window.addEventListener('load', () => {
        setTimeout(() => {
            document.getElementById('loadingScreen').classList.add('hidden');
        }, 1500);

        renderPrincipal(0);
        renderTeachers();
        renderStudents();
        renderNews();
        renderAnnouncements();
        renderEkskul();
        renderGallery();
        initScrollAnimations();
        initCounters();

        // Simulate real-time notifications
        setTimeout(() => {
            addNewAnnouncement({
                id: 100,
                title: "🔴 LIVE: Pengumuman Terbaru dari Kepala Sekolah",
                content: "Mulai semester depan, sekolah akan menerapkan program literasi digital wajib.",
                date: "Baru saja",
                isNew: true
            });
        }, 10000);

        setTimeout(() => {
            addNewNews({
                id: 100,
                title: "BREAKING: Tim Robotika Lolos ke Kompetisi Internasional!",
                category: "Prestasi",
                date: "Baru saja",
                emoji: "🤖",
                excerpt: "Tim robotika SMA Negeri 1 Nusantara berhasil lolos seleksi dan akan berkompetisi di World Robot Olympiad 2025."
            });
        }, 20000);
    });

    // ==================== RENDERING FUNCTIONS ====================
    function renderPrincipal(index) {
        const p = principals[index];
        document.getElementById('principalCard').innerHTML = `
            <div class="principal-img" style="font-size:80px;">${p.emoji}</div>
            <div class="principal-info">
                <h3>${p.name}</h3>
                <p class="position">Kepala Sekolah • ${p.period}</p>
                <div class="quote">"${p.quote}"</div>
                <p style="font-size:14px;color:var(--text-secondary);"><strong>Pencapaian:</strong> ${p.achievements}</p>
            </div>
        `;
    }

    function showPrincipal(index, btn) {
        document.querySelectorAll('.principal-tab').forEach(t => t.classList.remove('active'));
        btn.classList.add('active');
        const card = document.getElementById('principalCard');
        card.style.opacity = '0';
        card.style.transform = 'translateY(20px)';
        setTimeout(() => {
            renderPrincipal(index);
            card.style.opacity = '1';
            card.style.transform = 'translateY(0)';
        }, 300);
    }

    function renderTeachers() {
        const grid = document.getElementById('teachersGrid');
        grid.innerHTML = teachers.map(t => `
            <div class="teacher-card">
                <div class="teacher-avatar" style="background:${t.bg};">${t.name.charAt(0)}</div>
                <div class="teacher-name">${t.name}</div>
                <div class="teacher-subject">${t.subject}</div>
                <div class="teacher-contact">📧 ${t.contact}</div>
            </div>
        `).join('');
    }

    function renderStudents() {
        const tbody = document.getElementById('studentTable');
        tbody.innerHTML = students.map((s, i) => `
            <tr>
                <td>${i + 1}</td>
                <td>${s.nis}</td>
                <td>${s.name}</td>
                <td>${s.kelas}</td>
                <td>${s.jurusan}</td>
                <td><span class="badge ${s.status === 'Aktif' ? 'badge-success' : 'badge-warning'}">${s.status}</span></td>
            </tr>
        `).join('');
    }

    function renderNews(filter = '') {
        const grid = document.getElementById('newsGrid');
        const filtered = newsData.filter(n =>
            n.title.toLowerCase().includes(filter.toLowerCase()) ||
            n.category.toLowerCase().includes(filter.toLowerCase())
        );
        grid.innerHTML = filtered.map(n => `
            <div class="news-card" onclick="showToast('📰 Membaca: ${n.title}')">
                <div class="news-img" style="background:linear-gradient(135deg,#1a73e8,#34a853);">
                    <span>${n.emoji}</span>
                    <span class="news-category">${n.category}</span>
                </div>
                <div class="news-body">
                    <div class="news-date">📅 ${n.date}</div>
                    <h3 class="news-title">${n.title}</h3>
                    <p class="news-excerpt">${n.excerpt}</p>
                </div>
            </div>
        `).join('');
    }

    function renderAnnouncements(filter = '') {
        const list = document.getElementById('announcementList');
        const filtered = announcementsData.filter(a =>
            a.title.toLowerCase().includes(filter.toLowerCase()) ||
            a.content.toLowerCase().includes(filter.toLowerCase())
        );
        list.innerHTML = filtered.map(a => `
            <div class="announcement-item ${a.isNew ? 'new' : ''}">
                <div class="announcement-icon">${a.isNew ? '🔴' : '📢'}</div>
                <div class="announcement-content">
                    <h4>${a.title}</h4>
                    <p>${a.content}</p>
                    <div class="announcement-meta">📅 ${a.date}</div>
                </div>
            </div>
        `).join('');
    }

    function renderEkskul() {
        const grid = document.getElementById('ekskulGrid');
        grid.innerHTML = extracurriculars.map(e => `
            <div class="ekskul-card">
                <div class="ekskul-img" style="background:${e.bg};">${e.emoji}</div>
                <div class="ekskul-body">
                    <h3 class="ekskul-name">${e.name}</h3>
                    <p class="ekskul-desc">${e.desc}</p>
                    <p class="ekskul-schedule">📅 ${e.schedule}</p>
                </div>
            </div>
        `).join('');
    }

    function renderGallery() {
        const grid = document.getElementById('galleryGrid');
        grid.innerHTML = galleryItems.map(g => `
            <div class="gallery-item" style="background:${g.bg};" data-title="${g.title}" onclick="openLightbox('${g.emoji}','${g.title}')">
                ${g.emoji}
            </div>
        `).join('');
    }

    // ==================== SEARCH ====================
    function searchNews(query) { renderNews(query); }
    function searchAnnouncements(query) { renderAnnouncements(query); }

    // ==================== REAL-TIME FEATURES ====================
    function addNewAnnouncement(announcement) {
        announcementsData.unshift(announcement);
        renderAnnouncements();
        updateNotifBadge();
        showToast('📢 Pengumuman baru: ' + announcement.title);

        const notifList = document.getElementById('notifList');
        const newNotif = document.createElement('div');
        newNotif.className = 'notification-item unread';
        newNotif.innerHTML = `
            <div class="notif-icon announce">📢</div>
            <div class="notif-content">
                <h4>${announcement.title}</h4>
                <p>${announcement.content}</p>
                <div class="notif-time">Baru saja</div>
            </div>
        `;
        notifList.insertBefore(newNotif, notifList.firstChild);
    }

    function addNewNews(news) {
        newsData.unshift(news);
        renderNews();
        updateNotifBadge();
        showToast('📰 Berita baru: ' + news.title);

        const notifList = document.getElementById('notifList');
        const newNotif = document.createElement('div');
        newNotif.className = 'notification-item unread';
        newNotif.innerHTML = `
            <div class="notif-icon news">📰</div>
            <div class="notif-content">
                <h4>${news.title}</h4>
                <p>${news.excerpt}</p>
                <div class="notif-time">Baru saja</div>
            </div>
        `;
        notifList.insertBefore(newNotif, notifList.firstChild);
    }

    function updateNotifBadge() {
        const badge = document.getElementById('notifBadge');
        let count = parseInt(badge.textContent) + 1;
        badge.textContent = count;
    }

    // ==================== LIGHTBOX ====================
    function openLightbox(emoji, title) {
        document.getElementById('lightboxImg').textContent = emoji;
        document.getElementById('lightboxTitle').textContent = title;
        document.getElementById('lightbox').classList.add('show');
        document.body.style.overflow = 'hidden';
    }

    function closeLightbox() {
        document.getElementById('lightbox').classList.remove('show');
        document.body.style.overflow = '';
    }

    // ==================== TOAST ====================
    function showToast(message) {
        const container = document.getElementById('toastContainer');
        const toast = document.createElement('div');
        toast.className = 'toast';
        toast.innerHTML = `<span class="toast-icon">🔔</span><span class="toast-message">${message}</span>`;
        container.appendChild(toast);
        setTimeout(() => {
            toast.classList.add('hiding');
            setTimeout(() => toast.remove(), 300);
        }, 4000);
    }

    // ==================== THEME ====================
    function toggleTheme() {
        const html = document.documentElement;
        const btn = document.getElementById('themeToggle');
        if (html.getAttribute('data-theme') === 'dark') {
            html.setAttribute('data-theme', 'light');
            btn.textContent = '🌙';
        } else {
            html.setAttribute('data-theme', 'dark');
            btn.textContent = '☀️';
        }
    }

    // ==================== NOTIFICATIONS ====================
    function toggleNotifications() {
        document.getElementById('notifPanel').classList.toggle('show');
    }

    function clearNotifications() {
        document.querySelectorAll('.notification-item').forEach(i => i.classList.remove('unread'));
        document.getElementById('notifBadge').textContent = '0';
        showToast('✅ Semua notifikasi telah ditandai dibaca');
    }

    document.addEventListener('click', (e) => {
        if (!e.target.closest('#notifBell') && !e.target.closest('#notifPanel')) {
            document.getElementById('notifPanel').classList.remove('show');
        }
    });

    // ==================== MOBILE MENU ====================
    function toggleMobileMenu() {
        document.getElementById('hamburger').classList.toggle('active');
        document.getElementById('navMenu').classList.toggle('mobile-show');
    }

    function closeMobileMenu() {
        document.getElementById('hamburger').classList.remove('active');
        document.getElementById('navMenu').classList.remove('mobile-show');
    }

    function toggleMobileDropdown(btn) {
        if (window.innerWidth <= 1024) {
            btn.closest('.nav-dropdown').classList.toggle('mobile-open');
        }
    }

    // ==================== SCROLL ====================
    window.addEventListener('scroll', () => {
        // Navbar
        document.getElementById('navbar').classList.toggle('scrolled', window.scrollY > 50);

        // Scroll progress
        const totalHeight = document.documentElement.scrollHeight - window.innerHeight;
        const progress = (window.scrollY / totalHeight) * 100;
        document.getElementById('scrollProgress').style.width = progress + '%';

        // Scroll to top
        document.getElementById('scrollTop').classList.toggle('show', window.scrollY > 500);

        // Active nav link
        const sections = document.querySelectorAll('section[id]');
        sections.forEach(s => {
            const top = s.offsetTop - 100;
            const bottom = top + s.offsetHeight;
            const id = s.getAttribute('id');
            const link = document.querySelector(`.nav-menu a[href="#${id}"]`);
            if (link) {
                link.classList.toggle('active', window.scrollY >= top && window.scrollY < bottom);
            }
        });
    });

    // ==================== SCROLL ANIMATIONS ====================
    function initScrollAnimations() {
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('visible');
                }
            });
        }, { threshold: 0.1, rootMargin: '0px 0px -50px 0px' });

        document.querySelectorAll('.reveal, .reveal-left, .reveal-right').forEach(el => {
            observer.observe(el);
        });
    }

    // ==================== COUNTER ANIMATION ====================
    function initCounters() {
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const counters = entry.target.querySelectorAll('.stat-number');
                    counters.forEach(counter => {
                        const target = parseInt(counter.getAttribute('data-target'));
                        const duration = 2000;
                        const step = target / (duration / 16);
                        let current = 0;
                        const timer = setInterval(() => {
                            current += step;
                            if (current >= target) {
                                counter.textContent = target + '+';
                                clearInterval(timer);
                            } else {
                                counter.textContent = Math.floor(current);
                            }
                        }, 16);
                    });
                    observer.unobserve(entry.target);
                }
            });
        }, { threshold: 0.5 });

        const statsSection = document.querySelector('.stats-grid');
        if (statsSection) observer.observe(statsSection);
    }

    // ==================== LOGIN / AUTH ====================
    function openLoginModal() {
        document.getElementById('loginModal').classList.add('show');
        document.body.style.overflow = 'hidden';
    }

    function closeLoginModal() {
        document.getElementById('loginModal').classList.remove('show');
        document.body.style.overflow = '';
    }

    function selectRole(btn, role) {
        document.querySelectorAll('.role-btn').forEach(b => b.classList.remove('active'));
        btn.classList.add('active');
        currentRole = role;
    }

    function handleLogin(e) {
        e.preventDefault();
        const username = document.getElementById('loginUsername').value;
        const password = document.getElementById('loginPassword').value;

        // Simple demo auth
        const validCredentials = {
            'siswa': 'siswa',
            'guru': 'guru',
            'admin': 'admin'
        };

        if (validCredentials[username] === password) {
            currentRole = username;
            closeLoginModal();
            showDashboard(currentRole);
            showToast(`✅ Selamat datang, ${username}!`);
            document.getElementById('loginBtn').textContent = '📊 Dashboard';
            document.getElementById('loginBtn').onclick = () => showDashboard(currentRole);
        } else {
            showToast('❌ Username atau password salah! Gunakan: siswa/guru/admin');
        }
    }

    function handleLogout() {
        currentRole = '';
        showMainSite();
        document.getElementById('loginBtn').textContent = 'Login';
        document.getElementById('loginBtn').onclick = openLoginModal;
        showToast('👋 Anda telah keluar');
    }

    function showMainSite() {
        document.getElementById('mainSite').style.display = '';
        document.getElementById('dashSiswa').classList.remove('show');
        document.getElementById('dashGuru').classList.remove('show');
        document.getElementById('dashAdmin').classList.remove('show');
    }

    function showDashboard(role) {
        document.getElementById('mainSite').style.display = 'none';
        document.getElementById('dashSiswa').classList.remove('show');
        document.getElementById('dashGuru').classList.remove('show');
        document.getElementById('dashAdmin').classList.remove('show');

        if (role === 'siswa') {
            document.getElementById('dashSiswa').classList.add('show');
            showDashTab('siswa', 'overview');
        } else if (role === 'guru') {
            document.getElementById('dashGuru').classList.add('show');
            showDashTab('guru', 'overview');
        } else if (role === 'admin') {
            document.getElementById('dashAdmin').classList.add('show');
            showDashTab('admin', 'overview');
        }

        window.scrollTo({ top: 0 });
    }

    // ==================== DASHBOARD TABS ====================
    function showDashTab(role, tab) {
        // Update active menu
        const sidebar = document.getElementById(`dash${role.charAt(0).toUpperCase() + role.slice(1)}`);
        sidebar.querySelectorAll('.sidebar-menu a').forEach(a => a.classList.remove('active'));
        event.target.closest('a')?.classList.add('active');

        const main = document.getElementById(`dash${role.charAt(0).toUpperCase() + role.slice(1)}Main`);

        if (role === 'siswa') {
            switch(tab) {
                case 'overview':
                    main.innerHTML = `
                        <div class="dashboard-header">
                            <h2>📊 Dashboard Siswa</h2>
                            <span style="color:var(--text-muted);">Selamat datang, Ahmad Fauzan!</span>
                        </div>
                        <div class="dashboard-cards">
                            <div class="dash-card">
                                <div class="dash-card-header"><span style="font-size:12px;color:var(--text-muted);">Rata-rata Nilai</span><div class="dash-card-icon" style="background:#e8f5e9;color:#2e7d32;">📊</div></div>
                                <h3 style="color:var(--secondary);">87.5</h3>
                                <p>Semester Ganjil 2024</p>
                            </div>
                            <div class="dash-card">
                                <div class="dash-card-header"><span style="font-size:12px;color:var(--text-muted);">Kehadiran</span><div class="dash-card-icon" style="background:#e3f2fd;color:#1a73e8;">📋</div></div>
                                <h3 style="color:var(--primary);">95%</h3>
                                <p>112 dari 118 hari</p>
                            </div>
                            <div class="dash-card">
                                <div class="dash-card-header"><span style="font-size:12px;color:var(--text-muted);">Peringkat</span><div class="dash-card-icon" style="background:#fff3e0;color:#f57c00;">🏆</div></div>
                                <h3 style="color:#f57c00;">3</h3>
                                <p>dari 36 siswa</p>
                            </div>
                            <div class="dash-card">
                                <div class="dash-card-header"><span style="font-size:12px;color:var(--text-muted);">Tugas Pending</span><div class="dash-card-icon" style="background:#fce4ec;color:#c62828;">📝</div></div>
                                <h3 style="color:var(--danger);">4</h3>
                                <p>Harus segera dikumpulkan</p>
                            </div>
                        </div>
                        <h3 style="margin-bottom:16px;">📅 Jadwal Hari Ini</h3>
                        <table class="dash-table">
                            <thead><tr><th>Jam</th><th>Mata Pelajaran</th><th>Guru</th><th>Ruang</th></tr></thead>
                            <tbody>
                                <tr><td>07:00-08:30</td><td>Matematika</td><td>Dr. Siti Rahmawati</td><td>XI IPA 1</td></tr>
                                <tr><td>08:30-10:00</td><td>Fisika</td><td>Drs. Bambang S.</td><td>Lab Fisika</td></tr>
                                <tr><td>10:15-11:45</td><td>Bahasa Inggris</td><td>Dewi Lestari</td><td>XI IPA 1</td></tr>
                                <tr><td>12:30-14:00</td><td>Kimia</td><td>Ahmad Rizki</td><td>Lab Kimia</td></tr>
                            </tbody>
                        </table>
                    `;
                    break;
                case 'nilai':
                    main.innerHTML = `
                        <div class="dashboard-header"><h2>📝 Nilai Akademik</h2></div>
                        <table class="dash-table">
                            <thead><tr><th>Mata Pelajaran</th><th>Tugas</th><th>UTS</th><th>UAS</th><th>Rata-rata</th><th>Predikat</th></tr></thead>
                            <tbody>
                                <tr><td>Matematika</td><td>88</td><td>85</td><td>90</td><td>87.7</td><td><span class="badge badge-success">A</span></td></tr>
                                <tr><td>Fisika</td><td>82</td><td>80</td><td>85</td><td>82.3</td><td><span class="badge badge-success">A-</span></td></tr>
                                <tr><td>Kimia</td><td>90</td><td>88</td><td>92</td><td>90.0</td><td><span class="badge badge-success">A</span></td></tr>
                                <tr><td>Biologi</td><td>85</td><td>83</td><td>87</td><td>85.0</td><td><span class="badge badge-success">A</span></td></tr>
                                <tr><td>B. Indonesia</td><td>78</td><td>80</td><td>82</td><td>80.0</td><td><span class="badge badge-info">B+</span></td></tr>
                                <tr><td>B. Inggris</td><td>92</td><td>90</td><td>95</td><td>92.3</td><td><span class="badge badge-success">A+</span></td></tr>
                                <tr><td>Informatika</td><td>95</td><td>92</td><td>98</td><td>95.0</td><td><span class="badge badge-success">A+</span></td></tr>
                            </tbody>
                        </table>
                    `;
                    break;
                case 'absensi':
                    main.innerHTML = `
                        <div class="dashboard-header"><h2>📋 Rekap Absensi</h2></div>
                        <div class="dashboard-cards">
                            <div class="dash-card"><h3 style="color:var(--secondary);">112</h3><p>Hari Hadir</p></div>
                            <div class="dash-card"><h3 style="color:#f57c00;">3</h3><p>Hari Izin</p></div>
                            <div class="dash-card"><h3 style="color:var(--danger);">2</h3><p>Hari Sakit</p></div>
                            <div class="dash-card"><h3 style="color:#9c27b0;">1</h3><p>Tanpa Keterangan</p></div>
                        </div>
                        <table class="dash-table">
                            <thead><tr><th>Tanggal</th><th>Status</th><th>Keterangan</th></tr></thead>
                            <tbody>
                                <tr><td>20 Nov 2024</td><td><span class="badge badge-success">Hadir</span></td><td>-</td></tr>
                                <tr><td>19 Nov 2024</td><td><span class="badge badge-success">Hadir</span></td><td>-</td></tr>
                                <tr><td>18 Nov 2024</td><td><span class="badge badge-warning">Izin</span></td><td>Acara keluarga</td></tr>
                                <tr><td>15 Nov 2024</td><td><span class="badge badge-success">Hadir</span></td><td>-</td></tr>
                                <tr><td>14 Nov 2024</td><td><span class="badge badge-danger">Sakit</span></td><td>Surat dokter terlampir</td></tr>
                            </tbody>
                        </table>
                    `;
                    break;
                case 'jadwal':
                    main.innerHTML = `
                        <div class="dashboard-header"><h2>📅 Jadwal Pelajaran</h2></div>
                        <table class="dash-table">
                            <thead><tr><th>Jam</th><th>Senin</th><th>Selasa</th><th>Rabu</th><th>Kamis</th><th>Jumat</th></tr></thead>
                            <tbody>
                                <tr><td><strong>07:00-08:30</strong></td><td>Matematika</td><td>Fisika</td><td>Kimia</td><td>Biologi</td><td>B. Indonesia</td></tr>
                                <tr><td><strong>08:30-10:00</strong></td><td>B. Inggris</td><td>Matematika</td><td>Fisika</td><td>Kimia</td><td>PAI</td></tr>
                                <tr><td><strong>10:15-11:45</strong></td><td>Informatika</td><td>B. Indonesia</td><td>B. Inggris</td><td>Informatika</td><td>Seni Budaya</td></tr>
                                <tr><td><strong>12:30-14:00</strong></td><td>PKn</td><td>Sejarah</td><td>Penjas</td><td>Prakarya</td><td>-</td></tr>
                            </tbody>
                        </table>
                    `;
                    break;
                case 'materi':
                    main.innerHTML = `
                        <div class="dashboard-header"><h2>📚 Materi Pembelajaran</h2></div>
                        <div class="download-grid">
                            <div class="download-card" onclick="showToast('📥 Mengunduh materi...')">
                                <div class="download-icon">📐</div>
                                <div class="download-info"><h4>Matematika - Kalkulus Bab 3</h4><span>PDF • 3.2 MB • 18 Nov 2024</span></div>
                            </div>
                            <div class="download-card" onclick="showToast('📥 Mengunduh materi...')">
                                <div class="download-icon">⚛️</div>
                                <div class="download-info"><h4>Fisika - Termodinamika</h4><span>PDF • 4.1 MB • 15 Nov 2024</span></div>
                            </div>
                            <div class="download-card" onclick="showToast('📥 Mengunduh materi...')">
                                <div class="download-icon">🧪</div>
                                <div class="download-info"><h4>Kimia - Reaksi Organik</h4><span>PDF • 2.8 MB • 12 Nov 2024</span></div>
                            </div>
                            <div class="download-card" onclick="showToast('📥 Mengunduh materi...')">
                                <div class="download-icon">🇬🇧</div>
                                <div class="download-info"><h4>B. Inggris - Essay Writing</h4><span>PDF • 1.5 MB • 10 Nov 2024</span></div>
                            </div>
                        </div>
                    `;
                    break;
            }
        } else if (role === 'guru') {
            switch(tab) {
                case 'overview':
                    main.innerHTML = `
                        <div class="dashboard-header"><h2>📊 Dashboard Guru</h2><span style="color:var(--text-muted);">Dr. Siti Rahmawati, M.Pd.</span></div>
                        <div class="dashboard-cards">
                            <div class="dash-card"><div class="dash-card-header"><span style="font-size:12px;color:var(--text-muted);">Kelas Diampu</span><div class="dash-card-icon" style="background:#e3f2fd;color:#1a73e8;">🏛️</div></div><h3>6</h3><p>Kelas aktif</p></div>
                            <div class="dash-card"><div class="dash-card-header"><span style="font-size:12px;color:var(--text-muted);">Total Siswa</span><div class="dash-card-icon" style="background:#e8f5e9;color:#2e7d32;">🎓</div></div><h3>216</h3><p>Siswa diampu</p></div>
                            <div class="dash-card"><div class="dash-card-header"><span style="font-size:12px;color:var(--text-muted);">Materi Upload</span><div class="dash-card-icon" style="background:#fff3e0;color:#f57c00;">📚</div></div><h3>24</h3><p>Materi tersedia</p></div>
                            <div class="dash-card"><div class="dash-card-header"><span style="font-size:12px;color:var(--text-muted);">Nilai Pending</span><div class="dash-card-icon" style="background:#fce4ec;color:#c62828;">📝</div></div><h3>48</h3><p>Belum diinput</p></div>
                        </div>
                        <h3 style="margin-bottom:16px;">📅 Jadwal Mengajar Hari Ini</h3>
                        <table class="dash-table">
                            <thead><tr><th>Jam</th><th>Kelas</th><th>Materi</th><th>Status</th></tr></thead>
                            <tbody>
                                <tr><td>07:00-08:30</td><td>XI IPA 1</td><td>Kalkulus - Integral</td><td><span class="badge badge-success">Selesai</span></td></tr>
                                <tr><td>08:30-10:00</td><td>XI IPA 2</td><td>Kalkulus - Integral</td><td><span class="badge badge-info">Berlangsung</span></td></tr>
                                <tr><td>10:15-11:45</td><td>X IPA 1</td><td>Aljabar Linear</td><td><span class="badge badge-warning">Belum</span></td></tr>
                                <tr><td>12:30-14:00</td><td>XII IPA 1</td><td>Statistika</td><td><span class="badge badge-warning">Belum</span></td></tr>
                            </tbody>
                        </table>
                    `;
                    break;
                case 'nilai':
                    main.innerHTML = `
                        <div class="dashboard-header"><h2>📝 Input Nilai Siswa</h2></div>
                        <div class="admin-form">
                            <h3>Form Input Nilai</h3>
                            <form onsubmit="event.preventDefault();showToast('✅ Nilai berhasil disimpan!')">
                                <div class="form-row">
                                    <div class="form-group"><label>Kelas</label><select class="form-control-dark"><option>XI IPA 1</option><option>XI IPA 2</option><option>X IPA 1</option><option>XII IPA 1</option></select></div>
                                    <div class="form-group"><label>Jenis Penilaian</label><select class="form-control-dark"><option>Tugas Harian</option><option>UTS</option><option>UAS</option><option>Praktikum</option></select></div>
                                </div>
                                <table class="dash-table" style="margin:16px 0;">
                                    <thead><tr><th>NIS</th><th>Nama</th><th>Nilai</th></tr></thead>
                                    <tbody>
                                        <tr><td>20240001</td><td>Ahmad Fauzan</td><td><input type="number" class="form-control-dark" style="width:80px;" min="0" max="100" value="88"></td></tr>
                                        <tr><td>20240002</td><td>Siti Nurhaliza</td><td><input type="number" class="form-control-dark" style="width:80px;" min="0" max="100" value="92"></td></tr>
                                        <tr><td>20240004</td><td>Rina Marlina</td><td><input type="number" class="form-control-dark" style="width:80px;" min="0" max="100" value="85"></td></tr>
                                    </tbody>
                                </table>
                                <button type="submit" class="btn btn-solid">💾 Simpan Nilai</button>
                            </form>
                        </div>
                    `;
                    break;
                case 'materi':
                    main.innerHTML = `
                        <div class="dashboard-header"><h2>📚 Upload Materi</h2></div>
                        <div class="admin-form">
                            <h3>Upload Materi Baru</h3>
                            <form onsubmit="event.preventDefault();showToast('✅ Materi berhasil diupload!')">
                                <div class="form-row">
                                    <div class="form-group"><label>Judul Materi</label><input type="text" class="form-control-dark" placeholder="Judul materi" required></div>
                                    <div class="form-group"><label>Kelas</label><select class="form-control-dark"><option>XI IPA 1</option><option>XI IPA 2</option><option>Semua Kelas</option></select></div>
                                </div>
                                <div class="form-group"><label>Deskripsi</label><textarea class="form-control-dark" placeholder="Deskripsi materi..."></textarea></div>
                                <div class="form-group"><label>File Materi (PDF/PPT/DOC)</label><input type="file" class="form-control-dark"></div>
                                <button type="submit" class="btn btn-solid">📤 Upload Materi</button>
                            </form>
                        </div>
                    `;
                    break;
                case 'pengumuman':
                    main.innerHTML = `
                        <div class="dashboard-header"><h2>📢 Buat Pengumuman</h2></div>
                        <div class="admin-form">
                            <h3>Pengumuman Baru</h3>
                            <form onsubmit="handleGuruAnnouncement(event)">
                                <div class="form-group"><label>Judul Pengumuman</label><input type="text" class="form-control-dark" id="guruAnnouncementTitle" placeholder="Judul pengumuman" required></div>
                                <div class="form-group"><label>Isi Pengumuman</label><textarea class="form-control-dark" id="guruAnnouncementContent" placeholder="Isi pengumuman..." required></textarea></div>
                                <div class="form-group"><label>Target</label><select class="form-control-dark"><option>Semua Siswa</option><option>Kelas XI IPA 1</option><option>Kelas XI IPA 2</option></select></div>
                                <button type="submit" class="btn btn-solid">📢 Kirim Pengumuman</button>
                            </form>
                        </div>
                    `;
                    break;
            }
        } else if (role === 'admin') {
            switch(tab) {
                case 'overview':
                    main.innerHTML = `
                        <div class="dashboard-header"><h2>📊 Dashboard Admin</h2><span style="color:var(--text-muted);">Super Administrator</span></div>
                        <div class="dashboard-cards">
                            <div class="dash-card"><div class="dash-card-header"><span style="font-size:12px;color:var(--text-muted);">Total Siswa</span><div class="dash-card-icon" style="background:#e3f2fd;color:#1a73e8;">🎓</div></div><h3>1,250</h3><p>+45 bulan ini</p></div>
                            <div class="dash-card"><div class="dash-card-header"><span style="font-size:12px;color:var(--text-muted);">Total Guru</span><div class="dash-card-icon" style="background:#e8f5e9;color:#2e7d32;">👨‍🏫</div></div><h3>85</h3><p>+3 bulan ini</p></div>
                            <div class="dash-card"><div class="dash-card-header"><span style="font-size:12px;color:var(--text-muted);">Berita</span><div class="dash-card-icon" style="background:#fff3e0;color:#f57c00;">📰</div></div><h3>${newsData.length}</h3><p>Artikel diterbitkan</p></div>
                            <div class="dash-card"><div class="dash-card-header"><span style="font-size:12px;color:var(--text-muted);">Pendaftar PPDB</span><div class="dash-card-icon" style="background:#f3e5f5;color:#9c27b0;">���</div></div><h3>342</h3><p>Calon siswa baru</p></div>
                        </div>
                        <h3 style="margin-bottom:16px;">📊 Aktivitas Terbaru</h3>
                        <table class="dash-table">
                            <thead><tr><th>Waktu</th><th>Aktivitas</th><th>User</th><th>Status</th></tr></thead>
                            <tbody>
                                <tr><td>10:30</td><td>Input nilai Matematika XI IPA 1</td><td>Dr. Siti Rahmawati</td><td><span class="badge badge-success">Selesai</span></td></tr>
                                <tr><td>09:15</td><td>Upload materi Fisika</td><td>Drs. Bambang S.</td><td><span class="badge badge-success">Selesai</span></td></tr>
                                <tr><td>08:45</td><td>Pendaftaran PPDB baru</td><td>Calon Siswa</td><td><span class="badge badge-info">Baru</span></td></tr>
                                <tr><td>08:00</td><td>Login admin</td><td>Administrator</td><td><span class="badge badge-success">Sukses</span></td></tr>
                            </tbody>
                        </table>
                    `;
                    break;
                case 'berita':
                    main.innerHTML = `
                        <div class="dashboard-header"><h2>📰 Kelola Berita</h2></div>
                        <div class="admin-form">
                            <h3>Tambah Berita Baru</h3>
                            <form onsubmit="handleAdminNews(event)">
                                <div class="form-row">
                                    <div class="form-group"><label>Judul Berita</label><input type="text" class="form-control-dark" id="adminNewsTitle" placeholder="Judul berita" required></div>
                                    <div class="form-group"><label>Kategori</label><select class="form-control-dark" id="adminNewsCategory"><option>Prestasi</option><option>Akademik</option><option>Kegiatan</option><option>Fasilitas</option><option>Internasional</option></select></div>
                                </div>
                                <div class="form-group"><label>Ringkasan</label><textarea class="form-control-dark" id="adminNewsExcerpt" placeholder="Ringkasan berita..." required></textarea></div>
                                <button type="submit" class="btn btn-solid">📰 Publikasikan Berita</button>
                            </form>
                        </div>
                        <h3 style="margin:24px 0 16px;">Daftar Berita</h3>
                        <table class="dash-table">
                            <thead><tr><th>Judul</th><th>Kategori</th><th>Tanggal</th><th>Aksi</th></tr></thead>
                            <tbody>${newsData.map(n => `<tr><td>${n.title}</td><td><span class="badge badge-info">${n.category}</span></td><td>${n.date}</td><td><button class="btn btn-sm btn-danger" onclick="deleteNews(${n.id})">Hapus</button></td></tr>`).join('')}</tbody>
                        </table>
                    `;
                    break;
                case 'pengumuman':
                    main.innerHTML = `
                        <div class="dashboard-header"><h2>📢 Kelola Pengumuman</h2></div>
                        <div class="admin-form">
                            <h3>Buat Pengumuman Baru</h3>
                            <form onsubmit="handleAdminAnnouncement(event)">
                                <div class="form-group"><label>Judul</label><input type="text" class="form-control-dark" id="adminAnnTitle" placeholder="Judul pengumuman" required></div>
                                <div class="form-group"><label>Isi Pengumuman</label><textarea class="form-control-dark" id="adminAnnContent" placeholder="Isi pengumuman..." required></textarea></div>
                                <button type="submit" class="btn btn-solid">📢 Publikasikan</button>
                            </form>
                        </div>
                        <h3 style="margin:24px 0 16px;">Daftar Pengumuman</h3>
                        <table class="dash-table">
                            <thead><tr><th>Judul</th><th>Tanggal</th><th>Status</th><th>Aksi</th></tr></thead>
                            <tbody>${announcementsData.map(a => `<tr><td>${a.title}</td><td>${a.date}</td><td><span class="badge ${a.isNew ? 'badge-danger' : 'badge-success'}">${a.isNew ? 'Baru' : 'Terkirim'}</span></td><td><button class="btn btn-sm btn-danger" onclick="deleteAnnouncement(${a.id})">Hapus</button></td></tr>`).join('')}</tbody>
                        </table>
                    `;
                    break;
                case 'guru':
                    main.innerHTML = `
                        <div class="dashboard-header"><h2>👨‍🏫 Kelola Data Guru</h2></div>
                        <div class="admin-form">
                            <h3>Tambah Guru Baru</h3>
                            <form onsubmit="event.preventDefault();showToast('✅ Data guru berhasil ditambahkan!')">
                                <div class="form-row">
                                    <div class="form-group"><label>Nama Lengkap</label><input type="text" class="form-control-dark" placeholder="Nama guru" required></div>
                                    <div class="form-group"><label>Mata Pelajaran</label><input type="text" class="form-control-dark" placeholder="Mata pelajaran" required></div>
                                </div>
                                <div class="form-row">
                                    <div class="form-group"><label>NIP</label><input type="text" class="form-control-dark" placeholder="NIP"></div>
                                    <div class="form-group"><label>Email</label><input type="email" class="form-control-dark" placeholder="Email"></div>
                                </div>
                                <button type="submit" class="btn btn-solid">➕ Tambah Guru</button>
                            </form>
                        </div>
                        <table class="dash-table">
                            <thead><tr><th>Nama</th><th>Mata Pelajaran</th><th>Email</th><th>Aksi</th></tr></thead>
                            <tbody>${teachers.map(t => `<tr><td>${t.name}</td><td>${t.subject}</td><td>${t.contact}</td><td><button class="btn btn-sm" style="background:var(--primary-light);color:var(--primary);">Edit</button></td></tr>`).join('')}</tbody>
                        </table>
                    `;
                    break;
                case 'siswa':
                    main.innerHTML = `
                        <div class="dashboard-header"><h2>🎓 Kelola Data Siswa</h2></div>
                        <div class="admin-form">
                            <h3>Tambah Siswa Baru</h3>
                            <form onsubmit="event.preventDefault();showToast('✅ Data siswa berhasil ditambahkan!')">
                                <div class="form-row">
                                    <div class="form-group"><label>Nama Lengkap</label><input type="text" class="form-control-dark" placeholder="Nama siswa" required></div>
                                    <div class="form-group"><label>NIS</label><input type="text" class="form-control-dark" placeholder="NIS" required></div>
                                </div>
                                <div class="form-row">
                                    <div class="form-group"><label>Kelas</label><select class="form-control-dark"><option>X IPA 1</option><option>X IPA 2</option><option>XI IPA 1</option><option>XI IPS 1</option></select></div>
                                    <div class="form-group"><label>Jurusan</label><select class="form-control-dark"><option>IPA</option><option>IPS</option><option>Bahasa</option></select></div>
                                </div>
                                <button type="submit" class="btn btn-solid">➕ Tambah Siswa</button>
                            </form>
                        </div>
                        <table class="dash-table">
                            <thead><tr><th>NIS</th><th>Nama</th><th>Kelas</th><th>Jurusan</th><th>Status</th><th>Aksi</th></tr></thead>
                            <tbody>${students.map(s => `<tr><td>${s.nis}</td><td>${s.name}</td><td>${s.kelas}</td><td>${s.jurusan}</td><td><span class="badge ${s.status === 'Aktif' ? 'badge-success' : 'badge-warning'}">${s.status}</span></td><td><button class="btn btn-sm" style="background:var(--primary-light);color:var(--primary);">Edit</button></td></tr>`).join('')}</tbody>
                        </table>
                    `;
                    break;
                case 'galeri':
                    main.innerHTML = `
                        <div class="dashboard-header"><h2>🖼️ Kelola Galeri</h2></div>
                        <div class="admin-form">
                            <h3>Upload Foto Baru</h3>
                            <form onsubmit="event.preventDefault();showToast('✅ Foto berhasil diupload!')">
                                <div class="form-row">
                                    <div class="form-group"><label>Judul Foto</label><input type="text" class="form-control-dark" placeholder="Judul foto" required></div>
                                    <div class="form-group"><label>Kategori</label><select class="form-control-dark"><option>Kegiatan</option><option>Fasilitas</option><option>Prestasi</option><option>Lainnya</option></select></div>
                                </div>
                                <div class="form-group"><label>File Foto</label><input type="file" class="form-control-dark" accept="image/*"></div>
                                <button type="submit" class="btn btn-solid">📤 Upload Foto</button>
                            </form>
                        </div>
                        <h3 style="margin:24px 0 16px;">Galeri Tersimpan (${galleryItems.length} foto)</h3>
                        <div class="gallery-grid">
                            ${galleryItems.map(g => `<div class="gallery-item" style="background:${g.bg};height:150px;" data-title="${g.title}">${g.emoji}</div>`).join('')}
                        </div>
                    `;
                    break;
            }
        }
    }

    // ==================== ADMIN ACTIONS ====================
    function handleAdminNews(e) {
        e.preventDefault();
        const title = document.getElementById('adminNewsTitle').value;
        const category = document.getElementById('adminNewsCategory').value;
        const excerpt = document.getElementById('adminNewsExcerpt').value;

        addNewNews({
            id: Date.now(),
            title: title,
            category: category,
            date: new Date().toLocaleDateString('id-ID', { day: 'numeric', month: 'short', year: 'numeric' }),
            emoji: '📰',
            excerpt: excerpt
        });

        e.target.reset();
        showDashTab('admin', 'berita');
    }

    function handleAdminAnnouncement(e) {
        e.preventDefault();
        const title = document.getElementById('adminAnnTitle').value;
        const content = document.getElementById('adminAnnContent').value;

        addNewAnnouncement({
            id: Date.now(),
            title: title,
            content: content,
            date: new Date().toLocaleDateString('id-ID', { day: 'numeric', month: 'short', year: 'numeric' }),
            isNew: true
        });

        e.target.reset();
        showDashTab('admin', 'pengumuman');
    }

    function handleGuruAnnouncement(e) {
        e.preventDefault();
        const title = document.getElementById('guruAnnouncementTitle').value;
        const content = document.getElementById('guruAnnouncementContent').value;

        addNewAnnouncement({
            id: Date.now(),
            title: title,
            content: content,
            date: new Date().toLocaleDateString('id-ID', { day: 'numeric', month: 'short', year: 'numeric' }),
            isNew: true
        });

        e.target.reset();
        showToast('✅ Pengumuman berhasil dikirim!');
    }

    function deleteNews(id) {
        newsData = newsData.filter(n => n.id !== id);
        renderNews();
        showDashTab('admin', 'berita');
        showToast('🗑️ Berita berhasil dihapus');
    }

    function deleteAnnouncement(id) {
        announcementsData = announcementsData.filter(a => a.id !== id);
        renderAnnouncements();
        showDashTab('admin', 'pengumuman');
        showToast('🗑️ Pengumuman berhasil dihapus');
    }

    // ==================== FORM HANDLERS ====================
    function handlePPDB(e) {
        e.preventDefault();
        showToast('✅ Pendaftaran PPDB berhasil dikirim! Kami akan menghubungi Anda segera.');
        e.target.reset();
    }

    function handleContact(e) {
        e.preventDefault();
        showToast('✅ Pesan berhasil terkirim! Terima kasih telah menghubungi kami.');
        e.target.reset();
    }

    function playVideo() {
        showToast('▶️ Video profil sekolah sedang diputar...');
    }

    // Close modal on escape
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') {
            closeLoginModal();
            closeLightbox();
        }
    });

    // Close modal on overlay click
    document.getElementById('loginModal').addEventListener('click', (e) => {
        if (e.target === document.getElementById('loginModal')) {
            closeLoginModal();
        }
    });
</script>

</body>
</html>