import hashlib,json,pathlib,sys
out=pathlib.Path(sys.argv[1]);out.mkdir(parents=True,exist_ok=True)
for line in pathlib.Path('fixtures.jsonl').read_text().strip().split('\n'):
 source=json.loads(line)['source'].encode()[:4096]
 (out/hashlib.sha256(source).hexdigest()).write_bytes(source)
