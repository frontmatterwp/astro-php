<?php
namespace AstroPHP\Internal\Generated;
final class C231 {
public static function f231($l0, $l1) {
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
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l18 = 0;
$l19 = 0;
$l20 = 0;
$l21 = 0;
$l22 = 0;
$l23 = 0;
$l24 = 0;
$l25 = 0;
$l26 = 0;
$l27 = 0;
$l28 = 0;
$l29 = 0;
$l30 = 0;
$l31 = 0;
$l2 = ($__astroPHP_G0 - 32) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
$t0 = $l1 + 4; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l3 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = $l1 + 8; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$l4 = unpack('V', $__astroPHP_M, $t1)[1];
C114::f114(($l2 + 16) & 0xFFFFFFFF, $l4, 0, 4, 4);
$t2 = $l2 + 20; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$l5 = unpack('V', $__astroPHP_M, $t2)[1];
do {
do {
do {
do {
do {
do {
do {
do {
do {
$t3 = $l2 + 16; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$t4 = ((unpack('V', $__astroPHP_M, $t3)[1]) === 1);
if ($t4) { break 1; }
$t5 = $l2 + 24; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$l6 = unpack('V', $__astroPHP_M, $t5)[1];
do {
$t6 = ($l5 === 0);
if ($t6) { break 1; }
$l7 = ($l3 + (($l4 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l1 = $l3;
$l3 = $l5;
$l8 = 0;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l8 = $l8;
$l9 = $l3;
$l10 = $l1;
$t7 = ($l10 === $l7);
if ($t7) { break 2; }
$t8 = ($l8 >= $l5);
if ($t8) { break 11; }
C87::f87();
$t9 = C83::f83(88, 4);
$l1 = $t9;
$t10 = ($l1 === 0);
if ($t10) { break 4; }
$t11 = $l10; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
$l3 = unpack('V', $__astroPHP_M, $t11)[1];
$t12 = $l3 + 8; if ($t12 < 0 || $t12 + 4 > $__astroPHP_N) __oob($t12);
$l11 = unpack('V', $__astroPHP_M, $t12)[1];
$t13 = $l3 + 4; if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
$l12 = unpack('V', $__astroPHP_M, $t13)[1];
do {
do {
$t14 = $l3; if ($t14 < 0 || $t14 + 4 > $__astroPHP_N) __oob($t14);
$t15 = ((unpack('V', $__astroPHP_M, $t14)[1]) !== 4294967295);
if ($t15) { break 1; }
$l11 = $l11;
$l12 = $l12;
$l13 = 4294967295;
break 2;
} while (false);
C114::f114(($l2 + 16) & 0xFFFFFFFF, $l11, 0, 1, 1);
$t16 = $l2 + 20; if ($t16 < 0 || $t16 + 4 > $__astroPHP_N) __oob($t16);
$l14 = unpack('V', $__astroPHP_M, $t16)[1];
$t17 = $l2 + 16; if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
$t18 = ((unpack('V', $__astroPHP_M, $t17)[1]) === 1);
if ($t18) { break 6; }
$t19 = $l2 + 24; if ($t19 < 0 || $t19 + 4 > $__astroPHP_N) __oob($t19);
$l13 = unpack('V', $__astroPHP_M, $t19)[1];
do {
do {
$t20 = $l11;
if ($t20) { break 1; }
$l11 = 0;
break 2;
} while (false);
do {
$t21 = ($l11 === 0);
if ($t21) { break 1; }
__copy($__astroPHP_M, $l13, $l12, $l11);
} while (false);
$l11 = $l11;
} while (false);
$l12 = $l13;
$l13 = $l14;
} while (false);
$l14 = $l13;
$l15 = $l12;
$l16 = $l11;
do {
do {
$t22 = $l3 + 12; if ($t22 < 0 || $t22 + 4 > $__astroPHP_N) __oob($t22);
$t23 = ((unpack('V', $__astroPHP_M, $t22)[1]) === 4294967295);
if ($t23) { break 1; }
C958::f958(($l2 + 4) & 0xFFFFFFFF, ($l3 + 12) & 0xFFFFFFFF);
break 2;
} while (false);
$t24 = $l2 + 4; $t25 = 4294967295; if ($t24 < 0 || $t24 + 4 > $__astroPHP_N) __oob($t24);
$__astroPHP_M[$t24] = chr($t25 & 255); $__astroPHP_M[$t24 + 1] = chr(($t25 >> 8) & 255); $__astroPHP_M[$t24 + 2] = chr(($t25 >> 16) & 255); $__astroPHP_M[$t24 + 3] = chr(($t25 >> 24) & 255);
} while (false);
$l13 = 4294967294;
do {
$t26 = $l3 + 24; if ($t26 < 0 || $t26 + 4 > $__astroPHP_N) __oob($t26);
$l17 = unpack('V', $__astroPHP_M, $t26)[1];
$t27 = ($l17 === 4294967294);
if ($t27) { break 1; }
$t28 = $l3 + 32; if ($t28 < 0 || $t28 + 4 > $__astroPHP_N) __oob($t28);
$l11 = unpack('V', $__astroPHP_M, $t28)[1];
$t29 = $l3 + 28; if ($t29 < 0 || $t29 + 4 > $__astroPHP_N) __oob($t29);
$l12 = unpack('V', $__astroPHP_M, $t29)[1];
do {
$t30 = ($l17 !== 4294967295);
if ($t30) { break 1; }
$l11 = $l11;
$l12 = $l12;
$l13 = 4294967295;
break 2;
} while (false);
C114::f114(($l2 + 16) & 0xFFFFFFFF, $l11, 0, 1, 1);
$t31 = $l2 + 20; if ($t31 < 0 || $t31 + 4 > $__astroPHP_N) __oob($t31);
$l17 = unpack('V', $__astroPHP_M, $t31)[1];
$t32 = $l2 + 16; if ($t32 < 0 || $t32 + 4 > $__astroPHP_N) __oob($t32);
$t33 = ((unpack('V', $__astroPHP_M, $t32)[1]) === 1);
if ($t33) { break 7; }
$t34 = $l2 + 24; if ($t34 < 0 || $t34 + 4 > $__astroPHP_N) __oob($t34);
$l13 = unpack('V', $__astroPHP_M, $t34)[1];
do {
do {
$t35 = $l11;
if ($t35) { break 1; }
$l11 = 0;
break 2;
} while (false);
do {
$t36 = ($l11 === 0);
if ($t36) { break 1; }
__copy($__astroPHP_M, $l13, $l12, $l11);
} while (false);
$l11 = $l11;
} while (false);
$l12 = $l13;
$l13 = $l17;
} while (false);
$l17 = $l13;
$l18 = $l12;
$l19 = $l11;
$l13 = 4294967294;
do {
$t37 = $l3 + 36; if ($t37 < 0 || $t37 + 4 > $__astroPHP_N) __oob($t37);
$l20 = unpack('V', $__astroPHP_M, $t37)[1];
$t38 = ($l20 === 4294967294);
if ($t38) { break 1; }
$t39 = $l3 + 44; if ($t39 < 0 || $t39 + 4 > $__astroPHP_N) __oob($t39);
$l11 = unpack('V', $__astroPHP_M, $t39)[1];
$t40 = $l3 + 40; if ($t40 < 0 || $t40 + 4 > $__astroPHP_N) __oob($t40);
$l12 = unpack('V', $__astroPHP_M, $t40)[1];
do {
$t41 = ($l20 !== 4294967295);
if ($t41) { break 1; }
$l11 = $l11;
$l12 = $l12;
$l13 = 4294967295;
break 2;
} while (false);
C114::f114(($l2 + 16) & 0xFFFFFFFF, $l11, 0, 1, 1);
$t42 = $l2 + 20; if ($t42 < 0 || $t42 + 4 > $__astroPHP_N) __oob($t42);
$l20 = unpack('V', $__astroPHP_M, $t42)[1];
$t43 = $l2 + 16; if ($t43 < 0 || $t43 + 4 > $__astroPHP_N) __oob($t43);
$t44 = ((unpack('V', $__astroPHP_M, $t43)[1]) === 1);
if ($t44) { break 8; }
$t45 = $l2 + 24; if ($t45 < 0 || $t45 + 4 > $__astroPHP_N) __oob($t45);
$l13 = unpack('V', $__astroPHP_M, $t45)[1];
do {
do {
$t46 = $l11;
if ($t46) { break 1; }
$l11 = 0;
break 2;
} while (false);
do {
$t47 = ($l11 === 0);
if ($t47) { break 1; }
__copy($__astroPHP_M, $l13, $l12, $l11);
} while (false);
$l11 = $l11;
} while (false);
$l12 = $l13;
$l13 = $l20;
} while (false);
$l20 = $l13;
$l21 = $l12;
$l22 = $l11;
$t48 = $l3 + 84; if ($t48 < 0 || $t48 + 1 > $__astroPHP_N) __oob($t48);
$l23 = ord($__astroPHP_M[$t48]);
$l13 = 4294967294;
do {
$t49 = $l3 + 48; if ($t49 < 0 || $t49 + 4 > $__astroPHP_N) __oob($t49);
$l24 = unpack('V', $__astroPHP_M, $t49)[1];
$t50 = ($l24 === 4294967294);
if ($t50) { break 1; }
$t51 = $l3 + 56; if ($t51 < 0 || $t51 + 4 > $__astroPHP_N) __oob($t51);
$l11 = unpack('V', $__astroPHP_M, $t51)[1];
$t52 = $l3 + 52; if ($t52 < 0 || $t52 + 4 > $__astroPHP_N) __oob($t52);
$l12 = unpack('V', $__astroPHP_M, $t52)[1];
do {
$t53 = ($l24 !== 4294967295);
if ($t53) { break 1; }
$l11 = $l11;
$l12 = $l12;
$l13 = 4294967295;
break 2;
} while (false);
C114::f114(($l2 + 16) & 0xFFFFFFFF, $l11, 0, 1, 1);
$t54 = $l2 + 20; if ($t54 < 0 || $t54 + 4 > $__astroPHP_N) __oob($t54);
$l24 = unpack('V', $__astroPHP_M, $t54)[1];
$t55 = $l2 + 16; if ($t55 < 0 || $t55 + 4 > $__astroPHP_N) __oob($t55);
$t56 = ((unpack('V', $__astroPHP_M, $t55)[1]) === 1);
if ($t56) { break 9; }
$t57 = $l2 + 24; if ($t57 < 0 || $t57 + 4 > $__astroPHP_N) __oob($t57);
$l13 = unpack('V', $__astroPHP_M, $t57)[1];
do {
do {
$t58 = $l11;
if ($t58) { break 1; }
$l11 = 0;
break 2;
} while (false);
do {
$t59 = ($l11 === 0);
if ($t59) { break 1; }
__copy($__astroPHP_M, $l13, $l12, $l11);
} while (false);
$l11 = $l11;
} while (false);
$l12 = $l13;
$l13 = $l24;
} while (false);
$l24 = $l13;
$l25 = $l12;
$l26 = $l11;
$l13 = 4294967294;
do {
$t60 = $l3 + 60; if ($t60 < 0 || $t60 + 4 > $__astroPHP_N) __oob($t60);
$l27 = unpack('V', $__astroPHP_M, $t60)[1];
$t61 = ($l27 === 4294967294);
if ($t61) { break 1; }
$t62 = $l3 + 68; if ($t62 < 0 || $t62 + 4 > $__astroPHP_N) __oob($t62);
$l11 = unpack('V', $__astroPHP_M, $t62)[1];
$t63 = $l3 + 64; if ($t63 < 0 || $t63 + 4 > $__astroPHP_N) __oob($t63);
$l12 = unpack('V', $__astroPHP_M, $t63)[1];
do {
$t64 = ($l27 !== 4294967295);
if ($t64) { break 1; }
$l11 = $l11;
$l12 = $l12;
$l13 = 4294967295;
break 2;
} while (false);
C114::f114(($l2 + 16) & 0xFFFFFFFF, $l11, 0, 1, 1);
$t65 = $l2 + 20; if ($t65 < 0 || $t65 + 4 > $__astroPHP_N) __oob($t65);
$l27 = unpack('V', $__astroPHP_M, $t65)[1];
$t66 = $l2 + 16; if ($t66 < 0 || $t66 + 4 > $__astroPHP_N) __oob($t66);
$t67 = ((unpack('V', $__astroPHP_M, $t66)[1]) === 1);
if ($t67) { break 10; }
$t68 = $l2 + 24; if ($t68 < 0 || $t68 + 4 > $__astroPHP_N) __oob($t68);
$l13 = unpack('V', $__astroPHP_M, $t68)[1];
do {
do {
$t69 = $l11;
if ($t69) { break 1; }
$l11 = 0;
break 2;
} while (false);
do {
$t70 = ($l11 === 0);
if ($t70) { break 1; }
__copy($__astroPHP_M, $l13, $l12, $l11);
} while (false);
$l11 = $l11;
} while (false);
$l12 = $l13;
$l13 = $l27;
} while (false);
$l27 = $l13;
$l28 = $l12;
$l29 = $l11;
$l11 = 4294967294;
do {
$t71 = $l3 + 72; if ($t71 < 0 || $t71 + 4 > $__astroPHP_N) __oob($t71);
$l30 = unpack('V', $__astroPHP_M, $t71)[1];
$t72 = ($l30 === 4294967294);
if ($t72) { break 1; }
$t73 = $l3 + 80; if ($t73 < 0 || $t73 + 4 > $__astroPHP_N) __oob($t73);
$l13 = unpack('V', $__astroPHP_M, $t73)[1];
$t74 = $l3 + 76; if ($t74 < 0 || $t74 + 4 > $__astroPHP_N) __oob($t74);
$l3 = unpack('V', $__astroPHP_M, $t74)[1];
do {
do {
$t75 = ($l30 !== 4294967295);
if ($t75) { break 1; }
$l11 = 4294967295;
$l12 = $l3;
break 2;
} while (false);
C114::f114(($l2 + 16) & 0xFFFFFFFF, $l13, 0, 1, 1);
$t76 = $l2 + 20; if ($t76 < 0 || $t76 + 4 > $__astroPHP_N) __oob($t76);
$l11 = unpack('V', $__astroPHP_M, $t76)[1];
$t77 = $l2 + 16; if ($t77 < 0 || $t77 + 4 > $__astroPHP_N) __oob($t77);
$t78 = ((unpack('V', $__astroPHP_M, $t77)[1]) === 1);
if ($t78) { break 12; }
$t79 = $l2 + 24; if ($t79 < 0 || $t79 + 4 > $__astroPHP_N) __oob($t79);
$l12 = unpack('V', $__astroPHP_M, $t79)[1];
do {
$t80 = $l13;
if ($t80) { break 1; }
$l11 = $l11;
$l12 = $l12;
$l13 = 0;
break 3;
} while (false);
do {
$t81 = ($l13 === 0);
if ($t81) { break 1; }
__copy($__astroPHP_M, $l12, $l3, $l13);
} while (false);
$l11 = $l11;
$l12 = $l12;
} while (false);
$l13 = $l13;
} while (false);
$t82 = $l2 + 12; if ($t82 < 0 || $t82 + 4 > $__astroPHP_N) __oob($t82);
$l3 = unpack('V', $__astroPHP_M, $t82)[1];
$t83 = $l2 + 24; $t84 = $l3; if ($t83 < 0 || $t83 + 4 > $__astroPHP_N) __oob($t83);
$__astroPHP_M[$t83] = chr($t84 & 255); $__astroPHP_M[$t83 + 1] = chr(($t84 >> 8) & 255); $__astroPHP_M[$t83 + 2] = chr(($t84 >> 16) & 255); $__astroPHP_M[$t83 + 3] = chr(($t84 >> 24) & 255);
$t85 = $l2 + 4; if ($t85 < 0 || $t85 + 8 > $__astroPHP_N) __oob($t85);
$l31 = unpack('P', $__astroPHP_M, $t85)[1];
$t86 = $l2 + 16; $t87 = $l31; if ($t86 < 0 || $t86 + 8 > $__astroPHP_N) __oob($t86);
__st64($__astroPHP_M, $t86, $t87);
$t88 = $l1 + 8; $t89 = $l16; if ($t88 < 0 || $t88 + 4 > $__astroPHP_N) __oob($t88);
$__astroPHP_M[$t88] = chr($t89 & 255); $__astroPHP_M[$t88 + 1] = chr(($t89 >> 8) & 255); $__astroPHP_M[$t88 + 2] = chr(($t89 >> 16) & 255); $__astroPHP_M[$t88 + 3] = chr(($t89 >> 24) & 255);
$t90 = $l1 + 4; $t91 = $l15; if ($t90 < 0 || $t90 + 4 > $__astroPHP_N) __oob($t90);
$__astroPHP_M[$t90] = chr($t91 & 255); $__astroPHP_M[$t90 + 1] = chr(($t91 >> 8) & 255); $__astroPHP_M[$t90 + 2] = chr(($t91 >> 16) & 255); $__astroPHP_M[$t90 + 3] = chr(($t91 >> 24) & 255);
$t92 = $l1; $t93 = $l14; if ($t92 < 0 || $t92 + 4 > $__astroPHP_N) __oob($t92);
$__astroPHP_M[$t92] = chr($t93 & 255); $__astroPHP_M[$t92 + 1] = chr(($t93 >> 8) & 255); $__astroPHP_M[$t92 + 2] = chr(($t93 >> 16) & 255); $__astroPHP_M[$t92 + 3] = chr(($t93 >> 24) & 255);
$t94 = $l1 + 12; $t95 = $l31; if ($t94 < 0 || $t94 + 8 > $__astroPHP_N) __oob($t94);
__st64($__astroPHP_M, $t94, $t95);
$t96 = $l1 + 20; $t97 = $l3; if ($t96 < 0 || $t96 + 4 > $__astroPHP_N) __oob($t96);
$__astroPHP_M[$t96] = chr($t97 & 255); $__astroPHP_M[$t96 + 1] = chr(($t97 >> 8) & 255); $__astroPHP_M[$t96 + 2] = chr(($t97 >> 16) & 255); $__astroPHP_M[$t96 + 3] = chr(($t97 >> 24) & 255);
$t98 = $l1 + 84; $t99 = $l23; if ($t98 < 0 || $t98 + 1 > $__astroPHP_N) __oob($t98);
$__astroPHP_M[$t98] = chr($t99 & 255);
$t100 = $l1 + 80; $t101 = $l13; if ($t100 < 0 || $t100 + 4 > $__astroPHP_N) __oob($t100);
$__astroPHP_M[$t100] = chr($t101 & 255); $__astroPHP_M[$t100 + 1] = chr(($t101 >> 8) & 255); $__astroPHP_M[$t100 + 2] = chr(($t101 >> 16) & 255); $__astroPHP_M[$t100 + 3] = chr(($t101 >> 24) & 255);
$t102 = $l1 + 76; $t103 = $l12; if ($t102 < 0 || $t102 + 4 > $__astroPHP_N) __oob($t102);
$__astroPHP_M[$t102] = chr($t103 & 255); $__astroPHP_M[$t102 + 1] = chr(($t103 >> 8) & 255); $__astroPHP_M[$t102 + 2] = chr(($t103 >> 16) & 255); $__astroPHP_M[$t102 + 3] = chr(($t103 >> 24) & 255);
$t104 = $l1 + 72; $t105 = $l11; if ($t104 < 0 || $t104 + 4 > $__astroPHP_N) __oob($t104);
$__astroPHP_M[$t104] = chr($t105 & 255); $__astroPHP_M[$t104 + 1] = chr(($t105 >> 8) & 255); $__astroPHP_M[$t104 + 2] = chr(($t105 >> 16) & 255); $__astroPHP_M[$t104 + 3] = chr(($t105 >> 24) & 255);
$t106 = $l1 + 68; $t107 = $l29; if ($t106 < 0 || $t106 + 4 > $__astroPHP_N) __oob($t106);
$__astroPHP_M[$t106] = chr($t107 & 255); $__astroPHP_M[$t106 + 1] = chr(($t107 >> 8) & 255); $__astroPHP_M[$t106 + 2] = chr(($t107 >> 16) & 255); $__astroPHP_M[$t106 + 3] = chr(($t107 >> 24) & 255);
$t108 = $l1 + 64; $t109 = $l28; if ($t108 < 0 || $t108 + 4 > $__astroPHP_N) __oob($t108);
$__astroPHP_M[$t108] = chr($t109 & 255); $__astroPHP_M[$t108 + 1] = chr(($t109 >> 8) & 255); $__astroPHP_M[$t108 + 2] = chr(($t109 >> 16) & 255); $__astroPHP_M[$t108 + 3] = chr(($t109 >> 24) & 255);
$t110 = $l1 + 60; $t111 = $l27; if ($t110 < 0 || $t110 + 4 > $__astroPHP_N) __oob($t110);
$__astroPHP_M[$t110] = chr($t111 & 255); $__astroPHP_M[$t110 + 1] = chr(($t111 >> 8) & 255); $__astroPHP_M[$t110 + 2] = chr(($t111 >> 16) & 255); $__astroPHP_M[$t110 + 3] = chr(($t111 >> 24) & 255);
$t112 = $l1 + 56; $t113 = $l26; if ($t112 < 0 || $t112 + 4 > $__astroPHP_N) __oob($t112);
$__astroPHP_M[$t112] = chr($t113 & 255); $__astroPHP_M[$t112 + 1] = chr(($t113 >> 8) & 255); $__astroPHP_M[$t112 + 2] = chr(($t113 >> 16) & 255); $__astroPHP_M[$t112 + 3] = chr(($t113 >> 24) & 255);
$t114 = $l1 + 52; $t115 = $l25; if ($t114 < 0 || $t114 + 4 > $__astroPHP_N) __oob($t114);
$__astroPHP_M[$t114] = chr($t115 & 255); $__astroPHP_M[$t114 + 1] = chr(($t115 >> 8) & 255); $__astroPHP_M[$t114 + 2] = chr(($t115 >> 16) & 255); $__astroPHP_M[$t114 + 3] = chr(($t115 >> 24) & 255);
$t116 = $l1 + 48; $t117 = $l24; if ($t116 < 0 || $t116 + 4 > $__astroPHP_N) __oob($t116);
$__astroPHP_M[$t116] = chr($t117 & 255); $__astroPHP_M[$t116 + 1] = chr(($t117 >> 8) & 255); $__astroPHP_M[$t116 + 2] = chr(($t117 >> 16) & 255); $__astroPHP_M[$t116 + 3] = chr(($t117 >> 24) & 255);
$t118 = $l1 + 44; $t119 = $l22; if ($t118 < 0 || $t118 + 4 > $__astroPHP_N) __oob($t118);
$__astroPHP_M[$t118] = chr($t119 & 255); $__astroPHP_M[$t118 + 1] = chr(($t119 >> 8) & 255); $__astroPHP_M[$t118 + 2] = chr(($t119 >> 16) & 255); $__astroPHP_M[$t118 + 3] = chr(($t119 >> 24) & 255);
$t120 = $l1 + 40; $t121 = $l21; if ($t120 < 0 || $t120 + 4 > $__astroPHP_N) __oob($t120);
$__astroPHP_M[$t120] = chr($t121 & 255); $__astroPHP_M[$t120 + 1] = chr(($t121 >> 8) & 255); $__astroPHP_M[$t120 + 2] = chr(($t121 >> 16) & 255); $__astroPHP_M[$t120 + 3] = chr(($t121 >> 24) & 255);
$t122 = $l1 + 36; $t123 = $l20; if ($t122 < 0 || $t122 + 4 > $__astroPHP_N) __oob($t122);
$__astroPHP_M[$t122] = chr($t123 & 255); $__astroPHP_M[$t122 + 1] = chr(($t123 >> 8) & 255); $__astroPHP_M[$t122 + 2] = chr(($t123 >> 16) & 255); $__astroPHP_M[$t122 + 3] = chr(($t123 >> 24) & 255);
$t124 = $l1 + 32; $t125 = $l19; if ($t124 < 0 || $t124 + 4 > $__astroPHP_N) __oob($t124);
$__astroPHP_M[$t124] = chr($t125 & 255); $__astroPHP_M[$t124 + 1] = chr(($t125 >> 8) & 255); $__astroPHP_M[$t124 + 2] = chr(($t125 >> 16) & 255); $__astroPHP_M[$t124 + 3] = chr(($t125 >> 24) & 255);
$t126 = $l1 + 28; $t127 = $l18; if ($t126 < 0 || $t126 + 4 > $__astroPHP_N) __oob($t126);
$__astroPHP_M[$t126] = chr($t127 & 255); $__astroPHP_M[$t126 + 1] = chr(($t127 >> 8) & 255); $__astroPHP_M[$t126 + 2] = chr(($t127 >> 16) & 255); $__astroPHP_M[$t126 + 3] = chr(($t127 >> 24) & 255);
$t128 = $l1 + 24; $t129 = $l17; if ($t128 < 0 || $t128 + 4 > $__astroPHP_N) __oob($t128);
$__astroPHP_M[$t128] = chr($t129 & 255); $__astroPHP_M[$t128 + 1] = chr(($t129 >> 8) & 255); $__astroPHP_M[$t128 + 2] = chr(($t129 >> 16) & 255); $__astroPHP_M[$t128 + 3] = chr(($t129 >> 24) & 255);
$t130 = (($l6 + (($l8 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); $t131 = $l1; if ($t130 < 0 || $t130 + 4 > $__astroPHP_N) __oob($t130);
$__astroPHP_M[$t130] = chr($t131 & 255); $__astroPHP_M[$t130 + 1] = chr(($t131 >> 8) & 255); $__astroPHP_M[$t130 + 2] = chr(($t131 >> 16) & 255); $__astroPHP_M[$t130 + 3] = chr(($t131 >> 24) & 255);
$l11 = (int)(($l10 !== $l7));
$l1 = ($l10 + (($l11) ? 4 : 0)) & 0xFFFFFFFF;
$l10 = ($l9 + 4294967295) & 0xFFFFFFFF;
$l3 = $l10;
$l8 = ($l8 + $l11) & 0xFFFFFFFF;
$t132 = $l10;
if ($t132) { continue 1; }
break;
}
} while (false);
$t133 = $l0 + 8; $t134 = $l4; if ($t133 < 0 || $t133 + 4 > $__astroPHP_N) __oob($t133);
$__astroPHP_M[$t133] = chr($t134 & 255); $__astroPHP_M[$t133 + 1] = chr(($t134 >> 8) & 255); $__astroPHP_M[$t133 + 2] = chr(($t134 >> 16) & 255); $__astroPHP_M[$t133 + 3] = chr(($t134 >> 24) & 255);
$t135 = $l0 + 4; $t136 = $l6; if ($t135 < 0 || $t135 + 4 > $__astroPHP_N) __oob($t135);
$__astroPHP_M[$t135] = chr($t136 & 255); $__astroPHP_M[$t135 + 1] = chr(($t136 >> 8) & 255); $__astroPHP_M[$t135 + 2] = chr(($t136 >> 16) & 255); $__astroPHP_M[$t135 + 3] = chr(($t136 >> 24) & 255);
$t137 = $l0; $t138 = $l5; if ($t137 < 0 || $t137 + 4 > $__astroPHP_N) __oob($t137);
$__astroPHP_M[$t137] = chr($t138 & 255); $__astroPHP_M[$t137 + 1] = chr(($t138 >> 8) & 255); $__astroPHP_M[$t137 + 2] = chr(($t138 >> 16) & 255); $__astroPHP_M[$t137 + 3] = chr(($t138 >> 24) & 255);
$__astroPHP_G0 = ($l2 + 32) & 0xFFFFFFFF;
return;
} while (false);
$t139 = $l2 + 24; if ($t139 < 0 || $t139 + 4 > $__astroPHP_N) __oob($t139);
C1851::f1851($l5, unpack('V', $__astroPHP_M, $t139)[1]);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C1855::f1855(4, 88);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t140 = $l2 + 24; if ($t140 < 0 || $t140 + 4 > $__astroPHP_N) __oob($t140);
C1851::f1851($l14, unpack('V', $__astroPHP_M, $t140)[1]);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t141 = $l2 + 24; if ($t141 < 0 || $t141 + 4 > $__astroPHP_N) __oob($t141);
C1851::f1851($l17, unpack('V', $__astroPHP_M, $t141)[1]);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t142 = $l2 + 24; if ($t142 < 0 || $t142 + 4 > $__astroPHP_N) __oob($t142);
C1851::f1851($l20, unpack('V', $__astroPHP_M, $t142)[1]);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t143 = $l2 + 24; if ($t143 < 0 || $t143 + 4 > $__astroPHP_N) __oob($t143);
C1851::f1851($l24, unpack('V', $__astroPHP_M, $t143)[1]);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t144 = $l2 + 24; if ($t144 < 0 || $t144 + 4 > $__astroPHP_N) __oob($t144);
C1851::f1851($l27, unpack('V', $__astroPHP_M, $t144)[1]);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t145 = $l2 + 24; if ($t145 < 0 || $t145 + 4 > $__astroPHP_N) __oob($t145);
C1851::f1851($l11, unpack('V', $__astroPHP_M, $t145)[1]);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C1881::f1881($l8, $l5, 1079508);
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
