# Wijzigingen

1. configuratie files staan in `\aliconnect\config`
1. basis api template  `\aliconnect\config\basic.yaml`
1. [https://editor.swagger.io](https://editor.swagger.io/?url=https%3A%2F%2Fdms.aliconnect.nl%2Fv0.1%2Fapi.yaml%3Fclient_id%3Dddf32b40-ddc7-43ab-a9fd-4a2fe54dc076%26account_id%3Dddf32b40-ddc7-43ab-a9fd-4a2fe54dc076)
1. basis api template  `\aliconnect\config\basic.yaml`
1. http://github.localhost/maxvankampen/testmax/uploadconfig voor tool uploaden config files naar server
1. `\aliconnect\config\basic.yaml`
1. dist versie bestanden staan op `https://aliconnect.github.io/npm/@aliconnect/sdk@0.0.1/public/aim/js/aim.js`
1. alle src bestanden staan in `\aliconnect\src\` zoals:
  1. `\aliconnect\src\dms@0.1.0`
  1. `\aliconnect\src\sql@0.1.0`
1. vendor bestanden staan in `\aliconnect\vendor\` zoals:
  1. `\aliconnect\vendor\dompdf`
  1. `\aliconnect\vendor\messagebird`
  1. `\aliconnect\vendor\PHPMailer`
1. `dms.aliconnect.nl` verwijst naar `\aliconnect\dms`
1. `login.aliconnect.nl` verwijst naar `\aliconnect\login`
1. `fs1.aliconnect.nl` verwijst naar `\aliconnect\fs1`
1. `aliconnect.nl/npm` verwijst naar `\aliconnect\node_modules`.
  Uitvoeren van scripts op deze map is geblokkeerd door `web.config`
  `allowOverride="false"` voorkomt dat web.config in deze repositories de locatie uitvoerbaar maken

  ```
  <location path="npm" allowOverride="false">
    <system.webServer>
      <handlers accessPolicy="Read"/>
    </system.webServer>
  </location>
  ```

  1. `aliconnect.nl/aliconnect` verwijst naar `\github\aliconnect`.
    Uitvoeren van scripts op deze map is geblokkeerd door `web.config`
    `allowOverride="false"` voorkomt dat web.config in deze repositories de locatie uitvoerbaar maken

    ```
    <location path="aliconnect" allowOverride="false">
      <system.webServer>
        <handlers accessPolicy="Read"/>
      </system.webServer>
    </location>
    ```

1. `schiphol-nl.localhost` verwijst naar `C:\github\schiphol-nl\schiphol-nl.github.io`.
  voor testen van `schiphol-nl.github.io`  
1. `schiphol-nl.localhost/schiphol-nl` verwijst naar `C:\github\schiphol-nl`.
  voor testen links naar wiki enz `schiphol-nl.github.io`  
1. `schiphol-nl.localhost/sdk` verwijst naar `C:\github\schiphol-nl`.
  voor testen links naar wiki enz `schiphol-nl.github.io`  






# TODO
1. http://github.localhost/aliconnect/training-javascript-get-started-nl
  1. opzetten van begin
1. http://github.localhost/aliconnect/training-javascript-spa
  1. testen enweer werkend maken
1.  `\aliconnect\config\basic.yaml`
1. markdown tekst met standaard hyperlinks invullen
