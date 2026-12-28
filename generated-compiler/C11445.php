<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C11445 {
public static function f11445($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l1 = 0;
C73::f73();
do {
$t0 = C69::f69(20, 4);
$l1 = $t0;
$t1 = $l1;
if ($t1) { break 1; }
C11732::f11732(4, 20);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t2 = $l1; $t3 = 4294967297; if ($t2 < 0 || $t2 + 8 > $__astroCompiler_N) __oob($t2);
__st64($__astroCompiler_M, $t2, $t3);
$t4 = $l0; if ($t4 < 0 || $t4 + 8 > $__astroCompiler_N) __oob($t4);
$t5 = $l1 + 8; $t6 = unpack('P', $__astroCompiler_M, $t4)[1]; if ($t5 < 0 || $t5 + 8 > $__astroCompiler_N) __oob($t5);
__st64($__astroCompiler_M, $t5, $t6);
$t7 = $l0 + 8; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$t8 = $l1 + 16; $t9 = unpack('V', $__astroCompiler_M, $t7)[1]; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$__astroCompiler_M[$t8] = chr($t9 & 255); $__astroCompiler_M[$t8 + 1] = chr(($t9 >> 8) & 255); $__astroCompiler_M[$t8 + 2] = chr(($t9 >> 16) & 255); $__astroCompiler_M[$t8 + 3] = chr(($t9 >> 24) & 255);
return $l1;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
