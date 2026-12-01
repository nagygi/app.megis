# Változásnapló

A legfrissebb verzió van felül. Formátum: `## {verzió} · {commit-hash} · {commit dátuma}`.

## 1.125 · 67043b0 · 2026-12-01

Több vezetőnél a szervezet értékeit és a márkád alapját a „szervezet vezetője” címkés vezetők közösen hagyják jóvá (Trello: 04 · Admin felület – Diagnózisok, Luca visszajelzése; 08 · 8.6).

- **Eddig:** a szervezet értékeit bármelyik címkés vezető átírhatta, és az utolsó mentés számított.
- **Most:** ha egy csapatdiagnózis vezetői közül legalább kettő „szervezet vezetője” címkés:
  - a V3-on és a V4-en „Közös jóváhagyás” doboz mutatja, ki hagyta jóvá és ki még nem. A „Tovább” helyén „Jóváhagyom” áll, ami a munkapéldányt verzióként rögzíti, és a vezető jóváhagyását erre a verzióra köti;
  - a lépés annál a vezetőnél kész, aki jóváhagyta azt, ami most az értékszettben van. Amíg a többiek nem hagyták jóvá, a lépéslistán „Jóváhagyásra vár: {név}” áll. A diagnózis csak akkor indul, ha mindenki jóváhagyta;
  - ha bárki módosít (egy vezető, az admin a szervezet fülein, vagy egy másik csapat diagnózisa), mindenkinek újra jóvá kell hagynia. A márkád alapja és az értékek jóváhagyása külön van;
  - az admin Futás fülén az indulásig „Közös jóváhagyás” kártya mutatja lépésenként, ki hagyta jóvá.
- Egy címkés vezetőnél nem változik semmi: marad a „Tovább”, és az admin által előre kitöltött értékek is késznek számítanak. A nem címkés vezető továbbra is csak olvassa őket.
- Értesítő e-mail a jóváhagyásról nincs.
- **Migráció:** `2026_12_01_111350_create_main_diagnosis_value_approvals_table` (új tábla, a meglévő adat nem változik).
- Jegyszöveg(ek): 08 · 8.6, 17 · 17.2.

## 1.124 · 7c648fd · 2026-12-01

Egy csapatdiagnózisnak több egyenrangú vezetője lehet, például két társalapítónak (Trello: 04 · Admin felület – Diagnózisok, Luca visszajelzése).

- **Eddig:** a csapatnál több „csapat vezető” is bekapcsolható volt, de a diagnózis csak egy vezetőt ismert. A többi vezető társként töltött ki, és nem látta a riportot.
- **Most:**
  - **A1:** csapatnál a „Vezető” helyén **Vezetők** lista áll. Alapból a csapat „csapat vezető” címkés tagjai kerülnek bele; ha ilyen nincs, a szervezet vezetője. Kereséssel a szervezet felhasználói, „+ Új felhasználó”-val új ember vehető fel. Mindegyikük „csapat vezető” címkét kap a csapatban. A „csak olvassa a szervezet értékeit” figyelmeztetés név szerint jelenik meg.
  - **Meghívó:** a „Meghívó küldése” minden vezetőnek külön vezetői meghívót küld.
  - **Módosítás az olvasatig:** csapatnál vezető vehető fel e-mail nélkül; a neve mellett a „Meghívót küldök neki” gomb küldi a meghívót. Vezető ki is vehető (×, megerősítéssel): a kitöltése megmarad, és ha csapattag, társ lesz. Legalább egy vezetőnek maradnia kell. Egy embernél marad a „Szerkesztem” csere.
  - **Kitöltés:** mindegyik vezető a saját lépéseit tölti ki, a saját értékeit külön. A V9-et bármelyikük megnyomhatja, de csak ha minden vezető végzett. Addig a lap kiírja, kire várunk („Még várunk: Nagy Béla”), és megjelenik „A többi vezető” sor is.
  - **Futás fül:** vezetőnként egy kártya, saját emlékeztető-gombbal. Az emlékeztető, a küszöb-levél, az időablak-értesítő és a publikálási levél minden vezetőnek megy. A Beérkező „Kitöltés” sora vezetőnként mutatja a lépéseket, a diagnózis-kártya a leglassabb vezetőét.
  - **Riport:** minden vezető látja. A „vezető” szám a vezetők átlaga, mindenki egy embernek számít; a társ-küszöbbe (3) csak a társak számítanak. A vezetők idézetei egymásnak nem látszanak. A Melléklet: „Anna és Béla és a(z) Sales · 2 vezető · 4 társ”. Az admin előnézete az első vezető nézete.
  - **Társak szövegei:** a vezetők neve „és”-sel összefűzve áll („Kiss Anna és Nagy Béla kíváncsi, hogyan látod te”); a „vezetőd” több vezetőnél „vezetőid”.
- **Migráció:** `2026_12_01_104451_move_main_diagnosis_leaders_to_participants`. A vezetők a résztvevő-sorokból jönnek, a `main_diagnoses.leader_id` oszlop megszűnik. Ha egy fő diagnózisnak hiányzott a vezető-sora, előbb pótolja az oszlopból.
- **Meglévő adat:** minden futó és lezárt diagnózisnak egy vezetője marad, nem változik semmi. A régi riport-pillanatképek Melléklete „1 vezető”-t ír.
- A szervezet értékeinek közös jóváhagyása a következő verzióban jön.
- Jegyszöveg(ek): 02 · 2.4, 17 · 17.2, 17.7, 19 · 19.3, 23 · 23.4, 27 · 27.1, 28 · 28.2.

## 1.123 · af2d6fd · 2026-12-01

Diagnózis indítása (A1): a csapatba itt is fel lehet venni embert, a szervezet felhasználói közül vagy új felhasználóként (Trello: 04 · Admin felület – Diagnózisok, Luca visszajelzése).

- **Eddig:** az „Új csapat” csak nevet kapott. Tagot a szervezet Felhasználók fülén lehetett a csapatba tenni, utána vissza kellett jönni az A1-be, hogy legyenek társak.
- **Most:** a Csapat alatt új **Csapattagok** blokk jelenik meg, új és meglévő csapatnál is, de csak indításkor:
  - a csapat jelenlegi tagjai, a vezetők „csapat vezető” címkével;
  - „Felhasználó hozzáadása a csapathoz”: kereső név vagy e-mail alapján, a szervezet nem inaktív, még nem tag felhasználói közül;
  - „+ Új felhasználó”: vezetéknév, keresztnév (opcionális), e-mail. A szervezetbe munkatárs címkével, „Felvéve” állapotban kerül, e-mail nélkül. A létszám limit itt is számít; ha betelik, semmi nem mentődik.
  - Mentéskor mind a csapatba kerülnek, a csapat oldalán is. A Társak között alapból bepipálva állnak, és kivehetők. A társ-meghívót az indulásnál kapják, az új felhasználó regisztrációs linkkel.
- **Hibajavítás:** ha az A1-en kiválasztott csapat után „Új csapat”-ra váltottak, a Társak még a korábbi csapat tagjait mutatták.
- A csapat oldalának felhasználó-keresője közös komponens lett (`x-admin.member-search`); a működése nem változott.
- Jegyszöveg: 17 · 17.2.

## 1.122 · 19b94cf · 2026-12-01

Képességet csak a Képességek lépés szövegéből mérünk, az Értéktükörből soha. A diktálás nem fogad el a böngészőtől más anyagot, és a hosszabb szövegmezők nem ajánlanak fel korábbi szöveget (Trello: „Képességek bekérése BUG”, 2. kör).

- **Ellenőrzés:** a ResprayTeszt2 tükre a böngészőből jött beírt szövegként, 53 másodperccel a fiók aktiválása után.
  - A szerver nem tölt semmit a tükör mezőjébe.
  - Más szervezet anyagát egyetlen kódút sem viszi át.
- **Mit mér a képességmérés:**
  - **Eddig:** minden fődiagnózis-anyagot (tükör, admin-feltöltés, folyamat-alkalom, Képességek lépés), és fődiagnózison kívül az admin-feltöltést.
  - **Most:** csak a fődiagnózis Képességek lépésének szövegét. Akkor fut, ha a mérés globálisan (`CAPABILITY_MEASUREMENT`) és a terméknél (`config/diagnosis.php`, `capability_measurement`) is be van kapcsolva.
  - Az ismeretlen termék nem mérődik. Eddig a mérés ilyenkor futott, a Képességek lépés viszont nem jelent meg.
  - Megszűnt env-kulcsok: `CAPABILITY_MEASUREMENT_PLAIN` és az 1.120-ban bevezetett `CAPABILITY_MEASUREMENT_PLAIN_MIRROR`. Ha be vannak állítva, nincs hatásuk.
- **Korábbi mérések:** a tükörből és más anyagból mért nyomok és találatok az adatbázisban maradnak. Nem számítanak bele a képességekbe, és nem látszanak:
  - a Képességek fül és a számítás csak a Képességek lépés anyagait olvassa;
  - az ügyfél képesség-idézetei is csak ezekből jönnek;
  - az önálló diagnózis (például egy Értéktükör) Képességek oldala üres. A diagnózis oldaláról lekerült a Képességek gomb.
  - A már publikált vagy lezárt fődiagnózis képességei nem változnak.
  - A még nyitott „Képességek átnézése” sort kézzel kell lezárni.
- **Az 1.120 változásaiból:**
  - Marad: a „Forrás:” sor és a Beérkező kitöltő-neve. A név a személyre szóló fődiagnózisnál jelenik meg.
  - Kikerült: a „Kitöltő: {név}” fejléc.
- **Hibajavítás:** az admin Képességek oldala 500-as hibát adott olyan diagnózisnál, amelynek nincs anyaga. Az 1.120 óta volt így.
- **Diktálás:**
  - **Eddig:** a böngésző átírhatta, melyik mező melyik anyagra vár. Így egy saját, nem diktált anyag (például egy korábbi tükör) szövege is bekerülhetett egy mezőbe, akár egy nem diktálható mezőbe is.
  - **Most:** ezt a listát csak a szerver írja. A mezőbe csak saját diktálás kerül, és csak diktálható mezőbe.
- **Szövegmezők:** az Értéktükör szövegmezője és minden hosszabb szövegmező `autocomplete="off"`. A böngésző nem ajánl fel és nem tölt vissza korábbi szöveget. A vágólapot és a telefonos billentyűzet javaslatait az oldal nem tudja tiltani.
- Jegyszöveg: NM-12.

## 1.121 · 895abe5 · 2026-12-01

Meghívó levelek: a tárgy és a szöveg szervezetenként átírható, az új Meghívók fülön.

- **Eddig:** minden szervezet ugyanazt a meghívó szöveget kapta.
- **Most:**
  - A szervezet utolsó füle a **Meghívók**. Itt öt levél tárgya és szövege írható át:
    - a regisztrációs meghívó;
    - a hozzáadás a szervezethez;
    - a diagnózis vezetőjének szóló levél, külön szöveggel aszerint, hogy van-e már fiókja;
    - a társaknak szóló levél;
    - az Ügyfélmérés meghívója, csak bekapcsolt Ügyfélmérésnél.
  - A mezőkben az alapértelmezett szöveg áll. A saját szövegű levél mellett „Saját szöveg” jelzés látszik, és vissza lehet állítani az alapértelmezettre.
  - **Helyettesítők:** a `{küldő}`, `{szervezet}`, `{alany}`, `{vezető}`, `{perc}` és `{dátum}` helyére a valódi adat kerül. Levelenként csak a kitölthetők használhatók, ismeretlen helyettesítővel a mentés hibát ad.
  - Az üres mező az alapértelmezettet jelenti. Csak az eltérés tárolódik, így az alapértelmezett szöveg későbbi javítása minden olyan szervezethez eljut, amelyik nem írta át.
  - A gomb, a link érvényessége és a vezetőnél a kitöltés ideje nem írható át.
  - **A szöveg formája:** az üres sor új bekezdés, a sortörés sortörés marad. HTML és link egyszerű szövegként megy ki.
- **Migráció:** `organizations.invitation_texts` (új, json, üres is lehet).
- Jegyszövegek: 36 (új), 02 · E-mailek.

## 1.120 · c4be290 · 2026-12-01

Képességek: az admin látja, honnan jönnek az idézetek; a fődiagnózison kívüli Értéktükröt nem mérjük képességre (Trello: „Képességek bekérése BUG”).

- **A bejelentés:** a ResprayTeszt2-nél „Képességek átnézése” sor jött, és a Zöld Lélekkel Teszt egyik sztorijának idézetei látszottak benne.
  - Adat nem keveredett. A sor egy ResprayTeszt2-beli Értéktükörről szólt, amelybe ugyanazt a tesztszöveget illesztették be.
  - A forrás nem látszott, ezért tűnt átszivárgásnak.
- **Forrás a Képességek fülön:**
  - **Eddig:** az *Anyagok* kártyán csak az anyag fajtája („Értéktükör”) és a mérés állapota állt. A találatoknál nem látszott, melyik anyagból jöttek.
  - **Most:**
    - az anyag sora: fajta · kitöltő · dátum, linkkel az anyag oldalára, ahol a teljes szöveg olvasható;
    - minden találat alatt „Forrás:” ugyanígy;
    - egyszemélyes diagnózisnál a cím alatt „Kitöltő: {név}”.
- **Beérkező:** egyszemélyes diagnózisnál a „Képesség-javaslatok várnak átnézésre” sor végén zárójelben a kitöltő neve. A már nyitott sorok szövege nem változik.
- **Értéktükör fődiagnózison kívül:**
  - **Eddig:** a bejelentkezett, fődiagnózison kívüli Értéktükör is képességmérésre ment, és „Képességek átnézése” sort nyitott.
  - **Most:** alapból nem mérődik. A fődiagnózison belüli tükör és az admin-feltöltés mérése nem változik.
  - Visszakapcsolás: `CAPABILITY_MEASUREMENT_PLAIN_MIRROR=true`. Ez új, opcionális env-kulcs, alapértéke `false`.
  - A `CAPABILITY_MEASUREMENT_PLAIN` mostantól csak az admin-feltöltésre vonatkozik.
- **Meglévő adat:** a korábbi önálló tükrök mérései és találatai megmaradnak. A még nyitott sorokat kézzel lehet lezárni.
- Jegyszöveg: NM-12.

## 1.119 · 92ac389 · 2026-11-27

Meghívott ügyféloldal, a második demó észrevételei (5. rész): „A te utad” a menüben, érthetőbb folyamatvég, „Indul a diagnózis”, az Értéktükör záró oldala.

- **Menü:**
  - **Eddig:** a kezdőlapra (folyamatábra, eddigi eredmények) csak a bal felső logó vitt vissza. Az *Értéktükör* az Értéktár (a vezetőnél a Tárak) alatt állt.
  - **Most:** az első menüpont mindenkinek **„A te utad”** („hol tartasz, és amit eddig behoztál”), a kezdőlapra visz, és ott, illetve a diagnózis kezdőlapján aktív. Az *Értéktükör* az Értéktár, illetve a Tárak fölé került.
- **A folyamatábra vége:**
  - **Eddig:** „A végén · {dátum}” cím, a társnál alatta „Útravaló · a te értékeid / a megélésed az elején, a helyzeteidben, és a többieké”. Egyik sem volt érthető.
  - **Most:** a társ (és a diagnózis előtti meghívott tag) lépéssora „Hozzáteszel” után **„Elkészül a diagnózisotok”** sorral zárul, mellette a publikálás napja. Alatta **„Útravaló · összehangoljuk az értékeidet és a szervezet folyamatait a mindennapokban”**; ugyanez a szöveg áll a T5 szaggatott Útravaló-dobozában. A vezető vég-képének címe „Elkészül a diagnózisotok · {dátum}”.
- **A vezető vég-képének sorai:** „A legnagyobb rés” marad, a „Négy fejezet” (snapshotnál „Egy lap”) kikerült. Második a „Képességek” (továbbra is csak bekapcsolt képességmérésnél), harmadik a „Folyamatok · amik az értékvezérelt működést támogatják” (ha a termékben van Folyamatok lépés).
- **„Ki lát mit” → „Indul a diagnózis”:**
  - **Eddig:** a vezető utolsó lépése „Ki lát mit” volt; az ügyfél nem értette, mi ez.
  - **Most:** a lépés neve „Indul a diagnózis”, a lap alcíme „Mielőtt elindítod: ki mit lát a diagnózis végéig.” A megelőző lépés gombja ide csak „Tovább”, hogy ne tűnjön indításnak. Indulás után a lap címe „Ki lát mit” marad (Profil-link, V10 Onboarding), és a társ Profilból nyíló lapja is.
- **Az Értéktükör záró oldala (ET5), a meghívott tag első tükrénél:**
  - **Eddig:** „Hogyan tovább?”, a „Kell egy vízió…” sáv, a fa a felhasználó értékei körül, alul a „Most nincs több dolgod” kártya és a „Befejezem”.
  - **Most:** **„Az értékeid:”** és alatta az értékek; a vízió-sáv helyén felül a **„Most nincs több dolgod”** kártya a minta riport linkjével; a fa közepén **„A szervezetetek is olyan, mint egy fa”**; a gomb **„Vissza a kezdőlapra”**. A nyilvános, a magánszemélyes és a diagnózison belüli tükör ET5-je nem változott.
- Jegyszövegek: 06 · 6.1, 6.2; 15 · 15.3; 23 · 23.1, 23.4; 25 · 25.3, 25.5; 26 · 26.4.

## 1.118 · 2a0c257 · 2026-11-24

Meghívott ügyféloldal, az első demó észrevételei (4. rész): egy tükör, az admin ugyanazt látja, példa riport, anekdoták helye.

- **Az admin ugyanazt látja, mint az ügyfél:**
  - **Eddig:** az ügyfél tükrében három érték állt, az admin diagnózisában csak egy. A pontozásnál „nincs adat” értékekből (kevés idézet) nem lett sor, a nem illeszkedő szabad név csak az „Egyéb detektált értékek” alatt állt. Az admin kézzel felvett sorát az ügyfél „nem az enyém” kattintása törölte.
  - **Most:** a diagnózis oldalán új lista: „Pontszám nélküli értékek”, „nincs adat” jellel és az idézetekkel. Az ügyfél adatlapján a tükör sora kiírja az értékeit. Az admin kézzel felvett vagy módosított sora megmarad.
- **Egy tükör a meghívott tagnak:** a menü *Értéktükör* pontja a meglévő tükrét nyitja; az ET3 alján „Újrakezdem” (megerősítéssel). Az új tükör beküldésekor a régi törlődik, a még jóváhagyásra váró automatikus diagnózisával együtt; a publikált diagnózis megmarad. Magánszemélynél és a diagnózis tükreinél nincs változás.
- **Példa riport:** a „Most nincs több dolgod” kártyán „Így fog kinézni a riport · minta” link egy statikus mintalapra (kitalált „Minta Kft.”), végig „Minta” jelöléssel: a végleges riport a mégis elemzése és jóváhagyása után jelenik meg.
- **Anekdoták:** az „Olvassuk, amit mondtál…” kártyán rövid, váltakozó történetek helye a mégis életéből. A szövegek még nincsenek meg, addig a rész nem látszik.
- Jegyszövegek: 06 · 6.1, 6.2, 6.5; 26 · 26.4; 33.

## 1.117 · 09ad0b1 · 2026-11-24

Meghívott ügyféloldal, az első demó észrevételei (3. rész): az értékek jóváhagyása és a saját meghatározás.

- **Eddig:** az értékeken két úton lehetett végigmenni (a listából kattintva, vagy az ET4 alján lapozva), és semmi nem kérte, hogy a felhasználó mindet átnézze. Csak a definíciót lehetett átírni, a nevet és a többit nem.
- **Most:**
  - **Egy út:** az ET3 lista a központ, az értékre kattintva nyílik az ET4, ott **„Jóváhagyom”**, és vissza a listára. Lapozás nincs. A listán „{k} / {n} jóváhagyva”, kártyánként „átnézendő” vagy „✓ jóváhagyva”.
  - **Belépve** a „Tovább” csak akkor él, ha minden megtartott érték jóvá van hagyva (a kivett nem számít). A nyilvános tükör nem vár rá.
  - **„Átírom”:** minden rész a saját szavaival, a név is (név, mit jelent, miben látszik, az 1 és a 6). Az átírt érték „Saját meghatározás” címkét kap, átnevezésnél „eredetileg: {név}”; az Értéktár értéke nem változik.
  - Az átnevezett érték a saját értékek közé a felhasználó saját értékeként kerül („Felhasználó által felvett”), „Saját meghatározás” címkével.
  - A Coach újrafuttatása („Újra”) nem írja felül, amit a felhasználó átírt vagy jóváhagyott. Coach nélkül is jóváhagyható.
  - Az admin a tükör adatlapján látja a jóváhagyást, a saját meghatározást és az eredeti nevet.
  - A meghívott tag kezdőlapján a tükör addig „Folytatom a tükrömet”, amíg minden értéke nincs jóváhagyva.
- Migráció: `mirror_value_insights.name` (új), a `meaning` és a `signs` üres is lehet.
- Jegyszövegek: 06 · 6.1 (ET3, ET4); 24 · 24.5.

## 1.116 · c81efd8 · 2026-11-24

Meghívott ügyféloldal, az első demó észrevételei (2. rész): a felvevő és a meghívott útja.

- **Felvevő (Értéktükör, Egy helyzet):**
  - **Eddig:** felvétel közben „Megállítom” volt, ami valójában befejezte a felvételt, folytatni nem lehetett; semmi nem mutatta, hogy a mikrofon hall-e.
  - **Most:** „Szünet” és „Folytatom” (ugyanaz a felvétel megy tovább, a szünet nem számít bele az időbe), a befejezés gombja „Befejeztem”. Öt coral sáv mozog a hanggal, mellette „Hallunk”. Ha a felhasználó felvétel közben a „Leírom” fülre vált, a mikrofon elengedődik.
- **Kezdőlap, meghívott tag** (nem magánszemély, még nincs diagnózisa):
  - A lépéssor az „Értéktükör” sorral kezdődik: „Itt tartasz”, és a „Kezdjük az Értéktükröt!” gomb. Feldolgozás alatt „Folytatom a tükrömet”.
  - Kész tükörnél: „Most nincs több dolgod” kártya (a mégis átnézi, a csapattársak is elkészítik a sajátjukat, a diagnózis indulásakor meghívó jön), és „Megnézem a tükrömet”.
  - A menüben az *Értéktükör* addig coral aláhúzást és coral „!” jelet kap.
- **Értéktükör ET5, meghívott tag:** a kíváncsiság-kérdések helyén ugyanez a „Most nincs több dolgod” kártya, a „Befejezem” a kezdőlapra visz.
- Jegyszövegek: 06 · 6.1, 6.2; 15 · 15.3; 26 · 26.4.

## 1.115 · a7cca72 · 2026-11-24

Meghívott ügyféloldal, az első demó észrevételei (1. rész): Folyamatok, Értéktükör-szövegek, kíváncsiság-kérdések.

- **Folyamatok (Tárak):** az ügyfél itt nem vesz fel kézzel rutint; a „Rutint adok hozzá” gomb és az űrlap kikerült. Üresen: „Itt fognak megjelenni a folyamataid, miután a mégissel átbeszéltétek őket.” A diagnózis V6·d lépése nem változott.
- **Értéktükör:**
  - „A teljes kép” gomb helyett „Tovább”, az ET5 címe „Hogyan tovább?”.
  - Az ET4 „Mi az 1, mi a 6” része kiírja, hogy 1-től 6-ig tartó skála: „1 · amikor nagyon nem teljesül”, „6 · amikor nagyon teljesül”. Eddig ez csak képernyőolvasónak szólt.
  - Az ET5-ön belépve a fa alatt link: „Mit jelentenek a fa részei? Bölcsességtár” (Küldetésfa).
  - A „Kíváncsi vagy?” kérdések és az „Elküldöm” csak a nyilvános tükörben és magánszemélynél jelennek meg; a mégis által meghívott tagnál nem.
  - A „Kész · mutasd a tükröt” felvétel közben tiltott („Előbb fejezd be a felvételt.”), csak a befejezett felvételt küldi be.
- **Kíváncsiság-levél:** a `MEGIS_INTEREST_EMAIL` vesszővel elválasztva több címet is elfogad.
- Jegyszövegek: 06 · 6.1, 6.2; 11 · 11.5. `docs/deploy.md`, `.env.example`.

## 1.114 · 7f73554 · 2026-11-24

Staging-védelem (MEGIS-8): a meghívott felhasználónak nem kell a staging jelszava.

- **Eddig:** a stagingen minden oldal a staging jelszavát kérte, kivéve az engedélyezett IP-ket és a „Jegyek az oldalon” meghívottjait. Egy új felhasználó a meghívó levél linkjéről a jelszóablakba futott, és ahol a böngésző nem dobta fel (például a Gmailből nyitva), csak a „Staging” szót látta.
- **Most:**
  - Jelszó nélkül nyílnak a levelek linkjei (meghívó, belépőlink, jelszó-visszaállítás, admin jelszó-beállítás, ügyfélmérés-meghívó), a belépés lapjai és a jogi dokumentumok.
  - A belépéshez kötött oldalak (ügyfél és admin) is jelszó nélkül nyílnak: vendégként a belépésre visznek, így az értesítő levelek linkjei is működnek.
  - A bejelentkezett felhasználónak (ügyfél vagy admin) minden oldal nyílik, a Livewire-hívások is.
  - Jelszó csak a nyilvános oldalakhoz kell (kezdőlap, nyilvános Értéktükör), fiók nélkül. Ha a böngésző nem kér jelszót, a 401-es lap „Ez a mégis tesztkörnyezete” címmel a belépésre mutat.
  - A védelem a munkamenet indítása után fut, hogy lássa, ki van bejelentkezve.
- Dokumentáció: `docs/uzemeltetes.md` · 2, `docs/deploy.md`.

## 1.113 · e05d6a1 · 2026-11-24

Lezárt diagnózis: a kezdőlap nem visz a megszűnt lépésekre.

- **Eddig:**
  - A társ kezdőlapján (T5) az „Amit eddig behoztál” sorai (Saját értékek, A megélésed, Helyzetek) a lezárás után is linkek maradtak, és a „Nincs ilyen oldal” lapra vittek.
  - Ha a diagnózis publikálás nélkül zárult le, a T5 továbbra is ígérte az Útravalót („publikálás: 11.16.”), a fejlécben is.
  - A vezető ilyenkor a „Mi vár rád” lapot kapta „Elindult a mégis olvasata.” szöveggel, és a lépései szintén a „Nincs ilyen oldal” lapra vittek.
- **Most:**
  - A T5 sorai lezárás után sima kártyák, nyíl nélkül: a nevek és a számok látszanak, de nem nyílnak meg.
  - Publikálás nélküli lezárásnál nincs Útravaló-sor és „publikálás: {dátum}”.
  - A vezető fejléce „A ti diagnózisotok · {Termék} · lezárva”, alatta „A diagnózis lezárult.”, a lépései nem nyílnak meg.
- Jegyszövegek: 25 · 25.5, 26 · 26.3·b.

## 1.112 · d40c94f · 2026-11-24

Tevékenységnapló: fájlban látszik, melyik felhasználó mikor mit csinált.

- **Eddig:** csak a belépések (auth napló) és az admin felhasználó nevében végzett munkája (ügyfél-adatlap) naplózódott. Az nem látszott, hogy ki melyik oldalt nyitotta meg, és mit csinált rajta.
- **Most:**
  - Két új napló: `storage/logs/activity-admin-{dátum}.log` az adminoknak, `activity-customer-{dátum}.log` az ügyfeleknek. Naponta új fájl, 60 napos megőrzéssel (`LOG_ACTIVITY_DAYS`).
  - Bekerül a bejelentkezett felhasználó minden megnyitott oldala, elküldött űrlapja és Livewire-akciója, a belépés és a kilépés is. Ide tartoznak az azonnal mentődő mezők is (például a Profil neve).
  - Egy sor: időpont, a művelet (`GET client.home`, `POST admin.logout`, `Livewire client.profile::save`), a felhasználó azonosítója és e-mail-címe, az útvonal, a státusz, az IP és a `log_id`.
  - Ha egy admin a felhasználó nevében dolgozik, a művelet mindkét fájlba bekerül, az ügyfél az `on_behalf_of` mezőkben áll.
  - Nem kerül bele: a látogatók kérései, a Livewire saját hívásai és az időzített frissítések, a lekérdezési paraméterek. A linkek tokenje helyén `[redacted]` áll.
