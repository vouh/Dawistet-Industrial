# Dawistet documentation

Source of truth for the standalone docs site at `/documentation` (signed-in admins) and share links at `/docs/share/{token}`.

| File / folder | Purpose |
| --- | --- |
| `catalog.json` | Groups and topic list (sidebar) |
| `welcome.md` | Overview topic |
| `handbook/` | Client / staff how-to topics |
| `developer/` | Architecture, data model, design, deployment, local setup |

Edit markdown, update `catalog.json` if you add a topic, then deploy. The UI renders markdown on each request.
