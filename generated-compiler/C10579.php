<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C10579 {
public static function f10579($l0, $l1) {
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
$l2 = ($__astroCompiler_G0 - 112) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
$t0 = $l1 + 5; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$l3 = ord($__astroCompiler_M[$t0]);
$t1 = $l1; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l4 = unpack('V', $__astroCompiler_M, $t1)[1];
$t2 = $l4 + 28; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l5 = unpack('V', $__astroCompiler_M, $t2)[1];
$t3 = $l4 + 24; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$l6 = unpack('V', $__astroCompiler_M, $t3)[1];
$t4 = $l4 + 20; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$l7 = unpack('V', $__astroCompiler_M, $t4)[1];
C10468::f10468(($l2 + 60) & 0xFFFFFFFF, $l1);
$l4 = 4294967295;
$t5 = $l2 + 64; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$l8 = unpack('V', $__astroCompiler_M, $t5)[1];
do {
do {
do {
do {
$t6 = $l2 + 60; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$l9 = unpack('V', $__astroCompiler_M, $t6)[1];
$t7 = ($l9 === 4294967295);
if ($t7) { break 1; }
$t8 = $l2 + 76; if ($t8 < 0 || $t8 + 8 > $__astroCompiler_N) __oob($t8);
$t9 = $l2 + 104; $t10 = unpack('P', $__astroCompiler_M, $t8)[1]; if ($t9 < 0 || $t9 + 8 > $__astroCompiler_N) __oob($t9);
__st64($__astroCompiler_M, $t9, $t10);
$t11 = $l2 + 68; if ($t11 < 0 || $t11 + 8 > $__astroCompiler_N) __oob($t11);
$t12 = $l2 + 96; $t13 = unpack('P', $__astroCompiler_M, $t11)[1]; if ($t12 < 0 || $t12 + 8 > $__astroCompiler_N) __oob($t12);
__st64($__astroCompiler_M, $t12, $t13);
$t14 = $l2 + 84; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
$l10 = unpack('V', $__astroCompiler_M, $t14)[1];
$t15 = $l2 + 88; if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
$l11 = unpack('V', $__astroCompiler_M, $t15)[1];
break 2;
} while (false);
C244::f244(($l2 + 16) & 0xFFFFFFFF, $l8);
$t16 = $l2 + 16; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
$t17 = $l2 + 20; if ($t17 < 0 || $t17 + 4 > $__astroCompiler_N) __oob($t17);
C7513::f7513(($l2 + 8) & 0xFFFFFFFF, ($l2 + 60) & 0xFFFFFFFF, 22, unpack('V', $__astroCompiler_M, $t16)[1], unpack('V', $__astroCompiler_M, $t17)[1]);
do {
$t18 = $l2 + 8; if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
$l4 = unpack('V', $__astroCompiler_M, $t18)[1];
$l8 = ($l4) ? $l4 : 1198568;
$t19 = $l2 + 12; if ($t19 < 0 || $t19 + 4 > $__astroCompiler_N) __oob($t19);
$l4 = ($l4) ? (unpack('V', $__astroCompiler_M, $t19)[1]) : 1;
$t20 = C716::f716($l8, $l4, 1204436, 4);
$t21 = ($t20 === 0);
if ($t21) { break 1; }
$l9 = 0;
break 3;
} while (false);
do {
$t22 = C716::f716($l8, $l4, 1207131, 11);
$t23 = ($t22 === 0);
if ($t23) { break 1; }
$l9 = 258;
break 3;
} while (false);
do {
$t24 = C716::f716($l8, $l4, 1211480, 19);
$t25 = ($t24 === 0);
if ($t25) { break 1; }
$l9 = 514;
break 3;
} while (false);
do {
$t26 = C716::f716($l8, $l4, 1211499, 16);
$t27 = ($t26 === 0);
if ($t27) { break 1; }
$l9 = 1026;
break 3;
} while (false);
do {
$t28 = C716::f716($l8, $l4, 1207142, 11);
$t29 = ($t28 === 0);
if ($t29) { break 1; }
$l9 = 259;
break 3;
} while (false);
do {
$t30 = C716::f716($l8, $l4, 1211515, 19);
$t31 = ($t30 === 0);
if ($t31) { break 1; }
$l9 = 515;
break 3;
} while (false);
do {
$t32 = C716::f716($l8, $l4, 1211534, 16);
$t33 = ($t32 === 0);
if ($t33) { break 1; }
$l9 = 1027;
break 3;
} while (false);
do {
$t34 = C716::f716($l8, $l4, 1206377, 7);
$t35 = ($t34 === 0);
if ($t35) { break 1; }
$l9 = 262;
break 3;
} while (false);
do {
$t36 = C716::f716($l8, $l4, 1207164, 22);
$t37 = ($t36 === 0);
if ($t37) { break 1; }
$l9 = 518;
break 3;
} while (false);
do {
$t38 = C716::f716($l8, $l4, 1207186, 14);
$t39 = ($t38 === 0);
if ($t39) { break 1; }
$l9 = 1030;
break 3;
} while (false);
do {
$t40 = C716::f716($l8, $l4, 1207153, 11);
$t41 = ($t40 === 0);
if ($t41) { break 1; }
$l9 = 260;
break 3;
} while (false);
do {
$t42 = C716::f716($l8, $l4, 1211550, 19);
$t43 = ($t42 === 0);
if ($t43) { break 1; }
$l9 = 516;
break 3;
} while (false);
do {
$t44 = C716::f716($l8, $l4, 1211569, 16);
$t45 = ($t44 === 0);
if ($t45) { break 1; }
$l9 = 1028;
break 3;
} while (false);
$l9 = 7;
$t46 = C716::f716($l8, $l4, 1205746, 7);
$t47 = $t46;
if ($t47) { break 2; }
C7511::f7511($l2, $l1);
$t48 = $l2 + 4; if ($t48 < 0 || $t48 + 4 > $__astroCompiler_N) __oob($t48);
$l11 = unpack('V', $__astroCompiler_M, $t48)[1];
$t49 = $l2; if ($t49 < 0 || $t49 + 4 > $__astroCompiler_N) __oob($t49);
$l10 = unpack('V', $__astroCompiler_M, $t49)[1];
$l9 = 0;
$l4 = 33;
} while (false);
$t50 = $l1 + 5; $t51 = $l3; if ($t50 < 0 || $t50 + 1 > $__astroCompiler_N) __oob($t50);
$__astroCompiler_M[$t50] = chr($t51 & 255);
$t52 = $l1; if ($t52 < 0 || $t52 + 4 > $__astroCompiler_N) __oob($t52);
$l3 = unpack('V', $__astroCompiler_M, $t52)[1];
$t53 = $l3 + 28; $t54 = $l5; if ($t53 < 0 || $t53 + 4 > $__astroCompiler_N) __oob($t53);
$__astroCompiler_M[$t53] = chr($t54 & 255); $__astroCompiler_M[$t53 + 1] = chr(($t54 >> 8) & 255); $__astroCompiler_M[$t53 + 2] = chr(($t54 >> 16) & 255); $__astroCompiler_M[$t53 + 3] = chr(($t54 >> 24) & 255);
$t55 = $l3 + 24; $t56 = $l6; if ($t55 < 0 || $t55 + 4 > $__astroCompiler_N) __oob($t55);
$__astroCompiler_M[$t55] = chr($t56 & 255); $__astroCompiler_M[$t55 + 1] = chr(($t56 >> 8) & 255); $__astroCompiler_M[$t55 + 2] = chr(($t56 >> 16) & 255); $__astroCompiler_M[$t55 + 3] = chr(($t56 >> 24) & 255);
$t57 = $l3 + 20; $t58 = $l7; if ($t57 < 0 || $t57 + 4 > $__astroCompiler_N) __oob($t57);
$__astroCompiler_M[$t57] = chr($t58 & 255); $__astroCompiler_M[$t57 + 1] = chr(($t58 >> 8) & 255); $__astroCompiler_M[$t57 + 2] = chr(($t58 >> 16) & 255); $__astroCompiler_M[$t57 + 3] = chr(($t58 >> 24) & 255);
break 2;
} while (false);
$l4 = 4294967294;
} while (false);
$t59 = $l2 + 32; $t60 = $l8; if ($t59 < 0 || $t59 + 4 > $__astroCompiler_N) __oob($t59);
$__astroCompiler_M[$t59] = chr($t60 & 255); $__astroCompiler_M[$t59 + 1] = chr(($t60 >> 8) & 255); $__astroCompiler_M[$t59 + 2] = chr(($t60 >> 16) & 255); $__astroCompiler_M[$t59 + 3] = chr(($t60 >> 24) & 255);
$t61 = $l2 + 28; $t62 = $l9; if ($t61 < 0 || $t61 + 4 > $__astroCompiler_N) __oob($t61);
$__astroCompiler_M[$t61] = chr($t62 & 255); $__astroCompiler_M[$t61 + 1] = chr(($t62 >> 8) & 255); $__astroCompiler_M[$t61 + 2] = chr(($t62 >> 16) & 255); $__astroCompiler_M[$t61 + 3] = chr(($t62 >> 24) & 255);
$t63 = $l2 + 96; if ($t63 < 0 || $t63 + 8 > $__astroCompiler_N) __oob($t63);
$t64 = $l2 + 36; $t65 = unpack('P', $__astroCompiler_M, $t63)[1]; if ($t64 < 0 || $t64 + 8 > $__astroCompiler_N) __oob($t64);
__st64($__astroCompiler_M, $t64, $t65);
$t66 = $l2 + 104; if ($t66 < 0 || $t66 + 8 > $__astroCompiler_N) __oob($t66);
$t67 = $l2 + 44; $t68 = unpack('P', $__astroCompiler_M, $t66)[1]; if ($t67 < 0 || $t67 + 8 > $__astroCompiler_N) __oob($t67);
__st64($__astroCompiler_M, $t67, $t68);
$t69 = $l2 + 56; $t70 = $l11; if ($t69 < 0 || $t69 + 4 > $__astroCompiler_N) __oob($t69);
$__astroCompiler_M[$t69] = chr($t70 & 255); $__astroCompiler_M[$t69 + 1] = chr(($t70 >> 8) & 255); $__astroCompiler_M[$t69 + 2] = chr(($t70 >> 16) & 255); $__astroCompiler_M[$t69 + 3] = chr(($t70 >> 24) & 255);
$t71 = $l2 + 52; $t72 = $l10; if ($t71 < 0 || $t71 + 4 > $__astroCompiler_N) __oob($t71);
$__astroCompiler_M[$t71] = chr($t72 & 255); $__astroCompiler_M[$t71 + 1] = chr(($t72 >> 8) & 255); $__astroCompiler_M[$t71 + 2] = chr(($t72 >> 16) & 255); $__astroCompiler_M[$t71 + 3] = chr(($t72 >> 24) & 255);
$t73 = $l2 + 24; $t74 = $l4; if ($t73 < 0 || $t73 + 4 > $__astroCompiler_N) __oob($t73);
$__astroCompiler_M[$t73] = chr($t74 & 255); $__astroCompiler_M[$t73 + 1] = chr(($t74 >> 8) & 255); $__astroCompiler_M[$t73 + 2] = chr(($t74 >> 16) & 255); $__astroCompiler_M[$t73 + 3] = chr(($t74 >> 24) & 255);
do {
do {
do {
$t75 = ($l4 === 4294967294);
if ($t75) { break 1; }
C9038::f9038(($l2 + 60) & 0xFFFFFFFF, $l1);
do {
$t76 = $l2 + 60; if ($t76 < 0 || $t76 + 4 > $__astroCompiler_N) __oob($t76);
$t77 = ((unpack('V', $__astroCompiler_M, $t76)[1]) !== 4294967294);
if ($t77) { break 1; }
$t78 = $l2 + 64; if ($t78 < 0 || $t78 + 8 > $__astroCompiler_N) __oob($t78);
$t79 = $l0 + 8; $t80 = unpack('P', $__astroCompiler_M, $t78)[1]; if ($t79 < 0 || $t79 + 8 > $__astroCompiler_N) __oob($t79);
__st64($__astroCompiler_M, $t79, $t80);
$t81 = $l0 + 4; $t82 = 5; if ($t81 < 0 || $t81 + 1 > $__astroCompiler_N) __oob($t81);
$__astroCompiler_M[$t81] = chr($t82 & 255);
$t83 = $l0; $t84 = 4294967294; if ($t83 < 0 || $t83 + 4 > $__astroCompiler_N) __oob($t83);
$__astroCompiler_M[$t83] = chr($t84 & 255); $__astroCompiler_M[$t83 + 1] = chr(($t84 >> 8) & 255); $__astroCompiler_M[$t83 + 2] = chr(($t84 >> 16) & 255); $__astroCompiler_M[$t83 + 3] = chr(($t84 >> 24) & 255);
break 3;
} while (false);
C7432::f7432(($l2 + 60) & 0xFFFFFFFF);
C7624::f7624(($l2 + 60) & 0xFFFFFFFF, $l1);
$t85 = $l2 + 64; if ($t85 < 0 || $t85 + 8 > $__astroCompiler_N) __oob($t85);
$l12 = unpack('P', $__astroCompiler_M, $t85)[1];
do {
$t86 = $l2 + 60; if ($t86 < 0 || $t86 + 4 > $__astroCompiler_N) __oob($t86);
$l1 = unpack('V', $__astroCompiler_M, $t86)[1];
$t87 = ($l1 === 4294967294);
if ($t87) { break 1; }
$t88 = $l2 + 88; if ($t88 < 0 || $t88 + 8 > $__astroCompiler_N) __oob($t88);
$t89 = $l0 + 28; $t90 = unpack('P', $__astroCompiler_M, $t88)[1]; if ($t89 < 0 || $t89 + 8 > $__astroCompiler_N) __oob($t89);
__st64($__astroCompiler_M, $t89, $t90);
$t91 = $l2 + 80; if ($t91 < 0 || $t91 + 8 > $__astroCompiler_N) __oob($t91);
$t92 = $l0 + 20; $t93 = unpack('P', $__astroCompiler_M, $t91)[1]; if ($t92 < 0 || $t92 + 8 > $__astroCompiler_N) __oob($t92);
__st64($__astroCompiler_M, $t92, $t93);
$t94 = $l2 + 72; if ($t94 < 0 || $t94 + 8 > $__astroCompiler_N) __oob($t94);
$t95 = $l0 + 12; $t96 = unpack('P', $__astroCompiler_M, $t94)[1]; if ($t95 < 0 || $t95 + 8 > $__astroCompiler_N) __oob($t95);
__st64($__astroCompiler_M, $t95, $t96);
$t97 = $l0 + 4; $t98 = $l12; if ($t97 < 0 || $t97 + 8 > $__astroCompiler_N) __oob($t97);
__st64($__astroCompiler_M, $t97, $t98);
$t99 = $l0; $t100 = $l1; if ($t99 < 0 || $t99 + 4 > $__astroCompiler_N) __oob($t99);
$__astroCompiler_M[$t99] = chr($t100 & 255); $__astroCompiler_M[$t99 + 1] = chr(($t100 >> 8) & 255); $__astroCompiler_M[$t99 + 2] = chr(($t100 >> 16) & 255); $__astroCompiler_M[$t99 + 3] = chr(($t100 >> 24) & 255);
break 3;
} while (false);
$t101 = $l0 + 8; $t102 = $l12; if ($t101 < 0 || $t101 + 8 > $__astroCompiler_N) __oob($t101);
__st64($__astroCompiler_M, $t101, $t102);
$t103 = $l0 + 4; $t104 = 1; if ($t103 < 0 || $t103 + 1 > $__astroCompiler_N) __oob($t103);
$__astroCompiler_M[$t103] = chr($t104 & 255);
$t105 = $l0; $t106 = 4294967294; if ($t105 < 0 || $t105 + 4 > $__astroCompiler_N) __oob($t105);
$__astroCompiler_M[$t105] = chr($t106 & 255); $__astroCompiler_M[$t105 + 1] = chr(($t106 >> 8) & 255); $__astroCompiler_M[$t105 + 2] = chr(($t106 >> 16) & 255); $__astroCompiler_M[$t105 + 3] = chr(($t106 >> 24) & 255);
C9433::f9433(($l2 + 24) & 0xFFFFFFFF);
break 3;
} while (false);
__copy($__astroCompiler_M, $l0, ($l2 + 24) & 0xFFFFFFFF, 36);
break 2;
} while (false);
C9433::f9433(($l2 + 24) & 0xFFFFFFFF);
} while (false);
$__astroCompiler_G0 = ($l2 + 112) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
