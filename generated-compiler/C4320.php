<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4320 {
public static function f4320($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l1 = ($__astroCompiler_G0 - 112) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l1;
$t0 = $l0 + 288; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l2 = unpack('V', $__astroCompiler_M, $t0)[1];
C4136::f4136(($l1 + 12) & 0xFFFFFFFF, $l0, 0, 0);
do {
do {
do {
do {
do {
$t1 = C4240::f4240($l0, 41);
$t2 = $t1;
if ($t2) { break 1; }
$t3 = C4240::f4240($l0, 44);
$t4 = $t3;
if ($t4) { break 2; }
$t5 = C3601::f3601($l0, 143);
$l3 = $t5;
$t6 = $l0 + 296; if ($t6 < 0 || $t6 + 1 > $__astroCompiler_N) __oob($t6);
$t7 = $l0 + 553; if ($t7 < 0 || $t7 + 1 > $__astroCompiler_N) __oob($t7);
$l4 = ord($__astroCompiler_M[$t7]);
$t8 = C4138::f4138(ord($__astroCompiler_M[$t6]), ($l4 & 2) >> (1 & 31), ($l4 & 4) >> (2 & 31));
$l5 = $t8;
C4249::f4249(($l1 + 80) & 0xFFFFFFFF, $l0);
$t9 = $l1 + 88; if ($t9 < 0 || $t9 + 1 > $__astroCompiler_N) __oob($t9);
$l6 = ord($__astroCompiler_M[$t9]);
$t10 = $l1 + 84; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$l4 = unpack('V', $__astroCompiler_M, $t10)[1];
$t11 = $l1 + 80; if ($t11 < 0 || $t11 + 1 > $__astroCompiler_N) __oob($t11);
$l7 = ord($__astroCompiler_M[$t11]);
do {
do {
$t12 = $l3;
if ($t12) { break 1; }
$t13 = $l0 + 296; if ($t13 < 0 || $t13 + 1 > $__astroCompiler_N) __oob($t13);
$t14 = ((ord($__astroCompiler_M[$t13])) + 4294967189) & 0xFFFFFFFF;
if ($t14 === 0) { break 1; } elseif ($t14 === 1) { break 2; } elseif ($t14 === 2) { break 2; } elseif ($t14 === 3) { break 1; } else { break 2; }
} while (false);
C3735::f3735($l0, ($l1 + 12) & 0xFFFFFFFF, 256, 1);
$t15 = $l1 + 28; if ($t15 < 0 || $t15 + 2 > $__astroCompiler_N) __oob($t15);
$t16 = C4253::f4253($l0, (((ord($__astroCompiler_M[$t15]) | (ord($__astroCompiler_M[$t15 + 1]) << 8))) & 256) >> (8 & 31), $l3, 2);
$l3 = $t16;
$t17 = $l0 + 544; if ($t17 < 0 || $t17 + 4 > $__astroCompiler_N) __oob($t17);
$t18 = $l0 + 548; if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
$t19 = C4319::f4319(unpack('V', $__astroCompiler_M, $t17)[1], $l2, unpack('V', $__astroCompiler_M, $t18)[1], 0, $l7, $l4, 19, $l3, 1, 0, $l6 & 1);
$l0 = $t19;
break 6;
} while (false);
C3735::f3735($l0, ($l1 + 12) & 0xFFFFFFFF, 0, 1);
do {
do {
$t20 = ($l5 === 0);
if ($t20) { break 1; }
$t21 = $l0 + 296; if ($t21 < 0 || $t21 + 1 > $__astroCompiler_N) __oob($t21);
$t22 = ((ord($__astroCompiler_M[$t21])) !== 99);
if ($t22) { break 2; }
} while (false);
$t23 = C4321::f4321($l0, $l2, $l7, $l4, $l6 & 1);
$l0 = $t23;
break 6;
} while (false);
$t24 = (($l7 & 255) !== 64);
if ($t24) { break 3; }
$t25 = $l4 + 8; if ($t25 < 0 || $t25 + 8 > $__astroCompiler_N) __oob($t25);
$t26 = $l1 + 32; $t27 = unpack('P', $__astroCompiler_M, $t25)[1]; if ($t26 < 0 || $t26 + 8 > $__astroCompiler_N) __oob($t26);
__st64($__astroCompiler_M, $t26, $t27);
$t28 = $l4 + 16; if ($t28 < 0 || $t28 + 4 > $__astroCompiler_N) __oob($t28);
$t29 = $l1 + 40; $t30 = unpack('V', $__astroCompiler_M, $t28)[1]; if ($t29 < 0 || $t29 + 4 > $__astroCompiler_N) __oob($t29);
$__astroCompiler_M[$t29] = chr($t30 & 255); $__astroCompiler_M[$t29 + 1] = chr(($t30 >> 8) & 255); $__astroCompiler_M[$t29 + 2] = chr(($t30 >> 16) & 255); $__astroCompiler_M[$t29 + 3] = chr(($t30 >> 24) & 255);
$t31 = $l4; if ($t31 < 0 || $t31 + 4 > $__astroCompiler_N) __oob($t31);
$l3 = unpack('V', $__astroCompiler_M, $t31)[1];
$t32 = $l4 + 4; if ($t32 < 0 || $t32 + 4 > $__astroCompiler_N) __oob($t32);
$l7 = unpack('V', $__astroCompiler_M, $t32)[1];
$t33 = $l1 + 100; $t34 = 4294967295; if ($t33 < 0 || $t33 + 8 > $__astroCompiler_N) __oob($t33);
__st64($__astroCompiler_M, $t33, $t34);
$t35 = $l1 + 84; $t36 = $l7; if ($t35 < 0 || $t35 + 4 > $__astroCompiler_N) __oob($t35);
$__astroCompiler_M[$t35] = chr($t36 & 255); $__astroCompiler_M[$t35 + 1] = chr(($t36 >> 8) & 255); $__astroCompiler_M[$t35 + 2] = chr(($t36 >> 16) & 255); $__astroCompiler_M[$t35 + 3] = chr(($t36 >> 24) & 255);
$t37 = $l1 + 80; $t38 = $l3; if ($t37 < 0 || $t37 + 4 > $__astroCompiler_N) __oob($t37);
$__astroCompiler_M[$t37] = chr($t38 & 255); $__astroCompiler_M[$t37 + 1] = chr(($t38 >> 8) & 255); $__astroCompiler_M[$t37 + 2] = chr(($t38 >> 16) & 255); $__astroCompiler_M[$t37 + 3] = chr(($t38 >> 24) & 255);
$t39 = $l4 + 16; if ($t39 < 0 || $t39 + 4 > $__astroCompiler_N) __oob($t39);
$t40 = $l1 + 96; $t41 = unpack('V', $__astroCompiler_M, $t39)[1]; if ($t40 < 0 || $t40 + 4 > $__astroCompiler_N) __oob($t40);
$__astroCompiler_M[$t40] = chr($t41 & 255); $__astroCompiler_M[$t40 + 1] = chr(($t41 >> 8) & 255); $__astroCompiler_M[$t40 + 2] = chr(($t41 >> 16) & 255); $__astroCompiler_M[$t40 + 3] = chr(($t41 >> 24) & 255);
$t42 = $l4 + 8; if ($t42 < 0 || $t42 + 8 > $__astroCompiler_N) __oob($t42);
$t43 = $l1 + 88; $t44 = unpack('P', $__astroCompiler_M, $t42)[1]; if ($t43 < 0 || $t43 + 8 > $__astroCompiler_N) __oob($t43);
__st64($__astroCompiler_M, $t43, $t44);
$t45 = C3681::f3681($l0, ($l1 + 80) & 0xFFFFFFFF);
$l5 = $t45;
$t46 = C3601::f3601($l0, 103);
$t47 = ($t46 === 0);
if ($t47) { break 4; }
C3583::f3583($l1, $l0);
$t48 = $l1; if ($t48 < 0 || $t48 + 1 > $__astroCompiler_N) __oob($t48);
$l8 = ord($__astroCompiler_M[$t48]);
$t49 = $l1 + 4; if ($t49 < 0 || $t49 + 4 > $__astroCompiler_N) __oob($t49);
$l9 = unpack('V', $__astroCompiler_M, $t49)[1];
$t50 = $l1 + 84; $t51 = $l7; if ($t50 < 0 || $t50 + 4 > $__astroCompiler_N) __oob($t50);
$__astroCompiler_M[$t50] = chr($t51 & 255); $__astroCompiler_M[$t50 + 1] = chr(($t51 >> 8) & 255); $__astroCompiler_M[$t50 + 2] = chr(($t51 >> 16) & 255); $__astroCompiler_M[$t50 + 3] = chr(($t51 >> 24) & 255);
$t52 = $l1 + 80; $t53 = $l3; if ($t52 < 0 || $t52 + 4 > $__astroCompiler_N) __oob($t52);
$__astroCompiler_M[$t52] = chr($t53 & 255); $__astroCompiler_M[$t52 + 1] = chr(($t53 >> 8) & 255); $__astroCompiler_M[$t52 + 2] = chr(($t53 >> 16) & 255); $__astroCompiler_M[$t52 + 3] = chr(($t53 >> 24) & 255);
$t54 = $l1 + 32; if ($t54 < 0 || $t54 + 8 > $__astroCompiler_N) __oob($t54);
$t55 = $l1 + 88; $t56 = unpack('P', $__astroCompiler_M, $t54)[1]; if ($t55 < 0 || $t55 + 8 > $__astroCompiler_N) __oob($t55);
__st64($__astroCompiler_M, $t55, $t56);
$t57 = $l1 + 40; if ($t57 < 0 || $t57 + 4 > $__astroCompiler_N) __oob($t57);
$t58 = $l1 + 96; $t59 = unpack('V', $__astroCompiler_M, $t57)[1]; if ($t58 < 0 || $t58 + 4 > $__astroCompiler_N) __oob($t58);
$__astroCompiler_M[$t58] = chr($t59 & 255); $__astroCompiler_M[$t58 + 1] = chr(($t59 >> 8) & 255); $__astroCompiler_M[$t58 + 2] = chr(($t59 >> 16) & 255); $__astroCompiler_M[$t58 + 3] = chr(($t59 >> 24) & 255);
$t60 = $l1 + 100; $t61 = 4294967295; if ($t60 < 0 || $t60 + 8 > $__astroCompiler_N) __oob($t60);
__st64($__astroCompiler_M, $t60, $t61);
$t62 = C3681::f3681($l0, ($l1 + 80) & 0xFFFFFFFF);
$l3 = $t62;
$t63 = $l1 + 76; $t64 = 0; if ($t63 < 0 || $t63 + 1 > $__astroCompiler_N) __oob($t63);
$__astroCompiler_M[$t63] = chr($t64 & 255);
$t65 = $l1 + 72; $t66 = 4294967295; if ($t65 < 0 || $t65 + 4 > $__astroCompiler_N) __oob($t65);
$__astroCompiler_M[$t65] = chr($t66 & 255); $__astroCompiler_M[$t65 + 1] = chr(($t66 >> 8) & 255); $__astroCompiler_M[$t65 + 2] = chr(($t66 >> 16) & 255); $__astroCompiler_M[$t65 + 3] = chr(($t66 >> 24) & 255);
$t67 = $l1 + 68; $t68 = $l9; if ($t67 < 0 || $t67 + 4 > $__astroCompiler_N) __oob($t67);
$__astroCompiler_M[$t67] = chr($t68 & 255); $__astroCompiler_M[$t67 + 1] = chr(($t68 >> 8) & 255); $__astroCompiler_M[$t67 + 2] = chr(($t68 >> 16) & 255); $__astroCompiler_M[$t67 + 3] = chr(($t68 >> 24) & 255);
$t69 = $l1 + 64; $t70 = $l8; if ($t69 < 0 || $t69 + 1 > $__astroCompiler_N) __oob($t69);
$__astroCompiler_M[$t69] = chr($t70 & 255);
$t71 = $l1 + 60; $t72 = $l3; if ($t71 < 0 || $t71 + 4 > $__astroCompiler_N) __oob($t71);
$__astroCompiler_M[$t71] = chr($t72 & 255); $__astroCompiler_M[$t71 + 1] = chr(($t72 >> 8) & 255); $__astroCompiler_M[$t71 + 2] = chr(($t72 >> 16) & 255); $__astroCompiler_M[$t71 + 3] = chr(($t72 >> 24) & 255);
$t73 = $l1 + 56; $t74 = 0; if ($t73 < 0 || $t73 + 1 > $__astroCompiler_N) __oob($t73);
$__astroCompiler_M[$t73] = chr($t74 & 255);
$t75 = $l1 + 48; $t76 = $l2; if ($t75 < 0 || $t75 + 4 > $__astroCompiler_N) __oob($t75);
$__astroCompiler_M[$t75] = chr($t76 & 255); $__astroCompiler_M[$t75 + 1] = chr(($t76 >> 8) & 255); $__astroCompiler_M[$t75 + 2] = chr(($t76 >> 16) & 255); $__astroCompiler_M[$t75 + 3] = chr(($t76 >> 24) & 255);
$t77 = $l0 + 548; if ($t77 < 0 || $t77 + 4 > $__astroCompiler_N) __oob($t77);
$t78 = $l1 + 52; $t79 = unpack('V', $__astroCompiler_M, $t77)[1]; if ($t78 < 0 || $t78 + 4 > $__astroCompiler_N) __oob($t78);
$__astroCompiler_M[$t78] = chr($t79 & 255); $__astroCompiler_M[$t78 + 1] = chr(($t79 >> 8) & 255); $__astroCompiler_M[$t78 + 2] = chr(($t79 >> 16) & 255); $__astroCompiler_M[$t78 + 3] = chr(($t79 >> 24) & 255);
C4322::f4322(($l1 + 80) & 0xFFFFFFFF, ($l0 + 252) & 0xFFFFFFFF, $l2, ($l1 + 48) & 0xFFFFFFFF);
break 4;
} while (false);
$t80 = C4318::f4318($l0, $l2, 1, ($l1 + 12) & 0xFFFFFFFF);
$l0 = $t80;
break 4;
} while (false);
$t81 = C4318::f4318($l0, $l2, 2, ($l1 + 12) & 0xFFFFFFFF);
$l0 = $t81;
break 3;
} while (false);
$t82 = C3513::f3513($l0);
$l0 = $t82;
break 2;
} while (false);
$t83 = $l0 + 544; if ($t83 < 0 || $t83 + 4 > $__astroCompiler_N) __oob($t83);
$t84 = $l0 + 548; if ($t84 < 0 || $t84 + 4 > $__astroCompiler_N) __oob($t84);
$t85 = C4319::f4319(unpack('V', $__astroCompiler_M, $t83)[1], $l2, unpack('V', $__astroCompiler_M, $t84)[1], 0, 64, $l4, 7, $l5, 0, 1, $l6 & 1);
$l0 = $t85;
} while (false);
$__astroCompiler_G0 = ($l1 + 112) & 0xFFFFFFFF;
return $l0;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
