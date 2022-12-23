# Windows Server 2012

`SQLServerManager12.msc`


specs

![Setup-Windows-Server-2012_files/image002.jpg](Setup-Windows-Server-2012_files/image002.jpg)

# Setup

1. File Explorer
  1. Instellen File Explorer onderdrukken bekende extensies uitzetten
  1. Mapoties Extensies voor bekende bestandstype verbergen, uitzetten
  ![Setup-Windows-Server-2012_files/image004.jpg](Setup-Windows-Server-2012_files/image004.jpg)

# Create Aim folders

```
D:
├📁aliconnect
│ ├📁bu
│ │ ├📁bak
│ │ └📁zip
│ ├📁cert
│ ├📁node_modules
│ └📁webroot
└📁sql
  └📁bak
```

# Setup basic applications

1. Setup Google Chrome
1. Setup Atom
1. Setup GitHub

# Setup Server Hoge Prestaties
1. [Windows]+[R] Run: `powercfg.cpl`
1. Select Hoge prestaties
![Setup-Windows-Server-2012_files/image006.jpg](Setup-Windows-Server-2012_files/image006.jpg)

# Setup Server Firewall
1. [Windows]+[R] Run: `wf.msc`
1. In addition to using SQL Server
Configuration Manager to enable TCP/IP connections, you need inbound tcp port
and optionally udp port 1434 open at the firewall for SQL Server to accept
inbound connections.
1. Setup binnenkomende berichten voor
  1. MSSQL_TCP; Protocol=TCP; Poort=1433,1434;
    1. Bereik=IP adressen van
      - kantoor Klingelbeekseweg 67
      - kantoor Geelkerkenkamp 14a
      - klanten airo
      - mobiel
  1. MSSQL_UDP; Protocol=UDP; Poort=1434;
    1. Bereik=Elk IP-adres
  1. WSS; Protocol=TCP; Poort=81,82,444,445;
    1. Bereik=Elk IP-adres
1. Regels voor binnenkomende verbindingen  
![Setup-Windows-Server-2012_files/image008.jpg](Setup-Windows-Server-2012_files/image008.jpg)
  1. Acties/Nieuwe regel
  1. Selecteer Poort  
  ![Setup-Windows-Server-2012_files/image010.jpg](Setup-Windows-Server-2012_files/image010.jpg)
  1. Volgende

# Setup Server IIS override mode voor handlers

Override mode staat standaard op Deny. Deze mode is nodig
zodat de Web.config code werkt voor het blokkeren van executabel files in de
shared folder.

