<?php
namespace AstroPHP\Internal\Generated;
final class C1045 {
public static function f1045($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
do {
$t0 = $l1 + 4; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l2 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = ($l2 === 0);
if ($t1) { break 1; }
$l2 = ($l2 << (3 & 31)) & 0xFFFFFFFF;
$t2 = $l1; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$l1 = unpack('V', $__astroPHP_M, $t2)[1];
while (true) {
\AstroPHP\Internal\Budget::tick();
$l3 = $l2;
$l1 = $l1;
$t3 = (($l1 + 4) & 0xFFFFFFFF); if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$l2 = unpack('V', $__astroPHP_M, $t3)[1];
do {
do {
do {
do {
do {
do {
$t4 = $l1; if ($t4 < 0 || $t4 + 1 > $__astroPHP_N) __oob($t4);
$t5 = ord($__astroPHP_M[$t4]);
if ($t5 === 0) { break 1; } elseif ($t5 === 1) { break 2; } elseif ($t5 === 2) { break 3; } elseif ($t5 === 3) { break 4; } elseif ($t5 === 4) { break 5; } else { break 1; }
} while (false);
do {
$t6 = $l2; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$l4 = unpack('V', $__astroPHP_M, $t6)[1];
$t7 = ($l4 === 0);
if ($t7) { break 1; }
do {
$t8 = $l0 + 8; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$l4 = ($l4 - (unpack('V', $__astroPHP_M, $t8)[1])) & 0xFFFFFFFF;
$t9 = $l0 + 12; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$t10 = ($l4 < (unpack('V', $__astroPHP_M, $t9)[1]));
if ($t10) { break 1; }
C1028::f1028($l0, $l2);
break 2;
} while (false);
$t11 = $l0 + 16; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
$t12 = $l2; $t13 = ((unpack('V', $__astroPHP_M, $t11)[1]) + $l4) & 0xFFFFFFFF; if ($t12 < 0 || $t12 + 4 > $__astroPHP_N) __oob($t12);
$__astroPHP_M[$t12] = chr($t13 & 255); $__astroPHP_M[$t12 + 1] = chr(($t13 >> 8) & 255); $__astroPHP_M[$t12 + 2] = chr(($t13 >> 16) & 255); $__astroPHP_M[$t12 + 3] = chr(($t13 >> 24) & 255);
} while (false);
C1086::f1086($l0, $l2);
$t14 = $l2 + 4; if ($t14 < 0 || $t14 + 4 > $__astroPHP_N) __oob($t14);
$l4 = unpack('V', $__astroPHP_M, $t14)[1];
$t15 = ($l4 === 0);
if ($t15) { break 5; }
do {
$t16 = $l0 + 8; if ($t16 < 0 || $t16 + 4 > $__astroPHP_N) __oob($t16);
$l4 = ($l4 - (unpack('V', $__astroPHP_M, $t16)[1])) & 0xFFFFFFFF;
$t17 = $l0 + 12; if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
$t18 = ($l4 < (unpack('V', $__astroPHP_M, $t17)[1]));
if ($t18) { break 1; }
C1028::f1028($l0, ($l2 + 4) & 0xFFFFFFFF);
break 6;
} while (false);
$t19 = $l0 + 16; if ($t19 < 0 || $t19 + 4 > $__astroPHP_N) __oob($t19);
$t20 = $l2 + 4; $t21 = ((unpack('V', $__astroPHP_M, $t19)[1]) + $l4) & 0xFFFFFFFF; if ($t20 < 0 || $t20 + 4 > $__astroPHP_N) __oob($t20);
$__astroPHP_M[$t20] = chr($t21 & 255); $__astroPHP_M[$t20 + 1] = chr(($t21 >> 8) & 255); $__astroPHP_M[$t20 + 2] = chr(($t21 >> 16) & 255); $__astroPHP_M[$t20 + 3] = chr(($t21 >> 24) & 255);
break 5;
} while (false);
do {
$t22 = $l2; if ($t22 < 0 || $t22 + 4 > $__astroPHP_N) __oob($t22);
$l4 = unpack('V', $__astroPHP_M, $t22)[1];
$t23 = ($l4 === 0);
if ($t23) { break 1; }
do {
$t24 = $l0 + 8; if ($t24 < 0 || $t24 + 4 > $__astroPHP_N) __oob($t24);
$l4 = ($l4 - (unpack('V', $__astroPHP_M, $t24)[1])) & 0xFFFFFFFF;
$t25 = $l0 + 12; if ($t25 < 0 || $t25 + 4 > $__astroPHP_N) __oob($t25);
$t26 = ($l4 < (unpack('V', $__astroPHP_M, $t25)[1]));
if ($t26) { break 1; }
C1028::f1028($l0, $l2);
break 2;
} while (false);
$t27 = $l0 + 16; if ($t27 < 0 || $t27 + 4 > $__astroPHP_N) __oob($t27);
$t28 = $l2; $t29 = ((unpack('V', $__astroPHP_M, $t27)[1]) + $l4) & 0xFFFFFFFF; if ($t28 < 0 || $t28 + 4 > $__astroPHP_N) __oob($t28);
$__astroPHP_M[$t28] = chr($t29 & 255); $__astroPHP_M[$t28 + 1] = chr(($t29 >> 8) & 255); $__astroPHP_M[$t28 + 2] = chr(($t29 >> 16) & 255); $__astroPHP_M[$t28 + 3] = chr(($t29 >> 24) & 255);
} while (false);
C1082::f1082($l0, ($l2 + 8) & 0xFFFFFFFF);
do {
$t30 = $l2 + 16; if ($t30 < 0 || $t30 + 4 > $__astroPHP_N) __oob($t30);
$l4 = unpack('V', $__astroPHP_M, $t30)[1];
$t31 = ($l4 === 0);
if ($t31) { break 1; }
do {
$t32 = $l4; if ($t32 < 0 || $t32 + 4 > $__astroPHP_N) __oob($t32);
$l5 = unpack('V', $__astroPHP_M, $t32)[1];
$t33 = ($l5 === 0);
if ($t33) { break 1; }
do {
$t34 = $l0 + 8; if ($t34 < 0 || $t34 + 4 > $__astroPHP_N) __oob($t34);
$l5 = ($l5 - (unpack('V', $__astroPHP_M, $t34)[1])) & 0xFFFFFFFF;
$t35 = $l0 + 12; if ($t35 < 0 || $t35 + 4 > $__astroPHP_N) __oob($t35);
$t36 = ($l5 < (unpack('V', $__astroPHP_M, $t35)[1]));
if ($t36) { break 1; }
C1028::f1028($l0, $l4);
break 2;
} while (false);
$t37 = $l0 + 16; if ($t37 < 0 || $t37 + 4 > $__astroPHP_N) __oob($t37);
$t38 = $l4; $t39 = ((unpack('V', $__astroPHP_M, $t37)[1]) + $l5) & 0xFFFFFFFF; if ($t38 < 0 || $t38 + 4 > $__astroPHP_N) __oob($t38);
$__astroPHP_M[$t38] = chr($t39 & 255); $__astroPHP_M[$t38 + 1] = chr(($t39 >> 8) & 255); $__astroPHP_M[$t38 + 2] = chr(($t39 >> 16) & 255); $__astroPHP_M[$t38 + 3] = chr(($t39 >> 24) & 255);
} while (false);
C1031::f1031($l0, ($l4 + 8) & 0xFFFFFFFF);
$t40 = $l4 + 4; if ($t40 < 0 || $t40 + 4 > $__astroPHP_N) __oob($t40);
$l5 = unpack('V', $__astroPHP_M, $t40)[1];
$t41 = ($l5 === 0);
if ($t41) { break 1; }
do {
$t42 = $l0 + 8; if ($t42 < 0 || $t42 + 4 > $__astroPHP_N) __oob($t42);
$l5 = ($l5 - (unpack('V', $__astroPHP_M, $t42)[1])) & 0xFFFFFFFF;
$t43 = $l0 + 12; if ($t43 < 0 || $t43 + 4 > $__astroPHP_N) __oob($t43);
$t44 = ($l5 < (unpack('V', $__astroPHP_M, $t43)[1]));
if ($t44) { break 1; }
C1028::f1028($l0, ($l4 + 4) & 0xFFFFFFFF);
break 2;
} while (false);
$t45 = $l0 + 16; if ($t45 < 0 || $t45 + 4 > $__astroPHP_N) __oob($t45);
$t46 = $l4 + 4; $t47 = ((unpack('V', $__astroPHP_M, $t45)[1]) + $l5) & 0xFFFFFFFF; if ($t46 < 0 || $t46 + 4 > $__astroPHP_N) __oob($t46);
$__astroPHP_M[$t46] = chr($t47 & 255); $__astroPHP_M[$t46 + 1] = chr(($t47 >> 8) & 255); $__astroPHP_M[$t46 + 2] = chr(($t47 >> 16) & 255); $__astroPHP_M[$t46 + 3] = chr(($t47 >> 24) & 255);
} while (false);
$t48 = $l2 + 4; if ($t48 < 0 || $t48 + 4 > $__astroPHP_N) __oob($t48);
$l4 = unpack('V', $__astroPHP_M, $t48)[1];
$t49 = ($l4 === 0);
if ($t49) { break 4; }
do {
$t50 = $l0 + 8; if ($t50 < 0 || $t50 + 4 > $__astroPHP_N) __oob($t50);
$l4 = ($l4 - (unpack('V', $__astroPHP_M, $t50)[1])) & 0xFFFFFFFF;
$t51 = $l0 + 12; if ($t51 < 0 || $t51 + 4 > $__astroPHP_N) __oob($t51);
$t52 = ($l4 < (unpack('V', $__astroPHP_M, $t51)[1]));
if ($t52) { break 1; }
C1028::f1028($l0, ($l2 + 4) & 0xFFFFFFFF);
break 5;
} while (false);
$t53 = $l0 + 16; if ($t53 < 0 || $t53 + 4 > $__astroPHP_N) __oob($t53);
$t54 = $l2 + 4; $t55 = ((unpack('V', $__astroPHP_M, $t53)[1]) + $l4) & 0xFFFFFFFF; if ($t54 < 0 || $t54 + 4 > $__astroPHP_N) __oob($t54);
$__astroPHP_M[$t54] = chr($t55 & 255); $__astroPHP_M[$t54 + 1] = chr(($t55 >> 8) & 255); $__astroPHP_M[$t54 + 2] = chr(($t55 >> 16) & 255); $__astroPHP_M[$t54 + 3] = chr(($t55 >> 24) & 255);
break 4;
} while (false);
do {
$t56 = $l2; if ($t56 < 0 || $t56 + 4 > $__astroPHP_N) __oob($t56);
$l4 = unpack('V', $__astroPHP_M, $t56)[1];
$t57 = ($l4 === 0);
if ($t57) { break 1; }
do {
$t58 = $l0 + 8; if ($t58 < 0 || $t58 + 4 > $__astroPHP_N) __oob($t58);
$l4 = ($l4 - (unpack('V', $__astroPHP_M, $t58)[1])) & 0xFFFFFFFF;
$t59 = $l0 + 12; if ($t59 < 0 || $t59 + 4 > $__astroPHP_N) __oob($t59);
$t60 = ($l4 < (unpack('V', $__astroPHP_M, $t59)[1]));
if ($t60) { break 1; }
C1028::f1028($l0, $l2);
break 2;
} while (false);
$t61 = $l0 + 16; if ($t61 < 0 || $t61 + 4 > $__astroPHP_N) __oob($t61);
$t62 = $l2; $t63 = ((unpack('V', $__astroPHP_M, $t61)[1]) + $l4) & 0xFFFFFFFF; if ($t62 < 0 || $t62 + 4 > $__astroPHP_N) __oob($t62);
$__astroPHP_M[$t62] = chr($t63 & 255); $__astroPHP_M[$t62 + 1] = chr(($t63 >> 8) & 255); $__astroPHP_M[$t62 + 2] = chr(($t63 >> 16) & 255); $__astroPHP_M[$t62 + 3] = chr(($t63 >> 24) & 255);
} while (false);
C1087::f1087($l0, $l2);
$t64 = $l2 + 4; if ($t64 < 0 || $t64 + 4 > $__astroPHP_N) __oob($t64);
$l4 = unpack('V', $__astroPHP_M, $t64)[1];
$t65 = ($l4 === 0);
if ($t65) { break 3; }
do {
$t66 = $l0 + 8; if ($t66 < 0 || $t66 + 4 > $__astroPHP_N) __oob($t66);
$l4 = ($l4 - (unpack('V', $__astroPHP_M, $t66)[1])) & 0xFFFFFFFF;
$t67 = $l0 + 12; if ($t67 < 0 || $t67 + 4 > $__astroPHP_N) __oob($t67);
$t68 = ($l4 < (unpack('V', $__astroPHP_M, $t67)[1]));
if ($t68) { break 1; }
C1028::f1028($l0, ($l2 + 4) & 0xFFFFFFFF);
break 4;
} while (false);
$t69 = $l0 + 16; if ($t69 < 0 || $t69 + 4 > $__astroPHP_N) __oob($t69);
$t70 = $l2 + 4; $t71 = ((unpack('V', $__astroPHP_M, $t69)[1]) + $l4) & 0xFFFFFFFF; if ($t70 < 0 || $t70 + 4 > $__astroPHP_N) __oob($t70);
$__astroPHP_M[$t70] = chr($t71 & 255); $__astroPHP_M[$t70 + 1] = chr(($t71 >> 8) & 255); $__astroPHP_M[$t70 + 2] = chr(($t71 >> 16) & 255); $__astroPHP_M[$t70 + 3] = chr(($t71 >> 24) & 255);
break 3;
} while (false);
do {
$t72 = $l2; if ($t72 < 0 || $t72 + 4 > $__astroPHP_N) __oob($t72);
$l4 = unpack('V', $__astroPHP_M, $t72)[1];
$t73 = ($l4 === 0);
if ($t73) { break 1; }
do {
$t74 = $l0 + 8; if ($t74 < 0 || $t74 + 4 > $__astroPHP_N) __oob($t74);
$l4 = ($l4 - (unpack('V', $__astroPHP_M, $t74)[1])) & 0xFFFFFFFF;
$t75 = $l0 + 12; if ($t75 < 0 || $t75 + 4 > $__astroPHP_N) __oob($t75);
$t76 = ($l4 < (unpack('V', $__astroPHP_M, $t75)[1]));
if ($t76) { break 1; }
C1028::f1028($l0, $l2);
break 2;
} while (false);
$t77 = $l0 + 16; if ($t77 < 0 || $t77 + 4 > $__astroPHP_N) __oob($t77);
$t78 = $l2; $t79 = ((unpack('V', $__astroPHP_M, $t77)[1]) + $l4) & 0xFFFFFFFF; if ($t78 < 0 || $t78 + 4 > $__astroPHP_N) __oob($t78);
$__astroPHP_M[$t78] = chr($t79 & 255); $__astroPHP_M[$t78 + 1] = chr(($t79 >> 8) & 255); $__astroPHP_M[$t78 + 2] = chr(($t79 >> 16) & 255); $__astroPHP_M[$t78 + 3] = chr(($t79 >> 24) & 255);
} while (false);
C1088::f1088($l0, $l2);
$t80 = $l2 + 4; if ($t80 < 0 || $t80 + 4 > $__astroPHP_N) __oob($t80);
$l4 = unpack('V', $__astroPHP_M, $t80)[1];
$t81 = ($l4 === 0);
if ($t81) { break 2; }
do {
$t82 = $l0 + 8; if ($t82 < 0 || $t82 + 4 > $__astroPHP_N) __oob($t82);
$l4 = ($l4 - (unpack('V', $__astroPHP_M, $t82)[1])) & 0xFFFFFFFF;
$t83 = $l0 + 12; if ($t83 < 0 || $t83 + 4 > $__astroPHP_N) __oob($t83);
$t84 = ($l4 < (unpack('V', $__astroPHP_M, $t83)[1]));
if ($t84) { break 1; }
C1028::f1028($l0, ($l2 + 4) & 0xFFFFFFFF);
break 3;
} while (false);
$t85 = $l0 + 16; if ($t85 < 0 || $t85 + 4 > $__astroPHP_N) __oob($t85);
$t86 = $l2 + 4; $t87 = ((unpack('V', $__astroPHP_M, $t85)[1]) + $l4) & 0xFFFFFFFF; if ($t86 < 0 || $t86 + 4 > $__astroPHP_N) __oob($t86);
$__astroPHP_M[$t86] = chr($t87 & 255); $__astroPHP_M[$t86 + 1] = chr(($t87 >> 8) & 255); $__astroPHP_M[$t86 + 2] = chr(($t87 >> 16) & 255); $__astroPHP_M[$t86 + 3] = chr(($t87 >> 24) & 255);
break 2;
} while (false);
do {
$t88 = $l2; if ($t88 < 0 || $t88 + 4 > $__astroPHP_N) __oob($t88);
$l4 = unpack('V', $__astroPHP_M, $t88)[1];
$t89 = ($l4 === 0);
if ($t89) { break 1; }
do {
$t90 = $l0 + 8; if ($t90 < 0 || $t90 + 4 > $__astroPHP_N) __oob($t90);
$l4 = ($l4 - (unpack('V', $__astroPHP_M, $t90)[1])) & 0xFFFFFFFF;
$t91 = $l0 + 12; if ($t91 < 0 || $t91 + 4 > $__astroPHP_N) __oob($t91);
$t92 = ($l4 < (unpack('V', $__astroPHP_M, $t91)[1]));
if ($t92) { break 1; }
C1028::f1028($l0, $l2);
break 2;
} while (false);
$t93 = $l0 + 16; if ($t93 < 0 || $t93 + 4 > $__astroPHP_N) __oob($t93);
$t94 = $l2; $t95 = ((unpack('V', $__astroPHP_M, $t93)[1]) + $l4) & 0xFFFFFFFF; if ($t94 < 0 || $t94 + 4 > $__astroPHP_N) __oob($t94);
$__astroPHP_M[$t94] = chr($t95 & 255); $__astroPHP_M[$t94 + 1] = chr(($t95 >> 8) & 255); $__astroPHP_M[$t94 + 2] = chr(($t95 >> 16) & 255); $__astroPHP_M[$t94 + 3] = chr(($t95 >> 24) & 255);
} while (false);
C1089::f1089($l0, $l2);
$t96 = $l2 + 4; if ($t96 < 0 || $t96 + 4 > $__astroPHP_N) __oob($t96);
$l4 = unpack('V', $__astroPHP_M, $t96)[1];
$t97 = ($l4 === 0);
if ($t97) { break 1; }
do {
$t98 = $l0 + 8; if ($t98 < 0 || $t98 + 4 > $__astroPHP_N) __oob($t98);
$l4 = ($l4 - (unpack('V', $__astroPHP_M, $t98)[1])) & 0xFFFFFFFF;
$t99 = $l0 + 12; if ($t99 < 0 || $t99 + 4 > $__astroPHP_N) __oob($t99);
$t100 = ($l4 < (unpack('V', $__astroPHP_M, $t99)[1]));
if ($t100) { break 1; }
C1028::f1028($l0, ($l2 + 4) & 0xFFFFFFFF);
break 2;
} while (false);
$t101 = $l0 + 16; if ($t101 < 0 || $t101 + 4 > $__astroPHP_N) __oob($t101);
$t102 = $l2 + 4; $t103 = ((unpack('V', $__astroPHP_M, $t101)[1]) + $l4) & 0xFFFFFFFF; if ($t102 < 0 || $t102 + 4 > $__astroPHP_N) __oob($t102);
$__astroPHP_M[$t102] = chr($t103 & 255); $__astroPHP_M[$t102 + 1] = chr(($t103 >> 8) & 255); $__astroPHP_M[$t102 + 2] = chr(($t103 >> 16) & 255); $__astroPHP_M[$t102 + 3] = chr(($t103 >> 24) & 255);
} while (false);
$l3 = ($l3 + 4294967288) & 0xFFFFFFFF;
$l2 = $l3;
$l1 = ($l1 + 8) & 0xFFFFFFFF;
$t104 = $l3;
if ($t104) { continue 1; }
break;
}
} while (false);
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
