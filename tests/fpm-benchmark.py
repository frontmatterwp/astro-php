#!/usr/bin/env python3
"""FastCGI client for isolated local Unix-socket benchmark; not runtime code."""
import concurrent.futures,json,math,pathlib,subprocess,sys
sock,script,out,limit=sys.argv[1:5]
root=str(pathlib.Path(script).parent)
def request(wp,large):
 params={'GATEWAY_INTERFACE':'CGI/1.1','REQUEST_METHOD':'GET','SCRIPT_FILENAME':script,'SCRIPT_NAME':'/astro-benchmark.php','DOCUMENT_ROOT':root,'SERVER_PROTOCOL':'HTTP/1.1','SERVER_NAME':'localhost','SERVER_PORT':'80','HTTP_HOST':'localhost','REMOTE_ADDR':'127.0.0.1','QUERY_STRING':'wp='+str(int(wp))+('&large=1' if large else ''),'REQUEST_URI':'/astro-benchmark.php','CONTENT_LENGTH':'0'}
 proc=subprocess.run(['cgi-fcgi','-bind','-connect',sock],input=b'',capture_output=True,env=params,timeout=40)
 if proc.returncode:raise RuntimeError('FastCGI client failed: '+proc.stderr.decode(errors='replace')[-2000:])
 payload=proc.stdout.split(b'\r\n\r\n',1)[-1]
 try:return json.loads(payload)
 except ValueError as exc:raise RuntimeError('Non-JSON FPM response: '+proc.stdout.decode(errors='replace')[:1000]) from exc
def q(v,p):return sorted(v)[math.ceil(len(v)*p)-1] if v else None
def stats(v):return {'median':q(v,.5),'p95':q(v,.95),'p99':q(v,.99)}
results=[]
for wp in (False,True):
 for large in (False,True):
  with concurrent.futures.ThreadPoolExecutor(max_workers=4) as e:rows=list(e.map(lambda _:request(wp,large),range(20)))
  ok=[x for x in rows if x.get('resource_rejection') is None]
  rejected=[x for x in rows if x.get('resource_rejection') is not None]
  if not wp and rejected:raise RuntimeError('Standalone FPM parse rejected: '+str(rejected[0]))
  if limit=='256M' and rejected:raise RuntimeError('WordPress at 256 MiB rejected: '+str(rejected[0]))
  results.append({'memory_limit':limit,'wp':wp,'large':large,'requests':len(rows),'successful':len(ok),'resource_rejections':len(rejected),'rejection_reasons':sorted(set(x['resource_rejection'] for x in rejected)), 'pre_parser_allocated':max(x['pre_parser_allocated'] for x in rows),'worker_pids':len(set(x['pid'] for x in rows)),'first_ms':stats([x['first_ms'] for x in ok]),'warm_ms':stats([m for x in ok for m in x['warm_ms']]),'peak_allocated':max(x['peak_allocated'] for x in rows),'peak_used':max(x['peak_used'] for x in rows),'rss_kib':max(x['rss_kib'] for x in rows)})
  print(results[-1],flush=True)
pathlib.Path(out).write_text(json.dumps(results,indent=2)+'\n')
