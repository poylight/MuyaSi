# The script

```html
<script src="https://chat.muyalink.com/widget.js" data-key="msi_YOUR_KEY" defer></script>
```

The public key works on the website you registered and its subdomains. Change the address on the bot's **Code and key** page.

## Control her from your page

```js
muyaSi.open();   // open the chat
muyaSi.close();  // close it
muyaSi.speak();  // say the welcome aloud
muyaSi.quiet();  // stop the voice
```

```html
<button onclick="muyaSi.open()">Chat with us</button>
```

## Good to know

- Browsers allow sound only after the visitor touches the page, so she speaks at the first touch.
- Many phones have no Amharic voice. Record your own welcome on the bot's **Voice** page and it is heard everywhere.
- Photos are looked at on the visitor's own phone. The picture is not sent to us.
- If your website has a Content-Security-Policy, allow `https://chat.muyalink.com` in `script-src`, `connect-src`, `frame-src` and `media-src`, and allow inline styles in `style-src`.

## In an app

Open `https://chat.muyalink.com/chat.php?key=msi_YOUR_KEY` in a WebView. See the [Flutter](../examples/flutter/muyasi_page.dart) and [Android](../examples/android/MuyaSiActivity.kt) examples. The camera and microphone need extra permission code in a WebView; typing works without it.
