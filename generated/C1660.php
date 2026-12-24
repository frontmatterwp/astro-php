<?php
namespace AstroPHP\Internal\Generated;
final class C1660 {
public static function f1660($l0, $l1, $l2) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l3 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l3;
do {
do {
$t0 = $l1 + 20; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l4 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = $l1 + 8; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$l5 = unpack('V', $__astroPHP_M, $t1)[1];
$l6 = (int)(($l4 >= $l5));
$t2 = $l6;
if ($t2) { break 1; }
$t3 = $l1 + 4; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$t4 = (((unpack('V', $__astroPHP_M, $t3)[1]) + (($l4 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 8; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$l7 = unpack('V', $__astroPHP_M, $t4)[1];
$l7 = ((((($l7 ^ 55296) + 4293853184) & 0xFFFFFFFF) < 4293855232)) ? 4294967193 : (($l7 + 4294967194) & 0xFFFFFFFF);
$t5 = ($l7 > 16);
if ($t5) { break 1; }
$t6 = (((86273 >> ($l7 & 31)) & 1) === 0);
if ($t6) { break 1; }
$t7 = $l1 + 20; $t8 = ($l4 + 1) & 0xFFFFFFFF; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$__astroPHP_M[$t7] = chr($t8 & 255); $__astroPHP_M[$t7 + 1] = chr(($t8 >> 8) & 255); $__astroPHP_M[$t7 + 2] = chr(($t8 >> 16) & 255); $__astroPHP_M[$t7 + 3] = chr(($t8 >> 24) & 255);
$t9 = $l7 + 1128588; if ($t9 < 0 || $t9 + 1 > $__astroPHP_N) __oob($t9);
$t10 = $l0 + 8; $t11 = ord($__astroPHP_M[$t9]); if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$__astroPHP_M[$t10] = chr($t11 & 255); $__astroPHP_M[$t10 + 1] = chr(($t11 >> 8) & 255); $__astroPHP_M[$t10 + 2] = chr(($t11 >> 16) & 255); $__astroPHP_M[$t10 + 3] = chr(($t11 >> 24) & 255);
$t12 = $l1 + 56; if ($t12 < 0 || $t12 + 4 > $__astroPHP_N) __oob($t12);
$l5 = unpack('V', $__astroPHP_M, $t12)[1];
$t13 = $l0; $t14 = ($l5 + $l2) & 0xFFFFFFFF; if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
$__astroPHP_M[$t13] = chr($t14 & 255); $__astroPHP_M[$t13 + 1] = chr(($t14 >> 8) & 255); $__astroPHP_M[$t13 + 2] = chr(($t14 >> 16) & 255); $__astroPHP_M[$t13 + 3] = chr(($t14 >> 24) & 255);
$t15 = $l1 + 4; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$t16 = (((unpack('V', $__astroPHP_M, $t15)[1]) + (($l4 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 4; if ($t16 < 0 || $t16 + 4 > $__astroPHP_N) __oob($t16);
$l4 = unpack('V', $__astroPHP_M, $t16)[1];
$t17 = $l1 + 24; $t18 = $l4; if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
$__astroPHP_M[$t17] = chr($t18 & 255); $__astroPHP_M[$t17 + 1] = chr(($t18 >> 8) & 255); $__astroPHP_M[$t17 + 2] = chr(($t18 >> 16) & 255); $__astroPHP_M[$t17 + 3] = chr(($t18 >> 24) & 255);
$t19 = $l0 + 4; $t20 = ($l5 + $l4) & 0xFFFFFFFF; if ($t19 < 0 || $t19 + 4 > $__astroPHP_N) __oob($t19);
$__astroPHP_M[$t19] = chr($t20 & 255); $__astroPHP_M[$t19 + 1] = chr(($t20 >> 8) & 255); $__astroPHP_M[$t19 + 2] = chr(($t20 >> 16) & 255); $__astroPHP_M[$t19 + 3] = chr(($t20 >> 24) & 255);
$l4 = 7;
break 2;
} while (false);
$t21 = $l1 + 24; if ($t21 < 0 || $t21 + 4 > $__astroPHP_N) __oob($t21);
$l7 = unpack('V', $__astroPHP_M, $t21)[1];
do {
$t22 = $l6;
if ($t22) { break 1; }
$t23 = $l1 + 4; if ($t23 < 0 || $t23 + 4 > $__astroPHP_N) __oob($t23);
$l6 = ((unpack('V', $__astroPHP_M, $t23)[1]) + (($l4 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t24 = $l6 + 8; if ($t24 < 0 || $t24 + 4 > $__astroPHP_N) __oob($t24);
$t25 = ((unpack('V', $__astroPHP_M, $t24)[1]) !== 99);
if ($t25) { break 1; }
$t26 = $l6 + 4; if ($t26 < 0 || $t26 + 4 > $__astroPHP_N) __oob($t26);
$t27 = $l1 + 24; $t28 = unpack('V', $__astroPHP_M, $t26)[1]; if ($t27 < 0 || $t27 + 4 > $__astroPHP_N) __oob($t27);
$__astroPHP_M[$t27] = chr($t28 & 255); $__astroPHP_M[$t27 + 1] = chr(($t28 >> 8) & 255); $__astroPHP_M[$t27 + 2] = chr(($t28 >> 16) & 255); $__astroPHP_M[$t27 + 3] = chr(($t28 >> 24) & 255);
$l6 = ($l4 + 1) & 0xFFFFFFFF;
$t29 = $l1 + 20; $t30 = $l6; if ($t29 < 0 || $t29 + 4 > $__astroPHP_N) __oob($t29);
$__astroPHP_M[$t29] = chr($t30 & 255); $__astroPHP_M[$t29 + 1] = chr(($t30 >> 8) & 255); $__astroPHP_M[$t29 + 2] = chr(($t30 >> 16) & 255); $__astroPHP_M[$t29 + 3] = chr(($t30 >> 24) & 255);
do {
$t31 = ($l6 >= $l5);
if ($t31) { break 1; }
$t32 = $l1 + 4; if ($t32 < 0 || $t32 + 4 > $__astroPHP_N) __oob($t32);
$t33 = (((unpack('V', $__astroPHP_M, $t32)[1]) + (($l6 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 8; if ($t33 < 0 || $t33 + 4 > $__astroPHP_N) __oob($t33);
$l8 = unpack('V', $__astroPHP_M, $t33)[1];
$t34 = (((($l8 ^ 55296) + 4294965248) & 0xFFFFFFFF) > 1112063);
if ($t34) { break 1; }
$t35 = (((($l8 & 2097119) + 4294967231) & 0xFFFFFFFF) >= 26);
if ($t35) { break 1; }
$t36 = $l1 + 20; $t37 = ($l4 + 2) & 0xFFFFFFFF; if ($t36 < 0 || $t36 + 4 > $__astroPHP_N) __oob($t36);
$__astroPHP_M[$t36] = chr($t37 & 255); $__astroPHP_M[$t36 + 1] = chr(($t37 >> 8) & 255); $__astroPHP_M[$t36 + 2] = chr(($t37 >> 16) & 255); $__astroPHP_M[$t36 + 3] = chr(($t37 >> 24) & 255);
$t38 = $l0 + 8; $t39 = $l8 & 31; if ($t38 < 0 || $t38 + 4 > $__astroPHP_N) __oob($t38);
$__astroPHP_M[$t38] = chr($t39 & 255); $__astroPHP_M[$t38 + 1] = chr(($t39 >> 8) & 255); $__astroPHP_M[$t38 + 2] = chr(($t39 >> 16) & 255); $__astroPHP_M[$t38 + 3] = chr(($t39 >> 24) & 255);
$t40 = $l1 + 56; if ($t40 < 0 || $t40 + 4 > $__astroPHP_N) __oob($t40);
$l4 = unpack('V', $__astroPHP_M, $t40)[1];
$t41 = $l0; $t42 = ($l4 + $l2) & 0xFFFFFFFF; if ($t41 < 0 || $t41 + 4 > $__astroPHP_N) __oob($t41);
$__astroPHP_M[$t41] = chr($t42 & 255); $__astroPHP_M[$t41 + 1] = chr(($t42 >> 8) & 255); $__astroPHP_M[$t41 + 2] = chr(($t42 >> 16) & 255); $__astroPHP_M[$t41 + 3] = chr(($t42 >> 24) & 255);
$t43 = $l1 + 4; if ($t43 < 0 || $t43 + 4 > $__astroPHP_N) __oob($t43);
$t44 = (((unpack('V', $__astroPHP_M, $t43)[1]) + (($l6 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 4; if ($t44 < 0 || $t44 + 4 > $__astroPHP_N) __oob($t44);
$l5 = unpack('V', $__astroPHP_M, $t44)[1];
$t45 = $l1 + 24; $t46 = $l5; if ($t45 < 0 || $t45 + 4 > $__astroPHP_N) __oob($t45);
$__astroPHP_M[$t45] = chr($t46 & 255); $__astroPHP_M[$t45 + 1] = chr(($t46 >> 8) & 255); $__astroPHP_M[$t45 + 2] = chr(($t46 >> 16) & 255); $__astroPHP_M[$t45 + 3] = chr(($t46 >> 24) & 255);
$t47 = $l0 + 4; $t48 = ($l4 + $l5) & 0xFFFFFFFF; if ($t47 < 0 || $t47 + 4 > $__astroPHP_N) __oob($t47);
$__astroPHP_M[$t47] = chr($t48 & 255); $__astroPHP_M[$t47 + 1] = chr(($t48 >> 8) & 255); $__astroPHP_M[$t47 + 2] = chr(($t48 >> 16) & 255); $__astroPHP_M[$t47 + 3] = chr(($t48 >> 24) & 255);
$l4 = 0;
break 3;
} while (false);
$t49 = $l1 + 24; $t50 = $l7; if ($t49 < 0 || $t49 + 4 > $__astroPHP_N) __oob($t49);
$__astroPHP_M[$t49] = chr($t50 & 255); $__astroPHP_M[$t49 + 1] = chr(($t50 >> 8) & 255); $__astroPHP_M[$t49 + 2] = chr(($t50 >> 16) & 255); $__astroPHP_M[$t49 + 3] = chr(($t50 >> 24) & 255);
$t51 = $l1 + 20; $t52 = $l4; if ($t51 < 0 || $t51 + 4 > $__astroPHP_N) __oob($t51);
$__astroPHP_M[$t51] = chr($t52 & 255); $__astroPHP_M[$t51 + 1] = chr(($t52 >> 8) & 255); $__astroPHP_M[$t51 + 2] = chr(($t52 >> 16) & 255); $__astroPHP_M[$t51 + 3] = chr(($t52 >> 24) & 255);
} while (false);
do {
do {
do {
do {
do {
do {
$t53 = $l1 + 20; if ($t53 < 0 || $t53 + 4 > $__astroPHP_N) __oob($t53);
$l6 = unpack('V', $__astroPHP_M, $t53)[1];
$t54 = ($l6 >= $l5);
if ($t54) { break 1; }
do {
$t55 = $l1 + 4; if ($t55 < 0 || $t55 + 4 > $__astroPHP_N) __oob($t55);
$l8 = ($l6 << (4 & 31)) & 0xFFFFFFFF;
$t56 = (((unpack('V', $__astroPHP_M, $t55)[1]) + $l8) & 0xFFFFFFFF) + 8; if ($t56 < 0 || $t56 + 4 > $__astroPHP_N) __oob($t56);
$t57 = ((unpack('V', $__astroPHP_M, $t56)[1]) !== 48);
if ($t57) { break 1; }
$l9 = ($l6 + 1) & 0xFFFFFFFF;
$t58 = ($l9 >= $l5);
if ($t58) { break 3; }
$t59 = $l1 + 4; if ($t59 < 0 || $t59 + 4 > $__astroPHP_N) __oob($t59);
$t60 = (((unpack('V', $__astroPHP_M, $t59)[1]) + (($l9 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 8; if ($t60 < 0 || $t60 + 4 > $__astroPHP_N) __oob($t60);
$l10 = unpack('V', $__astroPHP_M, $t60)[1];
$t61 = ((($l10 + 4294967238) & 0xFFFFFFFF) < 4294967286);
if ($t61) { break 3; }
$t62 = (((($l10 ^ 55296) + 4293853184) & 0xFFFFFFFF) < 4293855232);
if ($t62) { break 3; }
} while (false);
$t63 = $l1 + 4; if ($t63 < 0 || $t63 + 4 > $__astroPHP_N) __oob($t63);
$l8 = ((unpack('V', $__astroPHP_M, $t63)[1]) + $l8) & 0xFFFFFFFF;
$t64 = $l8 + 8; if ($t64 < 0 || $t64 + 4 > $__astroPHP_N) __oob($t64);
$t65 = ((unpack('V', $__astroPHP_M, $t64)[1]) !== 120);
if ($t65) { break 1; }
$t66 = $l8 + 4; if ($t66 < 0 || $t66 + 4 > $__astroPHP_N) __oob($t66);
$t67 = $l1 + 24; $t68 = unpack('V', $__astroPHP_M, $t66)[1]; if ($t67 < 0 || $t67 + 4 > $__astroPHP_N) __oob($t67);
$__astroPHP_M[$t67] = chr($t68 & 255); $__astroPHP_M[$t67 + 1] = chr(($t68 >> 8) & 255); $__astroPHP_M[$t67 + 2] = chr(($t68 >> 16) & 255); $__astroPHP_M[$t67 + 3] = chr(($t68 >> 24) & 255);
$l8 = ($l6 + 1) & 0xFFFFFFFF;
$t69 = $l1 + 20; $t70 = $l8; if ($t69 < 0 || $t69 + 4 > $__astroPHP_N) __oob($t69);
$__astroPHP_M[$t69] = chr($t70 & 255); $__astroPHP_M[$t69 + 1] = chr(($t70 >> 8) & 255); $__astroPHP_M[$t69 + 2] = chr(($t70 >> 16) & 255); $__astroPHP_M[$t69 + 3] = chr(($t70 >> 24) & 255);
do {
$t71 = ($l8 >= $l5);
if ($t71) { break 1; }
$l9 = 4294967295;
do {
$t72 = $l1 + 4; if ($t72 < 0 || $t72 + 4 > $__astroPHP_N) __oob($t72);
$l11 = unpack('V', $__astroPHP_M, $t72)[1];
$l10 = ($l11 + (($l8 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t73 = $l10 + 8; if ($t73 < 0 || $t73 + 4 > $__astroPHP_N) __oob($t73);
$l8 = unpack('V', $__astroPHP_M, $t73)[1];
$t74 = (((($l8 ^ 55296) + 4293853184) & 0xFFFFFFFF) < 4293855232);
if ($t74) { break 1; }
$l9 = ((($l8 > 96)) ? ((int)(($l8 < 103))) : ((($l8 > 64)) ? ((int)(($l8 < 71))) : ((int)(((($l8 + 4294967248) & 0xFFFFFFFF) < 10))))) ? $l8 : 4294967295;
} while (false);
$l8 = $l9;
$t75 = ($l8 === 4294967295);
if ($t75) { break 1; }
$l9 = (($l8 > 57)) ? ((((($l8 + 4294967231) & 0xFFFFFFFF) & 4294967263) + 10) & 0xFFFFFFFF) : (($l8 + 4294967248) & 0xFFFFFFFF);
$t76 = ($l9 > 15);
if ($t76) { break 1; }
$t77 = $l10 + 4; if ($t77 < 0 || $t77 + 4 > $__astroPHP_N) __oob($t77);
$t78 = $l1 + 24; $t79 = unpack('V', $__astroPHP_M, $t77)[1]; if ($t78 < 0 || $t78 + 4 > $__astroPHP_N) __oob($t78);
$__astroPHP_M[$t78] = chr($t79 & 255); $__astroPHP_M[$t78 + 1] = chr(($t79 >> 8) & 255); $__astroPHP_M[$t78 + 2] = chr(($t79 >> 16) & 255); $__astroPHP_M[$t78 + 3] = chr(($t79 >> 24) & 255);
$l8 = ($l6 + 2) & 0xFFFFFFFF;
$t80 = $l1 + 20; $t81 = $l8; if ($t80 < 0 || $t80 + 4 > $__astroPHP_N) __oob($t80);
$__astroPHP_M[$t80] = chr($t81 & 255); $__astroPHP_M[$t80 + 1] = chr(($t81 >> 8) & 255); $__astroPHP_M[$t80 + 2] = chr(($t81 >> 16) & 255); $__astroPHP_M[$t80 + 3] = chr(($t81 >> 24) & 255);
$t82 = ($l8 >= $l5);
if ($t82) { break 1; }
$l10 = 4294967295;
do {
$l8 = ($l11 + (($l8 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t83 = $l8 + 8; if ($t83 < 0 || $t83 + 4 > $__astroPHP_N) __oob($t83);
$l5 = unpack('V', $__astroPHP_M, $t83)[1];
$t84 = (((($l5 ^ 55296) + 4293853184) & 0xFFFFFFFF) < 4293855232);
if ($t84) { break 1; }
$l10 = ((($l5 > 96)) ? ((int)(($l5 < 103))) : ((($l5 > 64)) ? ((int)(($l5 < 71))) : ((int)(((($l5 + 4294967248) & 0xFFFFFFFF) < 10))))) ? $l5 : 4294967295;
} while (false);
$l5 = $l10;
$t85 = ($l5 === 4294967295);
if ($t85) { break 1; }
$l5 = (($l5 > 57)) ? ((((($l5 + 4294967231) & 0xFFFFFFFF) & 4294967263) + 10) & 0xFFFFFFFF) : (($l5 + 4294967248) & 0xFFFFFFFF);
$t86 = ($l5 > 15);
if ($t86) { break 1; }
$t87 = $l8 + 4; if ($t87 < 0 || $t87 + 4 > $__astroPHP_N) __oob($t87);
$l4 = unpack('V', $__astroPHP_M, $t87)[1];
$t88 = $l1 + 24; $t89 = $l4; if ($t88 < 0 || $t88 + 4 > $__astroPHP_N) __oob($t88);
$__astroPHP_M[$t88] = chr($t89 & 255); $__astroPHP_M[$t88 + 1] = chr(($t89 >> 8) & 255); $__astroPHP_M[$t88 + 2] = chr(($t89 >> 16) & 255); $__astroPHP_M[$t88 + 3] = chr(($t89 >> 24) & 255);
$t90 = $l1 + 20; $t91 = ($l6 + 3) & 0xFFFFFFFF; if ($t90 < 0 || $t90 + 4 > $__astroPHP_N) __oob($t90);
$__astroPHP_M[$t90] = chr($t91 & 255); $__astroPHP_M[$t90 + 1] = chr(($t91 >> 8) & 255); $__astroPHP_M[$t90 + 2] = chr(($t91 >> 16) & 255); $__astroPHP_M[$t90 + 3] = chr(($t91 >> 24) & 255);
$t92 = $l0 + 8; $t93 = $l5 | (($l9 << (4 & 31)) & 0xFFFFFFFF); if ($t92 < 0 || $t92 + 4 > $__astroPHP_N) __oob($t92);
$__astroPHP_M[$t92] = chr($t93 & 255); $__astroPHP_M[$t92 + 1] = chr(($t93 >> 8) & 255); $__astroPHP_M[$t92 + 2] = chr(($t93 >> 16) & 255); $__astroPHP_M[$t92 + 3] = chr(($t93 >> 24) & 255);
$t94 = $l1 + 56; if ($t94 < 0 || $t94 + 4 > $__astroPHP_N) __oob($t94);
$l1 = unpack('V', $__astroPHP_M, $t94)[1];
$t95 = $l0 + 4; $t96 = ($l4 + $l1) & 0xFFFFFFFF; if ($t95 < 0 || $t95 + 4 > $__astroPHP_N) __oob($t95);
$__astroPHP_M[$t95] = chr($t96 & 255); $__astroPHP_M[$t95 + 1] = chr(($t96 >> 8) & 255); $__astroPHP_M[$t95 + 2] = chr(($t96 >> 16) & 255); $__astroPHP_M[$t95 + 3] = chr(($t96 >> 24) & 255);
$t97 = $l0; $t98 = ($l1 + $l2) & 0xFFFFFFFF; if ($t97 < 0 || $t97 + 4 > $__astroPHP_N) __oob($t97);
$__astroPHP_M[$t97] = chr($t98 & 255); $__astroPHP_M[$t97 + 1] = chr(($t98 >> 8) & 255); $__astroPHP_M[$t97 + 2] = chr(($t98 >> 16) & 255); $__astroPHP_M[$t97 + 3] = chr(($t98 >> 24) & 255);
$l4 = 1;
break 8;
} while (false);
$t99 = $l1 + 24; $t100 = $l7; if ($t99 < 0 || $t99 + 4 > $__astroPHP_N) __oob($t99);
$__astroPHP_M[$t99] = chr($t100 & 255); $__astroPHP_M[$t99 + 1] = chr(($t100 >> 8) & 255); $__astroPHP_M[$t99 + 2] = chr(($t100 >> 16) & 255); $__astroPHP_M[$t99 + 3] = chr(($t100 >> 24) & 255);
$t101 = $l1 + 20; $t102 = $l4; if ($t101 < 0 || $t101 + 4 > $__astroPHP_N) __oob($t101);
$__astroPHP_M[$t101] = chr($t102 & 255); $__astroPHP_M[$t101 + 1] = chr(($t102 >> 8) & 255); $__astroPHP_M[$t101 + 2] = chr(($t102 >> 16) & 255); $__astroPHP_M[$t101 + 3] = chr(($t102 >> 24) & 255);
} while (false);
$t103 = $l1 + 48; if ($t103 < 0 || $t103 + 1 > $__astroPHP_N) __oob($t103);
C1677::f1677(($l3 + 8) & 0xFFFFFFFF, $l1, ord($__astroPHP_M[$t103]));
$t104 = $l3 + 12; if ($t104 < 0 || $t104 + 4 > $__astroPHP_N) __oob($t104);
$l4 = unpack('V', $__astroPHP_M, $t104)[1];
do {
do {
do {
$t105 = $l3 + 8; if ($t105 < 0 || $t105 + 4 > $__astroPHP_N) __oob($t105);
$t106 = unpack('V', $__astroPHP_M, $t105)[1];
if ($t106 === 0) { break 3; } elseif ($t106 === 1) { break 2; } elseif ($t106 === 2) { break 1; } else { break 2; }
} while (false);
$t107 = $l0; $t108 = $l4; if ($t107 < 0 || $t107 + 4 > $__astroPHP_N) __oob($t107);
$__astroPHP_M[$t107] = chr($t108 & 255); $__astroPHP_M[$t107 + 1] = chr(($t108 >> 8) & 255); $__astroPHP_M[$t107 + 2] = chr(($t108 >> 16) & 255); $__astroPHP_M[$t107 + 3] = chr(($t108 >> 24) & 255);
$l4 = 254;
break 8;
} while (false);
$t109 = $l0 + 8; $t110 = $l4; if ($t109 < 0 || $t109 + 4 > $__astroPHP_N) __oob($t109);
$__astroPHP_M[$t109] = chr($t110 & 255); $__astroPHP_M[$t109 + 1] = chr(($t110 >> 8) & 255); $__astroPHP_M[$t109 + 2] = chr(($t110 >> 16) & 255); $__astroPHP_M[$t109 + 3] = chr(($t110 >> 24) & 255);
$t111 = $l1 + 56; if ($t111 < 0 || $t111 + 4 > $__astroPHP_N) __oob($t111);
$l4 = unpack('V', $__astroPHP_M, $t111)[1];
$t112 = $l1 + 24; if ($t112 < 0 || $t112 + 4 > $__astroPHP_N) __oob($t112);
$t113 = $l0 + 4; $t114 = ($l4 + (unpack('V', $__astroPHP_M, $t112)[1])) & 0xFFFFFFFF; if ($t113 < 0 || $t113 + 4 > $__astroPHP_N) __oob($t113);
$__astroPHP_M[$t113] = chr($t114 & 255); $__astroPHP_M[$t113 + 1] = chr(($t114 >> 8) & 255); $__astroPHP_M[$t113 + 2] = chr(($t114 >> 16) & 255); $__astroPHP_M[$t113 + 3] = chr(($t114 >> 24) & 255);
$t115 = $l0; $t116 = ($l4 + $l2) & 0xFFFFFFFF; if ($t115 < 0 || $t115 + 4 > $__astroPHP_N) __oob($t115);
$__astroPHP_M[$t115] = chr($t116 & 255); $__astroPHP_M[$t115 + 1] = chr(($t116 >> 8) & 255); $__astroPHP_M[$t115 + 2] = chr(($t116 >> 16) & 255); $__astroPHP_M[$t115 + 3] = chr(($t116 >> 24) & 255);
$l4 = 9;
break 7;
} while (false);
do {
$t117 = $l1 + 48; if ($t117 < 0 || $t117 + 1 > $__astroPHP_N) __oob($t117);
$l4 = ord($__astroPHP_M[$t117]);
$t118 = $l4;
if ($t118) { break 1; }
$t119 = $l1 + 20; if ($t119 < 0 || $t119 + 4 > $__astroPHP_N) __oob($t119);
$l5 = unpack('V', $__astroPHP_M, $t119)[1];
$t120 = $l1 + 8; if ($t120 < 0 || $t120 + 4 > $__astroPHP_N) __oob($t120);
$l6 = unpack('V', $__astroPHP_M, $t120)[1];
$t121 = ($l5 >= $l6);
if ($t121) { break 1; }
$t122 = $l1 + 4; if ($t122 < 0 || $t122 + 4 > $__astroPHP_N) __oob($t122);
$l8 = ((unpack('V', $__astroPHP_M, $t122)[1]) + (($l5 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t123 = $l8 + 8; if ($t123 < 0 || $t123 + 4 > $__astroPHP_N) __oob($t123);
$l7 = unpack('V', $__astroPHP_M, $t123)[1];
$t124 = (($l7 & 2097144) !== 48);
if ($t124) { break 1; }
$t125 = (((($l7 ^ 55296) + 4294965248) & 0xFFFFFFFF) > 1112063);
if ($t125) { break 1; }
$t126 = $l8 + 4; if ($t126 < 0 || $t126 + 4 > $__astroPHP_N) __oob($t126);
$t127 = $l1 + 24; $t128 = unpack('V', $__astroPHP_M, $t126)[1]; if ($t127 < 0 || $t127 + 4 > $__astroPHP_N) __oob($t127);
$__astroPHP_M[$t127] = chr($t128 & 255); $__astroPHP_M[$t127 + 1] = chr(($t128 >> 8) & 255); $__astroPHP_M[$t127 + 2] = chr(($t128 >> 16) & 255); $__astroPHP_M[$t127 + 3] = chr(($t128 >> 24) & 255);
$t129 = $l1 + 20; $t130 = ($l5 + 1) & 0xFFFFFFFF; if ($t129 < 0 || $t129 + 4 > $__astroPHP_N) __oob($t129);
$__astroPHP_M[$t129] = chr($t130 & 255); $__astroPHP_M[$t129 + 1] = chr(($t130 >> 8) & 255); $__astroPHP_M[$t129 + 2] = chr(($t130 >> 16) & 255); $__astroPHP_M[$t129 + 3] = chr(($t130 >> 24) & 255);
do {
$l5 = ($l7 + 4294967248) & 0xFFFFFFFF;
$t131 = $l5;
if ($t131) { break 1; }
$t132 = $l1 + 20; if ($t132 < 0 || $t132 + 4 > $__astroPHP_N) __oob($t132);
$l7 = unpack('V', $__astroPHP_M, $t132)[1];
$t133 = ($l7 >= $l6);
if ($t133) { break 1; }
$l4 = 0;
$t134 = $l1 + 4; if ($t134 < 0 || $t134 + 4 > $__astroPHP_N) __oob($t134);
$t135 = (((unpack('V', $__astroPHP_M, $t134)[1]) + (($l7 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 8; if ($t135 < 0 || $t135 + 4 > $__astroPHP_N) __oob($t135);
$t136 = (((unpack('V', $__astroPHP_M, $t135)[1]) & 4294967294) === 56);
if ($t136) { break 7; }
} while (false);
do {
$t137 = $l1 + 20; if ($t137 < 0 || $t137 + 4 > $__astroPHP_N) __oob($t137);
$l4 = unpack('V', $__astroPHP_M, $t137)[1];
$t138 = ($l4 < $l6);
if ($t138) { break 1; }
$l4 = $l5;
break 7;
} while (false);
do {
$t139 = $l1 + 4; if ($t139 < 0 || $t139 + 4 > $__astroPHP_N) __oob($t139);
$l9 = unpack('V', $__astroPHP_M, $t139)[1];
$l8 = ($l9 + (($l4 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t140 = $l8 + 8; if ($t140 < 0 || $t140 + 4 > $__astroPHP_N) __oob($t140);
$l7 = unpack('V', $__astroPHP_M, $t140)[1];
$t141 = (($l7 & 2097144) === 48);
if ($t141) { break 1; }
$l4 = $l5;
break 7;
} while (false);
do {
$t142 = (((($l7 ^ 55296) + 4294965248) & 0xFFFFFFFF) <= 1112063);
if ($t142) { break 1; }
$l4 = $l5;
break 7;
} while (false);
$t143 = $l8 + 4; if ($t143 < 0 || $t143 + 4 > $__astroPHP_N) __oob($t143);
$t144 = $l1 + 24; $t145 = unpack('V', $__astroPHP_M, $t143)[1]; if ($t144 < 0 || $t144 + 4 > $__astroPHP_N) __oob($t144);
$__astroPHP_M[$t144] = chr($t145 & 255); $__astroPHP_M[$t144 + 1] = chr(($t145 >> 8) & 255); $__astroPHP_M[$t144 + 2] = chr(($t145 >> 16) & 255); $__astroPHP_M[$t144 + 3] = chr(($t145 >> 24) & 255);
$l8 = ($l4 + 1) & 0xFFFFFFFF;
$t146 = $l1 + 20; $t147 = $l8; if ($t146 < 0 || $t146 + 4 > $__astroPHP_N) __oob($t146);
$__astroPHP_M[$t146] = chr($t147 & 255); $__astroPHP_M[$t146 + 1] = chr(($t147 >> 8) & 255); $__astroPHP_M[$t146 + 2] = chr(($t147 >> 16) & 255); $__astroPHP_M[$t146 + 3] = chr(($t147 >> 24) & 255);
$t148 = ($l8 >= $l6);
if ($t148) { break 4; }
$l10 = ($l9 + (($l8 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t149 = $l10 + 8; if ($t149 < 0 || $t149 + 4 > $__astroPHP_N) __oob($t149);
$l9 = unpack('V', $__astroPHP_M, $t149)[1];
$t150 = (($l9 & 2097144) !== 48);
if ($t150) { break 4; }
$l8 = 0;
$t151 = (((($l9 ^ 55296) + 4294965248) & 0xFFFFFFFF) > 1112063);
if ($t151) { break 5; }
$t152 = $l10 + 4; if ($t152 < 0 || $t152 + 4 > $__astroPHP_N) __oob($t152);
$t153 = $l1 + 24; $t154 = unpack('V', $__astroPHP_M, $t152)[1]; if ($t153 < 0 || $t153 + 4 > $__astroPHP_N) __oob($t153);
$__astroPHP_M[$t153] = chr($t154 & 255); $__astroPHP_M[$t153 + 1] = chr(($t154 >> 8) & 255); $__astroPHP_M[$t153 + 2] = chr(($t154 >> 16) & 255); $__astroPHP_M[$t153 + 3] = chr(($t154 >> 24) & 255);
$t155 = $l1 + 20; $t156 = ($l4 + 2) & 0xFFFFFFFF; if ($t155 < 0 || $t155 + 4 > $__astroPHP_N) __oob($t155);
$__astroPHP_M[$t155] = chr($t156 & 255); $__astroPHP_M[$t155 + 1] = chr(($t156 >> 8) & 255); $__astroPHP_M[$t155 + 2] = chr(($t156 >> 16) & 255); $__astroPHP_M[$t155 + 3] = chr(($t156 >> 24) & 255);
$l6 = ($l9 + 4294967248) & 0xFFFFFFFF;
$l8 = 1;
break 5;
} while (false);
do {
$t157 = $l1 + 20; if ($t157 < 0 || $t157 + 4 > $__astroPHP_N) __oob($t157);
$l5 = unpack('V', $__astroPHP_M, $t157)[1];
$t158 = $l1 + 8; if ($t158 < 0 || $t158 + 4 > $__astroPHP_N) __oob($t158);
$t159 = ($l5 < (unpack('V', $__astroPHP_M, $t158)[1]));
if ($t159) { break 1; }
$l4 = 255;
break 7;
} while (false);
$t160 = $l1 + 4; if ($t160 < 0 || $t160 + 4 > $__astroPHP_N) __oob($t160);
$t161 = (((unpack('V', $__astroPHP_M, $t160)[1]) + (($l5 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 8; if ($t161 < 0 || $t161 + 4 > $__astroPHP_N) __oob($t161);
$l6 = unpack('V', $__astroPHP_M, $t161)[1];
do {
do {
$t162 = $l4;
if ($t162) { break 1; }
$t163 = $l1 + 50; if ($t163 < 0 || $t163 + 1 > $__astroPHP_N) __oob($t163);
$t164 = ord($__astroPHP_M[$t163]);
if ($t164) { break 2; }
$l4 = 255;
$t165 = ($l6 === 99);
if ($t165) { break 8; }
break 4;
} while (false);
$t166 = C1676::f1676($l6);
$l7 = $t166;
$t167 = ($l6 === 47);
if ($t167) { break 3; }
$l4 = 255;
$t168 = ($l7 === 0);
if ($t168) { break 7; }
break 3;
} while (false);
$l4 = 255;
$t169 = ($l6 + 4294967197) & 0xFFFFFFFF;
if ($t169 === 0) { break 6; } elseif ($t169 === 1) { break 2; } elseif ($t169 === 2) { break 2; } elseif ($t169 === 3) { break 2; } elseif ($t169 === 4) { break 2; } elseif ($t169 === 5) { break 2; } elseif ($t169 === 6) { break 2; } elseif ($t169 === 7) { break 2; } elseif ($t169 === 8) { break 6; } else { break 2; }
} while (false);
$t170 = $l1 + 20; $t171 = $l9; if ($t170 < 0 || $t170 + 4 > $__astroPHP_N) __oob($t170);
$__astroPHP_M[$t170] = chr($t171 & 255); $__astroPHP_M[$t170 + 1] = chr(($t171 >> 8) & 255); $__astroPHP_M[$t170 + 2] = chr(($t171 >> 16) & 255); $__astroPHP_M[$t170 + 3] = chr(($t171 >> 24) & 255);
$t172 = $l0 + 8; $t173 = 0; if ($t172 < 0 || $t172 + 4 > $__astroPHP_N) __oob($t172);
$__astroPHP_M[$t172] = chr($t173 & 255); $__astroPHP_M[$t172 + 1] = chr(($t173 >> 8) & 255); $__astroPHP_M[$t172 + 2] = chr(($t173 >> 16) & 255); $__astroPHP_M[$t172 + 3] = chr(($t173 >> 24) & 255);
$t174 = $l1 + 56; if ($t174 < 0 || $t174 + 4 > $__astroPHP_N) __oob($t174);
$l4 = unpack('V', $__astroPHP_M, $t174)[1];
$t175 = $l0; $t176 = ($l4 + $l2) & 0xFFFFFFFF; if ($t175 < 0 || $t175 + 4 > $__astroPHP_N) __oob($t175);
$__astroPHP_M[$t175] = chr($t176 & 255); $__astroPHP_M[$t175 + 1] = chr(($t176 >> 8) & 255); $__astroPHP_M[$t175 + 2] = chr(($t176 >> 16) & 255); $__astroPHP_M[$t175 + 3] = chr(($t176 >> 24) & 255);
$t177 = $l1 + 4; if ($t177 < 0 || $t177 + 4 > $__astroPHP_N) __oob($t177);
$t178 = (((unpack('V', $__astroPHP_M, $t177)[1]) + (($l6 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 4; if ($t178 < 0 || $t178 + 4 > $__astroPHP_N) __oob($t178);
$l5 = unpack('V', $__astroPHP_M, $t178)[1];
$t179 = $l1 + 24; $t180 = $l5; if ($t179 < 0 || $t179 + 4 > $__astroPHP_N) __oob($t179);
$__astroPHP_M[$t179] = chr($t180 & 255); $__astroPHP_M[$t179 + 1] = chr(($t180 >> 8) & 255); $__astroPHP_M[$t179 + 2] = chr(($t180 >> 16) & 255); $__astroPHP_M[$t179 + 3] = chr(($t180 >> 24) & 255);
$t181 = $l0 + 4; $t182 = ($l4 + $l5) & 0xFFFFFFFF; if ($t181 < 0 || $t181 + 4 > $__astroPHP_N) __oob($t181);
$__astroPHP_M[$t181] = chr($t182 & 255); $__astroPHP_M[$t181 + 1] = chr(($t182 >> 8) & 255); $__astroPHP_M[$t181 + 2] = chr(($t182 >> 16) & 255); $__astroPHP_M[$t181 + 3] = chr(($t182 >> 24) & 255);
$l4 = 3;
break 5;
} while (false);
$t183 = $l0 + 8; $t184 = $l6; if ($t183 < 0 || $t183 + 4 > $__astroPHP_N) __oob($t183);
$__astroPHP_M[$t183] = chr($t184 & 255); $__astroPHP_M[$t183 + 1] = chr(($t184 >> 8) & 255); $__astroPHP_M[$t183 + 2] = chr(($t184 >> 16) & 255); $__astroPHP_M[$t183 + 3] = chr(($t184 >> 24) & 255);
$t185 = $l1 + 20; $t186 = ($l5 + 1) & 0xFFFFFFFF; if ($t185 < 0 || $t185 + 4 > $__astroPHP_N) __oob($t185);
$__astroPHP_M[$t185] = chr($t186 & 255); $__astroPHP_M[$t185 + 1] = chr(($t186 >> 8) & 255); $__astroPHP_M[$t185 + 2] = chr(($t186 >> 16) & 255); $__astroPHP_M[$t185 + 3] = chr(($t186 >> 24) & 255);
$t187 = $l1 + 56; if ($t187 < 0 || $t187 + 4 > $__astroPHP_N) __oob($t187);
$l4 = unpack('V', $__astroPHP_M, $t187)[1];
$t188 = $l0; $t189 = ($l4 + $l2) & 0xFFFFFFFF; if ($t188 < 0 || $t188 + 4 > $__astroPHP_N) __oob($t188);
$__astroPHP_M[$t188] = chr($t189 & 255); $__astroPHP_M[$t188 + 1] = chr(($t189 >> 8) & 255); $__astroPHP_M[$t188 + 2] = chr(($t189 >> 16) & 255); $__astroPHP_M[$t188 + 3] = chr(($t189 >> 24) & 255);
$t190 = $l1 + 4; if ($t190 < 0 || $t190 + 4 > $__astroPHP_N) __oob($t190);
$t191 = (((unpack('V', $__astroPHP_M, $t190)[1]) + (($l5 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 4; if ($t191 < 0 || $t191 + 4 > $__astroPHP_N) __oob($t191);
$l5 = unpack('V', $__astroPHP_M, $t191)[1];
$t192 = $l1 + 24; $t193 = $l5; if ($t192 < 0 || $t192 + 4 > $__astroPHP_N) __oob($t192);
$__astroPHP_M[$t192] = chr($t193 & 255); $__astroPHP_M[$t192 + 1] = chr(($t193 >> 8) & 255); $__astroPHP_M[$t192 + 2] = chr(($t193 >> 16) & 255); $__astroPHP_M[$t192 + 3] = chr(($t193 >> 24) & 255);
$t194 = $l0 + 4; $t195 = ($l4 + $l5) & 0xFFFFFFFF; if ($t194 < 0 || $t194 + 4 > $__astroPHP_N) __oob($t194);
$__astroPHP_M[$t194] = chr($t195 & 255); $__astroPHP_M[$t194 + 1] = chr(($t195 >> 8) & 255); $__astroPHP_M[$t194 + 2] = chr(($t195 >> 16) & 255); $__astroPHP_M[$t194 + 3] = chr(($t195 >> 24) & 255);
$l4 = 2;
break 4;
} while (false);
$l8 = 0;
} while (false);
$l6 = $l6;
$l4 = ($l7 + 4294967248) & 0xFFFFFFFF;
do {
$t196 = ($l8 === 0);
if ($t196) { break 1; }
$t197 = ($l5 > 3);
if ($t197) { break 1; }
$l4 = (((($l4 << (3 & 31)) & 0xFFFFFFFF) | (($l5 << (6 & 31)) & 0xFFFFFFFF)) + $l6) & 0xFFFFFFFF;
break 2;
} while (false);
$l4 = ($l4 + (($l5 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
} while (false);
$t198 = $l0 + 8; $t199 = $l4; if ($t198 < 0 || $t198 + 4 > $__astroPHP_N) __oob($t198);
$__astroPHP_M[$t198] = chr($t199 & 255); $__astroPHP_M[$t198 + 1] = chr(($t199 >> 8) & 255); $__astroPHP_M[$t198 + 2] = chr(($t199 >> 16) & 255); $__astroPHP_M[$t198 + 3] = chr(($t199 >> 24) & 255);
$t200 = $l1 + 56; if ($t200 < 0 || $t200 + 4 > $__astroPHP_N) __oob($t200);
$l4 = unpack('V', $__astroPHP_M, $t200)[1];
$t201 = $l1 + 24; if ($t201 < 0 || $t201 + 4 > $__astroPHP_N) __oob($t201);
$l1 = ($l4 + (unpack('V', $__astroPHP_M, $t201)[1])) & 0xFFFFFFFF;
$t202 = $l0 + 4; $t203 = $l1; if ($t202 < 0 || $t202 + 4 > $__astroPHP_N) __oob($t202);
$__astroPHP_M[$t202] = chr($t203 & 255); $__astroPHP_M[$t202 + 1] = chr(($t203 >> 8) & 255); $__astroPHP_M[$t202 + 2] = chr(($t203 >> 16) & 255); $__astroPHP_M[$t202 + 3] = chr(($t203 >> 24) & 255);
$l4 = ($l4 + $l2) & 0xFFFFFFFF;
$t204 = $l0; $t205 = $l4; if ($t204 < 0 || $t204 + 4 > $__astroPHP_N) __oob($t204);
$__astroPHP_M[$t204] = chr($t205 & 255); $__astroPHP_M[$t204 + 1] = chr(($t205 >> 8) & 255); $__astroPHP_M[$t204 + 2] = chr(($t205 >> 16) & 255); $__astroPHP_M[$t204 + 3] = chr(($t205 >> 24) & 255);
$l1 = ($l1 + ($l4 ^ 4294967295)) & 0xFFFFFFFF;
$l4 = (($l1 === 3)) ? 6 : ((($l1 === 2)) ? 5 : 4);
} while (false);
$t206 = $l0 + 12; $t207 = $l4; if ($t206 < 0 || $t206 + 1 > $__astroPHP_N) __oob($t206);
$__astroPHP_M[$t206] = chr($t207 & 255);
$__astroPHP_G0 = ($l3 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
