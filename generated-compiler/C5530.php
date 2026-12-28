<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C5530 {
public static function f5530($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l2 = 0;
$l3 = 0;
C5426::f5426($l0, 74, $l1);
do {
$t0 = $l0 + 236; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l2 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = $l0 + 112; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l3 = (unpack('V', $__astroCompiler_M, $t1)[1]) ^ 4294967295;
$t2 = ($l2 <= $l3);
if ($t2) { break 1; }
$t3 = $l0 + 232; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$l3 = ((unpack('V', $__astroCompiler_M, $t3)[1]) + $l3) & 0xFFFFFFFF;
$t4 = $l3; if ($t4 < 0 || $t4 + 1 > $__astroCompiler_N) __oob($t4);
$t5 = $l3; $t6 = (ord($__astroCompiler_M[$t4])) | 4; if ($t5 < 0 || $t5 + 1 > $__astroCompiler_N) __oob($t5);
$__astroCompiler_M[$t5] = chr($t6 & 255);
do {
$t7 = $l1 + 8; if ($t7 < 0 || $t7 + 1 > $__astroCompiler_N) __oob($t7);
$t8 = ((ord($__astroCompiler_M[$t7])) === 255);
if ($t8) { break 1; }
C5452::f5452($l0, ($l1 + 8) & 0xFFFFFFFF);
} while (false);
do {
$t9 = $l0 + 322; if ($t9 < 0 || $t9 + 1 > $__astroCompiler_N) __oob($t9);
$t10 = ((ord($__astroCompiler_M[$t9])) !== 1);
if ($t10) { break 1; }
C5852::f5852($l1, $l0);
} while (false);
C5445::f5445($l0);
return;
} while (false);
C11779::f11779($l3, $l2, 1153864);
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
