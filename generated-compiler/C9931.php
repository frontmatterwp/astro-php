<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C9931 {
public static function f9931($l0, $l1, $l2, $l3, $l4) {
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
$l5 = ($__astroCompiler_G0 - 112) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l5;
$t0 = $l1 + 4; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$l6 = ord($__astroCompiler_M[$t0]);
$t1 = $l1 + 5; if ($t1 < 0 || $t1 + 1 > $__astroCompiler_N) __oob($t1);
$l7 = ord($__astroCompiler_M[$t1]);
$t2 = $l1 + 5; $t3 = 255; if ($t2 < 0 || $t2 + 1 > $__astroCompiler_N) __oob($t2);
$__astroCompiler_M[$t2] = chr($t3 & 255);
$l2 = $l6 | $l2;
$t4 = $l5 + 20; $t5 = $l2; if ($t4 < 0 || $t4 + 1 > $__astroCompiler_N) __oob($t4);
$__astroCompiler_M[$t4] = chr($t5 & 255);
$t6 = $l5 + 21; $t7 = $l7; if ($t6 < 0 || $t6 + 1 > $__astroCompiler_N) __oob($t6);
$__astroCompiler_M[$t6] = chr($t7 & 255);
$t8 = $l1; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$l1 = unpack('V', $__astroCompiler_M, $t8)[1];
$t9 = $l5 + 16; $t10 = $l1; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$__astroCompiler_M[$t9] = chr($t10 & 255); $__astroCompiler_M[$t9 + 1] = chr(($t10 >> 8) & 255); $__astroCompiler_M[$t9 + 2] = chr(($t10 >> 16) & 255); $__astroCompiler_M[$t9 + 3] = chr(($t10 >> 24) & 255);
C9887::f9887(($l5 + 76) & 0xFFFFFFFF, ($l5 + 16) & 0xFFFFFFFF);
$t11 = $l5 + 80; if ($t11 < 0 || $t11 + 8 > $__astroCompiler_N) __oob($t11);
$l10 = unpack('P', $__astroCompiler_M, $t11)[1];
do {
do {
$t12 = $l5 + 76; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
$l7 = unpack('V', $__astroCompiler_M, $t12)[1];
$t13 = ($l7 === 4294967294);
if ($t13) { break 1; }
$t14 = $l5 + 96; if ($t14 < 0 || $t14 + 8 > $__astroCompiler_N) __oob($t14);
$t15 = $l5 + 32; $t16 = unpack('P', $__astroCompiler_M, $t14)[1]; if ($t15 < 0 || $t15 + 8 > $__astroCompiler_N) __oob($t15);
__st64($__astroCompiler_M, $t15, $t16);
$t17 = $l5 + 88; if ($t17 < 0 || $t17 + 8 > $__astroCompiler_N) __oob($t17);
$t18 = $l5 + 24; $t19 = unpack('P', $__astroCompiler_M, $t17)[1]; if ($t18 < 0 || $t18 + 8 > $__astroCompiler_N) __oob($t18);
__st64($__astroCompiler_M, $t18, $t19);
$l11 = __shru64($l10, 32);
$t20 = $l5 + 104; if ($t20 < 0 || $t20 + 4 > $__astroCompiler_N) __oob($t20);
$l8 = unpack('V', $__astroCompiler_M, $t20)[1];
$t21 = $l5 + 108; if ($t21 < 0 || $t21 + 4 > $__astroCompiler_N) __oob($t21);
$l9 = unpack('V', $__astroCompiler_M, $t21)[1];
$l6 = ($l10 & 0xFFFFFFFF);
break 2;
} while (false);
$t22 = $l5 + 64; $t23 = $l10; if ($t22 < 0 || $t22 + 8 > $__astroCompiler_N) __oob($t22);
__st64($__astroCompiler_M, $t22, $t23);
C9721::f9721(($l5 + 76) & 0xFFFFFFFF, ($l5 + 16) & 0xFFFFFFFF);
$l7 = 4294967295;
do {
$t24 = $l5 + 76; if ($t24 < 0 || $t24 + 4 > $__astroCompiler_N) __oob($t24);
$l6 = unpack('V', $__astroCompiler_M, $t24)[1];
$t25 = ($l6 === 4294967295);
if ($t25) { break 1; }
$t26 = $l5 + 84; if ($t26 < 0 || $t26 + 8 > $__astroCompiler_N) __oob($t26);
$t27 = $l5 + 24; $t28 = unpack('P', $__astroCompiler_M, $t26)[1]; if ($t27 < 0 || $t27 + 8 > $__astroCompiler_N) __oob($t27);
__st64($__astroCompiler_M, $t27, $t28);
$t29 = $l5 + 92; if ($t29 < 0 || $t29 + 8 > $__astroCompiler_N) __oob($t29);
$t30 = $l5 + 32; $t31 = unpack('P', $__astroCompiler_M, $t29)[1]; if ($t30 < 0 || $t30 + 8 > $__astroCompiler_N) __oob($t30);
__st64($__astroCompiler_M, $t30, $t31);
$t32 = $l5 + 80; if ($t32 < 0 || $t32 + 4 > $__astroCompiler_N) __oob($t32);
$l11 = unpack('V', $__astroCompiler_M, $t32)[1];
$t33 = $l5 + 100; if ($t33 < 0 || $t33 + 4 > $__astroCompiler_N) __oob($t33);
$l8 = unpack('V', $__astroCompiler_M, $t33)[1];
$t34 = $l5 + 104; if ($t34 < 0 || $t34 + 4 > $__astroCompiler_N) __oob($t34);
$l9 = unpack('V', $__astroCompiler_M, $t34)[1];
C8980::f8980(($l5 + 64) & 0xFFFFFFFF);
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
$t35 = ($l7 === 4294967294);
if ($t35) { break 1; }
$t36 = $l3;
if ($t36) { break 2; }
} while (false);
do {
$t37 = $l5 + 21; if ($t37 < 0 || $t37 + 1 > $__astroCompiler_N) __oob($t37);
$l6 = ord($__astroCompiler_M[$t37]);
$t38 = ($l6 === 255);
if ($t38) { break 1; }
$t39 = $l5 + 16; if ($t39 < 0 || $t39 + 4 > $__astroCompiler_N) __oob($t39);
C11463::f11463($l6, unpack('V', $__astroCompiler_M, $t39)[1]);
} while (false);
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
C9733::f9733(($l5 + 8) & 0xFFFFFFFF, $l1);
$t40 = $l5 + 9; if ($t40 < 0 || $t40 + 1 > $__astroCompiler_N) __oob($t40);
$t41 = $l5 + 8; if ($t41 < 0 || $t41 + 1 > $__astroCompiler_N) __oob($t41);
$t42 = ((ord($__astroCompiler_M[$t41])) ? (ord($__astroCompiler_M[$t40])) : 0) + 1214912; if ($t42 < 0 || $t42 + 1 > $__astroCompiler_N) __oob($t42);
$t43 = $l2 & (ord($__astroCompiler_M[$t42]));
if ($t43) { break 2; }
C11464::f11464(($l5 + 40) & 0xFFFFFFFF, $l1);
$t44 = $l5 + 40; if ($t44 < 0 || $t44 + 4 > $__astroCompiler_N) __oob($t44);
$t45 = ((unpack('V', $__astroCompiler_M, $t44)[1]) === 4294967295);
if ($t45) { break 2; }
do {
$t46 = C9900::f9900(($l5 + 40) & 0xFFFFFFFF);
$l6 = $t46;
$t47 = (($l6 & 255) === 255);
if ($t47) { break 1; }
C11463::f11463($l6, $l1);
} while (false);
C9006::f9006(($l5 + 40) & 0xFFFFFFFF);
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t48 = $l0 + 4; $t49 = $l10; if ($t48 < 0 || $t48 + 8 > $__astroCompiler_N) __oob($t48);
__st64($__astroCompiler_M, $t48, $t49);
$t50 = $l0; $t51 = $l7; if ($t50 < 0 || $t50 + 4 > $__astroCompiler_N) __oob($t50);
$__astroCompiler_M[$t50] = chr($t51 & 255); $__astroCompiler_M[$t50 + 1] = chr(($t51 >> 8) & 255); $__astroCompiler_M[$t50 + 2] = chr(($t51 >> 16) & 255); $__astroCompiler_M[$t50 + 3] = chr(($t51 >> 24) & 255);
$t52 = $l5 + 24; if ($t52 < 0 || $t52 + 8 > $__astroCompiler_N) __oob($t52);
$t53 = $l0 + 12; $t54 = unpack('P', $__astroCompiler_M, $t52)[1]; if ($t53 < 0 || $t53 + 8 > $__astroCompiler_N) __oob($t53);
__st64($__astroCompiler_M, $t53, $t54);
$t55 = $l5 + 32; if ($t55 < 0 || $t55 + 8 > $__astroCompiler_N) __oob($t55);
$t56 = $l0 + 20; $t57 = unpack('P', $__astroCompiler_M, $t55)[1]; if ($t56 < 0 || $t56 + 8 > $__astroCompiler_N) __oob($t56);
__st64($__astroCompiler_M, $t56, $t57);
break 2;
} while (false);
$t58 = $l0 + 4; $t59 = $l10; if ($t58 < 0 || $t58 + 8 > $__astroCompiler_N) __oob($t58);
__st64($__astroCompiler_M, $t58, $t59);
$t60 = $l0; $t61 = $l7; if ($t60 < 0 || $t60 + 4 > $__astroCompiler_N) __oob($t60);
$__astroCompiler_M[$t60] = chr($t61 & 255); $__astroCompiler_M[$t60 + 1] = chr(($t61 >> 8) & 255); $__astroCompiler_M[$t60 + 2] = chr(($t61 >> 16) & 255); $__astroCompiler_M[$t60 + 3] = chr(($t61 >> 24) & 255);
$t62 = $l5 + 24; if ($t62 < 0 || $t62 + 8 > $__astroCompiler_N) __oob($t62);
$t63 = $l0 + 12; $t64 = unpack('P', $__astroCompiler_M, $t62)[1]; if ($t63 < 0 || $t63 + 8 > $__astroCompiler_N) __oob($t63);
__st64($__astroCompiler_M, $t63, $t64);
$t65 = $l5 + 32; if ($t65 < 0 || $t65 + 8 > $__astroCompiler_N) __oob($t65);
$t66 = $l0 + 20; $t67 = unpack('P', $__astroCompiler_M, $t65)[1]; if ($t66 < 0 || $t66 + 8 > $__astroCompiler_N) __oob($t66);
__st64($__astroCompiler_M, $t66, $t67);
} while (false);
$t68 = $l0 + 32; $t69 = $l9; if ($t68 < 0 || $t68 + 4 > $__astroCompiler_N) __oob($t68);
$__astroCompiler_M[$t68] = chr($t69 & 255); $__astroCompiler_M[$t68 + 1] = chr(($t69 >> 8) & 255); $__astroCompiler_M[$t68 + 2] = chr(($t69 >> 16) & 255); $__astroCompiler_M[$t68 + 3] = chr(($t69 >> 24) & 255);
$t70 = $l0 + 28; $t71 = $l8; if ($t70 < 0 || $t70 + 4 > $__astroCompiler_N) __oob($t70);
$__astroCompiler_M[$t70] = chr($t71 & 255); $__astroCompiler_M[$t70 + 1] = chr(($t71 >> 8) & 255); $__astroCompiler_M[$t70 + 2] = chr(($t71 >> 16) & 255); $__astroCompiler_M[$t70 + 3] = chr(($t71 >> 24) & 255);
$__astroCompiler_G0 = ($l5 + 112) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
