#!/usr/bin/env python3
"""Extract exact min/max/copysign assertions from pinned official .wast fixtures."""
import json,pathlib,re,struct,sys
spec=pathlib.Path(sys.argv[1]);out=pathlib.Path(sys.argv[2]);out.mkdir(parents=True,exist_ok=True)
def bits(x,width):
 if 'nan' in x:
  sign=int(x.startswith('-')); payload=int(x.split('0x')[1],16) if '0x' in x else (1<<(22 if width==32 else 51))
  return f'{((sign<<(width-1)) | (((1<<(8 if width==32 else 11))-1)<<(23 if width==32 else 52)) | payload):0{width//4}x}'
 try:v=float.fromhex(x)
 except ValueError:v=float(x)
 try:return struct.pack('>f' if width==32 else '>d',v).hex()
 except OverflowError:return struct.pack('>f' if width==32 else '>d',float('-inf') if v<0 else float('inf')).hex()
for width in (32,64):
 funcs=[];rows=[]
 for file,ops in [(f'f{width}.wast',('min','max')),(f'f{width}_bitwise.wast',('copysign',))]:
  s=(spec/'test/core'/file).read_text()
  for op in ops:
   line=next(x for x in s.splitlines() if x.strip().startswith(f'(func (export "{op}")')); funcs.append(line)
   pat=rf'^\(assert_return \(invoke "{op}" \(f{width}\.const ([^ )]+)\) \(f{width}\.const ([^ )]+)\)\) \(f{width}\.const ([^ )]+)\)\)'
   for i,line in enumerate(s.splitlines(),1):
    m=re.match(pat,line)
    if m:
     a,b,e=m.groups();expected=e if e.startswith('nan:canonical') or e.startswith('nan:arithmetic') else bits(e,width)
     rows.append(dict(file=file,line=i,op=op,a=bits(a,width),b=bits(b,width),expected=expected))
 (out/f'f{width}.wat').write_text('(module\n'+'\n'.join(funcs)+'\n)\n')
 (out/f'f{width}.json').write_text(json.dumps(rows)+'\n')
 print(width,len(rows))
