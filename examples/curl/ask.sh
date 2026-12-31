#!/bin/sh
curl -X POST "https://chat.muyalink.com/api.php?a=ask" \
  -H "Content-Type: application/json" \
  -H "X-Api-Key: $MUYASI_SECRET" \
  -d '{"text": "ዋጋው ስንት ነው?"}'
