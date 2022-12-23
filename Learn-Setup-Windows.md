# Windows

## Windows Identificatie
  1. Open het configuratiescherm.
      ![windows window control](img/windows-control-panel.png)
  1. Selecteer de optie **System**.
      ![windows window system](img/windows-system.png)
  1. Selecteer de optie **Advanced system settings** en vervolgens de tab **Computer Name**.
      ![PanelPc install 7](img/panelpc004.png)
  1. Voer als **Computer description** in: `Monitoringsysteem Baanstation X` (X = betreffende baanstation naam, zie onderstaand voorbeeld)
      ![PanelPc install 8](img/panelpc005.png)
  1. Klik op de knop **Change...**.
      ![PanelPc install 9](img/panelpc006.png)
  1. Voer als computer naam `SYS_MON_X` (X = betreffende baanstation naam).
  1. Voer als workgroup in `MONITORING`.
  1. Klik vervolgens op **OK**.
      ![PanelPc install 10](img/panelpc007.png)
  1. Klik op **OK**.
      ![PanelPc install 11](img/panelpc008.png)
  1. Klik op **OK**.
      ![PanelPc install 12](img/panelpc009.png)
  1. Klik op **Apply**.
      ![PanelPc install 13](img/panelpc010.png)
  1. Klik op **Restart Now**.

## Windows Netwerk Identificatie
  1. Open het configuratiescherm.
      ![windows window control](img/windows-control-panel.png)
  1. Selecteer de optie **System**.
      ![windows window system](img/windows-system.png)
  1. Selecteer de optie **Advanced system settings** en vervolgens de tab **Computer Name**.
      ![PanelPc install 04](img/panelpc004.png)
  1. Klik op de knop **Network ID...**.
      ![PanelPc install 11](img/panelpc011.png)
  1. Selecteer de eerste optie en klik op **Next**.
      ![PanelPc install 12](img/panelpc012.png)
  1. Selecteer de tweede optie en klik op **Next**.
      ![PanelPc install 13](img/panelpc013.png)
  1. Voer als **Workgroup** in: `MONITORING`. Klik op **Next**.
  1. Klik op **Finish**.
      ![PanelPc install 14](img/panelpc014.png)
  1. Klik op **Apply**.
      ![PanelPc install 15](img/panelpc015.png)
  1. Klik op **Restart Now**.

## Windows Netwerk Interface
  1. Open het configuratiescherm.
      ![windows window control](img/windows-control-panel.png)
  1. Selecteer de optie **Network and Sharing Center**.
      ![PanelPc install 16](img/panelpc016.png)
  1. Selecteer de optie **Change adapter settings**.
      ![PanelPc install 17](img/panelpc017.png)

      De beschikbare **Network Connections** worden getoond. De Panel PC is standaard voorzien van twee netwerk interfaces. De eerste netwerk interface is bestemd voor het koppelen van de Panel PC aan het monitoring netwerk. De tweede netwerk interface is bestemd voor het koppelen van de Panel PC aan het ACSM netwerk. De netwerk interfaces dienen als volgt geconfigureerd te worden:

      | Interface | Naam                        |
      | --------- | --------------------------- |
      | 1         | LAN_A_INTERNAL (MONITORING) |
      | 2         | LAN_B_EXTERNAL (ACSM)       |


  1. Netwerk interface naam instellen
      ![PanelPc install 18](img/panelpc018.png)
  1. Klik met de rechtermuisknop op de netwerk interface en selecteer de optie **Rename**. Pas de naam van de netwerk interfaces aan.
  1. Netwerk IP adressen instellen
      ![PanelPc install 19](img/panelpc019.png)
  1. Klik met de rechtermuisknop op de netwerk interface en selecteer de optie **Properties**.
      ![PanelPc install 20](img/panelpc020.png)
  1. Selecteer het item **Internet Protocol Version 4 (TCP/Ipv4) en klik op de knop** Properties'.
      ![PanelPc install 21](img/panelpc021.png)
  1. Klik op de optie **Use te following IP address** en voer de volgende gegevens in:

      | Interface | IP address   | Subnet mask   | Default gateway |
      | --------- | ------------ | ------------- | --------------- |
      | 1         | 192.168.2.7  | 255.255.255.0 | -               |
      | 2         | 172.26.90.25 | 255.255.0.0   | -               |

  1. Netwerk configuratie voor de interface met het monitoring netwerk.
      ![PanelPc install 22](img/panelpc022.png)
  1. Klik vervolgens op **OK** en daarna op **Close**.

## Windows USB interfaces
  Vanuit Cybersecurity optiek dienen de USB poorten van de Panel PC ingesteld te worden dat het gebruik van USB opslag media niet mogelijk is. Doorloop de onderstaande stappen om dit te realiseren.

  1. Open het Run venster door gelijktijdig toets Windows-Logo en toets R in te drukken.
      ![PanelPc install 23](img/panelpc023.png)
  1. Voer de opdracht **regedit** in en druk op de knop **OK**.
      ![PanelPc install 24](img/panelpc024.png)
  1. Ga naar de sleutel `HKEY_LOCAL_MACHINE\CurrentControlSet\Services\USBSTOR`.
      ![PanelPc install 25](img/panelpc025.png)
  1. Selecteer de waarde **Start** en vraag middels een dubbelklik het edit venster op.
      ![PanelPc install 26](img/panelpc026.png)
  1. Wijzig de waarde **Start** van 3 naar 4 middels het edit venster.
      ![PanelPc install 27](img/panelpc027.png)
  1. Sluit de registry editor.
      ![PanelPc install 28](img/panelpc028.png)
  1. Controleer of een aangesloten USB opslag medium niet herkend wordt door Windows, door de Windows Explorer te openen waarin geen USB opslag medium zichtbaar mag zijn.
      ![PanelPc install 29](img/panelpc029.png)

## Windows Accounts aanmaken
  1. Voer het tranzwiz.exe bestand uit.
      ![PanelPc install 194](img/panelpc194.png)
  1. Ga akkoord om transwiz te installeren.
      ![PanelPc install 195](img/panelpc195.png)
  1. Launch Tranzwiz.
      ![PanelPc install 196](img/panelpc196.png)
  1. Om de account data over te zetten kies **I have data I want to transfer to this computer** en volgende.
      ![PanelPc install 197](img/panelpc197.png)
  1. Selecteer het dynniq account.
      ![PanelPc install 198](img/panelpc198.png)
  1. Voer `MONITORING` in als domain en deselecteer **Set as default logon**.
  1. Doe hetzelfde voor Schiphol, maar met selecteer **Set as default logon**.

