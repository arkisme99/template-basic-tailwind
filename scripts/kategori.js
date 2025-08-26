let categories = [];
let editIndex = null;
const pageSize = 5;
let currentPage = 1;

function renderList() {
  const listContainer = document.getElementById("kategoriList");
  listContainer.innerHTML = "";
  const start = (currentPage - 1) * pageSize;
  const paginated = categories.slice(start, start + pageSize);
  paginated.forEach((cat, index) => {
    listContainer.innerHTML += `
<div class='p-4 bg-white dark:bg-gray-800 rounded-lg shadow hover:scale-105 transition-transform flex justify-between items-center'>
<span>${cat}</span>
<div class='space-x-2'>
<button onclick='editKategori(${
      start + index
    })' class='px-2 py-1 rounded bg-orange-400 hover:bg-orange-500 text-white'>Edit</button>
<button onclick='deleteKategori(${
      start + index
    })' class='px-2 py-1 rounded bg-red-500 hover:bg-red-600 text-white'>Hapus</button>
</div>
</div>`;
  });
  renderPagination();
}
function renderPagination() {
  const totalPages = Math.ceil(categories.length / pageSize);
  const pagination = document.getElementById("pagination");
  pagination.innerHTML = "";
  for (let i = 1; i <= totalPages; i++) {
    pagination.innerHTML += `<button onclick='gotoPage(${i})' class='px-3 py-1 rounded ${
      i === currentPage
        ? "bg-red-500 text-white"
        : "bg-gray-300 dark:bg-gray-700"
    }'>${i}</button>`;
  }
}

function gotoPage(page) {
  currentPage = page;
  renderList();
}

function openModal(edit = false) {
  document.getElementById("kategoriModal").classList.remove("hidden");
  document.getElementById("kategoriModal").classList.add("modal-active");
  document.getElementById("modalTitle").innerText = edit
    ? "Edit Kategori"
    : "Tambah Kategori";
  document.getElementById("kategoriName").value = edit
    ? categories[editIndex]
    : "";
}

function closeModal() {
  document.getElementById("kategoriModal").classList.add("hidden");
  document.getElementById("kategoriModal").classList.remove("modal-active");
}

function saveKategori() {
  const name = document.getElementById("kategoriName").value.trim();
  if (name) {
    if (editIndex !== null) {
      categories[editIndex] = name;
      editIndex = null;
    } else {
      categories.push(name);
    }
    closeModal();
    renderList();
  }
}

function editKategori(index) {
  editIndex = index;
  openModal(true);
}

function deleteKategori(index) {
  Swal.fire({
    title: "Yakin ingin hapus?",
    icon: "warning",
    showCancelButton: true,
    confirmButtonText: "Ya, hapus",
    cancelButtonText: "Batal",
    confirmButtonColor: "#dc2626",
  }).then((result) => {
    if (result.isConfirmed) {
      categories.splice(index, 1);
      renderList();
    }
  });
}
