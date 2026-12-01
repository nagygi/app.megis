# 36 · Admin – a meghívó levelek szövege szervezetenként

## Cél

A meghívó levelek tárgyát és szövegét szervezetenként át lehessen írni. Az admin a szervezet új **Meghívók** fülén látja az alapértelmezett szöveget, és ott írja át. Ahol nem ír át semmit, az alapértelmezett szöveg megy ki. Kapcsolódik: 02 · E-mailek, 17, 25, 35 · 35.5.

## Alfeladatok

### 36.1 Meghívók fül

**Hol:** a szervezet utolsó füle, a Diagnózisok után.

**Levelek:** egy kártya jut minden levélre, ebben a sorrendben:

| Levél | Ki kapja | Mi írható át |
|---|---|---|
| Regisztrációs meghívó | az új felhasználó, amikor meghívják a szervezetbe (02 · 2.5) | tárgy, szöveg |
| Hozzáadás a szervezethez | akinek már van fiókja, amikor a szervezethez adják (02 · 2.5) | tárgy, szöveg |
| A diagnózis vezetőjének | a vezető, amikor a diagnózis elindul, vagy amikor új vezetőt választanak (17) | tárgy; szöveg, ha még nincs fiókja; szöveg, ha már van fiókja |
| A diagnózis társainak | a társak, amikor a vezető elindítja a diagnózist, és aki később kerül be (25) | tárgy, szöveg |
| Az Ügyfélmérés meghívója | az ügyfelek felhasználói (35 · 35.5) | tárgy, szöveg |

Az Ügyfélmérés kártyája csak akkor látszik, ha a szervezetnél be van kapcsolva az Ügyfélmérés.

**A kártya tartalma:**
- A mezőkben az a szöveg áll, ami kimegy. Amíg az admin nem írt át semmit, ez az alapértelmezett.
- Ha a szervezet saját szöveget használ, a kártya címe mellett „Saját szöveg” jelzés áll.
- A mezők alatt a levélben használható helyettesítők listája látszik.
- Alatta egy sor arról, mi kerül a szöveg alá a levélben. Ezt nem lehet átírni: a gomb, a link érvényessége, a vezetőnél a kitöltés ideje és a határidő.

**Helyettesítők:** a szövegben kapcsos zárójelben állnak, a levélben a valódi adat kerül a helyükre.

| Helyettesítő | Jelentése | Melyik levélben |
|---|---|---|
| `{küldő}` | aki a meghívót küldi | regisztrációs meghívó, vezető |
| `{szervezet}` | a szervezet neve | mindegyik |
| `{alany}` | akiről a diagnózis szól: a csapat, a személy vagy a szervezet neve | vezető, társ |
| `{vezető}` | a diagnózis vezetője | társ |
| `{perc}` | hány perc a kitöltés | vezető, társ |
| `{dátum}` | meddig lehet válaszolni | Ügyfélmérés |

**Mentés:**
- Mentés előtt a rendszer ellenőrzi a helyettesítőket. Ha egy helyettesítőt az adott levél nem tud kitölteni, nem ment, és hibát ír: „Ismeretlen helyettesítő: {x}. Ebben a levélben ezek használhatók: …”.
- Hossz: a tárgy legfeljebb 255, a szöveg legfeljebb 3000 karakter.
- Ha egy mezőt üresen hagynak, az alapértelmezett szöveg megy ki, és a mezőben is az jelenik meg újra.
- Csak az alapértelmezettől eltérő szöveg tárolódik. Így ha később javítjuk az alapértelmezett szöveget, a javítás minden olyan szervezethez eljut, amelyik nem írta át.

**Visszaállítás:** a kártya „Alapértelmezett visszaállítása” gombja egy megerősítés után a levél minden mezőjét visszaállítja az alapértelmezettre.

**A szöveg formája a levélben:**
- Az üres sor új bekezdést kezd, az egyszerű sortörés sortörés marad.
- HTML és link nem kerülhet a levélbe: ezek egyszerű szövegként jelennek meg.

## Nincs benne

- Az ügyfél szervezetvezetője nem szerkesztheti a szövegeket, csak az admin.
- Az emlékeztetők, az értesítések és a publikálás levelei (19, 21).
- Az admin meghívója (01).
- A gomb felirata és a link érvényességi sora.
- Más nyelvű szöveg.
