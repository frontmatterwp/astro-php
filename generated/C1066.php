<?php
namespace AstroPHP\Internal\Generated;
final class C1066 {
public static function f1066($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$t0 = $l1 + 4; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l2 = unpack('V', $__astroPHP_M, $t0)[1];
do {
do {
do {
$t1 = $l1; if ($t1 < 0 || $t1 + 1 > $__astroPHP_N) __oob($t1);
$t2 = ((ord($__astroPHP_M[$t1])) !== 8);
if ($t2) { break 1; }
do {
$t3 = $l2; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$l1 = unpack('V', $__astroPHP_M, $t3)[1];
$t4 = ($l1 === 0);
if ($t4) { break 1; }
do {
$t5 = $l0 + 8; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$l1 = ($l1 - (unpack('V', $__astroPHP_M, $t5)[1])) & 0xFFFFFFFF;
$t6 = $l0 + 12; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$t7 = ($l1 < (unpack('V', $__astroPHP_M, $t6)[1]));
if ($t7) { break 1; }
C1028::f1028($l0, $l2);
break 2;
} while (false);
$t8 = $l0 + 16; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$t9 = $l2; $t10 = ((unpack('V', $__astroPHP_M, $t8)[1]) + $l1) & 0xFFFFFFFF; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$__astroPHP_M[$t9] = chr($t10 & 255); $__astroPHP_M[$t9 + 1] = chr(($t10 >> 8) & 255); $__astroPHP_M[$t9 + 2] = chr(($t10 >> 16) & 255); $__astroPHP_M[$t9 + 3] = chr(($t10 >> 24) & 255);
} while (false);
C1100::f1100($l0, $l2);
$t11 = $l2 + 4; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
$l1 = unpack('V', $__astroPHP_M, $t11)[1];
$t12 = ($l1 === 0);
if ($t12) { break 2; }
do {
$t13 = $l0 + 8; if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
$l1 = ($l1 - (unpack('V', $__astroPHP_M, $t13)[1])) & 0xFFFFFFFF;
$t14 = $l0 + 12; if ($t14 < 0 || $t14 + 4 > $__astroPHP_N) __oob($t14);
$t15 = ($l1 < (unpack('V', $__astroPHP_M, $t14)[1]));
if ($t15) { break 1; }
C1028::f1028($l0, ($l2 + 4) & 0xFFFFFFFF);
return;
} while (false);
$t16 = $l0 + 16; if ($t16 < 0 || $t16 + 4 > $__astroPHP_N) __oob($t16);
$t17 = $l2 + 4; $t18 = ((unpack('V', $__astroPHP_M, $t16)[1]) + $l1) & 0xFFFFFFFF; if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
$__astroPHP_M[$t17] = chr($t18 & 255); $__astroPHP_M[$t17 + 1] = chr(($t18 >> 8) & 255); $__astroPHP_M[$t17 + 2] = chr(($t18 >> 16) & 255); $__astroPHP_M[$t17 + 3] = chr(($t18 >> 24) & 255);
return;
} while (false);
do {
$t19 = $l2; if ($t19 < 0 || $t19 + 4 > $__astroPHP_N) __oob($t19);
$l1 = unpack('V', $__astroPHP_M, $t19)[1];
$t20 = ($l1 === 0);
if ($t20) { break 1; }
do {
$t21 = $l0 + 8; if ($t21 < 0 || $t21 + 4 > $__astroPHP_N) __oob($t21);
$l1 = ($l1 - (unpack('V', $__astroPHP_M, $t21)[1])) & 0xFFFFFFFF;
$t22 = $l0 + 12; if ($t22 < 0 || $t22 + 4 > $__astroPHP_N) __oob($t22);
$t23 = ($l1 < (unpack('V', $__astroPHP_M, $t22)[1]));
if ($t23) { break 1; }
C1028::f1028($l0, $l2);
break 2;
} while (false);
$t24 = $l0 + 16; if ($t24 < 0 || $t24 + 4 > $__astroPHP_N) __oob($t24);
$t25 = $l2; $t26 = ((unpack('V', $__astroPHP_M, $t24)[1]) + $l1) & 0xFFFFFFFF; if ($t25 < 0 || $t25 + 4 > $__astroPHP_N) __oob($t25);
$__astroPHP_M[$t25] = chr($t26 & 255); $__astroPHP_M[$t25 + 1] = chr(($t26 >> 8) & 255); $__astroPHP_M[$t25 + 2] = chr(($t26 >> 16) & 255); $__astroPHP_M[$t25 + 3] = chr(($t26 >> 24) & 255);
} while (false);
do {
$t27 = $l2 + 12; if ($t27 < 0 || $t27 + 4 > $__astroPHP_N) __oob($t27);
$l1 = unpack('V', $__astroPHP_M, $t27)[1];
$t28 = ($l1 === 0);
if ($t28) { break 1; }
$l1 = ($l1 << (3 & 31)) & 0xFFFFFFFF;
$t29 = $l2 + 8; if ($t29 < 0 || $t29 + 4 > $__astroPHP_N) __oob($t29);
$l3 = unpack('V', $__astroPHP_M, $t29)[1];
while (true) {
\AstroPHP\Internal\Budget::tick();
$l4 = $l1;
$l3 = $l3;
$t30 = (($l3 + 4) & 0xFFFFFFFF); if ($t30 < 0 || $t30 + 4 > $__astroPHP_N) __oob($t30);
$l1 = unpack('V', $__astroPHP_M, $t30)[1];
do {
do {
$t31 = $l3; if ($t31 < 0 || $t31 + 1 > $__astroPHP_N) __oob($t31);
$t32 = ((ord($__astroPHP_M[$t31])) !== 1);
if ($t32) { break 1; }
do {
$t33 = $l1; if ($t33 < 0 || $t33 + 4 > $__astroPHP_N) __oob($t33);
$l5 = unpack('V', $__astroPHP_M, $t33)[1];
$t34 = ($l5 === 0);
if ($t34) { break 1; }
do {
$t35 = $l0 + 8; if ($t35 < 0 || $t35 + 4 > $__astroPHP_N) __oob($t35);
$l5 = ($l5 - (unpack('V', $__astroPHP_M, $t35)[1])) & 0xFFFFFFFF;
$t36 = $l0 + 12; if ($t36 < 0 || $t36 + 4 > $__astroPHP_N) __oob($t36);
$t37 = ($l5 < (unpack('V', $__astroPHP_M, $t36)[1]));
if ($t37) { break 1; }
C1028::f1028($l0, $l1);
break 2;
} while (false);
$t38 = $l0 + 16; if ($t38 < 0 || $t38 + 4 > $__astroPHP_N) __oob($t38);
$t39 = $l1; $t40 = ((unpack('V', $__astroPHP_M, $t38)[1]) + $l5) & 0xFFFFFFFF; if ($t39 < 0 || $t39 + 4 > $__astroPHP_N) __oob($t39);
$__astroPHP_M[$t39] = chr($t40 & 255); $__astroPHP_M[$t39 + 1] = chr(($t40 >> 8) & 255); $__astroPHP_M[$t39 + 2] = chr(($t40 >> 16) & 255); $__astroPHP_M[$t39 + 3] = chr(($t40 >> 24) & 255);
} while (false);
C1082::f1082($l0, ($l1 + 8) & 0xFFFFFFFF);
C1101::f1101($l0, ($l1 + 16) & 0xFFFFFFFF);
$t41 = $l1 + 4; if ($t41 < 0 || $t41 + 4 > $__astroPHP_N) __oob($t41);
$l5 = unpack('V', $__astroPHP_M, $t41)[1];
$t42 = ($l5 === 0);
if ($t42) { break 2; }
do {
$t43 = $l0 + 8; if ($t43 < 0 || $t43 + 4 > $__astroPHP_N) __oob($t43);
$l5 = ($l5 - (unpack('V', $__astroPHP_M, $t43)[1])) & 0xFFFFFFFF;
$t44 = $l0 + 12; if ($t44 < 0 || $t44 + 4 > $__astroPHP_N) __oob($t44);
$t45 = ($l5 < (unpack('V', $__astroPHP_M, $t44)[1]));
if ($t45) { break 1; }
C1028::f1028($l0, ($l1 + 4) & 0xFFFFFFFF);
break 3;
} while (false);
$t46 = $l0 + 16; if ($t46 < 0 || $t46 + 4 > $__astroPHP_N) __oob($t46);
$t47 = $l1 + 4; $t48 = ((unpack('V', $__astroPHP_M, $t46)[1]) + $l5) & 0xFFFFFFFF; if ($t47 < 0 || $t47 + 4 > $__astroPHP_N) __oob($t47);
$__astroPHP_M[$t47] = chr($t48 & 255); $__astroPHP_M[$t47 + 1] = chr(($t48 >> 8) & 255); $__astroPHP_M[$t47 + 2] = chr(($t48 >> 16) & 255); $__astroPHP_M[$t47 + 3] = chr(($t48 >> 24) & 255);
break 2;
} while (false);
do {
$t49 = $l1; if ($t49 < 0 || $t49 + 4 > $__astroPHP_N) __oob($t49);
$l5 = unpack('V', $__astroPHP_M, $t49)[1];
$t50 = ($l5 === 0);
if ($t50) { break 1; }
do {
$t51 = $l0 + 8; if ($t51 < 0 || $t51 + 4 > $__astroPHP_N) __oob($t51);
$l5 = ($l5 - (unpack('V', $__astroPHP_M, $t51)[1])) & 0xFFFFFFFF;
$t52 = $l0 + 12; if ($t52 < 0 || $t52 + 4 > $__astroPHP_N) __oob($t52);
$t53 = ($l5 < (unpack('V', $__astroPHP_M, $t52)[1]));
if ($t53) { break 1; }
C1028::f1028($l0, $l1);
break 2;
} while (false);
$t54 = $l0 + 16; if ($t54 < 0 || $t54 + 4 > $__astroPHP_N) __oob($t54);
$t55 = $l1; $t56 = ((unpack('V', $__astroPHP_M, $t54)[1]) + $l5) & 0xFFFFFFFF; if ($t55 < 0 || $t55 + 4 > $__astroPHP_N) __oob($t55);
$__astroPHP_M[$t55] = chr($t56 & 255); $__astroPHP_M[$t55 + 1] = chr(($t56 >> 8) & 255); $__astroPHP_M[$t55 + 2] = chr(($t56 >> 16) & 255); $__astroPHP_M[$t55 + 3] = chr(($t56 >> 24) & 255);
} while (false);
do {
$t57 = $l1 + 8; if ($t57 < 0 || $t57 + 4 > $__astroPHP_N) __oob($t57);
$l5 = unpack('V', $__astroPHP_M, $t57)[1];
$t58 = ($l5 === 0);
if ($t58) { break 1; }
do {
$t59 = $l0 + 8; if ($t59 < 0 || $t59 + 4 > $__astroPHP_N) __oob($t59);
$l5 = ($l5 - (unpack('V', $__astroPHP_M, $t59)[1])) & 0xFFFFFFFF;
$t60 = $l0 + 12; if ($t60 < 0 || $t60 + 4 > $__astroPHP_N) __oob($t60);
$t61 = ($l5 < (unpack('V', $__astroPHP_M, $t60)[1]));
if ($t61) { break 1; }
C1028::f1028($l0, ($l1 + 8) & 0xFFFFFFFF);
break 2;
} while (false);
$t62 = $l0 + 16; if ($t62 < 0 || $t62 + 4 > $__astroPHP_N) __oob($t62);
$t63 = $l1 + 8; $t64 = ((unpack('V', $__astroPHP_M, $t62)[1]) + $l5) & 0xFFFFFFFF; if ($t63 < 0 || $t63 + 4 > $__astroPHP_N) __oob($t63);
$__astroPHP_M[$t63] = chr($t64 & 255); $__astroPHP_M[$t63 + 1] = chr(($t64 >> 8) & 255); $__astroPHP_M[$t63 + 2] = chr(($t64 >> 16) & 255); $__astroPHP_M[$t63 + 3] = chr(($t64 >> 24) & 255);
} while (false);
do {
$t65 = $l1 + 12; if ($t65 < 0 || $t65 + 4 > $__astroPHP_N) __oob($t65);
$l5 = unpack('V', $__astroPHP_M, $t65)[1];
$t66 = ($l5 === 0);
if ($t66) { break 1; }
do {
$t67 = $l0 + 8; if ($t67 < 0 || $t67 + 4 > $__astroPHP_N) __oob($t67);
$l5 = ($l5 - (unpack('V', $__astroPHP_M, $t67)[1])) & 0xFFFFFFFF;
$t68 = $l0 + 12; if ($t68 < 0 || $t68 + 4 > $__astroPHP_N) __oob($t68);
$t69 = ($l5 < (unpack('V', $__astroPHP_M, $t68)[1]));
if ($t69) { break 1; }
C1028::f1028($l0, ($l1 + 12) & 0xFFFFFFFF);
break 2;
} while (false);
$t70 = $l0 + 16; if ($t70 < 0 || $t70 + 4 > $__astroPHP_N) __oob($t70);
$t71 = $l1 + 12; $t72 = ((unpack('V', $__astroPHP_M, $t70)[1]) + $l5) & 0xFFFFFFFF; if ($t71 < 0 || $t71 + 4 > $__astroPHP_N) __oob($t71);
$__astroPHP_M[$t71] = chr($t72 & 255); $__astroPHP_M[$t71 + 1] = chr(($t72 >> 8) & 255); $__astroPHP_M[$t71 + 2] = chr(($t72 >> 16) & 255); $__astroPHP_M[$t71 + 3] = chr(($t72 >> 24) & 255);
} while (false);
do {
$t73 = $l1 + 36; if ($t73 < 0 || $t73 + 1 > $__astroPHP_N) __oob($t73);
$t74 = ((ord($__astroPHP_M[$t73])) === 255);
if ($t74) { break 1; }
C1029::f1029($l0, ($l1 + 36) & 0xFFFFFFFF);
} while (false);
$t75 = $l1 + 4; if ($t75 < 0 || $t75 + 4 > $__astroPHP_N) __oob($t75);
$l5 = unpack('V', $__astroPHP_M, $t75)[1];
$t76 = ($l5 === 0);
if ($t76) { break 1; }
do {
$t77 = $l0 + 8; if ($t77 < 0 || $t77 + 4 > $__astroPHP_N) __oob($t77);
$l5 = ($l5 - (unpack('V', $__astroPHP_M, $t77)[1])) & 0xFFFFFFFF;
$t78 = $l0 + 12; if ($t78 < 0 || $t78 + 4 > $__astroPHP_N) __oob($t78);
$t79 = ($l5 < (unpack('V', $__astroPHP_M, $t78)[1]));
if ($t79) { break 1; }
C1028::f1028($l0, ($l1 + 4) & 0xFFFFFFFF);
break 2;
} while (false);
$t80 = $l0 + 16; if ($t80 < 0 || $t80 + 4 > $__astroPHP_N) __oob($t80);
$t81 = $l1 + 4; $t82 = ((unpack('V', $__astroPHP_M, $t80)[1]) + $l5) & 0xFFFFFFFF; if ($t81 < 0 || $t81 + 4 > $__astroPHP_N) __oob($t81);
$__astroPHP_M[$t81] = chr($t82 & 255); $__astroPHP_M[$t81 + 1] = chr(($t82 >> 8) & 255); $__astroPHP_M[$t81 + 2] = chr(($t82 >> 16) & 255); $__astroPHP_M[$t81 + 3] = chr(($t82 >> 24) & 255);
} while (false);
$l4 = ($l4 + 4294967288) & 0xFFFFFFFF;
$l1 = $l4;
$l3 = ($l3 + 8) & 0xFFFFFFFF;
$t83 = $l4;
if ($t83) { continue 1; }
break;
}
} while (false);
do {
$t84 = $l2 + 24; if ($t84 < 0 || $t84 + 4 > $__astroPHP_N) __oob($t84);
$l1 = unpack('V', $__astroPHP_M, $t84)[1];
$t85 = ($l1 === 0);
if ($t85) { break 1; }
do {
$t86 = $l1; if ($t86 < 0 || $t86 + 4 > $__astroPHP_N) __oob($t86);
$l3 = unpack('V', $__astroPHP_M, $t86)[1];
$t87 = ($l3 === 0);
if ($t87) { break 1; }
do {
$t88 = $l0 + 8; if ($t88 < 0 || $t88 + 4 > $__astroPHP_N) __oob($t88);
$l3 = ($l3 - (unpack('V', $__astroPHP_M, $t88)[1])) & 0xFFFFFFFF;
$t89 = $l0 + 12; if ($t89 < 0 || $t89 + 4 > $__astroPHP_N) __oob($t89);
$t90 = ($l3 < (unpack('V', $__astroPHP_M, $t89)[1]));
if ($t90) { break 1; }
C1028::f1028($l0, $l1);
break 2;
} while (false);
$t91 = $l0 + 16; if ($t91 < 0 || $t91 + 4 > $__astroPHP_N) __oob($t91);
$t92 = $l1; $t93 = ((unpack('V', $__astroPHP_M, $t91)[1]) + $l3) & 0xFFFFFFFF; if ($t92 < 0 || $t92 + 4 > $__astroPHP_N) __oob($t92);
$__astroPHP_M[$t92] = chr($t93 & 255); $__astroPHP_M[$t92 + 1] = chr(($t93 >> 8) & 255); $__astroPHP_M[$t92 + 2] = chr(($t93 >> 16) & 255); $__astroPHP_M[$t92 + 3] = chr(($t93 >> 24) & 255);
} while (false);
do {
do {
$t94 = $l1 + 8; if ($t94 < 0 || $t94 + 1 > $__astroPHP_N) __oob($t94);
$l3 = ord($__astroPHP_M[$t94]);
$t95 = (((($l3 + 4294967291) & 0xFFFFFFFF) & 255) < 43);
if ($t95) { break 1; }
C1065::f1065($l0, ($l1 + 8) & 0xFFFFFFFF);
break 2;
} while (false);
$t96 = (($l3 & 62) !== 8);
if ($t96) { break 4; }
$t97 = $l1 + 12; if ($t97 < 0 || $t97 + 4 > $__astroPHP_N) __oob($t97);
$l4 = unpack('V', $__astroPHP_M, $t97)[1];
do {
$t98 = (($l3 & 255) !== 8);
if ($t98) { break 1; }
do {
$t99 = $l4; if ($t99 < 0 || $t99 + 4 > $__astroPHP_N) __oob($t99);
$l3 = unpack('V', $__astroPHP_M, $t99)[1];
$t100 = ($l3 === 0);
if ($t100) { break 1; }
do {
$t101 = $l0 + 8; if ($t101 < 0 || $t101 + 4 > $__astroPHP_N) __oob($t101);
$l3 = ($l3 - (unpack('V', $__astroPHP_M, $t101)[1])) & 0xFFFFFFFF;
$t102 = $l0 + 12; if ($t102 < 0 || $t102 + 4 > $__astroPHP_N) __oob($t102);
$t103 = ($l3 < (unpack('V', $__astroPHP_M, $t102)[1]));
if ($t103) { break 1; }
C1028::f1028($l0, $l4);
break 2;
} while (false);
$t104 = $l0 + 16; if ($t104 < 0 || $t104 + 4 > $__astroPHP_N) __oob($t104);
$t105 = $l4; $t106 = ((unpack('V', $__astroPHP_M, $t104)[1]) + $l3) & 0xFFFFFFFF; if ($t105 < 0 || $t105 + 4 > $__astroPHP_N) __oob($t105);
$__astroPHP_M[$t105] = chr($t106 & 255); $__astroPHP_M[$t105 + 1] = chr(($t106 >> 8) & 255); $__astroPHP_M[$t105 + 2] = chr(($t106 >> 16) & 255); $__astroPHP_M[$t105 + 3] = chr(($t106 >> 24) & 255);
} while (false);
C1100::f1100($l0, $l4);
$t107 = $l4 + 4; if ($t107 < 0 || $t107 + 4 > $__astroPHP_N) __oob($t107);
$l3 = unpack('V', $__astroPHP_M, $t107)[1];
$t108 = ($l3 === 0);
if ($t108) { break 2; }
do {
$t109 = $l0 + 8; if ($t109 < 0 || $t109 + 4 > $__astroPHP_N) __oob($t109);
$l3 = ($l3 - (unpack('V', $__astroPHP_M, $t109)[1])) & 0xFFFFFFFF;
$t110 = $l0 + 12; if ($t110 < 0 || $t110 + 4 > $__astroPHP_N) __oob($t110);
$t111 = ($l3 < (unpack('V', $__astroPHP_M, $t110)[1]));
if ($t111) { break 1; }
C1028::f1028($l0, ($l4 + 4) & 0xFFFFFFFF);
break 3;
} while (false);
$t112 = $l0 + 16; if ($t112 < 0 || $t112 + 4 > $__astroPHP_N) __oob($t112);
$t113 = $l4 + 4; $t114 = ((unpack('V', $__astroPHP_M, $t112)[1]) + $l3) & 0xFFFFFFFF; if ($t113 < 0 || $t113 + 4 > $__astroPHP_N) __oob($t113);
$__astroPHP_M[$t113] = chr($t114 & 255); $__astroPHP_M[$t113 + 1] = chr(($t114 >> 8) & 255); $__astroPHP_M[$t113 + 2] = chr(($t114 >> 16) & 255); $__astroPHP_M[$t113 + 3] = chr(($t114 >> 24) & 255);
break 2;
} while (false);
C1102::f1102($l0, $l4);
} while (false);
$t115 = $l1 + 4; if ($t115 < 0 || $t115 + 4 > $__astroPHP_N) __oob($t115);
$l3 = unpack('V', $__astroPHP_M, $t115)[1];
$t116 = ($l3 === 0);
if ($t116) { break 1; }
do {
$t117 = $l0 + 8; if ($t117 < 0 || $t117 + 4 > $__astroPHP_N) __oob($t117);
$l3 = ($l3 - (unpack('V', $__astroPHP_M, $t117)[1])) & 0xFFFFFFFF;
$t118 = $l0 + 12; if ($t118 < 0 || $t118 + 4 > $__astroPHP_N) __oob($t118);
$t119 = ($l3 < (unpack('V', $__astroPHP_M, $t118)[1]));
if ($t119) { break 1; }
C1028::f1028($l0, ($l1 + 4) & 0xFFFFFFFF);
break 2;
} while (false);
$t120 = $l0 + 16; if ($t120 < 0 || $t120 + 4 > $__astroPHP_N) __oob($t120);
$t121 = $l1 + 4; $t122 = ((unpack('V', $__astroPHP_M, $t120)[1]) + $l3) & 0xFFFFFFFF; if ($t121 < 0 || $t121 + 4 > $__astroPHP_N) __oob($t121);
$__astroPHP_M[$t121] = chr($t122 & 255); $__astroPHP_M[$t121 + 1] = chr(($t122 >> 8) & 255); $__astroPHP_M[$t121 + 2] = chr(($t122 >> 16) & 255); $__astroPHP_M[$t121 + 3] = chr(($t122 >> 24) & 255);
} while (false);
$t123 = $l2 + 4; if ($t123 < 0 || $t123 + 4 > $__astroPHP_N) __oob($t123);
$l1 = unpack('V', $__astroPHP_M, $t123)[1];
$t124 = ($l1 === 0);
if ($t124) { break 1; }
do {
$t125 = $l0 + 8; if ($t125 < 0 || $t125 + 4 > $__astroPHP_N) __oob($t125);
$l1 = ($l1 - (unpack('V', $__astroPHP_M, $t125)[1])) & 0xFFFFFFFF;
$t126 = $l0 + 12; if ($t126 < 0 || $t126 + 4 > $__astroPHP_N) __oob($t126);
$t127 = ($l1 < (unpack('V', $__astroPHP_M, $t126)[1]));
if ($t127) { break 1; }
C1028::f1028($l0, ($l2 + 4) & 0xFFFFFFFF);
return;
} while (false);
$t128 = $l0 + 16; if ($t128 < 0 || $t128 + 4 > $__astroPHP_N) __oob($t128);
$t129 = $l2 + 4; $t130 = ((unpack('V', $__astroPHP_M, $t128)[1]) + $l1) & 0xFFFFFFFF; if ($t129 < 0 || $t129 + 4 > $__astroPHP_N) __oob($t129);
$__astroPHP_M[$t129] = chr($t130 & 255); $__astroPHP_M[$t129 + 1] = chr(($t130 >> 8) & 255); $__astroPHP_M[$t129 + 2] = chr(($t130 >> 16) & 255); $__astroPHP_M[$t129 + 3] = chr(($t130 >> 24) & 255);
} while (false);
return;
} while (false);
C1902::f1902(1110828);
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
