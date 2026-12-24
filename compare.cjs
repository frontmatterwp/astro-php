const fs=require('node:fs'), assert=require('node:assert/strict');
const read=filename=>fs.readFileSync(filename,'utf8').trimEnd().split('\n').filter(Boolean).map(JSON.parse);
const fixtures=read('fixtures.jsonl');
const refs=new Map(read('reference.jsonl').map(v=>[v.name,v]));
const native=new Map(read('native.jsonl').map(v=>[v.name,v]));
const results={total:fixtures.length,referenceNativeMatches:0,groups:{},versions:{},failures:[]};
function same(a,b) {try{assert.deepStrictEqual(a,b);return true}catch(e){return false}}
for(const f of fixtures){
 const a=refs.get(f.name),b=native.get(f.name);
 if(a?.result && b?.result && same(a.result,b.result)) results.referenceNativeMatches++;
 else results.failures.push({fixture:f.name,stage:'native-reference',native:b,reference:a});
 results.groups[f.group]=(results.groups[f.group]||0)+1;
}
const files=process.argv.length>2?Object.fromEntries(process.argv.slice(2).map(v=>[v,'php-'+v+'.jsonl'])):{'8.2.30':'php-8.2.30.jsonl','8.3.30':'php-8.3.30.jsonl','8.4.16':'php.jsonl','8.5.2':'php-8.5.2.jsonl'};
for(const [version,filename] of Object.entries(files)){
 if(!fs.existsSync(filename)) continue;
 const php=new Map(read(filename).map(v=>[v.name,v]));
 const stats={ast:0,diagnostics:0,full:0,errorCases:0,parseFailures:0,groups:{},minMs:null,medianMs:null,maxMs:null};
 const times=[];
 for(const f of fixtures) {
  const a=native.get(f.name)?.result,b=php.get(f.name)?.result;
  const ast=!!(a&&b&&same(a.ast,b.ast)), diagnostics=!!(a&&b&&same(a.diagnostics,b.diagnostics));
  stats.ast+=Number(ast); stats.diagnostics+=Number(diagnostics);stats.full+=Number(ast&&diagnostics);
  stats.parseFailures+=Number(!b);stats.errorCases+=Number(!!a?.diagnostics?.length);
  const grp=stats.groups[f.group]??={total:0,pass:0};
  grp.total++;grp.pass+=Number(ast&&diagnostics);
  if(!ast||!diagnostics) results.failures.push({fixture:f.name,version,ast,diagnostics,error:php.get(f.name)?.error});
  if(php.get(f.name)?.ms!=null)times.push(php.get(f.name).ms);
 }
 times.sort((a,b)=>a-b); if(times.length){stats.minMs=times[0];stats.medianMs=times[Math.floor(times.length/2)];stats.maxMs=times.at(-1);}
 results.versions[version]=stats;
}
fs.writeFileSync('results.json',JSON.stringify(results,null,2)+'\n');
console.log(JSON.stringify(results,null,2));
if(results.failures.length) process.exitCode=1;
