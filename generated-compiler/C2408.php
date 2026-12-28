<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C2408 {
public static function f2408($l0, $l1) {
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
$t1 = $l1 + 20; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$t2 = ((unpack('V', $__astroCompiler_M, $t1)[1]) === 0);
if ($t2) { break 1; }
$t3 = ($l2 === 0);
if ($t3) { break 2; }
$t4 = $l1 + 32; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$t5 = $l1 + 24; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$l2 = (((unpack('V', $__astroCompiler_M, $t4)[1]) - (unpack('V', $__astroCompiler_M, $t5)[1])) & 0xFFFFFFFF) >> (3 & 31);
$t6 = $l1 + 8; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$t7 = $l1 + 4; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$l1 = ($l2 + (((unpack('V', $__astroCompiler_M, $t6)[1]) - (unpack('V', $__astroCompiler_M, $t7)[1])) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l3 = (($l1 < $l2)) ? 4294967295 : $l1;
$l4 = (int)(($l1 >= $l2));
break 4;
} while (false);
$l4 = 1;
$l3 = 0;
do {
$t8 = $l2;
if ($t8) { break 1; }
$l1 = 0;
break 4;
} while (false);
$t9 = $l1 + 8; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$t10 = $l1 + 4; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$l3 = ((unpack('V', $__astroCompiler_M, $t9)[1]) - (unpack('V', $__astroCompiler_M, $t10)[1])) & 0xFFFFFFFF;
break 2;
} while (false);
$t11 = $l1 + 32; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$t12 = $l1 + 24; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
$l3 = (((unpack('V', $__astroCompiler_M, $t11)[1]) - (unpack('V', $__astroCompiler_M, $t12)[1])) & 0xFFFFFFFF) >> (3 & 31);
$l4 = 1;
} while (false);
$l1 = $l3;
} while (false);
$t13 = $l0 + 8; $t14 = $l1; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
$__astroCompiler_M[$t13] = chr($t14 & 255); $__astroCompiler_M[$t13 + 1] = chr(($t14 >> 8) & 255); $__astroCompiler_M[$t13 + 2] = chr(($t14 >> 16) & 255); $__astroCompiler_M[$t13 + 3] = chr(($t14 >> 24) & 255);
$t15 = $l0 + 4; $t16 = $l4; if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
$__astroCompiler_M[$t15] = chr($t16 & 255); $__astroCompiler_M[$t15 + 1] = chr(($t16 >> 8) & 255); $__astroCompiler_M[$t15 + 2] = chr(($t16 >> 16) & 255); $__astroCompiler_M[$t15 + 3] = chr(($t16 >> 24) & 255);
$t17 = $l0; $t18 = $l3; if ($t17 < 0 || $t17 + 4 > $__astroCompiler_N) __oob($t17);
$__astroCompiler_M[$t17] = chr($t18 & 255); $__astroCompiler_M[$t17 + 1] = chr(($t18 >> 8) & 255); $__astroCompiler_M[$t17 + 2] = chr(($t18 >> 16) & 255); $__astroCompiler_M[$t17 + 3] = chr(($t18 >> 24) & 255);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
