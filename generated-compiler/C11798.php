<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C11798 {
public static function f11798($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11, $l12, $l13, $l14, $l15, $l16, $l17, $l18) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l19 = 0;
$l19 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l19;
$t0 = $l0; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$t1 = $l0 + 4; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$t2 = (unpack('V', $__astroCompiler_M, $t1)[1]) + 12; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$t3 = (__indirect(unpack('V', $__astroCompiler_M, $t2)[1], 'I32,I32,I32->I32'))(unpack('V', $__astroCompiler_M, $t0)[1], $l1, $l2);
$l2 = $t3;
$t4 = $l19 + 13; $t5 = 0; if ($t4 < 0 || $t4 + 1 > $__astroCompiler_N) __oob($t4);
$__astroCompiler_M[$t4] = chr($t5 & 255);
$t6 = $l19 + 12; $t7 = $l2; if ($t6 < 0 || $t6 + 1 > $__astroCompiler_N) __oob($t6);
$__astroCompiler_M[$t6] = chr($t7 & 255);
$t8 = $l19 + 8; $t9 = $l0; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$__astroCompiler_M[$t8] = chr($t9 & 255); $__astroCompiler_M[$t8 + 1] = chr(($t9 >> 8) & 255); $__astroCompiler_M[$t8 + 2] = chr(($t9 >> 16) & 255); $__astroCompiler_M[$t8 + 3] = chr(($t9 >> 24) & 255);
$t10 = C11781::f11781(($l19 + 8) & 0xFFFFFFFF, $l3, $l4, $l5, $l6);
$t11 = C11781::f11781($t10, $l7, $l8, $l9, $l10);
$t12 = C11781::f11781($t11, $l11, $l12, $l13, $l14);
$t13 = C11781::f11781($t12, $l15, $l16, $l17, $l18);
$l18 = $t13;
$t14 = $l19 + 13; if ($t14 < 0 || $t14 + 1 > $__astroCompiler_N) __oob($t14);
$l2 = ord($__astroCompiler_M[$t14]);
$t15 = $l19 + 12; if ($t15 < 0 || $t15 + 1 > $__astroCompiler_N) __oob($t15);
$l1 = ord($__astroCompiler_M[$t15]);
$l0 = $l2 | $l1;
do {
$t16 = ($l2 !== 1);
if ($t16) { break 1; }
$t17 = $l1 & 1;
if ($t17) { break 1; }
do {
$t18 = $l18; if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
$l0 = unpack('V', $__astroCompiler_M, $t18)[1];
$t19 = $l0 + 10; if ($t19 < 0 || $t19 + 1 > $__astroCompiler_N) __oob($t19);
$t20 = (ord($__astroCompiler_M[$t19])) & 128;
if ($t20) { break 1; }
$t21 = $l0; if ($t21 < 0 || $t21 + 4 > $__astroCompiler_N) __oob($t21);
$t22 = $l0 + 4; if ($t22 < 0 || $t22 + 4 > $__astroCompiler_N) __oob($t22);
$t23 = (unpack('V', $__astroCompiler_M, $t22)[1]) + 12; if ($t23 < 0 || $t23 + 4 > $__astroCompiler_N) __oob($t23);
$t24 = (__indirect(unpack('V', $__astroCompiler_M, $t23)[1], 'I32,I32,I32->I32'))(unpack('V', $__astroCompiler_M, $t21)[1], 1257957, 2);
$l0 = $t24;
break 2;
} while (false);
$t25 = $l0; if ($t25 < 0 || $t25 + 4 > $__astroCompiler_N) __oob($t25);
$t26 = $l0 + 4; if ($t26 < 0 || $t26 + 4 > $__astroCompiler_N) __oob($t26);
$t27 = (unpack('V', $__astroCompiler_M, $t26)[1]) + 12; if ($t27 < 0 || $t27 + 4 > $__astroCompiler_N) __oob($t27);
$t28 = (__indirect(unpack('V', $__astroCompiler_M, $t27)[1], 'I32,I32,I32->I32'))(unpack('V', $__astroCompiler_M, $t25)[1], 1257867, 1);
$l0 = $t28;
} while (false);
$__astroCompiler_G0 = ($l19 + 16) & 0xFFFFFFFF;
return $l0 & 1;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
