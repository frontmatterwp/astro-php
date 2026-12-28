<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4576 {
public static function f4576($l0, $l1, $l2, $l3) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l4 = ($__astroCompiler_G0 - 32) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l4;
C4591::f4591(($l4 + 8) & 0xFFFFFFFF, $l1);
$t0 = $l4 + 12; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l5 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = $l4 + 8; if ($t1 < 0 || $t1 + 1 > $__astroCompiler_N) __oob($t1);
$l6 = ord($__astroCompiler_M[$t1]);
do {
do {
$t2 = $l1 + 552; if ($t2 < 0 || $t2 + 1 > $__astroCompiler_N) __oob($t2);
$t3 = ((ord($__astroCompiler_M[$t2])) === 1);
if ($t3) { break 1; }
$l7 = 0;
break 2;
} while (false);
$t4 = C4223::f4223($l1);
$l7 = $t4;
} while (false);
C4587::f4587(($l4 + 16) & 0xFFFFFFFF, $l1);
$t5 = C3601::f3601($l1, 141);
$l8 = $t5;
do {
do {
do {
$t6 = $l3;
if ($t6) { break 1; }
$t7 = $l8;
if ($t7) { break 2; }
} while (false);
C4004::f4004($l1, 130);
break 2;
} while (false);
C3552::f3552($l1, 130);
} while (false);
$t8 = $l1 + 544; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$t9 = $l1 + 548; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$t10 = C3673::f3673(unpack('V', $__astroCompiler_M, $t8)[1], $l2, unpack('V', $__astroCompiler_M, $t9)[1], $l6, $l5, $l7, ($l4 + 16) & 0xFFFFFFFF);
$l1 = $t10;
$t11 = $l0 + 4; $t12 = $l8; if ($t11 < 0 || $t11 + 1 > $__astroCompiler_N) __oob($t11);
$__astroCompiler_M[$t11] = chr($t12 & 255);
$t13 = $l0; $t14 = $l1; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
$__astroCompiler_M[$t13] = chr($t14 & 255); $__astroCompiler_M[$t13 + 1] = chr(($t14 >> 8) & 255); $__astroCompiler_M[$t13 + 2] = chr(($t14 >> 16) & 255); $__astroCompiler_M[$t13 + 3] = chr(($t14 >> 24) & 255);
$__astroCompiler_G0 = ($l4 + 32) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
