<?php
namespace AstroPHP\Internal\Generated;
final class C607 {
public static function f607($l0, $l1, $l2) {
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
$l3 = ($__astroPHP_G0 - 144) & 0xFFFFFFFF;
$__astroPHP_G0 = $l3;
$t0 = $l1 + 288; if ($t0 < 0 || $t0 + 8 > $__astroPHP_N) __oob($t0);
$l12 = unpack('P', $__astroPHP_M, $t0)[1];
$t1 = $l1 + 296; if ($t1 < 0 || $t1 + 8 > $__astroPHP_N) __oob($t1);
$l13 = unpack('P', $__astroPHP_M, $t1)[1];
$t2 = $l1 + 312; if ($t2 < 0 || $t2 + 8 > $__astroPHP_N) __oob($t2);
$l14 = unpack('P', $__astroPHP_M, $t2)[1];
$t3 = $l1 + 312; $t4 = 0; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$__astroPHP_M[$t3] = chr($t4 & 255); $__astroPHP_M[$t3 + 1] = chr(($t4 >> 8) & 255); $__astroPHP_M[$t3 + 2] = chr(($t4 >> 16) & 255); $__astroPHP_M[$t3 + 3] = chr(($t4 >> 24) & 255);
$t5 = $l3 + 88; $t6 = $l13; if ($t5 < 0 || $t5 + 8 > $__astroPHP_N) __oob($t5);
__st64($__astroPHP_M, $t5, $t6);
$t7 = $l3 + 80; $t8 = $l12; if ($t7 < 0 || $t7 + 8 > $__astroPHP_N) __oob($t7);
__st64($__astroPHP_M, $t7, $t8);
$t9 = $l1 + 72; if ($t9 < 0 || $t9 + 8 > $__astroPHP_N) __oob($t9);
$t10 = $l3 + 40; $t11 = unpack('P', $__astroPHP_M, $t9)[1]; if ($t10 < 0 || $t10 + 8 > $__astroPHP_N) __oob($t10);
__st64($__astroPHP_M, $t10, $t11);
$t12 = $l1 + 64; if ($t12 < 0 || $t12 + 8 > $__astroPHP_N) __oob($t12);
$t13 = $l3 + 32; $t14 = unpack('P', $__astroPHP_M, $t12)[1]; if ($t13 < 0 || $t13 + 8 > $__astroPHP_N) __oob($t13);
__st64($__astroPHP_M, $t13, $t14);
$t15 = $l1 + 328; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$t16 = $l3 + 108; $t17 = unpack('V', $__astroPHP_M, $t15)[1]; if ($t16 < 0 || $t16 + 4 > $__astroPHP_N) __oob($t16);
$__astroPHP_M[$t16] = chr($t17 & 255); $__astroPHP_M[$t16 + 1] = chr(($t17 >> 8) & 255); $__astroPHP_M[$t16 + 2] = chr(($t17 >> 16) & 255); $__astroPHP_M[$t16 + 3] = chr(($t17 >> 24) & 255);
$t18 = $l1 + 548; if ($t18 < 0 || $t18 + 4 > $__astroPHP_N) __oob($t18);
$t19 = $l3 + 104; $t20 = unpack('V', $__astroPHP_M, $t18)[1]; if ($t19 < 0 || $t19 + 4 > $__astroPHP_N) __oob($t19);
$__astroPHP_M[$t19] = chr($t20 & 255); $__astroPHP_M[$t19 + 1] = chr(($t20 >> 8) & 255); $__astroPHP_M[$t19 + 2] = chr(($t20 >> 16) & 255); $__astroPHP_M[$t19 + 3] = chr(($t20 >> 24) & 255);
$t21 = $l1 + 206; if ($t21 < 0 || $t21 + 2 > $__astroPHP_N) __oob($t21);
$t22 = $l3 + 68; $t23 = (ord($__astroPHP_M[$t21]) | (ord($__astroPHP_M[$t21 + 1]) << 8)); if ($t22 < 0 || $t22 + 2 > $__astroPHP_N) __oob($t22);
$__astroPHP_M[$t22] = chr($t23 & 255); $__astroPHP_M[$t22 + 1] = chr(($t23 >> 8) & 255);
$t24 = $l1 + 36; if ($t24 < 0 || $t24 + 4 > $__astroPHP_N) __oob($t24);
$t25 = $l3 + 64; $t26 = unpack('V', $__astroPHP_M, $t24)[1]; if ($t25 < 0 || $t25 + 4 > $__astroPHP_N) __oob($t25);
$__astroPHP_M[$t25] = chr($t26 & 255); $__astroPHP_M[$t25 + 1] = chr(($t26 >> 8) & 255); $__astroPHP_M[$t25 + 2] = chr(($t26 >> 16) & 255); $__astroPHP_M[$t25 + 3] = chr(($t26 >> 24) & 255);
$t27 = $l1 + 56; if ($t27 < 0 || $t27 + 4 > $__astroPHP_N) __oob($t27);
$t28 = $l3 + 60; $t29 = unpack('V', $__astroPHP_M, $t27)[1]; if ($t28 < 0 || $t28 + 4 > $__astroPHP_N) __oob($t28);
$__astroPHP_M[$t28] = chr($t29 & 255); $__astroPHP_M[$t28 + 1] = chr(($t29 >> 8) & 255); $__astroPHP_M[$t28 + 2] = chr(($t29 >> 16) & 255); $__astroPHP_M[$t28 + 3] = chr(($t29 >> 24) & 255);
$t30 = $l1 + 160; if ($t30 < 0 || $t30 + 4 > $__astroPHP_N) __oob($t30);
$l4 = unpack('V', $__astroPHP_M, $t30)[1];
$t31 = $l3 + 52; $t32 = $l4; if ($t31 < 0 || $t31 + 4 > $__astroPHP_N) __oob($t31);
$__astroPHP_M[$t31] = chr($t32 & 255); $__astroPHP_M[$t31 + 1] = chr(($t32 >> 8) & 255); $__astroPHP_M[$t31 + 2] = chr(($t32 >> 16) & 255); $__astroPHP_M[$t31 + 3] = chr(($t32 >> 24) & 255);
$t33 = $l3 + 48; $t34 = ($l4) ? 2147483649 : 2147483648; if ($t33 < 0 || $t33 + 4 > $__astroPHP_N) __oob($t33);
$__astroPHP_M[$t33] = chr($t34 & 255); $__astroPHP_M[$t33 + 1] = chr(($t34 >> 8) & 255); $__astroPHP_M[$t33 + 2] = chr(($t34 >> 16) & 255); $__astroPHP_M[$t33 + 3] = chr(($t34 >> 24) & 255);
$t35 = $l3 + 96; $t36 = $l14; if ($t35 < 0 || $t35 + 8 > $__astroPHP_N) __oob($t35);
__st64($__astroPHP_M, $t35, $t36);
$l5 = ($l12 & 0xFFFFFFFF);
do {
$t37 = (((((($l13 & 0xFFFFFFFF)) + 4294967291) & 0xFFFFFFFF) & 255) > 86);
if ($t37) { break 1; }
$t38 = $l1 + 298; if ($t38 < 0 || $t38 + 1 > $__astroPHP_N) __oob($t38);
$t39 = (((ord($__astroPHP_M[$t38])) & 1) === 0);
if ($t39) { break 1; }
C150::f150($l1, $l5, ((__shru64($l12, 32)) & 0xFFFFFFFF));
} while (false);
$t40 = $l1 + 292; if ($t40 < 0 || $t40 + 4 > $__astroPHP_N) __oob($t40);
$t41 = $l1 + 548; $t42 = unpack('V', $__astroPHP_M, $t40)[1]; if ($t41 < 0 || $t41 + 4 > $__astroPHP_N) __oob($t41);
$__astroPHP_M[$t41] = chr($t42 & 255); $__astroPHP_M[$t41 + 1] = chr(($t42 >> 8) & 255); $__astroPHP_M[$t41 + 2] = chr(($t42 >> 16) & 255); $__astroPHP_M[$t41 + 3] = chr(($t42 >> 24) & 255);
C151::f151(($l3 + 112) & 0xFFFFFFFF, $l1);
$t43 = $l3 + 112; if ($t43 < 0 || $t43 + 8 > $__astroPHP_N) __oob($t43);
$l12 = unpack('P', $__astroPHP_M, $t43)[1];
$t44 = $l3 + 120; if ($t44 < 0 || $t44 + 8 > $__astroPHP_N) __oob($t44);
$l13 = unpack('P', $__astroPHP_M, $t44)[1];
$t45 = $l1 + 296; $t46 = $l13; if ($t45 < 0 || $t45 + 8 > $__astroPHP_N) __oob($t45);
__st64($__astroPHP_M, $t45, $t46);
$t47 = $l1 + 288; $t48 = $l12; if ($t47 < 0 || $t47 + 8 > $__astroPHP_N) __oob($t47);
__st64($__astroPHP_M, $t47, $t48);
$l6 = ($l13 & 0xFFFFFFFF);
do {
do {
do {
do {
do {
do {
do {
do {
$t49 = $l2 & 255;
if ($t49) { break 1; }
do {
do {
$l4 = $l6 & 255;
$t50 = ($l4 + 4294967292) & 0xFFFFFFFF;
if ($t50 === 0) { break 4; } elseif ($t50 === 1) { break 2; } elseif ($t50 === 2) { break 2; } elseif ($t50 === 3) { break 2; } elseif ($t50 === 4) { break 2; } elseif ($t50 === 5) { break 2; } elseif ($t50 === 6) { break 2; } elseif ($t50 === 7) { break 2; } elseif ($t50 === 8) { break 2; } elseif ($t50 === 9) { break 2; } elseif ($t50 === 10) { break 2; } elseif ($t50 === 11) { break 2; } elseif ($t50 === 12) { break 2; } elseif ($t50 === 13) { break 2; } elseif ($t50 === 14) { break 2; } elseif ($t50 === 15) { break 2; } elseif ($t50 === 16) { break 2; } elseif ($t50 === 17) { break 2; } elseif ($t50 === 18) { break 2; } elseif ($t50 === 19) { break 2; } elseif ($t50 === 20) { break 2; } elseif ($t50 === 21) { break 3; } elseif ($t50 === 22) { break 3; } else { break 1; }
} while (false);
$t51 = ((($l4 + 4294967188) & 0xFFFFFFFF) < 2);
if ($t51) { break 3; }
} while (false);
$t52 = (((($l6 + 4294967291) & 0xFFFFFFFF) & 255) < 87);
if ($t52) { break 2; }
} while (false);
$l7 = ($l1 + 312) & 0xFFFFFFFF;
$t53 = $l3 + 100; if ($t53 < 0 || $t53 + 4 > $__astroPHP_N) __oob($t53);
$l8 = unpack('V', $__astroPHP_M, $t53)[1];
$t54 = $l3 + 96; if ($t54 < 0 || $t54 + 4 > $__astroPHP_N) __oob($t54);
$l9 = unpack('V', $__astroPHP_M, $t54)[1];
$t55 = $l3 + 108; if ($t55 < 0 || $t55 + 4 > $__astroPHP_N) __oob($t55);
$l10 = unpack('V', $__astroPHP_M, $t55)[1];
$t56 = $l3 + 104; if ($t56 < 0 || $t56 + 4 > $__astroPHP_N) __oob($t56);
$l4 = unpack('V', $__astroPHP_M, $t56)[1];
$t57 = $l3 + 80; if ($t57 < 0 || $t57 + 8 > $__astroPHP_N) __oob($t57);
$l12 = unpack('P', $__astroPHP_M, $t57)[1];
$t58 = $l3 + 88; if ($t58 < 0 || $t58 + 8 > $__astroPHP_N) __oob($t58);
$l13 = unpack('P', $__astroPHP_M, $t58)[1];
C207::f207($l1, ($l3 + 32) & 0xFFFFFFFF);
$t59 = $l1 + 296; $t60 = $l13; if ($t59 < 0 || $t59 + 8 > $__astroPHP_N) __oob($t59);
__st64($__astroPHP_M, $t59, $t60);
$t61 = $l1 + 288; $t62 = $l12; if ($t61 < 0 || $t61 + 8 > $__astroPHP_N) __oob($t61);
__st64($__astroPHP_M, $t61, $t62);
$t63 = $l1 + 548; $t64 = $l4; if ($t63 < 0 || $t63 + 4 > $__astroPHP_N) __oob($t63);
$__astroPHP_M[$t63] = chr($t64 & 255); $__astroPHP_M[$t63 + 1] = chr(($t64 >> 8) & 255); $__astroPHP_M[$t63 + 2] = chr(($t64 >> 16) & 255); $__astroPHP_M[$t63 + 3] = chr(($t64 >> 24) & 255);
do {
$t65 = $l1 + 328; if ($t65 < 0 || $t65 + 4 > $__astroPHP_N) __oob($t65);
$l11 = unpack('V', $__astroPHP_M, $t65)[1];
$t66 = ($l11 < $l10);
if ($t66) { break 1; }
$t67 = $l1 + 328; $t68 = $l10; if ($t67 < 0 || $t67 + 4 > $__astroPHP_N) __oob($t67);
$__astroPHP_M[$t67] = chr($t68 & 255); $__astroPHP_M[$t67 + 1] = chr(($t68 >> 8) & 255); $__astroPHP_M[$t67 + 2] = chr(($t68 >> 16) & 255); $__astroPHP_M[$t67 + 3] = chr(($t68 >> 24) & 255);
$t69 = ($l11 === $l10);
if ($t69) { break 1; }
$t70 = $l1 + 324; if ($t70 < 0 || $t70 + 4 > $__astroPHP_N) __oob($t70);
$l4 = ((unpack('V', $__astroPHP_M, $t70)[1]) + (($l10 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l10 = ($l11 - $l10) & 0xFFFFFFFF;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l4 = $l4;
C208::f208($l4);
$l4 = ($l4 + 4) & 0xFFFFFFFF;
$l11 = ($l10 + 4294967295) & 0xFFFFFFFF;
$l10 = $l11;
$t71 = $l11;
if ($t71) { continue 1; }
break;
}
} while (false);
do {
$t72 = $l7; if ($t72 < 0 || $t72 + 4 > $__astroPHP_N) __oob($t72);
$t73 = ((unpack('V', $__astroPHP_M, $t72)[1]) === 0);
if ($t73) { break 1; }
C208::f208($l7);
} while (false);
$t74 = $l1 + 316; $t75 = $l8; if ($t74 < 0 || $t74 + 4 > $__astroPHP_N) __oob($t74);
$__astroPHP_M[$t74] = chr($t75 & 255); $__astroPHP_M[$t74 + 1] = chr(($t75 >> 8) & 255); $__astroPHP_M[$t74 + 2] = chr(($t75 >> 16) & 255); $__astroPHP_M[$t74 + 3] = chr(($t75 >> 24) & 255);
$t76 = $l1 + 312; $t77 = $l9; if ($t76 < 0 || $t76 + 4 > $__astroPHP_N) __oob($t76);
$__astroPHP_M[$t76] = chr($t77 & 255); $__astroPHP_M[$t76 + 1] = chr(($t77 >> 8) & 255); $__astroPHP_M[$t76 + 2] = chr(($t77 >> 16) & 255); $__astroPHP_M[$t76 + 3] = chr(($t77 >> 24) & 255);
$t78 = (($l6 & 255) + 4294967271) & 0xFFFFFFFF;
if ($t78 === 0) { break 2; } elseif ($t78 === 1) { break 2; } elseif ($t78 === 2) { break 4; } elseif ($t78 === 3) { break 4; } elseif ($t78 === 4) { break 4; } elseif ($t78 === 5) { break 4; } elseif ($t78 === 6) { break 4; } elseif ($t78 === 7) { break 4; } elseif ($t78 === 8) { break 4; } elseif ($t78 === 9) { break 4; } elseif ($t78 === 10) { break 4; } elseif ($t78 === 11) { break 4; } elseif ($t78 === 12) { break 4; } elseif ($t78 === 13) { break 4; } elseif ($t78 === 14) { break 4; } elseif ($t78 === 15) { break 4; } elseif ($t78 === 16) { break 4; } elseif ($t78 === 17) { break 4; } elseif ($t78 === 18) { break 4; } elseif ($t78 === 19) { break 4; } elseif ($t78 === 20) { break 4; } elseif ($t78 === 21) { break 4; } elseif ($t78 === 22) { break 4; } elseif ($t78 === 23) { break 4; } elseif ($t78 === 24) { break 4; } elseif ($t78 === 25) { break 4; } elseif ($t78 === 26) { break 4; } elseif ($t78 === 27) { break 4; } elseif ($t78 === 28) { break 4; } elseif ($t78 === 29) { break 4; } elseif ($t78 === 30) { break 4; } elseif ($t78 === 31) { break 4; } elseif ($t78 === 32) { break 4; } elseif ($t78 === 33) { break 4; } elseif ($t78 === 34) { break 4; } elseif ($t78 === 35) { break 4; } elseif ($t78 === 36) { break 4; } elseif ($t78 === 37) { break 4; } elseif ($t78 === 38) { break 4; } elseif ($t78 === 39) { break 4; } elseif ($t78 === 40) { break 4; } elseif ($t78 === 41) { break 4; } elseif ($t78 === 42) { break 4; } elseif ($t78 === 43) { break 4; } elseif ($t78 === 44) { break 4; } elseif ($t78 === 45) { break 4; } elseif ($t78 === 46) { break 4; } elseif ($t78 === 47) { break 4; } elseif ($t78 === 48) { break 4; } elseif ($t78 === 49) { break 4; } elseif ($t78 === 50) { break 4; } elseif ($t78 === 51) { break 4; } elseif ($t78 === 52) { break 4; } elseif ($t78 === 53) { break 4; } elseif ($t78 === 54) { break 4; } elseif ($t78 === 55) { break 4; } elseif ($t78 === 56) { break 4; } elseif ($t78 === 57) { break 4; } elseif ($t78 === 58) { break 4; } elseif ($t78 === 59) { break 4; } elseif ($t78 === 60) { break 4; } elseif ($t78 === 61) { break 4; } elseif ($t78 === 62) { break 4; } elseif ($t78 === 63) { break 4; } elseif ($t78 === 64) { break 4; } elseif ($t78 === 65) { break 4; } elseif ($t78 === 66) { break 4; } elseif ($t78 === 67) { break 2; } elseif ($t78 === 68) { break 4; } elseif ($t78 === 69) { break 2; } elseif ($t78 === 70) { break 2; } elseif ($t78 === 71) { break 4; } elseif ($t78 === 72) { break 2; } elseif ($t78 === 73) { break 2; } elseif ($t78 === 74) { break 4; } elseif ($t78 === 75) { break 4; } elseif ($t78 === 76) { break 3; } elseif ($t78 === 77) { break 4; } elseif ($t78 === 78) { break 2; } elseif ($t78 === 79) { break 2; } elseif ($t78 === 80) { break 2; } elseif ($t78 === 81) { break 2; } elseif ($t78 === 82) { break 2; } elseif ($t78 === 83) { break 4; } elseif ($t78 === 84) { break 4; } elseif ($t78 === 85) { break 3; } elseif ($t78 === 86) { break 2; } elseif ($t78 === 87) { break 2; } elseif ($t78 === 88) { break 4; } elseif ($t78 === 89) { break 2; } elseif ($t78 === 90) { break 2; } elseif ($t78 === 91) { break 2; } elseif ($t78 === 92) { break 2; } elseif ($t78 === 93) { break 2; } elseif ($t78 === 94) { break 2; } elseif ($t78 === 95) { break 4; } elseif ($t78 === 96) { break 2; } elseif ($t78 === 97) { break 2; } elseif ($t78 === 98) { break 2; } elseif ($t78 === 99) { break 4; } elseif ($t78 === 100) { break 2; } elseif ($t78 === 101) { break 4; } elseif ($t78 === 102) { break 4; } elseif ($t78 === 103) { break 2; } elseif ($t78 === 104) { break 3; } elseif ($t78 === 105) { break 2; } elseif ($t78 === 106) { break 4; } elseif ($t78 === 107) { break 4; } elseif ($t78 === 108) { break 4; } elseif ($t78 === 109) { break 4; } elseif ($t78 === 110) { break 2; } elseif ($t78 === 111) { break 2; } elseif ($t78 === 112) { break 2; } elseif ($t78 === 113) { break 2; } elseif ($t78 === 114) { break 2; } elseif ($t78 === 115) { break 2; } elseif ($t78 === 116) { break 2; } elseif ($t78 === 117) { break 2; } elseif ($t78 === 118) { break 2; } elseif ($t78 === 119) { break 2; } elseif ($t78 === 120) { break 2; } elseif ($t78 === 121) { break 2; } else { break 4; }
} while (false);
$t79 = C606::f606($l1, $l5, 1, 1, 0);
$l11 = $t79;
do {
$t80 = $l3 + 48; if ($t80 < 0 || $t80 + 4 > $__astroPHP_N) __oob($t80);
$t81 = (__s32((unpack('V', $__astroPHP_M, $t80)[1])) < __s32(2147483650));
if ($t81) { break 1; }
$l6 = ($l3 + 48) & 0xFFFFFFFF;
do {
$t82 = $l3 + 56; if ($t82 < 0 || $t82 + 4 > $__astroPHP_N) __oob($t82);
$l4 = unpack('V', $__astroPHP_M, $t82)[1];
$t83 = ($l4 === 0);
if ($t83) { break 1; }
$t84 = $l3 + 52; if ($t84 < 0 || $t84 + 4 > $__astroPHP_N) __oob($t84);
$l1 = unpack('V', $__astroPHP_M, $t84)[1];
$l4 = $l4;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l1 = $l1;
C208::f208($l1);
$l1 = ($l1 + 4) & 0xFFFFFFFF;
$l10 = ($l4 + 4294967295) & 0xFFFFFFFF;
$l4 = $l10;
$t85 = $l10;
if ($t85) { continue 1; }
break;
}
} while (false);
C112::f112($l6, 4, 4);
} while (false);
do {
$t86 = $l3 + 96; if ($t86 < 0 || $t86 + 4 > $__astroPHP_N) __oob($t86);
$t87 = ((unpack('V', $__astroPHP_M, $t86)[1]) === 0);
if ($t87) { break 1; }
C208::f208(($l3 + 96) & 0xFFFFFFFF);
} while (false);
$l1 = $l11;
$l4 = 32;
break 6;
} while (false);
C177::f177(($l3 + 16) & 0xFFFFFFFF, $l1, 1);
$t88 = $l3 + 20; if ($t88 < 0 || $t88 + 4 > $__astroPHP_N) __oob($t88);
$l10 = unpack('V', $__astroPHP_M, $t88)[1];
$t89 = $l3 + 16; if ($t89 < 0 || $t89 + 1 > $__astroPHP_N) __oob($t89);
$l11 = ord($__astroPHP_M[$t89]);
C480::f480($l1);
$t90 = $l1 + 548; if ($t90 < 0 || $t90 + 4 > $__astroPHP_N) __oob($t90);
$l6 = unpack('V', $__astroPHP_M, $t90)[1];
do {
do {
$t91 = $l1 + 544; if ($t91 < 0 || $t91 + 4 > $__astroPHP_N) __oob($t91);
$l2 = unpack('V', $__astroPHP_M, $t91)[1];
$t92 = $l2 + 8; if ($t92 < 0 || $t92 + 4 > $__astroPHP_N) __oob($t92);
$l4 = unpack('V', $__astroPHP_M, $t92)[1];
$t93 = $l4 + 16; if ($t93 < 0 || $t93 + 4 > $__astroPHP_N) __oob($t93);
$l7 = unpack('V', $__astroPHP_M, $t93)[1];
$t94 = ($l7 >= 20);
if ($t94) { break 1; }
$l1 = 0;
break 2;
} while (false);
$l1 = 0;
$l7 = (($l7 + 4294967276) & 0xFFFFFFFF) & 4294967292;
$t95 = $l4; if ($t95 < 0 || $t95 + 4 > $__astroPHP_N) __oob($t95);
$t96 = ($l7 < (unpack('V', $__astroPHP_M, $t95)[1]));
if ($t96) { break 1; }
$t97 = $l4 + 16; $t98 = $l7; if ($t97 < 0 || $t97 + 4 > $__astroPHP_N) __oob($t97);
$__astroPHP_M[$t97] = chr($t98 & 255); $__astroPHP_M[$t97 + 1] = chr(($t98 >> 8) & 255); $__astroPHP_M[$t97 + 2] = chr(($t98 >> 16) & 255); $__astroPHP_M[$t97 + 3] = chr(($t98 >> 24) & 255);
$l1 = $l7;
} while (false);
$l4 = $l1;
$l1 = $l4;
do {
$t99 = $l4;
if ($t99) { break 1; }
$t100 = C1786::f1786($l2, 4, 20);
$l1 = $t100;
} while (false);
$l1 = $l1;
$t101 = ($l1 === 0);
if ($t101) { break 3; }
$t102 = $l1 + 16; $t103 = 4294967295; if ($t102 < 0 || $t102 + 4 > $__astroPHP_N) __oob($t102);
$__astroPHP_M[$t102] = chr($t103 & 255); $__astroPHP_M[$t102 + 1] = chr(($t103 >> 8) & 255); $__astroPHP_M[$t102 + 2] = chr(($t103 >> 16) & 255); $__astroPHP_M[$t102 + 3] = chr(($t103 >> 24) & 255);
$t104 = $l1 + 12; $t105 = $l10; if ($t104 < 0 || $t104 + 4 > $__astroPHP_N) __oob($t104);
$__astroPHP_M[$t104] = chr($t105 & 255); $__astroPHP_M[$t104 + 1] = chr(($t105 >> 8) & 255); $__astroPHP_M[$t104 + 2] = chr(($t105 >> 16) & 255); $__astroPHP_M[$t104 + 3] = chr(($t105 >> 24) & 255);
$t106 = $l1 + 8; $t107 = $l11; if ($t106 < 0 || $t106 + 1 > $__astroPHP_N) __oob($t106);
$__astroPHP_M[$t106] = chr($t107 & 255);
$t108 = $l1 + 4; $t109 = $l6; if ($t108 < 0 || $t108 + 4 > $__astroPHP_N) __oob($t108);
$__astroPHP_M[$t108] = chr($t109 & 255); $__astroPHP_M[$t108 + 1] = chr(($t109 >> 8) & 255); $__astroPHP_M[$t108 + 2] = chr(($t109 >> 16) & 255); $__astroPHP_M[$t108 + 3] = chr(($t109 >> 24) & 255);
$t110 = $l1; $t111 = $l5; if ($t110 < 0 || $t110 + 4 > $__astroPHP_N) __oob($t110);
$__astroPHP_M[$t110] = chr($t111 & 255); $__astroPHP_M[$t110 + 1] = chr(($t111 >> 8) & 255); $__astroPHP_M[$t110 + 2] = chr(($t111 >> 16) & 255); $__astroPHP_M[$t110 + 3] = chr(($t111 >> 24) & 255);
$l1 = $l1;
$l4 = 6;
break 5;
} while (false);
C451::f451(($l3 + 24) & 0xFFFFFFFF, $l1);
$t112 = $l3 + 28; if ($t112 < 0 || $t112 + 4 > $__astroPHP_N) __oob($t112);
$l10 = unpack('V', $__astroPHP_M, $t112)[1];
$t113 = $l3 + 24; if ($t113 < 0 || $t113 + 1 > $__astroPHP_N) __oob($t113);
$l11 = ord($__astroPHP_M[$t113]);
C480::f480($l1);
$t114 = $l1 + 548; if ($t114 < 0 || $t114 + 4 > $__astroPHP_N) __oob($t114);
$l6 = unpack('V', $__astroPHP_M, $t114)[1];
do {
do {
$t115 = $l1 + 544; if ($t115 < 0 || $t115 + 4 > $__astroPHP_N) __oob($t115);
$l2 = unpack('V', $__astroPHP_M, $t115)[1];
$t116 = $l2 + 8; if ($t116 < 0 || $t116 + 4 > $__astroPHP_N) __oob($t116);
$l4 = unpack('V', $__astroPHP_M, $t116)[1];
$t117 = $l4 + 16; if ($t117 < 0 || $t117 + 4 > $__astroPHP_N) __oob($t117);
$l7 = unpack('V', $__astroPHP_M, $t117)[1];
$t118 = ($l7 >= 20);
if ($t118) { break 1; }
$l1 = 0;
break 2;
} while (false);
$l1 = 0;
$l7 = (($l7 + 4294967276) & 0xFFFFFFFF) & 4294967292;
$t119 = $l4; if ($t119 < 0 || $t119 + 4 > $__astroPHP_N) __oob($t119);
$t120 = ($l7 < (unpack('V', $__astroPHP_M, $t119)[1]));
if ($t120) { break 1; }
$t121 = $l4 + 16; $t122 = $l7; if ($t121 < 0 || $t121 + 4 > $__astroPHP_N) __oob($t121);
$__astroPHP_M[$t121] = chr($t122 & 255); $__astroPHP_M[$t121 + 1] = chr(($t122 >> 8) & 255); $__astroPHP_M[$t121 + 2] = chr(($t122 >> 16) & 255); $__astroPHP_M[$t121 + 3] = chr(($t122 >> 24) & 255);
$l1 = $l7;
} while (false);
$l4 = $l1;
$l1 = $l4;
do {
$t123 = $l4;
if ($t123) { break 1; }
$t124 = C1786::f1786($l2, 4, 20);
$l1 = $t124;
} while (false);
$l1 = $l1;
$t125 = ($l1 === 0);
if ($t125) { break 2; }
$t126 = $l1 + 16; $t127 = 4294967295; if ($t126 < 0 || $t126 + 4 > $__astroPHP_N) __oob($t126);
$__astroPHP_M[$t126] = chr($t127 & 255); $__astroPHP_M[$t126 + 1] = chr(($t127 >> 8) & 255); $__astroPHP_M[$t126 + 2] = chr(($t127 >> 16) & 255); $__astroPHP_M[$t126 + 3] = chr(($t127 >> 24) & 255);
$t128 = $l1 + 12; $t129 = $l10; if ($t128 < 0 || $t128 + 4 > $__astroPHP_N) __oob($t128);
$__astroPHP_M[$t128] = chr($t129 & 255); $__astroPHP_M[$t128 + 1] = chr(($t129 >> 8) & 255); $__astroPHP_M[$t128 + 2] = chr(($t129 >> 16) & 255); $__astroPHP_M[$t128 + 3] = chr(($t129 >> 24) & 255);
$t130 = $l1 + 8; $t131 = $l11; if ($t130 < 0 || $t130 + 1 > $__astroPHP_N) __oob($t130);
$__astroPHP_M[$t130] = chr($t131 & 255);
$t132 = $l1 + 4; $t133 = $l6; if ($t132 < 0 || $t132 + 4 > $__astroPHP_N) __oob($t132);
$__astroPHP_M[$t132] = chr($t133 & 255); $__astroPHP_M[$t132 + 1] = chr(($t133 >> 8) & 255); $__astroPHP_M[$t132 + 2] = chr(($t133 >> 16) & 255); $__astroPHP_M[$t132 + 3] = chr(($t133 >> 24) & 255);
$t134 = $l1; $t135 = $l5; if ($t134 < 0 || $t134 + 4 > $__astroPHP_N) __oob($t134);
$__astroPHP_M[$t134] = chr($t135 & 255); $__astroPHP_M[$t134 + 1] = chr(($t135 >> 8) & 255); $__astroPHP_M[$t134 + 2] = chr(($t135 >> 16) & 255); $__astroPHP_M[$t134 + 3] = chr(($t135 >> 24) & 255);
$l1 = $l1;
$l4 = 6;
break 4;
} while (false);
do {
do {
$t136 = (($l2 & 255) === 0);
if ($t136) { break 1; }
$t137 = (($l6 & 255) !== 108);
if ($t137) { break 2; }
break 4;
} while (false);
$t138 = (($l6 & 255) !== 134);
if ($t138) { break 3; }
} while (false);
C543::f543(($l3 + 112) & 0xFFFFFFFF, $l1);
do {
do {
$t139 = $l1 + 544; if ($t139 < 0 || $t139 + 4 > $__astroPHP_N) __oob($t139);
$l6 = unpack('V', $__astroPHP_M, $t139)[1];
$t140 = $l6 + 8; if ($t140 < 0 || $t140 + 4 > $__astroPHP_N) __oob($t140);
$l10 = unpack('V', $__astroPHP_M, $t140)[1];
$t141 = $l10 + 16; if ($t141 < 0 || $t141 + 4 > $__astroPHP_N) __oob($t141);
$l11 = unpack('V', $__astroPHP_M, $t141)[1];
$t142 = ($l11 >= 28);
if ($t142) { break 1; }
$l4 = 0;
break 2;
} while (false);
$l4 = 0;
$l11 = (($l11 + 4294967268) & 0xFFFFFFFF) & 4294967292;
$t143 = $l10; if ($t143 < 0 || $t143 + 4 > $__astroPHP_N) __oob($t143);
$t144 = ($l11 < (unpack('V', $__astroPHP_M, $t143)[1]));
if ($t144) { break 1; }
$t145 = $l10 + 16; $t146 = $l11; if ($t145 < 0 || $t145 + 4 > $__astroPHP_N) __oob($t145);
$__astroPHP_M[$t145] = chr($t146 & 255); $__astroPHP_M[$t145 + 1] = chr(($t146 >> 8) & 255); $__astroPHP_M[$t145 + 2] = chr(($t146 >> 16) & 255); $__astroPHP_M[$t145 + 3] = chr(($t146 >> 24) & 255);
$l4 = $l11;
} while (false);
$l10 = $l4;
$l4 = $l10;
do {
$t147 = $l10;
if ($t147) { break 1; }
$t148 = C1786::f1786($l6, 4, 28);
$l4 = $t148;
} while (false);
$l4 = $l4;
$t149 = ($l4 === 0);
if ($t149) { break 1; }
$t150 = $l3 + 136; if ($t150 < 0 || $t150 + 4 > $__astroPHP_N) __oob($t150);
$t151 = $l4 + 24; $t152 = unpack('V', $__astroPHP_M, $t150)[1]; if ($t151 < 0 || $t151 + 4 > $__astroPHP_N) __oob($t151);
$__astroPHP_M[$t151] = chr($t152 & 255); $__astroPHP_M[$t151 + 1] = chr(($t152 >> 8) & 255); $__astroPHP_M[$t151 + 2] = chr(($t152 >> 16) & 255); $__astroPHP_M[$t151 + 3] = chr(($t152 >> 24) & 255);
$t153 = $l3 + 128; if ($t153 < 0 || $t153 + 8 > $__astroPHP_N) __oob($t153);
$t154 = $l4 + 16; $t155 = unpack('P', $__astroPHP_M, $t153)[1]; if ($t154 < 0 || $t154 + 8 > $__astroPHP_N) __oob($t154);
__st64($__astroPHP_M, $t154, $t155);
$t156 = $l3 + 120; if ($t156 < 0 || $t156 + 8 > $__astroPHP_N) __oob($t156);
$t157 = $l4 + 8; $t158 = unpack('P', $__astroPHP_M, $t156)[1]; if ($t157 < 0 || $t157 + 8 > $__astroPHP_N) __oob($t157);
__st64($__astroPHP_M, $t157, $t158);
$t159 = $l3 + 112; if ($t159 < 0 || $t159 + 8 > $__astroPHP_N) __oob($t159);
$t160 = $l4; $t161 = unpack('P', $__astroPHP_M, $t159)[1]; if ($t160 < 0 || $t160 + 8 > $__astroPHP_N) __oob($t160);
__st64($__astroPHP_M, $t160, $t161);
C480::f480($l1);
$t162 = $l1 + 548; if ($t162 < 0 || $t162 + 4 > $__astroPHP_N) __oob($t162);
$l11 = unpack('V', $__astroPHP_M, $t162)[1];
do {
do {
$t163 = $l1 + 544; if ($t163 < 0 || $t163 + 4 > $__astroPHP_N) __oob($t163);
$l7 = unpack('V', $__astroPHP_M, $t163)[1];
$t164 = $l7 + 8; if ($t164 < 0 || $t164 + 4 > $__astroPHP_N) __oob($t164);
$l10 = unpack('V', $__astroPHP_M, $t164)[1];
$t165 = $l10 + 16; if ($t165 < 0 || $t165 + 4 > $__astroPHP_N) __oob($t165);
$l6 = unpack('V', $__astroPHP_M, $t165)[1];
$t166 = ($l6 >= 20);
if ($t166) { break 1; }
$l1 = 0;
break 2;
} while (false);
$l1 = 0;
$l6 = (($l6 + 4294967276) & 0xFFFFFFFF) & 4294967292;
$t167 = $l10; if ($t167 < 0 || $t167 + 4 > $__astroPHP_N) __oob($t167);
$t168 = ($l6 < (unpack('V', $__astroPHP_M, $t167)[1]));
if ($t168) { break 1; }
$t169 = $l10 + 16; $t170 = $l6; if ($t169 < 0 || $t169 + 4 > $__astroPHP_N) __oob($t169);
$__astroPHP_M[$t169] = chr($t170 & 255); $__astroPHP_M[$t169 + 1] = chr(($t170 >> 8) & 255); $__astroPHP_M[$t169 + 2] = chr(($t170 >> 16) & 255); $__astroPHP_M[$t169 + 3] = chr(($t170 >> 24) & 255);
$l1 = $l6;
} while (false);
$l10 = $l1;
$l1 = $l10;
do {
$t171 = $l10;
if ($t171) { break 1; }
$t172 = C1786::f1786($l7, 4, 20);
$l1 = $t172;
} while (false);
$l1 = $l1;
$t173 = ($l1 === 0);
if ($t173) { break 1; }
$t174 = $l1 + 16; $t175 = 4294967295; if ($t174 < 0 || $t174 + 4 > $__astroPHP_N) __oob($t174);
$__astroPHP_M[$t174] = chr($t175 & 255); $__astroPHP_M[$t174 + 1] = chr(($t175 >> 8) & 255); $__astroPHP_M[$t174 + 2] = chr(($t175 >> 16) & 255); $__astroPHP_M[$t174 + 3] = chr(($t175 >> 24) & 255);
$t176 = $l1 + 12; $t177 = $l4; if ($t176 < 0 || $t176 + 4 > $__astroPHP_N) __oob($t176);
$__astroPHP_M[$t176] = chr($t177 & 255); $__astroPHP_M[$t176 + 1] = chr(($t177 >> 8) & 255); $__astroPHP_M[$t176 + 2] = chr(($t177 >> 16) & 255); $__astroPHP_M[$t176 + 3] = chr(($t177 >> 24) & 255);
$t178 = $l1 + 8; $t179 = 7; if ($t178 < 0 || $t178 + 1 > $__astroPHP_N) __oob($t178);
$__astroPHP_M[$t178] = chr($t179 & 255);
$t180 = $l1 + 4; $t181 = $l11; if ($t180 < 0 || $t180 + 4 > $__astroPHP_N) __oob($t180);
$__astroPHP_M[$t180] = chr($t181 & 255); $__astroPHP_M[$t180 + 1] = chr(($t181 >> 8) & 255); $__astroPHP_M[$t180 + 2] = chr(($t181 >> 16) & 255); $__astroPHP_M[$t180 + 3] = chr(($t181 >> 24) & 255);
$t182 = $l1; $t183 = $l5; if ($t182 < 0 || $t182 + 4 > $__astroPHP_N) __oob($t182);
$__astroPHP_M[$t182] = chr($t183 & 255); $__astroPHP_M[$t182 + 1] = chr(($t183 >> 8) & 255); $__astroPHP_M[$t182 + 2] = chr(($t183 >> 16) & 255); $__astroPHP_M[$t182 + 3] = chr(($t183 >> 24) & 255);
$l1 = $l1;
$l4 = 6;
break 3;
} while (false);
C1787::f1787();
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C484::f484($l1);
C608::f608(($l3 + 8) & 0xFFFFFFFF, $l1, $l5, 1, $l2);
$t184 = $l3 + 12; if ($t184 < 0 || $t184 + 4 > $__astroPHP_N) __oob($t184);
$l1 = unpack('V', $__astroPHP_M, $t184)[1];
$l4 = 32;
} while (false);
$t185 = $l0 + 4; $t186 = $l1; if ($t185 < 0 || $t185 + 4 > $__astroPHP_N) __oob($t185);
$__astroPHP_M[$t185] = chr($t186 & 255); $__astroPHP_M[$t185 + 1] = chr(($t186 >> 8) & 255); $__astroPHP_M[$t185 + 2] = chr(($t186 >> 16) & 255); $__astroPHP_M[$t185 + 3] = chr(($t186 >> 24) & 255);
$t187 = $l0; $t188 = $l4; if ($t187 < 0 || $t187 + 1 > $__astroPHP_N) __oob($t187);
$__astroPHP_M[$t187] = chr($t188 & 255);
$__astroPHP_G0 = ($l3 + 144) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
