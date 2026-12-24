<?php
namespace AstroPHP\Internal\Generated;
final class C865 {
public static function f865($l0, $l1, $l2) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l3 = 0;
$l3 = 49151;
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
$t0 = $l2 + 8; if ($t0 < 0 || $t0 + 1 > $__astroPHP_N) __oob($t0);
$t1 = ord($__astroPHP_M[$t0]);
if ($t1 === 0) { break 9; } elseif ($t1 === 1) { break 8; } elseif ($t1 === 2) { break 1; } elseif ($t1 === 3) { break 2; } elseif ($t1 === 4) { break 3; } elseif ($t1 === 5) { break 4; } elseif ($t1 === 6) { break 10; } elseif ($t1 === 7) { break 10; } elseif ($t1 === 8) { break 10; } elseif ($t1 === 9) { break 5; } elseif ($t1 === 10) { break 11; } elseif ($t1 === 11) { break 6; } elseif ($t1 === 12) { break 12; } elseif ($t1 === 13) { break 7; } elseif ($t1 === 14) { break 13; } else { break 9; }
} while (false);
$l3 = 65279;
break 7;
} while (false);
$l3 = 65023;
break 6;
} while (false);
$l3 = 65534;
break 5;
} while (false);
$l3 = 64511;
break 4;
} while (false);
$l3 = 65503;
break 3;
} while (false);
$l3 = 63487;
break 2;
} while (false);
$l3 = 57343;
} while (false);
$t2 = ((($l3 | $l1) & 65535) !== 65535);
if ($t2) { break 6; }
$t3 = C685::f685($l2);
$l2 = $t3;
do {
$t4 = $l0 + 328; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$l1 = unpack('V', $__astroPHP_M, $t4)[1];
$t5 = $l0 + 320; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$t6 = ($l1 !== (unpack('V', $__astroPHP_M, $t5)[1]));
if ($t6) { break 1; }
C201::f201(($l0 + 320) & 0xFFFFFFFF);
} while (false);
$t7 = $l0 + 324; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$t8 = (((unpack('V', $__astroPHP_M, $t7)[1]) + (($l1 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); $t9 = $l2; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$__astroPHP_M[$t8] = chr($t9 & 255); $__astroPHP_M[$t8 + 1] = chr(($t9 >> 8) & 255); $__astroPHP_M[$t8 + 2] = chr(($t9 >> 16) & 255); $__astroPHP_M[$t8 + 3] = chr(($t9 >> 24) & 255);
$t10 = $l0 + 328; $t11 = ($l1 + 1) & 0xFFFFFFFF; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$__astroPHP_M[$t10] = chr($t11 & 255); $__astroPHP_M[$t10 + 1] = chr(($t11 >> 8) & 255); $__astroPHP_M[$t10 + 2] = chr(($t11 >> 16) & 255); $__astroPHP_M[$t10 + 3] = chr(($t11 >> 24) & 255);
return;
} while (false);
do {
$t12 = (($l1 & 64) === 0);
if ($t12) { break 1; }
$t13 = C685::f685($l2);
$l2 = $t13;
do {
$t14 = $l0 + 328; if ($t14 < 0 || $t14 + 4 > $__astroPHP_N) __oob($t14);
$l1 = unpack('V', $__astroPHP_M, $t14)[1];
$t15 = $l0 + 320; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$t16 = ($l1 !== (unpack('V', $__astroPHP_M, $t15)[1]));
if ($t16) { break 1; }
C201::f201(($l0 + 320) & 0xFFFFFFFF);
} while (false);
$t17 = $l0 + 324; if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
$t18 = (((unpack('V', $__astroPHP_M, $t17)[1]) + (($l1 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); $t19 = $l2; if ($t18 < 0 || $t18 + 4 > $__astroPHP_N) __oob($t18);
$__astroPHP_M[$t18] = chr($t19 & 255); $__astroPHP_M[$t18 + 1] = chr(($t19 >> 8) & 255); $__astroPHP_M[$t18 + 2] = chr(($t19 >> 16) & 255); $__astroPHP_M[$t18 + 3] = chr(($t19 >> 24) & 255);
$t20 = $l0 + 328; $t21 = ($l1 + 1) & 0xFFFFFFFF; if ($t20 < 0 || $t20 + 4 > $__astroPHP_N) __oob($t20);
$__astroPHP_M[$t20] = chr($t21 & 255); $__astroPHP_M[$t20 + 1] = chr(($t21 >> 8) & 255); $__astroPHP_M[$t20 + 2] = chr(($t21 >> 16) & 255); $__astroPHP_M[$t20 + 3] = chr(($t21 >> 24) & 255);
return;
} while (false);
do {
$t22 = (($l1 & 128) === 0);
if ($t22) { break 1; }
$t23 = C866::f866($l2, 12);
$l2 = $t23;
do {
$t24 = $l0 + 328; if ($t24 < 0 || $t24 + 4 > $__astroPHP_N) __oob($t24);
$l1 = unpack('V', $__astroPHP_M, $t24)[1];
$t25 = $l0 + 320; if ($t25 < 0 || $t25 + 4 > $__astroPHP_N) __oob($t25);
$t26 = ($l1 !== (unpack('V', $__astroPHP_M, $t25)[1]));
if ($t26) { break 1; }
C201::f201(($l0 + 320) & 0xFFFFFFFF);
} while (false);
$t27 = $l0 + 324; if ($t27 < 0 || $t27 + 4 > $__astroPHP_N) __oob($t27);
$t28 = (((unpack('V', $__astroPHP_M, $t27)[1]) + (($l1 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); $t29 = $l2; if ($t28 < 0 || $t28 + 4 > $__astroPHP_N) __oob($t28);
$__astroPHP_M[$t28] = chr($t29 & 255); $__astroPHP_M[$t28 + 1] = chr(($t29 >> 8) & 255); $__astroPHP_M[$t28 + 2] = chr(($t29 >> 16) & 255); $__astroPHP_M[$t28 + 3] = chr(($t29 >> 24) & 255);
$t30 = $l0 + 328; $t31 = ($l1 + 1) & 0xFFFFFFFF; if ($t30 < 0 || $t30 + 4 > $__astroPHP_N) __oob($t30);
$__astroPHP_M[$t30] = chr($t31 & 255); $__astroPHP_M[$t30 + 1] = chr(($t31 >> 8) & 255); $__astroPHP_M[$t30 + 2] = chr(($t31 >> 16) & 255); $__astroPHP_M[$t30 + 3] = chr(($t31 >> 24) & 255);
return;
} while (false);
$t32 = (($l1 & 16384) === 0);
if ($t32) { break 5; }
$t33 = C866::f866($l2, 1);
$l2 = $t33;
do {
$t34 = $l0 + 328; if ($t34 < 0 || $t34 + 4 > $__astroPHP_N) __oob($t34);
$l1 = unpack('V', $__astroPHP_M, $t34)[1];
$t35 = $l0 + 320; if ($t35 < 0 || $t35 + 4 > $__astroPHP_N) __oob($t35);
$t36 = ($l1 !== (unpack('V', $__astroPHP_M, $t35)[1]));
if ($t36) { break 1; }
C201::f201(($l0 + 320) & 0xFFFFFFFF);
} while (false);
$t37 = $l0 + 324; if ($t37 < 0 || $t37 + 4 > $__astroPHP_N) __oob($t37);
$t38 = (((unpack('V', $__astroPHP_M, $t37)[1]) + (($l1 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); $t39 = $l2; if ($t38 < 0 || $t38 + 4 > $__astroPHP_N) __oob($t38);
$__astroPHP_M[$t38] = chr($t39 & 255); $__astroPHP_M[$t38 + 1] = chr(($t39 >> 8) & 255); $__astroPHP_M[$t38 + 2] = chr(($t39 >> 16) & 255); $__astroPHP_M[$t38 + 3] = chr(($t39 >> 24) & 255);
$t40 = $l0 + 328; $t41 = ($l1 + 1) & 0xFFFFFFFF; if ($t40 < 0 || $t40 + 4 > $__astroPHP_N) __oob($t40);
$__astroPHP_M[$t40] = chr($t41 & 255); $__astroPHP_M[$t40 + 1] = chr(($t41 >> 8) & 255); $__astroPHP_M[$t40 + 2] = chr(($t41 >> 16) & 255); $__astroPHP_M[$t40 + 3] = chr(($t41 >> 24) & 255);
break 5;
} while (false);
do {
$t42 = (($l1 & 14) === 0);
if ($t42) { break 1; }
$t43 = C867::f867($l2);
$l2 = $t43;
do {
$t44 = $l0 + 328; if ($t44 < 0 || $t44 + 4 > $__astroPHP_N) __oob($t44);
$l1 = unpack('V', $__astroPHP_M, $t44)[1];
$t45 = $l0 + 320; if ($t45 < 0 || $t45 + 4 > $__astroPHP_N) __oob($t45);
$t46 = ($l1 !== (unpack('V', $__astroPHP_M, $t45)[1]));
if ($t46) { break 1; }
C201::f201(($l0 + 320) & 0xFFFFFFFF);
} while (false);
$t47 = $l0 + 324; if ($t47 < 0 || $t47 + 4 > $__astroPHP_N) __oob($t47);
$t48 = (((unpack('V', $__astroPHP_M, $t47)[1]) + (($l1 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); $t49 = $l2; if ($t48 < 0 || $t48 + 4 > $__astroPHP_N) __oob($t48);
$__astroPHP_M[$t48] = chr($t49 & 255); $__astroPHP_M[$t48 + 1] = chr(($t49 >> 8) & 255); $__astroPHP_M[$t48 + 2] = chr(($t49 >> 16) & 255); $__astroPHP_M[$t48 + 3] = chr(($t49 >> 24) & 255);
$t50 = $l0 + 328; $t51 = ($l1 + 1) & 0xFFFFFFFF; if ($t50 < 0 || $t50 + 4 > $__astroPHP_N) __oob($t50);
$__astroPHP_M[$t50] = chr($t51 & 255); $__astroPHP_M[$t50 + 1] = chr(($t51 >> 8) & 255); $__astroPHP_M[$t50 + 2] = chr(($t51 >> 16) & 255); $__astroPHP_M[$t50 + 3] = chr(($t51 >> 24) & 255);
return;
} while (false);
do {
$t52 = (($l1 & 128) === 0);
if ($t52) { break 1; }
$t53 = C866::f866($l2, 12);
$l2 = $t53;
do {
$t54 = $l0 + 328; if ($t54 < 0 || $t54 + 4 > $__astroPHP_N) __oob($t54);
$l1 = unpack('V', $__astroPHP_M, $t54)[1];
$t55 = $l0 + 320; if ($t55 < 0 || $t55 + 4 > $__astroPHP_N) __oob($t55);
$t56 = ($l1 !== (unpack('V', $__astroPHP_M, $t55)[1]));
if ($t56) { break 1; }
C201::f201(($l0 + 320) & 0xFFFFFFFF);
} while (false);
$t57 = $l0 + 324; if ($t57 < 0 || $t57 + 4 > $__astroPHP_N) __oob($t57);
$t58 = (((unpack('V', $__astroPHP_M, $t57)[1]) + (($l1 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); $t59 = $l2; if ($t58 < 0 || $t58 + 4 > $__astroPHP_N) __oob($t58);
$__astroPHP_M[$t58] = chr($t59 & 255); $__astroPHP_M[$t58 + 1] = chr(($t59 >> 8) & 255); $__astroPHP_M[$t58 + 2] = chr(($t59 >> 16) & 255); $__astroPHP_M[$t58 + 3] = chr(($t59 >> 24) & 255);
$t60 = $l0 + 328; $t61 = ($l1 + 1) & 0xFFFFFFFF; if ($t60 < 0 || $t60 + 4 > $__astroPHP_N) __oob($t60);
$__astroPHP_M[$t60] = chr($t61 & 255); $__astroPHP_M[$t60 + 1] = chr(($t61 >> 8) & 255); $__astroPHP_M[$t60 + 2] = chr(($t61 >> 16) & 255); $__astroPHP_M[$t60 + 3] = chr(($t61 >> 24) & 255);
return;
} while (false);
do {
$t62 = (($l1 & 16) === 0);
if ($t62) { break 1; }
$t63 = C866::f866($l2, 10);
$l2 = $t63;
do {
$t64 = $l0 + 328; if ($t64 < 0 || $t64 + 4 > $__astroPHP_N) __oob($t64);
$l1 = unpack('V', $__astroPHP_M, $t64)[1];
$t65 = $l0 + 320; if ($t65 < 0 || $t65 + 4 > $__astroPHP_N) __oob($t65);
$t66 = ($l1 !== (unpack('V', $__astroPHP_M, $t65)[1]));
if ($t66) { break 1; }
C201::f201(($l0 + 320) & 0xFFFFFFFF);
} while (false);
$t67 = $l0 + 324; if ($t67 < 0 || $t67 + 4 > $__astroPHP_N) __oob($t67);
$t68 = (((unpack('V', $__astroPHP_M, $t67)[1]) + (($l1 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); $t69 = $l2; if ($t68 < 0 || $t68 + 4 > $__astroPHP_N) __oob($t68);
$__astroPHP_M[$t68] = chr($t69 & 255); $__astroPHP_M[$t68 + 1] = chr(($t69 >> 8) & 255); $__astroPHP_M[$t68 + 2] = chr(($t69 >> 16) & 255); $__astroPHP_M[$t68 + 3] = chr(($t69 >> 24) & 255);
$t70 = $l0 + 328; $t71 = ($l1 + 1) & 0xFFFFFFFF; if ($t70 < 0 || $t70 + 4 > $__astroPHP_N) __oob($t70);
$__astroPHP_M[$t70] = chr($t71 & 255); $__astroPHP_M[$t70 + 1] = chr(($t71 >> 8) & 255); $__astroPHP_M[$t70 + 2] = chr(($t71 >> 16) & 255); $__astroPHP_M[$t70 + 3] = chr(($t71 >> 24) & 255);
return;
} while (false);
do {
$t72 = (($l1 & 16384) === 0);
if ($t72) { break 1; }
$t73 = C866::f866($l2, 1);
$l2 = $t73;
do {
$t74 = $l0 + 328; if ($t74 < 0 || $t74 + 4 > $__astroPHP_N) __oob($t74);
$l1 = unpack('V', $__astroPHP_M, $t74)[1];
$t75 = $l0 + 320; if ($t75 < 0 || $t75 + 4 > $__astroPHP_N) __oob($t75);
$t76 = ($l1 !== (unpack('V', $__astroPHP_M, $t75)[1]));
if ($t76) { break 1; }
C201::f201(($l0 + 320) & 0xFFFFFFFF);
} while (false);
$t77 = $l0 + 324; if ($t77 < 0 || $t77 + 4 > $__astroPHP_N) __oob($t77);
$t78 = (((unpack('V', $__astroPHP_M, $t77)[1]) + (($l1 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); $t79 = $l2; if ($t78 < 0 || $t78 + 4 > $__astroPHP_N) __oob($t78);
$__astroPHP_M[$t78] = chr($t79 & 255); $__astroPHP_M[$t78 + 1] = chr(($t79 >> 8) & 255); $__astroPHP_M[$t78 + 2] = chr(($t79 >> 16) & 255); $__astroPHP_M[$t78 + 3] = chr(($t79 >> 24) & 255);
$t80 = $l0 + 328; $t81 = ($l1 + 1) & 0xFFFFFFFF; if ($t80 < 0 || $t80 + 4 > $__astroPHP_N) __oob($t80);
$__astroPHP_M[$t80] = chr($t81 & 255); $__astroPHP_M[$t80 + 1] = chr(($t81 >> 8) & 255); $__astroPHP_M[$t80 + 2] = chr(($t81 >> 16) & 255); $__astroPHP_M[$t80 + 3] = chr(($t81 >> 24) & 255);
return;
} while (false);
do {
$t82 = (($l1 & 32) === 0);
if ($t82) { break 1; }
$t83 = C866::f866($l2, 9);
$l2 = $t83;
do {
$t84 = $l0 + 328; if ($t84 < 0 || $t84 + 4 > $__astroPHP_N) __oob($t84);
$l1 = unpack('V', $__astroPHP_M, $t84)[1];
$t85 = $l0 + 320; if ($t85 < 0 || $t85 + 4 > $__astroPHP_N) __oob($t85);
$t86 = ($l1 !== (unpack('V', $__astroPHP_M, $t85)[1]));
if ($t86) { break 1; }
C201::f201(($l0 + 320) & 0xFFFFFFFF);
} while (false);
$t87 = $l0 + 324; if ($t87 < 0 || $t87 + 4 > $__astroPHP_N) __oob($t87);
$t88 = (((unpack('V', $__astroPHP_M, $t87)[1]) + (($l1 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); $t89 = $l2; if ($t88 < 0 || $t88 + 4 > $__astroPHP_N) __oob($t88);
$__astroPHP_M[$t88] = chr($t89 & 255); $__astroPHP_M[$t88 + 1] = chr(($t89 >> 8) & 255); $__astroPHP_M[$t88 + 2] = chr(($t89 >> 16) & 255); $__astroPHP_M[$t88 + 3] = chr(($t89 >> 24) & 255);
$t90 = $l0 + 328; $t91 = ($l1 + 1) & 0xFFFFFFFF; if ($t90 < 0 || $t90 + 4 > $__astroPHP_N) __oob($t90);
$__astroPHP_M[$t90] = chr($t91 & 255); $__astroPHP_M[$t90 + 1] = chr(($t91 >> 8) & 255); $__astroPHP_M[$t90 + 2] = chr(($t91 >> 16) & 255); $__astroPHP_M[$t90 + 3] = chr(($t91 >> 24) & 255);
return;
} while (false);
do {
$t92 = (($l1 & 256) === 0);
if ($t92) { break 1; }
$t93 = C866::f866($l2, 2);
$l2 = $t93;
do {
$t94 = $l0 + 328; if ($t94 < 0 || $t94 + 4 > $__astroPHP_N) __oob($t94);
$l1 = unpack('V', $__astroPHP_M, $t94)[1];
$t95 = $l0 + 320; if ($t95 < 0 || $t95 + 4 > $__astroPHP_N) __oob($t95);
$t96 = ($l1 !== (unpack('V', $__astroPHP_M, $t95)[1]));
if ($t96) { break 1; }
C201::f201(($l0 + 320) & 0xFFFFFFFF);
} while (false);
$t97 = $l0 + 324; if ($t97 < 0 || $t97 + 4 > $__astroPHP_N) __oob($t97);
$t98 = (((unpack('V', $__astroPHP_M, $t97)[1]) + (($l1 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); $t99 = $l2; if ($t98 < 0 || $t98 + 4 > $__astroPHP_N) __oob($t98);
$__astroPHP_M[$t98] = chr($t99 & 255); $__astroPHP_M[$t98 + 1] = chr(($t99 >> 8) & 255); $__astroPHP_M[$t98 + 2] = chr(($t99 >> 16) & 255); $__astroPHP_M[$t98 + 3] = chr(($t99 >> 24) & 255);
$t100 = $l0 + 328; $t101 = ($l1 + 1) & 0xFFFFFFFF; if ($t100 < 0 || $t100 + 4 > $__astroPHP_N) __oob($t100);
$__astroPHP_M[$t100] = chr($t101 & 255); $__astroPHP_M[$t100 + 1] = chr(($t101 >> 8) & 255); $__astroPHP_M[$t100 + 2] = chr(($t101 >> 16) & 255); $__astroPHP_M[$t100 + 3] = chr(($t101 >> 24) & 255);
return;
} while (false);
$t102 = (($l1 & 64) === 0);
if ($t102) { break 4; }
$t103 = C866::f866($l2, 0);
$l2 = $t103;
do {
$t104 = $l0 + 328; if ($t104 < 0 || $t104 + 4 > $__astroPHP_N) __oob($t104);
$l1 = unpack('V', $__astroPHP_M, $t104)[1];
$t105 = $l0 + 320; if ($t105 < 0 || $t105 + 4 > $__astroPHP_N) __oob($t105);
$t106 = ($l1 !== (unpack('V', $__astroPHP_M, $t105)[1]));
if ($t106) { break 1; }
C201::f201(($l0 + 320) & 0xFFFFFFFF);
} while (false);
$t107 = $l0 + 324; if ($t107 < 0 || $t107 + 4 > $__astroPHP_N) __oob($t107);
$t108 = (((unpack('V', $__astroPHP_M, $t107)[1]) + (($l1 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); $t109 = $l2; if ($t108 < 0 || $t108 + 4 > $__astroPHP_N) __oob($t108);
$__astroPHP_M[$t108] = chr($t109 & 255); $__astroPHP_M[$t108 + 1] = chr(($t109 >> 8) & 255); $__astroPHP_M[$t108 + 2] = chr(($t109 >> 16) & 255); $__astroPHP_M[$t108 + 3] = chr(($t109 >> 24) & 255);
$t110 = $l0 + 328; $t111 = ($l1 + 1) & 0xFFFFFFFF; if ($t110 < 0 || $t110 + 4 > $__astroPHP_N) __oob($t110);
$__astroPHP_M[$t110] = chr($t111 & 255); $__astroPHP_M[$t110 + 1] = chr(($t111 >> 8) & 255); $__astroPHP_M[$t110 + 2] = chr(($t111 >> 16) & 255); $__astroPHP_M[$t110 + 3] = chr(($t111 >> 24) & 255);
return;
} while (false);
do {
$t112 = (($l1 & 16) === 0);
if ($t112) { break 1; }
$t113 = C685::f685($l2);
$l2 = $t113;
do {
$t114 = $l0 + 328; if ($t114 < 0 || $t114 + 4 > $__astroPHP_N) __oob($t114);
$l1 = unpack('V', $__astroPHP_M, $t114)[1];
$t115 = $l0 + 320; if ($t115 < 0 || $t115 + 4 > $__astroPHP_N) __oob($t115);
$t116 = ($l1 !== (unpack('V', $__astroPHP_M, $t115)[1]));
if ($t116) { break 1; }
C201::f201(($l0 + 320) & 0xFFFFFFFF);
} while (false);
$t117 = $l0 + 324; if ($t117 < 0 || $t117 + 4 > $__astroPHP_N) __oob($t117);
$t118 = (((unpack('V', $__astroPHP_M, $t117)[1]) + (($l1 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); $t119 = $l2; if ($t118 < 0 || $t118 + 4 > $__astroPHP_N) __oob($t118);
$__astroPHP_M[$t118] = chr($t119 & 255); $__astroPHP_M[$t118 + 1] = chr(($t119 >> 8) & 255); $__astroPHP_M[$t118 + 2] = chr(($t119 >> 16) & 255); $__astroPHP_M[$t118 + 3] = chr(($t119 >> 24) & 255);
$t120 = $l0 + 328; $t121 = ($l1 + 1) & 0xFFFFFFFF; if ($t120 < 0 || $t120 + 4 > $__astroPHP_N) __oob($t120);
$__astroPHP_M[$t120] = chr($t121 & 255); $__astroPHP_M[$t120 + 1] = chr(($t121 >> 8) & 255); $__astroPHP_M[$t120 + 2] = chr(($t121 >> 16) & 255); $__astroPHP_M[$t120 + 3] = chr(($t121 >> 24) & 255);
return;
} while (false);
do {
$t122 = (($l1 & 32) === 0);
if ($t122) { break 1; }
$t123 = C866::f866($l2, 9);
$l2 = $t123;
do {
$t124 = $l0 + 328; if ($t124 < 0 || $t124 + 4 > $__astroPHP_N) __oob($t124);
$l1 = unpack('V', $__astroPHP_M, $t124)[1];
$t125 = $l0 + 320; if ($t125 < 0 || $t125 + 4 > $__astroPHP_N) __oob($t125);
$t126 = ($l1 !== (unpack('V', $__astroPHP_M, $t125)[1]));
if ($t126) { break 1; }
C201::f201(($l0 + 320) & 0xFFFFFFFF);
} while (false);
$t127 = $l0 + 324; if ($t127 < 0 || $t127 + 4 > $__astroPHP_N) __oob($t127);
$t128 = (((unpack('V', $__astroPHP_M, $t127)[1]) + (($l1 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); $t129 = $l2; if ($t128 < 0 || $t128 + 4 > $__astroPHP_N) __oob($t128);
$__astroPHP_M[$t128] = chr($t129 & 255); $__astroPHP_M[$t128 + 1] = chr(($t129 >> 8) & 255); $__astroPHP_M[$t128 + 2] = chr(($t129 >> 16) & 255); $__astroPHP_M[$t128 + 3] = chr(($t129 >> 24) & 255);
$t130 = $l0 + 328; $t131 = ($l1 + 1) & 0xFFFFFFFF; if ($t130 < 0 || $t130 + 4 > $__astroPHP_N) __oob($t130);
$__astroPHP_M[$t130] = chr($t131 & 255); $__astroPHP_M[$t130 + 1] = chr(($t131 >> 8) & 255); $__astroPHP_M[$t130 + 2] = chr(($t131 >> 16) & 255); $__astroPHP_M[$t130 + 3] = chr(($t131 >> 24) & 255);
return;
} while (false);
do {
$t132 = (($l1 & 256) === 0);
if ($t132) { break 1; }
$t133 = C866::f866($l2, 2);
$l2 = $t133;
do {
$t134 = $l0 + 328; if ($t134 < 0 || $t134 + 4 > $__astroPHP_N) __oob($t134);
$l1 = unpack('V', $__astroPHP_M, $t134)[1];
$t135 = $l0 + 320; if ($t135 < 0 || $t135 + 4 > $__astroPHP_N) __oob($t135);
$t136 = ($l1 !== (unpack('V', $__astroPHP_M, $t135)[1]));
if ($t136) { break 1; }
C201::f201(($l0 + 320) & 0xFFFFFFFF);
} while (false);
$t137 = $l0 + 324; if ($t137 < 0 || $t137 + 4 > $__astroPHP_N) __oob($t137);
$t138 = (((unpack('V', $__astroPHP_M, $t137)[1]) + (($l1 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); $t139 = $l2; if ($t138 < 0 || $t138 + 4 > $__astroPHP_N) __oob($t138);
$__astroPHP_M[$t138] = chr($t139 & 255); $__astroPHP_M[$t138 + 1] = chr(($t139 >> 8) & 255); $__astroPHP_M[$t138 + 2] = chr(($t139 >> 16) & 255); $__astroPHP_M[$t138 + 3] = chr(($t139 >> 24) & 255);
$t140 = $l0 + 328; $t141 = ($l1 + 1) & 0xFFFFFFFF; if ($t140 < 0 || $t140 + 4 > $__astroPHP_N) __oob($t140);
$__astroPHP_M[$t140] = chr($t141 & 255); $__astroPHP_M[$t140 + 1] = chr(($t141 >> 8) & 255); $__astroPHP_M[$t140 + 2] = chr(($t141 >> 16) & 255); $__astroPHP_M[$t140 + 3] = chr(($t141 >> 24) & 255);
return;
} while (false);
do {
$t142 = (($l1 & 16384) === 0);
if ($t142) { break 1; }
$t143 = C866::f866($l2, 1);
$l2 = $t143;
do {
$t144 = $l0 + 328; if ($t144 < 0 || $t144 + 4 > $__astroPHP_N) __oob($t144);
$l1 = unpack('V', $__astroPHP_M, $t144)[1];
$t145 = $l0 + 320; if ($t145 < 0 || $t145 + 4 > $__astroPHP_N) __oob($t145);
$t146 = ($l1 !== (unpack('V', $__astroPHP_M, $t145)[1]));
if ($t146) { break 1; }
C201::f201(($l0 + 320) & 0xFFFFFFFF);
} while (false);
$t147 = $l0 + 324; if ($t147 < 0 || $t147 + 4 > $__astroPHP_N) __oob($t147);
$t148 = (((unpack('V', $__astroPHP_M, $t147)[1]) + (($l1 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); $t149 = $l2; if ($t148 < 0 || $t148 + 4 > $__astroPHP_N) __oob($t148);
$__astroPHP_M[$t148] = chr($t149 & 255); $__astroPHP_M[$t148 + 1] = chr(($t149 >> 8) & 255); $__astroPHP_M[$t148 + 2] = chr(($t149 >> 16) & 255); $__astroPHP_M[$t148 + 3] = chr(($t149 >> 24) & 255);
$t150 = $l0 + 328; $t151 = ($l1 + 1) & 0xFFFFFFFF; if ($t150 < 0 || $t150 + 4 > $__astroPHP_N) __oob($t150);
$__astroPHP_M[$t150] = chr($t151 & 255); $__astroPHP_M[$t150 + 1] = chr(($t151 >> 8) & 255); $__astroPHP_M[$t150 + 2] = chr(($t151 >> 16) & 255); $__astroPHP_M[$t150 + 3] = chr(($t151 >> 24) & 255);
return;
} while (false);
$t152 = (($l1 & 128) === 0);
if ($t152) { break 3; }
$t153 = C866::f866($l2, 12);
$l2 = $t153;
do {
$t154 = $l0 + 328; if ($t154 < 0 || $t154 + 4 > $__astroPHP_N) __oob($t154);
$l1 = unpack('V', $__astroPHP_M, $t154)[1];
$t155 = $l0 + 320; if ($t155 < 0 || $t155 + 4 > $__astroPHP_N) __oob($t155);
$t156 = ($l1 !== (unpack('V', $__astroPHP_M, $t155)[1]));
if ($t156) { break 1; }
C201::f201(($l0 + 320) & 0xFFFFFFFF);
} while (false);
$t157 = $l0 + 324; if ($t157 < 0 || $t157 + 4 > $__astroPHP_N) __oob($t157);
$t158 = (((unpack('V', $__astroPHP_M, $t157)[1]) + (($l1 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); $t159 = $l2; if ($t158 < 0 || $t158 + 4 > $__astroPHP_N) __oob($t158);
$__astroPHP_M[$t158] = chr($t159 & 255); $__astroPHP_M[$t158 + 1] = chr(($t159 >> 8) & 255); $__astroPHP_M[$t158 + 2] = chr(($t159 >> 16) & 255); $__astroPHP_M[$t158 + 3] = chr(($t159 >> 24) & 255);
$t160 = $l0 + 328; $t161 = ($l1 + 1) & 0xFFFFFFFF; if ($t160 < 0 || $t160 + 4 > $__astroPHP_N) __oob($t160);
$__astroPHP_M[$t160] = chr($t161 & 255); $__astroPHP_M[$t160 + 1] = chr(($t161 >> 8) & 255); $__astroPHP_M[$t160 + 2] = chr(($t161 >> 16) & 255); $__astroPHP_M[$t160 + 3] = chr(($t161 >> 24) & 255);
return;
} while (false);
do {
$t162 = (($l1 & 128) === 0);
if ($t162) { break 1; }
$t163 = C685::f685($l2);
$l2 = $t163;
do {
$t164 = $l0 + 328; if ($t164 < 0 || $t164 + 4 > $__astroPHP_N) __oob($t164);
$l1 = unpack('V', $__astroPHP_M, $t164)[1];
$t165 = $l0 + 320; if ($t165 < 0 || $t165 + 4 > $__astroPHP_N) __oob($t165);
$t166 = ($l1 !== (unpack('V', $__astroPHP_M, $t165)[1]));
if ($t166) { break 1; }
C201::f201(($l0 + 320) & 0xFFFFFFFF);
} while (false);
$t167 = $l0 + 324; if ($t167 < 0 || $t167 + 4 > $__astroPHP_N) __oob($t167);
$t168 = (((unpack('V', $__astroPHP_M, $t167)[1]) + (($l1 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); $t169 = $l2; if ($t168 < 0 || $t168 + 4 > $__astroPHP_N) __oob($t168);
$__astroPHP_M[$t168] = chr($t169 & 255); $__astroPHP_M[$t168 + 1] = chr(($t169 >> 8) & 255); $__astroPHP_M[$t168 + 2] = chr(($t169 >> 16) & 255); $__astroPHP_M[$t168 + 3] = chr(($t169 >> 24) & 255);
$t170 = $l0 + 328; $t171 = ($l1 + 1) & 0xFFFFFFFF; if ($t170 < 0 || $t170 + 4 > $__astroPHP_N) __oob($t170);
$__astroPHP_M[$t170] = chr($t171 & 255); $__astroPHP_M[$t170 + 1] = chr(($t171 >> 8) & 255); $__astroPHP_M[$t170 + 2] = chr(($t171 >> 16) & 255); $__astroPHP_M[$t170 + 3] = chr(($t171 >> 24) & 255);
return;
} while (false);
do {
$t172 = (($l1 & 32) === 0);
if ($t172) { break 1; }
$t173 = C866::f866($l2, 9);
$l2 = $t173;
do {
$t174 = $l0 + 328; if ($t174 < 0 || $t174 + 4 > $__astroPHP_N) __oob($t174);
$l1 = unpack('V', $__astroPHP_M, $t174)[1];
$t175 = $l0 + 320; if ($t175 < 0 || $t175 + 4 > $__astroPHP_N) __oob($t175);
$t176 = ($l1 !== (unpack('V', $__astroPHP_M, $t175)[1]));
if ($t176) { break 1; }
C201::f201(($l0 + 320) & 0xFFFFFFFF);
} while (false);
$t177 = $l0 + 324; if ($t177 < 0 || $t177 + 4 > $__astroPHP_N) __oob($t177);
$t178 = (((unpack('V', $__astroPHP_M, $t177)[1]) + (($l1 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); $t179 = $l2; if ($t178 < 0 || $t178 + 4 > $__astroPHP_N) __oob($t178);
$__astroPHP_M[$t178] = chr($t179 & 255); $__astroPHP_M[$t178 + 1] = chr(($t179 >> 8) & 255); $__astroPHP_M[$t178 + 2] = chr(($t179 >> 16) & 255); $__astroPHP_M[$t178 + 3] = chr(($t179 >> 24) & 255);
$t180 = $l0 + 328; $t181 = ($l1 + 1) & 0xFFFFFFFF; if ($t180 < 0 || $t180 + 4 > $__astroPHP_N) __oob($t180);
$__astroPHP_M[$t180] = chr($t181 & 255); $__astroPHP_M[$t180 + 1] = chr(($t181 >> 8) & 255); $__astroPHP_M[$t180 + 2] = chr(($t181 >> 16) & 255); $__astroPHP_M[$t180 + 3] = chr(($t181 >> 24) & 255);
return;
} while (false);
do {
$t182 = (($l1 & 16384) === 0);
if ($t182) { break 1; }
$t183 = C866::f866($l2, 1);
$l2 = $t183;
do {
$t184 = $l0 + 328; if ($t184 < 0 || $t184 + 4 > $__astroPHP_N) __oob($t184);
$l1 = unpack('V', $__astroPHP_M, $t184)[1];
$t185 = $l0 + 320; if ($t185 < 0 || $t185 + 4 > $__astroPHP_N) __oob($t185);
$t186 = ($l1 !== (unpack('V', $__astroPHP_M, $t185)[1]));
if ($t186) { break 1; }
C201::f201(($l0 + 320) & 0xFFFFFFFF);
} while (false);
$t187 = $l0 + 324; if ($t187 < 0 || $t187 + 4 > $__astroPHP_N) __oob($t187);
$t188 = (((unpack('V', $__astroPHP_M, $t187)[1]) + (($l1 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); $t189 = $l2; if ($t188 < 0 || $t188 + 4 > $__astroPHP_N) __oob($t188);
$__astroPHP_M[$t188] = chr($t189 & 255); $__astroPHP_M[$t188 + 1] = chr(($t189 >> 8) & 255); $__astroPHP_M[$t188 + 2] = chr(($t189 >> 16) & 255); $__astroPHP_M[$t188 + 3] = chr(($t189 >> 24) & 255);
$t190 = $l0 + 328; $t191 = ($l1 + 1) & 0xFFFFFFFF; if ($t190 < 0 || $t190 + 4 > $__astroPHP_N) __oob($t190);
$__astroPHP_M[$t190] = chr($t191 & 255); $__astroPHP_M[$t190 + 1] = chr(($t191 >> 8) & 255); $__astroPHP_M[$t190 + 2] = chr(($t191 >> 16) & 255); $__astroPHP_M[$t190 + 3] = chr(($t191 >> 24) & 255);
return;
} while (false);
$t192 = (($l1 & 256) === 0);
if ($t192) { break 2; }
$t193 = C866::f866($l2, 2);
$l2 = $t193;
do {
$t194 = $l0 + 328; if ($t194 < 0 || $t194 + 4 > $__astroPHP_N) __oob($t194);
$l1 = unpack('V', $__astroPHP_M, $t194)[1];
$t195 = $l0 + 320; if ($t195 < 0 || $t195 + 4 > $__astroPHP_N) __oob($t195);
$t196 = ($l1 !== (unpack('V', $__astroPHP_M, $t195)[1]));
if ($t196) { break 1; }
C201::f201(($l0 + 320) & 0xFFFFFFFF);
} while (false);
$t197 = $l0 + 324; if ($t197 < 0 || $t197 + 4 > $__astroPHP_N) __oob($t197);
$t198 = (((unpack('V', $__astroPHP_M, $t197)[1]) + (($l1 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); $t199 = $l2; if ($t198 < 0 || $t198 + 4 > $__astroPHP_N) __oob($t198);
$__astroPHP_M[$t198] = chr($t199 & 255); $__astroPHP_M[$t198 + 1] = chr(($t199 >> 8) & 255); $__astroPHP_M[$t198 + 2] = chr(($t199 >> 16) & 255); $__astroPHP_M[$t198 + 3] = chr(($t199 >> 24) & 255);
$t200 = $l0 + 328; $t201 = ($l1 + 1) & 0xFFFFFFFF; if ($t200 < 0 || $t200 + 4 > $__astroPHP_N) __oob($t200);
$__astroPHP_M[$t200] = chr($t201 & 255); $__astroPHP_M[$t200 + 1] = chr(($t201 >> 8) & 255); $__astroPHP_M[$t200 + 2] = chr(($t201 >> 16) & 255); $__astroPHP_M[$t200 + 3] = chr(($t201 >> 24) & 255);
return;
} while (false);
do {
$t202 = (__s32((__s16_32($l1 & 65535))) > __s32(4294967295));
if ($t202) { break 1; }
$t203 = C685::f685($l2);
$l2 = $t203;
do {
$t204 = $l0 + 328; if ($t204 < 0 || $t204 + 4 > $__astroPHP_N) __oob($t204);
$l1 = unpack('V', $__astroPHP_M, $t204)[1];
$t205 = $l0 + 320; if ($t205 < 0 || $t205 + 4 > $__astroPHP_N) __oob($t205);
$t206 = ($l1 !== (unpack('V', $__astroPHP_M, $t205)[1]));
if ($t206) { break 1; }
C201::f201(($l0 + 320) & 0xFFFFFFFF);
} while (false);
$t207 = $l0 + 324; if ($t207 < 0 || $t207 + 4 > $__astroPHP_N) __oob($t207);
$t208 = (((unpack('V', $__astroPHP_M, $t207)[1]) + (($l1 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); $t209 = $l2; if ($t208 < 0 || $t208 + 4 > $__astroPHP_N) __oob($t208);
$__astroPHP_M[$t208] = chr($t209 & 255); $__astroPHP_M[$t208 + 1] = chr(($t209 >> 8) & 255); $__astroPHP_M[$t208 + 2] = chr(($t209 >> 16) & 255); $__astroPHP_M[$t208 + 3] = chr(($t209 >> 24) & 255);
$t210 = $l0 + 328; $t211 = ($l1 + 1) & 0xFFFFFFFF; if ($t210 < 0 || $t210 + 4 > $__astroPHP_N) __oob($t210);
$__astroPHP_M[$t210] = chr($t211 & 255); $__astroPHP_M[$t210 + 1] = chr(($t211 >> 8) & 255); $__astroPHP_M[$t210 + 2] = chr(($t211 >> 16) & 255); $__astroPHP_M[$t210 + 3] = chr(($t211 >> 24) & 255);
return;
} while (false);
do {
$t212 = (($l1 & 1) === 0);
if ($t212) { break 1; }
$t213 = C866::f866($l2, 4);
$l2 = $t213;
do {
$t214 = $l0 + 328; if ($t214 < 0 || $t214 + 4 > $__astroPHP_N) __oob($t214);
$l1 = unpack('V', $__astroPHP_M, $t214)[1];
$t215 = $l0 + 320; if ($t215 < 0 || $t215 + 4 > $__astroPHP_N) __oob($t215);
$t216 = ($l1 !== (unpack('V', $__astroPHP_M, $t215)[1]));
if ($t216) { break 1; }
C201::f201(($l0 + 320) & 0xFFFFFFFF);
} while (false);
$t217 = $l0 + 324; if ($t217 < 0 || $t217 + 4 > $__astroPHP_N) __oob($t217);
$t218 = (((unpack('V', $__astroPHP_M, $t217)[1]) + (($l1 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); $t219 = $l2; if ($t218 < 0 || $t218 + 4 > $__astroPHP_N) __oob($t218);
$__astroPHP_M[$t218] = chr($t219 & 255); $__astroPHP_M[$t218 + 1] = chr(($t219 >> 8) & 255); $__astroPHP_M[$t218 + 2] = chr(($t219 >> 16) & 255); $__astroPHP_M[$t218 + 3] = chr(($t219 >> 24) & 255);
$t220 = $l0 + 328; $t221 = ($l1 + 1) & 0xFFFFFFFF; if ($t220 < 0 || $t220 + 4 > $__astroPHP_N) __oob($t220);
$__astroPHP_M[$t220] = chr($t221 & 255); $__astroPHP_M[$t220 + 1] = chr(($t221 >> 8) & 255); $__astroPHP_M[$t220 + 2] = chr(($t221 >> 16) & 255); $__astroPHP_M[$t220 + 3] = chr(($t221 >> 24) & 255);
return;
} while (false);
do {
$t222 = (($l1 & 64) === 0);
if ($t222) { break 1; }
$t223 = C866::f866($l2, 0);
$l2 = $t223;
do {
$t224 = $l0 + 328; if ($t224 < 0 || $t224 + 4 > $__astroPHP_N) __oob($t224);
$l1 = unpack('V', $__astroPHP_M, $t224)[1];
$t225 = $l0 + 320; if ($t225 < 0 || $t225 + 4 > $__astroPHP_N) __oob($t225);
$t226 = ($l1 !== (unpack('V', $__astroPHP_M, $t225)[1]));
if ($t226) { break 1; }
C201::f201(($l0 + 320) & 0xFFFFFFFF);
} while (false);
$t227 = $l0 + 324; if ($t227 < 0 || $t227 + 4 > $__astroPHP_N) __oob($t227);
$t228 = (((unpack('V', $__astroPHP_M, $t227)[1]) + (($l1 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); $t229 = $l2; if ($t228 < 0 || $t228 + 4 > $__astroPHP_N) __oob($t228);
$__astroPHP_M[$t228] = chr($t229 & 255); $__astroPHP_M[$t228 + 1] = chr(($t229 >> 8) & 255); $__astroPHP_M[$t228 + 2] = chr(($t229 >> 16) & 255); $__astroPHP_M[$t228 + 3] = chr(($t229 >> 24) & 255);
$t230 = $l0 + 328; $t231 = ($l1 + 1) & 0xFFFFFFFF; if ($t230 < 0 || $t230 + 4 > $__astroPHP_N) __oob($t230);
$__astroPHP_M[$t230] = chr($t231 & 255); $__astroPHP_M[$t230 + 1] = chr(($t231 >> 8) & 255); $__astroPHP_M[$t230 + 2] = chr(($t231 >> 16) & 255); $__astroPHP_M[$t230 + 3] = chr(($t231 >> 24) & 255);
return;
} while (false);
$t232 = (($l1 & 256) === 0);
if ($t232) { break 1; }
$t233 = C866::f866($l2, 2);
$l2 = $t233;
do {
$t234 = $l0 + 328; if ($t234 < 0 || $t234 + 4 > $__astroPHP_N) __oob($t234);
$l1 = unpack('V', $__astroPHP_M, $t234)[1];
$t235 = $l0 + 320; if ($t235 < 0 || $t235 + 4 > $__astroPHP_N) __oob($t235);
$t236 = ($l1 !== (unpack('V', $__astroPHP_M, $t235)[1]));
if ($t236) { break 1; }
C201::f201(($l0 + 320) & 0xFFFFFFFF);
} while (false);
$t237 = $l0 + 324; if ($t237 < 0 || $t237 + 4 > $__astroPHP_N) __oob($t237);
$t238 = (((unpack('V', $__astroPHP_M, $t237)[1]) + (($l1 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); $t239 = $l2; if ($t238 < 0 || $t238 + 4 > $__astroPHP_N) __oob($t238);
$__astroPHP_M[$t238] = chr($t239 & 255); $__astroPHP_M[$t238 + 1] = chr(($t239 >> 8) & 255); $__astroPHP_M[$t238 + 2] = chr(($t239 >> 16) & 255); $__astroPHP_M[$t238 + 3] = chr(($t239 >> 24) & 255);
$t240 = $l0 + 328; $t241 = ($l1 + 1) & 0xFFFFFFFF; if ($t240 < 0 || $t240 + 4 > $__astroPHP_N) __oob($t240);
$__astroPHP_M[$t240] = chr($t241 & 255); $__astroPHP_M[$t240 + 1] = chr(($t241 >> 8) & 255); $__astroPHP_M[$t240 + 2] = chr(($t241 >> 16) & 255); $__astroPHP_M[$t240 + 3] = chr(($t241 >> 24) & 255);
return;
} while (false);
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