## Windows Mappen aanmaken
  1. ([Windows]+[R]): `cmd`
      ```command
      md \aim
      md \aim\www
      md \aim\www\aim
      md \aim\www\sites
      md \sql
      md \sql\aim
      md \sql\dms
      md \sql\bak
      md \github
      md \github\schiphol-nl
      md \github\schiphol-nl\schiphol-nl.station
      ```
  1. Creer met gebruik van de Windows Explorer de volgende mappen:
  | Nr. | Map                                                    | Omschrijving                                                              |
  | --- | ------------------------------------------------------ | ------------------------------------------------------------------------- |
  | 1. | C:\\aim                                                | Map waarin het AIM-framework en de Monitoring applicatie wordt opgeslagen |
  | 1. | C:\\aim\\www                                           | Map waarin de webcontent wordt opgeslagen voor de webserver toepassing    |
  | 1. | C:\\aim\\www\\aim                                      | Map waarin het AIM-framework wordt opgeslagen                             |
  | 1. | C:\\aim\\www\\sites                                    | Map waarin de Monitoring applicatie wordt opgeslagen                      |
  | 1. | C:\\sql                                                | Map waarin de SQL databases worden opgeslagen                             |
  | 1. | C:\\sql\\aim                                           | Map waarin de AIM database wordt opgeslagen                               |
  | 1. | C:\\sql\\dms                                           | Map waarin de DMS database wordt opgeslagen                               |
  | 1. | C:\\sql\\bak                                           | Map waarin de SQL database backups worden opgeslagen                      |
  | 1. | C:\\aim\\aliconnect                                    | Map waarin het AIM framework wordt geinstalleerd x                        |
  | 1. | C:\\aim\\aliconnect\\node_modules                      | Map waarin het AIM framework component **aimnode** wordt geinstalleerd x    |
  | 1. | C:\\aim\\aliconnect\\webroot                           | Map waarin de webcontent wordt opgeslagen x                               |
  | 1. | C:\\aim\\aliconnect\\webroot\\sites\\schiphol\\j2\\dms | Map waarin de monitoring applicatie van j2 wordt opgeslagen x             |
  | 1. | C:\\temp                                               | Map waarin tijdelijke bestanden worden opgeslagen                         |

## Windows Regional Settings
  1. Open het configuratiescherm.
      ![windows window control](img/windows-control-panel.png)
  1. Klik met de muis op de optie **Region**.
      ![PanelPc install 44](img/panelpc037.png)
  1. Selecteer op de tab ‘Formats’ de optie **Dutch (Netherlands)**.
      ![PanelPc install 45](img/panelpc038.png)
  1. Selecteer op de tab ‘Location’ de optie **Netherlands**.
      ![PanelPc install 46](img/panelpc039.png)


# Windows Server

## Windows Tijdsynchronisatie
  1. Open het configuratiescherm.
      ![windows window control](img/windows-control-panel.png)
  1. Selecteer de optie **Administrative Tools**.
      ![windows window admin](img/windows-admin-panel.png)
  1. Dubbelklik op de optie **Services**.
      ![PanelPc install 49](img/panelpc049.png)
  1. Selecteer de service **Windows Time** en voer hierop een dubbele linker muisklik uit.
      ![PanelPc install 50](img/panelpc050.png)
  1. Stel onder **Startup type** de waarde **Automatic** in.
      ![PanelPc install 51](img/panelpc051.png)
  1. Klik op de knop **OK** om de instelling door te voeren.
  1. Start een command prompt als administrator.
      ![PanelPc install 52](img/panelpc052.png)
  1. Beantwoord de **User Account Control** melding met **Yes**.
      ![PanelPc install 53](img/panelpc053.png)
  1. Voer het commando **net start w32time** in.
      ![PanelPc install 54](img/panelpc054.png)
  1. Voer het commando **w32tm /register** in.
      ![PanelPc install 55](img/panelpc055.png)
  1. Voer het commando **w32tm /config /update /manualpeerlist:"145.35.88.1 145.35.90.1" /syncfromflags:MANUAL** in.
      ![PanelPc install 56](img/panelpc056.png)
  1. Controleer of de configuratie juist is ingesteld, met het commando **w32tm /query /peers**.
      ![PanelPc install 57](img/panelpc057.png)
  1. De status van de tijdsynchronisatie kan opgevraagd worden met het commando 'w32tm /query /status. Zie onderstaande figuur met het resultaat van een niet en wel gelukte tijdsynchronisatie.
      ![PanelPc install 58](img/panelpc058.png)

      De variabele **Leap Indicator** krijgt de waarde 3 als de tijdsynchronisatie niet is gelukt en de waarde 0 als de tijdsynchronisatie wel is gelukt.

  1. De tijdsynchronisatie kan geinitieerd worden door het commando **w32tm /resync /rediscover**.

      Resultaat bij succesvolle resync.

      ![PanelPc install 58](img/panelpc058.png)

      Resultaat bij falende resync.

      ![PanelPc install 59](img/panelpc059.png)

## Windows Time Sync
  1. Dubbelklik op de optie **Services**.  ([Windows]+[R] Run: `services.msc`)
  1. Selecteer de service **Windows Time** en voer hierop een dubbele linker muisklik uit.
  1. Stel onder **Startup type** de waarde **Automatic** in.
  1. Klik op de knop **OK** om de instelling door te voeren.
  1. Start een command prompt als administrator.
  1. Beantwoord **de User Account Control** melding met **Yes**.
  1. Voer het commando `net start w32time` in.
      ```
      net start w32time
      ```
  1. Voer het commando `w32tm /register` in.
      ```
      w32tm /register
      ```
  1. Voer het commando
      ```
      w32tm /config /update /manualpeerlist:"145.35.88.1 145.35.90.1" /syncfromflags:MANUAL
      w32tm /config /update /manualpeerlist:"0.pool.ntp.org 1.pool.ntp.org 2.pool.ntp.org 3.pool.ntp.org" /syncfromflags:MANUAL
      ```
  1. Controleer of de configuratie juist is ingesteld, met het commando `w32tm /query /peers`.
  1. De status van de tijdsynchronisatie kan opgevraagd worden met het commando `w32tm /query /status`. Zie onderstaande figuur met het resultaat van een niet en wel gelukte tijdsynchronisatie. De variabele `Leap Indicator` krijgt de waarde `3` als de tijdsynchronisatie niet is gelukt en de waarde `0` als de tijdsynchronisatie wel is gelukt.
  1. De tijdsynchronisatie kan geinitieerd worden door het commando `w32tm /resync /rediscover`.

  Resultaat bij succesvolle resync.

  Resultaat bij falende resync.

