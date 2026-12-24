#!/usr/bin/env python3
"""Deterministic fixture-seeded mutations and differential execution; dev only."""
import argparse,json,os,pathlib,random,subprocess,time
ROOT=pathlib.Path(__file__).resolve().parents[1]
def mutations(n,seed):
 r=random.Random(seed)
 seeds=[json.loads(s)['source'] for s in (ROOT/'fixtures.jsonl').read_text().strip().split('\n')]
 fragments=['<','>','{','}','</','/>','"',"'",'<!--','-->','---\n','/*','*/','\\','\0','😀','é','\u2028','\r\n','0x','1e309','-0','?.','??','<script>','</script>','</style>','{...x}','<Component/>']
 for i in range(n):
  source=r.choice(seeds)[:4096]
  for _ in range(r.randint(1,5)):
   p=r.randrange(len(source)+1);q=min(len(source),p+r.randrange(32))
   op=r.randrange(5)
   if op==0:source=source[:p]+r.choice(fragments)+source[p:]
   elif op==1:source=source[:p]+source[q:]
   elif op==2:source=source[:p]+r.choice(fragments)+source[q:]
   elif op==3:source=source[:p]
   else:source=source[:p]+source[p:q]*r.randint(2,5)+source[q:]
  yield {'name':f'fuzz-{seed}-{i:06}','source':source}
def run(cmd,items,timeout):
 data=''.join(json.dumps(x,ensure_ascii=True)+'\n' for x in items)
 try:
  p=subprocess.run(cmd,input=data,text=True,capture_output=True,timeout=timeout,cwd=ROOT)
  output=p.stdout;rc=p.returncode;err=p.stderr[-1000:]
 except subprocess.TimeoutExpired as e:
  output=(e.stdout or b'').decode(errors='replace') if isinstance(e.stdout,bytes) else e.stdout or '';rc=-1;err='timeout'
 results={}
 for line in output.split('\n'):
  try:v=json.loads(line);results[v['name']]=v
  except (ValueError,KeyError):pass
 return results,rc,err
def main():
 p=argparse.ArgumentParser();p.add_argument('--count',type=int,default=1000);p.add_argument('--seed',type=int,default=620);p.add_argument('--php',required=True);p.add_argument('--native',required=True);p.add_argument('--output',default='audit/differential.json');p.add_argument('--chunk',type=int,default=40);p.add_argument('--allow-order-only',action='store_true');a=p.parse_args()
 fixtures=list(mutations(a.count,a.seed));start=time.monotonic()
 stats={'seed':a.seed,'generated':len(fixtures),'matches':0,'mismatches':0,'order_only':0,'php_rejections':0,'reference_rejections':0,'process_failures':0,'regressions':[]}
 def equal(x,y):
  # Compare structure with bool distinct from number, JSON numeric representations equivalent.
  if isinstance(x,bool) or isinstance(y,bool):return type(x)==type(y) and x==y
  if isinstance(x,dict) and isinstance(y,dict):return x.keys()==y.keys() and all(equal(x[k],y[k]) for k in x)
  if isinstance(x,list) and isinstance(y,list):return len(x)==len(y) and all(equal(v,w) for v,w in zip(x,y))
  return x==y
 def check(items):
  left,lrc,le=run(['node',a.native],items,20)
  right,rrc,re=run([a.php,'-n','-d','memory_limit=64M','batch.php'],items,20)
  if (lrc or rrc or len(left)!=len(items) or len(right)!=len(items)) and len(items)>1:
   mid=len(items)//2;check(items[:mid]);check(items[mid:]);return
  for x in items:
   name=x['name'];l=left.get(name,{});r=right.get(name,{})
   if not l.get('result') and ('error' in l or lrc):stats['reference_rejections']+=1
   elif not r.get('result') and ('error' in r or rrc):stats['php_rejections']+=1
   elif 'result' in l and 'result' in r and equal(l['result'],r['result']):stats['matches']+=1;continue
   elif 'result' in l and 'result' in r and equal(l['result']['ast'],r['result']['ast']) and sorted(json.dumps(d,sort_keys=True,ensure_ascii=True) for d in l['result']['diagnostics'])==sorted(json.dumps(d,sort_keys=True,ensure_ascii=True) for d in r['result']['diagnostics']):
    stats['order_only']+=1
   else:stats['mismatches']+=1
   if lrc or rrc:stats['process_failures']+=1
   # bounded saved reproducers; all fixture names remain deterministic from seed
   if len(stats['regressions'])<100:stats['regressions'].append({'fixture':x,'native':l.get('error') or (f'process {lrc}: {le}' if lrc else l.get('result')),'php':r.get('error') or (f'process {rrc}: {re}' if rrc else r.get('result'))})
 for i in range(0,len(fixtures),a.chunk):
  check(fixtures[i:i+a.chunk])
  if i%1000==0:print('progress',i,stats['matches'],stats['mismatches'],stats['process_failures'],flush=True)
 stats['seconds']=round(time.monotonic()-start,3)
 pathlib.Path(a.output).write_text(json.dumps(stats,ensure_ascii=False,indent=2))
 print({k:v for k,v in stats.items() if k!='regressions'})
 if stats['mismatches'] or stats['process_failures'] or stats['php_rejections'] or stats['reference_rejections'] or (stats['order_only'] and not a.allow_order_only): raise SystemExit(1)
if __name__=='__main__':main()
