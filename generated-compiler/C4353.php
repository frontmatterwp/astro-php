<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4353 {
public static function f4353($l0, $l1, $l2, $l3) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l4 = 0;
$l5 = 0;
$l4 = ($__astroCompiler_G0 - 112) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l4;
C3612::f3612(($l4 + 32) & 0xFFFFFFFF, $l1);
C3604::f3604($l1);
do {
do {
do {
do {
$t0 = $l1 + 296; if ($t0 < 0 || $t0 + 8 > $__astroCompiler_N) __oob($t0);
$l5 = unpack('P', $__astroCompiler_M, $t0)[1];
$t1 = (($l5 & 256) !== 0);
if ($t1) { break 1; }
$t2 = (((($l5 & 0xFFFFFFFF)) & 255) === 22);
if ($t2) { break 2; }
} while (false);
C3614::f3614($l1, ($l4 + 32) & 0xFFFFFFFF);
$t3 = $l1 + 552; if ($t3 < 0 || $t3 + 1 > $__astroCompiler_N) __oob($t3);
$t4 = ((ord($__astroCompiler_M[$t3])) === 0);
if ($t4) { break 2; }
$t5 = C3635::f3635($l1);
$t6 = ($t5 === 0);
if ($t6) { break 2; }
C4354::f4354(($l4 + 16) & 0xFFFFFFFF, $l1, $l2);
$t7 = $l4 + 20; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$l1 = unpack('V', $__astroCompiler_M, $t7)[1];
$t8 = $l4 + 16; if ($t8 < 0 || $t8 + 1 > $__astroCompiler_N) __oob($t8);
$l2 = ord($__astroCompiler_M[$t8]);
break 3;
} while (false);
C4355::f4355(($l4 + 8) & 0xFFFFFFFF, $l1, $l2, 1, $l3);
$t9 = $l4 + 12; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$l1 = unpack('V', $__astroCompiler_M, $t9)[1];
C3642::f3642(($l4 + 32) & 0xFFFFFFFF);
$l2 = 33;
break 2;
} while (false);
C4356::f4356(($l4 + 24) & 0xFFFFFFFF, $l1);
$t10 = $l4 + 28; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$l1 = unpack('V', $__astroCompiler_M, $t10)[1];
$t11 = $l4 + 24; if ($t11 < 0 || $t11 + 1 > $__astroCompiler_N) __oob($t11);
$l2 = ord($__astroCompiler_M[$t11]);
} while (false);
$t12 = $l0 + 4; $t13 = $l1; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
$__astroCompiler_M[$t12] = chr($t13 & 255); $__astroCompiler_M[$t12 + 1] = chr(($t13 >> 8) & 255); $__astroCompiler_M[$t12 + 2] = chr(($t13 >> 16) & 255); $__astroCompiler_M[$t12 + 3] = chr(($t13 >> 24) & 255);
$t14 = $l0; $t15 = $l2; if ($t14 < 0 || $t14 + 1 > $__astroCompiler_N) __oob($t14);
$__astroCompiler_M[$t14] = chr($t15 & 255);
$__astroCompiler_G0 = ($l4 + 112) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
