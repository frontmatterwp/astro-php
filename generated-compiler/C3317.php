<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C3317 {
public static function f3317($l0, $l1, $l2) {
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
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l18 = 0;
$l3 = ($__astroCompiler_G0 - 288) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l3;
$l4 = ($l1 + 68) & 0xFFFFFFFF;
C5931::f5931($l3, $l4);
$t0 = $l3 + 4; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l5 = ((unpack('V', $__astroCompiler_M, $t0)[1]) << (3 & 31)) & 0xFFFFFFFF;
$t1 = $l3; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l6 = unpack('V', $__astroCompiler_M, $t1)[1];
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t2 = ($l5 === 0);
if ($t2) { break 2; }
do {
do {
$t3 = $l6; if ($t3 < 0 || $t3 + 1 > $__astroCompiler_N) __oob($t3);
$t4 = ((ord($__astroCompiler_M[$t3])) !== 65);
if ($t4) { break 1; }
$t5 = (($l6 + 4) & 0xFFFFFFFF); if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$t6 = (unpack('V', $__astroCompiler_M, $t5)[1]) + 8; if ($t6 < 0 || $t6 + 1 > $__astroCompiler_N) __oob($t6);
$t7 = ((ord($__astroCompiler_M[$t6])) !== 255);
if ($t7) { break 2; }
} while (false);
$l6 = ($l6 + 8) & 0xFFFFFFFF;
$l5 = ($l5 + 4294967288) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
$t8 = $l1 + 72; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$t9 = $l2 + 352; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$l6 = unpack('V', $__astroCompiler_M, $t9)[1];
C1137::f1137(($l3 + 272) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t8)[1], $l6);
$t10 = $l1 + 80; $t11 = $l6; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$__astroCompiler_M[$t10] = chr($t11 & 255); $__astroCompiler_M[$t10 + 1] = chr(($t11 >> 8) & 255); $__astroCompiler_M[$t10 + 2] = chr(($t11 >> 16) & 255); $__astroCompiler_M[$t10 + 3] = chr(($t11 >> 24) & 255);
$t12 = $l1 + 72; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
$l6 = unpack('V', $__astroCompiler_M, $t12)[1];
$t13 = $l1 + 72; $t14 = 0; if ($t13 < 0 || $t13 + 8 > $__astroCompiler_N) __oob($t13);
__st64($__astroCompiler_M, $t13, $t14);
$t15 = $l1 + 68; if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
$l5 = unpack('V', $__astroCompiler_M, $t15)[1];
$t16 = $l1 + 68; $t17 = 4; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
$__astroCompiler_M[$t16] = chr($t17 & 255); $__astroCompiler_M[$t16 + 1] = chr(($t17 >> 8) & 255); $__astroCompiler_M[$t16 + 2] = chr(($t17 >> 16) & 255); $__astroCompiler_M[$t16 + 3] = chr(($t17 >> 24) & 255);
$l7 = ($l6 << (3 & 31)) & 0xFFFFFFFF;
$l8 = ($l5 + $l7) & 0xFFFFFFFF;
$t18 = $l3 + 12; $t19 = $l8; if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
$__astroCompiler_M[$t18] = chr($t19 & 255); $__astroCompiler_M[$t18 + 1] = chr(($t19 >> 8) & 255); $__astroCompiler_M[$t18 + 2] = chr(($t19 >> 16) & 255); $__astroCompiler_M[$t18 + 3] = chr(($t19 >> 24) & 255);
$l9 = ($l3 + 180) & 0xFFFFFFFF;
$l10 = ((($l3 + 136) & 0xFFFFFFFF) + 9) & 0xFFFFFFFF;
$l11 = ((($l3 + 105) & 0xFFFFFFFF) + 3) & 0xFFFFFFFF;
$l12 = (($l3 + 52) & 0xFFFFFFFF) | 1;
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
do {
do {
$t20 = ($l7 === 0);
if ($t20) { break 1; }
$t21 = $l5 + 4; if ($t21 < 0 || $t21 + 4 > $__astroCompiler_N) __oob($t21);
$l6 = unpack('V', $__astroCompiler_M, $t21)[1];
do {
$t22 = $l5; if ($t22 < 0 || $t22 + 1 > $__astroCompiler_N) __oob($t22);
$l13 = ord($__astroCompiler_M[$t22]);
$t23 = ($l13 !== 65);
if ($t23) { break 1; }
$t24 = $l6 + 8; if ($t24 < 0 || $t24 + 1 > $__astroCompiler_N) __oob($t24);
$l14 = ord($__astroCompiler_M[$t24]);
$t25 = ($l14 !== 255);
if ($t25) { break 3; }
} while (false);
C2734::f2734(($l3 + 272) & 0xFFFFFFFF, $l13, $l6);
break 3;
} while (false);
$t26 = $l3 + 8; $t27 = $l8; if ($t26 < 0 || $t26 + 4 > $__astroCompiler_N) __oob($t26);
$__astroCompiler_M[$t26] = chr($t27 & 255); $__astroCompiler_M[$t26 + 1] = chr(($t27 >> 8) & 255); $__astroCompiler_M[$t26 + 2] = chr(($t27 >> 16) & 255); $__astroCompiler_M[$t26 + 3] = chr(($t27 >> 24) & 255);
C1330::f1330(($l3 + 8) & 0xFFFFFFFF);
$t28 = $l3 + 280; if ($t28 < 0 || $t28 + 8 > $__astroCompiler_N) __oob($t28);
$t29 = $l4 + 8; $t30 = unpack('P', $__astroCompiler_M, $t28)[1]; if ($t29 < 0 || $t29 + 8 > $__astroCompiler_N) __oob($t29);
__st64($__astroCompiler_M, $t29, $t30);
$t31 = $l3 + 272; if ($t31 < 0 || $t31 + 8 > $__astroCompiler_N) __oob($t31);
$t32 = $l4; $t33 = unpack('P', $__astroCompiler_M, $t31)[1]; if ($t32 < 0 || $t32 + 8 > $__astroCompiler_N) __oob($t32);
__st64($__astroCompiler_M, $t32, $t33);
break 5;
} while (false);
$t34 = $l6 + 4; if ($t34 < 0 || $t34 + 4 > $__astroCompiler_N) __oob($t34);
$l15 = unpack('V', $__astroCompiler_M, $t34)[1];
$t35 = $l6; if ($t35 < 0 || $t35 + 4 > $__astroCompiler_N) __oob($t35);
$l16 = unpack('V', $__astroCompiler_M, $t35)[1];
__copy($__astroCompiler_M, $l12, ($l6 + 9) & 0xFFFFFFFF, 35);
$t36 = $l3 + 52; $t37 = $l14; if ($t36 < 0 || $t36 + 1 > $__astroCompiler_N) __oob($t36);
$__astroCompiler_M[$t36] = chr($t37 & 255);
$t38 = $l6 + 68; if ($t38 < 0 || $t38 + 8 > $__astroCompiler_N) __oob($t38);
$t39 = $l3 + 40; $t40 = unpack('P', $__astroCompiler_M, $t38)[1]; if ($t39 < 0 || $t39 + 8 > $__astroCompiler_N) __oob($t39);
__st64($__astroCompiler_M, $t39, $t40);
$t41 = $l6 + 60; if ($t41 < 0 || $t41 + 8 > $__astroCompiler_N) __oob($t41);
$t42 = $l3 + 32; $t43 = unpack('P', $__astroCompiler_M, $t41)[1]; if ($t42 < 0 || $t42 + 8 > $__astroCompiler_N) __oob($t42);
__st64($__astroCompiler_M, $t42, $t43);
$t44 = $l6 + 52; if ($t44 < 0 || $t44 + 8 > $__astroCompiler_N) __oob($t44);
$t45 = $l3 + 24; $t46 = unpack('P', $__astroCompiler_M, $t44)[1]; if ($t45 < 0 || $t45 + 8 > $__astroCompiler_N) __oob($t45);
__st64($__astroCompiler_M, $t45, $t46);
$t47 = $l6 + 44; if ($t47 < 0 || $t47 + 8 > $__astroCompiler_N) __oob($t47);
$t48 = $l3 + 16; $t49 = unpack('P', $__astroCompiler_M, $t47)[1]; if ($t48 < 0 || $t48 + 8 > $__astroCompiler_N) __oob($t48);
__st64($__astroCompiler_M, $t48, $t49);
$t50 = $l6 + 84; if ($t50 < 0 || $t50 + 1 > $__astroCompiler_N) __oob($t50);
$l17 = ord($__astroCompiler_M[$t50]);
$t51 = C2791::f2791($l1);
$l6 = $t51;
C1542::f1542(($l3 + 136) & 0xFFFFFFFF, ($l3 + 52) & 0xFFFFFFFF);
$t52 = $l3 + 140; if ($t52 < 0 || $t52 + 4 > $__astroCompiler_N) __oob($t52);
$t53 = $l3 + 144; if ($t53 < 0 || $t53 + 4 > $__astroCompiler_N) __oob($t53);
C1018::f1018(($l3 + 88) & 0xFFFFFFFF, $l2, unpack('V', $__astroCompiler_M, $t52)[1], unpack('V', $__astroCompiler_M, $t53)[1], $l6, 64);
C20::f20(($l3 + 136) & 0xFFFFFFFF);
$t54 = $l3 + 100; if ($t54 < 0 || $t54 + 4 > $__astroCompiler_N) __oob($t54);
$l14 = unpack('V', $__astroCompiler_M, $t54)[1];
do {
do {
$t55 = $l2 + 352; if ($t55 < 0 || $t55 + 4 > $__astroCompiler_N) __oob($t55);
$l18 = unpack('V', $__astroCompiler_M, $t55)[1];
$t56 = $l18 + 8; if ($t56 < 0 || $t56 + 4 > $__astroCompiler_N) __oob($t56);
$l13 = unpack('V', $__astroCompiler_M, $t56)[1];
$t57 = $l13 + 16; if ($t57 < 0 || $t57 + 4 > $__astroCompiler_N) __oob($t57);
$l6 = unpack('V', $__astroCompiler_M, $t57)[1];
$t58 = ($l6 < 40);
if ($t58) { break 1; }
$l6 = (($l6 + 4294967256) & 0xFFFFFFFF) & 4294967292;
$t59 = $l13; if ($t59 < 0 || $t59 + 4 > $__astroCompiler_N) __oob($t59);
$t60 = ($l6 < (unpack('V', $__astroCompiler_M, $t59)[1]));
if ($t60) { break 1; }
$t61 = $l13 + 16; $t62 = $l6; if ($t61 < 0 || $t61 + 4 > $__astroCompiler_N) __oob($t61);
$__astroCompiler_M[$t61] = chr($t62 & 255); $__astroCompiler_M[$t61 + 1] = chr(($t62 >> 8) & 255); $__astroCompiler_M[$t61 + 2] = chr(($t62 >> 16) & 255); $__astroCompiler_M[$t61 + 3] = chr(($t62 >> 24) & 255);
break 2;
} while (false);
$t63 = C7214::f7214($l18, 4, 40);
$l6 = $t63;
$t64 = ($l6 === 0);
if ($t64) { break 4; }
} while (false);
$t65 = $l3 + 88; if ($t65 < 0 || $t65 + 8 > $__astroCompiler_N) __oob($t65);
$t66 = $l6 + 16; $t67 = unpack('P', $__astroCompiler_M, $t65)[1]; if ($t66 < 0 || $t66 + 8 > $__astroCompiler_N) __oob($t66);
__st64($__astroCompiler_M, $t66, $t67);
$t68 = $l6 + 8; $t69 = 0; if ($t68 < 0 || $t68 + 8 > $__astroCompiler_N) __oob($t68);
__st64($__astroCompiler_M, $t68, $t69);
$t70 = $l6; $t71 = 0; if ($t70 < 0 || $t70 + 8 > $__astroCompiler_N) __oob($t70);
__st64($__astroCompiler_M, $t70, $t71);
$t72 = $l3 + 96; if ($t72 < 0 || $t72 + 4 > $__astroCompiler_N) __oob($t72);
$t73 = $l6 + 24; $t74 = unpack('V', $__astroCompiler_M, $t72)[1]; if ($t73 < 0 || $t73 + 4 > $__astroCompiler_N) __oob($t73);
$__astroCompiler_M[$t73] = chr($t74 & 255); $__astroCompiler_M[$t73 + 1] = chr(($t74 >> 8) & 255); $__astroCompiler_M[$t73 + 2] = chr(($t74 >> 16) & 255); $__astroCompiler_M[$t73 + 3] = chr(($t74 >> 24) & 255);
$t75 = $l6 + 36; $t76 = 4294967295; if ($t75 < 0 || $t75 + 4 > $__astroCompiler_N) __oob($t75);
$__astroCompiler_M[$t75] = chr($t76 & 255); $__astroCompiler_M[$t75 + 1] = chr(($t76 >> 8) & 255); $__astroCompiler_M[$t75 + 2] = chr(($t76 >> 16) & 255); $__astroCompiler_M[$t75 + 3] = chr(($t76 >> 24) & 255);
$t77 = $l6 + 32; $t78 = $l14; if ($t77 < 0 || $t77 + 4 > $__astroCompiler_N) __oob($t77);
$__astroCompiler_M[$t77] = chr($t78 & 255); $__astroCompiler_M[$t77 + 1] = chr(($t78 >> 8) & 255); $__astroCompiler_M[$t77 + 2] = chr(($t78 >> 16) & 255); $__astroCompiler_M[$t77 + 3] = chr(($t78 >> 24) & 255);
$t79 = $l6 + 28; $t80 = 4294967295; if ($t79 < 0 || $t79 + 4 > $__astroCompiler_N) __oob($t79);
$__astroCompiler_M[$t79] = chr($t80 & 255); $__astroCompiler_M[$t79 + 1] = chr(($t80 >> 8) & 255); $__astroCompiler_M[$t79 + 2] = chr(($t80 >> 16) & 255); $__astroCompiler_M[$t79 + 3] = chr(($t80 >> 24) & 255);
do {
do {
$t81 = $l2 + 352; if ($t81 < 0 || $t81 + 4 > $__astroCompiler_N) __oob($t81);
$l14 = unpack('V', $__astroCompiler_M, $t81)[1];
$t82 = $l14 + 8; if ($t82 < 0 || $t82 + 4 > $__astroCompiler_N) __oob($t82);
$l18 = unpack('V', $__astroCompiler_M, $t82)[1];
$t83 = $l18 + 16; if ($t83 < 0 || $t83 + 4 > $__astroCompiler_N) __oob($t83);
$l13 = unpack('V', $__astroCompiler_M, $t83)[1];
$t84 = ($l13 < 8);
if ($t84) { break 1; }
$l13 = (($l13 + 4294967288) & 0xFFFFFFFF) & 4294967292;
$t85 = $l18; if ($t85 < 0 || $t85 + 4 > $__astroCompiler_N) __oob($t85);
$t86 = ($l13 < (unpack('V', $__astroCompiler_M, $t85)[1]));
if ($t86) { break 1; }
$t87 = $l18 + 16; $t88 = $l13; if ($t87 < 0 || $t87 + 4 > $__astroCompiler_N) __oob($t87);
$__astroCompiler_M[$t87] = chr($t88 & 255); $__astroCompiler_M[$t87 + 1] = chr(($t88 >> 8) & 255); $__astroCompiler_M[$t87 + 2] = chr(($t88 >> 16) & 255); $__astroCompiler_M[$t87 + 3] = chr(($t88 >> 24) & 255);
break 2;
} while (false);
$t89 = C7214::f7214($l14, 4, 8);
$l13 = $t89;
$t90 = ($l13 === 0);
if ($t90) { break 4; }
} while (false);
$t91 = $l13 + 4; $t92 = $l6; if ($t91 < 0 || $t91 + 4 > $__astroCompiler_N) __oob($t91);
$__astroCompiler_M[$t91] = chr($t92 & 255); $__astroCompiler_M[$t91 + 1] = chr(($t92 >> 8) & 255); $__astroCompiler_M[$t91 + 2] = chr(($t92 >> 16) & 255); $__astroCompiler_M[$t91 + 3] = chr(($t92 >> 24) & 255);
$t93 = $l13; $t94 = 2; if ($t93 < 0 || $t93 + 4 > $__astroCompiler_N) __oob($t93);
$__astroCompiler_M[$t93] = chr($t94 & 255); $__astroCompiler_M[$t93 + 1] = chr(($t94 >> 8) & 255); $__astroCompiler_M[$t93 + 2] = chr(($t94 >> 16) & 255); $__astroCompiler_M[$t93 + 3] = chr(($t94 >> 24) & 255);
$t95 = $l3 + 148; $t96 = $l14; if ($t95 < 0 || $t95 + 4 > $__astroCompiler_N) __oob($t95);
$__astroCompiler_M[$t95] = chr($t96 & 255); $__astroCompiler_M[$t95 + 1] = chr(($t96 >> 8) & 255); $__astroCompiler_M[$t95 + 2] = chr(($t96 >> 16) & 255); $__astroCompiler_M[$t95 + 3] = chr(($t96 >> 24) & 255);
$t97 = $l3 + 140; $t98 = 4294967297; if ($t97 < 0 || $t97 + 8 > $__astroCompiler_N) __oob($t97);
__st64($__astroCompiler_M, $t97, $t98);
$t99 = $l3 + 136; $t100 = $l13; if ($t99 < 0 || $t99 + 4 > $__astroCompiler_N) __oob($t99);
$__astroCompiler_M[$t99] = chr($t100 & 255); $__astroCompiler_M[$t99 + 1] = chr(($t100 >> 8) & 255); $__astroCompiler_M[$t99 + 2] = chr(($t100 >> 16) & 255); $__astroCompiler_M[$t99 + 3] = chr(($t100 >> 24) & 255);
$l6 = $l17 & 1;
$t101 = C1102::f1102($l14, ($l3 + 136) & 0xFFFFFFFF, ($l3 + 16) & 0xFFFFFFFF, $l6);
C2734::f2734(($l3 + 272) & 0xFFFFFFFF, 64, $t101);
C1071::f1071(($l3 + 136) & 0xFFFFFFFF, ($l3 + 88) & 0xFFFFFFFF, $l2);
$t102 = $l3 + 160; if ($t102 < 0 || $t102 + 4 > $__astroCompiler_N) __oob($t102);
$t103 = $l11 + 24; $t104 = unpack('V', $__astroCompiler_M, $t102)[1]; if ($t103 < 0 || $t103 + 4 > $__astroCompiler_N) __oob($t103);
$__astroCompiler_M[$t103] = chr($t104 & 255); $__astroCompiler_M[$t103 + 1] = chr(($t104 >> 8) & 255); $__astroCompiler_M[$t103 + 2] = chr(($t104 >> 16) & 255); $__astroCompiler_M[$t103 + 3] = chr(($t104 >> 24) & 255);
$t105 = $l3 + 152; if ($t105 < 0 || $t105 + 8 > $__astroCompiler_N) __oob($t105);
$t106 = $l11 + 16; $t107 = unpack('P', $__astroCompiler_M, $t105)[1]; if ($t106 < 0 || $t106 + 8 > $__astroCompiler_N) __oob($t106);
__st64($__astroCompiler_M, $t106, $t107);
$t108 = $l3 + 144; if ($t108 < 0 || $t108 + 8 > $__astroCompiler_N) __oob($t108);
$t109 = $l11 + 8; $t110 = unpack('P', $__astroCompiler_M, $t108)[1]; if ($t109 < 0 || $t109 + 8 > $__astroCompiler_N) __oob($t109);
__st64($__astroCompiler_M, $t109, $t110);
$t111 = $l3 + 136; if ($t111 < 0 || $t111 + 8 > $__astroCompiler_N) __oob($t111);
$t112 = $l11; $t113 = unpack('P', $__astroCompiler_M, $t111)[1]; if ($t112 < 0 || $t112 + 8 > $__astroCompiler_N) __oob($t112);
__st64($__astroCompiler_M, $t112, $t113);
__copy($__astroCompiler_M, $l9, ($l3 + 52) & 0xFFFFFFFF, 36);
$t114 = $l3 + 105; if ($t114 < 0 || $t114 + 8 > $__astroCompiler_N) __oob($t114);
$t115 = $l10; $t116 = unpack('P', $__astroCompiler_M, $t114)[1]; if ($t115 < 0 || $t115 + 8 > $__astroCompiler_N) __oob($t115);
__st64($__astroCompiler_M, $t115, $t116);
$t117 = $l3 + 113; if ($t117 < 0 || $t117 + 8 > $__astroCompiler_N) __oob($t117);
$t118 = $l10 + 8; $t119 = unpack('P', $__astroCompiler_M, $t117)[1]; if ($t118 < 0 || $t118 + 8 > $__astroCompiler_N) __oob($t118);
__st64($__astroCompiler_M, $t118, $t119);
$t120 = $l3 + 121; if ($t120 < 0 || $t120 + 8 > $__astroCompiler_N) __oob($t120);
$t121 = $l10 + 16; $t122 = unpack('P', $__astroCompiler_M, $t120)[1]; if ($t121 < 0 || $t121 + 8 > $__astroCompiler_N) __oob($t121);
__st64($__astroCompiler_M, $t121, $t122);
$t123 = $l3 + 128; if ($t123 < 0 || $t123 + 8 > $__astroCompiler_N) __oob($t123);
$t124 = $l10 + 23; $t125 = unpack('P', $__astroCompiler_M, $t123)[1]; if ($t124 < 0 || $t124 + 8 > $__astroCompiler_N) __oob($t124);
__st64($__astroCompiler_M, $t124, $t125);
$t126 = $l3 + 144; $t127 = 1; if ($t126 < 0 || $t126 + 1 > $__astroCompiler_N) __oob($t126);
$__astroCompiler_M[$t126] = chr($t127 & 255);
$t128 = $l3 + 140; $t129 = $l15; if ($t128 < 0 || $t128 + 4 > $__astroCompiler_N) __oob($t128);
$__astroCompiler_M[$t128] = chr($t129 & 255); $__astroCompiler_M[$t128 + 1] = chr(($t129 >> 8) & 255); $__astroCompiler_M[$t128 + 2] = chr(($t129 >> 16) & 255); $__astroCompiler_M[$t128 + 3] = chr(($t129 >> 24) & 255);
$t130 = $l3 + 136; $t131 = $l16; if ($t130 < 0 || $t130 + 4 > $__astroCompiler_N) __oob($t130);
$__astroCompiler_M[$t130] = chr($t131 & 255); $__astroCompiler_M[$t130 + 1] = chr(($t131 >> 8) & 255); $__astroCompiler_M[$t130 + 2] = chr(($t131 >> 16) & 255); $__astroCompiler_M[$t130 + 3] = chr(($t131 >> 24) & 255);
$t132 = $l3 + 220; $t133 = $l17; if ($t132 < 0 || $t132 + 1 > $__astroCompiler_N) __oob($t132);
$__astroCompiler_M[$t132] = chr($t133 & 255);
$t134 = $l3 + 216; $t135 = 4294967295; if ($t134 < 0 || $t134 + 4 > $__astroCompiler_N) __oob($t134);
$__astroCompiler_M[$t134] = chr($t135 & 255); $__astroCompiler_M[$t134 + 1] = chr(($t135 >> 8) & 255); $__astroCompiler_M[$t134 + 2] = chr(($t135 >> 16) & 255); $__astroCompiler_M[$t134 + 3] = chr(($t135 >> 24) & 255);
$t136 = $l2 + 352; if ($t136 < 0 || $t136 + 4 > $__astroCompiler_N) __oob($t136);
$l13 = unpack('V', $__astroCompiler_M, $t136)[1];
C1151::f1151(($l3 + 224) & 0xFFFFFFFF, $l13, ($l3 + 136) & 0xFFFFFFFF);
$t137 = $l3 + 268; $t138 = 2; if ($t137 < 0 || $t137 + 1 > $__astroCompiler_N) __oob($t137);
$__astroCompiler_M[$t137] = chr($t138 & 255);
$t139 = C1110::f1110($l13, $l16, $l15, ($l3 + 224) & 0xFFFFFFFF, ($l3 + 240) & 0xFFFFFFFF, $l6);
C2734::f2734(($l3 + 272) & 0xFFFFFFFF, 67, $t139);
} while (false);
$l5 = ($l5 + 8) & 0xFFFFFFFF;
$l7 = ($l7 + 4294967288) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C7216::f7216();
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__astroCompiler_G0 = ($l3 + 288) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
