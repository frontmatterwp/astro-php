<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C5511 {
public static function f5511($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l2 = ($__astroCompiler_G0 - 64) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
C5426::f5426($l0, 2, $l1);
do {
do {
$t0 = $l0 + 321; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$l3 = ord($__astroCompiler_M[$t0]);
$t1 = $l3;
if ($t1) { break 1; }
$l3 = 1;
break 2;
} while (false);
$t2 = $l0 + 321; $t3 = 0; if ($t2 < 0 || $t2 + 1 > $__astroCompiler_N) __oob($t2);
$__astroCompiler_M[$t2] = chr($t3 & 255);
} while (false);
$t4 = $l0 + 108; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$l4 = unpack('V', $__astroCompiler_M, $t4)[1];
$t5 = $l0 + 104; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$l5 = unpack('V', $__astroCompiler_M, $t5)[1];
$t6 = $l1 + 16; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$t7 = $l2 + 8; $t8 = unpack('V', $__astroCompiler_M, $t6)[1]; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$__astroCompiler_M[$t7] = chr($t8 & 255); $__astroCompiler_M[$t7 + 1] = chr(($t8 >> 8) & 255); $__astroCompiler_M[$t7 + 2] = chr(($t8 >> 16) & 255); $__astroCompiler_M[$t7 + 3] = chr(($t8 >> 24) & 255);
$t9 = $l1 + 8; if ($t9 < 0 || $t9 + 8 > $__astroCompiler_N) __oob($t9);
$t10 = $l2; $t11 = unpack('P', $__astroCompiler_M, $t9)[1]; if ($t10 < 0 || $t10 + 8 > $__astroCompiler_N) __oob($t10);
__st64($__astroCompiler_M, $t10, $t11);
do {
$t12 = $l0 + 128; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
$l6 = unpack('V', $__astroCompiler_M, $t12)[1];
$t13 = $l0 + 120; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
$t14 = ($l6 !== (unpack('V', $__astroCompiler_M, $t13)[1]));
if ($t14) { break 1; }
C4560::f4560(($l0 + 120) & 0xFFFFFFFF);
} while (false);
$t15 = $l0 + 124; if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
$l7 = ((unpack('V', $__astroCompiler_M, $t15)[1]) + (($l6 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t16 = $l7 + 12; $t17 = $l3; if ($t16 < 0 || $t16 + 1 > $__astroCompiler_N) __oob($t16);
$__astroCompiler_M[$t16] = chr($t17 & 255);
$t18 = $l7 + 8; $t19 = 0; if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
$__astroCompiler_M[$t18] = chr($t19 & 255); $__astroCompiler_M[$t18 + 1] = chr(($t19 >> 8) & 255); $__astroCompiler_M[$t18 + 2] = chr(($t19 >> 16) & 255); $__astroCompiler_M[$t18 + 3] = chr(($t19 >> 24) & 255);
$t20 = $l7 + 4; $t21 = $l4; if ($t20 < 0 || $t20 + 4 > $__astroCompiler_N) __oob($t20);
$__astroCompiler_M[$t20] = chr($t21 & 255); $__astroCompiler_M[$t20 + 1] = chr(($t21 >> 8) & 255); $__astroCompiler_M[$t20 + 2] = chr(($t21 >> 16) & 255); $__astroCompiler_M[$t20 + 3] = chr(($t21 >> 24) & 255);
$t22 = $l7; $t23 = $l5; if ($t22 < 0 || $t22 + 4 > $__astroCompiler_N) __oob($t22);
$__astroCompiler_M[$t22] = chr($t23 & 255); $__astroCompiler_M[$t22 + 1] = chr(($t23 >> 8) & 255); $__astroCompiler_M[$t22 + 2] = chr(($t23 >> 16) & 255); $__astroCompiler_M[$t22 + 3] = chr(($t23 >> 24) & 255);
$t24 = $l0 + 128; $t25 = ($l6 + 1) & 0xFFFFFFFF; if ($t24 < 0 || $t24 + 4 > $__astroCompiler_N) __oob($t24);
$__astroCompiler_M[$t24] = chr($t25 & 255); $__astroCompiler_M[$t24 + 1] = chr(($t25 >> 8) & 255); $__astroCompiler_M[$t24 + 2] = chr(($t25 >> 16) & 255); $__astroCompiler_M[$t24 + 3] = chr(($t25 >> 24) & 255);
do {
$t26 = $l0 + 52; if ($t26 < 0 || $t26 + 4 > $__astroCompiler_N) __oob($t26);
$t27 = $l0 + 60; if ($t27 < 0 || $t27 + 4 > $__astroCompiler_N) __oob($t27);
$l4 = ((unpack('V', $__astroCompiler_M, $t26)[1]) + (((unpack('V', $__astroCompiler_M, $t27)[1]) << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t28 = $l2 + 8; if ($t28 < 0 || $t28 + 4 > $__astroCompiler_N) __oob($t28);
$l7 = unpack('V', $__astroCompiler_M, $t28)[1];
$t29 = $l2 + 4; if ($t29 < 0 || $t29 + 4 > $__astroCompiler_N) __oob($t29);
$l5 = unpack('V', $__astroCompiler_M, $t29)[1];
$l8 = ($l7 << (32 & 63)) | (($l7 ^ (__rotl32($l5, 16))));
$t30 = C5257::f5257($l4, $l8, $l2);
$l3 = $t30;
$t31 = $l3;
if ($t31) { break 1; }
$t32 = $l2; if ($t32 < 0 || $t32 + 4 > $__astroCompiler_N) __oob($t32);
$l3 = unpack('V', $__astroCompiler_M, $t32)[1];
$t33 = $l2 + 60; $t34 = 0; if ($t33 < 0 || $t33 + 4 > $__astroCompiler_N) __oob($t33);
$__astroCompiler_M[$t33] = chr($t34 & 255); $__astroCompiler_M[$t33 + 1] = chr(($t34 >> 8) & 255); $__astroCompiler_M[$t33 + 2] = chr(($t34 >> 16) & 255); $__astroCompiler_M[$t33 + 3] = chr(($t34 >> 24) & 255);
$t35 = $l2 + 24; $t36 = $l7; if ($t35 < 0 || $t35 + 4 > $__astroCompiler_N) __oob($t35);
$__astroCompiler_M[$t35] = chr($t36 & 255); $__astroCompiler_M[$t35 + 1] = chr(($t36 >> 8) & 255); $__astroCompiler_M[$t35 + 2] = chr(($t36 >> 16) & 255); $__astroCompiler_M[$t35 + 3] = chr(($t36 >> 24) & 255);
$t37 = $l2 + 20; $t38 = $l5; if ($t37 < 0 || $t37 + 4 > $__astroCompiler_N) __oob($t37);
$__astroCompiler_M[$t37] = chr($t38 & 255); $__astroCompiler_M[$t37 + 1] = chr(($t38 >> 8) & 255); $__astroCompiler_M[$t37 + 2] = chr(($t38 >> 16) & 255); $__astroCompiler_M[$t37 + 3] = chr(($t38 >> 24) & 255);
$t39 = $l2 + 16; $t40 = $l3; if ($t39 < 0 || $t39 + 4 > $__astroCompiler_N) __oob($t39);
$__astroCompiler_M[$t39] = chr($t40 & 255); $__astroCompiler_M[$t39 + 1] = chr(($t40 >> 8) & 255); $__astroCompiler_M[$t39 + 2] = chr(($t40 >> 16) & 255); $__astroCompiler_M[$t39 + 3] = chr(($t40 >> 24) & 255);
$t41 = C5300::f5300($l4, $l8);
$l7 = $t41;
do {
$t42 = $l4 + 8; if ($t42 < 0 || $t42 + 4 > $__astroCompiler_N) __oob($t42);
$t43 = unpack('V', $__astroCompiler_M, $t42)[1];
if ($t43) { break 1; }
$t44 = $l4; if ($t44 < 0 || $t44 + 4 > $__astroCompiler_N) __oob($t44);
$t45 = (((unpack('V', $__astroCompiler_M, $t44)[1]) + $l7) & 0xFFFFFFFF); if ($t45 < 0 || $t45 + 1 > $__astroCompiler_N) __oob($t45);
$t46 = (((ord($__astroCompiler_M[$t45])) & 1) === 0);
if ($t46) { break 1; }
C5322::f5322($l4, ($l4 + 16) & 0xFFFFFFFF);
$t47 = C5300::f5300($l4, $l8);
$l7 = $t47;
} while (false);
$t48 = C5750::f5750($l4, $l8, $l7, ($l2 + 16) & 0xFFFFFFFF);
$l3 = $t48;
} while (false);
$l6 = $l6 ^ 4294967295;
C5681::f5681(($l3 + 4294967260) & 0xFFFFFFFF, $l6);
$t49 = $l1 + 24; $t50 = $l6; if ($t49 < 0 || $t49 + 4 > $__astroCompiler_N) __oob($t49);
$__astroCompiler_M[$t49] = chr($t50 & 255); $__astroCompiler_M[$t49 + 1] = chr(($t50 >> 8) & 255); $__astroCompiler_M[$t49 + 2] = chr(($t50 >> 16) & 255); $__astroCompiler_M[$t49 + 3] = chr(($t50 >> 24) & 255);
do {
$t51 = $l0 + 322; if ($t51 < 0 || $t51 + 1 > $__astroCompiler_N) __oob($t51);
$t52 = ((ord($__astroCompiler_M[$t51])) !== 1);
if ($t52) { break 1; }
$t53 = $l1 + 8; if ($t53 < 0 || $t53 + 4 > $__astroCompiler_N) __oob($t53);
$t54 = $l1 + 12; if ($t54 < 0 || $t54 + 4 > $__astroCompiler_N) __oob($t54);
$t55 = $l1; if ($t55 < 0 || $t55 + 4 > $__astroCompiler_N) __oob($t55);
$t56 = $l1 + 4; if ($t56 < 0 || $t56 + 4 > $__astroCompiler_N) __oob($t56);
C5841::f5841(unpack('V', $__astroCompiler_M, $t53)[1], unpack('V', $__astroCompiler_M, $t54)[1], unpack('V', $__astroCompiler_M, $t55)[1], unpack('V', $__astroCompiler_M, $t56)[1], 0, $l0);
C5862::f5862($l1, $l0);
} while (false);
C5445::f5445($l0);
$__astroCompiler_G0 = ($l2 + 64) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
