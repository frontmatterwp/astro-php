<?php
namespace AstroPHP\Internal\Generated;
final class C698 {
public static function f698($l0, $l1, $l2, $l3, $l4) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l5 = ($__astroPHP_G0 - 144) & 0xFFFFFFFF;
$__astroPHP_G0 = $l5;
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
do {
do {
do {
do {
$t0 = $l1 + 296; if ($t0 < 0 || $t0 + 1 > $__astroPHP_N) __oob($t0);
$l6 = ord($__astroPHP_M[$t0]);
$t1 = ($l6 === 9);
if ($t1) { break 1; }
C1615::f1615(($l5 + 56) & 0xFFFFFFFF, $l4);
do {
$t2 = $l5 + 60; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$l7 = unpack('V', $__astroPHP_M, $t2)[1];
$t3 = ($l7 === 0);
if ($t3) { break 1; }
$l8 = ($l1 + 320) & 0xFFFFFFFF;
$l7 = __mul32($l7, 20);
$t4 = $l5 + 56; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$l9 = unpack('V', $__astroPHP_M, $t4)[1];
while (true) {
\AstroPHP\Internal\Budget::tick();
$l10 = $l7;
$l9 = $l9;
$t5 = $l9; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$t6 = (($l9 + 4) & 0xFFFFFFFF); if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$t7 = C646::f646(unpack('V', $__astroPHP_M, $t5)[1], unpack('V', $__astroPHP_M, $t6)[1]);
$l11 = $t7;
do {
$t8 = $l1 + 328; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$l7 = unpack('V', $__astroPHP_M, $t8)[1];
$t9 = $l1 + 320; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$t10 = ($l7 !== (unpack('V', $__astroPHP_M, $t9)[1]));
if ($t10) { break 1; }
C201::f201($l8);
} while (false);
$t11 = $l1 + 324; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
$t12 = (((unpack('V', $__astroPHP_M, $t11)[1]) + (($l7 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); $t13 = $l11; if ($t12 < 0 || $t12 + 4 > $__astroPHP_N) __oob($t12);
$__astroPHP_M[$t12] = chr($t13 & 255); $__astroPHP_M[$t12 + 1] = chr(($t13 >> 8) & 255); $__astroPHP_M[$t12 + 2] = chr(($t13 >> 16) & 255); $__astroPHP_M[$t12 + 3] = chr(($t13 >> 24) & 255);
$t14 = $l1 + 328; $t15 = ($l7 + 1) & 0xFFFFFFFF; if ($t14 < 0 || $t14 + 4 > $__astroPHP_N) __oob($t14);
$__astroPHP_M[$t14] = chr($t15 & 255); $__astroPHP_M[$t14 + 1] = chr(($t15 >> 8) & 255); $__astroPHP_M[$t14 + 2] = chr(($t15 >> 16) & 255); $__astroPHP_M[$t14 + 3] = chr(($t15 >> 24) & 255);
$l10 = ($l10 + 4294967276) & 0xFFFFFFFF;
$l7 = $l10;
$l9 = ($l9 + 20) & 0xFFFFFFFF;
$t16 = $l10;
if ($t16) { continue 1; }
break;
}
} while (false);
$t17 = ($l6 + 4294967291) & 0xFFFFFFFF;
if ($t17 === 0) { break 6; } elseif ($t17 === 1) { break 18; } elseif ($t17 === 2) { break 18; } elseif ($t17 === 3) { break 18; } elseif ($t17 === 4) { break 1; } elseif ($t17 === 5) { break 2; } elseif ($t17 === 6) { break 18; } elseif ($t17 === 7) { break 18; } elseif ($t17 === 8) { break 18; } elseif ($t17 === 9) { break 18; } elseif ($t17 === 10) { break 18; } elseif ($t17 === 11) { break 18; } elseif ($t17 === 12) { break 7; } elseif ($t17 === 13) { break 18; } elseif ($t17 === 14) { break 18; } elseif ($t17 === 15) { break 18; } elseif ($t17 === 16) { break 18; } elseif ($t17 === 17) { break 18; } elseif ($t17 === 18) { break 18; } elseif ($t17 === 19) { break 3; } elseif ($t17 === 20) { break 18; } elseif ($t17 === 21) { break 18; } elseif ($t17 === 22) { break 18; } elseif ($t17 === 23) { break 18; } elseif ($t17 === 24) { break 18; } elseif ($t17 === 25) { break 18; } elseif ($t17 === 26) { break 18; } elseif ($t17 === 27) { break 18; } elseif ($t17 === 28) { break 18; } elseif ($t17 === 29) { break 18; } elseif ($t17 === 30) { break 2; } elseif ($t17 === 31) { break 18; } elseif ($t17 === 32) { break 18; } elseif ($t17 === 33) { break 18; } elseif ($t17 === 34) { break 18; } elseif ($t17 === 35) { break 18; } elseif ($t17 === 36) { break 18; } elseif ($t17 === 37) { break 18; } elseif ($t17 === 38) { break 18; } elseif ($t17 === 39) { break 18; } elseif ($t17 === 40) { break 18; } elseif ($t17 === 41) { break 18; } elseif ($t17 === 42) { break 18; } elseif ($t17 === 43) { break 18; } elseif ($t17 === 44) { break 18; } elseif ($t17 === 45) { break 18; } elseif ($t17 === 46) { break 18; } elseif ($t17 === 47) { break 18; } elseif ($t17 === 48) { break 18; } elseif ($t17 === 49) { break 18; } elseif ($t17 === 50) { break 18; } elseif ($t17 === 51) { break 18; } elseif ($t17 === 52) { break 18; } elseif ($t17 === 53) { break 18; } elseif ($t17 === 54) { break 18; } elseif ($t17 === 55) { break 18; } elseif ($t17 === 56) { break 10; } elseif ($t17 === 57) { break 4; } elseif ($t17 === 58) { break 18; } elseif ($t17 === 59) { break 18; } elseif ($t17 === 60) { break 18; } elseif ($t17 === 61) { break 18; } elseif ($t17 === 62) { break 18; } elseif ($t17 === 63) { break 18; } elseif ($t17 === 64) { break 18; } elseif ($t17 === 65) { break 18; } elseif ($t17 === 66) { break 18; } elseif ($t17 === 67) { break 12; } elseif ($t17 === 68) { break 18; } elseif ($t17 === 69) { break 18; } elseif ($t17 === 70) { break 13; } elseif ($t17 === 71) { break 18; } elseif ($t17 === 72) { break 14; } elseif ($t17 === 73) { break 18; } elseif ($t17 === 74) { break 18; } elseif ($t17 === 75) { break 18; } elseif ($t17 === 76) { break 5; } elseif ($t17 === 77) { break 2; } else { break 18; }
} while (false);
$t18 = $l4 + 8; if ($t18 < 0 || $t18 + 8 > $__astroPHP_N) __oob($t18);
$t19 = $l5 + 120; $t20 = unpack('P', $__astroPHP_M, $t18)[1]; if ($t19 < 0 || $t19 + 8 > $__astroPHP_N) __oob($t19);
__st64($__astroPHP_M, $t19, $t20);
$t21 = $l4; if ($t21 < 0 || $t21 + 8 > $__astroPHP_N) __oob($t21);
$t22 = $l5 + 112; $t23 = unpack('P', $__astroPHP_M, $t21)[1]; if ($t22 < 0 || $t22 + 8 > $__astroPHP_N) __oob($t22);
__st64($__astroPHP_M, $t22, $t23);
$l4 = 34;
$t24 = C544::f544($l1, $l2, 0, $l3, ($l5 + 112) & 0xFFFFFFFF);
$l1 = $t24;
break 18;
} while (false);
$t25 = $l1 + 288; if ($t25 < 0 || $t25 + 8 > $__astroPHP_N) __oob($t25);
$l12 = unpack('P', $__astroPHP_M, $t25)[1];
do {
do {
$t26 = $l1 + 296; if ($t26 < 0 || $t26 + 8 > $__astroPHP_N) __oob($t26);
$l6 = ((unpack('P', $__astroPHP_M, $t26)[1]) & 0xFFFFFFFF);
$l4 = $l6 & 255;
$t27 = ($l4 !== 10);
if ($t27) { break 1; }
$l4 = 2;
break 2;
} while (false);
do {
do {
$t28 = ($l4 === 35);
if ($t28) { break 1; }
$t29 = ($l4 === 82);
if ($t29) { break 2; }
C1867::f1867(1078912, 40, 1080308);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l4 = 0;
break 2;
} while (false);
$l4 = 1;
} while (false);
$l7 = $l4;
do {
$t30 = (((($l6 + 4294967291) & 0xFFFFFFFF) & 255) > 86);
if ($t30) { break 1; }
$t31 = $l1 + 298; if ($t31 < 0 || $t31 + 1 > $__astroPHP_N) __oob($t31);
$t32 = (((ord($__astroPHP_M[$t31])) & 1) === 0);
if ($t32) { break 1; }
C150::f150($l1, ($l12 & 0xFFFFFFFF), ((__shru64($l12, 32)) & 0xFFFFFFFF));
} while (false);
$t33 = $l1 + 292; if ($t33 < 0 || $t33 + 4 > $__astroPHP_N) __oob($t33);
$t34 = $l1 + 548; $t35 = unpack('V', $__astroPHP_M, $t33)[1]; if ($t34 < 0 || $t34 + 4 > $__astroPHP_N) __oob($t34);
$__astroPHP_M[$t34] = chr($t35 & 255); $__astroPHP_M[$t34 + 1] = chr(($t35 >> 8) & 255); $__astroPHP_M[$t34 + 2] = chr(($t35 >> 16) & 255); $__astroPHP_M[$t34 + 3] = chr(($t35 >> 24) & 255);
C151::f151(($l5 + 112) & 0xFFFFFFFF, $l1);
$t36 = $l5 + 112; if ($t36 < 0 || $t36 + 8 > $__astroPHP_N) __oob($t36);
$l12 = unpack('P', $__astroPHP_M, $t36)[1];
$t37 = $l5 + 120; if ($t37 < 0 || $t37 + 8 > $__astroPHP_N) __oob($t37);
$t38 = $l1 + 296; $t39 = unpack('P', $__astroPHP_M, $t37)[1]; if ($t38 < 0 || $t38 + 8 > $__astroPHP_N) __oob($t38);
__st64($__astroPHP_M, $t38, $t39);
$t40 = $l1 + 288; $t41 = $l12; if ($t40 < 0 || $t40 + 8 > $__astroPHP_N) __oob($t40);
__st64($__astroPHP_M, $t40, $t41);
do {
$t42 = $l3 + 16; if ($t42 < 0 || $t42 + 2 > $__astroPHP_N) __oob($t42);
$l6 = (ord($__astroPHP_M[$t42]) | (ord($__astroPHP_M[$t42 + 1]) << 8));
$t43 = (($l6 & 61438) === 0);
if ($t43) { break 1; }
C401::f401($l1, $l3, 1, 1);
} while (false);
$l4 = 32;
$t44 = C606::f606($l1, $l2, $l7, 1, $l6 & 1);
$l1 = $t44;
break 17;
} while (false);
do {
$t45 = $l1 + 296; if ($t45 < 0 || $t45 + 8 > $__astroPHP_N) __oob($t45);
$t46 = (((((((unpack('P', $__astroPHP_M, $t45)[1]) & 0xFFFFFFFF)) + 4294967291) & 0xFFFFFFFF) & 255) > 86);
if ($t46) { break 1; }
$t47 = $l1 + 298; if ($t47 < 0 || $t47 + 1 > $__astroPHP_N) __oob($t47);
$t48 = (((ord($__astroPHP_M[$t47])) & 1) === 0);
if ($t48) { break 1; }
$t49 = $l1 + 288; if ($t49 < 0 || $t49 + 8 > $__astroPHP_N) __oob($t49);
$l12 = unpack('P', $__astroPHP_M, $t49)[1];
C150::f150($l1, ($l12 & 0xFFFFFFFF), ((__shru64($l12, 32)) & 0xFFFFFFFF));
} while (false);
$t50 = $l1 + 292; if ($t50 < 0 || $t50 + 4 > $__astroPHP_N) __oob($t50);
$t51 = $l1 + 548; $t52 = unpack('V', $__astroPHP_M, $t50)[1]; if ($t51 < 0 || $t51 + 4 > $__astroPHP_N) __oob($t51);
$__astroPHP_M[$t51] = chr($t52 & 255); $__astroPHP_M[$t51 + 1] = chr(($t52 >> 8) & 255); $__astroPHP_M[$t51 + 2] = chr(($t52 >> 16) & 255); $__astroPHP_M[$t51 + 3] = chr(($t52 >> 24) & 255);
C151::f151(($l5 + 112) & 0xFFFFFFFF, $l1);
$t53 = $l5 + 112; if ($t53 < 0 || $t53 + 8 > $__astroPHP_N) __oob($t53);
$l12 = unpack('P', $__astroPHP_M, $t53)[1];
$t54 = $l5 + 120; if ($t54 < 0 || $t54 + 8 > $__astroPHP_N) __oob($t54);
$l13 = unpack('P', $__astroPHP_M, $t54)[1];
$t55 = $l1 + 296; $t56 = $l13; if ($t55 < 0 || $t55 + 8 > $__astroPHP_N) __oob($t55);
__st64($__astroPHP_M, $t55, $t56);
$t57 = $l1 + 288; $t58 = $l12; if ($t57 < 0 || $t57 + 8 > $__astroPHP_N) __oob($t57);
__st64($__astroPHP_M, $t57, $t58);
C537::f537(($l5 + 64) & 0xFFFFFFFF, $l1);
$t59 = $l1 + 552; if ($t59 < 0 || $t59 + 1 > $__astroPHP_N) __oob($t59);
$t60 = ord($__astroPHP_M[$t59]);
if ($t60) { break 5; }
$l4 = 0;
break 6;
} while (false);
$t61 = $l1 + 552; if ($t61 < 0 || $t61 + 1 > $__astroPHP_N) __oob($t61);
$t62 = ((ord($__astroPHP_M[$t61])) === 0);
if ($t62) { break 14; }
break 7;
} while (false);
$t63 = $l1 + 552; if ($t63 < 0 || $t63 + 1 > $__astroPHP_N) __oob($t63);
$t64 = ord($__astroPHP_M[$t63]);
if ($t64) { break 10; }
break 13;
} while (false);
$t65 = C217::f217($l1);
$t66 = ($t65 === 0);
if ($t66) { break 12; }
C483::f483($l1, 5);
C483::f483($l1, 75);
$t67 = $l1 + 296; if ($t67 < 0 || $t67 + 1 > $__astroPHP_N) __oob($t67);
C514::f514(($l5 + 112) & 0xFFFFFFFF, $l1, ord($__astroPHP_M[$t67]));
$t68 = $l5 + 120; if ($t68 < 0 || $t68 + 4 > $__astroPHP_N) __oob($t68);
$t69 = $l5 + 124; if ($t69 < 0 || $t69 + 4 > $__astroPHP_N) __oob($t69);
$t70 = $l1 + 548; if ($t70 < 0 || $t70 + 4 > $__astroPHP_N) __oob($t70);
$t71 = C806::f806(unpack('V', $__astroPHP_M, $t68)[1], unpack('V', $__astroPHP_M, $t69)[1], $l2, unpack('V', $__astroPHP_M, $t70)[1]);
C144::f144($l1, $t71);
$t72 = $l1 + 544; if ($t72 < 0 || $t72 + 4 > $__astroPHP_N) __oob($t72);
C1620::f1620(($l5 + 8) & 0xFFFFFFFF, unpack('V', $__astroPHP_M, $t72)[1]);
$t73 = $l5 + 8; if ($t73 < 0 || $t73 + 1 > $__astroPHP_N) __oob($t73);
$l4 = ord($__astroPHP_M[$t73]);
$t74 = $l5 + 12; if ($t74 < 0 || $t74 + 4 > $__astroPHP_N) __oob($t74);
$l1 = unpack('V', $__astroPHP_M, $t74)[1];
break 13;
} while (false);
$t75 = $l1 + 552; if ($t75 < 0 || $t75 + 1 > $__astroPHP_N) __oob($t75);
$t76 = ((ord($__astroPHP_M[$t75])) === 0);
if ($t76) { break 11; }
C739::f739(($l5 + 16) & 0xFFFFFFFF, $l1, $l2, $l3);
$l4 = 37;
$t77 = $l5 + 20; if ($t77 < 0 || $t77 + 4 > $__astroPHP_N) __oob($t77);
$l1 = unpack('V', $__astroPHP_M, $t77)[1];
break 12;
} while (false);
do {
$t78 = (((($l13 & 0xFFFFFFFF)) & 255) === 72);
if ($t78) { break 1; }
$l4 = 0;
break 2;
} while (false);
do {
do {
$t79 = $l1 + 296; if ($t79 < 0 || $t79 + 1 > $__astroPHP_N) __oob($t79);
$l4 = ord($__astroPHP_M[$t79]);
$t80 = (((($l4 + 4294967292) & 0xFFFFFFFF) & 255) > 87);
if ($t80) { break 1; }
$t81 = C212::f212($l4);
$t82 = ($t81 === 0);
if ($t82) { break 2; }
} while (false);
$l3 = $l4 & 255;
$t83 = ($l3 === 88);
if ($t83) { break 1; }
$l4 = 0;
$t84 = ($l3 !== 5);
if ($t84) { break 2; }
} while (false);
C537::f537(($l5 + 64) & 0xFFFFFFFF, $l1);
$l4 = 1;
} while (false);
C686::f686(($l5 + 24) & 0xFFFFFFFF, $l1, $l4, ($l5 + 64) & 0xFFFFFFFF, $l2);
$l4 = 40;
$t85 = $l5 + 28; if ($t85 < 0 || $t85 + 4 > $__astroPHP_N) __oob($t85);
$l1 = unpack('V', $__astroPHP_M, $t85)[1];
break 10;
} while (false);
$t86 = $l1 + 552; if ($t86 < 0 || $t86 + 1 > $__astroPHP_N) __oob($t86);
$t87 = ((ord($__astroPHP_M[$t86])) === 0);
if ($t87) { break 8; }
} while (false);
do {
$t88 = $l1 + 296; if ($t88 < 0 || $t88 + 8 > $__astroPHP_N) __oob($t88);
$l4 = ((unpack('P', $__astroPHP_M, $t88)[1]) & 0xFFFFFFFF);
$t89 = (($l4 & 255) !== 62);
if ($t89) { break 1; }
do {
$t90 = $l1 + 298; if ($t90 < 0 || $t90 + 1 > $__astroPHP_N) __oob($t90);
$t91 = ((ord($__astroPHP_M[$t90])) !== 1);
if ($t91) { break 1; }
$t92 = $l1 + 288; if ($t92 < 0 || $t92 + 8 > $__astroPHP_N) __oob($t92);
$l12 = unpack('P', $__astroPHP_M, $t92)[1];
C150::f150($l1, ($l12 & 0xFFFFFFFF), ((__shru64($l12, 32)) & 0xFFFFFFFF));
} while (false);
$t93 = $l1 + 292; if ($t93 < 0 || $t93 + 4 > $__astroPHP_N) __oob($t93);
$t94 = $l1 + 548; $t95 = unpack('V', $__astroPHP_M, $t93)[1]; if ($t94 < 0 || $t94 + 4 > $__astroPHP_N) __oob($t94);
$__astroPHP_M[$t94] = chr($t95 & 255); $__astroPHP_M[$t94 + 1] = chr(($t95 >> 8) & 255); $__astroPHP_M[$t94 + 2] = chr(($t95 >> 16) & 255); $__astroPHP_M[$t94 + 3] = chr(($t95 >> 24) & 255);
C151::f151(($l5 + 112) & 0xFFFFFFFF, $l1);
$t96 = $l5 + 112; if ($t96 < 0 || $t96 + 8 > $__astroPHP_N) __oob($t96);
$l12 = unpack('P', $__astroPHP_M, $t96)[1];
$t97 = $l5 + 120; if ($t97 < 0 || $t97 + 8 > $__astroPHP_N) __oob($t97);
$t98 = $l1 + 296; $t99 = unpack('P', $__astroPHP_M, $t97)[1]; if ($t98 < 0 || $t98 + 8 > $__astroPHP_N) __oob($t98);
__st64($__astroPHP_M, $t98, $t99);
$t100 = $l1 + 288; $t101 = $l12; if ($t100 < 0 || $t100 + 8 > $__astroPHP_N) __oob($t100);
__st64($__astroPHP_M, $t100, $t101);
break 6;
} while (false);
do {
$t102 = $l1 + 296; if ($t102 < 0 || $t102 + 1 > $__astroPHP_N) __oob($t102);
$t103 = ((ord($__astroPHP_M[$t102])) === 61);
if ($t103) { break 1; }
C149::f149($l1, 61);
} while (false);
do {
$t104 = $l1 + 298; if ($t104 < 0 || $t104 + 1 > $__astroPHP_N) __oob($t104);
$t105 = ((ord($__astroPHP_M[$t104])) !== 1);
if ($t105) { break 1; }
$t106 = $l1 + 288; if ($t106 < 0 || $t106 + 8 > $__astroPHP_N) __oob($t106);
$l12 = unpack('P', $__astroPHP_M, $t106)[1];
C150::f150($l1, ($l12 & 0xFFFFFFFF), ((__shru64($l12, 32)) & 0xFFFFFFFF));
} while (false);
$t107 = $l1 + 292; if ($t107 < 0 || $t107 + 4 > $__astroPHP_N) __oob($t107);
$t108 = $l1 + 548; $t109 = unpack('V', $__astroPHP_M, $t107)[1]; if ($t108 < 0 || $t108 + 4 > $__astroPHP_N) __oob($t108);
$__astroPHP_M[$t108] = chr($t109 & 255); $__astroPHP_M[$t108 + 1] = chr(($t109 >> 8) & 255); $__astroPHP_M[$t108 + 2] = chr(($t109 >> 16) & 255); $__astroPHP_M[$t108 + 3] = chr(($t109 >> 24) & 255);
C151::f151(($l5 + 112) & 0xFFFFFFFF, $l1);
$t110 = $l5 + 112; if ($t110 < 0 || $t110 + 8 > $__astroPHP_N) __oob($t110);
$l12 = unpack('P', $__astroPHP_M, $t110)[1];
$t111 = $l5 + 120; if ($t111 < 0 || $t111 + 8 > $__astroPHP_N) __oob($t111);
$l13 = unpack('P', $__astroPHP_M, $t111)[1];
$t112 = $l1 + 296; $t113 = $l13; if ($t112 < 0 || $t112 + 8 > $__astroPHP_N) __oob($t112);
__st64($__astroPHP_M, $t112, $t113);
$t114 = $l1 + 288; $t115 = $l12; if ($t114 < 0 || $t114 + 8 > $__astroPHP_N) __oob($t114);
__st64($__astroPHP_M, $t114, $t115);
$t116 = (((($l13 & 0xFFFFFFFF)) & 255) !== 160);
if ($t116) { break 5; }
$t117 = C807::f807($l1, $l2, $l3);
$l1 = $t117;
break 6;
} while (false);
$t118 = $l1 + 552; if ($t118 < 0 || $t118 + 1 > $__astroPHP_N) __oob($t118);
$t119 = ((ord($__astroPHP_M[$t118])) === 0);
if ($t119) { break 6; }
C808::f808(($l5 + 32) & 0xFFFFFFFF, $l1, $l2, $l3);
$l4 = 35;
$t120 = $l5 + 36; if ($t120 < 0 || $t120 + 4 > $__astroPHP_N) __oob($t120);
$l1 = unpack('V', $__astroPHP_M, $t120)[1];
break 7;
} while (false);
$t121 = C733::f733($l1);
$t122 = ($t121 === 0);
if ($t122) { break 5; }
C483::f483($l1, 75);
$t123 = $l1 + 296; if ($t123 < 0 || $t123 + 1 > $__astroPHP_N) __oob($t123);
C514::f514(($l5 + 112) & 0xFFFFFFFF, $l1, ord($__astroPHP_M[$t123]));
$t124 = $l5 + 120; if ($t124 < 0 || $t124 + 4 > $__astroPHP_N) __oob($t124);
$t125 = $l5 + 124; if ($t125 < 0 || $t125 + 4 > $__astroPHP_N) __oob($t125);
$t126 = $l1 + 548; if ($t126 < 0 || $t126 + 4 > $__astroPHP_N) __oob($t126);
$t127 = C806::f806(unpack('V', $__astroPHP_M, $t124)[1], unpack('V', $__astroPHP_M, $t125)[1], $l2, unpack('V', $__astroPHP_M, $t126)[1]);
C144::f144($l1, $t127);
$t128 = $l1 + 544; if ($t128 < 0 || $t128 + 4 > $__astroPHP_N) __oob($t128);
C1620::f1620(($l5 + 40) & 0xFFFFFFFF, unpack('V', $__astroPHP_M, $t128)[1]);
$t129 = $l5 + 40; if ($t129 < 0 || $t129 + 1 > $__astroPHP_N) __oob($t129);
$l4 = ord($__astroPHP_M[$t129]);
$t130 = $l5 + 44; if ($t130 < 0 || $t130 + 4 > $__astroPHP_N) __oob($t130);
$l1 = unpack('V', $__astroPHP_M, $t130)[1];
break 6;
} while (false);
$t131 = $l1 + 552; if ($t131 < 0 || $t131 + 1 > $__astroPHP_N) __oob($t131);
$t132 = ((ord($__astroPHP_M[$t131])) === 0);
if ($t132) { break 4; }
$l4 = 39;
$t133 = C809::f809($l1, $l2, $l3);
$l1 = $t133;
break 5;
} while (false);
do {
$t134 = $l1 + 296; if ($t134 < 0 || $t134 + 8 > $__astroPHP_N) __oob($t134);
$t135 = (((((((unpack('P', $__astroPHP_M, $t134)[1]) & 0xFFFFFFFF)) + 4294967291) & 0xFFFFFFFF) & 255) > 86);
if ($t135) { break 1; }
$t136 = $l1 + 298; if ($t136 < 0 || $t136 + 1 > $__astroPHP_N) __oob($t136);
$t137 = (((ord($__astroPHP_M[$t136])) & 1) === 0);
if ($t137) { break 1; }
$t138 = $l1 + 288; if ($t138 < 0 || $t138 + 8 > $__astroPHP_N) __oob($t138);
$l12 = unpack('P', $__astroPHP_M, $t138)[1];
C150::f150($l1, ($l12 & 0xFFFFFFFF), ((__shru64($l12, 32)) & 0xFFFFFFFF));
} while (false);
$t139 = $l1 + 292; if ($t139 < 0 || $t139 + 4 > $__astroPHP_N) __oob($t139);
$t140 = $l1 + 548; $t141 = unpack('V', $__astroPHP_M, $t139)[1]; if ($t140 < 0 || $t140 + 4 > $__astroPHP_N) __oob($t140);
$__astroPHP_M[$t140] = chr($t141 & 255); $__astroPHP_M[$t140 + 1] = chr(($t141 >> 8) & 255); $__astroPHP_M[$t140 + 2] = chr(($t141 >> 16) & 255); $__astroPHP_M[$t140 + 3] = chr(($t141 >> 24) & 255);
C151::f151(($l5 + 112) & 0xFFFFFFFF, $l1);
$t142 = $l5 + 112; if ($t142 < 0 || $t142 + 8 > $__astroPHP_N) __oob($t142);
$l12 = unpack('P', $__astroPHP_M, $t142)[1];
$t143 = $l5 + 120; if ($t143 < 0 || $t143 + 8 > $__astroPHP_N) __oob($t143);
$t144 = $l1 + 296; $t145 = unpack('P', $__astroPHP_M, $t143)[1]; if ($t144 < 0 || $t144 + 8 > $__astroPHP_N) __oob($t144);
__st64($__astroPHP_M, $t144, $t145);
$t146 = $l1 + 288; $t147 = $l12; if ($t146 < 0 || $t146 + 8 > $__astroPHP_N) __oob($t146);
__st64($__astroPHP_M, $t146, $t147);
C705::f705(($l5 + 48) & 0xFFFFFFFF, $l1, $l2, $l3);
$l4 = 36;
$t148 = $l5 + 52; if ($t148 < 0 || $t148 + 4 > $__astroPHP_N) __oob($t148);
$l1 = unpack('V', $__astroPHP_M, $t148)[1];
break 4;
} while (false);
$t149 = C810::f810($l1, $l2, (int)((($l4 & 255) === 62)), $l3);
$l1 = $t149;
} while (false);
$l4 = 38;
$l1 = $l1;
break 2;
} while (false);
do {
$t150 = C540::f540($l1);
$t151 = $t150;
if ($t151) { break 1; }
C138::f138($l1);
$t152 = $l1 + 544; if ($t152 < 0 || $t152 + 4 > $__astroPHP_N) __oob($t152);
C1620::f1620($l5, unpack('V', $__astroPHP_M, $t152)[1]);
$t153 = $l5; if ($t153 < 0 || $t153 + 1 > $__astroPHP_N) __oob($t153);
$l4 = ord($__astroPHP_M[$t153]);
$t154 = $l5 + 4; if ($t154 < 0 || $t154 + 4 > $__astroPHP_N) __oob($t154);
$l1 = unpack('V', $__astroPHP_M, $t154)[1];
break 2;
} while (false);
do {
do {
$t155 = $l3 + 16; if ($t155 < 0 || $t155 + 2 > $__astroPHP_N) __oob($t155);
$l4 = (ord($__astroPHP_M[$t155]) | (ord($__astroPHP_M[$t155 + 1]) << 8));
$t156 = $l4 & 1;
if ($t156) { break 1; }
$t157 = $l1 + 552; if ($t157 < 0 || $t157 + 1 > $__astroPHP_N) __oob($t157);
$t158 = ord($__astroPHP_M[$t157]);
if ($t158) { break 2; }
$t159 = $l1 + 288; if ($t159 < 0 || $t159 + 8 > $__astroPHP_N) __oob($t159);
$l12 = unpack('P', $__astroPHP_M, $t159)[1];
$l3 = ($l12 & 0xFFFFFFFF);
do {
$t160 = $l1 + 296; if ($t160 < 0 || $t160 + 8 > $__astroPHP_N) __oob($t160);
$l4 = ((unpack('P', $__astroPHP_M, $t160)[1]) & 0xFFFFFFFF);
$t161 = (($l4 & 255) !== 39);
if ($t161) { break 1; }
do {
$t162 = $l1 + 298; if ($t162 < 0 || $t162 + 1 > $__astroPHP_N) __oob($t162);
$t163 = ((ord($__astroPHP_M[$t162])) !== 1);
if ($t163) { break 1; }
C150::f150($l1, $l3, ((__shru64($l12, 32)) & 0xFFFFFFFF));
} while (false);
$t164 = $l1 + 292; if ($t164 < 0 || $t164 + 4 > $__astroPHP_N) __oob($t164);
$t165 = $l1 + 548; $t166 = unpack('V', $__astroPHP_M, $t164)[1]; if ($t165 < 0 || $t165 + 4 > $__astroPHP_N) __oob($t165);
$__astroPHP_M[$t165] = chr($t166 & 255); $__astroPHP_M[$t165 + 1] = chr(($t166 >> 8) & 255); $__astroPHP_M[$t165 + 2] = chr(($t166 >> 16) & 255); $__astroPHP_M[$t165 + 3] = chr(($t166 >> 24) & 255);
C151::f151(($l5 + 112) & 0xFFFFFFFF, $l1);
$t167 = $l5 + 112; if ($t167 < 0 || $t167 + 8 > $__astroPHP_N) __oob($t167);
$l12 = unpack('P', $__astroPHP_M, $t167)[1];
$t168 = $l5 + 120; if ($t168 < 0 || $t168 + 8 > $__astroPHP_N) __oob($t168);
$t169 = $l1 + 296; $t170 = unpack('P', $__astroPHP_M, $t168)[1]; if ($t169 < 0 || $t169 + 8 > $__astroPHP_N) __oob($t169);
__st64($__astroPHP_M, $t169, $t170);
$t171 = $l1 + 288; $t172 = $l12; if ($t171 < 0 || $t171 + 8 > $__astroPHP_N) __oob($t171);
__st64($__astroPHP_M, $t171, $t172);
} while (false);
do {
$t173 = $l1 + 296; if ($t173 < 0 || $t173 + 1 > $__astroPHP_N) __oob($t173);
$t174 = ((ord($__astroPHP_M[$t173])) === 22);
if ($t174) { break 1; }
C149::f149($l1, 22);
} while (false);
do {
$t175 = $l1 + 298; if ($t175 < 0 || $t175 + 1 > $__astroPHP_N) __oob($t175);
$t176 = ((ord($__astroPHP_M[$t175])) !== 1);
if ($t176) { break 1; }
$t177 = $l1 + 288; if ($t177 < 0 || $t177 + 8 > $__astroPHP_N) __oob($t177);
$l12 = unpack('P', $__astroPHP_M, $t177)[1];
C150::f150($l1, ($l12 & 0xFFFFFFFF), ((__shru64($l12, 32)) & 0xFFFFFFFF));
} while (false);
$t178 = $l1 + 292; if ($t178 < 0 || $t178 + 4 > $__astroPHP_N) __oob($t178);
$t179 = $l1 + 548; $t180 = unpack('V', $__astroPHP_M, $t178)[1]; if ($t179 < 0 || $t179 + 4 > $__astroPHP_N) __oob($t179);
$__astroPHP_M[$t179] = chr($t180 & 255); $__astroPHP_M[$t179 + 1] = chr(($t180 >> 8) & 255); $__astroPHP_M[$t179 + 2] = chr(($t180 >> 16) & 255); $__astroPHP_M[$t179 + 3] = chr(($t180 >> 24) & 255);
C151::f151(($l5 + 112) & 0xFFFFFFFF, $l1);
$t181 = $l5 + 112; if ($t181 < 0 || $t181 + 8 > $__astroPHP_N) __oob($t181);
$l12 = unpack('P', $__astroPHP_M, $t181)[1];
$t182 = $l5 + 120; if ($t182 < 0 || $t182 + 8 > $__astroPHP_N) __oob($t182);
$l13 = unpack('P', $__astroPHP_M, $t182)[1];
$t183 = $l1 + 296; $t184 = $l13; if ($t183 < 0 || $t183 + 8 > $__astroPHP_N) __oob($t183);
__st64($__astroPHP_M, $t183, $t184);
$t185 = $l1 + 288; $t186 = $l12; if ($t185 < 0 || $t185 + 8 > $__astroPHP_N) __oob($t185);
__st64($__astroPHP_M, $t185, $t186);
do {
$l2 = (($l13 & 0xFFFFFFFF)) & 255;
$t187 = ($l2 !== 143);
if ($t187) { break 1; }
$t188 = $l1 + 548; $t189 = __shru64($l12, 32); if ($t188 < 0 || $t188 + 4 > $__astroPHP_N) __oob($t188);
$__astroPHP_M[$t188] = chr($t189 & 255); $__astroPHP_M[$t188 + 1] = chr(($t189 >> 8) & 255); $__astroPHP_M[$t188 + 2] = chr(($t189 >> 16) & 255); $__astroPHP_M[$t188 + 3] = chr(($t189 >> 24) & 255);
C151::f151(($l5 + 112) & 0xFFFFFFFF, $l1);
$t190 = $l5 + 112; if ($t190 < 0 || $t190 + 8 > $__astroPHP_N) __oob($t190);
$l12 = unpack('P', $__astroPHP_M, $t190)[1];
$t191 = $l5 + 120; if ($t191 < 0 || $t191 + 8 > $__astroPHP_N) __oob($t191);
$t192 = $l1 + 296; $t193 = unpack('P', $__astroPHP_M, $t191)[1]; if ($t192 < 0 || $t192 + 8 > $__astroPHP_N) __oob($t192);
__st64($__astroPHP_M, $t192, $t193);
$t194 = $l1 + 288; $t195 = $l12; if ($t194 < 0 || $t194 + 8 > $__astroPHP_N) __oob($t194);
__st64($__astroPHP_M, $t194, $t195);
} while (false);
$l6 = (int)((($l4 & 255) === 39));
$l2 = (int)(($l2 === 143));
C541::f541(($l5 + 112) & 0xFFFFFFFF, $l1, 3, $l6, $l2);
$t196 = $l5 + 108; $t197 = 0; if ($t196 < 0 || $t196 + 2 > $__astroPHP_N) __oob($t196);
$__astroPHP_M[$t196] = chr($t197 & 255); $__astroPHP_M[$t196 + 1] = chr(($t197 >> 8) & 255);
$t198 = $l5 + 92; $t199 = 0; if ($t198 < 0 || $t198 + 4 > $__astroPHP_N) __oob($t198);
$__astroPHP_M[$t198] = chr($t199 & 255); $__astroPHP_M[$t198 + 1] = chr(($t199 >> 8) & 255); $__astroPHP_M[$t198 + 2] = chr(($t199 >> 16) & 255); $__astroPHP_M[$t198 + 3] = chr(($t199 >> 24) & 255);
$l4 = 33;
$t200 = C542::f542($l1, $l3, ($l5 + 112) & 0xFFFFFFFF, $l6, $l2, 3, 0, ($l5 + 92) & 0xFFFFFFFF);
$l1 = $t200;
break 3;
} while (false);
do {
$t201 = $l1 + 296; if ($t201 < 0 || $t201 + 1 > $__astroPHP_N) __oob($t201);
$t202 = ((ord($__astroPHP_M[$t201])) === 22);
if ($t202) { break 1; }
C149::f149($l1, 22);
} while (false);
$l4 = $l4 & 256;
do {
$t203 = $l1 + 298; if ($t203 < 0 || $t203 + 1 > $__astroPHP_N) __oob($t203);
$t204 = ((ord($__astroPHP_M[$t203])) !== 1);
if ($t204) { break 1; }
$t205 = $l1 + 288; if ($t205 < 0 || $t205 + 8 > $__astroPHP_N) __oob($t205);
$l12 = unpack('P', $__astroPHP_M, $t205)[1];
C150::f150($l1, ($l12 & 0xFFFFFFFF), ((__shru64($l12, 32)) & 0xFFFFFFFF));
} while (false);
$t206 = $l1 + 292; if ($t206 < 0 || $t206 + 4 > $__astroPHP_N) __oob($t206);
$t207 = $l1 + 548; $t208 = unpack('V', $__astroPHP_M, $t206)[1]; if ($t207 < 0 || $t207 + 4 > $__astroPHP_N) __oob($t207);
$__astroPHP_M[$t207] = chr($t208 & 255); $__astroPHP_M[$t207 + 1] = chr(($t208 >> 8) & 255); $__astroPHP_M[$t207 + 2] = chr(($t208 >> 16) & 255); $__astroPHP_M[$t207 + 3] = chr(($t208 >> 24) & 255);
C151::f151(($l5 + 112) & 0xFFFFFFFF, $l1);
$t209 = $l5 + 112; if ($t209 < 0 || $t209 + 8 > $__astroPHP_N) __oob($t209);
$l12 = unpack('P', $__astroPHP_M, $t209)[1];
$t210 = $l5 + 120; if ($t210 < 0 || $t210 + 8 > $__astroPHP_N) __oob($t210);
$t211 = $l1 + 296; $t212 = unpack('P', $__astroPHP_M, $t210)[1]; if ($t211 < 0 || $t211 + 8 > $__astroPHP_N) __oob($t211);
__st64($__astroPHP_M, $t211, $t212);
$t213 = $l1 + 288; $t214 = $l12; if ($t213 < 0 || $t213 + 8 > $__astroPHP_N) __oob($t213);
__st64($__astroPHP_M, $t213, $t214);
$l6 = (int)(($l4 !== 0));
C541::f541(($l5 + 112) & 0xFFFFFFFF, $l1, 6, $l6, 0);
$l4 = 33;
$t215 = C542::f542($l1, $l2, ($l5 + 112) & 0xFFFFFFFF, $l6, 0, 6, 0, $l3);
$l1 = $t215;
break 2;
} while (false);
do {
$t216 = $l1 + 296; if ($t216 < 0 || $t216 + 1 > $__astroPHP_N) __oob($t216);
$t217 = ((ord($__astroPHP_M[$t216])) === 22);
if ($t217) { break 1; }
C149::f149($l1, 22);
} while (false);
do {
$t218 = $l1 + 298; if ($t218 < 0 || $t218 + 1 > $__astroPHP_N) __oob($t218);
$t219 = ((ord($__astroPHP_M[$t218])) !== 1);
if ($t219) { break 1; }
$t220 = $l1 + 288; if ($t220 < 0 || $t220 + 8 > $__astroPHP_N) __oob($t220);
$l12 = unpack('P', $__astroPHP_M, $t220)[1];
C150::f150($l1, ($l12 & 0xFFFFFFFF), ((__shru64($l12, 32)) & 0xFFFFFFFF));
} while (false);
$l4 = $l4 & 256;
$t221 = $l1 + 292; if ($t221 < 0 || $t221 + 4 > $__astroPHP_N) __oob($t221);
$t222 = $l1 + 548; $t223 = unpack('V', $__astroPHP_M, $t221)[1]; if ($t222 < 0 || $t222 + 4 > $__astroPHP_N) __oob($t222);
$__astroPHP_M[$t222] = chr($t223 & 255); $__astroPHP_M[$t222 + 1] = chr(($t223 >> 8) & 255); $__astroPHP_M[$t222 + 2] = chr(($t223 >> 16) & 255); $__astroPHP_M[$t222 + 3] = chr(($t223 >> 24) & 255);
C151::f151(($l5 + 112) & 0xFFFFFFFF, $l1);
$t224 = $l5 + 112; if ($t224 < 0 || $t224 + 8 > $__astroPHP_N) __oob($t224);
$l12 = unpack('P', $__astroPHP_M, $t224)[1];
$t225 = $l5 + 120; if ($t225 < 0 || $t225 + 8 > $__astroPHP_N) __oob($t225);
$l13 = unpack('P', $__astroPHP_M, $t225)[1];
$t226 = $l1 + 296; $t227 = $l13; if ($t226 < 0 || $t226 + 8 > $__astroPHP_N) __oob($t226);
__st64($__astroPHP_M, $t226, $t227);
$t228 = $l1 + 288; $t229 = $l12; if ($t228 < 0 || $t228 + 8 > $__astroPHP_N) __oob($t228);
__st64($__astroPHP_M, $t228, $t229);
do {
$l6 = (($l13 & 0xFFFFFFFF)) & 255;
$t230 = ($l6 !== 143);
if ($t230) { break 1; }
$t231 = $l1 + 548; $t232 = __shru64($l12, 32); if ($t231 < 0 || $t231 + 4 > $__astroPHP_N) __oob($t231);
$__astroPHP_M[$t231] = chr($t232 & 255); $__astroPHP_M[$t231 + 1] = chr(($t232 >> 8) & 255); $__astroPHP_M[$t231 + 2] = chr(($t232 >> 16) & 255); $__astroPHP_M[$t231 + 3] = chr(($t232 >> 24) & 255);
C151::f151(($l5 + 112) & 0xFFFFFFFF, $l1);
$t233 = $l5 + 112; if ($t233 < 0 || $t233 + 8 > $__astroPHP_N) __oob($t233);
$l12 = unpack('P', $__astroPHP_M, $t233)[1];
$t234 = $l5 + 120; if ($t234 < 0 || $t234 + 8 > $__astroPHP_N) __oob($t234);
$t235 = $l1 + 296; $t236 = unpack('P', $__astroPHP_M, $t234)[1]; if ($t235 < 0 || $t235 + 8 > $__astroPHP_N) __oob($t235);
__st64($__astroPHP_M, $t235, $t236);
$t237 = $l1 + 288; $t238 = $l12; if ($t237 < 0 || $t237 + 8 > $__astroPHP_N) __oob($t237);
__st64($__astroPHP_M, $t237, $t238);
} while (false);
$l7 = (int)(($l4 !== 0));
$l6 = (int)(($l6 === 143));
C541::f541(($l5 + 112) & 0xFFFFFFFF, $l1, 3, $l7, $l6);
$l4 = 33;
$t239 = C542::f542($l1, $l2, ($l5 + 112) & 0xFFFFFFFF, $l7, $l6, 3, 0, $l3);
$l1 = $t239;
} while (false);
$t240 = $l0; $t241 = $l4; if ($t240 < 0 || $t240 + 1 > $__astroPHP_N) __oob($t240);
$__astroPHP_M[$t240] = chr($t241 & 255);
$t242 = $l0 + 4; $t243 = $l1; if ($t242 < 0 || $t242 + 4 > $__astroPHP_N) __oob($t242);
$__astroPHP_M[$t242] = chr($t243 & 255); $__astroPHP_M[$t242 + 1] = chr(($t243 >> 8) & 255); $__astroPHP_M[$t242 + 2] = chr(($t243 >> 16) & 255); $__astroPHP_M[$t242 + 3] = chr(($t243 >> 24) & 255);
$__astroPHP_G0 = ($l5 + 144) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
