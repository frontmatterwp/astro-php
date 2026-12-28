<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4428 {
public static function f4428($l0, $l1) {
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
$l12 = 0;
$l2 = ($__astroCompiler_G0 - 192) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
$t0 = $l1 + 288; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l3 = unpack('V', $__astroCompiler_M, $t0)[1];
C4404::f4404(($l2 + 24) & 0xFFFFFFFF, $l1);
$t1 = $l2 + 28; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l4 = unpack('V', $__astroCompiler_M, $t1)[1];
$t2 = $l2 + 24; if ($t2 < 0 || $t2 + 1 > $__astroCompiler_N) __oob($t2);
$l5 = ord($__astroCompiler_M[$t2]);
do {
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t3 = $l1 + 296; if ($t3 < 0 || $t3 + 8 > $__astroCompiler_N) __oob($t3);
$l12 = unpack('P', $__astroCompiler_M, $t3)[1];
$t4 = (($l12 & 256) !== 0);
if ($t4) { break 2; }
do {
$l6 = (($l12 & 0xFFFFFFFF)) & 255;
$t5 = ($l6 === 126);
if ($t5) { break 1; }
do {
$t6 = ($l6 === 108);
if ($t6) { break 1; }
$t7 = ($l6 !== 96);
if ($t7) { break 4; }
C3604::f3604($l1);
$t8 = $l1 + 544; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$t9 = $l1 + 548; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
C4429::f4429($l2, unpack('V', $__astroCompiler_M, $t8)[1], $l3, unpack('V', $__astroCompiler_M, $t9)[1], $l5, $l4, 1);
$l5 = 36;
$t10 = $l2 + 4; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$l4 = unpack('V', $__astroCompiler_M, $t10)[1];
continue 3;
} while (false);
C3604::f3604($l1);
do {
$t11 = C4381::f4381($l1, 0);
$t12 = $t11;
if ($t12) { break 1; }
C3552::f3552($l1, 131);
$t13 = $l1 + 548; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
$l7 = unpack('V', $__astroCompiler_M, $t13)[1];
do {
do {
$t14 = $l1 + 544; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
$l8 = unpack('V', $__astroCompiler_M, $t14)[1];
$t15 = $l8 + 8; if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
$l9 = unpack('V', $__astroCompiler_M, $t15)[1];
$t16 = $l9 + 16; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
$l6 = unpack('V', $__astroCompiler_M, $t16)[1];
$t17 = ($l6 < 20);
if ($t17) { break 1; }
$l6 = (($l6 + 4294967276) & 0xFFFFFFFF) & 4294967292;
$t18 = $l9; if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
$t19 = ($l6 < (unpack('V', $__astroCompiler_M, $t18)[1]));
if ($t19) { break 1; }
$t20 = $l9 + 16; $t21 = $l6; if ($t20 < 0 || $t20 + 4 > $__astroCompiler_N) __oob($t20);
$__astroCompiler_M[$t20] = chr($t21 & 255); $__astroCompiler_M[$t20 + 1] = chr(($t21 >> 8) & 255); $__astroCompiler_M[$t20 + 2] = chr(($t21 >> 16) & 255); $__astroCompiler_M[$t20 + 3] = chr(($t21 >> 24) & 255);
break 2;
} while (false);
$t22 = C7214::f7214($l8, 4, 20);
$l6 = $t22;
$t23 = ($l6 === 0);
if ($t23) { break 6; }
} while (false);
$t24 = $l6 + 16; $t25 = 4294967295; if ($t24 < 0 || $t24 + 4 > $__astroCompiler_N) __oob($t24);
$__astroCompiler_M[$t24] = chr($t25 & 255); $__astroCompiler_M[$t24 + 1] = chr(($t25 >> 8) & 255); $__astroCompiler_M[$t24 + 2] = chr(($t25 >> 16) & 255); $__astroCompiler_M[$t24 + 3] = chr(($t25 >> 24) & 255);
$t26 = $l6 + 12; $t27 = $l4; if ($t26 < 0 || $t26 + 4 > $__astroCompiler_N) __oob($t26);
$__astroCompiler_M[$t26] = chr($t27 & 255); $__astroCompiler_M[$t26 + 1] = chr(($t27 >> 8) & 255); $__astroCompiler_M[$t26 + 2] = chr(($t27 >> 16) & 255); $__astroCompiler_M[$t26 + 3] = chr(($t27 >> 24) & 255);
$t28 = $l6 + 8; $t29 = $l5; if ($t28 < 0 || $t28 + 1 > $__astroCompiler_N) __oob($t28);
$__astroCompiler_M[$t28] = chr($t29 & 255);
$t30 = $l6 + 4; $t31 = $l7; if ($t30 < 0 || $t30 + 4 > $__astroCompiler_N) __oob($t30);
$__astroCompiler_M[$t30] = chr($t31 & 255); $__astroCompiler_M[$t30 + 1] = chr(($t31 >> 8) & 255); $__astroCompiler_M[$t30 + 2] = chr(($t31 >> 16) & 255); $__astroCompiler_M[$t30 + 3] = chr(($t31 >> 24) & 255);
$t32 = $l6; $t33 = $l3; if ($t32 < 0 || $t32 + 4 > $__astroCompiler_N) __oob($t32);
$__astroCompiler_M[$t32] = chr($t33 & 255); $__astroCompiler_M[$t32 + 1] = chr(($t33 >> 8) & 255); $__astroCompiler_M[$t32 + 2] = chr(($t33 >> 16) & 255); $__astroCompiler_M[$t32 + 3] = chr(($t33 >> 24) & 255);
$l5 = 14;
$l4 = $l6;
continue 3;
} while (false);
C3590::f3590(($l2 + 8) & 0xFFFFFFFF, $l1);
$t34 = $l2 + 12; if ($t34 < 0 || $t34 + 4 > $__astroCompiler_N) __oob($t34);
$l7 = unpack('V', $__astroCompiler_M, $t34)[1];
$t35 = $l2 + 8; if ($t35 < 0 || $t35 + 1 > $__astroCompiler_N) __oob($t35);
$l8 = ord($__astroCompiler_M[$t35]);
C3552::f3552($l1, 131);
$t36 = $l1 + 548; if ($t36 < 0 || $t36 + 4 > $__astroCompiler_N) __oob($t36);
$l10 = unpack('V', $__astroCompiler_M, $t36)[1];
do {
do {
$t37 = $l1 + 544; if ($t37 < 0 || $t37 + 4 > $__astroCompiler_N) __oob($t37);
$l11 = unpack('V', $__astroCompiler_M, $t37)[1];
$t38 = $l11 + 8; if ($t38 < 0 || $t38 + 4 > $__astroCompiler_N) __oob($t38);
$l9 = unpack('V', $__astroCompiler_M, $t38)[1];
$t39 = $l9 + 16; if ($t39 < 0 || $t39 + 4 > $__astroCompiler_N) __oob($t39);
$l6 = unpack('V', $__astroCompiler_M, $t39)[1];
$t40 = ($l6 < 28);
if ($t40) { break 1; }
$l6 = (($l6 + 4294967268) & 0xFFFFFFFF) & 4294967292;
$t41 = $l9; if ($t41 < 0 || $t41 + 4 > $__astroCompiler_N) __oob($t41);
$t42 = ($l6 < (unpack('V', $__astroCompiler_M, $t41)[1]));
if ($t42) { break 1; }
$t43 = $l9 + 16; $t44 = $l6; if ($t43 < 0 || $t43 + 4 > $__astroCompiler_N) __oob($t43);
$__astroCompiler_M[$t43] = chr($t44 & 255); $__astroCompiler_M[$t43 + 1] = chr(($t44 >> 8) & 255); $__astroCompiler_M[$t43 + 2] = chr(($t44 >> 16) & 255); $__astroCompiler_M[$t43 + 3] = chr(($t44 >> 24) & 255);
break 2;
} while (false);
$t45 = C7214::f7214($l11, 4, 28);
$l6 = $t45;
$t46 = ($l6 === 0);
if ($t46) { break 5; }
} while (false);
$t47 = $l6 + 24; $t48 = 4294967295; if ($t47 < 0 || $t47 + 4 > $__astroCompiler_N) __oob($t47);
$__astroCompiler_M[$t47] = chr($t48 & 255); $__astroCompiler_M[$t47 + 1] = chr(($t48 >> 8) & 255); $__astroCompiler_M[$t47 + 2] = chr(($t48 >> 16) & 255); $__astroCompiler_M[$t47 + 3] = chr(($t48 >> 24) & 255);
$t49 = $l6 + 20; $t50 = $l7; if ($t49 < 0 || $t49 + 4 > $__astroCompiler_N) __oob($t49);
$__astroCompiler_M[$t49] = chr($t50 & 255); $__astroCompiler_M[$t49 + 1] = chr(($t50 >> 8) & 255); $__astroCompiler_M[$t49 + 2] = chr(($t50 >> 16) & 255); $__astroCompiler_M[$t49 + 3] = chr(($t50 >> 24) & 255);
$t51 = $l6 + 16; $t52 = $l8; if ($t51 < 0 || $t51 + 1 > $__astroCompiler_N) __oob($t51);
$__astroCompiler_M[$t51] = chr($t52 & 255);
$t53 = $l6 + 12; $t54 = $l4; if ($t53 < 0 || $t53 + 4 > $__astroCompiler_N) __oob($t53);
$__astroCompiler_M[$t53] = chr($t54 & 255); $__astroCompiler_M[$t53 + 1] = chr(($t54 >> 8) & 255); $__astroCompiler_M[$t53 + 2] = chr(($t54 >> 16) & 255); $__astroCompiler_M[$t53 + 3] = chr(($t54 >> 24) & 255);
$t55 = $l6 + 8; $t56 = $l5; if ($t55 < 0 || $t55 + 1 > $__astroCompiler_N) __oob($t55);
$__astroCompiler_M[$t55] = chr($t56 & 255);
$t57 = $l6 + 4; $t58 = $l10; if ($t57 < 0 || $t57 + 4 > $__astroCompiler_N) __oob($t57);
$__astroCompiler_M[$t57] = chr($t58 & 255); $__astroCompiler_M[$t57 + 1] = chr(($t58 >> 8) & 255); $__astroCompiler_M[$t57 + 2] = chr(($t58 >> 16) & 255); $__astroCompiler_M[$t57 + 3] = chr(($t58 >> 24) & 255);
$t59 = $l6; $t60 = $l3; if ($t59 < 0 || $t59 + 4 > $__astroCompiler_N) __oob($t59);
$__astroCompiler_M[$t59] = chr($t60 & 255); $__astroCompiler_M[$t59 + 1] = chr(($t60 >> 8) & 255); $__astroCompiler_M[$t59 + 2] = chr(($t60 >> 16) & 255); $__astroCompiler_M[$t59 + 3] = chr(($t60 >> 24) & 255);
$l5 = 19;
$l4 = $l6;
continue 2;
} while (false);
C3612::f3612(($l2 + 32) & 0xFFFFFFFF, $l1);
C3604::f3604($l1);
do {
$t61 = C4381::f4381($l1, 0);
$t62 = $t61;
if ($t62) { break 1; }
$t63 = $l1 + 544; if ($t63 < 0 || $t63 + 4 > $__astroCompiler_N) __oob($t63);
$t64 = $l1 + 548; if ($t64 < 0 || $t64 + 4 > $__astroCompiler_N) __oob($t64);
C4430::f4430(($l2 + 16) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t63)[1], $l3, unpack('V', $__astroCompiler_M, $t64)[1], $l5, $l4, 1);
$t65 = $l2 + 20; if ($t65 < 0 || $t65 + 4 > $__astroCompiler_N) __oob($t65);
$l4 = unpack('V', $__astroCompiler_M, $t65)[1];
C3642::f3642(($l2 + 32) & 0xFFFFFFFF);
$l5 = 35;
continue 2;
} while (false);
break;
}
__copy($__astroCompiler_M, ($l2 + 112) & 0xFFFFFFFF, ($l2 + 32) & 0xFFFFFFFF, 80);
C3614::f3614($l1, ($l2 + 112) & 0xFFFFFFFF);
} while (false);
$t66 = $l0 + 4; $t67 = $l4; if ($t66 < 0 || $t66 + 4 > $__astroCompiler_N) __oob($t66);
$__astroCompiler_M[$t66] = chr($t67 & 255); $__astroCompiler_M[$t66 + 1] = chr(($t67 >> 8) & 255); $__astroCompiler_M[$t66 + 2] = chr(($t67 >> 16) & 255); $__astroCompiler_M[$t66 + 3] = chr(($t67 >> 24) & 255);
$t68 = $l0; $t69 = $l5; if ($t68 < 0 || $t68 + 1 > $__astroCompiler_N) __oob($t68);
$__astroCompiler_M[$t68] = chr($t69 & 255);
$__astroCompiler_G0 = ($l2 + 192) & 0xFFFFFFFF;
return;
} while (false);
C7216::f7216();
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
