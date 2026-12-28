<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C1136 {
public static function f1136($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$t0 = $l1; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l2 = unpack('V', $__astroCompiler_M, $t0)[1];
do {
do {
do {
do {
$t1 = $l1 + 12; if ($t1 < 0 || $t1 + 1 > $__astroCompiler_N) __oob($t1);
$l3 = ord($__astroCompiler_M[$t1]);
$t2 = ($l3 === 254);
if ($t2) { break 1; }
$t3 = ($l2 === 0);
if ($t3) { break 2; }
$t4 = $l1 + 8; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$t5 = $l1 + 4; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$l2 = (int)(($l3 !== 255));
$l1 = ((__divs32((((unpack('V', $__astroCompiler_M, $t4)[1]) - (unpack('V', $__astroCompiler_M, $t5)[1])) & 0xFFFFFFFF), 8)) + $l2) & 0xFFFFFFFF;
$l3 = (($l1 < $l2)) ? 4294967295 : $l1;
$l4 = (int)(($l1 >= $l2));
break 4;
} while (false);
$l4 = 1;
$l3 = 0;
do {
$t6 = $l2;
if ($t6) { break 1; }
$l1 = 0;
break 4;
} while (false);
$t7 = $l1 + 8; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$t8 = $l1 + 4; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$l3 = __divs32((((unpack('V', $__astroCompiler_M, $t7)[1]) - (unpack('V', $__astroCompiler_M, $t8)[1])) & 0xFFFFFFFF), 8);
break 2;
} while (false);
$l3 = (int)(($l3 !== 255));
$l4 = 1;
} while (false);
$l1 = $l3;
} while (false);
$t9 = $l0 + 8; $t10 = $l1; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$__astroCompiler_M[$t9] = chr($t10 & 255); $__astroCompiler_M[$t9 + 1] = chr(($t10 >> 8) & 255); $__astroCompiler_M[$t9 + 2] = chr(($t10 >> 16) & 255); $__astroCompiler_M[$t9 + 3] = chr(($t10 >> 24) & 255);
$t11 = $l0 + 4; $t12 = $l4; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$__astroCompiler_M[$t11] = chr($t12 & 255); $__astroCompiler_M[$t11 + 1] = chr(($t12 >> 8) & 255); $__astroCompiler_M[$t11 + 2] = chr(($t12 >> 16) & 255); $__astroCompiler_M[$t11 + 3] = chr(($t12 >> 24) & 255);
$t13 = $l0; $t14 = $l3; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
$__astroCompiler_M[$t13] = chr($t14 & 255); $__astroCompiler_M[$t13 + 1] = chr(($t14 >> 8) & 255); $__astroCompiler_M[$t13 + 2] = chr(($t14 >> 16) & 255); $__astroCompiler_M[$t13 + 3] = chr(($t14 >> 24) & 255);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
