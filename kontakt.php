<?php include "nav.php"; ?>

    <section class="page-head">
        <div class="container">
            <p class="eyebrow">KONTAKT</p>
            <h1>Hajde da popricamo</h1>
        </div>
    </section>
    <section class="about">
        <div class="container">
            <div class="contact-split">

                <!-- Leva strana: kontakt podaci -->
                <div class="contact-info">
                    <p class="muted">Potrebne su ti dodatne informacije, možemo se čuti i porazgovarati.</p>
                    <ul class="contact-list">
                        <li><b>email</b><a href="mailto:kontakt@markoradovanovic.rs">kontakt@markoradovanovic.rs</a></li>
                        <li><b>grad</b><span>Beograd, Srbija</span></li>
                        <li><b>linkovi</b><span class="muted"><a href="https://www.instagram.com/marko_photofactory/">Instagram</a> · <a href="https://www.linkedin.com/in/marko-radovanovi%C4%87-6a291a127/">LinkedIn</a> · <a href="https://github.com/markoradovanovic10">GitHub</a></span></li>
                    </ul>
                </div>

                <!-- Desna strana: forma -->
                <div class="contact-form">
                    <form class="form" action="email.php" method="POST">
                        <label for="name">Ime i prezime:</label>
                        <input type="text" name="name" placeholder="npr Petar Petrovic" id="name" class="form-control mb-3" required maxlength="100">
                        <label for="email">Email adresa:</label>
                        <input type="email" name="email" placeholder="ime@primer.com" id="email" class="form-control mb-3" required maxlength="254">
                        <label for="subject">Subject:</label>
                        <input type="text" name="subject" placeholder="Naslov mejla" id="subject" class="form-control mb-3" required maxlength="150">
                        <label for="message">Poruka</label>
                        <textarea name="message" placeholder="Napiši poruku" id="message" cols="30" rows="5" class="form-control mb-3" required maxlength="5000"></textarea>

                        <!-- Honeypot: skriveno polje za botove, ne brisati -->
                        <input type="text" name="website" style="display:none" tabindex="-1" autocomplete="off" aria-hidden="true">

                        <input type="submit" value="Send" class="btn btn-primary">
                    </form>
                </div>

            </div>
        </div>
    </section>

    <!-- Pop-up poruka (stilovi su u style.css) -->
    <div class="mr-popup-overlay" id="mrPopupOverlay" role="dialog" aria-modal="true" aria-labelledby="mrPopupTitle">
        <div class="mr-popup" id="mrPopup">
            <div class="mr-popup-icon" id="mrPopupIcon" aria-hidden="true"></div>
            <h3 id="mrPopupTitle"></h3>
            <p id="mrPopupText"></p>
            <button type="button" id="mrPopupClose">U redu</button>
        </div>
    </div>

    <script>
        (function () {
            var params = new URLSearchParams(window.location.search);
            var sent = params.get('poslato') === '1';
            var failed = params.get('greska') === '1';
            if (!sent && !failed) return;

            var overlay = document.getElementById('mrPopupOverlay');
            var popup = document.getElementById('mrPopup');
            var closeBtn = document.getElementById('mrPopupClose');

            if (sent) {
                popup.classList.add('is-success');
                document.getElementById('mrPopupIcon').textContent = '✓';
                document.getElementById('mrPopupTitle').textContent = 'Uspešno poslato!';
                document.getElementById('mrPopupText').textContent = 'Hvala na poruci. Javiću ti se u najkraćem roku.';
            } else {
                popup.classList.add('is-error');
                document.getElementById('mrPopupIcon').textContent = '!';
                document.getElementById('mrPopupTitle').textContent = 'Slanje nije uspelo';
                document.getElementById('mrPopupText').textContent = 'Proveri da li su sva polja ispravno popunjena i pokušaj ponovo. Možeš da mi pišeš i direktno na kontakt@markoradovanovic.rs.';
            }

            function close() { overlay.classList.remove('is-open'); }

            overlay.classList.add('is-open');
            closeBtn.focus();

            closeBtn.addEventListener('click', close);
            overlay.addEventListener('click', function (e) { if (e.target === overlay) close(); });
            document.addEventListener('keydown', function (e) { if (e.key === 'Escape') close(); });

            // Skloni parametar iz adrese da se pop-up ne pojavi ponovo pri osvežavanju
            if (window.history && history.replaceState) {
                history.replaceState(null, '', window.location.pathname);
            }

            if (sent) setTimeout(close, 6000);
        })();
    </script>

<?php include "footer.php"; ?>