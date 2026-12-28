<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C3557 {
public static function f3557($l0, $l1) {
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
$l2 = ($__astroCompiler_G0 - 48) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
$t0 = $l1 + 288; if ($t0 < 0 || $t0 + 8 > $__astroCompiler_N) __oob($t0);
$l9 = unpack('P', $__astroCompiler_M, $t0)[1];
$l3 = ($l9 & 0xFFFFFFFF);
do {
do {
do {
do {
$t1 = $l1 + 296; if ($t1 < 0 || $t1 + 8 > $__astroCompiler_N) __oob($t1);
$l4 = (((unpack('P', $__astroCompiler_M, $t1)[1]) & 0xFFFFFFFF)) & 255;
$t2 = ($l4 === 7);
if ($t2) { break 1; }
$t3 = ($l4 === 13);
if ($t3) { break 2; }
$t4 = C4339::f4339($l3, ((__shru64($l9, 32)) & 0xFFFFFFFF));
C3541::f3541($l0, $l1, $t4);
break 4;
} while (false);
C3604::f3604($l1);
C4047::f4047(($l2 + 16) & 0xFFFFFFFF, $l1);
$t5 = $l2 + 20; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$l5 = unpack('V', $__astroCompiler_M, $t5)[1];
$t6 = $l2 + 16; if ($t6 < 0 || $t6 + 1 > $__astroCompiler_N) __oob($t6);
$l6 = ord($__astroCompiler_M[$t6]);
break 2;
} while (false);
C3604::f3604($l1);
$l6 = 255;
$l5 = 0;
} while (false);
C3552::f3552($l1, 99);
$t7 = $l2 + 40; $t8 = 0; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$__astroCompiler_M[$t7] = chr($t8 & 255); $__astroCompiler_M[$t7 + 1] = chr(($t8 >> 8) & 255); $__astroCompiler_M[$t7 + 2] = chr(($t8 >> 16) & 255); $__astroCompiler_M[$t7 + 3] = chr(($t8 >> 24) & 255);
$t9 = $l2 + 32; $t10 = 4; if ($t9 < 0 || $t9 + 8 > $__astroCompiler_N) __oob($t9);
__st64($__astroCompiler_M, $t9, $t10);
$t11 = $l1 + 544; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$t12 = $l2 + 44; $t13 = unpack('V', $__astroCompiler_M, $t11)[1]; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
$__astroCompiler_M[$t12] = chr($t13 & 255); $__astroCompiler_M[$t12 + 1] = chr(($t13 >> 8) & 255); $__astroCompiler_M[$t12 + 2] = chr(($t13 >> 16) & 255); $__astroCompiler_M[$t12 + 3] = chr(($t13 >> 24) & 255);
$l7 = ($l1 + 320) & 0xFFFFFFFF;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
do {
do {
$t14 = $l1 + 296; if ($t14 < 0 || $t14 + 1 > $__astroCompiler_N) __oob($t14);
$l4 = ord($__astroCompiler_M[$t14]);
$t15 = ($l4 > 13);
if ($t15) { break 1; }
$t16 = ((1 << ($l4 & 31)) & 0xFFFFFFFF) & 8323;
if ($t16) { break 2; }
} while (false);
$t17 = ($l4 === 132);
if ($t17) { break 1; }
$t18 = $l1 + 312; if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
$t19 = ((unpack('V', $__astroCompiler_M, $t18)[1]) === 0);
if ($t19) { break 2; }
} while (false);
$t20 = $l0 + 12; $t21 = $l5; if ($t20 < 0 || $t20 + 4 > $__astroCompiler_N) __oob($t20);
$__astroCompiler_M[$t20] = chr($t21 & 255); $__astroCompiler_M[$t20 + 1] = chr(($t21 >> 8) & 255); $__astroCompiler_M[$t20 + 2] = chr(($t21 >> 16) & 255); $__astroCompiler_M[$t20 + 3] = chr(($t21 >> 24) & 255);
$t22 = $l0 + 8; $t23 = $l6; if ($t22 < 0 || $t22 + 1 > $__astroCompiler_N) __oob($t22);
$__astroCompiler_M[$t22] = chr($t23 & 255);
$t24 = $l0; $t25 = $l3; if ($t24 < 0 || $t24 + 4 > $__astroCompiler_N) __oob($t24);
$__astroCompiler_M[$t24] = chr($t25 & 255); $__astroCompiler_M[$t24 + 1] = chr(($t25 >> 8) & 255); $__astroCompiler_M[$t24 + 2] = chr(($t25 >> 16) & 255); $__astroCompiler_M[$t24 + 3] = chr(($t25 >> 24) & 255);
$t26 = $l2 + 32; if ($t26 < 0 || $t26 + 8 > $__astroCompiler_N) __oob($t26);
$t27 = $l0 + 16; $t28 = unpack('P', $__astroCompiler_M, $t26)[1]; if ($t27 < 0 || $t27 + 8 > $__astroCompiler_N) __oob($t27);
__st64($__astroCompiler_M, $t27, $t28);
$t29 = $l2 + 40; if ($t29 < 0 || $t29 + 8 > $__astroCompiler_N) __oob($t29);
$t30 = $l0 + 24; $t31 = unpack('P', $__astroCompiler_M, $t29)[1]; if ($t30 < 0 || $t30 + 8 > $__astroCompiler_N) __oob($t30);
__st64($__astroCompiler_M, $t30, $t31);
$t32 = $l0 + 32; $t33 = 4294967295; if ($t32 < 0 || $t32 + 4 > $__astroCompiler_N) __oob($t32);
$__astroCompiler_M[$t32] = chr($t33 & 255); $__astroCompiler_M[$t32 + 1] = chr(($t33 >> 8) & 255); $__astroCompiler_M[$t32 + 2] = chr(($t33 >> 16) & 255); $__astroCompiler_M[$t32 + 3] = chr(($t33 >> 24) & 255);
$t34 = $l1 + 548; if ($t34 < 0 || $t34 + 4 > $__astroCompiler_N) __oob($t34);
$t35 = $l0 + 4; $t36 = unpack('V', $__astroCompiler_M, $t34)[1]; if ($t35 < 0 || $t35 + 4 > $__astroCompiler_N) __oob($t35);
$__astroCompiler_M[$t35] = chr($t36 & 255); $__astroCompiler_M[$t35 + 1] = chr(($t36 >> 8) & 255); $__astroCompiler_M[$t35 + 2] = chr(($t36 >> 16) & 255); $__astroCompiler_M[$t35 + 3] = chr(($t36 >> 24) & 255);
break 3;
} while (false);
C3554::f3554(($l2 + 8) & 0xFFFFFFFF, $l1, 0);
$t37 = $l2 + 12; if ($t37 < 0 || $t37 + 4 > $__astroCompiler_N) __oob($t37);
$l8 = unpack('V', $__astroCompiler_M, $t37)[1];
$t38 = $l2 + 28; $t39 = $l8; if ($t38 < 0 || $t38 + 4 > $__astroCompiler_N) __oob($t38);
$__astroCompiler_M[$t38] = chr($t39 & 255); $__astroCompiler_M[$t38 + 1] = chr(($t39 >> 8) & 255); $__astroCompiler_M[$t38 + 2] = chr(($t39 >> 16) & 255); $__astroCompiler_M[$t38 + 3] = chr(($t39 >> 24) & 255);
$t40 = $l2 + 8; if ($t40 < 0 || $t40 + 1 > $__astroCompiler_N) __oob($t40);
$l4 = ord($__astroCompiler_M[$t40]);
$t41 = $l2 + 24; $t42 = $l4; if ($t41 < 0 || $t41 + 1 > $__astroCompiler_N) __oob($t41);
$__astroCompiler_M[$t41] = chr($t42 & 255);
do {
$t43 = ($l4 !== 32);
if ($t43) { break 1; }
$t44 = $l8 + 28; if ($t44 < 0 || $t44 + 1 > $__astroCompiler_N) __oob($t44);
$t45 = C6196::f6196(ord($__astroCompiler_M[$t44]));
$t46 = ($t45 === 0);
if ($t46) { break 1; }
C6306::f6306($l2, ($l2 + 24) & 0xFFFFFFFF);
$t47 = $l2; if ($t47 < 0 || $t47 + 4 > $__astroCompiler_N) __oob($t47);
$t48 = $l2 + 4; if ($t48 < 0 || $t48 + 4 > $__astroCompiler_N) __oob($t48);
$t49 = C4340::f4340(unpack('V', $__astroCompiler_M, $t47)[1], unpack('V', $__astroCompiler_M, $t48)[1]);
C3573::f3573($l7, $t49);
} while (false);
C3555::f3555(($l2 + 32) & 0xFFFFFFFF, $l4, $l8);
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__astroCompiler_G0 = ($l2 + 48) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
