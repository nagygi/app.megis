# 28 · Diagnózis – visszajelzés, Melléklet, PDF

## Cél

Három dolog, ami a riportot (27) körülveszi:

- a vezető fejezetenként jelezheti, ráismer-e magukra (R2·c);
- a Mellékletben látja, honnan jön minden szám (RM);
- a riport, a snapshot és az Útravaló PDF-ben letölthető.

## Alfeladatok

### 28.1 Magatokra ismertek? (R2·c)

- **Hol:** minden fejezet alján (értékek, folyamatok, területek, a márkád alapja), a snapshotnál egyszer, a lap végén. A mélyítő lapokon nincs: a tétel a „Miben nem?” szövegben nevezhető meg.
- **Gombok:** Igen · Részben · Nem így látjuk.
- **„Részben” és „Nem így látjuk”** egy sort nyit: „Miben nem?”. Ide szöveg írható, vagy hang mondható a 06-os felvevővel, átirattal. Gomb: „Elküldöm”.
- **Elküldés után:** „Elküldve a mégisnek · {dátum} · „Részben” · a mégis beépíti az olvasatba.”
- A visszajelzés a Beérkezőbe kerül (22). Minden „Részben” és „Nem így látjuk” új sort nyit, az „Igen” nem kerül a Beérkezőbe.
- **Módosítható:** a vezető újra válaszolhat, mindig a legutolsó számít.
- **Meddig:** amíg a diagnózis publikált (17.5). Lezárás után a gombok eltűnnek, az elküldött visszajelzés állapota olvasható marad, ahogy a riport is (27, 29).
- **Beépítés után** a fejezet fejlécén ez látszik: „frissítve · {dátum} · a ti visszajelzésetek alapján” (21.4).
- A visszajelzés pontot nem ír át.
- **„Igen”-összesítés:** a Publikálás fülön (21), publikálás után: „{n} fejezetből {k} Igen · {j} Részben · {i} Nem így látjuk”. Fejezetenként a legutolsó válasz számít, alatta soronként a fejezet, a válasz, a név, a dátum és ha beépült, „Beépítve · {dátum}”.

### 28.2 Melléklet (RM)

- **Hol érhető el:** a menüből („Honnan tudjuk?”) és minden fejezet aljáról.
- **Fejléc-blokkok:**
  - **Kire:** „{Vezető} és a {Csapat} · {v} vezető · {n} társ, {k} kitöltötte”. Több vezetőnél a nevek „és”-sel összefűzve állnak (17 · 17.2).
  - **Miből:** „{n} beszélgetés · {m} felvétel · {k} dokumentum · {j} Értéktükör · naptár, 90 nap”. Csak belső forrás, csatorna nem. A naptár csak akkor, ha volt; a PDF-ben nem szerepel.
  - **Mikor:** az időablak.
  - **Ki olvasta:** „mégis · publikálva {dátum}”.
- **Három lenyitható lista**, az első nyitva:
  - **Idézetek:** szereppel és dátummal, név nélkül, dátum szerint.
  - **Állítások bizonyítékkal:** típusonkénti darabszám (erősség, repedés, sejtés); soronként az állítás, a dimenzió és a nyomok száma.
  - **Mérőpontok:** mind, PHI-vel.
- **Amit a mégis átírt:** soronként a mérőpont, a régi és az új pont, az indoklás és a dátum (20.2). Név helyett „mégis” áll. Ez a bizalom lapja: ha a mégis felülírta a gépi számot, annak is látszania kell.

### 28.3 PDF

- **Mi tölthető le:**
  - a Teljes riport;
  - a Belső snapshot;
  - az Útravaló (29);
  - a Melléklet, külön is, a Melléklet lapjáról.
- A PDF a publikált, fagyasztott adatokból készül, szerveroldalon. Interaktív elem nincs benne.
- **A riport PDF-je:** az R0 a fejezetek táblájával; Teljesnél az R1 pontjai (a legnagyobb rés, egy erősség, egy repedés); a mégis javaslata; az R1·b: minden mérőpont csoportonként, csökkenő PHI-vel, a „legnagyobb rés” és „repedés” jelöléssel; fejezetenként egy lap minden sorral, a definícióval, az állításokkal és legfeljebb 3 idézettel; a zárólap és a Melléklet (Kire, Miből, Mikor, Ki olvasta, az idézetek, az állítások, amit a mégis átírt, a mérőpontok). Csak a Csapat nézet, más nézet nem.
- **A snapshot PDF-je** a képernyőt követi: az S1 (a gyűrű, a lépcső, a bontás, az erősség és a töréspont, a javaslat), az S1·b (a fa belső oldala) és a Melléklet. Az S1 lap alján „Letöltöm · PDF”.
- **Fejléc és lábléc:** mégis logó, a diagnózis neve, a dátum, és „Bizalmas · {Csapat}”.
- **Fájlnév:** `megis-diagnozis-{csapat}-{datum}.pdf`, `megis-melleklet-{csapat}-{datum}.pdf`, illetve `megis-utravalo-{datum}.pdf`.
- Az tölthet le, aki a lapot látja (27.1, 29).
- A riport a felületen ugyanúgy néz ki, mint előtte; a PDF egy külön, nyomtatásra szánt nézet.
- **Kikapcsolható (2026-10-27):** `MEGIS_PDF_DOWNLOADS=false` elrejti a felhasználói oldal „Letöltöm · PDF” gombjait (zárólap, Melléklet, Útravaló, a riportlista „PDF” gombja). Alapból be van kapcsolva. A letöltési címek kikapcsolva is működnek.
- **Egyedi riport-PDF (2026-10-27):**
  - Az admin a diagnózishoz saját PDF-et tölthet fel: fő diagnózisnál a Publikálás fülön (21.6), önálló diagnózisnál a diagnózis lapján, „A mégis javaslata” alatt.
  - Ha van ilyen, a „Letöltöm · PDF” ezt adja a generált helyett, ugyanazzal a fájlnévvel és ugyanannak, aki eddig letölthette.
  - Csak PDF, legfeljebb 20 MB. Publikálás előtt és után is feltölthető, cserélhető és törölhető; törlés után újra a generált PDF jön.
  - A diagnózishoz tartozik, nem a fagyasztott riporthoz: a javítás és az újrapublikálás nem cseréli le.
  - Az Útravalóra nem vonatkozik, mert az mindenkinek a saját értékeit mutatja.

## Nincs benne

- A „Kérdezem a Coachot” út a visszajelzésnél: [NM-18](../backlog_nem_MVP/NM-18-coach.md).
- Megosztás linkkel: a zárólapon „hamarosan” (27.11).
- A visszajelzések összesítése diagnózisokon át (22).
