const readline=require('node:readline'),fs=require('node:fs'),path=require('node:path');
const moduleBytes=fs.readFileSync(path.join(__dirname,'../astro_parser_poc.wasm'));
const moduleObject=new WebAssembly.Module(moduleBytes);
if(WebAssembly.Module.imports(moduleObject).length!==0)throw new Error('Unexpected imports');
(async()=>{for await(const line of readline.createInterface({input:process.stdin,crlfDelay:Infinity})){
 const {name,source}=JSON.parse(line);
 try{
  const {memory,alloc,parse_json}=new WebAssembly.Instance(moduleObject).exports;
  const src=Buffer.from(source),p=alloc(src.length);
  new Uint8Array(memory.buffer,p,src.length).set(src);
  const out=parse_json(p,src.length),bytes=new Uint8Array(memory.buffer);
  const end=bytes.indexOf(0,out); if(end<0)throw Error('Missing output terminator');
  const json=Buffer.from(bytes.subarray(out,end)).toString('utf8');
  console.log('{"name":'+JSON.stringify(name)+',"result":'+json+'}');
 }catch(e){console.log(JSON.stringify({name,error:String(e)}));}
}})();
