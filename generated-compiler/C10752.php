<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C10752 {
public static function f10752($l0, $l1, $l2, $l3) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l4 = 0;
do {
$t0 = $l0 + 8; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l4 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = ($l4 < $l1);
if ($t1) { break 1; }
do {
$t2 = $l0; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$t3 = ($l4 !== (unpack('V', $__astroCompiler_M, $t2)[1]));
if ($t3) { break 1; }
C10744::f10744($l0);
} while (false);
$t4 = $l0 + 4; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$l3 = ((unpack('V', $__astroCompiler_M, $t4)[1]) + (__mul32($l1, 160))) & 0xFFFFFFFF;
do {
$t5 = ($l4 <= $l1);
if ($t5) { break 1; }
$l1 = __mul32((($l4 - $l1) & 0xFFFFFFFF), 160);
$t6 = ($l1 === 0);
if ($t6) { break 1; }
__copy($__astroCompiler_M, ($l3 + 160) & 0xFFFFFFFF, $l3, $l1);
} while (false);
__copy($__astroCompiler_M, $l3, $l2, 160);
$t7 = $l0 + 8; $t8 = ($l4 + 1) & 0xFFFFFFFF; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$__astroCompiler_M[$t7] = chr($t8 & 255); $__astroCompiler_M[$t7 + 1] = chr(($t8 >> 8) & 255); $__astroCompiler_M[$t7 + 2] = chr(($t8 >> 16) & 255); $__astroCompiler_M[$t7 + 3] = chr(($t8 >> 24) & 255);
return;
} while (false);
C11738::f11738($l1, $l4, $l3);
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
