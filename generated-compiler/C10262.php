<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C10262 {
public static function f10262($l0, $l1, $l2, $l3, $l4, $l5) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l6 = ($__astroCompiler_G0 - 176) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l6;
$t0 = $l6 + 44; $t1 = $l3; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$__astroCompiler_M[$t0] = chr($t1 & 255); $__astroCompiler_M[$t0 + 1] = chr(($t1 >> 8) & 255); $__astroCompiler_M[$t0 + 2] = chr(($t1 >> 16) & 255); $__astroCompiler_M[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = $l6 + 40; $t3 = $l2; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$__astroCompiler_M[$t2] = chr($t3 & 255); $__astroCompiler_M[$t2 + 1] = chr(($t3 >> 8) & 255); $__astroCompiler_M[$t2 + 2] = chr(($t3 >> 16) & 255); $__astroCompiler_M[$t2 + 3] = chr(($t3 >> 24) & 255);
$l7 = 1;
do {
do {
do {
do {
do {
do {
do {
do {
$t4 = $l4; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$t5 = ((unpack('V', $__astroCompiler_M, $t4)[1]) + 1) & 0xFFFFFFFF;
if ($t5 === 0) { break 1; } elseif ($t5 === 1) { break 2; } elseif ($t5 === 2) { break 3; } elseif ($t5 === 3) { break 4; } else { break 1; }
} while (false);
$t6 = C10504::f10504(($l1 + 24) & 0xFFFFFFFF, $l5, 1213996);
$l4 = $t6;
C7346::f7346(($l6 + 104) & 0xFFFFFFFF, $l2, $l3);
C10503::f10503(($l6 + 80) & 0xFFFFFFFF, $l4, ($l6 + 104) & 0xFFFFFFFF);
do {
do {
do {
$t7 = $l6 + 88; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$t8 = ((unpack('V', $__astroCompiler_M, $t7)[1]) === 4294967295);
if ($t8) { break 1; }
$t9 = $l1 + 36; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$l4 = unpack('V', $__astroCompiler_M, $t9)[1];
C7346::f7346(($l6 + 104) & 0xFFFFFFFF, 1204977, 2);
$t10 = C10436::f10436(($l1 + 12) & 0xFFFFFFFF, $l5, 1214012);
$l7 = $t10;
$t11 = $l7 + 8; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$l8 = unpack('V', $__astroCompiler_M, $t11)[1];
$t12 = $l7 + 4; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
$l7 = unpack('V', $__astroCompiler_M, $t12)[1];
$t13 = C661::f661($l1, $l5, 1214028);
$l9 = $t13;
$t14 = $l9 + 4; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
$l10 = unpack('V', $__astroCompiler_M, $t14)[1];
$t15 = $l9; if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
$l9 = unpack('V', $__astroCompiler_M, $t15)[1];
C9686::f9686(($l6 + 8) & 0xFFFFFFFF, $l2, $l3, 2, 1214044);
$t16 = $l6 + 12; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
$l3 = unpack('V', $__astroCompiler_M, $t16)[1];
$t17 = $l6 + 8; if ($t17 < 0 || $t17 + 4 > $__astroCompiler_N) __oob($t17);
$l2 = unpack('V', $__astroCompiler_M, $t17)[1];
$t18 = $l1 + 40; if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
$l1 = unpack('V', $__astroCompiler_M, $t18)[1];
$t19 = $l1; if ($t19 < 0 || $t19 + 4 > $__astroCompiler_N) __oob($t19);
$t20 = ((unpack('V', $__astroCompiler_M, $t19)[1]) !== 4294967295);
if ($t20) { break 2; }
$l1 = 1;
$l5 = 0;
break 3;
} while (false);
$t21 = $l6 + 80; if ($t21 < 0 || $t21 + 4 > $__astroCompiler_N) __oob($t21);
$t22 = (((unpack('V', $__astroCompiler_M, $t21)[1]) + 4294967292) & 0xFFFFFFFF); $t23 = 1; if ($t22 < 0 || $t22 + 1 > $__astroCompiler_N) __oob($t22);
$__astroCompiler_M[$t22] = chr($t23 & 255);
break 8;
} while (false);
$t24 = C10436::f10436($l1, $l5, 1214060);
$l1 = $t24;
$t25 = $l1 + 8; if ($t25 < 0 || $t25 + 4 > $__astroCompiler_N) __oob($t25);
$l5 = unpack('V', $__astroCompiler_M, $t25)[1];
$t26 = $l1 + 4; if ($t26 < 0 || $t26 + 4 > $__astroCompiler_N) __oob($t26);
$l1 = unpack('V', $__astroCompiler_M, $t26)[1];
} while (false);
C10485::f10485(($l6 + 160) & 0xFFFFFFFF, $l4, ($l6 + 104) & 0xFFFFFFFF, $l7, $l8, $l9, $l10, $l2, $l3, $l1, $l5);
$t27 = $l6 + 160; if ($t27 < 0 || $t27 + 4 > $__astroCompiler_N) __oob($t27);
$t28 = ((unpack('V', $__astroCompiler_M, $t27)[1]) === 4294967295);
if ($t28) { break 4; }
$t29 = $l6 + 168; if ($t29 < 0 || $t29 + 4 > $__astroCompiler_N) __oob($t29);
$t30 = $l6 + 112; $t31 = unpack('V', $__astroCompiler_M, $t29)[1]; if ($t30 < 0 || $t30 + 4 > $__astroCompiler_N) __oob($t30);
$__astroCompiler_M[$t30] = chr($t31 & 255); $__astroCompiler_M[$t30 + 1] = chr(($t31 >> 8) & 255); $__astroCompiler_M[$t30 + 2] = chr(($t31 >> 16) & 255); $__astroCompiler_M[$t30 + 3] = chr(($t31 >> 24) & 255);
$t32 = $l6 + 160; if ($t32 < 0 || $t32 + 8 > $__astroCompiler_N) __oob($t32);
$t33 = $l6 + 104; $t34 = unpack('P', $__astroCompiler_M, $t32)[1]; if ($t33 < 0 || $t33 + 8 > $__astroCompiler_N) __oob($t33);
__st64($__astroCompiler_M, $t33, $t34);
$t35 = $l6 + 128; $t36 = 1; if ($t35 < 0 || $t35 + 1 > $__astroCompiler_N) __oob($t35);
$__astroCompiler_M[$t35] = chr($t36 & 255);
$t37 = $l6 + 124; $t38 = 0; if ($t37 < 0 || $t37 + 4 > $__astroCompiler_N) __oob($t37);
$__astroCompiler_M[$t37] = chr($t38 & 255); $__astroCompiler_M[$t37 + 1] = chr(($t38 >> 8) & 255); $__astroCompiler_M[$t37 + 2] = chr(($t38 >> 16) & 255); $__astroCompiler_M[$t37 + 3] = chr(($t38 >> 24) & 255);
$t39 = $l6 + 116; $t40 = 17179869184; if ($t39 < 0 || $t39 + 8 > $__astroCompiler_N) __oob($t39);
__st64($__astroCompiler_M, $t39, $t40);
$t41 = C10512::f10512(($l6 + 80) & 0xFFFFFFFF, ($l6 + 104) & 0xFFFFFFFF);
break 6;
} while (false);
C9686::f9686(($l6 + 16) & 0xFFFFFFFF, $l2, $l3, 2, 1214092);
$t42 = $l6 + 16; if ($t42 < 0 || $t42 + 4 > $__astroCompiler_N) __oob($t42);
$t43 = $l6 + 20; if ($t43 < 0 || $t43 + 4 > $__astroCompiler_N) __oob($t43);
C7346::f7346($l0, unpack('V', $__astroCompiler_M, $t42)[1], unpack('V', $__astroCompiler_M, $t43)[1]);
break 6;
} while (false);
C7346::f7346(($l6 + 56) & 0xFFFFFFFF, $l2, $l3);
$l3 = ($l4 + 4) & 0xFFFFFFFF;
C10508::f10508(((($l6 + 56) & 0xFFFFFFFF) + 12) & 0xFFFFFFFF, $l3);
C244::f244(($l6 + 24) & 0xFFFFFFFF, $l3);
$t44 = $l6 + 24; if ($t44 < 0 || $t44 + 8 > $__astroCompiler_N) __oob($t44);
$t45 = $l6 + 48; $t46 = unpack('P', $__astroCompiler_M, $t44)[1]; if ($t45 < 0 || $t45 + 8 > $__astroCompiler_N) __oob($t45);
__st64($__astroCompiler_M, $t45, $t46);
$t47 = C10436::f10436(($l1 + 12) & 0xFFFFFFFF, $l5, 1214108);
$l3 = $t47;
$t48 = $l6 + 124; $t49 = 300; if ($t48 < 0 || $t48 + 4 > $__astroCompiler_N) __oob($t48);
$__astroCompiler_M[$t48] = chr($t49 & 255); $__astroCompiler_M[$t48 + 1] = chr(($t49 >> 8) & 255); $__astroCompiler_M[$t48 + 2] = chr(($t49 >> 16) & 255); $__astroCompiler_M[$t48 + 3] = chr(($t49 >> 24) & 255);
$t50 = $l6 + 116; $t51 = 300; if ($t50 < 0 || $t50 + 4 > $__astroCompiler_N) __oob($t50);
$__astroCompiler_M[$t50] = chr($t51 & 255); $__astroCompiler_M[$t50 + 1] = chr(($t51 >> 8) & 255); $__astroCompiler_M[$t50 + 2] = chr(($t51 >> 16) & 255); $__astroCompiler_M[$t50 + 3] = chr(($t51 >> 24) & 255);
$t52 = $l6 + 108; $t53 = 301; if ($t52 < 0 || $t52 + 4 > $__astroCompiler_N) __oob($t52);
$__astroCompiler_M[$t52] = chr($t53 & 255); $__astroCompiler_M[$t52 + 1] = chr(($t53 >> 8) & 255); $__astroCompiler_M[$t52 + 2] = chr(($t53 >> 16) & 255); $__astroCompiler_M[$t52 + 3] = chr(($t53 >> 24) & 255);
$t54 = $l6 + 104; $t55 = $l3; if ($t54 < 0 || $t54 + 4 > $__astroCompiler_N) __oob($t54);
$__astroCompiler_M[$t54] = chr($t55 & 255); $__astroCompiler_M[$t54 + 1] = chr(($t55 >> 8) & 255); $__astroCompiler_M[$t54 + 2] = chr(($t55 >> 16) & 255); $__astroCompiler_M[$t54 + 3] = chr(($t55 >> 24) & 255);
$t56 = $l6 + 120; $t57 = ($l6 + 48) & 0xFFFFFFFF; if ($t56 < 0 || $t56 + 4 > $__astroCompiler_N) __oob($t56);
$__astroCompiler_M[$t56] = chr($t57 & 255); $__astroCompiler_M[$t56 + 1] = chr(($t57 >> 8) & 255); $__astroCompiler_M[$t56 + 2] = chr(($t57 >> 16) & 255); $__astroCompiler_M[$t56 + 3] = chr(($t57 >> 24) & 255);
$t58 = $l6 + 112; $t59 = ($l6 + 40) & 0xFFFFFFFF; if ($t58 < 0 || $t58 + 4 > $__astroCompiler_N) __oob($t58);
$__astroCompiler_M[$t58] = chr($t59 & 255); $__astroCompiler_M[$t58 + 1] = chr(($t59 >> 8) & 255); $__astroCompiler_M[$t58 + 2] = chr(($t59 >> 16) & 255); $__astroCompiler_M[$t58 + 3] = chr(($t59 >> 24) & 255);
C10430::f10430(($l6 + 160) & 0xFFFFFFFF, 1048658, ($l6 + 104) & 0xFFFFFFFF);
$t60 = $l6 + 164; if ($t60 < 0 || $t60 + 4 > $__astroCompiler_N) __oob($t60);
$t61 = $l6 + 168; if ($t61 < 0 || $t61 + 4 > $__astroCompiler_N) __oob($t61);
C8964::f8964(($l6 + 136) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t60)[1], unpack('V', $__astroCompiler_M, $t61)[1], 0);
C7461::f7461(($l6 + 160) & 0xFFFFFFFF);
$t62 = $l6 + 108; $t63 = 301; if ($t62 < 0 || $t62 + 4 > $__astroCompiler_N) __oob($t62);
$__astroCompiler_M[$t62] = chr($t63 & 255); $__astroCompiler_M[$t62 + 1] = chr(($t63 >> 8) & 255); $__astroCompiler_M[$t62 + 2] = chr(($t63 >> 16) & 255); $__astroCompiler_M[$t62 + 3] = chr(($t63 >> 24) & 255);
$t64 = $l6 + 104; $t65 = ($l6 + 136) & 0xFFFFFFFF; if ($t64 < 0 || $t64 + 4 > $__astroCompiler_N) __oob($t64);
$__astroCompiler_M[$t64] = chr($t65 & 255); $__astroCompiler_M[$t64 + 1] = chr(($t65 >> 8) & 255); $__astroCompiler_M[$t64 + 2] = chr(($t65 >> 16) & 255); $__astroCompiler_M[$t64 + 3] = chr(($t65 >> 24) & 255);
C10430::f10430(($l6 + 148) & 0xFFFFFFFF, 1048752, ($l6 + 104) & 0xFFFFFFFF);
$t66 = $l1 + 44; if ($t66 < 0 || $t66 + 4 > $__astroCompiler_N) __oob($t66);
$l1 = unpack('V', $__astroCompiler_M, $t66)[1];
C11742::f11742(($l6 + 160) & 0xFFFFFFFF, ($l6 + 148) & 0xFFFFFFFF);
C10480::f10480(($l6 + 104) & 0xFFFFFFFF, $l1, ($l6 + 160) & 0xFFFFFFFF, ($l6 + 56) & 0xFFFFFFFF);
do {
$t67 = $l6 + 104; if ($t67 < 0 || $t67 + 4 > $__astroCompiler_N) __oob($t67);
$t68 = ((unpack('V', $__astroCompiler_M, $t67)[1]) === 4294967295);
if ($t68) { break 1; }
C9611::f9611(($l6 + 104) & 0xFFFFFFFF);
} while (false);
$t69 = $l6 + 144; if ($t69 < 0 || $t69 + 4 > $__astroCompiler_N) __oob($t69);
$t70 = $l0 + 8; $t71 = unpack('V', $__astroCompiler_M, $t69)[1]; if ($t70 < 0 || $t70 + 4 > $__astroCompiler_N) __oob($t70);
$__astroCompiler_M[$t70] = chr($t71 & 255); $__astroCompiler_M[$t70 + 1] = chr(($t71 >> 8) & 255); $__astroCompiler_M[$t70 + 2] = chr(($t71 >> 16) & 255); $__astroCompiler_M[$t70 + 3] = chr(($t71 >> 24) & 255);
$t72 = $l6 + 136; if ($t72 < 0 || $t72 + 8 > $__astroCompiler_N) __oob($t72);
$t73 = $l0; $t74 = unpack('P', $__astroCompiler_M, $t72)[1]; if ($t73 < 0 || $t73 + 8 > $__astroCompiler_N) __oob($t73);
__st64($__astroCompiler_M, $t73, $t74);
C7461::f7461(($l6 + 148) & 0xFFFFFFFF);
break 5;
} while (false);
$t75 = $l1 + 36; if ($t75 < 0 || $t75 + 4 > $__astroCompiler_N) __oob($t75);
$l8 = unpack('V', $__astroCompiler_M, $t75)[1];
$l5 = 0;
$t76 = $l6 + 112; $t77 = 0; if ($t76 < 0 || $t76 + 4 > $__astroCompiler_N) __oob($t76);
$__astroCompiler_M[$t76] = chr($t77 & 255); $__astroCompiler_M[$t76 + 1] = chr(($t77 >> 8) & 255); $__astroCompiler_M[$t76 + 2] = chr(($t77 >> 16) & 255); $__astroCompiler_M[$t76 + 3] = chr(($t77 >> 24) & 255);
$t78 = $l6 + 104; $t79 = 4294967296; if ($t78 < 0 || $t78 + 8 > $__astroCompiler_N) __oob($t78);
__st64($__astroCompiler_M, $t78, $t79);
$t80 = $l4 + 4; if ($t80 < 0 || $t80 + 4 > $__astroCompiler_N) __oob($t80);
$l4 = unpack('V', $__astroCompiler_M, $t80)[1];
$t81 = C10436::f10436(($l1 + 12) & 0xFFFFFFFF, $l4, 1214124);
$l9 = $t81;
$t82 = $l9 + 8; if ($t82 < 0 || $t82 + 4 > $__astroCompiler_N) __oob($t82);
$l10 = unpack('V', $__astroCompiler_M, $t82)[1];
$t83 = $l9 + 4; if ($t83 < 0 || $t83 + 4 > $__astroCompiler_N) __oob($t83);
$l9 = unpack('V', $__astroCompiler_M, $t83)[1];
$t84 = C661::f661($l1, $l4, 1214140);
$l11 = $t84;
$t85 = $l11 + 4; if ($t85 < 0 || $t85 + 4 > $__astroCompiler_N) __oob($t85);
$l12 = unpack('V', $__astroCompiler_M, $t85)[1];
$t86 = $l11; if ($t86 < 0 || $t86 + 4 > $__astroCompiler_N) __oob($t86);
$l11 = unpack('V', $__astroCompiler_M, $t86)[1];
C9686::f9686(($l6 + 32) & 0xFFFFFFFF, $l2, $l3, 2, 1214156);
$t87 = $l6 + 36; if ($t87 < 0 || $t87 + 4 > $__astroCompiler_N) __oob($t87);
$l3 = unpack('V', $__astroCompiler_M, $t87)[1];
$t88 = $l6 + 32; if ($t88 < 0 || $t88 + 4 > $__astroCompiler_N) __oob($t88);
$l2 = unpack('V', $__astroCompiler_M, $t88)[1];
do {
$t89 = $l1 + 40; if ($t89 < 0 || $t89 + 4 > $__astroCompiler_N) __oob($t89);
$l1 = unpack('V', $__astroCompiler_M, $t89)[1];
$t90 = $l1; if ($t90 < 0 || $t90 + 4 > $__astroCompiler_N) __oob($t90);
$t91 = ((unpack('V', $__astroCompiler_M, $t90)[1]) === 4294967295);
if ($t91) { break 1; }
$t92 = C10436::f10436($l1, $l4, 1214172);
$l1 = $t92;
$t93 = $l1 + 8; if ($t93 < 0 || $t93 + 4 > $__astroCompiler_N) __oob($t93);
$l5 = unpack('V', $__astroCompiler_M, $t93)[1];
$t94 = $l1 + 4; if ($t94 < 0 || $t94 + 4 > $__astroCompiler_N) __oob($t94);
$l7 = unpack('V', $__astroCompiler_M, $t94)[1];
} while (false);
C10485::f10485(($l6 + 160) & 0xFFFFFFFF, $l8, ($l6 + 104) & 0xFFFFFFFF, $l9, $l10, $l11, $l12, $l2, $l3, $l7, $l5);
$t95 = $l6 + 160; if ($t95 < 0 || $t95 + 4 > $__astroCompiler_N) __oob($t95);
$t96 = ((unpack('V', $__astroCompiler_M, $t95)[1]) === 4294967295);
if ($t96) { break 2; }
$t97 = $l6 + 168; if ($t97 < 0 || $t97 + 4 > $__astroCompiler_N) __oob($t97);
$t98 = $l0 + 8; $t99 = unpack('V', $__astroCompiler_M, $t97)[1]; if ($t98 < 0 || $t98 + 4 > $__astroCompiler_N) __oob($t98);
$__astroCompiler_M[$t98] = chr($t99 & 255); $__astroCompiler_M[$t98 + 1] = chr(($t99 >> 8) & 255); $__astroCompiler_M[$t98 + 2] = chr(($t99 >> 16) & 255); $__astroCompiler_M[$t98 + 3] = chr(($t99 >> 24) & 255);
$t100 = $l6 + 160; if ($t100 < 0 || $t100 + 8 > $__astroCompiler_N) __oob($t100);
$t101 = $l0; $t102 = unpack('P', $__astroCompiler_M, $t100)[1]; if ($t101 < 0 || $t101 + 8 > $__astroCompiler_N) __oob($t101);
__st64($__astroCompiler_M, $t101, $t102);
break 4;
} while (false);
C11813::f11813(1212436, 43, ($l6 + 175) & 0xFFFFFFFF, 1212512, 1214076);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11813::f11813(1212436, 43, ($l6 + 175) & 0xFFFFFFFF, 1212512, 1214188);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t103 = $l0; $t104 = 4294967295; if ($t103 < 0 || $t103 + 4 > $__astroCompiler_N) __oob($t103);
$__astroCompiler_M[$t103] = chr($t104 & 255); $__astroCompiler_M[$t103 + 1] = chr(($t104 >> 8) & 255); $__astroCompiler_M[$t103 + 2] = chr(($t104 >> 16) & 255); $__astroCompiler_M[$t103 + 3] = chr(($t104 >> 24) & 255);
} while (false);
$__astroCompiler_G0 = ($l6 + 176) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
