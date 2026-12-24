#!/usr/bin/env python3
"""Deterministically split generated functions and insert cooperative WASM budgets."""
import re, sys
from pathlib import Path
source,output,chunk_bytes=Path(sys.argv[1]),Path(sys.argv[2]),int(sys.argv[3])
s=source.read_text()
# Keep generated state distinct from other wasm2php users.
s=re.sub(r'\$__hb([A-Za-z0-9_]*)',lambda m:'$__astroPHP_'+m[1],s)
matches=list(re.finditer(r'^function f\d+\(',s,re.M))
tail=s.index('function __init(): void {')
assert matches and matches[-1].start()<tail
assert len(matches)==len(set(m.group(0) for m in matches))
prefix=s[:matches[0].start()]
# Upstream wasm2php has a HarfBuzz-specific banner, which is not true of this input.
start=prefix.index('// HarfBuzz (Old MIT')
end=prefix.index('namespace ',start)
prefix=prefix[:start]+'// Astro compiler-rs / OXC compiled to WebAssembly; translated using wasm2php.\n// See LICENSE-astro-compiler, LICENSE-oxc and LICENSE-wasm2php; dependency notices apply.\n'+prefix[end:]
ns=re.search(r'^namespace ([^;]+);$',prefix,re.M).group(1)
assert ns==r'AstroPHP\Internal\Generated'
budget=r'\AstroPHP\Internal\Budget'
# Guard transient growth, before PHP attempts to allocate the copied string.
needle='if ($old + $n > 64) return 0xFFFFFFFF;'
assert prefix.count(needle)==1
prefix=prefix.replace(needle,needle+'\n\t'+budget+'::checkGrowth(($old + $n) * 65536);')
# Explicitly guard signed addresses as well as upper bounds.
prefix=prefix.replace('if ($d + $n > strlen($M) - 8 || $s + $n > strlen($M) - 8)', 'if ($d < 0 || $s < 0 || $n < 0 || $d + $n > strlen($M) - 8 || $s + $n > strlen($M) - 8)')
prefix=prefix.replace('if ($d + $n > strlen($M) - 8)', 'if ($d < 0 || $n < 0 || $d + $n > strlen($M) - 8)')
output.mkdir(parents=True,exist_ok=True)
sections=[s[a.start():b.start()] for a,b in zip(matches,matches[1:])]+[s[matches[-1].start():tail]]
chunks=[];buf=''
for part in sections:
 first=part.index('{')+1;last=part.rfind('}')
 assert part[last+1:].strip()==''
 # A guard per WASM function call and loop backedge. Finally executes on all returns/traps.
 part=part[:first]+'\n'+budget+'::enter();\ntry {'+part[first:last]+'} finally { '+budget+'::leave(); }\n'+part[last:]
 part=part.replace('while (true) {','while (true) {\n'+budget+'::tick();')
 part=re.sub(r'if \((\$t\d+) \+ (\d+) > \$__astroPHP_N\) __oob',r'if (\1 < 0 || \1 + \2 > $__astroPHP_N) __oob',part)
 if buf and len(buf.encode())+len(part.encode())>chunk_bytes:chunks.append(buf);buf=''
 buf+=part
if buf:chunks.append(buf)
files=[]
for i,chunk in enumerate(chunks):
 name=f'chunk_{i:04}.php';files.append(name)
 (output/name).write_text(f'<?php\nnamespace {ns};\n'+chunk)
init=s[tail:]
alloc=re.search(r"'alloc' => (\d+)",init)
parse=re.search(r"'parse_json' => (\d+)",init)
assert alloc and parse
init+=f'\nfunction allocate_input(int $length): int {{ return f{alloc[1]}($length); }}\n'
init+=f'function parse_input(int $ptr, int $length): int {{ return f{parse[1]}($ptr, $length); }}\n'
(output/'init.php').write_text(f'<?php\nnamespace {ns};\n'+init)
(output/'generated.php').write_text(prefix+''.join(f"require_once __DIR__ . '/{n}';\n" for n in files)+"require_once __DIR__ . '/init.php';\n")
print(len(chunks),'chunks, max bytes',max(len(x.encode()) for x in chunks))
