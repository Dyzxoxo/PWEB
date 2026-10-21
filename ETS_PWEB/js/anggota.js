let modalDetail = new bootstrap.Modal(document.getElementById("modalDetail"));
let modalEdit = new bootstrap.Modal(document.getElementById("modalEdit"));

// warna badge sesuai jenis keanggotaan
function warnaBadge(jenis) {
  if (jenis == "Mahasiswa") return "bg-primary";
  if (jenis == "Dosen") return "bg-success";
  return "bg-warning text-dark";
}

function tampilTabel() {
  let data = getAnggota();
  let cari = document.getElementById("cari").value.toLowerCase();
  let isi = "";
  let no = 1;

  for (let i = 0; i < data.length; i++) {
    let a = data[i];
    if (a.nama.toLowerCase().includes(cari) || a.nrp.includes(cari)) {
      isi += "<tr>" +
        "<td>" + no + "</td>" +
        "<td>" + a.nama + "</td>" +
        "<td>" + a.nrp + "</td>" +
        "<td>" + a.prodi + "</td>" +
        "<td><span class=\"badge " + warnaBadge(a.jenis) + "\">" + a.jenis + "</span></td>" +
        "<td>" +
        '<button class="btn btn-info btn-sm" onclick="detail(' + i + ')" title="Detail"><i class="bi bi-eye"></i></button> ' +
        '<button class="btn btn-warning btn-sm" onclick="edit(' + i + ')" title="Edit"><i class="bi bi-pencil"></i></button> ' +
        '<button class="btn btn-danger btn-sm" onclick="hapus(' + i + ')" title="Hapus"><i class="bi bi-trash"></i></button>' +
        "</td>" +
        "</tr>";
      no++;
    }
  }

  if (isi == "") {
    isi = '<tr><td colspan="6" class="text-center">Data tidak ada</td></tr>';
  }
  document.getElementById("tabel").innerHTML = isi;
  document.getElementById("total").innerText = data.length;
}

function detail(i) {
  let a = getAnggota()[i];
  document.getElementById("isiDetail").innerHTML =
    "<p><b>Nama:</b> " + a.nama + "</p>" +
    "<p><b>NRP/NIP:</b> " + a.nrp + "</p>" +
    "<p><b>Program Studi:</b> " + a.prodi + "</p>" +
    "<p><b>Alamat:</b> " + a.alamat + "</p>" +
    "<p><b>Telepon:</b> " + a.telepon + "</p>" +
    "<p><b>Email:</b> " + a.email + "</p>" +
    "<p><b>Jenis:</b> " + a.jenis + "</p>";
  modalDetail.show();
}

function edit(i) {
  let a = getAnggota()[i];
  document.getElementById("editIndex").value = i;
  document.getElementById("editNama").value = a.nama;
  document.getElementById("editNrp").value = a.nrp;
  document.getElementById("editProdi").value = a.prodi;
  document.getElementById("editAlamat").value = a.alamat;
  document.getElementById("editTelepon").value = a.telepon;
  document.getElementById("editEmail").value = a.email;
  document.getElementById("editJenis").value = a.jenis;
  modalEdit.show();
}

function simpanEdit() {
  let i = Number(document.getElementById("editIndex").value);
  let anggota = {
    nama: document.getElementById("editNama").value.trim(),
    nrp: document.getElementById("editNrp").value.trim(),
    prodi: document.getElementById("editProdi").value.trim(),
    alamat: document.getElementById("editAlamat").value.trim(),
    telepon: document.getElementById("editTelepon").value.trim(),
    email: document.getElementById("editEmail").value.trim(),
    jenis: document.getElementById("editJenis").value
  };

  let error = cekForm(anggota, i);
  if (error.length > 0) {
    alert(error.join("\n"));
    return;
  }

  let data = getAnggota();
  data[i] = anggota;
  simpanAnggota(data);
  modalEdit.hide();
  tampilTabel();
  tampilPesan("Data berhasil diubah.", "success");
}

function hapus(i) {
  if (confirm("Anda yakin ingin menghapus data ini?")) {
    let data = getAnggota();
    data.splice(i, 1);
    simpanAnggota(data);
    tampilTabel();
    tampilPesan("Data berhasil dihapus.", "success");
  }
}

tampilTabel();
