import re,sys,collections
names={}; costs=collections.Counter();calls=collections.Counter();current='';called='';edge=False
for l in open(sys.argv[1],errors='replace'):
 l=l.strip()
 if l.startswith(('fn=','cfn=')):
  key=l.split('=',1)[1];m=re.match(r'\((\d+)\)\s*(.*)',key)
  if m:
   if m[2]:names[m[1]]=m[2]
   key=names.get(m[1],key)
  if l.startswith('fn='):current=key;edge=False
  else: called=key
 elif l.startswith('calls='):calls[called]+=int(l.split('=')[1].split()[0]);edge=True
 elif re.match(r'^\d+\s+\d+',l):
  fields=l.split()
  if not edge:costs[current]+=int(fields[1])
  edge=False
print('Highest self costs')
for k,v in costs.most_common(40):print(v,calls[k],k)
print('Highest call counts')
for k,v in calls.most_common(40):print(v,costs[k],k)