- Dokumentáció: `docs/uzemeltetes.md` · 4, `docs/deploy.md`. A tevékenységnapló a szerveren marad, nem megy a 365 napos központi log-tárba.

## 1.111 · 4f4316d · 2026-11-23

Fő diagnózis, admin (MEGIS-7): a publikálás napja előrehozható.

- **Eddig:**
  - A publikálás napja nem lehetett a vezető határideje előtt, akkor sem, ha a vezető már rég elindította a diagnózist. Egy 11.10-én induló, 11.16-os határidejű diagnózist 11.16-nál korábbra nem lehetett tenni.
  - A Beállításon a határidő napja sem volt jó (csak az utána következő), a Futáson a mai nap nem volt jó.
- **Most:**
  - Mindkét fülön ugyanaz a szabály: a publikálás napja ma vagy később.
  - Amíg a vezető el nem indítja a diagnózist (vázlat, meghívva, kitöltés), a határidejénél sem korábbi; a határidő napja már jó.
  - Indulás után a vezető határideje nem köti a publikálás napját.
- Jegyszövegek: 17 · 17.2, 19 · 19.4.

## 1.110 · b778dd8 · 2026-11-23

Várakozás (MEGIS-5): a „…” három pontja egymás után felvillan, így látszik, hogy a munka megy, és a lap nem fagyott le.

- **Eddig:** az Értéktükör feldolgozása alatt csak az évgyűrű lüktetett, az „Olvassuk, amit mondtál…” felirat állt. A többi várakozó felirat is mozdulatlan volt.
- **Most:**
  - Új komponens: `x-ui.working-text`. A szöveg saját „…”-ja helyén három pont, amelyek sorban felvillannak. A képernyőolvasó a szöveget változatlanul kapja.
  - Mozgás nélkül (a rendszer „csökkentett mozgás” beállítása) a három pont áll.
  - Mindenhol, ahol várunk: Értéktükör feldolgozása és mégis Coach, folyamatok kiolvasása a beszélgetésből, naptár beolvasása (ügyfél és admin), diktálás feltöltése és átírása, hosszú szöveg beolvasása, táblázat feldolgozása, és az admin és az ügyfél feltöltései.
- Jegyszöveg: 06.
- Telepítés: `npm run build`.

## 1.109 · 537533c · 2026-11-23

Kezdőlapok (T5, V10; MEGIS-4, MEGIS-6): a dátumok megmondják, mik.

- **Eddig:** a társ kezdőlapján az Útravaló mellett, a vezetőén a gyűrű helyén és a Mélyítés sorában egy puszta dátum állt („12.28.”), és nem derült ki, hogy ez a publikálás napja.
- **Most:**
  - **Társ (T5):** az Útravaló mellett „publikálás: 12.28.”, ahogy a fejléc kísérősorában.
  - **Vezető (V10):** a nagy dátum fölött „A diagnózis publikálásának napja”; a Mélyítés sorában „publikálás: 11.16.”.
- Jegyszövegek: 25 · 25.5, 26 · 26.1.

## 1.108 · d5ef6f1 · 2026-11-23

A megélésed (V5, T4; MEGIS-2, MEGIS-3): a lap megmondja, mit kérdezünk, ki látja a választ, és honnan jönnek a meghatározások.

- **Eddig:**
  - A lapon a fejléc kérdése („Hogyan látjátok ma a márkát?”) után rögtön a sorok jöttek. A meghívott társ nem tudta, mit értékel és ki látja.
  - A márkád alapja sorain csak az elem neve és a szervezet válasza állt, a V4 kérdése nem.
- **Most:**
  - **Felül:** „Szia, {keresztnév}!”, és a kérdés: hogyan látod a(z) {szervezet} alábbi értékeinek megvalósulását a mindennapi működésetekben, 1-től 6-ig, vagy „Nem tudom”. Magánszemélynél egyes számban.
  - **Csak a társnak:** „A vezetőd nem látja az egyéni válaszaidat, csak az összesített képet, legalább 3 kitöltőnél.” Ugyanaz, mint a hozzájárulásban.
  - **A márkád alapja:** saját bevezető mondat, és elemenként a V4 kérdése (Mik a szervezet értékei? · Miért csináljátok? · Mit kap tőletek, aki veletek dolgozik? · Mi marad utánatok?), alatta a szervezet válasza.
  - **Ki adta meg:** „Ezeket a meghatározásokat {név} adta meg.” A név a rögzített verzió készítője, ha a szervezet tagja és nem maga a kitöltő. A társ név nélkül is megkapja („…a szervezetetek vezetője adta meg.”).
- Jegyszövegek: 08 · 8.3, 25 · 25.4.

## 1.107 · d2d2b7b · 2026-11-19

Fő diagnózis az adminban: minden fülön látszik, hol tart, ki jön, mire kell kattintani, és mi akad el.

- **Eddig:**
  - A szakaszt csak egy badge mutatta.
  - Hogy mi jön, és hol kell kattintani, egy mondat írta az Áttekintés fülön.
  - A Publikálás fül csak akkor jelent meg, ha minden jóvá volt hagyva. Az Olvasat fül csak az olvasat indításakor jelent meg.
  - A dátumoknál nem derült ki, mire jók, hol látszanak, és hogy magától semmi nem indul.
  - A Beállítás egyetlen hosszú űrlap volt, a Mentem a legalján.
- **Most:**
  - **Lépéssor a fejlécben, minden fülön:** Vázlat → Meghívva → Kitöltés → Fut → Olvasat → Publikálva.
    - Minden szakasznál ott a dátum: kész, „óta”, terv vagy határidő.
    - A még hátralévő szakaszoknál látszik, ki lép: az admin vagy a vezető.
    - Az info buborék megmondja, mi történik a szakaszban, és mi viszi tovább.
    - A lezárt diagnózis lépéssora ott ér véget, ahol lezárták.
  - **„Most mi jön?” kártya a lépéssor alatt:**
    - kinek a lépése („Te jössz”, „A vezetőre várunk”, „A társakra várunk”), egy mondat arról, mi történik, és haladás (például „2 / 6 lépés kész”, „0 / 2 társ”, „14 / 19 jóváhagyva”);
    - az elakadások linkkel:
      - a meghívó blokkolói;
      - 5 napja meg nem nyitott vagy lejárt meghívó;
      - lejárt vezetői határidő;
      - veszélyben lévő küszöb;
      - feldolgozás alatti, sikertelen vagy besorolatlan anyag;
      - elmúlt publikálási nap;
      - a publikálás hiányzó tételei;
    - gomb a fülre és a helyre, ahol a teendő van: Elküldöm a meghívót, Emlékeztetőt küldök, Olvasat indítása, Jóváhagyás folytatása, Publikálás.
    - Aki a Futás fület nem látja, annak a kártya megírja, hogy a kapcsolattartó intézi.
  - **Fülek a folyamat sorrendjében:** Áttekintés · Beállítás · Futás · Olvasat · Publikálás, elválasztva tőlük a Részdiagnózisok, az Ügyfélmérés és a Képességek.
    - A még nem nyitható fül zárolva a helyén marad, és buborékban megmondja, mikor nyílik.
    - A Publikálás az olvasat szakasztól mindig nyitva van, a hiányzó tételek listájával.
  - **Beállítás:**
    - Külön kártyák egy-egy kérdéssel: Ügyfél és kapcsolattartó · Kit diagnosztizálunk? · Kik adnak visszajelzést? · Ütemezés: mikorra mi készüljön el? · Mit lát a vezető a riportban?
    - Új dátumnevek info buborékkal: „A vezető határideje”, „Tervezett publikálás”, „Olvasat (tervezett)” (számolt).
    - Alattuk az idő megoszlása a publikálásig: vezető, társak, olvasat.
    - A Mentem és az Elküldöm a meghívót sávja tablettől felfelé a képernyő alján marad.
    - A lezárás külön kártya a gombsáv fölött: a Mentem sáv a legalsó kártya.
    - Az olvasat után felül jelzi, hogy a beállítás csak olvasható.
  - **Futás:**
    - Az „Olvasat indítása” a lap tetejére került, egy listával arról, mi kész és mi hiányzik (vezető, társak és küszöb, anyagok, tervezett nap).
    - „Időablak” helyett „Ütemezés” feliratozott sávval.
    - A vezető lépései jelölőkkel.
  - **Áttekintés:** a szakasz és a „mi viszi tovább” mondat helyett a fejléc mutatja ezt.
  - **Publikálás:** a tiltott gomb mellett, hogy mikor lesz aktív.
  - **Javítás:** meghívás után a Beállítás mentése „Elmentettük.” üzenetet ír, nem azt, hogy a vezető még nem kapott meghívót.
- **Migráció:** nincs.
- **Rollback:** 1.106.

## 1.106 · 5b7dd96 · 2026-11-10

Ügyfélmérés (35 · 35.3): a „Bármilyen értéket mérünk” és a kijelölt értékek kizárják egymást.

- **Eddig:** a kapcsoló a kijelölt értékek mellé adta a többi talált értéket, és mindkettő egyszerre be lehetett kapcsolva.
- **Most:**
  - A kapcsoló az értéklista fölé került. Bekapcsolva a lista eltűnik, és minden értéket mérünk, amit a válaszokban találunk, a szervezet értékeit is. Kikapcsolva a lista megjelenik, és csak a kijelölt értékeket mérjük.
  - Ha visszakapcsolod a kijelölésre, és egy érték sincs kijelölve, mind kijelölve jelenik meg.
  - A szerver sem ment kijelölt értéket bekapcsolt kapcsoló mellett.
  - **Ügyfelek lista:** „bármilyen érték · {m} folyamat”.
- **Migráció:** a már mindkettővel mentett ügyfelektől elveszi a kijelölt értékeket; a kapcsoló marad.
- **Rollback:** 1.105. A migráció lefelé nem állítja vissza a törölt kijelöléseket.

## 1.105 · 378d3d1 · 2026-11-10

Ügyfélmérés (35 · 35.3): ügyfél folyamat, és új folyamat felvétele az ügyfél oldaláról.

- **Eddig:** az ügyfél oldalán az „Új folyamat” gomb a szervezet *Új folyamat* oldalára vitt. Az ott felvett folyamat a szervezet folyamatai közé került, de elfogadás nélkül, ezért az ügyfél oldalán nem jelent meg, és a félig kitöltött ügyfél-űrlap is elveszett.
- **Most:**
  - Az ügyfél oldalán a Folyamatok alatt „Új ügyfélfolyamat” mező és „Hozzáadom” gomb van. A folyamat azonnal a szervezet folyamatai közé kerül, „Ügyfél folyamat” jelöléssel, és az ügyfélnél kijelölve, az alapkérdéssel marad. Az oldalt nem kell elhagyni.
  - Az ügyfél oldala a mért folyamatok mellett az ügyfél folyamatokat is felkínálja, elfogadás nélkül is (a „nem mérjük” típusúakat nem).
  - **Ügyfél folyamat jelölés:** a szervezet *Folyamatok* fülén sárga „Ügyfél folyamat” címke jelzi; a sor szerkesztésénél ki-be kapcsolható, és az admin *Új folyamat* oldalán is megadható. Az ügyfél oldalán is ott a címke.
  - A csapat diagnózisán nincs változás: egy ügyfél folyamat csak akkor mért a csapatnak, ha elfogadták, mint eddig bármelyik folyamatot.
- **Migráció:** `processes.client_facing`. Csak hozzáad.
- **Rollback:** 1.104, a migráció visszagörgetésével (`php artisan migrate:rollback --step=1`).

## 1.104 · 0efddbd · 2026-11-10

Ügyfélmérés (35 · 35.3, 35.7): „Bármilyen értéket mérünk” ügyfelenként.

- **Új kapcsoló** az ügyfél szerkesztő oldalán, az Értékek szakasz alján, alapból kikapcsolva.
- **Bekapcsolva:**
  - a kijelölt értékek mellett minden más értéket is mérünk, amit a válaszokban találunk (az Értéktár bármelyik értékét). Az ügyfél részdiagnózisában ezek a kijelöltek után, név szerint kapnak sort;
  - ami az Értéktár egyik értékére sem illik, AI által detektált értékként kerül az Értéktárba, ahogy az Értéktükörnél (06 · 6.4);
  - kijelölt érték nélkül is működik: ilyenkor is megjelenik az értékek kérdése.
- **Ügyfelek lista:** „{n} érték és bármilyen más · {m} folyamat”.
- **Kikapcsolva** minden marad a régiben: csak a kijelölt értékek kapnak sort.
- **Migráció:** `external_clients.measures_any_value`. Csak hozzáad.
- **Rollback:** 1.103, a migráció visszagörgetésével (`php artisan migrate:rollback --step=1`).

## 1.103 · 41fde87 · 2026-11-10

Ügyfélmérés (35 · 35.3, 35.6): az értékekhez egy általános kérdés, értékenkénti kérdés helyett.

- **Eddig:** az ügyfél minden kijelölt értékre külön kérdést kapott, a kérdésben az érték nevével.
- **Most:**
  - Az admin ügyfél-szerkesztő oldalán (Ügyfelek fül) az Értékek szakasz tetején egy kérdés áll: „Kérdés az értékekhez”. Az ügyfél erre az egy kérdésre válaszol, és a válaszából mérjük az összes kijelölt értéket. Az értékek nevét nem látja.
  - Alapszövege: „Mesélj egy helyzetről a közös munkánkból, amely jól megmutatja, milyen velünk dolgozni. Mi történt, és milyen volt ezt megélni?” Kötelező, ha van kijelölt érték.
  - Az értékek alatt csak jelölőnégyzetek maradtak.
  - A folyamatoknál nincs változás: mindegyiknek saját kérdése van.
- **A kérdőív:** egy képernyő az értékek kérdésével, utána folyamatonként egy.
- **A számítás nem változik:** az ügyfél értéksorai eddig is az ügyfél összes válaszából számoltak.
- **Migráció:** `external_clients.value_question`, az `external_client_items.question` nullázható lett, és a meglévő érték-elemek kérdése törlődik. A meglévő ügyfelek az alapszöveget kapják, amíg az admin át nem írja.
- **Rollback:** 1.102, a migráció visszagörgetésével (`php artisan migrate:rollback --step=1`); az érték-elemek kérdése üres marad.

## 1.102 · 8297a2b · 2026-11-10

Ügyfélmérés, harmadik rész (35 · 35.7–35.8): az ügyfelek eredménye az adminban.

- **Ügyfelenként egy részdiagnózis** készül a fő diagnózis alá („Ügyfélmérés · {ügyfél}”, új rendszer-típus: *Ügyfélmérés*), a diagnózis minden újraszámolásakor:
  - értéksoronként (a kijelölt értékekre) az ügyfél válaszainak pontátlaga az adott értékre;
  - folyamatsoronként az arra a folyamatra adott válaszok értékpontjainak átlaga;
  - a sorok nyomai a válaszok idézetei, „külső” szereppel.
  - Ha egy ügyfél lekerül a diagnózisról, a részdiagnózisa törlődik. A csapat sorai, a riport és a képességmérés nem változnak.
- **Új fül a fő diagnózison: Ügyfélmérés** (ha van ügyfele): ügyfelenként a felhasználók állapota (meghívva · elkezdte · beküldte), új belépőlink küldése futás közben, a beküldött válaszok a kérdéssel és az anyag linkjével, és a részdiagnózis.
- **Futás:** „Ügyfelek: {x} / {y} válaszolt”.
- **Részdiagnózisok:** az ügyfél részdiagnózisa „Ügyfél · {név}” címkével.
- **Olvasat:** érték- és folyamatsornál „Ügyfél szemével: {átlag} · {n} válasz” (az ügyfelek átlaga, minden ügyfél egyszer számít).
- Az ügyfél részdiagnózisára az adatlap nem kínál aggregált betöltést.
- **Migráció:** `diagnoses.external_client_id`, és egy új rendszer-diagnózistípus: *Ügyfélmérés* (`external_client`). Ha már volt ilyen nevű típus, az lesz a rendszer-típus.
- **Rollback:** 1.101, a migráció visszagörgetésével (`php artisan migrate:rollback --step=1`); ez az ügyfél-részdiagnózisokat is törli.

## 1.101 · 90fd514 · 2026-11-10

Ügyfélmérés, második rész (35 · 35.4–35.6): diagnózishoz rendelés, meghívó, és az ügyfél kitöltése.

- **A1:** új „Ügyfélmérés” szakasz, ha a szervezetnél be van kapcsolva, és van aktív ügyfele. Itt jelölöd ki, mely ügyfelek vesznek részt. Új diagnózisnál alapból minden aktív ügyfél ki van jelölve.
- **Meghívó:**
  - Amikor a diagnózis „Fut” szakaszba lép, a kijelölt ügyfelek felhasználói e-mailt kapnak személyes linkkel (14 napig él, jelszó nem kell).
  - Futás közben azonnal megy a meghívó, ha ügyfél kerül a diagnózishoz, vagy egy ügyfélhez új felhasználó.
- **A link** (`/ugyfelmeres/meghivo/{token}`): megnyitáskor csak egy gomb látszik, első alkalommal a jogi dokumentumok elfogadásával. A gombra a fiók aktiválódik, a felhasználó belép, és a kérdőív nyílik. Lejárt vagy használt link után belépőkóddal jön vissza.
- **Belépés után:** akinek nincs szervezete, de van nyitott ügyfélmérése, a „szünetel” lap helyett a kérdőívre jut.
- **Kérdőív** (`/ugyfelmeres/{diagnózis}`):
  - Hozzájárulás, utána kérdésenként egy képernyő a testreszabott kérdéssel: Leírom · Elmondom · Feltöltöm. A piszkozat mentődik.
  - Áttekintés, „Beküldöm”. Minden válaszból egy anyag készül a kérdéssel együtt, és az értékmérés feldolgozza. A beküldött válasz a „Fut” szakasz végéig módosítható; az olvasat indulása után a lap lezárul.
- **A csapat számai nem változnak:** az ügyfél anyaga nem a diagnózis anyagaként, hanem a válaszon keresztül tartozik a diagnózishoz. Így sem a Mérés és a Megélés, sem a riport, a Futás vagy a képességmérés nem számol vele. Az ügyfél-eredmény a következő verzióban jön (35.7–35.8).
- **Fióktörlés:** az ügyfélválaszok és az ügyfélkapcsolatok is törlődnek.
- **Migráció:** új táblák: `external_client_main_diagnosis`, `external_client_answers`. Csak hozzáad.
- **Rollback:** 1.100, a migráció visszagörgetésével (`php artisan migrate:rollback --step=1`).

## 1.100 · 10e7d44 · 2026-11-10

Ügyfélmérés, első rész (35 · 35.1–35.3): a szervezet ügyfelei, a felhasználóik, és hogy mit mérünk náluk.

- **Új kapcsoló:** a szervezet *Adatok* fülén „Ügyfélmérés”, alapból kikapcsolva. Bekapcsolva megjelenik az **Ügyfelek** fül a *Folyamatok* és a *Diagnózisok* között. Kikapcsolva a fül nem látszik, a címe 404-et ad.
- **Ügyfelek fül:** a szervezet ügyfelei (név, megjegyzés, aktív), keresővel és rendezéssel. Sorműveletek: szerkesztés, inaktiválás és aktiválás, törlés. Törléskor a felhasználói fiókok megmaradnak.
- **Ügyfél oldala:**
  - **Felhasználók:** név és e-mail. Ha már van fiók ezzel a címmel, azt használjuk. Admin fiók nem lehet ügyfél-felhasználó. Nem lesznek a szervezet tagjai, ezért a létszámba sem számítanak.
  - **Mit mérünk:** a szervezet értékei (alapból mind kijelölve) és mért folyamatai (alapból egyik sem), mindegyikhez saját, átírható kérdéssel. A folyamatok alatt link az „Új folyamat” oldalra.
- **Admin Felhasználók adatlap:** a szervezetek alatt az ügyfélkapcsolatok is látszanak.
- Meghívó, kitöltés és eredmény még nincs; a következő verziók hozzák (35.4–35.8).
- **Migráció:** `organizations.external_clients_enabled`, új táblák: `external_clients`, `external_client_user`, `external_client_items`. Csak hozzáad.
- **Rollback:** 1.99, a migráció visszagörgetésével (`php artisan migrate:rollback --step=1`).

## 1.99 · 84ec213 · 2026-11-10

Jegyek az oldalon: a meghívott tesztelők és a megrendelő a személyes linkjükkel jelszó nélkül is elérik a stagingot.

- **Eddig:** a meghívó link megerősítése után a csomag a főoldalra irányított, és ott a staging basic auth védelme („Staging”, 401) megállította azt, akinek az IP-je nem volt a `MEGIS_STAGING_ALLOWED_IPS` listán. Egyes böngészők a jelszóablakot fel sem dobták, csak a „Staging” szót mutatták, így a widget és az egész oldal elérhetetlen lett.
- **Most:** az érvényes jegy-munkamenet (`osc_session` süti, 30 napos csúszó lejárat) a staging-védelmen is átenged, IP-listától és jelszótól függetlenül. Visszavont résztvevő vagy lejárt munkamenet nem enged át. Ha a csomag ki van kapcsolva (`ONSITE_COMMENT_ENABLED=false`), a süti nem számít. Mindenki más továbbra is jelszót kap, vagy az IP-je alapján jut be.
- Aki már megerősítette a linkjét, annak a deploy után elég újratöltenie az oldalt.
- Nincs migráció, új env-kulcs vagy config-változás.
- **Rollback:** 1.98.

## 1.98 · 458a1c5 · 2026-11-09

Admin fiók az ügyféloldali belépőn (14 · 14.2).

- **Eddig:** az ügyféloldali belépő (`/belepes`) kóddal vagy jelszóval egy admin fiókot is beengedett. Ha az adminnak nem volt ügyfélszervezete (a superadminoknak jellemzően nincs), a belépés után „A hozzáférésed szünetel. Keresd a mégis kapcsolattartódat.” lap jött. Úgy tűnt, mintha a fiók le lenne tiltva.
- **Most:** ilyenkor a rendszer kilépteti az admint az ügyféloldalról, és az admin belépőre (`/admin/belepes`) viszi ezzel az üzenettel: „Ez egy admin fiók. Az admin felületre itt, jelszóval lépsz be.” Az ügyfeleknél és az ügyfélszervezethez tartozó adminoknál nincs változás, és a „Belépek a nevében” sem változik.
- Nincs migráció, új env-kulcs vagy config-változás.
- **Rollback:** 1.97.

## 1.97 · 572b29b · 2026-11-05

Jegyek az oldalon: az `exot/onsite-comment` 1.5.0-ról 1.7.0-ra frissült (`composer.lock`; a `^1.0` feltétel maradt).

- **Új (1.7.0):** a widget menüjében a „Jelölők mutatása” alatt beállítható, mely státuszú jegyek jelölője látszik („Látható státuszok”: „Nyitottak” – az alapértelmezés –, „Lezártak”, „Mind”, vagy státuszonként). A választást a böngésző megjegyzi. A megnyitott jegy jelölője akkor is látszik, ha a státusza nincs kiválasztva.
- **Új (1.6.0):** az új jegyről szóló e-mail tárgya `[EOS]` előtaggal kezdődik, a lábléc megnevezi a rendszert és a site-ot (a host `APP_NAME` és `APP_URL` értéke).
- Nincs migráció, új env-kulcs vagy config-változás.
- **Rollback:** 1.96 (a csomag 1.5.0-ra áll vissza).

## 1.96 · 3e82ad2 · 2026-11-04

Jegyek az oldalon: az `exot/onsite-comment` 1.4.1-ről 1.5.0-ra frissült (`composer.lock`; a `^1.0` feltétel maradt).

- **Új:** a jegylista státusz- és prioritásszűrőjében egyszerre több érték is kijelölhető (lenyíló jelölőlista), a kis és a nagy nézetben is. A státusznál gyorsgombok: „Nyitottak” (alapértelmezés), „Lezártak”, „Mind”. A korábban mentett szűrő automatikusan átalakul.
- Nincs migráció, új env-kulcs vagy config-változás.
- **Rollback:** 1.95 (a csomag 1.4.1-re áll vissza).

## 1.95 · b84a6a2 · 2026-11-04

Jegyek az oldalon: az `exot/onsite-comment` 1.4.0-ról 1.4.1-re frissült (`composer.lock`; a `^1.0` feltétel maradt).

- **Javítás:** a jegylista „Mind” státuszszűrőjére eddig üres lett a lista („0 jegy”), a kis és a nagy nézetben is. Most a nyitott és a lezárt jegyek is megjelennek. A többi szűrő változatlan.
- Nincs migráció, új env-kulcs vagy config-változás.
- **Rollback:** 1.94 (a csomag 1.4.0-ra áll vissza).

## 1.94 · 63ff316 · 2026-11-04

Elfelejtett jelszó az ügyfeleknek (MEGIS-1; 14 · 14.3, 33 · 33.2).

- **Eddig:** aki elfelejtette a jelszavát, csak kóddal léphetett be, és a Profilban állíthatott újat. Önkiszolgáló link nem volt, és az admin az ügyfél adatlapján sem tudott jelszó-beállító linket küldeni (az admin-reset csak admin fiókra működött).
- **Most:**
  - **„Elfelejtettem a jelszavam”** a B1-en, a jelszómező alatt. A lapon e-mail és Turnstile. A válasz mindig ugyanaz: „Ha ehhez a címhez tartozik fiók, elküldtük a jelszó-beállító linket. A link 60 percig él.”
  - **A link 60 percig él**, egyszer használható, új kérés a régit érvényteleníti. Óránként legfeljebb 5 kérés e-mail és IP alapján.
  - **A link lapja** (`/jelszo-visszaallitas/{token}`): a megnyitás nem használja el. Új jelszó kétszer, „Beállítom és belépek”. Utána a többi eszközön kiléptetünk, „Jelszó megváltozott” levél megy, a hibás jelszavak szünete megszűnik. Lejárt vagy használt linknél: „Ez a link már nem érvényes”, „Új linket kérek”.
  - **Admin:** a *Felhasználók* listáján és az adatlap *Műveletek* menüjében új tétel: „Jelszó-beállító link küldése”, megerősítéssel. Ugyanazt a linket küldi, a levél szerint a mégis adminisztrátora küldte. A naplóba „Jelszó-beállító link elküldve” sor kerül. Admin fióknál, inaktív, még nem regisztrált és archivált felhasználónál szürke, az okkal.
  - A régi jelszó a mentésig érvényes marad, a link kérése nem zár ki senkit.
- **Admin fiók** ezt a linket nem kapja meg: az admin belépő szövege marad (01 · 1.2), az admin jelszavát továbbra is egy másik admin reseteli.
- Nincs migráció, új env-kulcs vagy config-változás (új token-cél: `client_password_reset`).
- **Rollback:** 1.93.

## 1.93 · 24a909b · 2026-11-04

Jegyek az oldalon: az `exot/onsite-comment` 1.1.0-ról 1.4.0-ra frissült (`composer.lock`; a `^1.0` feltétel maradt).

- **Összes jegy, nagy nézet:** a jegylista fejlécében új „Nagy nézet” gomb van. Bal oldalt a lista, jobb oldalt a kiválasztott jegy.
  - A jegyek egymás után megnyithatók, és a lista végig a helyén marad. Más oldal jegyénél sincs navigálás.
  - A jobb oldalon a jegy szerkeszthető, a státusza és a prioritása váltható, hozzászólás írható. A lista sora rögtön követi.
  - 900 px alatt nincs nagy nézet. A widget megjegyzi a választott méretet (böngészőnként).
- **Vissza gomb minden nézetben:** a jegy, az új jegy, a szerkesztés, a lista és a Résztvevők panel fejlécében egy balra mutató nyíl visz vissza a menübe. A kijelölősávon egy „Vissza a menübe” gomb van.
- Nincs migráció, új env-kulcs vagy config-változás.
- **Rollback:** 1.92 (a csomag 1.1.0-ra áll vissza).

## 1.92 · f8d5e9b · 2026-11-03

Ügyfél-app lábléc (05 · 5.2, a kártyán érkezett kérés).

