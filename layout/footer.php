
<footer class="footer-mmi">

    <div class="footer-container">

        <div class="footer-info">
            <h3>Museum Musik Indonesia</h3>

            <p>
                Media informasi dan pengenalan koleksi Museum Musik Indonesia
                sebagai bentuk pelestarian sejarah dan budaya musik.
            </p>
        </div>

        <div class="footer-copyright">
            <p>© 2026 Museum Musik Indonesia</p>
            <p>Anasya Febtiara Putri Riyanti | 250911724721</p>
        </div>

    </div>

</footer>

<script>
document.addEventListener("DOMContentLoaded", function () {

    const menuToggle = document.getElementById("menuToggle");
    const sidebar = document.getElementById("sidebar");
    const sidebarClose = document.getElementById("sidebarClose");
    const sidebarOverlay = document.getElementById("sidebarOverlay");

    // Memastikan semua elemen sidebar tersedia
    if (!menuToggle || !sidebar || !sidebarClose || !sidebarOverlay) {
        return;
    }

    // Membuka sidebar
    menuToggle.addEventListener("click", function () {
        sidebar.classList.add("active");
        sidebarOverlay.classList.add("active");

        menuToggle.setAttribute("aria-expanded", "true");
    });

    // Menutup sidebar melalui tombol X
    sidebarClose.addEventListener("click", function () {
        sidebar.classList.remove("active");
        sidebarOverlay.classList.remove("active");

        menuToggle.setAttribute("aria-expanded", "false");
    });

    // Menutup sidebar saat area luar diklik
    sidebarOverlay.addEventListener("click", function () {
        sidebar.classList.remove("active");
        sidebarOverlay.classList.remove("active");

        menuToggle.setAttribute("aria-expanded", "false");
    });

    // Menutup sidebar dengan tombol Escape
    document.addEventListener("keydown", function (event) {
        if (event.key === "Escape") {
            sidebar.classList.remove("active");
            sidebarOverlay.classList.remove("active");

            menuToggle.setAttribute("aria-expanded", "false");
        }
    });

});
</script>
