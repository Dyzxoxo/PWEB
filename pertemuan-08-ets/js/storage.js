// ambil data anggota dari localStorage
function getAnggota() {
  let data = localStorage.getItem("anggota");
  if (data == null) {
    return [];
  }
  return JSON.parse(data);
}

// simpan data anggota ke localStorage
function simpanAnggota(data) {
  localStorage.setItem("anggota", JSON.stringify(data));
}

// cek isi form, hasilnya array pesan error
function cekForm(anggota, indexEdit) {
  let error = [];

  if (anggota.nama == "" || anggota.nrp == "" || anggota.prodi == "" ||
      anggota.alamat == "" || anggota.telepon == "" || anggota.email == "" ||
      anggota.jenis == "") {
    error.push("Semua kolom wajib diisi.");
  }

  if (anggota.email != "" && !anggota.email.includes("@")) {
    error.push("Format email tidak valid.");
  }

  let data = getAnggota();
  for (let i = 0; i < data.length; i++) {
    if (data[i].nrp == anggota.nrp && i != indexEdit) {
      error.push("NRP/NIP sudah terdaftar.");
    }
  }

  return error;
}

// tampilkan pesan di elemen #pesan
function tampilPesan(teks, jenis) {
  document.getElementById("pesan").innerHTML =
    '<div class="alert alert-' + jenis + '">' + teks + '</div>';
}