- **Eddig:** a regisztrációkor elfogadott ÁSZF és adatkezelési tájékoztató utána az ügyfél-appban sehonnan nem volt elérhető, csak a publikus lapok láblécéből.
- **Most:**
  - **Minden ügyfél-lap alján lábléc áll,** a belépéstől és a regisztrációtól a riportig: „powered by mégis”, mellette a feltöltött jogi dokumentumok (Adatkezelési tájékoztató, ÁSZF, Cookie tájékoztató).
  - **A dokumentumok új lapon nyílnak,** így egy félig kitöltött lap nem vész el. A még fel nem töltött dokumentumnak nincs linkje; ha egy sincs, a „powered by mégis” akkor is ott áll.
  - **Rövid lapon telefonon is** a képernyő alján van a lábléc. A korall plusz gomb fölött hagy helyet, nem takarja ki.

## 1.91 · 0a3c45b · 2026-11-03

Útravaló (29): a jegy hiányai pótolva.

- **Lezárás után is elérhető (29.2):**
  - **Eddig:** a diagnózis lezárásakor az Útravaló, a PDF-je és a T5 sora is eltűnt.
  - **Most:** megmarad, amíg a társ tagsága aktív. A társ kezdőlapja (T5) a lezárt diagnózist is megnyitja, az Útravaló sorával.
- **A blokkok szövege (29.1):**
  - **1 · Erősség:** „a helyzeteidben 6 · 3 helyzetből 3”, a második szám eddig hiányzott.
  - **2 · A te értéked:** „a csapat öt értékén túl · Értéktükör · 10.14. · 2 helyzetben”. A tükör dátuma és a helyzetek száma a saját értékek számolásából jön (24 · 24.4). A PDF eddig „5”-öt írt „öt” helyett.
  - **3 · Eltérés · magadtól:** „… · ★ fő eltérés · Retró”, az a folyamat, ahol a helyzetek a legmesszebb állnak az elején adott megéléstől.
  - A felület és a PDF ugyanazt a szöveget írja (`TakeawayText`).
- **A mégis javaslata** markdownként jelenik meg a lapon és a PDF-ben, eddig nyers szövegként.
- **Tesztek:** a blokkválasztás, a 2 helyzetes és a 3 fős küszöb, a visszaesés a T4-re, a coral szabály, a lezárás utáni elérés.
- **Korábban publikált Útravaló:** a pillanatképében nincs a helyzetek teljes száma, a tükör dátuma és a folyamat neve. Ezek a részek a javításig (21.4) elmaradnak.

## 1.90 · 3a36e7b · 2026-11-03

Visszajelzés, Melléklet, PDF (28): a jegy hiányai pótolva.

- **A riport lezárás után is olvasható (28.1):**
  - **Eddig:** a diagnózis lezárása után az egész riport 403-at adott, a menü Riportok-listájából is eltűnt, a kezdőlap nem nyitotta meg.
  - **Most:**
    - a riport, a PDF, a Melléklet és a vezető V12 kezdőlapja megmarad, a Riportok-lista is mutatja;
    - a kezdőlap a lezárt diagnózist nyitja, ha nincs frissebb;
    - a visszajelzés gombjai eltűnnek, az elküldött válasz állapota olvasható;
    - a kitöltés lapjai lezárás után továbbra sem nyílnak meg.
- **„Igen”-összesítés (28.1):** a Publikálás fülön publikálás után „Visszajelzések” blokk: „4 fejezetből 2 Igen · 1 Részben · 1 Nem így látjuk”. Fejezetenként a legutolsó válasz számít, alatta soronként a fejezet, a válasz, a név, a dátum és a beépítés. Eddig a válaszokat semmi nem gyűjtötte össze.
- **PDF (28.3):**
  - **A riport PDF-je:** új R1·b lap: minden mérőpont csoportonként, csökkenő PHI-vel, jelölésekkel. A végén a teljes Melléklet: Kire, Miből, Mikor, Ki olvasta, az idézetek, az állítások, az átírások és a mérőpontok. Eddig csak egy rövid kivonat volt.
  - **A snapshot PDF-je** az S1-et és az S1·b-t követi, a fejezetek lapjai nélkül. Az S1 lap alján „Letöltöm · PDF”.
  - **Melléklet-PDF:** a Melléklet „Letöltöm · PDF”-je eddig a teljes riportot adta, most csak a Mellékletet (`megis-melleklet-{csapat}-{datum}.pdf`). A standalone diagnózisé marad a riport-PDF.
  - **Fejléc:** a mégis logója, eddig szöveges „mégis” állt.
- **A jegy a kódhoz igazítva:** a „Miben nem?” gombja „Elküldöm”.

## 1.89 · c007ff6 · 2026-11-03

Riport (27): a jegy hiányai pótolva.

- **Nézetváltó a mélyítő lapokon (27.9):**
  - **Eddig:** az R2·b–R5·b lapon ott volt az „Egyén · Csapat · Szervezet” váltó, de a lap mindig a Csapat számát mutatta. Az R5 fa-köre sem követte a nézetet.
  - **Most:** a nézet a PHI-t, a lépcsőt és a rés mondatát váltja, a bizonyíték a diagnózisé marad. Ha a nézetben nincs ilyen sor: „Ebben a nézetben ennek a sornak nincs adata.” A fa-kör a nézet elemeit rajzolja.
- **R3·b: a folyamat megélése és rése (27.6):**
  - **Eddig:** a folyamat-soron nem volt megélés és rés.
  - **Most:** a megélés az alkalmak után adott megélés átlaga (V11·c), „az alkalmak után adott megélés” sorral, és a rés mondata a PHI-hez képest. Az olvasat „Amit a vezető olvas” oszlopa is mutatja.
- **R3: „Nem mért folyamatok” (27.6):** a nem mért folyamatok eddig csak chipként álltak a térképen, most külön blokkban is, pont nélkül.
- **„bizonyítékok ›” az R1·b-n és az S1-en (27.4, 27.10):** az erősség és a repedés (töréspont) alatt is ott a link a sor mélyítő lapjára. A korábban publikált riportokban nincs, mert a pillanatképük nem tárolta a sort.
- **Fejezet-pöttyök (27.1):** a mélyítő lapokon, az R1·b-n, az R1·c-n, a zárólapon és a Mellékletben is ott vannak, eddig csak az R0, az R1 és a fejezetek lapjain.
- **R5 elemsor (27.8):** az állítás mellett legfeljebb 2 bizonyíték, eddig legfeljebb egy, és az is csak állítás nélkül.
- **S1 (27.10):** a mégis javaslata sárga dobozban áll, nem szürkében.
- **Tesztek:** az S1, a kihagyott folyamatok (a fejezet kimarad, a számláló „/ 8” marad), a nézetváltó a mélyítő lapon és a nem mért folyamatok.
- **A jegy a kódhoz igazítva:**
  - az R1 öt blokkja a prototípus szerint: a javaslat a Képesség-kártyában van, „Hol kezdenénk:” sorral (1.32);
  - a sáv „0 nincs nyoma · … · 6 beépült” (1.31);
  - a Belső működés „összefoglaló ›” az R1·b-re visz;
  - a fa „kívül” oldala „hamarosan” helyőrző (1.31, a 18.4 is);
  - a 11.3 „A folyamat lapja” a Tárak → Folyamatokba visz (1.35, a 11-es jegy is).

## 1.88 · 5626c56 · 2026-11-03

A társ útja (25): a jegy hiányai pótolva.

- **„Nem most” (25.2):**
  - **Eddig:** a gomb a kezdőlapra vitt, az rögtön visszadobott a T1-re, így semmi nem történt.
  - **Most:** a kezdőlap ilyenkor nem dob vissza: „Rendben, később. … bármikor folytathatod innen, vagy a meghívó linkjéről.” és „Folytatom”. A meghívó megmarad. Aki már elkezdte, annak a kezdőlap továbbra is a diagnózist nyitja.
- **Megnyitotta, nem kezdte el (25.1, 19, 22):**
  - **Eddig:** a Futás lapon „belépett” állt, és a Beérkező sem szólt, mert az 5 napos sor csak a meg nem nyitott meghívónál jött.
  - **Most:**
    - a Futás lapon „megnyitotta, nem kezdte el”;
    - 5 nap után Meghívó-sor jön a Beérkezőben: „{név} (társ) {n} napja megnyitotta a meghívót, de nem kezdte el.”, Emlékeztetem · Új meghívó;
    - a sor magától lezárul, amikor a társ elkezdi.
- **Inaktivált társ (25.6, 29.2):**
  - **Eddig:** a publikáláskor Útravaló készült neki, és e-mailt is kapott róla, de megnyitni nem tudta.
  - **Most:** aki a publikáláskor inaktív tag, nem kap Útravalót és e-mailt sem.
- **T1 (25.2):** „Kb. 8 perc.”, ahogy a jegy írja.
- **A jegy a kódhoz igazítva (25.3):** a megélés lépése 3 perc, a percek a konfigurációból jönnek (23 · 23.1).

## 1.87 · c648605 · 2026-11-03

Beérkező (22): a jegy hiányai pótolva.

- **A kézzel lezárt sor nem jön vissza (22.1):**
  - **Eddig:** a Meghívó-, a Kitöltés-, a Küszöb- és a Publikálás-sort, amit egy admin kézzel lezárt, a másnapi futás újranyitotta, ha az oka még fennállt.
  - **Most:** amíg az oka fennáll, zárva marad. Ha az ok megszűnik (például a publikálás napja kitolódik), és később visszajön, új sor nyílik.
- **Publikálás → Olvasat (22.2):** a sor gombja eddig a diagnózis Áttekintés fülére vitt, most az Olvasatra.
- **Meghívó a 14. napon (22.2):**
  - **Eddig:** a még nyitott 5 napos sor „5 napja” szöveggel maradt, a „lejárt” csak akkor jött, ha nem volt nyitott sor.
  - **Most:** a nyitott sor „lejárt”-ra vált. Ha az 5 napos sort kézzel lezárták, a lejárt meghívó új sorként jön.
- **Emlékeztető a még nem regisztráltnak (22.2, 19):**
  - **Eddig:** a „Felvéve” állapotú vezető vagy társ is a belépő linket kapta, pedig neki még nincs jelszava.
  - **Most:** friss regisztrációs linket kap. Így megy a Beérkező „Emlékeztetem”-je, a Futás lap emlékeztetői és a vezetőnek szóló értesítések is.
- **Inaktív tag (22.2, 02):**
  - Nem nyílik róla Meghívó-sor, a nyitott sora magától lezárul.
  - Az „Új meghívó” eddig csendben nem küldött semmit, mégis lezárta a sort és sikert jelzett. Most nyitva hagyja: „Nem ment ki meghívó: a tagsága inaktív.”
- **Beépítem (22.2):**
  - **Eddig:** az Olvasat felül mutatta a visszajelzést, a fejezetet nem jelölte ki.
  - **Most:** a fejezet első sora van kijelölve, a blokkján „Ide érkezett a visszajelzés.” áll, és a visszajelzés a jobb oldali oszlopban, „Amit a vezető olvas” fölött látszik.

## 1.86 · de54a65 · 2026-11-03

Olvasat (20 · 20.3, 20.5): az állítás, amely egy visszavont társ nyomára épült.

- **Eddig:** ha egy társ az olvasat alatt visszavonta a hozzájárulását, a rá épülő jóváhagyott állítás jóváhagyva maradt, és nyom nélkül is kiment a riportba. A Beérkező erről csak fióktörlés után szólt.
- **Most:**
  - **Visszaesik vázlatba** az állítás, amely a társ nyomára épült, és a napló jelzi: „visszaesett „vár” állapotba, mert egy társ visszavonta a hozzájárulását”. Az adminé lesz, így egy újabb AI-vázlat nem cseréli le.
  - **Ha nem maradt nyoma,** a Beérkezőbe kerül: „Egy társ visszavonta a hozzájárulását, és az állításnak nem maradt nyoma: „…””. A sor lezárul, amikor az állítás újra kap nyomot, vagy törlik. Ez a fióktörlés sorára is áll.
  - **Nyom nélküli állítás nem hagyható jóvá:** „Az állításhoz legalább egy nyom kell a sor nyomai közül.”

## 1.85 · 0ab32db · 2026-11-03

Olvasat (20): a jegy hiányai pótolva.

- **Az admin szövege marad (20.4):**
  - **Eddig:** ha az admin átírt és elmentett egy szöveget (összefoglaló, a márkád alapjának olvasata, a mégis javaslata, „Mit nézünk”), de még nem hagyta jóvá, egy újabb AI-vázlat (például a Beérkező „Újra” gombja) felülírta.
  - **Most:** az újravázlat csak az érintetlen AI-vázlatot cseréli, ahogy az állításoknál.
- **Hosszkorlát a jóváhagyáskor (20.4):**
  - **Eddig:** a 160, illetve 600 karaktert csak a mentés nézte. Egy hosszabb AI-vázlat átírás nélkül jóváhagyható volt.
  - **Most:** a jóváhagyás is ellenőrzi: „A riportot telefonon olvassák: legfeljebb 160 karakter lehet. Rövidítsd, mielőtt jóváhagyod.”
- **Átírom → a mondat is (20.2):**
  - **Eddig:** csak a PHI volt átírható.
  - **Most:** „A sor mondata” mező, legfeljebb 160 karakter.
    - A riport minden lapján és a PDF-ben a rés mondata helyett ez áll.
    - A Mellékletben az átírás mellett: „A mondat: „…””.
    - Üresen a számolt mondat marad. A „Vissza az automatikusra” ezt is törli.
- **A rejtett társ-idézet a szerveren sem választható (31 · 31.6):**
  - **Eddig:** csak a felület nem kínálta.
  - **Most:** állításhoz és a terület, a fa bizonyítékául a szerver sem fogadja el.
- **Napló és jóváhagyók (20.5):**
  - A napló a tárgyat is megnevezi: „állítás · Nyíltság · „…””, „nyom · Nyíltság · „…””, a szöveg címe, a törölt állítás mondata. Az átírt mondat is ott áll.
  - Az állításoknál és a szövegeknél is látszik: „jóváhagyta: {név} · {dátum}”.
- **Felépítés (20.1, 20.3, 20.5):**
  - A bal oszlop végén az olvasat szövegei: „Állítások · n / m”, „Szövegek · n / m”, link a szakaszukra.
  - Az állítások fejezetenként, a riport sorrendjében.
  - A folyamat-sorról link visz a Folyamat-diagnózisra.
- **A jegy a kódhoz igazítva:** a jóváhagyott sor publikálás után is újranyitható, a javításhoz (21.4).
- **Migráció:** `diagnosis_rows.override_sentence`. Csak hozzáad.

## 1.84 · 064be46 · 2026-11-03

Olvasat (20 · 20.5): ha egy társ az olvasat alatt visszavonja a hozzájárulását.

- **Eddig:**
  - a napló általános okot írt („az automatikus érték változott”), nem a visszavonást;
  - a társ kézzel felvett, valamint a területhez vagy a fához választott nyomai bent maradtak;
  - a jóváhagyott sor jóváhagyva maradt, ha az automatikus értéke nem változott, akkor is, ha a bizonyítéka a társtól jött.
- **Most:**
  - **A társ minden nyoma kikerül:** az automatikusak, a kézzel felvett nyom az ő anyagából, és a területhez vagy a fához választott nyoma is. Az anyag nélkül, kézzel felvett nyomnak nincs gazdája, ez bent marad.
  - **A kézi nyom anyag-választója** a visszavont társ anyagait nem kínálja.
  - **A jóváhagyott sor visszaesik „vár” állapotba,** ha az automatikus értéke változik, vagy ha elveszít egy riportba kerülő nyomot. Az utóbbi az átírt és a kézzel pontozott sorra is áll.
  - **A napló okként a visszavonást írja:** „visszaesett „vár” állapotba, mert egy társ visszavonta a hozzájárulását”. Ha a szám változott, a régi és az új érték is ott áll.

## 1.83 · a8c58e2 · 2026-11-03

Diagnózis tartalma (18): a jegy hiányai pótolva.

- **Nézetváltó (18.5, 18.6):**
  - **Magánszemélynél** nincs nézetváltó és összevetés: a riport a saját sorait mutatja, ez az Egyén és a Szervezet is. Az összevetés lapja 404.
  - **Küszöb alatt** a Csapat gomb akkor is szürke és nem kattintható, ha épp az az alapnézet. Eddig ilyenkor aktívnak látszott.
- **Folyamatok „Mit nézünk ebben a rutinban” (18.2, R3·b):**
  - **Folyamat-soronként egy mondat**, AI-vázlatként az olvasat indulásakor, a többi szöveggel együtt (`olvasat-szovegek` v3). A modell megkapja a folyamat leírását és a rutinban mért értékeket.
  - **Az olvasatban** a szövegek között áll („Mit nézünk · Retró”, legfeljebb 160 karakter). Jóváhagyás kell hozzá, különben az ellenőrzőlista nem enged publikálni.
  - **A riport R3·b lapján** a mondat után az alkalmak állnak: „6 alkalom 04.02-ig: eredményes 3, részben 2, nem 1.” Ilyenkor a különálló alkalom-sor elmarad.
- **Nyomok (18.2, 18.3):**
  - **A sejtés sora** forrás szerint számol: „Kevés még a nyom: 2 felvétel, 1 jegyzet.” Eddig „2 bizonyíték” állt. Az állítások promptja (`diagnozis-allitasok` v2) már nem írja bele a mondatba, így nem ismétlődik.
  - **Naptár- és megélés-nyom** automatikusan is keletkezik a folyamat-soron:
    - a naptárból jött alkalmak száma és időszaka;
    - a V11·c megjegyzései, a kitöltő szerepével.
    - Az admin kivétele és kiemelése az újraszámolás után is megmarad. A visszavont hozzájárulású társ megjegyzése kikerül.
  - **Az olvasatban** a nyomnál link visz az alkalomra is, a folyamat alkalomlistáján kiemelve.
- **„+ Érték” (18.1):** a számolt diagnózisba a szerver sem enged új értéket felvenni („A számolt diagnózis értékei a szervezet értékszettjéből jönnek…”). Eddig ezt csak a nézet rejtette.
- **Migráció:** `evidence_traces.auto_key`. A számítás saját nyomainak kulcsa, csak hozzáad.

## 1.82 · b915d94 · 2026-11-03

Admin, *Publikálás* fül (21 · 21.1): a vezető nézetének előnézete a kezdőlapon (V12, snapshotnál V12·b) nyílik.

- **Eddig:** a bal oldali előnézet a riporttal (R0) kezdődött. A vezető kezdőlapja, amit a publikálás után elsőként lát, nem volt benne.
- **Most:**
  - **A kezdőlap az előnézet első lapja**, ugyanabból a nézetből, amit a vezető publikálás után lát:
    - a gyűrű a pontokkal;
    - a legnagyobb rés (snapshotnál a töréspont mondata);
    - a mélyítés (Belső működés, A márkád alapja);
    - a Riportok sora;
    - az Értékmérés-ajánló.
  - **Kattintható:** a rés, a mélyítés és a Riportok „Megnyitom” gombja a riport előnézetébe visz. A riport vissza-linkje a kezdőlapra hoz.
  - **Publikálás előtt** a dátum a mai nap („Teljes · publikálva 11.03.”).
  - **Ami nincs benne:**
    - a Képesség-kártya, mert az a mégis jóváhagyása után jelenik meg, ahogy a riport előnézetében is;
    - a Bölcsességtár-link;
    - a PDF.
    - A vezető korábbi riportjai gomb nélkül állnak.
  - **Az önálló diagnózis előnézete** változatlanul a riporttal kezdődik.

## 1.81 · a057bca · 2026-11-03

Profil (31 · 31.5, 23 · 23.4): a társ is megnyithatja a „Ki lát mit” lapot, a saját változatában.

- **Eddig:** a „Ki lát mit” csak a vezetőnek nyílt meg; a társnak a lap tiltott volt, és a Profilban sem volt rá link.
- **Most:**
  - **A Profil „Hozzájárulásaim” kártyáján** „Ki lát mit” link, a futás kezdetétől a lezárásig.
  - **A társ változata**, szereplőnként:
    - **Te:** látod a saját válaszaidat, a saját nézetedet és az Útravalót; nem látod a riportot.
    - **A vezető:** látja a válaszaidat összesítve, legalább 3 kitöltőnél. Az idézeteidet csak akkor látja (szereppel és dátummal, név nélkül), ha az admin bekapcsolta, és te hozzájárultál; a lap a hozzájárulásod szerint írja ki. Nem látja a nevedet és az egyéni válaszaidat.
    - **A mégis:** lát mindent, névvel; a publikálásig olvas, utána csak a vezető kérésére.
  - **A lap csak tájékoztat:** nincs rajta gomb, a vissza-link a Profilra visz, és jelzi, hogy a hozzájárulások a Profilban vonhatók vissza a publikálásig.

## 1.80 · 28632e9 · 2026-11-03

„Belépek a nevében” (14 · 14.6, 33 · 33.6): a lapokon végzett munka is a naplóba kerül, a gombok és az elhagyáskor mentett mezők is.

- **Eddig:** az ügyfél adatlapjának naplójában a „nevében” munkából csak az indítás, a befejezés és a sima űrlapküldések (például a hozzájárulás elfogadása) látszottak.
  - A lapokon belüli gombok (például egy saját érték kivétele) sosem kerültek a naplóba. A naplózás a Livewire-kérésnél a lap betöltésének módjával, a komponens lefutása előtt futott, ezért mindig kimaradt.
  - Az elhagyáskor mentett mezők sem: név a Profilban, A márkád alapja, a szervezet értékei, a megélés, a Képességek szövege, a folyamat-beszélgetés válaszai, a folyamat adatlapja (leírás, felelős, csapatok), a tükör kíváncsisági kérdései.
- **Most:**
  - **Gombnyomás:** a lap neve és a művelet, például „Diagnózis · saját értékek (remove)”.
  - **Mentett mező:** a lap neve és a mező, például „Profil (last_name)”.
  - **Egy kérés egy sor:** ha egy kérésben több minden történt, egy sorban állnak.
  - **Nem kerül a naplóba:** az olvasás, a Livewire saját hívásai és az időzített frissítések (például a diktálás állapota), a tiltott vagy hibára futott művelet, és az admin saját lapjai.

## 1.79 · 55e766b · 2026-11-03

Profil (14 · 14.3, 31 · 31.1, 31.7): aki elfelejtette a jelszavát, friss kóddal állíthat újat, és kóddal törölheti a fiókját.

- **Eddig:** a jelszavas fiók a Profilban csak a jelenlegi jelszóval cserélhetett jelszót, és csak azzal erősíthette meg a fióktörlést. Aki elfelejtette a jelszavát, kóddal belépett, de új jelszót nem tudott beállítani, pedig a jegy éppen ezt írja helyette.
- **Most:**
  - **Jelszó:** a jelenlegi jelszó alatt „Elfelejtetted? Kódot kérek helyette”. A kód e-mailben jön, és a jelenlegi jelszó helyére lép; utána ugyanúgy megy, mint eddig: új jelszó kétszer, a többi eszközön kiléptetünk, értesítő e-mail.
  - **Adataim törlése:** ugyanez a link a jelszó mező alatt, a kóddal is véglegesen törölhető a fiók.
  - **A megerősítő levél** a törlésnél már a törlésről szól: „A fiókod törléséhez ezt a kódot írd be:”. Eddig a jelszó nélküli fióknál is a jelszó beállítását írta.
  - **„Belépek a nevében”:** kódot továbbra sem lehet kérni.

## 1.78 · dd574ef · 2026-11-03

Saját értékek (24 · 24.1): az „Elmondom” után a tükör értékei visszajönnek a listába.

- **Eddig:** a V2 „Elmondom” gombja a tükörre vitt, a „Kész” után vissza a saját értékekre, de a felismert értékek nem kerültek a listába. Csak a „Honnan hozod?” → „Az Értéktükörből hozom” úton, vagy az „Új tükröd van · Átnézem” sorral jöttek át, és ez a sor csak akkor látszott, ha a lista már egyszer tükörből jött.
- **Most:**
  - **„Elmondom” → „Kész”:** a tükör felismert értékei a listára kerülnek, legfeljebb 5-ig, a „nem az enyém” jelölésűek nélkül, és a V2·b nyílik meg: „A tükröd elkészült: az értékei bekerültek a saját értékeid közé. Ami nem a tiéd, vedd ki.” Magánszemélynél a szervezet értékei is követik.
  - **Más tükör nem változtatja a listát** (24.5): a menüből vagy a „Hozzáteszel”-ből indított, a diagnózishoz kötött tükör a „Kész” után az Értéktárba visz, ahogy a diagnózis nélküli tükör. Eddig ezek is a saját értékekre dobtak, érték nélkül.
  - **A V2·c „Elmondom”-ja** is a listára tér vissza, nem az űrlapba.
  - **Ha közben** a diagnózis már nem fogad saját értéket (olvasat, publikálás), a lista nem változik.

## 1.77 · d574bca · 2026-11-03

Értéktükör (biztonsági javítás, 17 · 17.4): a nyilvános tükör nem köthető diagnózishoz.

- **Eddig:** a tükör lapja a diagnózis azonosítóját a címből (`?diagnozis=`) és a böngésző üzenetéből is átvette. A belépett felhasználónál ellenőriztük, hogy az övé-e a diagnózis, a nyilvános, belépés nélküli tükörnél nem. Egy látogató így a saját nyilvános tükrét bármely diagnózishoz hozzáköthette, és az a diagnózis részdiagnózisa lett volna.
- **Most:** diagnózishoz csak a belépve készített tükör kötődik, az ellenőrzött választás szerint. A nyilvános tükör sosem.

## 1.76 · 316696b · 2026-11-03

Publikálás (21 · 21.3, 24): a saját értékek listája a publikáláskor rögzül.

- **Eddig:** a diagnózis nem rögzítette, melyik volt a vezető és a társak saját értékeinek listája. Az Útravaló „A te értéked” sora, a T5 és a publikálás utáni, csak olvasható V2/T3 az élő listát olvasta. Ha valaki publikálás után módosította a saját értékeit (például az Értéktárban), a javítás és az újrapublikálás már az új listát vitte a riportba.
- **Most:**
  - **Az első publikáláskor** a vezető és minden társ listája verziót kap, és a diagnózis ezt őrzi.
  - **Ezt mutatja:** az Útravaló „A te értéked” sora, a társ T5 lapja és a csak olvasható saját értékek lépés (V2, T3).
  - **A javítás és az újrapublikálás** a rögzített listát használja (21.5: a zárolások érvényben maradnak).
  - **A publikálás előtti előnézet** továbbra is az élő listát mutatja.

## 1.75 · 8712806 · 2026-11-03

Riport és olvasat (31 · 31.6, 17 · 17.2, 25 · 25.2): a társ idézete csak akkor jelenik meg a vezetőnek, ha az A1 kapcsolója be van kapcsolva, és a társ hozzájárult.

- **Eddig:** a hozzájárulás és a kapcsoló csak a Képességeknél számított. Az értékriportban (R0/S1, Belső működés, fejezetek, mélyítő lapok, Melléklet, PDF) a társak idézetei akkor is megjelentek, ha a társ nem adott idézet-hozzájárulást, visszavonta, vagy ha az admin az A1-ben kikapcsolta a társak idézeteit.
- **Most:**
  - **A riport minden lapján** (a publikálás előnézetében és a fagyasztott riportban is) a társ idézete csak bekapcsolt kapcsolóval és élő idézet-hozzájárulással jelenik meg. A vezető és a külsős forrás idézetei változatlanok.
  - **Az olvasatban** az admin továbbra is lát minden nyomot, névvel. A vezető elől rejtett idézet szürkén áll, az okkal: „Nem jelenik meg a vezetőnek · nincs idézet-hozzájárulás”, vagy „· a társak idézetei ki vannak kapcsolva”.
    - Nem számít bele a „Bizonyíték · {n} nyom” számba.
    - Állításhoz és a területek, a fa bizonyítékául nem választható.
    - Az AI állítás-vázlata sem kapja meg.
  - **Kézzel felvett társ-nyom:** nincs hozzá felhasználó, ezért csak a kapcsoló számít.
- **Már publikált riportok:** a korábbi pillanatképek nem változnak. Ha kell, javítással (21.4) újra kiadhatók.

## 1.74 · a920bda · 2026-11-03

Saját értékek (24 · 24.4): a fiókhoz kötött nyilvános Értéktükör is beleszámít az állapotba.

