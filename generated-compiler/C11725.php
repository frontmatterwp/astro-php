<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C11725 {
public static function f11725($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
do {
do {
$l2 = (($l0 > 16)) ? $l0 : 16;
$t0 = $l2 & (($l2 + 4294967295) & 0xFFFFFFFF);
if ($t0) { break 1; }
$l0 = $l2;
break 2;
} while (false);
$l3 = 32;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$l0 = $l3;
$l3 = ($l0 << (1 & 31)) & 0xFFFFFFFF;
$t1 = ($l0 < $l2);
if ($t1) { continue 1; }
break;
}
} while (false);
do {
$t2 = ($l1 < ((4294967232 - $l0) & 0xFFFFFFFF));
if ($t2) { break 1; }
$t3 = 0 + 1280612; $t4 = 48; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$__astroCompiler_M[$t3] = chr($t4 & 255); $__astroCompiler_M[$t3 + 1] = chr(($t4 >> 8) & 255); $__astroCompiler_M[$t3 + 2] = chr(($t4 >> 16) & 255); $__astroCompiler_M[$t3 + 3] = chr(($t4 >> 24) & 255);
$s0 = 0;
return $s0;
} while (false);
do {
$l1 = (($l1 < 11)) ? 16 : ((($l1 + 19) & 0xFFFFFFFF) & 4294967280);
$t5 = C11717::f11717(((($l0 + $l1) & 0xFFFFFFFF) + 12) & 0xFFFFFFFF);
$l3 = $t5;
$t6 = $l3;
if ($t6) { break 1; }
$s0 = 0;
return $s0;
} while (false);
$l2 = ($l3 + 4294967288) & 0xFFFFFFFF;
do {
do {
$t7 = (($l0 + 4294967295) & 0xFFFFFFFF) & $l3;
if ($t7) { break 1; }
$l0 = $l2;
break 2;
} while (false);
$l4 = ($l3 + 4294967292) & 0xFFFFFFFF;
$t8 = $l4; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$l5 = unpack('V', $__astroCompiler_M, $t8)[1];
$l3 = (((((($l3 + $l0) & 0xFFFFFFFF) + 4294967295) & 0xFFFFFFFF) & ((0 - $l0) & 0xFFFFFFFF)) + 4294967288) & 0xFFFFFFFF;
$l0 = ($l3 + ((((($l3 - $l2) & 0xFFFFFFFF) > 15)) ? 0 : $l0)) & 0xFFFFFFFF;
$l3 = ($l0 - $l2) & 0xFFFFFFFF;
$l6 = (($l5 & 4294967288) - $l3) & 0xFFFFFFFF;
do {
$t9 = $l5 & 3;
if ($t9) { break 1; }
$t10 = $l0 + 4; $t11 = $l6; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$__astroCompiler_M[$t10] = chr($t11 & 255); $__astroCompiler_M[$t10 + 1] = chr(($t11 >> 8) & 255); $__astroCompiler_M[$t10 + 2] = chr(($t11 >> 16) & 255); $__astroCompiler_M[$t10 + 3] = chr(($t11 >> 24) & 255);
$t12 = $l2; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
$t13 = $l0; $t14 = ((unpack('V', $__astroCompiler_M, $t12)[1]) + $l3) & 0xFFFFFFFF; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
$__astroCompiler_M[$t13] = chr($t14 & 255); $__astroCompiler_M[$t13 + 1] = chr(($t14 >> 8) & 255); $__astroCompiler_M[$t13 + 2] = chr(($t14 >> 16) & 255); $__astroCompiler_M[$t13 + 3] = chr(($t14 >> 24) & 255);
break 2;
} while (false);
$t15 = $l0 + 4; if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
$t16 = $l0 + 4; $t17 = ($l6 | ((unpack('V', $__astroCompiler_M, $t15)[1]) & 1)) | 2; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
$__astroCompiler_M[$t16] = chr($t17 & 255); $__astroCompiler_M[$t16 + 1] = chr(($t17 >> 8) & 255); $__astroCompiler_M[$t16 + 2] = chr(($t17 >> 16) & 255); $__astroCompiler_M[$t16 + 3] = chr(($t17 >> 24) & 255);
$l6 = ($l0 + $l6) & 0xFFFFFFFF;
$t18 = $l6 + 4; if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
$t19 = $l6 + 4; $t20 = (unpack('V', $__astroCompiler_M, $t18)[1]) | 1; if ($t19 < 0 || $t19 + 4 > $__astroCompiler_N) __oob($t19);
$__astroCompiler_M[$t19] = chr($t20 & 255); $__astroCompiler_M[$t19 + 1] = chr(($t20 >> 8) & 255); $__astroCompiler_M[$t19 + 2] = chr(($t20 >> 16) & 255); $__astroCompiler_M[$t19 + 3] = chr(($t20 >> 24) & 255);
$t21 = $l4; if ($t21 < 0 || $t21 + 4 > $__astroCompiler_N) __oob($t21);
$t22 = $l4; $t23 = ($l3 | ((unpack('V', $__astroCompiler_M, $t21)[1]) & 1)) | 2; if ($t22 < 0 || $t22 + 4 > $__astroCompiler_N) __oob($t22);
$__astroCompiler_M[$t22] = chr($t23 & 255); $__astroCompiler_M[$t22 + 1] = chr(($t23 >> 8) & 255); $__astroCompiler_M[$t22 + 2] = chr(($t23 >> 16) & 255); $__astroCompiler_M[$t22 + 3] = chr(($t23 >> 24) & 255);
$l6 = ($l2 + $l3) & 0xFFFFFFFF;
$t24 = $l6 + 4; if ($t24 < 0 || $t24 + 4 > $__astroCompiler_N) __oob($t24);
$t25 = $l6 + 4; $t26 = (unpack('V', $__astroCompiler_M, $t24)[1]) | 1; if ($t25 < 0 || $t25 + 4 > $__astroCompiler_N) __oob($t25);
$__astroCompiler_M[$t25] = chr($t26 & 255); $__astroCompiler_M[$t25 + 1] = chr(($t26 >> 8) & 255); $__astroCompiler_M[$t25 + 2] = chr(($t26 >> 16) & 255); $__astroCompiler_M[$t25 + 3] = chr(($t26 >> 24) & 255);
C11723::f11723($l2, $l3);
} while (false);
do {
$t27 = $l0 + 4; if ($t27 < 0 || $t27 + 4 > $__astroCompiler_N) __oob($t27);
$l3 = unpack('V', $__astroCompiler_M, $t27)[1];
$t28 = (($l3 & 3) === 0);
if ($t28) { break 1; }
$l2 = $l3 & 4294967288;
$t29 = ($l2 <= (($l1 + 16) & 0xFFFFFFFF));
if ($t29) { break 1; }
$t30 = $l0 + 4; $t31 = ($l1 | ($l3 & 1)) | 2; if ($t30 < 0 || $t30 + 4 > $__astroCompiler_N) __oob($t30);
$__astroCompiler_M[$t30] = chr($t31 & 255); $__astroCompiler_M[$t30 + 1] = chr(($t31 >> 8) & 255); $__astroCompiler_M[$t30 + 2] = chr(($t31 >> 16) & 255); $__astroCompiler_M[$t30 + 3] = chr(($t31 >> 24) & 255);
$l3 = ($l0 + $l1) & 0xFFFFFFFF;
$l1 = ($l2 - $l1) & 0xFFFFFFFF;
$t32 = $l3 + 4; $t33 = $l1 | 3; if ($t32 < 0 || $t32 + 4 > $__astroCompiler_N) __oob($t32);
$__astroCompiler_M[$t32] = chr($t33 & 255); $__astroCompiler_M[$t32 + 1] = chr(($t33 >> 8) & 255); $__astroCompiler_M[$t32 + 2] = chr(($t33 >> 16) & 255); $__astroCompiler_M[$t32 + 3] = chr(($t33 >> 24) & 255);
$l2 = ($l0 + $l2) & 0xFFFFFFFF;
$t34 = $l2 + 4; if ($t34 < 0 || $t34 + 4 > $__astroCompiler_N) __oob($t34);
$t35 = $l2 + 4; $t36 = (unpack('V', $__astroCompiler_M, $t34)[1]) | 1; if ($t35 < 0 || $t35 + 4 > $__astroCompiler_N) __oob($t35);
$__astroCompiler_M[$t35] = chr($t36 & 255); $__astroCompiler_M[$t35 + 1] = chr(($t36 >> 8) & 255); $__astroCompiler_M[$t35 + 2] = chr(($t36 >> 16) & 255); $__astroCompiler_M[$t35 + 3] = chr(($t36 >> 24) & 255);
C11723::f11723($l3, $l1);
} while (false);
return ($l0 + 8) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
