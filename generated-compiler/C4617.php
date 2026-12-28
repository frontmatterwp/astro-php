<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4617 {
public static function f4617($l0, $l1, $l2) {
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
$l3 = ($__astroCompiler_G0 - 80) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l3;
$t0 = $l3 + 48; $t1 = 0; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$__astroCompiler_M[$t0] = chr($t1 & 255); $__astroCompiler_M[$t0 + 1] = chr(($t1 >> 8) & 255); $__astroCompiler_M[$t0 + 2] = chr(($t1 >> 16) & 255); $__astroCompiler_M[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = $l3 + 40; $t3 = 4; if ($t2 < 0 || $t2 + 8 > $__astroCompiler_N) __oob($t2);
__st64($__astroCompiler_M, $t2, $t3);
$t4 = $l1 + 544; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$t5 = $l3 + 52; $t6 = unpack('V', $__astroCompiler_M, $t4)[1]; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$__astroCompiler_M[$t5] = chr($t6 & 255); $__astroCompiler_M[$t5 + 1] = chr(($t6 >> 8) & 255); $__astroCompiler_M[$t5 + 2] = chr(($t6 >> 16) & 255); $__astroCompiler_M[$t5 + 3] = chr(($t6 >> 24) & 255);
$l4 = ($l1 + 320) & 0xFFFFFFFF;
do {
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t7 = $l1 + 288; if ($t7 < 0 || $t7 + 8 > $__astroCompiler_N) __oob($t7);
$l8 = unpack('P', $__astroCompiler_M, $t7)[1];
do {
do {
$t8 = $l1 + 312; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$t9 = unpack('V', $__astroCompiler_M, $t8)[1];
if ($t9) { break 1; }
do {
do {
do {
do {
do {
$t10 = $l1 + 296; if ($t10 < 0 || $t10 + 8 > $__astroCompiler_N) __oob($t10);
$l5 = (((unpack('P', $__astroCompiler_M, $t10)[1]) & 0xFFFFFFFF)) & 255;
$t11 = ($l5 + 4294967189) & 0xFFFFFFFF;
if ($t11 === 0) { break 4; } elseif ($t11 === 1) { break 2; } elseif ($t11 === 2) { break 5; } else { break 1; }
} while (false);
$t12 = ($l5 === 167);
if ($t12) { break 2; }
} while (false);
$t13 = $l3 + 48; if ($t13 < 0 || $t13 + 8 > $__astroCompiler_N) __oob($t13);
$t14 = $l0 + 8; $t15 = unpack('P', $__astroCompiler_M, $t13)[1]; if ($t14 < 0 || $t14 + 8 > $__astroCompiler_N) __oob($t14);
__st64($__astroCompiler_M, $t14, $t15);
$t16 = $l3 + 40; if ($t16 < 0 || $t16 + 8 > $__astroCompiler_N) __oob($t16);
$t17 = $l0; $t18 = unpack('P', $__astroCompiler_M, $t16)[1]; if ($t17 < 0 || $t17 + 8 > $__astroCompiler_N) __oob($t17);
__st64($__astroCompiler_M, $t17, $t18);
C3517::f3517(($l0 + 16) & 0xFFFFFFFF, $l1);
break 8;
} while (false);
$t19 = C3969::f3969($l1);
C3555::f3555(($l3 + 40) & 0xFFFFFFFF, 0, $t19);
continue 5;
} while (false);
C3604::f3604($l1);
$l5 = ($l8 & 0xFFFFFFFF);
$t20 = $l1 + 296; if ($t20 < 0 || $t20 + 8 > $__astroCompiler_N) __oob($t20);
$l6 = ((unpack('P', $__astroCompiler_M, $t20)[1]) & 0xFFFFFFFF);
$l7 = $l6 & 255;
$t21 = ($l7 === 130);
if ($t21) { break 3; }
do {
$t22 = (((($l6 + 4294967292) & 0xFFFFFFFF) & 255) < 88);
if ($t22) { break 1; }
do {
$t23 = ($l7 === 96);
if ($t23) { break 1; }
do {
$t24 = ($l7 === 141);
if ($t24) { break 1; }
$t25 = $l3 + 48; if ($t25 < 0 || $t25 + 8 > $__astroCompiler_N) __oob($t25);
$t26 = $l0 + 8; $t27 = unpack('P', $__astroCompiler_M, $t25)[1]; if ($t26 < 0 || $t26 + 8 > $__astroCompiler_N) __oob($t26);
__st64($__astroCompiler_M, $t26, $t27);
$t28 = $l3 + 40; if ($t28 < 0 || $t28 + 8 > $__astroCompiler_N) __oob($t28);
$t29 = $l0; $t30 = unpack('P', $__astroCompiler_M, $t28)[1]; if ($t29 < 0 || $t29 + 8 > $__astroCompiler_N) __oob($t29);
__st64($__astroCompiler_M, $t29, $t30);
C3517::f3517(($l0 + 16) & 0xFFFFFFFF, $l1);
break 9;
} while (false);
C3604::f3604($l1);
C4619::f4619(($l3 + 56) & 0xFFFFFFFF, $l1, $l5, $l2);
$t31 = $l3 + 56; if ($t31 < 0 || $t31 + 4 > $__astroCompiler_N) __oob($t31);
$t32 = ((unpack('V', $__astroCompiler_M, $t31)[1]) === 1);
if ($t32) { break 7; }
$t33 = $l3 + 60; if ($t33 < 0 || $t33 + 4 > $__astroCompiler_N) __oob($t33);
$l5 = ((unpack('V', $__astroCompiler_M, $t33)[1]) + 8) & 0xFFFFFFFF;
C6306::f6306(($l3 + 32) & 0xFFFFFFFF, $l5);
$t34 = $l3 + 32; if ($t34 < 0 || $t34 + 4 > $__astroCompiler_N) __oob($t34);
$t35 = $l3 + 36; if ($t35 < 0 || $t35 + 4 > $__astroCompiler_N) __oob($t35);
$t36 = $l1 + 304; if ($t36 < 0 || $t36 + 4 > $__astroCompiler_N) __oob($t36);
$t37 = $l1 + 308; if ($t37 < 0 || $t37 + 4 > $__astroCompiler_N) __oob($t37);
C7106::f7106(($l3 + 24) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t34)[1], unpack('V', $__astroCompiler_M, $t35)[1], unpack('V', $__astroCompiler_M, $t36)[1], unpack('V', $__astroCompiler_M, $t37)[1]);
$t38 = $l3 + 28; if ($t38 < 0 || $t38 + 4 > $__astroCompiler_N) __oob($t38);
$l6 = unpack('V', $__astroCompiler_M, $t38)[1];
$t39 = $l3 + 76; $t40 = $l6; if ($t39 < 0 || $t39 + 4 > $__astroCompiler_N) __oob($t39);
$__astroCompiler_M[$t39] = chr($t40 & 255); $__astroCompiler_M[$t39 + 1] = chr(($t40 >> 8) & 255); $__astroCompiler_M[$t39 + 2] = chr(($t40 >> 16) & 255); $__astroCompiler_M[$t39 + 3] = chr(($t40 >> 24) & 255);
$t41 = $l3 + 24; if ($t41 < 0 || $t41 + 4 > $__astroCompiler_N) __oob($t41);
$l7 = unpack('V', $__astroCompiler_M, $t41)[1];
$t42 = $l3 + 72; $t43 = $l7; if ($t42 < 0 || $t42 + 4 > $__astroCompiler_N) __oob($t42);
$__astroCompiler_M[$t42] = chr($t43 & 255); $__astroCompiler_M[$t42 + 1] = chr(($t43 >> 8) & 255); $__astroCompiler_M[$t42 + 2] = chr(($t43 >> 16) & 255); $__astroCompiler_M[$t42 + 3] = chr(($t43 >> 24) & 255);
$t44 = $l1 + 348; if ($t44 < 0 || $t44 + 4 > $__astroCompiler_N) __oob($t44);
$t45 = $l1 + 352; if ($t45 < 0 || $t45 + 4 > $__astroCompiler_N) __oob($t45);
$t46 = C11517::f11517(($l3 + 72) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t44)[1], unpack('V', $__astroCompiler_M, $t45)[1]);
$t47 = $t46;
if ($t47) { break 7; }
C6306::f6306(($l3 + 16) & 0xFFFFFFFF, $l5);
$t48 = $l3 + 16; if ($t48 < 0 || $t48 + 4 > $__astroCompiler_N) __oob($t48);
$t49 = $l3 + 20; if ($t49 < 0 || $t49 + 4 > $__astroCompiler_N) __oob($t49);
$t50 = C4628::f4628(unpack('V', $__astroCompiler_M, $t48)[1], unpack('V', $__astroCompiler_M, $t49)[1], $l7, $l6);
C3573::f3573($l4, $t50);
continue 6;
} while (false);
C4622::f4622(($l3 + 8) & 0xFFFFFFFF, $l1, $l5);
do {
$t51 = $l3 + 8; if ($t51 < 0 || $t51 + 1 > $__astroCompiler_N) __oob($t51);
$l5 = ord($__astroCompiler_M[$t51]);
$t52 = ($l5 === 255);
if ($t52) { break 1; }
$t53 = $l3 + 12; if ($t53 < 0 || $t53 + 4 > $__astroCompiler_N) __oob($t53);
C3555::f3555(($l3 + 40) & 0xFFFFFFFF, $l5, unpack('V', $__astroCompiler_M, $t53)[1]);
continue 6;
} while (false);
$t54 = $l3 + 48; if ($t54 < 0 || $t54 + 8 > $__astroCompiler_N) __oob($t54);
$t55 = $l0 + 8; $t56 = unpack('P', $__astroCompiler_M, $t54)[1]; if ($t55 < 0 || $t55 + 8 > $__astroCompiler_N) __oob($t55);
__st64($__astroCompiler_M, $t55, $t56);
$t57 = $l3 + 40; if ($t57 < 0 || $t57 + 8 > $__astroCompiler_N) __oob($t57);
$t58 = $l0; $t59 = unpack('P', $__astroCompiler_M, $t57)[1]; if ($t58 < 0 || $t58 + 8 > $__astroCompiler_N) __oob($t58);
__st64($__astroCompiler_M, $t58, $t59);
C3517::f3517(($l0 + 16) & 0xFFFFFFFF, $l1);
break 7;
} while (false);
$t60 = $l1 + 304; if ($t60 < 0 || $t60 + 4 > $__astroCompiler_N) __oob($t60);
$t61 = $l1 + 288; if ($t61 < 0 || $t61 + 8 > $__astroCompiler_N) __oob($t61);
$l8 = unpack('P', $__astroCompiler_M, $t61)[1];
$l6 = ($l8 & 0xFFFFFFFF);
$t62 = $l3 + 56; $t63 = ((unpack('V', $__astroCompiler_M, $t60)[1]) + $l6) & 0xFFFFFFFF; if ($t62 < 0 || $t62 + 4 > $__astroCompiler_N) __oob($t62);
$__astroCompiler_M[$t62] = chr($t63 & 255); $__astroCompiler_M[$t62 + 1] = chr(($t63 >> 8) & 255); $__astroCompiler_M[$t62 + 2] = chr(($t63 >> 16) & 255); $__astroCompiler_M[$t62 + 3] = chr(($t63 >> 24) & 255);
$t64 = $l3 + 60; $t65 = ((((__shru64($l8, 32)) & 0xFFFFFFFF)) - $l6) & 0xFFFFFFFF; if ($t64 < 0 || $t64 + 4 > $__astroCompiler_N) __oob($t64);
$__astroCompiler_M[$t64] = chr($t65 & 255); $__astroCompiler_M[$t64 + 1] = chr(($t65 >> 8) & 255); $__astroCompiler_M[$t64 + 2] = chr(($t65 >> 16) & 255); $__astroCompiler_M[$t64 + 3] = chr(($t65 >> 24) & 255);
do {
$t66 = C3936::f3936(($l3 + 56) & 0xFFFFFFFF, 1117684);
$t67 = $t66;
if ($t67) { break 1; }
$t68 = C3978::f3978($l1, $l5, 1);
C3555::f3555(($l3 + 40) & 0xFFFFFFFF, 1, $t68);
continue 5;
} while (false);
C4621::f4621($l3, $l1, $l5, 1);
$t69 = $l3 + 4; if ($t69 < 0 || $t69 + 4 > $__astroCompiler_N) __oob($t69);
C3555::f3555(($l3 + 40) & 0xFFFFFFFF, 1, unpack('V', $__astroCompiler_M, $t69)[1]);
continue 4;
} while (false);
C3604::f3604($l1);
$l5 = ($l8 & 0xFFFFFFFF);
do {
$t70 = C3601::f3601($l1, 102);
$t71 = $t70;
if ($t71) { break 1; }
$t72 = C3972::f3972($l1, $l5, 1);
C3555::f3555(($l3 + 40) & 0xFFFFFFFF, 3, $t72);
continue 4;
} while (false);
$t73 = C3973::f3973($l1, $l5);
C3555::f3555(($l3 + 40) & 0xFFFFFFFF, 4, $t73);
continue 3;
} while (false);
$t74 = $l3 + 48; if ($t74 < 0 || $t74 + 8 > $__astroCompiler_N) __oob($t74);
$t75 = $l0 + 8; $t76 = unpack('P', $__astroCompiler_M, $t74)[1]; if ($t75 < 0 || $t75 + 8 > $__astroCompiler_N) __oob($t75);
__st64($__astroCompiler_M, $t75, $t76);
$t77 = $l3 + 40; if ($t77 < 0 || $t77 + 8 > $__astroCompiler_N) __oob($t77);
$t78 = $l0; $t79 = unpack('P', $__astroCompiler_M, $t77)[1]; if ($t78 < 0 || $t78 + 8 > $__astroCompiler_N) __oob($t78);
__st64($__astroCompiler_M, $t78, $t79);
$t80 = $l0 + 28; $t81 = 4294967295; if ($t80 < 0 || $t80 + 4 > $__astroCompiler_N) __oob($t80);
$__astroCompiler_M[$t80] = chr($t81 & 255); $__astroCompiler_M[$t80 + 1] = chr(($t81 >> 8) & 255); $__astroCompiler_M[$t80 + 2] = chr(($t81 >> 16) & 255); $__astroCompiler_M[$t80 + 3] = chr(($t81 >> 24) & 255);
$t82 = $l0 + 20; $t83 = $l8; if ($t82 < 0 || $t82 + 8 > $__astroCompiler_N) __oob($t82);
__st64($__astroCompiler_M, $t82, $t83);
$t84 = $l0 + 16; $t85 = 1; if ($t84 < 0 || $t84 + 4 > $__astroCompiler_N) __oob($t84);
$__astroCompiler_M[$t84] = chr($t85 & 255); $__astroCompiler_M[$t84 + 1] = chr(($t85 >> 8) & 255); $__astroCompiler_M[$t84 + 2] = chr(($t85 >> 16) & 255); $__astroCompiler_M[$t84 + 3] = chr(($t85 >> 24) & 255);
break 4;
} while (false);
$t86 = C3974::f3974($l1, $l5, 1);
C3555::f3555(($l3 + 40) & 0xFFFFFFFF, 2, $t86);
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t87 = $l3 + 48; if ($t87 < 0 || $t87 + 8 > $__astroCompiler_N) __oob($t87);
$t88 = $l0 + 8; $t89 = unpack('P', $__astroCompiler_M, $t87)[1]; if ($t88 < 0 || $t88 + 8 > $__astroCompiler_N) __oob($t88);
__st64($__astroCompiler_M, $t88, $t89);
$t90 = $l3 + 40; if ($t90 < 0 || $t90 + 8 > $__astroCompiler_N) __oob($t90);
$t91 = $l0; $t92 = unpack('P', $__astroCompiler_M, $t90)[1]; if ($t91 < 0 || $t91 + 8 > $__astroCompiler_N) __oob($t91);
__st64($__astroCompiler_M, $t91, $t92);
$t93 = $l3 + 56; if ($t93 < 0 || $t93 + 8 > $__astroCompiler_N) __oob($t93);
$t94 = $l0 + 16; $t95 = unpack('P', $__astroCompiler_M, $t93)[1]; if ($t94 < 0 || $t94 + 8 > $__astroCompiler_N) __oob($t94);
__st64($__astroCompiler_M, $t94, $t95);
$t96 = $l3 + 64; if ($t96 < 0 || $t96 + 8 > $__astroCompiler_N) __oob($t96);
$t97 = $l0 + 24; $t98 = unpack('P', $__astroCompiler_M, $t96)[1]; if ($t97 < 0 || $t97 + 8 > $__astroCompiler_N) __oob($t97);
__st64($__astroCompiler_M, $t97, $t98);
} while (false);
$__astroCompiler_G0 = ($l3 + 80) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