- **Eddig:** ha a felhasználó a nyilvános tükrét kötötte a fiókjához, és onnan hozta a saját értékeit, a kártyán mindig „még nincs beépítve” és „az Értéktükörből · 0 helyzetedből 0” állt. Az Értéktárban (Tárak → Értéktár, 30) is így. A számláló csak a belépve készített tükröt nézte (teszt-forgatókönyv I-3).
- **Most:** a fiókhoz kötött nyilvános tükör is a felhasználó saját anyaga. Az állapot és a forrássor ezt is számolja, például „erősen jelen · az Értéktükörből · 1 helyzetedből 1”.
  - A még gazdátlan nyilvános tükör (24 órán belül, megerősítés nélkül) továbbra sem számít.

## 1.73 · 27b7a2c · 2026-11-03

Naptár (09 · 9.5): az időablak végén a feltöltött ICS fájl és a megszakadt kapcsolat is szétkötődik.

- **Eddig:** a napi frissítés (`sync:calendars`) csak az aktív, frissülő kapcsolatokat nézte (Google, Microsoft, iCal link). Az ICS fájl és a megszakadt kapcsolat sosem kötődött szét: a Profilban a publikálás után is „Naptár összekötve” állt, és az esemény-metaadat csak a 90 napos törléssel ment el.
- **Most:** a napi futás minden nem szétkötött kapcsolatot megnéz. Ha a diagnózis időablaka véget ért (lejárt a publikálás napja, vagy publikálták, lezárták), szétköt: a hozzáférés megszűnik, a metaadat azonnal törlődik, a folyamatok és az alkalmak megmaradnak.
  - **Frissítés továbbra is** csak az iCal linknél, a Google- és a Microsoft-naptárnál van, az ICS fájlnál nincs.
  - **Diagnózis nélkül betöltött naptár** (az admin bármelyik tag nevében, 11 · 11.6): nincs időablaka, a Profilban köthető szét.

## 1.72 · f4d5e9a · 2026-11-03

Belépés (14 · 14.2): a kódos és a linkes belépés is nullázza a hibás jelszavak számlálóját.

- **Eddig:** csak a helyes jelszó nullázta. Ha valaki 7-szer elrontotta a jelszavát, aztán kóddal lépett be, a következő 3 hibás jelszó után 15 percre szünetelt a jelszavas belépése.
- **Most:** bármely sikeres belépés nullázza: jelszó, kód, link, meghívós regisztráció, az Értéktükör megerősítése és a tükör lapján belépés.
  - **A futó szünet is megszűnik:** aki a 15 perces szünetben kóddal belép, utána rögtön használhatja a jelszavát.
  - **Jelszó nélküli címnél** ugyanígy: a kódos belépés törli a hibás próbák számát.
  - **„Belépek a nevében”:** nem számít belépésnek, nem nulláz.

## 1.71 · a3c6859 · 2026-11-03

Értékmérés az alkalmak anyagain (13 · 13.2): a motor tudja, melyik folyamatról szól az anyag, és a nem illeszkedő értékek sem vesznek el.

- **Folyamat-kontextus:**
  - **Eddig:** a motor egy alkalom anyagánál sem tudta, melyik folyamatról van szó.
  - **Most:** a detektálás és a pontozás megkapja a folyamat nevét, ritmusát és a szülő folyamatot, például: „Heti kör”, ritmusa: keddenként 9:00, a(z) „Vezetés” folyamat része.
    - Az illesztés nem kapja meg, ott csak a definíció és a példák számítanak.
    - Az Értéktükörnél nincs ilyen szakasz, a prompt szövege ugyanaz marad.
  - Új promptverziók: `ertektukor-detektalas` v3, `ertektukor-pontozas` v3.
- **Nem illeszkedő értékek (06 · 6.4):**
  - **Eddig:** egy alkalom anyagában az, ami semmihez nem illeszkedett, nyers detektálás maradt, érték nem lett belőle.
  - **Most:** „AI által detektált” érték lesz belőle, mint az Értéktükörnél. Ugyanez vonatkozik a besorolatlan és az *Egyéb* anyagokra.
    - A számolt Folyamat-diagnózis oldalán az *Egyéb detektált értékek* blokk a felhasznált alkalmak anyagaiból mutatja őket, az alkalom dátumával és a folyamattal.
- **Az érték saját neve:**
  - **Eddig:** ha a szervezet a saját szövegében leírta az érték nevét („Az Egyenesség nálunk…”), a név bekerült az illesztés promptjába.
  - **Most:** az érték saját neve, toldalékkal együtt, a promptban „ez az érték”. Így az illesztés a jelentés alapján dönt, a név alapján soha.
- **Egy érték, egy pont:** ha a pontozás válasza egy értéket kétszer pontoz, az első számít. Eddig mindkét sor bekerült, és a folyamat-diagnózis mindkettőt átlagolta.
- **Kikerült** a soha nem használt `occasion_analysis` AI-feladat. Az alkalom pontja továbbra is az anyagai pontjainak átlaga, a döntés az `mvp-terv.md`-ben van.

## 1.70 · 452baa4 · 2026-11-03

Folyamat-diagnózis (13): a számítás és az admin oldal a jegy szerint.

- **A folyamat pontja (13.3):**
  - **Eddig:** egy kézzel átírt értéksor nem mozdította a pontot.
  - **Most:** a pont az értéksorok átlaga, a kézzel átírt sor az átírt értékével számít.
- **Eredményesség (13.3):**
  - **Eddig:** a válaszokat számolta. Ha egy alkalomra hárman feleltek, az három darab volt, így a számok összege nem az alkalmak száma volt.
  - **Most:** egy alkalomnak egy eredményessége van, a válaszok többsége a „nem tudom” nélkül, holtversenyben „részben”.
    - A válasz nélküli alkalom külön szám: „6 alkalom · eredményes 3 · részben 2 · nem 0 · 1 válasz nélkül”.
    - Az alkalmak táblájában az alkalom eredménye alatt a válaszok bontása: „(Igen 2 · Nem 1)”.
- **Megélés (13.3):**
  - Csak ennek a diagnózisnak a válaszai számítanak, a felhasznált alkalmakról. Eddig a folyamat korábbi diagnózisainak válaszai is bekerültek.
  - A „kitöltő” az emberek száma. Eddig a válaszoké volt: egy társ három alkalommal „3 kitöltő” volt.
- **Jelzések a soron (04 · 4.5):** 3 alkalom alatt „Kevés adat (n alkalom)”, 1,5 feletti szórásnál „megosztott”. A szórás két tizedesre, a felirat „n = 2”.
- **Idézetek (13.5):** az értéksorok alatt a pontjuk mögötti idézetek, legfeljebb öt. Az alkalmak táblájában értékenként, a pont alatt.
- **Kimaradt alkalmak (13.5):**
  - **Eddig:** anyagonként jelent meg, így egy alkalom többször is. A „nincs anyag” ok soha nem jött.
  - **Most:** alkalmonként egyszer, a futás kezdetétől máig. Az okok: feldolgozási hiba, még feldolgozás alatt, visszavont hozzájárulás, nincs anyag.
- **Az összesítés leírása (04 · 4.5, 13.5):** a folyamat neve, az időszak és a számítás szövege a számításkor mentődik, így később is az eredeti olvasható.
- **Kézi átírás (13.5):** a sor és a pont átírása napló a diagnózison: ki, mikor, mi volt az automatikus érték, mire írta át és miért. A *Vissza az automatikusra* után a nyom megmarad.
- **Frissítés (13.4):**
  - **Visszavonás Draftba:** rögtön újraszámol, a közben jött anyagokkal együtt. Eddig csak a következő eseménynél.
  - **Sikertelen anyag:** ez is újraszámoltat, hogy a kimaradt alkalmak listája rögtön frissüljön.
  - **„N új alkalom a publikálás óta”:** a még nem használt alkalmakat számolja, amelyeknek a publikálás után jött feldolgozott anyaga. A naptárból előre felvett alkalom is ide tartozik. Egy felhasznált alkalom új anyaga nem számít.
- **Kézzel felvett Folyamat-diagnózis (13.1):**
  - **Eddig:**
    - a fő diagnózis alá kötve számoltnak látszott, a „+ Érték” eltűnt;
    - a számítás átvehette és felülírhatta;
    - a sorait bármely Értéktár-értékből kellett összerakni, pontja nem lehetett.
  - **Most:**
    - a sorai a szervezet értékei, a hatályos értékszett-verzióval;
    - a pont a sorok átlaga, kötelező indoklással átírható;
    - a számítás nem nyúl hozzá;
    - a folyamatválasztó csak a mért, felső szintű folyamatokat kínálja;
    - szintváltáskor a márka-sorok kikerülnek, illetve visszajönnek.
- **Számolt Folyamat-diagnózis (13.1):**
  - Az *Adatok* oldala nem nyílik meg: a szint, a folyamat, a név és az időszak a számításból jön.
  - Amíg nincs alkalom, a neve „{Folyamat} · még nincs alkalom”, a napja a diagnózis kezdőnapja (eddig a mai nap).
  - Ha a folyamat kikerül a fő diagnózisból, a számolt diagnózisa is törlődik. Eddig árván maradt.
  - A státuszváltás a saját naplójába is bekerül.
  - A fejlécben látszik a rögzített értékszett-verzió („Értékszett: v3”).
  - Az „Egy alkalomból” jelzés a fő diagnózis folyamatsorán is látszik.
- **Javítás:** a *Részdiagnózisok* fül és a *Diagnózisok* lista nem dob hibát, ha több folyamat-diagnózis van benne.

## 1.69 · c88e8db · 2026-11-03

A visszaaktivált tag a csapata diagnózisának társa lesz (02 · 2.5, 17 · 17.2).

- **Eddig:** aki a diagnózis indításakor inaktív volt, nem lett társ. Ha később visszaaktiválták:
  - az admin *Beállítás* lapja bepipált társként mutatta;
  - a kezdőlapja viszont ezt írta: „Jelenleg nincs olyan diagnózis, amelyben részt veszel.”;
  - a „Fut” alatt meghívót sem kapott;
  - csak a *Beállítás* lap „Mentem” gombja pótolta.
- **Most:** az aktiválás a csapatai minden diagnózisában társnak veszi fel, olvasatig, ugyanúgy, mint egy új csapattagot. Ha a diagnózis már fut, azonnal megkapja a társ-meghívót. Akit az admin kivett a társak közül, az kivéve marad.
- **Teendő a stagingen:** nincs. Az 1.48-as „Mentem” teendő az „Él csapat · Teljes · 2026.11.02.” diagnózisnál (ng+alma16) még nincs kész; ott a hiányzó társ-sort csak ez pótolja.

## 1.68 · c4e06db · 2026-11-03

„Belépek a nevében” (14 · 14.6): a felhasználó nevében dolgozó admin minden szövegmezőt diktálhat.

- **Eddig:** a nevében dolgozó adminnál a mikrofon és a fájlból olvasás sehol nem látszott.
- **Most:**
  - **Diktálható mezők** ügyféloldalon, a felhasználó nevében is:
    - a Beszélgetés négy kérdése (V6·c, 10 · 10.1);
    - a folyamatlista, a „Folyamatok szövegből” és az adatlap;
    - a szervezet értékei és a márkád alapja;
    - a Képességek helyzetei;
    - az alkalom megélésének jegyzete;
    - a Tárak → Folyamatok leírása;
    - a riport „Miben nem?” mezője (a visszajelzést beküldeni a nevében továbbra sem lehet).
  - **A felvétel az adminé**, mint az admin *Folyamatok* fülén. A felhasználó *Felvételeim* listáján nem látszik.
  - **Továbbra sem vehető fel a nevében** a mért saját hang: az Értéktükör felvétele és az „Egy helyzet” elmondva.

## 1.67 · b742bbb · 2026-11-03

Admin, *Szervezetek* lista: alapból az utolsó aktivitás szerint rendez, a legfrissebb elöl (02 · 2.2).

- **Eddig (1.66):** név szerint, A–Z.
- **Most:**
  - **Alapból:** a legutóbb aktív szervezet áll felül.
  - **„Még nem” sorok:** azok a szervezetek, ahol még senki nem dolgozott, mindig a lista végén vannak, a fordított irányban is.
  - A többi oszlop szerint ugyanúgy lehet rendezni, mint eddig.

## 1.66 · 6a96bc8 · 2026-11-03

Admin, *Szervezetek* lista: két új, rendezhető oszlop, a *Felvitel ideje* és az *Utolsó aktivitás* (02 · 2.2).

- **Eddig:** a listából nem látszott, mikor vitték fel a szervezetet, és használják-e még.
- **Most:**
  - **Felvitel ideje:** a szervezet létrehozásának napja (pl. „2026.10.14.”).
  - **Utolsó aktivitás:** mikor nyitotta meg a szervezetet, vagy mikor dolgozott benne utoljára egy tagja (pl. „2026.11.02. 16:45”).
    - Bármelyik oldala vagy művelete számít: belépés, kitöltés, feltöltés, Értéktükör. Pontossága 5 perc.
    - Az admin munkája nem számít, akkor sem, ha a tag nevében dolgozik.
    - Ha még nincs adat: „még nem”.
  - **Meglévő szervezetek:** a tagjaik utolsó belépésével indulnak. Ez közelítés: ha valaki több szervezetnek is tagja, a belépése mindegyiknél látszik.

## 1.65 · c0a71a2 · 2026-11-03

„Belépek a nevében” (14 · 14.6): a coral sávban felül a név, alatta a pillék, jobbra a Kilépés.

- **Eddig (1.61):** „{Név} nevében dolgozol”, mellette a pillék és a Kilépés, középre igazítva. Ha nem fért el, a sor bárhol tört.
- **Most:**
  - **Szöveg:** csak „{Név} nevében”. Ha a név hosszú, a vége levágódik.
  - **Pillék:** a név alatt, külön sorban. Ugyanazok, mint eddig: kitöltött a címke, körvonalas a csapat. A címke és a csapat pill egyforma magas.
  - **Kilépés:** jobbra igazítva. Telefonon (768px alatt) egy kerek X ikon, a „Kilépés” felirat tooltipként és képernyőolvasónak marad meg. Nagyobb képernyőn szövegként látszik.

## 1.64 · f32b510 · 2026-11-03

Admin, szervezet *Folyamatok* füle: az *Új folyamat* saját oldalra került, morzsával.

- **Eddig (1.60):** az *Új folyamat* panelként nyílt a cím alatt. Alatta ott maradt a lista, a Naptár és a javaslat.
- **Most:**
  - **Saját oldal a fül alatt:** a morzsa „Folyamatok › Új folyamat”, a Folyamatok fül világít. Az oldalon csak az űrlap van:
    - név;
    - ritmus;
    - szülő folyamat;
    - leírás.
  - **Mentés után** vissza a listára, az üzenettel: „{név} felkerült a listára.” A *Mégse* is a listára visz.
  - **A két betöltő** (naptár, szöveg) továbbra is panelként nyílik a lista fölött.

## 1.63 · 74471fd · 2026-11-03

Admin, szervezet *Csapatok* füle: a csapat űrlapja saját oldalra került, és a tagok felvétele keresővel megy (02 · 2.4).

- **Eddig:**
  - Az *Új csapat* és a szerkesztés a lista fölött nyitotta az űrlapot, alatta a csapatlistával. Morzsa nem volt.
  - A felhasználók jelölőnégyzetes listában álltak, mellettük egy második jelölőnégyzet a csapatvezetőnek.
  - A súgó azt írta: „Új felhasználót a csapat sorából hívhatsz meg.”
- **Most:**
  - **Saját oldal:** `/szervezetek/{szervezet}/csapatok/uj` és `…/csapatok/{csapat}/szerkesztes`. A fejlécben a *Csapatok* fül világít. A cím fölött a morzsa: „Csapatok › Él csapat”, illetve „Csapatok › Új csapat”. A lista nem látszik.
  - **A csapat tagjai** keretes listában állnak: név, e-mail, az inaktívnál jelvény, a *csapat vezető* kapcsoló és egy × az eltávolításhoz.
  - **Felhasználó hozzáadása:**
    - név vagy e-mail alapján keres a szervezet nem inaktív felhasználói között, a találatok a mező alatt nyílnak;
    - kattintásra vagy Enterre veszi fel az első találatot; a ↓ és ↑ a találatok között lép, az Esc bezárja.
  - **Mentés és Mégse** után vissza a Csapatok listára. A csapat neve és a sor *Szerkesztés* menüpontja az új oldalra visz.
  - A „csapat sorából hívhatsz meg” mondat kikerült a súgóból.

Admin, szervezet: „A márkád alapja” saját fület kapott, közvetlenül az *Értékek* után (08 · 8.5).

- **Eddig:**
  - Az *Értékek* fülön az értékek alatt állt a négy doboz (gyökér · törzs · korona · árnyék), egy közös mentés gombbal.
  - Értéket csak akkor lehetett menteni, ha a márka három mezője is ki volt töltve.
- **Most:**
  - **A fülsor:** *Adatok · Felhasználók · Csapatok · Értékek · **A márkád alapja** · Folyamatok · Diagnózisok*.
  - **Fülenként ment:**
    - az *Értékek* fül csak az értékeket validálja és menti, így márka nélkül is menthető;
    - *A márkád alapja* fül a három mezőt (mind kötelező), az értékekhez nem nyúl.
  - **A gyökér** a mentett értékeket sorolja fel, alatta link visz az *Értékek* fülre.
  - **Verziók:**
    - a két fül ugyanazt az értékszettet menti, ezért mindkettőn ugyanaz a verziólista látszik;
    - egy régi verzió csak olvasható nézetben nyílik meg, és mindig az adott fül részét mutatja.

## 1.61 · 57dece0 · 2026-11-03

„Belépek a nevében” (14 · 14.6): a coral sávban a címkék és a csapatok pillékként jelennek meg, így a sáv kisebb.

- **Eddig (1.56):** „Címkék: szervezet vezetője” és „Csapatok: Él csapat” szöveggel. Egy keskenyebb ablakban a sáv két sorba tört.
- **Most:**
  - **Címkék:** kitöltött pillék, pl. *szervezet vezetője*.
  - **Csapatok:** körvonalas pillék, ábécérendben. Ha a felhasználó vezeti a csapatot, a pillben ott áll: *Él csapat · **vezető***.
  - A „Címke” és „Csapat” szót a képernyőolvasó felolvassa, egérrel tooltipként látszik.
  - A sáv alacsonyabb, a pillék kisebb betűsek, a „Címkék:”/„Csapatok:” felirat nem foglal helyet. Ha nem fér el, továbbra is több sorba törik.

## 1.60 · 2859bc9 · 2026-11-03

Admin, szervezet *Folyamatok* füle: alapból csak a folyamatlista látszik. A felvétel és a betöltés gombra nyílik.

- **Eddig:**
  - Minden egyszerre látszott, a lista fölött a teljes naptárbetöltő kártya:
    - a tag választó és a jelölőnégyzet;
    - a link és a fájl egymás mellett.
  - A lista alatt állt a „Folyamatok szövegből” kártya, az Új folyamat űrlap és a javaslat.
- **Most:**
  - **A fejlécben két gomb van:**
    - *Új folyamat*;
    - *Betöltés*, ez egy lenyíló menü: *Naptár betöltése* és *Betöltés szövegből*.
  - **A kiválasztott űrlap panelként nyílik a cím alatt.** Egyszerre egy látszik, a × bezárja. A beírt szöveg bezáráskor megmarad, egy diktált szöveg is.
  - **A naptár betöltése** három fület kapott:
    - *iCal link*;
    - *ICS fájl*;
    - *Google vagy Outlook fiók*, ez még inaktív, „hamarosan” jelöléssel.
    A tag választó és a „… kérte” jelölőnégyzet mindkét aktív fülre vonatkozik.
  - **Bezárul a panel:**
    - sikeres naptárbetöltés után;
    - a szövegből felvett folyamatok hozzáadása után.
  - **Nyitva marad az Új folyamat**, hogy többet is fel lehessen venni egymás után. Minden felvételről üzenet szól.
  - **Az összekötött naptárak sorai** a lista alá kerültek, a javaslat fölé. A megszakadt naptár így betöltés nélkül is látszik.

## 1.59 · 4a320c4 · 2026-11-03

Képességek lépés (NM-12): egy szabad szöveg a kártyák helyett; a képességeket ebből a Képességtár alapján olvassuk ki.

- **Eddig (1.32):**
  - A lépésen értékkártyák voltak, a Megélés alapján javasolva: Teljesben 3, Snapshotban és társnál 1. Minden kártya egy értékhez kért egy helyzetet.
  - Az utolsó kártyát nem lehetett törölni: kiürült listánál a javasolt kártyák újra létrejöttek.
- **Most:**
  - **Egy szöveg kitöltőnként:** leírva, elmondva vagy feltöltve, legfeljebb 10 000 karakter. A kérdés: „Mi történt nálatok mostanában? Mesélj el egy-két friss helyzetet…”, alatta témajavaslatok (döntés, rutin, vita, terhelés, ügyfél).
  - **Nem vezetjük a választ:** a lépés nem nevez meg képességet, és az eredményt sem mutatja vissza (Részletes leírás 8.1, 8.8). A mérés a háttérben fut a teljes Képességtár ellen; az admin a diagnózis Képességek fülén látja, a kitöltő a jóváhagyott eredményt publikálás után.
  - **Limit:** 10 000 karakterig a diktálás nyers átirat marad. A limit fölött az AI tömörít, és a tömörített szöveg már feldolgozott forrás.
  - **Tovább:** legalább 40 karakter kell, vagy „Kihagyom”. A megváltozott szöveget újraméri, a kiürítettet a nyomaival együtt visszavonja.
  - **V10:** „Képességek · 2 kitöltő mesélt · ebből 1 társ”.
  - **Kikerült:** az értékkártyák, a javaslatok, a „Másik értékről mesélnék” és a „Még egy helyzet”, így a törlési hiba is.
- **Adatbázis:**
  - A `capability_stories` táblán felhasználónként egy sor (egyedi index), az érték-oszlopok törlődtek.
  - A régi kártyák tesztadatok voltak: az anyagaikkal együtt törlődnek, és az érintett diagnózisok képesség-sorai újraszámolódnak.

## 1.58 · 6e2a49e · 2026-11-03

Admin: minden oldal kitölti a szélességet; nagyon nagy monitoron az oldal legfeljebb 1920 px széles.

- **Eddig (1.25 óta):**
  - Minden oldal maga döntötte el a szélességét:
    - a listák kitöltöttek;
    - az űrlapok 768 px-esek voltak, pl. a szervezet *Adatok* füle;
    - az adatlapok 1024 px-esek;
    - a fődiagnózis fülei 1280 px-esek. A fülsor viszont kitöltött, így a tartalom alatta félbemaradt.
  - Széles monitoron emiatt fülről fülre ugrott a szélesség.
  - Nagy monitoron a listák a képernyő széléig nyúltak.
- **Most:**
  - **Minden oldal kitölt:** a táblázatok, a kártyák és a fődiagnózis fülei egy vonalban állnak a fejléccel.
  - **Űrlapok:** a fehér kártya kitölt, a mezők megtartják a szélességüket: 768 px, az érték- és a képesség-űrlap szakaszaiban 1024 px. A gombok így a mezők mellett maradnak, pl. a Slug mellett a „Szerkesztem”, és a mentés.
  - **A hosszabb szövegek** (leírások, bevezetők) továbbra is 768 px-ig tartanak, hogy olvashatók maradjanak.
  - **Nagyon nagy monitoron** a menü és a tartalom együtt legfeljebb 1920 px széles, középen, két oldalt sötétebb szürke sávval. 1920 px-es monitorig ebből nem látszik semmi.
  - Az ügyfélfelület nem változott.

## 1.57 · e6064d0 · 2026-11-03

Admin felhasználólisták: színes állapotjelzés, az Inaktív kiemelve; a címkék chipként.

- **Eddig:**
  - A Felvéve, az Aktív és az Inaktív jelzés szinte egyformán szürke volt. Az Inaktív volt a leghalványabb.
  - A Címkék oszlopban vesszővel elválasztott sima szöveg állt, a csapatvezetés „· csapat vezető” szövegként.
- **Most:**
  - **Állapot:** minden állapotjelzés előtt színes pötty áll.
    - Aktív: zöld.
    - Felvéve, Meghívva és Meghívás alatt: sárga.
    - Meghívó lejárt és Zárolva: korall.
    - **Inaktív:** sötét jelzés. A szervezet Felhasználók listáján az inaktív felhasználó sora is szürkébb.
    - Ugyanígy néz ki a szervezet Felhasználók fülén, a Felhasználók listán, a felhasználó adatlapján és az Admin felhasználók listán.
  - **Címkék:** minden címke külön keretes jelölés. A „szervezet vezetője” sötétebb kerettel és félkövéren áll.
  - **Csapatvezető:** a „csapat vezető” is ilyen jelölés a csapat neve mellett. Így látszik a szervezet Felhasználók fülén és a felhasználó adatlapján.

## 1.56 · 708792b · 2026-11-03

„Belépek a nevében” (14 · 14.6): a coral sáv a felhasználó címkéit és csapatait is mutatja.

- **Eddig:** a sávban csak „{Név} nevében dolgozol · Kilépés” állt. Hogy milyen szerepben van ott a felhasználó, az adminból kellett kikeresni.
- **Most:**
  - **Címkék:** a név után „Címkék: szervezet vezetője, munkatárs”, a felhasználó címkéi az aktuális szervezetben.
  - **Csapatok:** „Csapatok: Sales, Value Core Team (csapat vezető)”, ábécérendben. Ahol a felhasználó csapatvezető, ott ez is látszik.
  - Mindkettő az aktuális szervezetre vonatkozik. Ha nincs címke vagy csapat, az adott rész kimarad.
  - Telefonon a sáv több sorba törik.

## 1.55 · 286b88d · 2026-11-03

Admin: „Szervezetek › szervezet” a fejlécben, a morzsa a fültől az aktuális oldalig; az A1 vezetői előnézete megszűnt.

- **Eddig (1.53):**
  - A zöld fejlécben csak a szervezet neve állt.
  - A cím fölötti morzsa a *Szervezetek › szervezet* szinttől indult, az aktuális oldal nélkül.
  - A Diagnózis indítása (A1) jobb oldalán ott volt a „Amit a vezető lát az első belépéskor” előnézet.
- **Most:**
  - **Fejléc:** *Szervezetek › szervezet*. A *Szervezetek* link a szervezetlistára visz, a szűrőkkel együtt, ha onnan jöttél.
  - **Morzsa a cím fölött:**
    - Szervezeten belül a fültől indul, és az aktuális oldallal zárul, pl. *Diagnózisok › Diagnózis indítása* vagy *Diagnózisok › fődiagnózis › Részdiagnózisok › részdiagnózis*.
    - Az utolsó elem nem link.
    - A szervezet saját fülein nincs morzsa, csak „Vissza”, ha máshonnan nyitottad meg.
    - Mobilon továbbra is egy lépés látszik felfelé.
  - **A1:** a vezetői előnézet kikerült. Hogy mit lát a vezető, a „Belépek a nevében” funkcióval nézhető meg. Az űrlap egy oszlopban áll.
  - **Meghívás oldal:** a lapcíme „Meghívás”, illetve „Felhasználó szerkesztése” lett, a szervezet neve helyett.

## 1.54 · added1e · 2026-11-03

Diagnózis kitöltése (V1·b, 23 · 23.3, 24 · 24.2): a Saját értékek lépés a mentett listától kész, nem kell hozzá a „Tovább”.

- **Eddig:**
  - A Saját értékek csak akkor kapott pipát, ha a lépés alján megnyomtad a „Tovább” gombot, mert az rögzítette a lista verzióját.
  - Egy érték felvétele vagy törlése csak a listát mentette. Ha ezután a lépéslistából mentél tovább, a lépés nyitva maradt.
  - A „Folytatom” ezért a Saját értékekre vitt vissza, akkor is, ha a többi lépést már kitöltötted.
- **Most:**
  - **Kész:** a lépés akkor kész, ha a mentett lista teljes: legalább 1 érték, névvel és jelentéssel; magánszemélynél 3–5 érték, mindkét véggel. Ha kiveszed az utolsó értéket, a lépés újra nyitott.
  - **„Folytatom”:** egy teljes lista után a következő hiányzó lépésre visz.
  - **„Tovább”:** továbbra is verziót rögzít a listáról.
  - **Magánszemély:** a saját értékei minden mentéskor a szervezet értékei is lesznek, így *A márkád alapja* a „Tovább” nélkül is a friss értékeket mutatja. A szervezet értékeinek verziója a „Tovább”-nál jön létre, mint eddig.

