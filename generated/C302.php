<?php
namespace AstroPHP\Internal\Generated;
final class C302 {
public static function f302($l0, $l1, $l2, $l3) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l4 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l4;
do {
do {
$t0 = $l0 + 56; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l5 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = $l0 + 52; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$t2 = ($l5 !== (unpack('V', $__astroPHP_M, $t1)[1]));
if ($t2) { break 1; }
$l5 = 4294967295;
break 2;
} while (false);
do {
$t3 = $l5; if ($t3 < 0 || $t3 + 1 > $__astroPHP_N) __oob($t3);
$l6 = __s8_32(ord($__astroPHP_M[$t3]));
$t4 = (__s32($l6) > __s32(4294967295));
if ($t4) { break 1; }
$t5 = C297::f297(($l0 + 48) & 0xFFFFFFFF);
$l5 = $t5;
break 2;
} while (false);
$t6 = $l0 + 56; $t7 = ($l5 + 1) & 0xFFFFFFFF; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$__astroPHP_M[$t6] = chr($t7 & 255); $__astroPHP_M[$t6 + 1] = chr(($t7 >> 8) & 255); $__astroPHP_M[$t6 + 2] = chr(($t7 >> 16) & 255); $__astroPHP_M[$t6 + 3] = chr(($t7 >> 24) & 255);
$l5 = $l6;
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
do {
do {
do {
do {
do {
$l5 = $l5;
$t8 = ($l5 + 1) & 0xFFFFFFFF;
if ($t8 === 0) { break 1; } elseif ($t8 === 1) { break 14; } elseif ($t8 === 2) { break 14; } elseif ($t8 === 3) { break 14; } elseif ($t8 === 4) { break 14; } elseif ($t8 === 5) { break 14; } elseif ($t8 === 6) { break 14; } elseif ($t8 === 7) { break 14; } elseif ($t8 === 8) { break 14; } elseif ($t8 === 9) { break 14; } elseif ($t8 === 10) { break 14; } elseif ($t8 === 11) { break 15; } elseif ($t8 === 12) { break 14; } elseif ($t8 === 13) { break 14; } elseif ($t8 === 14) { break 3; } elseif ($t8 === 15) { break 14; } elseif ($t8 === 16) { break 14; } elseif ($t8 === 17) { break 14; } elseif ($t8 === 18) { break 14; } elseif ($t8 === 19) { break 14; } elseif ($t8 === 20) { break 14; } elseif ($t8 === 21) { break 14; } elseif ($t8 === 22) { break 14; } elseif ($t8 === 23) { break 14; } elseif ($t8 === 24) { break 14; } elseif ($t8 === 25) { break 14; } elseif ($t8 === 26) { break 14; } elseif ($t8 === 27) { break 14; } elseif ($t8 === 28) { break 14; } elseif ($t8 === 29) { break 14; } elseif ($t8 === 30) { break 14; } elseif ($t8 === 31) { break 14; } elseif ($t8 === 32) { break 14; } elseif ($t8 === 33) { break 14; } elseif ($t8 === 34) { break 14; } elseif ($t8 === 35) { break 4; } elseif ($t8 === 36) { break 14; } elseif ($t8 === 37) { break 14; } elseif ($t8 === 38) { break 14; } elseif ($t8 === 39) { break 14; } elseif ($t8 === 40) { break 4; } elseif ($t8 === 41) { break 14; } elseif ($t8 === 42) { break 14; } elseif ($t8 === 43) { break 14; } elseif ($t8 === 44) { break 14; } elseif ($t8 === 45) { break 14; } elseif ($t8 === 46) { break 14; } elseif ($t8 === 47) { break 14; } elseif ($t8 === 48) { break 14; } elseif ($t8 === 49) { break 13; } elseif ($t8 === 50) { break 14; } elseif ($t8 === 51) { break 14; } elseif ($t8 === 52) { break 14; } elseif ($t8 === 53) { break 14; } elseif ($t8 === 54) { break 14; } elseif ($t8 === 55) { break 14; } elseif ($t8 === 56) { break 14; } elseif ($t8 === 57) { break 14; } elseif ($t8 === 58) { break 14; } elseif ($t8 === 59) { break 14; } elseif ($t8 === 60) { break 14; } elseif ($t8 === 61) { break 14; } elseif ($t8 === 62) { break 14; } elseif ($t8 === 63) { break 14; } elseif ($t8 === 64) { break 14; } elseif ($t8 === 65) { break 14; } elseif ($t8 === 66) { break 14; } elseif ($t8 === 67) { break 14; } elseif ($t8 === 68) { break 14; } elseif ($t8 === 69) { break 14; } elseif ($t8 === 70) { break 14; } elseif ($t8 === 71) { break 14; } elseif ($t8 === 72) { break 14; } elseif ($t8 === 73) { break 14; } elseif ($t8 === 74) { break 14; } elseif ($t8 === 75) { break 14; } elseif ($t8 === 76) { break 14; } elseif ($t8 === 77) { break 14; } elseif ($t8 === 78) { break 14; } elseif ($t8 === 79) { break 14; } elseif ($t8 === 80) { break 14; } elseif ($t8 === 81) { break 14; } elseif ($t8 === 82) { break 14; } elseif ($t8 === 83) { break 14; } elseif ($t8 === 84) { break 14; } elseif ($t8 === 85) { break 14; } elseif ($t8 === 86) { break 14; } elseif ($t8 === 87) { break 14; } elseif ($t8 === 88) { break 14; } elseif ($t8 === 89) { break 14; } elseif ($t8 === 90) { break 14; } elseif ($t8 === 91) { break 14; } elseif ($t8 === 92) { break 14; } elseif ($t8 === 93) { break 4; } elseif ($t8 === 94) { break 14; } elseif ($t8 === 95) { break 14; } elseif ($t8 === 96) { break 14; } elseif ($t8 === 97) { break 14; } elseif ($t8 === 98) { break 14; } elseif ($t8 === 99) { break 5; } elseif ($t8 === 100) { break 14; } elseif ($t8 === 101) { break 14; } elseif ($t8 === 102) { break 14; } elseif ($t8 === 103) { break 6; } elseif ($t8 === 104) { break 14; } elseif ($t8 === 105) { break 14; } elseif ($t8 === 106) { break 14; } elseif ($t8 === 107) { break 14; } elseif ($t8 === 108) { break 14; } elseif ($t8 === 109) { break 14; } elseif ($t8 === 110) { break 14; } elseif ($t8 === 111) { break 7; } elseif ($t8 === 112) { break 14; } elseif ($t8 === 113) { break 14; } elseif ($t8 === 114) { break 14; } elseif ($t8 === 115) { break 8; } elseif ($t8 === 116) { break 14; } elseif ($t8 === 117) { break 9; } elseif ($t8 === 118) { break 12; } elseif ($t8 === 119) { break 10; } elseif ($t8 === 120) { break 14; } elseif ($t8 === 121) { break 11; } else { break 2; }
} while (false);
$t9 = $l0 + 64; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$t10 = $l0 + 56; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$t11 = $l0 + 48; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
$t12 = C300::f300(unpack('V', $__astroPHP_M, $t9)[1], ((unpack('V', $__astroPHP_M, $t10)[1]) - (unpack('V', $__astroPHP_M, $t11)[1])) & 0xFFFFFFFF);
$l5 = $t12;
do {
$t13 = $l0 + 160; if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
$l1 = unpack('V', $__astroPHP_M, $t13)[1];
$t14 = $l0 + 152; if ($t14 < 0 || $t14 + 4 > $__astroPHP_N) __oob($t14);
$t15 = ($l1 !== (unpack('V', $__astroPHP_M, $t14)[1]));
if ($t15) { break 1; }
C201::f201(($l0 + 152) & 0xFFFFFFFF);
} while (false);
$t16 = $l0 + 156; if ($t16 < 0 || $t16 + 4 > $__astroPHP_N) __oob($t16);
$t17 = (((unpack('V', $__astroPHP_M, $t16)[1]) + (($l1 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); $t18 = $l5; if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
$__astroPHP_M[$t17] = chr($t18 & 255); $__astroPHP_M[$t17 + 1] = chr(($t18 >> 8) & 255); $__astroPHP_M[$t17 + 2] = chr(($t18 >> 16) & 255); $__astroPHP_M[$t17 + 3] = chr(($t18 >> 24) & 255);
$t19 = $l0 + 160; $t20 = ($l1 + 1) & 0xFFFFFFFF; if ($t19 < 0 || $t19 + 4 > $__astroPHP_N) __oob($t19);
$__astroPHP_M[$t19] = chr($t20 & 255); $__astroPHP_M[$t19 + 1] = chr(($t20 >> 8) & 255); $__astroPHP_M[$t19 + 2] = chr(($t20 >> 16) & 255); $__astroPHP_M[$t19 + 3] = chr(($t20 >> 24) & 255);
break 14;
} while (false);
$t21 = ((($l5 + 4294959064) & 0xFFFFFFFF) < 2);
if ($t21) { break 13; }
break 12;
} while (false);
$t22 = $l0 + 56; if ($t22 < 0 || $t22 + 4 > $__astroPHP_N) __oob($t22);
$l1 = unpack('V', $__astroPHP_M, $t22)[1];
$t23 = $l0 + 52; if ($t23 < 0 || $t23 + 4 > $__astroPHP_N) __oob($t23);
$t24 = ($l1 === (unpack('V', $__astroPHP_M, $t23)[1]));
if ($t24) { break 12; }
$t25 = $l1; if ($t25 < 0 || $t25 + 1 > $__astroPHP_N) __oob($t25);
$t26 = ((ord($__astroPHP_M[$t25])) !== 10);
if ($t26) { break 12; }
$t27 = $l0 + 56; $t28 = ($l1 + 1) & 0xFFFFFFFF; if ($t27 < 0 || $t27 + 4 > $__astroPHP_N) __oob($t27);
$__astroPHP_M[$t27] = chr($t28 & 255); $__astroPHP_M[$t27 + 1] = chr(($t28 >> 8) & 255); $__astroPHP_M[$t27 + 2] = chr(($t28 >> 16) & 255); $__astroPHP_M[$t27 + 3] = chr(($t28 >> 24) & 255);
break 12;
} while (false);
do {
$t29 = ($l5 < 128);
if ($t29) { break 1; }
$t30 = $l4 + 12; $t31 = 0; if ($t30 < 0 || $t30 + 4 > $__astroPHP_N) __oob($t30);
$__astroPHP_M[$t30] = chr($t31 & 255); $__astroPHP_M[$t30 + 1] = chr(($t31 >> 8) & 255); $__astroPHP_M[$t30 + 2] = chr(($t31 >> 16) & 255); $__astroPHP_M[$t30 + 3] = chr(($t31 >> 24) & 255);
$l0 = (($l5 < 2048)) ? 2 : ((($l5 < 65536)) ? 3 : 4);
$l6 = ($l5 & 63) | 4294967168;
$l3 = $l5 >> (6 & 31);
do {
do {
$t32 = ($l5 > 2047);
if ($t32) { break 1; }
$t33 = $l4 + 13; $t34 = $l6; if ($t33 < 0 || $t33 + 1 > $__astroPHP_N) __oob($t33);
$__astroPHP_M[$t33] = chr($t34 & 255);
$t35 = $l4 + 12; $t36 = $l3 | 192; if ($t35 < 0 || $t35 + 1 > $__astroPHP_N) __oob($t35);
$__astroPHP_M[$t35] = chr($t36 & 255);
break 2;
} while (false);
$l2 = $l5 >> (12 & 31);
$l3 = ($l3 & 63) | 4294967168;
do {
$t37 = ($l5 > 65535);
if ($t37) { break 1; }
$t38 = $l4 + 14; $t39 = $l6; if ($t38 < 0 || $t38 + 1 > $__astroPHP_N) __oob($t38);
$__astroPHP_M[$t38] = chr($t39 & 255);
$t40 = $l4 + 13; $t41 = $l3; if ($t40 < 0 || $t40 + 1 > $__astroPHP_N) __oob($t40);
$__astroPHP_M[$t40] = chr($t41 & 255);
$t42 = $l4 + 12; $t43 = $l2 | 224; if ($t42 < 0 || $t42 + 1 > $__astroPHP_N) __oob($t42);
$__astroPHP_M[$t42] = chr($t43 & 255);
break 2;
} while (false);
$t44 = $l4 + 15; $t45 = $l6; if ($t44 < 0 || $t44 + 1 > $__astroPHP_N) __oob($t44);
$__astroPHP_M[$t44] = chr($t45 & 255);
$t46 = $l4 + 14; $t47 = $l3; if ($t46 < 0 || $t46 + 1 > $__astroPHP_N) __oob($t46);
$__astroPHP_M[$t46] = chr($t47 & 255);
$t48 = $l4 + 13; $t49 = ($l2 & 63) | 4294967168; if ($t48 < 0 || $t48 + 1 > $__astroPHP_N) __oob($t48);
$__astroPHP_M[$t48] = chr($t49 & 255);
$t50 = $l4 + 12; $t51 = ($l5 >> (18 & 31)) | 4294967280; if ($t50 < 0 || $t50 + 1 > $__astroPHP_N) __oob($t50);
$__astroPHP_M[$t50] = chr($t51 & 255);
} while (false);
do {
$t52 = $l1 + 8; if ($t52 < 0 || $t52 + 4 > $__astroPHP_N) __oob($t52);
$t53 = $l1 + 4; if ($t53 < 0 || $t53 + 4 > $__astroPHP_N) __oob($t53);
$t54 = ((((unpack('V', $__astroPHP_M, $t52)[1]) - (unpack('V', $__astroPHP_M, $t53)[1])) & 0xFFFFFFFF) >= $l0);
if ($t54) { break 1; }
C1785::f1785($l1, $l0);
} while (false);
do {
$t55 = ($l0 === 0);
if ($t55) { break 1; }
$t56 = $l1 + 4; if ($t56 < 0 || $t56 + 4 > $__astroPHP_N) __oob($t56);
__copy($__astroPHP_M, unpack('V', $__astroPHP_M, $t56)[1], ($l4 + 12) & 0xFFFFFFFF, $l0);
} while (false);
$t57 = $l1 + 4; if ($t57 < 0 || $t57 + 4 > $__astroPHP_N) __oob($t57);
$t58 = $l1 + 4; $t59 = ((unpack('V', $__astroPHP_M, $t57)[1]) + $l0) & 0xFFFFFFFF; if ($t58 < 0 || $t58 + 4 > $__astroPHP_N) __oob($t58);
$__astroPHP_M[$t58] = chr($t59 & 255); $__astroPHP_M[$t58 + 1] = chr(($t59 >> 8) & 255); $__astroPHP_M[$t58 + 2] = chr(($t59 >> 16) & 255); $__astroPHP_M[$t58 + 3] = chr(($t59 >> 24) & 255);
break 12;
} while (false);
do {
$t60 = $l1 + 4; if ($t60 < 0 || $t60 + 4 > $__astroPHP_N) __oob($t60);
$t61 = $l1 + 8; if ($t61 < 0 || $t61 + 4 > $__astroPHP_N) __oob($t61);
$t62 = ((unpack('V', $__astroPHP_M, $t60)[1]) !== (unpack('V', $__astroPHP_M, $t61)[1]));
if ($t62) { break 1; }
C1788::f1788($l1);
} while (false);
$t63 = $l1 + 4; if ($t63 < 0 || $t63 + 4 > $__astroPHP_N) __oob($t63);
$t64 = (unpack('V', $__astroPHP_M, $t63)[1]); $t65 = $l5; if ($t64 < 0 || $t64 + 1 > $__astroPHP_N) __oob($t64);
$__astroPHP_M[$t64] = chr($t65 & 255);
$t66 = $l1 + 4; if ($t66 < 0 || $t66 + 4 > $__astroPHP_N) __oob($t66);
$t67 = $l1 + 4; $t68 = ((unpack('V', $__astroPHP_M, $t66)[1]) + 1) & 0xFFFFFFFF; if ($t67 < 0 || $t67 + 4 > $__astroPHP_N) __oob($t67);
$__astroPHP_M[$t67] = chr($t68 & 255); $__astroPHP_M[$t67 + 1] = chr(($t68 >> 8) & 255); $__astroPHP_M[$t67 + 2] = chr(($t68 >> 16) & 255); $__astroPHP_M[$t67 + 3] = chr(($t68 >> 24) & 255);
break 11;
} while (false);
do {
$t69 = $l1 + 4; if ($t69 < 0 || $t69 + 4 > $__astroPHP_N) __oob($t69);
$t70 = $l1 + 8; if ($t70 < 0 || $t70 + 4 > $__astroPHP_N) __oob($t70);
$t71 = ((unpack('V', $__astroPHP_M, $t69)[1]) !== (unpack('V', $__astroPHP_M, $t70)[1]));
if ($t71) { break 1; }
C1788::f1788($l1);
} while (false);
$t72 = $l1 + 4; if ($t72 < 0 || $t72 + 4 > $__astroPHP_N) __oob($t72);
$t73 = (unpack('V', $__astroPHP_M, $t72)[1]); $t74 = 8; if ($t73 < 0 || $t73 + 1 > $__astroPHP_N) __oob($t73);
$__astroPHP_M[$t73] = chr($t74 & 255);
$t75 = $l1 + 4; if ($t75 < 0 || $t75 + 4 > $__astroPHP_N) __oob($t75);
$t76 = $l1 + 4; $t77 = ((unpack('V', $__astroPHP_M, $t75)[1]) + 1) & 0xFFFFFFFF; if ($t76 < 0 || $t76 + 4 > $__astroPHP_N) __oob($t76);
$__astroPHP_M[$t76] = chr($t77 & 255); $__astroPHP_M[$t76 + 1] = chr(($t77 >> 8) & 255); $__astroPHP_M[$t76 + 2] = chr(($t77 >> 16) & 255); $__astroPHP_M[$t76 + 3] = chr(($t77 >> 24) & 255);
break 10;
} while (false);
do {
$t78 = $l1 + 4; if ($t78 < 0 || $t78 + 4 > $__astroPHP_N) __oob($t78);
$t79 = $l1 + 8; if ($t79 < 0 || $t79 + 4 > $__astroPHP_N) __oob($t79);
$t80 = ((unpack('V', $__astroPHP_M, $t78)[1]) !== (unpack('V', $__astroPHP_M, $t79)[1]));
if ($t80) { break 1; }
C1788::f1788($l1);
} while (false);
$t81 = $l1 + 4; if ($t81 < 0 || $t81 + 4 > $__astroPHP_N) __oob($t81);
$t82 = (unpack('V', $__astroPHP_M, $t81)[1]); $t83 = 12; if ($t82 < 0 || $t82 + 1 > $__astroPHP_N) __oob($t82);
$__astroPHP_M[$t82] = chr($t83 & 255);
$t84 = $l1 + 4; if ($t84 < 0 || $t84 + 4 > $__astroPHP_N) __oob($t84);
$t85 = $l1 + 4; $t86 = ((unpack('V', $__astroPHP_M, $t84)[1]) + 1) & 0xFFFFFFFF; if ($t85 < 0 || $t85 + 4 > $__astroPHP_N) __oob($t85);
$__astroPHP_M[$t85] = chr($t86 & 255); $__astroPHP_M[$t85 + 1] = chr(($t86 >> 8) & 255); $__astroPHP_M[$t85 + 2] = chr(($t86 >> 16) & 255); $__astroPHP_M[$t85 + 3] = chr(($t86 >> 24) & 255);
break 9;
} while (false);
do {
$t87 = $l1 + 4; if ($t87 < 0 || $t87 + 4 > $__astroPHP_N) __oob($t87);
$t88 = $l1 + 8; if ($t88 < 0 || $t88 + 4 > $__astroPHP_N) __oob($t88);
$t89 = ((unpack('V', $__astroPHP_M, $t87)[1]) !== (unpack('V', $__astroPHP_M, $t88)[1]));
if ($t89) { break 1; }
C1788::f1788($l1);
} while (false);
$t90 = $l1 + 4; if ($t90 < 0 || $t90 + 4 > $__astroPHP_N) __oob($t90);
$t91 = (unpack('V', $__astroPHP_M, $t90)[1]); $t92 = 10; if ($t91 < 0 || $t91 + 1 > $__astroPHP_N) __oob($t91);
$__astroPHP_M[$t91] = chr($t92 & 255);
$t93 = $l1 + 4; if ($t93 < 0 || $t93 + 4 > $__astroPHP_N) __oob($t93);
$t94 = $l1 + 4; $t95 = ((unpack('V', $__astroPHP_M, $t93)[1]) + 1) & 0xFFFFFFFF; if ($t94 < 0 || $t94 + 4 > $__astroPHP_N) __oob($t94);
$__astroPHP_M[$t94] = chr($t95 & 255); $__astroPHP_M[$t94 + 1] = chr(($t95 >> 8) & 255); $__astroPHP_M[$t94 + 2] = chr(($t95 >> 16) & 255); $__astroPHP_M[$t94 + 3] = chr(($t95 >> 24) & 255);
break 8;
} while (false);
do {
$t96 = $l1 + 4; if ($t96 < 0 || $t96 + 4 > $__astroPHP_N) __oob($t96);
$t97 = $l1 + 8; if ($t97 < 0 || $t97 + 4 > $__astroPHP_N) __oob($t97);
$t98 = ((unpack('V', $__astroPHP_M, $t96)[1]) !== (unpack('V', $__astroPHP_M, $t97)[1]));
if ($t98) { break 1; }
C1788::f1788($l1);
} while (false);
$t99 = $l1 + 4; if ($t99 < 0 || $t99 + 4 > $__astroPHP_N) __oob($t99);
$t100 = (unpack('V', $__astroPHP_M, $t99)[1]); $t101 = 13; if ($t100 < 0 || $t100 + 1 > $__astroPHP_N) __oob($t100);
$__astroPHP_M[$t100] = chr($t101 & 255);
$t102 = $l1 + 4; if ($t102 < 0 || $t102 + 4 > $__astroPHP_N) __oob($t102);
$t103 = $l1 + 4; $t104 = ((unpack('V', $__astroPHP_M, $t102)[1]) + 1) & 0xFFFFFFFF; if ($t103 < 0 || $t103 + 4 > $__astroPHP_N) __oob($t103);
$__astroPHP_M[$t103] = chr($t104 & 255); $__astroPHP_M[$t103 + 1] = chr(($t104 >> 8) & 255); $__astroPHP_M[$t103 + 2] = chr(($t104 >> 16) & 255); $__astroPHP_M[$t103 + 3] = chr(($t104 >> 24) & 255);
break 7;
} while (false);
do {
$t105 = $l1 + 4; if ($t105 < 0 || $t105 + 4 > $__astroPHP_N) __oob($t105);
$t106 = $l1 + 8; if ($t106 < 0 || $t106 + 4 > $__astroPHP_N) __oob($t106);
$t107 = ((unpack('V', $__astroPHP_M, $t105)[1]) !== (unpack('V', $__astroPHP_M, $t106)[1]));
if ($t107) { break 1; }
C1788::f1788($l1);
} while (false);
$t108 = $l1 + 4; if ($t108 < 0 || $t108 + 4 > $__astroPHP_N) __oob($t108);
$t109 = (unpack('V', $__astroPHP_M, $t108)[1]); $t110 = 9; if ($t109 < 0 || $t109 + 1 > $__astroPHP_N) __oob($t109);
$__astroPHP_M[$t109] = chr($t110 & 255);
$t111 = $l1 + 4; if ($t111 < 0 || $t111 + 4 > $__astroPHP_N) __oob($t111);
$t112 = $l1 + 4; $t113 = ((unpack('V', $__astroPHP_M, $t111)[1]) + 1) & 0xFFFFFFFF; if ($t112 < 0 || $t112 + 4 > $__astroPHP_N) __oob($t112);
$__astroPHP_M[$t112] = chr($t113 & 255); $__astroPHP_M[$t112 + 1] = chr(($t113 >> 8) & 255); $__astroPHP_M[$t112 + 2] = chr(($t113 >> 16) & 255); $__astroPHP_M[$t112 + 3] = chr(($t113 >> 24) & 255);
break 6;
} while (false);
do {
$t114 = $l1 + 4; if ($t114 < 0 || $t114 + 4 > $__astroPHP_N) __oob($t114);
$t115 = $l1 + 8; if ($t115 < 0 || $t115 + 4 > $__astroPHP_N) __oob($t115);
$t116 = ((unpack('V', $__astroPHP_M, $t114)[1]) !== (unpack('V', $__astroPHP_M, $t115)[1]));
if ($t116) { break 1; }
C1788::f1788($l1);
} while (false);
$t117 = $l1 + 4; if ($t117 < 0 || $t117 + 4 > $__astroPHP_N) __oob($t117);
$t118 = (unpack('V', $__astroPHP_M, $t117)[1]); $t119 = 11; if ($t118 < 0 || $t118 + 1 > $__astroPHP_N) __oob($t118);
$__astroPHP_M[$t118] = chr($t119 & 255);
$t120 = $l1 + 4; if ($t120 < 0 || $t120 + 4 > $__astroPHP_N) __oob($t120);
$t121 = $l1 + 4; $t122 = ((unpack('V', $__astroPHP_M, $t120)[1]) + 1) & 0xFFFFFFFF; if ($t121 < 0 || $t121 + 4 > $__astroPHP_N) __oob($t121);
$__astroPHP_M[$t121] = chr($t122 & 255); $__astroPHP_M[$t121 + 1] = chr(($t122 >> 8) & 255); $__astroPHP_M[$t121 + 2] = chr(($t122 >> 16) & 255); $__astroPHP_M[$t121 + 3] = chr(($t122 >> 24) & 255);
break 5;
} while (false);
do {
do {
$t123 = $l0 + 56; if ($t123 < 0 || $t123 + 4 > $__astroPHP_N) __oob($t123);
$l5 = unpack('V', $__astroPHP_M, $t123)[1];
$t124 = $l0 + 52; if ($t124 < 0 || $t124 + 4 > $__astroPHP_N) __oob($t124);
$l6 = unpack('V', $__astroPHP_M, $t124)[1];
$t125 = ($l5 === $l6);
if ($t125) { break 1; }
$t126 = $l5; if ($t126 < 0 || $t126 + 1 > $__astroPHP_N) __oob($t126);
$l7 = ord($__astroPHP_M[$t126]);
$l2 = ($l7 + 4294967248) & 0xFFFFFFFF;
$l8 = $l2;
do {
$t127 = (($l2 & 255) < 10);
if ($t127) { break 1; }
$l2 = $l7 | 32;
$t128 = (((($l2 + 4294967199) & 0xFFFFFFFF) & 255) > 5);
if ($t128) { break 2; }
$l8 = ($l2 + 4294967209) & 0xFFFFFFFF;
} while (false);
$l8 = $l8;
$l2 = ($l5 + 1) & 0xFFFFFFFF;
$t129 = $l0 + 56; $t130 = $l2; if ($t129 < 0 || $t129 + 4 > $__astroPHP_N) __oob($t129);
$__astroPHP_M[$t129] = chr($t130 & 255); $__astroPHP_M[$t129 + 1] = chr(($t130 >> 8) & 255); $__astroPHP_M[$t129 + 2] = chr(($t130 >> 16) & 255); $__astroPHP_M[$t129 + 3] = chr(($t130 >> 24) & 255);
do {
$t131 = ($l2 !== $l6);
if ($t131) { break 1; }
$l6 = 1;
break 3;
} while (false);
$t132 = $l2; if ($t132 < 0 || $t132 + 1 > $__astroPHP_N) __oob($t132);
$l7 = ord($__astroPHP_M[$t132]);
$l5 = ($l7 + 4294967248) & 0xFFFFFFFF;
$l6 = $l5;
do {
$t133 = (($l5 & 255) < 10);
if ($t133) { break 1; }
$l6 = 1;
$l7 = $l7 | 32;
$t134 = (((($l7 + 4294967199) & 0xFFFFFFFF) & 255) > 5);
if ($t134) { break 3; }
$l6 = ($l7 + 4294967209) & 0xFFFFFFFF;
} while (false);
$t135 = $l0 + 56; $t136 = ($l2 + 1) & 0xFFFFFFFF; if ($t135 < 0 || $t135 + 4 > $__astroPHP_N) __oob($t135);
$__astroPHP_M[$t135] = chr($t136 & 255); $__astroPHP_M[$t135 + 1] = chr(($t136 >> 8) & 255); $__astroPHP_M[$t135 + 2] = chr(($t136 >> 16) & 255); $__astroPHP_M[$t135 + 3] = chr(($t136 >> 24) & 255);
$l5 = ((($l8 & 255) << (4 & 31)) & 0xFFFFFFFF) | ($l6 & 255);
$l6 = 0;
break 2;
} while (false);
$l6 = 1;
} while (false);
$l0 = $l5;
do {
$t137 = $l6;
if ($t137) { break 1; }
$t138 = (((($l0 ^ 55296) + 4293853184) & 0xFFFFFFFF) < 4293855232);
if ($t138) { break 1; }
do {
$t139 = ($l0 < 128);
if ($t139) { break 1; }
$t140 = $l4 + 12; $t141 = 0; if ($t140 < 0 || $t140 + 4 > $__astroPHP_N) __oob($t140);
$__astroPHP_M[$t140] = chr($t141 & 255); $__astroPHP_M[$t140 + 1] = chr(($t141 >> 8) & 255); $__astroPHP_M[$t140 + 2] = chr(($t141 >> 16) & 255); $__astroPHP_M[$t140 + 3] = chr(($t141 >> 24) & 255);
$l5 = (($l0 < 2048)) ? 2 : 3;
$l6 = $l0 >> (6 & 31);
$l3 = ($l0 & 63) | 4294967168;
do {
do {
$t142 = ($l0 > 2047);
if ($t142) { break 1; }
$t143 = $l4 + 13; $t144 = $l3; if ($t143 < 0 || $t143 + 1 > $__astroPHP_N) __oob($t143);
$__astroPHP_M[$t143] = chr($t144 & 255);
$t145 = $l4 + 12; $t146 = $l6 | 192; if ($t145 < 0 || $t145 + 1 > $__astroPHP_N) __oob($t145);
$__astroPHP_M[$t145] = chr($t146 & 255);
break 2;
} while (false);
$t147 = $l4 + 14; $t148 = $l3; if ($t147 < 0 || $t147 + 1 > $__astroPHP_N) __oob($t147);
$__astroPHP_M[$t147] = chr($t148 & 255);
$t149 = $l4 + 12; $t150 = 224; if ($t149 < 0 || $t149 + 1 > $__astroPHP_N) __oob($t149);
$__astroPHP_M[$t149] = chr($t150 & 255);
$t151 = $l4 + 13; $t152 = $l6 | 128; if ($t151 < 0 || $t151 + 1 > $__astroPHP_N) __oob($t151);
$__astroPHP_M[$t151] = chr($t152 & 255);
} while (false);
do {
$t153 = $l1 + 8; if ($t153 < 0 || $t153 + 4 > $__astroPHP_N) __oob($t153);
$t154 = $l1 + 4; if ($t154 < 0 || $t154 + 4 > $__astroPHP_N) __oob($t154);
$t155 = ((((unpack('V', $__astroPHP_M, $t153)[1]) - (unpack('V', $__astroPHP_M, $t154)[1])) & 0xFFFFFFFF) >= $l5);
if ($t155) { break 1; }
C1785::f1785($l1, $l5);
} while (false);
do {
$t156 = ($l5 === 0);
if ($t156) { break 1; }
$t157 = $l1 + 4; if ($t157 < 0 || $t157 + 4 > $__astroPHP_N) __oob($t157);
__copy($__astroPHP_M, unpack('V', $__astroPHP_M, $t157)[1], ($l4 + 12) & 0xFFFFFFFF, $l5);
} while (false);
$t158 = $l1 + 4; if ($t158 < 0 || $t158 + 4 > $__astroPHP_N) __oob($t158);
$t159 = $l1 + 4; $t160 = ((unpack('V', $__astroPHP_M, $t158)[1]) + $l5) & 0xFFFFFFFF; if ($t159 < 0 || $t159 + 4 > $__astroPHP_N) __oob($t159);
$__astroPHP_M[$t159] = chr($t160 & 255); $__astroPHP_M[$t159 + 1] = chr(($t160 >> 8) & 255); $__astroPHP_M[$t159 + 2] = chr(($t160 >> 16) & 255); $__astroPHP_M[$t159 + 3] = chr(($t160 >> 24) & 255);
break 6;
} while (false);
$l0 = $l0;
do {
$t161 = $l1 + 4; if ($t161 < 0 || $t161 + 4 > $__astroPHP_N) __oob($t161);
$t162 = $l1 + 8; if ($t162 < 0 || $t162 + 4 > $__astroPHP_N) __oob($t162);
$t163 = ((unpack('V', $__astroPHP_M, $t161)[1]) !== (unpack('V', $__astroPHP_M, $t162)[1]));
if ($t163) { break 1; }
C1788::f1788($l1);
} while (false);
$t164 = $l1 + 4; if ($t164 < 0 || $t164 + 4 > $__astroPHP_N) __oob($t164);
$t165 = (unpack('V', $__astroPHP_M, $t164)[1]); $t166 = $l0; if ($t165 < 0 || $t165 + 1 > $__astroPHP_N) __oob($t165);
$__astroPHP_M[$t165] = chr($t166 & 255);
$t167 = $l1 + 4; if ($t167 < 0 || $t167 + 4 > $__astroPHP_N) __oob($t167);
$t168 = $l1 + 4; $t169 = ((unpack('V', $__astroPHP_M, $t167)[1]) + 1) & 0xFFFFFFFF; if ($t168 < 0 || $t168 + 4 > $__astroPHP_N) __oob($t168);
$__astroPHP_M[$t168] = chr($t169 & 255); $__astroPHP_M[$t168 + 1] = chr(($t169 >> 8) & 255); $__astroPHP_M[$t168 + 2] = chr(($t169 >> 16) & 255); $__astroPHP_M[$t168 + 3] = chr(($t169 >> 24) & 255);
break 5;
} while (false);
$t170 = $l3; $t171 = 0; if ($t170 < 0 || $t170 + 1 > $__astroPHP_N) __oob($t170);
$__astroPHP_M[$t170] = chr($t171 & 255);
break 4;
} while (false);
C850::f850($l0, $l1, $l3);
break 3;
} while (false);
do {
$t172 = $l0 + 56; if ($t172 < 0 || $t172 + 4 > $__astroPHP_N) __oob($t172);
$l6 = unpack('V', $__astroPHP_M, $t172)[1];
$t173 = $l0 + 52; if ($t173 < 0 || $t173 + 4 > $__astroPHP_N) __oob($t173);
$t174 = ($l6 === (unpack('V', $__astroPHP_M, $t173)[1]));
if ($t174) { break 1; }
$t175 = $l6; if ($t175 < 0 || $t175 + 1 > $__astroPHP_N) __oob($t175);
$t176 = (((((ord($__astroPHP_M[$t175])) + 4294967248) & 0xFFFFFFFF) & 255) < 10);
if ($t176) { break 2; }
} while (false);
do {
$t177 = $l1 + 4; if ($t177 < 0 || $t177 + 4 > $__astroPHP_N) __oob($t177);
$t178 = $l1 + 8; if ($t178 < 0 || $t178 + 4 > $__astroPHP_N) __oob($t178);
$t179 = ((unpack('V', $__astroPHP_M, $t177)[1]) !== (unpack('V', $__astroPHP_M, $t178)[1]));
if ($t179) { break 1; }
C1788::f1788($l1);
} while (false);
$t180 = $l1 + 4; if ($t180 < 0 || $t180 + 4 > $__astroPHP_N) __oob($t180);
$t181 = (unpack('V', $__astroPHP_M, $t180)[1]); $t182 = 0; if ($t181 < 0 || $t181 + 1 > $__astroPHP_N) __oob($t181);
$__astroPHP_M[$t181] = chr($t182 & 255);
$t183 = $l1 + 4; if ($t183 < 0 || $t183 + 4 > $__astroPHP_N) __oob($t183);
$t184 = $l1 + 4; $t185 = ((unpack('V', $__astroPHP_M, $t183)[1]) + 1) & 0xFFFFFFFF; if ($t184 < 0 || $t184 + 4 > $__astroPHP_N) __oob($t184);
$__astroPHP_M[$t184] = chr($t185 & 255); $__astroPHP_M[$t184 + 1] = chr(($t185 >> 8) & 255); $__astroPHP_M[$t184 + 2] = chr(($t185 >> 16) & 255); $__astroPHP_M[$t184 + 3] = chr(($t185 >> 24) & 255);
break 2;
} while (false);
do {
do {
do {
do {
do {
do {
$t186 = (($l5 & 4294967288) === 48);
if ($t186) { break 1; }
do {
$t187 = ($l5 !== 48);
if ($t187) { break 1; }
$t188 = ($l2 === 0);
if ($t188) { break 7; }
break 6;
} while (false);
$t189 = ($l2 === 0);
if ($t189) { break 6; }
$t190 = ((($l5 + 4294967247) & 0xFFFFFFFF) < 9);
if ($t190) { break 2; }
break 6;
} while (false);
do {
$t191 = $l2;
if ($t191) { break 1; }
$l6 = ($l5 + 4294967248) & 0xFFFFFFFF;
$t192 = $l0 + 56; if ($t192 < 0 || $t192 + 4 > $__astroPHP_N) __oob($t192);
$l3 = unpack('V', $__astroPHP_M, $t192)[1];
$t193 = $l0 + 52; if ($t193 < 0 || $t193 + 4 > $__astroPHP_N) __oob($t193);
$t194 = ($l3 === (unpack('V', $__astroPHP_M, $t193)[1]));
if ($t194) { break 3; }
$t195 = $l3; if ($t195 < 0 || $t195 + 1 > $__astroPHP_N) __oob($t195);
$t196 = (((ord($__astroPHP_M[$t195])) & 248) !== 48);
if ($t196) { break 3; }
$t197 = C465::f465($l0);
$l3 = ((((($l6 << (3 & 31)) & 0xFFFFFFFF) + $t197) & 0xFFFFFFFF) + 4294967248) & 0xFFFFFFFF;
do {
$t198 = (($l6 & 255) <= 3);
if ($t198) { break 1; }
$l0 = $l3;
break 5;
} while (false);
do {
$t199 = $l0 + 56; if ($t199 < 0 || $t199 + 4 > $__astroPHP_N) __oob($t199);
$l6 = unpack('V', $__astroPHP_M, $t199)[1];
$t200 = $l0 + 52; if ($t200 < 0 || $t200 + 4 > $__astroPHP_N) __oob($t200);
$t201 = ($l6 !== (unpack('V', $__astroPHP_M, $t200)[1]));
if ($t201) { break 1; }
$l0 = $l3;
break 5;
} while (false);
do {
$t202 = $l6; if ($t202 < 0 || $t202 + 1 > $__astroPHP_N) __oob($t202);
$t203 = (((ord($__astroPHP_M[$t202])) & 248) === 48);
if ($t203) { break 1; }
$l0 = $l3;
break 5;
} while (false);
do {
$t204 = C465::f465($l0);
$l0 = __s8_32((((((($l3 << (3 & 31)) & 0xFFFFFFFF) + $t204) & 0xFFFFFFFF) + 4294967248) & 0xFFFFFFFF) & 255);
$t205 = (__s32($l0) <= __s32(4294967295));
if ($t205) { break 1; }
$l0 = $l0;
break 5;
} while (false);
$l0 = $l0 & 191;
$l5 = ($l5 + 4294967184) & 0xFFFFFFFF;
do {
$t206 = $l1 + 8; if ($t206 < 0 || $t206 + 4 > $__astroPHP_N) __oob($t206);
$t207 = $l1 + 4; if ($t207 < 0 || $t207 + 4 > $__astroPHP_N) __oob($t207);
$t208 = ((((unpack('V', $__astroPHP_M, $t206)[1]) - (unpack('V', $__astroPHP_M, $t207)[1])) & 0xFFFFFFFF) > 1);
if ($t208) { break 1; }
C1785::f1785($l1, 2);
} while (false);
$t209 = $l1 + 4; if ($t209 < 0 || $t209 + 4 > $__astroPHP_N) __oob($t209);
$l6 = unpack('V', $__astroPHP_M, $t209)[1];
$t210 = $l6 + 1; $t211 = $l0; if ($t210 < 0 || $t210 + 1 > $__astroPHP_N) __oob($t210);
$__astroPHP_M[$t210] = chr($t211 & 255);
$t212 = $l6; $t213 = $l5; if ($t212 < 0 || $t212 + 1 > $__astroPHP_N) __oob($t212);
$__astroPHP_M[$t212] = chr($t213 & 255);
$t214 = $l1 + 4; if ($t214 < 0 || $t214 + 4 > $__astroPHP_N) __oob($t214);
$t215 = $l1 + 4; $t216 = ((unpack('V', $__astroPHP_M, $t214)[1]) + 2) & 0xFFFFFFFF; if ($t215 < 0 || $t215 + 4 > $__astroPHP_N) __oob($t215);
$__astroPHP_M[$t215] = chr($t216 & 255); $__astroPHP_M[$t215 + 1] = chr(($t216 >> 8) & 255); $__astroPHP_M[$t215 + 2] = chr(($t216 >> 16) & 255); $__astroPHP_M[$t215 + 3] = chr(($t216 >> 24) & 255);
break 7;
} while (false);
$t217 = ($l5 === 48);
if ($t217) { break 4; }
$t218 = ($l5 <= 48);
if ($t218) { break 5; }
} while (false);
$t219 = $l3; $t220 = 0; if ($t219 < 0 || $t219 + 1 > $__astroPHP_N) __oob($t219);
$__astroPHP_M[$t219] = chr($t220 & 255);
break 5;
} while (false);
$l0 = $l6;
} while (false);
$l0 = $l0;
do {
$t221 = $l1 + 4; if ($t221 < 0 || $t221 + 4 > $__astroPHP_N) __oob($t221);
$t222 = $l1 + 8; if ($t222 < 0 || $t222 + 4 > $__astroPHP_N) __oob($t222);
$t223 = ((unpack('V', $__astroPHP_M, $t221)[1]) !== (unpack('V', $__astroPHP_M, $t222)[1]));
if ($t223) { break 1; }
C1788::f1788($l1);
} while (false);
$t224 = $l1 + 4; if ($t224 < 0 || $t224 + 4 > $__astroPHP_N) __oob($t224);
$t225 = (unpack('V', $__astroPHP_M, $t224)[1]); $t226 = $l0; if ($t225 < 0 || $t225 + 1 > $__astroPHP_N) __oob($t225);
$__astroPHP_M[$t225] = chr($t226 & 255);
$t227 = $l1 + 4; if ($t227 < 0 || $t227 + 4 > $__astroPHP_N) __oob($t227);
$t228 = $l1 + 4; $t229 = ((unpack('V', $__astroPHP_M, $t227)[1]) + 1) & 0xFFFFFFFF; if ($t228 < 0 || $t228 + 4 > $__astroPHP_N) __oob($t228);
$__astroPHP_M[$t228] = chr($t229 & 255); $__astroPHP_M[$t228 + 1] = chr(($t229 >> 8) & 255); $__astroPHP_M[$t228 + 2] = chr(($t229 >> 16) & 255); $__astroPHP_M[$t228 + 3] = chr(($t229 >> 24) & 255);
break 3;
} while (false);
$t230 = $l0 + 56; if ($t230 < 0 || $t230 + 4 > $__astroPHP_N) __oob($t230);
$l6 = unpack('V', $__astroPHP_M, $t230)[1];
$t231 = $l0 + 52; if ($t231 < 0 || $t231 + 4 > $__astroPHP_N) __oob($t231);
$t232 = ($l6 === (unpack('V', $__astroPHP_M, $t231)[1]));
if ($t232) { break 1; }
$t233 = $l6; if ($t233 < 0 || $t233 + 1 > $__astroPHP_N) __oob($t233);
$t234 = (((((ord($__astroPHP_M[$t233])) + 4294967248) & 0xFFFFFFFF) & 255) >= 10);
if ($t234) { break 1; }
$t235 = C465::f465($l0);
$t236 = $l3; $t237 = 0; if ($t236 < 0 || $t236 + 1 > $__astroPHP_N) __oob($t236);
$__astroPHP_M[$t236] = chr($t237 & 255);
break 2;
} while (false);
do {
$t238 = ($l5 < 128);
if ($t238) { break 1; }
$t239 = $l4 + 12; $t240 = 0; if ($t239 < 0 || $t239 + 4 > $__astroPHP_N) __oob($t239);
$__astroPHP_M[$t239] = chr($t240 & 255); $__astroPHP_M[$t239 + 1] = chr(($t240 >> 8) & 255); $__astroPHP_M[$t239 + 2] = chr(($t240 >> 16) & 255); $__astroPHP_M[$t239 + 3] = chr(($t240 >> 24) & 255);
C842::f842($l4, $l5, ($l4 + 12) & 0xFFFFFFFF);
$t241 = $l4; if ($t241 < 0 || $t241 + 4 > $__astroPHP_N) __oob($t241);
$l5 = unpack('V', $__astroPHP_M, $t241)[1];
do {
$t242 = $l1 + 8; if ($t242 < 0 || $t242 + 4 > $__astroPHP_N) __oob($t242);
$t243 = $l1 + 4; if ($t243 < 0 || $t243 + 4 > $__astroPHP_N) __oob($t243);
$t244 = $l4 + 4; if ($t244 < 0 || $t244 + 4 > $__astroPHP_N) __oob($t244);
$l0 = unpack('V', $__astroPHP_M, $t244)[1];
$t245 = ((((unpack('V', $__astroPHP_M, $t242)[1]) - (unpack('V', $__astroPHP_M, $t243)[1])) & 0xFFFFFFFF) >= $l0);
if ($t245) { break 1; }
C1785::f1785($l1, $l0);
} while (false);
do {
$t246 = ($l0 === 0);
if ($t246) { break 1; }
$t247 = $l1 + 4; if ($t247 < 0 || $t247 + 4 > $__astroPHP_N) __oob($t247);
__copy($__astroPHP_M, unpack('V', $__astroPHP_M, $t247)[1], $l5, $l0);
} while (false);
$t248 = $l1 + 4; if ($t248 < 0 || $t248 + 4 > $__astroPHP_N) __oob($t248);
$t249 = $l1 + 4; $t250 = ((unpack('V', $__astroPHP_M, $t248)[1]) + $l0) & 0xFFFFFFFF; if ($t249 < 0 || $t249 + 4 > $__astroPHP_N) __oob($t249);
$__astroPHP_M[$t249] = chr($t250 & 255); $__astroPHP_M[$t249 + 1] = chr(($t250 >> 8) & 255); $__astroPHP_M[$t249 + 2] = chr(($t250 >> 16) & 255); $__astroPHP_M[$t249 + 3] = chr(($t250 >> 24) & 255);
break 2;
} while (false);
do {
$t251 = $l1 + 4; if ($t251 < 0 || $t251 + 4 > $__astroPHP_N) __oob($t251);
$t252 = $l1 + 8; if ($t252 < 0 || $t252 + 4 > $__astroPHP_N) __oob($t252);
$t253 = ((unpack('V', $__astroPHP_M, $t251)[1]) !== (unpack('V', $__astroPHP_M, $t252)[1]));
if ($t253) { break 1; }
C1788::f1788($l1);
} while (false);
$t254 = $l1 + 4; if ($t254 < 0 || $t254 + 4 > $__astroPHP_N) __oob($t254);
$t255 = (unpack('V', $__astroPHP_M, $t254)[1]); $t256 = $l5; if ($t255 < 0 || $t255 + 1 > $__astroPHP_N) __oob($t255);
$__astroPHP_M[$t255] = chr($t256 & 255);
$t257 = $l1 + 4; if ($t257 < 0 || $t257 + 4 > $__astroPHP_N) __oob($t257);
$t258 = $l1 + 4; $t259 = ((unpack('V', $__astroPHP_M, $t257)[1]) + 1) & 0xFFFFFFFF; if ($t258 < 0 || $t258 + 4 > $__astroPHP_N) __oob($t258);
$__astroPHP_M[$t258] = chr($t259 & 255); $__astroPHP_M[$t258 + 1] = chr(($t259 >> 8) & 255); $__astroPHP_M[$t258 + 2] = chr(($t259 >> 16) & 255); $__astroPHP_M[$t258 + 3] = chr(($t259 >> 24) & 255);
} while (false);
$__astroPHP_G0 = ($l4 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
