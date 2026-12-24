#!/usr/bin/env python3
"""Split wasm2php's deterministic top-level function output without changing function bodies."""
import re, sys
from pathlib import Path
source,output,chunk_bytes=Path(sys.argv[1]),Path(sys.argv[2]),int(sys.argv[3])
s=source.read_text()
matches=list(re.finditer(r'^function f\d+\(',s,re.M))
tail=s.index('function __init(): void {')
assert matches and matches[-1].start()<tail
assert len(matches)==len(set(m.group(0) for m in matches))
prefix=s[:matches[0].start()]
ns=re.search(r'^namespace ([^;]+);$',prefix,re.M).group(1)
output.mkdir(parents=True,exist_ok=True)
sections=[s[a.start():b.start()] for a,b in zip(matches,matches[1:])]+[s[matches[-1].start():tail]]
chunks=[];buf=''
for part in sections:
 if buf and len(buf.encode())+len(part.encode())>chunk_bytes:chunks.append(buf);buf=''
 buf+=part
if buf:chunks.append(buf)
assert ''.join(chunks)==s[matches[0].start():tail]
files=[]
for i,chunk in enumerate(chunks):
 name=f'chunk_{i:04}.php';files.append(name)
 (output/name).write_text(f'<?php\nnamespace {ns};\n'+chunk)
(output/'init.php').write_text(f'<?php\nnamespace {ns};\n'+s[tail:])
(output/'generated.php').write_text(prefix+''.join(f"require_once __DIR__ . '/{n}';\n" for n in files)+"require_once __DIR__ . '/init.php';\n")
print(len(chunks),'chunks, max bytes',max(len(x.encode()) for x in chunks))
