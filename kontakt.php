<?php include "nav.php"; ?>

<section class="page-head">
    <div class="container">
        <p class="eyebrow">KONTAKT</p>
        <h1>Hajde da popricamo</h1>
    </div>
</section>
<section class="about">
    <div class="container about-grid">
        <div class="row">
            <div class="col-12 md:col-6">

                <div class="container mt-5 mb-5">
                    <div class="row">
                        <div class="col-md-6 offset-md-3">
                            <p class="muted">Potrebne su ti dodatne informacije, možemo se čuti i porazgovarati.</p>
                            <ul class="contact-list">
                                <li><b>email</b><a href="mailto:kontakt@markoradovanovic.rs">kontakt@markoradovanovic.rs</a></li>
                                <li><b>grad</b><span>Beograd, Srbija</span></li>
                                <li><b>linkovi</b><span class="muted"><a href="https://www.instagram.com/marko_photofactory/">Instagram</a> · <a href="https://www.linkedin.com/in/marko-radovanovi%C4%87-6a291a127/">LinkedIn</a> · <a href="https://github.com/markoradovanovic10">GitHub</a></span></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-12 md:col-6">
                <form class="form contact-list" action="email.php" method="POST">
                    <label for="name">Ime i prezime:</label>
                    <input type="text" name="name" placeholder="npr Petar Petrovic" id="name" class="form-control mb-3">
                    <label for="email">Email adresa:</label>
                    <input type="email" name="email" placeholder="ime@primer.com" id="email" class="form-control mb-3">
                    <label for="subject">Subject:</label>
                    <input type="text" name="subject" placeholder="Naslov mejla" id="subject" class="form-control mb-3">
                    <label for="message">Poruka</label>
                    <textarea name="message" placeholder="Napiši poruku" cols="30" rows="5" class="form-control mb-3"></textarea>
                    <input type="submit" value="Send" class="btn btn-primary">
                </form>
            </div>

        </div>
    </div>
</section>



<?php include "footer.php"; ?>
