# Security

- `msi_…` is the **public** key. It is meant to be seen in a web page and works only on the registered website.
- `msk_…` is the **secret** key. Keep it on your server, in an environment variable. Never put it in a web page, a mobile app or a repository.
- If a secret key was seen by someone else, open your bot, then **Code and key → Make a new key**. Both old keys stop at once.

Found a security problem? Please write to info@muyalink.com and do not open a public issue.
