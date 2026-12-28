#!/usr/bin/env python3
"""Deterministically split generated functions and insert cooperative WASM budgets."""
import importlib.util, re, sys
from pathlib import Path
source,output,emitter=map(Path,sys.argv[1:])
spec=importlib.util.spec_from_file_location("wasm2php_lazy", emitter)
module=importlib.util.module_from_spec(spec)
spec.loader.exec_module(module)
s=source.read_text()
# Keep generated state distinct from other wasm2php users.
s=re.sub(r'\$__hb([A-Za-z0-9_]*)',lambda m:'$__astroCompiler_'+m[1],s)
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
assert ns==r'AstroPHP\Internal\CompilerGenerated'
budget=r'\AstroPHP\Internal\CompilerBudget'
# Guard transient growth, before PHP attempts to allocate the copied string.
needle='if ($old + $n > 256) return 0xFFFFFFFF;'
assert prefix.count(needle)==1
prefix=prefix.replace(needle,needle+'\n\t'+budget+'::checkGrowth(($old + $n) * 65536);')
imports=set(re.findall(r'__import_(\w+)\(',s[matches[0].start():]))
allowed={'wasi_snapshot_preview1_'+x for x in ('random_get','environ_get','environ_sizes_get','clock_time_get','fd_write','proc_exit')}
assert imports == allowed, imports
start=prefix.index('// WASI: no environment')
end=prefix.index('function __mem_read',start)
prefix=prefix[:start]+prefix[end:]
# Explicitly guard signed addresses as well as upper bounds.
prefix=prefix.replace('if ($d + $n > strlen($M) - 8 || $s + $n > strlen($M) - 8)', 'if ($d < 0 || $s < 0 || $n < 0 || $d + $n > strlen($M) - 8 || $s + $n > strlen($M) - 8)')
prefix=prefix.replace('if ($d + $n > strlen($M) - 8)', 'if ($d < 0 || $n < 0 || $d + $n > strlen($M) - 8)')
output.mkdir(parents=True,exist_ok=True)
sections=[s[a.start():b.start()] for a,b in zip(matches,matches[1:])]+[s[matches[-1].start():tail]]
guarded=[]
for part in sections:
 first=part.index('{')+1;last=part.rfind('}')
 assert part[last+1:].strip()==''
 # A guard per WASM function call and loop backedge. Finally executes on all returns/traps.
 part=part[:first]+'\n'+budget+'::enter();\ntry {'+part[first:last]+'} finally { '+budget+'::leave(); }\n'+part[last:]
 part=part.replace('while (true) {','while (true) {\n'+budget+'::tick();')
 part=re.sub(r'if \((\$t\d+) \+ (\d+) > \$__astroCompiler_N\) __oob',r'if (\1 < 0 || \1 + \2 > $__astroCompiler_N) __oob',part)
 guarded.append(part)
init=s[tail:]
alloc=re.search(r"'alloc' => (\d+)",init)
parse=re.search(r"'compile_json' => (\d+)",init)
assert alloc and parse
initialize=re.search(r"'_initialize' => (\d+)",init)
assert initialize
init+=f'\nfunction initialize() {{ return f{initialize[1]}(); }}\n'
init+=f'\nfunction allocate_input(int $length): int {{ return f{alloc[1]}($length); }}\n'
init+=f'function compile_input(int $ptr, int $length, int $name, int $nameLength): int {{ return f{parse[1]}($ptr, $length, $name, $nameLength); }}\n'
module.emit_lazy(output,ns,prefix,guarded,init,budget+'::beforeCodeLoad',budget+'::checkpoint')
print(len(guarded),'lazily loaded functions')
