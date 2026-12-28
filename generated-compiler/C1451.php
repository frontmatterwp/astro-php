<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C1451 {
public static function f1451($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l3 = ($__astroCompiler_G0 - 112) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l3;
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
C1452::f1452(($l3 + 48) & 0xFFFFFFFF, $l1);
do {
do {
$t0 = $l3 + 48; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$l4 = ord($__astroCompiler_M[$t0]);
$t1 = ($l4 === 255);
if ($t1) { break 1; }
$t2 = $l3 + 52; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l5 = unpack('V', $__astroCompiler_M, $t2)[1];
break 2;
} while (false);
$t3 = $l1 + 8; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$l6 = unpack('V', $__astroCompiler_M, $t3)[1];
$t4 = ($l6 === 0);
if ($t4) { break 3; }
$t5 = $l1 + 12; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$t6 = ($l6 === (unpack('V', $__astroCompiler_M, $t5)[1]));
if ($t6) { break 3; }
$t7 = $l1 + 8; $t8 = ($l6 + 24) & 0xFFFFFFFF; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$__astroCompiler_M[$t7] = chr($t8 & 255); $__astroCompiler_M[$t7 + 1] = chr(($t8 >> 8) & 255); $__astroCompiler_M[$t7 + 2] = chr(($t8 >> 16) & 255); $__astroCompiler_M[$t7 + 3] = chr(($t8 >> 24) & 255);
$t9 = $l1 + 16; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$l5 = unpack('V', $__astroCompiler_M, $t9)[1];
$t10 = $l1 + 20; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$l4 = unpack('V', $__astroCompiler_M, $t10)[1];
C1074::f1074(($l3 + 40) & 0xFFFFFFFF, $l6, $l4);
$t11 = $l3 + 56; $t12 = 0; if ($t11 < 0 || $t11 + 8 > $__astroCompiler_N) __oob($t11);
__st64($__astroCompiler_M, $t11, $t12);
$t13 = $l3 + 64; $t14 = 0; if ($t13 < 0 || $t13 + 1 > $__astroCompiler_N) __oob($t13);
$__astroCompiler_M[$t13] = chr($t14 & 255);
$t15 = $l3 + 88; $t16 = 0; if ($t15 < 0 || $t15 + 2 > $__astroCompiler_N) __oob($t15);
$__astroCompiler_M[$t15] = chr($t16 & 255); $__astroCompiler_M[$t15 + 1] = chr(($t16 >> 8) & 255);
$t17 = $l3 + 80; $t18 = -4294967296; if ($t17 < 0 || $t17 + 8 > $__astroCompiler_N) __oob($t17);
__st64($__astroCompiler_M, $t17, $t18);
$t19 = $l3 + 76; $t20 = 255; if ($t19 < 0 || $t19 + 1 > $__astroCompiler_N) __oob($t19);
$__astroCompiler_M[$t19] = chr($t20 & 255);
$t21 = $l3 + 72; $t22 = 0; if ($t21 < 0 || $t21 + 4 > $__astroCompiler_N) __oob($t21);
$__astroCompiler_M[$t21] = chr($t22 & 255); $__astroCompiler_M[$t21 + 1] = chr(($t22 >> 8) & 255); $__astroCompiler_M[$t21 + 2] = chr(($t22 >> 16) & 255); $__astroCompiler_M[$t21 + 3] = chr(($t22 >> 24) & 255);
$t23 = $l3 + 44; if ($t23 < 0 || $t23 + 4 > $__astroCompiler_N) __oob($t23);
$t24 = $l3 + 68; $t25 = unpack('V', $__astroCompiler_M, $t23)[1]; if ($t24 < 0 || $t24 + 4 > $__astroCompiler_N) __oob($t24);
$__astroCompiler_M[$t24] = chr($t25 & 255); $__astroCompiler_M[$t24 + 1] = chr(($t25 >> 8) & 255); $__astroCompiler_M[$t24 + 2] = chr(($t25 >> 16) & 255); $__astroCompiler_M[$t24 + 3] = chr(($t25 >> 24) & 255);
C1453::f1453($l5, ($l3 + 56) & 0xFFFFFFFF);
$t26 = $l1 + 24; if ($t26 < 0 || $t26 + 4 > $__astroCompiler_N) __oob($t26);
C1454::f1454(($l3 + 32) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t26)[1], $l4);
$t27 = $l3 + 36; if ($t27 < 0 || $t27 + 4 > $__astroCompiler_N) __oob($t27);
$l5 = unpack('V', $__astroCompiler_M, $t27)[1];
$t28 = $l3 + 32; if ($t28 < 0 || $t28 + 1 > $__astroCompiler_N) __oob($t28);
$l7 = ord($__astroCompiler_M[$t28]);
$t29 = $l4 + 352; if ($t29 < 0 || $t29 + 4 > $__astroCompiler_N) __oob($t29);
$l8 = unpack('V', $__astroCompiler_M, $t29)[1];
C1075::f1075(($l3 + 24) & 0xFFFFFFFF, $l6, $l4);
$t30 = $l3 + 28; if ($t30 < 0 || $t30 + 4 > $__astroCompiler_N) __oob($t30);
$l9 = unpack('V', $__astroCompiler_M, $t30)[1];
$t31 = $l4 + 352; if ($t31 < 0 || $t31 + 4 > $__astroCompiler_N) __oob($t31);
$t32 = $l6 + 16; if ($t32 < 0 || $t32 + 4 > $__astroCompiler_N) __oob($t32);
$t33 = $l6 + 20; if ($t33 < 0 || $t33 + 4 > $__astroCompiler_N) __oob($t33);
C1105::f1105(($l3 + 16) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t31)[1], 0, 0, unpack('V', $__astroCompiler_M, $t32)[1], unpack('V', $__astroCompiler_M, $t33)[1]);
$t34 = $l3 + 64; $t35 = 5; if ($t34 < 0 || $t34 + 1 > $__astroCompiler_N) __oob($t34);
$__astroCompiler_M[$t34] = chr($t35 & 255);
$t36 = $l3 + 60; $t37 = $l9; if ($t36 < 0 || $t36 + 4 > $__astroCompiler_N) __oob($t36);
$__astroCompiler_M[$t36] = chr($t37 & 255); $__astroCompiler_M[$t36 + 1] = chr(($t37 >> 8) & 255); $__astroCompiler_M[$t36 + 2] = chr(($t37 >> 16) & 255); $__astroCompiler_M[$t36 + 3] = chr(($t37 >> 24) & 255);
$t38 = $l3 + 56; $t39 = 7; if ($t38 < 0 || $t38 + 1 > $__astroCompiler_N) __oob($t38);
$__astroCompiler_M[$t38] = chr($t39 & 255);
$t40 = $l3 + 20; if ($t40 < 0 || $t40 + 4 > $__astroCompiler_N) __oob($t40);
$t41 = $l3 + 68; $t42 = unpack('V', $__astroCompiler_M, $t40)[1]; if ($t41 < 0 || $t41 + 4 > $__astroCompiler_N) __oob($t41);
$__astroCompiler_M[$t41] = chr($t42 & 255); $__astroCompiler_M[$t41 + 1] = chr(($t42 >> 8) & 255); $__astroCompiler_M[$t41 + 2] = chr(($t42 >> 16) & 255); $__astroCompiler_M[$t41 + 3] = chr(($t42 >> 24) & 255);
C1141::f1141(($l3 + 96) & 0xFFFFFFFF, $l8, ($l3 + 56) & 0xFFFFFFFF);
$t43 = $l4 + 352; if ($t43 < 0 || $t43 + 4 > $__astroCompiler_N) __oob($t43);
$l6 = unpack('V', $__astroCompiler_M, $t43)[1];
C1096::f1096(($l3 + 8) & 0xFFFFFFFF, $l6, 0, 0, $l7, $l5, ($l3 + 96) & 0xFFFFFFFF);
$t44 = $l3 + 12; if ($t44 < 0 || $t44 + 4 > $__astroCompiler_N) __oob($t44);
C1395::f1395($l3, $l6, 0, 0, 15, unpack('V', $__astroCompiler_M, $t44)[1]);
$t45 = $l3 + 4; if ($t45 < 0 || $t45 + 4 > $__astroCompiler_N) __oob($t45);
$l5 = unpack('V', $__astroCompiler_M, $t45)[1];
$l4 = 6;
} while (false);
do {
$t46 = $l0 + 4; if ($t46 < 0 || $t46 + 4 > $__astroCompiler_N) __oob($t46);
$l6 = unpack('V', $__astroCompiler_M, $t46)[1];
$t47 = $l0 + 8; if ($t47 < 0 || $t47 + 4 > $__astroCompiler_N) __oob($t47);
$t48 = ($l6 !== (unpack('V', $__astroCompiler_M, $t47)[1]));
if ($t48) { break 1; }
C1455::f1455($l0, $l1);
} while (false);
$t49 = $l0 + 4; $t50 = ($l6 + 1) & 0xFFFFFFFF; if ($t49 < 0 || $t49 + 4 > $__astroCompiler_N) __oob($t49);
$__astroCompiler_M[$t49] = chr($t50 & 255); $__astroCompiler_M[$t49 + 1] = chr(($t50 >> 8) & 255); $__astroCompiler_M[$t49 + 2] = chr(($t50 >> 16) & 255); $__astroCompiler_M[$t49 + 3] = chr(($t50 >> 24) & 255);
$t51 = $l0; if ($t51 < 0 || $t51 + 4 > $__astroCompiler_N) __oob($t51);
$l6 = ((unpack('V', $__astroCompiler_M, $t51)[1]) + (($l6 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t52 = $l6 + 4; $t53 = $l5; if ($t52 < 0 || $t52 + 4 > $__astroCompiler_N) __oob($t52);
$__astroCompiler_M[$t52] = chr($t53 & 255); $__astroCompiler_M[$t52 + 1] = chr(($t53 >> 8) & 255); $__astroCompiler_M[$t52 + 2] = chr(($t53 >> 16) & 255); $__astroCompiler_M[$t52 + 3] = chr(($t53 >> 24) & 255);
$t54 = $l6; $t55 = $l4; if ($t54 < 0 || $t54 + 1 > $__astroCompiler_N) __oob($t54);
$__astroCompiler_M[$t54] = chr($t55 & 255);
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__astroCompiler_G0 = ($l3 + 112) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
