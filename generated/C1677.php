<?php
namespace AstroPHP\Internal\Generated;
final class C1677 {
public static function f1677($l0, $l1, $l2) {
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
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l18 = 0;
$l19 = 0;
$l3 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l3;
do {
do {
do {
$t0 = $l1 + 20; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l4 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = $l1 + 8; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$l5 = unpack('V', $__astroPHP_M, $t1)[1];
$t2 = ($l4 >= $l5);
if ($t2) { break 1; }
$t3 = $l1 + 4; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$l6 = ((unpack('V', $__astroPHP_M, $t3)[1]) + (($l4 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t4 = $l6 + 8; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$t5 = ((unpack('V', $__astroPHP_M, $t4)[1]) !== 117);
if ($t5) { break 1; }
$t6 = $l1 + 24; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$l7 = unpack('V', $__astroPHP_M, $t6)[1];
$t7 = $l6 + 4; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$t8 = $l1 + 24; $t9 = unpack('V', $__astroPHP_M, $t7)[1]; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$__astroPHP_M[$t8] = chr($t9 & 255); $__astroPHP_M[$t8 + 1] = chr(($t9 >> 8) & 255); $__astroPHP_M[$t8 + 2] = chr(($t9 >> 16) & 255); $__astroPHP_M[$t8 + 3] = chr(($t9 >> 24) & 255);
$t10 = $l1 + 20; $t11 = ($l4 + 1) & 0xFFFFFFFF; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$__astroPHP_M[$t10] = chr($t11 & 255); $__astroPHP_M[$t10 + 1] = chr(($t11 >> 8) & 255); $__astroPHP_M[$t10 + 2] = chr(($t11 >> 16) & 255); $__astroPHP_M[$t10 + 3] = chr(($t11 >> 24) & 255);
do {
do {
do {
do {
do {
do {
do {
do {
$t12 = $l2;
if ($t12) { break 1; }
$t13 = $l1 + 24; if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
$l8 = unpack('V', $__astroPHP_M, $t13)[1];
$t14 = $l1 + 20; if ($t14 < 0 || $t14 + 4 > $__astroPHP_N) __oob($t14);
$l2 = unpack('V', $__astroPHP_M, $t14)[1];
$t15 = ($l2 >= $l5);
if ($t15) { break 2; }
$l9 = 4294967295;
do {
$t16 = $l1 + 4; if ($t16 < 0 || $t16 + 4 > $__astroPHP_N) __oob($t16);
$l10 = unpack('V', $__astroPHP_M, $t16)[1];
$l11 = ($l10 + (($l2 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t17 = $l11 + 8; if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
$l6 = unpack('V', $__astroPHP_M, $t17)[1];
$t18 = (((($l6 ^ 55296) + 4293853184) & 0xFFFFFFFF) < 4293855232);
if ($t18) { break 1; }
$l9 = ((($l6 > 96)) ? ((int)(($l6 < 103))) : ((($l6 > 64)) ? ((int)(($l6 < 71))) : ((int)(((($l6 + 4294967248) & 0xFFFFFFFF) < 10))))) ? $l6 : 4294967295;
} while (false);
$l6 = $l9;
$t19 = ($l6 === 4294967295);
if ($t19) { break 2; }
$l9 = (($l6 > 57)) ? ((((($l6 + 4294967231) & 0xFFFFFFFF) & 4294967263) + 10) & 0xFFFFFFFF) : (($l6 + 4294967248) & 0xFFFFFFFF);
$t20 = ($l9 > 15);
if ($t20) { break 2; }
$t21 = $l11 + 4; if ($t21 < 0 || $t21 + 4 > $__astroPHP_N) __oob($t21);
$t22 = $l1 + 24; $t23 = unpack('V', $__astroPHP_M, $t21)[1]; if ($t22 < 0 || $t22 + 4 > $__astroPHP_N) __oob($t22);
$__astroPHP_M[$t22] = chr($t23 & 255); $__astroPHP_M[$t22 + 1] = chr(($t23 >> 8) & 255); $__astroPHP_M[$t22 + 2] = chr(($t23 >> 16) & 255); $__astroPHP_M[$t22 + 3] = chr(($t23 >> 24) & 255);
$l6 = ($l2 + 1) & 0xFFFFFFFF;
$t24 = $l1 + 20; $t25 = $l6; if ($t24 < 0 || $t24 + 4 > $__astroPHP_N) __oob($t24);
$__astroPHP_M[$t24] = chr($t25 & 255); $__astroPHP_M[$t24 + 1] = chr(($t25 >> 8) & 255); $__astroPHP_M[$t24 + 2] = chr(($t25 >> 16) & 255); $__astroPHP_M[$t24 + 3] = chr(($t25 >> 24) & 255);
$l12 = (($l2 > $l5)) ? $l2 : $l5;
$t26 = ($l6 === $l12);
if ($t26) { break 2; }
$l11 = 4294967295;
do {
$l6 = ($l10 + (($l6 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t27 = $l6 + 8; if ($t27 < 0 || $t27 + 4 > $__astroPHP_N) __oob($t27);
$l5 = unpack('V', $__astroPHP_M, $t27)[1];
$t28 = (((($l5 ^ 55296) + 4293853184) & 0xFFFFFFFF) < 4293855232);
if ($t28) { break 1; }
$l11 = ((($l5 > 96)) ? ((int)(($l5 < 103))) : ((($l5 > 64)) ? ((int)(($l5 < 71))) : ((int)(((($l5 + 4294967248) & 0xFFFFFFFF) < 10))))) ? $l5 : 4294967295;
} while (false);
$l5 = $l11;
$t29 = ($l5 === 4294967295);
if ($t29) { break 2; }
$l11 = (($l5 > 57)) ? ((((($l5 + 4294967231) & 0xFFFFFFFF) & 4294967263) + 10) & 0xFFFFFFFF) : (($l5 + 4294967248) & 0xFFFFFFFF);
$t30 = ($l11 > 15);
if ($t30) { break 2; }
$t31 = $l6 + 4; if ($t31 < 0 || $t31 + 4 > $__astroPHP_N) __oob($t31);
$t32 = $l1 + 24; $t33 = unpack('V', $__astroPHP_M, $t31)[1]; if ($t32 < 0 || $t32 + 4 > $__astroPHP_N) __oob($t32);
$__astroPHP_M[$t32] = chr($t33 & 255); $__astroPHP_M[$t32 + 1] = chr(($t33 >> 8) & 255); $__astroPHP_M[$t32 + 2] = chr(($t33 >> 16) & 255); $__astroPHP_M[$t32 + 3] = chr(($t33 >> 24) & 255);
$l5 = ($l2 + 2) & 0xFFFFFFFF;
$t34 = $l1 + 20; $t35 = $l5; if ($t34 < 0 || $t34 + 4 > $__astroPHP_N) __oob($t34);
$__astroPHP_M[$t34] = chr($t35 & 255); $__astroPHP_M[$t34 + 1] = chr(($t35 >> 8) & 255); $__astroPHP_M[$t34 + 2] = chr(($t35 >> 16) & 255); $__astroPHP_M[$t34 + 3] = chr(($t35 >> 24) & 255);
$t36 = ($l5 === $l12);
if ($t36) { break 2; }
$l6 = 4294967295;
do {
$l13 = ($l10 + (($l5 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t37 = $l13 + 8; if ($t37 < 0 || $t37 + 4 > $__astroPHP_N) __oob($t37);
$l5 = unpack('V', $__astroPHP_M, $t37)[1];
$t38 = (((($l5 ^ 55296) + 4293853184) & 0xFFFFFFFF) < 4293855232);
if ($t38) { break 1; }
$l6 = ((($l5 > 96)) ? ((int)(($l5 < 103))) : ((($l5 > 64)) ? ((int)(($l5 < 71))) : ((int)(((($l5 + 4294967248) & 0xFFFFFFFF) < 10))))) ? $l5 : 4294967295;
} while (false);
$l5 = $l6;
$t39 = ($l5 === 4294967295);
if ($t39) { break 2; }
$l6 = (($l5 > 57)) ? ((((($l5 + 4294967231) & 0xFFFFFFFF) & 4294967263) + 10) & 0xFFFFFFFF) : (($l5 + 4294967248) & 0xFFFFFFFF);
$t40 = ($l6 > 15);
if ($t40) { break 2; }
$t41 = $l13 + 4; if ($t41 < 0 || $t41 + 4 > $__astroPHP_N) __oob($t41);
$t42 = $l1 + 24; $t43 = unpack('V', $__astroPHP_M, $t41)[1]; if ($t42 < 0 || $t42 + 4 > $__astroPHP_N) __oob($t42);
$__astroPHP_M[$t42] = chr($t43 & 255); $__astroPHP_M[$t42 + 1] = chr(($t43 >> 8) & 255); $__astroPHP_M[$t42 + 2] = chr(($t43 >> 16) & 255); $__astroPHP_M[$t42 + 3] = chr(($t43 >> 24) & 255);
$l5 = ($l2 + 3) & 0xFFFFFFFF;
$t44 = $l1 + 20; $t45 = $l5; if ($t44 < 0 || $t44 + 4 > $__astroPHP_N) __oob($t44);
$__astroPHP_M[$t44] = chr($t45 & 255); $__astroPHP_M[$t44 + 1] = chr(($t45 >> 8) & 255); $__astroPHP_M[$t44 + 2] = chr(($t45 >> 16) & 255); $__astroPHP_M[$t44 + 3] = chr(($t45 >> 24) & 255);
$t46 = ($l5 === $l12);
if ($t46) { break 2; }
$l12 = 4294967295;
do {
$l10 = ($l10 + (($l5 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t47 = $l10 + 8; if ($t47 < 0 || $t47 + 4 > $__astroPHP_N) __oob($t47);
$l5 = unpack('V', $__astroPHP_M, $t47)[1];
$t48 = (((($l5 ^ 55296) + 4293853184) & 0xFFFFFFFF) < 4293855232);
if ($t48) { break 1; }
$l12 = ((($l5 > 96)) ? ((int)(($l5 < 103))) : ((($l5 > 64)) ? ((int)(($l5 < 71))) : ((int)(((($l5 + 4294967248) & 0xFFFFFFFF) < 10))))) ? $l5 : 4294967295;
} while (false);
$l5 = $l12;
$t49 = ($l5 === 4294967295);
if ($t49) { break 2; }
$l5 = (($l5 > 57)) ? ((((($l5 + 4294967231) & 0xFFFFFFFF) & 4294967263) + 10) & 0xFFFFFFFF) : (($l5 + 4294967248) & 0xFFFFFFFF);
$t50 = ($l5 > 15);
if ($t50) { break 2; }
$t51 = $l10 + 4; if ($t51 < 0 || $t51 + 4 > $__astroPHP_N) __oob($t51);
$t52 = $l1 + 24; $t53 = unpack('V', $__astroPHP_M, $t51)[1]; if ($t52 < 0 || $t52 + 4 > $__astroPHP_N) __oob($t52);
$__astroPHP_M[$t52] = chr($t53 & 255); $__astroPHP_M[$t52 + 1] = chr(($t53 >> 8) & 255); $__astroPHP_M[$t52 + 2] = chr(($t53 >> 16) & 255); $__astroPHP_M[$t52 + 3] = chr(($t53 >> 24) & 255);
$t54 = $l1 + 20; $t55 = ($l2 + 4) & 0xFFFFFFFF; if ($t54 < 0 || $t54 + 4 > $__astroPHP_N) __oob($t54);
$__astroPHP_M[$t54] = chr($t55 & 255); $__astroPHP_M[$t54 + 1] = chr(($t55 >> 8) & 255); $__astroPHP_M[$t54 + 2] = chr(($t55 >> 16) & 255); $__astroPHP_M[$t54 + 3] = chr(($t55 >> 24) & 255);
$t56 = (1 === 0);
if ($t56) { break 8; }
$l5 = $l5 | ((($l6 | ((($l9 << (8 & 31)) & 0xFFFFFFFF) | (($l11 << (4 & 31)) & 0xFFFFFFFF))) << (4 & 31)) & 0xFFFFFFFF);
break 6;
} while (false);
$t57 = $l1 + 20; if ($t57 < 0 || $t57 + 4 > $__astroPHP_N) __oob($t57);
$l2 = unpack('V', $__astroPHP_M, $t57)[1];
$l12 = (($l2 > $l5)) ? $l2 : $l5;
$t58 = $l1 + 4; if ($t58 < 0 || $t58 + 4 > $__astroPHP_N) __oob($t58);
$l8 = unpack('V', $__astroPHP_M, $t58)[1];
$t59 = $l1 + 24; if ($t59 < 0 || $t59 + 4 > $__astroPHP_N) __oob($t59);
$l6 = unpack('V', $__astroPHP_M, $t59)[1];
do {
do {
$l9 = (int)(($l2 >= $l5));
$t60 = $l9;
if ($t60) { break 1; }
$l10 = 4294967295;
do {
$l13 = ($l8 + (($l2 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t61 = $l13 + 8; if ($t61 < 0 || $t61 + 4 > $__astroPHP_N) __oob($t61);
$l11 = unpack('V', $__astroPHP_M, $t61)[1];
$t62 = (((($l11 ^ 55296) + 4293853184) & 0xFFFFFFFF) < 4293855232);
if ($t62) { break 1; }
$l10 = ((($l11 > 96)) ? ((int)(($l11 < 103))) : ((($l11 > 64)) ? ((int)(($l11 < 71))) : ((int)(((($l11 + 4294967248) & 0xFFFFFFFF) < 10))))) ? $l11 : 4294967295;
} while (false);
$l11 = $l10;
$t63 = ($l11 === 4294967295);
if ($t63) { break 1; }
$l10 = (($l11 > 57)) ? ((((($l11 + 4294967231) & 0xFFFFFFFF) & 4294967263) + 10) & 0xFFFFFFFF) : (($l11 + 4294967248) & 0xFFFFFFFF);
$t64 = ($l10 > 15);
if ($t64) { break 1; }
$t65 = $l13 + 4; if ($t65 < 0 || $t65 + 4 > $__astroPHP_N) __oob($t65);
$t66 = $l1 + 24; $t67 = unpack('V', $__astroPHP_M, $t65)[1]; if ($t66 < 0 || $t66 + 4 > $__astroPHP_N) __oob($t66);
$__astroPHP_M[$t66] = chr($t67 & 255); $__astroPHP_M[$t66 + 1] = chr(($t67 >> 8) & 255); $__astroPHP_M[$t66 + 2] = chr(($t67 >> 16) & 255); $__astroPHP_M[$t66 + 3] = chr(($t67 >> 24) & 255);
$l11 = ($l2 + 1) & 0xFFFFFFFF;
$t68 = $l1 + 20; $t69 = $l11; if ($t68 < 0 || $t68 + 4 > $__astroPHP_N) __oob($t68);
$__astroPHP_M[$t68] = chr($t69 & 255); $__astroPHP_M[$t68 + 1] = chr(($t69 >> 8) & 255); $__astroPHP_M[$t68 + 2] = chr(($t69 >> 16) & 255); $__astroPHP_M[$t68 + 3] = chr(($t69 >> 24) & 255);
$t70 = ($l11 === $l12);
if ($t70) { break 1; }
$l13 = 4294967295;
do {
$l14 = ($l8 + (($l11 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t71 = $l14 + 8; if ($t71 < 0 || $t71 + 4 > $__astroPHP_N) __oob($t71);
$l11 = unpack('V', $__astroPHP_M, $t71)[1];
$t72 = (((($l11 ^ 55296) + 4293853184) & 0xFFFFFFFF) < 4293855232);
if ($t72) { break 1; }
$l13 = ((($l11 > 96)) ? ((int)(($l11 < 103))) : ((($l11 > 64)) ? ((int)(($l11 < 71))) : ((int)(((($l11 + 4294967248) & 0xFFFFFFFF) < 10))))) ? $l11 : 4294967295;
} while (false);
$l11 = $l13;
$t73 = ($l11 === 4294967295);
if ($t73) { break 1; }
$l13 = (($l11 > 57)) ? ((((($l11 + 4294967231) & 0xFFFFFFFF) & 4294967263) + 10) & 0xFFFFFFFF) : (($l11 + 4294967248) & 0xFFFFFFFF);
$t74 = ($l13 > 15);
if ($t74) { break 1; }
$t75 = $l14 + 4; if ($t75 < 0 || $t75 + 4 > $__astroPHP_N) __oob($t75);
$t76 = $l1 + 24; $t77 = unpack('V', $__astroPHP_M, $t75)[1]; if ($t76 < 0 || $t76 + 4 > $__astroPHP_N) __oob($t76);
$__astroPHP_M[$t76] = chr($t77 & 255); $__astroPHP_M[$t76 + 1] = chr(($t77 >> 8) & 255); $__astroPHP_M[$t76 + 2] = chr(($t77 >> 16) & 255); $__astroPHP_M[$t76 + 3] = chr(($t77 >> 24) & 255);
$l11 = ($l2 + 2) & 0xFFFFFFFF;
$t78 = $l1 + 20; $t79 = $l11; if ($t78 < 0 || $t78 + 4 > $__astroPHP_N) __oob($t78);
$__astroPHP_M[$t78] = chr($t79 & 255); $__astroPHP_M[$t78 + 1] = chr(($t79 >> 8) & 255); $__astroPHP_M[$t78 + 2] = chr(($t79 >> 16) & 255); $__astroPHP_M[$t78 + 3] = chr(($t79 >> 24) & 255);
$t80 = ($l11 === $l12);
if ($t80) { break 1; }
$l14 = 4294967295;
do {
$l15 = ($l8 + (($l11 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t81 = $l15 + 8; if ($t81 < 0 || $t81 + 4 > $__astroPHP_N) __oob($t81);
$l11 = unpack('V', $__astroPHP_M, $t81)[1];
$t82 = (((($l11 ^ 55296) + 4293853184) & 0xFFFFFFFF) < 4293855232);
if ($t82) { break 1; }
$l14 = ((($l11 > 96)) ? ((int)(($l11 < 103))) : ((($l11 > 64)) ? ((int)(($l11 < 71))) : ((int)(((($l11 + 4294967248) & 0xFFFFFFFF) < 10))))) ? $l11 : 4294967295;
} while (false);
$l11 = $l14;
$t83 = ($l11 === 4294967295);
if ($t83) { break 1; }
$l14 = (($l11 > 57)) ? ((((($l11 + 4294967231) & 0xFFFFFFFF) & 4294967263) + 10) & 0xFFFFFFFF) : (($l11 + 4294967248) & 0xFFFFFFFF);
$t84 = ($l14 > 15);
if ($t84) { break 1; }
$t85 = $l15 + 4; if ($t85 < 0 || $t85 + 4 > $__astroPHP_N) __oob($t85);
$t86 = $l1 + 24; $t87 = unpack('V', $__astroPHP_M, $t85)[1]; if ($t86 < 0 || $t86 + 4 > $__astroPHP_N) __oob($t86);
$__astroPHP_M[$t86] = chr($t87 & 255); $__astroPHP_M[$t86 + 1] = chr(($t87 >> 8) & 255); $__astroPHP_M[$t86 + 2] = chr(($t87 >> 16) & 255); $__astroPHP_M[$t86 + 3] = chr(($t87 >> 24) & 255);
$l11 = ($l2 + 3) & 0xFFFFFFFF;
$t88 = $l1 + 20; $t89 = $l11; if ($t88 < 0 || $t88 + 4 > $__astroPHP_N) __oob($t88);
$__astroPHP_M[$t88] = chr($t89 & 255); $__astroPHP_M[$t88 + 1] = chr(($t89 >> 8) & 255); $__astroPHP_M[$t88 + 2] = chr(($t89 >> 16) & 255); $__astroPHP_M[$t88 + 3] = chr(($t89 >> 24) & 255);
$t90 = ($l11 === $l12);
if ($t90) { break 1; }
$l15 = 4294967295;
do {
$l16 = ($l8 + (($l11 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t91 = $l16 + 8; if ($t91 < 0 || $t91 + 4 > $__astroPHP_N) __oob($t91);
$l11 = unpack('V', $__astroPHP_M, $t91)[1];
$t92 = (((($l11 ^ 55296) + 4293853184) & 0xFFFFFFFF) < 4293855232);
if ($t92) { break 1; }
$l15 = ((($l11 > 96)) ? ((int)(($l11 < 103))) : ((($l11 > 64)) ? ((int)(($l11 < 71))) : ((int)(((($l11 + 4294967248) & 0xFFFFFFFF) < 10))))) ? $l11 : 4294967295;
} while (false);
$l11 = $l15;
$t93 = ($l11 === 4294967295);
if ($t93) { break 1; }
$l11 = (($l11 > 57)) ? ((((($l11 + 4294967231) & 0xFFFFFFFF) & 4294967263) + 10) & 0xFFFFFFFF) : (($l11 + 4294967248) & 0xFFFFFFFF);
$t94 = ($l11 > 15);
if ($t94) { break 1; }
$t95 = $l16 + 4; if ($t95 < 0 || $t95 + 4 > $__astroPHP_N) __oob($t95);
$t96 = $l1 + 24; $t97 = unpack('V', $__astroPHP_M, $t95)[1]; if ($t96 < 0 || $t96 + 4 > $__astroPHP_N) __oob($t96);
$__astroPHP_M[$t96] = chr($t97 & 255); $__astroPHP_M[$t96 + 1] = chr(($t97 >> 8) & 255); $__astroPHP_M[$t96 + 2] = chr(($t97 >> 16) & 255); $__astroPHP_M[$t96 + 3] = chr(($t97 >> 24) & 255);
$t98 = $l1 + 20; $t99 = ($l2 + 4) & 0xFFFFFFFF; if ($t98 < 0 || $t98 + 4 > $__astroPHP_N) __oob($t98);
$__astroPHP_M[$t98] = chr($t99 & 255); $__astroPHP_M[$t98 + 1] = chr(($t99 >> 8) & 255); $__astroPHP_M[$t98 + 2] = chr(($t99 >> 16) & 255); $__astroPHP_M[$t98 + 3] = chr(($t99 >> 24) & 255);
$l11 = $l11 | ((($l14 | ((($l10 << (8 & 31)) & 0xFFFFFFFF) | (($l13 << (4 & 31)) & 0xFFFFFFFF))) << (4 & 31)) & 0xFFFFFFFF);
$l10 = 1;
break 2;
} while (false);
$t100 = $l1 + 24; $t101 = $l6; if ($t100 < 0 || $t100 + 4 > $__astroPHP_N) __oob($t100);
$__astroPHP_M[$t100] = chr($t101 & 255); $__astroPHP_M[$t100 + 1] = chr(($t101 >> 8) & 255); $__astroPHP_M[$t100 + 2] = chr(($t101 >> 16) & 255); $__astroPHP_M[$t100 + 3] = chr(($t101 >> 24) & 255);
$t102 = $l1 + 20; $t103 = $l2; if ($t102 < 0 || $t102 + 4 > $__astroPHP_N) __oob($t102);
$__astroPHP_M[$t102] = chr($t103 & 255); $__astroPHP_M[$t102 + 1] = chr(($t103 >> 8) & 255); $__astroPHP_M[$t102 + 2] = chr(($t103 >> 16) & 255); $__astroPHP_M[$t102 + 3] = chr(($t103 >> 24) & 255);
$l10 = 0;
} while (false);
$l11 = $l11;
$t104 = ($l10 === 0);
if ($t104) { break 4; }
$t105 = (($l11 & 4294966272) !== 55296);
if ($t105) { break 4; }
$t106 = $l1 + 20; if ($t106 < 0 || $t106 + 4 > $__astroPHP_N) __oob($t106);
$l10 = unpack('V', $__astroPHP_M, $t106)[1];
$t107 = ($l10 >= $l5);
if ($t107) { break 4; }
$t108 = (($l8 + (($l10 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 8; if ($t108 < 0 || $t108 + 4 > $__astroPHP_N) __oob($t108);
$t109 = ((unpack('V', $__astroPHP_M, $t108)[1]) !== 92);
if ($t109) { break 4; }
$l13 = ($l10 + 1) & 0xFFFFFFFF;
$t110 = ($l13 >= $l5);
if ($t110) { break 4; }
$l13 = ($l8 + (($l13 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t111 = $l13 + 8; if ($t111 < 0 || $t111 + 4 > $__astroPHP_N) __oob($t111);
$t112 = ((unpack('V', $__astroPHP_M, $t111)[1]) !== 117);
if ($t112) { break 4; }
$t113 = $l13 + 4; if ($t113 < 0 || $t113 + 4 > $__astroPHP_N) __oob($t113);
$l15 = unpack('V', $__astroPHP_M, $t113)[1];
$t114 = $l1 + 24; $t115 = $l15; if ($t114 < 0 || $t114 + 4 > $__astroPHP_N) __oob($t114);
$__astroPHP_M[$t114] = chr($t115 & 255); $__astroPHP_M[$t114 + 1] = chr(($t115 >> 8) & 255); $__astroPHP_M[$t114 + 2] = chr(($t115 >> 16) & 255); $__astroPHP_M[$t114 + 3] = chr(($t115 >> 24) & 255);
$l13 = ($l10 + 2) & 0xFFFFFFFF;
$t116 = $l1 + 20; $t117 = $l13; if ($t116 < 0 || $t116 + 4 > $__astroPHP_N) __oob($t116);
$__astroPHP_M[$t116] = chr($t117 & 255); $__astroPHP_M[$t116 + 1] = chr(($t117 >> 8) & 255); $__astroPHP_M[$t116 + 2] = chr(($t117 >> 16) & 255); $__astroPHP_M[$t116 + 3] = chr(($t117 >> 24) & 255);
$t118 = ($l13 === $l5);
if ($t118) { break 2; }
$l16 = 4294967295;
do {
$l17 = ($l8 + (($l13 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t119 = $l17 + 8; if ($t119 < 0 || $t119 + 4 > $__astroPHP_N) __oob($t119);
$l14 = unpack('V', $__astroPHP_M, $t119)[1];
$t120 = (((($l14 ^ 55296) + 4293853184) & 0xFFFFFFFF) < 4293855232);
if ($t120) { break 1; }
$l16 = ((($l14 > 96)) ? ((int)(($l14 < 103))) : ((($l14 > 64)) ? ((int)(($l14 < 71))) : ((int)(((($l14 + 4294967248) & 0xFFFFFFFF) < 10))))) ? $l14 : 4294967295;
} while (false);
$l14 = $l16;
$t121 = ($l14 === 4294967295);
if ($t121) { break 2; }
$l16 = (($l14 > 57)) ? ((((($l14 + 4294967231) & 0xFFFFFFFF) & 4294967263) + 10) & 0xFFFFFFFF) : (($l14 + 4294967248) & 0xFFFFFFFF);
$t122 = ($l16 > 15);
if ($t122) { break 2; }
$t123 = $l17 + 4; if ($t123 < 0 || $t123 + 4 > $__astroPHP_N) __oob($t123);
$t124 = $l1 + 24; $t125 = unpack('V', $__astroPHP_M, $t123)[1]; if ($t124 < 0 || $t124 + 4 > $__astroPHP_N) __oob($t124);
$__astroPHP_M[$t124] = chr($t125 & 255); $__astroPHP_M[$t124 + 1] = chr(($t125 >> 8) & 255); $__astroPHP_M[$t124 + 2] = chr(($t125 >> 16) & 255); $__astroPHP_M[$t124 + 3] = chr(($t125 >> 24) & 255);
$l14 = ($l10 + 3) & 0xFFFFFFFF;
$t126 = $l1 + 20; $t127 = $l14; if ($t126 < 0 || $t126 + 4 > $__astroPHP_N) __oob($t126);
$__astroPHP_M[$t126] = chr($t127 & 255); $__astroPHP_M[$t126 + 1] = chr(($t127 >> 8) & 255); $__astroPHP_M[$t126 + 2] = chr(($t127 >> 16) & 255); $__astroPHP_M[$t126 + 3] = chr(($t127 >> 24) & 255);
$t128 = ($l14 === $l5);
if ($t128) { break 2; }
$l17 = 4294967295;
do {
$l18 = ($l8 + (($l14 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t129 = $l18 + 8; if ($t129 < 0 || $t129 + 4 > $__astroPHP_N) __oob($t129);
$l14 = unpack('V', $__astroPHP_M, $t129)[1];
$t130 = (((($l14 ^ 55296) + 4293853184) & 0xFFFFFFFF) < 4293855232);
if ($t130) { break 1; }
$l17 = ((($l14 > 96)) ? ((int)(($l14 < 103))) : ((($l14 > 64)) ? ((int)(($l14 < 71))) : ((int)(((($l14 + 4294967248) & 0xFFFFFFFF) < 10))))) ? $l14 : 4294967295;
} while (false);
$l14 = $l17;
$t131 = ($l14 === 4294967295);
if ($t131) { break 2; }
$l17 = (($l14 > 57)) ? ((((($l14 + 4294967231) & 0xFFFFFFFF) & 4294967263) + 10) & 0xFFFFFFFF) : (($l14 + 4294967248) & 0xFFFFFFFF);
$t132 = ($l17 > 15);
if ($t132) { break 2; }
$t133 = $l18 + 4; if ($t133 < 0 || $t133 + 4 > $__astroPHP_N) __oob($t133);
$t134 = $l1 + 24; $t135 = unpack('V', $__astroPHP_M, $t133)[1]; if ($t134 < 0 || $t134 + 4 > $__astroPHP_N) __oob($t134);
$__astroPHP_M[$t134] = chr($t135 & 255); $__astroPHP_M[$t134 + 1] = chr(($t135 >> 8) & 255); $__astroPHP_M[$t134 + 2] = chr(($t135 >> 16) & 255); $__astroPHP_M[$t134 + 3] = chr(($t135 >> 24) & 255);
$l14 = ($l10 + 4) & 0xFFFFFFFF;
$t136 = $l1 + 20; $t137 = $l14; if ($t136 < 0 || $t136 + 4 > $__astroPHP_N) __oob($t136);
$__astroPHP_M[$t136] = chr($t137 & 255); $__astroPHP_M[$t136 + 1] = chr(($t137 >> 8) & 255); $__astroPHP_M[$t136 + 2] = chr(($t137 >> 16) & 255); $__astroPHP_M[$t136 + 3] = chr(($t137 >> 24) & 255);
$t138 = ($l14 === $l5);
if ($t138) { break 2; }
$l18 = 4294967295;
do {
$l19 = ($l8 + (($l14 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t139 = $l19 + 8; if ($t139 < 0 || $t139 + 4 > $__astroPHP_N) __oob($t139);
$l14 = unpack('V', $__astroPHP_M, $t139)[1];
$t140 = (((($l14 ^ 55296) + 4293853184) & 0xFFFFFFFF) < 4293855232);
if ($t140) { break 1; }
$l18 = ((($l14 > 96)) ? ((int)(($l14 < 103))) : ((($l14 > 64)) ? ((int)(($l14 < 71))) : ((int)(((($l14 + 4294967248) & 0xFFFFFFFF) < 10))))) ? $l14 : 4294967295;
} while (false);
$l14 = $l18;
$t141 = ($l14 === 4294967295);
if ($t141) { break 2; }
$l18 = (($l14 > 57)) ? ((((($l14 + 4294967231) & 0xFFFFFFFF) & 4294967263) + 10) & 0xFFFFFFFF) : (($l14 + 4294967248) & 0xFFFFFFFF);
$t142 = ($l18 > 15);
if ($t142) { break 2; }
$t143 = $l19 + 4; if ($t143 < 0 || $t143 + 4 > $__astroPHP_N) __oob($t143);
$t144 = $l1 + 24; $t145 = unpack('V', $__astroPHP_M, $t143)[1]; if ($t144 < 0 || $t144 + 4 > $__astroPHP_N) __oob($t144);
$__astroPHP_M[$t144] = chr($t145 & 255); $__astroPHP_M[$t144 + 1] = chr(($t145 >> 8) & 255); $__astroPHP_M[$t144 + 2] = chr(($t145 >> 16) & 255); $__astroPHP_M[$t144 + 3] = chr(($t145 >> 24) & 255);
$l14 = ($l10 + 5) & 0xFFFFFFFF;
$t146 = $l1 + 20; $t147 = $l14; if ($t146 < 0 || $t146 + 4 > $__astroPHP_N) __oob($t146);
$__astroPHP_M[$t146] = chr($t147 & 255); $__astroPHP_M[$t146 + 1] = chr(($t147 >> 8) & 255); $__astroPHP_M[$t146 + 2] = chr(($t147 >> 16) & 255); $__astroPHP_M[$t146 + 3] = chr(($t147 >> 24) & 255);
$t148 = ($l14 === $l5);
if ($t148) { break 2; }
$l19 = 4294967295;
do {
$l14 = ($l8 + (($l14 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t149 = $l14 + 8; if ($t149 < 0 || $t149 + 4 > $__astroPHP_N) __oob($t149);
$l5 = unpack('V', $__astroPHP_M, $t149)[1];
$t150 = (((($l5 ^ 55296) + 4293853184) & 0xFFFFFFFF) < 4293855232);
if ($t150) { break 1; }
$l19 = ((($l5 > 96)) ? ((int)(($l5 < 103))) : ((($l5 > 64)) ? ((int)(($l5 < 71))) : ((int)(((($l5 + 4294967248) & 0xFFFFFFFF) < 10))))) ? $l5 : 4294967295;
} while (false);
$l5 = $l19;
$t151 = ($l5 === 4294967295);
if ($t151) { break 2; }
$l5 = (($l5 > 57)) ? ((((($l5 + 4294967231) & 0xFFFFFFFF) & 4294967263) + 10) & 0xFFFFFFFF) : (($l5 + 4294967248) & 0xFFFFFFFF);
$t152 = ($l5 > 15);
if ($t152) { break 2; }
$t153 = $l14 + 4; if ($t153 < 0 || $t153 + 4 > $__astroPHP_N) __oob($t153);
$t154 = $l1 + 24; $t155 = unpack('V', $__astroPHP_M, $t153)[1]; if ($t154 < 0 || $t154 + 4 > $__astroPHP_N) __oob($t154);
$__astroPHP_M[$t154] = chr($t155 & 255); $__astroPHP_M[$t154 + 1] = chr(($t155 >> 8) & 255); $__astroPHP_M[$t154 + 2] = chr(($t155 >> 16) & 255); $__astroPHP_M[$t154 + 3] = chr(($t155 >> 24) & 255);
$t156 = $l1 + 20; $t157 = ($l10 + 6) & 0xFFFFFFFF; if ($t156 < 0 || $t156 + 4 > $__astroPHP_N) __oob($t156);
$__astroPHP_M[$t156] = chr($t157 & 255); $__astroPHP_M[$t156 + 1] = chr(($t157 >> 8) & 255); $__astroPHP_M[$t156 + 2] = chr(($t157 >> 16) & 255); $__astroPHP_M[$t156 + 3] = chr(($t157 >> 24) & 255);
$l5 = $l5 | ((($l18 | ((($l16 << (8 & 31)) & 0xFFFFFFFF) | (($l17 << (4 & 31)) & 0xFFFFFFFF))) << (4 & 31)) & 0xFFFFFFFF);
$l10 = 1;
break 3;
} while (false);
$t158 = $l1 + 24; $t159 = $l8; if ($t158 < 0 || $t158 + 4 > $__astroPHP_N) __oob($t158);
$__astroPHP_M[$t158] = chr($t159 & 255); $__astroPHP_M[$t158 + 1] = chr(($t159 >> 8) & 255); $__astroPHP_M[$t158 + 2] = chr(($t159 >> 16) & 255); $__astroPHP_M[$t158 + 3] = chr(($t159 >> 24) & 255);
$t160 = $l1 + 20; $t161 = $l2; if ($t160 < 0 || $t160 + 4 > $__astroPHP_N) __oob($t160);
$__astroPHP_M[$t160] = chr($t161 & 255); $__astroPHP_M[$t160 + 1] = chr(($t161 >> 8) & 255); $__astroPHP_M[$t160 + 2] = chr(($t161 >> 16) & 255); $__astroPHP_M[$t160 + 3] = chr(($t161 >> 24) & 255);
$t162 = 0;
if ($t162) { break 4; }
break 6;
} while (false);
$t163 = $l1 + 24; $t164 = $l15; if ($t163 < 0 || $t163 + 4 > $__astroPHP_N) __oob($t163);
$__astroPHP_M[$t163] = chr($t164 & 255); $__astroPHP_M[$t163 + 1] = chr(($t164 >> 8) & 255); $__astroPHP_M[$t163 + 2] = chr(($t164 >> 16) & 255); $__astroPHP_M[$t163 + 3] = chr(($t164 >> 24) & 255);
$t165 = $l1 + 20; $t166 = $l13; if ($t165 < 0 || $t165 + 4 > $__astroPHP_N) __oob($t165);
$__astroPHP_M[$t165] = chr($t166 & 255); $__astroPHP_M[$t165 + 1] = chr(($t166 >> 8) & 255); $__astroPHP_M[$t165 + 2] = chr(($t166 >> 16) & 255); $__astroPHP_M[$t165 + 3] = chr(($t166 >> 24) & 255);
$l10 = 0;
} while (false);
$l5 = $l5;
$t167 = ($l10 === 0);
if ($t167) { break 1; }
$t168 = (($l5 & 4294966272) !== 56320);
if ($t168) { break 1; }
$t169 = $l0; $t170 = 1; if ($t169 < 0 || $t169 + 4 > $__astroPHP_N) __oob($t169);
$__astroPHP_M[$t169] = chr($t170 & 255); $__astroPHP_M[$t169 + 1] = chr(($t170 >> 8) & 255); $__astroPHP_M[$t169 + 2] = chr(($t170 >> 16) & 255); $__astroPHP_M[$t169 + 3] = chr(($t170 >> 24) & 255);
$t171 = $l0 + 4; $t172 = ((((($l11 << (10 & 31)) & 0xFFFFFFFF) + $l5) & 0xFFFFFFFF) + 4238353408) & 0xFFFFFFFF; if ($t171 < 0 || $t171 + 4 > $__astroPHP_N) __oob($t171);
$__astroPHP_M[$t171] = chr($t172 & 255); $__astroPHP_M[$t171 + 1] = chr(($t172 >> 8) & 255); $__astroPHP_M[$t171 + 2] = chr(($t172 >> 16) & 255); $__astroPHP_M[$t171 + 3] = chr(($t172 >> 24) & 255);
break 7;
} while (false);
$t173 = $l1 + 24; $t174 = $l6; if ($t173 < 0 || $t173 + 4 > $__astroPHP_N) __oob($t173);
$__astroPHP_M[$t173] = chr($t174 & 255); $__astroPHP_M[$t173 + 1] = chr(($t174 >> 8) & 255); $__astroPHP_M[$t173 + 2] = chr(($t174 >> 16) & 255); $__astroPHP_M[$t173 + 3] = chr(($t174 >> 24) & 255);
$t175 = $l1 + 20; $t176 = $l2; if ($t175 < 0 || $t175 + 4 > $__astroPHP_N) __oob($t175);
$__astroPHP_M[$t175] = chr($t176 & 255); $__astroPHP_M[$t175 + 1] = chr(($t176 >> 8) & 255); $__astroPHP_M[$t175 + 2] = chr(($t176 >> 16) & 255); $__astroPHP_M[$t175 + 3] = chr(($t176 >> 24) & 255);
do {
do {
$t177 = $l9;
if ($t177) { break 1; }
$l11 = 4294967295;
do {
$l10 = ($l8 + (($l2 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t178 = $l10 + 8; if ($t178 < 0 || $t178 + 4 > $__astroPHP_N) __oob($t178);
$l5 = unpack('V', $__astroPHP_M, $t178)[1];
$t179 = (((($l5 ^ 55296) + 4293853184) & 0xFFFFFFFF) < 4293855232);
if ($t179) { break 1; }
$l11 = ((($l5 > 96)) ? ((int)(($l5 < 103))) : ((($l5 > 64)) ? ((int)(($l5 < 71))) : ((int)(((($l5 + 4294967248) & 0xFFFFFFFF) < 10))))) ? $l5 : 4294967295;
} while (false);
$l5 = $l11;
$t180 = ($l5 === 4294967295);
if ($t180) { break 1; }
$l11 = (($l5 > 57)) ? ((((($l5 + 4294967231) & 0xFFFFFFFF) & 4294967263) + 10) & 0xFFFFFFFF) : (($l5 + 4294967248) & 0xFFFFFFFF);
$t181 = ($l11 > 15);
if ($t181) { break 1; }
$t182 = $l10 + 4; if ($t182 < 0 || $t182 + 4 > $__astroPHP_N) __oob($t182);
$t183 = $l1 + 24; $t184 = unpack('V', $__astroPHP_M, $t182)[1]; if ($t183 < 0 || $t183 + 4 > $__astroPHP_N) __oob($t183);
$__astroPHP_M[$t183] = chr($t184 & 255); $__astroPHP_M[$t183 + 1] = chr(($t184 >> 8) & 255); $__astroPHP_M[$t183 + 2] = chr(($t184 >> 16) & 255); $__astroPHP_M[$t183 + 3] = chr(($t184 >> 24) & 255);
$l5 = ($l2 + 1) & 0xFFFFFFFF;
$t185 = $l1 + 20; $t186 = $l5; if ($t185 < 0 || $t185 + 4 > $__astroPHP_N) __oob($t185);
$__astroPHP_M[$t185] = chr($t186 & 255); $__astroPHP_M[$t185 + 1] = chr(($t186 >> 8) & 255); $__astroPHP_M[$t185 + 2] = chr(($t186 >> 16) & 255); $__astroPHP_M[$t185 + 3] = chr(($t186 >> 24) & 255);
$t187 = ($l5 === $l12);
if ($t187) { break 1; }
$l10 = 4294967295;
do {
$l13 = ($l8 + (($l5 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t188 = $l13 + 8; if ($t188 < 0 || $t188 + 4 > $__astroPHP_N) __oob($t188);
$l5 = unpack('V', $__astroPHP_M, $t188)[1];
$t189 = (((($l5 ^ 55296) + 4293853184) & 0xFFFFFFFF) < 4293855232);
if ($t189) { break 1; }
$l10 = ((($l5 > 96)) ? ((int)(($l5 < 103))) : ((($l5 > 64)) ? ((int)(($l5 < 71))) : ((int)(((($l5 + 4294967248) & 0xFFFFFFFF) < 10))))) ? $l5 : 4294967295;
} while (false);
$l5 = $l10;
$t190 = ($l5 === 4294967295);
if ($t190) { break 1; }
$l10 = (($l5 > 57)) ? ((((($l5 + 4294967231) & 0xFFFFFFFF) & 4294967263) + 10) & 0xFFFFFFFF) : (($l5 + 4294967248) & 0xFFFFFFFF);
$t191 = ($l10 > 15);
if ($t191) { break 1; }
$t192 = $l13 + 4; if ($t192 < 0 || $t192 + 4 > $__astroPHP_N) __oob($t192);
$t193 = $l1 + 24; $t194 = unpack('V', $__astroPHP_M, $t192)[1]; if ($t193 < 0 || $t193 + 4 > $__astroPHP_N) __oob($t193);
$__astroPHP_M[$t193] = chr($t194 & 255); $__astroPHP_M[$t193 + 1] = chr(($t194 >> 8) & 255); $__astroPHP_M[$t193 + 2] = chr(($t194 >> 16) & 255); $__astroPHP_M[$t193 + 3] = chr(($t194 >> 24) & 255);
$l5 = ($l2 + 2) & 0xFFFFFFFF;
$t195 = $l1 + 20; $t196 = $l5; if ($t195 < 0 || $t195 + 4 > $__astroPHP_N) __oob($t195);
$__astroPHP_M[$t195] = chr($t196 & 255); $__astroPHP_M[$t195 + 1] = chr(($t196 >> 8) & 255); $__astroPHP_M[$t195 + 2] = chr(($t196 >> 16) & 255); $__astroPHP_M[$t195 + 3] = chr(($t196 >> 24) & 255);
$t197 = ($l5 === $l12);
if ($t197) { break 1; }
$l13 = 4294967295;
do {
$l14 = ($l8 + (($l5 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t198 = $l14 + 8; if ($t198 < 0 || $t198 + 4 > $__astroPHP_N) __oob($t198);
$l5 = unpack('V', $__astroPHP_M, $t198)[1];
$t199 = (((($l5 ^ 55296) + 4293853184) & 0xFFFFFFFF) < 4293855232);
if ($t199) { break 1; }
$l13 = ((($l5 > 96)) ? ((int)(($l5 < 103))) : ((($l5 > 64)) ? ((int)(($l5 < 71))) : ((int)(((($l5 + 4294967248) & 0xFFFFFFFF) < 10))))) ? $l5 : 4294967295;
} while (false);
$l5 = $l13;
$t200 = ($l5 === 4294967295);
if ($t200) { break 1; }
$l13 = (($l5 > 57)) ? ((((($l5 + 4294967231) & 0xFFFFFFFF) & 4294967263) + 10) & 0xFFFFFFFF) : (($l5 + 4294967248) & 0xFFFFFFFF);
$t201 = ($l13 > 15);
if ($t201) { break 1; }
$t202 = $l14 + 4; if ($t202 < 0 || $t202 + 4 > $__astroPHP_N) __oob($t202);
$t203 = $l1 + 24; $t204 = unpack('V', $__astroPHP_M, $t202)[1]; if ($t203 < 0 || $t203 + 4 > $__astroPHP_N) __oob($t203);
$__astroPHP_M[$t203] = chr($t204 & 255); $__astroPHP_M[$t203 + 1] = chr(($t204 >> 8) & 255); $__astroPHP_M[$t203 + 2] = chr(($t204 >> 16) & 255); $__astroPHP_M[$t203 + 3] = chr(($t204 >> 24) & 255);
$l5 = ($l2 + 3) & 0xFFFFFFFF;
$t205 = $l1 + 20; $t206 = $l5; if ($t205 < 0 || $t205 + 4 > $__astroPHP_N) __oob($t205);
$__astroPHP_M[$t205] = chr($t206 & 255); $__astroPHP_M[$t205 + 1] = chr(($t206 >> 8) & 255); $__astroPHP_M[$t205 + 2] = chr(($t206 >> 16) & 255); $__astroPHP_M[$t205 + 3] = chr(($t206 >> 24) & 255);
$t207 = ($l5 === $l12);
if ($t207) { break 1; }
$l14 = 4294967295;
do {
$l15 = ($l8 + (($l5 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t208 = $l15 + 8; if ($t208 < 0 || $t208 + 4 > $__astroPHP_N) __oob($t208);
$l5 = unpack('V', $__astroPHP_M, $t208)[1];
$t209 = (((($l5 ^ 55296) + 4293853184) & 0xFFFFFFFF) < 4293855232);
if ($t209) { break 1; }
$l14 = ((($l5 > 96)) ? ((int)(($l5 < 103))) : ((($l5 > 64)) ? ((int)(($l5 < 71))) : ((int)(((($l5 + 4294967248) & 0xFFFFFFFF) < 10))))) ? $l5 : 4294967295;
} while (false);
$l5 = $l14;
$t210 = ($l5 === 4294967295);
if ($t210) { break 1; }
$l5 = (($l5 > 57)) ? ((((($l5 + 4294967231) & 0xFFFFFFFF) & 4294967263) + 10) & 0xFFFFFFFF) : (($l5 + 4294967248) & 0xFFFFFFFF);
$t211 = ($l5 > 15);
if ($t211) { break 1; }
$t212 = $l15 + 4; if ($t212 < 0 || $t212 + 4 > $__astroPHP_N) __oob($t212);
$t213 = $l1 + 24; $t214 = unpack('V', $__astroPHP_M, $t212)[1]; if ($t213 < 0 || $t213 + 4 > $__astroPHP_N) __oob($t213);
$__astroPHP_M[$t213] = chr($t214 & 255); $__astroPHP_M[$t213 + 1] = chr(($t214 >> 8) & 255); $__astroPHP_M[$t213 + 2] = chr(($t214 >> 16) & 255); $__astroPHP_M[$t213 + 3] = chr(($t214 >> 24) & 255);
$t215 = $l1 + 20; $t216 = ($l2 + 4) & 0xFFFFFFFF; if ($t215 < 0 || $t215 + 4 > $__astroPHP_N) __oob($t215);
$__astroPHP_M[$t215] = chr($t216 & 255); $__astroPHP_M[$t215 + 1] = chr(($t216 >> 8) & 255); $__astroPHP_M[$t215 + 2] = chr(($t216 >> 16) & 255); $__astroPHP_M[$t215 + 3] = chr(($t216 >> 24) & 255);
$l5 = $l5 | ((($l13 | ((($l11 << (8 & 31)) & 0xFFFFFFFF) | (($l10 << (4 & 31)) & 0xFFFFFFFF))) << (4 & 31)) & 0xFFFFFFFF);
$l11 = 1;
break 2;
} while (false);
$t217 = $l1 + 24; $t218 = $l6; if ($t217 < 0 || $t217 + 4 > $__astroPHP_N) __oob($t217);
$__astroPHP_M[$t217] = chr($t218 & 255); $__astroPHP_M[$t217 + 1] = chr(($t218 >> 8) & 255); $__astroPHP_M[$t217 + 2] = chr(($t218 >> 16) & 255); $__astroPHP_M[$t217 + 3] = chr(($t218 >> 24) & 255);
$t219 = $l1 + 20; $t220 = $l2; if ($t219 < 0 || $t219 + 4 > $__astroPHP_N) __oob($t219);
$__astroPHP_M[$t219] = chr($t220 & 255); $__astroPHP_M[$t219 + 1] = chr(($t220 >> 8) & 255); $__astroPHP_M[$t219 + 2] = chr(($t220 >> 16) & 255); $__astroPHP_M[$t219 + 3] = chr(($t220 >> 24) & 255);
$l11 = 0;
} while (false);
$l5 = $l5;
do {
$t221 = ($l11 === 0);
if ($t221) { break 1; }
$t222 = (($l5 & 4294966272) !== 55296);
if ($t222) { break 1; }
$t223 = $l0 + 4; $t224 = $l5; if ($t223 < 0 || $t223 + 4 > $__astroPHP_N) __oob($t223);
$__astroPHP_M[$t223] = chr($t224 & 255); $__astroPHP_M[$t223 + 1] = chr(($t224 >> 8) & 255); $__astroPHP_M[$t223 + 2] = chr(($t224 >> 16) & 255); $__astroPHP_M[$t223 + 3] = chr(($t224 >> 24) & 255);
$t225 = $l0; $t226 = 1; if ($t225 < 0 || $t225 + 4 > $__astroPHP_N) __oob($t225);
$__astroPHP_M[$t225] = chr($t226 & 255); $__astroPHP_M[$t225 + 1] = chr(($t226 >> 8) & 255); $__astroPHP_M[$t225 + 2] = chr(($t226 >> 16) & 255); $__astroPHP_M[$t225 + 3] = chr(($t226 >> 24) & 255);
break 7;
} while (false);
$t227 = $l1 + 24; $t228 = $l6; if ($t227 < 0 || $t227 + 4 > $__astroPHP_N) __oob($t227);
$__astroPHP_M[$t227] = chr($t228 & 255); $__astroPHP_M[$t227 + 1] = chr(($t228 >> 8) & 255); $__astroPHP_M[$t227 + 2] = chr(($t228 >> 16) & 255); $__astroPHP_M[$t227 + 3] = chr(($t228 >> 24) & 255);
$t229 = $l1 + 20; $t230 = $l2; if ($t229 < 0 || $t229 + 4 > $__astroPHP_N) __oob($t229);
$__astroPHP_M[$t229] = chr($t230 & 255); $__astroPHP_M[$t229 + 1] = chr(($t230 >> 8) & 255); $__astroPHP_M[$t229 + 2] = chr(($t230 >> 16) & 255); $__astroPHP_M[$t229 + 3] = chr(($t230 >> 24) & 255);
do {
do {
$t231 = $l9;
if ($t231) { break 1; }
$l11 = 4294967295;
do {
$l10 = ($l8 + (($l2 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t232 = $l10 + 8; if ($t232 < 0 || $t232 + 4 > $__astroPHP_N) __oob($t232);
$l5 = unpack('V', $__astroPHP_M, $t232)[1];
$t233 = (((($l5 ^ 55296) + 4293853184) & 0xFFFFFFFF) < 4293855232);
if ($t233) { break 1; }
$l11 = ((($l5 > 96)) ? ((int)(($l5 < 103))) : ((($l5 > 64)) ? ((int)(($l5 < 71))) : ((int)(((($l5 + 4294967248) & 0xFFFFFFFF) < 10))))) ? $l5 : 4294967295;
} while (false);
$l5 = $l11;
$t234 = ($l5 === 4294967295);
if ($t234) { break 1; }
$l11 = (($l5 > 57)) ? ((((($l5 + 4294967231) & 0xFFFFFFFF) & 4294967263) + 10) & 0xFFFFFFFF) : (($l5 + 4294967248) & 0xFFFFFFFF);
$t235 = ($l11 > 15);
if ($t235) { break 1; }
$t236 = $l10 + 4; if ($t236 < 0 || $t236 + 4 > $__astroPHP_N) __oob($t236);
$t237 = $l1 + 24; $t238 = unpack('V', $__astroPHP_M, $t236)[1]; if ($t237 < 0 || $t237 + 4 > $__astroPHP_N) __oob($t237);
$__astroPHP_M[$t237] = chr($t238 & 255); $__astroPHP_M[$t237 + 1] = chr(($t238 >> 8) & 255); $__astroPHP_M[$t237 + 2] = chr(($t238 >> 16) & 255); $__astroPHP_M[$t237 + 3] = chr(($t238 >> 24) & 255);
$l5 = ($l2 + 1) & 0xFFFFFFFF;
$t239 = $l1 + 20; $t240 = $l5; if ($t239 < 0 || $t239 + 4 > $__astroPHP_N) __oob($t239);
$__astroPHP_M[$t239] = chr($t240 & 255); $__astroPHP_M[$t239 + 1] = chr(($t240 >> 8) & 255); $__astroPHP_M[$t239 + 2] = chr(($t240 >> 16) & 255); $__astroPHP_M[$t239 + 3] = chr(($t240 >> 24) & 255);
$t241 = ($l5 === $l12);
if ($t241) { break 1; }
$l10 = 4294967295;
do {
$l13 = ($l8 + (($l5 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t242 = $l13 + 8; if ($t242 < 0 || $t242 + 4 > $__astroPHP_N) __oob($t242);
$l5 = unpack('V', $__astroPHP_M, $t242)[1];
$t243 = (((($l5 ^ 55296) + 4293853184) & 0xFFFFFFFF) < 4293855232);
if ($t243) { break 1; }
$l10 = ((($l5 > 96)) ? ((int)(($l5 < 103))) : ((($l5 > 64)) ? ((int)(($l5 < 71))) : ((int)(((($l5 + 4294967248) & 0xFFFFFFFF) < 10))))) ? $l5 : 4294967295;
} while (false);
$l5 = $l10;
$t244 = ($l5 === 4294967295);
if ($t244) { break 1; }
$l10 = (($l5 > 57)) ? ((((($l5 + 4294967231) & 0xFFFFFFFF) & 4294967263) + 10) & 0xFFFFFFFF) : (($l5 + 4294967248) & 0xFFFFFFFF);
$t245 = ($l10 > 15);
if ($t245) { break 1; }
$t246 = $l13 + 4; if ($t246 < 0 || $t246 + 4 > $__astroPHP_N) __oob($t246);
$t247 = $l1 + 24; $t248 = unpack('V', $__astroPHP_M, $t246)[1]; if ($t247 < 0 || $t247 + 4 > $__astroPHP_N) __oob($t247);
$__astroPHP_M[$t247] = chr($t248 & 255); $__astroPHP_M[$t247 + 1] = chr(($t248 >> 8) & 255); $__astroPHP_M[$t247 + 2] = chr(($t248 >> 16) & 255); $__astroPHP_M[$t247 + 3] = chr(($t248 >> 24) & 255);
$l5 = ($l2 + 2) & 0xFFFFFFFF;
$t249 = $l1 + 20; $t250 = $l5; if ($t249 < 0 || $t249 + 4 > $__astroPHP_N) __oob($t249);
$__astroPHP_M[$t249] = chr($t250 & 255); $__astroPHP_M[$t249 + 1] = chr(($t250 >> 8) & 255); $__astroPHP_M[$t249 + 2] = chr(($t250 >> 16) & 255); $__astroPHP_M[$t249 + 3] = chr(($t250 >> 24) & 255);
$t251 = ($l5 === $l12);
if ($t251) { break 1; }
$l13 = 4294967295;
do {
$l14 = ($l8 + (($l5 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t252 = $l14 + 8; if ($t252 < 0 || $t252 + 4 > $__astroPHP_N) __oob($t252);
$l5 = unpack('V', $__astroPHP_M, $t252)[1];
$t253 = (((($l5 ^ 55296) + 4293853184) & 0xFFFFFFFF) < 4293855232);
if ($t253) { break 1; }
$l13 = ((($l5 > 96)) ? ((int)(($l5 < 103))) : ((($l5 > 64)) ? ((int)(($l5 < 71))) : ((int)(((($l5 + 4294967248) & 0xFFFFFFFF) < 10))))) ? $l5 : 4294967295;
} while (false);
$l5 = $l13;
$t254 = ($l5 === 4294967295);
if ($t254) { break 1; }
$l13 = (($l5 > 57)) ? ((((($l5 + 4294967231) & 0xFFFFFFFF) & 4294967263) + 10) & 0xFFFFFFFF) : (($l5 + 4294967248) & 0xFFFFFFFF);
$t255 = ($l13 > 15);
if ($t255) { break 1; }
$t256 = $l14 + 4; if ($t256 < 0 || $t256 + 4 > $__astroPHP_N) __oob($t256);
$t257 = $l1 + 24; $t258 = unpack('V', $__astroPHP_M, $t256)[1]; if ($t257 < 0 || $t257 + 4 > $__astroPHP_N) __oob($t257);
$__astroPHP_M[$t257] = chr($t258 & 255); $__astroPHP_M[$t257 + 1] = chr(($t258 >> 8) & 255); $__astroPHP_M[$t257 + 2] = chr(($t258 >> 16) & 255); $__astroPHP_M[$t257 + 3] = chr(($t258 >> 24) & 255);
$l5 = ($l2 + 3) & 0xFFFFFFFF;
$t259 = $l1 + 20; $t260 = $l5; if ($t259 < 0 || $t259 + 4 > $__astroPHP_N) __oob($t259);
$__astroPHP_M[$t259] = chr($t260 & 255); $__astroPHP_M[$t259 + 1] = chr(($t260 >> 8) & 255); $__astroPHP_M[$t259 + 2] = chr(($t260 >> 16) & 255); $__astroPHP_M[$t259 + 3] = chr(($t260 >> 24) & 255);
$t261 = ($l5 === $l12);
if ($t261) { break 1; }
$l14 = 4294967295;
do {
$l15 = ($l8 + (($l5 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t262 = $l15 + 8; if ($t262 < 0 || $t262 + 4 > $__astroPHP_N) __oob($t262);
$l5 = unpack('V', $__astroPHP_M, $t262)[1];
$t263 = (((($l5 ^ 55296) + 4293853184) & 0xFFFFFFFF) < 4293855232);
if ($t263) { break 1; }
$l14 = ((($l5 > 96)) ? ((int)(($l5 < 103))) : ((($l5 > 64)) ? ((int)(($l5 < 71))) : ((int)(((($l5 + 4294967248) & 0xFFFFFFFF) < 10))))) ? $l5 : 4294967295;
} while (false);
$l5 = $l14;
$t264 = ($l5 === 4294967295);
if ($t264) { break 1; }
$l5 = (($l5 > 57)) ? ((((($l5 + 4294967231) & 0xFFFFFFFF) & 4294967263) + 10) & 0xFFFFFFFF) : (($l5 + 4294967248) & 0xFFFFFFFF);
$t265 = ($l5 > 15);
if ($t265) { break 1; }
$t266 = $l15 + 4; if ($t266 < 0 || $t266 + 4 > $__astroPHP_N) __oob($t266);
$t267 = $l1 + 24; $t268 = unpack('V', $__astroPHP_M, $t266)[1]; if ($t267 < 0 || $t267 + 4 > $__astroPHP_N) __oob($t267);
$__astroPHP_M[$t267] = chr($t268 & 255); $__astroPHP_M[$t267 + 1] = chr(($t268 >> 8) & 255); $__astroPHP_M[$t267 + 2] = chr(($t268 >> 16) & 255); $__astroPHP_M[$t267 + 3] = chr(($t268 >> 24) & 255);
$t269 = $l1 + 20; $t270 = ($l2 + 4) & 0xFFFFFFFF; if ($t269 < 0 || $t269 + 4 > $__astroPHP_N) __oob($t269);
$__astroPHP_M[$t269] = chr($t270 & 255); $__astroPHP_M[$t269 + 1] = chr(($t270 >> 8) & 255); $__astroPHP_M[$t269 + 2] = chr(($t270 >> 16) & 255); $__astroPHP_M[$t269 + 3] = chr(($t270 >> 24) & 255);
$l5 = $l5 | ((($l13 | ((($l11 << (8 & 31)) & 0xFFFFFFFF) | (($l10 << (4 & 31)) & 0xFFFFFFFF))) << (4 & 31)) & 0xFFFFFFFF);
$l11 = 1;
break 2;
} while (false);
$t271 = $l1 + 24; $t272 = $l6; if ($t271 < 0 || $t271 + 4 > $__astroPHP_N) __oob($t271);
$__astroPHP_M[$t271] = chr($t272 & 255); $__astroPHP_M[$t271 + 1] = chr(($t272 >> 8) & 255); $__astroPHP_M[$t271 + 2] = chr(($t272 >> 16) & 255); $__astroPHP_M[$t271 + 3] = chr(($t272 >> 24) & 255);
$t273 = $l1 + 20; $t274 = $l2; if ($t273 < 0 || $t273 + 4 > $__astroPHP_N) __oob($t273);
$__astroPHP_M[$t273] = chr($t274 & 255); $__astroPHP_M[$t273 + 1] = chr(($t274 >> 8) & 255); $__astroPHP_M[$t273 + 2] = chr(($t274 >> 16) & 255); $__astroPHP_M[$t273 + 3] = chr(($t274 >> 24) & 255);
$l11 = 0;
} while (false);
$l5 = $l5;
do {
$t275 = ($l11 === 0);
if ($t275) { break 1; }
$t276 = (($l5 & 4294966272) !== 56320);
if ($t276) { break 1; }
$t277 = $l0 + 4; $t278 = $l5; if ($t277 < 0 || $t277 + 4 > $__astroPHP_N) __oob($t277);
$__astroPHP_M[$t277] = chr($t278 & 255); $__astroPHP_M[$t277 + 1] = chr(($t278 >> 8) & 255); $__astroPHP_M[$t277 + 2] = chr(($t278 >> 16) & 255); $__astroPHP_M[$t277 + 3] = chr(($t278 >> 24) & 255);
$t279 = $l0; $t280 = 1; if ($t279 < 0 || $t279 + 4 > $__astroPHP_N) __oob($t279);
$__astroPHP_M[$t279] = chr($t280 & 255); $__astroPHP_M[$t279 + 1] = chr(($t280 >> 8) & 255); $__astroPHP_M[$t279 + 2] = chr(($t280 >> 16) & 255); $__astroPHP_M[$t279 + 3] = chr(($t280 >> 24) & 255);
break 7;
} while (false);
$t281 = $l1 + 24; $t282 = $l6; if ($t281 < 0 || $t281 + 4 > $__astroPHP_N) __oob($t281);
$__astroPHP_M[$t281] = chr($t282 & 255); $__astroPHP_M[$t281 + 1] = chr(($t282 >> 8) & 255); $__astroPHP_M[$t281 + 2] = chr(($t282 >> 16) & 255); $__astroPHP_M[$t281 + 3] = chr(($t282 >> 24) & 255);
$t283 = $l1 + 20; $t284 = $l2; if ($t283 < 0 || $t283 + 4 > $__astroPHP_N) __oob($t283);
$__astroPHP_M[$t283] = chr($t284 & 255); $__astroPHP_M[$t283 + 1] = chr(($t284 >> 8) & 255); $__astroPHP_M[$t283 + 2] = chr(($t284 >> 16) & 255); $__astroPHP_M[$t283 + 3] = chr(($t284 >> 24) & 255);
$t285 = $l9;
if ($t285) { break 2; }
$l11 = 4294967295;
do {
$l10 = ($l8 + (($l2 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t286 = $l10 + 8; if ($t286 < 0 || $t286 + 4 > $__astroPHP_N) __oob($t286);
$l5 = unpack('V', $__astroPHP_M, $t286)[1];
$t287 = (((($l5 ^ 55296) + 4293853184) & 0xFFFFFFFF) < 4293855232);
if ($t287) { break 1; }
$l11 = ((($l5 > 96)) ? ((int)(($l5 < 103))) : ((($l5 > 64)) ? ((int)(($l5 < 71))) : ((int)(((($l5 + 4294967248) & 0xFFFFFFFF) < 10))))) ? $l5 : 4294967295;
} while (false);
$l5 = $l11;
$t288 = ($l5 === 4294967295);
if ($t288) { break 2; }
$l11 = (($l5 > 57)) ? ((((($l5 + 4294967231) & 0xFFFFFFFF) & 4294967263) + 10) & 0xFFFFFFFF) : (($l5 + 4294967248) & 0xFFFFFFFF);
$t289 = ($l11 > 15);
if ($t289) { break 2; }
$t290 = $l10 + 4; if ($t290 < 0 || $t290 + 4 > $__astroPHP_N) __oob($t290);
$t291 = $l1 + 24; $t292 = unpack('V', $__astroPHP_M, $t290)[1]; if ($t291 < 0 || $t291 + 4 > $__astroPHP_N) __oob($t291);
$__astroPHP_M[$t291] = chr($t292 & 255); $__astroPHP_M[$t291 + 1] = chr(($t292 >> 8) & 255); $__astroPHP_M[$t291 + 2] = chr(($t292 >> 16) & 255); $__astroPHP_M[$t291 + 3] = chr(($t292 >> 24) & 255);
$l5 = ($l2 + 1) & 0xFFFFFFFF;
$t293 = $l1 + 20; $t294 = $l5; if ($t293 < 0 || $t293 + 4 > $__astroPHP_N) __oob($t293);
$__astroPHP_M[$t293] = chr($t294 & 255); $__astroPHP_M[$t293 + 1] = chr(($t294 >> 8) & 255); $__astroPHP_M[$t293 + 2] = chr(($t294 >> 16) & 255); $__astroPHP_M[$t293 + 3] = chr(($t294 >> 24) & 255);
$t295 = ($l5 === $l12);
if ($t295) { break 2; }
$l10 = 4294967295;
do {
$l13 = ($l8 + (($l5 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t296 = $l13 + 8; if ($t296 < 0 || $t296 + 4 > $__astroPHP_N) __oob($t296);
$l5 = unpack('V', $__astroPHP_M, $t296)[1];
$t297 = (((($l5 ^ 55296) + 4293853184) & 0xFFFFFFFF) < 4293855232);
if ($t297) { break 1; }
$l10 = ((($l5 > 96)) ? ((int)(($l5 < 103))) : ((($l5 > 64)) ? ((int)(($l5 < 71))) : ((int)(((($l5 + 4294967248) & 0xFFFFFFFF) < 10))))) ? $l5 : 4294967295;
} while (false);
$l5 = $l10;
$t298 = ($l5 === 4294967295);
if ($t298) { break 2; }
$l10 = (($l5 > 57)) ? ((((($l5 + 4294967231) & 0xFFFFFFFF) & 4294967263) + 10) & 0xFFFFFFFF) : (($l5 + 4294967248) & 0xFFFFFFFF);
$t299 = ($l10 > 15);
if ($t299) { break 2; }
$t300 = $l13 + 4; if ($t300 < 0 || $t300 + 4 > $__astroPHP_N) __oob($t300);
$t301 = $l1 + 24; $t302 = unpack('V', $__astroPHP_M, $t300)[1]; if ($t301 < 0 || $t301 + 4 > $__astroPHP_N) __oob($t301);
$__astroPHP_M[$t301] = chr($t302 & 255); $__astroPHP_M[$t301 + 1] = chr(($t302 >> 8) & 255); $__astroPHP_M[$t301 + 2] = chr(($t302 >> 16) & 255); $__astroPHP_M[$t301 + 3] = chr(($t302 >> 24) & 255);
$l5 = ($l2 + 2) & 0xFFFFFFFF;
$t303 = $l1 + 20; $t304 = $l5; if ($t303 < 0 || $t303 + 4 > $__astroPHP_N) __oob($t303);
$__astroPHP_M[$t303] = chr($t304 & 255); $__astroPHP_M[$t303 + 1] = chr(($t304 >> 8) & 255); $__astroPHP_M[$t303 + 2] = chr(($t304 >> 16) & 255); $__astroPHP_M[$t303 + 3] = chr(($t304 >> 24) & 255);
$t305 = ($l5 === $l12);
if ($t305) { break 2; }
$l13 = 4294967295;
do {
$l14 = ($l8 + (($l5 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t306 = $l14 + 8; if ($t306 < 0 || $t306 + 4 > $__astroPHP_N) __oob($t306);
$l5 = unpack('V', $__astroPHP_M, $t306)[1];
$t307 = (((($l5 ^ 55296) + 4293853184) & 0xFFFFFFFF) < 4293855232);
if ($t307) { break 1; }
$l13 = ((($l5 > 96)) ? ((int)(($l5 < 103))) : ((($l5 > 64)) ? ((int)(($l5 < 71))) : ((int)(((($l5 + 4294967248) & 0xFFFFFFFF) < 10))))) ? $l5 : 4294967295;
} while (false);
$l5 = $l13;
$t308 = ($l5 === 4294967295);
if ($t308) { break 2; }
$l13 = (($l5 > 57)) ? ((((($l5 + 4294967231) & 0xFFFFFFFF) & 4294967263) + 10) & 0xFFFFFFFF) : (($l5 + 4294967248) & 0xFFFFFFFF);
$t309 = ($l13 > 15);
if ($t309) { break 2; }
$t310 = $l14 + 4; if ($t310 < 0 || $t310 + 4 > $__astroPHP_N) __oob($t310);
$t311 = $l1 + 24; $t312 = unpack('V', $__astroPHP_M, $t310)[1]; if ($t311 < 0 || $t311 + 4 > $__astroPHP_N) __oob($t311);
$__astroPHP_M[$t311] = chr($t312 & 255); $__astroPHP_M[$t311 + 1] = chr(($t312 >> 8) & 255); $__astroPHP_M[$t311 + 2] = chr(($t312 >> 16) & 255); $__astroPHP_M[$t311 + 3] = chr(($t312 >> 24) & 255);
$l5 = ($l2 + 3) & 0xFFFFFFFF;
$t313 = $l1 + 20; $t314 = $l5; if ($t313 < 0 || $t313 + 4 > $__astroPHP_N) __oob($t313);
$__astroPHP_M[$t313] = chr($t314 & 255); $__astroPHP_M[$t313 + 1] = chr(($t314 >> 8) & 255); $__astroPHP_M[$t313 + 2] = chr(($t314 >> 16) & 255); $__astroPHP_M[$t313 + 3] = chr(($t314 >> 24) & 255);
$t315 = ($l5 === $l12);
if ($t315) { break 2; }
$l12 = 4294967295;
do {
$l14 = ($l8 + (($l5 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t316 = $l14 + 8; if ($t316 < 0 || $t316 + 4 > $__astroPHP_N) __oob($t316);
$l5 = unpack('V', $__astroPHP_M, $t316)[1];
$t317 = (((($l5 ^ 55296) + 4293853184) & 0xFFFFFFFF) < 4293855232);
if ($t317) { break 1; }
$l12 = ((($l5 > 96)) ? ((int)(($l5 < 103))) : ((($l5 > 64)) ? ((int)(($l5 < 71))) : ((int)(((($l5 + 4294967248) & 0xFFFFFFFF) < 10))))) ? $l5 : 4294967295;
} while (false);
$l5 = $l12;
$t318 = ($l5 === 4294967295);
if ($t318) { break 2; }
$l5 = (($l5 > 57)) ? ((((($l5 + 4294967231) & 0xFFFFFFFF) & 4294967263) + 10) & 0xFFFFFFFF) : (($l5 + 4294967248) & 0xFFFFFFFF);
$t319 = ($l5 > 15);
if ($t319) { break 2; }
$t320 = $l14 + 4; if ($t320 < 0 || $t320 + 4 > $__astroPHP_N) __oob($t320);
$t321 = $l1 + 24; $t322 = unpack('V', $__astroPHP_M, $t320)[1]; if ($t321 < 0 || $t321 + 4 > $__astroPHP_N) __oob($t321);
$__astroPHP_M[$t321] = chr($t322 & 255); $__astroPHP_M[$t321 + 1] = chr(($t322 >> 8) & 255); $__astroPHP_M[$t321 + 2] = chr(($t322 >> 16) & 255); $__astroPHP_M[$t321 + 3] = chr(($t322 >> 24) & 255);
$t323 = $l1 + 20; $t324 = ($l2 + 4) & 0xFFFFFFFF; if ($t323 < 0 || $t323 + 4 > $__astroPHP_N) __oob($t323);
$__astroPHP_M[$t323] = chr($t324 & 255); $__astroPHP_M[$t323 + 1] = chr(($t324 >> 8) & 255); $__astroPHP_M[$t323 + 2] = chr(($t324 >> 16) & 255); $__astroPHP_M[$t323 + 3] = chr(($t324 >> 24) & 255);
$l5 = $l5 | ((($l13 | ((($l11 << (8 & 31)) & 0xFFFFFFFF) | (($l10 << (4 & 31)) & 0xFFFFFFFF))) << (4 & 31)) & 0xFFFFFFFF);
} while (false);
$t325 = $l0 + 4; $t326 = $l5; if ($t325 < 0 || $t325 + 4 > $__astroPHP_N) __oob($t325);
$__astroPHP_M[$t325] = chr($t326 & 255); $__astroPHP_M[$t325 + 1] = chr(($t326 >> 8) & 255); $__astroPHP_M[$t325 + 2] = chr(($t326 >> 16) & 255); $__astroPHP_M[$t325 + 3] = chr(($t326 >> 24) & 255);
$t327 = $l0; $t328 = 1; if ($t327 < 0 || $t327 + 4 > $__astroPHP_N) __oob($t327);
$__astroPHP_M[$t327] = chr($t328 & 255); $__astroPHP_M[$t327 + 1] = chr(($t328 >> 8) & 255); $__astroPHP_M[$t327 + 2] = chr(($t328 >> 16) & 255); $__astroPHP_M[$t327 + 3] = chr(($t328 >> 24) & 255);
break 5;
} while (false);
$t329 = $l1 + 24; $t330 = $l6; if ($t329 < 0 || $t329 + 4 > $__astroPHP_N) __oob($t329);
$__astroPHP_M[$t329] = chr($t330 & 255); $__astroPHP_M[$t329 + 1] = chr(($t330 >> 8) & 255); $__astroPHP_M[$t329 + 2] = chr(($t330 >> 16) & 255); $__astroPHP_M[$t329 + 3] = chr(($t330 >> 24) & 255);
$t331 = $l1 + 20; $t332 = $l2; if ($t331 < 0 || $t331 + 4 > $__astroPHP_N) __oob($t331);
$__astroPHP_M[$t331] = chr($t332 & 255); $__astroPHP_M[$t331 + 1] = chr(($t332 >> 8) & 255); $__astroPHP_M[$t331 + 2] = chr(($t332 >> 16) & 255); $__astroPHP_M[$t331 + 3] = chr(($t332 >> 24) & 255);
do {
$t333 = $l9;
if ($t333) { break 1; }
$l5 = ($l8 + (($l2 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t334 = $l5 + 8; if ($t334 < 0 || $t334 + 4 > $__astroPHP_N) __oob($t334);
$t335 = ((unpack('V', $__astroPHP_M, $t334)[1]) !== 123);
if ($t335) { break 1; }
$t336 = $l5 + 4; if ($t336 < 0 || $t336 + 4 > $__astroPHP_N) __oob($t336);
$t337 = $l1 + 24; $t338 = unpack('V', $__astroPHP_M, $t336)[1]; if ($t337 < 0 || $t337 + 4 > $__astroPHP_N) __oob($t337);
$__astroPHP_M[$t337] = chr($t338 & 255); $__astroPHP_M[$t337 + 1] = chr(($t338 >> 8) & 255); $__astroPHP_M[$t337 + 2] = chr(($t338 >> 16) & 255); $__astroPHP_M[$t337 + 3] = chr(($t338 >> 24) & 255);
$t339 = $l1 + 20; $t340 = ($l2 + 1) & 0xFFFFFFFF; if ($t339 < 0 || $t339 + 4 > $__astroPHP_N) __oob($t339);
$__astroPHP_M[$t339] = chr($t340 & 255); $__astroPHP_M[$t339 + 1] = chr(($t340 >> 8) & 255); $__astroPHP_M[$t339 + 2] = chr(($t340 >> 16) & 255); $__astroPHP_M[$t339 + 3] = chr(($t340 >> 24) & 255);
C1680::f1680(($l3 + 8) & 0xFFFFFFFF, $l1);
$t341 = $l3 + 12; if ($t341 < 0 || $t341 + 4 > $__astroPHP_N) __oob($t341);
$l5 = unpack('V', $__astroPHP_M, $t341)[1];
do {
$t342 = $l3 + 8; if ($t342 < 0 || $t342 + 4 > $__astroPHP_N) __oob($t342);
$l8 = unpack('V', $__astroPHP_M, $t342)[1];
$t343 = ($l8 !== 2);
if ($t343) { break 1; }
$t344 = $l0; $t345 = 2; if ($t344 < 0 || $t344 + 4 > $__astroPHP_N) __oob($t344);
$__astroPHP_M[$t344] = chr($t345 & 255); $__astroPHP_M[$t344 + 1] = chr(($t345 >> 8) & 255); $__astroPHP_M[$t344 + 2] = chr(($t345 >> 16) & 255); $__astroPHP_M[$t344 + 3] = chr(($t345 >> 24) & 255);
$t346 = $l0 + 4; $t347 = $l5; if ($t346 < 0 || $t346 + 4 > $__astroPHP_N) __oob($t346);
$__astroPHP_M[$t346] = chr($t347 & 255); $__astroPHP_M[$t346 + 1] = chr(($t347 >> 8) & 255); $__astroPHP_M[$t346 + 2] = chr(($t347 >> 16) & 255); $__astroPHP_M[$t346 + 3] = chr(($t347 >> 24) & 255);
break 6;
} while (false);
$l8 = $l8 & ((int)(($l5 < 1114112)));
$t348 = ($l8 !== 1);
if ($t348) { break 1; }
$t349 = $l1 + 20; if ($t349 < 0 || $t349 + 4 > $__astroPHP_N) __oob($t349);
$l9 = unpack('V', $__astroPHP_M, $t349)[1];
$t350 = $l1 + 8; if ($t350 < 0 || $t350 + 4 > $__astroPHP_N) __oob($t350);
$t351 = ($l9 >= (unpack('V', $__astroPHP_M, $t350)[1]));
if ($t351) { break 1; }
$t352 = $l1 + 4; if ($t352 < 0 || $t352 + 4 > $__astroPHP_N) __oob($t352);
$l11 = ((unpack('V', $__astroPHP_M, $t352)[1]) + (($l9 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t353 = $l11 + 8; if ($t353 < 0 || $t353 + 4 > $__astroPHP_N) __oob($t353);
$t354 = ((unpack('V', $__astroPHP_M, $t353)[1]) !== 125);
if ($t354) { break 1; }
$t355 = $l0 + 4; $t356 = $l5; if ($t355 < 0 || $t355 + 4 > $__astroPHP_N) __oob($t355);
$__astroPHP_M[$t355] = chr($t356 & 255); $__astroPHP_M[$t355 + 1] = chr(($t356 >> 8) & 255); $__astroPHP_M[$t355 + 2] = chr(($t356 >> 16) & 255); $__astroPHP_M[$t355 + 3] = chr(($t356 >> 24) & 255);
$t357 = $l0; $t358 = $l8; if ($t357 < 0 || $t357 + 4 > $__astroPHP_N) __oob($t357);
$__astroPHP_M[$t357] = chr($t358 & 255); $__astroPHP_M[$t357 + 1] = chr(($t358 >> 8) & 255); $__astroPHP_M[$t357 + 2] = chr(($t358 >> 16) & 255); $__astroPHP_M[$t357 + 3] = chr(($t358 >> 24) & 255);
$t359 = $l11 + 4; if ($t359 < 0 || $t359 + 4 > $__astroPHP_N) __oob($t359);
$t360 = $l1 + 24; $t361 = unpack('V', $__astroPHP_M, $t359)[1]; if ($t360 < 0 || $t360 + 4 > $__astroPHP_N) __oob($t360);
$__astroPHP_M[$t360] = chr($t361 & 255); $__astroPHP_M[$t360 + 1] = chr(($t361 >> 8) & 255); $__astroPHP_M[$t360 + 2] = chr(($t361 >> 16) & 255); $__astroPHP_M[$t360 + 3] = chr(($t361 >> 24) & 255);
$t362 = $l1 + 20; $t363 = ($l9 + 1) & 0xFFFFFFFF; if ($t362 < 0 || $t362 + 4 > $__astroPHP_N) __oob($t362);
$__astroPHP_M[$t362] = chr($t363 & 255); $__astroPHP_M[$t362 + 1] = chr(($t363 >> 8) & 255); $__astroPHP_M[$t362 + 2] = chr(($t363 >> 16) & 255); $__astroPHP_M[$t362 + 3] = chr(($t363 >> 24) & 255);
break 5;
} while (false);
$t364 = $l1 + 24; $t365 = $l6; if ($t364 < 0 || $t364 + 4 > $__astroPHP_N) __oob($t364);
$__astroPHP_M[$t364] = chr($t365 & 255); $__astroPHP_M[$t364 + 1] = chr(($t365 >> 8) & 255); $__astroPHP_M[$t364 + 2] = chr(($t365 >> 16) & 255); $__astroPHP_M[$t364 + 3] = chr(($t365 >> 24) & 255);
$t366 = $l1 + 20; $t367 = $l2; if ($t366 < 0 || $t366 + 4 > $__astroPHP_N) __oob($t366);
$__astroPHP_M[$t366] = chr($t367 & 255); $__astroPHP_M[$t366 + 1] = chr(($t367 >> 8) & 255); $__astroPHP_M[$t366 + 2] = chr(($t367 >> 16) & 255); $__astroPHP_M[$t366 + 3] = chr(($t367 >> 24) & 255);
} while (false);
$t368 = $l1 + 48; if ($t368 < 0 || $t368 + 1 > $__astroPHP_N) __oob($t368);
$t369 = ord($__astroPHP_M[$t368]);
if ($t369) { break 2; }
$t370 = $l1 + 24; $t371 = $l7; if ($t370 < 0 || $t370 + 4 > $__astroPHP_N) __oob($t370);
$__astroPHP_M[$t370] = chr($t371 & 255); $__astroPHP_M[$t370 + 1] = chr(($t371 >> 8) & 255); $__astroPHP_M[$t370 + 2] = chr(($t371 >> 16) & 255); $__astroPHP_M[$t370 + 3] = chr(($t371 >> 24) & 255);
$t372 = $l1 + 20; $t373 = $l4; if ($t372 < 0 || $t372 + 4 > $__astroPHP_N) __oob($t372);
$__astroPHP_M[$t372] = chr($t373 & 255); $__astroPHP_M[$t372 + 1] = chr(($t373 >> 8) & 255); $__astroPHP_M[$t372 + 2] = chr(($t373 >> 16) & 255); $__astroPHP_M[$t372 + 3] = chr(($t373 >> 24) & 255);
} while (false);
$t374 = $l0; $t375 = 0; if ($t374 < 0 || $t374 + 4 > $__astroPHP_N) __oob($t374);
$__astroPHP_M[$t374] = chr($t375 & 255); $__astroPHP_M[$t374 + 1] = chr(($t375 >> 8) & 255); $__astroPHP_M[$t374 + 2] = chr(($t375 >> 16) & 255); $__astroPHP_M[$t374 + 3] = chr(($t375 >> 24) & 255);
break 2;
} while (false);
$t376 = $l1 + 56; if ($t376 < 0 || $t376 + 4 > $__astroPHP_N) __oob($t376);
$l4 = unpack('V', $__astroPHP_M, $t376)[1];
$t377 = $l1 + 24; if ($t377 < 0 || $t377 + 4 > $__astroPHP_N) __oob($t377);
$t378 = C1679::f1679(($l4 + $l7) & 0xFFFFFFFF, ($l4 + (unpack('V', $__astroPHP_M, $t377)[1])) & 0xFFFFFFFF);
$l1 = $t378;
$t379 = $l0; $t380 = 2; if ($t379 < 0 || $t379 + 4 > $__astroPHP_N) __oob($t379);
$__astroPHP_M[$t379] = chr($t380 & 255); $__astroPHP_M[$t379 + 1] = chr(($t380 >> 8) & 255); $__astroPHP_M[$t379 + 2] = chr(($t380 >> 16) & 255); $__astroPHP_M[$t379 + 3] = chr(($t380 >> 24) & 255);
$t381 = $l0 + 4; $t382 = $l1; if ($t381 < 0 || $t381 + 4 > $__astroPHP_N) __oob($t381);
$__astroPHP_M[$t381] = chr($t382 & 255); $__astroPHP_M[$t381 + 1] = chr(($t382 >> 8) & 255); $__astroPHP_M[$t381 + 2] = chr(($t382 >> 16) & 255); $__astroPHP_M[$t381 + 3] = chr(($t382 >> 24) & 255);
} while (false);
$__astroPHP_G0 = ($l3 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
