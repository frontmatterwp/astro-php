<?php
namespace AstroPHP\Internal\Generated;
final class C1359 {
public static function f1359($l0, $l1) {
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
$l2 = ($__astroPHP_G0 - 48) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
do {
do {
do {
do {
do {
do {
do {
do {
$t0 = $l0; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l0 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = $l0 + 45; if ($t1 < 0 || $t1 + 1 > $__astroPHP_N) __oob($t1);
$t2 = ((ord($__astroPHP_M[$t1])) !== 255);
if ($t2) { break 1; }
$t3 = $l0 + 46; if ($t3 < 0 || $t3 + 1 > $__astroPHP_N) __oob($t3);
$t4 = ord($__astroPHP_M[$t3]);
if ($t4) { break 1; }
$t5 = $l0 + 47; if ($t5 < 0 || $t5 + 1 > $__astroPHP_N) __oob($t5);
$t6 = ord($__astroPHP_M[$t5]);
if ($t6) { break 1; }
$t7 = $l0 + 36; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$t8 = unpack('V', $__astroPHP_M, $t7)[1];
if ($t8) { break 2; }
$l3 = ($l0 + 24) & 0xFFFFFFFF;
$t9 = $l0 + 32; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$l4 = unpack('V', $__astroPHP_M, $t9)[1];
$t10 = $l0 + 12; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$l5 = unpack('V', $__astroPHP_M, $t10)[1];
$t11 = $l0 + 8; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
$l6 = unpack('V', $__astroPHP_M, $t11)[1];
$t12 = $l0 + 44; if ($t12 < 0 || $t12 + 1 > $__astroPHP_N) __oob($t12);
$l7 = ord($__astroPHP_M[$t12]);
$t13 = ($l7 === 1);
if ($t13) { break 3; }
$l8 = 0;
break 4;
} while (false);
$l4 = ($l0 + 45) & 0xFFFFFFFF;
do {
do {
$t14 = $l1 + 8; if ($t14 < 0 || $t14 + 4 > $__astroPHP_N) __oob($t14);
$l3 = unpack('V', $__astroPHP_M, $t14)[1];
$t15 = $l1; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$t16 = ($l3 !== (unpack('V', $__astroPHP_M, $t15)[1]));
if ($t16) { break 1; }
C1804::f1804($l1, 123);
break 2;
} while (false);
$t17 = $l1 + 8; $t18 = ($l3 + 1) & 0xFFFFFFFF; if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
$__astroPHP_M[$t17] = chr($t18 & 255); $__astroPHP_M[$t17 + 1] = chr(($t18 >> 8) & 255); $__astroPHP_M[$t17 + 2] = chr(($t18 >> 16) & 255); $__astroPHP_M[$t17 + 3] = chr(($t18 >> 24) & 255);
$t19 = $l1 + 4; if ($t19 < 0 || $t19 + 4 > $__astroPHP_N) __oob($t19);
$t20 = (((unpack('V', $__astroPHP_M, $t19)[1]) + $l3) & 0xFFFFFFFF); $t21 = 123; if ($t20 < 0 || $t20 + 1 > $__astroPHP_N) __oob($t20);
$__astroPHP_M[$t20] = chr($t21 & 255);
} while (false);
$t22 = $l2 + 12; $t23 = 0; if ($t22 < 0 || $t22 + 1 > $__astroPHP_N) __oob($t22);
$__astroPHP_M[$t22] = chr($t23 & 255);
$t24 = $l2 + 8; $t25 = $l1; if ($t24 < 0 || $t24 + 4 > $__astroPHP_N) __oob($t24);
$__astroPHP_M[$t24] = chr($t25 & 255); $__astroPHP_M[$t24 + 1] = chr(($t25 >> 8) & 255); $__astroPHP_M[$t24 + 2] = chr(($t25 >> 16) & 255); $__astroPHP_M[$t24 + 3] = chr(($t25 >> 24) & 255);
C1146::f1146(($l2 + 8) & 0xFFFFFFFF, 1110986, 4, 1115620);
C1295::f1295(($l2 + 8) & 0xFFFFFFFF, 1111640, 13, $l4);
C1291::f1291(($l2 + 8) & 0xFFFFFFFF, 1111116, 10, ($l0 + 8) & 0xFFFFFFFF);
C1142::f1142(($l2 + 8) & 0xFFFFFFFF, 1111632, 8, ($l0 + 47) & 0xFFFFFFFF);
$t26 = $l0 + 36; if ($t26 < 0 || $t26 + 4 > $__astroPHP_N) __oob($t26);
$l1 = unpack('V', $__astroPHP_M, $t26)[1];
$t27 = ($l1 === 0);
if ($t27) { break 4; }
$t28 = $l0 + 32; if ($t28 < 0 || $t28 + 4 > $__astroPHP_N) __oob($t28);
$l3 = unpack('V', $__astroPHP_M, $t28)[1];
$t29 = $l0 + 28; if ($t29 < 0 || $t29 + 4 > $__astroPHP_N) __oob($t29);
$l4 = unpack('V', $__astroPHP_M, $t29)[1];
$t30 = (($l3) ? $l3 : $l4) + 4; if ($t30 < 0 || $t30 + 4 > $__astroPHP_N) __oob($t30);
$l5 = unpack('V', $__astroPHP_M, $t30)[1];
$t31 = $l4; if ($t31 < 0 || $t31 + 4 > $__astroPHP_N) __oob($t31);
$l3 = unpack('V', $__astroPHP_M, $t31)[1];
C1504::f1504($l2, $l1);
$t32 = $l2 + 4; if ($t32 < 0 || $t32 + 4 > $__astroPHP_N) __oob($t32);
$t33 = $l2 + 36; $t34 = unpack('V', $__astroPHP_M, $t32)[1]; if ($t33 < 0 || $t33 + 4 > $__astroPHP_N) __oob($t33);
$__astroPHP_M[$t33] = chr($t34 & 255); $__astroPHP_M[$t33 + 1] = chr(($t34 >> 8) & 255); $__astroPHP_M[$t33 + 2] = chr(($t34 >> 16) & 255); $__astroPHP_M[$t33 + 3] = chr(($t34 >> 24) & 255);
$t35 = $l2 + 32; $t36 = $l3; if ($t35 < 0 || $t35 + 4 > $__astroPHP_N) __oob($t35);
$__astroPHP_M[$t35] = chr($t36 & 255); $__astroPHP_M[$t35 + 1] = chr(($t36 >> 8) & 255); $__astroPHP_M[$t35 + 2] = chr(($t36 >> 16) & 255); $__astroPHP_M[$t35 + 3] = chr(($t36 >> 24) & 255);
$t37 = $l2 + 28; $t38 = $l5; if ($t37 < 0 || $t37 + 4 > $__astroPHP_N) __oob($t37);
$__astroPHP_M[$t37] = chr($t38 & 255); $__astroPHP_M[$t37 + 1] = chr(($t38 >> 8) & 255); $__astroPHP_M[$t37 + 2] = chr(($t38 >> 16) & 255); $__astroPHP_M[$t37 + 3] = chr(($t38 >> 24) & 255);
$t39 = $l2 + 24; $t40 = $l3; if ($t39 < 0 || $t39 + 4 > $__astroPHP_N) __oob($t39);
$__astroPHP_M[$t39] = chr($t40 & 255); $__astroPHP_M[$t39 + 1] = chr(($t40 >> 8) & 255); $__astroPHP_M[$t39 + 2] = chr(($t40 >> 16) & 255); $__astroPHP_M[$t39 + 3] = chr(($t40 >> 24) & 255);
$t41 = $l2 + 20; $t42 = $l1; if ($t41 < 0 || $t41 + 4 > $__astroPHP_N) __oob($t41);
$__astroPHP_M[$t41] = chr($t42 & 255); $__astroPHP_M[$t41 + 1] = chr(($t42 >> 8) & 255); $__astroPHP_M[$t41 + 2] = chr(($t42 >> 16) & 255); $__astroPHP_M[$t41 + 3] = chr(($t42 >> 24) & 255);
$t43 = $l2 + 16; $t44 = $l0; if ($t43 < 0 || $t43 + 4 > $__astroPHP_N) __oob($t43);
$__astroPHP_M[$t43] = chr($t44 & 255); $__astroPHP_M[$t43 + 1] = chr(($t44 >> 8) & 255); $__astroPHP_M[$t43 + 2] = chr(($t44 >> 16) & 255); $__astroPHP_M[$t43 + 3] = chr(($t44 >> 24) & 255);
C1505::f1505(($l2 + 8) & 0xFFFFFFFF, 1115628, 9, ($l2 + 16) & 0xFFFFFFFF);
break 6;
} while (false);
$l4 = ($l0 + 36) & 0xFFFFFFFF;
do {
do {
$t45 = $l1 + 8; if ($t45 < 0 || $t45 + 4 > $__astroPHP_N) __oob($t45);
$l3 = unpack('V', $__astroPHP_M, $t45)[1];
$t46 = $l1; if ($t46 < 0 || $t46 + 4 > $__astroPHP_N) __oob($t46);
$t47 = ($l3 !== (unpack('V', $__astroPHP_M, $t46)[1]));
if ($t47) { break 1; }
C1804::f1804($l1, 123);
break 2;
} while (false);
$t48 = $l1 + 8; $t49 = ($l3 + 1) & 0xFFFFFFFF; if ($t48 < 0 || $t48 + 4 > $__astroPHP_N) __oob($t48);
$__astroPHP_M[$t48] = chr($t49 & 255); $__astroPHP_M[$t48 + 1] = chr(($t49 >> 8) & 255); $__astroPHP_M[$t48 + 2] = chr(($t49 >> 16) & 255); $__astroPHP_M[$t48 + 3] = chr(($t49 >> 24) & 255);
$t50 = $l1 + 4; if ($t50 < 0 || $t50 + 4 > $__astroPHP_N) __oob($t50);
$t51 = (((unpack('V', $__astroPHP_M, $t50)[1]) + $l3) & 0xFFFFFFFF); $t52 = 123; if ($t51 < 0 || $t51 + 1 > $__astroPHP_N) __oob($t51);
$__astroPHP_M[$t51] = chr($t52 & 255);
} while (false);
$t53 = $l2 + 12; $t54 = 0; if ($t53 < 0 || $t53 + 1 > $__astroPHP_N) __oob($t53);
$__astroPHP_M[$t53] = chr($t54 & 255);
$t55 = $l2 + 8; $t56 = $l1; if ($t55 < 0 || $t55 + 4 > $__astroPHP_N) __oob($t55);
$__astroPHP_M[$t55] = chr($t56 & 255); $__astroPHP_M[$t55 + 1] = chr(($t56 >> 8) & 255); $__astroPHP_M[$t55 + 2] = chr(($t56 >> 16) & 255); $__astroPHP_M[$t55 + 3] = chr(($t56 >> 24) & 255);
C1146::f1146(($l2 + 8) & 0xFFFFFFFF, 1110986, 4, 1112540);
C1291::f1291(($l2 + 8) & 0xFFFFFFFF, 1111116, 10, ($l0 + 8) & 0xFFFFFFFF);
$t57 = $l2 + 44; $t58 = 0; if ($t57 < 0 || $t57 + 1 > $__astroPHP_N) __oob($t57);
$__astroPHP_M[$t57] = chr($t58 & 255);
$t59 = $l2 + 32; $t60 = 4; if ($t59 < 0 || $t59 + 8 > $__astroPHP_N) __oob($t59);
__st64($__astroPHP_M, $t59, $t60);
$t61 = $l2 + 28; $t62 = ($l0 + 24) & 0xFFFFFFFF; if ($t61 < 0 || $t61 + 4 > $__astroPHP_N) __oob($t61);
$__astroPHP_M[$t61] = chr($t62 & 255); $__astroPHP_M[$t61 + 1] = chr(($t62 >> 8) & 255); $__astroPHP_M[$t61 + 2] = chr(($t62 >> 16) & 255); $__astroPHP_M[$t61 + 3] = chr(($t62 >> 24) & 255);
$t63 = $l2 + 16; $t64 = 0; if ($t63 < 0 || $t63 + 4 > $__astroPHP_N) __oob($t63);
$__astroPHP_M[$t63] = chr($t64 & 255); $__astroPHP_M[$t63 + 1] = chr(($t64 >> 8) & 255); $__astroPHP_M[$t63 + 2] = chr(($t64 >> 16) & 255); $__astroPHP_M[$t63 + 3] = chr(($t64 >> 24) & 255);
$t65 = $l0 + 32; if ($t65 < 0 || $t65 + 4 > $__astroPHP_N) __oob($t65);
$t66 = $l2 + 40; $t67 = unpack('V', $__astroPHP_M, $t65)[1]; if ($t66 < 0 || $t66 + 4 > $__astroPHP_N) __oob($t66);
$__astroPHP_M[$t66] = chr($t67 & 255); $__astroPHP_M[$t66 + 1] = chr(($t67 >> 8) & 255); $__astroPHP_M[$t66 + 2] = chr(($t67 >> 16) & 255); $__astroPHP_M[$t66 + 3] = chr(($t67 >> 24) & 255);
C1140::f1140(($l2 + 8) & 0xFFFFFFFF, 1111456, 4, ($l2 + 16) & 0xFFFFFFFF);
C1506::f1506(($l2 + 8) & 0xFFFFFFFF, 1111460, 5, $l4);
C1142::f1142(($l2 + 8) & 0xFFFFFFFF, 1111126, 8, ($l0 + 44) & 0xFFFFFFFF);
C1157::f1157(($l2 + 8) & 0xFFFFFFFF, 1111134, 14, $l2);
$t68 = $l0; if ($t68 < 0 || $t68 + 8 > $__astroPHP_N) __oob($t68);
$t69 = $l2 + 16; $t70 = unpack('P', $__astroPHP_M, $t68)[1]; if ($t69 < 0 || $t69 + 8 > $__astroPHP_N) __oob($t69);
__st64($__astroPHP_M, $t69, $t70);
C1143::f1143(($l2 + 8) & 0xFFFFFFFF, 1116211, 5, ($l2 + 16) & 0xFFFFFFFF);
C1143::f1143(($l2 + 8) & 0xFFFFFFFF, 1116216, 3, ((($l2 + 16) & 0xFFFFFFFF) + 4) & 0xFFFFFFFF);
do {
$t71 = $l2 + 8; if ($t71 < 0 || $t71 + 4 > $__astroPHP_N) __oob($t71);
$t72 = (unpack('V', $__astroPHP_M, $t71)[1]) + 52; if ($t72 < 0 || $t72 + 1 > $__astroPHP_N) __oob($t72);
$t73 = ((ord($__astroPHP_M[$t72])) !== 1);
if ($t73) { break 1; }
C1144::f1144(($l2 + 8) & 0xFFFFFFFF, 1116219, 5, ($l2 + 16) & 0xFFFFFFFF);
} while (false);
$t74 = $l2 + 8; if ($t74 < 0 || $t74 + 4 > $__astroPHP_N) __oob($t74);
$l0 = unpack('V', $__astroPHP_M, $t74)[1];
$t75 = $l0 + 8; if ($t75 < 0 || $t75 + 4 > $__astroPHP_N) __oob($t75);
$l1 = unpack('V', $__astroPHP_M, $t75)[1];
$t76 = $l0; if ($t76 < 0 || $t76 + 4 > $__astroPHP_N) __oob($t76);
$t77 = ($l1 !== (unpack('V', $__astroPHP_M, $t76)[1]));
if ($t77) { break 4; }
C1804::f1804($l0, 125);
break 6;
} while (false);
$l8 = 1;
$t78 = $l0; if ($t78 < 0 || $t78 + 4 > $__astroPHP_N) __oob($t78);
$l9 = unpack('V', $__astroPHP_M, $t78)[1];
$t79 = $l0 + 4; if ($t79 < 0 || $t79 + 4 > $__astroPHP_N) __oob($t79);
$l0 = unpack('V', $__astroPHP_M, $t79)[1];
} while (false);
$t80 = $l2 + 44; $t81 = $l7; if ($t80 < 0 || $t80 + 1 > $__astroPHP_N) __oob($t80);
$__astroPHP_M[$t80] = chr($t81 & 255);
$t82 = $l2 + 36; $t83 = $l5; if ($t82 < 0 || $t82 + 4 > $__astroPHP_N) __oob($t82);
$__astroPHP_M[$t82] = chr($t83 & 255); $__astroPHP_M[$t82 + 1] = chr(($t83 >> 8) & 255); $__astroPHP_M[$t82 + 2] = chr(($t83 >> 16) & 255); $__astroPHP_M[$t82 + 3] = chr(($t83 >> 24) & 255);
$t84 = $l2 + 32; $t85 = $l6; if ($t84 < 0 || $t84 + 4 > $__astroPHP_N) __oob($t84);
$__astroPHP_M[$t84] = chr($t85 & 255); $__astroPHP_M[$t84 + 1] = chr(($t85 >> 8) & 255); $__astroPHP_M[$t84 + 2] = chr(($t85 >> 16) & 255); $__astroPHP_M[$t84 + 3] = chr(($t85 >> 24) & 255);
$t86 = $l2 + 28; $t87 = $l3; if ($t86 < 0 || $t86 + 4 > $__astroPHP_N) __oob($t86);
$__astroPHP_M[$t86] = chr($t87 & 255); $__astroPHP_M[$t86 + 1] = chr(($t87 >> 8) & 255); $__astroPHP_M[$t86 + 2] = chr(($t87 >> 16) & 255); $__astroPHP_M[$t86 + 3] = chr(($t87 >> 24) & 255);
$t88 = $l2 + 40; $t89 = $l4; if ($t88 < 0 || $t88 + 4 > $__astroPHP_N) __oob($t88);
$__astroPHP_M[$t88] = chr($t89 & 255); $__astroPHP_M[$t88 + 1] = chr(($t89 >> 8) & 255); $__astroPHP_M[$t88 + 2] = chr(($t89 >> 16) & 255); $__astroPHP_M[$t88 + 3] = chr(($t89 >> 24) & 255);
$t90 = $l2 + 24; $t91 = $l0; if ($t90 < 0 || $t90 + 4 > $__astroPHP_N) __oob($t90);
$__astroPHP_M[$t90] = chr($t91 & 255); $__astroPHP_M[$t90 + 1] = chr(($t91 >> 8) & 255); $__astroPHP_M[$t90 + 2] = chr(($t91 >> 16) & 255); $__astroPHP_M[$t90 + 3] = chr(($t91 >> 24) & 255);
$t92 = $l2 + 20; $t93 = $l9; if ($t92 < 0 || $t92 + 4 > $__astroPHP_N) __oob($t92);
$__astroPHP_M[$t92] = chr($t93 & 255); $__astroPHP_M[$t92 + 1] = chr(($t93 >> 8) & 255); $__astroPHP_M[$t92 + 2] = chr(($t93 >> 16) & 255); $__astroPHP_M[$t92 + 3] = chr(($t93 >> 24) & 255);
$t94 = $l2 + 16; $t95 = $l8; if ($t94 < 0 || $t94 + 4 > $__astroPHP_N) __oob($t94);
$__astroPHP_M[$t94] = chr($t95 & 255); $__astroPHP_M[$t94 + 1] = chr(($t95 >> 8) & 255); $__astroPHP_M[$t94 + 2] = chr(($t95 >> 16) & 255); $__astroPHP_M[$t94 + 3] = chr(($t95 >> 24) & 255);
C1158::f1158(($l2 + 16) & 0xFFFFFFFF, $l1);
break 4;
} while (false);
$l4 = 0;
do {
$t96 = $l0 + 44; if ($t96 < 0 || $t96 + 1 > $__astroPHP_N) __oob($t96);
$l5 = ord($__astroPHP_M[$t96]);
$t97 = ($l5 === 0);
if ($t97) { break 1; }
$t98 = $l0 + 32; if ($t98 < 0 || $t98 + 4 > $__astroPHP_N) __oob($t98);
$l1 = unpack('V', $__astroPHP_M, $t98)[1];
$t99 = (($l1) ? $l1 : $l0) + 4; if ($t99 < 0 || $t99 + 4 > $__astroPHP_N) __oob($t99);
$l1 = unpack('V', $__astroPHP_M, $t99)[1];
$t100 = $l0 + 28; if ($t100 < 0 || $t100 + 4 > $__astroPHP_N) __oob($t100);
$t101 = (unpack('V', $__astroPHP_M, $t100)[1]); if ($t101 < 0 || $t101 + 4 > $__astroPHP_N) __oob($t101);
$l3 = unpack('V', $__astroPHP_M, $t101)[1];
$l4 = 1;
} while (false);
$t102 = $l2 + 44; $t103 = $l5; if ($t102 < 0 || $t102 + 1 > $__astroPHP_N) __oob($t102);
$__astroPHP_M[$t102] = chr($t103 & 255);
$t104 = $l2 + 32; $t105 = 4; if ($t104 < 0 || $t104 + 8 > $__astroPHP_N) __oob($t104);
__st64($__astroPHP_M, $t104, $t105);
$t106 = $l2 + 24; $t107 = $l1; if ($t106 < 0 || $t106 + 4 > $__astroPHP_N) __oob($t106);
$__astroPHP_M[$t106] = chr($t107 & 255); $__astroPHP_M[$t106 + 1] = chr(($t107 >> 8) & 255); $__astroPHP_M[$t106 + 2] = chr(($t107 >> 16) & 255); $__astroPHP_M[$t106 + 3] = chr(($t107 >> 24) & 255);
$t108 = $l2 + 20; $t109 = $l3; if ($t108 < 0 || $t108 + 4 > $__astroPHP_N) __oob($t108);
$__astroPHP_M[$t108] = chr($t109 & 255); $__astroPHP_M[$t108 + 1] = chr(($t109 >> 8) & 255); $__astroPHP_M[$t108 + 2] = chr(($t109 >> 16) & 255); $__astroPHP_M[$t108 + 3] = chr(($t109 >> 24) & 255);
$t110 = $l2 + 16; $t111 = $l4; if ($t110 < 0 || $t110 + 4 > $__astroPHP_N) __oob($t110);
$__astroPHP_M[$t110] = chr($t111 & 255); $__astroPHP_M[$t110 + 1] = chr(($t111 >> 8) & 255); $__astroPHP_M[$t110 + 2] = chr(($t111 >> 16) & 255); $__astroPHP_M[$t110 + 3] = chr(($t111 >> 24) & 255);
$t112 = $l2 + 28; $t113 = ($l0 + 24) & 0xFFFFFFFF; if ($t112 < 0 || $t112 + 4 > $__astroPHP_N) __oob($t112);
$__astroPHP_M[$t112] = chr($t113 & 255); $__astroPHP_M[$t112 + 1] = chr(($t113 >> 8) & 255); $__astroPHP_M[$t112 + 2] = chr(($t113 >> 16) & 255); $__astroPHP_M[$t112 + 3] = chr(($t113 >> 24) & 255);
$t114 = $l0 + 32; if ($t114 < 0 || $t114 + 4 > $__astroPHP_N) __oob($t114);
$t115 = $l2 + 40; $t116 = unpack('V', $__astroPHP_M, $t114)[1]; if ($t115 < 0 || $t115 + 4 > $__astroPHP_N) __oob($t115);
$__astroPHP_M[$t115] = chr($t116 & 255); $__astroPHP_M[$t115 + 1] = chr(($t116 >> 8) & 255); $__astroPHP_M[$t115 + 2] = chr(($t116 >> 16) & 255); $__astroPHP_M[$t115 + 3] = chr(($t116 >> 24) & 255);
C1140::f1140(($l2 + 8) & 0xFFFFFFFF, 1115628, 9, ($l2 + 16) & 0xFFFFFFFF);
break 2;
} while (false);
$t117 = $l0 + 8; $t118 = ($l1 + 1) & 0xFFFFFFFF; if ($t117 < 0 || $t117 + 4 > $__astroPHP_N) __oob($t117);
$__astroPHP_M[$t117] = chr($t118 & 255); $__astroPHP_M[$t117 + 1] = chr(($t118 >> 8) & 255); $__astroPHP_M[$t117 + 2] = chr(($t118 >> 16) & 255); $__astroPHP_M[$t117 + 3] = chr(($t118 >> 24) & 255);
$t119 = $l0 + 4; if ($t119 < 0 || $t119 + 4 > $__astroPHP_N) __oob($t119);
$t120 = (((unpack('V', $__astroPHP_M, $t119)[1]) + $l1) & 0xFFFFFFFF); $t121 = 125; if ($t120 < 0 || $t120 + 1 > $__astroPHP_N) __oob($t120);
$__astroPHP_M[$t120] = chr($t121 & 255);
break 2;
} while (false);
C1142::f1142(($l2 + 8) & 0xFFFFFFFF, 1111695, 8, ($l0 + 46) & 0xFFFFFFFF);
C1142::f1142(($l2 + 8) & 0xFFFFFFFF, 1111626, 6, 1059993);
$t122 = $l0; if ($t122 < 0 || $t122 + 8 > $__astroPHP_N) __oob($t122);
$t123 = $l2 + 16; $t124 = unpack('P', $__astroPHP_M, $t122)[1]; if ($t123 < 0 || $t123 + 8 > $__astroPHP_N) __oob($t123);
__st64($__astroPHP_M, $t123, $t124);
C1143::f1143(($l2 + 8) & 0xFFFFFFFF, 1116211, 5, ($l2 + 16) & 0xFFFFFFFF);
C1143::f1143(($l2 + 8) & 0xFFFFFFFF, 1116216, 3, ($l2 + 20) & 0xFFFFFFFF);
do {
$t125 = $l2 + 8; if ($t125 < 0 || $t125 + 4 > $__astroPHP_N) __oob($t125);
$t126 = (unpack('V', $__astroPHP_M, $t125)[1]) + 52; if ($t126 < 0 || $t126 + 1 > $__astroPHP_N) __oob($t126);
$t127 = ((ord($__astroPHP_M[$t126])) !== 1);
if ($t127) { break 1; }
C1144::f1144(($l2 + 8) & 0xFFFFFFFF, 1116219, 5, ($l2 + 16) & 0xFFFFFFFF);
} while (false);
do {
$t128 = $l2 + 8; if ($t128 < 0 || $t128 + 4 > $__astroPHP_N) __oob($t128);
$l0 = unpack('V', $__astroPHP_M, $t128)[1];
$t129 = $l0 + 8; if ($t129 < 0 || $t129 + 4 > $__astroPHP_N) __oob($t129);
$l1 = unpack('V', $__astroPHP_M, $t129)[1];
$t130 = $l0; if ($t130 < 0 || $t130 + 4 > $__astroPHP_N) __oob($t130);
$t131 = ($l1 !== (unpack('V', $__astroPHP_M, $t130)[1]));
if ($t131) { break 1; }
C1804::f1804($l0, 125);
break 2;
} while (false);
$t132 = $l0 + 8; $t133 = ($l1 + 1) & 0xFFFFFFFF; if ($t132 < 0 || $t132 + 4 > $__astroPHP_N) __oob($t132);
$__astroPHP_M[$t132] = chr($t133 & 255); $__astroPHP_M[$t132 + 1] = chr(($t133 >> 8) & 255); $__astroPHP_M[$t132 + 2] = chr(($t133 >> 16) & 255); $__astroPHP_M[$t132 + 3] = chr(($t133 >> 24) & 255);
$t134 = $l0 + 4; if ($t134 < 0 || $t134 + 4 > $__astroPHP_N) __oob($t134);
$t135 = (((unpack('V', $__astroPHP_M, $t134)[1]) + $l1) & 0xFFFFFFFF); $t136 = 125; if ($t135 < 0 || $t135 + 1 > $__astroPHP_N) __oob($t135);
$__astroPHP_M[$t135] = chr($t136 & 255);
} while (false);
$__astroPHP_G0 = ($l2 + 48) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
