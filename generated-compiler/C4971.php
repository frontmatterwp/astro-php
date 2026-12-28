<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4971 {
public static function f4971($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l3 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l3;
$t0 = $l0; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$t1 = $l0 + 4; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
C4746::f4746($l1, unpack('V', $__astroCompiler_M, $t0)[1], unpack('V', $__astroCompiler_M, $t1)[1]);
C4754::f4754($l1);
do {
$t2 = $l0 + 29; if ($t2 < 0 || $t2 + 1 > $__astroCompiler_N) __oob($t2);
$t3 = ((ord($__astroCompiler_M[$t2])) === 0);
if ($t3) { break 1; }
C5201::f5201(($l1 + 160) & 0xFFFFFFFF, 1139802, 8);
} while (false);
$t4 = $l0 + 28; if ($t4 < 0 || $t4 + 1 > $__astroCompiler_N) __oob($t4);
$l4 = ord($__astroCompiler_M[$t4]);
$t5 = (($l4 << (2 & 31)) & 0xFFFFFFFF) + 1142456; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$t6 = $l4 + 1142448; if ($t6 < 0 || $t6 + 1 > $__astroCompiler_N) __oob($t6);
C5201::f5201(($l1 + 160) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t5)[1], ord($__astroCompiler_M[$t6]));
$l4 = ($l0 + 8) & 0xFFFFFFFF;
do {
$t7 = $l0 + 12; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$t8 = ((unpack('V', $__astroCompiler_M, $t7)[1]) === 0);
if ($t8) { break 1; }
C4748::f4748($l1);
} while (false);
C5931::f5931(($l3 + 8) & 0xFFFFFFFF, $l4);
do {
$t9 = $l3 + 12; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$l5 = unpack('V', $__astroCompiler_M, $t9)[1];
$t10 = ($l5 === 0);
if ($t10) { break 1; }
$t11 = $l3 + 8; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$l0 = unpack('V', $__astroCompiler_M, $t11)[1];
$t12 = ($l0 === 0);
if ($t12) { break 1; }
C5066::f5066($l0, $l1, $l2);
$l4 = ($l0 + 36) & 0xFFFFFFFF;
$l0 = ((__mul32($l5, 36)) + 4294967260) & 0xFFFFFFFF;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t13 = ($l0 === 0);
if ($t13) { break 2; }
C4751::f4751($l1);
C4748::f4748($l1);
C5066::f5066($l4, $l1, $l2);
$l0 = ($l0 + 4294967260) & 0xFFFFFFFF;
$l4 = ($l4 + 36) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__astroCompiler_G0 = ($l3 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
