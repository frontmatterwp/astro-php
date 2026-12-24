#!/usr/bin/env python3
"""Dev-only concurrent isolated CLI request simulation for a local installed WP fixture."""
import argparse,concurrent.futures,json,math,subprocess,pathlib
p=argparse.ArgumentParser();p.add_argument('--php',required=True);p.add_argument('--script',required=True);p.add_argument('--requests',type=int,default=20);p.add_argument('--workers',type=int,default=4);p.add_argument('--output',default='audit/wordpress-benchmark.json');a=p.parse_args()
def run(wp,large):
 code=f'$_GET["wp"]="{int(wp)}";'+('$_GET["large"]="1";' if large else '')+'require $argv[1];'
 r=subprocess.run([a.php,'-n','-d','memory_limit=128M','-r',code,a.script],capture_output=True,text=True,timeout=30)
 if r.returncode:raise RuntimeError(r.stderr[-1000:]+r.stdout[-1000:])
 return json.loads(r.stdout)
def quantile(v,q):return sorted(v)[math.ceil(q*len(v))-1]
def stats(v):return {'median':quantile(v,.5),'p95':quantile(v,.95),'p99':quantile(v,.99)}
results=[]
for wp in [False,True]:
 for large in [False,True]:
  with concurrent.futures.ThreadPoolExecutor(max_workers=a.workers) as e:
   rows=list(e.map(lambda _:run(wp,large),range(a.requests)))
  results.append({'wp':wp,'large':large,'source_bytes':rows[0]['source_bytes'],'requests':len(rows),'workers':a.workers,'first_ms':stats([r['first_ms'] for r in rows]),'warm_ms':stats([v for r in rows for v in r['warm_ms']]),'peak_allocated':max(r['peak_allocated'] for r in rows),'peak_used':max(r['peak_used'] for r in rows),'rss_kib':max(r['rss_kib'] for r in rows),'pre_parser_allocated':max(r['pre_parser_allocated'] for r in rows)})
  print(results[-1],flush=True)
pathlib.Path(a.output).write_text(json.dumps(results,indent=2)+'\n')
