<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C3243 {
public static function f3243($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l3 = ($__astroCompiler_G0 - 64) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l3;
do {
$t0 = $l0 + 112; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$t1 = ((ord($__astroCompiler_M[$t0])) === 0);
if ($t1) { break 1; }
$t2 = C2650::f2650($l1);
$l4 = $t2;
$t3 = $l1 + 52; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$l1 = unpack('V', $__astroCompiler_M, $t3)[1];
$t4 = ($l1 === 0);
if ($t4) { break 1; }
C3153::f3153(($l3 + 4) & 0xFFFFFFFF, $l0);
C3153::f3153(($l3 + 20) & 0xFFFFFFFF, ($l0 + 24) & 0xFFFFFFFF);
do {
do {
$t5 = $l2 + 340; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$l5 = unpack('V', $__astroCompiler_M, $t5)[1];
$t6 = $l5; if ($t6 < 0 || $t6 + 2 > $__astroCompiler_N) __oob($t6);
$l6 = (ord($__astroCompiler_M[$t6]) | (ord($__astroCompiler_M[$t6 + 1]) << 8));
$t7 = ($l6 === 140);
if ($t7) { break 1; }
do {
$t8 = ($l6 !== 7);
if ($t8) { break 1; }
$t9 = $l5 + 4; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$t10 = (unpack('V', $__astroCompiler_M, $t9)[1]) + 29; if ($t10 < 0 || $t10 + 1 > $__astroCompiler_N) __oob($t10);
$t11 = ord($__astroCompiler_M[$t10]);
if ($t11) { break 2; }
} while (false);
$t12 = $l3 + 36; $t13 = 4294967295; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
$__astroCompiler_M[$t12] = chr($t13 & 255); $__astroCompiler_M[$t12 + 1] = chr(($t13 >> 8) & 255); $__astroCompiler_M[$t12 + 2] = chr(($t13 >> 16) & 255); $__astroCompiler_M[$t12 + 3] = chr(($t13 >> 24) & 255);
break 2;
} while (false);
$t14 = C2885::f2885(($l0 + 100) & 0xFFFFFFFF);
C2944::f2944(($l3 + 36) & 0xFFFFFFFF, ($l0 + 88) & 0xFFFFFFFF);
} while (false);
C2898::f2898($l0, $l4, ($l1 + 24) & 0xFFFFFFFF, ($l3 + 4) & 0xFFFFFFFF, ($l3 + 20) & 0xFFFFFFFF, ($l3 + 36) & 0xFFFFFFFF, $l2);
$t15 = C2885::f2885(($l0 + 48) & 0xFFFFFFFF);
} while (false);
$__astroCompiler_G0 = ($l3 + 64) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
