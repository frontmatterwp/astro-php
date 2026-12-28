<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C1163 {
public static function f1163($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l2 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
do {
$t0 = $l0 + 16; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$t1 = ord($__astroCompiler_M[$t0]);
if ($t1) { break 1; }
do {
do {
$t2 = ($l1 === 0);
if ($t2) { break 1; }
$t3 = $l1; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$l3 = unpack('V', $__astroCompiler_M, $t3)[1];
$t4 = $l1; $t5 = 0; if ($t4 < 0 || $t4 + 8 > $__astroCompiler_N) __oob($t4);
__st64($__astroCompiler_M, $t4, $t5);
$t6 = (($l3 & 1) === 0);
if ($t6) { break 1; }
$t7 = $l1 + 16; if ($t7 < 0 || $t7 + 8 > $__astroCompiler_N) __oob($t7);
$l4 = unpack('P', $__astroCompiler_M, $t7)[1];
$t8 = $l1 + 8; if ($t8 < 0 || $t8 + 8 > $__astroCompiler_N) __oob($t8);
$l5 = unpack('P', $__astroCompiler_M, $t8)[1];
break 2;
} while (false);
C11590::f11590($l2);
$t9 = $l2 + 8; if ($t9 < 0 || $t9 + 8 > $__astroCompiler_N) __oob($t9);
$l4 = unpack('P', $__astroCompiler_M, $t9)[1];
$t10 = $l2; if ($t10 < 0 || $t10 + 8 > $__astroCompiler_N) __oob($t10);
$l5 = unpack('P', $__astroCompiler_M, $t10)[1];
} while (false);
$t11 = $l0 + 16; $t12 = 1; if ($t11 < 0 || $t11 + 1 > $__astroCompiler_N) __oob($t11);
$__astroCompiler_M[$t11] = chr($t12 & 255);
$t13 = $l0 + 8; $t14 = $l4; if ($t13 < 0 || $t13 + 8 > $__astroCompiler_N) __oob($t13);
__st64($__astroCompiler_M, $t13, $t14);
$t15 = $l0; $t16 = $l5; if ($t15 < 0 || $t15 + 8 > $__astroCompiler_N) __oob($t15);
__st64($__astroCompiler_M, $t15, $t16);
} while (false);
$__astroCompiler_G0 = ($l2 + 16) & 0xFFFFFFFF;
return $l0;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
