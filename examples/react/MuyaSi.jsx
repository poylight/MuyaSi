"use client";
import { useEffect } from "react";

export default function MuyaSi() {
  useEffect(() => {
    if (document.getElementById("muyasi")) return;
    const s = document.createElement("script");
    s.id = "muyasi";
    s.src = "https://chat.muyalink.com/widget.js";
    s.dataset.key = "msi_YOUR_KEY";
    document.body.appendChild(s);
  }, []);
  return null;
}
