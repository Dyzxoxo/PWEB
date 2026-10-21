document.getElementById("formLogin").addEventListener("submit", function (e) {
  e.preventDefault();
  let user = document.getElementById("username").value.trim();
  let pass = document.getElementById("password").value.trim();

  if (user == "admin" && pass == "admin123") {
    alert("Login berhasil");
    window.location.href = "anggota.html";
  } else {
    tampilPesan("Username atau password salah.", "danger");
  }
});
