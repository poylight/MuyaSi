import json
import os
import urllib.error
import urllib.request


def muyasi(action, **data):
    req = urllib.request.Request(
        f"https://chat.muyalink.com/api.php?a={action}",
        data=json.dumps(data).encode(),
        headers={"Content-Type": "application/json", "X-Api-Key": os.environ["MUYASI_SECRET"]},
    )
    try:
        with urllib.request.urlopen(req, timeout=20) as res:
            return json.load(res)
    except urllib.error.HTTPError as e:
        return json.load(e)


r = muyasi("ask", text="ዋጋው ስንት ነው?")
print(r["text"] if r["ok"] else r["error"])
