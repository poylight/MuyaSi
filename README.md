<p align="center"><img src="images/star.svg" width="110" alt=""></p>
<h1 align="center">muyaSi</h1>
<p align="center">A chat helper for any website or app. She answers in Amharic and English.<br><a href="README.am.md">በአማርኛ ያንብቡ</a> · <a href="https://chat.muyalink.com">chat.muyalink.com</a></p>

<p align="center"><img src="images/chat.png" width="300" alt="The muyaSi chat on a shop's website"></p>

This repository holds the documentation and example code (MIT). The muyaSi service itself is paid: you can create and try a bot for free, and pay when you put it on your website.

## Start in three steps

1. Create an account and a bot at [chat.muyalink.com](https://chat.muyalink.com), and fill in your company's details.
2. Open the bot's **Code and key** page and copy the public key (`msi_…`).
3. Paste this before `</body>` on every page:

```html
<script src="https://chat.muyalink.com/widget.js" data-key="msi_YOUR_KEY" defer></script>
```

## Choose your way

| You have | Use | Example |
|---|---|---|
| Any website | the script | [html](examples/html/index.html) |
| WordPress | the small plugin | [wordpress](examples/wordpress/muyasi/muyasi.php) |
| React or Next.js | a component | [react](examples/react/MuyaSi.jsx) |
| A PHP server | the API | [php](examples/php/muyasi.php), [a full chat page](examples/php-chat-page/index.php) |
| A Node.js server | the API | [node](examples/node/muyasi.mjs) |
| A Python server | the API | [python](examples/python/muyasi.py) |
| A Flutter app | the chat page | [flutter](examples/flutter/muyasi_page.dart) |
| An Android app | the chat page | [android](examples/android/MuyaSiActivity.kt) |
| No website | a link to share | `https://chat.muyalink.com/chat.php?key=msi_YOUR_KEY` |

## Two keys

| Key | Where it goes |
|---|---|
| `msi_…` public | web pages and apps |
| `msk_…` secret | **your server only**, in an environment variable |

## Run an API example

```sh
export MUYASI_SECRET=msk_...
php examples/php/muyasi.php
node examples/node/muyasi.mjs
python3 examples/python/muyasi.py
sh examples/curl/ask.sh
```

## More

- [API reference](docs/api.md)
- [The script: control her from your page](docs/widget.md)
- [Security](SECURITY.md)

Questions: info@muyalink.com · 0929656500. Developed by [Muya Digital Technology](https://digital.muyalink.com).
