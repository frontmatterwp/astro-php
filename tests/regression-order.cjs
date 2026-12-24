const fs=require('node:fs'),cp=require('node:child_process'),assert=require('node:assert/strict'),path=require('node:path');
const input=fs.readFileSync(path.join(__dirname,'regressions/diagnostic-order.jsonl'),'utf8');
const php=process.env.PHP_BIN||'php';
const run=(cmd,args)=>cp.execFileSync(cmd,args,{input,encoding:'utf8',maxBuffer:20*1024*1024}).trim().split('\n').map(JSON.parse);
const wasm=run('node',[path.join(__dirname,'wasm-reference.cjs')]);
const native=run('node',[path.join(__dirname,'native-reference.cjs')]);
const port=run(php,['-n','-d','memory_limit=64M',path.join(__dirname,'../batch.php')]);
for(let i=0;i<wasm.length;i++){
 assert.deepStrictEqual(port[i].result,wasm[i].result);
 assert.deepStrictEqual(port[i].result.ast,native[i].result.ast);
 const canonical=v=>Array.isArray(v)?v.map(canonical):(v&&typeof v==='object'?Object.fromEntries(Object.keys(v).sort().map(k=>[k,canonical(v[k])])):v);
 const sorted=x=>x.map(y=>JSON.stringify(canonical(y))).sort();
 assert.deepStrictEqual(sorted(port[i].result.diagnostics),sorted(native[i].result.diagnostics));
}
console.log('Diagnostic-order regressions: exact WASM parity, native diagnostic multiset parity.');
