<?php
namespace AstroPHP\Internal\Generated;
final class C1657 {
public static function f1657($l0, $l1) {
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
$l2 = ($__astroPHP_G0 - 80) & 0xFFFFFFFF;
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
$t0 = $l1 + 20; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l3 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = $l1 + 8; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$l4 = unpack('V', $__astroPHP_M, $t1)[1];
$t2 = ($l3 >= $l4);
if ($t2) { break 1; }
$t3 = $l1 + 4; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$l5 = ((unpack('V', $__astroPHP_M, $t3)[1]) + (($l3 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t4 = $l5 + 8; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$t5 = ((unpack('V', $__astroPHP_M, $t4)[1]) !== 45);
if ($t5) { break 1; }
$t6 = $l1 + 24; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$l6 = unpack('V', $__astroPHP_M, $t6)[1];
$t7 = $l5 + 4; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$l5 = unpack('V', $__astroPHP_M, $t7)[1];
$t8 = $l1 + 24; $t9 = $l5; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$__astroPHP_M[$t8] = chr($t9 & 255); $__astroPHP_M[$t8 + 1] = chr(($t9 >> 8) & 255); $__astroPHP_M[$t8 + 2] = chr(($t9 >> 16) & 255); $__astroPHP_M[$t8 + 3] = chr(($t9 >> 24) & 255);
$t10 = $l1 + 20; $t11 = ($l3 + 1) & 0xFFFFFFFF; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$__astroPHP_M[$t10] = chr($t11 & 255); $__astroPHP_M[$t10 + 1] = chr(($t11 >> 8) & 255); $__astroPHP_M[$t10 + 2] = chr(($t11 >> 16) & 255); $__astroPHP_M[$t10 + 3] = chr(($t11 >> 24) & 255);
$t12 = $l1 + 56; if ($t12 < 0 || $t12 + 4 > $__astroPHP_N) __oob($t12);
$l4 = unpack('V', $__astroPHP_M, $t12)[1];
$t13 = $l1 + 52; if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
$l7 = unpack('V', $__astroPHP_M, $t13)[1];
$t14 = $l7 + 8; if ($t14 < 0 || $t14 + 4 > $__astroPHP_N) __oob($t14);
$l3 = unpack('V', $__astroPHP_M, $t14)[1];
$t15 = $l3 + 16; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$l8 = unpack('V', $__astroPHP_M, $t15)[1];
$t16 = ($l8 >= 16);
if ($t16) { break 2; }
$l1 = 0;
break 3;
} while (false);
$t17 = $l1 + 20; if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
$l3 = unpack('V', $__astroPHP_M, $t17)[1];
$t18 = ($l3 >= $l4);
if ($t18) { break 3; }
$t19 = $l1 + 24; if ($t19 < 0 || $t19 + 4 > $__astroPHP_N) __oob($t19);
$l8 = unpack('V', $__astroPHP_M, $t19)[1];
do {
$t20 = $l1 + 4; if ($t20 < 0 || $t20 + 4 > $__astroPHP_N) __oob($t20);
$l7 = unpack('V', $__astroPHP_M, $t20)[1];
$l6 = ($l7 + (($l3 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t21 = $l6 + 8; if ($t21 < 0 || $t21 + 4 > $__astroPHP_N) __oob($t21);
$l5 = unpack('V', $__astroPHP_M, $t21)[1];
$t22 = ((($l5 + 4294967204) & 0xFFFFFFFF) < 2);
if ($t22) { break 1; }
$t23 = ($l5 === 45);
if ($t23) { break 1; }
$t24 = $l6 + 4; if ($t24 < 0 || $t24 + 4 > $__astroPHP_N) __oob($t24);
$l7 = unpack('V', $__astroPHP_M, $t24)[1];
$t25 = $l1 + 24; $t26 = $l7; if ($t25 < 0 || $t25 + 4 > $__astroPHP_N) __oob($t25);
$__astroPHP_M[$t25] = chr($t26 & 255); $__astroPHP_M[$t25 + 1] = chr(($t26 >> 8) & 255); $__astroPHP_M[$t25 + 2] = chr(($t26 >> 16) & 255); $__astroPHP_M[$t25 + 3] = chr(($t26 >> 24) & 255);
$t27 = $l1 + 20; $t28 = ($l3 + 1) & 0xFFFFFFFF; if ($t27 < 0 || $t27 + 4 > $__astroPHP_N) __oob($t27);
$__astroPHP_M[$t27] = chr($t28 & 255); $__astroPHP_M[$t27 + 1] = chr(($t28 >> 8) & 255); $__astroPHP_M[$t27 + 2] = chr(($t28 >> 16) & 255); $__astroPHP_M[$t27 + 3] = chr(($t28 >> 24) & 255);
$t29 = $l1 + 56; if ($t29 < 0 || $t29 + 4 > $__astroPHP_N) __oob($t29);
$l4 = unpack('V', $__astroPHP_M, $t29)[1];
$t30 = $l6 + 12; if ($t30 < 0 || $t30 + 1 > $__astroPHP_N) __oob($t30);
$l6 = ord($__astroPHP_M[$t30]);
do {
do {
$t31 = $l1 + 52; if ($t31 < 0 || $t31 + 4 > $__astroPHP_N) __oob($t31);
$l9 = unpack('V', $__astroPHP_M, $t31)[1];
$t32 = $l9 + 8; if ($t32 < 0 || $t32 + 4 > $__astroPHP_N) __oob($t32);
$l3 = unpack('V', $__astroPHP_M, $t32)[1];
$t33 = $l3 + 16; if ($t33 < 0 || $t33 + 4 > $__astroPHP_N) __oob($t33);
$l10 = unpack('V', $__astroPHP_M, $t33)[1];
$t34 = ($l10 >= 16);
if ($t34) { break 1; }
$l1 = 0;
break 2;
} while (false);
$l1 = 0;
$l10 = (($l10 + 4294967280) & 0xFFFFFFFF) & 4294967292;
$t35 = $l3; if ($t35 < 0 || $t35 + 4 > $__astroPHP_N) __oob($t35);
$t36 = ($l10 < (unpack('V', $__astroPHP_M, $t35)[1]));
if ($t36) { break 1; }
$t37 = $l3 + 16; $t38 = $l10; if ($t37 < 0 || $t37 + 4 > $__astroPHP_N) __oob($t37);
$__astroPHP_M[$t37] = chr($t38 & 255); $__astroPHP_M[$t37 + 1] = chr(($t38 >> 8) & 255); $__astroPHP_M[$t37 + 2] = chr(($t38 >> 16) & 255); $__astroPHP_M[$t37 + 3] = chr(($t38 >> 24) & 255);
$l1 = $l10;
} while (false);
$l3 = $l1;
$l1 = $l3;
do {
$t39 = $l3;
if ($t39) { break 1; }
$t40 = C1786::f1786($l9, 4, 16);
$l1 = $t40;
} while (false);
$l1 = $l1;
$t41 = ($l1 === 0);
if ($t41) { break 9; }
$t42 = $l1 + 12; $t43 = 67848 >> ((($l6 << (3 & 31)) & 0xFFFFFFFF) & 31); if ($t42 < 0 || $t42 + 1 > $__astroPHP_N) __oob($t42);
$__astroPHP_M[$t42] = chr($t43 & 255);
$t44 = $l1 + 8; $t45 = $l5; if ($t44 < 0 || $t44 + 4 > $__astroPHP_N) __oob($t44);
$__astroPHP_M[$t44] = chr($t45 & 255); $__astroPHP_M[$t44 + 1] = chr(($t45 >> 8) & 255); $__astroPHP_M[$t44 + 2] = chr(($t45 >> 16) & 255); $__astroPHP_M[$t44 + 3] = chr(($t45 >> 24) & 255);
$t46 = $l1 + 4; $t47 = ($l4 + $l7) & 0xFFFFFFFF; if ($t46 < 0 || $t46 + 4 > $__astroPHP_N) __oob($t46);
$__astroPHP_M[$t46] = chr($t47 & 255); $__astroPHP_M[$t46 + 1] = chr(($t47 >> 8) & 255); $__astroPHP_M[$t46 + 2] = chr(($t47 >> 16) & 255); $__astroPHP_M[$t46 + 3] = chr(($t47 >> 24) & 255);
$t48 = $l1; $t49 = ($l4 + $l8) & 0xFFFFFFFF; if ($t48 < 0 || $t48 + 4 > $__astroPHP_N) __oob($t48);
$__astroPHP_M[$t48] = chr($t49 & 255); $__astroPHP_M[$t48 + 1] = chr(($t49 >> 8) & 255); $__astroPHP_M[$t48 + 2] = chr(($t49 >> 16) & 255); $__astroPHP_M[$t48 + 3] = chr(($t49 >> 24) & 255);
$t50 = $l0 + 4; $t51 = $l1; if ($t50 < 0 || $t50 + 4 > $__astroPHP_N) __oob($t50);
$__astroPHP_M[$t50] = chr($t51 & 255); $__astroPHP_M[$t50 + 1] = chr(($t51 >> 8) & 255); $__astroPHP_M[$t50 + 2] = chr(($t51 >> 16) & 255); $__astroPHP_M[$t50 + 3] = chr(($t51 >> 24) & 255);
$t52 = $l0; $t53 = 3; if ($t52 < 0 || $t52 + 1 > $__astroPHP_N) __oob($t52);
$__astroPHP_M[$t52] = chr($t53 & 255);
break 8;
} while (false);
$t54 = ($l5 !== 92);
if ($t54) { break 3; }
$t55 = $l6 + 4; if ($t55 < 0 || $t55 + 4 > $__astroPHP_N) __oob($t55);
$l6 = unpack('V', $__astroPHP_M, $t55)[1];
$t56 = $l1 + 24; $t57 = $l6; if ($t56 < 0 || $t56 + 4 > $__astroPHP_N) __oob($t56);
$__astroPHP_M[$t56] = chr($t57 & 255); $__astroPHP_M[$t56 + 1] = chr(($t57 >> 8) & 255); $__astroPHP_M[$t56 + 2] = chr(($t57 >> 16) & 255); $__astroPHP_M[$t56 + 3] = chr(($t57 >> 24) & 255);
$l5 = ($l3 + 1) & 0xFFFFFFFF;
$t58 = $l1 + 20; $t59 = $l5; if ($t58 < 0 || $t58 + 4 > $__astroPHP_N) __oob($t58);
$__astroPHP_M[$t58] = chr($t59 & 255); $__astroPHP_M[$t58 + 1] = chr(($t59 >> 8) & 255); $__astroPHP_M[$t58 + 2] = chr(($t59 >> 16) & 255); $__astroPHP_M[$t58 + 3] = chr(($t59 >> 24) & 255);
do {
do {
$t60 = ($l5 >= $l4);
if ($t60) { break 1; }
$l9 = ($l7 + (($l5 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t61 = $l9 + 8; if ($t61 < 0 || $t61 + 4 > $__astroPHP_N) __oob($t61);
$l10 = unpack('V', $__astroPHP_M, $t61)[1];
$t62 = ($l10 === 99);
if ($t62) { break 2; }
$t63 = ($l10 !== 98);
if ($t63) { break 1; }
$t64 = $l9 + 4; if ($t64 < 0 || $t64 + 4 > $__astroPHP_N) __oob($t64);
$l6 = unpack('V', $__astroPHP_M, $t64)[1];
$t65 = $l1 + 24; $t66 = $l6; if ($t65 < 0 || $t65 + 4 > $__astroPHP_N) __oob($t65);
$__astroPHP_M[$t65] = chr($t66 & 255); $__astroPHP_M[$t65 + 1] = chr(($t66 >> 8) & 255); $__astroPHP_M[$t65 + 2] = chr(($t66 >> 16) & 255); $__astroPHP_M[$t65 + 3] = chr(($t66 >> 24) & 255);
$t67 = $l1 + 20; $t68 = ($l3 + 2) & 0xFFFFFFFF; if ($t67 < 0 || $t67 + 4 > $__astroPHP_N) __oob($t67);
$__astroPHP_M[$t67] = chr($t68 & 255); $__astroPHP_M[$t67 + 1] = chr(($t68 >> 8) & 255); $__astroPHP_M[$t67 + 2] = chr(($t68 >> 16) & 255); $__astroPHP_M[$t67 + 3] = chr(($t68 >> 24) & 255);
$t69 = $l1 + 56; if ($t69 < 0 || $t69 + 4 > $__astroPHP_N) __oob($t69);
$l4 = unpack('V', $__astroPHP_M, $t69)[1];
do {
do {
$t70 = $l1 + 52; if ($t70 < 0 || $t70 + 4 > $__astroPHP_N) __oob($t70);
$l10 = unpack('V', $__astroPHP_M, $t70)[1];
$t71 = $l10 + 8; if ($t71 < 0 || $t71 + 4 > $__astroPHP_N) __oob($t71);
$l5 = unpack('V', $__astroPHP_M, $t71)[1];
$t72 = $l5 + 16; if ($t72 < 0 || $t72 + 4 > $__astroPHP_N) __oob($t72);
$l7 = unpack('V', $__astroPHP_M, $t72)[1];
$t73 = ($l7 >= 16);
if ($t73) { break 1; }
$l3 = 0;
break 2;
} while (false);
$l3 = 0;
$l7 = (($l7 + 4294967280) & 0xFFFFFFFF) & 4294967292;
$t74 = $l5; if ($t74 < 0 || $t74 + 4 > $__astroPHP_N) __oob($t74);
$t75 = ($l7 < (unpack('V', $__astroPHP_M, $t74)[1]));
if ($t75) { break 1; }
$t76 = $l5 + 16; $t77 = $l7; if ($t76 < 0 || $t76 + 4 > $__astroPHP_N) __oob($t76);
$__astroPHP_M[$t76] = chr($t77 & 255); $__astroPHP_M[$t76 + 1] = chr(($t77 >> 8) & 255); $__astroPHP_M[$t76 + 2] = chr(($t77 >> 16) & 255); $__astroPHP_M[$t76 + 3] = chr(($t77 >> 24) & 255);
$l3 = $l7;
} while (false);
$l5 = $l3;
$l3 = $l5;
do {
$t78 = $l5;
if ($t78) { break 1; }
$t79 = C1786::f1786($l10, 4, 16);
$l3 = $t79;
} while (false);
$l3 = $l3;
$t80 = ($l3 === 0);
if ($t80) { break 10; }
$t81 = $l3 + 12; $t82 = 7; if ($t81 < 0 || $t81 + 1 > $__astroPHP_N) __oob($t81);
$__astroPHP_M[$t81] = chr($t82 & 255);
$t83 = $l3 + 8; $t84 = 8; if ($t83 < 0 || $t83 + 4 > $__astroPHP_N) __oob($t83);
$__astroPHP_M[$t83] = chr($t84 & 255); $__astroPHP_M[$t83 + 1] = chr(($t84 >> 8) & 255); $__astroPHP_M[$t83 + 2] = chr(($t84 >> 16) & 255); $__astroPHP_M[$t83 + 3] = chr(($t84 >> 24) & 255);
$t85 = $l3 + 4; $t86 = ($l4 + $l6) & 0xFFFFFFFF; if ($t85 < 0 || $t85 + 4 > $__astroPHP_N) __oob($t85);
$__astroPHP_M[$t85] = chr($t86 & 255); $__astroPHP_M[$t85 + 1] = chr(($t86 >> 8) & 255); $__astroPHP_M[$t85 + 2] = chr(($t86 >> 16) & 255); $__astroPHP_M[$t85 + 3] = chr(($t86 >> 24) & 255);
$t87 = $l3; $t88 = ($l4 + $l8) & 0xFFFFFFFF; if ($t87 < 0 || $t87 + 4 > $__astroPHP_N) __oob($t87);
$__astroPHP_M[$t87] = chr($t88 & 255); $__astroPHP_M[$t87 + 1] = chr(($t88 >> 8) & 255); $__astroPHP_M[$t87 + 2] = chr(($t88 >> 16) & 255); $__astroPHP_M[$t87 + 3] = chr(($t88 >> 24) & 255);
$l4 = 3;
$l3 = $l3;
break 8;
} while (false);
$t89 = $l1 + 48; if ($t89 < 0 || $t89 + 1 > $__astroPHP_N) __oob($t89);
$t90 = ord($__astroPHP_M[$t89]);
if ($t90) { break 5; }
$t91 = ($l5 >= $l4);
if ($t91) { break 6; }
$l10 = ($l7 + (($l5 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t92 = $l10 + 8; if ($t92 < 0 || $t92 + 4 > $__astroPHP_N) __oob($t92);
$t93 = ((unpack('V', $__astroPHP_M, $t92)[1]) !== 99);
if ($t93) { break 6; }
$t94 = $l10 + 4; if ($t94 < 0 || $t94 + 4 > $__astroPHP_N) __oob($t94);
$t95 = $l1 + 24; $t96 = unpack('V', $__astroPHP_M, $t94)[1]; if ($t95 < 0 || $t95 + 4 > $__astroPHP_N) __oob($t95);
$__astroPHP_M[$t95] = chr($t96 & 255); $__astroPHP_M[$t95 + 1] = chr(($t96 >> 8) & 255); $__astroPHP_M[$t95 + 2] = chr(($t96 >> 16) & 255); $__astroPHP_M[$t95 + 3] = chr(($t96 >> 24) & 255);
$l10 = ($l3 + 2) & 0xFFFFFFFF;
$t97 = $l1 + 20; $t98 = $l10; if ($t97 < 0 || $t97 + 4 > $__astroPHP_N) __oob($t97);
$__astroPHP_M[$t97] = chr($t98 & 255); $__astroPHP_M[$t97 + 1] = chr(($t98 >> 8) & 255); $__astroPHP_M[$t97 + 2] = chr(($t98 >> 16) & 255); $__astroPHP_M[$t97 + 3] = chr(($t98 >> 24) & 255);
do {
$t99 = ($l10 >= $l4);
if ($t99) { break 1; }
do {
$l7 = ($l7 + (($l10 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t100 = $l7 + 8; if ($t100 < 0 || $t100 + 4 > $__astroPHP_N) __oob($t100);
$l4 = unpack('V', $__astroPHP_M, $t100)[1];
$t101 = ($l4 === 45);
if ($t101) { break 1; }
$t102 = ((((int)((((($l4 ^ 55296) + 4294965248) & 0xFFFFFFFF) < 1112064))) & ((int)(((($l4 + 4294967248) & 0xFFFFFFFF) < 10)))) === 0);
if ($t102) { break 2; }
} while (false);
$t103 = $l7 + 4; if ($t103 < 0 || $t103 + 4 > $__astroPHP_N) __oob($t103);
$l7 = unpack('V', $__astroPHP_M, $t103)[1];
$t104 = $l1 + 24; $t105 = $l7; if ($t104 < 0 || $t104 + 4 > $__astroPHP_N) __oob($t104);
$__astroPHP_M[$t104] = chr($t105 & 255); $__astroPHP_M[$t104 + 1] = chr(($t105 >> 8) & 255); $__astroPHP_M[$t104 + 2] = chr(($t105 >> 16) & 255); $__astroPHP_M[$t104 + 3] = chr(($t105 >> 24) & 255);
$t106 = $l1 + 20; $t107 = ($l3 + 3) & 0xFFFFFFFF; if ($t106 < 0 || $t106 + 4 > $__astroPHP_N) __oob($t106);
$__astroPHP_M[$t106] = chr($t107 & 255); $__astroPHP_M[$t106 + 1] = chr(($t107 >> 8) & 255); $__astroPHP_M[$t106 + 2] = chr(($t107 >> 16) & 255); $__astroPHP_M[$t106 + 3] = chr(($t107 >> 24) & 255);
$t108 = $l1 + 56; if ($t108 < 0 || $t108 + 4 > $__astroPHP_N) __oob($t108);
$l5 = unpack('V', $__astroPHP_M, $t108)[1];
do {
do {
$t109 = $l1 + 52; if ($t109 < 0 || $t109 + 4 > $__astroPHP_N) __oob($t109);
$l9 = unpack('V', $__astroPHP_M, $t109)[1];
$t110 = $l9 + 8; if ($t110 < 0 || $t110 + 4 > $__astroPHP_N) __oob($t110);
$l6 = unpack('V', $__astroPHP_M, $t110)[1];
$t111 = $l6 + 16; if ($t111 < 0 || $t111 + 4 > $__astroPHP_N) __oob($t111);
$l10 = unpack('V', $__astroPHP_M, $t111)[1];
$t112 = ($l10 >= 16);
if ($t112) { break 1; }
$l3 = 0;
break 2;
} while (false);
$l3 = 0;
$l10 = (($l10 + 4294967280) & 0xFFFFFFFF) & 4294967292;
$t113 = $l6; if ($t113 < 0 || $t113 + 4 > $__astroPHP_N) __oob($t113);
$t114 = ($l10 < (unpack('V', $__astroPHP_M, $t113)[1]));
if ($t114) { break 1; }
$t115 = $l6 + 16; $t116 = $l10; if ($t115 < 0 || $t115 + 4 > $__astroPHP_N) __oob($t115);
$__astroPHP_M[$t115] = chr($t116 & 255); $__astroPHP_M[$t115 + 1] = chr(($t116 >> 8) & 255); $__astroPHP_M[$t115 + 2] = chr(($t116 >> 16) & 255); $__astroPHP_M[$t115 + 3] = chr(($t116 >> 24) & 255);
$l3 = $l10;
} while (false);
$l6 = $l3;
$l3 = $l6;
do {
$t117 = $l6;
if ($t117) { break 1; }
$t118 = C1786::f1786($l9, 4, 16);
$l3 = $t118;
} while (false);
$l3 = $l3;
$t119 = ($l3 === 0);
if ($t119) { break 10; }
$t120 = $l3 + 12; $t121 = 0; if ($t120 < 0 || $t120 + 1 > $__astroPHP_N) __oob($t120);
$__astroPHP_M[$t120] = chr($t121 & 255);
$t122 = $l3 + 8; $t123 = $l4; if ($t122 < 0 || $t122 + 4 > $__astroPHP_N) __oob($t122);
$__astroPHP_M[$t122] = chr($t123 & 255); $__astroPHP_M[$t122 + 1] = chr(($t123 >> 8) & 255); $__astroPHP_M[$t122 + 2] = chr(($t123 >> 16) & 255); $__astroPHP_M[$t122 + 3] = chr(($t123 >> 24) & 255);
$t124 = $l3 + 4; $t125 = ($l5 + $l7) & 0xFFFFFFFF; if ($t124 < 0 || $t124 + 4 > $__astroPHP_N) __oob($t124);
$__astroPHP_M[$t124] = chr($t125 & 255); $__astroPHP_M[$t124 + 1] = chr(($t125 >> 8) & 255); $__astroPHP_M[$t124 + 2] = chr(($t125 >> 16) & 255); $__astroPHP_M[$t124 + 3] = chr(($t125 >> 24) & 255);
$t126 = $l3; $t127 = ($l5 + $l8) & 0xFFFFFFFF; if ($t126 < 0 || $t126 + 4 > $__astroPHP_N) __oob($t126);
$__astroPHP_M[$t126] = chr($t127 & 255); $__astroPHP_M[$t126 + 1] = chr(($t127 >> 8) & 255); $__astroPHP_M[$t126 + 2] = chr(($t127 >> 16) & 255); $__astroPHP_M[$t126 + 3] = chr(($t127 >> 24) & 255);
$l4 = 3;
$l3 = $l3;
break 8;
} while (false);
$t128 = $l1 + 24; $t129 = $l6; if ($t128 < 0 || $t128 + 4 > $__astroPHP_N) __oob($t128);
$__astroPHP_M[$t128] = chr($t129 & 255); $__astroPHP_M[$t128 + 1] = chr(($t129 >> 8) & 255); $__astroPHP_M[$t128 + 2] = chr(($t129 >> 16) & 255); $__astroPHP_M[$t128 + 3] = chr(($t129 >> 24) & 255);
$t130 = $l1 + 20; $t131 = $l5; if ($t130 < 0 || $t130 + 4 > $__astroPHP_N) __oob($t130);
$__astroPHP_M[$t130] = chr($t131 & 255); $__astroPHP_M[$t130 + 1] = chr(($t131 >> 8) & 255); $__astroPHP_M[$t130 + 2] = chr(($t131 >> 16) & 255); $__astroPHP_M[$t130 + 3] = chr(($t131 >> 24) & 255);
break 6;
} while (false);
$t132 = $l1 + 56; if ($t132 < 0 || $t132 + 4 > $__astroPHP_N) __oob($t132);
$l4 = unpack('V', $__astroPHP_M, $t132)[1];
do {
do {
$t133 = $l1 + 52; if ($t133 < 0 || $t133 + 4 > $__astroPHP_N) __oob($t133);
$l7 = unpack('V', $__astroPHP_M, $t133)[1];
$t134 = $l7 + 8; if ($t134 < 0 || $t134 + 4 > $__astroPHP_N) __oob($t134);
$l3 = unpack('V', $__astroPHP_M, $t134)[1];
$t135 = $l3 + 16; if ($t135 < 0 || $t135 + 4 > $__astroPHP_N) __oob($t135);
$l5 = unpack('V', $__astroPHP_M, $t135)[1];
$t136 = ($l5 >= 16);
if ($t136) { break 1; }
$l1 = 0;
break 2;
} while (false);
$l1 = 0;
$l5 = (($l5 + 4294967280) & 0xFFFFFFFF) & 4294967292;
$t137 = $l3; if ($t137 < 0 || $t137 + 4 > $__astroPHP_N) __oob($t137);
$t138 = ($l5 < (unpack('V', $__astroPHP_M, $t137)[1]));
if ($t138) { break 1; }
$t139 = $l3 + 16; $t140 = $l5; if ($t139 < 0 || $t139 + 4 > $__astroPHP_N) __oob($t139);
$__astroPHP_M[$t139] = chr($t140 & 255); $__astroPHP_M[$t139 + 1] = chr(($t140 >> 8) & 255); $__astroPHP_M[$t139 + 2] = chr(($t140 >> 16) & 255); $__astroPHP_M[$t139 + 3] = chr(($t140 >> 24) & 255);
$l1 = $l5;
} while (false);
$l3 = $l1;
$l1 = $l3;
do {
$t141 = $l3;
if ($t141) { break 1; }
$t142 = C1786::f1786($l7, 4, 16);
$l1 = $t142;
} while (false);
$l1 = $l1;
$t143 = ($l1 === 0);
if ($t143) { break 8; }
$t144 = $l1 + 12; $t145 = 8; if ($t144 < 0 || $t144 + 1 > $__astroPHP_N) __oob($t144);
$__astroPHP_M[$t144] = chr($t145 & 255);
$t146 = $l1 + 8; $t147 = 92; if ($t146 < 0 || $t146 + 4 > $__astroPHP_N) __oob($t146);
$__astroPHP_M[$t146] = chr($t147 & 255); $__astroPHP_M[$t146 + 1] = chr(($t147 >> 8) & 255); $__astroPHP_M[$t146 + 2] = chr(($t147 >> 16) & 255); $__astroPHP_M[$t146 + 3] = chr(($t147 >> 24) & 255);
$t148 = $l1 + 4; $t149 = ($l4 + $l6) & 0xFFFFFFFF; if ($t148 < 0 || $t148 + 4 > $__astroPHP_N) __oob($t148);
$__astroPHP_M[$t148] = chr($t149 & 255); $__astroPHP_M[$t148 + 1] = chr(($t149 >> 8) & 255); $__astroPHP_M[$t148 + 2] = chr(($t149 >> 16) & 255); $__astroPHP_M[$t148 + 3] = chr(($t149 >> 24) & 255);
$t150 = $l1; $t151 = ($l4 + $l8) & 0xFFFFFFFF; if ($t150 < 0 || $t150 + 4 > $__astroPHP_N) __oob($t150);
$__astroPHP_M[$t150] = chr($t151 & 255); $__astroPHP_M[$t150 + 1] = chr(($t151 >> 8) & 255); $__astroPHP_M[$t150 + 2] = chr(($t151 >> 16) & 255); $__astroPHP_M[$t150 + 3] = chr(($t151 >> 24) & 255);
$t152 = $l0 + 4; $t153 = $l1; if ($t152 < 0 || $t152 + 4 > $__astroPHP_N) __oob($t152);
$__astroPHP_M[$t152] = chr($t153 & 255); $__astroPHP_M[$t152 + 1] = chr(($t153 >> 8) & 255); $__astroPHP_M[$t152 + 2] = chr(($t153 >> 16) & 255); $__astroPHP_M[$t152 + 3] = chr(($t153 >> 24) & 255);
$t154 = $l0; $t155 = 3; if ($t154 < 0 || $t154 + 1 > $__astroPHP_N) __oob($t154);
$__astroPHP_M[$t154] = chr($t155 & 255);
break 7;
} while (false);
$l1 = 0;
$l8 = (($l8 + 4294967280) & 0xFFFFFFFF) & 4294967292;
$t156 = $l3; if ($t156 < 0 || $t156 + 4 > $__astroPHP_N) __oob($t156);
$t157 = ($l8 < (unpack('V', $__astroPHP_M, $t156)[1]));
if ($t157) { break 1; }
$t158 = $l3 + 16; $t159 = $l8; if ($t158 < 0 || $t158 + 4 > $__astroPHP_N) __oob($t158);
$__astroPHP_M[$t158] = chr($t159 & 255); $__astroPHP_M[$t158 + 1] = chr(($t159 >> 8) & 255); $__astroPHP_M[$t158 + 2] = chr(($t159 >> 16) & 255); $__astroPHP_M[$t158 + 3] = chr(($t159 >> 24) & 255);
$l1 = $l8;
} while (false);
$l3 = $l1;
$l1 = $l3;
do {
$t160 = $l3;
if ($t160) { break 1; }
$t161 = C1786::f1786($l7, 4, 16);
$l1 = $t161;
} while (false);
$l1 = $l1;
$t162 = ($l1 === 0);
if ($t162) { break 6; }
$t163 = $l1 + 12; $t164 = 8; if ($t163 < 0 || $t163 + 1 > $__astroPHP_N) __oob($t163);
$__astroPHP_M[$t163] = chr($t164 & 255);
$t165 = $l1 + 8; $t166 = 45; if ($t165 < 0 || $t165 + 4 > $__astroPHP_N) __oob($t165);
$__astroPHP_M[$t165] = chr($t166 & 255); $__astroPHP_M[$t165 + 1] = chr(($t166 >> 8) & 255); $__astroPHP_M[$t165 + 2] = chr(($t166 >> 16) & 255); $__astroPHP_M[$t165 + 3] = chr(($t166 >> 24) & 255);
$t167 = $l1 + 4; $t168 = ($l4 + $l5) & 0xFFFFFFFF; if ($t167 < 0 || $t167 + 4 > $__astroPHP_N) __oob($t167);
$__astroPHP_M[$t167] = chr($t168 & 255); $__astroPHP_M[$t167 + 1] = chr(($t168 >> 8) & 255); $__astroPHP_M[$t167 + 2] = chr(($t168 >> 16) & 255); $__astroPHP_M[$t167 + 3] = chr(($t168 >> 24) & 255);
$t169 = $l1; $t170 = ($l4 + $l6) & 0xFFFFFFFF; if ($t169 < 0 || $t169 + 4 > $__astroPHP_N) __oob($t169);
$__astroPHP_M[$t169] = chr($t170 & 255); $__astroPHP_M[$t169 + 1] = chr(($t170 >> 8) & 255); $__astroPHP_M[$t169 + 2] = chr(($t170 >> 16) & 255); $__astroPHP_M[$t169 + 3] = chr(($t170 >> 24) & 255);
$t171 = $l0 + 4; $t172 = $l1; if ($t171 < 0 || $t171 + 4 > $__astroPHP_N) __oob($t171);
$__astroPHP_M[$t171] = chr($t172 & 255); $__astroPHP_M[$t171 + 1] = chr(($t172 >> 8) & 255); $__astroPHP_M[$t171 + 2] = chr(($t172 >> 16) & 255); $__astroPHP_M[$t171 + 3] = chr(($t172 >> 24) & 255);
$t173 = $l0; $t174 = 3; if ($t173 < 0 || $t173 + 1 > $__astroPHP_N) __oob($t173);
$__astroPHP_M[$t173] = chr($t174 & 255);
break 5;
} while (false);
$t175 = $l0 + 4; $t176 = 0; if ($t175 < 0 || $t175 + 4 > $__astroPHP_N) __oob($t175);
$__astroPHP_M[$t175] = chr($t176 & 255); $__astroPHP_M[$t175 + 1] = chr(($t176 >> 8) & 255); $__astroPHP_M[$t175 + 2] = chr(($t176 >> 16) & 255); $__astroPHP_M[$t175 + 3] = chr(($t176 >> 24) & 255);
$t177 = $l0; $t178 = 255; if ($t177 < 0 || $t177 + 1 > $__astroPHP_N) __oob($t177);
$__astroPHP_M[$t177] = chr($t178 & 255);
break 4;
} while (false);
$t179 = ($l5 >= $l4);
if ($t179) { break 1; }
$l4 = ($l7 + (($l5 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t180 = $l4 + 8; if ($t180 < 0 || $t180 + 4 > $__astroPHP_N) __oob($t180);
$t181 = ((unpack('V', $__astroPHP_M, $t180)[1]) !== 45);
if ($t181) { break 1; }
$t182 = $l4 + 4; if ($t182 < 0 || $t182 + 4 > $__astroPHP_N) __oob($t182);
$l6 = unpack('V', $__astroPHP_M, $t182)[1];
$t183 = $l1 + 24; $t184 = $l6; if ($t183 < 0 || $t183 + 4 > $__astroPHP_N) __oob($t183);
$__astroPHP_M[$t183] = chr($t184 & 255); $__astroPHP_M[$t183 + 1] = chr(($t184 >> 8) & 255); $__astroPHP_M[$t183 + 2] = chr(($t184 >> 16) & 255); $__astroPHP_M[$t183 + 3] = chr(($t184 >> 24) & 255);
$t185 = $l1 + 20; $t186 = ($l3 + 2) & 0xFFFFFFFF; if ($t185 < 0 || $t185 + 4 > $__astroPHP_N) __oob($t185);
$__astroPHP_M[$t185] = chr($t186 & 255); $__astroPHP_M[$t185 + 1] = chr(($t186 >> 8) & 255); $__astroPHP_M[$t185 + 2] = chr(($t186 >> 16) & 255); $__astroPHP_M[$t185 + 3] = chr(($t186 >> 24) & 255);
$t187 = $l1 + 56; if ($t187 < 0 || $t187 + 4 > $__astroPHP_N) __oob($t187);
$l4 = unpack('V', $__astroPHP_M, $t187)[1];
do {
do {
$t188 = $l1 + 52; if ($t188 < 0 || $t188 + 4 > $__astroPHP_N) __oob($t188);
$l10 = unpack('V', $__astroPHP_M, $t188)[1];
$t189 = $l10 + 8; if ($t189 < 0 || $t189 + 4 > $__astroPHP_N) __oob($t189);
$l5 = unpack('V', $__astroPHP_M, $t189)[1];
$t190 = $l5 + 16; if ($t190 < 0 || $t190 + 4 > $__astroPHP_N) __oob($t190);
$l7 = unpack('V', $__astroPHP_M, $t190)[1];
$t191 = ($l7 >= 16);
if ($t191) { break 1; }
$l3 = 0;
break 2;
} while (false);
$l3 = 0;
$l7 = (($l7 + 4294967280) & 0xFFFFFFFF) & 4294967292;
$t192 = $l5; if ($t192 < 0 || $t192 + 4 > $__astroPHP_N) __oob($t192);
$t193 = ($l7 < (unpack('V', $__astroPHP_M, $t192)[1]));
if ($t193) { break 1; }
$t194 = $l5 + 16; $t195 = $l7; if ($t194 < 0 || $t194 + 4 > $__astroPHP_N) __oob($t194);
$__astroPHP_M[$t194] = chr($t195 & 255); $__astroPHP_M[$t194 + 1] = chr(($t195 >> 8) & 255); $__astroPHP_M[$t194 + 2] = chr(($t195 >> 16) & 255); $__astroPHP_M[$t194 + 3] = chr(($t195 >> 24) & 255);
$l3 = $l7;
} while (false);
$l5 = $l3;
$l3 = $l5;
do {
$t196 = $l5;
if ($t196) { break 1; }
$t197 = C1786::f1786($l10, 4, 16);
$l3 = $t197;
} while (false);
$l3 = $l3;
$t198 = ($l3 === 0);
if ($t198) { break 4; }
$t199 = $l3 + 12; $t200 = 7; if ($t199 < 0 || $t199 + 1 > $__astroPHP_N) __oob($t199);
$__astroPHP_M[$t199] = chr($t200 & 255);
$t201 = $l3 + 8; $t202 = 45; if ($t201 < 0 || $t201 + 4 > $__astroPHP_N) __oob($t201);
$__astroPHP_M[$t201] = chr($t202 & 255); $__astroPHP_M[$t201 + 1] = chr(($t202 >> 8) & 255); $__astroPHP_M[$t201 + 2] = chr(($t202 >> 16) & 255); $__astroPHP_M[$t201 + 3] = chr(($t202 >> 24) & 255);
$t203 = $l3 + 4; $t204 = ($l4 + $l6) & 0xFFFFFFFF; if ($t203 < 0 || $t203 + 4 > $__astroPHP_N) __oob($t203);
$__astroPHP_M[$t203] = chr($t204 & 255); $__astroPHP_M[$t203 + 1] = chr(($t204 >> 8) & 255); $__astroPHP_M[$t203 + 2] = chr(($t204 >> 16) & 255); $__astroPHP_M[$t203 + 3] = chr(($t204 >> 24) & 255);
$t205 = $l3; $t206 = ($l4 + $l8) & 0xFFFFFFFF; if ($t205 < 0 || $t205 + 4 > $__astroPHP_N) __oob($t205);
$__astroPHP_M[$t205] = chr($t206 & 255); $__astroPHP_M[$t205 + 1] = chr(($t206 >> 8) & 255); $__astroPHP_M[$t205 + 2] = chr(($t206 >> 16) & 255); $__astroPHP_M[$t205 + 3] = chr(($t206 >> 24) & 255);
$l4 = 3;
$l3 = $l3;
break 2;
} while (false);
C1658::f1658(($l2 + 36) & 0xFFFFFFFF, $l1, $l8);
do {
$t207 = $l2 + 44; if ($t207 < 0 || $t207 + 1 > $__astroPHP_N) __oob($t207);
$t208 = ((ord($__astroPHP_M[$t207])) === 255);
if ($t208) { break 1; }
do {
do {
$t209 = $l1 + 52; if ($t209 < 0 || $t209 + 4 > $__astroPHP_N) __oob($t209);
$l6 = unpack('V', $__astroPHP_M, $t209)[1];
$t210 = $l6 + 8; if ($t210 < 0 || $t210 + 4 > $__astroPHP_N) __oob($t210);
$l3 = unpack('V', $__astroPHP_M, $t210)[1];
$t211 = $l3 + 16; if ($t211 < 0 || $t211 + 4 > $__astroPHP_N) __oob($t211);
$l5 = unpack('V', $__astroPHP_M, $t211)[1];
$t212 = ($l5 >= 12);
if ($t212) { break 1; }
$l4 = 0;
break 2;
} while (false);
$l4 = 0;
$l5 = (($l5 + 4294967284) & 0xFFFFFFFF) & 4294967292;
$t213 = $l3; if ($t213 < 0 || $t213 + 4 > $__astroPHP_N) __oob($t213);
$t214 = ($l5 < (unpack('V', $__astroPHP_M, $t213)[1]));
if ($t214) { break 1; }
$t215 = $l3 + 16; $t216 = $l5; if ($t215 < 0 || $t215 + 4 > $__astroPHP_N) __oob($t215);
$__astroPHP_M[$t215] = chr($t216 & 255); $__astroPHP_M[$t215 + 1] = chr(($t216 >> 8) & 255); $__astroPHP_M[$t215 + 2] = chr(($t216 >> 16) & 255); $__astroPHP_M[$t215 + 3] = chr(($t216 >> 24) & 255);
$l4 = $l5;
} while (false);
$l3 = $l4;
$l4 = $l3;
do {
$t217 = $l3;
if ($t217) { break 1; }
$t218 = C1786::f1786($l6, 4, 12);
$l4 = $t218;
} while (false);
$l3 = $l4;
$t219 = ($l3 === 0);
if ($t219) { break 4; }
$t220 = $l2 + 36; if ($t220 < 0 || $t220 + 8 > $__astroPHP_N) __oob($t220);
$l11 = unpack('P', $__astroPHP_M, $t220)[1];
$t221 = $l2 + 44; if ($t221 < 0 || $t221 + 4 > $__astroPHP_N) __oob($t221);
$t222 = $l3 + 8; $t223 = unpack('V', $__astroPHP_M, $t221)[1]; if ($t222 < 0 || $t222 + 4 > $__astroPHP_N) __oob($t222);
$__astroPHP_M[$t222] = chr($t223 & 255); $__astroPHP_M[$t222 + 1] = chr(($t223 >> 8) & 255); $__astroPHP_M[$t222 + 2] = chr(($t223 >> 16) & 255); $__astroPHP_M[$t222 + 3] = chr(($t223 >> 24) & 255);
$t224 = $l3; $t225 = $l11; if ($t224 < 0 || $t224 + 8 > $__astroPHP_N) __oob($t224);
__st64($__astroPHP_M, $t224, $t225);
$l4 = 1;
$l3 = $l3;
break 2;
} while (false);
C1659::f1659(($l2 + 8) & 0xFFFFFFFF, $l1, $l8);
do {
do {
$t226 = $l2 + 33; if ($t226 < 0 || $t226 + 1 > $__astroPHP_N) __oob($t226);
$l4 = ord($__astroPHP_M[$t226]);
$t227 = ($l4 !== 255);
if ($t227) { break 1; }
$l4 = 255;
break 2;
} while (false);
$t228 = $l2 + 25; if ($t228 < 0 || $t228 + 8 > $__astroPHP_N) __oob($t228);
$t229 = $l2 + 61; $t230 = unpack('P', $__astroPHP_M, $t228)[1]; if ($t229 < 0 || $t229 + 8 > $__astroPHP_N) __oob($t229);
__st64($__astroPHP_M, $t229, $t230);
$t231 = $l2 + 20; if ($t231 < 0 || $t231 + 8 > $__astroPHP_N) __oob($t231);
$t232 = $l2 + 56; $t233 = unpack('P', $__astroPHP_M, $t231)[1]; if ($t232 < 0 || $t232 + 8 > $__astroPHP_N) __oob($t232);
__st64($__astroPHP_M, $t232, $t233);
$t234 = $l2 + 12; if ($t234 < 0 || $t234 + 8 > $__astroPHP_N) __oob($t234);
$t235 = $l2 + 48; $t236 = unpack('P', $__astroPHP_M, $t234)[1]; if ($t235 < 0 || $t235 + 8 > $__astroPHP_N) __oob($t235);
__st64($__astroPHP_M, $t235, $t236);
$l4 = $l4;
$t237 = $l2 + 34; if ($t237 < 0 || $t237 + 2 > $__astroPHP_N) __oob($t237);
$l3 = (ord($__astroPHP_M[$t237]) | (ord($__astroPHP_M[$t237 + 1]) << 8));
} while (false);
$l5 = $l3;
do {
$l4 = $l4;
$t238 = ($l4 === 2);
if ($t238) { break 1; }
$t239 = $l2 + 8; if ($t239 < 0 || $t239 + 4 > $__astroPHP_N) __oob($t239);
$l6 = unpack('V', $__astroPHP_M, $t239)[1];
do {
$t240 = ($l4 !== 255);
if ($t240) { break 1; }
$l4 = 254;
$l3 = $l6;
break 3;
} while (false);
do {
do {
$t241 = $l1 + 52; if ($t241 < 0 || $t241 + 4 > $__astroPHP_N) __oob($t241);
$l9 = unpack('V', $__astroPHP_M, $t241)[1];
$t242 = $l9 + 8; if ($t242 < 0 || $t242 + 4 > $__astroPHP_N) __oob($t242);
$l7 = unpack('V', $__astroPHP_M, $t242)[1];
$t243 = $l7 + 16; if ($t243 < 0 || $t243 + 4 > $__astroPHP_N) __oob($t243);
$l10 = unpack('V', $__astroPHP_M, $t243)[1];
$t244 = ($l10 >= 28);
if ($t244) { break 1; }
$l3 = 0;
break 2;
} while (false);
$l3 = 0;
$l10 = (($l10 + 4294967268) & 0xFFFFFFFF) & 4294967292;
$t245 = $l7; if ($t245 < 0 || $t245 + 4 > $__astroPHP_N) __oob($t245);
$t246 = ($l10 < (unpack('V', $__astroPHP_M, $t245)[1]));
if ($t246) { break 1; }
$t247 = $l7 + 16; $t248 = $l10; if ($t247 < 0 || $t247 + 4 > $__astroPHP_N) __oob($t247);
$__astroPHP_M[$t247] = chr($t248 & 255); $__astroPHP_M[$t247 + 1] = chr(($t248 >> 8) & 255); $__astroPHP_M[$t247 + 2] = chr(($t248 >> 16) & 255); $__astroPHP_M[$t247 + 3] = chr(($t248 >> 24) & 255);
$l3 = $l10;
} while (false);
$l7 = $l3;
$l3 = $l7;
do {
$t249 = $l7;
if ($t249) { break 1; }
$t250 = C1786::f1786($l9, 4, 28);
$l3 = $t250;
} while (false);
$l3 = $l3;
$t251 = ($l3 === 0);
if ($t251) { break 4; }
$t252 = $l2 + 61; if ($t252 < 0 || $t252 + 8 > $__astroPHP_N) __oob($t252);
$t253 = $l2 + 21; $t254 = unpack('P', $__astroPHP_M, $t252)[1]; if ($t253 < 0 || $t253 + 8 > $__astroPHP_N) __oob($t253);
__st64($__astroPHP_M, $t253, $t254);
$t255 = $l2 + 56; if ($t255 < 0 || $t255 + 8 > $__astroPHP_N) __oob($t255);
$t256 = $l2 + 16; $t257 = unpack('P', $__astroPHP_M, $t255)[1]; if ($t256 < 0 || $t256 + 8 > $__astroPHP_N) __oob($t256);
__st64($__astroPHP_M, $t256, $t257);
$t258 = $l2 + 48; if ($t258 < 0 || $t258 + 8 > $__astroPHP_N) __oob($t258);
$t259 = $l2 + 8; $t260 = unpack('P', $__astroPHP_M, $t258)[1]; if ($t259 < 0 || $t259 + 8 > $__astroPHP_N) __oob($t259);
__st64($__astroPHP_M, $t259, $t260);
$t261 = $l3; $t262 = $l6; if ($t261 < 0 || $t261 + 4 > $__astroPHP_N) __oob($t261);
$__astroPHP_M[$t261] = chr($t262 & 255); $__astroPHP_M[$t261 + 1] = chr(($t262 >> 8) & 255); $__astroPHP_M[$t261 + 2] = chr(($t262 >> 16) & 255); $__astroPHP_M[$t261 + 3] = chr(($t262 >> 24) & 255);
$t263 = $l3 + 26; $t264 = $l5; if ($t263 < 0 || $t263 + 2 > $__astroPHP_N) __oob($t263);
$__astroPHP_M[$t263] = chr($t264 & 255); $__astroPHP_M[$t263 + 1] = chr(($t264 >> 8) & 255);
$t265 = $l3 + 25; $t266 = $l4; if ($t265 < 0 || $t265 + 1 > $__astroPHP_N) __oob($t265);
$__astroPHP_M[$t265] = chr($t266 & 255);
$t267 = $l2 + 8; if ($t267 < 0 || $t267 + 8 > $__astroPHP_N) __oob($t267);
$t268 = $l3 + 4; $t269 = unpack('P', $__astroPHP_M, $t267)[1]; if ($t268 < 0 || $t268 + 8 > $__astroPHP_N) __oob($t268);
__st64($__astroPHP_M, $t268, $t269);
$t270 = $l2 + 16; if ($t270 < 0 || $t270 + 8 > $__astroPHP_N) __oob($t270);
$t271 = $l3 + 12; $t272 = unpack('P', $__astroPHP_M, $t270)[1]; if ($t271 < 0 || $t271 + 8 > $__astroPHP_N) __oob($t271);
__st64($__astroPHP_M, $t271, $t272);
$t273 = $l2 + 21; if ($t273 < 0 || $t273 + 8 > $__astroPHP_N) __oob($t273);
$t274 = $l3 + 17; $t275 = unpack('P', $__astroPHP_M, $t273)[1]; if ($t274 < 0 || $t274 + 8 > $__astroPHP_N) __oob($t274);
__st64($__astroPHP_M, $t274, $t275);
$l4 = 2;
$l3 = $l3;
break 2;
} while (false);
C1660::f1660(($l2 + 8) & 0xFFFFFFFF, $l1, $l8);
$l4 = 254;
do {
$t276 = $l2 + 20; if ($t276 < 0 || $t276 + 1 > $__astroPHP_N) __oob($t276);
$l3 = ord($__astroPHP_M[$t276]);
$t277 = ($l3 === 254);
if ($t277) { break 1; }
$t278 = $l2 + 21; if ($t278 < 0 || $t278 + 2 > $__astroPHP_N) __oob($t278);
$t279 = $l2 + 76; $t280 = (ord($__astroPHP_M[$t278]) | (ord($__astroPHP_M[$t278 + 1]) << 8)); if ($t279 < 0 || $t279 + 2 > $__astroPHP_N) __oob($t279);
$__astroPHP_M[$t279] = chr($t280 & 255); $__astroPHP_M[$t279 + 1] = chr(($t280 >> 8) & 255);
$t281 = $l2 + 23; if ($t281 < 0 || $t281 + 1 > $__astroPHP_N) __oob($t281);
$t282 = $l2 + 78; $t283 = ord($__astroPHP_M[$t281]); if ($t282 < 0 || $t282 + 1 > $__astroPHP_N) __oob($t282);
$__astroPHP_M[$t282] = chr($t283 & 255);
$t284 = $l2 + 12; if ($t284 < 0 || $t284 + 8 > $__astroPHP_N) __oob($t284);
$l11 = unpack('P', $__astroPHP_M, $t284)[1];
$l4 = $l3;
} while (false);
$l11 = $l11;
$l5 = $l4;
$l4 = $l5;
$t285 = $l2 + 8; if ($t285 < 0 || $t285 + 4 > $__astroPHP_N) __oob($t285);
$l6 = unpack('V', $__astroPHP_M, $t285)[1];
$l3 = $l6;
do {
do {
$t286 = ($l5 + 4294967042) & 0xFFFFFFFF;
if ($t286 === 0) { break 3; } elseif ($t286 === 1) { break 2; } else { break 1; }
} while (false);
do {
do {
$t287 = $l1 + 52; if ($t287 < 0 || $t287 + 4 > $__astroPHP_N) __oob($t287);
$l10 = unpack('V', $__astroPHP_M, $t287)[1];
$t288 = $l10 + 8; if ($t288 < 0 || $t288 + 4 > $__astroPHP_N) __oob($t288);
$l3 = unpack('V', $__astroPHP_M, $t288)[1];
$t289 = $l3 + 16; if ($t289 < 0 || $t289 + 4 > $__astroPHP_N) __oob($t289);
$l7 = unpack('V', $__astroPHP_M, $t289)[1];
$t290 = ($l7 >= 16);
if ($t290) { break 1; }
$l4 = 0;
break 2;
} while (false);
$l4 = 0;
$l7 = (($l7 + 4294967280) & 0xFFFFFFFF) & 4294967292;
$t291 = $l3; if ($t291 < 0 || $t291 + 4 > $__astroPHP_N) __oob($t291);
$t292 = ($l7 < (unpack('V', $__astroPHP_M, $t291)[1]));
if ($t292) { break 1; }
$t293 = $l3 + 16; $t294 = $l7; if ($t293 < 0 || $t293 + 4 > $__astroPHP_N) __oob($t293);
$__astroPHP_M[$t293] = chr($t294 & 255); $__astroPHP_M[$t293 + 1] = chr(($t294 >> 8) & 255); $__astroPHP_M[$t293 + 2] = chr(($t294 >> 16) & 255); $__astroPHP_M[$t293 + 3] = chr(($t294 >> 24) & 255);
$l4 = $l7;
} while (false);
$l3 = $l4;
$l4 = $l3;
do {
$t295 = $l3;
if ($t295) { break 1; }
$t296 = C1786::f1786($l10, 4, 16);
$l4 = $t296;
} while (false);
$l3 = $l4;
$t297 = ($l3 === 0);
if ($t297) { break 4; }
$t298 = $l3 + 12; $t299 = $l5; if ($t298 < 0 || $t298 + 1 > $__astroPHP_N) __oob($t298);
$__astroPHP_M[$t298] = chr($t299 & 255);
$t300 = $l3 + 4; $t301 = $l11; if ($t300 < 0 || $t300 + 8 > $__astroPHP_N) __oob($t300);
__st64($__astroPHP_M, $t300, $t301);
$t302 = $l3; $t303 = $l6; if ($t302 < 0 || $t302 + 4 > $__astroPHP_N) __oob($t302);
$__astroPHP_M[$t302] = chr($t303 & 255); $__astroPHP_M[$t302 + 1] = chr(($t303 >> 8) & 255); $__astroPHP_M[$t302 + 2] = chr(($t303 >> 16) & 255); $__astroPHP_M[$t302 + 3] = chr(($t303 >> 24) & 255);
$t304 = $l2 + 76; if ($t304 < 0 || $t304 + 2 > $__astroPHP_N) __oob($t304);
$t305 = $l3 + 13; $t306 = (ord($__astroPHP_M[$t304]) | (ord($__astroPHP_M[$t304 + 1]) << 8)); if ($t305 < 0 || $t305 + 2 > $__astroPHP_N) __oob($t305);
$__astroPHP_M[$t305] = chr($t306 & 255); $__astroPHP_M[$t305 + 1] = chr(($t306 >> 8) & 255);
$t307 = $l2 + 78; if ($t307 < 0 || $t307 + 1 > $__astroPHP_N) __oob($t307);
$t308 = $l3 + 15; $t309 = ord($__astroPHP_M[$t307]); if ($t308 < 0 || $t308 + 1 > $__astroPHP_N) __oob($t308);
$__astroPHP_M[$t308] = chr($t309 & 255);
$l4 = 3;
$l3 = $l3;
break 2;
} while (false);
$l4 = $l5;
$l3 = 0;
} while (false);
$l3 = $l3;
do {
do {
do {
$l4 = $l4;
$t310 = ($l4 + 4294967042) & 0xFFFFFFFF;
if ($t310 === 0) { break 1; } elseif ($t310 === 1) { break 3; } else { break 2; }
} while (false);
$t311 = $l0; $t312 = 254; if ($t311 < 0 || $t311 + 1 > $__astroPHP_N) __oob($t311);
$__astroPHP_M[$t311] = chr($t312 & 255);
$t313 = $l0 + 4; $t314 = $l3; if ($t313 < 0 || $t313 + 4 > $__astroPHP_N) __oob($t313);
$__astroPHP_M[$t313] = chr($t314 & 255); $__astroPHP_M[$t313 + 1] = chr(($t314 >> 8) & 255); $__astroPHP_M[$t313 + 2] = chr(($t314 >> 16) & 255); $__astroPHP_M[$t313 + 3] = chr(($t314 >> 24) & 255);
break 3;
} while (false);
$t315 = $l0 + 4; $t316 = $l3; if ($t315 < 0 || $t315 + 4 > $__astroPHP_N) __oob($t315);
$__astroPHP_M[$t315] = chr($t316 & 255); $__astroPHP_M[$t315 + 1] = chr(($t316 >> 8) & 255); $__astroPHP_M[$t315 + 2] = chr(($t316 >> 16) & 255); $__astroPHP_M[$t315 + 3] = chr(($t316 >> 24) & 255);
$t317 = $l0; $t318 = $l4; if ($t317 < 0 || $t317 + 1 > $__astroPHP_N) __oob($t317);
$__astroPHP_M[$t317] = chr($t318 & 255);
break 2;
} while (false);
$t319 = $l1 + 56; if ($t319 < 0 || $t319 + 4 > $__astroPHP_N) __oob($t319);
$l4 = unpack('V', $__astroPHP_M, $t319)[1];
$t320 = $l1 + 24; if ($t320 < 0 || $t320 + 4 > $__astroPHP_N) __oob($t320);
$t321 = C1661::f1661(($l4 + $l8) & 0xFFFFFFFF, ($l4 + (unpack('V', $__astroPHP_M, $t320)[1])) & 0xFFFFFFFF);
$l1 = $t321;
$t322 = $l0; $t323 = 254; if ($t322 < 0 || $t322 + 1 > $__astroPHP_N) __oob($t322);
$__astroPHP_M[$t322] = chr($t323 & 255);
$t324 = $l0 + 4; $t325 = $l1; if ($t324 < 0 || $t324 + 4 > $__astroPHP_N) __oob($t324);
$__astroPHP_M[$t324] = chr($t325 & 255); $__astroPHP_M[$t324 + 1] = chr(($t325 >> 8) & 255); $__astroPHP_M[$t324 + 2] = chr(($t325 >> 16) & 255); $__astroPHP_M[$t324 + 3] = chr(($t325 >> 24) & 255);
} while (false);
$__astroPHP_G0 = ($l2 + 80) & 0xFFFFFFFF;
return;
} while (false);
C1787::f1787();
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
