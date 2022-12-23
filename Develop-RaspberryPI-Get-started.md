# Installer OS

1. https://www.raspberrypi.com/software/
1. [ Download fror Windows ]
1. Create image on disk
1. Place disk in PI
1. Connect keyboard
1. Start PI


# Start PI
1. Select contry and language
1. [x] Set language english, [x] keyboard US
1. [ next ]
1. username: `pi`
1. password: `raspberry`
1. [ next ]
1. [ next ]
1. Update software

# Installeren VNC Viewer op PC

1. https://www.realvnc.com/en/connect/download/viewer/windows/

# Activeer VNC op PI

```
sudo raspi-config
```
1. 5 Interfacing Options
    1. P3 VNC
    1. <Ja>
    1. <Ok>
    1. <Finish>
1. Close


# Installeren WinSCP op PC

1. Ga naar de website https://winscp.net/eng/docs/lang:nl
1. download WinSCP via de link https://winscp.net/download/WinSCP-5.15.3-Setup.exe
1. Volg installatie instructies
1. Start WinSCP
1. Nieuwe Sessie
1. Voer ip adress in b.v. 192.168.0.171
1. login met pi en wachtwoord raspberry

# Activeer WinSCP op PI

```
sudo raspi-config
```

1. 5 Interfacing Options
1. P2 SSH
1. <Ja>
1. <Ok>
1. <Finish>

# WinSCP, Maak verbinding met pi

1. Nieuwe sessie
1. Sessie
    - Bestandprotocol: `SCP`
    - Adres doelcomputer: `192.168.0.107`
    - Poortnummer: `22`
    - Gebruikersnaam: `pi`
    - Wachtwoord: `raspberry`
    - [ Opslaan ]
    - [ Inloggen ]


# FileZilla

## Instellingen

- Algemeen
    - Protocol: `SFTP - SSH File Transfer Protocol`
    - Host: `192.168.0.107`
    - Poort: ``
    - Inlogtype: `Normaal`
    - Gebruiker: `pi`
    - Wachtwoord: `raspberry`
- Geavanceerd
- Standaard lokale map: `C:\Aliconnect\public\alicon\aliconnect.pi\control`
- Standaard externe map: `/home/pi/control`
- [ Verbinden ]


# Setup MCP23017

## Hardware

1. aansluiten MCP23017-pin VDD <-> PI pin 1 3V3
1. aansluiten MCP23017-pin SDA <-> PI pin 3 GPIO2/SDA1 I2C
1. aansluiten MCP23017-pin SCL <-> PI pin 5 GPIO3/SCL1 I2C
1. aansluiten MCP23017-pin VSS <-> PI pin 9 Ground

# Setup I2C Interface

```
sudo raspi-config
```

1. 5 Interfacing Options
1. P5 I2C
1. <Ja>
1. <Ok>
1. <Finish>


1. Kijk met WinSCP of bestand `/dev/i2c-1` bestaat.
1. Maak bestand lees en schrijfbaar.

```
sudo chmod o+rw /dev/i2c*
```

1. Rechten zijn nu `rw-rw-rw-`

1. test i2c

```
i2cdetect -y 1
```

# Remote Sync Config

```json
{
  "logger": {
    "title": "Remote Sync"
  },
  "uploadOnSave": true,
  "useAtomicWrites": false,
  "deleteLocal": false,
  "hostname": "{PI IP Address}",
  "port": "22",
  "ignore": [
    ".remote-sync.json",
    ".git/**"
  ],
  "target": "/home/pi",
  "username": "pi",
  "password": "{pi admin password}",
  "watch": [],
  "transport": "scp"
}
```


# Installeer NodeJS

naar Root user
```
sudo su
```

```
curl -fsSL https://deb.nodesource.com/setup_14.x | bash -
```

Now install it by running:

```
apt-get install -y nodejs
```

# Terug naar pi user
```
su pi
```

# NodeJS lib

```
npm install node-mcp23017 --save
```


# Servoblaster

# Servoblaster, hardware

- Pin 4 5V Power - Rood
- Pin 6 Ground - Bruin
- Pin 12 GPIO 18 - Oranje

# Servoblaster, software

1. get `https://github.com/srcshelton/servoblaster/`
1. kopieer de bestanden van `servoblaster` naar `control/servoblaster`
1. open terminal op PI
1. ga naar folder `control`
    ```
    cd control
    ```
1. ga naar folder `servoblaster`
    ```
    cd servoblaster
    ```
1. maak uitvoerbare servoblaster bestanden van `servod.c` met commando `make`
    ```
    make
    ```
    - resultaat
        ```
        cc -I/opt/vc/include -Wall -Wextra -g -O2 -mcpu=native -o servod servod.c mailbox.c -L/opt/vc/lib -lm -lbcm_host
        ```
1. installeer blaster
    ```
    sudo make install
    ```
    - resultaat
        ```
        [ "`id -u`" = "0" ] || { echo "Must be run as root"; exit 1; }
        install -d -m 0755 -o root -g root /usr/local/sbin
        install -d -m 0755 -o root -g root /etc/init.d
        install -bCSv -m 0755 -o root -g root servod /usr/local/sbin/servod
        install -bCSv -m 0755 -o root -g root init.sysv /etc/init.d/servoblaster
        update-rc.d servoblaster defaults 92 08
        #/etc/init.d/servoblaster start
        ```
1. wijzig rechten anders werkt `./servod` niet
    ```
    sudo chmod 777 /dev
    sudo chmod 777 /dev/mem
    ```
1. Instellen pwm signaal. Start dit programma in de achtergrond m.b.v. `&`. Druk enter na opstarten
    ```
    sudo ./servod --pcm&
    ```
1. Test kanaal 2 / P1-12 heen
    ```
    echo P1-12=100 > /dev/servoblaster
    ```
1. Test kanaal 2 / P1-12 terug
    ```
    echo P1-12=150 > /dev/servoblaster
    ```

# Audio issues

Using PCM is a better option, as the 3.5mm jack also uses the PWM peripheral, so ServoBlaster can interfere with sound output. In my case 3.5mm jack oudio out stoped working in PWM mode, so recommended to run as PCM with --pcm flag.

# Installeer servoblaster voor nodejs

```
npm i servoblaster
```

# Aanpassen node_modules/servoblaster/index.js
```js
servoblaster.createWriteStream = function (pin, max = 217, min = 78) {
	var stream = fs.createWriteStream(SERVOBLASTER_DEV);
	var servo = servoblaster.Transform({ pin: pin });
	servo.pipe(stream);

	stream.on('error', function (err) {
		servo.emit('error', err);
	});
	stream.on('open', function () {
		servo.emit('open');
	});
	servo.pos = (pos) => {
		pos = String(min + parseInt((max-min)/100*pos));
		// console.log(pos);
		servo.write(pos);
	}
	return servo;
};
```