## Windows Firewall Settings
  De volgende Firewall settings (Rules) dienen toegepast te worden.

  | Nr. | Direction | Type | Protocol | Port(s)          | Action | Apply | Name      |
  | --- | --------- | ---- | -------- | ---------------- | ------ | ----- | --------- |
  | 1. | Inbound   | Port | TCP      | 30400            | Allow  | All   | SOAP      |
  | 1. | Inbound   | Port | TCP      | 1433, 1434       | Allow  | All   | MSSQL_TCP |
  | 1. | Inbound   | Port | UDP      | 1434             | Allow  | All   | MSSQL_UDP |
  | 1. | Inbound   | Port | TCP      | 81, 82, 444, 445 | Allow  | All   | WSS       |

  Onderstaand de uitleg voor het aanmaken van rule 1 (SOAP). De overige rules kunnen op gelijke wijze aangemaakt worden.

  1. Open het configuratiescherm.
      ![windows window control](img/windows-control-panel.png)
  1. Selecteer de optie **Administrative Tools**.
      ![windows window admin](img/windows-admin-panel.png)
  1. Dubbelklik op de optie **Windows Defender Firewall with Advanced Security**.
      ![PanelPc install 60](img/panelpc060.png)
  1. Selecteer in het navigatievenster de optie **Inbound Rules**, open het context menu met een rechter muisklik, kies de optie **New Rule...**.
      ![PanelPc install 61](img/panelpc061.png)
  1. Selecteer als Rule Type **Port**.
      ![PanelPc install 62](img/panelpc062.png)
  1. Klik op de knop **Next**.
  1. Selecteer als protocol **TCP** en definieer bij **Specific local ports** de waarde **30400**.
      ![PanelPc install 63](img/panelpc063.png)
  1. Klik op de knop **Next**.
  1. Selecteer als **Action** de optie **Allow the connection**.
      ![PanelPc install 64](img/panelpc064.png)
  1. Klik op de knop **Next**.
  1. Laat de **Rule** gelden voor alle netwerk profielen.
      ![PanelPc install 65](img/panelpc065.png)
  1. Klik op de knop **Next**.
  1. Geef de **Rule** en naam en optioneel een omschrijving.
      ![PanelPc install 66](img/panelpc066.png)
  1. Klik op de knop **Finish**.
  1. Nadat alle rules zijn aangemaakt is dit zichtbaar zoals getoond in onderstaande figuur.
      ![PanelPc install 67](img/panelpc067.png)
  1. Zet de volgende voorgedefinieerde Inbound Rule(s) op Enable.
  1. File and Printer Sharing (Echo Request – ICMPv4-In). Hiermee wordt het mogelijk om de computer te kunnen pingen.
      ![PanelPc install 68](img/panelpc068.png)

## Windows Remote Desktop Settings
  1. Open het configuratiescherm.
      ![windows window control](img/windows-control-panel.png)
  1. Selecteer de optie **System**.
      ![windows window system](img/windows-system.png)
  1. Selecteer de optie **Advanced system settings** en vervolgens de tab **Remote**.
      ![PanelPc install 69](img/panelpc069.png)
  1. Pas de settings aan zoals weergegeven in onderstaande figuur.
      ![PanelPc install 70](img/panelpc070.png)
  1. Klik op de knop **OK**.

## Windows Automatisch inloggen
  De panel PC dient ingesteld te worden dat er automatisch wordt ingelogd. Het account **Operator** wordt gebruikt als de gebruiker die automatisch wordt ingelogd bij opstarten van de panel PC. Om dit te configureren dienen onderstaande stappen uitgevoerd te worden.
  1. Open het Run venster door gelijktijdig toets Windows-Logo en toets R in te drukken.
  1. Voer de opdracht **Netplwiz** in en druk op de knop **OK**.
  1. Selecteer de user **Operator**.
  1. De-selecteer de optie **Users must enter a user name and password to use this computer**.
  1. Klik op de knop **OK**.
  1. Voer het betreffende password in (Schiphol) voor de gebruiker **Operator** en klik op de knop **OK**.
  1. Start de pc opnieuw op en controleer of er automatisch wordt ingelogd als **Operator**.

## Windows Edge vensters uitschakelen
  De panel PC dient ingesteld te worden dat er geen Windows Edge vensters opgevraagd kunnen worden. Dit geschiedt door dit uit te schakelen binnen de Local Group Policy Editor. Doorloop de onderstaande stappen om dit in te stellen.
  1. Open het Run venster door gelijktijdig toets Windows-Logo en toets R in te drukken.
  1. Voer de opdracht **gpedit.msc** in en druk op de knop **OK**.
  1. Ga naar de optie **Allow edge swipe** die te vinden is onder **Computer Configuration > Administrative Templates > Windows Components > Edge UI**.
  1. Dubbelklik op de optie **Allow edge swipe**.
  1. Selecteer **Disabled**
  1. Klik op de knop **OK**.
  1. Sluit de Local Group Policy Editor door te klikken op het kruisje. 4.3.3 Windows Sneltoetsen uitschakelen De panel PC dient ingesteld te worden dat er geen Windows sneltoetsen gebruikt kunnen worden. Doorloop de onderstaande stappen om dit in te stellen.
  1. Open het Run venster door gelijktijdig toets Windows-Logo en toets R in te drukken.
  1. Voer de opdracht **gpedit.msc** in en druk op de knop **OK**.
  1. Ga naar de optie **Turn off Windows Key hotkeys** die te vinden is onder **User Configuration > Administrative Templates > Windows Components > File Explorer**.
  1. Dubbelklik op de optie **Turn off Windows Key hotkeys**.
  1. Selecteer **Enabled**.
  1. Klik op de knop **OK**.

## Windows Notificaties uitschakelen
  De panel PC dient ingesteld te worden dat er geen Windows Notificaties getoond worden. Doorloop de onderstaande stappen om dit in te stellen.

  > Afhankelijk van de Windows versie kunnen er verschillen zijn in de mogelijke Windows settings. Het kan zijn dat een Setting zoals beschreven in dit document, niet aanwezig is.

  1. Open het Settings venster, vanuit het Start menu en de keuze Settings.
  1. Selecteer de optie **System**.
  1. Selecteer de optie **Notificaties & actions**.
  1. Stel de optie **Get notifications from apps and other senders** in op **Off**.
  1. Stel de optie **Get tips, tricks, and suggestions as you use Windows** in op **Off**.'
  1. Stel de optie **Show me the Windows welcome ....** in op **Off**.'

## Windows Update Settings
  Bij het inrichten van de panel PC dienen de laatste Windows Updates binnengehaald te worden. Dit dient te gebeuren nadat alle benodigde software is geinstalleerd, omdat dan de gerelateerde updates bepaald kunnen worden.

  Wanneer de meest recente Windows Updates zijn geinstalleerd, dient de Windows Update service uitgeschakeld te worden. Dit om te voorkomen dat Windows Update bijvoorbeeld automatisch nieuwe updates binnen gaat halen (dat is alleen mogelijk als een internet verbinding beschikbaar is) en dat de panel PC automatisch wordt herstart. Doorloop de volgende stappen om de Windows Update service uit te schakelen.

  1. Open het configuratiescherm.
      ![windows window control](img/windows-control-panel.png)
  1. Selecteer de optie **Administrative Tools**.
      ![windows window admin](img/windows-admin-panel.png)
  1. Start de **Services** door een dubbele linker muisklik.
  1. Zoek in de lijst de service **Windows Update** op.
  1. Open de Windows Update eigenschappen door een dubbele klik met de linkermuisknop.
  1. Wijzig het **Startup type** naar de waarde **Disabled**.
  1. Indien de service is opgestart (Service status = Running), kan de service gestopt worden door te klikken op de knop **Stop**.
  1. Klik vervolgens op de knop **OK** om de configuratie van de Windows Update service te voltooien.

## Windows High Performance
  1. Run ([Windows]+[R]): `powercfg.cpl`
  1. Select **Hoge prestaties**

## Windows Enable Basic Authentication on folder

