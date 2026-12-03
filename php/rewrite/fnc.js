function simpanKategori() {
    var kode = document.getElementById("kode_kategori").value.trim();
    var nama = document.getElementById("nama_kategori").value.trim();
    if (kode === "" || nama === "") {
        alert("Kode kategori dan nama kategori wajib diisi.");
        return false;
    }
    return confirm("Simpan kategori " + nama + "?");
}
function kembaliDashboard() {
    window.location.href = "index.php";
}
