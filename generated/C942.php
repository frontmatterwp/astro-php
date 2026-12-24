<?php
namespace AstroPHP\Internal\Generated;
final class C942 {
public static function f942($l0, $l1, $l2) {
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
$l20 = 0;
$l21 = 0;
$l22 = 0;
$l23 = 0;
$l24 = 0;
$l25 = 0;
$l3 = ($__astroPHP_G0 - 64) & 0xFFFFFFFF;
$__astroPHP_G0 = $l3;
$t0 = $l3 + 44; $t1 = 0; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$__astroPHP_M[$t0] = chr($t1 & 255); $__astroPHP_M[$t0 + 1] = chr(($t1 >> 8) & 255); $__astroPHP_M[$t0 + 2] = chr(($t1 >> 16) & 255); $__astroPHP_M[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = $l3 + 36; $t3 = 4; if ($t2 < 0 || $t2 + 8 > $__astroPHP_N) __oob($t2);
__st64($__astroPHP_M, $t2, $t3);
$t4 = $l2 + 544; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$t5 = $l3 + 48; $t6 = unpack('V', $__astroPHP_M, $t4)[1]; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$__astroPHP_M[$t5] = chr($t6 & 255); $__astroPHP_M[$t5 + 1] = chr(($t6 >> 8) & 255); $__astroPHP_M[$t5 + 2] = chr(($t6 >> 16) & 255); $__astroPHP_M[$t5 + 3] = chr(($t6 >> 24) & 255);
$l4 = ($l2 + 284) & 0xFFFFFFFF;
$t7 = $l1 + 12; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$l5 = unpack('V', $__astroPHP_M, $t7)[1];
$l6 = ($l5 + 4294967295) & 0xFFFFFFFF;
$t8 = $l1 + 8; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$l7 = unpack('V', $__astroPHP_M, $t8)[1];
$l8 = ($l7 + (($l5 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l9 = ($l2 + 320) & 0xFFFFFFFF;
$l10 = $l9;
$l11 = 0;
$l12 = $l7;
$l13 = 0;
do {
do {
do {
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
$l14 = $l13;
$l11 = $l11;
$l13 = $l12;
$l12 = $l15;
$l5 = $l5;
$l7 = $l7;
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
$l7 = $l7;
$l15 = $l5;
$l12 = $l12;
$l11 = $l11;
do {
do {
$l5 = $l13;
$t9 = ($l5 !== $l8);
if ($t9) { break 1; }
$l13 = $l5;
$l7 = $l7;
$l5 = 255;
break 2;
} while (false);
$l13 = ($l5 + 16) & 0xFFFFFFFF;
$t10 = $l5 + 4; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$l7 = unpack('V', $__astroPHP_M, $t10)[1];
$t11 = $l5; if ($t11 < 0 || $t11 + 1 > $__astroPHP_N) __oob($t11);
$l5 = ord($__astroPHP_M[$t11]);
} while (false);
$l7 = $l7;
$l16 = $l13;
do {
do {
$l5 = $l5;
$t12 = (($l5 & 255) !== 255);
if ($t12) { break 1; }
$l13 = $l11;
$l11 = $l12;
$l12 = 255;
$l5 = $l15;
break 2;
} while (false);
$l13 = ($l11 + 1) & 0xFFFFFFFF;
$l11 = $l11;
$l12 = $l5;
$l5 = $l7;
} while (false);
$l5 = $l5;
$l15 = $l11;
$l11 = $l13;
do {
do {
do {
$l13 = $l12;
$l17 = $l13 & 255;
$l12 = (int)(($l17 < 40));
$t13 = $l12;
if ($t13) { break 1; }
do {
do {
do {
$t14 = ($l17 + 4294967248) & 0xFFFFFFFF;
if ($t14 === 0) { break 4; } elseif ($t14 === 1) { break 4; } elseif ($t14 === 2) { break 4; } elseif ($t14 === 3) { break 2; } elseif ($t14 === 4) { break 2; } elseif ($t14 === 5) { break 2; } elseif ($t14 === 6) { break 2; } elseif ($t14 === 7) { break 2; } elseif ($t14 === 8) { break 2; } elseif ($t14 === 9) { break 2; } elseif ($t14 === 10) { break 2; } elseif ($t14 === 11) { break 2; } elseif ($t14 === 12) { break 2; } elseif ($t14 === 13) { break 2; } elseif ($t14 === 14) { break 2; } elseif ($t14 === 15) { break 2; } elseif ($t14 === 16) { break 6; } elseif ($t14 === 17) { break 3; } else { break 1; }
} while (false);
$l11 = $l16;
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
$l5 = $l11;
$t15 = ($l5 === $l8);
if ($t15) { break 2; }
$l11 = ($l5 + 16) & 0xFFFFFFFF;
$t16 = $l5; if ($t16 < 0 || $t16 + 1 > $__astroPHP_N) __oob($t16);
$t17 = ((ord($__astroPHP_M[$t16])) !== 255);
if ($t17) { continue 1; }
break;
}
} while (false);
$t18 = $l3 + 36; if ($t18 < 0 || $t18 + 8 > $__astroPHP_N) __oob($t18);
$t19 = $l0 + 8; $t20 = unpack('P', $__astroPHP_M, $t18)[1]; if ($t19 < 0 || $t19 + 8 > $__astroPHP_N) __oob($t19);
__st64($__astroPHP_M, $t19, $t20);
$t21 = $l3 + 44; if ($t21 < 0 || $t21 + 8 > $__astroPHP_N) __oob($t21);
$t22 = $l0 + 16; $t23 = unpack('P', $__astroPHP_M, $t21)[1]; if ($t22 < 0 || $t22 + 8 > $__astroPHP_N) __oob($t22);
__st64($__astroPHP_M, $t22, $t23);
$t24 = $l0 + 28; $t25 = 4294967295; if ($t24 < 0 || $t24 + 4 > $__astroPHP_N) __oob($t24);
$__astroPHP_M[$t24] = chr($t25 & 255); $__astroPHP_M[$t24 + 1] = chr(($t25 >> 8) & 255); $__astroPHP_M[$t24 + 2] = chr(($t25 >> 16) & 255); $__astroPHP_M[$t24 + 3] = chr(($t25 >> 24) & 255);
$t26 = $l0 + 24; $t27 = $l14; if ($t26 < 0 || $t26 + 4 > $__astroPHP_N) __oob($t26);
$__astroPHP_M[$t26] = chr($t27 & 255); $__astroPHP_M[$t26 + 1] = chr(($t27 >> 8) & 255); $__astroPHP_M[$t26 + 2] = chr(($t27 >> 16) & 255); $__astroPHP_M[$t26 + 3] = chr(($t27 >> 24) & 255);
$t28 = $l1; if ($t28 < 0 || $t28 + 8 > $__astroPHP_N) __oob($t28);
$t29 = $l0; $t30 = unpack('P', $__astroPHP_M, $t28)[1]; if ($t29 < 0 || $t29 + 8 > $__astroPHP_N) __oob($t29);
__st64($__astroPHP_M, $t29, $t30);
break 12;
} while (false);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t31 = $l3 + 40; if ($t31 < 0 || $t31 + 4 > $__astroPHP_N) __oob($t31);
$t32 = $l3 + 44; if ($t32 < 0 || $t32 + 4 > $__astroPHP_N) __oob($t32);
$l13 = unpack('V', $__astroPHP_M, $t32)[1];
$t33 = ((unpack('V', $__astroPHP_M, $t31)[1]) !== $l13);
if ($t33) { break 1; }
$t34 = C153::f153(($l3 + 36) & 0xFFFFFFFF, $l13, 1);
$l13 = $t34 & 255;
$t35 = ($l13 !== 2);
if ($t35) { break 6; }
} while (false);
$t36 = $l3 + 36; if ($t36 < 0 || $t36 + 4 > $__astroPHP_N) __oob($t36);
$t37 = $l3 + 40; if ($t37 < 0 || $t37 + 4 > $__astroPHP_N) __oob($t37);
$l13 = unpack('V', $__astroPHP_M, $t37)[1];
$l12 = ((unpack('V', $__astroPHP_M, $t36)[1]) + (($l13 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t38 = $l12 + 4; $t39 = 0; if ($t38 < 0 || $t38 + 4 > $__astroPHP_N) __oob($t38);
$__astroPHP_M[$t38] = chr($t39 & 255); $__astroPHP_M[$t38 + 1] = chr(($t39 >> 8) & 255); $__astroPHP_M[$t38 + 2] = chr(($t39 >> 16) & 255); $__astroPHP_M[$t38 + 3] = chr(($t39 >> 24) & 255);
$t40 = $l12; $t41 = 255; if ($t40 < 0 || $t40 + 1 > $__astroPHP_N) __oob($t40);
$__astroPHP_M[$t40] = chr($t41 & 255);
$l13 = $l13;
break 2;
} while (false);
do {
$t42 = $l12;
if ($t42) { break 1; }
$t43 = ((($l17 + 4294967248) & 0xFFFFFFFF) >= 3);
if ($t43) { break 7; }
} while (false);
C944::f944(($l3 + 24) & 0xFFFFFFFF, $l13, $l5, $l2);
$t44 = $l3 + 28; if ($t44 < 0 || $t44 + 4 > $__astroPHP_N) __oob($t44);
$l13 = unpack('V', $__astroPHP_M, $t44)[1];
$t45 = $l3 + 24; if ($t45 < 0 || $t45 + 1 > $__astroPHP_N) __oob($t45);
$l12 = ord($__astroPHP_M[$t45]);
do {
$t46 = $l3 + 40; if ($t46 < 0 || $t46 + 4 > $__astroPHP_N) __oob($t46);
$t47 = $l3 + 44; if ($t47 < 0 || $t47 + 4 > $__astroPHP_N) __oob($t47);
$l17 = unpack('V', $__astroPHP_M, $t47)[1];
$t48 = ((unpack('V', $__astroPHP_M, $t46)[1]) !== $l17);
if ($t48) { break 1; }
$t49 = C153::f153(($l3 + 36) & 0xFFFFFFFF, $l17, 1);
$l17 = $t49 & 255;
$t50 = ($l17 !== 2);
if ($t50) { break 8; }
} while (false);
$t51 = $l3 + 36; if ($t51 < 0 || $t51 + 4 > $__astroPHP_N) __oob($t51);
$t52 = $l3 + 40; if ($t52 < 0 || $t52 + 4 > $__astroPHP_N) __oob($t52);
$l17 = unpack('V', $__astroPHP_M, $t52)[1];
$l18 = ((unpack('V', $__astroPHP_M, $t51)[1]) + (($l17 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t53 = $l18 + 4; $t54 = $l13; if ($t53 < 0 || $t53 + 4 > $__astroPHP_N) __oob($t53);
$__astroPHP_M[$t53] = chr($t54 & 255); $__astroPHP_M[$t53 + 1] = chr(($t54 >> 8) & 255); $__astroPHP_M[$t53 + 2] = chr(($t54 >> 16) & 255); $__astroPHP_M[$t53 + 3] = chr(($t54 >> 24) & 255);
$t55 = $l18; $t56 = $l12; if ($t55 < 0 || $t55 + 1 > $__astroPHP_N) __oob($t55);
$__astroPHP_M[$t55] = chr($t56 & 255);
$l13 = $l17;
} while (false);
$t57 = $l3 + 40; $t58 = ($l13 + 1) & 0xFFFFFFFF; if ($t57 < 0 || $t57 + 4 > $__astroPHP_N) __oob($t57);
$__astroPHP_M[$t57] = chr($t58 & 255); $__astroPHP_M[$t57 + 1] = chr(($t58 >> 8) & 255); $__astroPHP_M[$t57 + 2] = chr(($t58 >> 16) & 255); $__astroPHP_M[$t57 + 3] = chr(($t58 >> 24) & 255);
$l11 = $l11;
$l13 = $l16;
$l12 = $l15;
$l5 = $l5;
$l7 = $l7;
continue 2;
} while (false);
break;
}
$t59 = $l5 + 4; if ($t59 < 0 || $t59 + 4 > $__astroPHP_N) __oob($t59);
$l12 = unpack('V', $__astroPHP_M, $t59)[1];
$t60 = $l5; if ($t60 < 0 || $t60 + 4 > $__astroPHP_N) __oob($t60);
$l17 = unpack('V', $__astroPHP_M, $t60)[1];
do {
$t61 = ($l15 === $l6);
if ($t61) { break 1; }
$t62 = C924::f924($l17, $l12);
C144::f144($l2, $t62);
$t63 = $l2 + 544; if ($t63 < 0 || $t63 + 4 > $__astroPHP_N) __oob($t63);
C1616::f1616($l0, unpack('V', $__astroPHP_M, $t63)[1]);
$l11 = $l16;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l5 = $l11;
$t64 = ($l5 === $l8);
if ($t64) { break 8; }
$l11 = ($l5 + 16) & 0xFFFFFFFF;
$t65 = $l5; if ($t65 < 0 || $t65 + 1 > $__astroPHP_N) __oob($t65);
$t66 = ((ord($__astroPHP_M[$t65])) === 255);
if ($t66) { break 8; }
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t67 = $l5 + 12; if ($t67 < 0 || $t67 + 4 > $__astroPHP_N) __oob($t67);
$l13 = unpack('V', $__astroPHP_M, $t67)[1];
$t68 = $l3 + 56; $t69 = $l13; if ($t68 < 0 || $t68 + 4 > $__astroPHP_N) __oob($t68);
$__astroPHP_M[$t68] = chr($t69 & 255); $__astroPHP_M[$t68 + 1] = chr(($t69 >> 8) & 255); $__astroPHP_M[$t68 + 2] = chr(($t69 >> 16) & 255); $__astroPHP_M[$t68 + 3] = chr(($t69 >> 24) & 255);
$t70 = $l5 + 8; if ($t70 < 0 || $t70 + 1 > $__astroPHP_N) __oob($t70);
$l18 = ord($__astroPHP_M[$t70]);
$t71 = $l3 + 52; $t72 = $l18; if ($t71 < 0 || $t71 + 1 > $__astroPHP_N) __oob($t71);
$__astroPHP_M[$t71] = chr($t72 & 255);
do {
do {
$t73 = C1578::f1578(($l3 + 52) & 0xFFFFFFFF);
$t74 = $t73; if ($t74 < 0 || $t74 + 1 > $__astroPHP_N) __oob($t74);
$t75 = ((ord($__astroPHP_M[$t74])) + 4294967289) & 0xFFFFFFFF;
if ($t75 === 0) { break 2; } elseif ($t75 === 1) { break 1; } elseif ($t75 === 2) { break 1; } elseif ($t75 === 3) { break 2; } elseif ($t75 === 4) { break 1; } elseif ($t75 === 5) { break 1; } elseif ($t75 === 6) { break 1; } elseif ($t75 === 7) { break 1; } elseif ($t75 === 8) { break 1; } elseif ($t75 === 9) { break 1; } elseif ($t75 === 10) { break 1; } elseif ($t75 === 11) { break 1; } elseif ($t75 === 12) { break 1; } elseif ($t75 === 13) { break 1; } elseif ($t75 === 14) { break 1; } elseif ($t75 === 15) { break 1; } elseif ($t75 === 16) { break 2; } elseif ($t75 === 17) { break 1; } elseif ($t75 === 18) { break 1; } elseif ($t75 === 19) { break 1; } elseif ($t75 === 20) { break 1; } elseif ($t75 === 21) { break 1; } elseif ($t75 === 22) { break 1; } elseif ($t75 === 23) { break 1; } elseif ($t75 === 24) { break 1; } elseif ($t75 === 25) { break 1; } elseif ($t75 === 26) { break 1; } elseif ($t75 === 27) { break 1; } elseif ($t75 === 28) { break 1; } elseif ($t75 === 29) { break 1; } elseif ($t75 === 30) { break 1; } elseif ($t75 === 31) { break 1; } elseif ($t75 === 32) { break 1; } elseif ($t75 === 33) { break 1; } elseif ($t75 === 34) { break 1; } elseif ($t75 === 35) { break 1; } elseif ($t75 === 36) { break 1; } elseif ($t75 === 37) { break 1; } elseif ($t75 === 38) { break 1; } elseif ($t75 === 39) { break 1; } elseif ($t75 === 40) { break 1; } elseif ($t75 === 41) { break 2; } elseif ($t75 === 42) { break 2; } elseif ($t75 === 43) { break 2; } else { break 1; }
} while (false);
C1504::f1504(($l3 + 16) & 0xFFFFFFFF, ($l3 + 52) & 0xFFFFFFFF);
$t76 = $l3 + 16; if ($t76 < 0 || $t76 + 4 > $__astroPHP_N) __oob($t76);
$t77 = $l3 + 20; if ($t77 < 0 || $t77 + 4 > $__astroPHP_N) __oob($t77);
$t78 = C926::f926(unpack('V', $__astroPHP_M, $t76)[1], unpack('V', $__astroPHP_M, $t77)[1]);
$l19 = $t78;
do {
$t79 = $l2 + 328; if ($t79 < 0 || $t79 + 4 > $__astroPHP_N) __oob($t79);
$l14 = unpack('V', $__astroPHP_M, $t79)[1];
$t80 = $l2 + 320; if ($t80 < 0 || $t80 + 4 > $__astroPHP_N) __oob($t80);
$t81 = ($l14 !== (unpack('V', $__astroPHP_M, $t80)[1]));
if ($t81) { break 1; }
C201::f201($l10);
} while (false);
$t82 = $l2 + 324; if ($t82 < 0 || $t82 + 4 > $__astroPHP_N) __oob($t82);
$t83 = (((unpack('V', $__astroPHP_M, $t82)[1]) + (($l14 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); $t84 = $l19; if ($t83 < 0 || $t83 + 4 > $__astroPHP_N) __oob($t83);
$__astroPHP_M[$t83] = chr($t84 & 255); $__astroPHP_M[$t83 + 1] = chr(($t84 >> 8) & 255); $__astroPHP_M[$t83 + 2] = chr(($t84 >> 16) & 255); $__astroPHP_M[$t83 + 3] = chr(($t84 >> 24) & 255);
$t85 = $l2 + 328; $t86 = ($l14 + 1) & 0xFFFFFFFF; if ($t85 < 0 || $t85 + 4 > $__astroPHP_N) __oob($t85);
$__astroPHP_M[$t85] = chr($t86 & 255); $__astroPHP_M[$t85 + 1] = chr(($t86 >> 8) & 255); $__astroPHP_M[$t85 + 2] = chr(($t86 >> 16) & 255); $__astroPHP_M[$t85 + 3] = chr(($t86 >> 24) & 255);
} while (false);
C585::f585(($l3 + 8) & 0xFFFFFFFF, $l18, $l13, $l2);
$t87 = $l3 + 12; if ($t87 < 0 || $t87 + 4 > $__astroPHP_N) __oob($t87);
$l14 = unpack('V', $__astroPHP_M, $t87)[1];
$t88 = $l3 + 8; if ($t88 < 0 || $t88 + 1 > $__astroPHP_N) __oob($t88);
$l19 = ord($__astroPHP_M[$t88]);
do {
do {
$t89 = $l2 + 544; if ($t89 < 0 || $t89 + 4 > $__astroPHP_N) __oob($t89);
$l20 = unpack('V', $__astroPHP_M, $t89)[1];
$t90 = $l20 + 8; if ($t90 < 0 || $t90 + 4 > $__astroPHP_N) __oob($t90);
$l18 = unpack('V', $__astroPHP_M, $t90)[1];
$t91 = $l18 + 16; if ($t91 < 0 || $t91 + 4 > $__astroPHP_N) __oob($t91);
$l21 = unpack('V', $__astroPHP_M, $t91)[1];
$t92 = ($l21 >= 20);
if ($t92) { break 1; }
$l13 = 0;
break 2;
} while (false);
$l13 = 0;
$l21 = (($l21 + 4294967276) & 0xFFFFFFFF) & 4294967292;
$t93 = $l18; if ($t93 < 0 || $t93 + 4 > $__astroPHP_N) __oob($t93);
$t94 = ($l21 < (unpack('V', $__astroPHP_M, $t93)[1]));
if ($t94) { break 1; }
$t95 = $l18 + 16; $t96 = $l21; if ($t95 < 0 || $t95 + 4 > $__astroPHP_N) __oob($t95);
$__astroPHP_M[$t95] = chr($t96 & 255); $__astroPHP_M[$t95 + 1] = chr(($t96 >> 8) & 255); $__astroPHP_M[$t95 + 2] = chr(($t96 >> 16) & 255); $__astroPHP_M[$t95 + 3] = chr(($t96 >> 24) & 255);
$l13 = $l21;
} while (false);
$l18 = $l13;
$l13 = $l18;
do {
$t97 = $l18;
if ($t97) { break 1; }
$t98 = C1786::f1786($l20, 4, 20);
$l13 = $t98;
} while (false);
$l13 = $l13;
$t99 = ($l13 === 0);
if ($t99) { break 5; }
$t100 = $l13 + 16; $t101 = 4294967295; if ($t100 < 0 || $t100 + 4 > $__astroPHP_N) __oob($t100);
$__astroPHP_M[$t100] = chr($t101 & 255); $__astroPHP_M[$t100 + 1] = chr(($t101 >> 8) & 255); $__astroPHP_M[$t100 + 2] = chr(($t101 >> 16) & 255); $__astroPHP_M[$t100 + 3] = chr(($t101 >> 24) & 255);
$t102 = $l13 + 12; $t103 = $l14; if ($t102 < 0 || $t102 + 4 > $__astroPHP_N) __oob($t102);
$__astroPHP_M[$t102] = chr($t103 & 255); $__astroPHP_M[$t102 + 1] = chr(($t103 >> 8) & 255); $__astroPHP_M[$t102 + 2] = chr(($t103 >> 16) & 255); $__astroPHP_M[$t102 + 3] = chr(($t103 >> 24) & 255);
$t104 = $l13 + 8; $t105 = $l19; if ($t104 < 0 || $t104 + 1 > $__astroPHP_N) __oob($t104);
$__astroPHP_M[$t104] = chr($t105 & 255);
$t106 = $l13 + 4; $t107 = $l12; if ($t106 < 0 || $t106 + 4 > $__astroPHP_N) __oob($t106);
$__astroPHP_M[$t106] = chr($t107 & 255); $__astroPHP_M[$t106 + 1] = chr(($t107 >> 8) & 255); $__astroPHP_M[$t106 + 2] = chr(($t107 >> 16) & 255); $__astroPHP_M[$t106 + 3] = chr(($t107 >> 24) & 255);
$t108 = $l13; $t109 = $l17; if ($t108 < 0 || $t108 + 4 > $__astroPHP_N) __oob($t108);
$__astroPHP_M[$t108] = chr($t109 & 255); $__astroPHP_M[$t108 + 1] = chr(($t109 >> 8) & 255); $__astroPHP_M[$t108 + 2] = chr(($t109 >> 16) & 255); $__astroPHP_M[$t108 + 3] = chr(($t109 >> 24) & 255);
do {
do {
$t110 = $l2 + 280; if ($t110 < 0 || $t110 + 4 > $__astroPHP_N) __oob($t110);
$t111 = unpack('V', $__astroPHP_M, $t110)[1];
if ($t111) { break 1; }
$l12 = 0;
break 2;
} while (false);
$t112 = C1641::f1641($l4, $l1);
$l22 = $t112;
$l23 = __mul64(((__shru64($l22, 25)) & 127), 72340172838076673);
$t113 = $l2 + 268; if ($t113 < 0 || $t113 + 4 > $__astroPHP_N) __oob($t113);
$l12 = unpack('V', $__astroPHP_M, $t113)[1];
$l17 = 0;
$t114 = $l2 + 272; if ($t114 < 0 || $t114 + 4 > $__astroPHP_N) __oob($t114);
$l19 = unpack('V', $__astroPHP_M, $t114)[1];
$l18 = $l19 & (($l22 & 0xFFFFFFFF));
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
$l20 = $l17;
do {
$l14 = $l18;
$t115 = (($l12 + $l14) & 0xFFFFFFFF); if ($t115 < 0 || $t115 + 8 > $__astroPHP_N) __oob($t115);
$l24 = unpack('P', $__astroPHP_M, $t115)[1];
$l22 = $l24 ^ $l23;
$l22 = (($l22 ^ -1) & (__add64($l22, -72340172838076673))) & -9187201950435737472;
$t116 = ($l22 === 0);
if ($t116) { break 1; }
$l22 = $l22;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l17 = 0;
$l22 = $l22;
$l21 = ((((((__ctz64($l22)) & 0xFFFFFFFF)) >> (3 & 31)) + $l14) & 0xFFFFFFFF) & $l19;
$l18 = $l21;
$t117 = C1727::f1727($l1, ((($l12 + (__mul32(((0 - $l21) & 0xFFFFFFFF), 12))) & 0xFFFFFFFF) + 4294967284) & 0xFFFFFFFF);
$t118 = $t117;
if ($t118) { break 4; }
$l25 = (__add64($l22, -1)) & $l22;
$l22 = $l25;
$t119 = (((int)(($l25 === 0))) === 0);
if ($t119) { continue 1; }
break;
}
} while (false);
$l17 = 1;
$t120 = (((int)(((($l24 & ($l24 << (1 & 63))) & -9187201950435737472) === 0))) === 0);
if ($t120) { break 2; }
$l18 = ($l20 + 8) & 0xFFFFFFFF;
$l17 = $l18;
$l18 = (($l14 + $l18) & 0xFFFFFFFF) & $l19;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t121 = ($l12 + (__mul32(((0 - $l18) & 0xFFFFFFFF), 12))) & 0xFFFFFFFF;
$l12 = $l17;
$l12 = ($l12) ? 0 : (((($l12) ? 0 : $t121) + 4294967288) & 0xFFFFFFFF);
} while (false);
do {
$l12 = $l12;
$t122 = ($l12 === 0);
if ($t122) { break 1; }
$t123 = $l12; if ($t123 < 0 || $t123 + 4 > $__astroPHP_N) __oob($t123);
$t124 = $l12 + 4; if ($t124 < 0 || $t124 + 4 > $__astroPHP_N) __oob($t124);
$t125 = C200::f200(1088839, 35, unpack('V', $__astroPHP_M, $t123)[1], unpack('V', $__astroPHP_M, $t124)[1]);
$l17 = $t125;
do {
$t126 = $l2 + 328; if ($t126 < 0 || $t126 + 4 > $__astroPHP_N) __oob($t126);
$l12 = unpack('V', $__astroPHP_M, $t126)[1];
$t127 = $l2 + 320; if ($t127 < 0 || $t127 + 4 > $__astroPHP_N) __oob($t127);
$t128 = ($l12 !== (unpack('V', $__astroPHP_M, $t127)[1]));
if ($t128) { break 1; }
C201::f201($l9);
} while (false);
$t129 = $l2 + 324; if ($t129 < 0 || $t129 + 4 > $__astroPHP_N) __oob($t129);
$t130 = (((unpack('V', $__astroPHP_M, $t129)[1]) + (($l12 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); $t131 = $l17; if ($t130 < 0 || $t130 + 4 > $__astroPHP_N) __oob($t130);
$__astroPHP_M[$t130] = chr($t131 & 255); $__astroPHP_M[$t130 + 1] = chr(($t131 >> 8) & 255); $__astroPHP_M[$t130 + 2] = chr(($t131 >> 16) & 255); $__astroPHP_M[$t130 + 3] = chr(($t131 >> 24) & 255);
$t132 = $l2 + 328; $t133 = ($l12 + 1) & 0xFFFFFFFF; if ($t132 < 0 || $t132 + 4 > $__astroPHP_N) __oob($t132);
$__astroPHP_M[$t132] = chr($t133 & 255); $__astroPHP_M[$t132 + 1] = chr(($t133 >> 8) & 255); $__astroPHP_M[$t132 + 2] = chr(($t133 >> 16) & 255); $__astroPHP_M[$t132 + 3] = chr(($t133 >> 24) & 255);
} while (false);
$l11 = $l11;
$l12 = $l16;
$l15 = $l15;
$l5 = $l5;
$l7 = $l7;
$l13 = $l13;
continue 2;
} while (false);
break;
}
C1790::f1790($l13 & 1);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C1904::f1904(1079948, 43, ($l3 + 63) & 0xFFFFFFFF, 1080024, 1082724);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C1790::f1790($l17 & 1);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C1787::f1787();
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__astroPHP_G0 = ($l3 + 64) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
