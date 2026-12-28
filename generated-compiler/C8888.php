<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C8888 {
public static function f8888($l0, $l1, $l2, $l3) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l4 = 0;
$l5 = 0;
$l6 = 0.0;
$l7 = 0.0;
$l8 = 0.0;
$l9 = 0.0;
$l10 = 0;
$l4 = ($__astroCompiler_G0 - 64) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l4;
$t0 = $l1; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$t1 = (unpack('V', $__astroCompiler_M, $t0)[1]); if ($t1 < 0 || $t1 + 1 > $__astroCompiler_N) __oob($t1);
C10021::f10021(($l4 + 28) & 0xFFFFFFFF, $l2, $l3, ord($__astroCompiler_M[$t1]));
$t2 = $l4 + 44; if ($t2 < 0 || $t2 + 1 > $__astroCompiler_N) __oob($t2);
$l1 = ord($__astroCompiler_M[$t2]);
$t3 = $l4 + 40; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$l6 = unpack('g', $__astroCompiler_M, $t3)[1];
$t4 = $l4 + 36; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$l7 = unpack('g', $__astroCompiler_M, $t4)[1];
$t5 = $l4 + 32; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$l8 = unpack('g', $__astroCompiler_M, $t5)[1];
do {
do {
$t6 = $l4 + 28; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$l5 = unpack('V', $__astroCompiler_M, $t6)[1];
$t7 = ($l5 === 4294967294);
if ($t7) { break 1; }
$t8 = $l4 + 60; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$t9 = $l4 + 23; $t10 = unpack('V', $__astroCompiler_M, $t8)[1]; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$__astroCompiler_M[$t9] = chr($t10 & 255); $__astroCompiler_M[$t9 + 1] = chr(($t10 >> 8) & 255); $__astroCompiler_M[$t9 + 2] = chr(($t10 >> 16) & 255); $__astroCompiler_M[$t9 + 3] = chr(($t10 >> 24) & 255);
$t11 = $l4 + 53; if ($t11 < 0 || $t11 + 8 > $__astroCompiler_N) __oob($t11);
$t12 = $l4 + 16; $t13 = unpack('P', $__astroCompiler_M, $t11)[1]; if ($t12 < 0 || $t12 + 8 > $__astroCompiler_N) __oob($t12);
__st64($__astroCompiler_M, $t12, $t13);
$t14 = $l4 + 45; if ($t14 < 0 || $t14 + 8 > $__astroCompiler_N) __oob($t14);
$l10 = unpack('P', $__astroCompiler_M, $t14)[1];
$t15 = $l4 + 8; $t16 = $l10; if ($t15 < 0 || $t15 + 8 > $__astroCompiler_N) __oob($t15);
__st64($__astroCompiler_M, $t15, $t16);
$t17 = $l4 + 23; if ($t17 < 0 || $t17 + 4 > $__astroCompiler_N) __oob($t17);
$t18 = $l0 + 32; $t19 = unpack('V', $__astroCompiler_M, $t17)[1]; if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
$__astroCompiler_M[$t18] = chr($t19 & 255); $__astroCompiler_M[$t18 + 1] = chr(($t19 >> 8) & 255); $__astroCompiler_M[$t18 + 2] = chr(($t19 >> 16) & 255); $__astroCompiler_M[$t18 + 3] = chr(($t19 >> 24) & 255);
$t20 = $l4 + 16; if ($t20 < 0 || $t20 + 8 > $__astroCompiler_N) __oob($t20);
$t21 = $l0 + 25; $t22 = unpack('P', $__astroCompiler_M, $t20)[1]; if ($t21 < 0 || $t21 + 8 > $__astroCompiler_N) __oob($t21);
__st64($__astroCompiler_M, $t21, $t22);
$t23 = $l0 + 17; $t24 = $l10; if ($t23 < 0 || $t23 + 8 > $__astroCompiler_N) __oob($t23);
__st64($__astroCompiler_M, $t23, $t24);
$t25 = $l0 + 16; $t26 = $l1; if ($t25 < 0 || $t25 + 1 > $__astroCompiler_N) __oob($t25);
$__astroCompiler_M[$t25] = chr($t26 & 255);
$t27 = $l0 + 12; $t28 = $l6; if ($t27 < 0 || $t27 + 4 > $__astroCompiler_N) __oob($t27);
__stb($__astroCompiler_M, $t27, pack('g', $t28));
$t29 = $l0 + 8; $t30 = $l7; if ($t29 < 0 || $t29 + 4 > $__astroCompiler_N) __oob($t29);
__stb($__astroCompiler_M, $t29, pack('g', $t30));
$t31 = $l0 + 4; $t32 = $l8; if ($t31 < 0 || $t31 + 4 > $__astroCompiler_N) __oob($t31);
__stb($__astroCompiler_M, $t31, pack('g', $t32));
$t33 = $l0; $t34 = $l5; if ($t33 < 0 || $t33 + 4 > $__astroCompiler_N) __oob($t33);
$__astroCompiler_M[$t33] = chr($t34 & 255); $__astroCompiler_M[$t33 + 1] = chr(($t34 >> 8) & 255); $__astroCompiler_M[$t33 + 2] = chr(($t34 >> 16) & 255); $__astroCompiler_M[$t33 + 3] = chr(($t34 >> 24) & 255);
break 2;
} while (false);
do {
do {
$t35 = $l1 & 1;
if ($t35) { break 1; }
C10405::f10405(($l4 + 28) & 0xFFFFFFFF, $l2, $l3);
$t36 = $l4 + 32; if ($t36 < 0 || $t36 + 4 > $__astroCompiler_N) __oob($t36);
$l9 = unpack('g', $__astroCompiler_M, $t36)[1];
$t37 = $l4 + 28; if ($t37 < 0 || $t37 + 4 > $__astroCompiler_N) __oob($t37);
$l3 = unpack('V', $__astroCompiler_M, $t37)[1];
$t38 = ($l3 === 4294967294);
if ($t38) { break 2; }
$t39 = $l4 + 60; if ($t39 < 0 || $t39 + 4 > $__astroCompiler_N) __oob($t39);
$t40 = $l0 + 32; $t41 = unpack('V', $__astroCompiler_M, $t39)[1]; if ($t40 < 0 || $t40 + 4 > $__astroCompiler_N) __oob($t40);
$__astroCompiler_M[$t40] = chr($t41 & 255); $__astroCompiler_M[$t40 + 1] = chr(($t41 >> 8) & 255); $__astroCompiler_M[$t40 + 2] = chr(($t41 >> 16) & 255); $__astroCompiler_M[$t40 + 3] = chr(($t41 >> 24) & 255);
$t42 = $l4 + 52; if ($t42 < 0 || $t42 + 8 > $__astroCompiler_N) __oob($t42);
$t43 = $l0 + 24; $t44 = unpack('P', $__astroCompiler_M, $t42)[1]; if ($t43 < 0 || $t43 + 8 > $__astroCompiler_N) __oob($t43);
__st64($__astroCompiler_M, $t43, $t44);
$t45 = $l4 + 44; if ($t45 < 0 || $t45 + 8 > $__astroCompiler_N) __oob($t45);
$t46 = $l0 + 16; $t47 = unpack('P', $__astroCompiler_M, $t45)[1]; if ($t46 < 0 || $t46 + 8 > $__astroCompiler_N) __oob($t46);
__st64($__astroCompiler_M, $t46, $t47);
$t48 = $l4 + 36; if ($t48 < 0 || $t48 + 8 > $__astroCompiler_N) __oob($t48);
$t49 = $l0 + 8; $t50 = unpack('P', $__astroCompiler_M, $t48)[1]; if ($t49 < 0 || $t49 + 8 > $__astroCompiler_N) __oob($t49);
__st64($__astroCompiler_M, $t49, $t50);
$t51 = $l0 + 4; $t52 = $l9; if ($t51 < 0 || $t51 + 4 > $__astroCompiler_N) __oob($t51);
__stb($__astroCompiler_M, $t51, pack('g', $t52));
$t53 = $l0; $t54 = $l3; if ($t53 < 0 || $t53 + 4 > $__astroCompiler_N) __oob($t53);
$__astroCompiler_M[$t53] = chr($t54 & 255); $__astroCompiler_M[$t53 + 1] = chr(($t54 >> 8) & 255); $__astroCompiler_M[$t53 + 2] = chr(($t54 >> 16) & 255); $__astroCompiler_M[$t53 + 3] = chr(($t54 >> 24) & 255);
break 3;
} while (false);
C10406::f10406(($l4 + 28) & 0xFFFFFFFF, $l2, $l3);
$t55 = $l4 + 32; if ($t55 < 0 || $t55 + 4 > $__astroCompiler_N) __oob($t55);
$l9 = unpack('g', $__astroCompiler_M, $t55)[1];
$t56 = $l4 + 28; if ($t56 < 0 || $t56 + 4 > $__astroCompiler_N) __oob($t56);
$l3 = unpack('V', $__astroCompiler_M, $t56)[1];
$t57 = ($l3 === 4294967294);
if ($t57) { break 1; }
$t58 = $l4 + 60; if ($t58 < 0 || $t58 + 4 > $__astroCompiler_N) __oob($t58);
$t59 = $l0 + 32; $t60 = unpack('V', $__astroCompiler_M, $t58)[1]; if ($t59 < 0 || $t59 + 4 > $__astroCompiler_N) __oob($t59);
$__astroCompiler_M[$t59] = chr($t60 & 255); $__astroCompiler_M[$t59 + 1] = chr(($t60 >> 8) & 255); $__astroCompiler_M[$t59 + 2] = chr(($t60 >> 16) & 255); $__astroCompiler_M[$t59 + 3] = chr(($t60 >> 24) & 255);
$t61 = $l4 + 52; if ($t61 < 0 || $t61 + 8 > $__astroCompiler_N) __oob($t61);
$t62 = $l0 + 24; $t63 = unpack('P', $__astroCompiler_M, $t61)[1]; if ($t62 < 0 || $t62 + 8 > $__astroCompiler_N) __oob($t62);
__st64($__astroCompiler_M, $t62, $t63);
$t64 = $l4 + 44; if ($t64 < 0 || $t64 + 8 > $__astroCompiler_N) __oob($t64);
$t65 = $l0 + 16; $t66 = unpack('P', $__astroCompiler_M, $t64)[1]; if ($t65 < 0 || $t65 + 8 > $__astroCompiler_N) __oob($t65);
__st64($__astroCompiler_M, $t65, $t66);
$t67 = $l4 + 36; if ($t67 < 0 || $t67 + 8 > $__astroCompiler_N) __oob($t67);
$t68 = $l0 + 8; $t69 = unpack('P', $__astroCompiler_M, $t67)[1]; if ($t68 < 0 || $t68 + 8 > $__astroCompiler_N) __oob($t68);
__st64($__astroCompiler_M, $t68, $t69);
$t70 = $l0 + 4; $t71 = $l9; if ($t70 < 0 || $t70 + 4 > $__astroCompiler_N) __oob($t70);
__stb($__astroCompiler_M, $t70, pack('g', $t71));
$t72 = $l0; $t73 = $l3; if ($t72 < 0 || $t72 + 4 > $__astroCompiler_N) __oob($t72);
$__astroCompiler_M[$t72] = chr($t73 & 255); $__astroCompiler_M[$t72 + 1] = chr(($t73 >> 8) & 255); $__astroCompiler_M[$t72 + 2] = chr(($t73 >> 16) & 255); $__astroCompiler_M[$t72 + 3] = chr(($t73 >> 24) & 255);
break 2;
} while (false);
$t74 = $l4 + 40; $t75 = $l9; if ($t74 < 0 || $t74 + 4 > $__astroCompiler_N) __oob($t74);
__stb($__astroCompiler_M, $t74, pack('g', $t75));
$t76 = $l4 + 36; $t77 = $l6; if ($t76 < 0 || $t76 + 4 > $__astroCompiler_N) __oob($t76);
__stb($__astroCompiler_M, $t76, pack('g', $t77));
$t78 = $l4 + 32; $t79 = $l7; if ($t78 < 0 || $t78 + 4 > $__astroCompiler_N) __oob($t78);
__stb($__astroCompiler_M, $t78, pack('g', $t79));
$t80 = $l4 + 28; $t81 = $l8; if ($t80 < 0 || $t80 + 4 > $__astroCompiler_N) __oob($t80);
__stb($__astroCompiler_M, $t80, pack('g', $t81));
do {
do {
do {
$t82 = ((int)(($l8 != $l8))) | ((int)(($l7 != $l7)));
if ($t82) { break 1; }
$t83 = ((int)(($l9 == $l9))) & ((int)(($l6 == $l6)));
if ($t83) { break 2; }
} while (false);
$t84 = C7522::f7522(20);
$l3 = $t84;
$t85 = $l3; $t86 = 1; if ($t85 < 0 || $t85 + 4 > $__astroCompiler_N) __oob($t85);
$__astroCompiler_M[$t85] = chr($t86 & 255); $__astroCompiler_M[$t85 + 1] = chr(($t86 >> 8) & 255); $__astroCompiler_M[$t85 + 2] = chr(($t86 >> 16) & 255); $__astroCompiler_M[$t85 + 3] = chr(($t86 >> 24) & 255);
$t87 = $l4 + 28; if ($t87 < 0 || $t87 + 8 > $__astroCompiler_N) __oob($t87);
$t88 = $l3 + 4; $t89 = unpack('P', $__astroCompiler_M, $t87)[1]; if ($t88 < 0 || $t88 + 8 > $__astroCompiler_N) __oob($t88);
__st64($__astroCompiler_M, $t88, $t89);
$t90 = $l4 + 36; if ($t90 < 0 || $t90 + 8 > $__astroCompiler_N) __oob($t90);
$t91 = $l3 + 12; $t92 = unpack('P', $__astroCompiler_M, $t90)[1]; if ($t91 < 0 || $t91 + 8 > $__astroCompiler_N) __oob($t91);
__st64($__astroCompiler_M, $t91, $t92);
$t93 = $l4 + 11; $t94 = $l3; if ($t93 < 0 || $t93 + 4 > $__astroCompiler_N) __oob($t93);
$__astroCompiler_M[$t93] = chr($t94 & 255); $__astroCompiler_M[$t93 + 1] = chr(($t94 >> 8) & 255); $__astroCompiler_M[$t93 + 2] = chr(($t94 >> 16) & 255); $__astroCompiler_M[$t93 + 3] = chr(($t94 >> 24) & 255);
$l3 = 4;
break 2;
} while (false);
$t95 = C8934::f8934(($l4 + 28) & 0xFFFFFFFF);
$t96 = $l4 + 8; $t97 = $t95; if ($t96 < 0 || $t96 + 4 > $__astroCompiler_N) __oob($t96);
$__astroCompiler_M[$t96] = chr($t97 & 255); $__astroCompiler_M[$t96 + 1] = chr(($t97 >> 8) & 255); $__astroCompiler_M[$t96 + 2] = chr(($t97 >> 16) & 255); $__astroCompiler_M[$t96 + 3] = chr(($t97 >> 24) & 255);
$l3 = 1;
} while (false);
$t98 = $l0 + 4; $t99 = $l3; if ($t98 < 0 || $t98 + 1 > $__astroCompiler_N) __oob($t98);
$__astroCompiler_M[$t98] = chr($t99 & 255);
$t100 = $l4 + 8; if ($t100 < 0 || $t100 + 4 > $__astroCompiler_N) __oob($t100);
$t101 = $l0 + 5; $t102 = unpack('V', $__astroCompiler_M, $t100)[1]; if ($t101 < 0 || $t101 + 4 > $__astroCompiler_N) __oob($t101);
$__astroCompiler_M[$t101] = chr($t102 & 255); $__astroCompiler_M[$t101 + 1] = chr(($t102 >> 8) & 255); $__astroCompiler_M[$t101 + 2] = chr(($t102 >> 16) & 255); $__astroCompiler_M[$t101 + 3] = chr(($t102 >> 24) & 255);
$t103 = $l4 + 11; if ($t103 < 0 || $t103 + 4 > $__astroCompiler_N) __oob($t103);
$t104 = $l0 + 8; $t105 = unpack('V', $__astroCompiler_M, $t103)[1]; if ($t104 < 0 || $t104 + 4 > $__astroCompiler_N) __oob($t104);
$__astroCompiler_M[$t104] = chr($t105 & 255); $__astroCompiler_M[$t104 + 1] = chr(($t105 >> 8) & 255); $__astroCompiler_M[$t104 + 2] = chr(($t105 >> 16) & 255); $__astroCompiler_M[$t104 + 3] = chr(($t105 >> 24) & 255);
$t106 = $l0; $t107 = 4294967294; if ($t106 < 0 || $t106 + 4 > $__astroCompiler_N) __oob($t106);
$__astroCompiler_M[$t106] = chr($t107 & 255); $__astroCompiler_M[$t106 + 1] = chr(($t107 >> 8) & 255); $__astroCompiler_M[$t106 + 2] = chr(($t107 >> 16) & 255); $__astroCompiler_M[$t106 + 3] = chr(($t107 >> 24) & 255);
} while (false);
$__astroCompiler_G0 = ($l4 + 64) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