## Windows Server 2012
  1. Add user in windows with password.
  1. On the taskbar, click **Server Manager**.
  1. In **Server Manager**, click the **Manage** menu, and then click **Add Roles and Features**.
  1. In the **Add Roles and Features** wizard, click **Next**. Select the installation type and click **Next**. Select the destination server and click **Next**.
  1. On the **Server Roles** page, expand **Web Server (IIS)**, expand **Web Server**
  1. expand **Security**.
  1. select **URL Authorization**.
      ![URL Authentication](https://docs.microsoft.com/en-us/iis/configuration/system.webServer/security/authorization/index/_static/image2.png)
  1. select **Basic Authentication**.
      ![Basic Authorization](https://docs.microsoft.com/en-us/iis/configuration/system.webserver/security/authentication/basicauthentication/_static/image2.png)
  1. Click **Next**.
  1. On the **Select features** page, click **Next**.
  1. On the **Confirm installation selections** page, click **Install**.
  1. On the **Results** page, click **Close**.

## Windows SNMP Service
  Setup Windows SNMP Service
  1. Run `Programmas en onderdelen`
  1. `Windows onderdelen in- of uitschakelen`
  1. `/Type installatie`: `Installatie die opde functie ...`
  1. `Volgende`
  1. `/Selectie van de server`: select server
  1. `Volgende`
  1. Onderdelen: `SNMP-service`
  1. `Volgende`
  1. `Sluiten`
  1. Run ([Windows]+[R]): `services.msc` als administrator
  1. Navigate to the properties of the `SNMP service`
  1. Select `Automatic` as startup type. The service always runs, even after turning your computer off and on again.
  1. For monitoring purposes, select all of the services on the `Agent` tab to have all SNMP values available. *Let op, eerst service afsluiten, anders zie je de tabs niet*
  1. Eigenschappen van SNMP Service
    1. Tab `Beveiliging`
        1. Verificatie-trap verzetten
        1. SNMP-pakketten alleen van deze hosts accepteren: `localhost`
            1. Configuratie van de SNMP-Service
                1. Community-rechten: `ALLEEN-LEZEN`
                1. Community-naam: `{{community-name}}`
    1. Tab 'Agent`
        1. Contactpersoon: `Naam`
        1. Locatie: `Plaats`
        1. Service: `alles aanvinken`

  > For example, add the community name public with READ ONLY rights and accept SNMP packets from at least the address of your monitoring server



# IIS
    Als webserver kan gebruik gemaakt worden van Internet Information Services

## IIS Basis software installatie
  1. Open het configuratiescherm.
      ![windows window control](img/windows-control-panel.png)
  1. Selecteer de optie **Programs and Feature**.
      ![PanelPc install 76](img/panelpc076.png)
  1. Selecteer **Turn Windows features on or off**.
      ![PanelPc install 77](img/panelpc077.png)
  1. Selecteer de optie **Internet Information Services**.
      ![PanelPc install 78](img/panelpc078.png)
  1. Klap de boom uit en selecteer de optie **CGI**.
      ![PanelPc install 199](img/panelpc199.png)
  1. Klik vervolgens op **OK**.
  1. De installatie van **Internet Information Services** zal uitgevoerd worden.
      ![PanelPc install 79](img/panelpc079.png)
  1. Na afronding van de installatie verschijnt de knop **Close**. Klik hierop.
  1. Onder de **Administrative Tools** is de **Internet Information Services (IIS) Manager** toegevoegd.
      ![PanelPc install 80](img/panelpc200.png)

## IIS software installatie
  Voor de Internet Information Server dienen aanvullende software bibliotheken geinstallleerd te worden. De installatie hiervan wordt middels de Web Platform Installer uitgevoerd. In onderstaande tabel een overzicht van te installeren software bibliotheken. In opvolgende paragrafen staat de installatie ervan verder beschreven.

  Opmerking: 32-bits besturingssysteem: x86 software bibliotheken installeren 64-bits besturingssysteem: x64 software bibliotheken installeren

  | Nr. | Software bibliotheek                                           | Released  |
  | --- | -------------------------------------------------------------- | --------- |
  | 1.  | PHP 7.2.14 (x64)                                               | 28-3-2018 |
  | 1.  | Windows Cache Extension 2.0 (x64) for PHP 7.2                  | 6-7-2018  |
  | 1.  | PHP 7.2.14 (x86)                                               | 28-3-2018 |
  | 1.  | Windows Cache Extension 2.0 (x86) for PHP 7.2                  | 6-7-2018  |
  | 1.  | Microsoft Drivers 5.6 (x64) for PHP v7.2 for SQL Server in IIS | 21-2-2019 |
  | 1.  | Microsoft Drivers 5.6 (x86) for PHP v7.2 for SQL Server in IIS | 21-2-2019 |
  | 1.  | URL Rewrite 2.0                                                |           |

  Nieuwe framework versie

  | Nr. | Software bibliotheek                                                                                                 | Opmerking |
  | --- | -------------------------------------------------------------------------------------------------------------------- | --------- |
  | 1.  | PHP 7.3.x (x86/x64)                                                                                                  |           |
  | 1.  | Windows Cache Extension 2.0 (x86/x64) for PHP 7.3.x | Wordt automatisch geinstalleerd met installatie van PHP 7.3.x.   |           |
  | 1.  | Microsoft Drivers 5.6 (x86/x64) for PHP v7.1. for SQL Server in IIS                                                  |           |
  | 1.  | URL Rewrite 2.0 | Wordt niet via de Web Platform Installer geinstalleerd, maar door het uitvoeren van een exe bestand. |           |




## IIS instellen toegang toestaan alleen voor specifiek IP adres
1. Control Panel > Programs and Features > Turn Windows features on or off > Internet Information Services > World Wide Web Services > Security
1. [x] **IP Security**
1. Open IIS
1. Folder Log
1. **Beperkingen voor IP-adr...**
1. Acties > **Functie-instellingen bewerken**
1. Toegang voor niet-opgegeven klanten: Weigeren
1. Acties > **Toegestane vermelding toevoegen**
1. Specifiek IP-adres: x.x.x.x



## IIS Web Platform Installer
  1. https://www.microsoft.com/web/downloads/platform.aspx
  1. Setup: `WebPlatformInstaller_x64_en-US.msi`

  1. Installeer de Web Platform Installer door het installatiebestand uit te voeren.
      ![PanelPc install 80](img/panelpc080.png)
  1. Accepteer de License Agreement
      ![PanelPc install 81](img/panelpc081.png)
  1. Klik vervolgens op de knop **Install**.
  1. Beantwoord de **User Account Control** melding met **Yes**.
      ![PanelPc install 82](img/panelpc082.png)
  1. De installatie wordt uitgevoerd.
      ![PanelPc install 83](img/panelpc083.png)
  1. Klik op de knop **Finish** om de installatie af te ronden.
      ![PanelPc install 84](img/panelpc084.png)
  1. De Web Platform Installer is opgenomen in de **Internet Information Services (IIS) Manager**.
      ![PanelPc install 85](img/panelpc085.png)

## IIS Configureren Default Web Site
  1. Open het configuratiescherm.
      ![windows window control](img/windows-control-panel.png)
  1. Selecteer de optie **Administrative Tools**.
      ![windows window admin](img/windows-admin-panel.png)
  1. Start de **Internet Information Services (IIS) Manager** door een dubbele muisklik.
  1. Ga naar **Default Web Site** in het Connections venster (uitklappen).
  1. Klik binnen het **Actions** venster op **Basic Settings...**.
  1. Wijzig het pad naar C:\aim\www
  1. Klik vervolgens op **OK**.

## IIS Configureren Site bindings
  1. Open het configuratiescherm.
      ![windows window control](img/windows-control-panel.png)
  1. Selecteer de optie **Administrative Tools**.
      ![windows window admin](img/windows-admin-panel.png)
  1. Start de **Internet Information Services (IIS) Manager** door een dubbele muisklik.
  1. Ga naar **Default Web Site** in het Connections venster (uitklappen).
  1. Klik binnen het **Actions** venster op **Bindings**.
  1. Vul de **Bindings** in zoals weergegeven in de figuur.
  1. Klik vervolgens op **Close**. 4.2.3 Configureren DefaultAppPool
  1. Selecteer de optie **Administrative Tools**.
      ![windows window admin](img/windows-admin-panel.png)
  1. Start de **Internet Information Services (IIS) Manager** door een dubbele muisklik.
  1. Ga in het Connections venster naar **Application Pools** en klik hierop.
  1. Selecteer **DefaultAppPool** en kies vervolgens in het Actions venster de optie **Advanced Settings**.
  1. Selecteer de optie **Process Model – Identity** en klik op de knop met **...**.
  1. Selecteer vervolgens bij **Built-in account** de optie **NetworkService**.
  1. Klik vervolgens op de knop **OK**.
  1. Klik vervolgens op de knop **OK** om het venster **Advanced Settings** te sluiten.

## IIS Configureren Override Mode for Handlers
  Doorloop de volgende stappen om de **override mode for handlers** te configureren.

  1. Open een Windows File Explorer en ga naar de map C:\Windows\System32\inetsrv\config.
  1. Klik op de knop **Continue** om toegang te krijgen tot deze map.
  1. Open het bestand **applicationHost.config** met Notepad.
  1. Zoek naar de tekst **handlers**.
  1. Wijzig de parameter **overrideModeDefault="Deny"** in **overrideModeDefault="Allow"**
  1. Zoek naar de tekst **GET**.
  1. Wijzig de parameter `GET,HEAD,POST` in `GET,HEAD,POST,PUT,DELETE`.
  1. Sla de wijzigingen op.

## IIS Override mode voor handlers
  Override mode staat standaard op Deny. Deze mode is nodig zodat de Web.config code werkt voor het blokkeren van executabel files in de shared folder.

  1. Run `[Windows]`+`[R]`: `inetmgr.exe`
  1. Folder `Server/Sites/Default Web Site`
  1. Open `IIS/Handlertoewijzingen`
  1. Open `Ingeschakeld/php-x.x.x`
  1. Plaats uitvoerbaarbestand tussen quotes, van `C:\Program Files\PHP\vx.x\php-cgi.exe` in `"C:\Program Files\PHP\vx.x\php-cgi.exe"`
  1. Open `Aanvraagbeperkingen`
  1. Tab `Termen`
  1. Selecteer `Alle termen`
  1. `OK`
  1. `OK`
  1. Vraag `Wilt u een ... FastCGI-toepassing`. Kies `Ja`

  <!--
  1. `Windows`+`E` Open File Explorer
  1. Locatie: `%windir%\System32\inetsrv\config\`
      1. Systeem vraagt wellicht of je toegang wilt tot deze map, bevestig dit
  1. Open: `applicationHost.config` (met Atom of Notepad)
  1. find `handlers`
  1. Wijzig `Deny` naar `Allow` `<section name="handlers" overrideModeDefault="Allow" />`
  1. find `GET`,
  1. Change all instances to `GET,HEAD,POST in GET,HEAD,POST,PUT,DELETE,PATCH`
  1. Save file `CTRL`+`S`
  1. Close editor `ALT`+`F4`
  1. Restart IIS -->

## IIS Mime Type
  1. Run `[Windows]`+`[R]`: `inetmgr.exe`
  1. Folder `/Verbindingen/server`
  1. Listitem `/IIS/MIME-typen`
  1. Add MIME-type Extension: `md`, MIME-type: `text/plain`
  1. Add MIME-type Extension: `gltf`, MIME-type: `model/gltf_binary`
  1. Add MIME-type Extension: `glb`, MIME-type: `model/glb_binary`
  1. Add MIME-type Extension: `3mf`, MIME-type: `model/3mf_binary`

## IIS Setup Default website
  Voorkom DefaultAppPool probleem
  1. Run ([Windows]+[R]): `inetmgr.exe`
  1. Folder `/Connections/Sites/Website`
  1. `/Geavanceerde instellingen`
  1. `/Procesmodel/Id`: `NetworkService`
  1. `OK`

## IIS IIS
  1. Open your IIS manager
  1. select the directory you want to protect.
  1. Under the **IIS** section select **Authentication** / **Verificatie**.
  1. **Disable Anonymous Auth**.
  1. **Enable** the desired Auth method (usually **Basic Auth**) and it will be valid for this directory only.
  1. Select **Authorisation** / **Authorisatie**
  1. **Change** all users to the required User account.

  Give that user Read, Execute, List Permissions on the directory needed, then login via the newly created user.

## IIS FTP User
  Setup Windows FTP gebruiker
  1. Run ([Windows]+[R]): `compmgmt.msc`
  1. Folder `Systeemwerkset\Lokale gebruikers en groepen\Gebruikers`
  1. Right click list: `Nieuw gebruiker…`
  1. Gebruikersnaam: `Aim`
  1. Volledige naam: `Aim`
  1. Beschrijving: `Aim Gebruiker`
  1. Wachtwoord: `{zie wachtwoordlijst}`
  1. Gebruiker moet wachtwoord bij volgende aanmelding wijzigen: `no`
  1. Wachtwoord verloopt nooit: `yes`
  1. `Maken`

## IIS FTP Site
  1. Run ([Windows]+[R]): `inetmgr.exe`
  1. Folder `/Connections/Sites/Website`
  1. Right cick list panel
  1. `FTP-site toevoegen`
      1. Site-informatie
          1. FTP-sitenaam: `aim`
          1. Fysiek-pad: `D:\aim`
      1. Binding- en SSL-instellingen
          1. FTP-site automatisch starten: `on`
          1. SSL: `Geen SSL`
      1. `Volgend`
      1. `Voltooien`

## IIS URL Rewrite 2.1 verwijderen
  1. De-installeer Rewrite URL 2.1 door het installatiebestand uit te voeren of vanuit het configuratiescherm via de optie Programs and Features, url rewrite selecteren en kiezen voor uninstall.
  1. Selecteer de optie **Remove**.
      ![PanelPc install 106](img/panelpc106.png)
  1. Beantwoord de **User Account Control** melding met **Yes**.
      ![PanelPc install 107](img/panelpc107.png)
  1. De de-installatie wordt uitgevoerd.
  1. Klik op de knop **Finish** om de installatie af te ronden.
      ![PanelPc install 108](img/panelpc108.png)

## IIS URL Rewrite 2.0
  Met de installatie van PHP for IIS is eveneens Rewrite URL v2.1 geinstalleerd. Vanwege een **bug** moet Rewrite URL v2.0 gebruikt worden, dat via onderstaande stappen geinstalleerd kan worden.
  1. Installeer Rewrite URL 2.0 door het installatiebestand uit te voeren.
      ![PanelPc install 109](img/panelpc109.png)
  1. Accepteer de License Agreement
  1. Klik vervolgens op de knop **Install**.
      ![PanelPc install 110](img/panelpc110.png)
  1. Beantwoord de **User Account Control** melding met **Yes**.
      ![PanelPc install 111](img/panelpc111.png)
  1. De installatie wordt uitgevoerd.
  1. Klik op de knop **Finish** om de installatie af te ronden.
      ![PanelPc install 112](img/panelpc112.png)
  1. De URL Rewrite is opgenomen in de **Internet Information Services (IIS) Manager**.
      ![PanelPc install 113](img/panelpc113.png)

## IIS URL Rewrite
  1. Run ([Windows]+[R]): https://www.iis.net/downloads/microsoft/url-rewrite
  1. Run ([Windows]+[R]): `rewrite_amd64.msi`
  1. Complete Setup


# PHP
  Op basis van het soort besturingssysteem (32 / 64 bits) dient de overeenkomstige PHP software geinstalleerd te worden. Onderstaand is de x86 versie beschreven. Voor de x64 versie dient dezelfde procedure doorlopen te worden.
  1. Open het configuratiescherm.
      ![windows window control](img/windows-control-panel.png)
  1. Selecteer de optie **Administrative Tools**.
      ![windows window admin](img/windows-admin-panel.png)
  1. Start de **Internet Information Services (IIS) Manager** door een dubbele linker muisklik.
      ![PanelPc install 86](img/panelpc086.png)
  1. Start de **Web Platform Installer** door een dubbele linker muisklik (opmerking: hiervoor is een internet verbinding nodig!).
      ![PanelPc install 87](img/panelpc087.png)
  1. Vul in het zoekveld de term PHP in gevolgd door een Enter.
  1. Selecteer de optie **PHP 7.2.14 (x86 of x64)** en klik op de knop **Add**.
      ![PanelPc install 88](img/panelpc088.png)
  1. Klik vervolgens op de knop **Install**.
      ![PanelPc install 89](img/panelpc089.png)
  1. Klik op de knop **I Accept**. De installatie zal uitgevoerd worden.
      ![PanelPc install 91](img/panelpc091.png)
  1. Na installatie wordt een status venster getoond.
      ![PanelPc install 92](img/panelpc092.png)
  1. De installatie van de PHP Manager for IIS is niet gelukt. Installatie hiervan kan apart worden uitgevoerd.
  1. Klik op de knop **Finish** om het installatieproces af te sluiten. Binnen de Web Platform Installer, onder Products, is zichtbaar dat PHP for IIS is geinstalleerd.
      ![PanelPc install 93](img/panelpc093.png)

## PHP Drivers
  1. Open het configuratiescherm.
      ![windows window control](img/windows-control-panel.png)
  1. Selecteer de optie **Administrative Tools**.
      ![windows window admin](img/windows-admin-panel.png)
  1. Start de **Internet Information Services (IIS) Manager** door een dubbele linker muisklik.
      ![PanelPc install 94](img/panelpc094.png)
  1. Start de **Web Platform Installer** door een dubbele linker muisklik (opmerking: hiervoor is een internet verbinding nodig!).
      ![PanelPc install 99](img/panelpc095.png)
  1. Vul in het zoekveld de term PHP in gevolgd door een Enter.
  1. Selecteer **Microsoft Drivers 5.6 (x64) for PHP v7.2 for SQL Server in IIS** en klik op **Add**.
      ![PanelPc install 100](img/panelpc096.png)
  1. Klik op de knop **Install**.
      ![PanelPc install 101](img/panelpc097.png)
  1. Klik op de knop **I Accept**. De installatie zal uitgevoerd worden.
      ![PanelPc install 102](img/panelpc098.png)
  1. Resultaat bij falende installatie
      ![PanelPc install 103](img/panelpc098.png)
  1. Oorzaak: Er is een conflict met de Microsoft ODBC Driver for SQL Server. Dit kan opgelost worden door deze te de-installeren en weer te installeren. Daarna via de Web Platform Installer de Microsoft Drivers 5.6 ... opnieuw installeren.
  1. Resultaat bij succesvolle installatie
      ![PanelPc install 104](img/panelpc099.png)
  1. Klik op de knop **Finish** om het installatieproces af te ronden. Binnen de Web Platform Installer is nu zichtbaar dat de Microsoft Drivers 5.6 (x64) for PHP v7.2 for SQL Server in IIS zijn geinstalleerd.
      ![PanelPc install 105](img/panelpc100.png)

## PHP
  1. download and run https://github.com/phpmanager/phpmanager/releases

## IIS PHP set index.php as default document
  1. Run ([Windows]+[R]): `inetmgr.exe`
  1. Folder `/Connections/Sites/Website`
  1. Listitem `/Home/Default Document`
  1. Move `index.php` to the top of the list, atleast `index.html`

## PHP 7.3.n
  1. Zoek naar PHP 7.3
  1. `Add`
  1. `Install`

## PHP Setup PHP Manager for IIS
  1. download and run https://github.com/phpmanager/phpmanager/releases

## IIS Setup Microsoft Drivers 5.8 (x64) for PHP v7.4 for SQL Server in IIS
  1. Search for PHP v7.4
  1. Add `Setup Microsoft Drivers 5.8 (x64) for PHP v7.4 for SQL Server in IIS`
  1. Install

## IIS Setup Microsoft Drivers If not working
  1. https://docs.microsoft.com/en-us/sql/connect/php/download-drivers-php-sql-server?view=sql-server-ver15
  1. Or directly download file on https://go.microsoft.com/fwlink/?linkid=2120362
  1. Extract Files
  1. Copy `php_sqlsrv_74_nts_x64.dll` to `C:\Program Files\PHP\v7.4\ext`

## PHP ini file
1. ([Windows]+[R]) Run: `notepad` as administrator
1. Select folder: `c:\Program Files\PHP\{version}`
1. Change file type: `all files`
1. Open: `php.ini`

Change section `[WebPIChanges]`. Use created folder names
```
extension=php_pdo_sqlsrv.dll
extension=php_sqlsrv.dll

extension_dir="C:\Program Files\PHP\v7.3\ext\"
error_log=D:\aliconnect\webroot\log\php_errors.log
upload_tmp_dir=D:\php\temp
session.save_path=D:\php\session


[AIM]
error_log="C:\aliconnect\webroot\log\php_errors.log"
upload_tmp_dir="C:\aliconnect\webroot\log\temp\"
session.save_path="C:\aliconnect\webroot\log\session\"
upload_max_filesize = 20M
session.cookie_samesite = Lax
memory_limit = -1
post_max_size = 20M
extension=php_sqlsrv_74_nts_x64.dll
extension=yaml
```

## PHP YAML

  https://pecl.php.net/package/yaml/2.0.4/windows

  [Kies PHP 7.3 NonThread Safe (NTS) x64](https://windows.php.net/downloads/pecl/releases/yaml/2.0.4/php_yaml-2.0.4-7.4-nts-vc15-x64.zip)

  Kopieer uit zip php_yaml.zip naar C:\Program Files\PHP\v7.3\ext

  Wijzig PHP.ini
  Open notepad mbv `ctrl`+`r` met administrator rechten
  Open `C:\Program Files\PHP\v7.3\php.ini`

  ```
  [ExtensionList]
  ...
  extension=yaml
  ```

  ```
  [WebPIChanges]
  error_log=D:\aliconnect\webroot\log\php_errors.log
  upload_tmp_dir=D:\php\temp
  session.save_path=D:\php\session
  ```


# SQL Server Express
  1. Installeer Microsoft SQL Server Express door het installatiebestand uit te voeren.
      ![PanelPc install 114](img/panelpc114.png)
  1. Beantwoord de **User Account Control** melding met **Yes**.
      ![PanelPc install 115](img/panelpc115.png)
  1. Geef de map C:\temp\SQLEXPR_x64_ENU\ op waarin de installatiebestanden worden uitgepakt.
  1. Klik op de knop **OK** om het installatieproces te vervolgen.
      ![PanelPc install 116](img/panelpc116.png)
  1. De installatiebestanden worden uitgepakt.
      ![PanelPc install 117](img/panelpc117.png)
  1. Het venster **SQL Server Installation Center** zal verschijnen.
  1. Selecteer de optie **New SQL Server stand-alone installation....**
      ![PanelPc install 118](img/panelpc118.png)
  1. Accepteer de License Terms.
  1. Klik vervolgens op de knop **Next**.
      ![PanelPc install 119](img/panelpc119.png)
  1. Selecteer de optie 'Use Microsoft Update to chek for updates (recommended).
  1. Klik vervolgens op de knop **Next**.
      ![PanelPc install 120](img/panelpc120.png)
  1. De installatie wordt vervolgd.
      ![PanelPc install 121](img/panelpc121.png)
  1. Het venster **Install Rules** verschijnt waarop eventuele fouten worden vermeld die het installatieproces onmogelijk maken. Eventuele warnings zijn niet van invloed op het verdere installatieproces
  1. Klik vervolgens op de knop **Next**.
      ![PanelPc install 122](img/panelpc122.png)
  1. Accepteer de standaard locaties waarin de SQL server software wordt geinstalleerd.
  1. Klik vervolgens op de knop **Next**.
  1. Accepteer de standaard naamgeving voor de SQL server.
  1. Klik vervolgens op de knop **Next**.
  1. Accepteer de standaard accounts voor de SQL services. Voor beide services dient als Startup Type Automatic gekozen te worden.
  1. Klik vervolgens op de knop **Next**.
  1. Kies in het venster **Database Engine Configuration** voor de **Authentication Mode** Mixed Mode en vul het standaard Airports team wachtwoord in.
  1. Klik vervolgens op de knop **Next**.
  1. Het installatieproces zal vervolgd worden.
  1. Als het installatieproces is voltooid, wordt een samenvatting weergegeven.
  1. Klik vervolgens op de knop **Close**.

## SQL Server Management Studio
  Vanuit het venster SQL Server Installation Center, kunnen SQL Server Management Tools (SSMS: Sql Server Management Studio) geinstalleerd worden. Een andere optie is om het SSMS installatiebestand uit te voeren. In onderstaande beschrijving staat de procedure waarbij SSMS wordt geinstalleerd vanuit het SQL Server Installation Center, waarbij het SSMS installatiebestand wordt gedownload van de Microsoft website. Wanneer het installatiebestand al beschikbaar is kunnen de stappen 1-2 worden overgeslagen.

  > Microsoft brengt geregeld nieuwe versies uit van SSMS. Voor de monitoring applicatie behoeft geen specifieke versie geinstalleerd te worden, om de monitoring applicatie goed te laten functioneren. SSMS wordt alleen gebruikt voor beheren en onderhouden van de SQL server en daarin aanwezige databases.

  1. Selecteer de optie 'Install SQL Server Management Tools.
  1. Een webpagina wordt geopend, vanwaar SQL Server Management Studio gedownload kan worden.
  1. Klik op de download link. Het downloaden zal worden gestart.
  1. Nadat het downloaden is voltooid, kan de installatie gestart worden door het gedownloade bestand te openen.
  1. Beantwoord de **User Account Control** melding met **Yes**.
  1. Het installatievenster zal verschijnen.
  1. Accepteer de standaard locatie waar de SQL Server Management Studio software geinstalleerd gaat worden en klik op de knop **Install**.
  1. Het installatieproces wordt vervolgd.
  1. Nadat de installatie is uitgevoerd moet de computer herstart worden om het installatieproces te voltooien.
  1. Klik op de knop **Restart**.

## SQL Server Configureren van protocollen Named Pipes en TCP/IP

  1. Start vanuit het Windows menu de SQL Server 2016 Configuration Manager op.
  1. Beantwoord de **User Account Control** melding met **Yes**.
  1. Open SQL Server Network Configuration
  1. Selecteer TCP/IP en dubbelklik hierop.
  1. Selecteer voor Enabled de waarde Yes.
  1. Klik vervolgens op de knop **OK**.
  1. Accepteer de melding door te klikken op de knop **OK**.
  1. Voer dezelfde stappen uit om Named Pipes ook op Enabled te zetten.

## SQL Server Configureren van TCP/IP poort
  1. Start vanuit het Windows menu de SQL Server 2016 Configuration Manager op.
  1. Beantwoord de **User Account Control** melding met **Yes**.
  1. Open SQL Server Network Configuration
  1. Selecteer TCP/IP en dubbelklik hierop.
  1. Selecteer de tab **IP Addresses**.
  1. Wijzig voor alle IP vermeldingen **TCP Port** naar de waarde **1433**.
  1. Klik vervolgens op de knop **OK**.
  1. Bevestig de melding met een klik op de knop **OK**.
  1. Sluit de Sql Server Configuration Manager.

## SQL Server Configureren van database settings
  1. Open vanuit het Windows menu de Microsoft SQL Server Management Tool.
  1. Maak verbinding met de lokale SQL Server, door te klikken op de knop **Connect**.
  1. Ga naar Server, selecteer en klik met de rechtermuisknop om het context menu te openen.
  1. Kies de optie **Properties**.
  1. Kies de optie **Database Settings**.
  1. Geef als **Database default locations** de map C:\sql en C:\sql\bak zoals weergegeven in de figuur.

## IIS Php.ini bestand parameters
  De volgende parameters dienen in de php.ini bestand opgenomen. Dit bestand kan alleen bewerkt worden middels een administrator account. Het bestand bevindt zich in de map C:\Program Files\PHP\v7.x.
  1. Volg de onderstaande stappen om de parameter aan te passen middels Notepad.
      1. Open het windows zoekvenster;
      1. Voer notepad in;
      1. Klik met de rechtermuisknop op notepad in de zoekresultaten;
      1. Selecteer **Run as administrator**;
      1. Beantwoord de **User Account Control** melding met **Yes**;
      1. Open het bestand C:\Program Files\PHP\v7.x\php.ini;
      1. Zoek de parameter **upload_max_filesize** en pas de waarde aan naar **20M**;
      1. Sla het bestand op;
      1. Sluit de notepad editor.
  1. Parameter Waarde upload_max_filesize 20M

## Aanmaken Regels
  1. Panel left
      1. Windows Defender Firewall ...
          1. `Regels voor binnenkomende verbindingen`
  1. Panel right
      1. `Acties/Nieuwe regel`
      1. Selecteer `Poort`
      1. `Volgende`
      1. TBD

# Google Chrome
  1. Installeer Google Chrome door het installatiebestand uit te voeren.
  1. Beantwoord de **User Account Control** melding met **Yes**.
  1. De installatie wordt uitgevoerd.
  1. Na installatie verschijnt het Welkom venster. Volg de procedure om Google Chrome als standaard browser in te stellen.
  1. Klik op de knop **Doorgaan**. Installatie van Google Chrome is daarmee afgerond.

# Node JS
  1. Download de Node JS installer van de website <https://nodejs.org/en/download>. Indien de Node JS installer al beschikbaar is, ga dan verder bij stap 2.
  1. Voer het gedownloade bestand uit. Het startvenster van de Setup Wizard verschijnt.
  1. Klik op **Next**.
  1. Ga akkoord met de License Agreement voorwaarden door het vinkje te plaatsen en klik op **Next**.
  1. Geef de locatie op waarin NodeJS wordt geinstalleerd (standaard C:\Program Files\nodejs) en klik op **Next**.
  1. Selecteer de gewenste opties (standaard alle opties) en klik op **Next**.
  1. Start de installatie door te klikken op **Install**.
  1. Accepteer de Windows User Account Control melding door te klikken op **Yes**.
  1. De installatie wordt uitgevoerd.
  1. De installatie van NodeJS is voltooid. Klik op **Finish** om de Setup Wizard te sluiten.


# Touch Panel
  1. [Install Windows 10 Professional](#windows-10-professional)
  1. **BIOS Instellingen** Voor de panel PC dienen de volgende BIOS instellingen aangebracht te worden:
      1. [Instellen BIOS Password](#bios-password)
      1. [Instellen BIOS Power Button](#bios-power-button)
  1. **Installatie en configuratie productie omgeving** De stappen dienen in de onderstaande volgorde te worden uitgevoerd
      1. [Microsoft Windows 10 Professional](#microsoft-windows)
      1. [Microsoft Internet Information Server](#microsoft-iis)
      1. [IIS Web Platform Installer](#microsoft-iis-web-platform-installer)
      1. [IIS URL Rewrite](#microsoft-iis-url-rwrite)
      1. [IIS PHP](#microsoft-iis-php)
      1. [Microsoft SQL Server Express](#bios-power-button)
      1. [Microsoft SQL Server ODBC Driver](#sql-odbc-driver)
      1. [Google Chrome](#google-chrome)
      1. [Node JS](#nodejs)
      1. [Microsoft Windows Time Sync](#microsoft-windows-time-sync)
      1. [Microsoft Windows High Performance](#microsoft-windows-high-performance)
  1. **Installatie en configuratie ontwikkel omgeving** De stappen dienen in de onderstaande volgorde te worden uitgevoerd
      1. [GitHub Desktop](#github-desktop)
      1. [Microsoft SQL Server Management Studio](#bios-power-button)
      1. [IIS PHP Manager](#iis-php-manager)

## BIOS Password
  Om de toegang tot de BIOS van de Panel PC af te schermen, dient een BIOS wachtwoord ingesteld te worden. Doorloop de onderstaande stappen om dit te realiseren:
  1. Sluit een toetsenbord aan op de Panel PC.
  1. Start de Panel PC op middels de Power knop;
  1. Druk herhaaldelijk op de toets [Delete] om de BIOS setup te openen.
  1. Kies in het menu de optie **Security**.
  1. Selecteer de optie **Administrator Password**.
  1. Druk op [Enter], voer het standaard airportsteam password in en druk op [Enter].
  1. Sla de wijzigingen op en sluit de BIOS setup af.

## BIOS Power Button
  Power knop instelling

  Om ervoor te zorgen dat bij spanning uitval en spanning terugkeer de panel PC automatisch aangezet wordt, dient in de BIOS een instelling aangepast te worden. Doorloop de onderstaande stappen om dit te realiseren:
  1. Sluit een toetsenbord aan op de Panel PC.
  1. Start de Panel PC op middels de Power knop;
  1. Druk herhaaldelijk op de toets [Delete] om de BIOS setup te openen.
  1. Kies in het menu de optie **Chipset**.
  1. Selecteer de optie **PCH-IO Configuration**.
  1. Selecteer de optie **Restore AC Power Loss**.
  1. Druk op Enter en selecteer de optie **Last State**.
  1. Druk op [F4].
  1. Selecteer de optie **Yes** en druk op [Enter], waarna de Panel PC opnieuw opgestart wordt.


# Setup Windows Workstation Developer

    1. Create folder structure

        ```
        if not exist "\aliconnect"                      mkdir "\aliconnect"
        if not exist "\aliconnect\webroot"              mkdir "\aliconnect\webroot"
        if not exist "\aliconnect\webroot\aliconnect"   mkdir "\aliconnect\webroot\aliconnect"

        cd "\aliconnect\webroot\aliconnect"

        git clone https://github.com/aliconnect/aliconnect.sdk.git
        git clone https://github.com/aliconnect/aliconnect.sdk.wiki.git
        git clone https://github.com/aliconnect/aliconnect.sdk.php.git


        cd \aliconnect\webroot\aliconnect\aliconnect.sdk
        npm link

        cd \aliconnect\webroot\schiphol-nl\schiphol-nl.station
        npm link

        cd \aliconnect\webroot\schiphol-nl\schiphol-nl.station-v2
        npm link @aliconnect/sdk
        npm link @schiphol-nl\schiphol-nl.station




        mklink /J "\aliconnect\vendor\aliconnect\sdk" "\aliconnect\webroot\aliconnect\aliconnect.sdk.php"
        ```






    1. Hard link
        ```
        ren \aliconnect\vendor\aliconnect\sdk sdk9
        mklink /J \aliconnect\vendor\aliconnect\sdk \aliconnect\webroot\aliconnect\aliconnect.sdk
        composer update
        ```





    1. Setup IIS

          ```
          📁 SRV(PC)
            📁 Sites
              📁 github.localhost         > C:\github
              📁 alicon-nl.localhost      > C:\github\alicon-nl\alicon-nl.github.io
                📁 font                   > c:\aliconnect\node_modules\@aliconnect\font\public
                📁 sdk                    > c:\aliconnect\node_modules\@aliconnect\sdk\public
                📁 vendor                 > c:\aliconnect\node_modules\@aliconnect\vendor\public
          ```

# Invoeren wachtwoord

- `accountname`:
- `password`: <input onchange="mdSignin(this)" autocomplete="off" style="border:none;font:inherit;">


# Saving changes is not permitted error message in SSMS
    More information
    Open SQL Server Management Studio.
    On the Tools menu, click Options.
    In the navigation pane of the Options window, click Designers.
    Select or clear the Prevent saving changes that require the table re-creation check box, and then click OK.

    {iis.pwd}
    {server.ftp.pwd}
