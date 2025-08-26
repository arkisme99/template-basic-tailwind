<?php include 'helpers/stack.php'; ?>
<!DOCTYPE html>
<html lang="id" class="scroll-smooth">

<head>
	<meta charset="utf-8" />
	<meta name="viewport" content="width=device-width, initial-scale=1" />
	<title>Basic Template | Dashboard</title>
	<!-- Tailwind CDN (JIT) -->
	<script src="https://cdn.tailwindcss.com"></script>
	<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
	<script>
		tailwind.config = {
			darkMode: 'class',
			theme: {
				extend: {
					colors: {
						brand: {
							50: '#fff1f0',
							100: '#ffe3df',
							200: '#ffc7bf',
							300: '#ffa99e',
							400: '#ff7a66',
							500: '#ff5733', // merah-oranye utama
							600: '#e64e2e',
							700: '#cc4529',
							800: '#b33b24',
							900: '#8f2f1c',
						},
						sunset: {
							500: '#ff6a00',
							600: '#ff5a00',
							700: '#e24f00',
						},
					},
					boxShadow: {
						soft: '0 10px 25px -10px rgb(0 0 0 / 0.25)'
					},
					keyframes: {
						fadeUp: {
							'0%': {
								opacity: 0,
								transform: 'translateY(8px)'
							},
							'100%': {
								opacity: 1,
								transform: 'translateY(0)'
							}
						}
					},
					animation: {
						fadeUp: 'fadeUp .6s ease-out'
					}
				}
			}
		}
	</script>
	<link rel="preconnect" href="https://fonts.googleapis.com">
	<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
	<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
	<style>
		html {
			font-family: Inter, system-ui, -apple-system, Segoe UI, Roboto, Ubuntu, Cantarell, Noto Sans, 'Helvetica Neue', Arial, 'Apple Color Emoji', 'Segoe UI Emoji';
		}

		/* card hover animation */
		.card-hover {
			transition: transform .25s ease, box-shadow .25s ease;
		}

		.card-hover:hover {
			transform: translateY(-3px) scale(1.01);
			box-shadow: 0 20px 35px -15px rgba(0, 0, 0, .35);
		}

		/* pretty focus ring */
		.focus-brand:focus {
			outline: none;
			box-shadow: 0 0 0 3px rgba(255, 87, 51, .35);
		}

		.modal-active {
			display: flex;
		}
	</style>
	<?php stack('styles'); ?>

	<script>
		const AUTH_KEY = 'session';
		const isAuthed = localStorage.getItem(AUTH_KEY);
		const PROFILE_KEY = 'profile-user';

		if (!isAuthed || isAuthed === "") {
			alert("Harus login terlebih dahulu!")
			location.href = "index.php"
			exit;
		}

		if (isAuthed !== "authenticated") {
			alert("Harus login terlebih dahulu!")
			location.href = "index.php"
			exit;
		}
	</script>
</head>

<body
	class="min-h-screen bg-gradient-to-b from-brand-50 to-white dark:from-neutral-900 dark:to-neutral-950 text-neutral-800 dark:text-neutral-200">

	<?php include('layouts/header.php'); ?>

	<?php include $content; ?>

	<?php include('layouts/footer.php'); ?>

	<script>
		// ===== Theme Handling =====
		const root = document.documentElement;
		const THEME_KEY = 'pref-theme';

		function initialsFromName(n) {
			return (n || 'A R').split(' ').map(s => s[0]).slice(0, 2).join('').toUpperCase();
		}

		function applyTheme(t) {
			t === 'dark' ? root.classList.add('dark') : root.classList.remove('dark');
		}

		function toggleTheme() {
			const t = root.classList.contains('dark') ? 'light' : 'dark';
			localStorage.setItem(THEME_KEY, t);
			applyTheme(t);
		}

		function toggleMobileMenu() {
			document.getElementById('mobileMenu').classList.toggle('hidden');
		}

		applyTheme(localStorage.getItem(THEME_KEY) || (window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light'));

		document.getElementById('themeToggle').addEventListener('click', toggleTheme);
		document.getElementById('menuBtn').addEventListener('click', toggleMobileMenu);

		if (isAuthed === "authenticated") {
			// alert("Sudah login")
			// location.href="index.html"
			document.querySelectorAll('.authed\\:hidden').forEach(el => {
				el.classList.toggle('hidden', false);
			}); // false hidden jika sudah login
			document.querySelectorAll('.guest\\:hidden').forEach(el => {
				el.classList.toggle('hidden', true);
			});
		} else {
			document.querySelectorAll('.authed\\:hidden').forEach(el => {
				el.classList.toggle('hidden', true);
			}); // true hidden jika belum login
			document.querySelectorAll('.guest\\:hidden').forEach(el => {
				el.classList.toggle('hidden', false);
			});
		}

		const doLogout = () => {
			localStorage.removeItem(AUTH_KEY);
			localStorage.removeItem(PROFILE_KEY);
			alert("Logout berhasil!");
			location.href = "index.php";
		};
		document.getElementById('logoutBtn').addEventListener('click', doLogout);
		document.getElementById('logoutBtnMobile').addEventListener('click', doLogout);
	</script>

	<?php stack('scripts'); ?>
</body>

</html>
