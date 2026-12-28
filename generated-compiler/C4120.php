<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4120 {
public static function f4120($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l1 = ($__astroCompiler_G0 - 48) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l1;
$t0 = $l0 + 288; if ($t0 < 0 || $t0 + 8 > $__astroCompiler_N) __oob($t0);
$l4 = unpack('P', $__astroCompiler_M, $t0)[1];
C3552::f3552($l0, 109);
$t1 = $l0 + 553; if ($t1 < 0 || $t1 + 1 > $__astroCompiler_N) __oob($t1);
$l2 = ord($__astroCompiler_M[$t1]);
$t2 = $l0 + 553; $t3 = $l2 | 1; if ($t2 < 0 || $t2 + 1 > $__astroCompiler_N) __oob($t2);
$__astroCompiler_M[$t2] = chr($t3 & 255);
$l3 = ($l4 & 0xFFFFFFFF);
C3587::f3587(($l1 + 12) & 0xFFFFFFFF, $l0, 132, 100, $l3, ((__shru64($l4, 32)) & 0xFFFFFFFF));
$t4 = $l0 + 553; $t5 = $l2; if ($t4 < 0 || $t4 + 1 > $__astroCompiler_N) __oob($t4);
$__astroCompiler_M[$t4] = chr($t5 & 255);
do {
$t6 = $l1 + 28; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$t7 = ((unpack('V', $__astroCompiler_M, $t6)[1]) !== 1);
if ($t7) { break 1; }
$t8 = $l1 + 32; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$t9 = $l0 + 548; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
C4090::f4090(($l1 + 36) & 0xFFFFFFFF, ($l0 + 268) & 0xFFFFFFFF, $l3, unpack('V', $__astroCompiler_M, $t8)[1], unpack('V', $__astroCompiler_M, $t9)[1]);
} while (false);
C3552::f3552($l0, 132);
$t10 = $l0 + 544; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$t11 = $l0 + 548; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$t12 = C2775::f2775(unpack('V', $__astroCompiler_M, $t10)[1], $l3, unpack('V', $__astroCompiler_M, $t11)[1], ($l1 + 12) & 0xFFFFFFFF);
$l0 = $t12;
$__astroCompiler_G0 = ($l1 + 48) & 0xFFFFFFFF;
return $l0;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
