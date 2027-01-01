<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>@yield('title', 'Dashboard') | CleanStock</title>
<link href="https://fonts.googleapis.com/css2?family=Barlow:wght@400;500;600;700&display=swap" rel="stylesheet">
<style>
:root{--ink:#132238;--side:#0f1d33;--bg:#f4f6fa;--line:#e3e8f0;--muted:#64728a;--brand:#2457e6;--bad:#c0362c}
*{box-sizing:border-box;margin:0;padding:0}
body{font:16px/1.5 Barlow,system-ui,sans-serif;background:var(--bg);color:var(--ink);display:grid;grid-template-columns:250px minmax(0,1fr);min-height:100vh}
a{color:inherit;text-decoration:none}
:focus-visible{outline:3px solid #7ea2ff;outline-offset:2px}
svg{width:20px;height:20px;flex:none;fill:none;stroke:currentColor;stroke-width:1.8;stroke-linecap:round;stroke-linejoin:round}
aside{position:sticky;top:0;height:100vh;background:var(--side);color:#fff;padding:24px 14px;display:flex;flex-direction:column;gap:28px}
.brand{font-size:22px;font-weight:700;padding:0 12px}
nav{display:grid;gap:4px}
nav a,aside button{display:flex;align-items:center;gap:12px;padding:11px 12px;border-radius:8px;color:#b6c3da;width:100%}
nav a:hover,aside button:hover{background:#ffffff12;color:#fff}
nav a.active{background:var(--brand);color:#fff;font-weight:600}
aside form{margin-top:auto}
aside button{border:0;background:none;font:inherit;cursor:pointer}
main{padding:32px clamp(14px,3vw,40px);width:100%;max-width:1200px}
header{display:flex;justify-content:space-between;align-items:center;gap:16px;flex-wrap:wrap;margin-bottom:24px}
h1{font-size:30px;line-height:1.2}
h2{font-size:18px}
.muted{color:var(--muted)}
.btn{display:inline-block;background:var(--brand);color:#fff;padding:11px 18px;border:0;border-radius:8px;font:600 16px Barlow,system-ui,sans-serif;cursor:pointer}
.stats{display:grid;grid-template-columns:repeat(auto-fit,minmax(170px,1fr));gap:16px;margin-bottom:24px}
.stats a,.panel{background:#fff;border:1px solid var(--line);border-radius:12px}
.stats a{padding:18px 20px;color:var(--muted)}
.stats a:hover{border-color:var(--brand)}
.stats strong{display:block;font-size:34px;line-height:1.3;color:var(--ink)}
.stats .alert{background:#fff5f4;border-color:#f3c7c3}
.stats .alert strong{color:var(--bad)}
.cols{display:grid;grid-template-columns:repeat(auto-fit,minmax(min(100%,260px),1fr));gap:24px;align-items:start}
.panel{overflow:hidden}
.head{display:flex;justify-content:space-between;flex-wrap:wrap;gap:8px;padding:18px 20px;border-bottom:1px solid var(--line)}
.head a{color:var(--brand)}
.scroll{overflow-x:auto}
table{width:100%;border-collapse:collapse}
th,td{text-align:left;padding:13px 20px;border-bottom:1px solid var(--line)}
th{font-weight:500;color:var(--muted);font-size:14px}
tr:last-child td{border:0}
meter{width:100px;height:10px;margin-right:8px}
.actions a{display:flex;align-items:center;gap:12px;padding:14px 20px;border-bottom:1px solid var(--line)}
.actions a:hover{background:var(--bg);color:var(--brand)}
.empty{padding:36px 20px;text-align:center;color:var(--muted)}
.form{padding:24px;display:grid;gap:16px;max-width:560px}
.form label{display:grid;gap:6px;font-weight:500}
.form input,.form select,.form textarea{font:inherit;padding:10px 12px;border:1px solid var(--line);border-radius:8px;width:100%}
@media(max-width:760px){
body{grid-template-columns:150px minmax(0,1fr)}
aside{padding:16px 8px}
.brand{font-size:17px;padding:0 4px}
nav a,aside button{gap:8px;padding:10px 6px;font-size:14px}
svg{width:17px;height:17px}
th,td{padding:10px}
meter{display:none}
}
/* Light minimal theme */
:root{--ink:#171a1f;--bg:#fafafa;--line:#e8e8ea;--muted:#6b6f76;--brand:#1f6f5c}
aside{background:#fff;color:var(--ink);border-right:1px solid var(--line)}
nav a,aside button{color:var(--muted)}
nav a:hover,aside button:hover{background:#f4f4f5;color:var(--ink)}
nav a.active{background:#e9f3f0;color:var(--brand)}
h1{font-weight:600;font-size:28px}
.stats{gap:0;background:#fff;border:1px solid var(--line);border-radius:12px;overflow:hidden}
.stats a{border:0;border-radius:0;box-shadow:1px 0 0 var(--line),0 1px 0 var(--line);padding:22px 24px}
.stats a:hover{background:#fcfcfc}
.stats strong{font-weight:500}
.stats .alert{background:#fff}
@media(max-width:760px){.stats a{padding:14px}}
/* Blue sidebar, white background */
:root{--bg:#fff;--brand:#1d4ed8}
aside{background:#1d4ed8;color:#fff;border:0}
nav a,aside button{color:#dbe6ff}
nav a:hover,aside button:hover{background:#ffffff1f;color:#fff}
nav a.active{background:#fff;color:#1d4ed8}
.cols+.cols{margin-top:24px}
.bar{padding:12px 20px}
.bar div{display:flex;justify-content:space-between}
.bar progress{width:100%;height:8px;accent-color:#1d4ed8}
/* Blue-black sidebar */
aside{background:#0b1426;color:#fff}
nav a,aside button{color:#aab8d4}
nav a:hover,aside button:hover{background:#17233d;color:#fff}
nav a.active{background:#1d4ed8;color:#fff}
</style>
</head>
<body>
<aside>
    <div class="brand">CleanStock</div>
    <nav>
        <a href="{{ url('dashboard') }}" title="Dashboard" class="{{ request()->is('dashboard*') ? 'active' : '' }}"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 4h6v6H4zM14 4h6v6h-6zM4 14h6v6H4zM14 14h6v6h-6z"/></svg><span>Dashboard</span></a>
        <a href="{{ url('categories') }}" title="Categories" class="{{ request()->is('categories*') ? 'active' : '' }}"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 4h7l9 9-7 7-9-9zM8 8h.01"/></svg><span>Categories</span></a>
        <a href="{{ url('products') }}" title="Products" class="{{ request()->is('products*') ? 'active' : '' }}"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 3l8 4v10l-8 4-8-4V7zM4 7l8 4 8-4M12 11v10"/></svg><span>Products</span></a>
        <a href="{{ url('suppliers') }}" title="Suppliers" class="{{ request()->is('suppliers*') ? 'active' : '' }}"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M3 6h11v10H3zM14 10h4l3 3v3h-7M7 19h.01M17 19h.01"/></svg><span>Suppliers</span></a>
        <a href="{{ url('stock') }}" title="Stock" class="{{ request()->is('stock*') ? 'active' : '' }}"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 3l9 5-9 5-9-5zM3 13l9 5 9-5"/></svg><span>Stock</span></a>
        <a href="{{ url('reports') }}" title="Reports" class="{{ request()->is('reports*') ? 'active' : '' }}"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 20V10M12 20V4M19 20v-7"/></svg><span>Reports</span></a>
    </nav>
    <form method="POST" action="{{ url('logout') }}">
        @csrf
        <button type="submit" title="Log out"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M10 4H5v16h5M14 8l4 4-4 4M18 12H9"/></svg><span>Log out</span></button>
    </form>
</aside>
<main>
    @yield('content')
</main>
</body>
</html>
