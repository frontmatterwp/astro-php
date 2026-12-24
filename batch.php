<?php
declare(strict_types=1);
require __DIR__.'/parse.php';
while (($line = fgets(STDIN)) !== false) {
    $fixture = json_decode($line, true, 512, JSON_THROW_ON_ERROR);
    $start=hrtime(true);
    try {
        $result=parse_astro($fixture['source']);
        // PHP decoder only validates, without round-tripping the parser's AST.
        json_decode($result, false, 512, JSON_THROW_ON_ERROR);
        $out='{"name":'.json_encode($fixture['name']).',"result":'.$result.',"bytes":'.memory_get_usage(false).',"ms":'.((hrtime(true)-$start)/1e6).'}';
    } catch (Throwable $t) {
        $out=json_encode(['name'=>$fixture['name'],'error'=>get_class($t).': '.$t->getMessage(),'bytes'=>memory_get_usage(false)]);
    }
    echo $out, "\n";
    fflush(STDOUT);
}
