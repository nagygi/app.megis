# 23 · Diagnózis – Mi vár rád, a kitöltés kerete, Ki lát mit

## Cél

A vezető útja az első belépéstől az „Indul a diagnózis” gombig: a lépéslista (V1), a lépések közötti keret, a folytatás (V1·b) és a zárólap (V9). A lépések tartalmát a saját jegyeik adják:

- saját értékek: 24;
- a szervezet értékei, a márkád alapja, a megélés: 08;
- képességek: [NM-12](../backlog_nem_MVP/NM-12-kepessegmeres.md) (1.32);
- folyamatok: 09–11.

**Ki használja:** a fő diagnózis vezetője (17). A társ útja: 25.

## Alfeladatok

### 23.1 Mi vár rád (V1)

- **Fejléc:** „Mi vár rád”, alatta: „{n} lépés, és indul a diagnózis.” (snapshotnál „indul a snapshot”). Kísérősor: „kb. {perc} perc · {kezdés}-ig”. Ha nincs kezdés napja: „egyeztetés alatt”.
- **Lépések:**
  - a 17.3 szerint, sorrendben, mindegyik mellett az idő (pl. „Saját értékek · 2 perc”);
  - a percek konfigurációból jönnek, a fejléc ezek összegét mutatja. Csak olvasható lépésnél 1 perc;
  - csak a termék valódi lépései szerepelnek. A kimaradó lépések (pl. a snapshotnál a csatornák és a társak) áthúzva sem jelennek meg;
  - pöttyök: coral az aktuális, pipa a kész, szürke a hátralévő.
- **Gombok:** „Kezdjük” (elsődleges) és „Bővebben” (szöveges link a Bölcsességtárba, BT6, 32).
- **A vég képe:** alatta szürkén, nem kattinthatóan, „Elkészül a diagnózisotok · {publikálás}” felirattal (2026-11-27 előtt „A végén · {publikálás}”). Egy gyűrű kérdőjellel („Belső működés”), alatta a sorok:
  - „A legnagyobb rés · amit látni véltek, és amit mutattok”;
  - bekapcsolt képességmérésnél: „Képességek · amire építhettek, és ami hiányzik”;
  - ha a termékben van Folyamatok lépés: „Folyamatok · amik az értékvezérelt működést támogatják”.
  - A korábbi „Négy fejezet” (snapshotnál „Egy lap”) sor 2026-11-27 óta nincs.
- **Belépéskor** (14 · 14.4) a kitöltés alatt mindig ez a lap nyílik.

### 23.2 Folytatás (V1·b)

- Kilépés után a V1 ezt mutatja: „Innen folytatod.” és „{k} / {n} kész · kb. {perc} perc van hátra”.
- Gomb: „Folytatom”, ez a coral lépésre visz.
- A kész lépések kattinthatók és javíthatók:
  - az olvasat indításáig (17.5), utána csak olvashatók;
  - kivétel a saját értékek: ezek a publikálásig javíthatók (21.3);
  - a szervezet értékei és a márkád alapja az „Indul a diagnózis” után csak olvashatók, mert ekkor rögzülnek;
  - a futás alatt a V10 „Onboarding” sorára koppintva nyílik a lépéslista (26).

### 23.3 A lépések kerete

- **Fejléc** (15 · 15.2): vissza nyíl, a lap neve, lépésszámláló („3 / 6”), avatár. Cream szín (bevitel).
- **Navigáció:** minden lépés a végén a következőre visz, a fejléc nyila az előzőre.
- **Mentés:** mező elhagyásakor automatikus, „Mentve” visszajelzéssel (15 · 15.8).
- **Mikor kész egy lépés:** amikor a saját jegye szerint teljes (pl. 08: 3–5 érték, mind a négy elem, minden megélés-sor). A Folyamatok (11 · 11.1) és a Képességek lépés „Kihagyom”-mal is kész.
- **Csak olvasható lépés** (17.3: a vezető nem „szervezet vezetője”):
  - a lap a szervezet meglévő értékeit, illetve a márkád alapját mutatja, „A szervezet értékeit {Név} adta meg” sorral;
  - egyetlen gombja: „Tovább”;
  - akkor kész, ha a vezető megnézte.

