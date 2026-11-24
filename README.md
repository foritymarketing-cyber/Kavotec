# Kavotec Website

Individuelles WordPress-Block-Theme mit Funktions-Plugin für die Kavotec GmbH, Mainz.
Anforderungen: `MASTER-PROMPT.md` · Architektur und Phasen: `PROJECT-PLAN.md` · Inhalte: `docs/INHALTSKONZEPT.md` · Arbeitsregeln: `CLAUDE.md`

## Struktur

| Ordner | Inhalt |
|---|---|
| `theme/kavotec/` | Block-Theme (Darstellung: theme.json, Templates, Patterns, Schriften) |
| `plugin/kavotec-core/` | Plugin (Blöcke, Projekte, Formular, SEO, Unternehmensdaten, Schutz, Scroll-Video) |
| `tools/` | Hilfsskripte (Symlinks, ZIP-Build) |
| `inhalte/` | Bildmaterial für den späteren Import, wird nicht veröffentlicht |
| `docs/` | Konzept, Bildlizenzen, interne Unterlagen, wird nicht veröffentlicht |

## Lokale Entwicklung

1. In der App „Local“ läuft die Site `kavotec` unter http://kavotec.local.
2. Theme und Plugin einbinden:
   ```bash
   bash tools/link-local.sh
   ```
3. Abhängigkeiten für den Block-Build installieren und bauen:
   ```bash
   npm install
   npm run build
   ```

## Auslieferung

```bash
npm run zip
```
erzeugt `dist/kavotec-theme.zip` und `dist/kavotec-core.zip`, die sich in jedem WordPress unter „Design › Themes“ bzw. „Plugins“ installieren lassen.
