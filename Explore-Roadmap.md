# Roadmap

Introductie

## Security
1. [ ] Integratie van scope domain, schemas, fields, data
1. [ ] rechten: sub=user, aud=host, aud+sub = alleen gebruiker, aud zonder sub (domain), geen aud geen sub = public.
1. [ ] Let op client get, secret in response

## Object Manager
1. [ ] AIM.Files
  1. [x] Drag Drop
  1. [ ] Open Dialog
  1. [ ] Documenteren
1. [ ] AIM.ImageSlider
  1. [x] Werkend maken
  1. [ ] Documenteren
1. [ ] Popout
  1. [ ] Button
  1. [ ] Drag Drop
1. [ ] Pageview
  1. [ ] Info Popup
    1. [ ] Info Panel
  1. [ ] Favorite
  1. [ ] Change Private Lock
  1. [ ] Show Private Public
  1. [ ] State menu
  1. [ ] Categories menu
  1. [ ] Flag menu
  1. [ ] Report
  1. [ ] Export Word
  1. [ ] Export Excel
  1. [ ] Export JSON (Schiphol)
  1. [ ] Import JSON (Schiphol)
  1. Na mod frst image of files, icon aanpassen
1. [ ] Form
  1. [x] Attach/Image drop
  1. [ ] Attach dialog
  1. [ ] Image dialog
  1. [ ] Camera popup
  1. [ ] Draw popup
  1. [ ] Images indelen
  1. [ ] Field format
    1. [ ] Select
    1. [ ] Radio
    1. [ ] Select schema
      1. [ ] Select filter
      1. [ ] Select filter met parameter
    1. [x] Rich
1. [ ] Listview
  1. [ ] State menu
  1. [ ] Categories menu
  1. [ ] Flag menu
  1. [ ] View Cols
  1. [ ] View Rows
  1. [ ] View Table
  1. [ ] New
  1. [ ] New Select Schema
  1. [ ] Sort
  1. [ ] Filter
  1. [ ] Download Excel
  1. [ ] Download Word
  1. [ ] View Maps
  1. [ ] View Chart
  1. [ ] View Ganth
  1. [ ] View 3D
  1. [ ] View 2D *
1. [ ] Treeview
  1. [ ] Move Up Down
  1. [ ] Drag Drop
  1. [ ] Multi Select Shift
  1. [ ] Multi Select Ctrl
  1. [ ] Ident / Unident
  1. [ ] Copy
  1. [ ] Link
  1. [ ] Class Inherit
  1. [ ] Instantiate
  1. [ ] Optional Select
1. [ ] Import
  1. [ ] By configuration
  1. [ ] Auto create schema
1. [ ] Users
1. [ ] Messaging
1. [ ] Netwerk analyse
1. [ ] Reporting
1. [ ] Maps
1. [ ] Chart
1. [ ] Ganth
1. [ ] Info panel afwerken
1. [ ] Versie informatie zichtbaar in OM, uitlezen uit package.json
1. [ ] Formulier, alle vormen van format uitwerken
1. [ ] Bij schema link, hyperlink en Pulldown-
1. [ ] Afbeeldingen en bestanden uitwerken
1. [ ] State pulldown
1. [ ] Start datums enz
1. [ ] Flag
1. [ ] Lock,Unlock, gebruiker, groep, domein
1. [ ] Fav
1. [ ] Last Viewwed indicator per gebruiker
1. [ ] Folder modificaties, up, down, copy, cut, paste enz
1. [ ] Drag drop
1. [ ] Drop outside

## Configuration
1. [ ] Documenteren contact velden conform microsoft

## Non AIM Databases
1. [ ] databases weer werkend maken

## Microsoft Exchange
1. [ ] MSE weer werkend maken
1. [ ] onedrive integratie

## Domains
1. [ ] Bij history back op schiphol gaat er iets mis. Hij ziet dan een andere http_referer?

