export async function muyasi(action, data = {}) {
  const res = await fetch(`https://chat.muyalink.com/api.php?a=${action}`, {
    method: "POST",
    headers: { "Content-Type": "application/json", "X-Api-Key": process.env.MUYASI_SECRET },
    body: JSON.stringify(data),
  });
  return res.json();
}

const r = await muyasi("ask", { text: "ዋጋው ስንት ነው?" });
console.log(r.ok ? r.text : r.error);
