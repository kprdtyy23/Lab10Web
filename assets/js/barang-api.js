const hasil = document.getElementById("hasil");

async function getBarang() {
    try {
        const response = await fetch("api/barang.php");
        const data = await response.json();

        hasil.textContent = JSON.stringify(data, null, 2);

    } catch (error) {
        hasil.textContent = "Error: " + error.message;
    }
}

document.getElementById("formBarang")
.addEventListener("submit", async function(e) {

    e.preventDefault();

    const formData = new FormData(this);
    const barang = Object.fromEntries(formData.entries());

    try {
        const response = await fetch("api/barang.php", {
            method: "POST",
            headers: {
                "Content-Type": "application/json",
                "X-CSRF-Token": csrfToken
            },
            body: JSON.stringify(barang)
        });

        const data = await response.json();

        hasil.textContent = JSON.stringify(data, null, 2);

        if (response.ok && data.status) {
            this.reset();
        }

    } catch (error) {
        hasil.textContent = "Error: " + error.message;
    }
});
// PUT - Edit Barang
document.getElementById("formEdit")
.addEventListener("submit", async function(e) {

    e.preventDefault();

    const data = Object.fromEntries(
        new FormData(this).entries()
    );

    try {
        const response = await fetch("api/barang.php", {
            method: "PUT",
            headers: {
                "Content-Type": "application/json",
                "X-CSRF-Token": csrfToken
            },
            body: JSON.stringify(data)
        });

        const result = await response.json();

        hasil.textContent = JSON.stringify(result, null, 2);

        if (response.ok && result.status) {
            this.reset();
        }

    } catch (error) {
        hasil.textContent = "Error: " + error.message;
    }
});


// DELETE - Hapus Barang
document.getElementById("formHapus")
.addEventListener("submit", async function(e) {

    e.preventDefault();

    if (!confirm("Yakin ingin menghapus barang?")) {
        return;
    }

    const data = Object.fromEntries(
        new FormData(this).entries()
    );

    try {
        const response = await fetch("api/barang.php", {
            method: "DELETE",
            headers: {
                "Content-Type": "application/json",
                "X-CSRF-Token": csrfToken
            },
            body: JSON.stringify(data)
        });

        const result = await response.json();

        hasil.textContent = JSON.stringify(result, null, 2);

        if (response.ok && result.status) {
            this.reset();
        }

    } catch (error) {
        hasil.textContent = "Error: " + error.message;
    }
});