## 1.53 · 0264b63 · 2026-11-03

Admin: a szervezet fejléce a szervezet minden oldalán megmarad, a morzsa a fülsor alá, a cím fölé került.

- **Eddig (1.51):**
  - A szervezet neve és fülei csak a hat fülön látszottak.
  - Egy meghívásnál, egy folyamat alkalmainál, egy diagnózison vagy a Diagnózis indításán eltűntek, csak a morzsa maradt.
  - A morzsa a fejléc felső sorában állt.
- **Most:**
  - **Fejléc:** szervezeten belül minden oldalon zöld, a szervezet nevével és füleivel. Az a fül világít, amelyik alá az oldal tartozik:
    - meghívás, felhasználó szerkesztése: *Felhasználók*;
    - folyamat alkalmai, a szervezet besorolatlan anyaga: *Folyamatok*;
    - diagnózis, részdiagnózis, Diagnózis indítása: *Diagnózisok*.
  - **Morzsa:** a fülsor alatt, az oldal címe fölött áll, pl. *Szervezetek › szervezet › Diagnózisok*. A szervezet fülein is látszik: *Szervezetek › szervezet*. A „Vissza” és a szűrők megtartása nem változott.
  - **Fődiagnózis:** a neve, a szakasza, az adatai és a fülei a morzsa alatt, a tartalom elején állnak, aláhúzott fülsorral.
  - **Szervezeten kívül:** a sötét fejléc a menücsoport nevét mutatja (pl. *Értéktár*), a morzsa itt is a cím fölött áll.

## 1.52 · 6b86c2a · 2026-11-02

Diagnózis indítása (A1, 17 · 17.1–17.2): a szervezet kontextusában, a név felül és automatikusan.

- **Eddig:**
  - Az A1 szürke fejlécű, szervezet nélküli oldal volt, akkor is, ha a szervezet *Diagnózisok* füléről nyitottad meg.
  - A Név az űrlap alján, üresen állt („Ha üresen hagyod: …”), és csak mentéskor kapta meg az automatikus nevet.
- **Most:**
  - **Fejléc:** az A1 a szervezet zöld fejlécével és a *Szervezetek › szervezet › Diagnózisok* morzsával nyílik. Ha az oldalon másik szervezetet választasz, az A1 annak a kontextusában nyílik újra.
  - **Név:** a Név az űrlap első mezője. Kitölti magát a csapatból (új csapatnál a beírt névből), a termékből és a kezdés napjából, pl. „Él csapat · Teljes · 2026.11.09.”, és követi az űrlapot.
    - Átírhatod. Ha átírtad, már nem változik; az „Automatikus név” gombbal vagy a mező kiürítésével visszakapod az automatikusat.
    - Ha nem írtad át, mentéskor a ténylegesen mentett csapatból és dátumból épül.
  - **Mégse:** a szervezet *Diagnózisok* fülére visz, ha szervezettel nyitottad meg.

## 1.51 · c47706b · 2026-11-02

Admin: a fejléc mutatja, hol vagy. Kattintható morzsa, és a diagnózisnak egy fülsora van.

- **Eddig:**
  - A fejlécben a „Szervezetek / szervezet neve” sima szöveg volt.
  - Egy diagnózison belül két fülsor állt egymás alatt (a szervezeté és a diagnózisé), és a szervezet neve háromszor szerepelt.
  - A bal menüben a diagnózisoldalakon a „Diagnózisok listája” világított, a fejléc közben a szervezetet mutatta.
  - A cím fölötti „Vissza” oda vitt, ahonnan az oldalt megnyitottad, és nem látszott, mi van az oldal fölött.
- **Most:**
  - **Morzsa:** a fejléc felső sorában ott vannak az oldal fölötti oldalak, mindegyik link. Például:
    - diagnózisnál: *Szervezetek › szervezet › Diagnózisok*;
    - részdiagnózisnál: *… › Diagnózisok › fődiagnózis › Részdiagnózisok*;
    - egy érték oldalán: *Értékek*.
    A menü saját listáinak nincs morzsájuk.
  - **Vissza:** csak akkor van „‹ Vissza” a morzsa előtt, ha máshonnan nyitottad meg az oldalt (pl. a Diagnózisok listája kertjéből vagy az ügyfél-adatlapról). Ha a morzsa egyik oldaláról jöttél, a morzsa visz vissza, a lista szűrőivel és lapjával együtt.
  - **Telefonon** egy lépés látszik: a Vissza, vagy ha az nincs, a közvetlenül fölötte lévő oldal.
  - **A fődiagnózis fülei** a zöld fejléc folytatásában vannak: a név, a szakasz, a csapat, a termék, a napok, a kapcsolattartó, alatta a fülek. A szervezet fülei itt nem jelennek meg; a szervezet a morzsában van. A cím fölötti „Vissza” link és a sárga sáv megszűnt.
  - **A szervezet neve és fülei** csak a szervezet hat fülén állnak a fejlécben. A folyamat alkalmainál, a felhasználó meghívásánál és a diagnózisoknál a morzsa vezet vissza.
  - **A bal menü** a morzsát követi: a diagnózis oldalain a „Szervezetek” világít. A „Diagnózisok listája” a listán, az új diagnózis űrlapjain és a feltöltésen.
  - **Szürke fejléc:** a menüből elérhető oldalakon nem ismétli az oldal címét.
  - **Fülek:** egy gomb után (pl. Publikálom, jóváhagyás az Olvasatban) is a megnyitott fül marad kiemelve. Ez a diagnózisnál és az érték, a képesség és a minta füleinél is így van.
  - A levél-allowlist figyelmeztetése a fejléc fölé került.

## 1.50 · ae838d8 · 2026-11-02

„Belépek a nevében” a még nem regisztrált felhasználónál is (14 · 14.6): az admin előre látja, mit fog látni a felhasználó a regisztráció után.

- **Eddig:** a menüpont szürke volt („A felhasználó még nem regisztrált.”), ha a felhasználó Felvéve vagy Meghívva állapotú volt. Ez a szervezet *Felhasználók* fülén, az *Admin › Felhasználók* listán és az adatlapon is így volt.
- **Most:** ilyenkor is működik. Az ügyféloldal új lapon nyílik a coral sávval, ugyanott, ahová a felhasználó a regisztráció után érkezik. Ez a vezetett vagy társként kitöltendő diagnózis, vagy a szervezet kezdőlapja.
  - Azokat a szervezeteket látja, ahová felvették vagy meghívták. A regisztrált felhasználónál továbbra is csak az aktív tagság nyit szervezetet: náluk a Felvéve/Meghívva tagság sora szürke marad („…a meghívó elküldésével azonnal aktív lesz”).
  - Ugyanazok a szabályok, mint a regisztrált felhasználónál: a jelszó, a jogi dokumentumok, a hozzájárulások, a fióktörlés és a naptár összekötése tiltott, minden módosítás naplózva.
  - Az ÁSZF-elfogadás lapja nem állja útját: a felhasználó a regisztrációs űrlapon fogadja el.
  - A felhasználó állapota nem változik. A listán „Felvéve”/„Meghívva” marad, az utolsó belépés „még nem”, a tagsága nem aktiválódik, a meghívó linkje érvényes marad.
  - A nem regisztrált felhasználó maga továbbra sem tud belépni: az ügyféloldal csak az admin „nevében” munkájában nyílik meg neki.

## 1.49 · d69e635 · 2026-10-29

„Vissza” gomb az admin részletoldalain: oda visz vissza, ahonnan az oldalt megnyitottad.

- **Eddig:** a listából megnyitott oldalakról nem lehetett visszalépni. Ilyen volt például a fődiagnózis *Részdiagnózisok* füléről megnyitott részdiagnózis. Csak az értéktükörnek, a folyamat-alkalmaknak és a felhasználói nézetnek volt „Vissza” linkje, és mindhárom fix helyre mutatott.
- **Most:** minden admin részletoldal és űrlap kap a cím fölé egy „Vissza” linket. Ide tartoznak a diagnózisok és a fődiagnózis fülei, a szervezet fülei, az ügyfél-adatlap, az anyag, az érték, a képesség és a minta oldala, valamint az új/szerkesztő és import űrlapok.
  - A link oda visz, ahonnan az oldalt megnyitottad, a lista szűrőivel és lapjával együtt. Ha egy diagnózist az ügyfél-adatlapról nyitsz meg, oda visz vissza; ha a szűrt Diagnózisok listáról, a szűrt listára.
  - A fülek között váltva is ugyanoda mutat. Ha egy innen megnyitott oldalról jössz vissza, nem cserélődik le. Egy új elem mentése után az új oldal oda mutat, ahonnan az űrlapot megnyitottad.
  - Ha az oldalt kívülről nyitod meg (könyvjelző, begépelt cím, levélben kapott link), az oldal saját listájára visz. Részdiagnózisnál ez a fődiagnózis *Részdiagnózisok* füle, önálló diagnózisnál a szervezet *Diagnózisok* füle.
  - A menüből elérhető listák, a Beérkező, a Profil, a Beállítások és a Rendszer oldalai nem kapnak „Vissza” linket.
- A nem fődiagnózis *Képességmérés* lapján a külön „Vissza a diagnózishoz” gomb helyére a cím fölötti link került.

## 1.48 · 01e9840 · 2026-10-28

Vezetőcserénél a régi vezető a diagnózis társa lesz (17 · 17.2, 17.7).

- **Eddig:** a lecserélt vezetőnek csak a lezárt vezetősora maradt meg, társ-sora nem lett. Az admin *Beállítás* lapja bepipált társként mutatta, a kezdőlapja viszont ezt írta: „Jelenleg nincs olyan diagnózis, amelyben részt veszel.” A „Fut” indulásakor meghívót sem kapott volna.
- **Most:** ha a régi vezető még a csapat tagja, a csere után társ lesz. Az admin a pipával ugyanúgy kiveheti, mint bármelyik társat. A kitöltése megmarad, a saját értékei és a megélése a társ-lépéseinél is ott vannak. Ha a diagnózis már fut, azonnal megkapja a társ-meghívót.
- **Teendő a stagingen a deploy után:** a régebbi cseréket a javítás nem pótolja. Az „Él csapat · Teljes · 2026.11.02.” diagnózist (ALma Kft, a lecserélt vezető ng+alma16) egyszer el kell menteni a *Beállítás* lapon („Mentem”). Ez a deploy előtt is működik.

## 1.47 · d00b513 · 2026-10-28

Jegyek az oldalon: az `exot/onsite-comment` 1.0.0-ról 1.1.0-ra frissült (`composer.lock`; a `^1.0` feltétel maradt).

- **E-mail értesítés új jegyről:** a fejlesztő szerepkörű résztvevő a widget menüjében kapcsolhatja be magának („E-mail új jegyről”). Alapból ki van kapcsolva.
  - A levél tartalma: összefoglaló (típus, prioritás, bejelentő, oldal, leírás) és egy link, ami az oldalon megnyitja a jegyet. Kép nincs benne.
  - A saját jegyéről senki nem kap levelet.
  - CLI-ből: `php artisan onsite-comment:participants --notify-on=<e-mail>` és `--notify-off=<e-mail>`.
- **A levél a projekt mailerén megy ki** (`MAIL_*`), ezért a `MEGIS_MAIL_ALLOWLIST` rá is vonatkozik. Ha a stagingen a lista nem üres, a fejlesztő címe (vagy pl. az `@exot.hu` domain) legyen rajta, különben a levél elvész.
- **Queue:** a küldés job, a stagingen a redis worker viszi (ugyanaz, mint a Trello pusht). Helyben a queue a stagingdel közös adatbázisban van, ezért a helyi `.env`-ben `ONSITE_COMMENT_NOTIFICATIONS_QUEUE_CONNECTION=sync` kell, ugyanúgy, mint a Trellónál. A `.env.example` ezt mutatja.
- **Migráció:** a csomag saját SQLite-jában új oszlop jön (`osc_participants.notify_new_tickets`). A `php artisan migrate` után magától lefut; a `megis_dev`-hez nem nyúl.
- **Teendő a stagingen a deploy után:** `php artisan onsite-comment:doctor`. Az új „E-mail értesítés” sor mutatja, hányan kérik a levelet, melyik mailer viszi, és ki a feladó.
- Nincs új kötelező env-kulcs. Opcionális: `ONSITE_COMMENT_MAIL_MAILER`, `ONSITE_COMMENT_NOTIFICATIONS` (`false`: kikapcsolva), `ONSITE_COMMENT_NOTIFICATIONS_QUEUE_CONNECTION` és `_QUEUE`.
- **Rollback:** 1.46 (a csomag 1.0.0-ra áll vissza). Az új oszlop megmarad, az 1.0.0 nem olvassa.

## 1.46 · 383e6cc · 2026-10-28

Jegyek az oldalon: az `exot/onsite-comment` 0.9.0-ról 1.0.0-ra frissült. A `composer.json`-ban innentől `^1.0` áll, ez minden 1.x kiadást elfogad, így a csomag következő frissítéseinél nem kell átírni.

- **Képek a jegyekhez:**
  - Az új jegy formjában és a jegy panelen képet lehet feltölteni fájlválasztóval, behúzással vagy beillesztéssel (Ctrl+V). PNG vagy JPG, jegyenként legfeljebb 20, képenként 6 MB.
  - A böngésző feltöltés előtt legfeljebb 1920 px szélesre kicsinyíti a képet, és a fotók helyadatait is eltávolítja.
  - A saját képét mindenki törölheti, a fejlesztő bármelyiket.
  - A képek a Trello-kártyára és a Markdown exportba is bekerülnek.
- **Konzolhibák:** a jegyre a sikertelen kérések (`fetch`/XHR 4xx/5xx, hálózati hiba) és a be nem töltött fájlok is felkerülnek, időponttal, oldallal és ismétlésszámmal. Az új jegy formjában egy jelölővel kikapcsolható.
- **Migráció:** a csomag saját SQLite-jában új tábla jön (`osc_attachments`). A `php artisan migrate` után magától lefut; a `megis_dev`-hez nem nyúl.
- **Teendő a stagingen a deploy után:** `php artisan onsite-comment:doctor`. A „Képfeltöltés” sora jelzi, ha a PHP feltöltési korlátja kisebb 6 MB-nál. Az nginx `client_max_body_size` értéke legyen legalább `8m`; az alapértelmezett 1 MB-nál nagyobb képre 413-as hibát ad.
- Nincs új kötelező env-kulcs. Opcionális: `ONSITE_COMMENT_ATTACHMENT_MAX_KB`, `ONSITE_COMMENT_ATTACHMENT_MAX_COUNT`.
- **Rollback:** 1.45 (a csomag 0.9.0-ra áll vissza). Az új tábla és a feltöltött képek megmaradnak, a 0.9.0 nem mutatja őket.

## 1.45 · 09ebc87 · 2026-10-28

Jegyek az oldalon: az `exot/onsite-comment` 0.7.0-ról 0.9.0-ra frissült. A `composer.json`-ban `^0.9` áll, mert 0.x verziónál a `^0.7` a 0.8-at már nem engedi.

- **Új jegy űrlap:** a Linkek mező alól kikerült a „Pl. specifikáció, Figma-terv, másik oldal. Csak http(s) link.” súgósor. Mobilon a képernyőkép csak kis bélyegképként látszik, a jegyre teljes méretben kerül.
- **Trello:** minden kártyára rákerül az „OnsiteComment” címke, így a boardon szűrhető, mi jött a widgetből. A státuszlisták angol nevet kapnak: To Do, In Progress, Testing, Done, Closed.
- **Teendő a stagingen a deploy után** (ha a Trello be van állítva): `php artisan onsite-comment:trello:setup --board=<board link>`. Átnevezi a meglévő magyar listákat, és létrehozza a címkét. Amíg nem fut, a szinkron a régi nevekkel is működik.
- Nincs új migráció és új kötelező env-kulcs.
- **Rollback:** 1.44 (a csomag 0.7.0-ra áll vissza). Ha a setup már lefutott, a listák angolul maradnak; kézzel kell visszanevezni őket.

## 1.44 · 9a93b28 · 2026-10-27

Az `update.sh` nem akad el a szerveren kézzel telepített dev csomagokon (a DestinationX-es javítás átvétele).

- **Dev csomagok a vendor-ban:** egy kézi `composer install` vagy `composer update` `--no-dev` nélkül a dev csomagokat is telepíti. Ha utána a `composer.lock` nem változott, a skript csak `dump-autoload --no-dev`-et futtatott: ez a dev csomagokat kihagyja az osztálytérképből, a Laravel viszont betöltené a providerüket, így a deploy `Class "Laravel\Boost\BoostServiceProvider" not found` hibával állt meg, és az oldal karbantartó módban maradt. Most ilyenkor `composer install --no-dev` fut, amely eltávolítja őket.
- **Helyben módosult `composer.json` / `composer.lock`:** a skript a karbantartó mód előtt megáll, és kiírja, hogyan állítható vissza a gitben lévő változat.

## 1.43 · 098f142 · 2026-10-27

Jegyek az oldalon: a tesztelők és a megrendelő a stagingen az oldal egy elemét kijelölve rögzíthetnek hibát, módosítási kérést vagy kérdést (`exot/onsite-comment` 0.7, a DestinationX-ben már fut).

- **Csak local és staging:** productionben a csomag semmit nem regisztrál (route, middleware, migráció, ütemezés). A tesztekben sem kapcsol be.
- **Bekapcsolás:** az admin menü alján, a verziószám alatt „Jegyek bekapcsolása az oldalon” link, az adminoknak és a szuperadminoknak. Meghívó nélkül bekapcsolja a widgetet, és visszavisz ugyanarra az oldalra. A tesztelők és a megrendelő személyes linket kapnak (`php artisan onsite-comment:invite`).
- **Adatok:** külön SQLite fájlban (`storage/onsite-comment/`), a `megis_dev`-hez nem nyúl. A jegykulcs `MEGIS-12` formájú.
- **Telepítés:** a csomag privát GitHub-repóból jön, a szerveren egy csak olvasó deploy key kell hozzá (docs/deploy.md, Telepítés). Az env-kulcsok az `.env.example`-ben vannak; helyben: docs/install.md.
- **Verzió:** az admin menü alján és a `/health`-ben a verzió 1.27-en maradt; most újra a changeloggal egyezik.

## 1.42 · b1b7888 · 2026-10-27

A szervezet értékeinél az admin és az ügyfél felülete ugyanazokkal a szabályokkal működik (08 · 8.1, 8.5).

- **Admin › Szervezet › Értékek:** a márkád alapja három szöveges eleme (Purpose, Értékajánlat, Impact) kötelező, ahogy az ügyfél V4 lapján. Eddig az admin üresen is elmenthette őket.
- **5 érték után:** a hozzáadó doboz nem tűnik el, hanem szürke lesz (választó, mező, gombok), alatta: „Legfeljebb 5 érték lehet.” Így működik az ügyfél V3 lapján és az admin *Értékek* fülén is. Ha egy értéket kivesznek, a doboz újra használható.

## 1.41 · bcb5b08 · 2026-10-27

A belépés három rése bezárult (14 · 14.2), és a Publikálás ellenőrzőlistája nem visz 403-ra (21 · 21.2).

- **„{X} meghívott…” a belépés lapján:** ha egy meglévő fiókot egy újabb szervezethez adnak, a „hozzáadtunk” levél linkje a belépésre visz. Ott a kísérősor: „{Meghívó} meghívott a(z) {Szervezet} felhasználójaként.” Ugyanígy működik a régi meghívó linkje, ha a fiók közben regisztrált. A link alá van írva és 14 napig él, a kísérősort kézzel írt címmel nem lehet előállítani.
- **„Újat kérek” a lejárt belépő linken:** a gomb Turnstile-t kér, és a kódkérés óránkénti keretébe számít (e-mail címenként és IP-nként 5). Eddig csak a 60 másodperces várakozás fogta, így óránként kb. 60 kód volt kérhető.
- **10 hibás jelszó:** a 15 perces szünet ismeretlen és jelszó nélküli címre is ugyanúgy jár (a számláló ilyenkor a cache-ben fut). A „Túl sok hibás jelszó…” üzenetből így nem derül ki, kinek van fiókja. Ismeretlen címnél is lefut a jelszó-hash, így a válaszidő sem árulkodik.
- **Publikálás › Ellenőrzőlista:** a küszöb-sor csak a kapcsolattartónál és a szuperadminnál link a Futás fülre. A többi adminnál link nélkül áll: „a Futás fülön a kapcsolattartó ({név}) vagy a szuperadmin írja felül”.

## 1.40 · 954a275 · 2026-10-27

Az *Admin › Felhasználók* listán sorműveletek vannak: belépés a nevében, inaktiválás és archiválás (33 · 33.2, 33.8). Ami valakinek nem érhető el, az szürke menüpont, ráállva az okával.

- **Sorműveletek:**
  - *Belépek a nevében:* minden adminnak. Szürke, ha a fiók inaktív, archivált, még nem regisztrált vagy admin fiók.
  - *Inaktiválom / Aktiválom:* minden adminnak, a fiók szintjén. Az inaktív fiók azonnal kijelentkezik, és nem tud belépni. A tagságai nem változnak.
  - *Archiválom:* csak szuperadminnak, adminnál szürke („Archiválni csak szuperadmin tud.”). Ez a fióktörlés (31.7), szuperadmin indítja: a fiók azonnal inaktív, a személyes adatok egy órán belül törlődnek (`megis:accounts:purge`), és ez nem vonható vissza. Piros „Archiválom” gombbal kér megerősítést.
  - Admin fióknál (admin, aki egy szervezetnek is tagja) mindhárom szürke: az *Admin felhasználók* között kezelhető.
  - A szerver is ellenőrzi a jogosultságot (`UserPolicy`: `deactivateClient`, `activateClient`, `archive`).
- **Adatlap:** a fejlécben ugyanez a *Műveletek* menü az inaktiválással és az archiválással. A „Belépek a nevében” gomb marad.
- **Állapot:** új „Archivált” állapot és szűrő. Ide tartozik az is, aki maga kérte a törlését. Archivált fiókot nem lehet aktiválni. Az „Inaktív” szűrő az archiváltakat nem mutatja.
- **Napló:** új bejegyzés a „Fiók inaktiválva” és a „Fiók aktiválva”, az adminnal, aki tette. Archiválásnál a „Fióktörlés kérve” sorban a szuperadmin áll.
- **E-mail:** archiváláskor a törlésről szóló levél azt írja, hogy a mégis adminisztrátora törölte a fiókot. Nem azt, hogy „Ha nem te kérted…”.

## 1.39 · 718c419 · 2026-10-27

Az Értéktár a Képességtárhoz hasonlóan felületről is betölthető: *Értéktár → Érték Import* (03 · 3.6). A betöltés csak szuperadminnal működik.

- **Érték Import:**
  - A mégis értéktáblázatát lehet feltölteni, xlsx-ben vagy csv-ben. Ugyanaz a betöltés fut, mint a `megis:values:import` parancsnál.
  - Az előnézet megmutatja, hány új, változott és változatlan érték van, értékenként a változott mezőkkel. Azt is mutatja, melyik érték lesz átnézett, melyik kategória új vagy frissül, és melyik oszlop nem jön be. Utána jön a „Betöltöm”.
  - Ha egy sor hibás, semmi nem kerül be: az előnézet felsorolja a hibás sorokat, és nincs „Betöltöm” gomb.
  - A verzió megjegyzésében a feltöltött fájl neve áll.
- **Jogosultság:** betölteni csak szuperadmin tud. Az admin is látja a menüpontot és az oldalt, de nála a fájlválasztó és a gomb szürke, „A betöltéshez szuperadmin jog kell.” felirattal, és a szerver is elutasítja a kérést.
- **Mintafájl:** az oldalról letölthető a `docs/ertektar-import-minta.xlsx` (három példaérték, a második munkalapon az oszlopok leírása). Minden admin letöltheti.
- **Korábbi betöltések:** ki, mikor, melyik fájlból, mennyi új, változott és változatlan érték lett, és hány új kategória. A parancssori betöltés is ide kerül, „rendszer” névvel.
- Az Értékek listán az „Érték Import” gomb a „+ Új érték” mellett áll.
- **Adatbázis:** `value_imports`.

## 1.38 · 168d4cf · 2026-10-27

Az ingyenes Értéktükör korlátai (06 · ET2): e-mail címenként napi 10 tükör, a beszéd legfeljebb 10 perc, a szöveg ehhez igazodik.

- **Napi limit:** a publikus Értéktükörből e-mail címenként naponta 10 tükör készülhet, éjfélkor nullázódik (`megis.mirror.daily_per_email`). Csak az elindult tükör számít. Felvételnél a feltöltés előtt ellenőrizzük, így a hosszú felvétel nem megy fel hiába. Az IP-címenkénti óránkénti 5 marad. A saját menüs tükröt nem korlátozza.
- **Felvétel:** a 10 perces korlát eddig is megvolt, de háttérbe tett fülön a számláló lelassult, és a felvétel túlfuthatott. Most az idő az órából számolódik, a felvétel így háttérben is 10 percnél áll meg (az „Egy helyzet” felvevőjében is).
- **Szöveg:** a leírt és a feltöltött fájlból kinyert szöveg legfeljebb 10 000 karakter, ami nagyjából 10 perc beszéd (`megis.mirror.text_max_characters`; eddig 20 000 volt, a fájlnak csak mérete volt). A fájl súgója kiírja a korlátot.

## 1.37 · 1bd9315 · 2026-10-27

Az ügyfél adatlapja (33) teljes: linkek a diagnózisokból, a Beérkezőből és a Futásról, szűrő, lapozott és olvasható napló, amely a szervezetével él. A menüben a futó diagnózis is látszik (15.4).

- **Menü (15.4):** a szervezet neve alatt futó diagnózisnál a termék és az időablak áll („Teljes · 03.02. – 04.18.”), utána a legutóbb publikált riport, ahogy eddig.
- **Linkek az adatlapra (33.1):** a felhasználó neve az adatlapjára visz. Ahol megjelenik:
  - a Futás lapon: a vezető, a társak, a naptár és a beszélgetések felhasználója;
  - a diagnózis adatlapján: a vezető, a felhasználói szintű diagnózis alanya és az anyag feltöltője;
  - a Diagnózisok listáján: a felhasználói szintű sor;
  - a Beérkezőben és az *Értékmérések › Beérkező*ben: a sor szövege alatt az a felhasználó, akiről a sor szól.
- **Adatlap:**
  - Szuperadmin nevét csak szuperadmin írhatja át, a „Szerkesztem” gomb a többieknek nem látszik.
  - Új e-mail címnél a „nem kézbesíthető” jelzés törlődik.
  - Az Értéktükör foglalásánál az időpont is látszik („időpontot foglalna · 2026.10.20. 14:05”).
- **Napló (33.6):**
  - 50 soronként lapoz, a legfrissebb elöl.
  - Minden sor mutatja a szervezetet. A részletek: a hozzájárulás fajtája és diagnózisa, a felvétel napja, a naptár forrása, a „nevében” befejezés oka.
  - A „nevében” módosítások a lap nevével állnak („Diagnózis · saját értékek (save)”) a Livewire-komponens technikai neve helyett.
- **Félbehagyott „nevében” munkamenet:** ha az admin Kilépés nélkül megy el, 6 óra után magától lezárul „félbehagyva” okkal, a vége az utolsó kérés ideje. Ütemezett feladat: `close:impersonations`, tízpercenként. A lezárt munkamenet böngészője nem dolgozhat tovább a felhasználó nevében, az admin belépésre kerül.
- **A napló őrzése (33.7):**
  - A szervezethez köthető sorok a szervezettel élnek, és vele törlődnek.
  - Fióktörléskor a megmaradó sorokból a diagnózis és a szervezet neve is kikerül.
  - A magánszemély fiókjával a szervezete is törlődik, és vele a teljes naplója.
- **Felhasználók lista (33.8):**
  - A kereső a teljes névre is talál, bármilyen sorrendben („Kovács Anna”, „Anna Kovács”).
  - Új szűrő: „Csak Értéktükör (diagnózis nélkül)”.
  - Törölt felhasználónál az e-mail helyén „–” áll, itt és a szervezet Felhasználók fülén.
- **Adatbázis:**
  - `audit_events.organization_id` (a szervezettel törlődik);
  - `impersonations.last_seen_at`.

## 1.36 · 698ea1a · 2026-10-27

