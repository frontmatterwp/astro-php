<?php
namespace AstroPHP\Internal\Generated;
final class C206 {
public static function f206($l0) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l1 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l1;
do {
do {
$t0 = $l0 + 296; if ($t0 < 0 || $t0 + 8 > $__astroPHP_N) __oob($t0);
$t1 = (((((unpack('P', $__astroPHP_M, $t0)[1]) & 0xFFFFFFFF)) & 255) !== 39);
if ($t1) { break 1; }
do {
$t2 = $l0 + 298; if ($t2 < 0 || $t2 + 1 > $__astroPHP_N) __oob($t2);
$t3 = ((ord($__astroPHP_M[$t2])) !== 1);
if ($t3) { break 1; }
$t4 = $l0 + 288; if ($t4 < 0 || $t4 + 8 > $__astroPHP_N) __oob($t4);
$l5 = unpack('P', $__astroPHP_M, $t4)[1];
C150::f150($l0, ($l5 & 0xFFFFFFFF), ((__shru64($l5, 32)) & 0xFFFFFFFF));
} while (false);
$t5 = $l0 + 292; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$t6 = $l0 + 548; $t7 = unpack('V', $__astroPHP_M, $t5)[1]; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$__astroPHP_M[$t6] = chr($t7 & 255); $__astroPHP_M[$t6 + 1] = chr(($t7 >> 8) & 255); $__astroPHP_M[$t6 + 2] = chr(($t7 >> 16) & 255); $__astroPHP_M[$t6 + 3] = chr(($t7 >> 24) & 255);
C151::f151($l1, $l0);
$t8 = $l1; if ($t8 < 0 || $t8 + 8 > $__astroPHP_N) __oob($t8);
$l6 = unpack('P', $__astroPHP_M, $t8)[1];
$t9 = $l1 + 8; if ($t9 < 0 || $t9 + 8 > $__astroPHP_N) __oob($t9);
$l5 = unpack('P', $__astroPHP_M, $t9)[1];
$t10 = $l0 + 296; $t11 = $l5; if ($t10 < 0 || $t10 + 8 > $__astroPHP_N) __oob($t10);
__st64($__astroPHP_M, $t10, $t11);
$t12 = $l0 + 288; $t13 = $l6; if ($t12 < 0 || $t12 + 8 > $__astroPHP_N) __oob($t12);
__st64($__astroPHP_M, $t12, $t13);
do {
$t14 = (($l5 & 256) === 0);
if ($t14) { break 1; }
$l2 = 1;
break 3;
} while (false);
$l2 = 1;
$t15 = (((($l5 & 0xFFFFFFFF)) & 255) + 4294967189) & 0xFFFFFFFF;
if ($t15 === 0) { break 1; } elseif ($t15 === 1) { break 2; } elseif ($t15 === 2) { break 2; } elseif ($t15 === 3) { break 1; } else { break 2; }
} while (false);
do {
$t16 = $l0 + 296; if ($t16 < 0 || $t16 + 8 > $__astroPHP_N) __oob($t16);
$l2 = ((unpack('P', $__astroPHP_M, $t16)[1]) & 0xFFFFFFFF);
$t17 = (((($l2 + 4294967291) & 0xFFFFFFFF) & 255) > 86);
if ($t17) { break 1; }
$t18 = $l0 + 298; if ($t18 < 0 || $t18 + 1 > $__astroPHP_N) __oob($t18);
$t19 = (((ord($__astroPHP_M[$t18])) & 1) === 0);
if ($t19) { break 1; }
$t20 = $l0 + 288; if ($t20 < 0 || $t20 + 8 > $__astroPHP_N) __oob($t20);
$l5 = unpack('P', $__astroPHP_M, $t20)[1];
C150::f150($l0, ($l5 & 0xFFFFFFFF), ((__shru64($l5, 32)) & 0xFFFFFFFF));
} while (false);
$t21 = $l0 + 292; if ($t21 < 0 || $t21 + 4 > $__astroPHP_N) __oob($t21);
$t22 = $l0 + 548; $t23 = unpack('V', $__astroPHP_M, $t21)[1]; if ($t22 < 0 || $t22 + 4 > $__astroPHP_N) __oob($t22);
$__astroPHP_M[$t22] = chr($t23 & 255); $__astroPHP_M[$t22 + 1] = chr(($t23 >> 8) & 255); $__astroPHP_M[$t22 + 2] = chr(($t23 >> 16) & 255); $__astroPHP_M[$t22 + 3] = chr(($t23 >> 24) & 255);
C151::f151($l1, $l0);
$t24 = $l1; if ($t24 < 0 || $t24 + 8 > $__astroPHP_N) __oob($t24);
$l5 = unpack('P', $__astroPHP_M, $t24)[1];
$t25 = $l1 + 8; if ($t25 < 0 || $t25 + 8 > $__astroPHP_N) __oob($t25);
$l6 = unpack('P', $__astroPHP_M, $t25)[1];
$t26 = $l0 + 296; $t27 = $l6; if ($t26 < 0 || $t26 + 8 > $__astroPHP_N) __oob($t26);
__st64($__astroPHP_M, $t26, $t27);
$t28 = $l0 + 288; $t29 = $l5; if ($t28 < 0 || $t28 + 8 > $__astroPHP_N) __oob($t28);
__st64($__astroPHP_M, $t28, $t29);
$l3 = ($l6 & 0xFFFFFFFF);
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
do {
$t30 = (($l2 & 255) + 4294967189) & 0xFFFFFFFF;
if ($t30 === 0) { break 2; } elseif ($t30 === 1) { break 1; } elseif ($t30 === 2) { break 1; } elseif ($t30 === 3) { break 3; } else { break 1; }
} while (false);
C1867::f1867(1078912, 40, 1080356);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t31 = (((($l3 + 4294967292) & 0xFFFFFFFF) & 255) > 87);
if ($t31) { break 1; }
$t32 = C212::f212($l3);
$t33 = ($t32 === 0);
if ($t33) { break 4; }
} while (false);
$l2 = 1;
$l4 = $l3 & 255;
$t34 = ($l4 + 4294967291) & 0xFFFFFFFF;
if ($t34 === 0) { break 3; } elseif ($t34 === 1) { break 14; } elseif ($t34 === 2) { break 14; } elseif ($t34 === 3) { break 14; } elseif ($t34 === 4) { break 14; } elseif ($t34 === 5) { break 3; } else { break 2; }
} while (false);
$l2 = 2;
$t35 = (($l3 & 255) + 4294967194) & 0xFFFFFFFF;
if ($t35 === 0) { break 4; } elseif ($t35 === 1) { break 3; } elseif ($t35 === 2) { break 3; } elseif ($t35 === 3) { break 3; } elseif ($t35 === 4) { break 3; } elseif ($t35 === 5) { break 3; } elseif ($t35 === 6) { break 13; } elseif ($t35 === 7) { break 13; } elseif ($t35 === 8) { break 3; } elseif ($t35 === 9) { break 3; } elseif ($t35 === 10) { break 3; } elseif ($t35 === 11) { break 3; } elseif ($t35 === 12) { break 3; } elseif ($t35 === 13) { break 3; } elseif ($t35 === 14) { break 3; } elseif ($t35 === 15) { break 3; } elseif ($t35 === 16) { break 3; } elseif ($t35 === 17) { break 3; } elseif ($t35 === 18) { break 3; } elseif ($t35 === 19) { break 3; } elseif ($t35 === 20) { break 3; } elseif ($t35 === 21) { break 3; } elseif ($t35 === 22) { break 3; } elseif ($t35 === 23) { break 3; } elseif ($t35 === 24) { break 3; } elseif ($t35 === 25) { break 3; } elseif ($t35 === 26) { break 3; } elseif ($t35 === 27) { break 3; } elseif ($t35 === 28) { break 3; } elseif ($t35 === 29) { break 3; } elseif ($t35 === 30) { break 3; } elseif ($t35 === 31) { break 5; } else { break 3; }
} while (false);
$l2 = 1;
$t36 = ($l4 !== 88);
if ($t36) { break 12; }
} while (false);
do {
$t37 = $l0 + 542; if ($t37 < 0 || $t37 + 1 > $__astroPHP_N) __oob($t37);
$t38 = ord($__astroPHP_M[$t37]);
if ($t38) { break 1; }
$l2 = 2;
break 12;
} while (false);
do {
$t39 = (($l3 & 255) !== 10);
if ($t39) { break 1; }
do {
$t40 = $l0 + 298; if ($t40 < 0 || $t40 + 1 > $__astroPHP_N) __oob($t40);
$t41 = ((ord($__astroPHP_M[$t40])) !== 1);
if ($t41) { break 1; }
C150::f150($l0, ($l5 & 0xFFFFFFFF), ((__shru64($l5, 32)) & 0xFFFFFFFF));
} while (false);
$t42 = $l0 + 292; if ($t42 < 0 || $t42 + 4 > $__astroPHP_N) __oob($t42);
$t43 = $l0 + 548; $t44 = unpack('V', $__astroPHP_M, $t42)[1]; if ($t43 < 0 || $t43 + 4 > $__astroPHP_N) __oob($t43);
$__astroPHP_M[$t43] = chr($t44 & 255); $__astroPHP_M[$t43 + 1] = chr(($t44 >> 8) & 255); $__astroPHP_M[$t43 + 2] = chr(($t44 >> 16) & 255); $__astroPHP_M[$t43 + 3] = chr(($t44 >> 24) & 255);
C151::f151($l1, $l0);
$t45 = $l1; if ($t45 < 0 || $t45 + 8 > $__astroPHP_N) __oob($t45);
$l5 = unpack('P', $__astroPHP_M, $t45)[1];
$t46 = $l1 + 8; if ($t46 < 0 || $t46 + 8 > $__astroPHP_N) __oob($t46);
$t47 = $l0 + 296; $t48 = unpack('P', $__astroPHP_M, $t46)[1]; if ($t47 < 0 || $t47 + 8 > $__astroPHP_N) __oob($t47);
__st64($__astroPHP_M, $t47, $t48);
$t49 = $l0 + 288; $t50 = $l5; if ($t49 < 0 || $t49 + 8 > $__astroPHP_N) __oob($t49);
__st64($__astroPHP_M, $t49, $t50);
} while (false);
do {
$t51 = $l0 + 296; if ($t51 < 0 || $t51 + 8 > $__astroPHP_N) __oob($t51);
$t52 = (((((((unpack('P', $__astroPHP_M, $t51)[1]) & 0xFFFFFFFF)) + 4294967291) & 0xFFFFFFFF) & 255) > 86);
if ($t52) { break 1; }
$t53 = $l0 + 298; if ($t53 < 0 || $t53 + 1 > $__astroPHP_N) __oob($t53);
$t54 = (((ord($__astroPHP_M[$t53])) & 1) === 0);
if ($t54) { break 1; }
$t55 = $l0 + 288; if ($t55 < 0 || $t55 + 8 > $__astroPHP_N) __oob($t55);
$l5 = unpack('P', $__astroPHP_M, $t55)[1];
C150::f150($l0, ($l5 & 0xFFFFFFFF), ((__shru64($l5, 32)) & 0xFFFFFFFF));
} while (false);
$t56 = $l0 + 292; if ($t56 < 0 || $t56 + 4 > $__astroPHP_N) __oob($t56);
$t57 = $l0 + 548; $t58 = unpack('V', $__astroPHP_M, $t56)[1]; if ($t57 < 0 || $t57 + 4 > $__astroPHP_N) __oob($t57);
$__astroPHP_M[$t57] = chr($t58 & 255); $__astroPHP_M[$t57 + 1] = chr(($t58 >> 8) & 255); $__astroPHP_M[$t57 + 2] = chr(($t58 >> 16) & 255); $__astroPHP_M[$t57 + 3] = chr(($t58 >> 24) & 255);
C151::f151($l1, $l0);
$t59 = $l1; if ($t59 < 0 || $t59 + 8 > $__astroPHP_N) __oob($t59);
$l5 = unpack('P', $__astroPHP_M, $t59)[1];
$t60 = $l1 + 8; if ($t60 < 0 || $t60 + 8 > $__astroPHP_N) __oob($t60);
$l6 = unpack('P', $__astroPHP_M, $t60)[1];
$t61 = $l0 + 296; $t62 = $l6; if ($t61 < 0 || $t61 + 8 > $__astroPHP_N) __oob($t61);
__st64($__astroPHP_M, $t61, $t62);
$t63 = $l0 + 288; $t64 = $l5; if ($t63 < 0 || $t63 + 8 > $__astroPHP_N) __oob($t63);
__st64($__astroPHP_M, $t63, $t64);
$l2 = 1;
do {
$l4 = ($l6 & 0xFFFFFFFF);
$l3 = $l4 & 255;
$t65 = ($l3 + 4294967196) & 0xFFFFFFFF;
if ($t65 === 0) { break 9; } elseif ($t65 === 1) { break 12; } elseif ($t65 === 2) { break 12; } elseif ($t65 === 3) { break 9; } else { break 1; }
} while (false);
do {
$t66 = ($l3 === 19);
if ($t66) { break 1; }
$l2 = 1;
break 12;
} while (false);
do {
$t67 = (((($l4 + 4294967291) & 0xFFFFFFFF) & 255) > 86);
if ($t67) { break 1; }
$t68 = $l0 + 298; if ($t68 < 0 || $t68 + 1 > $__astroPHP_N) __oob($t68);
$t69 = (((ord($__astroPHP_M[$t68])) & 1) === 0);
if ($t69) { break 1; }
C150::f150($l0, ($l5 & 0xFFFFFFFF), ((__shru64($l5, 32)) & 0xFFFFFFFF));
} while (false);
$t70 = $l0 + 292; if ($t70 < 0 || $t70 + 4 > $__astroPHP_N) __oob($t70);
$t71 = $l0 + 548; $t72 = unpack('V', $__astroPHP_M, $t70)[1]; if ($t71 < 0 || $t71 + 4 > $__astroPHP_N) __oob($t71);
$__astroPHP_M[$t71] = chr($t72 & 255); $__astroPHP_M[$t71 + 1] = chr(($t72 >> 8) & 255); $__astroPHP_M[$t71 + 2] = chr(($t72 >> 16) & 255); $__astroPHP_M[$t71 + 3] = chr(($t72 >> 24) & 255);
C151::f151($l1, $l0);
$t73 = $l1; if ($t73 < 0 || $t73 + 8 > $__astroPHP_N) __oob($t73);
$l5 = unpack('P', $__astroPHP_M, $t73)[1];
$t74 = $l1 + 8; if ($t74 < 0 || $t74 + 8 > $__astroPHP_N) __oob($t74);
$l6 = unpack('P', $__astroPHP_M, $t74)[1];
$t75 = $l0 + 296; $t76 = $l6; if ($t75 < 0 || $t75 + 8 > $__astroPHP_N) __oob($t75);
__st64($__astroPHP_M, $t75, $t76);
$t77 = $l0 + 288; $t78 = $l5; if ($t77 < 0 || $t77 + 8 > $__astroPHP_N) __oob($t77);
__st64($__astroPHP_M, $t77, $t78);
$l2 = 1;
do {
do {
$l0 = ($l6 & 0xFFFFFFFF);
$l3 = $l0 & 255;
$t79 = ($l3 + 4294967166) & 0xFFFFFFFF;
if ($t79 === 0) { break 13; } elseif ($t79 === 1) { break 2; } elseif ($t79 === 2) { break 2; } elseif ($t79 === 3) { break 2; } elseif ($t79 === 4) { break 2; } elseif ($t79 === 5) { break 2; } elseif ($t79 === 6) { break 2; } elseif ($t79 === 7) { break 2; } elseif ($t79 === 8) { break 2; } elseif ($t79 === 9) { break 2; } elseif ($t79 === 10) { break 2; } elseif ($t79 === 11) { break 13; } else { break 1; }
} while (false);
$l2 = 1;
$t80 = ($l3 === 103);
if ($t80) { break 12; }
} while (false);
$l2 = 0;
do {
$t81 = (((($l0 + 4294967292) & 0xFFFFFFFF) & 255) > 87);
if ($t81) { break 1; }
$t82 = C212::f212($l0);
$l2 = $t82 ^ 1;
} while (false);
$l0 = $l0 & 255;
$l2 = (($l0 === 5)) ? 2 : ((($l0 === 88)) ? 2 : (($l2) ? 2 : 0));
break 11;
} while (false);
do {
$t83 = (((($l3 + 4294967291) & 0xFFFFFFFF) & 255) > 86);
if ($t83) { break 1; }
$t84 = $l0 + 298; if ($t84 < 0 || $t84 + 1 > $__astroPHP_N) __oob($t84);
$t85 = (((ord($__astroPHP_M[$t84])) & 1) === 0);
if ($t85) { break 1; }
C150::f150($l0, ($l5 & 0xFFFFFFFF), ((__shru64($l5, 32)) & 0xFFFFFFFF));
} while (false);
$t86 = $l0 + 292; if ($t86 < 0 || $t86 + 4 > $__astroPHP_N) __oob($t86);
$t87 = $l0 + 548; $t88 = unpack('V', $__astroPHP_M, $t86)[1]; if ($t87 < 0 || $t87 + 4 > $__astroPHP_N) __oob($t87);
$__astroPHP_M[$t87] = chr($t88 & 255); $__astroPHP_M[$t87 + 1] = chr(($t88 >> 8) & 255); $__astroPHP_M[$t87 + 2] = chr(($t88 >> 16) & 255); $__astroPHP_M[$t87 + 3] = chr(($t88 >> 24) & 255);
C151::f151($l1, $l0);
$t89 = $l1; if ($t89 < 0 || $t89 + 8 > $__astroPHP_N) __oob($t89);
$l5 = unpack('P', $__astroPHP_M, $t89)[1];
$t90 = $l1 + 8; if ($t90 < 0 || $t90 + 8 > $__astroPHP_N) __oob($t90);
$l6 = unpack('P', $__astroPHP_M, $t90)[1];
$t91 = $l0 + 296; $t92 = $l6; if ($t91 < 0 || $t91 + 8 > $__astroPHP_N) __oob($t91);
__st64($__astroPHP_M, $t91, $t92);
$t93 = $l0 + 288; $t94 = $l5; if ($t93 < 0 || $t93 + 8 > $__astroPHP_N) __oob($t93);
__st64($__astroPHP_M, $t93, $t94);
$l2 = ($l6 & 0xFFFFFFFF);
$t95 = C617::f617($l3);
$l4 = $t95;
$t96 = (($l3 & 255) === 39);
if ($t96) { break 9; }
$t97 = $l4;
if ($t97) { break 8; }
break 9;
} while (false);
do {
$t98 = (((($l3 + 4294967291) & 0xFFFFFFFF) & 255) > 86);
if ($t98) { break 1; }
$t99 = $l0 + 298; if ($t99 < 0 || $t99 + 1 > $__astroPHP_N) __oob($t99);
$t100 = (((ord($__astroPHP_M[$t99])) & 1) === 0);
if ($t100) { break 1; }
C150::f150($l0, ($l5 & 0xFFFFFFFF), ((__shru64($l5, 32)) & 0xFFFFFFFF));
} while (false);
$t101 = $l0 + 292; if ($t101 < 0 || $t101 + 4 > $__astroPHP_N) __oob($t101);
$t102 = $l0 + 548; $t103 = unpack('V', $__astroPHP_M, $t101)[1]; if ($t102 < 0 || $t102 + 4 > $__astroPHP_N) __oob($t102);
$__astroPHP_M[$t102] = chr($t103 & 255); $__astroPHP_M[$t102 + 1] = chr(($t103 >> 8) & 255); $__astroPHP_M[$t102 + 2] = chr(($t103 >> 16) & 255); $__astroPHP_M[$t102 + 3] = chr(($t103 >> 24) & 255);
C151::f151($l1, $l0);
$t104 = $l1; if ($t104 < 0 || $t104 + 8 > $__astroPHP_N) __oob($t104);
$l5 = unpack('P', $__astroPHP_M, $t104)[1];
$t105 = $l1 + 8; if ($t105 < 0 || $t105 + 8 > $__astroPHP_N) __oob($t105);
$l6 = unpack('P', $__astroPHP_M, $t105)[1];
$t106 = $l0 + 296; $t107 = $l6; if ($t106 < 0 || $t106 + 8 > $__astroPHP_N) __oob($t106);
__st64($__astroPHP_M, $t106, $t107);
$t108 = $l0 + 288; $t109 = $l5; if ($t108 < 0 || $t108 + 8 > $__astroPHP_N) __oob($t108);
__st64($__astroPHP_M, $t108, $t109);
$l2 = ($l6 & 0xFFFFFFFF);
$l0 = $l2 & 255;
$t110 = ((($l0 + 4294967207) & 0xFFFFFFFF) < 3);
if ($t110) { break 3; }
$t111 = ((($l0 + 4294967136) & 0xFFFFFFFF) < 2);
if ($t111) { break 3; }
$t112 = ($l0 !== 4);
if ($t112) { break 2; }
$l2 = 0;
break 9;
} while (false);
do {
$t113 = (((($l3 + 4294967291) & 0xFFFFFFFF) & 255) > 86);
if ($t113) { break 1; }
$t114 = $l0 + 298; if ($t114 < 0 || $t114 + 1 > $__astroPHP_N) __oob($t114);
$t115 = (((ord($__astroPHP_M[$t114])) & 1) === 0);
if ($t115) { break 1; }
C150::f150($l0, ($l5 & 0xFFFFFFFF), ((__shru64($l5, 32)) & 0xFFFFFFFF));
} while (false);
$t116 = $l0 + 292; if ($t116 < 0 || $t116 + 4 > $__astroPHP_N) __oob($t116);
$t117 = $l0 + 548; $t118 = unpack('V', $__astroPHP_M, $t116)[1]; if ($t117 < 0 || $t117 + 4 > $__astroPHP_N) __oob($t117);
$__astroPHP_M[$t117] = chr($t118 & 255); $__astroPHP_M[$t117 + 1] = chr(($t118 >> 8) & 255); $__astroPHP_M[$t117 + 2] = chr(($t118 >> 16) & 255); $__astroPHP_M[$t117 + 3] = chr(($t118 >> 24) & 255);
C151::f151($l1, $l0);
$t119 = $l1; if ($t119 < 0 || $t119 + 8 > $__astroPHP_N) __oob($t119);
$l5 = unpack('P', $__astroPHP_M, $t119)[1];
$t120 = $l1 + 8; if ($t120 < 0 || $t120 + 8 > $__astroPHP_N) __oob($t120);
$l6 = unpack('P', $__astroPHP_M, $t120)[1];
$t121 = $l0 + 296; $t122 = $l6; if ($t121 < 0 || $t121 + 8 > $__astroPHP_N) __oob($t121);
__st64($__astroPHP_M, $t121, $t122);
$t123 = $l0 + 288; $t124 = $l5; if ($t123 < 0 || $t123 + 8 > $__astroPHP_N) __oob($t123);
__st64($__astroPHP_M, $t123, $t124);
$l2 = 1;
$l3 = (($l6 & 0xFFFFFFFF)) & 255;
$t125 = ($l3 + 4294967197) & 0xFFFFFFFF;
if ($t125 === 0) { break 3; } elseif ($t125 === 1) { break 8; } elseif ($t125 === 2) { break 8; } elseif ($t125 === 3) { break 8; } elseif ($t125 === 4) { break 8; } elseif ($t125 === 5) { break 8; } elseif ($t125 === 6) { break 8; } elseif ($t125 === 7) { break 8; } elseif ($t125 === 8) { break 8; } elseif ($t125 === 9) { break 8; } elseif ($t125 === 10) { break 5; } else { break 4; }
} while (false);
$l2 = ((((($l2 + 107) & 0xFFFFFFFF) & 255) < 11)) ? 1 : 2;
break 7;
} while (false);
$l2 = 1;
break 6;
} while (false);
$t126 = $l0 + 552; if ($t126 < 0 || $t126 + 1 > $__astroPHP_N) __oob($t126);
$l2 = ((ord($__astroPHP_M[$t126])) + 1) & 0xFFFFFFFF;
break 5;
} while (false);
$l2 = 1;
$t127 = ($l3 !== 148);
if ($t127) { break 4; }
} while (false);
$l2 = 0;
break 3;
} while (false);
do {
do {
$t128 = (((($l2 + 4294967292) & 0xFFFFFFFF) & 255) > 87);
if ($t128) { break 1; }
$t129 = C212::f212($l2);
$t130 = ($t129 === 0);
if ($t130) { break 2; }
} while (false);
$l4 = $l2 & 255;
$t131 = ($l4 === 88);
if ($t131) { break 1; }
$t132 = ($l4 !== 5);
if ($t132) { break 2; }
} while (false);
$l2 = (int)((($l2 & 255) === 50));
break 2;
} while (false);
do {
do {
$t133 = (((($l3 + 4294967292) & 0xFFFFFFFF) & 255) > 87);
if ($t133) { break 1; }
$t134 = C212::f212($l3);
$t135 = ($t134 === 0);
if ($t135) { break 2; }
} while (false);
$l3 = $l3 & 255;
$t136 = ($l3 === 5);
if ($t136) { break 1; }
$t137 = ($l3 === 31);
if ($t137) { break 1; }
$t138 = ($l3 === 88);
if ($t138) { break 1; }
$l2 = 1;
break 2;
} while (false);
$l3 = 1;
do {
do {
do {
do {
$t139 = (($l2 & 255) + 4294967197) & 0xFFFFFFFF;
if ($t139 === 0) { break 3; } elseif ($t139 === 1) { break 1; } elseif ($t139 === 2) { break 4; } elseif ($t139 === 3) { break 4; } elseif ($t139 === 4) { break 1; } elseif ($t139 === 5) { break 4; } elseif ($t139 === 6) { break 4; } elseif ($t139 === 7) { break 4; } elseif ($t139 === 8) { break 4; } elseif ($t139 === 9) { break 4; } elseif ($t139 === 10) { break 4; } elseif ($t139 === 11) { break 4; } elseif ($t139 === 12) { break 4; } elseif ($t139 === 13) { break 4; } elseif ($t139 === 14) { break 4; } elseif ($t139 === 15) { break 4; } elseif ($t139 === 16) { break 4; } elseif ($t139 === 17) { break 4; } elseif ($t139 === 18) { break 4; } elseif ($t139 === 19) { break 4; } elseif ($t139 === 20) { break 4; } elseif ($t139 === 21) { break 4; } elseif ($t139 === 22) { break 4; } elseif ($t139 === 23) { break 4; } elseif ($t139 === 24) { break 4; } elseif ($t139 === 25) { break 4; } elseif ($t139 === 26) { break 4; } elseif ($t139 === 27) { break 2; } elseif ($t139 === 28) { break 4; } elseif ($t139 === 29) { break 4; } elseif ($t139 === 30) { break 4; } elseif ($t139 === 31) { break 4; } elseif ($t139 === 32) { break 4; } elseif ($t139 === 33) { break 4; } elseif ($t139 === 34) { break 1; } else { break 4; }
} while (false);
$l3 = 2;
break 3;
} while (false);
C484::f484($l0);
$l3 = 1;
$l2 = 0;
$t140 = $l0 + 296; if ($t140 < 0 || $t140 + 1 > $__astroPHP_N) __oob($t140);
$t141 = ((ord($__astroPHP_M[$t140])) + 4294967197) & 0xFFFFFFFF;
if ($t141 === 0) { break 3; } elseif ($t141 === 1) { break 3; } elseif ($t141 === 2) { break 2; } elseif ($t141 === 3) { break 2; } elseif ($t141 === 4) { break 3; } elseif ($t141 === 5) { break 2; } elseif ($t141 === 6) { break 2; } elseif ($t141 === 7) { break 2; } elseif ($t141 === 8) { break 2; } elseif ($t141 === 9) { break 2; } elseif ($t141 === 10) { break 2; } elseif ($t141 === 11) { break 2; } elseif ($t141 === 12) { break 2; } elseif ($t141 === 13) { break 2; } elseif ($t141 === 14) { break 2; } elseif ($t141 === 15) { break 2; } elseif ($t141 === 16) { break 2; } elseif ($t141 === 17) { break 2; } elseif ($t141 === 18) { break 2; } elseif ($t141 === 19) { break 2; } elseif ($t141 === 20) { break 2; } elseif ($t141 === 21) { break 2; } elseif ($t141 === 22) { break 2; } elseif ($t141 === 23) { break 2; } elseif ($t141 === 24) { break 2; } elseif ($t141 === 25) { break 2; } elseif ($t141 === 26) { break 2; } elseif ($t141 === 27) { break 2; } elseif ($t141 === 28) { break 2; } elseif ($t141 === 29) { break 2; } elseif ($t141 === 30) { break 2; } elseif ($t141 === 31) { break 2; } elseif ($t141 === 32) { break 2; } elseif ($t141 === 33) { break 2; } elseif ($t141 === 34) { break 3; } else { break 2; }
} while (false);
$l3 = 0;
} while (false);
$l2 = $l3;
} while (false);
$__astroPHP_G0 = ($l1 + 16) & 0xFFFFFFFF;
return $l2;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
