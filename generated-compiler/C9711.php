<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C9711 {
public static function f9711($l0, $l1, $l2, $l3, $l4, $l5) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l6 = 0;
$l6 = ($__astroCompiler_G0 - 144) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l6;
$t0 = $l6 + 24; $t1 = $l5; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$__astroCompiler_M[$t0] = chr($t1 & 255); $__astroCompiler_M[$t0 + 1] = chr(($t1 >> 8) & 255); $__astroCompiler_M[$t0 + 2] = chr(($t1 >> 16) & 255); $__astroCompiler_M[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = $l6 + 20; $t3 = $l1; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$__astroCompiler_M[$t2] = chr($t3 & 255); $__astroCompiler_M[$t2 + 1] = chr(($t3 >> 8) & 255); $__astroCompiler_M[$t2 + 2] = chr(($t3 >> 16) & 255); $__astroCompiler_M[$t2 + 3] = chr(($t3 >> 24) & 255);
$t4 = $l6 + 120; $t5 = $l3; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$__astroCompiler_M[$t4] = chr($t5 & 255); $__astroCompiler_M[$t4 + 1] = chr(($t5 >> 8) & 255); $__astroCompiler_M[$t4 + 2] = chr(($t5 >> 16) & 255); $__astroCompiler_M[$t4 + 3] = chr(($t5 >> 24) & 255);
$t6 = $l6 + 116; $t7 = $l2; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$__astroCompiler_M[$t6] = chr($t7 & 255); $__astroCompiler_M[$t6 + 1] = chr(($t7 >> 8) & 255); $__astroCompiler_M[$t6 + 2] = chr(($t7 >> 16) & 255); $__astroCompiler_M[$t6 + 3] = chr(($t7 >> 24) & 255);
$t8 = $l6 + 112; $t9 = ($l6 + 24) & 0xFFFFFFFF; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$__astroCompiler_M[$t8] = chr($t9 & 255); $__astroCompiler_M[$t8 + 1] = chr(($t9 >> 8) & 255); $__astroCompiler_M[$t8 + 2] = chr(($t9 >> 16) & 255); $__astroCompiler_M[$t8 + 3] = chr(($t9 >> 24) & 255);
C9712::f9712(($l6 + 76) & 0xFFFFFFFF, $l4, 6, 0, ($l6 + 112) & 0xFFFFFFFF);
do {
do {
do {
do {
do {
do {
do {
$t10 = $l6 + 76; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$t11 = ((unpack('V', $__astroCompiler_M, $t10)[1]) === 4294967294);
if ($t11) { break 1; }
$t12 = $l4; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
$t13 = (unpack('V', $__astroCompiler_M, $t12)[1]) + 20; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
$l5 = unpack('V', $__astroCompiler_M, $t13)[1];
C11460::f11460(($l6 + 112) & 0xFFFFFFFF, $l4);
$t14 = $l6 + 112; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
$t15 = ((unpack('V', $__astroCompiler_M, $t14)[1]) === 4294967295);
if ($t15) { break 2; }
break 6;
} while (false);
$t16 = $l6 + 80; if ($t16 < 0 || $t16 + 1 > $__astroCompiler_N) __oob($t16);
$l1 = ord($__astroCompiler_M[$t16]);
C11460::f11460(($l6 + 112) & 0xFFFFFFFF, $l4);
$t17 = $l6 + 112; if ($t17 < 0 || $t17 + 4 > $__astroCompiler_N) __oob($t17);
$t18 = ((unpack('V', $__astroCompiler_M, $t17)[1]) !== 4294967295);
if ($t18) { break 3; }
$t19 = $l6 + 116; if ($t19 < 0 || $t19 + 4 > $__astroCompiler_N) __oob($t19);
$t20 = (unpack('V', $__astroCompiler_M, $t19)[1]); if ($t20 < 0 || $t20 + 4 > $__astroCompiler_N) __oob($t20);
$l5 = unpack('V', $__astroCompiler_M, $t20)[1];
$l5 = (($l5 > 1)) ? (($l5 + 4294967294) & 0xFFFFFFFF) : 9;
$t21 = ($l5 === 13);
if ($t21) { break 3; }
$t22 = ($l5 !== 25);
if ($t22) { break 2; }
$t23 = $l6 + 72; $t24 = $l1; if ($t23 < 0 || $t23 + 1 > $__astroCompiler_N) __oob($t23);
$__astroCompiler_M[$t23] = chr($t24 & 255);
$t25 = $l6 + 64; $t26 = ($l6 + 24) & 0xFFFFFFFF; if ($t25 < 0 || $t25 + 4 > $__astroCompiler_N) __oob($t25);
$__astroCompiler_M[$t25] = chr($t26 & 255); $__astroCompiler_M[$t25 + 1] = chr(($t26 >> 8) & 255); $__astroCompiler_M[$t25 + 2] = chr(($t26 >> 16) & 255); $__astroCompiler_M[$t25 + 3] = chr(($t26 >> 24) & 255);
$t27 = $l6 + 68; $t28 = ($l6 + 20) & 0xFFFFFFFF; if ($t27 < 0 || $t27 + 4 > $__astroCompiler_N) __oob($t27);
$__astroCompiler_M[$t27] = chr($t28 & 255); $__astroCompiler_M[$t27 + 1] = chr(($t28 >> 8) & 255); $__astroCompiler_M[$t27 + 2] = chr(($t28 >> 16) & 255); $__astroCompiler_M[$t27 + 3] = chr(($t28 >> 24) & 255);
C9713::f9713(($l6 + 28) & 0xFFFFFFFF, $l4, ($l6 + 64) & 0xFFFFFFFF);
$t29 = $l6 + 28; if ($t29 < 0 || $t29 + 4 > $__astroCompiler_N) __oob($t29);
$l1 = unpack('V', $__astroCompiler_M, $t29)[1];
C7422::f7422(($l6 + 112) & 0xFFFFFFFF);
$t30 = ($l1 !== 4294967294);
if ($t30) { break 4; }
$t31 = $l0; $t32 = 4294967294; if ($t31 < 0 || $t31 + 4 > $__astroCompiler_N) __oob($t31);
$__astroCompiler_M[$t31] = chr($t32 & 255); $__astroCompiler_M[$t31 + 1] = chr(($t32 >> 8) & 255); $__astroCompiler_M[$t31 + 2] = chr(($t32 >> 16) & 255); $__astroCompiler_M[$t31 + 3] = chr(($t32 >> 24) & 255);
break 6;
} while (false);
$t33 = $l6 + 116; if ($t33 < 0 || $t33 + 4 > $__astroCompiler_N) __oob($t33);
$t34 = (unpack('V', $__astroCompiler_M, $t33)[1]); if ($t34 < 0 || $t34 + 4 > $__astroCompiler_N) __oob($t34);
$l3 = unpack('V', $__astroCompiler_M, $t34)[1];
$l3 = (($l3 > 1)) ? (($l3 + 4294967294) & 0xFFFFFFFF) : 9;
$t35 = ($l3 === 13);
if ($t35) { break 4; }
$t36 = ($l3 === 25);
if ($t36) { break 4; }
C11753::f11753(1204335, 40, 1205088);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11753::f11753(1204335, 40, 1205072);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C7511::f7511(($l6 + 8) & 0xFFFFFFFF, $l4);
$t37 = $l6 + 28; $t38 = 68719476735; if ($t37 < 0 || $t37 + 8 > $__astroCompiler_N) __oob($t37);
__st64($__astroCompiler_M, $t37, $t38);
$t39 = $l6 + 8; if ($t39 < 0 || $t39 + 8 > $__astroCompiler_N) __oob($t39);
$t40 = $l6 + 56; $t41 = unpack('P', $__astroCompiler_M, $t39)[1]; if ($t40 < 0 || $t40 + 8 > $__astroCompiler_N) __oob($t40);
__st64($__astroCompiler_M, $t40, $t41);
C7422::f7422(($l6 + 112) & 0xFFFFFFFF);
} while (false);
$t42 = $l4; if ($t42 < 0 || $t42 + 4 > $__astroCompiler_N) __oob($t42);
$l1 = unpack('V', $__astroCompiler_M, $t42)[1];
$t43 = $l1 + 12; if ($t43 < 0 || $t43 + 4 > $__astroCompiler_N) __oob($t43);
$l5 = unpack('V', $__astroCompiler_M, $t43)[1];
$t44 = $l6 + 20; if ($t44 < 0 || $t44 + 4 > $__astroCompiler_N) __oob($t44);
$t45 = (unpack('V', $__astroCompiler_M, $t44)[1]); if ($t45 < 0 || $t45 + 4 > $__astroCompiler_N) __oob($t45);
$l4 = unpack('V', $__astroCompiler_M, $t45)[1];
$t46 = $l1 + 20; if ($t46 < 0 || $t46 + 4 > $__astroCompiler_N) __oob($t46);
$l1 = unpack('V', $__astroCompiler_M, $t46)[1];
__copy($__astroCompiler_M, $l0, ($l6 + 28) & 0xFFFFFFFF, 36);
$t47 = $l0 + 40; $t48 = ($l1 - $l4) & 0xFFFFFFFF; if ($t47 < 0 || $t47 + 4 > $__astroCompiler_N) __oob($t47);
$__astroCompiler_M[$t47] = chr($t48 & 255); $__astroCompiler_M[$t47 + 1] = chr(($t48 >> 8) & 255); $__astroCompiler_M[$t47 + 2] = chr(($t48 >> 16) & 255); $__astroCompiler_M[$t47 + 3] = chr(($t48 >> 24) & 255);
$t49 = $l0 + 36; $t50 = ($l5 + $l4) & 0xFFFFFFFF; if ($t49 < 0 || $t49 + 4 > $__astroCompiler_N) __oob($t49);
$__astroCompiler_M[$t49] = chr($t50 & 255); $__astroCompiler_M[$t49 + 1] = chr(($t50 >> 8) & 255); $__astroCompiler_M[$t49 + 2] = chr(($t50 >> 16) & 255); $__astroCompiler_M[$t49 + 3] = chr(($t50 >> 24) & 255);
break 2;
} while (false);
C7422::f7422(($l6 + 112) & 0xFFFFFFFF);
$t51 = $l4; if ($t51 < 0 || $t51 + 4 > $__astroCompiler_N) __oob($t51);
$t52 = (unpack('V', $__astroCompiler_M, $t51)[1]) + 12; if ($t52 < 0 || $t52 + 4 > $__astroCompiler_N) __oob($t52);
$l3 = unpack('V', $__astroCompiler_M, $t52)[1];
$t53 = $l1; if ($t53 < 0 || $t53 + 4 > $__astroCompiler_N) __oob($t53);
$l4 = unpack('V', $__astroCompiler_M, $t53)[1];
__copy($__astroCompiler_M, $l0, ($l6 + 76) & 0xFFFFFFFF, 36);
$t54 = $l0 + 40; $t55 = ($l5 - $l4) & 0xFFFFFFFF; if ($t54 < 0 || $t54 + 4 > $__astroCompiler_N) __oob($t54);
$__astroCompiler_M[$t54] = chr($t55 & 255); $__astroCompiler_M[$t54 + 1] = chr(($t55 >> 8) & 255); $__astroCompiler_M[$t54 + 2] = chr(($t55 >> 16) & 255); $__astroCompiler_M[$t54 + 3] = chr(($t55 >> 24) & 255);
$t56 = $l0 + 36; $t57 = ($l3 + $l4) & 0xFFFFFFFF; if ($t56 < 0 || $t56 + 4 > $__astroCompiler_N) __oob($t56);
$__astroCompiler_M[$t56] = chr($t57 & 255); $__astroCompiler_M[$t56 + 1] = chr(($t57 >> 8) & 255); $__astroCompiler_M[$t56 + 2] = chr(($t57 >> 16) & 255); $__astroCompiler_M[$t56 + 3] = chr(($t57 >> 24) & 255);
} while (false);
$__astroCompiler_G0 = ($l6 + 144) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
