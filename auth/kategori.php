<main class="max-w-6xl mx-auto px-6 py-10 space-y-12">
	<!-- Kategori -->
	<section id="view-kategori" class="animate-fadeUp">
		<div class="max-w-full">
			<div class="flex items-center justify-between mb-6">
				<h2 class="text-3xl font-bold">Kategori</h2>
				<button onclick="openModal()"
					class="px-4 py-2 rounded bg-red-500 hover:bg-orange-500 text-white transition-transform transform hover:scale-105">
					Tambah
				</button>
			</div>
			<div class="grid grid-cols-1 md:grid-cols-1 lg:grid-cols-1 gap-6">
				<div class="p-6 rounded-2xl bg-white/80 dark:bg-neutral-900/70 border border-black/10 dark:border-white/10 card-hover">
					<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-6 gap-4">
						<h3 class="text-xl font-semibold">Daftar Kategori</h3>
						<div class="flex flex-col sm:flex-row gap-2 w-full sm:w-auto">
							<!-- Input Nama -->
							<input type="text" id="searchName" placeholder="Nama kategori"
								class="w-full rounded-xl border border-black/10 dark:border-white/10 bg-white/90 dark:bg-neutral-800 px-3 py-2 focus-brand">

							<!-- Select Tipe -->
							<select id="searchType"
								class="w-full rounded-xl border border-black/10 dark:border-white/10 bg-white/90 dark:bg-neutral-800 px-3 py-2 focus-brand">
								<option value="">Semua Tipe</option>
								<option value="produk">Produk</option>
								<option value="jasa">Jasa</option>
							</select>

							<!-- Tombol Cari dengan Icon -->
							<button onclick="searchCategory()"
								class="flex items-center justify-center px-4 py-2 rounded bg-green-500 hover:bg-green-800 text-white transition-transform transform hover:scale-105">
								<svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
									<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
										d="M21 21l-4.35-4.35m0 0A7.5 7.5 0 1110.5 3a7.5 7.5 0 016.15 13.65z" />
								</svg>
							</button>
						</div>
					</div>
					<div id="kategoriList" class="grid gap-4">
						<div class='p-4 bg-white dark:bg-gray-800 rounded-lg shadow hover:scale-105 transition-transform flex justify-between items-center'>
							<span>Data Contoh</span>
							<div class='space-x-2'>
								<button onclick='editKategori(1)' class='px-2 py-1 rounded bg-orange-400 hover:bg-orange-500 text-white'>Edit</button>
								<button onclick='deleteKategori(1)' class='px-2 py-1 rounded bg-red-500 hover:bg-red-600 text-white'>Hapus</button>
							</div>
						</div>
					</div>
					<div id="pagination" class="flex justify-center space-x-2 mt-4">
						<button onclick='gotoPage(1)' class='px-3 py-1 rounded bg-red-500 text-white'>1</button>
					</div>
				</div>
			</div>
		</div>
	</section>
</main>

<!-- Modal -->
<div id="kategoriModal" class="fixed inset-0 bg-black bg-opacity-50 hidden justify-center items-center z-50">
	<div class="bg-white dark:bg-gray-800 rounded-2xl shadow-lg p-6 w-full max-w-md transform transition-all">
		<h2 id="modalTitle" class="text-xl font-bold mb-4 text-red-500 dark:text-orange-400">Tambah Kategori</h2>
		<input id="kategoriName" type="text" placeholder="Nama kategori" class="w-full p-2 mb-4 rounded border dark:bg-gray-700" />
		<div class="flex justify-end space-x-2">
			<button onclick="closeModal()" class="px-4 py-2 rounded bg-gray-300 hover:bg-gray-400 dark:bg-gray-600 dark:hover:bg-gray-500">Batal</button>
			<button onclick="saveKategori()" class="px-4 py-2 rounded bg-red-500 hover:bg-orange-500 text-white">Simpan</button>
		</div>
	</div>
</div>

<?php push('scripts', '<script src="scripts/kategori.js"></script>') ?>
