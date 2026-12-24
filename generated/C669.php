<?php
namespace AstroPHP\Internal\Generated;
final class C669 {
public static function f669($l0, $l1) {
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
$l12 = 0;
$l13 = 0;
$l2 = ($__astroPHP_G0 - 96) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
$t0 = $l1 + 288; if ($t0 < 0 || $t0 + 8 > $__astroPHP_N) __oob($t0);
$l12 = unpack('P', $__astroPHP_M, $t0)[1];
$l3 = 0;
do {
do {
do {
do {
$t1 = $l1 + 296; if ($t1 < 0 || $t1 + 8 > $__astroPHP_N) __oob($t1);
$l13 = unpack('P', $__astroPHP_M, $t1)[1];
$l4 = ($l13 & 0xFFFFFFFF);
$t2 = (($l4 & 255) + 4294967258) & 0xFFFFFFFF;
if ($t2 === 0) { break 2; } elseif ($t2 === 1) { break 3; } elseif ($t2 === 2) { break 3; } elseif ($t2 === 3) { break 3; } elseif ($t2 === 4) { break 3; } elseif ($t2 === 5) { break 3; } elseif ($t2 === 6) { break 3; } elseif ($t2 === 7) { break 3; } elseif ($t2 === 8) { break 3; } elseif ($t2 === 9) { break 3; } elseif ($t2 === 10) { break 3; } elseif ($t2 === 11) { break 3; } elseif ($t2 === 12) { break 3; } elseif ($t2 === 13) { break 3; } elseif ($t2 === 14) { break 1; } else { break 3; }
} while (false);
$t3 = (($l13 & 256) !== 0);
if ($t3) { break 2; }
$l3 = 1;
} while (false);
$l5 = $l3;
do {
$t4 = (((($l4 + 4294967291) & 0xFFFFFFFF) & 255) > 86);
if ($t4) { break 1; }
$t5 = $l1 + 298; if ($t5 < 0 || $t5 + 1 > $__astroPHP_N) __oob($t5);
$t6 = (((ord($__astroPHP_M[$t5])) & 1) === 0);
if ($t6) { break 1; }
C150::f150($l1, ($l12 & 0xFFFFFFFF), ((__shru64($l12, 32)) & 0xFFFFFFFF));
} while (false);
$t7 = $l1 + 292; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$t8 = $l1 + 548; $t9 = unpack('V', $__astroPHP_M, $t7)[1]; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$__astroPHP_M[$t8] = chr($t9 & 255); $__astroPHP_M[$t8 + 1] = chr(($t9 >> 8) & 255); $__astroPHP_M[$t8 + 2] = chr(($t9 >> 16) & 255); $__astroPHP_M[$t8 + 3] = chr(($t9 >> 24) & 255);
C151::f151(($l2 + 48) & 0xFFFFFFFF, $l1);
$t10 = $l2 + 48; if ($t10 < 0 || $t10 + 8 > $__astroPHP_N) __oob($t10);
$l13 = unpack('P', $__astroPHP_M, $t10)[1];
$t11 = $l2 + 56; if ($t11 < 0 || $t11 + 8 > $__astroPHP_N) __oob($t11);
$l12 = unpack('P', $__astroPHP_M, $t11)[1];
$t12 = $l1 + 296; $t13 = $l12; if ($t12 < 0 || $t12 + 8 > $__astroPHP_N) __oob($t12);
__st64($__astroPHP_M, $t12, $t13);
$t14 = $l1 + 288; $t15 = $l13; if ($t14 < 0 || $t14 + 8 > $__astroPHP_N) __oob($t14);
__st64($__astroPHP_M, $t14, $t15);
$l3 = ((__shru64($l13, 32)) & 0xFFFFFFFF);
$l6 = ($l13 & 0xFFFFFFFF);
do {
$t16 = (((($l12 & 0xFFFFFFFF)) & 255) === 109);
if ($t16) { break 1; }
C149::f149($l1, 109);
} while (false);
$t17 = $l1 + 292; if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
$t18 = $l1 + 548; $t19 = unpack('V', $__astroPHP_M, $t17)[1]; if ($t18 < 0 || $t18 + 4 > $__astroPHP_N) __oob($t18);
$__astroPHP_M[$t18] = chr($t19 & 255); $__astroPHP_M[$t18 + 1] = chr(($t19 >> 8) & 255); $__astroPHP_M[$t18 + 2] = chr(($t19 >> 16) & 255); $__astroPHP_M[$t18 + 3] = chr(($t19 >> 24) & 255);
C151::f151(($l2 + 48) & 0xFFFFFFFF, $l1);
$t20 = $l2 + 48; if ($t20 < 0 || $t20 + 8 > $__astroPHP_N) __oob($t20);
$l13 = unpack('P', $__astroPHP_M, $t20)[1];
$t21 = $l2 + 56; if ($t21 < 0 || $t21 + 8 > $__astroPHP_N) __oob($t21);
$t22 = $l1 + 296; $t23 = unpack('P', $__astroPHP_M, $t21)[1]; if ($t22 < 0 || $t22 + 8 > $__astroPHP_N) __oob($t22);
__st64($__astroPHP_M, $t22, $t23);
$t24 = $l1 + 288; $t25 = $l13; if ($t24 < 0 || $t24 + 8 > $__astroPHP_N) __oob($t24);
__st64($__astroPHP_M, $t24, $t25);
$t26 = $l1 + 553; if ($t26 < 0 || $t26 + 1 > $__astroPHP_N) __oob($t26);
$l4 = ord($__astroPHP_M[$t26]);
$t27 = $l1 + 553; $t28 = 0; if ($t27 < 0 || $t27 + 1 > $__astroPHP_N) __oob($t27);
$__astroPHP_M[$t27] = chr($t28 & 255);
C178::f178(($l2 + 48) & 0xFFFFFFFF, $l1, 132, 100, $l6, $l3);
$t29 = $l1 + 553; $t30 = $l4; if ($t29 < 0 || $t29 + 1 > $__astroPHP_N) __oob($t29);
$__astroPHP_M[$t29] = chr($t30 & 255);
$t31 = $l2 + 56; if ($t31 < 0 || $t31 + 8 > $__astroPHP_N) __oob($t31);
$t32 = $l2 + 40; $t33 = unpack('P', $__astroPHP_M, $t31)[1]; if ($t32 < 0 || $t32 + 8 > $__astroPHP_N) __oob($t32);
__st64($__astroPHP_M, $t32, $t33);
$t34 = $l2 + 48; if ($t34 < 0 || $t34 + 8 > $__astroPHP_N) __oob($t34);
$t35 = $l2 + 32; $t36 = unpack('P', $__astroPHP_M, $t34)[1]; if ($t35 < 0 || $t35 + 8 > $__astroPHP_N) __oob($t35);
__st64($__astroPHP_M, $t35, $t36);
do {
$t37 = $l1 + 296; if ($t37 < 0 || $t37 + 1 > $__astroPHP_N) __oob($t37);
$t38 = ((ord($__astroPHP_M[$t37])) === 132);
if ($t38) { break 1; }
C149::f149($l1, 132);
} while (false);
$t39 = $l1 + 292; if ($t39 < 0 || $t39 + 4 > $__astroPHP_N) __oob($t39);
$t40 = $l1 + 548; $t41 = unpack('V', $__astroPHP_M, $t39)[1]; if ($t40 < 0 || $t40 + 4 > $__astroPHP_N) __oob($t40);
$__astroPHP_M[$t40] = chr($t41 & 255); $__astroPHP_M[$t40 + 1] = chr(($t41 >> 8) & 255); $__astroPHP_M[$t40 + 2] = chr(($t41 >> 16) & 255); $__astroPHP_M[$t40 + 3] = chr(($t41 >> 24) & 255);
C151::f151(($l2 + 48) & 0xFFFFFFFF, $l1);
$t42 = $l2 + 48; if ($t42 < 0 || $t42 + 8 > $__astroPHP_N) __oob($t42);
$l13 = unpack('P', $__astroPHP_M, $t42)[1];
$t43 = $l2 + 56; if ($t43 < 0 || $t43 + 8 > $__astroPHP_N) __oob($t43);
$t44 = $l1 + 296; $t45 = unpack('P', $__astroPHP_M, $t43)[1]; if ($t44 < 0 || $t44 + 8 > $__astroPHP_N) __oob($t44);
__st64($__astroPHP_M, $t44, $t45);
$t46 = $l1 + 288; $t47 = $l13; if ($t46 < 0 || $t46 + 8 > $__astroPHP_N) __oob($t46);
__st64($__astroPHP_M, $t46, $t47);
$t48 = 0 + 1079168; if ($t48 < 0 || $t48 + 8 > $__astroPHP_N) __oob($t48);
$t49 = $l2 + 56; $t50 = unpack('P', $__astroPHP_M, $t48)[1]; if ($t49 < 0 || $t49 + 8 > $__astroPHP_N) __oob($t49);
__st64($__astroPHP_M, $t49, $t50);
$t51 = 0 + 1079160; if ($t51 < 0 || $t51 + 8 > $__astroPHP_N) __oob($t51);
$t52 = $l2 + 48; $t53 = unpack('P', $__astroPHP_M, $t51)[1]; if ($t52 < 0 || $t52 + 8 > $__astroPHP_N) __oob($t52);
__st64($__astroPHP_M, $t52, $t53);
C1615::f1615(($l2 + 24) & 0xFFFFFFFF, ($l2 + 32) & 0xFFFFFFFF);
do {
$t54 = $l2 + 28; if ($t54 < 0 || $t54 + 4 > $__astroPHP_N) __oob($t54);
$l3 = unpack('V', $__astroPHP_M, $t54)[1];
$t55 = ($l3 === 0);
if ($t55) { break 1; }
$l7 = ($l1 + 320) & 0xFFFFFFFF;
$l4 = __mul32($l3, 80);
$t56 = $l2 + 24; if ($t56 < 0 || $t56 + 4 > $__astroPHP_N) __oob($t56);
$l3 = ((unpack('V', $__astroPHP_M, $t56)[1]) + 8) & 0xFFFFFFFF;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l8 = $l4;
$l3 = $l3;
C1576::f1576(($l2 + 16) & 0xFFFFFFFF, $l3);
$t57 = $l2 + 20; if ($t57 < 0 || $t57 + 4 > $__astroPHP_N) __oob($t57);
$l4 = unpack('V', $__astroPHP_M, $t57)[1];
$t58 = $l2 + 16; if ($t58 < 0 || $t58 + 4 > $__astroPHP_N) __oob($t58);
$l9 = unpack('V', $__astroPHP_M, $t58)[1];
C1591::f1591(($l2 + 8) & 0xFFFFFFFF, $l3);
$t59 = $l2 + 8; if ($t59 < 0 || $t59 + 4 > $__astroPHP_N) __oob($t59);
$l10 = unpack('V', $__astroPHP_M, $t59)[1];
$t60 = $l2 + 12; if ($t60 < 0 || $t60 + 4 > $__astroPHP_N) __oob($t60);
$l11 = unpack('V', $__astroPHP_M, $t60)[1];
C670::f670(($l2 + 84) & 0xFFFFFFFF, ($l2 + 48) & 0xFFFFFFFF, $l9, $l4, $l10, $l11);
do {
$t61 = $l2 + 84; if ($t61 < 0 || $t61 + 4 > $__astroPHP_N) __oob($t61);
$t62 = ((unpack('V', $__astroPHP_M, $t61)[1]) === 0);
if ($t62) { break 1; }
$t63 = $l2 + 88; if ($t63 < 0 || $t63 + 4 > $__astroPHP_N) __oob($t63);
$t64 = $l2 + 92; if ($t64 < 0 || $t64 + 4 > $__astroPHP_N) __oob($t64);
$t65 = C671::f671($l9, $l4, unpack('V', $__astroPHP_M, $t63)[1], unpack('V', $__astroPHP_M, $t64)[1], $l10, $l11);
$l9 = $t65;
do {
$t66 = $l1 + 328; if ($t66 < 0 || $t66 + 4 > $__astroPHP_N) __oob($t66);
$l4 = unpack('V', $__astroPHP_M, $t66)[1];
$t67 = $l1 + 320; if ($t67 < 0 || $t67 + 4 > $__astroPHP_N) __oob($t67);
$t68 = ($l4 !== (unpack('V', $__astroPHP_M, $t67)[1]));
if ($t68) { break 1; }
C201::f201($l7);
} while (false);
$t69 = $l1 + 324; if ($t69 < 0 || $t69 + 4 > $__astroPHP_N) __oob($t69);
$t70 = (((unpack('V', $__astroPHP_M, $t69)[1]) + (($l4 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); $t71 = $l9; if ($t70 < 0 || $t70 + 4 > $__astroPHP_N) __oob($t70);
$__astroPHP_M[$t70] = chr($t71 & 255); $__astroPHP_M[$t70 + 1] = chr(($t71 >> 8) & 255); $__astroPHP_M[$t70 + 2] = chr(($t71 >> 16) & 255); $__astroPHP_M[$t70 + 3] = chr(($t71 >> 24) & 255);
$t72 = $l1 + 328; $t73 = ($l4 + 1) & 0xFFFFFFFF; if ($t72 < 0 || $t72 + 4 > $__astroPHP_N) __oob($t72);
$__astroPHP_M[$t72] = chr($t73 & 255); $__astroPHP_M[$t72 + 1] = chr(($t73 >> 8) & 255); $__astroPHP_M[$t72 + 2] = chr(($t73 >> 16) & 255); $__astroPHP_M[$t72 + 3] = chr(($t73 >> 24) & 255);
} while (false);
$l9 = ($l8 + 4294967216) & 0xFFFFFFFF;
$l4 = $l9;
$l3 = ($l3 + 80) & 0xFFFFFFFF;
$t74 = $l9;
if ($t74) { continue 1; }
break;
}
} while (false);
$t75 = $l2 + 32; if ($t75 < 0 || $t75 + 8 > $__astroPHP_N) __oob($t75);
$t76 = $l0 + 8; $t77 = unpack('P', $__astroPHP_M, $t75)[1]; if ($t76 < 0 || $t76 + 8 > $__astroPHP_N) __oob($t76);
__st64($__astroPHP_M, $t76, $t77);
$t78 = $l2 + 40; if ($t78 < 0 || $t78 + 8 > $__astroPHP_N) __oob($t78);
$t79 = $l0 + 16; $t80 = unpack('P', $__astroPHP_M, $t78)[1]; if ($t79 < 0 || $t79 + 8 > $__astroPHP_N) __oob($t79);
__st64($__astroPHP_M, $t79, $t80);
$t81 = $l0 + 28; $t82 = $l5; if ($t81 < 0 || $t81 + 1 > $__astroPHP_N) __oob($t81);
$__astroPHP_M[$t81] = chr($t82 & 255);
$t83 = $l0 + 24; $t84 = 4294967295; if ($t83 < 0 || $t83 + 4 > $__astroPHP_N) __oob($t83);
$__astroPHP_M[$t83] = chr($t84 & 255); $__astroPHP_M[$t83 + 1] = chr(($t84 >> 8) & 255); $__astroPHP_M[$t83 + 2] = chr(($t84 >> 16) & 255); $__astroPHP_M[$t83 + 3] = chr(($t84 >> 24) & 255);
$t85 = $l0; $t86 = $l6; if ($t85 < 0 || $t85 + 4 > $__astroPHP_N) __oob($t85);
$__astroPHP_M[$t85] = chr($t86 & 255); $__astroPHP_M[$t85 + 1] = chr(($t86 >> 8) & 255); $__astroPHP_M[$t85 + 2] = chr(($t86 >> 16) & 255); $__astroPHP_M[$t85 + 3] = chr(($t86 >> 24) & 255);
$t87 = $l1 + 548; if ($t87 < 0 || $t87 + 4 > $__astroPHP_N) __oob($t87);
$t88 = $l0 + 4; $t89 = unpack('V', $__astroPHP_M, $t87)[1]; if ($t88 < 0 || $t88 + 4 > $__astroPHP_N) __oob($t88);
$__astroPHP_M[$t88] = chr($t89 & 255); $__astroPHP_M[$t88 + 1] = chr(($t89 >> 8) & 255); $__astroPHP_M[$t88 + 2] = chr(($t89 >> 16) & 255); $__astroPHP_M[$t88 + 3] = chr(($t89 >> 24) & 255);
$t90 = $l2 + 52; if ($t90 < 0 || $t90 + 4 > $__astroPHP_N) __oob($t90);
$l3 = unpack('V', $__astroPHP_M, $t90)[1];
$t91 = ($l3 === 0);
if ($t91) { break 2; }
$l4 = ((($l3 << (4 & 31)) & 0xFFFFFFFF) + 16) & 0xFFFFFFFF;
$l3 = ((($l3 + $l4) & 0xFFFFFFFF) + 9) & 0xFFFFFFFF;
$t92 = ($l3 === 0);
if ($t92) { break 2; }
$t93 = $l2 + 48; if ($t93 < 0 || $t93 + 4 > $__astroPHP_N) __oob($t93);
C84::f84(((unpack('V', $__astroPHP_M, $t93)[1]) - $l4) & 0xFFFFFFFF, $l3, 8);
break 2;
} while (false);
$t94 = $l0 + 28; $t95 = 2; if ($t94 < 0 || $t94 + 1 > $__astroPHP_N) __oob($t94);
$__astroPHP_M[$t94] = chr($t95 & 255);
} while (false);
$__astroPHP_G0 = ($l2 + 96) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
