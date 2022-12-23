1. [Windows User Aim](#windows-user-aim), Create windows user
1. [IIS FTP Server](#iis-ftp-server), Setup FTP server


# Windows configureren

1. Windows+R Open: `appwiz.cpl`
1. Control Panel Home > **Turn Windows features on or off**
# Folders

1. Windows+E
1. Create directory structure
```
> Deze PC
  > Data (D:)
    📁 aliconnect
      📁 bu
        📁 zip
        🗋 7za.exe
      📁 config
        📁 aliconnect.nl
          📁 forms
            📁 config
              🗋 aliconnect.nl.yaml
        📁 cert
          🗋 aliconnect.ca
          🗋 aliconnect.cer
          🗋 aliconnect.key
          🗋 openssl...
        📁 docs
        📁 logs
          📁 logfiles
        📁 node_modules
          📁 @aliconnect
        📁 public
          📁 assets
            📁 css
            📁 font
            📁 img
            📁 js
            📁 media
          🗋 404.html
          🗋 manifest.json
          🗋 nav-left.md
          🗋 nav-top.md
          🗋 footer.md
          🗋 Home.md
          🗋 web.config
        📁 src
          📁 aliconnect
            📁 auth
              🗋 server.php
            📁 data
              🗋 server.php
            📁 mailer
              🗋 mailer.html
            🗋 mailer.php
          🗋 aliconnect.php
        📁 translations
          🗋 nl.yaml
        📁 vendor
          📁 aliconnect
        🗋 composer.json
        🗋 package.json
```
1. This PC > Data (D:) > 📁 aliconnect
    1. Actions > Properties > Security
    1. **`Edit...`**
    1. **`Add...`**
    1. Enter the object names to select (examples): `aim`
    1. **`OK`**
    1. Permissions for Aim > Modify > [x] Allow
    1. **`OK`**
    1. **`OK`**
1. This PC > Data (D:) > aliconnect > 📁 public
    1. Actions > Properties > Security
    1. **`Edit...`**
    1. **`Add...`**
    1. Enter the object names to select (examples): `IUSR`
    1. **`OK`**
    1. Permissions for Aim > Modify > [x] Allow
    1. **`OK`**
    1. **`OK`**
1. This PC > Data (D:) > aliconnect > 📁 webroot
    1. Actions > Properties > Security
    1. **`Edit...`**
    1. **`Add...`**
    1. Enter the object names to select (examples): `IUSR`
    1. **`OK`**
    1. Permissions for Aim > Modify > [x] Allow
    1. **`OK`**
    1. **`OK`**


# IIS
Certificate


## IIS Renew Server SSL Certificate

Onderstaande werkt niet. Het was noodzakelijk om [IIS Import Server SSL Certificate](#IIS Import Server SSL Certificate) uit te voeren.

1. Windows+R Run: `inetmgr.exe` > Internet Information Services (IIS) Manager
1. **Connections** > `SERVER (SERVER\Administrator)`
1. IIS > Server Certificates > Open Feature
1. Select certificate
1. Actions > **Renew...**
1. [x] Complete certificate renewal request
1. File name ...: `\aliconnect\config\cert\__aliconnect_nl.cer`
1. Select a certificate store...: `Personal`


# Setup Default Web Site

1. **Connections** > `SERVER (SERVER\Administrator)` > Sites > Default Web Site
1. Rename `webroot`
1. **Actions** > **Edit Site** > Basic Settings...
    - Edit Site
        1. Physical path: `D:\aliconnect\webroot`
1. **`Connect as...`**
    - Connect as
        1. [x] Specific user: **`Set`**
        1. Set Credentials
            1. User name: `Aim`
            1. Password: `********`
            1. Confirm password: `********`
1. **`OK`**
1. **`OK`**
1. **Actions** > **Edit Site** > Bindings...
    - Site Bindings
1. **`Add`**
    - Add/Edit Site Bindings
        1. Type: `https`
        1. IP address: `All Unassigned`
        1. Port: `443`
        1. Host name: ``
        1. SSL certificate: `*.aliconnect.nl`
1. **`OK`**
1. **`Close`**

# Setup Handler Mappings
1. **Connections** > `SERVER (SERVER\Administrator)`
1. IIS > Handler Mappings
1. PHP_via_FastCGI1 > **Actions** > Edit...
1. Edit Module Mapping
    1. [ Request Restrictions... ]
    1. Verbs
    <!-- 1. [x] One of the following verbs: `GET,POST,PATCH,PUT,DELETE` -->
    1. [x] All verbs
    1. [ OK ]
    1. Executable (optional): `"C:\Program Files\PHP\v...\php-cgi.exe"` (let op quotes)
    1. [ OK ]
    1. Edit Module Mapping
        1. Do you want to ....
        1. [ Yes ]

# Setup FTP Site

1. **Connections** > `SERVER (SERVER\Administrator)` > Sites
1. **Actions** > Add FTP Site
1. Site Informatie
    1. FTP site name: `ftp.aliconnect.nl`
    1. Physical path: `D:\aliconnect`
1. **`Next`**
1. Binding and SSL Settings
    - Binding:
        - IP Address: `All Unassigned`
        - Port: `21`
    - [x] Start FTP site automatically
    - SSL
        - [x] SSL Toestaan
        - SSL Certificate: `*.aliconnect.nl`
1. **`Next`**
1. Authentication and Authorization Information
    - Authentication
        - [ ] Anonymous
        - [x] Basic
    - Authorization
        - Allow access to > Specific Users: `aim`
        - Permisions:
            - [x] Read
            - [x] Write
1. **`Complete`**

1. **Actions** > Edit Site > Basic Settings...
    1. Edit Site
        - Physical path: `D:\aliconnect\webroot`
    1. **`Connect as...`**
        1. Connect As
            - [x] Specific user: `aim`
            - **`Set...`**
                1. Set Credentials
                    - User name: `aim`
                    - Password: `********`
                    - Confirm password: `********`
    1. **`OK`**
    1. Aim Home > FTP > FTP Logging
        - Directory: `D:\aliconnect\logs\logfiles`
    1. Aim Home > FTP > FTP Authorization Rules
        - Mode: `Allow`, Users: `Aim`, Permissions: `Read, Write`

# IIS Web Platform
1. Install 5.1
    1. [https://www.microsoft.com/web/downloads/platform.aspx](https://www.microsoft.com/web/downloads/platform.aspx)
    1. **`Install this extension`**
    1. **`Next`**
    1. **`Finish`**

1. Install URl Rewrite
Werkt via WebPlatform Installer niet dus:
1. Ga naar https://www.iis.net/downloads/microsoft/url-rewrite
1. [ Install this extension ]
1. Run downloaded file, accept and install

# Task Scheduler
1. Windows+R Run: `taskschd.msc`
1. TaskScheduler (Local) > Task Scheduler Library
1. Actions > Create Basic Task ...
    - Create a Basic Task
        1. Name: `Aliconnect backup`
        1. **`Next >`**
    - Task Trigger
        1. [x] Daily
        1. **`Next >`**
    - Daily
        1. Start: `xx/xx/xxxx` `01:00:00`
        1. Recur every: `1`
        1. **`Next >`**
    - Action
        1. [x] Start a program
        1. **`Next >`**
    - Start a program
        1. Program/script: `D:\aliconnect\bu\backup.bat`
        1. **`Next >`**
    - Summary
        1. **`Finish`**



# SQL Server Configuration

1. Start: Sql Server Configuration Manager (Local)
1. Sql Server Configuration Manager (Local) > SQL Server Network Configuration > Protocols for MSSQLSERVER
    - Named Pipes > Enable
        - **`OK`**
    - TCP/IP > Enable
        - **`OK`**
    - TCP/IP > Properties
        - IP Addresses
        - IPAll
            - TCP Dynamic Ports: 1433
        - **`OK`**
1. Sql Server Configuration Manager (Local) > SQL Server Services
    - SQL Server Browser > Properties
        - Service
            - Start Mode: `Automatic`
        - Advanced
            - Dump Directory: `D:\mssql\data\log`
        - **`OK`**
    - SQL Server Browser > Start
    - SQL Server (MSSQLSERVER) > Restart

# SQL Server Management Studio

1. [https://aka.ms/ssmsfullsetup](https://aka.ms/ssmsfullsetup)
1. **`SSMS-Setup-ENU.exe`**
1. **`Install`**

# AIM Server

1. Windows+R Open: `cmd`
    ```
    D:
    cd \aliconnect
    composer update
    npm install

    rd \aliconnect\vendor\aliconnect\sdk

    mklink /J \aliconnect\vendor\aliconnect\sdk \aliconnect\public\sdk@0.0.10
    composer update
    cd \aliconnect\public\sdk@0.0.10
    npm link
    cd \aliconnect
    npm link @aliconnnect/sdk
    ```

# SQL Server

1. Start: Microsoft SQL Server Management Studio
1. Connect to database windows cridentials
1. MSQLSERVER > Security > Logins > New Login...
    - Login name: `aim`
    - [x] SQL Server Authentication
        - Password: `***`
        - Confirm password: `***`
    - [ ] Enforce password policy
    - Default database: aim1

# Folder

```
📁 aliconnect
    📁 aliconnect
📁 aliconnect
    📁 aliconnect
        🗋 jkhlkjhlkjh
```

# IIS IP Block

- Roles > Web Server (IIS) > Web Server > Security > [x] IP and Domain Restrictions


# PHP 8.1

- download PHP manager latest
- https://github.com/phpmanager/phpmanager/releases
- start IIS Manager
IIS
If you are using PHP as FastCGI with IIS you should use the Non-Thread Safe (NTS) versions of PHP.
VS16 x64 Non Thread Safe (2022-Aug-30 18:46:44)
-

# Instellen afschermen folder op IP adres

```xml
<?xml version="1.0"?>
<configuration>
   <system.webServer>
      <security>
        <ipSecurity allowUnlisted="false">
           <clear/>
           <add ipAddress="999.999.999.999" allowed="true"/>
        </ipSecurity>
      </security>
   </system.webServer>
</configuration>
```

1. In IIS, click on the root server
1. Double click Feature Delegation (under management)
1. Scroll down to IPv4 Address and Domain Restrictions
1. Change the delegation to `Read/Write` (in my case it was `Read Only`, which was the issue)
