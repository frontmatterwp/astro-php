<?php
namespace AstroPHP\Internal\Generated;
final class C438 {
public static function f438($l0, $l1, $l2, $l3) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l4 = ($__astroPHP_G0 - 48) & 0xFFFFFFFF;
$__astroPHP_G0 = $l4;
C87::f87();
do {
do {
do {
do {
$t0 = C83::f83(88, 4);
$l5 = $t0;
$t1 = ($l5 === 0);
if ($t1) { break 1; }
$t2 = $l5 + 84; $t3 = 2; if ($t2 < 0 || $t2 + 1 > $__astroPHP_N) __oob($t2);
$__astroPHP_M[$t2] = chr($t3 & 255);
$t4 = $l5 + 72; $t5 = 4294967294; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$__astroPHP_M[$t4] = chr($t5 & 255); $__astroPHP_M[$t4 + 1] = chr(($t5 >> 8) & 255); $__astroPHP_M[$t4 + 2] = chr(($t5 >> 16) & 255); $__astroPHP_M[$t4 + 3] = chr(($t5 >> 24) & 255);
$t6 = $l5 + 60; $t7 = 4294967294; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$__astroPHP_M[$t6] = chr($t7 & 255); $__astroPHP_M[$t6 + 1] = chr(($t7 >> 8) & 255); $__astroPHP_M[$t6 + 2] = chr(($t7 >> 16) & 255); $__astroPHP_M[$t6 + 3] = chr(($t7 >> 24) & 255);
$t8 = $l5 + 48; $t9 = 4294967294; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$__astroPHP_M[$t8] = chr($t9 & 255); $__astroPHP_M[$t8 + 1] = chr(($t9 >> 8) & 255); $__astroPHP_M[$t8 + 2] = chr(($t9 >> 16) & 255); $__astroPHP_M[$t8 + 3] = chr(($t9 >> 24) & 255);
$t10 = $l5 + 36; $t11 = 4294967294; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$__astroPHP_M[$t10] = chr($t11 & 255); $__astroPHP_M[$t10 + 1] = chr(($t11 >> 8) & 255); $__astroPHP_M[$t10 + 2] = chr(($t11 >> 16) & 255); $__astroPHP_M[$t10 + 3] = chr(($t11 >> 24) & 255);
$t12 = $l5 + 24; $t13 = 4294967294; if ($t12 < 0 || $t12 + 4 > $__astroPHP_N) __oob($t12);
$__astroPHP_M[$t12] = chr($t13 & 255); $__astroPHP_M[$t12 + 1] = chr(($t13 >> 8) & 255); $__astroPHP_M[$t12 + 2] = chr(($t13 >> 16) & 255); $__astroPHP_M[$t12 + 3] = chr(($t13 >> 24) & 255);
$t14 = $l5 + 8; $t15 = -4294967273; if ($t14 < 0 || $t14 + 8 > $__astroPHP_N) __oob($t14);
__st64($__astroPHP_M, $t14, $t15);
$t16 = $l5 + 4; $t17 = 1086098; if ($t16 < 0 || $t16 + 4 > $__astroPHP_N) __oob($t16);
$__astroPHP_M[$t16] = chr($t17 & 255); $__astroPHP_M[$t16 + 1] = chr(($t17 >> 8) & 255); $__astroPHP_M[$t16 + 2] = chr(($t17 >> 16) & 255); $__astroPHP_M[$t16 + 3] = chr(($t17 >> 24) & 255);
$t18 = $l5; $t19 = 4294967295; if ($t18 < 0 || $t18 + 4 > $__astroPHP_N) __oob($t18);
$__astroPHP_M[$t18] = chr($t19 & 255); $__astroPHP_M[$t18 + 1] = chr(($t19 >> 8) & 255); $__astroPHP_M[$t18 + 2] = chr(($t19 >> 16) & 255); $__astroPHP_M[$t18 + 3] = chr(($t19 >> 24) & 255);
C114::f114(($l4 + 12) & 0xFFFFFFFF, 69, 0, 1, 1);
$t20 = $l4 + 16; if ($t20 < 0 || $t20 + 4 > $__astroPHP_N) __oob($t20);
$l6 = unpack('V', $__astroPHP_M, $t20)[1];
$t21 = $l4 + 12; if ($t21 < 0 || $t21 + 4 > $__astroPHP_N) __oob($t21);
$t22 = ((unpack('V', $__astroPHP_M, $t21)[1]) === 1);
if ($t22) { break 2; }
$t23 = $l4 + 20; if ($t23 < 0 || $t23 + 4 > $__astroPHP_N) __oob($t23);
$l7 = unpack('V', $__astroPHP_M, $t23)[1];
__copy($__astroPHP_M, $l7, 1086121, 69);
$t24 = $l4 + 44; $t25 = 69; if ($t24 < 0 || $t24 + 4 > $__astroPHP_N) __oob($t24);
$__astroPHP_M[$t24] = chr($t25 & 255); $__astroPHP_M[$t24 + 1] = chr(($t25 >> 8) & 255); $__astroPHP_M[$t24 + 2] = chr(($t25 >> 16) & 255); $__astroPHP_M[$t24 + 3] = chr(($t25 >> 24) & 255);
$t26 = $l4 + 40; $t27 = $l7; if ($t26 < 0 || $t26 + 4 > $__astroPHP_N) __oob($t26);
$__astroPHP_M[$t26] = chr($t27 & 255); $__astroPHP_M[$t26 + 1] = chr(($t27 >> 8) & 255); $__astroPHP_M[$t26 + 2] = chr(($t27 >> 16) & 255); $__astroPHP_M[$t26 + 3] = chr(($t27 >> 24) & 255);
$t28 = $l4 + 36; $t29 = $l6; if ($t28 < 0 || $t28 + 4 > $__astroPHP_N) __oob($t28);
$__astroPHP_M[$t28] = chr($t29 & 255); $__astroPHP_M[$t28 + 1] = chr(($t29 >> 8) & 255); $__astroPHP_M[$t28 + 2] = chr(($t29 >> 16) & 255); $__astroPHP_M[$t28 + 3] = chr(($t29 >> 24) & 255);
C1738::f1738(($l4 + 12) & 0xFFFFFFFF, ($l4 + 36) & 0xFFFFFFFF, $l0, $l1);
do {
do {
$t30 = $l5 + 12; if ($t30 < 0 || $t30 + 4 > $__astroPHP_N) __oob($t30);
$l1 = unpack('V', $__astroPHP_M, $t30)[1];
$t31 = ($l1 === 4294967295);
if ($t31) { break 1; }
$t32 = $l5 + 16; if ($t32 < 0 || $t32 + 8 > $__astroPHP_N) __oob($t32);
$t33 = $l4 + 40; $t34 = unpack('P', $__astroPHP_M, $t32)[1]; if ($t33 < 0 || $t33 + 8 > $__astroPHP_N) __oob($t33);
__st64($__astroPHP_M, $t33, $t34);
$t35 = $l4 + 36; $t36 = $l1; if ($t35 < 0 || $t35 + 4 > $__astroPHP_N) __oob($t35);
$__astroPHP_M[$t35] = chr($t36 & 255); $__astroPHP_M[$t35 + 1] = chr(($t36 >> 8) & 255); $__astroPHP_M[$t35 + 2] = chr(($t36 >> 16) & 255); $__astroPHP_M[$t35 + 3] = chr(($t36 >> 24) & 255);
break 2;
} while (false);
$t37 = $l4 + 44; $t38 = 0; if ($t37 < 0 || $t37 + 4 > $__astroPHP_N) __oob($t37);
$__astroPHP_M[$t37] = chr($t38 & 255); $__astroPHP_M[$t37 + 1] = chr(($t38 >> 8) & 255); $__astroPHP_M[$t37 + 2] = chr(($t38 >> 16) & 255); $__astroPHP_M[$t37 + 3] = chr(($t38 >> 24) & 255);
$t39 = $l4 + 36; $t40 = 17179869184; if ($t39 < 0 || $t39 + 8 > $__astroPHP_N) __oob($t39);
__st64($__astroPHP_M, $t39, $t40);
} while (false);
$l1 = ($l5 + 12) & 0xFFFFFFFF;
do {
$t41 = $l4 + 44; if ($t41 < 0 || $t41 + 4 > $__astroPHP_N) __oob($t41);
$l0 = unpack('V', $__astroPHP_M, $t41)[1];
$t42 = $l4 + 36; if ($t42 < 0 || $t42 + 4 > $__astroPHP_N) __oob($t42);
$t43 = ($l0 !== (unpack('V', $__astroPHP_M, $t42)[1]));
if ($t43) { break 1; }
C268::f268(($l4 + 36) & 0xFFFFFFFF);
} while (false);
$t44 = $l4 + 40; if ($t44 < 0 || $t44 + 4 > $__astroPHP_N) __oob($t44);
$l6 = ((unpack('V', $__astroPHP_M, $t44)[1]) + (__mul32($l0, 24))) & 0xFFFFFFFF;
$t45 = $l4 + 20; if ($t45 < 0 || $t45 + 8 > $__astroPHP_N) __oob($t45);
$t46 = $l6 + 8; $t47 = unpack('P', $__astroPHP_M, $t45)[1]; if ($t46 < 0 || $t46 + 8 > $__astroPHP_N) __oob($t46);
__st64($__astroPHP_M, $t46, $t47);
$t48 = $l4 + 28; if ($t48 < 0 || $t48 + 8 > $__astroPHP_N) __oob($t48);
$t49 = $l6 + 16; $t50 = unpack('P', $__astroPHP_M, $t48)[1]; if ($t49 < 0 || $t49 + 8 > $__astroPHP_N) __oob($t49);
__st64($__astroPHP_M, $t49, $t50);
$t51 = $l4 + 12; if ($t51 < 0 || $t51 + 8 > $__astroPHP_N) __oob($t51);
$t52 = $l6; $t53 = unpack('P', $__astroPHP_M, $t51)[1]; if ($t52 < 0 || $t52 + 8 > $__astroPHP_N) __oob($t52);
__st64($__astroPHP_M, $t52, $t53);
$t54 = $l1 + 8; $t55 = ($l0 + 1) & 0xFFFFFFFF; if ($t54 < 0 || $t54 + 4 > $__astroPHP_N) __oob($t54);
$__astroPHP_M[$t54] = chr($t55 & 255); $__astroPHP_M[$t54 + 1] = chr(($t55 >> 8) & 255); $__astroPHP_M[$t54 + 2] = chr(($t55 >> 16) & 255); $__astroPHP_M[$t54 + 3] = chr(($t55 >> 24) & 255);
$t56 = $l4 + 36; if ($t56 < 0 || $t56 + 8 > $__astroPHP_N) __oob($t56);
$t57 = $l1; $t58 = unpack('P', $__astroPHP_M, $t56)[1]; if ($t57 < 0 || $t57 + 8 > $__astroPHP_N) __oob($t57);
__st64($__astroPHP_M, $t57, $t58);
$t59 = C1634::f1634($l5, 1086190, 584);
$l1 = $t59;
do {
do {
$t60 = $l2; if ($t60 < 0 || $t60 + 4 > $__astroPHP_N) __oob($t60);
$t61 = ((unpack('V', $__astroPHP_M, $t60)[1]) !== 1);
if ($t61) { break 1; }
$t62 = $l2 + 8; if ($t62 < 0 || $t62 + 4 > $__astroPHP_N) __oob($t62);
$l0 = unpack('V', $__astroPHP_M, $t62)[1];
$t63 = $l2 + 4; if ($t63 < 0 || $t63 + 4 > $__astroPHP_N) __oob($t63);
$l6 = unpack('V', $__astroPHP_M, $t63)[1];
C114::f114(($l4 + 12) & 0xFFFFFFFF, 54, 0, 1, 1);
$t64 = $l4 + 16; if ($t64 < 0 || $t64 + 4 > $__astroPHP_N) __oob($t64);
$l2 = unpack('V', $__astroPHP_M, $t64)[1];
$t65 = $l4 + 12; if ($t65 < 0 || $t65 + 4 > $__astroPHP_N) __oob($t65);
$t66 = ((unpack('V', $__astroPHP_M, $t65)[1]) === 1);
if ($t66) { break 5; }
$t67 = $l4 + 20; if ($t67 < 0 || $t67 + 4 > $__astroPHP_N) __oob($t67);
$l5 = unpack('V', $__astroPHP_M, $t67)[1];
$t68 = 0 + 1086820; if ($t68 < 0 || $t68 + 8 > $__astroPHP_N) __oob($t68);
$t69 = $l5 + 46; $t70 = unpack('P', $__astroPHP_M, $t68)[1]; if ($t69 < 0 || $t69 + 8 > $__astroPHP_N) __oob($t69);
__st64($__astroPHP_M, $t69, $t70);
$t71 = 0 + 1086814; if ($t71 < 0 || $t71 + 8 > $__astroPHP_N) __oob($t71);
$t72 = $l5 + 40; $t73 = unpack('P', $__astroPHP_M, $t71)[1]; if ($t72 < 0 || $t72 + 8 > $__astroPHP_N) __oob($t72);
__st64($__astroPHP_M, $t72, $t73);
$t74 = 0 + 1086806; if ($t74 < 0 || $t74 + 8 > $__astroPHP_N) __oob($t74);
$t75 = $l5 + 32; $t76 = unpack('P', $__astroPHP_M, $t74)[1]; if ($t75 < 0 || $t75 + 8 > $__astroPHP_N) __oob($t75);
__st64($__astroPHP_M, $t75, $t76);
$t77 = 0 + 1086798; if ($t77 < 0 || $t77 + 8 > $__astroPHP_N) __oob($t77);
$t78 = $l5 + 24; $t79 = unpack('P', $__astroPHP_M, $t77)[1]; if ($t78 < 0 || $t78 + 8 > $__astroPHP_N) __oob($t78);
__st64($__astroPHP_M, $t78, $t79);
$t80 = 0 + 1086790; if ($t80 < 0 || $t80 + 8 > $__astroPHP_N) __oob($t80);
$t81 = $l5 + 16; $t82 = unpack('P', $__astroPHP_M, $t80)[1]; if ($t81 < 0 || $t81 + 8 > $__astroPHP_N) __oob($t81);
__st64($__astroPHP_M, $t81, $t82);
$t83 = 0 + 1086782; if ($t83 < 0 || $t83 + 8 > $__astroPHP_N) __oob($t83);
$t84 = $l5 + 8; $t85 = unpack('P', $__astroPHP_M, $t83)[1]; if ($t84 < 0 || $t84 + 8 > $__astroPHP_N) __oob($t84);
__st64($__astroPHP_M, $t84, $t85);
$t86 = 0 + 1086774; if ($t86 < 0 || $t86 + 8 > $__astroPHP_N) __oob($t86);
$t87 = $l5; $t88 = unpack('P', $__astroPHP_M, $t86)[1]; if ($t87 < 0 || $t87 + 8 > $__astroPHP_N) __oob($t87);
__st64($__astroPHP_M, $t87, $t88);
$t89 = $l4 + 44; $t90 = 54; if ($t89 < 0 || $t89 + 4 > $__astroPHP_N) __oob($t89);
$__astroPHP_M[$t89] = chr($t90 & 255); $__astroPHP_M[$t89 + 1] = chr(($t90 >> 8) & 255); $__astroPHP_M[$t89 + 2] = chr(($t90 >> 16) & 255); $__astroPHP_M[$t89 + 3] = chr(($t90 >> 24) & 255);
$t91 = $l4 + 40; $t92 = $l5; if ($t91 < 0 || $t91 + 4 > $__astroPHP_N) __oob($t91);
$__astroPHP_M[$t91] = chr($t92 & 255); $__astroPHP_M[$t91 + 1] = chr(($t92 >> 8) & 255); $__astroPHP_M[$t91 + 2] = chr(($t92 >> 16) & 255); $__astroPHP_M[$t91 + 3] = chr(($t92 >> 24) & 255);
$t93 = $l4 + 36; $t94 = $l2; if ($t93 < 0 || $t93 + 4 > $__astroPHP_N) __oob($t93);
$__astroPHP_M[$t93] = chr($t94 & 255); $__astroPHP_M[$t93 + 1] = chr(($t94 >> 8) & 255); $__astroPHP_M[$t93 + 2] = chr(($t94 >> 16) & 255); $__astroPHP_M[$t93 + 3] = chr(($t94 >> 24) & 255);
C1737::f1737(($l4 + 12) & 0xFFFFFFFF, ($l4 + 36) & 0xFFFFFFFF, $l6, $l0);
do {
do {
$t95 = $l1 + 12; if ($t95 < 0 || $t95 + 4 > $__astroPHP_N) __oob($t95);
$l5 = unpack('V', $__astroPHP_M, $t95)[1];
$t96 = ($l5 === 4294967295);
if ($t96) { break 1; }
$t97 = $l1 + 16; if ($t97 < 0 || $t97 + 8 > $__astroPHP_N) __oob($t97);
$t98 = $l4 + 40; $t99 = unpack('P', $__astroPHP_M, $t97)[1]; if ($t98 < 0 || $t98 + 8 > $__astroPHP_N) __oob($t98);
__st64($__astroPHP_M, $t98, $t99);
$t100 = $l4 + 36; $t101 = $l5; if ($t100 < 0 || $t100 + 4 > $__astroPHP_N) __oob($t100);
$__astroPHP_M[$t100] = chr($t101 & 255); $__astroPHP_M[$t100 + 1] = chr(($t101 >> 8) & 255); $__astroPHP_M[$t100 + 2] = chr(($t101 >> 16) & 255); $__astroPHP_M[$t100 + 3] = chr(($t101 >> 24) & 255);
break 2;
} while (false);
$t102 = $l4 + 44; $t103 = 0; if ($t102 < 0 || $t102 + 4 > $__astroPHP_N) __oob($t102);
$__astroPHP_M[$t102] = chr($t103 & 255); $__astroPHP_M[$t102 + 1] = chr(($t103 >> 8) & 255); $__astroPHP_M[$t102 + 2] = chr(($t103 >> 16) & 255); $__astroPHP_M[$t102 + 3] = chr(($t103 >> 24) & 255);
$t104 = $l4 + 36; $t105 = 17179869184; if ($t104 < 0 || $t104 + 8 > $__astroPHP_N) __oob($t104);
__st64($__astroPHP_M, $t104, $t105);
} while (false);
$l5 = ($l1 + 12) & 0xFFFFFFFF;
do {
$t106 = $l4 + 44; if ($t106 < 0 || $t106 + 4 > $__astroPHP_N) __oob($t106);
$l2 = unpack('V', $__astroPHP_M, $t106)[1];
$t107 = $l4 + 36; if ($t107 < 0 || $t107 + 4 > $__astroPHP_N) __oob($t107);
$t108 = ($l2 !== (unpack('V', $__astroPHP_M, $t107)[1]));
if ($t108) { break 1; }
C268::f268(($l4 + 36) & 0xFFFFFFFF);
} while (false);
$t109 = $l4 + 40; if ($t109 < 0 || $t109 + 4 > $__astroPHP_N) __oob($t109);
$l0 = ((unpack('V', $__astroPHP_M, $t109)[1]) + (__mul32($l2, 24))) & 0xFFFFFFFF;
$t110 = $l4 + 20; if ($t110 < 0 || $t110 + 8 > $__astroPHP_N) __oob($t110);
$t111 = $l0 + 8; $t112 = unpack('P', $__astroPHP_M, $t110)[1]; if ($t111 < 0 || $t111 + 8 > $__astroPHP_N) __oob($t111);
__st64($__astroPHP_M, $t111, $t112);
$t113 = $l4 + 28; if ($t113 < 0 || $t113 + 8 > $__astroPHP_N) __oob($t113);
$t114 = $l0 + 16; $t115 = unpack('P', $__astroPHP_M, $t113)[1]; if ($t114 < 0 || $t114 + 8 > $__astroPHP_N) __oob($t114);
__st64($__astroPHP_M, $t114, $t115);
$t116 = $l4 + 12; if ($t116 < 0 || $t116 + 8 > $__astroPHP_N) __oob($t116);
$t117 = $l0; $t118 = unpack('P', $__astroPHP_M, $t116)[1]; if ($t117 < 0 || $t117 + 8 > $__astroPHP_N) __oob($t117);
__st64($__astroPHP_M, $t117, $t118);
$t119 = $l5 + 8; $t120 = ($l2 + 1) & 0xFFFFFFFF; if ($t119 < 0 || $t119 + 4 > $__astroPHP_N) __oob($t119);
$__astroPHP_M[$t119] = chr($t120 & 255); $__astroPHP_M[$t119 + 1] = chr(($t120 >> 8) & 255); $__astroPHP_M[$t119 + 2] = chr(($t120 >> 16) & 255); $__astroPHP_M[$t119 + 3] = chr(($t120 >> 24) & 255);
$t121 = $l4 + 36; if ($t121 < 0 || $t121 + 8 > $__astroPHP_N) __oob($t121);
$t122 = $l5; $t123 = unpack('P', $__astroPHP_M, $t121)[1]; if ($t122 < 0 || $t122 + 8 > $__astroPHP_N) __oob($t122);
__st64($__astroPHP_M, $t122, $t123);
$l5 = $l1;
break 2;
} while (false);
$t124 = C1634::f1634($l1, 1086828, 158);
$l5 = $t124;
} while (false);
$l1 = $l5;
do {
$t125 = $l3; if ($t125 < 0 || $t125 + 4 > $__astroPHP_N) __oob($t125);
$t126 = ((unpack('V', $__astroPHP_M, $t125)[1]) !== 1);
if ($t126) { break 1; }
$t127 = $l3 + 8; if ($t127 < 0 || $t127 + 4 > $__astroPHP_N) __oob($t127);
$l0 = unpack('V', $__astroPHP_M, $t127)[1];
$t128 = $l3 + 4; if ($t128 < 0 || $t128 + 4 > $__astroPHP_N) __oob($t128);
$l3 = unpack('V', $__astroPHP_M, $t128)[1];
C114::f114(($l4 + 12) & 0xFFFFFFFF, 41, 0, 1, 1);
$t129 = $l4 + 16; if ($t129 < 0 || $t129 + 4 > $__astroPHP_N) __oob($t129);
$l2 = unpack('V', $__astroPHP_M, $t129)[1];
$t130 = $l4 + 12; if ($t130 < 0 || $t130 + 4 > $__astroPHP_N) __oob($t130);
$t131 = ((unpack('V', $__astroPHP_M, $t130)[1]) === 1);
if ($t131) { break 5; }
$t132 = $l4 + 20; if ($t132 < 0 || $t132 + 4 > $__astroPHP_N) __oob($t132);
$l5 = unpack('V', $__astroPHP_M, $t132)[1];
$t133 = 0 + 1087026; if ($t133 < 0 || $t133 + 1 > $__astroPHP_N) __oob($t133);
$t134 = $l5 + 40; $t135 = ord($__astroPHP_M[$t133]); if ($t134 < 0 || $t134 + 1 > $__astroPHP_N) __oob($t134);
$__astroPHP_M[$t134] = chr($t135 & 255);
$t136 = 0 + 1087018; if ($t136 < 0 || $t136 + 8 > $__astroPHP_N) __oob($t136);
$t137 = $l5 + 32; $t138 = unpack('P', $__astroPHP_M, $t136)[1]; if ($t137 < 0 || $t137 + 8 > $__astroPHP_N) __oob($t137);
__st64($__astroPHP_M, $t137, $t138);
$t139 = 0 + 1087010; if ($t139 < 0 || $t139 + 8 > $__astroPHP_N) __oob($t139);
$t140 = $l5 + 24; $t141 = unpack('P', $__astroPHP_M, $t139)[1]; if ($t140 < 0 || $t140 + 8 > $__astroPHP_N) __oob($t140);
__st64($__astroPHP_M, $t140, $t141);
$t142 = 0 + 1087002; if ($t142 < 0 || $t142 + 8 > $__astroPHP_N) __oob($t142);
$t143 = $l5 + 16; $t144 = unpack('P', $__astroPHP_M, $t142)[1]; if ($t143 < 0 || $t143 + 8 > $__astroPHP_N) __oob($t143);
__st64($__astroPHP_M, $t143, $t144);
$t145 = 0 + 1086994; if ($t145 < 0 || $t145 + 8 > $__astroPHP_N) __oob($t145);
$t146 = $l5 + 8; $t147 = unpack('P', $__astroPHP_M, $t145)[1]; if ($t146 < 0 || $t146 + 8 > $__astroPHP_N) __oob($t146);
__st64($__astroPHP_M, $t146, $t147);
$t148 = 0 + 1086986; if ($t148 < 0 || $t148 + 8 > $__astroPHP_N) __oob($t148);
$t149 = $l5; $t150 = unpack('P', $__astroPHP_M, $t148)[1]; if ($t149 < 0 || $t149 + 8 > $__astroPHP_N) __oob($t149);
__st64($__astroPHP_M, $t149, $t150);
$t151 = $l4 + 44; $t152 = 41; if ($t151 < 0 || $t151 + 4 > $__astroPHP_N) __oob($t151);
$__astroPHP_M[$t151] = chr($t152 & 255); $__astroPHP_M[$t151 + 1] = chr(($t152 >> 8) & 255); $__astroPHP_M[$t151 + 2] = chr(($t152 >> 16) & 255); $__astroPHP_M[$t151 + 3] = chr(($t152 >> 24) & 255);
$t153 = $l4 + 40; $t154 = $l5; if ($t153 < 0 || $t153 + 4 > $__astroPHP_N) __oob($t153);
$__astroPHP_M[$t153] = chr($t154 & 255); $__astroPHP_M[$t153 + 1] = chr(($t154 >> 8) & 255); $__astroPHP_M[$t153 + 2] = chr(($t154 >> 16) & 255); $__astroPHP_M[$t153 + 3] = chr(($t154 >> 24) & 255);
$t155 = $l4 + 36; $t156 = $l2; if ($t155 < 0 || $t155 + 4 > $__astroPHP_N) __oob($t155);
$__astroPHP_M[$t155] = chr($t156 & 255); $__astroPHP_M[$t155 + 1] = chr(($t156 >> 8) & 255); $__astroPHP_M[$t155 + 2] = chr(($t156 >> 16) & 255); $__astroPHP_M[$t155 + 3] = chr(($t156 >> 24) & 255);
C1737::f1737(($l4 + 12) & 0xFFFFFFFF, ($l4 + 36) & 0xFFFFFFFF, $l3, $l0);
do {
do {
$t157 = $l1 + 12; if ($t157 < 0 || $t157 + 4 > $__astroPHP_N) __oob($t157);
$l5 = unpack('V', $__astroPHP_M, $t157)[1];
$t158 = ($l5 === 4294967295);
if ($t158) { break 1; }
$t159 = $l1 + 16; if ($t159 < 0 || $t159 + 8 > $__astroPHP_N) __oob($t159);
$t160 = $l4 + 40; $t161 = unpack('P', $__astroPHP_M, $t159)[1]; if ($t160 < 0 || $t160 + 8 > $__astroPHP_N) __oob($t160);
__st64($__astroPHP_M, $t160, $t161);
$t162 = $l4 + 36; $t163 = $l5; if ($t162 < 0 || $t162 + 4 > $__astroPHP_N) __oob($t162);
$__astroPHP_M[$t162] = chr($t163 & 255); $__astroPHP_M[$t162 + 1] = chr(($t163 >> 8) & 255); $__astroPHP_M[$t162 + 2] = chr(($t163 >> 16) & 255); $__astroPHP_M[$t162 + 3] = chr(($t163 >> 24) & 255);
break 2;
} while (false);
$t164 = $l4 + 44; $t165 = 0; if ($t164 < 0 || $t164 + 4 > $__astroPHP_N) __oob($t164);
$__astroPHP_M[$t164] = chr($t165 & 255); $__astroPHP_M[$t164 + 1] = chr(($t165 >> 8) & 255); $__astroPHP_M[$t164 + 2] = chr(($t165 >> 16) & 255); $__astroPHP_M[$t164 + 3] = chr(($t165 >> 24) & 255);
$t166 = $l4 + 36; $t167 = 17179869184; if ($t166 < 0 || $t166 + 8 > $__astroPHP_N) __oob($t166);
__st64($__astroPHP_M, $t166, $t167);
} while (false);
$l5 = ($l1 + 12) & 0xFFFFFFFF;
do {
$t168 = $l4 + 44; if ($t168 < 0 || $t168 + 4 > $__astroPHP_N) __oob($t168);
$l2 = unpack('V', $__astroPHP_M, $t168)[1];
$t169 = $l4 + 36; if ($t169 < 0 || $t169 + 4 > $__astroPHP_N) __oob($t169);
$t170 = ($l2 !== (unpack('V', $__astroPHP_M, $t169)[1]));
if ($t170) { break 1; }
C268::f268(($l4 + 36) & 0xFFFFFFFF);
} while (false);
$t171 = $l4 + 40; if ($t171 < 0 || $t171 + 4 > $__astroPHP_N) __oob($t171);
$l3 = ((unpack('V', $__astroPHP_M, $t171)[1]) + (__mul32($l2, 24))) & 0xFFFFFFFF;
$t172 = $l4 + 20; if ($t172 < 0 || $t172 + 8 > $__astroPHP_N) __oob($t172);
$t173 = $l3 + 8; $t174 = unpack('P', $__astroPHP_M, $t172)[1]; if ($t173 < 0 || $t173 + 8 > $__astroPHP_N) __oob($t173);
__st64($__astroPHP_M, $t173, $t174);
$t175 = $l4 + 28; if ($t175 < 0 || $t175 + 8 > $__astroPHP_N) __oob($t175);
$t176 = $l3 + 16; $t177 = unpack('P', $__astroPHP_M, $t175)[1]; if ($t176 < 0 || $t176 + 8 > $__astroPHP_N) __oob($t176);
__st64($__astroPHP_M, $t176, $t177);
$t178 = $l4 + 12; if ($t178 < 0 || $t178 + 8 > $__astroPHP_N) __oob($t178);
$t179 = $l3; $t180 = unpack('P', $__astroPHP_M, $t178)[1]; if ($t179 < 0 || $t179 + 8 > $__astroPHP_N) __oob($t179);
__st64($__astroPHP_M, $t179, $t180);
$t181 = $l5 + 8; $t182 = ($l2 + 1) & 0xFFFFFFFF; if ($t181 < 0 || $t181 + 4 > $__astroPHP_N) __oob($t181);
$__astroPHP_M[$t181] = chr($t182 & 255); $__astroPHP_M[$t181 + 1] = chr(($t182 >> 8) & 255); $__astroPHP_M[$t181 + 2] = chr(($t182 >> 16) & 255); $__astroPHP_M[$t181 + 3] = chr(($t182 >> 24) & 255);
$t183 = $l4 + 36; if ($t183 < 0 || $t183 + 8 > $__astroPHP_N) __oob($t183);
$t184 = $l5; $t185 = unpack('P', $__astroPHP_M, $t183)[1]; if ($t184 < 0 || $t184 + 8 > $__astroPHP_N) __oob($t184);
__st64($__astroPHP_M, $t184, $t185);
} while (false);
$__astroPHP_G0 = ($l4 + 48) & 0xFFFFFFFF;
$s0 = $l1;
return $s0;
} while (false);
C1855::f1855(4, 88);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t186 = $l4 + 20; if ($t186 < 0 || $t186 + 4 > $__astroPHP_N) __oob($t186);
C1851::f1851($l6, unpack('V', $__astroPHP_M, $t186)[1]);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t187 = $l4 + 20; if ($t187 < 0 || $t187 + 4 > $__astroPHP_N) __oob($t187);
C1851::f1851($l2, unpack('V', $__astroPHP_M, $t187)[1]);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t188 = $l4 + 20; if ($t188 < 0 || $t188 + 4 > $__astroPHP_N) __oob($t188);
C1851::f1851($l2, unpack('V', $__astroPHP_M, $t188)[1]);
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
