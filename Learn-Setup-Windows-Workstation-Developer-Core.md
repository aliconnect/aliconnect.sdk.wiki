# Setup Windows Workstation Developer Core

# Composer

1. Packages van Max van Kampen https://packagist.org/users/maxvankampen/packages/
1. Package https://packagist.org/packages/aliconnect/sdk
1. Bijwerken vanuit github repositorie, klik op `Update`













1. [Setup Windows Workstation Developer](Setup-Windows-Workstation-Developer)
1. Link


https://getcomposer.org/download/
https://www.php.net/manual/en/function.openssl-sign.php
https://github.com/googleapis/google-api-php-client
https://developers.google.com/identity/gsi/web/guides/personalized-button
https://www.compart.com/en/unicode/U+1F4BB
https://www.codementor.io/@slavko/google-two-step-authentication-otp-generation-du1082vho


1. Create folder structure

    ```
    📁 \
      📁 login.aliconnect (login.aliconnect.nl)
        📁 cert
        📁 src
          📄 oauth.php (require_once vendor/autoload.php)
        📁 vendor
          📁 composer
          📁 aliconnect
            📁 apiclient
              📁 src
                📁 Aim
                  📄 DataConnect.php
        📁 public # publiekelijke bereikbare bestanden > aliconnect.nl
        📄 .gitignore (**vendor)
      📁 dms.aliconnect (login.aliconnect.nl)
        📁 cert
        📁 src
        📁 ...
        📁 public # publiekelijke bereikbare bestanden > aliconnect.nl

      📁 fs1.aliconnect (fs1.aliconnect.nl)
        📁 cert
        📁 src
        📁 ...
        📁 public # publiekelijke bereikbare bestanden > aliconnect.nl

      📁 aliconnect (aliconnect.nl)                   > git clone https://github.com/aliconnect/aliconnec.git
        📁 bu
        📁 cert
          📄 aliconnect.crt # voor ssl
        📁 config
          📄 aliconnect.yaml
          📄 aliconnect.json
        📁 dms > dms.aliconnect.nl
        📁 fs1 > fs1.aliconnect.nl
        📁 login > login.aliconnect.nl
        📁 node_modules
          📁 @aliconnect
            📁 fileshare              > mklink /D font c:\github\aliconnect\fileshare\dist
            📁 font                   > mklink /D font c:\github\aliconnect\font\dist
            📁 sdk                    > mklink /D font c:\github\aliconnect\sdk\dist
          📁 @schiphol-nl
            📁 station                > mklink /D font c:\github\schiphol-nl\station\dist
          📁 @rws-lts
            📁 tms                    > mklink /D font c:\github\rws-lts\tms\dist
        📁 dist # gepubliceerde code
        📁 src # brondcode
          📁 src
        📁 translations
        📁 vendor # bibliotheken toeleveranceirs / derden
        📁 public # publiekelijke bereikbare bestanden > aliconnect.nl
          - index.html
          - index.php > ../src/app.php
        📁 webroot # publiekelijke bereikbare bestanden
      📁 github
        📁 aliconnect
          📁 aliconnector             > git clone https://github.com/aliconnect/aliconnector.git
          📁 fileshare                > git clone https://github.com/aliconnect/fileshare.git
          📁 font                     > git clone https://github.com/aliconnect/font.git
          📁 npm                      > git clone https://github.com/aliconnect/npm.git
          📁 sdk                      > git clone https://github.com/aliconnect/sdk.git
          📁 sdk.wiki                 > git clone https://github.com/aliconnect/sdk.wiki.git
          📁 vendor                   > git clone https://github.com/aliconnect/vendor.git
          📁 training-javascript-get-started-nl > git clone https://github.com/aliconnect/training-javascript-get-started-nl.git
          📁 training-javascript-spa > git clone https://github.com/aliconnect/training-javascript-spa.git
        📁 maxvankampen
          📁 maxvankampen.github.io   > git clone https://github.com/maxvankampen/maxvankampen.github.io.git
          📁 tools                    > git clone https://github.com/maxvankampen/tools.git
        📁 alicon-nl
          📁 alicon-nl.github.io      > git clone https://github.com/alicon-nl/alicon-nl.github.io.git
          📁 alicon-nl.github.io.wiki > git clone https://github.com/alicon-nl/alicon-nl.github.io.wiki.git
        📁 schiphol-nl
          📁 schiphol-nl.github.io    > git clone https://github.com/schiphol-nl/schiphol-nl.github.io.git
          📁 station                  > git clone https://github.com/schiphol-nl/station.git
        📁 rws-lts
          📁 rws-lts.github.io        > git clone https://github.com/rws-lts/rws-lts.github.io.git
          📁 tms                      > git clone https://github.com/rws-lts/tms.git
          📁 tms-demo                 > git clone https://github.com/rws-lts/tms-demo.git
      ```