### 23.4 Indul a diagnózis (V9)

- **A lépés neve** a lépéssorban és a lap címében: „Indul a diagnózis”, alcíme: „Mielőtt elindítod: ki mit lát a diagnózis végéig.” (2026-11-27 előtt „Ki lát mit”, az ügyfél nem értette, mi ez). A megelőző lépés gombja ide „Tovább”, nem a lépés nevét viseli, mert az indítás a lap saját gombja.
- Indulás után (a Profil linkjéről vagy a V10 Onboarding sorából) a lap címe „Ki lát mit”, alcíme „Egy lap, a diagnózis végéig érvényes.”, mert ekkor már csak tájékoztat.

Egy lap, a diagnózis végéig érvényes. Szereplőnként két sor: mit lát, és mit nem.

- **Te:**
  - látod: a riportot, a gyűrűt, minden fejezetet, és a társak idézeteit szereppel és dátummal, név nélkül, ha az admin bekapcsolta (17.2);
  - nem látod: a társak nevét az idézetek mellett.
- **A társak:**
  - látják: a saját válaszaikat, a saját nézetüket és az Útravalót;
  - nem látják: a riportot.
- **A mégis:**
  - lát mindent, névvel;
  - a publikálásig olvas, utána csak a te kérésedre.
- Magánszemélynél és társ nélküli terméknél a társak sora nem jelenik meg.
- A lap csak tájékoztat, kapcsoló nincs rajta. Az idézetek láthatóságát az admin állítja (17.2). A Profilból (31) is elérhető, csak olvashatóan.
- **A társ változata** (31 · 31.5): a Profil „Hozzájárulásaim” kártyájáról nyílik, a futás kezdetétől a lezárásig; gomb nincs rajta, a vissza-link a Profilra visz.
  - **Te:** látod a saját válaszaidat, a saját nézetedet és az Útravalót; nem látod a riportot.
  - **A vezető** (több vezetőnél „A vezetők”): látja a válaszaidat összesítve, legalább 3 kitöltőnél, és ha az admin bekapcsolta és hozzájárultál, az idézeteidet szereppel és dátummal, név nélkül; nem látja a nevedet és az egyéni válaszaidat (és hozzájárulás nélkül az idézeteidet).
  - **A mégis:** lát mindent, névvel; a publikálásig olvas, utána csak a vezető kérésére.
- **Több vezetőnél** (17 · 17.2) a vezető változatában egy „A többi vezető” sor is áll: ugyanazt a riportot látják, a vezetők számai átlagolva; az idézeteidet nem látják.
- **Egy gomb:** „Indul a diagnózis”.
  - Előtte minden lépésnek késznek kell lennie (23.3). Több vezetőnél mindegyikük minden lépésének: addig a lap kiírja, kire várunk még („Még várunk: Nagy Béla”, alatta vezetőnként a hiányzó lépések száma), és a gomb szürke. Bármelyik vezető megnyomhatja.
  - A szakasz „Fut” lesz (17.5), a kezdőlap a V10 (26). Ha a vezető a kezdés napja előtt végez, a diagnózis azonnal fut.
  - A társak megkapják a meghívójukat (25).
  - Ha egy kötelező lépés még nincs kész, a gomb szürke, és a hiányzó lépésre visz.

## Nincs benne

- A társak lépése (V8): [NM-16](../backlog_nem_MVP/NM-16-tarsak-meghivasa-vezetotol.md).
- A csatornák lépése (V7): egyeztetés alatt.
- A Coach sora és kapcsolója a V9-en: [NM-18](../backlog_nem_MVP/NM-18-coach.md).
- A kezdőlap a futás alatt és után: 26.
