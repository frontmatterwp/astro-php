<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C10682 {
public static function f10682($l0, $l1) {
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
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l2 = ($__astroCompiler_G0 - 160) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
$t0 = $l2 + 112; $t1 = 255; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$__astroCompiler_M[$t0] = chr($t1 & 255);
$t2 = $l2 + 96; $t3 = 255; if ($t2 < 0 || $t2 + 1 > $__astroCompiler_N) __oob($t2);
$__astroCompiler_M[$t2] = chr($t3 & 255);
$l3 = ((($l2 + 8) & 0xFFFFFFFF) + 4) & 0xFFFFFFFF;
$l4 = ((($l2 + 44) & 0xFFFFFFFF) + 4) & 0xFFFFFFFF;
$l5 = (($l2 + 96) & 0xFFFFFFFF) | 1;
$l6 = 255;
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
$t4 = (($l6 & 255) !== 255);
if ($t4) { break 1; }
$t5 = $l1 + 5; if ($t5 < 0 || $t5 + 1 > $__astroCompiler_N) __oob($t5);
$l7 = ord($__astroCompiler_M[$t5]);
$t6 = $l1; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$l8 = unpack('V', $__astroCompiler_M, $t6)[1];
$t7 = $l8 + 28; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$l9 = unpack('V', $__astroCompiler_M, $t7)[1];
$t8 = $l8 + 24; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$l10 = unpack('V', $__astroCompiler_M, $t8)[1];
$t9 = $l8 + 20; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$l8 = unpack('V', $__astroCompiler_M, $t9)[1];
C10681::f10681(($l2 + 124) & 0xFFFFFFFF, $l1);
do {
$t10 = $l2 + 124; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$t11 = ((unpack('V', $__astroCompiler_M, $t10)[1]) === 4294967294);
if ($t11) { break 1; }
$t12 = $l1 + 5; $t13 = $l7; if ($t12 < 0 || $t12 + 1 > $__astroCompiler_N) __oob($t12);
$__astroCompiler_M[$t12] = chr($t13 & 255);
$t14 = $l1; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
$l7 = unpack('V', $__astroCompiler_M, $t14)[1];
$t15 = $l7 + 28; $t16 = $l9; if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
$__astroCompiler_M[$t15] = chr($t16 & 255); $__astroCompiler_M[$t15 + 1] = chr(($t16 >> 8) & 255); $__astroCompiler_M[$t15 + 2] = chr(($t16 >> 16) & 255); $__astroCompiler_M[$t15 + 3] = chr(($t16 >> 24) & 255);
$t17 = $l7 + 24; $t18 = $l10; if ($t17 < 0 || $t17 + 4 > $__astroCompiler_N) __oob($t17);
$__astroCompiler_M[$t17] = chr($t18 & 255); $__astroCompiler_M[$t17 + 1] = chr(($t18 >> 8) & 255); $__astroCompiler_M[$t17 + 2] = chr(($t18 >> 16) & 255); $__astroCompiler_M[$t17 + 3] = chr(($t18 >> 24) & 255);
$t19 = $l7 + 20; $t20 = $l8; if ($t19 < 0 || $t19 + 4 > $__astroCompiler_N) __oob($t19);
$__astroCompiler_M[$t19] = chr($t20 & 255); $__astroCompiler_M[$t19 + 1] = chr(($t20 >> 8) & 255); $__astroCompiler_M[$t19 + 2] = chr(($t20 >> 16) & 255); $__astroCompiler_M[$t19 + 3] = chr(($t20 >> 24) & 255);
} while (false);
__copy($__astroCompiler_M, ($l2 + 8) & 0xFFFFFFFF, ($l2 + 124) & 0xFFFFFFFF, 36);
do {
$t21 = $l2 + 8; if ($t21 < 0 || $t21 + 4 > $__astroCompiler_N) __oob($t21);
$t22 = ((unpack('V', $__astroCompiler_M, $t21)[1]) !== 4294967294);
if ($t22) { break 1; }
C9304::f9304(($l2 + 96) & 0xFFFFFFFF);
$t23 = $l3 + 8; if ($t23 < 0 || $t23 + 4 > $__astroCompiler_N) __oob($t23);
$t24 = $l2 + 104; $t25 = unpack('V', $__astroCompiler_M, $t23)[1]; if ($t24 < 0 || $t24 + 4 > $__astroCompiler_N) __oob($t24);
$__astroCompiler_M[$t24] = chr($t25 & 255); $__astroCompiler_M[$t24 + 1] = chr(($t25 >> 8) & 255); $__astroCompiler_M[$t24 + 2] = chr(($t25 >> 16) & 255); $__astroCompiler_M[$t24 + 3] = chr(($t25 >> 24) & 255);
$t26 = $l3; if ($t26 < 0 || $t26 + 8 > $__astroCompiler_N) __oob($t26);
$l11 = unpack('P', $__astroCompiler_M, $t26)[1];
$t27 = $l2 + 96; $t28 = $l11; if ($t27 < 0 || $t27 + 8 > $__astroCompiler_N) __oob($t27);
__st64($__astroCompiler_M, $t27, $t28);
$l6 = ($l11 & 0xFFFFFFFF);
continue 3;
} while (false);
C9438::f9438(($l2 + 8) & 0xFFFFFFFF);
} while (false);
$t29 = $l2 + 112; if ($t29 < 0 || $t29 + 1 > $__astroCompiler_N) __oob($t29);
$t30 = ((ord($__astroCompiler_M[$t29])) !== 255);
if ($t30) { break 2; }
C9090::f9090(($l2 + 44) & 0xFFFFFFFF, $l1);
do {
$t31 = $l2 + 44; if ($t31 < 0 || $t31 + 4 > $__astroCompiler_N) __oob($t31);
$t32 = ((unpack('V', $__astroCompiler_M, $t31)[1]) !== 4294967294);
if ($t32) { break 1; }
C8879::f8879(($l2 + 112) & 0xFFFFFFFF);
$t33 = $l4 + 8; if ($t33 < 0 || $t33 + 4 > $__astroCompiler_N) __oob($t33);
$t34 = $l2 + 120; $t35 = unpack('V', $__astroCompiler_M, $t33)[1]; if ($t34 < 0 || $t34 + 4 > $__astroCompiler_N) __oob($t34);
$__astroCompiler_M[$t34] = chr($t35 & 255); $__astroCompiler_M[$t34 + 1] = chr(($t35 >> 8) & 255); $__astroCompiler_M[$t34 + 2] = chr(($t35 >> 16) & 255); $__astroCompiler_M[$t34 + 3] = chr(($t35 >> 24) & 255);
$t36 = $l4; if ($t36 < 0 || $t36 + 8 > $__astroCompiler_N) __oob($t36);
$t37 = $l2 + 112; $t38 = unpack('P', $__astroCompiler_M, $t36)[1]; if ($t37 < 0 || $t37 + 8 > $__astroCompiler_N) __oob($t37);
__st64($__astroCompiler_M, $t37, $t38);
continue 2;
} while (false);
break;
}
C7439::f7439(($l2 + 44) & 0xFFFFFFFF);
} while (false);
$l1 = 0;
do {
$t39 = (($l6 & 255) === 255);
if ($t39) { break 1; }
$t40 = $l5 + 7; if ($t40 < 0 || $t40 + 4 > $__astroCompiler_N) __oob($t40);
$t41 = $l2 + 87; $t42 = unpack('V', $__astroCompiler_M, $t40)[1]; if ($t41 < 0 || $t41 + 4 > $__astroCompiler_N) __oob($t41);
$__astroCompiler_M[$t41] = chr($t42 & 255); $__astroCompiler_M[$t41 + 1] = chr(($t42 >> 8) & 255); $__astroCompiler_M[$t41 + 2] = chr(($t42 >> 16) & 255); $__astroCompiler_M[$t41 + 3] = chr(($t42 >> 24) & 255);
$t43 = $l5; if ($t43 < 0 || $t43 + 8 > $__astroCompiler_N) __oob($t43);
$t44 = $l2 + 80; $t45 = unpack('P', $__astroCompiler_M, $t43)[1]; if ($t44 < 0 || $t44 + 8 > $__astroCompiler_N) __oob($t44);
__st64($__astroCompiler_M, $t44, $t45);
$l1 = $l6;
} while (false);
$t46 = $l2 + 124; $t47 = 0; if ($t46 < 0 || $t46 + 1 > $__astroCompiler_N) __oob($t46);
$__astroCompiler_M[$t46] = chr($t47 & 255);
C10446::f10446(($l0 + 16) & 0xFFFFFFFF, ($l2 + 112) & 0xFFFFFFFF, ($l2 + 124) & 0xFFFFFFFF);
$t48 = $l0 + 4; $t49 = $l1; if ($t48 < 0 || $t48 + 1 > $__astroCompiler_N) __oob($t48);
$__astroCompiler_M[$t48] = chr($t49 & 255);
$t50 = $l2 + 80; if ($t50 < 0 || $t50 + 8 > $__astroCompiler_N) __oob($t50);
$t51 = $l0 + 5; $t52 = unpack('P', $__astroCompiler_M, $t50)[1]; if ($t51 < 0 || $t51 + 8 > $__astroCompiler_N) __oob($t51);
__st64($__astroCompiler_M, $t51, $t52);
$t53 = $l2 + 87; if ($t53 < 0 || $t53 + 4 > $__astroCompiler_N) __oob($t53);
$t54 = $l0 + 12; $t55 = unpack('V', $__astroCompiler_M, $t53)[1]; if ($t54 < 0 || $t54 + 4 > $__astroCompiler_N) __oob($t54);
$__astroCompiler_M[$t54] = chr($t55 & 255); $__astroCompiler_M[$t54 + 1] = chr(($t55 >> 8) & 255); $__astroCompiler_M[$t54 + 2] = chr(($t55 >> 16) & 255); $__astroCompiler_M[$t54 + 3] = chr(($t55 >> 24) & 255);
$t56 = $l0; $t57 = 4294967294; if ($t56 < 0 || $t56 + 4 > $__astroCompiler_N) __oob($t56);
$__astroCompiler_M[$t56] = chr($t57 & 255); $__astroCompiler_M[$t56 + 1] = chr(($t57 >> 8) & 255); $__astroCompiler_M[$t56 + 2] = chr(($t57 >> 16) & 255); $__astroCompiler_M[$t56 + 3] = chr(($t57 >> 24) & 255);
$__astroCompiler_G0 = ($l2 + 160) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