## Docs
1. [ ] init wordt dubbel uitgeveord?, hoe oplossen?
1. [x] docs, code, inlezen php, sorteren in php
1. [ ] generatie docs uit code CORE apparte functie
1. [ ] hoe code uitlezen per domein
1. [x] api in naam werkt niet, opgelost dacht ik
1. [ ] Docs ophalen gaat fout . Is nu path, terug naar file. Max is dit Afgerond?
1. [x] Regex in docs
1. [ ] hoe CSS documenteren
1. [ ] visio plaatjes
1. [ ] API HTTP beschrijven
1. [ ] Volgorde fields uitleg logica
1. [ ] Uitleg Type versus Format, OAS Type , AIM type enz.
1. [ ] Select title attribute
1. [ ] Multi Select Checkbox options
1. [ ] Select requiered, first option set as selected
1. [ ] default value
1. [ ] optionele velden gedrag middels onchange event, beschrijven, onchange uitwerken
1. [ ] doc hidden, disabled, readonly
1. [ ] cam options
1. [ ] Documentatie inlezen in klant folders per domein
1. [ ] docs, doorlopen js, opmaken document met jsdoc commentaar mbv javascript
1. [x] Samples zijn verplaatst naar docs. Nu is documentatie en voorbeelden netjes gecombineerd.
1. [x] SycBack taak synchroniseerd locale data met aliconnect server. Altijd https://aliconnect.nl/api/?request_type=docbuild draaien om docs bij te werken.
1. [ ] Docs JS code voor aanmaken accounts enz weer werkend maken
1. [ ] Zoek/filter functie in index alle docs. Zoekveld boven Document overview.
1. [ ] code block, copy button toevoegen.
1. [ ] ? document locatie boven, klein lettertype maken over hele breedte, niet op bovenbalk, hoe? ntb
1. [ ] toHtml
  1. [x] String velden vervangen, uitsluiten < en > teken. Daarna kan je "naam": vervangen tussen ""
  1. [?] alle hyperlinks automatisch bijwerken tot hyperlink

## Sales
1. [ ] Promotie filmpje maken, authenticatie veilig, meenemen van huis naar huis

## Invoice
1. [ ] betalingsgedrag
1. [ ] auto incasso
1. [ ] registratie gebruik
1. [ ] facturatie

# Github
1. [ ] documenteren werkwijze github, master, branche, hoe dashbord enz. Uiteindelijk filezilla, en hoe publish npm

## Digital Twin
1. [ ] Config kleur wwn mesh?

## Video Management System
1. [x] DEMO op https://aliconnect.nl/api/lib/vms/demo.html
1. [x] Wall DEMO
1. [x] Wall control DEMO
1. [ ] Recorder
  1. [ ] URL recorder opbouwen met uid uit database
  1. [ ] Bij wegvallen stream opnamen stoppen en verwijderen uit lijst.

## Aliconnector
1. [ ] Printer service instelbaar middels uid, Airo

1. [ ] Notes
  1. [ ] Domein specifiek js weer inladen, liep via js/config, hoe nu?
1. [ ] aim
  1. [ ] doorvoeren title, subject, summary i.p.v. Title, Subject, Summary
    1. [ ] nu opgelost door Title na scheam te definieren. Hoe omgaan met attributeName === Title
    1. [ ] wellicht kijken naar bestaan header
    1. [ ] afwerken set Title enz
    1. [ ] afwerken andere standaard velden StartDateTime enz.
  1. [ ] timeout op ws connect. Indien afwezig foutmelding
  1. [ ] bij gebruik toestenbord, aangeven of image geselecteerd is.

# Node
1. [ ] snmp, afwerken & documenteren
1. [ ] uren teller? applicatie actief, voor schiphol
1. [ ] tijdsynchronisatie bewaking
1. [ ] resources zijn hardcoded id's in schiphol. Opnemen in config.yml
1. [ ] Functies in config.yml opbouwen uit tekst mbv `new Function (arg1, arg2, ... argN, functionBody)`. zie https://developer.mozilla.org/en-US/docs/Web/JavaScript/Reference/Functions
1. [ ] PI servo aansturing

# WebShop
1. [ ] Shop mandje werkend maken
1. [ ] Bestel form

# Project Export

# MS Word API
1. [ ] RWS
  1. [ ] Import van afbeeldingen enz.

# EA Integratie
1. [ ] EA data in AIM
1. [ ] EA eisen, hoe werkt dit mbt status, koppelen aan AIM?

## Projects
### EHT
  1. [ ] project directeur Geert Quicken
  1. [ ] Geert-Jan van Oosterhout

1. [ ] Afloop installeer app !! indien geen mobile webbrowser !!

1. [ ] vkl, data bij init niet beschikbaar

1. [ ] corrona app (NVT)

