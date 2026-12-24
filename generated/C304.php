<?php
namespace AstroPHP\Internal\Generated;
final class C304 {
public static function f304($l0, $l1, $l2, $l3) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l4 = ($__astroPHP_G0 - 64) & 0xFFFFFFFF;
$__astroPHP_G0 = $l4;
C1569::f1569(($l4 + 56) & 0xFFFFFFFF, $l1);
$t0 = $l4 + 56; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$t1 = $l4 + 60; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
C1741::f1741(($l4 + 48) & 0xFFFFFFFF, unpack('V', $__astroPHP_M, $t0)[1], unpack('V', $__astroPHP_M, $t1)[1], $l2, $l3);
do {
$t2 = $l4 + 52; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$l5 = unpack('V', $__astroPHP_M, $t2)[1];
$t3 = ($l5 === 0);
if ($t3) { break 1; }
do {
do {
do {
$t4 = $l4 + 48; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$l3 = unpack('V', $__astroPHP_M, $t4)[1];
$t5 = $l3; if ($t5 < 0 || $t5 + 1 > $__astroPHP_N) __oob($t5);
$t6 = ((ord($__astroPHP_M[$t5])) + 4294967263) & 0xFFFFFFFF;
if ($t6 === 0) { break 1; } elseif ($t6 === 1) { break 3; } elseif ($t6 === 2) { break 3; } elseif ($t6 === 3) { break 3; } elseif ($t6 === 4) { break 3; } elseif ($t6 === 5) { break 3; } elseif ($t6 === 6) { break 3; } elseif ($t6 === 7) { break 3; } elseif ($t6 === 8) { break 3; } elseif ($t6 === 9) { break 2; } else { break 3; }
} while (false);
$t7 = $l1 + 15; $t8 = 1; if ($t7 < 0 || $t7 + 1 > $__astroPHP_N) __oob($t7);
$__astroPHP_M[$t7] = chr($t8 & 255);
break 3;
} while (false);
$t9 = $l1 + 12; if ($t9 < 0 || $t9 + 1 > $__astroPHP_N) __oob($t9);
$t10 = ((ord($__astroPHP_M[$t9])) === 0);
if ($t10) { break 1; }
$l6 = ($l3 + $l5) & 0xFFFFFFFF;
$l2 = 0;
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
$l2 = $l2;
$t11 = (($l3 + $l2) & 0xFFFFFFFF); if ($t11 < 0 || $t11 + 1 > $__astroPHP_N) __oob($t11);
$t12 = ((ord($__astroPHP_M[$t11])) !== 42);
if ($t12) { break 2; }
$l7 = ($l2 + 1) & 0xFFFFFFFF;
$l2 = $l7;
$t13 = ($l5 === $l7);
if ($t13) { break 4; }
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t14 = ($l5 < 9);
if ($t14) { break 1; }
$l5 = ($l6 + 4294967288) & 0xFFFFFFFF;
C825::f825(($l4 + 40) & 0xFFFFFFFF, 64, $l3, $l5);
$t15 = $l4 + 40; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$t16 = (((unpack('V', $__astroPHP_M, $t15)[1]) & 1) === 0);
if ($t16) { break 1; }
$t17 = $l4 + 44; if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
$l2 = unpack('V', $__astroPHP_M, $t17)[1];
while (true) {
\AstroPHP\Internal\Budget::tick();
do {
do {
do {
do {
$l7 = $l2;
$t18 = C972::f972($l7, $l3);
$l2 = ($t18 + $l3) & 0xFFFFFFFF;
$t19 = (($l2 + 1) & 0xFFFFFFFF); if ($t19 < 0 || $t19 + 1 > $__astroPHP_N) __oob($t19);
$t20 = ((ord($__astroPHP_M[$t19])) + 4294967188) & 0xFFFFFFFF;
if ($t20 === 0) { break 1; } elseif ($t20 === 1) { break 4; } elseif ($t20 === 2) { break 4; } elseif ($t20 === 3) { break 4; } elseif ($t20 === 4) { break 2; } else { break 4; }
} while (false);
$t21 = (($l2 + 2) & 0xFFFFFFFF); if ($t21 < 0 || $t21 + 4 > $__astroPHP_N) __oob($t21);
$t22 = (($l2 + 6) & 0xFFFFFFFF); if ($t22 < 0 || $t22 + 2 > $__astroPHP_N) __oob($t22);
$t23 = (((unpack('V', $__astroPHP_M, $t21)[1]) | (((ord($__astroPHP_M[$t22]) | (ord($__astroPHP_M[$t22 + 1]) << 8))) << (32 & 63))) === 111546447782761);
if ($t23) { break 2; }
break 3;
} while (false);
$t24 = (($l2 + 2) & 0xFFFFFFFF); if ($t24 < 0 || $t24 + 4 > $__astroPHP_N) __oob($t24);
$t25 = (($l2 + 8) & 0xFFFFFFFF); if ($t25 < 0 || $t25 + 1 > $__astroPHP_N) __oob($t25);
$t26 = (($l2 + 6) & 0xFFFFFFFF); if ($t26 < 0 || $t26 + 2 > $__astroPHP_N) __oob($t26);
$t27 = (((unpack('V', $__astroPHP_M, $t24)[1]) | (((ord($__astroPHP_M[$t25])) << (48 & 63)) | (((ord($__astroPHP_M[$t26]) | (ord($__astroPHP_M[$t26 + 1]) << 8))) << (32 & 63)))) !== 28559206348186994);
if ($t27) { break 2; }
} while (false);
$t28 = $l1 + 15; $t29 = 3; if ($t28 < 0 || $t28 + 1 > $__astroPHP_N) __oob($t28);
$__astroPHP_M[$t28] = chr($t29 & 255);
break 5;
} while (false);
C825::f825(($l4 + 32) & 0xFFFFFFFF, 64, ($l7 + 1) & 0xFFFFFFFF, $l5);
$t30 = $l4 + 36; if ($t30 < 0 || $t30 + 4 > $__astroPHP_N) __oob($t30);
$l2 = unpack('V', $__astroPHP_M, $t30)[1];
$t31 = $l4 + 32; if ($t31 < 0 || $t31 + 4 > $__astroPHP_N) __oob($t31);
$t32 = (unpack('V', $__astroPHP_M, $t31)[1]) & 1;
if ($t32) { continue 1; }
break;
}
} while (false);
$t33 = $l1 + 15; $t34 = 2; if ($t33 < 0 || $t33 + 1 > $__astroPHP_N) __oob($t33);
$__astroPHP_M[$t33] = chr($t34 & 255);
break 2;
} while (false);
$l6 = (($l5 > 1)) ? $l5 : 1;
$l2 = 0;
do {
do {
do {
do {
do {
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
do {
$l2 = $l2;
$l7 = ($l3 + $l2) & 0xFFFFFFFF;
$t35 = $l7; if ($t35 < 0 || $t35 + 1 > $__astroPHP_N) __oob($t35);
$t36 = ((ord($__astroPHP_M[$t35])) + 4294967287) & 0xFFFFFFFF;
if ($t36 === 0) { break 1; } elseif ($t36 === 1) { break 1; } elseif ($t36 === 2) { break 3; } elseif ($t36 === 3) { break 1; } elseif ($t36 === 4) { break 1; } elseif ($t36 === 5) { break 3; } elseif ($t36 === 6) { break 3; } elseif ($t36 === 7) { break 3; } elseif ($t36 === 8) { break 3; } elseif ($t36 === 9) { break 3; } elseif ($t36 === 10) { break 3; } elseif ($t36 === 11) { break 3; } elseif ($t36 === 12) { break 3; } elseif ($t36 === 13) { break 3; } elseif ($t36 === 14) { break 3; } elseif ($t36 === 15) { break 3; } elseif ($t36 === 16) { break 3; } elseif ($t36 === 17) { break 3; } elseif ($t36 === 18) { break 3; } elseif ($t36 === 19) { break 3; } elseif ($t36 === 20) { break 3; } elseif ($t36 === 21) { break 3; } elseif ($t36 === 22) { break 3; } elseif ($t36 === 23) { break 1; } elseif ($t36 === 24) { break 3; } elseif ($t36 === 25) { break 3; } elseif ($t36 === 26) { break 7; } elseif ($t36 === 27) { break 3; } elseif ($t36 === 28) { break 3; } elseif ($t36 === 29) { break 3; } elseif ($t36 === 30) { break 3; } elseif ($t36 === 31) { break 3; } elseif ($t36 === 32) { break 3; } elseif ($t36 === 33) { break 3; } elseif ($t36 === 34) { break 3; } elseif ($t36 === 35) { break 3; } elseif ($t36 === 36) { break 3; } elseif ($t36 === 37) { break 3; } elseif ($t36 === 38) { break 3; } elseif ($t36 === 39) { break 3; } elseif ($t36 === 40) { break 3; } elseif ($t36 === 41) { break 3; } elseif ($t36 === 42) { break 3; } elseif ($t36 === 43) { break 3; } elseif ($t36 === 44) { break 3; } elseif ($t36 === 45) { break 3; } elseif ($t36 === 46) { break 3; } elseif ($t36 === 47) { break 3; } elseif ($t36 === 48) { break 3; } elseif ($t36 === 49) { break 3; } elseif ($t36 === 50) { break 3; } elseif ($t36 === 51) { break 3; } elseif ($t36 === 52) { break 3; } elseif ($t36 === 53) { break 3; } elseif ($t36 === 54) { break 3; } elseif ($t36 === 55) { break 4; } elseif ($t36 === 56) { break 3; } elseif ($t36 === 57) { break 3; } elseif ($t36 === 58) { break 3; } elseif ($t36 === 59) { break 3; } elseif ($t36 === 60) { break 3; } elseif ($t36 === 61) { break 3; } elseif ($t36 === 62) { break 3; } elseif ($t36 === 63) { break 3; } elseif ($t36 === 64) { break 3; } elseif ($t36 === 65) { break 3; } elseif ($t36 === 66) { break 3; } elseif ($t36 === 67) { break 3; } elseif ($t36 === 68) { break 3; } elseif ($t36 === 69) { break 3; } elseif ($t36 === 70) { break 3; } elseif ($t36 === 71) { break 3; } elseif ($t36 === 72) { break 3; } elseif ($t36 === 73) { break 3; } elseif ($t36 === 74) { break 3; } elseif ($t36 === 75) { break 3; } elseif ($t36 === 76) { break 3; } elseif ($t36 === 77) { break 3; } elseif ($t36 === 78) { break 3; } elseif ($t36 === 79) { break 3; } elseif ($t36 === 80) { break 3; } elseif ($t36 === 81) { break 3; } elseif ($t36 === 82) { break 3; } elseif ($t36 === 83) { break 3; } elseif ($t36 === 84) { break 3; } elseif ($t36 === 85) { break 3; } elseif ($t36 === 86) { break 3; } elseif ($t36 === 87) { break 3; } elseif ($t36 === 88) { break 3; } elseif ($t36 === 89) { break 3; } elseif ($t36 === 90) { break 5; } elseif ($t36 === 91) { break 3; } elseif ($t36 === 92) { break 3; } elseif ($t36 === 93) { break 3; } elseif ($t36 === 94) { break 3; } elseif ($t36 === 95) { break 3; } elseif ($t36 === 96) { break 5; } elseif ($t36 === 97) { break 3; } elseif ($t36 === 98) { break 3; } elseif ($t36 === 99) { break 3; } elseif ($t36 === 100) { break 3; } elseif ($t36 === 101) { break 5; } elseif ($t36 === 102) { break 3; } elseif ($t36 === 103) { break 3; } elseif ($t36 === 104) { break 3; } elseif ($t36 === 105) { break 3; } elseif ($t36 === 106) { break 3; } elseif ($t36 === 107) { break 3; } elseif ($t36 === 108) { break 3; } elseif ($t36 === 109) { break 5; } elseif ($t36 === 110) { break 6; } else { break 3; }
} while (false);
$l7 = ($l2 + 1) & 0xFFFFFFFF;
$l2 = $l7;
$t37 = ($l6 !== $l7);
if ($t37) { continue 1; }
break 8;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t38 = ($l5 < 9);
if ($t38) { break 6; }
$l5 = ((($l3 + $l5) & 0xFFFFFFFF) + 4294967288) & 0xFFFFFFFF;
C825::f825(($l4 + 16) & 0xFFFFFFFF, 64, $l3, $l5);
$t39 = $l4 + 16; if ($t39 < 0 || $t39 + 4 > $__astroPHP_N) __oob($t39);
$t40 = (((unpack('V', $__astroPHP_M, $t39)[1]) & 1) === 0);
if ($t40) { break 6; }
$t41 = $l4 + 20; if ($t41 < 0 || $t41 + 4 > $__astroPHP_N) __oob($t41);
$l2 = unpack('V', $__astroPHP_M, $t41)[1];
while (true) {
\AstroPHP\Internal\Budget::tick();
do {
do {
do {
do {
$l7 = $l2;
$t42 = C972::f972($l7, $l3);
$l2 = ($t42 + $l3) & 0xFFFFFFFF;
$t43 = (($l2 + 1) & 0xFFFFFFFF); if ($t43 < 0 || $t43 + 1 > $__astroPHP_N) __oob($t43);
$t44 = ((ord($__astroPHP_M[$t43])) + 4294967188) & 0xFFFFFFFF;
if ($t44 === 0) { break 1; } elseif ($t44 === 1) { break 4; } elseif ($t44 === 2) { break 4; } elseif ($t44 === 3) { break 4; } elseif ($t44 === 4) { break 2; } else { break 4; }
} while (false);
$t45 = (($l2 + 2) & 0xFFFFFFFF); if ($t45 < 0 || $t45 + 4 > $__astroPHP_N) __oob($t45);
$t46 = (($l2 + 6) & 0xFFFFFFFF); if ($t46 < 0 || $t46 + 2 > $__astroPHP_N) __oob($t46);
$t47 = (((unpack('V', $__astroPHP_M, $t45)[1]) | (((ord($__astroPHP_M[$t46]) | (ord($__astroPHP_M[$t46 + 1]) << 8))) << (32 & 63))) === 111546447782761);
if ($t47) { break 2; }
break 3;
} while (false);
$t48 = (($l2 + 2) & 0xFFFFFFFF); if ($t48 < 0 || $t48 + 4 > $__astroPHP_N) __oob($t48);
$t49 = (($l2 + 8) & 0xFFFFFFFF); if ($t49 < 0 || $t49 + 1 > $__astroPHP_N) __oob($t49);
$t50 = (($l2 + 6) & 0xFFFFFFFF); if ($t50 < 0 || $t50 + 2 > $__astroPHP_N) __oob($t50);
$t51 = (((unpack('V', $__astroPHP_M, $t48)[1]) | (((ord($__astroPHP_M[$t49])) << (48 & 63)) | (((ord($__astroPHP_M[$t50]) | (ord($__astroPHP_M[$t50 + 1]) << 8))) << (32 & 63)))) !== 28559206348186994);
if ($t51) { break 2; }
} while (false);
$t52 = $l1 + 15; $t53 = 1; if ($t52 < 0 || $t52 + 1 > $__astroPHP_N) __oob($t52);
$__astroPHP_M[$t52] = chr($t53 & 255);
break 8;
} while (false);
C825::f825(($l4 + 8) & 0xFFFFFFFF, 64, ($l7 + 1) & 0xFFFFFFFF, $l5);
$t54 = $l4 + 12; if ($t54 < 0 || $t54 + 4 > $__astroPHP_N) __oob($t54);
$l2 = unpack('V', $__astroPHP_M, $t54)[1];
$t55 = $l4 + 8; if ($t55 < 0 || $t55 + 4 > $__astroPHP_N) __oob($t55);
$t56 = (unpack('V', $__astroPHP_M, $t55)[1]) & 1;
if ($t56) { continue 1; }
break 7;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l6 = ($l2 + 1) & 0xFFFFFFFF;
$t57 = ($l6 >= $l5);
if ($t57) { break 5; }
do {
$l7 = ($l7 + 1) & 0xFFFFFFFF;
$l8 = (($l2 ^ 4294967295) + $l5) & 0xFFFFFFFF;
$t58 = C1775::f1775($l7, $l8, 1082560, 4);
$t59 = $t58;
if ($t59) { break 1; }
do {
$t60 = ($l5 <= $l2);
if ($t60) { break 1; }
do {
$t61 = C1775::f1775($l7, $l8, 1082580, 7);
$t62 = $t61;
if ($t62) { break 1; }
$l2 = $l6;
$t63 = C1775::f1775($l7, $l8, 1082587, 8);
$t64 = ($t63 === 0);
if ($t64) { break 7; }
} while (false);
$t65 = $l1 + 15; $t66 = 1; if ($t65 < 0 || $t65 + 1 > $__astroPHP_N) __oob($t65);
$__astroPHP_M[$t65] = chr($t66 & 255);
break 7;
} while (false);
C1872::f1872($l6, $l5, $l5, 1082564);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t67 = $l1 + 15; $t68 = 7; if ($t67 < 0 || $t67 + 1 > $__astroPHP_N) __oob($t67);
$__astroPHP_M[$t67] = chr($t68 & 255);
break 5;
} while (false);
do {
$t69 = ($l5 < $l2);
if ($t69) { break 1; }
do {
$l6 = ($l5 - $l2) & 0xFFFFFFFF;
$t70 = C1775::f1775($l7, $l6, 1082636, 9);
$t71 = $t70;
if ($t71) { break 1; }
$t72 = C1775::f1775($l7, $l6, 1082645, 9);
$t73 = $t72;
if ($t73) { break 1; }
$t74 = C1775::f1775($l7, $l6, 1082654, 13);
$t75 = $t74;
if ($t75) { break 1; }
$l2 = $l2;
$t76 = C1775::f1775($l7, $l6, 1082667, 15);
$t77 = ($t76 === 0);
if ($t77) { break 5; }
} while (false);
$t78 = $l1 + 15; $t79 = 8; if ($t78 < 0 || $t78 + 1 > $__astroPHP_N) __oob($t78);
$__astroPHP_M[$t78] = chr($t79 & 255);
break 5;
} while (false);
C1872::f1872($l2, $l5, $l5, 1082620);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t80 = ($l5 < $l2);
if ($t80) { break 1; }
do {
$t81 = C1775::f1775($l7, ($l5 - $l2) & 0xFFFFFFFF, 1082612, 7);
$t82 = $t81;
if ($t82) { break 1; }
$l2 = $l2;
break 4;
} while (false);
do {
$t83 = ((($l2 + 7) & 0xFFFFFFFF) < $l5);
if ($t83) { break 1; }
$l2 = $l2;
break 4;
} while (false);
$l2 = $l2;
$t84 = (($l7 + 7) & 0xFFFFFFFF); if ($t84 < 0 || $t84 + 1 > $__astroPHP_N) __oob($t84);
$t85 = (((((ord($__astroPHP_M[$t84])) + 4294967231) & 0xFFFFFFFF) & 255) > 25);
if ($t85) { break 3; }
$t86 = $l1 + 15; $t87 = 6; if ($t86 < 0 || $t86 + 1 > $__astroPHP_N) __oob($t86);
$__astroPHP_M[$t86] = chr($t87 & 255);
break 4;
} while (false);
C1872::f1872($l2, $l5, $l5, 1082596);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l2 = ($l2 + 1) & 0xFFFFFFFF;
} while (false);
do {
$l2 = $l2;
$t88 = ($l5 <= $l2);
if ($t88) { break 1; }
$t89 = C1775::f1775(($l3 + $l2) & 0xFFFFFFFF, ($l5 - $l2) & 0xFFFFFFFF, 1082682, 2);
$t90 = ($t89 === 0);
if ($t90) { break 1; }
do {
do {
$l2 = ($l2 + 2) & 0xFFFFFFFF;
$t91 = ($l5 < $l2);
if ($t91) { break 1; }
$l7 = ($l3 + $l2) & 0xFFFFFFFF;
$l2 = ($l5 - $l2) & 0xFFFFFFFF;
$t92 = C1775::f1775($l7, $l2, 1082700, 6);
$t93 = $t92;
if ($t93) { break 2; }
$t94 = C1775::f1775($l7, $l2, 1082706, 17);
$t95 = ($t94 === 0);
if ($t95) { break 3; }
$t96 = $l0 + 31; $t97 = 1; if ($t96 < 0 || $t96 + 1 > $__astroPHP_N) __oob($t96);
$__astroPHP_M[$t96] = chr($t97 & 255);
$t98 = $l1 + 15; $t99 = 5; if ($t98 < 0 || $t98 + 1 > $__astroPHP_N) __oob($t98);
$__astroPHP_M[$t98] = chr($t99 & 255);
break 4;
} while (false);
C1872::f1872($l2, $l5, $l5, 1082684);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t100 = $l0 + 30; $t101 = 1; if ($t100 < 0 || $t100 + 1 > $__astroPHP_N) __oob($t100);
$__astroPHP_M[$t100] = chr($t101 & 255);
$t102 = $l1 + 15; $t103 = 4; if ($t102 < 0 || $t102 + 1 > $__astroPHP_N) __oob($t102);
$__astroPHP_M[$t102] = chr($t103 & 255);
break 2;
} while (false);
$t104 = ($l5 < 9);
if ($t104) { break 1; }
$l9 = ((($l3 + $l5) & 0xFFFFFFFF) + 4294967288) & 0xFFFFFFFF;
$l7 = $l3;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l2 = $l7;
C825::f825(($l4 + 24) & 0xFFFFFFFF, 64, $l2, $l9);
$l2 = $l2;
do {
$t105 = $l4 + 24; if ($t105 < 0 || $t105 + 4 > $__astroPHP_N) __oob($t105);
$l6 = (unpack('V', $__astroPHP_M, $t105)[1]) & 1;
$t106 = ($l6 === 0);
if ($t106) { break 1; }
$t107 = $l4 + 28; if ($t107 < 0 || $t107 + 4 > $__astroPHP_N) __oob($t107);
$l7 = unpack('V', $__astroPHP_M, $t107)[1];
$l2 = ($l7 + 1) & 0xFFFFFFFF;
$t108 = C972::f972($l7, $l3);
$l7 = $t108;
} while (false);
$l8 = $l7;
$l5 = $l2;
$t109 = ($l6 === 0);
if ($t109) { break 2; }
$l7 = $l5;
do {
do {
do {
$l2 = ($l8 + $l3) & 0xFFFFFFFF;
$t110 = (($l2 + 1) & 0xFFFFFFFF); if ($t110 < 0 || $t110 + 1 > $__astroPHP_N) __oob($t110);
$t111 = ((ord($__astroPHP_M[$t110])) + 4294967188) & 0xFFFFFFFF;
if ($t111 === 0) { break 1; } elseif ($t111 === 1) { continue 4; } elseif ($t111 === 2) { continue 4; } elseif ($t111 === 3) { continue 4; } elseif ($t111 === 4) { break 2; } else { continue 4; }
} while (false);
$l7 = $l5;
$t112 = (($l2 + 2) & 0xFFFFFFFF); if ($t112 < 0 || $t112 + 4 > $__astroPHP_N) __oob($t112);
$t113 = (($l2 + 6) & 0xFFFFFFFF); if ($t113 < 0 || $t113 + 2 > $__astroPHP_N) __oob($t113);
$t114 = (((unpack('V', $__astroPHP_M, $t112)[1]) | (((ord($__astroPHP_M[$t113]) | (ord($__astroPHP_M[$t113 + 1]) << 8))) << (32 & 63))) !== 111546447782761);
if ($t114) { continue 3; }
break 2;
} while (false);
$l7 = $l5;
$t115 = (($l2 + 2) & 0xFFFFFFFF); if ($t115 < 0 || $t115 + 4 > $__astroPHP_N) __oob($t115);
$t116 = (($l2 + 8) & 0xFFFFFFFF); if ($t116 < 0 || $t116 + 1 > $__astroPHP_N) __oob($t116);
$t117 = (($l2 + 6) & 0xFFFFFFFF); if ($t117 < 0 || $t117 + 2 > $__astroPHP_N) __oob($t117);
$t118 = (((unpack('V', $__astroPHP_M, $t115)[1]) | (((ord($__astroPHP_M[$t116])) << (48 & 63)) | (((ord($__astroPHP_M[$t117]) | (ord($__astroPHP_M[$t117 + 1]) << 8))) << (32 & 63)))) !== 28559206348186994);
if ($t118) { continue 2; }
} while (false);
break;
}
$t119 = $l1 + 15; $t120 = 1; if ($t119 < 0 || $t119 + 1 > $__astroPHP_N) __oob($t119);
$__astroPHP_M[$t119] = chr($t120 & 255);
} while (false);
do {
do {
$t121 = $l0 + 8; if ($t121 < 0 || $t121 + 4 > $__astroPHP_N) __oob($t121);
$l3 = unpack('V', $__astroPHP_M, $t121)[1];
$t122 = ($l3 === 0);
if ($t122) { break 1; }
$t123 = $l0 + 4; if ($t123 < 0 || $t123 + 4 > $__astroPHP_N) __oob($t123);
$l2 = ((((unpack('V', $__astroPHP_M, $t123)[1]) + (($l3 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 4294967280) & 0xFFFFFFFF;
$t124 = ($l2 === 0);
if ($t124) { break 1; }
$t125 = $l1; if ($t125 < 0 || $t125 + 4 > $__astroPHP_N) __oob($t125);
$t126 = $l2; if ($t126 < 0 || $t126 + 4 > $__astroPHP_N) __oob($t126);
$t127 = ((unpack('V', $__astroPHP_M, $t125)[1]) <= (unpack('V', $__astroPHP_M, $t126)[1]));
if ($t127) { break 2; }
} while (false);
$t128 = $l1 + 14; if ($t128 < 0 || $t128 + 1 > $__astroPHP_N) __oob($t128);
$t129 = $l0 + 29; if ($t129 < 0 || $t129 + 1 > $__astroPHP_N) __oob($t129);
$l7 = ((ord($__astroPHP_M[$t128])) & 4294967294) | (ord($__astroPHP_M[$t129]));
$t130 = $l1 + 14; $t131 = $l7; if ($t130 < 0 || $t130 + 1 > $__astroPHP_N) __oob($t130);
$__astroPHP_M[$t130] = chr($t131 & 255);
$l2 = 0;
do {
$t132 = $l1 + 12; if ($t132 < 0 || $t132 + 1 > $__astroPHP_N) __oob($t132);
$t133 = ord($__astroPHP_M[$t132]);
if ($t133) { break 1; }
$t134 = $l1 + 14; $t135 = $l7 | 2; if ($t134 < 0 || $t134 + 1 > $__astroPHP_N) __oob($t134);
$__astroPHP_M[$t134] = chr($t135 & 255);
do {
$t136 = $l0 + 28; if ($t136 < 0 || $t136 + 1 > $__astroPHP_N) __oob($t136);
$t137 = ord($__astroPHP_M[$t136]);
if ($t137) { break 1; }
do {
$t138 = $l0 + 32; if ($t138 < 0 || $t138 + 1 > $__astroPHP_N) __oob($t138);
$t139 = ((ord($__astroPHP_M[$t138])) + 4294967193) & 0xFFFFFFFF;
if ($t139 === 0) { break 2; } elseif ($t139 === 1) { break 1; } elseif ($t139 === 2) { break 1; } elseif ($t139 === 3) { break 1; } elseif ($t139 === 4) { break 1; } elseif ($t139 === 5) { break 1; } elseif ($t139 === 6) { break 1; } elseif ($t139 === 7) { break 2; } else { break 1; }
} while (false);
$t140 = $l0 + 24; $t141 = ($l3 + 1) & 0xFFFFFFFF; if ($t140 < 0 || $t140 + 4 > $__astroPHP_N) __oob($t140);
$__astroPHP_M[$t140] = chr($t141 & 255); $__astroPHP_M[$t140 + 1] = chr(($t141 >> 8) & 255); $__astroPHP_M[$t140 + 2] = chr(($t141 >> 16) & 255); $__astroPHP_M[$t140 + 3] = chr(($t141 >> 24) & 255);
} while (false);
$t142 = $l0 + 28; $t143 = 1; if ($t142 < 0 || $t142 + 1 > $__astroPHP_N) __oob($t142);
$__astroPHP_M[$t142] = chr($t143 & 255);
$l2 = 1;
} while (false);
$t144 = $l0 + 29; $t145 = $l2; if ($t144 < 0 || $t144 + 1 > $__astroPHP_N) __oob($t144);
$__astroPHP_M[$t144] = chr($t145 & 255);
do {
$t146 = $l0; if ($t146 < 0 || $t146 + 4 > $__astroPHP_N) __oob($t146);
$t147 = ($l3 !== (unpack('V', $__astroPHP_M, $t146)[1]));
if ($t147) { break 1; }
C864::f864($l0);
} while (false);
$t148 = $l1; if ($t148 < 0 || $t148 + 8 > $__astroPHP_N) __oob($t148);
$l10 = unpack('P', $__astroPHP_M, $t148)[1];
$t149 = $l0 + 4; if ($t149 < 0 || $t149 + 4 > $__astroPHP_N) __oob($t149);
$l2 = ((unpack('V', $__astroPHP_M, $t149)[1]) + (($l3 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t150 = $l1 + 8; if ($t150 < 0 || $t150 + 8 > $__astroPHP_N) __oob($t150);
$t151 = $l2 + 8; $t152 = unpack('P', $__astroPHP_M, $t150)[1]; if ($t151 < 0 || $t151 + 8 > $__astroPHP_N) __oob($t151);
__st64($__astroPHP_M, $t151, $t152);
$t153 = $l2; $t154 = $l10; if ($t153 < 0 || $t153 + 8 > $__astroPHP_N) __oob($t153);
__st64($__astroPHP_M, $t153, $t154);
$t155 = $l0 + 8; $t156 = ($l3 + 1) & 0xFFFFFFFF; if ($t155 < 0 || $t155 + 4 > $__astroPHP_N) __oob($t155);
$__astroPHP_M[$t155] = chr($t156 & 255); $__astroPHP_M[$t155 + 1] = chr(($t156 >> 8) & 255); $__astroPHP_M[$t155 + 2] = chr(($t156 >> 16) & 255); $__astroPHP_M[$t155 + 3] = chr(($t156 >> 24) & 255);
} while (false);
$__astroPHP_G0 = ($l4 + 64) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
