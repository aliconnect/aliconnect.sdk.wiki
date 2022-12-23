# Application Configuration

## Create browser application

```js
const aimConfig = {}
const aim = new Aim.UserAgentApplication(aimConfig);
```

### Config

- url: basis locatie van de applicatie configuratie en api. bv `https://alicon.aliconnect.nl`. Als deze setting is ingevuld zal de applicatie bij initialisatie de `config.json` inlezen op ingevoerde locatie.
- client_id: client_id
- scope: dit is de scope waar een applicatie om vraagt bij het inloggen. Opgeven spatie gescheiden.
- app
    - url:
- cache:
  - cacheLocation: sessionStorage | localStorage
- auth:
  - client_id: client_id
  - scopes: config.scope als array



- config



# Set configuration

## With Javascript

```js
$.extend({
  config: {

  }
})
```

## With HTML script attributes

```html
<script src="https://aliconnect.nl/api/js/aim_debug.js"
        client_id="client_id"
        scope="name email"
        redirect_uri="https://aliconnect.nl"
        client-url="https://aliconnect.nl/api"
        libraries="web,om,getstarted,loadclient" ></script>
```
