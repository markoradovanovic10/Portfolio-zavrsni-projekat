<?php include "nav.php"; ?>
<section class="page-head">
    <div class="container">
        <p class="eyebrow">Projekti</p>
        <h1>Izabrani radovi</h1>
        <p class="muted">Klikni na projekat da vidis detalje</p>
    </div>
</section>
<section class="section" style="padding-top:20px">
    <div class="container">
        <div class="filters" role="group" aria-label="Filter projekata">
            <button class="filter-btn active" data-filter="sve">Sve</button>
            <button class="filter-btn" data-filter="kod">Programiranje</button>
            <button class="filter-btn" data-filter="foto">Fotografija</button>
        </div>
        <div class="gallery">
            <button class="item" data-cat="kod" data-img="img/chatbot.jpg" data-title="Python - Chat bot" data-desc="Chat bot napravljen u Python programskom jeziku kao završni rad Python kursa u školi IT Mentorstva. Projekat objedinjuje ono što sam naučio tokom kursa: rad sa osnovama jezika, strukturisanje koda u funkcije i module, i povezivanje aplikacije sa MySQL bazom podataka. Bot, odgovara na unapred definisana pitanja, prepoznaje ključne reči, vodi razgovor kroz komandnu liniju. Projekat mi je bio prvi veći samostalni rad u Pythonu, od ideje do funkcionalne aplikacije." data-link="https://github.com/markoradovanovic10/ZavrsiniProjekatChatBot" data-tags="Python, MySql">
                <img src="img/chatbot.jpg" alt="Python - Chat bot" loading="lazy" width="800" height="600">
                <div class="info"><h3>Python - Chat bot</h3><span>Programiranje</span></div>
            </button>
            <button class="item" data-cat="kod" data-img="img/shipping.jpg" data-title="Django shipping aplikacija" data-desc="Web aplikacija napravljena u Python/Django okviru, kao deo predavanja i samostalnog rada na kursu u školi IT Mentorstva. Podaci se čuvaju u bazi, a aplikacija vodi istoriju promena (historical records), pa se vidi ko je i šta menjao nad zapisima. Za mape i rute koristi eksterni API (OpenRouteService), što mi je bilo prvo povezivanje aplikacije sa spoljnim servisom. Kroz projekat sam radio sa modelima, pogledima i šablonima, migracijama i admin panelom, kao i sa obradom odgovora iz API-ja." data-link="https://github.com/markoradovanovic10/django_shipping" data-tags="Python, Django, API">
                <img src="img/shipping.jpg" alt="Django shipping aplikacija" loading="lazy" width="800" height="600">
                <div class="info"><h3>Django aplikacija</h3><span>Programiranje</span></div>
            </button>
            <button class="item" data-cat="kod" data-img="img/batch.jpg" data-title="Batch automatizacija isporuke softvera" data-desc="Automatizacija instalacije softvera na ATM-ovima u firmi NCR Atleos. Počeo sam od batch skripti koje su vodile instalaciju MSSP-a i drugih aplikacija, a danas radim na automatizovanoj isporuci bezbednosnog softvera za Trellix alate." data-tags="Batch, Windows, Automatizacija">
                <img src="img/batch.jpg" alt="Batch automatizacija isporuke softvera" loading="lazy" width="800" height="600">
                <div class="info"><h3>Batch automatizacija isporuke softvera</h3><span>Programiranje</span></div>
            </button>
            <button class="item" data-cat="kod" data-img="img/C%23.jpg" data-title="C# alat: održavanje i podrška" data-desc="Kao deo posla održavam interni alat napisan u C#-u: ispravljam greške, dodajem izmene i testiram nove verzije. Radim u .NET okruženju, uz debagovanje i rad sa konfiguracijom sistema." data-tags="C#, .NET, Debagovanje, Testiranje">
                <img src="img/C%23.jpg" alt="Python skripte" loading="lazy" width="800" height="600">
                <div class="info"><h3>C# alat: održavanje i podrška</h3><span>Programiranje</span></div>
            </button>
            <button class="item" data-cat="foto" data-img="img/portret.jpeg" data-title="Portret" data-desc="Portretna serija sa prirodnim svetlom, fokus na izraz i kompoziciju." data-tags="Portret, Prirodno svetlo">
                <img src="img/portret.jpeg" alt="Portret" loading="lazy" width="800" height="600">
                <div class="info"><h3>Portret</h3><span>Fotografija</span></div>
            </button>
            <button class="item" data-cat="foto" data-img="img/event.jpeg" data-title="Event" data-desc="Na događajima fotografišem tako da ostane atmosfera trenutka: spontane reakcije, prirodna interakcija ljudi i detalji koji bi inače prošli neprimećeno. Fotografije su snimljene u pokretu, bez režiranja, tako da prenose kako je događaj zaista izgledao i kako se osećalo na njemu." data-tags="Event">
                <img src="img/event.jpeg" alt="Event" loading="lazy" width="800" height="600">
                <div class="info"><h3>Event</h3><span>Fotografija</span></div>
            </button>
            <button class="item" data-cat="foto" data-img="img/deciji.jpeg" data-title="Dečji rođendani" data-desc="Na dečjim rođendanima hvatam trenutke koje niko ne postavlja: iznenađenje, smeh, uzbuđenje i reakcije dece dok prate ono što se dešava. Ne režiram kadrove, nego ostajem u pokretu i čekam pravi trenutak, da fotografije prenesu kako je proslava zaista izgledala i kako su se deca osećala na njoj." data-tags="Event, Deca">
                <img src="img/deciji.jpeg" alt="Dečji rođendani" loading="lazy" width="800" height="600">
                <div class="info"><h3>Dečji rođendani</h3><span>Fotografija</span></div>
            </button>
        </div>
    </div>
</section>
<dialog class="lightbox" id="lightbox" aria-label="Detalji projekta">
    <button class="lb-close" aria-label="Zatvori">✕</button>
    <button class="lb-btn lb-prev" aria-label="Prethodni">‹</button>
    <button class="lb-btn lb-next" aria-label="Sledeći">›</button>
    <div class="lb-box">
        <img src="" alt="">
        <div class="lb-text">
            <h3></h3>
            <p class="muted lb-desc"></p>
            <a id="lb-link" class="btn btn-ghost" href="#" target="_blank" rel="noopener">Vidi projekat na GitHub-u</a>
            <div class="tags"></div>
        </div>
    </div>
</dialog>



<?php include "footer.php"; ?>
</html>