A lépéslista a prototípus idővonala (V1, V1·b, T2), a Kezdőlapon az indulás napja, és az adminban látszik, mi viszi tovább a szakaszt.

- **Lépéslista (V1, V1·b, T2, V10 Onboarding, Kezdőlap):**
  - A szürke, számozott kártyák helyett idővonal: coral gyűrű ponttal az aktuális, zöld pipa a kész, szürke gyűrű a hátralévő lépés, köztük függőleges vonal. A perc jobbra, a „csak olvasható” a név alatt.
  - T2 és a társ Kezdőlapja: a „Hozzáteszel · amíg fut · egy-egy helyzet” az idővonal utolsó sora, nem külön kártya.
  - Az admin A1 előnézete („Amit a vezető lát az első belépéskor”) ugyanígy, sötét alapon.
- **A végén (V1, T2, Kezdőlap):** keretes doboz helyett egy vonal alatt: „A VÉGÉN · 12.14.”, a szaggatott, kérdőjeles „Belső működés” gyűrű, alatta „A legnagyobb rés”, a fejezetek és a Képességek. A társnál az „Útravaló · a te értékeid”. A Brand gyűrűje nincs benne (az MVP-ben nincs Brand).
- **Kezdőlap, ha már van induló diagnózis:**
  - „A vezető útja” alcíme: „… kb. 16 perc · indulás: 10.26.”, kezdőnap nélkül „indulás: egyeztetés alatt”.
  - „A csapat az induláskor (10.26.) kap meghívót.” A társnál: „… hamarosan meghív a(z) … diagnózisába. Indulás: 10.26.”
  - Ezt látja a szervezet vezetője akkor is, ha a diagnózist más vezeti és már meghívót kapott.
- **Admin, a diagnózis adatlapja:** az összegző kártya alján egy sor mondja meg, mi viszi tovább a szakaszt. Például: „{vezető} meghívót kapott (2026.10.27.), még nem lépett be. Amikor maga belép, a szakasz „Kitöltés” lesz (a nevében belépés nem számít).” Alatta: „A státusz a szakaszt követi, kézzel nem állítható: az olvasatig Draft, az olvasat indításával Jóváhagyásra vár, a publikálással Publikált.”
- **Admin, A1:**
  - „Mentem vázlatként” helyett „Mentem, meghívó nélkül”; utána: „Elmentettük. A vezető még nem kapott meghívót: az „Elküldöm a meghívót” küldi el.”
  - A mező neve „Indulás · a vezető határideje”. A súgó szerint magától nem indít és nem küld semmit.
- Nincs adatbázis-változás.

## 1.35 · 218174c · 2026-10-27

A kitöltés és a kezdőlapok fejlécei, gombjai és szövegei a prototípus szerint („1 · Belépés és kitöltés”: V1–V6, V10–V11, T1–T6).

- **Lépéslapok fejléce (V2–V9, T3–T4):**
  - A lépés szimbóluma a cím előtt: gyökér (V2, V3, V5), fa (V4), talaj (V6), spirál (V6·c), micélium (V9), gyűrűk (T4).
  - A lépés kérdése alcímként a fejlécben, nem a lap törzsében. Az élő számlálók („3 / 4 kész”, „9 / 9 megválaszolva”) a törzsben maradnak.
  - Az első lépés vissza-linkje „Diagnózis” (eddig „Mi vár rád”).
  - A Tovább a következő lépés nevét viseli („A szervezet értékei”, „A márkád alapja”, „A megélésed”); ahol a kezdőlapra visz, „Tovább” marad.
- **Saját értékek (V2, V2·b, V2·c; T3):** a három állapot saját címet kap (`?lap=honnan`, `?lap=uj`), így a fejléc is követi őket.
  - V2·b: vissza „Honnan”, alcím „Ha továbblépsz, ezek lesznek a saját értékeid.”
  - V2·c: cím „Érték hozzáadása”, alcím „Mit jelent számodra?”, vissza a listára.
  - A tükör dátuma a sor jobb szélén. „egy helyzet a hétről · 2 perc”; „az Értéktükörből · 3 helyzetedből 3-ban”. A „3 érték elég.” kikerült.
- **V1, T2:** a lépésszám betűvel („Hét lépés, és indul a diagnózis.”, „Két lépés most, egy amíg fut.”). A T2-n a Hozzáteszel a lépéssor folytatása, nem külön kártya.
- **V4:** a gyökér dobozán is van „Szerkesztem”, a szervezet értékeihez visz.
- **Folyamatok:**
  - V6·b: „soha” jelzés a két kizárt tételen; az „Ami továbbmegy” címke–érték párokban.
  - V6·d: a fő gomb „5 folyamat elfogadása”, elfogad és továbbvisz az összegzésre. A „Később folytatom” a V6-ra visz.
  - V6·e: a diagnózisban „Kész” gomb az összegzésre, és „A folyamat lapja” link a Tárak → Folyamatokba.
  - V6·f: a termék limitje a fejlécben; új „Folyamat” (vissza a listára) és „Később” (a kezdőlapra).
- **V10:**
  - Fejléc: gyűrűk, „Teljes · fut · 03.02. → 04.18.”, alatta „3. hét a 7-ből” (snapshotnál „8. nap a 14-ből”).
  - „Hol tartunk” mellett „3 / 7 hét”. Minden sor elején állapotjel: kész, most, később.
  - „Beszélgetések a mégisszel · 2 / 3 · következő: …”; „7 felvétel · 5 dokumentum · 1 átirat”, az elmondott helyzetek külön; „04.14. → 04.17.”.
  - Mélyítés: cím, „Belső működés” a publikálás napjával, és a Brand szaggatottan, „hamarosan”.
- **T5:**
  - Fejléc: gyűrűk, „{csapat} · Teljes · fut”, alatta „3. hét a 7-ből · publikálás: 04.18.”, és a hét-sáv. A V10 és a T5 ugyanúgy számolja a heteket.
  - A Helyzetek az „Amit eddig behoztál” alatt: „2 elmondva · 1 dokumentum · mindegyikhez a megélésed” (vagy „1 megélés hiányzik”), a darabszámmal.
  - „az elején · 03.05. · öt érték”, „a csapat öt értéke, definícióval”. A Coach helye szaggatottan, „hamarosan”.
- **Feltöltés (V11, V11·b, V11·c, T5·b):**
  - V11: cím „Feltöltés”, gyümölcs-szimbólum, „Nem kell eldöntened, hová tartozik.”, „Teljes · fut · 3. hét”. Az Értéktükör sora: „elmondod · 2 perc · legutóbb 03.04.”. Új szaggatott sor: „Megjelenés · kifelé · poszt, hírlevél, ajánlat”, „hamarosan”. A feltöltőmező: „Ide húzhatsz bármit”, „Fájl kiválasztása”. A naptár „Integráció” cím alatt, saját sorként. Folyamatban: „a rutin megvan · a megélés nyitva”.
  - V11·b: cím „Feltöltés”, alcím „Melyik rutinhoz kötődik?”, alatta a fájl neve vagy „elmondva · 0:42”. A rutinoknál ritmus · felelős · létszám. „Egyikhez sem · a mégis sorolja be”, a nem mért folyamatok a végén, új „Mégse” gomb.
  - V11·c: alcím „Hogyan élted meg ezt a helyzetet?”, alatta „Retró · 03.14. · jegyzet feltöltve”; a blokkok „Az értékek · ezen az alkalmon” és „A fa négy eleme”.
  - T5·b: címke „Helyzetek”, alcím „3 helyzet · 2 megéléssel”, pipa a megadott megélésnél, „03.18.”-as dátumok.
- **T1:** „{vezető} meghívott a(z) {csapat} diagnózisába. 8 perc.”
- **T6:** az „Ahogy az elején megélted…” az alcím, a dátum alatta; a sorokban a név és a mondat egyben („Együttműködés: a helyzeteidben 6 · 3 helyzetből”), „a csapat öt értékén túl”.
- **Nem került bele:** a V11·c megjegyzésénél az Elmondom alapértelmezése (JS-változás kellene hozzá); a 3. mérföldkő funkciói (V4·b, V2·c-javaslatok, V10·b, V1·c, T6-címkék, B1) külön jönnek.
- Nincs adatbázis-változás.

## 1.34 · b43746a · 2026-10-27

A belépés utáni címlap az út előnézetével, és visszaút a kitöltött lépésekhez (26 · 26.4, prototípus: „A vezető útja”, „A csapat hangja”, B2).

- **Címlap, amíg a diagnózis nem nyílt meg a usernek (új):**
  - Eddig csak „Szia …” és „amint elindul” állt rajta. Most az út is látszik, szürkén, nem kattinthatóan.
  - **A vezető útja:** a lépések percekkel, a „csak olvasható” jelzéssel, alatta „A végén”. Ezt látja a még draft diagnózis vezetője, és a szervezet vezetője, ha nincs szerepe egy diagnózisban.
  - Alatta **A csapat hangja · {csapat}:** a társak nevei és a társ útja: Meghívó → Mi vár rád → a lépései → Amíg fut, hozzáteszel → Útravaló. A „A csapat az induláskor kap meghívót.” sor zárja. Csak társakkal járó terméknél.
  - **A társnak** csak a saját útja: „{vezető} hamarosan meghív a(z) {csapat} diagnózisába.” (ha még nincs diagnózis: „Amikor a vezetőd elindítja a diagnózist, meghívót kapsz.”), a lépései, a Hozzáteszel és az Útravaló.
  - A draft továbbra is az adminé: a V1 a meghívó után nyílik, a társ T1-e az „Indul” után.
  - Az admin A1 előnézete és a címlap ugyanabból számolja a vezető lépéseit.
- **Belépés = logó:** a Kezdőlap ugyanazt a diagnózist nyitja, mint a belépés. A publikált diagnózis a belépéskor is megnyílik (vezetőnél V12, társnál T5 az Útravalóval), egyéni szervezetben is az Értéktükör előtt.
- **Visszaút a kitöltött lépésekhez:**
  - Ha a vezető diagnózisa már fut, vagy a társnak nincs több lépése, a kezdőlapról nyitott lépés vissza-nyila és a „Tovább” is a kezdőlapra visz („Diagnózis”, illetve „Kezdőlap”), nem a következő lépésre.
  - V10, Onboarding: a lenyitott lépéslista fölött egy sor mondja meg, meddig javíthatók a lépések, és hogy a szervezet értékei és a márkád alapja az induláskor rögzültek.
  - T5·b: a megadott megélés is újranyitható („megélés megvan”), kitöltve. A lapon ott a coral plusz.
  - V11·c: Beküldöm / Kihagyom után a kezdőlap jön (eddig a Hozzáteszek). A T5·b-ről nyitva oda vezet vissza.
  - V11: a coral plusz helyén coral ×, vissza a kezdőlapra.
- Nincs adatbázis-változás.

## 1.33 · 6e020a2 · 2026-10-26

Leírom · Elmondom · Feltöltöm: a hosszabb szöveges mezők fölött fülsor. A szöveg beírható, elmondható vagy fájlból tölthető.

- **Új közös mező (`x-form.long-text`):**
  - **Leírom:** a megszokott szövegmező, karakterszámlálóval.
  - **Elmondom:** felvétel, legfeljebb 3 perc; az átirat a szöveg végére kerül.
  - **Feltöltöm:** txt, md, docx vagy pdf, legfeljebb 10 MB; a fájl szövege a szöveg végére kerül. A fájlt nem tároljuk, csak beolvassuk.
  - Ha megjött az átirat vagy a fájl szövege, a mező magától visszavált a Leírom fülre, és a szöveg javítható.
- **Hol van:**
  - a folyamat adatlapján a leírás és a saját mérőszám leírása (a dupla „Leírás · opcionális” címke is eltűnt);
  - új folyamat a Tárak → Folyamatokban és a diagnózis folyamatlistáján;
  - „Folyamatok szövegből” (a vezetőnél és az adminnál is);
  - a Beszélgetés négy kérdése, a Képességek helyzetei, az alkalom jegyzete és a riport „Miben nem?” visszajelzése.
- **Rövid mezők:** az 500 karakteres márka- és szervezetiérték-mezőkön marad a mikrofon gomb, fülsor nincs.
- **Ami nem fér el:**
  - Ha az elmondott vagy feltöltött szöveg hosszabb, mint amennyit a mező enged, az AI a maradék helyre tömöríti. Ha már kevés hely maradt, a meglévő szöveggel együtt tömöríti.
  - A mező alatt egy sor szól erről, például: „A fájl szövege 8 400 karakter volt, nem fért el: az AI 1 790 karakterre tömörítette. Nézd át.”
  - Ha az AI nem válaszol, a szöveg a mező határán levágva kerül be, és ezt is jelezzük.
  - Új AI-feladat: *Szöveg tömörítése mezőhöz* (`text_condensing`, kis modell, `szoveg-tomorites` v1 prompt).
- **Értéktükör és Egy helyzet:** ugyanazok a feliratok, ugyanabban a sorrendben: Leírom · Elmondom · Feltöltöm (az Egy helyzetnél csak az első kettő). Alapból továbbra is az Elmondom van kiválasztva.

## 1.32 · 0066c17 · 2026-10-26

Képességmérés a vezető és a társ útjában: kitöltés, futás, kész (NM-12; 17 · 17.3, 23, 25, 26).

- **Képességek lépés (új):**
  - A vezetőnél a Megélés után, a Folyamatok előtt jön, 3 perc. A társnál a T4 után.
  - Csak akkor látszik, ha a képességmérés be van kapcsolva: globálisan (`CAPABILITY_MEASUREMENT`) és a terméknél is. A V1, az A1 előnézete, a lépésszámláló és a meghívók percei ehhez igazodnak.
  - A user nem pontoz, hanem friss helyzeteket mesél el az értékeihez, leírva vagy elmondva. A diktálás átirata a mezőbe kerül, javítható.
  - Kártyánként: az érték a saját szavaival, címkével (a szervezeté, a tiéd, a tiéd is) és egy kérdés:
    - próba: „Mikor került valamibe nemrég ez az érték?”;
    - elakadás: „Mikor kellett volna nemrég ez az érték, és nem úgy ment?”;
    - saját érték: „…és ki látta rajtad kívül?”.
  - **Javasolt kártyák:**
    - Teljes: a megélésben legjobb és legrosszabb szervezeti érték, meg egy saját érték;
    - Snapshot és társ: 1 kártya, a legrosszabbul megélt érték.
  - Másik érték választható, legfeljebb 5 kártya lehet. Egy helyzethez legalább 40 karakter kell.
  - A lépés „Kihagyom”-mal is kész. Az olvasatig javítható, utána csak olvasható.
- **Mérés:**
  - A beküldött helyzet új anyagtípus: *Képesség-helyzet*. A kérdés a mégis sora, a válasz a kitöltőé.
  - Értékmérés nem fut rajta, csak a képességmérés. A javított helyzetet újraméri, a törölt helyzet a nyomait is viszi.
  - Az AI tudja, hogy önbevallás, és hogy a kérdésből nem lehet nyom.
  - Egy ember helyzetei egy forrásnak számítanak (KO-02), a társé külön forrás.
- **Fut (V10):** új sor „Képességek · 3 helyzet elmondva · ebből 1 a társaktól”. Csak szám, válasz nem; az olvasatig a lépésre visz.
- **Kész:**
  - **V12:** Képesség-kártya, legfeljebb 3 erősség és 3 hiány (Snapshotban 1 + 1), konfidenciával, „Érettségi szint a második diagnózistól.”, és link a Képességtárra. A riport R0 és R1 kártyája is ezt mutatja, ha van adat; az R7 és a Bridge továbbra is NM-15.
  - **Tárak → Képességtár (M3, új):** „Jelen lehet · közepes · 4 nyom”. Lenyitva: mit jelent, „Ha megy, így néz ki”, akadály, és egy idézet. A saját helyzet idézete mindig látszik; társé csak bekapcsolt társ-idézetekkel és a társ hozzájárulásával, név nélkül.
  - Csak az admin által jóváhagyott „jelen lehet” és „hiányzik” sor jelenik meg. RC-kód és lépcső nincs. Csábító tétel kevés adattal nem kerül a hiányok közé.
  - Ki látja: aki a riportot. A menü Tárak csoportjában akkor jelenik meg, ha van mit mutatni.
- **Publikálás:** új tétel az ellenőrzőlistán, „Minden megmutatott képesség jóváhagyva”. A Képességek fülre visz, és csak akkor van ott, ha van ilyen sor.
- **V1 és V6:** a vég képén „Képességek · amire építhettek, és ami hiányzik”; az „Amit utána mérünk” blokkban „Képességek · folyamat- és emberoldal · állapot”.
- **Adatbázis:** új tábla, `capability_stories`.

## 1.31 · ba261de · 2026-10-26

A riport a prototípus szerint („2 · Riport”: R0–R9, RM, S1), a fő és az önálló diagnózisnál is (27, 28, 04 · 4.6).

- **Keret minden lapon:**
  - **Fejléc:** szimbólum, a lap címe, a kérdés, a meta-sor („Alany · Termék · 10.26.”); a mélyítő lapon a „diagnózis-nézet” jelvény.
  - **Fejezet-pöttyök** (R0–R8): link a meglévő lapokra, szaggatott pötty, ahol a lap hiányzik vagy hamarosan jön.
  - **Lábléc:** Coach, „2 / 8 · Értékek”, és egy gomb a következő oldalra. A márkád alapja után a zárólap jön, amíg az R6–R8 nincs kész.
- **Lapok:**
  - **R0:** két gyűrű jelmagyarázattal és 80%-os sávval, a lépcső jelölővel, a fejezetek hatszeletes mini-sávval.
  - **R1:** öt színes blokk.
  - **R1·b:** csoportonként minden belső mérőpont.
  - **R1·c:** táblák a csapat-oszlop kiemelésével.
  - **R2–R4:** sorok rés- vagy alkalom-alsorral, utánuk az állítások.
  - **R5:** a fa kilenc eleme körben, lenyíló elemenkénti sorok.
  - **R2·b–R5·b:** PHI, lépcső, megélés, definíció, bizonyíték.
  - **R9:** egy mondat, csendes összegzés, sárga javaslat-blokk a foglalással.
  - **RM:** táblázat és lenyíló listák.
  - **S1:** egy lapon, a „Snapshot · Külső” helyével.
- **Hamarosan:** mindenhol ott van a helyük, inaktívan, „hamarosan” felirattal. Ez a Brand gyűrű, a Brand csoport és a Brand riport; a Képesség; a Coach; a Bridge to Purpose; a Megosztás; a fa „kívül” oldala és további öt eleme.
- **Nézetváltó:** karcsú pill, bal oldalt az „összevetés” link. A visszajelzés vonallal válik el, kártya nélkül.
- Nincs adatbázis-változás.

## 1.30 · 9707836 · 2026-10-26

Az önálló diagnózis riportja a felhasználónál, és előnézete publikálás előtt (04 · 4.6, 06 · 6.5).

- **Riport a felhasználónál (új):**
  - A publikált önálló diagnózis (pl. Értéktükör, feltöltés, kézi vagy aggregált) a fő diagnózis riportjának nézeteivel jelenik meg: válasz, fejezetek a tételekkel és az idézetekkel, zárólap, Melléklet, PDF.
  - A menü *Riportok* blokkjában található.
  - Ki látja: felhasználói szinten csak az érintett; csapat szinten a csapat tagjai és a szervezet vezetői; szervezet és folyamat szinten a szervezet aktív tagjai.
  - Felhasználói szinten „te” a megszólítás („A te diagnózisod”, „5-nek látod, 2-t mutatsz.”).
  - Nincs benne összefoglaló, belső működés, összevetés, nézetváltó, állítás és visszajelzés. Az üres márkád alapja sorok kimaradnak.
- **A mégis javaslata:** új mező a diagnózis admin oldalán, md-szerkesztővel. Az új Alcím gomb mellett félkövér, dőlt, felsorolás és link is van benne. A felhasználó a zárólapon formázva látja. A fő diagnózis zárólapja és PDF-je is formázva mutatja a javaslatot.
- **Előnézet (új):** a diagnózis oldalán „Előnézet” gomb. Telefon vagy asztali keretben végigkattintható a felhasználó riportja publikálás előtt. Az oldal kiírja, ki látja majd, és ott a „Publikálom” gomb.
- Nincs adatbázis-változás.

## 1.29 · dfac402 · 2026-10-26

Folyamatok: leírás, és felvétel szövegből vagy beszédből (11).

- **Leírás:** minden folyamat kaphat opcionális leírást, legfeljebb 2000 karakterben.
  - Megadható a kézi hozzáadásnál (V6·d, Tárak → Folyamatok „+ Rutin”, admin), és az adatlapon (V6·e), ahol elhagyáskor mentődik.
  - A V6·d kártyán két sorig, az admin táblában a név alatt rövidítve látszik.
- **Felvétel szövegből vagy beszédből (új):** a V6·d-n és az admin *Folyamatok* fülén.
  - A szöveg begépelhető vagy diktálható. A diktálás átirata a mezőbe kerül.
  - „Feldolgozom”: az AI kigyűjti a folyamatokat névvel, leírással, ritmussal és szülővel. A szülő a szöveg egy másik folyamata vagy egy meglévő felső szintű folyamat lehet; legfeljebb két szint.
  - A már meglévő nevű folyamat nem jön újra, az alfolyamatai a meglévő alá kerülnek.
  - Előnézet: soronként szerkeszthető név, ritmus, szülő és leírás, a sor kivehető. A felvett folyamatok „Kézzel hozzáadva” jönnek létre.
  - Új AI-feladat: `process_parsing`, prompt: `folyamat-szovegbol` v1. A hívás a gombnyomásra fut, a válaszra várva.
- **Diktálás az adminban:** az admin felvétele az adminé (eddig a diktálás csak ügyféloldalon volt).
- **Adatbázis:** `processes.description`.

## 1.28 · 46056a3 · 2026-10-26

Értéktükör a prototípus szerint: ET4 elmélyülés, a teljes kép a fával, az e-mail a beküldés előtt (06, NM-06).

- **ET2:** a regisztráció első része a beküldés előtt jön. Kártya: „Hova küldjük a tükröd?”, e-mail mező és az ÁSZF meg az adatvédelmi szabályzat elfogadása (a 05-ös jegyben feltöltött hatályos verzióra linkel). Nélkülük a tükör nem küldhető be. A megerősítő levél a beküldéssel megy ki. Meglévő aktív fióknál nem megy levél: a felhasználó az ET5-ön lép be helyben.
- **ET3:** a megtartott értékek neve az ET4-re visz. Lent: az első érték neve és „A teljes kép”.
- **ET4 · elmélyülés (új):**
  - Értékenként egy lap, lapozással („Egyenesség · 1 / 3”).
  - A mégis Coach a kitöltő idézeteiből írja: mit jelent nálad (elfogadható: „Ez az”, vagy átírható: „Átírom”), miben látszik, mi az 1 és mi a 6. Alatta az idézetek, amikből épült.
  - Új AI-feladat: `mirror_deepening`, prompt: `ertektukor-elmelyules` v1. A mérés után külön jobban fut, tükrönként egy hívással; az ET3 nem vár rá.
  - Ha a Coach nem válaszol, az Értéktár szavai állnak a helyén. A hiba az Értékmérések alatt Feldolgozási hiba sort nyit, az „Újra” csak a Coachot indítja.
  - Kikapcsolható: `MIRROR_DEEPENING=false`.
  - Az elfogadott vagy átírt definíció és a két skálavég a saját értékek lépésébe (24 · V2) készen érkezik.
- **ET5 · teljes kép:** charcoal manifesztó-sáv, a fa kilenc eleme egy körön a saját értékek körül, a kíváncsiság-kérdések mellett az elemek jelei. A jelölés azonnal mentődik. **E-mail mező és időpontfoglalás nincs** (a foglalás kódja megmarad, egyelőre nem hívja semmi). Alul: „Nézd meg a leveled”, vagy belépés a meglévő fiókba.
- **A megerősítés után:** a felhasználó a tükre eredményére érkezik a fiókban, onnan az ET4 és az ET5 is elérhető. A megerősítés a feldolgozás vége előtt is jöhet; ilyenkor a diagnózis a feldolgozás végén épül meg. Magánszemélynél a belépés is a legutóbbi tükörre visz (eddig az Értéktárra).
- **Saját menü:** az ET4 itt is megvan. Az *Értéktükör* lapján új lista: „Korábbi tükreid”. Az ET5-ön nincs foglalás.
- **Meglévő fiók:** az ET2-n elfogadott dokumentumverziók a belépéskor a fiókhoz kerülnek.
- **Adatbázis:** `mirror_sessions.confirmation_sent_at`, `mirror_sessions.insight_status`, új tábla: `mirror_value_insights`. Az „awaiting_confirmation” státuszt új tükör már nem kapja.

## 1.27 · d81f3c9 · 2026-10-21

Képességrendszer, K2: képességmérés (NM-12).

- **Mikor fut:** az értékmérés után, automatikusan, minden diagnózis-anyagon, külön jobban. Ide tartozik a Teljes, a Snapshot, az admin-feltöltés és a bejelentkezett tükör. Nem fut a nyilvános tükrön, a diktáláson és a diagnózison kívüli folyamat-alkalmon. Kikapcsolható: globálisan, termékenként, és külön a fődiagnózison kívül.
- **Két AI-lépés:**
  - **A, nyomkeresés:** részenként, semleges kódú képességkatalógussal (K1…). Név, RC- és M-kód, esetnév (DXC, SZV…) és forráskód nem megy az AI-nak. Nyomonként: szó szerinti idézet, hely, szerep, szint (határfelülettel), irány, közvetlenség, nyers vagy feldolgozott, jelölések, E1–E9, alternatív olvasat, jelölt.
  - **B, mintaillesztés:** képességenként, a képesség mintáival (P1…) és a detektor-hibamintákkal mint tiltó szabályokkal (X1…). Minta nélküli képességnél értelmezés a definíció alapján, mindig alacsony.
  - A prompt a mégis Tesztpad-promptját (v0.3) követi.
- **Védelem:**
  - A kérdező mondata és a forrásban nem szereplő idézet kiesik.
  - A gép legfeljebb közepes konfidenciát ad. A hipotézis-minta találatát és az értelmezést ember hagyja jóvá (NY-26).
  - Az újrafuttatás megtartja, amiről admin döntött.
- **Állapot és konfidencia:** diagnózisonként, képesség × szint szerint, a Szabálykönyv szabályaival:
  - AL-01–04;
  - KO-02–07: független forrás, csak önkép, csábító tétel, szint és lefedettség, mikro szervezet, külső hang;
  - egyenetlenség.
  - A feldolgozott és a jelölt nyom csak megerősít. Az admin által beállított érték megmarad. Ha egy jóváhagyott sor automatikus értéke változik, újra jóváhagyásra vár.
- **E1–E9** diagnózisonként, a nyomokból: megvan / részben / nincs / nem tudjuk.
- **Admin:** a diagnózis új *Képességek* füle (fődiagnózisnál fül, sima diagnózisnál gomb). Itt lehet:
  - megerősíteni vagy elvetni a találatot, egyenként vagy képességenként;
  - kihagyni a nyomot;
  - jóváhagyni vagy átírni az állapotot indokkal (a „magas” csak itt adható);
  - akadályt megadni, E1–E9-et jóváhagyni;
  - látni a jelölteket, és újrafuttatni a mérést.
- **Mintatár-számlálók:** az elvetett javaslat téves riasztás. A számlálók névtelen naplóból jönnek, így ügyféltörlés után is megmaradnak. A minta-érettségbe a termék jóváhagyott ügyfelei is beszámítanak. Ha legalább 4 javaslatból legalább a felét elvetik, a minta Beérkező-sort kap felülvizsgálatra (NY-27).
- **Beérkező:** új sortípusok: *Képességek átnézése*, *Minta felülvizsgálata*, *Minta- vagy képesség-jelölt*. A képességmérés hibája saját sort kap, és az „Újra” csak ezt indítja újra, nem az egész anyagot.
- **Parancs:** `megis:capabilities:run {anyag} --dry` a Tesztpad-kalibrációhoz.
- **Nincs még benne:** riport és Bridge (NM-15), érettség a második diagnózistól. A mégisnek szóló nyitott kérdések a tervben vannak: kalibráció, NY-26 értelmezése, nyers vagy feldolgozott átirat, KO-06 adatai, anonimitás, adatkezelési tájékoztató.

## 1.26 · 9e19a31 · 2026-10-21

