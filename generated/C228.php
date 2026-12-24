<?php
namespace AstroPHP\Internal\Generated;
final class C228 {
public static function f228($l0) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l1 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l1;
do {
do {
do {
do {
do {
do {
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
$t0 = $l0 + 288; if ($t0 < 0 || $t0 + 8 > $__astroPHP_N) __oob($t0);
$l4 = unpack('P', $__astroPHP_M, $t0)[1];
$l2 = 0;
do {
do {
do {
do {
do {
do {
do {
$t1 = $l0 + 296; if ($t1 < 0 || $t1 + 8 > $__astroPHP_N) __oob($t1);
$l3 = ((unpack('P', $__astroPHP_M, $t1)[1]) & 0xFFFFFFFF);
$t2 = (($l3 & 255) + 4294967287) & 0xFFFFFFFF;
if ($t2 === 0) { break 9; } elseif ($t2 === 1) { break 9; } elseif ($t2 === 2) { break 15; } elseif ($t2 === 3) { break 15; } elseif ($t2 === 4) { break 15; } elseif ($t2 === 5) { break 15; } elseif ($t2 === 6) { break 15; } elseif ($t2 === 7) { break 15; } elseif ($t2 === 8) { break 9; } elseif ($t2 === 9) { break 1; } elseif ($t2 === 10) { break 15; } elseif ($t2 === 11) { break 15; } elseif ($t2 === 12) { break 15; } elseif ($t2 === 13) { break 9; } elseif ($t2 === 14) { break 15; } elseif ($t2 === 15) { break 2; } elseif ($t2 === 16) { break 15; } elseif ($t2 === 17) { break 15; } elseif ($t2 === 18) { break 15; } elseif ($t2 === 19) { break 15; } elseif ($t2 === 20) { break 15; } elseif ($t2 === 21) { break 15; } elseif ($t2 === 22) { break 15; } elseif ($t2 === 23) { break 15; } elseif ($t2 === 24) { break 15; } elseif ($t2 === 25) { break 15; } elseif ($t2 === 26) { break 9; } elseif ($t2 === 27) { break 15; } elseif ($t2 === 28) { break 15; } elseif ($t2 === 29) { break 15; } elseif ($t2 === 30) { break 3; } elseif ($t2 === 31) { break 15; } elseif ($t2 === 32) { break 15; } elseif ($t2 === 33) { break 15; } elseif ($t2 === 34) { break 15; } elseif ($t2 === 35) { break 15; } elseif ($t2 === 36) { break 15; } elseif ($t2 === 37) { break 3; } elseif ($t2 === 38) { break 15; } elseif ($t2 === 39) { break 15; } elseif ($t2 === 40) { break 3; } elseif ($t2 === 41) { break 15; } elseif ($t2 === 42) { break 15; } elseif ($t2 === 43) { break 15; } elseif ($t2 === 44) { break 15; } elseif ($t2 === 45) { break 15; } elseif ($t2 === 46) { break 15; } elseif ($t2 === 47) { break 3; } elseif ($t2 === 48) { break 15; } elseif ($t2 === 49) { break 15; } elseif ($t2 === 50) { break 15; } elseif ($t2 === 51) { break 15; } elseif ($t2 === 52) { break 4; } elseif ($t2 === 53) { break 4; } elseif ($t2 === 54) { break 15; } elseif ($t2 === 55) { break 15; } elseif ($t2 === 56) { break 3; } elseif ($t2 === 57) { break 15; } elseif ($t2 === 58) { break 15; } elseif ($t2 === 59) { break 15; } elseif ($t2 === 60) { break 15; } elseif ($t2 === 61) { break 15; } elseif ($t2 === 62) { break 15; } elseif ($t2 === 63) { break 5; } elseif ($t2 === 64) { break 15; } elseif ($t2 === 65) { break 15; } elseif ($t2 === 66) { break 15; } elseif ($t2 === 67) { break 15; } elseif ($t2 === 68) { break 6; } elseif ($t2 === 69) { break 15; } elseif ($t2 === 70) { break 15; } elseif ($t2 === 71) { break 15; } elseif ($t2 === 72) { break 5; } elseif ($t2 === 73) { break 9; } elseif ($t2 === 74) { break 15; } elseif ($t2 === 75) { break 3; } elseif ($t2 === 76) { break 3; } elseif ($t2 === 77) { break 3; } elseif ($t2 === 78) { break 7; } else { break 15; }
} while (false);
do {
$t3 = (((($l3 + 4294967291) & 0xFFFFFFFF) & 255) > 86);
if ($t3) { break 1; }
$t4 = $l0 + 298; if ($t4 < 0 || $t4 + 1 > $__astroPHP_N) __oob($t4);
$t5 = (((ord($__astroPHP_M[$t4])) & 1) === 0);
if ($t5) { break 1; }
C150::f150($l0, ($l4 & 0xFFFFFFFF), ((__shru64($l4, 32)) & 0xFFFFFFFF));
} while (false);
$t6 = $l0 + 292; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$t7 = $l0 + 548; $t8 = unpack('V', $__astroPHP_M, $t6)[1]; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$__astroPHP_M[$t7] = chr($t8 & 255); $__astroPHP_M[$t7 + 1] = chr(($t8 >> 8) & 255); $__astroPHP_M[$t7 + 2] = chr(($t8 >> 16) & 255); $__astroPHP_M[$t7 + 3] = chr(($t8 >> 24) & 255);
C151::f151($l1, $l0);
$t9 = $l1; if ($t9 < 0 || $t9 + 8 > $__astroPHP_N) __oob($t9);
$l4 = unpack('P', $__astroPHP_M, $t9)[1];
$t10 = $l1 + 8; if ($t10 < 0 || $t10 + 8 > $__astroPHP_N) __oob($t10);
$l5 = unpack('P', $__astroPHP_M, $t10)[1];
$t11 = $l0 + 296; $t12 = $l5; if ($t11 < 0 || $t11 + 8 > $__astroPHP_N) __oob($t11);
__st64($__astroPHP_M, $t11, $t12);
$t13 = $l0 + 288; $t14 = $l4; if ($t13 < 0 || $t13 + 8 > $__astroPHP_N) __oob($t13);
__st64($__astroPHP_M, $t13, $t14);
do {
$t15 = (((($l5 & 0xFFFFFFFF)) & 255) !== 72);
if ($t15) { break 1; }
do {
$t16 = $l0 + 298; if ($t16 < 0 || $t16 + 1 > $__astroPHP_N) __oob($t16);
$t17 = ((ord($__astroPHP_M[$t16])) !== 1);
if ($t17) { break 1; }
C150::f150($l0, ($l4 & 0xFFFFFFFF), ((__shru64($l4, 32)) & 0xFFFFFFFF));
} while (false);
$t18 = $l0 + 292; if ($t18 < 0 || $t18 + 4 > $__astroPHP_N) __oob($t18);
$t19 = $l0 + 548; $t20 = unpack('V', $__astroPHP_M, $t18)[1]; if ($t19 < 0 || $t19 + 4 > $__astroPHP_N) __oob($t19);
$__astroPHP_M[$t19] = chr($t20 & 255); $__astroPHP_M[$t19 + 1] = chr(($t20 >> 8) & 255); $__astroPHP_M[$t19 + 2] = chr(($t20 >> 16) & 255); $__astroPHP_M[$t19 + 3] = chr(($t20 >> 24) & 255);
C151::f151($l1, $l0);
$t21 = $l1; if ($t21 < 0 || $t21 + 8 > $__astroPHP_N) __oob($t21);
$l4 = unpack('P', $__astroPHP_M, $t21)[1];
$t22 = $l1 + 8; if ($t22 < 0 || $t22 + 8 > $__astroPHP_N) __oob($t22);
$t23 = $l0 + 296; $t24 = unpack('P', $__astroPHP_M, $t22)[1]; if ($t23 < 0 || $t23 + 8 > $__astroPHP_N) __oob($t23);
__st64($__astroPHP_M, $t23, $t24);
$t25 = $l0 + 288; $t26 = $l4; if ($t25 < 0 || $t25 + 8 > $__astroPHP_N) __oob($t25);
__st64($__astroPHP_M, $t25, $t26);
} while (false);
do {
$t27 = $l0 + 296; if ($t27 < 0 || $t27 + 1 > $__astroPHP_N) __oob($t27);
$l3 = ord($__astroPHP_M[$t27]);
$t28 = (__s32($l3) > __s32(102));
if ($t28) { break 1; }
do {
$t29 = ($l3 !== 13);
if ($t29) { break 1; }
$l2 = 1;
break 16;
} while (false);
$l2 = 1;
$t30 = ($l3 !== 50);
if ($t30) { continue 8; }
break 15;
} while (false);
$l2 = 1;
do {
$t31 = ($l3 + 4294967193) & 0xFFFFFFFF;
if ($t31 === 0) { break 15; } elseif ($t31 === 1) { continue 8; } elseif ($t31 === 2) { continue 8; } elseif ($t31 === 3) { continue 8; } elseif ($t31 === 4) { continue 8; } elseif ($t31 === 5) { continue 8; } elseif ($t31 === 6) { break 15; } else { break 1; }
} while (false);
do {
$t32 = ($l3 !== 143);
if ($t32) { break 1; }
$l2 = 1;
break 15;
} while (false);
$l2 = 1;
$t33 = ($l3 !== 168);
if ($t33) { continue 7; }
break 14;
} while (false);
do {
$t34 = (((($l3 + 4294967291) & 0xFFFFFFFF) & 255) > 86);
if ($t34) { break 1; }
$t35 = $l0 + 298; if ($t35 < 0 || $t35 + 1 > $__astroPHP_N) __oob($t35);
$t36 = (((ord($__astroPHP_M[$t35])) & 1) === 0);
if ($t36) { break 1; }
C150::f150($l0, ($l4 & 0xFFFFFFFF), ((__shru64($l4, 32)) & 0xFFFFFFFF));
} while (false);
$t37 = $l0 + 292; if ($t37 < 0 || $t37 + 4 > $__astroPHP_N) __oob($t37);
$t38 = $l0 + 548; $t39 = unpack('V', $__astroPHP_M, $t37)[1]; if ($t38 < 0 || $t38 + 4 > $__astroPHP_N) __oob($t38);
$__astroPHP_M[$t38] = chr($t39 & 255); $__astroPHP_M[$t38 + 1] = chr(($t39 >> 8) & 255); $__astroPHP_M[$t38 + 2] = chr(($t39 >> 16) & 255); $__astroPHP_M[$t38 + 3] = chr(($t39 >> 24) & 255);
C151::f151($l1, $l0);
$t40 = $l1; if ($t40 < 0 || $t40 + 8 > $__astroPHP_N) __oob($t40);
$l4 = unpack('P', $__astroPHP_M, $t40)[1];
$t41 = $l1 + 8; if ($t41 < 0 || $t41 + 8 > $__astroPHP_N) __oob($t41);
$l5 = unpack('P', $__astroPHP_M, $t41)[1];
$t42 = $l0 + 296; $t43 = $l5; if ($t42 < 0 || $t42 + 8 > $__astroPHP_N) __oob($t42);
__st64($__astroPHP_M, $t42, $t43);
$t44 = $l0 + 288; $t45 = $l4; if ($t44 < 0 || $t44 + 8 > $__astroPHP_N) __oob($t44);
__st64($__astroPHP_M, $t44, $t45);
$l2 = 1;
$l0 = ($l5 & 0xFFFFFFFF);
$l3 = $l0 & 255;
$t46 = ($l3 + 4294967153) & 0xFFFFFFFF;
if ($t46 === 0) { break 13; } elseif ($t46 === 1) { break 9; } elseif ($t46 === 2) { break 9; } elseif ($t46 === 3) { break 9; } elseif ($t46 === 4) { break 9; } elseif ($t46 === 5) { break 9; } elseif ($t46 === 6) { break 9; } elseif ($t46 === 7) { break 9; } elseif ($t46 === 8) { break 9; } elseif ($t46 === 9) { break 9; } elseif ($t46 === 10) { break 9; } elseif ($t46 === 11) { break 9; } elseif ($t46 === 12) { break 9; } elseif ($t46 === 13) { break 9; } elseif ($t46 === 14) { break 9; } elseif ($t46 === 15) { break 9; } elseif ($t46 === 16) { break 9; } elseif ($t46 === 17) { break 13; } else { break 8; }
} while (false);
do {
$t47 = (((($l3 + 4294967291) & 0xFFFFFFFF) & 255) > 86);
if ($t47) { break 1; }
$t48 = $l0 + 298; if ($t48 < 0 || $t48 + 1 > $__astroPHP_N) __oob($t48);
$t49 = (((ord($__astroPHP_M[$t48])) & 1) === 0);
if ($t49) { break 1; }
C150::f150($l0, ($l4 & 0xFFFFFFFF), ((__shru64($l4, 32)) & 0xFFFFFFFF));
} while (false);
$t50 = $l0 + 292; if ($t50 < 0 || $t50 + 4 > $__astroPHP_N) __oob($t50);
$t51 = $l0 + 548; $t52 = unpack('V', $__astroPHP_M, $t50)[1]; if ($t51 < 0 || $t51 + 4 > $__astroPHP_N) __oob($t51);
$__astroPHP_M[$t51] = chr($t52 & 255); $__astroPHP_M[$t51 + 1] = chr(($t52 >> 8) & 255); $__astroPHP_M[$t51 + 2] = chr(($t52 >> 16) & 255); $__astroPHP_M[$t51 + 3] = chr(($t52 >> 24) & 255);
C151::f151($l1, $l0);
$t53 = $l1; if ($t53 < 0 || $t53 + 8 > $__astroPHP_N) __oob($t53);
$l4 = unpack('P', $__astroPHP_M, $t53)[1];
$t54 = $l1 + 8; if ($t54 < 0 || $t54 + 8 > $__astroPHP_N) __oob($t54);
$l5 = unpack('P', $__astroPHP_M, $t54)[1];
$t55 = $l0 + 296; $t56 = $l5; if ($t55 < 0 || $t55 + 8 > $__astroPHP_N) __oob($t55);
__st64($__astroPHP_M, $t55, $t56);
$t57 = $l0 + 288; $t58 = $l4; if ($t57 < 0 || $t57 + 8 > $__astroPHP_N) __oob($t57);
__st64($__astroPHP_M, $t57, $t58);
$l2 = 0;
$t59 = (($l5 & 256) === 0);
if ($t59) { continue 5; }
break 12;
} while (false);
do {
$t60 = (((($l3 + 4294967291) & 0xFFFFFFFF) & 255) > 86);
if ($t60) { break 1; }
$t61 = $l0 + 298; if ($t61 < 0 || $t61 + 1 > $__astroPHP_N) __oob($t61);
$t62 = (((ord($__astroPHP_M[$t61])) & 1) === 0);
if ($t62) { break 1; }
C150::f150($l0, ($l4 & 0xFFFFFFFF), ((__shru64($l4, 32)) & 0xFFFFFFFF));
} while (false);
$t63 = $l0 + 292; if ($t63 < 0 || $t63 + 4 > $__astroPHP_N) __oob($t63);
$t64 = $l0 + 548; $t65 = unpack('V', $__astroPHP_M, $t63)[1]; if ($t64 < 0 || $t64 + 4 > $__astroPHP_N) __oob($t64);
$__astroPHP_M[$t64] = chr($t65 & 255); $__astroPHP_M[$t64 + 1] = chr(($t65 >> 8) & 255); $__astroPHP_M[$t64 + 2] = chr(($t65 >> 16) & 255); $__astroPHP_M[$t64 + 3] = chr(($t65 >> 24) & 255);
C151::f151($l1, $l0);
$t66 = $l1; if ($t66 < 0 || $t66 + 8 > $__astroPHP_N) __oob($t66);
$l5 = unpack('P', $__astroPHP_M, $t66)[1];
$t67 = $l1 + 8; if ($t67 < 0 || $t67 + 8 > $__astroPHP_N) __oob($t67);
$l4 = unpack('P', $__astroPHP_M, $t67)[1];
$t68 = $l0 + 296; $t69 = $l4; if ($t68 < 0 || $t68 + 8 > $__astroPHP_N) __oob($t68);
__st64($__astroPHP_M, $t68, $t69);
$t70 = $l0 + 288; $t71 = $l5; if ($t70 < 0 || $t70 + 8 > $__astroPHP_N) __oob($t70);
__st64($__astroPHP_M, $t70, $t71);
$t72 = (($l4 & 256) === 0);
if ($t72) { break 8; }
$l2 = 0;
break 11;
} while (false);
do {
$t73 = (((($l3 + 4294967291) & 0xFFFFFFFF) & 255) > 86);
if ($t73) { break 1; }
$t74 = $l0 + 298; if ($t74 < 0 || $t74 + 1 > $__astroPHP_N) __oob($t74);
$t75 = (((ord($__astroPHP_M[$t74])) & 1) === 0);
if ($t75) { break 1; }
C150::f150($l0, ($l4 & 0xFFFFFFFF), ((__shru64($l4, 32)) & 0xFFFFFFFF));
} while (false);
$t76 = $l0 + 292; if ($t76 < 0 || $t76 + 4 > $__astroPHP_N) __oob($t76);
$t77 = $l0 + 548; $t78 = unpack('V', $__astroPHP_M, $t76)[1]; if ($t77 < 0 || $t77 + 4 > $__astroPHP_N) __oob($t77);
$__astroPHP_M[$t77] = chr($t78 & 255); $__astroPHP_M[$t77 + 1] = chr(($t78 >> 8) & 255); $__astroPHP_M[$t77 + 2] = chr(($t78 >> 16) & 255); $__astroPHP_M[$t77 + 3] = chr(($t78 >> 24) & 255);
C151::f151($l1, $l0);
$t79 = $l1; if ($t79 < 0 || $t79 + 8 > $__astroPHP_N) __oob($t79);
$l5 = unpack('P', $__astroPHP_M, $t79)[1];
$t80 = $l1 + 8; if ($t80 < 0 || $t80 + 8 > $__astroPHP_N) __oob($t80);
$l4 = unpack('P', $__astroPHP_M, $t80)[1];
$t81 = $l0 + 296; $t82 = $l4; if ($t81 < 0 || $t81 + 8 > $__astroPHP_N) __oob($t81);
__st64($__astroPHP_M, $t81, $t82);
$t83 = $l0 + 288; $t84 = $l5; if ($t83 < 0 || $t83 + 8 > $__astroPHP_N) __oob($t83);
__st64($__astroPHP_M, $t83, $t84);
do {
do {
$l0 = ($l4 & 0xFFFFFFFF);
$t85 = (((($l0 + 4294967292) & 0xFFFFFFFF) & 255) > 87);
if ($t85) { break 1; }
$t86 = C212::f212($l0);
$t87 = ($t86 === 0);
if ($t87) { break 2; }
} while (false);
$l0 = $l0 & 255;
$t88 = ($l0 === 5);
if ($t88) { break 1; }
$l2 = 0;
$t89 = ($l0 !== 88);
if ($t89) { break 11; }
} while (false);
$l2 = (int)((($l4 & 256) === 0));
break 10;
} while (false);
do {
$t90 = (((($l3 + 4294967291) & 0xFFFFFFFF) & 255) > 86);
if ($t90) { break 1; }
$t91 = $l0 + 298; if ($t91 < 0 || $t91 + 1 > $__astroPHP_N) __oob($t91);
$t92 = (((ord($__astroPHP_M[$t91])) & 1) === 0);
if ($t92) { break 1; }
C150::f150($l0, ($l4 & 0xFFFFFFFF), ((__shru64($l4, 32)) & 0xFFFFFFFF));
} while (false);
$t93 = $l0 + 292; if ($t93 < 0 || $t93 + 4 > $__astroPHP_N) __oob($t93);
$t94 = $l0 + 548; $t95 = unpack('V', $__astroPHP_M, $t93)[1]; if ($t94 < 0 || $t94 + 4 > $__astroPHP_N) __oob($t94);
$__astroPHP_M[$t94] = chr($t95 & 255); $__astroPHP_M[$t94 + 1] = chr(($t95 >> 8) & 255); $__astroPHP_M[$t94 + 2] = chr(($t95 >> 16) & 255); $__astroPHP_M[$t94 + 3] = chr(($t95 >> 24) & 255);
C151::f151($l1, $l0);
$t96 = $l1; if ($t96 < 0 || $t96 + 8 > $__astroPHP_N) __oob($t96);
$l4 = unpack('P', $__astroPHP_M, $t96)[1];
$t97 = $l1 + 8; if ($t97 < 0 || $t97 + 8 > $__astroPHP_N) __oob($t97);
$l5 = unpack('P', $__astroPHP_M, $t97)[1];
$t98 = $l0 + 296; $t99 = $l5; if ($t98 < 0 || $t98 + 8 > $__astroPHP_N) __oob($t98);
__st64($__astroPHP_M, $t98, $t99);
$t100 = $l0 + 288; $t101 = $l4; if ($t100 < 0 || $t100 + 8 > $__astroPHP_N) __oob($t100);
__st64($__astroPHP_M, $t100, $t101);
$l2 = 0;
$l0 = (($l5 & 0xFFFFFFFF)) & 255;
$t102 = ($l0 + 4294967292) & 0xFFFFFFFF;
if ($t102 === 0) { break 8; } elseif ($t102 === 1) { break 9; } elseif ($t102 === 2) { break 9; } elseif ($t102 === 3) { break 9; } elseif ($t102 === 4) { break 9; } elseif ($t102 === 5) { break 9; } elseif ($t102 === 6) { break 9; } elseif ($t102 === 7) { break 9; } elseif ($t102 === 8) { break 9; } elseif ($t102 === 9) { break 9; } elseif ($t102 === 10) { break 9; } elseif ($t102 === 11) { break 9; } elseif ($t102 === 12) { break 9; } elseif ($t102 === 13) { break 9; } elseif ($t102 === 14) { break 8; } else { break 7; }
} while (false);
do {
$t103 = (((($l3 + 4294967291) & 0xFFFFFFFF) & 255) > 86);
if ($t103) { break 1; }
$t104 = $l0 + 298; if ($t104 < 0 || $t104 + 1 > $__astroPHP_N) __oob($t104);
$t105 = (((ord($__astroPHP_M[$t104])) & 1) === 0);
if ($t105) { break 1; }
C150::f150($l0, ($l4 & 0xFFFFFFFF), ((__shru64($l4, 32)) & 0xFFFFFFFF));
} while (false);
$t106 = $l0 + 292; if ($t106 < 0 || $t106 + 4 > $__astroPHP_N) __oob($t106);
$t107 = $l0 + 548; $t108 = unpack('V', $__astroPHP_M, $t106)[1]; if ($t107 < 0 || $t107 + 4 > $__astroPHP_N) __oob($t107);
$__astroPHP_M[$t107] = chr($t108 & 255); $__astroPHP_M[$t107 + 1] = chr(($t108 >> 8) & 255); $__astroPHP_M[$t107 + 2] = chr(($t108 >> 16) & 255); $__astroPHP_M[$t107 + 3] = chr(($t108 >> 24) & 255);
C151::f151($l1, $l0);
$t109 = $l1; if ($t109 < 0 || $t109 + 8 > $__astroPHP_N) __oob($t109);
$l4 = unpack('P', $__astroPHP_M, $t109)[1];
$t110 = $l1 + 8; if ($t110 < 0 || $t110 + 8 > $__astroPHP_N) __oob($t110);
$t111 = $l0 + 296; $t112 = unpack('P', $__astroPHP_M, $t110)[1]; if ($t111 < 0 || $t111 + 8 > $__astroPHP_N) __oob($t111);
__st64($__astroPHP_M, $t111, $t112);
$t113 = $l0 + 288; $t114 = $l4; if ($t113 < 0 || $t113 + 8 > $__astroPHP_N) __oob($t113);
__st64($__astroPHP_M, $t113, $t114);
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l2 = 1;
break 6;
} while (false);
$l2 = 1;
$t115 = ($l3 === 109);
if ($t115) { break 5; }
} while (false);
$l2 = 0;
$t116 = (((($l0 + 4294967292) & 0xFFFFFFFF) & 255) > 87);
if ($t116) { break 4; }
$t117 = C212::f212($l0);
$l2 = $t117 ^ 1;
break 4;
} while (false);
do {
$l0 = ($l4 & 0xFFFFFFFF);
$t118 = (((($l0 + 4294967292) & 0xFFFFFFFF) & 255) > 87);
if ($t118) { break 1; }
$l2 = 1;
$t119 = C212::f212($l0);
$t120 = ($t119 === 0);
if ($t120) { break 4; }
} while (false);
do {
$l0 = $l0 & 255;
$t121 = ($l0 !== 5);
if ($t121) { break 1; }
$l2 = 1;
break 4;
} while (false);
do {
$t122 = ($l0 !== 88);
if ($t122) { break 1; }
$l2 = 1;
break 4;
} while (false);
$l2 = 1;
$t123 = ($l0 === 160);
if ($t123) { break 3; }
$l2 = 0;
break 3;
} while (false);
$l2 = 0;
$t124 = ($l0 !== 109);
if ($t124) { break 2; }
} while (false);
$l2 = 1;
} while (false);
$__astroPHP_G0 = ($l1 + 16) & 0xFFFFFFFF;
return $l2;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
