// Filter tabel berdasarkan tanggal (untuk halaman detail pasien)
function filterTanggal() {
    let awal = document.getElementById("awal").value;
    let akhir = document.getElementById("akhir").value;
    let table = document.getElementById("tabelRiwayat");
    let tr = table.getElementsByTagName("tr");

    for (let i = 1; i < tr.length; i++) {
        let td = tr[i].getElementsByTagName("td")[0];
        if (td) {
            let tgl = td.innerText;
            if ((awal === "" || tgl >= awal) && (akhir === "" || tgl <= akhir)) {
                tr[i].style.display = "";
            } else {
                tr[i].style.display = "none";
            }
        }
    }
}
