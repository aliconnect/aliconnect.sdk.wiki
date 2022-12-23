# Setup Strato Server
1. STRATO ServerCloud Panel
  1. Netwerk
    1. Firewall-beleid
      1. Toelaten, Alle, TCP: `20,21,22,81,82,444,445,1433,1434`
      1. Toelaten, Alle, UDP: `22,1434`
      1. Wacht op Staus, Wordt geconfigureerd > Actief
# Setup Server
1. Windows+R Open: `servermanager`
1. Dashboard > **Add roles and features**
  1. Before You Begin
    1. **[ Next > ]**
  1. Installation Type
    1. [x] **Role based or feature-based installation**
    1. **[ Next > ]**
  1. Server Selection
    1. [x] Select a server from the server pool
    1. **[ Next > ]**
  1. Server Roles
    1. [x] Web Server (IIS)
      1. **[ Add Features ]**
    1. **[ Next > ]**
  1. Features
    1. **[ Next > ]**
  1. Web Server Role (IIS)
    1. Role Services
      1. [x] Web Server
        1. [x] Application Development
          1. [x] CGI
      1. [x] FTP Server
      1. **[ Next > ]**
  1. Confirmation
    1. **[ Install ]**

## OpenSSH Server
1. Setup SSH server on server
  1. See [Get started with Opne SSL on windows](https://learn.microsoft.com/nl-nl/windows-server/administration/openssh/openssh_install_firstuse?tabs=gui)
  1. Start Manage  optional features
  1. Add feature OpenSSH Server
  1. Waint until service is installed, this can take saveral minutes.

# Microsoft Web Platform Installer 5.1
1. PHP 7.4.13 (x64) [ Add ]
1. Microsoft Drivers 5.8 (x64) fro PHP v7.4 for SQL Server in IIS [ Add ]
1. URL Rewrite 2.1 [ Add ]
1. [ Install ]
1. [ I Accept ]
1. [ Finsh ]
1. [ I Accept ]
1. [ Exit ]
# Add Windows user aim
1. Windows+R Open: `compmgmt.msc`
1. Computer Management (Local) > System Tools > Local Users and Groups > Users
1. **Actions** > Users > More actions > New User...
1. User name: `Aim`
1. Full name: `Aim FTP User`
1. Description: `Aim FTP User`
1. Password: `***`
1. Confirm password: `***`
1. [ ] User must change password at next logon
1. [x] User cannot change password
1. [x] Password never expires
1. [ ] Account is disabled
1. [ Create ]
1. [ Close ]
# Setup Windows Firewall
1. Windows+R Run: `wf.msc`
1. Windows Defender Firewall > Inboud Rules
1. Add Rule TCP AIM Server
  1. **Actions** > New Rule...
  1. Rule Type
      1. [x] **Port**
      1. [ Next > ]
  1. Protocol and Ports
      1. [x] **TCP**
      1. [x] **Specific local ports**: `20,21,81,82,444,445,1433,1434`
      1. [ Next > ]
  1. Action
      1. [x] **Allow the connection**
      1. [ Next > ]
  1. Profile
      1. [x] **Domain**
      1. [x] **Private**
      1. [x] **Public**
      1. [ Next > ]
  1. Name
      1. Name: `TCP AIM Server`
      1. [ Finish ]
1. Add Rule UDP AIM Server
  1. **Actions** > New Rule...
  1. Rule Type
      1. [x] **Port**
      1. [ Next > ]
  1. Protocol and Ports
      1. [x] **UDP**
      1. [x] **Specific local ports**: `1433,1434`
      1. [ Next > ]
  1. Action
      1. [x] **Allow the connection**
      1. [ Next > ]
  1. Profile
      1. [x] **Domain**
      1. [x] **Private**
      1. [x] **Public**
      1. [ Next > ]
  1. Name
      1. Name: `UDP AIM Server`
      1. [ Finish ]
# Setup Atom
1. https://atom.io/
1. [ Download ]
1. AtomSetup-x64.exe > Open file
1. Add folders: `d:\aliconnect`
# Setup config.json
1. Run Atom
1. 📁 aliconnect > 📁 Config
1. New File [A]
1. Enter the path for the new file. `config\.config.yaml`
1. add content
    ```


    ```
# Setup Microsoft SQL Server
1. https://www.microsoft.com/nl-nl/sql-server/sql-server-downloads
1. **Express** [ Download nu > ]
1. SQL2019-SSEI-Expr.exe > Open file
  1. Express Edition
    1. [ Custom ]
      1. MEDIA LOCATION *: `D:\sqlmedia`
      1. [ Install ]
  1. Downloading install packages...
  1. SQL Server Installation Center
    1. Installation
      1. New SQL Server stand-alone installation ...
        1. License Terms
          1. [x] I accept the license terms ...
          1. [ Next > ]
        1. Global Rules
        1. Product Updates
        1. Install Setup Files
        1. Install Rules
        1. Feature Selection
          1. [ Next > ]
        1. Feature Rules
        1. Instance Configuration
          1. [x] Default instance
          1. Instance ID: `MSSQLSERVER`
          1. [ Next > ]
        1. Java Install Location
          1. [ Next > ]
        1. Server Configuration
          1. [ Next > ]
        1. Database Engine Configuration
          1. Server Configuration
            1. [x] Mixed Mode (SQL Server authentication and Windows authentication)
            1. Enter password: `***`
            1. Confirm password: `***`
          1. Data Directories
            1. Data root directory: `D:\sql\data`
            1. User database directory: `D:\sql\data`
            1. User database log directory: `D:\sql\data`
            1. Backup directory: `D:\sql\bak`
          1. TempDB
            1. Data directories: `D:\sql\data`
            1. Log directoriy: `D:\sql\data`
          1. [ Next > ]
        1. Consent to install Microsoft R Open
          1. [ Accept ]
          1. [ Next > ]
        1. Consent to install MPython
          1. [ Accept ]
          1. [ Next > ]
        1. Offline Installation of Microso...
        1. Feature Configuration Rules
        1. Installation Progress
          1. [ Next > ]
        1. Complete
          1. [ Close ]
# Setup Node JS
1. Start Edge
1. https://nodejs.org/en/
1. [ 18.12.1.LTS Recommended For Most Users ]
1. node-v18.12.1-x64.msi > Open file
  1. Welcome
    1. [ Next ]
  1. End-User License Agreement
    1. [x] I accept ...
    1. [ Next ]
  1. Destination folder
    1. `C:\Program Files\nodejs\`
    1. [ Next ]
  1. Custom Setup
    1. [ Next ]
  1. Tools for Native Modules
    1. [ Next ]
  1. Ready to install Node.js
    1. [ Install ]
  1. Completed
    1. [ Finish ]
# Setup Composer
1. Start Edge
1. https://getcomposer.org/download/
1. Composer-Setup.exe
1. Composer-Setup.exe > Open file
  1. Select install mode
    1. [ Install for all users ]
  1. Installation options
    1. [ Next ]
  1. Settings Check
    1. Choose the command-line... `C:\Program Files\php\v7.4\php.exe`
    1. [x] Add this PHP to your path?
    1. [ Next ]
  1. Proxy Settings
    1. [ Next ]
  1. Ready to install
    1. [ Install ]
  1. Information
    1. [ Next ]
  1. Completing Composer Setup
    1. [ Finish ]
1. Voeg toe `Gebruikers` aan beveiliging met rechten lezen enz???
# Setup PHP Yaml
1. Start Edge
1. https://pecl.php.net/package/yaml/2.0.4/windows
1. 7.4 Non Thread Safe (NTS) x64
1. 7.4 Non Thread Safe (NTS) x64 > Open file
1. Copy `php_yaml.dll`, `php_yaml.pdb`
1. Paste into `C:\Program Files\PHP\v7.4\ext`
1. Windows+R Open: `notepad`
1. Ctrl+O Open: `C:\Program Files\PHP\v7.4\php.ini`
1. Add extension YAML
    ```
    [ExtensionList]
    extension=php_yaml.dll
    ```
1. Add Logging
    ```
    [AIM Changes]
    error_log=D:\aliconnect\logs\php_errors.log
    upload_tmp_dir=D:\aliconnect\temp\php
    session.save_path=D:\aliconnect\temp\php\session
    ```
# Setup folders
1. Windows+R Run: `cmd`
1. Run command's
  ```
  d:
  md \sql
  md \sql\data
  md \sql\bak
  md \aliconnect
  md \aliconnect\bu
  md \aliconnect\config
  md \aliconnect\config\cert
  md \aliconnect\logfiles
  md \aliconnect\public
  cd \aliconnect
  npm init
  npm install @aliconnect/sdk
  composer require phpmailer/phpmailer
  ```
# Setup Cert folder
1. Copy Cert folder van local `d:\aliconnect\cert` naar Server `d:\aliconnect\cert`
# Create Local SSL Server Certificate
1. The SSL certificate can only be used on the computer where it is created. To recreate the certificate we can export and import it with the help of openssl.
1. Start `d:\aliconnect\config\cert\this-server.pfx.create.bat`
1. Enter Export Password: `***`
1. Verifying - Enter Export Password: `***`
1. Press any key to continue . . .
# Setup IIS
1. Windows+R Run: `inetmgr.exe`
1. Import Server SSL Certificate
  1. **Connections** > `XXXXXX (XXXXXX\Administrator)`
  1. _XXXXXX Home_ > IIS > Server Certificates > **Actions** > Open Feature
    1. _Server Certificates_
    1. **Actions** > Import...
      1. Import Certificate
        1. Certificate file (.pfx): `d:\aliconnect\config\cert\this-server.pfx`
        1. Password: `***`
        1. Select Certificate Store: `Personal`
        1. [x] Allow this certificate to be exported
        1. [ OK ]
1. Setup Web Server
  1. **Connections** > `XXXXXX (XXXXXX\Administrator)` > Sites > Default Web Site
  1. _Default Web Site Home_ > **Actions** > Edit Site > Basic Settings...
    1. _Edit Site_
      1. Physical path: `d:\aliconnect\public`
      1. [ Connect as... ]
        1. _Connect As_
          1. [x] Specific user: `aim`
          1. [ Set ]
            1. _Set Credentials_
              1. User name: `aim`
              1. Password: `********`
              1. Confirm password: `********`
              1. [ OK ]
          1. [ OK ]
      1. [ Test Settings... ]
      1. [ OK ]
1. Setup FTP Server
  1. **Connections** > `SERVER (SERVER\Administrator)` > Sites
  1. _Sites_ > **Actions** > Add FTP Site...
    1. _Site Informatie_
      1. FTP site name: `FTP`
      1. Physical path: `d:\aliconnect`
      1. [ Next ]
    1. Binding and SSL Settings
      1. Binding:
        1. IP Address: `All Unassigned`
        1. Port: `21`
      1. [x] Start FTP site automatically
      1. SSL
        1. [x] Require SSL
        1. SSL Certificate: `*.aliconnect.nl`
      1. [ Next ]
    1. Authentication and Authorization Information
        1. Authentication
          1. [ ] Anonymous
          1. [x] Basic
        1. Authorization
          1. Allow access to > Specific Users: `aim`
          1. Permisions:
            1. [x] Read
            1. [x] Write
        1. [ Finish ]
  1. **Connections** > `SERVER (SERVER\Administrator)` > Sites > FTP
  1. _FTP Home_ > FTP > FTP Logging > **Actions** > Open Feature
    1. _FTP Logging_
      1. Directory: `d:\aliconnect\logfiles`
      1. **Actions** > Apply
  1. _FTP Home_ > FTP > FTP Authorization Rules > **Actions** > Open Feature
    1. _FTP Authorization Rules_
      1. _Edit Allow Authorization Rule_
        1. Specific users: `aim`
        1. Permissions:
          1. [x] Read
          1. [x] Write
  1. _FTP Home_ > FTP > FTP Authorization Rules > **Actions** > Open Feature
    1. _FTP SSL Settings_
      1. SSL Policy
        1. [x] Allow SSL connections
      1. **Actions** > Apply
  1. Test FTP m.b.v FileZilla
    1. Algemeen
      1. Protocol: `FTP - File Transfer Protocol`
      1. Host: `000.000.000.000`
      1. Versleuteling: `Gebruik platte FTP (onveilig)`
      1. Inlogtype: `Normaal`
      1. Gebruiker: `aim`
      1. Wachtwoord: `***`
# Schrijf rechten PHP op `aliconnect/config/client` folder
1. Open explorere.exe
1. This PC > Data (D:) > 📁 aliconnect > 📁 config > 📁 client
  1. Actions > Properties > Security
  1. [ Edit... ]
  1. [ Add... ]
  1. Enter the object names to select (examples): `IUSR`
  1. [ OK ]
  1. Permissions for Aim > Modify > [x] Allow
  1. [ OK ]
  1. [ OK ]
  
# Windows PC
1. Server setup
1. Turn Windows features on or off
  1. Windows+R Open: `appwiz.cpl`
  1. Control Panel Home > **Turn Windows features on or off**
    1. [x] Internet Information Services
        - [x] World Wide Web-services
            - [x] Toepassingsontwikkelingsfuncties
                - [x] CGI
    1. [ OK ]

