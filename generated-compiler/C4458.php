<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4458 {
public static function f4458($l0, $l1, $l2, $l3, $l4) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l5 = ($__astroCompiler_G0 - 32) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l5;
$t0 = $l1 + 288; if ($t0 < 0 || $t0 + 8 > $__astroCompiler_N) __oob($t0);
$l9 = unpack('P', $__astroCompiler_M, $t0)[1];
do {
do {
do {
do {
$t1 = $l1 + 296; if ($t1 < 0 || $t1 + 8 > $__astroCompiler_N) __oob($t1);
$l6 = ((unpack('P', $__astroCompiler_M, $t1)[1]) & 0xFFFFFFFF);
$t2 = C3619::f3619($l6);
$t3 = $t2;
if ($t3) { break 1; }
$t4 = (($l2 & 255) === 3);
if ($t4) { break 2; }
break 3;
} while (false);
$l7 = ($l5 + 20) & 0xFFFFFFFF;
$t5 = $l1 + 553; if ($t5 < 0 || $t5 + 1 > $__astroCompiler_N) __oob($t5);
$l8 = ord($__astroCompiler_M[$t5]);
do {
$t6 = (($l2 & 255) !== 4);
if ($t6) { break 1; }
$l8 = ((($l4) ? 2 : 0) | (($l3) ? 4 : 0)) | ($l8 & 4294967289);
} while (false);
C4053::f4053($l1, $l6, $l8);
C4081::f4081(($l5 + 12) & 0xFFFFFFFF, $l1, 4);
$t7 = $l0 + 20; $t8 = 4294967295; if ($t7 < 0 || $t7 + 8 > $__astroCompiler_N) __oob($t7);
__st64($__astroCompiler_M, $t7, $t8);
$t9 = $l5 + 12; if ($t9 < 0 || $t9 + 8 > $__astroCompiler_N) __oob($t9);
$t10 = $l0; $t11 = unpack('P', $__astroCompiler_M, $t9)[1]; if ($t10 < 0 || $t10 + 8 > $__astroCompiler_N) __oob($t10);
__st64($__astroCompiler_M, $t10, $t11);
$t12 = $l7; if ($t12 < 0 || $t12 + 8 > $__astroCompiler_N) __oob($t12);
$t13 = $l0 + 8; $t14 = unpack('P', $__astroCompiler_M, $t12)[1]; if ($t13 < 0 || $t13 + 8 > $__astroCompiler_N) __oob($t13);
__st64($__astroCompiler_M, $t13, $t14);
$t15 = $l7 + 8; if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
$t16 = $l0 + 16; $t17 = unpack('V', $__astroCompiler_M, $t15)[1]; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
$__astroCompiler_M[$t16] = chr($t17 & 255); $__astroCompiler_M[$t16 + 1] = chr(($t17 >> 8) & 255); $__astroCompiler_M[$t16 + 2] = chr(($t17 >> 16) & 255); $__astroCompiler_M[$t16 + 3] = chr(($t17 >> 24) & 255);
break 3;
} while (false);
do {
$t18 = (($l6 & 255) !== 110);
if ($t18) { break 1; }
$t19 = C4602::f4602(($l9 & 0xFFFFFFFF), ((__shru64($l9, 32)) & 0xFFFFFFFF));
C3573::f3573(($l1 + 320) & 0xFFFFFFFF, $t19);
break 2;
} while (false);
$t20 = C4113::f4113($l6);
$t21 = ($t20 === 0);
if ($t21) { break 1; }
C4005::f4005($l1, 4);
} while (false);
$t22 = $l0 + 8; $t23 = 0; if ($t22 < 0 || $t22 + 4 > $__astroCompiler_N) __oob($t22);
$__astroCompiler_M[$t22] = chr($t23 & 255); $__astroCompiler_M[$t22 + 1] = chr(($t23 >> 8) & 255); $__astroCompiler_M[$t22 + 2] = chr(($t23 >> 16) & 255); $__astroCompiler_M[$t22 + 3] = chr(($t23 >> 24) & 255);
} while (false);
$__astroCompiler_G0 = ($l5 + 32) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
