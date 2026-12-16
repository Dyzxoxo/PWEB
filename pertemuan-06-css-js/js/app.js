document.addEventListener('DOMContentLoaded', () => {
    // 1. Data Mahasiswa (50 Data)
    const initialStudents = [
        { nim: "5025231001", nama: "Aditya Pratama", jurusan: "Informatika", email: "aditya@gmail.com" },
        { nim: "5025231002", nama: "Budi Santoso", jurusan: "Sistem Informasi", email: "budi@gmail.com" },
        { nim: "5025231003", nama: "Citra Dewi", jurusan: "Teknik Komputer", email: "citra@gmail.com" },
        { nim: "5025231004", nama: "Dewa Purnama", jurusan: "Manajemen", email: "dewa@gmail.com" },
        { nim: "5025231005", nama: "Eka Wijaya", jurusan: "Informatika", email: "eka@gmail.com" },
        { nim: "5025231006", nama: "Fajar Nugraha", jurusan: "Sistem Informasi", email: "fajar@gmail.com" },
        { nim: "5025231007", nama: "Gita Gutawa", jurusan: "Teknik Komputer", email: "gita@gmail.com" },
        { nim: "5025231008", nama: "Hendra Setiawan", jurusan: "Manajemen", email: "hendra@gmail.com" },
        { nim: "5025231009", nama: "Indah Permata", jurusan: "Informatika", email: "indah@gmail.com" },
        { nim: "5025231010", nama: "Joko Widodo", jurusan: "Sistem Informasi", email: "joko@gmail.com" },
        { nim: "5025231011", nama: "Kevin Sanjaya", jurusan: "Teknik Komputer", email: "kevin@gmail.com" },
        { nim: "5025231012", nama: "Lestari Putri", jurusan: "Manajemen", email: "lestari@gmail.com" },
        { nim: "5025231013", nama: "Muhammad Rizky", jurusan: "Informatika", email: "muhammad@gmail.com" },
        { nim: "5025231014", nama: "Nadia Utami", jurusan: "Sistem Informasi", email: "nadia@gmail.com" },
        { nim: "5025231015", nama: "Oktavia Ramadhani", jurusan: "Teknik Komputer", email: "oktavia@gmail.com" },
        { nim: "5025231016", nama: "Putra Ageng", jurusan: "Manajemen", email: "putra@gmail.com" },
        { nim: "5025231017", nama: "Qori Sandioriva", jurusan: "Informatika", email: "qori@gmail.com" },
        { nim: "5025231018", nama: "Rahmat Hidayat", jurusan: "Sistem Informasi", email: "rahmat@gmail.com" },
        { nim: "5025231019", nama: "Siti Nurhaliza", jurusan: "Teknik Komputer", email: "siti@gmail.com" },
        { nim: "5025231020", nama: "Taufik Hidayat", jurusan: "Manajemen", email: "taufik@gmail.com" },
        { nim: "5025231021", nama: "Utami Dewi", jurusan: "Informatika", email: "utami@gmail.com" },
        { nim: "5025231022", nama: "Vina Panduwinata", jurusan: "Sistem Informasi", email: "vina@gmail.com" },
        { nim: "5025231023", nama: "Wahyu Hidayat", jurusan: "Teknik Komputer", email: "wahyu@gmail.com" },
        { nim: "5025231024", nama: "Xavier Marks", jurusan: "Manajemen", email: "xavier@gmail.com" },
        { nim: "5025231025", nama: "Yulia Rahma", jurusan: "Informatika", email: "yulia@gmail.com" },
        { nim: "5025231026", nama: "Zainal Abidin", jurusan: "Sistem Informasi", email: "zainal@gmail.com" },
        { nim: "5025231027", nama: "Ahmad Dahlan", jurusan: "Teknik Komputer", email: "ahmad@gmail.com" },
        { nim: "5025231028", nama: "Bagas Kara", jurusan: "Manajemen", email: "bagas@gmail.com" },
        { nim: "5025231029", nama: "Cinta Laura", jurusan: "Informatika", email: "cinta@gmail.com" },
        { nim: "5025231030", nama: "Dini Aminarti", jurusan: "Sistem Informasi", email: "dini@gmail.com" },
        { nim: "5025231031", nama: "Eko Prasetyo", jurusan: "Teknik Komputer", email: "eko@gmail.com" },
        { nim: "5025231032", nama: "Farhan Zahir", jurusan: "Manajemen", email: "farhan@gmail.com" },
        { nim: "5025231033", nama: "Gilang Dirga", jurusan: "Informatika", email: "gilang@gmail.com" },
        { nim: "5025231034", nama: "Hany Puspita", jurusan: "Sistem Informasi", email: "hany@gmail.com" },
        { nim: "5025231035", nama: "Irfan Bachdim", jurusan: "Teknik Komputer", email: "irfan@gmail.com" },
        { nim: "5025231036", nama: "Julia Perez", jurusan: "Manajemen", email: "julia@gmail.com" },
        { nim: "5025231037", nama: "Kiki Amalia", jurusan: "Informatika", email: "kiki@gmail.com" },
        { nim: "5025231038", nama: "Lukman Sardi", jurusan: "Sistem Informasi", email: "lukman@gmail.com" },
        { nim: "5025231039", nama: "Maya Septha", jurusan: "Teknik Komputer", email: "maya@gmail.com" },
        { nim: "5025231040", nama: "Naufal Samudra", jurusan: "Manajemen", email: "naufal@gmail.com" },
        { nim: "5025231041", nama: "Omesh Ananda", jurusan: "Informatika", email: "omesh@gmail.com" },
        { nim: "5025231042", nama: "Panji Petualang", jurusan: "Sistem Informasi", email: "panji@gmail.com" },
        { nim: "5025231043", nama: "Rina Nose", jurusan: "Teknik Komputer", email: "rina@gmail.com" },
        { nim: "5025231044", nama: "Sule Wijaya", jurusan: "Manajemen", email: "sule@gmail.com" },
        { nim: "5025231045", nama: "Tukul Arwana", jurusan: "Informatika", email: "tukul@gmail.com" },
        { nim: "5025231046", nama: "Uus Kartika", jurusan: "Sistem Informasi", email: "uus@gmail.com" },
        { nim: "5025231047", nama: "Vicky Prasetyo", jurusan: "Teknik Komputer", email: "vicky@gmail.com" },
        { nim: "5025231048", nama: "Wika Salim", jurusan: "Manajemen", email: "wika@gmail.com" },
        { nim: "5025231049", nama: "Yadi Sembako", jurusan: "Informatika", email: "yadi@gmail.com" },
        { nim: "5025231050", nama: "Zaskia Gotik", jurusan: "Sistem Informasi", email: "zaskia@gmail.com" }
    ];

    // Variable State untuk Pagination
    let currentPage = 1;
    const rowsPerPage = 5;

    // Elemen DOM
    const studentForm = document.getElementById('studentForm');
    const tableBody = document.querySelector('.data-table tbody');
    const tableFooterInfo = document.querySelector('.table-footer span');
    const paginationContainer = document.querySelector('.pagination');

    // 2. Fungsi Render Tabel Sesuai Halaman
    function renderTable() {
        tableBody.innerHTML = '';

        // Hitung indeks awal dan akhir data untuk halaman aktif
        const startIndex = (currentPage - 1) * rowsPerPage;
        const endIndex = startIndex + rowsPerPage;
        const pageStudents = initialStudents.slice(startIndex, endIndex);

        // Masukkan data ke tabel
        pageStudents.forEach((student, index) => {
            const globalIndex = startIndex + index + 1; // Nomor urut global
            const row = document.createElement('tr');
            row.innerHTML = `
                <td>${globalIndex}</td>
                <td>${student.nim}</td>
                <td>${student.nama}</td>
                <td>${student.jurusan}</td>
                <td>${student.email}</td>
                <td>
                    <button type="button" class="btn-action edit">✏️</button>
                    <button type="button" class="btn-action delete" data-index="${startIndex + index}">🗑️</button>
                </td>
            `;
            tableBody.appendChild(row);
        });

        updateFooterAndPagination();
    }

    // 3. Fungsi Update Info Keterangan & Tombol Pagination
    function updateFooterAndPagination() {
        const totalData = initialStudents.length;
        const totalPages = Math.ceil(totalData / rowsPerPage) || 1;

        // Hitung rentang data yang tampil
        const startData = totalData === 0 ? 0 : (currentPage - 1) * rowsPerPage + 1;
        const endData = Math.min(currentPage * rowsPerPage, totalData);

        // Update teks info
        if (tableFooterInfo) {
            tableFooterInfo.textContent = `Menampilkan ${startData} - ${endData} dari ${totalData} data`;
        }

        // Render Tombol Pagination
        if (paginationContainer) {
            paginationContainer.innerHTML = '';

            // Tombol Prev «
            const prevBtn = document.createElement('button');
            prevBtn.innerHTML = '&laquo;';
            prevBtn.disabled = currentPage === 1;
            prevBtn.addEventListener('click', () => {
                if (currentPage > 1) {
                    currentPage--;
                    renderTable();
                }
            });
            paginationContainer.appendChild(prevBtn);

            // Tombol Angka Halaman
            for (let i = 1; i <= totalPages; i++) {
                const pageBtn = document.createElement('button');
                pageBtn.textContent = i;
                if (i === currentPage) {
                    pageBtn.classList.add('active');
                }
                pageBtn.addEventListener('click', () => {
                    currentPage = i;
                    renderTable();
                });
                paginationContainer.appendChild(pageBtn);
            }

            // Tombol Next »
            const nextBtn = document.createElement('button');
            nextBtn.innerHTML = '&raquo;';
            nextBtn.disabled = currentPage === totalPages;
            nextBtn.addEventListener('click', () => {
                if (currentPage < totalPages) {
                    currentPage++;
                    renderTable();
                }
            });
            paginationContainer.appendChild(nextBtn);
        }
    }

    // 4. Tambah Mahasiswa Baru
    studentForm.addEventListener('submit', (e) => {
        e.preventDefault();

        const nim = document.getElementById('nim').value.trim();
        const nama = document.getElementById('nama').value.trim();
        const jurusan = document.getElementById('jurusan').value;
        const email = document.getElementById('email').value.trim();

        if (!nim || !nama || !jurusan || !email) {
            alert('Harap isi semua bidang form!');
            return;
        }

        // Tambah ke array utama
        initialStudents.push({ nim, nama, jurusan, email });

        // Pindah ke halaman terakhir tempat data baru masuk
        currentPage = Math.ceil(initialStudents.length / rowsPerPage);

        renderTable();
        studentForm.reset();
    });

    // 5. Hapus Mahasiswa
    tableBody.addEventListener('click', (e) => {
        const deleteBtn = e.target.closest('.delete');
        if (deleteBtn) {
            const dataIndex = deleteBtn.getAttribute('data-index');
            if (confirm('Apakah Anda yakin ingin menghapus data ini?')) {
                initialStudents.splice(dataIndex, 1);

                // Sesuaikan halaman jika data di halaman aktif habis
                const totalPages = Math.ceil(initialStudents.length / rowsPerPage);
                if (currentPage > totalPages && totalPages > 0) {
                    currentPage = totalPages;
                }

                renderTable();
            }
        }
    });

    // Jalankan pertama kali
    renderTable();
});