1. Maak link in `node_module` `font` aan de ontwikkelfolder `\github\aliconnec\font\dist`.
  doe dit ook voor `fileshare` en `sdk`

  ```
  cd \aliconnect\node_modules
  mklink /D @aliconnect\font c:\github\aliconnect\font\dist
  mklink /D @aliconnect\fileshare c:\github\aliconnect\fileshare\dist
  mklink /D @aliconnect\sdk c:\github\aliconnect\sdk\dist

  mklink /D @schiphol-nl\station c:\github\schiphol-nl\station\dist

  mklink /D @rws-lts\tms c:\github\rws-lts\tms\dist
  ```

  1. Nu kan je in een project linken naar de standaard folder

    ```
    cd \github\rws-lts\tms
    npm link @aliconnect/sdk      # uitleg

    cd \github\rws-lts\tms-demo


    npm link @aliconnect/font
    npm link @aliconnect/fileshare
    npm link @aliconnect/sdk
    npm link @schiphol-nl/station
    npm link @rws-lts/tms
    ```


1. Nu kan je in een project linken naar de standaard folder

  ```
  md \aliconnect

  md \github
  md \github\schiphol-j2
  cd \github\schiphol-j2
  git clone https://github.com/schiphol-nl/station.git
  npm link @aliconnect/sdk

  md \github\schiphol-nl\station-j2
  cd \github\schiphol-nl\station-j2
  npm init

  npm link @schiphol-nl/station

  cd \github\rws-lts\tms-demo


  npm link @aliconnect/font
  npm link @aliconnect/fileshare
  npm link @aliconnect/sdk
  npm link @schiphol-nl/station
  npm link @rws-lts/tms
  ```





1. Maak `index.js`

  ```JavaScript
  console.log('tms-demo');
  require('@aliconnect/sdk');
  ```




IIS
```
🖥 SRV(PC)
  📁 Sites
    🌍 aliconnect.nl
      📁 aliconnect             > c:\github\aliconnect


      📁 dms                    > c:\aliconnect\node_modules\@aliconnect\dms\public

      📁 font                   > c:\aliconnect\node_modules\@aliconnect\font\public
      📁 sdk                    > c:\aliconnect\node_modules\@aliconnect\sdk\public
      📁 vendor                 > c:\aliconnect\node_modules\@aliconnect\vendor\public

      📁 font                   > c:\github\aliconnect\font\dist\public
      📁 sdk                    > c:\github\aliconnect\sdk\dist\public
      📁 vendor                 > c:\github\aliconnect\vendor\dist\public


    🌍 dms = dms.aliconnetc.nl > \aliconnect\dms
    🌍 login = dms.aliconnetc.nl > \aliconnect\dms
    🌍 share = dms.aliconnetc.nl > \aliconnect\dms
    🌍 fs1 = dms.aliconnetc.nl > \aliconnect\dms
    🌍 ftp = dms.aliconnetc.nl > \aliconnect\dms

```







```
Beveiliging
IUSR
AIM FTP Account (H...\Aim)
```

```
📁 fileshare, beveiliging, IUSR & FTP: Wijzigen (upload)
```





```
📁 aliconnect
  📁 node_modules
    📁 @aliconnect
  📁 dist
    📁 sdk@0.0.1
  📁 src
    📁 sdk@0.0.1                # https://github.com/aliconnect/sdk
```

IIS-beheer
`Default Web Site`         # Naam wijzigen in `aliconnect`


IIS-beheer
```
📁 SRV(PC)
  📁 Sites
    📁 aliconnect
      📁 sdk-0.0.1              # C:\aliconnect\node_modules\@aliconnect\sdk\public
```

1. http://localhost/sdk-0.0.1/aim/js/aim.js



```
mklink /D c:\aliconnect\node_modules\@aliconnect\sdk c:\aliconnect\dist\sdk@0.0.1
```

```
📁 org
  📁 schiphol-nl
    📁 schiphol-nl.github.io    # https://github.com/schiphol-nl/schiphol-nl.github.io
    📁 station                  # https://github.com/schiphol-nl/station
```

```
cd \org\schiphol-nl\station
npm link @aliconnect/sdk
```

IIS-beheer
```
📁 SRV (PC)
  📁 Sites
    📁 schiphol-nl              # c:\org\schiphol-nl\schiphol-nl.github.io
      📁 sdk                    # C:\org\schiphol-nl\station\node_modules\@aliconnect\sdk\public
        📁 aim
      📁 station                # c:\org\schiphol-nl\station
```

1. Voeg virtuale map toe welke verwijst naar de src van de sdk

  IIS-beheer
  ```
  📁 SRV
    📁 Sites
      📁 schiphol-nl
        📁 sdk
          📁 aim                  # C:\aliconnect\src\sdk@0.0.1\public
  ```








```
git config --global core.excludesfile %USERPROFILE%\.gitignore
```

File structure
```
C:
└📁aliconnect
  ├📁node_modules
  └📁webroot
```

# Where to find source files

- API source files: The published API source files can be found on [api.aliconnect.nl/](https://api.aliconnect.nl/)
- API Github repository: [//github.com/aliconnect/api](https://github.com/aliconnect/api)
- API Wiki repository: [//github.com/aliconnect/api/wiki](https://github.com/aliconnect/api/wiki)

# clone github

```
cd {git-company or username}/{repo-name}
git clone https://github.com/{git-company or username}/{repo-name}.wiki.git
```

repo will be cloned in {git-company or username}/{repo-name}/{repo-name}.wiki. rename folder to wiki

```
ren {repo-name}.wiki wiki
```
