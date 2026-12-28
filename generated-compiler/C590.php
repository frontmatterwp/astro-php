<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C590 {
public static function f590($l0, $l1, $l2, $l3, $l4, $l5) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l6 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l6;
do {
$t0 = ($l4 === 0);
if ($t0) { break 1; }
$t1 = ($l1 <= $l4);
if ($t1) { break 1; }
$l7 = ($l1 - $l4) & 0xFFFFFFFF;
$l8 = (($l4 < $l7)) ? $l4 : $l7;
$t2 = ($l3 < $l8);
if ($t2) { break 1; }
$l9 = ($l0 + (__mul32($l4, 12))) & 0xFFFFFFFF;
$l3 = (($l4 > $l7)) ? $l9 : $l0;
do {
$l8 = __mul32($l8, 12);
$t3 = ($l8 === 0);
if ($t3) { break 1; }
__copy($__astroCompiler_M, $l2, $l3, $l8);
} while (false);
$t4 = $l6 + 12; $t5 = $l3; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$__astroCompiler_M[$t4] = chr($t5 & 255); $__astroCompiler_M[$t4 + 1] = chr(($t5 >> 8) & 255); $__astroCompiler_M[$t4 + 2] = chr(($t5 >> 16) & 255); $__astroCompiler_M[$t4 + 3] = chr(($t5 >> 24) & 255);
$t6 = $l6 + 8; $t7 = ($l2 + $l8) & 0xFFFFFFFF; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$__astroCompiler_M[$t6] = chr($t7 & 255); $__astroCompiler_M[$t6 + 1] = chr(($t7 >> 8) & 255); $__astroCompiler_M[$t6 + 2] = chr(($t7 >> 16) & 255); $__astroCompiler_M[$t6 + 3] = chr(($t7 >> 24) & 255);
$t8 = $l6 + 4; $t9 = $l2; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$__astroCompiler_M[$t8] = chr($t9 & 255); $__astroCompiler_M[$t8 + 1] = chr(($t9 >> 8) & 255); $__astroCompiler_M[$t8 + 2] = chr(($t9 >> 16) & 255); $__astroCompiler_M[$t8 + 3] = chr(($t9 >> 24) & 255);
$l1 = ($l0 + (__mul32($l1, 12))) & 0xFFFFFFFF;
do {
do {
$t10 = ($l4 <= $l7);
if ($t10) { break 1; }
C98::f98(($l6 + 4) & 0xFFFFFFFF, $l0, $l2, $l1, $l4);
break 2;
} while (false);
C99::f99(($l6 + 4) & 0xFFFFFFFF, $l9, $l1, $l4);
} while (false);
$t11 = $l6 + 8; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$t12 = $l6 + 4; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
$l4 = unpack('V', $__astroCompiler_M, $t12)[1];
$l1 = ((unpack('V', $__astroCompiler_M, $t11)[1]) - $l4) & 0xFFFFFFFF;
$t13 = ($l1 === 0);
if ($t13) { break 1; }
$t14 = $l6 + 12; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
__copy($__astroCompiler_M, unpack('V', $__astroCompiler_M, $t14)[1], $l4, $l1);
} while (false);
$__astroCompiler_G0 = ($l6 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
