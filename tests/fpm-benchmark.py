#!/usr/bin/env python3
"""FastCGI client for isolated local Unix-socket benchmark; not runtime code."""
import concurrent.futures,json,math,pathlib,socket,struct,sys
sock,script,out=sys.argv[1:4]
root=str(pathlib.Path(script).parent)
def record(t,body=b''):
 pad=(-len(body))%8
 return struct.pack('!BBHHBB',1,t,1,len(body),pad,0)+body+b'\0'*pad
def field(x):
 x=x.encode(); n=len(x)
 return (bytes([n]) if n<128 else struct.pack('!I',n|0x80000000))+x
def readexact(s,n):
 data=b''
 while len(data)<n:
  x=s.recv(n-len(data))
  if not x:raise RuntimeError('Unexpected FastCGI EOF')
  data+=x
 return data
def request(wp,large):
 params={'GATEWAY_INTERFACE':'CGI/1.1','REQUEST_METHOD':'GET','SCRIPT_FILENAME':script,'SCRIPT_NAME':'/astro-benchmark.php','DOCUMENT_ROOT':root,'SERVER_PROTOCOL':'HTTP/1.1','SERVER_NAME':'localhost','SERVER_PORT':'80','HTTP_HOST':'localhost','REMOTE_ADDR':'127.0.0.1','QUERY_STRING':'wp='+str(int(wp))+('&large=1' if large else ''),'REQUEST_URI':'/astro-benchmark.php','CONTENT_LENGTH':'0'}
 payload=b''.join(field(k)+field(v) for k,v in params.items())
 with socket.socket(socket.AF_UNIX,socket.SOCK_STREAM) as s:
  s.settimeout(30);s.connect(sock)
  s.sendall(record(1,struct.pack('!HB5x',1,0))+record(4,payload)+record(4)+record(5))
  stdout=b'';stderr=b''
  while True:
   v,t,rid,n,pad,_=struct.unpack('!BBHHBB',readexact(s,8));body=readexact(s,n);readexact(s,pad)
   if t==6:stdout+=body
   elif t==7:stderr+=body
   elif t==3:break
  if stderr:print(stderr.decode(errors='replace'),file=sys.stderr)
  payload=stdout.split(b'\r\n\r\n',1)[-1]
  return json.loads(payload)
def q(v,p):return sorted(v)[math.ceil(len(v)*p)-1]
def stats(v):return {'median':q(v,.5),'p95':q(v,.95),'p99':q(v,.99)}
results=[]
for wp in (False,True):
 for large in (False,True):
  with concurrent.futures.ThreadPoolExecutor(max_workers=4) as e:rows=list(e.map(lambda _:request(wp,large),range(20)))
  results.append({'wp':wp,'large':large,'requests':len(rows),'worker_pids':len(set(x['pid'] for x in rows)),'first_ms':stats([x['first_ms'] for x in rows]),'warm_ms':stats([m for x in rows for m in x['warm_ms']]),'peak_allocated':max(x['peak_allocated'] for x in rows),'peak_used':max(x['peak_used'] for x in rows),'rss_kib':max(x['rss_kib'] for x in rows)})
  print(results[-1],flush=True)
pathlib.Path(out).write_text(json.dumps(results,indent=2)+'\n')
