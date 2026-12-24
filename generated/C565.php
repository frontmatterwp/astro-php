<?php
namespace AstroPHP\Internal\Generated;
final class C565 {
public static function f565($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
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
$l7 = ($__astroPHP_G0 - 80) & 0xFFFFFFFF;
$__astroPHP_G0 = $l7;
$t0 = $l7 + 44; $t1 = $l4; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$__astroPHP_M[$t0] = chr($t1 & 255); $__astroPHP_M[$t0 + 1] = chr(($t1 >> 8) & 255); $__astroPHP_M[$t0 + 2] = chr(($t1 >> 16) & 255); $__astroPHP_M[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = $l7 + 40; $t3 = $l3; if ($t2 < 0 || $t2 + 1 > $__astroPHP_N) __oob($t2);
$__astroPHP_M[$t2] = chr($t3 & 255);
$l8 = ($l1 + 320) & 0xFFFFFFFF;
$l9 = $l8;
$l4 = $l4;
$l3 = $l3;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l10 = $l3;
$l11 = $l4;
$l4 = 0;
do {
$t4 = $l1 + 312; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$t5 = unpack('V', $__astroPHP_M, $t4)[1];
if ($t5) { break 1; }
$t6 = $l1 + 296; if ($t6 < 0 || $t6 + 1 > $__astroPHP_N) __oob($t6);
$l3 = ord($__astroPHP_M[$t6]);
$l4 = $l3;
$t7 = ($l3 !== 130);
if ($t7) { break 1; }
C566::f566(($l7 + 48) & 0xFFFFFFFF, $l1);
$t8 = $l7 + 48; if ($t8 < 0 || $t8 + 8 > $__astroPHP_N) __oob($t8);
$l18 = unpack('P', $__astroPHP_M, $t8)[1];
$t9 = $l7 + 56; if ($t9 < 0 || $t9 + 8 > $__astroPHP_N) __oob($t9);
$l19 = unpack('P', $__astroPHP_M, $t9)[1];
$t10 = $l1 + 296; $t11 = $l19; if ($t10 < 0 || $t10 + 8 > $__astroPHP_N) __oob($t10);
__st64($__astroPHP_M, $t10, $t11);
$t12 = $l1 + 288; $t13 = $l18; if ($t12 < 0 || $t12 + 8 > $__astroPHP_N) __oob($t12);
__st64($__astroPHP_M, $t12, $t13);
$l4 = ($l19 & 0xFFFFFFFF);
} while (false);
$l4 = $l4;
do {
do {
$t14 = $l1 + 540; if ($t14 < 0 || $t14 + 4 > $__astroPHP_N) __oob($t14);
$t15 = C1749::f1749(unpack('V', $__astroPHP_M, $t14)[1]);
$t16 = ($t15 === 0);
if ($t16) { break 1; }
$t17 = (($l4 & 255) !== 107);
if ($t17) { break 1; }
$t18 = (($l10 & 254) !== 32);
if ($t18) { break 1; }
$t19 = C567::f567($l1);
$t20 = ($t19 === 0);
if ($t20) { break 1; }
C568::f568(($l7 + 8) & 0xFFFFFFFF, $l1, $l2, $l10, $l11);
$t21 = $l7 + 12; if ($t21 < 0 || $t21 + 4 > $__astroPHP_N) __oob($t21);
$l4 = unpack('V', $__astroPHP_M, $t21)[1];
$t22 = $l7 + 8; if ($t22 < 0 || $t22 + 1 > $__astroPHP_N) __oob($t22);
$l3 = ord($__astroPHP_M[$t22]);
break 2;
} while (false);
$l3 = 255;
do {
$t23 = (__s32((__s8_32($l4 & 255))) < __s32(4294967170));
if ($t23) { break 1; }
$t24 = ((($l4 + 126) & 0xFFFFFFFF) & 255) + 1101596; if ($t24 < 0 || $t24 + 1 > $__astroPHP_N) __oob($t24);
$l3 = ord($__astroPHP_M[$t24]);
} while (false);
do {
do {
do {
do {
do {
do {
$l12 = $l3;
$l3 = $l12 & 255;
$t25 = ($l3 > 17);
if ($t25) { break 1; }
$t26 = ((((1 << ($l3 & 31)) & 0xFFFFFFFF) & 131120) === 0);
if ($t26) { break 1; }
$l3 = (int)(($l3 < ($l6 & 255)));
break 2;
} while (false);
$t27 = ($l3 === 255);
if ($t27) { break 2; }
$l3 = (int)(($l3 <= ($l6 & 255)));
} while (false);
$t28 = $l3;
if ($t28) { break 1; }
do {
$l3 = $l4 & 255;
$t29 = ($l3 !== 25);
if ($t29) { break 1; }
$t30 = $l1 + 553; if ($t30 < 0 || $t30 + 1 > $__astroPHP_N) __oob($t30);
$t31 = (((ord($__astroPHP_M[$t30])) & 1) === 0);
if ($t31) { break 2; }
} while (false);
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
$t32 = ($l3 + 4294967246) & 0xFFFFFFFF;
if ($t32 === 0) { break 2; } elseif ($t32 === 1) { break 1; } elseif ($t32 === 2) { break 1; } elseif ($t32 === 3) { break 1; } elseif ($t32 === 4) { break 1; } elseif ($t32 === 5) { break 1; } elseif ($t32 === 6) { break 1; } elseif ($t32 === 7) { break 1; } elseif ($t32 === 8) { break 1; } elseif ($t32 === 9) { break 1; } elseif ($t32 === 10) { break 1; } elseif ($t32 === 11) { break 1; } elseif ($t32 === 12) { break 1; } elseif ($t32 === 13) { break 1; } elseif ($t32 === 14) { break 1; } elseif ($t32 === 15) { break 1; } elseif ($t32 === 16) { break 1; } elseif ($t32 === 17) { break 1; } elseif ($t32 === 18) { break 1; } elseif ($t32 === 19) { break 2; } else { break 1; }
} while (false);
do {
$t33 = $l1 + 296; if ($t33 < 0 || $t33 + 8 > $__astroPHP_N) __oob($t33);
$t34 = (((((((unpack('P', $__astroPHP_M, $t33)[1]) & 0xFFFFFFFF)) + 4294967291) & 0xFFFFFFFF) & 255) > 86);
if ($t34) { break 1; }
$t35 = $l1 + 298; if ($t35 < 0 || $t35 + 1 > $__astroPHP_N) __oob($t35);
$t36 = (((ord($__astroPHP_M[$t35])) & 1) === 0);
if ($t36) { break 1; }
$t37 = $l1 + 288; if ($t37 < 0 || $t37 + 8 > $__astroPHP_N) __oob($t37);
$l18 = unpack('P', $__astroPHP_M, $t37)[1];
C150::f150($l1, ($l18 & 0xFFFFFFFF), ((__shru64($l18, 32)) & 0xFFFFFFFF));
} while (false);
$t38 = $l1 + 292; if ($t38 < 0 || $t38 + 4 > $__astroPHP_N) __oob($t38);
$t39 = $l1 + 548; $t40 = unpack('V', $__astroPHP_M, $t38)[1]; if ($t39 < 0 || $t39 + 4 > $__astroPHP_N) __oob($t39);
$__astroPHP_M[$t39] = chr($t40 & 255); $__astroPHP_M[$t39 + 1] = chr(($t40 >> 8) & 255); $__astroPHP_M[$t39 + 2] = chr(($t40 >> 16) & 255); $__astroPHP_M[$t39 + 3] = chr(($t40 >> 24) & 255);
C151::f151(($l7 + 48) & 0xFFFFFFFF, $l1);
$t41 = $l7 + 48; if ($t41 < 0 || $t41 + 8 > $__astroPHP_N) __oob($t41);
$l18 = unpack('P', $__astroPHP_M, $t41)[1];
$t42 = $l7 + 56; if ($t42 < 0 || $t42 + 8 > $__astroPHP_N) __oob($t42);
$l19 = unpack('P', $__astroPHP_M, $t42)[1];
$t43 = $l1 + 296; $t44 = $l19; if ($t43 < 0 || $t43 + 8 > $__astroPHP_N) __oob($t43);
__st64($__astroPHP_M, $t43, $t44);
$t45 = $l1 + 288; $t46 = $l18; if ($t45 < 0 || $t45 + 8 > $__astroPHP_N) __oob($t45);
__st64($__astroPHP_M, $t45, $t46);
C560::f560(($l7 + 24) & 0xFFFFFFFF, $l1, $l12);
$t47 = $l7 + 28; if ($t47 < 0 || $t47 + 4 > $__astroPHP_N) __oob($t47);
$l13 = unpack('V', $__astroPHP_M, $t47)[1];
$t48 = $l7 + 24; if ($t48 < 0 || $t48 + 1 > $__astroPHP_N) __oob($t48);
$l12 = ord($__astroPHP_M[$t48]);
do {
$t49 = ($l3 + 4294967271) & 0xFFFFFFFF;
if ($t49 === 0) { break 3; } elseif ($t49 === 1) { break 3; } elseif ($t49 === 2) { break 11; } elseif ($t49 === 3) { break 11; } elseif ($t49 === 4) { break 11; } elseif ($t49 === 5) { break 11; } elseif ($t49 === 6) { break 11; } elseif ($t49 === 7) { break 11; } elseif ($t49 === 8) { break 11; } elseif ($t49 === 9) { break 11; } elseif ($t49 === 10) { break 11; } elseif ($t49 === 11) { break 11; } elseif ($t49 === 12) { break 11; } elseif ($t49 === 13) { break 11; } elseif ($t49 === 14) { break 11; } elseif ($t49 === 15) { break 11; } elseif ($t49 === 16) { break 11; } elseif ($t49 === 17) { break 11; } elseif ($t49 === 18) { break 11; } elseif ($t49 === 19) { break 11; } elseif ($t49 === 20) { break 11; } elseif ($t49 === 21) { break 11; } elseif ($t49 === 22) { break 11; } elseif ($t49 === 23) { break 11; } elseif ($t49 === 24) { break 11; } elseif ($t49 === 25) { break 11; } elseif ($t49 === 26) { break 11; } elseif ($t49 === 27) { break 11; } elseif ($t49 === 28) { break 11; } elseif ($t49 === 29) { break 11; } elseif ($t49 === 30) { break 11; } elseif ($t49 === 31) { break 11; } elseif ($t49 === 32) { break 11; } elseif ($t49 === 33) { break 11; } elseif ($t49 === 34) { break 11; } elseif ($t49 === 35) { break 11; } elseif ($t49 === 36) { break 11; } elseif ($t49 === 37) { break 11; } elseif ($t49 === 38) { break 11; } elseif ($t49 === 39) { break 11; } elseif ($t49 === 40) { break 11; } elseif ($t49 === 41) { break 11; } elseif ($t49 === 42) { break 11; } elseif ($t49 === 43) { break 11; } elseif ($t49 === 44) { break 11; } elseif ($t49 === 45) { break 11; } elseif ($t49 === 46) { break 11; } elseif ($t49 === 47) { break 11; } elseif ($t49 === 48) { break 11; } elseif ($t49 === 49) { break 11; } elseif ($t49 === 50) { break 11; } elseif ($t49 === 51) { break 11; } elseif ($t49 === 52) { break 11; } elseif ($t49 === 53) { break 11; } elseif ($t49 === 54) { break 11; } elseif ($t49 === 55) { break 11; } elseif ($t49 === 56) { break 11; } elseif ($t49 === 57) { break 11; } elseif ($t49 === 58) { break 11; } elseif ($t49 === 59) { break 11; } elseif ($t49 === 60) { break 11; } elseif ($t49 === 61) { break 11; } elseif ($t49 === 62) { break 11; } elseif ($t49 === 63) { break 11; } elseif ($t49 === 64) { break 11; } elseif ($t49 === 65) { break 11; } elseif ($t49 === 66) { break 11; } elseif ($t49 === 67) { break 3; } elseif ($t49 === 68) { break 1; } elseif ($t49 === 69) { break 11; } elseif ($t49 === 70) { break 11; } elseif ($t49 === 71) { break 11; } elseif ($t49 === 72) { break 3; } elseif ($t49 === 73) { break 11; } elseif ($t49 === 74) { break 11; } elseif ($t49 === 75) { break 11; } elseif ($t49 === 76) { break 11; } elseif ($t49 === 77) { break 11; } elseif ($t49 === 78) { break 11; } elseif ($t49 === 79) { break 3; } elseif ($t49 === 80) { break 3; } elseif ($t49 === 81) { break 3; } elseif ($t49 === 82) { break 3; } elseif ($t49 === 83) { break 11; } elseif ($t49 === 84) { break 11; } elseif ($t49 === 85) { break 11; } elseif ($t49 === 86) { break 3; } elseif ($t49 === 87) { break 3; } elseif ($t49 === 88) { break 11; } elseif ($t49 === 89) { break 11; } elseif ($t49 === 90) { break 3; } elseif ($t49 === 91) { break 3; } elseif ($t49 === 92) { break 3; } elseif ($t49 === 93) { break 11; } elseif ($t49 === 94) { break 3; } elseif ($t49 === 95) { break 1; } elseif ($t49 === 96) { break 11; } elseif ($t49 === 97) { break 11; } elseif ($t49 === 98) { break 3; } elseif ($t49 === 99) { break 11; } elseif ($t49 === 100) { break 11; } elseif ($t49 === 101) { break 11; } elseif ($t49 === 102) { break 1; } elseif ($t49 === 103) { break 11; } elseif ($t49 === 104) { break 11; } elseif ($t49 === 105) { break 3; } elseif ($t49 === 106) { break 11; } elseif ($t49 === 107) { break 11; } elseif ($t49 === 108) { break 11; } elseif ($t49 === 109) { break 11; } elseif ($t49 === 110) { break 3; } elseif ($t49 === 111) { break 11; } elseif ($t49 === 112) { break 3; } elseif ($t49 === 113) { break 3; } elseif ($t49 === 114) { break 11; } elseif ($t49 === 115) { break 11; } elseif ($t49 === 116) { break 3; } elseif ($t49 === 117) { break 11; } elseif ($t49 === 118) { break 3; } elseif ($t49 === 119) { break 3; } else { break 11; }
} while (false);
$t50 = $l1 + 548; if ($t50 < 0 || $t50 + 4 > $__astroPHP_N) __oob($t50);
$l14 = unpack('V', $__astroPHP_M, $t50)[1];
$t51 = $l7 + 79; $t52 = $l4; if ($t51 < 0 || $t51 + 1 > $__astroPHP_N) __oob($t51);
$__astroPHP_M[$t51] = chr($t52 & 255);
do {
$t53 = ($l3 + 4294967176) & 0xFFFFFFFF;
if ($t53 === 0) { break 5; } elseif ($t53 === 1) { break 4; } elseif ($t53 === 2) { break 4; } elseif ($t53 === 3) { break 4; } elseif ($t53 === 4) { break 4; } elseif ($t53 === 5) { break 4; } elseif ($t53 === 6) { break 4; } elseif ($t53 === 7) { break 6; } else { break 1; }
} while (false);
$t54 = ($l3 !== 93);
if ($t54) { break 3; }
$l4 = 0;
$l3 = 1;
break 6;
} while (false);
$t55 = $l1 + 296; if ($t55 < 0 || $t55 + 8 > $__astroPHP_N) __oob($t55);
$l18 = unpack('P', $__astroPHP_M, $t55)[1];
$t56 = (($l18 & 256) !== 0);
if ($t56) { break 9; }
do {
$t57 = (((((($l18 & 0xFFFFFFFF)) + 4294967291) & 0xFFFFFFFF) & 255) > 86);
if ($t57) { break 1; }
$t58 = $l1 + 298; if ($t58 < 0 || $t58 + 1 > $__astroPHP_N) __oob($t58);
$t59 = (((ord($__astroPHP_M[$t58])) & 1) === 0);
if ($t59) { break 1; }
$t60 = $l1 + 288; if ($t60 < 0 || $t60 + 8 > $__astroPHP_N) __oob($t60);
$l18 = unpack('P', $__astroPHP_M, $t60)[1];
C150::f150($l1, ($l18 & 0xFFFFFFFF), ((__shru64($l18, 32)) & 0xFFFFFFFF));
} while (false);
$t61 = $l1 + 292; if ($t61 < 0 || $t61 + 4 > $__astroPHP_N) __oob($t61);
$t62 = $l1 + 548; $t63 = unpack('V', $__astroPHP_M, $t61)[1]; if ($t62 < 0 || $t62 + 4 > $__astroPHP_N) __oob($t62);
$__astroPHP_M[$t62] = chr($t63 & 255); $__astroPHP_M[$t62 + 1] = chr(($t63 >> 8) & 255); $__astroPHP_M[$t62 + 2] = chr(($t63 >> 16) & 255); $__astroPHP_M[$t62 + 3] = chr(($t63 >> 24) & 255);
C151::f151(($l7 + 48) & 0xFFFFFFFF, $l1);
$t64 = $l7 + 48; if ($t64 < 0 || $t64 + 8 > $__astroPHP_N) __oob($t64);
$l18 = unpack('P', $__astroPHP_M, $t64)[1];
$t65 = $l7 + 56; if ($t65 < 0 || $t65 + 8 > $__astroPHP_N) __oob($t65);
$t66 = $l1 + 296; $t67 = unpack('P', $__astroPHP_M, $t65)[1]; if ($t66 < 0 || $t66 + 8 > $__astroPHP_N) __oob($t66);
__st64($__astroPHP_M, $t66, $t67);
$t68 = $l1 + 288; $t69 = $l18; if ($t68 < 0 || $t68 + 8 > $__astroPHP_N) __oob($t68);
__st64($__astroPHP_M, $t68, $t69);
C184::f184(($l7 + 32) & 0xFFFFFFFF, $l1);
$t70 = $l1 + 548; if ($t70 < 0 || $t70 + 4 > $__astroPHP_N) __oob($t70);
$l12 = unpack('V', $__astroPHP_M, $t70)[1];
$t71 = $l7 + 36; if ($t71 < 0 || $t71 + 4 > $__astroPHP_N) __oob($t71);
$l13 = unpack('V', $__astroPHP_M, $t71)[1];
$t72 = $l7 + 32; if ($t72 < 0 || $t72 + 1 > $__astroPHP_N) __oob($t72);
$l14 = ord($__astroPHP_M[$t72]);
do {
$t73 = ($l3 === 50);
if ($t73) { break 1; }
do {
$t74 = $l1 + 552; if ($t74 < 0 || $t74 + 1 > $__astroPHP_N) __oob($t74);
$t75 = ord($__astroPHP_M[$t74]);
if ($t75) { break 1; }
$t76 = C569::f569($l2, $l12);
$l3 = $t76;
do {
$t77 = $l1 + 328; if ($t77 < 0 || $t77 + 4 > $__astroPHP_N) __oob($t77);
$l4 = unpack('V', $__astroPHP_M, $t77)[1];
$t78 = $l1 + 320; if ($t78 < 0 || $t78 + 4 > $__astroPHP_N) __oob($t78);
$t79 = ($l4 !== (unpack('V', $__astroPHP_M, $t78)[1]));
if ($t79) { break 1; }
C201::f201($l9);
} while (false);
$t80 = $l1 + 324; if ($t80 < 0 || $t80 + 4 > $__astroPHP_N) __oob($t80);
$t81 = (((unpack('V', $__astroPHP_M, $t80)[1]) + (($l4 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); $t82 = $l3; if ($t81 < 0 || $t81 + 4 > $__astroPHP_N) __oob($t81);
$__astroPHP_M[$t81] = chr($t82 & 255); $__astroPHP_M[$t81 + 1] = chr(($t82 >> 8) & 255); $__astroPHP_M[$t81 + 2] = chr(($t82 >> 16) & 255); $__astroPHP_M[$t81 + 3] = chr(($t82 >> 24) & 255);
$t83 = $l1 + 328; $t84 = ($l4 + 1) & 0xFFFFFFFF; if ($t83 < 0 || $t83 + 4 > $__astroPHP_N) __oob($t83);
$__astroPHP_M[$t83] = chr($t84 & 255); $__astroPHP_M[$t83 + 1] = chr(($t84 >> 8) & 255); $__astroPHP_M[$t83 + 2] = chr(($t84 >> 16) & 255); $__astroPHP_M[$t83 + 3] = chr(($t84 >> 24) & 255);
} while (false);
do {
do {
$t85 = $l1 + 544; if ($t85 < 0 || $t85 + 4 > $__astroPHP_N) __oob($t85);
$l15 = unpack('V', $__astroPHP_M, $t85)[1];
$t86 = $l15 + 8; if ($t86 < 0 || $t86 + 4 > $__astroPHP_N) __oob($t86);
$l3 = unpack('V', $__astroPHP_M, $t86)[1];
$t87 = $l3 + 16; if ($t87 < 0 || $t87 + 4 > $__astroPHP_N) __oob($t87);
$l16 = unpack('V', $__astroPHP_M, $t87)[1];
$t88 = ($l16 >= 28);
if ($t88) { break 1; }
$l4 = 0;
break 2;
} while (false);
$l4 = 0;
$l16 = (($l16 + 4294967268) & 0xFFFFFFFF) & 4294967292;
$t89 = $l3; if ($t89 < 0 || $t89 + 4 > $__astroPHP_N) __oob($t89);
$t90 = ($l16 < (unpack('V', $__astroPHP_M, $t89)[1]));
if ($t90) { break 1; }
$t91 = $l3 + 16; $t92 = $l16; if ($t91 < 0 || $t91 + 4 > $__astroPHP_N) __oob($t91);
$__astroPHP_M[$t91] = chr($t92 & 255); $__astroPHP_M[$t91 + 1] = chr(($t92 >> 8) & 255); $__astroPHP_M[$t91 + 2] = chr(($t92 >> 16) & 255); $__astroPHP_M[$t91 + 3] = chr(($t92 >> 24) & 255);
$l4 = $l16;
} while (false);
$l3 = $l4;
$l4 = $l3;
do {
$t93 = $l3;
if ($t93) { break 1; }
$t94 = C1786::f1786($l15, 4, 28);
$l4 = $t94;
} while (false);
$l4 = $l4;
$t95 = ($l4 === 0);
if ($t95) { break 13; }
$t96 = $l4 + 24; $t97 = 4294967295; if ($t96 < 0 || $t96 + 4 > $__astroPHP_N) __oob($t96);
$__astroPHP_M[$t96] = chr($t97 & 255); $__astroPHP_M[$t96 + 1] = chr(($t97 >> 8) & 255); $__astroPHP_M[$t96 + 2] = chr(($t97 >> 16) & 255); $__astroPHP_M[$t96 + 3] = chr(($t97 >> 24) & 255);
$t98 = $l4 + 20; $t99 = $l13; if ($t98 < 0 || $t98 + 4 > $__astroPHP_N) __oob($t98);
$__astroPHP_M[$t98] = chr($t99 & 255); $__astroPHP_M[$t98 + 1] = chr(($t99 >> 8) & 255); $__astroPHP_M[$t98 + 2] = chr(($t99 >> 16) & 255); $__astroPHP_M[$t98 + 3] = chr(($t99 >> 24) & 255);
$t100 = $l4 + 16; $t101 = $l14; if ($t100 < 0 || $t100 + 1 > $__astroPHP_N) __oob($t100);
$__astroPHP_M[$t100] = chr($t101 & 255);
$t102 = $l4 + 12; $t103 = $l11; if ($t102 < 0 || $t102 + 4 > $__astroPHP_N) __oob($t102);
$__astroPHP_M[$t102] = chr($t103 & 255); $__astroPHP_M[$t102 + 1] = chr(($t103 >> 8) & 255); $__astroPHP_M[$t102 + 2] = chr(($t103 >> 16) & 255); $__astroPHP_M[$t102 + 3] = chr(($t103 >> 24) & 255);
$t104 = $l4 + 8; $t105 = $l10; if ($t104 < 0 || $t104 + 1 > $__astroPHP_N) __oob($t104);
$__astroPHP_M[$t104] = chr($t105 & 255);
$t106 = $l4 + 4; $t107 = $l12; if ($t106 < 0 || $t106 + 4 > $__astroPHP_N) __oob($t106);
$__astroPHP_M[$t106] = chr($t107 & 255); $__astroPHP_M[$t106 + 1] = chr(($t107 >> 8) & 255); $__astroPHP_M[$t106 + 2] = chr(($t107 >> 16) & 255); $__astroPHP_M[$t106 + 3] = chr(($t107 >> 24) & 255);
$t108 = $l4; $t109 = $l2; if ($t108 < 0 || $t108 + 4 > $__astroPHP_N) __oob($t108);
$__astroPHP_M[$t108] = chr($t109 & 255); $__astroPHP_M[$t108 + 1] = chr(($t109 >> 8) & 255); $__astroPHP_M[$t108 + 2] = chr(($t109 >> 16) & 255); $__astroPHP_M[$t108 + 3] = chr(($t109 >> 24) & 255);
$l4 = $l4;
$l3 = 35;
break 14;
} while (false);
do {
$t110 = $l1 + 552; if ($t110 < 0 || $t110 + 1 > $__astroPHP_N) __oob($t110);
$t111 = ord($__astroPHP_M[$t110]);
if ($t111) { break 1; }
$t112 = C570::f570($l2, $l12);
$l3 = $t112;
do {
$t113 = $l1 + 328; if ($t113 < 0 || $t113 + 4 > $__astroPHP_N) __oob($t113);
$l4 = unpack('V', $__astroPHP_M, $t113)[1];
$t114 = $l1 + 320; if ($t114 < 0 || $t114 + 4 > $__astroPHP_N) __oob($t114);
$t115 = ($l4 !== (unpack('V', $__astroPHP_M, $t114)[1]));
if ($t115) { break 1; }
C201::f201($l9);
} while (false);
$t116 = $l1 + 324; if ($t116 < 0 || $t116 + 4 > $__astroPHP_N) __oob($t116);
$t117 = (((unpack('V', $__astroPHP_M, $t116)[1]) + (($l4 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); $t118 = $l3; if ($t117 < 0 || $t117 + 4 > $__astroPHP_N) __oob($t117);
$__astroPHP_M[$t117] = chr($t118 & 255); $__astroPHP_M[$t117 + 1] = chr(($t118 >> 8) & 255); $__astroPHP_M[$t117 + 2] = chr(($t118 >> 16) & 255); $__astroPHP_M[$t117 + 3] = chr(($t118 >> 24) & 255);
$t119 = $l1 + 328; $t120 = ($l4 + 1) & 0xFFFFFFFF; if ($t119 < 0 || $t119 + 4 > $__astroPHP_N) __oob($t119);
$__astroPHP_M[$t119] = chr($t120 & 255); $__astroPHP_M[$t119 + 1] = chr(($t120 >> 8) & 255); $__astroPHP_M[$t119 + 2] = chr(($t120 >> 16) & 255); $__astroPHP_M[$t119 + 3] = chr(($t120 >> 24) & 255);
} while (false);
do {
do {
$t121 = $l1 + 544; if ($t121 < 0 || $t121 + 4 > $__astroPHP_N) __oob($t121);
$l15 = unpack('V', $__astroPHP_M, $t121)[1];
$t122 = $l15 + 8; if ($t122 < 0 || $t122 + 4 > $__astroPHP_N) __oob($t122);
$l3 = unpack('V', $__astroPHP_M, $t122)[1];
$t123 = $l3 + 16; if ($t123 < 0 || $t123 + 4 > $__astroPHP_N) __oob($t123);
$l16 = unpack('V', $__astroPHP_M, $t123)[1];
$t124 = ($l16 >= 28);
if ($t124) { break 1; }
$l4 = 0;
break 2;
} while (false);
$l4 = 0;
$l16 = (($l16 + 4294967268) & 0xFFFFFFFF) & 4294967292;
$t125 = $l3; if ($t125 < 0 || $t125 + 4 > $__astroPHP_N) __oob($t125);
$t126 = ($l16 < (unpack('V', $__astroPHP_M, $t125)[1]));
if ($t126) { break 1; }
$t127 = $l3 + 16; $t128 = $l16; if ($t127 < 0 || $t127 + 4 > $__astroPHP_N) __oob($t127);
$__astroPHP_M[$t127] = chr($t128 & 255); $__astroPHP_M[$t127 + 1] = chr(($t128 >> 8) & 255); $__astroPHP_M[$t127 + 2] = chr(($t128 >> 16) & 255); $__astroPHP_M[$t127 + 3] = chr(($t128 >> 24) & 255);
$l4 = $l16;
} while (false);
$l3 = $l4;
$l4 = $l3;
do {
$t129 = $l3;
if ($t129) { break 1; }
$t130 = C1786::f1786($l15, 4, 28);
$l4 = $t130;
} while (false);
$l4 = $l4;
$t131 = ($l4 === 0);
if ($t131) { break 12; }
$t132 = $l4 + 24; $t133 = 4294967295; if ($t132 < 0 || $t132 + 4 > $__astroPHP_N) __oob($t132);
$__astroPHP_M[$t132] = chr($t133 & 255); $__astroPHP_M[$t132 + 1] = chr(($t133 >> 8) & 255); $__astroPHP_M[$t132 + 2] = chr(($t133 >> 16) & 255); $__astroPHP_M[$t132 + 3] = chr(($t133 >> 24) & 255);
$t134 = $l4 + 20; $t135 = $l13; if ($t134 < 0 || $t134 + 4 > $__astroPHP_N) __oob($t134);
$__astroPHP_M[$t134] = chr($t135 & 255); $__astroPHP_M[$t134 + 1] = chr(($t135 >> 8) & 255); $__astroPHP_M[$t134 + 2] = chr(($t135 >> 16) & 255); $__astroPHP_M[$t134 + 3] = chr(($t135 >> 24) & 255);
$t136 = $l4 + 16; $t137 = $l14; if ($t136 < 0 || $t136 + 1 > $__astroPHP_N) __oob($t136);
$__astroPHP_M[$t136] = chr($t137 & 255);
$t138 = $l4 + 12; $t139 = $l11; if ($t138 < 0 || $t138 + 4 > $__astroPHP_N) __oob($t138);
$__astroPHP_M[$t138] = chr($t139 & 255); $__astroPHP_M[$t138 + 1] = chr(($t139 >> 8) & 255); $__astroPHP_M[$t138 + 2] = chr(($t139 >> 16) & 255); $__astroPHP_M[$t138 + 3] = chr(($t139 >> 24) & 255);
$t140 = $l4 + 8; $t141 = $l10; if ($t140 < 0 || $t140 + 1 > $__astroPHP_N) __oob($t140);
$__astroPHP_M[$t140] = chr($t141 & 255);
$t142 = $l4 + 4; $t143 = $l12; if ($t142 < 0 || $t142 + 4 > $__astroPHP_N) __oob($t142);
$__astroPHP_M[$t142] = chr($t143 & 255); $__astroPHP_M[$t142 + 1] = chr(($t143 >> 8) & 255); $__astroPHP_M[$t142 + 2] = chr(($t143 >> 16) & 255); $__astroPHP_M[$t142 + 3] = chr(($t143 >> 24) & 255);
$t144 = $l4; $t145 = $l2; if ($t144 < 0 || $t144 + 4 > $__astroPHP_N) __oob($t144);
$__astroPHP_M[$t144] = chr($t145 & 255); $__astroPHP_M[$t144 + 1] = chr(($t145 >> 8) & 255); $__astroPHP_M[$t144 + 2] = chr(($t145 >> 16) & 255); $__astroPHP_M[$t144 + 3] = chr(($t145 >> 24) & 255);
$l4 = $l4;
$l3 = 34;
break 13;
} while (false);
$t146 = $l1 + 548; if ($t146 < 0 || $t146 + 4 > $__astroPHP_N) __oob($t146);
$l16 = unpack('V', $__astroPHP_M, $t146)[1];
$t147 = C571::f571($l4);
$l3 = $t147 & 255;
$t148 = $l5;
if ($t148) { break 10; }
$t149 = ($l3 === 13);
if ($t149) { break 5; }
break 10;
} while (false);
$t150 = $l7 + 52; $t151 = 24; if ($t150 < 0 || $t150 + 4 > $__astroPHP_N) __oob($t150);
$__astroPHP_M[$t150] = chr($t151 & 255); $__astroPHP_M[$t150 + 1] = chr(($t151 >> 8) & 255); $__astroPHP_M[$t150 + 2] = chr(($t151 >> 16) & 255); $__astroPHP_M[$t150 + 3] = chr(($t151 >> 24) & 255);
$t152 = $l7 + 48; $t153 = ($l7 + 79) & 0xFFFFFFFF; if ($t152 < 0 || $t152 + 4 > $__astroPHP_N) __oob($t152);
$__astroPHP_M[$t152] = chr($t153 & 255); $__astroPHP_M[$t152 + 1] = chr(($t153 >> 8) & 255); $__astroPHP_M[$t152 + 2] = chr(($t153 >> 16) & 255); $__astroPHP_M[$t152 + 3] = chr(($t153 >> 24) & 255);
C1871::f1871(1049506, ($l7 + 48) & 0xFFFFFFFF, 1094432);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l4 = 0;
$l3 = 0;
break 2;
} while (false);
$l4 = 1;
$l3 = 2;
} while (false);
$l16 = $l3;
$t154 = ($l4 === 0);
if ($t154) { break 5; }
$t155 = (($l12 & 255) !== 21);
if ($t155) { break 2; }
$l4 = $l13;
$t156 = (((($l19 & 0xFFFFFFFF)) & 255) !== 110);
if ($t156) { break 3; }
break 5;
} while (false);
$l4 = 1080268;
do {
do {
$t157 = (($l10 & 255) + 4294967283) & 0xFFFFFFFF;
if ($t157 === 0) { break 2; } elseif ($t157 === 1) { break 7; } elseif ($t157 === 2) { break 7; } elseif ($t157 === 3) { break 7; } elseif ($t157 === 4) { break 7; } elseif ($t157 === 5) { break 7; } elseif ($t157 === 6) { break 7; } elseif ($t157 === 7) { break 7; } elseif ($t157 === 8) { break 7; } elseif ($t157 === 9) { break 7; } elseif ($t157 === 10) { break 7; } elseif ($t157 === 11) { break 7; } elseif ($t157 === 12) { break 7; } elseif ($t157 === 13) { break 7; } elseif ($t157 === 14) { break 7; } elseif ($t157 === 15) { break 1; } else { break 7; }
} while (false);
$l4 = 1080278;
} while (false);
C1504::f1504(($l7 + 16) & 0xFFFFFFFF, ($l7 + 40) & 0xFFFFFFFF);
$t158 = $l7 + 16; if ($t158 < 0 || $t158 + 4 > $__astroPHP_N) __oob($t158);
$t159 = $l7 + 20; if ($t159 < 0 || $t159 + 4 > $__astroPHP_N) __oob($t159);
$t160 = C572::f572($l4, 5, unpack('V', $__astroPHP_M, $t158)[1], unpack('V', $__astroPHP_M, $t159)[1]);
$l14 = $t160;
do {
$t161 = $l1 + 328; if ($t161 < 0 || $t161 + 4 > $__astroPHP_N) __oob($t161);
$l4 = unpack('V', $__astroPHP_M, $t161)[1];
$t162 = $l1 + 320; if ($t162 < 0 || $t162 + 4 > $__astroPHP_N) __oob($t162);
$t163 = ($l4 !== (unpack('V', $__astroPHP_M, $t162)[1]));
if ($t163) { break 1; }
C201::f201($l9);
} while (false);
$t164 = $l1 + 324; if ($t164 < 0 || $t164 + 4 > $__astroPHP_N) __oob($t164);
$t165 = (((unpack('V', $__astroPHP_M, $t164)[1]) + (($l4 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); $t166 = $l14; if ($t165 < 0 || $t165 + 4 > $__astroPHP_N) __oob($t165);
$__astroPHP_M[$t165] = chr($t166 & 255); $__astroPHP_M[$t165 + 1] = chr(($t166 >> 8) & 255); $__astroPHP_M[$t165 + 2] = chr(($t166 >> 16) & 255); $__astroPHP_M[$t165 + 3] = chr(($t166 >> 24) & 255);
$t167 = $l1 + 328; $t168 = ($l4 + 1) & 0xFFFFFFFF; if ($t167 < 0 || $t167 + 4 > $__astroPHP_N) __oob($t167);
$__astroPHP_M[$t167] = chr($t168 & 255); $__astroPHP_M[$t167 + 1] = chr(($t168 >> 8) & 255); $__astroPHP_M[$t167 + 2] = chr(($t168 >> 16) & 255); $__astroPHP_M[$t167 + 3] = chr(($t168 >> 24) & 255);
break 5;
} while (false);
$t169 = $l5;
if ($t169) { break 3; }
$l4 = $l11;
$t170 = (($l10 & 255) !== 21);
if ($t170) { break 3; }
} while (false);
$t171 = $l4 + 28; if ($t171 < 0 || $t171 + 1 > $__astroPHP_N) __oob($t171);
$t172 = ((ord($__astroPHP_M[$t171])) === 2);
if ($t172) { break 2; }
$t173 = C573::f573($l2, $l14);
$l3 = $t173;
do {
$t174 = $l1 + 328; if ($t174 < 0 || $t174 + 4 > $__astroPHP_N) __oob($t174);
$l4 = unpack('V', $__astroPHP_M, $t174)[1];
$t175 = $l1 + 320; if ($t175 < 0 || $t175 + 4 > $__astroPHP_N) __oob($t175);
$t176 = ($l4 !== (unpack('V', $__astroPHP_M, $t175)[1]));
if ($t176) { break 1; }
C201::f201($l8);
} while (false);
$t177 = $l1 + 324; if ($t177 < 0 || $t177 + 4 > $__astroPHP_N) __oob($t177);
$t178 = (((unpack('V', $__astroPHP_M, $t177)[1]) + (($l4 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); $t179 = $l3; if ($t178 < 0 || $t178 + 4 > $__astroPHP_N) __oob($t178);
$__astroPHP_M[$t178] = chr($t179 & 255); $__astroPHP_M[$t178 + 1] = chr(($t179 >> 8) & 255); $__astroPHP_M[$t178 + 2] = chr(($t179 >> 16) & 255); $__astroPHP_M[$t178 + 3] = chr(($t179 >> 24) & 255);
$t180 = $l1 + 328; $t181 = ($l4 + 1) & 0xFFFFFFFF; if ($t180 < 0 || $t180 + 4 > $__astroPHP_N) __oob($t180);
$__astroPHP_M[$t180] = chr($t181 & 255); $__astroPHP_M[$t180 + 1] = chr(($t181 >> 8) & 255); $__astroPHP_M[$t180 + 2] = chr(($t181 >> 16) & 255); $__astroPHP_M[$t180 + 3] = chr(($t181 >> 24) & 255);
break 2;
} while (false);
$t182 = $l0 + 4; $t183 = $l11; if ($t182 < 0 || $t182 + 4 > $__astroPHP_N) __oob($t182);
$__astroPHP_M[$t182] = chr($t183 & 255); $__astroPHP_M[$t182 + 1] = chr(($t183 >> 8) & 255); $__astroPHP_M[$t182 + 2] = chr(($t183 >> 16) & 255); $__astroPHP_M[$t182 + 3] = chr(($t183 >> 24) & 255);
$t184 = $l0; $t185 = $l10; if ($t184 < 0 || $t184 + 1 > $__astroPHP_N) __oob($t184);
$__astroPHP_M[$t184] = chr($t185 & 255);
$__astroPHP_G0 = ($l7 + 80) & 0xFFFFFFFF;
return;
} while (false);
do {
do {
$t186 = $l1 + 544; if ($t186 < 0 || $t186 + 4 > $__astroPHP_N) __oob($t186);
$l17 = unpack('V', $__astroPHP_M, $t186)[1];
$t187 = $l17 + 8; if ($t187 < 0 || $t187 + 4 > $__astroPHP_N) __oob($t187);
$l3 = unpack('V', $__astroPHP_M, $t187)[1];
$t188 = $l3 + 16; if ($t188 < 0 || $t188 + 4 > $__astroPHP_N) __oob($t188);
$l15 = unpack('V', $__astroPHP_M, $t188)[1];
$t189 = ($l15 >= 32);
if ($t189) { break 1; }
$l4 = 0;
break 2;
} while (false);
$l4 = 0;
$l15 = (($l15 + 4294967264) & 0xFFFFFFFF) & 4294967292;
$t190 = $l3; if ($t190 < 0 || $t190 + 4 > $__astroPHP_N) __oob($t190);
$t191 = ($l15 < (unpack('V', $__astroPHP_M, $t190)[1]));
if ($t191) { break 1; }
$t192 = $l3 + 16; $t193 = $l15; if ($t192 < 0 || $t192 + 4 > $__astroPHP_N) __oob($t192);
$__astroPHP_M[$t192] = chr($t193 & 255); $__astroPHP_M[$t192 + 1] = chr(($t193 >> 8) & 255); $__astroPHP_M[$t192 + 2] = chr(($t193 >> 16) & 255); $__astroPHP_M[$t192 + 3] = chr(($t193 >> 24) & 255);
$l4 = $l15;
} while (false);
$l3 = $l4;
$l4 = $l3;
do {
$t194 = $l3;
if ($t194) { break 1; }
$t195 = C1786::f1786($l17, 4, 32);
$l4 = $t195;
} while (false);
$l4 = $l4;
$t196 = ($l4 === 0);
if ($t196) { break 2; }
$t197 = $l4 + 28; $t198 = $l16; if ($t197 < 0 || $t197 + 1 > $__astroPHP_N) __oob($t197);
$__astroPHP_M[$t197] = chr($t198 & 255);
$t199 = $l4 + 24; $t200 = 4294967295; if ($t199 < 0 || $t199 + 4 > $__astroPHP_N) __oob($t199);
$__astroPHP_M[$t199] = chr($t200 & 255); $__astroPHP_M[$t199 + 1] = chr(($t200 >> 8) & 255); $__astroPHP_M[$t199 + 2] = chr(($t200 >> 16) & 255); $__astroPHP_M[$t199 + 3] = chr(($t200 >> 24) & 255);
$t201 = $l4 + 20; $t202 = $l13; if ($t201 < 0 || $t201 + 4 > $__astroPHP_N) __oob($t201);
$__astroPHP_M[$t201] = chr($t202 & 255); $__astroPHP_M[$t201 + 1] = chr(($t202 >> 8) & 255); $__astroPHP_M[$t201 + 2] = chr(($t202 >> 16) & 255); $__astroPHP_M[$t201 + 3] = chr(($t202 >> 24) & 255);
$t203 = $l4 + 16; $t204 = $l12; if ($t203 < 0 || $t203 + 1 > $__astroPHP_N) __oob($t203);
$__astroPHP_M[$t203] = chr($t204 & 255);
$t205 = $l4 + 12; $t206 = $l11; if ($t205 < 0 || $t205 + 4 > $__astroPHP_N) __oob($t205);
$__astroPHP_M[$t205] = chr($t206 & 255); $__astroPHP_M[$t205 + 1] = chr(($t206 >> 8) & 255); $__astroPHP_M[$t205 + 2] = chr(($t206 >> 16) & 255); $__astroPHP_M[$t205 + 3] = chr(($t206 >> 24) & 255);
$t207 = $l4 + 8; $t208 = $l10; if ($t207 < 0 || $t207 + 1 > $__astroPHP_N) __oob($t207);
$__astroPHP_M[$t207] = chr($t208 & 255);
$t209 = $l4 + 4; $t210 = $l14; if ($t209 < 0 || $t209 + 4 > $__astroPHP_N) __oob($t209);
$__astroPHP_M[$t209] = chr($t210 & 255); $__astroPHP_M[$t209 + 1] = chr(($t210 >> 8) & 255); $__astroPHP_M[$t209 + 2] = chr(($t210 >> 16) & 255); $__astroPHP_M[$t209 + 3] = chr(($t210 >> 24) & 255);
$t211 = $l4; $t212 = $l2; if ($t211 < 0 || $t211 + 4 > $__astroPHP_N) __oob($t211);
$__astroPHP_M[$t211] = chr($t212 & 255); $__astroPHP_M[$t211 + 1] = chr(($t212 >> 8) & 255); $__astroPHP_M[$t211 + 2] = chr(($t212 >> 16) & 255); $__astroPHP_M[$t211 + 3] = chr(($t212 >> 24) & 255);
$l4 = $l4;
$l3 = 21;
break 3;
} while (false);
do {
do {
$t213 = $l1 + 544; if ($t213 < 0 || $t213 + 4 > $__astroPHP_N) __oob($t213);
$l17 = unpack('V', $__astroPHP_M, $t213)[1];
$t214 = $l17 + 8; if ($t214 < 0 || $t214 + 4 > $__astroPHP_N) __oob($t214);
$l14 = unpack('V', $__astroPHP_M, $t214)[1];
$t215 = $l14 + 16; if ($t215 < 0 || $t215 + 4 > $__astroPHP_N) __oob($t215);
$l15 = unpack('V', $__astroPHP_M, $t215)[1];
$t216 = ($l15 >= 32);
if ($t216) { break 1; }
$l4 = 0;
break 2;
} while (false);
$l4 = 0;
$l15 = (($l15 + 4294967264) & 0xFFFFFFFF) & 4294967292;
$t217 = $l14; if ($t217 < 0 || $t217 + 4 > $__astroPHP_N) __oob($t217);
$t218 = ($l15 < (unpack('V', $__astroPHP_M, $t217)[1]));
if ($t218) { break 1; }
$t219 = $l14 + 16; $t220 = $l15; if ($t219 < 0 || $t219 + 4 > $__astroPHP_N) __oob($t219);
$__astroPHP_M[$t219] = chr($t220 & 255); $__astroPHP_M[$t219 + 1] = chr(($t220 >> 8) & 255); $__astroPHP_M[$t219 + 2] = chr(($t220 >> 16) & 255); $__astroPHP_M[$t219 + 3] = chr(($t220 >> 24) & 255);
$l4 = $l15;
} while (false);
$l14 = $l4;
$l4 = $l14;
do {
$t221 = $l14;
if ($t221) { break 1; }
$t222 = C1786::f1786($l17, 4, 32);
$l4 = $t222;
} while (false);
$l4 = $l4;
$t223 = ($l4 === 0);
if ($t223) { break 1; }
$t224 = $l4 + 28; $t225 = $l3; if ($t224 < 0 || $t224 + 1 > $__astroPHP_N) __oob($t224);
$__astroPHP_M[$t224] = chr($t225 & 255);
$t226 = $l4 + 24; $t227 = 4294967295; if ($t226 < 0 || $t226 + 4 > $__astroPHP_N) __oob($t226);
$__astroPHP_M[$t226] = chr($t227 & 255); $__astroPHP_M[$t226 + 1] = chr(($t227 >> 8) & 255); $__astroPHP_M[$t226 + 2] = chr(($t227 >> 16) & 255); $__astroPHP_M[$t226 + 3] = chr(($t227 >> 24) & 255);
$t228 = $l4 + 20; $t229 = $l13; if ($t228 < 0 || $t228 + 4 > $__astroPHP_N) __oob($t228);
$__astroPHP_M[$t228] = chr($t229 & 255); $__astroPHP_M[$t228 + 1] = chr(($t229 >> 8) & 255); $__astroPHP_M[$t228 + 2] = chr(($t229 >> 16) & 255); $__astroPHP_M[$t228 + 3] = chr(($t229 >> 24) & 255);
$t230 = $l4 + 16; $t231 = $l12; if ($t230 < 0 || $t230 + 1 > $__astroPHP_N) __oob($t230);
$__astroPHP_M[$t230] = chr($t231 & 255);
$t232 = $l4 + 12; $t233 = $l11; if ($t232 < 0 || $t232 + 4 > $__astroPHP_N) __oob($t232);
$__astroPHP_M[$t232] = chr($t233 & 255); $__astroPHP_M[$t232 + 1] = chr(($t233 >> 8) & 255); $__astroPHP_M[$t232 + 2] = chr(($t233 >> 16) & 255); $__astroPHP_M[$t232 + 3] = chr(($t233 >> 24) & 255);
$t234 = $l4 + 8; $t235 = $l10; if ($t234 < 0 || $t234 + 1 > $__astroPHP_N) __oob($t234);
$__astroPHP_M[$t234] = chr($t235 & 255);
$t236 = $l4 + 4; $t237 = $l16; if ($t236 < 0 || $t236 + 4 > $__astroPHP_N) __oob($t236);
$__astroPHP_M[$t236] = chr($t237 & 255); $__astroPHP_M[$t236 + 1] = chr(($t237 >> 8) & 255); $__astroPHP_M[$t236 + 2] = chr(($t237 >> 16) & 255); $__astroPHP_M[$t236 + 3] = chr(($t237 >> 24) & 255);
$t238 = $l4; $t239 = $l2; if ($t238 < 0 || $t238 + 4 > $__astroPHP_N) __oob($t238);
$__astroPHP_M[$t238] = chr($t239 & 255); $__astroPHP_M[$t238 + 1] = chr(($t239 >> 8) & 255); $__astroPHP_M[$t238 + 2] = chr(($t239 >> 16) & 255); $__astroPHP_M[$t238 + 3] = chr(($t239 >> 24) & 255);
$l4 = $l4;
$l3 = 14;
break 2;
} while (false);
C1787::f1787();
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l4 = $l4;
$t240 = $l7 + 44; $t241 = $l4; if ($t240 < 0 || $t240 + 4 > $__astroPHP_N) __oob($t240);
$__astroPHP_M[$t240] = chr($t241 & 255); $__astroPHP_M[$t240 + 1] = chr(($t241 >> 8) & 255); $__astroPHP_M[$t240 + 2] = chr(($t241 >> 16) & 255); $__astroPHP_M[$t240 + 3] = chr(($t241 >> 24) & 255);
$l3 = $l3;
$t242 = $l7 + 40; $t243 = $l3; if ($t242 < 0 || $t242 + 1 > $__astroPHP_N) __oob($t242);
$__astroPHP_M[$t242] = chr($t243 & 255);
$l4 = $l4;
$l3 = $l3;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
