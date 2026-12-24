<?php
namespace AstroPHP\Internal\Generated;
final class C1047 {
public static function f1047($l0, $l1, $l2) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$t0 = C1586::f1586($l1);
do {
$t1 = $l1 + 16; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$t2 = ((unpack('V', $__astroPHP_M, $t1)[1]) === 0);
if ($t2) { break 1; }
do {
$t3 = $l1 + 8; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$l3 = unpack('V', $__astroPHP_M, $t3)[1];
$t4 = ($l3 === 0);
if ($t4) { break 1; }
do {
$t5 = $l0 + 8; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$l3 = ($l3 - (unpack('V', $__astroPHP_M, $t5)[1])) & 0xFFFFFFFF;
$t6 = $l0 + 12; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$t7 = ($l3 < (unpack('V', $__astroPHP_M, $t6)[1]));
if ($t7) { break 1; }
C1028::f1028($l0, ($l1 + 8) & 0xFFFFFFFF);
break 2;
} while (false);
$t8 = $l0 + 16; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$t9 = $l1 + 8; $t10 = ((unpack('V', $__astroPHP_M, $t8)[1]) + $l3) & 0xFFFFFFFF; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$__astroPHP_M[$t9] = chr($t10 & 255); $__astroPHP_M[$t9 + 1] = chr(($t10 >> 8) & 255); $__astroPHP_M[$t9 + 2] = chr(($t10 >> 16) & 255); $__astroPHP_M[$t9 + 3] = chr(($t10 >> 24) & 255);
} while (false);
$t11 = $l1 + 12; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
$l3 = unpack('V', $__astroPHP_M, $t11)[1];
$t12 = ($l3 === 0);
if ($t12) { break 1; }
do {
$t13 = $l0 + 8; if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
$l3 = ($l3 - (unpack('V', $__astroPHP_M, $t13)[1])) & 0xFFFFFFFF;
$t14 = $l0 + 12; if ($t14 < 0 || $t14 + 4 > $__astroPHP_N) __oob($t14);
$t15 = ($l3 < (unpack('V', $__astroPHP_M, $t14)[1]));
if ($t15) { break 1; }
C1028::f1028($l0, ($l1 + 12) & 0xFFFFFFFF);
break 2;
} while (false);
$t16 = $l0 + 16; if ($t16 < 0 || $t16 + 4 > $__astroPHP_N) __oob($t16);
$t17 = $l1 + 12; $t18 = ((unpack('V', $__astroPHP_M, $t16)[1]) + $l3) & 0xFFFFFFFF; if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
$__astroPHP_M[$t17] = chr($t18 & 255); $__astroPHP_M[$t17 + 1] = chr(($t18 >> 8) & 255); $__astroPHP_M[$t17 + 2] = chr(($t18 >> 16) & 255); $__astroPHP_M[$t17 + 3] = chr(($t18 >> 24) & 255);
} while (false);
do {
$t19 = $l1 + 36; if ($t19 < 0 || $t19 + 4 > $__astroPHP_N) __oob($t19);
$l3 = unpack('V', $__astroPHP_M, $t19)[1];
$t20 = ($l3 === 0);
if ($t20) { break 1; }
do {
$t21 = $l3; if ($t21 < 0 || $t21 + 4 > $__astroPHP_N) __oob($t21);
$l4 = unpack('V', $__astroPHP_M, $t21)[1];
$t22 = ($l4 === 0);
if ($t22) { break 1; }
do {
$t23 = $l0 + 8; if ($t23 < 0 || $t23 + 4 > $__astroPHP_N) __oob($t23);
$l4 = ($l4 - (unpack('V', $__astroPHP_M, $t23)[1])) & 0xFFFFFFFF;
$t24 = $l0 + 12; if ($t24 < 0 || $t24 + 4 > $__astroPHP_N) __oob($t24);
$t25 = ($l4 < (unpack('V', $__astroPHP_M, $t24)[1]));
if ($t25) { break 1; }
C1028::f1028($l0, $l3);
break 2;
} while (false);
$t26 = $l0 + 16; if ($t26 < 0 || $t26 + 4 > $__astroPHP_N) __oob($t26);
$t27 = $l3; $t28 = ((unpack('V', $__astroPHP_M, $t26)[1]) + $l4) & 0xFFFFFFFF; if ($t27 < 0 || $t27 + 4 > $__astroPHP_N) __oob($t27);
$__astroPHP_M[$t27] = chr($t28 & 255); $__astroPHP_M[$t27 + 1] = chr(($t28 >> 8) & 255); $__astroPHP_M[$t27 + 2] = chr(($t28 >> 16) & 255); $__astroPHP_M[$t27 + 3] = chr(($t28 >> 24) & 255);
} while (false);
C1030::f1030($l0, ($l3 + 8) & 0xFFFFFFFF);
$t29 = $l3 + 4; if ($t29 < 0 || $t29 + 4 > $__astroPHP_N) __oob($t29);
$l4 = unpack('V', $__astroPHP_M, $t29)[1];
$t30 = ($l4 === 0);
if ($t30) { break 1; }
do {
$t31 = $l0 + 8; if ($t31 < 0 || $t31 + 4 > $__astroPHP_N) __oob($t31);
$l4 = ($l4 - (unpack('V', $__astroPHP_M, $t31)[1])) & 0xFFFFFFFF;
$t32 = $l0 + 12; if ($t32 < 0 || $t32 + 4 > $__astroPHP_N) __oob($t32);
$t33 = ($l4 < (unpack('V', $__astroPHP_M, $t32)[1]));
if ($t33) { break 1; }
C1028::f1028($l0, ($l3 + 4) & 0xFFFFFFFF);
break 2;
} while (false);
$t34 = $l0 + 16; if ($t34 < 0 || $t34 + 4 > $__astroPHP_N) __oob($t34);
$t35 = $l3 + 4; $t36 = ((unpack('V', $__astroPHP_M, $t34)[1]) + $l4) & 0xFFFFFFFF; if ($t35 < 0 || $t35 + 4 > $__astroPHP_N) __oob($t35);
$__astroPHP_M[$t35] = chr($t36 & 255); $__astroPHP_M[$t35 + 1] = chr(($t36 >> 8) & 255); $__astroPHP_M[$t35 + 2] = chr(($t36 >> 16) & 255); $__astroPHP_M[$t35 + 3] = chr(($t36 >> 24) & 255);
} while (false);
do {
$t37 = $l1 + 40; if ($t37 < 0 || $t37 + 4 > $__astroPHP_N) __oob($t37);
$l3 = unpack('V', $__astroPHP_M, $t37)[1];
$t38 = ($l3 === 0);
if ($t38) { break 1; }
do {
$t39 = $l3; if ($t39 < 0 || $t39 + 4 > $__astroPHP_N) __oob($t39);
$l4 = unpack('V', $__astroPHP_M, $t39)[1];
$t40 = ($l4 === 0);
if ($t40) { break 1; }
do {
$t41 = $l0 + 8; if ($t41 < 0 || $t41 + 4 > $__astroPHP_N) __oob($t41);
$l4 = ($l4 - (unpack('V', $__astroPHP_M, $t41)[1])) & 0xFFFFFFFF;
$t42 = $l0 + 12; if ($t42 < 0 || $t42 + 4 > $__astroPHP_N) __oob($t42);
$t43 = ($l4 < (unpack('V', $__astroPHP_M, $t42)[1]));
if ($t43) { break 1; }
C1028::f1028($l0, $l3);
break 2;
} while (false);
$t44 = $l0 + 16; if ($t44 < 0 || $t44 + 4 > $__astroPHP_N) __oob($t44);
$t45 = $l3; $t46 = ((unpack('V', $__astroPHP_M, $t44)[1]) + $l4) & 0xFFFFFFFF; if ($t45 < 0 || $t45 + 4 > $__astroPHP_N) __oob($t45);
$__astroPHP_M[$t45] = chr($t46 & 255); $__astroPHP_M[$t45 + 1] = chr(($t46 >> 8) & 255); $__astroPHP_M[$t45 + 2] = chr(($t46 >> 16) & 255); $__astroPHP_M[$t45 + 3] = chr(($t46 >> 24) & 255);
} while (false);
do {
$t47 = $l3 + 16; if ($t47 < 0 || $t47 + 4 > $__astroPHP_N) __oob($t47);
$l4 = unpack('V', $__astroPHP_M, $t47)[1];
$t48 = ($l4 === 0);
if ($t48) { break 1; }
do {
$t49 = $l4; if ($t49 < 0 || $t49 + 4 > $__astroPHP_N) __oob($t49);
$l5 = unpack('V', $__astroPHP_M, $t49)[1];
$t50 = ($l5 === 0);
if ($t50) { break 1; }
do {
$t51 = $l0 + 8; if ($t51 < 0 || $t51 + 4 > $__astroPHP_N) __oob($t51);
$l5 = ($l5 - (unpack('V', $__astroPHP_M, $t51)[1])) & 0xFFFFFFFF;
$t52 = $l0 + 12; if ($t52 < 0 || $t52 + 4 > $__astroPHP_N) __oob($t52);
$t53 = ($l5 < (unpack('V', $__astroPHP_M, $t52)[1]));
if ($t53) { break 1; }
C1028::f1028($l0, $l4);
break 2;
} while (false);
$t54 = $l0 + 16; if ($t54 < 0 || $t54 + 4 > $__astroPHP_N) __oob($t54);
$t55 = $l4; $t56 = ((unpack('V', $__astroPHP_M, $t54)[1]) + $l5) & 0xFFFFFFFF; if ($t55 < 0 || $t55 + 4 > $__astroPHP_N) __oob($t55);
$__astroPHP_M[$t55] = chr($t56 & 255); $__astroPHP_M[$t55 + 1] = chr(($t56 >> 8) & 255); $__astroPHP_M[$t55 + 2] = chr(($t56 >> 16) & 255); $__astroPHP_M[$t55 + 3] = chr(($t56 >> 24) & 255);
} while (false);
C1031::f1031($l0, ($l4 + 8) & 0xFFFFFFFF);
$t57 = $l4 + 4; if ($t57 < 0 || $t57 + 4 > $__astroPHP_N) __oob($t57);
$l5 = unpack('V', $__astroPHP_M, $t57)[1];
$t58 = ($l5 === 0);
if ($t58) { break 1; }
do {
$t59 = $l0 + 8; if ($t59 < 0 || $t59 + 4 > $__astroPHP_N) __oob($t59);
$l5 = ($l5 - (unpack('V', $__astroPHP_M, $t59)[1])) & 0xFFFFFFFF;
$t60 = $l0 + 12; if ($t60 < 0 || $t60 + 4 > $__astroPHP_N) __oob($t60);
$t61 = ($l5 < (unpack('V', $__astroPHP_M, $t60)[1]));
if ($t61) { break 1; }
C1028::f1028($l0, ($l4 + 4) & 0xFFFFFFFF);
break 2;
} while (false);
$t62 = $l0 + 16; if ($t62 < 0 || $t62 + 4 > $__astroPHP_N) __oob($t62);
$t63 = $l4 + 4; $t64 = ((unpack('V', $__astroPHP_M, $t62)[1]) + $l5) & 0xFFFFFFFF; if ($t63 < 0 || $t63 + 4 > $__astroPHP_N) __oob($t63);
$__astroPHP_M[$t63] = chr($t64 & 255); $__astroPHP_M[$t63 + 1] = chr(($t64 >> 8) & 255); $__astroPHP_M[$t63 + 2] = chr(($t64 >> 16) & 255); $__astroPHP_M[$t63 + 3] = chr(($t64 >> 24) & 255);
} while (false);
$t65 = $l3 + 4; if ($t65 < 0 || $t65 + 4 > $__astroPHP_N) __oob($t65);
$l4 = unpack('V', $__astroPHP_M, $t65)[1];
$t66 = ($l4 === 0);
if ($t66) { break 1; }
do {
$t67 = $l0 + 8; if ($t67 < 0 || $t67 + 4 > $__astroPHP_N) __oob($t67);
$l4 = ($l4 - (unpack('V', $__astroPHP_M, $t67)[1])) & 0xFFFFFFFF;
$t68 = $l0 + 12; if ($t68 < 0 || $t68 + 4 > $__astroPHP_N) __oob($t68);
$t69 = ($l4 < (unpack('V', $__astroPHP_M, $t68)[1]));
if ($t69) { break 1; }
C1028::f1028($l0, ($l3 + 4) & 0xFFFFFFFF);
break 2;
} while (false);
$t70 = $l0 + 16; if ($t70 < 0 || $t70 + 4 > $__astroPHP_N) __oob($t70);
$t71 = $l3 + 4; $t72 = ((unpack('V', $__astroPHP_M, $t70)[1]) + $l4) & 0xFFFFFFFF; if ($t71 < 0 || $t71 + 4 > $__astroPHP_N) __oob($t71);
$__astroPHP_M[$t71] = chr($t72 & 255); $__astroPHP_M[$t71 + 1] = chr(($t72 >> 8) & 255); $__astroPHP_M[$t71 + 2] = chr(($t72 >> 16) & 255); $__astroPHP_M[$t71 + 3] = chr(($t72 >> 24) & 255);
} while (false);
do {
$t73 = $l1 + 44; if ($t73 < 0 || $t73 + 4 > $__astroPHP_N) __oob($t73);
$l6 = unpack('V', $__astroPHP_M, $t73)[1];
$t74 = $l6 + 12; if ($t74 < 0 || $t74 + 4 > $__astroPHP_N) __oob($t74);
$l3 = unpack('V', $__astroPHP_M, $t74)[1];
$t75 = ($l3 === 0);
if ($t75) { break 1; }
$l3 = __mul32($l3, 48);
$t76 = $l6 + 8; if ($t76 < 0 || $t76 + 4 > $__astroPHP_N) __oob($t76);
$l4 = unpack('V', $__astroPHP_M, $t76)[1];
while (true) {
\AstroPHP\Internal\Budget::tick();
$l4 = $l4;
C1048::f1048($l0, $l4);
$l5 = ($l3 + 4294967248) & 0xFFFFFFFF;
$l3 = $l5;
$l4 = ($l4 + 48) & 0xFFFFFFFF;
$t77 = $l5;
if ($t77) { continue 1; }
break;
}
} while (false);
do {
$t78 = $l6 + 24; if ($t78 < 0 || $t78 + 4 > $__astroPHP_N) __oob($t78);
$l7 = unpack('V', $__astroPHP_M, $t78)[1];
$t79 = ($l7 === 0);
if ($t79) { break 1; }
do {
$t80 = $l7 + 12; if ($t80 < 0 || $t80 + 4 > $__astroPHP_N) __oob($t80);
$l3 = unpack('V', $__astroPHP_M, $t80)[1];
$t81 = ($l3 === 0);
if ($t81) { break 1; }
$l6 = __mul32($l3, 20);
$t82 = $l7 + 8; if ($t82 < 0 || $t82 + 4 > $__astroPHP_N) __oob($t82);
$l8 = unpack('V', $__astroPHP_M, $t82)[1];
$l3 = 0;
while (true) {
\AstroPHP\Internal\Budget::tick();
do {
$l4 = $l3;
$l3 = ($l8 + $l4) & 0xFFFFFFFF;
$t83 = $l3; if ($t83 < 0 || $t83 + 4 > $__astroPHP_N) __oob($t83);
$l5 = unpack('V', $__astroPHP_M, $t83)[1];
$t84 = ($l5 === 0);
if ($t84) { break 1; }
do {
$t85 = $l0 + 8; if ($t85 < 0 || $t85 + 4 > $__astroPHP_N) __oob($t85);
$l5 = ($l5 - (unpack('V', $__astroPHP_M, $t85)[1])) & 0xFFFFFFFF;
$t86 = $l0 + 12; if ($t86 < 0 || $t86 + 4 > $__astroPHP_N) __oob($t86);
$t87 = ($l5 < (unpack('V', $__astroPHP_M, $t86)[1]));
if ($t87) { break 1; }
C1028::f1028($l0, $l3);
break 2;
} while (false);
$t88 = $l0 + 16; if ($t88 < 0 || $t88 + 4 > $__astroPHP_N) __oob($t88);
$t89 = $l3; $t90 = ((unpack('V', $__astroPHP_M, $t88)[1]) + $l5) & 0xFFFFFFFF; if ($t89 < 0 || $t89 + 4 > $__astroPHP_N) __oob($t89);
$__astroPHP_M[$t89] = chr($t90 & 255); $__astroPHP_M[$t89 + 1] = chr(($t90 >> 8) & 255); $__astroPHP_M[$t89 + 2] = chr(($t90 >> 16) & 255); $__astroPHP_M[$t89 + 3] = chr(($t90 >> 24) & 255);
} while (false);
C1029::f1029($l0, ($l3 + 8) & 0xFFFFFFFF);
do {
$l3 = ($l3 + 4) & 0xFFFFFFFF;
$t91 = $l3; if ($t91 < 0 || $t91 + 4 > $__astroPHP_N) __oob($t91);
$l5 = unpack('V', $__astroPHP_M, $t91)[1];
$t92 = ($l5 === 0);
if ($t92) { break 1; }
do {
$t93 = $l0 + 8; if ($t93 < 0 || $t93 + 4 > $__astroPHP_N) __oob($t93);
$l5 = ($l5 - (unpack('V', $__astroPHP_M, $t93)[1])) & 0xFFFFFFFF;
$t94 = $l0 + 12; if ($t94 < 0 || $t94 + 4 > $__astroPHP_N) __oob($t94);
$t95 = ($l5 < (unpack('V', $__astroPHP_M, $t94)[1]));
if ($t95) { break 1; }
C1028::f1028($l0, $l3);
break 2;
} while (false);
$t96 = $l0 + 16; if ($t96 < 0 || $t96 + 4 > $__astroPHP_N) __oob($t96);
$t97 = $l3; $t98 = ((unpack('V', $__astroPHP_M, $t96)[1]) + $l5) & 0xFFFFFFFF; if ($t97 < 0 || $t97 + 4 > $__astroPHP_N) __oob($t97);
$__astroPHP_M[$t97] = chr($t98 & 255); $__astroPHP_M[$t97 + 1] = chr(($t98 >> 8) & 255); $__astroPHP_M[$t97 + 2] = chr(($t98 >> 16) & 255); $__astroPHP_M[$t97 + 3] = chr(($t98 >> 24) & 255);
} while (false);
$l4 = ($l4 + 20) & 0xFFFFFFFF;
$l3 = $l4;
$t99 = ($l6 !== $l4);
if ($t99) { continue 1; }
break;
}
} while (false);
C1049::f1049($l0, ($l7 + 24) & 0xFFFFFFFF);
$t100 = $l7 + 44; if ($t100 < 0 || $t100 + 4 > $__astroPHP_N) __oob($t100);
$l3 = unpack('V', $__astroPHP_M, $t100)[1];
$t101 = ($l3 === 0);
if ($t101) { break 1; }
do {
$t102 = $l3; if ($t102 < 0 || $t102 + 4 > $__astroPHP_N) __oob($t102);
$l4 = unpack('V', $__astroPHP_M, $t102)[1];
$t103 = ($l4 === 0);
if ($t103) { break 1; }
do {
$t104 = $l0 + 8; if ($t104 < 0 || $t104 + 4 > $__astroPHP_N) __oob($t104);
$l4 = ($l4 - (unpack('V', $__astroPHP_M, $t104)[1])) & 0xFFFFFFFF;
$t105 = $l0 + 12; if ($t105 < 0 || $t105 + 4 > $__astroPHP_N) __oob($t105);
$t106 = ($l4 < (unpack('V', $__astroPHP_M, $t105)[1]));
if ($t106) { break 1; }
C1028::f1028($l0, $l3);
break 2;
} while (false);
$t107 = $l0 + 16; if ($t107 < 0 || $t107 + 4 > $__astroPHP_N) __oob($t107);
$t108 = $l3; $t109 = ((unpack('V', $__astroPHP_M, $t107)[1]) + $l4) & 0xFFFFFFFF; if ($t108 < 0 || $t108 + 4 > $__astroPHP_N) __oob($t108);
$__astroPHP_M[$t108] = chr($t109 & 255); $__astroPHP_M[$t108 + 1] = chr(($t109 >> 8) & 255); $__astroPHP_M[$t108 + 2] = chr(($t109 >> 16) & 255); $__astroPHP_M[$t108 + 3] = chr(($t109 >> 24) & 255);
} while (false);
C1031::f1031($l0, ($l3 + 8) & 0xFFFFFFFF);
$t110 = $l3 + 4; if ($t110 < 0 || $t110 + 4 > $__astroPHP_N) __oob($t110);
$l4 = unpack('V', $__astroPHP_M, $t110)[1];
$t111 = ($l4 === 0);
if ($t111) { break 1; }
do {
$t112 = $l0 + 8; if ($t112 < 0 || $t112 + 4 > $__astroPHP_N) __oob($t112);
$l4 = ($l4 - (unpack('V', $__astroPHP_M, $t112)[1])) & 0xFFFFFFFF;
$t113 = $l0 + 12; if ($t113 < 0 || $t113 + 4 > $__astroPHP_N) __oob($t113);
$t114 = ($l4 < (unpack('V', $__astroPHP_M, $t113)[1]));
if ($t114) { break 1; }
C1028::f1028($l0, ($l3 + 4) & 0xFFFFFFFF);
break 2;
} while (false);
$t115 = $l0 + 16; if ($t115 < 0 || $t115 + 4 > $__astroPHP_N) __oob($t115);
$t116 = $l3 + 4; $t117 = ((unpack('V', $__astroPHP_M, $t115)[1]) + $l4) & 0xFFFFFFFF; if ($t116 < 0 || $t116 + 4 > $__astroPHP_N) __oob($t116);
$__astroPHP_M[$t116] = chr($t117 & 255); $__astroPHP_M[$t116 + 1] = chr(($t117 >> 8) & 255); $__astroPHP_M[$t116 + 2] = chr(($t117 >> 16) & 255); $__astroPHP_M[$t116 + 3] = chr(($t117 >> 24) & 255);
} while (false);
do {
$t118 = $l1 + 48; if ($t118 < 0 || $t118 + 4 > $__astroPHP_N) __oob($t118);
$l3 = unpack('V', $__astroPHP_M, $t118)[1];
$t119 = ($l3 === 0);
if ($t119) { break 1; }
do {
$t120 = $l3; if ($t120 < 0 || $t120 + 4 > $__astroPHP_N) __oob($t120);
$l4 = unpack('V', $__astroPHP_M, $t120)[1];
$t121 = ($l4 === 0);
if ($t121) { break 1; }
do {
$t122 = $l0 + 8; if ($t122 < 0 || $t122 + 4 > $__astroPHP_N) __oob($t122);
$l4 = ($l4 - (unpack('V', $__astroPHP_M, $t122)[1])) & 0xFFFFFFFF;
$t123 = $l0 + 12; if ($t123 < 0 || $t123 + 4 > $__astroPHP_N) __oob($t123);
$t124 = ($l4 < (unpack('V', $__astroPHP_M, $t123)[1]));
if ($t124) { break 1; }
C1028::f1028($l0, $l3);
break 2;
} while (false);
$t125 = $l0 + 16; if ($t125 < 0 || $t125 + 4 > $__astroPHP_N) __oob($t125);
$t126 = $l3; $t127 = ((unpack('V', $__astroPHP_M, $t125)[1]) + $l4) & 0xFFFFFFFF; if ($t126 < 0 || $t126 + 4 > $__astroPHP_N) __oob($t126);
$__astroPHP_M[$t126] = chr($t127 & 255); $__astroPHP_M[$t126 + 1] = chr(($t127 >> 8) & 255); $__astroPHP_M[$t126 + 2] = chr(($t127 >> 16) & 255); $__astroPHP_M[$t126 + 3] = chr(($t127 >> 24) & 255);
} while (false);
C1031::f1031($l0, ($l3 + 8) & 0xFFFFFFFF);
$t128 = $l3 + 4; if ($t128 < 0 || $t128 + 4 > $__astroPHP_N) __oob($t128);
$l4 = unpack('V', $__astroPHP_M, $t128)[1];
$t129 = ($l4 === 0);
if ($t129) { break 1; }
do {
$t130 = $l0 + 8; if ($t130 < 0 || $t130 + 4 > $__astroPHP_N) __oob($t130);
$l4 = ($l4 - (unpack('V', $__astroPHP_M, $t130)[1])) & 0xFFFFFFFF;
$t131 = $l0 + 12; if ($t131 < 0 || $t131 + 4 > $__astroPHP_N) __oob($t131);
$t132 = ($l4 < (unpack('V', $__astroPHP_M, $t131)[1]));
if ($t132) { break 1; }
C1028::f1028($l0, ($l3 + 4) & 0xFFFFFFFF);
break 2;
} while (false);
$t133 = $l0 + 16; if ($t133 < 0 || $t133 + 4 > $__astroPHP_N) __oob($t133);
$t134 = $l3 + 4; $t135 = ((unpack('V', $__astroPHP_M, $t133)[1]) + $l4) & 0xFFFFFFFF; if ($t134 < 0 || $t134 + 4 > $__astroPHP_N) __oob($t134);
$__astroPHP_M[$t134] = chr($t135 & 255); $__astroPHP_M[$t134 + 1] = chr(($t135 >> 8) & 255); $__astroPHP_M[$t134 + 2] = chr(($t135 >> 16) & 255); $__astroPHP_M[$t134 + 3] = chr(($t135 >> 24) & 255);
} while (false);
do {
$t136 = $l1 + 52; if ($t136 < 0 || $t136 + 4 > $__astroPHP_N) __oob($t136);
$l3 = unpack('V', $__astroPHP_M, $t136)[1];
$t137 = ($l3 === 0);
if ($t137) { break 1; }
C1050::f1050($l0, $l3);
} while (false);
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