Képességrendszer, K1: Mintatár (NM-19).

- **Betöltés:** a *Frissítés a mégis tárából* a Képesség és a Képesség-részletek fül mellett a Minta és a Szabálykönyv fület is betölti, egy feltöltésben, ugyanazzal az előnézettel.
  - A Bizonyíték, a Kapcsolat, a Találat és az Esettár ügyféladat, soha nem jön be. A mintákhoz csak a Sheet által számolt darabszámok jönnek (jóváhagyott ügyfelek, javasolt találatok, téves riasztások, bizonyítékok), a képességekhez a megerősített találatok és a kapcsolt bizonyítékok száma. Ezek nem írnak verziót.
  - A régi kézi oszlopok („… (v0.3.2, kézi)”) kimaradnak. Az ideiglenes azonosító (pl. F33-M01) hiba, az ismeretlen képességkód figyelmeztetés.
  - Az illeszkedés lehet egy szó minden kapcsolt képességre, vagy soronként képességenként, megjegyzéssel.
- **Javítás:** az xlsx-beolvasó a képletcellák számított értékét adja, nem a képletet. A Sheet számlálói és a minta-érettség képletek.
- **Minta-érettség:** a Sheet képlete szerint számolva (hipotézis irodalomból vagy saját megfigyelésből / egy esetben láttuk / használt / elavult / elvetett). A valódi v0.4-es táron egyezik a Sheettel: 6 használt, 142 egy esetben látott, 24 + 26 hipotézis.
- **Admin:**
  - *Képességtár → Minták*: lista szűrőkkel (képesség, típus, altípus, érettség, szint, termék, érvényes) és csak olvasható adatlap verziókkal. A detektor-hibaminta jelzést kap: ügyfél soha nem látja.
  - *Képességtár → Szabálykönyv*: a 75 szabály területtel és státusszal.
  - A képesség adatlapján új *Minták* fül, altípus szerint. Minta nélkül: „a felismerés a definíció alapján értelmezés”.
- **Próba a valódi v0.4-es táron:** 75 képesség, 198 minta, 357 képesség–minta kapcsolat, 75 szabály, hiba nélkül. Egy figyelmeztetés: az M-012 illeszkedése „jelenlét (csapat)”, ez a Sheetben javítandó.

## 1.25 · 274f547 · 2026-10-21

UI-finomhangolás, 8. lépés: lezárás.

- **Akadálymentesség:** a képernyőkép-túra minden oldalt ellenőriz is (`UI_A11Y=1`). Mind a 45 fő oldal (ügyfél, riport, tükör, admin, megerősítő ablak, toast, lapozó) hiba nélkül megy át 390 és 1280 px-en.
- **Átlátszóság helyett tömör színek:**
  - A fejlécek alcíme és jegyzete, a V1-előnézet és az inaktív sorok halványítása tömör színű lett; a design system nem használ átlátszóságot.
  - Az ellenőrző az áttetsző szöveg mögött nem találta a hátteret a ragadós előnézetben.
- **A teljes terv kész (1.18–1.25):**
  1. alapok;
  2. visszajelzés;
  3. navigáció;
  4. tokenek;
  5. komponensek;
  6. ügyfélfelület;
  7. adminfelület;
  8. lezárás.

  Előtte–utána képek: 42 oldal, 390 és 1280 px.

## 1.24 · 06d0397 · 2026-10-21

UI-finomhangolás, 7. lépés: az admin képernyői az új komponenseken.

- **Egy művelet, egy kinézet:**
  - A mentés szén, a hozzáadás plusz ikont kap, a mégse mindenhol „Mégse” (három űrlapon „Vissza” volt).
  - A törlés, archiválás, inaktiválás és visszavonás törlés-tónusú, piros „Igen”-nel kér megerősítést; eddig a szerkesztéssel azonos menüpont vagy coral gomb volt.
  - Az emlékeztetés és a meghívás levél ikont kap; soronként egy meghívógomb (a tagoknál kettő volt).
- **Sorműveletek:**
  - A sor fő művelete (szerkesztés, emlékeztetés, megnyitás) gomb marad; a többi és a lezárás a „⋯” menüben van.
  - Négy különböző minta helyett egy.
- **Táblák:**
  - Az üres lista megmondja, mi hiányzik, és felajánlja az első hozzáadását; „Nincs találat.” csak keresésnél vagy szűrésnél áll.
  - A „Lezártak” üres listája is üzen; eddig csak a fejléc látszott.
  - Minden fejléccella rendezhető kinézetű, ahol rendezhető.
- **Oldalak:**
  - Egységes fejléc: vissza link, badge-ek, leírás, műveletek; a kézzel írt h1-ek megszűntek.
  - Űrlap 3xl, adatlap 5xl szélesség. Az Értéktár és a Képességtár szerkesztő és verziók füle azonos szélességű, nem ugrik.
  - A hosszú képesség-űrlap szakaszokra bomlik.
- **Űrlapok:**
  - Rádiócsoportok csempeként, fájlmezők pill-gombbal, a kis checkboxok a közös komponenssel.
  - A mező és gomb sorok a közös elrendezéssel; a 9 kézi igazítás megszűnt.
- **Olvasat:**
  - A három hasáb 1200 px-től; 1024 px-en a középső kb. 96 px széles volt.
  - Egy szakaszcím-méret; a kicsi aláhúzott műveletek gombok.
  - Az md-szerkesztő márkás: magyar tooltipek, látható gombok (B, I, felsorolás, link, előnézet); eddig az ikonok üresek voltak, és az állapotsoron „characters:” állt.
- **Futás és publikálás:**
  - Az „Olvasat indítása” és a „Publikálom” a lap fő gombja (szén, nagy).
  - A küszöb-figyelmeztetés és a jegyzetek értesítő dobozok.
- **Beérkező:** a besorolás, az emlékeztetés, az újrapróbálás és a megnyitás a sorban marad; a lezárás felirata és képernyőolvasós neve egyezik.
- **Menü:** nagyobb célterületek a csoportfejléceken és a menüpontokon.
- **Megerősítő ablak:** egyszerre egy „Igen” gomb van az oldalon; eddig a rejtett párja is ott volt.
- **Mozgás:** a menük, a toast és a dialógus csak rövid mozgással érkezik, áttűnés nélkül, így a szövegük az első pillanattól olvasható. A menü záráskor azonnal eltűnik.
- **Szövegek:** a gombok első személyű igék („Mentem”, „Szerkesztem”, „Törlöm”, „Inaktiválom”, „Archiválom”, „Elküldöm a meghívót”, „Belépek a nevében”…). A „+ ” előtagok helyett plusz ikon. A „→” jelek helyett ikon, képernyőolvasós felirattal.
- **Konvenció-teszt:** minden nézet minden szabályt teljesít; a kivétellisták kiürültek.
- **Teszt:** böngészős teszt a fő ügyfél- és admin-oldalakra: 390 px-en egyik sem szélesebb a képernyőnél.

## 1.23 · 82ce429 · 2026-10-21

UI-finomhangolás, 6. lépés: az ügyfél képernyői az új komponenseken.

- **Diagnózis-lépések:**
  - Lépésjelző sáv a fejlécben a „3 / 6” alatt.
  - A „Tovább” mindenhol ugyanaz: szén, nagy, nyíllal; mellette a „Mentve”. Eddig hét helyen coral, egy helyen szén volt.
  - Ha még nem lehet továbblépni, a gomb alatt ott az ok („Még 2 sorra kell válasz.”); eddig csak szürke volt.
  - A lépés kérdése címsor (h2), az alatta lévő blokkok h3-ak.
  - Hibás küldés után a fókusz az első hibás mezőre ugrik, akár a lap tetején van.
  - A megélés-skála elfér a telefonon: a hat pont egyenlő oszlopban, alattuk a „nem tudom”. Eddig 390 px-en átcsúszott.
  - A saját és a szervezeti érték törlése megerősítést kér; eddig egy „×” azonnal törölt.
  - Az alkalom-megélés figyelmeztet, ha beküldetlen válaszokkal hagynák el az oldalt. Autosave helyett: az adatmodellt nem érinti.
- **Egységes elemek:**
  - Kártyák, link-sorok (cím, alcím, chevron), értesítő dobozok, üres állapotok és lenyitható szakaszok chevronnal (eddig háromféle jelölés vagy semmi).
  - Szegmentált kapcsolók hét helyen (felvétel/leírás, riport-nézet, folyamatfajta, visszajelzés, belépési mód); eddig ötféle kinézet.
  - Választócsempék, fájlmezők, mező és gomb egy sorban.
  - Minden eltávolító gomb 44 px-es ikon-gomb; eddig 24 és 12 px.
- **Riport:**
  - A szakaszcímek kisebbek a fejléc címénél.
  - Egységes lapozó-lábléc: balra a hely vagy a vissza, jobbra a „Következő” gomb. Eddig négyféle volt.
  - A csapat-nézet tiltva is megmondja, miért (eddig csak egérrel olvasható súgóban).
  - A Markdown-szövegek formázva jelennek meg (felsorolás, címsor); eddig a stílus hiányzott.
  - A „›” és „→” jelek helyén ikonok vannak.
- **Értéktükör:**
  - Az ügyfélfelületen nincs dupla h1.
  - A gomb-másolatok helyén a közös gombok; a foglalás gombja a beleegyezésig valóban tiltott.
  - A feldolgozás szimbóluma pulzál, nem forog (a design system nem forgatja a szimbólumokat).
- **Belépés és regisztráció:**
  - A jelszavas belépés kapcsolója a „Belépek” elé került.
  - A kódmező csak számjegyet fogad; a beillesztett kódból kiszűri a szóközt.
  - Az újraküldés visszaszámlálója nem szól másodpercenként a képernyőolvasóban.
  - A „Másik e-mail” egyszer szerepel.
  - A regisztrációnál a jelszó megismétlése csak jelszó után jelenik meg, és a tiltott gomb alatt ott az oka.
  - Az új lapon nyíló linkek ezt kimondják.
- **Profil:**
  - A „Mentve” ugyanaz, mint a lépéseken.
  - A kódmezők hat számjegyesek.
  - A hozzájárulás visszavonása, a naptár lecsatolása és a hang törlése törlés-tónusú.
- **Folyamat-adatlap:** egy visszaút; a „Kész” és a „Vissza a listához” ugyanoda vitt.
- **Szövegek:**
  - A gombok első személyű igék: „Összekötöm a naptárat”, „Mentem a jelszót”, „Elküldöm”, „Emlékeztetem őket”, „Elkezdem a felvételt”, „Rutint adok hozzá”, „Megnyitom”, „Átnevezem”, „Kijelentkezem”.
  - A három jelentésű „Kész” helyett „Befejezem”, illetve „Leállítom”.
  - A dátumtartományok kötőjellel jelennek meg.
  - Az ügyfélnézetek saját nyelvi kulcsokat kaptak az admin kulcsok helyett; a „PHI” és a „PDF” fordítókulcsból jön.
  - Egy fő nézete egyes számban szól („látod”), nem „látjátok”.
- **Konvenció-teszt:** az ügyfél és a közös nézetek kivétel nélkül teljesítik a kártya- és ikonszabályt.

## 1.22 · 4530bdf · 2026-10-21

UI-finomhangolás, 5. lépés: a közös komponenskészlet. A képernyők a 6–7. lépésben állnak át rá.

- **Új komponensek** (`resources/views/components/ui`):

| Komponens | Mire való |
|---|---|
| `card` | Tónus, keret, belső térköz és elem szerint; ez lesz minden fehér doboz |
| `link-row` | Cím, alcím, chevron |
| `icon-button` | 44 px-es kör ikon-gomb, kötelező felirattal |
| `notice` | Info, siker, figyelmeztetés, hiba: egységes színek és képernyőolvasó-szerepek, opcionális cím és akció |
| `empty-state` | Szimbólum, mondat, az első elem hozzáadása |
| `dropdown`, `dropdown-item` | A menük (lásd lent) |
| `tabs` | Aláhúzott és „mappa” változat |
| `segmented`, `segment` | Egy választható a pillek közül |
| `section-header` | Egy méret minden szakaszcímnek |

- **Menük:**
  - Az admin sorműveletek és a két avatar-menü ugyanaz a `dropdown`.
  - Esc-re bezárul, és a fókusz visszaáll a gombra; bezárul kívülre kattintásra és görgetésre is. Rövid beúszással nyílik.
  - A sorműveletek gombja a „továbbiak” (⋯) ikon 44 px-en; eddig a hamburger-ikon volt 28 px-en.
  - Törlésre `danger` tónusú menüpont.
- **Űrlapok:**
  - Egy `field` stílus minden mezőn: a form-komponensek, az admin szűrők, a kereső és a listaszerkesztő eddig háromféle magasságú volt.
  - A kereső nagyító ikont kap. A textarea `maxlength` mellett karakterszámlálót mutat.
  - Új `radio-group` (választócsempék), `file` (pill-gombos fájlmező) és `inline` (mező és gomb egy sorban, a gomb a mezőhöz igazodik, nem a címkéhez).
- **Admin:**
  - Az oldalfejléc vissza linket, badge-eket és leírást is kaphat. A hét oldalon hatástalan `class="mb-0"` helyett `:spaced="false"`.
  - A rendezés jelei (▲▼↕) ikonok.
  - A listaszerkesztő fel/le/törlés gombjai 44 px-es ikon-gombok, a fogd-és-vidd fogó ikon („⋮⋮” helyett).
  - A szervezet és a főbb diagnózis fülsora az új `tabs`.
- **Markdown:** a `prose-megis` stílus (bekezdések, címek, márkás felsoroláspont, coral idézetvonal) a typography plugin nélkül.
- **Teszt:** az admin fiókmenü tesztje átméretezés után újratölt (időzítés).

## 1.21 · ee6ddcf · 2026-10-21

UI-finomhangolás, 4. lépés: a design tokenek lezárása.

- **Csak a márka értékei:**
  - A színek után a sarokívek, az árnyékok és a betűvastagságok is le vannak zárva a Tailwind témában.
  - Sarokív: kártya (20 px), mező (12 px, új `rounded-field`: mezők, menüpontok, betétpanelek), pill és kör.
  - Árnyék nincs.
  - Betűvastagság a Geologica négy vágása: 400, 500, 600, 800.
- **Cserék 46 nézetben:**
  - `rounded-lg`/`rounded-xl`/sima `rounded` → `rounded-field`, illetve pill.
  - `font-bold` → `font-extrabold`: a körbe írt számok és monogramok.
  - A felvevő kártyájának és a Kert csempéinek árnyéka kikerült. A Kert csempéje hoverre 3 px-t emelkedik (a design system szabálya).
- **Lapozó:**
  - Az admin listák lapozója márkás: kerek oldalgombok, az aktuális kitöltve, chevron ikonok, magyar összegzés („1–25, összesen 30”).
  - Eddig a Livewire gyári nézete nem létező színekre és árnyékra hivatkozott.
- **Build:**
  - A CSS már nem függ a lefordított nézetek gyorsítótárától: a `storage/framework/views` és a Laravel-lapozó `@source` sora kikerült.
  - A konvenció-teszt árnyék-, sarokív- és betűvastagság-szabálya kivétel nélkül teljesül.

## 1.20 · 4dc52cd · 2026-10-21

UI-finomhangolás, 3. lépés: navigáció és layoutok.

- **Ügyfél menü (mobil, tablet):**
  - A bezárt menü linkjei eddig Tabbal és képernyőolvasóval elérhetők voltak; most nem.
  - Nyitva a fókusz a menüben marad, a háttér nem görget. Esc-re bezárul, és a fókusz visszaáll a menü gombra.
- **Haza mindenhonnan:**
  - A logó a kezdőlapra visz, és a menü elején „Kezdőlap” pont van.
  - Az Értéktár, a Folyamatok és a Bölcsességtár „‹ Kezdőlap” vissza linket kap; eddig zsákutcák voltak.
- **Fejléc:**
  - A vissza link chevron ikont és 44 px-es célterületet kap.
  - Az avatar és a menü gomb köre marad 36 px, a kattintható terület 44 px.
  - A lépésszám („3 / 6”) nem tűnik el hosszú vissza-felirat mellett.
- **A „+” gomb:**
  - Ikon, árnyék nélkül, az iPhone alsó sávja fölött.
  - A hover nem cream-on-coral (kontraszt).
  - A nyitott menü háttere alá kerül.
  - Az oldal alja nem csúszik alá (T5).
- **Admin menü mobilon:** bezáró gomb, Esc, fókuszcsapda; bezárva nem érhető el. A fejléc gombjai 44 px-esek.
- **A főbb diagnózis hat füle (Áttekintés, Beállítás, Futás, Olvasat, Publikálás, Részdiagnózisok):**
  - Mindegyiken ugyanaz a fejléc: a cím és a szakasz-badge, az adatsáv, a fülek, azonos szélességben.
  - A fejléc mindig a szervezet zöldje, aktív „Diagnózisok” füllel. Eddig fülváltáskor zöld és szén között váltott, és ugrott a szélesség.
- **Admin táblázatok mobilon:** nem szélesítik ki az oldalt. A rendezés rejtett feliratai kilógtak a görgethető táblázatból; öt admin lista 566–897 px széles volt 390 px-en.
- **Hibaoldalak:**
  - Új „Tovább a fiókodba” link: a belépett ügyfelet a kezdőlapjára, mást a belépéshez viszi.
  - A 419 („Lejárt a munkamenet”) újratölti az előző oldalt.
- **Feliratok:** „Health” → „Állapot”.
- **Teszt:** böngészős tesztek a menükre (elérhetőség, fókusz, Esc) és a hazavezető linkekre.

## 1.19 · 2d4a6ce · 2026-10-21

UI-finomhangolás, 2. lépés: visszajelzés.

- **Megerősítés:**
  - A böngésző saját „OK / Mégse” ablaka helyett márkás dialógus kérdez mind a 39 helyen; a hívások nem változtak.
  - Az alapértelmezett gomb a „Mégse”; az Esc és a háttérre kattintás is nemet mond.
  - A `data-confirm-tone="danger"` piros „Igen”-t ad, a `data-confirm-label` megnevezi a gombot (pl. „Törlöm”).
- **Új megerősítések:**
  - Kérdez a kézi átírás visszaállítása (sor és összpontszám) és a „csapat-szám nélkül megy” visszavonása; eddig kérdés nélkül futottak.
  - Nem kérdez a szervezeti érték és a listaszerkesztő „×”-e, mert csak a mentetlen űrlapból vesz ki, és a „kevés adat” jelölés sem, mert visszanyitható.
- **Toast:**
  - A mentés, inaktiválás stb. visszajelzése alul jelenik meg (asztalon jobbra lent), nem a hosszú lap tetején, ahol a lap alján dolgozó felhasználó nem látta.
  - A siker 6 mp után eltűnik, amíg rá nem mutatnak; a hiba bezárásig marad. Ugyanaz az üzenet újra is megjelenik.
  - Livewire-ből: `$this->dispatch('toast', message: …, type: 'error')`.
  - A belépő oldalak a helyükön, az űrlap mellett mutatják az üzenetet.
- **Fióktörlés:** a „Véglegesen törlöm” gomb a törlés tónusát kapja; eddig ugyanolyan coral volt, mint a „Tovább”.
- **Teszt:**
  - Böngészős teszt a megerősítésre és a toastra.
  - A desktop-logó teszt az átméretezés után újratölt, mert időzítéstől függően még a mobil elrendezést számolta.

## 1.18 · dedc812 · 2026-10-21

UI-finomhangolás, 1. lépés: a megrendelő kérésére egységesebb, modernebb felület (terv: 9 lépés, ez az első kettő).

- **Linkek:** a szöveges linkek coral aláhúzást kapnak (a design system szabálya), hoverre halványabbat. Eddig a Tailwind alapstílusa levette az aláhúzást, így ~100 link nem különbözött a szövegtől. A gombnak, sornak, kártyának formázott linkek aláhúzás nélkül maradnak.
- **Gombok:**
  - Új `danger` tónus a törlés jellegű műveletekhez és új `ghost` tónus a harmadlagos szöveggombokhoz.
  - Ikon a felirat előtt vagy után (`icon`, `icon-right`).
  - Hoverre világosodnak, nem sötétednek (design system): a szén zöldre, a coral és a sárga a világos árnyalatára vált.
  - Legalább 40, illetve 44 px magasak, a mobilos érintéshez.
- **Töltési állapot:**
  - Amíg a Livewire a gomb kérését futtatja, a gomb halvány, nem kattintható, és pörgő jelet mutat.
  - A sima űrlapok (belépés, kijelentkezés) ugyanígy jelzik a küldést, és nem küldhetők el kétszer.
  - A letiltott link-gomb nem követhető.
- **Mozgás:** a design system időtartamai (120/200/420 ms); a „csökkentett mozgás” beállításnál nincs animáció.
- **Új ikonok:** chevron balra/fel/le, nyíl fel/le, továbbiak, fogd-és-vidd, rendezés, keresés, mikrofon, feltöltés. A meglévő ikonokból származtatva vagy azok stílusában rajzolva; ideiglenesek, a márkagazda jóváhagyására várnak.
- **EasyMDE:** az admin md-szerkesztőjének karakterszámlálója AA-kontrasztú.
- **Fejlesztői eszközök:**
  - Képernyőkép-túra 42 fő oldalról (390 és 1280 px, `--group=screenshots`).
  - Konvenció-teszt a nézetekre (`tests/Unit/ViewConventionsTest.php`): nincs árnyék, csak márka-sarokív és -betűvastagság, nincs Unicode-ikon, a fehér kártya `x-ui.card`. A kivétellista lépésenként fogy.
- **Verzió:** az 1.17 a configban 1.16 maradt; most 1.18.

## 1.17 · 8c43184 · 2026-10-20

Értéktükör: illesztés v3 (`ertektukor-illesztes` v3).

- **Illesztés, nem teljesülés:** az illesztés arról dönt, melyik értékről szól a szabad érték, nem arról, mennyire teljesül. A gyengén látszó vagy csak kimondott értékek is illeszkednek, a szintet a pontozás adja meg („2 · csak szavak”). A tesztszövegben az „Egészségtudatosság” háromból egyszer helyett háromból háromszor illeszkedett az Egészségre.
- **Több érték egy idézetben:** ha egy idézet több értéket mutat, mindegyik illeszkedik, a legmagasabb konfidenciát az kapja, amelyikről elsősorban szól. A v2 eddig egyre szorított.

## 1.16 · b5a24a8 · 2026-10-20

Az 1.15 staging-újratesztje után.

- **Beszélgetés-kinyerés:** a sorba állított job és a „Válasz és tovább” ugyanazt a választ egyszerre küldhette az AI-nak, így 2 válasz 4 hívásba került. A kinyerés most válaszonkénti zárral fut: a második hívó megvárja az elsőt, és már kinyertnek találja a választ.
- **Logó (A6):** asztali nézetben valóban egy logó; az 1.14-es `desktop:hidden` a logó rétegen kívüli `display` szabálya alatt nem hatott. Böngészős teszttel.
- **AI-egységárak:** a `megis:prices:sync` a LiteLLM árlistájából tölti az `ai_model_prices` táblát (naponta 03:45-kor és minden deploykor, `update.sh`); a `--backfill` beárazza az ár nélkül naplózott hívásokat. A `config/ai.php` ára továbbra is felülírja. A Rendszer → AI mutatja az utolsó frissítést. Új tábla: deploykor migráció kell.
- **Beérkező:** a menü és a kert számlálója azt számolja, amit a lista alapból mutat (a saját és gazdátlan szervezetek tételeit).
- **Tagok listája:** a „Belépés a nevében” mindig ott van az ügyfélfiókoknál; ha nem működhet, szürke, és a súgó megmondja, miért (deaktivált fiók, inaktív a szervezetben, még nem regisztrált, a tagság még nem aktív).
- **Admin menü:** új Szervezetek csoport (Szervezetek, Felhasználók: az eddigi Ügyfelek lista); a Termékek és az Admin felhasználók a Beállítások alá kerültek.

## 1.15 · 693987b · 2026-10-20

A staging-teszt után eldöntött kérdések.

- **Értéknév (K1):** ha a beírt név egy nem választható Értéktár-értéké (pl. egy másik szervezet még át nem nézett AI-értéke), a saját vagy szervezeti érték arra az értékre mutat, a felhasználó saját szövegeivel; abból az értékből semmi nem látszik. Eddig „Ilyen nevű érték már van az Értéktárban, de nem választható.” állt, kiút nélkül.
- **Legnagyobb rés küszöb alatt:** 3 kitöltő alatt a V12, az összefoglaló és a PDF nem nevez meg sort, a kártyán csak a szürke „Még N társ hangja kellett volna…” áll; egy sor sem kap „legnagyobb rés” jelet.
- **Mérőpont (A5):** a V10 futás közben a mérendő pontokat, olvasattól a pontozottakat számolja, mint a Kert és az R0.
- **V1:** a „Kezdjük” nézet marad, amíg a vezető maga nem végzett el egy lépést; az admin által kitöltött szervezeti értékek és márka egyedül nem váltják V1·b-re.
- **A1:** 3-nál kevesebb társnál jelzés a társaknál és az előnézetben: nem lesz csapat-átlag és rés. Indítani így is lehet.
- **Magánszemély V4:** egyes számú kérdések és példák („Mit mond rólad a fa?”, „Miért csinálod?”).
- Marad: a társ csak a rutinokat látja, amelyekben résztvevő (K2); az Útravaló kártyáinak számozása.

## 1.14 · ea800c1 · 2026-10-20

A staging-teszt (`docs/staging-teszt-2026-10-19.md`) javításai.

- **Blur-mentés (B1, S2):** Livewire 4-ben a `wire:model.blur` `.live` nélkül nem küld kérést, így a mezőből kilépéskor mentő hookok nem futottak. Üres márkával a V4 nem volt lezárható (minden magánszemély és minden előre kitöltött márka nélküli szervezetvezető elakadt), a Profil névmódosítása nem mentődött. `wire:model.live.blur` a V3, V4, V6·c és a Profil mezőin; böngészős teszttel.
- **Feltöltés (B2):** a `wire:submit="upload"` a Livewire saját `$wire.upload()`-ját hívta, a komponens metódusa sosem futott. Nem lehetett jogi dokumentumot, folyamat-alkalmat és V11-es fájlt feltölteni, a „Mégse” (`cancelUpload`) sem zárt. Új nevek: `storeVersion`, `closeUpload`, `storeOccasion`, `storeUpload`; arch-teszt tiltja a `$wire` feltöltő-neveit.
- **Küszöb (B3):** a küszöb alatt indított olvasat nem volt publikálható, mert a „Csapat-szám nélkül megy” döntés csak futás közben, a publikálás előtti héten látszott. A Futás fülön most futás és olvasat alatt is elérhető, ha a küszöb hiányzik; az „Olvasat indítása” küszöb alatt figyelmeztet.
- **Beszélgetés (S1):** a „Válasz és tovább” a még feldolgozás alatti válaszok folyamatait elhagyta. Most előbb kinyeri őket; ami a lezárás után érkezik, az is folyamat lesz; a már kinyert választ a job nem küldi újra az AI-nak.
- **Olvasat-szövegek (K5):** `olvasat-szovegek` v2: erősséget, gyengeséget, rést csak PHI-vel rendelkező sorról állít, a puszta megélésről legfeljebb „így látjátok”.
- **Mobil Értéktár (K4):** a kártya nem lóg ki telefonon; a pontszám és a „Részletek” a szöveg alá kerül.
- **Admin:** a státusztörténet a szakaszváltást mutatja („Vázlat → Meghívva”, A3); küszöb alatt a legnagyobb rés választójában nincs rés-szám (A4); azonos nevű szervezetek a választókban a címükkel (A7); az újrapublikálás kérdése nem ígér e-mailt (A9); a jóvá nem hagyott állítás az előnézetben „vázlat” (A10); az Adatok és Értékek fül `h1`-et kap, minden admin oldalra teszttel (A11); az A1 névsúgója alanyfüggő (K6).
- **Ügyféloldal:** egy logó asztali nézetben (A6); a V11 „Feldolgozás alatt · N” csak a nyitott tételeket listázza (A8).
- **Egyéb:** az admin belépés oldalain nincs `$persist` JS-hiba (A1); a `{material}` route-ok csak uuid-ot fogadnak, 500 helyett 404 (A2); a demó-seeder valódi hozzájárulás-szöveget ír, a tartalék „Demó ·” értékei a demó szervezetéi (A12); a tesztek AI- és PDF-beállítása független a helyi `.env`-től.

