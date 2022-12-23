# Systeem configuratie

Introductie

# Instellen locatie api data server


```
npm unpublish <package-name>@<version>
npm unpublish <package-name> -f
http://alicon.localhost/php/docbuild.php

https://www.npmjs.com/org/aliconnect

```

als optie in html

```html
<script src="https://aliconnect.nl/api/js/aim_debug.js"
        --server-url="//schiphol.aliconnect.nl/api" ></script>
```

als configuratie in javascript

```js
$().setconfig({
  client: {
    servers: [
      {
        url: "https://rws-tms.aliconnect.nl/api"
      }
    ]
  },
})
```

in config json
```json
{
  "client": {
    "servers": [
      {
        "url": "https://rws-tms.aliconnect.nl/api"
      }
    ]
  }
}
```

alles werkt nu uitgaande van 1 client configuratie. Uiteindelijk willen we kunnen verbinden met meerdere clients.
Die ieder hun eigen authenticatie certificaat hebben.
Data moet opgehaald worden op een server en krijgt een `@id` terug. Deze bevat een origin.
De origin verwijst naar een data server en bij iedere origin hoort een login certificaat.

<!-- START -->
<nav class='doctop'>
<a href='Setup-Windows' class='prev'><span>←</span> <small>Setup Windows</small></a>
<span> | </span>
<a href='Tutorial' class='next'><small>Tutorial</small> <span>→</span></a>
</nav>
<!-- END -->