1. [Windows]+[E] Open File Explorer
1. Locatie: `%windir%\System32\inetsrv\config\`
1. Systeem vraagt wellicht of je toegang wilt tot deze map, bevestig dit
1. Open: applicationHost.config (met Atom of Notepad)
1. Select Atom
1. Zoek naar de tekst: handlers
1. Wijzig
  - Deny naar Allow &lt;section name=&quot;handlers&quot; overrideModeDefault=&quot;Allow&quot; /&gt;
1. Zoek naar de tekst: GET,
1. Wijzig overal GET,HEAD,POST in GET,HEAD,POST,PUT,DELETE,PATCH
1. Sla bestand op [CTRL]+[S]
1. Sluit Atom [ALT]+[F4]
1. Restart IIS

# Create SSL Certificate pks file
1. Use `\aim\setup\openssl.exe` Of download openssl.exe from [https://indy.fulgan.com/SSL/](https://indy.fulgan.com/SSL/)
1. [Windows]+[R] Run: `cmd`
1. Change dir to location certificates
1. `cd \aim\certificates\aliconnect_nl`
1. Run openssl.exe
1. Type command  
openssl pkcs12 -export -out cert.pfx -inkey private.key -in cert.crt -certfile CACert.crt  
openssl pkcs12 -export -out aliconnect_nl.pfx -inkey aliconnect_nl.key -in aliconnect_nl.crt -certfile aliconnect_nl.ca

# Setup Server SSL Certificate
1. [Windows]+[R] Run: `mmc`
![Setup-Windows-Server-2012_files/image012.jpg](Setup-Windows-Server-2012_files/image012.jpg)
1. Bestand, Module toevoegen/verwijderen [CTRL]+[M]
1. Certificaten  
![Setup-Windows-Server-2012_files/image014.jpg](Setup-Windows-Server-2012_files/image014.jpg)
1. Toevoegen  
![Setup-Windows-Server-2012_files/image016.jpg](Setup-Windows-Server-2012_files/image016.jpg)
1. Volgende  
![Setup-Windows-Server-2012_files/image018.jpg](Setup-Windows-Server-2012_files/image018.jpg)
1. Voltooien  
![Setup-Windows-Server-2012_files/image020.jpg](Setup-Windows-Server-2012_files/image020.jpg)
1. OK
1. Consolebasis, Certificaten, Persoonlijk, Certificaten  
![Setup-Windows-Server-2012_files/image022.jpg](Setup-Windows-Server-2012_files/image022.jpg)
1. Importeren  
![Setup-Windows-Server-2012_files/image024.png](Setup-Windows-Server-2012_files/image024.png)  
![Setup-Windows-Server-2012_files/image026.jpg](Setup-Windows-Server-2012_files/image026.jpg)
1. Volgende  
![Setup-Windows-Server-2012_files/image028.jpg](Setup-Windows-Server-2012_files/image028.jpg)
1. Bladeren  
Select rechts onder file format “Personal Information Exchange (*.pfx, *.p12)”  
![Setup-Windows-Server-2012_files/image030.jpg](Setup-Windows-Server-2012_files/image030.jpg)
1. Wachtwoord {wachtwoordlijst aliconnect_nl.pfx}  
![Setup-Windows-Server-2012_files/image032.jpg](Setup-Windows-Server-2012_files/image032.jpg)
1. Volgende  
![Setup-Windows-Server-2012_files/image034.jpg](Setup-Windows-Server-2012_files/image034.jpg)
1. Volgende  
![Setup-Windows-Server-2012_files/image036.jpg](Setup-Windows-Server-2012_files/image036.jpg)
1. Voltooien  
![Setup-Windows-Server-2012_files/image038.jpg](Setup-Windows-Server-2012_files/image038.jpg)
1. OK  
![Setup-Windows-Server-2012_files/image040.jpg](Setup-Windows-Server-2012_files/image040.jpg)
1. [Alt]+[F4] Afsluiten  
![Setup-Windows-Server-2012_files/image042.jpg](Setup-Windows-Server-2012_files/image042.jpg)
1. Ja  
![Setup-Windows-Server-2012_files/image044.jpg](Setup-Windows-Server-2012_files/image044.jpg)
1. Opslaan

# Setup IIS Mime Type

1. ![Setup-Windows-Server-2012_files/image046.jpg](Setup-Windows-Server-2012_files/image046.jpg)
1. ![Setup-Windows-Server-2012_files/image047.png](Setup-Windows-Server-2012_files/image047.png)

# Setup IIS Default document

## How To

### How to add a default document for an application or site
1. Open **Internet Information Services (IIS) Manager** :
1. If you are using Windows Server 2012 or Windows Server 2012 R2:
  1. On the taskbar, click **Server Manager**, click **Tools**, and then click **Internet Information Services (IIS) Manager**
  1. If you are using Windows 8 or Windows 8.1:
  1. Hold down the [Windows] key, press the letter `X`, and then click **Control Panel**
  1. Click **Administrative Tools** and then double-click **Internet Information Services (IIS) Manager**
1. If you are using Windows Server 2008 or Windows Server 2008 R2:
  1. On the taskbar, **Start** point to **Administrative Tools**, and then click **Internet Information Services (IIS) Manager**
1. If you are using Windows Vista or Windows 7:
  1. On the taskbar, **Start** point to **Administrative Tools**, and then click **Control Panel**
  1. Double-click< **Administrative Tools**, and then double-click **Internet Information Services (IIS) Manager**.
1. In the **Connections** pane, expand the server name, expand **Sites**, and then navigate to the Web site
or application where you want to configure default documents.
1. In the **Home** pane, double-click **Default Document**.
[![Setup-Windows-Server-2012_files/image048.png](Setup-Windows-Server-2012_files/image048.png)](https://docs.microsoft.com/en-us/iis/configuration/system.webserver/defaultdocument/index/_static/image1.png)
1. In the **Actions** pane, click
1. In the **Add Default Document** dialog box,
type the name of the default document that you want to add in the **Name** box,
and then click **OK**.
[![Setup-Windows-Server-2012_files/image049.png](Setup-Windows-Server-2012_files/image049.png)](https://docs.microsoft.com/en-us/iis/configuration/system.webserver/defaultdocument/index/_static/image3.png)
1. If necessary, in the **Actions** pane,
select a default document in the list, and then click<strong
style='box-sizing: inherit'>Move
Up</strong>or **Move Down** to
define the order in which IIS should search through the default document list.
1. In the **Default Document** alert box, click **Yes** to
decline configuration inheritance from a parent configuration level, or click **No** or **Cancel** to
cancel the change in default document order.
[![Setup-Windows-Server-2012_files/image050.png](Setup-Windows-Server-2012_files/image050.png)](https://docs.microsoft.com/en-us/iis/configuration/system.webserver/defaultdocument/index/_static/image5.png)
1. If necessary, click **Remove** in the **Actions** pane
to remove any file names that you do not want to use as default documents. Index.php before index.html
![Setup-Windows-Server-2012_files/image051.png](Setup-Windows-Server-2012_files/image051.png)

# Setup IIS URL Rewrite 2.0

Gebruik versie 2.0 (niet 2.1)

1. [Windows}+[E]
1. Locatie: `\aim\setup\`
1. Internet
1. [https://www.iis.net/downloads/microsoft/url-rewrite](https://www.iis.net/downloads/microsoft/url-rewrite)
1. Google IIS url rewrite 2.0 or use url [https://www.microsoft.com/en-us/download/details.aspx?id=47337](https://www.microsoft.com/en-us/download/details.aspx?id=47337)
1. Run: `rewrite_amd64.msi`
1. Complete Setup
  # [https://www.digicert.com/help/](https://www.digicert.com/help/)
1. Voer in aliconnect.nl en check server  
![Setup-Windows-Server-2012_files/image069.jpg](Setup-Windows-Server-2012_files/image069.jpg)

# Setup Server SMTP Service - Programmas en onderdelen
1. Windows-onderdelen in- of uitschakelen
1. Volgende  
![Setup-Windows-Server-2012_files/image071.jpg](Setup-Windows-Server-2012_files/image071.jpg)
1.   
![Setup-Windows-Server-2012_files/image073.jpg](Setup-Windows-Server-2012_files/image073.jpg)
1. Kies onderdelen en selecteer SNMP Server  
![Setup-Windows-Server-2012_files/image075.jpg](Setup-Windows-Server-2012_files/image075.jpg)
1. Volgende  
![Setup-Windows-Server-2012_files/image077.jpg](Setup-Windows-Server-2012_files/image077.jpg)
1. Run `services.msc` **as administrator**
1. Navigate to the properties of the SNMP service.  
![Setup-Windows-Server-2012_files/image079.jpg](Setup-Windows-Server-2012_files/image079.jpg)
1. Select **Automatic** as startup type. The service always runs, even after turning your computer off and on again.
1. For monitoring purposes, select all of the services on the **Agent** tab
to have all SNMP values available. _Let op, eerst service afsluiten, anders zie je de tabs niet_
1. ![Setup-Windows-Server-2012_files/image080.png](Setup-Windows-Server-2012_files/image080.png)
1. ![Setup-Windows-Server-2012_files/image081.png](Setup-Windows-Server-2012_files/image081.png)
1. SNMP-pakketten van een willekeurige host accepteren  
![Setup-Windows-Server-2012_files/image082.png](Setup-Windows-Server-2012_files/image082.png)
1.   
![Setup-Windows-Server-2012_files/image083.png](Setup-Windows-Server-2012_files/image083.png)
![Setup-Windows-Server-2012_files/image085.jpg](Setup-Windows-Server-2012_files/image085.jpg)
![Setup-Windows-Server-2012_files/image086.png](Setup-Windows-Server-2012_files/image086.png)
![Setup-Windows-Server-2012_files/image087.png](Setup-Windows-Server-2012_files/image087.png)
1. Adjust the security parameters like the community string and the IP/host filter list to your security compliance.
For example, add the community namepublicwith **READ ONLY** rights and **accept SNMP packets** from at least the address of your monitoring server.
1. That's it! You have successfully configured SNMP on your Windows machine.

# Setup Server FTP User
1. [Windows]+[R] Run: `compmgmt.msc`
1. Folder `Systeemwerkset\Lokale gebruikers` en `groepen\Gebruikers`
1. Right click list: Nieuw gebruiker…
1. Gebruikersnaam: Aim
1. Volledige naam: Aim
1. Beschrijving: Aim Gebruiker
1. Wachtwoord: {zie wachtwoordlijst}
1. Vink uit: Gebruiker moet wachtwoord bij volgende aanmelding wijzigen
1. Vink aan Wachtwoord verloopt nooit.  
![Setup-Windows-Server-2012_files/image089.jpg](Setup-Windows-Server-2012_files/image089.jpg)
1. Klik Maken  
![Setup-Windows-Server-2012_files/image091.jpg](Setup-Windows-Server-2012_files/image091.jpg)

# Setup IIS FTP Site
1. [Windows]+[R] Run: `inetmgr.exe`
1. Select folder sites
1. Right Click on list panel
1. FTP-site toevoegen  
![Setup-Windows-Server-2012_files/image093.jpg](Setup-Windows-Server-2012_files/image093.jpg)  
  - FTP-sitenaam: `aim`  
  - Fysiek pad: `D:\aim`
1. Volgende  
![Setup-Windows-Server-2012_files/image095.jpg](Setup-Windows-Server-2012_files/image095.jpg)  
  - IP-adres: IP address of server  
  - SSL: Geen SSL
1. Volgend  
![Setup-Windows-Server-2012_files/image097.jpg](Setup-Windows-Server-2012_files/image097.jpg)
1. Voltooien

# Setup IIS Web Platform
1. Setup: `WebPlatformInstaller_x64_en-US.msi`  
![Setup-Windows-Server-2012_files/image099.jpg](Setup-Windows-Server-2012_files/image099.jpg)
# Setup IIS PHP 7.2
![Setup-Windows-Server-2012_files/image101.jpg](Setup-Windows-Server-2012_files/image101.jpg)
# Setup PHP ini file
1. Open notepad als administrator
1. Ga naar `c:\Program Files\PHP\{version}`

```
[WebPIChanges]
error_log=C:\Windows\temp\PHP72x64_errors.log
upload_tmp_dir=D:\php\temp
session.save_path=D:\php\session
```

1. maak mappen aan op `d:\php`
1. Open php.ini
1. Wijzig volgende settings
1. `upload_max_filesize = 20M`
Voeg volgende parametsr toe
1. `memory_limit = -1`
1. `post_max_size = 20M`
![Setup-Windows-Server-2012_files/image103.jpg](Setup-Windows-Server-2012_files/image103.jpg)

# Setup IIS PHP 7.3.1
1. [Windows]+[R] Run: `inetmgr.exe`
1. Selecteer server
1. Midden panel, groep Beheer (bovenaan)
1. Run **Web Platform Installer**
1. Search **PHP 7.3.1**

PHP.INI

```
; Add SameSite
attribute to cookie to help mitigate Cross-Site Request Forgery (CSRF/XSRF)
; Current
valid values are &quot;Lax&quot; or &quot;Strict&quot;
```
- https://tools.ietf.org/html/draft-west-first-party-cookies-07

- `session.cookie_samesite = Lax`

1. Select **PHP 7.3.1 (x64)**
![Setup-Windows-Server-2012_files/image105.jpg](Setup-Windows-Server-2012_files/image105.jpg)
1. **Install**
1. **I Accept**
1. Search **PHP v7.3**
1. Select **Microsoft Drivers 5.6 (x64) for PHP v7.3 for SL server in IIS**
![Setup-Windows-Server-2012_files/image107.jpg](Setup-Windows-Server-2012_files/image107.jpg)
1. **Install**
1. **I Accept**
![Setup-Windows-Server-2012_files/image109.jpg](Setup-Windows-Server-2012_files/image109.jpg)
1.   
![Setup-Windows-Server-2012_files/image111.jpg](Setup-Windows-Server-2012_files/image111.jpg)
1. Machine opnieuw opstarten
1. [Windows]+[R] Run: `inetmgr.exe`
1. Run **Web Platform Installer**
![Setup-Windows-Server-2012_files/image113.jpg](Setup-Windows-Server-2012_files/image113.jpg)
1. Finish

# Setup IIS PHP 5.6.31
1. [Windows]+[R] Run: `inetmgr.exe`
1. Run **Web Platform Installer**
1. Search **PHP 5.6.31**
1. Select **PHP 5.6.31**
1. **Install**
1. **I Accept**

# Setup MSSQL Server 2012
1. Download MSSQL 2012 Setup files
1. Maak gebruiker `aim`
1. Maak databases en restore databases
1. Koppel gebruik aim als eigenaar aan database

## Setup SQL Server Configuration Manager

Setup MSSQL zodat er een remote verbinding gemaakt kan worden vanuit applicaties.

1. [Windows]+[R] Run: `SQLServerManager11.msc`
1. Locate: **SQL Server Network Configuration** / **Protocols for SQLEXPRESS**
1. Zet **Named Pipes** op **Enabled**
1. Zet **TCP/IP** op **Enabled**  
![Setup-Windows-Server-2012_files/image115.jpg](Setup-Windows-Server-2012_files/image115.jpg)
1. Properties TCP/IP
1. Set Port=1433  
![Setup-Windows-Server-2012_files/image117.jpg](Setup-Windows-Server-2012_files/image117.jpg)
1. SQL Server Services  
![Setup-Windows-Server-2012_files/image119.jpg](Setup-Windows-Server-2012_files/image119.jpg)
1. Open SQL Server Browser  
![Setup-Windows-Server-2012_files/image121.jpg](Setup-Windows-Server-2012_files/image121.jpg)
1. Set Start mode op automatic
1. Start SQL Server Browser  
![Setup-Windows-Server-2012_files/image123.jpg](Setup-Windows-Server-2012_files/image123.jpg)

## Make SQL server named instance the default instance
1. Ga naar **SQL Server Configuratie Manager**  
![Setup-Windows-Server-2012_files/image125.jpg](Setup-Windows-Server-2012_files/image125.jpg)
1. **TCP Dynamic Ports** veranderen in **1433**
1. **TCP Port** veranderen in **1433**  
![Setup-Windows-Server-2012_files/image127.jpg](Setup-Windows-Server-2012_files/image127.jpg)

# Setup NodeJS
1. Browser Chrome URL [https://nodejs.org/en/](https://nodejs.org/en/)
1. Download versie 10.15.3 LTS
1. Setup NodeJS

## Pas config aan

Command prompt `config set prefix c:\aim\www\aim\v1\api\node`

## Setup wss
1. Cmd

```cmd
Cd \aim\wss
Npm init
Voer gegevens in
Npm install mssql
Npm install ws
```

## Setup mqtt mosca
```cmd
Cd \aim\wss
Npm init
Voer gegevens in
Npm install mssql
Npm install mosca –save
Npm audit fix
```

1. [http://www.hivemq.com/demos/websocket-client/](http://www.hivemq.com/demos/websocket-client/)
1. Host:aliconnect.nl, Port:1884

## Setup node SNMP Service
1. Npm install snmp-native

## Setup node Modbus Service
1. Npm install jsmodbus
1. Npm install mssql
1. Npm install websocket

# Start Aim WSS
1. [Windows]+[E] Explorer
1. Locatie: `\aim\wss\`
1. Run: `https.bat`
![Setup-Windows-Server-2012_files/image129.jpg](Setup-Windows-Server-2012_files/image129.jpg)

# Controleer
Web Socket Server SSL Certificaat
1. Start browser op PC
1. URL [https://www.digicert.com/help/](https://www.digicert.com/help/)
1. Voer in wss.aliconnect.nl:444 en check server  
![Setup-Windows-Server-2012_files/image131.jpg](Setup-Windows-Server-2012_files/image131.jpg)

# Controleer Website
1. Open browser
1. URL [https://aliconnect.nl/aim/v1/](https://aliconnect.nl/aim/v1/)

# Setup taakplanner

1. ![Setup-Windows-Server-2012_files/image133.jpg](Setup-Windows-Server-2012_files/image133.jpg)
1. ![Setup-Windows-Server-2012_files/image135.jpg](Setup-Windows-Server-2012_files/image135.jpg)
1. ![Setup-Windows-Server-2012_files/image137.jpg](Setup-Windows-Server-2012_files/image137.jpg)
1. ![Setup-Windows-Server-2012_files/image139.jpg](Setup-Windows-Server-2012_files/image139.jpg)
1. ![Setup-Windows-Server-2012_files/image141.jpg](Setup-Windows-Server-2012_files/image141.jpg)
1. ![Setup-Windows-Server-2012_files/image143.jpg](Setup-Windows-Server-2012_files/image143.jpg)
1. ![Setup-Windows-Server-2012_files/image145.jpg](Setup-Windows-Server-2012_files/image145.jpg)
