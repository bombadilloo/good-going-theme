# Ny kundeside fra basen

Basen ("Web Design Base") er ren: ingen kundedata, ingen adgangskoder eller licenser,
formularer sender til sidens administrator-e-mail, og eksempelindhold er tydeligt markeret.
Hold den sådan: brug den kun som skabelon, ikke som arbejdsside.

## 1. Eksporter basen

1. **All-in-One WP Migration → Eksporter → Fil.** Gem `.wpress`-filen.
   (Elementors filer behøver ikke ryddes først: Good WP gør det på den nye side.)

## 2. Opret siden hos kundens hosting

1. Frisk WordPress-installation (PHP 8.3 eller nyere, så Contact Form 7 kan opdateres).
2. Installer All-in-One WP Migration og **importer** `.wpress`-filen.
3. Log ind med Good Going-kontoen (samme som i basen).
4. **Indstillinger → Permalinks → Gem ændringer** (to gange, som All-in-One WP Migration beder om),
   ellers giver alle undersider 404.
5. Slet eksportfilen fra basens **All-in-One WP Migration → Sikkerhedskopier**: den indeholder hele
   sitet og kan hentes af alle, der kender adressen.

## 3. Grundopsætning

1. **Indstillinger → Generelt:** webstedstitel, slogan og **administrator-e-mail = kundens adresse**
   (alle formularer sender dertil).
2. Good WP registrerer den nye adresse ved første sidevisning: nulstiller hemmelige nøgler, rydder Elementors
   filer (også de lokale kopier af Google Fonts) og viser en note med link hertil.
   Bemærk: Elementors egen knap *Ryd filer og data* rydder **ikke** skrifttypekopierne; det gør *Erstat URL* derimod.
3. **Elementor → Licens:** aktiver Elementor Pro for domænet, og opdater Elementor Pro.
4. **WP Mail SMTP:** opsæt afsendelse for kundens domæne (hostens SMTP eller en udbyder), og send en testmail.
5. **Udseende → Tilpas → Virksomhedsoplysninger:** firmanavn, adresse, telefon, CVR, farver og skrifttyper.
   Felter der mangler, vises som gule "Mangler: …"-noter, når man er logget ind.
6. **Rank Math:** kør opsætningsguiden (firmanavn, logo, sociale profiler).
7. **Cookie- og privatlivspolitik:** opdater med kundens oplysninger.
8. Erstat eksempel-kontaktlinks: søg efter `kontakt@eksempel.dk` i Elementor-skabelonerne.

## 4. Indhold

1. **Indlæg → kategori "Eksempel"** → vælg alle → slet. **Ydelser** med titlen "Eksempel – …" → slet.
   (Eksempelindhold har også metafeltet `_gwp_starter_content`.)
2. Byg sider og indhold.

## 5. Valgfrit: MainWP

Aktiver MainWP Child og forbind siden til dashboardet med det samme (den slår sig selv fra, hvis den
ikke forbindes inden for sin tidsfrist).

## 6. Lancering

1. **Elementor → Indstillinger → Vedligeholdelse:** slå "Kommer snart" fra.
2. **Indstillinger → Læsning:** fjern fluebenet ved "Bed søgemaskiner om ikke at indeksere".
3. Indsend hver formular én gang og tjek, at mailen når frem til kunden.
4. Tjek at Good WP og temaet viser sig som opdaterede under **Kontrolpanel → Opdateringer**.