1. [ ] Bij folder zonder select, basis select????
1. [ ] Filter top weghalen in address balk????

1. [ ] Instellingen browser client app, middels localdata en niet cookie. Alleen info nodig op serevr met cookie.

1. [ ] Hoe omgaan met referenties tussen objecten in OAS, uitzoeken

1. [ ] web.js zonder libs (markdown) error
1. [ ] Alles testen cross doemin localhost aliconnect enz.
1. [ ] api.php, indien geen dms dan geen server configuratie. Srever opemen in SDK
1. [x] publish.php, werkt nu, laatste test na omgooien api naar sdk
1. [ ] gebruikers groep
  1. [ ] basis-gebruikers, in object manager configureren
  1. [ ] ontwikkelaars, diepgang, hoe kun je met eigen code
  1. [ ] specialisten
1. [ ] PHP
  1. [ ] Encoded velden (password) kunnen niet getoont worden in PHP API,
    1. [ ] isEncoded als parameter meenemen in database en niet naar API doorsturen!

1. [ ] Issues
  1. [?] Testen login cookies
  1. [ ] createListRowElement genereerd AIM.request met id. Gewenst is genereerd AIM.request met `@id`. Indien path api is dan ophalen en pagina genereren.
  1. [ ] Indien Item al aanwezig in geheugen dan niet meer ophalen via httpRequest? Vast inbouwen via getItem
  1. [ ] Na ophalen/write pagina dan select op lijst (overal?) goed instellen. item refresh.
1. [ ] bij edit field disabled geen input maar tekst
1. [ ] Object Manager
1. [ ] ABIS Facturatie
  1. [x] opnemen QR code. QR afbeelding werkt nu.
  1. [ ] Factuur wordt opgebouwd in maildoc.php. Moet omgezet worden naar JS zodat dit client side is. Daarna kan iedereen factuur opbouwen en printen.
  1. [ ] Printen middels Aliconnector/Google CLoud?
    - Google Cloud Printer: https://gist.github.com/iamniels/1cf24540a4d96afac98cfd04ecd0b5ef
1. [ ] Authenticatie
1. [ ] Configuratie
  1. [x] Na opstarten wordt via http request de gebruikers configuratie opgehaald gebaseerd op de id_token.
1. [ ] Core
  1. [ ] web.js const HTML_KEYWORDS
  1. [ ] web.js createHtml HTML_KEYWORDS, toelichting opnemen als title
  1. [x] web.js createHtml Strings en comment omzetten van regex naar loop character
1. [ ] DMS API
  1. [x] signature controleren van token, anders fout
  1. [x] exp controleren van token, anders fout
  1. [?] URL: ID vervangen/ook mogelijk voor UID
1. [ ] Publsh
  1. [ ] ZIP alles netjes opbouwen, node + php
1. [ ] RegEx handleiding
1. [ ] Overig
  1. [ ] class Origin www default=1
  1. [ ] onder aliconnect.nl response 30ms inclusief database connectie. Onder een ander domein 200ms.
  1. [ ] Tabel auth.mac bevat mac addresses. Hiervoor een UI bouwen (opnemen in OM) dat bij een systeem een MAC adres kan worden ingegeven. Deze word dan in de table aangemaakt met nonce=NULL. Wordt het device gekoppeld (node) dan wordt de nonce gevuld. De nonce moet ook gereset (=NULL) kunnen worden.
  1. [ ] Aan het koppelen volgt later betaling.
  1. [ ] Een token client_id geen host. Dan alles wat valt onder deze ID. Mits client_secret klopt. Hiermee kunnen ook tokens voor 1 node worden uitgegeven.
  1. [ ] searchParams filter load on page load
  1. [ ] SCADA Alert messages
  1. [ ] Functions with first uppercase are Object Function (new)

## Install / setup
1. [ ] Beschrijven, instellen tijd synchronisatie op server

setup
1. Apps
1. Program and features
1. Turn windows features on and off
1. Internet Information Services
1. World Wide Web Services
1. Application Development Feature
1. CGI

1. Localhost
1. Web Platform Installer
1. IIS
1. Default Website
1. Basic Settings
1. `aliconnect\webroot`
1. Right-Click
1. Add Virtual Directory
1. Alias api
1. `\aliconnect\node_modules\@aliconnect\sdk\api`
1. URL Rewrite installeren, zoeken, add, install, accept
