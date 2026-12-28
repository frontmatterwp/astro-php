<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C10500 {
public static function f10500($l0, $l1) {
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
$l2 = ($__astroCompiler_G0 - 176) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
$t0 = $l1; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l3 = unpack('V', $__astroCompiler_M, $t0)[1];
$l4 = ($l2 + 108) & 0xFFFFFFFF;
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
C9028::f9028($l3);
$t1 = $l3 + 5; if ($t1 < 0 || $t1 + 1 > $__astroCompiler_N) __oob($t1);
$t2 = $l2 + 36; $t3 = ord($__astroCompiler_M[$t1]); if ($t2 < 0 || $t2 + 1 > $__astroCompiler_N) __oob($t2);
$__astroCompiler_M[$t2] = chr($t3 & 255);
$t4 = $l3; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$l5 = unpack('V', $__astroCompiler_M, $t4)[1];
$t5 = $l5 + 28; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$t6 = $l2 + 32; $t7 = unpack('V', $__astroCompiler_M, $t5)[1]; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$__astroCompiler_M[$t6] = chr($t7 & 255); $__astroCompiler_M[$t6 + 1] = chr(($t7 >> 8) & 255); $__astroCompiler_M[$t6 + 2] = chr(($t7 >> 16) & 255); $__astroCompiler_M[$t6 + 3] = chr(($t7 >> 24) & 255);
$t8 = $l5 + 20; if ($t8 < 0 || $t8 + 8 > $__astroCompiler_N) __oob($t8);
$t9 = $l2 + 24; $t10 = unpack('P', $__astroCompiler_M, $t8)[1]; if ($t9 < 0 || $t9 + 8 > $__astroCompiler_N) __oob($t9);
__st64($__astroCompiler_M, $t9, $t10);
C11462::f11462(($l2 + 40) & 0xFFFFFFFF, $l3);
do {
$t11 = C10456::f10456(($l2 + 40) & 0xFFFFFFFF);
$l5 = $t11;
$t12 = $l5;
if ($t12) { break 1; }
$t13 = $l0; $t14 = 4294967293; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
$__astroCompiler_M[$t13] = chr($t14 & 255); $__astroCompiler_M[$t13 + 1] = chr(($t14 >> 8) & 255); $__astroCompiler_M[$t13 + 2] = chr(($t14 >> 16) & 255); $__astroCompiler_M[$t13 + 3] = chr(($t14 >> 24) & 255);
break 3;
} while (false);
do {
$t15 = $l5; if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
$l6 = unpack('V', $__astroCompiler_M, $t15)[1];
$l6 = (($l6 > 1)) ? (($l6 + 4294967294) & 0xFFFFFFFF) : 9;
$t16 = ($l6 > 30);
if ($t16) { break 1; }
$t17 = ((1 << ($l6 & 31)) & 0xFFFFFFFF) & 1073753088;
if ($t17) { continue 2; }
} while (false);
break;
}
do {
do {
do {
$t18 = $l6;
if ($t18 === 0) { break 2; } elseif ($t18 === 1) { break 3; } else { break 1; }
} while (false);
C7582::f7582(($l2 + 40) & 0xFFFFFFFF, $l5);
$t19 = $l2 + 64; $t20 = ($l2 + 24) & 0xFFFFFFFF; if ($t19 < 0 || $t19 + 4 > $__astroCompiler_N) __oob($t19);
$__astroCompiler_M[$t19] = chr($t20 & 255); $__astroCompiler_M[$t19 + 1] = chr(($t20 >> 8) & 255); $__astroCompiler_M[$t19 + 2] = chr(($t20 >> 16) & 255); $__astroCompiler_M[$t19 + 3] = chr(($t20 >> 24) & 255);
C9742::f9742(($l2 + 140) & 0xFFFFFFFF, $l3, 4, 0, ($l2 + 40) & 0xFFFFFFFF);
do {
do {
$t21 = $l2 + 140; if ($t21 < 0 || $t21 + 4 > $__astroCompiler_N) __oob($t21);
$l5 = unpack('V', $__astroCompiler_M, $t21)[1];
$t22 = ($l5 === 4294967294);
if ($t22) { break 1; }
$t23 = $l2 + 144; if ($t23 < 0 || $t23 + 8 > $__astroCompiler_N) __oob($t23);
$t24 = $l2 + 40; $t25 = unpack('P', $__astroCompiler_M, $t23)[1]; if ($t24 < 0 || $t24 + 8 > $__astroCompiler_N) __oob($t24);
__st64($__astroCompiler_M, $t24, $t25);
$t26 = $l2 + 152; if ($t26 < 0 || $t26 + 8 > $__astroCompiler_N) __oob($t26);
$t27 = $l2 + 48; $t28 = unpack('P', $__astroCompiler_M, $t26)[1]; if ($t27 < 0 || $t27 + 8 > $__astroCompiler_N) __oob($t27);
__st64($__astroCompiler_M, $t27, $t28);
$t29 = $l2 + 160; if ($t29 < 0 || $t29 + 8 > $__astroCompiler_N) __oob($t29);
$t30 = $l2 + 56; $t31 = unpack('P', $__astroCompiler_M, $t29)[1]; if ($t30 < 0 || $t30 + 8 > $__astroCompiler_N) __oob($t30);
__st64($__astroCompiler_M, $t30, $t31);
$t32 = $l3; if ($t32 < 0 || $t32 + 4 > $__astroCompiler_N) __oob($t32);
$l6 = unpack('V', $__astroCompiler_M, $t32)[1];
$t33 = $l6 + 12; if ($t33 < 0 || $t33 + 4 > $__astroCompiler_N) __oob($t33);
$t34 = $l2 + 24; if ($t34 < 0 || $t34 + 4 > $__astroCompiler_N) __oob($t34);
$l1 = unpack('V', $__astroCompiler_M, $t34)[1];
$l3 = ((unpack('V', $__astroCompiler_M, $t33)[1]) + $l1) & 0xFFFFFFFF;
$t35 = $l6 + 20; if ($t35 < 0 || $t35 + 4 > $__astroCompiler_N) __oob($t35);
$l6 = ((unpack('V', $__astroCompiler_M, $t35)[1]) - $l1) & 0xFFFFFFFF;
$t36 = $l2 + 168; if ($t36 < 0 || $t36 + 8 > $__astroCompiler_N) __oob($t36);
$l7 = unpack('P', $__astroCompiler_M, $t36)[1];
break 2;
} while (false);
$t37 = $l2 + 160; if ($t37 < 0 || $t37 + 8 > $__astroCompiler_N) __oob($t37);
$t38 = $l2 + 56; $t39 = unpack('P', $__astroCompiler_M, $t37)[1]; if ($t38 < 0 || $t38 + 8 > $__astroCompiler_N) __oob($t38);
__st64($__astroCompiler_M, $t38, $t39);
$t40 = $l2 + 152; if ($t40 < 0 || $t40 + 8 > $__astroCompiler_N) __oob($t40);
$t41 = $l2 + 48; $t42 = unpack('P', $__astroCompiler_M, $t40)[1]; if ($t41 < 0 || $t41 + 8 > $__astroCompiler_N) __oob($t41);
__st64($__astroCompiler_M, $t41, $t42);
$t43 = $l2 + 144; if ($t43 < 0 || $t43 + 8 > $__astroCompiler_N) __oob($t43);
$t44 = $l2 + 40; $t45 = unpack('P', $__astroCompiler_M, $t43)[1]; if ($t44 < 0 || $t44 + 8 > $__astroCompiler_N) __oob($t44);
__st64($__astroCompiler_M, $t44, $t45);
} while (false);
$t46 = $l0; $t47 = $l5; if ($t46 < 0 || $t46 + 4 > $__astroCompiler_N) __oob($t46);
$__astroCompiler_M[$t46] = chr($t47 & 255); $__astroCompiler_M[$t46 + 1] = chr(($t47 >> 8) & 255); $__astroCompiler_M[$t46 + 2] = chr(($t47 >> 16) & 255); $__astroCompiler_M[$t46 + 3] = chr(($t47 >> 24) & 255);
$t48 = $l2 + 40; if ($t48 < 0 || $t48 + 8 > $__astroCompiler_N) __oob($t48);
$t49 = $l0 + 4; $t50 = unpack('P', $__astroCompiler_M, $t48)[1]; if ($t49 < 0 || $t49 + 8 > $__astroCompiler_N) __oob($t49);
__st64($__astroCompiler_M, $t49, $t50);
$t51 = $l2 + 48; if ($t51 < 0 || $t51 + 8 > $__astroCompiler_N) __oob($t51);
$t52 = $l0 + 12; $t53 = unpack('P', $__astroCompiler_M, $t51)[1]; if ($t52 < 0 || $t52 + 8 > $__astroCompiler_N) __oob($t52);
__st64($__astroCompiler_M, $t52, $t53);
$t54 = $l2 + 56; if ($t54 < 0 || $t54 + 8 > $__astroCompiler_N) __oob($t54);
$t55 = $l0 + 20; $t56 = unpack('P', $__astroCompiler_M, $t54)[1]; if ($t55 < 0 || $t55 + 8 > $__astroCompiler_N) __oob($t55);
__st64($__astroCompiler_M, $t55, $t56);
$t57 = $l0 + 40; $t58 = $l6; if ($t57 < 0 || $t57 + 4 > $__astroCompiler_N) __oob($t57);
$__astroCompiler_M[$t57] = chr($t58 & 255); $__astroCompiler_M[$t57 + 1] = chr(($t58 >> 8) & 255); $__astroCompiler_M[$t57 + 2] = chr(($t58 >> 16) & 255); $__astroCompiler_M[$t57 + 3] = chr(($t58 >> 24) & 255);
$t59 = $l0 + 36; $t60 = $l3; if ($t59 < 0 || $t59 + 4 > $__astroCompiler_N) __oob($t59);
$__astroCompiler_M[$t59] = chr($t60 & 255); $__astroCompiler_M[$t59 + 1] = chr(($t60 >> 8) & 255); $__astroCompiler_M[$t59 + 2] = chr(($t60 >> 16) & 255); $__astroCompiler_M[$t59 + 3] = chr(($t60 >> 24) & 255);
$t61 = $l0 + 28; $t62 = $l7; if ($t61 < 0 || $t61 + 8 > $__astroCompiler_N) __oob($t61);
__st64($__astroCompiler_M, $t61, $t62);
break 3;
} while (false);
C7514::f7514(($l2 + 8) & 0xFFFFFFFF, ($l5 + 4) & 0xFFFFFFFF);
$t63 = $l2 + 8; if ($t63 < 0 || $t63 + 8 > $__astroCompiler_N) __oob($t63);
$l7 = unpack('P', $__astroCompiler_M, $t63)[1];
$t64 = $l2 + 76; $t65 = ($l1 + 4) & 0xFFFFFFFF; if ($t64 < 0 || $t64 + 4 > $__astroCompiler_N) __oob($t64);
$__astroCompiler_M[$t64] = chr($t65 & 255); $__astroCompiler_M[$t64 + 1] = chr(($t65 >> 8) & 255); $__astroCompiler_M[$t64 + 2] = chr(($t65 >> 16) & 255); $__astroCompiler_M[$t64 + 3] = chr(($t65 >> 24) & 255);
$t66 = $l2 + 44; $t67 = $l7; if ($t66 < 0 || $t66 + 8 > $__astroCompiler_N) __oob($t66);
__st64($__astroCompiler_M, $t66, $t67);
$t68 = $l2 + 52; $t69 = ($l2 + 24) & 0xFFFFFFFF; if ($t68 < 0 || $t68 + 4 > $__astroCompiler_N) __oob($t68);
$__astroCompiler_M[$t68] = chr($t69 & 255); $__astroCompiler_M[$t68 + 1] = chr(($t69 >> 8) & 255); $__astroCompiler_M[$t68 + 2] = chr(($t69 >> 16) & 255); $__astroCompiler_M[$t68 + 3] = chr(($t69 >> 24) & 255);
$t70 = $l2 + 40; $t71 = ($l2 + 76) & 0xFFFFFFFF; if ($t70 < 0 || $t70 + 4 > $__astroCompiler_N) __oob($t70);
$__astroCompiler_M[$t70] = chr($t71 & 255); $__astroCompiler_M[$t70 + 1] = chr(($t71 >> 8) & 255); $__astroCompiler_M[$t70 + 2] = chr(($t71 >> 16) & 255); $__astroCompiler_M[$t70 + 3] = chr(($t71 >> 24) & 255);
C9746::f9746(($l2 + 104) & 0xFFFFFFFF, $l3, 4, 0, ($l2 + 40) & 0xFFFFFFFF);
do {
do {
$t72 = $l2 + 104; if ($t72 < 0 || $t72 + 4 > $__astroCompiler_N) __oob($t72);
$l3 = unpack('V', $__astroCompiler_M, $t72)[1];
$t73 = ($l3 !== 4294967294);
if ($t73) { break 1; }
break 2;
} while (false);
$t74 = $l2 + 132; if ($t74 < 0 || $t74 + 8 > $__astroCompiler_N) __oob($t74);
$l7 = unpack('P', $__astroCompiler_M, $t74)[1];
$t75 = $l1; if ($t75 < 0 || $t75 + 4 > $__astroCompiler_N) __oob($t75);
$t76 = (unpack('V', $__astroCompiler_M, $t75)[1]); if ($t76 < 0 || $t76 + 4 > $__astroCompiler_N) __oob($t76);
$l5 = unpack('V', $__astroCompiler_M, $t76)[1];
$t77 = $l5 + 12; if ($t77 < 0 || $t77 + 4 > $__astroCompiler_N) __oob($t77);
$t78 = $l2 + 24; if ($t78 < 0 || $t78 + 4 > $__astroCompiler_N) __oob($t78);
$l1 = unpack('V', $__astroCompiler_M, $t78)[1];
$l6 = ((unpack('V', $__astroCompiler_M, $t77)[1]) + $l1) & 0xFFFFFFFF;
$t79 = $l5 + 20; if ($t79 < 0 || $t79 + 4 > $__astroCompiler_N) __oob($t79);
$l5 = ((unpack('V', $__astroCompiler_M, $t79)[1]) - $l1) & 0xFFFFFFFF;
} while (false);
$t80 = $l0; $t81 = $l3; if ($t80 < 0 || $t80 + 4 > $__astroCompiler_N) __oob($t80);
$__astroCompiler_M[$t80] = chr($t81 & 255); $__astroCompiler_M[$t80 + 1] = chr(($t81 >> 8) & 255); $__astroCompiler_M[$t80 + 2] = chr(($t81 >> 16) & 255); $__astroCompiler_M[$t80 + 3] = chr(($t81 >> 24) & 255);
$t82 = $l0 + 40; $t83 = $l5; if ($t82 < 0 || $t82 + 4 > $__astroCompiler_N) __oob($t82);
$__astroCompiler_M[$t82] = chr($t83 & 255); $__astroCompiler_M[$t82 + 1] = chr(($t83 >> 8) & 255); $__astroCompiler_M[$t82 + 2] = chr(($t83 >> 16) & 255); $__astroCompiler_M[$t82 + 3] = chr(($t83 >> 24) & 255);
$t84 = $l0 + 36; $t85 = $l6; if ($t84 < 0 || $t84 + 4 > $__astroCompiler_N) __oob($t84);
$__astroCompiler_M[$t84] = chr($t85 & 255); $__astroCompiler_M[$t84 + 1] = chr(($t85 >> 8) & 255); $__astroCompiler_M[$t84 + 2] = chr(($t85 >> 16) & 255); $__astroCompiler_M[$t84 + 3] = chr(($t85 >> 24) & 255);
$t86 = $l0 + 28; $t87 = $l7; if ($t86 < 0 || $t86 + 8 > $__astroCompiler_N) __oob($t86);
__st64($__astroCompiler_M, $t86, $t87);
$t88 = $l4; if ($t88 < 0 || $t88 + 8 > $__astroCompiler_N) __oob($t88);
$t89 = $l0 + 4; $t90 = unpack('P', $__astroCompiler_M, $t88)[1]; if ($t89 < 0 || $t89 + 8 > $__astroCompiler_N) __oob($t89);
__st64($__astroCompiler_M, $t89, $t90);
$t91 = $l4 + 8; if ($t91 < 0 || $t91 + 8 > $__astroCompiler_N) __oob($t91);
$t92 = $l0 + 12; $t93 = unpack('P', $__astroCompiler_M, $t91)[1]; if ($t92 < 0 || $t92 + 8 > $__astroCompiler_N) __oob($t92);
__st64($__astroCompiler_M, $t92, $t93);
$t94 = $l4 + 16; if ($t94 < 0 || $t94 + 8 > $__astroCompiler_N) __oob($t94);
$t95 = $l0 + 20; $t96 = unpack('P', $__astroCompiler_M, $t94)[1]; if ($t95 < 0 || $t95 + 8 > $__astroCompiler_N) __oob($t95);
__st64($__astroCompiler_M, $t95, $t96);
break 2;
} while (false);
C7514::f7514(($l2 + 16) & 0xFFFFFFFF, ($l5 + 4) & 0xFFFFFFFF);
$t97 = $l2 + 16; if ($t97 < 0 || $t97 + 4 > $__astroCompiler_N) __oob($t97);
$t98 = $l2 + 20; if ($t98 < 0 || $t98 + 4 > $__astroCompiler_N) __oob($t98);
$t99 = $l1 + 4; if ($t99 < 0 || $t99 + 4 > $__astroCompiler_N) __oob($t99);
C9709::f9709($l0, ($l2 + 24) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t97)[1], unpack('V', $__astroCompiler_M, $t98)[1], $l3, unpack('V', $__astroCompiler_M, $t99)[1]);
} while (false);
$__astroCompiler_G0 = ($l2 + 176) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
