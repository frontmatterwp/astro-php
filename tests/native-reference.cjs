const readline=require('node:readline');
const binding=require(process.env.ASTRO_BINDING || '../tooling/reference/node_modules/@astrojs/compiler-binding');
(async()=>{for await (const line of readline.createInterface({input:process.stdin,crlfDelay:Infinity})){
 const {name,source}=JSON.parse(line);
 try{const x=binding.parseAstroSync(source);console.log("{\"name\":"+JSON.stringify(name)+",\"result\":{\"ast\":"+x.ast+",\"diagnostics\":"+JSON.stringify(x.diagnostics)+"}}");}
 catch(e){console.log(JSON.stringify({name,error:String(e)}));}
}})();
