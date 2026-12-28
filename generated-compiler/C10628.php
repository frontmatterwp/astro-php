<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C10628 {
public static function f10628($l0, $l1) {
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
C7511::f7511(($l2 + 64) & 0xFFFFFFFF, $l1);
$t0 = $l2 + 68; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l3 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = $l2 + 64; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l4 = unpack('V', $__astroCompiler_M, $t1)[1];
C10468::f10468(($l2 + 160) & 0xFFFFFFFF, $l1);
$t2 = $l2 + 164; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l5 = unpack('V', $__astroCompiler_M, $t2)[1];
do {
do {
$t3 = $l2 + 160; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$l6 = unpack('V', $__astroCompiler_M, $t3)[1];
$t4 = ($l6 === 4294967295);
if ($t4) { break 1; }
$t5 = $l2 + 176; if ($t5 < 0 || $t5 + 8 > $__astroCompiler_N) __oob($t5);
$t6 = $l0 + 20; $t7 = unpack('P', $__astroCompiler_M, $t5)[1]; if ($t6 < 0 || $t6 + 8 > $__astroCompiler_N) __oob($t6);
__st64($__astroCompiler_M, $t6, $t7);
$t8 = $l2 + 168; if ($t8 < 0 || $t8 + 8 > $__astroCompiler_N) __oob($t8);
$t9 = $l0 + 12; $t10 = unpack('P', $__astroCompiler_M, $t8)[1]; if ($t9 < 0 || $t9 + 8 > $__astroCompiler_N) __oob($t9);
__st64($__astroCompiler_M, $t9, $t10);
$t11 = $l2 + 184; if ($t11 < 0 || $t11 + 8 > $__astroCompiler_N) __oob($t11);
$t12 = $l0 + 28; $t13 = unpack('P', $__astroCompiler_M, $t11)[1]; if ($t12 < 0 || $t12 + 8 > $__astroCompiler_N) __oob($t12);
__st64($__astroCompiler_M, $t12, $t13);
$t14 = $l0 + 8; $t15 = $l5; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
$__astroCompiler_M[$t14] = chr($t15 & 255); $__astroCompiler_M[$t14 + 1] = chr(($t15 >> 8) & 255); $__astroCompiler_M[$t14 + 2] = chr(($t15 >> 16) & 255); $__astroCompiler_M[$t14 + 3] = chr(($t15 >> 24) & 255);
$t16 = $l0 + 4; $t17 = $l6; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
$__astroCompiler_M[$t16] = chr($t17 & 255); $__astroCompiler_M[$t16 + 1] = chr(($t17 >> 8) & 255); $__astroCompiler_M[$t16 + 2] = chr(($t17 >> 16) & 255); $__astroCompiler_M[$t16 + 3] = chr(($t17 >> 24) & 255);
$t18 = $l0; $t19 = 4294967295; if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
$__astroCompiler_M[$t18] = chr($t19 & 255); $__astroCompiler_M[$t18 + 1] = chr(($t19 >> 8) & 255); $__astroCompiler_M[$t18 + 2] = chr(($t19 >> 16) & 255); $__astroCompiler_M[$t18 + 3] = chr(($t19 >> 24) & 255);
break 2;
} while (false);
C244::f244(($l2 + 56) & 0xFFFFFFFF, $l5);
$t20 = $l2 + 56; if ($t20 < 0 || $t20 + 4 > $__astroCompiler_N) __oob($t20);
$t21 = $l2 + 60; if ($t21 < 0 || $t21 + 4 > $__astroCompiler_N) __oob($t21);
C7513::f7513(($l2 + 48) & 0xFFFFFFFF, ($l2 + 74) & 0xFFFFFFFF, 6, unpack('V', $__astroCompiler_M, $t20)[1], unpack('V', $__astroCompiler_M, $t21)[1]);
do {
do {
do {
do {
do {
$t22 = $l2 + 48; if ($t22 < 0 || $t22 + 4 > $__astroCompiler_N) __oob($t22);
$l6 = unpack('V', $__astroCompiler_M, $t22)[1];
$l7 = ($l6) ? $l6 : 1198568;
$t23 = $l2 + 52; if ($t23 < 0 || $t23 + 4 > $__astroCompiler_N) __oob($t23);
$l6 = ($l6) ? (unpack('V', $__astroCompiler_M, $t23)[1]) : 1;
$t24 = C716::f716($l7, $l6, 1209848, 3);
$t25 = $t24;
if ($t25) { break 1; }
$t26 = C716::f716($l7, $l6, 1209862, 6);
$t27 = $t26;
if ($t27) { break 2; }
$t28 = C716::f716($l7, $l6, 1209945, 5);
$t29 = $t28;
if ($t29) { break 3; }
C7514::f7514(($l2 + 40) & 0xFFFFFFFF, $l5);
$l5 = 2;
$t30 = $l2 + 44; if ($t30 < 0 || $t30 + 4 > $__astroCompiler_N) __oob($t30);
$l7 = unpack('V', $__astroCompiler_M, $t30)[1];
$t31 = $l2 + 40; if ($t31 < 0 || $t31 + 4 > $__astroCompiler_N) __oob($t31);
$l6 = unpack('V', $__astroCompiler_M, $t31)[1];
break 5;
} while (false);
$t32 = $l1 + 5; if ($t32 < 0 || $t32 + 1 > $__astroCompiler_N) __oob($t32);
$l6 = ord($__astroCompiler_M[$t32]);
$t33 = $l1; if ($t33 < 0 || $t33 + 4 > $__astroCompiler_N) __oob($t33);
$l5 = unpack('V', $__astroCompiler_M, $t33)[1];
$t34 = $l5 + 28; if ($t34 < 0 || $t34 + 4 > $__astroCompiler_N) __oob($t34);
$l3 = unpack('V', $__astroCompiler_M, $t34)[1];
$t35 = $l5 + 24; if ($t35 < 0 || $t35 + 4 > $__astroCompiler_N) __oob($t35);
$l4 = unpack('V', $__astroCompiler_M, $t35)[1];
$t36 = $l5 + 20; if ($t36 < 0 || $t36 + 4 > $__astroCompiler_N) __oob($t36);
$l5 = unpack('V', $__astroCompiler_M, $t36)[1];
C9176::f9176(($l2 + 80) & 0xFFFFFFFF, $l1, 1209945, 5);
do {
$t37 = $l2 + 80; if ($t37 < 0 || $t37 + 4 > $__astroCompiler_N) __oob($t37);
$t38 = ((unpack('V', $__astroCompiler_M, $t37)[1]) === 4294967295);
if ($t38) { break 1; }
$t39 = $l1 + 5; $t40 = $l6; if ($t39 < 0 || $t39 + 1 > $__astroCompiler_N) __oob($t39);
$__astroCompiler_M[$t39] = chr($t40 & 255);
$t41 = $l1; if ($t41 < 0 || $t41 + 4 > $__astroCompiler_N) __oob($t41);
$l1 = unpack('V', $__astroCompiler_M, $t41)[1];
$t42 = $l1 + 28; $t43 = $l3; if ($t42 < 0 || $t42 + 4 > $__astroCompiler_N) __oob($t42);
$__astroCompiler_M[$t42] = chr($t43 & 255); $__astroCompiler_M[$t42 + 1] = chr(($t43 >> 8) & 255); $__astroCompiler_M[$t42 + 2] = chr(($t43 >> 16) & 255); $__astroCompiler_M[$t42 + 3] = chr(($t43 >> 24) & 255);
$t44 = $l1 + 24; $t45 = $l4; if ($t44 < 0 || $t44 + 4 > $__astroCompiler_N) __oob($t44);
$__astroCompiler_M[$t44] = chr($t45 & 255); $__astroCompiler_M[$t44 + 1] = chr(($t45 >> 8) & 255); $__astroCompiler_M[$t44 + 2] = chr(($t45 >> 16) & 255); $__astroCompiler_M[$t44 + 3] = chr(($t45 >> 24) & 255);
$t46 = $l1 + 20; $t47 = $l5; if ($t46 < 0 || $t46 + 4 > $__astroCompiler_N) __oob($t46);
$__astroCompiler_M[$t46] = chr($t47 & 255); $__astroCompiler_M[$t46 + 1] = chr(($t47 >> 8) & 255); $__astroCompiler_M[$t46 + 2] = chr(($t47 >> 16) & 255); $__astroCompiler_M[$t46 + 3] = chr(($t47 >> 24) & 255);
} while (false);
$t48 = $l2 + 80; if ($t48 < 0 || $t48 + 4 > $__astroCompiler_N) __oob($t48);
$l5 = (((unpack('V', $__astroCompiler_M, $t48)[1]) === 4294967295)) ? 2 : 0;
C7422::f7422(($l2 + 80) & 0xFFFFFFFF);
break 3;
} while (false);
$t49 = $l1 + 5; if ($t49 < 0 || $t49 + 1 > $__astroCompiler_N) __oob($t49);
$l6 = ord($__astroCompiler_M[$t49]);
$t50 = $l1; if ($t50 < 0 || $t50 + 4 > $__astroCompiler_N) __oob($t50);
$l5 = unpack('V', $__astroCompiler_M, $t50)[1];
$t51 = $l5 + 28; if ($t51 < 0 || $t51 + 4 > $__astroCompiler_N) __oob($t51);
$l3 = unpack('V', $__astroCompiler_M, $t51)[1];
$t52 = $l5 + 24; if ($t52 < 0 || $t52 + 4 > $__astroCompiler_N) __oob($t52);
$l4 = unpack('V', $__astroCompiler_M, $t52)[1];
$t53 = $l5 + 20; if ($t53 < 0 || $t53 + 4 > $__astroCompiler_N) __oob($t53);
$l5 = unpack('V', $__astroCompiler_M, $t53)[1];
C9176::f9176(($l2 + 112) & 0xFFFFFFFF, $l1, 1209945, 5);
do {
$t54 = $l2 + 112; if ($t54 < 0 || $t54 + 4 > $__astroCompiler_N) __oob($t54);
$t55 = ((unpack('V', $__astroCompiler_M, $t54)[1]) === 4294967295);
if ($t55) { break 1; }
$t56 = $l1 + 5; $t57 = $l6; if ($t56 < 0 || $t56 + 1 > $__astroCompiler_N) __oob($t56);
$__astroCompiler_M[$t56] = chr($t57 & 255);
$t58 = $l1; if ($t58 < 0 || $t58 + 4 > $__astroCompiler_N) __oob($t58);
$l1 = unpack('V', $__astroCompiler_M, $t58)[1];
$t59 = $l1 + 28; $t60 = $l3; if ($t59 < 0 || $t59 + 4 > $__astroCompiler_N) __oob($t59);
$__astroCompiler_M[$t59] = chr($t60 & 255); $__astroCompiler_M[$t59 + 1] = chr(($t60 >> 8) & 255); $__astroCompiler_M[$t59 + 2] = chr(($t60 >> 16) & 255); $__astroCompiler_M[$t59 + 3] = chr(($t60 >> 24) & 255);
$t61 = $l1 + 24; $t62 = $l4; if ($t61 < 0 || $t61 + 4 > $__astroCompiler_N) __oob($t61);
$__astroCompiler_M[$t61] = chr($t62 & 255); $__astroCompiler_M[$t61 + 1] = chr(($t62 >> 8) & 255); $__astroCompiler_M[$t61 + 2] = chr(($t62 >> 16) & 255); $__astroCompiler_M[$t61 + 3] = chr(($t62 >> 24) & 255);
$t63 = $l1 + 20; $t64 = $l5; if ($t63 < 0 || $t63 + 4 > $__astroCompiler_N) __oob($t63);
$__astroCompiler_M[$t63] = chr($t64 & 255); $__astroCompiler_M[$t63 + 1] = chr(($t64 >> 8) & 255); $__astroCompiler_M[$t63 + 2] = chr(($t64 >> 16) & 255); $__astroCompiler_M[$t63 + 3] = chr(($t64 >> 24) & 255);
} while (false);
$t65 = $l2 + 112; if ($t65 < 0 || $t65 + 4 > $__astroCompiler_N) __oob($t65);
$l5 = (((unpack('V', $__astroCompiler_M, $t65)[1]) === 4294967295)) ? 3 : 1;
C7422::f7422(($l2 + 112) & 0xFFFFFFFF);
break 2;
} while (false);
C7511::f7511(($l2 + 32) & 0xFFFFFFFF, $l1);
$t66 = $l1 + 5; if ($t66 < 0 || $t66 + 1 > $__astroCompiler_N) __oob($t66);
$l8 = ord($__astroCompiler_M[$t66]);
$t67 = $l1; if ($t67 < 0 || $t67 + 4 > $__astroCompiler_N) __oob($t67);
$l5 = unpack('V', $__astroCompiler_M, $t67)[1];
$t68 = $l5 + 20; if ($t68 < 0 || $t68 + 4 > $__astroCompiler_N) __oob($t68);
$l9 = unpack('V', $__astroCompiler_M, $t68)[1];
$t69 = $l5 + 24; if ($t69 < 0 || $t69 + 4 > $__astroCompiler_N) __oob($t69);
$l10 = unpack('V', $__astroCompiler_M, $t69)[1];
$t70 = $l5 + 28; if ($t70 < 0 || $t70 + 4 > $__astroCompiler_N) __oob($t70);
$l11 = unpack('V', $__astroCompiler_M, $t70)[1];
$t71 = $l2 + 36; if ($t71 < 0 || $t71 + 4 > $__astroCompiler_N) __oob($t71);
$l3 = unpack('V', $__astroCompiler_M, $t71)[1];
$t72 = $l2 + 32; if ($t72 < 0 || $t72 + 4 > $__astroCompiler_N) __oob($t72);
$l4 = unpack('V', $__astroCompiler_M, $t72)[1];
C10468::f10468(($l2 + 160) & 0xFFFFFFFF, $l1);
$t73 = $l2 + 164; if ($t73 < 0 || $t73 + 4 > $__astroCompiler_N) __oob($t73);
$l6 = unpack('V', $__astroCompiler_M, $t73)[1];
do {
do {
$t74 = $l2 + 160; if ($t74 < 0 || $t74 + 4 > $__astroCompiler_N) __oob($t74);
$l5 = unpack('V', $__astroCompiler_M, $t74)[1];
$t75 = ($l5 === 4294967295);
if ($t75) { break 1; }
$t76 = $l2 + 172; if ($t76 < 0 || $t76 + 8 > $__astroCompiler_N) __oob($t76);
$t77 = $l2 + 144; $t78 = unpack('P', $__astroCompiler_M, $t76)[1]; if ($t77 < 0 || $t77 + 8 > $__astroCompiler_N) __oob($t77);
__st64($__astroCompiler_M, $t77, $t78);
$t79 = $l2 + 180; if ($t79 < 0 || $t79 + 4 > $__astroCompiler_N) __oob($t79);
$t80 = $l2 + 152; $t81 = unpack('V', $__astroCompiler_M, $t79)[1]; if ($t80 < 0 || $t80 + 4 > $__astroCompiler_N) __oob($t80);
$__astroCompiler_M[$t80] = chr($t81 & 255); $__astroCompiler_M[$t80 + 1] = chr(($t81 >> 8) & 255); $__astroCompiler_M[$t80 + 2] = chr(($t81 >> 16) & 255); $__astroCompiler_M[$t80 + 3] = chr(($t81 >> 24) & 255);
$t82 = $l2 + 168; if ($t82 < 0 || $t82 + 4 > $__astroCompiler_N) __oob($t82);
$l7 = unpack('V', $__astroCompiler_M, $t82)[1];
$t83 = $l2 + 184; if ($t83 < 0 || $t83 + 4 > $__astroCompiler_N) __oob($t83);
$l4 = unpack('V', $__astroCompiler_M, $t83)[1];
$t84 = $l2 + 188; if ($t84 < 0 || $t84 + 4 > $__astroCompiler_N) __oob($t84);
$l3 = unpack('V', $__astroCompiler_M, $t84)[1];
break 2;
} while (false);
C244::f244(($l2 + 24) & 0xFFFFFFFF, $l6);
$t85 = $l2 + 24; if ($t85 < 0 || $t85 + 4 > $__astroCompiler_N) __oob($t85);
$t86 = $l2 + 28; if ($t86 < 0 || $t86 + 4 > $__astroCompiler_N) __oob($t86);
C7513::f7513(($l2 + 16) & 0xFFFFFFFF, ($l2 + 160) & 0xFFFFFFFF, 6, unpack('V', $__astroCompiler_M, $t85)[1], unpack('V', $__astroCompiler_M, $t86)[1]);
$l5 = 2;
$t87 = $l2 + 16; if ($t87 < 0 || $t87 + 4 > $__astroCompiler_N) __oob($t87);
$l7 = unpack('V', $__astroCompiler_M, $t87)[1];
$l12 = ($l7) ? $l7 : 1198568;
$t88 = $l2 + 20; if ($t88 < 0 || $t88 + 4 > $__astroCompiler_N) __oob($t88);
$l7 = ($l7) ? (unpack('V', $__astroCompiler_M, $t88)[1]) : 1;
$t89 = C716::f716($l12, $l7, 1209848, 3);
$t90 = $t89;
if ($t90) { break 2; }
$l5 = 3;
$t91 = C716::f716($l12, $l7, 1209862, 6);
$t92 = $t91;
if ($t92) { break 2; }
C7514::f7514(($l2 + 8) & 0xFFFFFFFF, $l6);
$t93 = $l2 + 12; if ($t93 < 0 || $t93 + 4 > $__astroCompiler_N) __oob($t93);
$l7 = unpack('V', $__astroCompiler_M, $t93)[1];
$t94 = $l2 + 8; if ($t94 < 0 || $t94 + 4 > $__astroCompiler_N) __oob($t94);
$l6 = unpack('V', $__astroCompiler_M, $t94)[1];
$l5 = 2;
} while (false);
$t95 = $l1 + 5; $t96 = $l8; if ($t95 < 0 || $t95 + 1 > $__astroCompiler_N) __oob($t95);
$__astroCompiler_M[$t95] = chr($t96 & 255);
$t97 = $l2 + 144; if ($t97 < 0 || $t97 + 8 > $__astroCompiler_N) __oob($t97);
$t98 = $l0 + 16; $t99 = unpack('P', $__astroCompiler_M, $t97)[1]; if ($t98 < 0 || $t98 + 8 > $__astroCompiler_N) __oob($t98);
__st64($__astroCompiler_M, $t98, $t99);
$t100 = $l2 + 152; if ($t100 < 0 || $t100 + 4 > $__astroCompiler_N) __oob($t100);
$t101 = $l0 + 24; $t102 = unpack('V', $__astroCompiler_M, $t100)[1]; if ($t101 < 0 || $t101 + 4 > $__astroCompiler_N) __oob($t101);
$__astroCompiler_M[$t101] = chr($t102 & 255); $__astroCompiler_M[$t101 + 1] = chr(($t102 >> 8) & 255); $__astroCompiler_M[$t101 + 2] = chr(($t102 >> 16) & 255); $__astroCompiler_M[$t101 + 3] = chr(($t102 >> 24) & 255);
$t103 = $l1; if ($t103 < 0 || $t103 + 4 > $__astroCompiler_N) __oob($t103);
$l1 = unpack('V', $__astroCompiler_M, $t103)[1];
$t104 = $l1 + 28; $t105 = $l11; if ($t104 < 0 || $t104 + 4 > $__astroCompiler_N) __oob($t104);
$__astroCompiler_M[$t104] = chr($t105 & 255); $__astroCompiler_M[$t104 + 1] = chr(($t105 >> 8) & 255); $__astroCompiler_M[$t104 + 2] = chr(($t105 >> 16) & 255); $__astroCompiler_M[$t104 + 3] = chr(($t105 >> 24) & 255);
$t106 = $l1 + 24; $t107 = $l10; if ($t106 < 0 || $t106 + 4 > $__astroCompiler_N) __oob($t106);
$__astroCompiler_M[$t106] = chr($t107 & 255); $__astroCompiler_M[$t106 + 1] = chr(($t107 >> 8) & 255); $__astroCompiler_M[$t106 + 2] = chr(($t107 >> 16) & 255); $__astroCompiler_M[$t106 + 3] = chr(($t107 >> 24) & 255);
$t108 = $l1 + 20; $t109 = $l9; if ($t108 < 0 || $t108 + 4 > $__astroCompiler_N) __oob($t108);
$__astroCompiler_M[$t108] = chr($t109 & 255); $__astroCompiler_M[$t108 + 1] = chr(($t109 >> 8) & 255); $__astroCompiler_M[$t108 + 2] = chr(($t109 >> 16) & 255); $__astroCompiler_M[$t108 + 3] = chr(($t109 >> 24) & 255);
break 2;
} while (false);
$t110 = $l0; $t111 = 4294967294; if ($t110 < 0 || $t110 + 4 > $__astroCompiler_N) __oob($t110);
$__astroCompiler_M[$t110] = chr($t111 & 255); $__astroCompiler_M[$t110 + 1] = chr(($t111 >> 8) & 255); $__astroCompiler_M[$t110 + 2] = chr(($t111 >> 16) & 255); $__astroCompiler_M[$t110 + 3] = chr(($t111 >> 24) & 255);
$t112 = $l0 + 4; $t113 = $l5; if ($t112 < 0 || $t112 + 1 > $__astroCompiler_N) __oob($t112);
$__astroCompiler_M[$t112] = chr($t113 & 255);
break 2;
} while (false);
$t114 = $l0 + 32; $t115 = $l3; if ($t114 < 0 || $t114 + 4 > $__astroCompiler_N) __oob($t114);
$__astroCompiler_M[$t114] = chr($t115 & 255); $__astroCompiler_M[$t114 + 1] = chr(($t115 >> 8) & 255); $__astroCompiler_M[$t114 + 2] = chr(($t115 >> 16) & 255); $__astroCompiler_M[$t114 + 3] = chr(($t115 >> 24) & 255);
$t116 = $l0 + 28; $t117 = $l4; if ($t116 < 0 || $t116 + 4 > $__astroCompiler_N) __oob($t116);
$__astroCompiler_M[$t116] = chr($t117 & 255); $__astroCompiler_M[$t116 + 1] = chr(($t117 >> 8) & 255); $__astroCompiler_M[$t116 + 2] = chr(($t117 >> 16) & 255); $__astroCompiler_M[$t116 + 3] = chr(($t117 >> 24) & 255);
$t118 = $l0 + 12; $t119 = $l7; if ($t118 < 0 || $t118 + 4 > $__astroCompiler_N) __oob($t118);
$__astroCompiler_M[$t118] = chr($t119 & 255); $__astroCompiler_M[$t118 + 1] = chr(($t119 >> 8) & 255); $__astroCompiler_M[$t118 + 2] = chr(($t119 >> 16) & 255); $__astroCompiler_M[$t118 + 3] = chr(($t119 >> 24) & 255);
$t120 = $l0 + 8; $t121 = $l6; if ($t120 < 0 || $t120 + 4 > $__astroCompiler_N) __oob($t120);
$__astroCompiler_M[$t120] = chr($t121 & 255); $__astroCompiler_M[$t120 + 1] = chr(($t121 >> 8) & 255); $__astroCompiler_M[$t120 + 2] = chr(($t121 >> 16) & 255); $__astroCompiler_M[$t120 + 3] = chr(($t121 >> 24) & 255);
$t122 = $l0 + 4; $t123 = $l5; if ($t122 < 0 || $t122 + 4 > $__astroCompiler_N) __oob($t122);
$__astroCompiler_M[$t122] = chr($t123 & 255); $__astroCompiler_M[$t122 + 1] = chr(($t123 >> 8) & 255); $__astroCompiler_M[$t122 + 2] = chr(($t123 >> 16) & 255); $__astroCompiler_M[$t122 + 3] = chr(($t123 >> 24) & 255);
$t124 = $l0; $t125 = 4294967295; if ($t124 < 0 || $t124 + 4 > $__astroCompiler_N) __oob($t124);
$__astroCompiler_M[$t124] = chr($t125 & 255); $__astroCompiler_M[$t124 + 1] = chr(($t125 >> 8) & 255); $__astroCompiler_M[$t124 + 2] = chr(($t125 >> 16) & 255); $__astroCompiler_M[$t124 + 3] = chr(($t125 >> 24) & 255);
} while (false);
$__astroCompiler_G0 = ($l2 + 192) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
