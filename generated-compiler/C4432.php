<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4432 {
public static function f4432($l0, $l1) {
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
$l2 = ($__astroCompiler_G0 - 80) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
$t0 = $l1 + 288; if ($t0 < 0 || $t0 + 8 > $__astroCompiler_N) __oob($t0);
$l9 = unpack('P', $__astroCompiler_M, $t0)[1];
C3552::f3552($l1, 109);
$t1 = $l2 + 72; $t2 = 0; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$__astroCompiler_M[$t1] = chr($t2 & 255); $__astroCompiler_M[$t1 + 1] = chr(($t2 >> 8) & 255); $__astroCompiler_M[$t1 + 2] = chr(($t2 >> 16) & 255); $__astroCompiler_M[$t1 + 3] = chr(($t2 >> 24) & 255);
$t3 = $l2 + 64; $t4 = 4; if ($t3 < 0 || $t3 + 8 > $__astroCompiler_N) __oob($t3);
__st64($__astroCompiler_M, $t3, $t4);
$t5 = $l1 + 544; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$t6 = $l2 + 76; $t7 = unpack('V', $__astroCompiler_M, $t5)[1]; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$__astroCompiler_M[$t6] = chr($t7 & 255); $__astroCompiler_M[$t6 + 1] = chr(($t7 >> 8) & 255); $__astroCompiler_M[$t6 + 2] = chr(($t7 >> 16) & 255); $__astroCompiler_M[$t6 + 3] = chr(($t7 >> 24) & 255);
$l3 = ($l1 + 320) & 0xFFFFFFFF;
$l4 = 1;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
do {
do {
do {
do {
$t8 = $l1 + 296; if ($t8 < 0 || $t8 + 8 > $__astroCompiler_N) __oob($t8);
$l5 = ((unpack('P', $__astroCompiler_M, $t8)[1]) & 0xFFFFFFFF);
$l6 = $l5 & 255;
$t9 = ($l6 === 0);
if ($t9) { break 1; }
$t10 = ($l6 === 132);
if ($t10) { break 1; }
do {
do {
$t11 = (($l4 & 1) === 0);
if ($t11) { break 1; }
$t12 = $l1 + 288; if ($t12 < 0 || $t12 + 8 > $__astroCompiler_N) __oob($t12);
$l10 = unpack('P', $__astroCompiler_M, $t12)[1];
$l4 = ((__shru64($l10, 32)) & 0xFFFFFFFF);
break 2;
} while (false);
C3552::f3552($l1, 100);
$t13 = $l1 + 296; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
$l5 = unpack('V', $__astroCompiler_M, $t13)[1];
$t14 = (($l5 & 255) === 132);
if ($t14) { break 2; }
$t15 = $l1 + 288; if ($t15 < 0 || $t15 + 8 > $__astroCompiler_N) __oob($t15);
$l10 = unpack('P', $__astroCompiler_M, $t15)[1];
$l4 = ((__shru64($l10, 32)) & 0xFFFFFFFF);
} while (false);
$l6 = ($l10 & 0xFFFFFFFF);
$l5 = $l5 & 255;
$t16 = ($l5 === 160);
if ($t16) { break 4; }
$t17 = ($l5 === 102);
if ($t17) { break 2; }
$t18 = ($l5 !== 108);
if ($t18) { break 3; }
$t19 = C4435::f4435($l6, $l4);
C3573::f3573($l3, $t19);
C3604::f3604($l1);
C3583::f3583(($l2 + 24) & 0xFFFFFFFF, $l1);
C3552::f3552($l1, 131);
C3552::f3552($l1, 99);
C3583::f3583(($l2 + 16) & 0xFFFFFFFF, $l1);
$t20 = $l2 + 20; if ($t20 < 0 || $t20 + 4 > $__astroCompiler_N) __oob($t20);
$l5 = unpack('V', $__astroCompiler_M, $t20)[1];
$t21 = $l2 + 16; if ($t21 < 0 || $t21 + 1 > $__astroCompiler_N) __oob($t21);
$l7 = ord($__astroCompiler_M[$t21]);
$l4 = 0;
$t22 = $l2 + 60; $t23 = 0; if ($t22 < 0 || $t22 + 1 > $__astroCompiler_N) __oob($t22);
$__astroCompiler_M[$t22] = chr($t23 & 255);
$t24 = $l2 + 56; $t25 = 4294967295; if ($t24 < 0 || $t24 + 4 > $__astroCompiler_N) __oob($t24);
$__astroCompiler_M[$t24] = chr($t25 & 255); $__astroCompiler_M[$t24 + 1] = chr(($t25 >> 8) & 255); $__astroCompiler_M[$t24 + 2] = chr(($t25 >> 16) & 255); $__astroCompiler_M[$t24 + 3] = chr(($t25 >> 24) & 255);
$t26 = $l2 + 48; $t27 = 0; if ($t26 < 0 || $t26 + 4 > $__astroCompiler_N) __oob($t26);
$__astroCompiler_M[$t26] = chr($t27 & 255); $__astroCompiler_M[$t26 + 1] = chr(($t27 >> 8) & 255); $__astroCompiler_M[$t26 + 2] = chr(($t27 >> 16) & 255); $__astroCompiler_M[$t26 + 3] = chr(($t27 >> 24) & 255);
$t28 = $l2 + 40; $t29 = 1; if ($t28 < 0 || $t28 + 8 > $__astroCompiler_N) __oob($t28);
__st64($__astroCompiler_M, $t28, $t29);
$t30 = $l2 + 32; $t31 = $l10; if ($t30 < 0 || $t30 + 8 > $__astroCompiler_N) __oob($t30);
__st64($__astroCompiler_M, $t30, $t31);
$t32 = C3648::f3648($l1, ($l2 + 32) & 0xFFFFFFFF);
$l8 = $t32;
$t33 = $l1 + 544; if ($t33 < 0 || $t33 + 4 > $__astroCompiler_N) __oob($t33);
$t34 = $l1 + 548; if ($t34 < 0 || $t34 + 4 > $__astroCompiler_N) __oob($t34);
$t35 = C4319::f4319(unpack('V', $__astroCompiler_M, $t33)[1], $l6, unpack('V', $__astroCompiler_M, $t34)[1], 0, 5, $l8, $l7, $l5, 0, 0, 1);
C3555::f3555(($l2 + 64) & 0xFFFFFFFF, 0, $t35);
continue 6;
} while (false);
C3552::f3552($l1, 132);
$t36 = $l0; $t37 = $l9; if ($t36 < 0 || $t36 + 4 > $__astroCompiler_N) __oob($t36);
$__astroCompiler_M[$t36] = chr($t37 & 255); $__astroCompiler_M[$t36 + 1] = chr(($t37 >> 8) & 255); $__astroCompiler_M[$t36 + 2] = chr(($t37 >> 16) & 255); $__astroCompiler_M[$t36 + 3] = chr(($t37 >> 24) & 255);
$t38 = $l0 + 24; $t39 = 4294967295; if ($t38 < 0 || $t38 + 4 > $__astroCompiler_N) __oob($t38);
$__astroCompiler_M[$t38] = chr($t39 & 255); $__astroCompiler_M[$t38 + 1] = chr(($t39 >> 8) & 255); $__astroCompiler_M[$t38 + 2] = chr(($t39 >> 16) & 255); $__astroCompiler_M[$t38 + 3] = chr(($t39 >> 24) & 255);
$t40 = $l1 + 548; if ($t40 < 0 || $t40 + 4 > $__astroCompiler_N) __oob($t40);
$t41 = $l0 + 4; $t42 = unpack('V', $__astroCompiler_M, $t40)[1]; if ($t41 < 0 || $t41 + 4 > $__astroCompiler_N) __oob($t41);
$__astroCompiler_M[$t41] = chr($t42 & 255); $__astroCompiler_M[$t41 + 1] = chr(($t42 >> 8) & 255); $__astroCompiler_M[$t41 + 2] = chr(($t42 >> 16) & 255); $__astroCompiler_M[$t41 + 3] = chr(($t42 >> 24) & 255);
$t43 = $l2 + 64; if ($t43 < 0 || $t43 + 8 > $__astroCompiler_N) __oob($t43);
$t44 = $l0 + 8; $t45 = unpack('P', $__astroCompiler_M, $t43)[1]; if ($t44 < 0 || $t44 + 8 > $__astroCompiler_N) __oob($t44);
__st64($__astroCompiler_M, $t44, $t45);
$t46 = $l2 + 72; if ($t46 < 0 || $t46 + 8 > $__astroCompiler_N) __oob($t46);
$t47 = $l0 + 16; $t48 = unpack('P', $__astroCompiler_M, $t46)[1]; if ($t47 < 0 || $t47 + 8 > $__astroCompiler_N) __oob($t47);
__st64($__astroCompiler_M, $t47, $t48);
$__astroCompiler_G0 = ($l2 + 80) & 0xFFFFFFFF;
return;
} while (false);
$t49 = C4436::f4436($l6, $l4);
C3573::f3573($l3, $t49);
C3604::f3604($l1);
C3583::f3583(($l2 + 8) & 0xFFFFFFFF, $l1);
$l4 = 0;
continue 4;
} while (false);
C4082::f4082(($l2 + 32) & 0xFFFFFFFF, $l1);
$t50 = C3678::f3678($l1, ($l2 + 32) & 0xFFFFFFFF);
$l5 = $t50;
$l7 = 64;
break 2;
} while (false);
C3646::f3646(($l2 + 32) & 0xFFFFFFFF, $l1);
$t51 = C3648::f3648($l1, ($l2 + 32) & 0xFFFFFFFF);
$l5 = $t51;
$l7 = 5;
} while (false);
C3552::f3552($l1, 99);
C3583::f3583($l2, $l1);
$l4 = 0;
$t52 = $l1 + 544; if ($t52 < 0 || $t52 + 4 > $__astroCompiler_N) __oob($t52);
$t53 = $l1 + 548; if ($t53 < 0 || $t53 + 4 > $__astroCompiler_N) __oob($t53);
$t54 = $l2; if ($t54 < 0 || $t54 + 1 > $__astroCompiler_N) __oob($t54);
$t55 = $l2 + 4; if ($t55 < 0 || $t55 + 4 > $__astroCompiler_N) __oob($t55);
$t56 = C4319::f4319(unpack('V', $__astroCompiler_M, $t52)[1], $l6, unpack('V', $__astroCompiler_M, $t53)[1], 0, $l7, $l5, ord($__astroCompiler_M[$t54]), unpack('V', $__astroCompiler_M, $t55)[1], 0, 0, 0);
C3555::f3555(($l2 + 64) & 0xFFFFFFFF, 0, $t56);
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
