# Javascript Cloud Printer

Introductie

```html
<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <title>Aliconnect cloud printer
  <link rel="stylesheet" href="https://aliconnect.nl/api/css/web.css"/>
  <script src="https://aliconnect.nl/api/js/aim.js">
  <script src="https://aliconnect.nl/api/js/web.js">
  <script>
  AIM.extend({
    config: {
      aim: {
        servers: [
          {
            url: 'https://aliconnect.nl/api',
          }
        ]
      }
    },
    on: {
      init() {
        console.log(AIM.get.printer_id, AIM.get.printer_id);
        if (AIM.get.printer_id) {
          AIM('printer_id').innerText = AIM.get.printer_id;
          AIM('printer_command').innerText = '"C:\Program Files (x86)\Google\Chrome\Application\chrome.exe" --kiosk-printing -incognito --app=https://aliconnect.nl?request_type=printer&printer_id=' + AIM.get.printer_id;
          printButton.onclick = AIM('html').print.bind(this, AIM.get.printer_id);
        } else {
          AIM('printer_id').innerText = 'Start deze website met ?printer_id={your_printer_id}';
        }
      }
    }
  })
  

<body class="doc-content page">
  # Cloud printer example
  <section>
    
      Cloud printer example
    

    <div id="printer_id">
    <div id="printer_command">"C:\Program Files (x86)\Google\Chrome\Application\chrome.exe" --kiosk-printing -incognito --app=https://aliconnect.nl?request_type=printer&printer_id=1
  
  <section>
    ## Document
    <div id="html" contenteditable="" style="border:solid 1px gray;">
      <div>Type hier uw tekst
    
    <div>
      <button id="printButton">Print
    
  

```