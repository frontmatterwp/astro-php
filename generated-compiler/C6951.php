<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C6951 {
public static function f6951($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l3 = 0;
$l4 = 0;
do {
do {
do {
$t0 = C6920::f6920($l1, 100);
$t1 = ($t0 === 0);
if ($t1) { break 1; }
$l3 = 0;
break 2;
} while (false);
do {
$t2 = C6920::f6920($l1, 68);
$t3 = ($t2 === 0);
if ($t3) { break 1; }
$l3 = 1;
break 2;
} while (false);
do {
$t4 = C6920::f6920($l1, 115);
$t5 = ($t4 === 0);
if ($t5) { break 1; }
$l3 = 2;
break 2;
} while (false);
do {
$t6 = C6920::f6920($l1, 83);
$t7 = ($t6 === 0);
if ($t7) { break 1; }
$l3 = 3;
break 2;
} while (false);
do {
$t8 = C6920::f6920($l1, 119);
$t9 = ($t8 === 0);
if ($t9) { break 1; }
$l3 = 4;
break 2;
} while (false);
$l3 = 255;
$t10 = C6920::f6920($l1, 87);
$t11 = ($t10 === 0);
if ($t11) { break 2; }
$l3 = 5;
} while (false);
$t12 = $l1 + 56; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
$l4 = unpack('V', $__astroCompiler_M, $t12)[1];
$t13 = $l1 + 24; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
$t14 = $l0 + 4; $t15 = ($l4 + (unpack('V', $__astroCompiler_M, $t13)[1])) & 0xFFFFFFFF; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
$__astroCompiler_M[$t14] = chr($t15 & 255); $__astroCompiler_M[$t14 + 1] = chr(($t15 >> 8) & 255); $__astroCompiler_M[$t14 + 2] = chr(($t15 >> 16) & 255); $__astroCompiler_M[$t14 + 3] = chr(($t15 >> 24) & 255);
$t16 = $l0; $t17 = ($l4 + $l2) & 0xFFFFFFFF; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
$__astroCompiler_M[$t16] = chr($t17 & 255); $__astroCompiler_M[$t16 + 1] = chr(($t17 >> 8) & 255); $__astroCompiler_M[$t16 + 2] = chr(($t17 >> 16) & 255); $__astroCompiler_M[$t16 + 3] = chr(($t17 >> 24) & 255);
} while (false);
$t18 = $l0 + 8; $t19 = $l3; if ($t18 < 0 || $t18 + 1 > $__astroCompiler_N) __oob($t18);
$__astroCompiler_M[$t18] = chr($t19 & 255);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
