<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C6183 {
public static function f6183($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l3 = 0;
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$l3 = (($l1 + 4294967272) & 0xFFFFFFFF) & 255;
$t0 = ($l3 >= 15);
if ($t0) { break 2; }
$t1 = (((31745 >> ($l3 & 31)) & 1) === 0);
if ($t1) { break 2; }
$t2 = $l3 + 1160932; if ($t2 < 0 || $t2 + 1 > $__astroCompiler_N) __oob($t2);
$t3 = (($l2 + (ord($__astroCompiler_M[$t2]))) & 0xFFFFFFFF); if ($t3 < 0 || $t3 + 1 > $__astroCompiler_N) __oob($t3);
$l1 = ord($__astroCompiler_M[$t3]);
$t4 = $l3 + 1160916; if ($t4 < 0 || $t4 + 1 > $__astroCompiler_N) __oob($t4);
$t5 = (($l2 + (ord($__astroCompiler_M[$t4]))) & 0xFFFFFFFF); if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$l2 = unpack('V', $__astroCompiler_M, $t5)[1];
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t6 = $l0 + 4; $t7 = $l2; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$__astroCompiler_M[$t6] = chr($t7 & 255); $__astroCompiler_M[$t6 + 1] = chr(($t7 >> 8) & 255); $__astroCompiler_M[$t6 + 2] = chr(($t7 >> 16) & 255); $__astroCompiler_M[$t6 + 3] = chr(($t7 >> 24) & 255);
$t8 = $l0; $t9 = $l1; if ($t8 < 0 || $t8 + 1 > $__astroCompiler_N) __oob($t8);
$__astroCompiler_M[$t8] = chr($t9 & 255);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
