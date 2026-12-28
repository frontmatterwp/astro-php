<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C10004 {
public static function f10004($l0, $l1, $l2, $l3, $l4) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l5 = ($__astroCompiler_G0 - 96) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l5;
$t0 = $l1 + 4; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$l6 = ord($__astroCompiler_M[$t0]);
$t1 = $l1 + 5; if ($t1 < 0 || $t1 + 1 > $__astroCompiler_N) __oob($t1);
$l7 = ord($__astroCompiler_M[$t1]);
$t2 = $l1 + 5; $t3 = 255; if ($t2 < 0 || $t2 + 1 > $__astroCompiler_N) __oob($t2);
$__astroCompiler_M[$t2] = chr($t3 & 255);
$l2 = $l6 | $l2;
$t4 = $l5 + 12; $t5 = $l2; if ($t4 < 0 || $t4 + 1 > $__astroCompiler_N) __oob($t4);
$__astroCompiler_M[$t4] = chr($t5 & 255);
$t6 = $l5 + 13; $t7 = $l7; if ($t6 < 0 || $t6 + 1 > $__astroCompiler_N) __oob($t6);
$__astroCompiler_M[$t6] = chr($t7 & 255);
$t8 = $l1; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$l1 = unpack('V', $__astroCompiler_M, $t8)[1];
$t9 = $l5 + 8; $t10 = $l1; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$__astroCompiler_M[$t9] = chr($t10 & 255); $__astroCompiler_M[$t9 + 1] = chr(($t10 >> 8) & 255); $__astroCompiler_M[$t9 + 2] = chr(($t10 >> 16) & 255); $__astroCompiler_M[$t9 + 3] = chr(($t10 >> 24) & 255);
C10005::f10005(($l5 + 60) & 0xFFFFFFFF, ($l5 + 8) & 0xFFFFFFFF);
$t11 = $l5 + 64; if ($t11 < 0 || $t11 + 8 > $__astroCompiler_N) __oob($t11);
$l10 = unpack('P', $__astroCompiler_M, $t11)[1];
do {
do {
$t12 = $l5 + 60; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
$l7 = unpack('V', $__astroCompiler_M, $t12)[1];
$t13 = ($l7 === 4294967294);
if ($t13) { break 1; }
$t14 = $l5 + 80; if ($t14 < 0 || $t14 + 8 > $__astroCompiler_N) __oob($t14);
$t15 = $l5 + 24; $t16 = unpack('P', $__astroCompiler_M, $t14)[1]; if ($t15 < 0 || $t15 + 8 > $__astroCompiler_N) __oob($t15);
__st64($__astroCompiler_M, $t15, $t16);
$t17 = $l5 + 72; if ($t17 < 0 || $t17 + 8 > $__astroCompiler_N) __oob($t17);
$t18 = $l5 + 16; $t19 = unpack('P', $__astroCompiler_M, $t17)[1]; if ($t18 < 0 || $t18 + 8 > $__astroCompiler_N) __oob($t18);
__st64($__astroCompiler_M, $t18, $t19);
$l11 = __shru64($l10, 32);
$t20 = $l5 + 88; if ($t20 < 0 || $t20 + 4 > $__astroCompiler_N) __oob($t20);
$l8 = unpack('V', $__astroCompiler_M, $t20)[1];
$t21 = $l5 + 92; if ($t21 < 0 || $t21 + 4 > $__astroCompiler_N) __oob($t21);
$l9 = unpack('V', $__astroCompiler_M, $t21)[1];
$l6 = ($l10 & 0xFFFFFFFF);
break 2;
} while (false);
C9721::f9721(($l5 + 60) & 0xFFFFFFFF, ($l5 + 8) & 0xFFFFFFFF);
$l7 = 4294967295;
do {
$t22 = $l5 + 60; if ($t22 < 0 || $t22 + 4 > $__astroCompiler_N) __oob($t22);
$l6 = unpack('V', $__astroCompiler_M, $t22)[1];
$t23 = ($l6 === 4294967295);
if ($t23) { break 1; }
$t24 = $l5 + 68; if ($t24 < 0 || $t24 + 8 > $__astroCompiler_N) __oob($t24);
$t25 = $l5 + 16; $t26 = unpack('P', $__astroCompiler_M, $t24)[1]; if ($t25 < 0 || $t25 + 8 > $__astroCompiler_N) __oob($t25);
__st64($__astroCompiler_M, $t25, $t26);
$t27 = $l5 + 76; if ($t27 < 0 || $t27 + 8 > $__astroCompiler_N) __oob($t27);
$t28 = $l5 + 24; $t29 = unpack('P', $__astroCompiler_M, $t27)[1]; if ($t28 < 0 || $t28 + 8 > $__astroCompiler_N) __oob($t28);
__st64($__astroCompiler_M, $t28, $t29);
$t30 = $l5 + 64; if ($t30 < 0 || $t30 + 4 > $__astroCompiler_N) __oob($t30);
$l11 = unpack('V', $__astroCompiler_M, $t30)[1];
$t31 = $l5 + 84; if ($t31 < 0 || $t31 + 4 > $__astroCompiler_N) __oob($t31);
$l8 = unpack('V', $__astroCompiler_M, $t31)[1];
$t32 = $l5 + 88; if ($t32 < 0 || $t32 + 4 > $__astroCompiler_N) __oob($t32);
$l9 = unpack('V', $__astroCompiler_M, $t32)[1];
break 2;
} while (false);
$l11 = __shru64($l10, 32);
$l6 = ($l10 & 0xFFFFFFFF);
$l7 = 4294967294;
} while (false);
$l10 = ($l11 << (32 & 63)) | $l6;
do {
do {
do {
$t33 = ($l7 === 4294967294);
if ($t33) { break 1; }
$t34 = $l3;
if ($t34) { break 2; }
} while (false);
do {
$t35 = $l5 + 13; if ($t35 < 0 || $t35 + 1 > $__astroCompiler_N) __oob($t35);
$l6 = ord($__astroCompiler_M[$t35]);
$t36 = ($l6 === 255);
if ($t36) { break 1; }
$t37 = $l5 + 8; if ($t37 < 0 || $t37 + 4 > $__astroCompiler_N) __oob($t37);
C11463::f11463($l6, unpack('V', $__astroCompiler_M, $t37)[1]);
} while (false);
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
C9733::f9733($l5, $l1);
$t38 = $l5 + 1; if ($t38 < 0 || $t38 + 1 > $__astroCompiler_N) __oob($t38);
$t39 = $l5; if ($t39 < 0 || $t39 + 1 > $__astroCompiler_N) __oob($t39);
$t40 = ((ord($__astroCompiler_M[$t39])) ? (ord($__astroCompiler_M[$t38])) : 0) + 1214912; if ($t40 < 0 || $t40 + 1 > $__astroCompiler_N) __oob($t40);
$t41 = $l2 & (ord($__astroCompiler_M[$t40]));
if ($t41) { break 2; }
C11464::f11464(($l5 + 36) & 0xFFFFFFFF, $l1);
$t42 = $l5 + 36; if ($t42 < 0 || $t42 + 4 > $__astroCompiler_N) __oob($t42);
$t43 = ((unpack('V', $__astroCompiler_M, $t42)[1]) === 4294967295);
if ($t43) { break 2; }
do {
$t44 = C9900::f9900(($l5 + 36) & 0xFFFFFFFF);
$l6 = $t44;
$t45 = (($l6 & 255) === 255);
if ($t45) { break 1; }
C11463::f11463($l6, $l1);
} while (false);
C9006::f9006(($l5 + 36) & 0xFFFFFFFF);
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t46 = $l0 + 4; $t47 = $l10; if ($t46 < 0 || $t46 + 8 > $__astroCompiler_N) __oob($t46);
__st64($__astroCompiler_M, $t46, $t47);
$t48 = $l0; $t49 = $l7; if ($t48 < 0 || $t48 + 4 > $__astroCompiler_N) __oob($t48);
$__astroCompiler_M[$t48] = chr($t49 & 255); $__astroCompiler_M[$t48 + 1] = chr(($t49 >> 8) & 255); $__astroCompiler_M[$t48 + 2] = chr(($t49 >> 16) & 255); $__astroCompiler_M[$t48 + 3] = chr(($t49 >> 24) & 255);
$t50 = $l5 + 16; if ($t50 < 0 || $t50 + 8 > $__astroCompiler_N) __oob($t50);
$t51 = $l0 + 12; $t52 = unpack('P', $__astroCompiler_M, $t50)[1]; if ($t51 < 0 || $t51 + 8 > $__astroCompiler_N) __oob($t51);
__st64($__astroCompiler_M, $t51, $t52);
$t53 = $l5 + 24; if ($t53 < 0 || $t53 + 8 > $__astroCompiler_N) __oob($t53);
$t54 = $l0 + 20; $t55 = unpack('P', $__astroCompiler_M, $t53)[1]; if ($t54 < 0 || $t54 + 8 > $__astroCompiler_N) __oob($t54);
__st64($__astroCompiler_M, $t54, $t55);
break 2;
} while (false);
$t56 = $l0 + 4; $t57 = $l10; if ($t56 < 0 || $t56 + 8 > $__astroCompiler_N) __oob($t56);
__st64($__astroCompiler_M, $t56, $t57);
$t58 = $l0; $t59 = $l7; if ($t58 < 0 || $t58 + 4 > $__astroCompiler_N) __oob($t58);
$__astroCompiler_M[$t58] = chr($t59 & 255); $__astroCompiler_M[$t58 + 1] = chr(($t59 >> 8) & 255); $__astroCompiler_M[$t58 + 2] = chr(($t59 >> 16) & 255); $__astroCompiler_M[$t58 + 3] = chr(($t59 >> 24) & 255);
$t60 = $l5 + 16; if ($t60 < 0 || $t60 + 8 > $__astroCompiler_N) __oob($t60);
$t61 = $l0 + 12; $t62 = unpack('P', $__astroCompiler_M, $t60)[1]; if ($t61 < 0 || $t61 + 8 > $__astroCompiler_N) __oob($t61);
__st64($__astroCompiler_M, $t61, $t62);
$t63 = $l5 + 24; if ($t63 < 0 || $t63 + 8 > $__astroCompiler_N) __oob($t63);
$t64 = $l0 + 20; $t65 = unpack('P', $__astroCompiler_M, $t63)[1]; if ($t64 < 0 || $t64 + 8 > $__astroCompiler_N) __oob($t64);
__st64($__astroCompiler_M, $t64, $t65);
} while (false);
$t66 = $l0 + 32; $t67 = $l9; if ($t66 < 0 || $t66 + 4 > $__astroCompiler_N) __oob($t66);
$__astroCompiler_M[$t66] = chr($t67 & 255); $__astroCompiler_M[$t66 + 1] = chr(($t67 >> 8) & 255); $__astroCompiler_M[$t66 + 2] = chr(($t67 >> 16) & 255); $__astroCompiler_M[$t66 + 3] = chr(($t67 >> 24) & 255);
$t68 = $l0 + 28; $t69 = $l8; if ($t68 < 0 || $t68 + 4 > $__astroCompiler_N) __oob($t68);
$__astroCompiler_M[$t68] = chr($t69 & 255); $__astroCompiler_M[$t68 + 1] = chr(($t69 >> 8) & 255); $__astroCompiler_M[$t68 + 2] = chr(($t69 >> 16) & 255); $__astroCompiler_M[$t68 + 3] = chr(($t69 >> 24) & 255);
$__astroCompiler_G0 = ($l5 + 96) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
