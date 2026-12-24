<?php
namespace AstroPHP\Internal\Generated;
final class C303 {
public static function f303($l0, $l1) {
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
$l2 = ($__astroPHP_G0 - 64) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
do {
do {
do {
do {
do {
$t0 = $l1; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l3 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = $l0 + 56; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$l1 = unpack('V', $__astroPHP_M, $t1)[1];
$t2 = (__s32((($l3 - $l1) & 0xFFFFFFFF)) >= __s32(1));
if ($t2) { break 1; }
do {
$l4 = ($l1 - $l3) & 0xFFFFFFFF;
$l5 = ($l4 << (1 & 31)) & 0xFFFFFFFF;
$l5 = (($l5 > 16)) ? $l5 : 16;
$l6 = (int)((__s32($l5) > __s32(4294967295)));
$t3 = ($l6 === 0);
if ($t3) { break 1; }
do {
do {
$t4 = $l0 + 216; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$l7 = unpack('V', $__astroPHP_M, $t4)[1];
$t5 = $l7 + 8; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$l8 = unpack('V', $__astroPHP_M, $t5)[1];
$t6 = $l8 + 16; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$l9 = unpack('V', $__astroPHP_M, $t6)[1];
$t7 = ($l5 <= $l9);
if ($t7) { break 1; }
$l10 = 0;
break 2;
} while (false);
$l10 = 0;
$l9 = ($l9 - $l5) & 0xFFFFFFFF;
$t8 = $l8; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$t9 = ($l9 < (unpack('V', $__astroPHP_M, $t8)[1]));
if ($t9) { break 1; }
$t10 = $l8 + 16; $t11 = $l9; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$__astroPHP_M[$t10] = chr($t11 & 255); $__astroPHP_M[$t10 + 1] = chr(($t11 >> 8) & 255); $__astroPHP_M[$t10 + 2] = chr(($t11 >> 16) & 255); $__astroPHP_M[$t10 + 3] = chr(($t11 >> 24) & 255);
$l10 = $l9;
} while (false);
$l8 = $l10;
$l10 = $l8;
do {
$t12 = $l8;
if ($t12) { break 1; }
$t13 = C1786::f1786($l7, $l6, $l5);
$l10 = $t13;
} while (false);
do {
$l10 = $l10;
$t14 = ($l10 === 0);
if ($t14) { break 1; }
$t15 = $l2 + 32; $t16 = $l7; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$__astroPHP_M[$t15] = chr($t16 & 255); $__astroPHP_M[$t15 + 1] = chr(($t16 >> 8) & 255); $__astroPHP_M[$t15 + 2] = chr(($t16 >> 16) & 255); $__astroPHP_M[$t15 + 3] = chr(($t16 >> 24) & 255);
$t17 = $l2 + 24; $t18 = $l10; if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
$__astroPHP_M[$t17] = chr($t18 & 255); $__astroPHP_M[$t17 + 1] = chr(($t18 >> 8) & 255); $__astroPHP_M[$t17 + 2] = chr(($t18 >> 16) & 255); $__astroPHP_M[$t17 + 3] = chr(($t18 >> 24) & 255);
$t19 = $l2 + 20; $t20 = $l10; if ($t19 < 0 || $t19 + 4 > $__astroPHP_N) __oob($t19);
$__astroPHP_M[$t19] = chr($t20 & 255); $__astroPHP_M[$t19 + 1] = chr(($t20 >> 8) & 255); $__astroPHP_M[$t19 + 2] = chr(($t20 >> 16) & 255); $__astroPHP_M[$t19 + 3] = chr(($t20 >> 24) & 255);
$t21 = $l2 + 28; $t22 = ($l10 + $l5) & 0xFFFFFFFF; if ($t21 < 0 || $t21 + 4 > $__astroPHP_N) __oob($t21);
$__astroPHP_M[$t21] = chr($t22 & 255); $__astroPHP_M[$t21 + 1] = chr(($t22 >> 8) & 255); $__astroPHP_M[$t21 + 2] = chr(($t22 >> 16) & 255); $__astroPHP_M[$t21 + 3] = chr(($t22 >> 24) & 255);
do {
$t23 = ($l5 >= $l4);
if ($t23) { break 1; }
C1785::f1785(($l2 + 20) & 0xFFFFFFFF, $l4);
} while (false);
do {
$t24 = ($l4 === 0);
if ($t24) { break 1; }
$t25 = $l2 + 24; if ($t25 < 0 || $t25 + 4 > $__astroPHP_N) __oob($t25);
__copy($__astroPHP_M, unpack('V', $__astroPHP_M, $t25)[1], $l3, $l4);
} while (false);
$t26 = $l2 + 24; if ($t26 < 0 || $t26 + 4 > $__astroPHP_N) __oob($t26);
$t27 = $l2 + 24; $t28 = ((unpack('V', $__astroPHP_M, $t26)[1]) + $l4) & 0xFFFFFFFF; if ($t27 < 0 || $t27 + 4 > $__astroPHP_N) __oob($t27);
$__astroPHP_M[$t27] = chr($t28 & 255); $__astroPHP_M[$t27 + 1] = chr(($t28 >> 8) & 255); $__astroPHP_M[$t27 + 2] = chr(($t28 >> 16) & 255); $__astroPHP_M[$t27 + 3] = chr(($t28 >> 24) & 255);
$t29 = $l0 + 52; if ($t29 < 0 || $t29 + 4 > $__astroPHP_N) __oob($t29);
$t30 = ($l1 === (unpack('V', $__astroPHP_M, $t29)[1]));
if ($t30) { break 4; }
$l3 = ($l0 + 48) & 0xFFFFFFFF;
$l7 = ($l0 + 64) & 0xFFFFFFFF;
$l10 = ($l0 + 152) & 0xFFFFFFFF;
$t31 = $l0 + 48; if ($t31 < 0 || $t31 + 4 > $__astroPHP_N) __oob($t31);
$l5 = ($l1 - (unpack('V', $__astroPHP_M, $t31)[1])) & 0xFFFFFFFF;
$l1 = $l1;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l5 = $l5;
do {
do {
$l1 = $l1;
$t32 = $l1; if ($t32 < 0 || $t32 + 1 > $__astroPHP_N) __oob($t32);
$t33 = (__s32((__s8_32(ord($__astroPHP_M[$t32])))) > __s32(4294967295));
if ($t33) { break 1; }
$t34 = C297::f297($l3);
break 2;
} while (false);
$t35 = $l0 + 56; $t36 = ($l1 + 1) & 0xFFFFFFFF; if ($t35 < 0 || $t35 + 4 > $__astroPHP_N) __oob($t35);
$__astroPHP_M[$t35] = chr($t36 & 255); $__astroPHP_M[$t35 + 1] = chr(($t36 >> 8) & 255); $__astroPHP_M[$t35 + 2] = chr(($t36 >> 16) & 255); $__astroPHP_M[$t35 + 3] = chr(($t36 >> 24) & 255);
} while (false);
$t37 = $l2 + 39; $t38 = 1; if ($t37 < 0 || $t37 + 1 > $__astroPHP_N) __oob($t37);
$__astroPHP_M[$t37] = chr($t38 & 255);
C302::f302($l0, ($l2 + 20) & 0xFFFFFFFF, 0, ($l2 + 39) & 0xFFFFFFFF);
do {
$t39 = $l2 + 39; if ($t39 < 0 || $t39 + 1 > $__astroPHP_N) __oob($t39);
$t40 = ord($__astroPHP_M[$t39]);
if ($t40) { break 1; }
$t41 = $l0 + 56; if ($t41 < 0 || $t41 + 4 > $__astroPHP_N) __oob($t41);
$t42 = $l0 + 48; if ($t42 < 0 || $t42 + 4 > $__astroPHP_N) __oob($t42);
$t43 = C298::f298($l5, ((unpack('V', $__astroPHP_M, $t41)[1]) - (unpack('V', $__astroPHP_M, $t42)[1])) & 0xFFFFFFFF);
$l5 = $t43;
do {
$t44 = $l0 + 160; if ($t44 < 0 || $t44 + 4 > $__astroPHP_N) __oob($t44);
$l1 = unpack('V', $__astroPHP_M, $t44)[1];
$t45 = $l0 + 152; if ($t45 < 0 || $t45 + 4 > $__astroPHP_N) __oob($t45);
$t46 = ($l1 !== (unpack('V', $__astroPHP_M, $t45)[1]));
if ($t46) { break 1; }
C201::f201($l10);
} while (false);
$t47 = $l0 + 156; if ($t47 < 0 || $t47 + 4 > $__astroPHP_N) __oob($t47);
$t48 = (((unpack('V', $__astroPHP_M, $t47)[1]) + (($l1 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); $t49 = $l5; if ($t48 < 0 || $t48 + 4 > $__astroPHP_N) __oob($t48);
$__astroPHP_M[$t48] = chr($t49 & 255); $__astroPHP_M[$t48 + 1] = chr(($t49 >> 8) & 255); $__astroPHP_M[$t48 + 2] = chr(($t49 >> 16) & 255); $__astroPHP_M[$t48 + 3] = chr(($t49 >> 24) & 255);
$t50 = $l0 + 160; $t51 = ($l1 + 1) & 0xFFFFFFFF; if ($t50 < 0 || $t50 + 4 > $__astroPHP_N) __oob($t50);
$__astroPHP_M[$t50] = chr($t51 & 255); $__astroPHP_M[$t50 + 1] = chr(($t51 >> 8) & 255); $__astroPHP_M[$t50 + 2] = chr(($t51 >> 16) & 255); $__astroPHP_M[$t50 + 3] = chr(($t51 >> 24) & 255);
} while (false);
$t52 = $l0 + 56; if ($t52 < 0 || $t52 + 4 > $__astroPHP_N) __oob($t52);
$l1 = unpack('V', $__astroPHP_M, $t52)[1];
$t53 = $l2 + 40; $t54 = $l1; if ($t53 < 0 || $t53 + 4 > $__astroPHP_N) __oob($t53);
$__astroPHP_M[$t53] = chr($t54 & 255); $__astroPHP_M[$t53 + 1] = chr(($t54 >> 8) & 255); $__astroPHP_M[$t53 + 2] = chr(($t54 >> 16) & 255); $__astroPHP_M[$t53 + 3] = chr(($t54 >> 24) & 255);
do {
$t55 = $l0 + 52; if ($t55 < 0 || $t55 + 4 > $__astroPHP_N) __oob($t55);
$t56 = ($l1 !== (unpack('V', $__astroPHP_M, $t55)[1]));
if ($t56) { break 1; }
$l4 = $l1;
break 7;
} while (false);
$l1 = $l1;
while (true) {
\AstroPHP\Internal\Budget::tick();
do {
do {
$t57 = $l1; if ($t57 < 0 || $t57 + 1 > $__astroPHP_N) __oob($t57);
$l1 = ord($__astroPHP_M[$t57]);
$t58 = $l1 + 1096832; if ($t58 < 0 || $t58 + 1 > $__astroPHP_N) __oob($t58);
$t59 = ord($__astroPHP_M[$t58]);
if ($t59) { break 1; }
$t60 = $l0 + 56; if ($t60 < 0 || $t60 + 4 > $__astroPHP_N) __oob($t60);
$t61 = $l0 + 56; $t62 = ((unpack('V', $__astroPHP_M, $t60)[1]) + 1) & 0xFFFFFFFF; if ($t61 < 0 || $t61 + 4 > $__astroPHP_N) __oob($t61);
$__astroPHP_M[$t61] = chr($t62 & 255); $__astroPHP_M[$t61 + 1] = chr(($t62 >> 8) & 255); $__astroPHP_M[$t61 + 2] = chr(($t62 >> 16) & 255); $__astroPHP_M[$t61 + 3] = chr(($t62 >> 24) & 255);
break 2;
} while (false);
do {
do {
do {
do {
do {
$t63 = ($l1 === 39);
if ($t63) { break 1; }
$t64 = ($l1 === 92);
if ($t64) { break 2; }
$t65 = ($l1 === 239);
if ($t65) { break 3; }
C285::f285($l0);
break 14;
} while (false);
$t66 = $l2 + 40; if ($t66 < 0 || $t66 + 4 > $__astroPHP_N) __oob($t66);
$l5 = unpack('V', $__astroPHP_M, $t66)[1];
$t67 = $l0 + 56; if ($t67 < 0 || $t67 + 4 > $__astroPHP_N) __oob($t67);
$l1 = unpack('V', $__astroPHP_M, $t67)[1];
$t68 = (__s32((($l5 - $l1) & 0xFFFFFFFF)) >= __s32(1));
if ($t68) { break 3; }
do {
$t69 = $l2 + 28; if ($t69 < 0 || $t69 + 4 > $__astroPHP_N) __oob($t69);
$t70 = $l2 + 24; if ($t70 < 0 || $t70 + 4 > $__astroPHP_N) __oob($t70);
$l1 = ($l1 - $l5) & 0xFFFFFFFF;
$t71 = ((((unpack('V', $__astroPHP_M, $t69)[1]) - (unpack('V', $__astroPHP_M, $t70)[1])) & 0xFFFFFFFF) >= $l1);
if ($t71) { break 1; }
C1785::f1785(($l2 + 20) & 0xFFFFFFFF, $l1);
} while (false);
do {
$t72 = ($l1 === 0);
if ($t72) { break 1; }
$t73 = $l2 + 24; if ($t73 < 0 || $t73 + 4 > $__astroPHP_N) __oob($t73);
__copy($__astroPHP_M, unpack('V', $__astroPHP_M, $t73)[1], $l5, $l1);
} while (false);
$t74 = $l0 + 56; if ($t74 < 0 || $t74 + 4 > $__astroPHP_N) __oob($t74);
$t75 = $l0 + 56; $t76 = ((unpack('V', $__astroPHP_M, $t74)[1]) + 1) & 0xFFFFFFFF; if ($t75 < 0 || $t75 + 4 > $__astroPHP_N) __oob($t75);
$__astroPHP_M[$t75] = chr($t76 & 255); $__astroPHP_M[$t75 + 1] = chr(($t76 >> 8) & 255); $__astroPHP_M[$t75 + 2] = chr(($t76 >> 16) & 255); $__astroPHP_M[$t75 + 3] = chr(($t76 >> 24) & 255);
$t77 = $l2 + 24; if ($t77 < 0 || $t77 + 4 > $__astroPHP_N) __oob($t77);
$l1 = ((unpack('V', $__astroPHP_M, $t77)[1]) + $l1) & 0xFFFFFFFF;
$t78 = $l2 + 24; $t79 = $l1; if ($t78 < 0 || $t78 + 4 > $__astroPHP_N) __oob($t78);
$__astroPHP_M[$t78] = chr($t79 & 255); $__astroPHP_M[$t78 + 1] = chr(($t79 >> 8) & 255); $__astroPHP_M[$t78 + 2] = chr(($t79 >> 16) & 255); $__astroPHP_M[$t78 + 3] = chr(($t79 >> 24) & 255);
$t80 = $l0 + 64; if ($t80 < 0 || $t80 + 4 > $__astroPHP_N) __oob($t80);
$t81 = $l2 + 20; if ($t81 < 0 || $t81 + 4 > $__astroPHP_N) __oob($t81);
$l5 = unpack('V', $__astroPHP_M, $t81)[1];
C299::f299(($l2 + 8) & 0xFFFFFFFF, $l0, unpack('V', $__astroPHP_M, $t80)[1], $l5, ($l1 - $l5) & 0xFFFFFFFF);
$t82 = (($l0 + 74) & 0xFFFFFFFF); $t83 = 1; if ($t82 < 0 || $t82 + 1 > $__astroPHP_N) __oob($t82);
$__astroPHP_M[$t82] = chr($t83 & 255);
$l0 = 160;
break 14;
} while (false);
$t84 = $l2 + 40; if ($t84 < 0 || $t84 + 4 > $__astroPHP_N) __oob($t84);
$l5 = unpack('V', $__astroPHP_M, $t84)[1];
$t85 = $l0 + 56; if ($t85 < 0 || $t85 + 4 > $__astroPHP_N) __oob($t85);
$l1 = unpack('V', $__astroPHP_M, $t85)[1];
$t86 = (__s32((($l5 - $l1) & 0xFFFFFFFF)) >= __s32(1));
if ($t86) { break 3; }
do {
$t87 = $l2 + 28; if ($t87 < 0 || $t87 + 4 > $__astroPHP_N) __oob($t87);
$t88 = $l2 + 24; if ($t88 < 0 || $t88 + 4 > $__astroPHP_N) __oob($t88);
$l1 = ($l1 - $l5) & 0xFFFFFFFF;
$t89 = ((((unpack('V', $__astroPHP_M, $t87)[1]) - (unpack('V', $__astroPHP_M, $t88)[1])) & 0xFFFFFFFF) >= $l1);
if ($t89) { break 1; }
C1785::f1785(($l2 + 20) & 0xFFFFFFFF, $l1);
} while (false);
do {
$t90 = ($l1 === 0);
if ($t90) { break 1; }
$t91 = $l2 + 24; if ($t91 < 0 || $t91 + 4 > $__astroPHP_N) __oob($t91);
__copy($__astroPHP_M, unpack('V', $__astroPHP_M, $t91)[1], $l5, $l1);
} while (false);
$t92 = $l2 + 24; if ($t92 < 0 || $t92 + 4 > $__astroPHP_N) __oob($t92);
$t93 = $l2 + 24; $t94 = ((unpack('V', $__astroPHP_M, $t92)[1]) + $l1) & 0xFFFFFFFF; if ($t93 < 0 || $t93 + 4 > $__astroPHP_N) __oob($t93);
$__astroPHP_M[$t93] = chr($t94 & 255); $__astroPHP_M[$t93 + 1] = chr(($t94 >> 8) & 255); $__astroPHP_M[$t93 + 2] = chr(($t94 >> 16) & 255); $__astroPHP_M[$t93 + 3] = chr(($t94 >> 24) & 255);
$t95 = $l0 + 56; if ($t95 < 0 || $t95 + 4 > $__astroPHP_N) __oob($t95);
$l4 = unpack('V', $__astroPHP_M, $t95)[1];
$t96 = $l0 + 48; if ($t96 < 0 || $t96 + 4 > $__astroPHP_N) __oob($t96);
$l5 = ($l4 - (unpack('V', $__astroPHP_M, $t96)[1])) & 0xFFFFFFFF;
$l1 = $l4;
$t97 = $l0 + 52; if ($t97 < 0 || $t97 + 4 > $__astroPHP_N) __oob($t97);
$t98 = ($l4 !== (unpack('V', $__astroPHP_M, $t97)[1]));
if ($t98) { continue 6; }
break 10;
} while (false);
$t99 = $l2 + 48; $t100 = $l7; if ($t99 < 0 || $t99 + 4 > $__astroPHP_N) __oob($t99);
$__astroPHP_M[$t99] = chr($t100 & 255); $__astroPHP_M[$t99 + 1] = chr(($t100 >> 8) & 255); $__astroPHP_M[$t99 + 2] = chr(($t100 >> 16) & 255); $__astroPHP_M[$t99 + 3] = chr(($t100 >> 24) & 255);
$t101 = $l2 + 44; $t102 = $l3; if ($t101 < 0 || $t101 + 4 > $__astroPHP_N) __oob($t101);
$__astroPHP_M[$t101] = chr($t102 & 255); $__astroPHP_M[$t101 + 1] = chr(($t102 >> 8) & 255); $__astroPHP_M[$t101 + 2] = chr(($t102 >> 16) & 255); $__astroPHP_M[$t101 + 3] = chr(($t102 >> 24) & 255);
$t103 = $l2 + 56; $t104 = ($l2 + 20) & 0xFFFFFFFF; if ($t103 < 0 || $t103 + 4 > $__astroPHP_N) __oob($t103);
$__astroPHP_M[$t103] = chr($t104 & 255); $__astroPHP_M[$t103 + 1] = chr(($t104 >> 8) & 255); $__astroPHP_M[$t103 + 2] = chr(($t104 >> 16) & 255); $__astroPHP_M[$t103 + 3] = chr(($t104 >> 24) & 255);
$t105 = $l2 + 52; $t106 = ($l2 + 40) & 0xFFFFFFFF; if ($t105 < 0 || $t105 + 4 > $__astroPHP_N) __oob($t105);
$__astroPHP_M[$t105] = chr($t106 & 255); $__astroPHP_M[$t105 + 1] = chr(($t106 >> 8) & 255); $__astroPHP_M[$t105 + 2] = chr(($t106 >> 16) & 255); $__astroPHP_M[$t105 + 3] = chr(($t106 >> 24) & 255);
C284::f284(($l2 + 44) & 0xFFFFFFFF);
break 3;
} while (false);
C1867::f1867(1081444, 40, 1081484);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C1867::f1867(1081444, 40, 1081484);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t107 = $l0 + 56; if ($t107 < 0 || $t107 + 4 > $__astroPHP_N) __oob($t107);
$l5 = unpack('V', $__astroPHP_M, $t107)[1];
$l1 = $l5;
$l4 = $l5;
$t108 = $l0 + 52; if ($t108 < 0 || $t108 + 4 > $__astroPHP_N) __oob($t108);
$t109 = ($l5 === (unpack('V', $__astroPHP_M, $t108)[1]));
if ($t109) { break 7; }
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C1787::f1787();
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C1904::f1904(1079900, 30, ($l2 + 63) & 0xFFFFFFFF, 1080008, 1079932);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C1867::f1867(1081444, 40, 1081484);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C1902::f1902(1079868);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t110 = $l0 + 64; if ($t110 < 0 || $t110 + 4 > $__astroPHP_N) __oob($t110);
$t111 = $l0 + 48; if ($t111 < 0 || $t111 + 4 > $__astroPHP_N) __oob($t111);
$t112 = C300::f300(unpack('V', $__astroPHP_M, $t110)[1], ($l4 - (unpack('V', $__astroPHP_M, $t111)[1])) & 0xFFFFFFFF);
$l5 = $t112;
do {
$t113 = $l0 + 160; if ($t113 < 0 || $t113 + 4 > $__astroPHP_N) __oob($t113);
$l1 = unpack('V', $__astroPHP_M, $t113)[1];
$t114 = $l0 + 152; if ($t114 < 0 || $t114 + 4 > $__astroPHP_N) __oob($t114);
$t115 = ($l1 !== (unpack('V', $__astroPHP_M, $t114)[1]));
if ($t115) { break 1; }
C201::f201($l10);
} while (false);
$t116 = $l0 + 156; if ($t116 < 0 || $t116 + 4 > $__astroPHP_N) __oob($t116);
$t117 = (((unpack('V', $__astroPHP_M, $t116)[1]) + (($l1 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); $t118 = $l5; if ($t117 < 0 || $t117 + 4 > $__astroPHP_N) __oob($t117);
$__astroPHP_M[$t117] = chr($t118 & 255); $__astroPHP_M[$t117 + 1] = chr(($t118 >> 8) & 255); $__astroPHP_M[$t117 + 2] = chr(($t118 >> 16) & 255); $__astroPHP_M[$t117 + 3] = chr(($t118 >> 24) & 255);
$t119 = $l0 + 160; $t120 = ($l1 + 1) & 0xFFFFFFFF; if ($t119 < 0 || $t119 + 4 > $__astroPHP_N) __oob($t119);
$__astroPHP_M[$t119] = chr($t120 & 255); $__astroPHP_M[$t119 + 1] = chr(($t120 >> 8) & 255); $__astroPHP_M[$t119 + 2] = chr(($t120 >> 16) & 255); $__astroPHP_M[$t119 + 3] = chr(($t120 >> 24) & 255);
} while (false);
$l0 = 1;
} while (false);
$__astroPHP_G0 = ($l2 + 64) & 0xFFFFFFFF;
return $l0;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
