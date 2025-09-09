<!DOCTYPE html>
<html lang="id">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Dashboard - e-Jurnal UMS</title>
	<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet">
	<style>
		html, body { height: 100%; }
		body {
			min-height: 100vh;
			display: flex;
			flex-direction: column;
		}
		body { background: #f3f4f6; font-family: 'Inter', Arial, sans-serif; margin: 0; }
		.container {
			max-width: 900px;
			margin: 32px auto;
			background: #fff;
			border-radius: 12px;
			box-shadow: 0 4px 24px rgba(0,0,0,0.08);
			padding: 32px;
			flex: 1 0 auto;
		}
		.header-main {
			background:#2d318c; padding:0; position:relative;
		}
		.header-flex {
			display:flex; align-items:center; justify-content:space-between; height:110px;
			flex-wrap:wrap;
		}
		.header-logo {
			height:80px; margin-left:32px;
		}
		.header-user {
			display:flex; align-items:center; margin-right:32px; gap:16px;
		}
		.header-user-info {
			display:flex; flex-direction:column; align-items:flex-end;
		}
		.header-user-info .name {
			background:#fff; color:#2d318c; border-radius:6px; padding:4px 16px; font-weight:600; min-width:120px; text-align:right; margin-bottom:4px;
			font-size:1rem;
		}
		.header-user-info .email {
			background:#fff; color:#2d318c; border-radius:6px; padding:2px 16px; font-size:0.95rem; min-width:120px; text-align:right;
		}
		.header-profile {
			background:#fff; border-radius:50%; width:32px; height:32px; display:flex; align-items:center; justify-content:center;
		}
		.header-logout {
			margin:0;
		}
		.header-logout button {
			background:#475569;color:#fff;border:none;padding:8px 16px;border-radius:6px;cursor:pointer;
		}
		.header-yellow {
			height:8px; background:#f7c948; width:100%;
		}
		@media (max-width: 700px) {
			.header-flex { flex-direction:column; height:auto; align-items:flex-start; padding:16px 0; }
			.header-logo { margin-left:16px; height:60px; }
			.header-user { margin-right:16px; gap:8px; flex-direction:column; align-items:flex-end; }
			.header-user-info .name, .header-user-info .email { min-width:0; font-size:0.95rem; }
			.container { padding:16px; }
		}
		footer {
			background:#2d318c; color:#fff; padding:16px 32px; font-size:0.95rem; margin-top:48px;
		}
		.footer-flex {
			display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap;
		}
		.footer-links { display:flex; gap:32px; }
		.footer-icons { display:flex; gap:16px; }
		@media (max-width: 700px) {
			.footer-flex { flex-direction:column; align-items:flex-start; gap:12px; }
			.footer-links { gap:16px; }
		}
	</style>
</head>

<body>
	<!-- Header -->
	<div class="header-main">
		<div class="header-flex">
			<img src="/images/ums-logo-text.png" alt="UMS Logo" class="header-logo">
			<div class="header-user">
				<div class="header-user-info">
					<div class="name">{{ Auth::user()->name ?? '' }}</div>
					<div class="email">{{ Auth::user()->email ?? '' }}</div>
				</div>
				<div class="header-profile">
					<svg width="22" height="22" fill="#2d318c" viewBox="0 0 24 24"><path d="M12 12c2.7 0 4.8-2.1 4.8-4.8S14.7 2.4 12 2.4 7.2 4.5 7.2 7.2 9.3 12 12 12zm0 2.4c-3.2 0-9.6 1.6-9.6 4.8v2.4c0 .7.5 1.2 1.2 1.2h16.8c.7 0 1.2-.5 1.2-1.2v-2.4c0-3.2-6.4-4.8-9.6-4.8z"/></svg>
				</div>
				<form method="POST" action="{{ route('logout') }}" class="header-logout">
					@csrf
					<button type="submit">Logout</button>
				</form>
			</div>
		</div>
		<div class="header-yellow"></div>
	</div>

	<div class="container">
		@yield('content')
	</div>

	<!-- Footer -->
	<footer style="flex-shrink:0;">
		<div class="footer-flex">
			<div class="footer-links">
				<span>Sumber Daya</span>
				<span>Perusahaan</span>
				<span>Legal</span>
			</div>
			<div class="footer-icons">
				<a href="#"><svg width="18" height="18" fill="#fff" viewBox="0 0 24 24"><path d="M22.46 6c-.77.35-1.6.59-2.47.7a4.3 4.3 0 0 0 1.88-2.37c-.83.5-1.75.87-2.72 1.07A4.28 4.28 0 0 0 16.11 4c-2.37 0-4.29 1.92-4.29 4.29 0 .34.04.67.11.99C7.69 9.13 4.07 7.2 1.64 4.16c-.37.64-.58 1.38-.58 2.17 0 1.5.76 2.83 1.92 3.61-.71-.02-1.38-.22-1.97-.54v.05c0 2.1 1.5 3.85 3.5 4.25-.36.1-.74.16-1.13.16-.28 0-.54-.03-.8-.08.54 1.68 2.12 2.9 3.99 2.93A8.6 8.6 0 0 1 2 19.54c-.29 0-.57-.02-.85-.05A12.13 12.13 0 0 0 8.29 21.5c7.55 0 11.69-6.26 11.69-11.69 0-.18-.01-.36-.02-.54A8.18 8.18 0 0 0 24 5.5a8.2 8.2 0 0 1-2.36.65z"/></svg></a>
				<a href="#"><svg width="18" height="18" fill="#fff" viewBox="0 0 24 24"><path d="M24 4.56c-.89.39-1.84.65-2.84.77a4.93 4.93 0 0 0 2.16-2.72c-.95.56-2.01.97-3.13 1.19A4.92 4.92 0 0 0 16.67 3c-2.72 0-4.93 2.21-4.93 4.93 0 .39.04.77.12 1.13C7.69 8.87 4.07 7.2 1.64 4.16c-.37.64-.58 1.38-.58 2.17 0 1.5.76 2.83 1.92 3.61-.71-.02-1.38-.22-1.97-.54v.05c0 2.1 1.5 3.85 3.5 4.25-.36.1-.74.16-1.13.16-.28 0-.54-.03-.8-.08.54 1.68 2.12 2.9 3.99 2.93A8.6 8.6 0 0 1 2 19.54c-.29 0-.57-.02-.85-.05A12.13 12.13 0 0 0 8.29 21.5c7.55 0 11.69-6.26 11.69-11.69 0-.18-.01-.36-.02-.54A8.18 8.18 0 0 0 24 5.5a8.2 8.2 0 0 1-2.36.65z"/></svg></a>
				<a href="#"><svg width="18" height="18" fill="#fff" viewBox="0 0 24 24"><path d="M19 0h-14c-2.76 0-5 2.24-5 5v14c0 2.76 2.24 5 5 5h14c2.76 0 5-2.24 5-5v-14c0-2.76-2.24-5-5-5zm-7 19h-2v-7h2v7zm1-8c-.55 0-1-.45-1-1s.45-1 1-1 1 .45 1 1-.45 1-1 1zm8 8h-2v-4c0-1.1-.9-2-2-2s-2 .9-2 2v4h-2v-7h2v1.09c.41-.58 1.09-.99 1.91-.99 1.49 0 2.7 1.21 2.7 2.7v4.2z"/></svg></a>
				<a href="#"><svg width="18" height="18" fill="#fff" viewBox="0 0 24 24"><path d="M12 2.04c-5.5 0-9.96 4.46-9.96 9.96 0 4.41 2.86 8.15 6.84 9.49.5.09.68-.22.68-.48 0-.24-.01-.87-.01-1.7-2.78.6-3.37-1.34-3.37-1.34-.45-1.15-1.1-1.46-1.1-1.46-.9-.62.07-.61.07-.61 1 .07 1.53 1.03 1.53 1.03.89 1.53 2.34 1.09 2.91.83.09-.65.35-1.09.63-1.34-2.22-.25-4.56-1.11-4.56-4.93 0-1.09.39-1.98 1.03-2.68-.1-.25-.45-1.27.1-2.65 0 0 .84-.27 2.75 1.02a9.56 9.56 0 0 1 5 0c1.91-1.29 2.75-1.02 2.75-1.02.55 1.38.2 2.4.1 2.65.64.7 1.03 1.59 1.03 2.68 0 3.83-2.34 4.68-4.57 4.93.36.31.68.92.68 1.85 0 1.34-.01 2.42-.01 2.75 0 .27.18.58.69.48A10.01 10.01 0 0 0 22 12c0-5.5-4.46-9.96-9.96-9.96z"/></svg></a>
			</div>
		</div>
	</footer>
</body>
</html>
