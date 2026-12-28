<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C11509 {
public static function f11509($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l3 = ($l2 + 4294967288) & 0xFFFFFFFF;
$l4 = ($l2 + 4294967295) & 0xFFFFFFFF;
$l5 = ($l1 << (1 & 31)) & 0xFFFFFFFF;
$l6 = $l5 | 1;
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t0 = $l6 & 16777216;
if ($t0) { break 2; }
$l3 = ($l3 + 4294967295) & 0xFFFFFFFF;
$l6 = ($l6 << (1 & 31)) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t1 = $l0 + 12; $t2 = $l3; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$__astroCompiler_M[$t1] = chr($t2 & 255); $__astroCompiler_M[$t1 + 1] = chr(($t2 >> 8) & 255); $__astroCompiler_M[$t1 + 2] = chr(($t2 >> 16) & 255); $__astroCompiler_M[$t1 + 3] = chr(($t2 >> 24) & 255);
$t3 = $l0 + 4; $t4 = $l3; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$__astroCompiler_M[$t3] = chr($t4 & 255); $__astroCompiler_M[$t3 + 1] = chr(($t4 >> 8) & 255); $__astroCompiler_M[$t3 + 2] = chr(($t4 >> 16) & 255); $__astroCompiler_M[$t3 + 3] = chr(($t4 >> 24) & 255);
$t5 = $l0 + 8; $t6 = ($l6 << (7 & 31)) & 0xFFFFFFFF; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$__astroCompiler_M[$t5] = chr($t6 & 255); $__astroCompiler_M[$t5 + 1] = chr(($t6 >> 8) & 255); $__astroCompiler_M[$t5 + 2] = chr(($t6 >> 16) & 255); $__astroCompiler_M[$t5 + 3] = chr(($t6 >> 24) & 255);
$l6 = (int)(($l1 === 8388608));
$t7 = $l0; $t8 = ((($l6) ? 33554431 : (($l5 + 4294967295) & 0xFFFFFFFF)) << ((((($l6) ? (($l2 + 30) & 0xFFFFFFFF) : $l4) - $l3) & 0xFFFFFFFF) & 31)) & 0xFFFFFFFF; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$__astroCompiler_M[$t7] = chr($t8 & 255); $__astroCompiler_M[$t7 + 1] = chr(($t8 >> 8) & 255); $__astroCompiler_M[$t7 + 2] = chr(($t8 >> 16) & 255); $__astroCompiler_M[$t7 + 3] = chr(($t8 >> 24) & 255);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
