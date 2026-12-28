<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C2737 {
public static function f2737($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l3 = 0;
$l4 = 0;
$l5 = 0;
do {
do {
$t0 = $l0 + 4; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l3 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = ($l3 < $l1);
if ($t1) { break 1; }
$l4 = $l3;
do {
$t2 = $l0 + 8; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$t3 = ($l3 !== (unpack('V', $__astroCompiler_M, $t2)[1]));
if ($t3) { break 1; }
$t4 = C2738::f2738($l0, $l3, 1);
$t5 = (($t4 & 255) !== 2);
if ($t5) { break 3; }
$t6 = $l0 + 4; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$l4 = unpack('V', $__astroCompiler_M, $t6)[1];
} while (false);
$t7 = $l0; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$l5 = ((unpack('V', $__astroCompiler_M, $t7)[1]) + (__mul32($l1, 52))) & 0xFFFFFFFF;
do {
$l3 = __mul32((($l3 - $l1) & 0xFFFFFFFF), 52);
$t8 = ($l3 === 0);
if ($t8) { break 1; }
__copy($__astroCompiler_M, ($l5 + 52) & 0xFFFFFFFF, $l5, $l3);
} while (false);
__copy($__astroCompiler_M, $l5, $l2, 52);
$t9 = $l0 + 4; $t10 = ($l4 + 1) & 0xFFFFFFFF; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$__astroCompiler_M[$t9] = chr($t10 & 255); $__astroCompiler_M[$t9 + 1] = chr(($t10 >> 8) & 255); $__astroCompiler_M[$t9 + 2] = chr(($t10 >> 16) & 255); $__astroCompiler_M[$t9 + 3] = chr(($t10 >> 24) & 255);
return;
} while (false);
C11753::f11753(1097288, 30, 1097320);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C7226::f7226(1);
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
