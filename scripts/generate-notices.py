#!/usr/bin/env python3
"""Generate attribution from locked Cargo metadata and cargo-about JSON, build-time only."""
import hashlib,json,pathlib,shutil,sys
root=pathlib.Path(__file__).resolve().parents[1]
report=pathlib.Path(sys.argv[1]);metadata=pathlib.Path(sys.argv[2]);rustdoc=pathlib.Path(sys.argv[3])
r=json.load(report.open());meta=json.load(metadata.open())
lic=root/'licenses';lic.mkdir(exist_ok=True)
lines=['AstroPHP third-party notices (pinned parser source, target wasm32-unknown-unknown)',
'Astro compiler-rs, OXC and wasm2php notices: see LICENSE-astro-compiler, LICENSE-oxc, LICENSE-wasm2php.',
'Rust standard library notices: see licenses/rust-std-COPYRIGHT-library.html and accompanying Rust license texts.',
'Original license terms remain applicable to their respective components. The first-party project license does not replace them.','']
entries=[]
selected=[]
for x in r['licenses']:
 used=sorted({y['crate']['name']+' '+y['crate']['version'] for y in x['used_by']})
 selected.append((x['id'],hashlib.sha256(x['text'].encode()).hexdigest(),x,used))
for _,h,x,used in sorted(selected,key=lambda y:(y[0],y[1])):
 lines+=['='*78,f"{x['name']} ({x['id']})",'Used by: '+', '.join(used),'',x['text'],'']
 entries.append({'spdx':x['id'],'used_by':used,'text_sha256':h})
grouped={}
for p in meta['packages']:
 if p['name']=='astro_parser_poc':continue
 path=pathlib.Path(p['manifest_path']).parent
 files=[f for f in path.iterdir() if f.is_file() and any(w in f.name.upper() for w in ['LICENSE','COPYING','NOTICE','COPYRIGHT'])]
 if p.get('license_file'):
  f=path/p['license_file']
  if f.is_file() and f not in files:files.append(f)
 if p['name']=='oxc_index' and not files:
  vcs=json.loads((path/'.cargo_vcs_info.json').read_text())
  assert vcs['git']['sha1']=='398e7357fdf40cc9e363b9269ba7e3c0abe6ca77','Review new oxc_index source license'
  files=[lic/'oxc-index-vec-MIT.txt']
 elif not files and p['name'].startswith('oxc_'):files=[root/'LICENSE-oxc']
 if not files:raise RuntimeError('Missing actual source license '+p['name'])
 for f in files:
  data=f.read_bytes();h=hashlib.sha256(data).hexdigest()
  if h not in grouped:grouped[h]={'text':data.decode('utf8',errors='replace'),'used_by':[]}
  grouped[h]['used_by'].append(f"{p['name']} {p['version']} ({f.name})")
lines+=['='*78,'Additional exact source LICENSE / NOTICE / COPYRIGHT texts (deduplicated by SHA-256).','']
for h,x in sorted(grouped.items()):lines+=['-'*78,'SHA-256 '+h,'Files: '+', '.join(sorted(x['used_by'])),x['text'],'']
(root/'THIRD_PARTY_NOTICES.txt').write_text('\n'.join(lines))
shutil.copyfile(rustdoc/'COPYRIGHT-library.html',lic/'rust-std-COPYRIGHT-library.html')
for name in ['MIT','Apache-2.0','Unicode-3.0','BSD-2-Clause','LLVM-exception','ISC','NCSA','BSD-3-Clause']:
 path=rustdoc/'licenses'/f'{name}.txt'
 if path.exists():shutil.copyfile(path,lic/f'rust-std-{name}.txt')
summary={'tool':'cargo-about 0.9.3','target':'wasm32-unknown-unknown','cargo_about_success':True,'resolved_packages':len(r['crates']),'selected_licenses':[{k:x[k] for k in ('id','count')} for x in r['overview']],'selected_text_groups':len(entries),'original_text_groups':len(grouped),'original_dependency_count':len(meta['packages'])-1,'selected_texts':entries,'oxc_index_source':'https://github.com/oxc-project/oxc-index-vec/blob/398e7357fdf40cc9e363b9269ba7e3c0abe6ca77/LICENSE','rust_std_notice':'Rust 1.100.1 COPYRIGHT-library.html (unmodified; all targets inventory)'}
(root/'audit/evidence').mkdir(parents=True,exist_ok=True)
(root/'audit/evidence/license-review.json').write_text(json.dumps(summary,indent=2)+'\n')
print('Source license groups:',len(grouped),'Selected groups:',len(entries))
