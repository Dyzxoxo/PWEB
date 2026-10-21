let form = document.getElementById("formDaftar");

form.addEventListener("submit", function (e) {
  e.preventDefault();

  let anggota = {
    nama: document.getElementById("nama").value.trim(),
    nrp: document.getElementById("nrp").value.trim(),
    prodi: document.getElementById("prodi").value.trim(),
    alamat: document.getElementById("alamat").value.trim(),
    telepon: document.getElementById("telepon").value.trim(),
    email: document.getElementById("email").value.trim(),
    jenis: document.getElementById("jenis").value
  };

  let error = cekForm(anggota, -1);
  if (error.length > 0) {
    tampilPesan(error.join("<br>"), "danger");
    return;
  }

  let data = getAnggota();
  data.push(anggota);
  simpanAnggota(data);

  tampilPesan("Pendaftaran berhasil!", "success");
  form.reset();
});
