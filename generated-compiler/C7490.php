<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C7490 {
public static function f7490($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l3 = 0;
$l4 = 0;
$l5 = 0.0;
$l3 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l3;
C9014::f9014(($l3 + 4) & 0xFFFFFFFF, $l1);
$t0 = $l3 + 12; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l1 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = $l3 + 8; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l4 = unpack('V', $__astroCompiler_M, $t1)[1];
do {
do {
do {
$t2 = $l3 + 4; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l5 = unpack('g', $__astroCompiler_M, $t2)[1];
$t3 = ($l5 != (0.0));
if ($t3) { break 1; }
$t4 = $l2 + 229; if ($t4 < 0 || $t4 + 1 > $__astroCompiler_N) __oob($t4);
$t5 = (((ord($__astroCompiler_M[$t4])) & 1) === 0);
if ($t5) { break 2; }
} while (false);
C9007::f9007($l0, $l5, $l4, $l1, $l2);
break 2;
} while (false);
C7486::f7486($l0, $l2, 48);
} while (false);
$__astroCompiler_G0 = ($l3 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
