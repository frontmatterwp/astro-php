<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C5597 {
public static function f5597($l0, $l1) {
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
$l2 = ($__astroCompiler_G0 - 96) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
do {
do {
do {
do {
do {
do {
do {
$t0 = $l0 + 8; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$t1 = ((ord($__astroCompiler_M[$t0])) + 4294967261) & 0xFFFFFFFF;
if ($t1 === 0) { break 2; } elseif ($t1 === 1) { break 1; } else { break 6; }
} while (false);
$t2 = $l0 + 12; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l0 = unpack('V', $__astroCompiler_M, $t2)[1];
$t3 = $l0 + 4; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$l3 = unpack('V', $__astroCompiler_M, $t3)[1];
$t4 = $l0; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$l4 = unpack('V', $__astroCompiler_M, $t4)[1];
$l5 = 0;
$l6 = 33;
$t5 = $l0 + 20; if ($t5 < 0 || $t5 + 1 > $__astroCompiler_N) __oob($t5);
$t6 = ((ord($__astroCompiler_M[$t5])) !== 1);
if ($t6) { break 2; }
break 3;
} while (false);
$t7 = $l0 + 12; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$l0 = unpack('V', $__astroCompiler_M, $t7)[1];
$t8 = $l0 + 4; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$l3 = unpack('V', $__astroCompiler_M, $t8)[1];
$t9 = $l0; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$l4 = unpack('V', $__astroCompiler_M, $t9)[1];
$l5 = 1;
$l6 = 63;
$t10 = $l0 + 20; if ($t10 < 0 || $t10 + 1 > $__astroCompiler_N) __oob($t10);
$t11 = ord($__astroCompiler_M[$t10]);
if ($t11) { break 2; }
} while (false);
$l7 = 1;
C7105::f7105(($l2 + 16) & 0xFFFFFFFF, $l4, $l3, 1);
$t12 = $l2 + 20; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
$l8 = unpack('V', $__astroCompiler_M, $t12)[1];
$t13 = $l2 + 16; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
$l0 = unpack('V', $__astroCompiler_M, $t13)[1];
break 2;
} while (false);
C7108::f7108(($l2 + 8) & 0xFFFFFFFF, $l4, $l3, 1);
$l7 = 0;
$t14 = $l2 + 12; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
$l8 = unpack('V', $__astroCompiler_M, $t14)[1];
$t15 = $l2 + 8; if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
$l0 = unpack('V', $__astroCompiler_M, $t15)[1];
} while (false);
$t16 = $l1 + 76; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
$l9 = unpack('V', $__astroCompiler_M, $t16)[1];
$t17 = $l1 + 72; if ($t17 < 0 || $t17 + 4 > $__astroCompiler_N) __oob($t17);
$l10 = unpack('V', $__astroCompiler_M, $t17)[1];
$t18 = ($l8 < $l0);
if ($t18) { break 2; }
$t19 = ($l8 > $l9);
if ($t19) { break 2; }
do {
$t20 = ($l0 === $l9);
if ($t20) { break 1; }
do {
$t21 = ($l0 === 0);
if ($t21) { break 1; }
$t22 = (($l10 + $l0) & 0xFFFFFFFF); if ($t22 < 0 || $t22 + 1 > $__astroCompiler_N) __oob($t22);
$t23 = (__s32((__s8_32(ord($__astroCompiler_M[$t22])))) <= __s32(4294967231));
if ($t23) { break 4; }
} while (false);
$t24 = ($l8 === $l9);
if ($t24) { break 1; }
$t25 = (($l10 + $l8) & 0xFFFFFFFF); if ($t25 < 0 || $t25 + 1 > $__astroCompiler_N) __oob($t25);
$t26 = (__s32((__s8_32(ord($__astroCompiler_M[$t25])))) <= __s32(4294967231));
if ($t26) { break 3; }
} while (false);
$l8 = ($l8 - $l0) & 0xFFFFFFFF;
$t27 = $l2 + 32; $t28 = $l8; if ($t27 < 0 || $t27 + 4 > $__astroCompiler_N) __oob($t27);
$__astroCompiler_M[$t27] = chr($t28 & 255); $__astroCompiler_M[$t27 + 1] = chr(($t28 >> 8) & 255); $__astroCompiler_M[$t27 + 2] = chr(($t28 >> 16) & 255); $__astroCompiler_M[$t27 + 3] = chr(($t28 >> 24) & 255);
$l0 = ($l10 + $l0) & 0xFFFFFFFF;
$t29 = $l2 + 28; $t30 = $l0; if ($t29 < 0 || $t29 + 4 > $__astroCompiler_N) __oob($t29);
$__astroCompiler_M[$t29] = chr($t30 & 255); $__astroCompiler_M[$t29 + 1] = chr(($t30 >> 8) & 255); $__astroCompiler_M[$t29 + 2] = chr(($t30 >> 16) & 255); $__astroCompiler_M[$t29 + 3] = chr(($t30 >> 24) & 255);
do {
do {
$t31 = ($l5 === 0);
if ($t31) { break 1; }
$t32 = $l2 + 84; $t33 = 10; if ($t32 < 0 || $t32 + 4 > $__astroCompiler_N) __oob($t32);
$__astroCompiler_M[$t32] = chr($t33 & 255); $__astroCompiler_M[$t32 + 1] = chr(($t33 >> 8) & 255); $__astroCompiler_M[$t32 + 2] = chr(($t33 >> 16) & 255); $__astroCompiler_M[$t32 + 3] = chr(($t33 >> 24) & 255);
$t34 = $l2 + 80; $t35 = ($l2 + 28) & 0xFFFFFFFF; if ($t34 < 0 || $t34 + 4 > $__astroCompiler_N) __oob($t34);
$__astroCompiler_M[$t34] = chr($t35 & 255); $__astroCompiler_M[$t34 + 1] = chr(($t35 >> 8) & 255); $__astroCompiler_M[$t34 + 2] = chr(($t35 >> 16) & 255); $__astroCompiler_M[$t34 + 3] = chr(($t35 >> 24) & 255);
C5646::f5646(($l2 + 36) & 0xFFFFFFFF, 1075210, ($l2 + 80) & 0xFFFFFFFF);
break 2;
} while (false);
$t36 = $l2 + 44; $t37 = $l8; if ($t36 < 0 || $t36 + 4 > $__astroCompiler_N) __oob($t36);
$__astroCompiler_M[$t36] = chr($t37 & 255); $__astroCompiler_M[$t36 + 1] = chr(($t37 >> 8) & 255); $__astroCompiler_M[$t36 + 2] = chr(($t37 >> 16) & 255); $__astroCompiler_M[$t36 + 3] = chr(($t37 >> 24) & 255);
$t38 = $l2 + 40; $t39 = $l0; if ($t38 < 0 || $t38 + 4 > $__astroCompiler_N) __oob($t38);
$__astroCompiler_M[$t38] = chr($t39 & 255); $__astroCompiler_M[$t38 + 1] = chr(($t39 >> 8) & 255); $__astroCompiler_M[$t38 + 2] = chr(($t39 >> 16) & 255); $__astroCompiler_M[$t38 + 3] = chr(($t39 >> 24) & 255);
$t40 = $l2 + 36; $t41 = 4294967295; if ($t40 < 0 || $t40 + 4 > $__astroCompiler_N) __oob($t40);
$__astroCompiler_M[$t40] = chr($t41 & 255); $__astroCompiler_M[$t40 + 1] = chr(($t41 >> 8) & 255); $__astroCompiler_M[$t40 + 2] = chr(($t41 >> 16) & 255); $__astroCompiler_M[$t40 + 3] = chr(($t41 >> 24) & 255);
} while (false);
C3367::f3367($l2, ($l2 + 36) & 0xFFFFFFFF);
$t42 = $l2; if ($t42 < 0 || $t42 + 8 > $__astroCompiler_N) __oob($t42);
$t43 = $l2 + 52; $t44 = unpack('P', $__astroCompiler_M, $t42)[1]; if ($t43 < 0 || $t43 + 8 > $__astroCompiler_N) __oob($t43);
__st64($__astroCompiler_M, $t43, $t44);
$t45 = $l2 + 48; $t46 = $l6; if ($t45 < 0 || $t45 + 4 > $__astroCompiler_N) __oob($t45);
$__astroCompiler_M[$t45] = chr($t46 & 255); $__astroCompiler_M[$t45 + 1] = chr(($t46 >> 8) & 255); $__astroCompiler_M[$t45 + 2] = chr(($t46 >> 16) & 255); $__astroCompiler_M[$t45 + 3] = chr(($t46 >> 24) & 255);
$t47 = $l2 + 64; $t48 = ($l7) ? 5 : 3; if ($t47 < 0 || $t47 + 4 > $__astroCompiler_N) __oob($t47);
$__astroCompiler_M[$t47] = chr($t48 & 255); $__astroCompiler_M[$t47 + 1] = chr(($t48 >> 8) & 255); $__astroCompiler_M[$t47 + 2] = chr(($t48 >> 16) & 255); $__astroCompiler_M[$t47 + 3] = chr(($t48 >> 24) & 255);
$t49 = $l2 + 60; $t50 = ($l7) ? 1151180 : 1151172; if ($t49 < 0 || $t49 + 4 > $__astroCompiler_N) __oob($t49);
$__astroCompiler_M[$t49] = chr($t50 & 255); $__astroCompiler_M[$t49 + 1] = chr(($t50 >> 8) & 255); $__astroCompiler_M[$t49 + 2] = chr(($t50 >> 16) & 255); $__astroCompiler_M[$t49 + 3] = chr(($t50 >> 24) & 255);
$t51 = $l2 + 92; $t52 = 10; if ($t51 < 0 || $t51 + 4 > $__astroCompiler_N) __oob($t51);
$__astroCompiler_M[$t51] = chr($t52 & 255); $__astroCompiler_M[$t51 + 1] = chr(($t52 >> 8) & 255); $__astroCompiler_M[$t51 + 2] = chr(($t52 >> 16) & 255); $__astroCompiler_M[$t51 + 3] = chr(($t52 >> 24) & 255);
$t53 = $l2 + 84; $t54 = 105; if ($t53 < 0 || $t53 + 4 > $__astroCompiler_N) __oob($t53);
$__astroCompiler_M[$t53] = chr($t54 & 255); $__astroCompiler_M[$t53 + 1] = chr(($t54 >> 8) & 255); $__astroCompiler_M[$t53 + 2] = chr(($t54 >> 16) & 255); $__astroCompiler_M[$t53 + 3] = chr(($t54 >> 24) & 255);
$t55 = $l2 + 88; $t56 = ($l2 + 60) & 0xFFFFFFFF; if ($t55 < 0 || $t55 + 4 > $__astroCompiler_N) __oob($t55);
$__astroCompiler_M[$t55] = chr($t56 & 255); $__astroCompiler_M[$t55 + 1] = chr(($t56 >> 8) & 255); $__astroCompiler_M[$t55 + 2] = chr(($t56 >> 16) & 255); $__astroCompiler_M[$t55 + 3] = chr(($t56 >> 24) & 255);
$t57 = $l2 + 80; $t58 = ($l2 + 48) & 0xFFFFFFFF; if ($t57 < 0 || $t57 + 4 > $__astroCompiler_N) __oob($t57);
$__astroCompiler_M[$t57] = chr($t58 & 255); $__astroCompiler_M[$t57 + 1] = chr(($t58 >> 8) & 255); $__astroCompiler_M[$t57 + 2] = chr(($t58 >> 16) & 255); $__astroCompiler_M[$t57 + 3] = chr(($t58 >> 24) & 255);
C5646::f5646(($l2 + 68) & 0xFFFFFFFF, 1076229, ($l2 + 80) & 0xFFFFFFFF);
$t59 = C5395::f5395(($l7) ? 1151175 : 1151167, 5, ($l2 + 68) & 0xFFFFFFFF);
$t60 = C6877::f6877($t59, $l4, $l3);
$l0 = $t60;
$t61 = $l2 + 72; $t62 = 10; if ($t61 < 0 || $t61 + 4 > $__astroCompiler_N) __oob($t61);
$__astroCompiler_M[$t61] = chr($t62 & 255); $__astroCompiler_M[$t61 + 1] = chr(($t62 >> 8) & 255); $__astroCompiler_M[$t61 + 2] = chr(($t62 >> 16) & 255); $__astroCompiler_M[$t61 + 3] = chr(($t62 >> 24) & 255);
$t63 = $l2 + 68; $t64 = ($l2 + 52) & 0xFFFFFFFF; if ($t63 < 0 || $t63 + 4 > $__astroCompiler_N) __oob($t63);
$__astroCompiler_M[$t63] = chr($t64 & 255); $__astroCompiler_M[$t63 + 1] = chr(($t64 >> 8) & 255); $__astroCompiler_M[$t63 + 2] = chr(($t64 >> 16) & 255); $__astroCompiler_M[$t63 + 3] = chr(($t64 >> 24) & 255);
C5646::f5646(($l2 + 80) & 0xFFFFFFFF, 1075738, ($l2 + 68) & 0xFFFFFFFF);
$t65 = C7058::f7058($l0, ($l2 + 80) & 0xFFFFFFFF);
C5648::f5648($l1, $t65);
C5387::f5387(($l2 + 36) & 0xFFFFFFFF);
} while (false);
$__astroCompiler_G0 = ($l2 + 96) & 0xFFFFFFFF;
return;
} while (false);
C11805::f11805($l10, $l9, $l0, $l8, 1153652);
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
