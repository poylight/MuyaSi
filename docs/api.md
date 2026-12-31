# API

Every request is a `POST` with JSON in and JSON out.

```
POST https://chat.muyalink.com/api.php?a=ACTION
Content-Type: application/json
X-Api-Key: msk_YOUR_SECRET_KEY
```

Call it from your server. A request that carries the secret key from a browser is refused.

## `ask`: ask a question

| Field | |
|---|---|
| `text` | The customer's question, up to 400 characters. Required. |
| `prev` | The question before. It lets her understand "and for children?". |
| `game` | During a children's game, send back the `game` value of the last answer. |
| `user` | Any id of your customer. It limits how often one person can ask. |

```json
{ "text": "የወንድ ጫማ ስንት ነው?", "user": "customer-17" }
```

```json
{
  "ok": true,
  "text": "ዋጋ፦ የወንድ ጫማ 2,500 ብር",
  "lead": false,
  "chips": [],
  "game": "",
  "about": "",
  "read": false
}
```

| Answer | |
|---|---|
| `text` | The answer. Show it as text, not as HTML. |
| `lead` | When `true`, ask the customer for a phone number and send it with `lead`. |
| `chips` | Questions to show as buttons. |
| `game` | Not empty while a children's game is going on. |

`about` and `read` are used only by our own widget, for photos.

## `hello`: the welcome

Send `{}`. You get the company `name`, its language `lang`, the `welcome` text, and `chips` with the first questions. `voice` and `sex` are used by our own widget.

## `lead`: leave a message

| Field | |
|---|---|
| `contact` | Phone or email. Required. |
| `name` | |
| `msg` | Up to 1000 characters. |
| `user` | Same as above. |

The answer is `{"ok": true}`, and the owner of the bot gets an email.

## Errors

An error looks like `{"ok": false, "error": "NOT_PAID"}`. Some also have a `hint`.

| Error | Status | Meaning |
|---|---|---|
| `WRONG_KEY` | 403 | The key does not exist or was changed. |
| `WRONG_WEBSITE` | 403 | The public key belongs to another website. |
| `SECRET_IN_BROWSER` | 403 | The secret key is in a web page. Remove it and make a new key. |
| `NOT_PAID` | 402 | The payment is not approved or has run out. |
| `EMPTY` | 400 | `text` is empty. |
| `CONTACT` | 400 | `contact` is not a phone or an email. |
| `TOO_MANY` | 429 | Wait a little and try again. |
| `SERVER` | 500 | A problem on our side. |

## Limits

One `user` can ask 30 questions a minute and leave 5 messages an hour. Without `user`, your server can ask 240 questions a minute. Each bot also has an hourly limit.
