<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C2841 {
public static function f2841($l0, $l1, $l2, $l3) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l4 = ($__astroCompiler_G0 - 80) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l4;
$t0 = $l2 + 4; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l5 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = $l2; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l6 = unpack('V', $__astroCompiler_M, $t1)[1];
$t2 = $l2 + 24; if ($t2 < 0 || $t2 + 8 > $__astroCompiler_N) __oob($t2);
$t3 = $l4 + 56; $t4 = unpack('P', $__astroCompiler_M, $t2)[1]; if ($t3 < 0 || $t3 + 8 > $__astroCompiler_N) __oob($t3);
__st64($__astroCompiler_M, $t3, $t4);
$t5 = $l2 + 16; if ($t5 < 0 || $t5 + 8 > $__astroCompiler_N) __oob($t5);
$t6 = $l4 + 48; $t7 = unpack('P', $__astroCompiler_M, $t5)[1]; if ($t6 < 0 || $t6 + 8 > $__astroCompiler_N) __oob($t6);
__st64($__astroCompiler_M, $t6, $t7);
$t8 = $l2 + 8; if ($t8 < 0 || $t8 + 8 > $__astroCompiler_N) __oob($t8);
$t9 = $l4 + 40; $t10 = unpack('P', $__astroCompiler_M, $t8)[1]; if ($t9 < 0 || $t9 + 8 > $__astroCompiler_N) __oob($t9);
__st64($__astroCompiler_M, $t9, $t10);
$t11 = $l2 + 32; if ($t11 < 0 || $t11 + 1 > $__astroCompiler_N) __oob($t11);
$l7 = ord($__astroCompiler_M[$t11]);
$t12 = $l2 + 36; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
$l2 = unpack('V', $__astroCompiler_M, $t12)[1];
C2817::f2817(($l4 + 64) & 0xFFFFFFFF, ($l1 + 36) & 0xFFFFFFFF, ($l4 + 40) & 0xFFFFFFFF);
$t13 = $l4 + 68; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
$l1 = unpack('V', $__astroCompiler_M, $t13)[1];
do {
do {
do {
do {
$t14 = $l4 + 72; if ($t14 < 0 || $t14 + 1 > $__astroCompiler_N) __oob($t14);
$t15 = ord($__astroCompiler_M[$t14]);
if ($t15) { break 1; }
$t16 = $l4 + 73; if ($t16 < 0 || $t16 + 1 > $__astroCompiler_N) __oob($t16);
$t17 = (ord($__astroCompiler_M[$t16])) & 1;
if ($t17) { break 2; }
$t18 = $l4 + 64; if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
$l1 = unpack('V', $__astroCompiler_M, $t18)[1];
break 3;
} while (false);
$t19 = C2821::f2821($l1, $l3);
C1075::f1075(($l4 + 8) & 0xFFFFFFFF, $t19, $l3);
$t20 = $l4 + 12; if ($t20 < 0 || $t20 + 4 > $__astroCompiler_N) __oob($t20);
$l1 = unpack('V', $__astroCompiler_M, $t20)[1];
$t21 = C2799::f2799($l7, $l2, $l3);
$l2 = $t21;
$t22 = $l3 + 352; if ($t22 < 0 || $t22 + 4 > $__astroCompiler_N) __oob($t22);
C2774::f2774($l4, unpack('V', $__astroCompiler_M, $t22)[1], $l6, $l5, 15, $l2, 2, 7, $l1);
$l2 = 14;
$t23 = $l4 + 4; if ($t23 < 0 || $t23 + 4 > $__astroCompiler_N) __oob($t23);
$l3 = unpack('V', $__astroCompiler_M, $t23)[1];
break 3;
} while (false);
$t24 = C2820::f2820($l1);
$l1 = $t24;
} while (false);
C1075::f1075(($l4 + 32) & 0xFFFFFFFF, $l1, $l3);
$t25 = $l4 + 36; if ($t25 < 0 || $t25 + 4 > $__astroCompiler_N) __oob($t25);
C2806::f2806(($l4 + 24) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t25)[1], 1098572, 3, $l6, $l5, $l3);
$t26 = $l4 + 28; if ($t26 < 0 || $t26 + 4 > $__astroCompiler_N) __oob($t26);
$l1 = unpack('V', $__astroCompiler_M, $t26)[1];
$t27 = $l4 + 24; if ($t27 < 0 || $t27 + 1 > $__astroCompiler_N) __oob($t27);
$l8 = ord($__astroCompiler_M[$t27]);
$t28 = C2799::f2799($l7, $l2, $l3);
$l7 = $t28;
$l2 = 15;
$t29 = $l3 + 352; if ($t29 < 0 || $t29 + 4 > $__astroCompiler_N) __oob($t29);
$l3 = unpack('V', $__astroCompiler_M, $t29)[1];
C1154::f1154(($l4 + 64) & 0xFFFFFFFF, $l3, 15, $l7);
C1096::f1096(($l4 + 16) & 0xFFFFFFFF, $l3, $l6, $l5, $l8, $l1, ($l4 + 64) & 0xFFFFFFFF);
$t30 = $l4 + 20; if ($t30 < 0 || $t30 + 4 > $__astroCompiler_N) __oob($t30);
$l3 = unpack('V', $__astroCompiler_M, $t30)[1];
} while (false);
$t31 = $l0 + 4; $t32 = $l3; if ($t31 < 0 || $t31 + 4 > $__astroCompiler_N) __oob($t31);
$__astroCompiler_M[$t31] = chr($t32 & 255); $__astroCompiler_M[$t31 + 1] = chr(($t32 >> 8) & 255); $__astroCompiler_M[$t31 + 2] = chr(($t32 >> 16) & 255); $__astroCompiler_M[$t31 + 3] = chr(($t32 >> 24) & 255);
$t33 = $l0; $t34 = $l2; if ($t33 < 0 || $t33 + 1 > $__astroCompiler_N) __oob($t33);
$__astroCompiler_M[$t33] = chr($t34 & 255);
$__astroCompiler_G0 = ($l4 + 80) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
