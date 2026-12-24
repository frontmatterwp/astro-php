<?php
namespace AstroPHP\Internal\Generated;
final class C1653 {
public static function f1653($l0, $l1) {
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
$l2 = ($__astroPHP_G0 - 64) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
$t0 = $l1 + 24; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l3 = unpack('V', $__astroPHP_M, $t0)[1];
do {
do {
do {
do {
do {
do {
do {
$t1 = $l1 + 20; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$l4 = unpack('V', $__astroPHP_M, $t1)[1];
$t2 = $l1 + 8; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$l5 = unpack('V', $__astroPHP_M, $t2)[1];
$t3 = ($l4 >= $l5);
if ($t3) { break 1; }
$t4 = $l1 + 4; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$l6 = ((unpack('V', $__astroPHP_M, $t4)[1]) + (($l4 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t5 = $l6 + 8; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$t6 = ((unpack('V', $__astroPHP_M, $t5)[1]) !== 94);
if ($t6) { break 1; }
$t7 = $l6 + 4; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$t8 = $l1 + 24; $t9 = unpack('V', $__astroPHP_M, $t7)[1]; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$__astroPHP_M[$t8] = chr($t9 & 255); $__astroPHP_M[$t8 + 1] = chr(($t9 >> 8) & 255); $__astroPHP_M[$t8 + 2] = chr(($t9 >> 16) & 255); $__astroPHP_M[$t8 + 3] = chr(($t9 >> 24) & 255);
$l5 = ($l4 + 1) & 0xFFFFFFFF;
$l4 = 0;
break 2;
} while (false);
do {
$t10 = $l1 + 20; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$l4 = unpack('V', $__astroPHP_M, $t10)[1];
$t11 = ($l4 >= $l5);
if ($t11) { break 1; }
$t12 = $l1 + 4; if ($t12 < 0 || $t12 + 4 > $__astroPHP_N) __oob($t12);
$l6 = ((unpack('V', $__astroPHP_M, $t12)[1]) + (($l4 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t13 = $l6 + 8; if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
$t14 = ((unpack('V', $__astroPHP_M, $t13)[1]) !== 36);
if ($t14) { break 1; }
$t15 = $l6 + 4; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$t16 = $l1 + 24; $t17 = unpack('V', $__astroPHP_M, $t15)[1]; if ($t16 < 0 || $t16 + 4 > $__astroPHP_N) __oob($t16);
$__astroPHP_M[$t16] = chr($t17 & 255); $__astroPHP_M[$t16 + 1] = chr(($t17 >> 8) & 255); $__astroPHP_M[$t16 + 2] = chr(($t17 >> 16) & 255); $__astroPHP_M[$t16 + 3] = chr(($t17 >> 24) & 255);
$l5 = ($l4 + 1) & 0xFFFFFFFF;
$l4 = 1;
break 2;
} while (false);
do {
$t18 = $l1 + 20; if ($t18 < 0 || $t18 + 4 > $__astroPHP_N) __oob($t18);
$l4 = unpack('V', $__astroPHP_M, $t18)[1];
$t19 = ($l4 >= $l5);
if ($t19) { break 1; }
$t20 = $l1 + 4; if ($t20 < 0 || $t20 + 4 > $__astroPHP_N) __oob($t20);
$l6 = unpack('V', $__astroPHP_M, $t20)[1];
$t21 = (($l6 + (($l4 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 8; if ($t21 < 0 || $t21 + 4 > $__astroPHP_N) __oob($t21);
$t22 = ((unpack('V', $__astroPHP_M, $t21)[1]) !== 92);
if ($t22) { break 1; }
$l7 = ($l4 + 1) & 0xFFFFFFFF;
$t23 = ($l7 >= $l5);
if ($t23) { break 1; }
$l6 = ($l6 + (($l7 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t24 = $l6 + 8; if ($t24 < 0 || $t24 + 4 > $__astroPHP_N) __oob($t24);
$t25 = ((unpack('V', $__astroPHP_M, $t24)[1]) !== 98);
if ($t25) { break 1; }
$t26 = $l1 + 20; $t27 = $l7; if ($t26 < 0 || $t26 + 4 > $__astroPHP_N) __oob($t26);
$__astroPHP_M[$t26] = chr($t27 & 255); $__astroPHP_M[$t26 + 1] = chr(($t27 >> 8) & 255); $__astroPHP_M[$t26 + 2] = chr(($t27 >> 16) & 255); $__astroPHP_M[$t26 + 3] = chr(($t27 >> 24) & 255);
$t28 = $l6 + 4; if ($t28 < 0 || $t28 + 4 > $__astroPHP_N) __oob($t28);
$t29 = $l1 + 24; $t30 = unpack('V', $__astroPHP_M, $t28)[1]; if ($t29 < 0 || $t29 + 4 > $__astroPHP_N) __oob($t29);
$__astroPHP_M[$t29] = chr($t30 & 255); $__astroPHP_M[$t29 + 1] = chr(($t30 >> 8) & 255); $__astroPHP_M[$t29 + 2] = chr(($t30 >> 16) & 255); $__astroPHP_M[$t29 + 3] = chr(($t30 >> 24) & 255);
$l5 = ($l4 + 2) & 0xFFFFFFFF;
$l4 = 2;
break 2;
} while (false);
$t31 = $l1 + 20; if ($t31 < 0 || $t31 + 4 > $__astroPHP_N) __oob($t31);
$l4 = unpack('V', $__astroPHP_M, $t31)[1];
$t32 = ($l4 >= $l5);
if ($t32) { break 2; }
$t33 = $l1 + 4; if ($t33 < 0 || $t33 + 4 > $__astroPHP_N) __oob($t33);
$l6 = unpack('V', $__astroPHP_M, $t33)[1];
$t34 = (($l6 + (($l4 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 8; if ($t34 < 0 || $t34 + 4 > $__astroPHP_N) __oob($t34);
$t35 = ((unpack('V', $__astroPHP_M, $t34)[1]) !== 92);
if ($t35) { break 2; }
$l7 = ($l4 + 1) & 0xFFFFFFFF;
$t36 = ($l7 >= $l5);
if ($t36) { break 2; }
$l6 = ($l6 + (($l7 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t37 = $l6 + 8; if ($t37 < 0 || $t37 + 4 > $__astroPHP_N) __oob($t37);
$t38 = ((unpack('V', $__astroPHP_M, $t37)[1]) !== 66);
if ($t38) { break 2; }
$t39 = $l1 + 20; $t40 = $l7; if ($t39 < 0 || $t39 + 4 > $__astroPHP_N) __oob($t39);
$__astroPHP_M[$t39] = chr($t40 & 255); $__astroPHP_M[$t39 + 1] = chr(($t40 >> 8) & 255); $__astroPHP_M[$t39 + 2] = chr(($t40 >> 16) & 255); $__astroPHP_M[$t39 + 3] = chr(($t40 >> 24) & 255);
$t41 = $l6 + 4; if ($t41 < 0 || $t41 + 4 > $__astroPHP_N) __oob($t41);
$t42 = $l1 + 24; $t43 = unpack('V', $__astroPHP_M, $t41)[1]; if ($t42 < 0 || $t42 + 4 > $__astroPHP_N) __oob($t42);
$__astroPHP_M[$t42] = chr($t43 & 255); $__astroPHP_M[$t42 + 1] = chr(($t43 >> 8) & 255); $__astroPHP_M[$t42 + 2] = chr(($t43 >> 16) & 255); $__astroPHP_M[$t42 + 3] = chr(($t43 >> 24) & 255);
$l5 = ($l4 + 2) & 0xFFFFFFFF;
$l4 = 3;
} while (false);
$l6 = $l4;
$t44 = $l1 + 20; $t45 = $l5; if ($t44 < 0 || $t44 + 4 > $__astroPHP_N) __oob($t44);
$__astroPHP_M[$t44] = chr($t45 & 255); $__astroPHP_M[$t44 + 1] = chr(($t45 >> 8) & 255); $__astroPHP_M[$t44 + 2] = chr(($t45 >> 16) & 255); $__astroPHP_M[$t44 + 3] = chr(($t45 >> 24) & 255);
$t46 = $l1 + 24; if ($t46 < 0 || $t46 + 4 > $__astroPHP_N) __oob($t46);
$l7 = unpack('V', $__astroPHP_M, $t46)[1];
$t47 = $l1 + 56; if ($t47 < 0 || $t47 + 4 > $__astroPHP_N) __oob($t47);
$l5 = unpack('V', $__astroPHP_M, $t47)[1];
$t48 = $l1 + 52; if ($t48 < 0 || $t48 + 4 > $__astroPHP_N) __oob($t48);
$l8 = unpack('V', $__astroPHP_M, $t48)[1];
$t49 = $l8 + 8; if ($t49 < 0 || $t49 + 4 > $__astroPHP_N) __oob($t49);
$l4 = unpack('V', $__astroPHP_M, $t49)[1];
$t50 = $l4 + 16; if ($t50 < 0 || $t50 + 4 > $__astroPHP_N) __oob($t50);
$l9 = unpack('V', $__astroPHP_M, $t50)[1];
$t51 = ($l9 >= 12);
if ($t51) { break 2; }
$l1 = 0;
break 3;
} while (false);
do {
do {
do {
do {
$t52 = $l1 + 20; if ($t52 < 0 || $t52 + 4 > $__astroPHP_N) __oob($t52);
$l4 = unpack('V', $__astroPHP_M, $t52)[1];
$t53 = ($l4 >= $l5);
if ($t53) { break 1; }
$t54 = $l1 + 4; if ($t54 < 0 || $t54 + 4 > $__astroPHP_N) __oob($t54);
$l6 = unpack('V', $__astroPHP_M, $t54)[1];
$t55 = (($l6 + (($l4 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 8; if ($t55 < 0 || $t55 + 4 > $__astroPHP_N) __oob($t55);
$t56 = ((unpack('V', $__astroPHP_M, $t55)[1]) !== 40);
if ($t56) { break 1; }
$l7 = ($l4 + 1) & 0xFFFFFFFF;
$t57 = ($l7 >= $l5);
if ($t57) { break 1; }
$l7 = ($l6 + (($l7 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t58 = $l7 + 8; if ($t58 < 0 || $t58 + 4 > $__astroPHP_N) __oob($t58);
$t59 = ((unpack('V', $__astroPHP_M, $t58)[1]) !== 63);
if ($t59) { break 1; }
$l9 = ($l4 + 2) & 0xFFFFFFFF;
$l8 = (int)(($l9 >= $l5));
$t60 = $l8;
if ($t60) { break 1; }
$t61 = (($l6 + (($l9 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 8; if ($t61 < 0 || $t61 + 4 > $__astroPHP_N) __oob($t61);
$t62 = ((unpack('V', $__astroPHP_M, $t61)[1]) !== 61);
if ($t62) { break 1; }
$t63 = $l1 + 20; $t64 = $l9; if ($t63 < 0 || $t63 + 4 > $__astroPHP_N) __oob($t63);
$__astroPHP_M[$t63] = chr($t64 & 255); $__astroPHP_M[$t63 + 1] = chr(($t64 >> 8) & 255); $__astroPHP_M[$t63 + 2] = chr(($t64 >> 16) & 255); $__astroPHP_M[$t63 + 3] = chr(($t64 >> 24) & 255);
$t65 = $l7 + 4; if ($t65 < 0 || $t65 + 4 > $__astroPHP_N) __oob($t65);
$t66 = $l1 + 24; $t67 = unpack('V', $__astroPHP_M, $t65)[1]; if ($t66 < 0 || $t66 + 4 > $__astroPHP_N) __oob($t66);
$__astroPHP_M[$t66] = chr($t67 & 255); $__astroPHP_M[$t66 + 1] = chr(($t67 >> 8) & 255); $__astroPHP_M[$t66 + 2] = chr(($t67 >> 16) & 255); $__astroPHP_M[$t66 + 3] = chr(($t67 >> 24) & 255);
$t68 = ($l8 === 0);
if ($t68) { break 2; }
$l5 = 0;
break 4;
} while (false);
do {
$t69 = $l1 + 20; if ($t69 < 0 || $t69 + 4 > $__astroPHP_N) __oob($t69);
$l4 = unpack('V', $__astroPHP_M, $t69)[1];
$t70 = ($l4 >= $l5);
if ($t70) { break 1; }
$t71 = $l1 + 4; if ($t71 < 0 || $t71 + 4 > $__astroPHP_N) __oob($t71);
$l6 = unpack('V', $__astroPHP_M, $t71)[1];
$t72 = (($l6 + (($l4 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 8; if ($t72 < 0 || $t72 + 4 > $__astroPHP_N) __oob($t72);
$t73 = ((unpack('V', $__astroPHP_M, $t72)[1]) !== 40);
if ($t73) { break 1; }
$l7 = ($l4 + 1) & 0xFFFFFFFF;
$t74 = ($l7 >= $l5);
if ($t74) { break 1; }
$l7 = ($l6 + (($l7 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t75 = $l7 + 8; if ($t75 < 0 || $t75 + 4 > $__astroPHP_N) __oob($t75);
$t76 = ((unpack('V', $__astroPHP_M, $t75)[1]) !== 63);
if ($t76) { break 1; }
$l9 = ($l4 + 2) & 0xFFFFFFFF;
$l5 = (int)(($l9 >= $l5));
$t77 = $l5;
if ($t77) { break 1; }
$t78 = (($l6 + (($l9 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 8; if ($t78 < 0 || $t78 + 4 > $__astroPHP_N) __oob($t78);
$t79 = ((unpack('V', $__astroPHP_M, $t78)[1]) !== 33);
if ($t79) { break 1; }
$t80 = $l1 + 20; $t81 = $l9; if ($t80 < 0 || $t80 + 4 > $__astroPHP_N) __oob($t80);
$__astroPHP_M[$t80] = chr($t81 & 255); $__astroPHP_M[$t80 + 1] = chr(($t81 >> 8) & 255); $__astroPHP_M[$t80 + 2] = chr(($t81 >> 16) & 255); $__astroPHP_M[$t80 + 3] = chr(($t81 >> 24) & 255);
$t82 = $l7 + 4; if ($t82 < 0 || $t82 + 4 > $__astroPHP_N) __oob($t82);
$t83 = $l1 + 24; $t84 = unpack('V', $__astroPHP_M, $t82)[1]; if ($t83 < 0 || $t83 + 4 > $__astroPHP_N) __oob($t83);
$__astroPHP_M[$t83] = chr($t84 & 255); $__astroPHP_M[$t83 + 1] = chr(($t84 >> 8) & 255); $__astroPHP_M[$t83 + 2] = chr(($t84 >> 16) & 255); $__astroPHP_M[$t83 + 3] = chr(($t84 >> 24) & 255);
do {
$t85 = ($l5 === 0);
if ($t85) { break 1; }
$l5 = 1;
break 5;
} while (false);
$l5 = ($l6 + (($l9 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l4 = $l4;
$l6 = 1;
break 3;
} while (false);
do {
$t86 = C1654::f1654($l1, 61);
$t87 = ($t86 === 0);
if ($t87) { break 1; }
$l5 = 2;
break 4;
} while (false);
do {
$t88 = C1654::f1654($l1, 33);
$t89 = ($t88 === 0);
if ($t89) { break 1; }
$l5 = 3;
break 4;
} while (false);
$t90 = $l0; $t91 = 255; if ($t90 < 0 || $t90 + 1 > $__astroPHP_N) __oob($t90);
$__astroPHP_M[$t90] = chr($t91 & 255);
break 7;
} while (false);
$l5 = ($l6 + (($l9 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l4 = $l4;
$l6 = 0;
} while (false);
$t92 = $l5 + 4; if ($t92 < 0 || $t92 + 4 > $__astroPHP_N) __oob($t92);
$l5 = unpack('V', $__astroPHP_M, $t92)[1];
$t93 = $l1 + 20; $t94 = ($l4 + 3) & 0xFFFFFFFF; if ($t93 < 0 || $t93 + 4 > $__astroPHP_N) __oob($t93);
$__astroPHP_M[$t93] = chr($t94 & 255); $__astroPHP_M[$t93 + 1] = chr(($t94 >> 8) & 255); $__astroPHP_M[$t93 + 2] = chr(($t94 >> 16) & 255); $__astroPHP_M[$t93 + 3] = chr(($t94 >> 24) & 255);
$t95 = $l1 + 24; $t96 = $l5; if ($t95 < 0 || $t95 + 4 > $__astroPHP_N) __oob($t95);
$__astroPHP_M[$t95] = chr($t96 & 255); $__astroPHP_M[$t95 + 1] = chr(($t96 >> 8) & 255); $__astroPHP_M[$t95 + 2] = chr(($t96 >> 16) & 255); $__astroPHP_M[$t95 + 3] = chr(($t96 >> 24) & 255);
$l5 = $l6;
} while (false);
$l6 = $l5;
C1655::f1655(($l2 + 24) & 0xFFFFFFFF, $l1);
do {
do {
$t97 = $l2 + 32; if ($t97 < 0 || $t97 + 4 > $__astroPHP_N) __oob($t97);
$l4 = unpack('V', $__astroPHP_M, $t97)[1];
$t98 = $l4;
if ($t98) { break 1; }
$l4 = 0;
break 2;
} while (false);
$t99 = $l2 + 36; if ($t99 < 0 || $t99 + 8 > $__astroPHP_N) __oob($t99);
$t100 = $l2 + 8; $t101 = unpack('P', $__astroPHP_M, $t99)[1]; if ($t100 < 0 || $t100 + 8 > $__astroPHP_N) __oob($t100);
__st64($__astroPHP_M, $t100, $t101);
$t102 = $l2 + 44; if ($t102 < 0 || $t102 + 4 > $__astroPHP_N) __oob($t102);
$t103 = $l2 + 16; $t104 = unpack('V', $__astroPHP_M, $t102)[1]; if ($t103 < 0 || $t103 + 4 > $__astroPHP_N) __oob($t103);
$__astroPHP_M[$t103] = chr($t104 & 255); $__astroPHP_M[$t103 + 1] = chr(($t104 >> 8) & 255); $__astroPHP_M[$t103 + 2] = chr(($t104 >> 16) & 255); $__astroPHP_M[$t103 + 3] = chr(($t104 >> 24) & 255);
$t105 = $l2 + 28; if ($t105 < 0 || $t105 + 4 > $__astroPHP_N) __oob($t105);
$l5 = unpack('V', $__astroPHP_M, $t105)[1];
$l4 = $l4;
} while (false);
$l7 = $l5;
$t106 = $l2 + 24; if ($t106 < 0 || $t106 + 4 > $__astroPHP_N) __oob($t106);
$l5 = unpack('V', $__astroPHP_M, $t106)[1];
do {
$l9 = $l4;
$t107 = $l9;
if ($t107) { break 1; }
$t108 = $l0; $t109 = 254; if ($t108 < 0 || $t108 + 1 > $__astroPHP_N) __oob($t108);
$__astroPHP_M[$t108] = chr($t109 & 255);
$t110 = $l0 + 4; $t111 = $l5; if ($t110 < 0 || $t110 + 4 > $__astroPHP_N) __oob($t110);
$__astroPHP_M[$t110] = chr($t111 & 255); $__astroPHP_M[$t110 + 1] = chr(($t111 >> 8) & 255); $__astroPHP_M[$t110 + 2] = chr(($t111 >> 16) & 255); $__astroPHP_M[$t110 + 3] = chr(($t111 >> 24) & 255);
break 5;
} while (false);
$t112 = $l2 + 16; if ($t112 < 0 || $t112 + 4 > $__astroPHP_N) __oob($t112);
$t113 = $l2 + 56; $t114 = unpack('V', $__astroPHP_M, $t112)[1]; if ($t113 < 0 || $t113 + 4 > $__astroPHP_N) __oob($t113);
$__astroPHP_M[$t113] = chr($t114 & 255); $__astroPHP_M[$t113 + 1] = chr(($t114 >> 8) & 255); $__astroPHP_M[$t113 + 2] = chr(($t114 >> 16) & 255); $__astroPHP_M[$t113 + 3] = chr(($t114 >> 24) & 255);
$t115 = $l2 + 8; if ($t115 < 0 || $t115 + 8 > $__astroPHP_N) __oob($t115);
$t116 = $l2 + 48; $t117 = unpack('P', $__astroPHP_M, $t115)[1]; if ($t116 < 0 || $t116 + 8 > $__astroPHP_N) __oob($t116);
__st64($__astroPHP_M, $t116, $t117);
do {
do {
do {
$t118 = $l1 + 20; if ($t118 < 0 || $t118 + 4 > $__astroPHP_N) __oob($t118);
$l4 = unpack('V', $__astroPHP_M, $t118)[1];
$t119 = $l1 + 8; if ($t119 < 0 || $t119 + 4 > $__astroPHP_N) __oob($t119);
$t120 = ($l4 >= (unpack('V', $__astroPHP_M, $t119)[1]));
if ($t120) { break 1; }
$t121 = $l1 + 4; if ($t121 < 0 || $t121 + 4 > $__astroPHP_N) __oob($t121);
$l8 = ((unpack('V', $__astroPHP_M, $t121)[1]) + (($l4 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t122 = $l8 + 8; if ($t122 < 0 || $t122 + 4 > $__astroPHP_N) __oob($t122);
$t123 = ((unpack('V', $__astroPHP_M, $t122)[1]) !== 41);
if ($t123) { break 1; }
$t124 = $l8 + 4; if ($t124 < 0 || $t124 + 4 > $__astroPHP_N) __oob($t124);
$l10 = unpack('V', $__astroPHP_M, $t124)[1];
$t125 = $l1 + 24; $t126 = $l10; if ($t125 < 0 || $t125 + 4 > $__astroPHP_N) __oob($t125);
$__astroPHP_M[$t125] = chr($t126 & 255); $__astroPHP_M[$t125 + 1] = chr(($t126 >> 8) & 255); $__astroPHP_M[$t125 + 2] = chr(($t126 >> 16) & 255); $__astroPHP_M[$t125 + 3] = chr(($t126 >> 24) & 255);
$t127 = $l1 + 20; $t128 = ($l4 + 1) & 0xFFFFFFFF; if ($t127 < 0 || $t127 + 4 > $__astroPHP_N) __oob($t127);
$__astroPHP_M[$t127] = chr($t128 & 255); $__astroPHP_M[$t127 + 1] = chr(($t128 >> 8) & 255); $__astroPHP_M[$t127 + 2] = chr(($t128 >> 16) & 255); $__astroPHP_M[$t127 + 3] = chr(($t128 >> 24) & 255);
$t129 = $l1 + 56; if ($t129 < 0 || $t129 + 4 > $__astroPHP_N) __oob($t129);
$l4 = unpack('V', $__astroPHP_M, $t129)[1];
$t130 = $l1 + 52; if ($t130 < 0 || $t130 + 4 > $__astroPHP_N) __oob($t130);
$l11 = unpack('V', $__astroPHP_M, $t130)[1];
$t131 = $l11 + 8; if ($t131 < 0 || $t131 + 4 > $__astroPHP_N) __oob($t131);
$l8 = unpack('V', $__astroPHP_M, $t131)[1];
$t132 = $l8 + 16; if ($t132 < 0 || $t132 + 4 > $__astroPHP_N) __oob($t132);
$l12 = unpack('V', $__astroPHP_M, $t132)[1];
$t133 = ($l12 >= 36);
if ($t133) { break 2; }
$l1 = 0;
break 3;
} while (false);
$t134 = $l1 + 56; if ($t134 < 0 || $t134 + 4 > $__astroPHP_N) __oob($t134);
$l5 = unpack('V', $__astroPHP_M, $t134)[1];
$t135 = $l1 + 24; if ($t135 < 0 || $t135 + 4 > $__astroPHP_N) __oob($t135);
$t136 = C1656::f1656(($l5 + $l3) & 0xFFFFFFFF, ($l5 + (unpack('V', $__astroPHP_M, $t135)[1])) & 0xFFFFFFFF, 1116928, 20);
$l1 = $t136;
$t137 = $l0; $t138 = 254; if ($t137 < 0 || $t137 + 1 > $__astroPHP_N) __oob($t137);
$__astroPHP_M[$t137] = chr($t138 & 255);
$t139 = $l0 + 4; $t140 = $l1; if ($t139 < 0 || $t139 + 4 > $__astroPHP_N) __oob($t139);
$__astroPHP_M[$t139] = chr($t140 & 255); $__astroPHP_M[$t139 + 1] = chr(($t140 >> 8) & 255); $__astroPHP_M[$t139 + 2] = chr(($t140 >> 16) & 255); $__astroPHP_M[$t139 + 3] = chr(($t140 >> 24) & 255);
break 6;
} while (false);
$l1 = 0;
$l12 = (($l12 + 4294967260) & 0xFFFFFFFF) & 4294967292;
$t141 = $l8; if ($t141 < 0 || $t141 + 4 > $__astroPHP_N) __oob($t141);
$t142 = ($l12 < (unpack('V', $__astroPHP_M, $t141)[1]));
if ($t142) { break 1; }
$t143 = $l8 + 16; $t144 = $l12; if ($t143 < 0 || $t143 + 4 > $__astroPHP_N) __oob($t143);
$__astroPHP_M[$t143] = chr($t144 & 255); $__astroPHP_M[$t143 + 1] = chr(($t144 >> 8) & 255); $__astroPHP_M[$t143 + 2] = chr(($t144 >> 16) & 255); $__astroPHP_M[$t143 + 3] = chr(($t144 >> 24) & 255);
$l1 = $l12;
} while (false);
$l8 = $l1;
$l1 = $l8;
do {
$t145 = $l8;
if ($t145) { break 1; }
$t146 = C1786::f1786($l11, 4, 36);
$l1 = $t146;
} while (false);
$l1 = $l1;
$t147 = ($l1 === 0);
if ($t147) { break 3; }
$t148 = $l2 + 56; if ($t148 < 0 || $t148 + 4 > $__astroPHP_N) __oob($t148);
$t149 = $l2 + 32; $t150 = unpack('V', $__astroPHP_M, $t148)[1]; if ($t149 < 0 || $t149 + 4 > $__astroPHP_N) __oob($t149);
$__astroPHP_M[$t149] = chr($t150 & 255); $__astroPHP_M[$t149 + 1] = chr(($t150 >> 8) & 255); $__astroPHP_M[$t149 + 2] = chr(($t150 >> 16) & 255); $__astroPHP_M[$t149 + 3] = chr(($t150 >> 24) & 255);
$t151 = $l2 + 48; if ($t151 < 0 || $t151 + 8 > $__astroPHP_N) __oob($t151);
$t152 = $l2 + 24; $t153 = unpack('P', $__astroPHP_M, $t151)[1]; if ($t152 < 0 || $t152 + 8 > $__astroPHP_N) __oob($t152);
__st64($__astroPHP_M, $t152, $t153);
$t154 = $l1; $t155 = ($l4 + $l3) & 0xFFFFFFFF; if ($t154 < 0 || $t154 + 4 > $__astroPHP_N) __oob($t154);
$__astroPHP_M[$t154] = chr($t155 & 255); $__astroPHP_M[$t154 + 1] = chr(($t155 >> 8) & 255); $__astroPHP_M[$t154 + 2] = chr(($t155 >> 16) & 255); $__astroPHP_M[$t154 + 3] = chr(($t155 >> 24) & 255);
$t156 = $l1 + 4; $t157 = ($l4 + $l10) & 0xFFFFFFFF; if ($t156 < 0 || $t156 + 4 > $__astroPHP_N) __oob($t156);
$__astroPHP_M[$t156] = chr($t157 & 255); $__astroPHP_M[$t156 + 1] = chr(($t157 >> 8) & 255); $__astroPHP_M[$t156 + 2] = chr(($t157 >> 16) & 255); $__astroPHP_M[$t156 + 3] = chr(($t157 >> 24) & 255);
$t158 = $l1 + 8; $t159 = $l5; if ($t158 < 0 || $t158 + 4 > $__astroPHP_N) __oob($t158);
$__astroPHP_M[$t158] = chr($t159 & 255); $__astroPHP_M[$t158 + 1] = chr(($t159 >> 8) & 255); $__astroPHP_M[$t158 + 2] = chr(($t159 >> 16) & 255); $__astroPHP_M[$t158 + 3] = chr(($t159 >> 24) & 255);
$t160 = $l1 + 16; $t161 = $l9; if ($t160 < 0 || $t160 + 4 > $__astroPHP_N) __oob($t160);
$__astroPHP_M[$t160] = chr($t161 & 255); $__astroPHP_M[$t160 + 1] = chr(($t161 >> 8) & 255); $__astroPHP_M[$t160 + 2] = chr(($t161 >> 16) & 255); $__astroPHP_M[$t160 + 3] = chr(($t161 >> 24) & 255);
$t162 = $l1 + 12; $t163 = $l7; if ($t162 < 0 || $t162 + 4 > $__astroPHP_N) __oob($t162);
$__astroPHP_M[$t162] = chr($t163 & 255); $__astroPHP_M[$t162 + 1] = chr(($t163 >> 8) & 255); $__astroPHP_M[$t162 + 2] = chr(($t163 >> 16) & 255); $__astroPHP_M[$t162 + 3] = chr(($t163 >> 24) & 255);
$t164 = $l1 + 32; $t165 = $l6; if ($t164 < 0 || $t164 + 1 > $__astroPHP_N) __oob($t164);
$__astroPHP_M[$t164] = chr($t165 & 255);
$t166 = $l2 + 24; if ($t166 < 0 || $t166 + 8 > $__astroPHP_N) __oob($t166);
$t167 = $l1 + 20; $t168 = unpack('P', $__astroPHP_M, $t166)[1]; if ($t167 < 0 || $t167 + 8 > $__astroPHP_N) __oob($t167);
__st64($__astroPHP_M, $t167, $t168);
$t169 = $l2 + 32; if ($t169 < 0 || $t169 + 4 > $__astroPHP_N) __oob($t169);
$t170 = $l1 + 28; $t171 = unpack('V', $__astroPHP_M, $t169)[1]; if ($t170 < 0 || $t170 + 4 > $__astroPHP_N) __oob($t170);
$__astroPHP_M[$t170] = chr($t171 & 255); $__astroPHP_M[$t170 + 1] = chr(($t171 >> 8) & 255); $__astroPHP_M[$t170 + 2] = chr(($t171 >> 16) & 255); $__astroPHP_M[$t170 + 3] = chr(($t171 >> 24) & 255);
$t172 = $l0 + 4; $t173 = $l1; if ($t172 < 0 || $t172 + 4 > $__astroPHP_N) __oob($t172);
$__astroPHP_M[$t172] = chr($t173 & 255); $__astroPHP_M[$t172 + 1] = chr(($t173 >> 8) & 255); $__astroPHP_M[$t172 + 2] = chr(($t173 >> 16) & 255); $__astroPHP_M[$t172 + 3] = chr(($t173 >> 24) & 255);
$t174 = $l0; $t175 = 1; if ($t174 < 0 || $t174 + 1 > $__astroPHP_N) __oob($t174);
$__astroPHP_M[$t174] = chr($t175 & 255);
break 4;
} while (false);
$l1 = 0;
$l9 = (($l9 + 4294967284) & 0xFFFFFFFF) & 4294967292;
$t176 = $l4; if ($t176 < 0 || $t176 + 4 > $__astroPHP_N) __oob($t176);
$t177 = ($l9 < (unpack('V', $__astroPHP_M, $t176)[1]));
if ($t177) { break 1; }
$t178 = $l4 + 16; $t179 = $l9; if ($t178 < 0 || $t178 + 4 > $__astroPHP_N) __oob($t178);
$__astroPHP_M[$t178] = chr($t179 & 255); $__astroPHP_M[$t178 + 1] = chr(($t179 >> 8) & 255); $__astroPHP_M[$t178 + 2] = chr(($t179 >> 16) & 255); $__astroPHP_M[$t178 + 3] = chr(($t179 >> 24) & 255);
$l1 = $l9;
} while (false);
$l4 = $l1;
$l1 = $l4;
do {
$t180 = $l4;
if ($t180) { break 1; }
$t181 = C1786::f1786($l8, 4, 12);
$l1 = $t181;
} while (false);
$l1 = $l1;
$t182 = ($l1 === 0);
if ($t182) { break 1; }
$t183 = $l1 + 8; $t184 = $l6; if ($t183 < 0 || $t183 + 1 > $__astroPHP_N) __oob($t183);
$__astroPHP_M[$t183] = chr($t184 & 255);
$t185 = $l1 + 4; $t186 = ($l5 + $l7) & 0xFFFFFFFF; if ($t185 < 0 || $t185 + 4 > $__astroPHP_N) __oob($t185);
$__astroPHP_M[$t185] = chr($t186 & 255); $__astroPHP_M[$t185 + 1] = chr(($t186 >> 8) & 255); $__astroPHP_M[$t185 + 2] = chr(($t186 >> 16) & 255); $__astroPHP_M[$t185 + 3] = chr(($t186 >> 24) & 255);
$t187 = $l1; $t188 = ($l5 + $l3) & 0xFFFFFFFF; if ($t187 < 0 || $t187 + 4 > $__astroPHP_N) __oob($t187);
$__astroPHP_M[$t187] = chr($t188 & 255); $__astroPHP_M[$t187 + 1] = chr(($t188 >> 8) & 255); $__astroPHP_M[$t187 + 2] = chr(($t188 >> 16) & 255); $__astroPHP_M[$t187 + 3] = chr(($t188 >> 24) & 255);
$t189 = $l0 + 4; $t190 = $l1; if ($t189 < 0 || $t189 + 4 > $__astroPHP_N) __oob($t189);
$__astroPHP_M[$t189] = chr($t190 & 255); $__astroPHP_M[$t189 + 1] = chr(($t190 >> 8) & 255); $__astroPHP_M[$t189 + 2] = chr(($t190 >> 16) & 255); $__astroPHP_M[$t189 + 3] = chr(($t190 >> 24) & 255);
$t191 = $l0; $t192 = 0; if ($t191 < 0 || $t191 + 1 > $__astroPHP_N) __oob($t191);
$__astroPHP_M[$t191] = chr($t192 & 255);
break 2;
} while (false);
C1787::f1787();
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__astroPHP_G0 = ($l2 + 64) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
