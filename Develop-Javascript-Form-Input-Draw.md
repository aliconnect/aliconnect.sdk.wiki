# Form Input Draw

Introductie

# Basis voor een HTML file `index.html`

```html
<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <link  href="../../../api/css/web_debug.css" rel="stylesheet" />
  <script src="../../../api/js/aim_debug.js" type="text/javascript">

<body>
  <script>
  (function () {
    /** js start **/
    const properties = {};
    /** js end **/
    $(document.body).append(
      $('section').class('apv').append(
        $('h1').text('View page'),
        $('div').class('apv').append(
          $('div').properties(properties),
        ),
        $('h1').text('Edit form'),
        $('div').class('apv').append(
          $('form').properties(properties),
        ),
      )
    );
  })();
  

```

# Draw
```js
/** js start **/
const properties = {
  draw: {
    legend: 'Name',
    format: 'draw',
  },
}
/** js end **/
```