// document.addEventListener('DOMContentLoaded', () => {
//     const studentForm = document.getElementById('studentForm');
//     const tableBody = document.querySelector('.data-table tbody');

//     if (!studentForm || !tableBody) return;

//     // Fungsi untuk memperbarui urutan nomor tabel secara dinamis
//     function updateRowNumbers() {
//         const rows = tableBody.querySelectorAll('tr');
//         rows.forEach((row, index) => {
//             // Kolom nomor berada di cell pertama (index 0)
//             row.cells[0].textContent = index + 1;
//         });
//     }

//     // 1. Tambah Mahasiswa Baru
//     studentForm.addEventListener('submit', (e) => {
//         e.preventDefault();

//         const nim = document.getElementById('nim').value.trim();
//         const nama = document.getElementById('nama').value.trim();
//         const jurusan = document.getElementById('jurusan').value;
//         const email = document.getElementById('email').value.trim();

//         if (!nim || !nama || !jurusan || !email) {
//             alert('Harap isi semua bidang form!');
//             return;
//         }

//         const newRow = document.createElement('tr');

//         // Gunakan class `btn-action edit` dan `btn-action delete` agar style tombol sama persis
//         newRow.innerHTML = `
//             <td></td>
//             <td>${nim}</td>
//             <td>${nama}</td>
//             <td>${jurusan}</td>
//             <td>${email}</td>
//             <td>
//                 <button type="button" class="btn-action edit">✏️</button>
//                 <button type="button" class="btn-action delete">🗑️</button>
//             </td>
//         `;

//         tableBody.appendChild(newRow);
        
//         // Urutkan ulang nomor setelah data baru masuk
//         updateRowNumbers();

//         studentForm.reset();
//     });

//     // 2. Hapus Data Mahasiswa & Urutkan Ulang
//     tableBody.addEventListener('click', (e) => {
//         // Cek jika elemen yang diklik adalah tombol delete atau ikon di dalamnya
//         const deleteBtn = e.target.closest('.delete');
//         if (deleteBtn) {
//             const row = deleteBtn.closest('tr');
//             if (confirm('Apakah Anda yakin ingin menghapus data ini?')) {
//                 row.remove();
//                 // Urutkan ulang nomor setelah ada baris yang dihapus
//                 updateRowNumbers();
//             }
//         }
//     });
// });