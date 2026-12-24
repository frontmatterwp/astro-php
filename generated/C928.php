<?php
namespace AstroPHP\Internal\Generated;
final class C928 {
public static function f928($l0, $l1, $l2, $l3, $l4, $l5) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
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
$l26 = 0;
$l27 = 0;
$l28 = 0;
$l29 = 0;
$l30 = 0;
$l31 = 0;
$l32 = 0;
$l6 = ($__astroPHP_G0 - 1680) & 0xFFFFFFFF;
$__astroPHP_G0 = $l6;
do {
do {
$t0 = $l3;
if ($t0) { break 1; }
$l7 = 1;
break 2;
} while (false);
$l8 = 0;
$l9 = 0;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l10 = $l9;
$l9 = 0;
$l7 = 1;
do {
do {
do {
$l8 = $l8;
$t1 = (($l2 + $l8) & 0xFFFFFFFF); if ($t1 < 0 || $t1 + 1 > $__astroPHP_N) __oob($t1);
$l11 = ord($__astroPHP_M[$t1]);
$t2 = ($l11 + 4294967251) & 0xFFFFFFFF;
if ($t2 === 0) { break 2; } elseif ($t2 === 1) { break 3; } elseif ($t2 === 2) { break 3; } elseif ($t2 === 3) { break 3; } elseif ($t2 === 4) { break 3; } elseif ($t2 === 5) { break 3; } elseif ($t2 === 6) { break 3; } elseif ($t2 === 7) { break 3; } elseif ($t2 === 8) { break 3; } elseif ($t2 === 9) { break 3; } elseif ($t2 === 10) { break 3; } elseif ($t2 === 11) { break 3; } elseif ($t2 === 12) { break 3; } elseif ($t2 === 13) { break 3; } elseif ($t2 === 14) { break 3; } elseif ($t2 === 15) { break 5; } else { break 1; }
} while (false);
$l9 = 0;
$l7 = 1;
$t3 = ($l11 + 4294967173) & 0xFFFFFFFF;
if ($t3 === 0) { break 4; } elseif ($t3 === 1) { break 2; } elseif ($t3 === 2) { break 4; } else { break 2; }
} while (false);
$l12 = ($l10 + 1) & 0xFFFFFFFF;
$l9 = $l12;
$t4 = ($l12 !== 3);
if ($t4) { break 1; }
$l12 = ($l8 + 1) & 0xFFFFFFFF;
$l7 = 0;
break 3;
} while (false);
$l10 = ($l8 + 1) & 0xFFFFFFFF;
$l8 = $l10;
$l9 = $l9;
$l7 = 1;
$t5 = ($l3 !== $l10);
if ($t5) { continue 1; }
break;
}
} while (false);
$l13 = $l12;
$l10 = 0;
do {
do {
do {
do {
do {
do {
do {
do {
$t6 = $l7;
if ($t6) { break 1; }
do {
do {
$t7 = ($l13 === 0);
if ($t7) { break 1; }
do {
do {
$t8 = ($l3 > $l13);
if ($t8) { break 1; }
$l9 = (int)(($l3 === $l13));
break 2;
} while (false);
$t9 = (($l2 + $l13) & 0xFFFFFFFF); if ($t9 < 0 || $t9 + 1 > $__astroPHP_N) __oob($t9);
$l9 = (int)((__s32((__s8_32(ord($__astroPHP_M[$t9])))) > __s32(4294967231)));
} while (false);
$t10 = $l9;
if ($t10) { break 1; }
$l12 = 0;
break 2;
} while (false);
$l9 = ($l3 - $l13) & 0xFFFFFFFF;
$l12 = ($l2 + $l13) & 0xFFFFFFFF;
} while (false);
$l14 = $l9;
$l15 = $l12;
$t11 = ($l15 === 0);
if ($t11) { break 2; }
$t12 = $l6 + 616; $t13 = 0; if ($t12 < 0 || $t12 + 4 > $__astroPHP_N) __oob($t12);
$__astroPHP_M[$t12] = chr($t13 & 255); $__astroPHP_M[$t12 + 1] = chr(($t13 >> 8) & 255); $__astroPHP_M[$t12 + 2] = chr(($t13 >> 16) & 255); $__astroPHP_M[$t12 + 3] = chr(($t13 >> 24) & 255);
$t14 = $l6 + 608; $t15 = 17179869184; if ($t14 < 0 || $t14 + 8 > $__astroPHP_N) __oob($t14);
__st64($__astroPHP_M, $t14, $t15);
do {
$t16 = ($l14 === 0);
if ($t16) { break 1; }
$l16 = ($l15 + 1) & 0xFFFFFFFF;
$l8 = 0;
$l9 = $l8;
$l12 = 0;
$l7 = 1;
$l8 = $l8;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l17 = $l7;
$l9 = $l9;
$l12 = $l12;
$t17 = (($l15 + $l12) & 0xFFFFFFFF); if ($t17 < 0 || $t17 + 1 > $__astroPHP_N) __oob($t17);
$l18 = ord($__astroPHP_M[$t17]);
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
$t18 = $l8 & 255;
if ($t18 === 0) { break 9; } elseif ($t18 === 1) { break 1; } elseif ($t18 === 2) { break 2; } elseif ($t18 === 3) { break 3; } elseif ($t18 === 4) { break 4; } elseif ($t18 === 5) { break 5; } elseif ($t18 === 6) { break 6; } elseif ($t18 === 7) { break 7; } elseif ($t18 === 8) { break 8; } else { break 9; }
} while (false);
$l11 = $l9;
$l7 = 0;
$l8 = $l12;
$l10 = $l9;
$t19 = ($l18 + 4294967286) & 0xFFFFFFFF;
if ($t19 === 0) { break 27; } elseif ($t19 === 1) { break 44; } elseif ($t19 === 2) { break 44; } elseif ($t19 === 3) { break 27; } elseif ($t19 === 4) { break 44; } elseif ($t19 === 5) { break 44; } elseif ($t19 === 6) { break 44; } elseif ($t19 === 7) { break 44; } elseif ($t19 === 8) { break 44; } elseif ($t19 === 9) { break 44; } elseif ($t19 === 10) { break 44; } elseif ($t19 === 11) { break 44; } elseif ($t19 === 12) { break 44; } elseif ($t19 === 13) { break 44; } elseif ($t19 === 14) { break 44; } elseif ($t19 === 15) { break 44; } elseif ($t19 === 16) { break 44; } elseif ($t19 === 17) { break 44; } elseif ($t19 === 18) { break 44; } elseif ($t19 === 19) { break 44; } elseif ($t19 === 20) { break 44; } elseif ($t19 === 21) { break 44; } elseif ($t19 === 22) { break 44; } elseif ($t19 === 23) { break 44; } elseif ($t19 === 24) { break 44; } elseif ($t19 === 25) { break 44; } elseif ($t19 === 26) { break 44; } elseif ($t19 === 27) { break 44; } elseif ($t19 === 28) { break 44; } elseif ($t19 === 29) { break 53; } else { break 9; }
} while (false);
$l11 = $l9;
$l7 = 0;
$l8 = $l12;
$l10 = $l9;
$t20 = ($l18 + 4294967286) & 0xFFFFFFFF;
if ($t20 === 0) { break 26; } elseif ($t20 === 1) { break 42; } elseif ($t20 === 2) { break 42; } elseif ($t20 === 3) { break 26; } elseif ($t20 === 4) { break 42; } elseif ($t20 === 5) { break 42; } elseif ($t20 === 6) { break 42; } elseif ($t20 === 7) { break 42; } elseif ($t20 === 8) { break 42; } elseif ($t20 === 9) { break 42; } elseif ($t20 === 10) { break 42; } elseif ($t20 === 11) { break 42; } elseif ($t20 === 12) { break 42; } elseif ($t20 === 13) { break 42; } elseif ($t20 === 14) { break 42; } elseif ($t20 === 15) { break 42; } elseif ($t20 === 16) { break 42; } elseif ($t20 === 17) { break 42; } elseif ($t20 === 18) { break 42; } elseif ($t20 === 19) { break 42; } elseif ($t20 === 20) { break 42; } elseif ($t20 === 21) { break 42; } elseif ($t20 === 22) { break 42; } elseif ($t20 === 23) { break 42; } elseif ($t20 === 24) { break 52; } else { break 9; }
} while (false);
$l11 = 3;
$l7 = $l17;
$l8 = $l12;
$l10 = $l9;
do {
$t21 = ($l18 + 4294967204) & 0xFFFFFFFF;
if ($t21 === 0) { break 13; } elseif ($t21 === 1) { break 52; } elseif ($t21 === 2) { break 52; } elseif ($t21 === 3) { break 52; } elseif ($t21 === 4) { break 15; } else { break 1; }
} while (false);
$t22 = ($l18 === 36);
if ($t22) { break 13; }
break 48;
} while (false);
$l11 = 1;
$l7 = 1;
$l8 = $l12;
$l10 = 4;
$l19 = $l17;
$t23 = ($l18 + 4294967286) & 0xFFFFFFFF;
if ($t23 === 0) { break 34; } elseif ($t23 === 1) { break 33; } elseif ($t23 === 2) { break 33; } elseif ($t23 === 3) { break 34; } elseif ($t23 === 4) { break 33; } elseif ($t23 === 5) { break 33; } elseif ($t23 === 6) { break 33; } elseif ($t23 === 7) { break 33; } elseif ($t23 === 8) { break 33; } elseif ($t23 === 9) { break 33; } elseif ($t23 === 10) { break 33; } elseif ($t23 === 11) { break 33; } elseif ($t23 === 12) { break 33; } elseif ($t23 === 13) { break 33; } elseif ($t23 === 14) { break 33; } elseif ($t23 === 15) { break 33; } elseif ($t23 === 16) { break 33; } elseif ($t23 === 17) { break 33; } elseif ($t23 === 18) { break 33; } elseif ($t23 === 19) { break 33; } elseif ($t23 === 20) { break 33; } elseif ($t23 === 21) { break 33; } elseif ($t23 === 22) { break 33; } elseif ($t23 === 23) { break 34; } elseif ($t23 === 24) { break 14; } elseif ($t23 === 25) { break 33; } elseif ($t23 === 26) { break 33; } elseif ($t23 === 27) { break 34; } elseif ($t23 === 28) { break 34; } elseif ($t23 === 29) { break 50; } elseif ($t23 === 30) { break 34; } elseif ($t23 === 31) { break 18; } elseif ($t23 === 32) { break 34; } elseif ($t23 === 33) { break 34; } elseif ($t23 === 34) { break 34; } elseif ($t23 === 35) { break 34; } elseif ($t23 === 36) { break 33; } elseif ($t23 === 37) { break 19; } elseif ($t23 === 38) { break 33; } elseif ($t23 === 39) { break 33; } elseif ($t23 === 40) { break 33; } elseif ($t23 === 41) { break 33; } elseif ($t23 === 42) { break 33; } elseif ($t23 === 43) { break 33; } elseif ($t23 === 44) { break 33; } elseif ($t23 === 45) { break 33; } elseif ($t23 === 46) { break 33; } elseif ($t23 === 47) { break 33; } elseif ($t23 === 48) { break 34; } elseif ($t23 === 49) { break 34; } elseif ($t23 === 50) { break 34; } elseif ($t23 === 51) { break 34; } elseif ($t23 === 52) { break 34; } elseif ($t23 === 53) { break 34; } elseif ($t23 === 54) { break 33; } elseif ($t23 === 55) { break 33; } elseif ($t23 === 56) { break 33; } elseif ($t23 === 57) { break 33; } elseif ($t23 === 58) { break 33; } elseif ($t23 === 59) { break 33; } elseif ($t23 === 60) { break 33; } elseif ($t23 === 61) { break 33; } elseif ($t23 === 62) { break 33; } elseif ($t23 === 63) { break 33; } elseif ($t23 === 64) { break 33; } elseif ($t23 === 65) { break 33; } elseif ($t23 === 66) { break 33; } elseif ($t23 === 67) { break 33; } elseif ($t23 === 68) { break 33; } elseif ($t23 === 69) { break 33; } elseif ($t23 === 70) { break 33; } elseif ($t23 === 71) { break 33; } elseif ($t23 === 72) { break 33; } elseif ($t23 === 73) { break 33; } elseif ($t23 === 74) { break 33; } elseif ($t23 === 75) { break 33; } elseif ($t23 === 76) { break 33; } elseif ($t23 === 77) { break 33; } elseif ($t23 === 78) { break 33; } elseif ($t23 === 79) { break 33; } elseif ($t23 === 80) { break 33; } elseif ($t23 === 81) { break 34; } elseif ($t23 === 82) { break 33; } elseif ($t23 === 83) { break 18; } elseif ($t23 === 84) { break 34; } elseif ($t23 === 85) { break 33; } elseif ($t23 === 86) { break 15; } elseif ($t23 === 87) { break 33; } elseif ($t23 === 88) { break 33; } elseif ($t23 === 89) { break 33; } elseif ($t23 === 90) { break 33; } elseif ($t23 === 91) { break 33; } elseif ($t23 === 92) { break 33; } elseif ($t23 === 93) { break 33; } elseif ($t23 === 94) { break 33; } elseif ($t23 === 95) { break 33; } elseif ($t23 === 96) { break 33; } elseif ($t23 === 97) { break 33; } elseif ($t23 === 98) { break 33; } elseif ($t23 === 99) { break 33; } elseif ($t23 === 100) { break 33; } elseif ($t23 === 101) { break 33; } elseif ($t23 === 102) { break 33; } elseif ($t23 === 103) { break 33; } elseif ($t23 === 104) { break 33; } elseif ($t23 === 105) { break 33; } elseif ($t23 === 106) { break 33; } elseif ($t23 === 107) { break 33; } elseif ($t23 === 108) { break 33; } elseif ($t23 === 109) { break 33; } elseif ($t23 === 110) { break 33; } elseif ($t23 === 111) { break 33; } elseif ($t23 === 112) { break 33; } elseif ($t23 === 113) { break 16; } elseif ($t23 === 114) { break 34; } elseif ($t23 === 115) { break 17; } elseif ($t23 === 116) { break 34; } else { break 33; }
} while (false);
$l7 = (int)(($l18 === 10));
$l11 = ($l7) ? $l9 : 5;
$l7 = $l7 | $l17;
break 48;
} while (false);
$t24 = ($l18 === 42);
if ($t24) { break 18; }
break 44;
} while (false);
do {
$t25 = ($l18 + 4294967286) & 0xFFFFFFFF;
if ($t25 === 0) { break 22; } elseif ($t25 === 1) { break 37; } elseif ($t25 === 2) { break 37; } elseif ($t25 === 3) { break 22; } else { break 1; }
} while (false);
$l11 = 8;
$l7 = $l17;
$l8 = $l12;
$l10 = $l9;
$t26 = ($l18 + 4294967205) & 0xFFFFFFFF;
if ($t26 === 0) { break 47; } elseif ($t26 === 1) { break 18; } else { break 5; }
} while (false);
do {
$t27 = ($l18 + 4294967286) & 0xFFFFFFFF;
if ($t27 === 0) { break 21; } elseif ($t27 === 1) { break 35; } elseif ($t27 === 2) { break 35; } elseif ($t27 === 3) { break 21; } else { break 1; }
} while (false);
$l11 = 7;
$l7 = $l17;
$l8 = $l12;
$l10 = $l9;
$t28 = ($l18 + 4294967204) & 0xFFFFFFFF;
if ($t28 === 0) { break 19; } elseif ($t28 === 1) { break 46; } else { break 34; }
} while (false);
$t29 = ($l18 !== 45);
if ($t29) { break 40; }
$l7 = ($l12 + 2) & 0xFFFFFFFF;
$t30 = ($l7 >= $l14);
if ($t30) { break 40; }
$l8 = ($l12 + 1) & 0xFFFFFFFF;
$t31 = ($l8 >= $l14);
if ($t31) { break 21; }
$t32 = (($l15 + $l8) & 0xFFFFFFFF); if ($t32 < 0 || $t32 + 1 > $__astroPHP_N) __oob($t32);
$t33 = ((ord($__astroPHP_M[$t32])) !== 45);
if ($t33) { break 40; }
$t34 = (($l15 + $l7) & 0xFFFFFFFF); if ($t34 < 0 || $t34 + 1 > $__astroPHP_N) __oob($t34);
$t35 = ((ord($__astroPHP_M[$t34])) !== 45);
if ($t35) { break 40; }
C132::f132(($l6 + 608) & 0xFFFFFFFF);
C1024::f1024(($l6 + 608) & 0xFFFFFFFF);
$l7 = ($l12 + $l13) & 0xFFFFFFFF;
$l12 = ($l7 + 3) & 0xFFFFFFFF;
$t36 = $l12;
if ($t36) { break 20; }
break 38;
} while (false);
$t37 = ($l18 === 92);
if ($t37) { break 3; }
break 35;
} while (false);
$t38 = ($l18 === 92);
if ($t38) { break 3; }
break 33;
} while (false);
$t39 = ($l18 === 47);
if ($t39) { break 14; }
break 31;
} while (false);
$l8 = ($l12 + 1) & 0xFFFFFFFF;
$t40 = ($l8 >= $l14);
if ($t40) { break 32; }
$l11 = 1;
$l7 = $l17;
$l8 = $l8;
$l10 = $l9;
break 41;
} while (false);
$l8 = ($l12 + 1) & 0xFFFFFFFF;
$t41 = ($l8 >= $l14);
if ($t41) { break 30; }
$l11 = 2;
$l7 = $l17;
$l8 = $l8;
$l10 = $l9;
break 40;
} while (false);
$l11 = 3;
$l7 = $l17;
$l8 = ($l12 + 1) & 0xFFFFFFFF;
$l8 = (($l8 < $l14)) ? $l8 : $l12;
$l10 = $l9;
break 39;
} while (false);
$l8 = ($l12 + 1) & 0xFFFFFFFF;
$t42 = ($l8 >= $l14);
if ($t42) { break 35; }
$t43 = (($l15 + $l8) & 0xFFFFFFFF); if ($t43 < 0 || $t43 + 1 > $__astroPHP_N) __oob($t43);
$t44 = ((ord($__astroPHP_M[$t43])) !== 123);
if ($t44) { break 35; }
$t45 = $l6 + 616; if ($t45 < 0 || $t45 + 4 > $__astroPHP_N) __oob($t45);
$l12 = unpack('V', $__astroPHP_M, $t45)[1];
$t46 = ($l12 === 0);
if ($t46) { break 15; }
$t47 = $l6 + 612; if ($t47 < 0 || $t47 + 4 > $__astroPHP_N) __oob($t47);
$l12 = ((((unpack('V', $__astroPHP_M, $t47)[1]) + (($l12 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 4294967292) & 0xFFFFFFFF;
$t48 = ($l12 === 0);
if ($t48) { break 15; }
$t49 = $l12; $t50 = 1; if ($t49 < 0 || $t49 + 4 > $__astroPHP_N) __oob($t49);
$__astroPHP_M[$t49] = chr($t50 & 255); $__astroPHP_M[$t49 + 1] = chr(($t50 >> 8) & 255); $__astroPHP_M[$t49 + 2] = chr(($t50 >> 16) & 255); $__astroPHP_M[$t49 + 3] = chr(($t50 >> 24) & 255);
$l11 = 4;
$l7 = 1;
$l8 = $l8;
$l10 = $l9;
break 38;
} while (false);
do {
$t51 = $l6 + 616; if ($t51 < 0 || $t51 + 4 > $__astroPHP_N) __oob($t51);
$l7 = unpack('V', $__astroPHP_M, $t51)[1];
$t52 = ($l7 === 0);
if ($t52) { break 1; }
$t53 = $l6 + 616; $t54 = ($l7 + 4294967295) & 0xFFFFFFFF; if ($t53 < 0 || $t53 + 4 > $__astroPHP_N) __oob($t53);
$__astroPHP_M[$t53] = chr($t54 & 255); $__astroPHP_M[$t53 + 1] = chr(($t54 >> 8) & 255); $__astroPHP_M[$t53 + 2] = chr(($t54 >> 16) & 255); $__astroPHP_M[$t53 + 3] = chr(($t54 >> 24) & 255);
} while (false);
$t55 = $l6 + 616; if ($t55 < 0 || $t55 + 4 > $__astroPHP_N) __oob($t55);
$l11 = (unpack('V', $__astroPHP_M, $t55)[1]) ? 4 : 0;
$l7 = 0;
break 36;
} while (false);
$l11 = 2;
$l7 = 1;
$l8 = $l12;
break 23;
} while (false);
do {
$t56 = $l6 + 616; if ($t56 < 0 || $t56 + 4 > $__astroPHP_N) __oob($t56);
$l7 = unpack('V', $__astroPHP_M, $t56)[1];
$t57 = $l6 + 608; if ($t57 < 0 || $t57 + 4 > $__astroPHP_N) __oob($t57);
$t58 = ($l7 !== (unpack('V', $__astroPHP_M, $t57)[1]));
if ($t58) { break 1; }
C976::f976(($l6 + 608) & 0xFFFFFFFF);
} while (false);
$t59 = $l6 + 612; if ($t59 < 0 || $t59 + 4 > $__astroPHP_N) __oob($t59);
$t60 = (((unpack('V', $__astroPHP_M, $t59)[1]) + (($l7 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); $t61 = 0; if ($t60 < 0 || $t60 + 4 > $__astroPHP_N) __oob($t60);
$__astroPHP_M[$t60] = chr($t61 & 255); $__astroPHP_M[$t60 + 1] = chr(($t61 >> 8) & 255); $__astroPHP_M[$t60 + 2] = chr(($t61 >> 16) & 255); $__astroPHP_M[$t60 + 3] = chr(($t61 >> 24) & 255);
$t62 = $l6 + 616; $t63 = ($l7 + 1) & 0xFFFFFFFF; if ($t62 < 0 || $t62 + 4 > $__astroPHP_N) __oob($t62);
$__astroPHP_M[$t62] = chr($t63 & 255); $__astroPHP_M[$t62 + 1] = chr(($t63 >> 8) & 255); $__astroPHP_M[$t62 + 2] = chr(($t63 >> 16) & 255); $__astroPHP_M[$t62 + 3] = chr(($t63 >> 24) & 255);
$l11 = 3;
$l7 = 1;
break 34;
} while (false);
$t64 = $l6 + 616; if ($t64 < 0 || $t64 + 4 > $__astroPHP_N) __oob($t64);
$l7 = unpack('V', $__astroPHP_M, $t64)[1];
$t65 = ($l7 === 0);
if ($t65) { break 12; }
$t66 = $l6 + 612; if ($t66 < 0 || $t66 + 4 > $__astroPHP_N) __oob($t66);
$l7 = ((((unpack('V', $__astroPHP_M, $t66)[1]) + (($l7 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 4294967292) & 0xFFFFFFFF;
$t67 = ($l7 === 0);
if ($t67) { break 12; }
$t68 = $l7; if ($t68 < 0 || $t68 + 4 > $__astroPHP_N) __oob($t68);
$t69 = $l7; $t70 = ((unpack('V', $__astroPHP_M, $t68)[1]) + 1) & 0xFFFFFFFF; if ($t69 < 0 || $t69 + 4 > $__astroPHP_N) __oob($t69);
$__astroPHP_M[$t69] = chr($t70 & 255); $__astroPHP_M[$t69 + 1] = chr(($t70 >> 8) & 255); $__astroPHP_M[$t69 + 2] = chr(($t70 >> 16) & 255); $__astroPHP_M[$t69 + 3] = chr(($t70 >> 24) & 255);
$l11 = 4;
$l7 = 1;
break 33;
} while (false);
$t71 = $l6 + 616; if ($t71 < 0 || $t71 + 4 > $__astroPHP_N) __oob($t71);
$l7 = unpack('V', $__astroPHP_M, $t71)[1];
$t72 = ($l7 === 0);
if ($t72) { break 12; }
$t73 = $l6 + 612; if ($t73 < 0 || $t73 + 4 > $__astroPHP_N) __oob($t73);
$l7 = ((((unpack('V', $__astroPHP_M, $t73)[1]) + (($l7 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 4294967292) & 0xFFFFFFFF;
$t74 = ($l7 === 0);
if ($t74) { break 12; }
$t75 = $l7; if ($t75 < 0 || $t75 + 4 > $__astroPHP_N) __oob($t75);
$l8 = ((unpack('V', $__astroPHP_M, $t75)[1]) + 4294967295) & 0xFFFFFFFF;
$t76 = $l7; $t77 = $l8; if ($t76 < 0 || $t76 + 4 > $__astroPHP_N) __oob($t76);
$__astroPHP_M[$t76] = chr($t77 & 255); $__astroPHP_M[$t76 + 1] = chr(($t77 >> 8) & 255); $__astroPHP_M[$t76 + 2] = chr(($t77 >> 16) & 255); $__astroPHP_M[$t76 + 3] = chr(($t77 >> 24) & 255);
$l11 = ($l8) ? 4 : 3;
$l7 = 0;
break 32;
} while (false);
$l11 = 4;
$l7 = 0;
break 31;
} while (false);
$l19 = ($l12 + 1) & 0xFFFFFFFF;
$t78 = ($l19 < $l14);
if ($t78) { break 12; }
break 13;
} while (false);
$l8 = ($l12 + 1) & 0xFFFFFFFF;
$t79 = ($l8 >= $l14);
if ($t79) { break 26; }
$t80 = (($l15 + $l8) & 0xFFFFFFFF); if ($t80 < 0 || $t80 + 1 > $__astroPHP_N) __oob($t80);
$l10 = (int)(((ord($__astroPHP_M[$t80])) === 47));
$l11 = ($l10) ? $l9 : 6;
$l7 = $l17;
$l8 = ($l10) ? $l8 : $l12;
$l10 = $l9;
break 30;
} while (false);
$l8 = ($l12 + 1) & 0xFFFFFFFF;
$t81 = ($l8 >= $l14);
if ($t81) { break 18; }
$l11 = 7;
$l7 = $l17;
$l8 = $l8;
$l10 = $l9;
break 29;
} while (false);
$l8 = ($l12 + 1) & 0xFFFFFFFF;
$l10 = (((($l14 > $l8)) ? $l14 : $l8) + 4294967295) & 0xFFFFFFFF;
$l7 = $l12;
$t82 = ($l8 >= $l14);
if ($t82) { break 8; }
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
$l12 = $l7;
$t83 = (($l16 + $l12) & 0xFFFFFFFF); if ($t83 < 0 || $t83 + 1 > $__astroPHP_N) __oob($t83);
$t84 = ((((((ord($__astroPHP_M[$t83])) & 223) + 4294967231) & 0xFFFFFFFF) & 255) >= 26);
if ($t84) { break 2; }
$l7 = ($l12 + 1) & 0xFFFFFFFF;
$t85 = ((($l12 + 2) & 0xFFFFFFFF) >= $l14);
if ($t85) { break 10; }
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l11 = $l9;
$l7 = 0;
$l8 = $l12;
$l10 = $l9;
break 28;
} while (false);
$l8 = ($l12 + 1) & 0xFFFFFFFF;
$t86 = ($l8 >= $l14);
if ($t86) { break 15; }
$l11 = 8;
$l7 = $l17;
$l8 = $l8;
$l10 = $l9;
break 27;
} while (false);
$l11 = $l9;
$l7 = 1;
break 25;
} while (false);
do {
do {
$t87 = ($l3 > $l12);
if ($t87) { break 1; }
$l9 = (int)(($l3 === $l12));
break 2;
} while (false);
$t88 = (($l2 + $l12) & 0xFFFFFFFF); if ($t88 < 0 || $t88 + 1 > $__astroPHP_N) __oob($t88);
$l9 = (int)((__s32((__s8_32(ord($__astroPHP_M[$t88])))) > __s32(4294967231)));
} while (false);
$t89 = $l9;
if ($t89) { break 18; }
$l8 = 0;
break 19;
} while (false);
C1881::f1881($l8, $l14, 1094484);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C1902::f1902(1094500);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C1902::f1902(1094516);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C1902::f1902(1094532);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l11 = $l9;
$l7 = 0;
$l8 = $l10;
$l10 = $l9;
break 20;
} while (false);
$l11 = 5;
$l7 = $l17;
$l8 = $l19;
$l10 = 4;
$t90 = (($l15 + $l19) & 0xFFFFFFFF); if ($t90 < 0 || $t90 + 1 > $__astroPHP_N) __oob($t90);
$t91 = ((ord($__astroPHP_M[$t90])) + 4294967254) & 0xFFFFFFFF;
if ($t91 === 0) { break 5; } elseif ($t91 === 1) { break 1; } elseif ($t91 === 2) { break 1; } elseif ($t91 === 3) { break 1; } elseif ($t91 === 4) { break 1; } elseif ($t91 === 5) { break 19; } else { break 1; }
} while (false);
$l19 = 0;
$t92 = (($l17 & 1) === 0);
if ($t92) { break 1; }
$l11 = 7;
$l7 = 1;
$l8 = $l12;
break 5;
} while (false);
$l17 = $l19;
$t93 = (($l18 > 96)) ? ((int)(($l18 < 123))) : ((($l18 > 64)) ? ((int)(($l18 < 91))) : ((int)((((($l18 + 4294967248) & 0xFFFFFFFF) & 255) < 10))));
if ($t93) { break 2; }
$l11 = 4;
$l7 = 0;
$l8 = $l12;
$l10 = $l9;
do {
$t94 = ($l18 + 4294967287) & 0xFFFFFFFF;
if ($t94 === 0) { break 10; } elseif ($t94 === 1) { break 2; } elseif ($t94 === 2) { break 2; } elseif ($t94 === 3) { break 2; } elseif ($t94 === 4) { break 2; } elseif ($t94 === 5) { break 2; } elseif ($t94 === 6) { break 2; } elseif ($t94 === 7) { break 2; } elseif ($t94 === 8) { break 2; } elseif ($t94 === 9) { break 2; } elseif ($t94 === 10) { break 2; } elseif ($t94 === 11) { break 2; } elseif ($t94 === 12) { break 2; } elseif ($t94 === 13) { break 2; } elseif ($t94 === 14) { break 2; } elseif ($t94 === 15) { break 2; } elseif ($t94 === 16) { break 2; } elseif ($t94 === 17) { break 2; } elseif ($t94 === 18) { break 2; } elseif ($t94 === 19) { break 2; } elseif ($t94 === 20) { break 2; } elseif ($t94 === 21) { break 2; } elseif ($t94 === 22) { break 2; } elseif ($t94 === 23) { break 10; } elseif ($t94 === 24) { break 2; } elseif ($t94 === 25) { break 2; } elseif ($t94 === 26) { break 2; } elseif ($t94 === 27) { break 18; } else { break 1; }
} while (false);
$t95 = ($l18 === 95);
if ($t95) { break 2; }
} while (false);
$l11 = 4;
$l7 = 1;
break 15;
} while (false);
$l11 = 4;
$l7 = 0;
break 14;
} while (false);
$l11 = 6;
$l7 = $l17;
$l8 = $l19;
} while (false);
$l10 = 4;
break 13;
} while (false);
$l11 = 8;
break 10;
} while (false);
$l11 = 7;
break 9;
} while (false);
$l11 = 2;
break 8;
} while (false);
$l11 = 1;
break 7;
} while (false);
$l11 = 4;
$l7 = $l17;
break 7;
} while (false);
$l9 = ($l3 - $l12) & 0xFFFFFFFF;
$l8 = ($l2 + $l12) & 0xFFFFFFFF;
} while (false);
$l9 = $l9;
do {
do {
$l8 = $l8;
$t96 = ($l8 === 0);
if ($t96) { break 1; }
$t97 = C1129::f1129($l8, $l9, 10);
$t98 = $t97;
if ($t98) { break 2; }
} while (false);
do {
do {
$t99 = ($l12 === 0);
if ($t99) { break 1; }
do {
do {
$t100 = ($l3 > $l12);
if ($t100) { break 1; }
$l9 = (int)(($l3 === $l12));
break 2;
} while (false);
$t101 = (($l2 + $l12) & 0xFFFFFFFF); if ($t101 < 0 || $t101 + 1 > $__astroPHP_N) __oob($t101);
$l9 = (int)((__s32((__s8_32(ord($__astroPHP_M[$t101])))) > __s32(4294967231)));
} while (false);
$t102 = $l9;
if ($t102) { break 1; }
$l8 = 0;
break 2;
} while (false);
$l9 = ($l3 - $l12) & 0xFFFFFFFF;
$l8 = ($l2 + $l12) & 0xFFFFFFFF;
} while (false);
$l9 = $l9;
do {
do {
$l8 = $l8;
$t103 = $l8;
if ($t103) { break 1; }
$l9 = 0;
break 2;
} while (false);
$t104 = C1770::f1770($l8, $l9, 1079703, 2);
$l9 = $t104;
} while (false);
$l9 = ($l9) ? (($l7 + 5) & 0xFFFFFFFF) : $l12;
$l12 = $l12;
$l8 = $l7;
$l10 = 1;
break 10;
} while (false);
$l9 = ($l7 + 4) & 0xFFFFFFFF;
$l12 = $l12;
$l8 = $l7;
$l10 = 1;
break 9;
} while (false);
$l19 = $l17;
$l11 = 1;
$l7 = 1;
$l8 = $l12;
$l10 = 0;
do {
do {
do {
do {
do {
do {
$t105 = ($l18 + 4294967286) & 0xFFFFFFFF;
if ($t105 === 0) { break 6; } elseif ($t105 === 1) { break 5; } elseif ($t105 === 2) { break 5; } elseif ($t105 === 3) { break 6; } elseif ($t105 === 4) { break 5; } elseif ($t105 === 5) { break 5; } elseif ($t105 === 6) { break 5; } elseif ($t105 === 7) { break 5; } elseif ($t105 === 8) { break 5; } elseif ($t105 === 9) { break 5; } elseif ($t105 === 10) { break 5; } elseif ($t105 === 11) { break 5; } elseif ($t105 === 12) { break 5; } elseif ($t105 === 13) { break 5; } elseif ($t105 === 14) { break 5; } elseif ($t105 === 15) { break 5; } elseif ($t105 === 16) { break 5; } elseif ($t105 === 17) { break 5; } elseif ($t105 === 18) { break 5; } elseif ($t105 === 19) { break 5; } elseif ($t105 === 20) { break 5; } elseif ($t105 === 21) { break 5; } elseif ($t105 === 22) { break 5; } elseif ($t105 === 23) { break 6; } elseif ($t105 === 24) { break 1; } elseif ($t105 === 25) { break 5; } elseif ($t105 === 26) { break 5; } elseif ($t105 === 27) { break 6; } elseif ($t105 === 28) { break 6; } elseif ($t105 === 29) { break 11; } elseif ($t105 === 30) { break 6; } elseif ($t105 === 31) { break 3; } elseif ($t105 === 32) { break 6; } elseif ($t105 === 33) { break 6; } elseif ($t105 === 34) { break 6; } elseif ($t105 === 35) { break 6; } elseif ($t105 === 36) { break 5; } elseif ($t105 === 37) { break 4; } elseif ($t105 === 38) { break 5; } elseif ($t105 === 39) { break 5; } elseif ($t105 === 40) { break 5; } elseif ($t105 === 41) { break 5; } elseif ($t105 === 42) { break 5; } elseif ($t105 === 43) { break 5; } elseif ($t105 === 44) { break 5; } elseif ($t105 === 45) { break 5; } elseif ($t105 === 46) { break 5; } elseif ($t105 === 47) { break 5; } elseif ($t105 === 48) { break 6; } elseif ($t105 === 49) { break 6; } elseif ($t105 === 50) { break 6; } elseif ($t105 === 51) { break 6; } elseif ($t105 === 52) { break 6; } elseif ($t105 === 53) { break 6; } elseif ($t105 === 54) { break 5; } elseif ($t105 === 55) { break 5; } elseif ($t105 === 56) { break 5; } elseif ($t105 === 57) { break 5; } elseif ($t105 === 58) { break 5; } elseif ($t105 === 59) { break 5; } elseif ($t105 === 60) { break 5; } elseif ($t105 === 61) { break 5; } elseif ($t105 === 62) { break 5; } elseif ($t105 === 63) { break 5; } elseif ($t105 === 64) { break 5; } elseif ($t105 === 65) { break 5; } elseif ($t105 === 66) { break 5; } elseif ($t105 === 67) { break 5; } elseif ($t105 === 68) { break 5; } elseif ($t105 === 69) { break 5; } elseif ($t105 === 70) { break 5; } elseif ($t105 === 71) { break 5; } elseif ($t105 === 72) { break 5; } elseif ($t105 === 73) { break 5; } elseif ($t105 === 74) { break 5; } elseif ($t105 === 75) { break 5; } elseif ($t105 === 76) { break 5; } elseif ($t105 === 77) { break 5; } elseif ($t105 === 78) { break 5; } elseif ($t105 === 79) { break 5; } elseif ($t105 === 80) { break 5; } elseif ($t105 === 81) { break 6; } elseif ($t105 === 82) { break 5; } elseif ($t105 === 83) { break 3; } elseif ($t105 === 84) { break 6; } elseif ($t105 === 85) { break 5; } elseif ($t105 === 86) { break 2; } elseif ($t105 === 87) { break 5; } elseif ($t105 === 88) { break 5; } elseif ($t105 === 89) { break 5; } elseif ($t105 === 90) { break 5; } elseif ($t105 === 91) { break 5; } elseif ($t105 === 92) { break 5; } elseif ($t105 === 93) { break 5; } elseif ($t105 === 94) { break 5; } elseif ($t105 === 95) { break 5; } elseif ($t105 === 96) { break 5; } elseif ($t105 === 97) { break 5; } elseif ($t105 === 98) { break 5; } elseif ($t105 === 99) { break 5; } elseif ($t105 === 100) { break 5; } elseif ($t105 === 101) { break 5; } elseif ($t105 === 102) { break 5; } elseif ($t105 === 103) { break 5; } elseif ($t105 === 104) { break 5; } elseif ($t105 === 105) { break 5; } elseif ($t105 === 106) { break 5; } elseif ($t105 === 107) { break 5; } elseif ($t105 === 108) { break 5; } elseif ($t105 === 109) { break 5; } elseif ($t105 === 110) { break 5; } elseif ($t105 === 111) { break 5; } elseif ($t105 === 112) { break 5; } elseif ($t105 === 113) { break 6; } elseif ($t105 === 114) { break 6; } elseif ($t105 === 115) { break 6; } elseif ($t105 === 116) { break 6; } else { break 5; }
} while (false);
$l11 = 2;
$l7 = 1;
$l8 = $l12;
$l10 = 0;
break 10;
} while (false);
do {
$t106 = $l6 + 616; if ($t106 < 0 || $t106 + 4 > $__astroPHP_N) __oob($t106);
$l7 = unpack('V', $__astroPHP_M, $t106)[1];
$t107 = $l6 + 608; if ($t107 < 0 || $t107 + 4 > $__astroPHP_N) __oob($t107);
$t108 = ($l7 !== (unpack('V', $__astroPHP_M, $t107)[1]));
if ($t108) { break 1; }
C976::f976(($l6 + 608) & 0xFFFFFFFF);
} while (false);
$t109 = $l6 + 612; if ($t109 < 0 || $t109 + 4 > $__astroPHP_N) __oob($t109);
$t110 = (((unpack('V', $__astroPHP_M, $t109)[1]) + (($l7 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); $t111 = 0; if ($t110 < 0 || $t110 + 4 > $__astroPHP_N) __oob($t110);
$__astroPHP_M[$t110] = chr($t111 & 255); $__astroPHP_M[$t110 + 1] = chr(($t111 >> 8) & 255); $__astroPHP_M[$t110 + 2] = chr(($t111 >> 16) & 255); $__astroPHP_M[$t110 + 3] = chr(($t111 >> 24) & 255);
$t112 = $l6 + 616; $t113 = ($l7 + 1) & 0xFFFFFFFF; if ($t112 < 0 || $t112 + 4 > $__astroPHP_N) __oob($t112);
$__astroPHP_M[$t112] = chr($t113 & 255); $__astroPHP_M[$t112 + 1] = chr(($t113 >> 8) & 255); $__astroPHP_M[$t112 + 2] = chr(($t113 >> 16) & 255); $__astroPHP_M[$t112 + 3] = chr(($t113 >> 24) & 255);
$l11 = 3;
$l7 = 1;
break 8;
} while (false);
$l11 = 0;
$l7 = 0;
break 7;
} while (false);
do {
do {
$l19 = ($l12 + 1) & 0xFFFFFFFF;
$t114 = ($l19 >= $l14);
if ($t114) { break 1; }
$l11 = 5;
$l7 = $l17;
$l8 = $l19;
$l10 = 0;
$t115 = (($l15 + $l19) & 0xFFFFFFFF); if ($t115 < 0 || $t115 + 1 > $__astroPHP_N) __oob($t115);
$t116 = ((ord($__astroPHP_M[$t115])) + 4294967254) & 0xFFFFFFFF;
if ($t116 === 0) { break 2; } elseif ($t116 === 1) { break 1; } elseif ($t116 === 2) { break 1; } elseif ($t116 === 3) { break 1; } elseif ($t116 === 4) { break 1; } elseif ($t116 === 5) { break 9; } else { break 1; }
} while (false);
do {
$t117 = $l17 & 1;
if ($t117) { break 1; }
$l19 = 0;
break 3;
} while (false);
$l11 = 7;
$l7 = 1;
$l8 = $l12;
$l10 = 0;
break 8;
} while (false);
$l11 = 6;
$l7 = $l17;
$l8 = $l19;
$l10 = 0;
break 7;
} while (false);
$l17 = $l19;
$l7 = 0;
do {
$t118 = (((($l18 > 96)) ? ((int)(($l18 < 123))) : ((($l18 > 64)) ? ((int)(($l18 < 91))) : ((int)((((($l18 + 4294967248) & 0xFFFFFFFF) & 255) < 10))))) === 0);
if ($t118) { break 1; }
$l11 = $l7;
$l7 = 0;
break 6;
} while (false);
$l19 = 0;
$l11 = $l19;
$l7 = 0;
$l8 = $l12;
$l10 = $l9;
do {
do {
$t119 = ($l18 + 4294967287) & 0xFFFFFFFF;
if ($t119 === 0) { break 2; } elseif ($t119 === 1) { break 3; } elseif ($t119 === 2) { break 3; } elseif ($t119 === 3) { break 3; } elseif ($t119 === 4) { break 3; } elseif ($t119 === 5) { break 3; } elseif ($t119 === 6) { break 3; } elseif ($t119 === 7) { break 3; } elseif ($t119 === 8) { break 3; } elseif ($t119 === 9) { break 3; } elseif ($t119 === 10) { break 3; } elseif ($t119 === 11) { break 3; } elseif ($t119 === 12) { break 3; } elseif ($t119 === 13) { break 3; } elseif ($t119 === 14) { break 3; } elseif ($t119 === 15) { break 3; } elseif ($t119 === 16) { break 3; } elseif ($t119 === 17) { break 3; } elseif ($t119 === 18) { break 3; } elseif ($t119 === 19) { break 3; } elseif ($t119 === 20) { break 3; } elseif ($t119 === 21) { break 3; } elseif ($t119 === 22) { break 3; } elseif ($t119 === 23) { break 2; } elseif ($t119 === 24) { break 3; } elseif ($t119 === 25) { break 3; } elseif ($t119 === 26) { break 3; } elseif ($t119 === 27) { break 8; } else { break 1; }
} while (false);
$t120 = ($l18 !== 95);
if ($t120) { break 2; }
$l11 = $l19;
$l7 = 0;
break 6;
} while (false);
$l11 = 0;
$l7 = $l17;
break 5;
} while (false);
$l11 = 0;
$l7 = 1;
break 4;
} while (false);
$l11 = 6;
break 2;
} while (false);
$l11 = 3;
} while (false);
$l7 = $l17;
} while (false);
$l8 = $l12;
$l10 = $l9;
} while (false);
$l9 = $l10;
$l10 = ($l8 + 1) & 0xFFFFFFFF;
$l12 = $l10;
$l7 = $l7;
$l8 = $l11;
$t121 = ($l10 < $l14);
if ($t121) { continue 1; }
break;
}
} while (false);
C132::f132(($l6 + 608) & 0xFFFFFFFF);
C1024::f1024(($l6 + 608) & 0xFFFFFFFF);
$l10 = 0;
} while (false);
$l18 = $l10;
$l15 = $l8;
$l20 = $l12;
$l10 = $l9;
$t122 = 0 + 1079168; if ($t122 < 0 || $t122 + 8 > $__astroPHP_N) __oob($t122);
$l29 = unpack('P', $__astroPHP_M, $t122)[1];
$t123 = $l6 + 1496; $t124 = $l29; if ($t123 < 0 || $t123 + 8 > $__astroPHP_N) __oob($t123);
__st64($__astroPHP_M, $t123, $t124);
$t125 = 0 + 1079160; if ($t125 < 0 || $t125 + 8 > $__astroPHP_N) __oob($t125);
$l30 = unpack('P', $__astroPHP_M, $t125)[1];
$t126 = $l6 + 1488; $t127 = $l30; if ($t126 < 0 || $t126 + 8 > $__astroPHP_N) __oob($t126);
__st64($__astroPHP_M, $t126, $t127);
$t128 = $l6 + 1504; $t129 = $l30; if ($t128 < 0 || $t128 + 8 > $__astroPHP_N) __oob($t128);
__st64($__astroPHP_M, $t128, $t129);
$t130 = $l6 + 1512; $t131 = $l29; if ($t130 < 0 || $t130 + 8 > $__astroPHP_N) __oob($t130);
__st64($__astroPHP_M, $t130, $t131);
$t132 = C1584::f1584($l4);
$l9 = ($t132) ? 65 : 1;
$t133 = C1750::f1750($l4);
$l9 = ($t133) ? ($l9 | 4) : $l9;
do {
do {
$t134 = $l5 & 256;
if ($t134) { break 1; }
$t135 = C1746::f1746($l4);
$t136 = $t135;
if ($t136) { break 1; }
$l7 = $l9;
break 2;
} while (false);
$l7 = $l9 | 8;
} while (false);
C1731::f1731(($l6 + 648) & 0xFFFFFFFF, $l1);
$t137 = $l6 + 88; $t138 = 256; if ($t137 < 0 || $t137 + 8 > $__astroPHP_N) __oob($t137);
__st64($__astroPHP_M, $t137, $t138);
$t139 = $l6 + 80; $t140 = 0; if ($t139 < 0 || $t139 + 8 > $__astroPHP_N) __oob($t139);
__st64($__astroPHP_M, $t139, $t140);
$t141 = $l6 + 644; $t142 = $l4; if ($t141 < 0 || $t141 + 4 > $__astroPHP_N) __oob($t141);
$__astroPHP_M[$t141] = chr($t142 & 255); $__astroPHP_M[$t141 + 1] = chr(($t142 >> 8) & 255); $__astroPHP_M[$t141 + 2] = chr(($t142 >> 16) & 255); $__astroPHP_M[$t141 + 3] = chr(($t142 >> 24) & 255);
$t143 = $l6 + 640; $t144 = $l1; if ($t143 < 0 || $t143 + 4 > $__astroPHP_N) __oob($t143);
$__astroPHP_M[$t143] = chr($t144 & 255); $__astroPHP_M[$t143 + 1] = chr(($t144 >> 8) & 255); $__astroPHP_M[$t143 + 2] = chr(($t144 >> 16) & 255); $__astroPHP_M[$t143 + 3] = chr(($t144 >> 24) & 255);
$t145 = $l6 + 636; $t146 = $l1; if ($t145 < 0 || $t145 + 4 > $__astroPHP_N) __oob($t145);
$__astroPHP_M[$t145] = chr($t146 & 255); $__astroPHP_M[$t145 + 1] = chr(($t146 >> 8) & 255); $__astroPHP_M[$t145 + 2] = chr(($t146 >> 16) & 255); $__astroPHP_M[$t145 + 3] = chr(($t146 >> 24) & 255);
$t147 = $l6 + 632; $t148 = 0; if ($t147 < 0 || $t147 + 4 > $__astroPHP_N) __oob($t147);
$__astroPHP_M[$t147] = chr($t148 & 255); $__astroPHP_M[$t147 + 1] = chr(($t148 >> 8) & 255); $__astroPHP_M[$t147 + 2] = chr(($t148 >> 16) & 255); $__astroPHP_M[$t147 + 3] = chr(($t148 >> 24) & 255);
$t149 = $l6 + 624; $t150 = 4; if ($t149 < 0 || $t149 + 8 > $__astroPHP_N) __oob($t149);
__st64($__astroPHP_M, $t149, $t150);
$t151 = $l6 + 620; $t152 = $l1; if ($t151 < 0 || $t151 + 4 > $__astroPHP_N) __oob($t151);
$__astroPHP_M[$t151] = chr($t152 & 255); $__astroPHP_M[$t151 + 1] = chr(($t152 >> 8) & 255); $__astroPHP_M[$t151 + 2] = chr(($t152 >> 16) & 255); $__astroPHP_M[$t151 + 3] = chr(($t152 >> 24) & 255);
$t153 = $l6 + 616; $t154 = 0; if ($t153 < 0 || $t153 + 4 > $__astroPHP_N) __oob($t153);
$__astroPHP_M[$t153] = chr($t154 & 255); $__astroPHP_M[$t153 + 1] = chr(($t154 >> 8) & 255); $__astroPHP_M[$t153 + 2] = chr(($t154 >> 16) & 255); $__astroPHP_M[$t153 + 3] = chr(($t154 >> 24) & 255);
$t155 = $l6 + 608; $t156 = 4; if ($t155 < 0 || $t155 + 8 > $__astroPHP_N) __oob($t155);
__st64($__astroPHP_M, $t155, $t156);
$t157 = $l6 + 372; $t158 = $l5; if ($t157 < 0 || $t157 + 4 > $__astroPHP_N) __oob($t157);
$__astroPHP_M[$t157] = chr($t158 & 255); $__astroPHP_M[$t157 + 1] = chr(($t158 >> 8) & 255); $__astroPHP_M[$t157 + 2] = chr(($t158 >> 16) & 255); $__astroPHP_M[$t157 + 3] = chr(($t158 >> 24) & 255);
$t159 = $l6 + 56; $t160 = 0; if ($t159 < 0 || $t159 + 4 > $__astroPHP_N) __oob($t159);
$__astroPHP_M[$t159] = chr($t160 & 255); $__astroPHP_M[$t159 + 1] = chr(($t160 >> 8) & 255); $__astroPHP_M[$t159 + 2] = chr(($t160 >> 16) & 255); $__astroPHP_M[$t159 + 3] = chr(($t160 >> 24) & 255);
$t161 = $l6 + 60; $t162 = $l1; if ($t161 < 0 || $t161 + 4 > $__astroPHP_N) __oob($t161);
$__astroPHP_M[$t161] = chr($t162 & 255); $__astroPHP_M[$t161 + 1] = chr(($t162 >> 8) & 255); $__astroPHP_M[$t161 + 2] = chr(($t162 >> 16) & 255); $__astroPHP_M[$t161 + 3] = chr(($t162 >> 24) & 255);
$l12 = (int)((__s32($l3) < __s32(0)));
$l9 = ($l12) ? 1059993 : $l2;
$t163 = $l6 + 64; $t164 = $l9; if ($t163 < 0 || $t163 + 4 > $__astroPHP_N) __oob($t163);
$__astroPHP_M[$t163] = chr($t164 & 255); $__astroPHP_M[$t163 + 1] = chr(($t164 >> 8) & 255); $__astroPHP_M[$t163 + 2] = chr(($t164 >> 16) & 255); $__astroPHP_M[$t163 + 3] = chr(($t164 >> 24) & 255);
$t165 = $l6 + 72; $t166 = $l9; if ($t165 < 0 || $t165 + 4 > $__astroPHP_N) __oob($t165);
$__astroPHP_M[$t165] = chr($t166 & 255); $__astroPHP_M[$t165 + 1] = chr(($t166 >> 8) & 255); $__astroPHP_M[$t165 + 2] = chr(($t166 >> 16) & 255); $__astroPHP_M[$t165 + 3] = chr(($t166 >> 24) & 255);
$t167 = $l6 + 152; $t168 = 2; if ($t167 < 0 || $t167 + 4 > $__astroPHP_N) __oob($t167);
$__astroPHP_M[$t167] = chr($t168 & 255); $__astroPHP_M[$t167 + 1] = chr(($t168 >> 8) & 255); $__astroPHP_M[$t167 + 2] = chr(($t168 >> 16) & 255); $__astroPHP_M[$t167 + 3] = chr(($t168 >> 24) & 255);
$t169 = $l6 + 228; $t170 = $l4; if ($t169 < 0 || $t169 + 4 > $__astroPHP_N) __oob($t169);
$__astroPHP_M[$t169] = chr($t170 & 255); $__astroPHP_M[$t169 + 1] = chr(($t170 >> 8) & 255); $__astroPHP_M[$t169 + 2] = chr(($t170 >> 16) & 255); $__astroPHP_M[$t169 + 3] = chr(($t170 >> 24) & 255);
$t171 = $l6 + 232; $t172 = $l1; if ($t171 < 0 || $t171 + 4 > $__astroPHP_N) __oob($t171);
$__astroPHP_M[$t171] = chr($t172 & 255); $__astroPHP_M[$t171 + 1] = chr(($t172 >> 8) & 255); $__astroPHP_M[$t171 + 2] = chr(($t172 >> 16) & 255); $__astroPHP_M[$t171 + 3] = chr(($t172 >> 24) & 255);
$t173 = $l6 + 556; $t174 = $l4; if ($t173 < 0 || $t173 + 4 > $__astroPHP_N) __oob($t173);
$__astroPHP_M[$t173] = chr($t174 & 255); $__astroPHP_M[$t173 + 1] = chr(($t174 >> 8) & 255); $__astroPHP_M[$t173 + 2] = chr(($t174 >> 16) & 255); $__astroPHP_M[$t173 + 3] = chr(($t174 >> 24) & 255);
$t175 = $l6 + 236; $t176 = 0; if ($t175 < 0 || $t175 + 2 > $__astroPHP_N) __oob($t175);
$__astroPHP_M[$t175] = chr($t176 & 255); $__astroPHP_M[$t175 + 1] = chr(($t176 >> 8) & 255);
$t177 = $l6 + 48; $t178 = 16; if ($t177 < 0 || $t177 + 8 > $__astroPHP_N) __oob($t177);
__st64($__astroPHP_M, $t177, $t178);
$t179 = $l6 + 168; $t180 = 17179869184; if ($t179 < 0 || $t179 + 8 > $__astroPHP_N) __oob($t179);
__st64($__astroPHP_M, $t179, $t180);
$t181 = $l6 + 176; $t182 = 0; if ($t181 < 0 || $t181 + 8 > $__astroPHP_N) __oob($t181);
__st64($__astroPHP_M, $t181, $t182);
$t183 = $l6 + 184; $t184 = 4; if ($t183 < 0 || $t183 + 8 > $__astroPHP_N) __oob($t183);
__st64($__astroPHP_M, $t183, $t184);
$t185 = $l6 + 192; $t186 = 17179869184; if ($t185 < 0 || $t185 + 8 > $__astroPHP_N) __oob($t185);
__st64($__astroPHP_M, $t185, $t186);
$t187 = $l6 + 200; $t188 = 0; if ($t187 < 0 || $t187 + 8 > $__astroPHP_N) __oob($t187);
__st64($__astroPHP_M, $t187, $t188);
$t189 = $l6 + 208; $t190 = 4; if ($t189 < 0 || $t189 + 8 > $__astroPHP_N) __oob($t189);
__st64($__astroPHP_M, $t189, $t190);
$t191 = $l6 + 216; $t192 = 1103806595072; if ($t191 < 0 || $t191 + 8 > $__astroPHP_N) __oob($t191);
__st64($__astroPHP_M, $t191, $t192);
$t193 = $l6 + 1488; if ($t193 < 0 || $t193 + 8 > $__astroPHP_N) __oob($t193);
$t194 = $l6 + 16; $t195 = unpack('P', $__astroPHP_M, $t193)[1]; if ($t194 < 0 || $t194 + 8 > $__astroPHP_N) __oob($t194);
__st64($__astroPHP_M, $t194, $t195);
$t196 = $l6 + 1496; if ($t196 < 0 || $t196 + 8 > $__astroPHP_N) __oob($t196);
$t197 = $l6 + 24; $t198 = unpack('P', $__astroPHP_M, $t196)[1]; if ($t197 < 0 || $t197 + 8 > $__astroPHP_N) __oob($t197);
__st64($__astroPHP_M, $t197, $t198);
$t199 = $l6 + 1504; if ($t199 < 0 || $t199 + 8 > $__astroPHP_N) __oob($t199);
$t200 = $l6 + 32; $t201 = unpack('P', $__astroPHP_M, $t199)[1]; if ($t200 < 0 || $t200 + 8 > $__astroPHP_N) __oob($t200);
__st64($__astroPHP_M, $t200, $t201);
$t202 = $l6 + 1512; if ($t202 < 0 || $t202 + 8 > $__astroPHP_N) __oob($t202);
$t203 = $l6 + 40; $t204 = unpack('P', $__astroPHP_M, $t202)[1]; if ($t203 < 0 || $t203 + 8 > $__astroPHP_N) __oob($t203);
__st64($__astroPHP_M, $t203, $t204);
$t205 = $l6 + 224; $t206 = 1; if ($t205 < 0 || $t205 + 1 > $__astroPHP_N) __oob($t205);
$__astroPHP_M[$t205] = chr($t206 & 255);
$l12 = ($l9 + (($l12) ? 1 : $l3)) & 0xFFFFFFFF;
$t207 = $l6 + 68; $t208 = $l12; if ($t207 < 0 || $t207 + 4 > $__astroPHP_N) __oob($t207);
$__astroPHP_M[$t207] = chr($t208 & 255); $__astroPHP_M[$t207 + 1] = chr(($t208 >> 8) & 255); $__astroPHP_M[$t207 + 2] = chr(($t208 >> 16) & 255); $__astroPHP_M[$t207 + 3] = chr(($t208 >> 24) & 255);
$l8 = ($l12 + 4294967264) & 0xFFFFFFFF;
$t209 = $l6 + 76; $t210 = (($l8 > $l12)) ? 0 : $l8; if ($t209 < 0 || $t209 + 4 > $__astroPHP_N) __oob($t209);
$__astroPHP_M[$t209] = chr($t210 & 255); $__astroPHP_M[$t209 + 1] = chr(($t210 >> 8) & 255); $__astroPHP_M[$t209 + 2] = chr(($t210 >> 16) & 255); $__astroPHP_M[$t209 + 3] = chr(($t210 >> 24) & 255);
$t211 = $l6 + 352; $t212 = 4; if ($t211 < 0 || $t211 + 8 > $__astroPHP_N) __oob($t211);
__st64($__astroPHP_M, $t211, $t212);
$t213 = $l6 + 344; $t214 = 0; if ($t213 < 0 || $t213 + 8 > $__astroPHP_N) __oob($t213);
__st64($__astroPHP_M, $t213, $t214);
$t215 = $l6 + 336; $t216 = 17179869184; if ($t215 < 0 || $t215 + 8 > $__astroPHP_N) __oob($t215);
__st64($__astroPHP_M, $t215, $t216);
$t217 = $l6 + 324; $t218 = $l3; if ($t217 < 0 || $t217 + 4 > $__astroPHP_N) __oob($t217);
$__astroPHP_M[$t217] = chr($t218 & 255); $__astroPHP_M[$t217 + 1] = chr(($t218 >> 8) & 255); $__astroPHP_M[$t217 + 2] = chr(($t218 >> 16) & 255); $__astroPHP_M[$t217 + 3] = chr(($t218 >> 24) & 255);
$t219 = $l6 + 320; $t220 = $l2; if ($t219 < 0 || $t219 + 4 > $__astroPHP_N) __oob($t219);
$__astroPHP_M[$t219] = chr($t220 & 255); $__astroPHP_M[$t219 + 1] = chr(($t220 >> 8) & 255); $__astroPHP_M[$t219 + 2] = chr(($t220 >> 16) & 255); $__astroPHP_M[$t219 + 3] = chr(($t220 >> 24) & 255);
$t221 = $l6 + 564; $t222 = 0; if ($t221 < 0 || $t221 + 4 > $__astroPHP_N) __oob($t221);
$__astroPHP_M[$t221] = chr($t222 & 255); $__astroPHP_M[$t221 + 1] = chr(($t222 >> 8) & 255); $__astroPHP_M[$t221 + 2] = chr(($t222 >> 16) & 255); $__astroPHP_M[$t221 + 3] = chr(($t222 >> 24) & 255);
$t223 = $l6 + 328; $t224 = 0; if ($t223 < 0 || $t223 + 4 > $__astroPHP_N) __oob($t223);
$__astroPHP_M[$t223] = chr($t224 & 255); $__astroPHP_M[$t223 + 1] = chr(($t224 >> 8) & 255); $__astroPHP_M[$t223 + 2] = chr(($t224 >> 16) & 255); $__astroPHP_M[$t223 + 3] = chr(($t224 >> 24) & 255);
$t225 = $l6 + 304; $t226 = 0; if ($t225 < 0 || $t225 + 8 > $__astroPHP_N) __oob($t225);
__st64($__astroPHP_M, $t225, $t226);
$t227 = $l6 + 312; $t228 = 0; if ($t227 < 0 || $t227 + 8 > $__astroPHP_N) __oob($t227);
__st64($__astroPHP_M, $t227, $t228);
$t229 = $l6 + 248; $t230 = 0; if ($t229 < 0 || $t229 + 4 > $__astroPHP_N) __oob($t229);
$__astroPHP_M[$t229] = chr($t230 & 255); $__astroPHP_M[$t229 + 1] = chr(($t230 >> 8) & 255); $__astroPHP_M[$t229 + 2] = chr(($t230 >> 16) & 255); $__astroPHP_M[$t229 + 3] = chr(($t230 >> 24) & 255);
$t231 = $l6 + 240; $t232 = 68719476736; if ($t231 < 0 || $t231 + 8 > $__astroPHP_N) __oob($t231);
__st64($__astroPHP_M, $t231, $t232);
$t233 = 0 + 1079160; if ($t233 < 0 || $t233 + 8 > $__astroPHP_N) __oob($t233);
$l29 = unpack('P', $__astroPHP_M, $t233)[1];
$t234 = $l6 + 252; $t235 = $l29; if ($t234 < 0 || $t234 + 8 > $__astroPHP_N) __oob($t234);
__st64($__astroPHP_M, $t234, $t235);
$t236 = 0 + 1079168; if ($t236 < 0 || $t236 + 8 > $__astroPHP_N) __oob($t236);
$l30 = unpack('P', $__astroPHP_M, $t236)[1];
$t237 = $l6 + 260; $t238 = $l30; if ($t237 < 0 || $t237 + 8 > $__astroPHP_N) __oob($t237);
__st64($__astroPHP_M, $t237, $t238);
$t239 = $l6 + 268; $t240 = $l29; if ($t239 < 0 || $t239 + 8 > $__astroPHP_N) __oob($t239);
__st64($__astroPHP_M, $t239, $t240);
$t241 = $l6 + 276; $t242 = $l30; if ($t241 < 0 || $t241 + 8 > $__astroPHP_N) __oob($t241);
__st64($__astroPHP_M, $t241, $t242);
$t243 = $l6 + 300; $t244 = 0; if ($t243 < 0 || $t243 + 1 > $__astroPHP_N) __oob($t243);
$__astroPHP_M[$t243] = chr($t244 & 255);
$t245 = $l6 + 569; $t246 = $l7; if ($t245 < 0 || $t245 + 1 > $__astroPHP_N) __oob($t245);
$__astroPHP_M[$t245] = chr($t246 & 255);
$t247 = $l6 + 560; $t248 = $l1; if ($t247 < 0 || $t247 + 4 > $__astroPHP_N) __oob($t247);
$__astroPHP_M[$t247] = chr($t248 & 255); $__astroPHP_M[$t247 + 1] = chr(($t248 >> 8) & 255); $__astroPHP_M[$t247 + 2] = chr(($t248 >> 16) & 255); $__astroPHP_M[$t247 + 3] = chr(($t248 >> 24) & 255);
$t249 = $l6 + 292; $t250 = $l30; if ($t249 < 0 || $t249 + 8 > $__astroPHP_N) __oob($t249);
__st64($__astroPHP_M, $t249, $t250);
$t251 = $l6 + 284; $t252 = $l29; if ($t251 < 0 || $t251 + 8 > $__astroPHP_N) __oob($t251);
__st64($__astroPHP_M, $t251, $t252);
__copy($__astroPHP_M, ($l6 + 376) & 0xFFFFFFFF, ($l6 + 608) & 0xFFFFFFFF, 180);
$t253 = $l6 + 368; $t254 = 0; if ($t253 < 0 || $t253 + 4 > $__astroPHP_N) __oob($t253);
$__astroPHP_M[$t253] = chr($t254 & 255); $__astroPHP_M[$t253 + 1] = chr(($t254 >> 8) & 255); $__astroPHP_M[$t253 + 2] = chr(($t254 >> 16) & 255); $__astroPHP_M[$t253 + 3] = chr(($t254 >> 24) & 255);
$t255 = $l6 + 360; $t256 = 17179869184; if ($t255 < 0 || $t255 + 8 > $__astroPHP_N) __oob($t255);
__st64($__astroPHP_M, $t255, $t256);
$t257 = $l6 + 568; $t258 = (int)((($l4 & 255) !== 0)); if ($t257 < 0 || $t257 + 1 > $__astroPHP_N) __oob($t257);
$__astroPHP_M[$t257] = chr($t258 & 255);
do {
$t259 = ($l18 === 0);
if ($t259) { break 1; }
$t260 = $l6 + 72; $t261 = ($l9 + $l10) & 0xFFFFFFFF; if ($t260 < 0 || $t260 + 4 > $__astroPHP_N) __oob($t260);
$__astroPHP_M[$t260] = chr($t261 & 255); $__astroPHP_M[$t260 + 1] = chr(($t261 >> 8) & 255); $__astroPHP_M[$t260 + 2] = chr(($t261 >> 16) & 255); $__astroPHP_M[$t260 + 3] = chr(($t261 >> 24) & 255);
} while (false);
$t262 = $l6 + 72; if ($t262 < 0 || $t262 + 4 > $__astroPHP_N) __oob($t262);
$t263 = $l6 + 64; if ($t263 < 0 || $t263 + 4 > $__astroPHP_N) __oob($t263);
$t264 = $l6 + 80; $t265 = ((unpack('V', $__astroPHP_M, $t262)[1]) - (unpack('V', $__astroPHP_M, $t263)[1])) & 0xFFFFFFFF; if ($t264 < 0 || $t264 + 4 > $__astroPHP_N) __oob($t264);
$__astroPHP_M[$t264] = chr($t265 & 255); $__astroPHP_M[$t264 + 1] = chr(($t265 >> 8) & 255); $__astroPHP_M[$t264 + 2] = chr(($t265 >> 16) & 255); $__astroPHP_M[$t264 + 3] = chr(($t265 >> 24) & 255);
$t266 = C461::f461(($l6 + 16) & 0xFFFFFFFF);
$l10 = $t266;
$t267 = $l6 + 224; $t268 = $l10; if ($t267 < 0 || $t267 + 1 > $__astroPHP_N) __oob($t267);
$__astroPHP_M[$t267] = chr($t268 & 255);
$t269 = $l6 + 88; if ($t269 < 0 || $t269 + 8 > $__astroPHP_N) __oob($t269);
$l29 = ((unpack('P', $__astroPHP_M, $t269)[1]) & -256) | ($l10 & 255);
$t270 = $l6 + 88; $t271 = $l29; if ($t270 < 0 || $t270 + 8 > $__astroPHP_N) __oob($t270);
__st64($__astroPHP_M, $t270, $t271);
$t272 = $l6 + 72; if ($t272 < 0 || $t272 + 4 > $__astroPHP_N) __oob($t272);
$t273 = $l6 + 64; if ($t273 < 0 || $t273 + 4 > $__astroPHP_N) __oob($t273);
$t274 = $l6 + 80; if ($t274 < 0 || $t274 + 8 > $__astroPHP_N) __oob($t274);
$l31 = unpack('P', $__astroPHP_M, $t274)[1];
$l30 = (((((unpack('V', $__astroPHP_M, $t272)[1]) - (unpack('V', $__astroPHP_M, $t273)[1])) & 0xFFFFFFFF)) << (32 & 63)) | ($l31 & 4294967295);
$t275 = $l6 + 80; $t276 = $l30; if ($t275 < 0 || $t275 + 8 > $__astroPHP_N) __oob($t275);
__st64($__astroPHP_M, $t275, $t276);
do {
$t277 = $l6 + 216; if ($t277 < 0 || $t277 + 4 > $__astroPHP_N) __oob($t277);
$l9 = unpack('V', $__astroPHP_M, $t277)[1];
$t278 = $l6 + 200; if ($t278 < 0 || $t278 + 4 > $__astroPHP_N) __oob($t278);
$l11 = unpack('V', $__astroPHP_M, $t278)[1];
$t279 = ($l9 >= $l11);
if ($t279) { break 1; }
$l8 = ($l31 & 0xFFFFFFFF);
$l9 = ($l9 << (4 & 31)) & 0xFFFFFFFF;
$l12 = ((($l11 << (4 & 31)) & 0xFFFFFFFF) - $l9) & 0xFFFFFFFF;
$t280 = $l6 + 196; if ($t280 < 0 || $t280 + 4 > $__astroPHP_N) __oob($t280);
$l9 = ((($l9 + (unpack('V', $__astroPHP_M, $t280)[1])) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l9 = $l9;
$t281 = $l9; $t282 = $l8; if ($t281 < 0 || $t281 + 4 > $__astroPHP_N) __oob($t281);
$__astroPHP_M[$t281] = chr($t282 & 255); $__astroPHP_M[$t281 + 1] = chr(($t282 >> 8) & 255); $__astroPHP_M[$t281 + 2] = chr(($t282 >> 16) & 255); $__astroPHP_M[$t281 + 3] = chr(($t282 >> 24) & 255);
$t283 = (($l9 + 5) & 0xFFFFFFFF); $t284 = 0; if ($t283 < 0 || $t283 + 1 > $__astroPHP_N) __oob($t283);
$__astroPHP_M[$t283] = chr($t284 & 255);
$l7 = ($l12 + 4294967280) & 0xFFFFFFFF;
$l12 = $l7;
$l9 = ($l9 + 16) & 0xFFFFFFFF;
$t285 = $l7;
if ($t285) { continue 1; }
break;
}
$t286 = $l6 + 216; $t287 = $l11; if ($t286 < 0 || $t286 + 4 > $__astroPHP_N) __oob($t286);
$__astroPHP_M[$t286] = chr($t287 & 255); $__astroPHP_M[$t286 + 1] = chr(($t287 >> 8) & 255); $__astroPHP_M[$t286 + 2] = chr(($t287 >> 16) & 255); $__astroPHP_M[$t286 + 3] = chr(($t287 >> 24) & 255);
} while (false);
$t288 = $l6 + 304; $t289 = $l30; if ($t288 < 0 || $t288 + 8 > $__astroPHP_N) __oob($t288);
__st64($__astroPHP_M, $t288, $t289);
$t290 = $l6 + 88; $t291 = 0; if ($t290 < 0 || $t290 + 8 > $__astroPHP_N) __oob($t290);
__st64($__astroPHP_M, $t290, $t291);
$t292 = $l6 + 80; $t293 = 0; if ($t292 < 0 || $t292 + 8 > $__astroPHP_N) __oob($t292);
__st64($__astroPHP_M, $t292, $t293);
$t294 = $l6 + 220; $t295 = 0; if ($t294 < 0 || $t294 + 2 > $__astroPHP_N) __oob($t294);
$__astroPHP_M[$t294] = chr($t295 & 255); $__astroPHP_M[$t294 + 1] = chr(($t295 >> 8) & 255);
$t296 = $l6 + 312; $t297 = $l29; if ($t296 < 0 || $t296 + 8 > $__astroPHP_N) __oob($t296);
__st64($__astroPHP_M, $t296, $t297);
$t298 = $l6 + 560; if ($t298 < 0 || $t298 + 4 > $__astroPHP_N) __oob($t298);
$t299 = $l6 + 620; $t300 = unpack('V', $__astroPHP_M, $t298)[1]; if ($t299 < 0 || $t299 + 4 > $__astroPHP_N) __oob($t299);
$__astroPHP_M[$t299] = chr($t300 & 255); $__astroPHP_M[$t299 + 1] = chr(($t300 >> 8) & 255); $__astroPHP_M[$t299 + 2] = chr(($t300 >> 16) & 255); $__astroPHP_M[$t299 + 3] = chr(($t300 >> 24) & 255);
$t301 = $l6 + 616; $t302 = 0; if ($t301 < 0 || $t301 + 4 > $__astroPHP_N) __oob($t301);
$__astroPHP_M[$t301] = chr($t302 & 255); $__astroPHP_M[$t301 + 1] = chr(($t302 >> 8) & 255); $__astroPHP_M[$t301 + 2] = chr(($t302 >> 16) & 255); $__astroPHP_M[$t301 + 3] = chr(($t302 >> 24) & 255);
$t303 = $l6 + 608; $t304 = 4; if ($t303 < 0 || $t303 + 8 > $__astroPHP_N) __oob($t303);
__st64($__astroPHP_M, $t303, $t304);
do {
do {
$t305 = (($l10 & 255) === 0);
if ($t305) { break 1; }
$t306 = $l6 + 328; if ($t306 < 0 || $t306 + 4 > $__astroPHP_N) __oob($t306);
$t307 = unpack('V', $__astroPHP_M, $t306)[1];
if ($t307) { break 1; }
while (true) {
\AstroPHP\Internal\Budget::tick();
C450::f450(($l6 + 8) & 0xFFFFFFFF, ($l6 + 16) & 0xFFFFFFFF);
$t308 = $l6 + 8; if ($t308 < 0 || $t308 + 1 > $__astroPHP_N) __oob($t308);
$l9 = ord($__astroPHP_M[$t308]);
$t309 = ($l9 === 255);
if ($t309) { break 2; }
$t310 = $l6 + 12; if ($t310 < 0 || $t310 + 4 > $__astroPHP_N) __oob($t310);
$l12 = unpack('V', $__astroPHP_M, $t310)[1];
do {
$t311 = $l6 + 612; if ($t311 < 0 || $t311 + 4 > $__astroPHP_N) __oob($t311);
$t312 = $l6 + 616; if ($t312 < 0 || $t312 + 4 > $__astroPHP_N) __oob($t312);
$l7 = unpack('V', $__astroPHP_M, $t312)[1];
$t313 = ((unpack('V', $__astroPHP_M, $t311)[1]) !== $l7);
if ($t313) { break 1; }
$t314 = C153::f153(($l6 + 608) & 0xFFFFFFFF, $l7, 1);
$l7 = $t314 & 255;
$t315 = ($l7 !== 2);
if ($t315) { break 4; }
} while (false);
$t316 = $l6 + 608; if ($t316 < 0 || $t316 + 4 > $__astroPHP_N) __oob($t316);
$t317 = $l6 + 612; if ($t317 < 0 || $t317 + 4 > $__astroPHP_N) __oob($t317);
$l7 = unpack('V', $__astroPHP_M, $t317)[1];
$l8 = ((unpack('V', $__astroPHP_M, $t316)[1]) + (($l7 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t318 = $l8 + 4; $t319 = $l12; if ($t318 < 0 || $t318 + 4 > $__astroPHP_N) __oob($t318);
$__astroPHP_M[$t318] = chr($t319 & 255); $__astroPHP_M[$t318 + 1] = chr(($t319 >> 8) & 255); $__astroPHP_M[$t318 + 2] = chr(($t319 >> 16) & 255); $__astroPHP_M[$t318 + 3] = chr(($t319 >> 24) & 255);
$t320 = $l8; $t321 = $l9; if ($t320 < 0 || $t320 + 1 > $__astroPHP_N) __oob($t320);
$__astroPHP_M[$t320] = chr($t321 & 255);
$t322 = $l6 + 612; $t323 = ($l7 + 1) & 0xFFFFFFFF; if ($t322 < 0 || $t322 + 4 > $__astroPHP_N) __oob($t322);
$__astroPHP_M[$t322] = chr($t323 & 255); $__astroPHP_M[$t322 + 1] = chr(($t323 >> 8) & 255); $__astroPHP_M[$t322 + 2] = chr(($t323 >> 16) & 255); $__astroPHP_M[$t322 + 3] = chr(($t323 >> 24) & 255);
$t324 = $l6 + 312; if ($t324 < 0 || $t324 + 1 > $__astroPHP_N) __oob($t324);
$t325 = ((ord($__astroPHP_M[$t324])) === 0);
if ($t325) { break 2; }
$t326 = $l6 + 328; if ($t326 < 0 || $t326 + 4 > $__astroPHP_N) __oob($t326);
$t327 = ((unpack('V', $__astroPHP_M, $t326)[1]) === 0);
if ($t327) { continue 1; }
break;
}
} while (false);
$l21 = ($l6 + 336) & 0xFFFFFFFF;
$t328 = $l6 + 328; if ($t328 < 0 || $t328 + 4 > $__astroPHP_N) __oob($t328);
$l9 = unpack('V', $__astroPHP_M, $t328)[1];
$t329 = $l6 + 328; $t330 = 0; if ($t329 < 0 || $t329 + 4 > $__astroPHP_N) __oob($t329);
$__astroPHP_M[$t329] = chr($t330 & 255); $__astroPHP_M[$t329 + 1] = chr(($t330 >> 8) & 255); $__astroPHP_M[$t329 + 2] = chr(($t330 >> 16) & 255); $__astroPHP_M[$t329 + 3] = chr(($t330 >> 24) & 255);
$t331 = $l6 + 616; if ($t331 < 0 || $t331 + 8 > $__astroPHP_N) __oob($t331);
$l32 = unpack('P', $__astroPHP_M, $t331)[1];
$t332 = $l6 + 612; if ($t332 < 0 || $t332 + 4 > $__astroPHP_N) __oob($t332);
$l11 = unpack('V', $__astroPHP_M, $t332)[1];
$t333 = $l6 + 608; if ($t333 < 0 || $t333 + 4 > $__astroPHP_N) __oob($t333);
$l19 = unpack('V', $__astroPHP_M, $t333)[1];
$l12 = 0;
do {
$t334 = ($l9 === 0);
if ($t334) { break 1; }
$t335 = $l6 + 332; if ($t335 < 0 || $t335 + 4 > $__astroPHP_N) __oob($t335);
C893::f893($l21, unpack('V', $__astroPHP_M, $t335)[1]);
do {
$t336 = $l6 + 344; if ($t336 < 0 || $t336 + 4 > $__astroPHP_N) __oob($t336);
$l12 = unpack('V', $__astroPHP_M, $t336)[1];
$t337 = $l6 + 336; if ($t337 < 0 || $t337 + 4 > $__astroPHP_N) __oob($t337);
$t338 = ($l12 !== (unpack('V', $__astroPHP_M, $t337)[1]));
if ($t338) { break 1; }
C201::f201($l21);
} while (false);
$t339 = $l6 + 340; if ($t339 < 0 || $t339 + 4 > $__astroPHP_N) __oob($t339);
$t340 = (((unpack('V', $__astroPHP_M, $t339)[1]) + (($l12 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); $t341 = $l9; if ($t340 < 0 || $t340 + 4 > $__astroPHP_N) __oob($t340);
$__astroPHP_M[$t340] = chr($t341 & 255); $__astroPHP_M[$t340 + 1] = chr(($t341 >> 8) & 255); $__astroPHP_M[$t340 + 2] = chr(($t341 >> 16) & 255); $__astroPHP_M[$t340 + 3] = chr(($t341 >> 24) & 255);
$t342 = $l6 + 344; $t343 = ($l12 + 1) & 0xFFFFFFFF; if ($t342 < 0 || $t342 + 4 > $__astroPHP_N) __oob($t342);
$__astroPHP_M[$t342] = chr($t343 & 255); $__astroPHP_M[$t342 + 1] = chr(($t343 >> 8) & 255); $__astroPHP_M[$t342 + 2] = chr(($t343 >> 16) & 255); $__astroPHP_M[$t342 + 3] = chr(($t343 >> 24) & 255);
$l12 = 1;
} while (false);
$l22 = $l12;
$l23 = ($l6 + 1332) & 0xFFFFFFFF;
$l17 = ($l6 + 360) & 0xFFFFFFFF;
$l16 = ($l6 + 240) & 0xFFFFFFFF;
$l24 = ($l6 + 328) & 0xFFFFFFFF;
$l25 = ($l6 + 348) & 0xFFFFFFFF;
$l26 = ($l6 + 204) & 0xFFFFFFFF;
$l14 = ($l6 + 192) & 0xFFFFFFFF;
$l27 = ($l6 + 180) & 0xFFFFFFFF;
$t344 = $l6 + 268; if ($t344 < 0 || $t344 + 4 > $__astroPHP_N) __oob($t344);
$l9 = unpack('V', $__astroPHP_M, $t344)[1];
$t345 = $l9; if ($t345 < 0 || $t345 + 8 > $__astroPHP_N) __oob($t345);
$l29 = ((unpack('P', $__astroPHP_M, $t345)[1]) ^ -1) & -9187201950435737472;
$l12 = ($l9 + 8) & 0xFFFFFFFF;
$l9 = $l9;
$t346 = $l6 + 280; if ($t346 < 0 || $t346 + 4 > $__astroPHP_N) __oob($t346);
$l10 = unpack('V', $__astroPHP_M, $t346)[1];
while (true) {
\AstroPHP\Internal\Budget::tick();
$l7 = $l9;
$l8 = $l12;
$l29 = $l29;
do {
do {
$l28 = $l10;
$t347 = $l28;
if ($t347) { break 1; }
$l29 = $l29;
$l9 = $l8;
$l12 = $l7;
$l7 = 0;
$l8 = 0;
break 2;
} while (false);
$l9 = $l7;
$l12 = $l8;
$l10 = $l8;
$l7 = $l7;
$l30 = $l29;
do {
$t348 = ($l29 !== 0);
if ($t348) { break 1; }
while (true) {
\AstroPHP\Internal\Budget::tick();
$l8 = ($l9 + 4294967008) & 0xFFFFFFFF;
$l9 = $l8;
$l7 = $l12;
$l10 = ($l7 + 8) & 0xFFFFFFFF;
$l12 = $l10;
$t349 = $l7; if ($t349 < 0 || $t349 + 8 > $__astroPHP_N) __oob($t349);
$l29 = (unpack('P', $__astroPHP_M, $t349)[1]) & -9187201950435737472;
$t350 = ($l29 === -9187201950435737472);
if ($t350) { continue 1; }
break;
}
$l10 = $l10;
$l7 = $l8;
$l30 = $l29 ^ -9187201950435737472;
} while (false);
$l30 = $l30;
$l29 = (__add64($l30, -1)) & $l30;
$l9 = $l10;
$l8 = $l7;
$l12 = $l8;
$l7 = ($l28 + 4294967295) & 0xFFFFFFFF;
$l8 = ((($l8 + (__mul32(((0 - ((((__ctz64($l30)) & 0xFFFFFFFF)) >> (3 & 31))) & 0xFFFFFFFF), 36))) & 0xFFFFFFFF) + 4294967264) & 0xFFFFFFFF;
} while (false);
$l7 = $l7;
$l10 = $l12;
$l12 = $l9;
$l29 = $l29;
do {
$l9 = $l8;
$t351 = ($l9 === 0);
if ($t351) { break 1; }
$t352 = $l9; if ($t352 < 0 || $t352 + 4 > $__astroPHP_N) __oob($t352);
$t353 = $l9 + 4; if ($t353 < 0 || $t353 + 4 > $__astroPHP_N) __oob($t353);
$t354 = C861::f861(unpack('V', $__astroPHP_M, $t352)[1], unpack('V', $__astroPHP_M, $t353)[1]);
$l8 = $t354;
do {
$t355 = $l6 + 344; if ($t355 < 0 || $t355 + 4 > $__astroPHP_N) __oob($t355);
$l9 = unpack('V', $__astroPHP_M, $t355)[1];
$t356 = $l6 + 336; if ($t356 < 0 || $t356 + 4 > $__astroPHP_N) __oob($t356);
$t357 = ($l9 !== (unpack('V', $__astroPHP_M, $t356)[1]));
if ($t357) { break 1; }
C201::f201($l21);
} while (false);
$t358 = $l6 + 340; if ($t358 < 0 || $t358 + 4 > $__astroPHP_N) __oob($t358);
$t359 = (((unpack('V', $__astroPHP_M, $t358)[1]) + (($l9 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); $t360 = $l8; if ($t359 < 0 || $t359 + 4 > $__astroPHP_N) __oob($t359);
$__astroPHP_M[$t359] = chr($t360 & 255); $__astroPHP_M[$t359 + 1] = chr(($t360 >> 8) & 255); $__astroPHP_M[$t359 + 2] = chr(($t360 >> 16) & 255); $__astroPHP_M[$t359 + 3] = chr(($t360 >> 24) & 255);
$t361 = $l6 + 344; $t362 = ($l9 + 1) & 0xFFFFFFFF; if ($t361 < 0 || $t361 + 4 > $__astroPHP_N) __oob($t361);
$__astroPHP_M[$t361] = chr($t362 & 255); $__astroPHP_M[$t361 + 1] = chr(($t362 >> 8) & 255); $__astroPHP_M[$t361 + 2] = chr(($t362 >> 16) & 255); $__astroPHP_M[$t361 + 3] = chr(($t362 >> 24) & 255);
$l29 = $l29;
$l12 = $l12;
$l9 = $l10;
$l10 = $l7;
continue 2;
} while (false);
break;
}
$t363 = $l6 + 344; if ($t363 < 0 || $t363 + 4 > $__astroPHP_N) __oob($t363);
$t364 = $l6 + 176; if ($t364 < 0 || $t364 + 4 > $__astroPHP_N) __oob($t364);
C114::f114(($l6 + 608) & 0xFFFFFFFF, ((unpack('V', $__astroPHP_M, $t363)[1]) + (unpack('V', $__astroPHP_M, $t364)[1])) & 0xFFFFFFFF, 0, 4, 4);
$t365 = $l6 + 612; if ($t365 < 0 || $t365 + 4 > $__astroPHP_N) __oob($t365);
$l12 = unpack('V', $__astroPHP_M, $t365)[1];
do {
do {
$t366 = $l6 + 608; if ($t366 < 0 || $t366 + 4 > $__astroPHP_N) __oob($t366);
$t367 = ((unpack('V', $__astroPHP_M, $t366)[1]) === 1);
if ($t367) { break 1; }
$t368 = $l6 + 1496; $t369 = 0; if ($t368 < 0 || $t368 + 4 > $__astroPHP_N) __oob($t368);
$__astroPHP_M[$t368] = chr($t369 & 255); $__astroPHP_M[$t368 + 1] = chr(($t369 >> 8) & 255); $__astroPHP_M[$t368 + 2] = chr(($t369 >> 16) & 255); $__astroPHP_M[$t368 + 3] = chr(($t369 >> 24) & 255);
$t370 = $l6 + 616; if ($t370 < 0 || $t370 + 4 > $__astroPHP_N) __oob($t370);
$t371 = $l6 + 1492; $t372 = unpack('V', $__astroPHP_M, $t370)[1]; if ($t371 < 0 || $t371 + 4 > $__astroPHP_N) __oob($t371);
$__astroPHP_M[$t371] = chr($t372 & 255); $__astroPHP_M[$t371 + 1] = chr(($t372 >> 8) & 255); $__astroPHP_M[$t371 + 2] = chr(($t372 >> 16) & 255); $__astroPHP_M[$t371 + 3] = chr(($t372 >> 24) & 255);
$t373 = $l6 + 176; if ($t373 < 0 || $t373 + 4 > $__astroPHP_N) __oob($t373);
$l9 = unpack('V', $__astroPHP_M, $t373)[1];
$t374 = $l6 + 1488; $t375 = $l12; if ($t374 < 0 || $t374 + 4 > $__astroPHP_N) __oob($t374);
$__astroPHP_M[$t374] = chr($t375 & 255); $__astroPHP_M[$t374 + 1] = chr(($t375 >> 8) & 255); $__astroPHP_M[$t374 + 2] = chr(($t375 >> 16) & 255); $__astroPHP_M[$t374 + 3] = chr(($t375 >> 24) & 255);
$t376 = $l6 + 172; if ($t376 < 0 || $t376 + 4 > $__astroPHP_N) __oob($t376);
$l7 = unpack('V', $__astroPHP_M, $t376)[1];
$t377 = $l6 + 168; if ($t377 < 0 || $t377 + 4 > $__astroPHP_N) __oob($t377);
$l8 = unpack('V', $__astroPHP_M, $t377)[1];
do {
$t378 = ($l9 <= $l12);
if ($t378) { break 1; }
C1776::f1776(($l6 + 1488) & 0xFFFFFFFF, 0, $l9, 4, 4);
} while (false);
do {
$t379 = ($l9 === 0);
if ($t379) { break 1; }
$l12 = ($l9 << (2 & 31)) & 0xFFFFFFFF;
$t380 = ($l12 === 0);
if ($t380) { break 1; }
$t381 = $l6 + 1492; if ($t381 < 0 || $t381 + 4 > $__astroPHP_N) __oob($t381);
$t382 = $l6 + 1496; if ($t382 < 0 || $t382 + 4 > $__astroPHP_N) __oob($t382);
__copy($__astroPHP_M, ((unpack('V', $__astroPHP_M, $t381)[1]) + (((unpack('V', $__astroPHP_M, $t382)[1]) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF, $l7, $l12);
} while (false);
$t383 = $l6 + 1496; if ($t383 < 0 || $t383 + 4 > $__astroPHP_N) __oob($t383);
$t384 = $l6 + 1496; $t385 = ((unpack('V', $__astroPHP_M, $t383)[1]) + $l9) & 0xFFFFFFFF; if ($t384 < 0 || $t384 + 4 > $__astroPHP_N) __oob($t384);
$__astroPHP_M[$t384] = chr($t385 & 255); $__astroPHP_M[$t384 + 1] = chr(($t385 >> 8) & 255); $__astroPHP_M[$t384 + 2] = chr(($t385 >> 16) & 255); $__astroPHP_M[$t384 + 3] = chr(($t385 >> 24) & 255);
$t386 = $l6 + 612; $t387 = $l7; if ($t386 < 0 || $t386 + 4 > $__astroPHP_N) __oob($t386);
$__astroPHP_M[$t386] = chr($t387 & 255); $__astroPHP_M[$t386 + 1] = chr(($t387 >> 8) & 255); $__astroPHP_M[$t386 + 2] = chr(($t387 >> 16) & 255); $__astroPHP_M[$t386 + 3] = chr(($t387 >> 24) & 255);
$t388 = $l6 + 608; $t389 = $l8; if ($t388 < 0 || $t388 + 4 > $__astroPHP_N) __oob($t388);
$__astroPHP_M[$t388] = chr($t389 & 255); $__astroPHP_M[$t388 + 1] = chr(($t389 >> 8) & 255); $__astroPHP_M[$t388 + 2] = chr(($t389 >> 16) & 255); $__astroPHP_M[$t388 + 3] = chr(($t389 >> 24) & 255);
C112::f112(($l6 + 608) & 0xFFFFFFFF, 4, 4);
$t390 = $l6 + 340; if ($t390 < 0 || $t390 + 4 > $__astroPHP_N) __oob($t390);
$l12 = unpack('V', $__astroPHP_M, $t390)[1];
$t391 = $l6 + 336; if ($t391 < 0 || $t391 + 4 > $__astroPHP_N) __oob($t391);
$l7 = unpack('V', $__astroPHP_M, $t391)[1];
do {
$t392 = $l6 + 344; if ($t392 < 0 || $t392 + 4 > $__astroPHP_N) __oob($t392);
$l9 = unpack('V', $__astroPHP_M, $t392)[1];
$t393 = $l6 + 1488; if ($t393 < 0 || $t393 + 4 > $__astroPHP_N) __oob($t393);
$t394 = $l6 + 1496; if ($t394 < 0 || $t394 + 4 > $__astroPHP_N) __oob($t394);
$l8 = unpack('V', $__astroPHP_M, $t394)[1];
$t395 = ($l9 <= (((unpack('V', $__astroPHP_M, $t393)[1]) - $l8) & 0xFFFFFFFF));
if ($t395) { break 1; }
C1776::f1776(($l6 + 1488) & 0xFFFFFFFF, $l8, $l9, 4, 4);
} while (false);
do {
$t396 = ($l9 === 0);
if ($t396) { break 1; }
$l8 = ($l9 << (2 & 31)) & 0xFFFFFFFF;
$t397 = ($l8 === 0);
if ($t397) { break 1; }
$t398 = $l6 + 1492; if ($t398 < 0 || $t398 + 4 > $__astroPHP_N) __oob($t398);
$t399 = $l6 + 1496; if ($t399 < 0 || $t399 + 4 > $__astroPHP_N) __oob($t399);
__copy($__astroPHP_M, ((unpack('V', $__astroPHP_M, $t398)[1]) + (((unpack('V', $__astroPHP_M, $t399)[1]) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF, $l12, $l8);
} while (false);
$t400 = $l6 + 1496; if ($t400 < 0 || $t400 + 4 > $__astroPHP_N) __oob($t400);
$t401 = $l6 + 1496; $t402 = ((unpack('V', $__astroPHP_M, $t400)[1]) + $l9) & 0xFFFFFFFF; if ($t401 < 0 || $t401 + 4 > $__astroPHP_N) __oob($t401);
$__astroPHP_M[$t401] = chr($t402 & 255); $__astroPHP_M[$t401 + 1] = chr(($t402 >> 8) & 255); $__astroPHP_M[$t401 + 2] = chr(($t402 >> 16) & 255); $__astroPHP_M[$t401 + 3] = chr(($t402 >> 24) & 255);
$t403 = $l6 + 612; $t404 = $l12; if ($t403 < 0 || $t403 + 4 > $__astroPHP_N) __oob($t403);
$__astroPHP_M[$t403] = chr($t404 & 255); $__astroPHP_M[$t403 + 1] = chr(($t404 >> 8) & 255); $__astroPHP_M[$t403 + 2] = chr(($t404 >> 16) & 255); $__astroPHP_M[$t403 + 3] = chr(($t404 >> 24) & 255);
$t405 = $l6 + 608; $t406 = $l7; if ($t405 < 0 || $t405 + 4 > $__astroPHP_N) __oob($t405);
$__astroPHP_M[$t405] = chr($t406 & 255); $__astroPHP_M[$t405 + 1] = chr(($t406 >> 8) & 255); $__astroPHP_M[$t405 + 2] = chr(($t406 >> 16) & 255); $__astroPHP_M[$t405 + 3] = chr(($t406 >> 24) & 255);
C112::f112(($l6 + 608) & 0xFFFFFFFF, 4, 4);
$t407 = $l14; if ($t407 < 0 || $t407 + 8 > $__astroPHP_N) __oob($t407);
$t408 = $l6 + 611; $t409 = unpack('P', $__astroPHP_M, $t407)[1]; if ($t408 < 0 || $t408 + 8 > $__astroPHP_N) __oob($t408);
__st64($__astroPHP_M, $t408, $t409);
$t410 = $l14 + 8; if ($t410 < 0 || $t410 + 4 > $__astroPHP_N) __oob($t410);
$t411 = $l6 + 619; $t412 = unpack('V', $__astroPHP_M, $t410)[1]; if ($t411 < 0 || $t411 + 4 > $__astroPHP_N) __oob($t411);
$__astroPHP_M[$t411] = chr($t412 & 255); $__astroPHP_M[$t411 + 1] = chr(($t412 >> 8) & 255); $__astroPHP_M[$t411 + 2] = chr(($t412 >> 16) & 255); $__astroPHP_M[$t411 + 3] = chr(($t412 >> 24) & 255);
$t413 = $l6 + 1488; if ($t413 < 0 || $t413 + 8 > $__astroPHP_N) __oob($t413);
$l29 = unpack('P', $__astroPHP_M, $t413)[1];
$t414 = $l6 + 1496; if ($t414 < 0 || $t414 + 4 > $__astroPHP_N) __oob($t414);
$l8 = unpack('V', $__astroPHP_M, $t414)[1];
do {
$t415 = $l6 + 188; if ($t415 < 0 || $t415 + 4 > $__astroPHP_N) __oob($t415);
$l12 = unpack('V', $__astroPHP_M, $t415)[1];
$t416 = ($l12 === 0);
if ($t416) { break 1; }
$t417 = $l6 + 184; if ($t417 < 0 || $t417 + 4 > $__astroPHP_N) __oob($t417);
$l9 = unpack('V', $__astroPHP_M, $t417)[1];
$l12 = $l12;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l9 = $l9;
C208::f208($l9);
$l9 = ($l9 + 4) & 0xFFFFFFFF;
$l7 = ($l12 + 4294967295) & 0xFFFFFFFF;
$l12 = $l7;
$t418 = $l7;
if ($t418) { continue 1; }
break;
}
} while (false);
C112::f112($l27, 4, 4);
C1728::f1728($l26);
do {
$t419 = $l6 + 20; if ($t419 < 0 || $t419 + 4 > $__astroPHP_N) __oob($t419);
$l9 = unpack('V', $__astroPHP_M, $t419)[1];
$t420 = ($l9 === 0);
if ($t420) { break 1; }
$l12 = (__mul32($l9, 12)) & 4294967288;
$l9 = ((($l12 + $l9) & 0xFFFFFFFF) + 25) & 0xFFFFFFFF;
$t421 = ($l9 === 0);
if ($t421) { break 1; }
$t422 = $l6 + 16; if ($t422 < 0 || $t422 + 4 > $__astroPHP_N) __oob($t422);
C84::f84(((((unpack('V', $__astroPHP_M, $t422)[1]) - $l12) & 0xFFFFFFFF) + 4294967280) & 0xFFFFFFFF, $l9, 8);
} while (false);
do {
$t423 = $l6 + 36; if ($t423 < 0 || $t423 + 4 > $__astroPHP_N) __oob($t423);
$l9 = unpack('V', $__astroPHP_M, $t423)[1];
$t424 = ($l9 === 0);
if ($t424) { break 1; }
$l12 = (__mul32($l9, 12)) & 4294967288;
$l9 = ((($l12 + $l9) & 0xFFFFFFFF) + 25) & 0xFFFFFFFF;
$t425 = ($l9 === 0);
if ($t425) { break 1; }
$t426 = $l6 + 32; if ($t426 < 0 || $t426 + 4 > $__astroPHP_N) __oob($t426);
C84::f84(((((unpack('V', $__astroPHP_M, $t426)[1]) - $l12) & 0xFFFFFFFF) + 4294967280) & 0xFFFFFFFF, $l9, 8);
} while (false);
do {
$t427 = $l6 + 152; if ($t427 < 0 || $t427 + 4 > $__astroPHP_N) __oob($t427);
$l9 = unpack('V', $__astroPHP_M, $t427)[1];
$t428 = ($l9 === 2);
if ($t428) { break 1; }
$t429 = ($l9 === 0);
if ($t429) { break 1; }
$t430 = $l6 + 160; if ($t430 < 0 || $t430 + 4 > $__astroPHP_N) __oob($t430);
$l9 = unpack('V', $__astroPHP_M, $t430)[1];
$t431 = ($l9 === 0);
if ($t431) { break 1; }
$t432 = $l6 + 156; if ($t432 < 0 || $t432 + 4 > $__astroPHP_N) __oob($t432);
C84::f84(unpack('V', $__astroPHP_M, $t432)[1], $l9, 1);
} while (false);
do {
$t433 = $l6 + 356; if ($t433 < 0 || $t433 + 4 > $__astroPHP_N) __oob($t433);
$l12 = unpack('V', $__astroPHP_M, $t433)[1];
$t434 = ($l12 === 0);
if ($t434) { break 1; }
$t435 = $l6 + 352; if ($t435 < 0 || $t435 + 4 > $__astroPHP_N) __oob($t435);
$l9 = unpack('V', $__astroPHP_M, $t435)[1];
$l12 = $l12;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l9 = $l9;
C208::f208($l9);
$l9 = ($l9 + 4) & 0xFFFFFFFF;
$l7 = ($l12 + 4294967295) & 0xFFFFFFFF;
$l12 = $l7;
$t436 = $l7;
if ($t436) { continue 1; }
break;
}
} while (false);
$l9 = ($l6 + 611) & 0xFFFFFFFF;
C112::f112($l25, 4, 4);
do {
$t437 = $l6 + 328; if ($t437 < 0 || $t437 + 4 > $__astroPHP_N) __oob($t437);
$t438 = ((unpack('V', $__astroPHP_M, $t437)[1]) === 0);
if ($t438) { break 1; }
C208::f208($l24);
} while (false);
C308::f308($l16);
C132::f132($l17);
C1728::f1728($l17);
$t439 = $l9 + 8; if ($t439 < 0 || $t439 + 4 > $__astroPHP_N) __oob($t439);
$t440 = $l6 + 584; $t441 = unpack('V', $__astroPHP_M, $t439)[1]; if ($t440 < 0 || $t440 + 4 > $__astroPHP_N) __oob($t440);
$__astroPHP_M[$t440] = chr($t441 & 255); $__astroPHP_M[$t440 + 1] = chr(($t441 >> 8) & 255); $__astroPHP_M[$t440 + 2] = chr(($t441 >> 16) & 255); $__astroPHP_M[$t440 + 3] = chr(($t441 >> 24) & 255);
$t442 = $l9; if ($t442 < 0 || $t442 + 8 > $__astroPHP_N) __oob($t442);
$t443 = $l6 + 576; $t444 = unpack('P', $__astroPHP_M, $t442)[1]; if ($t443 < 0 || $t443 + 8 > $__astroPHP_N) __oob($t443);
__st64($__astroPHP_M, $t443, $t444);
do {
$t445 = ($l18 === 0);
if ($t445) { break 1; }
$t446 = ($l15 < $l13);
if ($t446) { break 9; }
$t447 = ($l15 > $l3);
if ($t447) { break 9; }
$t448 = ($l3 === $l13);
if ($t448) { break 7; }
$t449 = $l13;
if ($t449) { break 3; }
break 6;
} while (false);
do {
do {
$t450 = $l1 + 8; if ($t450 < 0 || $t450 + 4 > $__astroPHP_N) __oob($t450);
$l12 = unpack('V', $__astroPHP_M, $t450)[1];
$t451 = $l12 + 16; if ($t451 < 0 || $t451 + 4 > $__astroPHP_N) __oob($t451);
$l7 = unpack('V', $__astroPHP_M, $t451)[1];
$t452 = ($l7 >= 104);
if ($t452) { break 1; }
$l9 = 0;
break 2;
} while (false);
$l9 = 0;
$l7 = (($l7 + 4294967192) & 0xFFFFFFFF) & 4294967292;
$t453 = $l12; if ($t453 < 0 || $t453 + 4 > $__astroPHP_N) __oob($t453);
$t454 = ($l7 < (unpack('V', $__astroPHP_M, $t453)[1]));
if ($t454) { break 1; }
$t455 = $l12 + 16; $t456 = $l7; if ($t455 < 0 || $t455 + 4 > $__astroPHP_N) __oob($t455);
$__astroPHP_M[$t455] = chr($t456 & 255); $__astroPHP_M[$t455 + 1] = chr(($t456 >> 8) & 255); $__astroPHP_M[$t455 + 2] = chr(($t456 >> 16) & 255); $__astroPHP_M[$t455 + 3] = chr(($t456 >> 24) & 255);
$l9 = $l7;
} while (false);
$l12 = $l9;
$l9 = $l12;
do {
$t457 = $l12;
if ($t457) { break 1; }
$t458 = C1786::f1786($l1, 4, 104);
$l9 = $t458;
} while (false);
$l9 = $l9;
$t459 = ($l9 === 0);
if ($t459) { break 9; }
$t460 = $l9 + 8; $t461 = 0; if ($t460 < 0 || $t460 + 8 > $__astroPHP_N) __oob($t460);
__st64($__astroPHP_M, $t460, $t461);
$t462 = $l9; $t463 = 0; if ($t462 < 0 || $t462 + 8 > $__astroPHP_N) __oob($t462);
__st64($__astroPHP_M, $t462, $t463);
$t464 = $l9 + 100; $t465 = 4278255873; if ($t464 < 0 || $t464 + 4 > $__astroPHP_N) __oob($t464);
$__astroPHP_M[$t464] = chr($t465 & 255); $__astroPHP_M[$t464 + 1] = chr(($t465 >> 8) & 255); $__astroPHP_M[$t464 + 2] = chr(($t465 >> 16) & 255); $__astroPHP_M[$t464 + 3] = chr(($t465 >> 24) & 255);
$t466 = $l9 + 92; $t467 = 4294967295; if ($t466 < 0 || $t466 + 8 > $__astroPHP_N) __oob($t466);
__st64($__astroPHP_M, $t466, $t467);
$t468 = $l9 + 88; $t469 = $l1; if ($t468 < 0 || $t468 + 4 > $__astroPHP_N) __oob($t468);
$__astroPHP_M[$t468] = chr($t469 & 255); $__astroPHP_M[$t468 + 1] = chr(($t469 >> 8) & 255); $__astroPHP_M[$t468 + 2] = chr(($t469 >> 16) & 255); $__astroPHP_M[$t468 + 3] = chr(($t469 >> 24) & 255);
$t470 = $l9 + 84; $t471 = 0; if ($t470 < 0 || $t470 + 4 > $__astroPHP_N) __oob($t470);
$__astroPHP_M[$t470] = chr($t471 & 255); $__astroPHP_M[$t470 + 1] = chr(($t471 >> 8) & 255); $__astroPHP_M[$t470 + 2] = chr(($t471 >> 16) & 255); $__astroPHP_M[$t470 + 3] = chr(($t471 >> 24) & 255);
$t472 = $l9 + 76; $t473 = 4; if ($t472 < 0 || $t472 + 8 > $__astroPHP_N) __oob($t472);
__st64($__astroPHP_M, $t472, $t473);
$t474 = $l9 + 72; $t475 = $l1; if ($t474 < 0 || $t474 + 4 > $__astroPHP_N) __oob($t474);
$__astroPHP_M[$t474] = chr($t475 & 255); $__astroPHP_M[$t474 + 1] = chr(($t475 >> 8) & 255); $__astroPHP_M[$t474 + 2] = chr(($t475 >> 16) & 255); $__astroPHP_M[$t474 + 3] = chr(($t475 >> 24) & 255);
$t476 = $l9 + 68; $t477 = 0; if ($t476 < 0 || $t476 + 4 > $__astroPHP_N) __oob($t476);
$__astroPHP_M[$t476] = chr($t477 & 255); $__astroPHP_M[$t476 + 1] = chr(($t477 >> 8) & 255); $__astroPHP_M[$t476 + 2] = chr(($t477 >> 16) & 255); $__astroPHP_M[$t476 + 3] = chr(($t477 >> 24) & 255);
$t478 = $l9 + 60; $t479 = 4; if ($t478 < 0 || $t478 + 8 > $__astroPHP_N) __oob($t478);
__st64($__astroPHP_M, $t478, $t479);
$t480 = $l9 + 48; $t481 = 0; if ($t480 < 0 || $t480 + 4 > $__astroPHP_N) __oob($t480);
$__astroPHP_M[$t480] = chr($t481 & 255); $__astroPHP_M[$t480 + 1] = chr(($t481 >> 8) & 255); $__astroPHP_M[$t480 + 2] = chr(($t481 >> 16) & 255); $__astroPHP_M[$t480 + 3] = chr(($t481 >> 24) & 255);
$t482 = $l9 + 36; $t483 = $l1; if ($t482 < 0 || $t482 + 4 > $__astroPHP_N) __oob($t482);
$__astroPHP_M[$t482] = chr($t483 & 255); $__astroPHP_M[$t482 + 1] = chr(($t483 >> 8) & 255); $__astroPHP_M[$t482 + 2] = chr(($t483 >> 16) & 255); $__astroPHP_M[$t482 + 3] = chr(($t483 >> 24) & 255);
$t484 = $l9 + 32; $t485 = 0; if ($t484 < 0 || $t484 + 4 > $__astroPHP_N) __oob($t484);
$__astroPHP_M[$t484] = chr($t485 & 255); $__astroPHP_M[$t484 + 1] = chr(($t485 >> 8) & 255); $__astroPHP_M[$t484 + 2] = chr(($t485 >> 16) & 255); $__astroPHP_M[$t484 + 3] = chr(($t485 >> 24) & 255);
$t486 = $l9 + 24; $t487 = 4; if ($t486 < 0 || $t486 + 8 > $__astroPHP_N) __oob($t486);
__st64($__astroPHP_M, $t486, $t487);
$t488 = $l9 + 20; $t489 = $l3; if ($t488 < 0 || $t488 + 4 > $__astroPHP_N) __oob($t488);
$__astroPHP_M[$t488] = chr($t489 & 255); $__astroPHP_M[$t488 + 1] = chr(($t489 >> 8) & 255); $__astroPHP_M[$t488 + 2] = chr(($t489 >> 16) & 255); $__astroPHP_M[$t488 + 3] = chr(($t489 >> 24) & 255);
$t490 = $l9 + 16; $t491 = $l2; if ($t490 < 0 || $t490 + 4 > $__astroPHP_N) __oob($t490);
$__astroPHP_M[$t490] = chr($t491 & 255); $__astroPHP_M[$t490 + 1] = chr(($t491 >> 8) & 255); $__astroPHP_M[$t490 + 2] = chr(($t491 >> 16) & 255); $__astroPHP_M[$t490 + 3] = chr(($t491 >> 24) & 255);
$l30 = 17179869184;
$l12 = 0;
$l9 = $l9;
break 7;
} while (false);
$t492 = $l6 + 616; if ($t492 < 0 || $t492 + 4 > $__astroPHP_N) __oob($t492);
C1851::f1851($l12, unpack('V', $__astroPHP_M, $t492)[1]);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t493 = (($l2 + $l13) & 0xFFFFFFFF); if ($t493 < 0 || $t493 + 1 > $__astroPHP_N) __oob($t493);
$t494 = (__s32((__s8_32(ord($__astroPHP_M[$t493])))) > __s32(4294967231));
if ($t494) { break 3; }
break 6;
} while (false);
C1790::f1790($l7 & 1);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C1898::f1898($l2, $l3, $l13, $l3, 1094548);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t495 = ($l15 === $l3);
if ($t495) { break 1; }
$t496 = (($l2 + $l15) & 0xFFFFFFFF); if ($t496 < 0 || $t496 + 1 > $__astroPHP_N) __oob($t496);
$t497 = (__s32((__s8_32(ord($__astroPHP_M[$t496])))) <= __s32(4294967231));
if ($t497) { break 3; }
} while (false);
$t498 = $l6 + 592; $t499 = ($l15 - $l13) & 0xFFFFFFFF; if ($t498 < 0 || $t498 + 4 > $__astroPHP_N) __oob($t498);
$__astroPHP_M[$t498] = chr($t499 & 255); $__astroPHP_M[$t498 + 1] = chr(($t499 >> 8) & 255); $__astroPHP_M[$t498 + 2] = chr(($t499 >> 16) & 255); $__astroPHP_M[$t498 + 3] = chr(($t499 >> 24) & 255);
$t500 = $l6 + 588; $t501 = ($l2 + $l13) & 0xFFFFFFFF; if ($t500 < 0 || $t500 + 4 > $__astroPHP_N) __oob($t500);
$__astroPHP_M[$t500] = chr($t501 & 255); $__astroPHP_M[$t500 + 1] = chr(($t501 >> 8) & 255); $__astroPHP_M[$t500 + 2] = chr(($t501 >> 16) & 255); $__astroPHP_M[$t500 + 3] = chr(($t501 >> 24) & 255);
C1756::f1756(($l6 + 596) & 0xFFFFFFFF, 1094480, 1, $l13);
$t502 = $l6 + 620; $t503 = 14; if ($t502 < 0 || $t502 + 4 > $__astroPHP_N) __oob($t502);
$__astroPHP_M[$t502] = chr($t503 & 255); $__astroPHP_M[$t502 + 1] = chr(($t503 >> 8) & 255); $__astroPHP_M[$t502 + 2] = chr(($t503 >> 16) & 255); $__astroPHP_M[$t502 + 3] = chr(($t503 >> 24) & 255);
$t504 = $l6 + 612; $t505 = 26; if ($t504 < 0 || $t504 + 4 > $__astroPHP_N) __oob($t504);
$__astroPHP_M[$t504] = chr($t505 & 255); $__astroPHP_M[$t504 + 1] = chr(($t505 >> 8) & 255); $__astroPHP_M[$t504 + 2] = chr(($t505 >> 16) & 255); $__astroPHP_M[$t504 + 3] = chr(($t505 >> 24) & 255);
$t506 = $l6 + 616; $t507 = ($l6 + 588) & 0xFFFFFFFF; if ($t506 < 0 || $t506 + 4 > $__astroPHP_N) __oob($t506);
$__astroPHP_M[$t506] = chr($t507 & 255); $__astroPHP_M[$t506 + 1] = chr(($t507 >> 8) & 255); $__astroPHP_M[$t506 + 2] = chr(($t507 >> 16) & 255); $__astroPHP_M[$t506 + 3] = chr(($t507 >> 24) & 255);
$t508 = $l6 + 608; $t509 = ($l6 + 596) & 0xFFFFFFFF; if ($t508 < 0 || $t508 + 4 > $__astroPHP_N) __oob($t508);
$__astroPHP_M[$t508] = chr($t509 & 255); $__astroPHP_M[$t508 + 1] = chr(($t509 >> 8) & 255); $__astroPHP_M[$t508 + 2] = chr(($t509 >> 16) & 255); $__astroPHP_M[$t508 + 3] = chr(($t509 >> 24) & 255);
C1858::f1858(($l6 + 1488) & 0xFFFFFFFF, 1048702, ($l6 + 608) & 0xFFFFFFFF);
do {
do {
$t510 = $l6 + 1496; if ($t510 < 0 || $t510 + 4 > $__astroPHP_N) __oob($t510);
$l9 = unpack('V', $__astroPHP_M, $t510)[1];
$t511 = $l1 + 8; if ($t511 < 0 || $t511 + 4 > $__astroPHP_N) __oob($t511);
$l7 = unpack('V', $__astroPHP_M, $t511)[1];
$t512 = $l7 + 16; if ($t512 < 0 || $t512 + 4 > $__astroPHP_N) __oob($t512);
$l10 = unpack('V', $__astroPHP_M, $t512)[1];
$t513 = ($l9 <= $l10);
if ($t513) { break 1; }
$l12 = 0;
break 2;
} while (false);
$l12 = 0;
$l10 = ($l10 - $l9) & 0xFFFFFFFF;
$t514 = $l7; if ($t514 < 0 || $t514 + 4 > $__astroPHP_N) __oob($t514);
$t515 = ($l10 < (unpack('V', $__astroPHP_M, $t514)[1]));
if ($t515) { break 1; }
$t516 = $l7 + 16; $t517 = $l10; if ($t516 < 0 || $t516 + 4 > $__astroPHP_N) __oob($t516);
$__astroPHP_M[$t516] = chr($t517 & 255); $__astroPHP_M[$t516 + 1] = chr(($t517 >> 8) & 255); $__astroPHP_M[$t516 + 2] = chr(($t517 >> 16) & 255); $__astroPHP_M[$t516 + 3] = chr(($t517 >> 24) & 255);
$l12 = $l10;
} while (false);
$t518 = $l6 + 1492; if ($t518 < 0 || $t518 + 4 > $__astroPHP_N) __oob($t518);
$l10 = unpack('V', $__astroPHP_M, $t518)[1];
$l7 = $l12;
$l12 = $l7;
do {
$t519 = $l7;
if ($t519) { break 1; }
$t520 = C1786::f1786($l1, 1, $l9);
$l12 = $t520;
} while (false);
$l7 = $l12;
$t521 = ($l7 === 0);
if ($t521) { break 3; }
do {
$t522 = ($l9 === 0);
if ($t522) { break 1; }
__copy($__astroPHP_M, $l7, $l10, $l9);
} while (false);
C132::f132(($l6 + 1488) & 0xFFFFFFFF);
C106::f106(($l6 + 1488) & 0xFFFFFFFF);
$t523 = 0 + 1079168; if ($t523 < 0 || $t523 + 8 > $__astroPHP_N) __oob($t523);
$l30 = unpack('P', $__astroPHP_M, $t523)[1];
$t524 = $l6 + 1464; $t525 = $l30; if ($t524 < 0 || $t524 + 8 > $__astroPHP_N) __oob($t524);
__st64($__astroPHP_M, $t524, $t525);
$t526 = 0 + 1079160; if ($t526 < 0 || $t526 + 8 > $__astroPHP_N) __oob($t526);
$l31 = unpack('P', $__astroPHP_M, $t526)[1];
$t527 = $l6 + 1456; $t528 = $l31; if ($t527 < 0 || $t527 + 8 > $__astroPHP_N) __oob($t527);
__st64($__astroPHP_M, $t527, $t528);
$t529 = $l6 + 1472; $t530 = $l31; if ($t529 < 0 || $t529 + 8 > $__astroPHP_N) __oob($t529);
__st64($__astroPHP_M, $t529, $t530);
$t531 = $l6 + 1480; $t532 = $l30; if ($t531 < 0 || $t531 + 8 > $__astroPHP_N) __oob($t531);
__st64($__astroPHP_M, $t531, $t532);
$l12 = ($l4 & 16711680) ? 4278255873 : 4278190337;
$t533 = C1584::f1584($l12);
$l18 = $t533;
$t534 = C1750::f1750($l12);
$l17 = $t534;
C1731::f1731(($l6 + 1528) & 0xFFFFFFFF, $l1);
$t535 = $l6 + 680; $t536 = 256; if ($t535 < 0 || $t535 + 8 > $__astroPHP_N) __oob($t535);
__st64($__astroPHP_M, $t535, $t536);
$t537 = $l6 + 672; $t538 = 0; if ($t537 < 0 || $t537 + 8 > $__astroPHP_N) __oob($t537);
__st64($__astroPHP_M, $t537, $t538);
$t539 = $l6 + 1524; $t540 = $l12; if ($t539 < 0 || $t539 + 4 > $__astroPHP_N) __oob($t539);
$__astroPHP_M[$t539] = chr($t540 & 255); $__astroPHP_M[$t539 + 1] = chr(($t540 >> 8) & 255); $__astroPHP_M[$t539 + 2] = chr(($t540 >> 16) & 255); $__astroPHP_M[$t539 + 3] = chr(($t540 >> 24) & 255);
$t541 = $l6 + 1520; $t542 = $l1; if ($t541 < 0 || $t541 + 4 > $__astroPHP_N) __oob($t541);
$__astroPHP_M[$t541] = chr($t542 & 255); $__astroPHP_M[$t541 + 1] = chr(($t542 >> 8) & 255); $__astroPHP_M[$t541 + 2] = chr(($t542 >> 16) & 255); $__astroPHP_M[$t541 + 3] = chr(($t542 >> 24) & 255);
$t543 = $l6 + 1516; $t544 = $l1; if ($t543 < 0 || $t543 + 4 > $__astroPHP_N) __oob($t543);
$__astroPHP_M[$t543] = chr($t544 & 255); $__astroPHP_M[$t543 + 1] = chr(($t544 >> 8) & 255); $__astroPHP_M[$t543 + 2] = chr(($t544 >> 16) & 255); $__astroPHP_M[$t543 + 3] = chr(($t544 >> 24) & 255);
$t545 = $l6 + 1512; $t546 = 0; if ($t545 < 0 || $t545 + 4 > $__astroPHP_N) __oob($t545);
$__astroPHP_M[$t545] = chr($t546 & 255); $__astroPHP_M[$t545 + 1] = chr(($t546 >> 8) & 255); $__astroPHP_M[$t545 + 2] = chr(($t546 >> 16) & 255); $__astroPHP_M[$t545 + 3] = chr(($t546 >> 24) & 255);
$t547 = $l6 + 1504; $t548 = 4; if ($t547 < 0 || $t547 + 8 > $__astroPHP_N) __oob($t547);
__st64($__astroPHP_M, $t547, $t548);
$t549 = $l6 + 1500; $t550 = $l1; if ($t549 < 0 || $t549 + 4 > $__astroPHP_N) __oob($t549);
$__astroPHP_M[$t549] = chr($t550 & 255); $__astroPHP_M[$t549 + 1] = chr(($t550 >> 8) & 255); $__astroPHP_M[$t549 + 2] = chr(($t550 >> 16) & 255); $__astroPHP_M[$t549 + 3] = chr(($t550 >> 24) & 255);
$t551 = $l6 + 1496; $t552 = 0; if ($t551 < 0 || $t551 + 4 > $__astroPHP_N) __oob($t551);
$__astroPHP_M[$t551] = chr($t552 & 255); $__astroPHP_M[$t551 + 1] = chr(($t552 >> 8) & 255); $__astroPHP_M[$t551 + 2] = chr(($t552 >> 16) & 255); $__astroPHP_M[$t551 + 3] = chr(($t552 >> 24) & 255);
$t553 = $l6 + 1488; $t554 = 4; if ($t553 < 0 || $t553 + 8 > $__astroPHP_N) __oob($t553);
__st64($__astroPHP_M, $t553, $t554);
$t555 = $l6 + 964; $t556 = ($l5 & 4294902015) | 256; if ($t555 < 0 || $t555 + 4 > $__astroPHP_N) __oob($t555);
$__astroPHP_M[$t555] = chr($t556 & 255); $__astroPHP_M[$t555 + 1] = chr(($t556 >> 8) & 255); $__astroPHP_M[$t555 + 2] = chr(($t556 >> 16) & 255); $__astroPHP_M[$t555 + 3] = chr(($t556 >> 24) & 255);
$t557 = $l6 + 648; $t558 = 0; if ($t557 < 0 || $t557 + 4 > $__astroPHP_N) __oob($t557);
$__astroPHP_M[$t557] = chr($t558 & 255); $__astroPHP_M[$t557 + 1] = chr(($t558 >> 8) & 255); $__astroPHP_M[$t557 + 2] = chr(($t558 >> 16) & 255); $__astroPHP_M[$t557 + 3] = chr(($t558 >> 24) & 255);
$t559 = $l6 + 652; $t560 = $l1; if ($t559 < 0 || $t559 + 4 > $__astroPHP_N) __oob($t559);
$__astroPHP_M[$t559] = chr($t560 & 255); $__astroPHP_M[$t559 + 1] = chr(($t560 >> 8) & 255); $__astroPHP_M[$t559 + 2] = chr(($t560 >> 16) & 255); $__astroPHP_M[$t559 + 3] = chr(($t560 >> 24) & 255);
$l14 = (int)((__s32($l9) < __s32(0)));
$l10 = ($l14) ? 1059993 : $l7;
$t561 = $l6 + 656; $t562 = $l10; if ($t561 < 0 || $t561 + 4 > $__astroPHP_N) __oob($t561);
$__astroPHP_M[$t561] = chr($t562 & 255); $__astroPHP_M[$t561 + 1] = chr(($t562 >> 8) & 255); $__astroPHP_M[$t561 + 2] = chr(($t562 >> 16) & 255); $__astroPHP_M[$t561 + 3] = chr(($t562 >> 24) & 255);
$t563 = $l6 + 664; $t564 = $l10; if ($t563 < 0 || $t563 + 4 > $__astroPHP_N) __oob($t563);
$__astroPHP_M[$t563] = chr($t564 & 255); $__astroPHP_M[$t563 + 1] = chr(($t564 >> 8) & 255); $__astroPHP_M[$t563 + 2] = chr(($t564 >> 16) & 255); $__astroPHP_M[$t563 + 3] = chr(($t564 >> 24) & 255);
$t565 = $l6 + 744; $t566 = 2; if ($t565 < 0 || $t565 + 4 > $__astroPHP_N) __oob($t565);
$__astroPHP_M[$t565] = chr($t566 & 255); $__astroPHP_M[$t565 + 1] = chr(($t566 >> 8) & 255); $__astroPHP_M[$t565 + 2] = chr(($t566 >> 16) & 255); $__astroPHP_M[$t565 + 3] = chr(($t566 >> 24) & 255);
$t567 = $l6 + 816; $t568 = 1; if ($t567 < 0 || $t567 + 1 > $__astroPHP_N) __oob($t567);
$__astroPHP_M[$t567] = chr($t568 & 255);
$t569 = $l6 + 820; $t570 = $l12; if ($t569 < 0 || $t569 + 4 > $__astroPHP_N) __oob($t569);
$__astroPHP_M[$t569] = chr($t570 & 255); $__astroPHP_M[$t569 + 1] = chr(($t570 >> 8) & 255); $__astroPHP_M[$t569 + 2] = chr(($t570 >> 16) & 255); $__astroPHP_M[$t569 + 3] = chr(($t570 >> 24) & 255);
$t571 = $l6 + 824; $t572 = $l1; if ($t571 < 0 || $t571 + 4 > $__astroPHP_N) __oob($t571);
$__astroPHP_M[$t571] = chr($t572 & 255); $__astroPHP_M[$t571 + 1] = chr(($t572 >> 8) & 255); $__astroPHP_M[$t571 + 2] = chr(($t572 >> 16) & 255); $__astroPHP_M[$t571 + 3] = chr(($t572 >> 24) & 255);
$t573 = $l6 + 1148; $t574 = $l12; if ($t573 < 0 || $t573 + 4 > $__astroPHP_N) __oob($t573);
$__astroPHP_M[$t573] = chr($t574 & 255); $__astroPHP_M[$t573 + 1] = chr(($t574 >> 8) & 255); $__astroPHP_M[$t573 + 2] = chr(($t574 >> 16) & 255); $__astroPHP_M[$t573 + 3] = chr(($t574 >> 24) & 255);
$t575 = $l6 + 828; $t576 = 0; if ($t575 < 0 || $t575 + 2 > $__astroPHP_N) __oob($t575);
$__astroPHP_M[$t575] = chr($t576 & 255); $__astroPHP_M[$t575 + 1] = chr(($t576 >> 8) & 255);
$t577 = $l6 + 640; $t578 = 16; if ($t577 < 0 || $t577 + 8 > $__astroPHP_N) __oob($t577);
__st64($__astroPHP_M, $t577, $t578);
$t579 = $l6 + 760; $t580 = 17179869184; if ($t579 < 0 || $t579 + 8 > $__astroPHP_N) __oob($t579);
__st64($__astroPHP_M, $t579, $t580);
$t581 = $l6 + 768; $t582 = 0; if ($t581 < 0 || $t581 + 8 > $__astroPHP_N) __oob($t581);
__st64($__astroPHP_M, $t581, $t582);
$t583 = $l6 + 776; $t584 = 4; if ($t583 < 0 || $t583 + 8 > $__astroPHP_N) __oob($t583);
__st64($__astroPHP_M, $t583, $t584);
$t585 = $l6 + 784; $t586 = 17179869184; if ($t585 < 0 || $t585 + 8 > $__astroPHP_N) __oob($t585);
__st64($__astroPHP_M, $t585, $t586);
$t587 = $l6 + 792; $t588 = 0; if ($t587 < 0 || $t587 + 8 > $__astroPHP_N) __oob($t587);
__st64($__astroPHP_M, $t587, $t588);
$t589 = $l6 + 800; $t590 = 4; if ($t589 < 0 || $t589 + 8 > $__astroPHP_N) __oob($t589);
__st64($__astroPHP_M, $t589, $t590);
$t591 = $l6 + 808; $t592 = 1103806595072; if ($t591 < 0 || $t591 + 8 > $__astroPHP_N) __oob($t591);
__st64($__astroPHP_M, $t591, $t592);
$t593 = $l6 + 1456; if ($t593 < 0 || $t593 + 8 > $__astroPHP_N) __oob($t593);
$t594 = $l6 + 608; $t595 = unpack('P', $__astroPHP_M, $t593)[1]; if ($t594 < 0 || $t594 + 8 > $__astroPHP_N) __oob($t594);
__st64($__astroPHP_M, $t594, $t595);
$t596 = $l6 + 1464; if ($t596 < 0 || $t596 + 8 > $__astroPHP_N) __oob($t596);
$t597 = $l6 + 616; $t598 = unpack('P', $__astroPHP_M, $t596)[1]; if ($t597 < 0 || $t597 + 8 > $__astroPHP_N) __oob($t597);
__st64($__astroPHP_M, $t597, $t598);
$t599 = $l6 + 1472; if ($t599 < 0 || $t599 + 8 > $__astroPHP_N) __oob($t599);
$t600 = $l6 + 624; $t601 = unpack('P', $__astroPHP_M, $t599)[1]; if ($t600 < 0 || $t600 + 8 > $__astroPHP_N) __oob($t600);
__st64($__astroPHP_M, $t600, $t601);
$t602 = $l6 + 1480; if ($t602 < 0 || $t602 + 8 > $__astroPHP_N) __oob($t602);
$t603 = $l6 + 632; $t604 = unpack('P', $__astroPHP_M, $t602)[1]; if ($t603 < 0 || $t603 + 8 > $__astroPHP_N) __oob($t603);
__st64($__astroPHP_M, $t603, $t604);
$l12 = ($l10 + (($l14) ? 1 : $l9)) & 0xFFFFFFFF;
$t605 = $l6 + 660; $t606 = $l12; if ($t605 < 0 || $t605 + 4 > $__astroPHP_N) __oob($t605);
$__astroPHP_M[$t605] = chr($t606 & 255); $__astroPHP_M[$t605 + 1] = chr(($t606 >> 8) & 255); $__astroPHP_M[$t605 + 2] = chr(($t606 >> 16) & 255); $__astroPHP_M[$t605 + 3] = chr(($t606 >> 24) & 255);
$l10 = ($l12 + 4294967264) & 0xFFFFFFFF;
$t607 = $l6 + 668; $t608 = (($l10 > $l12)) ? 0 : $l10; if ($t607 < 0 || $t607 + 4 > $__astroPHP_N) __oob($t607);
$__astroPHP_M[$t607] = chr($t608 & 255); $__astroPHP_M[$t607 + 1] = chr(($t608 >> 8) & 255); $__astroPHP_M[$t607 + 2] = chr(($t608 >> 16) & 255); $__astroPHP_M[$t607 + 3] = chr(($t608 >> 24) & 255);
$t609 = $l6 + 944; $t610 = 4; if ($t609 < 0 || $t609 + 8 > $__astroPHP_N) __oob($t609);
__st64($__astroPHP_M, $t609, $t610);
$t611 = $l6 + 936; $t612 = 0; if ($t611 < 0 || $t611 + 8 > $__astroPHP_N) __oob($t611);
__st64($__astroPHP_M, $t611, $t612);
$t613 = $l6 + 928; $t614 = 17179869184; if ($t613 < 0 || $t613 + 8 > $__astroPHP_N) __oob($t613);
__st64($__astroPHP_M, $t613, $t614);
$t615 = $l6 + 916; $t616 = $l9; if ($t615 < 0 || $t615 + 4 > $__astroPHP_N) __oob($t615);
$__astroPHP_M[$t615] = chr($t616 & 255); $__astroPHP_M[$t615 + 1] = chr(($t616 >> 8) & 255); $__astroPHP_M[$t615 + 2] = chr(($t616 >> 16) & 255); $__astroPHP_M[$t615 + 3] = chr(($t616 >> 24) & 255);
$t617 = $l6 + 912; $t618 = $l7; if ($t617 < 0 || $t617 + 4 > $__astroPHP_N) __oob($t617);
$__astroPHP_M[$t617] = chr($t618 & 255); $__astroPHP_M[$t617 + 1] = chr(($t618 >> 8) & 255); $__astroPHP_M[$t617 + 2] = chr(($t618 >> 16) & 255); $__astroPHP_M[$t617 + 3] = chr(($t618 >> 24) & 255);
$t619 = $l6 + 1156; $t620 = 0; if ($t619 < 0 || $t619 + 4 > $__astroPHP_N) __oob($t619);
$__astroPHP_M[$t619] = chr($t620 & 255); $__astroPHP_M[$t619 + 1] = chr(($t620 >> 8) & 255); $__astroPHP_M[$t619 + 2] = chr(($t620 >> 16) & 255); $__astroPHP_M[$t619 + 3] = chr(($t620 >> 24) & 255);
$t621 = $l6 + 920; $t622 = 0; if ($t621 < 0 || $t621 + 4 > $__astroPHP_N) __oob($t621);
$__astroPHP_M[$t621] = chr($t622 & 255); $__astroPHP_M[$t621 + 1] = chr(($t622 >> 8) & 255); $__astroPHP_M[$t621 + 2] = chr(($t622 >> 16) & 255); $__astroPHP_M[$t621 + 3] = chr(($t622 >> 24) & 255);
$t623 = $l6 + 896; $t624 = 0; if ($t623 < 0 || $t623 + 8 > $__astroPHP_N) __oob($t623);
__st64($__astroPHP_M, $t623, $t624);
$t625 = $l6 + 904; $t626 = 0; if ($t625 < 0 || $t625 + 8 > $__astroPHP_N) __oob($t625);
__st64($__astroPHP_M, $t625, $t626);
$t627 = $l6 + 840; $t628 = 0; if ($t627 < 0 || $t627 + 4 > $__astroPHP_N) __oob($t627);
$__astroPHP_M[$t627] = chr($t628 & 255); $__astroPHP_M[$t627 + 1] = chr(($t628 >> 8) & 255); $__astroPHP_M[$t627 + 2] = chr(($t628 >> 16) & 255); $__astroPHP_M[$t627 + 3] = chr(($t628 >> 24) & 255);
$t629 = $l6 + 832; $t630 = 68719476736; if ($t629 < 0 || $t629 + 8 > $__astroPHP_N) __oob($t629);
__st64($__astroPHP_M, $t629, $t630);
$t631 = $l6 + 844; $t632 = $l31; if ($t631 < 0 || $t631 + 8 > $__astroPHP_N) __oob($t631);
__st64($__astroPHP_M, $t631, $t632);
$t633 = $l6 + 852; $t634 = $l30; if ($t633 < 0 || $t633 + 8 > $__astroPHP_N) __oob($t633);
__st64($__astroPHP_M, $t633, $t634);
$t635 = $l6 + 860; $t636 = $l31; if ($t635 < 0 || $t635 + 8 > $__astroPHP_N) __oob($t635);
__st64($__astroPHP_M, $t635, $t636);
$t637 = $l6 + 868; $t638 = $l30; if ($t637 < 0 || $t637 + 8 > $__astroPHP_N) __oob($t637);
__st64($__astroPHP_M, $t637, $t638);
$t639 = $l6 + 1161; $t640 = (($l17) ? 12 : 8) | (($l18) ? 65 : 1); if ($t639 < 0 || $t639 + 1 > $__astroPHP_N) __oob($t639);
$__astroPHP_M[$t639] = chr($t640 & 255);
$t641 = $l6 + 892; $t642 = 0; if ($t641 < 0 || $t641 + 1 > $__astroPHP_N) __oob($t641);
$__astroPHP_M[$t641] = chr($t642 & 255);
$t643 = $l6 + 1152; $t644 = $l1; if ($t643 < 0 || $t643 + 4 > $__astroPHP_N) __oob($t643);
$__astroPHP_M[$t643] = chr($t644 & 255); $__astroPHP_M[$t643 + 1] = chr(($t644 >> 8) & 255); $__astroPHP_M[$t643 + 2] = chr(($t644 >> 16) & 255); $__astroPHP_M[$t643 + 3] = chr(($t644 >> 24) & 255);
$t645 = $l6 + 884; $t646 = $l30; if ($t645 < 0 || $t645 + 8 > $__astroPHP_N) __oob($t645);
__st64($__astroPHP_M, $t645, $t646);
$t647 = $l6 + 876; $t648 = $l31; if ($t647 < 0 || $t647 + 8 > $__astroPHP_N) __oob($t647);
__st64($__astroPHP_M, $t647, $t648);
__copy($__astroPHP_M, ($l6 + 968) & 0xFFFFFFFF, ($l6 + 1488) & 0xFFFFFFFF, 180);
$t649 = $l6 + 960; $t650 = 0; if ($t649 < 0 || $t649 + 4 > $__astroPHP_N) __oob($t649);
$__astroPHP_M[$t649] = chr($t650 & 255); $__astroPHP_M[$t649 + 1] = chr(($t650 >> 8) & 255); $__astroPHP_M[$t649 + 2] = chr(($t650 >> 16) & 255); $__astroPHP_M[$t649 + 3] = chr(($t650 >> 24) & 255);
$t651 = $l6 + 952; $t652 = 17179869184; if ($t651 < 0 || $t651 + 8 > $__astroPHP_N) __oob($t651);
__st64($__astroPHP_M, $t651, $t652);
$t653 = $l6 + 1160; $t654 = 1; if ($t653 < 0 || $t653 + 1 > $__astroPHP_N) __oob($t653);
$__astroPHP_M[$t653] = chr($t654 & 255);
C863::f863(($l6 + 1180) & 0xFFFFFFFF, ($l6 + 608) & 0xFFFFFFFF);
do {
do {
$t655 = $l1 + 8; if ($t655 < 0 || $t655 + 4 > $__astroPHP_N) __oob($t655);
$l12 = unpack('V', $__astroPHP_M, $t655)[1];
$t656 = $l12 + 16; if ($t656 < 0 || $t656 + 4 > $__astroPHP_N) __oob($t656);
$l7 = unpack('V', $__astroPHP_M, $t656)[1];
$t657 = ($l7 >= 104);
if ($t657) { break 1; }
$l9 = 0;
break 2;
} while (false);
$l9 = 0;
$l7 = (($l7 + 4294967192) & 0xFFFFFFFF) & 4294967292;
$t658 = $l12; if ($t658 < 0 || $t658 + 4 > $__astroPHP_N) __oob($t658);
$t659 = ($l7 < (unpack('V', $__astroPHP_M, $t658)[1]));
if ($t659) { break 1; }
$t660 = $l12 + 16; $t661 = $l7; if ($t660 < 0 || $t660 + 4 > $__astroPHP_N) __oob($t660);
$__astroPHP_M[$t660] = chr($t661 & 255); $__astroPHP_M[$t660 + 1] = chr(($t661 >> 8) & 255); $__astroPHP_M[$t660 + 2] = chr(($t661 >> 16) & 255); $__astroPHP_M[$t660 + 3] = chr(($t661 >> 24) & 255);
$l9 = $l7;
} while (false);
$l12 = $l9;
$l9 = $l12;
do {
$t662 = $l12;
if ($t662) { break 1; }
$t663 = C1786::f1786($l1, 4, 104);
$l9 = $t663;
} while (false);
$l9 = $l9;
$t664 = ($l9 === 0);
if ($t664) { break 3; }
$t665 = $l9 + 4; $t666 = $l20; if ($t665 < 0 || $t665 + 4 > $__astroPHP_N) __oob($t665);
$__astroPHP_M[$t665] = chr($t666 & 255); $__astroPHP_M[$t665 + 1] = chr(($t666 >> 8) & 255); $__astroPHP_M[$t665 + 2] = chr(($t666 >> 16) & 255); $__astroPHP_M[$t665 + 3] = chr(($t666 >> 24) & 255);
$t667 = $l9; $t668 = 0; if ($t667 < 0 || $t667 + 4 > $__astroPHP_N) __oob($t667);
$__astroPHP_M[$t667] = chr($t668 & 255); $__astroPHP_M[$t667 + 1] = chr(($t668 >> 8) & 255); $__astroPHP_M[$t667 + 2] = chr(($t668 >> 16) & 255); $__astroPHP_M[$t667 + 3] = chr(($t668 >> 24) & 255);
__copy($__astroPHP_M, ($l9 + 8) & 0xFFFFFFFF, $l23, 96);
$t669 = $l6 + 1188; if ($t669 < 0 || $t669 + 4 > $__astroPHP_N) __oob($t669);
$l12 = unpack('V', $__astroPHP_M, $t669)[1];
$t670 = $l6 + 1184; if ($t670 < 0 || $t670 + 4 > $__astroPHP_N) __oob($t670);
$l30 = unpack('V', $__astroPHP_M, $t670)[1];
$t671 = $l6 + 1180; if ($t671 < 0 || $t671 + 4 > $__astroPHP_N) __oob($t671);
$l31 = unpack('V', $__astroPHP_M, $t671)[1];
do {
$t672 = $l6 + 1432; if ($t672 < 0 || $t672 + 4 > $__astroPHP_N) __oob($t672);
$l7 = unpack('V', $__astroPHP_M, $t672)[1];
$t673 = ($l7 === 0);
if ($t673) { break 1; }
$t674 = $l6 + 1428; if ($t674 < 0 || $t674 + 4 > $__astroPHP_N) __oob($t674);
C84::f84(unpack('V', $__astroPHP_M, $t674)[1], ($l7 << (3 & 31)) & 0xFFFFFFFF, 4);
} while (false);
C132::f132(($l6 + 596) & 0xFFFFFFFF);
C106::f106(($l6 + 596) & 0xFFFFFFFF);
$l30 = ($l30 << (32 & 63)) | $l31;
$l12 = $l12;
$l9 = $l9;
} while (false);
$l18 = $l9;
$l10 = $l12;
$l30 = $l30;
$t675 = $l6 + 1464; $t676 = 0; if ($t675 < 0 || $t675 + 4 > $__astroPHP_N) __oob($t675);
$__astroPHP_M[$t675] = chr($t676 & 255); $__astroPHP_M[$t675 + 1] = chr(($t676 >> 8) & 255); $__astroPHP_M[$t675 + 2] = chr(($t676 >> 16) & 255); $__astroPHP_M[$t675 + 3] = chr(($t676 >> 24) & 255);
$t677 = $l6 + 1456; $t678 = 17179869184; if ($t677 < 0 || $t677 + 8 > $__astroPHP_N) __oob($t677);
__st64($__astroPHP_M, $t677, $t678);
do {
$t679 = ($l11 === 0);
if ($t679) { break 1; }
$l9 = ($l11 << (3 & 31)) & 0xFFFFFFFF;
$l12 = $l19;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l12 = $l12;
C929::f929($l1, $l2, $l3, $l4, $l5, $l12, ($l6 + 1456) & 0xFFFFFFFF);
$l7 = ($l9 + 4294967288) & 0xFFFFFFFF;
$l9 = $l7;
$l12 = ($l12 + 8) & 0xFFFFFFFF;
$t680 = $l7;
if ($t680) { continue 1; }
break;
}
} while (false);
$t681 = $l6 + 1464; if ($t681 < 0 || $t681 + 4 > $__astroPHP_N) __oob($t681);
C114::f114(($l6 + 608) & 0xFFFFFFFF, ((($l10 + $l8) & 0xFFFFFFFF) + (unpack('V', $__astroPHP_M, $t681)[1])) & 0xFFFFFFFF, 0, 4, 4);
$t682 = $l6 + 612; if ($t682 < 0 || $t682 + 4 > $__astroPHP_N) __oob($t682);
$l9 = unpack('V', $__astroPHP_M, $t682)[1];
$t683 = $l6 + 608; if ($t683 < 0 || $t683 + 4 > $__astroPHP_N) __oob($t683);
$t684 = ((unpack('V', $__astroPHP_M, $t683)[1]) === 1);
if ($t684) { break 3; }
$t685 = $l6 + 1496; $t686 = 0; if ($t685 < 0 || $t685 + 4 > $__astroPHP_N) __oob($t685);
$__astroPHP_M[$t685] = chr($t686 & 255); $__astroPHP_M[$t685 + 1] = chr(($t686 >> 8) & 255); $__astroPHP_M[$t685 + 2] = chr(($t686 >> 16) & 255); $__astroPHP_M[$t685 + 3] = chr(($t686 >> 24) & 255);
$t687 = $l6 + 616; if ($t687 < 0 || $t687 + 4 > $__astroPHP_N) __oob($t687);
$t688 = $l6 + 1492; $t689 = unpack('V', $__astroPHP_M, $t687)[1]; if ($t688 < 0 || $t688 + 4 > $__astroPHP_N) __oob($t688);
$__astroPHP_M[$t688] = chr($t689 & 255); $__astroPHP_M[$t688 + 1] = chr(($t689 >> 8) & 255); $__astroPHP_M[$t688 + 2] = chr(($t689 >> 16) & 255); $__astroPHP_M[$t688 + 3] = chr(($t689 >> 24) & 255);
$t690 = $l6 + 1488; $t691 = $l9; if ($t690 < 0 || $t690 + 4 > $__astroPHP_N) __oob($t690);
$__astroPHP_M[$t690] = chr($t691 & 255); $__astroPHP_M[$t690 + 1] = chr(($t691 >> 8) & 255); $__astroPHP_M[$t690 + 2] = chr(($t691 >> 16) & 255); $__astroPHP_M[$t690 + 3] = chr(($t691 >> 24) & 255);
$l31 = __shru64($l30, 32);
do {
$t692 = ($l10 <= $l9);
if ($t692) { break 1; }
C1776::f1776(($l6 + 1488) & 0xFFFFFFFF, 0, $l10, 4, 4);
} while (false);
$l9 = ($l31 & 0xFFFFFFFF);
$l12 = ($l30 & 0xFFFFFFFF);
do {
$t693 = ($l10 === 0);
if ($t693) { break 1; }
$l7 = ($l10 << (2 & 31)) & 0xFFFFFFFF;
$t694 = ($l7 === 0);
if ($t694) { break 1; }
$t695 = $l6 + 1492; if ($t695 < 0 || $t695 + 4 > $__astroPHP_N) __oob($t695);
$t696 = $l6 + 1496; if ($t696 < 0 || $t696 + 4 > $__astroPHP_N) __oob($t696);
__copy($__astroPHP_M, ((unpack('V', $__astroPHP_M, $t695)[1]) + (((unpack('V', $__astroPHP_M, $t696)[1]) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF, $l9, $l7);
} while (false);
$l30 = __shru64($l29, 32);
$t697 = $l6 + 1496; if ($t697 < 0 || $t697 + 4 > $__astroPHP_N) __oob($t697);
$t698 = $l6 + 1496; $t699 = ((unpack('V', $__astroPHP_M, $t697)[1]) + $l10) & 0xFFFFFFFF; if ($t698 < 0 || $t698 + 4 > $__astroPHP_N) __oob($t698);
$__astroPHP_M[$t698] = chr($t699 & 255); $__astroPHP_M[$t698 + 1] = chr(($t699 >> 8) & 255); $__astroPHP_M[$t698 + 2] = chr(($t699 >> 16) & 255); $__astroPHP_M[$t698 + 3] = chr(($t699 >> 24) & 255);
$t700 = $l6 + 612; $t701 = $l9; if ($t700 < 0 || $t700 + 4 > $__astroPHP_N) __oob($t700);
$__astroPHP_M[$t700] = chr($t701 & 255); $__astroPHP_M[$t700 + 1] = chr(($t701 >> 8) & 255); $__astroPHP_M[$t700 + 2] = chr(($t701 >> 16) & 255); $__astroPHP_M[$t700 + 3] = chr(($t701 >> 24) & 255);
$t702 = $l6 + 608; $t703 = $l12; if ($t702 < 0 || $t702 + 4 > $__astroPHP_N) __oob($t702);
$__astroPHP_M[$t702] = chr($t703 & 255); $__astroPHP_M[$t702 + 1] = chr(($t703 >> 8) & 255); $__astroPHP_M[$t702 + 2] = chr(($t703 >> 16) & 255); $__astroPHP_M[$t702 + 3] = chr(($t703 >> 24) & 255);
C112::f112(($l6 + 608) & 0xFFFFFFFF, 4, 4);
do {
$t704 = $l6 + 1488; if ($t704 < 0 || $t704 + 4 > $__astroPHP_N) __oob($t704);
$t705 = $l6 + 1496; if ($t705 < 0 || $t705 + 4 > $__astroPHP_N) __oob($t705);
$l9 = unpack('V', $__astroPHP_M, $t705)[1];
$t706 = ($l8 <= (((unpack('V', $__astroPHP_M, $t704)[1]) - $l9) & 0xFFFFFFFF));
if ($t706) { break 1; }
C1776::f1776(($l6 + 1488) & 0xFFFFFFFF, $l9, $l8, 4, 4);
} while (false);
$l9 = ($l30 & 0xFFFFFFFF);
$l12 = ($l29 & 0xFFFFFFFF);
do {
$t707 = ($l8 === 0);
if ($t707) { break 1; }
$l7 = ($l8 << (2 & 31)) & 0xFFFFFFFF;
$t708 = ($l7 === 0);
if ($t708) { break 1; }
$t709 = $l6 + 1492; if ($t709 < 0 || $t709 + 4 > $__astroPHP_N) __oob($t709);
$t710 = $l6 + 1496; if ($t710 < 0 || $t710 + 4 > $__astroPHP_N) __oob($t710);
__copy($__astroPHP_M, ((unpack('V', $__astroPHP_M, $t709)[1]) + (((unpack('V', $__astroPHP_M, $t710)[1]) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF, $l9, $l7);
} while (false);
$t711 = $l6 + 1496; if ($t711 < 0 || $t711 + 4 > $__astroPHP_N) __oob($t711);
$t712 = $l6 + 1496; $t713 = ((unpack('V', $__astroPHP_M, $t711)[1]) + $l8) & 0xFFFFFFFF; if ($t712 < 0 || $t712 + 4 > $__astroPHP_N) __oob($t712);
$__astroPHP_M[$t712] = chr($t713 & 255); $__astroPHP_M[$t712 + 1] = chr(($t713 >> 8) & 255); $__astroPHP_M[$t712 + 2] = chr(($t713 >> 16) & 255); $__astroPHP_M[$t712 + 3] = chr(($t713 >> 24) & 255);
$t714 = $l6 + 612; $t715 = $l9; if ($t714 < 0 || $t714 + 4 > $__astroPHP_N) __oob($t714);
$__astroPHP_M[$t714] = chr($t715 & 255); $__astroPHP_M[$t714 + 1] = chr(($t715 >> 8) & 255); $__astroPHP_M[$t714 + 2] = chr(($t715 >> 16) & 255); $__astroPHP_M[$t714 + 3] = chr(($t715 >> 24) & 255);
$t716 = $l6 + 608; $t717 = $l12; if ($t716 < 0 || $t716 + 4 > $__astroPHP_N) __oob($t716);
$__astroPHP_M[$t716] = chr($t717 & 255); $__astroPHP_M[$t716 + 1] = chr(($t717 >> 8) & 255); $__astroPHP_M[$t716 + 2] = chr(($t717 >> 16) & 255); $__astroPHP_M[$t716 + 3] = chr(($t717 >> 24) & 255);
C112::f112(($l6 + 608) & 0xFFFFFFFF, 4, 4);
$t718 = $l6 + 1460; if ($t718 < 0 || $t718 + 4 > $__astroPHP_N) __oob($t718);
$l12 = unpack('V', $__astroPHP_M, $t718)[1];
$t719 = $l6 + 1456; if ($t719 < 0 || $t719 + 4 > $__astroPHP_N) __oob($t719);
$l7 = unpack('V', $__astroPHP_M, $t719)[1];
do {
$t720 = $l6 + 1464; if ($t720 < 0 || $t720 + 4 > $__astroPHP_N) __oob($t720);
$l9 = unpack('V', $__astroPHP_M, $t720)[1];
$t721 = $l6 + 1488; if ($t721 < 0 || $t721 + 4 > $__astroPHP_N) __oob($t721);
$t722 = $l6 + 1496; if ($t722 < 0 || $t722 + 4 > $__astroPHP_N) __oob($t722);
$l1 = unpack('V', $__astroPHP_M, $t722)[1];
$t723 = ($l9 <= (((unpack('V', $__astroPHP_M, $t721)[1]) - $l1) & 0xFFFFFFFF));
if ($t723) { break 1; }
C1776::f1776(($l6 + 1488) & 0xFFFFFFFF, $l1, $l9, 4, 4);
} while (false);
do {
$t724 = ($l9 === 0);
if ($t724) { break 1; }
$l1 = ($l9 << (2 & 31)) & 0xFFFFFFFF;
$t725 = ($l1 === 0);
if ($t725) { break 1; }
$t726 = $l6 + 1492; if ($t726 < 0 || $t726 + 4 > $__astroPHP_N) __oob($t726);
$t727 = $l6 + 1496; if ($t727 < 0 || $t727 + 4 > $__astroPHP_N) __oob($t727);
__copy($__astroPHP_M, ((unpack('V', $__astroPHP_M, $t726)[1]) + (((unpack('V', $__astroPHP_M, $t727)[1]) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF, $l12, $l1);
} while (false);
$t728 = $l6 + 1496; if ($t728 < 0 || $t728 + 4 > $__astroPHP_N) __oob($t728);
$t729 = $l6 + 1496; $t730 = ((unpack('V', $__astroPHP_M, $t728)[1]) + $l9) & 0xFFFFFFFF; if ($t729 < 0 || $t729 + 4 > $__astroPHP_N) __oob($t729);
$__astroPHP_M[$t729] = chr($t730 & 255); $__astroPHP_M[$t729 + 1] = chr(($t730 >> 8) & 255); $__astroPHP_M[$t729 + 2] = chr(($t730 >> 16) & 255); $__astroPHP_M[$t729 + 3] = chr(($t730 >> 24) & 255);
$t731 = $l6 + 612; $t732 = $l12; if ($t731 < 0 || $t731 + 4 > $__astroPHP_N) __oob($t731);
$__astroPHP_M[$t731] = chr($t732 & 255); $__astroPHP_M[$t731 + 1] = chr(($t732 >> 8) & 255); $__astroPHP_M[$t731 + 2] = chr(($t732 >> 16) & 255); $__astroPHP_M[$t731 + 3] = chr(($t732 >> 24) & 255);
$t733 = $l6 + 608; $t734 = $l7; if ($t733 < 0 || $t733 + 4 > $__astroPHP_N) __oob($t733);
$__astroPHP_M[$t733] = chr($t734 & 255); $__astroPHP_M[$t733 + 1] = chr(($t734 >> 8) & 255); $__astroPHP_M[$t733 + 2] = chr(($t734 >> 16) & 255); $__astroPHP_M[$t733 + 3] = chr(($t734 >> 24) & 255);
C112::f112(($l6 + 608) & 0xFFFFFFFF, 4, 4);
$t735 = $l6 + 1496; if ($t735 < 0 || $t735 + 4 > $__astroPHP_N) __oob($t735);
$t736 = $l0 + 8; $t737 = unpack('V', $__astroPHP_M, $t735)[1]; if ($t736 < 0 || $t736 + 4 > $__astroPHP_N) __oob($t736);
$__astroPHP_M[$t736] = chr($t737 & 255); $__astroPHP_M[$t736 + 1] = chr(($t737 >> 8) & 255); $__astroPHP_M[$t736 + 2] = chr(($t737 >> 16) & 255); $__astroPHP_M[$t736 + 3] = chr(($t737 >> 24) & 255);
$t738 = $l6 + 1488; if ($t738 < 0 || $t738 + 8 > $__astroPHP_N) __oob($t738);
$t739 = $l0; $t740 = unpack('P', $__astroPHP_M, $t738)[1]; if ($t739 < 0 || $t739 + 8 > $__astroPHP_N) __oob($t739);
__st64($__astroPHP_M, $t739, $t740);
$t741 = $l0 + 52; $t742 = $l22; if ($t741 < 0 || $t741 + 1 > $__astroPHP_N) __oob($t741);
$__astroPHP_M[$t741] = chr($t742 & 255);
$t743 = $l0 + 44; $t744 = $l32; if ($t743 < 0 || $t743 + 8 > $__astroPHP_N) __oob($t743);
__st64($__astroPHP_M, $t743, $t744);
$t745 = $l0 + 40; $t746 = $l11; if ($t745 < 0 || $t745 + 4 > $__astroPHP_N) __oob($t745);
$__astroPHP_M[$t745] = chr($t746 & 255); $__astroPHP_M[$t745 + 1] = chr(($t746 >> 8) & 255); $__astroPHP_M[$t745 + 2] = chr(($t746 >> 16) & 255); $__astroPHP_M[$t745 + 3] = chr(($t746 >> 24) & 255);
$t747 = $l0 + 36; $t748 = $l19; if ($t747 < 0 || $t747 + 4 > $__astroPHP_N) __oob($t747);
$__astroPHP_M[$t747] = chr($t748 & 255); $__astroPHP_M[$t747 + 1] = chr(($t748 >> 8) & 255); $__astroPHP_M[$t747 + 2] = chr(($t748 >> 16) & 255); $__astroPHP_M[$t747 + 3] = chr(($t748 >> 24) & 255);
$t749 = $l0 + 32; $t750 = $l18; if ($t749 < 0 || $t749 + 4 > $__astroPHP_N) __oob($t749);
$__astroPHP_M[$t749] = chr($t750 & 255); $__astroPHP_M[$t749 + 1] = chr(($t750 >> 8) & 255); $__astroPHP_M[$t749 + 2] = chr(($t750 >> 16) & 255); $__astroPHP_M[$t749 + 3] = chr(($t750 >> 24) & 255);
$t751 = $l0 + 28; $t752 = $l3; if ($t751 < 0 || $t751 + 4 > $__astroPHP_N) __oob($t751);
$__astroPHP_M[$t751] = chr($t752 & 255); $__astroPHP_M[$t751 + 1] = chr(($t752 >> 8) & 255); $__astroPHP_M[$t751 + 2] = chr(($t752 >> 16) & 255); $__astroPHP_M[$t751 + 3] = chr(($t752 >> 24) & 255);
$t753 = $l0 + 24; $t754 = 0; if ($t753 < 0 || $t753 + 4 > $__astroPHP_N) __oob($t753);
$__astroPHP_M[$t753] = chr($t754 & 255); $__astroPHP_M[$t753 + 1] = chr(($t754 >> 8) & 255); $__astroPHP_M[$t753 + 2] = chr(($t754 >> 16) & 255); $__astroPHP_M[$t753 + 3] = chr(($t754 >> 24) & 255);
$t755 = $l6 + 576; if ($t755 < 0 || $t755 + 8 > $__astroPHP_N) __oob($t755);
$t756 = $l0 + 12; $t757 = unpack('P', $__astroPHP_M, $t755)[1]; if ($t756 < 0 || $t756 + 8 > $__astroPHP_N) __oob($t756);
__st64($__astroPHP_M, $t756, $t757);
$t758 = $l6 + 584; if ($t758 < 0 || $t758 + 4 > $__astroPHP_N) __oob($t758);
$t759 = $l0 + 20; $t760 = unpack('V', $__astroPHP_M, $t758)[1]; if ($t759 < 0 || $t759 + 4 > $__astroPHP_N) __oob($t759);
$__astroPHP_M[$t759] = chr($t760 & 255); $__astroPHP_M[$t759 + 1] = chr(($t760 >> 8) & 255); $__astroPHP_M[$t759 + 2] = chr(($t760 >> 16) & 255); $__astroPHP_M[$t759 + 3] = chr(($t760 >> 24) & 255);
$__astroPHP_G0 = ($l6 + 1680) & 0xFFFFFFFF;
return;
} while (false);
C1898::f1898($l2, $l3, $l13, $l15, 1094464);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C1787::f1787();
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t761 = $l6 + 616; if ($t761 < 0 || $t761 + 4 > $__astroPHP_N) __oob($t761);
C1851::f1851($l9, unpack('V', $__astroPHP_M, $t761)[1]);
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
