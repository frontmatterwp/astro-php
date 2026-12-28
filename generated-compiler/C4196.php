<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4196 {
public static function f4196($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l1 = ($__astroCompiler_G0 - 32) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l1;
$t0 = $l0 + 288; if ($t0 < 0 || $t0 + 8 > $__astroCompiler_N) __oob($t0);
$l3 = unpack('P', $__astroCompiler_M, $t0)[1];
C3552::f3552($l0, 109);
$t1 = $l0 + 553; if ($t1 < 0 || $t1 + 1 > $__astroCompiler_N) __oob($t1);
$l2 = ord($__astroCompiler_M[$t1]);
$t2 = $l0 + 553; $t3 = ($l2 & 119) | 8; if ($t2 < 0 || $t2 + 1 > $__astroCompiler_N) __oob($t2);
$__astroCompiler_M[$t2] = chr($t3 & 255);
C4374::f4374($l1, $l0);
$t4 = $l0 + 553; $t5 = $l2; if ($t4 < 0 || $t4 + 1 > $__astroCompiler_N) __oob($t4);
$__astroCompiler_M[$t4] = chr($t5 & 255);
$l2 = ($l3 & 0xFFFFFFFF);
C3553::f3553($l0, 132, $l2, ((__shru64($l3, 32)) & 0xFFFFFFFF));
$t6 = $l0 + 544; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$t7 = $l0 + 548; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$t8 = C2778::f2778(unpack('V', $__astroCompiler_M, $t6)[1], $l2, unpack('V', $__astroCompiler_M, $t7)[1], $l1, ($l1 + 16) & 0xFFFFFFFF);
$l0 = $t8;
$__astroCompiler_G0 = ($l1 + 32) & 0xFFFFFFFF;
return $l0;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
