#!/usr/bin/env python3
"""Extract integer assertions from official core spec modules."""
import json,pathlib,re,sys
spec=pathlib.Path(sys.argv[1]);out=pathlib.Path(sys.argv[2]);out.mkdir(parents=True,exist_ok=True)
def bits(x,w):
 x=x.replace('_','')
 n=int(x,16 if '0x' in x.lower() else 10)
 return f'{n&((1<<w)-1):0{w//4}x}'
for w in (32,64):
 file=f'i{w}.wast';s=(spec/'test/core'/file).read_text()
 module=s[s.index('(module'):s.index('\n)')+2]
 rows=[]
 for i,line in enumerate(s.splitlines(),1):
  m=re.match(r'^\(assert_(return|trap) \(invoke "([^"]+)" ((?:\(i(?:32|64)\.const [^ )]+\) ?)+)\) (.*)\)$',line)
  if not m:continue
  kind,op,arg,rest=m.groups();args=[bits(x,w) for _,x in re.findall(r'\(i(32|64)\.const ([^ )]+)\)',arg)]
  if kind=='return':
   ret=re.match(r'\(i(32|64)\.const ([^ )]+)\)',rest)
   if not ret:continue
   outwidth=int(ret[1]);expect=bits(ret[2],outwidth)
  else:outwidth=w;expect='trap'
  rows.append(dict(file=file,line=i,op=op,args=args,width=outwidth,expected=expect))
 (out/f'i{w}.wat').write_text(module+'\n')
 (out/f'i{w}.json').write_text(json.dumps(rows)+'\n');print(w,len(rows))
