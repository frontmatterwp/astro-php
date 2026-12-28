<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C9869 {
public static function f9869($l0, $l1, $l2) {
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
$l10 = 0;
$l11 = 0.0;
$l12 = 0;
$l3 = ($__astroCompiler_G0 - 128) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l3;
C7624::f7624(($l3 + 56) & 0xFFFFFFFF, $l1);
do {
do {
$t0 = $l3 + 56; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$t1 = ((unpack('V', $__astroCompiler_M, $t0)[1]) !== 4294967294);
if ($t1) { break 1; }
$t2 = $l3 + 60; if ($t2 < 0 || $t2 + 8 > $__astroCompiler_N) __oob($t2);
$t3 = $l0 + 4; $t4 = unpack('P', $__astroCompiler_M, $t2)[1]; if ($t3 < 0 || $t3 + 8 > $__astroCompiler_N) __oob($t3);
__st64($__astroCompiler_M, $t3, $t4);
$t5 = $l0; $t6 = 4294967294; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$__astroCompiler_M[$t5] = chr($t6 & 255); $__astroCompiler_M[$t5 + 1] = chr(($t6 >> 8) & 255); $__astroCompiler_M[$t5 + 2] = chr(($t6 >> 16) & 255); $__astroCompiler_M[$t5 + 3] = chr(($t6 >> 24) & 255);
break 2;
} while (false);
C7432::f7432(($l3 + 56) & 0xFFFFFFFF);
do {
$t7 = ($l2 === 0);
if ($t7) { break 1; }
$t8 = $l1 + 5; if ($t8 < 0 || $t8 + 1 > $__astroCompiler_N) __oob($t8);
$l4 = ord($__astroCompiler_M[$t8]);
$t9 = $l1; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$l2 = unpack('V', $__astroCompiler_M, $t9)[1];
$t10 = $l2 + 28; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$l5 = unpack('V', $__astroCompiler_M, $t10)[1];
$t11 = $l2 + 24; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$l6 = unpack('V', $__astroCompiler_M, $t11)[1];
$t12 = $l2 + 20; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
$l7 = unpack('V', $__astroCompiler_M, $t12)[1];
C7511::f7511(($l3 + 48) & 0xFFFFFFFF, $l1);
$t13 = $l3 + 52; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
$l8 = unpack('V', $__astroCompiler_M, $t13)[1];
$t14 = $l3 + 48; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
$l9 = unpack('V', $__astroCompiler_M, $t14)[1];
C11460::f11460(($l3 + 56) & 0xFFFFFFFF, $l1);
$t15 = $l3 + 60; if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
$l2 = unpack('V', $__astroCompiler_M, $t15)[1];
do {
do {
do {
do {
$t16 = $l3 + 56; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
$l10 = unpack('V', $__astroCompiler_M, $t16)[1];
$t17 = ($l10 !== 4294967295);
if ($t17) { break 1; }
$t18 = $l2; if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
$t19 = ((unpack('V', $__astroCompiler_M, $t18)[1]) > 1);
if ($t19) { break 2; }
C244::f244(($l3 + 40) & 0xFFFFFFFF, ($l2 + 8) & 0xFFFFFFFF);
$t20 = $l3 + 40; if ($t20 < 0 || $t20 + 4 > $__astroCompiler_N) __oob($t20);
$t21 = $l3 + 44; if ($t21 < 0 || $t21 + 4 > $__astroCompiler_N) __oob($t21);
$t22 = C9172::f9172(unpack('V', $__astroCompiler_M, $t20)[1], unpack('V', $__astroCompiler_M, $t21)[1], 1207498, 2);
$t23 = ($t22 === 0);
if ($t23) { break 2; }
$t24 = $l2 + 16; if ($t24 < 0 || $t24 + 4 > $__astroCompiler_N) __oob($t24);
$l11 = unpack('g', $__astroCompiler_M, $t24)[1];
$t25 = (__s32((unpack('V', pack('g', $l11))[1])) < __s32(0));
if ($t25) { break 2; }
$t26 = $l3 + 92; $t27 = 4294967294; if ($t26 < 0 || $t26 + 4 > $__astroCompiler_N) __oob($t26);
$__astroCompiler_M[$t26] = chr($t27 & 255); $__astroCompiler_M[$t26 + 1] = chr(($t27 >> 8) & 255); $__astroCompiler_M[$t26 + 2] = chr(($t27 >> 16) & 255); $__astroCompiler_M[$t26 + 3] = chr(($t27 >> 24) & 255);
$t28 = $l3 + 96; $t29 = $l11; if ($t28 < 0 || $t28 + 4 > $__astroCompiler_N) __oob($t28);
__stb($__astroCompiler_M, $t28, pack('g', $t29));
break 4;
} while (false);
$t30 = $l3 + 72; if ($t30 < 0 || $t30 + 8 > $__astroCompiler_N) __oob($t30);
$t31 = $l3 + 112; $t32 = unpack('P', $__astroCompiler_M, $t30)[1]; if ($t31 < 0 || $t31 + 8 > $__astroCompiler_N) __oob($t31);
__st64($__astroCompiler_M, $t31, $t32);
$t33 = $l3 + 64; if ($t33 < 0 || $t33 + 8 > $__astroCompiler_N) __oob($t33);
$t34 = $l3 + 104; $t35 = unpack('P', $__astroCompiler_M, $t33)[1]; if ($t34 < 0 || $t34 + 8 > $__astroCompiler_N) __oob($t34);
__st64($__astroCompiler_M, $t34, $t35);
$t36 = $l3 + 100; $t37 = $l2; if ($t36 < 0 || $t36 + 4 > $__astroCompiler_N) __oob($t36);
$__astroCompiler_M[$t36] = chr($t37 & 255); $__astroCompiler_M[$t36 + 1] = chr(($t37 >> 8) & 255); $__astroCompiler_M[$t36 + 2] = chr(($t37 >> 16) & 255); $__astroCompiler_M[$t36 + 3] = chr(($t37 >> 24) & 255);
$t38 = $l3 + 96; $t39 = $l10; if ($t38 < 0 || $t38 + 4 > $__astroCompiler_N) __oob($t38);
$__astroCompiler_M[$t38] = chr($t39 & 255); $__astroCompiler_M[$t38 + 1] = chr(($t39 >> 8) & 255); $__astroCompiler_M[$t38 + 2] = chr(($t39 >> 16) & 255); $__astroCompiler_M[$t38 + 3] = chr(($t39 >> 24) & 255);
$t40 = $l3 + 92; $t41 = 4294967295; if ($t40 < 0 || $t40 + 4 > $__astroCompiler_N) __oob($t40);
$__astroCompiler_M[$t40] = chr($t41 & 255); $__astroCompiler_M[$t40 + 1] = chr(($t41 >> 8) & 255); $__astroCompiler_M[$t40 + 2] = chr(($t41 >> 16) & 255); $__astroCompiler_M[$t40 + 3] = chr(($t41 >> 24) & 255);
$t42 = $l3 + 80; if ($t42 < 0 || $t42 + 4 > $__astroCompiler_N) __oob($t42);
$l9 = unpack('V', $__astroCompiler_M, $t42)[1];
$t43 = $l3 + 84; if ($t43 < 0 || $t43 + 4 > $__astroCompiler_N) __oob($t43);
$l8 = unpack('V', $__astroCompiler_M, $t43)[1];
break 2;
} while (false);
C7582::f7582(($l3 + 96) & 0xFFFFFFFF, $l2);
$t44 = $l3 + 92; $t45 = 4294967295; if ($t44 < 0 || $t44 + 4 > $__astroCompiler_N) __oob($t44);
$__astroCompiler_M[$t44] = chr($t45 & 255); $__astroCompiler_M[$t44 + 1] = chr(($t45 >> 8) & 255); $__astroCompiler_M[$t44 + 2] = chr(($t45 >> 16) & 255); $__astroCompiler_M[$t44 + 3] = chr(($t45 >> 24) & 255);
} while (false);
$t46 = $l1 + 5; $t47 = $l4; if ($t46 < 0 || $t46 + 1 > $__astroCompiler_N) __oob($t46);
$__astroCompiler_M[$t46] = chr($t47 & 255);
$t48 = $l1; if ($t48 < 0 || $t48 + 4 > $__astroCompiler_N) __oob($t48);
$l2 = unpack('V', $__astroCompiler_M, $t48)[1];
$t49 = $l2 + 28; $t50 = $l5; if ($t49 < 0 || $t49 + 4 > $__astroCompiler_N) __oob($t49);
$__astroCompiler_M[$t49] = chr($t50 & 255); $__astroCompiler_M[$t49 + 1] = chr(($t50 >> 8) & 255); $__astroCompiler_M[$t49 + 2] = chr(($t50 >> 16) & 255); $__astroCompiler_M[$t49 + 3] = chr(($t50 >> 24) & 255);
$t51 = $l2 + 24; $t52 = $l6; if ($t51 < 0 || $t51 + 4 > $__astroCompiler_N) __oob($t51);
$__astroCompiler_M[$t51] = chr($t52 & 255); $__astroCompiler_M[$t51 + 1] = chr(($t52 >> 8) & 255); $__astroCompiler_M[$t51 + 2] = chr(($t52 >> 16) & 255); $__astroCompiler_M[$t51 + 3] = chr(($t52 >> 24) & 255);
$t53 = $l2 + 20; $t54 = $l7; if ($t53 < 0 || $t53 + 4 > $__astroCompiler_N) __oob($t53);
$__astroCompiler_M[$t53] = chr($t54 & 255); $__astroCompiler_M[$t53 + 1] = chr(($t54 >> 8) & 255); $__astroCompiler_M[$t53 + 2] = chr(($t54 >> 16) & 255); $__astroCompiler_M[$t53 + 3] = chr(($t54 >> 24) & 255);
$t55 = $l3 + 124; $t56 = $l8; if ($t55 < 0 || $t55 + 4 > $__astroCompiler_N) __oob($t55);
$__astroCompiler_M[$t55] = chr($t56 & 255); $__astroCompiler_M[$t55 + 1] = chr(($t56 >> 8) & 255); $__astroCompiler_M[$t55 + 2] = chr(($t56 >> 16) & 255); $__astroCompiler_M[$t55 + 3] = chr(($t56 >> 24) & 255);
$t57 = $l3 + 120; $t58 = $l9; if ($t57 < 0 || $t57 + 4 > $__astroCompiler_N) __oob($t57);
$__astroCompiler_M[$t57] = chr($t58 & 255); $__astroCompiler_M[$t57 + 1] = chr(($t58 >> 8) & 255); $__astroCompiler_M[$t57 + 2] = chr(($t58 >> 16) & 255); $__astroCompiler_M[$t57 + 3] = chr(($t58 >> 24) & 255);
} while (false);
do {
$t59 = $l3 + 92; if ($t59 < 0 || $t59 + 4 > $__astroCompiler_N) __oob($t59);
$t60 = ((unpack('V', $__astroCompiler_M, $t59)[1]) === 4294967294);
if ($t60) { break 1; }
C7435::f7435(($l3 + 92) & 0xFFFFFFFF);
break 2;
} while (false);
$t61 = $l3 + 96; if ($t61 < 0 || $t61 + 4 > $__astroCompiler_N) __oob($t61);
$t62 = $l0 + 8; $t63 = unpack('g', $__astroCompiler_M, $t61)[1]; if ($t62 < 0 || $t62 + 4 > $__astroCompiler_N) __oob($t62);
__stb($__astroCompiler_M, $t62, pack('g', $t63));
$t64 = $l0; $t65 = 223338299390; if ($t64 < 0 || $t64 + 8 > $__astroCompiler_N) __oob($t64);
__st64($__astroCompiler_M, $t64, $t65);
C7435::f7435(($l3 + 92) & 0xFFFFFFFF);
break 2;
} while (false);
C7511::f7511(($l3 + 32) & 0xFFFFFFFF, $l1);
$t66 = $l3 + 36; if ($t66 < 0 || $t66 + 4 > $__astroCompiler_N) __oob($t66);
$l8 = unpack('V', $__astroCompiler_M, $t66)[1];
$t67 = $l3 + 32; if ($t67 < 0 || $t67 + 4 > $__astroCompiler_N) __oob($t67);
$l9 = unpack('V', $__astroCompiler_M, $t67)[1];
C10468::f10468(($l3 + 56) & 0xFFFFFFFF, $l1);
$t68 = $l3 + 60; if ($t68 < 0 || $t68 + 4 > $__astroCompiler_N) __oob($t68);
$l1 = unpack('V', $__astroCompiler_M, $t68)[1];
do {
$t69 = $l3 + 56; if ($t69 < 0 || $t69 + 4 > $__astroCompiler_N) __oob($t69);
$l2 = unpack('V', $__astroCompiler_M, $t69)[1];
$t70 = ($l2 === 4294967295);
if ($t70) { break 1; }
$t71 = $l3 + 72; if ($t71 < 0 || $t71 + 8 > $__astroCompiler_N) __oob($t71);
$t72 = $l0 + 20; $t73 = unpack('P', $__astroCompiler_M, $t71)[1]; if ($t72 < 0 || $t72 + 8 > $__astroCompiler_N) __oob($t72);
__st64($__astroCompiler_M, $t72, $t73);
$t74 = $l3 + 64; if ($t74 < 0 || $t74 + 8 > $__astroCompiler_N) __oob($t74);
$t75 = $l0 + 12; $t76 = unpack('P', $__astroCompiler_M, $t74)[1]; if ($t75 < 0 || $t75 + 8 > $__astroCompiler_N) __oob($t75);
__st64($__astroCompiler_M, $t75, $t76);
$t77 = $l3 + 80; if ($t77 < 0 || $t77 + 8 > $__astroCompiler_N) __oob($t77);
$t78 = $l0 + 28; $t79 = unpack('P', $__astroCompiler_M, $t77)[1]; if ($t78 < 0 || $t78 + 8 > $__astroCompiler_N) __oob($t78);
__st64($__astroCompiler_M, $t78, $t79);
$t80 = $l0 + 8; $t81 = $l1; if ($t80 < 0 || $t80 + 4 > $__astroCompiler_N) __oob($t80);
$__astroCompiler_M[$t80] = chr($t81 & 255); $__astroCompiler_M[$t80 + 1] = chr(($t81 >> 8) & 255); $__astroCompiler_M[$t80 + 2] = chr(($t81 >> 16) & 255); $__astroCompiler_M[$t80 + 3] = chr(($t81 >> 24) & 255);
$t82 = $l0 + 4; $t83 = $l2; if ($t82 < 0 || $t82 + 4 > $__astroCompiler_N) __oob($t82);
$__astroCompiler_M[$t82] = chr($t83 & 255); $__astroCompiler_M[$t82 + 1] = chr(($t83 >> 8) & 255); $__astroCompiler_M[$t82 + 2] = chr(($t83 >> 16) & 255); $__astroCompiler_M[$t82 + 3] = chr(($t83 >> 24) & 255);
$t84 = $l0; $t85 = 4294967295; if ($t84 < 0 || $t84 + 4 > $__astroCompiler_N) __oob($t84);
$__astroCompiler_M[$t84] = chr($t85 & 255); $__astroCompiler_M[$t84 + 1] = chr(($t85 >> 8) & 255); $__astroCompiler_M[$t84 + 2] = chr(($t85 >> 16) & 255); $__astroCompiler_M[$t84 + 3] = chr(($t85 >> 24) & 255);
break 2;
} while (false);
C244::f244(($l3 + 24) & 0xFFFFFFFF, $l1);
$t86 = $l3 + 24; if ($t86 < 0 || $t86 + 4 > $__astroCompiler_N) __oob($t86);
$t87 = $l3 + 28; if ($t87 < 0 || $t87 + 4 > $__astroCompiler_N) __oob($t87);
C7513::f7513(($l3 + 16) & 0xFFFFFFFF, ($l3 + 56) & 0xFFFFFFFF, 11, unpack('V', $__astroCompiler_M, $t86)[1], unpack('V', $__astroCompiler_M, $t87)[1]);
do {
do {
$t88 = $l3 + 16; if ($t88 < 0 || $t88 + 4 > $__astroCompiler_N) __oob($t88);
$l2 = unpack('V', $__astroCompiler_M, $t88)[1];
$l4 = ($l2) ? $l2 : 1198568;
$t89 = $l3 + 20; if ($t89 < 0 || $t89 + 4 > $__astroCompiler_N) __oob($t89);
$l2 = ($l2) ? (unpack('V', $__astroCompiler_M, $t89)[1]) : 1;
$t90 = C716::f716($l4, $l2, 1206194, 4);
$t91 = $t90;
if ($t91) { break 1; }
$t92 = C716::f716($l4, $l2, 1207131, 11);
$t93 = $t92;
if ($t93) { break 2; }
do {
$t94 = C716::f716($l4, $l2, 1207142, 11);
$t95 = $t94;
if ($t95) { break 1; }
C7514::f7514(($l3 + 8) & 0xFFFFFFFF, $l1);
$t96 = $l3 + 8; if ($t96 < 0 || $t96 + 8 > $__astroCompiler_N) __oob($t96);
$l12 = unpack('P', $__astroCompiler_M, $t96)[1];
$t97 = $l0 + 32; $t98 = $l8; if ($t97 < 0 || $t97 + 4 > $__astroCompiler_N) __oob($t97);
$__astroCompiler_M[$t97] = chr($t98 & 255); $__astroCompiler_M[$t97 + 1] = chr(($t98 >> 8) & 255); $__astroCompiler_M[$t97 + 2] = chr(($t98 >> 16) & 255); $__astroCompiler_M[$t97 + 3] = chr(($t98 >> 24) & 255);
$t99 = $l0 + 28; $t100 = $l9; if ($t99 < 0 || $t99 + 4 > $__astroCompiler_N) __oob($t99);
$__astroCompiler_M[$t99] = chr($t100 & 255); $__astroCompiler_M[$t99 + 1] = chr(($t100 >> 8) & 255); $__astroCompiler_M[$t99 + 2] = chr(($t100 >> 16) & 255); $__astroCompiler_M[$t99 + 3] = chr(($t100 >> 24) & 255);
$t101 = $l0 + 8; $t102 = $l12; if ($t101 < 0 || $t101 + 8 > $__astroCompiler_N) __oob($t101);
__st64($__astroCompiler_M, $t101, $t102);
$t103 = $l0; $t104 = 12884901887; if ($t103 < 0 || $t103 + 8 > $__astroCompiler_N) __oob($t103);
__st64($__astroCompiler_M, $t103, $t104);
break 4;
} while (false);
$t105 = $l0; $t106 = 231928233982; if ($t105 < 0 || $t105 + 8 > $__astroCompiler_N) __oob($t105);
__st64($__astroCompiler_M, $t105, $t106);
break 3;
} while (false);
$t107 = $l0; $t108 = 236223201278; if ($t107 < 0 || $t107 + 8 > $__astroCompiler_N) __oob($t107);
__st64($__astroCompiler_M, $t107, $t108);
break 2;
} while (false);
$t109 = $l0; $t110 = 227633266686; if ($t109 < 0 || $t109 + 8 > $__astroCompiler_N) __oob($t109);
__st64($__astroCompiler_M, $t109, $t110);
} while (false);
$__astroCompiler_G0 = ($l3 + 128) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
