<footer class="footer">
    <div class="container footer-inner">
        <span>© 2026 Marko Radovanović · Beograd</span>
        <a href="mailto:kontakt@markoradovanovic.rs">kontakt@markoradovanovic.rs</a>
    </div>
</footer>
</body>
<script>
    const dlg = document.getElementById('navbarNav');
    document.querySelector('.navbar-toggler').addEventListener('click', () => dlg.showModal());
    dlg.querySelector('.btn-close').addEventListener('click', () => dlg.close());
</script>

<script>
    // 4) Filteri u galeriji projekata
    const filterBtns = document.querySelectorAll(".filter-btn");
    const items = document.querySelectorAll(".item");

    function applyFilter(cat) {
        filterBtns.forEach((b) => b.classList.toggle("active", b.dataset.filter === cat));
        items.forEach((it) => {
            const show = cat === "sve" || it.dataset.cat === cat;
            if (show) {
                it.classList.remove("hide");
                requestAnimationFrame(() => it.classList.remove("fade"));
            } else {
                it.classList.add("fade");
                setTimeout(() => { if (it.classList.contains("fade")) it.classList.add("hide"); }, 300);
            }
        });
    }
    filterBtns.forEach((b) => b.addEventListener("click", () => {
        applyFilter(b.dataset.filter);
        history.replaceState(null, "", b.dataset.filter === "sve" ? "projekti.html" : "#" + b.dataset.filter);
    }));
    if (filterBtns.length) {
        const fromHash = location.hash.replace("#", "");
        applyFilter(["kod", "foto"].includes(fromHash) ? fromHash : "sve");
        // dropdown linkovi na istoj strani (projekti.html#foto) menjaju filter bez ponovnog učitavanja
        window.addEventListener("hashchange", () => {
            const h = location.hash.replace("#", "");
            applyFilter(["kod", "foto"].includes(h) ? h : "sve");
        });
    }

    // 5) Lightbox (HTML <dialog>)
    const box = document.getElementById("lightbox");
    if (box) {
        const lbImg = box.querySelector("img");
        const lbTitle = box.querySelector("h3");
        const lbDesc = box.querySelector(".lb-desc");
        const lbTags = box.querySelector(".tags");
        let current = 0;

        const visibleItems = () => [...items].filter((i) => !i.classList.contains("hide") && !i.classList.contains("fade"));

        function show(item) {
            lbImg.src = item.dataset.img;
            lbImg.alt = item.dataset.title;
            lbTitle.textContent = item.dataset.title;
            lbDesc.textContent = item.dataset.desc;
            lbTags.innerHTML = "";
            item.dataset.tags.split(",").forEach((t) => {
                const s = document.createElement("span");
                s.className = "tag"; s.textContent = t.trim(); lbTags.appendChild(s);
            });

            if (item.dataset.link) {
                linkEl.href = item.dataset.link;
                linkEl.style.display = "inline-block";
            } else {
                linkEl.style.display = "none";
            }

        }
        function step(dir) {
            const list = visibleItems();
            current = (current + dir + list.length) % list.length;
            show(list[current]);
        }
        items.forEach((it) => it.addEventListener("click", () => {
            current = visibleItems().indexOf(it);
            show(it);
            box.showModal();
        }));
        box.querySelector(".lb-close").addEventListener("click", () => box.close());
        box.querySelector(".lb-prev").addEventListener("click", () => step(-1));
        box.querySelector(".lb-next").addEventListener("click", () => step(1));
        box.addEventListener("click", (e) => { if (e.target === box) box.close(); }); // klik van kartice zatvara
        box.addEventListener("keydown", (e) => {
            if (e.key === "ArrowLeft") step(-1);
            if (e.key === "ArrowRight") step(1);
        });
    }

    const linkEl = document.querySelector('#lb-link'); // element u lightboxu



</script>
