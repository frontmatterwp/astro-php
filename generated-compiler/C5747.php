<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C5747 {
public static function f5747($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l3 = 0;
do {
$t0 = $l0 + 32; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l3 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = ($l1 >= $l3);
if ($t1) { break 1; }
do {
$t2 = $l0 + 28; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l1 = ((unpack('V', $__astroCompiler_M, $t2)[1]) + (__mul32($l1, 12))) & 0xFFFFFFFF;
$t3 = $l1 + 8; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$l0 = unpack('V', $__astroCompiler_M, $t3)[1];
$t4 = $l1; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$t5 = ($l0 !== (unpack('V', $__astroCompiler_M, $t4)[1]));
if ($t5) { break 1; }
C5748::f5748($l1);
} while (false);
$t6 = $l1 + 4; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
__copy($__astroCompiler_M, ((unpack('V', $__astroCompiler_M, $t6)[1]) + (__mul32($l0, 36))) & 0xFFFFFFFF, $l2, 36);
$t7 = $l1 + 8; $t8 = ($l0 + 1) & 0xFFFFFFFF; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$__astroCompiler_M[$t7] = chr($t8 & 255); $__astroCompiler_M[$t7 + 1] = chr(($t8 >> 8) & 255); $__astroCompiler_M[$t7 + 2] = chr(($t8 >> 16) & 255); $__astroCompiler_M[$t7 + 3] = chr(($t8 >> 24) & 255);
return;
} while (false);
C11779::f11779($l1, $l3, 1153864);
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
