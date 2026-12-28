<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4248 {
public static function f4248($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l3 = 0;
$l4 = 0;
$l3 = ($__astroCompiler_G0 - 32) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l3;
do {
$t0 = $l2 + 16; if ($t0 < 0 || $t0 + 2 > $__astroCompiler_N) __oob($t0);
$l4 = (ord($__astroCompiler_M[$t0]) | (ord($__astroCompiler_M[$t0 + 1]) << 8));
$t1 = (($l4 & 3584) === 0);
if ($t1) { break 1; }
C3885::f3885($l1, $l2, 57855, $l1);
} while (false);
do {
do {
do {
do {
$t2 = $l1 + 296; if ($t2 < 0 || $t2 + 1 > $__astroCompiler_N) __oob($t2);
$t3 = ((ord($__astroCompiler_M[$t2])) !== 166);
if ($t3) { break 1; }
C4127::f4127(($l3 + 8) & 0xFFFFFFFF, $l1);
$t4 = (($l4 & 14) === 0);
if ($t4) { break 3; }
$t5 = $l1 + 552; if ($t5 < 0 || $t5 + 1 > $__astroCompiler_N) __oob($t5);
$t6 = (ord($__astroCompiler_M[$t5])) & 1;
if ($t6) { break 2; }
break 3;
} while (false);
C4249::f4249($l0, $l1);
break 3;
} while (false);
C3908::f3908($l1, $l2, 61425, 0);
} while (false);
do {
$t7 = C3570::f3570(($l3 + 16) & 0xFFFFFFFF, 1114404);
$t8 = ($t7 === 0);
if ($t8) { break 1; }
$t9 = $l3 + 8; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$t10 = $l3 + 12; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$t11 = C4250::f4250(unpack('V', $__astroCompiler_M, $t9)[1], unpack('V', $__astroCompiler_M, $t10)[1]);
C3573::f3573(($l1 + 320) & 0xFFFFFFFF, $t11);
} while (false);
$t12 = C3678::f3678($l1, ($l3 + 8) & 0xFFFFFFFF);
$l1 = $t12;
$t13 = $l0 + 8; $t14 = 0; if ($t13 < 0 || $t13 + 1 > $__astroCompiler_N) __oob($t13);
$__astroCompiler_M[$t13] = chr($t14 & 255);
$t15 = $l0 + 4; $t16 = $l1; if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
$__astroCompiler_M[$t15] = chr($t16 & 255); $__astroCompiler_M[$t15 + 1] = chr(($t16 >> 8) & 255); $__astroCompiler_M[$t15 + 2] = chr(($t16 >> 16) & 255); $__astroCompiler_M[$t15 + 3] = chr(($t16 >> 24) & 255);
$t17 = $l0; $t18 = 65; if ($t17 < 0 || $t17 + 1 > $__astroCompiler_N) __oob($t17);
$__astroCompiler_M[$t17] = chr($t18 & 255);
} while (false);
$__astroCompiler_G0 = ($l3 + 32) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
