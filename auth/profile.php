<main class="max-w-6xl mx-auto px-4 py-10 space-y-12">
	<!-- Profile -->
	<section id="view-profile" class="animate-fadeUp">
		<div class="max-w-3xl">
			<h2 class="text-3xl font-bold mb-6">Profil</h2>
			<div class="grid md:grid-cols-3 gap-6">
				<div class="md:col-span-1 p-6 rounded-2xl bg-white/80 dark:bg-neutral-900/70 border border-black/10 dark:border-white/10 card-hover">
					<div class="flex items-center gap-4">
						<div class="h-16 w-16 rounded-2xl bg-gradient-to-br from-brand-500 to-sunset-600 flex items-center justify-center text-white text-2xl font-bold" id="avatarInitials">AR</div>
						<div>
							<p class="font-semibold" id="profileName">Ark Channel</p>
							<p class="text-sm text-neutral-500" id="profileEmail">you@mail.com</p>
						</div>
					</div>
				</div>
				<div class="md:col-span-2 p-6 rounded-2xl bg-white/80 dark:bg-neutral-900/70 border border-black/10 dark:border-white/10 card-hover">
					<h3 class="text-xl font-semibold mb-4">Detail Profil</h3>
					<form id="profileForm" class="space-y-4">
						<div class="grid md:grid-cols-2 gap-4">
							<div>
								<label class="block text-sm font-medium mb-1">Nama</label>
								<input id="pfName" class="w-full rounded-xl border border-black/10 dark:border-white/10 bg-white/90 dark:bg-neutral-800 px-3 py-2 focus-brand" />
							</div>
							<div>
								<label class="block text-sm font-medium mb-1">Username</label>
								<input id="pfUsername" class="w-full rounded-xl border border-black/10 dark:border-white/10 bg-white/90 dark:bg-neutral-800 px-3 py-2 focus-brand" />
							</div>
						</div>
						<div>
							<label class="block text-sm font-medium mb-1">Email</label>
							<input id="pfEmail" type="email" class="w-full rounded-xl border border-black/10 dark:border-white/10 bg-white/90 dark:bg-neutral-800 px-3 py-2 focus-brand" />
						</div>
						<div class="grid md:grid-cols-2 gap-4">
							<div>
								<label class="block text-sm font-medium mb-1">Kata Sandi Baru</label>
								<input id="pfPassword" type="password" class="w-full rounded-xl border border-black/10 dark:border-white/10 bg-white/90 dark:bg-neutral-800 px-3 py-2 focus-brand" placeholder="Opsional" />
							</div>
							<div>
								<label class="block text-sm font-medium mb-1">Konfirmasi Sandi</label>
								<input id="pfPassword2" type="password" class="w-full rounded-xl border border-black/10 dark:border-white/10 bg-white/90 dark:bg-neutral-800 px-3 py-2 focus-brand" placeholder="Opsional" />
							</div>
						</div>
						<div class="flex gap-3">
							<button class="px-5 py-2.5 rounded-xl text-white bg-gradient-to-r from-brand-500 to-sunset-600 shadow-soft">Simpan</button>
							<button type="button" id="resetProfile" class="px-5 py-2.5 rounded-xl border border-black/10 dark:border-white/10 hover:border-brand-500/60">Reset</button>
						</div>
					</form>
				</div>
			</div>
		</div>
	</section>
</main>
<?php push('scripts', '<script src="scripts/profile.js"></script>'); ?>
