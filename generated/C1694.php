<?php
namespace AstroPHP\Internal\Generated;
final class C1694 {
public static function f1694($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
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
$l13 = 0;
$l14 = 0;
$l2 = ($__astroPHP_G0 - 192) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
$t0 = $l1 + 20; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l3 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = $l1 + 8; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$l4 = unpack('V', $__astroPHP_M, $t1)[1];
$t2 = ($l3 >= $l4);
if ($t2) { break 1; }
$t3 = $l1 + 4; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$l5 = ((unpack('V', $__astroPHP_M, $t3)[1]) + (($l3 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t4 = $l5 + 8; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$t5 = ((unpack('V', $__astroPHP_M, $t4)[1]) !== 91);
if ($t5) { break 1; }
$t6 = $l1 + 24; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$l6 = unpack('V', $__astroPHP_M, $t6)[1];
$t7 = $l5 + 4; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$t8 = $l1 + 24; $t9 = unpack('V', $__astroPHP_M, $t7)[1]; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$__astroPHP_M[$t8] = chr($t9 & 255); $__astroPHP_M[$t8 + 1] = chr(($t9 >> 8) & 255); $__astroPHP_M[$t8 + 2] = chr(($t9 >> 16) & 255); $__astroPHP_M[$t8 + 3] = chr(($t9 >> 24) & 255);
$l5 = ($l3 + 1) & 0xFFFFFFFF;
$t10 = $l1 + 20; $t11 = $l5; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$__astroPHP_M[$t10] = chr($t11 & 255); $__astroPHP_M[$t10 + 1] = chr(($t11 >> 8) & 255); $__astroPHP_M[$t10 + 2] = chr(($t11 >> 16) & 255); $__astroPHP_M[$t10 + 3] = chr(($t11 >> 24) & 255);
$t12 = ($l5 < $l4);
if ($t12) { break 2; }
$l4 = 0;
break 3;
} while (false);
$t13 = $l1 + 20; if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
$l3 = unpack('V', $__astroPHP_M, $t13)[1];
$t14 = ($l3 >= $l4);
if ($t14) { break 7; }
$t15 = $l1 + 4; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$l4 = ((unpack('V', $__astroPHP_M, $t15)[1]) + (($l3 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t16 = $l4 + 8; if ($t16 < 0 || $t16 + 4 > $__astroPHP_N) __oob($t16);
$t17 = ((unpack('V', $__astroPHP_M, $t16)[1]) !== 92);
if ($t17) { break 7; }
$t18 = $l1 + 24; if ($t18 < 0 || $t18 + 4 > $__astroPHP_N) __oob($t18);
$l5 = unpack('V', $__astroPHP_M, $t18)[1];
$t19 = $l4 + 4; if ($t19 < 0 || $t19 + 4 > $__astroPHP_N) __oob($t19);
$t20 = $l1 + 24; $t21 = unpack('V', $__astroPHP_M, $t19)[1]; if ($t20 < 0 || $t20 + 4 > $__astroPHP_N) __oob($t20);
$__astroPHP_M[$t20] = chr($t21 & 255); $__astroPHP_M[$t20 + 1] = chr(($t21 >> 8) & 255); $__astroPHP_M[$t20 + 2] = chr(($t21 >> 16) & 255); $__astroPHP_M[$t20 + 3] = chr(($t21 >> 24) & 255);
$t22 = $l1 + 20; $t23 = ($l3 + 1) & 0xFFFFFFFF; if ($t22 < 0 || $t22 + 4 > $__astroPHP_N) __oob($t22);
$__astroPHP_M[$t22] = chr($t23 & 255); $__astroPHP_M[$t22 + 1] = chr(($t23 >> 8) & 255); $__astroPHP_M[$t22 + 2] = chr(($t23 >> 16) & 255); $__astroPHP_M[$t22 + 3] = chr(($t23 >> 24) & 255);
C1658::f1658(($l2 + 84) & 0xFFFFFFFF, $l1, $l5);
$t24 = $l2 + 92; if ($t24 < 0 || $t24 + 1 > $__astroPHP_N) __oob($t24);
$t25 = ((ord($__astroPHP_M[$t24])) === 255);
if ($t25) { break 5; }
$t26 = $l1 + 52; if ($t26 < 0 || $t26 + 4 > $__astroPHP_N) __oob($t26);
$l7 = unpack('V', $__astroPHP_M, $t26)[1];
$t27 = $l7 + 8; if ($t27 < 0 || $t27 + 4 > $__astroPHP_N) __oob($t27);
$l3 = unpack('V', $__astroPHP_M, $t27)[1];
$t28 = $l3 + 16; if ($t28 < 0 || $t28 + 4 > $__astroPHP_N) __oob($t28);
$l5 = unpack('V', $__astroPHP_M, $t28)[1];
$t29 = ($l5 >= 12);
if ($t29) { break 3; }
$l4 = 0;
break 4;
} while (false);
$l4 = 0;
$t30 = $l1 + 4; if ($t30 < 0 || $t30 + 4 > $__astroPHP_N) __oob($t30);
$l5 = ((unpack('V', $__astroPHP_M, $t30)[1]) + (($l5 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t31 = $l5 + 8; if ($t31 < 0 || $t31 + 4 > $__astroPHP_N) __oob($t31);
$t32 = ((unpack('V', $__astroPHP_M, $t31)[1]) !== 94);
if ($t32) { break 1; }
$t33 = $l5 + 4; if ($t33 < 0 || $t33 + 4 > $__astroPHP_N) __oob($t33);
$t34 = $l1 + 24; $t35 = unpack('V', $__astroPHP_M, $t33)[1]; if ($t34 < 0 || $t34 + 4 > $__astroPHP_N) __oob($t34);
$__astroPHP_M[$t34] = chr($t35 & 255); $__astroPHP_M[$t34 + 1] = chr(($t35 >> 8) & 255); $__astroPHP_M[$t34 + 2] = chr(($t35 >> 16) & 255); $__astroPHP_M[$t34 + 3] = chr(($t35 >> 24) & 255);
$t36 = $l1 + 20; $t37 = ($l3 + 2) & 0xFFFFFFFF; if ($t36 < 0 || $t36 + 4 > $__astroPHP_N) __oob($t36);
$__astroPHP_M[$t36] = chr($t37 & 255); $__astroPHP_M[$t36 + 1] = chr(($t37 >> 8) & 255); $__astroPHP_M[$t36 + 2] = chr(($t37 >> 16) & 255); $__astroPHP_M[$t36 + 3] = chr(($t37 >> 24) & 255);
$l4 = 1;
} while (false);
$l5 = $l4;
C1688::f1688(($l2 + 40) & 0xFFFFFFFF, $l1);
$l4 = 255;
do {
$t38 = $l2 + 40; if ($t38 < 0 || $t38 + 1 > $__astroPHP_N) __oob($t38);
$l3 = ord($__astroPHP_M[$t38]);
$t39 = ($l3 === 255);
if ($t39) { break 1; }
$t40 = $l2 + 56; if ($t40 < 0 || $t40 + 4 > $__astroPHP_N) __oob($t40);
$t41 = $l2 + 176; $t42 = unpack('V', $__astroPHP_M, $t40)[1]; if ($t41 < 0 || $t41 + 4 > $__astroPHP_N) __oob($t41);
$__astroPHP_M[$t41] = chr($t42 & 255); $__astroPHP_M[$t41 + 1] = chr(($t42 >> 8) & 255); $__astroPHP_M[$t41 + 2] = chr(($t42 >> 16) & 255); $__astroPHP_M[$t41 + 3] = chr(($t42 >> 24) & 255);
$t43 = $l2 + 48; if ($t43 < 0 || $t43 + 8 > $__astroPHP_N) __oob($t43);
$t44 = $l2 + 168; $t45 = unpack('P', $__astroPHP_M, $t43)[1]; if ($t44 < 0 || $t44 + 8 > $__astroPHP_N) __oob($t44);
__st64($__astroPHP_M, $t44, $t45);
$l4 = $l3;
} while (false);
$t46 = $l2 + 44; if ($t46 < 0 || $t46 + 4 > $__astroPHP_N) __oob($t46);
$l3 = unpack('V', $__astroPHP_M, $t46)[1];
$l7 = $l4;
$t47 = ($l7 !== 255);
if ($t47) { break 4; }
$l4 = $l3;
$l3 = 254;
break 6;
} while (false);
$l4 = 0;
$l5 = (($l5 + 4294967284) & 0xFFFFFFFF) & 4294967292;
$t48 = $l3; if ($t48 < 0 || $t48 + 4 > $__astroPHP_N) __oob($t48);
$t49 = ($l5 < (unpack('V', $__astroPHP_M, $t48)[1]));
if ($t49) { break 1; }
$t50 = $l3 + 16; $t51 = $l5; if ($t50 < 0 || $t50 + 4 > $__astroPHP_N) __oob($t50);
$__astroPHP_M[$t50] = chr($t51 & 255); $__astroPHP_M[$t50 + 1] = chr(($t51 >> 8) & 255); $__astroPHP_M[$t50 + 2] = chr(($t51 >> 16) & 255); $__astroPHP_M[$t50 + 3] = chr(($t51 >> 24) & 255);
$l4 = $l5;
} while (false);
$l3 = $l4;
$l4 = $l3;
do {
$t52 = $l3;
if ($t52) { break 1; }
$t53 = C1786::f1786($l7, 4, 12);
$l4 = $t53;
} while (false);
$l4 = $l4;
$t54 = ($l4 === 0);
if ($t54) { break 5; }
$t55 = $l2 + 84; if ($t55 < 0 || $t55 + 8 > $__astroPHP_N) __oob($t55);
$l14 = unpack('P', $__astroPHP_M, $t55)[1];
$t56 = $l2 + 92; if ($t56 < 0 || $t56 + 4 > $__astroPHP_N) __oob($t56);
$t57 = $l4 + 8; $t58 = unpack('V', $__astroPHP_M, $t56)[1]; if ($t57 < 0 || $t57 + 4 > $__astroPHP_N) __oob($t57);
$__astroPHP_M[$t57] = chr($t58 & 255); $__astroPHP_M[$t57 + 1] = chr(($t58 >> 8) & 255); $__astroPHP_M[$t57 + 2] = chr(($t58 >> 16) & 255); $__astroPHP_M[$t57 + 3] = chr(($t58 >> 24) & 255);
$t59 = $l4; $t60 = $l14; if ($t59 < 0 || $t59 + 8 > $__astroPHP_N) __oob($t59);
__st64($__astroPHP_M, $t59, $t60);
$l4 = $l4;
$l3 = 1;
break 4;
} while (false);
C1659::f1659(($l2 + 40) & 0xFFFFFFFF, $l1, $l5);
do {
do {
$t61 = $l2 + 65; if ($t61 < 0 || $t61 + 1 > $__astroPHP_N) __oob($t61);
$l4 = ord($__astroPHP_M[$t61]);
$t62 = ($l4 !== 255);
if ($t62) { break 1; }
$l4 = 255;
break 2;
} while (false);
$t63 = $l2 + 57; if ($t63 < 0 || $t63 + 8 > $__astroPHP_N) __oob($t63);
$t64 = $l2 + 109; $t65 = unpack('P', $__astroPHP_M, $t63)[1]; if ($t64 < 0 || $t64 + 8 > $__astroPHP_N) __oob($t64);
__st64($__astroPHP_M, $t64, $t65);
$t66 = $l2 + 52; if ($t66 < 0 || $t66 + 8 > $__astroPHP_N) __oob($t66);
$t67 = $l2 + 104; $t68 = unpack('P', $__astroPHP_M, $t66)[1]; if ($t67 < 0 || $t67 + 8 > $__astroPHP_N) __oob($t67);
__st64($__astroPHP_M, $t67, $t68);
$t69 = $l2 + 44; if ($t69 < 0 || $t69 + 8 > $__astroPHP_N) __oob($t69);
$t70 = $l2 + 96; $t71 = unpack('P', $__astroPHP_M, $t69)[1]; if ($t70 < 0 || $t70 + 8 > $__astroPHP_N) __oob($t70);
__st64($__astroPHP_M, $t70, $t71);
$l4 = $l4;
$t72 = $l2 + 66; if ($t72 < 0 || $t72 + 2 > $__astroPHP_N) __oob($t72);
$l7 = (ord($__astroPHP_M[$t72]) | (ord($__astroPHP_M[$t72 + 1]) << 8));
} while (false);
$l8 = $l7;
do {
$l7 = $l4;
$t73 = ($l7 === 2);
if ($t73) { break 1; }
$t74 = $l2 + 40; if ($t74 < 0 || $t74 + 4 > $__astroPHP_N) __oob($t74);
$l3 = unpack('V', $__astroPHP_M, $t74)[1];
do {
$t75 = ($l7 !== 255);
if ($t75) { break 1; }
$l4 = $l3;
$l3 = 254;
break 5;
} while (false);
do {
do {
$t76 = $l1 + 52; if ($t76 < 0 || $t76 + 4 > $__astroPHP_N) __oob($t76);
$l9 = unpack('V', $__astroPHP_M, $t76)[1];
$t77 = $l9 + 8; if ($t77 < 0 || $t77 + 4 > $__astroPHP_N) __oob($t77);
$l5 = unpack('V', $__astroPHP_M, $t77)[1];
$t78 = $l5 + 16; if ($t78 < 0 || $t78 + 4 > $__astroPHP_N) __oob($t78);
$l6 = unpack('V', $__astroPHP_M, $t78)[1];
$t79 = ($l6 >= 28);
if ($t79) { break 1; }
$l4 = 0;
break 2;
} while (false);
$l4 = 0;
$l6 = (($l6 + 4294967268) & 0xFFFFFFFF) & 4294967292;
$t80 = $l5; if ($t80 < 0 || $t80 + 4 > $__astroPHP_N) __oob($t80);
$t81 = ($l6 < (unpack('V', $__astroPHP_M, $t80)[1]));
if ($t81) { break 1; }
$t82 = $l5 + 16; $t83 = $l6; if ($t82 < 0 || $t82 + 4 > $__astroPHP_N) __oob($t82);
$__astroPHP_M[$t82] = chr($t83 & 255); $__astroPHP_M[$t82 + 1] = chr(($t83 >> 8) & 255); $__astroPHP_M[$t82 + 2] = chr(($t83 >> 16) & 255); $__astroPHP_M[$t82 + 3] = chr(($t83 >> 24) & 255);
$l4 = $l6;
} while (false);
$l5 = $l4;
$l4 = $l5;
do {
$t84 = $l5;
if ($t84) { break 1; }
$t85 = C1786::f1786($l9, 4, 28);
$l4 = $t85;
} while (false);
$l4 = $l4;
$t86 = ($l4 === 0);
if ($t86) { break 5; }
$t87 = $l2 + 109; if ($t87 < 0 || $t87 + 8 > $__astroPHP_N) __oob($t87);
$t88 = $l2 + 53; $t89 = unpack('P', $__astroPHP_M, $t87)[1]; if ($t88 < 0 || $t88 + 8 > $__astroPHP_N) __oob($t88);
__st64($__astroPHP_M, $t88, $t89);
$t90 = $l2 + 104; if ($t90 < 0 || $t90 + 8 > $__astroPHP_N) __oob($t90);
$t91 = $l2 + 48; $t92 = unpack('P', $__astroPHP_M, $t90)[1]; if ($t91 < 0 || $t91 + 8 > $__astroPHP_N) __oob($t91);
__st64($__astroPHP_M, $t91, $t92);
$t93 = $l2 + 96; if ($t93 < 0 || $t93 + 8 > $__astroPHP_N) __oob($t93);
$t94 = $l2 + 40; $t95 = unpack('P', $__astroPHP_M, $t93)[1]; if ($t94 < 0 || $t94 + 8 > $__astroPHP_N) __oob($t94);
__st64($__astroPHP_M, $t94, $t95);
$t96 = $l4; $t97 = $l3; if ($t96 < 0 || $t96 + 4 > $__astroPHP_N) __oob($t96);
$__astroPHP_M[$t96] = chr($t97 & 255); $__astroPHP_M[$t96 + 1] = chr(($t97 >> 8) & 255); $__astroPHP_M[$t96 + 2] = chr(($t97 >> 16) & 255); $__astroPHP_M[$t96 + 3] = chr(($t97 >> 24) & 255);
$t98 = $l4 + 26; $t99 = $l8; if ($t98 < 0 || $t98 + 2 > $__astroPHP_N) __oob($t98);
$__astroPHP_M[$t98] = chr($t99 & 255); $__astroPHP_M[$t98 + 1] = chr(($t99 >> 8) & 255);
$t100 = $l4 + 25; $t101 = $l7; if ($t100 < 0 || $t100 + 1 > $__astroPHP_N) __oob($t100);
$__astroPHP_M[$t100] = chr($t101 & 255);
$t102 = $l2 + 40; if ($t102 < 0 || $t102 + 8 > $__astroPHP_N) __oob($t102);
$t103 = $l4 + 4; $t104 = unpack('P', $__astroPHP_M, $t102)[1]; if ($t103 < 0 || $t103 + 8 > $__astroPHP_N) __oob($t103);
__st64($__astroPHP_M, $t103, $t104);
$t105 = $l2 + 48; if ($t105 < 0 || $t105 + 8 > $__astroPHP_N) __oob($t105);
$t106 = $l4 + 12; $t107 = unpack('P', $__astroPHP_M, $t105)[1]; if ($t106 < 0 || $t106 + 8 > $__astroPHP_N) __oob($t106);
__st64($__astroPHP_M, $t106, $t107);
$t108 = $l2 + 53; if ($t108 < 0 || $t108 + 8 > $__astroPHP_N) __oob($t108);
$t109 = $l4 + 17; $t110 = unpack('P', $__astroPHP_M, $t108)[1]; if ($t109 < 0 || $t109 + 8 > $__astroPHP_N) __oob($t109);
__st64($__astroPHP_M, $t109, $t110);
$l4 = $l4;
$l3 = 2;
break 4;
} while (false);
$t111 = $l1 + 24; $t112 = $l5; if ($t111 < 0 || $t111 + 4 > $__astroPHP_N) __oob($t111);
$__astroPHP_M[$t111] = chr($t112 & 255); $__astroPHP_M[$t111 + 1] = chr(($t112 >> 8) & 255); $__astroPHP_M[$t111 + 2] = chr(($t112 >> 16) & 255); $__astroPHP_M[$t111 + 3] = chr(($t112 >> 24) & 255);
$t113 = $l1 + 20; $t114 = $l3; if ($t113 < 0 || $t113 + 4 > $__astroPHP_N) __oob($t113);
$__astroPHP_M[$t113] = chr($t114 & 255); $__astroPHP_M[$t113 + 1] = chr(($t114 >> 8) & 255); $__astroPHP_M[$t113 + 2] = chr(($t114 >> 16) & 255); $__astroPHP_M[$t113 + 3] = chr(($t114 >> 24) & 255);
$l4 = 0;
$l3 = 255;
break 3;
} while (false);
$t115 = $l2 + 176; if ($t115 < 0 || $t115 + 4 > $__astroPHP_N) __oob($t115);
$l4 = unpack('V', $__astroPHP_M, $t115)[1];
$t116 = $l2 + 80; $t117 = $l4; if ($t116 < 0 || $t116 + 4 > $__astroPHP_N) __oob($t116);
$__astroPHP_M[$t116] = chr($t117 & 255); $__astroPHP_M[$t116 + 1] = chr(($t117 >> 8) & 255); $__astroPHP_M[$t116 + 2] = chr(($t117 >> 16) & 255); $__astroPHP_M[$t116 + 3] = chr(($t117 >> 24) & 255);
$t118 = $l2 + 168; if ($t118 < 0 || $t118 + 8 > $__astroPHP_N) __oob($t118);
$l14 = unpack('P', $__astroPHP_M, $t118)[1];
$t119 = $l2 + 72; $t120 = $l14; if ($t119 < 0 || $t119 + 8 > $__astroPHP_N) __oob($t119);
__st64($__astroPHP_M, $t119, $t120);
$t121 = $l2 + 40; $t122 = $l3; if ($t121 < 0 || $t121 + 4 > $__astroPHP_N) __oob($t121);
$__astroPHP_M[$t121] = chr($t122 & 255); $__astroPHP_M[$t121 + 1] = chr(($t122 >> 8) & 255); $__astroPHP_M[$t121 + 2] = chr(($t122 >> 16) & 255); $__astroPHP_M[$t121 + 3] = chr(($t122 >> 24) & 255);
$t123 = $l2 + 44; $t124 = $l14; if ($t123 < 0 || $t123 + 8 > $__astroPHP_N) __oob($t123);
__st64($__astroPHP_M, $t123, $t124);
$t125 = $l2 + 52; $t126 = $l4; if ($t125 < 0 || $t125 + 4 > $__astroPHP_N) __oob($t125);
$__astroPHP_M[$t125] = chr($t126 & 255); $__astroPHP_M[$t125 + 1] = chr(($t126 >> 8) & 255); $__astroPHP_M[$t125 + 2] = chr(($t126 >> 16) & 255); $__astroPHP_M[$t125 + 3] = chr(($t126 >> 24) & 255);
do {
$t127 = $l1 + 20; if ($t127 < 0 || $t127 + 4 > $__astroPHP_N) __oob($t127);
$l4 = unpack('V', $__astroPHP_M, $t127)[1];
$t128 = $l1 + 8; if ($t128 < 0 || $t128 + 4 > $__astroPHP_N) __oob($t128);
$t129 = ($l4 >= (unpack('V', $__astroPHP_M, $t128)[1]));
if ($t129) { break 1; }
$t130 = $l1 + 4; if ($t130 < 0 || $t130 + 4 > $__astroPHP_N) __oob($t130);
$l8 = ((unpack('V', $__astroPHP_M, $t130)[1]) + (($l4 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t131 = $l8 + 8; if ($t131 < 0 || $t131 + 4 > $__astroPHP_N) __oob($t131);
$t132 = ((unpack('V', $__astroPHP_M, $t131)[1]) !== 93);
if ($t132) { break 1; }
$t133 = $l8 + 4; if ($t133 < 0 || $t133 + 4 > $__astroPHP_N) __oob($t133);
$l9 = unpack('V', $__astroPHP_M, $t133)[1];
$t134 = $l1 + 24; $t135 = $l9; if ($t134 < 0 || $t134 + 4 > $__astroPHP_N) __oob($t134);
$__astroPHP_M[$t134] = chr($t135 & 255); $__astroPHP_M[$t134 + 1] = chr(($t135 >> 8) & 255); $__astroPHP_M[$t134 + 2] = chr(($t135 >> 16) & 255); $__astroPHP_M[$t134 + 3] = chr(($t135 >> 24) & 255);
$t136 = $l1 + 20; $t137 = ($l4 + 1) & 0xFFFFFFFF; if ($t136 < 0 || $t136 + 4 > $__astroPHP_N) __oob($t136);
$__astroPHP_M[$t136] = chr($t137 & 255); $__astroPHP_M[$t136 + 1] = chr(($t137 >> 8) & 255); $__astroPHP_M[$t136 + 2] = chr(($t137 >> 16) & 255); $__astroPHP_M[$t136 + 3] = chr(($t137 >> 24) & 255);
$t138 = C1698::f1698($l7, ($l2 + 40) & 0xFFFFFFFF);
$l8 = $t138;
$t139 = $l1 + 56; if ($t139 < 0 || $t139 + 4 > $__astroPHP_N) __oob($t139);
$l4 = unpack('V', $__astroPHP_M, $t139)[1];
$l9 = ($l9 + $l4) & 0xFFFFFFFF;
$l6 = ($l4 + $l6) & 0xFFFFFFFF;
do {
$t140 = $l5 & $l8;
if ($t140) { break 1; }
do {
do {
$t141 = $l1 + 52; if ($t141 < 0 || $t141 + 4 > $__astroPHP_N) __oob($t141);
$l10 = unpack('V', $__astroPHP_M, $t141)[1];
$t142 = $l10 + 8; if ($t142 < 0 || $t142 + 4 > $__astroPHP_N) __oob($t142);
$l11 = unpack('V', $__astroPHP_M, $t142)[1];
$t143 = $l11 + 16; if ($t143 < 0 || $t143 + 4 > $__astroPHP_N) __oob($t143);
$l12 = unpack('V', $__astroPHP_M, $t143)[1];
$t144 = ($l12 >= 28);
if ($t144) { break 1; }
$l4 = 0;
break 2;
} while (false);
$l4 = 0;
$l12 = (($l12 + 4294967268) & 0xFFFFFFFF) & 4294967292;
$t145 = $l11; if ($t145 < 0 || $t145 + 4 > $__astroPHP_N) __oob($t145);
$t146 = ($l12 < (unpack('V', $__astroPHP_M, $t145)[1]));
if ($t146) { break 1; }
$t147 = $l11 + 16; $t148 = $l12; if ($t147 < 0 || $t147 + 4 > $__astroPHP_N) __oob($t147);
$__astroPHP_M[$t147] = chr($t148 & 255); $__astroPHP_M[$t147 + 1] = chr(($t148 >> 8) & 255); $__astroPHP_M[$t147 + 2] = chr(($t148 >> 16) & 255); $__astroPHP_M[$t147 + 3] = chr(($t148 >> 24) & 255);
$l4 = $l12;
} while (false);
$l11 = $l4;
$l4 = $l11;
do {
$t149 = $l11;
if ($t149) { break 1; }
$t150 = C1786::f1786($l10, 4, 28);
$l4 = $t150;
} while (false);
$l4 = $l4;
$t151 = ($l4 === 0);
if ($t151) { break 5; }
$t152 = $l2 + 80; if ($t152 < 0 || $t152 + 4 > $__astroPHP_N) __oob($t152);
$t153 = $l2 + 176; $t154 = unpack('V', $__astroPHP_M, $t152)[1]; if ($t153 < 0 || $t153 + 4 > $__astroPHP_N) __oob($t153);
$__astroPHP_M[$t153] = chr($t154 & 255); $__astroPHP_M[$t153 + 1] = chr(($t154 >> 8) & 255); $__astroPHP_M[$t153 + 2] = chr(($t154 >> 16) & 255); $__astroPHP_M[$t153 + 3] = chr(($t154 >> 24) & 255);
$t155 = $l2 + 72; if ($t155 < 0 || $t155 + 8 > $__astroPHP_N) __oob($t155);
$t156 = $l2 + 168; $t157 = unpack('P', $__astroPHP_M, $t155)[1]; if ($t156 < 0 || $t156 + 8 > $__astroPHP_N) __oob($t156);
__st64($__astroPHP_M, $t156, $t157);
$t158 = $l4; $t159 = $l6; if ($t158 < 0 || $t158 + 4 > $__astroPHP_N) __oob($t158);
$__astroPHP_M[$t158] = chr($t159 & 255); $__astroPHP_M[$t158 + 1] = chr(($t159 >> 8) & 255); $__astroPHP_M[$t158 + 2] = chr(($t159 >> 16) & 255); $__astroPHP_M[$t158 + 3] = chr(($t159 >> 24) & 255);
$t160 = $l4 + 4; $t161 = $l9; if ($t160 < 0 || $t160 + 4 > $__astroPHP_N) __oob($t160);
$__astroPHP_M[$t160] = chr($t161 & 255); $__astroPHP_M[$t160 + 1] = chr(($t161 >> 8) & 255); $__astroPHP_M[$t160 + 2] = chr(($t161 >> 16) & 255); $__astroPHP_M[$t160 + 3] = chr(($t161 >> 24) & 255);
$t162 = $l4 + 8; $t163 = $l3; if ($t162 < 0 || $t162 + 4 > $__astroPHP_N) __oob($t162);
$__astroPHP_M[$t162] = chr($t163 & 255); $__astroPHP_M[$t162 + 1] = chr(($t163 >> 8) & 255); $__astroPHP_M[$t162 + 2] = chr(($t163 >> 16) & 255); $__astroPHP_M[$t162 + 3] = chr(($t163 >> 24) & 255);
$t164 = $l4 + 26; $t165 = $l7; if ($t164 < 0 || $t164 + 1 > $__astroPHP_N) __oob($t164);
$__astroPHP_M[$t164] = chr($t165 & 255);
$t166 = $l4 + 25; $t167 = $l8; if ($t166 < 0 || $t166 + 1 > $__astroPHP_N) __oob($t166);
$__astroPHP_M[$t166] = chr($t167 & 255);
$t168 = $l4 + 24; $t169 = $l5; if ($t168 < 0 || $t168 + 1 > $__astroPHP_N) __oob($t168);
$__astroPHP_M[$t168] = chr($t169 & 255);
$t170 = $l2 + 168; if ($t170 < 0 || $t170 + 8 > $__astroPHP_N) __oob($t170);
$t171 = $l4 + 12; $t172 = unpack('P', $__astroPHP_M, $t170)[1]; if ($t171 < 0 || $t171 + 8 > $__astroPHP_N) __oob($t171);
__st64($__astroPHP_M, $t171, $t172);
$t173 = $l2 + 176; if ($t173 < 0 || $t173 + 4 > $__astroPHP_N) __oob($t173);
$t174 = $l4 + 20; $t175 = unpack('V', $__astroPHP_M, $t173)[1]; if ($t174 < 0 || $t174 + 4 > $__astroPHP_N) __oob($t174);
$__astroPHP_M[$t174] = chr($t175 & 255); $__astroPHP_M[$t174 + 1] = chr(($t175 >> 8) & 255); $__astroPHP_M[$t174 + 2] = chr(($t175 >> 16) & 255); $__astroPHP_M[$t174 + 3] = chr(($t175 >> 24) & 255);
$l4 = $l4;
$l3 = 4;
break 4;
} while (false);
$t176 = C1701::f1701($l6, $l9);
$l4 = $t176;
$l3 = 254;
break 3;
} while (false);
$t177 = $l1 + 56; if ($t177 < 0 || $t177 + 4 > $__astroPHP_N) __oob($t177);
$l4 = unpack('V', $__astroPHP_M, $t177)[1];
$t178 = $l1 + 24; if ($t178 < 0 || $t178 + 4 > $__astroPHP_N) __oob($t178);
$t179 = C1656::f1656(($l4 + $l6) & 0xFFFFFFFF, ($l4 + (unpack('V', $__astroPHP_M, $t178)[1])) & 0xFFFFFFFF, 1117007, 12);
$l4 = $t179;
$l3 = 254;
break 2;
} while (false);
$l4 = 0;
$l3 = 255;
} while (false);
$l4 = $l4;
do {
do {
do {
do {
$l3 = $l3;
$t180 = ($l3 + 4294967042) & 0xFFFFFFFF;
if ($t180 === 0) { break 1; } elseif ($t180 === 1) { break 3; } else { break 2; }
} while (false);
$t181 = $l0; $t182 = 254; if ($t181 < 0 || $t181 + 1 > $__astroPHP_N) __oob($t181);
$__astroPHP_M[$t181] = chr($t182 & 255);
$t183 = $l0 + 4; $t184 = $l4; if ($t183 < 0 || $t183 + 4 > $__astroPHP_N) __oob($t183);
$__astroPHP_M[$t183] = chr($t184 & 255); $__astroPHP_M[$t183 + 1] = chr(($t184 >> 8) & 255); $__astroPHP_M[$t183 + 2] = chr(($t184 >> 16) & 255); $__astroPHP_M[$t183 + 3] = chr(($t184 >> 24) & 255);
break 3;
} while (false);
$t185 = $l0 + 4; $t186 = $l4; if ($t185 < 0 || $t185 + 4 > $__astroPHP_N) __oob($t185);
$__astroPHP_M[$t185] = chr($t186 & 255); $__astroPHP_M[$t185 + 1] = chr(($t186 >> 8) & 255); $__astroPHP_M[$t185 + 2] = chr(($t186 >> 16) & 255); $__astroPHP_M[$t185 + 3] = chr(($t186 >> 24) & 255);
$t187 = $l0; $t188 = $l3; if ($t187 < 0 || $t187 + 1 > $__astroPHP_N) __oob($t187);
$__astroPHP_M[$t187] = chr($t188 & 255);
break 2;
} while (false);
do {
$t189 = $l1 + 20; if ($t189 < 0 || $t189 + 4 > $__astroPHP_N) __oob($t189);
$l4 = unpack('V', $__astroPHP_M, $t189)[1];
$t190 = $l1 + 8; if ($t190 < 0 || $t190 + 4 > $__astroPHP_N) __oob($t190);
$l3 = unpack('V', $__astroPHP_M, $t190)[1];
$t191 = ($l4 >= $l3);
if ($t191) { break 1; }
$t192 = $l1 + 4; if ($t192 < 0 || $t192 + 4 > $__astroPHP_N) __oob($t192);
$l5 = unpack('V', $__astroPHP_M, $t192)[1];
$t193 = (($l5 + (($l4 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 8; if ($t193 < 0 || $t193 + 4 > $__astroPHP_N) __oob($t193);
$t194 = ((unpack('V', $__astroPHP_M, $t193)[1]) !== 92);
if ($t194) { break 1; }
$l7 = ($l4 + 1) & 0xFFFFFFFF;
$t195 = ($l7 >= $l3);
if ($t195) { break 1; }
$l7 = ($l5 + (($l7 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t196 = $l7 + 8; if ($t196 < 0 || $t196 + 4 > $__astroPHP_N) __oob($t196);
$t197 = ((unpack('V', $__astroPHP_M, $t196)[1]) !== 113);
if ($t197) { break 1; }
$l8 = ($l4 + 2) & 0xFFFFFFFF;
$l3 = (int)(($l8 >= $l3));
$t198 = $l3;
if ($t198) { break 1; }
$t199 = (($l5 + (($l8 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 8; if ($t199 < 0 || $t199 + 4 > $__astroPHP_N) __oob($t199);
$t200 = ((unpack('V', $__astroPHP_M, $t199)[1]) !== 123);
if ($t200) { break 1; }
$t201 = $l1 + 24; if ($t201 < 0 || $t201 + 4 > $__astroPHP_N) __oob($t201);
$l13 = unpack('V', $__astroPHP_M, $t201)[1];
$t202 = $l1 + 20; $t203 = $l8; if ($t202 < 0 || $t202 + 4 > $__astroPHP_N) __oob($t202);
$__astroPHP_M[$t202] = chr($t203 & 255); $__astroPHP_M[$t202 + 1] = chr(($t203 >> 8) & 255); $__astroPHP_M[$t202 + 2] = chr(($t203 >> 16) & 255); $__astroPHP_M[$t202 + 3] = chr(($t203 >> 24) & 255);
$t204 = $l7 + 4; if ($t204 < 0 || $t204 + 4 > $__astroPHP_N) __oob($t204);
$t205 = $l1 + 24; $t206 = unpack('V', $__astroPHP_M, $t204)[1]; if ($t205 < 0 || $t205 + 4 > $__astroPHP_N) __oob($t205);
$__astroPHP_M[$t205] = chr($t206 & 255); $__astroPHP_M[$t205 + 1] = chr(($t206 >> 8) & 255); $__astroPHP_M[$t205 + 2] = chr(($t206 >> 16) & 255); $__astroPHP_M[$t205 + 3] = chr(($t206 >> 24) & 255);
do {
$t207 = $l3;
if ($t207) { break 1; }
$t208 = $l1 + 20; $t209 = ($l4 + 3) & 0xFFFFFFFF; if ($t208 < 0 || $t208 + 4 > $__astroPHP_N) __oob($t208);
$__astroPHP_M[$t208] = chr($t209 & 255); $__astroPHP_M[$t208 + 1] = chr(($t209 >> 8) & 255); $__astroPHP_M[$t208 + 2] = chr(($t209 >> 16) & 255); $__astroPHP_M[$t208 + 3] = chr(($t209 >> 24) & 255);
$t210 = (($l5 + (($l8 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 4; if ($t210 < 0 || $t210 + 4 > $__astroPHP_N) __oob($t210);
$t211 = $l1 + 24; $t212 = unpack('V', $__astroPHP_M, $t210)[1]; if ($t211 < 0 || $t211 + 4 > $__astroPHP_N) __oob($t211);
$__astroPHP_M[$t211] = chr($t212 & 255); $__astroPHP_M[$t211 + 1] = chr(($t212 >> 8) & 255); $__astroPHP_M[$t211 + 2] = chr(($t212 >> 16) & 255); $__astroPHP_M[$t211 + 3] = chr(($t212 >> 24) & 255);
} while (false);
$t213 = $l2 + 128; $t214 = 0; if ($t213 < 0 || $t213 + 4 > $__astroPHP_N) __oob($t213);
$__astroPHP_M[$t213] = chr($t214 & 255); $__astroPHP_M[$t213 + 1] = chr(($t214 >> 8) & 255); $__astroPHP_M[$t213 + 2] = chr(($t214 >> 16) & 255); $__astroPHP_M[$t213 + 3] = chr(($t214 >> 24) & 255);
$t215 = $l2 + 120; $t216 = 4; if ($t215 < 0 || $t215 + 8 > $__astroPHP_N) __oob($t215);
__st64($__astroPHP_M, $t215, $t216);
$t217 = $l1 + 52; if ($t217 < 0 || $t217 + 4 > $__astroPHP_N) __oob($t217);
$t218 = $l2 + 132; $t219 = unpack('V', $__astroPHP_M, $t217)[1]; if ($t218 < 0 || $t218 + 4 > $__astroPHP_N) __oob($t218);
$__astroPHP_M[$t218] = chr($t219 & 255); $__astroPHP_M[$t218 + 1] = chr(($t219 >> 8) & 255); $__astroPHP_M[$t218 + 2] = chr(($t219 >> 16) & 255); $__astroPHP_M[$t218 + 3] = chr(($t219 >> 24) & 255);
$l8 = ($l2 + 53) & 0xFFFFFFFF;
$l10 = ((($l2 + 120) & 0xFFFFFFFF) + 4) & 0xFFFFFFFF;
$l5 = 0;
do {
do {
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
$l11 = $l5;
$l9 = $l3;
$l6 = $l4;
$t220 = $l1 + 24; if ($t220 < 0 || $t220 + 4 > $__astroPHP_N) __oob($t220);
$l12 = unpack('V', $__astroPHP_M, $t220)[1];
$t221 = $l2 + 176; $t222 = 0; if ($t221 < 0 || $t221 + 4 > $__astroPHP_N) __oob($t221);
$__astroPHP_M[$t221] = chr($t222 & 255); $__astroPHP_M[$t221 + 1] = chr(($t222 >> 8) & 255); $__astroPHP_M[$t221 + 2] = chr(($t222 >> 16) & 255); $__astroPHP_M[$t221 + 3] = chr(($t222 >> 24) & 255);
$t223 = $l2 + 168; $t224 = 4; if ($t223 < 0 || $t223 + 8 > $__astroPHP_N) __oob($t223);
__st64($__astroPHP_M, $t223, $t224);
$t225 = $l1 + 52; if ($t225 < 0 || $t225 + 4 > $__astroPHP_N) __oob($t225);
$t226 = $l2 + 180; $t227 = unpack('V', $__astroPHP_M, $t225)[1]; if ($t226 < 0 || $t226 + 4 > $__astroPHP_N) __oob($t226);
$__astroPHP_M[$t226] = chr($t227 & 255); $__astroPHP_M[$t226 + 1] = chr(($t227 >> 8) & 255); $__astroPHP_M[$t226 + 2] = chr(($t227 >> 16) & 255); $__astroPHP_M[$t226 + 3] = chr(($t227 >> 24) & 255);
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
C1700::f1700(($l2 + 40) & 0xFFFFFFFF, $l1);
$l4 = 254;
$l14 = $l14;
do {
$t228 = $l2 + 52; if ($t228 < 0 || $t228 + 1 > $__astroPHP_N) __oob($t228);
$l3 = ord($__astroPHP_M[$t228]);
$t229 = ($l3 === 254);
if ($t229) { break 1; }
$t230 = $l8; if ($t230 < 0 || $t230 + 2 > $__astroPHP_N) __oob($t230);
$t231 = $l2 + 188; $t232 = (ord($__astroPHP_M[$t230]) | (ord($__astroPHP_M[$t230 + 1]) << 8)); if ($t231 < 0 || $t231 + 2 > $__astroPHP_N) __oob($t231);
$__astroPHP_M[$t231] = chr($t232 & 255); $__astroPHP_M[$t231 + 1] = chr(($t232 >> 8) & 255);
$t233 = $l8 + 2; if ($t233 < 0 || $t233 + 1 > $__astroPHP_N) __oob($t233);
$t234 = $l2 + 190; $t235 = ord($__astroPHP_M[$t233]); if ($t234 < 0 || $t234 + 1 > $__astroPHP_N) __oob($t234);
$__astroPHP_M[$t234] = chr($t235 & 255);
$l4 = $l3;
$t236 = $l2 + 44; if ($t236 < 0 || $t236 + 8 > $__astroPHP_N) __oob($t236);
$l14 = unpack('P', $__astroPHP_M, $t236)[1];
} while (false);
$l14 = $l14;
$t237 = $l2 + 40; if ($t237 < 0 || $t237 + 4 > $__astroPHP_N) __oob($t237);
$l3 = unpack('V', $__astroPHP_M, $t237)[1];
do {
do {
do {
$l5 = $l4;
$t238 = ($l5 + 4294967042) & 0xFFFFFFFF;
if ($t238 === 0) { break 1; } elseif ($t238 === 1) { break 3; } else { break 2; }
} while (false);
$l5 = 2;
$l4 = $l9;
$l3 = $l3;
break 4;
} while (false);
do {
$t239 = $l2 + 172; if ($t239 < 0 || $t239 + 4 > $__astroPHP_N) __oob($t239);
$t240 = $l2 + 176; if ($t240 < 0 || $t240 + 4 > $__astroPHP_N) __oob($t240);
$l4 = unpack('V', $__astroPHP_M, $t240)[1];
$t241 = ((unpack('V', $__astroPHP_M, $t239)[1]) !== $l4);
if ($t241) { break 1; }
$t242 = C175::f175(($l2 + 168) & 0xFFFFFFFF, $l4, 1);
$l4 = $t242 & 255;
$t243 = ($l4 !== 2);
if ($t243) { break 7; }
} while (false);
$t244 = $l2 + 168; if ($t244 < 0 || $t244 + 4 > $__astroPHP_N) __oob($t244);
$t245 = $l2 + 172; if ($t245 < 0 || $t245 + 4 > $__astroPHP_N) __oob($t245);
$l7 = unpack('V', $__astroPHP_M, $t245)[1];
$l4 = ((unpack('V', $__astroPHP_M, $t244)[1]) + (($l7 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t246 = $l4 + 12; $t247 = $l5; if ($t246 < 0 || $t246 + 1 > $__astroPHP_N) __oob($t246);
$__astroPHP_M[$t246] = chr($t247 & 255);
$t248 = $l4 + 4; $t249 = $l14; if ($t248 < 0 || $t248 + 8 > $__astroPHP_N) __oob($t248);
__st64($__astroPHP_M, $t248, $t249);
$t250 = $l4; $t251 = $l3; if ($t250 < 0 || $t250 + 4 > $__astroPHP_N) __oob($t250);
$__astroPHP_M[$t250] = chr($t251 & 255); $__astroPHP_M[$t250 + 1] = chr(($t251 >> 8) & 255); $__astroPHP_M[$t250 + 2] = chr(($t251 >> 16) & 255); $__astroPHP_M[$t250 + 3] = chr(($t251 >> 24) & 255);
$t252 = $l2 + 188; if ($t252 < 0 || $t252 + 2 > $__astroPHP_N) __oob($t252);
$t253 = $l4 + 13; $t254 = (ord($__astroPHP_M[$t252]) | (ord($__astroPHP_M[$t252 + 1]) << 8)); if ($t253 < 0 || $t253 + 2 > $__astroPHP_N) __oob($t253);
$__astroPHP_M[$t253] = chr($t254 & 255); $__astroPHP_M[$t253 + 1] = chr(($t254 >> 8) & 255);
$t255 = $l2 + 190; if ($t255 < 0 || $t255 + 1 > $__astroPHP_N) __oob($t255);
$t256 = $l4 + 15; $t257 = ord($__astroPHP_M[$t255]); if ($t256 < 0 || $t256 + 1 > $__astroPHP_N) __oob($t256);
$__astroPHP_M[$t256] = chr($t257 & 255);
$t258 = $l2 + 172; $t259 = ($l7 + 1) & 0xFFFFFFFF; if ($t258 < 0 || $t258 + 4 > $__astroPHP_N) __oob($t258);
$__astroPHP_M[$t258] = chr($t259 & 255); $__astroPHP_M[$t258 + 1] = chr(($t259 >> 8) & 255); $__astroPHP_M[$t258 + 2] = chr(($t259 >> 16) & 255); $__astroPHP_M[$t258 + 3] = chr(($t259 >> 24) & 255);
$l14 = $l14;
continue 2;
} while (false);
break;
}
$t260 = $l2 + 168; if ($t260 < 0 || $t260 + 8 > $__astroPHP_N) __oob($t260);
$t261 = $l2 + 40; $t262 = unpack('P', $__astroPHP_M, $t260)[1]; if ($t261 < 0 || $t261 + 8 > $__astroPHP_N) __oob($t261);
__st64($__astroPHP_M, $t261, $t262);
$t263 = $l2 + 176; if ($t263 < 0 || $t263 + 8 > $__astroPHP_N) __oob($t263);
$t264 = $l2 + 48; $t265 = unpack('P', $__astroPHP_M, $t263)[1]; if ($t264 < 0 || $t264 + 8 > $__astroPHP_N) __oob($t264);
__st64($__astroPHP_M, $t264, $t265);
$t266 = $l2 + 172; if ($t266 < 0 || $t266 + 4 > $__astroPHP_N) __oob($t266);
$l5 = (int)(((unpack('V', $__astroPHP_M, $t266)[1]) !== 1));
$t267 = $l1 + 56; if ($t267 < 0 || $t267 + 4 > $__astroPHP_N) __oob($t267);
$l3 = unpack('V', $__astroPHP_M, $t267)[1];
$t268 = $l1 + 24; if ($t268 < 0 || $t268 + 4 > $__astroPHP_N) __oob($t268);
$l4 = ($l3 + (unpack('V', $__astroPHP_M, $t268)[1])) & 0xFFFFFFFF;
$l3 = ($l3 + $l12) & 0xFFFFFFFF;
} while (false);
$l9 = $l3;
$l7 = $l4;
$l4 = $l6;
$l3 = 2;
do {
$l5 = $l5;
$t269 = ($l5 === 2);
if ($t269) { break 1; }
$t270 = $l2 + 48; if ($t270 < 0 || $t270 + 8 > $__astroPHP_N) __oob($t270);
$t271 = $l2 + 144; $t272 = unpack('P', $__astroPHP_M, $t270)[1]; if ($t271 < 0 || $t271 + 8 > $__astroPHP_N) __oob($t271);
__st64($__astroPHP_M, $t271, $t272);
$t273 = $l2 + 40; if ($t273 < 0 || $t273 + 8 > $__astroPHP_N) __oob($t273);
$t274 = $l2 + 136; $t275 = unpack('P', $__astroPHP_M, $t273)[1]; if ($t274 < 0 || $t274 + 8 > $__astroPHP_N) __oob($t274);
__st64($__astroPHP_M, $t274, $t275);
$l4 = $l7;
$l3 = $l5;
} while (false);
$l5 = $l4;
do {
$l3 = $l3;
$t276 = ($l3 !== 2);
if ($t276) { break 1; }
$l3 = 2;
$l4 = $l9;
break 3;
} while (false);
$t277 = $l2 + 144; if ($t277 < 0 || $t277 + 8 > $__astroPHP_N) __oob($t277);
$t278 = $l2 + 160; $t279 = unpack('P', $__astroPHP_M, $t277)[1]; if ($t278 < 0 || $t278 + 8 > $__astroPHP_N) __oob($t278);
__st64($__astroPHP_M, $t278, $t279);
$t280 = $l2 + 136; if ($t280 < 0 || $t280 + 8 > $__astroPHP_N) __oob($t280);
$t281 = $l2 + 152; $t282 = unpack('P', $__astroPHP_M, $t280)[1]; if ($t281 < 0 || $t281 + 8 > $__astroPHP_N) __oob($t281);
__st64($__astroPHP_M, $t281, $t282);
do {
$t283 = $l2 + 124; if ($t283 < 0 || $t283 + 4 > $__astroPHP_N) __oob($t283);
$t284 = $l2 + 128; if ($t284 < 0 || $t284 + 4 > $__astroPHP_N) __oob($t284);
$l4 = unpack('V', $__astroPHP_M, $t284)[1];
$t285 = ((unpack('V', $__astroPHP_M, $t283)[1]) !== $l4);
if ($t285) { break 1; }
$t286 = C193::f193(($l2 + 120) & 0xFFFFFFFF, $l4, 1);
$l4 = $t286 & 255;
$t287 = ($l4 !== 2);
if ($t287) { break 5; }
} while (false);
$l6 = ($l3 & 1) ? 1 : $l11;
$t288 = $l2 + 120; if ($t288 < 0 || $t288 + 4 > $__astroPHP_N) __oob($t288);
$l12 = unpack('V', $__astroPHP_M, $t288)[1];
$t289 = $l2 + 124; if ($t289 < 0 || $t289 + 4 > $__astroPHP_N) __oob($t289);
$l11 = unpack('V', $__astroPHP_M, $t289)[1];
$l4 = ($l12 + (__mul32($l11, 28))) & 0xFFFFFFFF;
$t290 = $l2 + 160; if ($t290 < 0 || $t290 + 8 > $__astroPHP_N) __oob($t290);
$t291 = $l4 + 16; $t292 = unpack('P', $__astroPHP_M, $t290)[1]; if ($t291 < 0 || $t291 + 8 > $__astroPHP_N) __oob($t291);
__st64($__astroPHP_M, $t291, $t292);
$t293 = $l2 + 152; if ($t293 < 0 || $t293 + 8 > $__astroPHP_N) __oob($t293);
$t294 = $l4 + 8; $t295 = unpack('P', $__astroPHP_M, $t293)[1]; if ($t294 < 0 || $t294 + 8 > $__astroPHP_N) __oob($t294);
__st64($__astroPHP_M, $t294, $t295);
$t296 = $l4 + 4; $t297 = $l5; if ($t296 < 0 || $t296 + 4 > $__astroPHP_N) __oob($t296);
$__astroPHP_M[$t296] = chr($t297 & 255); $__astroPHP_M[$t296 + 1] = chr(($t297 >> 8) & 255); $__astroPHP_M[$t296 + 2] = chr(($t297 >> 16) & 255); $__astroPHP_M[$t296 + 3] = chr(($t297 >> 24) & 255);
$t298 = $l4; $t299 = $l9; if ($t298 < 0 || $t298 + 4 > $__astroPHP_N) __oob($t298);
$__astroPHP_M[$t298] = chr($t299 & 255); $__astroPHP_M[$t298 + 1] = chr(($t299 >> 8) & 255); $__astroPHP_M[$t298 + 2] = chr(($t299 >> 16) & 255); $__astroPHP_M[$t298 + 3] = chr(($t299 >> 24) & 255);
$t300 = $l4 + 24; $t301 = $l3; if ($t300 < 0 || $t300 + 1 > $__astroPHP_N) __oob($t300);
$__astroPHP_M[$t300] = chr($t301 & 255);
$l9 = ($l11 + 1) & 0xFFFFFFFF;
$t302 = $l2 + 124; $t303 = $l9; if ($t302 < 0 || $t302 + 4 > $__astroPHP_N) __oob($t302);
$__astroPHP_M[$t302] = chr($t303 & 255); $__astroPHP_M[$t302 + 1] = chr(($t303 >> 8) & 255); $__astroPHP_M[$t302 + 2] = chr(($t303 >> 16) & 255); $__astroPHP_M[$t302 + 3] = chr(($t303 >> 24) & 255);
do {
$t304 = $l1 + 20; if ($t304 < 0 || $t304 + 4 > $__astroPHP_N) __oob($t304);
$l4 = unpack('V', $__astroPHP_M, $t304)[1];
$t305 = $l1 + 8; if ($t305 < 0 || $t305 + 4 > $__astroPHP_N) __oob($t305);
$t306 = ($l4 >= (unpack('V', $__astroPHP_M, $t305)[1]));
if ($t306) { break 1; }
$t307 = $l1 + 4; if ($t307 < 0 || $t307 + 4 > $__astroPHP_N) __oob($t307);
$l3 = ((unpack('V', $__astroPHP_M, $t307)[1]) + (($l4 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t308 = $l3 + 8; if ($t308 < 0 || $t308 + 4 > $__astroPHP_N) __oob($t308);
$t309 = ((unpack('V', $__astroPHP_M, $t308)[1]) !== 124);
if ($t309) { break 1; }
$t310 = $l3 + 4; if ($t310 < 0 || $t310 + 4 > $__astroPHP_N) __oob($t310);
$t311 = $l1 + 24; $t312 = unpack('V', $__astroPHP_M, $t310)[1]; if ($t311 < 0 || $t311 + 4 > $__astroPHP_N) __oob($t311);
$__astroPHP_M[$t311] = chr($t312 & 255); $__astroPHP_M[$t311 + 1] = chr(($t312 >> 8) & 255); $__astroPHP_M[$t311 + 2] = chr(($t312 >> 16) & 255); $__astroPHP_M[$t311 + 3] = chr(($t312 >> 24) & 255);
$t313 = $l1 + 20; $t314 = ($l4 + 1) & 0xFFFFFFFF; if ($t313 < 0 || $t313 + 4 > $__astroPHP_N) __oob($t313);
$__astroPHP_M[$t313] = chr($t314 & 255); $__astroPHP_M[$t313 + 1] = chr(($t314 >> 8) & 255); $__astroPHP_M[$t313 + 2] = chr(($t314 >> 16) & 255); $__astroPHP_M[$t313 + 3] = chr(($t314 >> 24) & 255);
$l4 = $l5;
$l3 = $l7;
$l5 = $l6;
continue 2;
} while (false);
break;
}
$t315 = $l10 + 8; if ($t315 < 0 || $t315 + 4 > $__astroPHP_N) __oob($t315);
$t316 = $l2 + 48; $t317 = unpack('V', $__astroPHP_M, $t315)[1]; if ($t316 < 0 || $t316 + 4 > $__astroPHP_N) __oob($t316);
$__astroPHP_M[$t316] = chr($t317 & 255); $__astroPHP_M[$t316 + 1] = chr(($t317 >> 8) & 255); $__astroPHP_M[$t316 + 2] = chr(($t317 >> 16) & 255); $__astroPHP_M[$t316 + 3] = chr(($t317 >> 24) & 255);
$t318 = $l10; if ($t318 < 0 || $t318 + 8 > $__astroPHP_N) __oob($t318);
$t319 = $l2 + 40; $t320 = unpack('P', $__astroPHP_M, $t318)[1]; if ($t319 < 0 || $t319 + 8 > $__astroPHP_N) __oob($t319);
__st64($__astroPHP_M, $t319, $t320);
$l3 = ($l9) ? $l6 : 1;
$l4 = $l12;
} while (false);
$l5 = $l4;
$l4 = 2;
do {
$l3 = $l3;
$t321 = (($l3 & 255) === 2);
if ($t321) { break 1; }
$t322 = $l2 + 48; if ($t322 < 0 || $t322 + 4 > $__astroPHP_N) __oob($t322);
$t323 = $l2 + 16; $t324 = unpack('V', $__astroPHP_M, $t322)[1]; if ($t323 < 0 || $t323 + 4 > $__astroPHP_N) __oob($t323);
$__astroPHP_M[$t323] = chr($t324 & 255); $__astroPHP_M[$t323 + 1] = chr(($t324 >> 8) & 255); $__astroPHP_M[$t323 + 2] = chr(($t324 >> 16) & 255); $__astroPHP_M[$t323 + 3] = chr(($t324 >> 24) & 255);
$t325 = $l2 + 40; if ($t325 < 0 || $t325 + 8 > $__astroPHP_N) __oob($t325);
$t326 = $l2 + 8; $t327 = unpack('P', $__astroPHP_M, $t325)[1]; if ($t326 < 0 || $t326 + 8 > $__astroPHP_N) __oob($t326);
__st64($__astroPHP_M, $t326, $t327);
$l4 = $l3;
} while (false);
do {
$l4 = $l4;
$t328 = (($l4 & 255) !== 2);
if ($t328) { break 1; }
$t329 = $l0; $t330 = 254; if ($t329 < 0 || $t329 + 1 > $__astroPHP_N) __oob($t329);
$__astroPHP_M[$t329] = chr($t330 & 255);
$t331 = $l0 + 4; $t332 = $l5; if ($t331 < 0 || $t331 + 4 > $__astroPHP_N) __oob($t331);
$__astroPHP_M[$t331] = chr($t332 & 255); $__astroPHP_M[$t331 + 1] = chr(($t332 >> 8) & 255); $__astroPHP_M[$t331 + 2] = chr(($t332 >> 16) & 255); $__astroPHP_M[$t331 + 3] = chr(($t332 >> 24) & 255);
break 5;
} while (false);
$t333 = $l2 + 16; if ($t333 < 0 || $t333 + 4 > $__astroPHP_N) __oob($t333);
$t334 = $l2 + 32; $t335 = unpack('V', $__astroPHP_M, $t333)[1]; if ($t334 < 0 || $t334 + 4 > $__astroPHP_N) __oob($t334);
$__astroPHP_M[$t334] = chr($t335 & 255); $__astroPHP_M[$t334 + 1] = chr(($t335 >> 8) & 255); $__astroPHP_M[$t334 + 2] = chr(($t335 >> 16) & 255); $__astroPHP_M[$t334 + 3] = chr(($t335 >> 24) & 255);
$t336 = $l2 + 8; if ($t336 < 0 || $t336 + 8 > $__astroPHP_N) __oob($t336);
$t337 = $l2 + 24; $t338 = unpack('P', $__astroPHP_M, $t336)[1]; if ($t337 < 0 || $t337 + 8 > $__astroPHP_N) __oob($t337);
__st64($__astroPHP_M, $t337, $t338);
do {
do {
do {
$t339 = $l1 + 20; if ($t339 < 0 || $t339 + 4 > $__astroPHP_N) __oob($t339);
$l3 = unpack('V', $__astroPHP_M, $t339)[1];
$t340 = $l1 + 8; if ($t340 < 0 || $t340 + 4 > $__astroPHP_N) __oob($t340);
$t341 = ($l3 >= (unpack('V', $__astroPHP_M, $t340)[1]));
if ($t341) { break 1; }
$t342 = $l1 + 4; if ($t342 < 0 || $t342 + 4 > $__astroPHP_N) __oob($t342);
$l7 = ((unpack('V', $__astroPHP_M, $t342)[1]) + (($l3 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t343 = $l7 + 8; if ($t343 < 0 || $t343 + 4 > $__astroPHP_N) __oob($t343);
$t344 = ((unpack('V', $__astroPHP_M, $t343)[1]) !== 125);
if ($t344) { break 1; }
$t345 = $l7 + 4; if ($t345 < 0 || $t345 + 4 > $__astroPHP_N) __oob($t345);
$l8 = unpack('V', $__astroPHP_M, $t345)[1];
$t346 = $l1 + 24; $t347 = $l8; if ($t346 < 0 || $t346 + 4 > $__astroPHP_N) __oob($t346);
$__astroPHP_M[$t346] = chr($t347 & 255); $__astroPHP_M[$t346 + 1] = chr(($t347 >> 8) & 255); $__astroPHP_M[$t346 + 2] = chr(($t347 >> 16) & 255); $__astroPHP_M[$t346 + 3] = chr(($t347 >> 24) & 255);
$t348 = $l1 + 20; $t349 = ($l3 + 1) & 0xFFFFFFFF; if ($t348 < 0 || $t348 + 4 > $__astroPHP_N) __oob($t348);
$__astroPHP_M[$t348] = chr($t349 & 255); $__astroPHP_M[$t348 + 1] = chr(($t349 >> 8) & 255); $__astroPHP_M[$t348 + 2] = chr(($t349 >> 16) & 255); $__astroPHP_M[$t348 + 3] = chr(($t349 >> 24) & 255);
$t350 = $l1 + 56; if ($t350 < 0 || $t350 + 4 > $__astroPHP_N) __oob($t350);
$l3 = unpack('V', $__astroPHP_M, $t350)[1];
$t351 = $l1 + 52; if ($t351 < 0 || $t351 + 4 > $__astroPHP_N) __oob($t351);
$l9 = unpack('V', $__astroPHP_M, $t351)[1];
$t352 = $l9 + 8; if ($t352 < 0 || $t352 + 4 > $__astroPHP_N) __oob($t352);
$l7 = unpack('V', $__astroPHP_M, $t352)[1];
$t353 = $l7 + 16; if ($t353 < 0 || $t353 + 4 > $__astroPHP_N) __oob($t353);
$l6 = unpack('V', $__astroPHP_M, $t353)[1];
$t354 = ($l6 >= 28);
if ($t354) { break 2; }
$l1 = 0;
break 3;
} while (false);
$t355 = $l1 + 56; if ($t355 < 0 || $t355 + 4 > $__astroPHP_N) __oob($t355);
$l4 = unpack('V', $__astroPHP_M, $t355)[1];
$t356 = $l1 + 24; if ($t356 < 0 || $t356 + 4 > $__astroPHP_N) __oob($t356);
$t357 = C1656::f1656(($l4 + $l13) & 0xFFFFFFFF, ($l4 + (unpack('V', $__astroPHP_M, $t356)[1])) & 0xFFFFFFFF, 1117065, 24);
$l1 = $t357;
$t358 = $l0; $t359 = 254; if ($t358 < 0 || $t358 + 1 > $__astroPHP_N) __oob($t358);
$__astroPHP_M[$t358] = chr($t359 & 255);
$t360 = $l0 + 4; $t361 = $l1; if ($t360 < 0 || $t360 + 4 > $__astroPHP_N) __oob($t360);
$__astroPHP_M[$t360] = chr($t361 & 255); $__astroPHP_M[$t360 + 1] = chr(($t361 >> 8) & 255); $__astroPHP_M[$t360 + 2] = chr(($t361 >> 16) & 255); $__astroPHP_M[$t360 + 3] = chr(($t361 >> 24) & 255);
break 6;
} while (false);
$l1 = 0;
$l6 = (($l6 + 4294967268) & 0xFFFFFFFF) & 4294967292;
$t362 = $l7; if ($t362 < 0 || $t362 + 4 > $__astroPHP_N) __oob($t362);
$t363 = ($l6 < (unpack('V', $__astroPHP_M, $t362)[1]));
if ($t363) { break 1; }
$t364 = $l7 + 16; $t365 = $l6; if ($t364 < 0 || $t364 + 4 > $__astroPHP_N) __oob($t364);
$__astroPHP_M[$t364] = chr($t365 & 255); $__astroPHP_M[$t364 + 1] = chr(($t365 >> 8) & 255); $__astroPHP_M[$t364 + 2] = chr(($t365 >> 16) & 255); $__astroPHP_M[$t364 + 3] = chr(($t365 >> 24) & 255);
$l1 = $l6;
} while (false);
$l7 = $l1;
$l1 = $l7;
do {
$t366 = $l7;
if ($t366) { break 1; }
$t367 = C1786::f1786($l9, 4, 28);
$l1 = $t367;
} while (false);
$l1 = $l1;
$t368 = ($l1 === 0);
if ($t368) { break 5; }
$t369 = $l2 + 32; if ($t369 < 0 || $t369 + 4 > $__astroPHP_N) __oob($t369);
$t370 = $l2 + 48; $t371 = unpack('V', $__astroPHP_M, $t369)[1]; if ($t370 < 0 || $t370 + 4 > $__astroPHP_N) __oob($t370);
$__astroPHP_M[$t370] = chr($t371 & 255); $__astroPHP_M[$t370 + 1] = chr(($t371 >> 8) & 255); $__astroPHP_M[$t370 + 2] = chr(($t371 >> 16) & 255); $__astroPHP_M[$t370 + 3] = chr(($t371 >> 24) & 255);
$t372 = $l2 + 24; if ($t372 < 0 || $t372 + 8 > $__astroPHP_N) __oob($t372);
$t373 = $l2 + 40; $t374 = unpack('P', $__astroPHP_M, $t372)[1]; if ($t373 < 0 || $t373 + 8 > $__astroPHP_N) __oob($t373);
__st64($__astroPHP_M, $t373, $t374);
$t375 = $l1; $t376 = ($l3 + $l13) & 0xFFFFFFFF; if ($t375 < 0 || $t375 + 4 > $__astroPHP_N) __oob($t375);
$__astroPHP_M[$t375] = chr($t376 & 255); $__astroPHP_M[$t375 + 1] = chr(($t376 >> 8) & 255); $__astroPHP_M[$t375 + 2] = chr(($t376 >> 16) & 255); $__astroPHP_M[$t375 + 3] = chr(($t376 >> 24) & 255);
$t377 = $l1 + 4; $t378 = ($l3 + $l8) & 0xFFFFFFFF; if ($t377 < 0 || $t377 + 4 > $__astroPHP_N) __oob($t377);
$__astroPHP_M[$t377] = chr($t378 & 255); $__astroPHP_M[$t377 + 1] = chr(($t378 >> 8) & 255); $__astroPHP_M[$t377 + 2] = chr(($t378 >> 16) & 255); $__astroPHP_M[$t377 + 3] = chr(($t378 >> 24) & 255);
$t379 = $l1 + 8; $t380 = $l5; if ($t379 < 0 || $t379 + 4 > $__astroPHP_N) __oob($t379);
$__astroPHP_M[$t379] = chr($t380 & 255); $__astroPHP_M[$t379 + 1] = chr(($t380 >> 8) & 255); $__astroPHP_M[$t379 + 2] = chr(($t380 >> 16) & 255); $__astroPHP_M[$t379 + 3] = chr(($t380 >> 24) & 255);
$t381 = $l1 + 24; $t382 = $l4; if ($t381 < 0 || $t381 + 1 > $__astroPHP_N) __oob($t381);
$__astroPHP_M[$t381] = chr($t382 & 255);
$t383 = $l2 + 40; if ($t383 < 0 || $t383 + 8 > $__astroPHP_N) __oob($t383);
$t384 = $l1 + 12; $t385 = unpack('P', $__astroPHP_M, $t383)[1]; if ($t384 < 0 || $t384 + 8 > $__astroPHP_N) __oob($t384);
__st64($__astroPHP_M, $t384, $t385);
$t386 = $l2 + 48; if ($t386 < 0 || $t386 + 4 > $__astroPHP_N) __oob($t386);
$t387 = $l1 + 20; $t388 = unpack('V', $__astroPHP_M, $t386)[1]; if ($t387 < 0 || $t387 + 4 > $__astroPHP_N) __oob($t387);
$__astroPHP_M[$t387] = chr($t388 & 255); $__astroPHP_M[$t387 + 1] = chr(($t388 >> 8) & 255); $__astroPHP_M[$t387 + 2] = chr(($t388 >> 16) & 255); $__astroPHP_M[$t387 + 3] = chr(($t388 >> 24) & 255);
$t389 = $l0 + 4; $t390 = $l1; if ($t389 < 0 || $t389 + 4 > $__astroPHP_N) __oob($t389);
$__astroPHP_M[$t389] = chr($t390 & 255); $__astroPHP_M[$t389 + 1] = chr(($t390 >> 8) & 255); $__astroPHP_M[$t389 + 2] = chr(($t390 >> 16) & 255); $__astroPHP_M[$t389 + 3] = chr(($t390 >> 24) & 255);
$t391 = $l0; $t392 = 5; if ($t391 < 0 || $t391 + 1 > $__astroPHP_N) __oob($t391);
$__astroPHP_M[$t391] = chr($t392 & 255);
break 4;
} while (false);
C1790::f1790($l4 & 1);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C1790::f1790($l4 & 1);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C1700::f1700(($l2 + 40) & 0xFFFFFFFF, $l1);
$l4 = 254;
do {
$t393 = $l2 + 52; if ($t393 < 0 || $t393 + 1 > $__astroPHP_N) __oob($t393);
$l3 = ord($__astroPHP_M[$t393]);
$t394 = ($l3 === 254);
if ($t394) { break 1; }
$t395 = $l2 + 53; if ($t395 < 0 || $t395 + 2 > $__astroPHP_N) __oob($t395);
$t396 = $l2 + 36; $t397 = (ord($__astroPHP_M[$t395]) | (ord($__astroPHP_M[$t395 + 1]) << 8)); if ($t396 < 0 || $t396 + 2 > $__astroPHP_N) __oob($t396);
$__astroPHP_M[$t396] = chr($t397 & 255); $__astroPHP_M[$t396 + 1] = chr(($t397 >> 8) & 255);
$t398 = $l2 + 55; if ($t398 < 0 || $t398 + 1 > $__astroPHP_N) __oob($t398);
$t399 = $l2 + 38; $t400 = ord($__astroPHP_M[$t398]); if ($t399 < 0 || $t399 + 1 > $__astroPHP_N) __oob($t399);
$__astroPHP_M[$t399] = chr($t400 & 255);
$l4 = $l3;
$t401 = $l2 + 44; if ($t401 < 0 || $t401 + 8 > $__astroPHP_N) __oob($t401);
$l14 = unpack('P', $__astroPHP_M, $t401)[1];
} while (false);
$l14 = $l14;
$t402 = $l2 + 40; if ($t402 < 0 || $t402 + 4 > $__astroPHP_N) __oob($t402);
$l3 = unpack('V', $__astroPHP_M, $t402)[1];
do {
do {
do {
$l4 = $l4;
$t403 = ($l4 + 4294967042) & 0xFFFFFFFF;
if ($t403 === 0) { break 1; } elseif ($t403 === 1) { break 3; } else { break 2; }
} while (false);
$t404 = $l0; $t405 = 254; if ($t404 < 0 || $t404 + 1 > $__astroPHP_N) __oob($t404);
$__astroPHP_M[$t404] = chr($t405 & 255);
$t406 = $l0 + 4; $t407 = $l3; if ($t406 < 0 || $t406 + 4 > $__astroPHP_N) __oob($t406);
$__astroPHP_M[$t406] = chr($t407 & 255); $__astroPHP_M[$t406 + 1] = chr(($t407 >> 8) & 255); $__astroPHP_M[$t406 + 2] = chr(($t407 >> 16) & 255); $__astroPHP_M[$t406 + 3] = chr(($t407 >> 24) & 255);
break 3;
} while (false);
do {
do {
$t408 = $l1 + 52; if ($t408 < 0 || $t408 + 4 > $__astroPHP_N) __oob($t408);
$l8 = unpack('V', $__astroPHP_M, $t408)[1];
$t409 = $l8 + 8; if ($t409 < 0 || $t409 + 4 > $__astroPHP_N) __oob($t409);
$l5 = unpack('V', $__astroPHP_M, $t409)[1];
$t410 = $l5 + 16; if ($t410 < 0 || $t410 + 4 > $__astroPHP_N) __oob($t410);
$l7 = unpack('V', $__astroPHP_M, $t410)[1];
$t411 = ($l7 >= 16);
if ($t411) { break 1; }
$l1 = 0;
break 2;
} while (false);
$l1 = 0;
$l7 = (($l7 + 4294967280) & 0xFFFFFFFF) & 4294967292;
$t412 = $l5; if ($t412 < 0 || $t412 + 4 > $__astroPHP_N) __oob($t412);
$t413 = ($l7 < (unpack('V', $__astroPHP_M, $t412)[1]));
if ($t413) { break 1; }
$t414 = $l5 + 16; $t415 = $l7; if ($t414 < 0 || $t414 + 4 > $__astroPHP_N) __oob($t414);
$__astroPHP_M[$t414] = chr($t415 & 255); $__astroPHP_M[$t414 + 1] = chr(($t415 >> 8) & 255); $__astroPHP_M[$t414 + 2] = chr(($t415 >> 16) & 255); $__astroPHP_M[$t414 + 3] = chr(($t415 >> 24) & 255);
$l1 = $l7;
} while (false);
$l5 = $l1;
$l1 = $l5;
do {
$t416 = $l5;
if ($t416) { break 1; }
$t417 = C1786::f1786($l8, 4, 16);
$l1 = $t417;
} while (false);
$l1 = $l1;
$t418 = ($l1 === 0);
if ($t418) { break 3; }
$t419 = $l1 + 12; $t420 = $l4; if ($t419 < 0 || $t419 + 1 > $__astroPHP_N) __oob($t419);
$__astroPHP_M[$t419] = chr($t420 & 255);
$t421 = $l1 + 4; $t422 = $l14; if ($t421 < 0 || $t421 + 8 > $__astroPHP_N) __oob($t421);
__st64($__astroPHP_M, $t421, $t422);
$t423 = $l1; $t424 = $l3; if ($t423 < 0 || $t423 + 4 > $__astroPHP_N) __oob($t423);
$__astroPHP_M[$t423] = chr($t424 & 255); $__astroPHP_M[$t423 + 1] = chr(($t424 >> 8) & 255); $__astroPHP_M[$t423 + 2] = chr(($t424 >> 16) & 255); $__astroPHP_M[$t423 + 3] = chr(($t424 >> 24) & 255);
$t425 = $l2 + 36; if ($t425 < 0 || $t425 + 2 > $__astroPHP_N) __oob($t425);
$t426 = $l1 + 13; $t427 = (ord($__astroPHP_M[$t425]) | (ord($__astroPHP_M[$t425 + 1]) << 8)); if ($t426 < 0 || $t426 + 2 > $__astroPHP_N) __oob($t426);
$__astroPHP_M[$t426] = chr($t427 & 255); $__astroPHP_M[$t426 + 1] = chr(($t427 >> 8) & 255);
$t428 = $l2 + 38; if ($t428 < 0 || $t428 + 1 > $__astroPHP_N) __oob($t428);
$t429 = $l1 + 15; $t430 = ord($__astroPHP_M[$t428]); if ($t429 < 0 || $t429 + 1 > $__astroPHP_N) __oob($t429);
$__astroPHP_M[$t429] = chr($t430 & 255);
$t431 = $l0 + 4; $t432 = $l1; if ($t431 < 0 || $t431 + 4 > $__astroPHP_N) __oob($t431);
$__astroPHP_M[$t431] = chr($t432 & 255); $__astroPHP_M[$t431 + 1] = chr(($t432 >> 8) & 255); $__astroPHP_M[$t431 + 2] = chr(($t432 >> 16) & 255); $__astroPHP_M[$t431 + 3] = chr(($t432 >> 24) & 255);
$t433 = $l0; $t434 = 3; if ($t433 < 0 || $t433 + 1 > $__astroPHP_N) __oob($t433);
$__astroPHP_M[$t433] = chr($t434 & 255);
break 2;
} while (false);
$t435 = $l0 + 4; $t436 = 0; if ($t435 < 0 || $t435 + 4 > $__astroPHP_N) __oob($t435);
$__astroPHP_M[$t435] = chr($t436 & 255); $__astroPHP_M[$t435 + 1] = chr(($t436 >> 8) & 255); $__astroPHP_M[$t435 + 2] = chr(($t436 >> 16) & 255); $__astroPHP_M[$t435 + 3] = chr(($t436 >> 24) & 255);
$t437 = $l0; $t438 = 255; if ($t437 < 0 || $t437 + 1 > $__astroPHP_N) __oob($t437);
$__astroPHP_M[$t437] = chr($t438 & 255);
} while (false);
$__astroPHP_G0 = ($l2 + 192) & 0xFFFFFFFF;
return;
} while (false);
C1787::f1787();
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
