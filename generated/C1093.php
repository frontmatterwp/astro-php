<?php
namespace AstroPHP\Internal\Generated;
final class C1093 {
public static function f1093($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l2 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
do {
$t0 = $l1; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l3 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = ($l3 === 0);
if ($t1) { break 1; }
do {
$t2 = $l0 + 8; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$l3 = ($l3 - (unpack('V', $__astroPHP_M, $t2)[1])) & 0xFFFFFFFF;
$t3 = $l0 + 12; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$t4 = ($l3 < (unpack('V', $__astroPHP_M, $t3)[1]));
if ($t4) { break 1; }
C1028::f1028($l0, $l1);
break 2;
} while (false);
$t5 = $l0 + 16; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$t6 = $l1; $t7 = ((unpack('V', $__astroPHP_M, $t5)[1]) + $l3) & 0xFFFFFFFF; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$__astroPHP_M[$t6] = chr($t7 & 255); $__astroPHP_M[$t6 + 1] = chr(($t7 >> 8) & 255); $__astroPHP_M[$t6 + 2] = chr(($t7 >> 16) & 255); $__astroPHP_M[$t6 + 3] = chr(($t7 >> 24) & 255);
} while (false);
do {
do {
$t8 = $l1 + 28; if ($t8 < 0 || $t8 + 1 > $__astroPHP_N) __oob($t8);
$t9 = ((ord($__astroPHP_M[$t8])) === 0);
if ($t9) { break 1; }
$t10 = $l1 + 8; if ($t10 < 0 || $t10 + 1 > $__astroPHP_N) __oob($t10);
$t11 = ((ord($__astroPHP_M[$t10])) !== 64);
if ($t11) { break 1; }
do {
do {
$t12 = $l1 + 16; if ($t12 < 0 || $t12 + 1 > $__astroPHP_N) __oob($t12);
$t13 = ord($__astroPHP_M[$t12]);
if ($t13 === 0) { break 1; } elseif ($t13 === 1) { break 3; } elseif ($t13 === 2) { break 3; } elseif ($t13 === 3) { break 2; } else { break 3; }
} while (false);
do {
$t14 = $l1 + 12; if ($t14 < 0 || $t14 + 4 > $__astroPHP_N) __oob($t14);
$l3 = unpack('V', $__astroPHP_M, $t14)[1];
$t15 = $l3; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$l4 = unpack('V', $__astroPHP_M, $t15)[1];
$t16 = ($l4 === 0);
if ($t16) { break 1; }
do {
$t17 = $l0 + 8; if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
$l4 = ($l4 - (unpack('V', $__astroPHP_M, $t17)[1])) & 0xFFFFFFFF;
$t18 = $l0 + 12; if ($t18 < 0 || $t18 + 4 > $__astroPHP_N) __oob($t18);
$t19 = ($l4 < (unpack('V', $__astroPHP_M, $t18)[1]));
if ($t19) { break 1; }
C1028::f1028($l0, $l3);
break 2;
} while (false);
$t20 = $l0 + 16; if ($t20 < 0 || $t20 + 4 > $__astroPHP_N) __oob($t20);
$t21 = $l3; $t22 = ((unpack('V', $__astroPHP_M, $t20)[1]) + $l4) & 0xFFFFFFFF; if ($t21 < 0 || $t21 + 4 > $__astroPHP_N) __oob($t21);
$__astroPHP_M[$t21] = chr($t22 & 255); $__astroPHP_M[$t21 + 1] = chr(($t22 >> 8) & 255); $__astroPHP_M[$t21 + 2] = chr(($t22 >> 16) & 255); $__astroPHP_M[$t21 + 3] = chr(($t22 >> 24) & 255);
} while (false);
do {
$t23 = $l3 + 4; if ($t23 < 0 || $t23 + 4 > $__astroPHP_N) __oob($t23);
$l4 = unpack('V', $__astroPHP_M, $t23)[1];
$t24 = ($l4 === 0);
if ($t24) { break 1; }
do {
$t25 = $l0 + 8; if ($t25 < 0 || $t25 + 4 > $__astroPHP_N) __oob($t25);
$l4 = ($l4 - (unpack('V', $__astroPHP_M, $t25)[1])) & 0xFFFFFFFF;
$t26 = $l0 + 12; if ($t26 < 0 || $t26 + 4 > $__astroPHP_N) __oob($t26);
$t27 = ($l4 < (unpack('V', $__astroPHP_M, $t26)[1]));
if ($t27) { break 1; }
C1028::f1028($l0, ($l3 + 4) & 0xFFFFFFFF);
break 2;
} while (false);
$t28 = $l0 + 16; if ($t28 < 0 || $t28 + 4 > $__astroPHP_N) __oob($t28);
$t29 = $l3 + 4; $t30 = ((unpack('V', $__astroPHP_M, $t28)[1]) + $l4) & 0xFFFFFFFF; if ($t29 < 0 || $t29 + 4 > $__astroPHP_N) __oob($t29);
$__astroPHP_M[$t29] = chr($t30 & 255); $__astroPHP_M[$t29 + 1] = chr(($t30 >> 8) & 255); $__astroPHP_M[$t29 + 2] = chr(($t30 >> 16) & 255); $__astroPHP_M[$t29 + 3] = chr(($t30 >> 24) & 255);
} while (false);
$t31 = $l1 + 20; if ($t31 < 0 || $t31 + 4 > $__astroPHP_N) __oob($t31);
$t32 = $l1 + 12; if ($t32 < 0 || $t32 + 4 > $__astroPHP_N) __oob($t32);
$t33 = (unpack('V', $__astroPHP_M, $t32)[1]); if ($t33 < 0 || $t33 + 8 > $__astroPHP_N) __oob($t33);
$t34 = (unpack('V', $__astroPHP_M, $t31)[1]); $t35 = unpack('P', $__astroPHP_M, $t33)[1]; if ($t34 < 0 || $t34 + 8 > $__astroPHP_N) __oob($t34);
__st64($__astroPHP_M, $t34, $t35);
break 3;
} while (false);
do {
$t36 = $l1 + 20; if ($t36 < 0 || $t36 + 4 > $__astroPHP_N) __oob($t36);
$l3 = unpack('V', $__astroPHP_M, $t36)[1];
$t37 = $l3; if ($t37 < 0 || $t37 + 4 > $__astroPHP_N) __oob($t37);
$l4 = unpack('V', $__astroPHP_M, $t37)[1];
$t38 = ($l4 === 0);
if ($t38) { break 1; }
do {
$t39 = $l0 + 8; if ($t39 < 0 || $t39 + 4 > $__astroPHP_N) __oob($t39);
$l4 = ($l4 - (unpack('V', $__astroPHP_M, $t39)[1])) & 0xFFFFFFFF;
$t40 = $l0 + 12; if ($t40 < 0 || $t40 + 4 > $__astroPHP_N) __oob($t40);
$t41 = ($l4 < (unpack('V', $__astroPHP_M, $t40)[1]));
if ($t41) { break 1; }
C1028::f1028($l0, $l3);
break 2;
} while (false);
$t42 = $l0 + 16; if ($t42 < 0 || $t42 + 4 > $__astroPHP_N) __oob($t42);
$t43 = $l3; $t44 = ((unpack('V', $__astroPHP_M, $t42)[1]) + $l4) & 0xFFFFFFFF; if ($t43 < 0 || $t43 + 4 > $__astroPHP_N) __oob($t43);
$__astroPHP_M[$t43] = chr($t44 & 255); $__astroPHP_M[$t43 + 1] = chr(($t44 >> 8) & 255); $__astroPHP_M[$t43 + 2] = chr(($t44 >> 16) & 255); $__astroPHP_M[$t43 + 3] = chr(($t44 >> 24) & 255);
} while (false);
C1094::f1094($l0, $l3);
do {
$t45 = $l3 + 4; if ($t45 < 0 || $t45 + 4 > $__astroPHP_N) __oob($t45);
$l4 = unpack('V', $__astroPHP_M, $t45)[1];
$t46 = ($l4 === 0);
if ($t46) { break 1; }
do {
$t47 = $l0 + 8; if ($t47 < 0 || $t47 + 4 > $__astroPHP_N) __oob($t47);
$l4 = ($l4 - (unpack('V', $__astroPHP_M, $t47)[1])) & 0xFFFFFFFF;
$t48 = $l0 + 12; if ($t48 < 0 || $t48 + 4 > $__astroPHP_N) __oob($t48);
$t49 = ($l4 < (unpack('V', $__astroPHP_M, $t48)[1]));
if ($t49) { break 1; }
C1028::f1028($l0, ($l3 + 4) & 0xFFFFFFFF);
break 2;
} while (false);
$t50 = $l0 + 16; if ($t50 < 0 || $t50 + 4 > $__astroPHP_N) __oob($t50);
$t51 = $l3 + 4; $t52 = ((unpack('V', $__astroPHP_M, $t50)[1]) + $l4) & 0xFFFFFFFF; if ($t51 < 0 || $t51 + 4 > $__astroPHP_N) __oob($t51);
$__astroPHP_M[$t51] = chr($t52 & 255); $__astroPHP_M[$t51 + 1] = chr(($t52 >> 8) & 255); $__astroPHP_M[$t51 + 2] = chr(($t52 >> 16) & 255); $__astroPHP_M[$t51 + 3] = chr(($t52 >> 24) & 255);
} while (false);
$t53 = $l1 + 20; if ($t53 < 0 || $t53 + 4 > $__astroPHP_N) __oob($t53);
C1504::f1504(($l2 + 8) & 0xFFFFFFFF, ((unpack('V', $__astroPHP_M, $t53)[1]) + 8) & 0xFFFFFFFF);
$t54 = $l1 + 12; if ($t54 < 0 || $t54 + 4 > $__astroPHP_N) __oob($t54);
$t55 = $l2 + 8; if ($t55 < 0 || $t55 + 8 > $__astroPHP_N) __oob($t55);
$t56 = (unpack('V', $__astroPHP_M, $t54)[1]); $t57 = unpack('P', $__astroPHP_M, $t55)[1]; if ($t56 < 0 || $t56 + 8 > $__astroPHP_N) __oob($t56);
__st64($__astroPHP_M, $t56, $t57);
break 2;
} while (false);
C1082::f1082($l0, ($l1 + 8) & 0xFFFFFFFF);
$t58 = $l1 + 20; if ($t58 < 0 || $t58 + 4 > $__astroPHP_N) __oob($t58);
$l3 = unpack('V', $__astroPHP_M, $t58)[1];
do {
do {
do {
do {
$t59 = $l1 + 16; if ($t59 < 0 || $t59 + 1 > $__astroPHP_N) __oob($t59);
$t60 = ord($__astroPHP_M[$t59]);
if ($t60 === 0) { break 1; } elseif ($t60 === 1) { break 2; } elseif ($t60 === 2) { break 3; } elseif ($t60 === 3) { break 4; } else { break 1; }
} while (false);
do {
$t61 = $l3; if ($t61 < 0 || $t61 + 4 > $__astroPHP_N) __oob($t61);
$l4 = unpack('V', $__astroPHP_M, $t61)[1];
$t62 = ($l4 === 0);
if ($t62) { break 1; }
do {
$t63 = $l0 + 8; if ($t63 < 0 || $t63 + 4 > $__astroPHP_N) __oob($t63);
$l4 = ($l4 - (unpack('V', $__astroPHP_M, $t63)[1])) & 0xFFFFFFFF;
$t64 = $l0 + 12; if ($t64 < 0 || $t64 + 4 > $__astroPHP_N) __oob($t64);
$t65 = ($l4 < (unpack('V', $__astroPHP_M, $t64)[1]));
if ($t65) { break 1; }
C1028::f1028($l0, $l3);
break 2;
} while (false);
$t66 = $l0 + 16; if ($t66 < 0 || $t66 + 4 > $__astroPHP_N) __oob($t66);
$t67 = $l3; $t68 = ((unpack('V', $__astroPHP_M, $t66)[1]) + $l4) & 0xFFFFFFFF; if ($t67 < 0 || $t67 + 4 > $__astroPHP_N) __oob($t67);
$__astroPHP_M[$t67] = chr($t68 & 255); $__astroPHP_M[$t67 + 1] = chr(($t68 >> 8) & 255); $__astroPHP_M[$t67 + 2] = chr(($t68 >> 16) & 255); $__astroPHP_M[$t67 + 3] = chr(($t68 >> 24) & 255);
} while (false);
$t69 = $l3 + 4; if ($t69 < 0 || $t69 + 4 > $__astroPHP_N) __oob($t69);
$l4 = unpack('V', $__astroPHP_M, $t69)[1];
$t70 = ($l4 === 0);
if ($t70) { break 4; }
do {
$t71 = $l0 + 8; if ($t71 < 0 || $t71 + 4 > $__astroPHP_N) __oob($t71);
$l4 = ($l4 - (unpack('V', $__astroPHP_M, $t71)[1])) & 0xFFFFFFFF;
$t72 = $l0 + 12; if ($t72 < 0 || $t72 + 4 > $__astroPHP_N) __oob($t72);
$t73 = ($l4 < (unpack('V', $__astroPHP_M, $t72)[1]));
if ($t73) { break 1; }
C1028::f1028($l0, ($l3 + 4) & 0xFFFFFFFF);
break 5;
} while (false);
$t74 = $l0 + 16; if ($t74 < 0 || $t74 + 4 > $__astroPHP_N) __oob($t74);
$t75 = $l3 + 4; $t76 = ((unpack('V', $__astroPHP_M, $t74)[1]) + $l4) & 0xFFFFFFFF; if ($t75 < 0 || $t75 + 4 > $__astroPHP_N) __oob($t75);
$__astroPHP_M[$t75] = chr($t76 & 255); $__astroPHP_M[$t75 + 1] = chr(($t76 >> 8) & 255); $__astroPHP_M[$t75 + 2] = chr(($t76 >> 16) & 255); $__astroPHP_M[$t75 + 3] = chr(($t76 >> 24) & 255);
break 4;
} while (false);
C1084::f1084($l0, $l3);
break 3;
} while (false);
do {
$t77 = $l3; if ($t77 < 0 || $t77 + 4 > $__astroPHP_N) __oob($t77);
$l4 = unpack('V', $__astroPHP_M, $t77)[1];
$t78 = ($l4 === 0);
if ($t78) { break 1; }
do {
$t79 = $l0 + 8; if ($t79 < 0 || $t79 + 4 > $__astroPHP_N) __oob($t79);
$l4 = ($l4 - (unpack('V', $__astroPHP_M, $t79)[1])) & 0xFFFFFFFF;
$t80 = $l0 + 12; if ($t80 < 0 || $t80 + 4 > $__astroPHP_N) __oob($t80);
$t81 = ($l4 < (unpack('V', $__astroPHP_M, $t80)[1]));
if ($t81) { break 1; }
C1028::f1028($l0, $l3);
break 2;
} while (false);
$t82 = $l0 + 16; if ($t82 < 0 || $t82 + 4 > $__astroPHP_N) __oob($t82);
$t83 = $l3; $t84 = ((unpack('V', $__astroPHP_M, $t82)[1]) + $l4) & 0xFFFFFFFF; if ($t83 < 0 || $t83 + 4 > $__astroPHP_N) __oob($t83);
$__astroPHP_M[$t83] = chr($t84 & 255); $__astroPHP_M[$t83 + 1] = chr(($t84 >> 8) & 255); $__astroPHP_M[$t83 + 2] = chr(($t84 >> 16) & 255); $__astroPHP_M[$t83 + 3] = chr(($t84 >> 24) & 255);
} while (false);
C1083::f1083($l0, $l3);
$t85 = $l3 + 4; if ($t85 < 0 || $t85 + 4 > $__astroPHP_N) __oob($t85);
$l4 = unpack('V', $__astroPHP_M, $t85)[1];
$t86 = ($l4 === 0);
if ($t86) { break 2; }
do {
$t87 = $l0 + 8; if ($t87 < 0 || $t87 + 4 > $__astroPHP_N) __oob($t87);
$l4 = ($l4 - (unpack('V', $__astroPHP_M, $t87)[1])) & 0xFFFFFFFF;
$t88 = $l0 + 12; if ($t88 < 0 || $t88 + 4 > $__astroPHP_N) __oob($t88);
$t89 = ($l4 < (unpack('V', $__astroPHP_M, $t88)[1]));
if ($t89) { break 1; }
C1028::f1028($l0, ($l3 + 4) & 0xFFFFFFFF);
break 3;
} while (false);
$t90 = $l0 + 16; if ($t90 < 0 || $t90 + 4 > $__astroPHP_N) __oob($t90);
$t91 = $l3 + 4; $t92 = ((unpack('V', $__astroPHP_M, $t90)[1]) + $l4) & 0xFFFFFFFF; if ($t91 < 0 || $t91 + 4 > $__astroPHP_N) __oob($t91);
$__astroPHP_M[$t91] = chr($t92 & 255); $__astroPHP_M[$t91 + 1] = chr(($t92 >> 8) & 255); $__astroPHP_M[$t91 + 2] = chr(($t92 >> 16) & 255); $__astroPHP_M[$t91 + 3] = chr(($t92 >> 24) & 255);
break 2;
} while (false);
do {
$t93 = $l3; if ($t93 < 0 || $t93 + 4 > $__astroPHP_N) __oob($t93);
$l4 = unpack('V', $__astroPHP_M, $t93)[1];
$t94 = ($l4 === 0);
if ($t94) { break 1; }
do {
$t95 = $l0 + 8; if ($t95 < 0 || $t95 + 4 > $__astroPHP_N) __oob($t95);
$l4 = ($l4 - (unpack('V', $__astroPHP_M, $t95)[1])) & 0xFFFFFFFF;
$t96 = $l0 + 12; if ($t96 < 0 || $t96 + 4 > $__astroPHP_N) __oob($t96);
$t97 = ($l4 < (unpack('V', $__astroPHP_M, $t96)[1]));
if ($t97) { break 1; }
C1028::f1028($l0, $l3);
break 2;
} while (false);
$t98 = $l0 + 16; if ($t98 < 0 || $t98 + 4 > $__astroPHP_N) __oob($t98);
$t99 = $l3; $t100 = ((unpack('V', $__astroPHP_M, $t98)[1]) + $l4) & 0xFFFFFFFF; if ($t99 < 0 || $t99 + 4 > $__astroPHP_N) __oob($t99);
$__astroPHP_M[$t99] = chr($t100 & 255); $__astroPHP_M[$t99 + 1] = chr(($t100 >> 8) & 255); $__astroPHP_M[$t99 + 2] = chr(($t100 >> 16) & 255); $__astroPHP_M[$t99 + 3] = chr(($t100 >> 24) & 255);
} while (false);
C1094::f1094($l0, $l3);
$t101 = $l3 + 4; if ($t101 < 0 || $t101 + 4 > $__astroPHP_N) __oob($t101);
$l4 = unpack('V', $__astroPHP_M, $t101)[1];
$t102 = ($l4 === 0);
if ($t102) { break 1; }
do {
$t103 = $l0 + 8; if ($t103 < 0 || $t103 + 4 > $__astroPHP_N) __oob($t103);
$l4 = ($l4 - (unpack('V', $__astroPHP_M, $t103)[1])) & 0xFFFFFFFF;
$t104 = $l0 + 12; if ($t104 < 0 || $t104 + 4 > $__astroPHP_N) __oob($t104);
$t105 = ($l4 < (unpack('V', $__astroPHP_M, $t104)[1]));
if ($t105) { break 1; }
C1028::f1028($l0, ($l3 + 4) & 0xFFFFFFFF);
break 2;
} while (false);
$t106 = $l0 + 16; if ($t106 < 0 || $t106 + 4 > $__astroPHP_N) __oob($t106);
$t107 = $l3 + 4; $t108 = ((unpack('V', $__astroPHP_M, $t106)[1]) + $l4) & 0xFFFFFFFF; if ($t107 < 0 || $t107 + 4 > $__astroPHP_N) __oob($t107);
$__astroPHP_M[$t107] = chr($t108 & 255); $__astroPHP_M[$t107 + 1] = chr(($t108 >> 8) & 255); $__astroPHP_M[$t107 + 2] = chr(($t108 >> 16) & 255); $__astroPHP_M[$t107 + 3] = chr(($t108 >> 24) & 255);
} while (false);
do {
$t109 = $l1 + 4; if ($t109 < 0 || $t109 + 4 > $__astroPHP_N) __oob($t109);
$l3 = unpack('V', $__astroPHP_M, $t109)[1];
$t110 = ($l3 === 0);
if ($t110) { break 1; }
do {
$t111 = $l0 + 8; if ($t111 < 0 || $t111 + 4 > $__astroPHP_N) __oob($t111);
$l3 = ($l3 - (unpack('V', $__astroPHP_M, $t111)[1])) & 0xFFFFFFFF;
$t112 = $l0 + 12; if ($t112 < 0 || $t112 + 4 > $__astroPHP_N) __oob($t112);
$t113 = ($l3 < (unpack('V', $__astroPHP_M, $t112)[1]));
if ($t113) { break 1; }
C1028::f1028($l0, ($l1 + 4) & 0xFFFFFFFF);
break 2;
} while (false);
$t114 = $l0 + 16; if ($t114 < 0 || $t114 + 4 > $__astroPHP_N) __oob($t114);
$t115 = $l1 + 4; $t116 = ((unpack('V', $__astroPHP_M, $t114)[1]) + $l3) & 0xFFFFFFFF; if ($t115 < 0 || $t115 + 4 > $__astroPHP_N) __oob($t115);
$__astroPHP_M[$t115] = chr($t116 & 255); $__astroPHP_M[$t115 + 1] = chr(($t116 >> 8) & 255); $__astroPHP_M[$t115 + 2] = chr(($t116 >> 16) & 255); $__astroPHP_M[$t115 + 3] = chr(($t116 >> 24) & 255);
} while (false);
$__astroPHP_G0 = ($l2 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
