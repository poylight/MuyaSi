# MCP: connect Claude and other AI apps

MCP lets an AI app use muyaSi directly. It can create a bot, fill in its details, teach it, try it and put the code in your project.

Address: `https://chat.muyalink.com/mcp` (streamable HTTP)

## Claude

1. Open **Settings → Connectors → Add custom connector**.
2. Paste `https://chat.muyalink.com/mcp`.
3. Sign in with your muyaSi account and press **Allow**. There is no key to copy.

## Claude Code

```sh
claude mcp add --transport http muyasi https://chat.muyalink.com/mcp
```

Then type `/mcp` in Claude Code and sign in.

## Cursor

Add this to `.cursor/mcp.json` ([file](../examples/mcp/cursor.json)):

```json
{
  "mcpServers": {
    "muyasi": { "url": "https://chat.muyalink.com/mcp" }
  }
}
```

## VS Code

Add this to `.vscode/mcp.json` ([file](../examples/mcp/vscode.json)):

```json
{
  "servers": {
    "muyasi": { "type": "http", "url": "https://chat.muyalink.com/mcp" }
  }
}
```

## What you can say

- “Create a muyaSi bot for my shop. These are the prices…”
- “Show me the questions she could not answer, and teach her these answers…”
- “Put muyaSi in this project.”

## Tools

| Tool | What it does |
|---|---|
| `integration_guide` | how to add muyaSi, step by step |
| `list_bots` | your bots |
| `get_code` | the code for HTML, WordPress, React, PHP, Node, Python, Flutter, Android and curl |
| `get_details`, `update_details` | read and fill in what a bot knows about your company |
| `create_bot` | make a new bot |
| `section_knowledge`, `switch_knowledge` | the ready answers for your kind of work; switch one off or on |
| `list_answers`, `teach`, `delete_answer` | your own questions and answers |
| `ask_bot` | ask her a question and see the answer |
| `unanswered_questions` | what visitors asked and she did not know |
| `visitor_messages` | messages visitors left for you |

## What apps cannot do

They cannot pay, delete a bot or see your secret key. They see only your own bots. To stop them, open **Account** on chat.muyalink.com and press **Disconnect all**; changing your password also stops them.

## On a server, without signing in

Send a bot's secret key as `Authorization: Bearer msk_…`. This can only read and ask that one bot. Keep the key on your server, never in a web page, an app or a public repository.
