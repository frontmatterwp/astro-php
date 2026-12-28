<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C1626 {
public static function f1626($l0, $l1, $l2) {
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
$l9 = 0;
$l3 = ($__astroCompiler_G0 - 80) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l3;
do {
$t0 = $l0 + 476; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$t1 = ((unpack('V', $__astroCompiler_M, $t0)[1]) === 4294967295);
if ($t1) { break 1; }
C3246::f3246(($l0 + 476) & 0xFFFFFFFF, $l1, $l2);
} while (false);
do {
$t2 = $l0 + 848; if ($t2 < 0 || $t2 + 1 > $__astroCompiler_N) __oob($t2);
$t3 = ((ord($__astroCompiler_M[$t2])) !== 1);
if ($t3) { break 1; }
do {
do {
do {
$t4 = $l1; if ($t4 < 0 || $t4 + 1 > $__astroCompiler_N) __oob($t4);
$l4 = ord($__astroCompiler_M[$t4]);
$t5 = ($l4 + 4294967230) & 0xFFFFFFFF;
if ($t5 === 0) { break 2; } elseif ($t5 === 1) { break 3; } else { break 1; }
} while (false);
$t6 = ($l4 !== 34);
if ($t6) { break 3; }
$t7 = $l0 + 812; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$l4 = unpack('V', $__astroCompiler_M, $t7)[1];
$t8 = $l0 + 812; $t9 = 0; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$__astroCompiler_M[$t8] = chr($t9 & 255); $__astroCompiler_M[$t8 + 1] = chr(($t9 >> 8) & 255); $__astroCompiler_M[$t8 + 2] = chr(($t9 >> 16) & 255); $__astroCompiler_M[$t8 + 3] = chr(($t9 >> 24) & 255);
$t10 = ($l4 === 0);
if ($t10) { break 3; }
$t11 = $l3 + 40; $t12 = $l4; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$__astroCompiler_M[$t11] = chr($t12 & 255); $__astroCompiler_M[$t11 + 1] = chr(($t12 >> 8) & 255); $__astroCompiler_M[$t11 + 2] = chr(($t12 >> 16) & 255); $__astroCompiler_M[$t11 + 3] = chr(($t12 >> 24) & 255);
$t13 = $l0 + 816; if ($t13 < 0 || $t13 + 8 > $__astroCompiler_N) __oob($t13);
$t14 = $l3 + 44; $t15 = unpack('P', $__astroCompiler_M, $t13)[1]; if ($t14 < 0 || $t14 + 8 > $__astroCompiler_N) __oob($t14);
__st64($__astroCompiler_M, $t14, $t15);
$t16 = $l0 + 824; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
$t17 = $l3 + 52; $t18 = unpack('V', $__astroCompiler_M, $t16)[1]; if ($t17 < 0 || $t17 + 4 > $__astroCompiler_N) __oob($t17);
$__astroCompiler_M[$t17] = chr($t18 & 255); $__astroCompiler_M[$t17 + 1] = chr(($t18 >> 8) & 255); $__astroCompiler_M[$t17 + 2] = chr(($t18 >> 16) & 255); $__astroCompiler_M[$t17 + 3] = chr(($t18 >> 24) & 255);
$t19 = $l0 + 836; if ($t19 < 0 || $t19 + 8 > $__astroCompiler_N) __oob($t19);
$t20 = $l3 + 64; $t21 = unpack('P', $__astroCompiler_M, $t19)[1]; if ($t20 < 0 || $t20 + 8 > $__astroCompiler_N) __oob($t20);
__st64($__astroCompiler_M, $t20, $t21);
$t22 = $l0 + 828; if ($t22 < 0 || $t22 + 8 > $__astroCompiler_N) __oob($t22);
$l9 = unpack('P', $__astroCompiler_M, $t22)[1];
$t23 = $l3 + 56; $t24 = $l9; if ($t23 < 0 || $t23 + 8 > $__astroCompiler_N) __oob($t23);
__st64($__astroCompiler_M, $t23, $t24);
$t25 = $l1 + 4; if ($t25 < 0 || $t25 + 4 > $__astroCompiler_N) __oob($t25);
C3013::f3013($l3, unpack('V', $__astroCompiler_M, $t25)[1], ($l3 + 40) & 0xFFFFFFFF, (($l9 & 0xFFFFFFFF)) ? (($l3 + 56) & 0xFFFFFFFF) : 0, $l2);
$t26 = $l3 + 4; if ($t26 < 0 || $t26 + 4 > $__astroCompiler_N) __oob($t26);
$l4 = unpack('V', $__astroCompiler_M, $t26)[1];
$t27 = $l3 + 76; $t28 = $l4; if ($t27 < 0 || $t27 + 4 > $__astroCompiler_N) __oob($t27);
$__astroCompiler_M[$t27] = chr($t28 & 255); $__astroCompiler_M[$t27 + 1] = chr(($t28 >> 8) & 255); $__astroCompiler_M[$t27 + 2] = chr(($t28 >> 16) & 255); $__astroCompiler_M[$t27 + 3] = chr(($t28 >> 24) & 255);
$t29 = $l3; if ($t29 < 0 || $t29 + 1 > $__astroCompiler_N) __oob($t29);
$l5 = ord($__astroCompiler_M[$t29]);
$t30 = $l3 + 72; $t31 = $l5; if ($t30 < 0 || $t30 + 1 > $__astroCompiler_N) __oob($t30);
$__astroCompiler_M[$t30] = chr($t31 & 255);
C1319::f1319(($l2 + 128) & 0xFFFFFFFF, $l1, ($l3 + 72) & 0xFFFFFFFF);
$t32 = $l1 + 4; $t33 = $l4; if ($t32 < 0 || $t32 + 4 > $__astroCompiler_N) __oob($t32);
$__astroCompiler_M[$t32] = chr($t33 & 255); $__astroCompiler_M[$t32 + 1] = chr(($t33 >> 8) & 255); $__astroCompiler_M[$t32 + 2] = chr(($t33 >> 16) & 255); $__astroCompiler_M[$t32 + 3] = chr(($t33 >> 24) & 255);
$t34 = $l1; $t35 = $l5; if ($t34 < 0 || $t34 + 1 > $__astroCompiler_N) __oob($t34);
$__astroCompiler_M[$t34] = chr($t35 & 255);
break 3;
} while (false);
$t36 = $l1 + 4; if ($t36 < 0 || $t36 + 4 > $__astroCompiler_N) __oob($t36);
$l4 = unpack('V', $__astroCompiler_M, $t36)[1];
$t37 = $l4 + 8; if ($t37 < 0 || $t37 + 1 > $__astroCompiler_N) __oob($t37);
$t38 = ((ord($__astroCompiler_M[$t37])) !== 65);
if ($t38) { break 2; }
$t39 = $l0 + 812; if ($t39 < 0 || $t39 + 4 > $__astroCompiler_N) __oob($t39);
$l5 = unpack('V', $__astroCompiler_M, $t39)[1];
$t40 = $l0 + 812; $t41 = 0; if ($t40 < 0 || $t40 + 4 > $__astroCompiler_N) __oob($t40);
$__astroCompiler_M[$t40] = chr($t41 & 255); $__astroCompiler_M[$t40 + 1] = chr(($t41 >> 8) & 255); $__astroCompiler_M[$t40 + 2] = chr(($t41 >> 16) & 255); $__astroCompiler_M[$t40 + 3] = chr(($t41 >> 24) & 255);
$t42 = ($l5 === 0);
if ($t42) { break 2; }
$t43 = $l3 + 40; $t44 = $l5; if ($t43 < 0 || $t43 + 4 > $__astroCompiler_N) __oob($t43);
$__astroCompiler_M[$t43] = chr($t44 & 255); $__astroCompiler_M[$t43 + 1] = chr(($t44 >> 8) & 255); $__astroCompiler_M[$t43 + 2] = chr(($t44 >> 16) & 255); $__astroCompiler_M[$t43 + 3] = chr(($t44 >> 24) & 255);
$t45 = $l0 + 816; if ($t45 < 0 || $t45 + 8 > $__astroCompiler_N) __oob($t45);
$t46 = $l3 + 44; $t47 = unpack('P', $__astroCompiler_M, $t45)[1]; if ($t46 < 0 || $t46 + 8 > $__astroCompiler_N) __oob($t46);
__st64($__astroCompiler_M, $t46, $t47);
$t48 = $l0 + 824; if ($t48 < 0 || $t48 + 4 > $__astroCompiler_N) __oob($t48);
$t49 = $l3 + 52; $t50 = unpack('V', $__astroCompiler_M, $t48)[1]; if ($t49 < 0 || $t49 + 4 > $__astroCompiler_N) __oob($t49);
$__astroCompiler_M[$t49] = chr($t50 & 255); $__astroCompiler_M[$t49 + 1] = chr(($t50 >> 8) & 255); $__astroCompiler_M[$t49 + 2] = chr(($t50 >> 16) & 255); $__astroCompiler_M[$t49 + 3] = chr(($t50 >> 24) & 255);
$t51 = $l0 + 836; if ($t51 < 0 || $t51 + 8 > $__astroCompiler_N) __oob($t51);
$t52 = $l3 + 64; $t53 = unpack('P', $__astroCompiler_M, $t51)[1]; if ($t52 < 0 || $t52 + 8 > $__astroCompiler_N) __oob($t52);
__st64($__astroCompiler_M, $t52, $t53);
$t54 = $l0 + 828; if ($t54 < 0 || $t54 + 8 > $__astroCompiler_N) __oob($t54);
$l9 = unpack('P', $__astroCompiler_M, $t54)[1];
$t55 = $l3 + 56; $t56 = $l9; if ($t55 < 0 || $t55 + 8 > $__astroCompiler_N) __oob($t55);
__st64($__astroCompiler_M, $t55, $t56);
$t57 = $l4 + 12; if ($t57 < 0 || $t57 + 4 > $__astroCompiler_N) __oob($t57);
C3013::f3013(($l3 + 16) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t57)[1], ($l3 + 40) & 0xFFFFFFFF, (($l9 & 0xFFFFFFFF)) ? (($l3 + 56) & 0xFFFFFFFF) : 0, $l2);
$t58 = $l3 + 20; if ($t58 < 0 || $t58 + 4 > $__astroCompiler_N) __oob($t58);
$l4 = unpack('V', $__astroCompiler_M, $t58)[1];
$t59 = $l3 + 76; $t60 = $l4; if ($t59 < 0 || $t59 + 4 > $__astroCompiler_N) __oob($t59);
$__astroCompiler_M[$t59] = chr($t60 & 255); $__astroCompiler_M[$t59 + 1] = chr(($t60 >> 8) & 255); $__astroCompiler_M[$t59 + 2] = chr(($t60 >> 16) & 255); $__astroCompiler_M[$t59 + 3] = chr(($t60 >> 24) & 255);
$t61 = $l3 + 16; if ($t61 < 0 || $t61 + 1 > $__astroCompiler_N) __oob($t61);
$l5 = ord($__astroCompiler_M[$t61]);
$t62 = $l3 + 72; $t63 = $l5; if ($t62 < 0 || $t62 + 1 > $__astroCompiler_N) __oob($t62);
$__astroCompiler_M[$t62] = chr($t63 & 255);
C3018::f3018(($l3 + 8) & 0xFFFFFFFF, ($l3 + 40) & 0xFFFFFFFF, $l2);
$t64 = $l3 + 12; if ($t64 < 0 || $t64 + 4 > $__astroCompiler_N) __oob($t64);
$l6 = unpack('V', $__astroCompiler_M, $t64)[1];
$t65 = $l3 + 8; if ($t65 < 0 || $t65 + 1 > $__astroCompiler_N) __oob($t65);
$l7 = ord($__astroCompiler_M[$t65]);
$l8 = ($l2 + 128) & 0xFFFFFFFF;
C1319::f1319($l8, $l1, ($l3 + 72) & 0xFFFFFFFF);
C1318::f1318($l8, $l4, $l7, $l6);
$t66 = $l1 + 4; $t67 = $l4; if ($t66 < 0 || $t66 + 4 > $__astroCompiler_N) __oob($t66);
$__astroCompiler_M[$t66] = chr($t67 & 255); $__astroCompiler_M[$t66 + 1] = chr(($t67 >> 8) & 255); $__astroCompiler_M[$t66 + 2] = chr(($t67 >> 16) & 255); $__astroCompiler_M[$t66 + 3] = chr(($t67 >> 24) & 255);
$t68 = $l1; $t69 = $l5; if ($t68 < 0 || $t68 + 1 > $__astroCompiler_N) __oob($t68);
$__astroCompiler_M[$t68] = chr($t69 & 255);
break 2;
} while (false);
$t70 = $l1 + 4; if ($t70 < 0 || $t70 + 4 > $__astroCompiler_N) __oob($t70);
$l4 = unpack('V', $__astroCompiler_M, $t70)[1];
$t71 = $l4 + 8; if ($t71 < 0 || $t71 + 1 > $__astroCompiler_N) __oob($t71);
$t72 = ((ord($__astroCompiler_M[$t71])) !== 34);
if ($t72) { break 1; }
$t73 = $l0 + 812; if ($t73 < 0 || $t73 + 4 > $__astroCompiler_N) __oob($t73);
$l5 = unpack('V', $__astroCompiler_M, $t73)[1];
$t74 = $l0 + 812; $t75 = 0; if ($t74 < 0 || $t74 + 4 > $__astroCompiler_N) __oob($t74);
$__astroCompiler_M[$t74] = chr($t75 & 255); $__astroCompiler_M[$t74 + 1] = chr(($t75 >> 8) & 255); $__astroCompiler_M[$t74 + 2] = chr(($t75 >> 16) & 255); $__astroCompiler_M[$t74 + 3] = chr(($t75 >> 24) & 255);
$t76 = ($l5 === 0);
if ($t76) { break 1; }
$t77 = $l3 + 40; $t78 = $l5; if ($t77 < 0 || $t77 + 4 > $__astroCompiler_N) __oob($t77);
$__astroCompiler_M[$t77] = chr($t78 & 255); $__astroCompiler_M[$t77 + 1] = chr(($t78 >> 8) & 255); $__astroCompiler_M[$t77 + 2] = chr(($t78 >> 16) & 255); $__astroCompiler_M[$t77 + 3] = chr(($t78 >> 24) & 255);
$t79 = $l0 + 816; if ($t79 < 0 || $t79 + 8 > $__astroCompiler_N) __oob($t79);
$t80 = $l3 + 44; $t81 = unpack('P', $__astroCompiler_M, $t79)[1]; if ($t80 < 0 || $t80 + 8 > $__astroCompiler_N) __oob($t80);
__st64($__astroCompiler_M, $t80, $t81);
$t82 = $l0 + 824; if ($t82 < 0 || $t82 + 4 > $__astroCompiler_N) __oob($t82);
$t83 = $l3 + 52; $t84 = unpack('V', $__astroCompiler_M, $t82)[1]; if ($t83 < 0 || $t83 + 4 > $__astroCompiler_N) __oob($t83);
$__astroCompiler_M[$t83] = chr($t84 & 255); $__astroCompiler_M[$t83 + 1] = chr(($t84 >> 8) & 255); $__astroCompiler_M[$t83 + 2] = chr(($t84 >> 16) & 255); $__astroCompiler_M[$t83 + 3] = chr(($t84 >> 24) & 255);
$t85 = $l0 + 836; if ($t85 < 0 || $t85 + 8 > $__astroCompiler_N) __oob($t85);
$t86 = $l3 + 64; $t87 = unpack('P', $__astroCompiler_M, $t85)[1]; if ($t86 < 0 || $t86 + 8 > $__astroCompiler_N) __oob($t86);
__st64($__astroCompiler_M, $t86, $t87);
$t88 = $l0 + 828; if ($t88 < 0 || $t88 + 8 > $__astroCompiler_N) __oob($t88);
$l9 = unpack('P', $__astroCompiler_M, $t88)[1];
$t89 = $l3 + 56; $t90 = $l9; if ($t89 < 0 || $t89 + 8 > $__astroCompiler_N) __oob($t89);
__st64($__astroCompiler_M, $t89, $t90);
$t91 = $l4 + 12; if ($t91 < 0 || $t91 + 4 > $__astroCompiler_N) __oob($t91);
C3013::f3013(($l3 + 32) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t91)[1], ($l3 + 40) & 0xFFFFFFFF, (($l9 & 0xFFFFFFFF)) ? (($l3 + 56) & 0xFFFFFFFF) : 0, $l2);
$t92 = $l3 + 36; if ($t92 < 0 || $t92 + 4 > $__astroCompiler_N) __oob($t92);
$l4 = unpack('V', $__astroCompiler_M, $t92)[1];
$t93 = $l3 + 76; $t94 = $l4; if ($t93 < 0 || $t93 + 4 > $__astroCompiler_N) __oob($t93);
$__astroCompiler_M[$t93] = chr($t94 & 255); $__astroCompiler_M[$t93 + 1] = chr(($t94 >> 8) & 255); $__astroCompiler_M[$t93 + 2] = chr(($t94 >> 16) & 255); $__astroCompiler_M[$t93 + 3] = chr(($t94 >> 24) & 255);
$t95 = $l3 + 32; if ($t95 < 0 || $t95 + 1 > $__astroCompiler_N) __oob($t95);
$l5 = ord($__astroCompiler_M[$t95]);
$t96 = $l3 + 72; $t97 = $l5; if ($t96 < 0 || $t96 + 1 > $__astroCompiler_N) __oob($t96);
$__astroCompiler_M[$t96] = chr($t97 & 255);
C3017::f3017(($l3 + 24) & 0xFFFFFFFF, ($l3 + 40) & 0xFFFFFFFF, $l2);
$t98 = $l3 + 28; if ($t98 < 0 || $t98 + 4 > $__astroCompiler_N) __oob($t98);
$l6 = unpack('V', $__astroCompiler_M, $t98)[1];
$t99 = $l3 + 24; if ($t99 < 0 || $t99 + 1 > $__astroCompiler_N) __oob($t99);
$l7 = ord($__astroCompiler_M[$t99]);
$l8 = ($l2 + 128) & 0xFFFFFFFF;
C1319::f1319($l8, $l1, ($l3 + 72) & 0xFFFFFFFF);
C1318::f1318($l8, $l4, $l7, $l6);
$t100 = $l1 + 4; $t101 = $l4; if ($t100 < 0 || $t100 + 4 > $__astroCompiler_N) __oob($t100);
$__astroCompiler_M[$t100] = chr($t101 & 255); $__astroCompiler_M[$t100 + 1] = chr(($t101 >> 8) & 255); $__astroCompiler_M[$t100 + 2] = chr(($t101 >> 16) & 255); $__astroCompiler_M[$t100 + 3] = chr(($t101 >> 24) & 255);
$t102 = $l1; $t103 = $l5; if ($t102 < 0 || $t102 + 1 > $__astroCompiler_N) __oob($t102);
$__astroCompiler_M[$t102] = chr($t103 & 255);
} while (false);
C3247::f3247(($l0 + 456) & 0xFFFFFFFF, $l1, $l2);
C3248::f3248(($l0 + 984) & 0xFFFFFFFF, $l1, $l2);
$__astroCompiler_G0 = ($l3 + 80) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
