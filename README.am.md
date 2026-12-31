<p align="center"><img src="images/star.svg" width="110" alt=""></p>
<h1 align="center">muyaSi</h1>
<p align="center">በማንኛውም ዌብሳይት ወይም መተግበሪያ ላይ በአማርኛና በእንግሊዝኛ የምትመልስ የቻት ረዳት።<br><a href="README.md">Read in English</a> · <a href="https://chat.muyalink.com">chat.muyalink.com</a></p>

<p align="center"><img src="images/chat.png" width="300" alt="muyaSi በሱቅ ዌብሳይት ላይ"></p>

እዚህ ያለው ዶክመንቴሽንና የምሳሌ ኮድ ነው (MIT)። የmuyaSi አገልግሎት ራሱ የሚከፈልበት ነው፤ ቦት መፍጠርና መሞከር ነጻ ነው፣ ዌብሳይትዎ ላይ ሲያስገቧት ይከፍላሉ።

## በሦስት ደረጃ ይጀምሩ

1. [chat.muyalink.com](https://chat.muyalink.com) ላይ መለያ ከፍተው ቦት ይፍጠሩ፤ የድርጅትዎን መረጃ ይሙሉ።
2. የቦቱን **ኮድና ቁልፍ** ገጽ ከፍተው የሕዝብ ቁልፉን (`msi_…`) ይቅዱ።
3. ይህን በእያንዳንዱ ገጽ ላይ ከ`</body>` በፊት ይለጥፉ፦

```html
<script src="https://chat.muyalink.com/widget.js" data-key="msi_YOUR_KEY" defer></script>
```

## የሚስማማዎትን ይምረጡ

| ያለዎት | የሚጠቀሙት | ምሳሌ |
|---|---|---|
| ማንኛውም ዌብሳይት | ስክሪፕቱ | [html](examples/html/index.html) |
| WordPress | ትንሽ ፕለጊን | [wordpress](examples/wordpress/muyasi/muyasi.php) |
| React ወይም Next.js | ኮምፖነንት | [react](examples/react/MuyaSi.jsx) |
| የPHP ሰርቨር | ኤፒአይ | [php](examples/php/muyasi.php)፣ [ሙሉ የቻት ገጽ](examples/php-chat-page/index.php) |
| የNode.js ሰርቨር | ኤፒአይ | [node](examples/node/muyasi.mjs) |
| የPython ሰርቨር | ኤፒአይ | [python](examples/python/muyasi.py) |
| የFlutter መተግበሪያ | የቻት ገጹ | [flutter](examples/flutter/muyasi_page.dart) |
| የAndroid መተግበሪያ | የቻት ገጹ | [android](examples/android/MuyaSiActivity.kt) |
| Claude፣ Cursor ወይም ሌላ AI መተግበሪያ | MCP | [ማገናኛ](docs/mcp.md) |
| ዌብሳይት የለም | የሚጋራ ሊንክ | `https://chat.muyalink.com/chat.php?key=msi_YOUR_KEY` |

## Claudeን ያገናኙ (MCP)

Claude ውስጥ **Settings → Connectors → Add custom connector** ይክፈቱ፤ ይህን ሊንክ ያስገቡ፣ በmuyaSi መለያዎ ይግቡና **ፍቀድ** ይበሉ፦

```
https://chat.muyalink.com/mcp
```

ከዚያ የሚፈልጉትን ይጠይቁ፦ «ለሱቄ የmuyaSi ቦት ፍጠርልኝ»፣ «ዋጋዎቻችንን አስተምራት»፣ «muyaSiን በዚህ ፕሮጀክት ውስጥ አስገባልኝ»። [ስለ MCP ተጨማሪ](docs/mcp.md)።

## ያስተምሯት

በየሥራ ዘርፉ (ሱቅ፣ ክሊኒክ፣ ምግብ ቤት፣ ትምህርት ቤትና ሌሎች) የተለመዱ ጥያቄዎችን አስቀድማ ታውቃለች፤ በድርጅትዎ ስም ትመልሳለች። በቦቱ **አስተምራት** ገጽ ላይ የራስዎን መልሶች (ከፈለጉ ብዙ በአንድ ጊዜ) ይጨምሩ፤ የማይፈልጉትን ዝግጁ መልስ ያጥፉ። ሁልጊዜ የእርስዎ መልስ ይቀድማል።

## ሁለት ቁልፎች

| ቁልፍ | የት ይገባል |
|---|---|
| `msi_…` የሕዝብ | በዌብ ገጽና በመተግበሪያ ውስጥ |
| `msk_…` ሚስጥራዊ | **በሰርቨርዎ ላይ ብቻ**፤ በገጽ፣ በመተግበሪያ ወይም በGitHub ላይ በፍጹም |

ሚስጥራዊ ቁልፉን ሌላ ሰው ካየው፦ **ኮድና ቁልፍ → አዲስ ቁልፍ ፍጠር**።

## ተጨማሪ

- [የኤፒአይ ዝርዝር](docs/api.md)
- [MCP፦ Claudeንና ሌሎች AI መተግበሪያዎችን ማገናኘት](docs/mcp.md)
- [ስክሪፕቱን መቆጣጠር](docs/widget.md)

ጥያቄ ካለዎት፦ info@muyalink.com · 0929656500። የሠራው፦ [Muya Digital Technology](https://digital.muyalink.com)።
