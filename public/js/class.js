document.addEventListener("DOMContentLoaded", () => {
    // ========= MODAL ELEMENT =========
    const formModal = document.getElementById("formModal");
    const detailModal = document.getElementById("detailModal");
    const deleteModal = document.getElementById("deleteModal");

    // ========= BUTTON =========
    const tambahBtn = document.getElementById("tambahKelasBtn");
    const closeFormBtn = document.getElementById("closeFormModal");
    const cancelFormBtn = document.getElementById("cancelFormBtn");
    const closeDetailBtn = document.getElementById("closeDetailModal");
    const closeDetailBtn2 = document.getElementById("closeDetailModalBtn");
    const cancelDeleteBtn = document.getElementById("cancelDeleteBtn");
    const closeToast = document.getElementById("closeToast");

    // ========= FORM ELEMENTS =========
    const kelasForm = document.getElementById("kelasForm");
    const formModalTitle = document.getElementById("formModalTitle");
    const kelasIdInput = document.getElementById("kelasId");
    const submitFormBtn = document.getElementById("submitFormBtn");

    // ========= SEARCH AND FILTER =========
    const searchInput = document.getElementById("searchInput");
    const filterJurusan = document.getElementById("filterJurusan");
    const filterTahunAjaran = document.getElementById("filterTahunAjaran");

    // ========= OPEN TAMBAH =========
    tambahBtn?.addEventListener("click", () => {
        resetForm();
        formModalTitle.textContent = "Tambah Kelas Baru";
        submitFormBtn.innerHTML =
            '<i class="fas fa-save mr-2"></i> Simpan Data';
        formModal.classList.remove("hidden");
    });

    // ========= CLOSE FORM =========
    closeFormBtn?.addEventListener("click", () =>
        formModal.classList.add("hidden")
    );
    cancelFormBtn?.addEventListener("click", () =>
        formModal.classList.add("hidden")
    );

    // ========= CLOSE DETAIL =========
    closeDetailBtn?.addEventListener("click", () =>
        detailModal.classList.add("hidden")
    );
    closeDetailBtn2?.addEventListener("click", () =>
        detailModal.classList.add("hidden")
    );

    // ========= CLOSE DELETE =========
    cancelDeleteBtn?.addEventListener("click", () =>
        deleteModal.classList.add("hidden")
    );

    // ========= CLOSE TOAST =========
    closeToast?.addEventListener("click", () => {
        document.getElementById("successToast").classList.add("hidden");
    });

    // ========= DETAIL BUTTON =========
    document.addEventListener("click", (e) => {
        if (e.target.closest(".detail-btn")) {
            const btn = e.target.closest(".detail-btn");
            const id = btn.dataset.id;
            showDetail(id);
        }
    });

    // ========= EDIT BUTTON =========
    document.addEventListener("click", (e) => {
        if (e.target.closest(".edit-btn")) {
            const btn = e.target.closest(".edit-btn");
            const id = btn.dataset.id;
            showEditForm(id);
        }
    });

    // ========= EDIT FROM DETAIL =========
    document.addEventListener("click", (e) => {
        if (e.target.closest(".edit-from-detail-btn")) {
            const btn = e.target.closest(".edit-from-detail-btn");
            const id = btn.dataset.id;
            detailModal.classList.add("hidden");
            setTimeout(() => showEditForm(id), 300);
        }
    });

    // ========= DELETE BUTTON =========
    document.addEventListener("click", (e) => {
        if (e.target.closest(".delete-btn")) {
            const btn = e.target.closest(".delete-btn");
            const id = btn.dataset.id;
            const kelasName = btn
                .closest("tr")
                .querySelector(
                    "td:nth-child(2) .text-sm.font-bold"
                ).textContent;
            showDeleteModal(id, kelasName);
        }
    });

    // ========= SEARCH AND FILTER =========
    searchInput?.addEventListener(
        "input",
        debounce(function () {
            applyFilters();
        }, 300)
    );

    filterJurusan?.addEventListener("change", () => applyFilters());
    filterTahunAjaran?.addEventListener("change", () => applyFilters());

    // ========= FORM SUBMISSION =========
    kelasForm?.addEventListener("submit", async (e) => {
        e.preventDefault();

        const formData = new FormData(kelasForm);
        const data = Object.fromEntries(formData.entries());
        const id = kelasIdInput.value;
        const isEdit = !!id;

        // Validasi
        if (
            !data.tingkat ||
            !data.jurusan ||
            !data.nomor_kelas ||
            !data.wali_kelas ||
            !data.tahun_ajaran ||
            !data.kapasitas
        ) {
            showToast(
                "Error",
                "Harap lengkapi semua field yang wajib diisi!",
                "error"
            );
            return;
        }

        // Generate nama kelas
        data.nama_kelas = `${data.tingkat} ${data.jurusan} ${data.nomor_kelas}`;

        // Submit form
        const url = isEdit ? `/kelas/${id}` : "/kelas";
        const method = isEdit ? "PUT" : "POST";

        try {
            submitFormBtn.disabled = true;
            submitFormBtn.innerHTML =
                '<i class="fas fa-spinner fa-spin mr-2"></i> Menyimpan...';

            const response = await fetch(url, {
                method: method,
                headers: {
                    "Content-Type": "application/json",
                    "X-CSRF-TOKEN": document.querySelector(
                        'meta[name="csrf-token"]'
                    ).content,
                },
                body: JSON.stringify(data),
            });

            const result = await response.json();

            if (result.success) {
                showToast("Berhasil!", result.message, "success");
                resetForm();
                formModal.classList.add("hidden");

                // Reload halaman setelah 1.5 detik
                setTimeout(() => {
                    window.location.reload();
                }, 1500);
            } else {
                showToast(
                    "Error",
                    "Terjadi kesalahan saat menyimpan data",
                    "error"
                );
                if (result.errors) {
                    console.error("Validation errors:", result.errors);
                }
            }
        } catch (error) {
            console.error("Error:", error);
            showToast("Error", "Terjadi kesalahan jaringan", "error");
        } finally {
            submitFormBtn.disabled = false;
            submitFormBtn.innerHTML = isEdit
                ? '<i class="fas fa-save mr-2"></i> Update Data'
                : '<i class="fas fa-save mr-2"></i> Simpan Data';
        }
    });

    // ========= CONFIRM DELETE =========
    document
        .getElementById("confirmDeleteBtn")
        ?.addEventListener("click", async function () {
            const id = this.dataset.id;

            try {
                this.disabled = true;
                this.innerHTML =
                    '<i class="fas fa-spinner fa-spin mr-2"></i> Menghapus...';

                const response = await fetch(`/kelas/${id}`, {
                    method: "DELETE",
                    headers: {
                        "Content-Type": "application/json",
                        "X-CSRF-TOKEN": document.querySelector(
                            'meta[name="csrf-token"]'
                        ).content,
                    },
                });

                console.log(response.status); // <-- LIHAT INI
                const text = await response.text();
                console.log(text);

                const result = await response.json();

                if (result.success) {
                    showToast("Berhasil!", result.message, "success");
                    deleteModal.classList.add("hidden");

                    // Hapus baris dari tabel
                    const row = document.querySelector(`tr[data-id="${id}"]`);
                    if (row) {
                        row.remove();
                    }

                    // Update statistik
                    updateStatistics();

                    // Jika tidak ada data lagi, tampilkan pesan kosong
                    const tableBody = document.getElementById("kelasTableBody");
                    if (tableBody && tableBody.children.length === 0) {
                        tableBody.innerHTML = `
                        <tr>
                            <td colspan="7" class="px-6 py-4 text-center text-gray-500">
                                <div class="flex flex-col items-center justify-center py-8">
                                    <i class="fas fa-school text-4xl text-gray-300 mb-4"></i>
                                    <p class="text-lg font-medium text-gray-700">Belum ada data kelas</p>
                                    <p class="text-gray-500 mt-2">Klik tombol "Tambah Kelas Baru" untuk menambahkan data pertama</p>
                                </div>
                            </td>
                        </tr>
                    `;
                    }
                } else {
                    showToast("Error", "Gagal menghapus data", "error");
                }
            } catch (error) {
                console.error("Error:", error);
                showToast("Error", "Terjadi kesalahan jaringan", "error");
            } finally {
                this.disabled = false;
                this.innerHTML =
                    '<i class="fas fa-trash-alt mr-2"></i> Hapus Data';
            }
        });

    // ========= FUNCTIONS =========

    // Reset form
    function resetForm() {
        kelasForm.reset();
        kelasIdInput.value = "";
        // Reset select fields
        document.getElementById("tingkat").selectedIndex = 0;
        document.getElementById("jurusan").selectedIndex = 0;
        document.getElementById("wali_kelas").selectedIndex = 0;
        document.getElementById("tahun_ajaran").selectedIndex = 0;
    }

    // Show detail modal
    async function showDetail(id) {
        try {
            const response = await fetch(`/kelas/${id}`);
            const result = await response.json();

            if (result.success) {
                const data = result.data;

                // Set data ke modal detail
                document.getElementById(
                    "modalTitle"
                ).textContent = `Detail ${data.nama_kelas}`;
                document.getElementById("detailNamaKelas").textContent =
                    data.nama_kelas;
                document.getElementById("detailJurusan").textContent =
                    data.jurusan;
                document.getElementById("detailTahunAjaran").textContent =
                    data.tahun_ajaran;

                // Set wali kelas info
                const waliKelasFoto = {
                    1: "https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?ixlib=rb-1.2.1&auto=format&fit=facearea&facepad=2&w=256&h=256&q=80",
                    2: "https://images.unsplash.com/photo-1494790108755-2616b612b786?ixlib=rb-1.2.1&auto=format&fit=facearea&facepad=2&w=256&h=256&q=80",
                    3: "https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?ixlib=rb-1.2.1&auto=format&fit=facearea&facepad=2&w=256&h=256&q=80",
                    4: "https://images.unsplash.com/photo-1500648767791-00dcc994a43e?ixlib=rb-1.2.1&auto=format&fit=facearea&facepad=2&w=256&h=256&q=80",
                    5: "https://images.unsplash.com/photo-1507591064344-4c6ce005-128-20fdd4a74db1?ixlib=rb-1.2.1&auto=format&fit=facearea&facepad=2&w=256&h=256&q=80",
                    6: "https://images.unsplash.com/photo-1534528741775-53994a69daeb?ixlib=rb-1.2.1&auto=format&fit=facearea&facepad=2&w=256&h=256&q=80",
                };

                document.getElementById("detailWaliKelasFoto").src =
                    waliKelasFoto[data.wali_kelas] || waliKelasFoto["1"];
                document.getElementById("detailWaliKelasNama").textContent =
                    data.wali_kelas_nama;
                document.getElementById("detailWaliKelasJabatan").textContent =
                    "Wali Kelas";
                document.getElementById("detailWaliKelasEmail").textContent =
                    "wali.kelas@smkn1probolinggo.sch.id";

                // Set statistics
                const jumlahSiswa = data.kapasitas || 40;
                const progressSiswa = Math.min(100, (jumlahSiswa / 40) * 100);

                document.getElementById(
                    "detailJumlahSiswa"
                ).textContent = `${jumlahSiswa}/40`;
                document.getElementById(
                    "detailProgressSiswa"
                ).style.width = `${progressSiswa}%`;

                document.getElementById("detailDeskripsi").textContent =
                    data.deskripsi || "Tidak ada deskripsi";

                // Set edit button data-id
                document
                    .querySelector(".edit-from-detail-btn")
                    .setAttribute("data-id", id);

                // Show modal
                detailModal.classList.remove("hidden");
            }
        } catch (error) {
            console.error("Error:", error);
            showToast("Error", "Gagal memuat data detail", "error");
        }
    }

    // Show edit form
    async function showEditForm(id) {
        try {
            const response = await fetch(`/kelas/${id}/edit`);
            const html = await response.text();

            // Buat temporary element untuk parsing HTML
            const tempDiv = document.createElement("div");
            tempDiv.innerHTML = html;

            // Cari form di response
            const form = tempDiv.querySelector("#kelasForm");
            if (form) {
                // Isi form dengan data dari response
                const hiddenInput = form.querySelector("#kelasId");
                const namaKelasInput = form.querySelector("#nama_kelas");
                const tingkatSelect = form.querySelector("#tingkat");
                const jurusanSelect = form.querySelector("#jurusan");
                const nomorKelasInput = form.querySelector("#nomor_kelas");
                const waliKelasSelect = form.querySelector("#wali_kelas");
                const tahunAjaranSelect = form.querySelector("#tahun_ajaran");
                const kapasitasInput = form.querySelector("#kapasitas");
                const ruanganInput = form.querySelector("#ruangan");
                const deskripsiTextarea = form.querySelector("#deskripsi");
                const statusRadio = form.querySelector(
                    `input[name="status"][value="${
                        form.querySelector("#status")?.value || "aktif"
                    }"]`
                );

                // Isi form di modal
                if (hiddenInput) kelasIdInput.value = hiddenInput.value;
                if (namaKelasInput)
                    document.getElementById("nama_kelas").value =
                        namaKelasInput.value;
                if (tingkatSelect) {
                    document.getElementById("tingkat").value =
                        tingkatSelect.value;
                }
                if (jurusanSelect) {
                    document.getElementById("jurusan").value =
                        jurusanSelect.value;
                }
                if (nomorKelasInput)
                    document.getElementById("nomor_kelas").value =
                        nomorKelasInput.value;
                if (waliKelasSelect) {
                    document.getElementById("wali_kelas").value =
                        waliKelasSelect.value;
                }
                if (tahunAjaranSelect) {
                    document.getElementById("tahun_ajaran").value =
                        tahunAjaranSelect.value;
                }
                if (kapasitasInput)
                    document.getElementById("kapasitas").value =
                        kapasitasInput.value;
                if (ruanganInput)
                    document.getElementById("ruangan").value =
                        ruanganInput.value || "";
                if (deskripsiTextarea)
                    document.getElementById("deskripsi").value =
                        deskripsiTextarea.value || "";
                if (statusRadio) statusRadio.checked = true;

                formModalTitle.textContent = "Edit Data Kelas";
                submitFormBtn.innerHTML =
                    '<i class="fas fa-save mr-2"></i> Update Data';
                formModal.classList.remove("hidden");
            }
        } catch (error) {
            console.error("Error:", error);
            showToast("Error", "Gagal memuat form edit", "error");
        }
    }

    // Show delete modal
    function showDeleteModal(id, kelasName) {
        document.getElementById("deleteKelasName").textContent = kelasName;
        document.getElementById("confirmDeleteBtn").dataset.id = id;
        deleteModal.classList.remove("hidden");
    }

    // Show toast notification
    function showToast(title, message, type = "success") {
        const toast = document.getElementById("successToast");
        const toastTitle = document.getElementById("toastTitle");
        const toastMessage = document.getElementById("toastMessage");

        // Set warna berdasarkan type
        if (type === "error") {
            toast.querySelector("div").className =
                "bg-red-500 text-white px-6 py-4 rounded-lg shadow-lg flex items-center";
            toast.querySelector("i").className =
                "fas fa-exclamation-circle text-xl mr-3";
        } else if (type === "warning") {
            toast.querySelector("div").className =
                "bg-yellow-500 text-white px-6 py-4 rounded-lg shadow-lg flex items-center";
            toast.querySelector("i").className =
                "fas fa-exclamation-triangle text-xl mr-3";
        } else {
            toast.querySelector("div").className =
                "bg-green-500 text-white px-6 py-4 rounded-lg shadow-lg flex items-center";
            toast.querySelector("i").className =
                "fas fa-check-circle text-xl mr-3";
        }

        toastTitle.textContent = title;
        toastMessage.textContent = message;
        toast.classList.remove("hidden");

        // Auto hide after 5 seconds
        setTimeout(() => {
            toast.classList.add("hidden");
        }, 5000);
    }

    // Apply filters
    function applyFilters() {
        const search = searchInput.value;
        const jurusan = filterJurusan.value;
        const tahunAjaran = filterTahunAjaran.value;

        // Build query string
        const params = new URLSearchParams();
        if (search) params.append("search", search);
        if (jurusan) params.append("jurusan", jurusan);
        if (tahunAjaran) params.append("tahun_ajaran", tahunAjaran);

        // Redirect dengan filter
        window.location.href = `/kelas?${params.toString()}`;
    }

    // Update statistics
    function updateStatistics() {
        const rows = document.querySelectorAll(
            '#kelasTableBody tr:not([style*="display: none"])'
        );
        const totalKelas = rows.length;
        const totalSiswa = Array.from(rows).reduce((sum, row) => {
            const kapasitasText =
                row.querySelector("td:nth-child(5)").textContent;
            const match = kapasitasText.match(/(\d+)\/40/);
            return sum + (match ? parseInt(match[1]) : 0);
        }, 0);

        // Update UI jika ada elemen statistik
        const totalKelasEl = document.querySelector(".statistik-total-kelas");
        const totalSiswaEl = document.querySelector(".statistik-total-siswa");

        if (totalKelasEl) totalKelasEl.textContent = totalKelas;
        if (totalSiswaEl) totalSiswaEl.textContent = totalSiswa;
    }

    // Debounce function untuk search
    function debounce(func, wait) {
        let timeout;
        return function executedFunction(...args) {
            const later = () => {
                clearTimeout(timeout);
                func(...args);
            };
            clearTimeout(timeout);
            timeout = setTimeout(later, wait);
        };
    }

    // Close modals when clicking outside
    window.addEventListener("click", (e) => {
        if (e.target === detailModal) detailModal.classList.add("hidden");
        if (e.target === formModal) formModal.classList.add("hidden");
        if (e.target === deleteModal) deleteModal.classList.add("hidden");
    });

    // Keyboard shortcuts
    document.addEventListener("keydown", (e) => {
        if (e.key === "Escape") {
            if (!detailModal.classList.contains("hidden"))
                detailModal.classList.add("hidden");
            if (!formModal.classList.contains("hidden"))
                formModal.classList.add("hidden");
            if (!deleteModal.classList.contains("hidden"))
                deleteModal.classList.add("hidden");
        }

        // Ctrl/Cmd + F to focus search
        if ((e.ctrlKey || e.metaKey) && e.key === "f") {
            e.preventDefault();
            searchInput?.focus();
        }

        // Ctrl/Cmd + N to add new class
        if ((e.ctrlKey || e.metaKey) && e.key === "n") {
            e.preventDefault();
            tambahBtn?.click();
        }
    });

    // Set filter values from URL
    function setFilterValuesFromUrl() {
        const urlParams = new URLSearchParams(window.location.search);
        if (searchInput && urlParams.has("search")) {
            searchInput.value = urlParams.get("search");
        }
        if (filterJurusan && urlParams.has("jurusan")) {
            filterJurusan.value = urlParams.get("jurusan");
        }
        if (filterTahunAjaran && urlParams.has("tahun_ajaran")) {
            filterTahunAjaran.value = urlParams.get("tahun_ajaran");
        }
    }

    // Initialize
    setFilterValuesFromUrl();
});
