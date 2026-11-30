<style>
    :root {
        --primary: #4F7CAC;
        --accent: #9CAF88;
        --surface: #F7F9FB;
        --text: #1F2D3D;
        --text-light: #4A5D6E;
        --border: #E0E5EB;
        --success: #28A745;
        --danger: #DC3545;
        --warning: #FFC107;
        --info: #17A2B8;
    }

    * { box-sizing: border-box; }
    body {
        font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
        background: var(--surface);
        color: var(--text);
        line-height: 1.6;
        margin: 0;
        padding: 0;
    }
    .container {
        max-width: 1000px;
        margin: 0 auto;
        padding: 24px;
    }
    .card {
        background: white;
        border-radius: 12px;
        box-shadow: 0 2px 8px rgba(31,45,61,0.08);
        border: 1px solid var(--border);
        padding: 24px;
        margin-bottom: 24px;
    }
    .card-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 20px;
        padding-bottom: 16px;
        border-bottom: 1px solid var(--border);
    }
    .card-title {
        font-size: 1.25rem;
        font-weight: 600;
        color: var(--text);
        margin: 0;
    }
    .login-title {
        display: block;
        width: 100%;
        text-align: center !important;
    }
    .stat-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
        gap: 16px;
        margin-bottom: 24px;
    }
    .stat-card {
        background: white;
        border-radius: 12px;
        padding: 20px;
        box-shadow: 0 2px 8px rgba(31,45,61,0.08);
        border: 1px solid var(--border);
        text-align: center;
    }
    .stat-value {
        font-size: 2.5rem;
        font-weight: 700;
        line-height: 1.2;
    }
    .stat-blue { color: var(--primary); }
    .stat-green { color: var(--accent); }
    .stat-red { color: var(--danger); }
    .stat-label {
        color: var(--text-light);
        font-size: 0.875rem;
        margin-top: 4px;
    }
    .btn {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 10px 20px;
        border-radius: 8px;
        font-weight: 500;
        font-size: 0.875rem;
        text-decoration: none;
        border: none;
        cursor: pointer;
        transition: all 0.2s ease;
    }
    .btn-primary {
        background: var(--primary);
        color: white;
    }
    .btn-primary:hover { background: #3d6a96; }
    .btn-accent {
        background: var(--accent);
        color: white;
    }
    .btn-accent:hover { background: #879b75; }
    .btn-secondary {
        background: var(--surface);
        color: var(--text);
        border: 1px solid var(--border);
    }
    .btn-secondary:hover { background: #e8edf2; }
    .btn-danger {
        background: var(--danger);
        color: white;
    }
    .btn-danger:hover { background: #c82333; }
    .btn-sm { padding: 6px 12px; font-size: 0.8125rem; }
    .table-wrap { overflow-x: auto; }
    table { width: 100%; border-collapse: collapse; }
    th, td { padding: 12px 16px; text-align: left; border-bottom: 1px solid var(--border); }
    th {
        background: var(--surface);
        font-weight: 600;
        color: var(--text);
        font-size: 0.75rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }
    td { color: var(--text); }
    tr:hover td { background: var(--surface); }
    .form-group { margin-bottom: 20px; }
    label {
        display: block;
        font-weight: 500;
        color: var(--text);
        margin-bottom: 6px;
        font-size: 0.875rem;
    }
    input, select, textarea {
        width: 100%;
        padding: 10px 14px;
        border: 1px solid var(--border);
        border-radius: 8px;
        font-size: 0.9375rem;
        color: var(--text);
        background: white;
        transition: border-color 0.2s, box-shadow 0.2s;
    }
    input:focus, select:focus, textarea:focus {
        outline: none;
        border-color: var(--primary);
        box-shadow: 0 0 0 3px rgba(79,124,172,0.15);
    }
    .error { color: var(--danger); font-size: 0.8125rem; margin-top: 6px; display: block; }
    .alert {
        padding: 12px 16px;
        border-radius: 8px;
        margin-bottom: 20px;
        font-size: 0.875rem;
    }
    .alert-success { background: #E8F5E9; color: #2E7D32; border: 1px solid #C8E6C9; }
    .alert-error { background: #FDEDEC; color: #C62828; border: 1px solid #F5C6CB; }
    .navbar {
        background: white;
        border-bottom: 1px solid var(--border);
        padding: 0 24px;
        height: 64px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        position: sticky;
        top: 0;
        z-index: 100;
    }
    .nav-brand { font-weight: 700; font-size: 1.25rem; color: var(--primary); text-decoration: none; }
    .nav-links { display: flex; gap: 8px; }
    .nav-link {
        color: var(--text-light);
        text-decoration: none;
        padding: 8px 16px;
        border-radius: 8px;
        font-weight: 500;
        transition: all 0.2s;
    }
    .nav-link:hover { color: var(--primary); background: rgba(79,124,172,0.08); }
    .nav-link.active { color: var(--primary); background: rgba(79,124,172,0.12); }
    .page-title {
        font-size: 1.5rem;
        font-weight: 700;
        color: var(--text);
        margin: 0 0 8px;
    }
    .page-subtitle { color: var(--text-light); margin: 0 0 24px; }
    .actions { display: flex; gap: 12px; flex-wrap: wrap; }
    .badge {
        display: inline-block;
        padding: 4px 10px;
        border-radius: 20px;
        font-size: 0.75rem;
        font-weight: 600;
    }
    .badge-primary { background: rgba(79,124,172,0.12); color: var(--primary); }
    .badge-accent { background: rgba(156,175,136,0.12); color: #5a7048; }
    .form-row { display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 16px; }
    .form-input {
        width: 100%;
        padding: 10px 14px;
        border: 1px solid var(--border);
        border-radius: 8px;
        font-size: 0.9375rem;
        color: var(--text);
        background: white;
        transition: border-color 0.2s, box-shadow 0.2s;
    }
    .form-input:focus {
        outline: none;
        border-color: var(--primary);
        box-shadow: 0 0 0 3px rgba(79,124,172,0.15);
    }
    @media (max-width: 768px) {
        .container { padding: 16px; }
        .card { padding: 16px; }
        .form-row { grid-template-columns: 1fr; }
    }
</style>