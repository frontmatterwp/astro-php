<?php
namespace AstroPHP\Internal\Generated;
final class C1700 {
public static function f1700($l0, $l1) {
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
$l2 = ($__astroPHP_G0 - 32) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
do {
$t0 = $l1 + 20; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l3 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = $l1 + 8; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$l4 = unpack('V', $__astroPHP_M, $t1)[1];
$l5 = (int)(($l3 >= $l4));
$t2 = $l5;
if ($t2) { break 1; }
$t3 = $l1 + 4; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$t4 = (((unpack('V', $__astroPHP_M, $t3)[1]) + (($l3 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 8; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$l6 = unpack('V', $__astroPHP_M, $t4)[1];
} while (false);
$l7 = $l6;
do {
$l6 = ($l3 + 1) & 0xFFFFFFFF;
$t5 = ($l6 >= $l4);
if ($t5) { break 1; }
$t6 = $l1 + 4; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$t7 = (((unpack('V', $__astroPHP_M, $t6)[1]) + (($l6 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 8; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$l8 = unpack('V', $__astroPHP_M, $t7)[1];
} while (false);
$l8 = $l8;
$t8 = $l1 + 24; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$l9 = unpack('V', $__astroPHP_M, $t8)[1];
do {
do {
$t9 = $l5;
if ($t9) { break 1; }
$t10 = ($l6 >= $l4);
if ($t10) { break 1; }
$l4 = 4294967295;
do {
$t11 = (((($l7 ^ 55296) + 4293853184) & 0xFFFFFFFF) < 4293855232);
if ($t11) { break 1; }
$l4 = $l7;
$t12 = (((($l8 ^ 55296) + 4293853184) & 0xFFFFFFFF) < 4293855232);
if ($t12) { break 1; }
$l4 = $l7;
do {
$t13 = ($l7 + 4294967263) & 0xFFFFFFFF;
if ($t13 === 0) { break 1; } elseif ($t13 === 1) { break 2; } elseif ($t13 === 2) { break 1; } elseif ($t13 === 3) { break 1; } elseif ($t13 === 4) { break 1; } elseif ($t13 === 5) { break 1; } elseif ($t13 === 6) { break 2; } elseif ($t13 === 7) { break 2; } elseif ($t13 === 8) { break 2; } elseif ($t13 === 9) { break 1; } elseif ($t13 === 10) { break 1; } elseif ($t13 === 11) { break 1; } elseif ($t13 === 12) { break 2; } elseif ($t13 === 13) { break 1; } elseif ($t13 === 14) { break 2; } elseif ($t13 === 15) { break 2; } elseif ($t13 === 16) { break 2; } elseif ($t13 === 17) { break 2; } elseif ($t13 === 18) { break 2; } elseif ($t13 === 19) { break 2; } elseif ($t13 === 20) { break 2; } elseif ($t13 === 21) { break 2; } elseif ($t13 === 22) { break 2; } elseif ($t13 === 23) { break 2; } elseif ($t13 === 24) { break 2; } elseif ($t13 === 25) { break 1; } elseif ($t13 === 26) { break 1; } elseif ($t13 === 27) { break 1; } elseif ($t13 === 28) { break 1; } elseif ($t13 === 29) { break 1; } elseif ($t13 === 30) { break 1; } elseif ($t13 === 31) { break 1; } elseif ($t13 === 32) { break 2; } elseif ($t13 === 33) { break 2; } elseif ($t13 === 34) { break 2; } elseif ($t13 === 35) { break 2; } elseif ($t13 === 36) { break 2; } elseif ($t13 === 37) { break 2; } elseif ($t13 === 38) { break 2; } elseif ($t13 === 39) { break 2; } elseif ($t13 === 40) { break 2; } elseif ($t13 === 41) { break 2; } elseif ($t13 === 42) { break 2; } elseif ($t13 === 43) { break 2; } elseif ($t13 === 44) { break 2; } elseif ($t13 === 45) { break 2; } elseif ($t13 === 46) { break 2; } elseif ($t13 === 47) { break 2; } elseif ($t13 === 48) { break 2; } elseif ($t13 === 49) { break 2; } elseif ($t13 === 50) { break 2; } elseif ($t13 === 51) { break 2; } elseif ($t13 === 52) { break 2; } elseif ($t13 === 53) { break 2; } elseif ($t13 === 54) { break 2; } elseif ($t13 === 55) { break 2; } elseif ($t13 === 56) { break 2; } elseif ($t13 === 57) { break 2; } elseif ($t13 === 58) { break 2; } elseif ($t13 === 59) { break 2; } elseif ($t13 === 60) { break 2; } elseif ($t13 === 61) { break 1; } elseif ($t13 === 62) { break 2; } elseif ($t13 === 63) { break 1; } elseif ($t13 === 64) { break 2; } elseif ($t13 === 65) { break 2; } elseif ($t13 === 66) { break 2; } elseif ($t13 === 67) { break 2; } elseif ($t13 === 68) { break 2; } elseif ($t13 === 69) { break 2; } elseif ($t13 === 70) { break 2; } elseif ($t13 === 71) { break 2; } elseif ($t13 === 72) { break 2; } elseif ($t13 === 73) { break 2; } elseif ($t13 === 74) { break 2; } elseif ($t13 === 75) { break 2; } elseif ($t13 === 76) { break 2; } elseif ($t13 === 77) { break 2; } elseif ($t13 === 78) { break 2; } elseif ($t13 === 79) { break 2; } elseif ($t13 === 80) { break 2; } elseif ($t13 === 81) { break 2; } elseif ($t13 === 82) { break 2; } elseif ($t13 === 83) { break 2; } elseif ($t13 === 84) { break 2; } elseif ($t13 === 85) { break 2; } elseif ($t13 === 86) { break 2; } elseif ($t13 === 87) { break 2; } elseif ($t13 === 88) { break 2; } elseif ($t13 === 89) { break 2; } elseif ($t13 === 90) { break 2; } elseif ($t13 === 91) { break 2; } elseif ($t13 === 92) { break 2; } elseif ($t13 === 93) { break 1; } else { break 2; }
} while (false);
$l4 = $l7;
$t14 = ($l8 === $l7);
if ($t14) { break 2; }
} while (false);
do {
$t15 = ($l4 + 4294967256) & 0xFFFFFFFF;
if ($t15 === 0) { break 2; } elseif ($t15 === 1) { break 2; } elseif ($t15 === 2) { break 1; } elseif ($t15 === 3) { break 1; } elseif ($t15 === 4) { break 1; } elseif ($t15 === 5) { break 2; } elseif ($t15 === 6) { break 1; } elseif ($t15 === 7) { break 2; } elseif ($t15 === 8) { break 1; } elseif ($t15 === 9) { break 1; } elseif ($t15 === 10) { break 1; } elseif ($t15 === 11) { break 1; } elseif ($t15 === 12) { break 1; } elseif ($t15 === 13) { break 1; } elseif ($t15 === 14) { break 1; } elseif ($t15 === 15) { break 1; } elseif ($t15 === 16) { break 1; } elseif ($t15 === 17) { break 1; } elseif ($t15 === 18) { break 1; } elseif ($t15 === 19) { break 1; } elseif ($t15 === 20) { break 1; } elseif ($t15 === 21) { break 1; } elseif ($t15 === 22) { break 1; } elseif ($t15 === 23) { break 1; } elseif ($t15 === 24) { break 1; } elseif ($t15 === 25) { break 1; } elseif ($t15 === 26) { break 1; } elseif ($t15 === 27) { break 1; } elseif ($t15 === 28) { break 1; } elseif ($t15 === 29) { break 1; } elseif ($t15 === 30) { break 1; } elseif ($t15 === 31) { break 1; } elseif ($t15 === 32) { break 1; } elseif ($t15 === 33) { break 1; } elseif ($t15 === 34) { break 1; } elseif ($t15 === 35) { break 1; } elseif ($t15 === 36) { break 1; } elseif ($t15 === 37) { break 1; } elseif ($t15 === 38) { break 1; } elseif ($t15 === 39) { break 1; } elseif ($t15 === 40) { break 1; } elseif ($t15 === 41) { break 1; } elseif ($t15 === 42) { break 1; } elseif ($t15 === 43) { break 1; } elseif ($t15 === 44) { break 1; } elseif ($t15 === 45) { break 1; } elseif ($t15 === 46) { break 1; } elseif ($t15 === 47) { break 1; } elseif ($t15 === 48) { break 1; } elseif ($t15 === 49) { break 1; } elseif ($t15 === 50) { break 1; } elseif ($t15 === 51) { break 2; } elseif ($t15 === 52) { break 2; } elseif ($t15 === 53) { break 2; } elseif ($t15 === 54) { break 1; } elseif ($t15 === 55) { break 1; } elseif ($t15 === 56) { break 1; } elseif ($t15 === 57) { break 1; } elseif ($t15 === 58) { break 1; } elseif ($t15 === 59) { break 1; } elseif ($t15 === 60) { break 1; } elseif ($t15 === 61) { break 1; } elseif ($t15 === 62) { break 1; } elseif ($t15 === 63) { break 1; } elseif ($t15 === 64) { break 1; } elseif ($t15 === 65) { break 1; } elseif ($t15 === 66) { break 1; } elseif ($t15 === 67) { break 1; } elseif ($t15 === 68) { break 1; } elseif ($t15 === 69) { break 1; } elseif ($t15 === 70) { break 1; } elseif ($t15 === 71) { break 1; } elseif ($t15 === 72) { break 1; } elseif ($t15 === 73) { break 1; } elseif ($t15 === 74) { break 1; } elseif ($t15 === 75) { break 1; } elseif ($t15 === 76) { break 1; } elseif ($t15 === 77) { break 1; } elseif ($t15 === 78) { break 1; } elseif ($t15 === 79) { break 1; } elseif ($t15 === 80) { break 1; } elseif ($t15 === 81) { break 1; } elseif ($t15 === 82) { break 1; } elseif ($t15 === 83) { break 2; } elseif ($t15 === 84) { break 2; } elseif ($t15 === 85) { break 2; } else { break 1; }
} while (false);
$t16 = $l0 + 8; $t17 = $l7; if ($t16 < 0 || $t16 + 4 > $__astroPHP_N) __oob($t16);
$__astroPHP_M[$t16] = chr($t17 & 255); $__astroPHP_M[$t16 + 1] = chr(($t17 >> 8) & 255); $__astroPHP_M[$t16 + 2] = chr(($t17 >> 16) & 255); $__astroPHP_M[$t16 + 3] = chr(($t17 >> 24) & 255);
$t18 = $l1 + 56; if ($t18 < 0 || $t18 + 4 > $__astroPHP_N) __oob($t18);
$l5 = unpack('V', $__astroPHP_M, $t18)[1];
$t19 = $l0; $t20 = ($l5 + $l9) & 0xFFFFFFFF; if ($t19 < 0 || $t19 + 4 > $__astroPHP_N) __oob($t19);
$__astroPHP_M[$t19] = chr($t20 & 255); $__astroPHP_M[$t19 + 1] = chr(($t20 >> 8) & 255); $__astroPHP_M[$t19 + 2] = chr(($t20 >> 16) & 255); $__astroPHP_M[$t19 + 3] = chr(($t20 >> 24) & 255);
$t21 = $l1 + 4; if ($t21 < 0 || $t21 + 4 > $__astroPHP_N) __oob($t21);
$l3 = ((unpack('V', $__astroPHP_M, $t21)[1]) + (($l3 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t22 = $l3 + 12; if ($t22 < 0 || $t22 + 1 > $__astroPHP_N) __oob($t22);
$l4 = ord($__astroPHP_M[$t22]);
$t23 = $l3 + 4; if ($t23 < 0 || $t23 + 4 > $__astroPHP_N) __oob($t23);
$l3 = unpack('V', $__astroPHP_M, $t23)[1];
$t24 = $l1 + 24; $t25 = $l3; if ($t24 < 0 || $t24 + 4 > $__astroPHP_N) __oob($t24);
$__astroPHP_M[$t24] = chr($t25 & 255); $__astroPHP_M[$t24 + 1] = chr(($t25 >> 8) & 255); $__astroPHP_M[$t24 + 2] = chr(($t25 >> 16) & 255); $__astroPHP_M[$t24 + 3] = chr(($t25 >> 24) & 255);
$t26 = $l1 + 20; $t27 = $l6; if ($t26 < 0 || $t26 + 4 > $__astroPHP_N) __oob($t26);
$__astroPHP_M[$t26] = chr($t27 & 255); $__astroPHP_M[$t26 + 1] = chr(($t27 >> 8) & 255); $__astroPHP_M[$t26 + 2] = chr(($t27 >> 16) & 255); $__astroPHP_M[$t26 + 3] = chr(($t27 >> 24) & 255);
$t28 = $l0 + 4; $t29 = ($l5 + $l3) & 0xFFFFFFFF; if ($t28 < 0 || $t28 + 4 > $__astroPHP_N) __oob($t28);
$__astroPHP_M[$t28] = chr($t29 & 255); $__astroPHP_M[$t28 + 1] = chr(($t29 >> 8) & 255); $__astroPHP_M[$t28 + 2] = chr(($t29 >> 16) & 255); $__astroPHP_M[$t28 + 3] = chr(($t29 >> 24) & 255);
$t30 = $l0 + 12; $t31 = 67848 >> ((($l4 << (3 & 31)) & 0xFFFFFFFF) & 31); if ($t30 < 0 || $t30 + 1 > $__astroPHP_N) __oob($t30);
$__astroPHP_M[$t30] = chr($t31 & 255);
break 2;
} while (false);
do {
$t32 = $l5;
if ($t32) { break 1; }
$t33 = $l1 + 4; if ($t33 < 0 || $t33 + 4 > $__astroPHP_N) __oob($t33);
$l5 = ((unpack('V', $__astroPHP_M, $t33)[1]) + (($l3 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t34 = $l5 + 8; if ($t34 < 0 || $t34 + 4 > $__astroPHP_N) __oob($t34);
$t35 = ((unpack('V', $__astroPHP_M, $t34)[1]) !== 92);
if ($t35) { break 1; }
$t36 = $l1 + 20; $t37 = $l6; if ($t36 < 0 || $t36 + 4 > $__astroPHP_N) __oob($t36);
$__astroPHP_M[$t36] = chr($t37 & 255); $__astroPHP_M[$t36 + 1] = chr(($t37 >> 8) & 255); $__astroPHP_M[$t36 + 2] = chr(($t37 >> 16) & 255); $__astroPHP_M[$t36 + 3] = chr(($t37 >> 24) & 255);
$t38 = $l5 + 4; if ($t38 < 0 || $t38 + 4 > $__astroPHP_N) __oob($t38);
$t39 = $l1 + 24; $t40 = unpack('V', $__astroPHP_M, $t38)[1]; if ($t39 < 0 || $t39 + 4 > $__astroPHP_N) __oob($t39);
$__astroPHP_M[$t39] = chr($t40 & 255); $__astroPHP_M[$t39 + 1] = chr(($t40 >> 8) & 255); $__astroPHP_M[$t39 + 2] = chr(($t40 >> 16) & 255); $__astroPHP_M[$t39 + 3] = chr(($t40 >> 24) & 255);
C1660::f1660(($l2 + 12) & 0xFFFFFFFF, $l1, $l9);
$l5 = 254;
do {
$t41 = $l2 + 24; if ($t41 < 0 || $t41 + 1 > $__astroPHP_N) __oob($t41);
$l4 = ord($__astroPHP_M[$t41]);
$t42 = ($l4 === 254);
if ($t42) { break 1; }
$t43 = $l2 + 25; if ($t43 < 0 || $t43 + 2 > $__astroPHP_N) __oob($t43);
$t44 = $l2 + 28; $t45 = (ord($__astroPHP_M[$t43]) | (ord($__astroPHP_M[$t43 + 1]) << 8)); if ($t44 < 0 || $t44 + 2 > $__astroPHP_N) __oob($t44);
$__astroPHP_M[$t44] = chr($t45 & 255); $__astroPHP_M[$t44 + 1] = chr(($t45 >> 8) & 255);
$t46 = $l2 + 27; if ($t46 < 0 || $t46 + 1 > $__astroPHP_N) __oob($t46);
$t47 = $l2 + 30; $t48 = ord($__astroPHP_M[$t46]); if ($t47 < 0 || $t47 + 1 > $__astroPHP_N) __oob($t47);
$__astroPHP_M[$t47] = chr($t48 & 255);
$l5 = $l4;
$t49 = $l2 + 16; if ($t49 < 0 || $t49 + 8 > $__astroPHP_N) __oob($t49);
$l10 = unpack('P', $__astroPHP_M, $t49)[1];
} while (false);
$l10 = $l10;
$t50 = $l2 + 12; if ($t50 < 0 || $t50 + 4 > $__astroPHP_N) __oob($t50);
$l4 = unpack('V', $__astroPHP_M, $t50)[1];
do {
do {
do {
$l5 = $l5;
$t51 = ($l5 + 4294967042) & 0xFFFFFFFF;
if ($t51 === 0) { break 1; } elseif ($t51 === 1) { break 3; } else { break 2; }
} while (false);
$t52 = $l0 + 12; $t53 = 254; if ($t52 < 0 || $t52 + 1 > $__astroPHP_N) __oob($t52);
$__astroPHP_M[$t52] = chr($t53 & 255);
$t54 = $l0; $t55 = $l4; if ($t54 < 0 || $t54 + 4 > $__astroPHP_N) __oob($t54);
$__astroPHP_M[$t54] = chr($t55 & 255); $__astroPHP_M[$t54 + 1] = chr(($t55 >> 8) & 255); $__astroPHP_M[$t54 + 2] = chr(($t55 >> 16) & 255); $__astroPHP_M[$t54 + 3] = chr(($t55 >> 24) & 255);
break 4;
} while (false);
$t56 = $l0 + 12; $t57 = $l5; if ($t56 < 0 || $t56 + 1 > $__astroPHP_N) __oob($t56);
$__astroPHP_M[$t56] = chr($t57 & 255);
$t58 = $l0 + 4; $t59 = $l10; if ($t58 < 0 || $t58 + 8 > $__astroPHP_N) __oob($t58);
__st64($__astroPHP_M, $t58, $t59);
$t60 = $l0; $t61 = $l4; if ($t60 < 0 || $t60 + 4 > $__astroPHP_N) __oob($t60);
$__astroPHP_M[$t60] = chr($t61 & 255); $__astroPHP_M[$t60 + 1] = chr(($t61 >> 8) & 255); $__astroPHP_M[$t60 + 2] = chr(($t61 >> 16) & 255); $__astroPHP_M[$t60 + 3] = chr(($t61 >> 24) & 255);
$t62 = $l2 + 28; if ($t62 < 0 || $t62 + 2 > $__astroPHP_N) __oob($t62);
$t63 = $l0 + 13; $t64 = (ord($__astroPHP_M[$t62]) | (ord($__astroPHP_M[$t62 + 1]) << 8)); if ($t63 < 0 || $t63 + 2 > $__astroPHP_N) __oob($t63);
$__astroPHP_M[$t63] = chr($t64 & 255); $__astroPHP_M[$t63 + 1] = chr(($t64 >> 8) & 255);
$t65 = $l2 + 30; if ($t65 < 0 || $t65 + 1 > $__astroPHP_N) __oob($t65);
$t66 = $l0 + 15; $t67 = ord($__astroPHP_M[$t65]); if ($t66 < 0 || $t66 + 1 > $__astroPHP_N) __oob($t66);
$__astroPHP_M[$t66] = chr($t67 & 255);
break 3;
} while (false);
do {
$t68 = $l1 + 20; if ($t68 < 0 || $t68 + 4 > $__astroPHP_N) __oob($t68);
$l5 = unpack('V', $__astroPHP_M, $t68)[1];
$t69 = $l1 + 8; if ($t69 < 0 || $t69 + 4 > $__astroPHP_N) __oob($t69);
$t70 = ($l5 >= (unpack('V', $__astroPHP_M, $t69)[1]));
if ($t70) { break 1; }
do {
do {
$t71 = $l1 + 4; if ($t71 < 0 || $t71 + 4 > $__astroPHP_N) __oob($t71);
$l6 = ($l5 << (4 & 31)) & 0xFFFFFFFF;
$t72 = (((unpack('V', $__astroPHP_M, $t71)[1]) + $l6) & 0xFFFFFFFF) + 8; if ($t72 < 0 || $t72 + 4 > $__astroPHP_N) __oob($t72);
$l4 = unpack('V', $__astroPHP_M, $t72)[1];
$t73 = ((((((($l4 ^ 55296) + 4293853184) & 0xFFFFFFFF) < 4293855232)) ? 4294967295 : $l4) + 4294967263) & 0xFFFFFFFF;
if ($t73 === 0) { break 1; } elseif ($t73 === 1) { break 2; } elseif ($t73 === 2) { break 1; } elseif ($t73 === 3) { break 2; } elseif ($t73 === 4) { break 1; } elseif ($t73 === 5) { break 1; } elseif ($t73 === 6) { break 2; } elseif ($t73 === 7) { break 2; } elseif ($t73 === 8) { break 2; } elseif ($t73 === 9) { break 2; } elseif ($t73 === 10) { break 2; } elseif ($t73 === 11) { break 1; } elseif ($t73 === 12) { break 1; } elseif ($t73 === 13) { break 2; } elseif ($t73 === 14) { break 2; } elseif ($t73 === 15) { break 2; } elseif ($t73 === 16) { break 2; } elseif ($t73 === 17) { break 2; } elseif ($t73 === 18) { break 2; } elseif ($t73 === 19) { break 2; } elseif ($t73 === 20) { break 2; } elseif ($t73 === 21) { break 2; } elseif ($t73 === 22) { break 2; } elseif ($t73 === 23) { break 2; } elseif ($t73 === 24) { break 2; } elseif ($t73 === 25) { break 1; } elseif ($t73 === 26) { break 1; } elseif ($t73 === 27) { break 1; } elseif ($t73 === 28) { break 1; } elseif ($t73 === 29) { break 1; } elseif ($t73 === 30) { break 2; } elseif ($t73 === 31) { break 1; } elseif ($t73 === 32) { break 2; } elseif ($t73 === 33) { break 2; } elseif ($t73 === 34) { break 2; } elseif ($t73 === 35) { break 2; } elseif ($t73 === 36) { break 2; } elseif ($t73 === 37) { break 2; } elseif ($t73 === 38) { break 2; } elseif ($t73 === 39) { break 2; } elseif ($t73 === 40) { break 2; } elseif ($t73 === 41) { break 2; } elseif ($t73 === 42) { break 2; } elseif ($t73 === 43) { break 2; } elseif ($t73 === 44) { break 2; } elseif ($t73 === 45) { break 2; } elseif ($t73 === 46) { break 2; } elseif ($t73 === 47) { break 2; } elseif ($t73 === 48) { break 2; } elseif ($t73 === 49) { break 2; } elseif ($t73 === 50) { break 2; } elseif ($t73 === 51) { break 2; } elseif ($t73 === 52) { break 2; } elseif ($t73 === 53) { break 2; } elseif ($t73 === 54) { break 2; } elseif ($t73 === 55) { break 2; } elseif ($t73 === 56) { break 2; } elseif ($t73 === 57) { break 2; } elseif ($t73 === 58) { break 2; } elseif ($t73 === 59) { break 2; } elseif ($t73 === 60) { break 2; } elseif ($t73 === 61) { break 2; } elseif ($t73 === 62) { break 2; } elseif ($t73 === 63) { break 1; } elseif ($t73 === 64) { break 2; } elseif ($t73 === 65) { break 2; } elseif ($t73 === 66) { break 2; } elseif ($t73 === 67) { break 2; } elseif ($t73 === 68) { break 2; } elseif ($t73 === 69) { break 2; } elseif ($t73 === 70) { break 2; } elseif ($t73 === 71) { break 2; } elseif ($t73 === 72) { break 2; } elseif ($t73 === 73) { break 2; } elseif ($t73 === 74) { break 2; } elseif ($t73 === 75) { break 2; } elseif ($t73 === 76) { break 2; } elseif ($t73 === 77) { break 2; } elseif ($t73 === 78) { break 2; } elseif ($t73 === 79) { break 2; } elseif ($t73 === 80) { break 2; } elseif ($t73 === 81) { break 2; } elseif ($t73 === 82) { break 2; } elseif ($t73 === 83) { break 2; } elseif ($t73 === 84) { break 2; } elseif ($t73 === 85) { break 2; } elseif ($t73 === 86) { break 2; } elseif ($t73 === 87) { break 2; } elseif ($t73 === 88) { break 2; } elseif ($t73 === 89) { break 2; } elseif ($t73 === 90) { break 2; } elseif ($t73 === 91) { break 2; } elseif ($t73 === 92) { break 2; } elseif ($t73 === 93) { break 1; } else { break 2; }
} while (false);
$t74 = $l0 + 12; $t75 = 2; if ($t74 < 0 || $t74 + 1 > $__astroPHP_N) __oob($t74);
$__astroPHP_M[$t74] = chr($t75 & 255);
$t76 = $l0 + 8; $t77 = $l4; if ($t76 < 0 || $t76 + 4 > $__astroPHP_N) __oob($t76);
$__astroPHP_M[$t76] = chr($t77 & 255); $__astroPHP_M[$t76 + 1] = chr(($t77 >> 8) & 255); $__astroPHP_M[$t76 + 2] = chr(($t77 >> 16) & 255); $__astroPHP_M[$t76 + 3] = chr(($t77 >> 24) & 255);
$t78 = $l1 + 20; $t79 = ($l5 + 1) & 0xFFFFFFFF; if ($t78 < 0 || $t78 + 4 > $__astroPHP_N) __oob($t78);
$__astroPHP_M[$t78] = chr($t79 & 255); $__astroPHP_M[$t78 + 1] = chr(($t79 >> 8) & 255); $__astroPHP_M[$t78 + 2] = chr(($t79 >> 16) & 255); $__astroPHP_M[$t78 + 3] = chr(($t79 >> 24) & 255);
$t80 = $l1 + 56; if ($t80 < 0 || $t80 + 4 > $__astroPHP_N) __oob($t80);
$l3 = unpack('V', $__astroPHP_M, $t80)[1];
$t81 = $l0; $t82 = ($l3 + $l9) & 0xFFFFFFFF; if ($t81 < 0 || $t81 + 4 > $__astroPHP_N) __oob($t81);
$__astroPHP_M[$t81] = chr($t82 & 255); $__astroPHP_M[$t81 + 1] = chr(($t82 >> 8) & 255); $__astroPHP_M[$t81 + 2] = chr(($t82 >> 16) & 255); $__astroPHP_M[$t81 + 3] = chr(($t82 >> 24) & 255);
$t83 = $l1 + 4; if ($t83 < 0 || $t83 + 4 > $__astroPHP_N) __oob($t83);
$t84 = (((unpack('V', $__astroPHP_M, $t83)[1]) + $l6) & 0xFFFFFFFF) + 4; if ($t84 < 0 || $t84 + 4 > $__astroPHP_N) __oob($t84);
$l5 = unpack('V', $__astroPHP_M, $t84)[1];
$t85 = $l1 + 24; $t86 = $l5; if ($t85 < 0 || $t85 + 4 > $__astroPHP_N) __oob($t85);
$__astroPHP_M[$t85] = chr($t86 & 255); $__astroPHP_M[$t85 + 1] = chr(($t86 >> 8) & 255); $__astroPHP_M[$t85 + 2] = chr(($t86 >> 16) & 255); $__astroPHP_M[$t85 + 3] = chr(($t86 >> 24) & 255);
$t87 = $l0 + 4; $t88 = ($l3 + $l5) & 0xFFFFFFFF; if ($t87 < 0 || $t87 + 4 > $__astroPHP_N) __oob($t87);
$__astroPHP_M[$t87] = chr($t88 & 255); $__astroPHP_M[$t87 + 1] = chr(($t88 >> 8) & 255); $__astroPHP_M[$t87 + 2] = chr(($t88 >> 16) & 255); $__astroPHP_M[$t87 + 3] = chr(($t88 >> 24) & 255);
break 4;
} while (false);
$t89 = $l1 + 4; if ($t89 < 0 || $t89 + 4 > $__astroPHP_N) __oob($t89);
$l4 = ((unpack('V', $__astroPHP_M, $t89)[1]) + $l6) & 0xFFFFFFFF;
$t90 = $l4 + 8; if ($t90 < 0 || $t90 + 4 > $__astroPHP_N) __oob($t90);
$t91 = ((unpack('V', $__astroPHP_M, $t90)[1]) !== 98);
if ($t91) { break 1; }
$t92 = $l0 + 12; $t93 = 7; if ($t92 < 0 || $t92 + 1 > $__astroPHP_N) __oob($t92);
$__astroPHP_M[$t92] = chr($t93 & 255);
$t94 = $l0 + 8; $t95 = 8; if ($t94 < 0 || $t94 + 4 > $__astroPHP_N) __oob($t94);
$__astroPHP_M[$t94] = chr($t95 & 255); $__astroPHP_M[$t94 + 1] = chr(($t95 >> 8) & 255); $__astroPHP_M[$t94 + 2] = chr(($t95 >> 16) & 255); $__astroPHP_M[$t94 + 3] = chr(($t95 >> 24) & 255);
$t96 = $l4 + 4; if ($t96 < 0 || $t96 + 4 > $__astroPHP_N) __oob($t96);
$l3 = unpack('V', $__astroPHP_M, $t96)[1];
$t97 = $l1 + 24; $t98 = $l3; if ($t97 < 0 || $t97 + 4 > $__astroPHP_N) __oob($t97);
$__astroPHP_M[$t97] = chr($t98 & 255); $__astroPHP_M[$t97 + 1] = chr(($t98 >> 8) & 255); $__astroPHP_M[$t97 + 2] = chr(($t98 >> 16) & 255); $__astroPHP_M[$t97 + 3] = chr(($t98 >> 24) & 255);
$t99 = $l1 + 20; $t100 = ($l5 + 1) & 0xFFFFFFFF; if ($t99 < 0 || $t99 + 4 > $__astroPHP_N) __oob($t99);
$__astroPHP_M[$t99] = chr($t100 & 255); $__astroPHP_M[$t99 + 1] = chr(($t100 >> 8) & 255); $__astroPHP_M[$t99 + 2] = chr(($t100 >> 16) & 255); $__astroPHP_M[$t99 + 3] = chr(($t100 >> 24) & 255);
$t101 = $l1 + 56; if ($t101 < 0 || $t101 + 4 > $__astroPHP_N) __oob($t101);
$l1 = unpack('V', $__astroPHP_M, $t101)[1];
$t102 = $l0 + 4; $t103 = ($l3 + $l1) & 0xFFFFFFFF; if ($t102 < 0 || $t102 + 4 > $__astroPHP_N) __oob($t102);
$__astroPHP_M[$t102] = chr($t103 & 255); $__astroPHP_M[$t102 + 1] = chr(($t103 >> 8) & 255); $__astroPHP_M[$t102 + 2] = chr(($t103 >> 16) & 255); $__astroPHP_M[$t102 + 3] = chr(($t103 >> 24) & 255);
$t104 = $l0; $t105 = ($l1 + $l9) & 0xFFFFFFFF; if ($t104 < 0 || $t104 + 4 > $__astroPHP_N) __oob($t104);
$__astroPHP_M[$t104] = chr($t105 & 255); $__astroPHP_M[$t104 + 1] = chr(($t105 >> 8) & 255); $__astroPHP_M[$t104 + 2] = chr(($t105 >> 16) & 255); $__astroPHP_M[$t104 + 3] = chr(($t105 >> 24) & 255);
break 3;
} while (false);
$t106 = $l1 + 24; $t107 = $l9; if ($t106 < 0 || $t106 + 4 > $__astroPHP_N) __oob($t106);
$__astroPHP_M[$t106] = chr($t107 & 255); $__astroPHP_M[$t106 + 1] = chr(($t107 >> 8) & 255); $__astroPHP_M[$t106 + 2] = chr(($t107 >> 16) & 255); $__astroPHP_M[$t106 + 3] = chr(($t107 >> 24) & 255);
$t108 = $l1 + 20; $t109 = $l3; if ($t108 < 0 || $t108 + 4 > $__astroPHP_N) __oob($t108);
$__astroPHP_M[$t108] = chr($t109 & 255); $__astroPHP_M[$t108 + 1] = chr(($t109 >> 8) & 255); $__astroPHP_M[$t108 + 2] = chr(($t109 >> 16) & 255); $__astroPHP_M[$t108 + 3] = chr(($t109 >> 24) & 255);
} while (false);
$t110 = $l0 + 12; $t111 = 255; if ($t110 < 0 || $t110 + 1 > $__astroPHP_N) __oob($t110);
$__astroPHP_M[$t110] = chr($t111 & 255);
} while (false);
$__astroPHP_G0 = ($l2 + 32) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
