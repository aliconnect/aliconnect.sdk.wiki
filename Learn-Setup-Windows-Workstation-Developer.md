# Setup Windows Workstation Developer


1. VS-Studio
1. File -> Preferences -> Settings
1. Then search for `Folding highlight` and uncheck the box. That will turn off the highlight.


1. VS-Studio
1. [Ctrl]+[Shift]+[P]
1. type `ftp-sync`

```json
{
  "remotePath": "./",
  "host": "host",
  "username": "username",
  "password": "password",
  "port": 21,
  "secure": false,
  "protocol": "ftp",
  "uploadOnSave": false,
  "passive": false,
  "debug": false,
  "privateKeyPath": null,
  "passphrase": null,
  "agent": null,
  "allow": [],
  "ignore": [
      "\\.vscode",
      "\\.git",
      "\\.DS_Store"
  ],
  "generatedFiles": {
      "extensionsToInclude": [
          ""
      ],
      "path": ""
  }
}
```





1. Installeer Microsoft® SQL Server® 2012 Native Client - QFE






In dit voorbeeld nemen we voor gebruiker `maxvankampen` en organisatie `alicon` en project `station`. Wijzig deze namen naar believen.


1. Hard link
    ```
    mklink /J vendor\aliconnect\sdk webroot\aliconnect\aliconnect.sdk.php
    ```

1. Create folder structure

    ```
    if not exist "\aliconnect"                      mkdir "\aliconnect"
    if not exist "\aliconnect\webroot"              mkdir "\aliconnect\webroot"
    if not exist "\aliconnect\webroot\aliconnect"   mkdir "\aliconnect\webroot\aliconnect"

    cd "\aliconnect\webroot\aliconnect"

    git clone https://github.com/aliconnect/aliconnect.sdk.git
    git clone https://github.com/aliconnect/aliconnect.sdk.wiki.git
    git clone https://github.com/aliconnect/aliconnect.sdk.php.git

    mklink /J "\aliconnect\vendor\aliconnect\sdk" "\aliconnect\webroot\aliconnect\aliconnect.sdk.php"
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





1. Create GitHub personal account, f.e. `maxvankampen`
1. Create a new repository, `maxvankampen.github.io`, Public
1. Goto GitHub Desktop and **Clone repostory**

1. Create Github organisation, f.e. alicon
1. Create Github personal account, f.e. maxvankampen


Folder structure
```
📁 github
  📁 maxvankampen
    📁
```

```
📁 github
  📁 maxvankampen
    📁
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


```
mklink /D  Target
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
