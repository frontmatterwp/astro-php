<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C11797 {
public static function f11797($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11, $l12, $l13, $l14) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l15 = 0;
$l15 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l15;
$t0 = $l0; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$t1 = $l0 + 4; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$t2 = (unpack('V', $__astroCompiler_M, $t1)[1]) + 12; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$t3 = (__indirect(unpack('V', $__astroCompiler_M, $t2)[1], 'I32,I32,I32->I32'))(unpack('V', $__astroCompiler_M, $t0)[1], $l1, $l2);
$l2 = $t3;
$t4 = $l15 + 13; $t5 = 0; if ($t4 < 0 || $t4 + 1 > $__astroCompiler_N) __oob($t4);
$__astroCompiler_M[$t4] = chr($t5 & 255);
$t6 = $l15 + 12; $t7 = $l2; if ($t6 < 0 || $t6 + 1 > $__astroCompiler_N) __oob($t6);
$__astroCompiler_M[$t6] = chr($t7 & 255);
$t8 = $l15 + 8; $t9 = $l0; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$__astroCompiler_M[$t8] = chr($t9 & 255); $__astroCompiler_M[$t8 + 1] = chr(($t9 >> 8) & 255); $__astroCompiler_M[$t8 + 2] = chr(($t9 >> 16) & 255); $__astroCompiler_M[$t8 + 3] = chr(($t9 >> 24) & 255);
$t10 = C11781::f11781(($l15 + 8) & 0xFFFFFFFF, $l3, $l4, $l5, $l6);
$t11 = C11781::f11781($t10, $l7, $l8, $l9, $l10);
$t12 = C11781::f11781($t11, $l11, $l12, $l13, $l14);
$l14 = $t12;
$t13 = $l15 + 13; if ($t13 < 0 || $t13 + 1 > $__astroCompiler_N) __oob($t13);
$l2 = ord($__astroCompiler_M[$t13]);
$t14 = $l15 + 12; if ($t14 < 0 || $t14 + 1 > $__astroCompiler_N) __oob($t14);
$l1 = ord($__astroCompiler_M[$t14]);
$l0 = $l2 | $l1;
do {
$t15 = ($l2 !== 1);
if ($t15) { break 1; }
$t16 = $l1 & 1;
if ($t16) { break 1; }
do {
$t17 = $l14; if ($t17 < 0 || $t17 + 4 > $__astroCompiler_N) __oob($t17);
$l0 = unpack('V', $__astroCompiler_M, $t17)[1];
$t18 = $l0 + 10; if ($t18 < 0 || $t18 + 1 > $__astroCompiler_N) __oob($t18);
$t19 = (ord($__astroCompiler_M[$t18])) & 128;
if ($t19) { break 1; }
$t20 = $l0; if ($t20 < 0 || $t20 + 4 > $__astroCompiler_N) __oob($t20);
$t21 = $l0 + 4; if ($t21 < 0 || $t21 + 4 > $__astroCompiler_N) __oob($t21);
$t22 = (unpack('V', $__astroCompiler_M, $t21)[1]) + 12; if ($t22 < 0 || $t22 + 4 > $__astroCompiler_N) __oob($t22);
$t23 = (__indirect(unpack('V', $__astroCompiler_M, $t22)[1], 'I32,I32,I32->I32'))(unpack('V', $__astroCompiler_M, $t20)[1], 1257957, 2);
$l0 = $t23;
break 2;
} while (false);
$t24 = $l0; if ($t24 < 0 || $t24 + 4 > $__astroCompiler_N) __oob($t24);
$t25 = $l0 + 4; if ($t25 < 0 || $t25 + 4 > $__astroCompiler_N) __oob($t25);
$t26 = (unpack('V', $__astroCompiler_M, $t25)[1]) + 12; if ($t26 < 0 || $t26 + 4 > $__astroCompiler_N) __oob($t26);
$t27 = (__indirect(unpack('V', $__astroCompiler_M, $t26)[1], 'I32,I32,I32->I32'))(unpack('V', $__astroCompiler_M, $t24)[1], 1257867, 1);
$l0 = $t27;
} while (false);
$__astroCompiler_G0 = ($l15 + 16) & 0xFFFFFFFF;
return $l0 & 1;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
