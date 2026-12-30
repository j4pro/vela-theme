#!/usr/bin/env node
// Copies the class names used by Vela Store Setup's templates into
// assets/src/plugin-classes.txt so Tailwind keeps their styles, without the
// theme build depending on where the plugin is checked out.
//
//   npm run sync:plugin-classes                       # plugin next to the theme (wp-content/plugins)
//   npm run sync:plugin-classes -- /path/to/vela-store-setup
import { readFileSync, readdirSync, writeFileSync, statSync } from 'node:fs';
import { join, dirname, resolve } from 'node:path';
import { fileURLToPath } from 'node:url';

const theme = resolve(dirname(fileURLToPath(import.meta.url)), '..');
const plugin = resolve(process.argv[2] || join(theme, '../../plugins/vela-store-setup'));
const dir = join(plugin, 'templates');

const files = [];
const walk = (d) => readdirSync(d).forEach((f) => {
  const p = join(d, f);
  if (statSync(p).isDirectory()) walk(p);
  else if (p.endsWith('.php')) files.push(p);
});
try { walk(dir); } catch { console.error(`No templates found in ${dir}`); process.exit(1); }

// Same idea as Tailwind's extractor: every token between whitespace and quotes.
const tokens = new Set();
for (const f of files) {
  for (const t of readFileSync(f, 'utf8').split(/[\s"'`]+/)) {
    if (/[a-z]/.test(t) && t.length < 120) tokens.add(t);
  }
}
const out = [...tokens].sort().join('\n') + '\n';
writeFileSync(join(theme, 'assets/src/plugin-classes.txt'), out);
console.log(`${tokens.size} tokens from ${files.length} templates → assets/src/plugin-classes.txt`);