## 1.13 · 3852f47 · 2026-10-19

Értéktükör: az illesztés csendben üres választ kapott (Értéktükör teszt 1).

- **Gyökérok:** a Gemini a gondolkodási tokeneket is a `max_tokens`-be számolja. Az illesztés válasza a 4096-os plafonnál csonkolódott, a csonka JSON-t az SDK üres válaszként olvasta, a hívás mégis „sikeres” lett, így egyetlen detekció sem illeszkedett, és minden szabad név „AI által detektált” értékként került az Értéktárba.
- **AI-réteg:** a tokenlimitnél csonkolt vagy nem olvasható strukturált válasz sikertelen hívás, a job újrapróbálja, végül riaszt. A napló a finish reasont is mutatja. Ez minden AI-feladatra érvényes.
- **Tokenlimit:** az Értéktükör három lépése 16 384 tokenig mehet (eddig 4096). Ez plafon, a költség a ténylegesen generált tokeneken múlik.
- **Illesztés:** nincs csendes kilépés. Üres katalógusnál figyelmeztetés és riasztás jön, a tükör illesztés nélkül fut le. Ismeretlen detekciókódnál vagy értékkódnál figyelmeztetés jön az AI-hívás azonosítójával, és az is naplózva van, ha egy batchben semmi sem éri el a küszöböt.
- **Katalógus:** a felülvizsgálatlan „AI által detektált” értékek nem illesztési célpontok, különben egy szabad név a saját korábbi másolatára illeszkedne. Ha a szervezet az értékszettjébe vette, marad.
- **Detektálás:** `ertektukor-detektalas` v2. A névpéldák kimaradtak, mert a modell átvette őket. A gyengén látszó értékeket és azt is felveszi, amit a beszélő fontosnak mond, de a tettei mást mutatnak (1–2). A mások szavaiként idézett értékeket nem veszi fel.

## 1.12 · 69156e5 · 2026-10-19

Ügyféloldali fejléc és a vezető első belépése a prototípus szerint.

- **Menü mobilon:** 1200 px alatt a menü nem csúszott be (a `translate-x-full` felülírta a `translate-x-0`-t), így a menü és a Kijelentkezés elérhetetlen volt. Javítva, böngészős teszttel telefonméretben.
- **Fejléc:** a logó mellett a lapcímke („Első belépés”, „3 / 6”, „Diagnózis”, „Kezdőlap”), az avatár a user menüt nyitja (név, szervezet és pozíció, Profil, Kijelentkezés), a menüt egy külön kerek gomb. A fejlécben a cím előtt szimbólum és a cím alatt két sor is állhat.
- **V1, V1·b, T2:** a spirál, a „Mi vár rád”, a „6 lépés, és indul a diagnózis.” és a „kb. 13 perc · 03.02.-ig” sor a fejlécbe került; a lista alatt egymás mellett a „Kezdjük →” és a „Bővebben”. A társ „Kezdem” gombja után a lap újratöltődik, így a T2 a saját fejlécével nyílik.
- **Kezdőlap:** aki a szervezet egyik elindult diagnózisában sem vesz részt (pl. szervezeti vezető, amikor más vezeti a diagnózist), annak „Jelenleg nincs olyan diagnózis, amelyben részt veszel.” A „…amint elindul” szöveg csak akkor marad, ha még nem indult diagnózis, vagy a társ a meghívójára vár.

## 1.11 · 41fb0fe · 2026-10-19

PDF WeasyPrinttel is, Docker nélküli környezetekre (staging).

- **PDF-motor:** `LARAVEL_PDF_DRIVER=weasyprint` mellett a riport és az Útravaló PDF-je a szerver WeasyPrint-binárisával készül (`pontedilana/php-weasyprint`, `LARAVEL_PDF_WEASYPRINT_BINARY`). A Geologica fontot rendszerfontként kell telepíteni. Élesben a Gotenberg marad az alap.
- **Setup check:** a PDF-motor sora WeasyPrintnél lefuttatja a binárist (`--version`), és hibát jelez, ha nem fut. Más drivernél továbbra is csak figyelmeztet.
- **PDF-layout:** a fejléc és a lábléc WeasyPrintnél is teljes szélességű, a tartalom széléhez igazodik, a dátum és az oldalszám jobbra kerül, a magassága pedig egyezik a Gotenbergével. Mindkét motornál: a dobozok és a táblázatsorok nem törnek ketté, a címek nem maradnak egyedül az oldal alján.

## 1.10 · ca1ac9c · 2026-10-18

Az Értéktár a mégis 58 értékével (`docs/data/ÉRTÉKEK KITÖLTÖTT.xlsx`).

- **Értékkártya:** azonosító, angol név, definíció (magyar, angol), hamis pozitívok, átfedések más értékekkel, szakirodalom, szakirodalmi alátámasztottság, transzponálhatóság, SVS-index. A kategória Schwartz alapértéke angol névvel és felsőbb szinttel.
- **Betöltés:** a `megis:values:import` a mégis táblázatának fejléceit is ismeri, a listákat sortörésnél vagy „ · ”-nál bontja. Az értéket az azonosító, ennek hiányában a név alapján frissíti: változásnál új verzió megjegyzéssel, a parancs mezőnként kiírja a változást, a dry-run pontosan megmutatja. Csak a fájl oszlopai íródnak felül. Új minta: `docs/ertektar-import-minta.xlsx`.
- **Admin:** az új mezők szakaszokra bontott űrlapon; szűrés felsőbb szintre, alátámasztottságra és SVS-indexre; keresés angol névben és azonosítóban; a verzió-összevetés a minősítéseket címkével mutatja.
- **Ügyféloldal:** az Értéktárban a név alatt a definíció; a hamis pozitívok, a szakirodalom és a minősítések az adminé.
- **Értékmérés:** az illesztés és a pontozás a definíciót, a hamis pozitívokat és az átfedéseket is megkapja (`ertektukor-illesztes` v2, `ertektukor-pontozas` v2). Más értékek angol neve helyett a kódjuk megy, így az illesztés továbbra sem név alapján dönt.
- **Verziók:** a később felvett, üres mező nem számít változásnak, így a meglévő értékek nem kapnak üres új verziót.

## 1.00 · 8618d4d · 2026-10-15

M7 · Stabilizálás: az első éles kiadás jelöltje. Az élesítés feltételei a `docs/deploy.md` „Élesítés előtt (1.00)” listáján.

- **Akadálymentesség:** böngészős smoke teszt a riport teljes útjára (R0 → Melléklet, Bölcsességtár) és az admin lapjaira (olvasat, publikálás, Képességtár, Beérkező, diagnózisok, ügyfelek, szervezet fülei, tárak, beállítások), axe-ellenőrzéssel. Javítva: a korall szöveg kontrasztja világos háttéren (új `coral-ink` szín, 5,7:1) és sötét kártyán (`coral-light`), a másodlagos szürke szöveg (`grey-600`: #747474 → #666666), az olvasat md-szerkesztőjének címkéje és súgója.
- **Teljesítmény:** a hiányzó indexek a lekérdezett és kaszkádolt idegen kulcsokon (PostgreSQL nem indexeli őket magától); az N+1 lekérdezések éles környezeten kívül hibát dobnak, stagingen naplóba kerülnek. Javítva: a diagnózis indítása, a folyamatok elfogadása, a megnyitás, a soronkénti és blokkonkénti jóváhagyás, az olvasat naplója és a Beérkező napi átnézése.
- **Biztonság:** biztonsági fejlécek minden válaszon (nosniff, SAMEORIGIN keretezés, referrer- és engedély-szabály, élesben https-en HSTS); a markdown e-mailekben a nevek, idézetek és válaszok szövegként maradnak, nem lesz belőlük link. `composer audit` és `npm audit`: nincs ismert sérülékenység.
- **Demó:** `DemoDiagnosisSeeder` a staging-elfogadáshoz (Teljes, 1 vezető, 4 társ, folyamatok, anyagok).
- **Dokumentáció:** élesítési ellenőrzőlista, a demó és a Képességtár betöltése az `install.md`-ben.

## 0.70 · 06c64b1 · 2026-10-14

M6 · Olvasat, publikálás, riport (20, 27, 29, 21, 26.3, 28, 32, 30, 31, 33, 07).

- **Olvasat (20):** *Olvasat* fül három oszloppal (blokkok és sorok · a sor részletei · napló); jóváhagyás soronként és blokkonként; átírás kötelező indoklással; a területek és a fa kézi pontozása egész pontokkal; „nincs elég adat”; nyomok kizárása, kiemelése, kézi hozzáadása és másolása; állítások vázlat → jóváhagyott állapottal, a sor nyomaira építve; md szövegek EasyMDE-vel (160, a márkád olvasata 600 karakter); a legnagyobb rés jóváhagyása; haladás-sáv. Ha egy jóváhagyott sor automatikus értéke változik, a sor „vár” állapotba esik, a napló megmondja, miért.
- **Riport (27):** R0 válasz, R1 összefoglaló gyűrűvel, R1·b belső kép, R2–R5 fejezetek (értékek, folyamatok, területek, márkád alapja) tételekre mélyítve, összehasonlító nézet (R1·c), zárás, Melléklet; nézetváltó (Csapat · Szervezet · Egyén); a Folyamatok fejezet kimarad, ha nincs folyamat; Riportok a menüben. A riport a fagyasztott pillanatképből olvas, a vezető és a szervezet vezetői látják.
- **Útravaló (29):** a társ négy blokkja automatikusan, skálával, a küszöbök alatt (2 helyzet, 3 másik kitöltő) rejtve; PDF-ben is.
- **Publikálás (21):** *Publikálás* fül ellenőrzőlistával, előnézettel telefonon és asztalon (iframe, társ-választóval), publikálás → fagyasztott `report_snapshots`, e-mail csak az első publikáláskor; javítás „frissítve · dátum · ok” jelzéssel; visszavonás indoklással (Olvasat szakasz, Draft státusz).
- **Kezdőlap (26.3):** V12 és V12·b a riporttal, Értékmérés-teaser, Útravaló a társ kezdőlapján.
- **Visszajelzés, Melléklet, PDF (28):** fejezetenkénti visszajelzés diktálással → Beérkező sor „Beépítem” (az olvasatra visz) és „Válaszolok” (e-mail) gombbal; a riport és az Útravaló PDF-je a pillanatképből, Gotenberg-gel.
- **Bölcsességtár (32):** BT1–BT4 és BT6 md-fájlokból (`resources/content/hu/bolcsessegtar`), „Nálatok:” sor a saját riport számával; „Bővebben” linkek.
- **Értéktár, Profil, adatlap (30, 31, 33):** a szervezet értékei mellett a legutóbbi riport pontja és a korábbi definíció jelzése, „Hozzáadom a sajátjaimhoz”; Profil: a diagnózisod állapota, Rád vár (legfeljebb 3 sor), Emberek emlékeztetővel, Adataim törlése jelszóval vagy kóddal; óránkénti végleges törlés névtelen sírkővel, a publikált riport idézetek nélküli javításával; az ügyfél adatlapján diagnózisok, részdiagnózisok, hozzájárulások, törölt felhasználónál csak a napló.
- **Képességtár (07):** *Képességtár* menü (Képességek, Csoportok, Frissítés a mégis tárából); a 12 munkacsoport és az E1–E9 előfeltételek kezdő adatként; adatlap a 7.2 mezőivel, 1000 karakteres listaelemekkel, előfeltételekkel és képesség-függőséggel, csak olvasható részletekkel; verziók megjegyzéssel és összehasonlítással; archiválás; betöltés a Sheet xlsx-exportjából előnézettel (új · változott · változatlan, mezőnként), `[JAVASLAT]` jelöléssel, a „nincs még” és a többi üres érték állapotával, a „félretett” archiválva. Csak a Képesség és a Képesség-részletek fül jön be.
- **Verziók:** a verzió megjegyzést kaphat (mi változott és miért); az Értéktár és a Képességtár verziótörténete közös komponens.
- **Ütemezett feladat:** `purge:deleted-accounts` (óránként). Új setup-check sor: PDF-motor.
- **Új csomagok:** `spatie/laravel-pdf` (Gotenberg), `easymde` (npm, csak az olvasat lapján töltődik be).

## 0.60 · 1dbea23 · 2026-10-14

M5 · Futás (12, 13, 18, 19, 22, 26.1–26.2, 26.4).

- **Alkalmak (12):**
  - V11 Hozzáteszek: Értéktükör, „Egy helyzet” elmondva vagy leírva, feltöltés egy dobozban (hang, txt, md, docx, pdf), feldolgozás-lista állapotokkal, „Újra” és „Kiveszem”;
  - V11·b Hova tartozik: a jogosult mért folyamatok (társnak csak, amelyben résztvevő), a „nem mérjük” szaggatottan, a naptár legutóbbi alkalma előre kijelölve, dátum, felvétel-hozzájárulás (ki és mikor), „Egyikhez sem”;
  - V11·c A megélésed: soronként 1–6 vagy „nem tudom”, eredményesség, megjegyzés diktálással, „Beküldöm” vagy „Kihagyom”;
  - T5·b A helyzeteid: időrendben, „megélés hiányzik” linkkel, a saját hang törölhető;
  - admin: „Besorolásra vár” blokk a *Folyamatok* fülön, folyamatonkénti alkalom-lap az anyagokkal és a megélések számával, „+ Anyag”.
- **Folyamat-diagnózis (13):** Folyamat szintű részdiagnózis folyamatonként; alkalmanként egy pont az anyagok átlagából; n, szórás, minimum (Teljes 2, snapshot 1 „Egy alkalomból” jelzéssel), alfolyamat a szülőbe; megélés vezető és társak szerint; eredményesség-összesítés; kézi átírás kötelező indoklással, az automatikus érték mellette; alkalmak listája pontokkal és idézetekkel; összesítés-leírás; „N új alkalom a publikálás óta”.
- **Számítás (18):**
  - a fő diagnózis négy blokkja: értékek az összes anyagból, folyamatok a folyamat-diagnózisból, területek (Teljes) és a fa kézi pontozásra, megélés és rés;
  - gyűrű-%, lépcső és pont a kerekítetlen értékekből, „–” sorok nélkül; a legnagyobb rés; magánszemélynél és egy embernél az önkép és a helyzetek rése;
  - újraszámolás egyedi, késleltetett jobbal: feldolgozott anyag, megélés, visszavont hozzájárulás, indítás, vezetőcsere, kézi átírás;
  - küszöb (3 társ) és a „csapat-szám nélkül megy” döntés; nézetek adatai (Csapat · Egyén · Szervezet);
  - olvasat indulásakor AI-vázlat az állításokhoz (`diagnozis-allitasok` v1) és az olvasat szövegeihez (`olvasat-szovegek` v1), nevek nélkül; az admin munkája megmarad;
  - *Beállítások → Területek*.
- **Futás (19):** a fő diagnózis fejléce („23. nap / 47”, kapcsolattartó) és *Futás* füle a kapcsolattartónak és a szuperadminnak; mindig a szakasz füle nyílik; kert-nézet szakasz-oszlopokkal, coral kerettel és szűrőkkel, a lista váltóval; Futás lap: időablak, vezető, társak, folyamatok, anyagok, naptár; küszöb-sáv (Szólok · Várok 5 napot · Csapat-szám nélkül megy); emlékeztetők 48 órás korláttal; időablak-módosítás e-maillel; olvasat indítása; beszélgetések a mégissel.
- **Beérkező (22):** napi átnézés (meghívó 5 napja vagy lejárt, kitöltés a kezdés napjáig, küszöb, publikálás napja), automatikus lezárás, soronkénti gombok (besorolás, újra, emlékeztetem, új meghívó, → Futás), 8:00-s összefoglaló a kapcsolattartóknak, azonnali e-mail foglalásnál.
- **Kezdőlap (26):** V10 és V10·b hetekkel vagy napokkal, onboarding, társak „k / n kitöltötte” és vezetői emlékeztető, beszélgetések, „Amit hozzátesztek”, olvasat és riport dátuma; olvasat alatt csak olvasható; coral plusz a V10-en és a T5-ön; a kezdőlap a vezetett, majd a társ-diagnózist nyitja (26.4).
- **Ütemezett feladatok:** `inbox:scan` (07:30), `inbox:digest` (08:00).
- **Javítás:** a véletlenül verziókezelt `megis_dev` SQLite-fájl kikerült, és a `.gitignore`-ba került.

## 0.50 · 225e376 · 2026-10-14

M4 · Fő diagnózis indítása és kitöltés (17, 23, 24, 08 kliens, 11, 10, 09, 25, 31.5–31.6 részben).

- **Fő diagnózis (17):**
  - A1 élő előnézettel: szervezet, kapcsolattartó, alany (csapat, egy ember, magánszemély), csapat vagy új csapat, vezető vagy új vezető, társak kivehetően, időablak, idézet-kapcsoló;
  - a termék a kulcsa szerint adja a lépéseket (`config/diagnosis.php`), és indításkor a diagnózisra mentődik;
  - szakaszgép (Vázlat → Meghívva → Kitöltés → Fut → Olvasat → Publikálva, bárhonnan Lezárva) naplóval; a szakasz adja a státuszt, a részdiagnózisok követik;
  - részdiagnózisok: Értéktükör (6.2, több futó diagnózisnál kérdez), megélés, kézi és feltöltött diagnózis a „Fő diagnózis” mezővel; *Részdiagnózisok* fül;
  - vezetőcsere megerősítéssel, időablak és társak módosítása az olvasatig; aki futás közben a csapatba kerül, társ lesz;
  - szakasz oszlop és szűrő a Diagnózisok listán; *Diagnózisok* és *Folyamatok* fül a szervezeten.
- **Kitöltés kerete (23):** V1 és V1·b lépéslistával, percekkel és „A végén” képpel; lépésszámláló a fejlécben; „Mentve” visszajelzés; csak olvasható lépés; V9 „Indul a diagnózis”, a szervezet értékszett-verziójának rögzítésével.
- **Saját értékek (24):** V2 három úttal (Értéktükörből, Elmondom, hozzáadás vagy választás), V2·b kártyákkal és állapottal (erősen jelen · részben · még nincs beépítve), V2·c; „Felhasználó által felvett” Értéktár-eredet; verzió a lépés elhagyásakor; magánszemélynél a szervezet értékei is.
- **A szervezet értékei és a márkád alapja (08):** V3 3–5 értékkel és „a tiéd is” jelöléssel, V4 négy dobozzal, V5 megélés 1–6 vagy „nem tudom” skálával → Megélés részdiagnózis a rögzített verzióval.
- **Folyamatok (11, 10, 09):**
  - V6 belépő, V6·d detektált lista négy csoporttal (átnevezés nyommal, típusváltó, alfolyamat, elfogadás, kézi hozzáadás), V6·e adatlap (felelős, résztvevők, csapatok, saját mérőszám értékekkel), V6·f összegzés; Snapshot · Belsőben legfeljebb 2 mért folyamat;
  - beszélgetés négy kérdéssel, válaszonként AI-kivonattal, chipekkel és töréspont-jelölttel (`beszelgetes-kivonat` v1);
  - naptár: iCal link, ICS fájl, Google és Microsoft OAuth csak olvasási joggal, titkosított hozzáféréssel; szabályalapú mintakeresés és AI-névjavaslat nevek és e-mailek nélkül (`naptar-elnevezes` v1); összevonási javaslat a beszélgetés folyamataival; napi frissítés, 90 napos metaadat, szétkötés;
  - Tárak → Folyamatok; admin *Folyamatok* fül naptár-sorral, átnézendő blokkal és „a mégis javaslata” szöveggel.
- **Társ útja (25):** meghívó „Fut”-kor, T1 hozzájárulással (szövegváltozattal, naplóval), T2, T3, T4 a rögzített verzióból, T5 kezdőlap; Profil → Hozzájárulásaim és visszavonás a publikálásig (31.5, 31.6).
- **Diktálás:** a szöveges mezők mikrofonnal is kitölthetők (V3, V4, V6·c).
- **Belépés (14.4, 26.4):** a vezetett, majd a futó társ-diagnózis nyílik; a szervezet kezdőlapja a diagnózisokat listázza.
- **Ütemezett feladatok:** `sync:calendars`, `prune:calendar-metadata`. Új setup-check sor: Naptár-összekötés.
- **Új csomagok:** `sabre/vobject`, `laravel/socialite`, `socialiteproviders/microsoft`.

## 0.40 · 5d398e9 · 2026-10-14

M3 · Értékmérés-motor és Értéktükör (06, 12.7 előkészítés, 30 alap, 31.5 részben).

- **Értékmérés-motor (06 · 6.4):**
  - A: szabad detektálás értéklista nélkül, hosszú átiratnál darabolva;
  - B: illesztés az Értéktár név nélküli, csak jelentésből és példákból álló listájára;
  - C: pontozás „nincs adat” vagy 1–6, idézet-hivatkozással;
  - nyers detektálás minden eredménnyel és AI-hívással; a nem illeszkedő értékek „AI által detektált” értékként kerülnek az Értéktárba, a névszabályokkal;
  - promptok: `ertektukor-detektalas`, `ertektukor-illesztes`, `ertektukor-pontozas` (v1).
- **Nyilvános Értéktükör (06 · 6.1):**
  - ET1 nyitó a kezdőlapon;
  - ET2 böngészős felvétel számlálóval, telő körrel, biztató szövegekkel, csendnél támogató kérdéssel; szöveg vagy fájl is;
  - ET3 értékek idézetekkel és „nem az enyém”; ET5 teljes kép kíváncsiság-kérdésekkel;
  - fiók e-mail-megerősítéssel, magánszemély-szervezettel és a jogi elfogadások rögzítésével; meglévő fiók helyben belép jelszóval vagy kóddal;
  - „Időpontot foglalok” Beérkező-sorral; Turnstile, IP-korlát; a névtelen tükör 24 óráig él, utána csak névtelen statisztika marad.
- **Értéktükör a saját menüből (6.2):** a diagnózis az aktív szervezethez kerül.
- **Automatikus diagnózis (6.5):** Értéktükör típus, Automatikus, Jóváhagyásra vár; a sorokon idézetek, „Egyéb detektált értékek”, a forrás átirata és hangja az admin oldalán.
- **Admin feltöltés (6.3):** hang vagy leirat, beszélők felismerése és hozzárendelése, beszélőnként felhasználói diagnózis.
- **Hangfelvételek (6.6, 31.5):** privát tárhely, admin lejátszás, törlés a Profil Felvételeim blokkjából vagy az adminból; csak a hang törlődik.
- **Támogató kérdések (6.7)** rendezéssel és aktív/inaktív kapcsolóval.
- **Ügyféloldali Értéktár (30 alap):** a szervezet értékei a saját definíciójukkal; az Értéktár böngészője keresővel és kategóriaszűrővel.
- **Átírás:** `Transcriber` interfész a `laravel/ai`-ra építve; minta-átíró helyi munkához; `megis:transcription:compare` a 12.7 PoC-hoz.
- **Ütemezett feladat:** `prune:mirror-sessions` óránként. Új setup-check sor: Átírás.

## 0.30 · 8256e0e · 2026-10-14

M2 · Tárak, értékszett, AI-réteg, kézi diagnózisok (03, 08 adatmodell, 04, 16, 22 alap).

- Értéktár (03):
  - értékek listája keresővel (név, szinonimák), szűrőkkel, rendezéssel; kategóriák;
  - érték-űrlap a lista-szerkesztővel (húzás és nyilak), slug, kötelező 1 és 6;
  - verziók minden változással, csak olvasható régi verzió, két verzió összehasonlítása (hozzáadott, törölt, áthelyezett elemek, szöveg szószinten);
  - archiválás, visszaállítás, „Átnézve”, eredet-címkék (03 · 3.7);
  - `megis:values:import`: a kezdő értékek betöltése táblázatból.
- Diagnózisok (04):
  - típusok; lista; diagnózis szervezet, csapat vagy felhasználó szintre, dátummal vagy időszakkal;
  - értékek az Értéktárból a használt verzióval, vagy név szerint új „Diagnózisnál felvett” értékként; a márkád alapja négy sora;
  - mérőszám (1–6 vagy „–”), saját megélés (1–6 vagy „nem tudom”), példák, indoklás, rés;
  - státuszok (Draft → Jóváhagyásra vár → Publikált, visszavonás) naplóval;
  - aggregált adatok betöltése előnézettel, leírással, n-nel, szórással, figyelmeztetésekkel.
- A szervezet értékei (08): adatmodell és verziók; admin *Értékek* fül 3–5 értékkel és a márkád alapjával.
- AI-réteg (16): `AiGateway` feladatonkénti konfigurációval, verziózott promptokkal, `ai_calls` naplóval (pontos modell, tokenek, költség); AI-jobok 3 próbával; Rendszer → AI használat (CSV-vel), AI konfiguráció, Promptok; setup-check sor.
- Beérkező (22 alap): sorok deduplikálással, lezárással és automatikus lezárással; lista szűrőkkel, „Lezártak”, számláló a menüben.
- Fejlesztői adatbázis: AWS RDS (PostgreSQL 14).

## 0.20 · 8015e33 · 2026-10-14

M1 · Identitás, szervezetek, belépés, keret (01, 02, 05, 14, 15, 31 alap, 33 alap).

- Admin (01):
  - `megis:admin:create` és `megis:admin:unlock`;
  - belépés, zárolás 10 hiba után, riasztás a többi szuperadminnak, 6 órás inaktivitási korlát;
  - meghívás, jelszó-visszaállítás, inaktiválás; minden jelszócsere és inaktiválás kilépteti a többi munkamenetet;
  - Adminok lista, profil, Rendszer menü (szuperadmin) a Health lappal.
- Szervezetek (02):
  - termékek; szervezetek slug-gal, magánszemély-szabályokkal és létszám-limittel;
  - csapatok csapatvezetőkkel;
  - tagság címkékkel és pozícióval; „Felvéve” → „Meghívó küldése”; meglévő felhasználó értesítése;
  - a szervezet fülei (Adatok, Csapatok, Felhasználók); a többi fül a saját jegyével jön.
- Jogi dokumentumok (05): verziók hatályba lépéssel, „újra el kell fogadni” kapcsolóval, állandó URL-ek, setup-check sor.
- Ügyféloldal (14, 15, 31):
  - meghívó elfogadása (14 nap) a jogi dokumentumokkal;
  - belépés kóddal vagy linkkel (15 perc), jelszóval opcionálisan; rate limitek űrlaphibaként;
  - 30 napos gördülő munkamenet; újra-elfogadás kérése; kezdőlap-választás az utolsó szervezet szerint;
  - fejléc, menü, szervezetválasztó; PWA (manifest, service worker, offline lap);
  - Profil: név automatikus mentéssel, jelszó beállítása és cseréje.
- Belépés a felhasználó nevében (14.6): külön munkamenet, coral sáv, naplózott változtatások, tiltott jelszócsere és elfogadás.
- Ügyfelek (33 alap): lista, adatlap szervezetekkel, elfogadásokkal és naplóval.
- Minimális nyilvános kezdőlap jogi linkekkel a láblécben.
- Ütemezett feladat: lejárt tokenek takarítása (`prune:user-tokens`).

## 0.10 · 8015e33 · 2026-10-14 (az M1-gyel közös commit)

M0 · Alapozás.

- PHP 8.4, Livewire 4 (class-alapú komponensek, Alpine a saját bundle-ből), S3-flysystem.
- Magyar nyelv és budapesti idő alapból, magyar validációs és rendszerüzenetek.
- Design system: a mégis tokenjei a Tailwind témában. Saját hostolt Geologica. Ikonok, szimbólumok és logók SVG-ként.
- Public layout SEO- és Open Graph-tagekkel. Brandelt hibalapok (403, 404, 419, 429, 500, 503). Ideiglenes kezdőlap.
- Üzemeltetés:
  - log-csatornák (app, auth, ai, mail, queue) érzékenyadat-szűréssel;
  - hibariasztás e-mailben, 15 perces deduplikálással;
  - `GET /health` heartbeattel;
  - `php artisan megis:setup:check`.
- Staging-védelem (jelszó vagy IP), noindex nem éles környezetben, levél-allowlist, `robots.txt` és `sitemap.xml`.
- Turnstile-ellenőrzés és validációs szabály. A foglalt slugok listája.
- Dokumentáció: `install.md`, `deploy.md`, `cron.md`, `changelog.md`.
