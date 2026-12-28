<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C9698 {
public static function f9698($l0, $l1, $l2, $l3, $l4, $l5) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l6 = 0;
$l6 = ($__astroCompiler_G0 - 512) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l6;
$t0 = $l6 + 24; $t1 = $l5; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$__astroCompiler_M[$t0] = chr($t1 & 255); $__astroCompiler_M[$t0 + 1] = chr(($t1 >> 8) & 255); $__astroCompiler_M[$t0 + 2] = chr(($t1 >> 16) & 255); $__astroCompiler_M[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = $l6 + 20; $t3 = $l1; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$__astroCompiler_M[$t2] = chr($t3 & 255); $__astroCompiler_M[$t2 + 1] = chr(($t3 >> 8) & 255); $__astroCompiler_M[$t2 + 2] = chr(($t3 >> 16) & 255); $__astroCompiler_M[$t2 + 3] = chr(($t3 >> 24) & 255);
$t4 = $l6 + 240; $t5 = $l3; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$__astroCompiler_M[$t4] = chr($t5 & 255); $__astroCompiler_M[$t4 + 1] = chr(($t5 >> 8) & 255); $__astroCompiler_M[$t4 + 2] = chr(($t5 >> 16) & 255); $__astroCompiler_M[$t4 + 3] = chr(($t5 >> 24) & 255);
$t6 = $l6 + 236; $t7 = $l2; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$__astroCompiler_M[$t6] = chr($t7 & 255); $__astroCompiler_M[$t6 + 1] = chr(($t7 >> 8) & 255); $__astroCompiler_M[$t6 + 2] = chr(($t7 >> 16) & 255); $__astroCompiler_M[$t6 + 3] = chr(($t7 >> 24) & 255);
$t8 = $l6 + 232; $t9 = ($l6 + 24) & 0xFFFFFFFF; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$__astroCompiler_M[$t8] = chr($t9 & 255); $__astroCompiler_M[$t8 + 1] = chr(($t9 >> 8) & 255); $__astroCompiler_M[$t8 + 2] = chr(($t9 >> 16) & 255); $__astroCompiler_M[$t8 + 3] = chr(($t9 >> 24) & 255);
C9699::f9699(($l6 + 376) & 0xFFFFFFFF, $l4, 6, 0, ($l6 + 232) & 0xFFFFFFFF);
do {
do {
do {
do {
do {
do {
do {
$t10 = $l6 + 376; if ($t10 < 0 || $t10 + 2 > $__astroCompiler_N) __oob($t10);
$t11 = (((ord($__astroCompiler_M[$t10]) | (ord($__astroCompiler_M[$t10 + 1]) << 8))) !== 65534);
if ($t11) { break 1; }
$t12 = $l4; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
$t13 = (unpack('V', $__astroCompiler_M, $t12)[1]) + 20; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
$l5 = unpack('V', $__astroCompiler_M, $t13)[1];
C11460::f11460(($l6 + 232) & 0xFFFFFFFF, $l4);
$t14 = $l6 + 232; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
$t15 = ((unpack('V', $__astroCompiler_M, $t14)[1]) === 4294967295);
if ($t15) { break 2; }
break 6;
} while (false);
__copy($__astroCompiler_M, ($l6 + 28) & 0xFFFFFFFF, ($l6 + 376) & 0xFFFFFFFF, 136);
C11460::f11460(($l6 + 200) & 0xFFFFFFFF, $l4);
$t16 = $l6 + 200; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
$t17 = ((unpack('V', $__astroCompiler_M, $t16)[1]) !== 4294967295);
if ($t17) { break 3; }
$t18 = $l6 + 204; if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
$t19 = (unpack('V', $__astroCompiler_M, $t18)[1]); if ($t19 < 0 || $t19 + 4 > $__astroCompiler_N) __oob($t19);
$l5 = unpack('V', $__astroCompiler_M, $t19)[1];
$l5 = (($l5 > 1)) ? (($l5 + 4294967294) & 0xFFFFFFFF) : 9;
$t20 = ($l5 === 13);
if ($t20) { break 3; }
$t21 = ($l5 !== 25);
if ($t21) { break 2; }
$t22 = $l6 + 368; $t23 = ($l6 + 24) & 0xFFFFFFFF; if ($t22 < 0 || $t22 + 4 > $__astroCompiler_N) __oob($t22);
$__astroCompiler_M[$t22] = chr($t23 & 255); $__astroCompiler_M[$t22 + 1] = chr(($t23 >> 8) & 255); $__astroCompiler_M[$t22 + 2] = chr(($t23 >> 16) & 255); $__astroCompiler_M[$t22 + 3] = chr(($t23 >> 24) & 255);
__copy($__astroCompiler_M, ($l6 + 232) & 0xFFFFFFFF, ($l6 + 376) & 0xFFFFFFFF, 136);
$t24 = $l6 + 372; $t25 = ($l6 + 20) & 0xFFFFFFFF; if ($t24 < 0 || $t24 + 4 > $__astroCompiler_N) __oob($t24);
$__astroCompiler_M[$t24] = chr($t25 & 255); $__astroCompiler_M[$t24 + 1] = chr(($t25 >> 8) & 255); $__astroCompiler_M[$t24 + 2] = chr(($t25 >> 16) & 255); $__astroCompiler_M[$t24 + 3] = chr(($t25 >> 24) & 255);
C9700::f9700(($l6 + 164) & 0xFFFFFFFF, $l4, ($l6 + 232) & 0xFFFFFFFF);
$t26 = $l6 + 164; if ($t26 < 0 || $t26 + 4 > $__astroCompiler_N) __oob($t26);
$l5 = unpack('V', $__astroCompiler_M, $t26)[1];
break 4;
} while (false);
$t27 = $l6 + 236; if ($t27 < 0 || $t27 + 4 > $__astroCompiler_N) __oob($t27);
$t28 = (unpack('V', $__astroCompiler_M, $t27)[1]); if ($t28 < 0 || $t28 + 4 > $__astroCompiler_N) __oob($t28);
$l3 = unpack('V', $__astroCompiler_M, $t28)[1];
$l3 = (($l3 > 1)) ? (($l3 + 4294967294) & 0xFFFFFFFF) : 9;
$t29 = ($l3 === 13);
if ($t29) { break 4; }
$t30 = ($l3 === 25);
if ($t30) { break 4; }
C11753::f11753(1204335, 40, 1205088);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11753::f11753(1204335, 40, 1205072);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l5 = 4294967294;
do {
$t31 = $l6 + 24; if ($t31 < 0 || $t31 + 4 > $__astroCompiler_N) __oob($t31);
$t32 = C9701::f9701(unpack('V', $__astroCompiler_M, $t31)[1], ($l6 + 28) & 0xFFFFFFFF, $l1);
$t33 = ($t32 === 0);
if ($t33) { break 1; }
C7511::f7511(($l6 + 8) & 0xFFFFFFFF, $l4);
$t34 = $l6 + 168; $t35 = 15; if ($t34 < 0 || $t34 + 4 > $__astroCompiler_N) __oob($t34);
$__astroCompiler_M[$t34] = chr($t35 & 255); $__astroCompiler_M[$t34 + 1] = chr(($t35 >> 8) & 255); $__astroCompiler_M[$t34 + 2] = chr(($t35 >> 16) & 255); $__astroCompiler_M[$t34 + 3] = chr(($t35 >> 24) & 255);
$t36 = $l6 + 8; if ($t36 < 0 || $t36 + 8 > $__astroCompiler_N) __oob($t36);
$t37 = $l6 + 192; $t38 = unpack('P', $__astroCompiler_M, $t36)[1]; if ($t37 < 0 || $t37 + 8 > $__astroCompiler_N) __oob($t37);
__st64($__astroCompiler_M, $t37, $t38);
$l5 = 4294967295;
} while (false);
$t39 = $l6 + 164; $t40 = $l5; if ($t39 < 0 || $t39 + 4 > $__astroCompiler_N) __oob($t39);
$__astroCompiler_M[$t39] = chr($t40 & 255); $__astroCompiler_M[$t39 + 1] = chr(($t40 >> 8) & 255); $__astroCompiler_M[$t39 + 2] = chr(($t40 >> 16) & 255); $__astroCompiler_M[$t39 + 3] = chr(($t40 >> 24) & 255);
} while (false);
C7422::f7422(($l6 + 200) & 0xFFFFFFFF);
do {
$t41 = ($l5 === 4294967294);
if ($t41) { break 1; }
$t42 = $l4; if ($t42 < 0 || $t42 + 4 > $__astroCompiler_N) __oob($t42);
$l1 = unpack('V', $__astroCompiler_M, $t42)[1];
$t43 = $l1 + 12; if ($t43 < 0 || $t43 + 4 > $__astroCompiler_N) __oob($t43);
$l5 = unpack('V', $__astroCompiler_M, $t43)[1];
$t44 = $l6 + 20; if ($t44 < 0 || $t44 + 4 > $__astroCompiler_N) __oob($t44);
$t45 = (unpack('V', $__astroCompiler_M, $t44)[1]); if ($t45 < 0 || $t45 + 4 > $__astroCompiler_N) __oob($t45);
$l4 = unpack('V', $__astroCompiler_M, $t45)[1];
$t46 = $l1 + 20; if ($t46 < 0 || $t46 + 4 > $__astroCompiler_N) __oob($t46);
$l1 = unpack('V', $__astroCompiler_M, $t46)[1];
__copy($__astroCompiler_M, $l0, ($l6 + 164) & 0xFFFFFFFF, 36);
$t47 = $l0 + 40; $t48 = ($l1 - $l4) & 0xFFFFFFFF; if ($t47 < 0 || $t47 + 4 > $__astroCompiler_N) __oob($t47);
$__astroCompiler_M[$t47] = chr($t48 & 255); $__astroCompiler_M[$t47 + 1] = chr(($t48 >> 8) & 255); $__astroCompiler_M[$t47 + 2] = chr(($t48 >> 16) & 255); $__astroCompiler_M[$t47 + 3] = chr(($t48 >> 24) & 255);
$t49 = $l0 + 36; $t50 = ($l5 + $l4) & 0xFFFFFFFF; if ($t49 < 0 || $t49 + 4 > $__astroCompiler_N) __oob($t49);
$__astroCompiler_M[$t49] = chr($t50 & 255); $__astroCompiler_M[$t49 + 1] = chr(($t50 >> 8) & 255); $__astroCompiler_M[$t49 + 2] = chr(($t50 >> 16) & 255); $__astroCompiler_M[$t49 + 3] = chr(($t50 >> 24) & 255);
break 3;
} while (false);
$t51 = $l0; $t52 = 4294967294; if ($t51 < 0 || $t51 + 4 > $__astroCompiler_N) __oob($t51);
$__astroCompiler_M[$t51] = chr($t52 & 255); $__astroCompiler_M[$t51 + 1] = chr(($t52 >> 8) & 255); $__astroCompiler_M[$t51 + 2] = chr(($t52 >> 16) & 255); $__astroCompiler_M[$t51 + 3] = chr(($t52 >> 24) & 255);
break 2;
} while (false);
C7422::f7422(($l6 + 232) & 0xFFFFFFFF);
$t53 = $l4; if ($t53 < 0 || $t53 + 4 > $__astroCompiler_N) __oob($t53);
$t54 = (unpack('V', $__astroCompiler_M, $t53)[1]) + 12; if ($t54 < 0 || $t54 + 4 > $__astroCompiler_N) __oob($t54);
$l3 = unpack('V', $__astroCompiler_M, $t54)[1];
$t55 = $l1; if ($t55 < 0 || $t55 + 4 > $__astroCompiler_N) __oob($t55);
$l4 = unpack('V', $__astroCompiler_M, $t55)[1];
__copy($__astroCompiler_M, $l0, ($l6 + 380) & 0xFFFFFFFF, 36);
$t56 = $l0 + 40; $t57 = ($l5 - $l4) & 0xFFFFFFFF; if ($t56 < 0 || $t56 + 4 > $__astroCompiler_N) __oob($t56);
$__astroCompiler_M[$t56] = chr($t57 & 255); $__astroCompiler_M[$t56 + 1] = chr(($t57 >> 8) & 255); $__astroCompiler_M[$t56 + 2] = chr(($t57 >> 16) & 255); $__astroCompiler_M[$t56 + 3] = chr(($t57 >> 24) & 255);
$t58 = $l0 + 36; $t59 = ($l3 + $l4) & 0xFFFFFFFF; if ($t58 < 0 || $t58 + 4 > $__astroCompiler_N) __oob($t58);
$__astroCompiler_M[$t58] = chr($t59 & 255); $__astroCompiler_M[$t58 + 1] = chr(($t59 >> 8) & 255); $__astroCompiler_M[$t58 + 2] = chr(($t59 >> 16) & 255); $__astroCompiler_M[$t58 + 3] = chr(($t59 >> 24) & 255);
} while (false);
$__astroCompiler_G0 = ($l6 + 512) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
