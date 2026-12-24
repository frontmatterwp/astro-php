<?php
declare(strict_types=1);

/** Parse UTF-8 Astro source; the generated PHP is loaded only on the first call. */
function parse_astro(string $source): string {
    // Bound caller input before loading/allocating the parser. WASM memory is separately capped at 4 MiB.
    $length = strlen($source);
    if ($length > 524288) throw new LengthException('Astro source exceeds the 512 KiB input limit');
    if (preg_match('//u', $source) !== 1) throw new InvalidArgumentException('Astro source must be valid UTF-8');
    require_once __DIR__.'/generated/generated.php';
    \AstroValidation\__init();
    $alloc='\\AstroValidation\\f'.\AstroValidation\EXPORTS['alloc'];
    $parse='\\AstroValidation\\f'.\AstroValidation\EXPORTS['parse_json'];
    try {
        $p=$alloc($length);
        global $__hbM,$__hbN;
        if ($p < 0 || $length > $__hbN || $p > $__hbN-$length)
            throw new RuntimeException('Invalid parser input allocation');
        \AstroValidation\__mem_write($p,$source);
        $out=$parse($p,$length);
        if ($out < 0 || $out >= $__hbN) throw new RuntimeException('Invalid parser output pointer');
        $end=strpos($__hbM,"\0",$out);
        if ($end===false || $end >= $__hbN) throw new RuntimeException('Invalid parser output terminator');
        return \AstroValidation\__mem_read($out,$end-$out);
    } finally {
        // No linear memory or function-table state retained after success or trap.
        $GLOBALS['__hbM']='';
        $GLOBALS['__hbN']=0;
        $GLOBALS['__hbT']=[];
    }
}
if (realpath($_SERVER['SCRIPT_FILENAME'] ?? '') === __FILE__) echo parse_astro(stream_get_contents(STDIN));
